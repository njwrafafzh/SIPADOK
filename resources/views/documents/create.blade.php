<x-app-layout>
    @php
        $isAdmin = Auth::user()->role === 'admin';
        $isFacultyAdmin = Auth::user()->role === 'admin_fakultas';
        $autoApprove = $isAdmin || $isFacultyAdmin;

        $accessLevels = [
            'biasa' => [
                'label' => 'Biasa',
                'description' => $autoApprove
                    ? 'Dokumen langsung disetujui. Jangkauan dapat dibatasi ke sesama fakultas atau dibuka untuk semua pengguna SIPADOK.'
                    : 'Setelah disetujui, jangkauan dokumen dapat dibatasi ke sesama fakultas atau dibuka untuk semua pengguna SIPADOK.',
                'borderColor' => '#bbf7d0',
                'backgroundColor' => '#f0fdf4',
                'textColor' => '#166534',
            ],
            'terbatas' => [
                'label' => 'Terbatas',
                'description' => 'Akses diberikan kepada pengguna yang diizinkan Admin.',
                'borderColor' => '#fde68a',
                'backgroundColor' => '#fefce8',
                'textColor' => '#854d0e',
            ],
            'rahasia' => [
                'label' => 'Rahasia',
                'description' => 'Hanya Admin dan pengguna yang diberi izin.',
                'borderColor' => '#fed7aa',
                'backgroundColor' => '#fff7ed',
                'textColor' => '#9a3412',
            ],
            'sangat_rahasia' => [
                'label' => 'Sangat Rahasia',
                'description' => 'Hanya Admin dan pengguna yang secara eksplisit diberi izin.',
                'borderColor' => '#fecaca',
                'backgroundColor' => '#fef2f2',
                'textColor' => '#991b1b',
            ],
        ];

        if ($isFacultyAdmin) {
            $accessLevels = ['biasa' => $accessLevels['biasa']];
        }
    @endphp

    <div class="mx-auto max-w-5xl space-y-6">

        {{-- HEADER --}}
        <section class="rounded-xl bg-gradient-to-r from-sky-200 via-sky-100 to-pink-100 p-6 text-slate-800 shadow-sm sm:p-7">
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-700">
                Portal Arsip Digital
            </p>

            <h1 class="mt-2 text-2xl font-bold">
                Pengajuan &amp; Unggah Dokumen
            </h1>

            <p class="mt-2 text-sm leading-6 text-slate-600">
                Lengkapi informasi surat dan unggah dokumen PDF.
                @if ($isFacultyAdmin)
                    Dokumen akan masuk kategori Biasa untuk {{ Auth::user()->faculty }}.
                @endif
            </p>
        </section>

        {{-- PESAN ERROR --}}
        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                <p class="font-bold">Dokumen belum bisa diunggah.</p>

                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM UPLOAD --}}
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 p-5 sm:p-7">
                <h2 class="text-sm font-bold text-slate-800">
                    Form Pengajuan Dokumen
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Kolom bertanda * wajib diisi.
                </p>
            </div>

            <form action="{{ route('documents.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-6 p-5 sm:p-7">

                @csrf

                {{-- 1. KATEGORI ARSIP --}}
                <div>
                    <label for="access_level"
                           class="mb-2 block text-sm font-bold text-slate-700">
                        1. Kategori Arsip
                        <span class="text-rose-500">*</span>
                    </label>

                    <select name="access_level"
                            id="access_level"
                            required
                            class="w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-200">

                        <option value="" disabled @selected(!old('access_level'))>
                            Pilih kategori arsip
                        </option>

                        @foreach ($accessLevels as $value => $level)
                            <option value="{{ $value }}"
                                    data-category-id="{{ $categories->firstWhere('name', $level['label'])?->id }}"
                                    @selected(old('access_level') === $value)>
                                {{ $level['label'] }}
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" name="category_id" id="category_id" value="{{ old('category_id') }}">

                    @error('access_level')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror

                    {{-- PENJELASAN KATEGORI --}}
                    <div class="mt-3 space-y-3">
                        @foreach ($accessLevels as $level)
                            <div class="rounded-lg border p-4" style="border-color:{{ $level['borderColor'] }};background-color:{{ $level['backgroundColor'] }}">

                                <p class="text-sm font-bold" style="color:{{ $level['textColor'] }}">
                                    {{ $level['label'] }}
                                </p>

                                <p class="mt-1 text-xs leading-5 text-slate-600">
                                    {{ $level['description'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if ($isAdmin)
                    <div>
                        <label for="faculty" class="mb-2 block text-sm font-bold text-slate-700">Fakultas Dokumen</label>
                        <select name="faculty" id="faculty" class="w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-200">
                            <option value="" @selected(!old('faculty'))>Semua orang</option>
                            @foreach ($faculties as $faculty)
                                <option value="{{ $faculty }}" @selected(old('faculty') === $faculty)>{{ $faculty }}</option>
                            @endforeach
                        </select>
                        @error('faculty')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                @elseif ($isFacultyAdmin)
                    <div class="rounded-lg border border-sky-100 bg-sky-50 px-4 py-3 text-sm text-sky-900">
                        <span class="font-semibold">Fakultas dokumen:</span> {{ Auth::user()->faculty }}
                    </div>
                @endif

                <div id="audience_scope_group" class="hidden">
                    <label for="audience_scope" class="mb-2 block text-sm font-bold text-slate-700">Jangkauan dokumen Biasa <span class="text-rose-500">*</span></label>
                    <select name="audience_scope" id="audience_scope" class="w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-200">
                        <option value="all" @selected(old('audience_scope', 'all') === 'all')>Semua pengguna SIPADOK</option>
                        <option value="faculty" @selected(old('audience_scope') === 'faculty')>Sesama fakultas</option>
                    </select>
                    <p class="mt-1 text-xs text-slate-500">Pilihan ini muncul untuk kategori Biasa. “Semua pengguna” berarti akun yang dapat login ke SIPADOK.</p>
                    @error('audience_scope')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                {{-- 2. SUBKATEGORI BIDANG --}}
                <div>
                    <label for="subcategory" class="mb-2 block text-sm font-bold text-slate-700">
                        2. Subkategori Bidang
                        <span class="text-rose-500">*</span>
                    </label>

                    <select name="subcategory" id="subcategory" required
                            class="w-full rounded-lg border-sky-100 bg-sky-50/50 text-sm focus:border-sky-300 focus:ring-sky-200">
                        <option value="" disabled @selected(!old('subcategory'))>Pilih subkategori bidang</option>
                        @foreach ($subcategories as $subcategory)
                            <option value="{{ $subcategory }}" @selected(old('subcategory') === $subcategory)>
                                {{ $subcategory }}
                            </option>
                        @endforeach
                    </select>

                    @error('subcategory')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 3. LETAK DOKUMEN FISIK --}}
                <div>
                    <label for="physical_location" class="mb-2 block text-sm font-bold text-slate-700">
                        3. Letak Dokumen Fisik
                    </label>
                    <input type="text" name="physical_location" id="physical_location"
                           value="{{ old('physical_location') }}" maxlength="255"
                           placeholder="Contoh: Ruang Arsip A, Rak 03, Baris 2"
                           class="w-full rounded-lg border-sky-100 bg-sky-50/50 text-sm focus:border-sky-300 focus:ring-sky-200">
                    @error('physical_location')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 4. NOMOR SURAT --}}
                <div>
                    <label for="letter_number"
                           class="mb-2 block text-sm font-bold text-slate-700">
                        4. Nomor Surat
                    </label>

                    <input type="text"
                           name="letter_number"
                           id="letter_number"
                           value="{{ old('letter_number') }}"
                           maxlength="100"
                           placeholder="Contoh: 123/UN.1/AK/2026"
                           class="w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-200">

                    @error('letter_number')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 5. TANGGAL SURAT --}}
                <div>
                    <label for="letter_date"
                           class="mb-2 block text-sm font-bold text-slate-700">
                        5. Tanggal Surat
                    </label>

                    <input type="date"
                           name="letter_date"
                           id="letter_date"
                           value="{{ old('letter_date') }}"
                           class="w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-200">

                    @error('letter_date')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 6. TUJUAN SURAT --}}
                <div>
                    <label for="letter_recipient"
                           class="mb-2 block text-sm font-bold text-slate-700">
                        6. Tujuan Surat
                    </label>

                    <input type="text"
                           name="letter_recipient"
                           id="letter_recipient"
                           value="{{ old('letter_recipient') }}"
                           maxlength="255"
                           placeholder="Contoh: Dekan Fakultas ..."
                           class="w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-200">

                    @error('letter_recipient')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 7. JUDUL DOKUMEN --}}
                <div>
                    <label for="title"
                           class="mb-2 block text-sm font-bold text-slate-700">
                        7. Judul Dokumen / Perihal
                        <span class="text-rose-500">*</span>
                    </label>

                    <input type="text"
                           name="title"
                           id="title"
                           value="{{ old('title') }}"
                           required
                           maxlength="255"
                           placeholder="Masukkan judul dokumen atau perihal surat"
                           class="w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-200">

                    @error('title')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 8. RINGKASAN --}}
                <div>
                    <label for="description"
                           class="mb-2 block text-sm font-bold text-slate-700">
                        8. Ringkasan / Deskripsi Singkat
                    </label>

                    <textarea name="description"
                              id="description"
                              rows="4"
                              maxlength="2000"
                              placeholder="Tuliskan ringkasan isi dokumen atau informasi penting..."
                              class="w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-200">{{ old('description') }}</textarea>

                    @error('description')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 9. UPLOAD PDF --}}
                <div>
                    <label for="file"
                           class="mb-2 block text-sm font-bold text-slate-700">
                        9. Upload Dokumen PDF
                        <span class="text-rose-500">*</span>
                    </label>

                    {{-- KOTAK UPLOAD DAN INFORMASI FILE DALAM SATU KOTAK --}}
                    <label for="file"
                           class="flex min-h-[220px] cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 p-5 text-center transition hover:border-blue-400 hover:bg-blue-50/50 sm:p-8">

                        <input type="file"
                               name="file"
                               id="file"
                               accept=".pdf,application/pdf"
                               required
                               class="sr-only">

                        {{-- TAMPILAN SEBELUM MEMILIH FILE --}}
                        <div id="file-default-content"
                             class="flex flex-col items-center">

                            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-100 text-blue-800">
                                <svg class="h-8 w-8"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 16V4m0 0L8 8m4-4 4 4"/>
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M5 15v4a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-4"/>
                                </svg>
                            </div>

                            <p class="mt-4 text-sm font-bold text-slate-700">
                                Klik untuk memilih file PDF
                            </p>

                            <p class="mt-1 text-xs text-slate-500">
                                Hanya file PDF yang diperbolehkan.
                            </p>

                            <p class="mt-2 text-[11px] text-slate-400">
                                Batas ukuran mengikuti aturan arsip.
                            </p>
                        </div>

                        {{-- TAMPILAN SETELAH MEMILIH FILE --}}
                        <div id="file-selected-content"
                             class="hidden w-full max-w-xl items-center gap-4 rounded-xl border border-blue-200 bg-white p-4 text-left shadow-sm">

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                                <svg class="h-6 w-6"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M7 3.5h7l5 5v12H5v-15a2 2 0 0 1 2-2Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M14 3.5v5h5"/>
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="m8 15 2.5 2.5L16 12"/>
                                </svg>
                            </div>

                            <div class="min-w-0 flex-1">
                                <p id="file-name"
                                   class="break-all text-sm font-semibold leading-5 text-slate-800">
                                </p>

                                <p id="file-size"
                                   class="mt-1 text-xs text-slate-500">
                                </p>

                                <p class="mt-2 text-[11px] font-semibold text-blue-700">
                                    Klik untuk mengganti file PDF
                                </p>
                            </div>

                            <svg class="h-5 w-5 shrink-0 text-emerald-600"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="m5 12 4 4L19 6"/>
                            </svg>
                        </div>
                    </label>

                    @error('file')
                        <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- PENGATURAN KHUSUS ADMIN --}}
                @if ($isAdmin)
                    <div class="space-y-5 rounded-xl border border-indigo-100 bg-indigo-50/50 p-5">

                        <h3 class="text-sm font-bold text-indigo-900">
                            Pengaturan Admin
                        </h3>

                        {{-- TANGGAL KEDALUWARSA --}}
                        <div>
                            <label for="expires_at"
                                   class="mb-2 block text-sm font-bold text-slate-700">
                                Tanggal Kedaluwarsa
                                <span class="font-normal text-slate-500">(Opsional)</span>
                            </label>

                            <input type="date"
                                   name="expires_at"
                                   id="expires_at"
                                   value="{{ old('expires_at') }}"
                                   min="{{ now()->format('Y-m-d') }}"
                                   class="w-full rounded-lg border-slate-200 bg-white text-sm focus:border-blue-500 focus:ring-blue-200">

                            @error('expires_at')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror

                            <p class="mt-2 text-xs leading-5 text-slate-600">
                                Kosongkan jika dokumen tidak memiliki tanggal kedaluwarsa.
                            </p>
                        </div>

                    </div>
                @endif

                {{-- STATUS --}}
                <div class="flex items-start gap-3 rounded-lg border p-4 {{ $autoApprove ? 'border-emerald-200 bg-emerald-50' : 'border-amber-200 bg-amber-50' }}">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 {{ $autoApprove ? 'text-emerald-700' : 'text-amber-700' }}"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">
                        @if ($autoApprove)
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8 12 2.5 2.5L16 9"/>
                        @else
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                        @endif
                    </svg>

                    <div>
                        <p class="text-xs font-bold {{ $autoApprove ? 'text-emerald-900' : 'text-amber-900' }}">
                            Status awal: {{ $autoApprove ? 'Disetujui' : 'Pending Review' }}
                        </p>

                        <p class="mt-1 text-xs leading-5 {{ $autoApprove ? 'text-emerald-800' : 'text-amber-800' }}">
                            {{ $autoApprove ? 'Unggahan Admin langsung disetujui dan tidak perlu review.' : 'Dokumen perlu disetujui Admin sebelum tersedia sesuai klasifikasi aksesnya.' }}
                        </p>
                    </div>
                </div>

                {{-- TOMBOL --}}
                <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-5 sm:flex-row">

                    <a href="{{ route('documents.index') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-slate-200 px-5 py-3 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        Batal
                    </a>

                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-sky-600 px-5 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-sky-700">
                        Kirim Dokumen
                    </button>

                </div>
            </form>
        </section>
    </div>

    {{-- JAVASCRIPT INFORMASI FILE --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const accessLevelSelect = document.getElementById('access_level');
            const categoryIdInput = document.getElementById('category_id');
            const audienceScopeGroup = document.getElementById('audience_scope_group');
            const audienceScopeSelect = document.getElementById('audience_scope');
            const facultySelect = document.getElementById('faculty');
            const facultyOnlyOption = audienceScopeSelect?.querySelector('option[value="faculty"]');

            const syncAudienceScope = function () {
                const allUsers = facultySelect && !facultySelect.value;
                if (allUsers && audienceScopeSelect) audienceScopeSelect.value = 'all';
                if (facultyOnlyOption) facultyOnlyOption.disabled = Boolean(allUsers);
            };

            facultySelect?.addEventListener('change', syncAudienceScope);
            syncAudienceScope();

            if (accessLevelSelect && categoryIdInput) {
                const syncCategoryId = function () {
                    categoryIdInput.value =
                        accessLevelSelect.selectedOptions[0]?.dataset.categoryId || '';
                    const isOrdinary = accessLevelSelect.value === 'biasa';
                    audienceScopeGroup?.classList.toggle('hidden', !isOrdinary);
                    if (audienceScopeSelect) audienceScopeSelect.required = isOrdinary;
                    syncAudienceScope();
                };

                accessLevelSelect.addEventListener('change', syncCategoryId);
                syncCategoryId();
            }

            const fileInput = document.getElementById('file');
            const defaultContent = document.getElementById('file-default-content');
            const selectedContent = document.getElementById('file-selected-content');
            const fileName = document.getElementById('file-name');
            const fileSize = document.getElementById('file-size');

            if (
                !fileInput ||
                !defaultContent ||
                !selectedContent ||
                !fileName ||
                !fileSize
            ) {
                return;
            }

            fileInput.addEventListener('change', function () {
                const file = this.files[0];

                if (!file) {
                    defaultContent.classList.remove('hidden');
                    selectedContent.classList.add('hidden');
                    selectedContent.classList.remove('flex');

                    fileName.textContent = '';
                    fileSize.textContent = '';

                    return;
                }

                const isPdf =
                    file.name.toLowerCase().endsWith('.pdf') &&
                    (
                        !file.type ||
                        file.type === 'application/pdf'
                    );

                if (!isPdf) {
                    alert('File harus berformat PDF.');

                    fileInput.value = '';
                    defaultContent.classList.remove('hidden');
                    selectedContent.classList.add('hidden');
                    selectedContent.classList.remove('flex');

                    fileName.textContent = '';
                    fileSize.textContent = '';

                    return;
                }

                fileName.textContent = file.name;

                const sizeMB = file.size / (1024 * 1024);

                fileSize.textContent =
                    'Ukuran file: ' + sizeMB.toFixed(2) + ' MB';

                defaultContent.classList.add('hidden');
                selectedContent.classList.remove('hidden');
                selectedContent.classList.add('flex');
            });
        });
    </script>
</x-app-layout>
