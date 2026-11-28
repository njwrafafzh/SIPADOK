
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login | SIPADOK</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-br from-pink-50 via-white to-sky-50 font-sans text-slate-800 antialiased">

    <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-6 sm:px-6 sm:py-10 lg:px-10">

        {{-- DEKORASI LATAR --}}
        <div class="pointer-events-none absolute -left-32 -top-32 h-80 w-80 rounded-full bg-pink-200/45 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 -right-20 h-96 w-96 rounded-full bg-sky-200/60 blur-3xl"></div>

        {{-- KARTU LOGIN --}}
        <div class="relative z-10 grid w-full max-w-6xl overflow-hidden rounded-[2rem] border border-sky-100/80 bg-white shadow-[0_30px_90px_rgba(15,23,42,0.13)] lg:min-h-[650px] lg:grid-cols-2">

            {{-- PANEL BRANDING --}}
            <section class="relative hidden flex-col justify-between overflow-hidden bg-gradient-to-br from-pink-200 via-sky-100 to-sky-200 p-10 text-slate-800 lg:flex xl:p-12">

                {{-- Ornamen --}}
                <div class="pointer-events-none absolute -right-20 top-20 h-64 w-64 rounded-full border border-sky-500/15"></div>
                <div class="pointer-events-none absolute -right-10 top-32 h-44 w-44 rounded-full border border-sky-500/15"></div>
                <div class="pointer-events-none absolute -bottom-24 -left-20 h-72 w-72 rounded-full bg-white/35"></div>

                {{-- LOGO --}}
                <img src="{{ asset('images/sipadok-logo-transparent.png') }}"
                     alt="SIPADOK — Pengelolaan Arsip Digital UINSSC"
                     class="relative z-10 h-[140px] w-[195px] object-contain object-left">

                {{-- KONTEN BRANDING --}}
                <div class="relative z-10 my-12">
                    <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-sky-300/70 bg-white/45 px-3 py-1.5 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-sky-500"></span>
                        <span class="text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-700">
                            Portal Arsip Digital
                        </span>
                    </div>

                    <h2 class="max-w-md text-4xl font-bold leading-tight tracking-tight xl:text-[42px]">
                        Arsip Tertata,
                        <span class="text-pink-700">Informasi Terjaga.</span>
                    </h2>

                    <p class="mt-5 max-w-md text-sm leading-7 text-slate-700">
                        Kelola, ajukan, dan temukan dokumen kampus melalui satu sistem pengarsipan digital yang terstruktur dan mudah digunakan.
                    </p>

                    {{-- FITUR --}}
                    <div class="mt-9 space-y-4">

                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-sky-300/60 bg-white/45 text-sky-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 3.5h7l5 5v12H5v-15a2 2 0 0 1 2-2Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 3.5v5h5M9 13h6M9 16.5h6"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-sm font-semibold">Arsip Terpusat</p>
                                <p class="mt-0.5 text-xs text-slate-600">
                                    Dokumen tersimpan secara terorganisasi.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-pink-300/70 bg-pink-100/70 text-pink-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                                    <circle cx="12" cy="12" r="9"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-sm font-semibold">Verifikasi Dokumen</p>
                                <p class="mt-0.5 text-xs text-slate-600">
                                    Persetujuan dokumen oleh Admin.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-sky-300/60 bg-white/45 text-sky-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-sm font-semibold">Akses Terkontrol</p>
                                <p class="mt-0.5 text-xs text-slate-600">
                                    Akses sesuai hak pengguna.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- FOOTER BRANDING --}}
                <div class="relative z-10 border-t border-sky-300/70 pt-5">
                    <p class="text-[11px] text-slate-600">
                        SIPADOK · Sistem Pengelolaan Arsip Dokumen
                    </p>
                </div>
            </section>

            {{-- PANEL FORM LOGIN --}}
            <section class="flex flex-col justify-center bg-white px-6 py-8 sm:px-10 sm:py-12 lg:px-12 xl:px-14">

                {{-- LOGO MOBILE --}}
                <div class="mb-7 lg:hidden">
                    <img src="{{ asset('images/sipadok-logo-transparent.png') }}"
                         alt="SIPADOK — Pengelolaan Arsip Digital UINSSC"
                         class="h-[80px] w-[120px] object-contain object-left">
                </div>

                {{-- JUDUL FORM --}}
                <div class="mb-8">
                    <div class="mb-3 inline-flex items-center rounded-full border border-sky-100 bg-sky-50 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.16em] text-sky-800">
                        Selamat Datang
                    </div>

                    <h2 class="text-3xl font-extrabold tracking-tight text-slate-900">
                        Masuk ke Akun
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-slate-500">
                        Masukkan NIM/NIP/NIK kampus. Admin tetap dapat masuk menggunakan email.
                    </p>
                </div>

                {{-- STATUS LOGIN --}}
                @if (session('status'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs leading-5 text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- ERROR LOGIN --}}
                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3">
                        <p class="text-xs font-bold text-rose-800">
                            Login belum berhasil
                        </p>

                        <ul class="mt-2 space-y-1 text-xs leading-5 text-rose-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORM --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- NIM/NIP/NIK atau email admin --}}
                    <div>
                        <label for="username" class="mb-2 block text-xs font-bold text-slate-700">
                            NIM/NIP/NIK atau Email Admin
                        </label>

                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="8" r="4"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 21a8 8 0 0 1 16 0"/>
                            </svg>

                            <input
                                id="username"
                                name="username"
                                type="text"
                                value="{{ old('username') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="Masukkan NIM/NIP/NIK atau email admin"
                                class="h-12 w-full rounded-xl border-slate-200 bg-slate-50/70 pl-11 pr-4 text-sm text-slate-800 placeholder:text-slate-400 transition focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-100"
                            >
                        </div>

                        @error('username')
                            <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- PASSWORD --}}
                    <div>
                        <div class="mb-2 flex items-center justify-between gap-3">
                            <label for="password" class="block text-xs font-bold text-slate-700">
                                Kata Sandi
                            </label>

                            @if (Route::has('password.request'))
                                <a
                                    href="{{ route('password.request') }}"
                                    class="text-[11px] font-semibold text-sky-700 transition hover:text-sky-900 hover:underline"
                                >
                                    Lupa kata sandi?
                                </a>
                            @endif
                        </div>

                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="4" y="10" width="16" height="11" rx="2"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 0 1 8 0v3"/>
                            </svg>

                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan kata sandi"
                                class="h-12 w-full rounded-xl border-slate-200 bg-slate-50/70 py-3 pl-11 pr-12 text-sm text-slate-800 placeholder:text-slate-400 transition focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-100"
                            >

                            <button
                                type="button"
                                id="togglePassword"
                                class="absolute right-3 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-lg text-slate-400 transition hover:bg-sky-50 hover:text-sky-700"
                                aria-label="Tampilkan kata sandi"
                                aria-pressed="false"
                            >
                                <svg id="eyeIcon" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/>
                                    <circle cx="12" cy="12" r="2.5"/>
                                </svg>
                            </button>
                        </div>

                        @error('password')
                            <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- INGAT SAYA --}}
                    <div class="flex items-center">
                        <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2.5">
                            <input
                                id="remember_me"
                                name="remember"
                                type="checkbox"
                                class="h-4 w-4 rounded border-slate-300 text-sky-700 focus:ring-sky-500"
                            >

                            <span class="text-xs text-slate-600">
                                Ingat saya
                            </span>
                        </label>
                    </div>

                    {{-- TOMBOL MASUK --}}
                    <button
                        type="submit"
                        class="flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-sky-600 px-5 text-sm font-bold text-white shadow-md shadow-sky-900/10 transition hover:bg-sky-700 focus:outline-none focus:ring-4 focus:ring-sky-200 active:scale-[0.99]"
                    >
                        Masuk ke SIPADOK

                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                        </svg>
                    </button>

                </form>

                {{-- INFO KEAMANAN --}}
                <div class="mt-7 flex items-start gap-3 rounded-2xl border border-sky-100 bg-sky-50/60 p-4">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white text-sky-800 shadow-sm">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="4" y="10" width="16" height="11" rx="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 0 1 8 0v3"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-xs font-bold text-slate-700">
                            Akses sistem terlindungi
                        </p>
                        <p class="mt-1 text-[11px] leading-5 text-slate-500">
                            Gunakan akun yang terdaftar. Hak akses dan dokumen yang tersedia ditentukan berdasarkan peran pengguna.
                        </p>
                    </div>
                </div>

                {{-- FOOTER --}}
                <div class="mt-8 text-center">
                    <p class="text-[10px] text-slate-400">
                        SIPADOK · Sistem Pengelolaan Arsip Dokumen
                    </p>
                </div>
            </section>
        </div>
    </main>

    {{-- TOGGLE PASSWORD --}}
    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function () {
            const showPassword = passwordInput.type === 'password';

            passwordInput.type = showPassword ? 'text' : 'password';

            togglePassword.setAttribute(
                'aria-label',
                showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
            );

            togglePassword.setAttribute('aria-pressed', showPassword ? 'true' : 'false');

            eyeIcon.innerHTML = showPassword
                ? '<path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.8 10.8 0 0 1 12 5c6 0 9.5 7 9.5 7a15 15 0 0 1-3.2 4.1M6.2 6.2C3.8 8 2.5 12 2.5 12s3.5 7 9.5 7c1.6 0 3-.5 4.2-1.2"/>'
                : '<path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/>';
        });
    </script>

</body>
</html>
