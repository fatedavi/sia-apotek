<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemilik (Mobile) — SIA Apotek</title>
    @include('layouts.partials.tailwind')
</head>
<body class="bg-background text-on-background font-body antialiased">
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/dashboard-pemilik-mobile.html. Tidak terhubung ke API/database. --}}

  <!-- MOCKUP NAV: tautan HTML antar halaman -->
<nav aria-label="Navigasi Mockup" class="sticky top-0 z-50 border-b border-outline bg-surface font-body text-body-sm" style="font-family:Inter,system-ui,sans-serif">
  <div class="mx-auto flex max-w-[1440px] items-center gap-md px-lg py-xs">
    <a href="{{ route('dashboard.shell') }}" class="shrink-0 font-label text-label-lg font-bold text-primary-dark">SIA Apotek Mockup</a>
    <a href="{{ route('dashboard.shell') }}" class="px-md py-sm rounded hover:bg-background">Beranda</a>
    <details class="relative">
      <summary class="cursor-pointer list-none rounded border border-outline bg-surface px-md py-sm hover:bg-background">Daftar Layar ▾</summary>
      <div class="absolute left-0 top-full z-50 mt-xs max-h-[70vh] w-72 overflow-y-auto rounded-md border border-outline bg-surface py-xs shadow-lg">
        <div class="py-xs"><p class="px-lg pt-xs pb-xs font-label text-label-sm uppercase tracking-wide text-neutral-400">Akses</p><a href="{{ route('login') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Masuk</a><a href="{{ route('pilih-cabang') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Pilih Cabang</a></div><div class="py-xs"><p class="px-lg pt-xs pb-xs font-label text-label-sm uppercase tracking-wide text-neutral-400">Utama</p><a href="{{ route('dashboard.shell') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Dashboard</a><a href="{{ route('dashboard') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Dashboard Pemilik</a><a href="#" onclick="return false;" aria-current="page" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Dashboard Pemilik (Mobile)</a></div><div class="py-xs"><p class="px-lg pt-xs pb-xs font-label text-label-sm uppercase tracking-wide text-neutral-400">Penjualan</p><a href="{{ route('penjualan.kasir') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Kasir (POS)</a><a href="{{ route('penjualan.retur') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Retur Penjualan</a><a href="{{ route('penjualan.berhasil') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Pembayaran Berhasil + Struk</a><a href="{{ route('laporan.pergantian-shift') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Laporan Pergantian Shift</a><a href="{{ route('shift.modal') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Modal Buka/Tutup Shift</a></div><div class="py-xs"><p class="px-lg pt-xs pb-xs font-label text-label-sm uppercase tracking-wide text-neutral-400">Pembelian</p><a href="{{ route('inventory.defecta') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Daftar Obat Defecta</a><a href="{{ route('pembelian.purchase-order') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Purchase Order</a><a href="{{ route('pembelian.faktur') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Pembelian / Penerimaan Faktur</a></div><div class="py-xs"><p class="px-lg pt-xs pb-xs font-label text-label-sm uppercase tracking-wide text-neutral-400">Stok</p><a href="{{ route('inventory.batch') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Stok per Batch + Kartu Stok</a><a href="{{ route('inventory.opname') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Stok Opname</a></div><div class="py-xs"><p class="px-lg pt-xs pb-xs font-label text-label-sm uppercase tracking-wide text-neutral-400">Resep dan Layanan</p><a href="{{ route('resep.pelayanan') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Pelayanan Resep</a></div><div class="py-xs"><p class="px-lg pt-xs pb-xs font-label text-label-sm uppercase tracking-wide text-neutral-400">Master Data</p><a href="{{ route('master.produk') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Data Obat</a><a href="{{ route('master.produk-baru') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Tambah Obat</a><a href="{{ route('master.pelanggan-detail') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Detail Pelanggan</a><a href="{{ route('master.produk-import') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Import Data Obat dari Excel</a><a href="{{ route('master.produk-gelap') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Data Obat (Mode Gelap)</a><a href="{{ route('master.produk-tablet') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Data Obat (Tablet 1024px)</a></div><div class="py-xs"><p class="px-lg pt-xs pb-xs font-label text-label-sm uppercase tracking-wide text-neutral-400">Keuangan</p><a href="{{ route('keuangan.hutang') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Pembayaran Hutang</a><a href="{{ route('keuangan.piutang') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Penerimaan Piutang</a><a href="{{ route('keuangan.jurnal') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Jurnal Umum</a><a href="{{ route('laporan.laba-rugi') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Laporan Laba Rugi</a></div><div class="py-xs"><p class="px-lg pt-xs pb-xs font-label text-label-sm uppercase tracking-wide text-neutral-400">Pengaturan</p><a href="{{ route('pengaturan') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Pengaturan</a><a href="{{ route('pengguna-dan-peran') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Pengguna dan Peran</a><a href="{{ route('log-aktivitas') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Log Aktivitas</a></div><div class="py-xs"><p class="px-lg pt-xs pb-xs font-label text-label-sm uppercase tracking-wide text-neutral-400">Platform</p><a href="{{ route('admin.super-admin') }}" class="block px-lg py-xs text-body-sm hover:bg-primary-soft hover:text-primary-dark">Super Admin Apotek</a></div>
      </div>
    </details>
    <span class="ml-auto hidden lg:inline text-neutral-600">Dashboard Pemilik (Mobile)</span>
    <div class="flex items-center gap-xs"><a href="{{ route('dashboard') }}" class="px-md py-sm rounded border border-outline bg-surface hover:bg-background">← Sebelumnya</a><a href="{{ route('penjualan.kasir') }}" class="px-md py-sm rounded border border-outline bg-surface hover:bg-background">Berikutnya →</a></div>
  </div>
</nav>
<!-- /MOCKUP NAV -->
  <div class="min-h-[884px] max-w-[390px] mx-auto bg-background flex flex-col pb-24" data-stitch-vh="min-h-[884px]===min-h-screen">
    <!-- Mobile Top Bar -->
    <header class="h-14 bg-surface border-b border-outline px-lg flex items-center justify-between gap-sm sticky top-0 z-10">
      <div class="flex items-center gap-sm min-w-0">
        <div class="w-8 h-8 rounded bg-primary flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[18px] text-surface" aria-hidden="true">local_pharmacy</span>
        </div>
        <select aria-label="Pilih Cabang" class="h-9 pl-sm pr-lg rounded border border-outline bg-background font-label text-label-sm text-neutral-900">
          <option selected>Cabang Pusat</option>
          <option>Cabang Selatan</option>
          <option>Semua Cabang</option>
        </select>
      </div>
      <div class="flex items-center gap-sm shrink-0">
        <a role="button" href="{{ route('dashboard') }}" aria-label="Notifikasi" class="relative w-9 h-9 rounded flex items-center justify-center text-neutral-600">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">notifications</span>
          <span class="absolute top-0 right-0 inline-flex items-center justify-center min-w-5 h-5 px-xs rounded-full bg-danger text-on-danger font-label text-label-sm tabular-nums">3</span>
        </a>
        <div class="w-8 h-8 rounded-full bg-primary-soft text-on-primary-soft flex items-center justify-center font-label text-label-sm">RK</div>
      </div>
    </header>

    <!-- Main Mobile Content -->
    <main class="flex-1 px-lg py-lg flex flex-col gap-lg">
      <!-- Page Title -->
      <div class="flex items-center justify-between gap-sm">
        <div>
          <h1 data-design-text-token="headline-md" class="font-headline text-headline-md text-neutral-900">Dashboard Pemilik</h1>
          <p class="font-body text-body-sm text-neutral-600">Ringkasan • 03 Des 2026</p>
        </div>
        <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">Shift Buka</span>
      </div>

      <!-- Horizontally Scrollable KPI Cards -->
      <section aria-label="Metrik Utama" class="-mx-lg px-lg flex gap-md overflow-x-auto pb-xs snap-x">
        <article class="min-w-[200px] shrink-0 snap-start bg-surface border border-outline rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-xs">
          <span class="font-label text-label-sm text-neutral-600">Penjualan — GET /sales?from&amp;to</span>
          <p class="font-headline text-headline-md text-neutral-900 tabular-nums">Rp 18.450.000</p>
          <span class="font-body text-body-sm text-on-success-soft">+12,4% vs kemarin</span>
        </article>
        <article class="min-w-[180px] shrink-0 snap-start bg-surface border border-outline rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-xs">
          <span class="font-label text-label-sm text-neutral-600">Jumlah Transaksi</span>
          <p class="font-headline text-headline-md text-neutral-900 tabular-nums">142</p>
          <span class="font-body text-body-sm text-on-success-soft">+8% vs kemarin</span>
        </article>
        <article class="min-w-[200px] shrink-0 snap-start bg-surface border border-outline rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-xs">
          <span class="font-label text-label-sm text-neutral-600">Laba Kotor — Di luar API v1</span>
          <p class="font-headline text-headline-md text-neutral-900 tabular-nums">Rp 4.920.000</p>
          <span class="font-body text-body-sm text-on-success-soft">Margin 26,7%</span>
        </article>
        <article class="min-w-[200px] shrink-0 snap-start bg-surface border border-outline rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-xs">
          <span class="font-label text-label-sm text-neutral-600">Hutang Jatuh Tempo</span>
          <p class="font-headline text-headline-md text-on-danger-soft tabular-nums">Rp 6.200.000</p>
          <span class="font-body text-body-sm text-neutral-600">2 faktur PBF</span>
        </article>
      </section>

      <!-- Compact Sales Line Chart -->
      <section class="bg-surface border border-outline rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-md">
        <div class="flex items-center justify-between gap-sm">
          <div>
            <h2 class="font-title text-title-lg text-neutral-900">Tren — GET /sales?from&amp;to</h2>
            <p class="font-body text-body-sm text-neutral-600">Total Rp 118.400.000</p>
          </div>
          <span class="font-label text-label-sm text-primary-dark">Lihat detail</span>
        </div>
        <div class="w-full h-36 flex flex-col justify-between">
          <svg viewBox="0 0 320 100" class="w-full h-28 overflow-visible" role="img" aria-label="Grafik tren penjualan 7 hari terakhir">
            <line x1="0" y1="25" x2="320" y2="25" stroke="#E2E8F0" stroke-dasharray="3 3"></line>
            <line x1="0" y1="55" x2="320" y2="55" stroke="#E2E8F0" stroke-dasharray="3 3"></line>
            <line x1="0" y1="85" x2="320" y2="85" stroke="#E2E8F0"></line>
            <polygon points="10,72 60,58 110,64 160,42 210,48 260,28 310,18 310,85 10,85" fill="#F0FDFA"></polygon>
            <polyline fill="none" stroke="#0D9488" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" points="10,72 60,58 110,64 160,42 210,48 260,28 310,18"></polyline>
            <circle cx="310" cy="18" r="4" fill="#0D9488"></circle>
          </svg>
          <div class="flex justify-between px-xs font-body text-body-sm text-neutral-600">
            <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
          </div>
        </div>
      </section>

      <!-- Alert List -->
      <section class="bg-surface border border-outline rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-md">
        <h2 class="font-title text-title-lg text-neutral-900">Peringatan Penting</h2>
        <div class="flex flex-col divide-y divide-outline">
          <a href="{{ route('inventory.defecta') }}" class="py-md flex items-center justify-between gap-md">
            <div class="flex items-center gap-md">
              <div class="w-10 h-10 rounded bg-warning-soft text-on-warning-soft flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">inventory_2</span>
              </div>
              <div>
                <p class="font-label text-label-sm text-neutral-900">GET /products?below_min=true</p>
                <p class="font-body text-body-sm text-neutral-600">Produk below_min (GET /products?below_min=true)</p>
              </div>
            </div>
            <span class="material-symbols-outlined text-[20px] text-neutral-600" aria-hidden="true">chevron_right</span>
          </a>
          <a href="{{ route('inventory.batch') }}" class="py-md flex items-center justify-between gap-md">
            <div class="flex items-center gap-md">
              <div class="w-10 h-10 rounded bg-warning-soft text-on-warning-soft flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">schedule</span>
              </div>
              <div>
                <p class="font-label text-label-sm text-neutral-900">Segera Kedaluwarsa</p>
                <p class="font-body text-body-sm text-neutral-600">8 batch ED dalam 90 hari</p>
              </div>
            </div>
            <span class="material-symbols-outlined text-[20px] text-neutral-600" aria-hidden="true">chevron_right</span>
          </a>
          <a href="{{ route('keuangan.hutang') }}" class="py-md flex items-center justify-between gap-md">
            <div class="flex items-center gap-md">
              <div class="w-10 h-10 rounded bg-danger-soft text-on-danger-soft flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">receipt_long</span>
              </div>
              <div>
                <p class="font-label text-label-sm text-neutral-900">Hutang Jatuh Tempo</p>
                <p class="font-body text-body-sm text-neutral-600">2 faktur senilai Rp 6.200.000</p>
              </div>
            </div>
            <span class="material-symbols-outlined text-[20px] text-neutral-600" aria-hidden="true">chevron_right</span>
          </a>
        </div>
      </section>
    </main>

    <!-- Bottom Tab Bar -->
    <nav aria-label="Navigasi Bawah" class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-[390px] bg-surface border-t border-outline px-sm py-xs grid grid-cols-5 z-20">
      <a href="{{ route('dashboard.shell') }}" aria-current="page" class="flex flex-col items-center justify-center py-xs text-primary-dark">
        <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">home</span>
        <span class="font-label text-label-sm">Beranda</span>
      </a>
      <a href="{{ route('penjualan.kasir') }}" class="flex flex-col items-center justify-center py-xs text-neutral-600">
        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">point_of_sale</span>
        <span class="font-body text-body-sm">Penjualan</span>
      </a>
      <a href="{{ route('inventory.batch') }}" class="flex flex-col items-center justify-center py-xs text-neutral-600">
        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">inventory_2</span>
        <span class="font-body text-body-sm">Stok</span>
      </a>
      <a href="{{ route('laporan.laba-rugi') }}" class="flex flex-col items-center justify-center py-xs text-neutral-600">
        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">bar_chart</span>
        <span class="font-body text-body-sm">Laporan</span>
      </a>
      <a href="{{ route('dashboard.shell') }}" class="flex flex-col items-center justify-center py-xs text-neutral-600">
        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
        <span class="font-body text-body-sm">Lainnya</span>
      </a>
    </nav>
  </div>
<section class="mt-xl border rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-xs">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET /sales; GET /products?below_min=true; GET /reports/top-selling-products; GET /stock/batches</strong></p><p class="font-body text-body-sm text-neutral-600 mt-sm">Varian mobile dari Dashboard Pemilik; metrik di luar endpoint v1 ditandai badge pada mockup.</p><p class="font-body text-body-sm text-neutral-600 mt-sm">Metrik dari endpoint v1: GET /sales?from&amp;to, GET /products?below_min=true, GET /reports/top-selling-products, GET /stock/batches, GET /payables?overdue=true.</p></section>
</body>
</html>
