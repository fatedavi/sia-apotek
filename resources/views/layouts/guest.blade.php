<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIA Apotek') — SIA Apotek</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('layouts.partials.tailwind')
</head>
<body class="min-h-screen bg-background text-on-background font-body antialiased">
<div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
    <aside class="bg-gradient-to-br from-primary-dark to-primary-deep text-white flex flex-col min-h-[240px] sm:min-h-[300px] lg:min-h-screen px-5 py-8 sm:px-8 sm:py-10 lg:px-10 lg:py-12 xl:px-12 xl:py-14">
        <div class="w-full max-w-[560px] mx-auto flex flex-col flex-1">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-lg bg-surface/15 border border-white/25 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[24px] text-white" aria-hidden="true">local_pharmacy</span>
                </div>
                <div class="min-w-0">
                    <span class="font-headline text-[20px] leading-7 text-white block">SIA Apotek</span>
                    <span class="font-body text-body-sm text-white/85">Sistem Informasi Apotek</span>
                </div>
            </div>

            <div class="flex-1 flex flex-col justify-center py-8 sm:py-10 lg:py-12">
                <div class="flex flex-col gap-5 lg:gap-6">
                    <p class="inline-flex items-center self-start rounded-full bg-surface/10 border border-white/15 px-3 py-1 font-label text-label-sm text-white/90">Platform manajemen apotek</p>
                    <div class="flex flex-col gap-4">
                        <h1 class="font-display text-[30px] leading-[1.15] sm:text-[36px] lg:text-[40px] xl:text-[44px] lg:leading-[1.1] font-bold text-white text-balance">
                            Kelola apotek lebih cepat dan akurat
                        </h1>
                        <p class="font-body text-[15px] leading-7 sm:text-body-md sm:leading-7 text-white/85">
                            Satu sistem untuk kasir, stok, resep, sampai laporan operasional apotek Anda.
                        </p>
                    </div>

                    <ul class="flex flex-col gap-4 sm:gap-5 pt-1 sm:pt-2">
                        <li class="flex items-start gap-3 sm:gap-4">
                            <span class="w-7 h-7 rounded-full bg-surface/15 border border-white/10 flex items-center justify-center shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-[16px] text-white" aria-hidden="true">check</span>
                            </span>
                            <span class="min-w-0 flex-1 font-body text-body-md leading-6 sm:leading-7 text-white/90">Transaksi kasir cepat dengan dukungan barcode dan pintasan keyboard.</span>
                        </li>
                        <li class="flex items-start gap-3 sm:gap-4">
                            <span class="w-7 h-7 rounded-full bg-surface/15 border border-white/10 flex items-center justify-center shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-[16px] text-white" aria-hidden="true">check</span>
                            </span>
                            <span class="min-w-0 flex-1 font-body text-body-md leading-6 sm:leading-7 text-white/90">Kontrol stok per batch dan peringatan obat mendekati kedaluwarsa (FEFO).</span>
                        </li>
                        <li class="flex items-start gap-3 sm:gap-4">
                            <span class="w-7 h-7 rounded-full bg-surface/15 border border-white/10 flex items-center justify-center shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-[16px] text-white" aria-hidden="true">check</span>
                            </span>
                            <span class="min-w-0 flex-1 font-body text-body-md leading-6 sm:leading-7 text-white/90">Rekonsiliasi shift kasir, laporan keuangan, dan kepatuhan regulasi terpadu.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <p class="font-body text-body-sm text-white/70 pt-2">© 2026 SIA Apotek. Platform SaaS Manajemen Apotek.</p>
        </div>
    </aside>

    <main class="bg-background flex flex-col items-center justify-start lg:justify-center min-w-0 px-4 py-6 sm:px-8 sm:py-10 lg:px-12 lg:py-12">
        <div class="w-full max-w-[440px]">
            @yield('content')
        </div>
    </main>
</div>
@stack('scripts')
</body>
</html>
