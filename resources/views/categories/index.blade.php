<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Kategori
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-6">
                    <a href="{{ route('categories.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 transition ease-in-out duration-150">
                        + Tambah Kategori
                    </a>
                </div>

                <div style="overflow-x: auto;">
                    <table style="width: 100%; text-align: left; border-collapse: collapse; font-size: 14px;">
                        <thead>
                            <tr style="border-bottom: 2px solid #e5e7eb; background-color: #f9fafb;">
                                <th style="padding: 12px 16px; font-weight: 600; color: #374151; width: 30%;">Nama Kategori</th>
                                <th style="padding: 12px 16px; font-weight: 600; color: #374151; width: 50%;">Deskripsi</th>
                                <th style="padding: 12px 16px; font-weight: 600; color: #374151; text-align: center; width: 20%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $category)
                                <tr style="border-bottom: 1px solid #f3f4f6;">
                                    <td style="padding: 14px 16px; color: #111827; font-weight: 500;">{{ $category->name }}</td>
                                    <td style="padding: 14px 16px; color: #4b5563;">{{ $category->description ?? '-' }}</td>
                                    <td style="padding: 14px 16px; text-align: center;">
                                        <div style="display: flex; align-items: center; justify-content: center; gap: 8px;">
                                            <a href="{{ route('categories.show', $category->id) }}" style="padding: 4px 10px; background-color: #e0f2fe; color: #0369a1; border-radius: 4px; text-decoration: none; font-size: 12px; font-weight: 600;">Detail</a>
                                            <a href="{{ route('categories.edit', $category->id) }}" style="padding: 4px 10px; background-color: #fef3c7; color: #b45309; border-radius: 4px; text-decoration: none; font-size: 12px; font-weight: 600;">Edit</a>
                                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display: inline; margin: 0;" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="padding: 4px 10px; background-color: #fee2e2; color: #b91c1c; border-radius: 4px; border: none; cursor: pointer; font-size: 12px; font-weight: 600;">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" style="padding: 24px 16px; text-align: center; color: #9ca3af;">Belum ada data kategori.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>