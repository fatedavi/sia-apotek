<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Obat (Mode Gelap) — SIA Apotek</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('layouts.partials.tailwind')
</head>
<body class="bg-dark-background text-dark-text font-body antialiased">
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/data-obat-dark.html. Tidak terhubung ke API/database. --}}

  <!-- MOCKUP NAV: tautan HTML antar halaman -->
<nav aria-label="Navigasi Mockup" class="sticky top-0 z-50 border-b border-outline bg-surface font-body text-body-sm" style="font-family:Inter,system-ui,sans-serif">
  <div class="mx-auto flex max-w-[1440px] items-center gap-3 px-4 py-1">
    <a href="{{ route('dashboard.shell') }}" class="shrink-0 font-label text-label-lg font-bold text-primary-dark">SIA Apotek Mockup</a>
    <a href="{{ route('dashboard.shell') }}" class="px-3 py-2 rounded hover:bg-background">Beranda</a>
    <details class="relative">
      <summary class="cursor-pointer list-none rounded border border-outline bg-surface px-3 py-2 hover:bg-background">Daftar Layar ▾</summary>
      <div class="absolute left-0 top-full z-50 mt-1 max-h-[70vh] w-72 overflow-y-auto rounded-md border border-outline bg-surface py-1 shadow-lg">
        <div class="py-1"><p class="px-4 pt-1 pb-1 font-label text-label-sm uppercase tracking-wide text-neutral-400">Akses</p><a href="{{ route('login') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Masuk</a><a href="{{ route('pilih-cabang') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Pilih Cabang</a></div><div class="py-1"><p class="px-4 pt-1 pb-1 font-label text-label-sm uppercase tracking-wide text-neutral-400">Utama</p><a href="{{ route('dashboard.shell') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Dashboard</a><a href="{{ route('dashboard') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Dashboard Pemilik</a><a href="{{ route('dashboard.mobile') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Dashboard Pemilik (Mobile)</a></div><div class="py-1"><p class="px-4 pt-1 pb-1 font-label text-label-sm uppercase tracking-wide text-neutral-400">Penjualan</p><a href="{{ route('penjualan.kasir') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Kasir (POS)</a><a href="{{ route('penjualan.retur') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Retur Penjualan</a><a href="{{ route('penjualan.berhasil') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Pembayaran Berhasil + Struk</a><a href="{{ route('laporan.pergantian-shift') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Laporan Pergantian Shift</a><a href="{{ route('shift.modal') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Modal Buka/Tutup Shift</a></div><div class="py-1"><p class="px-4 pt-1 pb-1 font-label text-label-sm uppercase tracking-wide text-neutral-400">Pembelian</p><a href="{{ route('inventory.defecta') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Daftar Obat Defecta</a><a href="{{ route('pembelian.purchase-order') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Purchase Order</a><a href="{{ route('pembelian.faktur') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Pembelian / Penerimaan Faktur</a></div><div class="py-1"><p class="px-4 pt-1 pb-1 font-label text-label-sm uppercase tracking-wide text-neutral-400">Stok</p><a href="{{ route('inventory.batch') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Stok per Batch + Kartu Stok</a><a href="{{ route('inventory.opname') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Stok Opname</a></div><div class="py-1"><p class="px-4 pt-1 pb-1 font-label text-label-sm uppercase tracking-wide text-neutral-400">Resep dan Layanan</p><a href="{{ route('resep.pelayanan') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Pelayanan Resep</a></div><div class="py-1"><p class="px-4 pt-1 pb-1 font-label text-label-sm uppercase tracking-wide text-neutral-400">Master Data</p><a href="{{ route('master.produk') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Data Obat</a><a href="{{ route('master.produk-baru') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Tambah Obat</a><a href="{{ route('master.pelanggan-detail') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Detail Pelanggan</a><a href="{{ route('master.produk-import') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Import Data Obat dari Excel</a><a href="#" onclick="return false;" aria-current="page" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Data Obat (Mode Gelap)</a><a href="{{ route('master.produk-tablet') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Data Obat (Tablet 1024px)</a></div><div class="py-1"><p class="px-4 pt-1 pb-1 font-label text-label-sm uppercase tracking-wide text-neutral-400">Keuangan</p><a href="{{ route('keuangan.hutang') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Pembayaran Hutang</a><a href="{{ route('keuangan.piutang') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Penerimaan Piutang</a><a href="{{ route('keuangan.jurnal') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Jurnal Umum</a><a href="{{ route('laporan.laba-rugi') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Laporan Laba Rugi</a></div><div class="py-1"><p class="px-4 pt-1 pb-1 font-label text-label-sm uppercase tracking-wide text-neutral-400">Pengaturan</p><a href="{{ route('pengaturan') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Pengaturan</a><a href="{{ route('pengguna-dan-peran') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Pengguna dan Peran</a><a href="{{ route('log-aktivitas') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Log Aktivitas</a></div><div class="py-1"><p class="px-4 pt-1 pb-1 font-label text-label-sm uppercase tracking-wide text-neutral-400">Platform</p><a href="{{ route('admin.super-admin') }}" class="block px-4 py-1 text-body-sm hover:bg-primary-soft hover:text-primary-dark">Super Admin Apotek</a></div>
      </div>
    </details>
    <span class="ml-auto hidden lg:inline text-neutral-600">Data Obat (Mode Gelap)</span>
    <div class="flex items-center gap-1"><a href="{{ route('master.produk-import') }}" class="px-3 py-2 rounded border border-outline bg-surface hover:bg-background">← Sebelumnya</a><a href="{{ route('master.produk-tablet') }}" class="px-3 py-2 rounded border border-outline bg-surface hover:bg-background">Berikutnya →</a></div>
  </div>
</nav>
<!-- /MOCKUP NAV -->
  <div class="min-h-[1024px] flex bg-dark-background" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <!-- Left Sidebar (240px) -->
    <aside class="hidden lg:flex min-h-[1024px] w-60 shrink-0 bg-dark-surface border-r border-dark-border flex-col justify-between" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div>
        <div class="h-14 px-4 border-b border-dark-border flex items-center justify-between gap-2">
          <div class="flex items-center gap-2 min-w-0">
            <div class="w-8 h-8 rounded bg-dark-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[20px] text-dark-on-primary" aria-hidden="true">local_pharmacy</span>
            </div>
            <span data-design-text-token="title-lg" class="font-title text-title-lg text-dark-text truncate">SIA Apotek</span>
          </div>
          <a role="button" href="{{ route('dashboard.shell') }}" aria-label="Ciutkan sidebar" class="w-8 h-8 rounded flex items-center justify-center text-dark-text-muted hover:bg-dark-background">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">dock_to_right</span>
          </a>
        </div>

        <div class="p-3 border-b border-dark-border">
          <a role="button" href="{{ route('pilih-cabang') }}" class="w-full flex items-center justify-between gap-2 p-2 rounded border border-dark-border bg-dark-background text-left">
            <div class="flex items-center gap-2 min-w-0">
              <span class="material-symbols-outlined text-[18px] text-dark-primary shrink-0" aria-hidden="true">storefront</span>
              <div class="min-w-0">
                <p class="font-label text-label-sm text-dark-text truncate">Apotek Sehat Sentosa</p>
                <p class="font-body text-body-sm text-dark-text-muted truncate">Cabang Pusat</p>
              </div>
            </div>
            <span class="material-symbols-outlined text-[18px] text-dark-text-muted shrink-0" aria-hidden="true">unfold_more</span>
          </a>
        </div>

        <nav aria-label="Menu Utama" class="p-2 flex flex-col gap-1">
          <a href="{{ route('dashboard.shell') }}" class="flex items-center gap-3 px-3 py-2 rounded text-dark-text-muted hover:bg-dark-background hover:text-dark-text font-body text-body-md"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">dashboard</span><span>Dashboard</span></a>
          <a href="{{ route('penjualan.kasir') }}" class="flex items-center gap-3 px-3 py-2 rounded text-dark-text-muted hover:bg-dark-background hover:text-dark-text font-body text-body-md"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">point_of_sale</span><span>Penjualan</span></a>
          <a href="{{ route('inventory.defecta') }}" class="flex items-center gap-3 px-3 py-2 rounded text-dark-text-muted hover:bg-dark-background hover:text-dark-text font-body text-body-md"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">shopping_cart</span><span>Pembelian</span></a>
          <a href="{{ route('inventory.batch') }}" class="flex items-center gap-3 px-3 py-2 rounded text-dark-text-muted hover:bg-dark-background hover:text-dark-text font-body text-body-md"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">inventory_2</span><span>Stok</span></a>
          <a href="{{ route('resep.pelayanan') }}" class="flex items-center gap-3 px-3 py-2 rounded text-dark-text-muted hover:bg-dark-background hover:text-dark-text font-body text-body-md"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">prescriptions</span><span>Resep dan Layanan</span></a>
          <a href="{{ route('master.produk') }}" aria-current="page" class="flex items-center justify-between gap-3 px-3 py-2 rounded bg-dark-primary-soft text-dark-on-primary-soft border-l-[3px] border-dark-primary font-label text-label-lg">
            <span class="flex items-center gap-3"><span class="material-symbols-outlined text-[20px]" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">database</span><span>Master Data</span></span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">expand_less</span>
          </a>
          <div class="pl-8 pr-2 py-1 flex flex-col gap-1">
            <a href="{{ route('master.produk') }}" class="py-1 font-label text-label-sm text-dark-primary">Obat</a>
            <a href="{{ route('pembelian.faktur') }}" class="py-1 font-body text-body-sm text-dark-text-muted hover:text-dark-primary">Supplier</a>
            <a href="{{ route('master.pelanggan-detail') }}" class="py-1 font-body text-body-sm text-dark-text-muted hover:text-dark-primary">Pelanggan</a>
          </div>
          <a href="{{ route('keuangan.jurnal') }}" class="flex items-center gap-3 px-3 py-2 rounded text-dark-text-muted hover:bg-dark-background hover:text-dark-text font-body text-body-md"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">account_balance_wallet</span><span>Keuangan</span></a>
          <a href="{{ route('laporan.laba-rugi') }}" class="flex items-center gap-3 px-3 py-2 rounded text-dark-text-muted hover:bg-dark-background hover:text-dark-text font-body text-body-md"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">bar_chart</span><span>Laporan</span></a>
          <a href="{{ route('pengaturan') }}" class="flex items-center gap-3 px-3 py-2 rounded text-dark-text-muted hover:bg-dark-background hover:text-dark-text font-body text-body-md"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">settings</span><span>Pengaturan</span></a>
        </nav>
      </div>

      <div class="p-3 border-t border-dark-border flex flex-col gap-2">
        <div class="flex items-center gap-2 p-2 rounded bg-dark-background">
          <div class="w-9 h-9 rounded-full bg-dark-primary-soft text-dark-on-primary-soft flex items-center justify-center font-label text-label-sm shrink-0">RK</div>
          <div class="min-w-0 flex-1">
            <p class="font-label text-label-sm text-dark-text truncate">apt. Rina Kusuma</p>
            <p class="font-body text-body-sm text-dark-text-muted truncate">Apoteker (APJ)</p>
          </div>
        </div>
        <a role="button" href="{{ route('login') }}" class="w-full flex items-center gap-3 px-3 py-2 rounded text-dark-text-muted hover:bg-dark-danger-soft hover:text-dark-on-danger-soft font-label text-label-sm">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span><span>Keluar</span>
        </a>
      </div>
    </aside>

    <!-- Main Column -->
    <div class="flex-1 min-w-0 flex flex-col">
      <!-- Top Bar (56px) -->
      <header class="h-14 bg-dark-surface border-b border-dark-border px-6 flex items-center justify-between gap-4 sticky top-0 z-10">
        <div class="relative flex items-center w-full max-w-md">
          <span class="material-symbols-outlined text-[18px] text-dark-text-muted absolute left-3 pointer-events-none" aria-hidden="true">search</span>
          <input id="ui--global_search" name="global_search" type="search" placeholder="Cari obat, pelanggan, no. faktur (/)" aria-label="Cari obat, pelanggan, no. faktur" class="w-full h-9 pl-11 pr-4 rounded border border-dark-border bg-dark-background font-body text-body-md text-dark-text placeholder:text-dark-text-muted">
        </div>
        <div class="flex items-center gap-4 shrink-0">
          <span role="status" class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-dark-success-soft text-dark-on-success-soft font-label text-label-sm">
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span>
            <span>Shift Buka</span>
          </span>
          <a role="button" href="{{ route('dashboard') }}" aria-label="Notifikasi" class="relative w-9 h-9 rounded flex items-center justify-center text-dark-text-muted hover:bg-dark-background">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">notifications</span>
            <span class="absolute -top-0.5 -right-0.5 inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full bg-danger text-on-danger font-label text-label-sm tabular-nums">3</span>
          </a>
          <div class="h-5 w-px bg-dark-border" aria-hidden="true"></div>
          <span class="font-label text-label-sm text-dark-text">Cabang Pusat</span>
          <div class="w-8 h-8 rounded-full bg-dark-primary-soft text-dark-on-primary-soft flex items-center justify-center font-label text-label-sm">RK</div>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 p-4 sm:p-6 max-w-[1440px] w-full mx-auto flex flex-col gap-4">
        <div class="flex flex-wrap items-end justify-between gap-4">
          <div class="flex flex-col gap-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-dark-text-muted">
              <a href="{{ route('dashboard.shell') }}" class="hover:text-dark-primary">Beranda</a><span aria-hidden="true">/</span>
              <a href="{{ route('master.produk') }}" class="hover:text-dark-primary">Master Data</a><span aria-hidden="true">/</span>
              <span class="text-dark-text font-medium">Data Obat</span>
            </nav>
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-dark-text">Data Obat</h1>
          </div>
          <div class="flex items-center gap-3">
            <a role="button" href="{{ route('dashboard.shell') }}" class="inline-flex items-center gap-2 h-10 px-4 rounded bg-dark-surface text-dark-text border border-dark-border font-label text-label-lg hover:bg-dark-background">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">upload_file</span>
              <span>Import Excel</span>
            </a>
            <a role="button" href="{{ route('master.produk-baru') }}" class="inline-flex items-center gap-2 h-10 px-4 rounded bg-dark-primary text-dark-on-primary font-label text-label-lg">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
              <span>Tambah Obat</span>
            </a>
          </div>
        </div>

        <!-- Filter Bar -->
        <section class="bg-dark-surface border border-dark-border rounded-md p-4 flex flex-wrap items-center justify-between gap-3">
          <div class="flex flex-wrap items-center gap-3 flex-1">
            <div class="relative flex items-center w-full sm:w-64">
              <span class="material-symbols-outlined text-[18px] text-dark-text-muted absolute left-3 pointer-events-none" aria-hidden="true">search</span>
              <input id="ui--product_search" name="product_search" type="search" placeholder="Cari kode atau nama obat..." class="w-full h-10 pl-11 pr-3 rounded border border-dark-border bg-dark-background font-body text-body-md text-dark-text placeholder:text-dark-text-muted">
            </div>
            <select id="products--product_category_id" name="product_category_id" aria-label="product_category_id" class="h-10 px-3 rounded border border-dark-border bg-dark-background font-body text-body-md text-dark-text"><option>Semua Kategori</option><option>Analgesik</option><option>Antibiotik</option></select>
            <select id="products--product_group_id" name="product_group_id" aria-label="product_group_id" class="h-10 px-3 rounded border border-dark-border bg-dark-background font-body text-body-md text-dark-text"><option>Semua Golongan</option><option>Obat Bebas</option><option>Obat Keras</option><option>Narkotika</option></select>
          </div>
          <div class="flex items-center gap-2">
            <a role="button" href="{{ route('master.produk') }}" class="inline-flex items-center gap-1 h-10 px-3 rounded border border-dark-border bg-dark-background text-dark-text font-label text-label-sm"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">view_column</span><span>Kolom</span></a>
            <a role="button" href="{{ route('master.produk') }}" class="inline-flex items-center gap-1 h-10 px-3 rounded border border-dark-border bg-dark-background text-dark-text font-label text-label-sm"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span><span>Ekspor</span></a>
          </div>
        </section>

        <!-- Data Table -->
        <section class="bg-dark-surface border border-dark-border rounded-md overflow-hidden">
          <div class="overflow-x-auto max-h-[540px] overflow-y-auto">
            <table class="w-full text-left border-collapse">
              <thead class="sticky top-0 z-10 bg-dark-background">
                <tr class="border-b border-dark-border">
                  <th class="pl-4 pr-2 py-3 w-10"><input name="row_select" type="checkbox" id="products-dark-select-all" aria-label="Pilih semua obat" class="w-4 h-4 rounded-sm border-dark-border bg-dark-background text-dark-primary"></th>
                  <th class="px-3 py-3 font-label text-label-sm text-dark-text-muted">Kode</th>
                  <th class="px-3 py-3 font-label text-label-sm text-dark-text-muted">Nama Obat</th>
                  <th class="px-3 py-3 font-label text-label-sm text-dark-text-muted">Golongan</th>
                  <th class="px-3 py-3 font-label text-label-sm text-dark-text-muted">Satuan Dasar</th>
                  <th class="px-3 py-3 font-label text-label-sm text-dark-text-muted text-right">Stok Total</th>
                  <th class="px-3 py-3 font-label text-label-sm text-dark-text-muted text-right">Harga Jual</th>
                  <th class="px-3 py-3 font-label text-label-sm text-dark-text-muted">Status</th>
                  <th class="pl-2 pr-4 py-3 w-10"><span class="sr-only">Aksi</span></th>
                </tr>
              </thead>
              <tbody class="divide-y divide-dark-border">
                <tr class="bg-dark-primary-soft/40">
                  <td class="pl-4 pr-2 py-3"><input id="ui--row_select--r2" name="row_select" type="checkbox" checked aria-label="Pilih Sanmol" class="row-select w-4 h-4 rounded-sm border-dark-border bg-dark-background text-dark-primary"></td>
                  <td class="px-3 py-3 font-body text-body-sm text-dark-text-muted tabular-nums">OBT-0014</td>
                  <td class="px-3 py-3"><p class="font-label text-label-sm text-dark-text">Sanmol 500mg Tablet</p><p class="font-body text-body-sm text-dark-text-muted">Paracetamol 500 mg</p></td>
                  <td class="px-3 py-3"><span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-dark-success-soft text-dark-on-success-soft font-label text-label-sm"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span><span>Obat Bebas</span></span></td>
                  <td class="px-3 py-3 font-body text-body-md text-dark-text">Tablet</td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-dark-text tabular-nums">1.240</td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-dark-text tabular-nums">Rp 1.000</td>
                  <td class="px-3 py-3"><span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-dark-success-soft text-dark-on-success-soft font-label text-label-sm"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span><span>Aktif</span></span></td>
                  <td class="pl-2 pr-4 py-3 text-right"><a role="button" href="{{ route('dashboard.shell') }}" aria-label="Aksi lainnya" class="w-8 h-8 rounded flex items-center justify-center text-dark-text-muted hover:bg-dark-background"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">more_vert</span></a></td>
                </tr>
                <tr>
                  <td class="pl-4 pr-2 py-3"><input id="ui--row_select--r3" name="row_select" type="checkbox" aria-label="Pilih Codipront" class="row-select w-4 h-4 rounded-sm border-dark-border bg-dark-background text-dark-primary"></td>
                  <td class="px-3 py-3 font-body text-body-sm text-dark-text-muted tabular-nums">OBT-0089</td>
                  <td class="px-3 py-3"><p class="font-label text-label-sm text-dark-text">Codipront 10mg Kapsul</p><p class="font-body text-body-sm text-dark-text-muted">Codeine Anhydrate 10 mg</p></td>
                  <td class="px-3 py-3"><span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-dark-controlled-soft text-dark-on-controlled-soft font-label text-label-sm"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">verified_user</span><span>Narkotika</span></span></td>
                  <td class="px-3 py-3 font-body text-body-md text-dark-text">Kapsul</td>
                  <td class="px-3 py-3 text-right"><span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-dark-warning-soft text-dark-on-warning-soft font-label text-label-sm tabular-nums"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">warning</span><span>18 (Menipis)</span></span></td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-dark-text tabular-nums">Rp 12.500</td>
                  <td class="px-3 py-3"><span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-dark-success-soft text-dark-on-success-soft font-label text-label-sm"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span><span>Aktif</span></span></td>
                  <td class="pl-2 pr-4 py-3 text-right"><a role="button" href="{{ route('dashboard.shell') }}" aria-label="Aksi lainnya" class="w-8 h-8 rounded flex items-center justify-center text-dark-text-muted hover:bg-dark-background"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">more_vert</span></a></td>
                </tr>
                <tr>
                  <td class="pl-4 pr-2 py-3"><input id="ui--row_select--r4" name="row_select" type="checkbox" aria-label="Pilih Zypraz" class="row-select w-4 h-4 rounded-sm border-dark-border bg-dark-background text-dark-primary"></td>
                  <td class="px-3 py-3 font-body text-body-sm text-dark-text-muted tabular-nums">OBT-0112</td>
                  <td class="px-3 py-3"><p class="font-label text-label-sm text-dark-text">Zypraz 0,5mg Tablet</p><p class="font-body text-body-sm text-dark-text-muted">Alprazolam 0,5 mg</p></td>
                  <td class="px-3 py-3"><span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-dark-controlled-soft text-dark-on-controlled-soft font-label text-label-sm"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">verified_user</span><span>Psikotropika</span></span></td>
                  <td class="px-3 py-3 font-body text-body-md text-dark-text">Tablet</td>
                  <td class="px-3 py-3 text-right"><span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-dark-danger-soft text-dark-on-danger-soft font-label text-label-sm tabular-nums"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">error</span><span>0 (Habis)</span></span></td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-dark-text tabular-nums">Rp 6.800</td>
                  <td class="px-3 py-3"><span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-dark-success-soft text-dark-on-success-soft font-label text-label-sm"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span><span>Aktif</span></span></td>
                  <td class="pl-2 pr-4 py-3 text-right"><a role="button" href="{{ route('dashboard.shell') }}" aria-label="Aksi lainnya" class="w-8 h-8 rounded flex items-center justify-center text-dark-text-muted hover:bg-dark-background"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">more_vert</span></a></td>
                </tr>
                <tr>
                  <td class="pl-4 pr-2 py-3"><input id="ui--row_select--r5" name="row_select" type="checkbox" aria-label="Pilih Amoxsan" class="row-select w-4 h-4 rounded-sm border-dark-border bg-dark-background text-dark-primary"></td>
                  <td class="px-3 py-3 font-body text-body-sm text-dark-text-muted tabular-nums">OBT-0023</td>
                  <td class="px-3 py-3"><p class="font-label text-label-sm text-dark-text">Amoxsan 500mg Kapsul</p><p class="font-body text-body-sm text-dark-text-muted">Amoxicillin Trihydrate 500 mg</p></td>
                  <td class="px-3 py-3"><span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-dark-info-soft text-dark-on-info-soft font-label text-label-sm"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">medication</span><span>Obat Keras</span></span></td>
                  <td class="px-3 py-3 font-body text-body-md text-dark-text">Kapsul</td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-dark-text tabular-nums">480</td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-dark-text tabular-nums">Rp 4.200</td>
                  <td class="px-3 py-3"><span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-dark-success-soft text-dark-on-success-soft font-label text-label-sm"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span><span>Aktif</span></span></td>
                  <td class="pl-2 pr-4 py-3 text-right"><a role="button" href="{{ route('dashboard.shell') }}" aria-label="Aksi lainnya" class="w-8 h-8 rounded flex items-center justify-center text-dark-text-muted hover:bg-dark-background"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">more_vert</span></a></td>
                </tr>
              </tbody>
            </table>
          </div>
          <footer class="px-6 py-3 border-t border-dark-border flex flex-wrap items-center justify-between gap-3">
            <span class="font-body text-body-sm text-dark-text-muted tabular-nums">Menampilkan 1–25 dari 1.248 obat</span>
            <div class="flex items-center gap-3">
              <select id="ui--per_page" name="per_page" aria-label="Baris per halaman" class="h-9 px-2 rounded border border-dark-border bg-dark-background font-body text-body-sm text-dark-text"><option selected>25 / halaman</option><option>50 / halaman</option></select>
              <div class="flex items-center gap-1">
                <a role="button" href="{{ route('dashboard.shell') }}" disabled class="inline-flex items-center justify-center h-9 px-3 rounded border border-dark-border bg-dark-background text-dark-text-muted font-label text-label-sm cursor-not-allowed">Sebelumnya</a>
                <a role="button" href="{{ route('dashboard.shell') }}" class="inline-flex items-center justify-center h-9 px-3 rounded border border-dark-border bg-dark-background text-dark-text font-label text-label-sm">Berikutnya</a>
              </div>
            </div>
          </footer>
        </section>
      </main>
    </div>
  </div>
<section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-dark-surface border-dark-border text-dark-text"><h2 class="font-title text-title-lg text-dark-text">Field Kontrak API</h2><p class="font-body text-body-sm text-dark-text-muted mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET /products (varian tampilan dark mode dari Data Obat)</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Cari obat, pelanggan, no. faktur (/)</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">global_search</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.global_search</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Cari kode atau nama obat...</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_search</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.product_search</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Semua Kategori</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_category_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.product_category_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Semua Golongan</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_group_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.product_group_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Pilih semua obat</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">row_select</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.row_select</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">25 / halaman</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">per_page</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.per_page</td></tr></tbody></table></div><p class="font-body text-body-sm text-dark-text-muted mt-2">Field sama dengan Data Obat: q, product_category_id, product_group_id, is_active, below_min.</p><p class="font-body text-body-sm text-neutral-600 mt-2">Field kontrak v1 — GET /products: q, product_category_id, product_group_id, is_active, below_min. Product: code, name, generic_name, base_unit_id, product_type, rack_location, min_stock_base, is_taxable, is_active. PUT /product-units/{id}/prices: prices[].</p></section>
    <script>
(function () {
      // Sorot baris mengikuti checkbox: tercentang = hijau (dark primary-soft), tidak tercentang = polos.
      var DarkRows = document.querySelectorAll('.row-select');
      var DarkSelectAll = document.getElementById('products-dark-select-all');
      function syncDarkRow(checkbox) {
        var row = checkbox.closest('tr');
        if (!row) return;
        row.classList.toggle('bg-dark-primary-soft/40', checkbox.checked);
      }
      function syncDarkHeader() {
        if (DarkSelectAll) DarkSelectAll.checked = DarkRows.length > 0 && document.querySelectorAll('.row-select:checked').length === DarkRows.length;
      }
      DarkRows.forEach(function (checkbox) {
        checkbox.addEventListener('change', function () { syncDarkRow(checkbox); syncDarkHeader(); });
        syncDarkRow(checkbox);
      });
      syncDarkHeader();
      if (DarkSelectAll) {
        DarkSelectAll.addEventListener('change', function () {
          DarkRows.forEach(function (c) { c.checked = DarkSelectAll.checked; syncDarkRow(c); });
        });
      }
    })();
    </script>
</body>
</html>
