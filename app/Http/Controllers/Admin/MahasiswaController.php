<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
// Import Rule untuk validasi unique yang lebih baik
use Illuminate\Validation\Rule;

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
                  ->orWhere('jurusan', 'like', "%{$search}%"); // Mengganti 'kelas' menjadi 'jurusan' agar sesuai field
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
        // --- PERUBAHAN DIMULAI DI SINI ---

        // 1. Tentukan pesan error kustom dalam Bahasa Indonesia
        $messages = [
            'npm.numeric' => 'NPM harus berupa angka.',
            'npm.max_digits' => 'NPM tidak boleh lebih dari 10 digit.',
            'npm.unique' => 'NPM ini sudah terdaftar.',
            'nama.regex' => 'Nama lengkap hanya boleh berisi huruf dan spasi.',
            'jurusan.regex' => 'Jurusan hanya boleh berisi huruf dan spasi.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'email.email' => 'Format email tidak valid.',
        ];

        // 2. Terapkan aturan validasi baru
        $request->validate([
            'npm' => 'required|numeric|max_digits:10|unique:mahasiswas,npm|unique:users,npm',
            'nama' => 'required|max:255|regex:/^[a-zA-Z\s]+$/',
            'jurusan' => 'nullable|max:100|regex:/^[a-zA-Z\s]+$/',
            'email' => 'required|email|unique:users,email|max:255',
            'password' => 'required|min:6',
        ], $messages); // 3. Masukkan pesan kustom ke validator

        // --- AKHIR PERUBAHAN ---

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

        // --- PERUBAHAN DIMULAI DI SINI ---

        // 1. Tentukan pesan error kustom
        $messages = [
            'npm.numeric' => 'NPM harus berupa angka.',
            'npm.max_digits' => 'NPM tidak boleh lebih dari 10 digit.',
            'npm.unique' => 'NPM ini sudah terdaftar.',
            'nama.regex' => 'Nama lengkap hanya boleh berisi huruf dan spasi.',
            'jurusan.regex' => 'Jurusan hanya boleh berisi huruf dan spasi.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'email.email' => 'Format email tidak valid.',
        ];

        // 2. Terapkan aturan validasi baru
        $request->validate([
            // Rule::unique('mahasiswas')->ignore($mahasiswa->id) adalah cara aman untuk "unique except this user"
            'npm' => [
                'required',
                'numeric',
                'max_digits:10',
                Rule::unique('mahasiswas')->ignore($mahasiswa->id),
                // Cek ke tabel users, abaikan user yang terhubung (jika ada)
                Rule::unique('users')->ignore($user ? $user->id : null),
            ],
            'nama' => 'required|max:255|regex:/^[a-zA-Z\s]+$/',
            'jurusan' => 'nullable|max:100|regex:/^[a-zA-Z\s]+$/',
            'email' => [
                'required',
                'email',
                'max:255',
                // Cek ke tabel users, abaikan user yang terhubung (jika ada)
                Rule::unique('users')->ignore($user ? $user->id : null),
            ],
        ], $messages); // 3. Masukkan pesan kustom ke validator

        // --- AKHIR PERUBAHAN ---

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
