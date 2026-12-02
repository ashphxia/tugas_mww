<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\all;
use App\Http\Controllers\crud_pendaftaran;

Route::get('/', [all::class, 'landing_page'])->name('landing');

Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard',[crud_pendaftaran::class, 'dashboard'])->name('dashboard');

    Route::get('/dashboard/biodata',[crud_pendaftaran::class, 'input_biodata'])->name('biodata.input');
    Route::post('/dashboard/biodata/store', [crud_pendaftaran::class, 'store_biodata'])->name('biodata.store');


    Route::get('/dashboard/seleksi', [crud_pendaftaran::class, 'daftar_seleksi'])->name('daftar.seleksi');
    Route::post('/dashboard/seleksi/store', [crud_pendaftaran::class, 'simpan_pendaftaran'])->name('store.seleksi');

    Route::get('/dashboard/konfirmasi',[crud_pendaftaran::class, 'askconfirmation'])->name('konfirmasi');
    Route::post('/dashboard/konfirmasi/store', [crud_pendaftaran::class, 'confirmation'])->name('store.konfirmasi');

    Route::get('/dashboard/pembayaran', [crud_pendaftaran::class, 'pembayaran'])->name('pembayaran');
    Route::post('/dashboard/pembayaran/input', [crud_pendaftaran::class, 'store_pembayaran'])->name('store.pembayaran');

});