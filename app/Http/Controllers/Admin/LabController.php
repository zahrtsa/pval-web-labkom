<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lab;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule; // Import Rule untuk validasi unique

class LabController extends Controller
{
    public function index(Request $request)
    {
        $query = Lab::withCount('komputers');

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_lab', 'like', "%{$search}%")
                  ->orWhere('nama_lab', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        $labs = $query->latest()->paginate(15);
        return view('admin.labs.index', compact('labs'));
    }

    public function create()
    {
        return view('admin.labs.create');
    }

    public function store(Request $request)
    {
        // --- PERUBAHAN VALIDASI DI SINI ---

        // 1. Pesan error kustom
        $messages = [
            'kode_lab.required' => 'Kode lab tidak boleh kosong.',
            'kode_lab.unique'   => 'Kode lab ini sudah terdaftar.',
            'kode_lab.max'      => 'Kode lab maksimal 20 karakter.',
            'kode_lab.regex'    => 'Kode lab hanya boleh berisi huruf, angka, dan strip (-).',
            'nama_lab.required' => 'Nama lab tidak boleh kosong.',
            'nama_lab.max'      => 'Nama lab maksimal 255 karakter.',
        ];

        // 2. Aturan validasi baru
        $request->validate([
            // Menambahkan regex untuk format kode yang bersih
            'kode_lab' => 'required|unique:labs|max:20|regex:/^[a-zA-Z0-9-]+$/',
            'nama_lab' => 'required|max:255',
            'lokasi' => 'nullable|max:255',
        ], $messages); // 3. Terapkan pesan kustom

        // --- AKHIR PERUBAHAN ---

        Lab::create($request->all());

        return redirect()->route('admin.labs.index')
            ->with('success', 'Lab berhasil ditambahkan!');
    }

    public function show(Lab $lab)
    {
        $lab->load('komputers');
        return view('admin.labs.show', compact('lab'));
    }

    public function edit(Lab $lab)
    {
        return view('admin.labs.edit', compact('lab'));
    }

    public function update(Request $request, Lab $lab)
    {
        // --- PERUBAHAN VALIDASI DI SINI ---

        // 1. Pesan error kustom
        $messages = [
            'kode_lab.required' => 'Kode lab tidak boleh kosong.',
            'kode_lab.unique'   => 'Kode lab ini sudah terdaftar.',
            'kode_lab.max'      => 'Kode lab maksimal 20 karakter.',
            'kode_lab.regex'    => 'Kode lab hanya boleh berisi huruf, angka, dan strip (-).',
            'nama_lab.required' => 'Nama lab tidak boleh kosong.',
            'nama_lab.max'      => 'Nama lab maksimal 255 karakter.',
        ];

        // 2. Aturan validasi baru
        $request->validate([
            'kode_lab' => [
                'required',
                'max:20',
                'regex:/^[a-zA-Z0-9-]+$/',
                // Menggunakan Rule::unique agar lebih rapi saat mengabaikan ID saat ini
                Rule::unique('labs')->ignore($lab->id),
            ],
            'nama_lab' => 'required|max:255',
            'lokasi' => 'nullable|max:255',
        ], $messages); // 3. Terapkan pesan kustom

        // --- AKHIR PERUBAHAN ---

        $lab->update($request->all());

        return redirect()->route('admin.labs.index')
            ->with('success', 'Lab berhasil diupdate!');
    }

    public function destroy(Lab $lab)
    {
        // --- PERUBAHAN: Proteksi Hapus ---
        // Cek apakah lab masih memiliki komputer
        if ($lab->komputers()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus! Lab ini masih memiliki ' . $lab->komputers()->count() . ' komputer terdaftar.');
        }
        // --- AKHIR PERUBAHAN ---

        try {
            $lab->delete();
            return redirect()->route('admin.labs.index')
                ->with('success', 'Lab berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus lab: ' . $e->getMessage());
        }
    }
}
