<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-desktop mr-2"></i> Data Komputer per Lab
            </h2>
            <a href="{{ route('admin.komputers.create') }}"
                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded inline-flex items-center gap-2">
                <i class="fas fa-plus"></i> Tambah Komputer
            </a>
        </div>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

        <!-- GRID CARD LAB -->
        <div>
            <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <i class="fas fa-building"></i> Daftar Laboratorium
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">

                <!-- Tombol "Semua Lab" -->
                <a href="{{ route('admin.komputers.index') }}"
                   class="block bg-white border rounded-lg shadow hover:shadow-md transition-all duration-200 {{ (!isset($lab) || !$lab) ? 'border-indigo-500 ring-2 ring-indigo-300' : 'border-gray-200 hover:border-indigo-400' }}">
                    <div class="p-5">
                        <h4 class="text-lg font-semibold {{ (!isset($lab) || !$lab) ? 'text-indigo-700' : 'text-gray-700' }}">Semua Lab</h4>
                        <p class="text-sm text-gray-600">Tampilkan semua komputer</p>
                    </div>
                </a>

                @foreach($labs as $labItem)
                    <a href="{{ route('admin.komputers.byLab', $labItem->id) }}"
                       class="block bg-white border rounded-lg shadow hover:shadow-md transition-all duration-200 {{ (isset($lab) && $lab && $lab->id == $labItem->id) ? 'border-indigo-500 ring-2 ring-indigo-300' : 'border-gray-200 hover:border-indigo-400' }}">
                        <div class="p-5">
                            <div class="flex justify-between items-center mb-3">
                                <h4 class="text-lg font-semibold {{ (isset($lab) && $lab && $lab->id == $labItem->id) ? 'text-indigo-700' : 'text-gray-700' }}">{{ $labItem->nama_lab }}</h4>
                                <i class="fas fa-desktop text-indigo-500"></i>
                            </div>
                            <p class="text-sm text-gray-600 flex items-center gap-2">
                                <i class="fas fa-map-marker-alt text-gray-400"></i>
                                {{ $labItem->lokasi ?? 'Lokasi tidak diketahui' }}
                            </p>
                            <p class="mt-2 text-sm font-medium text-gray-700">
                                {{ $labItem->komputers_count ?? 0 }} Komputer
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- FILTER / SEARCH -->
        <div class="bg-white shadow-sm rounded-lg p-6">

            <!--
                INI PERUBAHAN UTAMA:
                Action form akan dinamis. Jika $lab ada, search ke byLab. Jika tidak, search ke index.
            -->
            <form method="GET" action="{{ (isset($lab) && $lab) ? route('admin.komputers.byLab', $lab->id) : route('admin.komputers.index') }}" class="flex gap-2 mb-4">
                <div class="relative flex-1">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input name="search" value="{{ request('search') }}"
                           placeholder="Cari nomor komputer..."
                           class="pl-10 w-full rounded-md border border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm" />
                </div>
                <button type="submit"
                        class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 text-sm rounded-md inline-flex items-center gap-2">
                    <i class="fas fa-search"></i> Cari
                </button>
            </form>

            <!--
                INI PERBAIKANNYA:
                Sekarang $lab akan selalu ada jika Anda memfilter byLab,
                bahkan setelah Anda melakukan pencarian.
            -->
            @if(isset($lab) && $lab)
                <h3 class="text-lg font-semibold mb-4">
                    <i class="fas fa-building mr-2 text-indigo-500"></i>
                    Komputer di {{ $lab->nama_lab }}
                    <span class="ml-2 text-sm text-gray-600">
                        (Total: {{ $lab->komputers_count }} Unit)
                    </span>
                </h3>
            @else
                <h3 class="text-lg font-semibold mb-4">
                    <i class="fas fa-globe-americas mr-2 text-indigo-500"></i>
                    Menampilkan Semua Komputer
                </h3>
            @endif


            <!-- TABEL KOMPUTER -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                <i class="fas fa-barcode mr-1"></i> Nomor
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                <i class="fas fa-building mr-1"></i> Lab
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                <i class="fas fa-info-circle mr-1"></i> Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                <i class="fas fa-comment mr-1"></i> Keterangan
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                <i class="fas fa-cog mr-1"></i> Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($komputers as $komputer)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3 text-sm font-semibold text-gray-800">{{ $komputer->nomor_komputer }}</td>
                                <td class="px-6 py-3 text-sm text-gray-700">{{ $komputer->lab->nama_lab }}</td>
                                <td class="px-6 py-3">
                                    <span class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold rounded-full
                                        {{ $komputer->status === 'aktif' ? 'bg-green-100 text-green-800'
                                        : ($komputer->status === 'maintenance' ? 'bg-yellow-100 text-yellow-900'
                                        : 'bg-red-100 text-red-800') }}">
                                        <i class="fas {{ $komputer->status === 'aktif' ? 'fa-check-circle'
                                        : ($komputer->status === 'maintenance' ? 'fa-tools' : 'fa-ban') }}"></i>
                                        {{ ucfirst($komputer->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-sm text-gray-600">{{ $komputer->keterangan ?? '-' }}</td>
                                <td class="px-6 py-3">
                                    <div class="flex gap-2">
                                        <a href="{{ route('admin.komputers.show',$komputer) }}" class="text-blue-600 hover:text-blue-800 inline-flex items-center gap-1"><i class="fas fa-eye"></i> Detail</a>
                                        <a href="{{ route('admin.komputers.edit',$komputer) }}" class="text-indigo-600 hover:text-indigo-800 inline-flex items-center gap-1"><i class="fas fa-edit"></i> Edit</a>
                                        <button onclick="confirmDelete('delete-form-{{ $komputer->id }}','{{ $komputer->nomor_komputer }}')" class="text-red-600 hover:text-red-800 inline-flex items-center gap-1"><i class="fas fa-trash"></i> Hapus</button>
                                        <form id="delete-form-{{ $komputer->id }}" action="{{ route('admin.komputers.destroy',$komputer) }}" method="POST" style="display:none">@csrf @method('DELETE')</form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-4 text-center text-gray-500">Tidak ada data komputer.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <!-- Menjaga parameter pencarian saat berpindah halaman pagination -->
                <div class="mt-4">{{ $komputers->appends(request()->query())->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
