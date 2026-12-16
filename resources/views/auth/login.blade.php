@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <section class="w-full max-w-md bg-surface border border-outline rounded-md p-2xl shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
        <header class="mb-xl flex flex-col gap-xs">
            <h2 class="font-headline text-headline-lg text-neutral-900">Masuk ke Akun Anda</h2>
            <p class="font-body text-body-md text-neutral-600 text-balance">Gunakan kode tenant, email, dan kata sandi yang terdaftar di apotek Anda.</p>
        </header>

        <form class="flex flex-col gap-lg" onsubmit="return false;">
            <label class="flex flex-col gap-xs">
                <span class="font-label text-label-sm text-neutral-900">Kode Tenant <span class="text-danger">*</span></span>
                <span class="relative flex items-center">
                    <span class="material-symbols-outlined text-[18px] text-neutral-400 absolute left-md pointer-events-none" aria-hidden="true">apartment</span>
                    <input name="tenant_code" type="text" required placeholder="tenant_code" autocomplete="organization" class="w-full h-10 pl-2xl pr-md rounded border border-outline bg-surface font-body text-body-md text-on-surface placeholder:text-neutral-400 focus:border-primary focus:ring-2 focus:ring-primary-ring focus:outline-none">
                </span>
                <span class="font-body text-body-sm text-neutral-500">tenant_code — wajib; email unik per tenant</span>
            </label>

            <label class="flex flex-col gap-xs">
                <span class="font-label text-label-sm text-neutral-900">Email <span class="text-danger">*</span></span>
                <span class="relative flex items-center">
                    <span class="material-symbols-outlined text-[18px] text-neutral-400 absolute left-md pointer-events-none" aria-hidden="true">mail</span>
                    <input name="email" type="email" required placeholder="email" inputmode="email" autocomplete="email" class="w-full h-10 pl-2xl pr-md rounded border border-outline bg-surface font-body text-body-md text-on-surface placeholder:text-neutral-400 focus:border-primary focus:ring-2 focus:ring-primary-ring focus:outline-none">
                </span>
            </label>

            <label class="flex flex-col gap-xs">
                <span class="font-label text-label-sm text-neutral-900">Kata Sandi <span class="text-danger">*</span></span>
                <span class="relative flex items-center">
                    <span class="material-symbols-outlined text-[18px] text-neutral-400 absolute left-md pointer-events-none" aria-hidden="true">lock</span>
                    <input id="login-password" name="password" type="password" required placeholder="password" autocomplete="current-password" class="w-full h-10 pl-2xl pr-2xl rounded border border-outline bg-surface font-body text-body-md text-on-surface placeholder:text-neutral-400 focus:border-primary focus:ring-2 focus:ring-primary-ring focus:outline-none">
                    <button type="button" id="toggle-password" aria-label="Tampilkan kata sandi" class="absolute right-sm w-8 h-8 rounded inline-flex items-center justify-center text-neutral-400 hover:text-neutral-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring">
                        <span id="toggle-password-icon" class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                    </button>
                </span>
            </label>

            <input type="hidden" name="device_name" value="web">
            <p class="font-body text-body-sm text-neutral-500">device_name dikirim otomatis dari perangkat/sesi ini.</p>

            <a href="{{ route('pilih-cabang') }}" class="w-full inline-flex items-center justify-center gap-sm h-11 px-lg rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-ring transition-colors duration-state-change">
                <span>Masuk</span>
            </a>
        </form>

        <footer class="mt-xl pt-lg border-t border-outline text-center">
            <p class="font-body text-body-sm text-neutral-600">Mengalami kendala masuk? Hubungi Admin Apotek Anda.</p>
        </footer>
    </section>
    <section class="mt-xl border rounded-md p-lg shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-xs">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>POST /auth/login</strong></p><p class="font-body text-body-sm text-neutral-600 mt-sm">tenant_code*, email*, password*, device_name (web). Respons: token, token_type Bearer, expires_at.</p></section>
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
        })();
    </script>
@endpush
