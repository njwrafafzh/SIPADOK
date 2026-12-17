<x-app-layout>
    @php
        $isFacultyAdmin = Auth::user()->role === 'admin_fakultas';
    @endphp
    <div class="space-y-6">

        {{-- HEADER --}}
        <section class="flex flex-col justify-between gap-4 rounded-xl bg-gradient-to-r from-sky-200 via-sky-100 to-pink-100 p-5 text-slate-800 shadow-sm sm:flex-row sm:items-center sm:p-6">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-700">
                    Portal Arsip Digital
                </p>
                <h1 class="mt-2 text-2xl font-bold">Dokumen Arsip</h1>
                <p class="mt-2 max-w-2xl text-xs leading-5 text-slate-600 sm:text-sm">
                    @if (Auth::user()->role === 'admin')
                        Kelola arsip, periksa dokumen baru, dan proses persetujuan.
                    @elseif ($isFacultyAdmin)
                        Kelola dokumen Biasa untuk {{ Auth::user()->faculty }}. Anda dapat mengunggah, mengedit, dan menghapus dokumen fakultas.
                    @else
                        Cari dokumen yang tersedia dan pantau status unggahan Anda.
                    @endif
                </p>
            </div>

            {{-- TOMBOL HEADER --}}
            <div class="flex shrink-0 flex-col gap-2 sm:flex-row">
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('documents.recap') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-lg bg-sky-600 px-4 py-3 text-xs font-bold text-white transition hover:bg-sky-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                            <path d="M9 17V9"/>
                            <path d="M15 17V5"/>
                        </svg>
                        Rekap Dokumen
                    </a>
                @endif

                <a href="{{ route('documents.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-lg bg-sky-600 px-4 py-3 text-xs font-bold text-white transition hover:bg-sky-700">
                    + Unggah Dokumen Baru
                </a>
            </div>
        </section>

        {{-- PESAN --}}
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('info'))
            <div class="mb-5 rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-800">{{ session('info') }}</div>
        @endif

        @if (session('error') || $errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-800">
                @if (session('error'))
                    <p>{{ session('error') }}</p>
                @endif

                @if ($errors->any())
                    <p class="font-bold">Terjadi kesalahan:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif

        {{-- RINGKASAN --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium text-slate-500">Dokumen Ditampilkan</p>
                <p id="visible-documents-count" class="mt-3 text-2xl font-bold text-slate-900">
                    {{ $documents->count() }}
                </p>
                <p class="mt-1 text-[11px] text-slate-500">Sesuai hasil pencarian dan filter</p>
            </div>

            <div class="rounded-xl border border-amber-200 bg-amber-50 p-5 shadow-sm">
                <p class="text-xs font-medium text-amber-700">Menunggu Review</p>
                <p id="pending-documents-count" class="mt-3 text-2xl font-bold text-amber-800">
                    {{ in_array(Auth::user()->role, ['admin', 'admin_fakultas'], true)
                        ? $documents->where('status', 'pending')->count()
                        : $documents->where('user_id', Auth::id())->where('status', 'pending')->count() }}
                </p>
                <p class="mt-1 text-[11px] text-amber-700">Dokumen dalam proses pemeriksaan</p>
            </div>

            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm">
                <p class="text-xs font-medium text-emerald-700">Disetujui</p>
                <p id="approved-documents-count" class="mt-3 text-2xl font-bold text-emerald-800">
                    {{ $documents->where('status', 'approved')->count() }}
                </p>
                <p class="mt-1 text-[11px] text-emerald-700">Dokumen telah disetujui</p>
            </div>
        </section>

        {{-- PENCARIAN DAN FILTER --}}
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-4">
                <h2 class="text-sm font-bold text-slate-800">Cari dan Filter Dokumen</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Hasil berubah otomatis saat Anda mengetik atau mengubah filter.
                </p>
            </div>

            <form id="document-filter-form"
                  action="{{ route('documents.index') }}"
                  method="GET"
                  class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-6">

                <div class="xl:col-span-2">
                    <label for="search" class="mb-2 block text-xs font-semibold text-slate-600">
                        Kata Kunci
                    </label>
                    <input id="search"
                           name="search"
                           type="search"
                           value="{{ request('search') }}"
                           autocomplete="off"
                           placeholder="Cari nomor surat, perihal, tanggal surat, atau tujuan surat..."
                           class="h-11 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 text-sm text-slate-800 focus:border-blue-500 focus:ring-blue-200">
                </div>

                <div>
                    <label for="category_id" class="mb-2 block text-xs font-semibold text-slate-600">
                        Kategori
                    </label>

                    <select name="category_id"
                            id="category_id"
                            class="h-11 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 text-sm text-slate-800 focus:border-blue-500 focus:ring-blue-200">
                        <option value="">Semua Kategori</option>

                        @foreach ($categories as $category)
                            @php
                                $namaKategori = strtolower(trim($category->name));
                            @endphp

                            @if (in_array($namaKategori, [
                                'biasa',
                                'terbatas',
                                'rahasia',
                                'sangat rahasia'
                            ]))
                                <option value="{{ $category->id }}"
                                    @selected(request('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="subcategory" class="mb-2 block text-xs font-semibold text-slate-600">
                        Subkategori
                    </label>
                    <select name="subcategory" id="subcategory"
                            class="h-11 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 text-sm text-slate-800 focus:border-blue-500 focus:ring-blue-200">
                        <option value="">Semua Subkategori</option>
                        @foreach ($subcategories as $subcategory)
                            <option value="{{ $subcategory }}" @selected(request('subcategory') === $subcategory)>{{ $subcategory }}</option>
                        @endforeach
                    </select>
                </div>

                @if (Auth::user()->role === 'admin')
                    <div>
                        <label for="status" class="mb-2 block text-xs font-semibold text-slate-600">
                            Status Dokumen
                        </label>
                        <select name="status"
                                id="status"
                                class="h-11 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 text-sm text-slate-800 focus:border-blue-500 focus:ring-blue-200">
                            <option value="">Semua Status</option>
                            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                            <option value="approved" @selected(request('status') === 'approved')>Disetujui</option>
                            <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
                        </select>
                    </div>
                @endif

                <div class="flex items-end">
                    <button type="button"
                            id="reset-document-filters"
                            class="inline-flex w-full items-center justify-center rounded-lg border border-sky-700 bg-sky-700 px-4 py-3 text-xs font-semibold text-white transition hover:border-sky-800 hover:bg-sky-800 focus:outline-none focus:ring-2 focus:ring-sky-300 focus:ring-offset-2">
                        Reset Filter
                    </button>
                </div>
            </form>
        </section>

        {{-- DAFTAR DOKUMEN PER KATEGORI --}}
        @php
            $defaultCategoryOrder = [
                'biasa' => [
                    'title' => 'Dokumen Biasa',
                    'description' => 'Akses umum setelah disetujui',
                    'headerStyle' => 'border-color:#bbf7d0;background-color:#f0fdf4',
                    'iconStyle' => 'background-color:#dcfce7;color:#15803d',
                    'countStyle' => 'background-color:#dcfce7;color:#166534',
                ],
                'terbatas' => [
                    'title' => 'Dokumen Terbatas',
                    'description' => 'Khusus pengguna yang diizinkan',
                    'headerStyle' => 'border-color:#fde68a;background-color:#fefce8',
                    'iconStyle' => 'background-color:#fef08a;color:#a16207',
                    'countStyle' => 'background-color:#fef08a;color:#854d0e',
                ],
                'rahasia' => [
                    'title' => 'Dokumen Rahasia',
                    'description' => 'Admin dan pengguna yang diberi izin',
                    'headerStyle' => 'border-color:#fed7aa;background-color:#fff7ed',
                    'iconStyle' => 'background-color:#ffedd5;color:#c2410c',
                    'countStyle' => 'background-color:#ffedd5;color:#9a3412',
                ],
                'sangat rahasia' => [
                    'title' => 'Dokumen Sangat Rahasia',
                    'description' => 'Akses khusus untuk pengguna yang secara eksplisit diizinkan',
                    'headerStyle' => 'border-color:#fecaca;background-color:#fef2f2',
                    'iconStyle' => 'background-color:#fee2e2;color:#b91c1c',
                    'countStyle' => 'background-color:#fee2e2;color:#991b1b',
                ],
            ];

            $ordinaryAudienceGroups = [
                'biasa_semua' => [
                    'title' => 'Dokumen Biasa — Semua Orang',
                    'description' => 'Dokumen Biasa dengan jangkauan semua pengguna.',
                    'headerStyle' => 'border-color:#bbf7d0;background-color:#f0fdf4',
                    'iconStyle' => 'background-color:#dcfce7;color:#15803d',
                    'countStyle' => 'background-color:#dcfce7;color:#166534',
                ],
                'biasa_fakultas' => [
                    'title' => 'Dokumen Fakultas',
                    'description' => 'Dokumen Biasa yang dibatasi untuk fakultas Anda.',
                    'headerStyle' => 'border-color:#bfdbfe;background-color:#eff6ff',
                    'iconStyle' => 'background-color:#dbeafe;color:#1d4ed8',
                    'countStyle' => 'background-color:#dbeafe;color:#1e40af',
                ],
            ];

            $categoryOrder = $isFacultyAdmin ? $ordinaryAudienceGroups : $defaultCategoryOrder;

            // Pengguna biasa mendapatkan bagian terpisah untuk arsip yang ditujukan
            // ke fakultasnya. Bagian ini diletakkan setelah kategori Sangat Rahasia.
            if (!$isFacultyAdmin && Auth::user()->role !== 'admin') {
                $categoryOrder['biasa_fakultas'] = [
                    'title' => filled(Auth::user()->faculty)
                        ? 'Dokumen Fakultas — '.Auth::user()->faculty
                        : 'Dokumen Fakultas',
                    'description' => filled(Auth::user()->faculty)
                        ? 'Dokumen Biasa yang dapat dilihat oleh pengguna dari '.Auth::user()->faculty.'.'
                        : 'Dokumen Biasa yang dibatasi untuk fakultas Anda.',
                    'headerStyle' => 'border-color:#bfdbfe;background-color:#eff6ff',
                    'iconStyle' => 'background-color:#dbeafe;color:#1d4ed8',
                    'countStyle' => 'background-color:#dbeafe;color:#1e40af',
                ];
            }

            $groupedDocuments = $documents->groupBy(function ($document) use ($isFacultyAdmin) {
                $categoryKey = strtolower(trim($document->category->name ?? 'lainnya'));

                if ($isFacultyAdmin && $categoryKey === 'biasa') {
                    return $document->audience_scope === 'faculty' ? 'biasa_fakultas' : 'biasa_semua';
                }

                if ($categoryKey === 'biasa'
                    && $document->audience_scope === 'faculty'
                    && Auth::user()->role !== 'admin') {
                    return 'biasa_fakultas';
                }

                return $categoryKey;
            });
        @endphp

        <div id="documents-groups" class="space-y-6">
            @foreach ($categoryOrder as $categoryKey => $style)
                @php
                    $categoryDocuments = $groupedDocuments->get($categoryKey, collect());
                @endphp

                <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"
                         data-category-section="{{ $categoryKey }}">

                    {{-- HEADER KELOMPOK --}}
                    <div class="flex flex-col justify-between gap-3 border-b px-5 py-4 sm:flex-row sm:items-center" style="{{ $style['headerStyle'] }}">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg" style="{{ $style['iconStyle'] }}">
                                @if (str_starts_with($categoryKey, 'biasa'))
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4.75A1.75 1.75 0 0 1 5.75 3H14l6 6v10.25A1.75 1.75 0 0 1 18.25 21h-12A2.25 2.25 0 0 1 4 18.75V4.75Z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v6h6M8 14h8M8 17h8"/>
                                    </svg>
                                @elseif ($categoryKey === 'terbatas')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v3"/>
                                    </svg>
                                @elseif ($categoryKey === 'rahasia')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v3"/>
                                    </svg>
                                @else
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 20 6v5c0 5-3.4 8.2-8 10-4.6-1.8-8-5-8-10V6l8-3Z"/>
                                        <rect x="9" y="10" width="6" height="5" rx="1"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 10V8.5a2 2 0 0 1 4 0V10"/>
                                    </svg>
                                @endif
                            </span>

                            <div>
                                <h2 class="text-sm font-bold text-slate-800">
                                    {{ $style['title'] }}
                                </h2>
                                <p class="mt-1 text-xs text-slate-600">
                                    {{ $style['description'] }}
                                </p>
                            </div>
                        </div>

                        <span class="w-fit rounded-full px-3 py-1.5 text-[10px] font-bold" style="{{ $style['countStyle'] }}"
                              data-category-count>
                            {{ $categoryDocuments->count() }} dokumen
                        </span>
                    </div>

                    {{-- ISI KELOMPOK --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-[1100px] w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">No.</th>
                                    <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Dokumen</th>
                                    <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Informasi Surat</th>
                                    <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Pengunggah</th>
                                    <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Ukuran</th>
                                    <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Status</th>

                                    @if (Auth::user()->role === 'admin')
                                        <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Review</th>
                                    @endif

                                    <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wider text-slate-500">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @forelse ($categoryDocuments as $document)
                                    <tr data-document-row
                                        data-search="{{ $document->title }} {{ $document->file_name }} {{ $document->description }} {{ $document->category->name ?? '' }} {{ $document->user->name ?? '' }} {{ $document->letter_number ?? '' }} {{ $document->letter_recipient ?? '' }} {{ $document->letter_date ?? '' }}"
                                        data-category-id="{{ $document->category_id }}"
                                        data-subcategory="{{ $document->subcategory ?? '' }}"
                                        data-status="{{ $document->status }}"
                                        data-user-id="{{ $document->user_id }}"
                                        class="transition hover:bg-slate-50/80">

                                        <td class="whitespace-nowrap px-4 py-4 text-xs text-slate-400">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="px-4 py-4">
                                            <div class="max-w-[250px]">
                                                <p class="text-xs font-semibold leading-5 text-slate-800">
                                                    {{ $document->title }}
                                                </p>
                                                @if (Auth::user()->role !== 'admin')
                                                    <p class="mt-1">
                                                        @php
                                                            $documentCategoryStyle = match ($categoryKey) {
                                                                'biasa' => 'background-color:#dcfce7;color:#166534',
                                                                'terbatas' => 'background-color:#fef08a;color:#854d0e',
                                                                'rahasia' => 'background-color:#ffedd5;color:#9a3412',
                                                                'sangat rahasia' => 'background-color:#fee2e2;color:#991b1b',
                                                                default => 'background-color:#eaf5fd;color:#395e7e',
                                                            };
                                                        @endphp
                                                        <span class="inline-flex rounded-md px-2 py-0.5 text-[9px] font-semibold" style="{{ $documentCategoryStyle }}">
                                                            {{ $document->category->name ?? 'Kategori belum tersedia' }}
                                                        </span>
                                                    </p>
                                                @endif
                                                <p class="mt-1 break-all text-[10px] text-slate-400">
                                                    {{ $document->file_name }}
                                                </p>
                                                @if ($document->status === 'rejected' && filled($document->rejection_reason))
                                                    <p class="mt-2 text-[10px] leading-4 text-rose-600">
                                                        <span class="font-bold">Alasan:</span>
                                                        {{ $document->rejection_reason }}
                                                    </p>
                                                @endif
                                            </div>
                                        </td>

                                        <td class="min-w-[210px] px-4 py-4">
                                            <div class="space-y-1.5 text-xs">
                                                <p class="text-slate-500">
                                                    Nomor:
                                                    <span class="font-semibold text-slate-800">
                                                        {{ $document->letter_number ?? '-' }}
                                                    </span>
                                                </p>

                                                <p class="text-slate-500">
                                                    Tanggal:
                                                    <span class="font-medium text-slate-700">
                                                        {{ $document->letter_date
                                                            ? \Carbon\Carbon::parse($document->letter_date)->format('d/m/Y')
                                                            : '-' }}
                                                    </span>
                                                </p>

                                                <p class="text-slate-500">
                                                    Tujuan:
                                                    <span class="font-medium text-slate-700">
                                                        {{ $document->letter_recipient ?? '-' }}
                                                    </span>
                                                </p>

                                                @if (in_array(Auth::user()->role, ['admin', 'admin_fakultas'], true))
                                                    <p class="text-slate-500">
                                                        Letak dokumen fisik:
                                                        <span class="font-semibold text-slate-700">
                                                            {{ $document->physical_location ?: 'Belum diisi' }}
                                                        </span>
                                                    </p>

                                                    <p class="text-slate-500">
                                                        Kedaluwarsa:
                                                        <span class="font-semibold text-slate-700">
                                                            {{ $document->expires_at
                                                                ? \Carbon\Carbon::parse($document->expires_at)->format('d/m/Y')
                                                                : 'Permanen' }}
                                                        </span>
                                                    </p>
                                                @endif
                                            </div>
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-4">
                                            <p class="text-xs font-medium text-slate-700">
                                                {{ $document->user->name ?? '-' }}
                                            </p>

                                            @if (($document->user->role ?? '') === 'admin')
                                                <span class="mt-1 inline-flex rounded-full bg-amber-100 px-2 py-0.5 text-[9px] font-bold text-amber-800">ADMIN</span>
                                            @else
                                                <span class="mt-1 inline-flex rounded-full bg-blue-100 px-2 py-0.5 text-[9px] font-bold text-blue-800">USER</span>
                                            @endif
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-4 text-xs text-slate-500">
                                            {{ number_format(($document->file_size ?? 0) / 1024 / 1024, 2) }} MB
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-4">
                                            @if ($document->status === 'approved')
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-semibold text-emerald-700">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                    Disetujui
                                                </span>
                                            @elseif ($document->status === 'rejected')
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-2.5 py-1 text-[10px] font-semibold text-rose-700">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                                    Ditolak
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-semibold text-amber-800">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                                    Pending
                                                </span>
                                            @endif
                                        </td>

                                        @if (Auth::user()->role === 'admin')
                                            <td class="px-4 py-4">
                                                @if ($document->status === 'pending')
                                                    <div class="flex min-w-[170px] flex-col gap-2">
                                                        <form action="{{ route('documents.status', $document) }}"
                                                              method="POST"
                                                              class="flex flex-col gap-2">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="status" value="approved">

                                                            <div>
                                                                <label for="expires_at_{{ $document->id }}"
                                                                       class="mb-1 block text-[10px] font-semibold text-slate-600">
                                                                    Tanggal Kedaluwarsa
                                                                </label>
                                                                <input type="date"
                                                                       name="expires_at"
                                                                       id="expires_at_{{ $document->id }}"
                                                                       value="{{ old('expires_at', $document->expires_at ? \Carbon\Carbon::parse($document->expires_at)->format('Y-m-d') : '') }}"
                                                                       min="{{ now()->format('Y-m-d') }}"
                                                                       class="w-full rounded-lg border-slate-200 bg-white px-2 py-2 text-[10px] focus:border-blue-500 focus:ring-blue-200">

                                                                <p class="mt-1 text-[10px] leading-4 text-slate-500">
                                                                    Kosongkan jika dokumen permanen.
                                                                </p>
                                                            </div>

                                                            <button type="submit"
                                                                    class="rounded-lg bg-emerald-600 px-3 py-2 text-[10px] font-bold text-white transition hover:bg-emerald-700">
                                                                Setujui
                                                            </button>
                                                        </form>

                                                        <form action="{{ route('documents.status', $document) }}"
                                                              method="POST"
                                                              onsubmit="return submitRejection({{ $document->id }});">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="status" value="rejected">
                                                            <input type="hidden" name="reason" id="rejection_reason_{{ $document->id }}">

                                                            <button type="submit"
                                                                    class="w-full rounded-lg bg-rose-600 px-3 py-2 text-[10px] font-bold text-white transition hover:bg-rose-700">
                                                                Tolak
                                                            </button>
                                                        </form>
                                                    </div>
                                                @elseif ($document->status === 'approved')
                                                    <div class="space-y-1">
                                                        <span class="text-[10px] font-semibold text-emerald-700">Sudah disetujui</span>
                                                        <p class="text-[10px] text-slate-500">
                                                            Kedaluwarsa:
                                                            {{ $document->expires_at
                                                                ? \Carbon\Carbon::parse($document->expires_at)->format('d/m/Y')
                                                                : 'Permanen' }}
                                                        </p>
                                                    </div>
                                                @else
                                                    <span class="text-[10px] font-semibold text-rose-700">Ditolak</span>
                                                @endif
                                            </td>
                                        @endif

                                        <td class="px-4 py-4">
                                            <div class="flex items-center justify-center gap-1.5">
                                                @php
                                                    $viewerGrant = $document->authorizedUsers->firstWhere('id', Auth::id());
                                                    $viewerCanOpen = in_array(Auth::user()->role, ['admin', 'admin_fakultas'], true)
                                                        || ($document->visibility !== 'admin_only' && (int) $document->user_id === (int) Auth::id())
                                                        || ($document->status === 'approved' && $document->visibility !== 'admin_only' && ($document->access_level === 'biasa' || ($viewerGrant && !$viewerGrant->pivot->revoked_at)));
                                                    $viewerRequest = $document->accessRequests->first();
                                                @endphp

                                                @if (Auth::user()->role !== 'admin' && $document->status === 'approved' && in_array($document->access_level, ['terbatas', 'rahasia'], true) && (int) $document->user_id !== (int) Auth::id() && (!$viewerGrant || $viewerGrant->pivot->revoked_at))
                                                    @if ($viewerRequest?->status === 'pending')
                                                        <span class="rounded-lg bg-amber-50 px-2 py-1 text-[10px] font-semibold text-amber-700">Menunggu izin</span>
                                                    @else
                                                        @if ($viewerRequest?->status === 'revoked')<span class="text-[10px] text-rose-700">Izin dicabut · Anda dapat mengajukan kembali</span>@endif
                                                        <form action="{{ route('documents.access-requests.store', $document) }}" method="POST" class="flex max-w-[240px] items-center gap-1">
                                                            @csrf
                                                            <input name="reason" required minlength="5" maxlength="1000" placeholder="Alasan meminta akses" class="w-36 rounded-lg border-sky-100 px-2 py-1.5 text-[10px]">
                                                            <button class="rounded-lg bg-sky-700 px-2 py-1.5 text-[10px] font-semibold text-white hover:bg-sky-800">Ajukan</button>
                                                        </form>
                                                    @endif
                                                @endif

                                                @if ($viewerCanOpen)
                                                    <a href="{{ route('documents.show', $document) }}"
                                                       title="Detail"
                                                       class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-blue-50 hover:text-blue-700">
                                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                            <circle cx="12" cy="12" r="9"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v5m0-8h.01"/>
                                                        </svg>
                                                    </a>

                                                    <a href="{{ route('documents.view', $document) }}"
                                                       target="_blank"
                                                       rel="noopener noreferrer"
                                                       title="Lihat PDF"
                                                       class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-blue-50 hover:text-blue-700">
                                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/>
                                                            <circle cx="12" cy="12" r="2.5"/>
                                                        </svg>
                                                    </a>

                                                    <a href="{{ route('documents.download', $document) }}"
                                                       title="Download"
                                                       class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-emerald-50 hover:text-emerald-700">
                                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M5 16v4a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-4"/>
                                                        </svg>
                                                    </a>
                                                @else
                                                    <span class="text-[10px] text-slate-400">Menunggu approval</span>
                                                @endif

                                                @php
                                                    $canManageDocument = Auth::user()->role === 'admin'
                                                        || ($isFacultyAdmin && $document->canBeManagedByFacultyAdmin(Auth::user()));
                                                    $canResubmitRejectedDocument = Auth::user()->role !== 'admin'
                                                        && (int) $document->user_id === (int) Auth::id()
                                                        && $document->status === 'rejected';
                                                @endphp
                                                @if ($canResubmitRejectedDocument)
                                                    <a href="{{ route('documents.edit', $document) }}"
                                                       class="inline-flex items-center rounded-lg bg-sky-700 px-3 py-2 text-[10px] font-semibold text-white transition hover:bg-sky-800"
                                                       title="Perbaiki dan kirim ulang untuk review">
                                                        Revisi &amp; Kirim Ulang
                                                    </a>
                                                @endif
                                                @if ($canManageDocument)
                                                    <a href="{{ route('documents.edit', $document) }}"
                                                       title="Edit"
                                                       class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-amber-50 hover:text-amber-700">
                                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="m15 5 4 4M4 20l4-.8L19 8a2.12 2.12 0 0 0-3-3L5 16l-1 4Z"/>
                                                        </svg>
                                                    </a>

                                                    @if (Auth::user()->role === 'admin')
                                                    <a href="{{ route('documents.settings.edit', $document) }}"
                                                       title="Pengaturan Akses"
                                                       class="inline-flex items-center justify-center rounded-lg bg-indigo-50 px-3 py-2 text-[10px] font-semibold text-indigo-700 transition hover:bg-indigo-100">
                                                        Pengaturan Akses
                                                    </a>
                                                    @endif

                                                    <form action="{{ route('documents.destroy', $document) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Yakin ingin menghapus dokumen ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                title="Hapus"
                                                                class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-rose-50 hover:text-rose-700">
                                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr data-empty-category>
                                        <td colspan="{{ Auth::user()->role === 'admin' ? 8 : 7 }}"
                                            class="px-6 py-8 text-center text-xs text-slate-400">
                                            Belum ada dokumen dalam kategori ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endforeach

            {{-- KATEGORI LAINNYA, JIKA ADA --}}
            @foreach ($groupedDocuments as $categoryKey => $categoryDocuments)
                @if (!array_key_exists($categoryKey, $categoryOrder))
                    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"
                             data-category-section="{{ $categoryKey }}">
                        <div class="border-b border-slate-200 bg-slate-50 px-5 py-4">
                            <h2 class="text-sm font-bold text-slate-800">
                                Dokumen {{ $categoryDocuments->first()->category->name ?? 'Lainnya' }}
                            </h2>
                        </div>

                        <div class="divide-y divide-slate-100">
                            @foreach ($categoryDocuments as $document)
                                <div data-document-row
                                     data-search="{{ $document->title }} {{ $document->file_name }} {{ $document->description }} {{ $document->category->name ?? '' }} {{ $document->letter_number ?? '' }} {{ $document->letter_recipient ?? '' }} {{ $document->letter_date ?? '' }}"
                                     data-category-id="{{ $document->category_id }}"
                                     data-subcategory="{{ $document->subcategory ?? '' }}"
                                     data-status="{{ $document->status }}"
                                     data-user-id="{{ $document->user_id }}"
                                     class="flex flex-col gap-2 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <p class="text-xs font-semibold text-slate-800">{{ $document->title }}</p>
                                        <p class="mt-1 text-[10px] text-slate-500">
                                            {{ $document->letter_number ?? '-' }} ·
                                            {{ $document->letter_date
                                                ? \Carbon\Carbon::parse($document->letter_date)->format('d/m/Y')
                                                : '-' }} ·
                                            {{ $document->letter_recipient ?? '-' }}
                                        </p>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] text-slate-700">
                                            {{ ucfirst($document->status) }}
                                        </span>
                                        <a href="{{ route('documents.show', $document) }}"
                                           class="rounded-lg border border-slate-200 px-3 py-2 text-[10px] font-semibold text-slate-600 hover:bg-slate-50">
                                            Detail
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endforeach
        </div>

        {{-- HASIL PENCARIAN KOSONG --}}
        <div id="no-search-results"
             class="{{ $documents->count() ? 'hidden' : '' }} rounded-xl border border-slate-200 bg-white px-6 py-12 text-center">
            <p id="no-results-title" class="text-sm font-bold text-slate-800">
                {{ $documents->count() ? 'Dokumen tidak ditemukan' : 'Belum ada dokumen' }}
            </p>
            <p id="no-results-description" class="mt-1 text-xs text-slate-500">
                {{ $documents->count()
                    ? 'Coba ubah kata kunci atau filter pencarian.'
                    : 'Belum ada dokumen yang tersedia untuk ditampilkan.' }}
            </p>
            <a href="{{ route('documents.create') }}"
               class="mt-4 inline-flex rounded-lg bg-sky-600 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-sky-700">
                + Unggah Dokumen
            </a>
        </div>

    </div>

    {{-- LIVE SEARCH --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('search');
            const categorySelect = document.getElementById('category_id');
            const subcategorySelect = document.getElementById('subcategory');
            const statusSelect = document.getElementById('status');
            const resetButton = document.getElementById('reset-document-filters');

            const rows = Array.from(document.querySelectorAll('[data-document-row]'));
            const sections = Array.from(document.querySelectorAll('[data-category-section]'));
            const noResults = document.getElementById('no-search-results');
            const noResultsTitle = document.getElementById('no-results-title');
            const noResultsDescription = document.getElementById('no-results-description');

            const visibleCount = document.getElementById('visible-documents-count');
            const pendingCount = document.getElementById('pending-documents-count');
            const approvedCount = document.getElementById('approved-documents-count');

            function normalizeText(value) {
                return String(value || '')
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .toLocaleLowerCase('id')
                    .trim();
            }

            function filterDocuments() {
                const keyword = normalizeText(searchInput?.value || '');
                const selectedCategory = categorySelect?.value || '';
                const selectedSubcategory = normalizeText(subcategorySelect?.value || '');
                const selectedStatus = statusSelect?.value || '';

                let shown = 0;
                let pending = 0;
                let approved = 0;

                rows.forEach(function (row) {
                    const content = normalizeText(row.dataset.search);
                    const categoryId = row.dataset.categoryId || '';
                    const subcategory = normalizeText(row.dataset.subcategory || '');
                    const status = row.dataset.status || '';

                    const matchesKeyword = !keyword || content.includes(keyword);
                    const matchesCategory = !selectedCategory || categoryId === selectedCategory;
                    const matchesSubcategory = !selectedSubcategory || subcategory === selectedSubcategory;
                    const matchesStatus = !selectedStatus || status === selectedStatus;
                    const matches = matchesKeyword && matchesCategory && matchesSubcategory && matchesStatus;

                    row.classList.toggle('hidden', !matches);

                    if (matches) {
                        shown++;
                        if (status === 'pending') pending++;
                        if (status === 'approved') approved++;
                    }
                });

                sections.forEach(function (section) {
                    const sectionRows = Array.from(section.querySelectorAll('[data-document-row]'));
                    const hasVisibleRows = sectionRows.some(row => !row.classList.contains('hidden'));
                    const hasEmptyMessage = section.querySelector('[data-empty-category]');
                    section.classList.toggle('hidden', !hasVisibleRows && !hasEmptyMessage);

                    const count = section.querySelector('[data-category-count]');
                    if (count) {
                        const visibleRows = sectionRows.filter(
                            row => !row.classList.contains('hidden')
                        ).length;
                        count.textContent = visibleRows + ' dokumen';
                    }
                });

                if (visibleCount) visibleCount.textContent = shown;
                if (pendingCount) pendingCount.textContent = pending;
                if (approvedCount) approvedCount.textContent = approved;

                if (noResults) {
                    noResults.classList.toggle('hidden', shown !== 0);
                }

                if (noResultsTitle && noResultsDescription) {
                    noResultsTitle.textContent = rows.length === 0
                        ? 'Belum ada dokumen'
                        : 'Dokumen tidak ditemukan';

                    noResultsDescription.textContent = rows.length === 0
                        ? 'Belum ada dokumen yang tersedia untuk ditampilkan.'
                        : 'Coba ubah kata kunci atau filter pencarian.';
                }
            }

            searchInput?.addEventListener('input', filterDocuments);
            categorySelect?.addEventListener('change', filterDocuments);
            subcategorySelect?.addEventListener('change', filterDocuments);
            statusSelect?.addEventListener('change', filterDocuments);

            document.getElementById('document-filter-form')?.addEventListener('submit', function (event) {
                event.preventDefault();
                filterDocuments();
            });

            resetButton?.addEventListener('click', function () {
                if (searchInput) searchInput.value = '';
                if (categorySelect) categorySelect.value = '';
                if (subcategorySelect) subcategorySelect.value = '';
                if (statusSelect) statusSelect.value = '';

                filterDocuments();
                searchInput?.focus();
            });

            filterDocuments();
        });

        function submitRejection(documentId) {
            const reason = window.prompt('Masukkan alasan penolakan dokumen:');

            if (reason === null) return false;

            const trimmedReason = reason.trim();

            if (trimmedReason.length < 5) {
                alert('Alasan penolakan minimal 5 karakter.');
                return false;
            }

            if (trimmedReason.length > 1000) {
                alert('Alasan penolakan maksimal 1000 karakter.');
                return false;
            }

            const reasonInput = document.getElementById('rejection_reason_' + documentId);

            if (!reasonInput) {
                alert('Kolom alasan penolakan tidak ditemukan.');
                return false;
            }

            reasonInput.value = trimmedReason;
            return true;
        }
    </script>
</x-app-layout>
