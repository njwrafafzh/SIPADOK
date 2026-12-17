```blade
<x-app-layout>
    @php
        $user = Auth::user();
        $isAdmin = $user && $user->role === 'admin';
        $isFacultyAdmin = $user && $user->role === 'admin_fakultas';
        $canManageDocument = $isAdmin || ($isFacultyAdmin && $document->canBeManagedByFacultyAdmin($user));

        // Mengambil kategori akses dari kolom access_level.
        // Jika data lama belum memilikinya, gunakan visibility sebagai fallback.
        $accessLevel = strtolower(
            $document->access_level
            ?? $document->visibility
            ?? 'biasa'
        );

        $accessLabels = [
            'biasa' => 'Biasa',
            'public' => 'Biasa',
            'terbatas' => 'Terbatas',
            'restricted' => 'Terbatas',
            'rahasia' => 'Rahasia',
            'confidential' => 'Rahasia',
            'sangat_rahasia' => 'Sangat Rahasia',
            'sangat rahasia' => 'Sangat Rahasia',
            'top_secret' => 'Sangat Rahasia',
            'admin_only' => 'Sangat Rahasia',
        ];

        $accessColors = [
            'biasa' => 'border-color:#bbf7d0;background-color:#f0fdf4;color:#166534',
            'public' => 'border-color:#bbf7d0;background-color:#f0fdf4;color:#166534',
            'terbatas' => 'border-color:#fde68a;background-color:#fefce8;color:#854d0e',
            'restricted' => 'border-color:#fde68a;background-color:#fefce8;color:#854d0e',
            'rahasia' => 'border-color:#fed7aa;background-color:#fff7ed;color:#9a3412',
            'confidential' => 'border-color:#fed7aa;background-color:#fff7ed;color:#9a3412',
            'sangat_rahasia' => 'border-color:#fecaca;background-color:#fef2f2;color:#991b1b',
            'sangat rahasia' => 'border-color:#fecaca;background-color:#fef2f2;color:#991b1b',
            'top_secret' => 'border-color:#fecaca;background-color:#fef2f2;color:#991b1b',
            'admin_only' => 'border-color:#fecaca;background-color:#fef2f2;color:#991b1b',
        ];

        $accessDescriptions = [
            'biasa' => $document->audience_scope === 'faculty' ? 'Dokumen tersedia untuk pengguna dari fakultas yang sama setelah disetujui.' : 'Dokumen tersedia untuk semua pengguna SIPADOK setelah disetujui.',
            'public' => $document->audience_scope === 'faculty' ? 'Dokumen tersedia untuk pengguna dari fakultas yang sama setelah disetujui.' : 'Dokumen tersedia untuk semua pengguna SIPADOK setelah disetujui.',
            'terbatas' => 'Dokumen hanya dapat diakses pengguna yang telah diberi izin oleh Admin.',
            'restricted' => 'Dokumen hanya dapat diakses pengguna yang telah diberi izin oleh Admin.',
            'rahasia' => 'Dokumen hanya dapat diakses Admin dan pengguna yang diberi izin.',
            'confidential' => 'Dokumen hanya dapat diakses Admin dan pengguna yang diberi izin.',
            'sangat_rahasia' => 'Dokumen hanya dapat diakses Admin dan pengguna yang secara eksplisit diberi izin.',
            'sangat rahasia' => 'Dokumen hanya dapat diakses Admin dan pengguna yang secara eksplisit diberi izin.',
            'top_secret' => 'Dokumen hanya dapat diakses Admin dan pengguna yang secara eksplisit diberi izin.',
            'admin_only' => 'Dokumen hanya dapat diakses Admin dan pengguna yang secara eksplisit diberi izin.',
        ];

        $accessLabel = $accessLabels[$accessLevel] ?? ucfirst(str_replace('_', ' ', $accessLevel));
        $accessColor = $accessColors[$accessLevel] ?? 'border-color:#e5e7eb;background-color:#f9fafb;color:#374151';
        $accessDescription = $accessDescriptions[$accessLevel] ?? 'Hak akses dokumen mengikuti pengaturan Admin.';

        $statusLabels = [
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'pending' => 'Menunggu Review',
        ];

        $statusColors = [
            'approved' => 'border-green-200 bg-green-50 text-green-700',
            'rejected' => 'border-red-200 bg-red-50 text-red-700',
            'pending' => 'border-amber-200 bg-amber-50 text-amber-700',
        ];

        $statusLabel = $statusLabels[$document->status] ?? ucfirst($document->status);
        $statusColor = $statusColors[$document->status] ?? 'border-gray-200 bg-gray-50 text-gray-700';

        // Menampilkan tombol untuk Admin atau dokumen yang sudah disetujui.
        // Pembatasan izin khusus tetap harus diterapkan pada controller.
        $canOpenDocument = $isAdmin || $isFacultyAdmin || $document->status === 'approved';

        $letterNumber = $document->letter_number ?? null;
        $letterDate = $document->letter_date ?? null;
        $letterRecipient = $document->letter_recipient ?? null;
    @endphp

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="mb-6">
                <a
                    href="{{ route('documents.index') }}"
                    class="inline-flex items-center gap-2 text-sm font-semibold text-blue-700 transition hover:text-blue-900"
                >
                    <span aria-hidden="true">←</span>
                    Kembali ke Dokumen
                </a>

                <div class="mt-4">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-blue-600">
                        SIPADOK · Sistem Arsip Digital
                    </p>

                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                        Detail Dokumen
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Informasi dokumen, klasifikasi akses, dan status persetujuan.
                    </p>
                </div>
            </div>

            {{-- KARTU UTAMA --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                {{-- JUDUL DAN KATEGORI AKSES --}}
                <div class="border-b border-slate-200 px-6 py-7 sm:px-8">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0 flex-1">
                            <div class="mb-3 flex flex-wrap items-center gap-2">
                                <span class="inline-flex rounded-full border px-3 py-1 text-xs font-bold" style="{{ $accessColor }}">
                                    {{ $accessLabel }}
                                </span>

                                <span class="inline-flex rounded-full border px-3 py-1 text-xs font-semibold {{ $statusColor }}">
                                    {{ $statusLabel }}
                                </span>
                            </div>

                            <h2 class="break-words text-2xl font-bold leading-snug text-slate-900">
                                {{ $document->title }}
                            </h2>

                            <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-600">
                                {{ $document->description ?: 'Tidak ada ringkasan atau deskripsi dokumen.' }}
                            </p>
                        </div>

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl
                            @if (in_array($accessLevel, ['biasa', 'public']))
                                bg-green-100 text-green-700
                            @elseif (in_array($accessLevel, ['terbatas', 'restricted']))
                                bg-blue-100 text-blue-700
                            @elseif (in_array($accessLevel, ['rahasia', 'confidential']))
                                bg-amber-100 text-amber-700
                            @else
                                bg-red-100 text-red-700
                            @endif
                        ">
                            @if (in_array($accessLevel, ['biasa', 'public']))
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m9-9H3"/>
                                </svg>
                            @elseif (in_array($accessLevel, ['terbatas', 'restricted']))
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 018 0v3"/>
                                </svg>
                            @else
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/>
                                </svg>
                            @endif
                        </div>
                    </div>

                    {{-- PENJELASAN AKSES --}}
                    <div class="mt-6 rounded-xl border p-4" style="{{ $accessColor }}">
                        <p class="text-sm font-bold">
                            Hak Akses: {{ $accessLabel }}
                        </p>
                        <p class="mt-1 text-sm leading-6">
                            {{ $accessDescription }}
                        </p>
                    </div>
                </div>

                {{-- INFORMASI DOKUMEN --}}
                <div class="px-6 py-7 sm:px-8">
                    <h3 class="mb-5 text-base font-bold text-slate-900">
                        Informasi Dokumen
                    </h3>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                        {{-- Kategori Arsip --}}
                        <div class="rounded-xl border border-slate-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Kategori Arsip
                            </p>
                            <p class="mt-2 text-sm font-semibold text-slate-800">
                                {{ $document->category->name ?? '-' }}
                            </p>
                        </div>

                        {{-- Subkategori Bidang --}}
                        <div class="rounded-xl border border-slate-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Subkategori Bidang
                            </p>
                            <p class="mt-2 text-sm font-semibold text-slate-800">
                                {{ $document->subcategory ?: '-' }}
                            </p>
                        </div>

                        {{-- Letak Dokumen Fisik --}}
                        <div class="rounded-xl border border-slate-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Letak Dokumen Fisik
                            </p>
                            <p class="mt-2 break-words text-sm font-semibold text-slate-800">
                                {{ $document->physical_location ?: 'Belum dicatat' }}
                            </p>
                        </div>

                        {{-- Nomor Surat --}}
                        <div class="rounded-xl border border-slate-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Nomor Surat
                            </p>
                            <p class="mt-2 break-words text-sm font-semibold text-slate-800">
                                {{ $letterNumber ?: '-' }}
                            </p>
                        </div>

                        {{-- Tanggal Surat --}}
                        <div class="rounded-xl border border-slate-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Tanggal Surat
                            </p>
                            <p class="mt-2 text-sm font-semibold text-slate-800">
                                @if ($letterDate)
                                    {{ \Illuminate\Support\Carbon::parse($letterDate)->format('d/m/Y') }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>

                        {{-- Tujuan Surat --}}
                        <div class="rounded-xl border border-slate-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Tujuan Surat
                            </p>
                            <p class="mt-2 break-words text-sm font-semibold text-slate-800">
                                {{ $letterRecipient ?: '-' }}
                            </p>
                        </div>

                        {{-- Nama File --}}
                        <div class="rounded-xl border border-slate-200 p-4 sm:col-span-2">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Nama File PDF
                            </p>
                            <p class="mt-2 break-all text-sm font-semibold text-slate-800">
                                {{ $document->file_name ?: '-' }}
                            </p>
                        </div>

                        {{-- Ukuran File --}}
                        <div class="rounded-xl border border-slate-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Ukuran File
                            </p>
                            <p class="mt-2 text-sm font-semibold text-slate-800">
                                {{ number_format(($document->file_size ?? 0) / 1024 / 1024, 2) }} MB
                            </p>
                        </div>

                        {{-- Batas Ukuran --}}
                        <div class="rounded-xl border border-slate-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Maksimal Ukuran Kategori
                            </p>
                            <p class="mt-2 text-sm font-semibold text-slate-800">
                                {{ $document->category->max_file_size_mb ?? '-' }} MB
                            </p>
                        </div>

                        {{-- Pengunggah --}}
                        <div class="rounded-xl border border-slate-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Diunggah Oleh
                            </p>
                            <p class="mt-2 text-sm font-semibold text-slate-800">
                                {{ $document->user->name ?? '-' }}
                            </p>
                        </div>

                        {{-- Tanggal Upload --}}
                        <div class="rounded-xl border border-slate-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Tanggal Upload
                            </p>
                            <p class="mt-2 text-sm font-semibold text-slate-800">
                                {{ $document->created_at?->format('d/m/Y H:i') ?? '-' }}
                            </p>
                        </div>

                        {{-- Masa Tampil --}}
                        <div class="rounded-xl border border-slate-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Masa Tampil
                            </p>
                            <p class="mt-2 text-sm font-semibold text-slate-800">
                                @if ($document->retention_years === null)
                                    Selamanya
                                @else
                                    {{ $document->retention_years }} tahun
                                @endif
                            </p>
                        </div>

                        {{-- Tanggal Kedaluwarsa --}}
                        <div class="rounded-xl border border-slate-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Tanggal Kedaluwarsa
                            </p>
                            <p class="mt-2 text-sm font-semibold text-slate-800">
                                {{ $document->expires_at?->format('d/m/Y') ?? 'Tidak ditentukan' }}
                            </p>
                        </div>

                        {{-- Terakhir Diperbarui --}}
                        <div class="rounded-xl border border-slate-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Terakhir Diperbarui
                            </p>
                            <p class="mt-2 text-sm font-semibold text-slate-800">
                                {{ $document->updated_at?->format('d/m/Y H:i') ?? '-' }}
                            </p>
                        </div>
                    </div>

                    {{-- ALASAN PENOLAKAN --}}
                    @if (
                        $isAdmin &&
                        $document->status === 'rejected' &&
                        $document->rejection_reason
                    )
                        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-5">
                            <h3 class="text-sm font-bold text-red-800">
                                Alasan Penolakan
                            </h3>
                            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-red-700">
                                {{ $document->rejection_reason }}
                            </p>
                        </div>
                    @endif
                </div>

                {{-- TOMBOL AKSI --}}
                <div class="flex flex-wrap gap-3 border-t border-slate-200 bg-slate-50 px-6 py-5 sm:px-8">

                    @if ($canOpenDocument)
                        <a
                            href="{{ route('documents.view', $document) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-700"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            Lihat Dokumen
                        </a>

                        <a
                            href="{{ route('documents.download', $document) }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-violet-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-violet-700"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0l-4-4m4 4l4-4"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 16v4h14v-4"/>
                            </svg>
                            Download PDF
                        </a>
                    @else
                        <div class="w-full rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm leading-6 text-amber-800">
                            Dokumen belum disetujui Admin sehingga belum dapat dilihat atau diunduh.
                        </div>
                    @endif

                    @if ($canManageDocument)
                        <a
                            href="{{ route('documents.edit', $document) }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-sky-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-sky-700"
                        >
                            Edit Dokumen
                        </a>

                        @if ($isAdmin && \Illuminate\Support\Facades\Route::has('documents.settings.edit'))
                            <a
                                href="{{ route('documents.settings.edit', $document) }}"
                                class="inline-flex items-center justify-center gap-2 rounded-xl border border-indigo-200 bg-indigo-50 px-5 py-3 text-sm font-bold text-indigo-700 transition hover:bg-indigo-100"
                            >
                                Pengaturan Akses
                            </a>
                        @endif

                        <form method="POST" action="{{ route('documents.destroy', $document) }}" onsubmit="return confirm('Yakin ingin menghapus dokumen ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-5 py-3 text-sm font-bold text-rose-700 transition hover:bg-rose-100">
                                Hapus Dokumen
                            </button>
                        </form>
                    @endif

                    @if ($user && $user->role !== 'admin' && (int) $document->user_id === (int) $user->id && $document->status === 'rejected')
                        <a
                            href="{{ route('documents.edit', $document) }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-sky-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-sky-800"
                        >
                            Revisi dan Kirim Ulang
                        </a>
                    @endif

                    <a
                        href="{{ route('documents.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-100"
                    >
                        Kembali
                    </a>
                </div>
            </div>

            <p class="mt-5 text-center text-xs text-slate-400">
                SIPADOK · Sistem Pengelolaan Arsip Dokumen
            </p>
        </div>
    </div>
</x-app-layout>
```
