@extends('layouts.app')

@section('title', 'Pengguna dan Peran')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="flex flex-col gap-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
                <a href="{{ route('dashboard') }}" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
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
                    <th class="px-3 py-3 font-label text-label-sm text-neutral-600">role</th>
                    <th class="px-3 py-3 font-label text-label-sm text-neutral-600">branch</th>
                    <th class="px-3 py-3 font-label text-label-sm text-neutral-600">pharmacist_id</th>
                    <th class="px-3 py-3 font-label text-label-sm text-neutral-600">is_active</th>
                </tr>
                </thead>
                <tbody id="user-rows" class="divide-y divide-outline">
                <tr><td colspan="6" class="px-4 py-3 font-body text-body-sm text-neutral-600">Memuat pengguna…</td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <div id="panel-peran" class="hidden grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <aside class="lg:col-span-3 bg-surface border border-outline rounded-md p-3 shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col gap-1">
            <div id="role-list" class="flex flex-col gap-1">
                <span class="px-3 py-2 font-body text-body-sm text-neutral-600">Memuat peran…</span>
            </div>
            <button type="button" id="new-role" class="px-3 py-2 rounded text-left font-label text-label-sm text-primary-dark hover:bg-background">+ Role baru</button>
            <p class="px-3 pt-2 font-body text-body-sm text-neutral-600">Role: name, permission_ids, is_system (RO).</p>
        </aside>

        <section class="lg:col-span-9 bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                    <tr class="bg-background border-b border-outline">
                        <th class="px-4 py-3 font-label text-label-sm text-neutral-600">module</th>
                        <th class="px-4 py-3 font-label text-label-sm text-neutral-600">permission_ids / aksi</th>
                    </tr>
                    </thead>
                    <tbody id="permission-rows" class="divide-y divide-outline">
                    <tr><td colspan="2" class="px-4 py-3 font-body text-body-sm text-neutral-600">Memuat izin…</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-3 border-t border-outline flex justify-end">
                <button type="button" id="save-role" class="inline-flex items-center justify-center h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">Simpan Role (PUT /roles)</button>
            </div>
        </section>
    </div>

    <aside id="user-drawer" class="hidden fixed right-0 top-0 bottom-0 w-96 max-w-[92vw] bg-surface border-l border-outline shadow-[0_10px_30px_rgba(15,23,42,0.15)] p-6 flex-col justify-between z-30 overflow-y-auto">
        <form id="user-form" class="flex flex-col gap-3" novalidate>
            <header class="flex items-center justify-between pb-3 border-b border-outline">
                <h2 class="font-title text-title-lg text-neutral-900">Tambah Pengguna</h2>
                <button type="button" id="close-user-drawer" aria-label="Tutup" class="w-8 h-8 rounded inline-flex items-center justify-center text-neutral-600 hover:bg-background"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span></button>
            </header>
            <label class="flex flex-col gap-1"><span class="font-label text-label-sm">branch_id *</span><select id="drawer-branch" name="branch_id" class="h-10 px-3 rounded border border-outline bg-surface"></select></label>
            <label class="flex flex-col gap-1"><span class="font-label text-label-sm">role_id *</span><select id="drawer-role" name="role_id" class="h-10 px-3 rounded border border-outline bg-surface"></select></label>
            <label class="flex flex-col gap-1"><span class="font-label text-label-sm">pharmacist_id</span><select id="drawer-pharmacist" name="pharmacist_id" class="h-10 px-3 rounded border border-outline bg-surface"><option value="">—</option></select></label>
            <label class="flex flex-col gap-1"><span class="font-label text-label-sm">name *</span><input name="name" type="text" placeholder="Nama lengkap" class="h-10 px-3 rounded border border-outline"></label>
            <label class="flex flex-col gap-1"><span class="font-label text-label-sm">email *</span><input name="email" type="email" placeholder="user@apotek.test" class="h-10 px-3 rounded border border-outline"></label>
            <label class="flex flex-col gap-1"><span class="font-label text-label-sm">is_active</span><select name="is_active" class="h-10 px-3 rounded border border-outline bg-surface"><option value="true" selected>Aktif (true)</option><option value="false">Nonaktif (false)</option></select></label>
            <label class="flex flex-col gap-1"><span class="font-label text-label-sm">password *</span><input name="password" type="password" placeholder="Minimal 8 karakter" class="h-10 px-3 rounded border border-outline"></label>
            <div id="user-form-error" role="alert" class="hidden rounded border border-danger bg-danger-soft px-3 py-2 font-body text-body-sm text-on-danger-soft"></div>
            <button type="button" id="save-user" class="w-full inline-flex items-center justify-center h-11 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark disabled:opacity-60">Simpan User (POST /users)</button>
        </form>
    </aside>

    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Halaman ini terhubung ke <strong>GET/POST /users, GET/POST/PUT /roles, GET /permissions</strong>.</p><p class="font-body text-body-sm text-neutral-600 mt-2">UserInput: branch_id*, role_id*, pharmacist_id, name*, email*, is_active, password (min. 8 karakter). RoleInput: name*, permission_ids. Role.is_system bersifat read-only.</p></section>
@endsection

@push('scripts')
    <script>
        (function () {
            if (!SIA.requireAuth()) return;

            let branches = [];
            let roles = [];
            let permissions = [];
            let me = null;
            let activeRoleId = null;

            const esc = SIA.escapeHtml;

            function extractRows(payload) {
                return Array.isArray(payload) ? payload : (payload && payload.data) || [];
            }

            function showFormError(message) {
                const box = document.getElementById('user-form-error');
                if (!box) return;
                box.textContent = message;
                box.classList.remove('hidden');
            }

            async function loadMe() {
                try {
                    const result = await SIA.api('/auth/me');
                    me = result.data;
                    const canManageRoles = (me.permissions || []).includes('roles.update');
                    const newRole = document.getElementById('new-role');
                    const saveRole = document.getElementById('save-role');
                    if (!canManageRoles) {
                        if (newRole) newRole.classList.add('hidden');
                        if (saveRole) saveRole.classList.add('hidden');
                    }
                    if (me.role && me.role.name === 'manager') {
                        const branchSelect = document.getElementById('drawer-branch');
                        if (branchSelect) branchSelect.disabled = true;
                    }
                } catch (error) {
                    // 401 sudah ditangani helper.
                }
            }

            async function loadBranches() {
                try {
                    const result = await SIA.api('/branches?per_page=100');
                    branches = result.data || [];
                    const select = document.getElementById('drawer-branch');
                    if (select) {
                        select.innerHTML = branches.map(function (branch) {
                            return '<option value="' + esc(branch.id) + '">' + esc(branch.name) + ' (' + esc(branch.code) + ')</option>';
                        }).join('');
                    }
                } catch (error) {
                    // Bisa gagal bila user tidak punya branches.view.
                }
            }

            async function loadUsers() {
                const tbody = document.getElementById('user-rows');
                if (!tbody) return;
                try {
                    const result = await SIA.api('/users?per_page=100');
                    const users = result.data || [];
                    const roleNames = {};
                    const branchNames = {};
                    roles.forEach(function (role) { roleNames[role.id] = role.name; });
                    branches.forEach(function (branch) { branchNames[branch.id] = branch.name; });

                    if (!users.length) {
                        tbody.innerHTML = '<tr><td colspan="6" class="px-4 py-3 font-body text-body-sm text-neutral-600">Belum ada pengguna.</td></tr>';
                        return;
                    }

                    tbody.innerHTML = users.map(function (user) {
                        const active = user.is_active
                            ? '<span class="inline-flex items-center px-3 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">Aktif</span>'
                            : '<span class="inline-flex items-center px-3 py-1 rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm">Nonaktif</span>';
                        return '<tr>' +
                            '<td class="px-4 py-3 font-label text-label-sm text-neutral-900">' + esc(user.name) + '</td>' +
                            '<td class="px-3 py-3 font-body text-body-sm text-neutral-600">' + esc(user.email) + '</td>' +
                            '<td class="px-3 py-3 font-body text-body-sm text-neutral-900">' + esc(roleNames[user.role_id] || user.role_id || '—') + '</td>' +
                            '<td class="px-3 py-3 font-body text-body-sm text-neutral-900">' + esc(branchNames[user.branch_id] || 'Semua cabang') + '</td>' +
                            '<td class="px-3 py-3 font-body text-body-sm text-neutral-600">' + esc(user.pharmacist_id || '—') + '</td>' +
                            '<td class="px-3 py-3">' + active + '</td>' +
                        '</tr>';
                    }).join('');
                } catch (error) {
                    tbody.innerHTML = '<tr><td colspan="6" class="px-4 py-3 font-body text-body-sm text-danger">' + esc(SIA.errorMessage(error)) + '</td></tr>';
                }
            }

            async function loadRoles() {
                const list = document.getElementById('role-list');
                if (!list) return;
                try {
                    const result = await SIA.api('/roles?per_page=100');
                    roles = result.data || [];
                    if (!roles.length) {
                        list.innerHTML = '<span class="px-3 py-2 font-body text-body-sm text-neutral-600">Belum ada peran.</span>';
                        return;
                    }
                    list.innerHTML = roles.map(function (role) {
                        const active = role.id === activeRoleId;
                        return '<button type="button" data-role-id="' + esc(role.id) + '" class="role-item px-3 py-2 rounded text-left font-body text-body-md ' + (active ? 'bg-primary-soft text-on-primary-soft font-label text-label-sm' : 'text-neutral-600 hover:bg-background') + '">' + esc(role.name) + (role.is_system ? ' (sistem)' : '') + '</button>';
                    }).join('');

                    list.querySelectorAll('.role-item').forEach(function (button) {
                        button.addEventListener('click', function () {
                            activeRoleId = Number(button.getAttribute('data-role-id'));
                            const role = roles.find(function (item) { return item.id === activeRoleId; });
                            const selected = (role && role.permission_ids) || [];
                            document.querySelectorAll('.permission-check').forEach(function (checkbox) {
                                checkbox.checked = selected.includes(Number(checkbox.value));
                            });
                            list.querySelectorAll('.role-item').forEach(function (item) {
                                const isActive = Number(item.getAttribute('data-role-id')) === activeRoleId;
                                item.className = 'role-item px-3 py-2 rounded text-left font-body text-body-md ' + (isActive ? 'bg-primary-soft text-on-primary-soft font-label text-label-sm' : 'text-neutral-600 hover:bg-background');
                            });
                            const save = document.getElementById('save-role');
                            if (save) save.textContent = 'Simpan Role (PUT /roles)';
                        });
                    });

                    if (!activeRoleId && roles.length) {
                        list.querySelector('.role-item').click();
                    }
                } catch (error) {
                    list.innerHTML = '<span class="px-3 py-2 font-body text-body-sm text-danger">' + esc(SIA.errorMessage(error)) + '</span>';
                }
            }

            async function loadPermissions() {
                const tbody = document.getElementById('permission-rows');
                if (!tbody) return;
                try {
                    const result = await SIA.api('/permissions');
                    permissions = extractRows(result);
                    const groups = {};
                    permissions.forEach(function (permission) {
                        const module = String(permission.name).split('.')[0];
                        (groups[module] = groups[module] || []).push(permission);
                    });

                    tbody.innerHTML = Object.keys(groups).sort().map(function (module) {
                        const checks = groups[module].map(function (permission) {
                            return '<label class="inline-flex items-center gap-1.5 mr-4 mb-1 font-body text-body-sm text-neutral-900">' +
                                '<input type="checkbox" class="permission-check w-4 h-4 rounded-sm text-primary" value="' + esc(permission.id) + '">' +
                                esc(permission.name) + '</label>';
                        }).join('');
                        return '<tr><td class="px-4 py-2 font-label text-label-sm text-neutral-900 align-top">' + esc(module) + '</td><td class="px-4 py-2">' + checks + '</td></tr>';
                    }).join('');

                    await loadRoles();
                } catch (error) {
                    tbody.innerHTML = '<tr><td colspan="2" class="px-4 py-3 font-body text-body-sm text-danger">' + esc(SIA.errorMessage(error)) + '</td></tr>';
                }
            }

            function selectedPermissionIds() {
                return Array.from(document.querySelectorAll('.permission-check:checked')).map(function (checkbox) {
                    return Number(checkbox.value);
                });
            }

            async function saveRole() {
                const permissionIds = selectedPermissionIds();
                const save = document.getElementById('save-role');
                if (save) save.disabled = true;
                try {
                    if (activeRoleId) {
                        const role = roles.find(function (item) { return item.id === activeRoleId; });
                        await SIA.api('/roles/' + activeRoleId, {
                            method: 'PUT',
                            body: JSON.stringify({ name: role.name, permission_ids: permissionIds }),
                        });
                    } else {
                        const name = window.prompt('Nama role baru:');
                        if (!name) return;
                        const result = await SIA.api('/roles', {
                            method: 'POST',
                            body: JSON.stringify({ name: name, permission_ids: permissionIds }),
                        });
                        activeRoleId = result.data.id;
                    }
                    SIA.notify('Role berhasil disimpan.', false);
                    await loadRoles();
                    await loadUsers();
                } catch (error) {
                    SIA.notify(SIA.errorMessage(error), true);
                } finally {
                    if (save) save.disabled = false;
                }
            }

            async function saveUser() {
                const form = document.getElementById('user-form');
                const save = document.getElementById('save-user');
                if (!form || !save) return;
                document.getElementById('user-form-error').classList.add('hidden');

                const payload = {
                    branch_id: Number(form.elements.branch_id.value),
                    role_id: Number(form.elements.role_id.value),
                    pharmacist_id: form.elements.pharmacist_id.value ? Number(form.elements.pharmacist_id.value) : null,
                    name: form.elements.name.value.trim(),
                    email: form.elements.email.value.trim(),
                    is_active: form.elements.is_active.value === 'true',
                    password: form.elements.password.value,
                };

                save.disabled = true;
                try {
                    await SIA.api('/users', { method: 'POST', body: JSON.stringify(payload) });
                    form.reset();
                    const drawer = document.getElementById('user-drawer');
                    drawer.classList.add('hidden');
                    drawer.classList.remove('flex');
                    SIA.notify('Pengguna berhasil ditambahkan.', false);
                    await loadUsers();
                } catch (error) {
                    showFormError(SIA.errorMessage(error));
                } finally {
                    save.disabled = false;
                }
            }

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

            const saveUserBtn = document.getElementById('save-user');
            if (saveUserBtn) saveUserBtn.addEventListener('click', saveUser);
            const saveRoleBtn = document.getElementById('save-role');
            if (saveRoleBtn) saveRoleBtn.addEventListener('click', saveRole);
            const newRoleBtn = document.getElementById('new-role');
            if (newRoleBtn) {
                newRoleBtn.addEventListener('click', function () {
                    activeRoleId = null;
                    document.querySelectorAll('.permission-check').forEach(function (checkbox) { checkbox.checked = false; });
                    document.querySelectorAll('.role-item').forEach(function (item) {
                        item.className = 'role-item px-3 py-2 rounded text-left font-body text-body-md text-neutral-600 hover:bg-background';
                    });
                    if (saveRoleBtn) saveRoleBtn.textContent = 'Simpan Role (POST /roles)';
                });
            }

            (async function init() {
                await loadMe();
                await Promise.all([loadBranches(), loadRoles()]);
                await Promise.all([loadUsers(), loadPermissions()]);
            })();
        })();
    </script>
@endpush
