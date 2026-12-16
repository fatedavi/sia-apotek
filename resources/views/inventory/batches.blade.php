@extends('layouts.app')

@section('title', 'Stok per Batch')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/stok-per-batch.html. Tidak terhubung ke API/database. --}}
    
        <div class="flex flex-wrap items-end justify-between gap-lg">
          <div class="flex flex-col gap-xs">
            <nav aria-label="Breadcrumb" class="flex items-center gap-xs font-body text-body-sm text-neutral-600">
              <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
              <a href="#" onclick="return false;" class="hover:text-primary-dark">Stok</a><span aria-hidden="true">/</span>
              <span class="text-neutral-900 font-medium">Stok per Batch</span>
            </nav>
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Stok per Batch</h1><div><label class="inline-flex items-center gap-sm"><input type="checkbox"> <span class="font-label text-label-sm">expired / include_empty — expiring_within_days</span></label></div>
          </div>

          <a role="button" href="#" onclick="return false;" id="open-kartu-btn" class="inline-flex items-center gap-sm h-10 px-lg rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">history</span>
            <span>Kartu Stok</span>
          </a>
        </div>

        <!-- Summary Row of 3 Tiles -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-lg">
          <article class="bg-surface border border-outline rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
            <p class="font-body text-body-sm text-neutral-600">Total Nilai Stok</p>
            <p class="font-display text-display-lg text-neutral-900 tabular-nums mt-xs">Rp 284.650.000</p>
          </article>
          <article class="bg-surface border border-outline rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
            <p class="font-body text-body-sm text-neutral-600">Item Segera ED (&lt; 3 Bulan)</p>
            <p class="font-display text-display-lg text-on-warning-soft tabular-nums mt-xs">9 batch</p>
          </article>
          <article class="bg-surface border border-outline rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
            <p class="font-body text-body-sm text-neutral-600">Item Kedaluwarsa</p>
            <p class="font-display text-display-lg text-on-danger-soft tabular-nums mt-xs">3 batch</p>
          </article>
        </section>

        <!-- Underline Tabs & Filters -->
        <div class="flex flex-col gap-md">
          <div class="border-b border-outline flex items-center gap-xl">
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center pb-md border-b-2 border-primary font-label text-label-lg text-primary-dark">Semua</a>
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center pb-md font-body text-body-md text-neutral-600 hover:text-neutral-900">Segera Kedaluwarsa</a>
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center pb-md font-body text-body-md text-neutral-600 hover:text-neutral-900">Kedaluwarsa</a>
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center pb-md font-body text-body-md text-neutral-600 hover:text-neutral-900">Stok Menipis</a>
          </div>

          <div class="flex flex-wrap items-center gap-md">
            <select aria-label="Filter Gudang" class="h-10 px-md rounded border border-outline bg-surface font-body text-body-md"><option>Semua Gudang</option><option>Gudang Utama</option><option>Etalase Kasir</option></select>
            <select aria-label="product_id" class="h-10 px-md rounded border border-outline bg-surface font-body text-body-md"><option>Semua Kategori</option><option>Antibiotik</option><option>Analgesik</option></select>
            <select aria-label="warehouse_id" class="h-10 px-md rounded border border-outline bg-surface font-body text-body-md"><option>Semua Golongan</option><option>Obat Bebas</option><option>Obat Keras</option></select>
            <select aria-label="Filter Rentang ED" class="h-10 px-md rounded border border-outline bg-surface font-body text-body-md"><option>Semua Rentang ED</option><option>&lt; 3 Bulan</option><option>&lt; 6 Bulan</option></select>
          </div>
        </div>

        <!-- Batch Table -->
        <section class="bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-background border-b border-outline">
                  <th class="px-md py-md font-label text-label-sm text-neutral-600">Nama Obat</th>
                  <th class="px-sm py-md font-label text-label-sm text-neutral-600">No. Batch</th>
                  <th class="px-sm py-md font-label text-label-sm text-neutral-600">Tanggal ED</th>
                  <th class="px-sm py-md font-label text-label-sm text-neutral-600">Gudang</th>
                  <th class="px-sm py-md font-label text-label-sm text-neutral-600">status</th>
                  <th class="px-sm py-md font-label text-label-sm text-neutral-600 text-right">Qty</th>
                  <th class="px-sm py-md font-label text-label-sm text-neutral-600 text-right">Harga Beli</th>
                  <th class="px-sm py-md font-label text-label-sm text-neutral-600 text-right">Nilai Stok</th>
                  <th class="px-sm py-md font-label text-label-sm text-neutral-600">Status</th>
                  <th class="px-md py-md w-10"><span class="sr-only">Aksi</span></th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline">
                <tr class="hover:bg-background">
                  <td class="px-md py-md font-label text-label-sm text-neutral-900">Sanmol 500mg Tablet</td>
                  <td class="px-sm py-md font-body text-body-sm text-neutral-600 tabular-nums">S260412</td>
                  <td class="px-sm py-md">
                    <div class="flex items-center gap-xs tabular-nums">
                      <span class="font-body text-body-sm text-neutral-900">15 Feb 2027</span>
                      <span class="px-sm py-xs rounded-full bg-warning-soft text-on-warning-soft font-label text-label-sm">2 bln</span>
                    </div>
                  </td>
                  <td class="px-sm py-md font-body text-body-sm text-neutral-600">Gudang Utama</td>
                  <td class="px-sm py-md font-body text-body-sm text-neutral-600">R-A02</td>
                  <td class="px-sm py-md text-right font-body text-body-sm text-neutral-900 tabular-nums">450</td>
                  <td class="px-sm py-md text-right font-body text-body-sm text-neutral-600 tabular-nums">Rp 650</td>
                  <td class="px-sm py-md text-right font-label text-label-sm text-neutral-900 tabular-nums">Rp 292.500</td>
                  <td class="px-sm py-md"><span class="inline-flex items-center px-sm py-xs rounded-full bg-warning-soft text-on-warning-soft font-label text-label-sm">Segera ED</span></td>
                  <td class="px-md py-md text-right"><a role="button" href="{{ route('dashboard.shell') }}" aria-label="Menu batch" class="w-8 h-8 rounded flex items-center justify-center text-neutral-600 hover:bg-background"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">more_vert</span></a></td>
                </tr>
                <tr class="hover:bg-background">
                  <td class="px-md py-md font-label text-label-sm text-neutral-900">Amoxsan 500mg Kapsul</td>
                  <td class="px-sm py-md font-body text-body-sm text-neutral-600 tabular-nums">B261109</td>
                  <td class="px-sm py-md">
                    <div class="flex items-center gap-xs tabular-nums">
                      <span class="font-body text-body-sm text-neutral-900">30 Jun 2028</span>
                      <span class="px-sm py-xs rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">18 bln</span>
                    </div>
                  </td>
                  <td class="px-sm py-md font-body text-body-sm text-neutral-600">Etalase Kasir</td>
                  <td class="px-sm py-md font-body text-body-sm text-neutral-600">E-B04</td>
                  <td class="px-sm py-md text-right font-body text-body-sm text-neutral-900 tabular-nums">480</td>
                  <td class="px-sm py-md text-right font-body text-body-sm text-neutral-600 tabular-nums">Rp 2.800</td>
                  <td class="px-sm py-md text-right font-label text-label-sm text-neutral-900 tabular-nums">Rp 1.344.000</td>
                  <td class="px-sm py-md"><span class="inline-flex items-center px-sm py-xs rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">Tersedia</span></td>
                  <td class="px-md py-md text-right"><a role="button" href="{{ route('dashboard.shell') }}" aria-label="Menu batch" class="w-8 h-8 rounded flex items-center justify-center text-neutral-600 hover:bg-background"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">more_vert</span></a></td>
                </tr>
                <tr class="hover:bg-background">
                  <td class="px-md py-md font-label text-label-sm text-neutral-900">OBH Combi Anak 60ml</td>
                  <td class="px-sm py-md font-body text-body-sm text-neutral-600 tabular-nums">C241002</td>
                  <td class="px-sm py-md">
                    <div class="flex items-center gap-xs tabular-nums">
                      <span class="font-body text-body-sm text-on-danger-soft">20 Nov 2026</span>
                      <span class="px-sm py-xs rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm">ED</span>
                    </div>
                  </td>
                  <td class="px-sm py-md font-body text-body-sm text-neutral-600">Karantina</td>
                  <td class="px-sm py-md font-body text-body-sm text-neutral-600">K-01</td>
                  <td class="px-sm py-md text-right font-body text-body-sm text-neutral-900 tabular-nums">12</td>
                  <td class="px-sm py-md text-right font-body text-body-sm text-neutral-600 tabular-nums">Rp 14.500</td>
                  <td class="px-sm py-md text-right font-label text-label-sm text-neutral-900 tabular-nums">Rp 174.000</td>
                  <td class="px-sm py-md"><span class="inline-flex items-center px-sm py-xs rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm">Kedaluwarsa</span></td>
                  <td class="px-md py-md text-right"><a role="button" href="{{ route('dashboard.shell') }}" aria-label="Menu batch" class="w-8 h-8 rounded flex items-center justify-center text-neutral-600 hover:bg-background"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">more_vert</span></a></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
    <section class="mt-xl border rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-xs">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET /stock/batches; GET /stock/card; PATCH /stock/batches/{id}</strong></p><p class="font-body text-body-sm text-neutral-600 mt-sm">Filter batch: product_id, warehouse_id, status (available|quarantine|disposed), expiring_within_days, expired, include_empty. StockBatch: batch_number, expiry_date, qty_on_hand, cost_per_base (izin products.view_cost), is_expired, days_to_expiry. Kartu stok: product_id*, warehouse_id, stock_batch_id, from, to, movement_type; baris: qty_change, balance_after, ref.</p><p class="font-body text-body-sm text-neutral-600 mt-sm">Field kontrak v1 — GET /stock/batches: product_id, warehouse_id, status=available|quarantine|disposed, expiring_within_days, expired, include_empty. GET /stock/card: product_id, warehouse_id, stock_batch_id, from, to, movement_type. Kolom: qty_change, balance_after, ref.</p></section>
@endsection

@push('scripts')
    <script>
(function () {
      const d = document.getElementById('kartu-drawer');
      const o = document.getElementById('open-kartu-btn');
      const c = document.getElementById('close-kartu-btn');
      if (d && o && c) {
        o.addEventListener('click', function () { d.classList.remove('hidden'); });
        c.addEventListener('click', function () { d.classList.add('hidden'); });
      }
    })();
    </script>
@endpush
