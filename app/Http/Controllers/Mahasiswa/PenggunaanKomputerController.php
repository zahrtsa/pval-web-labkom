<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\PenggunaanKomputer;
use App\Models\Komputer;
use App\Models\JadwalPraktikum;
use App\Models\Lab;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class PenggunaanKomputerController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        $penggunaanAktif = PenggunaanKomputer::with(['komputer', 'jadwalPraktikum'])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->whereNull('waktu_selesai')
            ->first();

        $jadwalHariIni = JadwalPraktikum::with('lab')
            ->when($mahasiswa->kelas, fn($q) => $q->where('kelas', $mahasiswa->kelas))
            ->whereRaw('DATE(tanggal) = CURDATE()')
            ->orderBy('jam_mulai')
            ->get();

        $labs = Lab::orderBy('nama_lab')->get();
        // Komputer yang kosong (belum ada penggunaan aktif)
        $availableKomputers = Komputer::with('lab')
            ->whereDoesntHave('penggunaanKomputers', fn($q) => $q->whereNull('waktu_selesai'))
            ->orderBy('lab_id')->orderBy('nomor_komputer')
            ->get();

        $riwayat = PenggunaanKomputer::with(['komputer', 'jadwalPraktikum'])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest()->take(10)->get();

        return view('mahasiswa.penggunaan.index', compact(
            'mahasiswa', 'penggunaanAktif', 'jadwalHariIni', 'labs', 'availableKomputers', 'riwayat'
        ));
    }

    public function getLab($jadwalId)
    {
        $jadwal = JadwalPraktikum::with('lab')->findOrFail($jadwalId);
        $lab = $jadwal->lab;

        $komputers = Komputer::where('lab_id', $lab->id)
            ->whereDoesntHave('penggunaanKomputers', fn($q) => $q->whereNull('waktu_selesai'))
            ->get(['id', 'nomor_komputer']);

        return response()->json([
            'lab' => $lab,
            'komputers' => $komputers,
        ]);
    }

    public function store(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;

        $request->validate([
            'jenis_penggunaan' => 'required|in:praktikum,mandiri',
            'komputer_id' => 'required|exists:komputers,id',
            'jadwal_praktikum_id' => 'nullable|exists:jadwal_praktikums,id',
            'alasan' => 'required_if:jenis_penggunaan,mandiri|nullable|string|max:255',
        ]);

        PenggunaanKomputer::create([
            'komputer_id' => $request->komputer_id,
            'mahasiswa_id' => $mahasiswa->id,
            'jadwal_praktikum_id' => $request->jenis_penggunaan === 'praktikum' ? $request->jadwal_praktikum_id : null,
            'jenis_penggunaan' => $request->jenis_penggunaan,
            'alasan' => $request->jenis_penggunaan === 'mandiri' ? $request->alasan : null,
            'waktu_mulai' => now(),
        ]);

        return redirect()->route('mahasiswa.penggunaan.index')->with('success', 'Penggunaan komputer berhasil dimulai!');
    }

    public function checkout($id)
    {
        $penggunaan = PenggunaanKomputer::findOrFail($id);

        if ($penggunaan->waktu_selesai) {
            return redirect()->route('mahasiswa.penggunaan.index')->with('warning', 'Sesi sudah diakhiri.');
        }

        $penggunaan->update([
            'waktu_selesai' => now(),
            'durasi_menit' => Carbon::parse($penggunaan->waktu_mulai)->diffInMinutes(now()),
        ]);

        return redirect()->route('mahasiswa.penggunaan.index')->with('success', 'Sesi penggunaan komputer telah diakhiri.');
    }

    public function destroy($id)
    {
        $penggunaan = PenggunaanKomputer::findOrFail($id);
        $penggunaan->delete();
        return back()->with('success', 'Data penggunaan komputer dihapus.');
    }
}
