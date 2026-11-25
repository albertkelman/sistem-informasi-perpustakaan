<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if (session('success'))
                        <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="mb-4 flex justify-end">
                        <a href="{{ route('books.create') }}"
                            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            + Tambah Buku
                        </a>
                    </div>

                    <form method="GET" action="{{ route('books.index') }}" class="mb-4 flex gap-2">
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari judul atau penulis..." class="flex-1 border border-gray-300 rounded-md shadow-sm p-2">

                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Cari
                        </button>

                        @if ($search)
                            <a href="{{ route('books.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                                Reset
                            </a>
                        @endif
                    </form>

                    <table class="min-w-full border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-4 py-2 text-left">Judul</th>
                                <th class="border px-4 py-2 text-left">Penulis</th>
                                <th class="border px-4 py-2 text-left">Kategori</th>
                                <th class="border px-4 py-2 text-left">Stok</th>
                                <th class="border px-4 py-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($books->isEmpty())
                                <tr>
                                    <td colspan="5" class="border px-4 py-4 text-center text-gray-500">
                                        @if ($search)
                                            Tidak ada buku yang cocok dengan "{{ $search }}"
                                        @else
                                            Belum ada data buku
                                        @endif
                                    </td>
                                </tr>
                            @else
                                @foreach ($books as $book)
                                    <tr>
                                        <td class="border px-4 py-2">{{ $book->title }}</td>
                                        <td class="border px-4 py-2">{{ $book->author }}</td>
                                        <td class="border px-4 py-2">{{ $book->category->name ?? '-' }}</td>
                                        <td class="border px-4 py-2">{{ $book->stok }}</td>
                                        <td class="border px-4 py-2 text-center">
                                            <a href="{{ route('books.show', $book->id) }}"
                                                class="inline-block px-3 py-1 bg-gray-500 text-white text-xs rounded hover:bg-gray-600">
                                                Detail
                                            </a>
                                            <a href="{{ route('books.edit', $book->id) }}"
                                                class="inline-block px-3 py-1 bg-yellow-500 text-white text-xs rounded hover:bg-yellow-600">
                                                Edit
                                            </a>
                                            <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="inline-block"
                                                onsubmit="return confirm('Yakin ingin menghapus buku ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-3 py-1 bg-red-500 text-white text-xs rounded hover:bg-red-600">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $books->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
