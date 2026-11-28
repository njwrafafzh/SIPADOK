<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Menampilkan daftar user.
     */
    public function index(Request $request)
    {
        $query = User::query()
            ->latest();

        /*
        |--------------------------------------------------------------------------
        | Pencarian Nama / Email
        |--------------------------------------------------------------------------
        */
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Filter Role
        |--------------------------------------------------------------------------
        */
        if (
            $request->filled('role') &&
            in_array($request->role, ['admin', 'admin_fakultas', 'user'])
        ) {
            $query->where('role', $request->role);
        }

        $users = $query->get();

        return view(
            'users.index',
            compact('users')
        );
    }

    /**
     * Menampilkan form tambah user.
     */
    public function create()
    {
        $faculties = User::FACULTIES;
        return view('users.create', compact('faculties'));
    }

    /**
     * Menyimpan user baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
            'role' => [
                'required',
                'in:admin,admin_fakultas,user',
            ],
            'member_type' => ['nullable', 'in:mahasiswa,dosen'],
            'faculty' => ['nullable', Rule::requiredIf($request->input('role') === 'admin_fakultas'), Rule::in(User::FACULTIES)],
        ], [
            'name.required' => 'Nama user wajib diisi.',
            'name.string' => 'Nama user harus berupa teks.',
            'name.max' => 'Nama user maksimal 255 karakter.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan.',

            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',

            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role tidak valid.',
        ]);

        if ($validated['member_type'] === 'mahasiswa' && $validated['role'] !== 'user') {
            return back()->withInput()->withErrors(['role' => 'Akun mahasiswa yang login menggunakan NIM tetap menggunakan role User.']);
        }

        if ($validated['role'] === 'admin_fakultas' && $validated['member_type'] !== 'dosen') {
            return back()->withInput()->withErrors(['role' => 'Role Admin Fakultas hanya dapat diberikan kepada akun dosen yang login menggunakan NIP.']);
        }

        if ($validated['role'] === 'admin_fakultas') {
            return back()->withInput()->withErrors(['role' => 'Akun harus login dengan NIP kampus terlebih dahulu sebelum dijadikan Admin Fakultas.']);
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'member_type' => $validated['member_type'] ?? null,
            'faculty' => $validated['faculty'] ?? null,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'create_user',
            'description' =>
                'Menambahkan user "' .
                $user->name .
                '" dengan role ' .
                $user->role .
                '.',
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('users.index')
            ->with(
                'success',
                'User berhasil ditambahkan.'
            );
    }

    /**
     * Menampilkan form edit user.
     */
    public function edit(User $user)
    {
        return view(
            'users.edit',
            ['user' => $user, 'faculties' => User::FACULTIES]
        );
    }

    /**
     * Memperbarui user.
     */
    public function update(
        Request $request,
        User $user
    ) {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email,' . $user->id,
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
            'role' => [
                'required',
                'in:admin,admin_fakultas,user',
            ],
            'member_type' => ['nullable', 'in:mahasiswa,dosen'],
            'faculty' => ['nullable', Rule::requiredIf($request->input('role') === 'admin_fakultas'), Rule::in(User::FACULTIES)],
        ], [
            'name.required' => 'Nama user wajib diisi.',
            'name.string' => 'Nama user harus berupa teks.',
            'name.max' => 'Nama user maksimal 255 karakter.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan.',

            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',

            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role tidak valid.',
        ]);

        if ($user->isNimAccount() || $user->member_type === 'mahasiswa') {
            if ($validated['role'] !== 'user') {
                return back()->withInput()->withErrors(['role' => 'Akun mahasiswa yang login menggunakan NIM tetap menggunakan role User.']);
            }

            // Keep student account type immutable from the admin profile form.
            $validated['member_type'] = 'mahasiswa';
        }

        if ($validated['role'] === 'admin_fakultas' && ! $user->isNipAccount()) {
            return back()->withInput()->withErrors(['role' => 'Role Admin Fakultas hanya dapat diberikan kepada akun dosen yang login menggunakan NIP.']);
        }

        /*
        |--------------------------------------------------------------------------
        | Admin tidak boleh mengubah dirinya sendiri menjadi User
        |--------------------------------------------------------------------------
        */
        if (
            Auth::id() === $user->id &&
            $validated['role'] !== 'admin'
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' =>
                        'Admin yang sedang login tidak dapat menurunkan atau mengubah rolenya sendiri.'
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Minimal harus ada satu Admin
        |--------------------------------------------------------------------------
        */
        if (
            $user->role === 'admin' &&
            $validated['role'] !== 'admin' &&
            User::where('role', 'admin')->count() <= 1
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' =>
                        'Minimal harus ada satu Admin dalam sistem.'
                ]);
        }

        $oldName = $user->name;
        $oldRole = $user->role;

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        $user->member_type = $validated['member_type'] ?? null;
        $user->faculty = $validated['faculty'] ?? null;

        /*
        |--------------------------------------------------------------------------
        | Password hanya diubah jika diisi
        |--------------------------------------------------------------------------
        */
        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'update_user',
            'description' =>
                'Mengedit user "' .
                $oldName .
                '" menjadi "' .
                $user->name .
                '". Role: ' .
                $oldRole .
                ' menjadi ' .
                $user->role .
                '.',
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('users.index')
            ->with(
                'success',
                'User berhasil diperbarui.'
            );
    }

    /** Update only the account role and faculty assignment from the user list. */
    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', 'in:admin,admin_fakultas,user'],
            'faculty' => ['nullable', Rule::requiredIf($request->input('role') === 'admin_fakultas'), Rule::in(User::FACULTIES)],
        ], [
            'role.in' => 'Role tidak valid.',
            'faculty.required' => 'Pilih fakultas untuk role Admin Fakultas.',
            'faculty.in' => 'Fakultas yang dipilih tidak valid.',
        ]);

        if (($user->isNimAccount() || $user->member_type === 'mahasiswa') && $validated['role'] !== 'user') {
            return back()->with('error', 'Akun mahasiswa yang login menggunakan NIM tetap menggunakan role User.');
        }

        if ($validated['role'] === 'admin_fakultas' && ! $user->isNipAccount()) {
            return back()->with('error', 'Role Admin Fakultas hanya dapat diberikan kepada akun dosen yang login menggunakan NIP.');
        }

        if (Auth::id() === $user->id && $validated['role'] !== $user->role) {
            return back()->with('error', 'Role akun yang sedang digunakan tidak dapat diubah dari sini.')->withInput();
        }

        if ($user->role === 'admin' && $validated['role'] !== 'admin'
            && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu Admin utama dalam sistem.')->withInput();
        }

        $oldRole = $user->role;
        $oldFaculty = $user->faculty;
        $user->role = $validated['role'];

        if ($validated['role'] === 'admin_fakultas') {
            $user->faculty = $validated['faculty'];
        }

        $user->save();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'update_user_role',
            'description' => 'Mengubah role user "'.$user->name.'" dari '.$oldRole.' menjadi '.$user->role
                .($user->role === 'admin_fakultas' ? ' untuk '.$user->faculty : '')
                .($oldFaculty && $oldFaculty !== $user->faculty ? ' (fakultas sebelumnya: '.$oldFaculty.')' : '').'.',
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Role dan penugasan fakultas berhasil diperbarui.');
    }

    /**
     * Menghapus user.
     */
    public function destroy(
        Request $request,
        User $user
    ) {
        /*
        |--------------------------------------------------------------------------
        | Tidak boleh menghapus akun sendiri
        |--------------------------------------------------------------------------
        */
        if (Auth::id() === $user->id) {
            return back()->with(
                'error',
                'Anda tidak dapat menghapus akun yang sedang digunakan.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Admin terakhir tidak boleh dihapus
        |--------------------------------------------------------------------------
        */
        if (
            $user->role === 'admin' &&
            User::where('role', 'admin')->count() <= 1
        ) {
            return back()->with(
                'error',
                'Admin terakhir tidak dapat dihapus.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | User yang masih memiliki dokumen tidak boleh dihapus
        |--------------------------------------------------------------------------
        */
        if ($user->documents()->exists()) {
            return back()->with(
                'error',
                'User tidak dapat dihapus karena masih memiliki dokumen.'
            );
        }

        $userName = $user->name;

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'delete_user',
            'description' =>
                'Menghapus user "' .
                $userName .
                '".',
            'ip_address' => $request->ip(),
        ]);

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with(
                'success',
                'User berhasil dihapus.'
            );
    }
}
