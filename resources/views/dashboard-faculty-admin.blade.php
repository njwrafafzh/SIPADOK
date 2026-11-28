<x-app-layout>
    <div class="space-y-6">
        <section class="flex flex-col justify-between gap-5 rounded-2xl border border-sky-200 bg-gradient-to-r from-sky-100 via-white to-pink-50 p-6 shadow-sm sm:flex-row sm:items-center sm:p-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-sky-800">Dashboard Admin Fakultas</p>
                <h1 class="mt-2 text-2xl font-bold text-slate-900">{{ $faculty }}</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                    Dokumen Biasa untuk semua pengguna dan dokumen yang dibatasi khusus untuk fakultas ini ditampilkan terpisah.
                </p>
            </div>
            <a href="{{ route('documents.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-sky-700 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-sky-800">＋ Unggah Dokumen</a>
        </section>

        <section class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-sky-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total Dokumen Biasa</p>
                <p class="mt-3 text-3xl font-bold text-slate-800">{{ $totalDocuments }}</p>
                <p class="mt-1 text-xs text-slate-500">Dokumen yang tersedia untuk Anda</p>
            </div>
            <div class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-emerald-700">Disetujui</p>
                <p class="mt-3 text-3xl font-bold text-emerald-800">{{ $approvedDocuments }}</p>
                <p class="mt-1 text-xs text-slate-500">Dokumen siap diakses</p>
            </div>
            <div class="rounded-2xl border border-amber-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-amber-700">Menunggu Review</p>
                <p class="mt-3 text-3xl font-bold text-amber-800">{{ $pendingDocuments }}</p>
                <p class="mt-1 text-xs text-slate-500">Dokumen fakultas yang menunggu persetujuan</p>
            </div>
        </section>

        @foreach ($documentGroups as $group)
            <section class="overflow-hidden rounded-2xl border border-sky-200 bg-white shadow-sm">
                <div class="flex flex-col justify-between gap-3 border-b border-sky-100 px-5 py-4 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="font-bold text-slate-900">{{ $group['title'] }}</h2>
                        <p class="mt-1 text-xs text-slate-500">{{ $group['description'] }}</p>
                    </div>
                    <span class="w-fit rounded-full bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-800">{{ $group['documents']->count() }} dokumen</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-[800px] w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Dokumen</th>
                                <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Pengunggah</th>
                                <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Status</th>
                                <th class="px-5 py-3 text-center text-xs font-bold uppercase tracking-wide text-slate-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($group['documents'] as $document)
                                @php
                                    $documentFaculty = $document->faculty ?: $document->user?->faculty;
                                    $canManageDocument = $documentFaculty === Auth::user()->faculty;
                                    $statusStyles = ['approved' => 'bg-emerald-50 text-emerald-700', 'pending' => 'bg-amber-50 text-amber-800', 'rejected' => 'bg-rose-50 text-rose-700'];
                                    $statusLabels = ['approved' => 'Disetujui', 'pending' => 'Menunggu Review', 'rejected' => 'Ditolak'];
                                @endphp
                                <tr class="hover:bg-sky-50/50">
                                    <td class="px-5 py-4">
                                        <a href="{{ route('documents.show', $document) }}" class="font-semibold text-slate-800 hover:text-sky-800">{{ $document->title }}</a>
                                        <p class="mt-1 text-xs text-slate-500">{{ $document->subcategory ?: 'Tanpa subkategori' }} · {{ $document->created_at->format('d/m/Y') }}</p>
                                        <p class="mt-1 text-xs text-slate-500">Letak fisik: {{ $document->physical_location ?: 'Belum diisi' }}</p>
                                    </td>
                                    <td class="px-5 py-4 text-sm text-slate-600">{{ $document->user?->name ?: '—' }}</td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$document->status] ?? 'bg-slate-100 text-slate-700' }}">{{ $statusLabels[$document->status] ?? $document->status }}</span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('documents.show', $document) }}" class="rounded-lg border border-sky-200 px-3 py-2 text-xs font-semibold text-sky-800 hover:bg-sky-50">Detail</a>
                                            @if ($canManageDocument)
                                                <a href="{{ route('documents.edit', $document) }}" class="rounded-lg border border-amber-200 px-3 py-2 text-xs font-semibold text-amber-800 hover:bg-amber-50">Edit</a>
                                                <form method="POST" action="{{ route('documents.destroy', $document) }}" onsubmit="return confirm('Yakin ingin menghapus dokumen ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50">Hapus</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-12 text-center text-sm text-slate-500">Belum ada dokumen dalam bagian ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endforeach
    </div>
</x-app-layout>
