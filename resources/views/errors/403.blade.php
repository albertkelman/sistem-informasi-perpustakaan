<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Akses Ditolak') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-12 text-center">
                    <div class="text-6xl mb-4">🚫</div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">403 Forbidden</h1>
                    <p class="text-lg text-gray-600 mb-6">
                        {{ $exception->getMessage() ?: 'Kamu nggak punya akses ke halaman ini.' }}
                    </p>
                    <p class="text-sm text-gray-500 mb-8">
                        Hubungi admin kalau kamu rasa ini kesalahan.
                    </p>
                    <a href="{{ route('dashboard') }}"
                        class="inline-block px-6 py-3 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>