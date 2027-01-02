@extends('layouts.app')

@section('title', 'Retur Penjualan')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/retur-penjualan.html. Tidak terhubung ke API/database. --}}
    
        <div class="flex flex-col gap-1">
          <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
            <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
            <a href="{{ route('penjualan.kasir') }}" class="hover:text-primary-dark">Penjualan</a><span aria-hidden="true">/</span>
            <span class="text-neutral-900 font-medium">Retur Penjualan</span>
          </nav>
          <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Retur Penjualan</h1><div class="mt-3 mb-4 p-3 rounded-md border border-warning bg-warning-soft"><p class="font-label text-label-sm">Di luar API v1 — tidak memiliki endpoint di api_contract_v1.md. v1 hanya menyediakan POST /sales/{id}/void (reason).</p></div>
        </div>

        <!-- Step 1: Cari Transaksi Asal -->
        <section class="bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-wrap items-end justify-between gap-4">
          <div class="flex flex-wrap items-end gap-3 flex-1">
            <label class="flex flex-col gap-1 w-80">
              <span class="font-label text-label-sm text-neutral-900">Langkah 1: Cari Nomor Struk Asal</span>
              <input id="sales--number" name="number" type="text" value="INV/20261203/0142" class="h-10 px-3 rounded border border-outline font-body text-body-md tabular-nums">
            </label>
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center h-10 px-4 rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">Cari Struk</a>
          </div>
          <div class="flex items-center gap-4 text-body-sm text-neutral-600 tabular-nums">
            <span>Tanggal: <strong class="text-neutral-900">03 Des 2026 14:35</strong></span>
            <span>Kasir: <strong class="text-neutral-900">Dewi Lestari</strong></span>
            <span>Total Asal: <strong class="text-neutral-900">Rp 185.500</strong></span>
          </div>
        </section>

        <!-- Step 2: Items Table + Summary Card -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
          <div class="lg:col-span-8 flex flex-col gap-4">
            <section class="bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
              <header class="px-4 py-3 border-b border-outline">
                <h2 class="font-title text-title-lg text-neutral-900">Langkah 2: Pilih Item &amp; Tindakan Stok</h2>
              </header>
              <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="bg-background border-b border-outline">
                    <th class="pl-4 pr-2 py-2 w-10"><span class="sr-only">Pilih</span></th>
                    <th class="px-2 py-2 font-label text-label-sm text-neutral-600">Nama Obat</th>
                    <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-center">Qty Retur</th>
                    <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">Nilai</th>
                    <th class="px-4 py-2 font-label text-label-sm text-neutral-600">Tindakan Stok</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                  <tr class="bg-primary-soft/40">
                    <td class="pl-4 pr-2 py-3"><input id="ui--row_select--r1" name="row_select" type="checkbox" checked aria-label="Pilih Vitamin C" class="row-select w-4 h-4 rounded-sm border-outline text-primary"></td>
                    <td class="px-2 py-3">
                      <p class="font-label text-label-sm text-neutral-900">Vitamin C 1000mg (Botol)</p>
                      <p class="font-body text-body-sm text-neutral-600 tabular-nums">Dibeli: 3 • Rp 35.000/botol</p>
                    </td>
                    <td class="px-2 py-3">
                      <div class="inline-flex items-center border border-outline rounded bg-surface mx-auto">
                        <a role="button" href="{{ route('dashboard.shell') }}" class="w-8 h-8 flex items-center justify-center text-neutral-600 hover:bg-background">-</a>
                        <span class="w-8 text-center font-label text-label-sm tabular-nums">1</span>
                        <a role="button" href="{{ route('dashboard.shell') }}" class="w-8 h-8 flex items-center justify-center text-neutral-600 hover:bg-background">+</a>
                      </div>
                    </td>
                    <td class="px-2 py-3 text-right font-label text-label-sm text-neutral-900 tabular-nums">Rp 35.000</td>
                    <td class="px-4 py-3">
                      <select id="sale_return_items--restock_action--r1" name="restock_action" aria-label="Tindakan stok Vitamin C" class="h-9 px-2 rounded border border-outline bg-surface font-body text-body-sm">
                        <option selected>Kembali ke Stok</option>
                        <option>Karantina</option>
                        <option>Musnahkan</option>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td class="pl-4 pr-2 py-3"><input id="ui--row_select--r2" name="row_select" type="checkbox" aria-label="Pilih Paracetamol" class="row-select w-4 h-4 rounded-sm border-outline text-primary"></td>
                    <td class="px-2 py-3">
                      <p class="font-label text-label-sm text-neutral-900">Paracetamol 500mg (Strip)</p>
                      <p class="font-body text-body-sm text-neutral-600 tabular-nums">Dibeli: 2 • Rp 10.000/strip</p>
                    </td>
                    <td class="px-2 py-3">
                      <div class="inline-flex items-center border border-outline rounded bg-surface mx-auto">
                        <a role="button" href="{{ route('dashboard.shell') }}" class="w-8 h-8 flex items-center justify-center text-neutral-600">-</a>
                        <span class="w-8 text-center font-label text-label-sm tabular-nums">0</span>
                        <a role="button" href="{{ route('dashboard.shell') }}" class="w-8 h-8 flex items-center justify-center text-neutral-600">+</a>
                      </div>
                    </td>
                    <td class="px-2 py-3 text-right font-body text-body-sm text-neutral-600 tabular-nums">Rp 0</td>
                    <td class="px-4 py-3">
                      <select id="sale_return_items--restock_action--r2" name="restock_action" aria-label="Tindakan stok Paracetamol" class="h-9 px-2 rounded border border-outline bg-surface font-body text-body-sm">
                        <option>Kembali ke Stok</option>
                        <option>Karantina</option>
                        <option>Musnahkan</option>
                      </select>
                    </td>
                  </tr>
                </tbody>
              </table>
              </div>
            </section>

            <section class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
              <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">Alasan Retur <span class="text-danger dark:text-on-danger-soft">*</span></span>
                <textarea id="sale_returns--reason" name="reason" rows="3" class="p-3 rounded border border-outline bg-surface font-body text-body-md">Pelanggan salah memilih varian dosis; segel botol masih utuh dan belum dibuka.</textarea>
              </label>
            </section>
          </div>

          <!-- Summary Card -->
          <aside class="lg:col-span-4 bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-4">
            <h2 class="font-title text-title-lg text-neutral-900 pb-2 border-b border-outline">Ringkasan Retur</h2>
            <div class="flex justify-between items-center tabular-nums">
              <span class="font-body text-body-md text-neutral-600">Total Pengembalian</span>
              <span class="font-display text-display-lg text-primary-dark">Rp 35.000</span>
            </div>
            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-neutral-900">Metode Pengembalian</span>
              <select id="sale_returns--refund_method" name="refund_method" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
                <option selected>Tunai (Kasir)</option>
                <option>Transfer Bank</option>
                <option>Voucher Belanja</option>
              </select>
            </label>
            <a role="button" href="#" onclick="return false;" id="open-pin-btn" class="inline-flex items-center justify-center w-full h-10 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">
              Void (POST /sales/{id}/void — reason)
            </a>
          </aside>
        </div>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>Di luar API v1 — tidak ada endpoint retur penjualan</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">INV/20261203/0142</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">number</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">sales.number</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Pilih Vitamin C</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">row_select</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.row_select</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Vitamin C 1000mg (Botol)</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_name</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.name</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">1</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">qty</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">sale_return_items.qty</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Kembali ke Stok</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">restock_action</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">sale_return_items.restock_action</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Pelanggan salah memilih varian dosis; segel botol masih utuh dan belum dibuka.</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">reason</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">sale_returns.reason</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Tunai (Kasir)</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">refund_method</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">sale_returns.refund_method</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">Di v1/v3 kesalahan penjualan ditangani POST /sales/{id}/void dengan reason (posted: movement lawan sale_return_in). Tabel sale_returns disiapkan sebagai tambahan ERD v3, bukan Tahap 1.</p></section>
@endsection

@push('scripts')
    <script>
(function () {
      const m = document.getElementById('pin-modal');
      const o = document.getElementById('open-pin-btn');
      const c = document.getElementById('cancel-pin-btn');
      if (m && o && c) {
        o.addEventListener('click', function () { m.classList.remove('hidden'); });
        c.addEventListener('click', function () { m.classList.add('hidden'); });
      }
      // Sorot baris mengikuti checkbox: tercentang = hijau (primary-soft), tidak tercentang = polos.
      var ReturnsRows = document.querySelectorAll('.row-select');
      var ReturnsSelectAll = null;
      function syncReturnsRow(checkbox) {
        var row = checkbox.closest('tr');
        if (!row) return;
        if (checkbox.checked) {
          row.classList.remove('hover:bg-background');
          row.classList.add('bg-primary-soft/40');
        } else {
          row.classList.remove('bg-primary-soft/40');
          row.classList.add('hover:bg-background');
        }
      }
      function syncReturnsHeader() {
        if (ReturnsSelectAll) ReturnsSelectAll.checked = ReturnsRows.length > 0 && document.querySelectorAll('.row-select:checked').length === ReturnsRows.length;
      }
      ReturnsRows.forEach(function (checkbox) {
        checkbox.addEventListener('change', function () { syncReturnsRow(checkbox); syncReturnsHeader(); });
        syncReturnsRow(checkbox);
      });
      syncReturnsHeader();
      if (ReturnsSelectAll) {
        ReturnsSelectAll.addEventListener('change', function () {
          ReturnsRows.forEach(function (c) { c.checked = ReturnsSelectAll.checked; syncReturnsRow(c); });
        });
      }
    })();
    </script>
@endpush
