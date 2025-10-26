<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JadwalPraktikum;
use App\Models\Lab;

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
            ->paginate(10);

        return view('admin.jadwals.index', compact('jadwals', 'search'));
    }


    public function create()
    {
        $labs = Lab::active()->get();
        return view('admin.jadwals.create', compact('labs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'lab_id'       => 'required|exists:labs,id',
            'mata_kuliah'  => 'required|string|max:100',
            'kelas'        => 'required|string|max:50',
            'dosen'        => 'required|string|max:100',
            'tanggal'      => 'required|date',
            'jam_mulai'    => 'required|date_format:H:i',
            'jam_selesai'  => 'required|date_format:H:i|after:jam_mulai'
        ]);

        JadwalPraktikum::create($request->all());

        // ✅ Setelah tambah, kembali ke index
        return redirect()
            ->route('admin.jadwals.index')
            ->with('success', 'Jadwal praktikum berhasil ditambahkan.');
    }

    public function edit(JadwalPraktikum $jadwal)
    {
        $labs = Lab::active()->get();
        return view('admin.jadwals.edit', compact('jadwal', 'labs'));
    }

    public function update(Request $request, JadwalPraktikum $jadwal)
    {
        $request->validate([
            'lab_id'       => 'required|exists:labs,id',
            'mata_kuliah'  => 'required|string|max:100',
            'kelas'        => 'required|string|max:50',
            'dosen'        => 'required|string|max:100',
            'tanggal'      => 'required|date',
            'jam_mulai'    => 'required|date_format:H:i',
            'jam_selesai'  => 'required|date_format:H:i|after:jam_mulai'
        ]);

        $jadwal->update($request->all());

        // ✅ Setelah update, kembali juga ke index
        return redirect()
            ->route('admin.jadwals.index')
            ->with('success', 'Jadwal praktikum berhasil diperbarui.');
    }

    public function destroy(JadwalPraktikum $jadwal)
    {
        $jadwal->delete();

        // ✅ Setelah hapus, tetap di halaman index
        return redirect()
            ->route('admin.jadwals.index')
            ->with('success', 'Jadwal praktikum berhasil dihapus.');
    }
}
