<?php

use App\Http\Controllers\authtication\logincontroller;
use App\Http\Controllers\authtication\profilecontroller;
use App\Http\Controllers\authtication\rolecontroller;
use App\Http\Controllers\dashboardcontroller;
use App\Http\Controllers\pelanggancontroller;
use App\Http\Controllers\paket_cuciancontroller;
use App\Http\Controllers\cuciancontroller;
use App\Http\Controllers\cabangcontroller;
use App\Http\Controllers\list_cuciancontroller;
use App\Http\Controllers\pesanan_pluscontroller;
use App\Http\Controllers\transaksicontroller;
use App\Http\Controllers\usercontroller;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

/*
|--------------------------------------------------------------------------
| AUTH (TIDAK PAKAI MIDDLEWARE)
|--------------------------------------------------------------------------
*/

Route::get('/', [logincontroller::class, 'showLogin'])->name('login')->middleware('guest');

Route::post('auth-login', [logincontroller::class, 'authLogin'])->name('auth-login');

Route::get('reload-captcha', [logincontroller::class, 'reloadCaptcha'])->name('reload-captcha');


Route::middleware(['auth', 'level:0,1,2'])->group(function () {

    Route::get('logout', [logincontroller::class, 'logout'])->name('logout');

    Route::get('dashboard', [dashboardcontroller::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | PELANGGAN
    |--------------------------------------------------------------------------
    */
    Route::prefix('pelanggan')->group(function () {

        Route::get('show-all', [pelanggancontroller::class, 'showPelanggan'])
            ->middleware('permission:pelanggan.show-all')
            ->name('pelanggan.show-all');

        Route::get('get-pelanggan', [pelanggancontroller::class, 'getPelanggan'])
            ->name('pelanggan.get');

        Route::get('generate-kode', [pelanggancontroller::class, 'generateKodePelanggan'])
            ->name('pelanggan.generate');

        Route::post('simpan-pelanggan', [pelanggancontroller::class, 'simpanPelanggan'])
            ->middleware('permission:pelanggan.simpan')
            ->name('pelanggan.simpan');

        Route::get('edit/{id}', [pelanggancontroller::class, 'editPelanggan'])
            ->name('pelanggan.edit');

        Route::post('update-pelanggan/{id}', [pelanggancontroller::class, 'updatePelanggan'])
            ->middleware('permission:pelanggan.update')
            ->name('pelanggan.update');

        Route::delete('delete-pelanggan/{id}', [pelanggancontroller::class, 'deletePelanggan'])
            ->middleware('permission:pelanggan.delete')
            ->name('pelanggan.delete');
    });

    /*
    |--------------------------------------------------------------------------
    | PAKET CUCIAN
    |--------------------------------------------------------------------------
    */
    Route::prefix('paket-cucian')->group(function () {

        Route::get('show-all', [paket_cuciancontroller::class, 'showPaketCucian'])->middleware('permission:paket-cucian.show-all')->name('paket-cucian.show-all');
        Route::get('get-paket-cucian', [paket_cuciancontroller::class, 'getPaketCucian'])->name('paket-cucian.get');
        Route::post('simpan-paket-cucian', [paket_cuciancontroller::class, 'simpanPaketCucian'])->middleware('permission:paket-cucian.simpan')->name('paket-cucian.simpan');
        Route::get('edit/{id}', [paket_cuciancontroller::class, 'editPaketCucian'])->name('paket-cucian.edit');
        Route::post('update-paket-cucian/{id}', [paket_cuciancontroller::class, 'updatePaketCucian'])->middleware('permission:paket-cucian.update')->name('paket-cucian.update');
        Route::delete('delete-paket-cucian/{id}', [paket_cuciancontroller::class, 'deletePaketCucian'])->middleware('permission:paket-cucian.delete')->name('paket-cucian.delete');
    });

    /*
    |--------------------------------------------------------------------------
    | LIST PAKAIAN
    |--------------------------------------------------------------------------
    */
    Route::prefix('list-pakaian')->group(function () {

        Route::get('show-all', [list_cuciancontroller::class, 'showListPakaian'])->middleware('permission:list-pakaian.show-all')->name('list-pakaian.show-all');
        Route::get('get-list-pakaian', [list_cuciancontroller::class, 'getListCucian'])->name('list-pakaian.get');
        Route::post('simpan-list-pakaian', [list_cuciancontroller::class, 'simpanListCucian'])->middleware('permission:list-pakaian.simpan')->name('list-pakaian.simpan');
        Route::get('edit/{id}', [list_cuciancontroller::class, 'editList'])->name('list-pakaian.edit');
        Route::post('update-list-pakaian/{id}', [list_cuciancontroller::class, 'updateListCucian'])->middleware('permission:list-pakaian.update')->name('list-pakaian.update');
        Route::delete('delete-list-pakaian/{id}', [list_cuciancontroller::class, 'deleteList'])->middleware('permission:list-pakaian.delete')->name('list-pakaian.delete');
    });

    /*
    |--------------------------------------------------------------------------
    | CUCIAN
    |--------------------------------------------------------------------------
    */
    Route::prefix('cucian')->group(function () {

        Route::get('show-all', [cuciancontroller::class, 'showCucian'])->middleware('permission:cucian.show-all')->name('cucian.show-all');
        Route::get('get-cucian', [cuciancontroller::class, 'getCucian'])->name('cucian.get');
        Route::get('generate-kode', [cuciancontroller::class, 'generateKodeCucian'])->name('cucian.generate');
        Route::post('simpan-cucian', [cuciancontroller::class, 'simpanCucian'])->middleware('permission:cucian.simpan')->name('cucian.simpan');
        Route::get('edit/{id}', [cuciancontroller::class, 'editCucian'])->name('cucian.edit');
        Route::post('update-cucian/{id}', [cuciancontroller::class, 'updateCucian'])->middleware('permission:cucian.update')->name('cucian.update');
        Route::delete('delete-cucian/{id}', [cuciancontroller::class, 'deleteCucian'])->middleware('permission:cucian.delete')->name('cucian.delete');

        Route::post('/bayar-tunai', [cuciancontroller::class, 'bayar'])->middleware('permission:cucian.bayar')->name('cucian.bayar');
    });

    /*
    |--------------------------------------------------------------------------
    | PESANAN PLUS
    |--------------------------------------------------------------------------
    */
    Route::prefix('pesanan-plus')->group(function () {

        Route::get('show-all', [pesanan_pluscontroller::class, 'showPlus'])->middleware('permission:pesanan-plus.show-all')->name('pesanan-plus.show-all');
        Route::get('get-plus', [pesanan_pluscontroller::class, 'getPlus'])->name('pesanan-plus.get');
        Route::post('simpan-plus', [pesanan_pluscontroller::class, 'simpanPlus'])->middleware('permission:pesanan-plus.simpan')->name('pesanan-plus.simpan');
        Route::get('edit/{id}', [pesanan_pluscontroller::class, 'editPlus'])->name('pesanan-plus.edit');
        Route::post('update-plus/{id}', [pesanan_pluscontroller::class, 'updatePlus'])->middleware('permission:pesanan-plus.update')->name('pesanan-plus.update');
        Route::delete('delete-plus/{id}', [pesanan_pluscontroller::class, 'deletePlus'])->middleware('permission:pesanan-plus.delete')->name('pesanan-plus.delete');
    });

    /*
    |--------------------------------------------------------------------------
    | TRANSAKSI
    |--------------------------------------------------------------------------
    */
    Route::prefix('transaksi')->group(function () {

        Route::get('show-all', [transaksicontroller::class, 'showTransaksi'])->middleware('permission:transaksi.show-all')->name('transaksi.show-all');
        Route::get('get-cucian/{pelanggan_id}', [transaksicontroller::class, 'getCucianTransaksi'])->name('cucianTransaksi.get');
        Route::get('get-transaksi', [transaksicontroller::class, 'getTransaksi'])->name('transaksi.get');
        Route::post('simpan-transaksi', [transaksicontroller::class, 'transaksiTunai'])->middleware('permission:transaksi.simpan')->name('transaksi.simpan');
        Route::get('edit/{id}', [transaksicontroller::class, 'editTransaksi'])->name('transaksi.edit');
        Route::post('update-transaksi/{id}', [transaksicontroller::class, 'updateTransaksi'])->middleware('permission:transaksi.update')->name('transaksi.update');
        Route::delete('delete-transaksi/{id}', [transaksicontroller::class, 'deleteTransaksi'])->middleware('permission:transaksi.delete')->name('transaksi.delete');
    });

    /*
    |--------------------------------------------------------------------------
    | PEGAWAI
    |--------------------------------------------------------------------------
    */
    Route::prefix('pegawai')->group(function () {

        Route::get('show-all', [usercontroller::class, 'showUser'])->middleware('permission:pegawai.show-all')->name('pegawai.show-all');
        Route::get('get-pegawai', [usercontroller::class, 'getUser'])->name('pegawai.get');
        Route::post('simpan-pegawai', [usercontroller::class, 'simpanUser'])->middleware('permission:pegawai.simpan')->name('pegawai.simpan');
        Route::get('edit/{id}', [usercontroller::class, 'editUser'])->name('pegawai.edit');
        Route::post('update-pegawai/{id}', [usercontroller::class, 'updateUser'])->middleware('permission:pegawai.update')->name('pegawai.update');
        Route::delete('delete-pegawai/{id}', [usercontroller::class, 'deleteUser'])->middleware('permission:pegawai.delete')->name('pegawai.delete');
    });

    /*
    |--------------------------------------------------------------------------
    | CABANG
    |--------------------------------------------------------------------------
    */
    Route::prefix('cabang')->group(function () {

        Route::get('show-all', [cabangcontroller::class, 'showCabang'])->middleware('permission:cabang.show-all')->name('cabang.show-all');
        Route::get('get-cabang', [cabangcontroller::class, 'getCabang'])->name('cabang.get');
        Route::post('simpan-cabang', [cabangcontroller::class, 'simpanCabang'])->middleware('permission:cabang.simpan')->name('cabang.simpan');
        Route::get('edit/{id}', [cabangcontroller::class, 'editCabang'])->name('cabang.edit');
        Route::post('update-cabang/{id}', [cabangcontroller::class, 'updateCabang'])->middleware('permission:cabang.update')->name('cabang.update');
        Route::delete('delete-cabang/{id}', [cabangcontroller::class, 'deleteCabang'])->middleware('permission:cabang.delete')->name('cabang.delete');
    });

    Route::prefix('profile')->group(function () {
        Route::get('show-all', [profilecontroller::class, 'showProfile'])->name('profile.show-all');
        Route::post('update-profile', [profilecontroller::class, 'updateProfile'])->name('profile.update');
    });

    Route::prefix('role')->group(function () {
        Route::get('show-all', [rolecontroller::class, 'showRole'])->middleware('permission:role.show-all')->name('role.show-all');
        Route::get('get-role', [rolecontroller::class, 'getRole'])->name('role.get');
        Route::post('simpan-role', [rolecontroller::class, 'simpanRole'])->middleware('permission:role.simpan')->name('role.simpan');
        Route::get('edit/{id}', [rolecontroller::class, 'editRole'])->name('role.edit');
        Route::post('update-role/{id}', [rolecontroller::class, 'updateRole'])->middleware('permission:role.update')->name('role.update');
        Route::delete('delete-role/{id}', [rolecontroller::class, 'deleteRole'])->middleware('permission:role.delete')->name('role.delete');
    });

    Route::prefix('report-harian')->group(function () {
        Route::get('show-all', [transaksicontroller::class, 'showReportTransaksi'])->name('report.show-all');
        Route::get('get-report', [transaksicontroller::class, 'getReportTransaksi'])->name('report.get');
        Route::get('pdf-report', [transaksicontroller::class, 'cetakReportHarian'])->name('cetak.pdf');
        Route::get('excel-report', [transaksicontroller::class, 'exportReportTransaksi'])->name('report.excel');
    });

    Route::prefix('report-bulanan')->group(function () {
        Route::get('show-all', [transaksicontroller::class, 'showReportTransaksiBulanan'])->name('report-bulanan.show-all');
        Route::get('get-report', [transaksicontroller::class, 'getReportTransaksiBulanan'])->name('report-bulanan.get');
        Route::get('pdf-report', [transaksicontroller::class, 'cetakReportBulanan'])->name('cetak.pdf-bulanan');
        Route::get('excel-report', [transaksicontroller::class, 'exportReportTransaksiBulanan'])->name('report.excel-bulanan');
    });
});
