<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6">
        <div><h1 class="text-2xl font-bold text-slate-800">Permintaan Hak Akses</h1><p class="mt-1 text-sm text-slate-500">Tinjau alasan permintaan dokumen Terbatas dan Rahasia. Sangat Rahasia hanya dapat dibuka oleh Admin dan pemilik.</p></div>
        @if (session('success'))<div class="rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>@endif
        <section class="overflow-x-auto rounded-2xl border border-sky-100 bg-white shadow-sm">
            <table class="min-w-[900px] w-full text-left text-sm"><thead class="bg-sky-50 text-xs uppercase text-slate-500"><tr><th class="p-4">Dokumen</th><th class="p-4">Pemohon</th><th class="p-4">Alasan</th><th class="p-4">Status</th><th class="p-4">Tindakan</th></tr></thead><tbody class="divide-y divide-slate-100">
            @forelse ($requests as $item)
                <tr><td class="p-4"><a class="font-semibold text-sky-800 hover:underline" href="{{ route('documents.show', $item->document) }}">{{ $item->document->title }}</a><div class="mt-1 text-xs text-slate-500">{{ $item->document->category->name ?? '' }} · {{ $item->document->access_level }}</div></td><td class="p-4"><div class="font-medium">{{ $item->user->name }}</div><div class="text-xs text-slate-500">{{ $item->user->member_type ? ucfirst($item->user->member_type) : 'Jenis pengguna belum ditentukan' }}</div><div class="text-xs text-slate-500">{{ $item->user->campus_id ?: $item->user->email }}</div></td><td class="max-w-sm p-4 text-slate-600">{{ $item->reason }}</td><td class="p-4"><span class="rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-sky-800">{{ ['pending'=>'Menunggu','approved'=>'Disetujui','rejected'=>'Ditolak','revoked'=>'Dicabut'][$item->status] ?? $item->status }}</span>@if ($item->decision_note)<div class="mt-2 max-w-xs text-xs text-slate-500">{{ $item->decision_note }}</div>@endif</td><td class="p-4"><div class="flex flex-wrap gap-2">
                    @if ($item->status === 'pending')
                        <form method="POST" action="{{ route('access-requests.decide', $item) }}">@csrf @method('PATCH')<input type="hidden" name="decision" value="approved"><button class="rounded-lg bg-sky-700 px-3 py-2 text-xs font-semibold text-white hover:bg-sky-800">Setujui</button></form>
                        <form method="POST" action="{{ route('access-requests.decide', $item) }}" class="flex gap-1">@csrf @method('PATCH')<input type="hidden" name="decision" value="rejected"><input name="decision_note" required minlength="5" placeholder="Alasan penolakan" class="w-36 rounded-lg border-slate-200 px-2 text-xs"><button class="rounded-lg bg-rose-600 px-3 py-2 text-xs font-semibold text-white hover:bg-rose-700">Tolak</button></form>
                    @elseif ($item->status === 'approved')
                        <form method="POST" action="{{ route('access-requests.revoke', $item) }}" onsubmit="return confirm('Cabut izin pengguna ini?')">@csrf @method('DELETE')<button class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50">Cabut Akses</button></form>
                    @else <span class="text-xs text-slate-400">Tidak ada tindakan</span> @endif
                </div></td></tr>
            @empty <tr><td colspan="5" class="p-8 text-center text-slate-500">Belum ada permintaan hak akses.</td></tr> @endforelse
            </tbody></table>
        </section>
    </div>
</x-app-layout>
