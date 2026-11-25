<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pengembalian Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-4 text-sm text-gray-700 space-y-1">
                        <p><strong>Member:</strong> {{ $borrowing->member->name }}</p>
                        <p><strong>Tanggal Peminjaman:</strong> {{ $borrowing->tanggal_peminjaman->format('d-m-Y') }}</p>
                        <p><strong>Jatuh Tempo:</strong> {{ $borrowing->due_date->format('d-m-Y') }}</p>
                        <p><strong>Buku yang dikembalikan:</strong></p>
                        <ul class="list-disc ml-5">
                            @foreach ($borrowing->details as $detail)
                                <li>{{ $detail->book->title }} ({{ $detail->jumlah }} buah)</li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="text-sm text-yellow-700 bg-yellow-50 border border-yellow-200 p-3 rounded mb-4">
                        Setelah dikonfirmasi, status menjadi <strong>Dikembalikan</strong>, tanggal pengembalian dicatat hari ini, dan stok buku bertambah. Proses ini tidak bisa dibatalkan.
                    </div>

                    <form action="{{ route('borrowings.update', $borrowing->id) }}" method="POST"
                        onsubmit="return confirm('Konfirmasi pengembalian buku?');">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="returned">

                        <div class="flex justify-end gap-2">
                            <a href="{{ route('borrowings.index') }}"
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                                Batal
                            </a>
                            <button type="submit"
                                class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                Konfirmasi Pengembalian
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>