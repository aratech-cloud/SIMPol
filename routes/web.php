<?php

use App\Http\Controllers\Auth\DokterLoginController;
use App\Http\Controllers\Auth\PasienLoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DokterController;  // Hanya fokus pada DokterController
use App\Http\Controllers\Admin\ObatController;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\Admin\PoliController;
use App\Http\Controllers\Dokter\DokterProfileController;
use App\Http\Controllers\Dokter\JadwalPeriksaController;
use App\Http\Controllers\Dokter\MemeriksaController;
use App\Http\Controllers\Dokter\RiwayatController;
use App\Http\Controllers\Dokter\RiwayatPeriksaController;
use App\Http\Controllers\pasien\DaftarPoliController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route untuk halaman login dokter (login-dokter)
Route::get('login-dokter', [DokterLoginController::class, 'showLoginForm'])->name('dokter.login.form');
Route::post('login-dokter', [DokterLoginController::class, 'login'])->name('dokter.login');
// Route untuk halaman login pasien (login-pasien) (hapus jika tidak diperlukan)
Route::get('login-pasien', [PasienLoginController::class, 'showLoginForm'])->name('pasien.login.form');
Route::post('login-pasien', [PasienLoginController::class, 'login'])->name('pasien.login');

// Rute untuk dashboard admin, pasien, dan dokter
Route::middleware(['auth:web'])->get('/admin/dashboard', function () {
    return view('admin.index'); // Ubah ke admin.dashboard untuk konsistensi
})->name('admin.dashboard');

Route::middleware(['auth:dokter'])->get('/dokter/dashboard', function () {
    return view('dokter.index');
})->name('dokter.dashboard');

Route::middleware(['auth:pasien'])->get('/pasien/dashboard', function () {
    return view('pasien.index');
})->name('pasien.dashboard');

// Route untuk CRUD Dokter hanya untuk Admin
Route::prefix('admin')->middleware(['auth:web', \App\Http\Middleware\IsAdmin::class])->group(function () {
    // Resource routes manual
    Route::get('dokter', [DokterController::class, 'index'])->name('admin.dokter.index');
    Route::get('dokter/create', [DokterController::class, 'create'])->name('admin.dokter.create');
    Route::post('dokter', [DokterController::class, 'store'])->name('admin.dokter.store');
    Route::get('dokter/{dokter}/edit', [DokterController::class, 'edit'])->name('admin.dokter.edit');
    Route::put('dokter/{dokter}', [DokterController::class, 'update'])->name('admin.dokter.update');
    Route::delete('dokter/{dokter}', [DokterController::class, 'destroy'])->name('admin.dokter.destroy');
});
// Route untuk CRUD Pasien hanya untuk Admin
Route::prefix('admin')->middleware(['auth:web', \App\Http\Middleware\IsAdmin::class])->group(function () {
    Route::get('pasien', [PasienController::class, 'index'])->name('admin.pasien.index');
    Route::get('pasien/create', [PasienController::class, 'create'])->name('admin.pasien.create');
    Route::post('pasien', [PasienController::class, 'store'])->name('admin.pasien.store');
    Route::get('pasien/{pasien}/edit', [PasienController::class, 'edit'])->name('admin.pasien.edit');
    Route::put('pasien/{pasien}', [PasienController::class, 'update'])->name('admin.pasien.update');
    Route::delete('pasien/{pasien}', [PasienController::class, 'destroy'])->name('admin.pasien.destroy');
});
// Route untuk CRUD Poli hanya untuk Admin
Route::prefix('admin')->middleware(['auth:web', \App\Http\Middleware\IsAdmin::class])->group(function () {
    Route::get('poli', [PoliController::class, 'index'])->name('admin.poli.index');
    Route::get('poli/create', [PoliController::class, 'create'])->name('admin.poli.create');
    Route::post('poli', [PoliController::class, 'store'])->name('admin.poli.store');
    Route::get('poli/{poli}/edit', [PoliController::class, 'edit'])->name('admin.poli.edit');
    Route::put('poli/{poli}', [PoliController::class, 'update'])->name('admin.poli.update');
    Route::delete('poli/{poli}', [PoliController::class, 'destroy'])->name('admin.poli.destroy');
});
// Route untuk CRUD Obat hanya untuk Admin
Route::prefix('admin')->middleware(['auth:web', \App\Http\Middleware\IsAdmin::class])->group(function () {
    Route::get('obat', [ObatController::class, 'index'])->name('admin.obat.index');
    Route::get('obat/create', [ObatController::class, 'create'])->name('admin.obat.create');
    Route::post('obat', [ObatController::class, 'store'])->name('admin.obat.store');
    Route::get('obat/{obat}/edit', [ObatController::class, 'edit'])->name('admin.obat.edit');
    Route::put('obat/{obat}', [ObatController::class, 'update'])->name('admin.obat.update');
    Route::delete('obat/{obat}', [ObatController::class, 'destroy'])->name('admin.obat.destroy');
});
// Route untuk Daftar Poli Pasien



Route::middleware(['auth:pasien'])->prefix('pasien')->name('pasien.')->group(function () {
    Route::get('daftar-poli', [DaftarPoliController::class, 'index'])->name('daftar-poli.index');
    Route::get('daftar-poli/create', [DaftarPoliController::class, 'create'])->name('daftar-poli.create');
    Route::post('daftar-poli', [DaftarPoliController::class, 'store'])->name('daftar-poli.store');
    Route::get('jadwal-by-poli/{id}', [DaftarPoliController::class, 'getJadwalByPoli'])->name('daftar-poli.jadwal-by-poli');
    Route::get('daftar-poli/{id}/detail', [DaftarPoliController::class, 'show'])->name('daftar-poli.detail'); // ✅ Tambahkan ini
    Route::get('riwayat-pemeriksaan/{id}', [DaftarPoliController::class, 'riwayatPemeriksaan'])->name('riwayat-pemeriksaan');
});


Route::middleware('auth:dokter')->prefix('dokter')->name('dokter.')->group(function () {
    Route::get('profile/edit', [DokterProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile/update', [DokterProfileController::class, 'update'])->name('profile.update');
});
Route::middleware('auth:dokter')->prefix('dokter')->name('dokter.')->group(function () {
    // Route untuk menampilkan dan menyimpan jadwal
    Route::get('jadwal', [JadwalPeriksaController::class, 'index'])->name('jadwal.index');
    Route::get('jadwal/create', [JadwalPeriksaController::class, 'create'])->name('jadwal.create');
    Route::post('jadwal', [JadwalPeriksaController::class, 'store'])->name('jadwal.store');
    
    // Route untuk mengubah status jadwal
    Route::put('jadwal/{id}/toggle-status', [JadwalPeriksaController::class, 'toggleStatus'])->name('jadwal.toggleStatus');
    
    // Route untuk menghapus jadwal
    Route::delete('jadwal/{id}', [JadwalPeriksaController::class, 'destroy'])->name('jadwal.destroy');
});
Route::middleware('auth:dokter')->prefix('dokter')->name('dokter.')->group(function () {
    // Rute untuk menampilkan dan menyimpan pemeriksaan
    Route::get('memeriksa', [MemeriksaController::class, 'index'])->name('memeriksa.index');
    Route::get('memeriksa/{id}', [MemeriksaController::class, 'show'])->name('memeriksa.show');
    Route::post('memeriksa/store', [MemeriksaController::class, 'store'])->name('memeriksa.store');
    // Route untuk halaman memeriksa pasien (periksa)
    Route::get('memeriksa/{id}', [MemeriksaController::class, 'show'])->name('memeriksa.show');
    
    // Route untuk halaman edit pemeriksaan
    Route::get('memeriksa/{id}/edit', [MemeriksaController::class, 'edit'])->name('memeriksa.edit');
    
    // Route untuk menyimpan hasil pemeriksaan (update)
    Route::put('memeriksa/{id}', [MemeriksaController::class, 'update'])->name('memeriksa.update');

});
Route::middleware('auth:dokter')->prefix('dokter')->name('dokter.')->group(function () {
    // Rute untuk riwayat pemeriksaan
    Route::get('riwayat-periksa', [RiwayatController::class, 'index'])->name('riwayat-periksa.index');
    Route::get('riwayat-periksa/{id}', [RiwayatController::class, 'show'])->name('riwayat-periksa.show');
});










// Route Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Laravel Auth routes
require __DIR__.'/auth.php';
