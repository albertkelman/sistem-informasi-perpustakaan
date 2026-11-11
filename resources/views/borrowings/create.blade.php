<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Peminjaman') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    @if (session('error'))
                        <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('borrowings.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Member</label>
                            <select name="member_id"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                                <option value="">-- Pilih Member --</option>
                                @foreach ($members as $member)
                                    <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                        {{ $member->name }} ({{ $member->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('member_id')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Buku</label>
                            <select name="book_id"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                                <option value="">-- Pilih Buku --</option>
                                @foreach ($books as $book)
                                    <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                        {{ $book->title }} oleh {{ $book->author }} (Stok: {{ $book->stok }})
                                    </option>
                                @endforeach
                            </select>
                            @error('book_id')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Jumlah</label>
                            <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                            @error('jumlah')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="text-sm text-gray-600 mb-4">
                            <p><strong>Catatan:</strong></p>
                            <ul class="list-disc ml-5">
                                <li>Due date otomatis 7 hari dari sekarang</li>
                                <li>Status awal: borrowed</li>
                                <li>Stok buku akan berkurang otomatis</li>
                            </ul>
                        </div>

                        <div class="flex justify-end gap-2">
                            <a href="{{ route('borrowings.index') }}"
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                                Batal
                            </a>
                            <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>