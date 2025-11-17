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
use Illuminate\Validation\Rule;

class PenggunaanKomputerController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        // 1. Cek sesi aktif terbaru
        $penggunaanAktif = PenggunaanKomputer::with(['komputer.lab', 'jadwalPraktikum'])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->whereNull('waktu_selesai')
            ->latest('waktu_mulai')
            ->first();

        $jadwalSekarang = null;
        $komputerUntukJadwal = collect();
        $availableKomputers = collect();
        $labs = collect();

        if (!$penggunaanAktif) {
            $now = now();

            // 2. Cari jadwal praktikum "aktif sekarang" (hanya berdasarkan tanggal & jam)
            $jadwalSekarang = JadwalPraktikum::with('lab')
                ->whereDate('tanggal', $now->toDateString())
                ->whereTime('jam_mulai', '<=', $now->format('H:i:s'))
                ->whereTime('jam_selesai', '>=', $now->format('H:i:s'))
                ->first();

            if ($jadwalSekarang) {
                // 3a. Ambil komputer untuk jadwal praktikum
                $komputerUntukJadwal = Komputer::where('lab_id', $jadwalSekarang->lab_id)
                    ->where('status', 'aktif')
                    ->whereDoesntHave('penggunaanKomputers', fn($q) => $q->whereNull('waktu_selesai'))
                    ->orderByRaw('CAST(nomor_komputer AS UNSIGNED), nomor_komputer')
                    ->get();
            }

            // 3b. Ambil lab & komputer untuk Mandiri (lab fleksibel)
            $labs = Lab::orderBy('nama_lab')->get();
            $availableKomputers = Komputer::with('lab')
                ->where('status', 'aktif')
                ->whereDoesntHave('penggunaanKomputers', fn($q) => $q->whereNull('waktu_selesai'))
                ->orderBy('lab_id')->orderByRaw('CAST(nomor_komputer AS UNSIGNED), nomor_komputer')
                ->get();
        }

        // 4. Ambil riwayat 10 sesi terakhir
        $riwayat = PenggunaanKomputer::with(['komputer.lab', 'jadwalPraktikum'])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest('waktu_mulai')
            ->take(10)
            ->get();

        return view('mahasiswa.penggunaan.index', compact(
            'mahasiswa', 
            'penggunaanAktif', 
            'jadwalSekarang', 
            'komputerUntukJadwal', 
            'labs',
            'availableKomputers',
            'riwayat'
        ));
    }

    public function store(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $request->merge(['mahasiswa_id' => $mahasiswa->id]);

        $messages = [
            'jenis_penggunaan.required' => 'Jenis penggunaan harus dipilih.',
            'komputer_id.required'      => 'Komputer harus dipilih.',
            'komputer_id.unique'        => 'Komputer ini baru saja dipakai oleh orang lain. Silakan pilih komputer lain.',
            'mahasiswa_id.unique'       => 'Anda sudah tercatat menggunakan komputer lain. Selesaikan sesi sebelumnya.',
            'alasan.required_if'        => 'Alasan harus diisi jika Anda memilih penggunaan mandiri.',
        ];

        $request->validate([
            'jenis_penggunaan' => 'required|in:praktikum,mandiri',
            'komputer_id' => [
                'required',
                'exists:komputers,id',
                Rule::unique('penggunaan_komputers')->whereNull('waktu_selesai'),
            ],
            'mahasiswa_id' => [
                Rule::unique('penggunaan_komputers')->whereNull('waktu_selesai'),
            ],
            'jadwal_praktikum_id' => 'nullable|exists:jadwal_praktikums,id',
            'alasan' => 'required_if:jenis_penggunaan,mandiri|nullable|string|max:255',
        ], $messages);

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
        $mahasiswa = Auth::user()->mahasiswa;
        $penggunaan = PenggunaanKomputer::where('id', $id)
                                        ->where('mahasiswa_id', $mahasiswa->id)
                                        ->firstOrFail();

        if ($penggunaan->waktu_selesai) {
            return redirect()->route('mahasiswa.penggunaan.index')->with('warning', 'Sesi ini sudah diakhiri sebelumnya.');
        }

        $penggunaan->update([
            'waktu_selesai' => now(),
            'durasi_menit' => Carbon::parse($penggunaan->waktu_mulai)->diffInMinutes(now()),
        ]);

        return redirect()->route('mahasiswa.penggunaan.index')->with('success', 'Sesi penggunaan komputer telah diakhiri.');
    }

    public function destroy($id)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $penggunaan = PenggunaanKomputer::where('id', $id)
                                        ->where('mahasiswa_id', $mahasiswa->id)
                                        ->firstOrFail();

        if (is_null($penggunaan->waktu_selesai)) {
            return back()->with('error', 'Tidak dapat menghapus sesi yang masih aktif.');
        }

        $penggunaan->delete();
        return back()->with('success', 'Data riwayat penggunaan komputer dihapus.');
    }
}
