<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\StatistikController;
use App\Http\Controllers\IzinController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\ProgressMagangController;
use Illuminate\Support\Facades\Auth;


// ================= HALAMAN AWAL =================
Route::get('/', function () {
    return view('welcome');
});

// ================= DASHBOARD (umum) =================
Route::get('/dashboard', function () {
    return view('dashboard'); 
})->name('dashboard');

// ================= ADMIN =================
Route::middleware(['auth', 'is_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::view('/dashboard', 'admin.dashboard_admin')->name('dashboard');

        Route::get('/menu_peserta', [PesertaController::class, 'index'])->name('menu_peserta');
        Route::post('/peserta', [PesertaController::class, 'store'])->name('peserta.store');
        Route::put('/peserta/{id}', [PesertaController::class, 'update'])->name('peserta.update');
        Route::delete('/peserta/{id}', [PesertaController::class, 'destroy'])->name('peserta.destroy');

        Route::get('/absensi_admin', [KehadiranController::class, 'index'])->name('absensi_admin');
        Route::get('/laporan_admin', [LogbookController::class, 'index'])->name('laporan_admin');
        Route::get('/dokumen_admin', [DokumenController::class, 'index'])->name('dokumen_admin');
        Route::post('/dokumen_admin', [DokumenController::class, 'store'])->name('dokumen_admin.store');

        Route::get('/izin_admin', [IzinController::class, 'adminIndex'])->name('izin_admin');
        Route::post('/izin/{id}/setuju', [IzinController::class, 'setuju'])->name('izin.setuju');
        Route::post('/izin/{id}/tolak', [IzinController::class, 'tolak'])->name('izin.tolak');

        Route::get('/profile_admin', [ProfileController::class, 'edit'])->name('profile_admin');
        Route::put('/profile/update', [AdminController::class, 'update'])->name('update');

        // 🔵 ================= MONITORING START =================
        Route::get('/monitoring-laporan', [MonitoringController::class, 'index'])
            ->name('monitoring');

        Route::get('/monitoring/peserta', [MonitoringController::class, 'getPeserta'])
            ->name('monitoring.peserta');

        Route::get('/monitoring/peserta/{id}', [MonitoringController::class, 'getDetail'])
            ->name('monitoring.detail');
        
        Route::get('/monitoring/peserta/{id}/download', 
            [MonitoringController::class, 'downloadPdf']
        )->name('monitoring.download');
        // 🔵 ================= MONITORING END =================

        Route::post('/logout', function () {
            Auth::logout();
            return redirect('/login')->with('success', 'Berhasil logout.');
        })->name('logout');
    });


// ================= PESERTA =================
Route::middleware(['auth', 'is_peserta'])
    ->prefix('peserta')
    ->name('peserta.')
    ->group(function () {

    Route::get('/dashboard', [PesertaController::class, 'dashboard'])->name('dashboard');

    Route::get('/pengajuan_izin', [IzinController::class, 'index'])->name('pengajuan_izin');
    Route::post('/pengajuan_izin', [IzinController::class, 'store'])->name('pengajuan_izin.store');

    Route::get('/absensi_peserta', [KehadiranController::class, 'pesertaAbsensi'])->name('absensi_peserta');

    Route::post('/absensi_peserta/masuk', [KehadiranController::class, 'absenMasuk'])->name('absensi.masuk');
    Route::post('/absensi_peserta/keluar', [KehadiranController::class, 'absenKeluar'])->name('absensi.keluar');

    Route::get('/logbook', [LogbookController::class, 'laporan'])->name('laporan_peserta');
    Route::post('/logbook/store', [LogbookController::class, 'store'])->name('laporan_peserta.store');

    Route::get('/statistik_peserta', [StatistikController::class, 'statistik'])->name('statistik_peserta');
    Route::get('/profile_peserta', [PesertaController::class, 'show'])->name('profile_peserta');

    // ⬇⬇ FIX UPDATE FOTO (PAKAI PesertaController)
    Route::post('/update-foto', [PesertaController::class, 'updatePhoto'])
        ->name('update_foto');
    
    Route::post('/updateProfile', [PesertaController::class, 'updateProfile'])->name('updateProfile');

    Route::get('/progress-magang', [ProgressMagangController::class, 'index'])
    ->name('progress_magang');
});

// ================= LOGIN & LOGOUT =================
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

require __DIR__.'/auth.php';
