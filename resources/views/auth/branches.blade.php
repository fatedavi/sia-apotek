@extends('layouts.guest')

@section('title', 'Pilih Cabang')

@section('content')
    <section class="w-full max-w-lg bg-surface border border-outline rounded-md p-2xl shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-xl">
        <header class="flex flex-col gap-xs">
            <div class="flex items-center justify-between gap-md">
                <h2 class="font-headline text-headline-lg text-neutral-900">Pilih Cabang</h2>
                <span class="font-label text-label-sm text-neutral-600">apt. Rina Kusuma</span>
            </div>
            
            <p class="font-body text-body-sm text-neutral-500">Field Branch: code, name, address, license_number, pharmacist_in_charge_id, is_main.</p>
        </header>

        <div id="branch-list" role="radiogroup" aria-label="Daftar cabang apotek" class="flex flex-col gap-md">
            <div role="radio" aria-checked="true" tabindex="0" class="branch-card cursor-pointer rounded-md border border-primary bg-primary-soft p-lg flex items-start justify-between gap-md transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring">
                <div class="flex items-start gap-md min-w-0">
                    <div class="w-10 h-10 rounded bg-surface border border-outline flex items-center justify-center shrink-0 text-primary-dark"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">storefront</span></div>
                    <div class="flex flex-col gap-xs min-w-0">
                        <h3 class="font-title text-title-lg text-neutral-900">Cabang Pusat — Sudirman</h3>
                        <p class="font-body text-body-sm text-neutral-600">Jl. Jend. Sudirman Kav. 45, Jakarta Pusat</p>
                        <p class="font-body text-body-sm text-neutral-500">code: CAB-01 · license_number: 440/128/SIA/2026 · pharmacist_in_charge_id: 1 · is_main: true</p>
                    </div>
                </div>
                <span class="inline-flex items-center justify-center gap-xs px-md py-xs rounded-full bg-success-soft text-on-success-soft font-label text-label-sm shrink-0"><span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span><span>Cabang Utama</span></span>
            </div>

            <div role="radio" aria-checked="false" tabindex="0" class="branch-card cursor-pointer rounded-md border border-outline bg-surface p-lg flex items-start justify-between gap-md hover:border-primary hover:bg-background transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring">
                <div class="flex items-start gap-md min-w-0">
                    <div class="w-10 h-10 rounded bg-background border border-outline flex items-center justify-center shrink-0 text-neutral-600"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">storefront</span></div>
                    <div class="flex flex-col gap-xs min-w-0">
                        <h3 class="font-title text-title-lg text-neutral-900">Cabang Kemang</h3>
                        <p class="font-body text-body-sm text-neutral-600">Jl. Kemang Raya No. 12, Jakarta Selatan</p>
                        <p class="font-body text-body-sm text-neutral-500">code: CAB-02 · license_number: 440/129/SIA/2026 · pharmacist_in_charge_id: 2 · is_main: false</p>
                    </div>
                </div>
                <span class="inline-flex items-center justify-center gap-xs px-md py-xs rounded-full bg-info-soft text-on-info-soft font-label text-label-sm shrink-0"><span class="w-2 h-2 rounded-full bg-info" aria-hidden="true"></span><span>Cabang</span></span>
            </div>

            <div role="radio" aria-checked="false" tabindex="0" class="branch-card cursor-pointer rounded-md border border-outline bg-surface p-lg flex items-start justify-between gap-md hover:border-primary hover:bg-background transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring">
                <div class="flex items-start gap-md min-w-0">
                    <div class="w-10 h-10 rounded bg-background border border-outline flex items-center justify-center shrink-0 text-neutral-600"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">storefront</span></div>
                    <div class="flex flex-col gap-xs min-w-0">
                        <h3 class="font-title text-title-lg text-neutral-900">Cabang Kelapa Gading</h3>
                        <p class="font-body text-body-sm text-neutral-600">Jl. Boulevard Barat Blok LC 6, Jakarta Utara</p>
                        <p class="font-body text-body-sm text-neutral-500">code: CAB-03 · license_number: — · pharmacist_in_charge_id: — · is_main: false</p>
                    </div>
                </div>
                <span class="inline-flex items-center justify-center gap-xs px-md py-xs rounded-full bg-warning-soft text-on-warning-soft font-label text-label-sm shrink-0"><span class="w-2 h-2 rounded-full bg-warning" aria-hidden="true"></span><span>Cabang</span></span>
            </div>
        </div>

        <div class="flex flex-col gap-md">
            <a href="{{ route('pengguna-dan-peran') }}" class="w-full inline-flex items-center justify-center gap-sm h-11 px-lg rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring transition-colors duration-state-change">
                <span>Gunakan Cabang Ini (X-Branch-Id)</span>
            </a>
            <a href="{{ route('login') }}" class="text-center font-label text-label-sm text-neutral-600 hover:text-primary-dark">Kembali ke halaman masuk</a>
        </div>
    </section>
    <section class="mt-xl border rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-xs">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET /branches; header X-Branch-Id pada endpoint terikat cabang</strong></p><p class="font-body text-body-sm text-neutral-600 mt-sm">Branch: code, name, address, license_number, pharmacist_in_charge_id, is_main.</p><p class="font-body text-body-sm text-neutral-600 mt-sm">Pilih cabang aktif. Header X-Branch-Id dikirim ke endpoint terikat cabang.</p></section>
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
