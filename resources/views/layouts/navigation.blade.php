<nav x-data="{ open: false }" class="border-b border-gray-200 bg-white">

    {{-- =========================================================
        BARIS ATAS
    ========================================================== --}}
    <div class="border-b border-gray-200">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">

            {{-- Logo / Nama Sistem --}}
            <div class="flex-1 text-center">
                <a
                    href="{{ route('dashboard') }}"
                    class="inline-block"
                >
                    <span class="flex flex-col items-center">
                        <img src="{{ asset('images/sipadok-logo-transparent.png') }}"
                             alt="SIPADOK — Pengelolaan Arsip Digital UINSSC"
                             class="h-[140px] w-[190px] object-contain">
                    </span>
                </a>
            </div>


            {{-- User Dropdown --}}
            <div class="absolute right-4 sm:right-6 lg:right-8">

                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">

                        <button
                            class="inline-flex items-center rounded-md border border-transparent bg-white px-3 py-2 text-base font-medium text-gray-600 transition hover:text-gray-800 focus:outline-none"
                        >

                            <span>
                                Selamat datang, {{ Auth::user()->name }}
                            </span>

                            <svg
                                class="ms-2 h-4 w-4 fill-current"
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 20 20"
                            >
                                <path
                                    fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd"
                                />
                            </svg>

                        </button>

                    </x-slot>


                    <x-slot name="content">

                        {{-- Profile --}}
                        <x-dropdown-link :href="route('profile.edit')">
                            Profil
                        </x-dropdown-link>


                        {{-- Logout --}}
                        <form method="POST" action="{{ route('logout') }}">

                            @csrf

                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                            >
                                Logout
                            </x-dropdown-link>

                        </form>

                    </x-slot>

                </x-dropdown>

            </div>

        </div>
    </div>


    {{-- =========================================================
        NAVIGASI DESKTOP
    ========================================================== --}}
    <div class="hidden border-b border-gray-100 sm:block">

        <div class="mx-auto flex max-w-7xl items-center justify-center px-4 sm:px-6 lg:px-8">

            <div class="flex items-center gap-8">

                {{-- Dashboard --}}
                <x-nav-link
                    :href="route('dashboard')"
                    :active="request()->routeIs('dashboard')"
                >
                    Dashboard
                </x-nav-link>


                {{-- Dokumen --}}
                <x-nav-link
                    :href="route('documents.index')"
                    :active="request()->routeIs('documents.*')"
                >
                    Dokumen / Arsip
                </x-nav-link>


                {{-- Menu Admin --}}
                @if (Auth::user()->role === 'admin')

                    {{-- Kategori --}}
                    <x-nav-link
                        :href="route('categories.index')"
                        :active="request()->routeIs('categories.*')"
                    >
                        Kategori Arsip
                    </x-nav-link>


                    {{-- Manajemen User --}}
                    <x-nav-link
                        :href="route('users.index')"
                        :active="request()->routeIs('users.*')"
                    >
                        Manajemen User
                    </x-nav-link>


                    {{-- Log Aktivitas --}}
                    <x-nav-link
                        :href="route('activity_logs.index')"
                        :active="request()->routeIs('activity_logs.*')"
                    >
                        Log Aktivitas
                    </x-nav-link>

                @endif

            </div>

        </div>

    </div>


    {{-- =========================================================
        MOBILE BUTTON
    ========================================================== --}}
    <div class="flex items-center justify-between px-4 py-3 sm:hidden">

        <div class="text-lg font-semibold text-gray-800">
            Menu
        </div>

        <button
            @click="open = ! open"
            class="inline-flex items-center justify-center rounded-md p-2 text-gray-500 transition hover:bg-gray-100 hover:text-gray-700 focus:outline-none"
        >

            <svg
                class="h-6 w-6"
                stroke="currentColor"
                fill="none"
                viewBox="0 0 24 24"
            >

                <path
                    :class="{'hidden': open, 'inline-flex': ! open}"
                    class="inline-flex"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 6h16M4 12h16M4 18h16"
                />

                <path
                    :class="{'hidden': ! open, 'inline-flex': open}"
                    class="hidden"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M6 18L18 6M6 6l12 12"
                />

            </svg>

        </button>

    </div>


    {{-- =========================================================
        MOBILE MENU
    ========================================================== --}}
    <div
        :class="{'block': open, 'hidden': ! open}"
        class="hidden border-t border-gray-100 sm:hidden"
    >

        <div class="space-y-1 px-4 pb-4 pt-3">

            {{-- Dashboard --}}
            <x-responsive-nav-link
                :href="route('dashboard')"
                :active="request()->routeIs('dashboard')"
            >
                Dashboard
            </x-responsive-nav-link>


            {{-- Dokumen --}}
            <x-responsive-nav-link
                :href="route('documents.index')"
                :active="request()->routeIs('documents.*')"
            >
                Dokumen / Arsip
            </x-responsive-nav-link>


            {{-- Admin --}}
            @if (Auth::user()->role === 'admin')

                {{-- Kategori --}}
                <x-responsive-nav-link
                    :href="route('categories.index')"
                    :active="request()->routeIs('categories.*')"
                >
                    Kategori Arsip
                </x-responsive-nav-link>


                {{-- Manajemen User --}}
                <x-responsive-nav-link
                    :href="route('users.index')"
                    :active="request()->routeIs('users.*')"
                >
                    Manajemen User
                </x-responsive-nav-link>


                {{-- Log Aktivitas --}}
                <x-responsive-nav-link
                    :href="route('activity_logs.index')"
                    :active="request()->routeIs('activity_logs.*')"
                >
                    Log Aktivitas
                </x-responsive-nav-link>

            @endif

        </div>


        {{-- Informasi User Mobile --}}
        <div class="border-t border-gray-200 px-4 pb-4 pt-4">

            <div class="text-sm font-medium text-gray-800">
                {{ Auth::user()->name }}
            </div>

            <div class="text-sm text-gray-500">
                {{ Auth::user()->email }}
            </div>


            <div class="mt-3 space-y-1">

                {{-- Profil --}}
                <x-responsive-nav-link
                    :href="route('profile.edit')"
                >
                    Profil
                </x-responsive-nav-link>


                {{-- Logout --}}
                <form
                    method="POST"
                    action="{{ route('logout') }}"
                >

                    @csrf

                    <x-responsive-nav-link
                        :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                    >
                        Logout
                    </x-responsive-nav-link>

                </form>

            </div>

        </div>

    </div>

</nav>
