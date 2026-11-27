<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Kategori') }}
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

                    @can('manage-categories')
                        <div class="mb-4 flex justify-end">
                            <a href="{{ route('categories.create') }}"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                + Tambah Kategori
                            </a>
                        </div>
                    @endcan

                    <form method="GET" action="{{ route('categories.index') }}" class="mb-4 flex gap-2">
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama kategori..." class="flex-1 border border-gray-300 rounded-md shadow-sm p-2">

                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Cari
                        </button>

                        @if ($search)
                            <a href="{{ route('categories.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                                Reset
                            </a>
                        @endif
                    </form>

                    <table class="min-w-full border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-4 py-2 text-left">Nama Kategori</th>
                                <th class="border px-4 py-2 text-left">Deskripsi</th>
                                <th class="border px-4 py-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($categories->isEmpty())
                                <tr>
                                    <td colspan="3" class="border px-4 py-4 text-center text-gray-500">
                                        @if ($search)
                                            Tidak ada kategori yang cocok dengan "{{ $search }}"
                                        @else
                                            Belum ada data kategori
                                        @endif
                                    </td>
                                </tr>
                            @else
                                @foreach ($categories as $category)
                                    <tr>
                                        <td class="border px-4 py-2">{{ $category->name }}</td>
                                        <td class="border px-4 py-2">{{ $category->description ?? '-' }}</td>
                                        <td class="border px-4 py-2 text-center">
                                            <a href="{{ route('categories.show', $category->id) }}"
                                                class="inline-block px-3 py-1 bg-gray-500 text-white text-xs rounded hover:bg-gray-600">
                                                Detail
                                            </a>
                                            @can('manage-categories')
                                                <a href="{{ route('categories.edit', $category->id) }}"
                                                    class="inline-block px-3 py-1 bg-yellow-500 text-white text-xs rounded hover:bg-yellow-600">
                                                    Edit
                                                </a>
                                                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline-block"
                                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="px-3 py-1 bg-red-500 text-white text-xs rounded hover:bg-red-600">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $categories->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>