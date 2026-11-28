<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $username = trim((string) $request->input('username'));
        $password = (string) $request->input('password');

        /*
         * Super Admin login menggunakan email dan password lokal.
         * Akun mahasiswa/dosen menggunakan NIM/NIP dan API kampus.
         */
        if (filter_var($username, FILTER_VALIDATE_EMAIL)) {
            if (Auth::attempt(
                ['email' => $username, 'role' => 'admin', 'password' => $password]
            )) {
                $request->session()->regenerate();

                $user = Auth::user();
                $this->logActivity($user, $request, 'login', 'berhasil login melalui akun lokal.');

                return redirect()->intended(route('dashboard'));
            }

            return back()
                ->withErrors(['username' => 'Email Admin atau kata sandi salah.'])
                ->onlyInput('username');
        }

        if (User::inferCampusMemberType($username) === null) {
            return back()
                ->withErrors(['username' => 'Gunakan NIM atau NIP kampus. Email hanya dapat digunakan oleh Super Admin.'])
                ->onlyInput('username');
        }

        $baseUrl = rtrim((string) config('services.campus_api.url'), '/');

        if ($baseUrl === '') {
            return back()
                ->withErrors(['username' => 'URL API kampus belum diatur pada file .env.'])
                ->onlyInput('username');
        }

        try {
            $response = Http::asForm()
                ->acceptJson()
                ->timeout(15)
                ->post($baseUrl . '/api/v2/portal/login', [
                    'username' => $username,
                    'password' => $password,
                ]);
        } catch (Throwable $e) {
            return back()
                ->withErrors(['username' => 'API kampus tidak dapat dihubungi. Coba lagi nanti.'])
                ->onlyInput('username');
        }

        if ($response->unauthorized() || $response->forbidden()) {
            return back()
                ->withErrors(['username' => 'NIM/NIP atau kata sandi kampus tidak cocok. Periksa kembali data login Anda.'])
                ->onlyInput('username');
        }

        if ($response->serverError() || $response->tooManyRequests()) {
            return back()
                ->withErrors(['username' => 'Layanan API kampus sedang bermasalah atau sibuk. Silakan coba lagi nanti.'])
                ->onlyInput('username');
        }

        if (! $response->successful()) {
            return back()
                ->withErrors(['username' => 'API kampus menolak permintaan login. Periksa NIM/NIP atau hubungi admin kampus.'])
                ->onlyInput('username');
        }

        $payload = $response->json();
        $token = data_get($payload, 'data.token') ?? data_get($payload, 'token');

        if (! is_string($token) || $token === '') {
            return back()
                ->withErrors(['username' => 'Login API berhasil merespons, tetapi token tidak ditemukan. Hubungi pengelola API kampus.'])
                ->onlyInput('username');
        }

        $profilePayload = null;
        try {
            $profileResponse = Http::withToken($token)
                ->acceptJson()
                ->timeout(15)
                ->get($baseUrl . '/api/v2/profil');
        } catch (Throwable $e) {
            // Profil hanya dipakai untuk melengkapi akun lokal. Login tetap sah
            // karena kredensial telah diterima oleh endpoint autentikasi kampus.
        }

        if (isset($profileResponse) && $profileResponse->successful()) {
            $candidateProfile = $profileResponse->json();
            if (is_array($candidateProfile) && data_get($candidateProfile, 'status') === true) {
                $profilePayload = $candidateProfile;
            }
        }

        $campusName = data_get($profilePayload, 'data.nama')
            ?? data_get($profilePayload, 'data.name')
            ?? data_get($profilePayload, 'data.nama_dosen');
        $campusName = is_string($campusName) && trim($campusName) !== '' ? trim($campusName) : null;
        $campusProgram = data_get($profilePayload, 'data.program_studi_nama')
            ?? data_get($profilePayload, 'data.program_studi');
        $campusProgram = is_string($campusProgram) && trim($campusProgram) !== ''
            ? trim($campusProgram)
            : null;
        $loginData = data_get($payload, 'data', []);
        $loginData = is_array($loginData) ? $loginData : [];
        $profileData = data_get($profilePayload, 'data', []);
        $profileData = is_array($profileData) ? $profileData : [];
        // Some campus API responses expose the faculty on login, while others
        // return it only from the profile endpoint. Keep profile values first.
        $profileData = array_replace_recursive($loginData, $profileData);
        $campusFaculty = User::normalizeFaculty($profileData);
        $campusMemberType = $this->campusMemberType($profileData)
            ?? User::inferCampusMemberType($username);
        $campusEmail = $this->campusEmail($profileData);

        // Refresh campus-sourced profile fields for accounts that already exist.
        $user = User::where('campus_id', $username)->first();

        if ($user) {
            if ($campusMemberType === 'mahasiswa') {
                $user->role = 'user';
            }
            if ($campusName !== null) {
                $user->name = $campusName;
            }
            if ($campusEmail !== null && ! User::where('email', $campusEmail)->where('id', '<>', $user->id)->exists()) {
                $user->email = $campusEmail;
            }
            if ($campusMemberType !== null) {
                $user->member_type = $campusMemberType;
            }
            if ($campusProgram !== null) {
                $user->program_studi = $campusProgram;
            }
            if ($campusFaculty !== null && $user->role !== 'admin_fakultas') {
                $user->faculty = $campusFaculty;
            }
            $user->save();
        } else {
            // First campus login creates a least-privilege SIPADOK account.
            // Use an available API email; never attach a conflicting email to another user.
            $localEmail = $campusEmail;
            if ($localEmail && User::where('email', $localEmail)->exists()) {
                $localEmail = null;
            }

            if (! $localEmail) {
                // Jangan mengambil alih email orang lain. Jika profil dosen tidak
                // menyertakan email (atau emailnya bentrok), gunakan alamat internal
                // yang stabil berdasarkan campus_id.
                $localEmail = 'kampus-' . hash('sha256', strtolower($username)) . '@sipadok.local';
            }

            $user = new User();
            $user->name = $campusName ?? ('Pengguna Kampus ' . $username);
            $user->email = $localEmail;
            $user->password = Str::random(64);
            $user->role = 'user';
            $user->member_type = $campusMemberType;
            $user->campus_id = $username;
            $user->program_studi = $campusProgram;
            $user->faculty = $campusFaculty;
            $user->email_verified_at = now();
            $user->save();
        }

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('campus_api_token', $token);

        $this->logActivity($user, $request, 'login', 'berhasil login melalui API kampus.');

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $token = $request->session()->get('campus_api_token');
        $baseUrl = rtrim((string) config('services.campus_api.url'), '/');

        if (is_string($token) && $token !== '' && $baseUrl !== '') {
            try {
                Http::withToken($token)
                    ->acceptJson()
                    ->timeout(5)
                    ->post($baseUrl . '/api/v2/logout');
            } catch (Throwable $e) {
                // Logout lokal tetap dilanjutkan meskipun API tidak tersedia.
            }
        }

        if ($user) {
            $this->logActivity($user, $request, 'logout', 'berhasil logout.');
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function logActivity(User $user, Request $request, string $action, string $description): void
    {
        ActivityLog::create([
            'user_id' => $user->id,
            'action' => $action,
            'description' => 'User "' . $user->name . '" ' . $description,
            'ip_address' => $request->ip(),
        ]);
    }

    private function campusMemberType(array $profile): ?string
    {
        if (filled(data_get($profile, 'nim'))) {
            return 'mahasiswa';
        }

        if (filled(data_get($profile, 'nip'))) {
            return 'dosen';
        }

        $apiRole = strtolower(trim((string) data_get($profile, 'role', '')));
        if (str_contains($apiRole, 'dosen')) {
            return 'dosen';
        }

        if (str_contains($apiRole, 'mahasiswa')) {
            return 'mahasiswa';
        }

        return null;
    }

    private function campusEmail(array $profile): ?string
    {
        foreach (['email_kampus', 'email', 'gmail'] as $field) {
            $email = data_get($profile, $field);
            if (is_string($email) && filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
                return strtolower(trim($email));
            }
        }

        return null;
    }
}
