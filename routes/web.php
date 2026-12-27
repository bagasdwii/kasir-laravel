<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ReturController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\RegistrasiController;
use App\Http\Controllers\DetailReturController;
use App\Http\Controllers\DetailPembelianController;
use App\Http\Controllers\LaporanPembelianController;
use App\Http\Controllers\LaporanPenjualanController;

// ===================== PUBLIC (tamu) =====================
Route::middleware('guest')->group(function () {
    Route::get('/', [HomeController::class, 'index']);
    Route::get('/about', [HomeController::class, 'about']);
    Route::get('/contact', [HomeController::class, 'contact']);
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::get('/registrasi', [RegistrasiController::class, 'index']);
    Route::post('/registrasi', [RegistrasiController::class, 'store']);
});

Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout']);

// ===================== ADMIN & SUPERADMIN ONLY =====================
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Karyawan
    Route::get('/karyawan', [KaryawanController::class, 'karyawan'])->name('karyawan');
    Route::get('/tambahkaryawan', [KaryawanController::class, 'tambah']);
    Route::post('/tambahdata', [KaryawanController::class, 'tambahdata']);
    Route::get('/tampilkaryawan/{id}', [KaryawanController::class, 'tampilkaryawan']);
    Route::post('/updatekaryawan/{id}', [KaryawanController::class, 'updatekaryawan']);
    Route::get('/deletekaryawan/{id}', [KaryawanController::class, 'delete']);

    // Laporan
    Route::get('/laporanpenjualan', [LaporanPenjualanController::class, 'laporanpenjualan'])->name('laporanpenjualan');
    Route::post('/filterpenjualan', [LaporanPenjualanController::class, 'filterpenjualan'])->name('filterpenjualan');
    Route::get('/laporanpembelian', [LaporanPembelianController::class, 'laporanpembelian'])->name('laporanpembelian');
    Route::post('/filterpembelian', [LaporanPembelianController::class, 'filterpembelian'])->name('filterpembelian');

    // Hapus barang (admin only)
    Route::get('/deletebarang/{id}', [BarangController::class, 'deletebarang']);
    Route::get('/deletecategori/{id}', [BarangController::class, 'deletecategori']);
});

// ===================== SEMUA USER LOGIN =====================
Route::middleware('auth')->group(function () {
    // Barang
    Route::get('/barang', [BarangController::class, 'barang'])->name('barang');
    Route::post('/tambahbarang', [BarangController::class, 'tambahbarang']);
    Route::get('/tampilbarang/{id}', [BarangController::class, 'tampilbarang']);
    Route::post('/updatebarang/{id}', [BarangController::class, 'updatebarang']);
    Route::post('/tambahcategori', [BarangController::class, 'tambahcategori']);
    Route::get('/download-template-barang', [BarangController::class, 'downloadTemplateBarang'])->name('downloadTemplateBarang');
    Route::post('/upload-excel', [BarangController::class, 'uploadExcelBarang'])->name('uploadExcelBarang');

    // Supplier
    Route::get('/supplier', [SupplierController::class, 'supplier'])->name('supplier');
    Route::post('/tambahsupplier', [SupplierController::class, 'tambahsupplier']);
    Route::get('/tampilsupplier/{id}', [SupplierController::class, 'tampilsupplier']);
    Route::post('/updatesupplier/{id}', [SupplierController::class, 'updatesupplier']);
    Route::get('/deletesupplier/{id}', [SupplierController::class, 'deletesupplier']);

    // Pembelian
    Route::get('/pembelian', [PembelianController::class, 'pembelian'])->name('pembelian');
    Route::post('/tambahpembelian', [PembelianController::class, 'tambahpembelian']);
    Route::get('/tampilpembelian/{id}', [PembelianController::class, 'tampilpembelian']);
    Route::post('/updatepembelian/{id}', [PembelianController::class, 'updatepembelian']);
    Route::get('/deletepembelian/{id}', [PembelianController::class, 'deletePembelian']);

    // Detail Pembelian
    Route::get('/detailpembelian/{id}', [DetailPembelianController::class, 'detailpembelian']);
    Route::get('/deletedetailpembelian/{id}', [DetailPembelianController::class, 'deletedetailpembelian']);
    Route::get('/get-harga/{id}', [DetailPembelianController::class, 'getHarga']);
    Route::post('/tambahdetailpembelian', [DetailPembelianController::class, 'tambahdetailpembelian']);
    Route::get('/download-template-pembelian', [DetailPembelianController::class, 'downloadTemplatePembelian'])->name('downloadTemplatePembelian');
    Route::post('/upload-excel-pembelian', [DetailPembelianController::class, 'uploadExcelPembelian'])->name('uploadExcelPembelian');

    // Retur
    Route::get('/retur', [ReturController::class, 'retur'])->name('retur');
    Route::post('/tambahretur', [ReturController::class, 'tambahretur']);
    Route::get('/tampilretur/{id}', [ReturController::class, 'tampilretur']);
    Route::post('/updateretur/{id}', [ReturController::class, 'updateretur']);
    Route::get('/deleteretur/{id}', [ReturController::class, 'deleteretur']);
    Route::get('/get-jumlah-by-detailpembelian', [ReturController::class, 'getJumlahByDetailPembelian']);

    // Detail Retur
    Route::get('/detailretur/{id}', [DetailReturController::class, 'detailretur']);
    Route::get('/deletedetailretur/{id}', [DetailReturController::class, 'deletedetailretur']);
    Route::post('/tambahdetailretur', [DetailReturController::class, 'tambahdetailretur']);

    // Penjualan
    Route::get('/penjualan', [PenjualanController::class, 'penjualan'])->name('penjualan');
    Route::post('/tambahpenjualan', [PenjualanController::class, 'tambahpenjualan']);
    Route::get('/search-barang', [PenjualanController::class, 'search'])->name('search.barang');
});
