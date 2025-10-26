<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <i class="fas fa-plus-circle mr-2"></i>
            {{ __('Tambah Laboratorium') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.labs.store') }}">
                        @csrf

                        <!-- Kode Lab -->
                        <div class="mb-4">
                            <label for="kode_lab" class="block text-sm font-medium text-gray-700">
                                <i class="fas fa-barcode mr-1"></i>
                                Kode Lab <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="kode_lab" id="kode_lab" value="{{ old('kode_lab') }}" required
                                   placeholder="Contoh: LAB01"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('kode_lab') border-red-500 @enderror">
                            @error('kode_lab')
                                <p class="mt-1 text-sm text-red-600">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Nama Lab -->
                        <div class="mb-4">
                            <label for="nama_lab" class="block text-sm font-medium text-gray-700">
                                <i class="fas fa-building mr-1"></i>
                                Nama Laboratorium <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="nama_lab" id="nama_lab" value="{{ old('nama_lab') }}" required
                                   placeholder="Contoh: Laboratorium Komputer 1"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('nama_lab') border-red-500 @enderror">
                            @error('nama_lab')
                                <p class="mt-1 text-sm text-red-600">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Lokasi -->
                        <div class="mb-4">
                            <label for="lokasi" class="block text-sm font-medium text-gray-700">
                                <i class="fas fa-map-marker-alt mr-1"></i>
                                Lokasi
                            </label>
                            <input type="text" name="lokasi" id="lokasi" value="{{ old('lokasi') }}"
                                   placeholder="Contoh: Gedung A Lantai 2"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('lokasi') border-red-500 @enderror">
                            @error('lokasi')
                                <p class="mt-1 text-sm text-red-600">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="flex items-center justify-end gap-4 mt-6">
                            <a href="{{ route('admin.labs.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded inline-flex items-center gap-2">
                                <i class="fas fa-arrow-left"></i>
                                Batal
                            </a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded inline-flex items-center gap-2">
                                <i class="fas fa-save"></i>
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
