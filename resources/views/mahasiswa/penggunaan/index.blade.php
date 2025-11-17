<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Penggunaan Komputer Lab') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Alert --}}
            @foreach (['success', 'error', 'warning'] as $msg)
                @if(session($msg))
                    <div class="p-4 rounded-lg border-l-4
                        @if($msg==='success') border-green-500 bg-green-50 text-green-700
                        @elseif($msg==='error') border-red-500 bg-red-50 text-red-700
                        @elseif($msg==='warning') border-yellow-500 bg-yellow-50 text-yellow-700
                        @endif shadow-sm">
                        <p class="font-semibold capitalize">{{ $msg }}</p>
                        <p>{{ session($msg) }}</p>
                    </div>
                @endif
            @endforeach

            {{-- Sesi Aktif --}}
            @if($penggunaanAktif)
                <div class="bg-white rounded-xl shadow-md p-6 border border-gray-200 space-y-4">
                    <h3 class="text-2xl font-bold text-gray-900">Sesi Sedang Berlangsung</h3>
                    <p class="text-gray-600">Anda sedang menggunakan komputer.</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-gray-50 p-4 rounded-lg border border-gray-100">
                        <div>
                            <span class="text-gray-500">Komputer</span>
                            <p class="font-semibold text-gray-800">{{ $penggunaanAktif->komputer->nomor_komputer }} ({{ $penggunaanAktif->komputer->lab->nama_lab }})</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Waktu Mulai</span>
                            <p class="font-semibold text-gray-800">{{ $penggunaanAktif->waktu_mulai->format('H:i') }} WIB</p>
                        </div>
                        <div class="sm:col-span-2">
                            <span class="text-gray-500">Kegiatan</span>
                            <p class="font-semibold text-gray-800">
                                @if($penggunaanAktif->jadwalPraktikum)
                                    Praktikum {{ $penggunaanAktif->jadwalPraktikum->mata_kuliah }}
                                @else
                                    Mandiri ({{ $penggunaanAktif->alasan }})
                                @endif
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('mahasiswa.penggunaan.checkout', $penggunaanAktif->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="w-full mt-4 bg-red-500 hover:bg-red-600 text-white font-semibold py-3 rounded-lg shadow transition transform hover:scale-105">
                            Akhiri Sesi (Checkout)
                        </button>
                    </form>
                </div>

            {{-- Form Pilihan Praktikum / Mandiri --}}
            @else
                <div class="bg-white rounded-xl shadow-md p-6 border border-gray-200 space-y-4">
                    <h3 class="text-2xl font-bold text-gray-900">Mulai Sesi Komputer</h3>
                    <form action="{{ route('mahasiswa.penggunaan.store') }}" method="POST" class="space-y-4">
                        @csrf

                        {{-- Pilihan Praktikum --}}
                        @if($jadwalSekarang)
                            <div>
                                <label class="flex items-center">
                                    <input type="radio" name="jenis_penggunaan" value="praktikum" checked class="mr-2">
                                    Ikut Praktikum: {{ $jadwalSekarang->mata_kuliah }} ({{ $jadwalSekarang->lab->nama_lab }})
                                </label>
                                <input type="hidden" name="jadwal_praktikum_id" value="{{ $jadwalSekarang->id }}">
                            </div>
                        @endif

                        {{-- Pilihan Mandiri --}}
                        <div>
                            <label class="flex items-center">
                                <input type="radio" name="jenis_penggunaan" value="mandiri" @if(!$jadwalSekarang) checked @endif class="mr-2">
                                Penggunaan Mandiri
                            </label>
                        </div>

                        {{-- Komputer --}}
                        <div>
                            <label>Pilih Komputer</label>
                            <select name="komputer_id" required class="block w-full border-gray-300 rounded-md shadow-sm">
                                @foreach(($jadwalSekarang ? $komputerUntukJadwal : $availableKomputers) as $kom)
                                    <option value="{{ $kom->id }}">
                                        {{ $kom->nomor_komputer }} - {{ $kom->lab->nama_lab }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Alasan Mandiri --}}
                        <div id="alasan-mandiri" style="display: none;">
                            <label>Alasan Mandiri:</label>
                            <input type="text" name="alasan" value="{{ old('alasan') }}" class="block w-full border-gray-300 rounded-md shadow-sm" placeholder="Contoh: Mengerjakan tugas">
                        </div>

                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg shadow transition transform hover:scale-105">
                            Mulai Sesi
                        </button>
                    </form>
                </div>
            @endif

            {{-- Riwayat --}}
            <div class="bg-white rounded-xl shadow-md p-6 border border-gray-200 space-y-4">
                <h3 class="text-2xl font-bold text-gray-900">Riwayat Penggunaan Komputer</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-4 py-2 text-left text-gray-600">Kegiatan</th>
                            <th class="px-4 py-2 text-left text-gray-600">Komputer</th>
                            <th class="px-4 py-2 text-left text-gray-600">Waktu Mulai</th>
                            <th class="px-4 py-2 text-left text-gray-600">Waktu Selesai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($riwayat as $r)
                            <tr>
                                <td class="px-4 py-2">
                                    @if($r->jadwalPraktikum)
                                        Praktikum {{ $r->jadwalPraktikum->mata_kuliah }}
                                    @else
                                        Mandiri ({{ $r->alasan }})
                                    @endif
                                </td>
                                <td class="px-4 py-2">{{ $r->komputer->nomor_komputer }} - {{ $r->komputer->lab->nama_lab }}</td>
                                <td class="px-4 py-2">{{ $r->waktu_mulai->format('H:i') }}</td>
                                <td class="px-4 py-2">{{ $r->waktu_selesai ? $r->waktu_selesai->format('H:i') : '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-2 text-center text-gray-500">Belum ada riwayat penggunaan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const radios = document.querySelectorAll('input[name="jenis_penggunaan"]');
        const alasanMandiri = document.getElementById('alasan-mandiri');

        radios.forEach(radio => {
            radio.addEventListener('change', () => {
                if(radio.value === 'mandiri') {
                    alasanMandiri.style.display = 'block';
                } else {
                    alasanMandiri.style.display = 'none';
                }
            });
        });

        // Tampilkan alasan jika sebelumnya dipilih Mandiri
        document.addEventListener('DOMContentLoaded', () => {
            const checkedRadio = document.querySelector('input[name="jenis_penggunaan"]:checked');
            if(checkedRadio && checkedRadio.value === 'mandiri') {
                alasanMandiri.style.display = 'block';
            }
        });
    </script>
</x-app-layout>