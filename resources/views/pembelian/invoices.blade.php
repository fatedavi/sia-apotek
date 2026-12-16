@extends('layouts.app')

@section('title', 'Pembelian / Penerimaan Faktur')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/pembelian-penerimaan-faktur.html. Tidak terhubung ke API/database. --}}
    
        <div class="flex flex-wrap items-center justify-between gap-lg">
          <div class="flex flex-col gap-xs">
            <nav aria-label="Breadcrumb" class="flex items-center gap-xs font-body text-body-sm text-neutral-600">
              <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
              <a href="{{ route('inventory.defecta') }}" class="hover:text-primary-dark">Pembelian</a><span aria-hidden="true">/</span>
              <span class="text-neutral-900 font-medium">Penerimaan Faktur</span>
            </nav>
            <div class="flex items-center gap-md">
              <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Pembelian / Penerimaan Faktur</h1>
              <span class="inline-flex items-center px-md py-xs rounded-full bg-info-soft text-on-info-soft font-label text-label-sm">pending</span>
            </div>
          </div>

          <a role="button" href="{{ route('dashboard.shell') }}" id="open-drawer-btn" class="inline-flex items-center gap-sm h-10 px-lg rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">attach_file</span>
            <span>Di luar API v1: scan faktur</span>
          </a>
        </div>

        <!-- Header Card -->
        <section class="bg-surface border border-outline rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-md">
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-sm text-neutral-900">supplier_id</span>
            <select class="h-10 px-md rounded border border-outline bg-surface font-body text-body-md"><option selected>PT Kimia Farma Trading</option></select>
          </label>
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-sm text-neutral-900">supplier_invoice_number</span>
            <input type="text" value="FK-KF-20261203-881" class="h-10 px-md rounded border border-outline font-body text-body-md tabular-nums">
          </label>
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-sm text-neutral-900">invoice_date</span>
            <input type="date" value="2026-12-02" class="h-10 px-md rounded border border-outline font-body text-body-md tabular-nums">
          </label>
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-sm text-neutral-900">received_date</span>
            <input type="date" value="2026-12-03" class="h-10 px-md rounded border border-outline font-body text-body-md tabular-nums">
          </label>
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-sm text-neutral-900">due_date</span>
            <input type="date" value="2027-01-01" class="h-10 px-md rounded border border-outline font-body text-body-md tabular-nums">
          </label>
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-sm text-neutral-900">warehouse_id</span>
            <select class="h-10 px-md rounded border border-outline bg-surface font-body text-body-md"><option selected>Gudang Utama Pusat</option></select>
          </label>
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-sm text-neutral-900">Di luar API v1: referensi PO</span>
            <input type="text" value="PO-20261203-018" class="h-10 px-md rounded border border-outline bg-background font-body text-body-md tabular-nums">
          </label>
        </section>

        <!-- Line Items + Totals -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">
          <section class="lg:col-span-8 bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="bg-background border-b border-outline">
                    <th class="px-md py-sm font-label text-label-sm text-neutral-600">Obat</th>
                    <th class="px-sm py-sm font-label text-label-sm text-neutral-600">Satuan</th>
                    <th class="px-sm py-sm font-label text-label-sm text-neutral-600 text-right">Qty</th>
                    <th class="px-sm py-sm font-label text-label-sm text-neutral-600">No. Batch</th>
                    <th class="px-sm py-sm font-label text-label-sm text-neutral-600">Tanggal ED</th>
                    <th class="px-sm py-sm font-label text-label-sm text-neutral-600 text-right">Harga Beli</th>
                    <th class="px-sm py-sm font-label text-label-sm text-neutral-600 text-right">Diskon</th>
                    <th class="px-sm py-sm font-label text-label-sm text-neutral-600 text-right">PPN</th>
                    <th class="px-md py-sm font-label text-label-sm text-neutral-600 text-right">Subtotal</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                  <tr>
                    <td class="px-md py-sm font-label text-label-sm text-neutral-900">Amoxsan 500mg</td>
                    <td class="px-sm py-sm font-body text-body-sm text-neutral-600">Box</td>
                    <td class="px-sm py-sm text-right"><input type="number" value="10" class="w-14 h-9 px-xs rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-sm py-sm"><input type="text" value="B261109" class="w-24 h-9 px-xs rounded border border-outline tabular-nums text-body-sm"></td>
                    <td class="px-sm py-sm"><input type="date" value="2028-06-30" class="h-9 px-xs rounded border border-outline tabular-nums text-body-sm"></td>
                    <td class="px-sm py-sm text-right"><input type="text" value="125.000" class="w-24 h-9 px-xs rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-sm py-sm text-right font-body text-body-sm tabular-nums">5%</td>
                    <td class="px-sm py-sm text-right font-body text-body-sm tabular-nums">11%</td>
                    <td class="px-md py-sm text-right font-label text-label-sm text-neutral-900 tabular-nums">Rp 1.318.125</td>
                  </tr>
                  <tr>
                    <td class="px-md py-sm font-label text-label-sm text-neutral-900">Sanmol 500mg</td>
                    <td class="px-sm py-sm font-body text-body-sm text-neutral-600">Box</td>
                    <td class="px-sm py-sm text-right"><input type="number" value="20" class="w-14 h-9 px-xs rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-sm py-sm"><input type="text" value="S260412" class="w-24 h-9 px-xs rounded border border-outline tabular-nums text-body-sm"></td>
                    <td class="px-sm py-sm"><input type="date" value="2027-09-15" class="h-9 px-xs rounded border border-warning bg-warning-soft text-on-warning-soft tabular-nums text-body-sm" title="ED kurang dari 12 bulan"></td>
                    <td class="px-sm py-sm text-right"><input type="text" value="42.000" class="w-24 h-9 px-xs rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-sm py-sm text-right font-body text-body-sm tabular-nums">0%</td>
                    <td class="px-sm py-sm text-right font-body text-body-sm tabular-nums">11%</td>
                    <td class="px-md py-sm text-right font-label text-label-sm text-neutral-900 tabular-nums">Rp 932.400</td>
                  </tr>
                  <tr>
                    <td class="px-md py-sm font-label text-label-sm text-neutral-900">Vitamin C 1000mg</td>
                    <td class="px-sm py-sm font-body text-body-sm text-neutral-600">Botol</td>
                    <td class="px-sm py-sm text-right"><input type="number" value="12" class="w-14 h-9 px-xs rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-sm py-sm"><input type="text" value="V251201" class="w-24 h-9 px-xs rounded border border-outline tabular-nums text-body-sm"></td>
                    <td class="px-sm py-sm"><input type="date" value="2027-04-10" class="h-9 px-xs rounded border border-danger bg-danger-soft text-on-danger-soft tabular-nums text-body-sm" title="ED kurang dari 6 bulan"></td>
                    <td class="px-sm py-sm text-right"><input type="text" value="24.000" class="w-24 h-9 px-xs rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-sm py-sm text-right font-body text-body-sm tabular-nums">0%</td>
                    <td class="px-sm py-sm text-right font-body text-body-sm tabular-nums">11%</td>
                    <td class="px-md py-sm text-right font-label text-label-sm text-neutral-900 tabular-nums">Rp 319.680</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>

          <!-- Totals Card -->
          <aside class="lg:col-span-4 bg-surface border border-outline rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-sm">
            <h2 class="font-title text-title-lg text-neutral-900 pb-sm border-b border-outline">Ringkasan Faktur</h2>
            <div class="flex justify-between text-body-sm text-neutral-600 tabular-nums"><span>Subtotal</span><span>Rp 2.378.000</span></div>
            <div class="flex justify-between text-body-sm text-neutral-600 tabular-nums"><span>Diskon</span><span>-Rp 62.500</span></div>
            <div class="flex justify-between text-body-sm text-neutral-600 tabular-nums"><span>DPP</span><span>Rp 2.315.500</span></div>
            <div class="flex justify-between text-body-sm text-neutral-600 tabular-nums"><span>PPN (11%)</span><span>Rp 254.705</span></div>
            <div class="pt-sm border-t border-outline flex justify-between items-center tabular-nums">
              <span class="font-label text-label-lg text-neutral-900">Total</span>
              <span class="font-headline text-headline-md text-primary-dark">Rp 2.570.205</span>
            </div>
            <div class="flex justify-between text-body-sm text-neutral-600 tabular-nums"><span>Terbayar</span><span>Rp 0</span></div>
          </aside>
        </div>
    <section class="mt-xl border rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-xs">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET/POST/PUT /purchases, POST /purchases/{id}/post, POST /purchases/{id}/void</strong></p><p class="font-body text-body-sm text-neutral-600 mt-sm">PurchaseInput: supplier_id*, warehouse_id*, supplier_invoice_number, invoice_date*, received_date, due_date, discount_amount; items[]: product_unit_id*, qty*, batch_number*, expiry_date*, unit_price*, discount_pct. Status pending|posted|void; payment_status unpaid|partial|paid (dihitung). Void memakai reason.</p><p class="font-body text-body-sm text-neutral-600 mt-sm">Field kontrak v1 — POST /purchases — PurchaseInput: supplier_id, warehouse_id, supplier_invoice_number, invoice_date, received_date, due_date, discount_amount. items[]: product_unit_id, qty, batch_number, expiry_date, unit_price, discount_pct. status: pending|posted|void; payment_status: unpaid|partial|paid. Aksi: POST /purchases/{id}/post, POST /purchases/{id}/void (reason).</p></section>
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
