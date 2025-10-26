<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Mahasiswa::query();

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('npm', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%")
                  ->orWhere('kelas', 'like', "%{$search}%");
            });
        }

        $mahasiswas = $query->latest()->paginate(15);
        return view('admin.mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        return view('admin.mahasiswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'npm' => 'required|unique:mahasiswas|unique:users|max:20',
            'nama' => 'required|max:255',
            'jurusan' => 'nullable|max:100',
            'email' => 'required|email|unique:users|max:255',
            'password' => 'required|min:6',
        ]);

        DB::beginTransaction();
        try {
            $mahasiswa = Mahasiswa::create([
                'npm' => $request->npm,
                'nama' => $request->nama,
                'jurusan' => $request->jurusan,
                'is_active' => true,
            ]);

            User::create([
                'name' => $request->nama,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'mahasiswa',
                'npm' => $request->npm,
                'email_verified_at' => now(),
            ]);

            DB::commit();
            return redirect()->route('admin.mahasiswas.index')
                ->with('success', 'Mahasiswa berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menambahkan mahasiswa: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(Mahasiswa $mahasiswa)
    {
        return view('admin.mahasiswa.show', compact('mahasiswa'));
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        return view('admin.mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $user = User::where('npm', $mahasiswa->npm)->first();

        $request->validate([
            'npm' => 'required|max:20|unique:mahasiswas,npm,' . $mahasiswa->id . '|unique:users,npm,' . ($user ? $user->id : 'NULL'),
            'nama' => 'required|max:255',
            'jurusan' => 'nullable|max:100',
            'email' => 'required|email|max:255|unique:users,email,' . ($user ? $user->id : 'NULL'),
        ]);

        DB::beginTransaction();
        try {
            $mahasiswa->update([
                'npm' => $request->npm,
                'nama' => $request->nama,
                'jurusan' => $request->jurusan,
            ]);

            if ($user) {
                $user->update([
                    'name' => $request->nama,
                    'email' => $request->email,
                    'npm' => $request->npm,
                ]);
            }

            DB::commit();
            return redirect()->route('admin.mahasiswas.index')
                ->with('success', 'Mahasiswa berhasil diupdate!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal mengupdate: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        DB::beginTransaction();
        try {
            $user = User::where('npm', $mahasiswa->npm)->first();
            if ($user) {
                $user->delete();
            }

            $mahasiswa->delete();

            DB::commit();
            return redirect()->route('admin.mahasiswas.index')
                ->with('success', 'Mahasiswa berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}
