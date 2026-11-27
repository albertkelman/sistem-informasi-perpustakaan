<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Member') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- DATA ANGGOTA --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="w-full">
                        <tr>
                            <td class="py-2 w-1/3 font-medium text-gray-700">Nama</td>
                            <td class="py-2">{{ $member->name }}</td>
                        </tr>
                        <tr>
                            <td class="py-2 font-medium text-gray-700">Email</td>
                            <td class="py-2">{{ $member->email }}</td>
                        </tr>
                        <tr>
                            <td class="py-2 font-medium text-gray-700">Telepon</td>
                            <td class="py-2">{{ $member->phone }}</td>
                        </tr>
                        <tr>
                            <td class="py-2 font-medium text-gray-700">Alamat</td>
                            <td class="py-2">{{ $member->address }}</td>
                        </tr>
                        <tr>
                            <td class="py-2 font-medium text-gray-700">Jumlah Peminjaman</td>
                            <td class="py-2">{{ $member->borrowings->count() }} kali</td>
                        </tr>
                    </table>

                    <div class="flex justify-end gap-2 mt-6">
                        <a href="{{ route('members.index') }}"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                            Kembali
                        </a>
                        <a href="{{ route('members.edit', $member->id) }}"
                            class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                            Edit
                        </a>
                    </div>
                </div>
            </div>

            {{-- RIWAYAT PEMINJAMAN --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Riwayat Peminjaman</h3>

                    <table class="min-w-full border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-4 py-2 text-left">Tgl Pinjam</th>
                                <th class="border px-4 py-2 text-left">Jatuh Tempo</th>
                                <th class="border px-4 py-2 text-left">Tgl Kembali</th>
                                <th class="border px-4 py-2 text-left">Buku</th>
                                <th class="border px-4 py-2 text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($member->borrowings->sortByDesc('created_at') as $b)
                                <tr>
                                    <td class="border px-4 py-2">{{ $b->tanggal_peminjaman->format('d-m-Y') }}</td>
                                    <td class="border px-4 py-2">{{ $b->due_date->format('d-m-Y') }}</td>
                                    <td class="border px-4 py-2">
                                        {{ $b->tanggal_pengembalian ? $b->tanggal_pengembalian->format('d-m-Y') : '-' }}
                                    </td>
                                    <td class="border px-4 py-2">
                                        @foreach ($b->details as $detail)
                                            <div>{{ $detail->book->title }} ({{ $detail->jumlah }})</div>
                                        @endforeach
                                    </td>
                                    <td class="border px-4 py-2">
                                        @if ($b->status === 'borrowed')
                                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs">Dipinjam</span>
                                        @else
                                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">Dikembalikan</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="border px-4 py-4 text-center text-gray-500">
                                        Anggota ini belum pernah meminjam buku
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
