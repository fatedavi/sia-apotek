@extends('layouts.app')

@section('title', 'Import Data Obat dari Excel')

@section('content')
        <div class="flex flex-col gap-1">
          <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
            <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
            <a href="{{ route('master.produk') }}" class="hover:text-primary-dark">Data Obat</a><span aria-hidden="true">/</span>
            <span class="text-neutral-900 font-medium">Import Excel</span>
          </nav>
          <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Import Data Obat dari Excel</h1><div class="mt-3 mb-4 p-3 rounded-md border border-warning bg-warning-soft"><p class="font-label text-label-sm">Di luar API v1 — tidak memiliki endpoint di api_contract_v1.md. File .csv diproses di browser lalu dikirim per baris ke <strong>POST /products</strong>.</p></div>
        </div>

        <!-- Horizontal Stepper -->
        <nav aria-label="Tahapan Import" class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
          <ol class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <li>
              <button type="button" data-step="1" class="step-tab w-full flex items-center gap-3 text-left">
                <span class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-label text-label-sm shrink-0">1</span>
                <div><p class="font-label text-label-sm text-neutral-900">Unggah Berkas</p><p class="font-body text-body-sm text-neutral-600">Pilih file .csv</p></div>
              </button>
            </li>
            <li>
              <button type="button" data-step="2" class="step-tab w-full flex items-center gap-3 text-left">
                <span class="w-8 h-8 rounded-full bg-background border border-outline text-neutral-600 flex items-center justify-center font-label text-label-sm shrink-0">2</span>
                <div><p class="font-label text-label-sm text-neutral-900">Pratinjau &amp; Validasi</p><p class="font-body text-body-sm text-neutral-600">Periksa baris valid &amp; error</p></div>
              </button>
            </li>
            <li>
              <button type="button" data-step="3" class="step-tab w-full flex items-center gap-3 text-left">
                <span class="w-8 h-8 rounded-full bg-background border border-outline text-neutral-600 flex items-center justify-center font-label text-label-sm shrink-0">3</span>
                <div><p class="font-label text-label-sm text-neutral-900">Hasil Import</p><p class="font-body text-body-sm text-neutral-600">Ringkasan berhasil &amp; gagal</p></div>
              </button>
            </li>
          </ol>
        </nav>

        <!-- Step 1: Unggah -->
        <section id="panel-step-1" class="bg-surface border border-outline rounded-md p-8 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex-col gap-4">
          <div class="border-2 border-dashed border-outline rounded-md p-12 flex flex-col items-center justify-center text-center gap-3 bg-background">
            <div class="w-12 h-12 rounded-full bg-primary-soft text-on-primary-soft flex items-center justify-center">
              <span class="material-symbols-outlined text-[24px]" aria-hidden="true">cloud_upload</span>
            </div>
            <div>
              <p class="font-title text-title-lg text-neutral-900">Pilih file CSV</p>
              <p class="font-body text-body-sm text-neutral-600">Kolom: code, name, generic_name, category_code, group_code, base_unit_code, product_type, rack_location, min_stock_base, barcode, price</p>
            </div>
            <input type="file" id="import-file" accept=".csv,text/csv" class="hidden">
            <button type="button" id="choose-file" class="inline-flex items-center justify-center h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">Pilih File</button>
            <button type="button" id="download-template" class="font-label text-label-sm text-primary-dark hover:underline">Unduh template CSV</button>
          </div>
        </section>

        <!-- Step 2: Pratinjau -->
        <section id="panel-step-2" class="hidden flex-col gap-4">
          <div class="bg-warning-soft border border-warning rounded-md p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
              <span class="material-symbols-outlined text-[24px] text-on-warning-soft" aria-hidden="true">warning</span>
              <div>
                <p id="import-summary" class="font-label text-label-lg text-neutral-900 tabular-nums">0 baris siap diimport</p>
                <p class="font-body text-body-sm text-neutral-600">Baris error akan dilewati atau dapat diperbaiki pada file CSV lalu diunggah ulang.</p>
              </div>
            </div>
            <button type="button" id="download-template-2" class="font-label text-label-sm text-primary-dark hover:underline">Unduh template</button>
          </div>

          <div class="bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-background border-b border-outline">
                  <th class="px-4 py-3 font-label text-label-sm text-neutral-600">Baris</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600">Kode</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600">Nama Obat</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600">Golongan</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600 text-right">Harga Jual</th>
                  <th class="px-4 py-3 font-label text-label-sm text-neutral-600">Validasi</th>
                </tr>
              </thead>
              <tbody id="preview-body" class="divide-y divide-outline"></tbody>
            </table>
              </div>
          </div>

          <div class="flex items-center justify-end gap-3">
            <button type="button" data-step="1" class="step-tab inline-flex items-center justify-center h-10 px-4 rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">Kembali</button>
            <button type="button" id="run-import" class="inline-flex items-center justify-center h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">Proses Import</button>
          </div>
        </section>

        <!-- Step 3: Hasil -->
        <section id="panel-step-3" class="hidden bg-surface border border-outline rounded-md p-8 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex-col gap-6">
          <div class="flex flex-col gap-2">
            <div class="flex items-center justify-between">
              <span class="font-title text-title-lg text-neutral-900">Proses Import Selesai</span>
              <span id="import-progress-label" class="font-label text-label-sm text-primary-dark tabular-nums">100%</span>
            </div>
            <div class="w-full h-3 rounded-full bg-background overflow-hidden border border-outline">
              <div class="h-full w-full bg-primary rounded-full"></div>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-4 rounded-md bg-success-soft border border-outline">
              <p class="font-body text-body-sm text-on-success-soft">Berhasil Diimport</p>
              <p id="import-success-count" class="font-display text-display-lg text-on-success-soft tabular-nums">0 obat</p>
            </div>
            <div class="p-4 rounded-md bg-danger-soft border border-outline">
              <p class="font-body text-body-sm text-on-danger-soft">Gagal / Dilewati</p>
              <p id="import-failed-count" class="font-display text-display-lg text-on-danger-soft tabular-nums">0 baris</p>
            </div>
          </div>

          <ul id="import-errors" class="list-disc pl-5 font-body text-body-sm text-on-danger-soft max-h-48 overflow-y-auto"></ul>

          <div class="flex items-center justify-end gap-3">
            <button type="button" id="download-errors" class="inline-flex items-center justify-center h-10 px-4 rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">Unduh Laporan Error</button>
            <a role="button" href="{{ route('master.produk') }}" class="inline-flex items-center justify-center h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">Selesai</a>
          </div>
        </section>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>Di luar API v1 — tidak ada endpoint impor di api_contract_v1.md</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Pilih file .xlsx / .csv</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">file_name</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">import_batches.file_name</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Pratinjau &amp; Validasi</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">validation</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">import_batches.validation</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">ERD v3: tabel import_batches dikeluarkan dari Tahap 1 dan menyusul sebagai tabel tambahan. Alur impor yang tampil di mockup belum memiliki kontrak.</p></section>
@endsection

@push('scripts')
    <script>
(function () {
      if (!window.SIA || !SIA.requireAuth()) return;

      var state = {
        categories: [], groups: [], units: [], levels: [],
        rows: [], errors: [], success: 0,
      };

      var els = {
        file: document.getElementById('import-file'),
        choose: document.getElementById('choose-file'),
        summary: document.getElementById('import-summary'),
        preview: document.getElementById('preview-body'),
        run: document.getElementById('run-import'),
        success: document.getElementById('import-success-count'),
        failed: document.getElementById('import-failed-count'),
        errorList: document.getElementById('import-errors'),
        progress: document.getElementById('import-progress-label'),
      };

      function esc(v) { return SIA.escapeHtml(v); }

      function showStep(step) {
        [1, 2, 3].forEach(function (s) {
          var panel = document.getElementById('panel-step-' + s);
          if (!panel) return;
          panel.classList.toggle('hidden', s !== step);
          panel.classList.toggle('flex', s === step);
        });
      }

      function download(name, content) {
        var url = URL.createObjectURL(new Blob([content], { type: 'text/csv;charset=utf-8' }));
        var a = document.createElement('a');
        a.href = url;
        a.download = name;
        a.click();
        URL.revokeObjectURL(url);
      }

      function csvCell(value) {
        return '"' + String(value === null || value === undefined ? '' : value).replace(/"/g, '""') + '"';
      }

      function template() {
        return [
          ['code', 'name', 'generic_name', 'category_code', 'group_code', 'base_unit_code', 'product_type', 'rack_location', 'min_stock_base', 'barcode', 'price'].join(','),
          ['OBT-1001', 'Paracetamol 500mg Tablet', 'Paracetamol', 'ANALGESIK', 'BEBAS', 'TABLET', 'drug', 'A-01', '30', '8991000000099', '1500'].map(csvCell).join(','),
        ].join('\n');
      }

      function parseCsv(text) {
        text = text.replace(/^\uFEFF/, '');
        var rows = [], row = [], field = '', quoted = false;
        for (var i = 0; i < text.length; i++) {
          var ch = text[i];
          if (quoted) {
            if (ch === '"' && text[i + 1] === '"') { field += '"'; i++; }
            else if (ch === '"') { quoted = false; }
            else { field += ch; }
          } else if (ch === '"') { quoted = true; }
          else if (ch === ',') { row.push(field); field = ''; }
          else if (ch === '\n' || ch === '\r') {
            if (ch === '\r' && text[i + 1] === '\n') i++;
            row.push(field); field = '';
            if (row.some(function (c) { return c.trim() !== ''; })) rows.push(row);
            row = [];
          } else { field += ch; }
        }
        row.push(field);
        if (row.some(function (c) { return c.trim() !== ''; })) rows.push(row);
        return rows;
      }

      function resolveBy(items, value) {
        if (value === undefined || value === null || String(value).trim() === '') return null;
        var v = String(value).trim();
        return items.find(function (item) {
          return String(item.id) === v || String(item.code || '').toUpperCase() === v.toUpperCase() || String(item.name).toUpperCase() === v.toUpperCase();
        }) || null;
      }

      function normalize(raw, line) {
        var errors = [];
        var category = resolveBy(state.categories, raw.category_code);
        var group = resolveBy(state.groups, raw.group_code);
        var baseUnit = resolveBy(state.units, raw.base_unit_code);
        if (!raw.code) errors.push('Kode wajib diisi');
        if (!raw.name) errors.push('Nama wajib diisi');
        if (!group) errors.push('Golongan tidak ditemukan');
        if (!baseUnit) errors.push('Satuan dasar tidak ditemukan');
        if (raw.category_code && !category) errors.push('Kategori tidak ditemukan');

        var level = state.levels.find(function (l) { return l.is_default; }) || state.levels[0] || null;
        var price = String(raw.price || '').trim();
        if (price !== '' && (isNaN(Number(price)) || Number(price) < 0)) errors.push('Harga tidak valid');
        var productType = String(raw.product_type || 'drug').trim();
        if (!['drug', 'medical_device', 'supplement', 'cosmetic', 'other'].includes(productType)) errors.push('product_type tidak valid');

        return {
          line: line,
          valid: errors.length === 0,
          error: errors.join('; '),
          group: group ? group.name : raw.group_code,
          price: price,
          payload: {
            code: String(raw.code || '').trim(),
            name: String(raw.name || '').trim(),
            generic_name: String(raw.generic_name || '').trim() || null,
            product_category_id: category ? category.id : null,
            product_group_id: group ? group.id : null,
            base_unit_id: baseUnit ? baseUnit.id : null,
            product_type: productType,
            rack_location: String(raw.rack_location || '').trim() || null,
            min_stock_base: String(raw.min_stock_base || '0').trim(),
            is_taxable: false,
            is_active: true,
            units: [{
              unit_id: baseUnit ? baseUnit.id : null,
              conversion_to_base: '1',
              barcode: String(raw.barcode || '').trim() || null,
              is_default_sale: true,
              is_default_purchase: true,
              prices: price !== '' && level ? [{ price_level_id: level.id, price: price }] : [],
            }],
          },
        };
      }

      function renderPreview() {
        var validCount = state.rows.filter(function (r) { return r.valid; }).length;
        var errorCount = state.rows.length - validCount;
        els.summary.textContent = state.rows.length + ' baris dibaca • ' + validCount + ' siap diimport • ' + errorCount + ' error validasi';
        els.preview.innerHTML = state.rows.map(function (r) {
          return '<tr' + (r.valid ? '' : ' class="bg-danger-soft/40"') + '>'
            + '<td class="px-4 py-3 font-body text-body-sm text-neutral-600 tabular-nums">' + esc(r.line) + '</td>'
            + '<td class="px-3 py-3 font-body text-body-sm text-neutral-900 tabular-nums">' + esc(r.payload.code) + '</td>'
            + '<td class="px-3 py-3 font-body text-body-md text-neutral-900">' + esc(r.payload.name) + '</td>'
            + '<td class="px-3 py-3 font-body text-body-md text-neutral-600">' + esc(r.group || '') + '</td>'
            + '<td class="px-3 py-3 font-body text-body-md text-neutral-900 text-right tabular-nums">' + esc(r.price) + '</td>'
            + '<td class="px-4 py-3"><span class="inline-flex items-center px-3 py-1 rounded-full '
            + (r.valid ? 'bg-success-soft text-on-success-soft' : 'bg-danger-soft text-on-danger-soft')
            + ' font-label text-label-sm">' + esc(r.valid ? 'Valid' : 'Error: ' + r.error) + '</span></td></tr>';
        }).join('');
        els.run.disabled = validCount === 0;
      }

      function loadFile(file) {
        if (!file) return;
        var reader = new FileReader();
        reader.onload = function () {
          var lines = parseCsv(String(reader.result || ''));
          if (lines.length < 2) { SIA.notify('File CSV kosong atau tidak memiliki baris data.', true); return; }
          var headers = lines[0].map(function (h) { return h.trim().toLowerCase().replace(/\s+/g, '_'); });
          state.rows = lines.slice(1).map(function (cols, index) {
            var raw = {};
            headers.forEach(function (h, i) { raw[h] = (cols[i] || '').trim(); });
            return normalize(raw, index + 2);
          });
          renderPreview();
          showStep(2);
        };
        reader.readAsText(file, 'UTF-8');
      }

      document.querySelectorAll('.step-tab').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var step = Number(btn.getAttribute('data-step'));
          if (step > 1 && !state.rows.length) return;
          showStep(step);
        });
      });

      els.choose.addEventListener('click', function () { els.file.click(); });
      els.file.addEventListener('change', function () { loadFile(els.file.files[0]); });
      ['download-template', 'download-template-2'].forEach(function (id) {
        var btn = document.getElementById(id);
        if (btn) btn.addEventListener('click', function () { download('template-import-obat.csv', template()); });
      });
      var downloadErrors = document.getElementById('download-errors');
      if (downloadErrors) downloadErrors.addEventListener('click', function () {
        download('laporan-error-import.csv', ['baris,error'].concat(state.errors.map(function (e) {
          return [e.line, e.error].map(csvCell).join(',');
        })).join('\n'));
      });

      els.run.addEventListener('click', async function () {
        var targets = state.rows.filter(function (r) { return r.valid; });
        state.success = 0;
        state.errors = state.rows.filter(function (r) { return !r.valid; })
          .map(function (r) { return { line: r.line, error: r.error }; });
        showStep(3);

        for (var i = 0; i < targets.length; i++) {
          var row = targets[i];
          try {
            await SIA.api('/products', { method: 'POST', body: JSON.stringify(row.payload) });
            state.success++;
          } catch (error) {
            state.errors.push({ line: row.line, error: SIA.errorMessage(error) });
          }
          els.progress.textContent = Math.round(((i + 1) / targets.length) * 100) + '%';
        }

        els.success.textContent = state.success + ' obat';
        els.failed.textContent = state.errors.length + ' baris';
        els.errorList.innerHTML = state.errors.map(function (e) {
          return '<li>Baris ' + esc(e.line) + ': ' + esc(e.error) + '</li>';
        }).join('');
      });

      (async function init() {
        var results = await Promise.allSettled([
          SIA.api('/product-categories?per_page=100'),
          SIA.api('/product-groups?per_page=100'),
          SIA.api('/units?per_page=100'),
          SIA.api('/price-levels?per_page=100'),
        ]);
        state.categories = results[0].status === 'fulfilled' ? (results[0].value.data || []) : [];
        state.groups = results[1].status === 'fulfilled' ? (results[1].value.data || []) : [];
        state.units = results[2].status === 'fulfilled' ? (results[2].value.data || []) : [];
        state.levels = results[3].status === 'fulfilled' ? (results[3].value.data || []) : [];
      })();
    })();
    </script>
@endpush
