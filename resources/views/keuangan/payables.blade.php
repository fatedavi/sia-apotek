@extends('layouts.app')

@section('title', 'Pembayaran Hutang')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/pembayaran-hutang.html. Tidak terhubung ke API/database. --}}
    
        <div class="flex flex-col gap-1">
          <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
            <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
            <a href="{{ route('keuangan.jurnal') }}" class="hover:text-primary-dark">Keuangan</a><span aria-hidden="true">/</span>
            <span class="text-neutral-900 font-medium">Pembayaran Hutang</span>
          </nav>
          <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Pembayaran Hutang</h1>
        </div>

        <!-- Tabs -->
        <div class="border-b border-outline flex items-center gap-6">
          <a role="button" href="#" onclick="return false;" id="tab-bayar" class="inline-flex items-center justify-center pb-3 border-b-2 border-primary font-label text-label-lg text-primary-dark">Pembayaran Hutang</a>
          <a role="button" href="#" onclick="return false;" id="tab-umur" class="inline-flex items-center justify-center pb-3 font-body text-body-md text-neutral-600 hover:text-neutral-900">Umur Hutang</a>
        </div>

        <!-- Panel 1: Pembayaran Hutang -->
        <div id="panel-bayar" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
          <div class="lg:col-span-8 flex flex-col gap-4">
            <section class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
              <label class="flex flex-col gap-1 max-w-md">
                <span class="font-label text-label-sm text-neutral-900">supplier_id</span>
                <select id="supplier_payments--supplier_id" name="supplier_id" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
                  <option selected>PT Kimia Farma Trading (Total Sisa: Rp 6.200.000)</option>
                  <option>PT Anugerah Argon Medica</option>
                </select>
              </label>
            </section>

            <section class="bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
              <header class="px-4 py-3 border-b border-outline">
                <h2 class="font-title text-title-lg text-neutral-900">Faktur Belum Lunas</h2>
              </header>
              <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                  <thead>
                    <tr class="bg-background border-b border-outline">
                      <th class="pl-4 pr-2 py-2 w-10"><input name="row_select" type="checkbox" checked id="payables-select-all" aria-label="Pilih semua" class="w-4 h-4 rounded-sm border-outline text-primary"></th>
                      <th class="px-2 py-2 font-label text-label-sm text-neutral-600">No. Faktur</th>
                      <th class="px-2 py-2 font-label text-label-sm text-neutral-600">Tanggal</th>
                      <th class="px-2 py-2 font-label text-label-sm text-neutral-600">Jatuh Tempo</th>
                      <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">Total</th>
                      <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">Terbayar</th>
                      <th class="px-2 py-2 font-label text-label-sm text-neutral-600 text-right">Sisa</th>
                      <th class="px-4 py-2 font-label text-label-sm text-neutral-600 text-right">amount</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-outline tabular-nums">
                    <tr class="bg-primary-soft/40">
                      <td class="pl-4 pr-2 py-3"><input id="ui--row_select--r2" name="row_select" type="checkbox" checked aria-label="Pilih faktur FK-801" class="row-select w-4 h-4 rounded-sm border-outline text-primary"></td>
                      <td class="px-2 py-3 font-label text-label-sm text-neutral-900">FK-KF-801</td>
                      <td class="px-2 py-3 font-body text-body-sm text-neutral-600">01 Nov 2026</td>
                      <td class="px-2 py-3"><span class="inline-flex items-center px-2 py-1 rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm">Lewat 2 hari</span></td>
                      <td class="px-2 py-3 text-right font-body text-body-sm">Rp 3.630.000</td>
                      <td class="px-2 py-3 text-right font-body text-body-sm text-neutral-600">Rp 0</td>
                      <td class="px-2 py-3 text-right font-label text-label-sm text-neutral-900">Rp 3.630.000</td>
                      <td class="px-4 py-3 text-right"><input id="supplier_payments--amount--r1" name="amount" type="text" value="3.630.000" class="w-28 h-9 px-2 rounded border border-outline text-right text-body-sm bg-surface text-on-surface"></td>
                    </tr>
                    <tr class="bg-primary-soft/40">
                      <td class="pl-4 pr-2 py-3"><input id="ui--row_select--r3" name="row_select" type="checkbox" checked aria-label="Pilih faktur FK-881" class="row-select w-4 h-4 rounded-sm border-outline text-primary"></td>
                      <td class="px-2 py-3 font-label text-label-sm text-neutral-900">FK-KF-881</td>
                      <td class="px-2 py-3 font-body text-body-sm text-neutral-600">02 Des 2026</td>
                      <td class="px-2 py-3 font-body text-body-sm text-neutral-600">01 Jan 2027</td>
                      <td class="px-2 py-3 text-right font-body text-body-sm">Rp 2.570.000</td>
                      <td class="px-2 py-3 text-right font-body text-body-sm text-neutral-600">Rp 0</td>
                      <td class="px-2 py-3 text-right font-label text-label-sm text-neutral-900">Rp 2.570.000</td>
                      <td class="px-4 py-3 text-right"><input id="supplier_payments--amount--r2" name="amount" type="text" value="2.570.000" class="w-28 h-9 px-2 rounded border border-outline text-right text-body-sm bg-surface text-on-surface"></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>
          </div>

          <aside class="lg:col-span-4 bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-3">
            <h2 class="font-title text-title-lg text-neutral-900 pb-2 border-b border-outline">Detail Pembayaran</h2>
            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-neutral-900">payment_method_id</span>
              <select id="supplier_payments--payment_method_id" name="payment_method_id" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md"><option selected>Transfer Bank BCA</option><option>Tunai</option><option>Giro</option></select>
            </label>
            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-neutral-900">payment_date</span>
              <input id="supplier_payments--payment_date" name="payment_date" type="date" value="2026-12-03" class="h-10 px-3 rounded border border-outline font-body text-body-md tabular-nums bg-surface text-on-surface">
            </label>
            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-neutral-900">reference_number</span>
              <input id="supplier_payments--reference_number" name="reference_number" type="text" value="TRF-BCA-20261203-09" class="h-10 px-3 rounded border border-outline font-body text-body-md tabular-nums bg-surface text-on-surface">
            </label>
            <div class="pt-3 border-t border-outline flex justify-between items-center tabular-nums">
              <span class="font-label text-label-lg text-neutral-900">Total Dibayar</span>
              <span class="font-display text-display-lg text-primary-dark">Rp 6.200.000</span>
            </div>
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center w-full h-10 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">Simpan (POST /supplier-payments)</a>
          </aside>
        </div>

        <!-- Panel 2: Umur Hutang (Hidden by default) -->
        <section id="panel-umur" class="hidden bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex-col gap-4">
          <h2 class="font-title text-title-lg text-neutral-900">Di luar API v1: analisis umur hutang</h2>
          <svg viewBox="0 0 640 220" class="w-full max-w-2xl h-56" role="img" aria-label="Grafik umur hutang">
            <line x1="60" y1="180" x2="600" y2="180" class="stroke-outline"></line>
            <rect x="100" y="60" width="72" height="120" rx="6" fill="#0D9488"></rect>
            <text x="136" y="50" text-anchor="middle" class="fill-neutral-900" font-size="12" font-family="Inter">Rp 12,4 jt</text>
            <text x="136" y="200" text-anchor="middle" class="fill-neutral-600" font-size="12" font-family="Inter">0-30 hari</text>

            <rect x="220" y="100" width="72" height="80" rx="6" fill="#0D9488"></rect>
            <text x="256" y="90" text-anchor="middle" class="fill-neutral-900" font-size="12" font-family="Inter">Rp 6,2 jt</text>
            <text x="256" y="200" text-anchor="middle" class="fill-neutral-600" font-size="12" font-family="Inter">31-60 hari</text>

            <rect x="340" y="140" width="72" height="40" rx="6" fill="#F59E0B"></rect>
            <text x="376" y="130" text-anchor="middle" class="fill-neutral-900" font-size="12" font-family="Inter">Rp 2,1 jt</text>
            <text x="376" y="200" text-anchor="middle" class="fill-neutral-600" font-size="12" font-family="Inter">61-90 hari</text>

            <rect x="460" y="155" width="72" height="25" rx="6" fill="#DC2626"></rect>
            <text x="496" y="145" text-anchor="middle" class="fill-neutral-900" font-size="12" font-family="Inter">Rp 1,0 jt</text>
            <text x="496" y="200" text-anchor="middle" class="fill-neutral-600" font-size="12" font-family="Inter">&gt;90 hari</text>
          </svg>
        </section>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET /payables; GET/POST /supplier-payments; POST /supplier-payments/{id}/void</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">PT Kimia Farma Trading (Total Sisa: Rp 6.200.000)</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">supplier_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">supplier_payments.supplier_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Pilih semua</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">row_select</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.row_select</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">3.630.000</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">amount</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">supplier_payments.amount</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Transfer Bank BCA</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">payment_method_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">supplier_payments.payment_method_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">2026-12-03</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">payment_date</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">supplier_payments.payment_date</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">TRF-BCA-20261203-09</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">reference_number</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">supplier_payments.reference_number</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">PayableRow: purchase_id, number, supplier_id, supplier_name, supplier_invoice_number, invoice_date, due_date, total_amount, paid_amount, outstanding_amount, days_overdue; filter overdue. SupplierPaymentInput: payment_date*, supplier_id*, purchase_id*, payment_method_id*, amount* (tidak melebihi sisa hutang). Panel analisis umur hutang di mockup ini Di luar API v1.</p><p class="font-body text-body-sm text-neutral-600 mt-2">Field kontrak v1 — POST /supplier-payments — SupplierPaymentInput: payment_date, supplier_id, purchase_id, payment_method_id, amount, fee_amount, reference_number, notes. GET /payables: purchase_id, number, supplier_id, total_amount, paid_amount, outstanding_amount, days_overdue, filter overdue.</p></section>
@endsection

@push('scripts')
    <script>
(function () {
      const tb = document.getElementById('tab-bayar');
      const tu = document.getElementById('tab-umur');
      const pb = document.getElementById('panel-bayar');
      const pu = document.getElementById('panel-umur');
      if (tb && tu && pb && pu) {
        tb.addEventListener('click', function () {
          pb.classList.remove('hidden'); pu.classList.add('hidden');
          tb.className = 'pb-3 border-b-2 border-primary font-label text-label-lg text-primary-dark';
          tu.className = 'pb-3 font-body text-body-md text-neutral-600 hover:text-neutral-900';
        });
        tu.addEventListener('click', function () {
          pu.classList.remove('hidden'); pu.classList.add('flex'); pb.classList.add('hidden');
          tu.className = 'pb-3 border-b-2 border-primary font-label text-label-lg text-primary-dark';
          tb.className = 'pb-3 font-body text-body-md text-neutral-600 hover:text-neutral-900';
        });
      }
      // Sorot baris mengikuti checkbox: tercentang = hijau (primary-soft), tidak tercentang = polos.
      var PayablesRows = document.querySelectorAll('.row-select');
      var PayablesSelectAll = document.getElementById('payables-select-all');
      function syncPayablesRow(checkbox) {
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
      function syncPayablesHeader() {
        if (PayablesSelectAll) PayablesSelectAll.checked = PayablesRows.length > 0 && document.querySelectorAll('.row-select:checked').length === PayablesRows.length;
      }
      PayablesRows.forEach(function (checkbox) {
        checkbox.addEventListener('change', function () { syncPayablesRow(checkbox); syncPayablesHeader(); });
        syncPayablesRow(checkbox);
      });
      syncPayablesHeader();
      if (PayablesSelectAll) {
        PayablesSelectAll.addEventListener('change', function () {
          PayablesRows.forEach(function (c) { c.checked = PayablesSelectAll.checked; syncPayablesRow(c); });
        });
      }
    })();
    </script>
@endpush
