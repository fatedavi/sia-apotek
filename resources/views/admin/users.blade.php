@extends('layouts.app')

@section('title', 'Pengguna dan Peran')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="flex flex-col gap-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
                <a href="#" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
                <a href="{{ route('pengaturan') }}" class="hover:text-primary-dark">Pengaturan</a><span aria-hidden="true">/</span>
                <span class="text-neutral-900 font-medium">Pengguna dan Peran</span>
            </nav>
            <h1 class="font-headline text-headline-lg text-neutral-900">Pengguna dan Peran</h1>
            
        </div>
        <button type="button" id="open-user-drawer" class="inline-flex items-center justify-center gap-2 h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person_add</span><span>Tambah Pengguna</span>
        </button>
    </div>

    <div class="border-b border-outline flex items-center gap-6">
        <button type="button" id="tab-pengguna" class="pb-3 border-b-2 border-primary font-label text-label-lg text-primary-dark">Pengguna</button>
        <button type="button" id="tab-peran" class="pb-3 font-body text-body-md text-neutral-600 hover:text-neutral-900">Peran</button>
    </div>

    <section id="panel-pengguna" class="bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                <tr class="bg-background border-b border-outline">
                    <th class="px-4 py-3 font-label text-label-sm text-neutral-600">name</th>
                    <th class="px-3 py-3 font-label text-label-sm text-neutral-600">email</th>
                    <th class="px-3 py-3 font-label text-label-sm text-neutral-600">role_id</th>
                    <th class="px-3 py-3 font-label text-label-sm text-neutral-600">branch_id</th>
                    <th class="px-3 py-3 font-label text-label-sm text-neutral-600">pharmacist_id</th>
                    <th class="px-3 py-3 font-label text-label-sm text-neutral-600">is_active</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                <tr>
                    <td class="px-4 py-3 font-label text-label-sm text-neutral-900">apt. Rina Kusuma, S.Farm</td>
                    <td class="px-3 py-3 font-body text-body-sm text-neutral-600">rina.kusuma@apoteksehat.id</td>
                    <td class="px-3 py-3"><span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-primary-soft text-on-primary-soft font-label text-label-sm">Apoteker</span></td>
                    <td class="px-3 py-3 font-body text-body-sm text-neutral-900">Cabang Pusat</td>
                    <td class="px-3 py-3 font-body text-body-sm text-neutral-600">1</td>
                    <td class="px-3 py-3"><span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr>
                    <td class="px-4 py-3 font-label text-label-sm text-neutral-900">Dewi Lestari</td>
                    <td class="px-3 py-3 font-body text-body-sm text-neutral-600">dewi.lestari@apoteksehat.id</td>
                    <td class="px-3 py-3"><span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-info-soft text-on-info-soft font-label text-label-sm">Kasir</span></td>
                    <td class="px-3 py-3 font-body text-body-sm text-neutral-900">Cabang Pusat</td>
                    <td class="px-3 py-3 font-body text-body-sm text-neutral-600">—</td>
                    <td class="px-3 py-3"><span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">Aktif</span></td>
                </tr>
                <tr>
                    <td class="px-4 py-3 font-label text-label-sm text-neutral-900">Hendra Wijaya</td>
                    <td class="px-3 py-3 font-body text-body-sm text-neutral-600">hendra@apoteksehat.id</td>
                    <td class="px-3 py-3"><span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-warning-soft text-on-warning-soft font-label text-label-sm">Gudang</span></td>
                    <td class="px-3 py-3 font-body text-body-sm text-neutral-900">Cabang Kemang</td>
                    <td class="px-3 py-3 font-body text-body-sm text-neutral-600">—</td>
                    <td class="px-3 py-3"><span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm">Nonaktif</span></td>
                </tr>
                </tbody>
            </table>
        </div>
    </section>

    <div id="panel-peran" class="hidden grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <aside class="lg:col-span-3 bg-surface border border-outline rounded-md p-3 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-1">
            <span class="px-3 py-2 rounded bg-primary-soft text-on-primary-soft font-label text-label-sm text-left">Apoteker (APJ)</span>
            <a href="#" class="px-3 py-2 rounded text-neutral-600 hover:bg-background font-body text-body-md text-left">Pemilik</a>
            <a href="#" class="px-3 py-2 rounded text-neutral-600 hover:bg-background font-body text-body-md text-left">Asisten Apoteker</a>
            <a href="#" class="px-3 py-2 rounded text-neutral-600 hover:bg-background font-body text-body-md text-left">Kasir</a>
            <a href="#" class="px-3 py-2 rounded text-neutral-600 hover:bg-background font-body text-body-md text-left">Gudang</a>
            <a href="#" class="px-3 py-2 rounded text-neutral-600 hover:bg-background font-body text-body-md text-left">Keuangan</a>
            <a href="#" class="px-3 py-2 rounded text-neutral-600 hover:bg-background font-body text-body-md text-left">Admin</a>
            <p class="px-3 pt-2 font-body text-body-sm text-neutral-600">Role: name, permission_ids, is_system (RO).</p>
        </aside>

        <section class="lg:col-span-9 bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                    <tr class="bg-background border-b border-outline">
                        <th class="px-4 py-3 font-label text-label-sm text-neutral-600">permission_ids / module</th>
                        <th class="px-3 py-3 font-label text-label-sm text-neutral-600 text-center">view</th>
                        <th class="px-3 py-3 font-label text-label-sm text-neutral-600 text-center">create</th>
                        <th class="px-3 py-3 font-label text-label-sm text-neutral-600 text-center">update</th>
                        <th class="px-3 py-3 font-label text-label-sm text-neutral-600 text-center">delete/void</th>
                        <th class="px-4 py-3 font-label text-label-sm text-neutral-600 text-center">approve</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-outline">
                    <tr><td class="px-4 py-2 font-label text-label-sm">Penjualan <span class="block font-body text-body-sm text-neutral-600">sales.view · sales.create · sales.post · sales.void</span></td><td class="text-center"><input id="role_permissions--permission_ids--r1" name="permission_ids" type="checkbox" checked class="w-4 h-4 rounded-sm text-primary"></td><td class="text-center"><input id="role_permissions--permission_ids--r2" name="permission_ids" type="checkbox" checked class="w-4 h-4 rounded-sm text-primary"></td><td class="text-center"><input id="role_permissions--permission_ids--r3" name="permission_ids" type="checkbox" checked class="w-4 h-4 rounded-sm text-primary"></td><td class="text-center"><input id="role_permissions--permission_ids--r4" name="permission_ids" type="checkbox" checked class="w-4 h-4 rounded-sm text-primary"></td><td class="text-center"><input id="role_permissions--permission_ids--r5" name="permission_ids" type="checkbox" class="w-4 h-4 rounded-sm text-primary"></td></tr>
                    <tr><td class="px-4 py-2 font-label text-label-sm">Pembelian <span class="block font-body text-body-sm text-neutral-600">purchases.view · purchases.create · purchases.post · purchases.void</span></td><td class="text-center"><input id="role_permissions--permission_ids--r6" name="permission_ids" type="checkbox" checked class="w-4 h-4 rounded-sm text-primary"></td><td class="text-center"><input id="role_permissions--permission_ids--r7" name="permission_ids" type="checkbox" checked class="w-4 h-4 rounded-sm text-primary"></td><td class="text-center"><input id="role_permissions--permission_ids--r8" name="permission_ids" type="checkbox" checked class="w-4 h-4 rounded-sm text-primary"></td><td class="text-center"><input id="role_permissions--permission_ids--r9" name="permission_ids" type="checkbox" class="w-4 h-4 rounded-sm text-primary"></td><td class="text-center"><input id="role_permissions--permission_ids--r10" name="permission_ids" type="checkbox" class="w-4 h-4 rounded-sm text-primary"></td></tr>
                    <tr><td class="px-4 py-2 font-label text-label-sm">Stok <span class="block font-body text-body-sm text-neutral-600">stock.view · stock.update</span></td><td class="text-center"><input id="role_permissions--permission_ids--r11" name="permission_ids" type="checkbox" checked class="w-4 h-4 rounded-sm text-primary"></td><td class="text-center"><input id="role_permissions--permission_ids--r12" name="permission_ids" type="checkbox" class="w-4 h-4 rounded-sm text-primary"></td><td class="text-center"><input id="role_permissions--permission_ids--r13" name="permission_ids" type="checkbox" checked class="w-4 h-4 rounded-sm text-primary"></td><td class="text-center"><input id="role_permissions--permission_ids--r14" name="permission_ids" type="checkbox" class="w-4 h-4 rounded-sm text-primary"></td><td class="text-center"><input id="role_permissions--permission_ids--r15" name="permission_ids" type="checkbox" class="w-4 h-4 rounded-sm text-primary"></td></tr>
                    <tr><td class="px-4 py-2 font-label text-label-sm">Master Data <span class="block font-body text-body-sm text-neutral-600">products.view · products.create · products.update</span></td><td class="text-center"><input id="role_permissions--permission_ids--r16" name="permission_ids" type="checkbox" checked class="w-4 h-4 rounded-sm text-primary"></td><td class="text-center"><input id="role_permissions--permission_ids--r17" name="permission_ids" type="checkbox" checked class="w-4 h-4 rounded-sm text-primary"></td><td class="text-center"><input id="role_permissions--permission_ids--r18" name="permission_ids" type="checkbox" checked class="w-4 h-4 rounded-sm text-primary"></td><td class="text-center"><input id="role_permissions--permission_ids--r19" name="permission_ids" type="checkbox" class="w-4 h-4 rounded-sm text-primary"></td><td class="text-center"><input id="role_permissions--permission_ids--r20" name="permission_ids" type="checkbox" class="w-4 h-4 rounded-sm text-primary"></td></tr>
                    <tr><td class="px-4 py-2 font-label text-label-sm">Pengaturan <span class="block font-body text-body-sm text-neutral-600">settings.view · settings.update · tenant.view</span></td><td class="text-center"><input id="role_permissions--permission_ids--r21" name="permission_ids" type="checkbox" checked class="w-4 h-4 rounded-sm text-primary"></td><td class="text-center"><input id="role_permissions--permission_ids--r22" name="permission_ids" type="checkbox" class="w-4 h-4 rounded-sm text-primary"></td><td class="text-center"><input id="role_permissions--permission_ids--r23" name="permission_ids" type="checkbox" checked class="w-4 h-4 rounded-sm text-primary"></td><td class="text-center"><input id="role_permissions--permission_ids--r24" name="permission_ids" type="checkbox" class="w-4 h-4 rounded-sm text-primary"></td><td class="text-center"><input id="role_permissions--permission_ids--r25" name="permission_ids" type="checkbox" class="w-4 h-4 rounded-sm text-primary"></td></tr>
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-3 border-t border-outline flex justify-end">
                <button type="button" class="inline-flex items-center justify-center h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">Simpan Role (POST/PUT /roles)</button>
            </div>
        </section>
    </div>

    <aside id="user-drawer" class="hidden fixed right-0 top-0 bottom-0 w-96 max-w-[92vw] bg-surface border-l border-outline shadow-[0_10px_30px_rgba(15,23,42,0.15)] p-6 flex-col justify-between z-30 overflow-y-auto">
        <form class="flex flex-col gap-3" onsubmit="return false;">
            @csrf
            <header class="flex items-center justify-between pb-3 border-b border-outline">
                <h2 class="font-title text-title-lg text-neutral-900">Tambah Pengguna</h2>
                <button type="button" id="close-user-drawer" aria-label="Tutup" class="w-8 h-8 rounded inline-flex items-center justify-center text-neutral-600 hover:bg-background"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span></button>
            </header>
            <label class="flex flex-col gap-1"><span class="font-label text-label-sm">branch_id *</span><select id="users--branch_id" name="branch_id" class="h-10 px-3 rounded border border-outline bg-surface"><option value="1">1 — Cabang Pusat</option><option value="2">2 — Cabang Kemang</option></select></label>
            <label class="flex flex-col gap-1"><span class="font-label text-label-sm">role_id *</span><select id="users--role_id" name="role_id" class="h-10 px-3 rounded border border-outline bg-surface"><option value="3">3 — Kasir</option><option value="2">2 — Apoteker</option><option value="1">1 — Admin</option></select></label>
            <label class="flex flex-col gap-1"><span class="font-label text-label-sm">pharmacist_id</span><select id="users--pharmacist_id" name="pharmacist_id" class="h-10 px-3 rounded border border-outline bg-surface"><option value="">—</option><option value="1">1 — apt. Rina Kusuma</option></select></label>
            <label class="flex flex-col gap-1"><span class="font-label text-label-sm">name *</span><input id="users--name" name="name" type="text" placeholder="Nama lengkap" class="h-10 px-3 rounded border border-outline"></label>
            <label class="flex flex-col gap-1"><span class="font-label text-label-sm">email *</span><input id="users--email" name="email" type="email" placeholder="user@apotek.test" class="h-10 px-3 rounded border border-outline"></label>
            <label class="flex flex-col gap-1"><span class="font-label text-label-sm">is_active</span><select id="users--is_active" name="is_active" class="h-10 px-3 rounded border border-outline bg-surface"><option value="true" selected>Aktif (true)</option><option value="false">Nonaktif (false)</option></select></label>
            <label class="flex flex-col gap-1"><span class="font-label text-label-sm">password *</span><input id="users--password" name="password" type="password" placeholder="password" class="h-10 px-3 rounded border border-outline"></label>
            <button type="button" class="w-full inline-flex items-center justify-center h-11 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">Simpan User (POST /users)</button>
        </form>
    </aside>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET/POST/PUT/DELETE /users, /roles, GET /permissions</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">permission_ids</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">permission_ids</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">role_permissions.permission_ids</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">1 — Cabang Pusat</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">branch_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">users.branch_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">3 — Kasir</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">role_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">users.role_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">—</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">pharmacist_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">users.pharmacist_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Nama lengkap</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">name</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">users.name</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">user@apotek.test</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">email</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">users.email</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Aktif (true)</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">is_active</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">users.is_active</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">password</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">password</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">users.password</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">UserInput: branch_id*, role_id*, pharmacist_id, name*, email*, is_active, password. RoleInput: name*, permission_ids. Permission.name berformat modul.aksi; Role.is_system RO.</p><p class="font-body text-body-sm text-neutral-600 mt-2">Field kontrak — UserInput: branch_id, role_id, pharmacist_id, name, email, is_active, password. RoleInput: name, permission_ids. Permission.name = modul.aksi (GET /permissions).</p></section>
@endsection

@push('scripts')
    <script>
        (function () {
            const tp = document.getElementById('tab-pengguna');
            const tr = document.getElementById('tab-peran');
            const pp = document.getElementById('panel-pengguna');
            const pr = document.getElementById('panel-peran');
            if (tp && tr && pp && pr) {
                tp.addEventListener('click', function () {
                    pp.classList.remove('hidden'); pr.classList.add('hidden'); pr.classList.remove('grid');
                    tp.className = 'pb-3 border-b-2 border-primary font-label text-label-lg text-primary-dark';
                    tr.className = 'pb-3 font-body text-body-md text-neutral-600 hover:text-neutral-900';
                });
                tr.addEventListener('click', function () {
                    pr.classList.remove('hidden'); pr.classList.add('grid'); pp.classList.add('hidden');
                    tr.className = 'pb-3 border-b-2 border-primary font-label text-label-lg text-primary-dark';
                    tp.className = 'pb-3 font-body text-body-md text-neutral-600 hover:text-neutral-900';
                });
            }
            const d = document.getElementById('user-drawer');
            const o = document.getElementById('open-user-drawer');
            const c = document.getElementById('close-user-drawer');
            if (d && o && c) {
                o.addEventListener('click', function () { d.classList.remove('hidden'); d.classList.add('flex'); });
                c.addEventListener('click', function () { d.classList.add('hidden'); d.classList.remove('flex'); });
            }
        })();
    </script>
@endpush
