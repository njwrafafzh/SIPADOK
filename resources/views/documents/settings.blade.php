
<x-app-layout>
    @php
        $selectedRetention = old(
            'retention_years',
            $document->retention_years === null
                ? 'forever'
                : (string) $document->retention_years
        );
    @endphp

    <div class="mx-auto max-w-4xl space-y-6">

        <section class="rounded-xl bg-gradient-to-r from-sky-200 via-sky-100 to-pink-100 p-6 text-slate-800 shadow-sm">
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-700">
                Administrasi Arsip
            </p>

            <h1 class="mt-2 text-2xl font-bold">
                Pengaturan Akses & Masa Tampil
            </h1>

            <p class="mt-2 text-sm text-slate-600">
                Atur siapa yang dapat melihat dokumen dan kapan masa tampilnya berakhir.
            </p>
        </section>

        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                <p class="font-bold">Periksa pengaturan berikut:</p>
                <ul class="mt-2 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 p-5">
                <h2 class="text-base font-bold text-slate-800">
                    {{ $document->title }}
                </h2>

                <p class="mt-1 break-all text-xs text-slate-500">
                    {{ $document->file_name }}
                </p>

                <div class="mt-3 flex flex-wrap gap-2">
                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                        {{ $document->category->name ?? 'Tanpa kategori' }}
                    </span>

                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                        Status: {{ ucfirst($document->status) }}
                    </span>
                </div>
            </div>

            <form
                action="{{ route('documents.settings.update', $document) }}"
                method="POST"
                class="space-y-6 p-5 sm:p-7"
            >
                @csrf
                @method('PATCH')

                {{-- HAK AKSES --}}
                <div>
                    <label for="visibility" class="mb-2 block text-sm font-bold text-slate-800">
                        Hak Akses Dokumen
                    </label>

                    <select
                        name="visibility"
                        id="visibility"
                        required
                        class="w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-200"
                    >
                        <option
                            value="public"
                            @selected(old('visibility', $document->visibility) === 'public')
                        >
                            Admin dan User — User dapat melihat setelah disetujui
                        </option>

                        <option
                            value="admin_only"
                            @selected(old('visibility', $document->visibility) === 'admin_only')
                        >
                            Khusus Admin — disembunyikan dari semua User
                        </option>
                    </select>

                    <p class="mt-2 text-xs leading-5 text-slate-500">
                        Dokumen Khusus Admin tidak akan muncul pada daftar, pencarian,
                        preview, atau download milik User.
                    </p>
                </div>

                {{-- MASA TAMPIL --}}
                <div>
                    <label for="retention_years" class="mb-2 block text-sm font-bold text-slate-800">
                        Masa Tampil Dokumen
                    </label>

                    <select
                        name="retention_years"
                        id="retention_years"
                        required
                        class="w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-200"
                    >
                        <option value="forever" @selected($selectedRetention === 'forever')>
                            Selamanya — tidak dihapus otomatis
                        </option>

                        <option value="2" @selected($selectedRetention === '2')>
                            2 tahun
                        </option>

                        <option value="3" @selected($selectedRetention === '3')>
                            3 tahun
                        </option>
                    </select>

                    <p class="mt-2 text-xs leading-5 text-slate-500">
                        Menyimpan pengaturan akan memulai ulang hitungan masa tampil
                        dari waktu pengaturan disimpan. Ketika dokumen disetujui,
                        hitungan akan dimulai dari waktu persetujuan.
                    </p>
                </div>

                {{-- INFORMASI SAAT INI --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <h3 class="text-xs font-bold text-slate-800">
                        Pengaturan Saat Ini
                    </h3>

                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <p class="text-xs text-slate-500">Mulai dihitung</p>
                            <p class="mt-1 text-sm font-semibold text-slate-800">
                                {{ $document->retention_started_at
                                    ? $document->retention_started_at->format('d/m/Y H:i')
                                    : 'Belum dimulai' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-500">Tanggal berakhir</p>
                            <p class="mt-1 text-sm font-semibold text-slate-800">
                                {{ $document->expires_at
                                    ? $document->expires_at->format('d/m/Y H:i')
                                    : 'Tidak berakhir' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- PERINGATAN --}}
                <div class="rounded-lg border border-amber-200 bg-amber-50 p-4">
                    <p class="text-xs font-bold text-amber-900">
                        Perhatian
                    </p>

                    <p class="mt-1 text-xs leading-5 text-amber-800">
                        Dokumen yang telah disetujui dan melewati tanggal berakhir
                        akan dihapus otomatis oleh sistem. File PDF dan record
                        dokumennya dihapus, sedangkan log penghapusannya tetap disimpan.
                    </p>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                    <a
                        href="{{ route('documents.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-slate-200 px-5 py-3 text-xs font-bold text-slate-600 hover:bg-slate-50"
                    >
                        Kembali
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-sky-600 px-5 py-3 text-xs font-bold text-white transition hover:bg-sky-700"
                    >
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </section>
    </div>
</x-app-layout>
