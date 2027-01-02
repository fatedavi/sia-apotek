@extends('layouts.app')

@section('title', 'Stok per Batch')

@section('content')
{{-- Terhubung ke API v1 (/api/stock/batches, /api/stock/card, /api/stock/summary + lookup gudang/produk); field mengikuti api_contract_v1.md; referensi visual: Mockup/stok-per-batch.html. --}}

        <div class="flex flex-wrap items-end justify-between gap-4">
          <div class="flex flex-col gap-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
              <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
              <a href="#" onclick="return false;" class="hover:text-primary-dark">Stok</a><span aria-hidden="true">/</span>
              <span class="text-neutral-900 font-medium">Stok per Batch</span>
            </nav>
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Stok per Batch</h1>
          </div>

          <div class="flex items-center gap-2">
            <button type="button" id="btn-toggle-create" aria-expanded="false" aria-controls="create-batch-panel" class="inline-flex items-center gap-2 h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
              <span>Tambah Batch</span>
            </button>
            <button type="button" id="btn-reload" class="inline-flex items-center gap-2 h-10 px-4 rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">refresh</span>
              <span>Muat Ulang</span>
            </button>
          </div>
        </div>

        <p id="api-status" class="font-body text-body-sm text-neutral-600" role="status">Memuat data stok…</p>

        {{-- Form tambah batch (opening/manual; additive di luar kontrak GET/PATCH batches) --}}
        <section id="create-batch-panel" class="hidden bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
          <h2 class="font-title text-title-lg text-neutral-900">Tambah Batch (Stok Awal)</h2>
          <form id="create-batch-form" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mt-3">
            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-neutral-900">Gudang *</span>
              <select id="create--warehouse_id" name="warehouse_id" required class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md"><option value="">— Pilih gudang —</option></select>
            </label>
            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-neutral-900">Produk *</span>
              <select id="create--product_id" name="product_id" required class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md"><option value="">— Pilih produk —</option></select>
            </label>
            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-neutral-900">No. Batch *</span>
              <input id="create--batch_number" name="batch_number" type="text" required class="h-10 px-3 rounded border border-outline font-body text-body-md tabular-nums">
            </label>
            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-neutral-900">Tanggal ED</span>
              <input id="create--expiry_date" name="expiry_date" type="date" class="h-10 px-3 rounded border border-outline font-body text-body-md tabular-nums">
            </label>
            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-neutral-900">Qty (satuan dasar) *</span>
              <input id="create--qty" name="qty" type="number" min="0.0001" step="0.0001" required class="h-10 px-3 rounded border border-outline font-body text-body-md tabular-nums">
            </label>
            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-neutral-900">Harga Beli / dasar</span>
              <input id="create--cost_per_base" name="cost_per_base" type="number" min="0" step="0.01" class="h-10 px-3 rounded border border-outline font-body text-body-md tabular-nums">
            </label>
            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-neutral-900">Status</span>
              <select id="create--status" name="status" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
                <option value="available" selected>Tersedia</option>
                <option value="quarantine">Karantina</option>
              </select>
            </label>
            <div class="flex items-end gap-2">
              <button type="submit" id="btn-create-batch" class="h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark disabled:opacity-50">Simpan Batch</button>
              <button type="button" id="btn-cancel-create" class="h-10 px-4 rounded border border-outline bg-background text-neutral-900 font-label text-label-lg hover:bg-primary/10">Batal</button>
            </div>
          </form>
          <p class="font-body text-body-sm text-neutral-600 mt-2">Pembuatan batch menulis movement <span class="tabular-nums">opening</span>. Harga beli diabaikan server (menjadi 0) bila pengguna tidak memiliki izin <span class="tabular-nums">products.view_cost</span>.</p>
        </section>

        <!-- Summary Tiles (dihitung dari batch termuat) -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <article class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
            <p class="font-body text-body-sm text-neutral-600">Total Nilai Stok</p>
            <p id="tile-total-nilai" class="font-display text-display-lg text-neutral-900 tabular-nums mt-1">—</p>
            <p id="tile-total-nilai-note" class="font-body text-body-sm text-neutral-600 mt-1">dari batch termuat</p>
          </article>
          <article class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
            <p class="font-body text-body-sm text-neutral-600">Item Segera ED (&lt; 3 Bulan)</p>
            <p id="tile-expiring" class="font-display text-display-lg text-on-warning-soft tabular-nums mt-1">—</p>
          </article>
          <article class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
            <p class="font-body text-body-sm text-neutral-600">Item Kedaluwarsa</p>
            <p id="tile-expired" class="font-display text-display-lg text-on-danger-soft tabular-nums mt-1">—</p>
          </article>
        </section>

        <!-- Tabs & Filters -->
        <div class="flex flex-col gap-3">
          <div class="border-b border-outline flex items-center gap-6" role="group" aria-label="Filter status kedaluwarsa">
            <a role="button" href="#" onclick="return false;" data-batch-filter="all" aria-pressed="true" class="inline-flex items-center justify-center pb-3 border-b-2 border-primary font-label text-label-lg text-primary-dark batch-tab">Semua</a>
            <a role="button" href="#" onclick="return false;" data-batch-filter="expiring" aria-pressed="false" class="inline-flex items-center justify-center pb-3 font-body text-body-md text-neutral-600 hover:text-neutral-900 batch-tab">Segera Kedaluwarsa</a>
            <a role="button" href="#" onclick="return false;" data-batch-filter="expired" aria-pressed="false" class="inline-flex items-center justify-center pb-3 font-body text-body-md text-neutral-600 hover:text-neutral-900 batch-tab">Kedaluwarsa</a>
            <a role="button" href="#" onclick="return false;" data-batch-filter="low" aria-pressed="false" class="inline-flex items-center justify-center pb-3 font-body text-body-md text-neutral-600 hover:text-neutral-900 batch-tab">Stok Menipis</a>
          </div>

          <div class="flex flex-wrap items-center gap-3">
            <select id="filter--warehouse_id" name="warehouse_id" aria-label="Filter Gudang" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md"><option value="">Semua Gudang</option></select>
            <select id="filter--expiring_within_days" name="expiring_within_days" aria-label="Filter Rentang ED" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
              <option value="">Semua Rentang ED</option>
              <option value="90">&lt; 3 Bulan</option>
              <option value="180">&lt; 6 Bulan</option>
            </select>
            <input id="filter--search" name="search" type="search" placeholder="Cari nama/kode/no. batch…" aria-label="Cari batch" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md flex-1 min-w-[200px]">
            <label class="inline-flex items-center gap-2"><input id="filter--include_empty" name="include_empty" type="checkbox"> <span class="font-label text-label-sm">Tampilkan qty kosong</span></label>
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
                  <th class="px-3 py-3 w-24"><span class="sr-only">Aksi</span></th>
                </tr>
              </thead>
              <tbody id="batches-body" class="divide-y divide-outline">
                <tr><td colspan="10" class="px-3 py-8 text-center font-body text-body-sm text-neutral-600">Memuat batch…</td></tr>
              </tbody>
            </table>
          </div>
          <div class="flex flex-wrap items-center justify-between gap-2 px-3 py-2 border-t border-outline">
            <p id="batches-page-info" class="font-body text-body-sm text-neutral-600 tabular-nums">—</p>
            <div class="flex items-center gap-2">
              <button type="button" id="btn-prev-page" class="h-8 px-3 rounded border border-outline bg-background text-neutral-900 font-label text-label-sm hover:bg-primary/10 disabled:opacity-50">Sebelumnya</button>
              <button type="button" id="btn-next-page" class="h-8 px-3 rounded border border-outline bg-background text-neutral-900 font-label text-label-sm hover:bg-primary/10 disabled:opacity-50">Berikutnya</button>
            </div>
          </div>
        </section>

        <!-- Kartu Stok Drawer -->
        <aside id="kartu-drawer" aria-label="Kartu Stok" aria-hidden="true" class="fixed inset-y-0 right-0 z-30 hidden w-96 max-w-[calc(100vw-2rem)] overflow-y-auto bg-surface border-l border-outline shadow-[0_10px_30px_rgba(15,23,42,0.15)] p-6 flex-col gap-4">
          <header class="flex items-start justify-between gap-2 pb-3 border-b border-outline">
            <div>
              <h2 class="font-title text-title-lg text-neutral-900">Kartu Stok</h2>
              <p id="kartu-subtitle" class="font-body text-body-sm text-neutral-600">Pilih batch untuk melihat mutasi.</p>
              <p id="kartu-opening" class="font-body text-body-sm text-neutral-600 tabular-nums"></p>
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
              <tbody id="kartu-body" class="divide-y divide-outline tabular-nums">
                <tr><td colspan="4" class="py-8 text-center font-body text-body-sm text-neutral-600">Belum ada mutasi termuat.</td></tr>
              </tbody>
            </table>
          </div>
        </aside>

    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Halaman ini terhubung ke API: <strong>GET /stock/batches; POST /stock/batches (additive, opening); PATCH /stock/batches/{id}; GET /stock/card; GET /stock/summary (tab Stok Menipis); GET /warehouses; GET /products (lookup)</strong>.</p><p class="font-body text-body-sm text-neutral-600 mt-2">Filter batch: <span class="tabular-nums">product_id, warehouse_id, status (available|quarantine|disposed), expiring_within_days, expired, include_empty</span>. Baris: <span class="tabular-nums">batch_number, expiry_date, qty_on_hand, cost_per_base (null tanpa izin products.view_cost), is_expired, days_to_expiry</span>. Kartu stok: <span class="tabular-nums">product_id*, warehouse_id, stock_batch_id, from, to, movement_type</span>; baris: <span class="tabular-nums">qty_change, balance_after, ref (type/id/document_number)</span>. Kolom Rak berasal dari <span class="tabular-nums">products.rack_location</span> lookup produk (API batch tidak menyertakannya).</p></section>
@endsection

@push('scripts')
    <script>
    (function () {
      if (!SIA.requireAuth()) return;

      var activeTabClass = 'inline-flex items-center justify-center pb-3 border-b-2 border-primary font-label text-label-lg text-primary-dark batch-tab';
      var idleTabClass = 'inline-flex items-center justify-center pb-3 font-body text-body-md text-neutral-600 hover:text-neutral-900 batch-tab';

      var apiStatus = document.getElementById('api-status');
      var batchesBody = document.getElementById('batches-body');
      var pageInfo = document.getElementById('batches-page-info');
      var btnPrev = document.getElementById('btn-prev-page');
      var btnNext = document.getElementById('btn-next-page');
      var filterWarehouse = document.getElementById('filter--warehouse_id');
      var filterExpiring = document.getElementById('filter--expiring_within_days');
      var filterSearch = document.getElementById('filter--search');
      var filterIncludeEmpty = document.getElementById('filter--include_empty');
      var createPanel = document.getElementById('create-batch-panel');
      var createForm = document.getElementById('create-batch-form');

      var warehouses = [];
      var warehouseById = {};
      var productById = {};
      var activeFilter = 'all';
      var currentPage = 1;
      var lastMeta = null;
      var belowMinProductIds = null; // Set<string> when tab "low" active

      var MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
      var MOVEMENT_LABELS = {
        opening: 'Stok Awal',
        purchase_in: 'Penerimaan Faktur',
        sale_out: 'Penjualan Kasir',
        sale_return_in: 'Retur Penjualan',
        purchase_return_out: 'Retur Pembelian',
        transfer_out: 'Mutasi Keluar',
        transfer_in: 'Mutasi Masuk',
        opname_adjust: 'Penyesuaian Opname',
        disposal_out: 'Pemusnahan',
        compounding_out: 'Peracikan',
        correction: 'Koreksi',
      };

      function setStatus(text, isError) {
        if (!apiStatus) return;
        apiStatus.textContent = text;
        apiStatus.className = 'font-body text-body-sm ' + (isError ? 'text-danger' : 'text-neutral-600');
      }

      function handleError(context, error) {
        var msg = SIA.errorMessage(error);
        setStatus(context + ': ' + msg + (error.status ? ' (HTTP ' + error.status + ')' : ''), true);
        SIA.notify(context + ': ' + msg, true);
      }

      function num(value) {
        var n = Number(value);
        return isNaN(n) ? 0 : n;
      }

      function fmtQty(value) {
        return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 4 }).format(num(value));
      }

      function rupiah(value) {
        return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(num(value));
      }

      function money2(value) {
        if (value === null || value === undefined) return '—';
        return 'Rp ' + new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(num(value));
      }

      function fmtDate(value) {
        if (!value) return '—';
        var parts = String(value).slice(0, 10).split('-');
        if (parts.length !== 3) return SIA.escapeHtml(value);
        return parts[2] + ' ' + MONTHS[num(parts[1]) - 1] + ' ' + parts[0];
      }

      function fmtDateTime(value) {
        if (!value) return '—';
        return fmtDate(value) + ' ' + String(value).slice(11, 19);
      }

      function expiryBadge(batch) {
        if (!batch.expiry_date) return '';
        if (batch.is_expired) {
          return '<span class="px-2 py-1 rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm">ED</span>';
        }
        var days = batch.days_to_expiry;
        if (days === null || days === undefined) return '';
        var label = days < 30 ? days + ' hari' : Math.round(days / 30) + ' bln';
        var cls = days <= 90 ? 'bg-warning-soft text-on-warning-soft' : 'bg-success-soft text-on-success-soft';
        return '<span class="px-2 py-1 rounded-full font-label text-label-sm tabular-nums ' + cls + '">' + SIA.escapeHtml(label) + '</span>';
      }

      function statusBadge(batch) {
        if (batch.is_expired) {
          return '<span class="inline-flex items-center px-2 py-1 rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm">Kedaluwarsa</span>';
        }
        if (batch.status === 'quarantine') {
          return '<span class="inline-flex items-center px-2 py-1 rounded-full bg-warning-soft text-on-warning-soft font-label text-label-sm">Karantina</span>';
        }
        if (batch.status === 'disposed') {
          return '<span class="inline-flex items-center px-2 py-1 rounded-full bg-background text-neutral-600 font-label text-label-sm">Dimusnahkan</span>';
        }
        if (batch.days_to_expiry !== null && batch.days_to_expiry !== undefined && batch.days_to_expiry <= 90) {
          return '<span class="inline-flex items-center px-2 py-1 rounded-full bg-warning-soft text-on-warning-soft font-label text-label-sm">Segera ED</span>';
        }
        return '<span class="inline-flex items-center px-2 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">Tersedia</span>';
      }

      function optionsFor(list, placeholder, labelFn) {
        var html = '<option value="">' + SIA.escapeHtml(placeholder) + '</option>';
        list.forEach(function (row) {
          html += '<option value="' + SIA.escapeHtml(row.id) + '">' + SIA.escapeHtml(labelFn(row)) + '</option>';
        });
        return html;
      }

      function fillLookupSelects() {
        filterWarehouse.innerHTML = optionsFor(warehouses, 'Semua Gudang', function (w) {
          return w.code ? w.code + ' — ' + w.name : w.name;
        });

        var createWarehouse = document.getElementById('create--warehouse_id');
        var createProduct = document.getElementById('create--product_id');
        createWarehouse.innerHTML = '<option value="">— Pilih gudang —</option>' + warehouses.map(function (w) {
          return '<option value="' + SIA.escapeHtml(w.id) + '">' + SIA.escapeHtml(w.code ? w.code + ' — ' + w.name : w.name) + '</option>';
        }).join('');

        var products = Object.values(productById);
        createProduct.innerHTML = '<option value="">— Pilih produk —</option>' + products.map(function (p) {
          return '<option value="' + SIA.escapeHtml(p.id) + '">' + SIA.escapeHtml(p.code ? p.code + ' — ' + p.name : p.name) + '</option>';
        }).join('');
      }

      function updateTiles(rows) {
        var totalNilai = 0;
        var hasCost = false;
        var expiring = 0;
        var expired = 0;
        rows.forEach(function (b) {
          if (b.is_expired) expired += 1;
          else if (b.days_to_expiry !== null && b.days_to_expiry !== undefined && b.days_to_expiry <= 90) expiring += 1;
          if (b.cost_per_base !== null && b.cost_per_base !== undefined) {
            hasCost = true;
            totalNilai += num(b.qty_on_hand) * num(b.cost_per_base);
          }
        });
        document.getElementById('tile-total-nilai').textContent = hasCost ? rupiah(totalNilai) : '—';
        document.getElementById('tile-total-nilai-note').textContent = hasCost
          ? 'dari batch termuat (' + rows.length + ' baris)'
          : 'tanpa izin products.view_cost — dari ' + rows.length + ' baris termuat';
        document.getElementById('tile-expiring').textContent = expiring + ' batch';
        document.getElementById('tile-expired').textContent = expired + ' batch';
      }

      function visibleRows(rows) {
        var result = rows;
        if (belowMinProductIds) {
          result = result.filter(function (b) { return belowMinProductIds.has(String(b.product_id)); });
        }
        var term = (filterSearch.value || '').trim().toLowerCase();
        if (term) {
          result = result.filter(function (b) {
            var hay = ((b.product_name || '') + ' ' + (b.product_code || '') + ' ' + (b.batch_number || '')).toLowerCase();
            return hay.indexOf(term) !== -1;
          });
        }
        return result;
      }

      function renderBatches(rows) {
        var visible = visibleRows(rows);
        updateTiles(rows);

        if (!visible.length) {
          batchesBody.innerHTML = '<tr><td colspan="10" class="px-3 py-8 text-center font-body text-body-sm text-neutral-600">Tidak ada batch untuk filter ini.</td></tr>';
          return;
        }

        batchesBody.innerHTML = visible.map(function (b) {
          var wh = warehouseById[String(b.warehouse_id)];
          var prod = productById[String(b.product_id)];
          var nilai = (b.cost_per_base === null || b.cost_per_base === undefined)
            ? '—'
            : rupiah(num(b.qty_on_hand) * num(b.cost_per_base));
          var toggleLabel = b.status === 'quarantine' ? 'Jadikan Tersedia' : 'Karantina';
          var toggleDisabled = b.status === 'disposed' ? ' disabled' : '';
          var cardLabel = (b.product_name || 'Produk') + ' • Batch ' + (b.batch_number || '-');
          return '<tr class="hover:bg-background batch-row">' +
            '<td class="px-3 py-3"><span class="font-label text-label-sm text-neutral-900">' + SIA.escapeHtml(b.product_name || '-') + '</span>' +
              '<span class="block font-body text-body-sm text-neutral-600 tabular-nums">' + SIA.escapeHtml(b.product_code || '') + '</span></td>' +
            '<td class="px-2 py-3 font-body text-body-sm text-neutral-600 tabular-nums">' + SIA.escapeHtml(b.batch_number || '-') + '</td>' +
            '<td class="px-2 py-3"><div class="flex items-center gap-1 tabular-nums"><span class="font-body text-body-sm ' + (b.is_expired ? 'text-on-danger-soft' : 'text-neutral-900') + '">' + SIA.escapeHtml(fmtDate(b.expiry_date)) + '</span>' + expiryBadge(b) + '</div></td>' +
            '<td class="px-2 py-3 font-body text-body-sm text-neutral-600">' + SIA.escapeHtml(wh ? wh.name : ('Gudang #' + b.warehouse_id)) + '</td>' +
            '<td class="px-2 py-3 font-body text-body-sm text-neutral-600">' + SIA.escapeHtml(prod && prod.rack_location ? prod.rack_location : '—') + '</td>' +
            '<td class="px-2 py-3 text-right font-body text-body-sm text-neutral-900 tabular-nums">' + SIA.escapeHtml(fmtQty(b.qty_on_hand)) + '</td>' +
            '<td class="px-2 py-3 text-right font-body text-body-sm text-neutral-600 tabular-nums">' + SIA.escapeHtml(money2(b.cost_per_base)) + '</td>' +
            '<td class="px-2 py-3 text-right font-label text-label-sm text-neutral-900 tabular-nums">' + SIA.escapeHtml(nilai) + '</td>' +
            '<td class="px-2 py-3">' + statusBadge(b) + '</td>' +
            '<td class="px-3 py-3 text-right whitespace-nowrap">' +
              '<button type="button" data-action="card" data-product-id="' + SIA.escapeHtml(b.product_id) + '" data-batch-id="' + SIA.escapeHtml(b.id) + '" data-label="' + SIA.escapeHtml(cardLabel) + '" aria-label="Kartu stok" title="Kartu Stok" class="w-8 h-8 rounded inline-flex items-center justify-center text-neutral-600 hover:bg-background"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">history</span></button>' +
              '<button type="button" data-action="toggle-status" data-id="' + SIA.escapeHtml(b.id) + '" data-status="' + SIA.escapeHtml(b.status) + '"' + toggleDisabled + ' aria-label="' + SIA.escapeHtml(toggleLabel) + '" title="' + SIA.escapeHtml(toggleLabel) + '" class="h-8 px-2 rounded inline-flex items-center gap-1 text-neutral-600 hover:bg-background font-label text-label-sm disabled:opacity-50"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">swap_horiz</span>' + SIA.escapeHtml(toggleLabel === 'Karantina' ? 'Karantina' : 'Tersedia') + '</button>' +
            '</td></tr>';
        }).join('');
      }

      function buildBatchQuery(page) {
        var params = new URLSearchParams();
        params.set('page', String(page));
        params.set('per_page', '100');
        if (filterWarehouse.value) params.set('warehouse_id', filterWarehouse.value);
        if (filterIncludeEmpty.checked) params.set('include_empty', 'true');
        if (activeFilter === 'expiring') params.set('expiring_within_days', '90');
        else if (activeFilter === 'expired') params.set('expired', 'true');
        else if (filterExpiring.value) params.set('expiring_within_days', filterExpiring.value);
        return params.toString();
      }

      async function loadBelowMinIds() {
        belowMinProductIds = null;
        if (activeFilter !== 'low') return;
        var res = await SIA.api('/stock/summary?per_page=100&below_min=true' + (filterWarehouse.value ? '&warehouse_id=' + encodeURIComponent(filterWarehouse.value) : ''));
        belowMinProductIds = new Set((res.data || []).map(function (r) { return String(r.product_id); }));
      }

      async function loadBatches(page) {
        currentPage = page || 1;
        setStatus('Memuat batch…');
        try {
          await loadBelowMinIds();
          var res = await SIA.api('/stock/batches?' + buildBatchQuery(currentPage));
          lastMeta = res.meta || null;
          renderBatches(res.data || []);
          var metaText = lastMeta
            ? 'Menampilkan ' + (lastMeta.from || 0) + '–' + (lastMeta.to || 0) + ' dari ' + (lastMeta.total || 0) + ' batch'
            : '';
          pageInfo.textContent = metaText;
          btnPrev.disabled = !lastMeta || lastMeta.current_page <= 1;
          btnNext.disabled = !lastMeta || lastMeta.current_page >= lastMeta.last_page;
          setStatus(metaText + (belowMinProductIds ? ' • Tab Stok Menipis difilter berdasarkan summary below_min (halaman ini).' : ''));
        } catch (error) {
          batchesBody.innerHTML = '<tr><td colspan="10" class="px-3 py-8 text-center font-body text-body-sm text-danger">Gagal memuat batch.</td></tr>';
          handleError('Muat batch', error);
        }
      }

      async function loadLookups() {
        // Lookup bersifat pendukung: bila izinnya kurang (403), halaman tetap
        // berjalan dengan dropdown kosong (server tetap menegakkan izin).
        var warnings = [];
        try {
          var whRes = await SIA.api('/warehouses?per_page=200');
          warehouses = whRes.data || [];
        } catch (error) {
          warnings.push('gudang (' + (error.code || error.status || 'gagal') + ')');
          warehouses = [];
        }
        try {
          var prRes = await SIA.api('/products?per_page=500');
          productById = {};
          (prRes.data || []).forEach(function (p) { productById[String(p.id)] = p; });
        } catch (error) {
          warnings.push('produk (' + (error.code || error.status || 'gagal') + ')');
          productById = {};
        }
        warehouseById = {};
        warehouses.forEach(function (w) { warehouseById[String(w.id)] = w; });
        fillLookupSelects();
        if (warnings.length) {
          SIA.notify('Lookup ' + warnings.join(' & ') + ' tidak tersedia; daftar batch tetap dimuat.', true);
        }
      }

      // Drawer kartu stok
      var drawer = document.getElementById('kartu-drawer');
      var drawerOpenBtn = document.getElementById('btn-reload'); // placeholder guard, not used for open
      function setDrawerOpen(open) {
        drawer.classList.toggle('hidden', !open);
        drawer.classList.toggle('flex', open);
        drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
      }

      async function openCard(productId, batchId, label) {
        document.getElementById('kartu-subtitle').textContent = label || 'Kartu Stok';
        document.getElementById('kartu-opening').textContent = 'Memuat mutasi…';
        document.getElementById('kartu-body').innerHTML = '<tr><td colspan="4" class="py-8 text-center font-body text-body-sm text-neutral-600">Memuat mutasi…</td></tr>';
        setDrawerOpen(true);
        try {
          var qs = 'product_id=' + encodeURIComponent(productId) + '&per_page=100' + (batchId ? '&stock_batch_id=' + encodeURIComponent(batchId) : '');
          var res = await SIA.api('/stock/card?' + qs);
          var data = res.data || {};
          var product = data.product || {};
          document.getElementById('kartu-subtitle').textContent =
            (product.name || label || 'Produk') + (product.code ? ' • ' + product.code : '') + (label ? ' • ' + label.split('•').pop().trim() : '');
          document.getElementById('kartu-opening').textContent = 'Saldo awal: ' + fmtQty(data.opening_balance_base || '0.0000');
          var rows = data.rows || [];
          if (!rows.length) {
            document.getElementById('kartu-body').innerHTML = '<tr><td colspan="4" class="py-8 text-center font-body text-body-sm text-neutral-600">Belum ada mutasi untuk batch ini.</td></tr>';
            return;
          }
          document.getElementById('kartu-body').innerHTML = rows.map(function (r) {
            var qty = num(r.qty_change);
            var masuk = qty > 0 ? fmtQty(qty) : '0';
            var keluar = qty < 0 ? fmtQty(Math.abs(qty)) : '0';
            var jenis = MOVEMENT_LABELS[r.movement_type] || r.movement_type;
            var doc = r.ref && r.ref.document_number ? ' • ' + r.ref.document_number : '';
            return '<tr><td class="py-2"><p class="font-label text-label-sm text-neutral-900">' + SIA.escapeHtml(jenis) + '</p>' +
              '<p class="font-body text-body-sm text-neutral-600">' + SIA.escapeHtml(fmtDateTime(r.movement_at)) + SIA.escapeHtml(doc) + '</p></td>' +
              '<td class="py-2 text-right font-body text-body-sm ' + (qty > 0 ? 'text-on-success-soft' : 'text-neutral-600') + '">' + SIA.escapeHtml(masuk) + '</td>' +
              '<td class="py-2 text-right font-body text-body-sm ' + (qty < 0 ? 'text-on-danger-soft' : 'text-neutral-600') + '">' + SIA.escapeHtml(keluar) + '</td>' +
              '<td class="py-2 text-right font-label text-label-sm text-neutral-900">' + SIA.escapeHtml(fmtQty(r.balance_after)) + '</td></tr>';
          }).join('');
        } catch (error) {
          document.getElementById('kartu-body').innerHTML = '<tr><td colspan="4" class="py-8 text-center font-body text-body-sm text-danger">Gagal memuat kartu stok.</td></tr>';
          handleError('Kartu stok', error);
        }
      }

      document.getElementById('close-kartu-btn').addEventListener('click', function () { setDrawerOpen(false); });
      document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') setDrawerOpen(false);
      });

      batchesBody.addEventListener('click', function (event) {
        var target = event.target;
        var button = target && typeof target.closest === 'function' ? target.closest('[data-action]') : null;
        if (!button) return;
        var action = button.getAttribute('data-action');
        if (action === 'card') {
          openCard(button.getAttribute('data-product-id'), button.getAttribute('data-batch-id'), button.getAttribute('data-label'));
        } else if (action === 'toggle-status') {
          var nextStatus = button.getAttribute('data-status') === 'quarantine' ? 'available' : 'quarantine';
          button.disabled = true;
          SIA.api('/stock/batches/' + button.getAttribute('data-id'), {
            method: 'PATCH',
            body: JSON.stringify({ status: nextStatus }),
          }).then(function () {
            SIA.notify('Status batch diperbarui menjadi ' + (nextStatus === 'quarantine' ? 'Karantina' : 'Tersedia') + '.');
            return loadBatches(currentPage);
          }).catch(function (error) {
            button.disabled = false;
            handleError('Ubah status batch', error);
          });
        }
      });

      // Tabs
      document.querySelectorAll('.batch-tab').forEach(function (tab) {
        tab.addEventListener('click', function (event) {
          event.preventDefault();
          activeFilter = tab.getAttribute('data-batch-filter');
          document.querySelectorAll('.batch-tab').forEach(function (t) {
            t.className = idleTabClass;
            t.setAttribute('aria-pressed', 'false');
          });
          tab.className = activeTabClass;
          tab.setAttribute('aria-pressed', 'true');
          loadBatches(1);
        });
      });

      filterWarehouse.addEventListener('change', function () { loadBatches(1); });
      filterExpiring.addEventListener('change', function () { loadBatches(1); });
      filterIncludeEmpty.addEventListener('change', function () { loadBatches(1); });
      filterSearch.addEventListener('input', function () {
        // Filter klien atas baris termuat (20–100 baris per halaman).
        if (lastMeta) {
          SIA.api('/stock/batches?' + buildBatchQuery(currentPage)).then(function (res) {
            renderBatches(res.data || []);
          }).catch(function () { /* abaikan, status tetap */ });
        }
      });
      btnPrev.addEventListener('click', function () { if (currentPage > 1) loadBatches(currentPage - 1); });
      btnNext.addEventListener('click', function () { loadBatches(currentPage + 1); });
      document.getElementById('btn-reload').addEventListener('click', function () { loadBatches(currentPage); });

      // Form tambah batch
      var toggleBtn = document.getElementById('btn-toggle-create');
      function setCreateOpen(open) {
        createPanel.classList.toggle('hidden', !open);
        toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      }
      toggleBtn.addEventListener('click', function () {
        setCreateOpen(createPanel.classList.contains('hidden'));
      });
      document.getElementById('btn-cancel-create').addEventListener('click', function () {
        createForm.reset();
        setCreateOpen(false);
      });
      createForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        var btn = document.getElementById('btn-create-batch');
        var body = {
          warehouse_id: Number(createForm.elements.warehouse_id.value),
          product_id: Number(createForm.elements.product_id.value),
          batch_number: createForm.elements.batch_number.value.trim(),
          qty: createForm.elements.qty.value,
          status: createForm.elements.status.value,
        };
        if (createForm.elements.expiry_date.value) body.expiry_date = createForm.elements.expiry_date.value;
        if (createForm.elements.cost_per_base.value !== '') body.cost_per_base = createForm.elements.cost_per_base.value;
        btn.disabled = true;
        try {
          var res = await SIA.api('/stock/batches', { method: 'POST', body: JSON.stringify(body) });
          var created = res.data || {};
          SIA.notify('Batch ' + (created.batch_number || body.batch_number) + ' dibuat.');
          createForm.reset();
          setCreateOpen(false);
          await loadBatches(1);
        } catch (error) {
          handleError('Tambah batch', error);
        } finally {
          btn.disabled = false;
        }
      });

      (async function init() {
        try {
          await loadLookups();
          await loadBatches(1);
        } catch (error) {
          handleError('Memuat halaman stok', error);
        }
      })();
    })();
    </script>
@endpush
