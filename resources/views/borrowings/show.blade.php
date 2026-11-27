<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Peminjaman') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    @if (session('error'))
                        <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
                            {{ session('error') }}
                        </div>
                    @endif
                    
                    <table class="w-full mb-6">
                        <tr>
                            <td class="py-2 w-1/3 font-medium text-gray-700">Member</td>
                            <td class="py-2">{{ $borrowing->member->name }} ({{ $borrowing->member->email }})</td>
                        </tr>
                        <tr>
                            <td class="py-2 font-medium text-gray-700">Petugas</td>
                            <td class="py-2">{{ $borrowing->user->name }}</td>
                        </tr>
                        <tr>
                            <td class="py-2 font-medium text-gray-700">Tanggal Peminjaman</td>
                            <td class="py-2">{{ $borrowing->tanggal_peminjaman->format('d-m-Y') }}</td>
                        </tr>
                        <tr>
                            <td class="py-2 font-medium text-gray-700">Jatuh Tempo</td>
                            <td class="py-2">{{ $borrowing->due_date->format('d-m-Y') }}</td>
                        </tr>
                        <tr>
                            <td class="py-2 font-medium text-gray-700">Tanggal Pengembalian</td>
                            <td class="py-2">
                                {{ $borrowing->tanggal_pengembalian ? $borrowing->tanggal_pengembalian->format('d-m-Y') : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="py-2 font-medium text-gray-700">Status</td>
                            <td class="py-2">
                                @if ($borrowing->status === 'borrowed')
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-sm">Dipinjam</span>
                                @else
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-sm">Dikembalikan</span>
                                @endif
                            </td>
                        </tr>
                    </table>

                    <h3 class="font-semibold text-lg mb-2">Buku yang Dipinjam</h3>
                    <table class="min-w-full border border-gray-300 mb-6">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-4 py-2 text-left">Judul</th>
                                <th class="border px-4 py-2 text-left">Penulis</th>
                                <th class="border px-4 py-2 text-center">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($borrowing->details as $detail)
                                <tr>
                                    <td class="border px-4 py-2">{{ $detail->book->title }}</td>
                                    <td class="border px-4 py-2">{{ $detail->book->author }}</td>
                                    <td class="border px-4 py-2 text-center">{{ $detail->jumlah }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('borrowings.index') }}"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                            Kembali
                        </a>

                        @if ($borrowing->status === 'borrowed')
                            <form action="{{ route('borrowings.update', $borrowing->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin mengembalikan buku? Stok akan otomatis ditambahkan.');">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="returned">
                                <button type="submit"
                                    class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                    Kembalikan Buku
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
