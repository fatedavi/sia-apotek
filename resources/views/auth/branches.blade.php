@extends('layouts.guest')

@section('title', 'Pilih Cabang')

@section('content')
    <section class="w-full bg-surface border border-outline rounded-xl p-6 sm:p-8 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-6">
        <header class="flex flex-col gap-2">
            <div class="flex items-start justify-between gap-3">
                <p class="font-label text-label-sm text-primary-dark uppercase tracking-[0.08em]">Sesi masuk</p>
                <span id="session-user" class="inline-flex items-center rounded-full bg-background border border-outline px-3 py-1 font-label text-label-sm text-neutral-600 shrink-0">Memuat…</span>
            </div>
            <h2 class="font-headline text-[28px] leading-9 text-neutral-900">Pilih cabang</h2>
            <p class="font-body text-body-md leading-6 text-neutral-600 max-w-[340px]">Pilih cabang yang akan kamu gunakan untuk sesi ini.</p>
        </header>

        <div id="branch-list" role="radiogroup" aria-label="Daftar cabang apotek" class="flex flex-col gap-3">
            <p id="branch-loading" class="font-body text-body-sm text-neutral-600">Memuat daftar cabang…</p>
        </div>

        <div id="branch-error" role="alert" class="hidden rounded-lg border border-danger bg-danger-soft px-3 py-2 font-body text-body-sm text-on-danger-soft"></div>

        <div class="flex flex-col gap-3 pt-1">
            <button type="button" id="choose-branch" disabled class="w-full inline-flex items-center justify-center gap-2 h-11 px-4 rounded-lg bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring focus-visible:ring-offset-2 transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
                <span>Gunakan cabang ini</span>
            </button>
            <a href="{{ route('login') }}" id="back-to-login" class="inline-flex items-center justify-center h-10 font-label text-label-sm text-neutral-600 hover:text-primary-dark">Kembali ke halaman masuk</a>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            if (!SIA.requireAuth()) return;

            const list = document.getElementById('branch-list');
            const loading = document.getElementById('branch-loading');
            const errorBox = document.getElementById('branch-error');
            const choose = document.getElementById('choose-branch');
            let selectedId = SIA.get('branch');

            function showError(message) {
                if (!errorBox) return;
                errorBox.textContent = message;
                errorBox.classList.remove('hidden');
            }

            async function load() {
                try {
                    const me = await SIA.api('/auth/me');
                    const sessionUser = document.getElementById('session-user');
                    if (sessionUser) {
                        sessionUser.textContent = me.data.user.name;
                    }
                } catch (error) {
                    // requireAuth sudah menangani 401; error lain tidak menghalangi daftar cabang.
                }

                try {
                    const result = await SIA.api('/branches?per_page=100');
                    const branches = result.data || [];
                    if (loading) loading.remove();

                    if (!branches.length) {
                        list.innerHTML = '<p class="font-body text-body-sm text-neutral-600">Tidak ada cabang yang bisa diakses.</p>';
                        return;
                    }

                    if (!branches.some(function (branch) { return String(branch.id) === String(selectedId); })) {
                        selectedId = String(branches[0].id);
                    }

                    list.innerHTML = branches.map(function (branch) {
                        const active = String(branch.id) === String(selectedId);
                        const badge = branch.is_main
                            ? '<span class="inline-flex items-center justify-center gap-1.5 px-2.5 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm shrink-0"><span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span><span>Utama</span></span>'
                            : '<span class="inline-flex items-center justify-center gap-1.5 px-2.5 py-1 rounded-full bg-background border border-outline text-neutral-600 font-label text-label-sm shrink-0">Cabang</span>';

                        return '<div role="radio" tabindex="0" aria-checked="' + (active ? 'true' : 'false') + '" data-branch-id="' + SIA.escapeHtml(branch.id) + '" class="branch-card cursor-pointer rounded-lg border ' + (active ? 'border-primary bg-primary-soft' : 'border-outline bg-surface hover:border-primary/50 hover:bg-background') + ' p-4 flex items-start justify-between gap-3 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring">' +
                            '<div class="flex items-start gap-3 min-w-0">' +
                                '<div class="w-10 h-10 rounded-lg ' + (active ? 'bg-surface border border-outline text-primary-dark' : 'bg-background border border-outline text-neutral-600') + ' flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">storefront</span></div>' +
                                '<div class="flex flex-col gap-1 min-w-0">' +
                                    '<h3 class="font-title text-title-lg text-neutral-900">' + SIA.escapeHtml(branch.name) + '</h3>' +
                                    '<p class="font-body text-body-sm text-neutral-600">' + SIA.escapeHtml(branch.address || 'Alamat belum diisi') + '</p>' +
                                    '<p class="font-body text-body-sm text-neutral-600">' + SIA.escapeHtml(branch.code) + ' · ' + SIA.escapeHtml(branch.license_number || 'SIA belum diisi') + '</p>' +
                                '</div>' +
                            '</div>' + badge +
                        '</div>';
                    }).join('');

                    function selectCard(card) {
                        selectedId = card.getAttribute('data-branch-id');
                        list.querySelectorAll('.branch-card').forEach(function (item) {
                            const isSelected = item === card;
                            item.setAttribute('aria-checked', isSelected ? 'true' : 'false');
                            item.classList.toggle('border-primary', isSelected);
                            item.classList.toggle('bg-primary-soft', isSelected);
                            item.classList.toggle('border-outline', !isSelected);
                            item.classList.toggle('bg-surface', !isSelected);
                        });
                    }

                    list.querySelectorAll('.branch-card').forEach(function (card) {
                        card.addEventListener('click', function () { selectCard(card); });
                        card.addEventListener('keydown', function (event) {
                            if (event.key === 'Enter' || event.key === ' ') {
                                event.preventDefault();
                                selectCard(card);
                            }
                        });
                    });

                    if (choose) choose.disabled = false;
                } catch (error) {
                    if (loading) loading.remove();
                    showError(SIA.errorMessage(error));
                }
            }

            if (choose) {
                choose.addEventListener('click', function () {
                    if (!selectedId) return;
                    SIA.set('branch', selectedId);
                    location.assign('/dashboard');
                });
            }

            load();
        })();
    </script>
@endpush
