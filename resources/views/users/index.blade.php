<x-app-layout>
    <div class="py-8">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- =========================================================
                HEADER
            ========================================================== --}}
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Manajemen User
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Kelola akun pengguna dan hak akses sistem SIPADOK.
                    </p>
                </div>


                <a
                    href="{{ route('users.create') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700"
                >
                    + Tambah User
                </a>

            </div>


            {{-- =========================================================
                NOTIFIKASI SUCCESS
            ========================================================== --}}
            @if (session('success'))

                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>

            @endif


            {{-- =========================================================
                NOTIFIKASI ERROR
            ========================================================== --}}
            @if (session('error'))

                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    {{ session('error') }}
                </div>

            @endif


            {{-- =========================================================
                VALIDATION ERROR
            ========================================================== --}}
            @if ($errors->any())

                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4">

                    <div class="text-sm font-semibold text-red-700">
                        Terjadi kesalahan:
                    </div>

                    <ul class="mt-2 list-disc pl-5 text-sm text-red-600">

                        @foreach ($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- =========================================================
                SEARCH & FILTER
            ========================================================== --}}
            <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                <form
                    action="{{ route('users.index') }}"
                    method="GET"
                    class="grid grid-cols-1 gap-4 md:grid-cols-4"
                >

                    {{-- Search --}}
                    <div class="md:col-span-2">

                        <label
                            for="search"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Cari User
                        </label>

                        <input
                            type="text"
                            name="search"
                            id="search"
                            value="{{ request('search') }}"
                            placeholder="Cari berdasarkan nama atau email..."
                            class="w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >

                    </div>


                    {{-- Role --}}
                    <div>

                        <label
                            for="role"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Role
                        </label>

                        <select
                            name="role"
                            id="role"
                            class="w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >

                            <option value="">
                                Semua Role
                            </option>

                            <option
                                value="admin"
                                @selected(request('role') === 'admin')
                            >
                                Admin
                            </option>

                            <option value="admin_fakultas" @selected(request('role') === 'admin_fakultas')>Admin Fakultas</option>

                            <option
                                value="user"
                                @selected(request('role') === 'user')
                            >
                                User
                            </option>

                        </select>

                    </div>


                    {{-- Tombol --}}
                    <div class="flex items-end gap-2">

                        <button
                            type="submit"
                            class="rounded-xl bg-gray-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-gray-900"
                        >
                            Cari
                        </button>

                        <a
                            href="{{ route('users.index') }}"
                            class="rounded-xl bg-gray-100 px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-200"
                        >
                            Reset
                        </a>

                    </div>

                </form>

            </div>


            {{-- =========================================================
                TABLE
            ========================================================== --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                @if ($users->count())

                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">

                                <tr>

                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        No
                                    </th>

                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Nama
                                    </th>

                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Email
                                    </th>

                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Jenis Akun</th>

                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Role
                                    </th>

                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Fakultas</th>

                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Dibuat
                                    </th>

                                    <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Aksi
                                    </th>

                                </tr>

                            </thead>


                            <tbody class="divide-y divide-gray-200 bg-white">

                                @foreach ($users as $user)

                                    <tr class="hover:bg-gray-50">

                                        {{-- No --}}
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                            {{ $loop->iteration }}
                                        </td>


                                        {{-- Nama --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <div class="font-semibold text-gray-800">
                                                {{ $user->name }}
                                            </div>

                                            @if (Auth::id() === $user->id)

                                                <div class="mt-1 text-xs text-blue-600">
                                                    Akun yang sedang digunakan
                                                </div>

                                            @endif

                                        </td>


                                        {{-- Email --}}
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                            {{ $user->email }}
                                        </td>

                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                            @if ($user->isNipAccount())
                                                Dosen · NIP
                                            @elseif ($user->campusAccountType() === 'dosen')
                                                Dosen
                                            @elseif ($user->campusAccountType() === 'mahasiswa')
                                                Mahasiswa · NIM
                                            @else
                                                Akun lokal
                                            @endif
                                        </td>


                                        {{-- Role --}}
                                        <td class="min-w-[210px] px-6 py-4 align-top">

                                            @if ($user->role === 'admin')

                                                <span class="inline-flex rounded-full bg-violet-100 px-3 py-1 text-xs font-semibold text-violet-700">
                                                    Admin
                                                </span>

                                            @elseif ($user->role === 'admin_fakultas')
                                                <span class="inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-800">Admin Fakultas</span>
                                            @else

                                                <span class="inline-flex rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                                    User
                                                </span>

                                            @endif

                                            @if ($user->campusAccountType() === 'mahasiswa')
                                                <p class="mt-3 text-[10px] font-medium text-slate-500">Role tetap User (akun NIM)</p>
                                            @elseif ($user->isNipAccount() || in_array($user->role, ['admin', 'admin_fakultas'], true))
                                            <form action="{{ route('users.role.update', $user) }}" method="POST" class="mt-3 min-w-[190px] space-y-2">
                                                @csrf
                                                @method('PATCH')
                                                <label for="role-{{ $user->id }}" class="block text-[10px] font-semibold text-slate-500">Ubah role langsung</label>
                                                <select id="role-{{ $user->id }}" name="role" required
                                                        onchange="const box=this.form.querySelector('[data-faculty-wrap]');const field=box.querySelector('select');const required=this.value==='admin_fakultas';box.classList.toggle('hidden',!required);field.required=required;"
                                                        class="w-full rounded-lg border-slate-200 py-2 text-xs focus:border-sky-500 focus:ring-sky-200">
                                                    <option value="user" @selected($user->role === 'user')>User</option>
                                                    <option value="admin" @selected($user->role === 'admin')>Admin</option>
                                                    @if ($user->isNipAccount() || $user->role === 'admin_fakultas')
                                                        <option value="admin_fakultas" @selected($user->role === 'admin_fakultas')>Admin Fakultas</option>
                                                    @endif
                                                </select>
                                                <div data-faculty-wrap class="{{ $user->role === 'admin_fakultas' ? '' : 'hidden' }}">
                                                    <select name="faculty" {{ $user->role === 'admin_fakultas' ? 'required' : '' }} class="w-full rounded-lg border-slate-200 py-2 text-[10px] focus:border-sky-500 focus:ring-sky-200">
                                                        <option value="">Pilih fakultas</option>
                                                        @foreach (\App\Models\User::FACULTIES as $faculty)
                                                            <option value="{{ $faculty }}" @selected($user->faculty === $faculty)>{{ $faculty }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <button type="submit" class="w-full rounded-lg bg-sky-700 px-3 py-2 text-[10px] font-semibold text-white transition hover:bg-sky-800">Simpan Role</button>
                                            </form>
                                            @else
                                                <p class="mt-3 text-[10px] font-medium text-slate-500">Pengaturan role melalui Edit</p>
                                            @endif

                                        </td>

                                        <td class="px-6 py-4 text-sm text-gray-600">{{ $user->faculty ?: '—' }}</td>


                                        {{-- Dibuat --}}
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">

                                            {{ $user->created_at->format('d/m/Y H:i') }}

                                        </td>


                                        {{-- Aksi --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <div class="flex flex-nowrap justify-center gap-2">

                                                {{-- Edit --}}
                                                <a
                                                    href="{{ route('users.edit', $user) }}"
                                                    class="inline-flex h-10 shrink-0 items-center justify-center rounded-lg bg-amber-100 px-5 text-sm font-semibold text-amber-700 transition hover:bg-amber-200"
                                                >
                                                    Edit
                                                </a>


                                                {{-- Hapus --}}
                                                @if (Auth::id() !== $user->id)

                                                    <form
                                                        action="{{ route('users.destroy', $user) }}"
                                                        method="POST"
                                                        class="shrink-0"
                                                        onsubmit="return confirm('Yakin ingin menghapus user {{ $user->name }}?');"
                                                    >

                                                        @csrf
                                                        @method('DELETE')

                                                        <button
                                                            type="submit"
                                                            class="inline-flex h-10 items-center justify-center rounded-lg bg-rose-100 px-5 text-sm font-semibold text-rose-700 transition hover:bg-rose-200"
                                                        >
                                                            Hapus
                                                        </button>

                                                    </form>

                                                @endif

                                            </div>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    {{-- =================================================
                        EMPTY STATE
                    ================================================== --}}
                    <div class="px-6 py-16 text-center">

                        <h3 class="text-lg font-semibold text-gray-800">
                            User tidak ditemukan
                        </h3>

                        <p class="mt-2 text-sm text-gray-500">
                            Tidak ada user yang sesuai dengan pencarian atau filter.
                        </p>

                        <a
                            href="{{ route('users.index') }}"
                            class="mt-6 inline-flex rounded-xl bg-gray-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-gray-900"
                        >
                            Tampilkan Semua User
                        </a>

                    </div>

                @endif

            </div>

        </div>

    </div>
</x-app-layout>
