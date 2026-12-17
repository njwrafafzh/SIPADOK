<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Category;
use App\Models\ActivityLog;
use App\Models\Subcategory;
use App\Models\User;
use App\Notifications\PendingDocumentUploadedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DocumentController extends Controller
{
    /**
     * Menampilkan dokumen dengan pencarian dan filter.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'admin' && $request->query('status') === 'pending') {
            $user->unreadNotifications()
                ->where('type', PendingDocumentUploadedNotification::class)
                ->update(['read_at' => now()]);
        }

        $query = Document::with(['category', 'user']);

        // Level dan izin diverifikasi di server; list hanya menampilkan metadata yang
        // relevan, sementara membuka/mengunduh tetap melewati authorizeDocumentAccess.
        if ($user->role === 'admin_fakultas') {
            abort_if(blank($user->faculty), 403, 'Akun admin fakultas belum ditetapkan fakultasnya.');
            $query->where('access_level', 'biasa')
                ->where('visibility', '!=', 'admin_only')
                ->whereHas('category', fn ($category) => $category->where('name', 'Biasa'))
                ->forFacultyAdminVisibility($user);
        } elseif ($user->role === 'admin' && $request->input('status') !== 'pending') {
            // Dokumen Biasa dengan cakupan fakultas memiliki halaman khusus Super Admin.
            $query->whereNot(function ($facultyDocuments) {
                $facultyDocuments->where('access_level', 'biasa')
                    ->where('audience_scope', 'faculty');
            });
        } elseif ($user->role !== 'admin') {
            $query->where('visibility', '!=', 'admin_only')->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)->orWhere(function ($visible) use ($user) {
                    $visible->where('status', 'approved')
                        ->where('visibility', '!=', 'admin_only')
                        ->where(function ($levels) use ($user) {
                            $levels->whereIn('access_level', ['terbatas', 'rahasia'])
                                ->orWhere(function ($ordinary) use ($user) {
                                    $ordinary->where('access_level', 'biasa')->forAudience($user);
                                });
                        });
                });
            });
        }

        // Pencarian nomor surat, perihal, tanggal, dan tujuan surat.
        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('letter_number', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('letter_date', 'like', "%{$search}%")
                    ->orWhere('letter_recipient', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('subcategory')) {
            $query->where('subcategory', $request->input('subcategory'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $documents = $query->with([
            'accessRequests' => fn ($requests) => $requests->where('user_id', $user->id)->latest('id'),
            'authorizedUsers' => fn ($users) => $users->whereKey($user->id),
        ])->latest()->get();

        // Hanya empat kategori klasifikasi arsip.
        $categories = Category::whereIn('name', $user->role === 'admin_fakultas' ? ['Biasa'] : [
            'Biasa',
            'Terbatas',
            'Rahasia',
            'Sangat Rahasia',
        ])->orderByRaw("
            CASE name
                WHEN 'Biasa' THEN 1
                WHEN 'Terbatas' THEN 2
                WHEN 'Rahasia' THEN 3
                WHEN 'Sangat Rahasia' THEN 4
                ELSE 5
            END
        ")->get();
        $subcategories = Subcategory::orderBy('name')->pluck('name');

        return view('documents.index', compact(
            'documents',
            'categories',
            'subcategories'
        ));
    }

    /**
     * Menampilkan dokumen Biasa yang dibatasi per fakultas untuk Super Admin.
     */
    public function facultyDocuments(Request $request)
    {
        $validated = $request->validate([
            'faculty' => ['nullable', Rule::in(User::FACULTIES)],
            'status' => ['nullable', Rule::in(['pending', 'approved', 'rejected'])],
        ]);

        $query = Document::with(['category', 'user'])
            ->where('access_level', 'biasa')
            ->where('audience_scope', 'faculty')
            ->where('visibility', '!=', 'admin_only')
            ->whereHas('category', fn ($category) => $category->where('name', 'Biasa'));

        if (filled($validated['faculty'] ?? null)) {
            $faculty = $validated['faculty'];
            $query->where(function ($scope) use ($faculty) {
                $scope->where('documents.faculty', $faculty)
                    ->orWhere(function ($legacy) use ($faculty) {
                        $legacy->whereNull('documents.faculty')
                            ->whereHas('user', fn ($user) => $user->where('faculty', $faculty));
                    });
            });
        }

        if (filled($validated['status'] ?? null)) {
            $query->where('status', $validated['status']);
        }

        return view('documents.faculties', [
            'documents' => $query->latest()->paginate(20)->withQueryString(),
            'faculties' => User::FACULTIES,
        ]);
    }

    /**
     * Menampilkan formulir upload.
     */
    public function create()
    {
        $user = Auth::user();
        $isFacultyAdmin = $user->role === 'admin_fakultas';
        abort_if($isFacultyAdmin && blank($user->faculty), 403, 'Akun admin fakultas belum ditetapkan fakultasnya.');

        $categories = Category::whereIn('name', $isFacultyAdmin ? ['Biasa'] : [
            'Biasa',
            'Terbatas',
            'Rahasia',
            'Sangat Rahasia',
        ])->orderBy('name')->get();

        $subcategories = Subcategory::orderBy('name')->pluck('name');
        $faculties = User::FACULTIES;

        return view('documents.create', compact('categories', 'subcategories', 'faculties', 'isFacultyAdmin'));
    }

    /**
     * Menyimpan dokumen baru.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $isFacultyAdmin = $user->role === 'admin_fakultas';
        abort_if($isFacultyAdmin && blank($user->faculty), 403, 'Akun admin fakultas belum ditetapkan fakultasnya.');
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'access_level' => ['required', Rule::in($isFacultyAdmin ? ['biasa'] : ['biasa', 'terbatas', 'rahasia', 'sangat_rahasia'])],
            'subcategory' => ['required', 'string', Rule::exists('subcategories', 'name')],
            'physical_location' => ['nullable', 'string', 'max:255'],
            'file' => ['required', 'file', 'mimes:pdf', 'max:20480'],
            'letter_number' => ['nullable', 'string', 'max:255'],
            'letter_date' => ['nullable', 'date'],
            'letter_recipient' => ['nullable', 'string', 'max:255'],
            'expires_at' => ['nullable', 'date'],
            'faculty' => ['nullable', Rule::in(User::FACULTIES)],
            'audience_scope' => [
                Rule::requiredIf(fn () => $request->input('access_level') === 'biasa'
                    && ! ($user->role === 'admin' && blank($request->input('faculty')))),
                'nullable',
                Rule::in(['all', 'faculty']),
            ],
        ]);

        if ($this->levelForCategory((int) $validated['category_id']) !== $validated['access_level']) {
            return back()->withInput()->withErrors(['category_id' => 'Kategori dan tingkat akses dokumen harus sesuai.']);
        }

        $documentFaculty = $user->role === 'admin' ? ($validated['faculty'] ?? null) : $user->faculty;
        if ($user->role === 'admin' && blank($documentFaculty)) {
            $validated['audience_scope'] = 'all';
        }
        if ($validated['access_level'] === 'biasa' && $validated['audience_scope'] === 'faculty' && blank($documentFaculty)) {
            return back()->withInput()->withErrors(['faculty' => 'Fakultas diperlukan untuk membatasi dokumen ke fakultas pengunggah.']);
        }

        $path = $request->file('file')->store('documents', 'local');

        try {
            $uploadedFile = $request->file('file');
            $document = DB::transaction(function () use ($validated, $path, $uploadedFile, $user, $documentFaculty) {
                $document = Document::create([
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'category_id' => $validated['category_id'],
                    'access_level' => $validated['access_level'],
                    'subcategory' => $validated['subcategory'],
                    'physical_location' => $validated['physical_location'] ?? null,
                    'user_id' => Auth::id(),
                    'faculty' => $documentFaculty,
                    'audience_scope' => $validated['audience_scope'] ?? 'all',
                    'file_path' => $path,
                    'file_disk' => 'local',
                    'file_name' => $uploadedFile->getClientOriginalName(),
                    'file_size' => (int) $uploadedFile->getSize(),
                    'letter_number' => $validated['letter_number'] ?? null,
                    'letter_date' => $validated['letter_date'] ?? null,
                    'letter_recipient' => $validated['letter_recipient'] ?? null,
                    'expires_at' => $validated['expires_at'] ?? null,
                    'status' => in_array($user->role, ['admin', 'admin_fakultas'], true) ? 'approved' : 'pending',
                ]);

                $this->logActivity(
                    'Upload dokumen',
                    'Mengunggah dokumen: ' . $document->title
                );

                return $document;
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($path);
            throw $e;
        }

        if ($document->status === 'pending') {
            try {
                User::where('role', 'admin')->get()->each(function (User $admin) use ($document, $user) {
                    try {
                        $admin->notify(new PendingDocumentUploadedNotification(
                            $document->id,
                            $document->title,
                            $user->name,
                        ));
                    } catch (\Throwable $e) {
                        report($e);
                    }
                });
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()
            ->route('documents.index')
            ->with('success', in_array($user->role, ['admin', 'admin_fakultas'], true)
                ? 'Dokumen berhasil diunggah dan langsung disetujui.'
                : 'Dokumen berhasil diunggah dan menunggu persetujuan admin.');
    }

    /**
     * Menampilkan detail dokumen.
     */
    public function show(Document $document)
    {
        $this->authorizeDocumentAccess($document);

        $document->load(['category', 'user']);

        return view('documents.show', compact('document'));
    }

    /**
     * Membuka PDF di browser.
     */
    public function view(Document $document)
    {
        $this->authorizeDocumentAccess($document);

        if (
            !$document->file_path ||
            !Storage::disk($document->file_disk ?: 'public')->exists($document->file_path)
        ) {
            return back()->with('error', 'File dokumen tidak ditemukan.');
        }

        return response()->file(
            Storage::disk($document->file_disk ?: 'public')->path($document->file_path),
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' .
                    basename($document->file_path) . '"',
            ]
        );
    }

    /**
     * Menampilkan formulir edit.
     */
    public function edit(Document $document)
    {
        $this->authorizeDocumentManagement($document);
        $isFacultyAdmin = Auth::user()->role === 'admin_fakultas';
        $isRejectedResubmission = Auth::user()->role !== 'admin'
            && (int) $document->user_id === (int) Auth::id()
            && $document->status === 'rejected';

        $categories = Category::whereIn('name', $isFacultyAdmin ? ['Biasa'] : [
            'Biasa',
            'Terbatas',
            'Rahasia',
            'Sangat Rahasia',
        ])->orderBy('name')->get();

        $subcategories = Subcategory::orderBy('name')->pluck('name');
        $faculties = User::FACULTIES;

        return view('documents.edit', compact(
            'document',
            'categories',
            'subcategories',
            'faculties',
            'isFacultyAdmin',
            'isRejectedResubmission'
        ));
    }

    /**
     * Memperbarui dokumen.
     */
    public function update(Request $request, Document $document)
    {
        $this->authorizeDocumentManagement($document);
        $user = Auth::user();
        $isRejectedResubmission = $user->role !== 'admin'
            && (int) $document->user_id === (int) $user->id
            && $document->status === 'rejected';

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => $user->role === 'admin_fakultas'
                ? ['required', Rule::exists('categories', 'id')->where('name', 'Biasa')]
                : ['required', 'exists:categories,id'],
            'subcategory' => ['nullable', 'string', Rule::exists('subcategories', 'name')],
            'physical_location' => ['nullable', 'string', 'max:255'],
            'file' => [$isRejectedResubmission ? 'required' : 'nullable', 'file', 'mimes:pdf', 'max:20480'],
            'letter_number' => ['nullable', 'string', 'max:255'],
            'letter_date' => ['nullable', 'date'],
            'letter_recipient' => ['nullable', 'string', 'max:255'],
            'expires_at' => ['nullable', 'date'],
            'faculty' => ['nullable', Rule::in(User::FACULTIES)],
            'audience_scope' => ['nullable', Rule::in(['all', 'faculty'])],
        ]);

        if (in_array(Auth::user()->role, ['admin', 'admin_fakultas'], true)) {
            $validated['faculty'] = $validated['faculty'] ?? null;
            $nextFaculty = Auth::user()->role === 'admin'
                ? $validated['faculty']
                : Auth::user()->faculty;
            $nextAudience = $validated['audience_scope'] ?? $document->audience_scope ?? 'all';
            if (Auth::user()->role === 'admin' && blank($nextFaculty)) {
                $nextAudience = 'all';
            }
            if ($this->levelForCategory((int) $validated['category_id']) === 'biasa' && $nextAudience === 'faculty' && blank($nextFaculty)) {
                return back()->withInput()->withErrors(['faculty' => 'Fakultas diperlukan untuk membatasi dokumen ke fakultas pengunggah.']);
            }
            $validated['faculty'] = $nextFaculty;
            $validated['audience_scope'] = $nextAudience;
        } else {
            unset($validated['faculty'], $validated['audience_scope']);
        }

        $validated['access_level'] = $this->levelForCategory((int) $validated['category_id']);

        $oldPath = $document->file_path;
        $oldDisk = $document->file_disk ?: 'public';
        $newPath = null;
        if ($request->hasFile('file')) {
            $uploadedFile = $request->file('file');
            $newPath = $uploadedFile->store('documents', 'local');
            $validated['file_path'] = $newPath;
            $validated['file_disk'] = 'local';
            $validated['file_name'] = $uploadedFile->getClientOriginalName();
            $validated['file_size'] = (int) $uploadedFile->getSize();
        }

        try {
            DB::transaction(function () use ($document, $validated, $isRejectedResubmission) {
                if ($isRejectedResubmission) {
                    $validated['status'] = 'pending';
                    $validated['rejection_reason'] = null;
                }

                $document->update($validated);

                $this->logActivity(
                    $isRejectedResubmission ? 'Kirim ulang revisi dokumen' : 'Edit dokumen',
                    ($isRejectedResubmission ? 'Mengirim ulang dokumen untuk review: ' : 'Memperbarui dokumen: ') . $document->title
                );
            });
        } catch (\Throwable $e) {
            if ($newPath) {
                Storage::disk('local')->delete($newPath);
            }

            throw $e;
        }

        if ($newPath && $oldPath) {
            Storage::disk($oldDisk)->delete($oldPath);
        }

        if ($isRejectedResubmission) {
            try {
                User::where('role', 'admin')->get()->each(function (User $admin) use ($document, $user) {
                    try {
                        $admin->notify(new PendingDocumentUploadedNotification(
                            $document->id,
                            $document->title,
                            $user->name,
                            true,
                        ));
                    } catch (\Throwable $e) {
                        report($e);
                    }
                });
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()
            ->route('documents.index')
            ->with('success', $isRejectedResubmission
                ? 'Revisi berhasil dikirim ulang dan berstatus Menunggu Review.'
                : 'Dokumen berhasil diperbarui.');
    }

    /**
     * Menghapus dokumen beserta file PDF.
     */
    public function destroy(Document $document)
    {
        $this->authorizeDocumentManagement($document);

        $title = $document->title;
        $path = $document->file_path;
        $disk = $document->file_disk ?: 'public';

        DB::transaction(function () use ($document, $title) {
            $this->logActivity(
                'Hapus dokumen',
                'Menghapus dokumen: ' . $title
            );

            $document->delete();
        });

        if ($path) {
            Storage::disk($disk)->delete($path);
        }

        return redirect()
            ->route('documents.index')
            ->with('success', 'Dokumen dan file PDF berhasil dihapus.');
    }

    /**
     * Mengunduh dokumen PDF.
     */
    public function download(Document $document)
    {
        $this->authorizeDocumentAccess($document);

        if (
            !$document->file_path ||
            !Storage::disk($document->file_disk ?: 'public')->exists($document->file_path)
        ) {
            return back()->with('error', 'File dokumen tidak ditemukan.');
        }

        $this->logActivity(
            'Download dokumen',
            'Mengunduh dokumen: ' . $document->title
        );

        return Storage::disk($document->file_disk ?: 'public')->download(
            $document->file_path,
            basename($document->file_path)
        );
    }

    /**
     * Menyetujui atau menolak dokumen.
     */
    public function updateStatus(Request $request, Document $document)
    {
        if (!Auth::user() || Auth::user()->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat memproses dokumen.');
        }

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['approved', 'rejected']),
            ],
            'reason' => [
                'required_if:status,rejected',
                'nullable',
                'string',
                'min:5',
                'max:1000',
            ],
        ]);

        $document->status = $validated['status'];

        if ($validated['status'] === 'rejected') {
            $document->rejection_reason = $validated['reason'] ?? null;
        } else {
            $document->rejection_reason = null;
        }

        $document->save();

        $this->logActivity(
            $validated['status'] === 'approved'
                ? 'Setujui dokumen'
                : 'Tolak dokumen',
            ($validated['status'] === 'approved'
                ? 'Menyetujui dokumen: '
                : 'Menolak dokumen: ') . $document->title .
                (
                    $validated['status'] === 'rejected'
                        ? '. Alasan: ' . ($validated['reason'] ?? '-')
                        : ''
                )
        );

        return redirect()
            ->route('documents.index')
            ->with(
                'success',
                $validated['status'] === 'approved'
                    ? 'Dokumen berhasil disetujui.'
                    : 'Dokumen berhasil ditolak.'
            );
    }

    /**
     * Rekap jumlah dokumen masuk per kategori per bulan.
     * Perhitungan memakai created_at (tanggal upload).
     * Khusus admin.
     */
    public function monthlyRecap(Request $request)
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403
        );

        $bulan = (int) $request->input('bulan', now()->month);
        $tahun = (int) $request->input('tahun', now()->year);

        if ($bulan < 1 || $bulan > 12) {
            $bulan = now()->month;
        }

        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = now()->year;
        }

        $namaKategori = [
            'Biasa',
            'Terbatas',
            'Rahasia',
            'Sangat Rahasia',
        ];

        $categories = Category::whereIn('name', $namaKategori)
            ->orderByRaw("
                CASE name
                    WHEN 'Biasa' THEN 1
                    WHEN 'Terbatas' THEN 2
                    WHEN 'Rahasia' THEN 3
                    WHEN 'Sangat Rahasia' THEN 4
                    ELSE 5
                END
            ")
            ->get();

        $rekapQuery = Document::query()
            ->selectRaw('category_id, COUNT(*) as total')
            ->whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->whereIn('category_id', $categories->pluck('id'))
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        $rekap = $categories->map(function ($category) use ($rekapQuery) {
            return [
                'nama' => $category->name,
                'total' => (int) ($rekapQuery[$category->id] ?? 0),
            ];
        });

        $totalDokumen = $rekap->sum('total');

        $daftarBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        return view('documents.recap', compact(
            'bulan',
            'tahun',
            'categories',
            'rekap',
            'totalDokumen',
            'daftarBulan'
        ));
    }

    public function editSettings(Document $document)
    {
        abort_unless(Auth::user()?->role === 'admin', 403);
        $document->load(['authorizedUsers' => fn ($users) => $users->whereNull('document_user_access.revoked_at')]);
        $users = \App\Models\User::where('role', 'user')->orderBy('name')->get();
        return view('documents.settings', compact('document', 'users'));
    }

    public function updateSettings(Request $request, Document $document)
    {
        abort_unless(Auth::user()?->role === 'admin', 403);
        $data = $request->validate([
            'access_level' => ['required', Rule::in(['biasa', 'terbatas', 'rahasia', 'sangat_rahasia'])],
            'expires_at' => ['nullable', 'date', 'after_or_equal:today'],
            'authorized_user_ids' => ['nullable', 'array'],
            'authorized_user_ids.*' => ['integer', Rule::exists('users', 'id')->where('role', 'user')],
        ]);
        DB::transaction(function () use ($document, $data) {
            $categoryName = match ($data['access_level']) {
                'biasa' => 'Biasa', 'terbatas' => 'Terbatas', 'rahasia' => 'Rahasia', 'sangat_rahasia' => 'Sangat Rahasia',
            };
            $categoryId = Category::where('name', $categoryName)->value('id');
            if (!$categoryId) throw new \RuntimeException('Kategori klasifikasi tidak tersedia.');
            $document->update(['category_id' => $categoryId, 'access_level' => $data['access_level'], 'expires_at' => $data['expires_at'] ?? null]);
            $selected = in_array($data['access_level'], ['terbatas', 'rahasia'], true)
                ? collect($data['authorized_user_ids'] ?? [])->map(fn ($id) => (int) $id)->unique()
                : collect();
            $current = DB::table('document_user_access')->where('document_id', $document->id)->whereNull('revoked_at')->pluck('user_id');
            foreach ($current->diff($selected) as $userId) {
                DB::table('document_user_access')->where('document_id', $document->id)->where('user_id', $userId)->whereNull('revoked_at')->update(['revoked_at' => now(), 'revoked_by' => Auth::id(), 'updated_at' => now()]);
                DB::table('document_access_requests')->where('document_id', $document->id)->where('user_id', $userId)->where('status', 'approved')->update(['status' => 'revoked', 'decided_by' => Auth::id(), 'decided_at' => now(), 'decision_note' => 'Izin akses dicabut Admin.', 'updated_at' => now()]);
                if ($recipient = \App\Models\User::find($userId)) $recipient->notify(new \App\Notifications\DocumentAccessNotification('Akses dokumen dicabut', 'Akses Anda untuk dokumen "'.$document->title.'" telah dicabut Admin.', $document->id, 'access-requests.mine'));
            }
            foreach ($selected->diff($current) as $userId) {
                DB::table('document_user_access')->updateOrInsert(['document_id' => $document->id, 'user_id' => $userId], ['granted_by' => Auth::id(), 'revoked_at' => null, 'revoked_by' => null, 'created_at' => now(), 'updated_at' => now()]);
                if ($recipient = \App\Models\User::find($userId)) $recipient->notify(new \App\Notifications\DocumentAccessNotification('Akses dokumen diberikan', 'Admin memberi Anda akses ke dokumen "'.$document->title.'".', $document->id, 'documents.show'));
            }
        });
        return redirect()->route('documents.index')->with('success', 'Pengaturan akses dokumen berhasil disimpan.');
    }

    /**
     * Memeriksa hak akses untuk melihat dokumen.
     */
    private function authorizeDocumentAccess(Document $document): void
    {
        $user = Auth::user();

        if (!$user) {
            abort(403);
        }

        if ($user->role === 'admin') {
            return;
        }

        if ($user->role === 'admin_fakultas') {
            $documentFaculty = $document->faculty ?: $document->user()->value('faculty');
            $withinAudience = $documentFaculty === $user->faculty
                || ($document->audience_scope === 'all' && $document->status === 'approved');
            abort_unless(
                $document->access_level === 'biasa'
                    && $document->category()->where('name', 'Biasa')->exists()
                    && $document->visibility !== 'admin_only'
                    && filled($user->faculty)
                    && $withinAudience,
                403,
                'Admin fakultas hanya dapat melihat dokumen Biasa yang jangkauannya mencakup akunnya.'
            );

            return;
        }

        if ($document->visibility === 'admin_only') {
            abort(403, 'Dokumen ini hanya dapat diakses oleh Admin.');
        }
        if ((int) $document->user_id === (int) $user->id) {
            return;
        }
        if ($document->status !== 'approved') {
            abort(403, 'Dokumen ini belum disetujui atau tidak dapat diakses.');
        }
        $level = $document->access_level ?: strtolower(str_replace(' ', '_', optional($document->category)->name ?? 'biasa'));
        if ($level === 'sangat_rahasia') {
            abort(403, 'Dokumen Sangat Rahasia hanya dapat diakses Admin dan pemiliknya.');
        }
        if ($level === 'biasa') {
            if ($document->audience_scope === 'faculty') {
                $documentFaculty = $document->faculty ?: $document->user()->value('faculty');
                abort_unless($user->faculty && $documentFaculty === $user->faculty, 403, 'Dokumen ini hanya untuk fakultas pengunggah.');
            }
            return;
        }
        $hasGrant = DB::table('document_user_access')->where('document_id', $document->id)
            ->where('user_id', $user->id)->whereNull('revoked_at')->exists();
        if (!$hasGrant) abort(403, 'Akses dokumen ini memerlukan persetujuan Admin.');
    }

    /**
     * Memeriksa hak edit dan hapus.
     */
    private function authorizeDocumentManagement(Document $document): void
    {
        $user = Auth::user();

        if (!$user) {
            abort(403);
        }

        if ($user->role === 'admin') {
            return;
        }

        if ($user->role === 'admin_fakultas') {
            abort_unless(
                $document->canBeManagedByFacultyAdmin($user),
                403,
                'Admin Fakultas hanya dapat mengubah dokumen Biasa yang termasuk dalam jangkauan akunnya.'
            );

            return;
        }

        if (
            (int) $document->user_id === (int) $user->id &&
            in_array($document->status, ['pending', 'rejected'], true)
        ) {
            return;
        }

        abort(403, 'Kamu tidak memiliki izin untuk mengubah dokumen ini.');
    }

    private function levelForCategory(int $categoryId): string
    {
        $name = Category::whereKey($categoryId)->value('name');
        return match ($name) {
            'Biasa' => 'biasa',
            'Terbatas' => 'terbatas',
            'Rahasia' => 'rahasia',
            'Sangat Rahasia' => 'sangat_rahasia',
            default => 'biasa',
        };
    }

    /**
     * Mencatat aktivitas pengguna.
     */
    private function logActivity(string $action, string $description): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'description' => $description,
            'ip_address' => request()->ip(),
        ]);
    }
}
