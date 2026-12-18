@extends('layouts.app')

@section('title', 'Detail Pelanggan')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/detail-pelanggan.html. Tidak terhubung ke API/database. --}}
    
        <!-- Customer Profile Header -->
        <section class="bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-wrap items-center justify-between gap-4">
          <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-full bg-primary-soft text-on-primary-soft flex items-center justify-center font-headline text-headline-lg shrink-0">SW</div>
            <div class="flex flex-col gap-1">
              <div class="flex items-center gap-3">
                <h1 class="font-headline text-headline-lg text-neutral-900">Ny. Sri Wahyuni</h1>
                <span class="px-3 py-1 rounded-full bg-warning-soft text-on-warning-soft font-label text-label-sm">Member Gold</span>
              </div>
              <div class="flex flex-wrap items-center gap-4 font-body text-body-sm text-neutral-600 tabular-nums">
                <span>No. Member: <strong class="text-neutral-900">MBR-2024-0182</strong></span>
                <span>Di luar API v1 — Saldo Poin: <strong class="text-primary-dark">—</strong></span>
              </div>
            </div>
          </div>
          <a role="button" href="{{ route('penjualan.kasir') }}" class="inline-flex items-center gap-2 h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add_shopping_cart</span><span>Transaksi Baru</span>
          </a>
        </section>

        <!-- Underline Tabs -->
        <div class="border-b border-outline flex items-center gap-6">
          <a role="button" href="#" onclick="return false;" data-tab="profil" class="inline-flex items-center justify-center cust-tab pb-3 border-b-2 border-primary font-label text-label-lg text-primary-dark">Profil</a>
          <a role="button" href="{{ route('penjualan.retur') }}" data-tab="riwayat" class="inline-flex items-center justify-center cust-tab pb-3 font-body text-body-md text-neutral-600 hover:text-neutral-900">Riwayat — GET /sales?customer_id</a>
          <a role="button" href="{{ route('resep.pelayanan') }}" data-tab="resep" class="inline-flex items-center justify-center cust-tab pb-3 font-body text-body-md text-neutral-600 hover:text-neutral-900">Resep</a>
          <a role="button" href="#" onclick="return false;" data-tab="catatan" class="inline-flex items-center justify-center cust-tab pb-3 font-body text-body-md text-neutral-600 hover:text-neutral-900">Di luar API v1: catatan pengobatan</a>
          <a role="button" href="#" onclick="return false;" data-tab="poin" class="inline-flex items-center justify-center cust-tab pb-3 font-body text-body-md text-neutral-600 hover:text-neutral-900">Poin</a>
        </div>

        <!-- Tab 1: Profil (Active) -->
        <section id="cust-profil" class="cust-panel grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
          <article class="lg:col-span-7 bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div><p class="text-body-sm text-neutral-600">phone</p><p class="font-label text-label-lg text-neutral-900 tabular-nums mt-1">0812-9845-3310</p></div>
            <div><p class="text-body-sm text-neutral-600">birth_date</p><p class="font-label text-label-lg text-neutral-900 tabular-nums mt-1">14 Mei 1984 (42 tahun)</p></div>
            <div class="sm:col-span-2"><p class="text-body-sm text-neutral-600">Di luar API v1: alamat</p><p class="font-body text-body-md text-neutral-900 mt-1">Jl. Bendungan Hilir Raya No. 28, Tanah Abang, Jakarta Pusat</p></div>
          </article>

          <article class="lg:col-span-5 bg-warning-soft border border-warning rounded-md p-4 sm:p-6 flex items-start gap-3 text-on-warning-soft">
            <span class="material-symbols-outlined text-[24px] shrink-0" aria-hidden="true">warning</span>
            <div class="flex flex-col gap-1">
              <h2 class="font-title text-title-lg">Riwayat Alergi Obat</h2>
              <p class="font-body text-body-md">Alergi berat terhadap antibiotik golongan Penisilin (Amoxicillin, Ampicillin). Timbul ruam kulit dan sesak napas.</p>
            </div>
          </article>
        </section>

        <!-- Tab 2: Riwayat — GET /sales?customer_id (Hidden by default) -->
        <section id="cust-riwayat" class="cust-panel hidden bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
          <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse tabular-nums">
            <thead><tr class="bg-background border-b border-outline"><th class="px-4 py-3 font-label text-label-sm text-neutral-600">No. Struk</th><th class="px-3 py-3 font-label text-label-sm text-neutral-600">Tanggal</th><th class="px-3 py-3 font-label text-label-sm text-neutral-600">Item</th><th class="px-4 py-3 font-label text-label-sm text-neutral-600 text-right">Total</th></tr></thead>
            <tbody class="divide-y divide-outline">
              <tr><td class="px-4 py-3 font-label text-label-sm">INV/20261203/0142</td><td class="px-3 py-3 text-body-sm text-neutral-600">03 Des 2026</td><td class="px-3 py-3 text-body-md">3 item</td><td class="px-4 py-3 text-right font-label text-label-sm">Rp 185.500</td></tr>
            </tbody>
          </table>
              </div>
        </section>

        <!-- Tab 4: Di luar API v1: catatan pengobatan Timeline (Hidden by default) -->
        <section id="cust-catatan" class="cust-panel hidden bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex-col gap-4">
          <h2 class="font-title text-title-lg text-neutral-900">Timeline Di luar API v1: catatan pengobatan</h2>
          <div class="border-l-2 border-primary pl-4 flex flex-col gap-3">
            <div>
              <p class="font-label text-label-sm text-primary-dark tabular-nums">03 Des 2026 • apt. Rina Kusuma, S.Farm</p>
              <p class="font-body text-body-md text-neutral-900 mt-1"><strong>Keluhan:</strong> Sulit tidur dan cemas ringan sejak 1 minggu terakhir.</p>
              <p class="font-body text-body-sm text-neutral-600"><strong>Saran &amp; Tindak Lanjut:</strong> Konsumsi Zypraz 0,5mg malam hari sebelum tidur; kontrol ulang 14 hari.</p>
            </div>
          </div>
        </section>

        <section id="cust-resep" class="cust-panel hidden bg-surface border border-outline rounded-md p-4 sm:p-6"><p class="font-body text-body-md text-neutral-600">Daftar resep aktif: RSP-20261203-041 (dr. Andi Wijaya, Sp.PD).</p></section>
        <section id="cust-poin" class="cust-panel hidden bg-surface border border-outline rounded-md p-4 sm:p-6"><p class="font-body text-body-md text-neutral-600">Riwayat poin: +185 poin dari transaksi INV/20261203/0142.</p></section>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET /customers/{id}; GET /sales?customer_id</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Ny. Sri Wahyuni</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">name</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">customers.name</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">MBR-2024-0182</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">code</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">customers.code</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">0812-9845-3310</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">phone</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">customers.phone</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">14 Mei 1984</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">birth_date</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">customers.birth_date</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">Customer: code*, name*, price_level_id, phone, birth_date, allergy_notes. Riwayat transaksi per pelanggan dari daftar penjualan (transaksi posted).</p><p class="font-body text-body-sm text-neutral-600 mt-2">Field kontrak v1 — Customer: code, name, price_level_id, phone, birth_date, allergy_notes. Riwayat transaksi: GET /sales?customer_id.</p></section>
@endsection

@push('scripts')
    <script>
document.querySelectorAll('.cust-tab').forEach(function (tab) {
      tab.addEventListener('click', function () {
        const target = tab.getAttribute('data-tab');
        document.querySelectorAll('.cust-tab').forEach(function (t) {
          t.className = 'cust-tab pb-3 font-body text-body-md text-neutral-600 hover:text-neutral-900';
        });
        tab.className = 'cust-tab pb-3 border-b-2 border-primary font-label text-label-lg text-primary-dark';
        document.querySelectorAll('.cust-panel').forEach(function (p) {
          p.classList.add('hidden');
        });
        const active = document.getElementById('cust-' + target);
        if (active) active.classList.remove('hidden');
      });
    });
    </script>
@endpush
