@extends('layouts.app')

@section('title', 'Stok Opname')

@section('content')
{{-- Terhubung ke API v1 (/api/stock-opnames + lookup gudang/produk); field mengikuti api_contract_v1.md; referensi visual: Mockup/stok-opname.html. --}}

        <div class="flex flex-wrap items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
              <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
              <a href="{{ route('inventory.batch') }}" class="hover:text-primary-dark">Stok</a><span aria-hidden="true">/</span>
              <span class="text-neutral-900 font-medium">Stok Opname</span>
            </nav>
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Stok Opname</h1>
          </div>

          <ol aria-label="Status Stok Opname" class="flex items-center gap-2 bg-surface border border-outline rounded-md px-4 py-2">
            <li id="step-1" class="flex items-center gap-1 font-body text-body-sm text-neutral-600"><span data-step-dot class="w-6 h-6 rounded-full bg-background flex items-center justify-center">1</span><span>Draft</span></li>
            <span class="text-neutral-600" aria-hidden="true">→</span>
            <li id="step-2" class="flex items-center gap-1 font-body text-body-sm text-neutral-600"><span data-step-dot class="w-6 h-6 rounded-full bg-background flex items-center justify-center">2</span><span>Penghitungan</span></li>
            <span class="text-neutral-600" aria-hidden="true">→</span>
            <li id="step-3" class="flex items-center gap-1 font-body text-body-sm text-neutral-600"><span data-step-dot class="w-6 h-6 rounded-full bg-background flex items-center justify-center">3</span><span>Review</span></li>
            <span class="text-neutral-600" aria-hidden="true">→</span>
            <li id="step-4" class="flex items-center gap-1 font-body text-body-sm text-neutral-600"><span data-step-dot class="w-6 h-6 rounded-full bg-background flex items-center justify-center">4</span><span>approved</span></li>
          </ol>
        </div>

        {{-- Toolbar opname --}}
        <section class="bg-surface border border-outline rounded-md p-3 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-wrap items-center gap-2">
          <label class="flex items-center gap-2 flex-1 min-w-[220px]">
            <span class="font-label text-label-sm text-neutral-600 whitespace-nowrap">Muat opname</span>
            <select id="ui--opname_selector" name="opname_id" class="h-9 flex-1 min-w-0 px-2 rounded border border-outline bg-background font-body text-body-sm text-neutral-900">
              <option value="">— Pilih opname —</option>
            </select>
          </label>
          <label class="flex items-center gap-2">
            <span class="font-label text-label-sm text-neutral-600 whitespace-nowrap">Status</span>
            <select id="ui--status_filter" name="status" class="h-9 px-2 rounded border border-outline bg-background font-body text-body-sm text-neutral-900">
              <option value="">Semua</option>
              <option value="draft">Draft</option>
              <option value="counting">Penghitungan</option>
              <option value="approved">Approved</option>
              <option value="canceled">Dibatalkan</option>
            </select>
          </label>
          <button type="button" id="btn-toggle-create" aria-expanded="false" aria-controls="create-opname-panel" class="h-9 px-3 rounded bg-primary text-on-primary font-label text-label-sm hover:bg-primary-dark">Opname Baru</button>
          <button type="button" id="btn-reload" class="h-9 px-3 rounded border border-outline bg-background text-neutral-900 font-label text-label-sm hover:bg-primary/10">Muat Ulang</button>
          <p id="api-status" class="w-full font-body text-body-sm text-neutral-600" role="status">Memuat data opname…</p>
        </section>

        {{-- Form opname baru (draft) --}}
        <section id="create-opname-panel" class="hidden bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
          <h2 class="font-title text-title-lg text-neutral-900">Buat Opname (Draft)</h2>
          <form id="create-opname-form" class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-3">
            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-neutral-900">Gudang *</span>
              <select id="create--warehouse_id" name="warehouse_id" required class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md"><option value="">— Pilih gudang —</option></select>
            </label>
            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-neutral-900">Tanggal Opname *</span>
              <input id="create--opname_date" name="opname_date" type="date" required class="h-10 px-3 rounded border border-outline font-body text-body-md tabular-nums">
            </label>
            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-neutral-900">Cakupan Produk</span>
              <select id="create--scope" name="scope" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
                <option value="all" selected>Semua produk di gudang</option>
                <option value="selected">Produk tertentu</option>
              </select>
            </label>
            <fieldset id="create--products-fieldset" class="sm:col-span-3 hidden">
              <legend class="font-label text-label-sm text-neutral-900 mb-1">Pilih produk (kosongkan = semua)</legend>
              <div id="product-checklist" class="max-h-40 overflow-y-auto border border-outline rounded-md p-2 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-1"></div>
            </fieldset>
            <div class="flex items-end gap-2 sm:col-span-3">
              <button type="submit" id="btn-create-opname" class="h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark disabled:opacity-50">Simpan Draft</button>
              <button type="button" id="btn-cancel-create" class="h-10 px-4 rounded border border-outline bg-background text-neutral-900 font-label text-label-lg hover:bg-primary/10">Batal</button>
            </div>
          </form>
          <p class="font-body text-body-sm text-neutral-600 mt-2">Item opname dibuat saat <strong>Mulai Hitung</strong> dari batch dengan qty &gt; 0 (available/quarantine) di gudang terpilih, dengan snapshot <span class="tabular-nums">qty_system</span>.</p>
        </section>

        <!-- Header Terpilih -->
        <section class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] grid grid-cols-1 sm:grid-cols-4 gap-4">
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-neutral-900">Nomor Opname</span>
            <span id="opname-number" class="font-body text-body-md text-neutral-600 tabular-nums">—</span>
          </div>
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-neutral-900">Gudang</span>
            <span id="opname-warehouse" class="font-body text-body-md text-neutral-600">—</span>
          </div>
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-neutral-900">Tanggal Opname</span>
            <span id="opname-date" class="font-body text-body-md text-neutral-600 tabular-nums">—</span>
          </div>
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-neutral-900">Status</span>
            <span id="opname-status-badge" class="inline-flex w-fit items-center px-2 py-1 rounded-full bg-background text-neutral-600 font-label text-label-sm">—</span>
          </div>
        </section>

        <!-- Tabel Item + Ringkasan -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
          <section class="lg:col-span-9 bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="bg-background border-b border-outline">
                    <th class="px-3 py-2 font-label text-label-sm text-neutral-600">Obat</th>
                    <th class="px-2 py-2 font-label text-label-sm text-neutral-600">Batch &amp; ED</th>
                    <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">Sistem</th>
                    <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">Fisik</th>
                    <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">Selisih</th>
                    <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">Nilai Selisih</th>
                    <th class="px-3 py-2 font-label text-label-sm text-neutral-600">Hitung</th>
                  </tr>
                </thead>
                <tbody id="opname-items-body" class="divide-y divide-outline">
                  <tr><td colspan="7" class="px-3 py-8 text-center font-body text-body-sm text-neutral-600">Pilih atau buat opname terlebih dahulu.</td></tr>
                </tbody>
              </table>
            </div>
          </section>

          <aside class="lg:col-span-3 bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-3">
            <h2 class="font-title text-title-lg text-neutral-900 pb-2 border-b border-outline">Ringkasan Opname</h2>
            <div class="flex justify-between font-body text-body-md text-neutral-600 tabular-nums"><span>Total Item</span><span id="summary-total" class="text-neutral-900 font-semibold">—</span></div>
            <div class="flex justify-between font-body text-body-md text-neutral-600 tabular-nums"><span>Belum Dihitung</span><span id="summary-uncounted" class="text-neutral-900 font-semibold">—</span></div>
            <div class="flex justify-between font-body text-body-md text-neutral-600 tabular-nums"><span>Item Selisih</span><span id="summary-diff" class="text-on-warning-soft font-semibold">—</span></div>
            <div class="pt-2 border-t border-outline flex justify-between items-center tabular-nums">
              <span class="font-label text-label-lg text-neutral-900">Total Nilai Selisih</span>
              <span id="summary-value" class="font-headline text-headline-md text-neutral-600">—</span>
            </div>
            <p class="font-body text-body-xs text-neutral-600">Nilai selisih tidak tersedia: API item opname tidak menyertakan harga modal per batch.</p>
          </aside>
        </div>

        {{-- Aksi alur opname --}}
        <section class="bg-surface border border-outline rounded-md p-3 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-wrap items-center gap-2">
          <button type="button" id="btn-start" class="h-9 px-3 rounded bg-primary text-on-primary font-label text-label-sm hover:bg-primary-dark disabled:opacity-50">Mulai Hitung</button>
          <button type="button" id="btn-save-items" class="h-9 px-3 rounded border border-outline bg-background text-neutral-900 font-label text-label-sm hover:bg-primary/10 disabled:opacity-50">Simpan Hasil Fisik</button>
          <button type="button" id="btn-approve" class="h-9 px-3 rounded border border-success text-on-success-soft bg-success-soft font-label text-label-sm hover:opacity-90 disabled:opacity-50">Setujui Opname</button>
          <button type="button" id="btn-cancel" class="h-9 px-3 rounded border border-danger text-on-danger-soft bg-danger-soft font-label text-label-sm hover:opacity-90 disabled:opacity-50">Batalkan Opname</button>
          <p class="w-full font-body text-body-sm text-neutral-600">Alur: Draft → Mulai Hitung (snapshot stok sistem) → isi Fisik → Simpan → Setujui. Persetujuan menerapkan selisih ke stok saat ini dan tidak dapat dibatalkan.</p>
        </section>

    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Halaman ini terhubung ke API: <strong>GET/POST /stock-opnames, GET /stock-opnames/{id}, POST /stock-opnames/{id}/start, PUT /stock-opnames/{id}/items, POST /stock-opnames/{id}/approve, POST /stock-opnames/{id}/cancel; GET /warehouses; GET /products (lookup)</strong>.</p><p class="font-body text-body-sm text-neutral-600 mt-2">Input: <span class="tabular-nums">StockOpnameInput: warehouse_id*, opname_date*, product_ids</span> (kosong = semua produk). Item: <span class="tabular-nums">stock_batch_id*, qty_system (read-only, snapshot saat start), qty_physical (null = belum dihitung), qty_diff (read-only)</span>. Status: <span class="tabular-nums">draft|counting|approved|canceled</span>. Approve menulis movement <span class="tabular-nums">opname_adjust</span> (ref <span class="tabular-nums">stock_opname_items</span>) dan dapat membalas <span class="tabular-nums">409 insufficient_stock</span>.</p></section>
@endsection

@push('scripts')
    <script>
    (function () {
      if (!SIA.requireAuth()) return;

      var apiStatus = document.getElementById('api-status');
      var selector = document.getElementById('ui--opname_selector');
      var statusFilter = document.getElementById('ui--status_filter');
      var itemsBody = document.getElementById('opname-items-body');
      var createPanel = document.getElementById('create-opname-panel');
      var createForm = document.getElementById('create-opname-form');
      var btnStart = document.getElementById('btn-start');
      var btnSaveItems = document.getElementById('btn-save-items');
      var btnApprove = document.getElementById('btn-approve');
      var btnCancel = document.getElementById('btn-cancel');

      var warehouses = [];
      var warehouseById = {};
      var products = [];
      var currentOpname = null;

      var MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
      var STATUS_LABELS = { draft: 'Draft', counting: 'Penghitungan', approved: 'Approved', canceled: 'Dibatalkan' };
      var STATUS_CLASSES = {
        draft: 'bg-background text-neutral-600',
        counting: 'bg-info-soft text-on-info-soft',
        approved: 'bg-success-soft text-on-success-soft',
        canceled: 'bg-danger-soft text-on-danger-soft',
      };

      function setStatus(text, isError) {
        if (!apiStatus) return;
        apiStatus.textContent = text;
        apiStatus.className = 'w-full font-body text-body-sm ' + (isError ? 'text-danger' : 'text-neutral-600');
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
        if (value === null || value === undefined) return '—';
        return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 4 }).format(num(value));
      }

      function fmtDiff(value) {
        if (value === null || value === undefined) return '—';
        var n = num(value);
        var text = fmtQty(Math.abs(n));
        return n > 0 ? '+' + text : (n < 0 ? '-' + text : text);
      }

      function fmtDate(value) {
        if (!value) return '—';
        var parts = String(value).slice(0, 10).split('-');
        if (parts.length !== 3) return SIA.escapeHtml(value);
        return parts[2] + ' ' + MONTHS[num(parts[1]) - 1] + ' ' + parts[0];
      }

      function diffClass(diff) {
        if (diff === null || diff === undefined) return 'text-neutral-600';
        var n = num(diff);
        if (n === 0) return 'text-neutral-900';
        return n < 0 ? 'text-on-danger-soft' : 'text-on-success-soft';
      }

      function setStepper(status, allCounted) {
        var activeStep = 0;
        if (status === 'draft') activeStep = 1;
        else if (status === 'counting') activeStep = allCounted ? 3 : 2;
        else if (status === 'approved') activeStep = 4;

        for (var i = 1; i <= 4; i += 1) {
          var li = document.getElementById('step-' + i);
          var dot = li ? li.querySelector('[data-step-dot]') : null;
          if (!li || !dot) continue;
          var isActive = i === activeStep;
          var isDone = activeStep > 0 && i < activeStep;
          var baseLi = 'flex items-center gap-1 font-body text-body-sm ';
          var baseDot = 'w-6 h-6 rounded-full flex items-center justify-center ';
          if (status === 'canceled') {
            li.className = baseLi + 'text-neutral-600';
            dot.className = baseDot + 'bg-background';
          } else if (isDone) {
            li.className = baseLi + 'text-on-success-soft';
            dot.className = baseDot + 'bg-success-soft';
          } else if (isActive) {
            li.className = baseLi + (i === 4 ? 'text-neutral-900 font-semibold' : 'text-primary-dark font-label text-label-sm');
            dot.className = baseDot + (i === 4 ? 'bg-success text-on-success' : 'bg-primary text-on-primary');
          } else {
            li.className = baseLi + 'text-neutral-600';
            dot.className = baseDot + 'bg-background';
          }
        }
      }

      function syncActionButtons() {
        var status = currentOpname ? currentOpname.status : null;
        btnStart.disabled = status !== 'draft';
        btnSaveItems.disabled = status !== 'counting';
        btnApprove.disabled = status !== 'counting';
        btnCancel.disabled = !(status === 'draft' || status === 'counting');
      }

      function updateSummaryFromRows() {
        if (!currentOpname || !Array.isArray(currentOpname.items)) {
          document.getElementById('summary-total').textContent = '—';
          document.getElementById('summary-uncounted').textContent = '—';
          document.getElementById('summary-diff').textContent = '—';
          return;
        }
        var total = currentOpname.items.length;
        var uncounted = 0;
        var diffCount = 0;
        itemsBody.querySelectorAll('tr[data-stock-batch-id]').forEach(function (tr) {
          var input = tr.querySelector('input[name="qty_physical"]');
          var raw = input ? input.value.trim() : '';
          if (raw === '') {
            uncounted += 1;
            return;
          }
          var diff = num(raw) - num(tr.getAttribute('data-qty-system'));
          if (diff !== 0) diffCount += 1;
        });
        document.getElementById('summary-total').textContent = String(total);
        document.getElementById('summary-uncounted').textContent = String(uncounted);
        document.getElementById('summary-diff').textContent = String(diffCount);
        if (currentOpname.status === 'counting') {
          setStepper('counting', total > 0 && uncounted === 0);
        }
      }

      function renderItems(opname) {
        var items = (opname && Array.isArray(opname.items)) ? opname.items : [];
        var editable = opname && opname.status === 'counting';

        if (!items.length) {
          var emptyText = !opname
            ? 'Pilih atau buat opname terlebih dahulu.'
            : (opname.status === 'draft'
              ? 'Belum ada item. Klik Mulai Hitung untuk membuat item dari stok gudang.'
              : 'Opname ini tidak memiliki item.');
          itemsBody.innerHTML = '<tr><td colspan="7" class="px-3 py-8 text-center font-body text-body-sm text-neutral-600">' + SIA.escapeHtml(emptyText) + '</td></tr>';
        } else {
          itemsBody.innerHTML = items.map(function (item, index) {
            var rowId = 'r' + (index + 1);
            var counted = item.qty_physical !== null && item.qty_physical !== undefined;
            var diff = counted ? num(item.qty_diff) : null;
            return '<tr data-stock-batch-id="' + SIA.escapeHtml(item.stock_batch_id) + '" data-qty-system="' + SIA.escapeHtml(item.qty_system) + '">' +
              '<td class="px-3 py-2"><span class="font-label text-label-sm text-neutral-900">' + SIA.escapeHtml(item.product_name || '-') + '</span>' +
                '<span class="block font-body text-body-sm text-neutral-600 tabular-nums">#' + SIA.escapeHtml(item.product_id || '-') + '</span></td>' +
              '<td class="px-2 py-2 font-body text-body-sm text-neutral-600 tabular-nums">' + SIA.escapeHtml(item.batch_number || '-') + ' • ' + SIA.escapeHtml(fmtDate(item.expiry_date)) + '</td>' +
              '<td class="px-2 py-2 text-right font-body text-body-sm tabular-nums">' + SIA.escapeHtml(fmtQty(item.qty_system)) + '</td>' +
              '<td class="px-2 py-2 text-right"><input id="stock_opname_items--qty_physical--' + rowId + '" name="qty_physical" type="number" min="0" step="0.0001" inputmode="decimal" value="' + SIA.escapeHtml(counted ? item.qty_physical : '') + '" placeholder="Belum dihitung"' + (editable ? '' : ' disabled') + ' class="w-24 h-9 px-2 rounded border border-outline text-right tabular-nums text-body-sm disabled:opacity-60"></td>' +
              '<td class="px-2 py-2 text-right font-label text-label-sm tabular-nums ' + diffClass(diff) + '" data-field="qty_diff">' + SIA.escapeHtml(counted ? fmtDiff(diff) : '—') + '</td>' +
              '<td class="px-2 py-2 text-right font-body text-body-sm text-neutral-600 tabular-nums">—</td>' +
              '<td class="px-3 py-2 font-body text-body-sm ' + (counted ? 'text-on-success-soft' : 'text-neutral-600') + '" data-field="counted_label">' + SIA.escapeHtml(counted ? 'Sudah' : 'Belum') + '</td>' +
              '</tr>';
          }).join('');

          itemsBody.querySelectorAll('input[name="qty_physical"]').forEach(function (input) {
            input.addEventListener('input', function () {
              var tr = input.closest('tr');
              var cell = tr.querySelector('[data-field="qty_diff"]');
              var label = tr.querySelector('[data-field="counted_label"]');
              var raw = input.value.trim();
              if (raw === '') {
                cell.textContent = '—';
                cell.className = 'px-2 py-2 text-right font-label text-label-sm tabular-nums text-neutral-600';
                label.textContent = 'Belum';
                label.className = 'px-3 py-2 font-body text-body-sm text-neutral-600';
              } else {
                var diff = num(raw) - num(tr.getAttribute('data-qty-system'));
                cell.textContent = fmtDiff(diff);
                cell.className = 'px-2 py-2 text-right font-label text-label-sm tabular-nums ' + diffClass(diff);
                label.textContent = 'Sudah';
                label.className = 'px-3 py-2 font-body text-body-sm text-on-success-soft';
              }
              updateSummaryFromRows();
            });
          });
        }

        updateSummaryFromRows();
      }

      function renderOpname(opname) {
        currentOpname = opname || null;
        var warehouse = opname ? warehouseById[String(opname.warehouse_id)] : null;

        document.getElementById('opname-number').textContent = opname ? (opname.number || '#') : '—';
        document.getElementById('opname-warehouse').textContent = opname
          ? (warehouse ? warehouse.name : ('Gudang #' + opname.warehouse_id))
          : '—';
        document.getElementById('opname-date').textContent = opname ? fmtDate(opname.opname_date) : '—';

        var badge = document.getElementById('opname-status-badge');
        if (opname) {
          badge.textContent = STATUS_LABELS[opname.status] || opname.status;
          badge.className = 'inline-flex w-fit items-center px-2 py-1 rounded-full font-label text-label-sm ' + (STATUS_CLASSES[opname.status] || STATUS_CLASSES.draft);
        } else {
          badge.textContent = '—';
          badge.className = 'inline-flex w-fit items-center px-2 py-1 rounded-full bg-background text-neutral-600 font-label text-label-sm';
        }

        var items = opname && Array.isArray(opname.items) ? opname.items : [];
        var allCounted = items.length > 0 && items.every(function (item) {
          return item.qty_physical !== null && item.qty_physical !== undefined;
        });
        setStepper(opname ? opname.status : null, allCounted);
        renderItems(opname);
        syncActionButtons();
      }

      async function selectOpname(id, keepStatusMessage) {
        if (!id) {
          renderOpname(null);
          return;
        }
        var res = await SIA.api('/stock-opnames/' + encodeURIComponent(id));
        selector.value = String(id);
        renderOpname(res.data || null);
        if (!keepStatusMessage) {
          var opname = res.data || {};
          setStatus('Opname ' + (opname.number || id) + ' • ' + (STATUS_LABELS[opname.status] || opname.status || ''));
        }
      }

      async function loadOpnames(preserveSelection) {
        var params = new URLSearchParams({ per_page: '100' });
        if (statusFilter.value) params.set('status', statusFilter.value);
        var res = await SIA.api('/stock-opnames?' + params.toString());
        var rows = res.data || [];
        var selectedId = preserveSelection && selector.value ? selector.value : '';
        selector.innerHTML = '<option value="">— Pilih opname —</option>' + rows.map(function (o) {
          var wh = warehouseById[String(o.warehouse_id)];
          var label = (o.number || ('#' + o.id)) + ' • ' + (o.opname_date || '') + ' • ' + (wh ? wh.name : ('Gudang #' + o.warehouse_id)) + ' • ' + (STATUS_LABELS[o.status] || o.status);
          return '<option value="' + SIA.escapeHtml(o.id) + '">' + SIA.escapeHtml(label) + '</option>';
        }).join('');
        if (selectedId) selector.value = selectedId;
        return rows;
      }

      async function reloadCurrent(preserveSelection) {
        await loadOpnames(preserveSelection);
        if (selector.value) {
          await selectOpname(selector.value, true);
        } else {
          renderOpname(null);
        }
      }

      function fillCreateLookups() {
        var createWarehouse = document.getElementById('create--warehouse_id');
        createWarehouse.innerHTML = '<option value="">— Pilih gudang —</option>' + warehouses.map(function (w) {
          return '<option value="' + SIA.escapeHtml(w.id) + '">' + SIA.escapeHtml(w.code ? w.code + ' — ' + w.name : w.name) + '</option>';
        }).join('');

        document.getElementById('product-checklist').innerHTML = products.length
          ? products.map(function (p) {
              return '<label class="flex items-center gap-2 font-body text-body-sm text-neutral-900"><input type="checkbox" name="product_ids" value="' + SIA.escapeHtml(p.id) + '"> <span>' + SIA.escapeHtml(p.code ? p.code + ' — ' + p.name : p.name) + '</span></label>';
            }).join('')
          : '<p class="font-body text-body-sm text-neutral-600">Tidak ada produk aktif.</p>';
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
          products = prRes.data || [];
        } catch (error) {
          warnings.push('produk (' + (error.code || error.status || 'gagal') + ')');
          products = [];
        }
        warehouseById = {};
        warehouses.forEach(function (w) { warehouseById[String(w.id)] = w; });
        fillCreateLookups();
        if (warnings.length) {
          SIA.notify('Lookup ' + warnings.join(' & ') + ' tidak tersedia; daftar opname tetap dimuat.', true);
        }
      }

      selector.addEventListener('change', async function () {
        try {
          await selectOpname(selector.value);
        } catch (error) {
          handleError('Muat detail opname', error);
        }
      });
      statusFilter.addEventListener('change', async function () {
        try {
          setStatus('Memuat daftar opname…');
          await loadOpnames(false);
          renderOpname(null);
          selector.value = '';
          setStatus('Pilih opname dari daftar.');
        } catch (error) {
          handleError('Muat daftar opname', error);
        }
      });
      document.getElementById('btn-reload').addEventListener('click', async function () {
        try {
          setStatus('Memuat ulang…');
          await reloadCurrent(true);
          setStatus('Data opname dimuat ulang.');
        } catch (error) {
          handleError('Muat ulang opname', error);
        }
      });

      // Panel buat opname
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
        document.getElementById('create--products-fieldset').classList.add('hidden');
        setCreateOpen(false);
      });
      document.getElementById('create--scope').addEventListener('change', function (event) {
        document.getElementById('create--products-fieldset').classList.toggle('hidden', event.target.value !== 'selected');
      });
      createForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        var btn = document.getElementById('btn-create-opname');
        var body = {
          warehouse_id: Number(createForm.elements.warehouse_id.value),
          opname_date: createForm.elements.opname_date.value,
        };
        if (document.getElementById('create--scope').value === 'selected') {
          var checked = Array.from(createForm.querySelectorAll('input[name="product_ids"]:checked')).map(function (input) {
            return Number(input.value);
          });
          if (checked.length) body.product_ids = checked;
        }
        btn.disabled = true;
        try {
          var res = await SIA.api('/stock-opnames', { method: 'POST', body: JSON.stringify(body) });
          var created = res.data || {};
          SIA.notify('Opname ' + (created.number || '') + ' dibuat (draft).');
          createForm.reset();
          document.getElementById('create--products-fieldset').classList.add('hidden');
          setCreateOpen(false);
          await loadOpnames(false);
          if (created.id) {
            await selectOpname(created.id);
          }
        } catch (error) {
          handleError('Buat opname', error);
        } finally {
          btn.disabled = false;
        }
      });

      // Aksi alur
      async function runAction(button, context, fn) {
        if (!currentOpname) {
          SIA.notify('Pilih opname terlebih dahulu.', true);
          return;
        }
        button.disabled = true;
        try {
          var res = await fn();
          renderOpname(res.data || null);
          await loadOpnames(true);
          setStatus(context + ' berhasil: ' + ((res.data || {}).number || currentOpname.number || ''));
        } catch (error) {
          handleError(context, error);
          syncActionButtons();
        } finally {
          syncActionButtons();
        }
      }

      btnStart.addEventListener('click', function () {
        runAction(btnStart, 'Mulai hitung', function () {
          return SIA.api('/stock-opnames/' + encodeURIComponent(currentOpname.id) + '/start', { method: 'POST' });
        });
      });

      btnSaveItems.addEventListener('click', function () {
        if (!currentOpname) return;
        var items = [];
        itemsBody.querySelectorAll('tr[data-stock-batch-id]').forEach(function (tr) {
          var input = tr.querySelector('input[name="qty_physical"]');
          var raw = input ? input.value.trim() : '';
          if (raw !== '') {
            items.push({
              stock_batch_id: Number(tr.getAttribute('data-stock-batch-id')),
              qty_physical: raw,
            });
          }
        });
        if (!items.length) {
          SIA.notify('Belum ada hasil fisik yang diisi.', true);
          setStatus('Isi qty fisik pada minimal satu baris, lalu Simpan Hasil Fisik.', true);
          return;
        }
        runAction(btnSaveItems, 'Simpan hasil fisik', function () {
          return SIA.api('/stock-opnames/' + encodeURIComponent(currentOpname.id) + '/items', {
            method: 'PUT',
            body: JSON.stringify({ items: items }),
          });
        });
      });

      btnApprove.addEventListener('click', function () {
        if (!currentOpname) return;
        if (!window.confirm('Setujui opname ' + (currentOpname.number || '') + '? Selisih stok akan diterapkan dan opname tidak dapat dibatalkan.')) return;
        runAction(btnApprove, 'Setujui opname', function () {
          return SIA.api('/stock-opnames/' + encodeURIComponent(currentOpname.id) + '/approve', { method: 'POST' });
        });
      });

      btnCancel.addEventListener('click', function () {
        if (!currentOpname) return;
        if (!window.confirm('Batalkan opname ' + (currentOpname.number || '') + '?')) return;
        runAction(btnCancel, 'Batalkan opname', function () {
          return SIA.api('/stock-opnames/' + encodeURIComponent(currentOpname.id) + '/cancel', { method: 'POST' });
        });
      });

      (async function init() {
        try {
          var dateInput = document.getElementById('create--opname_date');
          if (dateInput && !dateInput.value) {
            var today = new Date();
            var pad = function (n) { return String(n).padStart(2, '0'); };
            dateInput.value = today.getFullYear() + '-' + pad(today.getMonth() + 1) + '-' + pad(today.getDate());
          }
          await loadLookups();
          await loadOpnames(false);
          setStatus('Pilih opname dari daftar atau buat opname baru.');
          renderOpname(null);
        } catch (error) {
          handleError('Memuat halaman opname', error);
        }
      })();
    })();
    </script>
@endpush
