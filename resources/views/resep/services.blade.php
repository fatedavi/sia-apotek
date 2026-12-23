@extends('layouts.app')

@section('title', 'Pelayanan Resep')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/pelayanan-resep.html. Tidak terhubung ke API/database. --}}
    
        <div class="flex flex-wrap items-end justify-between gap-4">
          <div class="flex flex-col gap-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
              <a href="{{ route('dashboard.shell') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
              <a href="#" onclick="return false;" class="hover:text-primary-dark">Resep dan Layanan</a><span aria-hidden="true">/</span>
              <span class="text-neutral-900 font-medium">Pelayanan Resep</span>
            </nav>
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Pelayanan Resep</h1>
          </div>

          <div class="flex items-center gap-3">
            <a role="button" href="{{ route('master.produk-baru') }}" class="inline-flex items-center gap-2 h-10 px-3 rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span><span>Tambah Obat</span>
            </a>
            <a role="button" href="{{ route('dashboard.shell') }}" class="inline-flex items-center gap-2 h-10 px-3 rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">science</span><span>Di luar API v1: tambah racikan</span>
            </a>
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center gap-2 h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">
              <span>Selesaikan (status: dispensed)</span>
            </a>
          </div>
        </div>

        <!-- Purple Controlled Drug Notice -->
        <div role="status" class="bg-controlled-soft border border-controlled/30 rounded-md px-4 py-3 flex items-center gap-3 text-on-controlled-soft">
          <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">verified_user</span>
          <span class="font-label text-label-lg">Resep mengandung obat Golongan Psikotropika — wajib verifikasi Apoteker (APJ) dan dicatat pada laporan khusus.</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
          <!-- Left Card: Data Resep (4 cols) -->
          <section class="lg:col-span-4 bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-3">
            <h2 class="font-title text-title-lg text-neutral-900 pb-2 border-b border-outline">Data Resep</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">prescription_number</span>
                <input id="prescriptions--prescription_number" name="prescription_number" type="text" value="RSP-20261203-041" class="h-10 px-3 rounded border border-outline font-body text-body-sm tabular-nums">
              </label>
              <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">Tanggal</span>
                <input id="prescriptions--prescription_date" name="prescription_date" type="date" value="2026-12-03" class="h-10 px-3 rounded border border-outline font-body text-body-sm tabular-nums">
              </label>
            </div>
            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-neutral-900">Dokter &amp; No. SIP</span>
              <input id="prescriptions--doctor_id" name="doctor_id" type="text" value="dr. Andi Wijaya, Sp.PD (SIP: 446/2025)" class="h-10 px-3 rounded border border-outline font-body text-body-sm">
            </label>
            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-neutral-900">Pasien</span>
              <input id="prescriptions--customer_id" name="customer_id" type="text" value="Ny. Sri Wahyuni (42 th)" class="h-10 px-3 rounded border border-outline font-body text-body-sm">
            </label>

            <!-- Amber Allergy Warning -->
            <div class="bg-warning-soft border border-warning rounded p-3 flex items-start gap-2 text-on-warning-soft">
              <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">warning</span>
              <div>
                <p class="font-label text-label-sm">Peringatan Alergi Pasien</p>
                <p class="font-body text-body-sm">Alergi terhadap antibiotik golongan Penisilin.</p>
              </div>
            </div>

            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-neutral-900">pharmacist_id</span>
              <input id="prescriptions--pharmacist_id" name="pharmacist_id" type="text" value="apt. Rina Kusuma, S.Farm" class="h-10 px-3 rounded border border-outline bg-background font-body text-body-sm">
            </label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">Sumber Resep</span>
                <select id="prescriptions--source" name="source" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-sm">
                  <option selected>Kertas</option>
                  <option>Elektronik</option>
                  <option>Dokter Online</option>
                </select>
              </label>
              <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">Iter</span>
                <input id="prescriptions--iteration" name="iteration" type="number" value="0" class="h-10 px-3 rounded border border-outline text-right tabular-nums font-body text-body-sm">
              </label>
            </div>
          </section>

          <!-- Right Area: R/ Items (8 cols) -->
          <div class="lg:col-span-8 flex flex-col gap-4">
            <!-- R/ 1: Obat Jadi + Controlled Badge + FEFO Batch Picker -->
            <article class="bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-3">
              <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                  <span class="px-2 py-1 rounded bg-primary-soft text-on-primary-soft font-label text-label-sm">R/ 1</span>
                  <h3 class="font-title text-title-lg text-neutral-900">Zypraz 0,5mg Tablet</h3>
                  <span class="px-3 py-1 rounded-full bg-controlled-soft text-on-controlled-soft font-label text-label-sm">Psikotropika</span>
                </div>
                <span class="font-label text-label-lg text-neutral-900 tabular-nums">10 Tablet • Rp 68.000</span>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-background border border-outline rounded p-3">
                <label class="flex flex-col gap-1">
                  <span class="font-label text-label-sm text-neutral-900">Di luar API v1: pilih batch</span>
                  <select id="non_v1--batch_picker" name="batch_picker" class="h-9 px-2 rounded border border-outline bg-surface font-body text-body-sm tabular-nums">
                    <option selected>Batch B260811 • ED 15 Agu 2027 (FEFO) • Stok: 120</option>
                    <option>Batch B261102 • ED 20 Nov 2027 • Stok: 80</option>
                  </select>
                </label>
                <label class="flex flex-col gap-1">
                  <span class="font-label text-label-sm text-neutral-900">Di luar API v1: signa</span>
                  <input id="non_v1--signa" name="signa" type="text" value="1 x 1 tablet malam sebelum tidur" class="h-9 px-2 rounded border border-outline bg-surface font-body text-body-sm">
                </label>
              </div>
            </article>

            <!-- R/ 2: Racikan (Expandable with bahan table, jumlah bungkus, tuslah, embalase) -->
            <article class="bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-3">
              <div class="flex flex-wrap items-center justify-between gap-3 pb-2 border-b border-outline">
                <div class="flex items-center gap-2">
                  <span class="px-2 py-1 rounded bg-primary-soft text-on-primary-soft font-label text-label-sm">R/ 2</span>
                  <h3 class="font-title text-title-lg text-neutral-900">Racikan: Puyer Batuk &amp; Demam</h3>
                  <span class="px-3 py-1 rounded-full bg-info-soft text-on-info-soft font-label text-label-sm tabular-nums">15 Bungkus</span>
                </div>
                <span class="font-label text-label-lg text-neutral-900 tabular-nums">Rp 42.500</span>
              </div>

              <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="border-b border-outline">
                    <th class="py-1 font-label text-label-sm text-neutral-600">Bahan Obat</th>
                    <th class="py-1 font-label text-label-sm text-neutral-600">Di luar API v1: batch</th>
                    <th class="py-1 font-label text-label-sm text-neutral-600 text-right">Qty</th>
                    <th class="py-1 font-label text-label-sm text-neutral-600 text-right">Subtotal</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline tabular-nums">
                  <tr>
                    <td class="py-2 font-body text-body-sm text-neutral-900">Paracetamol 500mg Tablet</td>
                    <td class="py-2 font-body text-body-sm text-neutral-600">S260412 (ED Feb 2027)</td>
                    <td class="py-2 text-right font-body text-body-sm">8 Tablet</td>
                    <td class="py-2 text-right font-body text-body-sm">Rp 8.000</td>
                  </tr>
                  <tr>
                    <td class="py-2 font-body text-body-sm text-neutral-900">Ambroxol 30mg Tablet</td>
                    <td class="py-2 font-body text-body-sm text-neutral-600">A260901 (ED Sep 2027)</td>
                    <td class="py-2 text-right font-body text-body-sm">10 Tablet</td>
                    <td class="py-2 text-right font-body text-body-sm">Rp 15.000</td>
                  </tr>
                  <tr>
                    <td class="py-2 font-body text-body-sm text-neutral-900">Cetirizine 10mg Tablet</td>
                    <td class="py-2 font-body text-body-sm text-neutral-600">C260110 (ED Okt 2027)</td>
                    <td class="py-2 text-right font-body text-body-sm">5 Tablet</td>
                    <td class="py-2 text-right font-body text-body-sm">Rp 14.500</td>
                  </tr>
                </tbody>
              </table>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2 border-t border-outline tabular-nums">
                <div class="bg-background rounded p-2 flex justify-between text-body-sm"><span class="text-neutral-600">Jumlah Bungkus</span><span class="font-semibold">15</span></div>
                <div class="bg-background rounded p-2 flex justify-between text-body-sm"><span class="text-neutral-600">Tuslah</span><span class="font-semibold">Rp 3.000</span></div>
                <div class="bg-background rounded p-2 flex justify-between text-body-sm"><span class="text-neutral-600">Embalase</span><span class="font-semibold">Rp 2.000</span></div>
              </div>
            </article>
          </div>
        </div>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET/POST/PUT /prescriptions; POST /prescriptions/{id}/cancel</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">RSP-20261203-041</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">prescription_number</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">prescriptions.prescription_number</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">2026-12-03</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">prescription_date</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">prescriptions.prescription_date</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">dr. Andi Wijaya, Sp.PD (SIP: 446/2025)</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">doctor_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">prescriptions.doctor_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Ny. Sri Wahyuni (42 th)</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">customer_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">prescriptions.customer_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">apt. Rina Kusuma, S.Farm</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">pharmacist_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">prescriptions.pharmacist_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Kertas</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">source</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">prescriptions.source</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">0</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">iteration</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">prescriptions.iteration</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Zypraz 0,5mg Tablet</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_name</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">products.name</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Batch B260811 • ED 15 Agu 2027 (FEFO) • Stok: 120</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">batch_picker</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">non_v1.batch_picker</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">1 x 1 tablet malam sebelum tidur</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">signa</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">non_v1.signa</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">PrescriptionInput: prescription_number, prescription_date*, doctor_id*, customer_id*, pharmacist_id*, source (paper|electronic). Status open|dispensed|canceled. Resep berubah menjadi dispensed saat penjualan resep di-posting.</p><p class="font-body text-body-sm text-neutral-600 mt-2">Field kontrak v1 — PrescriptionInput: prescription_number, prescription_date, doctor_id, customer_id, pharmacist_id, source. Item: product_unit_id, qty, unit_price. Status: open|dispensed|canceled.</p></section>
@endsection
