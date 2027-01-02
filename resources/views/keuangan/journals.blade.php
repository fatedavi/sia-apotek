@extends('layouts.app')

@section('title', 'Jurnal Umum')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/jurnal-umum.html. Tidak terhubung ke API/database. --}}
    
        <div class="flex flex-wrap items-end justify-between gap-4">
          <div class="flex flex-col gap-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
              <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
              <a href="#" onclick="return false;" class="hover:text-primary-dark">Keuangan</a><span aria-hidden="true">/</span>
              <span class="text-neutral-900 font-medium">Jurnal Umum</span>
            </nav>
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Jurnal Umum</h1><div class="mt-3 mb-4 p-3 rounded-md border border-warning bg-warning-soft"><p class="font-label text-label-sm">Di luar API v1 — tidak memiliki endpoint di api_contract_v1.md</p></div>
          </div>

          <div class="flex items-center gap-3">
            <select id="ui--period" name="period" aria-label="Filter Periode" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md"><option selected>Desember 2026</option><option>November 2026</option></select>
            <select id="journals--ref_type" name="ref_type" aria-label="Filter Sumber Transaksi" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md"><option selected>Semua Sumber</option><option>Penjualan</option><option>Pembelian</option><option>Penyesuaian</option></select>
          </div>
        </div>

        <section class="bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
          <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-background border-b border-outline">
                <th class="px-4 py-3 font-label text-label-sm text-neutral-600">Tanggal</th>
                <th class="px-3 py-3 font-label text-label-sm text-neutral-600">No. Jurnal</th>
                <th class="px-3 py-3 font-label text-label-sm text-neutral-600">Sumber</th>
                <th class="px-3 py-3 font-label text-label-sm text-neutral-600">Keterangan</th>
                <th class="px-3 py-3 font-label text-label-sm text-neutral-600 text-right">Debit</th>
                <th class="px-4 py-3 font-label text-label-sm text-neutral-600 text-right">Kredit</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline tabular-nums">
              <!-- Journal 1 (Expanded) -->
              <tr class="bg-primary-soft/40">
                <td class="px-4 py-3 font-body text-body-sm text-neutral-600">03 Des 2026</td>
                <td class="px-3 py-3 font-label text-label-sm text-neutral-900">JRN-20261203-012</td>
                <td class="px-3 py-3"><span class="px-3 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">Penjualan</span></td>
                <td class="px-3 py-3 font-body text-body-md text-neutral-900">Rekap Penjualan Kasir Shift Pagi (INV-0142)</td>
                <td class="px-3 py-3 text-right font-label text-label-sm text-neutral-900">Rp 9.240.000</td>
                <td class="px-4 py-3 text-right font-label text-label-sm text-neutral-900">Rp 9.240.000</td>
              </tr>
              <tr class="bg-background">
                <td colspan="6" class="px-8 py-3">
                  <table class="w-full <div class="overflow-x-auto w-full">
                text-left border-collapse">
                    <thead>
                      <tr class="border-b border-outline">
                        <th class="py-1 font-label text-label-sm text-neutral-600">Akun</th>
                        <th class="py-1 font-label text-label-sm text-neutral-600 text-right">Debit</th>
                        <th class="py-1 font-label text-label-sm text-neutral-600 text-right">Kredit</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-outline text-body-sm">
                      <tr><td class="py-1 text-neutral-900">1101 — Kas Kasir</td><td class="py-1 text-right">Rp 9.240.000</td><td class="py-1 text-right text-neutral-600">Rp 0</td></tr>
                      <tr><td class="py-1 text-neutral-900">4101 — Penjualan Obat</td><td class="py-1 text-right text-neutral-600">Rp 0</td><td class="py-1 text-right">Rp 8.324.324</td></tr>
                      <tr><td class="py-1 text-neutral-900">2103 — PPN Keluaran</td><td class="py-1 text-right text-neutral-600">Rp 0</td><td class="py-1 text-right">Rp 915.676</td></tr>
                    </tbody>
                  </table>
              </div>
              </div>
                </td>
              </tr>

              <!-- Journal 2 -->
              <tr class="hover:bg-background">
                <td class="px-4 py-3 font-body text-body-sm text-neutral-600">03 Des 2026</td>
                <td class="px-3 py-3 font-label text-label-sm text-neutral-900">JRN-20261203-011</td>
                <td class="px-3 py-3"><span class="px-3 py-1 rounded-full bg-info-soft text-on-info-soft font-label text-label-sm">Pembelian</span></td>
                <td class="px-3 py-3 font-body text-body-md text-neutral-900">Penerimaan Faktur PT Kimia Farma (FK-KF-881)</td>
                <td class="px-3 py-3 text-right font-label text-label-sm text-neutral-900">Rp 2.570.205</td>
                <td class="px-4 py-3 text-right font-label text-label-sm text-neutral-900">Rp 2.570.205</td>
              </tr>
            </tbody>
            <tfoot>
              <tr class="bg-background border-t-2 border-outline tabular-nums">
                <td colspan="4" class="px-4 py-3 font-label text-label-lg text-neutral-900">
                  <div class="flex items-center gap-3">
                    <span>Total Periode Desember 2026</span>
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">
                      <span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span><span>Seimbang</span>
                    </span>
                  </div>
                </td>
                <td class="px-3 py-3 text-right font-title text-title-lg text-neutral-900">Rp 11.810.205</td>
                <td class="px-4 py-3 text-right font-title text-title-lg text-neutral-900">Rp 11.810.205</td>
              </tr>
            </tfoot>
          </table>
        </section>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>Di luar API v1 — tidak ada endpoint jurnal umum</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Desember 2026</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">period</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.period</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Semua Sumber</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">ref_type</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">journals.ref_type</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">ERD v3: accounts, journals, journal_lines adalah tabel tambahan fase keuangan (bukan Tahap 1); jurnal fase 2 memakai ref_type + ref_id ke dokumen asal.</p></section>
@endsection
