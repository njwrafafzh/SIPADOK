<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SIPADOK | Sistem Arsip Digital</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Navigasi utama ditampilkan sebagai baris horizontal di bagian atas. */
        #appSidebar {
            display: none !important;
        }

        #headerBrand {
            display: flex !important;
        }

        #sidebarToggleHeader,
        #sidebarToggleNav {
            display: none !important;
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
            background-color: #0284c7;
            content: "";
        }

        /* Warna dasar tema dikelola lewat palette SIPADOK di tailwind.config.js. */
    </style>
</head>

<body class="min-h-screen bg-sky-50/60 font-sans text-slate-800 antialiased">

@php
    $isAdmin = Auth::check() && Auth::user()->role === 'admin';
    $isFacultyAdmin = Auth::check() && Auth::user()->role === 'admin_fakultas';
    $unreadPendingUploadCount = $isAdmin
        ? Auth::user()->unreadNotifications()->where('type', \App\Notifications\PendingDocumentUploadedNotification::class)->count()
        : 0;
@endphp

<div id="appShell" class="min-h-screen lg:flex lg:items-start">

    {{-- SIDEBAR --}}
    <aside
        id="appSidebar"
        class="relative hidden shrink-0 flex-col border-r border-slate-200 bg-white lg:flex lg:overflow-hidden"
    >

        {{-- LOGO SIDEBAR --}}
        <a
            href="{{ route('dashboard') }}"
            class="flex h-[76px] shrink-0 flex-col items-start justify-center border-b border-slate-100 px-5"
        >
            <img
                src="{{ asset('images/sipadok-logo-transparent.png') }}"
                alt="SIPADOK — Pengelolaan Arsip Digital UINSSC"
                class="h-[62px] w-[175px] object-contain object-left"
            >
        </a>

        {{-- NAVIGASI --}}
        <div class="min-h-0 flex-1 px-3 pt-6 pb-6">

            {{-- JUDUL NAVIGASI DAN TOMBOL TUTUP --}}
            <div class="mb-3 flex items-center justify-between gap-2 px-3">

                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">
                    Navigasi Utama
                </p>

                <button
                    type="button"
                    id="sidebarToggleNav"
                    aria-label="Tutup sidebar"
                    aria-expanded="true"
                    title="Tutup sidebar"
                    class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-400"
                >
                    <svg
                        class="h-5 w-5"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                    >
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

            </div>

            <nav class="space-y-1.5">

                {{-- DASHBOARD --}}
                <a
                    href="{{ route('dashboard') }}"
                        class="{{ request()->routeIs('dashboard') ? 'bg-sky-200 text-slate-800 shadow-sm' : 'text-slate-600 hover:bg-sky-50' }} flex items-center gap-3 rounded-lg px-3 py-3 text-xs font-medium transition"
                >
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="7" height="7" rx="1"/>
                    </svg>

                    Dashboard Arsip
                </a>

                {{-- DOKUMEN --}}
                <a
                    href="{{ route('documents.index') }}"
                        class="{{ request()->routeIs('documents.index', 'documents.show', 'documents.edit', 'documents.settings.edit') ? 'bg-sky-200 text-slate-800 shadow-sm' : 'text-slate-600 hover:bg-sky-50' }} flex items-center gap-3 rounded-lg px-3 py-3 text-xs font-medium transition"
                >
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 3.5h7l5 5v12H5v-15a2 2 0 0 1 2-2Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 3.5v5h5M9 13h6M9 16.5h6"/>
                    </svg>

                    Dokumen Arsip
                </a>

                {{-- UPLOAD --}}
                <a
                    href="{{ route('documents.create') }}"
                        class="{{ request()->routeIs('documents.create') ? 'bg-sky-200 text-slate-800 shadow-sm' : 'text-slate-600 hover:bg-sky-50' }} flex items-center gap-3 rounded-lg px-3 py-3 text-xs font-medium transition"
                >
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L8 8m4-4 4 4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 15v4a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-4"/>
                    </svg>

                    Pengajuan &amp; Unggah
                </a>

                {{-- MENU KHUSUS ADMIN --}}
                @if ($isAdmin)

                    <div class="mb-2 mt-7 px-3 text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">
                        Administrasi
                    </div>

                    {{-- VERIFIKASI --}}
                    <a
                        href="{{ route('documents.index', ['status' => 'pending']) }}"
                        class="flex items-center gap-3 rounded-lg px-3 py-3 text-xs font-medium text-slate-600 transition hover:bg-slate-100"
                    >
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                        </svg>

                        Manajemen &amp; Verifikasi
                        @if (($unreadPendingUploadCount ?? 0) > 0)
                            <span class="ml-auto rounded-full bg-rose-600 px-2 py-0.5 text-[10px] font-bold text-white">{{ $unreadPendingUploadCount > 9 ? '9+' : $unreadPendingUploadCount }}</span>
                        @endif
                    </a>

                    {{-- DOKUMEN PER FAKULTAS --}}
                    <a
                        href="{{ route('documents.faculties') }}"
                        class="{{ request()->routeIs('documents.faculties') ? 'bg-sky-200 text-slate-800 shadow-sm' : 'text-slate-600 hover:bg-sky-50' }} flex items-center gap-3 rounded-lg px-3 py-3 text-xs font-medium transition"
                    >
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18M5 20V8l7-4 7 4v12M9 20v-6h6v6M8 9h.01M12 9h.01M16 9h.01"/>
                        </svg>
                        Dokumen per Fakultas
                    </a>

                    {{-- KATEGORI --}}
                    <a
                        href="{{ route('categories.index') }}"
                        class="{{ request()->routeIs('categories.*') ? 'bg-sky-200 text-slate-800 shadow-sm' : 'text-slate-600 hover:bg-sky-50' }} flex items-center gap-3 rounded-lg px-3 py-3 text-xs font-medium transition"
                    >
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 7a2 2 0 0 1 2-2h5l2 2h5.5a2 2 0 0 1 2 2v8.5a2 2 0 0 1-2 2h-12a2 2 0 0 1-2-2V7Z"/>
                        </svg>

                        Kategori &amp; Klasifikasi
                    </a>

                    {{-- MANAJEMEN USER --}}
                    <a
                        href="{{ route('users.index') }}"
                        class="{{ request()->routeIs('users.*') ? 'bg-sky-200 text-slate-800 shadow-sm' : 'text-slate-600 hover:bg-sky-50' }} flex items-center gap-3 rounded-lg px-3 py-3 text-xs font-medium transition"
                    >
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="9" cy="8" r="3"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 19v-1.5a5.5 5.5 0 0 1 11 0V19M16 5.5a3 3 0 0 1 0 5.8M17 14a4.5 4.5 0 0 1 3.5 4.4V19"/>
                        </svg>

                        Manajemen User
                    </a>

                    {{-- LOG AKTIVITAS --}}
                    <a
                        href="{{ route('activity_logs.index') }}"
                        class="{{ request()->routeIs('activity_logs.*') ? 'bg-sky-200 text-slate-800 shadow-sm' : 'text-slate-600 hover:bg-sky-50' }} flex items-center gap-3 rounded-lg px-3 py-3 text-xs font-medium transition"
                    >
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V9m5 10V5m5 14v-7m5 7V3"/>
                        </svg>

                        Log Audit &amp; Laporan
                    </a>

                @endif

            </nav>

            {{-- PANDUAN KHUSUS USER --}}
            @if (!$isAdmin && !$isFacultyAdmin)
                <div class="mt-8 rounded-xl border border-blue-100 bg-blue-50/70 p-4">

                    <p class="text-xs font-bold text-blue-900">
                        Panduan Pengarsipan
                    </p>

                    <p class="mt-2 text-[11px] leading-5 text-slate-600">
                        Dokumen harus berbentuk PDF dan akan menunggu persetujuan Admin sebelum tersedia.
                    </p>

                    <a
                        href="{{ route('documents.create') }}"
                        class="mt-3 inline-flex text-[11px] font-bold text-blue-800 hover:underline"
                    >
                        Mulai unggah →
                    </a>

                </div>
            @endif

        </div>

        {{-- FOOTER SIDEBAR DI PALING BAWAH --}}
        <div class="mt-auto shrink-0 border-t border-slate-100 bg-white px-5 py-5">
            <p class="text-[10px] text-slate-400">
                SIPADOK · Sistem Arsip Kampus
            </p>
        </div>

    </aside>

    {{-- AREA UTAMA --}}
    <div id="appMain" class="flex min-h-screen min-w-0 flex-1 flex-col">

        {{-- HEADER --}}
        <header class="sticky top-0 z-20 flex min-h-[68px] flex-wrap items-center gap-x-3 gap-y-2 border-b border-sky-100 bg-white/95 px-4 py-2 backdrop-blur sm:gap-x-4 sm:px-6 lg:gap-x-3 lg:px-6 {{ $isAdmin ? 'lg:grid lg:grid-cols-[116px_minmax(0,1fr)_220px] lg:grid-rows-[auto_auto] lg:gap-y-0' : 'lg:flex-nowrap' }}">

            {{-- TOMBOL GARIS TIGA: PALING KIRI --}}
            <button
                type="button"
                id="sidebarToggleHeader"
                aria-label="Buka sidebar"
                aria-expanded="false"
                title="Buka sidebar"
                class="h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-100 hover:text-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-400"
            >
                <svg
                    class="h-5 w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                >
                    <path d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            {{-- LOGO SIPADOK: TETAP TAMPIL KETIKA SIDEBAR DITUTUP --}}
            <a
                id="headerBrand"
                href="{{ route('dashboard') }}"
                class="order-1 flex shrink-0 flex-col items-start {{ $isAdmin ? 'lg:col-start-1 lg:row-start-1 lg:row-span-2' : '' }}"
            >
                <img
                    src="{{ asset('images/sipadok-logo-transparent.png') }}"
                    alt="SIPADOK — Pengelolaan Arsip Digital UINSSC"
                    class="{{ $isAdmin ? 'h-[84px] w-[116px]' : 'h-[82px] w-[116px]' }} object-contain object-left"
                >

            </a>

            {{-- NAVIGASI DESKTOP: SEJAJAR DENGAN BRAND DAN PENCARIAN --}}
                <nav aria-label="Navigasi utama" class="order-2 hidden min-w-0 flex-1 items-center gap-1 overflow-x-auto whitespace-nowrap lg:flex lg:justify-center {{ $isAdmin ? 'admin-navigation lg:col-start-2 lg:row-start-1' : '' }}">
                <a href="{{ route('dashboard') }}" class="shrink-0 border-b-2 border-b-transparent px-3 py-2.5 text-xs font-semibold transition {{ request()->routeIs('dashboard') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Dashboard</a>
                <a href="{{ route('documents.index') }}" class="shrink-0 border-b-2 border-b-transparent px-3 py-2.5 text-xs font-semibold transition {{ request()->routeIs('documents.index', 'documents.show', 'documents.edit', 'documents.settings.edit') && request('status') !== 'pending' ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Dokumen Arsip</a>
                <a href="{{ route('documents.create') }}" class="shrink-0 border-b-2 border-b-transparent px-3 py-2.5 text-xs font-semibold transition {{ request()->routeIs('documents.create') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Pengajuan &amp; Unggah</a>
            </nav>

            {{-- PROFIL --}}
            <div class="order-4 ml-auto flex shrink-0 items-center gap-3 {{ $isAdmin ? 'lg:col-start-3 lg:row-start-1 lg:ml-0 lg:self-center' : '' }}">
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
                            <p class="max-w-48 truncate text-xs font-bold text-slate-800">{{ Auth::user()->name }}</p>
                            <p class="mt-1 text-[10px] text-slate-500">Administrator</p>
                        </div>
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-sky-100 text-sm font-bold text-sky-800 ring-1 ring-sky-200">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    </div>
                @else
                    <div class="hidden max-w-[420px] text-right sm:block">
                        <p class="max-w-64 truncate text-xs font-bold text-slate-800">{{ Auth::user()->name }}</p>
                        <p class="mt-0.5 text-[10px] text-slate-500">{{ $isFacultyAdmin ? 'Admin Fakultas' : (Auth::user()->member_type ? ucfirst(Auth::user()->member_type) : 'Pengguna SIPADOK') }}</p>
                        @if ($isFacultyAdmin)
                            <p class="mt-0.5 max-w-64 whitespace-normal break-words text-[10px] font-bold leading-snug text-sky-700">{{ Auth::user()->faculty }}</p>
                        @else
                            <p class="mt-0.5 max-w-64 whitespace-normal break-words text-[10px] font-bold leading-snug text-sky-700">
                                {{ Auth::user()->faculty ?: 'Fakultas belum tersedia' }}
                            </p>
                            <p class="mt-0.5 max-w-64 whitespace-normal break-words text-[10px] leading-snug text-slate-500">
                                {{ Auth::user()->program_studi ?: 'Jurusan belum tersedia' }}
                            </p>
                        @endif
                    </div>
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-sky-100 text-sm font-bold text-sky-800 ring-1 ring-sky-200">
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

                <nav aria-label="Navigasi administrasi" class="admin-navigation order-5 hidden min-w-0 items-center justify-center gap-1 overflow-x-auto whitespace-nowrap lg:col-start-2 lg:row-start-2 lg:flex lg:pb-1">
                    <a href="{{ route('documents.index', ['status' => 'pending']) }}" class="inline-flex shrink-0 items-center border-b-2 border-b-transparent px-2.5 py-2 text-[11px] font-semibold transition {{ request()->routeIs('documents.index') && request('status') === 'pending' ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Manajemen &amp; Verifikasi @if ($unreadPendingUploadCount > 0)<span class="ml-1 rounded-full bg-rose-600 px-1.5 py-0.5 text-[9px] font-bold text-white">{{ $unreadPendingUploadCount > 9 ? '9+' : $unreadPendingUploadCount }}</span>@endif</a>
                    <a href="{{ route('documents.faculties') }}" class="inline-flex shrink-0 items-center border-b-2 border-b-transparent px-2.5 py-2 text-[11px] font-semibold transition {{ request()->routeIs('documents.faculties') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Dokumen per Fakultas</a>
                    <a href="{{ route('categories.index') }}" class="inline-flex shrink-0 items-center border-b-2 border-b-transparent px-2.5 py-2 text-[11px] font-semibold transition {{ request()->routeIs('categories.*') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Kategori</a>
                    <a href="{{ route('users.index') }}" class="inline-flex shrink-0 items-center border-b-2 border-b-transparent px-2.5 py-2 text-[11px] font-semibold transition {{ request()->routeIs('users.*') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Manajemen User</a>
                    <a href="{{ route('access-requests.index') }}" class="inline-flex shrink-0 items-center border-b-2 border-b-transparent px-2.5 py-2 text-[11px] font-semibold transition {{ request()->routeIs('access-requests.index') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Permintaan Akses</a>
                    <a href="{{ route('activity_logs.index') }}" class="inline-flex shrink-0 items-center border-b-2 border-b-transparent px-2.5 py-2 text-[11px] font-semibold transition {{ request()->routeIs('activity_logs.*') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Log Aktivitas</a>
                </nav>
            @endif

        </header>

        {{-- NAVIGASI MOBILE --}}
        <nav aria-label="Navigasi utama" class="{{ $isAdmin ? 'admin-navigation' : '' }} border-b border-sky-100 bg-white/95 px-4 py-2 sm:px-6 lg:hidden">
            <div class="flex justify-center gap-2 overflow-x-auto">
                <a href="{{ route('dashboard') }}" class="whitespace-nowrap border-b-2 border-b-transparent px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('dashboard') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Dashboard</a>
                <a href="{{ route('documents.index') }}" class="whitespace-nowrap border-b-2 border-b-transparent px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('documents.index', 'documents.show', 'documents.edit', 'documents.settings.edit') && request('status') !== 'pending' ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Dokumen Arsip</a>
                <a href="{{ route('documents.create') }}" class="whitespace-nowrap border-b-2 border-b-transparent px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('documents.create') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Pengajuan &amp; Unggah</a>
            </div>
        </nav>

        @if ($isAdmin)
            <nav aria-label="Navigasi admin" class="admin-navigation border-b border-sky-100 bg-white/95 px-4 py-2 sm:px-6 lg:hidden">
                <div class="flex justify-center gap-2 overflow-x-auto">
                    <a href="{{ route('documents.index', ['status' => 'pending']) }}" class="inline-flex whitespace-nowrap border-b-2 border-b-transparent px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('documents.index') && request('status') === 'pending' ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Manajemen &amp; Verifikasi @if ($unreadPendingUploadCount > 0)<span class="ml-1 rounded-full bg-rose-600 px-1.5 py-0.5 text-[9px] font-bold text-white">{{ $unreadPendingUploadCount > 9 ? '9+' : $unreadPendingUploadCount }}</span>@endif</a>
                    <a href="{{ route('documents.faculties') }}" class="inline-flex whitespace-nowrap border-b-2 border-b-transparent px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('documents.faculties') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Dokumen per Fakultas</a>
                    <a href="{{ route('categories.index') }}" class="inline-flex whitespace-nowrap border-b-2 border-b-transparent px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('categories.*') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Kategori</a>
                    <a href="{{ route('users.index') }}" class="inline-flex whitespace-nowrap border-b-2 border-b-transparent px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('users.*') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Manajemen User</a>
                    <a href="{{ route('access-requests.index') }}" class="inline-flex whitespace-nowrap border-b-2 border-b-transparent px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('access-requests.index') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Permintaan Akses</a>
                    <a href="{{ route('activity_logs.index') }}" class="inline-flex whitespace-nowrap border-b-2 border-b-transparent px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('activity_logs.*') ? '!border-b-sky-600 text-sky-800' : 'text-slate-600 hover:border-b-transparent hover:text-sky-800' }}">Log Aktivitas</a>
                </div>
            </nav>
        @endif

        {{-- ISI HALAMAN --}}
        <main class="w-full flex-1 px-4 py-6 sm:px-6 lg:px-8">

            <div class="mx-auto w-full max-w-[1600px]">

                @isset($header)
                    <div class="mb-6">
                        {{ $header }}
                    </div>
                @endisset

                {{ $slot }}

            </div>

        </main>

        {{-- FOOTER UTAMA --}}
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
                        @unless ($isFacultyAdmin)
                            <li><a class="transition hover:text-sky-800" href="{{ route('access-requests.mine') }}">Permintaan Hak Akses Saya</a></li>
                        @endunless
                    </ul>
                </div>

                <div>
                    @if ($isAdmin)
                        <h2 class="text-xs font-bold uppercase tracking-[0.14em] text-sky-900">Administrasi</h2>
                        <ul class="mt-4 space-y-3 text-sm text-slate-600">
                            <li><a class="transition hover:text-sky-800" href="{{ route('documents.index', ['status' => 'pending']) }}">Manajemen &amp; Verifikasi</a></li>
                            <li><a class="transition hover:text-sky-800" href="{{ route('categories.index') }}">Kategori Arsip</a></li>
                            <li><a class="transition hover:text-sky-800" href="{{ route('users.index') }}">Manajemen User</a></li>
                            <li><a class="transition hover:text-sky-800" href="{{ route('access-requests.index') }}">Permintaan Hak Akses</a></li>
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

    </div>

</div>

{{-- JAVASCRIPT TOMBOL SIDEBAR --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const appShell = document.getElementById('appShell');
        const navToggle = document.getElementById('sidebarToggleNav');
        const headerToggle = document.getElementById('sidebarToggleHeader');

        if (!appShell || !navToggle || !headerToggle) {
            return;
        }

        function updateSidebarState(isCollapsed) {
            appShell.classList.toggle(
                'sidebar-collapsed',
                isCollapsed
            );

            navToggle.setAttribute(
                'aria-expanded',
                String(!isCollapsed)
            );

            navToggle.setAttribute(
                'aria-label',
                isCollapsed ? 'Buka sidebar' : 'Tutup sidebar'
            );

            navToggle.setAttribute(
                'title',
                isCollapsed ? 'Buka sidebar' : 'Tutup sidebar'
            );

            headerToggle.setAttribute(
                'aria-expanded',
                String(!isCollapsed)
            );

            headerToggle.setAttribute(
                'aria-label',
                isCollapsed ? 'Buka sidebar' : 'Tutup sidebar'
            );

            headerToggle.setAttribute(
                'title',
                isCollapsed ? 'Buka sidebar' : 'Tutup sidebar'
            );
        }

        // Tombol di dalam sidebar untuk menutup menu.
        navToggle.addEventListener('click', function () {
            const isCurrentlyCollapsed =
                appShell.classList.contains('sidebar-collapsed');

            updateSidebarState(!isCurrentlyCollapsed);
        });

        // Tombol paling kiri di header untuk membuka kembali menu.
        headerToggle.addEventListener('click', function () {
            updateSidebarState(false);
        });

        // Awal halaman: sidebar terbuka.
        updateSidebarState(false);
    });
</script>

</body>
</html>
