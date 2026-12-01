<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('siswa', SiswaController::class)->only('index');
    Route::resource('obat', ObatController::class)->only('index');
    Route::resource('kunjungan', KunjunganController::class)->only('index');

    Route::middleware('admin')->group(function () {
        Route::get('admin/dashboard', DashboardController::class)->name('admin.dashboard');
        Route::get('kunjungan/export/pdf', [KunjunganController::class, 'exportPdf'])->name('kunjungan.export.pdf');
        Route::get('kunjungan/export/excel', [KunjunganController::class, 'exportExcel'])->name('kunjungan.export.excel');
        Route::resource('siswa', SiswaController::class)->except(['index', 'show']);
        Route::resource('obat', ObatController::class)->except(['index', 'show']);
        Route::resource('kunjungan', KunjunganController::class)->except(['index', 'show']);
    });
});
