<x-app-layout>
    @php
        $isAdmin = Auth::user()->role === 'admin';
        $isFacultyAdmin = Auth::user()->role === 'admin_fakultas';
    @endphp

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Dokumen / Arsip
        </h2>
    </x-slot>

    <div class="py-12">

        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg">

                <div class="p-6">

                    <h3 class="text-2xl font-bold text-gray-800 mb-2">
                        {{ $isRejectedResubmission ? 'Revisi dan Kirim Ulang Dokumen' : 'Edit Dokumen' }}
                    </h3>

                    <p class="text-sm text-gray-500 mb-6">
                        @if ($isRejectedResubmission)
                            Perbaiki informasi sesuai alasan penolakan dan unggah PDF yang sudah diperbaiki. Dokumen akan kembali menunggu review.
                        @else
                            Ubah informasi dokumen atau ganti file PDF.
                        @endif
                    </p>

                    @if ($isRejectedResubmission && filled($document->rejection_reason))
                        <div class="mb-6 rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                            <span class="font-semibold">Alasan dokumen ditolak:</span> {{ $document->rejection_reason }}
                        </div>
                    @endif

                    {{-- Error --}}
                    @if ($errors->any())

                        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">

                            <ul class="list-disc list-inside">

                                @foreach ($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif

                    <form
                        method="POST"
                        action="{{ route('documents.update', $document) }}"
                        enctype="multipart/form-data"
                    >

                        @csrf
                        @method('PUT')

                        {{-- Kategori --}}
                        <div class="mb-5">

                            <label
                                for="category_id"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Kategori Arsip
                            </label>

                            <select
                                id="category_id"
                                name="category_id"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required
                            >

                                <option value="">
                                    -- Pilih Kategori --
                                </option>

                                @foreach ($categories as $category)

                                    <option
                                        value="{{ $category->id }}"
                                        data-max-size="{{ $category->max_file_size_mb }}"
                                        {{ old('category_id', $document->category_id) == $category->id ? 'selected' : '' }}
                                    >
                                        {{ $category->name }}
                                        (Maks. {{ $category->max_file_size_mb }} MB)
                                    </option>

                                @endforeach

                            </select>

                            @error('category_id')

                                <p class="text-sm text-red-600 mt-2">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>

                        @if ($isAdmin || $isFacultyAdmin)
                            <div class="mb-5">
                                <label class="mb-2 block text-sm font-medium text-gray-700">Fakultas Dokumen</label>
                                @if ($isAdmin)
                                    <select id="faculty" name="faculty" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-sky-500 focus:ring-sky-500">
                                        <option value="" @selected(!old('faculty', $document->faculty))>Semua orang</option>
                                        @foreach ($faculties as $faculty)
                                            <option value="{{ $faculty }}" @selected(old('faculty', $document->faculty) === $faculty)>{{ $faculty }}</option>
                                        @endforeach
                                    </select>
                                    @error('faculty')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                                @else
                                    <p class="rounded-lg border border-sky-100 bg-sky-50 px-4 py-3 text-sm text-sky-900">{{ Auth::user()->faculty }}</p>
                                @endif
                            </div>
                            <div class="mb-5">
                                <label for="audience_scope" class="mb-2 block text-sm font-medium text-gray-700">Jangkauan dokumen Biasa</label>
                                <select id="audience_scope" name="audience_scope" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-sky-500 focus:ring-sky-500">
                                    <option value="all" @selected(old('audience_scope', $document->audience_scope ?? 'all') === 'all')>Semua pengguna SIPADOK</option>
                                    <option value="faculty" @selected(old('audience_scope', $document->audience_scope) === 'faculty')>Sesama fakultas</option>
                                </select>
                                <p class="mt-1 text-xs text-gray-500">Pengaturan ini hanya berlaku untuk dokumen berkategori Biasa.</p>
                            </div>
                        @endif

                        {{-- Subkategori Bidang --}}
                        <div class="mb-5">
                            <label for="subcategory" class="mb-2 block text-sm font-medium text-gray-700">
                                Subkategori Bidang
                            </label>
                            <select id="subcategory" name="subcategory"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-sky-500 focus:ring-sky-500">
                                <option value="">-- Pilih Subkategori --</option>
                                @foreach ($subcategories as $subcategory)
                                    <option value="{{ $subcategory }}" @selected(old('subcategory', $document->subcategory) === $subcategory)>
                                        {{ $subcategory }}
                                    </option>
                                @endforeach
                            </select>
                            @error('subcategory')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Letak Dokumen Fisik --}}
                        <div class="mb-5">
                            <label for="physical_location" class="mb-2 block text-sm font-medium text-gray-700">
                                Letak Dokumen Fisik
                            </label>
                            <input type="text" id="physical_location" name="physical_location"
                                   value="{{ old('physical_location', $document->physical_location) }}"
                                   maxlength="255"
                                   placeholder="Contoh: Ruang Arsip A, Rak 03, Baris 2"
                                   class="w-full border-gray-300 rounded-lg shadow-sm focus:border-sky-500 focus:ring-sky-500">
                            @error('physical_location')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Judul --}}
                        <div class="mb-5">

                            <label
                                for="title"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Judul Dokumen
                            </label>

                            <input
                                type="text"
                                id="title"
                                name="title"
                                value="{{ old('title', $document->title) }}"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required
                            >

                            @error('title')

                                <p class="text-sm text-red-600 mt-2">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>

                        {{-- Deskripsi --}}
                        <div class="mb-5">

                            <label
                                for="description"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Deskripsi
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                rows="4"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >{{ old('description', $document->description) }}</textarea>

                            @error('description')

                                <p class="text-sm text-red-600 mt-2">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>

                        {{-- File lama --}}
                        <div class="mb-5">

                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                File Saat Ini
                            </label>

                            <div class="p-4 bg-gray-50 border rounded-lg">

                                <p class="text-sm text-gray-700">
                                    {{ $document->file_name }}
                                </p>

                                <p class="text-sm text-gray-500 mt-1">
                                    {{ number_format($document->file_size / 1024 / 1024, 2) }} MB
                                </p>

                            </div>

                        </div>

                        {{-- File baru --}}
                        <div class="mb-6">

                            <label
                                for="file"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                {{ $isRejectedResubmission ? 'Unggah PDF hasil revisi *' : 'Ganti File PDF' }}
                            </label>

                            <input
                                type="file"
                                id="file"
                                name="file"
                                accept="application/pdf,.pdf"
                                {{ $isRejectedResubmission ? 'required' : '' }}
                                class="w-full border border-gray-300 rounded-lg p-2"
                            >

                            <p
                                id="file-info"
                                class="text-sm text-gray-500 mt-2"
                            >
                                @if ($isRejectedResubmission)
                                    Wajib unggah file PDF yang sudah diperbaiki (maksimal 20 MB).
                                @else
                                    File baru bersifat opsional. Jika tidak dipilih, file lama tetap digunakan.
                                @endif
                            </p>

                            @error('file')

                                <p class="text-sm text-red-600 mt-2">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>

                        {{-- Tombol --}}
                        <div class="flex gap-3">

                            <button
                                type="submit"
                                class="px-5 py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700"
                            >
                                {{ $isRejectedResubmission ? 'Kirim Ulang untuk Review' : 'Simpan Perubahan' }}
                            </button>

                            <a
                                href="{{ route('documents.show', $document) }}"
                                class="px-5 py-2.5 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300"
                            >
                                Batal
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <script>

        const categorySelect = document.getElementById('category_id');
        const fileInfo = document.getElementById('file-info');

        function updateFileInfo() {

            if (!categorySelect) {
                return;
            }

            const selectedOption =
                categorySelect.options[categorySelect.selectedIndex];

            const maxSize =
                selectedOption.getAttribute('data-max-size');

            if (maxSize) {

                fileInfo.textContent =
                    `File pengganti wajib PDF dan maksimal ${maxSize} MB untuk kategori ini.`;

            }

        }

        if (categorySelect) {

            categorySelect.addEventListener(
                'change',
                updateFileInfo
            );

            updateFileInfo();

        }

        const facultySelect = document.getElementById('faculty');
        const audienceScopeSelect = document.getElementById('audience_scope');
        const facultyOnlyOption = audienceScopeSelect?.querySelector('option[value="faculty"]');
        function syncAudienceScope() {
            const allUsers = facultySelect && !facultySelect.value;
            if (allUsers && audienceScopeSelect) audienceScopeSelect.value = 'all';
            if (facultyOnlyOption) facultyOnlyOption.disabled = Boolean(allUsers);
        }
        facultySelect?.addEventListener('change', syncAudienceScope);
        syncAudienceScope();

    </script>

</x-app-layout>
