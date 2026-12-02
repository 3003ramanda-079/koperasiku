<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AngsuranController;
use App\Http\Controllers\ChatWaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// =========================================================
// HALAMAN UTAMA
// =========================================================

Route::get('/', function () {
    return redirect()->route('dashboard');
});


// =========================================================
// ROUTE YANG MEMBUTUHKAN LOGIN
// =========================================================

Route::middleware('auth')->group(function () {

    // =====================================================
    // DASHBOARD
    // =====================================================

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');


    // =====================================================
    // DATA ANGGOTA - ADMIN & PENGURUS
    // =====================================================

    Route::middleware('role:admin,pengurus')->group(function () {

        Route::resource('anggotas', AnggotaController::class);

    });


    // =====================================================
    // PINJAMAN
    // =====================================================

    Route::middleware('role:admin,pengurus')->group(function () {

        Route::get('/pinjaman/create', [
            PinjamanController::class,
            'create'
        ])->name('pinjaman.create');

        Route::post('/pinjaman', [
            PinjamanController::class,
            'store'
        ])->name('pinjaman.store');

        Route::get('/pinjaman/{pinjaman}/edit', [
            PinjamanController::class,
            'edit'
        ])->name('pinjaman.edit');

        Route::put('/pinjaman/{pinjaman}', [
            PinjamanController::class,
            'update'
        ])->name('pinjaman.update');

        Route::patch('/pinjaman/{pinjaman}', [
            PinjamanController::class,
            'update'
        ]);

        Route::delete('/pinjaman/{pinjaman}', [
            PinjamanController::class,
            'destroy'
        ])->name('pinjaman.destroy');

        Route::post('/pinjaman/{pinjaman}/approve', [
            PinjamanController::class,
            'approve'
        ])->name('pinjaman.approve');

        Route::post('/pinjaman/{pinjaman}/reject', [
            PinjamanController::class,
            'reject'
        ])->name('pinjaman.reject');

        Route::post('/pinjaman/{pinjaman}/disburse', [
            PinjamanController::class,
            'disburse'
        ])->name('pinjaman.disburse');

        Route::post('/pinjaman/{pinjaman}/cancel', [
            PinjamanController::class,
            'cancel'
        ])->name('pinjaman.cancel');

    });


    // Semua role
    Route::middleware('role:admin,pengurus,user')->group(function () {

        Route::get('/pinjaman', [
            PinjamanController::class,
            'index'
        ])->name('pinjaman.index');

        Route::get('/pinjaman/{pinjaman}', [
            PinjamanController::class,
            'show'
        ])->name('pinjaman.show');

    });


    // =====================================================
    // ANGSURAN
    // =====================================================

    Route::middleware('role:admin,pengurus,user')->group(function () {

        Route::get('/angsuran', [
            AngsuranController::class,
            'index'
        ])->name('angsuran.index');

        Route::get('/angsuran/{angsuran}', [
            AngsuranController::class,
            'show'
        ])->name('angsuran.show');

    });


    // Bayar angsuran - Admin & Pengurus
    Route::middleware('role:admin,pengurus')->group(function () {

        Route::post('/angsuran/{angsuran}/bayar', [
            AngsuranController::class,
            'pay'
        ])->name('angsuran.pay');

    });


    // =====================================================
    // SIMPANAN
    // =====================================================

    Route::middleware('role:admin,pengurus')->group(function () {

        Route::get('/simpanans/create', [
            SimpananController::class,
            'create'
        ])->name('simpanans.create');

        Route::post('/simpanans', [
            SimpananController::class,
            'store'
        ])->name('simpanans.store');

        Route::get('/simpanans/{simpanan}/edit', [
            SimpananController::class,
            'edit'
        ])->name('simpanans.edit');

        Route::put('/simpanans/{simpanan}', [
            SimpananController::class,
            'update'
        ])->name('simpanans.update');

        Route::patch('/simpanans/{simpanan}', [
            SimpananController::class,
            'update'
        ]);

        Route::delete('/simpanans/{simpanan}', [
            SimpananController::class,
            'destroy'
        ])->name('simpanans.destroy');

        Route::post('/simpanans/{simpanan}/verifikasi', [
            SimpananController::class,
            'verifikasi'
        ])->name('simpanans.verifikasi');

        Route::post('/simpanans/{simpanan}/tolak', [
            SimpananController::class,
            'tolak'
        ])->name('simpanans.tolak');

    });


    // Semua role
    Route::middleware('role:admin,pengurus,user')->group(function () {

        Route::get('/simpanans', [
            SimpananController::class,
            'index'
        ])->name('simpanans.index');

        Route::get('/simpanans/{simpanan}', [
            SimpananController::class,
            'show'
        ])->name('simpanans.show');

    });


    // =====================================================
    // LAPORAN - ADMIN & PENGURUS
    // =====================================================

    Route::middleware('role:admin,pengurus')
        ->prefix('laporan')
        ->name('laporan.')
        ->controller(LaporanController::class)
        ->group(function () {

            Route::get('/pinjaman', 'index')
                ->name('pinjaman');

            Route::get('/simpanan', 'simpanan')
                ->name('simpanan');

            Route::get('/angsuran', 'angsuran')
                ->name('angsuran');

            Route::get('/pinjaman/pdf', 'cetakLaporan')
                ->name('pinjaman.pdf');

            Route::get('/simpanan/pdf', 'simpananPdf')
                ->name('simpanan.pdf');

            Route::get('/angsuran/pdf', 'angsuranPdf')
                ->name('angsuran.pdf');

            Route::get('/pinjaman/excel', 'pinjamanExcel')
                ->name('pinjaman.excel');

            Route::get('/simpanan/excel', 'simpananExcel')
                ->name('simpanan.excel');

            Route::get('/angsuran/excel', 'angsuranExcel')
                ->name('angsuran.excel');

            Route::get('/kartu-angsuran/{pinjaman}', 'kartuAngsuran')
                ->name('kartu');

            Route::get('/kwitansi/{pembayaran}', 'kwitansi')
                ->name('kwitansi');
        });


    // =====================================================
    // CHAT WHATSAPP - ADMIN & PENGURUS
    // =====================================================

    Route::middleware('role:admin,pengurus')->group(function () {

        Route::get('/chat-wa', [
            ChatWaController::class,
            'index'
        ])->name('chatwa.index');

        Route::post('/chat-wa', [
            ChatWaController::class,
            'store'
        ])->name('chatwa.store');

    });


    // =====================================================
    // MANAJEMEN USER - ADMIN SAJA
    // =====================================================

    Route::middleware('role:admin')->group(function () {

        Route::resource('users', UserController::class)
            ->only([
                'index',
                'update'
            ]);

    });

});


// =========================================================
// AUTHENTICATION ROUTES
// =========================================================

require __DIR__ . '/auth.php';