<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Obat (Tablet 1024px) — SIA Apotek</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('layouts.partials.tailwind')
</head>
<body class="bg-background text-on-background font-body antialiased">
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/data-obat-tablet.html. Tidak terhubung ke API/database. --}}

  <!-- MOCKUP NAV: tautan HTML antar halaman -->
<nav aria-label="Navigasi Mockup" class="sticky top-0 z-50 border-b border-outline bg-surface font-body text-body-sm" style="font-family:Inter,system-ui,sans-serif">
  <div class="mx-auto flex max-w-[1440px] items-center gap-3 px-4 py-1">
    <a href="{{ route('dashboard.shell') }}" class="shrink-0 font-label text-label-lg font-bold text-primary-dark">SIA Apotek Mockup</a>
    <a href="{{ route('dashboard.shell') }}" class="px-3 py-2 rounded hover:bg-background">Beranda</a>
    <details class="relative">
      <summary class="cursor-pointer list-none rounded border border-outline bg-surface px-3 py-2 hover:bg-background">Daftar Layar ▾</summary>
      <div class="absolute left-0 top-full z-50 mt-1 max-h-[70vh] w-72 overflow-y-auto rounded-md border border-outline bg-surface py-1 shadow-lg">
        <div class="py-1"><p class="px-4 pt-1 pb-1 font-label text-label-sm uppercase tracking-wide text-neutral-400">Akses</p><a href="{{ route('login') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Masuk</a><a href="{{ route('pilih-cabang') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Pilih Cabang</a></div><div class="py-1"><p class="px-4 pt-1 pb-1 font-label text-label-sm uppercase tracking-wide text-neutral-400">Utama</p><a href="{{ route('dashboard.shell') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Dashboard</a><a href="{{ route('dashboard') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Dashboard Pemilik</a><a href="{{ route('dashboard.mobile') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Dashboard Pemilik (Mobile)</a></div><div class="py-1"><p class="px-4 pt-1 pb-1 font-label text-label-sm uppercase tracking-wide text-neutral-400">Penjualan</p><a href="{{ route('penjualan.kasir') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Kasir (POS)</a><a href="{{ route('penjualan.retur') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Retur Penjualan</a><a href="{{ route('penjualan.berhasil') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Pembayaran Berhasil + Struk</a><a href="{{ route('laporan.pergantian-shift') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Laporan Pergantian Shift</a><a href="{{ route('shift.modal') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Modal Buka/Tutup Shift</a></div><div class="py-1"><p class="px-4 pt-1 pb-1 font-label text-label-sm uppercase tracking-wide text-neutral-400">Pembelian</p><a href="{{ route('inventory.defecta') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Daftar Obat Defecta</a><a href="{{ route('pembelian.purchase-order') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Purchase Order</a><a href="{{ route('pembelian.faktur') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Pembelian / Penerimaan Faktur</a></div><div class="py-1"><p class="px-4 pt-1 pb-1 font-label text-label-sm uppercase tracking-wide text-neutral-400">Stok</p><a href="{{ route('inventory.batch') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Stok per Batch + Kartu Stok</a><a href="{{ route('inventory.opname') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Stok Opname</a></div><div class="py-1"><p class="px-4 pt-1 pb-1 font-label text-label-sm uppercase tracking-wide text-neutral-400">Resep dan Layanan</p><a href="{{ route('resep.pelayanan') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Pelayanan Resep</a></div><div class="py-1"><p class="px-4 pt-1 pb-1 font-label text-label-sm uppercase tracking-wide text-neutral-400">Master Data</p><a href="{{ route('master.produk') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Data Obat</a><a href="{{ route('master.produk-baru') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Tambah Obat</a><a href="{{ route('master.pelanggan-detail') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Detail Pelanggan</a><a href="{{ route('master.produk-import') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Import Data Obat dari Excel</a><a href="{{ route('master.produk-gelap') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Data Obat (Mode Gelap)</a><a href="#" onclick="return false;" aria-current="page" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Data Obat (Tablet 1024px)</a></div><div class="py-1"><p class="px-4 pt-1 pb-1 font-label text-label-sm uppercase tracking-wide text-neutral-400">Keuangan</p><a href="{{ route('keuangan.hutang') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Pembayaran Hutang</a><a href="{{ route('keuangan.piutang') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Penerimaan Piutang</a><a href="{{ route('keuangan.jurnal') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Jurnal Umum</a><a href="{{ route('laporan.laba-rugi') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Laporan Laba Rugi</a></div><div class="py-1"><p class="px-4 pt-1 pb-1 font-label text-label-sm uppercase tracking-wide text-neutral-400">Pengaturan</p><a href="{{ route('pengaturan') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Pengaturan</a><a href="{{ route('pengguna-dan-peran') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Pengguna dan Peran</a><a href="{{ route('log-aktivitas') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Log Aktivitas</a></div><div class="py-1"><p class="px-4 pt-1 pb-1 font-label text-label-sm uppercase tracking-wide text-neutral-400">Platform</p><a href="{{ route('admin.super-admin') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Super Admin Apotek</a></div>
      </div>
    </details>
    <span class="ml-auto hidden lg:inline text-neutral-600">Data Obat (Tablet 1024px)</span>
    <div class="flex items-center gap-1"><a href="{{ route('master.produk-gelap') }}" class="px-3 py-2 rounded border border-outline bg-surface hover:bg-background">← Sebelumnya</a><a href="{{ route('keuangan.hutang') }}" class="px-3 py-2 rounded border border-outline bg-surface hover:bg-background">Berikutnya →</a></div>
  </div>
</nav>
<!-- /MOCKUP NAV -->
  <div class="min-h-[1024px] flex bg-background" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <!-- Collapsed Icon-Only Sidebar (64px) with >= 44px Touch Targets -->
    <aside class="min-h-[1024px] w-16 shrink-0 bg-surface border-r border-outline flex flex-col items-center justify-between py-3" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="flex flex-col items-center gap-3 w-full">
        <div class="w-11 h-11 rounded bg-primary flex items-center justify-center" title="SIA Apotek">
          <span class="material-symbols-outlined text-[22px] text-surface" aria-hidden="true">local_pharmacy</span>
        </div>
        <a role="button" href="{{ route('pilih-cabang') }}" aria-label="Pilih Cabang: Cabang Pusat" title="Cabang Pusat" class="w-11 h-11 rounded border border-outline bg-background flex items-center justify-center text-primary-dark">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">storefront</span>
        </a>
        <nav aria-label="Menu Utama" class="flex flex-col items-center gap-1 w-full px-2">
          <a href="{{ route('dashboard.shell') }}" aria-label="Dashboard" title="Dashboard" class="w-11 h-11 rounded flex items-center justify-center text-neutral-600 hover:bg-background"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">dashboard</span></a>
          <a href="{{ route('dashboard.shell') }}" aria-label="Penjualan" title="Penjualan" class="w-11 h-11 rounded flex items-center justify-center text-neutral-600 hover:bg-background"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">point_of_sale</span></a>
          <a href="{{ route('dashboard.shell') }}" aria-label="Pembelian" title="Pembelian" class="w-11 h-11 rounded flex items-center justify-center text-neutral-600 hover:bg-background"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">shopping_cart</span></a>
          <a href="{{ route('dashboard.shell') }}" aria-label="Stok" title="Stok" class="w-11 h-11 rounded flex items-center justify-center text-neutral-600 hover:bg-background"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">inventory_2</span></a>
          <a href="{{ route('dashboard.shell') }}" aria-label="Resep dan Layanan" title="Resep dan Layanan" class="w-11 h-11 rounded flex items-center justify-center text-neutral-600 hover:bg-background"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">prescriptions</span></a>
          <a href="{{ route('dashboard.shell') }}" aria-current="page" aria-label="Master Data: Obat" title="Master Data: Obat" class="w-11 h-11 rounded bg-primary-soft text-on-primary-soft border-l-[3px] border-primary flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">database</span></a>
          <a href="{{ route('dashboard.shell') }}" aria-label="Keuangan" title="Keuangan" class="w-11 h-11 rounded flex items-center justify-center text-neutral-600 hover:bg-background"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">account_balance_wallet</span></a>
          <a href="{{ route('dashboard.shell') }}" aria-label="Laporan" title="Laporan" class="w-11 h-11 rounded flex items-center justify-center text-neutral-600 hover:bg-background"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">bar_chart</span></a>
          <a href="{{ route('dashboard.shell') }}" aria-label="Pengaturan" title="Pengaturan" class="w-11 h-11 rounded flex items-center justify-center text-neutral-600 hover:bg-background"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">settings</span></a>
        </nav>
      </div>
      <div class="flex flex-col items-center gap-2">
        <div class="w-11 h-11 rounded-full bg-primary-soft text-on-primary-soft flex items-center justify-center font-label text-label-sm" title="apt. Rina Kusuma">RK</div>
        <a role="button" href="{{ route('login') }}" aria-label="Keluar" title="Keluar" class="w-11 h-11 rounded flex items-center justify-center text-neutral-600 hover:bg-danger-soft hover:text-on-danger-soft">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
        </a>
      </div>
    </aside>

    <!-- Main Column -->
    <div class="flex-1 min-w-0 flex flex-col">
      <!-- Top Bar -->
      <header class="h-16 bg-surface border-b border-outline px-4 flex items-center justify-between gap-3 sticky top-0 z-10">
        <div class="relative flex items-center w-full max-w-sm">
          <span class="material-symbols-outlined text-[18px] text-neutral-400 absolute left-3 pointer-events-none" aria-hidden="true">search</span>
          <input id="ui--global_search" name="global_search" type="search" placeholder="Cari obat, pelanggan, no. faktur (/)" aria-label="Cari obat, pelanggan, no. faktur" class="w-full h-11 pl-11 pr-4 rounded border border-outline bg-background font-body text-body-md">
        </div>
        <div class="flex items-center gap-3 shrink-0">
          <span class="inline-flex items-center gap-1 h-11 px-3 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">check_circle</span><span>Shift Buka</span>
          </span>
          <a role="button" href="{{ route('dashboard') }}" aria-label="Notifikasi" class="relative w-11 h-11 rounded flex items-center justify-center text-neutral-600 hover:bg-background">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">notifications</span>
            <span class="absolute top-1 right-1 inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full bg-danger text-on-danger font-label text-label-sm tabular-nums">3</span>
          </a>
          <span class="font-label text-label-sm text-neutral-900">Cabang Pusat</span>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 p-4 max-w-[1024px] w-full mx-auto flex flex-col gap-4">
        <div class="flex items-end justify-between gap-3">
          <div class="flex flex-col gap-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
              <a href="{{ route('dashboard.shell') }}">Beranda</a><span aria-hidden="true">/</span>
              <a href="{{ route('master.produk') }}">Master Data</a><span aria-hidden="true">/</span>
              <span class="text-neutral-900 font-medium">Data Obat</span>
            </nav>
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Data Obat</h1>
          </div>
          <div class="flex items-center gap-2">
            <a role="button" href="{{ route('dashboard.shell') }}" class="inline-flex items-center gap-2 h-11 px-4 rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">upload_file</span>
              <span>Import Excel</span>
            </a>
            <a role="button" href="{{ route('master.produk-baru') }}" class="inline-flex items-center gap-2 h-11 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
              <span>Tambah Obat</span>
            </a>
          </div>
        </div>

        <!-- Filter Bar (>= 44px controls) -->
        <section class="bg-surface border border-outline rounded-md p-3 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-wrap items-center justify-between gap-3">
          <div class="flex flex-wrap items-center gap-2 flex-1">
            <div class="relative flex items-center w-full sm:w-56">
              <span class="material-symbols-outlined text-[18px] text-neutral-400 absolute left-3 pointer-events-none" aria-hidden="true">search</span>
              <input id="ui--product_search" name="product_search" type="search" placeholder="Cari obat..." class="w-full h-11 pl-11 pr-3 rounded border border-outline bg-surface font-body text-body-md">
            </div>
            <select id="products--product_category_id" name="product_category_id" aria-label="product_category_id" class="h-11 px-3 rounded border border-outline bg-surface font-body text-body-md"><option>Semua Kategori</option><option>Analgesik</option><option>Antibiotik</option></select>
            <select id="products--product_group_id" name="product_group_id" aria-label="product_group_id" class="h-11 px-3 rounded border border-outline bg-surface font-body text-body-md"><option>Semua Golongan</option><option>Obat Bebas</option><option>Narkotika</option></select>
          </div>
          <a role="button" href="{{ route('master.produk') }}" class="inline-flex items-center gap-1 h-11 px-3 rounded border border-outline bg-surface text-neutral-900 font-label text-label-sm">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">download</span><span>Ekspor</span>
          </a>
        </section>

        <!-- Tablet Table -->
        <section class="bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
          <div class="overflow-x-auto max-h-[540px] overflow-y-auto">
            <table class="w-full text-left border-collapse">
              <thead class="sticky top-0 z-10 bg-background">
                <tr class="border-b border-outline">
                  <th class="pl-4 pr-2 py-3 w-12"><input name="row_select" type="checkbox" id="tablet-select-all" aria-label="Pilih semua" class="w-5 h-5 rounded-sm border-outline text-primary"></th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600">Nama Obat</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600">Golongan</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600 text-right">Stok</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600 text-right">Harga Jual</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600">Status</th>
                  <th class="pl-2 pr-4 py-3 w-12"><span class="sr-only">Aksi</span></th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline">
                <tr class="bg-primary-soft/50">
                  <td class="pl-4 pr-2 py-3"><input id="ui--row_select--r2" name="row_select" type="checkbox" checked aria-label="Pilih Sanmol" class="row-select w-5 h-5 rounded-sm border-outline text-primary"></td>
                  <td class="px-3 py-3"><p class="font-label text-label-sm text-neutral-900">Sanmol 500mg Tablet</p><p class="font-body text-body-sm text-neutral-600">OBT-0014 • Tablet</p></td>
                  <td class="px-3 py-3"><span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span><span>Bebas</span></span></td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-neutral-900 tabular-nums">1.240</td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-neutral-900 tabular-nums">Rp 1.000</td>
                  <td class="px-3 py-3"><span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span><span>Aktif</span></span></td>
                  <td class="pl-2 pr-4 py-3 text-right"><a role="button" href="{{ route('dashboard.shell') }}" aria-label="Aksi lainnya" class="w-11 h-11 rounded flex items-center justify-center text-neutral-600 hover:bg-background"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">more_vert</span></a></td>
                </tr>
                <tr>
                  <td class="pl-4 pr-2 py-3"><input id="ui--row_select--r3" name="row_select" type="checkbox" aria-label="Pilih Codipront" class="row-select w-5 h-5 rounded-sm border-outline text-primary"></td>
                  <td class="px-3 py-3"><p class="font-label text-label-sm text-neutral-900">Codipront 10mg Kapsul</p><p class="font-body text-body-sm text-neutral-600">OBT-0089 • Kapsul</p></td>
                  <td class="px-3 py-3"><span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-controlled-soft text-on-controlled-soft font-label text-label-sm"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">verified_user</span><span>Narkotika</span></span></td>
                  <td class="px-3 py-3 text-right"><span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-warning-soft text-on-warning-soft font-label text-label-sm tabular-nums"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">warning</span><span>18</span></span></td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-neutral-900 tabular-nums">Rp 12.500</td>
                  <td class="px-3 py-3"><span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span><span>Aktif</span></span></td>
                  <td class="pl-2 pr-4 py-3 text-right"><a role="button" href="{{ route('dashboard.shell') }}" aria-label="Aksi lainnya" class="w-11 h-11 rounded flex items-center justify-center text-neutral-600 hover:bg-background"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">more_vert</span></a></td>
                </tr>
                <tr>
                  <td class="pl-4 pr-2 py-3"><input id="ui--row_select--r4" name="row_select" type="checkbox" aria-label="Pilih Zypraz" class="row-select w-5 h-5 rounded-sm border-outline text-primary"></td>
                  <td class="px-3 py-3"><p class="font-label text-label-sm text-neutral-900">Zypraz 0,5mg Tablet</p><p class="font-body text-body-sm text-neutral-600">OBT-0112 • Tablet</p></td>
                  <td class="px-3 py-3"><span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-controlled-soft text-on-controlled-soft font-label text-label-sm"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">verified_user</span><span>Psikotropika</span></span></td>
                  <td class="px-3 py-3 text-right"><span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm tabular-nums"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">error</span><span>0</span></span></td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-neutral-900 tabular-nums">Rp 6.800</td>
                  <td class="px-3 py-3"><span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span><span>Aktif</span></span></td>
                  <td class="pl-2 pr-4 py-3 text-right"><a role="button" href="{{ route('dashboard.shell') }}" aria-label="Aksi lainnya" class="w-11 h-11 rounded flex items-center justify-center text-neutral-600 hover:bg-background"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">more_vert</span></a></td>
                </tr>
              </tbody>
            </table>
          </div>
          <footer class="px-4 py-3 border-t border-outline flex items-center justify-between gap-3">
            <span class="font-body text-body-sm text-neutral-600 tabular-nums">1–25 dari 1.248 obat</span>
            <div class="flex items-center gap-2">
              <a role="button" href="{{ route('dashboard.shell') }}" disabled class="inline-flex items-center justify-center h-11 px-4 rounded border border-outline bg-background text-neutral-600 font-label text-label-sm cursor-not-allowed">Sebelumnya</a>
              <a role="button" href="{{ route('dashboard.shell') }}" class="inline-flex items-center justify-center h-11 px-4 rounded border border-outline bg-surface text-neutral-900 font-label text-label-sm">Berikutnya</a>
            </div>
          </footer>
        </section>
      </main>
    </div>
  </div>
<section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET /products (varian tampilan tablet 1024px dari Data Obat)</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Cari obat, pelanggan, no. faktur (/)</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">global_search</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.global_search</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Cari obat...</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_search</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.product_search</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Semua Kategori</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_category_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.product_category_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Semua Golongan</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_group_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.product_group_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Pilih semua</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">row_select</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.row_select</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">Field sama dengan Data Obat: q, product_category_id, product_group_id, is_active, below_min.</p><p class="font-body text-body-sm text-neutral-600 mt-2">Field kontrak v1 — GET /products: q, product_category_id, product_group_id, is_active, below_min. Product: code, name, generic_name, base_unit_id, product_type, rack_location, min_stock_base, is_taxable, is_active. PUT /product-units/{id}/prices: prices[].</p></section>
    <script>
(function () {
      // Sorot baris mengikuti checkbox: tercentang = hijau (primary-soft), tidak tercentang = polos.
      var TabletRows = document.querySelectorAll('.row-select');
      var TabletSelectAll = document.getElementById('tablet-select-all');
      function syncTabletRow(checkbox) {
        var row = checkbox.closest('tr');
        if (!row) return;
        if (checkbox.checked) {
          row.classList.remove('hover:bg-background');
          row.classList.add('bg-primary-soft/50');
        } else {
          row.classList.remove('bg-primary-soft/50');
          row.classList.add('hover:bg-background');
        }
      }
      function syncTabletHeader() {
        if (TabletSelectAll) TabletSelectAll.checked = TabletRows.length > 0 && document.querySelectorAll('.row-select:checked').length === TabletRows.length;
      }
      TabletRows.forEach(function (checkbox) {
        checkbox.addEventListener('change', function () { syncTabletRow(checkbox); syncTabletHeader(); });
        syncTabletRow(checkbox);
      });
      syncTabletHeader();
      if (TabletSelectAll) {
        TabletSelectAll.addEventListener('change', function () {
          TabletRows.forEach(function (c) { c.checked = TabletSelectAll.checked; syncTabletRow(c); });
        });
      }
    })();
    </script>
</body>
</html>
