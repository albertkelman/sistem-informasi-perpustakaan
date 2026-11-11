<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Member') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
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
        </div>
    </div>
</x-app-layout>
