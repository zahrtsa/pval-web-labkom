<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight inline-flex items-center gap-2">
                <i class="fas fa-tachometer-alt text-indigo-600"></i>
                Dashboard Admin
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-6">Selamat Datang, Admin!</h3>

                    <!-- Cards Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                        <!-- Mahasiswa -->
                        <a href="{{ route('admin.mahasiswas.index') }}" 
                           class="group bg-blue-50 border border-blue-100 hover:bg-blue-100 transition rounded-xl shadow p-6 flex flex-col justify-between">
                            <div class="flex items-center justify-between">
                                <div class="bg-blue-200 p-3 rounded-full">
                                    <i class="fas fa-user-graduate text-blue-700 text-2xl"></i>
                                </div>
                                <span class="text-sm text-blue-700 font-bold">Mahasiswa</span>
                            </div>
                            <div class="mt-4">
                                <h4 class="text-3xl font-bold text-blue-800">{{ \App\Models\Mahasiswa::count() }}</h4>
                                <p class="text-sm text-blue-700 mt-1">Total Mahasiswa Terdaftar</p>
                            </div>
                            <div class="mt-3 flex justify-end">
                                <span class="text-blue-600 group-hover:text-blue-800 text-sm font-semibold">
                                    Kelola Data →
                                </span>
                            </div>
                        </a>

                        <!-- Laboratorium -->
                        <a href="{{ route('admin.labs.index') }}" 
                           class="group bg-green-50 border border-green-100 hover:bg-green-100 transition rounded-xl shadow p-6 flex flex-col justify-between">
                            <div class="flex items-center justify-between">
                                <div class="bg-green-200 p-3 rounded-full">
                                    <i class="fas fa-flask text-green-700 text-2xl"></i>
                                </div>
                                <span class="text-sm text-green-700 font-bold">Laboratorium</span>
                            </div>
                            <div class="mt-4">
                                <h4 class="text-3xl font-bold text-green-800">{{ \App\Models\Lab::count() }}</h4>
                                <p class="text-sm text-green-700 mt-1">Jumlah Lab Aktif</p>
                            </div>
                            <div class="mt-3 flex justify-end">
                                <span class="text-green-600 group-hover:text-green-800 text-sm font-semibold">
                                    Kelola Lab →
                                </span>
                            </div>
                        </a>

                        <!-- Komputer -->
                        <a href="{{ route('admin.komputers.index') }}" 
                           class="group bg-purple-50 border border-purple-100 hover:bg-purple-100 transition rounded-xl shadow p-6 flex flex-col justify-between">
                            <div class="flex items-center justify-between">
                                <div class="bg-purple-200 p-3 rounded-full">
                                    <i class="fas fa-desktop text-purple-700 text-2xl"></i>
                                </div>
                                <span class="text-sm text-purple-700 font-bold">Komputer</span>
                            </div>
                            <div class="mt-4">
                                <h4 class="text-3xl font-bold text-purple-800">{{ \App\Models\Komputer::count() }}</h4>
                                <p class="text-sm text-purple-700 mt-1">Total Unit Komputer</p>
                            </div>
                            <div class="mt-3 flex justify-end">
                                <span class="text-purple-600 group-hover:text-purple-800 text-sm font-semibold">
                                    Lihat Data →
                                </span>
                            </div>
                        </a>

                        <!-- Jadwal Praktikum -->
                        <a href="{{ route('admin.jadwals.index') }}" 
                           class="group bg-yellow-50 border border-yellow-100 hover:bg-yellow-100 transition rounded-xl shadow p-6 flex flex-col justify-between">
                            <div class="flex items-center justify-between">
                                <div class="bg-yellow-200 p-3 rounded-full">
                                    <i class="fas fa-calendar-alt text-yellow-700 text-2xl"></i>
                                </div>
                                <span class="text-sm text-yellow-700 font-bold">Jadwal Praktikum</span>
                            </div>
                            <div class="mt-4">
                                <h4 class="text-3xl font-bold text-yellow-800">{{ \App\Models\JadwalPraktikum::count() }}</h4>
                                <p class="text-sm text-yellow-700 mt-1">Jadwal Aktif Saat Ini</p>
                            </div>
                            <div class="mt-3 flex justify-end">
                                <span class="text-yellow-600 group-hover:text-yellow-800 text-sm font-semibold">
                                    Kelola Jadwal →
                                </span>
                            </div>
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
