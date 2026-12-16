<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIA Apotek') — SIA Apotek</title>
    @include('layouts.partials.tailwind')
</head>
<body class="bg-background text-on-background font-body antialiased">
<div class="min-h-screen flex bg-background relative">
    <aside class="hidden lg:flex min-h-screen w-60 shrink-0 bg-surface border-r border-outline flex-col justify-between">
        <div>
            <div class="h-14 px-lg border-b border-outline flex items-center justify-between gap-sm">
                <div class="flex items-center gap-sm">
                    <div class="w-8 h-8 rounded bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-[20px] text-surface" aria-hidden="true">local_pharmacy</span></div>
                    <span class="font-title text-title-lg text-neutral-900">SIA Apotek</span>
                </div>
                <span class="w-8 h-8 rounded flex items-center justify-center text-neutral-600" aria-hidden="true"><span class="material-symbols-outlined text-[20px]">dock_to_right</span></span>
            </div>
            <div class="p-md border-b border-outline">
                <div class="p-sm rounded border border-outline bg-background flex items-center gap-sm">
                    <span class="material-symbols-outlined text-[18px] text-primary-dark" aria-hidden="true">storefront</span>
                    <div class="min-w-0">
                        <p class="font-label text-label-sm text-neutral-900 truncate">Apotek Sehat Sentosa</p>
                        <p class="font-body text-body-sm text-neutral-600 truncate">Cabang Pusat</p>
                    </div>
                </div>
            </div>
            <nav aria-label="Menu Utama" class="p-sm flex flex-col gap-xs">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-md px-md py-sm rounded text-neutral-600 hover:bg-background font-body text-body-md"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">dashboard</span><span>Dashboard</span></a>
                <a href="{{ route('penjualan.kasir') }}" class="flex items-center gap-md px-md py-sm rounded text-neutral-600 hover:bg-background font-body text-body-md"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">point_of_sale</span><span>Penjualan</span></a>
                <a href="{{ route('pembelian.faktur') }}" class="flex items-center gap-md px-md py-sm rounded text-neutral-600 hover:bg-background font-body text-body-md"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">shopping_cart</span><span>Pembelian</span></a>
                <a href="{{ route('inventory.batch') }}" class="flex items-center gap-md px-md py-sm rounded text-neutral-600 hover:bg-background font-body text-body-md"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">inventory_2</span><span>Stok</span></a>
                <a href="{{ route('resep.pelayanan') }}" class="flex items-center gap-md px-md py-sm rounded text-neutral-600 hover:bg-background font-body text-body-md"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">prescriptions</span><span>Resep dan Layanan</span></a>
                <a href="{{ route('master.produk') }}" class="flex items-center gap-md px-md py-sm rounded text-neutral-600 hover:bg-background font-body text-body-md"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">database</span><span>Master Data</span></a>
                <a href="{{ route('keuangan.hutang') }}" class="flex items-center gap-md px-md py-sm rounded text-neutral-600 hover:bg-background font-body text-body-md"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">account_balance_wallet</span><span>Keuangan</span></a>
                <a href="{{ route('laporan.laba-rugi') }}" class="flex items-center gap-md px-md py-sm rounded text-neutral-600 hover:bg-background font-body text-body-md"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">bar_chart</span><span>Laporan</span></a>
                <a href="{{ route('pengaturan') }}" aria-current="page" class="flex items-center justify-between gap-md px-md py-sm rounded bg-primary-soft text-on-primary-soft border-l-[3px] border-primary font-label text-label-lg">
                    <span class="flex items-center gap-md"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">settings</span><span>Pengaturan</span></span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">expand_less</span>
                </a>
                <div class="pl-2xl pr-sm py-xs flex flex-col gap-xs">
                    <a href="{{ route('pengaturan') }}" class="py-xs font-body text-body-sm {{ request()->routeIs('pengaturan') ? 'text-primary-dark font-label' : 'text-neutral-600 hover:text-primary-dark' }}">Identitas Apotek</a>
                    <a href="{{ route('pengguna-dan-peran') }}" class="py-xs font-body text-body-sm {{ request()->routeIs('pengguna-dan-peran') ? 'text-primary-dark font-label' : 'text-neutral-600 hover:text-primary-dark' }}">Pengguna dan Peran</a>
                    <a href="{{ route('log-aktivitas') }}" class="py-xs font-body text-body-sm {{ request()->routeIs('log-aktivitas') ? 'text-primary-dark font-label' : 'text-neutral-600 hover:text-primary-dark' }}">Log Aktivitas</a>
                </div>
            </nav>
        </div>
        <div class="p-md border-t border-outline flex flex-col gap-sm">
            <div class="flex items-center gap-sm p-sm rounded bg-background">
                <div class="w-9 h-9 rounded-full bg-primary-soft text-on-primary-soft flex items-center justify-center font-label text-label-sm shrink-0">RK</div>
                <div class="min-w-0">
                    <p class="font-label text-label-sm text-neutral-900 truncate">apt. Rina Kusuma</p>
                    <p class="font-body text-body-sm text-neutral-600 truncate">Apoteker (APJ)</p>
                </div>
            </div>
            <a href="{{ route('login') }}" class="w-full flex items-center gap-md px-md py-sm rounded text-neutral-600 hover:bg-danger-soft hover:text-on-danger-soft font-label text-label-sm"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span><span>Keluar</span></a>
        </div>
    </aside>

    <div class="flex-1 min-w-0 flex flex-col">
        <header class="min-h-14 bg-surface border-b border-outline px-xl py-sm flex flex-wrap items-center justify-between gap-lg sticky top-0 z-10">
            <div class="relative flex items-center w-full max-w-md min-w-[220px] flex-1">
                <span class="material-symbols-outlined text-[18px] text-neutral-400 absolute left-md pointer-events-none" aria-hidden="true">search</span>
                <input type="search" placeholder="Cari obat, pelanggan, no. faktur (/)" aria-label="Cari obat, pelanggan, no. faktur" class="w-full h-9 pl-2xl pr-lg rounded border border-outline bg-background font-body text-body-md">
            </div>
            <div class="flex items-center gap-4 shrink-0 ml-auto">
                <span class="inline-flex items-center justify-center gap-xs h-9 px-md rounded-full bg-success-soft text-on-success-soft font-label text-label-sm"><span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span><span>Shift Buka</span></span>
                <a href="{{ route('shift.modal') }}" role="button" class="hidden md:inline-flex items-center justify-center h-9 px-md rounded border border-outline bg-surface font-label text-label-sm text-neutral-900 hover:bg-background">Tutup Shift</a>
                <a href="#" role="button" aria-label="Notifikasi" class="relative w-9 h-9 inline-flex items-center justify-center rounded text-neutral-600 hover:bg-background">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">notifications</span>
                    <span class="absolute -top-0.5 -right-0.5 inline-flex items-center justify-center min-w-5 h-5 px-xs rounded-full bg-danger text-on-danger font-label text-label-sm tabular-nums">3</span>
                </a>
                <div class="h-5 w-px bg-outline" aria-hidden="true"></div>
                <span class="hidden md:inline font-label text-label-sm text-neutral-900">Cabang Pusat</span>
                <div class="w-9 h-9 rounded-full bg-primary-soft text-on-primary-soft inline-flex items-center justify-center font-label text-label-sm shrink-0">RK</div>
            </div>
        </header>

        <main class="flex-1 p-xl max-w-[1440px] w-full mx-auto flex flex-col gap-lg">
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
