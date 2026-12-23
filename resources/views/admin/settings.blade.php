@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
    <div class="flex flex-col gap-1">
        <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
            <a href="#" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
            <span class="text-neutral-900 font-medium">Pengaturan</span>
        </nav>
        <h1 class="font-headline text-headline-lg text-neutral-900">Pengaturan Sistem</h1>
        
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <aside class="lg:col-span-3 bg-surface border border-outline rounded-md p-2 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-1">
            <button type="button" data-sec="identitas" class="set-tab px-3 py-2 rounded bg-primary-soft text-on-primary-soft font-label text-label-sm text-left">Identitas Tenant (/tenant)</button>
            <button type="button" data-sec="pajak" class="set-tab px-3 py-2 rounded text-neutral-600 hover:bg-background font-body text-body-md text-left">Pajak (/tenant)</button>
            <button type="button" data-sec="stok" class="set-tab px-3 py-2 rounded text-neutral-600 hover:bg-background font-body text-body-md text-left">Stok dan Harga (/settings)</button>
            <button type="button" data-sec="struk" class="set-tab px-3 py-2 rounded text-neutral-600 hover:bg-background font-body text-body-md text-left">Struk (/settings)</button>
            <button type="button" data-sec="metode" class="set-tab px-3 py-2 rounded text-neutral-600 hover:bg-background font-body text-body-md text-left">Metode Pembayaran (/payment-methods)</button>
            <button type="button" data-sec="penomoran" class="set-tab px-3 py-2 rounded text-neutral-600 hover:bg-background font-body text-body-md text-left">Penomoran Dokumen — Di luar API v1</button>
        </aside>

        <div class="lg:col-span-9 flex flex-col gap-6">
            <section id="sec-identitas" class="set-panel bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-4">
                <h2 class="font-headline text-headline-md text-neutral-900 pb-2 border-b border-outline">Identitas Tenant (/tenant)</h2>
                <form id="tenant-identity-form" class="flex flex-col gap-4" novalidate>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="flex flex-col gap-1"><span class="font-label text-label-sm">name *</span><input name="name" type="text" value="Apotek Sehat Sentosa" class="h-10 px-3 rounded border border-outline"></label>
                        <label class="flex flex-col gap-1"><span class="font-label text-label-sm">npwp</span><input name="npwp" type="text" placeholder="01.234.567.8-012.000" class="h-10 px-3 rounded border border-outline tabular-nums"></label>
                    </div>

                    <div id="tenant-identity-error" role="alert" class="hidden rounded border border-danger bg-danger-soft px-3 py-2 font-body text-body-sm text-on-danger-soft"></div>

                    <div class="pt-3 border-t border-outline flex justify-end">
                        <button type="button" id="save-tenant-identity" class="inline-flex items-center justify-center h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark disabled:opacity-60">Simpan (/tenant)</button>
                    </div>
                </form>
            </section>

            <section id="sec-pajak" class="set-panel hidden bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex-col gap-4">
                <h2 class="font-headline text-headline-md text-neutral-900 pb-2 border-b border-outline">Pajak (/tenant)</h2>
                <form id="tenant-tax-form" class="flex flex-col gap-4" novalidate>
                    <label class="inline-flex items-center gap-2"><input name="is_pkp" type="checkbox" class="w-4 h-4 rounded-sm text-primary"><span>is_pkp — Apotek berstatus PKP</span></label>
                    <label class="flex flex-col gap-1 max-w-xs"><span class="font-label text-label-sm">vat_rate_pct (contoh "11.0000")</span><input name="vat_rate_pct" type="text" inputmode="decimal" value="0.0000" class="h-10 px-3 rounded border border-outline text-right tabular-nums"></label>
                    <div id="tenant-tax-error" role="alert" class="hidden rounded border border-danger bg-danger-soft px-3 py-2 font-body text-body-sm text-on-danger-soft"></div>
                    <div class="pt-3 border-t border-outline flex justify-end">
                        <button type="button" id="save-tenant-tax" class="inline-flex items-center justify-center h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark disabled:opacity-60">Simpan Pajak (/tenant)</button>
                    </div>
                </form>
            </section>

            <section id="sec-stok" class="set-panel hidden bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex-col gap-4">
                <h2 class="font-headline text-headline-md text-neutral-900 pb-2 border-b border-outline">Stok dan Harga (/settings)</h2>
                <form class="flex flex-col gap-4" onsubmit="return false;">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="flex flex-col gap-1"><span class="font-label text-label-sm">branch_id (kosong = level tenant)</span><select id="settings--branch_id" name="branch_id" class="h-10 px-3 rounded border border-outline bg-surface"><option value="">— Level tenant —</option><option value="1">1 — Cabang Pusat</option><option value="2">2 — Cabang Kemang</option></select></label>
                        <label class="flex flex-col gap-1"><span class="font-label text-label-sm">costing_method</span><select id="settings--costing_method" name="costing_method" class="h-10 px-3 rounded border border-outline bg-surface"><option value="fifo" selected>fifo</option><option value="average">average</option></select></label>
                        <label class="flex flex-col gap-1"><span class="font-label text-label-sm">stock.expiry_alert_days</span><input id="settings--stock_expiry_alert_days" name="stock.expiry_alert_days" type="number" min="0" value="30" class="h-10 px-3 rounded border border-outline tabular-nums"></label>
                        <label class="inline-flex items-center gap-2 self-end pb-2"><input id="settings--sales_block_below_cost" name="sales.block_below_cost" type="checkbox" class="w-4 h-4 rounded-sm text-primary"><span>sales.block_below_cost — blokir harga di bawah modal</span></label>
                    </div>
                    <div class="pt-3 border-t border-outline flex justify-end">
                        <button type="button" class="inline-flex items-center justify-center h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">Simpan (/settings)</button>
                    </div>
                </form>
            </section>

            <section id="sec-struk" class="set-panel hidden bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] grid-cols-1 md:grid-cols-2 gap-6">
                <form class="flex flex-col gap-3" onsubmit="return false;">
                    @csrf
                    <h2 class="font-headline text-headline-md text-neutral-900">Pengaturan Struk</h2>
                    <label class="flex flex-col gap-1"><span class="font-label text-label-sm">receipt.header</span><textarea id="settings--receipt_header" name="receipt.header" rows="2" class="p-3 rounded border border-outline" placeholder="APOTEK SEHAT SENTOSA">APOTEK SEHAT SENTOSA — Jl. Jend. Sudirman Kav. 45</textarea></label>
                    <label class="flex flex-col gap-1"><span class="font-label text-label-sm">receipt.footer</span><input id="settings--receipt_footer" name="receipt.footer" type="text" value="Terima kasih, semoga lekas sembuh" class="h-10 px-3 rounded border border-outline"></label>
                    <label class="flex flex-col gap-1 max-w-[180px]"><span class="font-label text-label-sm">receipt.paper_width</span><select id="settings--receipt_paper_width" name="receipt.paper_width" class="h-10 px-3 rounded border border-outline bg-surface"><option value="58">58</option><option value="80" selected>80</option></select></label>
                    <div class="pt-3 border-t border-outline flex justify-end">
                        <button type="button" class="inline-flex items-center justify-center h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">Simpan Struk (/settings)</button>
                    </div>
                </form>
                <div class="w-full max-w-[288px] justify-self-center self-start bg-background border border-outline rounded-md p-4 font-mono text-[12px]">
                    <p class="font-bold text-center">APOTEK SEHAT SENTOSA</p>
                    <p class="text-center text-neutral-600 mb-2">Jl. Jend. Sudirman Kav. 45</p>
                    <div class="border-t border-dashed border-neutral-300 pt-2 text-center text-neutral-600">Terima kasih, semoga lekas sembuh</div>
                </div>
            </section>

            <section id="sec-metode" class="set-panel hidden bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex-col gap-4">
                <h2 class="font-headline text-headline-md text-neutral-900 pb-2 border-b border-outline">Metode Pembayaran (/payment-methods)</h2>
                <form class="flex flex-col gap-4" onsubmit="return false;">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="flex flex-col gap-1"><span class="font-label text-label-sm">code *</span><input id="payment_methods--code" name="code" type="text" placeholder="CASH" class="h-10 px-3 rounded border border-outline"></label>
                        <label class="flex flex-col gap-1"><span class="font-label text-label-sm">name *</span><input id="payment_methods--name" name="name" type="text" placeholder="Tunai" class="h-10 px-3 rounded border border-outline"></label>
                        <label class="flex flex-col gap-1"><span class="font-label text-label-sm">method_type *</span><select id="payment_methods--method_type" name="method_type" class="h-10 px-3 rounded border border-outline bg-surface"><option value="cash" selected>cash</option><option value="bank">bank</option><option value="digital">digital</option><option value="credit">credit</option></select></label>
                        <label class="flex flex-col gap-1"><span class="font-label text-label-sm">fee_pct (contoh "0.0000")</span><input id="payment_methods--fee_pct" name="fee_pct" type="text" inputmode="decimal" placeholder="0.0000" class="h-10 px-3 rounded border border-outline text-right tabular-nums"></label>
                    </div>
                    <div class="pt-3 border-t border-outline flex justify-end">
                        <button type="button" class="inline-flex items-center justify-center h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">Simpan Metode (mockup)</button>
                    </div>
                </form>
            </section>

            <section id="sec-penomoran" class="set-panel hidden bg-surface border border-outline rounded-md p-4 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex-col gap-4">
                <h2 class="font-headline text-headline-md text-neutral-900 pb-2 border-b border-outline">Di luar API v1 — Penomoran Dokumen</h2>
                <p class="font-body text-body-md text-neutral-600">Format otomatis: INV/{YYYYMMDD}/{0000}, PO-{YYYYMMDD}-{000}. Tidak memiliki endpoint di api_contract_v1.md.</p>
            </section>
        </div>
    </div>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET /tenant, PUT /tenant, GET/PUT /settings, /payment-methods</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Apotek Sehat Sentosa</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">name</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">tenants.name</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">01.234.567.8-012.000</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">npwp</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">tenants.npwp</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">is_pkp</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">is_pkp</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">tenants.is_pkp</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">11.0000</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">vat_rate_pct</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">tenants.vat_rate_pct</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">— Level tenant —</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">branch_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">settings.branch_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">fifo</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">costing_method</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">settings.costing_method</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">30</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">stock.expiry_alert_days</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">settings.stock.expiry_alert_days</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">sales.block_below_cost</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">sales.block_below_cost</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">settings.sales.block_below_cost</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">APOTEK SEHAT SENTOSA — Jl. Jend. Sudirman Kav. 45</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">receipt.header</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">settings.receipt.header</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Terima kasih, semoga lekas sembuh</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">receipt.footer</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">settings.receipt.footer</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">80</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">receipt.paper_width</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">settings.receipt.paper_width</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">CASH</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">code</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">payment_methods.code</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Tunai</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">name</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">payment_methods.name</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">cash</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">method_type</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">payment_methods.method_type</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">0.0000</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">fee_pct</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">payment_methods.fee_pct</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">Tenant: name*, npwp, is_pkp, vat_rate_pct (code, status RO). Settings: costing_method, sales.block_below_cost, stock.expiry_alert_days, receipt.header, receipt.footer, receipt.paper_width. PaymentMethod: code*, name*, method_type (cash|bank|digital|credit), fee_pct.</p><p class="font-body text-body-sm text-neutral-600 mt-2">Field kontrak — /tenant: name, npwp, is_pkp, vat_rate_pct. /settings: costing_method, sales.block_below_cost, stock.expiry_alert_days, receipt.header, receipt.footer, receipt.paper_width. /payment-methods: code, name, method_type (cash|bank|digital|credit), fee_pct.</p><p class="font-body text-body-sm text-neutral-600 mt-2">Tenant (respons): id, code (RO), name, npwp, is_pkp, vat_rate_pct, status (RO: trial/active/suspended/closed).</p></section>
@endsection

@push('scripts')
    <script>
        (function () {
            if (!SIA.requireAuth()) return;

            let tenant = null;

            function showError(id, message) {
                const box = document.getElementById(id);
                if (!box) return;
                box.textContent = message;
                box.classList.remove('hidden');
            }

            function hideError(id) {
                const box = document.getElementById(id);
                if (box) box.classList.add('hidden');
            }

            function fillTenant() {
                if (!tenant) return;
                const identity = document.getElementById('tenant-identity-form');
                const tax = document.getElementById('tenant-tax-form');
                if (identity) {
                    identity.elements.name.value = tenant.name || '';
                    identity.elements.npwp.value = tenant.npwp || '';
                }
                if (tax) {
                    tax.elements.is_pkp.checked = !!tenant.is_pkp;
                    tax.elements.vat_rate_pct.value = tenant.vat_rate_pct || '0.0000';
                }
            }

            async function loadTenant() {
                try {
                    const result = await SIA.api('/tenant');
                    tenant = result.data;
                    fillTenant();
                } catch (error) {
                    SIA.notify(SIA.errorMessage(error), true);
                }
            }

            async function saveTenant(payload, errorId, button) {
                hideError(errorId);
                if (button) button.disabled = true;
                try {
                    const result = await SIA.api('/tenant', {
                        method: 'PUT',
                        body: JSON.stringify(payload),
                    });
                    tenant = result.data;
                    fillTenant();
                    SIA.notify('Data tenant berhasil disimpan.', false);
                } catch (error) {
                    showError(errorId, SIA.errorMessage(error));
                } finally {
                    if (button) button.disabled = false;
                }
            }

            const saveIdentity = document.getElementById('save-tenant-identity');
            if (saveIdentity) {
                saveIdentity.addEventListener('click', function () {
                    const form = document.getElementById('tenant-identity-form');
                    saveTenant({
                        name: form.elements.name.value.trim(),
                        npwp: form.elements.npwp.value.trim() || null,
                    }, 'tenant-identity-error', saveIdentity);
                });
            }

            const saveTax = document.getElementById('save-tenant-tax');
            if (saveTax) {
                saveTax.addEventListener('click', function () {
                    const form = document.getElementById('tenant-tax-form');
                    saveTenant({
                        is_pkp: form.elements.is_pkp.checked,
                        vat_rate_pct: form.elements.vat_rate_pct.value.trim() || '0.0000',
                    }, 'tenant-tax-error', saveTax);
                });
            }

            loadTenant();

            document.querySelectorAll('.set-tab').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const sec = btn.getAttribute('data-sec');
                    document.querySelectorAll('.set-tab').forEach(function (b) {
                        b.className = 'set-tab px-3 py-2 rounded text-neutral-600 hover:bg-background font-body text-body-md text-left';
                    });
                    btn.className = 'set-tab px-3 py-2 rounded bg-primary-soft text-on-primary-soft font-label text-label-sm text-left';
                    document.querySelectorAll('.set-panel').forEach(function (p) {
                        p.classList.add('hidden');
                        p.classList.remove('flex', 'grid');
                    });
                    const target = document.getElementById('sec-' + sec);
                    if (target) {
                        target.classList.remove('hidden');
                        target.classList.add(sec === 'struk' ? 'grid' : 'flex');
                    }
                });
            });
        })();
    </script>
@endpush

