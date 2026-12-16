@extends('layouts.app')

@section('title', 'Data Obat')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/data-obat.html. Tidak terhubung ke API/database. --}}
    
        <!-- Page Header -->
        <div class="flex flex-wrap items-end justify-between gap-lg">
          <div class="flex flex-col gap-xs">
            <nav aria-label="Breadcrumb" class="flex items-center gap-xs font-body text-body-sm text-neutral-600">
              <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a>
              <span aria-hidden="true">/</span>
              <a href="#" onclick="return false;" class="hover:text-primary-dark">Master Data</a>
              <span aria-hidden="true">/</span>
              <span class="text-neutral-900 font-medium">Data Obat</span>
            </nav>
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Data Obat</h1>
          </div>

          <div class="flex items-center gap-md">
            <a role="button" href="{{ route('dashboard.shell') }}" class="inline-flex items-center gap-sm h-10 px-lg rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">upload_file</span>
              <span data-design-text-token="label-lg">Import Excel</span>
            </a>
            <a role="button" href="{{ route('master.produk-baru') }}" class="inline-flex items-center gap-sm h-10 px-lg rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
              <span data-design-text-token="label-lg">Tambah Obat</span>
            </a>
          </div>
        </div>

        <!-- Filter Bar -->
        <section class="bg-surface border border-outline rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-wrap items-center justify-between gap-md">
          <div class="flex flex-wrap items-center gap-md flex-1">
            <div class="relative flex items-center w-64">
              <span class="material-symbols-outlined text-[18px] text-neutral-400 absolute left-md pointer-events-none" aria-hidden="true">search</span>
              <input type="search" placeholder="Cari kode atau nama obat..." class="w-full h-10 pl-2xl pr-md rounded border border-outline bg-surface font-body text-body-md text-neutral-900 placeholder:text-neutral-400 focus:border-primary focus:ring-2 focus:ring-primary-ring focus:outline-none">
            </div>

            <select aria-label="product_category_id" class="h-10 px-md rounded border border-outline bg-surface font-body text-body-md text-neutral-900">
              <option>Semua Kategori</option>
              <option>Analgesik</option>
              <option>Antibiotik</option>
              <option>Vitamin &amp; Suplemen</option>
            </select>

            <select aria-label="product_group_id" class="h-10 px-md rounded border border-outline bg-surface font-body text-body-md text-neutral-900">
              <option>Semua Golongan</option>
              <option>Obat Bebas</option>
              <option>Obat Keras</option>
              <option>Psikotropika</option>
              <option>Narkotika</option>
            </select>

            <label class="inline-flex items-center gap-sm"><input type="checkbox"> <span class="font-label text-label-sm">below_min</span></label>

            <select aria-label="is_active" class="h-10 px-md rounded border border-outline bg-surface font-body text-body-md text-neutral-900">
              <option>Semua Status</option>
              <option>Aktif</option>
              <option>Nonaktif</option>
            </select>
          </div>

          <div class="flex items-center gap-sm">
            <div class="inline-flex rounded border border-outline bg-background p-xs gap-xs" role="group" aria-label="Pratinjau status tabel">
              <a role="button" href="#" onclick="return false;" data-table-state="data" class="inline-flex items-center justify-center table-state-btn h-8 px-sm rounded bg-surface text-neutral-900 font-label text-label-sm shadow-[0_1px_2px_rgba(15,23,42,0.06)]">Data</a>
              <a role="button" href="{{ route('dashboard.shell') }}" data-table-state="loading" class="inline-flex items-center justify-center table-state-btn h-8 px-sm rounded text-neutral-600 font-body text-body-sm hover:text-neutral-900">Memuat</a>
              <a role="button" href="{{ route('dashboard.shell') }}" data-table-state="empty" class="inline-flex items-center justify-center table-state-btn h-8 px-sm rounded text-neutral-600 font-body text-body-sm hover:text-neutral-900">Kosong</a>
            </div>
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center gap-xs h-10 px-md rounded border border-outline bg-surface text-neutral-900 font-label text-label-sm hover:bg-background">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">view_column</span>
              <span>Kolom</span>
            </a>
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center gap-xs h-10 px-md rounded border border-outline bg-surface text-neutral-900 font-label text-label-sm hover:bg-background">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span>
              <span>Ekspor</span>
            </a>
          </div>
        </section>

        <!-- Bulk Action Bar (Visible when rows selected) -->
        <section aria-label="Aksi massal" class="bg-primary-soft border border-primary rounded-md px-lg py-md flex items-center justify-between gap-md">
          <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-primary-soft tabular-nums">
            2 obat dipilih
          </span>
          <div class="flex items-center gap-sm">
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center h-9 px-md rounded bg-surface text-neutral-900 border border-outline font-label text-label-sm hover:bg-background">
              Ubah Harga (PUT /product-units/{id}/prices)
            </a>
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center h-9 px-md rounded bg-surface text-on-danger-soft border border-outline font-label text-label-sm hover:bg-danger-soft">
              Nonaktifkan
            </a>
          </div>
        </section>

        <!-- Data Table -->
        <section class="bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
          <div class="overflow-x-auto max-h-[540px] overflow-y-auto">
            <table class="w-full text-left border-collapse">
              <thead class="sticky top-0 z-10 bg-background">
                <tr class="border-b border-outline">
                  <th class="pl-lg pr-sm py-md w-10"><input type="checkbox" aria-label="Pilih semua obat" class="w-4 h-4 rounded-sm border-outline text-primary focus:ring-primary-ring"></th>
                  <th class="px-md py-md font-label text-label-sm text-neutral-600">Kode</th>
                  <th class="px-md py-md font-label text-label-sm text-neutral-600">Nama Obat</th>
                  <th class="px-md py-md font-label text-label-sm text-neutral-600">Golongan</th>
                  <th class="px-md py-md font-label text-label-sm text-neutral-600">Satuan Dasar</th>
                  <th class="px-md py-md font-label text-label-sm text-neutral-600 text-right">Stok Total</th>
                  <th class="px-md py-md font-label text-label-sm text-neutral-600 text-right">Harga Jual</th>
                  <th class="px-md py-md font-label text-label-sm text-neutral-600">Status</th>
                  <th class="pl-sm pr-lg py-md w-10"><span class="sr-only">Aksi</span></th>
                </tr>
              </thead>
              <tbody id="state-data" class="divide-y divide-outline">
                <!-- Row 1 (Selected) -->
                <tr class="bg-primary-soft/50 hover:bg-primary-soft">
                  <td class="pl-lg pr-sm py-md"><input type="checkbox" checked aria-label="Pilih Paracetamol 500mg" class="w-4 h-4 rounded-sm border-outline text-primary focus:ring-primary-ring"></td>
                  <td class="px-md py-md font-body text-body-sm text-neutral-600 tabular-nums">OBT-0014</td>
                  <td class="px-md py-md">
                    <p class="font-label text-label-sm text-neutral-900">Sanmol 500mg Tablet</p>
                    <p class="font-body text-body-sm text-neutral-600">Paracetamol 500 mg</p>
                  </td>
                  <td class="px-md py-md">
                    <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">
                      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span><span>Obat Bebas</span>
                    </span>
                  </td>
                  <td class="px-md py-md font-body text-body-md text-neutral-900">Tablet</td>
                  <td class="px-md py-md text-right font-body text-body-md text-neutral-900 tabular-nums">1.240</td>
                  <td class="px-md py-md text-right font-body text-body-md text-neutral-900 tabular-nums">Rp 1.000</td>
                  <td class="px-md py-md">
                    <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">
                      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span><span>Aktif</span>
                    </span>
                  </td>
                  <td class="pl-sm pr-lg py-md text-right">
                    <a role="button" href="{{ route('dashboard.shell') }}" aria-label="Aksi lainnya" class="w-8 h-8 rounded flex items-center justify-center text-neutral-600 hover:bg-background">
                      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">more_vert</span>
                    </a>
                  </td>
                </tr>

                <!-- Row 2 (Selected, Controlled Purple Badge) -->
                <tr class="bg-primary-soft/50 hover:bg-primary-soft">
                  <td class="pl-lg pr-sm py-md"><input type="checkbox" checked aria-label="Pilih Codeine 10mg" class="w-4 h-4 rounded-sm border-outline text-primary focus:ring-primary-ring"></td>
                  <td class="px-md py-md font-body text-body-sm text-neutral-600 tabular-nums">OBT-0089</td>
                  <td class="px-md py-md">
                    <p class="font-label text-label-sm text-neutral-900">Codipront 10mg Kapsul</p>
                    <p class="font-body text-body-sm text-neutral-600">Codeine Anhydrate 10 mg</p>
                  </td>
                  <td class="px-md py-md">
                    <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-controlled-soft text-on-controlled-soft font-label text-label-sm">
                      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">verified_user</span><span>Narkotika</span>
                    </span>
                  </td>
                  <td class="px-md py-md font-body text-body-md text-neutral-900">Kapsul</td>
                  <td class="px-md py-md text-right">
                    <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-warning-soft text-on-warning-soft font-label text-label-sm tabular-nums">
                      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">warning</span><span>18 (Menipis)</span>
                    </span>
                  </td>
                  <td class="px-md py-md text-right font-body text-body-md text-neutral-900 tabular-nums">Rp 12.500</td>
                  <td class="px-md py-md">
                    <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">
                      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span><span>Aktif</span>
                    </span>
                  </td>
                  <td class="pl-sm pr-lg py-md text-right">
                    <a role="button" href="{{ route('dashboard.shell') }}" aria-label="Aksi lainnya" class="w-8 h-8 rounded flex items-center justify-center text-neutral-600 hover:bg-background">
                      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">more_vert</span>
                    </a>
                  </td>
                </tr>

                <!-- Row 3 (Psikotropika, Out of Stock) -->
                <tr class="hover:bg-background">
                  <td class="pl-lg pr-sm py-md"><input type="checkbox" aria-label="Pilih Alprazolam 0.5mg" class="w-4 h-4 rounded-sm border-outline text-primary focus:ring-primary-ring"></td>
                  <td class="px-md py-md font-body text-body-sm text-neutral-600 tabular-nums">OBT-0112</td>
                  <td class="px-md py-md">
                    <p class="font-label text-label-sm text-neutral-900">Zypraz 0,5mg Tablet</p>
                    <p class="font-body text-body-sm text-neutral-600">Alprazolam 0,5 mg</p>
                  </td>
                  <td class="px-md py-md">
                    <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-controlled-soft text-on-controlled-soft font-label text-label-sm">
                      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">verified_user</span><span>Psikotropika</span>
                    </span>
                  </td>
                  <td class="px-md py-md font-body text-body-md text-neutral-900">Tablet</td>
                  <td class="px-md py-md text-right">
                    <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm tabular-nums">
                      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">error</span><span>0 (Habis)</span>
                    </span>
                  </td>
                  <td class="px-md py-md text-right font-body text-body-md text-neutral-900 tabular-nums">Rp 6.800</td>
                  <td class="px-md py-md">
                    <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">
                      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span><span>Aktif</span>
                    </span>
                  </td>
                  <td class="pl-sm pr-lg py-md text-right">
                    <a role="button" href="{{ route('dashboard.shell') }}" aria-label="Aksi lainnya" class="w-8 h-8 rounded flex items-center justify-center text-neutral-600 hover:bg-background">
                      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">more_vert</span>
                    </a>
                  </td>
                </tr>

                <!-- Row 4 (Obat Keras) -->
                <tr class="hover:bg-background">
                  <td class="pl-lg pr-sm py-md"><input type="checkbox" aria-label="Pilih Amoxicillin 500mg" class="w-4 h-4 rounded-sm border-outline text-primary focus:ring-primary-ring"></td>
                  <td class="px-md py-md font-body text-body-sm text-neutral-600 tabular-nums">OBT-0023</td>
                  <td class="px-md py-md">
                    <p class="font-label text-label-sm text-neutral-900">Amoxsan 500mg Kapsul</p>
                    <p class="font-body text-body-sm text-neutral-600">Amoxicillin Trihydrate 500 mg</p>
                  </td>
                  <td class="px-md py-md">
                    <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-info-soft text-on-info-soft font-label text-label-sm">
                      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">medication</span><span>Obat Keras</span>
                    </span>
                  </td>
                  <td class="px-md py-md font-body text-body-md text-neutral-900">Kapsul</td>
                  <td class="px-md py-md text-right font-body text-body-md text-neutral-900 tabular-nums">480</td>
                  <td class="px-md py-md text-right font-body text-body-md text-neutral-900 tabular-nums">Rp 4.200</td>
                  <td class="px-md py-md">
                    <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">
                      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span><span>Aktif</span>
                    </span>
                  </td>
                  <td class="pl-sm pr-lg py-md text-right">
                    <a role="button" href="{{ route('dashboard.shell') }}" aria-label="Aksi lainnya" class="w-8 h-8 rounded flex items-center justify-center text-neutral-600 hover:bg-background">
                      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">more_vert</span>
                    </a>
                  </td>
                </tr>
              </tbody>

              <!-- Loading Skeleton State (Hidden by default) -->
              <tbody id="state-loading" class="hidden divide-y divide-outline" aria-busy="true" aria-label="Memuat data obat">
                <tr>
                  <td class="pl-lg pr-sm py-md"><div class="w-4 h-4 rounded-sm bg-outline animate-pulse"></div></td>
                  <td class="px-md py-md"><div class="h-4 w-16 rounded bg-outline animate-pulse"></div></td>
                  <td class="px-md py-md"><div class="h-4 w-44 rounded bg-outline animate-pulse mb-xs"></div><div class="h-3 w-28 rounded bg-background animate-pulse"></div></td>
                  <td class="px-md py-md"><div class="h-6 w-24 rounded-full bg-outline animate-pulse"></div></td>
                  <td class="px-md py-md"><div class="h-4 w-14 rounded bg-outline animate-pulse"></div></td>
                  <td class="px-md py-md"><div class="h-4 w-12 rounded bg-outline animate-pulse ml-auto"></div></td>
                  <td class="px-md py-md"><div class="h-4 w-20 rounded bg-outline animate-pulse ml-auto"></div></td>
                  <td class="px-md py-md"><div class="h-6 w-16 rounded-full bg-outline animate-pulse"></div></td>
                  <td class="pl-sm pr-lg py-md"></td>
                </tr>
                <tr>
                  <td class="pl-lg pr-sm py-md"><div class="w-4 h-4 rounded-sm bg-outline animate-pulse"></div></td>
                  <td class="px-md py-md"><div class="h-4 w-16 rounded bg-outline animate-pulse"></div></td>
                  <td class="px-md py-md"><div class="h-4 w-40 rounded bg-outline animate-pulse mb-xs"></div><div class="h-3 w-24 rounded bg-background animate-pulse"></div></td>
                  <td class="px-md py-md"><div class="h-6 w-24 rounded-full bg-outline animate-pulse"></div></td>
                  <td class="px-md py-md"><div class="h-4 w-14 rounded bg-outline animate-pulse"></div></td>
                  <td class="px-md py-md"><div class="h-4 w-12 rounded bg-outline animate-pulse ml-auto"></div></td>
                  <td class="px-md py-md"><div class="h-4 w-20 rounded bg-outline animate-pulse ml-auto"></div></td>
                  <td class="px-md py-md"><div class="h-6 w-16 rounded-full bg-outline animate-pulse"></div></td>
                  <td class="pl-sm pr-lg py-md"></td>
                </tr>
                <tr>
                  <td class="pl-lg pr-sm py-md"><div class="w-4 h-4 rounded-sm bg-outline animate-pulse"></div></td>
                  <td class="px-md py-md"><div class="h-4 w-16 rounded bg-outline animate-pulse"></div></td>
                  <td class="px-md py-md"><div class="h-4 w-48 rounded bg-outline animate-pulse mb-xs"></div><div class="h-3 w-32 rounded bg-background animate-pulse"></div></td>
                  <td class="px-md py-md"><div class="h-6 w-24 rounded-full bg-outline animate-pulse"></div></td>
                  <td class="px-md py-md"><div class="h-4 w-14 rounded bg-outline animate-pulse"></div></td>
                  <td class="px-md py-md"><div class="h-4 w-12 rounded bg-outline animate-pulse ml-auto"></div></td>
                  <td class="px-md py-md"><div class="h-4 w-20 rounded bg-outline animate-pulse ml-auto"></div></td>
                  <td class="px-md py-md"><div class="h-6 w-16 rounded-full bg-outline animate-pulse"></div></td>
                  <td class="pl-sm pr-lg py-md"></td>
                </tr>
              </tbody>

              <!-- Empty State (Hidden by default) -->
              <tbody id="state-empty" class="hidden">
                <tr>
                  <td colspan="9" class="px-xl py-3xl text-center">
                    <div class="max-w-sm mx-auto flex flex-col items-center gap-md">
                      <div class="w-12 h-12 rounded-full bg-primary-soft text-on-primary-soft flex items-center justify-center">
                        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">medication</span>
                      </div>
                      <p class="font-body text-body-md text-neutral-600">Belum ada data. Tambahkan obat pertama Anda.</p>
                      <a role="button" href="{{ route('master.produk-baru') }}" class="inline-flex items-center gap-sm h-10 px-lg rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                        <span>Tambah Obat</span>
                      </a>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination Bar -->
          <footer class="px-xl py-md border-t border-outline flex flex-wrap items-center justify-between gap-md">
            <span class="font-body text-body-sm text-neutral-600 tabular-nums">Menampilkan 1–25 dari 1.248 obat</span>
            <div class="flex items-center gap-md">
              <select aria-label="Baris per halaman" class="h-9 px-sm rounded border border-outline bg-surface font-body text-body-sm text-neutral-900">
                <option selected>25 / halaman</option>
                <option>50 / halaman</option>
                <option>100 / halaman</option>
              </select>
              <div class="flex items-center gap-xs">
                <a role="button" href="{{ route('dashboard.shell') }}" disabled class="inline-flex items-center justify-center h-9 px-md rounded border border-outline bg-background text-neutral-600 font-label text-label-sm cursor-not-allowed">Sebelumnya</a>
                <a role="button" href="{{ route('dashboard.shell') }}" class="inline-flex items-center justify-center h-9 px-md rounded border border-outline bg-surface text-neutral-900 font-label text-label-sm hover:bg-background">Berikutnya</a>
              </div>
            </div>
          </footer>
        </section>
    <section class="mt-xl border rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-xs">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET /products</strong></p><p class="font-body text-body-sm text-neutral-600 mt-sm">Filter: q, product_category_id, product_group_id, is_active, below_min. Product: code, name, generic_name, product_category_id, product_group_id, base_unit_id, product_type, rack_location, min_stock_base, is_taxable, is_active; units[] (unit_id, conversion_to_base, barcode, is_default_sale, is_default_purchase, prices[]: price_level_id, price).</p><p class="font-body text-body-sm text-neutral-600 mt-sm">Field kontrak v1 — GET /products: q, product_category_id, product_group_id, is_active, below_min. Product: code, name, generic_name, base_unit_id, product_type, rack_location, min_stock_base, is_taxable, is_active. PUT /product-units/{id}/prices: prices[].</p></section>
@endsection

@push('scripts')
    <script>
document.querySelectorAll('.table-state-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const target = btn.getAttribute('data-table-state');
        document.querySelectorAll('.table-state-btn').forEach(function (b) {
          b.className = 'table-state-btn h-8 px-sm rounded text-neutral-600 font-body text-body-sm hover:text-neutral-900';
        });
        btn.className = 'table-state-btn h-8 px-sm rounded bg-surface text-neutral-900 font-label text-label-sm shadow-[0_1px_2px_rgba(15,23,42,0.06)]';
        ['data', 'loading', 'empty'].forEach(function (s) {
          const el = document.getElementById('state-' + s);
          if (el) el.classList.toggle('hidden', s !== target);
        });
      });
    });
    </script>
@endpush
