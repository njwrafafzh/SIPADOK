<x-app-layout>
    <div class="space-y-6">
        <section class="rounded-2xl border border-sky-200 bg-gradient-to-r from-sky-100 via-white to-pink-50 p-6 shadow-sm sm:p-8">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-sky-800">Arsip Super Admin</p>
            <h1 class="mt-2 text-2xl font-bold text-slate-900">Dokumen per Fakultas</h1>
            <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-600">
                Dokumen Biasa dengan akses terbatas ke fakultas tertentu. Pilih fakultas untuk menyaring arsip.
            </p>
        </section>

        <section class="rounded-2xl border border-sky-100 bg-white p-5 shadow-sm sm:p-6">
            <form method="GET" action="{{ route('documents.faculties') }}" class="grid gap-4 md:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)_auto] md:items-end">
                <div>
                    <label for="faculty" class="mb-2 block text-sm font-semibold text-slate-700">Fakultas</label>
                    <select id="faculty" name="faculty" onchange="this.form.requestSubmit()" class="w-full rounded-xl border-sky-200 bg-sky-50/40 text-sm focus:border-sky-500 focus:ring-sky-200">
                        <option value="">Semua Fakultas</option>
                        @foreach ($faculties as $faculty)
                            <option value="{{ $faculty }}" @selected(request('faculty') === $faculty)>{{ $faculty }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">Status dokumen</label>
                    <select id="status" name="status" onchange="this.form.requestSubmit()" class="w-full rounded-xl border-sky-200 bg-sky-50/40 text-sm focus:border-sky-500 focus:ring-sky-200 md:max-w-sm">
                        <option value="">Semua Status</option>
                        <option value="pending" @selected(request('status') === 'pending')>Menunggu Review</option>
                        <option value="approved" @selected(request('status') === 'approved')>Disetujui</option>
                        <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
                    </select>
                </div>
                <div class="flex md:justify-end">
                    <a href="{{ route('documents.faculties') }}" class="inline-flex items-center justify-center whitespace-nowrap rounded-xl border border-sky-200 px-4 py-2.5 text-sm font-semibold text-sky-800 transition hover:bg-sky-50">Reset Filter</a>
                </div>
            </form>
        </section>

        <section class="overflow-hidden rounded-2xl border border-sky-200 bg-white shadow-sm">
            <div class="flex flex-col justify-between gap-2 border-b border-sky-100 px-5 py-4 sm:flex-row sm:items-center sm:px-6">
                <div>
                    <h2 class="font-bold text-slate-900">Arsip Dokumen Fakultas</h2>
                    <p class="mt-1 text-sm font-medium text-sky-800">Fakultas: {{ request('faculty') ?: 'Semua Fakultas' }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $documents->total() }} dokumen ditemukan</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-[1050px] w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">No.</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Dokumen</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Fakultas</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Pengunggah</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Status</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Letak Fisik</th>
                            <th class="px-5 py-3 text-center text-xs font-bold uppercase tracking-wide text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($documents as $document)
                            @php
                                $facultyName = $document->faculty ?: $document->user?->faculty;
                                $statusStyles = ['approved' => 'bg-emerald-50 text-emerald-700', 'pending' => 'bg-amber-50 text-amber-800', 'rejected' => 'bg-rose-50 text-rose-700'];
                                $statusLabels = ['approved' => 'Disetujui', 'pending' => 'Menunggu Review', 'rejected' => 'Ditolak'];
                            @endphp
                            <tr class="align-top transition hover:bg-sky-50/50">
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-400">{{ $documents->firstItem() + $loop->index }}</td>
                                <td class="px-5 py-4">
                                    <a href="{{ route('documents.show', $document) }}" class="font-semibold text-slate-800 hover:text-sky-800">{{ $document->title }}</a>
                                    <p class="mt-1 max-w-sm break-all text-xs text-slate-500">{{ $document->file_name }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $document->subcategory ?: 'Tanpa subkategori' }} · {{ $document->created_at->format('d/m/Y') }}</p>
                                </td>
                                <td class="px-5 py-4 text-sm font-medium text-slate-700">{{ $facultyName ?: 'Fakultas belum diisi' }}</td>
                                <td class="px-5 py-4 text-sm text-slate-600">{{ $document->user?->name ?: '—' }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$document->status] ?? 'bg-slate-100 text-slate-700' }}">{{ $statusLabels[$document->status] ?? $document->status }}</span>
                                </td>
                                <td class="px-5 py-4 text-sm text-slate-600">{{ $document->physical_location ?: 'Belum diisi' }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('documents.show', $document) }}" title="Detail" class="rounded-lg border border-sky-200 px-2.5 py-2 text-xs font-semibold text-sky-800 hover:bg-sky-50">Detail</a>
                                        <a href="{{ route('documents.edit', $document) }}" title="Edit" class="rounded-lg border border-amber-200 px-2.5 py-2 text-xs font-semibold text-amber-800 hover:bg-amber-50">Edit</a>
                                        <form method="POST" action="{{ route('documents.destroy', $document) }}" onsubmit="return confirm('Yakin ingin menghapus dokumen ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus" class="rounded-lg border border-rose-200 px-2.5 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center text-sm text-slate-500">Belum ada dokumen Biasa yang dibatasi per fakultas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($documents->hasPages())
                <div class="border-t border-slate-100 px-5 py-4">{{ $documents->links() }}</div>
            @endif
        </section>
    </div>
</x-app-layout>
