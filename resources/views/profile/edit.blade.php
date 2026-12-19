<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Profil</h1>
        <p class="mt-1 text-sm text-slate-400">Ubah nama, email, dan kata sandi akunmu.</p>
    </x-slot>

    <div class="max-w-2xl space-y-6">
        <x-card>
            @include('profile.partials.update-profile-information-form')
        </x-card>

        <x-card>
            @include('profile.partials.update-password-form')
        </x-card>
    </div>
</x-app-layout>
