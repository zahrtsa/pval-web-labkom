<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-gray-800 inline-flex items-center gap-2">
            <i class="fas fa-edit"></i> Edit Jadwal Praktikum
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto mt-8 bg-white shadow-md rounded-lg p-6 border border-gray-100">
        <form method="POST" action="{{ route('admin.jadwals.update', $jadwal->id) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">Mata Kuliah</label>
                    <input type="text" name="mata_kuliah" value="{{ old('mata_kuliah', $jadwal->mata_kuliah) }}" 
                        class="w-full border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" required>
                </div>

                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">Kelas</label>
                    <input type="text" name="kelas" value="{{ old('kelas', $jadwal->kelas) }}"
                        class="w-full border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" required>
                </div>

                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">Dosen Pengampu</label>
                    <input type="text" name="dosen" value="{{ old('dosen', $jadwal->dosen) }}"
                        class="w-full border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" required>
                </div>

                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ $jadwal->tanggal->format('Y-m-d') }}"
                        class="w-full border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" required>
                </div>

                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">Jam Mulai</label>
                    <input type="time" name="jam_mulai" value="{{ $jadwal->jam_mulai->format('H:i') }}"
                        class="w-full border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" required>
                </div>

                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">Jam Selesai</label>
                    <input type="time" name="jam_selesai" value="{{ $jadwal->jam_selesai->format('H:i') }}"
                        class="w-full border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" required>
                </div>

                <div class="md:col-span-2">
                    <label class="block mb-1 text-sm font-medium text-gray-700">Lab</label>
                    <select name="lab_id" class="w-full border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" required>
                        @foreach($labs as $lab)
                            <option value="{{ $lab->id }}" {{ $jadwal->lab_id == $lab->id ? 'selected' : '' }}>
                                {{ $lab->nama_lab }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex justify-end mt-6">
                <button type="submit" 
                    class="inline-flex items-center gap-2 px-5 py-2 bg-indigo-500 hover:bg-indigo-600 text-white rounded-md font-semibold shadow-sm transition ease-in-out duration-200">
                    <i class="fas fa-save"></i> Update
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
