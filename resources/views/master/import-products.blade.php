@extends('layouts.app')

@section('title', 'Import Data Obat dari Excel')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/import-data-obat.html. Tidak terhubung ke API/database. --}}
    
        <div class="flex flex-col gap-xs">
          <nav aria-label="Breadcrumb" class="flex items-center gap-xs font-body text-body-sm text-neutral-600">
            <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
            <a href="{{ route('master.produk') }}" class="hover:text-primary-dark">Data Obat</a><span aria-hidden="true">/</span>
            <span class="text-neutral-900 font-medium">Import Excel</span>
          </nav>
          <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Import Data Obat dari Excel</h1><div class="mt-md mb-lg p-md rounded-md border border-warning bg-warning-soft"><p class="font-label text-label-sm">Di luar API v1 — tidak memiliki endpoint di api_contract_v1.md</p></div>
        </div>

        <!-- Horizontal Stepper -->
        <nav aria-label="Tahapan Import" class="bg-surface border border-outline rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
          <ol class="grid grid-cols-3 gap-lg">
            <li>
              <a role="button" href="#" onclick="return false;" data-step="1" class="step-tab w-full flex items-center gap-md text-left">
                <span class="w-8 h-8 rounded-full bg-success-soft text-on-success-soft flex items-center justify-center font-label text-label-sm shrink-0">1</span>
                <div>
                  <p class="font-label text-label-sm text-neutral-900">Unggah Berkas</p>
                  <p class="font-body text-body-sm text-neutral-600">Pilih file .xlsx / .csv</p>
                </div>
              </a>
            </li>
            <li>
              <a role="button" href="#" onclick="return false;" data-step="2" class="step-tab w-full flex items-center gap-md text-left">
                <span class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-label text-label-sm shrink-0">2</span>
                <div>
                  <p class="font-label text-label-sm text-primary-dark">Pratinjau &amp; Validasi</p>
                  <p class="font-body text-body-sm text-neutral-600">Periksa baris valid &amp; error</p>
                </div>
              </a>
            </li>
            <li>
              <a role="button" href="#" onclick="return false;" data-step="3" class="step-tab w-full flex items-center gap-md text-left">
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
        <section id="panel-step-1" class="hidden bg-surface border border-outline rounded-md p-2xl shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex-col gap-lg">
          <div class="border-2 border-dashed border-outline rounded-md p-3xl flex flex-col items-center justify-center text-center gap-md bg-background">
            <div class="w-12 h-12 rounded-full bg-primary-soft text-on-primary-soft flex items-center justify-center">
              <span class="material-symbols-outlined text-[24px]" aria-hidden="true">cloud_upload</span>
            </div>
            <div>
              <p class="font-title text-title-lg text-neutral-900">Seret &amp; lepas file Excel di sini</p>
              <p class="font-body text-body-sm text-neutral-600">Format yang didukung: .xlsx, .xls, atau .csv (maksimal 10 MB)</p>
            </div>
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center h-10 px-lg rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">Pilih File</a>
            <a href="#" onclick="return false;" class="font-label text-label-sm text-primary-dark hover:underline">Unduh template Excel (.xlsx)</a>
          </div>
        </section>

        <!-- Step 2: Pratinjau (Active by default) -->
        <section id="panel-step-2" class="flex flex-col gap-lg">
          <!-- Error Summary Card -->
          <div class="bg-warning-soft border border-warning rounded-md p-lg flex flex-wrap items-center justify-between gap-md">
            <div class="flex items-center gap-md">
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
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-background border-b border-outline">
                  <th class="px-lg py-md font-label text-label-sm text-neutral-600">Baris</th>
                  <th class="px-md py-md font-label text-label-sm text-neutral-600">Kode</th>
                  <th class="px-md py-md font-label text-label-sm text-neutral-600">Nama Obat</th>
                  <th class="px-md py-md font-label text-label-sm text-neutral-600">Golongan</th>
                  <th class="px-md py-md font-label text-label-sm text-neutral-600 text-right">Harga Jual</th>
                  <th class="px-lg py-md font-label text-label-sm text-neutral-600">Validasi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline">
                <tr>
                  <td class="px-lg py-md font-body text-body-sm text-neutral-600 tabular-nums">2</td>
                  <td class="px-md py-md font-body text-body-sm text-neutral-900 tabular-nums">OBT-0201</td>
                  <td class="px-md py-md font-body text-body-md text-neutral-900">Bodrex Extra Kaplet</td>
                  <td class="px-md py-md font-body text-body-md text-neutral-600">Obat Bebas</td>
                  <td class="px-md py-md font-body text-body-md text-neutral-900 text-right tabular-nums">Rp 3.500</td>
                  <td class="px-lg py-md"><span class="inline-flex items-center px-md py-xs rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">Valid</span></td>
                </tr>
                <tr class="bg-danger-soft/40">
                  <td class="px-lg py-md font-body text-body-sm text-neutral-600 tabular-nums">3</td>
                  <td class="px-md py-md font-body text-body-sm text-neutral-900 tabular-nums">OBT-0202</td>
                  <td class="px-md py-md font-body text-body-md text-neutral-900">Cefadroxil 500mg</td>
                  <td class="px-md py-md font-body text-body-md text-on-danger-soft">Golongan kosong</td>
                  <td class="px-md py-md font-body text-body-md text-neutral-900 text-right tabular-nums">Rp 12.000</td>
                  <td class="px-lg py-md"><span class="inline-flex items-center px-md py-xs rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm">Error: Golongan wajib diisi</span></td>
                </tr>
                <tr>
                  <td class="px-lg py-md font-body text-body-sm text-neutral-600 tabular-nums">4</td>
                  <td class="px-md py-md font-body text-body-sm text-neutral-900 tabular-nums">OBT-0203</td>
                  <td class="px-md py-md font-body text-body-md text-neutral-900">Neurobion Forte Tablet</td>
                  <td class="px-md py-md font-body text-body-md text-neutral-600">Vitamin</td>
                  <td class="px-md py-md font-body text-body-md text-neutral-900 text-right tabular-nums">Rp 4.500</td>
                  <td class="px-lg py-md"><span class="inline-flex items-center px-md py-xs rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">Valid</span></td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="flex items-center justify-end gap-md">
            <a role="button" href="#" onclick="return false;" onclick="showStep(1)" class="inline-flex items-center justify-center h-10 px-lg rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">Kembali</a>
            <a role="button" href="#" onclick="return false;" onclick="showStep(3)" class="inline-flex items-center justify-center h-10 px-lg rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">Proses Import (148 Baris)</a>
          </div>
        </section>

        <!-- Step 3: Hasil (Hidden by default, toggleable) -->
        <section id="panel-step-3" class="hidden bg-surface border border-outline rounded-md p-2xl shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex-col gap-xl">
          <div class="flex flex-col gap-sm">
            <div class="flex items-center justify-between">
              <span class="font-title text-title-lg text-neutral-900">Proses Import Selesai</span>
              <span class="font-label text-label-sm text-primary-dark tabular-nums">100%</span>
            </div>
            <div class="w-full h-3 rounded-full bg-background overflow-hidden border border-outline">
              <div class="h-full w-full bg-primary rounded-full"></div>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-lg">
            <div class="p-lg rounded-md bg-success-soft border border-outline">
              <p class="font-body text-body-sm text-on-success-soft">Berhasil Diimport</p>
              <p class="font-display text-display-lg text-on-success-soft tabular-nums">148 obat</p>
            </div>
            <div class="p-lg rounded-md bg-danger-soft border border-outline">
              <p class="font-body text-body-sm text-on-danger-soft">Gagal / Dilewati</p>
              <p class="font-display text-display-lg text-on-danger-soft tabular-nums">2 baris</p>
            </div>
          </div>

          <div class="flex items-center justify-end gap-md">
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center h-10 px-lg rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">Unduh Laporan Error</a>
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center h-10 px-lg rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">Selesai</a>
          </div>
        </section>
    <section class="mt-xl border rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-xs">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>Di luar API v1 — tidak ada endpoint impor di api_contract_v1.md</strong></p><p class="font-body text-body-sm text-neutral-600 mt-sm">ERD v3: tabel import_batches dikeluarkan dari Tahap 1 dan menyusul sebagai tabel tambahan. Alur impor yang tampil di mockup belum memiliki kontrak.</p></section>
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
