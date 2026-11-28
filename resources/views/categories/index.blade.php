<x-app-layout>

    {{-- ============================================================
         HEADER
    ============================================================ --}}
    <x-slot name="header">

        <div class="flex items-center justify-between">

            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Kategori Arsip
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Kelola kategori dokumen arsip kampus.
                </p>
            </div>

            {{-- SATU-SATUNYA tombol Tambah Kategori --}}
            <a
                href="{{ route('categories.create') }}"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition"
            >
                + Tambah Kategori
            </a>

        </div>

    </x-slot>


    {{-- ============================================================
         CONTENT
    ============================================================ --}}
    <div class="py-12">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">


            {{-- ====================================================
                 NOTIFIKASI
            ===================================================== --}}
            @if (session('success'))

                @php
                    $message = session('success');

                    $isDeleted = str_contains(
                        strtolower($message),
                        'dihapus'
                    );

                    $isUpdated = str_contains(
                        strtolower($message),
                        'diperbarui'
                    );

                    $isCreated = str_contains(
                        strtolower($message),
                        'ditambahkan'
                    );
                @endphp


                @if ($isDeleted)

                    <div class="mb-6 bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg">
                        {{ $message }}
                    </div>

                @else

                    <div class="mb-6 bg-green-50 border border-green-300 text-green-700 px-4 py-3 rounded-lg">
                        {{ $message }}
                    </div>

                @endif

            @endif

            @if (session('error'))
                <div class="mb-6 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    {{ session('error') }}
                </div>
            @endif


            {{-- ====================================================
                 ERROR
            ===================================================== --}}
            @if ($errors->any())

                <div class="mb-6 bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg">

                    <ul class="list-disc list-inside">

                        @foreach ($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- ====================================================
                 KELOLA SUBKATEGORI BIDANG
            ===================================================== --}}
            <section class="mb-8 rounded-2xl border border-sky-100 bg-sky-50/60 p-5 sm:p-6">
                <div class="mb-4">
                    <h3 class="text-lg font-bold text-slate-800">Subkategori Bidang</h3>
                    <p class="mt-1 text-sm text-slate-600">
                        Tambahkan subkategori untuk formulir unggah. Subkategori yang sudah dipakai dokumen tidak bisa dihapus.
                    </p>
                </div>

                <form action="{{ route('categories.subcategories.store') }}" method="POST"
                      class="grid grid-cols-1 items-end gap-3 sm:grid-cols-[minmax(0,1fr)_auto]">
                    @csrf
                    <div>
                        <label for="subcategory_name" class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Nama subkategori
                        </label>
                        <input id="subcategory_name" name="name" type="text" maxlength="100"
                               value="{{ old('name') }}" required
                               placeholder="Contoh: Kemitraan dan Kerja Sama"
                               class="w-full rounded-xl border-sky-200 bg-white text-sm focus:border-sky-400 focus:ring-sky-200">
                        @error('name')
                            <p class="mt-1 text-xs text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit"
                            class="inline-flex h-10 items-center justify-center rounded-xl bg-sky-600 px-5 text-sm font-semibold text-white transition hover:bg-sky-700">
                        + Tambah Subkategori
                    </button>
                </form>

                <div class="mt-5 border-t border-sky-100 pt-4">
                    <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        Subkategori tersedia ({{ $subcategories->count() }})
                    </p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($subcategories as $subcategory)
                            <div class="inline-flex items-center gap-2 rounded-full border border-sky-200 bg-white py-1 pl-3 pr-1.5 text-xs font-medium text-slate-700">
                                <span>{{ $subcategory->name }}</span>
                                <form action="{{ route('categories.subcategories.destroy', $subcategory) }}" method="POST"
                                      onsubmit="return confirm('Hapus subkategori ini? Jika sudah dipakai dokumen, penghapusan akan ditolak.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Hapus subkategori {{ $subcategory->name }}"
                                            class="inline-flex h-6 w-6 items-center justify-center rounded-full text-slate-500 transition hover:bg-rose-100 hover:text-rose-700">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>


            {{-- DAFTAR KATEGORI --}}
            <section class="rounded-2xl border border-sky-100 bg-sky-50/60 p-5 sm:p-6">
                <div class="mb-5 flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">Kategori Arsip</h3>
                        <p class="mt-1 text-sm text-slate-600">Kelola kategori, deskripsi, dan batas ukuran berkas.</p>
                    </div>
                    <span class="w-fit rounded-full border border-sky-200 bg-white px-3 py-1 text-xs font-semibold text-slate-600">
                        {{ $categories->count() }} kategori
                    </span>
                </div>

                @if ($categories->isEmpty())
                    <div class="rounded-2xl border border-dashed border-sky-200 bg-white/70 px-5 py-12 text-center">
                        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-100 text-2xl" aria-hidden="true">📁</div>
                        <h4 class="font-semibold text-slate-800">Belum ada kategori</h4>
                        <p class="mt-1 text-sm text-slate-600">Tambahkan kategori arsip untuk mulai mengelola dokumen.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($categories as $category)
                            <article class="flex h-full flex-col rounded-2xl border border-sky-100 bg-white p-4 shadow-sm transition hover:border-sky-200 hover:shadow-md">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex min-w-0 items-start gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-100 text-sky-700" aria-hidden="true">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75A2.25 2.25 0 0 1 6 4.5h4l2 2h6A2.25 2.25 0 0 1 20.25 8.75v8.5A2.25 2.25 0 0 1 18 19.5H6a2.25 2.25 0 0 1-2.25-2.25v-10.5Z"/>
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <h4 class="break-words font-bold text-slate-800">{{ $category->name }}</h4>
                                            <p class="mt-1 text-xs leading-5 text-slate-600">
                                                {{ $category->description ?: 'Belum ada deskripsi kategori.' }}
                                            </p>
                                        </div>
                                    </div>
                                    <span class="shrink-0 rounded-full bg-sky-50 px-2.5 py-1 text-[11px] font-semibold text-sky-800">
                                        Maks. {{ $category->max_file_size_mb }} MB
                                    </span>
                                </div>

                                <div class="mt-4 flex items-center justify-between border-t border-sky-50 pt-3">
                                    <span class="text-[11px] text-slate-500">Dibuat {{ $category->created_at?->format('d-m-Y') ?: '-' }}</span>
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('categories.edit', $category) }}"
                                           class="inline-flex h-8 items-center justify-center rounded-lg border border-sky-200 px-3 text-xs font-semibold text-sky-800 transition hover:bg-sky-50">
                                            Edit
                                        </a>
                                        <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                              onsubmit="return confirm('Apakah kamu yakin ingin menghapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex h-8 items-center justify-center rounded-lg border border-rose-200 px-3 text-xs font-semibold text-rose-700 transition hover:bg-rose-50">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

        </div>

    </div>

</x-app-layout>
