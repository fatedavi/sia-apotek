@extends('layouts.app')

@section('title', 'Super Admin Apotek')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/super-admin.html. Tidak terhubung ke API/database. --}}
    
        <div class="flex flex-wrap items-end justify-between gap-3">
          <div class="flex flex-col gap-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
              <a href="#" onclick="return false;" class="hover:text-primary-dark">Platform</a><span aria-hidden="true">/</span>
              <span class="text-neutral-900 font-medium">Apotek</span>
            </nav>
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Manajemen Apotek</h1><div class="mt-3 mb-4 p-3 rounded-md border border-warning bg-warning-soft"><p class="font-label text-label-sm">Di luar API v1 — tidak memiliki endpoint di api_contract_v1.md</p></div>
            <p class="font-body text-body-md text-neutral-600">Kelola tenant apotek, paket langganan, masa aktif, dan status operasional.</p>
          </div>
          <a role="button" href="#" onclick="return false;" id="openAddApotek" class="h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg inline-flex items-center gap-2 hover:bg-primary-dark">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            <span>Tambah Apotek</span>
          </a>
        </div>

        <!-- 4 KPI Tiles -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-stretch">
          <article class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col justify-between gap-2">
            <span class="font-label text-label-sm text-neutral-600">Total Apotek</span>
            <p class="font-display text-display-lg text-neutral-900 tabular-nums">148</p>
            <span class="font-body text-body-sm text-on-success-soft">+12 apotek bulan ini</span>
          </article>
          <article class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col justify-between gap-2">
            <span class="font-label text-label-sm text-neutral-600">Aktif</span>
            <p class="font-display text-display-lg text-neutral-900 tabular-nums">112</p>
            <span class="font-body text-body-sm text-neutral-600">75,7% dari total tenant</span>
          </article>
          <article class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col justify-between gap-2">
            <span class="font-label text-label-sm text-neutral-600">Percobaan</span>
            <p class="font-display text-display-lg text-neutral-900 tabular-nums">27</p>
            <span class="font-body text-body-sm text-on-warning-soft">9 berakhir minggu ini</span>
          </article>
          <article class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col justify-between gap-2">
            <span class="font-label text-label-sm text-neutral-600">Ditangguhkan</span>
            <p class="font-display text-display-lg text-neutral-900 tabular-nums">9</p>
            <span class="font-body text-body-sm text-on-danger-soft">Menunggu pelunasan</span>
          </article>
        </section>

        <!-- Tenant Table -->
        <section class="bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
          <div class="p-4 border-b border-outline flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3">
              <select id="subscriptions--plan_id" name="plan_id" class="h-9 px-3 rounded border border-outline bg-surface font-body text-body-sm">
                <option>Semua Paket</option>
                <option>Starter</option>
                <option>Pro</option>
                <option>Enterprise</option>
              </select>
              <select id="tenants--status" name="status" class="h-9 px-3 rounded border border-outline bg-surface font-body text-body-sm">
                <option>Semua Status</option>
                <option>Aktif</option>
                <option>Percobaan</option>
                <option>Ditangguhkan</option>
              </select>
            </div>
            <span class="font-body text-body-sm text-neutral-600 tabular-nums">Menampilkan 5 dari 148 apotek</span>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-background border-b border-outline">
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600 uppercase">Kode</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600 uppercase">Nama Apotek</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600 uppercase">Paket</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600 uppercase">Masa Aktif</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600 uppercase text-right">Jumlah Pengguna</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600 uppercase">Status</th>
                  <th class="px-3 py-3 font-label text-label-sm text-neutral-600 uppercase text-right">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline">
                <tr class="hover:bg-background">
                  <td class="px-3 py-3 font-label text-label-sm text-neutral-900 tabular-nums">APT-001</td>
                  <td class="px-3 py-3"><p class="font-label text-label-sm text-neutral-900">Apotek Sehat Sentosa</p><p class="font-body text-body-sm text-neutral-600">Jakarta Pusat • 3 cabang</p></td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900">Enterprise</td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900 tabular-nums">31 Des 2026</td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900 text-right tabular-nums">24</td>
                  <td class="px-3 py-3"><span class="inline-flex items-center px-2 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">Aktif</span></td>
                  <td class="px-3 py-3 text-right relative">
                    <a role="button" href="{{ route('dashboard.shell') }}" class="kebab-btn w-8 h-8 rounded hover:bg-background inline-flex items-center justify-center text-neutral-600" aria-label="Menu aksi Apotek Sehat Sentosa">
                      <span class="material-symbols-outlined text-[20px]" aria-hidden="true">more_vert</span>
                    </a>
                    <div class="kebab-menu hidden absolute right-3 top-12 w-40 bg-surface border border-outline rounded-md shadow-[0_10px_30px_rgba(15,23,42,0.15)] py-1 z-20 text-left">
                      <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center w-full px-3 py-2 text-body-sm text-neutral-900 hover:bg-background text-left">Lihat</a>
                      <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center w-full px-3 py-2 text-body-sm text-neutral-900 hover:bg-background text-left">Perpanjang</a>
                      <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center w-full px-3 py-2 text-body-sm text-on-danger-soft hover:bg-danger-soft text-left">Tangguhkan</a>
                    </div>
                  </td>
                </tr>
                <tr class="hover:bg-background">
                  <td class="px-3 py-3 font-label text-label-sm text-neutral-900 tabular-nums">APT-042</td>
                  <td class="px-3 py-3"><p class="font-label text-label-sm text-neutral-900">Apotek Medika Farma</p><p class="font-body text-body-sm text-neutral-600">Bandung • 2 cabang</p></td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900">Pro</td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900 tabular-nums">18 Feb 2027</td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900 text-right tabular-nums">12</td>
                  <td class="px-3 py-3"><span class="inline-flex items-center px-2 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">Aktif</span></td>
                  <td class="px-3 py-3 text-right relative">
                    <a role="button" href="{{ route('dashboard.shell') }}" class="kebab-btn w-8 h-8 rounded hover:bg-background inline-flex items-center justify-center text-neutral-600" aria-label="Menu aksi Apotek Medika Farma"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">more_vert</span></a>
                  </td>
                </tr>
                <tr class="hover:bg-background">
                  <td class="px-3 py-3 font-label text-label-sm text-neutral-900 tabular-nums">APT-139</td>
                  <td class="px-3 py-3"><p class="font-label text-label-sm text-neutral-900">Apotek Harmoni Husada</p><p class="font-body text-body-sm text-neutral-600">Surabaya • 1 cabang</p></td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900">Pro</td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900 tabular-nums">10 Des 2026</td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900 text-right tabular-nums">5</td>
                  <td class="px-3 py-3"><span class="inline-flex items-center px-2 py-1 rounded-full bg-warning-soft text-on-warning-soft font-label text-label-sm">Percobaan</span></td>
                  <td class="px-3 py-3 text-right relative">
                    <a role="button" href="{{ route('dashboard.shell') }}" class="kebab-btn w-8 h-8 rounded hover:bg-background inline-flex items-center justify-center text-neutral-600" aria-label="Menu aksi Apotek Harmoni Husada"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">more_vert</span></a>
                  </td>
                </tr>
                <tr class="hover:bg-background">
                  <td class="px-3 py-3 font-label text-label-sm text-neutral-900 tabular-nums">APT-088</td>
                  <td class="px-3 py-3"><p class="font-label text-label-sm text-neutral-900">Apotek Nusantara Jaya</p><p class="font-body text-body-sm text-neutral-600">Semarang • 1 cabang</p></td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900">Starter</td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900 tabular-nums">22 Nov 2026</td>
                  <td class="px-3 py-3 font-body text-body-md text-neutral-900 text-right tabular-nums">4</td>
                  <td class="px-3 py-3"><span class="inline-flex items-center px-2 py-1 rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm">Ditangguhkan</span></td>
                  <td class="px-3 py-3 text-right relative">
                    <a role="button" href="{{ route('dashboard.shell') }}" class="kebab-btn w-8 h-8 rounded hover:bg-background inline-flex items-center justify-center text-neutral-600" aria-label="Menu aksi Apotek Nusantara Jaya"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">more_vert</span></a>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>Di luar API v1 — tidak ada endpoint super admin</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Semua Paket</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">plan_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">subscriptions.plan_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Semua Status</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">status</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">tenants.status</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">ERD v3: platform_admins dikeluarkan dari Tahap 1; super admin dibuat lewat seeder/artisan dan kembali bersama modul SaaS (plans, subscriptions). Izin operasional tetap per-tenant lewat roles/permissions.</p></section>
@endsection

@push('scripts')
    <script>
const drawer = document.getElementById('addApotekDrawer');
    document.getElementById('openAddApotek').addEventListener('click', function () {
      drawer.classList.remove('hidden');
      drawer.classList.add('flex');
    });
    ['closeAddApotek', 'cancelAddApotek', 'saveAddApotek'].forEach(function (id) {
      document.getElementById(id).addEventListener('click', function () {
        drawer.classList.add('hidden');
        drawer.classList.remove('flex');
      });
    });
    document.querySelectorAll('.kebab-btn').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.stopPropagation();
        const menu = btn.nextElementSibling;
        if (menu) menu.classList.toggle('hidden');
      });
    });
    </script>
@endpush
