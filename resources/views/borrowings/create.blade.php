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

                    @error('items')
                        <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
                            {{ $message }}
                        </div>
                    @enderror

                    <form action="{{ route('borrowings.store') }}" method="POST">
                        @csrf

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700">Anggota</label>
                            <select name="member_id"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                                <option value="">-- Pilih Anggota --</option>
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

                        <label class="block text-sm font-medium text-gray-700">Buku yang Dipinjam</label>
                        <p class="text-xs text-gray-500 mb-2">Isi minimal satu baris. Baris yang bukunya tidak dipilih akan diabaikan.</p>

                        @for ($i = 0; $i < 3; $i++)
                            <div class="mb-3 flex gap-2">
                                <div class="flex-1">
                                    <select name="items[{{ $i }}][book_id]"
                                        class="block w-full border border-gray-300 rounded-md shadow-sm p-2">
                                        <option value="">-- Pilih Buku {{ $i + 1 }} --</option>
                                        @foreach ($books as $book)
                                            <option value="{{ $book->id }}" {{ old("items.$i.book_id") == $book->id ? 'selected' : '' }}>
                                                {{ $book->title }} oleh {{ $book->author }} (Stok: {{ $book->stok }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error("items.$i.book_id")
                                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="w-28">
                                    <input type="number" name="items[{{ $i }}][jumlah]"
                                        value="{{ old("items.$i.jumlah", 1) }}" min="1" max="10"
                                        class="block w-full border border-gray-300 rounded-md shadow-sm p-2">
                                    @error("items.$i.jumlah")
                                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        @endfor

                        <div class="text-sm text-gray-600 my-4">
                            <p><strong>Catatan:</strong></p>
                            <ul class="list-disc ml-5">
                                <li>Jatuh tempo otomatis 7 hari dari hari ini</li>
                                <li>Status awal: Dipinjam</li>
                                <li>Stok setiap buku berkurang otomatis</li>
                                <li>Kalau satu buku stoknya tidak cukup, seluruh transaksi dibatalkan</li>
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