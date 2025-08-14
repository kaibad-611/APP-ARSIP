<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArsipController;

Route::get('/', function () {
    return redirect()->route('arsip.index');
});

// route cetak harus di atas resource agar tidak bentrok dengan arsip.show
// Sebelumnya POST
// Route::post('/arsip/cetak', [ArsipController::class, 'cetak'])->name('arsip.cetak');

// Jadi GET
Route::get('/arsip/cetak', [ArsipController::class, 'cetak'])->name('arsip.cetak');


// resource CRUD
Route::resource('arsip', ArsipController::class)->except(['show']);

Route::get('/arsip/cetak-kelompok', [ArsipController::class, 'cetakKelompok'])->name('arsip.cetakKelompok');
