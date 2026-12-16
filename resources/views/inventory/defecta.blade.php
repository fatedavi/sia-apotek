@extends('layouts.app')

@section('title', 'Daftar Obat Defecta')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/defecta.html. Tidak terhubung ke API/database. --}}
    
        <div class="flex flex-wrap items-end justify-between gap-lg">
          <div class="flex flex-col gap-xs">
            <nav aria-label="Breadcrumb" class="flex items-center gap-xs font-body text-body-sm text-neutral-600">
              <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
              <a href="#" onclick="return false;" class="hover:text-primary-dark">Pembelian</a><span aria-hidden="true">/</span>
              <span class="text-neutral-900 font-medium">Defecta</span>
            </nav>
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Daftar Obat Defecta</h1><div class="mt-md mb-lg p-md rounded-md border border-warning bg-warning-soft"><p class="font-label text-label-sm">Di luar API v1 — tidak memiliki endpoint di api_contract_v1.md</p></div>
          </div>

          <a role="button" href="{{ route('dashboard.shell') }}" class="inline-flex items-center gap-sm h-10 px-lg rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">post_add</span>
            <span data-design-text-token="label-lg">Buat PO dari Terpilih — Di luar API v1</span>
          </a>
        </div>

        <section class="bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-background border-b border-outline">
                  <th class="pl-lg pr-sm py-md w-10"><input type="checkbox" aria-label="Pilih semua" class="w-4 h-4 rounded-sm border-outline text-primary"></th>
                  <th class="px-md py-md font-label text-label-sm text-neutral-600">Nama Obat</th>
                  <th class="px-md py-md font-label text-label-sm text-neutral-600 text-right">Stok</th>
                  <th class="px-md py-md font-label text-label-sm text-neutral-600 text-right">Stok Minimum</th>
                  <th class="px-md py-md font-label text-label-sm text-neutral-600 text-right">Saran Pesan</th>
                  <th class="px-md py-md font-label text-label-sm text-neutral-600">Supplier Usulan</th>
                  <th class="px-lg py-md font-label text-label-sm text-neutral-600">Sumber</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline">
                <tr class="bg-primary-soft/50">
                  <td class="pl-lg pr-sm py-md"><input type="checkbox" checked aria-label="Pilih Alprazolam" class="w-4 h-4 rounded-sm border-outline text-primary"></td>
                  <td class="px-md py-md font-label text-label-sm text-neutral-900">Zypraz 0,5mg Tablet</td>
                  <td class="px-md py-md text-right font-label text-label-sm text-on-danger-soft tabular-nums">0 Tablet</td>
                  <td class="px-md py-md text-right font-body text-body-md text-neutral-600 tabular-nums">30 Tablet</td>
                  <td class="px-md py-md text-right font-label text-label-sm text-neutral-900 tabular-nums">10 Box</td>
                  <td class="px-md py-md font-body text-body-md text-neutral-900">PT Anugerah Argon Medica</td>
                  <td class="px-lg py-md"><span class="inline-flex items-center px-md py-xs rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm">Stok Habis</span></td>
                </tr>
                <tr class="bg-primary-soft/50">
                  <td class="pl-lg pr-sm py-md"><input type="checkbox" checked aria-label="Pilih Codipront" class="w-4 h-4 rounded-sm border-outline text-primary"></td>
                  <td class="px-md py-md font-label text-label-sm text-neutral-900">Codipront 10mg Kapsul</td>
                  <td class="px-md py-md text-right font-label text-label-sm text-on-warning-soft tabular-nums">18 Kapsul</td>
                  <td class="px-md py-md text-right font-body text-body-md text-neutral-600 tabular-nums">30 Kapsul</td>
                  <td class="px-md py-md text-right font-label text-label-sm text-neutral-900 tabular-nums">5 Box</td>
                  <td class="px-md py-md font-body text-body-md text-neutral-900">PT Kimia Farma Trading</td>
                  <td class="px-lg py-md"><span class="inline-flex items-center px-md py-xs rounded-full bg-warning-soft text-on-warning-soft font-label text-label-sm">Stok Minimum</span></td>
                </tr>
                <tr class="bg-primary-soft/50">
                  <td class="pl-lg pr-sm py-md"><input type="checkbox" checked aria-label="Pilih Neurobion" class="w-4 h-4 rounded-sm border-outline text-primary"></td>
                  <td class="px-md py-md font-label text-label-sm text-neutral-900">Neurobion Forte Tablet</td>
                  <td class="px-md py-md text-right font-label text-label-sm text-on-warning-soft tabular-nums">24 Tablet</td>
                  <td class="px-md py-md text-right font-body text-body-md text-neutral-600 tabular-nums">50 Tablet</td>
                  <td class="px-md py-md text-right font-label text-label-sm text-neutral-900 tabular-nums">8 Box</td>
                  <td class="px-md py-md font-body text-body-md text-neutral-900">PT Bina San Prima</td>
                  <td class="px-lg py-md"><span class="inline-flex items-center px-md py-xs rounded-full bg-info-soft text-on-info-soft font-label text-label-sm">Permintaan Kasir</span></td>
                </tr>
                <tr class="hover:bg-background">
                  <td class="pl-lg pr-sm py-md"><input type="checkbox" aria-label="Pilih Cetirizine" class="w-4 h-4 rounded-sm border-outline text-primary"></td>
                  <td class="px-md py-md font-label text-label-sm text-neutral-900">Cetirizine 10mg Tablet</td>
                  <td class="px-md py-md text-right font-label text-label-sm text-on-warning-soft tabular-nums">35 Tablet</td>
                  <td class="px-md py-md text-right font-body text-body-md text-neutral-600 tabular-nums">60 Tablet</td>
                  <td class="px-md py-md text-right font-label text-label-sm text-neutral-900 tabular-nums">10 Box</td>
                  <td class="px-md py-md font-body text-body-md text-neutral-900">PT Enseval Putera Megatrading</td>
                  <td class="px-lg py-md"><span class="inline-flex items-center px-md py-xs rounded-full bg-warning-soft text-on-warning-soft font-label text-label-sm">Stok Minimum</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
    <section class="mt-xl border rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-xs">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET /products?below_min=true (butuh X-Branch-Id); GET /stock/summary</strong></p><p class="font-body text-body-sm text-neutral-600 mt-sm">Produk aktif dengan stok dasar di bawah min_stock_base; baris ringkasan: qty_total_base, min_stock_base, is_below_min, nearest_expiry_date.</p><p class="font-body text-body-sm text-neutral-600 mt-sm">Field kontrak v1 — GET /products?below_min=true: q, product_category_id, product_group_id, is_active, below_min.</p></section>
@endsection
