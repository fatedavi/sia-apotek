@extends('layouts.app')

@section('title', 'Tambah Obat')

@section('content')
        <div class="flex flex-col gap-1">
          <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
            <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
            <a href="{{ route('master.produk') }}" class="hover:text-primary-dark">Data Obat</a><span aria-hidden="true">/</span>
            <span id="page-breadcrumb" class="text-neutral-900 font-medium">Tambah Obat</span>
          </nav>
          <h1 id="page-title" data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Tambah Obat</h1>
        </div>

        <!-- Purple Controlled Drug Notice -->
        <div id="controlled-notice" role="status" class="hidden bg-controlled-soft border border-controlled/30 rounded-md px-4 py-3 flex items-center gap-3 text-on-controlled-soft">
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
                <input type="text" id="f-code" required placeholder="OBT-0001" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md tabular-nums">
              </label>
              <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">Barcode Satuan Dasar</span>
                <input type="text" id="f-barcode" placeholder="8991000000001" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md tabular-nums">
              </label>
              <label class="flex flex-col gap-1 sm:col-span-2">
                <span class="font-label text-label-sm text-neutral-900">Nama Dagang <span class="text-danger dark:text-on-danger-soft">*</span></span>
                <input type="text" id="f-name" required placeholder="Paracetamol 500mg Tablet" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
              </label>
              <label class="flex flex-col gap-1 sm:col-span-2">
                <span class="font-label text-label-sm text-neutral-900">Nama Generik <span class="text-danger dark:text-on-danger-soft">*</span></span>
                <input type="text" id="f-generic" required placeholder="Paracetamol" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
              </label>
              <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">product_category_id</span>
                <select id="f-category" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md"><option value="">— Pilih Kategori —</option></select>
              </label>
              <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">Golongan <span class="text-danger dark:text-on-danger-soft">*</span></span>
                <select id="f-group" required class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md"><option value="">— Pilih Golongan —</option></select>
              </label>
              <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">Satuan Dasar <span class="text-danger dark:text-on-danger-soft">*</span></span>
                <select id="f-base-unit" required class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md"><option value="">— Pilih Satuan —</option></select>
              </label>
              <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">product_type <span class="text-danger dark:text-on-danger-soft">*</span></span>
                <select id="f-type" required class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
                  <option value="drug">Obat (drug)</option>
                  <option value="medical_device">Alat Kesehatan</option>
                  <option value="supplement">Suplemen</option>
                  <option value="cosmetic">Kosmetik</option>
                  <option value="other">Lainnya</option>
                </select>
              </label>
              <label class="flex flex-col gap-1 sm:col-span-2">
                <span class="font-label text-label-sm text-neutral-900">rack_location</span>
                <input type="text" id="f-rack" placeholder="A-01" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
              </label>
            </div>
          </section>

          <!-- Right Column Cards -->
          <div class="flex flex-col gap-6">
            <!-- Card 2: Satuan dan Konversi -->
            <section class="bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-3">
              <div class="flex items-center justify-between pb-2 border-b border-outline">
                <h2 data-design-text-token="headline-md" class="font-headline text-headline-md text-neutral-900">Satuan dan Konversi</h2>
                <button type="button" id="add-unit" class="inline-flex items-center gap-1 font-label text-label-sm text-primary-dark hover:underline">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span><span>Tambah Satuan</span>
                </button>
              </div>
              <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                  <thead>
                    <tr class="border-b border-outline">
                      <th class="py-2 pr-2 font-label text-label-sm text-neutral-600">Satuan</th>
                      <th class="py-2 px-2 font-label text-label-sm text-neutral-600 text-right">Isi</th>
                      <th class="py-2 px-2 font-label text-label-sm text-neutral-600">Barcode</th>
                      <th class="py-2 px-2 font-label text-label-sm text-neutral-600 text-center">Jual</th>
                      <th class="py-2 px-2 font-label text-label-sm text-neutral-600 text-center">Beli</th>
                      <th class="py-2 pl-2"></th>
                    </tr>
                  </thead>
                  <tbody id="units-body" class="divide-y divide-outline"></tbody>
                </table>
              </div>
            </section>

            <!-- Card 3: Harga Jual -->
            <section class="bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-3">
              <div class="flex items-center justify-between pb-2 border-b border-outline gap-3">
                <h2 data-design-text-token="headline-md" class="font-headline text-headline-md text-neutral-900">Harga Jual</h2>
                <select id="price-unit-select" aria-label="Satuan harga" class="h-9 px-2 rounded border border-outline bg-surface font-body text-body-sm"></select>
              </div>
              <div id="price-warnings" class="hidden rounded-md border border-warning bg-warning-soft p-3 text-body-sm text-on-warning-soft"></div>
              <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="border-b border-outline">
                    <th class="py-2 font-label text-label-sm text-neutral-600">Tingkat Harga</th>
                    <th class="py-2 font-label text-label-sm text-neutral-600 text-right">Harga Jual (Rp)</th>
                  </tr>
                </thead>
                <tbody id="prices-body" class="divide-y divide-outline"></tbody>
              </table>
              </div>
            </section>

            <!-- Card 4: Stok dan Pajak -->
            <section class="bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-3">
              <h2 data-design-text-token="headline-md" class="font-headline text-headline-md text-neutral-900 pb-2 border-b border-outline">Stok dan Pajak</h2>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <label class="flex flex-col gap-1">
                  <span class="font-label text-label-sm text-neutral-900">min_stock_base</span>
                  <input type="number" id="f-min-stock" min="0" step="0.0001" value="0" class="h-10 px-3 rounded border border-outline text-right tabular-nums font-body text-body-md">
                </label>
              </div>
              <div class="flex flex-wrap items-center gap-6 pt-2">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                  <input type="checkbox" id="f-taxable" class="w-4 h-4 rounded-sm border-outline text-primary">
                  <span class="font-body text-body-md text-neutral-900">is_taxable</span>
                </label>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                  <input type="checkbox" id="f-active" checked class="w-4 h-4 rounded-sm border-outline text-primary">
                  <span class="font-body text-body-md text-neutral-900">Status Obat Aktif</span>
                </label>
              </div>
            </section>
          </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-3">
          <a role="button" href="{{ route('master.produk') }}" class="inline-flex items-center justify-center h-10 px-4 rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">Batal</a>
          <button type="button" id="save-product" class="inline-flex items-center justify-center h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">Simpan Obat</button>
        </div>
@endsection

@push('scripts')
    <script>
(function () {
      if (!window.SIA || !SIA.requireAuth()) return;

      var state = {
        id: Number(new URLSearchParams(location.search).get('id') || 0) || null,
        categories: [],
        groups: [],
        units: [],
        priceLevels: [],
        rowUnits: [],
        priceUnitIndex: 0,
      };

      var els = {
        title: document.getElementById('page-title'),
        breadcrumb: document.getElementById('page-breadcrumb'),
        notice: document.getElementById('controlled-notice'),
        code: document.getElementById('f-code'),
        barcode: document.getElementById('f-barcode'),
        name: document.getElementById('f-name'),
        generic: document.getElementById('f-generic'),
        category: document.getElementById('f-category'),
        group: document.getElementById('f-group'),
        baseUnit: document.getElementById('f-base-unit'),
        type: document.getElementById('f-type'),
        rack: document.getElementById('f-rack'),
        minStock: document.getElementById('f-min-stock'),
        taxable: document.getElementById('f-taxable'),
        active: document.getElementById('f-active'),
        unitsBody: document.getElementById('units-body'),
        addUnit: document.getElementById('add-unit'),
        priceUnitSelect: document.getElementById('price-unit-select'),
        pricesBody: document.getElementById('prices-body'),
        warnings: document.getElementById('price-warnings'),
        save: document.getElementById('save-product'),
      };

      function esc(v) { return SIA.escapeHtml(v); }

      function unitName(id) {
        var u = state.units.find(function (x) { return x.id === Number(id); });
        return u ? u.name : '-';
      }

      function fillSelect(el, items, placeholder, selected) {
        var html = '<option value="">' + esc(placeholder) + '</option>';
        items.forEach(function (item) {
          html += '<option value="' + esc(item.id) + '"' + (String(selected) === String(item.id) ? ' selected' : '') + '>'
            + esc(item.name) + (item.code ? ' (' + esc(item.code) + ')' : '') + '</option>';
        });
        el.innerHTML = html;
      }

      function syncControlledNotice() {
        var group = state.groups.find(function (g) { return g.id === Number(els.group.value); });
        var controlled = group && ['narcotic', 'psychotropic', 'precursor'].includes(group.regulation_class);
        els.notice.classList.toggle('hidden', !controlled);
      }

      function newUnitRow(unitId, conversion, barcode, isDefaultSale, isDefaultPurchase, prices, id) {
        return {
          id: id || null,
          unit_id: unitId || '',
          conversion_to_base: conversion === undefined ? '' : conversion,
          barcode: barcode || '',
          is_default_sale: !!isDefaultSale,
          is_default_purchase: !!isDefaultPurchase,
          prices: prices || {},
        };
      }

      function ensureBaseUnitRow() {
        var baseId = Number(els.baseUnit.value);
        if (!baseId) return;
        var rows = state.rowUnits;
        var baseIdx = rows.findIndex(function (row) { return Number(row.unit_id) === baseId; });
        if (baseIdx === -1) {
          rows.unshift(newUnitRow(baseId, 1, els.barcode.value.trim(), true, false, {}));
        } else {
          rows[baseIdx].conversion_to_base = 1;
        }
        renderUnits();
      }

      function renderUnits() {
        var options = state.units.map(function (u) {
          return '<option value="' + esc(u.id) + '">' + esc(u.name) + '</option>';
        }).join('');
        var html = state.rowUnits.map(function (row, index) {
          var isBase = Number(row.unit_id) === Number(els.baseUnit.value);
          return '<tr data-unit-index="' + index + '">'
            + '<td class="py-2 pr-2"><select data-field="unit_id" class="h-9 px-2 rounded border border-outline font-body text-body-sm">'
            + '<option value="">—</option>' + options.replace('value="' + esc(row.unit_id) + '"', 'value="' + esc(row.unit_id) + '" selected') + '</select></td>'
            + '<td class="py-2 px-2"><input type="number" min="0.0001" step="0.0001" data-field="conversion_to_base" value="' + esc(row.conversion_to_base) + '"'
            + (isBase ? ' readonly' : '') + ' class="w-20 h-9 px-2 rounded border border-outline font-body text-body-sm text-right tabular-nums"></td>'
            + '<td class="py-2 px-2"><input type="text" data-field="barcode" value="' + esc(row.barcode) + '" placeholder="Barcode" class="w-32 h-9 px-2 rounded border border-outline font-body text-body-sm tabular-nums"></td>'
            + '<td class="py-2 px-2 text-center"><input type="radio" name="def_jual" data-field="is_default_sale"' + (row.is_default_sale ? ' checked' : '') + ' class="text-primary"></td>'
            + '<td class="py-2 pl-2 text-center"><input type="radio" name="def_beli" data-field="is_default_purchase"' + (row.is_default_purchase ? ' checked' : '') + ' class="text-primary"></td>'
            + '<td class="py-2 pl-2 text-right"><button type="button" data-remove-unit="' + index + '" aria-label="Hapus satuan" class="w-8 h-8 inline-flex items-center justify-center rounded text-neutral-600 hover:bg-danger-soft hover:text-on-danger-soft"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span></button></td>'
            + '</tr>';
        }).join('');
        els.unitsBody.innerHTML = html;

        els.unitsBody.querySelectorAll('[data-unit-index]').forEach(function (tr) {
          var index = Number(tr.getAttribute('data-unit-index'));
          tr.querySelectorAll('[data-field]').forEach(function (input) {
            input.addEventListener('change', function () {
              var field = input.getAttribute('data-field');
              var row = state.rowUnits[index];
              if (field === 'is_default_sale' || field === 'is_default_purchase') {
                state.rowUnits.forEach(function (r) { r[field] = false; });
                row[field] = input.checked;
              } else if (field === 'conversion_to_base') {
                row[field] = input.value;
              } else {
                row[field] = input.value;
              }
              if (field === 'unit_id') {
                if (Number(row.unit_id) === Number(els.baseUnit.value)) row.conversion_to_base = 1;
                renderUnits();
                renderPriceUnitSelect();
              }
              if (field === 'barcode' && Number(row.unit_id) === Number(els.baseUnit.value)) {
                els.barcode.value = row.barcode;
              }
            });
          });
        });

        els.unitsBody.querySelectorAll('[data-remove-unit]').forEach(function (btn) {
          btn.addEventListener('click', function () {
            state.rowUnits.splice(Number(btn.getAttribute('data-remove-unit')), 1);
            renderUnits();
            renderPriceUnitSelect();
          });
        });
      }

      function renderPriceUnitSelect() {
        var current = state.rowUnits[state.priceUnitIndex] ? state.rowUnits[state.priceUnitIndex].unit_id : '';
        els.priceUnitSelect.innerHTML = state.rowUnits.map(function (row, index) {
          return '<option value="' + index + '"' + (String(index) === String(state.priceUnitIndex) ? ' selected' : '') + '>'
            + esc(unitName(row.unit_id)) + (Number(row.unit_id) === Number(els.baseUnit.value) ? ' (dasar)' : '') + '</option>';
        }).join('');
        if (!els.priceUnitSelect.options.length) {
          els.priceUnitSelect.innerHTML = '<option value="">—</option>';
        } else if (state.rowUnits[state.priceUnitIndex] && String(state.rowUnits[state.priceUnitIndex].unit_id) !== String(current)) {
          state.priceUnitIndex = 0;
          renderPriceUnitSelect();
          return;
        }
        renderPrices();
      }

      function renderPrices() {
        var row = state.rowUnits[state.priceUnitIndex];
        var prices = row ? row.prices : {};
        els.pricesBody.innerHTML = state.priceLevels.map(function (level) {
          var value = prices[level.id] !== undefined ? prices[level.id] : '';
          return '<tr><td class="py-2 font-body text-body-md text-neutral-900">' + esc(level.name) + '</td>'
            + '<td class="py-2 text-right"><input type="number" min="0" step="0.01" data-level-id="' + esc(level.id) + '" value="' + esc(value) + '"'
            + ' placeholder="0" class="w-36 h-9 px-3 rounded border border-outline text-right tabular-nums font-body text-body-md"></td></tr>';
        }).join('');

        els.pricesBody.querySelectorAll('[data-level-id]').forEach(function (input) {
          input.addEventListener('input', function () {
            var active = state.rowUnits[state.priceUnitIndex];
            if (!active) return;
            active.prices[input.getAttribute('data-level-id')] = input.value;
          });
        });
      }

      function showWarnings(warnings) {
        if (!warnings || !warnings.length) {
          els.warnings.classList.add('hidden');
          els.warnings.innerHTML = '';
          return;
        }
        var names = {};
        state.priceLevels.forEach(function (l) { names[l.id] = l.name; });
        els.warnings.innerHTML = '<p class="font-label text-label-sm">Peringatan: harga di bawah modal rata-rata</p><ul class="list-disc pl-5 mt-1">'
          + warnings.map(function (w) {
            return '<li>' + esc(names[w.price_level_id] || w.price_level_id) + ': ' + esc(w.price)
              + (w.cost_per_unit ? ' (modal ' + esc(w.cost_per_unit) + ')' : '') + '</li>';
          }).join('') + '</ul>';
        els.warnings.classList.remove('hidden');
      }

      function payload() {
        return {
          code: els.code.value.trim(),
          name: els.name.value.trim(),
          generic_name: els.generic.value.trim() || null,
          product_category_id: els.category.value ? Number(els.category.value) : null,
          product_group_id: Number(els.group.value),
          base_unit_id: Number(els.baseUnit.value),
          product_type: els.type.value,
          rack_location: els.rack.value.trim() || null,
          min_stock_base: els.minStock.value === '' ? '0' : els.minStock.value,
          is_taxable: els.taxable.checked,
          is_active: els.active.checked,
          units: state.rowUnits.map(function (row) {
            return {
              id: row.id,
              unit_id: Number(row.unit_id),
              conversion_to_base: String(row.conversion_to_base),
              barcode: row.barcode.trim() || null,
              is_default_sale: row.is_default_sale,
              is_default_purchase: row.is_default_purchase,
              prices: Object.keys(row.prices).filter(function (levelId) {
                return row.prices[levelId] !== '' && row.prices[levelId] !== null;
              }).map(function (levelId) {
                return { price_level_id: Number(levelId), price: String(row.prices[levelId]) };
              }),
            };
          }),
        };
      }

      async function loadLookups() {
        var results = await Promise.allSettled([
          SIA.api('/product-categories?per_page=100'),
          SIA.api('/product-groups?per_page=100'),
          SIA.api('/units?per_page=100'),
          SIA.api('/price-levels?per_page=100'),
        ]);
        state.categories = results[0].status === 'fulfilled' ? (results[0].value.data || []) : [];
        state.groups = results[1].status === 'fulfilled' ? (results[1].value.data || []) : [];
        state.units = results[2].status === 'fulfilled' ? (results[2].value.data || []) : [];
        state.priceLevels = results[3].status === 'fulfilled' ? (results[3].value.data || []) : [];

        fillSelect(els.category, state.categories, '— Pilih Kategori —');
        fillSelect(els.group, state.groups, '— Pilih Golongan —');
        fillSelect(els.baseUnit, state.units, '— Pilih Satuan —');
      }

      async function loadProduct() {
        if (!state.id) return;
        var response;
        try {
          response = await SIA.api('/products/' + state.id);
        } catch (error) {
          SIA.notify(SIA.errorMessage(error), true);
          return;
        }
        var p = response.data;
        els.title.textContent = 'Ubah Obat';
        els.breadcrumb.textContent = 'Ubah Obat';
        document.title = 'Ubah Obat';
        els.code.value = p.code || '';
        els.name.value = p.name || '';
        els.generic.value = p.generic_name || '';
        els.category.value = p.product_category_id || '';
        els.group.value = p.product_group_id || '';
        els.baseUnit.value = p.base_unit_id || '';
        els.type.value = p.product_type || 'drug';
        els.rack.value = p.rack_location || '';
        els.minStock.value = p.min_stock_base || '0';
        els.taxable.checked = !!p.is_taxable;
        els.active.checked = !!p.is_active;
        syncControlledNotice();

        state.rowUnits = (p.units || []).map(function (u) {
          var prices = {};
          (u.prices || []).forEach(function (price) { prices[price.price_level_id] = price.price; });
          return newUnitRow(u.unit_id, u.conversion_to_base, u.barcode, u.is_default_sale, u.is_default_purchase, prices, u.id);
        });
        var baseRow = state.rowUnits.find(function (r) { return Number(r.unit_id) === Number(p.base_unit_id); });
        els.barcode.value = baseRow ? (baseRow.barcode || '') : '';
        renderUnits();
        renderPriceUnitSelect();
      }

      els.group.addEventListener('change', syncControlledNotice);
      els.baseUnit.addEventListener('change', ensureBaseUnitRow);
      els.barcode.addEventListener('input', function () {
        var row = state.rowUnits.find(function (r) { return Number(r.unit_id) === Number(els.baseUnit.value); });
        if (row) row.barcode = els.barcode.value.trim();
      });
      els.addUnit.addEventListener('click', function () {
        state.rowUnits.push(newUnitRow('', '', '', false, false, {}));
        renderUnits();
        renderPriceUnitSelect();
      });
      els.priceUnitSelect.addEventListener('change', function () {
        state.priceUnitIndex = Number(els.priceUnitSelect.value) || 0;
        renderPrices();
      });
      els.save.addEventListener('click', async function () {
        try {
          var body = payload();
          if (!body.base_unit_id || !body.units.length ||
              !body.units.some(function (u) { return u.unit_id === body.base_unit_id && Number(u.conversion_to_base) === 1; })) {
            SIA.notify('units wajib memuat tepat satu satuan dasar dengan isi = 1.', true);
            return;
          }
          var response = await SIA.api(state.id ? '/products/' + state.id : '/products', {
            method: state.id ? 'PUT' : 'POST',
            body: JSON.stringify(body),
          });
          showWarnings(response && response.data && response.data.warnings);
          SIA.notify(state.id ? 'Obat berhasil diperbarui.' : 'Obat berhasil ditambahkan.');
          setTimeout(function () { location.href = '{{ route("master.produk") }}'; }, 1200);
        } catch (error) {
          SIA.notify(SIA.errorMessage(error), true);
        }
      });

      (async function init() {
        await loadLookups();
        await loadProduct();
        if (!state.id && state.units.length) {
          els.baseUnit.value = String(state.units[0].id);
          ensureBaseUnitRow();
        }
        renderPriceUnitSelect();
      })();
    })();
    </script>
@endpush
