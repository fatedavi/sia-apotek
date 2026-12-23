@extends('layouts.app')

@section('title', 'Pembelian / Penerimaan Faktur')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/pembelian-penerimaan-faktur.html. Tidak terhubung ke API/database. --}}
    
        <div class="flex flex-wrap items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
              <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
              <a href="{{ route('inventory.defecta') }}" class="hover:text-primary-dark">Pembelian</a><span aria-hidden="true">/</span>
              <span class="text-neutral-900 font-medium">Penerimaan Faktur</span>
            </nav>
            <div class="flex items-center gap-3">
              <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Pembelian / Penerimaan Faktur</h1>
              <span class="inline-flex items-center px-3 py-1 rounded-full bg-info-soft text-on-info-soft font-label text-label-sm">pending</span>
            </div>
          </div>

          <a role="button" href="{{ route('dashboard.shell') }}" id="open-drawer-btn" class="inline-flex items-center gap-2 h-10 px-4 rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">attach_file</span>
            <span>Di luar API v1: scan faktur</span>
          </a>
        </div>

        <!-- Header Card -->
        <section class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-neutral-900">supplier_id</span>
            <select id="purchases--supplier_id" name="supplier_id" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md"><option selected>PT Kimia Farma Trading</option></select>
          </label>
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-neutral-900">supplier_invoice_number</span>
            <input id="purchases--supplier_invoice_number" name="supplier_invoice_number" type="text" value="FK-KF-20261203-881" class="h-10 px-3 rounded border border-outline font-body text-body-md tabular-nums">
          </label>
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-neutral-900">invoice_date</span>
            <input id="purchases--invoice_date" name="invoice_date" type="date" value="2026-12-02" class="h-10 px-3 rounded border border-outline font-body text-body-md tabular-nums">
          </label>
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-neutral-900">received_date</span>
            <input id="purchases--received_date" name="received_date" type="date" value="2026-12-03" class="h-10 px-3 rounded border border-outline font-body text-body-md tabular-nums">
          </label>
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-neutral-900">due_date</span>
            <input id="purchases--due_date" name="due_date" type="date" value="2027-01-01" class="h-10 px-3 rounded border border-outline font-body text-body-md tabular-nums">
          </label>
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-neutral-900">warehouse_id</span>
            <select id="purchases--warehouse_id" name="warehouse_id" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md"><option selected>Gudang Utama Pusat</option></select>
          </label>
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-neutral-900">Di luar API v1: referensi PO</span>
            <input id="purchase_orders--po_number" name="po_number" type="text" value="PO-20261203-018" class="h-10 px-3 rounded border border-outline bg-background font-body text-body-md tabular-nums">
          </label>
        </section>

        <!-- Line Items + Totals -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
          <section class="lg:col-span-8 bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="bg-background border-b border-outline">
                    <th class="px-3 py-2 font-label text-label-sm text-neutral-600">Obat</th>
                    <th class="px-2 py-2 font-label text-label-sm text-neutral-600">Satuan</th>
                    <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">Qty</th>
                    <th class="px-2 py-2 font-label text-label-sm text-neutral-600">No. Batch</th>
                    <th class="px-2 py-2 font-label text-label-sm text-neutral-600">Tanggal ED</th>
                    <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">Harga Beli</th>
                    <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">Diskon</th>
                    <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">PPN</th>
                    <th class="px-3 py-2 font-label text-label-sm text-neutral-600 text-right">Subtotal</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                  <tr>
                    <td class="px-3 py-2 font-label text-label-sm text-neutral-900">Amoxsan 500mg</td>
                    <td class="px-2 py-2 font-body text-body-sm text-neutral-600">Box</td>
                    <td class="px-2 py-2 text-right"><input id="purchase_items--qty--r1" name="qty" type="number" value="10" class="w-14 h-9 px-1 rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-2 py-2"><input id="purchase_items--batch_number--r1" name="batch_number" type="text" value="B261109" class="w-24 h-9 px-1 rounded border border-outline tabular-nums text-body-sm"></td>
                    <td class="px-2 py-2"><input id="purchase_items--expiry_date--r1" name="expiry_date" type="date" value="2028-06-30" class="h-9 px-1 rounded border border-outline tabular-nums text-body-sm"></td>
                    <td class="px-2 py-2 text-right"><input id="purchase_items--unit_price--r1" name="unit_price" type="text" value="125.000" class="w-24 h-9 px-1 rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-2 py-2 text-right font-body text-body-sm tabular-nums">5%</td>
                    <td class="px-2 py-2 text-right font-body text-body-sm tabular-nums">11%</td>
                    <td class="px-3 py-2 text-right font-label text-label-sm text-neutral-900 tabular-nums">Rp 1.318.125</td>
                  </tr>
                  <tr>
                    <td class="px-3 py-2 font-label text-label-sm text-neutral-900">Sanmol 500mg</td>
                    <td class="px-2 py-2 font-body text-body-sm text-neutral-600">Box</td>
                    <td class="px-2 py-2 text-right"><input id="purchase_items--qty--r2" name="qty" type="number" value="20" class="w-14 h-9 px-1 rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-2 py-2"><input id="purchase_items--batch_number--r2" name="batch_number" type="text" value="S260412" class="w-24 h-9 px-1 rounded border border-outline tabular-nums text-body-sm"></td>
                    <td class="px-2 py-2"><input id="purchase_items--expiry_date--r2" name="expiry_date" type="date" value="2027-09-15" class="h-9 px-1 rounded border border-warning bg-warning-soft text-on-warning-soft tabular-nums text-body-sm" title="ED kurang dari 12 bulan"></td>
                    <td class="px-2 py-2 text-right"><input id="purchase_items--unit_price--r2" name="unit_price" type="text" value="42.000" class="w-24 h-9 px-1 rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-2 py-2 text-right font-body text-body-sm tabular-nums">0%</td>
                    <td class="px-2 py-2 text-right font-body text-body-sm tabular-nums">11%</td>
                    <td class="px-3 py-2 text-right font-label text-label-sm text-neutral-900 tabular-nums">Rp 932.400</td>
                  </tr>
                  <tr>
                    <td class="px-3 py-2 font-label text-label-sm text-neutral-900">Vitamin C 1000mg</td>
                    <td class="px-2 py-2 font-body text-body-sm text-neutral-600">Botol</td>
                    <td class="px-2 py-2 text-right"><input id="purchase_items--qty--r3" name="qty" type="number" value="12" class="w-14 h-9 px-1 rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-2 py-2"><input id="purchase_items--batch_number--r3" name="batch_number" type="text" value="V251201" class="w-24 h-9 px-1 rounded border border-outline tabular-nums text-body-sm"></td>
                    <td class="px-2 py-2"><input id="purchase_items--expiry_date--r3" name="expiry_date" type="date" value="2027-04-10" class="h-9 px-1 rounded border border-danger bg-danger-soft text-on-danger-soft tabular-nums text-body-sm" title="ED kurang dari 6 bulan"></td>
                    <td class="px-2 py-2 text-right"><input id="purchase_items--unit_price--r3" name="unit_price" type="text" value="24.000" class="w-24 h-9 px-1 rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-2 py-2 text-right font-body text-body-sm tabular-nums">0%</td>
                    <td class="px-2 py-2 text-right font-body text-body-sm tabular-nums">11%</td>
                    <td class="px-3 py-2 text-right font-label text-label-sm text-neutral-900 tabular-nums">Rp 319.680</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>

          <!-- Totals Card -->
          <aside class="lg:col-span-4 bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-2">
            <h2 class="font-title text-title-lg text-neutral-900 pb-2 border-b border-outline">Ringkasan Faktur</h2>
            <div class="flex justify-between text-body-sm text-neutral-600 tabular-nums"><span>Subtotal</span><span>Rp 2.378.000</span></div>
            <div class="flex justify-between text-body-sm text-neutral-600 tabular-nums"><span>Diskon</span><span>-Rp 62.500</span></div>
            <div class="flex justify-between text-body-sm text-neutral-600 tabular-nums"><span>DPP</span><span>Rp 2.315.500</span></div>
            <div class="flex justify-between text-body-sm text-neutral-600 tabular-nums"><span>PPN (11%)</span><span>Rp 254.705</span></div>
            <div class="pt-2 border-t border-outline flex justify-between items-center tabular-nums">
              <span class="font-label text-label-lg text-neutral-900">Total</span>
              <span class="font-headline text-headline-md text-primary-dark">Rp 2.570.205</span>
            </div>
            <div class="flex justify-between text-body-sm text-neutral-600 tabular-nums"><span>Terbayar</span><span>Rp 0</span></div>
          </aside>
        </div>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET/POST/PUT /purchases, POST /purchases/{id}/post, POST /purchases/{id}/void</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">PT Kimia Farma Trading</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">supplier_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchases.supplier_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">FK-KF-20261203-881</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">supplier_invoice_number</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchases.supplier_invoice_number</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">2026-12-02</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">invoice_date</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchases.invoice_date</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">2026-12-03</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">received_date</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchases.received_date</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">2027-01-01</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">due_date</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchases.due_date</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Gudang Utama Pusat</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">warehouse_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchases.warehouse_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">PO-20261203-018</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">po_number</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchase_orders.po_number</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Amoxsan 500mg</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_name</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.name</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Box</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_unit_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchase_items.product_unit_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">10</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">qty</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchase_items.qty</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">B261109</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">batch_number</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchase_items.batch_number</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">2028-06-30</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">expiry_date</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchase_items.expiry_date</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">125.000</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">unit_price</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchase_items.unit_price</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">PurchaseInput: supplier_id*, warehouse_id*, supplier_invoice_number, invoice_date*, received_date, due_date, discount_amount; items[]: product_unit_id*, qty*, batch_number*, expiry_date*, unit_price*, discount_pct. Status pending|posted|void; payment_status unpaid|partial|paid (dihitung). Void memakai reason.</p><p class="font-body text-body-sm text-neutral-600 mt-2">Field kontrak v1 — POST /purchases — PurchaseInput: supplier_id, warehouse_id, supplier_invoice_number, invoice_date, received_date, due_date, discount_amount. items[]: product_unit_id, qty, batch_number, expiry_date, unit_price, discount_pct. status: pending|posted|void; payment_status: unpaid|partial|paid. Aksi: POST /purchases/{id}/post, POST /purchases/{id}/void (reason).</p></section>
@endsection

@push('scripts')
    <script>
(function () {
      const drawer = document.getElementById('scan-drawer');
      const openBtn = document.getElementById('open-drawer-btn');
      const closeBtn = document.getElementById('close-drawer-btn');
      if (drawer && openBtn && closeBtn) {
        openBtn.addEventListener('click', function () { drawer.classList.remove('hidden'); });
        closeBtn.addEventListener('click', function () { drawer.classList.add('hidden'); });
      }
    })();
    </script>
@endpush
