# Update Progress — Batch 1 (Auth & Platform)

Terakhir diperbarui: 15 Desember 2026  
Branch: `staging`  
HEAD saat update ini dibuat: `56d38cb` (`add eloquent ORM`)

Dokumen ini mencatat posisi pengerjaan sampai tahap mana, berdasarkan kondisi repo aktual — bukan rencana awal. Sumber kebenaran tetap:

- Schema/ORM: `erd_sia_v3.md`
- Field, endpoint, status, dan format: `api_contract_v1.md`
- Tampilan mockup: Stitch project `projects/4286821628953402301` — “SIA Apotek Management Shell”

## Ringkasan posisi

| Tahap | Status | Bukti / catatan |
|---|---|---|
| 1. ERD v3 schema | ✅ Selesai & ter-commit | 34 tabel domain + migration constraints v3; HEAD `56d38cb` |
| 2. Eloquent ORM v3 | ✅ Selesai & ter-commit | Model domain v3 di `app/Models/` |
| 3. Penyelarasan Stitch Batch 1–6 | ✅ Selesai | 30/30 screen selesai & terverifikasi; lihat `stitch-api-alignment-batches.md` |
| 4. API Batch 1 (Laravel) | 🟡 Sebagian — sudah ditulis, belum terhubung | Controller/request/resource/middleware/support ada sebagai file lokal (untracked), tetapi `routes/api.php` masih default `GET /user` |
| 5. Frontend Blade Batch 1 | 🔴 Belum dikerjakan | Belum ada view Batch 1; `resources/views/` baru `welcome.blade.php`; `routes/web.php` masih hanya `/` |
| 6. Integrasi & QA Batch 1 | 🔴 Belum dikerjakan | Belum ada test khusus API/FE Batch 1; verifikasi end-to-end belum dilakukan |

**Kesimpulan singkat:** fondasi (schema + ORM + mockup Stitch) sudah selesai. Pekerjaan sekarang berhenti di tengah tahap API Batch 1: lapisan controller/request/resource sudah drafted, tetapi belum di-route, belum di-seed, belum dites, dan FE Blade-nya belum dibuat sama sekali.

---

## Yang sudah selesai

### 1. Schema & ORM ERD v3

- 34 tabel domain ERD v3 sudah dimigrasikan, ditambah Laravel defaults dan migration constraints terpusat `2026_12_15_000100_add_v3_foreign_keys_and_constraints.php`.
- Model Eloquent v3 sudah dibuat untuk domain.
- Deviasi ERD yang belum diperbaiki didokumentasikan di `erd-v3-implementation-gaps.md`.
- Database lokal (Sail/Postgres) sudah menjalankan migrasi v3, termasuk migration Sanctum `2026_12_15_163927_create_personal_access_tokens_table` (batch 2).

### 2. Stitch — Batch 1–6 selesai (30/30)

Seluruh screen Stitch sudah diselaraskan dengan `api_contract_v1.md` dan diverifikasi lewat `get_screen` + `download_file`:

- Batch 1 — Auth & Platform: Masuk; Pilih Cabang; Pengguna dan Peran; Pengaturan; Log Aktivitas.
- Batch 2 — Master & Produk.
- Batch 3 — Stok & Pembelian.
- Batch 4 — Penjualan, Resep & Struk.
- Batch 5 — Dashboard & Laporan.
- Batch 6 — Shell, Shift & Varian.

Catatan: hasil Stitch **tidak** otomatis menjadi Blade Laravel. Sampai update ini dibuat, `resources/views/` belum berisi implementasi Blade dari mockup tersebut.

---

## Yang sedang dikerjakan — API Batch 1 (baru drafted, belum terhubung)

File-file API Batch 1 berikut **sudah ditulis di working tree lokal, tetapi belum ter-commit dan belum terhubung ke route**:

### Controller (`app/Http/Controllers/Api/`)

| Controller | Method yang sudah ada |
|---|---|
| `AuthController` | `login`, `logout`, `me` |
| `TenantController` | `show`, `update` |
| `BranchController` | `index`, `store`, `show`, `update`, `destroy` |
| `UserController` | `index`, `store`, `show`, `update`, `destroy` |
| `RoleController` | `index`, `store`, `show`, `update`, `destroy` |
| `PermissionController` | `index` |
| `SettingController` | `index`, `save` |
| `ActivityLogController` | `index` |

### Pendukung API yang sudah ditulis

- Form Request: `LoginRequest`, `Store/UpdateBranchRequest`, `Store/UpdateUserRequest`, `Store/UpdateRoleRequest`, `UpdateTenantRequest`, `SaveSettingsRequest`.
- Resource: `TenantResource`, `BranchResource`, `UserResource`, `RoleResource`, `PermissionResource`, `SettingResource`, `ActivityLogResource`.
- Middleware: `EnsureActiveUser`, `EnsurePermission`, `ValidateBranchHeader`.
- `App\Support\ApiResponse` untuk envelope `{ "data": ... }`, pagination `{ "data": [...], "meta": {...} }`, dan error `{ "code": ..., "message": ... }`.
- `User::hasPermission()` ditambahkan untuk cek izin `modul.aksi`.
- `bootstrap/app.php` sudah mendaftarkan routing API, alias middleware (`active`, `permission`, `branch`), dan render exception JSON untuk `401 unauthenticated`, `403`-style permission manual, `404 not_found`, dan `422 validation_failed`.
- Sanctum sudah terpasang: `laravel/sanctum` di `composer.json`/`composer.lock`, `config/sanctum.php`, dan migration token sudah Ran.

### Catatan draft di luar Batch 1

Ada draft `Store/UpdatePaymentMethodRequest` dan `PaymentMethodResource`, tetapi **belum ada** `PaymentMethodController` dan belum ada route-nya. Ini bukan bagian dari penyelesaian FE Batch 1 saat ini; perlu diputuskan nanti saat mengerjakan master data/payment methods.

---

## Yang belum dikerjakan / belum terhubung

### 1. Route API Batch 1 belum dipasang

`routes/api.php` masih berisi route default hasil `install:api`:

```php
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
```

Verifikasi terakhir dengan `php artisan route:list --path=api` menunjukkan hanya **1 route** (`GET api/user`). Artinya semua controller Batch 1 di atas **belum bisa dipanggil** dari frontend.

Endpoint Batch 1 yang masih harus dipasang ke `routes/api.php`:

- `POST /auth/login`
- `POST /auth/logout`
- `GET /auth/me`
- `GET /tenant`, `PUT /tenant`
- `GET/POST /branches`, `GET/PUT/DELETE /branches/{id}`
- `GET/POST /users`, `GET/PUT/DELETE /users/{id}`
- `GET/POST /roles`, `GET/PUT/DELETE /roles/{id}`
- `GET /permissions`
- `GET/PUT /settings`
- `GET /activity-logs`

Setiap endpoint terproteksi harus memakai `auth:sanctum` + middleware aktif + `permission:<modul.aksi>` sesuai `api_contract_v1.md`.

### 2. Sanctum belum benar-benar bisa dipakai login

- `AuthController@login` sudah memanggil `$user->createToken(...)`.
- Namun `App\Models\User` **belum** memakai trait `Laravel\Sanctum\HasApiTokens`, sehingga pembuatan token berpotensi error saat runtime.
- Ini harus diperbaiki sebelum login dites.

### 3. Seed & factory belum siap untuk data v3

- `DatabaseSeeder` masih default Laravel: membuat `test@example.com` lewat `UserFactory`.
- `UserFactory` masih default dan belum mengisi field v3 (`tenant_id`, `branch_id`, `role_id`, `pharmacist_id`, `is_active`).
- Database saat ini masih kosong untuk data aplikasi: `tenants=0`, `branches=0`, `users=0`, `roles=0`, `permissions=0`, `personal_access_tokens=0`.

Akibatnya login end-to-end belum bisa dites. Perlu seed data awal minimal: permissions sesuai kontrak, satu tenant, branch utama, role sistem/admin beserta permissions-nya, dan satu user login.

### 4. Frontend Blade Batch 1 belum dibuat

Screen Batch 1 berikut **belum ada** sebagai Blade Laravel:

- Masuk (login)
- Pilih Cabang
- Pengguna dan Peran
- Pengaturan
- Log Aktivitas

Kondisi saat ini:

- `resources/views/` hanya berisi `welcome.blade.php`.
- `routes/web.php` masih hanya route `/` ke `welcome`.
- Belum ada pemanggilan `fetch()` ke `/api/...`, penyimpanan Bearer token, header `X-Branch-Id`, atau alur pilih cabang di Blade.

### 5. Test & verifikasi Batch 1 belum dilakukan

- Belum ada test khusus untuk API/FE Batch 1 (auth, branch, user, role, settings, activity logs).
- Belum ada bukti verifikasi end-to-end: login → pilih cabang → CRUD user/role → settings → activity log.
- Perubahan API saat ini masih berstatus lokal: `composer.json`, `composer.lock`, dan `bootstrap/app.php` modified; controller/request/resource/middleware/support/`routes/api.php`/`config/sanctum.php`/migration token/`stitch-api-alignment-batches.md` masih untracked.

---

## Langkah berikutnya (urutan yang disarankan)

1. **Perbaiki Sanctum di model `User`** — tambahkan `HasApiTokens`, lalu jalankan Pint/syntax check.
2. **Pasang `routes/api.php` Batch 1** sesuai `api_contract_v1.md`, lengkap dengan `auth:sanctum`, `active`, dan permission per endpoint.
3. **Buat seed/factory v3 minimal** — permissions, tenant demo, branch utama, role admin/sistem, dan user login; jalankan di Sail (`migrate` bila perlu + `db:seed`).
4. **Buat Blade FE Batch 1** — login, pilih cabang, pengguna/peran, pengaturan, log aktivitas. `routes/web.php` hanya untuk render halaman; semua data/aksi lewat `/api` dengan Bearer token dan `X-Branch-Id` setelah cabang dipilih.
5. **Tambahkan test feature Batch 1** — login sukses/gagal, `me`, CRUD branch/user/role, settings upsert, filter activity logs, permission ditolak (`403`), dan isolasi tenant (`404` lintas tenant).
6. **Verifikasi & commit** — `route:list --path=api`, test terkait, dan `vendor/bin/pint --dirty --format agent`, lalu commit API + FE Batch 1.

---

## Status akhir saat dokumen ini dibuat

- **Selesai:** ERD v3 schema, ORM, dan seluruh mockup Stitch Batch 1–6 (30/30).
- **Berhenti di:** API Batch 1 sudah drafted (controller/request/resource/middleware/support) tetapi **belum di-route, belum di-seed, belum dites**.
- **Belum mulai:** implementasi Blade FE Batch 1 di Laravel.
- **Blocker terdekat:** `HasApiTokens` belum dipasang di `User`, `routes/api.php` masih default, dan database belum punya data seed untuk login.
