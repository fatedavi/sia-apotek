@extends('layouts.app')

@section('title', 'Data Obat')

@section('content')
{{-- Halaman Master Data Obat — terhubung ke API v1 (/products, /product-categories, /product-groups, /units); referensi visual: Mockup/data-obat.html. --}}
    
        <!-- Page Header -->
        <div class="flex flex-wrap items-end justify-between gap-4">
          <div class="flex flex-col gap-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
              <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a>
              <span aria-hidden="true">/</span>
              <a href="#" onclick="return false;" class="hover:text-primary-dark">Master Data</a>
              <span aria-hidden="true">/</span>
              <span class="text-neutral-900 font-medium">Data Obat</span>
            </nav>
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Data Obat</h1>
          </div>

          <div class="flex items-center gap-3">
            <a role="button" href="{{ route('master.produk-import') }}" class="inline-flex items-center gap-2 h-10 px-4 rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">upload_file</span>
              <span data-design-text-token="label-lg">Import Excel</span>
            </a>
            <a role="button" href="{{ route('master.produk-baru') }}" class="inline-flex items-center gap-2 h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
              <span data-design-text-token="label-lg">Tambah Obat</span>
            </a>
          </div>
        </div>

        <!-- Filter Bar -->
        <section class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-wrap items-center justify-between gap-3">
          <div class="flex flex-wrap items-center gap-3 flex-1">
            <div class="relative flex items-center w-full sm:w-64">
              <span class="material-symbols-outlined text-[18px] text-neutral-400 absolute left-3 pointer-events-none" aria-hidden="true">search</span>
              <input type="search" id="filter-q" placeholder="Cari kode atau nama obat..." class="w-full h-10 pl-11 pr-3 rounded border border-outline bg-surface font-body text-body-md text-neutral-900 placeholder:text-neutral-400 focus:border-primary focus:ring-2 focus:ring-primary-ring focus:outline-none">
            </div>

            <select id="filter-category" aria-label="product_category_id" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md text-neutral-900">
              <option value="">Semua Kategori</option>
            </select>

            <select id="filter-group" aria-label="product_group_id" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md text-neutral-900">
              <option value="">Semua Golongan</option>
            </select>

            <label class="inline-flex items-center gap-2"><input type="checkbox" id="filter-below-min"> <span class="font-label text-label-sm">below_min</span></label>

            <select id="filter-active" aria-label="is_active" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md text-neutral-900">
              <option value="">Semua Status</option>
              <option value="1">Aktif</option>
              <option value="0">Nonaktif</option>
              <input id="ui--product_search" name="product_search" type="search" placeholder="Cari kode atau nama obat..." class="w-full h-10 pl-11 pr-3 rounded border border-outline bg-surface font-body text-body-md text-neutral-900 placeholder:text-neutral-400 focus:border-primary focus:ring-2 focus:ring-primary-ring focus:outline-none">
            </div>

            <select id="products--product_category_id" name="product_category_id" aria-label="product_category_id" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md text-neutral-900">
              <option>Semua Kategori</option>
              <option>Analgesik</option>
              <option>Antibiotik</option>
              <option>Vitamin &amp; Suplemen</option>
            </select>

            <select id="products--product_group_id" name="product_group_id" aria-label="product_group_id" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md text-neutral-900">
              <option>Semua Golongan</option>
              <option>Obat Bebas</option>
              <option>Obat Keras</option>
              <option>Psikotropika</option>
              <option>Narkotika</option>
            </select>

            <label class="inline-flex items-center gap-2"><input id="ui--below_min" name="below_min" type="checkbox"> <span class="font-label text-label-sm">below_min</span></label>

            <select id="products--is_active" name="is_active" aria-label="is_active" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md text-neutral-900">
              <option>Semua Status</option>
              <option>Aktif</option>
              <option>Nonaktif</option>
            </select>
          </div>

          <div class="flex items-center gap-2">
            <div class="inline-flex rounded border border-outline bg-background p-1 gap-1" role="group" aria-label="Pratinjau status tabel">
              <a role="button" href="#" onclick="return false;" data-table-state="data" aria-pressed="true" class="inline-flex items-center justify-center table-state-btn h-8 px-2 rounded bg-surface text-neutral-900 font-label text-label-sm shadow-[0_1px_2px_rgba(15,23,42,0.06)]">Data</a>
              <a role="button" href="#" onclick="return false;" data-table-state="loading" aria-pressed="false" class="inline-flex items-center justify-center table-state-btn h-8 px-2 rounded text-neutral-600 font-body text-body-sm hover:text-neutral-900">Memuat</a>
              <a role="button" href="#" onclick="return false;" data-table-state="empty" aria-pressed="false" class="inline-flex items-center justify-center table-state-btn h-8 px-2 rounded text-neutral-600 font-body text-body-sm hover:text-neutral-900">Kosong</a>
            </div>
            <div class="relative">
              <a role="button" href="#" onclick="return false;" id="toggle-kolom-btn" aria-expanded="false" aria-controls="kolom-panel" class="inline-flex items-center gap-1 h-10 px-3 rounded border border-outline bg-surface text-neutral-900 font-label text-label-sm hover:bg-background">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">view_column</span>
                <span>Kolom</span>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
              </a>
              <div id="kolom-panel" class="hidden absolute right-0 top-full z-20 mt-2 w-56 rounded-md border border-outline bg-surface p-3 shadow-[0_10px_30px_rgba(15,23,42,0.12)]">
                <p class="font-label text-label-sm text-neutral-900 pb-2">Pilih kolom</p>
                <label class="flex items-center gap-2 py-1 font-body text-body-sm text-neutral-900 cursor-pointer"><input id="ui--column_code" name="column_code" type="checkbox" class="kolom-toggle w-4 h-4 rounded-sm border-outline text-primary focus:ring-primary-ring" data-col="2" checked> Kode</label>
                <label class="flex items-center gap-2 py-1 font-body text-body-sm text-neutral-900 cursor-pointer"><input id="ui--column_name" name="column_name" type="checkbox" class="kolom-toggle w-4 h-4 rounded-sm border-outline text-primary focus:ring-primary-ring" data-col="3" checked> Nama Obat</label>
                <label class="flex items-center gap-2 py-1 font-body text-body-sm text-neutral-900 cursor-pointer"><input id="ui--column_group" name="column_group" type="checkbox" class="kolom-toggle w-4 h-4 rounded-sm border-outline text-primary focus:ring-primary-ring" data-col="4" checked> Golongan</label>
                <label class="flex items-center gap-2 py-1 font-body text-body-sm text-neutral-900 cursor-pointer"><input id="ui--column_base_unit" name="column_base_unit" type="checkbox" class="kolom-toggle w-4 h-4 rounded-sm border-outline text-primary focus:ring-primary-ring" data-col="5" checked> Satuan Dasar</label>
                <label class="flex items-center gap-2 py-1 font-body text-body-sm text-neutral-900 cursor-pointer"><input id="ui--column_stock_total" name="column_stock_total" type="checkbox" class="kolom-toggle w-4 h-4 rounded-sm border-outline text-primary focus:ring-primary-ring" data-col="6" checked> Stok Total</label>
                <label class="flex items-center gap-2 py-1 font-body text-body-sm text-neutral-900 cursor-pointer"><input id="ui--column_price" name="column_price" type="checkbox" class="kolom-toggle w-4 h-4 rounded-sm border-outline text-primary focus:ring-primary-ring" data-col="7" checked> Harga Jual</label>
                <label class="flex items-center gap-2 py-1 font-body text-body-sm text-neutral-900 cursor-pointer"><input id="ui--column_status" name="column_status" type="checkbox" class="kolom-toggle w-4 h-4 rounded-sm border-outline text-primary focus:ring-primary-ring" data-col="8" checked> Status</label>
              </div>
            </div>
            <button type="button" id="export-products" class="inline-flex items-center gap-1 h-10 px-3 rounded border border-outline bg-surface text-neutral-900 font-label text-label-sm hover:bg-background">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span>
              <span>Ekspor</span>
            </button>
          </div>
        </section>

        <!-- Bulk Action Bar (Visible when rows selected) -->
        <section aria-label="Aksi massal" class="bg-primary-soft border border-primary rounded-md px-4 py-3 flex items-center justify-between gap-3">
          <span id="bulk-count" data-design-text-token="label-lg" class="font-label text-label-lg text-on-primary-soft tabular-nums">
            0 obat dipilih
          </span>
          <div class="flex items-center gap-2">
            <button type="button" id="bulk-edit-price" class="inline-flex items-center justify-center h-9 px-3 rounded bg-surface text-neutral-900 border border-outline font-label text-label-sm hover:bg-background">
              Ubah Harga (PUT /product-units/{id}/prices)
            </button>
            <button type="button" id="bulk-deactivate" class="inline-flex items-center justify-center h-9 px-3 rounded bg-surface text-on-danger-soft border border-outline font-label text-label-sm hover:bg-danger-soft">
              Nonaktifkan
            </button>
          </div>
        </section>

        <!-- Data Table -->
        <section class="bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
          <div class="overflow-x-auto max-h-[540px] overflow-y-auto">
            <table id="products-table" class="w-full text-left border-collapse">
              <thead class="sticky top-0 z-10 bg-background">
                <tr class="border-b border-outline">
                  <th class="pl-4 pr-2 py-3 w-10"><input name="row_select" type="checkbox" id="products-select-all" aria-label="Pilih semua obat" class="w-4 h-4 rounded-sm border-outline text-primary focus:ring-primary-ring"></th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600">Kode</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600">Nama Obat</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600">Golongan</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600">Satuan Dasar</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600 text-right">Stok Total</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600 text-right">Harga Jual</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600">Status</th>
                  <th class="pl-2 pr-4 py-3 w-10"><span class="sr-only">Aksi</span></th>
                </tr>
              </thead>
              <tbody id="state-data" class="divide-y divide-outline"></tbody>
              <tbody id="state-data" class="divide-y divide-outline">
                <!-- Row 1 (Selected) -->
                <tr class="bg-primary-soft/50 hover:bg-primary-soft">
                  <td class="pl-4 pr-2 py-3"><input id="ui--row_select--r2" name="row_select" type="checkbox" checked aria-label="Pilih Paracetamol 500mg" class="row-select w-4 h-4 rounded-sm border-outline text-primary focus:ring-primary-ring"></td>
                  <td class="px-3 py-3 font-body text-body-sm text-neutral-600 tabular-nums">OBT-0014</td>
                  <td class="px-3 py-3">
                    <p class="font-label text-label-sm text-neutral-900">Sanmol 500mg Tablet</p>
                    <p class="font-body text-body-sm text-neutral-600">Paracetamol 500 mg</p>
                  </td>
                  <td class="px-3 py-3">
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">
                      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span><span>Obat Bebas</span>
                    </span>
                  </td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900">Tablet</td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-neutral-900 tabular-nums">1.240</td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-neutral-900 tabular-nums">Rp 1.000</td>
                  <td class="px-3 py-3">
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">
                      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span><span>Aktif</span>
                    </span>
                  </td>
                  <td class="pl-2 pr-4 py-3 text-right">
                    <a role="button" href="{{ route('dashboard.shell') }}" aria-label="Aksi lainnya" class="w-8 h-8 rounded flex items-center justify-center text-neutral-600 hover:bg-background">
                      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">more_vert</span>
                    </a>
                  </td>
                </tr>

                <!-- Row 2 (Selected, Controlled Purple Badge) -->
                <tr class="bg-primary-soft/50 hover:bg-primary-soft">
                  <td class="pl-4 pr-2 py-3"><input id="ui--row_select--r3" name="row_select" type="checkbox" checked aria-label="Pilih Codeine 10mg" class="row-select w-4 h-4 rounded-sm border-outline text-primary focus:ring-primary-ring"></td>
                  <td class="px-3 py-3 font-body text-body-sm text-neutral-600 tabular-nums">OBT-0089</td>
                  <td class="px-3 py-3">
                    <p class="font-label text-label-sm text-neutral-900">Codipront 10mg Kapsul</p>
                    <p class="font-body text-body-sm text-neutral-600">Codeine Anhydrate 10 mg</p>
                  </td>
                  <td class="px-3 py-3">
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-controlled-soft text-on-controlled-soft font-label text-label-sm">
                      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">verified_user</span><span>Narkotika</span>
                    </span>
                  </td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900">Kapsul</td>
                  <td class="px-3 py-3 text-right">
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-warning-soft text-on-warning-soft font-label text-label-sm tabular-nums">
                      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">warning</span><span>18 (Menipis)</span>
                    </span>
                  </td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-neutral-900 tabular-nums">Rp 12.500</td>
                  <td class="px-3 py-3">
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">
                      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span><span>Aktif</span>
                    </span>
                  </td>
                  <td class="pl-2 pr-4 py-3 text-right">
                    <a role="button" href="{{ route('dashboard.shell') }}" aria-label="Aksi lainnya" class="w-8 h-8 rounded flex items-center justify-center text-neutral-600 hover:bg-background">
                      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">more_vert</span>
                    </a>
                  </td>
                </tr>

                <!-- Row 3 (Psikotropika, Out of Stock) -->
                <tr class="hover:bg-background">
                  <td class="pl-4 pr-2 py-3"><input id="ui--row_select--r4" name="row_select" type="checkbox" aria-label="Pilih Alprazolam 0.5mg" class="row-select w-4 h-4 rounded-sm border-outline text-primary focus:ring-primary-ring"></td>
                  <td class="px-3 py-3 font-body text-body-sm text-neutral-600 tabular-nums">OBT-0112</td>
                  <td class="px-3 py-3">
                    <p class="font-label text-label-sm text-neutral-900">Zypraz 0,5mg Tablet</p>
                    <p class="font-body text-body-sm text-neutral-600">Alprazolam 0,5 mg</p>
                  </td>
                  <td class="px-3 py-3">
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-controlled-soft text-on-controlled-soft font-label text-label-sm">
                      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">verified_user</span><span>Psikotropika</span>
                    </span>
                  </td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900">Tablet</td>
                  <td class="px-3 py-3 text-right">
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm tabular-nums">
                      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">error</span><span>0 (Habis)</span>
                    </span>
                  </td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-neutral-900 tabular-nums">Rp 6.800</td>
                  <td class="px-3 py-3">
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">
                      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span><span>Aktif</span>
                    </span>
                  </td>
                  <td class="pl-2 pr-4 py-3 text-right">
                    <a role="button" href="{{ route('dashboard.shell') }}" aria-label="Aksi lainnya" class="w-8 h-8 rounded flex items-center justify-center text-neutral-600 hover:bg-background">
                      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">more_vert</span>
                    </a>
                  </td>
                </tr>

                <!-- Row 4 (Obat Keras) -->
                <tr class="hover:bg-background">
                  <td class="pl-4 pr-2 py-3"><input id="ui--row_select--r5" name="row_select" type="checkbox" aria-label="Pilih Amoxicillin 500mg" class="row-select w-4 h-4 rounded-sm border-outline text-primary focus:ring-primary-ring"></td>
                  <td class="px-3 py-3 font-body text-body-sm text-neutral-600 tabular-nums">OBT-0023</td>
                  <td class="px-3 py-3">
                    <p class="font-label text-label-sm text-neutral-900">Amoxsan 500mg Kapsul</p>
                    <p class="font-body text-body-sm text-neutral-600">Amoxicillin Trihydrate 500 mg</p>
                  </td>
                  <td class="px-3 py-3">
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-info-soft text-on-info-soft font-label text-label-sm">
                      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">medication</span><span>Obat Keras</span>
                    </span>
                  </td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900">Kapsul</td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-neutral-900 tabular-nums">480</td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-neutral-900 tabular-nums">Rp 4.200</td>
                  <td class="px-3 py-3">
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">
                      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span><span>Aktif</span>
                    </span>
                  </td>
                  <td class="pl-2 pr-4 py-3 text-right">
                    <a role="button" href="{{ route('dashboard.shell') }}" aria-label="Aksi lainnya" class="w-8 h-8 rounded flex items-center justify-center text-neutral-600 hover:bg-background">
                      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">more_vert</span>
                    </a>
                  </td>
                </tr>
              </tbody>

              <!-- Loading Skeleton State (Hidden by default) -->
              <tbody id="state-loading" class="hidden divide-y divide-outline" aria-busy="true" aria-label="Memuat data obat">
                <tr>
                  <td class="pl-4 pr-2 py-3"><div class="w-4 h-4 rounded-sm bg-outline animate-pulse"></div></td>
                  <td class="px-3 py-3"><div class="h-4 w-16 rounded bg-outline animate-pulse"></div></td>
                  <td class="px-3 py-3"><div class="h-4 w-44 rounded bg-outline animate-pulse mb-1"></div><div class="h-3 w-28 rounded bg-background animate-pulse"></div></td>
                  <td class="px-3 py-3"><div class="h-6 w-24 rounded-full bg-outline animate-pulse"></div></td>
                  <td class="px-3 py-3"><div class="h-4 w-14 rounded bg-outline animate-pulse"></div></td>
                  <td class="px-3 py-3"><div class="h-4 w-12 rounded bg-outline animate-pulse ml-auto"></div></td>
                  <td class="px-3 py-3"><div class="h-4 w-20 rounded bg-outline animate-pulse ml-auto"></div></td>
                  <td class="px-3 py-3"><div class="h-6 w-16 rounded-full bg-outline animate-pulse"></div></td>
                  <td class="pl-2 pr-4 py-3"></td>
                </tr>
                <tr>
                  <td class="pl-4 pr-2 py-3"><div class="w-4 h-4 rounded-sm bg-outline animate-pulse"></div></td>
                  <td class="px-3 py-3"><div class="h-4 w-16 rounded bg-outline animate-pulse"></div></td>
                  <td class="px-3 py-3"><div class="h-4 w-40 rounded bg-outline animate-pulse mb-1"></div><div class="h-3 w-24 rounded bg-background animate-pulse"></div></td>
                  <td class="px-3 py-3"><div class="h-6 w-24 rounded-full bg-outline animate-pulse"></div></td>
                  <td class="px-3 py-3"><div class="h-4 w-14 rounded bg-outline animate-pulse"></div></td>
                  <td class="px-3 py-3"><div class="h-4 w-12 rounded bg-outline animate-pulse ml-auto"></div></td>
                  <td class="px-3 py-3"><div class="h-4 w-20 rounded bg-outline animate-pulse ml-auto"></div></td>
                  <td class="px-3 py-3"><div class="h-6 w-16 rounded-full bg-outline animate-pulse"></div></td>
                  <td class="pl-2 pr-4 py-3"></td>
                </tr>
                <tr>
                  <td class="pl-4 pr-2 py-3"><div class="w-4 h-4 rounded-sm bg-outline animate-pulse"></div></td>
                  <td class="px-3 py-3"><div class="h-4 w-16 rounded bg-outline animate-pulse"></div></td>
                  <td class="px-3 py-3"><div class="h-4 w-48 rounded bg-outline animate-pulse mb-1"></div><div class="h-3 w-32 rounded bg-background animate-pulse"></div></td>
                  <td class="px-3 py-3"><div class="h-6 w-24 rounded-full bg-outline animate-pulse"></div></td>
                  <td class="px-3 py-3"><div class="h-4 w-14 rounded bg-outline animate-pulse"></div></td>
                  <td class="px-3 py-3"><div class="h-4 w-12 rounded bg-outline animate-pulse ml-auto"></div></td>
                  <td class="px-3 py-3"><div class="h-4 w-20 rounded bg-outline animate-pulse ml-auto"></div></td>
                  <td class="px-3 py-3"><div class="h-6 w-16 rounded-full bg-outline animate-pulse"></div></td>
                  <td class="pl-2 pr-4 py-3"></td>
                </tr>
              </tbody>

              <!-- Empty State (Hidden by default) -->
              <tbody id="state-empty" class="hidden">
                <tr>
                  <td colspan="9" class="px-6 py-12 text-center">
                    <div class="max-w-sm mx-auto flex flex-col items-center gap-3">
                      <div class="w-12 h-12 rounded-full bg-primary-soft text-on-primary-soft flex items-center justify-center">
                        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">medication</span>
                      </div>
                      <p class="font-body text-body-md text-neutral-600">Belum ada data. Tambahkan obat pertama Anda.</p>
                      <a role="button" href="{{ route('master.produk-baru') }}" class="inline-flex items-center gap-2 h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">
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
          <footer class="px-6 py-3 border-t border-outline flex flex-wrap items-center justify-between gap-3">
            <span id="pagination-info" class="font-body text-body-sm text-neutral-600 tabular-nums">Memuat data...</span>
            <div class="flex items-center gap-3">
              <select id="per-page" aria-label="Baris per halaman" class="h-9 px-2 rounded border border-outline bg-surface font-body text-body-sm text-neutral-900">
                <option value="25" selected>25 / halaman</option>
                <option value="50">50 / halaman</option>
                <option value="100">100 / halaman</option>
              <select id="ui--per_page" name="per_page" aria-label="Baris per halaman" class="h-9 px-2 rounded border border-outline bg-surface font-body text-body-sm text-neutral-900">
                <option selected>25 / halaman</option>
                <option>50 / halaman</option>
                <option>100 / halaman</option>
              </select>
              <div class="flex items-center gap-1">
                <button type="button" id="prev-page" disabled class="inline-flex items-center justify-center h-9 px-3 rounded border border-outline bg-background text-neutral-600 font-label text-label-sm cursor-not-allowed">Sebelumnya</button>
                <button type="button" id="next-page" disabled class="inline-flex items-center justify-center h-9 px-3 rounded border border-outline bg-surface text-neutral-900 font-label text-label-sm hover:bg-background">Berikutnya</button>
              </div>
            </div>
          </footer>
        </section>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET /products</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Cari kode atau nama obat...</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_search</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.product_search</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Semua Kategori</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_category_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.product_category_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Semua Golongan</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_group_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.product_group_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">below_min</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">below_min</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.below_min</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Semua Status</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">is_active</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.is_active</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">column_code</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">column_code</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.column_code</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">column_name</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">column_name</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.column_name</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">column_group</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">column_group</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.column_group</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">column_base_unit</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">column_base_unit</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.column_base_unit</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">column_stock_total</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">column_stock_total</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.column_stock_total</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">column_price</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">column_price</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.column_price</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">column_status</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">column_status</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.column_status</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Pilih semua obat</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">row_select</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.row_select</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">25 / halaman</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">per_page</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.per_page</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">Filter: q, product_category_id, product_group_id, is_active, below_min. Product: code, name, generic_name, product_category_id, product_group_id, base_unit_id, product_type, rack_location, min_stock_base, is_taxable, is_active; units[] (unit_id, conversion_to_base, barcode, is_default_sale, is_default_purchase, prices[]: price_level_id, price).</p><p class="font-body text-body-sm text-neutral-600 mt-2">Field kontrak v1 — GET /products: q, product_category_id, product_group_id, is_active, below_min. Product: code, name, generic_name, base_unit_id, product_type, rack_location, min_stock_base, is_taxable, is_active. PUT /product-units/{id}/prices: prices[].</p></section>
@endsection

@push('scripts')
    <script>
(function () {
      if (!window.SIA || !SIA.requireAuth()) return;

      var activeStateClass = 'inline-flex items-center justify-center table-state-btn h-8 px-2 rounded bg-surface text-neutral-900 font-label text-label-sm shadow-[0_1px_2px_rgba(15,23,42,0.06)]';
      var idleStateClass = 'inline-flex items-center justify-center table-state-btn h-8 px-2 rounded text-neutral-600 font-body text-body-sm hover:text-neutral-900';
      var state = { page: 1, perPage: 25, products: [], categories: [], groups: [], units: [], meta: null };
      var els = {
        q: document.getElementById('filter-q'),
        category: document.getElementById('filter-category'),
        group: document.getElementById('filter-group'),
        belowMin: document.getElementById('filter-below-min'),
        active: document.getElementById('filter-active'),
        tbody: document.getElementById('state-data'),
        bulkCount: document.getElementById('bulk-count'),
        info: document.getElementById('pagination-info'),
        perPage: document.getElementById('per-page'),
        prev: document.getElementById('prev-page'),
        next: document.getElementById('next-page'),
        selectAll: document.getElementById('products-select-all'),
      };

      function setState(target) {
        document.querySelectorAll('.table-state-btn').forEach(function (btn) {
          var active = btn.getAttribute('data-table-state') === target;
          btn.className = active ? activeStateClass : idleStateClass;
          btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
        ['data', 'loading', 'empty'].forEach(function (s) {
          var el = document.getElementById('state-' + s);
          if (el) el.classList.toggle('hidden', s !== target);
        });
      }

      function setLoading() { setState('loading'); }

      function rupiah(value) {
        var num = Number(value || 0);
        return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(num);
      }

      function number(value) {
        return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Number(value || 0));
      }

      function groupName(id) {
        var g = state.groups.find(function (x) { return x.id === id; });
        return g ? g.name : '-';
      }

      function unitName(id) {
        var u = state.units.find(function (x) { return x.id === id; });
        return u ? u.name : '-';
      }

      function controlledGroup(id) {
        var g = state.groups.find(function (x) { return x.id === id; });
        return g && ['narcotic', 'psychotropic', 'precursor'].includes(g.regulation_class);
      }

      function fillSelect(el, items, placeholder, selected) {
        if (!el) return;
        var html = '<option value="">' + SIA.escapeHtml(placeholder) + '</option>';
        items.forEach(function (item) {
          html += '<option value="' + SIA.escapeHtml(item.id) + '"' + (String(selected) === String(item.id) ? ' selected' : '') + '>'
            + SIA.escapeHtml(item.name) + '</option>';
        });
        el.innerHTML = html;
      }

      async function loadLookups() {
        var results = await Promise.allSettled([
          SIA.api('/product-categories?per_page=100'),
          SIA.api('/product-groups?per_page=100'),
          SIA.api('/units?per_page=100'),
        ]);
        state.categories = results[0].status === 'fulfilled' ? (results[0].value.data || []) : [];
        state.groups = results[1].status === 'fulfilled' ? (results[1].value.data || []) : [];
        state.units = results[2].status === 'fulfilled' ? (results[2].value.data || []) : [];
        fillSelect(els.category, state.categories, 'Semua Kategori', els.category.value);
        fillSelect(els.group, state.groups, 'Semua Golongan', els.group.value);
      }

      function rowHtml(product) {
        var controlled = controlledGroup(product.product_group_id);
        var badgeClass = controlled ? 'bg-controlled-soft text-on-controlled-soft' : 'bg-success-soft text-on-success-soft';
        var activeClass = product.is_active ? 'bg-success-soft text-on-success-soft' : 'bg-warning-soft text-on-warning-soft';
        var statusText = product.is_active ? 'Aktif' : 'Nonaktif';
        var price = product.default_selling_price !== null && product.default_selling_price !== undefined
          ? rupiah(product.default_selling_price) : '-';
        var editUrl = '{{ route("master.produk-baru") }}?id=' + encodeURIComponent(product.id);
        return '<tr class="hover:bg-background" data-product-id="' + SIA.escapeHtml(product.id) + '">'
          + '<td class="pl-4 pr-2 py-3"><input type="checkbox" data-id="' + SIA.escapeHtml(product.id) + '" aria-label="Pilih ' + SIA.escapeHtml(product.name) + '" class="row-select w-4 h-4 rounded-sm border-outline text-primary focus:ring-primary-ring"></td>'
          + '<td class="px-3 py-3 font-body text-body-sm text-neutral-600 tabular-nums">' + SIA.escapeHtml(product.code) + '</td>'
          + '<td class="px-3 py-3"><p class="font-label text-label-sm text-neutral-900">' + SIA.escapeHtml(product.name) + '</p>'
          + '<p class="font-body text-body-sm text-neutral-600">' + SIA.escapeHtml(product.generic_name || '') + '</p></td>'
          + '<td class="px-3 py-3"><span class="inline-flex items-center gap-1 px-3 py-1 rounded-full ' + badgeClass + ' font-label text-label-sm">'
          + '<span class="material-symbols-outlined text-[14px]" aria-hidden="true">' + (controlled ? 'warning' : 'check_circle') + '</span>'
          + '<span>' + SIA.escapeHtml(groupName(product.product_group_id)) + '</span></span></td>'
          + '<td class="px-3 py-3 font-body text-body-md text-neutral-900">' + SIA.escapeHtml(unitName(product.base_unit_id)) + '</td>'
          + '<td class="px-3 py-3 text-right font-body text-body-md text-neutral-900 tabular-nums">' + number(product.stock_total_base) + '</td>'
          + '<td class="px-3 py-3 text-right font-body text-body-md text-neutral-900 tabular-nums">' + price + '</td>'
          + '<td class="px-3 py-3"><span class="inline-flex items-center gap-1 px-3 py-1 rounded-full ' + activeClass + ' font-label text-label-sm">'
          + '<span>' + statusText + '</span></span></td>'
          + '<td class="pl-2 pr-4 py-3 text-right whitespace-nowrap">'
          + '<a role="button" href="' + editUrl + '" aria-label="Ubah ' + SIA.escapeHtml(product.name) + '" class="w-8 h-8 inline-flex items-center justify-center rounded text-neutral-600 hover:bg-background"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span></a>'
          + '<button type="button" data-delete="' + SIA.escapeHtml(product.id) + '" aria-label="Hapus ' + SIA.escapeHtml(product.name) + '" class="w-8 h-8 inline-flex items-center justify-center rounded text-neutral-600 hover:bg-danger-soft hover:text-on-danger-soft"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span></button>'
          + '</td></tr>';
      }

      function syncRowHighlight(checkbox) {
        var row = checkbox.closest('tr');
        if (!row) return;
        if (checkbox.checked) {
          row.classList.remove('hover:bg-background');
          row.classList.add('bg-primary-soft/50', 'hover:bg-primary-soft');
        } else {
          row.classList.remove('bg-primary-soft/50', 'hover:bg-primary-soft');
          row.classList.add('hover:bg-background');
        }
      }

      function rowCheckboxes() { return Array.prototype.slice.call(els.tbody.querySelectorAll('.row-select')); }

      function syncBulkCount() {
        if (!els.bulkCount) return;
        var checked = rowCheckboxes().filter(function (box) { return box.checked; });
        els.bulkCount.textContent = checked.length + ' obat dipilih';
        if (els.selectAll) els.selectAll.checked = checked.length > 0 && checked.length === rowCheckboxes().length;
      }

      function bindRows() {
        rowCheckboxes().forEach(function (checkbox) {
          checkbox.addEventListener('change', function () { syncRowHighlight(checkbox); syncBulkCount(); });
          syncRowHighlight(checkbox);
        });
        els.tbody.querySelectorAll('[data-delete]').forEach(function (btn) {
          btn.addEventListener('click', function () { removeProduct(Number(btn.getAttribute('data-delete'))); });
        });
        syncBulkCount();
      }

      function selectedIds() {
        return rowCheckboxes().filter(function (box) { return box.checked; }).map(function (box) { return Number(box.getAttribute('data-id')); });
      }

      function updatePagination(meta) {
        state.meta = meta;
        if (!meta) { els.info.textContent = ''; return; }
        var start = meta.from || 0;
        var end = meta.to || 0;
        els.info.textContent = 'Menampilkan ' + start + '–' + end + ' dari ' + meta.total + ' obat';
        els.prev.disabled = meta.current_page <= 1;
        els.prev.className = els.prev.disabled
          ? 'inline-flex items-center justify-center h-9 px-3 rounded border border-outline bg-background text-neutral-600 font-label text-label-sm cursor-not-allowed'
          : 'inline-flex items-center justify-center h-9 px-3 rounded border border-outline bg-surface text-neutral-900 font-label text-label-sm hover:bg-background';
        els.next.disabled = meta.current_page >= meta.last_page;
        els.next.className = els.next.disabled
          ? 'inline-flex items-center justify-center h-9 px-3 rounded border border-outline bg-background text-neutral-600 font-label text-label-sm cursor-not-allowed'
          : 'inline-flex items-center justify-center h-9 px-3 rounded border border-outline bg-surface text-neutral-900 font-label text-label-sm hover:bg-background';
      }

      async function loadProducts() {
        setLoading();
        var params = new URLSearchParams({ page: state.page, per_page: state.perPage });
        if (els.q && els.q.value.trim()) params.set('q', els.q.value.trim());
        if (els.category && els.category.value) params.set('product_category_id', els.category.value);
        if (els.group && els.group.value) params.set('product_group_id', els.group.value);
        if (els.active && els.active.value !== '') params.set('is_active', els.active.value);
        if (els.belowMin && els.belowMin.checked) params.set('below_min', '1');

        try {
          var payload = await SIA.api('/products?' + params.toString());
          state.products = payload.data || [];
          updatePagination(payload.meta);
          els.tbody.innerHTML = state.products.map(rowHtml).join('');
          setState(state.products.length ? 'data' : 'empty');
          bindRows();
        } catch (error) {
          setState('data');
          els.tbody.innerHTML = '';
          els.info.textContent = '';
          SIA.notify(SIA.errorMessage(error), true);
        }
      }

      async function removeProduct(id) {
        var product = state.products.find(function (p) { return p.id === id; });
        if (!window.confirm('Hapus obat "' + (product ? product.name : id) + '"?')) return;
        try {
          await SIA.api('/products/' + id, { method: 'DELETE' });
          SIA.notify('Obat berhasil dihapus.');
          await loadProducts();
        } catch (error) { SIA.notify(SIA.errorMessage(error), true); }
      }

      function updatePayload(product, overrides) {
        return Object.assign({
          code: product.code,
          name: product.name,
          generic_name: product.generic_name,
          product_category_id: product.product_category_id,
          product_group_id: product.product_group_id,
          base_unit_id: product.base_unit_id,
          product_type: product.product_type,
          rack_location: product.rack_location,
          min_stock_base: product.min_stock_base,
          is_taxable: product.is_taxable,
          is_active: product.is_active,
          units: (product.units || []).map(function (u) {
            return {
              id: u.id,
              unit_id: u.unit_id,
              conversion_to_base: u.conversion_to_base,
              barcode: u.barcode,
              is_default_sale: u.is_default_sale,
              is_default_purchase: u.is_default_purchase,
              prices: (u.prices || []).map(function (p) {
                return { price_level_id: p.price_level_id, price: p.price };
              }),
            };
          }),
        }, overrides || {});
      }

      // Toggle kolom & pratinjau status tabel (interaksi mockup yang dipertahankan).
      document.querySelectorAll('.table-state-btn').forEach(function (btn) {
        btn.addEventListener('click', function (event) {
          event.preventDefault();
          setState(btn.getAttribute('data-table-state'));
        });
      });

      var kolomBtn = document.getElementById('toggle-kolom-btn');
      var kolomPanel = document.getElementById('kolom-panel');
      var table = document.getElementById('products-table');
      if (kolomBtn && kolomPanel && table) {
        function setKolomOpen(open) {
          kolomPanel.classList.toggle('hidden', !open);
          kolomBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        kolomBtn.addEventListener('click', function (event) {
          event.preventDefault();
          event.stopPropagation();
          setKolomOpen(kolomPanel.classList.contains('hidden'));
        });
        kolomPanel.addEventListener('click', function (event) { event.stopPropagation(); });
        document.addEventListener('click', function () { setKolomOpen(false); });
        document.addEventListener('keydown', function (event) { if (event.key === 'Escape') setKolomOpen(false); });
        document.querySelectorAll('.kolom-toggle').forEach(function (checkbox) {
          checkbox.addEventListener('change', function () {
            var col = checkbox.getAttribute('data-col');
            table.querySelectorAll('th:nth-child(' + col + '), td:nth-child(' + col + ')')
              .forEach(function (cell) { cell.classList.toggle('hidden', !checkbox.checked); });
          });
        });
      }

      if (els.selectAll) {
        els.selectAll.addEventListener('change', function () {
          rowCheckboxes().forEach(function (checkbox) {
            checkbox.checked = els.selectAll.checked;
            syncRowHighlight(checkbox);
          });
          syncBulkCount();
        });
      }

      var searchTimer;
      if (els.q) {
        els.q.addEventListener('input', function () {
          clearTimeout(searchTimer);
          searchTimer = setTimeout(function () { state.page = 1; loadProducts(); }, 300);
        });
      }
      [els.category, els.group, els.belowMin, els.active].forEach(function (el) {
        if (el) el.addEventListener('change', function () { state.page = 1; loadProducts(); });
      });
      if (els.perPage) els.perPage.addEventListener('change', function () {
        state.perPage = Number(els.perPage.value);
        state.page = 1;
        loadProducts();
      });
      if (els.prev) els.prev.addEventListener('click', function () {
        if (state.page > 1) { state.page -= 1; loadProducts(); }
      });
      if (els.next) els.next.addEventListener('click', function () {
        if (state.meta && state.page < state.meta.last_page) { state.page += 1; loadProducts(); }
      });

      var editBtn = document.getElementById('bulk-edit-price');
      if (editBtn) editBtn.addEventListener('click', function () {
        var ids = selectedIds();
        if (ids.length !== 1) { SIA.notify('Pilih tepat satu obat untuk diubah.', true); return; }
        location.href = '{{ route("master.produk-baru") }}?id=' + ids[0];
      });

      var deactivateBtn = document.getElementById('bulk-deactivate');
      if (deactivateBtn) deactivateBtn.addEventListener('click', async function () {
        var ids = selectedIds();
        if (!ids.length) { SIA.notify('Pilih obat terlebih dahulu.', true); return; }
        for (var i = 0; i < ids.length; i++) {
          var product = state.products.find(function (p) { return p.id === ids[i]; });
          if (!product) continue;
          try { await SIA.api('/products/' + ids[i], { method: 'PUT', body: JSON.stringify(updatePayload(product, { is_active: false })) }); }
          catch (error) { SIA.notify(SIA.errorMessage(error), true); return; }
        }
        SIA.notify('Obat dinonaktifkan.');
        await loadProducts();
      });

      var exportBtn = document.getElementById('export-products');
      if (exportBtn) exportBtn.addEventListener('click', function () {
        var lines = ['code,name,generic_name,golongan,satuan_dasar,stok_total,harga_jual,status'];
        state.products.forEach(function (p) {
          lines.push([p.code, p.name, p.generic_name, groupName(p.product_group_id), unitName(p.base_unit_id),
            p.stock_total_base, p.default_selling_price, p.is_active ? 'Aktif' : 'Nonaktif']
            .map(function (v) { return '"' + String(v == null ? '' : v).replace(/"/g, '""') + '"'; }).join(','));
        });
        var url = URL.createObjectURL(new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8' }));
        var a = document.createElement('a');
        a.href = url;
        a.download = 'data-obat.csv';
        a.click();
        URL.revokeObjectURL(url);
      });

      (async function init() {
        await loadLookups();
        await loadProducts();
      })();
    })();
    </script>
@endpush
