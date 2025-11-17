<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JadwalPraktikum;
use App\Models\Lab;
// use Illuminate\Validation\Rule; // Kita tidak pakai Rule di file ini

class JadwalPraktikumController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $jadwals = JadwalPraktikum::with('lab')
            ->when($search, function ($query, $search) {
                $query->where('mata_kuliah', 'like', "%{$search}%")
                    ->orWhere('kelas', 'like', "%{$search}%")
                    ->orWhere('dosen', 'like', "%{$search}%")
                    ->orWhereHas('lab', function ($q) use ($search) {
                        $q->where('nama_lab', 'like', "%{$search}%");
                    });
            })
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_mulai', 'asc')
            ->paginate(10);

        return view('admin.jadwals.index', compact('jadwals', 'search'));
    }


    public function create()
    {
        // Ganti 'active()' dengan 'get()' jika Anda tidak punya scope 'active'
        $labs = Lab::orderBy('nama_lab')->get();
        return view('admin.jadwals.create', compact('labs'));
    }

    public function store(Request $request)
    {
        // Pesan error kustom untuk 'store'
        $messages = [
            'lab_id.required'       => 'Lab harus dipilih.',
            'mata_kuliah.required'  => 'Mata kuliah tidak boleh kosong.',
            'mata_kuliah.regex'     => 'Mata kuliah hanya boleh berisi huruf, angka, spasi, dan (-).',
            'kelas.required'        => 'Kelas tidak boleh kosong.',
            'kelas.regex'           => 'Kelas hanya boleh berisi huruf, angka, spasi, dan (-).',
            'dosen.required'        => 'Nama dosen tidak boleh kosong.',
            'dosen.regex'           => 'Nama dosen hanya boleh berisi huruf, spasi, titik (.), dan koma (,).',
            'tanggal.required'      => 'Tanggal harus diisi.',
            'tanggal.date'          => 'Format tanggal tidak valid.',
            'jam_mulai.required'    => 'Jam mulai harus diisi.',
            'jam_mulai.date_format' => 'Format jam mulai harus HH:MM (contoh: 09:00).',
            'jam_selesai.required'  => 'Jam selesai harus diisi.',
            'jam_selesai.date_format' => 'Format jam selesai harus HH:MM (contoh: 12:00).',
            'jam_selesai.after'     => 'Jam selesai harus setelah jam mulai.',
        ];

        // Validasi untuk 'store' (tetap 'required' semua)
        $request->validate([
            'lab_id'        => 'required|exists:labs,id',
            'mata_kuliah'   => 'required|string|max:100|regex:/^[a-zA-Z0-9\s\-]+$/',
            'kelas'         => 'required|string|max:50|regex:/^[a-zA-Z0-9\s\-]+$/',
            'dosen'         => 'required|string|max:100|regex:/^[a-zA-Z\s\.,]+$/',
            'tanggal'       => 'required|date',
            'jam_mulai'     => 'required|date_format:H:i',
            'jam_selesai'   => 'required|date_format:H:i|after:jam_mulai'
        ], $messages);

        // Validasi konflik jadwal
        $conflict = JadwalPraktikum::where('lab_id', $request->lab_id)
            ->where('tanggal', $request->tanggal)
            ->where(function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('jam_mulai', '<=', $request->jam_mulai)
                      ->where('jam_selesai', '>', $request->jam_mulai);
                })
                ->orWhere(function ($q) use ($request) {
                    $q->where('jam_mulai', '<', $request->jam_selesai)
                      ->where('jam_selesai', '>=', $request->jam_selesai);
                })
                ->orWhere(function ($q) use ($request) {
                    $q->where('jam_mulai', '>=', $request->jam_mulai)
                      ->where('jam_selesai', '<=', $request->jam_selesai);
                });
            })
            ->exists();

        if ($conflict) {
            return redirect()->back()
                ->with('error', 'Jadwal bentrok! Sudah ada praktikum di lab, tanggal, dan jam yang sama.')
                ->withInput();
        }

        JadwalPraktikum::create($request->all());

        return redirect()
            ->route('admin.jadwals.index')
            ->with('success', 'Jadwal praktikum berhasil ditambahkan.');
    }

    public function edit(JadwalPraktikum $jadwal)
    {
        $labs = Lab::orderBy('nama_lab')->get();
        return view('admin.jadwals.edit', compact('jadwal', 'labs'));
    }

    public function update(Request $request, JadwalPraktikum $jadwal)
    {
        // --- PERUBAHAN VALIDASI 'UPDATE' DI SINI ---

        // 1. Pesan error kustom
        $messages = [
            'lab_id.required'       => 'Lab harus dipilih.',
            'mata_kuliah.required'  => 'Mata kuliah tidak boleh kosong.',
            'mata_kuliah.regex'     => 'Mata kuliah hanya boleh berisi huruf, angka, spasi, dan (-).',
            'kelas.required'        => 'Kelas tidak boleh kosong.',
            'kelas.regex'           => 'Kelas hanya boleh berisi huruf, angka, spasi, dan (-).',
            'dosen.required'        => 'Nama dosen tidak boleh kosong.',
            'dosen.regex'           => 'Nama dosen hanya boleh berisi huruf, spasi, titik (.), dan koma (,).',
            'tanggal.required'      => 'Tanggal harus diisi.',
            'tanggal.date'          => 'Format tanggal tidak valid.',
            'jam_mulai.required'    => 'Jam mulai harus diisi.',
            'jam_mulai.date_format' => 'Format jam mulai harus HH:MM (contoh: 09:00).',
            'jam_selesai.required'  => 'Jam selesai harus diisi.',
            'jam_selesai.date_format' => 'Format jam selesai harus HH:MM (contoh: 12:00).',
            'jam_selesai.after'     => 'Jam selesai harus setelah jam mulai.',
        ];

        // 2. Aturan validasi menggunakan 'sometimes'
        // 'sometimes' berarti: validasi hanya jika field itu ada di request.
        $request->validate([
            'lab_id'        => 'sometimes|required|exists:labs,id',
            'mata_kuliah'   => 'sometimes|required|string|max:100|regex:/^[a-zA-Z0-9\s\-]+$/',
            'kelas'         => 'sometimes|required|string|max:50|regex:/^[a-zA-Z0-9\s\-]+$/',
            'dosen'         => 'sometimes|required|string|max:100|regex:/^[a-zA-Z\s\.,]+$/',
            'tanggal'       => 'sometimes|required|date',
            'jam_mulai'     => 'sometimes|required|date_format:H:i',
            'jam_selesai'   => 'sometimes|required|date_format:H:i|after:jam_mulai'
        ], $messages);

        // 3. Validasi konflik jadwal (tetap penting)
        // Kita gunakan data yang ada di request, atau data lama jika tidak ada di request
        $tanggalCek = $request->input('tanggal', $jadwal->tanggal);
        $labCek = $request->input('lab_id', $jadwal->lab_id);
        $mulaiCek = $request->input('jam_mulai', $jadwal->jam_mulai);
        $selesaiCek = $request->input('jam_selesai', $jadwal->jam_selesai);

        $conflict = JadwalPraktikum::where('lab_id', $labCek)
            ->where('tanggal', $tanggalCek)
            ->where('id', '!=', $jadwal->id) // Abaikan jadwal ini sendiri
            ->where(function ($query) use ($mulaiCek, $selesaiCek) {
                $query->where(function ($q) use ($mulaiCek) {
                    $q->where('jam_mulai', '<=', $mulaiCek)
                      ->where('jam_selesai', '>', $mulaiCek);
                })
                ->orWhere(function ($q) use ($selesaiCek) {
                    $q->where('jam_mulai', '<', $selesaiCek)
                      ->where('jam_selesai', '>=', $selesaiCek);
                })
                ->orWhere(function ($q) use ($mulaiCek, $selesaiCek) {
                    $q->where('jam_mulai', '>=', $mulaiCek)
                      ->where('jam_selesai', '<=', $selesaiCek);
                });
            })
            ->exists();

        if ($conflict) {
            return redirect()->back()
                ->with('error', 'Jadwal bentrok! Sudah ada praktikum di lab, tanggal, dan jam yang sama.')
                ->withInput();
        }

        // --- AKHIR PERUBAHAN ---

        $jadwal->update($request->all());

        return redirect()
            ->route('admin.jadwals.index')
            ->with('success', 'Jadwal praktikum berhasil diperbarui.');
    }

    public function destroy(JadwalPraktikum $jadwal)
    {
        $jadwal->delete();

        return redirect()
            ->route('admin.jadwals.index')
            ->with('success', 'Jadwal praktikum berhasil dihapus.');
    }
}

