<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight"><i class="fas fa-plus mr-2"></i> Tambah Komputer</h2>
    </x-slot>

    <div class="py-12 max-w-3xl mx-auto">
        <div class="bg-white p-6 rounded shadow">
            <form action="{{ route('admin.komputers.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700"><i class="fas fa-building mr-1"></i> Pilih Lab</label>
                    <select name="lab_id" required class="mt-1 block w-full border-gray-300 rounded-md">
                        <option value="">-- Pilih Lab --</option>
                        @foreach($labs as $lab)
                            <option value="{{ $lab->id }}" {{ old('lab_id')==$lab->id?'selected':'' }}>{{ $lab->nama_lab }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700"><i class="fas fa-barcode mr-1"></i> Nomor Komputer</label>
                    <input name="nomor_komputer" value="{{ old('nomor_komputer') }}" required class="mt-1 w-full border-gray-300 rounded-md"/>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700"><i class="fas fa-info-circle mr-1"></i> Status</label>
                    <select name="status" class="mt-1 w-full border-gray-300 rounded-md" required>
                        <option value="aktif">Aktif</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700"><i class="fas fa-comment mr-1"></i> Keterangan</label>
                    <textarea name="keterangan" rows="3" class="mt-1 w-full border-gray-300 rounded-md">{{ old('keterangan') }}</textarea>
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.komputers.index') }}" class="bg-gray-300 px-4 py-2 rounded text-gray-800"><i class="fas fa-arrow-left mr-1"></i> Batal</a>
                    <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded"><i class="fas fa-save mr-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
