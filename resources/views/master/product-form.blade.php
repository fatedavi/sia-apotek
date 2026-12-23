@extends('layouts.app')

@section('title', 'Tambah Obat')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/tambah-obat.html. Tidak terhubung ke API/database. --}}
    
        <div class="flex flex-col gap-1">
          <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
            <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
            <a href="{{ route('master.produk') }}" class="hover:text-primary-dark">Data Obat</a><span aria-hidden="true">/</span>
            <span class="text-neutral-900 font-medium">Tambah Obat</span>
          </nav>
          <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Tambah Obat</h1>
        </div>

        <!-- Purple Controlled Drug Notice -->
        <div id="controlled-notice" role="status" class="bg-controlled-soft border border-controlled/30 rounded-md px-4 py-3 flex items-center gap-3 text-on-controlled-soft">
          <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">verified_user</span>
          <span data-design-text-token="label-lg" class="font-label text-label-lg">Wajib resep dan masuk laporan khusus</span>
        </div>

        <!-- Two-column Form Cards -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
          <!-- Card 1: Informasi Umum -->
          <section class="bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-4">
            <h2 data-design-text-token="headline-md" class="font-headline text-headline-md text-neutral-900 pb-2 border-b border-outline">Informasi Umum</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">Kode Obat <span class="text-danger dark:text-on-danger-soft">*</span></span>
                <input id="products--code" name="code" type="text" value="OBT-0194" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md tabular-nums">
              </label>
              <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">barcode</span>
                <input id="product_units--barcode--r1" name="barcode" type="text" value="8992745120091" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md tabular-nums">
              </label>
              <label class="flex flex-col gap-1 sm:col-span-2">
                <span class="font-label text-label-sm text-neutral-900">Nama Dagang <span class="text-danger dark:text-on-danger-soft">*</span></span>
                <input id="products--name" name="name" type="text" value="Zypraz 0,5mg Tablet" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
              </label>
              <label class="flex flex-col gap-1 sm:col-span-2">
                <span class="font-label text-label-sm text-neutral-900">Nama Generik <span class="text-danger dark:text-on-danger-soft">*</span></span>
                <input id="products--generic_name--r1" name="generic_name" type="text" value="Alprazolam 0,5 mg" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
              </label>
              <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">product_category_id</span>
                <select id="products--product_category_id" name="product_category_id" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
                  <option>Sistem Saraf Pusat</option>
                  <option>Analgesik</option>
                  <option>Antibiotik</option>
                </select>
              </label>
              <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">Golongan <span class="text-danger dark:text-on-danger-soft">*</span></span>
                <select name="product_group_id" id="golongan-select" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
                  <option>Obat Bebas</option>
                  <option>Obat Keras</option>
                  <option value="Psikotropika" selected>Psikotropika</option>
                  <option value="Narkotika">Narkotika</option>
                </select>
              </label>
              <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">generic_name</span>
                <input id="products--generic_name--r2" name="generic_name" type="text" placeholder="generic_name" value="Paracetamol" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
              </label>
              <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">product_type</span>
                <input id="products--product_type" name="product_type" type="text" value="Suhu ruang (&lt; 25°C), lemari terkunci" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
              </label>
              <label class="flex flex-col gap-1 sm:col-span-2">
                <span class="font-label text-label-sm text-neutral-900">rack_location</span>
                <input id="products--rack_location" name="rack_location" type="text" value="Alprazolam 0,5 mg per tablet" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
              </label>
              <label class="flex flex-col gap-1 sm:col-span-2">
                <span class="font-label text-label-sm text-neutral-900">Di luar API v1: indikasi</span>
                <textarea id="non_v1--indication" name="indication" rows="2" class="p-3 rounded border border-outline bg-surface font-body text-body-md">Terapi gangguan kecemasan jangka pendek sesuai resep dokter.</textarea>
              </label>
            </div>
          </section>

          <!-- Right Column Cards -->
          <div class="flex flex-col gap-6">
            <!-- Card 2: Satuan dan Konversi -->
            <section class="bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-3">
              <div class="flex items-center justify-between pb-2 border-b border-outline">
                <h2 data-design-text-token="headline-md" class="font-headline text-headline-md text-neutral-900">Satuan dan Konversi</h2>
                <a role="button" href="#" onclick="return false;" class="inline-flex items-center gap-1 font-label text-label-sm text-primary-dark hover:underline">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span><span>Tambah Satuan</span>
                </a>
              </div>
              <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                  <thead>
                    <tr class="border-b border-outline">
                      <th class="py-2 pr-2 font-label text-label-sm text-neutral-600">Satuan</th>
                      <th class="py-2 px-2 font-label text-label-sm text-neutral-600 text-right">Isi</th>
                      <th class="py-2 px-2 font-label text-label-sm text-neutral-600">Barcode</th>
                      <th class="py-2 px-2 font-label text-label-sm text-neutral-600 text-center">Jual</th>
                      <th class="py-2 pl-2 font-label text-label-sm text-neutral-600 text-center">Beli</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-outline">
                    <tr>
                      <td class="py-2 pr-2"><input id="product_units--unit_id--r1" name="unit_id" type="text" value="Tablet" class="w-24 h-9 px-2 rounded border border-outline font-body text-body-sm"></td>
                      <td class="py-2 px-2"><input id="product_units--conversion_to_base--r1" name="conversion_to_base" type="number" value="1" class="w-16 h-9 px-2 rounded border border-outline font-body text-body-sm text-right tabular-nums"></td>
                      <td class="py-2 px-2"><input id="product_units--barcode--r2" name="barcode" type="text" value="8992745120091" class="w-32 h-9 px-2 rounded border border-outline font-body text-body-sm tabular-nums"></td>
                      <td class="py-2 px-2 text-center"><input id="product_units--is_default_sale--r1" type="radio" name="def_jual" checked aria-label="Default jual Tablet" class="text-primary"></td>
                      <td class="py-2 pl-2 text-center"><input id="product_units--is_default_purchase--r1" type="radio" name="def_beli" aria-label="Default beli Tablet" class="text-primary"></td>
                    </tr>
                    <tr>
                      <td class="py-2 pr-2"><input id="product_units--unit_id--r2" name="unit_id" type="text" value="Strip" class="w-24 h-9 px-2 rounded border border-outline font-body text-body-sm"></td>
                      <td class="py-2 px-2"><input id="product_units--conversion_to_base--r2" name="conversion_to_base" type="number" value="10" class="w-16 h-9 px-2 rounded border border-outline font-body text-body-sm text-right tabular-nums"></td>
                      <td class="py-2 px-2"><input id="product_units--barcode--r3" name="barcode" type="text" value="8992745120092" class="w-32 h-9 px-2 rounded border border-outline font-body text-body-sm tabular-nums"></td>
                      <td class="py-2 px-2 text-center"><input id="product_units--is_default_sale--r2" type="radio" name="def_jual" aria-label="Default jual Strip" class="text-primary"></td>
                      <td class="py-2 pl-2 text-center"><input id="product_units--is_default_purchase--r2" type="radio" name="def_beli" checked aria-label="Default beli Strip" class="text-primary"></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>

            <!-- Card 3: Harga Jual -->
            <section class="bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-3">
              <h2 data-design-text-token="headline-md" class="font-headline text-headline-md text-neutral-900 pb-2 border-b border-outline">Harga Jual (per Satuan Dasar)</h2>
              <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="border-b border-outline">
                    <th class="py-2 font-label text-label-sm text-neutral-600">Tingkat Harga</th>
                    <th class="py-2 font-label text-label-sm text-neutral-600 text-right">Harga Jual (Rp)</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                  <tr>
                    <td class="py-2 font-body text-body-md text-neutral-900">Umum</td>
                    <td class="py-2 text-right"><input id="product_prices--price--r1" name="price" type="text" value="6.800" class="w-36 h-9 px-3 rounded border border-outline text-right tabular-nums font-body text-body-md"></td>
                  </tr>
                  <tr>
                    <td class="py-2 font-body text-body-md text-neutral-900">Member</td>
                    <td class="py-2 text-right"><input id="product_prices--price--r2" name="price" type="text" value="6.500" class="w-36 h-9 px-3 rounded border border-outline text-right tabular-nums font-body text-body-md"></td>
                  </tr>
                  <tr>
                    <td class="py-2 font-body text-body-md text-neutral-900">Resep</td>
                    <td class="py-2 text-right"><input id="product_prices--price--r3" name="price" type="text" value="6.800" class="w-36 h-9 px-3 rounded border border-outline text-right tabular-nums font-body text-body-md"></td>
                  </tr>
                  <tr>
                    <td class="py-2 font-body text-body-md text-neutral-900">Instansi</td>
                    <td class="py-2 text-right"><input id="product_prices--price--r4" name="price" type="text" value="6.200" class="w-36 h-9 px-3 rounded border border-outline text-right tabular-nums font-body text-body-md"></td>
                  </tr>
                </tbody>
              </table>
              </div>
            </section>

            <!-- Card 4: Stok dan Pajak -->
            <section class="bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-3">
              <h2 data-design-text-token="headline-md" class="font-headline text-headline-md text-neutral-900 pb-2 border-b border-outline">Stok dan Pajak</h2>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <label class="flex flex-col gap-1">
                  <span class="font-label text-label-sm text-neutral-900">min_stock_base</span>
                  <input id="products--min_stock_base" name="min_stock_base" type="number" value="30" class="h-10 px-3 rounded border border-outline text-right tabular-nums font-body text-body-md">
                </label>
                <label class="flex flex-col gap-1">
                  <span class="font-label text-label-sm text-neutral-900">Di luar API v1: stok maksimum</span>
                  <input id="non_v1--max_stock_base" name="max_stock_base" type="number" value="300" class="h-10 px-3 rounded border border-outline text-right tabular-nums font-body text-body-md">
                </label>
              </div>
              <div class="flex flex-wrap items-center gap-6 pt-2">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                  <input id="products--is_taxable" name="is_taxable" type="checkbox" checked class="w-4 h-4 rounded-sm border-outline text-primary">
                  <span class="font-body text-body-md text-neutral-900">is_taxable</span>
                </label>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                  <input id="products--is_active" name="is_active" type="checkbox" checked class="w-4 h-4 rounded-sm border-outline text-primary">
                  <span class="font-body text-body-md text-neutral-900">Status Obat Aktif</span>
                </label>
              </div>
            </section>
          </div>
        </div>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>POST /products; PUT /product-units/{id}/prices</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">OBT-0194</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">code</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.code</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">8992745120091</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">barcode</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">product_units.barcode</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Zypraz 0,5mg Tablet</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">name</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.name</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Alprazolam 0,5 mg</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">generic_name</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.generic_name</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Sistem Saraf Pusat</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_category_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.product_category_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Psikotropika</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_group_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.product_group_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Suhu ruang (&lt; 25°C), lemari terkunci</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_type</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.product_type</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Alprazolam 0,5 mg per tablet</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">rack_location</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.rack_location</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Terapi gangguan kecemasan jangka pendek sesuai resep dokter.</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">indication</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">non_v1.indication</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Tablet</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">unit_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">product_units.unit_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">1</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">conversion_to_base</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">product_units.conversion_to_base</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Default jual Tablet</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">is_default_sale</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">product_units.is_default_sale</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Default beli Tablet</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">is_default_purchase</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">product_units.is_default_purchase</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">6.800</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">price</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">product_prices.price</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">30</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">min_stock_base</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.min_stock_base</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">300</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">max_stock_base</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">non_v1.max_stock_base</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">is_taxable</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">is_taxable</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.is_taxable</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">is_active</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">is_active</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.is_active</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">ProductInput sama seperti daftar produk; units wajib memuat tepat satu baris unit_id = base_unit_id dengan conversion_to_base = 1. Harga di bawah modal menghasilkan warnings (below_cost), tidak memblokir kecuali sales.block_below_cost aktif.</p><p class="font-body text-body-sm text-neutral-600 mt-2">Field kontrak v1 — ProductInput: code, name, generic_name, product_category_id, product_group_id, base_unit_id, product_type, rack_location, min_stock_base, is_taxable, is_active. ProductUnit: unit_id, conversion_to_base, barcode, is_default_sale, is_default_purchase. prices[]: price_level_id, price.</p></section>
@endsection

@push('scripts')
    <script>
(function () {
      const sel = document.getElementById('golongan-select');
      const notice = document.getElementById('controlled-notice');
      if (sel && notice) {
        sel.addEventListener('change', function () {
          const isControlled = sel.value === 'Narkotika' || sel.value === 'Psikotropika';
          notice.classList.toggle('hidden', !isControlled);
        });
      }
    })();
    </script>
@endpush
