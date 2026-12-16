<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DukuhController;
use App\Http\Controllers\Admin\SekolahController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Warga\WargaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\TempatIbadahController;

// 1. PORTAL PUBLIK (TANPA LOGIN)
Route::get('/', [PublicController::class, 'home'])->name('public.home');
Route::get('/profil-desa', [PublicController::class, 'profil'])->name('public.profil');
Route::get('/berita', [PublicController::class, 'beritaIndex'])->name('public.berita.index');
Route::get('/berita/{slug}', [PublicController::class, 'beritaShow'])->name('public.berita.show');
Route::get('/potensi-umkm', [PublicController::class, 'umkmIndex'])->name('public.umkm.index');
Route::get('/apbdes', [PublicController::class, 'apbdesIndex'])->name('public.apbdes.index');
Route::get('/pengaduan', [PublicController::class, 'formPengaduan'])->name('public.pengaduan.create');
Route::post('/pengaduan', [PublicController::class, 'storePengaduan'])->name('public.pengaduan.store');
Route::get('/pengaduan/lacak', [PublicController::class, 'lacakPengaduan'])->name('public.pengaduan.lacak');

// Pengalihan otomatis setelah login
Route::get('/dashboard', function () {
    $role = Auth::user()->role;
    return in_array($role, ['admin', 'kades'], true)
        ? redirect()->route('admin.dashboard')
        : redirect()->route('warga.dashboard');
})->middleware(['auth'])->name('dashboard');

// 2. AREA WARGA (LOGIN VIA NIK)
Route::middleware(['auth', 'role:warga'])->prefix('warga')->name('warga.')->group(function () {
    Route::get('/dashboard', [WargaController::class, 'dashboard'])->name('dashboard');
    Route::post('/surat', [WargaController::class, 'storeSurat'])->name('surat.store');
});

// 3. AREA ADMIN & KEPALA DESA
Route::middleware(['auth', 'role:admin,kades'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::patch('/warga/{user}/verifikasi', [AdminController::class, 'verifikasiWarga'])->name('warga.verifikasi');
    Route::patch('/surat/{pengajuan}', [AdminController::class, 'updateSurat'])->name('surat.update');
    Route::get('/surat/{pengajuan}/cetak', [AdminController::class, 'cetakSuratPdf'])->name('surat.cetak');
    Route::patch('/pengaduan/{pengaduan}', [AdminController::class, 'updatePengaduan'])->name('pengaduan.update');
    Route::post('/penduduk/import', [AdminController::class, 'importPenduduk'])->name('penduduk.import');
    Route::post('/berita', [AdminController::class, 'storeBerita'])->name('berita.store');
    Route::delete('/berita/{berita}', [AdminController::class, 'destroyBerita'])->name('berita.destroy');
    Route::post('/apbdes', [AdminController::class, 'storeApbdes'])->name('apbdes.store');
    Route::delete('/apbdes/{apbdes}', [AdminController::class, 'destroyApbdes'])->name('apbdes.destroy');
    Route::post('/umkm', [AdminController::class, 'storeUmkm'])->name('umkm.store');
    Route::delete('/umkm/{umkm}', [AdminController::class, 'destroyUmkm'])->name('umkm.destroy');

    // Kelola Data Sekolah,Dukuh & Tempat Ibadah
    Route::resource('sekolah', SekolahController::class)->except(['show']);
    Route::resource('dukuh', DukuhController::class)->except(['show']);
    Route::resource('ibadah', TempatIbadahController::class)->except(['show']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';