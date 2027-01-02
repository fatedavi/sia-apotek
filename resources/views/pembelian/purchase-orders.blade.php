@extends('layouts.app')

@section('title', 'Purchase Order')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/purchase-order.html. Tidak terhubung ke API/database. --}}
    
        <!-- Page Header & Status Stepper -->
        <div class="flex flex-wrap items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
              <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
              <a href="#" onclick="return false;" class="hover:text-primary-dark">Purchase Order</a><span aria-hidden="true">/</span>
              <span class="text-neutral-900 font-medium tabular-nums">PO-20261203-018</span>
            </nav>
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Purchase Order</h1><div class="mt-3 mb-4 p-3 rounded-md border border-warning bg-warning-soft"><p class="font-label text-label-sm">Di luar API v1 — tidak memiliki endpoint di api_contract_v1.md</p></div>
          </div>

          <!-- Horizontal Status Stepper -->
          <ol aria-label="Status Purchase Order" class="flex items-center gap-2 bg-surface border border-outline rounded-md px-4 py-2">
            <li class="flex items-center gap-1 font-label text-label-sm text-primary-dark">
              <span class="w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center">1</span>
              <span>Draft</span>
            </li>
            <span class="text-neutral-600" aria-hidden="true">→</span>
            <li class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
              <span class="w-6 h-6 rounded-full bg-background border border-outline flex items-center justify-center">2</span>
              <span>Dikirim</span>
            </li>
            <span class="text-neutral-600" aria-hidden="true">→</span>
            <li class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
              <span class="w-6 h-6 rounded-full bg-background border border-outline flex items-center justify-center">3</span>
              <span>Diterima Sebagian</span>
            </li>
            <span class="text-neutral-600" aria-hidden="true">→</span>
            <li class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
              <span class="w-6 h-6 rounded-full bg-background border border-outline flex items-center justify-center">4</span>
              <span>Selesai</span>
            </li>
          </ol>
        </div>

        <!-- Header Card -->
        <section class="bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-neutral-900">Supplier (PBF) <span class="text-danger dark:text-on-danger-soft">*</span></span>
            <select id="purchase_orders--supplier_id" name="supplier_id" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
              <option selected>PT Kimia Farma Trading</option>
              <option>PT Anugerah Argon Medica</option>
              <option>PT Enseval Putera Megatrading</option>
            </select>
          </label>
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-neutral-900">Nomor PO</span>
            <input id="purchase_orders--po_number" name="po_number" type="text" value="PO-20261203-018" readonly class="h-10 px-3 rounded border border-outline bg-background font-body text-body-md tabular-nums">
          </label>
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-neutral-900">Tanggal PO</span>
            <input id="purchase_orders--order_date" name="order_date" type="date" value="2026-12-03" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md tabular-nums">
          </label>
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-neutral-900">Jenis SP / PO</span>
            <select id="purchase_orders--order_type" name="order_type" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
              <option>Reguler</option>
              <option selected>Narkotika</option>
              <option>Psikotropika</option>
              <option>Prekursor</option>
            </select>
          </label>
        </section>

        <!-- 8-col Line Items + 4-col Totals Card -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
          <section class="lg:col-span-8 bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
            <div class="px-4 py-3 border-b border-outline flex items-center justify-between">
              <h2 class="font-title text-title-lg text-neutral-900">Daftar Item Pesanan</h2>
              <a role="button" href="{{ route('dashboard.shell') }}" class="inline-flex items-center gap-1 font-label text-label-sm text-primary-dark hover:underline">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span><span>Tambah Baris</span>
              </a>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="bg-background border-b border-outline">
                    <th class="px-3 py-2 font-label text-label-sm text-neutral-600">Obat</th>
                    <th class="px-2 py-2 font-label text-label-sm text-neutral-600">Satuan</th>
                    <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">Qty</th>
                    <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">Harga</th>
                    <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">Diskon</th>
                    <th class="px-3 py-2 font-label text-label-sm text-neutral-600 text-right">Subtotal</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                  <tr>
                    <td class="px-3 py-2 font-label text-label-sm text-neutral-900">Codipront 10mg Kapsul</td>
                    <td class="px-2 py-2"><select id="purchase_order_items--product_unit_id--r1" name="product_unit_id" class="h-9 px-2 rounded border border-outline text-body-sm"><option>Box (10 Strip)</option></select></td>
                    <td class="px-2 py-2 text-right"><input id="purchase_order_items--quantity--r1" name="quantity" type="number" value="5" class="w-16 h-9 px-2 rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-2 py-2 text-right"><input id="purchase_order_items--purchase_price--r1" name="purchase_price" type="text" value="185.000" class="w-24 h-9 px-2 rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-2 py-2 text-right"><input id="purchase_order_items--discount_pct--r1" name="discount_pct" type="text" value="5%" class="w-16 h-9 px-2 rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-3 py-2 text-right font-label text-label-sm text-neutral-900 tabular-nums">Rp 878.750</td>
                  </tr>
                  <tr>
                    <td class="px-3 py-2 font-label text-label-sm text-neutral-900">MST Continus 10mg Tablet</td>
                    <td class="px-2 py-2"><select id="purchase_order_items--product_unit_id--r2" name="product_unit_id" class="h-9 px-2 rounded border border-outline text-body-sm"><option>Box (30 Tab)</option></select></td>
                    <td class="px-2 py-2 text-right"><input id="purchase_order_items--quantity--r2" name="quantity" type="number" value="3" class="w-16 h-9 px-2 rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-2 py-2 text-right"><input id="purchase_order_items--purchase_price--r2" name="purchase_price" type="text" value="420.000" class="w-24 h-9 px-2 rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-2 py-2 text-right"><input id="purchase_order_items--discount_pct--r2" name="discount_pct" type="text" value="0%" class="w-16 h-9 px-2 rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-3 py-2 text-right font-label text-label-sm text-neutral-900 tabular-nums">Rp 1.260.000</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>

          <!-- Totals Card -->
          <aside class="lg:col-span-4 bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-3">
            <h2 class="font-title text-title-lg text-neutral-900 pb-2 border-b border-outline">Ringkasan Total</h2>
            <div class="flex justify-between font-body text-body-md text-neutral-600 tabular-nums"><span>Subtotal</span><span>Rp 2.185.000</span></div>
            <div class="flex justify-between font-body text-body-md text-neutral-600 tabular-nums"><span>Total Diskon</span><span>-Rp 46.250</span></div>
            <div class="flex justify-between font-body text-body-md text-neutral-600 tabular-nums"><span>PPN (11%)</span><span>Rp 235.263</span></div>
            <div class="pt-3 border-t border-outline flex justify-between items-center tabular-nums">
              <span class="font-label text-label-lg text-neutral-900">Estimasi Total</span>
              <span class="font-headline text-headline-md text-primary-dark">Rp 2.374.013</span>
            </div>
          </aside>
        </div>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>Di luar API v1 — tidak ada endpoint purchase order</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">PT Kimia Farma Trading</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">supplier_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchase_orders.supplier_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">PO-20261203-018</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">po_number</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchase_orders.po_number</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">2026-12-03</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">order_date</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchase_orders.order_date</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Narkotika</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">order_type</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchase_orders.order_type</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Codipront 10mg Kapsul</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_name</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.name</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Box (10 Strip)</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_unit_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchase_order_items.product_unit_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">5</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">quantity</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchase_order_items.quantity</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">185.000</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">purchase_price</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchase_order_items.purchase_price</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">5%</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">discount_pct</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">purchase_order_items.discount_pct</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">ERD v3: purchase_orders/purchase_order_items dikeluarkan dari Tahap 1 (purchases.purchase_order_id dihapus). Di v1 pembelian langsung memakai POST /purchases (pending lalu posted).</p></section>
@endsection
