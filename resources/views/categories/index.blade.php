<x-app-layout> 
    <x-slot name="header"> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight"> 
            {{ __('Daftar Kategori') }} 
        </h2> 
    </x-slot> 
    
    <div class="py-12"> 
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8"> 
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg"> 
                <div class="p-6 text-gray-900"> 
                    <table class="min-w-full border border-gray-300"> 
                        <thead class="bg-gray-100"> 
                            <tr> 
                                <th class="border px-4 py-2 text-left">Nama</th> 
                                <th class="border px-4 py-2 text-left">Deskripsi</th> 
                            </tr> 
                        </thead> 
                        
                        <tbody> 
                            @foreach ($categories as $category) 
                            <tr> 
                                <td class="border px-4 py-2">
                                    {{ $category->name }}
                                </td> 
                                <td class="border px-4 py-2">
                                    {{ $category->description }}
                                </td> 
                            </tr> 
                            @endforeach 
                        </tbody> 
                    </table> 
                </div>
            </div>
        </div>
    </div>
</x-app-layout>     