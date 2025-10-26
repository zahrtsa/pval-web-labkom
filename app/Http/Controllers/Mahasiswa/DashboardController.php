<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\PenggunaanKomputer;
use App\Models\JadwalPraktikum;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
   public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        // Penggunaan aktif (praktikum atau mandiri)
        $penggunaanAktif = PenggunaanKomputer::with('komputer')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->whereNull('waktu_selesai')
            ->first();

        // Jadwal Hari Ini Saja
        $jadwalHariIni = JadwalPraktikum::where('kelas', $mahasiswa->kelas ?? null)
            ->whereDate('tanggal', today())
            ->orderBy('jam_mulai')
            ->get();

        // Total penggunaan & durasi
        $totalMenit = PenggunaanKomputer::where('mahasiswa_id', $mahasiswa->id)->sum('durasi_menit');
        $totalJam = floor($totalMenit / 60); // jam total dipakai mahasiswa

        // Total praktikum hari ini
        $totalPraktikumHariIni = $jadwalHariIni->count();

        // Riwayat terakhir
        $riwayat = PenggunaanKomputer::with('komputer', 'jadwalPraktikum')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest()
            ->take(10)
            ->get();

        // Statistik mingguan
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
            'jadwalHariIni',
            'riwayat',
            'labels',
            'dataPoints',
            'totalJam',
            'totalPraktikumHariIni'
        ));
    }

}
