<x-app-layout>    
	<x-slot name="header">        
		<h2 class="font-semibold text-xl text-gray-800 leading-tight">            
			{{ __('Daftar Peminjaman') }}        
		</h2>    
	</x-slot>    

	<div class="py-12">        
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">            
			<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">                
				<div class="p-6 text-gray-900">                    
					@if ($borrowings->isEmpty())                        
						<p class="text-gray-500">Belum ada data peminjaman. 	
</p>                    
					@else                        
						<table class="min-w-full border border-gray-300">                            
							<thead class="bg-gray-100">                                
							<tr>                                    
								<th class="border px-4 py-2 textleft">Member</th>
                                    				<th class="border px-4 py-2 textleft">Petugas</th>                                    								<th class="border px-4 py-2 textleft">Tgl Pinjam</th>                                    								<th class="border px-4 py-2 textleft">Jatuh Tempo</th>                                    								<th class="border px-4 py-2 textleft">Status</th>                                							</tr>
				 			</thead>                            
								<tbody>                                
								@foreach ($borrowings as $b)                                    
									<tr>                                        
										<td class="border px-4 py-2">{{ $b>member->name }}</td>                                        <td class="border px-4 py-2">{{ $b>user->name }}</td>                                        
										<td class="border px-4 py-2">{{ $b>tanggal_peminjaman->format('d-m-Y') }}</td>                                        
										<td class="border px-4 py-2">{{ $b>due_date->format('d-m-Y') }}</td>                                        
										<td class="border px-4 py-2">{{ $b>status }}</td>                                    										</tr>                                
										@endforeach                            
									</tbody>                        
								</table>                    
								@endif                
								</div>            
								</div>        	
								</div>    
								</div> 
								</x-app-layout>