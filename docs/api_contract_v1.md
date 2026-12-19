# SIA Apotek API v1.0.0

Kontrak API SIA Apotek Tahap 1 (34 tabel, lihat `erd_sia_v3.md`). Padanan dari `api_contract_v1.yaml`.

## Konvensi
- Autentikasi: `Authorization: Bearer <token>` (Sanctum). Tenant diambil dari token dan tidak pernah dikirim di body.
- Endpoint terikat cabang wajib header `X-Branch-Id`.
- Respons sukses dibungkus `{ "data": ... }`. Daftar berhalaman: `{ "data": [...], "meta": {...} }`.
- Uang, jumlah, dan persen dikirim sebagai **string desimal** (`"270000.00"`, `"15.0000"`). Semua `*_base` dalam satuan dasar.
- Waktu ISO 8601 dengan zona (`timestamptz`). Tanggal `YYYY-MM-DD`.
- `PUT` pada master menimpa seluruh isi. Master memakai soft delete (`DELETE` memberi 204).
- Dokumen transaksi (pembelian, penjualan, pembayaran, opname) tidak punya `DELETE`. Gunakan `.../void` atau `.../cancel`.
- Operasi bertanda `x-permission` memerlukan izin itu (format `modul.aksi`, lihat `GET /permissions`).
- Peringatan tidak memblokir: `is_below_cost`, `warnings`. Pemblokiran hanya lewat pengaturan `sales.block_below_cost`.

## Status dokumen
- Penjualan: `pending` -> `posted` -> `void`; `pending` -> `void`.
- Pembelian: `pending` -> `posted` -> `void`; `pending` -> `void`.
- Opname: `draft` -> `counting` -> `approved`; `draft|counting` -> `canceled`.
- Resep: `open` -> `dispensed`; `open` -> `canceled`.

## Kode galat (`ErrorResponse.code`)
| HTTP | code | Arti |
|---|---|---|
| 401 | `unauthenticated` | Token tidak valid |
| 403 | `forbidden` | Izin kurang |
| 404 | `not_found` | Data tidak ada di tenant ini |
| 409 | `invalid_state` | Status dokumen tidak mengizinkan aksi |
| 409 | `insufficient_stock` | Stok siap jual kurang. `details`: product_id, requested_base, available_base |
| 409 | `batch_already_used` | Void pembelian ditolak karena batch sudah terpakai |
| 409 | `in_use` | Master masih dipakai transaksi |
| 422 | `validation_failed` | Validasi field. Lihat `errors` |
| 422 | `prescription_required` | Ada produk golongan terkontrol tanpa resep `open` |
| 422 | `payment_insufficient` | Total pembayaran kurang dari total tagihan |
| 422 | `amount_exceeds_outstanding` | Pembayaran supplier melebihi sisa hutang |
| 422 | `below_cost_blocked` | Harga di bawah modal dan pengaturan memblokir |
| 429 | `too_many_requests` | Terlalu banyak percobaan login. Respons menyertakan `retry_after` (detik). |

---

## Daftar Isi

- [Auth](#auth)
- [Platform](#platform)
- [Master Data](#master-data)
- [Produk dan Harga](#produk-dan-harga)
- [Stok](#stok)
- [Pembelian](#pembelian)
- [Penjualan](#penjualan)
- [Resep](#resep)
- [Laporan](#laporan)

- [Skema Data](#skema-data)

## Auth

### `POST /auth/login`

**Login**  
operationId: `login`  
Izin: publik

Email unik per tenant, sehingga login butuh `tenant_code`.

Body (`object`):

```json
{
  "tenant_code": "string",
  "email": "user@apotek.test",
  "password": "string",
  "device_name": "string"
}
```
Respons `200`:

```json
{
  "data": {
    "token": "string",
    "token_type": "Bearer",
    "expires_at": "2026-12-15T10:00:00+07:00"
  }
}
```
Galat: `422`

### `POST /auth/logout`

**Logout (cabut token)**  
operationId: `logout`

Respons `204`: tanpa isi.

Galat: `401`

### `GET /auth/me`

**Profil, cabang, dan izin user**  
operationId: `me`

Respons `200`:

```json
{
  "data": {
    "user": {
      "id": 1,
      "branch_id": 1,
      "role_id": 1,
      "pharmacist_id": 1,
      "name": "string",
      "email": "user@apotek.test",
      "is_active": true,
      "created_at": "2026-12-15T10:00:00+07:00",
      "updated_at": "2026-12-15T10:00:00+07:00"
    },
    "branch": {
      "id": 1,
      "code": "string",
      "name": "string",
      "address": "string",
      "license_number": "string",
      "pharmacist_in_charge_id": 1,
      "is_main": true,
      "created_at": "2026-12-15T10:00:00+07:00",
      "updated_at": "2026-12-15T10:00:00+07:00"
    },
    "tenant": {
      "id": 1,
      "code": "string",
      "name": "string",
      "npwp": "string",
      "is_pkp": true,
      "vat_rate_pct": "0.0000",
      "status": "trial"
    },
    "role": {
      "id": 1,
      "name": "string"
    },
    "permissions": [
      "string"
    ]
  }
}
```
Galat: `401`

## Platform

Tenant, cabang, user, role, pengaturan, audit.

### `GET /tenant`

**Profil tenant sendiri**  
operationId: `getTenant`  
Izin: `tenant.view`

Respons `200`: `Tenant`, lihat Skema Data.

Galat: `401`, `403`

### `PUT /tenant`

**Ubah profil tenant (PKP dan tarif PPN)**  
operationId: `updateTenant`  
Izin: `tenant.update`

Body (`TenantInput`):

```json
{
  "name": "string",
  "npwp": "string",
  "is_pkp": true,
  "vat_rate_pct": "0.0000"
}
```
Respons `200`: `Tenant`, lihat Skema Data.

Galat: `401`, `403`, `422`

### `GET /branches`

**Daftar cabang**  
operationId: `listBranch`  
Izin: `branches.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `q` | query | string | tidak | Pencarian teks (kode, nama, barcode, nomor). |

Respons `200`: `array<Branch>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `POST /branches`

**Tambah cabang**  
operationId: `createBranch`  
Izin: `branches.create`

Body (`BranchInput`):

```json
{
  "code": "string",
  "name": "string",
  "address": "string",
  "license_number": "string",
  "pharmacist_in_charge_id": 1,
  "is_main": true
}
```
Respons `201`: `Branch`, lihat Skema Data.

Galat: `401`, `403`, `422`

### `GET /branches/{id}`

**Detail cabang**  
operationId: `getBranch`  
Izin: `branches.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `200`: `Branch`, lihat Skema Data.

Galat: `401`, `403`, `404`

### `PUT /branches/{id}`

**Ubah cabang**  
operationId: `updateBranch`  
Izin: `branches.update`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Body (`BranchInput`):

```json
{
  "code": "string",
  "name": "string",
  "address": "string",
  "license_number": "string",
  "pharmacist_in_charge_id": 1,
  "is_main": true
}
```
Respons `200`: `Branch`, lihat Skema Data.

Galat: `401`, `403`, `404`, `422`

### `DELETE /branches/{id}`

**Hapus cabang (soft delete)**  
operationId: `deleteBranch`  
Izin: `branches.delete`

Soft delete (`deleted_at`). 409 `in_use` bila masih dipakai transaksi.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `204`: tanpa isi.

Galat: `401`, `403`, `404`, `409`

### `GET /users`

**Daftar user**  
operationId: `listUser`  
Izin: `users.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `q` | query | string | tidak | Pencarian teks (kode, nama, barcode, nomor). |
| `branch_id` | query | integer(int64) | tidak |  |
| `role_id` | query | integer(int64) | tidak |  |
| `is_active` | query | boolean | tidak |  |

Respons `200`: `array<User>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `POST /users`

**Tambah user**  
operationId: `createUser`  
Izin: `users.create`

Body (`UserInput`):

```json
{
  "branch_id": 1,
  "role_id": 1,
  "pharmacist_id": 1,
  "name": "string",
  "email": "user@apotek.test",
  "is_active": true,
  "password": "string"
}
```
Respons `201`: `User`, lihat Skema Data.

Galat: `401`, `403`, `422`

### `GET /users/{id}`

**Detail user**  
operationId: `getUser`  
Izin: `users.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `200`: `User`, lihat Skema Data.

Galat: `401`, `403`, `404`

### `PUT /users/{id}`

**Ubah user**  
operationId: `updateUser`  
Izin: `users.update`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Body (`UserInput`):

```json
{
  "branch_id": 1,
  "role_id": 1,
  "pharmacist_id": 1,
  "name": "string",
  "email": "user@apotek.test",
  "is_active": true,
  "password": "string"
}
```
Respons `200`: `User`, lihat Skema Data.

Galat: `401`, `403`, `404`, `422`

### `DELETE /users/{id}`

**Hapus user (soft delete)**  
operationId: `deleteUser`  
Izin: `users.delete`

Soft delete (`deleted_at`). 409 `in_use` bila masih dipakai transaksi.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `204`: tanpa isi.

Galat: `401`, `403`, `404`, `409`

### `GET /roles`

**Daftar role**  
operationId: `listRole`  
Izin: `roles.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `q` | query | string | tidak | Pencarian teks (kode, nama, barcode, nomor). |

Respons `200`: `array<Role>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `POST /roles`

**Tambah role**  
operationId: `createRole`  
Izin: `roles.create`

Body (`RoleInput`):

```json
{
  "name": "string",
  "permission_ids": [
    1
  ]
}
```
Respons `201`: `Role`, lihat Skema Data.

Galat: `401`, `403`, `422`

### `GET /roles/{id}`

**Detail role**  
operationId: `getRole`  
Izin: `roles.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `200`: `Role`, lihat Skema Data.

Galat: `401`, `403`, `404`

### `PUT /roles/{id}`

**Ubah role**  
operationId: `updateRole`  
Izin: `roles.update`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Body (`RoleInput`):

```json
{
  "name": "string",
  "permission_ids": [
    1
  ]
}
```
Respons `200`: `Role`, lihat Skema Data.

Galat: `401`, `403`, `404`, `422`

### `DELETE /roles/{id}`

**Hapus role (soft delete)**  
operationId: `deleteRole`  
Izin: `roles.delete`

Soft delete (`deleted_at`). 409 `in_use` bila masih dipakai transaksi.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `204`: tanpa isi.

Galat: `401`, `403`, `404`, `409`

### `GET /permissions`

**Daftar semua izin**  
operationId: `listPermissions`  
Izin: `roles.view`

Respons `200`: `array<Permission>`, lihat Skema Data.

Galat: `401`, `403`

### `GET /settings`

**Daftar pengaturan**  
operationId: `listSettings`  
Izin: `settings.view`

Kunci Tahap 1: `costing_method`, `sales.block_below_cost`, `stock.expiry_alert_days`, `receipt.header`, `receipt.footer`, `receipt.paper_width`.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `branch_id` | query | integer(int64) | tidak | Kosong = pengaturan level tenant. |

Respons `200`: `array<Setting>`, lihat Skema Data.

Galat: `401`, `403`

### `PUT /settings`

**Simpan pengaturan (upsert per key dan branch_id)**  
operationId: `saveSettings`  
Izin: `settings.update`

Body (`object`):

```json
{
  "settings": [
    {
      "id": 1,
      "branch_id": 1,
      "key": "string",
      "value": null
    }
  ]
}
```
Respons `200`: `array<Setting>`, lihat Skema Data.

Galat: `401`, `403`, `422`

### `GET /activity-logs`

**Jejak audit (hanya baca)**  
operationId: `listActivityLogs`  
Izin: `activity_logs.view`

Riwayat harga: `subject_type=product_prices` dan `subject_id` = id product_prices.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `user_id` | query | integer(int64) | tidak |  |
| `event` | query | string | tidak |  |
| `subject_type` | query | string | tidak |  |
| `subject_id` | query | integer(int64) | tidak |  |
| `from` | query | string(date) | tidak |  |
| `to` | query | string(date) | tidak |  |

Respons `200`: `array<ActivityLog>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

## Master Data

### `GET /product-categories`

**Daftar kategori produk**  
operationId: `listProductCategory`  
Izin: `product_categories.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `q` | query | string | tidak | Pencarian teks (kode, nama, barcode, nomor). |

Respons `200`: `array<ProductCategory>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `POST /product-categories`

**Tambah kategori produk**  
operationId: `createProductCategory`  
Izin: `product_categories.create`

Body (`ProductCategoryInput`):

```json
{
  "code": "string",
  "name": "string"
}
```
Respons `201`: `ProductCategory`, lihat Skema Data.

Galat: `401`, `403`, `422`

### `GET /product-categories/{id}`

**Detail kategori produk**  
operationId: `getProductCategory`  
Izin: `product_categories.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `200`: `ProductCategory`, lihat Skema Data.

Galat: `401`, `403`, `404`

### `PUT /product-categories/{id}`

**Ubah kategori produk**  
operationId: `updateProductCategory`  
Izin: `product_categories.update`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Body (`ProductCategoryInput`):

```json
{
  "code": "string",
  "name": "string"
}
```
Respons `200`: `ProductCategory`, lihat Skema Data.

Galat: `401`, `403`, `404`, `422`

### `DELETE /product-categories/{id}`

**Hapus kategori produk (soft delete)**  
operationId: `deleteProductCategory`  
Izin: `product_categories.delete`

Soft delete (`deleted_at`). 409 `in_use` bila masih dipakai transaksi.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `204`: tanpa isi.

Galat: `401`, `403`, `404`, `409`

### `GET /product-groups`

**Daftar golongan produk**  
operationId: `listProductGroup`  
Izin: `product_groups.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `q` | query | string | tidak | Pencarian teks (kode, nama, barcode, nomor). |
| `regulation_class` | query | enum(free\|limited_free\|hard\|narcotic\|psychotropic\|precursor\|oot) | tidak |  |

Respons `200`: `array<ProductGroup>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `POST /product-groups`

**Tambah golongan produk**  
operationId: `createProductGroup`  
Izin: `product_groups.create`

Body (`ProductGroupInput`):

```json
{
  "code": "string",
  "name": "string",
  "regulation_class": "free",
  "requires_prescription": true
}
```
Respons `201`: `ProductGroup`, lihat Skema Data.

Galat: `401`, `403`, `422`

### `GET /product-groups/{id}`

**Detail golongan produk**  
operationId: `getProductGroup`  
Izin: `product_groups.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `200`: `ProductGroup`, lihat Skema Data.

Galat: `401`, `403`, `404`

### `PUT /product-groups/{id}`

**Ubah golongan produk**  
operationId: `updateProductGroup`  
Izin: `product_groups.update`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Body (`ProductGroupInput`):

```json
{
  "code": "string",
  "name": "string",
  "regulation_class": "free",
  "requires_prescription": true
}
```
Respons `200`: `ProductGroup`, lihat Skema Data.

Galat: `401`, `403`, `404`, `422`

### `DELETE /product-groups/{id}`

**Hapus golongan produk (soft delete)**  
operationId: `deleteProductGroup`  
Izin: `product_groups.delete`

Soft delete (`deleted_at`). 409 `in_use` bila masih dipakai transaksi.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `204`: tanpa isi.

Galat: `401`, `403`, `404`, `409`

### `GET /units`

**Daftar satuan**  
operationId: `listUnit`  
Izin: `units.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `q` | query | string | tidak | Pencarian teks (kode, nama, barcode, nomor). |

Respons `200`: `array<Unit>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `POST /units`

**Tambah satuan**  
operationId: `createUnit`  
Izin: `units.create`

Body (`UnitInput`):

```json
{
  "code": "string",
  "name": "string"
}
```
Respons `201`: `Unit`, lihat Skema Data.

Galat: `401`, `403`, `422`

### `GET /units/{id}`

**Detail satuan**  
operationId: `getUnit`  
Izin: `units.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `200`: `Unit`, lihat Skema Data.

Galat: `401`, `403`, `404`

### `PUT /units/{id}`

**Ubah satuan**  
operationId: `updateUnit`  
Izin: `units.update`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Body (`UnitInput`):

```json
{
  "code": "string",
  "name": "string"
}
```
Respons `200`: `Unit`, lihat Skema Data.

Galat: `401`, `403`, `404`, `422`

### `DELETE /units/{id}`

**Hapus satuan (soft delete)**  
operationId: `deleteUnit`  
Izin: `units.delete`

Soft delete (`deleted_at`). 409 `in_use` bila masih dipakai transaksi.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `204`: tanpa isi.

Galat: `401`, `403`, `404`, `409`

### `GET /price-levels`

**Daftar tingkat harga**  
operationId: `listPriceLevel`  
Izin: `price_levels.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `q` | query | string | tidak | Pencarian teks (kode, nama, barcode, nomor). |

Respons `200`: `array<PriceLevel>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `POST /price-levels`

**Tambah tingkat harga**  
operationId: `createPriceLevel`  
Izin: `price_levels.create`

Body (`PriceLevelInput`):

```json
{
  "code": "string",
  "name": "string",
  "is_default": true
}
```
Respons `201`: `PriceLevel`, lihat Skema Data.

Galat: `401`, `403`, `422`

### `GET /price-levels/{id}`

**Detail tingkat harga**  
operationId: `getPriceLevel`  
Izin: `price_levels.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `200`: `PriceLevel`, lihat Skema Data.

Galat: `401`, `403`, `404`

### `PUT /price-levels/{id}`

**Ubah tingkat harga**  
operationId: `updatePriceLevel`  
Izin: `price_levels.update`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Body (`PriceLevelInput`):

```json
{
  "code": "string",
  "name": "string",
  "is_default": true
}
```
Respons `200`: `PriceLevel`, lihat Skema Data.

Galat: `401`, `403`, `404`, `422`

### `DELETE /price-levels/{id}`

**Hapus tingkat harga (soft delete)**  
operationId: `deletePriceLevel`  
Izin: `price_levels.delete`

Soft delete (`deleted_at`). 409 `in_use` bila masih dipakai transaksi.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `204`: tanpa isi.

Galat: `401`, `403`, `404`, `409`

### `GET /payment-methods`

**Daftar metode pembayaran**  
operationId: `listPaymentMethod`  
Izin: `payment_methods.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `q` | query | string | tidak | Pencarian teks (kode, nama, barcode, nomor). |

Respons `200`: `array<PaymentMethod>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `POST /payment-methods`

**Tambah metode pembayaran**  
operationId: `createPaymentMethod`  
Izin: `payment_methods.create`

Body (`PaymentMethodInput`):

```json
{
  "code": "string",
  "name": "string",
  "method_type": "cash",
  "fee_pct": "0.0000"
}
```
Respons `201`: `PaymentMethod`, lihat Skema Data.

Galat: `401`, `403`, `422`

### `GET /payment-methods/{id}`

**Detail metode pembayaran**  
operationId: `getPaymentMethod`  
Izin: `payment_methods.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `200`: `PaymentMethod`, lihat Skema Data.

Galat: `401`, `403`, `404`

### `PUT /payment-methods/{id}`

**Ubah metode pembayaran**  
operationId: `updatePaymentMethod`  
Izin: `payment_methods.update`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Body (`PaymentMethodInput`):

```json
{
  "code": "string",
  "name": "string",
  "method_type": "cash",
  "fee_pct": "0.0000"
}
```
Respons `200`: `PaymentMethod`, lihat Skema Data.

Galat: `401`, `403`, `404`, `422`

### `DELETE /payment-methods/{id}`

**Hapus metode pembayaran (soft delete)**  
operationId: `deletePaymentMethod`  
Izin: `payment_methods.delete`

Soft delete (`deleted_at`). 409 `in_use` bila masih dipakai transaksi.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `204`: tanpa isi.

Galat: `401`, `403`, `404`, `409`

### `GET /suppliers`

**Daftar supplier**  
operationId: `listSupplier`  
Izin: `suppliers.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `q` | query | string | tidak | Pencarian teks (kode, nama, barcode, nomor). |
| `is_active` | query | boolean | tidak |  |
| `supplier_type` | query | enum(pbf\|distributor\|other) | tidak |  |

Respons `200`: `array<Supplier>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `POST /suppliers`

**Tambah supplier**  
operationId: `createSupplier`  
Izin: `suppliers.create`

Body (`SupplierInput`):

```json
{
  "code": "string",
  "name": "string",
  "supplier_type": "pbf",
  "license_number": "string",
  "npwp": "string",
  "payment_term_days": 1,
  "is_active": true
}
```
Respons `201`: `Supplier`, lihat Skema Data.

Galat: `401`, `403`, `422`

### `GET /suppliers/{id}`

**Detail supplier**  
operationId: `getSupplier`  
Izin: `suppliers.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `200`: `Supplier`, lihat Skema Data.

Galat: `401`, `403`, `404`

### `PUT /suppliers/{id}`

**Ubah supplier**  
operationId: `updateSupplier`  
Izin: `suppliers.update`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Body (`SupplierInput`):

```json
{
  "code": "string",
  "name": "string",
  "supplier_type": "pbf",
  "license_number": "string",
  "npwp": "string",
  "payment_term_days": 1,
  "is_active": true
}
```
Respons `200`: `Supplier`, lihat Skema Data.

Galat: `401`, `403`, `404`, `422`

### `DELETE /suppliers/{id}`

**Hapus supplier (soft delete)**  
operationId: `deleteSupplier`  
Izin: `suppliers.delete`

Soft delete (`deleted_at`). 409 `in_use` bila masih dipakai transaksi.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `204`: tanpa isi.

Galat: `401`, `403`, `404`, `409`

### `GET /customers`

**Daftar pelanggan**  
operationId: `listCustomer`  
Izin: `customers.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `q` | query | string | tidak | Pencarian teks (kode, nama, barcode, nomor). |

Respons `200`: `array<Customer>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `POST /customers`

**Tambah pelanggan**  
operationId: `createCustomer`  
Izin: `customers.create`

Body (`CustomerInput`):

```json
{
  "code": "string",
  "name": "string",
  "price_level_id": 1,
  "phone": "string",
  "birth_date": "2026-12-15",
  "allergy_notes": "string"
}
```
Respons `201`: `Customer`, lihat Skema Data.

Galat: `401`, `403`, `422`

### `GET /customers/{id}`

**Detail pelanggan**  
operationId: `getCustomer`  
Izin: `customers.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `200`: `Customer`, lihat Skema Data.

Galat: `401`, `403`, `404`

### `PUT /customers/{id}`

**Ubah pelanggan**  
operationId: `updateCustomer`  
Izin: `customers.update`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Body (`CustomerInput`):

```json
{
  "code": "string",
  "name": "string",
  "price_level_id": 1,
  "phone": "string",
  "birth_date": "2026-12-15",
  "allergy_notes": "string"
}
```
Respons `200`: `Customer`, lihat Skema Data.

Galat: `401`, `403`, `404`, `422`

### `DELETE /customers/{id}`

**Hapus pelanggan (soft delete)**  
operationId: `deleteCustomer`  
Izin: `customers.delete`

Soft delete (`deleted_at`). 409 `in_use` bila masih dipakai transaksi.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `204`: tanpa isi.

Galat: `401`, `403`, `404`, `409`

### `GET /doctors`

**Daftar dokter**  
operationId: `listDoctor`  
Izin: `doctors.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `q` | query | string | tidak | Pencarian teks (kode, nama, barcode, nomor). |

Respons `200`: `array<Doctor>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `POST /doctors`

**Tambah dokter**  
operationId: `createDoctor`  
Izin: `doctors.create`

Body (`DoctorInput`):

```json
{
  "code": "string",
  "name": "string",
  "license_number": "string",
  "specialty": "string"
}
```
Respons `201`: `Doctor`, lihat Skema Data.

Galat: `401`, `403`, `422`

### `GET /doctors/{id}`

**Detail dokter**  
operationId: `getDoctor`  
Izin: `doctors.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `200`: `Doctor`, lihat Skema Data.

Galat: `401`, `403`, `404`

### `PUT /doctors/{id}`

**Ubah dokter**  
operationId: `updateDoctor`  
Izin: `doctors.update`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Body (`DoctorInput`):

```json
{
  "code": "string",
  "name": "string",
  "license_number": "string",
  "specialty": "string"
}
```
Respons `200`: `Doctor`, lihat Skema Data.

Galat: `401`, `403`, `404`, `422`

### `DELETE /doctors/{id}`

**Hapus dokter (soft delete)**  
operationId: `deleteDoctor`  
Izin: `doctors.delete`

Soft delete (`deleted_at`). 409 `in_use` bila masih dipakai transaksi.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `204`: tanpa isi.

Galat: `401`, `403`, `404`, `409`

### `GET /pharmacists`

**Daftar apoteker**  
operationId: `listPharmacist`  
Izin: `pharmacists.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `q` | query | string | tidak | Pencarian teks (kode, nama, barcode, nomor). |

Respons `200`: `array<Pharmacist>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `POST /pharmacists`

**Tambah apoteker**  
operationId: `createPharmacist`  
Izin: `pharmacists.create`

Body (`PharmacistInput`):

```json
{
  "name": "string",
  "sipa_number": "string",
  "str_number": "string"
}
```
Respons `201`: `Pharmacist`, lihat Skema Data.

Galat: `401`, `403`, `422`

### `GET /pharmacists/{id}`

**Detail apoteker**  
operationId: `getPharmacist`  
Izin: `pharmacists.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `200`: `Pharmacist`, lihat Skema Data.

Galat: `401`, `403`, `404`

### `PUT /pharmacists/{id}`

**Ubah apoteker**  
operationId: `updatePharmacist`  
Izin: `pharmacists.update`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Body (`PharmacistInput`):

```json
{
  "name": "string",
  "sipa_number": "string",
  "str_number": "string"
}
```
Respons `200`: `Pharmacist`, lihat Skema Data.

Galat: `401`, `403`, `404`, `422`

### `DELETE /pharmacists/{id}`

**Hapus apoteker (soft delete)**  
operationId: `deletePharmacist`  
Izin: `pharmacists.delete`

Soft delete (`deleted_at`). 409 `in_use` bila masih dipakai transaksi.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `204`: tanpa isi.

Galat: `401`, `403`, `404`, `409`

### `GET /warehouses`

**Daftar gudang**  
operationId: `listWarehouse`  
Izin: `warehouses.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `q` | query | string | tidak | Pencarian teks (kode, nama, barcode, nomor). |
| `branch_id` | query | integer(int64) | tidak |  |

Respons `200`: `array<Warehouse>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `POST /warehouses`

**Tambah gudang**  
operationId: `createWarehouse`  
Izin: `warehouses.create`

Body (`WarehouseInput`):

```json
{
  "branch_id": 1,
  "code": "string",
  "name": "string",
  "warehouse_type": "sales",
  "is_default_sales": true
}
```
Respons `201`: `Warehouse`, lihat Skema Data.

Galat: `401`, `403`, `422`

### `GET /warehouses/{id}`

**Detail gudang**  
operationId: `getWarehouse`  
Izin: `warehouses.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `200`: `Warehouse`, lihat Skema Data.

Galat: `401`, `403`, `404`

### `PUT /warehouses/{id}`

**Ubah gudang**  
operationId: `updateWarehouse`  
Izin: `warehouses.update`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Body (`WarehouseInput`):

```json
{
  "branch_id": 1,
  "code": "string",
  "name": "string",
  "warehouse_type": "sales",
  "is_default_sales": true
}
```
Respons `200`: `Warehouse`, lihat Skema Data.

Galat: `401`, `403`, `404`, `422`

### `DELETE /warehouses/{id}`

**Hapus gudang (soft delete)**  
operationId: `deleteWarehouse`  
Izin: `warehouses.delete`

Soft delete (`deleted_at`). 409 `in_use` bila masih dipakai transaksi.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `204`: tanpa isi.

Galat: `401`, `403`, `404`, `409`

## Produk dan Harga

Produk multi satuan dan harga per satuan.

### `GET /products`

**Daftar produk**  
operationId: `listProduct`  
Izin: `products.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `q` | query | string | tidak | Pencarian teks (kode, nama, barcode, nomor). |
| `product_category_id` | query | integer(int64) | tidak |  |
| `product_group_id` | query | integer(int64) | tidak |  |
| `is_active` | query | boolean | tidak |  |
| `below_min` | query | boolean | tidak | Hanya produk di bawah stok minimum (defecta). Butuh header X-Branch-Id. |

Respons `200`: `array<Product>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `POST /products`

**Tambah produk**  
operationId: `createProduct`  
Izin: `products.create`

`units` wajib memuat tepat satu baris dengan `unit_id = base_unit_id` dan `conversion_to_base = 1`. Harga tiap satuan dikirim di `units[].prices`. Contoh Bronex: tablet 1 (2.000), box 15 (30.000), dus 135 (270.000).

Body (`ProductInput`):

```json
{
  "code": "string",
  "name": "string",
  "generic_name": "string",
  "product_category_id": 1,
  "product_group_id": 1,
  "base_unit_id": 1,
  "product_type": "drug",
  "rack_location": "string",
  "min_stock_base": "1.0000",
  "is_taxable": true,
  "is_active": true,
  "units": [
    {
      "id": 1,
      "unit_id": 1,
      "conversion_to_base": "1.0000",
      "barcode": "string",
      "is_default_sale": true,
      "is_default_purchase": true,
      "prices": [
        {
          "price_level_id": 1,
          "price": "270000.00"
        }
      ]
    }
  ]
}
```
Respons `201`:

```json
{
  "data": {
    "id": 1,
    "code": "string",
    "name": "string",
    "generic_name": "string",
    "product_category_id": 1,
    "product_group_id": 1,
    "base_unit_id": 1,
    "product_type": "drug",
    "rack_location": "string",
    "min_stock_base": "1.0000",
    "is_taxable": true,
    "is_active": true,
    "units": [
      {
        "id": 1,
        "unit_id": 1,
        "conversion_to_base": "1.0000",
        "barcode": "string",
        "is_default_sale": true,
        "is_default_purchase": true,
        "prices": [
          {
            "price_level_id": 1,
            "price": "270000.00"
          }
        ]
      }
    ],
    "created_at": "2026-12-15T10:00:00+07:00",
    "updated_at": "2026-12-15T10:00:00+07:00"
  }
}
```
Galat: `401`, `403`, `422`

### `GET /products/{id}`

**Detail produk**  
operationId: `getProduct`  
Izin: `products.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `200`: `Product`, lihat Skema Data.

Galat: `401`, `403`, `404`

### `PUT /products/{id}`

**Ubah produk**  
operationId: `updateProduct`  
Izin: `products.update`

Mengganti daftar `units`: baris tanpa `id` dibuat, `id` yang tidak dikirim dihapus. Menghapus satuan yang sudah dipakai transaksi ditolak dengan 409 `in_use`. Perubahan harga ditulis ke activity_logs.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Body (`ProductInput`):

```json
{
  "code": "string",
  "name": "string",
  "generic_name": "string",
  "product_category_id": 1,
  "product_group_id": 1,
  "base_unit_id": 1,
  "product_type": "drug",
  "rack_location": "string",
  "min_stock_base": "1.0000",
  "is_taxable": true,
  "is_active": true,
  "units": [
    {
      "id": 1,
      "unit_id": 1,
      "conversion_to_base": "1.0000",
      "barcode": "string",
      "is_default_sale": true,
      "is_default_purchase": true,
      "prices": [
        {
          "price_level_id": 1,
          "price": "270000.00"
        }
      ]
    }
  ]
}
```
Respons `200`: `Product`, lihat Skema Data.

Galat: `401`, `403`, `404`, `422`

### `DELETE /products/{id}`

**Hapus produk (soft delete)**  
operationId: `deleteProduct`  
Izin: `products.delete`

Soft delete (`deleted_at`). 409 `in_use` bila masih dipakai transaksi.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Respons `204`: tanpa isi.

Galat: `401`, `403`, `404`, `409`

### `GET /products/lookup`

**Cari produk untuk kasir (nama, kode, atau scan barcode)**  
operationId: `lookupProducts`  
Izin: `sales.create`

Mengembalikan satuan, harga pada tingkat harga yang diminta, stok siap jual, dan expired terdekat. Tidak membuka harga modal. Daftar `/products/lookup` harus dipanggil sebelum `/products/{id}` pada router.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |
| `q` | query | string | tidak |  |
| `barcode` | query | string | tidak | Cocok persis dengan product_units.barcode. |
| `price_level_id` | query | integer(int64) | tidak |  |
| `warehouse_id` | query | integer(int64) | tidak | Bawaan: gudang is_default_sales. |
| `limit` | query | integer | tidak |  |

Respons `200`:

```json
{
  "data": [
    {
      "product_id": 1,
      "code": "string",
      "name": "string",
      "base_unit_id": 1,
      "requires_prescription": true,
      "matched_product_unit_id": 1,
      "units": [
        {
          "product_unit_id": 1,
          "unit_id": 1,
          "unit_name": "string",
          "conversion_to_base": "1.0000",
          "barcode": "string",
          "price": "270000.00",
          "is_default_sale": true
        }
      ],
      "stock_available_base": "1.0000",
      "nearest_expiry_date": "2026-12-15"
    }
  ]
}
```
Galat: `401`, `403`

### `PUT /product-units/{id}/prices`

**Atur harga satuan per tingkat harga**  
operationId: `setProductUnitPrices`  
Izin: `product_prices.update`

`{id}` = id product_units. Mengganti harga pada tingkat harga yang dikirim dan menulis activity_logs (`event=price_changed`). Bila harga di bawah modal rata-rata, respons berisi `warnings` (peringatan, tidak memblokir).

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |

Body (`object`):

```json
{
  "prices": [
    {
      "price_level_id": 1,
      "price": "270000.00"
    }
  ]
}
```
Respons `200`:

```json
{
  "data": {
    "prices": [
      {
        "price_level_id": 1,
        "price": "270000.00"
      }
    ],
    "warnings": [
      {
        "price_level_id": 1,
        "code": "below_cost",
        "price": "270000.00",
        "cost_per_unit": "270000.00"
      }
    ]
  }
}
```
Galat: `401`, `403`, `404`, `422`

## Stok

Batch, expired, kartu stok, opname.

### `GET /stock/summary`

**Ringkasan stok per produk (dasar defecta)**  
operationId: `stockSummary`  
Izin: `stock.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `q` | query | string | tidak | Pencarian teks (kode, nama, barcode, nomor). |
| `warehouse_id` | query | integer(int64) | tidak |  |
| `product_category_id` | query | integer(int64) | tidak |  |
| `below_min` | query | boolean | tidak |  |

Respons `200`: `array<StockSummaryRow>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `GET /stock/batches`

**Daftar batch dan expired**  
operationId: `listStockBatches`  
Izin: `stock.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `product_id` | query | integer(int64) | tidak |  |
| `warehouse_id` | query | integer(int64) | tidak |  |
| `status` | query | enum(available\|quarantine\|disposed) | tidak |  |
| `expiring_within_days` | query | integer | tidak | Batch yang kedaluwarsa dalam n hari. |
| `expired` | query | boolean | tidak | True = hanya yang sudah kedaluwarsa. |
| `include_empty` | query | boolean | tidak | Bawaan false (qty_on_hand > 0). |

Respons `200`: `array<StockBatch>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `PATCH /stock/batches/{id}`

**Ubah status batch (available atau karantina)**  
operationId: `updateStockBatchStatus`  
Izin: `stock.update`

Pemusnahan tidak lewat endpoint ini; gunakan opname (stok dikurangi lewat opname_adjust).

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Body (`object`):

```json
{
  "status": "available"
}
```
Respons `200`: `StockBatch`, lihat Skema Data.

Galat: `401`, `403`, `404`, `422`

### `GET /stock/card`

**Kartu stok: histori pembelian dan penjualan per produk**  
operationId: `stockCard`  
Izin: `stock.view`

Baris diurutkan `movement_at, id`. `balance_after` adalah saldo berjalan per produk dan gudang.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `product_id` | query | integer(int64) | ya |  |
| `warehouse_id` | query | integer(int64) | tidak |  |
| `stock_batch_id` | query | integer(int64) | tidak |  |
| `from` | query | string(date) | tidak |  |
| `to` | query | string(date) | tidak |  |
| `movement_type` | query | enum(opening\|purchase_in\|sale_out\|sale_return_in\|purchase_return_out\|transfer_out\|transfer_in\|opname_adjust\|disposal_out\|compounding_out\|correction) | tidak |  |

Respons `200`:

```json
{
  "data": {
    "product": {
      "id": 1,
      "code": "string",
      "name": "string",
      "base_unit_id": 1
    },
    "opening_balance_base": "1.0000",
    "rows": [
      {
        "movement_id": 1,
        "movement_at": "2026-12-15T10:00:00+07:00",
        "movement_type": "opening",
        "stock_batch_id": 1,
        "batch_number": "string",
        "expiry_date": "2026-12-15",
        "qty_change": "1.0000",
        "unit_cost": "270000.00",
        "balance_after": "1.0000",
        "ref": {
          "type": "sale_items",
          "id": 1,
          "document_number": "INV-202612-0001"
        },
        "user_id": 1
      }
    ]
  },
  "meta": {
    "current_page": 1,
    "per_page": 1,
    "total": 1,
    "last_page": 1
  }
}
```
Galat: `401`, `403`, `422`

### `GET /stock-opnames`

**Daftar opname**  
operationId: `listStockOpnames`  
Izin: `stock_opnames.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `warehouse_id` | query | integer(int64) | tidak |  |
| `status` | query | enum(draft\|counting\|approved\|canceled) | tidak |  |
| `from` | query | string(date) | tidak |  |
| `to` | query | string(date) | tidak |  |

Respons `200`: `array<StockOpname>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `POST /stock-opnames`

**Buat opname (draft)**  
operationId: `createStockOpname`  
Izin: `stock_opnames.create`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Body (`StockOpnameInput`):

```json
{
  "warehouse_id": 1,
  "opname_date": "2026-12-15",
  "product_ids": [
    1
  ]
}
```
Respons `201`: `StockOpname`, lihat Skema Data.

Galat: `401`, `403`, `422`

### `GET /stock-opnames/{id}`

**Detail opname beserta item**  
operationId: `getStockOpname`  
Izin: `stock_opnames.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Respons `200`: `StockOpname`, lihat Skema Data.

Galat: `401`, `403`, `404`

### `POST /stock-opnames/{id}/start`

**Mulai hitung (draft menjadi counting)**  
operationId: `startStockOpname`  
Izin: `stock_opnames.update`

Membuat item dari semua batch `qty_on_hand > 0` di gudang dan membekukan `qty_system`.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Respons `200`: `StockOpname`, lihat Skema Data.

Galat: `401`, `403`, `404`, `409`

### `PUT /stock-opnames/{id}/items`

**Isi hasil hitung fisik**  
operationId: `setStockOpnameItems`  
Izin: `stock_opnames.update`

Hanya saat status `counting`.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Body (`object`):

```json
{
  "items": [
    {
      "stock_batch_id": 1,
      "qty_physical": "1.0000"
    }
  ]
}
```
Respons `200`: `StockOpname`, lihat Skema Data.

Galat: `401`, `403`, `404`, `409`, `422`

### `POST /stock-opnames/{id}/approve`

**Setujui opname**  
operationId: `approveStockOpname`  
Izin: `stock_opnames.approve`

Selisih `qty_physical - qty_system` per batch menjadi stock_movements `opname_adjust`, diterapkan ke stok saat ini (penjualan selama penghitungan tetap terhitung). 409 `insufficient_stock` bila hasilnya negatif.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Respons `200`: `StockOpname`, lihat Skema Data.

Galat: `401`, `403`, `404`, `409`

### `POST /stock-opnames/{id}/cancel`

**Batalkan opname**  
operationId: `cancelStockOpname`  
Izin: `stock_opnames.update`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Respons `200`: `StockOpname`, lihat Skema Data.

Galat: `401`, `403`, `404`, `409`

## Pembelian

### `GET /purchases`

**Daftar pembelian**  
operationId: `listPurchases`  
Izin: `purchases.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `q` | query | string | tidak | Pencarian teks (kode, nama, barcode, nomor). |
| `supplier_id` | query | integer(int64) | tidak |  |
| `status` | query | enum(pending\|posted\|void) | tidak |  |
| `payment_status` | query | enum(unpaid\|partial\|paid) | tidak |  |
| `from` | query | string(date) | tidak |  |
| `to` | query | string(date) | tidak |  |

Respons `200`: `array<Purchase>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `POST /purchases`

**Buat faktur pembelian (pending)**  
operationId: `createPurchase`  
Izin: `purchases.create`

Status awal `pending` dan belum menambah stok. Pajak dihitung server (hanya bila tenant PKP dan produk `is_taxable`).

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Body (`PurchaseInput`):

```json
{
  "supplier_id": 1,
  "warehouse_id": 1,
  "supplier_invoice_number": "string",
  "invoice_date": "2026-12-15",
  "received_date": "2026-12-15",
  "due_date": "2026-12-15",
  "discount_amount": "270000.00",
  "items": [
    {
      "product_unit_id": 1,
      "qty": "1.0000",
      "batch_number": "string",
      "expiry_date": "2026-12-15",
      "unit_price": "270000.00",
      "discount_pct": "0.0000"
    }
  ]
}
```
Respons `201`: `Purchase`, lihat Skema Data.

Galat: `401`, `403`, `422`

### `GET /purchases/{id}`

**Detail pembelian**  
operationId: `getPurchase`  
Izin: `purchases.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Respons `200`: `Purchase`, lihat Skema Data.

Galat: `401`, `403`, `404`

### `PUT /purchases/{id}`

**Ubah pembelian (hanya pending)**  
operationId: `updatePurchase`  
Izin: `purchases.update`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Body (`PurchaseInput`):

```json
{
  "supplier_id": 1,
  "warehouse_id": 1,
  "supplier_invoice_number": "string",
  "invoice_date": "2026-12-15",
  "received_date": "2026-12-15",
  "due_date": "2026-12-15",
  "discount_amount": "270000.00",
  "items": [
    {
      "product_unit_id": 1,
      "qty": "1.0000",
      "batch_number": "string",
      "expiry_date": "2026-12-15",
      "unit_price": "270000.00",
      "discount_pct": "0.0000"
    }
  ]
}
```
Respons `200`: `Purchase`, lihat Skema Data.

Galat: `401`, `403`, `404`, `409`, `422`

### `POST /purchases/{id}/post`

**Posting pembelian: stok masuk**  
operationId: `postPurchase`  
Izin: `purchases.post`

Membuat satu stock_batches per item, stock_movements `purchase_in`, dan memperbarui product_costs (rata-rata bergerak dan harga beli terakhir). Satu database transaction.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Respons `200`:

```json
{
  "data": {
    "id": 1,
    "number": "string",
    "supplier_id": 1,
    "warehouse_id": 1,
    "supplier_invoice_number": "string",
    "invoice_date": "2026-12-15",
    "received_date": "2026-12-15",
    "due_date": "2026-12-15",
    "status": "pending",
    "payment_status": "unpaid",
    "subtotal_amount": "270000.00",
    "discount_amount": "270000.00",
    "tax_amount": "270000.00",
    "total_amount": "270000.00",
    "paid_amount": "270000.00",
    "items": [
      {
        "id": 1,
        "product_id": 1,
        "product_unit_id": 1,
        "qty": "1.0000",
        "qty_base": "1.0000",
        "batch_number": "string",
        "expiry_date": "2026-12-15",
        "unit_price": "270000.00",
        "discount_pct": "0.0000",
        "tax_amount": "270000.00",
        "line_total_amount": "270000.00",
        "stock_batch_id": 1,
        "cost_per_base": "270000.00"
      }
    ],
    "created_by": 1,
    "created_at": "2026-12-15T10:00:00+07:00"
  }
}
```
Galat: `401`, `403`, `404`, `409`

### `POST /purchases/{id}/void`

**Void pembelian**  
operationId: `voidPurchase`  
Izin: `purchases.void`

Pembelian posted hanya boleh di-void bila semua batch-nya belum terpakai (409 `batch_already_used`). Alasan dicatat di activity_logs.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Body (`VoidInput`):

```json
{
  "reason": "string"
}
```
Respons `200`: `Purchase`, lihat Skema Data.

Galat: `401`, `403`, `404`, `409`, `422`

### `GET /supplier-payments`

**Daftar pembayaran supplier**  
operationId: `listSupplierPayments`  
Izin: `supplier_payments.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `supplier_id` | query | integer(int64) | tidak |  |
| `purchase_id` | query | integer(int64) | tidak |  |
| `status` | query | enum(posted\|void) | tidak |  |
| `from` | query | string(date) | tidak |  |
| `to` | query | string(date) | tidak |  |

Respons `200`: `array<SupplierPayment>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `POST /supplier-payments`

**Catat pembayaran faktur (boleh cicilan)**  
operationId: `createSupplierPayment`  
Izin: `supplier_payments.create`

Hanya untuk pembelian `posted`. 422 `amount_exceeds_outstanding` bila melebihi sisa hutang.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Body (`SupplierPaymentInput`):

```json
{
  "payment_date": "2026-12-15",
  "supplier_id": 1,
  "purchase_id": 1,
  "payment_method_id": 1,
  "amount": "270000.00"
}
```
Respons `201`: `SupplierPayment`, lihat Skema Data.

Galat: `401`, `403`, `409`, `422`

### `GET /supplier-payments/{id}`

**Detail pembayaran supplier**  
operationId: `getSupplierPayment`  
Izin: `supplier_payments.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Respons `200`: `SupplierPayment`, lihat Skema Data.

Galat: `401`, `403`, `404`

### `POST /supplier-payments/{id}/void`

**Void pembayaran supplier**  
operationId: `voidSupplierPayment`  
Izin: `supplier_payments.void`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Body (`VoidInput`):

```json
{
  "reason": "string"
}
```
Respons `200`: `SupplierPayment`, lihat Skema Data.

Galat: `401`, `403`, `404`, `409`, `422`

### `GET /payables`

**Hutang dagang (dihitung dari pembelian posted)**  
operationId: `listPayables`  
Izin: `purchases.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `supplier_id` | query | integer(int64) | tidak |  |
| `overdue` | query | boolean | tidak |  |

Respons `200`: `array<PayableRow>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

## Penjualan

Kasir, pending, posting FEFO, void.

### `GET /sales`

**Daftar penjualan (termasuk pending)**  
operationId: `listSales`  
Izin: `sales.view`

Untuk daftar pending kasir: `status=pending`.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `q` | query | string | tidak | Pencarian teks (kode, nama, barcode, nomor). |
| `status` | query | enum(pending\|posted\|void) | tidak |  |
| `sale_type` | query | enum(retail\|prescription) | tidak |  |
| `customer_id` | query | integer(int64) | tidak |  |
| `has_below_cost` | query | boolean | tidak |  |
| `from` | query | string(date) | tidak |  |
| `to` | query | string(date) | tidak |  |

Respons `200`: `array<Sale>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `POST /sales`

**Simpan penjualan sebagai pending**  
operationId: `createSale`  
Izin: `sales.create`

Item tersimpan, stok belum dipotong dan tidak dicadangkan. Respons menandai `is_below_cost` per item.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Body (`SaleInput`):

```json
{
  "sale_type": "retail",
  "customer_id": 1,
  "prescription_id": 1,
  "price_level_id": 1,
  "warehouse_id": 1,
  "discount_amount": "270000.00",
  "service_amount": "270000.00",
  "items": [
    {
      "product_unit_id": 1,
      "qty": "1.0000",
      "unit_price": "270000.00",
      "discount_amount": "270000.00"
    }
  ]
}
```
Respons `201`:

```json
{
  "data": {
    "id": 1,
    "number": "string",
    "sale_at": "2026-12-15T10:00:00+07:00",
    "sale_type": "retail",
    "status": "pending",
    "customer_id": 1,
    "prescription_id": 1,
    "price_level_id": 1,
    "warehouse_id": 1,
    "subtotal_amount": "270000.00",
    "discount_amount": "270000.00",
    "service_amount": "270000.00",
    "tax_amount": "270000.00",
    "rounding_amount": "270000.00",
    "total_amount": "270000.00",
    "paid_amount": "270000.00",
    "change_amount": "270000.00",
    "payment_status": "unpaid",
    "has_below_cost": true,
    "cogs_amount": "270000.00",
    "void_reason": "string",
    "voided_by": 1,
    "created_by": 1,
    "items": [
      {
        "id": 1,
        "product_id": 1,
        "product_name": "string",
        "product_unit_id": 1,
        "qty": "1.0000",
        "qty_base": "1.0000",
        "unit_price": "270000.00",
        "discount_amount": "270000.00",
        "tax_amount": "270000.00",
        "line_total_amount": "270000.00",
        "is_below_cost": true,
        "cogs_amount": "270000.00",
        "batches": [
          {
            "stock_batch_id": 1,
            "batch_number": "string",
            "expiry_date": "2026-12-15",
            "qty_base": "1.0000"
          }
        ]
      }
    ],
    "payments": [
      {
        "id": 1,
        "payment_method_id": 1,
        "amount": "270000.00",
        "reference_number": "string",
        "status": "paid",
        "paid_at": "2026-12-15T10:00:00+07:00"
      }
    ]
  }
}
```
Galat: `401`, `403`, `422`

### `POST /sales/checkout`

**Buat dan posting sekaligus (alur kasir cepat)**  
operationId: `checkoutSale`  
Izin: `sales.post`

Setara `POST /sales` lalu `POST /sales/{id}/post` dalam satu transaksi. Kegagalan stok membatalkan semuanya.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Body (`SaleCheckoutInput`):

```json
{
  "sale_type": "retail",
  "customer_id": 1,
  "prescription_id": 1,
  "price_level_id": 1,
  "warehouse_id": 1,
  "discount_amount": "270000.00",
  "service_amount": "270000.00",
  "items": [
    {
      "product_unit_id": 1,
      "qty": "1.0000",
      "unit_price": "270000.00",
      "discount_amount": "270000.00"
    }
  ],
  "payments": [
    {
      "payment_method_id": 1,
      "amount": "270000.00",
      "reference_number": "string"
    }
  ]
}
```
Respons `201`:

```json
{
  "data": {
    "id": 1,
    "number": "string",
    "sale_at": "2026-12-15T10:00:00+07:00",
    "sale_type": "retail",
    "status": "pending",
    "customer_id": 1,
    "prescription_id": 1,
    "price_level_id": 1,
    "warehouse_id": 1,
    "subtotal_amount": "270000.00",
    "discount_amount": "270000.00",
    "service_amount": "270000.00",
    "tax_amount": "270000.00",
    "rounding_amount": "270000.00",
    "total_amount": "270000.00",
    "paid_amount": "270000.00",
    "change_amount": "270000.00",
    "payment_status": "unpaid",
    "has_below_cost": true,
    "cogs_amount": "270000.00",
    "void_reason": "string",
    "voided_by": 1,
    "created_by": 1,
    "items": [
      {
        "id": 1,
        "product_id": 1,
        "product_name": "string",
        "product_unit_id": 1,
        "qty": "1.0000",
        "qty_base": "1.0000",
        "unit_price": "270000.00",
        "discount_amount": "270000.00",
        "tax_amount": "270000.00",
        "line_total_amount": "270000.00",
        "is_below_cost": true,
        "cogs_amount": "270000.00",
        "batches": [
          {
            "stock_batch_id": 1,
            "batch_number": "string",
            "expiry_date": "2026-12-15",
            "qty_base": "1.0000"
          }
        ]
      }
    ],
    "payments": [
      {
        "id": 1,
        "payment_method_id": 1,
        "amount": "270000.00",
        "reference_number": "string",
        "status": "paid",
        "paid_at": "2026-12-15T10:00:00+07:00"
      }
    ]
  }
}
```
Galat: `401`, `403`, `409`, `422`

### `GET /sales/{id}`

**Detail penjualan**  
operationId: `getSale`  
Izin: `sales.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Respons `200`: `Sale`, lihat Skema Data.

Galat: `401`, `403`, `404`

### `PUT /sales/{id}`

**Ubah penjualan pending**  
operationId: `updateSale`  
Izin: `sales.update`

Mengganti seluruh isi. Hanya status `pending`, selain itu 409 `invalid_state`.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Body (`SaleInput`):

```json
{
  "sale_type": "retail",
  "customer_id": 1,
  "prescription_id": 1,
  "price_level_id": 1,
  "warehouse_id": 1,
  "discount_amount": "270000.00",
  "service_amount": "270000.00",
  "items": [
    {
      "product_unit_id": 1,
      "qty": "1.0000",
      "unit_price": "270000.00",
      "discount_amount": "270000.00"
    }
  ]
}
```
Respons `200`: `Sale`, lihat Skema Data.

Galat: `401`, `403`, `404`, `409`, `422`

### `POST /sales/{id}/post`

**Lanjutkan pending dan posting: bayar dan potong stok**  
operationId: `postSale`  
Izin: `sales.post`

Dalam satu transaction: cek ulang stok, alokasi FEFO (batch available, belum kedaluwarsa, `FOR UPDATE`), buat stock_movements `sale_out` per batch, isi `cogs_amount`, simpan pembayaran, set `sale_at`. Resep berubah menjadi `dispensed`. Galat: 409 `insufficient_stock`, 409 `invalid_state`, 422 `prescription_required`, 422 `payment_insufficient`, 422 `below_cost_blocked` (bila `sales.block_below_cost` aktif).

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Body (`SalePostInput`):

```json
{
  "payments": [
    {
      "payment_method_id": 1,
      "amount": "270000.00",
      "reference_number": "string"
    }
  ]
}
```
Respons `200`:

```json
{
  "data": {
    "id": 1,
    "number": "string",
    "sale_at": "2026-12-15T10:00:00+07:00",
    "sale_type": "retail",
    "status": "pending",
    "customer_id": 1,
    "prescription_id": 1,
    "price_level_id": 1,
    "warehouse_id": 1,
    "subtotal_amount": "270000.00",
    "discount_amount": "270000.00",
    "service_amount": "270000.00",
    "tax_amount": "270000.00",
    "rounding_amount": "270000.00",
    "total_amount": "270000.00",
    "paid_amount": "270000.00",
    "change_amount": "270000.00",
    "payment_status": "unpaid",
    "has_below_cost": true,
    "cogs_amount": "270000.00",
    "void_reason": "string",
    "voided_by": 1,
    "created_by": 1,
    "items": [
      {
        "id": 1,
        "product_id": 1,
        "product_name": "string",
        "product_unit_id": 1,
        "qty": "1.0000",
        "qty_base": "1.0000",
        "unit_price": "270000.00",
        "discount_amount": "270000.00",
        "tax_amount": "270000.00",
        "line_total_amount": "270000.00",
        "is_below_cost": true,
        "cogs_amount": "270000.00",
        "batches": [
          {
            "stock_batch_id": 1,
            "batch_number": "string",
            "expiry_date": "2026-12-15",
            "qty_base": "1.0000"
          }
        ]
      }
    ],
    "payments": [
      {
        "id": 1,
        "payment_method_id": 1,
        "amount": "270000.00",
        "reference_number": "string",
        "status": "paid",
        "paid_at": "2026-12-15T10:00:00+07:00"
      }
    ]
  }
}
```
Galat: `401`, `403`, `404`, `409`, `422`

### `POST /sales/{id}/void`

**Void penjualan**  
operationId: `voidSale`  
Izin: `sales.void`

Pending: tanpa efek stok. Posted: membuat movement lawan `sale_return_in` per movement asal dan pembayaran menjadi `refunded`.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Body (`VoidInput`):

```json
{
  "reason": "string"
}
```
Respons `200`: `Sale`, lihat Skema Data.

Galat: `401`, `403`, `404`, `409`, `422`

### `GET /sales/{id}/receipt`

**Data struk**  
operationId: `getSaleReceipt`  
Izin: `sales.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Respons `200`:

```json
{
  "data": {
    "sale": {
      "id": 1,
      "number": "string",
      "sale_at": "2026-12-15T10:00:00+07:00",
      "sale_type": "retail",
      "status": "pending",
      "customer_id": 1,
      "prescription_id": 1,
      "price_level_id": 1,
      "warehouse_id": 1,
      "subtotal_amount": "270000.00",
      "discount_amount": "270000.00",
      "service_amount": "270000.00",
      "tax_amount": "270000.00",
      "rounding_amount": "270000.00",
      "total_amount": "270000.00",
      "paid_amount": "270000.00",
      "change_amount": "270000.00",
      "payment_status": "unpaid",
      "has_below_cost": true,
      "cogs_amount": "270000.00",
      "void_reason": "string",
      "voided_by": 1,
      "created_by": 1,
      "items": [
        {
          "id": 1,
          "product_id": 1,
          "product_name": "string",
          "product_unit_id": 1,
          "qty": "1.0000",
          "qty_base": "1.0000",
          "unit_price": "270000.00",
          "discount_amount": "270000.00",
          "tax_amount": "270000.00",
          "line_total_amount": "270000.00",
          "is_below_cost": true,
          "cogs_amount": "270000.00",
          "batches": [
            {
              "stock_batch_id": null,
              "batch_number": null,
              "expiry_date": null,
              "qty_base": null
            }
          ]
        }
      ],
      "payments": [
        {
          "id": 1,
          "payment_method_id": 1,
          "amount": "270000.00",
          "reference_number": "string",
          "status": "paid",
          "paid_at": "2026-12-15T10:00:00+07:00"
        }
      ]
    },
    "branch": {
      "name": "string",
      "address": "string",
      "license_number": "string"
    },
    "pharmacist_name": "string",
    "receipt_settings": {}
  }
}
```
Galat: `401`, `403`, `404`

## Resep

### `GET /prescriptions`

**Daftar resep**  
operationId: `listPrescriptions`  
Izin: `prescriptions.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `q` | query | string | tidak | Pencarian teks (kode, nama, barcode, nomor). |
| `status` | query | enum(open\|dispensed\|canceled) | tidak |  |
| `doctor_id` | query | integer(int64) | tidak |  |
| `customer_id` | query | integer(int64) | tidak |  |
| `from` | query | string(date) | tidak |  |
| `to` | query | string(date) | tidak |  |

Respons `200`: `array<Prescription>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `POST /prescriptions`

**Catat resep**  
operationId: `createPrescription`  
Izin: `prescriptions.create`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Body (`PrescriptionInput`):

```json
{
  "prescription_number": "string",
  "prescription_date": "2026-12-15",
  "doctor_id": 1,
  "customer_id": 1,
  "pharmacist_id": 1,
  "source": "paper"
}
```
Respons `201`: `Prescription`, lihat Skema Data.

Galat: `401`, `403`, `422`

### `GET /prescriptions/{id}`

**Detail resep**  
operationId: `getPrescription`  
Izin: `prescriptions.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Respons `200`: `Prescription`, lihat Skema Data.

Galat: `401`, `403`, `404`

### `PUT /prescriptions/{id}`

**Ubah resep (hanya open)**  
operationId: `updatePrescription`  
Izin: `prescriptions.update`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Body (`PrescriptionInput`):

```json
{
  "prescription_number": "string",
  "prescription_date": "2026-12-15",
  "doctor_id": 1,
  "customer_id": 1,
  "pharmacist_id": 1,
  "source": "paper"
}
```
Respons `200`: `Prescription`, lihat Skema Data.

Galat: `401`, `403`, `404`, `409`, `422`

### `POST /prescriptions/{id}/cancel`

**Batalkan resep**  
operationId: `cancelPrescription`  
Izin: `prescriptions.update`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `id` | path | integer(int64) | ya |  |
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |

Respons `200`: `Prescription`, lihat Skema Data.

Galat: `401`, `403`, `404`, `409`

## Laporan

### `GET /reports/top-selling-products`

**Obat terlaris**  
operationId: `reportTopSelling`  
Izin: `reports.view`

Dari sale_items milik penjualan `posted`.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |
| `from` | query | string(date) | ya |  |
| `to` | query | string(date) | ya |  |
| `limit` | query | integer | tidak |  |
| `order_by` | query | enum(qty\|revenue\|profit) | tidak |  |
| `product_category_id` | query | integer(int64) | tidak |  |

Respons `200`:

```json
{
  "data": [
    {
      "rank": 1,
      "product_id": 1,
      "code": "string",
      "name": "string",
      "sale_count": 1,
      "qty_base": "1.0000",
      "revenue_amount": "270000.00",
      "profit_amount": "270000.00"
    }
  ]
}
```
Galat: `401`, `403`, `422`

### `GET /reports/slow-moving-products`

**Obat tidak laku**  
operationId: `reportSlowMoving`  
Izin: `reports.view`

Produk aktif dengan stok > 0 yang terjual tidak lebih dari `max_qty_sold` pada periode.

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `from` | query | string(date) | ya |  |
| `to` | query | string(date) | ya |  |
| `max_qty_sold` | query | Qty | tidak |  |
| `product_category_id` | query | integer(int64) | tidak |  |

Respons `200`: `array<SlowMovingRow>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`, `422`

### `GET /reports/expiring-batches`

**Batch akan dan sudah kedaluwarsa**  
operationId: `reportExpiringBatches`  
Izin: `reports.view`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `within_days` | query | integer | tidak | Bawaan: settings stock.expiry_alert_days. |
| `include_expired` | query | boolean | tidak |  |
| `warehouse_id` | query | integer(int64) | tidak |  |

Respons `200`: `array<StockBatch>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`

### `GET /reports/below-cost-sales`

**Penjualan di bawah harga modal**  
operationId: `reportBelowCost`  
Izin: `reports.view_cost`

| Parameter | Lokasi | Tipe | Wajib | Keterangan |
|---|---|---|---|---|
| `X-Branch-Id` | header | integer(int64) | ya | Cabang aktif. Harus cabang yang boleh diakses user. |
| `page` | query | integer | tidak |  |
| `per_page` | query | integer | tidak |  |
| `from` | query | string(date) | ya |  |
| `to` | query | string(date) | ya |  |

Respons `200`: `array<BelowCostRow>` + `meta` (paging), lihat Skema Data.

Galat: `401`, `403`, `422`

## Skema Data

Tanda `?` = boleh null. `RO` = hanya baca. Field wajib ditebalkan.

### Money

numeric(18,2) sebagai string agar presisi terjaga. Contoh: `270000.00`

### Qty

numeric(18,4) sebagai string. Untuk field *_base satuannya satuan dasar. Contoh: `15.0000`

### Pct

numeric(7,4) sebagai string, dalam persen (11 = 11%). Contoh: `11.0000`

### PageMeta

| Field | Tipe | Keterangan |
|---|---|---|
| **`current_page`** | integer |  |
| **`per_page`** | integer |  |
| **`total`** | integer |  |
| **`last_page`** | integer |  |

### ErrorResponse

| Field | Tipe | Keterangan |
|---|---|---|
| **`message`** | string |  |
| **`code`** | string | Kode mesin, lihat tabel kode galat di deskripsi API. |
| `errors` | object | Galat per field (422). |
| `details` | object | Data tambahan, mis. produk dan stok tersedia. |

### TenantInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`name`** | string |  |
| `npwp` | string? |  |
| `is_pkp` | boolean |  |
| `vat_rate_pct` | Pct |  |

### Tenant

| Field | Tipe | Keterangan |
|---|---|---|
| **`id`** | integer(int64) | RO. |
| **`code`** | string | RO. |
| **`name`** | string |  |
| `npwp` | string? |  |
| `is_pkp` | boolean |  |
| `vat_rate_pct` | Pct |  |
| `status` | enum(trial\|active\|suspended\|closed) | RO. |

### BranchInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`code`** | string |  |
| **`name`** | string |  |
| `address` | string? |  |
| `license_number` | string? |  |
| `pharmacist_in_charge_id` | integer(int64)? |  |
| `is_main` | boolean |  |

### Branch

| Field | Tipe | Keterangan |
|---|---|---|
| **`id`** | integer(int64) | RO. |
| `code` | string |  |
| `name` | string |  |
| `address` | string? |  |
| `license_number` | string? |  |
| `pharmacist_in_charge_id` | integer(int64)? |  |
| `is_main` | boolean |  |
| `created_at` | string(date-time) | RO. |
| `updated_at` | string(date-time) | RO. |

### RoleInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`name`** | string |  |
| `permission_ids` | array<integer(int64)> |  |

### Role

| Field | Tipe | Keterangan |
|---|---|---|
| **`id`** | integer(int64) | RO. |
| `name` | string |  |
| `permission_ids` | array<integer(int64)> |  |
| `is_system` | boolean | RO. |
| `created_at` | string(date-time) | RO. |
| `updated_at` | string(date-time) | RO. |

### UserInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`branch_id`** | integer(int64) |  |
| **`role_id`** | integer(int64) |  |
| `pharmacist_id` | integer(int64)? |  |
| **`name`** | string |  |
| **`email`** | string(email) |  |
| `is_active` | boolean |  |
| `password` | string(password) | Hanya tulis. |

### User

| Field | Tipe | Keterangan |
|---|---|---|
| **`id`** | integer(int64) | RO. |
| `branch_id` | integer(int64) |  |
| `role_id` | integer(int64) |  |
| `pharmacist_id` | integer(int64)? |  |
| `name` | string |  |
| `email` | string(email) |  |
| `is_active` | boolean |  |
| `created_at` | string(date-time) | RO. |
| `updated_at` | string(date-time) | RO. |

### Permission

| Field | Tipe | Keterangan |
|---|---|---|
| **`id`** | integer(int64) |  |
| **`name`** | string | Format modul.aksi. |

### Setting

| Field | Tipe | Keterangan |
|---|---|---|
| `id` | integer(int64) | RO. |
| `branch_id` | integer(int64)? |  |
| **`key`** | string |  |
| **`value`** | any | Nilai JSON bebas. |

### ActivityLog

| Field | Tipe | Keterangan |
|---|---|---|
| `id` | integer(int64) |  |
| `user_id` | integer(int64)? |  |
| `event` | string |  |
| `subject_type` | string |  |
| `subject_id` | integer(int64) |  |
| `old_values` | object? |  |
| `new_values` | object? |  |
| `logged_at` | string(date-time) |  |

### ProductCategoryInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`code`** | string |  |
| **`name`** | string |  |

### ProductCategory

| Field | Tipe | Keterangan |
|---|---|---|
| **`id`** | integer(int64) | RO. |
| `code` | string |  |
| `name` | string |  |
| `created_at` | string(date-time) | RO. |
| `updated_at` | string(date-time) | RO. |

### ProductGroupInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`code`** | string |  |
| **`name`** | string |  |
| **`regulation_class`** | enum(free\|limited_free\|hard\|narcotic\|psychotropic\|precursor\|oot) |  |
| `requires_prescription` | boolean |  |

### ProductGroup

| Field | Tipe | Keterangan |
|---|---|---|
| **`id`** | integer(int64) | RO. |
| `code` | string |  |
| `name` | string |  |
| `regulation_class` | enum(free\|limited_free\|hard\|narcotic\|psychotropic\|precursor\|oot) |  |
| `requires_prescription` | boolean |  |
| `created_at` | string(date-time) | RO. |
| `updated_at` | string(date-time) | RO. |

### UnitInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`code`** | string |  |
| **`name`** | string |  |

### Unit

| Field | Tipe | Keterangan |
|---|---|---|
| **`id`** | integer(int64) | RO. |
| `code` | string |  |
| `name` | string |  |
| `created_at` | string(date-time) | RO. |
| `updated_at` | string(date-time) | RO. |

### PriceLevelInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`code`** | string |  |
| **`name`** | string |  |
| `is_default` | boolean |  |

### PriceLevel

| Field | Tipe | Keterangan |
|---|---|---|
| **`id`** | integer(int64) | RO. |
| `code` | string |  |
| `name` | string |  |
| `is_default` | boolean |  |
| `created_at` | string(date-time) | RO. |
| `updated_at` | string(date-time) | RO. |

### PaymentMethodInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`code`** | string |  |
| **`name`** | string |  |
| **`method_type`** | enum(cash\|bank\|digital\|credit) |  |
| `fee_pct` | Pct |  |

### PaymentMethod

| Field | Tipe | Keterangan |
|---|---|---|
| **`id`** | integer(int64) | RO. |
| `code` | string |  |
| `name` | string |  |
| `method_type` | enum(cash\|bank\|digital\|credit) |  |
| `fee_pct` | Pct |  |
| `created_at` | string(date-time) | RO. |
| `updated_at` | string(date-time) | RO. |

### SupplierInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`code`** | string |  |
| **`name`** | string |  |
| `supplier_type` | enum(pbf\|distributor\|other) |  |
| `license_number` | string? |  |
| `npwp` | string? |  |
| `payment_term_days` | integer |  |
| `is_active` | boolean |  |

### Supplier

| Field | Tipe | Keterangan |
|---|---|---|
| **`id`** | integer(int64) | RO. |
| `code` | string |  |
| `name` | string |  |
| `supplier_type` | enum(pbf\|distributor\|other) |  |
| `license_number` | string? |  |
| `npwp` | string? |  |
| `payment_term_days` | integer |  |
| `is_active` | boolean |  |
| `created_at` | string(date-time) | RO. |
| `updated_at` | string(date-time) | RO. |

### CustomerInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`code`** | string |  |
| **`name`** | string |  |
| `price_level_id` | integer(int64)? |  |
| `phone` | string? |  |
| `birth_date` | string(date)? |  |
| `allergy_notes` | string? |  |

### Customer

| Field | Tipe | Keterangan |
|---|---|---|
| **`id`** | integer(int64) | RO. |
| `code` | string |  |
| `name` | string |  |
| `price_level_id` | integer(int64)? |  |
| `phone` | string? |  |
| `birth_date` | string(date)? |  |
| `allergy_notes` | string? |  |
| `created_at` | string(date-time) | RO. |
| `updated_at` | string(date-time) | RO. |

### DoctorInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`code`** | string |  |
| **`name`** | string |  |
| `license_number` | string? |  |
| `specialty` | string? |  |

### Doctor

| Field | Tipe | Keterangan |
|---|---|---|
| **`id`** | integer(int64) | RO. |
| `code` | string |  |
| `name` | string |  |
| `license_number` | string? |  |
| `specialty` | string? |  |
| `created_at` | string(date-time) | RO. |
| `updated_at` | string(date-time) | RO. |

### PharmacistInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`name`** | string |  |
| `sipa_number` | string? |  |
| `str_number` | string? |  |

### Pharmacist

| Field | Tipe | Keterangan |
|---|---|---|
| **`id`** | integer(int64) | RO. |
| `name` | string |  |
| `sipa_number` | string? |  |
| `str_number` | string? |  |
| `created_at` | string(date-time) | RO. |
| `updated_at` | string(date-time) | RO. |

### WarehouseInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`branch_id`** | integer(int64) |  |
| **`code`** | string |  |
| **`name`** | string |  |
| **`warehouse_type`** | enum(sales\|storage) |  |
| `is_default_sales` | boolean |  |

### Warehouse

| Field | Tipe | Keterangan |
|---|---|---|
| **`id`** | integer(int64) | RO. |
| `branch_id` | integer(int64) |  |
| `code` | string |  |
| `name` | string |  |
| `warehouse_type` | enum(sales\|storage) |  |
| `is_default_sales` | boolean |  |
| `created_at` | string(date-time) | RO. |
| `updated_at` | string(date-time) | RO. |

### ProductPrice

| Field | Tipe | Keterangan |
|---|---|---|
| **`price_level_id`** | integer(int64) |  |
| **`price`** | Money |  |

### ProductUnit

| Field | Tipe | Keterangan |
|---|---|---|
| `id` | integer(int64) | RO. |
| **`unit_id`** | integer(int64) |  |
| **`conversion_to_base`** | Qty | 1 satuan ini = n satuan dasar. Satuan dasar bernilai 1. |
| `barcode` | string? |  |
| `is_default_sale` | boolean |  |
| `is_default_purchase` | boolean |  |
| `prices` | array<ProductPrice> | Harga jual per tingkat harga. |

### ProductInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`code`** | string |  |
| **`name`** | string |  |
| `generic_name` | string? |  |
| `product_category_id` | integer(int64)? |  |
| **`product_group_id`** | integer(int64) |  |
| **`base_unit_id`** | integer(int64) |  |
| `product_type` | enum(drug\|medical_device\|supplement\|cosmetic\|other) |  |
| `rack_location` | string? |  |
| `min_stock_base` | Qty |  |
| `is_taxable` | boolean |  |
| `is_active` | boolean |  |
| **`units`** | array<ProductUnit> |  |

### Product

| Field | Tipe | Keterangan |
|---|---|---|
| **`id`** | integer(int64) | RO. |
| `code` | string |  |
| `name` | string |  |
| `generic_name` | string? |  |
| `product_category_id` | integer(int64)? |  |
| `product_group_id` | integer(int64) |  |
| `base_unit_id` | integer(int64) |  |
| `product_type` | enum(drug\|medical_device\|supplement\|cosmetic\|other) |  |
| `rack_location` | string? |  |
| `min_stock_base` | Qty |  |
| `is_taxable` | boolean |  |
| `is_active` | boolean |  |
| `units` | array<ProductUnit> |  |
| `created_at` | string(date-time) | RO. |
| `updated_at` | string(date-time) | RO. |

### PriceWarning

| Field | Tipe | Keterangan |
|---|---|---|
| `price_level_id` | integer(int64) |  |
| `code` | enum(below_cost) |  |
| `price` | Money |  |
| `cost_per_unit` | Money? | Hanya terisi bila user punya izin products.view_cost. |

### ProductLookup

| Field | Tipe | Keterangan |
|---|---|---|
| `product_id` | integer(int64) |  |
| `code` | string |  |
| `name` | string |  |
| `base_unit_id` | integer(int64) |  |
| `requires_prescription` | boolean |  |
| `matched_product_unit_id` | integer(int64)? | Terisi bila pencarian cocok dengan barcode satuan tertentu. |
| `units` | array<object> |  |
| `stock_available_base` | Qty | Stok siap jual (status available, belum kedaluwarsa) di gudang yang diminta. |
| `nearest_expiry_date` | string(date)? |  |

### StockBatch

| Field | Tipe | Keterangan |
|---|---|---|
| `id` | integer(int64) |  |
| `warehouse_id` | integer(int64) |  |
| `product_id` | integer(int64) |  |
| `product_code` | string |  |
| `product_name` | string |  |
| `batch_number` | string |  |
| `expiry_date` | string(date) |  |
| `qty_on_hand` | Qty | Satuan dasar. |
| `cost_per_base` | Money? | Hanya terisi bila user punya izin products.view_cost. |
| `status` | enum(available\|quarantine\|disposed) |  |
| `is_expired` | boolean | RO. Dihitung: expiry_date < hari ini. |
| `days_to_expiry` | integer | RO. |

### StockSummaryRow

| Field | Tipe | Keterangan |
|---|---|---|
| `product_id` | integer(int64) |  |
| `code` | string |  |
| `name` | string |  |
| `base_unit_id` | integer(int64) |  |
| `qty_total_base` | Qty |  |
| `min_stock_base` | Qty |  |
| `is_below_min` | boolean | Dasar daftar defecta. |
| `nearest_expiry_date` | string(date)? |  |
| `avg_cost_per_base` | Money? | Hanya dengan izin products.view_cost. |

### StockCardRow

| Field | Tipe | Keterangan |
|---|---|---|
| `movement_id` | integer(int64) |  |
| `movement_at` | string(date-time) |  |
| `movement_type` | enum(opening\|purchase_in\|sale_out\|sale_return_in\|purchase_return_out\|transfer_out\|transfer_in\|opname_adjust\|disposal_out\|compounding_out\|correction) |  |
| `stock_batch_id` | integer(int64) |  |
| `batch_number` | string |  |
| `expiry_date` | string(date) |  |
| `qty_change` | Qty | Positif masuk, negatif keluar (satuan dasar). |
| `unit_cost` | Money? |  |
| `balance_after` | Qty | Saldo berjalan per produk dan gudang, dihitung dengan window function. |
| `ref` | object? |  |
| `user_id` | integer(int64)? |  |

### StockCard

| Field | Tipe | Keterangan |
|---|---|---|
| `product` | object |  |
| `opening_balance_base` | Qty | Saldo sebelum tanggal `from`. |
| `rows` | array<StockCardRow> |  |

### StockOpnameItem

| Field | Tipe | Keterangan |
|---|---|---|
| `id` | integer(int64) | RO. |
| **`stock_batch_id`** | integer(int64) |  |
| `product_id` | integer(int64) | RO. |
| `product_name` | string | RO. |
| `batch_number` | string | RO. |
| `expiry_date` | string(date) | RO. |
| `qty_system` | Qty | RO. |
| `qty_physical` | Qty? |  |
| `qty_diff` | Qty? | RO. Dihitung: qty_physical - qty_system. |

### StockOpnameInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`warehouse_id`** | integer(int64) |  |
| **`opname_date`** | string(date) |  |
| `product_ids` | array<integer(int64)> | Opsional: batasi opname pada produk tertentu. |

### StockOpname

| Field | Tipe | Keterangan |
|---|---|---|
| `id` | integer(int64) |  |
| `number` | string |  |
| `warehouse_id` | integer(int64) |  |
| `opname_date` | string(date) |  |
| `status` | enum(draft\|counting\|approved\|canceled) |  |
| `approved_by` | integer(int64)? |  |
| `items` | array<StockOpnameItem> | Kosong pada endpoint daftar. |

### PurchaseItemInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`product_unit_id`** | integer(int64) |  |
| **`qty`** | Qty |  |
| **`batch_number`** | string |  |
| **`expiry_date`** | string(date) |  |
| **`unit_price`** | Money | Harga beli per satuan yang dipilih. |
| `discount_pct` | Pct |  |

### PurchaseInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`supplier_id`** | integer(int64) |  |
| **`warehouse_id`** | integer(int64) |  |
| `supplier_invoice_number` | string |  |
| **`invoice_date`** | string(date) |  |
| `received_date` | string(date) |  |
| `due_date` | string(date)? | Bawaan: invoice_date + suppliers.payment_term_days. |
| `discount_amount` | Money |  |
| **`items`** | array<PurchaseItemInput> |  |

### PurchaseItem

| Field | Tipe | Keterangan |
|---|---|---|
| `id` | integer(int64) |  |
| `product_id` | integer(int64) |  |
| `product_unit_id` | integer(int64) |  |
| `qty` | Qty |  |
| `qty_base` | Qty |  |
| `batch_number` | string |  |
| `expiry_date` | string(date) |  |
| `unit_price` | Money |  |
| `discount_pct` | Pct |  |
| `tax_amount` | Money |  |
| `line_total_amount` | Money |  |
| `stock_batch_id` | integer(int64)? |  |
| `cost_per_base` | Money? | Dari stock_batches, terisi setelah posted. |

### Purchase

| Field | Tipe | Keterangan |
|---|---|---|
| `id` | integer(int64) |  |
| `number` | string |  |
| `supplier_id` | integer(int64) |  |
| `warehouse_id` | integer(int64) |  |
| `supplier_invoice_number` | string? |  |
| `invoice_date` | string(date) |  |
| `received_date` | string(date)? |  |
| `due_date` | string(date)? |  |
| `status` | enum(pending\|posted\|void) |  |
| `payment_status` | enum(unpaid\|partial\|paid) | RO. Dihitung dari paid_amount dan total_amount. |
| `subtotal_amount` | Money |  |
| `discount_amount` | Money |  |
| `tax_amount` | Money |  |
| `total_amount` | Money |  |
| `paid_amount` | Money |  |
| `items` | array<PurchaseItem> | Kosong pada endpoint daftar. |
| `created_by` | integer(int64)? |  |
| `created_at` | string(date-time) |  |

### SupplierPaymentInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`payment_date`** | string(date) |  |
| **`supplier_id`** | integer(int64) |  |
| **`purchase_id`** | integer(int64) |  |
| **`payment_method_id`** | integer(int64) |  |
| **`amount`** | Money | Tidak boleh melebihi sisa hutang faktur. |

### SupplierPayment

| Field | Tipe | Keterangan |
|---|---|---|
| `id` | integer(int64) |  |
| `number` | string |  |
| `payment_date` | string(date) |  |
| `supplier_id` | integer(int64) |  |
| `purchase_id` | integer(int64) |  |
| `payment_method_id` | integer(int64) |  |
| `amount` | Money |  |
| `status` | enum(posted\|void) |  |

### PayableRow

| Field | Tipe | Keterangan |
|---|---|---|
| `purchase_id` | integer(int64) |  |
| `number` | string |  |
| `supplier_id` | integer(int64) |  |
| `supplier_name` | string |  |
| `supplier_invoice_number` | string? |  |
| `invoice_date` | string(date) |  |
| `due_date` | string(date)? |  |
| `total_amount` | Money |  |
| `paid_amount` | Money |  |
| `outstanding_amount` | Money |  |
| `days_overdue` | integer | 0 bila belum jatuh tempo. |

### SaleItemInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`product_unit_id`** | integer(int64) |  |
| **`qty`** | Qty |  |
| `unit_price` | Money? | Kosong = pakai harga master. Mengisi (override) butuh izin sales.override_price. |
| `discount_amount` | Money |  |

### SaleInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`sale_type`** | enum(retail\|prescription) |  |
| `customer_id` | integer(int64)? |  |
| `prescription_id` | integer(int64)? | Wajib bila ada produk golongan terkontrol. |
| `price_level_id` | integer(int64)? | Bawaan: tingkat harga pelanggan, lalu tingkat harga default. |
| `warehouse_id` | integer(int64)? | Bawaan: gudang is_default_sales di cabang. |
| `discount_amount` | Money |  |
| `service_amount` | Money | Tuslah dan embalase. |
| **`items`** | array<SaleItemInput> |  |

### SalePaymentInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`payment_method_id`** | integer(int64) |  |
| **`amount`** | Money | Jumlah yang diterima. Untuk tunai boleh melebihi sisa tagihan (selisihnya jadi kembalian). |
| `reference_number` | string? |  |

### SaleCheckoutInput

SaleInput + object

### SalePostInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`payments`** | array<SalePaymentInput> |  |

### SaleItem

| Field | Tipe | Keterangan |
|---|---|---|
| `id` | integer(int64) |  |
| `product_id` | integer(int64) |  |
| `product_name` | string |  |
| `product_unit_id` | integer(int64) |  |
| `qty` | Qty |  |
| `qty_base` | Qty |  |
| `unit_price` | Money |  |
| `discount_amount` | Money |  |
| `tax_amount` | Money |  |
| `line_total_amount` | Money |  |
| `is_below_cost` | boolean | Peringatan rugi: harga bersih per satuan di bawah modal rata-rata. |
| `cogs_amount` | Money? | Terisi setelah posted dan hanya dengan izin reports.view_cost. |
| `batches` | array<object> | Hasil FEFO, dibaca dari stock_movements (ref_type=sale_items). Kosong saat pending. |

### SalePayment

| Field | Tipe | Keterangan |
|---|---|---|
| `id` | integer(int64) |  |
| `payment_method_id` | integer(int64) |  |
| `amount` | Money |  |
| `reference_number` | string? |  |
| `status` | enum(paid\|pending\|failed\|refunded) |  |
| `paid_at` | string(date-time)? |  |

### Sale

| Field | Tipe | Keterangan |
|---|---|---|
| **`id`** | integer(int64) |  |
| **`number`** | string |  |
| `sale_at` | string(date-time) |  |
| `sale_type` | enum(retail\|prescription) |  |
| **`status`** | enum(pending\|posted\|void) |  |
| `customer_id` | integer(int64)? |  |
| `prescription_id` | integer(int64)? |  |
| `price_level_id` | integer(int64) |  |
| `warehouse_id` | integer(int64) |  |
| `subtotal_amount` | Money |  |
| `discount_amount` | Money |  |
| `service_amount` | Money |  |
| `tax_amount` | Money |  |
| `rounding_amount` | Money |  |
| `total_amount` | Money |  |
| `paid_amount` | Money |  |
| `change_amount` | Money | RO. Dihitung: max(0, paid_amount - total_amount). |
| `payment_status` | enum(unpaid\|partial\|paid) | RO. |
| `has_below_cost` | boolean | RO. True bila ada item is_below_cost. |
| `cogs_amount` | Money? | RO. Jumlah cogs item. Hanya dengan izin reports.view_cost. |
| `void_reason` | string? |  |
| `voided_by` | integer(int64)? |  |
| `created_by` | integer(int64)? |  |
| `items` | array<SaleItem> | Kosong pada endpoint daftar. |
| `payments` | array<SalePayment> | Kosong pada endpoint daftar. |

### Receipt

| Field | Tipe | Keterangan |
|---|---|---|
| `sale` | Sale |  |
| `branch` | object |  |
| `pharmacist_name` | string? |  |
| `receipt_settings` | object | Dari settings receipt.* |

### VoidInput

| Field | Tipe | Keterangan |
|---|---|---|
| **`reason`** | string |  |

### PrescriptionInput

| Field | Tipe | Keterangan |
|---|---|---|
| `prescription_number` | string? | Nomor resep dari dokter. |
| **`prescription_date`** | string(date) |  |
| **`doctor_id`** | integer(int64) |  |
| **`customer_id`** | integer(int64) |  |
| **`pharmacist_id`** | integer(int64) |  |
| `source` | enum(paper\|electronic) |  |

### Prescription

| Field | Tipe | Keterangan |
|---|---|---|
| `id` | integer(int64) |  |
| `number` | string |  |
| `prescription_number` | string? | Nomor resep dari dokter. |
| `prescription_date` | string(date) |  |
| `doctor_id` | integer(int64) |  |
| `customer_id` | integer(int64) |  |
| `pharmacist_id` | integer(int64) |  |
| `source` | enum(paper\|electronic) |  |
| `status` | enum(open\|dispensed\|canceled) |  |

### TopSellingRow

| Field | Tipe | Keterangan |
|---|---|---|
| `rank` | integer |  |
| `product_id` | integer(int64) |  |
| `code` | string |  |
| `name` | string |  |
| `sale_count` | integer |  |
| `qty_base` | Qty |  |
| `revenue_amount` | Money |  |
| `profit_amount` | Money? | Hanya dengan izin reports.view_cost. |

### SlowMovingRow

| Field | Tipe | Keterangan |
|---|---|---|
| `product_id` | integer(int64) |  |
| `code` | string |  |
| `name` | string |  |
| `qty_on_hand_base` | Qty |  |
| `qty_sold_base` | Qty |  |
| `last_sold_at` | string(date-time)? |  |

### BelowCostRow

| Field | Tipe | Keterangan |
|---|---|---|
| `sale_id` | integer(int64) |  |
| `sale_number` | string |  |
| `sale_at` | string(date-time) |  |
| `product_id` | integer(int64) |  |
| `product_name` | string |  |
| `product_unit_id` | integer(int64) |  |
| `qty` | Qty |  |
| `unit_price` | Money |  |
| `net_amount` | Money |  |
| `cogs_amount` | Money |  |
| `loss_amount` | Money | cogs_amount - net_amount. |

