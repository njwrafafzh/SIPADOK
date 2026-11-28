
@if (Auth::user()->role === 'admin')
    <section class="mt-6 overflow-hidden rounded-xl border border-amber-200 bg-white shadow-sm">

        <div class="border-b border-amber-100 bg-amber-50/70 px-5 py-4">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-800">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 0 1 8 0v3"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-sm font-bold text-slate-800">
                        Dokumen Khusus Admin
                    </h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Dokumen rahasia yang tidak ditampilkan kepada User.
                    </p>
                </div>
            </div>
        </div>

        @if ($dashboardAdminOnlyDocuments->count())
            <div class="overflow-x-auto">
                <table class="min-w-[850px] w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-[10px] font-bold uppercase text-slate-500">
                                Dokumen
                            </th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase text-slate-500">
                                Pengunggah
                            </th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase text-slate-500">
                                Status
                            </th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase text-slate-500">
                                Masa Tampil
                            </th>
                            <th class="px-5 py-3 text-right text-[10px] font-bold uppercase text-slate-500">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach ($dashboardAdminOnlyDocuments as $document)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4">
                                    <p class="text-xs font-semibold text-slate-800">
                                        {{ $document->title }}
                                    </p>
                                    <p class="mt-1 text-[10px] text-slate-500">
                                        {{ $document->category->name ?? '-' }}
                                    </p>
                                    <span class="mt-2 inline-flex rounded-full bg-amber-100 px-2 py-0.5 text-[9px] font-bold text-amber-800">
                                        KHUSUS ADMIN
                                    </span>
                                </td>

                                <td class="px-4 py-4 text-xs text-slate-600">
                                    {{ $document->user->name ?? '-' }}
                                </td>

                                <td class="px-4 py-4">
                                    <span class="rounded-full px-2.5 py-1 text-[10px] font-semibold
                                        {{ $document->status === 'approved'
                                            ? 'bg-emerald-50 text-emerald-700'
                                            : ($document->status === 'rejected'
                                                ? 'bg-rose-50 text-rose-700'
                                                : 'bg-amber-50 text-amber-800') }}">
                                        {{ ucfirst($document->status) }}
                                    </span>
                                </td>

                                <td class="px-4 py-4 text-xs text-slate-600">
                                    @if ($document->retention_years === null)
                                        <p class="font-semibold">Selamanya</p>
                                        <p class="mt-1 text-[10px] text-slate-400">
                                            Tidak dihapus otomatis
                                        </p>
                                    @else
                                        <p class="font-semibold">
                                            {{ $document->retention_years }} tahun
                                        </p>
                                        <p class="mt-1 text-[10px] text-slate-500">
                                            Berakhir:
                                            {{ $document->expires_at
                                                ? $document->expires_at->format('d/m/Y')
                                                : 'Belum ditentukan' }}
                                        </p>
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('documents.settings.edit', $document) }}"
                                       class="inline-flex rounded-lg bg-sky-600 px-3 py-2 text-[10px] font-bold text-white hover:bg-sky-700">
                                        Atur Dokumen
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="px-5 py-10 text-center">
                <p class="text-sm font-semibold text-slate-700">
                    Belum ada dokumen khusus Admin
                </p>
                <p class="mt-1 text-xs text-slate-500">
                    Dokumen dengan hak akses terbatas akan muncul di sini.
                </p>
            </div>
        @endif

        <div class="border-t border-slate-100 px-5 py-3">
            <p class="text-[10px] text-slate-500">
                Bagian ini hanya ditampilkan kepada Admin.
            </p>
        </div>
    </section>
@endif
