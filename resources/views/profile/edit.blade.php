<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if ($user->campus_id)
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        <h3 class="text-lg font-semibold text-gray-900">Informasi Akademik</h3>
                        <dl class="mt-4">
                            <dt class="text-sm font-medium text-gray-500">Fakultas</dt>
                            <dd class="mt-1 text-sm font-semibold text-sky-800">
                                {{ $user->faculty ?: 'Belum tersedia dari API kampus' }}
                            </dd>
                            <dt class="mt-4 text-sm font-medium text-gray-500">Jurusan / Program Studi</dt>
                            <dd class="mt-1 text-sm font-semibold text-sky-800">
                                {{ $user->program_studi ?: 'Belum tersedia dari API kampus' }}
                            </dd>
                        </dl>
                    </div>
                </div>
            @endif

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
