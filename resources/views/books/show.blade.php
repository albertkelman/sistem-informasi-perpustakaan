<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Buku: {{ $book->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left">
                    <tr>
                        <th class="py-2 w-1/4">Judul:</th>
                        <td>{{ $book->title }}</td>
                    </tr>
                    <tr>
                        <th class="py-2">Penulis:</th>
                        <td>{{ $book->author }}</td>
                    </tr>
                    <tr>
                        <th class="py-2">Kategori:</th>
                        <td>{{ $book->category->name ?? 'Tidak ada kategori' }}</td>
                    </tr>
                    <tr>
                        <th class="py-2">Stok:</th>
                        <td>{{ $book->stok }}</td>
                    </tr>
                </table>
                <div class="mt-6">
                    <a href="{{ route('books.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>