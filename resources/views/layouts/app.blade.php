<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIA Apotek') — SIA Apotek</title>
    <script>(function(){try{var t=localStorage.getItem('sia-theme');if(t==='dark'||(!t&&window.matchMedia('(prefers-color-scheme: dark)').matches)){document.documentElement.classList.add('dark');}}catch(e){}})();</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('layouts.partials.tailwind')
</head>
<body class="bg-background text-on-background font-body antialiased">
<div class="min-h-screen flex bg-background relative">
    <aside class="hidden lg:flex min-h-screen w-60 shrink-0 bg-surface border-r border-outline flex-col justify-between">
        <div>
            <div class="h-14 px-4 border-b border-outline flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-[20px] text-white" aria-hidden="true">local_pharmacy</span></div>
                    <span class="font-title text-title-lg text-neutral-900">SIA Apotek</span>
                </div>
                <span class="w-8 h-8 rounded flex items-center justify-center text-neutral-600" aria-hidden="true"><span class="material-symbols-outlined text-[20px]">dock_to_right</span></span>
            </div>
            <div class="p-3 border-b border-outline">
                <div class="p-2 rounded border border-outline bg-background flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-primary-dark" aria-hidden="true">storefront</span>
                    <div class="min-w-0">
                        <p class="font-label text-label-sm text-neutral-900 truncate">Apotek Sehat Sentosa</p>
                        <p class="font-body text-body-sm text-neutral-600 truncate">Cabang Pusat</p>
                    </div>
                </div>
            </div>
            <nav aria-label="Menu Utama" class="p-2 flex flex-col gap-1">
                @php
                    $navDashboard  = request()->routeIs(['dashboard', 'dashboard.*']);
                    $navPenjualan  = request()->routeIs(['penjualan.*', 'shift.modal']);
                    $navPembelian  = request()->routeIs(['pembelian.*']);
                    $navStok       = request()->routeIs(['inventory.*']);
                    $navResep      = request()->routeIs(['resep.*']);
                    $navMaster     = request()->routeIs(['master.*']);
                    $navKeuangan   = request()->routeIs(['keuangan.*']);
                    $navLaporan    = request()->routeIs(['laporan.*']);
                    $navPengaturan = request()->routeIs(['pengaturan', 'pengguna-dan-peran', 'log-aktivitas']);
                    $navItemBase   = 'flex items-center gap-3 px-3 py-2 rounded border-l-[3px] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring';
                    $navItemActive = 'bg-gradient-to-r from-primary-dark to-primary-deep dark:from-teal-700 dark:to-teal-900 text-white border-l-primary-deep font-label text-label-lg shadow-[0_1px_2px_rgba(15,23,42,0.14)] active:from-primary-deep active:to-primary-deep active:text-white';
                    $navItemIdle   = 'text-neutral-600 font-body text-body-md border-l-transparent hover:bg-primary/10 hover:text-primary-dark dark:hover:text-primary-ring active:bg-teal-800 active:text-white';
                @endphp
                <a href="{{ route('dashboard') }}" {!! $navDashboard ? 'aria-current="page"' : '' !!} class="{{ $navItemBase }} {{ $navDashboard ? $navItemActive : $navItemIdle }}"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">dashboard</span><span>Dashboard</span></a>
                <a href="{{ route('penjualan.kasir') }}" {!! $navPenjualan ? 'aria-current="page"' : '' !!} class="{{ $navItemBase }} {{ $navPenjualan ? $navItemActive : $navItemIdle }}"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">point_of_sale</span><span>Penjualan</span></a>
                <a href="{{ route('pembelian.faktur') }}" {!! $navPembelian ? 'aria-current="page"' : '' !!} class="{{ $navItemBase }} {{ $navPembelian ? $navItemActive : $navItemIdle }}"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">shopping_cart</span><span>Pembelian</span></a>
                <a href="{{ route('inventory.batch') }}" {!! $navStok ? 'aria-current="page"' : '' !!} class="{{ $navItemBase }} {{ $navStok ? $navItemActive : $navItemIdle }}"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">inventory_2</span><span>Stok</span></a>
                <a href="{{ route('resep.pelayanan') }}" {!! $navResep ? 'aria-current="page"' : '' !!} class="{{ $navItemBase }} {{ $navResep ? $navItemActive : $navItemIdle }}"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">prescriptions</span><span>Resep dan Layanan</span></a>
                <a href="{{ route('master.produk') }}" {!! $navMaster ? 'aria-current="page"' : '' !!} class="{{ $navItemBase }} {{ $navMaster ? $navItemActive : $navItemIdle }}"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">database</span><span>Master Data</span></a>
                <a href="{{ route('keuangan.hutang') }}" {!! $navKeuangan ? 'aria-current="page"' : '' !!} class="{{ $navItemBase }} {{ $navKeuangan ? $navItemActive : $navItemIdle }}"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">account_balance_wallet</span><span>Keuangan</span></a>
                <a href="{{ route('laporan.laba-rugi') }}" {!! $navLaporan ? 'aria-current="page"' : '' !!} class="{{ $navItemBase }} {{ $navLaporan ? $navItemActive : $navItemIdle }}"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">bar_chart</span><span>Laporan</span></a>
                <a href="{{ route('pengaturan') }}" {!! $navPengaturan ? 'aria-current="page"' : '' !!} class="{{ $navItemBase }} justify-between {{ $navPengaturan ? $navItemActive : $navItemIdle }}">
                    <span class="flex items-center gap-3"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">settings</span><span>Pengaturan</span></span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $navPengaturan ? 'expand_less' : 'expand_more' }}</span>
                </a>
                @if ($navPengaturan)
                <div class="pl-8 pr-2 py-1 flex flex-col gap-1">
                    <a href="{{ route('pengaturan') }}" class="px-2 py-1 rounded transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring {{ request()->routeIs('pengaturan') ? 'bg-primary/15 text-primary-dark font-label dark:text-primary-ring' : 'text-neutral-600 hover:bg-primary/10 hover:text-primary-dark dark:hover:text-primary-ring active:bg-teal-800 active:text-white' }} font-body text-body-sm">Identitas Apotek</a>
                    <a href="{{ route('pengguna-dan-peran') }}" class="px-2 py-1 rounded transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring {{ request()->routeIs('pengguna-dan-peran') ? 'bg-primary/15 text-primary-dark font-label dark:text-primary-ring' : 'text-neutral-600 hover:bg-primary/10 hover:text-primary-dark dark:hover:text-primary-ring active:bg-teal-800 active:text-white' }} font-body text-body-sm">Pengguna dan Peran</a>
                    <a href="{{ route('log-aktivitas') }}" class="px-2 py-1 rounded transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring {{ request()->routeIs('log-aktivitas') ? 'bg-primary/15 text-primary-dark font-label dark:text-primary-ring' : 'text-neutral-600 hover:bg-primary/10 hover:text-primary-dark dark:hover:text-primary-ring active:bg-teal-800 active:text-white' }} font-body text-body-sm">Log Aktivitas</a>
                </div>
                @endif
            </nav>
        </div>
        <div class="p-3 border-t border-outline flex flex-col gap-2">
            <div class="flex items-center gap-2 p-2 rounded bg-background">
                <div class="w-9 h-9 rounded-full bg-primary-soft text-on-primary-soft flex items-center justify-center font-label text-label-sm shrink-0">RK</div>
                <div class="min-w-0">
                    <p class="font-label text-label-sm text-neutral-900 truncate">apt. Rina Kusuma</p>
                    <p class="font-body text-body-sm text-neutral-600 truncate">Apoteker (APJ)</p>
                </div>
            </div>
            <a href="{{ route('login') }}" class="w-full flex items-center gap-3 px-3 py-2 rounded text-neutral-600 hover:bg-danger-soft hover:text-on-danger-soft font-label text-label-sm"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span><span>Keluar</span></a>
        </div>
    </aside>

    <div class="flex-1 min-w-0 flex flex-col">
        <header class="min-h-14 bg-surface border-b border-outline px-6 py-2 flex flex-wrap items-center justify-between gap-4 sticky top-0 z-10">
            <div class="relative flex items-center w-full max-w-md min-w-[220px] flex-1">
                <span class="material-symbols-outlined text-[18px] text-neutral-400 absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                <input type="search" placeholder="Cari obat, pelanggan, no. faktur (/)" aria-label="Cari obat, pelanggan, no. faktur" class="w-full h-9 pl-11 pr-4 rounded border border-outline bg-background font-body text-body-md">
            </div>
            <div class="flex items-center gap-4 shrink-0 ml-auto">
                <span class="inline-flex items-center justify-center gap-1 h-9 px-3 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm"><span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span><span>Shift Buka</span></span>
                <a href="{{ route('shift.modal') }}" role="button" class="hidden md:inline-flex items-center justify-center h-9 px-3 rounded border border-outline bg-surface font-label text-label-sm text-neutral-900 hover:bg-background">Tutup Shift</a>
                <a href="#" role="button" aria-label="Notifikasi" class="relative w-9 h-9 inline-flex items-center justify-center rounded text-neutral-600 hover:bg-background">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">notifications</span>
                    <span class="absolute -top-0.5 -right-0.5 inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full bg-danger text-on-danger font-label text-label-sm tabular-nums">3</span>
                </a>
                
                <button type="button" data-theme-toggle aria-pressed="false" aria-label="Aktifkan mode gelap" class="w-9 h-9 inline-flex items-center justify-center rounded text-neutral-600 hover:bg-primary/10 hover:text-primary-dark dark:hover:text-primary-ring focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring transition-colors">
                    <span class="dark:hidden"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">dark_mode</span></span>
                    <span class="hidden dark:block"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">light_mode</span></span>
                </button>
                <div class="h-5 w-px bg-outline" aria-hidden="true"></div>
                <span class="hidden md:inline font-label text-label-sm text-neutral-900">Cabang Pusat</span>
                <div class="w-9 h-9 rounded-full bg-primary-soft text-on-primary-soft inline-flex items-center justify-center font-label text-label-sm shrink-0">RK</div>
            </div>
        </header>

        <main class="flex-1 p-6 max-w-[1440px] w-full mx-auto flex flex-col gap-4">
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
<script>(function(){function sync(){var d=document.documentElement.classList.contains('dark');document.querySelectorAll('[data-theme-toggle]').forEach(function(b){b.setAttribute('aria-pressed',d?'true':'false');b.setAttribute('aria-label',d?'Aktifkan mode terang':'Aktifkan mode gelap');});}document.addEventListener('click',function(e){var t=e.target;var b=t&&typeof t.closest==='function'?t.closest('[data-theme-toggle]'):null;if(!b)return;var d=document.documentElement.classList.toggle('dark');try{localStorage.setItem('sia-theme',d?'dark':'light');}catch(err){}sync();});sync();})();</script>
</body>
</html>
