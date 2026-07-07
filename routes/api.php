<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\dashboardcontroller;
use App\Http\Controllers\pelanggancontroller;
use App\Http\Controllers\cuciancontroller;
use App\Http\Controllers\usercontroller;
use App\Http\Controllers\transaksicontroller;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('transaksi')->group(function () {

    Route::get('show-all', [transaksicontroller::class, 'showTransaksi'])->name('transaksi.show-all');
    Route::get('get-cucian/{pelanggan_id}', [transaksicontroller::class, 'getCucianTransaksi'])->name('cucianTransaksi.get');
    Route::get('get-transaksi', [transaksicontroller::class, 'getTransaksi'])->name('transaksi.get');
    Route::post('simpan-transaksi', [transaksicontroller::class, 'transaksiTunai'])->name('transaksi.simpan');
    Route::get('edit/{id}', [transaksicontroller::class, 'editTransaksi'])->name('transaksi.edit');
    Route::post('update-transaksi/{id}', [transaksicontroller::class, 'updateTransaksi'])->name('transaksi.update');
    Route::delete('delete-transaksi/{id}', [transaksicontroller::class, 'deleteTransaksi'])->name('transaksi.delete');
});

Route::prefix('cucian')->group(function () {
    Route::get('get-cucian', [cuciancontroller::class, 'getCucian'])->name('cucian.get');
    Route::get('show-all', [cuciancontroller::class, 'showCucian'])->name('cucian.show-all');
    Route::post('simpan-cucian', [cuciancontroller::class, 'simpanCucian'])->name('cucian.simpan');
    Route::get('edit/{id}', [cuciancontroller::class, 'editCucian'])->name('cucian.edit');
    Route::post('update-cucian/{id}', [cuciancontroller::class, 'updateCucian'])->name('cucian.update');
    Route::delete('delete-cucian/{id}', [cuciancontroller::class, 'deleteCucian'])->name('cucian.delete');
});
