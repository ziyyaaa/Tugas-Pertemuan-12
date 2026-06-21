<?php
 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\DashboardController;
 
Route::get('/', function () {
    return view('home');
})->name('home');

// Search dan filter buku
Route::get('/buku/search', [BukuController::class, 'search'])
    ->name('buku.search');
 
// Custom route untuk filter kategori
Route::get('/buku/kategori/{kategori}', [BukuController::class, 'filterKategori'])
     ->name('buku.kategori');

// Resource route untuk Anggota 
Route::resource('anggota', AnggotaController::class);

// Reource dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::post('/buku/bulk-delete', [BukuController::class, 'bulkDelete'])
     ->name('buku.bulk-delete');

Route::get('/buku/export', [BukuController::class, 'export'])
     ->name('buku.export');

// Resource route untuk Buku
Route::resource('buku', BukuController::class);