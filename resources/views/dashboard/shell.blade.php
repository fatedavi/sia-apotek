@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/dashboard.html. Tidak terhubung ke API/database. --}}
    
        <!-- Page Header -->
        <div class="flex flex-wrap items-end justify-between gap-lg">
          <div class="flex flex-col gap-xs">
            <nav aria-label="Breadcrumb" class="flex items-center gap-xs font-body text-body-sm text-neutral-600">
              <a href="#" onclick="return false;" class="hover:text-primary-dark">Beranda</a>
              <span aria-hidden="true">/</span>
              <span class="text-neutral-900 font-medium">Dashboard</span>
            </nav>
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">Dashboard</h1><div class="mt-md mb-lg p-md rounded-md border border-warning bg-warning-soft"><p class="font-label text-label-sm">Di luar API v1 — tidak memiliki endpoint di api_contract_v1.md</p></div>
            <p data-design-text-token="body-md" class="font-body text-body-md text-neutral-600">
              Ringkasan operasional, stok batch, dan transaksi kasir untuk Cabang Pusat.
            </p>
          </div>

          <!-- Single Primary Action Button -->
          <a role="button" href="{{ route('master.produk-baru') }}" data-component-id="button-with-icon" data-component-data-component-variant="with-icon" type="button" class="inline-flex items-center justify-center gap-sm h-10 px-lg rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            <span data-design-text-token="label-lg">Tambah Obat</span>
          </a>
        </div>

        <!-- Empty State Card -->
        <section data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-surface border border-outline rounded-md p-3xl shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col items-center justify-center text-center min-h-[420px]">
          <div class="w-14 h-14 rounded-full bg-primary-soft text-on-primary-soft flex items-center justify-center mb-lg">
            <span class="material-symbols-outlined text-[28px]" aria-hidden="true">medication</span>
          </div>
          <h2 data-design-text-token="headline-md" class="font-headline text-headline-md text-neutral-900 mb-sm">
            Belum ada data operasional
          </h2>
          <p data-design-text-token="body-md" class="font-body text-body-md text-neutral-600 max-w-md text-pretty">
            Belum ada data. Tambahkan obat pertama Anda untuk mulai mencatat stok batch, pembelian, dan transaksi kasir.
          </p>
        </section>
    <section class="mt-xl border rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-xs">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>Application Shell — bukan endpoint</strong></p><p class="font-body text-body-sm text-neutral-600 mt-sm">Halaman indeks/shell navigasi mockup (seksi mengikuti kontrak: Auth, Platform, Master Data, Produk dan Harga, Stok, Pembelian, Penjualan, Resep, Laporan), bukan fitur/endpoint tersendiri.</p><p class="font-body text-body-sm text-neutral-600 mt-sm">Navigasi sesuai api_contract_v1.md: Auth, Platform, Master Data, Produk dan Harga, Stok, Pembelian, Penjualan, Resep, Laporan (4 endpoint laporan).</p></section>
@endsection

@push('scripts')
    <script>
(function () {
      const sidebar = document.getElementById('app-sidebar');
      const toggleBtn = document.getElementById('sidebar-toggle');
      const toggleIcon = document.getElementById('sidebar-toggle-icon');
      const labels = document.querySelectorAll('.sidebar-label');
      let collapsed = false;

      if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function () {
          collapsed = !collapsed;
          sidebar.classList.toggle('w-60', !collapsed);
          sidebar.classList.toggle('w-16', collapsed);
          labels.forEach(function (el) {
            el.classList.toggle('hidden', collapsed);
          });
          if (toggleIcon) {
            toggleIcon.textContent = collapsed ? 'dock_to_left' : 'dock_to_right';
          }
          toggleBtn.setAttribute('aria-label', collapsed ? 'Bentangkan sidebar' : 'Ciutkan sidebar');
        });
      }

      document.querySelectorAll('.nav-group-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          const group = btn.closest('.nav-group');
          const submenu = group ? group.querySelector('.nav-submenu') : null;
          if (submenu) {
            submenu.classList.toggle('hidden');
          }
        });
      });

      document.addEventListener('keydown', function (e) {
        if (e.key === '/' && document.activeElement.tagName !== 'INPUT') {
          e.preventDefault();
          const search = document.getElementById('global-search');
          if (search) search.focus();
        }
      });
    })();
    </script>
@endpush
