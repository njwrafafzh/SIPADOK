@php
    $isAdmin = Auth::user()->role === 'admin';
    $unreadPendingUploadCount = $isAdmin
        ? Auth::user()->unreadNotifications()->where('type', \App\Notifications\PendingDocumentUploadedNotification::class)->count()
        : 0;
    $dashboardAdminOnlyDocuments = $dashboardAdminOnlyDocuments ?? collect();

    $stats = $isAdmin
        ? [
            [
                'label' => 'Total Dokumen',
                'value' => $totalDocuments,
                'detail' => 'Semua dokumen sistem',
                'type' => 'documents',
                'color' => 'blue',
            ],
            [
                'label' => 'Disetujui',
                'value' => $approvedDocuments,
                'detail' => 'Dokumen terverifikasi',
                'type' => 'approved',
                'color' => 'green',
            ],
            [
                'label' => 'Menunggu Review',
                'value' => $pendingDocuments,
                'detail' => 'Perlu diperiksa',
                'type' => 'pending',
                'color' => 'amber',
            ],
            [
                'label' => 'Perlu Revisi',
                'value' => $rejectedDocuments,
                'detail' => 'Dokumen ditolak',
                'type' => 'rejected',
                'color' => 'rose',
            ],
        ]
        : [
            [
                'label' => 'Dokumen Saya',
                'value' => $myTotalDocuments,
                'detail' => 'Total yang diunggah',
                'type' => 'documents',
                'color' => 'blue',
            ],
            [
                'label' => 'Disetujui',
                'value' => $myApprovedDocuments,
                'detail' => 'Siap diakses',
                'type' => 'approved',
                'color' => 'green',
            ],
            [
                'label' => 'Menunggu Review',
                'value' => $myPendingDocuments,
                'detail' => 'Sedang diperiksa',
                'type' => 'pending',
                'color' => 'amber',
            ],
            [
                'label' => 'Perlu Revisi',
                'value' => $myRejectedDocuments,
                'detail' => 'Dokumen ditolak',
                'type' => 'rejected',
                'color' => 'rose',
            ],
        ];

    $latestStatus = $latestOwnDocument->status ?? null;

    $currentStage = match ($latestStatus) {
        'pending' => 2,
        'rejected' => 3,
        'approved' => 4,
        default => 0,
    };

    $stageLabels = [
        'Dokumen Diajukan',
        'Review Admin',
        $latestStatus === 'rejected' ? 'Perlu Revisi' : 'Hasil Review',
        'Arsip Digital',
    ];

    $activityLabels = [
        'login' => 'Login',
        'logout' => 'Logout',
        'upload_document' => 'Upload Dokumen',
        'view_document' => 'Lihat Dokumen',
        'update_document' => 'Edit Dokumen',
        'delete_document' => 'Hapus Dokumen',
        'download_document' => 'Download Dokumen',
        'approve_document' => 'Approval Dokumen',
        'reject_document' => 'Penolakan Dokumen',
        'create_category' => 'Tambah Kategori',
        'create_subcategory' => 'Tambah Subkategori',
        'delete_subcategory' => 'Hapus Subkategori',
        'update_category' => 'Edit Kategori',
        'delete_category' => 'Hapus Kategori',
        'create_user' => 'Tambah User',
        'update_user' => 'Edit User',
        'delete_user' => 'Hapus User',
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SIPADOK</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        #dashboardSidebar {
            display: none !important;
        }

        #dashboardBrand {
            display: flex;
        }

        #dashboardToggleHeader,
        #dashboardToggleNav {
            display: none;
        }

        .dashboard-top-nav {
            scrollbar-width: none;
        }

        .dashboard-top-nav::-webkit-scrollbar {
            display: none;
        }

        .admin-navigation a[class~="bg-sky-50"] {
            position: relative;
            background-color: transparent !important;
            box-shadow: none !important;
        }

        .admin-navigation a[class~="bg-sky-50"]::after {
            position: absolute;
            right: .75rem;
            bottom: .2rem;
            left: .75rem;
            height: 2px;
            border-radius: 9999px;
            background-color: #6199cb;
            content: "";
        }

        @media (max-width: 1023px) {
            #dashboardToggleHeader,
            #dashboardBrand {
                display: none !important;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-50 via-[#f7fbff] to-sky-50/70 text-slate-800 antialiased">

<div id="dashboardShell" class="min-h-screen lg:flex lg:items-start">

    {{-- SIDEBAR --}}
    <aside
        id="dashboardSidebar"
        class="relative hidden w-[238px] shrink-0 flex-col border-r border-slate-200 bg-white lg:sticky lg:top-0 lg:flex lg:h-screen lg:max-h-screen lg:self-start lg:overflow-hidden"
    >

        {{-- LOGO SIDEBAR --}}
        <a href="{{ route('dashboard') }}"
           class="flex h-[76px] shrink-0 flex-col items-start justify-center border-b border-slate-100 px-5">
            <img src="{{ asset('images/sipadok-logo-transparent.png') }}"
                 alt="SIPADOK"
                 class="h-[62px] w-[175px] object-contain object-left">
        </a>

        {{-- NAVIGASI --}}
        <div class="flex-1 px-3 py-6">

            <div class="mb-3 flex items-center justify-between gap-2 px-3">
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">
                    Navigasi Utama
                </p>

                <button
                    type="button"
                    id="dashboardToggleNav"
                    title="Tutup sidebar"
                    aria-label="Tutup sidebar"
                    aria-expanded="true"
                    class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-500 transition hover:bg-sky-50 hover:text-sky-800 focus:outline-none focus:ring-2 focus:ring-sky-300"
                >
                    <svg class="h-5 w-5"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            <nav class="space-y-1.5">

                {{-- DASHBOARD --}}
                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'bg-sky-700 text-white shadow-sm' : 'text-slate-600 hover:bg-sky-50' }} flex items-center gap-3 rounded-lg px-3 py-3 text-[12px] font-medium transition">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="7" height="7" rx="1"/>
                    </svg>
                    Dashboard Arsip
                </a>

                {{-- DOKUMEN --}}
                <a href="{{ route('documents.index') }}"
                   class="{{ request()->routeIs('documents.index', 'documents.show', 'documents.edit') ? 'bg-sky-50 text-sky-800' : 'text-slate-600 hover:bg-sky-50' }} flex items-center gap-3 rounded-lg px-3 py-3 text-[12px] font-medium transition">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 3.5h7l5 5v12H5v-15a2 2 0 0 1 2-2Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 3.5v5h5M9 13h6M9 16.5h6"/>
                    </svg>
                    Dokumen Arsip
                </a>

                {{-- UPLOAD --}}
                <a href="{{ route('documents.create') }}"
                   class="{{ request()->routeIs('documents.create') ? 'bg-sky-50 text-sky-800' : 'text-slate-600 hover:bg-sky-50' }} flex items-center gap-3 rounded-lg px-3 py-3 text-[12px] font-medium transition">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L8 8m4-4 4 4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 15v4a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-4"/>
                    </svg>
                    Pengajuan &amp; Unggah
                </a>

                {{-- MENU ADMIN --}}
                @if ($isAdmin)

                    <a href="{{ route('documents.index', ['status' => 'pending']) }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-3 text-[12px] font-medium text-slate-600 transition hover:bg-slate-100">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                        </svg>

                        Manajemen &amp; Verifikasi

                        @if (($unreadPendingUploadCount ?? 0) > 0)
                            <span class="ml-auto rounded-full bg-rose-600 px-2 py-0.5 text-[10px] font-bold text-white">
                                {{ $unreadPendingUploadCount > 9 ? '9+' : $unreadPendingUploadCount }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('categories.index') }}"
                       class="{{ request()->routeIs('categories.*') ? 'bg-sky-50 text-sky-800' : 'text-slate-600 hover:bg-sky-50' }} flex items-center gap-3 rounded-lg px-3 py-3 text-[12px] font-medium transition">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 7a2 2 0 0 1 2-2h5l2 2h5.5a2 2 0 0 1 2 2v8.5a2 2 0 0 1-2 2h-12a2 2 0 0 1-2-2V7Z"/>
                        </svg>
                        Kategori &amp; Klasifikasi
                    </a>

                    <a href="{{ route('users.index') }}"
                       class="{{ request()->routeIs('users.*') ? 'bg-sky-50 text-sky-800' : 'text-slate-600 hover:bg-sky-50' }} flex items-center gap-3 rounded-lg px-3 py-3 text-[12px] font-medium transition">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="9" cy="8" r="3"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 19v-1.5a5.5 5.5 0 0 1 11 0V19M16 5.5a3 3 0 0 1 0 5.8M17 14a4.5 4.5 0 0 1 3.5 4.4V19"/>
                        </svg>
                        Manajemen User
                    </a>

                    <a href="{{ route('activity_logs.index') }}"
                       class="{{ request()->routeIs('activity_logs.*') ? 'bg-sky-50 text-sky-800' : 'text-slate-600 hover:bg-sky-50' }} flex items-center gap-3 rounded-lg px-3 py-3 text-[12px] font-medium transition">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V9m5 10V5m5 14v-7m5 7V3"/>
                        </svg>
                        Log Audit &amp; Laporan
                    </a>

                @endif
            </nav>

            {{-- PANDUAN --}}
            @if (!$isAdmin)
                <div class="mt-8 rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <div class="text-xs font-bold text-sky-900">
                        Panduan Pengarsipan
                    </div>

                    <p class="mt-2 text-[11px] leading-5 text-slate-600">
                        Unggah dokumen PDF sesuai kategori. Dokumen akan ditinjau Admin sebelum tersedia.
                    </p>

                    <a href="{{ route('documents.create') }}"
                       class="mt-3 inline-flex text-[11px] font-bold text-sky-800 hover:underline">
                        Mulai unggah →
                    </a>
                </div>
            @endif
        </div>

        {{-- FOOTER SIDEBAR --}}
        <div class="mt-auto shrink-0 border-t border-slate-100 px-5 py-4">
            <p class="text-[10px] text-slate-400">
                SIPADOK · Sistem Arsip Kampus
            </p>
        </div>

    </aside>

    {{-- AREA UTAMA --}}
    <main class="min-w-0 flex-1">

        {{-- HEADER --}}
        <header class="sticky top-0 z-20 flex min-h-[72px] flex-wrap items-center gap-3 border-b border-sky-100 bg-white/90 px-4 py-2 shadow-sm backdrop-blur-xl sm:gap-4 sm:px-6 lg:px-6 {{ $isAdmin ? 'lg:grid lg:grid-cols-[116px_minmax(0,1fr)_220px] lg:grid-rows-[auto_auto] lg:gap-y-0' : 'lg:flex-nowrap' }}">

            {{-- TOMBOL BUKA SIDEBAR --}}
            <button
                type="button"
                id="dashboardToggleHeader"
                title="Buka sidebar"
                aria-label="Buka sidebar"
                aria-expanded="false"
                class="h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-sky-100 text-slate-600 transition hover:bg-sky-50 hover:text-sky-800 focus:outline-none focus:ring-2 focus:ring-sky-300"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            {{-- LOGO SAAT SIDEBAR DITUTUP --}}
            <a id="dashboardBrand"
               href="{{ route('dashboard') }}"
               class="flex shrink-0 flex-col items-start {{ $isAdmin ? 'lg:col-start-1 lg:row-start-1 lg:row-span-2' : '' }}">
                <img src="{{ asset('images/sipadok-logo-transparent.png') }}"
                     alt="SIPADOK"
                     class="{{ $isAdmin ? 'h-[84px] w-[116px]' : 'h-[82px] w-[116px]' }} object-contain object-left">
            </a>

            {{-- LOGO MOBILE --}}
            <div class="flex min-w-0 flex-col items-start lg:hidden">
                <img src="{{ asset('images/sipadok-logo-transparent.png') }}"
                     alt="SIPADOK"
                     class="h-[76px] w-[108px] object-contain object-left">
            </div>

            {{-- NAVIGASI DESKTOP --}}
            <nav aria-label="Navigasi utama" class="dashboard-top-nav {{ $isAdmin ? 'admin-navigation' : '' }} order-2 hidden min-w-0 flex-1 items-center justify-center gap-1.5 overflow-x-auto whitespace-nowrap lg:flex {{ $isAdmin ? 'lg:col-start-2 lg:row-start-1' : '' }}">
                <a href="{{ route('dashboard') }}"
                   class="shrink-0 border-b-2 border-b-transparent px-3 py-2.5 text-xs font-semibold transition duration-200 {{ request()->routeIs('dashboard') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">
                    Dashboard
                </a>
                <a href="{{ route('documents.index') }}"
                   class="shrink-0 border-b-2 border-b-transparent px-3 py-2.5 text-xs font-semibold transition duration-200 {{ request()->routeIs('documents.*') && !request()->routeIs('documents.create') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">
                    Dokumen Arsip
                </a>
                <a href="{{ route('documents.create') }}"
                   class="shrink-0 border-b-2 border-b-transparent px-3 py-2.5 text-xs font-semibold transition duration-200 {{ request()->routeIs('documents.create') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">
                    Pengajuan &amp; Unggah
                </a>

            </nav>

            {{-- PROFIL --}}
            <div class="order-4 ml-auto flex items-center gap-3 sm:gap-5 {{ $isAdmin ? 'lg:col-start-3 lg:row-start-1 lg:ml-0 lg:self-center' : '' }}">
                @php
                    $unreadNotificationCount = Auth::user()->unreadNotifications()->count();
                @endphp
                <a href="{{ route('notifications.index') }}" title="Notifikasi" aria-label="Notifikasi{{ $unreadNotificationCount ? ', '.$unreadNotificationCount.' belum dibaca' : '' }}" class="relative inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full border bg-sky-50/80 text-sky-900 transition hover:bg-sky-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-400 focus-visible:ring-offset-2" style="border-color: #eab308;">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path fill="currentColor" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>
                    </svg>
                    @if ($unreadNotificationCount > 0)
                        <span class="absolute z-10 inline-flex h-[18px] min-w-[18px] items-center justify-center rounded-full border-2 border-white bg-rose-600 px-1 text-[9px] font-bold leading-none text-white" style="top: 0; right: 0; transform: translate(25%, -20%);">{{ $unreadNotificationCount > 9 ? '9+' : $unreadNotificationCount }}</span>
                    @endif
                </a>
                @if ($isAdmin)
                    <div class="flex items-center gap-3">
                        <div class="text-left">
                            <p class="text-xs font-bold text-slate-800">{{ Auth::user()->name }}</p>
                            <p class="mt-0.5 text-[10px] text-slate-500">Administrator</p>
                        </div>
                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-sky-100 text-sm font-bold text-sky-800 ring-1 ring-sky-200/70">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    </div>
                @else
                    <div class="hidden text-right sm:block">
                        <p class="text-xs font-bold text-slate-800">{{ Auth::user()->name }}</p>
                        <p class="mt-0.5 text-[10px] text-slate-500">{{ Auth::user()->member_type ? ucfirst(Auth::user()->member_type) : 'Pengguna SIPADOK' }}</p>
                        <p class="mt-0.5 max-w-64 whitespace-normal break-words text-[10px] font-medium leading-snug text-sky-700">
                            {{ Auth::user()->faculty ?: 'Fakultas belum tersedia' }}
                        </p>
                        <p class="mt-0.5 max-w-64 whitespace-normal break-words text-[10px] leading-snug text-slate-500">
                            {{ Auth::user()->program_studi ?: 'Jurusan belum tersedia' }}
                        </p>
                    </div>
                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-sky-100 text-sm font-bold text-sky-800 ring-1 ring-sky-200/70">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-xl border border-rose-300 px-3 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-50 hover:text-rose-800">Keluar</button>
                    </form>
                @endif
            </div>

            @if ($isAdmin)
                <form method="POST" action="{{ route('logout') }}" class="order-5 w-full lg:col-start-3 lg:row-start-2 lg:mt-1 lg:flex lg:items-center lg:justify-center">
                    @csrf
                    <button type="submit" class="inline-flex h-9 w-full items-center justify-center rounded-xl border border-rose-300 px-4 text-sm font-semibold text-rose-700 transition hover:bg-rose-50 hover:text-rose-800">Keluar</button>
                </form>

                <nav aria-label="Navigasi administrasi" class="dashboard-top-nav admin-navigation order-5 hidden min-w-0 items-center justify-center gap-1 overflow-x-auto whitespace-nowrap lg:col-start-2 lg:row-start-2 lg:flex lg:pb-1">
                    <a href="{{ route('documents.index', ['status' => 'pending']) }}" class="inline-flex shrink-0 items-center border-b-2 border-b-transparent px-2.5 py-2 text-[11px] font-semibold transition {{ request()->routeIs('documents.index') && request('status') === 'pending' ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Manajemen &amp; Verifikasi @if ($unreadPendingUploadCount > 0)<span class="ml-1 rounded-full bg-rose-600 px-1.5 py-0.5 text-[9px] font-bold text-white">{{ $unreadPendingUploadCount > 9 ? '9+' : $unreadPendingUploadCount }}</span>@endif</a>
                    <a href="{{ route('documents.faculties') }}" class="inline-flex shrink-0 items-center border-b-2 border-b-transparent px-2.5 py-2 text-[11px] font-semibold transition {{ request()->routeIs('documents.faculties') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Dokumen per Fakultas</a>
                    <a href="{{ route('categories.index') }}" class="inline-flex shrink-0 items-center border-b-2 border-b-transparent px-2.5 py-2 text-[11px] font-semibold transition {{ request()->routeIs('categories.*') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Kategori</a>
                    <a href="{{ route('users.index') }}" class="inline-flex shrink-0 items-center border-b-2 border-b-transparent px-2.5 py-2 text-[11px] font-semibold transition {{ request()->routeIs('users.*') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Manajemen User</a>
                    <a href="{{ route('access-requests.index') }}" class="inline-flex shrink-0 items-center border-b-2 border-b-transparent px-2.5 py-2 text-[11px] font-semibold transition {{ request()->routeIs('access-requests.index') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Permintaan Akses</a>
                    <a href="{{ route('activity_logs.index') }}" class="inline-flex shrink-0 items-center border-b-2 border-b-transparent px-2.5 py-2 text-[11px] font-semibold transition {{ request()->routeIs('activity_logs.*') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Log Audit</a>
                </nav>
            @endif
        </header>

        @if ($isAdmin)
            <nav aria-label="Navigasi admin" class="dashboard-top-nav admin-navigation border-b border-sky-100 bg-white/95 px-4 py-2 sm:px-6 lg:hidden">
                <div class="flex justify-center gap-2 overflow-x-auto">
                    <a href="{{ route('dashboard') }}" class="inline-flex shrink-0 items-center border-b-2 border-b-transparent px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('dashboard') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Dashboard</a>
                    <a href="{{ route('documents.index') }}" class="inline-flex shrink-0 items-center border-b-2 border-b-transparent px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('documents.index', 'documents.show', 'documents.edit', 'documents.settings.edit') && request('status') !== 'pending' ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Dokumen Arsip</a>
                    <a href="{{ route('documents.create') }}" class="inline-flex shrink-0 items-center border-b-2 border-b-transparent px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('documents.create') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Pengajuan &amp; Unggah</a>
                </div>
                <div class="mx-auto my-1.5 h-px max-w-5xl bg-sky-100"></div>
                <div class="flex justify-center gap-2 overflow-x-auto">
                    <a href="{{ route('documents.index', ['status' => 'pending']) }}" class="inline-flex shrink-0 items-center border-b-2 border-b-transparent px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('documents.index') && request('status') === 'pending' ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">
                    Manajemen &amp; Verifikasi
                    @if ($unreadPendingUploadCount > 0)
                        <span class="ml-1 rounded-full bg-rose-600 px-1.5 py-0.5 text-[9px] font-bold text-white">{{ $unreadPendingUploadCount > 9 ? '9+' : $unreadPendingUploadCount }}</span>
                    @endif
                </a>
                <a href="{{ route('documents.faculties') }}" class="inline-flex shrink-0 items-center border-b-2 border-b-transparent px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('documents.faculties') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Dokumen per Fakultas</a>
                <a href="{{ route('categories.index') }}" class="inline-flex shrink-0 items-center border-b-2 border-b-transparent px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('categories.*') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Kategori</a>
                <a href="{{ route('users.index') }}" class="inline-flex shrink-0 items-center border-b-2 border-b-transparent px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('users.*') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Manajemen User</a>
                <a href="{{ route('access-requests.index') }}" class="inline-flex shrink-0 items-center border-b-2 border-b-transparent px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('access-requests.index') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Permintaan Akses</a>
                <a href="{{ route('activity_logs.index') }}" class="inline-flex shrink-0 items-center border-b-2 border-b-transparent px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('activity_logs.*') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Log Audit</a>
                </div>
            </nav>
        @endif

        {{-- NAVIGASI MOBILE --}}
        @unless ($isAdmin)
        <nav aria-label="Navigasi mobile" class="dashboard-top-nav flex gap-2 overflow-x-auto border-b border-sky-100 bg-white/95 px-4 py-3 lg:hidden">
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center whitespace-nowrap border-b-2 border-b-transparent px-3 py-2 text-xs font-semibold transition {{ request()->routeIs('dashboard') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">
                Dashboard
            </a>

            <a href="{{ route('documents.index') }}"
               class="inline-flex items-center whitespace-nowrap border-b-2 border-b-transparent px-3 py-2 text-xs font-semibold transition {{ request()->routeIs('documents.*') && !request()->routeIs('documents.create') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">
                Dokumen Arsip
            </a>

            <a href="{{ route('documents.create') }}"
               class="inline-flex items-center whitespace-nowrap border-b-2 border-b-transparent px-3 py-2 text-xs font-semibold transition {{ request()->routeIs('documents.create') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">
                Pengajuan &amp; Unggah
            </a>

        </nav>
        @endunless

        {{-- KONTEN DASHBOARD --}}
        <div class="mx-auto max-w-[1600px] space-y-6 p-4 sm:p-6 lg:p-7">

            {{-- PESAN SUKSES --}}
            @if (session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            {{-- BANNER SAMBUTAN --}}
            <section class="relative overflow-hidden rounded-2xl border border-sky-200/80 bg-gradient-to-br from-sky-100/85 via-sky-50/75 to-cyan-100/80 p-5 text-slate-800 shadow-[0_16px_40px_rgba(14,165,233,0.10)] backdrop-blur-sm sm:p-7">
                <div class="pointer-events-none absolute -right-12 -top-20 h-64 w-64 rounded-full bg-sky-300/20"></div>
                <div class="pointer-events-none absolute -bottom-28 right-1/3 h-60 w-60 rounded-full bg-cyan-300/20"></div>

                <div class="relative z-10 flex flex-col justify-between gap-5 border-b border-sky-200/70 pb-6 lg:flex-row lg:items-center">
                    <div>
                <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-sky-300/70 bg-white/50 px-3 py-1 text-[10px] text-sky-800">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                            Portal Arsip Digital Kampus
                        </div>

                        <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">
                            Selamat Datang di SIPADOK
                        </h1>

                        <p class="mt-2 max-w-2xl text-xs leading-6 text-slate-600 sm:text-sm">
                            Halo, {{ Auth::user()->name }}. Kelola dokumen secara terpusat, pantau proses verifikasi, dan akses arsip digital dengan mudah.
                        </p>
                    </div>

                    <div class="flex shrink-0 flex-wrap gap-2">
                        <a href="{{ route('documents.create') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-xl bg-sky-600 px-4 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-sky-700">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L8 8m4-4 4 4M5 15v4a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-4"/>
                            </svg>
                            + Unggah Dokumen Baru
                        </a>

                        <a href="#panduan"
                           class="inline-flex items-center justify-center gap-2 rounded-lg border border-sky-300/70 bg-white/55 px-4 py-3 text-xs font-semibold text-sky-800 transition hover:bg-white/80">
                            Panduan SOP
                        </a>
                    </div>
                </div>

                {{-- STATISTIK KLIK --}}
                <div class="relative z-10 mt-5 grid grid-cols-2 gap-3 xl:grid-cols-4">

                    @foreach ($stats as $stat)
                        @php
                            $statFilters = [];

                            if (!$isAdmin) {
                                $statFilters['mine'] = '1';
                            }

                            if ($stat['type'] !== 'documents') {
                                $statFilters['status'] = match ($stat['type']) {
                                    'approved' => 'approved',
                                    'pending' => 'pending',
                                    'rejected' => 'rejected',
                                    default => null,
                                };
                            }

                            $statFilters = array_filter(
                                $statFilters,
                                fn ($value) => $value !== null && $value !== ''
                            );

                            $statUrl = route('documents.index', $statFilters);
                        @endphp

                        <a href="{{ $statUrl }}"
                           title="Klik untuk melihat {{ strtolower($stat['label']) }}"
                           class="group block rounded-lg border border-sky-200/80 bg-white/45 p-3 text-slate-800 backdrop-blur-sm transition duration-200 hover:-translate-y-0.5 hover:border-sky-300 hover:bg-white/70 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-sky-300 sm:p-4">

                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg
                                    @if ($stat['color'] === 'blue') bg-sky-100 text-sky-700
                                    @elseif ($stat['color'] === 'green') bg-emerald-100 text-emerald-700
                                    @elseif ($stat['color'] === 'amber') bg-amber-100 text-amber-700
                                    @else bg-rose-100 text-rose-700
                                    @endif">

                                    @if ($stat['type'] === 'documents')
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 3.5h7l5 5v12H5v-15a2 2 0 0 1 2-2Z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 3.5v5h5M9 13h6M9 16.5h6"/>
                                        </svg>
                                    @elseif ($stat['type'] === 'approved')
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                                        </svg>
                                    @elseif ($stat['type'] === 'pending')
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                                        </svg>
                                    @else
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 9 6 6m0-6-6 6"/>
                                        </svg>
                                    @endif
                                </div>

                                <div class="min-w-0">
                                    <p class="text-2xl font-bold leading-none">
                                        {{ $stat['value'] }}
                                    </p>

                                    <p class="mt-1 truncate text-[11px] font-semibold text-slate-700">
                                        {{ $stat['label'] }}
                                    </p>

                                    <p class="mt-1 hidden text-[10px] text-slate-500 sm:block">
                                        {{ $stat['detail'] }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-3 flex items-center justify-between border-t border-sky-200/70 pt-2">
                                <span class="text-[10px] text-slate-600">Lihat dokumen</span>
                                <svg class="h-4 w-4 transition-transform group-hover:translate-x-1"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                                </svg>
                            </div>
                        </a>
                    @endforeach

                </div>
            </section>

            {{-- PELACAK STATUS USER --}}
            @if (!$isAdmin)
                <section class="rounded-2xl border border-sky-100 bg-white p-5 shadow-[0_8px_24px_rgba(15,23,42,0.04)] sm:p-6">

                    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                        <div>
                            <div class="flex items-center gap-2">
                                <svg class="h-5 w-5 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 18V6m0 6h6m0 0V6m0 6h5m0 0v6m0-6 5-5"/>
                                </svg>

                                <h2 class="text-sm font-bold text-slate-800">
                                    Pelacak Dokumen Terkini
                                </h2>
                            </div>

                            @if ($latestOwnDocument)
                                <p class="mt-1 text-xs text-slate-500">
                                    Dokumen:
                                    <span class="font-semibold text-slate-700">
                                        {{ $latestOwnDocument->title }}
                                    </span>
                                </p>
                            @else
                                <p class="mt-1 text-xs text-slate-500">
                                    Unggah dokumen pertama Anda untuk mulai memantau proses verifikasi.
                                </p>
                            @endif
                        </div>

                        @if ($latestOwnDocument)
                            <span class="w-fit rounded-full px-3 py-1 text-[10px] font-bold
                                @if ($latestStatus === 'approved') bg-emerald-50 text-emerald-700
                                @elseif ($latestStatus === 'pending') bg-amber-50 text-amber-700
                                @else bg-rose-50 text-rose-700
                                @endif">

                                @if ($latestStatus === 'approved')
                                    Selesai · Disetujui
                                @elseif ($latestStatus === 'pending')
                                    Tahap 2 dari 4 · Menunggu Review
                                @else
                                    Perlu Revisi
                                @endif
                            </span>
                        @endif
                    </div>

                    <div class="mt-7">
                        <div class="relative">
                            <div class="absolute left-[12.5%] right-[12.5%] top-4 h-0.5 bg-slate-100"></div>

                            <div class="absolute left-[12.5%] top-4 h-0.5 bg-emerald-600 transition-all"
                                 style="width: {{ $currentStage > 0 ? (($currentStage - 1) / 3) * 75 : 0 }}%; max-width: 75%;">
                            </div>

                            <div class="relative grid grid-cols-4 gap-1">
                                @foreach ($stageLabels as $index => $label)
                                    @php
                                        $stage = $index + 1;
                                        $stageCompleted = $currentStage >= $stage;
                                        $stageCurrent = $currentStage === $stage;
                                    @endphp

                                    <div class="flex flex-col items-center text-center">
                                        <div class="relative z-10 flex h-8 w-8 items-center justify-center rounded-lg border
                                            @if ($stageCompleted) border-emerald-700 bg-emerald-700 text-white
                                            @elseif ($stageCurrent) border-sky-600 bg-sky-600 text-white
                                            @else border-slate-200 bg-slate-100 text-slate-400
                                            @endif">

                                            @if ($stageCompleted)
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                                                </svg>
                                            @else
                                                <span class="text-xs font-bold">{{ $stage }}</span>
                                            @endif
                                        </div>

                                        <p class="mt-2 text-[10px] font-semibold leading-4
                                            {{ $stageCurrent ? 'text-sky-800' : ($stageCompleted ? 'text-slate-700' : 'text-slate-400') }}">
                                            {{ $label }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        @if ($latestOwnDocument && $latestStatus === 'rejected' && filled($latestOwnDocument->rejection_reason))
                            <div class="mt-5 rounded-lg border border-rose-100 bg-rose-50 px-4 py-3 text-xs leading-5 text-rose-800">
                                <strong>Alasan penolakan:</strong>
                                {{ $latestOwnDocument->rejection_reason }}
                            </div>
                        @endif
                    </div>
                </section>
            @endif

            {{-- DAFTAR DOKUMEN DAN PANDUAN --}}
            <div class="grid grid-cols-1 items-start gap-5">

                {{-- DAFTAR DOKUMEN --}}
                <section class="min-w-0 overflow-hidden rounded-2xl border border-sky-100 bg-white shadow-[0_8px_24px_rgba(15,23,42,0.04)]">

                    <div class="flex flex-col justify-between gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center">
                        <div>
                            <h2 class="text-base font-bold text-slate-800">
                                Daftar Dokumen Terakhir
                            </h2>

                            <p class="mt-1 text-xs text-slate-500">
                                @if ($isAdmin)
                                    Dokumen terbaru yang diunggah ke sistem.
                                @else
                                    Dokumen tersedia serta status unggahan Anda.
                                @endif
                            </p>
                        </div>

                        <a href="{{ route('documents.index') }}"
                           class="inline-flex w-fit items-center rounded-xl border border-sky-100 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-sky-50 hover:text-sky-800">
                            Lihat Semua →
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-[700px] w-full divide-y divide-slate-100">

                            <thead class="bg-sky-50/60">
                                <tr>
                                    <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                        Judul Dokumen
                                    </th>
                                    <th class="px-3 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                        Kategori
                                    </th>
                                    <th class="px-3 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                        Tanggal
                                    </th>
                                    <th class="px-3 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                        Status
                                    </th>
                                    <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @forelse ($dashboardDocuments as $document)
                                    <tr class="transition hover:bg-sky-50/70">

                                        <td class="px-4 py-4">
                                            <div class="flex max-w-[260px] items-start gap-2.5">
                                                <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg
                                                    {{ $document->status === 'rejected' ? 'bg-rose-50 text-rose-600' : 'bg-sky-50 text-sky-700' }}">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 3.5h7l5 5v12H5v-15a2 2 0 0 1 2-2Z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 3.5v5h5"/>
                                                    </svg>
                                                </div>

                                                <div class="min-w-0">
                                                    <p class="line-clamp-2 text-xs font-semibold leading-5 text-slate-800">
                                                        {{ $document->title }}
                                                    </p>

                                                    <p class="mt-1 break-all text-[10px] text-slate-400">
                                                        {{ $document->file_name }}
                                                    </p>

                                                    @if ($isAdmin)
                                                        <p class="mt-2 text-[10px] text-slate-500">
                                                            Pengunggah: {{ $document->user->name ?? '-' }}
                                                        </p>

                                                        <p class="mt-1 text-[10px] text-slate-500">
                                                            Akses:
                                                            {{ ($document->visibility ?? 'public') === 'admin_only' ? 'Khusus Admin' : 'Publik' }}
                                                        </p>

                                                        <p class="mt-1 text-[10px] text-slate-500">
                                                            Letak fisik: {{ $document->physical_location ?: 'Belum diisi' }}
                                                        </p>

                                                        <p class="mt-1 text-[10px] text-slate-500">
                                                            Masa tampil:
                                                            @if ($document->expires_at)
                                                                Sampai {{ $document->expires_at->format('d/m/Y') }}
                                                            @else
                                                                Selamanya
                                                            @endif
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-3 py-4">
                                            <span class="inline-flex rounded-md bg-slate-100 px-2 py-1 text-[10px] font-medium text-slate-600">
                                                {{ $document->category->name ?? '-' }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-3 py-4 text-[10px] leading-4 text-slate-500">
                                            {{ $document->created_at->format('d M Y') }}
                                            <br>
                                            <span class="text-slate-400">
                                                {{ $document->created_at->format('H:i') }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-3 py-4">
                                            @if ($document->status === 'approved')
                                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-1 text-[10px] font-semibold text-emerald-700">
                                                    Terverifikasi
                                                </span>
                                            @elseif ($document->status === 'pending')
                                                <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2 py-1 text-[10px] font-semibold text-amber-700">
                                                    Menunggu
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 px-2 py-1 text-[10px] font-semibold text-rose-700">
                                                    Perlu Revisi
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-4">
                                            <div class="flex items-center justify-center gap-2">
                                                @if ($isAdmin || $document->status === 'approved')
                                                    <a href="{{ route('documents.view', $document) }}"
                                                       target="_blank"
                                                       title="Lihat PDF"
                                                       class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-sky-50 hover:text-sky-700">
                                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/>
                                                            <circle cx="12" cy="12" r="2.5"/>
                                                        </svg>
                                                    </a>

                                                    <a href="{{ route('documents.download', $document) }}"
                                                       title="Download"
                                                       class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-emerald-50 hover:text-emerald-700">
                                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 16v4a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-4"/>
                                                        </svg>
                                                    </a>
                                                @else
                                                    <span class="text-[10px] text-slate-400">
                                                        Menunggu approval
                                                    </span>
                                                @endif

                                                @if ($isAdmin)
                                                    <a href="{{ route('documents.edit', $document) }}"
                                                       title="Edit"
                                                       class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-amber-50 hover:text-amber-700">
                                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="m15 5 4 4M4 20l4-.8L19 8a2.12 2.12 0 0 0-3-3L5 16l-1 4Z"/>
                                                        </svg>
                                                    </a>

                                                    <form action="{{ route('documents.destroy', $document) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Hapus dokumen ini beserta file PDF-nya? Tindakan ini tidak dapat dibatalkan.');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                title="Hapus dokumen"
                                                                aria-label="Hapus dokumen {{ $document->title }}"
                                                                class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-rose-50 hover:text-rose-700">
                                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-5 py-12 text-center">
                                            <p class="text-sm font-semibold text-slate-700">
                                                Belum ada dokumen
                                            </p>

                                            <p class="mt-1 text-xs text-slate-500">
                                                Unggah dokumen atau ubah pencarian Anda.
                                            </p>

                                            <a href="{{ route('documents.create') }}"
                                               class="mt-4 inline-flex rounded-xl bg-sky-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-sky-700">
                                                + Unggah Dokumen
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col justify-between gap-2 border-t border-slate-100 px-5 py-3 sm:flex-row sm:items-center">
                        <p class="text-[10px] text-slate-500">
                            Menampilkan {{ $dashboardDocuments->count() }} dokumen terbaru
                        </p>

                        <a href="{{ route('documents.index') }}"
                           class="text-xs font-semibold text-sky-700 hover:underline">
                            Buka daftar dokumen lengkap →
                        </a>
                    </div>
                </section>

            {{-- DOKUMEN KHUSUS ADMIN --}}
            @if ($isAdmin)
                <section class="overflow-hidden rounded-2xl border border-sky-100 bg-white shadow-[0_8px_24px_rgba(15,23,42,0.04)]">

                    <div class="flex flex-col justify-between gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center">
                        <div>
                            <h2 class="text-base font-bold text-slate-800">
                                Dokumen Khusus Admin
                            </h2>

                            <p class="mt-2 text-xs text-slate-500">
                                Dokumen dengan akses terbatas. Bagian ini hanya ditampilkan kepada Admin.
                            </p>
                        </div>

                        <span class="w-fit rounded-full bg-sky-50 px-3 py-1 text-[10px] font-bold text-sky-800">
                            {{ $dashboardAdminOnlyDocuments->count() }} dokumen
                        </span>
                    </div>

                    @if ($dashboardAdminOnlyDocuments->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="min-w-[800px] w-full divide-y divide-slate-100">
                                <thead class="bg-sky-50/60">
                                    <tr>
                                        <th class="px-5 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Dokumen</th>
                                        <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Pengunggah</th>
                                        <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Kategori</th>
                                        <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Status</th>
                                        <th class="px-5 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Masa Tampil</th>
                                        <th class="px-5 py-3 text-center text-[10px] font-bold uppercase tracking-wider text-slate-500">Pengaturan</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($dashboardAdminOnlyDocuments as $privateDocument)
                                        <tr class="transition hover:bg-sky-50/70">
                                            <td class="px-5 py-4">
                                                <p class="max-w-[260px] text-xs font-semibold leading-5 text-slate-800">
                                                    {{ $privateDocument->title }}
                                                </p>

                                                <p class="mt-1 max-w-[260px] break-all text-[10px] text-slate-400">
                                                    {{ $privateDocument->file_name }}
                                                </p>

                                                <p class="mt-1 max-w-[260px] text-[10px] text-slate-500">
                                                    Letak fisik: {{ $privateDocument->physical_location ?: 'Belum diisi' }}
                                                </p>

                                                <span class="mt-2 inline-flex rounded-full bg-sky-50 px-2 py-0.5 text-[9px] font-bold text-sky-800">
                                                    ADMIN SAJA
                                                </span>
                                            </td>

                                            <td class="px-4 py-4 text-xs text-slate-600">
                                                {{ $privateDocument->user->name ?? '-' }}
                                            </td>

                                            <td class="px-4 py-4 text-xs text-slate-600">
                                                {{ $privateDocument->category->name ?? '-' }}
                                            </td>

                                            <td class="whitespace-nowrap px-4 py-4">
                                                @if ($privateDocument->status === 'approved')
                                                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-semibold text-emerald-700">Disetujui</span>
                                                @elseif ($privateDocument->status === 'rejected')
                                                    <span class="inline-flex rounded-full bg-rose-50 px-2.5 py-1 text-[10px] font-semibold text-rose-700">Ditolak</span>
                                                @else
                                                    <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-semibold text-amber-700">Pending</span>
                                                @endif
                                            </td>

                                            <td class="px-5 py-4 text-[10px] leading-5 text-slate-600">
                                                @if ($privateDocument->expires_at)
                                                    <p class="font-semibold">
                                                        Berakhir: {{ $privateDocument->expires_at->format('d/m/Y') }}
                                                    </p>
                                                    @if ($privateDocument->retention_started_at)
                                                        <p>
                                                            Mulai: {{ $privateDocument->retention_started_at->format('d/m/Y') }}
                                                        </p>
                                                    @endif
                                                @else
                                                    <p class="font-semibold">Selamanya</p>
                                                @endif
                                            </td>

                                            <td class="px-5 py-4 text-center">
                                                <a href="{{ route('documents.settings.edit', $privateDocument) }}"
                                                   class="inline-flex items-center justify-center rounded-xl bg-sky-50 px-3 py-2 text-[10px] font-semibold text-sky-800 transition hover:bg-sky-100">
                                                    Pengaturan Akses
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="px-5 py-10 text-center">
                            <p class="text-sm font-semibold text-slate-700">
                                Belum ada dokumen khusus Admin
                            </p>

                            <p class="mt-1 text-xs text-slate-500">
                                Atur akses dokumen menjadi “Khusus Admin” melalui Pengaturan Akses.
                            </p>

                            <a href="{{ route('documents.index') }}"
                               class="mt-4 inline-flex rounded-xl bg-sky-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-sky-700">
                                Buka Daftar Dokumen
                            </a>
                        </div>
                    @endif
                </section>
            @endif

                {{-- PANDUAN --}}
                <aside id="panduan" class="space-y-4">

                    <div class="rounded-2xl border border-sky-100 bg-white p-5 shadow-[0_8px_24px_rgba(15,23,42,0.04)]">
                        <div class="mb-4 flex items-center gap-2">
                            <svg class="h-5 w-5 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 21 20H3L12 3Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 3h.01"/>
                            </svg>

                            <h2 class="text-sm font-bold text-slate-800">
                                Panduan Ringkas Pengarsipan
                            </h2>
                        </div>

                        <div class="space-y-3">
                            <div class="rounded-lg border border-emerald-100 bg-emerald-50/70 p-3">
                                <p class="text-xs font-bold text-emerald-800">1. Format Dokumen</p>
                                <p class="mt-1 text-[11px] leading-5 text-slate-600">
                                    File yang diunggah harus menggunakan format PDF.
                                </p>
                            </div>

                            <div class="rounded-xl border border-sky-100 bg-sky-50/70 p-3">
                                <p class="text-xs font-bold text-sky-800">2. Ukuran Berkas</p>
                                <p class="mt-1 text-[11px] leading-5 text-slate-600">
                                    Perhatikan batas ukuran file pada kategori yang dipilih.
                                </p>
                            </div>

                            <div class="rounded-lg border border-amber-100 bg-amber-50/70 p-3">
                                <p class="text-xs font-bold text-amber-800">3. Proses Verifikasi</p>
                                <p class="mt-1 text-[11px] leading-5 text-slate-600">
                                    Dokumen baru berstatus Menunggu hingga disetujui Admin.
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('documents.create') }}"
                           class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-sky-700 px-4 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-sky-800">
                            Mulai Unggah Dokumen
                        </a>
                    </div>

                    {{-- LINK SERTIFIKAT AKREDITASI KHUSUS USER NON-ADMIN --}}
@if (!$isAdmin)
    <div class="mb-4 rounded-2xl border border-sky-100 bg-white p-5 shadow-[0_8px_24px_rgba(15,23,42,0.04)]">
        <h3 class="text-sm font-bold text-slate-800">
            Peraturan JDIH
        </h3>

        <p class="mt-2 text-xs leading-5 text-slate-500">
            Akses dokumen peraturan kampus melalui JDIH.
        </p>

        <a href="https://jdih.uinssc.ac.id/dokumen/peraturan"
           target="_blank"
           rel="noopener noreferrer"
           class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-sky-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-sky-700">
            Buka Peraturan JDIH →
        </a>
    </div>

    <div class="rounded-2xl border border-sky-100 bg-white p-5 shadow-[0_8px_24px_rgba(15,23,42,0.04)]">
        <h3 class="text-sm font-bold text-slate-800">
            Sertifikat Akreditasi Program Studi
        </h3>

        <p class="mt-2 text-xs leading-5 text-slate-500">
            Lihat informasi dan sertifikat akreditasi program studi melalui situs resmi universitas.
        </p>

        <a href="https://uinssc.ac.id/akreditasi-prodi"
           target="_blank"
           rel="noopener noreferrer"
           class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-sky-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-sky-700">
            Lihat Sertifikat Akreditasi →
        </a>
    </div>
@endif

                    <div class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50/80 via-white to-white p-5 shadow-[0_8px_24px_rgba(15,23,42,0.04)]">
                        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-sky-800">
                            Helpdesk Arsip
                        </p>

                        <h3 class="mt-2 text-sm font-bold text-slate-800">
                            Butuh bantuan?
                        </h3>

                        <p class="mt-1 text-xs leading-5 text-slate-600">
                            Hubungi pengelola sistem jika ada kendala pada unggahan atau proses verifikasi.
                        </p>

                        <div class="mt-4 border-t border-sky-100 pt-3">
                            <p class="text-[10px] leading-5 text-slate-500">
                                Silakan hubungi Admin kampus melalui saluran bantuan resmi yang tersedia.
                            </p>
                        </div>
                    </div>
                </aside>
            </div>

            {{-- AKTIVITAS ADMIN --}}
            @if ($isAdmin)
                <section class="overflow-hidden rounded-2xl border border-sky-100 bg-white shadow-[0_8px_24px_rgba(15,23,42,0.04)]">

                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                        <div>
                            <h2 class="text-sm font-bold text-slate-800">
                                Aktivitas Terbaru
                            </h2>
                            <p class="mt-1 text-xs text-slate-500">
                                Lima aktivitas terakhir di sistem.
                            </p>
                        </div>

                        <a href="{{ route('activity_logs.index') }}"
                           class="text-xs font-semibold text-sky-700 hover:underline">
                            Lihat Semua →
                        </a>
                    </div>

                    @if ($recentActivities->count())
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-100">
                                <thead class="bg-sky-50/60">
                                    <tr>
                                        <th class="px-5 py-3 text-left text-[10px] font-bold uppercase text-slate-500">Waktu</th>
                                        <th class="px-5 py-3 text-left text-[10px] font-bold uppercase text-slate-500">Pengguna</th>
                                        <th class="px-5 py-3 text-left text-[10px] font-bold uppercase text-slate-500">Aktivitas</th>
                                        <th class="px-5 py-3 text-left text-[10px] font-bold uppercase text-slate-500">Deskripsi</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($recentActivities as $activity)
                                        <tr class="transition hover:bg-sky-50/60">
                                            <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-500">
                                                {{ $activity->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                                            </td>

                                            <td class="whitespace-nowrap px-5 py-4">
                                                <p class="text-xs font-semibold text-slate-800">
                                                    {{ $activity->user->name ?? 'SISTEM' }}
                                                </p>
                                                <p class="mt-1 text-[10px] text-slate-500">
                                                    {{ $activity->user->role ?? '-' }}
                                                </p>
                                            </td>

                                            <td class="whitespace-nowrap px-5 py-4">
                                                <span class="rounded-full bg-sky-50 px-2.5 py-1 text-[10px] font-semibold text-sky-700">
                                                    {{ $activityLabels[$activity->action] ?? $activity->action }}
                                                </span>
                                            </td>

                                            <td class="px-5 py-4 text-xs leading-5 text-slate-600">
                                                {{ $activity->description }}

                                                @if (filled($activity->reason))
                                                    <p class="mt-1 text-slate-500">
                                                        {{ $activity->reason }}
                                                    </p>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="px-5 py-8 text-center text-xs text-slate-500">
                            Belum ada aktivitas yang tercatat.
                        </p>
                    @endif
                </section>
            @endif

        </div>
        {{-- FOOTER --}}
        <footer class="mt-auto border-t border-sky-200/80 bg-gradient-to-br from-sky-100 via-sky-50 to-pink-50 px-5 pt-9 pb-4 sm:px-8">
            <div class="mx-auto grid max-w-[1600px] grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <div class="flex items-center">
                        <div>
                            <img src="{{ asset('images/sipadok-logo-transparent.png') }}" alt="SIPADOK — Pengelolaan Arsip Digital UINSSC" class="h-[142px] w-[180px] object-contain object-left">
                        </div>
                    </div>
                    <p class="mt-4 max-w-md text-sm leading-6 text-slate-600">
                        Portal arsip digital kampus untuk mengelola, mengajukan, dan menemukan dokumen dengan lebih teratur.
                    </p>
                    <div class="mt-4 flex max-w-sm items-start gap-2 text-xs leading-5 text-slate-600">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-sky-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10c0 5.25-7.5 11-7.5 11S4.5 15.25 4.5 10a7.5 7.5 0 1 1 15 0Z"/>
                            <circle cx="12" cy="10" r="2.5"/>
                        </svg>
                        <span>Jl. Perjuangan By Pass Sunyaragi, Kec. Kesambi, Kota Cirebon, Jawa Barat 45131</span>
                    </div>
                    <span class="mt-4 inline-flex items-center gap-2 rounded-full border border-sky-200 bg-white/70 px-3 py-1.5 text-[11px] font-semibold text-sky-800">
                        <span class="h-2 w-2 rounded-full bg-pink-400"></span>
                        Arsip tertata, informasi terjaga
                    </span>
                </div>

                <div>
                    <h2 class="text-xs font-bold uppercase tracking-[0.14em] text-sky-900">Akses Cepat</h2>
                    <ul class="mt-4 space-y-3 text-sm text-slate-600">
                        <li><a class="transition hover:text-sky-800" href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li><a class="transition hover:text-sky-800" href="{{ route('documents.index') }}">Dokumen Arsip</a></li>
                        <li><a class="transition hover:text-sky-800" href="{{ route('documents.create') }}">Pengajuan &amp; Unggah</a></li>
                    </ul>
                </div>

                <div>
                    @if ($isAdmin)
                        <h2 class="text-xs font-bold uppercase tracking-[0.14em] text-sky-900">Administrasi</h2>
                        <ul class="mt-4 space-y-3 text-sm text-slate-600">
                            <li><a class="transition hover:text-sky-800" href="{{ route('documents.index', ['status' => 'pending']) }}">Manajemen &amp; Verifikasi</a></li>
                            <li><a class="transition hover:text-sky-800" href="{{ route('categories.index') }}">Kategori Arsip</a></li>
                            <li><a class="transition hover:text-sky-800" href="{{ route('users.index') }}">Manajemen User</a></li>
                            <li><a class="transition hover:text-sky-800" href="{{ route('activity_logs.index') }}">Log Aktivitas</a></li>
                        </ul>
                    @else
                        <h2 class="text-xs font-bold uppercase tracking-[0.14em] text-sky-900">Tentang SIPADOK</h2>
                        <p class="mt-4 text-sm leading-6 text-slate-600">
                            Sistem pengelolaan arsip digital untuk mendukung layanan dokumen kampus yang tertata dan mudah diakses.
                        </p>
                    @endif
                </div>

                <div>
                    <h2 class="text-xs font-bold uppercase tracking-[0.14em] text-sky-900">Link Cepat</h2>
                    <ul class="mt-4 space-y-3 text-sm text-slate-600">
                        <li><a class="transition hover:text-sky-800" href="https://uinssc.ac.id/" target="_blank" rel="noopener noreferrer">Website UINSSC</a></li>
                        <li><a class="transition hover:text-sky-800" href="https://info.uinssc.ac.id/" target="_blank" rel="noopener noreferrer">Info UINSSC</a></li>
                        <li><a class="transition hover:text-sky-800" href="https://uinssc.ac.id/kalender-akademik" target="_blank" rel="noopener noreferrer">Kalender Akademik</a></li>
                    </ul>
                </div>
            </div>

            <div class="mx-auto mt-8 flex max-w-[1600px] flex-col gap-2 border-t border-sky-200/80 pt-4 text-[10px] text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                <p>© {{ now()->year }} SIPADOK · UINSSC</p>
                <p>Sistem Pengelolaan Arsip Dokumen</p>
            </div>
        </footer>
    </main>
</div>

{{-- JAVASCRIPT TOMBOL SIDEBAR DASHBOARD --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const shell = document.getElementById('dashboardShell');
    const navButton = document.getElementById('dashboardToggleNav');
    const headerButton = document.getElementById('dashboardToggleHeader');

    if (!shell || !navButton || !headerButton) {
        return;
    }

    function setSidebarClosed(closed) {
        shell.classList.toggle('sidebar-collapsed', closed);

        navButton.setAttribute('aria-expanded', String(!closed));
        navButton.setAttribute(
            'aria-label',
            closed ? 'Buka sidebar' : 'Tutup sidebar'
        );
        navButton.setAttribute(
            'title',
            closed ? 'Buka sidebar' : 'Tutup sidebar'
        );

        headerButton.setAttribute('aria-expanded', String(!closed));
        headerButton.setAttribute(
            'aria-label',
            closed ? 'Buka sidebar' : 'Tutup sidebar'
        );
        headerButton.setAttribute(
            'title',
            closed ? 'Buka sidebar' : 'Tutup sidebar'
        );
    }

    navButton.addEventListener('click', function () {
        setSidebarClosed(
            !shell.classList.contains('sidebar-collapsed')
        );
    });

    headerButton.addEventListener('click', function () {
        setSidebarClosed(false);
    });

    setSidebarClosed(false);
});
</script>

</body>
</html>
