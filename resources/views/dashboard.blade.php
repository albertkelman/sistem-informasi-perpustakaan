<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- 4 STATS CARDS --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

                {{-- Card 1: Jumlah Judul Buku --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase">Jumlah Judul Buku</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalJudulBuku }}</p>
                        </div>
                        <div class="text-blue-500 text-4xl">📚</div>
                    </div>
                </div>

                {{-- Card 2: Jumlah Stok Buku --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase">Jumlah Stok Buku</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalStokBuku }}</p>
                        </div>
                        <div class="text-green-500 text-4xl">📚</div>
                    </div>
                </div>

                {{-- Card 3: Jumlah Member --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase">Jumlah Member</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalMember }}</p>
                        </div>
                        <div class="text-yellow-500 text-4xl">📚</div>
                    </div>
                </div>

                {{-- Card 4: Jumlah Peminjaman Aktif --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase">Peminjaman Aktif</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalPeminjamanAktif }}</p>
                        </div>
                        <div class="text-red-500 text-4xl">📚</div>
                    </div>
                </div>
            </div>

            {{-- TABEL 5 PEMINJAMAN TERAKHIR --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">5 Peminjaman Terakhir</h3>
                        <a href="{{ route('borrowings.index') }}" class="text-sm text-blue-600 hover:text-blue-800">
                            Lihat Semua →
                        </a>
                    </div>

                    <table class="min-w-full border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-4 py-2 text-left">Member</th>
                                <th class="border px-4 py-2 text-left">Petugas</th>
                                <th class="border px-4 py-2 text-left">Tgl Pinjam</th>
                                <th class="border px-4 py-2 text-left">Jatuh Tempo</th>
                                <th class="border px-4 py-2 text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($peminjamanTerakhir as $b)
                                <tr>
                                    <td class="border px-4 py-2">{{ $b->member->name }}</td>
                                    <td class="border px-4 py-2">{{ $b->user->name }}</td>
                                    <td class="border px-4 py-2">
                                        {{ $b->tanggal_peminjaman ? \Illuminate\Support\Carbon::parse($b->tanggal_peminjaman)->format('d-m-Y') : '-' }}
                                    </td>
                                    <td class="border px-4 py-2">
                                        {{ $b->due_date ? \Illuminate\Support\Carbon::parse($b->due_date)->format('d-m-Y') : '-' }}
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