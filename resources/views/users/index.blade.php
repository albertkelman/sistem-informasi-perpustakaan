<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar User') }}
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

                    @can('manage-users')
                        <div class="mb-4 flex justify-end">
                            <a href="{{ route('users.create') }}"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                + Tambah User
                            </a>
                        </div>
                    @endcan

                    <form method="GET" action="{{ route('users.index') }}" class="mb-4 flex gap-2">
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama atau email..." class="flex-1 border border-gray-300 rounded-md shadow-sm p-2">

                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Cari
                        </button>

                        @if ($search)
                            <a href="{{ route('users.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                                Reset
                            </a>
                        @endif
                    </form>

                    <table class="min-w-full border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-4 py-2 text-left">Nama</th>
                                <th class="border px-4 py-2 text-left">Email</th>
                                <th class="border px-4 py-2 text-left">Role</th>
                                <th class="border px-4 py-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($users->isEmpty())
                                <tr>
                                    <td colspan="4" class="border px-4 py-4 text-center text-gray-500">
                                        @if ($search)
                                            Tidak ada user yang cocok dengan "{{ $search }}"
                                        @else
                                            Belum ada data user
                                        @endif
                                    </td>
                                </tr>
                            @else
                                @foreach ($users as $user)
                                    <tr>
                                        <td class="border px-4 py-2">{{ $user->name }}</td>
                                        <td class="border px-4 py-2">{{ $user->email }}</td>
                                        <td class="border px-4 py-2">
                                            <span class="px-2 py-1 text-xs font-semibold rounded {{ $user->role === 'admin' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800' }}">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                        <td class="border px-4 py-2 text-center">
                                            <a href="{{ route('users.show', $user->id) }}"
                                                class="inline-block px-3 py-1 bg-gray-500 text-white text-xs rounded hover:bg-gray-600">
                                                Detail
                                            </a>
                                            <a href="{{ route('users.edit', $user->id) }}"
                                                class="inline-block px-3 py-1 bg-yellow-500 text-white text-xs rounded hover:bg-yellow-600">
                                                Edit
                                            </a>
                                            @unless ($user->is(auth()->user()))
                                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline-block"
                                                    onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="px-3 py-1 bg-red-500 text-white text-xs rounded hover:bg-red-600">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endunless
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>