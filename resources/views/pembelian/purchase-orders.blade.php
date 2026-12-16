@extends('layouts.app')

@section('title', 'Purchase Order')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/purchase-order.html. Tidak terhubung ke API/database. --}}
    
        <!-- Page Header & Status Stepper -->
        <div class="flex flex-wrap items-center justify-between gap-lg">
          <div class="flex flex-col gap-xs">
            <nav aria-label="Breadcrumb" class="flex items-center gap-xs font-body text-body-sm text-neutral-600">
              <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
              <a href="#" onclick="return false;" class="hover:text-primary-dark">Purchase Order</a><span aria-hidden="true">/</span>
              <span class="text-neutral-900 font-medium tabular-nums">PO-20261203-018</span>
            </nav>
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Purchase Order</h1><div class="mt-md mb-lg p-md rounded-md border border-warning bg-warning-soft"><p class="font-label text-label-sm">Di luar API v1 — tidak memiliki endpoint di api_contract_v1.md</p></div>
          </div>

          <!-- Horizontal Status Stepper -->
          <ol aria-label="Status Purchase Order" class="flex items-center gap-sm bg-surface border border-outline rounded-md px-lg py-sm">
            <li class="flex items-center gap-xs font-label text-label-sm text-primary-dark">
              <span class="w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center">1</span>
              <span>Draft</span>
            </li>
            <span class="text-neutral-600" aria-hidden="true">→</span>
            <li class="flex items-center gap-xs font-body text-body-sm text-neutral-600">
              <span class="w-6 h-6 rounded-full bg-background border border-outline flex items-center justify-center">2</span>
              <span>Dikirim</span>
            </li>
            <span class="text-neutral-600" aria-hidden="true">→</span>
            <li class="flex items-center gap-xs font-body text-body-sm text-neutral-600">
              <span class="w-6 h-6 rounded-full bg-background border border-outline flex items-center justify-center">3</span>
              <span>Diterima Sebagian</span>
            </li>
            <span class="text-neutral-600" aria-hidden="true">→</span>
            <li class="flex items-center gap-xs font-body text-body-sm text-neutral-600">
              <span class="w-6 h-6 rounded-full bg-background border border-outline flex items-center justify-center">4</span>
              <span>Selesai</span>
            </li>
          </ol>
        </div>

        <!-- Header Card -->
        <section class="bg-surface border border-outline rounded-md p-xl shadow-[0_1px_2px_rgba(15,23,42,0.06)] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-lg">
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-sm text-neutral-900">Supplier (PBF) <span class="text-danger">*</span></span>
            <select class="h-10 px-md rounded border border-outline bg-surface font-body text-body-md">
              <option selected>PT Kimia Farma Trading</option>
              <option>PT Anugerah Argon Medica</option>
              <option>PT Enseval Putera Megatrading</option>
            </select>
          </label>
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-sm text-neutral-900">Nomor PO</span>
            <input type="text" value="PO-20261203-018" readonly class="h-10 px-md rounded border border-outline bg-background font-body text-body-md tabular-nums">
          </label>
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-sm text-neutral-900">Tanggal PO</span>
            <input type="date" value="2026-12-03" class="h-10 px-md rounded border border-outline bg-surface font-body text-body-md tabular-nums">
          </label>
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-sm text-neutral-900">Jenis SP / PO</span>
            <select class="h-10 px-md rounded border border-outline bg-surface font-body text-body-md">
              <option>Reguler</option>
              <option selected>Narkotika</option>
              <option>Psikotropika</option>
              <option>Prekursor</option>
            </select>
          </label>
        </section>

        <!-- 8-col Line Items + 4-col Totals Card -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-xl items-start">
          <section class="lg:col-span-8 bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
            <div class="px-lg py-md border-b border-outline flex items-center justify-between">
              <h2 class="font-title text-title-lg text-neutral-900">Daftar Item Pesanan</h2>
              <a role="button" href="{{ route('dashboard.shell') }}" class="inline-flex items-center gap-xs font-label text-label-sm text-primary-dark hover:underline">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span><span>Tambah Baris</span>
              </a>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="bg-background border-b border-outline">
                    <th class="px-md py-sm font-label text-label-sm text-neutral-600">Obat</th>
                    <th class="px-sm py-sm font-label text-label-sm text-neutral-600">Satuan</th>
                    <th class="px-sm py-sm font-label text-label-sm text-neutral-600 text-right">Qty</th>
                    <th class="px-sm py-sm font-label text-label-sm text-neutral-600 text-right">Harga</th>
                    <th class="px-sm py-sm font-label text-label-sm text-neutral-600 text-right">Diskon</th>
                    <th class="px-md py-sm font-label text-label-sm text-neutral-600 text-right">Subtotal</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                  <tr>
                    <td class="px-md py-sm font-label text-label-sm text-neutral-900">Codipront 10mg Kapsul</td>
                    <td class="px-sm py-sm"><select class="h-9 px-sm rounded border border-outline text-body-sm"><option>Box (10 Strip)</option></select></td>
                    <td class="px-sm py-sm text-right"><input type="number" value="5" class="w-16 h-9 px-sm rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-sm py-sm text-right"><input type="text" value="185.000" class="w-24 h-9 px-sm rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-sm py-sm text-right"><input type="text" value="5%" class="w-16 h-9 px-sm rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-md py-sm text-right font-label text-label-sm text-neutral-900 tabular-nums">Rp 878.750</td>
                  </tr>
                  <tr>
                    <td class="px-md py-sm font-label text-label-sm text-neutral-900">MST Continus 10mg Tablet</td>
                    <td class="px-sm py-sm"><select class="h-9 px-sm rounded border border-outline text-body-sm"><option>Box (30 Tab)</option></select></td>
                    <td class="px-sm py-sm text-right"><input type="number" value="3" class="w-16 h-9 px-sm rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-sm py-sm text-right"><input type="text" value="420.000" class="w-24 h-9 px-sm rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-sm py-sm text-right"><input type="text" value="0%" class="w-16 h-9 px-sm rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-md py-sm text-right font-label text-label-sm text-neutral-900 tabular-nums">Rp 1.260.000</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>

          <!-- Totals Card -->
          <aside class="lg:col-span-4 bg-surface border border-outline rounded-md p-xl shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-md">
            <h2 class="font-title text-title-lg text-neutral-900 pb-sm border-b border-outline">Ringkasan Total</h2>
            <div class="flex justify-between font-body text-body-md text-neutral-600 tabular-nums"><span>Subtotal</span><span>Rp 2.185.000</span></div>
            <div class="flex justify-between font-body text-body-md text-neutral-600 tabular-nums"><span>Total Diskon</span><span>-Rp 46.250</span></div>
            <div class="flex justify-between font-body text-body-md text-neutral-600 tabular-nums"><span>PPN (11%)</span><span>Rp 235.263</span></div>
            <div class="pt-md border-t border-outline flex justify-between items-center tabular-nums">
              <span class="font-label text-label-lg text-neutral-900">Estimasi Total</span>
              <span class="font-headline text-headline-md text-primary-dark">Rp 2.374.013</span>
            </div>
          </aside>
        </div>
    <section class="mt-xl border rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-xs">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>Di luar API v1 — tidak ada endpoint purchase order</strong></p><p class="font-body text-body-sm text-neutral-600 mt-sm">ERD v3: purchase_orders/purchase_order_items dikeluarkan dari Tahap 1 (purchases.purchase_order_id dihapus). Di v1 pembelian langsung memakai POST /purchases (pending lalu posted).</p></section>
@endsection
