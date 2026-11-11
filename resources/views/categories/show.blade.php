<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Kategori: {{ $category->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-bold">Deskripsi</h3>
                <p class="text-gray-600 mt-2">{{ $category->description ?? 'Tidak ada deskripsi.' }}</p>
                <div class="mt-4">
                    <a href="{{ route('categories.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4">Daftar Buku dalam Kategori Ini</h3>
                <ul class="list-disc pl-5">
                    @forelse ($category->books as $book)
                        <li class="py-1">{{ $book->title }} (Penulis: {{ $book->author }})</li>
                    @empty
                        <li class="text-gray-500">Belum ada buku di kategori ini.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>