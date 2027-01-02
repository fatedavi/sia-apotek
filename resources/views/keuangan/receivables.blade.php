@extends('layouts.app')

@section('title', 'Piutang')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/piutang.html. Tidak terhubung ke API/database. --}}
    
        <div class="flex flex-col gap-1">
          <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
            <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
            <a href="{{ route('keuangan.jurnal') }}" class="hover:text-primary-dark">Keuangan</a><span aria-hidden="true">/</span>
            <span class="text-neutral-900 font-medium">Piutang</span>
          </nav>
          <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Penerimaan Piutang</h1><div class="mt-3 mb-4 p-3 rounded-md border border-warning bg-warning-soft"><p class="font-label text-label-sm">Di luar API v1 — tidak memiliki endpoint di api_contract_v1.md. v1 hanya menyediakan GET /payables untuk hutang supplier, bukan piutang pelanggan.</p></div>
        </div>

        <div class="border-b border-outline flex items-center gap-6">
          <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center pb-3 border-b-2 border-primary font-label text-label-lg text-primary-dark">Pembayaran Piutang</a>
          <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center pb-3 font-body text-body-md text-neutral-600 hover:text-neutral-900">Umur Piutang</a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
          <div class="lg:col-span-8 flex flex-col gap-4">
            <section class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
              <label class="flex flex-col gap-1 max-w-md">
                <span class="font-label text-label-sm text-neutral-900">Pilih Pelanggan / Instansi</span>
                <select id="receivables--customer_id" name="customer_id" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
                  <option selected>Klinik Pratama Medika (Total Sisa: Rp 4.850.000)</option>
                  <option>BPJS Kesehatan — Klaim Kronis</option>
                </select>
              </label>
            </section>

            <section class="bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
              <header class="px-4 py-3 border-b border-outline">
                <h2 class="font-title text-title-lg text-neutral-900">Tagihan Belum Lunas</h2>
              </header>
              <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                  <thead>
                    <tr class="bg-background border-b border-outline">
                      <th class="pl-4 pr-2 py-2 w-10"><input name="row_select" type="checkbox" checked id="receivables-select-all" aria-label="Pilih semua" class="w-4 h-4 rounded-sm border-outline text-primary"></th>
                      <th class="px-2 py-2 font-label text-label-sm text-neutral-600">No. Faktur</th>
                      <th class="px-2 py-2 font-label text-label-sm text-neutral-600">Tanggal</th>
                      <th class="px-2 py-2 font-label text-label-sm text-neutral-600">Jatuh Tempo</th>
                      <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">Total</th>
                      <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">Terbayar</th>
                      <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">Sisa</th>
                      <th class="px-4 py-2 font-label text-label-sm text-neutral-600 text-right">Bayar</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-outline tabular-nums">
                    <tr class="bg-primary-soft/40">
                      <td class="pl-4 pr-2 py-3"><input id="ui--row_select--r2" name="row_select" type="checkbox" checked aria-label="Pilih faktur INV-KRD-011" class="row-select w-4 h-4 rounded-sm border-outline text-primary"></td>
                      <td class="px-2 py-3 font-label text-label-sm text-neutral-900">INV-KRD-011</td>
                      <td class="px-2 py-3 font-body text-body-sm text-neutral-600">05 Nov 2026</td>
                      <td class="px-2 py-3"><span class="inline-flex items-center px-2 py-1 rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm">Lewat 5 hari</span></td>
                      <td class="px-2 py-3 text-right font-body text-body-sm">Rp 2.850.000</td>
                      <td class="px-2 py-3 text-right font-body text-body-sm text-neutral-600">Rp 0</td>
                      <td class="px-2 py-3 text-right font-label text-label-sm text-neutral-900">Rp 2.850.000</td>
                      <td class="px-4 py-3 text-right"><input id="receivable_payments--amount--r1" name="amount" type="text" value="2.850.000" class="w-28 h-9 px-2 rounded border border-outline text-right text-body-sm"></td>
                    </tr>
                    <tr>
                      <td class="pl-4 pr-2 py-3"><input id="ui--row_select--r3" name="row_select" type="checkbox" aria-label="Pilih faktur INV-KRD-024" class="row-select w-4 h-4 rounded-sm border-outline text-primary"></td>
                      <td class="px-2 py-3 font-label text-label-sm text-neutral-900">INV-KRD-024</td>
                      <td class="px-2 py-3 font-body text-body-sm text-neutral-600">28 Nov 2026</td>
                      <td class="px-2 py-3 font-body text-body-sm text-neutral-600">28 Des 2026</td>
                      <td class="px-2 py-3 text-right font-body text-body-sm">Rp 2.000.000</td>
                      <td class="px-2 py-3 text-right font-body text-body-sm text-neutral-600">Rp 0</td>
                      <td class="px-2 py-3 text-right font-label text-label-sm text-neutral-900">Rp 2.000.000</td>
                      <td class="px-4 py-3 text-right"><input id="receivable_payments--amount--r2" name="amount" type="text" value="0" class="w-28 h-9 px-2 rounded border border-outline text-right text-body-sm"></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>
          </div>

          <aside class="lg:col-span-4 bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-3">
            <h2 class="font-title text-title-lg text-neutral-900 pb-2 border-b border-outline">Detail Penerimaan</h2>
            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-neutral-900">Metode Terima</span>
              <select id="receivable_payments--payment_method_id" name="payment_method_id" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md"><option selected>Transfer Bank Mandiri</option><option>Tunai</option></select>
            </label>
            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-neutral-900">Tanggal Terima</span>
              <input id="receivable_payments--payment_date" name="payment_date" type="date" value="2026-12-03" class="h-10 px-3 rounded border border-outline font-body text-body-md tabular-nums">
            </label>
            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-neutral-900">No. Referensi</span>
              <input id="receivable_payments--reference_number" name="reference_number" type="text" value="BM-20261203-04" class="h-10 px-3 rounded border border-outline font-body text-body-md tabular-nums">
            </label>
            <div class="pt-3 border-t border-outline flex justify-between items-center tabular-nums">
              <span class="font-label text-label-lg text-neutral-900">Total Diterima</span>
              <span class="font-display text-display-lg text-primary-dark">Rp 2.850.000</span>
            </div>
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center w-full h-10 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">Simpan Pembayaran</a>
          </aside>
        </div>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>Di luar API v1 — tidak ada endpoint piutang pelanggan</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Klinik Pratama Medika (Total Sisa: Rp 4.850.000)</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">customer_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">receivables.customer_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Pilih semua</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">row_select</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.row_select</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">2.850.000</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">amount</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">receivable_payments.amount</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Transfer Bank Mandiri</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">payment_method_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">receivable_payments.payment_method_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">2026-12-03</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">payment_date</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">receivable_payments.payment_date</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">BM-20261203-04</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">reference_number</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">receivable_payments.reference_number</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">v1 hanya menyediakan GET /payables untuk hutang supplier. Tabel receivables/receivable_payments tercatat sebagai tabel tambahan fase keuangan di ERD v3 (bukan Tahap 1).</p></section>
@endsection

@push('scripts')
    <script>
(function () {
      // Sorot baris mengikuti checkbox: tercentang = hijau (primary-soft), tidak tercentang = polos.
      var ReceivablesRows = document.querySelectorAll('.row-select');
      var ReceivablesSelectAll = document.getElementById('receivables-select-all');
      function syncReceivablesRow(checkbox) {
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
      function syncReceivablesHeader() {
        if (ReceivablesSelectAll) ReceivablesSelectAll.checked = ReceivablesRows.length > 0 && document.querySelectorAll('.row-select:checked').length === ReceivablesRows.length;
      }
      ReceivablesRows.forEach(function (checkbox) {
        checkbox.addEventListener('change', function () { syncReceivablesRow(checkbox); syncReceivablesHeader(); });
        syncReceivablesRow(checkbox);
      });
      syncReceivablesHeader();
      if (ReceivablesSelectAll) {
        ReceivablesSelectAll.addEventListener('change', function () {
          ReceivablesRows.forEach(function (c) { c.checked = ReceivablesSelectAll.checked; syncReceivablesRow(c); });
        });
      }
    })();
    </script>
@endpush
