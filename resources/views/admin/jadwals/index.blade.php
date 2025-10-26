<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-calendar-alt mr-2"></i>
                {{ __('Data Jadwal Praktikum') }}
            </h2>

            <a href="{{ route('admin.jadwals.create') }}" 
                class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded inline-flex items-center gap-2">
                <i class="fas fa-plus"></i>
                Tambah Jadwal
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <!-- Search Form -->
                    <div class="mb-4">
                        <form method="GET" action="{{ route('admin.jadwals.index') }}" class="flex gap-2">
                            <div class="flex-1 relative">
                                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="text" name="search"
                                       placeholder="Cari Mata Kuliah, Kelas, Dosen, atau Lab..."
                                       value="{{ request('search') }}"
                                       class="pl-10 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <button type="submit"
                                class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md inline-flex items-center gap-2">
                                <i class="fas fa-search"></i>
                                Cari
                            </button>
                            @if(request('search'))
                                <a href="{{ route('admin.jadwals.index') }}"
                                   class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md inline-flex items-center gap-2">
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
                                        <i class="far fa-calendar mr-1"></i> Tanggal
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-book mr-1"></i> Mata Kuliah
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-users mr-1"></i> Kelas
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-user-tie mr-1"></i> Dosen
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-building mr-1"></i> Lab
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-clock mr-1"></i> Waktu
                                    </th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-cog mr-1"></i> Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($jadwals as $jadwal)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 text-sm text-gray-800">
                                            {{ $jadwal->tanggal->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4 text-sm font-semibold text-gray-800">
                                            {{ $jadwal->mata_kuliah }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ $jadwal->kelas }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ $jadwal->dosen }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-800">
                                            {{ $jadwal->lab->nama_lab ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-700">
                                            {{ $jadwal->waktu_praktikum }}
                                        </td>
                                        <td class="px-6 py-4 text-center text-sm">
                                            <div class="flex justify-center gap-3">
                                                <a href="{{ route('admin.jadwals.edit', $jadwal) }}"
                                                    class="text-indigo-600 hover:text-indigo-800" 
                                                    title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                <button type="button"
                                                        onclick="confirmDelete('delete-form-{{ $jadwal->id }}', '{{ $jadwal->mata_kuliah }}', 'Jadwal')"
                                                        class="text-red-600 hover:text-red-800" 
                                                        title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>

                                                <!-- Hidden Form -->
                                                <form id="delete-form-{{ $jadwal->id }}" 
                                                      action="{{ route('admin.jadwals.destroy', $jadwal) }}" 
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
                                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                            <i class="fas fa-inbox text-4xl mb-2 text-gray-300 block"></i>
                                            <p>Tidak ada data jadwal praktikum.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $jadwals->appends(['search' => request('search')])->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
