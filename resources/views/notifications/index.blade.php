<x-app-layout>
    <div class="mx-auto max-w-4xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3"><div><h1 class="text-2xl font-bold text-slate-800">Notifikasi</h1><p class="mt-1 text-sm text-slate-500">Pembaruan unggahan, verifikasi, permintaan, dan izin akses dokumen.</p></div><form method="POST" action="{{ route('notifications.read-all') }}">@csrf<button class="rounded-xl border border-sky-200 px-4 py-2 text-sm font-semibold text-sky-800 hover:bg-sky-50">Tandai semua dibaca</button></form></div>
        <section class="overflow-hidden rounded-2xl border border-sky-100 bg-white shadow-sm">
            @forelse ($notifications as $notification)
                <a href="{{ route('notifications.open', $notification->id) }}" class="block border-b border-slate-100 p-5 last:border-0 hover:bg-sky-50/50 {{ $notification->read_at ? '' : 'bg-sky-50/70' }}"><div class="flex items-start justify-between gap-4"><div><h2 class="font-semibold text-slate-800">{{ $notification->data['title'] ?? 'Pemberitahuan SIPADOK' }}</h2><p class="mt-1 text-sm text-slate-600">{{ $notification->data['message'] ?? '' }}</p></div><time class="shrink-0 text-xs text-slate-400">{{ $notification->created_at->diffForHumans() }}</time></div></a>
            @empty <p class="p-8 text-center text-sm text-slate-500">Belum ada notifikasi.</p> @endforelse
            <div class="p-4">{{ $notifications->links() }}</div>
        </section>
    </div>
</x-app-layout>
