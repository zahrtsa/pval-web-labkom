<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight inline-flex items-center gap-2">
            <i class="fas fa-user-graduate text-indigo-600"></i>
            Dashboard Mahasiswa
        </h2>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        {{-- Welcome --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-2xl font-bold text-gray-800 mb-2">
                Selamat Datang, {{ $mahasiswa->user->name ?? 'Mahasiswa' }} 👋
            </h3>
            <p class="text-gray-600 text-sm">
                Kelola aktivitas praktikum & penggunaan komputer di bawah ini.
            </p>
        </div>

        {{-- Statistik Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <x-stat-card title="Total Penggunaan"
                :value="\App\Models\PenggunaanKomputer::where('mahasiswa_id', $mahasiswa->id)->count()"
                icon="desktop" color="indigo" />

            <x-stat-card title="Sedang Aktif"
                :value="\App\Models\PenggunaanKomputer::where('mahasiswa_id', $mahasiswa->id)->whereNull('waktu_selesai')->count()"
                icon="play-circle" color="green" />

            <x-stat-card title="Total Praktikum Hari Ini"
                :value="$jadwalAktif ? 1 : 0" icon="calendar-alt" color="yellow" />

            <x-stat-card title="Total Waktu Pakai (Jam)" :value="$totalJam" icon="clock" color="purple" />
        </div>

        {{-- Praktikum Aktif / Mulai Sesi --}}
        <div class="bg-white p-6 rounded-lg shadow border border-gray-100 space-y-6">
            <h3 class="text-lg font-semibold text-indigo-700 mb-3 flex items-center gap-2">
                <i class="fas fa-book"></i> Praktikum / Penggunaan Komputer
            </h3>

            @if($penggunaanAktif)
                <div class="bg-green-50 border border-green-100 p-4 rounded-lg flex justify-between items-center">
                    <div>
                        <p>Komputer: <b>{{ $penggunaanAktif->komputer->nomor_komputer }}</b></p>
                        <p>Kegiatan: 
                            <b>
                                @if($penggunaanAktif->jadwalPraktikum)
                                    Praktikum {{ $penggunaanAktif->jadwalPraktikum->mata_kuliah }}
                                @else
                                    Mandiri ({{ $penggunaanAktif->alasan }})
                                @endif
                            </b>
                        </p>
                        <p>Mulai: {{ $penggunaanAktif->waktu_mulai->format('H:i') }}</p>
                    </div>
                    <form method="POST" action="{{ route('mahasiswa.penggunaan.checkout', $penggunaanAktif->id) }}">
                        @csrf
                        @method('PUT')
                        <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md flex items-center gap-2">
                            <i class="fas fa-sign-out-alt"></i> Checkout
                        </button>
                    </form>
                </div>
            @else
                <form method="POST" action="{{ route('mahasiswa.penggunaan.store') }}" class="space-y-4">
                    @csrf
                    {{-- Pilihan Praktikum --}}
                    @if($jadwalAktif)
                        <label class="flex items-center gap-2">
                            <input type="radio" name="jenis_penggunaan" value="praktikum" checked>
                            Ikut Praktikum: {{ $jadwalAktif->mata_kuliah }} ({{ $jadwalAktif->lab->nama_lab }})
                        </label>
                        <input type="hidden" name="jadwal_praktikum_id" value="{{ $jadwalAktif->id }}">
                    @endif

                    {{-- Pilihan Mandiri --}}
                    <label class="flex items-center gap-2">
                        <input type="radio" name="jenis_penggunaan" value="mandiri" @if(!$jadwalAktif) checked @endif>
                        Penggunaan Mandiri
                    </label>

                    {{-- Komputer --}}
                    <select name="komputer_id" required
                        class="border-gray-300 rounded-md w-full">
                        <option value="">-- Pilih Komputer --</option>
                        @foreach($jadwalAktif ? $komputerUntukJadwal : $availableKomputers as $kom)
                            <option value="{{ $kom->id }}">{{ $kom->nomor_komputer }} - {{ $kom->lab->nama_lab }}</option>
                        @endforeach
                    </select>

                    {{-- Alasan Mandiri --}}
                    <div id="alasan-mandiri" style="display: none;">
                        <label>Alasan Mandiri:</label>
                        <input type="text" name="alasan" placeholder="Contoh: Mengerjakan tugas"
                            class="border-gray-300 rounded-md w-full">
                    </div>

                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md">
                        Mulai Sesi
                    </button>
                </form>
            @endif
        </div>

        {{-- Riwayat Terakhir --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">
                <i class="fas fa-history mr-1"></i> Riwayat Penggunaan
            </h3>
            <x-riwayat-table :riwayat="$riwayat" />
        </div>
    </div>

    {{-- Script Alasan Mandiri --}}
    <script>
        const radios = document.querySelectorAll('input[name="jenis_penggunaan"]');
        const alasanMandiri = document.getElementById('alasan-mandiri');

        radios.forEach(radio => {
            radio.addEventListener('change', () => {
                alasanMandiri.style.display = radio.value === 'mandiri' ? 'block' : 'none';
            });
        });

        document.addEventListener('DOMContentLoaded', () => {
            const checkedRadio = document.querySelector('input[name="jenis_penggunaan"]:checked');
            if(checkedRadio && checkedRadio.value === 'mandiri') {
                alasanMandiri.style.display = 'block';
            }
        });
    </script>
</x-app-layout>