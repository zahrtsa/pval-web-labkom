<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use App\Models\Lab;
use App\Models\Komputer;
use Illuminate\Http\Request;

class KomputerController extends Controller
{
    /**
     * Menampilkan SEMUA komputer (dengan pencarian)
     */
    public function index(Request $request)
    {
        $labs = Lab::withCount('komputers')->orderBy('nama_lab')->get();
        $query = Komputer::with('lab');

        // Logika pencarian untuk 'index' (mencari di semua lab)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_komputer', 'like', "%{$search}%")
                  ->orWhereHas('lab', fn($q2) => $q2->where('nama_lab', 'like', "%{$search}%"));
            });
        }

        $komputers = $query->latest()->paginate(15)->withQueryString(); // Tambahkan withQueryString()
        $lab = null; // Penting: 'lab' di-set null untuk halaman index

        return view('admin.komputers.index', compact('komputers', 'labs', 'lab'));
    }

    public function create()
    {
        $labs = Lab::orderBy('nama_lab')->get();
        return view('admin.komputers.create', compact('labs'));
    }

    public function store(Request $request)
    {
        // Pesan error kustom
        $messages = [
            'lab_id.required' => 'Lab harus dipilih.',
            'nomor_komputer.required' => 'Nomor komputer tidak boleh kosong.',
            'nomor_komputer.unique' => 'Nomor komputer ini sudah ada di lab yang Anda pilih.',
            'status.required' => 'Status harus dipilih.',
        ];

        $request->validate([
            'lab_id' => 'required|exists:labs,id',
            'nomor_komputer' => [
                'required',
                'max:50',
                // Unik HANYA di dalam lab_id yang sama
                Rule::unique('komputers')->where(function ($query) use ($request) {
                    return $query->where('lab_id', $request->lab_id);
                }),
            ],
            'status' => 'required|in:aktif,nonaktif,maintenance',
            'keterangan' => 'nullable|max:255',
        ], $messages);

        Komputer::create($request->all());

        return redirect()->route('admin.komputers.index')
            ->with('success', 'Komputer berhasil ditambahkan!');
    }

    public function show(Komputer $komputer)
    {
        $komputer->load('lab');
        return view('admin.komputers.show', compact('komputer'));
    }

    public function edit(Komputer $komputer)
    {
        $labs = Lab::orderBy('nama_lab')->get();
        return view('admin.komputers.edit', compact('komputer', 'labs'));
    }

    public function update(Request $request, Komputer $komputer)
    {
        // Pesan error kustom
        $messages = [
            'lab_id.required' => 'Lab harus dipilih.',
            'nomor_komputer.required' => 'Nomor komputer tidak boleh kosong.',
            'nomor_komputer.unique' => 'Nomor komputer ini sudah ada di lab yang Anda pilih.',
            'status.required' => 'Status harus dipilih.',
        ];

        $request->validate([
            'lab_id' => 'required|exists:labs,id',
            'nomor_komputer' => [
                'required',
                'max:50',
                Rule::unique('komputers')
                    ->ignore($komputer->id)
                    ->where(function ($query) use ($request) {
                        return $query->where('lab_id', $request->lab_id);
                    }),
            ],
            'status' => 'required|in:aktif,nonaktif,maintenance',
            'keterangan' => 'nullable|max:255',
        ], $messages);

        $komputer->update($request->all());

        return redirect()->route('admin.komputers.index')
            ->with('success', 'Data komputer berhasil diupdate!');
    }


    public function destroy(Komputer $komputer)
    {
        $komputer->delete();
        return back()->with('success', 'Komputer berhasil dihapus!');
    }

    /**
     * Menampilkan komputer HANYA DARI LAB SPESIFIK (dengan pencarian)
     */
    public function byLab(Request $request, Lab $lab) // Tambahkan Request
    {
        $lab->loadCount('komputers');
        $labs = Lab::withCount('komputers')->orderBy('nama_lab')->get();

        // Mulai query HANYA dari komputer di lab ini
        $query = $lab->komputers()->with('lab');

        // --- LOGIKA PENCARIAN DITAMBAHKAN DI SINI ---
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            // Karena sudah di dalam lab, kita hanya perlu cari nomor komputer
            $query->where('nomor_komputer', 'like', "%{$search}%");
        }
        // --- AKHIR LOGIKA PENCARIAN ---

        $komputers = $query->paginate(15)->withQueryString(); // Tambahkan withQueryString()

        return view('admin.komputers.index', [
            'komputers' => $komputers,
            'labs' => $labs,
            'lab' => $lab, // Variabel $lab ini yang akan ditampilkan di judul
        ]);
    }
}

