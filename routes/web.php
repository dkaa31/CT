<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CatatanHarianController;
use App\Http\Controllers\SesiBelajarController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\ProfilController;

/*
|--------------------------------------------------------------------------
| Restudy — Web Routes
|--------------------------------------------------------------------------
*/

// Landing page (publik)
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('beranda');
    }
    return view('welcome');
})->name('landing');

// ── Route Auth Breeze (login, register, logout, dsb) ──
require __DIR__.'/auth.php';

// ── Route Mahasiswa (harus login) ──
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/beranda',   [PageController::class, 'beranda'])->name('beranda');
    Route::get('/catat',     [CatatanHarianController::class, 'create'])->name('catat');
    Route::post('/catat',    [CatatanHarianController::class, 'store'])->name('catat.store');
    Route::get('/ringkasan', [PageController::class, 'ringkasan'])->name('ringkasan');
    Route::get('/atur',      [PageController::class, 'atur'])->name('atur');
    Route::post('/atur',    [PengaturanController::class, 'simpan'])->name('atur.simpan');
    Route::get('/atur/ekspor',  [PengaturanController::class, 'ekspor'])->name('atur.ekspor');
    Route::post('/atur/hapus-data', [PengaturanController::class, 'hapusData'])->name('atur.hapus');
    Route::post('/profil',         [ProfilController::class, 'update'])->name('profil.update');
    Route::get('/timer',     [SesiBelajarController::class, 'index'])->name('timer');
    Route::post('/sesi',     [SesiBelajarController::class, 'store'])->name('sesi.store');
    Route::post('/sesi/jeda',[SesiBelajarController::class, 'simpanJeda'])->name('sesi.jeda');
});

// ── Route Admin ──
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/mahasiswa', [AdminController::class, 'mahasiswa'])->name('mahasiswa');
});

// Redirect /dashboard Breeze ke beranda kita
Route::get('/dashboard', function () {
    return auth()->user()?->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('beranda');
})->middleware('auth')->name('dashboard');
