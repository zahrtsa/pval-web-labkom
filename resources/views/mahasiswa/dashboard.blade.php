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
            {{-- Total Penggunaan --}}
            <x-stat-card title="Total Penggunaan"
                :value="\App\Models\PenggunaanKomputer::where('mahasiswa_id', $mahasiswa->id)->count()"
                icon="desktop" color="indigo" />

            {{-- Sedang Aktif --}}
            <x-stat-card title="Sedang Aktif"
                :value="\App\Models\PenggunaanKomputer::active()->where('mahasiswa_id', $mahasiswa->id)->count()"
                icon="play-circle" color="green" />

            {{-- Praktikum Hari Ini --}}
            <x-stat-card title="Kelas Praktikum Hari Ini"
                :value="$jadwalHariIni->count()" icon="calendar-alt" color="yellow" />

            {{-- Durasi Total --}}
            @php
                $totalMenit = \App\Models\PenggunaanKomputer::where('mahasiswa_id', $mahasiswa->id)->sum('durasi_menit');
                $totalJam = floor($totalMenit / 60);
            @endphp
            <x-stat-card title="Total Waktu Pakai (Jam)" :value="$totalJam" icon="clock" color="purple" />
        </div>

        {{-- Jadwal Hari Ini --}}
        @if($jadwalHariIni->isNotEmpty())
            <div class="bg-white p-6 rounded-lg shadow border border-gray-100 space-y-6">
                <h3 class="text-lg font-semibold text-indigo-700 mb-3 flex items-center gap-2">
                    <i class="fas fa-book"></i> Jadwal Praktikum Hari Ini
                </h3>

                @foreach ($jadwalHariIni as $jadwal)
                    <div class="border border-gray-200 rounded p-4">
                        <div class="text-sm text-gray-700 grid md:grid-cols-2 gap-2">
                            <p>Mata Kuliah: <b>{{ $jadwal->mata_kuliah }}</b></p>
                            <p>Dosen: <b>{{ $jadwal->dosen }}</b></p>
                            <p>Kelas: <b>{{ $jadwal->kelas }}</b></p>
                            <p>Lab: <b>{{ $jadwal->lab->nama_lab ?? 'Tidak Diketahui' }}</b></p>
                            <p>Waktu: <b>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</b></p>
                        </div>

                        @if(!$penggunaanAktif)
                            <form method="POST" action="{{ route('mahasiswa.penggunaan.store') }}"
                                class="mt-4 flex flex-col sm:flex-row items-center gap-3">
                                @csrf
                                <input type="hidden" name="jenis_penggunaan" value="praktikum">
                                <input type="hidden" name="jadwal_praktikum_id" value="{{ $jadwal->id }}">
                                <select name="komputer_id" required
                                    class="border-gray-300 rounded-md focus:ring-indigo-400 focus:border-indigo-400 w-full sm:w-auto flex-1">
                                    <option value="">-- Pilih Komputer --</option>
                                    @foreach(\App\Models\Komputer::where('lab_id', $jadwal->lab_id)
                                        ->whereDoesntHave('penggunaanKomputers', fn($q) => $q->whereNull('waktu_selesai'))
                                        ->get() as $komp)
                                        <option value="{{ $komp->id }}">{{ $komp->nomor_komputer }}</option>
                                    @endforeach
                                </select>
                                <button type="submit"
                                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md flex items-center gap-2 transition">
                                    <i class="fas fa-play"></i> Mulai Praktikum
                                </button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-yellow-50 border border-yellow-100 rounded-lg shadow p-5 text-yellow-700 text-sm font-medium">
                Tidak ada jadwal praktikum untuk hari ini.
            </div>
        @endif

        {{-- Penggunaan Aktif --}}
        @if($penggunaanAktif)
            <div class="bg-green-50 border border-green-100 p-6 rounded-lg shadow flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-semibold text-green-800 mb-1 flex items-center gap-2">
                        <i class="fas fa-desktop"></i> Sedang Digunakan
                    </h3>
                    <p class="text-sm text-gray-700">
                        Komputer: <b>{{ $penggunaanAktif->komputer->nomor_komputer }}</b><br>
                        Mulai: {{ $penggunaanAktif->waktu_mulai->format('H:i') }}
                    </p>
                </div>
                <form method="POST" action="{{ route('mahasiswa.penggunaan.checkout', $penggunaanAktif->id) }}">
                    @csrf
                    @method('PUT')
                    <button type="submit"
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md inline-flex items-center gap-2">
                        <i class="fas fa-sign-out-alt"></i> Checkout
                    </button>
                </form>
            </div>
        @endif

        {{-- Grafik Mingguan --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <i class="fas fa-chart-bar text-indigo-600"></i>
                Aktivitas Penggunaan Komputer (7 Hari Terakhir)
            </h3>
            <div class="h-40">
                <canvas id="weeklyUsageChart"></canvas>
            </div>
        </div>

        {{-- Riwayat Penggunaan --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">
                <i class="fas fa-history mr-1"></i> Riwayat Penggunaan Terakhir
            </h3>

            <x-riwayat-table :riwayat="$riwayat" />
        </div>
    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('weeklyUsageChart');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($labels),
                datasets: [{
                    label: 'Total Penggunaan / Hari',
                    data: @json($dataPoints),
                    backgroundColor: '#6366f1',
                    borderRadius: 4,
                    hoverBackgroundColor: '#4338ca'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true }
                },
                plugins: { legend: { display: false } }
            }
        });
    </script>
</x-app-layout>
