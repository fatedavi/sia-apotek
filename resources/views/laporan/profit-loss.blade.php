@extends('layouts.app')

@section('title', 'Laporan Laba Rugi')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/laporan-laba-rugi.html. Tidak terhubung ke API/database. --}}
    
        <div class="flex flex-wrap items-end justify-between gap-4">
          <div class="flex flex-col gap-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
              <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
              <a href="{{ route('keuangan.jurnal') }}" class="hover:text-primary-dark">Keuangan</a><span aria-hidden="true">/</span>
              <span class="text-neutral-900 font-medium">Laporan Laba Rugi</span>
            </nav>
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Laporan Laba Rugi</h1><div class="mt-3 mb-4 p-3 rounded-md border border-warning bg-warning-soft"><p class="font-label text-label-sm">Di luar API v1 — tidak memiliki endpoint di api_contract_v1.md. Laporan v1 hanya: top-selling-products, slow-moving-products, expiring-batches, below-cost-sales.</p></div>
          </div>

          <div class="flex flex-wrap items-center gap-3">
            <select id="ui--period" name="period" aria-label="Pilih Periode" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md"><option selected>November 2026</option><option>Oktober 2026</option></select>
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center h-10 px-3 rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">Excel</a>
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center h-10 px-3 rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">PDF</a>
            <a role="button" href="#" onclick="return false;" id="open-close-period" class="inline-flex items-center justify-center h-10 px-4 rounded bg-danger text-on-danger font-label text-label-lg hover:opacity-90">Tutup Periode</a>
          </div>
        </div>

        <!-- 5 Summary Tiles -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 tabular-nums">
          <article class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)]"><p class="text-body-sm text-neutral-600">Pendapatan</p><p class="font-headline text-headline-md text-neutral-900 mt-1">Rp 342.500.000</p></article>
          <article class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)]"><p class="text-body-sm text-neutral-600">HPP</p><p class="font-headline text-headline-md text-neutral-900 mt-1">Rp 246.600.000</p></article>
          <article class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)]"><p class="text-body-sm text-neutral-600">Laba Kotor</p><p class="font-headline text-headline-md text-primary-dark mt-1">Rp 95.900.000</p></article>
          <article class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)]"><p class="text-body-sm text-neutral-600">Beban</p><p class="font-headline text-headline-md text-neutral-900 mt-1">Rp 38.400.000</p></article>
          <article class="bg-primary-soft border border-primary rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)]"><p class="text-body-sm text-on-primary-soft">Laba Bersih</p><p class="font-headline text-headline-md text-on-primary-soft mt-1">Rp 57.500.000</p></article>
        </section>

        <!-- Statement Table -->
        <section class="bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
          <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse tabular-nums">
            <thead>
              <tr class="bg-background border-b border-outline">
                <th class="px-6 py-3 font-label text-label-sm text-neutral-600">Akun / Kategori</th>
                <th class="px-6 py-3 font-label text-label-sm text-neutral-600 text-right">Nominal (Rp)</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline">
              <tr class="bg-background"><td class="px-6 py-2 font-label text-label-sm text-neutral-900" colspan="2">Pendapatan Usaha</td></tr>
              <tr><td class="px-8 py-2 text-body-md text-neutral-600">4101 — Penjualan Obat &amp; Alkes</td><td class="px-6 py-2 text-right text-body-md">Rp 334.200.000</td></tr>
              <tr><td class="px-8 py-2 text-body-md text-neutral-600">4102 — Jasa Racik &amp; Konsultasi</td><td class="px-6 py-2 text-right text-body-md">Rp 8.300.000</td></tr>
              <tr class="bg-background"><td class="px-6 py-2 font-label text-label-sm text-neutral-900">Subtotal Pendapatan</td><td class="px-6 py-2 text-right font-label text-label-sm text-neutral-900">Rp 342.500.000</td></tr>

              <tr class="bg-background"><td class="px-6 py-2 font-label text-label-sm text-neutral-900" colspan="2">Harga Pokok Penjualan (HPP)</td></tr>
              <tr><td class="px-8 py-2 text-body-md text-neutral-600">5101 — HPP Obat &amp; Bahan Racikan</td><td class="px-6 py-2 text-right text-body-md">Rp 246.600.000</td></tr>
              <tr class="bg-primary-soft/50"><td class="px-6 py-3 font-label text-label-lg text-on-primary-soft">Laba Kotor</td><td class="px-6 py-3 text-right font-title text-title-lg text-on-primary-soft">Rp 95.900.000</td></tr>

              <tr class="bg-background"><td class="px-6 py-2 font-label text-label-sm text-neutral-900" colspan="2">Beban Operasional</td></tr>
              <tr><td class="px-8 py-2 text-body-md text-neutral-600">6101 — Gaji &amp; Tunjangan Apoteker/Staf</td><td class="px-6 py-2 text-right text-body-md">Rp 26.500.000</td></tr>
              <tr><td class="px-8 py-2 text-body-md text-neutral-600">6102 — Sewa, Listrik &amp; Internet</td><td class="px-6 py-2 text-right text-body-md">Rp 11.900.000</td></tr>
              <tr class="bg-primary-soft"><td class="px-6 py-3 font-title text-title-lg text-on-primary-soft">Laba Bersih Periode</td><td class="px-6 py-3 text-right font-display text-display-lg text-on-primary-soft">Rp 57.500.000</td></tr>
            </tbody>
          </table>
              </div>
        </section>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>Di luar API v1 — tidak ada endpoint laporan laba rugi</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">November 2026</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">period</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.period</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">Laporan v1 hanya top-selling, slow-moving, expiring-batches, dan below-cost-sales. Laba rugi penuh membutuhkan akuntansi (journals) fase 2.</p></section>
@endsection

@push('scripts')
    <script>
(function () {
      const m = document.getElementById('close-period-modal');
      const o = document.getElementById('open-close-period');
      const c = document.getElementById('cancel-period-btn');
      if (m && o && c) {
        o.addEventListener('click', function () { m.classList.remove('hidden'); });
        c.addEventListener('click', function () { m.classList.add('hidden'); });
      }
    })();
    </script>
@endpush
