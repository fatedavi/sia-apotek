@extends('layouts.app')

@section('title', 'Dashboard Pemilik')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/dashboard-pemilik.html. Tidak terhubung ke API/database. --}}
    
        <!-- Page Header with Date Range & Branch Filter -->
        <div class="flex flex-wrap items-end justify-between gap-4">
          <div class="flex flex-col gap-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
              <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a>
              <span aria-hidden="true">/</span>
              <span class="text-neutral-900 font-medium">Dashboard</span>
            </nav>
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Dashboard</h1>
          </div>

          <!-- Filter Bar: Date Range & Branch -->
          <div class="flex flex-wrap items-center gap-3">
            <label class="flex items-center gap-2 bg-surface border border-outline rounded px-3 h-10">
              <span class="material-symbols-outlined text-[18px] text-neutral-600" aria-hidden="true">calendar_today</span>
              <select id="ui--date_range" name="date_range" aria-label="Pilih rentang tanggal" class="border-0 bg-transparent p-0 pr-6 font-body text-body-md text-neutral-900 focus:ring-0">
                <option selected>Hari Ini (03 Des 2026)</option>
                <option>7 Hari Terakhir</option>
                <option>30 Hari Terakhir</option>
                <option>Bulan Ini</option>
              </select>
            </label>

            <label class="flex items-center gap-2 bg-surface border border-outline rounded px-3 h-10">
              <span class="material-symbols-outlined text-[18px] text-neutral-600" aria-hidden="true">storefront</span>
              <select id="ui--branch_id" name="branch_id" aria-label="Filter cabang" class="border-0 bg-transparent p-0 pr-6 font-body text-body-md text-neutral-900 focus:ring-0">
                <option selected>Semua Cabang (3)</option>
                <option>Cabang Pusat — Sudirman</option>
                <option>Cabang Kemang</option>
                <option>Cabang Kelapa Gading</option>
              </select>
            </label>
          </div>
        </div>

        <!-- Row of 4 KPI Tiles -->
        <section aria-label="Ringkasan KPI" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-stretch">
          <article data-component-id="card-kpi" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col justify-between gap-2">
            <div class="flex items-center justify-between gap-2">
              <span data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600">Penjualan Hari Ini — GET /sales?from&amp;to</span>
              <span class="material-symbols-outlined text-[20px] text-primary-dark" aria-hidden="true">payments</span>
            </div>
            <p data-design-text-token="display-lg" class="font-display text-display-lg text-neutral-900 tabular-nums">Rp 18.450.000</p>
            <div class="flex items-center gap-1 font-label text-label-sm text-on-success-soft">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">trending_up</span>
              <span data-design-text-token="label-sm">+12,4% vs kemarin</span>
            </div>
          </article>

          <article data-component-id="card-kpi" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col justify-between gap-2">
            <div class="flex items-center justify-between gap-2">
              <span data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600">Jumlah Transaksi</span>
              <span class="material-symbols-outlined text-[20px] text-primary-dark" aria-hidden="true">receipt_long</span>
            </div>
            <p data-design-text-token="display-lg" class="font-display text-display-lg text-neutral-900 tabular-nums">142</p>
            <div class="flex items-center gap-1 font-label text-label-sm text-on-success-soft">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">trending_up</span>
              <span data-design-text-token="label-sm">+8 transaksi vs kemarin</span>
            </div>
          </article>

          <article data-component-id="card-kpi" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col justify-between gap-2">
            <div class="flex items-center justify-between gap-2">
              <span data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600">Laba Kotor — Di luar API v1</span>
              <span class="material-symbols-outlined text-[20px] text-primary-dark" aria-hidden="true">account_balance</span>
            </div>
            <p data-design-text-token="display-lg" class="font-display text-display-lg text-neutral-900 tabular-nums">Rp 4.980.000</p>
            <div class="flex items-center gap-1 font-label text-label-sm text-on-success-soft">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">trending_up</span>
              <span data-design-text-token="label-sm">+9,1% vs kemarin</span>
            </div>
          </article>

          <article data-component-id="card-kpi" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col justify-between gap-2">
            <div class="flex items-center justify-between gap-2">
              <span data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600">Hutang Jatuh Tempo</span>
              <span class="material-symbols-outlined text-[20px] text-on-warning-soft" aria-hidden="true">event_busy</span>
            </div>
            <p data-design-text-token="display-lg" class="font-display text-display-lg text-neutral-900 tabular-nums">Rp 6.200.000</p>
            <div class="flex items-center gap-1 font-label text-label-sm text-on-danger-soft">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_upward</span>
              <span data-design-text-token="label-sm">+Rp 1.400.000 vs kemarin</span>
            </div>
          </article>
        </section>

        <!-- 8-col Line Chart + 4-col Top 5 Products -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
          <!-- 8 Columns: Tren Penjualan — GET /sales?from&to -->
          <article class="lg:col-span-8 bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col justify-between gap-4">
            <header class="flex items-center justify-between gap-3">
              <div>
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-neutral-900">Tren Penjualan — GET /sales?from&amp;to</h2>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600">Perbandingan omzet harian (Rp) terhadap rata-rata bulan lalu</p>
              </div>
              <a role="button" href="{{ route('laporan.laba-rugi') }}" class="inline-flex items-center gap-1 h-9 px-3 rounded border border-outline bg-surface text-neutral-900 font-label text-label-sm hover:bg-background">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">table_chart</span>
                <span data-design-text-token="label-sm">Lihat Tabel</span>
              </a>
            </header>

            <!-- Clean SVG Line Chart with Axes -->
            <div class="w-full">
              <svg viewBox="0 0 720 240" class="w-full h-56 overflow-visible" role="img" aria-label="Grafik tren penjualan 30 hari terakhir">
                <!-- Y-axis gridlines & labels -->
                <line x1="64" y1="20" x2="700" y2="20" class="stroke-outline" stroke-dasharray="4 4"></line>
                <text x="56" y="24" text-anchor="end" class="fill-neutral-600" font-size="11" font-family="Inter, sans-serif">25 jt</text>

                <line x1="64" y1="70" x2="700" y2="70" class="stroke-outline" stroke-dasharray="4 4"></line>
                <text x="56" y="74" text-anchor="end" class="fill-neutral-600" font-size="11" font-family="Inter, sans-serif">20 jt</text>

                <line x1="64" y1="120" x2="700" y2="120" class="stroke-outline" stroke-dasharray="4 4"></line>
                <text x="56" y="124" text-anchor="end" class="fill-neutral-600" font-size="11" font-family="Inter, sans-serif">15 jt</text>

                <line x1="64" y1="170" x2="700" y2="170" class="stroke-outline" stroke-dasharray="4 4"></line>
                <text x="56" y="174" text-anchor="end" class="fill-neutral-600" font-size="11" font-family="Inter, sans-serif">10 jt</text>

                <line x1="64" y1="210" x2="700" y2="210" class="stroke-outline"></line>
                <text x="56" y="214" text-anchor="end" class="fill-neutral-600" font-size="11" font-family="Inter, sans-serif">0</text>

                <!-- Comparison Series (Slate 400 dashed) -->
                <polyline fill="none" stroke="#94A3B8" stroke-width="2" stroke-dasharray="5 5" points="64,150 130,142 196,155 262,135 328,140 394,128 460,132 526,118 592,125 658,112 700,115"></polyline>

                <!-- Main Series (Teal 600) -->
                <polyline fill="none" stroke="#0D9488" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round" points="64,135 130,120 196,128 262,102 328,110 394,88 460,96 526,74 592,82 658,64 700,56"></polyline>

                <!-- Data points -->
                <circle cx="64" cy="135" r="3.5" fill="#0D9488"></circle>
                <circle cx="262" cy="102" r="3.5" fill="#0D9488"></circle>
                <circle cx="394" cy="88" r="3.5" fill="#0D9488"></circle>
                <circle cx="526" cy="74" r="3.5" fill="#0D9488"></circle>
                <circle cx="700" cy="56" r="4.5" fill="#0D9488" stroke="#FFFFFF" stroke-width="2"></circle>

                <!-- X-axis labels -->
                <text x="64" y="230" text-anchor="start" class="fill-neutral-600" font-size="11" font-family="Inter, sans-serif">04 Nov</text>
                <text x="220" y="230" text-anchor="middle" class="fill-neutral-600" font-size="11" font-family="Inter, sans-serif">11 Nov</text>
                <text x="380" y="230" text-anchor="middle" class="fill-neutral-600" font-size="11" font-family="Inter, sans-serif">18 Nov</text>
                <text x="540" y="230" text-anchor="middle" class="fill-neutral-600" font-size="11" font-family="Inter, sans-serif">25 Nov</text>
                <text x="700" y="230" text-anchor="end" class="fill-neutral-600" font-size="11" font-family="Inter, sans-serif">03 Des</text>
              </svg>
            </div>

            <!-- Legend -->
            <div class="flex items-center gap-6 pt-2 border-t border-outline">
              <div class="flex items-center gap-2">
                <span class="w-3 h-0.5 bg-primary inline-block" aria-hidden="true"></span>
                <span data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600">Periode Berjalan</span>
              </div>
              <div class="flex items-center gap-2">
                <span class="w-3 h-0.5 bg-neutral-400 inline-block" aria-hidden="true"></span>
                <span data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600">30 Hari Sebelumnya</span>
              </div>
            </div>
          </article>

          <!-- 4 Columns: Obat Terlaris Top 5 -->
          <article class="lg:col-span-4 bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-4">
            <header class="flex items-center justify-between gap-2">
              <div>
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-neutral-900">Obat Terlaris</h2>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600">GET /reports/top-selling-products?from&amp;to&amp;limit=5</p>
              </div>
              <a href="{{ route('inventory.defecta') }}" data-design-text-token="label-sm" class="font-label text-label-sm text-primary-dark hover:underline">Lihat semua</a>
            </header>

            <ol class="flex flex-col divide-y divide-outline">
              <li class="py-3 flex items-center justify-between gap-3">
                <div class="min-w-0">
                  <p data-design-text-token="label-sm" class="font-label text-label-sm text-neutral-900 truncate">Paracetamol 500mg Strip</p>
                  <p data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600 tabular-nums">86 strip terjual</p>
                </div>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-neutral-900 tabular-nums shrink-0">Rp 860.000</span>
              </li>
              <li class="py-3 flex items-center justify-between gap-3">
                <div class="min-w-0">
                  <p data-design-text-token="label-sm" class="font-label text-label-sm text-neutral-900 truncate">Amoxicillin 500mg Kaplet</p>
                  <p data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600 tabular-nums">54 strip terjual</p>
                </div>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-neutral-900 tabular-nums shrink-0">Rp 810.000</span>
              </li>
              <li class="py-3 flex items-center justify-between gap-3">
                <div class="min-w-0">
                  <p data-design-text-token="label-sm" class="font-label text-label-sm text-neutral-900 truncate">Vitamin C 1000mg Hisap</p>
                  <p data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600 tabular-nums">38 botol terjual</p>
                </div>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-neutral-900 tabular-nums shrink-0">Rp 1.330.000</span>
              </li>
              <li class="py-3 flex items-center justify-between gap-3">
                <div class="min-w-0">
                  <p data-design-text-token="label-sm" class="font-label text-label-sm text-neutral-900 truncate">Omeprazole 20mg Kapsul</p>
                  <p data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600 tabular-nums">31 strip terjual</p>
                </div>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-neutral-900 tabular-nums shrink-0">Rp 775.000</span>
              </li>
              <li class="pt-3 flex items-center justify-between gap-3">
                <div class="min-w-0">
                  <p data-design-text-token="label-sm" class="font-label text-label-sm text-neutral-900 truncate">Cetirizine 10mg Tablet</p>
                  <p data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600 tabular-nums">29 strip terjual</p>
                </div>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-neutral-900 tabular-nums shrink-0">Rp 435.000</span>
              </li>
            </ol>
          </article>
        </section>

        <!-- Three Alert Cards -->
        <section aria-label="Peringatan Stok dan Kedaluwarsa" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-stretch">
          <!-- GET /products?below_min=true (Amber) -->
          <article class="bg-surface border border-outline border-l-4 border-l-warning rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex items-center justify-between gap-3">
            <div class="flex flex-col gap-1">
              <div class="flex items-center gap-1">
                <span class="material-symbols-outlined text-[18px] text-on-warning-soft" aria-hidden="true">inventory</span>
                <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-neutral-900">GET /products?below_min=true</h3>
              </div>
              <p data-design-text-token="display-lg" class="font-display text-display-lg text-neutral-900 tabular-nums">14 <span class="font-body text-body-md text-neutral-600 font-normal">item</span></p>
            </div>
            <a href="{{ route('inventory.defecta') }}" data-design-text-token="label-sm" class="font-label text-label-sm text-primary-dark hover:underline shrink-0">Lihat semua</a>
          </article>

          <!-- Segera Kedaluwarsa (Amber) -->
          <article class="bg-surface border border-outline border-l-4 border-l-warning rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex items-center justify-between gap-3">
            <div class="flex flex-col gap-1">
              <div class="flex items-center gap-1">
                <span class="material-symbols-outlined text-[18px] text-on-warning-soft" aria-hidden="true">schedule</span>
                <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-neutral-900">Segera Kedaluwarsa</h3>
              </div>
              <p data-design-text-token="display-lg" class="font-display text-display-lg text-neutral-900 tabular-nums">9 <span class="font-body text-body-md text-neutral-600 font-normal">batch</span></p>
            </div>
            <a href="{{ route('inventory.defecta') }}" data-design-text-token="label-sm" class="font-label text-label-sm text-primary-dark hover:underline shrink-0">Lihat semua</a>
          </article>

          <!-- Sudah Kedaluwarsa (Red) -->
          <article class="bg-surface border border-outline border-l-4 border-l-danger rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex items-center justify-between gap-3">
            <div class="flex flex-col gap-1">
              <div class="flex items-center gap-1">
                <span class="material-symbols-outlined text-[18px] text-on-danger-soft" aria-hidden="true">error</span>
                <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-neutral-900">Sudah Kedaluwarsa</h3>
              </div>
              <p data-design-text-token="display-lg" class="font-display text-display-lg text-on-danger-soft tabular-nums">3 <span class="font-body text-body-md text-neutral-600 font-normal">batch</span></p>
            </div>
            <a href="{{ route('inventory.defecta') }}" data-design-text-token="label-sm" class="font-label text-label-sm text-primary-dark hover:underline shrink-0">Lihat semua</a>
          </article>
        </section>

        <!-- Bottom Table: Ringkasan Shift — Di luar API v1 -->
        <section class="bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
          <header class="px-6 py-4 border-b border-outline flex items-center justify-between gap-3">
            <div>
              <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-neutral-900">Ringkasan Shift — Di luar API v1</h2>
              <p data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600">Di luar API v1: rekap shift</p>
            </div>
            <a href="{{ route('shift.modal') }}" data-design-text-token="label-sm" class="font-label text-label-sm text-primary-dark hover:underline">Kelola Shift</a>
          </header>

          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-outline bg-background">
                  <th class="px-6 py-3 font-label text-label-sm text-neutral-600">Kasir</th>
                  <th class="px-4 py-3 font-label text-label-sm text-neutral-600">Jam Buka</th>
                  <th class="px-4 py-3 font-label text-label-sm text-neutral-600 text-right">Total Penjualan</th>
                  <th class="px-4 py-3 font-label text-label-sm text-neutral-600 text-right">Selisih Kas</th>
                  <th class="px-6 py-3 font-label text-label-sm text-neutral-600">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline">
                <tr class="hover:bg-background">
                  <td class="px-6 py-3 font-body text-body-md text-neutral-900">Dewi Lestari (Cabang Pusat)</td>
                  <td class="px-4 py-3 font-body text-body-md text-neutral-600 tabular-nums">08:00</td>
                  <td class="px-4 py-3 font-body text-body-md text-neutral-900 text-right tabular-nums">Rp 9.240.000</td>
                  <td class="px-4 py-3 font-body text-body-md text-neutral-600 text-right tabular-nums">Rp 0</td>
                  <td class="px-6 py-3">
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">
                      <span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span>
                      <span>Shift Buka</span>
                    </span>
                  </td>
                </tr>
                <tr class="hover:bg-background">
                  <td class="px-6 py-3 font-body text-body-md text-neutral-900">Budi Santoso (Cabang Kemang)</td>
                  <td class="px-4 py-3 font-body text-body-md text-neutral-600 tabular-nums">08:05</td>
                  <td class="px-4 py-3 font-body text-body-md text-neutral-900 text-right tabular-nums">Rp 5.610.000</td>
                  <td class="px-4 py-3 font-body text-body-md text-neutral-600 text-right tabular-nums">Rp 0</td>
                  <td class="px-6 py-3">
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">
                      <span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span>
                      <span>Shift Buka</span>
                    </span>
                  </td>
                </tr>
                <tr class="hover:bg-background">
                  <td class="px-6 py-3 font-body text-body-md text-neutral-900">Siti Rahmawati (Cabang Kelapa Gading)</td>
                  <td class="px-4 py-3 font-body text-body-md text-neutral-600 tabular-nums">07:30</td>
                  <td class="px-4 py-3 font-body text-body-md text-neutral-900 text-right tabular-nums">Rp 3.600.000</td>
                  <td class="px-4 py-3 font-body text-body-md text-on-danger-soft text-right tabular-nums">-Rp 15.000</td>
                  <td class="px-6 py-3">
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-background text-neutral-600 border border-outline font-label text-label-sm">
                      <span class="w-2 h-2 rounded-full bg-neutral-400" aria-hidden="true"></span>
                      <span>Shift Tutup</span>
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET /sales; GET /products?below_min=true; GET /reports/top-selling-products; GET /stock/batches</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Hari Ini (03 Des 2026)</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">date_range</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.date_range</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Semua Cabang (3)</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">branch_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.branch_id</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">Metrik selain dari endpoint tersebut (ditandai badge Di luar API v1 pada mockup) tidak memiliki sumber kontrak v1. Laporan v1: top-selling, slow-moving, expiring-batches, below-cost-sales.</p><p class="font-body text-body-sm text-neutral-600 mt-2">Metrik dari endpoint v1: GET /sales?from&amp;to, GET /products?below_min=true, GET /reports/top-selling-products (from, to, limit, order_by=qty|revenue|profit, product_category_id), GET /stock/batches (expiring_within_days, expired), GET /payables?overdue=true.</p></section>
@endsection
