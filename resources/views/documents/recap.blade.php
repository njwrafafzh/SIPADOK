<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5 sm:px-6">
        <div class="mx-auto max-w-6xl space-y-4">

            {{-- HEADER --}}
            <div class="flex items-center justify-between rounded-xl bg-gradient-to-r from-sky-200 via-sky-100 to-pink-100 px-5 py-4 shadow-sm">
                <div>
                    <h1 class="text-lg font-bold text-slate-800 sm:text-xl">
                        Rekap Dokumen
                    </h1>
                    <p class="mt-1 text-xs text-slate-600">
                        Ringkasan dokumen berdasarkan kategori arsip
                    </p>
                </div>

                <div class="hidden rounded-lg bg-white/50 px-3 py-2 text-xs font-semibold text-slate-700 sm:block">
                    SIPADOK
                </div>
            </div>

            {{-- FILTER BULAN DAN TAHUN --}}
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <form action="{{ route('documents.recap') }}"
                      method="GET"
                      class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                    <div>
                        <label for="bulan" class="mb-1.5 block text-xs font-semibold text-slate-600">
                            Bulan
                        </label>

                        <select name="bulan" id="bulan"
                                class="w-full rounded-lg border-slate-300 py-2 text-sm focus:border-blue-500 focus:ring-blue-500">
                            @foreach ($daftarBulan as $nomor => $nama)
                                <option value="{{ $nomor }}"
                                    @selected((int) $bulan === (int) $nomor)>
                                    {{ $nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="tahun" class="mb-1.5 block text-xs font-semibold text-slate-600">
                            Tahun
                        </label>

                        <select name="tahun" id="tahun"
                                class="w-full rounded-lg border-slate-300 py-2 text-sm focus:border-blue-500 focus:ring-blue-500">
                            @for ($y = now()->year; $y >= now()->year - 10; $y--)
                                <option value="{{ $y }}"
                                    @selected((int) $tahun === $y)>
                                    {{ $y }}
                                </option>
                            @endfor
                        </select>
                    </div>

                </form>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const form = document.querySelector('form[action="{{ route('documents.recap') }}"]');
                    ['bulan', 'tahun'].forEach(function (id) {
                        document.getElementById(id)?.addEventListener('change', function () {
                            form?.requestSubmit();
                        });
                    });
                });
            </script>

            {{-- RINGKASAN --}}
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
                    <div>
                        <p class="text-xs font-medium text-slate-500">
                            Total Dokumen Masuk
                        </p>

                        <p class="mt-1 text-2xl font-bold text-blue-950">
                            {{ number_format($totalDokumen, 0, ',', '.') }}
                        </p>
                    </div>

                    <span class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">
                        {{ $daftarBulan[(int) $bulan] ?? $daftarBulan[$bulan] ?? $bulan }}
                        {{ $tahun }}
                    </span>
                </div>

                <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
                    <div>
                        <p class="text-xs font-medium text-slate-500">
                            Jumlah Kategori
                        </p>

                        <p class="mt-1 text-2xl font-bold text-blue-950">
                            {{ count($rekap) }}
                        </p>
                    </div>

                    <span class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-600">
                        Kategori arsip
                    </span>
                </div>
            </div>

            {{-- TABEL REKAP --}}
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3">
                    <div>
                        <h2 class="text-sm font-bold text-slate-800">
                            Rincian Dokumen per Kategori
                        </h2>

                        <p class="mt-1 text-xs text-slate-500">
                            Periode
                            {{ $daftarBulan[(int) $bulan] ?? $daftarBulan[$bulan] ?? $bulan }}
                            {{ $tahun }}
                        </p>
                    </div>

                    <span class="rounded-md bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                        {{ count($rekap) }} kategori
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-xs text-slate-500">
                            <tr>
                                <th class="w-16 px-4 py-3 text-left font-semibold">
                                    No.
                                </th>
                                <th class="px-4 py-3 text-left font-semibold">
                                    Kategori Arsip
                                </th>
                                <th class="px-4 py-3 text-right font-semibold">
                                    Jumlah Dokumen
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($rekap as $item)

                                {{-- BARIS KATEGORI YANG BISA DIKLIK --}}
                                <tr class="group transition-colors hover:bg-blue-50">

                                    {{-- NOMOR --}}
                                    <td class="px-4 py-3 text-slate-400">
                                        {{ $loop->iteration }}
                                    </td>

                                    {{-- KATEGORI DAN JUMLAH DALAM SATU TAUTAN --}}
                                    <td colspan="2" class="p-0">
                                        <a
                                            href="{{ route('documents.index', [
                                                'category' => $item['nama'],
                                                'bulan' => $bulan,
                                                'tahun' => $tahun
                                            ]) }}"
                                            class="flex w-full items-center justify-between gap-4 px-4 py-3 text-left transition-colors hover:bg-blue-50 focus:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500"
                                            title="Lihat dokumen kategori {{ $item['nama'] }}"
                                        >

                                            {{-- NAMA KATEGORI --}}
                                            <span class="inline-flex items-center gap-3 font-semibold text-slate-700 transition group-hover:text-blue-800">

                                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700 transition group-hover:bg-blue-100 group-hover:text-blue-800">
                                                    <svg
                                                        class="h-4 w-4"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="1.8"
                                                        aria-hidden="true"
                                                    >
                                                        <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v18H6.5A2.5 2.5 0 0 1 4 18.5z"/>
                                                        <path d="M4 6h16"/>
                                                    </svg>
                                                </span>

                                                <span>
                                                    {{ $item['nama'] }}
                                                </span>
                                            </span>

                                            {{-- JUMLAH DOKUMEN --}}
                                            <span class="inline-flex min-w-10 shrink-0 items-center justify-center rounded-md border border-blue-100 bg-blue-50 px-3 py-1.5 font-bold tabular-nums text-blue-800 transition group-hover:border-blue-300 group-hover:bg-blue-100">
                                                {{ number_format($item['total'], 0, ',', '.') }}
                                            </span>

                                        </a>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-8 text-center">
                                        <p class="text-sm font-semibold text-slate-700">
                                            Belum ada dokumen
                                        </p>

                                        <p class="mt-1 text-xs text-slate-500">
                                            Tidak ada data untuk periode yang dipilih.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        {{-- TOTAL KESELURUHAN --}}
                        <tfoot class="border-t border-slate-200 bg-slate-50">
                            <tr>
                                <td colspan="2" class="px-4 py-3 font-bold text-slate-700">
                                    Total Keseluruhan
                                </td>

                                <td class="px-4 py-3 text-right font-bold tabular-nums text-blue-950">
                                    {{ number_format($totalDokumen, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="border-t border-slate-100 px-4 py-2">
                    <p class="text-xs text-slate-400">
                        Klik baris kategori atau angka untuk membuka daftar dokumen.
                    </p>
                </div>
            </div>

            {{-- KEMBALI --}}
            <div>
                <a href="{{ route('documents.index') }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-800">

                    <svg class="h-4 w-4"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         aria-hidden="true">
                        <path d="m15 18-6-6 6-6"/>
                        <path d="M20 12H9"/>
                    </svg>

                    Kembali ke Dokumen
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
