@extends('layouts.app')

@section('title', 'Kasir (POS)')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/kasir-pos.html. Tidak terhubung ke API/database. --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
    
      <!-- Left (65% -> 8 cols): Barcode/Search + Controlled Notice + Cart Table -->
      <div class="lg:col-span-8 flex flex-col gap-3">
        <!-- Barcode / Drug Search Input -->
        <section class="bg-surface border border-outline rounded-md p-3 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-2">
          <div class="relative flex items-center">
            <span class="material-symbols-outlined text-[20px] text-primary-dark absolute left-3 pointer-events-none" aria-hidden="true">qr_code_scanner</span>
            <input id="ui--product_search" name="product_search" type="search" autofocus placeholder="Pindai barcode atau ketik nama obat / kode (F2)..." aria-label="Pindai barcode atau cari obat" class="w-full h-12 pl-12 pr-4 rounded border border-primary bg-surface font-body text-body-md text-neutral-900 focus:ring-2 focus:ring-primary-ring">
          </div>
          <!-- Quick Drug Suggestions with Stock & Expiry -->
          <div class="flex flex-wrap items-center gap-2 text-body-sm">
            <span class="font-label text-label-sm text-neutral-600">Saran cepat:</span>
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center px-2 py-1 rounded border border-outline bg-background hover:bg-primary-soft text-left">
              <span class="font-label text-label-sm text-neutral-900">Paracetamol 500mg</span>
              <span class="text-neutral-600"> • Stok 1.240 • ED 14 Agu 2027</span>
            </a>
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center px-2 py-1 rounded border border-outline bg-background hover:bg-primary-soft text-left">
              <span class="font-label text-label-sm text-neutral-900">Amoxicillin 500mg</span>
              <span class="text-neutral-600"> • Stok 480 • ED 02 Mei 2027</span>
            </a>
          </div>
        </section>

        <!-- Controlled Drug Prescription Banner -->
        <section role="alert" class="bg-controlled-soft border border-controlled/30 rounded-md px-4 py-3 flex items-center justify-between gap-3">
          <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-[22px] text-on-controlled-soft shrink-0" aria-hidden="true">verified_user</span>
            <div>
              <p class="font-label text-label-sm text-on-controlled-soft">Keranjang memuat obat Psikotropika (Zypraz 0,5mg)</p>
              
            </div>
          </div>
          <a role="button" href="{{ route('resep.pelayanan') }}" class="inline-flex items-center justify-center h-9 px-3 rounded bg-surface border border-controlled/30 font-label text-label-sm text-on-controlled-soft shrink-0">Tautkan Resep</a>
        </section>

        <!-- Cart Table -->
        <section class="bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
          <div class="px-4 py-3 border-b border-outline flex items-center justify-between">
            <h1 data-design-text-token="title-lg" class="font-title text-title-lg text-neutral-900">Keranjang Belanja (3 item)</h1>
            <a role="button" href="{{ route('dashboard.shell') }}" class="inline-flex items-center justify-center font-label text-label-sm text-on-danger-soft hover:underline">Kosongkan (Esc)</a>
          </div>
          <div class="overflow-x-auto max-h-[500px] overflow-y-auto">
            <table class="w-full text-left border-collapse">
              <thead class="sticky top-0 z-10 bg-background">
                <tr class="border-b border-outline">
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600">Nama Obat</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600">Satuan</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600 text-center">Qty</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600 text-right">Harga</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600 text-right">Diskon</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600 text-right">Subtotal</th>
                  <th class="px-2 py-3 w-10"><span class="sr-only">Hapus</span></th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline tabular-nums">
                <tr>
                  <td class="px-3 py-3">
                    <p class="font-label text-label-sm text-neutral-900">Sanmol 500mg Tablet</p>
                  </td>
                  <td class="px-3 py-3 font-body text-body-sm text-neutral-900">Strip</td>
                  <td class="px-3 py-3">
                    <div class="inline-flex items-center border border-outline rounded bg-background">
                      <a role="button" href="{{ route('dashboard.shell') }}" aria-label="Kurangi jumlah" class="w-8 h-8 flex items-center justify-center text-neutral-900">-</a>
                      <span class="w-8 text-center font-label text-label-sm">2</span>
                      <a role="button" href="{{ route('dashboard.shell') }}" aria-label="Tambah jumlah" class="w-8 h-8 flex items-center justify-center text-neutral-900">+</a>
                    </div>
                  </td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-neutral-900">Rp 5.000</td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-neutral-600">Rp 0</td>
                  <td class="px-3 py-3 text-right font-label text-label-sm text-neutral-900">Rp 10.000</td>
                  <td class="px-2 py-3 text-right"><a role="button" href="{{ route('dashboard.shell') }}" aria-label="Hapus item" class="w-8 h-8 rounded flex items-center justify-center text-on-danger-soft hover:bg-danger-soft"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span></a></td>
                </tr>
                <tr>
                  <td class="px-3 py-3">
                    <div class="flex items-center gap-1">
                      <p class="font-label text-label-sm text-neutral-900">Zypraz 0,5mg Tablet</p>
                      <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-controlled-soft text-on-controlled-soft font-label text-label-sm"><span class="material-symbols-outlined text-[12px]" aria-hidden="true">verified_user</span><span>Psikotropika</span></span>
                    </div>
                  </td>
                  <td class="px-3 py-3 font-body text-body-sm text-neutral-900">Tablet</td>
                  <td class="px-3 py-3">
                    <div class="inline-flex items-center border border-outline rounded bg-background">
                      <a role="button" href="{{ route('dashboard.shell') }}" aria-label="Kurangi jumlah" class="w-8 h-8 flex items-center justify-center text-neutral-900">-</a>
                      <span class="w-8 text-center font-label text-label-sm">10</span>
                      <a role="button" href="{{ route('dashboard.shell') }}" aria-label="Tambah jumlah" class="w-8 h-8 flex items-center justify-center text-neutral-900">+</a>
                    </div>
                  </td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-neutral-900">Rp 6.800</td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-neutral-600">Rp 0</td>
                  <td class="px-3 py-3 text-right font-label text-label-sm text-neutral-900">Rp 68.000</td>
                  <td class="px-2 py-3 text-right"><a role="button" href="{{ route('dashboard.shell') }}" aria-label="Hapus item" class="w-8 h-8 rounded flex items-center justify-center text-on-danger-soft hover:bg-danger-soft"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span></a></td>
                </tr>
                <tr>
                  <td class="px-3 py-3">
                    <p class="font-label text-label-sm text-neutral-900">Neurobion Forte Tablet</p>
                  </td>
                  <td class="px-3 py-3 font-body text-body-sm text-neutral-900">Strip</td>
                  <td class="px-3 py-3">
                    <div class="inline-flex items-center border border-outline rounded bg-background">
                      <a role="button" href="{{ route('dashboard.shell') }}" aria-label="Kurangi jumlah" class="w-8 h-8 flex items-center justify-center text-neutral-900">-</a>
                      <span class="w-8 text-center font-label text-label-sm">1</span>
                      <a role="button" href="{{ route('dashboard.shell') }}" aria-label="Tambah jumlah" class="w-8 h-8 flex items-center justify-center text-neutral-900">+</a>
                    </div>
                  </td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-neutral-900">Rp 42.000</td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-neutral-600">Rp 2.000</td>
                  <td class="px-3 py-3 text-right font-label text-label-sm text-neutral-900">Rp 40.000</td>
                  <td class="px-2 py-3 text-right"><a role="button" href="{{ route('dashboard.shell') }}" aria-label="Hapus item" class="w-8 h-8 rounded flex items-center justify-center text-on-danger-soft hover:bg-danger-soft"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span></a></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
      </div>

      <!-- Right (35% -> 4 cols): Customer, Summary, POS Total, Payment, Pay Button -->
      <aside class="lg:col-span-4 bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-3">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-neutral-900">Pelanggan (F4)</span>
            <select id="sales--customer_id" name="customer_id" class="h-10 px-2 rounded border border-outline bg-surface font-body text-body-sm">
              <option selected>Umum</option>
              <option>Budi Santoso (Member)</option>
            </select>
          </label>
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-neutral-900">Tingkat Harga</span>
            <select id="sales--price_level_id" name="price_level_id" class="h-10 px-2 rounded border border-outline bg-surface font-body text-body-sm">
              <option selected>Umum</option>
              <option>Member</option>
              <option>Resep</option>
              <option>Instansi</option>
            </select>
          </label>
        </div>

        <div class="border-t border-b border-outline py-3 flex flex-col gap-1 tabular-nums text-body-sm">
          <div class="flex justify-between"><span class="text-neutral-600">Subtotal</span><span class="text-neutral-900">Rp 120.000</span></div>
          <div class="flex justify-between"><span class="text-neutral-600">Diskon (F8)</span><span class="text-neutral-900">-Rp 2.000</span></div>
          <div class="flex justify-between"><span class="text-neutral-600">Jasa / Embalase</span><span class="text-neutral-900">Rp 2.000</span></div>
          <div class="flex justify-between"><span class="text-neutral-600">PPN</span><span class="text-neutral-900">Rp 13.200</span></div>
          <div class="flex justify-between"><span class="text-neutral-600">Pembulatan</span><span class="text-neutral-900">Rp 0</span></div>
        </div>

        <!-- POS Grand Total -->
        <div class="p-3 rounded bg-primary-soft flex flex-col gap-1 tabular-nums">
          <span class="font-label text-label-sm text-on-primary-soft">Total Tagihan</span>
          <span class="font-pos text-pos-total text-primary-deep dark:text-on-primary-soft">Rp 133.200</span>
        </div>

        <!-- Payment Methods -->
        <div class="flex flex-col gap-1">
          <span class="font-label text-label-sm text-neutral-900">Metode Pembayaran</span>
          <div class="grid grid-cols-3 gap-1">
            <a role="button" href="{{ route('penjualan.berhasil') }}" class="inline-flex items-center justify-center h-10 rounded bg-primary-soft border border-primary font-label text-label-sm text-on-primary-soft">Tunai</a>
            <a role="button" href="{{ route('penjualan.berhasil') }}" class="inline-flex items-center justify-center h-10 rounded bg-surface border border-outline font-body text-body-sm text-neutral-900">QRIS</a>
            <a role="button" href="{{ route('penjualan.berhasil') }}" class="inline-flex items-center justify-center h-10 rounded bg-surface border border-outline font-body text-body-sm text-neutral-900">Debit</a>
            <a role="button" href="{{ route('penjualan.berhasil') }}" class="inline-flex items-center justify-center h-10 rounded bg-surface border border-outline font-body text-body-sm text-neutral-900">Transfer</a>
            <a role="button" href="{{ route('penjualan.berhasil') }}" class="inline-flex items-center justify-center h-10 rounded bg-surface border border-outline font-body text-body-sm text-neutral-900">Kredit</a>
          </div>
        </div>

        <!-- Cash Received & Quick Amounts -->
        <div class="flex flex-col gap-1">
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-neutral-900">Uang Diterima</span>
            <input id="sale_payments--amount" name="amount" type="text" value="Rp 150.000" class="h-11 px-3 rounded border border-outline text-right font-headline text-headline-md tabular-nums">
          </label>
          <div class="grid grid-cols-3 gap-1">
            <a role="button" href="{{ route('penjualan.berhasil') }}" class="inline-flex items-center justify-center h-9 rounded border border-outline bg-background font-label text-label-sm text-neutral-900">Uang Pas</a>
            <a role="button" href="{{ route('penjualan.berhasil') }}" class="inline-flex items-center justify-center h-9 rounded border border-outline bg-background font-label text-label-sm text-neutral-900 tabular-nums">50.000</a>
            <a role="button" href="{{ route('penjualan.berhasil') }}" class="inline-flex items-center justify-center h-9 rounded border border-outline bg-background font-label text-label-sm text-neutral-900 tabular-nums">100.000</a>
          </div>
        </div>

        <!-- Change Due Always Visible -->
        <div class="p-3 rounded bg-success-soft flex items-center justify-between tabular-nums">
          <span class="font-label text-label-sm text-on-success-soft">Kembalian</span>
          <span class="font-headline text-headline-md text-on-success-soft">Rp 16.800</span>
        </div>

        <!-- Primary Pay Button (56px POS height) -->
        <a role="button" href="{{ route('penjualan.berhasil') }}" class="inline-flex items-center justify-center w-full h-14 rounded bg-primary text-on-primary font-label text-title-lg hover:bg-primary-dark">Checkout (POST /sales/checkout)</a>
      </aside>

    </div>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET /products/lookup; POST /sales/checkout (atau POST /sales lalu POST /sales/{id}/post)</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Pindai barcode atau ketik nama obat / kode (F2)...</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_search</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.product_search</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Umum</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">customer_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">sales.customer_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Umum</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">price_level_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">sales.price_level_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Rp 150.000</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">amount</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">sale_payments.amount</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">Lookup: q, barcode, price_level_id, warehouse_id, limit; respons per produk: matched_product_unit_id, stock_available_base, nearest_expiry_date. SaleCheckoutInput: sale_type* (retail|prescription), customer_id, prescription_id (wajib bila ada produk terkontrol), price_level_id, warehouse_id, discount_amount, service_amount; items[]: product_unit_id*, qty*, unit_price, discount_amount (tanpa stock_batch_id — batch dipilih FEFO oleh server saat posting); payments[]: payment_method_id*, amount*, reference_number. Hasil: status, rounding_amount, change_amount, payment_status, cogs_amount, has_below_cost.</p><p class="font-body text-body-sm text-neutral-600 mt-2">sale_type = retail|prescription; prescription_id wajib untuk resep.</p><p class="font-body text-body-sm text-neutral-600 mt-2">Field kontrak v1 — GET /products/lookup: q, barcode, price_level_id, warehouse_id, limit → stock_available_base, nearest_expiry_date, matched_product_unit_id. SaleInput/SaleCheckoutInput: sale_type=retail|prescription, customer_id, prescription_id, price_level_id, warehouse_id, discount_amount, service_amount. items[]: product_unit_id, qty, unit_price, discount_amount (tanpa stock_batch_id). payments[]: payment_method_id, amount, reference_number. status: pending|posted|void. PPN dari is_pkp / vat_rate_pct; FEFO dilakukan server saat posting.</p></section>
@endsection
