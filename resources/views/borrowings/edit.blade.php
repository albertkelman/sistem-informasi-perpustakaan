<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Status Peminjaman') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-4 text-sm text-gray-600">
                        <p><strong>Member:</strong> {{ $borrowing->member->name }}</p>
                        <p><strong>Tanggal Peminjaman:</strong> {{ $borrowing->tanggal_peminjaman->format('d-m-Y') }}</p>
                        <p><strong>Buku yang dipinjam:</strong></p>
                        <ul class="list-disc ml-5">
                            @foreach ($borrowing->details as $detail)
                                <li>{{ $detail->book->title }} ({{ $detail->jumlah }} buah)</li>
                            @endforeach
                        </ul>
                    </div>

                    <form action="{{ route('borrowings.update', $borrowing->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Status</label>
                            <select name="status"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                                <option value="borrowed" {{ $borrowing->status === 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                                <option value="returned" {{ $borrowing->status === 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                            </select>
                            @error('status')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="text-sm text-yellow-700 bg-yellow-50 border border-yellow-200 p-3 rounded mb-4">
                            <strong>Peringatan:</strong> Mengubah status dari Dipinjam ke Dikembalikan akan otomatis menambahkan stok buku kembali.
                        </div>

                        <div class="flex justify-end gap-2">
                            <a href="{{ route('borrowings.index') }}"
class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                                Batal
                            </a>
                            <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
