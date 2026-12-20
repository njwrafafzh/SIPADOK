<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Log Aktivitas
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Riwayat aktivitas pengguna yang tercatat dalam sistem SIPADOK.
                </p>
            </div>


            {{-- Filter --}}
            <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <form
                    action="{{ route('activity_logs.index') }}"
                    method="GET"
                    class="grid grid-cols-1 gap-4 md:grid-cols-4"
                >
                    {{-- Search --}}
                    <div class="md:col-span-2">
                        <label for="search" class="mb-2 block text-sm font-medium text-gray-700">
                            Cari Aktivitas
                        </label>

                        <input
                            type="text"
                            name="search"
                            id="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama user, deskripsi, alasan, atau IP..."
                            class="w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                    </div>

                    {{-- User --}}
                    <div>
                        <label for="user_id" class="mb-2 block text-sm font-medium text-gray-700">
                            User
                        </label>

                        <select
                            name="user_id"
                            id="user_id"
                            class="w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                            <option value="">Semua User</option>

                            @foreach ($users as $user)
                                <option
                                    value="{{ $user->id }}"
                                    @selected(request('user_id') == $user->id)
                                >
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Jenis Aktivitas --}}
                    <div>
                        <label for="action" class="mb-2 block text-sm font-medium text-gray-700">
                            Jenis Aktivitas
                        </label>

                        <select
                            name="action"
                            id="action"
                            class="w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                            <option value="">Semua Aktivitas</option>

                            @php
                                $activityLabels = [
                                    'login' => 'Login',
                                    'logout' => 'Logout',
                                    'upload_document' => 'Upload Dokumen',
                                    'view_document' => 'Lihat Dokumen',
                                    'download_document' => 'Download Dokumen',
                                    'update_document' => 'Edit Dokumen',
                                    'delete_document' => 'Hapus Dokumen',
                                    'approve_document' => 'Approve Dokumen',
                                    'reject_document' => 'Reject Dokumen',
                                    'create_category' => 'Tambah Kategori',
                                    'create_subcategory' => 'Tambah Subkategori',
                                    'delete_subcategory' => 'Hapus Subkategori',
                                    'update_category' => 'Edit Kategori',
                                    'delete_category' => 'Hapus Kategori',
                                    'create_user' => 'Tambah User',
                                    'update_user' => 'Edit User',
                                    'delete_user' => 'Hapus User',
                                ];
                            @endphp

                            @foreach ($actions as $action)
                                <option
                                    value="{{ $action }}"
                                    @selected(request('action') === $action)
                                >
                                    {{ $activityLabels[$action] ?? $action }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tombol --}}
                    <div class="flex items-end gap-2 md:col-span-4">
                        <button
                            type="submit"
                            class="rounded-xl bg-gray-800 px-6 py-3 text-sm font-semibold text-white transition hover:bg-gray-900"
                        >
                            Cari / Filter
                        </button>

                        <a
                            href="{{ route('activity_logs.index') }}"
                            class="rounded-xl bg-gray-100 px-6 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-200"
                        >
                            Reset
                        </a>
                    </div>
                </form>
            </div>


            {{-- Tabel --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                @if ($logs->count())
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        No
                                    </th>

                                    <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Waktu
                                    </th>

                                    <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        User
                                    </th>

                                    <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Aktivitas
                                    </th>

                                    <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Detail Aktivitas
                                    </th>

                                    <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        IP Address
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white">
                                @foreach ($logs as $log)

                                    @php
                                        $activityLabels = [
                                            'login' => 'Login',
                                            'logout' => 'Logout',
                                            'upload_document' => 'Upload Dokumen',
                                            'view_document' => 'Lihat Dokumen',
                                            'download_document' => 'Download Dokumen',
                                            'update_document' => 'Edit Dokumen',
                                            'delete_document' => 'Hapus Dokumen',
                                            'approve_document' => 'Approve Dokumen',
                                            'reject_document' => 'Reject Dokumen',
                                            'create_category' => 'Tambah Kategori',
                                            'create_subcategory' => 'Tambah Subkategori',
                                            'delete_subcategory' => 'Hapus Subkategori',
                                            'update_category' => 'Edit Kategori',
                                            'delete_category' => 'Hapus Kategori',
                                            'create_user' => 'Tambah User',
                                            'update_user' => 'Edit User',
                                            'delete_user' => 'Hapus User',
                                        ];

                                        $activityLabel =
                                            $activityLabels[$log->action] ?? $log->action;

                                        $displayDescription = $log->description;
                                        $displayReason = $log->reason;

                                        /*
                                         * Kompatibilitas dengan log penolakan lama
                                         * yang menyimpan alasan di dalam description.
                                         */
                                        $reasonMarker = ' dengan alasan: ';

                                        if (
                                            $log->action === 'reject_document' &&
                                            empty($displayReason) &&
                                            str_contains($displayDescription, $reasonMarker)
                                        ) {
                                            $parts = explode(
                                                $reasonMarker,
                                                $displayDescription,
                                                2
                                            );

                                            $displayDescription = $parts[0];
                                            $displayReason = $parts[1] ?? null;
                                        }
                                    @endphp

                                    <tr class="align-top hover:bg-gray-50">

                                        {{-- No --}}
                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-500">
                                            {{ $loop->iteration }}
                                        </td>

                                        {{-- Waktu --}}
                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                            <div class="font-medium text-gray-700">
                                                {{ $log->created_at->timezone('Asia/Jakarta')->format('d/m/Y') }}
                                            </div>

                                            <div class="text-xs text-gray-400">
                                                {{ $log->created_at->timezone('Asia/Jakarta')->format('H:i:s') }} WIB
                                            </div>
                                        </td>

                                        {{-- User --}}
                                        <td class="whitespace-nowrap px-5 py-4">
                                            <div class="font-semibold text-gray-800">
                                                {{ $log->user->name ?? '-' }}
                                            </div>

                                            @if ($log->user)
                                                <div class="mt-1 text-xs text-gray-400">
                                                    {{ $log->user->email }}
                                                </div>

                                                <div class="mt-2">
                                                    @if ($log->user->role === 'admin')
                                                        <span class="inline-flex rounded-full bg-violet-100 px-2.5 py-1 text-xs font-semibold text-violet-700">
                                                            Admin
                                                        </span>
                                                    @else
                                                        <span class="inline-flex rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                                            User
                                                        </span>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>

                                        {{-- Aktivitas --}}
                                        <td class="whitespace-nowrap px-5 py-4">
                                            @if ($log->action === 'reject_document')
                                                <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                                    {{ $activityLabel }}
                                                </span>
                                            @elseif ($log->action === 'approve_document')
                                                <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                                    {{ $activityLabel }}
                                                </span>
                                            @elseif (in_array($log->action, ['view_document', 'download_document']))
                                                <span class="inline-flex rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                                    {{ $activityLabel }}
                                                </span>
                                            @elseif (in_array($log->action, ['delete_document', 'delete_user', 'delete_category', 'delete_subcategory']))
                                                <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                                    {{ $activityLabel }}
                                                </span>
                                            @elseif (in_array($log->action, ['create_user', 'create_category', 'create_subcategory']))
                                                <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                                    {{ $activityLabel }}
                                                </span>
                                            @else
                                                <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">
                                                    {{ $activityLabel }}
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Deskripsi dan alasan --}}
                                        <td class="min-w-[350px] max-w-xl px-5 py-4 text-sm text-gray-600">

                                            <div class="whitespace-pre-line">
                                                {{ $displayDescription }}
                                            </div>

                                            @if ($log->action === 'reject_document' && filled($displayReason))
                                                <div class="mt-3 rounded-xl border border-red-200 bg-red-50 p-4">
                                                    <div class="text-xs font-bold uppercase tracking-wide text-red-700">
                                                        Alasan Penolakan
                                                    </div>

                                                    <div class="mt-2 whitespace-pre-line text-sm leading-6 text-red-700">
                                                        {{ $displayReason }}
                                                    </div>
                                                </div>
                                            @endif

                                        </td>

                                        {{-- IP --}}
                                        <td class="whitespace-nowrap px-5 py-4 font-mono text-sm text-gray-500">
                                            {{ $log->ip_address ?? '-' }}
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                @else
                    <div class="px-6 py-16 text-center">
                        <h3 class="text-lg font-semibold text-gray-800">
                            Tidak ada aktivitas
                        </h3>

                        <p class="mt-2 text-sm text-gray-500">
                            Tidak ditemukan aktivitas yang sesuai dengan filter.
                        </p>

                        <a
                            href="{{ route('activity_logs.index') }}"
                            class="mt-6 inline-flex rounded-xl bg-gray-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-gray-900"
                        >
                            Tampilkan Semua Aktivitas
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
