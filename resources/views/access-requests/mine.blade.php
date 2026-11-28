<x-app-layout>
    <div class="mx-auto max-w-5xl space-y-6">
        <div><h1 class="text-2xl font-bold text-slate-800">Permintaan Hak Akses Saya</h1><p class="mt-1 text-sm text-slate-500">Pantau keputusan dan status izin dokumen yang Anda ajukan.</p></div>
        <section class="overflow-hidden rounded-2xl border border-sky-100 bg-white shadow-sm">
            @forelse ($requests as $item)
                <article class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 p-5 last:border-0">
                    <div><h2 class="font-semibold text-slate-800">{{ $item->document->title }}</h2><p class="mt-1 text-xs text-slate-500">{{ $item->document->category->name ?? 'Dokumen' }} · Diajukan {{ $item->created_at->format('d/m/Y H:i') }}</p><p class="mt-2 max-w-2xl text-sm text-slate-600">Alasan: {{ $item->reason }}</p>@if ($item->decision_note)<p class="mt-2 text-sm text-slate-600">Catatan Admin: {{ $item->decision_note }}</p>@endif</div>
                    <span class="rounded-full px-3 py-1.5 text-xs font-semibold {{ ['pending'=>'bg-amber-50 text-amber-700','approved'=>'bg-emerald-50 text-emerald-700','rejected'=>'bg-rose-50 text-rose-700','revoked'=>'bg-slate-100 text-slate-600'][$item->status] ?? 'bg-slate-100 text-slate-600' }}">{{ ['pending'=>'Menunggu','approved'=>'Disetujui','rejected'=>'Ditolak','revoked'=>'Dicabut'][$item->status] ?? $item->status }}</span>
                </article>
            @empty
                <p class="p-8 text-center text-sm text-slate-500">Belum ada permintaan hak akses.</p>
            @endforelse
        </section>
    </div>
</x-app-layout>
