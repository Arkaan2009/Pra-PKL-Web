<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', function () {
        return auth()->user()->role === 'admin'
            ? redirect()->route('dashboard')
            : redirect()->route('kunjungan.index');
    })->name('home');

    Route::get('siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::get('obat', [ObatController::class, 'index'])->name('obat.index');

    Route::get('kunjungan/export-pdf', [KunjunganController::class, 'exportPdf'])->name('kunjungan.export-pdf');
    Route::get('/kunjungan/export-excel', [KunjunganController::class, 'exportExcel'])->name('kunjungan.export-excel');
    Route::resource('kunjungan', KunjunganController::class)->except(['show']);

    Route::middleware('role:admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('siswa', SiswaController::class)->except(['index', 'show']);
        Route::resource('obat', ObatController::class)->except(['index', 'show']);
    });
});