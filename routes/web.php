<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// FE hardcoded (mockup Blade) — hanya render halaman pada URL asli/grup modul,
// field mengikuti api_contract_v1.md & referensi visual Mockup/*.html.
// Tidak terhubung ke API/database; tombol hanya navigasi/interaksi UI dummy.

// Batch 1 — Auth & Platform (auth/ + admin/)
Route::view('/login', 'auth.login')->name('login');
Route::view('/pilih-cabang', 'auth.branches')->name('pilih-cabang');
Route::view('/pengguna-dan-peran', 'admin.users')->name('pengguna-dan-peran');
Route::view('/pengaturan', 'admin.settings')->name('pengaturan');
Route::view('/log-aktivitas', 'admin.activity-logs')->name('log-aktivitas');

// Batch 2 — Master & Produk (master/ + inventory/defecta + pembelian/purchase-order)
Route::view('/master/produk', 'master.products')->name('master.produk');
Route::view('/master/produk/baru', 'master.product-form')->name('master.produk-baru');
Route::view('/master/pelanggan/detail', 'master.customer-detail')->name('master.pelanggan-detail');
Route::view('/master/produk/import', 'master.import-products')->name('master.produk-import');
Route::view('/inventory/defecta', 'inventory.defecta')->name('inventory.defecta');
Route::view('/pembelian/purchase-order', 'pembelian.purchase-orders')->name('pembelian.purchase-order');

// Batch 3 — Stok & Pembelian (inventory/ + pembelian/ + keuangan/hutang)
Route::view('/pembelian/faktur', 'pembelian.invoices')->name('pembelian.faktur');
Route::view('/inventory/batch', 'inventory.batches')->name('inventory.batch');
Route::view('/inventory/opname', 'inventory.opnames')->name('inventory.opname');
Route::view('/keuangan/hutang', 'keuangan.payables')->name('keuangan.hutang');

// Batch 4 — Penjualan, Resep & Struk (penjualan/ + resep/)
Route::view('/penjualan/kasir', 'penjualan.pos')->name('penjualan.kasir');
Route::view('/penjualan/berhasil', 'penjualan.receipt-success')->name('penjualan.berhasil');
Route::view('/resep/pelayanan', 'resep.services')->name('resep.pelayanan');
Route::view('/penjualan/retur', 'penjualan.returns')->name('penjualan.retur');

// Batch 5 — Dashboard & Laporan (dashboard/ + keuangan/ + laporan/)
Route::view('/dashboard', 'dashboard.owner')->name('dashboard');
Route::view('/dashboard/mobile', 'dashboard.owner-mobile')->name('dashboard.mobile');
Route::view('/keuangan/piutang', 'keuangan.receivables')->name('keuangan.piutang');
Route::view('/keuangan/jurnal', 'keuangan.journals')->name('keuangan.jurnal');
Route::view('/laporan/laba-rugi', 'laporan.profit-loss')->name('laporan.laba-rugi');

// Batch 6 — Shell, Shift & Varian (dashboard/shell + shift/ + laporan/ + admin/ + master varian)
Route::view('/dashboard/shell', 'dashboard.shell')->name('dashboard.shell');
Route::view('/shift/modal', 'shift.modal')->name('shift.modal');
Route::view('/laporan/pergantian-shift', 'laporan.shift-report')->name('laporan.pergantian-shift');
Route::view('/admin/super-admin', 'admin.super-admin')->name('admin.super-admin');
Route::view('/master/produk/gelap', 'master.products-dark')->name('master.produk-gelap');
Route::view('/master/produk/tablet', 'master.products-tablet')->name('master.produk-tablet');
