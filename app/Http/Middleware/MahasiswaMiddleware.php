<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MahasiswaMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Pastikan user login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Cek apakah user punya relasi mahasiswa (atau role mahasiswa)
        if (!Auth::user()->mahasiswa) {
            abort(403, 'Akses hanya untuk mahasiswa.');
        }

        return $next($request);
    }
}
