<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use App\Models\Lab;
use App\Models\Komputer;
use Illuminate\Http\Request;

class KomputerController extends Controller
{
    // public function index(Request $request)
    // {
    //     $query = Komputer::with('lab');

    //     if ($request->has('search') && $request->search != '') {
    //         $search = $request->search;
    //         $query->where(function ($q) use ($search) {
    //             $q->where('nomor_komputer', 'like', "%{$search}%")
    //                 ->orWhereHas('lab', function ($q2) use ($search) {
    //                     $q2->where('nama_lab', 'like', "%{$search}%");
    //                 });
    //         });
    //     }

    //     $komputers = $query->latest()->paginate(20);

    //     return view('admin.komputers.index', compact('komputers'));
    // }

    // public function index(Request $request)
    // {
    //     $labs = Lab::withCount('komputers')->orderBy('nama_lab')->get();

    //     $query = Komputer::with('lab');

    //     if ($request->has('search') && $request->search != '') {
    //         $search = $request->search;
    //         $query->where(function ($q) use ($search) {
    //             $q->where('nomor_komputer', 'like', "%{$search}%")
    //             ->orWhereHas('lab', fn($q2) => $q2->where('nama_lab', 'like', "%{$search}%"));
    //         });
    //     }

        
    // // tambah baris ini
    //     $lab = null; 

    //     $komputers = $query->latest()->paginate(15);

    //     return view('admin.komputers.index', compact('komputers', 'labs'));
    // }

    public function index(Request $request)
    {
        $allLabs = Lab::withCount('komputers')->get(); // ganti nama sini
        $komputers = Komputer::with('lab')->paginate(15);
        $labSelected = null; // simpan lab yang dipilih

        return view('admin.komputers.index', [
            'komputers' => $komputers,
            'labs' => $allLabs,
            'lab' => $labSelected, // tetap kirim nama 'lab' ke blade biar blade gak error
        ]);
    }


    public function create()
    {
        $labs = Lab::orderBy('nama_lab')->get();
        return view('admin.komputers.create', compact('labs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'lab_id' => 'required|exists:labs,id',
            'nomor_komputer' => 'required|max:50|unique:komputers',
            'status' => 'required|in:aktif,nonaktif,maintenance',
            'keterangan' => 'nullable|max:255',
        ]);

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
        ]);

        $komputer->update($request->all());

        return redirect()->route('admin.komputers.index')
            ->with('success', 'Data komputer berhasil diupdate!');
    }


    public function destroy(Komputer $komputer)
    {
        $komputer->delete();
        return back()->with('success', 'Komputer berhasil dihapus!');
    }

    // public function byLab($labId)
    // {
    //     $lab = Lab::withCount('komputers')
    //         ->with('komputers')
    //         ->findOrFail($labId);

    //     $labs = Lab::withCount('komputers')
    //         ->orderBy('nama_lab')
    //         ->get();

    //     $komputers = $lab->komputers()->with('lab')->paginate(15);

    //     return view('admin.komputers.index', compact('komputers', 'labs', 'lab'));
    // }

    // public function byLab(Lab $lab)
    // {
    //         // dd($lab->id, $lab->nama_lab);
    //     // Pastikan memakai type-hint class Lab untuk route model binding
    //     $lab->loadCount('komputers'); // ini supaya bisa akses jumlah komputer di {{ $lab->komputers_count }}

    //     $labs = Lab::withCount('komputers')->orderBy('nama_lab')->get();
    //     $komputers = $lab->komputers()->with('lab')->paginate(15);

    //     return view('admin.komputers.index', compact('komputers', 'labs', 'lab'));
    // }
    public function byLab(Lab $lab)
    {
        $lab->loadCount('komputers');
        $labs = Lab::withCount('komputers')->orderBy('nama_lab')->get();
        $komputers = $lab->komputers()->with('lab')->paginate(15);

        return view('admin.komputers.index', [
            'komputers' => $komputers,
            'labs' => $labs,
            'lab' => $lab, // ini yang harus tampil
        ]);
    }




}
