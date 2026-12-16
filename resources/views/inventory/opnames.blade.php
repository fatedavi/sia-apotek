@extends('layouts.app')

@section('title', 'Stok Opname')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/stok-opname.html. Tidak terhubung ke API/database. --}}
    
        <div class="flex flex-wrap items-center justify-between gap-lg">
          <div class="flex flex-col gap-xs">
            <nav aria-label="Breadcrumb" class="flex items-center gap-xs font-body text-body-sm text-neutral-600">
              <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
              <a href="{{ route('inventory.batch') }}" class="hover:text-primary-dark">Stok</a><span aria-hidden="true">/</span>
              <span class="text-neutral-900 font-medium">Stok Opname</span>
            </nav>
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Stok Opname</h1>
          </div>

          <ol aria-label="Status Stok Opname" class="flex items-center gap-sm bg-surface border border-outline rounded-md px-lg py-sm">
            <li class="flex items-center gap-xs font-body text-body-sm text-on-success-soft"><span class="w-6 h-6 rounded-full bg-success-soft flex items-center justify-center">1</span><span>Draft</span></li>
            <span class="text-neutral-600" aria-hidden="true">→</span>
            <li class="flex items-center gap-xs font-body text-body-sm text-on-success-soft"><span class="w-6 h-6 rounded-full bg-success-soft flex items-center justify-center">2</span><span>Penghitungan</span></li>
            <span class="text-neutral-600" aria-hidden="true">→</span>
            <li class="flex items-center gap-xs font-label text-label-sm text-primary-dark"><span class="w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center">3</span><span>Review</span></li>
            <span class="text-neutral-600" aria-hidden="true">→</span>
            <li class="flex items-center gap-xs font-body text-body-sm text-neutral-600"><span class="w-6 h-6 rounded-full bg-background border border-outline flex items-center justify-center">4</span><span>approved</span></li>
          </ol>
        </div>

        <!-- Header Card -->
        <section class="bg-surface border border-outline rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] grid grid-cols-1 sm:grid-cols-3 gap-lg">
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-sm text-neutral-900">warehouse_id</span>
            <select class="h-10 px-md rounded border border-outline bg-surface font-body text-body-md"><option selected>Gudang Utama Pusat</option><option>Etalase Kasir</option></select>
          </label>
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-sm text-neutral-900">opname_date</span>
            <input type="date" value="2026-12-03" class="h-10 px-md rounded border border-outline font-body text-body-md tabular-nums">
          </label>
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-sm text-neutral-900">status: draft|counting|approved|canceled</span>
            <select class="h-10 px-md rounded border border-outline bg-surface font-body text-body-md"><option>Penuh</option><option selected>Sebagian</option><option>Siklus</option></select>
          </label>
        </section>

        <!-- 8-col Opname Table + 4-col Summary Card -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">
          <section class="lg:col-span-9 bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="bg-background border-b border-outline">
                    <th class="px-md py-sm font-label text-label-sm text-neutral-600">Obat</th>
                    <th class="px-sm py-sm font-label text-label-sm text-neutral-600">Batch &amp; ED</th>
                    <th class="px-sm py-sm font-label text-label-sm text-neutral-600 text-right">Sistem</th>
                    <th class="px-sm py-sm font-label text-label-sm text-neutral-600 text-right">Fisik</th>
                    <th class="px-sm py-sm font-label text-label-sm text-neutral-600 text-right">Selisih</th>
                    <th class="px-sm py-sm font-label text-label-sm text-neutral-600 text-right">Nilai Selisih</th>
                    <th class="px-md py-sm font-label text-label-sm text-neutral-600">Di luar API v1: alasan</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                  <tr>
                    <td class="px-md py-sm font-label text-label-sm text-neutral-900">Sanmol 500mg Tablet</td>
                    <td class="px-sm py-sm font-body text-body-sm text-neutral-600 tabular-nums">S260412 • 15 Feb 2027</td>
                    <td class="px-sm py-sm text-right font-body text-body-sm tabular-nums">450</td>
                    <td class="px-sm py-sm text-right"><input type="number" value="446" class="w-20 h-9 px-sm rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-sm py-sm text-right font-label text-label-sm text-on-danger-soft tabular-nums">-4</td>
                    <td class="px-sm py-sm text-right font-label text-label-sm text-on-danger-soft tabular-nums">-Rp 2.600</td>
                    <td class="px-md py-sm"><input type="text" value="Strip rusak" class="w-32 h-9 px-sm rounded border border-outline text-body-sm"></td>
                  </tr>
                  <tr>
                    <td class="px-md py-sm font-label text-label-sm text-neutral-900">Amoxsan 500mg Kapsul</td>
                    <td class="px-sm py-sm font-body text-body-sm text-neutral-600 tabular-nums">B261109 • 30 Jun 2028</td>
                    <td class="px-sm py-sm text-right font-body text-body-sm tabular-nums">480</td>
                    <td class="px-sm py-sm text-right"><input type="number" value="482" class="w-20 h-9 px-sm rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-sm py-sm text-right font-label text-label-sm text-on-success-soft tabular-nums">+2</td>
                    <td class="px-sm py-sm text-right font-label text-label-sm text-on-success-soft tabular-nums">+Rp 5.600</td>
                    <td class="px-md py-sm"><input type="text" value="Salah hitung awal" class="w-32 h-9 px-sm rounded border border-outline text-body-sm"></td>
                  </tr>
                  <tr>
                    <td class="px-md py-sm font-label text-label-sm text-neutral-900">Cetirizine 10mg Tablet</td>
                    <td class="px-sm py-sm font-body text-body-sm text-neutral-600 tabular-nums">C260110 • 10 Okt 2027</td>
                    <td class="px-sm py-sm text-right font-body text-body-sm tabular-nums">120</td>
                    <td class="px-sm py-sm text-right"><input type="number" value="120" class="w-20 h-9 px-sm rounded border border-outline text-right tabular-nums text-body-sm"></td>
                    <td class="px-sm py-sm text-right font-body text-body-sm text-neutral-600 tabular-nums">0</td>
                    <td class="px-sm py-sm text-right font-body text-body-sm text-neutral-600 tabular-nums">Rp 0</td>
                    <td class="px-md py-sm"><input type="text" placeholder="Catatan..." class="w-32 h-9 px-sm rounded border border-outline text-body-sm"></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>

          <aside class="lg:col-span-3 bg-surface border border-outline rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-md">
            <h2 class="font-title text-title-lg text-neutral-900 pb-sm border-b border-outline">Ringkasan Opname</h2>
            <div class="flex justify-between font-body text-body-md text-neutral-600 tabular-nums"><span>Total Item</span><span class="text-neutral-900 font-semibold">3</span></div>
            <div class="flex justify-between font-body text-body-md text-neutral-600 tabular-nums"><span>Item Selisih</span><span class="text-on-warning-soft font-semibold">2</span></div>
            <div class="pt-sm border-t border-outline flex justify-between items-center tabular-nums">
              <span class="font-label text-label-lg text-neutral-900">Total Nilai Selisih</span>
              <span class="font-headline text-headline-md text-on-success-soft">+Rp 3.000</span>
            </div>
          </aside>
        </div>
    <section class="mt-xl border rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-xs">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET/POST /stock-opnames, POST /stock-opnames/{id}/start, PUT /stock-opnames/{id}/items, POST /stock-opnames/{id}/approve, POST /stock-opnames/{id}/cancel</strong></p><p class="font-body text-body-sm text-neutral-600 mt-sm">StockOpnameInput: warehouse_id*, opname_date*, product_ids. Item: stock_batch_id*, qty_system (RO), qty_physical, qty_diff (RO). Status draft|counting|approved|canceled.</p><p class="font-body text-body-sm text-neutral-600 mt-sm">Field kontrak v1 — POST /stock-opnames: warehouse_id, opname_date, product_ids. Item: stock_batch_id, qty_physical. Status: draft|counting|approved|canceled. Aksi: start, PUT /stock-opnames/{id}/items, approve, cancel.</p></section>
@endsection

@push('scripts')
    <script>
(function () {
      const m = document.getElementById('confirm-modal');
      const o = document.getElementById('open-confirm-btn');
      const c = document.getElementById('cancel-confirm-btn');
      if (m && o && c) {
        o.addEventListener('click', function () { m.classList.remove('hidden'); });
        c.addEventListener('click', function () { m.classList.add('hidden'); });
      }
    })();
    </script>
@endpush
