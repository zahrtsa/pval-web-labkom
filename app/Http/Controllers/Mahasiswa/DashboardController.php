<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\PenggunaanKomputer;
use App\Models\JadwalPraktikum;
use App\Models\Komputer;
use App\Models\Lab;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        // 1. Penggunaan aktif (praktikum atau mandiri)
        $penggunaanAktif = PenggunaanKomputer::with('komputer', 'jadwalPraktikum')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->whereNull('waktu_selesai')
            ->first();

        $now = now();

        // 2. Jadwal praktikum aktif sekarang (hanya jam & tanggal sesuai)
        $jadwalAktif = JadwalPraktikum::with('lab')
            ->where('kelas', $mahasiswa->kelas ?? null)
            ->whereDate('tanggal', $now->toDateString())
            ->whereTime('jam_mulai', '<=', $now->format('H:i:s'))
            ->whereTime('jam_selesai', '>=', $now->format('H:i:s'))
            ->first();

        // 3. Komputer tersedia
        $komputerUntukJadwal = collect();
        $availableKomputers = collect();
        $labs = Lab::orderBy('nama_lab')->get();

        if ($jadwalAktif) {
            $komputerUntukJadwal = Komputer::where('lab_id', $jadwalAktif->lab_id)
                ->where('status', 'aktif')
                ->whereDoesntHave('penggunaanKomputers', fn($q) => $q->whereNull('waktu_selesai'))
                ->orderByRaw('CAST(nomor_komputer AS UNSIGNED), nomor_komputer')
                ->get();
        }

        // Komputer mandiri (lab fleksibel)
        $availableKomputers = Komputer::where('status', 'aktif')
            ->whereDoesntHave('penggunaanKomputers', fn($q) => $q->whereNull('waktu_selesai'))
            ->orderBy('lab_id')
            ->orderByRaw('CAST(nomor_komputer AS UNSIGNED), nomor_komputer')
            ->get();

        // 4. Total penggunaan & durasi
        $totalMenit = PenggunaanKomputer::where('mahasiswa_id', $mahasiswa->id)->sum('durasi_menit');
        $totalJam = floor($totalMenit / 60);

        // 5. Riwayat 10 terakhir
        $riwayat = PenggunaanKomputer::with('komputer', 'jadwalPraktikum')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest('waktu_mulai')
            ->take(10)
            ->get();

        // 6. Statistik mingguan
        $usageWeekly = PenggunaanKomputer::selectRaw('DATE(waktu_mulai) as tanggal, COUNT(*) as total')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->whereBetween('waktu_mulai', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        $labels = collect(range(6, 0))->map(fn($i) => now()->subDays($i)->format('d M'));
        $dataPoints = collect(range(6, 0))->map(fn($i) => $usageWeekly[now()->subDays($i)->format('Y-m-d')] ?? 0);

        return view('mahasiswa.dashboard', compact(
            'mahasiswa',
            'penggunaanAktif',
            'jadwalAktif',
            'komputerUntukJadwal',
            'availableKomputers',
            'labs',
            'riwayat',
            'labels',
            'dataPoints',
            'totalJam'
        ));
    }
}
