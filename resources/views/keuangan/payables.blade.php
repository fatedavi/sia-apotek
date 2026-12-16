@extends('layouts.app')

@section('title', 'Pembayaran Hutang')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/pembayaran-hutang.html. Tidak terhubung ke API/database. --}}
    
        <div class="flex flex-col gap-xs">
          <nav aria-label="Breadcrumb" class="flex items-center gap-xs font-body text-body-sm text-neutral-600">
            <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
            <a href="{{ route('keuangan.jurnal') }}" class="hover:text-primary-dark">Keuangan</a><span aria-hidden="true">/</span>
            <span class="text-neutral-900 font-medium">Pembayaran Hutang</span>
          </nav>
          <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Pembayaran Hutang</h1>
        </div>

        <!-- Tabs -->
        <div class="border-b border-outline flex items-center gap-xl">
          <a role="button" href="#" onclick="return false;" id="tab-bayar" class="inline-flex items-center justify-center pb-md border-b-2 border-primary font-label text-label-lg text-primary-dark">Pembayaran Hutang</a>
          <a role="button" href="#" onclick="return false;" id="tab-umur" class="inline-flex items-center justify-center pb-md font-body text-body-md text-neutral-600 hover:text-neutral-900">Umur Hutang</a>
        </div>

        <!-- Panel 1: Pembayaran Hutang -->
        <div id="panel-bayar" class="grid grid-cols-1 lg:grid-cols-12 gap-xl items-start">
          <div class="lg:col-span-8 flex flex-col gap-lg">
            <section class="bg-surface border border-outline rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
              <label class="flex flex-col gap-xs max-w-md">
                <span class="font-label text-label-sm text-neutral-900">supplier_id</span>
                <select class="h-10 px-md rounded border border-outline bg-surface font-body text-body-md">
                  <option selected>PT Kimia Farma Trading (Total Sisa: Rp 6.200.000)</option>
                  <option>PT Anugerah Argon Medica</option>
                </select>
              </label>
            </section>

            <section class="bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
              <header class="px-lg py-md border-b border-outline">
                <h2 class="font-title text-title-lg text-neutral-900">Faktur Belum Lunas</h2>
              </header>
              <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                  <thead>
                    <tr class="bg-background border-b border-outline">
                      <th class="pl-lg pr-sm py-sm w-10"><input type="checkbox" checked aria-label="Pilih semua" class="w-4 h-4 rounded-sm border-outline text-primary"></th>
                      <th class="px-sm py-sm font-label text-label-sm text-neutral-600">No. Faktur</th>
                      <th class="px-sm py-sm font-label text-label-sm text-neutral-600">Tanggal</th>
                      <th class="px-sm py-sm font-label text-label-sm text-neutral-600">Jatuh Tempo</th>
                      <th class="px-sm py-sm font-label text-label-sm text-neutral-600 text-right">Total</th>
                      <th class="px-sm py-sm font-label text-label-sm text-neutral-600 text-right">Terbayar</th>
                      <th class="px-sm py-sm font-label text-label-sm text-neutral-600 text-right">Sisa</th>
                      <th class="px-lg py-sm font-label text-label-sm text-neutral-600 text-right">amount</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-outline tabular-nums">
                    <tr class="bg-primary-soft/40">
                      <td class="pl-lg pr-sm py-md"><input type="checkbox" checked aria-label="Pilih faktur FK-801" class="w-4 h-4 rounded-sm border-outline text-primary"></td>
                      <td class="px-sm py-md font-label text-label-sm text-neutral-900">FK-KF-801</td>
                      <td class="px-sm py-md font-body text-body-sm text-neutral-600">01 Nov 2026</td>
                      <td class="px-sm py-md"><span class="inline-flex items-center px-sm py-xs rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm">Lewat 2 hari</span></td>
                      <td class="px-sm py-md text-right font-body text-body-sm">Rp 3.630.000</td>
                      <td class="px-sm py-md text-right font-body text-body-sm text-neutral-600">Rp 0</td>
                      <td class="px-sm py-md text-right font-label text-label-sm text-neutral-900">Rp 3.630.000</td>
                      <td class="px-lg py-md text-right"><input type="text" value="3.630.000" class="w-28 h-9 px-sm rounded border border-outline text-right text-body-sm"></td>
                    </tr>
                    <tr class="bg-primary-soft/40">
                      <td class="pl-lg pr-sm py-md"><input type="checkbox" checked aria-label="Pilih faktur FK-881" class="w-4 h-4 rounded-sm border-outline text-primary"></td>
                      <td class="px-sm py-md font-label text-label-sm text-neutral-900">FK-KF-881</td>
                      <td class="px-sm py-md font-body text-body-sm text-neutral-600">02 Des 2026</td>
                      <td class="px-sm py-md font-body text-body-sm text-neutral-600">01 Jan 2027</td>
                      <td class="px-sm py-md text-right font-body text-body-sm">Rp 2.570.000</td>
                      <td class="px-sm py-md text-right font-body text-body-sm text-neutral-600">Rp 0</td>
                      <td class="px-sm py-md text-right font-label text-label-sm text-neutral-900">Rp 2.570.000</td>
                      <td class="px-lg py-md text-right"><input type="text" value="2.570.000" class="w-28 h-9 px-sm rounded border border-outline text-right text-body-sm"></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>
          </div>

          <aside class="lg:col-span-4 bg-surface border border-outline rounded-md p-xl shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-md">
            <h2 class="font-title text-title-lg text-neutral-900 pb-sm border-b border-outline">Detail Pembayaran</h2>
            <label class="flex flex-col gap-xs">
              <span class="font-label text-label-sm text-neutral-900">payment_method_id</span>
              <select class="h-10 px-md rounded border border-outline bg-surface font-body text-body-md"><option selected>Transfer Bank BCA</option><option>Tunai</option><option>Giro</option></select>
            </label>
            <label class="flex flex-col gap-xs">
              <span class="font-label text-label-sm text-neutral-900">payment_date</span>
              <input type="date" value="2026-12-03" class="h-10 px-md rounded border border-outline font-body text-body-md tabular-nums">
            </label>
            <label class="flex flex-col gap-xs">
              <span class="font-label text-label-sm text-neutral-900">reference_number</span>
              <input type="text" value="TRF-BCA-20261203-09" class="h-10 px-md rounded border border-outline font-body text-body-md tabular-nums">
            </label>
            <div class="pt-md border-t border-outline flex justify-between items-center tabular-nums">
              <span class="font-label text-label-lg text-neutral-900">Total Dibayar</span>
              <span class="font-display text-display-lg text-primary-dark">Rp 6.200.000</span>
            </div>
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center w-full h-10 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">Simpan (POST /supplier-payments)</a>
          </aside>
        </div>

        <!-- Panel 2: Umur Hutang (Hidden by default) -->
        <section id="panel-umur" class="hidden bg-surface border border-outline rounded-md p-xl shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex-col gap-lg">
          <h2 class="font-title text-title-lg text-neutral-900">Di luar API v1: analisis umur hutang</h2>
          <svg viewBox="0 0 640 220" class="w-full max-w-2xl h-56" role="img" aria-label="Grafik umur hutang">
            <line x1="60" y1="180" x2="600" y2="180" stroke="#E2E8F0"></line>
            <rect x="100" y="60" width="72" height="120" rx="6" fill="#0D9488"></rect>
            <text x="136" y="50" text-anchor="middle" fill="#0F172A" font-size="12" font-family="Inter">Rp 12,4 jt</text>
            <text x="136" y="200" text-anchor="middle" fill="#475569" font-size="12" font-family="Inter">0-30 hari</text>

            <rect x="220" y="100" width="72" height="80" rx="6" fill="#0D9488"></rect>
            <text x="256" y="90" text-anchor="middle" fill="#0F172A" font-size="12" font-family="Inter">Rp 6,2 jt</text>
            <text x="256" y="200" text-anchor="middle" fill="#475569" font-size="12" font-family="Inter">31-60 hari</text>

            <rect x="340" y="140" width="72" height="40" rx="6" fill="#F59E0B"></rect>
            <text x="376" y="130" text-anchor="middle" fill="#0F172A" font-size="12" font-family="Inter">Rp 2,1 jt</text>
            <text x="376" y="200" text-anchor="middle" fill="#475569" font-size="12" font-family="Inter">61-90 hari</text>

            <rect x="460" y="155" width="72" height="25" rx="6" fill="#DC2626"></rect>
            <text x="496" y="145" text-anchor="middle" fill="#0F172A" font-size="12" font-family="Inter">Rp 1,0 jt</text>
            <text x="496" y="200" text-anchor="middle" fill="#475569" font-size="12" font-family="Inter">&gt;90 hari</text>
          </svg>
        </section>
    <section class="mt-xl border rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-xs">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET /payables; GET/POST /supplier-payments; POST /supplier-payments/{id}/void</strong></p><p class="font-body text-body-sm text-neutral-600 mt-sm">PayableRow: purchase_id, number, supplier_id, supplier_name, supplier_invoice_number, invoice_date, due_date, total_amount, paid_amount, outstanding_amount, days_overdue; filter overdue. SupplierPaymentInput: payment_date*, supplier_id*, purchase_id*, payment_method_id*, amount* (tidak melebihi sisa hutang). Panel analisis umur hutang di mockup ini Di luar API v1.</p><p class="font-body text-body-sm text-neutral-600 mt-sm">Field kontrak v1 — POST /supplier-payments — SupplierPaymentInput: payment_date, supplier_id, purchase_id, payment_method_id, amount, fee_amount, reference_number, notes. GET /payables: purchase_id, number, supplier_id, total_amount, paid_amount, outstanding_amount, days_overdue, filter overdue.</p></section>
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
          tb.className = 'pb-md border-b-2 border-primary font-label text-label-lg text-primary-dark';
          tu.className = 'pb-md font-body text-body-md text-neutral-600 hover:text-neutral-900';
        });
        tu.addEventListener('click', function () {
          pu.classList.remove('hidden'); pu.classList.add('flex'); pb.classList.add('hidden');
          tu.className = 'pb-md border-b-2 border-primary font-label text-label-lg text-primary-dark';
          tb.className = 'pb-md font-body text-body-md text-neutral-600 hover:text-neutral-900';
        });
      }
    })();
    </script>
@endpush
