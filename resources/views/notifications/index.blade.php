<x-app-layout>
    <div class="mx-auto max-w-4xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Notifikasi</h1>
            <p class="mt-1 text-sm text-slate-500">Pembaruan unggahan, verifikasi, permintaan, dan izin akses dokumen.</p>
        </div>
        <section class="overflow-hidden rounded-2xl border border-sky-100 bg-white shadow-sm">
            @forelse ($notifications as $notification)
                <a href="{{ route('notifications.open', $notification->id) }}" class="block border-b border-slate-100 border-l-4 p-5 last:border-0 transition {{ $notification->read_at ? 'border-l-transparent bg-white hover:bg-slate-50' : 'border-l-sky-500 bg-sky-50 hover:bg-sky-100' }}">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="font-semibold {{ $notification->read_at ? 'text-slate-700' : 'text-sky-950' }}">{{ $notification->data['title'] ?? 'Pemberitahuan SIPADOK' }}</h2>
                                @if (! $notification->read_at)
                                    <span class="rounded-full bg-sky-600 px-2.5 py-0.5 text-xs font-semibold text-white">Baru · belum dibaca</span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-500">Sudah dibaca</span>
                                @endif
                            </div>
                            <p class="mt-1 text-sm {{ $notification->read_at ? 'text-slate-500' : 'text-slate-700' }}">{{ $notification->data['message'] ?? '' }}</p>
                        </div>
                        <time class="shrink-0 text-xs text-slate-400">{{ $notification->created_at->diffForHumans() }}</time>
                    </div>
                </a>
            @empty <p class="p-8 text-center text-sm text-slate-500">Belum ada notifikasi.</p> @endforelse
            <div class="p-4">{{ $notifications->links() }}</div>
        </section>
    </div>
</x-app-layout>
