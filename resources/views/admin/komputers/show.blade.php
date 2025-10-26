<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight"><i class="fas fa-desktop mr-2"></i> Detail Komputer</h2></x-slot>
<div class="py-12 max-w-3xl mx-auto">
 <div class="bg-white p-6 rounded shadow">
  <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6">
   <div><dt class="text-sm font-semibold text-gray-500">Nomor Komputer</dt><dd class="text-lg font-bold">{{ $komputer->nomor_komputer }}</dd></div>
   <div><dt class="text-sm font-semibold text-gray-500">Lab</dt><dd>{{ $komputer->lab->nama_lab ?? '-' }}</dd></div>
   <div><dt class="text-sm font-semibold text-gray-500">Status</dt><dd>{{ ucfirst($komputer->status) }}</dd></div>
   <div><dt class="text-sm font-semibold text-gray-500">Keterangan</dt><dd>{{ $komputer->keterangan ?? '-' }}</dd></div>
  </dl>
  <div class="flex justify-end gap-4 mt-8">
   <a href="{{ route('admin.komputers.edit',$komputer) }}" class="bg-blue-500 text-white px-4 py-2 rounded"><i class="fas fa-edit mr-1"></i>Edit</a>
   <a href="{{ route('admin.komputers.index') }}" class="bg-gray-300 text-gray-800 px-4 py-2 rounded"><i class="fas fa-arrow-left mr-1"></i>Kembali</a>
  </div>
 </div>
</div>
</x-app-layout>
