<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIA Apotek') — SIA Apotek</title>
    @include('layouts.partials.tailwind')
</head>
<body class="bg-background text-on-background font-body antialiased">
<div class="min-h-screen grid grid-cols-1 lg:grid-cols-10">
    <aside class="lg:col-span-4 bg-gradient-to-br from-primary-dark to-primary-deep text-surface p-2xl lg:p-3xl flex flex-col justify-between min-h-[320px] lg:min-h-screen">
        <div>
            <div class="flex items-center gap-md mb-3xl">
                <div class="w-10 h-10 rounded bg-surface/15 border border-surface/25 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[24px] text-surface" aria-hidden="true">local_pharmacy</span>
                </div>
                <div>
                    <span class="font-headline text-headline-md text-surface block leading-tight">SIA Apotek</span>
                    <span class="font-body text-body-sm text-primary-soft">Sistem Informasi Apotek</span>
                </div>
            </div>

            <div class="max-w-md flex flex-col gap-xl">
                <h1 class="font-display text-display-lg text-surface text-balance">Kelola apotek lebih cepat dan akurat</h1>
                <ul class="flex flex-col gap-lg">
                    <li class="flex items-start gap-md">
                        <span class="w-6 h-6 rounded-full bg-surface/20 flex items-center justify-center shrink-0 mt-0.5"><span class="material-symbols-outlined text-[16px] text-surface" aria-hidden="true">check</span></span>
                        <span class="font-body text-body-md text-primary-soft">Transaksi kasir cepat dengan dukungan barcode dan pintasan keyboard.</span>
                    </li>
                    <li class="flex items-start gap-md">
                        <span class="w-6 h-6 rounded-full bg-surface/20 flex items-center justify-center shrink-0 mt-0.5"><span class="material-symbols-outlined text-[16px] text-surface" aria-hidden="true">check</span></span>
                        <span class="font-body text-body-md text-primary-soft">Kontrol stok per batch dan peringatan obat mendekati kedaluwarsa (FEFO).</span>
                    </li>
                    <li class="flex items-start gap-md">
                        <span class="w-6 h-6 rounded-full bg-surface/20 flex items-center justify-center shrink-0 mt-0.5"><span class="material-symbols-outlined text-[16px] text-surface" aria-hidden="true">check</span></span>
                        <span class="font-body text-body-md text-primary-soft">Rekonsiliasi shift kasir, laporan keuangan, dan kepatuhan regulasi terpadu.</span>
                    </li>
                </ul>
            </div>
        </div>
        <p class="font-body text-body-sm text-primary-soft pt-xl">© 2026 SIA Apotek. Platform SaaS Manajemen Apotek.</p>
    </aside>

    <main class="lg:col-span-6 bg-background flex items-center justify-center p-xl lg:p-3xl">
        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
