@extends('layouts.guest')

@section('title', 'Pilih Cabang')

@section('content')
    {{--
        Mockup hardcoded (tanpa API/DB/logic auth).
        Kontrak API (referensi, tidak ditampilkan ke user):
        GET /branches; header X-Branch-Id pada endpoint terikat cabang.
        Field Branch: code, name, address, license_number, pharmacist_in_charge_id, is_main.
    --}}
    <section class="w-full bg-surface border border-outline rounded-xl p-6 sm:p-8 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-6">
        <header class="flex flex-col gap-2">
            <div class="flex items-start justify-between gap-3">
                <p class="font-label text-label-sm text-primary-dark uppercase tracking-[0.08em]">Sesi masuk</p>
                <span class="inline-flex items-center rounded-full bg-background border border-outline px-3 py-1 font-label text-label-sm text-neutral-600 shrink-0">apt. Rina Kusuma</span>
            </div>
            <h2 class="font-headline text-[28px] leading-9 text-neutral-900">Pilih cabang</h2>
            <p class="font-body text-body-md leading-6 text-neutral-600 max-w-[340px]">Pilih cabang yang akan kamu gunakan untuk sesi ini.</p>
        </header>

        <div id="branch-list" role="radiogroup" aria-label="Daftar cabang apotek" class="flex flex-col gap-3">
            <div role="radio" aria-checked="true" tabindex="0" class="branch-card cursor-pointer rounded-lg border border-primary bg-primary-soft p-4 flex items-start justify-between gap-3 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring">
                <div class="flex items-start gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-lg bg-surface border border-outline flex items-center justify-center shrink-0 text-primary-dark"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">storefront</span></div>
                    <div class="flex flex-col gap-1 min-w-0">
                        <h3 class="font-title text-title-lg text-neutral-900">Cabang Pusat — Sudirman</h3>
                        <p class="font-body text-body-sm text-neutral-600">Jl. Jend. Sudirman Kav. 45, Jakarta Pusat</p>
                        <p class="font-body text-body-sm text-neutral-500">CAB-01 · SIA 440/128/SIA/2026</p>
                    </div>
                </div>
                <span class="inline-flex items-center justify-center gap-1.5 px-2.5 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm shrink-0"><span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span><span>Utama</span></span>
            </div>

            <div role="radio" aria-checked="false" tabindex="0" class="branch-card cursor-pointer rounded-lg border border-outline bg-surface p-4 flex items-start justify-between gap-3 hover:border-primary/50 hover:bg-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring">
                <div class="flex items-start gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-lg bg-background border border-outline flex items-center justify-center shrink-0 text-neutral-600"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">storefront</span></div>
                    <div class="flex flex-col gap-1 min-w-0">
                        <h3 class="font-title text-title-lg text-neutral-900">Cabang Kemang</h3>
                        <p class="font-body text-body-sm text-neutral-600">Jl. Kemang Raya No. 12, Jakarta Selatan</p>
                        <p class="font-body text-body-sm text-neutral-500">CAB-02 · SIA 440/129/SIA/2026</p>
                    </div>
                </div>
                <span class="inline-flex items-center justify-center gap-1.5 px-2.5 py-1 rounded-full bg-background border border-outline text-neutral-600 font-label text-label-sm shrink-0">Cabang</span>
            </div>

            <div role="radio" aria-checked="false" tabindex="0" class="branch-card cursor-pointer rounded-lg border border-outline bg-surface p-4 flex items-start justify-between gap-3 hover:border-primary/50 hover:bg-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring">
                <div class="flex items-start gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-lg bg-background border border-outline flex items-center justify-center shrink-0 text-neutral-600"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">storefront</span></div>
                    <div class="flex flex-col gap-1 min-w-0">
                        <h3 class="font-title text-title-lg text-neutral-900">Cabang Kelapa Gading</h3>
                        <p class="font-body text-body-sm text-neutral-600">Jl. Boulevard Barat Blok LC 6, Jakarta Utara</p>
                        <p class="font-body text-body-sm text-neutral-500">CAB-03 · SIA belum diisi</p>
                    </div>
                </div>
                <span class="inline-flex items-center justify-center gap-1.5 px-2.5 py-1 rounded-full bg-background border border-outline text-neutral-600 font-label text-label-sm shrink-0">Cabang</span>
            </div>
        </div>

        <div class="flex flex-col gap-3 pt-1">
            <a href="{{ route('pengguna-dan-peran') }}" class="w-full inline-flex items-center justify-center gap-2 h-11 px-4 rounded-lg bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring focus-visible:ring-offset-2 transition-colors">
                <span>Gunakan cabang ini</span>
            </a>
            <a href="{{ route('login') }}" class="inline-flex items-center justify-center h-10 font-label text-label-sm text-neutral-600 hover:text-primary-dark">Kembali ke halaman masuk</a>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            const cards = document.querySelectorAll('.branch-card');
            cards.forEach(function (card) {
                function selectCard() {
                    cards.forEach(function (c) {
                        c.setAttribute('aria-checked', 'false');
                        c.classList.remove('border-primary', 'bg-primary-soft');
                        c.classList.add('border-outline', 'bg-surface');
                    });
                    card.setAttribute('aria-checked', 'true');
                    card.classList.remove('border-outline', 'bg-surface');
                    card.classList.add('border-primary', 'bg-primary-soft');
                }
                card.addEventListener('click', selectCard);
                card.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); selectCard(); }
                });
            });
        })();
    </script>
@endpush
