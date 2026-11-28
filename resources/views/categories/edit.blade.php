<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Kategori Arsip
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-2xl font-bold text-gray-800 mb-2">
                        Edit Kategori
                    </h3>

                    <p class="text-sm text-gray-500 mb-6">
                        Ubah nama, deskripsi, atau batas ukuran file kategori.
                    </p>

                    <form
                        method="POST"
                        action="{{ route('categories.update', $category) }}"
                    >
                        @csrf
                        @method('PUT')

                        {{-- Nama kategori --}}
                        <div class="mb-5">
                            <label
                                for="name"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Nama Kategori
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $category->name) }}"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required
                            >

                            @error('name')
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
                            >{{ old('description', $category->description) }}</textarea>

                            @error('description')
                                <p class="text-sm text-red-600 mt-2">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Maksimal ukuran --}}
                        <div class="mb-6">
                            <label
                                for="max_file_size_mb"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Maksimal Ukuran File (MB)
                            </label>

                            <input
                                type="number"
                                id="max_file_size_mb"
                                name="max_file_size_mb"
                                value="{{ old('max_file_size_mb', $category->max_file_size_mb) }}"
                                min="1"
                                step="1"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required
                            >

                            <p class="text-sm text-gray-500 mt-1">
                                Dokumen pada kategori ini nantinya wajib PDF
                                dan mengikuti batas ukuran yang ditentukan.
                            </p>

                            @error('max_file_size_mb')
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
                                Simpan Perubahan
                            </button>

                            <a
                                href="{{ route('categories.index') }}"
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

</x-app-layout>