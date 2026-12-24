@extends('layouts.app')

@section('title', 'Pembelian / Penerimaan Faktur')

@section('content')
{{-- Terhubung ke API v1 (/api/purchases + lookup); field mengikuti api_contract_v1.md; referensi visual: Mockup/pembelian-penerimaan-faktur.html. --}}
<div class="flex flex-wrap items-center justify-between gap-4">
  <div class="flex flex-col gap-1">
    <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
      <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
      <a href="{{ route('inventory.defecta') }}" class="hover:text-primary-dark">Pembelian</a><span aria-hidden="true">/</span>
      <span class="text-neutral-900 font-medium">Penerimaan Faktur</span>
    </nav>
    <div class="flex items-center gap-3">
      <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Pembelian / Penerimaan Faktur</h1>
      <span id="purchase-status-badge" class="inline-flex items-center px-3 py-1 rounded-full bg-info-soft text-on-info-soft font-label text-label-sm">pending</span>
    </div>
  </div>

  <a role="button" href="{{ route('dashboard.shell') }}" id="open-drawer-btn" class="inline-flex items-center gap-2 h-10 px-4 rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">
    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">attach_file</span>
    <span>Di luar API v1: scan faktur</span>
  </a>
</div>

{{-- Toolbar aksi API --}}
<section class="bg-surface border border-outline rounded-md p-3 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-wrap items-center gap-2">
  <label class="flex items-center gap-2 flex-1 min-w-[220px]">
    <span class="font-label text-label-sm text-neutral-600 whitespace-nowrap">Muat faktur</span>
    <select id="ui--purchase_selector" name="purchase_id" class="h-9 flex-1 min-w-0 px-2 rounded border border-outline bg-background font-body text-body-sm text-neutral-900">
      <option value="">— Faktur baru —</option>
    </select>
  </label>
  <button type="button" id="btn-new" class="h-9 px-3 rounded border border-outline bg-background text-neutral-900 font-label text-label-sm hover:bg-primary/10">Faktur Baru</button>
  <button type="submit" form="purchase-form" id="btn-save" class="h-9 px-3 rounded bg-primary text-on-primary font-label text-label-sm hover:bg-primary-dark disabled:opacity-50">Simpan Pending</button>
  <button type="button" id="btn-post" class="h-9 px-3 rounded border border-success text-on-success-soft bg-success-soft font-label text-label-sm hover:opacity-90 disabled:opacity-50">Posting Stok</button>
  <button type="button" id="btn-void" class="h-9 px-3 rounded border border-danger text-on-danger-soft bg-danger-soft font-label text-label-sm hover:opacity-90 disabled:opacity-50">Void Faktur</button>
  <p id="api-status" class="w-full font-body text-body-sm text-neutral-600" role="status">Memuat data master…</p>
</section>

<form id="purchase-form" data-purchase-id="" @csrf>
  <!-- Header Card -->
  <section class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
    <label class="flex flex-col gap-1">
      <span class="font-label text-label-sm text-neutral-900">supplier_id</span>
      <select id="purchases--supplier_id" name="supplier_id" required class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md"><option value="">— Pilih supplier —</option></select>
    </label>
    <label class="flex flex-col gap-1">
      <span class="font-label text-label-sm text-neutral-900">supplier_invoice_number</span>
      <input id="purchases--supplier_invoice_number" name="supplier_invoice_number" type="text" value="" class="h-10 px-3 rounded border border-outline font-body text-body-md tabular-nums">
    </label>
    <label class="flex flex-col gap-1">
      <span class="font-label text-label-sm text-neutral-900">invoice_date</span>
      <input id="purchases--invoice_date" name="invoice_date" type="date" value="" class="h-10 px-3 rounded border border-outline font-body text-body-md tabular-nums">
    </label>
    <label class="flex flex-col gap-1">
      <span class="font-label text-label-sm text-neutral-900">received_date</span>
      <input id="purchases--received_date" name="received_date" type="date" value="" class="h-10 px-3 rounded border border-outline font-body text-body-md tabular-nums">
    </label>
    <label class="flex flex-col gap-1">
      <span class="font-label text-label-sm text-neutral-900">due_date</span>
      <input id="purchases--due_date" name="due_date" type="date" value="" class="h-10 px-3 rounded border border-outline font-body text-body-md tabular-nums">
    </label>
    <label class="flex flex-col gap-1">
      <span class="font-label text-label-sm text-neutral-900">warehouse_id</span>
      <select id="purchases--warehouse_id" name="warehouse_id" required class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md"><option value="">— Pilih gudang —</option></select>
    </label>
    <label class="flex flex-col gap-1">
      <span class="font-label text-label-sm text-neutral-600">Di luar API v1: referensi PO</span>
      <input id="purchase_orders--po_number" name="po_number" type="text" value="PO-20261203-018" disabled class="h-10 px-3 rounded border border-outline bg-background font-body text-body-md tabular-nums opacity-60">
    </label>
  </section>

  <!-- Line Items + Totals -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start mt-4">
    <section class="lg:col-span-8 bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
      <div class="px-3 py-2 border-b border-outline flex items-center justify-between gap-2">
        <h2 class="font-title text-title-lg text-neutral-900">Item Faktur</h2>
        <button type="button" id="btn-add-row" class="h-8 px-3 rounded border border-outline bg-background text-neutral-900 font-label text-label-sm hover:bg-primary/10">+ Tambah Baris</button>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-background border-b border-outline">
              <th class="px-3 py-2 font-label text-label-sm text-neutral-600">Obat / Pabrik</th>
              <th class="px-2 py-2 font-label text-label-sm text-neutral-600">Satuan</th>
              <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">Qty</th>
              <th class="px-2 py-2 font-label text-label-sm text-neutral-600">No. Batch</th>
              <th class="px-2 py-2 font-label text-label-sm text-neutral-600">Tanggal ED</th>
              <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">Harga Beli</th>
              <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">Diskon %</th>
              <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">PPN</th>
              <th class="px-3 py-2 font-label text-label-sm text-neutral-600 text-right">Subtotal</th>
              <th class="px-2 py-2"></th>
            </tr>
          </thead>
          <tbody id="purchase-items-body" class="divide-y divide-outline"></tbody>
        </table>
      </div>
    </section>

    <!-- Totals Card -->
    <aside class="lg:col-span-4 bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-2">
      <h2 class="font-title text-title-lg text-neutral-900 pb-2 border-b border-outline">Ringkasan Faktur</h2>
      <div class="flex justify-between text-body-sm text-neutral-600 tabular-nums"><span>Subtotal</span><span id="total-subtotal">Rp 0</span></div>
      <div class="flex justify-between text-body-sm text-neutral-600 tabular-nums"><span>Diskon (baris + faktur)</span><span id="total-line-discount">-Rp 0</span></div>
      <div class="flex justify-between text-body-sm text-neutral-600 tabular-nums"><span>DPP bersih</span><span id="total-dpp">Rp 0</span></div>
      <div class="flex justify-between text-body-sm text-neutral-600 tabular-nums"><span>PPN</span><span id="total-tax">Rp 0</span></div>
      <label class="flex items-center justify-between gap-2 text-body-sm text-neutral-900 tabular-nums">
        <span>Diskon faktur</span>
        <input id="purchases--discount_amount" name="discount_amount" type="number" min="0" step="0.01" value="0" class="w-32 h-9 px-2 rounded border border-outline bg-background text-right tabular-nums text-body-sm">
      </label>
      <div class="pt-2 border-t border-outline flex justify-between items-center tabular-nums">
        <span class="font-label text-label-lg text-neutral-900">Total</span>
        <span id="total-grand" class="font-headline text-headline-md text-primary-dark">Rp 0</span>
      </div>
      <div class="flex justify-between text-body-sm text-neutral-600 tabular-nums"><span>Terbayar</span><span id="total-paid">Rp 0</span></div>
      <p class="font-body text-body-xs text-neutral-600 mt-1">Perhitungan pajak & total final ditentukan server saat simpan.</p>
    </aside>
  </div>
</form>

<section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET/POST/PUT /purchases, POST /purchases/{id}/post, POST /purchases/{id}/void</strong>; lookup: <strong>GET /suppliers, GET /warehouses, GET /product-units</strong>.</p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Supplier terpilih</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">supplier_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchases.supplier_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Nomor faktur supplier</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">supplier_invoice_number</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchases.supplier_invoice_number</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Tanggal faktur</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">invoice_date</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchases.invoice_date</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Tanggal diterima</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">received_date</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchases.received_date</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Jatuh tempo</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">due_date</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchases.due_date</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Gudang terpilih</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">warehouse_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchases.warehouse_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Diskon faktur</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">discount_amount</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchases.discount_amount</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">PO-20261203-018</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">po_number</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchase_orders.po_number</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Produk / satuan beli (+ pabrik read-only dari produk)</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_unit_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchase_items.product_unit_id → products.manufacturer_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Qty</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">qty</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchase_items.qty</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">No. Batch</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">batch_number</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchase_items.batch_number</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Tanggal ED</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">expiry_date</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchase_items.expiry_date</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Harga beli</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">unit_price</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchase_items.unit_price</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Diskon baris (%)</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">discount_pct</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchase_items.discount_pct</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">PurchaseInput: supplier_id*, warehouse_id*, supplier_invoice_number, invoice_date*, received_date, due_date, discount_amount; items[]: product_unit_id*, qty*, batch_number*, expiry_date*, unit_price*, discount_pct. Status pending|posted|void; payment_status unpaid|partial|paid (dihitung). Void memakai reason.</p><p class="font-body text-body-sm text-neutral-600 mt-2">Field server (readonly): tenant_id, branch_id, created_by, number, status, total_amount, paid_amount. Pabrik tidak dikirim di payload; diambil dari relasi produk pada lookup /product-units.</p></section>
@endsection

@push('scripts')
<script>
(function () {
  if (!SIA.requireAuth()) return;

  const form = document.getElementById('purchase-form');
  const itemsBody = document.getElementById('purchase-items-body');
  const statusBadge = document.getElementById('purchase-status-badge');
  const apiStatus = document.getElementById('api-status');
  const selector = document.getElementById('ui--purchase_selector');
  const btnNew = document.getElementById('btn-new');
  const btnSave = document.getElementById('btn-save');
  const btnPost = document.getElementById('btn-post');
  const btnVoid = document.getElementById('btn-void');
  const btnAddRow = document.getElementById('btn-add-row');

  const lookups = { suppliers: [], warehouses: [], productUnits: [] };
  const productUnitById = {};
  const supplierById = {};
  const VAT_RATE_PCT = 11; // Estimasi FE; tarif final dihitung server dari tenants.vat_rate_pct & is_pkp.
  let currentId = null;
  let currentStatus = 'pending';
  let lastDueDateAuto = '';
  let rowSeq = 0;

  function round2(n) {
    return Math.round((Number(n) + Number.EPSILON) * 100) / 100;
  }

  function rupiah(value) {
    const n = Number(value || 0);
    return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(isNaN(n) ? 0 : n);
  }

  function updateAutoDueDate(force) {
    const sup = supplierById[String(form.elements.supplier_id.value)];
    const invoice = form.elements.invoice_date.value;
    if (!sup || !invoice) return;
    const term = Math.max(0, Number(sup.payment_term_days || 0));
    const date = new Date(invoice + 'T00:00:00');
    date.setDate(date.getDate() + term);
    const pad = function (n) { return String(n).padStart(2, '0'); };
    const auto = date.getFullYear() + '-' + pad(date.getMonth() + 1) + '-' + pad(date.getDate());
    if (force || !form.elements.due_date.value || form.elements.due_date.value === lastDueDateAuto) {
      form.elements.due_date.value = auto;
      lastDueDateAuto = auto;
    }
  }

  function setStatus(text, isError) {
    if (!apiStatus) return;
    apiStatus.textContent = text;
    apiStatus.className = 'w-full font-body text-body-sm ' + (isError ? 'text-danger' : 'text-neutral-600');
  }

  function handleError(context, error) {
    const msg = SIA.errorMessage(error);
    setStatus(context + ': ' + msg + (error.status ? ' (HTTP ' + error.status + ')' : ''), true);
    SIA.notify(context + ': ' + msg, true);
  }

  function optionsFor(list, placeholder, selected) {
    let html = '<option value="">' + SIA.escapeHtml(placeholder) + '</option>';
    list.forEach(function (row) {
      const label = row.code ? row.code + ' — ' + row.name : row.name;
      html += '<option value="' + SIA.escapeHtml(row.id) + '"' +
        (String(selected) === String(row.id) ? ' selected' : '') + '>' +
        SIA.escapeHtml(label || row.id) + '</option>';
    });
    return html;
  }

  function productUnitOptions(selected) {
    let html = '<option value="">— Pilih obat / satuan —</option>';
    let found = false;
    lookups.productUnits.forEach(function (pu) {
      const p = pu.product || {};
      const u = pu.unit || {};
      const mfr = p.manufacturer ? ' · ' + p.manufacturer.name : '';
      const label = (p.name || p.code || 'Produk') + ' (' + (u.name || 'Satuan') + ')' + mfr;
      if (String(selected) === String(pu.id)) found = true;
      html += '<option value="' + SIA.escapeHtml(pu.id) + '"' +
        (String(selected) === String(pu.id) ? ' selected' : '') + '>' +
        SIA.escapeHtml(label) + '</option>';
    });
    if (selected && !found) {
      html += '<option value="' + SIA.escapeHtml(selected) + '" selected>#' + SIA.escapeHtml(selected) + ' (satuan tidak aktif)</option>';
    }
    return html;
  }

  function unitOptionsHTML() {
    let html = '<option value="">— Pilih obat / satuan —</option>';
    lookups.productUnits.forEach(function (pu) {
      const p = pu.product || {};
      const u = pu.unit || {};
      const mfr = p.manufacturer ? ' · ' + p.manufacturer.name : '';
      html += '<option value="' + SIA.escapeHtml(pu.id) + '">' +
        SIA.escapeHtml((p.name || p.code || 'Produk') + ' (' + (u.name || 'Satuan') + ')' + mfr) + '</option>';
    });
    return html;
  }

  function addRow(values) {
    values = values || {};
    rowSeq += 1;
    const r = 'r' + rowSeq;
    const pu = productUnitById[String(values.product_unit_id)] || null;
    const tr = document.createElement('tr');
    tr.setAttribute('data-row', r);
    tr.innerHTML =
      '<td class="px-3 py-2">' +
        '<select id="purchase_items--product_unit_id--' + r + '" name="product_unit_id" class="w-44 max-w-full h-9 px-1 rounded border border-outline bg-surface font-body text-body-sm">' + (values.product_unit_id ? productUnitOptions(values.product_unit_id) : unitOptionsHTML()) + '</select>' +
        '<span data-field="manufacturer" class="block font-body text-body-xs text-neutral-600 mt-0.5">' + SIA.escapeHtml(pu && pu.product && pu.product.manufacturer ? pu.product.manufacturer.name : '') + '</span>' +
      '</td>' +
      '<td class="px-2 py-2 font-body text-body-sm text-neutral-600" data-field="unit">' + SIA.escapeHtml(pu && pu.unit ? pu.unit.name : '') + '</td>' +
      '<td class="px-2 py-2 text-right"><input id="purchase_items--qty--' + r + '" name="qty" type="number" min="0.0001" step="0.0001" value="' + SIA.escapeHtml(values.qty !== undefined ? Number(values.qty) : 1) + '" class="w-16 h-9 px-1 rounded border border-outline text-right tabular-nums text-body-sm"></td>' +
      '<td class="px-2 py-2"><input id="purchase_items--batch_number--' + r + '" name="batch_number" type="text" value="' + SIA.escapeHtml(values.batch_number || '') + '" class="w-24 h-9 px-1 rounded border border-outline tabular-nums text-body-sm"></td>' +
      '<td class="px-2 py-2"><input id="purchase_items--expiry_date--' + r + '" name="expiry_date" type="date" value="' + SIA.escapeHtml(values.expiry_date || '') + '" class="h-9 px-1 rounded border border-outline tabular-nums text-body-sm"></td>' +
      '<td class="px-2 py-2 text-right"><input id="purchase_items--unit_price--' + r + '" name="unit_price" type="number" min="0" step="0.01" value="' + SIA.escapeHtml(values.unit_price !== undefined ? Number(values.unit_price) : 0) + '" class="w-24 h-9 px-1 rounded border border-outline text-right tabular-nums text-body-sm"></td>' +
      '<td class="px-2 py-2 text-right"><input id="purchase_items--discount_pct--' + r + '" name="discount_pct" type="number" min="0" max="100" step="0.01" value="' + SIA.escapeHtml(values.discount_pct !== undefined ? Number(values.discount_pct) : 0) + '" class="w-16 h-9 px-1 rounded border border-outline text-right tabular-nums text-body-sm"></td>' +
      '<td class="px-2 py-2 text-right font-body text-body-sm tabular-nums" data-field="tax">0%</td>' +
      '<td class="px-3 py-2 text-right font-label text-label-sm text-neutral-900 tabular-nums" data-field="subtotal">Rp 0</td>' +
      '<td class="px-2 py-2"><button type="button" data-remove-row class="w-8 h-8 inline-flex items-center justify-center rounded text-neutral-600 hover:bg-danger-soft hover:text-on-danger-soft" aria-label="Hapus baris"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span></button></td>';
    itemsBody.appendChild(tr);
    tr.querySelector('select[name="product_unit_id"]').addEventListener('change', onProductChange);
    tr.querySelectorAll('input').forEach(function (input) {
      input.addEventListener('input', recalculate);
    });
    tr.querySelector('[data-remove-row]').addEventListener('click', function () {
      tr.remove();
      if (!itemsBody.children.length) addRow();
      recalculate();
    });
    onProductChange(tr.querySelector('select[name="product_unit_id"]'), tr);
    recalculate();
    return tr;
  }

  function onProductChange(select, tr) {
    tr = tr || select.closest('tr');
    const pu = productUnitById[String(select.value)] || null;
    tr.querySelector('[data-field="unit"]').textContent = pu && pu.unit ? pu.unit.name : '';
    tr.querySelector('[data-field="manufacturer"]').textContent =
      pu && pu.product && pu.product.manufacturer ? pu.product.manufacturer.name : '';
    recalculate();
  }

  function readRow(tr) {
    const unit = productUnitById[String(tr.querySelector('select[name="product_unit_id"]').value)] || null;
    const qty = Number(tr.querySelector('input[name="qty"]').value || 0);
    const price = Number(tr.querySelector('input[name="unit_price"]').value || 0);
    const discPct = Number(tr.querySelector('input[name="discount_pct"]').value || 0);
    const gross = round2(qty * price);
    const disc = round2(gross * Math.min(Math.max(discPct, 0), 100) / 100);
    const net = round2(gross - disc);
    return {
      tr: tr,
      gross: gross,
      disc: disc,
      net: net,
      taxable: !!(unit && unit.product && unit.product.is_taxable),
    };
  }

  // Estimasi mengikuti rumus server: diskon faktur mengurangi DPP dulu, lalu PPN dari DPP bersih.
  function recalculate() {
    const rows = Array.from(itemsBody.querySelectorAll('tr')).map(readRow);
    const gross = round2(rows.reduce(function (s, r) { return s + r.gross; }, 0));
    const lineDisc = round2(rows.reduce(function (s, r) { return s + r.disc; }, 0));
    const netTotal = round2(rows.reduce(function (s, r) { return s + r.net; }, 0));
    const requestedHeaderDisc = Math.max(0, Number(form.elements.discount_amount.value || 0));
    const headerDisc = Math.min(requestedHeaderDisc, netTotal);

    let remaining = headerDisc;
    let tax = 0;
    rows.forEach(function (r, index) {
      let alloc = index === rows.length - 1
        ? remaining
        : (netTotal > 0 ? round2(headerDisc * (r.net / netTotal)) : 0);
      alloc = Math.min(alloc, remaining);
      remaining = round2(remaining - alloc);
      const dpp = round2(r.net - alloc);
      const rowTax = r.taxable ? round2(dpp * VAT_RATE_PCT / 100) : 0;
      tax = round2(tax + rowTax);
      r.tr.querySelector('[data-field="tax"]').textContent = r.taxable ? VAT_RATE_PCT + '%' : '0%';
      r.tr.querySelector('[data-field="subtotal"]').textContent = rupiah(round2(dpp + rowTax));
    });

    const dpp = round2(netTotal - headerDisc);
    document.getElementById('total-subtotal').textContent = rupiah(gross);
    document.getElementById('total-line-discount').textContent = '-' + rupiah(round2(lineDisc + headerDisc));
    document.getElementById('total-dpp').textContent = rupiah(dpp);
    document.getElementById('total-tax').textContent = rupiah(tax);
    document.getElementById('total-grand').textContent = rupiah(round2(dpp + tax));
  }

  function setBadge(status) {
    const s = status || 'pending';
    currentStatus = s;
    statusBadge.textContent = s + (currentId ? ' · #' + currentId : '');
    statusBadge.className = 'inline-flex items-center px-3 py-1 rounded-full font-label text-label-sm ' + (
      s === 'posted' ? 'bg-success-soft text-on-success-soft' :
      s === 'void' ? 'bg-danger-soft text-on-danger-soft' :
      'bg-info-soft text-on-info-soft'
    );
  }

  function syncActions(status) {
    const s = status || 'pending';
    const isNew = currentId === null;
    btnSave.disabled = s !== 'pending';
    btnPost.disabled = isNew || s !== 'pending';
    btnVoid.disabled = isNew || s !== 'posted';
  }

  function applyPurchase(p) {
    currentId = p.id;
    form.setAttribute('data-purchase-id', String(p.id));
    form.elements.supplier_id.value = p.supplier_id || '';
    form.elements.supplier_invoice_number.value = p.supplier_invoice_number || '';
    form.elements.invoice_date.value = p.invoice_date || '';
    form.elements.received_date.value = p.received_date || '';
    form.elements.due_date.value = p.due_date || '';
    form.elements.warehouse_id.value = p.warehouse_id || '';
    const lineDiscTotal = (p.items || []).reduce(function (sum, item) {
      const gross = round2(Number(item.qty) * Number(item.unit_price));
      return round2(sum + round2(gross * Math.min(Math.max(Number(item.discount_pct || 0), 0), 100) / 100));
    }, 0);
    form.elements.discount_amount.value = Math.max(0, round2(Number(p.discount_amount || 0) - lineDiscTotal));
    lastDueDateAuto = '';
    updateAutoDueDate(false);

    itemsBody.innerHTML = '';
    (p.items || []).forEach(function (item) {
      addRow({
        product_unit_id: item.product_unit_id,
        qty: item.qty,
        batch_number: item.batch_number,
        expiry_date: item.expiry_date,
        unit_price: item.unit_price,
        discount_pct: item.discount_pct,
      });
    });
    if (!itemsBody.children.length) addRow();

    // Total final dari server (otoritatif); ringkasan live diperbarui saat diedit.
    document.getElementById('total-subtotal').textContent = rupiah(p.subtotal_amount);
    document.getElementById('total-tax').textContent = rupiah(p.tax_amount);
    document.getElementById('total-grand').textContent = rupiah(p.total_amount);
    document.getElementById('total-paid').textContent = rupiah(p.paid_amount);
    setBadge(p.status);
    syncActions(p.status);
    setStatus('Faktur ' + p.number + ' · status ' + p.status + ' · pembayaran ' + p.payment_status);
  }

  function resetForm() {
    currentId = null;
    form.setAttribute('data-purchase-id', '');
    form.elements.supplier_invoice_number.value = '';
    const today = new Date().toISOString().slice(0, 10);
    form.elements.invoice_date.value = today;
    form.elements.received_date.value = today;
    form.elements.due_date.value = today;
    form.elements.discount_amount.value = 0;
    if (lookups.suppliers.length) form.elements.supplier_id.value = lookups.suppliers[0].id;
    if (lookups.warehouses.length) form.elements.warehouse_id.value = lookups.warehouses[0].id;
    lastDueDateAuto = '';
    updateAutoDueDate(true);
    itemsBody.innerHTML = '';
    addRow();
    document.getElementById('total-paid').textContent = rupiah(0);
    selector.value = '';
    setBadge('pending');
    syncActions('pending');
    setStatus('Faktur baru siap disimpan (pending).');
  }

  function payload() {
    const rows = Array.from(itemsBody.querySelectorAll('tr')).filter(function (tr) {
      return tr.querySelector('select[name="product_unit_id"]').value !== '';
    }).map(function (tr) {
      return {
        product_unit_id: Number(tr.querySelector('select[name="product_unit_id"]').value),
        qty: tr.querySelector('input[name="qty"]').value,
        batch_number: tr.querySelector('input[name="batch_number"]').value,
        expiry_date: tr.querySelector('input[name="expiry_date"]').value,
        unit_price: tr.querySelector('input[name="unit_price"]').value,
        discount_pct: tr.querySelector('input[name="discount_pct"]').value || 0,
      };
    });
    return {
      supplier_id: Number(form.elements.supplier_id.value),
      warehouse_id: Number(form.elements.warehouse_id.value),
      supplier_invoice_number: form.elements.supplier_invoice_number.value,
      invoice_date: form.elements.invoice_date.value,
      received_date: form.elements.received_date.value,
      due_date: form.elements.due_date.value,
      discount_amount: form.elements.discount_amount.value || 0,
      items: rows,
    };
  }

  async function loadPurchases() {
    const res = await SIA.api('/purchases?per_page=100');
    let html = '<option value="">— Faktur baru —</option>';
    (res.data || []).forEach(function (p) {
      html += '<option value="' + SIA.escapeHtml(p.id) + '"' +
        (String(currentId) === String(p.id) ? ' selected' : '') + '>' +
        SIA.escapeHtml(p.number + ' · ' + (p.supplier_invoice_number || '-') + ' · ' + p.status) +
        '</option>';
    });
    selector.innerHTML = html;
    if (currentId !== null) selector.value = String(currentId);
  }

  async function loadLookups() {
    const [suppliers, warehouses, productUnits] = await Promise.all([
      SIA.api('/suppliers?per_page=200'),
      SIA.api('/warehouses?per_page=200'),
      SIA.api('/product-units?per_page=500'),
    ]);
    lookups.suppliers = suppliers.data || [];
    lookups.warehouses = warehouses.data || [];
    lookups.productUnits = productUnits.data || [];
    lookups.productUnits.forEach(function (pu) { productUnitById[String(pu.id)] = pu; });
    lookups.suppliers.forEach(function (s) { supplierById[String(s.id)] = s; });

    form.elements.supplier_id.innerHTML = optionsFor(lookups.suppliers, '— Pilih supplier —');
    form.elements.warehouse_id.innerHTML = optionsFor(lookups.warehouses, '— Pilih gudang —');
    itemsBody.querySelectorAll('select[name="product_unit_id"]').forEach(function (select) {
      select.innerHTML = unitOptionsHTML();
      onProductChange(select);
    });
  }

  form.addEventListener('submit', async function (event) {
    event.preventDefault();
    const body = payload();
    if (!body.supplier_id || !body.warehouse_id || !body.items.length) {
      setStatus('Supplier, gudang, dan minimal satu item wajib diisi.', true);
      SIA.notify('Supplier, gudang, dan minimal satu item wajib diisi.', true);
      return;
    }
    btnSave.disabled = true;
    try {
      const res = currentId === null
        ? await SIA.api('/purchases', { method: 'POST', body: JSON.stringify(body) })
        : await SIA.api('/purchases/' + currentId, { method: 'PUT', body: JSON.stringify(body) });
      applyPurchase(res.data);
      await loadPurchases();
      SIA.notify('Faktur ' + res.data.number + ' tersimpan (' + res.data.status + ').');
    } catch (error) {
      handleError('Simpan gagal', error);
    } finally {
      syncActions(currentStatus);
    }
  });

  btnNew.addEventListener('click', function () { resetForm(); });
  btnAddRow.addEventListener('click', function () { addRow(); });

  btnPost.addEventListener('click', async function () {
    if (currentId === null) return;
    btnPost.disabled = true;
    try {
      const res = await SIA.api('/purchases/' + currentId + '/post', { method: 'POST' });
      applyPurchase(res.data);
      await loadPurchases();
      SIA.notify('Stok masuk dari faktur ' + res.data.number + ' berhasil diposting.');
    } catch (error) {
      handleError('Posting gagal', error);
    } finally {
      syncActions(currentStatus);
    }
  });

  btnVoid.addEventListener('click', async function () {
    if (currentId === null) return;
    const reason = window.prompt('Alasan void faktur (wajib, dicatat di log aktivitas):');
    if (reason === null) return;
    if (!reason.trim()) {
      setStatus('Alasan void wajib diisi.', true);
      return;
    }
    btnVoid.disabled = true;
    try {
      const res = await SIA.api('/purchases/' + currentId + '/void', {
        method: 'POST',
        body: JSON.stringify({ reason: reason.trim() }),
      });
      applyPurchase(res.data);
      await loadPurchases();
      SIA.notify('Faktur ' + res.data.number + ' di-void.');
    } catch (error) {
      handleError('Void gagal', error);
    } finally {
      syncActions(currentStatus);
    }
  });

  selector.addEventListener('change', async function () {
    if (!selector.value) { resetForm(); return; }
    try {
      const res = await SIA.api('/purchases/' + selector.value);
      applyPurchase(res.data);
    } catch (error) {
      handleError('Muat faktur gagal', error);
    }
  });

  form.elements.supplier_id.addEventListener('change', function () {
    lastDueDateAuto = '';
    updateAutoDueDate(true);
  });
  form.elements.invoice_date.addEventListener('change', function () {
    lastDueDateAuto = '';
    updateAutoDueDate(true);
  });
  form.elements.discount_amount.addEventListener('input', recalculate);

  (async function init() {
    try {
      await loadLookups();
      resetForm();
      await loadPurchases();
    } catch (error) {
      handleError('Memuat data gagal', error);
    }
  })();
})();
</script>
@endpush
