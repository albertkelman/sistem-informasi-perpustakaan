<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Peminjaman') }}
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
                        <a href="{{ route('borrowings.create') }}"
                            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            + Tambah Peminjaman
                        </a>
                    </div>

                    <table class="min-w-full border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-4 py-2 text-left">Member</th>
                                <th class="border px-4 py-2 text-left">Petugas</th>
                                <th class="border px-4 py-2 text-left">Tanggal Pinjam</th>
                                <th class="border px-4 py-2 text-left">Jatuh Tempo</th>
                                <th class="border px-4 py-2 text-left">Status</th>
                                <th class="border px-4 py-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($borrowings as $b)
                                <tr>
                                    <td class="border px-4 py-2">{{ $b->member->name }}</td>
                                    <td class="border px-4 py-2">{{ $b->user->name }}</td>
                                    <td class="border px-4 py-2">{{ $b->tanggal_peminjaman->format('d-m-Y') }}</td>
                                    <td class="border px-4 py-2">{{ $b->due_date->format('d-m-Y') }}</td>
                                    <td class="border px-4 py-2">
                                        @if ($b->status === 'borrowed')
                                            @if ($b->due_date->lt(today()))
                                                @php
                                                    $daysLate = (int) $b->due_date->diffInDays(today());
                                                @endphp
                                                <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-semibold">
                                                    Terlambat {{ $daysLate }} hari
                                                </span>
                                            @else
                                                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs">
                                                    Dipinjam
                                                </span>
                                            @endif
                                        @else
                                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">
                                                Dikembalikan
                                            </span>
                                        @endif
                                    </td>
                                    <td class="border px-4 py-2 text-center">
                                        <a href="{{ route('borrowings.show', $b->id) }}"
                                            class="inline-block px-3 py-1 bg-gray-500 text-white text-xs rounded hover:bg-gray-600">
                                            Detail
                                        </a>
                                        @if ($b->status === 'borrowed')
                                            <a href="{{ route('borrowings.edit', $b->id) }}"
                                                class="inline-block px-3 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700">
                                                Kembalikan
                                            </a>
                                        @endif
                                        <form action="{{ route('borrowings.destroy', $b->id) }}" method="POST" class="inline-block"
                                            onsubmit="return confirm('Yakin ingin menghapus data peminjaman ini? Kalau status masih dipinjam, stok akan dibalikin.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-1 bg-red-500 text-white text-xs rounded hover:bg-red-600">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="border px-4 py-4 text-center text-gray-500">
                                        Belum ada data peminjaman
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>