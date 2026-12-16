@extends('layouts.app')

@section('title', 'Piutang')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/piutang.html. Tidak terhubung ke API/database. --}}
    
        <div class="flex flex-col gap-xs">
          <nav aria-label="Breadcrumb" class="flex items-center gap-xs font-body text-body-sm text-neutral-600">
            <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
            <a href="{{ route('keuangan.jurnal') }}" class="hover:text-primary-dark">Keuangan</a><span aria-hidden="true">/</span>
            <span class="text-neutral-900 font-medium">Piutang</span>
          </nav>
          <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Penerimaan Piutang</h1><div class="mt-md mb-lg p-md rounded-md border border-warning bg-warning-soft"><p class="font-label text-label-sm">Di luar API v1 — tidak memiliki endpoint di api_contract_v1.md. v1 hanya menyediakan GET /payables untuk hutang supplier, bukan piutang pelanggan.</p></div>
        </div>

        <div class="border-b border-outline flex items-center gap-xl">
          <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center pb-md border-b-2 border-primary font-label text-label-lg text-primary-dark">Pembayaran Piutang</a>
          <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center pb-md font-body text-body-md text-neutral-600 hover:text-neutral-900">Umur Piutang</a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-xl items-start">
          <div class="lg:col-span-8 flex flex-col gap-lg">
            <section class="bg-surface border border-outline rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
              <label class="flex flex-col gap-xs max-w-md">
                <span class="font-label text-label-sm text-neutral-900">Pilih Pelanggan / Instansi</span>
                <select class="h-10 px-md rounded border border-outline bg-surface font-body text-body-md">
                  <option selected>Klinik Pratama Medika (Total Sisa: Rp 4.850.000)</option>
                  <option>BPJS Kesehatan — Klaim Kronis</option>
                </select>
              </label>
            </section>

            <section class="bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
              <header class="px-lg py-md border-b border-outline">
                <h2 class="font-title text-title-lg text-neutral-900">Tagihan Belum Lunas</h2>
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
                      <th class="px-lg py-sm font-label text-label-sm text-neutral-600 text-right">Bayar</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-outline tabular-nums">
                    <tr class="bg-primary-soft/40">
                      <td class="pl-lg pr-sm py-md"><input type="checkbox" checked aria-label="Pilih faktur INV-KRD-011" class="w-4 h-4 rounded-sm border-outline text-primary"></td>
                      <td class="px-sm py-md font-label text-label-sm text-neutral-900">INV-KRD-011</td>
                      <td class="px-sm py-md font-body text-body-sm text-neutral-600">05 Nov 2026</td>
                      <td class="px-sm py-md"><span class="inline-flex items-center px-sm py-xs rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm">Lewat 5 hari</span></td>
                      <td class="px-sm py-md text-right font-body text-body-sm">Rp 2.850.000</td>
                      <td class="px-sm py-md text-right font-body text-body-sm text-neutral-600">Rp 0</td>
                      <td class="px-sm py-md text-right font-label text-label-sm text-neutral-900">Rp 2.850.000</td>
                      <td class="px-lg py-md text-right"><input type="text" value="2.850.000" class="w-28 h-9 px-sm rounded border border-outline text-right text-body-sm"></td>
                    </tr>
                    <tr>
                      <td class="pl-lg pr-sm py-md"><input type="checkbox" aria-label="Pilih faktur INV-KRD-024" class="w-4 h-4 rounded-sm border-outline text-primary"></td>
                      <td class="px-sm py-md font-label text-label-sm text-neutral-900">INV-KRD-024</td>
                      <td class="px-sm py-md font-body text-body-sm text-neutral-600">28 Nov 2026</td>
                      <td class="px-sm py-md font-body text-body-sm text-neutral-600">28 Des 2026</td>
                      <td class="px-sm py-md text-right font-body text-body-sm">Rp 2.000.000</td>
                      <td class="px-sm py-md text-right font-body text-body-sm text-neutral-600">Rp 0</td>
                      <td class="px-sm py-md text-right font-label text-label-sm text-neutral-900">Rp 2.000.000</td>
                      <td class="px-lg py-md text-right"><input type="text" value="0" class="w-28 h-9 px-sm rounded border border-outline text-right text-body-sm"></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>
          </div>

          <aside class="lg:col-span-4 bg-surface border border-outline rounded-md p-xl shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-md">
            <h2 class="font-title text-title-lg text-neutral-900 pb-sm border-b border-outline">Detail Penerimaan</h2>
            <label class="flex flex-col gap-xs">
              <span class="font-label text-label-sm text-neutral-900">Metode Terima</span>
              <select class="h-10 px-md rounded border border-outline bg-surface font-body text-body-md"><option selected>Transfer Bank Mandiri</option><option>Tunai</option></select>
            </label>
            <label class="flex flex-col gap-xs">
              <span class="font-label text-label-sm text-neutral-900">Tanggal Terima</span>
              <input type="date" value="2026-12-03" class="h-10 px-md rounded border border-outline font-body text-body-md tabular-nums">
            </label>
            <label class="flex flex-col gap-xs">
              <span class="font-label text-label-sm text-neutral-900">No. Referensi</span>
              <input type="text" value="BM-20261203-04" class="h-10 px-md rounded border border-outline font-body text-body-md tabular-nums">
            </label>
            <div class="pt-md border-t border-outline flex justify-between items-center tabular-nums">
              <span class="font-label text-label-lg text-neutral-900">Total Diterima</span>
              <span class="font-display text-display-lg text-primary-dark">Rp 2.850.000</span>
            </div>
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center w-full h-10 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">Simpan Pembayaran</a>
          </aside>
        </div>
    <section class="mt-xl border rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-xs">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>Di luar API v1 — tidak ada endpoint piutang pelanggan</strong></p><p class="font-body text-body-sm text-neutral-600 mt-sm">v1 hanya menyediakan GET /payables untuk hutang supplier. Tabel receivables/receivable_payments tercatat sebagai tabel tambahan fase keuangan di ERD v3 (bukan Tahap 1).</p></section>
@endsection
