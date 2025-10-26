<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-building mr-2"></i>
                {{ __('Detail Laboratorium') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.labs.edit', $lab) }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded inline-flex items-center gap-2">
                    <i class="fas fa-edit"></i>
                    Edit
                </a>
                <a href="{{ route('admin.labs.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded inline-flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Lab Info -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Informasi Lab</h3>
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">
                                <i class="fas fa-barcode mr-1"></i> Kode Lab
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $lab->kode_lab }}</dd>
                        </div>

                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">
                                <i class="fas fa-building mr-1"></i> Nama Lab
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $lab->nama_lab }}</dd>
                        </div>

                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">
                                <i class="fas fa-map-marker-alt mr-1"></i> Lokasi
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $lab->lokasi ?? '-' }}</dd>
                        </div>

                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">
                                <i class="fas fa-desktop mr-1"></i> Jumlah Komputer
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $lab->komputers->count() }} Unit</dd>
                        </div>

                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">
                                <i class="fas fa-check-circle mr-1"></i> Status
                            </dt>
                            <dd class="mt-1">
                                @if($lab->is_active)
                                    <span class="px-2 py-1 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        <span>Aktif</span>
                                    </span>
                                @else
                                    <span class="px-2 py-1 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        <span>Nonaktif</span>
                                    </span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- List Komputers -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">
                        <i class="fas fa-desktop mr-2"></i>
                        Daftar Komputer ({{ $lab->komputers->count() }})
                    </h3>
                    
                    @if($lab->komputers->count() > 0)
                        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                            @foreach($lab->komputers as $komputer)
                                <div class="border rounded-lg p-4 text-center {{ $komputer->status === 'aktif' ? 'border-green-300 bg-green-50' : ($komputer->status === 'maintenance' ? 'border-yellow-300 bg-yellow-50' : 'border-red-300 bg-red-50') }}">
                                    <i class="fas fa-desktop text-2xl mb-2 {{ $komputer->status === 'aktif' ? 'text-green-600' : ($komputer->status === 'maintenance' ? 'text-yellow-600' : 'text-red-600') }}"></i>
                                    <p class="font-semibold">{{ $komputer->nomor_komputer }}</p>
                                    <p class="text-xs text-gray-600 capitalize">{{ $komputer->status }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-center text-gray-500 py-8">
                            <i class="fas fa-inbox text-4xl mb-2 text-gray-300 block"></i>
                            Belum ada komputer di lab ini.
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
