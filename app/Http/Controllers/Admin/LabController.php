<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lab;
use Illuminate\Http\Request;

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
        $request->validate([
            'kode_lab' => 'required|unique:labs|max:20',
            'nama_lab' => 'required|max:255',
            'lokasi' => 'nullable|max:255',
        ]);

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
        $request->validate([
            'kode_lab' => 'required|max:20|unique:labs,kode_lab,' . $lab->id,
            'nama_lab' => 'required|max:255',
            'lokasi' => 'nullable|max:255',
        ]);

        $lab->update($request->all());

        return redirect()->route('admin.labs.index')
            ->with('success', 'Lab berhasil diupdate!');
    }

    public function destroy(Lab $lab)
    {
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
