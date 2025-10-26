<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-building mr-2"></i>
                {{ __('Data Laboratorium') }}
            </h2>
            <a href="{{ route('admin.labs.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded inline-flex items-center gap-2">
                <i class="fas fa-plus"></i>
                Tambah Lab
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Search Form -->
                    <div class="mb-4">
                        <form method="GET" action="{{ route('admin.labs.index') }}" class="flex gap-2">
                            <div class="flex-1 relative">
                                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="text" name="search" placeholder="Cari Kode Lab, Nama, atau Lokasi..." 
                                       value="{{ request('search') }}"
                                       class="pl-10 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <button type="submit" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md inline-flex items-center gap-2">
                                <i class="fas fa-search"></i>
                                Cari
                            </button>
                            @if(request('search'))
                                <a href="{{ route('admin.labs.index') }}" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md inline-flex items-center gap-2">
                                    <i class="fas fa-times"></i>
                                    Reset
                                </a>
                            @endif
                        </form>
                    </div>

                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-barcode mr-1"></i> Kode Lab
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-building mr-1"></i> Nama Lab
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-map-marker-alt mr-1"></i> Lokasi
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-desktop mr-1"></i> Jumlah PC
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-check-circle mr-1"></i> Status
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-cog mr-1"></i> Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($labs as $lab)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $lab->kode_lab }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $lab->nama_lab }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $lab->lokasi ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                                                {{ $lab->komputers_count }} PC
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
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
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex gap-2">
                                                <a href="{{ route('admin.labs.show', $lab) }}" 
                                                   class="text-blue-600 hover:text-blue-900 inline-flex items-center gap-1"
                                                   title="Detail">
                                                    <i class="fas fa-eye"></i>
                                                    Detail
                                                </a>
                                                <a href="{{ route('admin.labs.edit', $lab) }}" 
                                                   class="text-indigo-600 hover:text-indigo-900 inline-flex items-center gap-1"
                                                   title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                    Edit
                                                </a>
                                                <button type="button"
                                                        onclick="confirmDelete('delete-form-{{ $lab->id }}', '{{ $lab->nama_lab }}', 'Lab')"
                                                        class="text-red-600 hover:text-red-900 inline-flex items-center gap-1"
                                                        title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                    Hapus
                                                </button>
                                                
                                                <!-- Hidden Form -->
                                                <form id="delete-form-{{ $lab->id }}" 
                                                      action="{{ route('admin.labs.destroy', $lab) }}" 
                                                      method="POST" 
                                                      style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                            <i class="fas fa-inbox text-4xl mb-2 text-gray-300 block"></i>
                                            <p>Tidak ada data laboratorium.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $labs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
