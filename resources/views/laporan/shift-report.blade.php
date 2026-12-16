@extends('layouts.app')

@section('title', 'Laporan Pergantian Shift')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/laporan-pergantian-shift.html. Tidak terhubung ke API/database. --}}
    <div class="max-w-4xl w-full mx-auto bg-surface border border-outline rounded-md p-2xl lg:p-3xl shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-xl">
    
    <!-- Document Header -->
    <header class="pb-lg border-b border-outline flex flex-wrap items-start justify-between gap-lg">
      <div class="flex items-start gap-md">
        <div class="w-11 h-11 rounded bg-primary-soft text-on-primary-soft flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[24px]" aria-hidden="true">local_pharmacy</span>
        </div>
        <div>
          <p data-design-text-token="title-lg" class="font-title text-title-lg text-neutral-900">APOTEK SEHAT SENTOSA — CABANG PUSAT</p>
          <p data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600">Jl. Jend. Sudirman Kav. 45, Jakarta Pusat • SIA: 440/128/2026</p>
        </div>
      </div>

      <div class="text-right">
        <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Laporan Pergantian Shift</h1><div class="mt-md mb-lg p-md rounded-md border border-warning bg-warning-soft"><p class="font-label text-label-sm">Di luar API v1 — tidak memiliki endpoint di api_contract_v1.md</p></div>
        <p data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600 tabular-nums">No. Dokumen: SHF/20261203/001</p>
      </div>
    </header>

    <!-- Shift Metadata Grid -->
    <section aria-label="Informasi Shift" class="grid grid-cols-2 sm:grid-cols-4 gap-lg bg-background border border-outline rounded-md p-lg">
      <div>
        <p data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600">Kasir Bertugas</p>
        <p data-design-text-token="label-lg" class="font-label text-label-lg text-neutral-900">Dewi Lestari</p>
      </div>
      <div>
        <p data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600">Waktu Buka Shift</p>
        <p data-design-text-token="label-lg" class="font-label text-label-lg text-neutral-900 tabular-nums">03 Des 2026, 08:00</p>
      </div>
      <div>
        <p data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600">Waktu Tutup Shift</p>
        <p data-design-text-token="label-lg" class="font-label text-label-lg text-neutral-900 tabular-nums">03 Des 2026, 15:00</p>
      </div>
      <div>
        <p data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600">Jumlah Transaksi</p>
        <p data-design-text-token="label-lg" class="font-label text-label-lg text-neutral-900 tabular-nums">68 Transaksi</p>
      </div>
    </section>

    <!-- Cash & Non-Cash Reconciliation Table -->
    <section class="flex flex-col gap-md">
      <h2 data-design-text-token="headline-md" class="font-headline text-headline-md text-neutral-900">Rekonsiliasi Kas &amp; Pembayaran</h2>

      <div class="border border-outline rounded-md overflow-hidden">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-background border-b border-outline">
              <th class="px-lg py-md font-label text-label-sm text-neutral-600">Komponen</th>
              <th class="px-lg py-md font-label text-label-sm text-neutral-600">Keterangan</th>
              <th class="px-lg py-md font-label text-label-sm text-neutral-600 text-right">Nominal (Rp)</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-outline">
            <tr>
              <td class="px-lg py-sm font-body text-body-md text-neutral-900">Modal Kas Awal</td>
              <td class="px-lg py-sm font-body text-body-sm text-neutral-600">Saldo awal laci kasir</td>
              <td class="px-lg py-sm font-body text-body-md text-neutral-900 text-right tabular-nums">Rp 500.000</td>
            </tr>
            <tr>
              <td class="px-lg py-sm font-body text-body-md text-neutral-900">Penjualan Tunai</td>
              <td class="px-lg py-sm font-body text-body-sm text-neutral-600">41 transaksi tunai</td>
              <td class="px-lg py-sm font-body text-body-md text-neutral-900 text-right tabular-nums">Rp 5.420.000</td>
            </tr>
            <tr>
              <td class="px-lg py-sm font-body text-body-md text-neutral-900">Kas Masuk Lainnya</td>
              <td class="px-lg py-sm font-body text-body-sm text-neutral-600">Penambahan uang kembalian</td>
              <td class="px-lg py-sm font-body text-body-md text-neutral-900 text-right tabular-nums">Rp 150.000</td>
            </tr>
            <tr>
              <td class="px-lg py-sm font-body text-body-md text-neutral-900">Kas Keluar</td>
              <td class="px-lg py-sm font-body text-body-sm text-neutral-600">Pembelian plastik &amp; ATK kasir</td>
              <td class="px-lg py-sm font-body text-body-md text-on-danger-soft text-right tabular-nums">-Rp 70.000</td>
            </tr>
            <tr class="bg-background">
              <td class="px-lg py-md font-label text-label-lg text-neutral-900" colspan="2">Kas Seharusnya (Sistem)</td>
              <td class="px-lg py-md font-title text-title-lg text-neutral-900 text-right tabular-nums">Rp 6.000.000</td>
            </tr>
            <tr>
              <td class="px-lg py-md font-label text-label-lg text-neutral-900" colspan="2">Kas Fisik (Dihitung Kasir)</td>
              <td class="px-lg py-md font-title text-title-lg text-neutral-900 text-right tabular-nums">Rp 6.000.000</td>
            </tr>
            <tr class="bg-success-soft">
              <td class="px-lg py-md font-label text-label-lg text-on-success-soft" colspan="2">Selisih Kas (Sesuai)</td>
              <td class="px-lg py-md font-title text-title-lg text-on-success-soft text-right tabular-nums">Rp 0</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <!-- Non-Cash Summary -->
    <section class="flex flex-col gap-md">
      <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-neutral-900">Rincian Penjualan Non-Tunai</h2>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-md">
        <div class="border border-outline rounded-md p-md flex items-center justify-between">
          <span data-design-text-token="body-md" class="font-body text-body-md text-neutral-600">QRIS</span>
          <span data-design-text-token="label-lg" class="font-label text-label-lg text-neutral-900 tabular-nums">Rp 2.150.000</span>
        </div>
        <div class="border border-outline rounded-md p-md flex items-center justify-between">
          <span data-design-text-token="body-md" class="font-body text-body-md text-neutral-600">Kartu Debit / EDC</span>
          <span data-design-text-token="label-lg" class="font-label text-label-lg text-neutral-900 tabular-nums">Rp 1.120.000</span>
        </div>
        <div class="border border-outline rounded-md p-md flex items-center justify-between">
          <span data-design-text-token="body-md" class="font-body text-body-md text-neutral-600">Transfer Bank</span>
          <span data-design-text-token="label-lg" class="font-label text-label-lg text-neutral-900 tabular-nums">Rp 550.000</span>
        </div>
      </div>
    </section>

    <!-- Notes & Signatures -->
    <section class="pt-lg border-t border-outline grid grid-cols-1 sm:grid-cols-2 gap-2xl">
      <div class="flex flex-col justify-between gap-2xl">
        <div>
          <p data-design-text-token="label-sm" class="font-label text-label-sm text-neutral-900 mb-xs">Catatan Shift:</p>
          <p data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600">
            Seluruh transaksi tunai, QRIS, dan EDC sudah cocok dengan mutasi settlement mesin EDC.
          </p>
        </div>
        <div class="pt-xl border-t border-outline">
          <p data-design-text-token="label-sm" class="font-label text-label-sm text-neutral-900">Dewi Lestari</p>
          <p data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600">Kasir Shift Pagi</p>
        </div>
      </div>

      <div class="flex flex-col justify-end">
        <div class="pt-xl border-t border-outline">
          <p data-design-text-token="label-sm" class="font-label text-label-sm text-neutral-900">apt. Rina Kusuma, S.Farm</p>
          <p data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600">Apoteker Penanggung Jawab / Verifikator</p>
        </div>
      </div>
    </section>

    </div>
    <section class="mt-xl border rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-xs">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>Di luar API v1 — tidak ada endpoint laporan pergantian shift</strong></p><p class="font-body text-body-sm text-neutral-600 mt-sm">Bergantung pada tabel shifts yang dikeluarkan dari Tahap 1 ERD v3; tidak ada sumber data shift di kontrak v1.</p></section>
@endsection
