<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <i class="fas fa-edit mr-2"></i>
            {{ __('Edit Data Komputer') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.komputers.update', $komputer) }}">
                        @csrf
                        @method('PUT')

                        <!-- Lab -->
                        <div class="mb-4">
                            <label for="lab_id" class="block text-sm font-medium text-gray-700">
                                <i class="fas fa-building mr-1"></i>
                                Laboratorium <span class="text-red-500">*</span>
                            </label>
                            <select name="lab_id" id="lab_id" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('lab_id') border-red-500 @enderror">
                                <option value="">-- Pilih Laboratorium --</option>
                                @foreach($labs as $lab)
                                    <option value="{{ $lab->id }}" {{ $komputer->lab_id == $lab->id ? 'selected' : '' }}>
                                        {{ $lab->nama_lab }}
                                    </option>
                                @endforeach
                            </select>
                            @error('lab_id')
                                <p class="mt-1 text-sm text-red-600">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Nomor Komputer -->
                        <div class="mb-4">
                            <label for="nomor_komputer" class="block text-sm font-medium text-gray-700">
                                <i class="fas fa-barcode mr-1"></i>
                                Nomor Komputer <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="nomor_komputer" id="nomor_komputer"
                                   value="{{ old('nomor_komputer', $komputer->nomor_komputer) }}" required
                                   placeholder="Contoh: PC-01"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('nomor_komputer') border-red-500 @enderror">
                            @error('nomor_komputer')
                                <p class="mt-1 text-sm text-red-600">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <label for="status" class="block text-sm font-medium text-gray-700">
                                <i class="fas fa-info-circle mr-1"></i>
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select name="status" id="status" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="aktif" {{ $komputer->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="maintenance" {{ $komputer->status === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                <option value="nonaktif" {{ $komputer->status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>

                        <!-- Keterangan -->
                        <div class="mb-4">
                            <label for="keterangan" class="block text-sm font-medium text-gray-700">
                                <i class="fas fa-comment mr-1"></i>
                                Keterangan
                            </label>
                            <textarea name="keterangan" id="keterangan" rows="3"
                                      placeholder="Contoh: Komputer digunakan untuk praktikum jaringan"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('keterangan', $komputer->keterangan) }}</textarea>
                            @error('keterangan')
                                <p class="mt-1 text-sm text-red-600">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex items-center justify-end gap-4 mt-6">
                            <a href="{{ route('admin.komputers.index') }}"
                               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded inline-flex items-center gap-2">
                                <i class="fas fa-arrow-left"></i>
                                Kembali
                            </a>
                            <button type="submit"
                                    class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded inline-flex items-center gap-2">
                                <i class="fas fa-save"></i>
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
