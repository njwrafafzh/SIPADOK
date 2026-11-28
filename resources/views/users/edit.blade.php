<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-6">

                <a
                    href="{{ route('users.index') }}"
                    class="text-sm font-medium text-blue-600 hover:text-blue-800"
                >
                    ← Kembali ke Manajemen User
                </a>

                <h1 class="mt-3 text-2xl font-bold text-gray-800">
                    Edit User
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Perbarui informasi akun dan hak akses pengguna.
                </p>

            </div>


            {{-- Form --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

                @if ($errors->any())

                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4">

                        <div class="text-sm font-semibold text-red-700">
                            Terdapat kesalahan:
                        </div>

                        <ul class="mt-2 list-disc pl-5 text-sm text-red-600">

                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach

                        </ul>

                    </div>

                @endif


                <form
                    action="{{ route('users.update', $user) }}"
                    method="POST"
                    class="space-y-6"
                >

                    @csrf
                    @method('PUT')


                    {{-- Nama --}}
                    <div>

                        <label
                            for="name"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Nama
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name', $user->name) }}"
                            required
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >

                    </div>


                    {{-- Email --}}
                    <div>

                        <label
                            for="email"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email', $user->email) }}"
                            required
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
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

                        @if ($user->campusAccountType() === 'mahasiswa')
                            <input type="hidden" name="role" value="user">
                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700">User <span class="ml-2 text-xs font-normal text-slate-500">Role mahasiswa (NIM) tetap User</span></div>
                        @else
                        <select
                            name="role"
                            id="role"
                            required
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >

                            <option
                                value="user"
                                @selected(old('role', $user->role) === 'user')
                            >
                                User
                            </option>

                            <option
                                value="admin"
                                @selected(old('role', $user->role) === 'admin')
                            >
                                Admin
                            </option>

                            @if ($user->isNipAccount() || $user->role === 'admin_fakultas')
                                <option value="admin_fakultas" @selected(old('role', $user->role) === 'admin_fakultas')>Admin Fakultas</option>
                            @endif

                        </select>
                        @endif

                        @if (Auth::id() === $user->id)

                            <p class="mt-2 text-xs text-blue-600">
                                Akun Admin yang sedang digunakan tidak dapat menurunkan rolenya sendiri.
                            </p>

                        @endif

                    </div>

                    <div>
                        <label for="faculty" class="mb-2 block text-sm font-medium text-gray-700">Fakultas</label>
                        <select name="faculty" id="faculty" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Pilih jika diperlukan</option>
                            @foreach ($faculties as $faculty)
                                <option value="{{ $faculty }}" @selected(old('faculty', $user->faculty) === $faculty)>{{ $faculty }}</option>
                            @endforeach
                        </select>
                        @error('faculty')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>


                    @if ($user->campusAccountType() === 'mahasiswa')
                        <input type="hidden" name="member_type" value="mahasiswa">
                    @else
                    <div>
                        <label for="member_type" class="mb-2 block text-sm font-medium text-gray-700">Jenis Pengguna Kampus</label>
                        <select name="member_type" id="member_type" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Belum ditentukan</option>
                            <option value="mahasiswa" @selected(old('member_type', $user->member_type) === 'mahasiswa')>Mahasiswa</option>
                            <option value="dosen" @selected(old('member_type', $user->member_type) === 'dosen')>Dosen</option>
                        </select>
                    </div>
                    @endif

                    {{-- Password Baru --}}
                    <div>

                        <label
                            for="password"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Password Baru
                        </label>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            placeholder="Kosongkan jika tidak ingin mengubah password"
                        >

                        <p class="mt-2 text-xs text-gray-500">
                            Isi hanya jika password ingin diganti. Minimal 8 karakter.
                        </p>

                    </div>


                    {{-- Konfirmasi Password --}}
                    <div>

                        <label
                            for="password_confirmation"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Konfirmasi Password Baru
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            placeholder="Ulangi password baru"
                        >

                    </div>


                    {{-- Tombol --}}
                    <div class="flex flex-wrap gap-3 pt-2">

                        <button
                            type="submit"
                            class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
                        >
                            Simpan Perubahan
                        </button>

                        <a
                            href="{{ route('users.index') }}"
                            class="rounded-xl bg-gray-100 px-6 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-200"
                        >
                            Batal
                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>
