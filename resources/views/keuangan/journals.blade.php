@extends('layouts.app')

@section('title', 'Jurnal Umum')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/jurnal-umum.html. Tidak terhubung ke API/database. --}}
    
        <div class="flex flex-wrap items-end justify-between gap-lg">
          <div class="flex flex-col gap-xs">
            <nav aria-label="Breadcrumb" class="flex items-center gap-xs font-body text-body-sm text-neutral-600">
              <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
              <a href="#" onclick="return false;" class="hover:text-primary-dark">Keuangan</a><span aria-hidden="true">/</span>
              <span class="text-neutral-900 font-medium">Jurnal Umum</span>
            </nav>
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Jurnal Umum</h1><div class="mt-md mb-lg p-md rounded-md border border-warning bg-warning-soft"><p class="font-label text-label-sm">Di luar API v1 — tidak memiliki endpoint di api_contract_v1.md</p></div>
          </div>

          <div class="flex items-center gap-md">
            <select aria-label="Filter Periode" class="h-10 px-md rounded border border-outline bg-surface font-body text-body-md"><option selected>Desember 2026</option><option>November 2026</option></select>
            <select aria-label="Filter Sumber Transaksi" class="h-10 px-md rounded border border-outline bg-surface font-body text-body-md"><option selected>Semua Sumber</option><option>Penjualan</option><option>Pembelian</option><option>Penyesuaian</option></select>
          </div>
        </div>

        <section class="bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-background border-b border-outline">
                <th class="px-lg py-md font-label text-label-sm text-neutral-600">Tanggal</th>
                <th class="px-md py-md font-label text-label-sm text-neutral-600">No. Jurnal</th>
                <th class="px-md py-md font-label text-label-sm text-neutral-600">Sumber</th>
                <th class="px-md py-md font-label text-label-sm text-neutral-600">Keterangan</th>
                <th class="px-md py-md font-label text-label-sm text-neutral-600 text-right">Debit</th>
                <th class="px-lg py-md font-label text-label-sm text-neutral-600 text-right">Kredit</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline tabular-nums">
              <!-- Journal 1 (Expanded) -->
              <tr class="bg-primary-soft/40">
                <td class="px-lg py-md font-body text-body-sm text-neutral-600">03 Des 2026</td>
                <td class="px-md py-md font-label text-label-sm text-neutral-900">JRN-20261203-012</td>
                <td class="px-md py-md"><span class="px-md py-xs rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">Penjualan</span></td>
                <td class="px-md py-md font-body text-body-md text-neutral-900">Rekap Penjualan Kasir Shift Pagi (INV-0142)</td>
                <td class="px-md py-md text-right font-label text-label-sm text-neutral-900">Rp 9.240.000</td>
                <td class="px-lg py-md text-right font-label text-label-sm text-neutral-900">Rp 9.240.000</td>
              </tr>
              <tr class="bg-background">
                <td colspan="6" class="px-2xl py-md">
                  <table class="w-full text-left border-collapse">
                    <thead>
                      <tr class="border-b border-outline">
                        <th class="py-xs font-label text-label-sm text-neutral-600">Akun</th>
                        <th class="py-xs font-label text-label-sm text-neutral-600 text-right">Debit</th>
                        <th class="py-xs font-label text-label-sm text-neutral-600 text-right">Kredit</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-outline text-body-sm">
                      <tr><td class="py-xs text-neutral-900">1101 — Kas Kasir</td><td class="py-xs text-right">Rp 9.240.000</td><td class="py-xs text-right text-neutral-600">Rp 0</td></tr>
                      <tr><td class="py-xs text-neutral-900">4101 — Penjualan Obat</td><td class="py-xs text-right text-neutral-600">Rp 0</td><td class="py-xs text-right">Rp 8.324.324</td></tr>
                      <tr><td class="py-xs text-neutral-900">2103 — PPN Keluaran</td><td class="py-xs text-right text-neutral-600">Rp 0</td><td class="py-xs text-right">Rp 915.676</td></tr>
                    </tbody>
                  </table>
                </td>
              </tr>

              <!-- Journal 2 -->
              <tr class="hover:bg-background">
                <td class="px-lg py-md font-body text-body-sm text-neutral-600">03 Des 2026</td>
                <td class="px-md py-md font-label text-label-sm text-neutral-900">JRN-20261203-011</td>
                <td class="px-md py-md"><span class="px-md py-xs rounded-full bg-info-soft text-on-info-soft font-label text-label-sm">Pembelian</span></td>
                <td class="px-md py-md font-body text-body-md text-neutral-900">Penerimaan Faktur PT Kimia Farma (FK-KF-881)</td>
                <td class="px-md py-md text-right font-label text-label-sm text-neutral-900">Rp 2.570.205</td>
                <td class="px-lg py-md text-right font-label text-label-sm text-neutral-900">Rp 2.570.205</td>
              </tr>
            </tbody>
            <tfoot>
              <tr class="bg-background border-t-2 border-outline tabular-nums">
                <td colspan="4" class="px-lg py-md font-label text-label-lg text-neutral-900">
                  <div class="flex items-center gap-md">
                    <span>Total Periode Desember 2026</span>
                    <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">
                      <span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span><span>Seimbang</span>
                    </span>
                  </div>
                </td>
                <td class="px-md py-md text-right font-title text-title-lg text-neutral-900">Rp 11.810.205</td>
                <td class="px-lg py-md text-right font-title text-title-lg text-neutral-900">Rp 11.810.205</td>
              </tr>
            </tfoot>
          </table>
        </section>
    <section class="mt-xl border rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-xs">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>Di luar API v1 — tidak ada endpoint jurnal umum</strong></p><p class="font-body text-body-sm text-neutral-600 mt-sm">ERD v3: accounts, journals, journal_lines adalah tabel tambahan fase keuangan (bukan Tahap 1); jurnal fase 2 memakai ref_type + ref_id ke dokumen asal.</p></section>
@endsection
