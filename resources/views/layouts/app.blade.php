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
    <div id="mobile-nav-backdrop" class="fixed inset-0 z-30 hidden bg-slate-900/50 lg:hidden" aria-hidden="true"></div>
    <aside id="app-sidebar" class="fixed inset-y-0 left-0 z-40 flex min-h-screen w-64 max-w-[85vw] shrink-0 -translate-x-full flex-col justify-between border-r border-outline bg-surface transition-transform duration-200 lg:static lg:z-auto lg:w-60 lg:max-w-none lg:translate-x-0">
        <div>
            <div class="h-14 px-4 border-b border-outline flex items-center justify-between gap-2">
                <a href="{{ route('dashboard') }}" aria-label="SIA Apotek — ke Dashboard" class="flex items-center gap-2 rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring">
                    <div class="w-8 h-8 rounded bg-primary flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[20px] text-white" aria-hidden="true">local_pharmacy</span></div>
                    <span class="font-title text-title-lg text-neutral-900">SIA Apotek</span>
                </a>
                <button type="button" id="sidebar-collapse-btn" aria-expanded="true" aria-controls="app-sidebar" aria-label="Tutup sidebar" class="w-8 h-8 shrink-0 rounded flex items-center justify-center text-neutral-600 hover:bg-primary/10 hover:text-primary-dark dark:hover:text-primary-ring focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring transition-colors"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">dock_to_right</span></button>
            </div>
            <div class="p-3 border-b border-outline">
                <div class="p-2 rounded border border-outline bg-background flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-primary-dark" aria-hidden="true">storefront</span>
                    <div class="min-w-0">
                        <p id="sidebar-tenant" class="font-label text-label-sm text-neutral-900 truncate">Apotek Sehat Sentosa</p>
                        <p id="sidebar-branch" class="font-body text-body-sm text-neutral-600 truncate">Cabang Pusat</p>
                    </div>
                </div>
            </div>
            <nav aria-label="Menu Utama" class="p-2 flex flex-col gap-1">
                @php
                    $navDashboard  = request()->routeIs(['dashboard', 'dashboard.*']);
                    $navPenjualan  = request()->routeIs(['penjualan.*', 'shift.modal']);
                    $navPembelian  = request()->routeIs(['pembelian.*']);
                    $navStok       = request()->routeIs(['inventory.*']);
                    $navStokBatch  = request()->routeIs('inventory.batch');
                    $navStokOpname = request()->routeIs('inventory.opname');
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
                <a href="{{ route('inventory.batch') }}" {!! $navStok ? 'aria-current="page"' : '' !!} class="{{ $navItemBase }} justify-between {{ $navStok ? $navItemActive : $navItemIdle }}">
                    <span class="flex items-center gap-3"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">inventory_2</span><span>Stok</span></span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $navStok ? 'expand_less' : 'expand_more' }}</span>
                </a>
                @if ($navStok)
                <div class="pl-8 pr-2 py-1 flex flex-col gap-1">
                    <a href="{{ route('inventory.batch') }}" {!! $navStokBatch ? 'aria-current="page"' : '' !!} class="px-2 py-1 rounded transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring {{ $navStokBatch ? 'bg-primary-soft text-primary-dark font-label dark:text-primary-ring' : 'text-neutral-600 hover:bg-primary/10 hover:text-primary-dark dark:hover:text-primary-ring active:bg-teal-800 active:text-white' }} font-body text-body-sm">Stok per Batch</a>
                    <a href="{{ route('inventory.opname') }}" {!! $navStokOpname ? 'aria-current="page"' : '' !!} class="px-2 py-1 rounded transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring {{ $navStokOpname ? 'bg-primary-soft text-primary-dark font-label dark:text-primary-ring' : 'text-neutral-600 hover:bg-primary/10 hover:text-primary-dark dark:hover:text-primary-ring active:bg-teal-800 active:text-white' }} font-body text-body-sm">Stok Opname</a>
                </div>
                @endif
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
                <div id="profile-initials" class="w-9 h-9 rounded-full bg-primary-soft text-on-primary-soft flex items-center justify-center font-label text-label-sm shrink-0">RK</div>
                <div class="min-w-0">
                    <p id="profile-name" class="font-label text-label-sm text-neutral-900 truncate">apt. Rina Kusuma</p>
                    <p id="profile-role" class="font-body text-body-sm text-neutral-600 truncate">Apoteker (APJ)</p>
                </div>
            </div>
            <button type="button" id="logout-button" class="w-full flex items-center gap-3 px-3 py-2 rounded text-neutral-600 hover:bg-danger-soft hover:text-on-danger-soft font-label text-label-sm"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span><span>Keluar</span></button>
        </div>
    </aside>

    <div class="flex-1 min-w-0 flex flex-col">
        <header class="min-h-14 bg-surface border-b border-outline px-4 sm:px-6 py-2 flex flex-wrap items-center justify-between gap-2 sm:gap-4 sticky top-0 z-10">
            <button type="button" id="mobile-nav-toggle" aria-expanded="false" aria-controls="app-sidebar" aria-label="Buka menu navigasi" class="w-9 h-9 shrink-0 inline-flex items-center justify-center rounded text-neutral-600 hover:bg-primary/10 hover:text-primary-dark dark:hover:text-primary-ring focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring transition-colors">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
            </button>
            <div class="relative flex items-center w-full max-w-md min-w-0 flex-1">
                <span class="material-symbols-outlined text-[18px] text-neutral-400 absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                <input id="ui--global_search" name="global_search" type="search" placeholder="Cari obat, pelanggan, no. faktur (/)" aria-label="Cari obat, pelanggan, no. faktur" class="w-full h-9 pl-11 pr-4 rounded border border-outline bg-background font-body text-body-md">
            </div>
            <div class="flex items-center gap-2 sm:gap-4 shrink-0 ml-auto">
                <span class="inline-flex items-center justify-center gap-1 h-9 px-3 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm"><span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span><span>Shift Buka</span></span>
                <a href="{{ route('shift.modal') }}" role="button" class="hidden md:inline-flex items-center justify-center h-9 px-3 rounded border border-outline bg-surface font-label text-label-sm text-neutral-900 hover:bg-background">Tutup Shift</a>
                <div class="relative">
                    <button type="button" id="notif-toggle" aria-expanded="false" aria-haspopup="true" aria-controls="notif-panel" aria-label="Notifikasi, 3 belum dibaca" class="relative w-9 h-9 inline-flex items-center justify-center rounded text-neutral-600 hover:bg-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring transition-colors">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">notifications</span>
                        <span id="notif-badge" class="absolute -top-0.5 -right-0.5 inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full bg-danger text-on-danger font-label text-label-sm tabular-nums">3</span>
                    </button>
                    <div id="notif-panel" class="hidden absolute right-0 top-full z-40 mt-2 w-80 max-w-[calc(100vw-2rem)] rounded-md border border-outline bg-surface shadow-[0_12px_32px_rgba(15,23,42,0.16)] overflow-hidden">
                        <div class="px-4 py-3 border-b border-outline flex items-center justify-between gap-2">
                            <p class="font-title text-title-lg text-neutral-900">Notifikasi</p>
                            <span id="notif-chip" class="inline-flex items-center px-2 py-0.5 rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm tabular-nums">3 baru</span>
                        </div>
                        <ul class="divide-y divide-outline">
                            <li><a href="#" onclick="return false;" class="flex items-start gap-3 px-4 py-3 hover:bg-background">
                                <span class="w-9 h-9 rounded-full bg-warning-soft text-on-warning-soft flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">warning</span></span>
                                <span class="min-w-0"><span class="block font-label text-label-sm text-neutral-900">Stok menipis: Codipront 10mg</span><span class="block font-body text-body-sm text-neutral-600">Sisa 18 kapsul, di bawah stok minimum.</span><span class="block font-body text-body-sm text-neutral-400">10 menit lalu</span></span>
                            </a></li>
                            <li><a href="#" onclick="return false;" class="flex items-start gap-3 px-4 py-3 hover:bg-background">
                                <span class="w-9 h-9 rounded-full bg-danger-soft text-on-danger-soft flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">account_balance_wallet</span></span>
                                <span class="min-w-0"><span class="block font-label text-label-sm text-neutral-900">Hutang jatuh tempo: FK-KF-801</span><span class="block font-body text-body-sm text-neutral-600">Rp 3.630.000, lewat 2 hari.</span><span class="block font-body text-body-sm text-neutral-400">1 jam lalu</span></span>
                            </a></li>
                            <li><a href="#" onclick="return false;" class="flex items-start gap-3 px-4 py-3 hover:bg-background">
                                <span class="w-9 h-9 rounded-full bg-info-soft text-on-info-soft flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">prescriptions</span></span>
                                <span class="min-w-0"><span class="block font-label text-label-sm text-neutral-900">Resep menunggu disiapkan</span><span class="block font-body text-body-sm text-neutral-600">1 resep belum diverifikasi apoteker.</span><span class="block font-body text-body-sm text-neutral-400">2 jam lalu</span></span>
                            </a></li>
                        </ul>
                        <button type="button" id="notif-mark-read" class="w-full px-4 py-3 text-center font-label text-label-sm text-primary-dark dark:text-primary-ring hover:bg-primary/10 border-t border-outline transition-colors">Tandai semua dibaca</button>
                    </div>
                </div>
                
                <button type="button" data-theme-toggle aria-pressed="false" aria-label="Aktifkan mode gelap" class="w-9 h-9 inline-flex items-center justify-center rounded text-neutral-600 hover:bg-primary/10 hover:text-primary-dark dark:hover:text-primary-ring focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring transition-colors">
                    <span class="dark:hidden"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">dark_mode</span></span>
                    <span class="hidden dark:block"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">light_mode</span></span>
                </button>
                <div class="h-5 w-px bg-outline" aria-hidden="true"></div>
                <span id="topbar-branch" class="hidden md:inline font-label text-label-sm text-neutral-900">Cabang Pusat</span>
                <div id="topbar-initials" class="w-9 h-9 rounded-full bg-primary-soft text-on-primary-soft inline-flex items-center justify-center font-label text-label-sm shrink-0">RK</div>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 max-w-[1440px] w-full mx-auto flex flex-col gap-4">
            @yield('content')
        </main>
    </div>
</div>
@include('layouts.partials.api-client')
@stack('scripts')
<script>
(function () {
    if (!SIA.requireAuth()) return;

    function setText(id, value) {
        const element = document.getElementById(id);
        if (element && value) element.textContent = value;
    }

    function initials(name) {
        const parts = String(name || '').trim().split(/\s+/).filter(Boolean).slice(0, 2);
        return parts.map(function (part) { return part.charAt(0); }).join('').toUpperCase() || '?';
    }

    const roleLabels = { owner: 'Pemilik', manager: 'Manager', apoteker: 'Apoteker', kasir: 'Kasir' };

    async function loadProfile() {
        try {
            const me = await SIA.api('/auth/me').catch(function () { return null; });
            if (!me) return;
            const user = me.data.user || {};
            const branch = me.data.branch || {};
            const tenant = me.data.tenant || {};
            const role = me.data.role || {};
            const name = user.name || '';

            setText('profile-name', name);
            setText('profile-role', roleLabels[role.name] || role.name || '');
            setText('profile-initials', initials(name));
            setText('topbar-initials', initials(name));
            setText('sidebar-tenant', tenant.name);
            setText('sidebar-branch', branch.name);
            setText('topbar-branch', branch.name);

            // Jangan menimpa cabang yang sedang dipakai owner (bisa beda dari cabang utama).
            if (branch.id && !SIA.get('branch')) SIA.set('branch', branch.id);
            if (tenant.code && !SIA.get('tenant')) SIA.set('tenant', tenant.code);
        } catch (error) {
            // Error ditangani SIA.api (401 redirect ke login).
        }
    }

    const logout = document.getElementById('logout-button');
    if (logout) {
        logout.addEventListener('click', async function () {
            logout.disabled = true;
            try {
                await SIA.api('/auth/logout', { method: 'POST', skipAuthRedirect: true });
            } catch (error) {
                // Tetap hapus sesi lokal walau token sudah kedaluwarsa.
            } finally {
                SIA.clearSession();
                location.replace('/login');
            }
        });
    }

    loadProfile();
})();
</script>
<script>(function(){function sync(){var d=document.documentElement.classList.contains('dark');document.querySelectorAll('[data-theme-toggle]').forEach(function(b){b.setAttribute('aria-pressed',d?'true':'false');b.setAttribute('aria-label',d?'Aktifkan mode terang':'Aktifkan mode gelap');});}document.addEventListener('click',function(e){var t=e.target;var b=t&&typeof t.closest==='function'?t.closest('[data-theme-toggle]'):null;if(!b)return;var d=document.documentElement.classList.toggle('dark');try{localStorage.setItem('sia-theme',d?'dark':'light');}catch(err){}sync();});sync();})();</script>
<script>(function(){
var aside=document.getElementById('app-sidebar');var btn=document.getElementById('mobile-nav-toggle');var backdrop=document.getElementById('mobile-nav-backdrop');var dock=document.getElementById('sidebar-collapse-btn');
function isMobile(){return window.matchMedia('(max-width: 1023.5px)').matches;}
function syncSidebarAria(open){[btn,dock].forEach(function(b){if(b)b.setAttribute('aria-expanded',open?'true':'false');});if(btn)btn.setAttribute('aria-label',open?'Tutup menu navigasi':'Buka menu navigasi');}
function setDrawer(open){if(!aside)return;aside.classList.toggle('-translate-x-full',!open);if(backdrop)backdrop.classList.toggle('hidden',!open);document.body.style.overflow=open?'hidden':'';syncSidebarAria(open);}
function setDesktopVisible(visible){if(!aside)return;aside.classList.toggle('lg:hidden',!visible);syncSidebarAria(visible);}
function toggleSidebar(){if(isMobile()){setDrawer(aside.classList.contains('-translate-x-full'));}else{setDesktopVisible(aside.classList.contains('lg:hidden'));}}
function closeSidebar(){if(isMobile()){setDrawer(false);}else{setDesktopVisible(false);}}
if(btn)btn.addEventListener('click',toggleSidebar);
if(dock)dock.addEventListener('click',closeSidebar);
if(backdrop)backdrop.addEventListener('click',function(){setDrawer(false);});
if(aside)aside.addEventListener('click',function(e){if(isMobile()&&e.target&&e.target.closest&&e.target.closest('a'))setDrawer(false);});
syncSidebarAria(isMobile()?false:!aside.classList.contains('lg:hidden'));
window.addEventListener('resize',function(){if(!isMobile()){document.body.style.overflow='';if(backdrop)backdrop.classList.add('hidden');syncSidebarAria(!aside.classList.contains('lg:hidden'));}});

var notifBtn=document.getElementById('notif-toggle');var panel=document.getElementById('notif-panel');var badge=document.getElementById('notif-badge');var chip=document.getElementById('notif-chip');var markRead=document.getElementById('notif-mark-read');
function setNotif(open){if(!panel||!notifBtn)return;panel.classList.toggle('hidden',!open);notifBtn.setAttribute('aria-expanded',open?'true':'false');}
if(notifBtn&&panel){
notifBtn.addEventListener('click',function(e){e.stopPropagation();setNotif(panel.classList.contains('hidden'));});
panel.addEventListener('click',function(e){e.stopPropagation();});
document.addEventListener('click',function(){setNotif(false);});
}
if(markRead)markRead.addEventListener('click',function(e){e.preventDefault();if(badge)badge.classList.add('hidden');if(chip)chip.classList.add('hidden');if(notifBtn)notifBtn.setAttribute('aria-label','Notifikasi');setNotif(false);});
document.addEventListener('keydown',function(e){if(e.key==='Escape'){setDrawer(false);setNotif(false);}});
})();</script>
</body>
</html>
