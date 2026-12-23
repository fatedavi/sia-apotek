@extends('layouts.app')

@section('title', 'Daftar Obat Defecta')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/defecta.html. Tidak terhubung ke API/database. --}}
    
        <div class="flex flex-wrap items-end justify-between gap-4">
          <div class="flex flex-col gap-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
              <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
              <a href="#" onclick="return false;" class="hover:text-primary-dark">Pembelian</a><span aria-hidden="true">/</span>
              <span class="text-neutral-900 font-medium">Defecta</span>
            </nav>
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Daftar Obat Defecta</h1><div class="mt-3 mb-4 p-3 rounded-md border border-warning bg-warning-soft"><p class="font-label text-label-sm">Di luar API v1 — tidak memiliki endpoint di api_contract_v1.md</p></div>
          </div>

          <a role="button" href="{{ route('dashboard.shell') }}" class="inline-flex items-center gap-2 h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">post_add</span>
            <span data-design-text-token="label-lg">Buat PO dari Terpilih — Di luar API v1</span>
          </a>
        </div>

        <section class="bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-background border-b border-outline">
                  <th class="pl-4 pr-2 py-3 w-10"><input name="row_select" type="checkbox" id="defecta-select-all" aria-label="Pilih semua" class="w-4 h-4 rounded-sm border-outline text-primary"></th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600">Nama Obat</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600 text-right">Stok</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600 text-right">Stok Minimum</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600 text-right">Saran Pesan</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600">Supplier Usulan</th>
                  <th class="px-4 py-3 font-label text-label-sm text-neutral-600">Sumber</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline">
                <tr class="bg-primary-soft/50">
                  <td class="pl-4 pr-2 py-3"><input id="ui--row_select--r2" name="row_select" type="checkbox" checked aria-label="Pilih Alprazolam" class="row-select w-4 h-4 rounded-sm border-outline text-primary"></td>
                  <td class="px-3 py-3 font-label text-label-sm text-neutral-900">Zypraz 0,5mg Tablet</td>
                  <td class="px-3 py-3 text-right font-label text-label-sm text-on-danger-soft tabular-nums">0 Tablet</td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-neutral-600 tabular-nums">30 Tablet</td>
                  <td class="px-3 py-3 text-right font-label text-label-sm text-neutral-900 tabular-nums">10 Box</td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900">PT Anugerah Argon Medica</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center px-3 py-1 rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm">Stok Habis</span></td>
                </tr>
                <tr class="bg-primary-soft/50">
                  <td class="pl-4 pr-2 py-3"><input id="ui--row_select--r3" name="row_select" type="checkbox" checked aria-label="Pilih Codipront" class="row-select w-4 h-4 rounded-sm border-outline text-primary"></td>
                  <td class="px-3 py-3 font-label text-label-sm text-neutral-900">Codipront 10mg Kapsul</td>
                  <td class="px-3 py-3 text-right font-label text-label-sm text-on-warning-soft tabular-nums">18 Kapsul</td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-neutral-600 tabular-nums">30 Kapsul</td>
                  <td class="px-3 py-3 text-right font-label text-label-sm text-neutral-900 tabular-nums">5 Box</td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900">PT Kimia Farma Trading</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center px-3 py-1 rounded-full bg-warning-soft text-on-warning-soft font-label text-label-sm">Stok Minimum</span></td>
                </tr>
                <tr class="bg-primary-soft/50">
                  <td class="pl-4 pr-2 py-3"><input id="ui--row_select--r4" name="row_select" type="checkbox" checked aria-label="Pilih Neurobion" class="row-select w-4 h-4 rounded-sm border-outline text-primary"></td>
                  <td class="px-3 py-3 font-label text-label-sm text-neutral-900">Neurobion Forte Tablet</td>
                  <td class="px-3 py-3 text-right font-label text-label-sm text-on-warning-soft tabular-nums">24 Tablet</td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-neutral-600 tabular-nums">50 Tablet</td>
                  <td class="px-3 py-3 text-right font-label text-label-sm text-neutral-900 tabular-nums">8 Box</td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900">PT Bina San Prima</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center px-3 py-1 rounded-full bg-info-soft text-on-info-soft font-label text-label-sm">Permintaan Kasir</span></td>
                </tr>
                <tr class="hover:bg-background">
                  <td class="pl-4 pr-2 py-3"><input id="ui--row_select--r5" name="row_select" type="checkbox" aria-label="Pilih Cetirizine" class="row-select w-4 h-4 rounded-sm border-outline text-primary"></td>
                  <td class="px-3 py-3 font-label text-label-sm text-neutral-900">Cetirizine 10mg Tablet</td>
                  <td class="px-3 py-3 text-right font-label text-label-sm text-on-warning-soft tabular-nums">35 Tablet</td>
                  <td class="px-3 py-3 text-right font-body text-body-md text-neutral-600 tabular-nums">60 Tablet</td>
                  <td class="px-3 py-3 text-right font-label text-label-sm text-neutral-900 tabular-nums">10 Box</td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900">PT Enseval Putera Megatrading</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center px-3 py-1 rounded-full bg-warning-soft text-on-warning-soft font-label text-label-sm">Stok Minimum</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET /products?below_min=true (butuh X-Branch-Id); GET /stock/summary</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Pilih semua</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">row_select</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">ui.row_select</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">Produk aktif dengan stok dasar di bawah min_stock_base; baris ringkasan: qty_total_base, min_stock_base, is_below_min, nearest_expiry_date.</p><p class="font-body text-body-sm text-neutral-600 mt-2">Field kontrak v1 — GET /products?below_min=true: q, product_category_id, product_group_id, is_active, below_min.</p></section>
@endsection

@push('scripts')
    <script>
(function () {
      // Sorot baris mengikuti checkbox: tercentang = hijau (primary-soft), tidak tercentang = polos.
      var DefectaRows = document.querySelectorAll('.row-select');
      var DefectaSelectAll = document.getElementById('defecta-select-all');
      function syncDefectaRow(checkbox) {
        var row = checkbox.closest('tr');
        if (!row) return;
        if (checkbox.checked) {
          row.classList.remove('hover:bg-background');
          row.classList.add('bg-primary-soft/50');
        } else {
          row.classList.remove('bg-primary-soft/50');
          row.classList.add('hover:bg-background');
        }
      }
      function syncDefectaHeader() {
        if (DefectaSelectAll) DefectaSelectAll.checked = DefectaRows.length > 0 && document.querySelectorAll('.row-select:checked').length === DefectaRows.length;
      }
      DefectaRows.forEach(function (checkbox) {
        checkbox.addEventListener('change', function () { syncDefectaRow(checkbox); syncDefectaHeader(); });
        syncDefectaRow(checkbox);
      });
      syncDefectaHeader();
      if (DefectaSelectAll) {
        DefectaSelectAll.addEventListener('change', function () {
          DefectaRows.forEach(function (c) { c.checked = DefectaSelectAll.checked; syncDefectaRow(c); });
        });
      }
    })();
    </script>
@endpush
