@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <section class="w-full bg-surface border border-outline rounded-xl p-6 sm:p-8 shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
        <header class="mb-6 sm:mb-8 flex flex-col gap-2">
            <p class="font-label text-label-sm text-primary-dark uppercase tracking-[0.08em]">Akses akun</p>
            <h2 class="font-headline text-[28px] leading-9 text-neutral-900">Masuk ke akun Anda</h2>
            <p class="font-body text-body-md leading-6 text-neutral-600 max-w-[320px]">Gunakan kode tenant, email, dan kata sandi yang terdaftar.</p>
        </header>

        <form id="login-form" class="flex flex-col gap-5" novalidate>
            <div class="flex flex-col gap-1.5">
                <label for="tenant_code" class="font-label text-label-sm text-neutral-900">Kode Tenant <span class="text-danger dark:text-on-danger-soft">*</span></label>
                <div class="relative">
                    <span class="material-symbols-outlined text-[18px] text-neutral-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">apartment</span>
                    <input id="tenant_code" name="tenant_code" type="text" required value="demo" placeholder="Contoh: demo" autocomplete="organization" class="block w-full h-11 pl-11 pr-3 rounded-lg border border-outline bg-surface font-body text-body-md text-on-surface placeholder:text-neutral-400 focus:border-primary focus:ring-2 focus:ring-primary-ring/40">
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="email" class="font-label text-label-sm text-neutral-900">Email <span class="text-danger dark:text-on-danger-soft">*</span></label>
                <div class="relative">
                    <span class="material-symbols-outlined text-[18px] text-neutral-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">mail</span>
                    <input id="email" name="email" type="email" required placeholder="nama@apotek.com" inputmode="email" autocomplete="email" class="block w-full h-11 pl-11 pr-3 rounded-lg border border-outline bg-surface font-body text-body-md text-on-surface placeholder:text-neutral-400 focus:border-primary focus:ring-2 focus:ring-primary-ring/40">
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="login-password" class="font-label text-label-sm text-neutral-900">Kata Sandi <span class="text-danger dark:text-on-danger-soft">*</span></label>
                <div class="relative">
                    <span class="material-symbols-outlined text-[18px] text-neutral-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">lock</span>
                    <input id="login-password" name="password" type="password" required placeholder="Masukkan kata sandi" autocomplete="current-password" class="block w-full h-11 pl-11 pr-11 rounded-lg border border-outline bg-surface font-body text-body-md text-on-surface placeholder:text-neutral-400 focus:border-primary focus:ring-2 focus:ring-primary-ring/40">
                    <button type="button" id="toggle-password" aria-label="Tampilkan kata sandi" class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-md inline-flex items-center justify-center text-neutral-400 hover:text-neutral-900 hover:bg-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring">
                        <span id="toggle-password-icon" class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                    </button>
                </div>
            </div>

            <input id="ui--device_name" type="hidden" name="device_name" value="web">

            <div id="login-error" role="alert" class="hidden rounded-lg border border-danger bg-danger-soft px-3 py-2 font-body text-body-sm text-on-danger-soft"></div>

            <button type="submit" id="login-submit" class="w-full inline-flex items-center justify-center gap-2 h-11 px-4 rounded-lg bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring focus-visible:ring-offset-2 transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
                <span>Masuk</span>
            </button>
        </form>

        <p class="mt-6 pt-5 border-t border-outline text-center font-body text-body-sm text-neutral-600">
            Mengalami kendala masuk? Hubungi admin apotek Anda.
        </p>
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            const pwInput = document.getElementById('login-password');
            const toggleBtn = document.getElementById('toggle-password');
            const toggleIcon = document.getElementById('toggle-password-icon');
            if (pwInput && toggleBtn && toggleIcon) {
                toggleBtn.addEventListener('click', function () {
                    const isHidden = pwInput.type === 'password';
                    pwInput.type = isHidden ? 'text' : 'password';
                    toggleIcon.textContent = isHidden ? 'visibility_off' : 'visibility';
                    toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                });
            }

            const form = document.getElementById('login-form');
            const submit = document.getElementById('login-submit');
            const errorBox = document.getElementById('login-error');

            function showError(message) {
                if (!errorBox) return;
                errorBox.textContent = message;
                errorBox.classList.remove('hidden');
            }

            if (form && submit) {
                form.addEventListener('submit', async function (event) {
                    event.preventDefault();
                    errorBox.classList.add('hidden');

                    const email = form.elements.email.value.trim();
                    const password = form.elements.password.value;
                    const tenantCode = form.elements.tenant_code.value.trim();
                    const deviceName = form.elements.device_name.value || 'web';

                    if (!tenantCode || !email || !password) {
                        showError('Kode tenant, email, dan kata sandi wajib diisi.');
                        return;
                    }

                    submit.disabled = true;
                    SIA.clearSession();
                    SIA.set('device', deviceName);

                    try {
                        const result = await SIA.api('/auth/login', {
                            method: 'POST',
                            skipAuthRedirect: true,
                            body: JSON.stringify({
                                tenant_code: tenantCode,
                                email: email,
                                password: password,
                                device_name: deviceName,
                            }),
                        });

                        SIA.set('token', result.data.token);
                        SIA.set('tenant', tenantCode);

                        // respons login hanya token; cabang default diambil dari /auth/me
                        const me = await SIA.api('/auth/me');
                        SIA.set('branch', me.data.branch ? me.data.branch.id : '');

                        location.assign('/pilih-cabang');
                    } catch (error) {
                        if (error.retryAfter) {
                            showError(SIA.errorMessage(error) + ' Coba lagi dalam ' + error.retryAfter + ' detik.');
                        } else {
                            showError(SIA.errorMessage(error));
                        }
                        submit.disabled = false;
                    }
                });
            }
        })();
    </script>
@endpush
