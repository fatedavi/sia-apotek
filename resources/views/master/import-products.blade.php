@extends('layouts.app')

@section('title', 'Import Data Obat dari Excel')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/import-data-obat.html. Tidak terhubung ke API/database. --}}
    
        <div class="flex flex-col gap-1">
          <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
            <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
            <a href="{{ route('master.produk') }}" class="hover:text-primary-dark">Data Obat</a><span aria-hidden="true">/</span>
            <span class="text-neutral-900 font-medium">Import Excel</span>
          </nav>
          <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Import Data Obat dari Excel</h1><div class="mt-3 mb-4 p-3 rounded-md border border-warning bg-warning-soft"><p class="font-label text-label-sm">Di luar API v1 — tidak memiliki endpoint di api_contract_v1.md</p></div>
        </div>

        <!-- Horizontal Stepper -->
        <nav aria-label="Tahapan Import" class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
          <ol class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <li>
              <a role="button" href="#" onclick="return false;" data-step="1" class="step-tab w-full flex items-center gap-3 text-left">
                <span class="w-8 h-8 rounded-full bg-success-soft text-on-success-soft flex items-center justify-center font-label text-label-sm shrink-0">1</span>
                <div>
                  <p class="font-label text-label-sm text-neutral-900">Unggah Berkas</p>
                  <p class="font-body text-body-sm text-neutral-600">Pilih file .xlsx / .csv</p>
                </div>
              </a>
            </li>
            <li>
              <a role="button" href="#" onclick="return false;" data-step="2" class="step-tab w-full flex items-center gap-3 text-left">
                <span class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-label text-label-sm shrink-0">2</span>
                <div>
                  <p class="font-label text-label-sm text-primary-dark">Pratinjau &amp; Validasi</p>
                  <p class="font-body text-body-sm text-neutral-600">Periksa baris valid &amp; error</p>
                </div>
              </a>
            </li>
            <li>
              <a role="button" href="#" onclick="return false;" data-step="3" class="step-tab w-full flex items-center gap-3 text-left">
                <span class="w-8 h-8 rounded-full bg-background border border-outline text-neutral-600 flex items-center justify-center font-label text-label-sm shrink-0">3</span>
                <div>
                  <p class="font-label text-label-sm text-neutral-600">Hasil Import</p>
                  <p class="font-body text-body-sm text-neutral-600">Ringkasan berhasil &amp; gagal</p>
                </div>
              </a>
            </li>
          </ol>
        </nav>

        <!-- Step 1: Unggah (Hidden by default, toggleable) -->
        <section id="panel-step-1" class="hidden bg-surface border border-outline rounded-md p-8 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex-col gap-4">
          <div class="border-2 border-dashed border-outline rounded-md p-12 flex flex-col items-center justify-center text-center gap-3 bg-background">
            <div class="w-12 h-12 rounded-full bg-primary-soft text-on-primary-soft flex items-center justify-center">
              <span class="material-symbols-outlined text-[24px]" aria-hidden="true">cloud_upload</span>
            </div>
            <div>
              <p class="font-title text-title-lg text-neutral-900">Seret &amp; lepas file Excel di sini</p>
              <p class="font-body text-body-sm text-neutral-600">Format yang didukung: .xlsx, .xls, atau .csv (maksimal 10 MB)</p>
            </div>
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">Pilih File</a>
            <a href="#" onclick="return false;" class="font-label text-label-sm text-primary-dark hover:underline">Unduh template Excel (.xlsx)</a>
          </div>
        </section>

        <!-- Step 2: Pratinjau (Active by default) -->
        <section id="panel-step-2" class="flex flex-col gap-4">
          <!-- Error Summary Card -->
          <div class="bg-warning-soft border border-warning rounded-md p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
              <span class="material-symbols-outlined text-[24px] text-on-warning-soft" aria-hidden="true">warning</span>
              <div>
                <p class="font-label text-label-lg text-neutral-900 tabular-nums">148 baris siap diimport • 2 baris memiliki error validasi</p>
                <p class="font-body text-body-sm text-neutral-600">Baris error akan dilewati atau dapat diperbaiki pada file Excel lalu diunggah ulang.</p>
              </div>
            </div>
            <a href="#" onclick="return false;" class="font-label text-label-sm text-primary-dark hover:underline">Unduh template</a>
          </div>

          <!-- Preview Table -->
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
              <tbody class="divide-y divide-outline">
                <tr>
                  <td class="px-4 py-3 font-body text-body-sm text-neutral-600 tabular-nums">2</td>
                  <td class="px-3 py-3 font-body text-body-sm text-neutral-900 tabular-nums">OBT-0201</td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900">Bodrex Extra Kaplet</td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-600">Obat Bebas</td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900 text-right tabular-nums">Rp 3.500</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center px-3 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">Valid</span></td>
                </tr>
                <tr class="bg-danger-soft/40">
                  <td class="px-4 py-3 font-body text-body-sm text-neutral-600 tabular-nums">3</td>
                  <td class="px-3 py-3 font-body text-body-sm text-neutral-900 tabular-nums">OBT-0202</td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900">Cefadroxil 500mg</td>
                  <td class="px-3 py-3 font-body text-body-md text-on-danger-soft">Golongan kosong</td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900 text-right tabular-nums">Rp 12.000</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center px-3 py-1 rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm">Error: Golongan wajib diisi</span></td>
                </tr>
                <tr>
                  <td class="px-4 py-3 font-body text-body-sm text-neutral-600 tabular-nums">4</td>
                  <td class="px-3 py-3 font-body text-body-sm text-neutral-900 tabular-nums">OBT-0203</td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900">Neurobion Forte Tablet</td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-600">Vitamin</td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900 text-right tabular-nums">Rp 4.500</td>
                  <td class="px-4 py-3"><span class="inline-flex items-center px-3 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">Valid</span></td>
                </tr>
              </tbody>
            </table>
              </div>
          </div>

          <div class="flex items-center justify-end gap-3">
            <a role="button" href="#" onclick="return false;" onclick="showStep(1)" class="inline-flex items-center justify-center h-10 px-4 rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">Kembali</a>
            <a role="button" href="#" onclick="return false;" onclick="showStep(3)" class="inline-flex items-center justify-center h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">Proses Import (148 Baris)</a>
          </div>
        </section>

        <!-- Step 3: Hasil (Hidden by default, toggleable) -->
        <section id="panel-step-3" class="hidden bg-surface border border-outline rounded-md p-8 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex-col gap-6">
          <div class="flex flex-col gap-2">
            <div class="flex items-center justify-between">
              <span class="font-title text-title-lg text-neutral-900">Proses Import Selesai</span>
              <span class="font-label text-label-sm text-primary-dark tabular-nums">100%</span>
            </div>
            <div class="w-full h-3 rounded-full bg-background overflow-hidden border border-outline">
              <div class="h-full w-full bg-primary rounded-full"></div>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-4 rounded-md bg-success-soft border border-outline">
              <p class="font-body text-body-sm text-on-success-soft">Berhasil Diimport</p>
              <p class="font-display text-display-lg text-on-success-soft tabular-nums">148 obat</p>
            </div>
            <div class="p-4 rounded-md bg-danger-soft border border-outline">
              <p class="font-body text-body-sm text-on-danger-soft">Gagal / Dilewati</p>
              <p class="font-display text-display-lg text-on-danger-soft tabular-nums">2 baris</p>
            </div>
          </div>

          <div class="flex items-center justify-end gap-3">
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center h-10 px-4 rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">Unduh Laporan Error</a>
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">Selesai</a>
          </div>
        </section>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>Di luar API v1 — tidak ada endpoint impor di api_contract_v1.md</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Pilih file .xlsx / .csv</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">file_name</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">import_batches.file_name</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Pratinjau &amp; Validasi</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">validation</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">import_batches.validation</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">ERD v3: tabel import_batches dikeluarkan dari Tahap 1 dan menyusul sebagai tabel tambahan. Alur impor yang tampil di mockup belum memiliki kontrak.</p></section>
@endsection

@push('scripts')
    <script>
function showStep(step) {
      [1, 2, 3].forEach(function (s) {
        const panel = document.getElementById('panel-step-' + s);
        if (panel) {
          panel.classList.toggle('hidden', s !== step);
          if (s === step && (s === 1 || s === 3)) panel.classList.add('flex');
        }
      });
    }
    document.querySelectorAll('.step-tab').forEach(function (btn) {
      btn.addEventListener('click', function () {
        showStep(parseInt(btn.getAttribute('data-step'), 10));
      });
    });
    </script>
@endpush
