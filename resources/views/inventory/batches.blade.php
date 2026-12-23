@extends('layouts.app')

@section('title', 'Stok per Batch')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/stok-per-batch.html. Tidak terhubung ke API/database. --}}
    
        <div class="flex flex-wrap items-end justify-between gap-4">
          <div class="flex flex-col gap-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
              <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
              <a href="#" onclick="return false;" class="hover:text-primary-dark">Stok</a><span aria-hidden="true">/</span>
              <span class="text-neutral-900 font-medium">Stok per Batch</span>
            </nav>
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Stok per Batch</h1><div><label class="inline-flex items-center gap-2"><input id="ui--include_empty" name="include_empty" type="checkbox"> <span class="font-label text-label-sm">expired / include_empty — expiring_within_days</span></label></div>
          </div>

          <a role="button" href="#" onclick="return false;" id="open-kartu-btn" aria-haspopup="true" aria-expanded="false" aria-controls="kartu-drawer" class="inline-flex items-center gap-2 h-10 px-4 rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">history</span>
            <span>Kartu Stok</span>
          </a>
        </div>

        <!-- Summary Row of 3 Tiles -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <article class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
            <p class="font-body text-body-sm text-neutral-600">Total Nilai Stok</p>
            <p class="font-display text-display-lg text-neutral-900 tabular-nums mt-1">Rp 284.650.000</p>
          </article>
          <article class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
            <p class="font-body text-body-sm text-neutral-600">Item Segera ED (&lt; 3 Bulan)</p>
            <p class="font-display text-display-lg text-on-warning-soft tabular-nums mt-1">9 batch</p>
          </article>
          <article class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
            <p class="font-body text-body-sm text-neutral-600">Item Kedaluwarsa</p>
            <p class="font-display text-display-lg text-on-danger-soft tabular-nums mt-1">3 batch</p>
          </article>
        </section>

        <!-- Underline Tabs & Filters -->
        <div class="flex flex-col gap-3">
          <div class="border-b border-outline flex items-center gap-6" role="group" aria-label="Filter status kedaluwarsa">
            <a role="button" href="#" onclick="return false;" data-batch-filter="all" aria-pressed="true" class="inline-flex items-center justify-center pb-3 border-b-2 border-primary font-label text-label-lg text-primary-dark batch-tab">Semua</a>
            <a role="button" href="#" onclick="return false;" data-batch-filter="expiring" aria-pressed="false" class="inline-flex items-center justify-center pb-3 font-body text-body-md text-neutral-600 hover:text-neutral-900 batch-tab">Segera Kedaluwarsa</a>
            <a role="button" href="#" onclick="return false;" data-batch-filter="expired" aria-pressed="false" class="inline-flex items-center justify-center pb-3 font-body text-body-md text-neutral-600 hover:text-neutral-900 batch-tab">Kedaluwarsa</a>
            <a role="button" href="#" onclick="return false;" data-batch-filter="low" aria-pressed="false" class="inline-flex items-center justify-center pb-3 font-body text-body-md text-neutral-600 hover:text-neutral-900 batch-tab">Stok Menipis</a>
          </div>

          <div class="flex flex-wrap items-center gap-3">
            <select id="stock_batches--warehouse_id" name="warehouse_id" aria-label="Filter Gudang" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md"><option>Semua Gudang</option><option>Gudang Utama</option><option>Etalase Kasir</option></select>
            <select id="products--product_category_id" name="product_category_id" aria-label="product_id" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md"><option>Semua Kategori</option><option>Antibiotik</option><option>Analgesik</option></select>
            <select id="products--product_group_id" name="product_group_id" aria-label="warehouse_id" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md"><option>Semua Golongan</option><option>Obat Bebas</option><option>Obat Keras</option></select>
            <select id="ui--expiring_within_days" name="expiring_within_days" aria-label="Filter Rentang ED" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md"><option>Semua Rentang ED</option><option>&lt; 3 Bulan</option><option>&lt; 6 Bulan</option></select>
          </div>
        </div>

        <!-- Batch Table -->
        <section class="bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-background border-b border-outline">
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600">Nama Obat</th>
                  <th class="px-2 py-3 font-label text-label-sm text-neutral-600">No. Batch</th>
                  <th class="px-2 py-3 font-label text-label-sm text-neutral-600">Tanggal ED</th>
                  <th class="px-2 py-3 font-label text-label-sm text-neutral-600">Gudang</th>
                  <th class="px-2 py-3 font-label text-label-sm text-neutral-600">Rak</th>
                  <th class="px-2 py-3 font-label text-label-sm text-neutral-600 text-right">Qty</th>
                  <th class="px-2 py-3 font-label text-label-sm text-neutral-600 text-right">Harga Beli</th>
                  <th class="px-2 py-3 font-label text-label-sm text-neutral-600 text-right">Nilai Stok</th>
                  <th class="px-2 py-3 font-label text-label-sm text-neutral-600">Status</th>
                  <th class="px-3 py-3 w-10"><span class="sr-only">Aksi</span></th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline">
                <tr class="hover:bg-background batch-row" data-batch-status="expiring" data-qty="450">
                  <td class="px-3 py-3 font-label text-label-sm text-neutral-900">Sanmol 500mg Tablet</td>
                  <td class="px-2 py-3 font-body text-body-sm text-neutral-600 tabular-nums">S260412</td>
                  <td class="px-2 py-3">
                    <div class="flex items-center gap-1 tabular-nums">
                      <span class="font-body text-body-sm text-neutral-900">15 Feb 2027</span>
                      <span class="px-2 py-1 rounded-full bg-warning-soft text-on-warning-soft font-label text-label-sm">2 bln</span>
                    </div>
                  </td>
                  <td class="px-2 py-3 font-body text-body-sm text-neutral-600">Gudang Utama</td>
                  <td class="px-2 py-3 font-body text-body-sm text-neutral-600">R-A02</td>
                  <td class="px-2 py-3 text-right font-body text-body-sm text-neutral-900 tabular-nums">450</td>
                  <td class="px-2 py-3 text-right font-body text-body-sm text-neutral-600 tabular-nums">Rp 650</td>
                  <td class="px-2 py-3 text-right font-label text-label-sm text-neutral-900 tabular-nums">Rp 292.500</td>
                  <td class="px-2 py-3"><span class="inline-flex items-center px-2 py-1 rounded-full bg-warning-soft text-on-warning-soft font-label text-label-sm">Segera ED</span></td>
                  <td class="px-3 py-3 text-right"><a role="button" href="{{ route('dashboard.shell') }}" aria-label="Menu batch" class="w-8 h-8 rounded flex items-center justify-center text-neutral-600 hover:bg-background"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">more_vert</span></a></td>
                </tr>
                <tr class="hover:bg-background batch-row" data-batch-status="available" data-qty="480">
                  <td class="px-3 py-3 font-label text-label-sm text-neutral-900">Amoxsan 500mg Kapsul</td>
                  <td class="px-2 py-3 font-body text-body-sm text-neutral-600 tabular-nums">B261109</td>
                  <td class="px-2 py-3">
                    <div class="flex items-center gap-1 tabular-nums">
                      <span class="font-body text-body-sm text-neutral-900">30 Jun 2028</span>
                      <span class="px-2 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">18 bln</span>
                    </div>
                  </td>
                  <td class="px-2 py-3 font-body text-body-sm text-neutral-600">Etalase Kasir</td>
                  <td class="px-2 py-3 font-body text-body-sm text-neutral-600">E-B04</td>
                  <td class="px-2 py-3 text-right font-body text-body-sm text-neutral-900 tabular-nums">480</td>
                  <td class="px-2 py-3 text-right font-body text-body-sm text-neutral-600 tabular-nums">Rp 2.800</td>
                  <td class="px-2 py-3 text-right font-label text-label-sm text-neutral-900 tabular-nums">Rp 1.344.000</td>
                  <td class="px-2 py-3"><span class="inline-flex items-center px-2 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">Tersedia</span></td>
                  <td class="px-3 py-3 text-right"><a role="button" href="{{ route('dashboard.shell') }}" aria-label="Menu batch" class="w-8 h-8 rounded flex items-center justify-center text-neutral-600 hover:bg-background"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">more_vert</span></a></td>
                </tr>
                <tr class="hover:bg-background batch-row" data-batch-status="expired" data-qty="12">
                  <td class="px-3 py-3 font-label text-label-sm text-neutral-900">OBH Combi Anak 60ml</td>
                  <td class="px-2 py-3 font-body text-body-sm text-neutral-600 tabular-nums">C241002</td>
                  <td class="px-2 py-3">
                    <div class="flex items-center gap-1 tabular-nums">
                      <span class="font-body text-body-sm text-on-danger-soft">20 Nov 2026</span>
                      <span class="px-2 py-1 rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm">ED</span>
                    </div>
                  </td>
                  <td class="px-2 py-3 font-body text-body-sm text-neutral-600">Karantina</td>
                  <td class="px-2 py-3 font-body text-body-sm text-neutral-600">K-01</td>
                  <td class="px-2 py-3 text-right font-body text-body-sm text-neutral-900 tabular-nums">12</td>
                  <td class="px-2 py-3 text-right font-body text-body-sm text-neutral-600 tabular-nums">Rp 14.500</td>
                  <td class="px-2 py-3 text-right font-label text-label-sm text-neutral-900 tabular-nums">Rp 174.000</td>
                  <td class="px-2 py-3"><span class="inline-flex items-center px-2 py-1 rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm">Kedaluwarsa</span></td>
                  <td class="px-3 py-3 text-right"><a role="button" href="{{ route('dashboard.shell') }}" aria-label="Menu batch" class="w-8 h-8 rounded flex items-center justify-center text-neutral-600 hover:bg-background"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">more_vert</span></a></td>
                </tr>
                <tr id="batch-empty-row" class="hidden">
                  <td colspan="10" class="px-3 py-8 text-center font-body text-body-sm text-neutral-600">Tidak ada batch untuk filter ini.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Kartu Stok Drawer (mockup: Mockup/stok-per-batch.html) -->
        <aside id="kartu-drawer" aria-label="Kartu Stok" aria-hidden="true" class="fixed inset-y-0 right-0 z-30 hidden w-96 max-w-[calc(100vw-2rem)] overflow-y-auto bg-surface border-l border-outline shadow-[0_10px_30px_rgba(15,23,42,0.15)] p-6 flex-col gap-4">
          <header class="flex items-start justify-between gap-2 pb-3 border-b border-outline">
            <div>
              <h2 class="font-title text-title-lg text-neutral-900">Kartu Stok</h2>
              <p class="font-body text-body-sm text-neutral-600">Sanmol 500mg Tablet • Batch S260412</p>
            </div>
            <button type="button" id="close-kartu-btn" aria-label="Tutup Kartu Stok" class="w-8 h-8 rounded flex items-center justify-center text-neutral-600 hover:bg-background shrink-0"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span></button>
          </header>

          <div class="overflow-x-auto overflow-y-auto flex-1">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-outline">
                  <th class="py-2 font-label text-label-sm text-neutral-600">Tanggal &amp; Jenis</th>
                  <th class="py-2 font-label text-label-sm text-neutral-600 text-right">Masuk</th>
                  <th class="py-2 font-label text-label-sm text-neutral-600 text-right">Keluar</th>
                  <th class="py-2 font-label text-label-sm text-neutral-600 text-right">Saldo</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline tabular-nums">
                <tr>
                  <td class="py-2">
                    <p class="font-label text-label-sm text-neutral-900">Penjualan Kasir</p>
                    <p class="font-body text-body-sm text-neutral-600">03 Des 2026 • INV-0142</p>
                  </td>
                  <td class="py-2 text-right font-body text-body-sm text-neutral-600">0</td>
                  <td class="py-2 text-right font-body text-body-sm text-on-danger-soft">20</td>
                  <td class="py-2 text-right font-label text-label-sm text-neutral-900">450</td>
                </tr>
                <tr>
                  <td class="py-2">
                    <p class="font-label text-label-sm text-neutral-900">transfer_out / transfer_in</p>
                    <p class="font-body text-body-sm text-neutral-600">02 Des 2026 • MUT-019</p>
                  </td>
                  <td class="py-2 text-right font-body text-body-sm text-neutral-600">0</td>
                  <td class="py-2 text-right font-body text-body-sm text-on-danger-soft">30</td>
                  <td class="py-2 text-right font-label text-label-sm text-neutral-900">470</td>
                </tr>
                <tr>
                  <td class="py-2">
                    <p class="font-label text-label-sm text-neutral-900">Penerimaan Faktur</p>
                    <p class="font-body text-body-sm text-neutral-600">28 Nov 2026 • FK-KF-881</p>
                  </td>
                  <td class="py-2 text-right font-body text-body-sm text-on-success-soft">500</td>
                  <td class="py-2 text-right font-body text-body-sm text-neutral-600">0</td>
                  <td class="py-2 text-right font-label text-label-sm text-neutral-900">500</td>
                </tr>
              </tbody>
            </table>
          </div>
        </aside>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET /stock/batches; GET /stock/card; PATCH /stock/batches/{id}</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">include_empty</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">include_empty</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.include_empty</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Semua Gudang</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">warehouse_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">stock_batches.warehouse_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Semua Kategori</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_category_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.product_category_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Semua Golongan</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_group_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.product_group_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Semua Rentang ED</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">expiring_within_days</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.expiring_within_days</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">Filter batch: product_id, warehouse_id, status (available|quarantine|disposed), expiring_within_days, expired, include_empty. StockBatch: batch_number, expiry_date, qty_on_hand, cost_per_base (izin products.view_cost), is_expired, days_to_expiry. Kartu stok: product_id*, warehouse_id, stock_batch_id, from, to, movement_type; baris: qty_change, balance_after, ref.</p><p class="font-body text-body-sm text-neutral-600 mt-2">Field kontrak v1 — GET /stock/batches: product_id, warehouse_id, status=available|quarantine|disposed, expiring_within_days, expired, include_empty. GET /stock/card: product_id, warehouse_id, stock_batch_id, from, to, movement_type. Kolom: qty_change, balance_after, ref.</p></section>
@endsection

@push('scripts')
    <script>
(function () {
      var activeTabClass = 'inline-flex items-center justify-center pb-3 border-b-2 border-primary font-label text-label-lg text-primary-dark batch-tab';
      var idleTabClass = 'inline-flex items-center justify-center pb-3 font-body text-body-md text-neutral-600 hover:text-neutral-900 batch-tab';
      var rows = document.querySelectorAll('.batch-row');
      var emptyRow = document.getElementById('batch-empty-row');

      function matchesFilter(row, filter) {
        if (filter === 'all') return true;
        if (filter === 'low') return parseInt(row.getAttribute('data-qty') || '999999', 10) < 100;
        return row.getAttribute('data-batch-status') === filter;
      }

      document.querySelectorAll('.batch-tab').forEach(function (tab) {
        tab.addEventListener('click', function (event) {
          event.preventDefault();
          var filter = tab.getAttribute('data-batch-filter');
          document.querySelectorAll('.batch-tab').forEach(function (t) {
            t.className = idleTabClass;
            t.setAttribute('aria-pressed', 'false');
          });
          tab.className = activeTabClass;
          tab.setAttribute('aria-pressed', 'true');

          var visible = 0;
          rows.forEach(function (row) {
            var show = matchesFilter(row, filter);
            row.classList.toggle('hidden', !show);
            if (show) visible += 1;
          });
          if (emptyRow) emptyRow.classList.toggle('hidden', visible > 0);
        });
      });

      var d = document.getElementById('kartu-drawer');
      var o = document.getElementById('open-kartu-btn');
      var c = document.getElementById('close-kartu-btn');
      if (d && o && c) {
        function setDrawerOpen(open) {
          d.classList.toggle('hidden', !open);
          d.classList.toggle('flex', open);
          d.setAttribute('aria-hidden', open ? 'false' : 'true');
          o.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        o.addEventListener('click', function (event) {
          event.preventDefault();
          setDrawerOpen(true);
        });
        c.addEventListener('click', function (event) {
          event.preventDefault();
          setDrawerOpen(false);
        });
        document.addEventListener('keydown', function (event) {
          if (event.key === 'Escape') setDrawerOpen(false);
        });
      }
    })();
    </script>
@endpush
