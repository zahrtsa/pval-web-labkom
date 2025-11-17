<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\LabController;
use App\Http\Controllers\Admin\KomputerController;
use App\Http\Controllers\Admin\JadwalPraktikumController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\PenggunaanKomputerController as MahasiswaPenggunaanKomputerController;


Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

//Route::get('/register', fn() => redirect()->route('login'));

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        switch (Auth::user()->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'mahasiswa':
                return redirect()->route('mahasiswa.dashboard');
            default:
                return view('dashboard');
        }
    })->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

// Route::middleware(['auth', 'admin'])
//     ->prefix('admin')
//     ->name('admin.')
//     ->group(function () {
//         // Dashboard admin
//         Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');

//         // CRUD Mahasiswa
//         Route::resource('mahasiswas', MahasiswaController::class);

//         // CRUD Labs
//         Route::resource('labs', LabController::class);

//         // CRUD Komputer
//         Route::resource('komputers', KomputerController::class);

//         // ✅ Route tambahan untuk filter komputer per lab
//         Route::get('komputers/lab/{lab}', [KomputerController::class, 'byLab'])->name('komputers.byLab');
//     });

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // ✅ Custom route harus di atas resource
        Route::get('komputers/lab/{lab}', [KomputerController::class, 'byLab'])
            ->where('lab', '[0-9]+')
            ->name('komputers.byLab');

        // ✅ Resource untuk Komputer
        Route::resource('komputers', KomputerController::class)
            ->where(['komputer' => '[0-9]+']); // batasi supaya hanya numeric

        // ✅ Dashboard
        Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');

        // ✅ Resource lain
        Route::resource('labs', LabController::class);
        Route::resource('mahasiswas', MahasiswaController::class);
        Route::resource('jadwals', JadwalPraktikumController::class);

    });

Route::middleware(['auth', 'mahasiswa', 'timezone.local'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {

        // Dashboard Mahasiswa
        Route::get('/dashboard', [MahasiswaDashboardController::class, 'index'])
            ->name('dashboard');

        // CRUD penggunaan komputer
        Route::resource('penggunaan', MahasiswaPenggunaanKomputerController::class)
            ->only(['index', 'store', 'destroy']);

        // Checkout praktikum
        Route::put('penggunaan/{penggunaan}/checkout', [MahasiswaPenggunaanKomputerController::class, 'checkout'])
            ->name('penggunaan.checkout');

        // ✅ Route AJAX untuk ambil lab & komputer sesuai jadwal
        Route::get('get-lab/{jadwal}', [MahasiswaPenggunaanKomputerController::class, 'getLab'])
            ->name('get-lab');
    });


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';