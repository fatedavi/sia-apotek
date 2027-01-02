# Update Progress — FE Mockup Hardcoded Batch 1–6

Terakhir diperbarui: 16 Desember 2026  
Branch: `staging`  
HEAD sebelum update ini: `f9fd327` (`progress fe`)

Dokumen ini mencatat posisi pengerjaan sampai tahap mana, berdasarkan kondisi repo aktual. Sumber kebenaran:

- Field, endpoint, status, dan format: `api_contract_v1.md`
- Gambaran tampilan utama saat ini: folder lokal **`Mockup/*.html`** (Tailwind + Material Symbols; folder ini di-ignore via `/Mockup` di `.gitignore`, jadi hanya referensi lokal)
- Mockup awal: Stitch project `projects/4286821628953402301` — “SIA Apotek Management Shell”
- Schema/ORM: `erd_sia_v3.md`

## Keputusan yang berlaku

**Seluruh Batch 1–6 dikerjakan sebagai FE mockup hardcoded di Laravel.** Artinya:

- Halaman Blade mengikuti gambaran `Mockup/*.html`, tetapi **field/kolom/label mengikuti `api_contract_v1.md`** (nama field persis, tanda wajib `*`, enum/status, format contoh tanggal/desimal ISO). Screen tanpa endpoint v1 tetap tampil dengan badge **“Di luar API v1”** dari referensi Mockup.
- Data bersifat **dummy/hardcoded** di Blade. **Tidak** terhubung ke API/database; tidak ada `fetch()` ke `/api`.
- `routes/web.php` hanya untuk **render halaman** (`Route::view`) pada **URL asli per modul** (bukan `/mockup/batchN/*`, bukan folder `batch1/`).
- Tombol aksi hanya navigasi/interaksi UI dummy (tab, drawer, pilih kartu, toggle, modal). “Validasi” hanya tampilan.
- Styling sekarang lewat **Vite + Tailwind v4** (`@vite` + `resources/css/app.css`), bukan CDN Tailwind lagi. Font (Inter/Manrope/Public Sans) dan Material Symbols tetap dimuat via `<link>` di `layouts.partials.tailwind`.
- **FE fungsional + logic backend ditunda** dan dikerjakan pelan-pelan per batch/tim.

## Ringkasan posisi

| Tahap | Status | Bukti / catatan |
|---|---|---|
| 1. ERD v3 schema | ✅ Selesai & ter-commit | 34 tabel domain + migration constraints v3 |
| 2. Eloquent ORM v3 | ✅ Selesai & ter-commit | Model domain v3 di `app/Models/` |
| 3. Penyelarasan Stitch Batch 1–6 | ✅ Selesai | 30/30 screen; lihat `stitch-api-alignment-batches.md` |
| 4. Referensi visual `Mockup/*.html` | ✅ Ada (lokal, gitignored) | 30 file HTML |
| 5. FE hardcoded Batch 1–6 (Laravel) | ✅ Selesai dikerjakan & diperbaiki (belum di-commit) | 30 halaman pada URL asli per modul; 27 memakai `layouts.app`, 3 varian standalone (lihat bawah) |
| 6. FE fungsional via API (Batch 1–6) | ⏸️ Ditunda per keputusan | Draft API Batch 1 ter-commit (`f9fd327`) tetapi belum di-route/dites; tidak dipakai mockup ini |
| 7. Logic bisnis Batch 2–6 | ⏸️ Belum dikerjakan | Per batch/tim, bukan sekaligus |

**Kesimpulan singkat:** keenam batch sekarang sudah tampil sebagai mockup web Laravel (30 halaman) dengan gambaran mengikuti `Mockup/*.html` dan field kontrak. Versi fungsionalnya (Blade → `/api` → DB) tetap tahap lanjutan.

---

## URL asli per grup modul (30 halaman)

Folder view dikelompokkan per modul (bukan folder batch). Batch berikutnya/maintenance mengikuti grouping yang sama.

### `auth/` + `admin/` — Batch 1 (Auth & Platform)

| URL | Screen | Nama route | View |
|---|---|---|---|
| `/login` | Masuk | `login` | `auth.login` |
| `/pilih-cabang` | Pilih Cabang | `pilih-cabang` | `auth.branches` |
| `/pengguna-dan-peran` | Pengguna dan Peran | `pengguna-dan-peran` | `admin.users` |
| `/pengaturan` | Pengaturan | `pengaturan` | `admin.settings` |
| `/log-aktivitas` | Log Aktivitas | `log-aktivitas` | `admin.activity-logs` |

### `master/` + `inventory/` + `pembelian/` — Batch 2 (Master & Produk)

| URL | Screen | Nama route | View |
|---|---|---|---|
| `/master/produk` | Data Obat | `master.produk` | `master.products` |
| `/master/produk/baru` | Tambah Obat | `master.produk-baru` | `master.product-form` |
| `/master/pelanggan/detail` | Detail Pelanggan | `master.pelanggan-detail` | `master.customer-detail` |
| `/master/produk/import` | Import Data Obat Excel | `master.produk-import` | `master.import-products` |
| `/inventory/defecta` | Daftar Obat Defecta | `inventory.defecta` | `inventory.defecta` |
| `/pembelian/purchase-order` | Purchase Order (badge Di luar API v1) | `pembelian.purchase-order` | `pembelian.purchase-orders` |

### `inventory/` + `pembelian/` + `keuangan/` — Batch 3 (Stok & Pembelian)

| URL | Screen | Nama route | View |
|---|---|---|---|
| `/pembelian/faktur` | Pembelian & Penerimaan Faktur | `pembelian.faktur` | `pembelian.invoices` |
| `/inventory/batch` | Stok per Batch & Kartu Stok | `inventory.batch` | `inventory.batches` |
| `/inventory/opname` | Stok Opname | `inventory.opname` | `inventory.opnames` |
| `/keuangan/hutang` | Pembayaran Hutang | `keuangan.hutang` | `keuangan.payables` |

### `penjualan/` + `resep/` — Batch 4 (Penjualan, Resep & Struk)

| URL | Screen | Nama route | View |
|---|---|---|---|
| `/penjualan/kasir` | Kasir (POS) | `penjualan.kasir` | `penjualan.pos` |
| `/penjualan/berhasil` | Pembayaran Berhasil & Struk | `penjualan.berhasil` | `penjualan.receipt-success` |
| `/resep/pelayanan` | Pelayanan Resep | `resep.pelayanan` | `resep.services` |
| `/penjualan/retur` | Retur Penjualan (badge Di luar API v1) | `penjualan.retur` | `penjualan.returns` |

### `dashboard/` + `keuangan/` + `laporan/` — Batch 5 (Dashboard & Laporan)

| URL | Screen | Nama route | View |
|---|---|---|---|
| `/dashboard` | Dashboard Pemilik | `dashboard` | `dashboard.owner` |
| `/dashboard/mobile` | Dashboard Pemilik (Mobile) — standalone | `dashboard.mobile` | `dashboard.owner-mobile` |
| `/keuangan/piutang` | Piutang | `keuangan.piutang` | `keuangan.receivables` |
| `/keuangan/jurnal` | Jurnal Umum (badge Di luar API v1) | `keuangan.jurnal` | `keuangan.journals` |
| `/laporan/laba-rugi` | Laporan Laba Rugi (badge Di luar API v1) | `laporan.laba-rugi` | `laporan.profit-loss` |

### `dashboard/` + `shift/` + `laporan/` + `admin/` + `master/` varian — Batch 6 (Shell, Shift & Varian)

| URL | Screen | Nama route | View |
|---|---|---|---|
| `/dashboard/shell` | Application Shell / indeks mockup | `dashboard.shell` | `dashboard.shell` |
| `/shift/modal` | Modal Buka & Tutup Shift | `shift.modal` | `shift.modal` |
| `/laporan/pergantian-shift` | Laporan Pergantian Shift (badge Di luar API v1) | `laporan.pergantian-shift` | `laporan.shift-report` |
| `/admin/super-admin` | Super Admin Apotek | `admin.super-admin` | `admin.super-admin` |
| `/master/produk/gelap` | Data Obat Dark Mode — standalone | `master.produk-gelap` | `master.products-dark` |
| `/master/produk/tablet` | Data Obat Tablet — standalone | `master.produk-tablet` | `master.products-tablet` |

URL lama `/mockup/batch1/*` sudah **tidak ada** (terverifikasi HTTP 404).

## File implementasi

| File / folder | Isi |
|---|---|
| `resources/views/layouts/partials/tailwind.blade.php` | CDN Tailwind + konfigurasi tema bersama (warna termasuk palet `dark-*`, font Inter, spacing, ukuran `pos-total`) mengikuti `Mockup/*.html`, + Material Symbols |
| `resources/views/layouts/guest.blade.php` | Layout split-panel (panel teal kiri + konten kanan) untuk Masuk & Pilih Cabang |
| `resources/views/layouts/app.blade.php` | Layout aplikasi (sidebar + topbar). Menu utama sekarang menunjuk route asli Batch 1–6; tombol `Tutup Shift` → `/shift/modal`; submenu Pengaturan tetap Batch 1 |
| `resources/views/auth/` | `login`, `branches` |
| `resources/views/admin/` | `users`, `settings`, `activity-logs`, `super-admin` |
| `resources/views/master/` | `products`, `product-form`, `customer-detail`, `import-products`, `products-dark`, `products-tablet` |
| `resources/views/inventory/` | `defecta`, `batches`, `opnames` |
| `resources/views/pembelian/` | `purchase-orders`, `invoices` |
| `resources/views/penjualan/` | `pos`, `receipt-success`, `returns` |
| `resources/views/resep/` | `services` |
| `resources/views/keuangan/` | `payables`, `receivables`, `journals` |
| `resources/views/laporan/` | `profit-loss`, `shift-report` |
| `resources/views/dashboard/` | `owner`, `owner-mobile`, `shell` |
| `resources/views/shift/` | `modal` |
| `routes/web.php` | 30 route `Route::view` per modul (render saja) |

### Cara konversi Batch 2–6 (dan batasannya)

- Folder `Mockup/` hanya referensi visual. Yang disajikan adalah **Blade** di `resources/views/<grup-modul>/`, bukan file `.html`.
- Untuk 27 halaman normal: isi `<main>` dari mockup-acuan dibungkus `layouts.app` (shell/sidebar/topbar tidak diduplikasi), tautan antar-mockup (`*.html`) diganti `route(...)`, form dibuat dummy (`onsubmit="return false;"`), script interaktif dummy dipindah ke `@push('scripts')`, dan tombol aksi `role="button"` dirapikan (lihat bagian button).
- Tiga varian dibuat **standalone Blade** (dokumen penuh, tetap `@include` partial Tailwind yang sama) agar maksud tampilannya terjaga: Dashboard Pemilik Mobile (`/dashboard/mobile`), Data Obat Dark Mode (`<html class="dark">`, `/master/produk/gelap`), dan Data Obat Tablet (`/master/produk/tablet`).
- Konsekuensi yang disadari: halaman Batch 2–6 adalah hasil porting tampilan 1:1 dari mockup yang field-nya sudah diselaraskan ke kontrak, bukan penulisan ulang per-field seperti Batch 1. Bila nanti wiring fungsional dikerjakan, tiap halaman tetap perlu dipecah menjadi komponen Blade (tabel/form/drawer) sesuai kebutuhan API-nya.
- **Field kontrak di kotak bawah (semua halaman):** paragraf anotasi kontrak yang semula tersebar di badan mockup (mis. “Field kontrak v1 — …” di bawah judul, catatan token di banner POS) dipindah ke satu kotak **“Field Kontrak API”** di paling bawah tiap halaman, berisi endpoint + daftar field halaman itu. Tujuannya agar teks teknis tidak mengganggu/menutupi mockup (kasus nyata: POS, di mana token seperti `product_unit_id`, `is_pkp / vat_rate_pct`, dan catatan FEFO berulang menumpuk di tabel keranjang). Khusus POS, token kontrak pada label ikut dibersihkan (“Nama Obat”, “PPN”) dan wrapper grid 12 kolom dari `<main>` mockup dipulihkan agar kolom keranjang/pembayaran tidak bertumpuk. Label field yang memang merupakan UI (header tabel, label form) tetap seperti di mockup.
- **Tautan self-route dinetralkan:** tautan `<a href="...halaman-itu-sendiri...">` (tab, stepper, tombol “buka modal”, chip aksi) pada mockup aslinya me-reload halaman yang sama tanpa `preventDefault` — contohnya tab **Umur Hutang** di `/keuangan/hutang` yang “kembali” ke tab Pembayaran Hutang karena halaman ter-reload ke tab awal. Di Blade, semua tautan self-route diubah menjadi dummy `href="#" onclick="return false;"` sehingga handler tab/modal dummy berjalan tanpa navigasi. Tautan ke halaman lain tetap memakai `route(...)`.

## Isi per batch (field kontrak yang tampil)

Checklist lengkap ada di `stitch-api-alignment-batches.md`.

- **Batch 1** — Login `tenant_code*`, `email*`, `password*`, `device_name`; Pilih Cabang `code`, `license_number`, `pharmacist_in_charge_id`, `is_main` + konteks `X-Branch-Id`; Pengguna `branch_id*`, `role_id*`, `pharmacist_id`, `name*`, `email*`, `is_active`, `password`, Peran `permission_ids` (`modul.aksi`); Pengaturan `name*`, `npwp`, `is_pkp`, `vat_rate_pct`, `costing_method`, `sales.block_below_cost`, `stock.expiry_alert_days`, `receipt.*`, metode pembayaran `code*`, `name*`, `method_type`, `fee_pct`; Log `user_id`, `event`, `subject_type`, `subject_id`, `from`, `to`, `logged_at`, `old_values`, `new_values`.
- **Batch 2** — Produk: filter `q`, `product_category_id`, `product_group_id`, `is_active`, `below_min`; form `code*`, `name*`, `generic_name`, `product_group_id*`, `base_unit_id*`, `product_type`, `rack_location`, `min_stock_base`, `is_taxable`, `is_active`, `units[]` (`unit_id`, `conversion_to_base`, `barcode`, `is_default_sale`, `is_default_purchase`, `prices[].price_level_id`/`price`); Pelanggan `code`, `name`, `price_level_id`, `phone`, `birth_date`, `allergy_notes` + riwayat penjualan; Import Excel, Defecta (`below_min`), Purchase Order berbadge Di luar API v1.
- **Batch 3** — Pembelian `supplier_id*`, `warehouse_id*`, `supplier_invoice_number`, `invoice_date*`, `received_date`, `due_date`, `discount_amount`, `items[]` (`product_unit_id`, `qty`, `batch_number`, `expiry_date`, `unit_price`, `discount_pct`), status `pending|posted|void`, `payment_status`, aksi post/void + `reason`; Stok `GET /stock/batches` + kartu stok (`qty_change`, `balance_after`, `ref`); Opname `warehouse_id*`, `opname_date*`, `product_ids`, item `stock_batch_id`, `qty_physical`, status `draft|counting|approved|canceled`; Hutang `SupplierPaymentInput` + `PayableRow` (`outstanding_amount`, `days_overdue`).
- **Batch 4** — POS: pencarian lookup (`q`, `barcode`, `price_level_id`, `warehouse_id`, respons `stock_available_base`, `nearest_expiry_date`, `matched_product_unit_id`), `SaleCheckoutInput` (`sale_type*`, `customer_id`, `prescription_id`, `price_level_id`, `warehouse_id`, `discount_amount`, `service_amount`, `items[]` tanpa `stock_batch_id`, `payments[]`), hasil `rounding_amount`, `change_amount`, `payment_status`, `cogs_amount`; Struk `Receipt` (`sale`, `branch`, `pharmacist_name`, `receipt_settings`); Resep `prescription_number`, `prescription_date*`, `doctor_id*`, `customer_id*`, `pharmacist_id*`, `source`, status `open|dispensed|canceled`; Retur berbadge Di luar API v1 (di v3 koreksi lewat `void`).
- **Batch 5** — Laporan sesuai endpoint: top-selling (`from*`, `to*`, `limit`, `order_by`, `product_category_id`), slow-moving (`max_qty_sold`), expiring (`within_days`, `include_expired`), below-cost (`from*`, `to*`); piutang dari penjualan `posted`; metrik berbadge Di luar API v1 ditandai apa adanya (termasuk Jurnal Umum dan Laba Rugi).
- **Batch 6** — Shell mengikuti seksi kontrak (Auth, Platform, Master Data, Produk dan Harga, Stok, Pembelian, Penjualan, Resep, Laporan); Modal Buka/Tutup Shift dan Laporan Pergantian Shift berbadge Di luar API v1; Super Admin sebagai tampilan platform; varian mobile/dark/tablet mewarisi field dan badge yang sama.

## Audit halaman vs `api_contract_v1.md` dan ERD v3

Tidak semua halaman mockup seharusnya ada sebagai fitur di kontrak v1/ERD v3 Tahap 1. Daftar berikut adalah hasil audit per halaman terhadap endpoint di `api_contract_v1.md` dan tabel di `erd_sia_v3.md` (§0.2 “Tabel di luar 7 fitur” dan §8 “Peta Tabel Tambahan”). Halaman pada kelompok A dipertahankan sebagai **mockup referensi** (supaya pertimbangan desainnya tidak hilang), tetapi **jangan dibangun sebagai fitur v1** — bila kelak dibutuhkan, ia masuk sebagai tabel/endpoint tambahan baru sesuai peta ERD v3 §8, bukan sebagai perubahan diam-diam pada kontrak.

### A. Di luar API v1 dan tidak ada di ERD v3 Tahap 1 (9 halaman penuh)

| Halaman | URL | Di `api_contract_v1.md`? | Di ERD v3 Tahap 1? | Keterangan |
|---|---|---|---|---|
| Purchase Order | `/pembelian/purchase-order` | ❌ Tidak ada endpoint PO | ❌ `purchase_orders`, `purchase_order_items` dikeluarkan (§0.2); `purchases.purchase_order_id` dihapus | Di v1 pembelian langsung `POST /purchases` (`pending` → `posted`); PO tercatat sebagai tabel tambahan nanti (§8) |
| Import Data Obat Excel | `/master/produk/import` | ❌ Tidak ada endpoint impor | ❌ `import_batches` dikeluarkan (§0.2) | Impor Excel menyusul sebagai tabel tambahan (§8); alur di mockup belum punya kontrak field |
| Retur Penjualan | `/penjualan/retur` | ❌ Tidak ada endpoint retur | ❌ `sale_returns`, `sale_return_items` dikeluarkan (§0.2) | Mekanisme v1/v3: `POST /sales/{id}/void` + `reason` (movement lawan `sale_return_in`); retur sebagian menyusul (§8) |
| Piutang | `/keuangan/piutang` | ❌ Tidak ada endpoint piutang pelanggan | ❌ `receivables`, `receivable_payments` = tabel tambahan fase keuangan (§8) | v1 hanya punya hutang supplier (`GET /payables`); piutang tidak diturunkan diam-diam dari penjualan |
| Jurnal Umum | `/keuangan/jurnal` | ❌ Tidak ada endpoint jurnal | ❌ `accounts`, `journals`, `journal_lines`, `accounting_mappings`, `fiscal_periods` = fase keuangan (§8) | Jurnal fase 2 memakai `ref_type + ref_id` ke `sales`/`purchases`; tidak ada `journals` di Tahap 1 |
| Laporan Laba Rugi | `/laporan/laba-rugi` | ❌ Tidak ada endpoint laba rugi | ❌ Membutuhkan akuntansi fase 2 di atas | Laporan v1 hanya: top-selling, slow-moving, expiring-batches, below-cost-sales |
| Modal Buka/Tutup Shift | `/shift/modal` | ❌ Tidak ada endpoint shift | ❌ `shifts` dikeluarkan (§0.2); `sales.shift_id` dihapus | Kasir di v3 = `sales.created_by`; shift = tabel tambahan nanti (§8) |
| Laporan Pergantian Shift | `/laporan/pergantian-shift` | ❌ Tidak ada endpoint pergantian shift | ❌ Bergantung pada `shifts` yang dikeluarkan | Tidak ada sumber data shift di kontrak v1 |
| Super Admin | `/admin/super-admin` | ❌ Tidak ada endpoint super admin platform | ❌ `platform_admins` dikeluarkan (§0.2) | Super admin dibuat lewat seeder/artisan; kembali bersama modul SaaS `plans`/`subscriptions` (§8). Izin operasional tetap per-tenant (`roles`/`permissions`) |

### B. Halaman sesuai kontrak, tetapi sebagian isinya di luar v1/ERD v3 (6 halaman)

| Halaman | URL | Bagian di luar v1/ERD v3 |
|---|---|---|
| Dashboard Pemilik | `/dashboard` | Metrik yang bukan berasal dari `GET /sales`, `GET /products?below_min=true`, `GET /reports/top-selling-products`, `GET /stock/batches` — pada mockup sudah berbadge “Di luar API v1” |
| Dashboard Pemilik (Mobile) | `/dashboard/mobile` | Sama seperti Dashboard Pemilik (varian tampilan mobile dari halaman yang sama) |
| Pembayaran Hutang | `/keuangan/hutang` | Panel/tab **Umur Hutang** (analisis aging + grafik): halaman hutangnya sendiri sesuai (`GET /payables`, `POST /supplier-payments`), analisis umurnya berbadge Di luar API v1. Catatan: `days_overdue` per faktur memang ada di `PayableRow`, tetapi pengelompokan umur/grafiknya bukan endpoint |
| Detail Pelanggan | `/master/pelanggan/detail` | Tab **Poin** (membership): `members`, `member_levels`, `point_transactions` adalah tabel tambahan (§8), bukan Tahap 1. Profil + riwayat penjualan sesuai kontrak |
| Pengaturan | `/pengaturan` | Panel **Penomoran Dokumen**: tidak ada endpoint/format dokumen di kontrak v1 (sudah berlabel “Di luar API v1” di mockup) |
| Log Aktivitas | `/log-aktivitas` | **Alamat IP**: tidak ada field IP di `ActivityLog` (sudah dicatat di mockup). Selain itu sesuai (`subject_type=product_prices` untuk riwayat harga — `price_histories` memang dihapus di ERD v3 §0.1 dan diganti `activity_logs`) |

### C. Varian/shell — bukan fitur baru (3 halaman)

| Halaman | URL | Status |
|---|---|---|
| Application Shell | `/dashboard/shell` | Indeks/shell navigasi mockup yang menautkan semua halaman; bukan endpoint/fitur |
| Data Obat Dark Mode | `/master/produk/gelap` | Varian tampilan (dark) dari Data Obat yang sesuai kontrak |
| Data Obat Tablet | `/master/produk/tablet` | Varian tampilan (tablet 1024px) dari Data Obat yang sesuai kontrak |

### D. Sesuai `api_contract_v1.md` dan ERD v3 Tahap 1 (12 halaman)

`/login`, `/pilih-cabang`, `/pengguna-dan-peran`, `/master/produk`, `/master/produk/baru`, `/inventory/defecta` (turunan `below_min`/`is_below_min` — tidak memerlukan tabel `defectas` yang di §8 tercatat sebagai tambahan opsional), `/pembelian/faktur`, `/inventory/batch`, `/inventory/opname`, `/penjualan/kasir`, `/penjualan/berhasil`, `/resep/pelayanan`.

Rekap: **9 halaman penuh di luar v1/ERD v3 (A) + 6 halaman sebagian di luar (B) + 3 varian/shell (C) + 12 halaman sesuai (D) = 30 halaman.** Kolom turunan di kontrak (mis. `payment_status` pembelian/penjualan, `is_below_min`, `days_overdue`) memang dihitung server dan **bukan** kolom/tabel tambahan — itu sesuai desain ERD v3 §0.3, bukan penyimpangan.

## Perbaikan kerapian button & navbar atas

Contoh masalah di referensi `Mockup/kasir-pos.html`: CTA `Checkout (POST /sales/checkout)` dan tombol `Tutup Shift` adalah `<a>` inline dengan tinggi tetap (`h-14`/`h-9`) tetapi **tanpa** `inline-flex items-center justify-center`, sehingga teks tidak benar-benar di tengah/rapi.

Pola perbaikan itu diterapkan di seluruh mockup:

- Semua CTA/button penting memakai `inline-flex items-center justify-center` dengan tinggi seragam — termasuk CTA login, CTA pilih cabang, tombol drawer “Simpan User”, tombol simpan pengaturan, dan **CTA Checkout POS** (`/penjualan/kasir`) yang kini ter-center. Teks selalu tepat di tengah.
- Konversi Batch 2–6 menambahkan centering yang sama ke setiap `<a>`/`<button role="button">` yang belum flex (terverifikasi pada hasil render POS).
- Topbar aplikasi: semua item kanan sejajar tengah (`items-center`) dengan tinggi seragam `h-9` — badge `Shift Buka`, tombol **`Tutup Shift`** (sekarang ke `/shift/modal`), tombol notifikasi, pemisah, label `Cabang Pusat`, dan avatar `RK`. Cluster dapat membungkus rapi ke baris berikut pada layar sempit (`flex-wrap`).
- Toggle password pada `/login` memakai `<button type="button">` (bukan `<a>` yang ikut navigasi).
- Tab/submenu memakai `<button>` dengan lebar area klik penuh; panel berganti hanya untuk tampilan (tanpa logic bisnis).

## Migrasi Tailwind CDN → Vite (selesai untuk mockup)

**Posisi sekarang:** Tailwind CDN sudah dihapus. Halaman mockup memakai **Vite + Tailwind v4** (`@tailwindcss/vite`) lewat `@vite(['resources/css/app.css', 'resources/js/app.js'])` di layout/standalone page.

Perubahan yang dilakukan:

- `resources/css/app.css` — ditambah `@theme` Tailwind v4 berisi token mockup yang sebelumnya hidup di CDN inline config: warna (`primary/neutral/success/warning/danger/info/controlled` + soft/on-*, `dark-*`, `pos-total`), radius, spacing bernama (`xs..3xl`), tipografi (`display-lg/headline-lg/headline-md/title-lg/body-md/label-lg/label-sm/body-sm/pos-total/pos-total-mobile`), font (`Inter` default + `Manrope`), `@custom-variant dark (&:where(.dark, .dark *))`, serta rule `.material-symbols-*`. `@source` juga diarahkan ke `../views/**/*.blade.php` dan `../js/**/*.js` agar class mockup ikut dipindai.
- `resources/views/layouts/partials/tailwind.blade.php` — bukan lagi CDN/config Tailwind; sekarang hanya partial font/icon (`<link>` Google Fonts Inter/Manrope/Public Sans + Material Symbols). Dipertahankan sebagai include agar layout tetap rapi.
- `resources/views/layouts/app.blade.php` dan `resources/views/layouts/guest.blade.php` — menambah `@vite(...)` (partial font/icon tetap di-include).
- 3 halaman standalone yang tidak memakai layout (`dashboard/owner-mobile`, `master/products-dark`, `master/products-tablet`) — ditambah `@vite(...)` langsung.
- `vite.config.js` — ditambah `server.host = 0.0.0.0`, `server.port = ${VITE_PORT:-5173}`, `strictPort`, dan `hmr.host` (default `localhost` / override via `VITE_HMR_HOST`) agar `npm run dev` di container Sail bisa diakses dari browser host lewat port 5173 yang memang sudah dipetakan di `compose.yaml`.

**Cara jalan (di Sail, host tidak punya Node/npm):**

```bash
docker compose up -d laravel.test
docker compose exec laravel.test npm install   # bila belum
docker compose exec laravel.test npm run dev    # HMR (butuh proses tetap jalan)
# atau
docker compose exec laravel.test npm run build  # aset statis ke public/build
```

- Mode dev: butuh `npm run dev` aktif + file `public/hot` ada (Vite/laravel-vite-plugin yang mengelola). Port 5173 sudah dipetakan di `compose.yaml`, jadi **tidak perlu ubah compose**.
- Mode build: butuh `public/build/manifest.json` (hasil `npm run build`). Jangan biarkan `public/hot` nyangkut saat ingin memakai hasil build.
- Catatan kondisi saat ini: `public/hot` ada (dev pernah/jalan) dan `public/build/manifest.json` juga ada (build sudah dijalankan). Jika `npm run dev` sedang aktif, browser akan memakai HMR; jika tidak, hapus `public/hot` agar Laravel memakai manifest build.

**Dampak + / − (ringkas, tetap relevan):**

| Aspek | Dampak setelah migrasi ke Vite |
|---|---|
| (+) Performa/UX | CSS jadi aset build (minify + hash + cache browser), tidak ada generator Tailwind runtime di browser, risiko FOUC turun. Cocok untuk jaringan/PC kasir lokal. |
| (+) Kesesuaian stack | Sesuai standar Laravel (`@vite`) dan Tailwind v4; mudah dikembangkan saat wiring fungsional (JS/CSS per komponen). |
| (−) Operasional | Butuh langkah build/dev (`npm install` + `npm run dev/build` di Sail) dan lockfile JS perlu dirawat saat dependency berubah. |
| (−) Ketergantungan yang masih ada | Font Google dan Material Symbols masih dari CDN `<link>` (bukan dari bundle Vite). Aset Tailwind sudah lokal/build; font/ikon bisa di-self-host nanti bila butuh benar-benar offline. |

## Verifikasi yang sudah dilakukan

- `php -l routes/web.php` — tidak ada error syntax.
- `php artisan route:list` (di Sail) — 30 route mockup terdaftar (`login` … `master.produk-tablet`), di luar route default Laravel/Sanctum.
- `php artisan view:cache` (di Sail) — Blade templates cached successfully (kemudian dibersihkan lagi dengan `view:clear`).
- `curl` ke **seluruh 30 URL** di `http://127.0.0.1:8081` — semuanya **HTTP 200**, tanpa pengecualian. Sampel token kontrak terverifikasi pada hasil render: `POST /sales/checkout` (`/penjualan/kasir`), `conversion_to_base` (`/master/produk/baru`), `supplier_invoice_number` (`/pembelian/faktur`), `qty_physical` (`/inventory/opname`), `outstanding_amount` (`/keuangan/hutang`), badge `Di luar API v1` (mis. `/dashboard/shell`, `/laporan/laba-rugi`). URL lama `/mockup/batch1/login` — **HTTP 404**.
- Grep atas `resources/views/auth|admin|master|inventory|pembelian|penjualan|resep|keuangan|laporan|dashboard|shift|layouts` — **tidak ada** `fetch(`, `XMLHttpRequest`, `/api/`, maupun sisa `href="*.html"` (membuktikan tidak ada pemanggilan API dan tidak ada halaman `.html` yang disajikan).
- Perbaikan sesi ini (tab self-link + kotak kontrak bawah): `curl` ulang ke-30 URL — semuanya **HTTP 200** dan hasil render tiap halaman memuat kotak “Field Kontrak API” tepat satu; tidak ada lagi `href="{{ route(<halaman-itu-sendiri>) }}"` pada view mana pun (terverifikasi via grep); di `/keuangan/hutang` tab `tab-umur` sekarang `href="#"` sehingga panel Umur Hutang tampil tanpa reload ke tab Pembayaran Hutang; di `/penjualan/kasir` teks “FEFO otomatis …” tidak lagi muncul di tabel keranjang dan `product_unit_id` hanya tersisa di kotak bawah. Sempat muncul HTTP 500 (`ParseError`) pada 3 halaman wrapper (POS, struk berhasil, modal shift) akibat komentar Blade terpotong saat penyisipan wrapper — sudah diperbaiki dan terverifikasi HTTP 200 kembali. Hasil akhir sesi: 30/30 HTTP 200. Sesi lanjutan: kotak biru kosong bekas pembungkus paragraf anotasi kontrak (`border-info bg-info-soft`, 16 titik di 16 file) dihapus sepenuhnya — teksnya sudah berada di kotak “Field Kontrak API” bawah tiap halaman (khusus `/dashboard/shell`, teks navigasinya ikut dipindah ke kotak bawah). Verifikasi ulang: 30/30 HTTP 200 dan grep `border-info` pada hasil render = 0 (chip status biru `bg-info-soft` yang merupakan UI asli, mis. badge status, tidak disentuh).
- Migrasi Vite (sesi ini): CDN Tailwind dihapus dari layout; `@vite` dipasang di `layouts.app`, `layouts.guest`, dan 3 halaman standalone. `docker compose exec -T laravel.test php artisan optimize:clear` + `view:clear`; `curl` ke 30/30 URL = **HTTP 200**, `cdn.tailwindcss.com` = 0, dan setiap halaman memuat asset Vite (`/@vite/client` saat dev / `/build/assets/` saat build). `npm run build` di Sail sukses (`public/build/manifest.json` terbit). `public/hot` **tidak boleh nyangkut** saat mode build — hapus `public/hot` jika ingin Laravel memakai manifest build (lihat audit UI global di bawah).
- `vendor/bin/pint --dirty --format agent` — `passed`.

## Fondasi & draft sebelumnya (tidak diubah sesi ini)

- ERD v3 schema + ORM sudah ter-commit; Stitch Batch 1–6 selesai (30/30).
- Draft API Batch 1 pada commit `f9fd327` tetap **ditunda**: `routes/api.php` masih default `GET /user`, `User` belum memakai `HasApiTokens`, belum ada seed data v3. Draft tersebut tidak dipakai oleh mockup hardcoded ini.


## Audit & hardening UI global (pasca-migrasi Vite)

Keluhan: halaman tampak tidak proporsional/menyempit/terpotong/bertumpuk di seluruh aplikasi (bukan hanya login). Investigasi difokuskan ke akar penyebab global.

**Akar penyebab yang ditemukan**
1. **`public/hot` nyangkut / mode dev-build tercampur** — saat `public/hot` ada, Laravel memuat aset dari Vite dev server (`localhost:5173`) dan mengabaikan `public/build`. Dev server yang masih jalan bisa menyajikan CSS lama setelah `vite.config.js`/`app.css` berubah. Ini penyebab paling langsung gejala “masih jelek” setelah build.
2. **Regresi styling form setelah lepas CDN** — CDN Tailwind lama memuat plugin `forms`; build Vite belum memuat `@tailwindcss/forms`, sehingga input/select/textarea jatuh ke gaya native yang tidak konsisten.
3. **Bentrok token Tailwind v4 `text-pos-total`** — `--color-pos-total` (namespace warna) menimpa utility tipografi `text-pos-total` (namespace text). Total POS kehilangan ukuran/line-height/weight.
4. **Default border color Tailwind v4 = `currentColor`** — berisiko border mengikuti warna teks. Ditambah 5 elemen nyata yang pakai `border` tanpa warna eksplisit (`layouts/guest`, `master/product-form`, `penjualan/pos` x2, `resep/services`).
5. **Tabel tanpa pembungkus overflow-x** di 8 halaman (`keuangan/journals`, `laporan/profit-loss`, `laporan/shift-report`, `master/customer-detail`, `master/import-products`, `penjualan/returns`, `resep/services`, `shift/modal`) — bisa mendorong layout melebar di viewport sempit.

**Perbaikan global yang diterapkan (tanpa ubah route/API/logic bisnis)**
- Stabilkan mode build: hapus `public/hot`, build ulang; halaman memuat `/build/assets/app-*.css` (manifest).
- `resources/css/app.css`: tambah `@plugin '@tailwindcss/forms'`; set default border/ring/divide ke token outline/primary-ring (`@theme inline`) + fallback `@layer base { *,::before,::after,::backdrop { border-color: var(--color-outline); } }`; hapus `--color-pos-total` yang bentrok; tambah safeguard global `html,body{overflow-x:hidden}`, media `max-width:100%`, `table{width:100%}`.
- 5 elemen `border` tanpa warna eksplisit diberi warna eksplisit (`border-white/25`, `border-controlled/30`).
- 8 tabel dibungkus `overflow-x-auto w-full`.
- `package.json`/`package-lock.json`: tambah devDependency `@tailwindcss/forms`.

**Validasi (otomatis, bukan visual browser)**
- `npm run build` (Sail) sukses; CSS hasil build memuat forms plugin, `text-pos-total` sebagai utility tipografi, dan varian responsif `sm/md/lg`.
- `php artisan view:clear` + `curl` 30/30 route = HTTP 200, semua memuat asset build `/build/assets/app-*.css`, tidak ada `localhost:5173` di HTML.
- `vendor/bin/pint --dirty --format agent` passed.

**Status (belum fix / masih buruk):** user melaporkan **setelah hardening ini masalah tampilan masih sama dan sangat buruk di seluruh halaman** (bukan hanya login). Artinya perbaikan global di atas **BELUM menyelesaikan** akar masalah yang dirasakan user. Jangan tandai isu layout global sebagai selesai.

### Akar penyebab utama ditemukan (audit lanjutan): bentrok `--spacing-*` vs skala container Tailwind v4

Penyebab sebenarnya layout menyempit di **seluruh aplikasi** (termasuk panel kiri guest `max-w-xl` 24px) adalah token spacing bernama mockup di `resources/css/app.css`. Di Tailwind v4, bila `--spacing-<nama>` terdefinisi, utility `max-w-<nama>` memakai variabel itu sebelum `--container-<nama>`. Terbukti di CSS hasil generate (dev/build sebelum fix):

- `.max-w-xl { max-width: var(--spacing-xl) }` → **24px** (seharusnya `var(--container-xl)` = 36rem)
- `.max-w-md` → 12px, `.max-w-sm` → 8px, `.max-w-xs` → 4px, `.max-w-2xl` → 32px

Di Tailwind v3 (CDN mockup) skala spacing dan max-width terpisah, jadi nama yang sama aman; di v4 keduanya berbagi namespace `--spacing-*` sehingga bentrok.

**Perbaikan permanen yang diterapkan:**
- `resources/css/app.css`: hapus token `--spacing-xs/sm/md/lg/xl/2xl/3xl`; definisikan eksplisit skala `--container-xs..3xl` (20rem–48rem) dengan komentar larangan token spacing bernama.
- Konversi mekanis 3.136 utility spacing bernama di 29 view Blade ke skala numerik v4 dengan nilai px identik (`xs->1, sm->2, md->3, lg->4, xl->6, 2xl->8, 3xl->12`; mis. `p-lg`/`gap-lg` → `p-4`/`gap-4` = 16px, `px-md` → `px-3` = 12px). `max-w-*`, `text-body-*`, `rounded-*` tidak disentuh. File `welcome.blade.php` (CSS inline bawaan) tidak diubah.
- `resources/views/layouts/guest.blade.php` (panel kiri): padding horizontal `lg` diperkecil (`px-10`, `xl:px-12`) agar lebar usable kolom kiri lebih besar; container konten `max-w-[560px]`; judul `lg:text-[40px] xl:text-[44px]`; batas lebar terpisah pada deskripsi/list dihapus (mengikuti container); teks fitur diberi `min-w-0 flex-1`.
- `@yield('content')`/`@stack('scripts')`, route, dan logic auth tidak diubah; login & pilih cabang tetap terpusat di kolom kanan dengan card yang sama.

**Validasi atas fix ini:**
- CSS dev & build (Sail): `.max-w-xs/sm/md/lg/xl/2xl` kini `var(--container-*)`, tidak ada lagi variabel `--spacing-<nama>`; `.p-4`/`.gap-3` tetap `calc(var(--spacing) * 4/3)`.
- `php artisan view:clear`; `curl` 30/30 route = HTTP 200, memuat Vite (dev saat ini), `cdn.tailwindcss.com` = 0; kotak “Field Kontrak API” pada `/login` & `/pilih-cabang` = 0.
- Sisa keterbatasan: verifikasi visual interaktif per viewport (1920/1366/1024/768/390/360) belum dilakukan dari sisi browser user — perlu hard refresh (`Ctrl+Shift+R`) saat `npm run dev` aktif dan konfirmasi user. Jangan tandai isu global selesai sebelum konfirmasi visual itu.
## Yang sengaja belum dikerjakan

1. **Wiring fungsional semua batch** (endpoint `/api`, Sanctum token, seed, Blade memanggil API) — tahap lanjutan per modul/tim.
2. **Test khusus fungsional** (isolasi tenant, permission `403`, dsb.).
3. **Self-host font/ikon** (opsional, bila butuh benar-benar offline) — aset Tailwind sudah lewat Vite; font Google/Material Symbols masih via CDN `<link>`.
4. **Logic bisnis Batch 2–6** — tahap terpisah per batch/tim.

## Langkah berikutnya (disarankan)

1. Review tampilan ke-30 URL terhadap `Mockup/*.html`; sesuaikan label/layout bila perlu (tetap hardcoded).
2. Commit perubahan mockup ini (`routes/web.php`, `resources/views/layouts|auth|admin|master|inventory|pembelian|penjualan|resep|keuangan|laporan|dashboard|shift/`, dokumen ini). Folder `Mockup/` tetap lokal (gitignored).
3. Putuskan urutan naik-fungsional per modul (mis. mulai dari POS + stok, atau dari Master & Produk) — saat itulah migrasi CDN → Vite dilakukan, sekali untuk semua halaman.
4. Untuk 9 halaman kelompok A pada bagian audit: pertahankan sebagai mockup referensi saja; jangan dibangun sebagai fitur v1 kecuali diputuskan menambah tabel/endpoint baru mengikuti peta ERD v3 §8.

## Status akhir saat dokumen ini diperbarui

- **Selesai:** ERD v3 schema + ORM, Stitch Batch 1–6 (30/30), referensi `Mockup/*.html` (lokal), dan **FE hardcoded Batch 1–6 di Laravel** — 30 halaman pada URL asli per grup modul mengikuti gambaran Mockup dengan field kontrak, tombol CTA/navbar rapi dan centered (termasuk Checkout POS dan `Tutup Shift`).
- **Dipakai sekarang:** Tailwind lewat **Vite/Tailwind v4** (`@vite`, `resources/css/app.css` `@theme`) — CDN Tailwind sudah dihapus; font/ikon masih via CDN `<link>`. Lihat bagian “Migrasi Tailwind CDN → Vite”.
- **Ditunda (bukan blocker mockup):** FE fungsional via API/DB, migrasi Vite, dan seluruh logic bisnis — dikerjakan kemudian per modul/tim.

## Perbaikan tombol produk/batch + highlight sidebar (setelah konfirmasi layout global fix)

- **`resources/views/master/products.blade.php` (`/master/produk`)**: tombol `Memuat`/`Kosong` tidak lagi `href` ke `dashboard.shell` (sebelumnya kliknya pindah halaman) — sekarang ketiganya (`Data`/`Memuat`/`Kosong`) adalah toggle state tabel yang sama (`href="#" onclick="return false;"` + `data-table-state`, `aria-pressed` ikut berubah, JS `preventDefault`). Tombol `Kolom` sekarang membuka panel pemilih kolom (checkbox per kolom Kode–Status; mencentang/menghapus centang menyembunyikan/menampilkan kolom tabel secara client-side; panel tertutup via klik luar/Escape). Tetap mockup hardcoded, tanpa API/DB.
- **`resources/views/inventory/batches.blade.php` (`/inventory/batch`)**: tab `Semua`/`Segera Kedaluwarsa`/`Kedaluwarsa`/`Stok Menipis` sekarang memfilter baris tabel secara client-side (berdasarkan `data-batch-status` dan `data-qty` < 100 untuk menipis; ada baris kosong “Tidak ada batch untuk filter ini.” bila hasil kosong) dengan state aktif `aria-pressed`. Markup drawer `Kartu Stok` (`#kartu-drawer` + `#close-kartu-btn`, dari `Mockup/stok-per-batch.html`) yang sebelumnya hilang saat konversi Blade ditambahkan kembali sebagai drawer tetap di kanan (`fixed`, buka/tutup via tombol + Escape, `aria-expanded`), berisi mutasi stok Sanmol batch S260412. Header kolom duplikat `status` (berisi kode rak) diganti `Rak`.
- **`resources/views/layouts/app.blade.php` (sidebar)**: menu aktif sekarang ditentukan per route (`request()->routeIs` per grup: dashboard*, penjualan*+shift.modal, pembelian*, inventory*, resep*, master*, keuangan*, laporan*, pengaturan/pengguna/log) dengan `aria-current="page"` — sebelumnya hanya Pengaturan yang hardcoded aktif. State aktif hijau `bg-primary-soft` + teks `text-on-primary-soft` + border kiri `border-primary` (pola mockup); item tidak aktif saat hover menjadi hijau-soft (`hover:bg-primary-soft hover:text-primary-dark`) dan saat ditekan (`active:bg-primary-dark active:text-surface`, hijau tua seperti gradient guest). Submenu Pengaturan hanya tampil saat grup Pengaturan aktif. `@yield('content')`/`@stack('scripts')`, route, dan logic tidak diubah.

**Validasi:** `view:clear` OK; curl 30/30 route HTTP 200 tanpa CDN; highlight sidebar benar per route (dicek via HTML render: master→Master Data, batch→Stok, penjualan→Penjualan, keuangan, laporan, shift/modal→Penjualan, dll.); `Memuat`/`Kosong` kini `href="#"`; drawer + tab filter + panel kolom ter-render; sintaks JS inline kedua halaman lolos `node --check` dan semua `getElementById` ada di markup; CSS dev & build (Sail `npm run build`) memuat `hover:bg-primary-soft`, `active:bg-primary-dark`, dll.; `pint` passed. Verifikasi visual interaktif di browser user tetap diperlukan (hard refresh `Ctrl+Shift+R`).

## Highlight sidebar diperkuat + dark mode

- **Highlight aktif lebih terlihat** (`resources/views/layouts/app.blade.php`): state aktif menu sidebar yang sebelumnya `bg-primary-soft` (#F0FDFA, hampir putih di atas sidebar putih) diganti gradient hijau solid `from-primary-dark to-primary-deep` + teks putih + border kiri `border-l-primary-deep` + shadow tipis (keluarga warna sama dengan panel guest). Hover item tidak aktif diperkuat dari `primary-soft` menjadi `bg-primary/10` + `hover:text-primary-dark` (dan `dark:hover:text-primary-ring` di mode gelap); tekanan tetap `active:bg-primary-dark`. Submenu Pengaturan aktif memakai `bg-primary/15`. Catatan: sidebar memang `hidden` di bawah `lg` (perilaku lama) — di HP/tablet kecil menu tidak tampil sama sekali; drawer menu mobile belum dikerjakan.
- **Dark mode berbasis token** (`resources/css/app.css`): karena utility warna mereferensikan `var(--color-*)`, mode gelap cukup dengan definisi-ulang variabel di `.dark` (`surface` #111827, `background` #0B1220, `neutral-900` #F8FAFC, `neutral-600` #CBD5E1, `outline` #334155, pasangan soft memakai nilai token `--color-dark-*` yang sudah ada: primary-soft #134E4A/on #99F6E4, success/warning/danger/info/controlled soft versi gelap, `on-primary` putih) + `color-scheme: dark`. Semua halaman berbasis token (layout app + guest + halaman mockup) ikut gelap tanpa mengubah markup per halaman; variant `dark:` Tailwind memakai `@custom-variant` yang sudah ada (`&:where(.dark, .dark *)`).
- **Toggle tema**: tombol ikon bulan/matahari di topbar layout app dan pojok kanan atas layout guest (`data-theme-toggle`); script inline di `<head>` kedua layout memasang class `dark` sebelum render (tersimpan di `localStorage` `sia-theme`, default mengikuti `prefers-color-scheme`) untuk menghindari FOUC; handler klik di `resources/js/app.js` (flip class, simpan pilihan, sync `aria-pressed`/`aria-label`).
- **Penyesuaian kontras dark**: teks di atas gradient hijau guest diganti eksplisit `text-white/*` (sebelumnya `text-surface`/`text-primary-soft/*` yang ikut berubah di mode gelap); ikon logo sidebar `text-white`; pill pada `penjualan/receipt-success` menjadi `text-white bg-slate-900/70` agar stabil di kedua mode. Halaman varian standalone (`dashboard/mobile`, `master/produk/gelap`, `master/produk/tablet`) tidak diubah — tidak ada toggle/init dark di sana.

**Validasi:** logika toggle dijalankan via stub DOM Node (klik flip class + tersimpan + aria benar + klik di luar tombol no-op); `node --check` app.js OK; build Sail memuat override `.dark`, `dark:hover:text-primary-ring`, `bg-primary/10`, `border-l-primary-deep`; curl 30/30 route HTTP 200 tanpa CDN dan toggle+script init ter-render di layout app & guest; `pint` passed. Verifikasi visual interaktif (terang/gelap) di browser user tetap diperlukan.

## Rollback point + perbaikan dark mode v2 (setelah laporan toggle mati & field tak terbaca)

**Titik rollback (dibuat sebelum perbaikan v2):**
- `dark-mode-v1` (`a60ee8a`) — snapshot persis kondisi dark mode v1 yang bermasalah.
- `pre-dark-mode` (`5e5ba33`) — baseline sebelum dark mode (sistem dark dicabut; highlight gradient sidebar dipertahankan karena diminta di pesan yang sama). Rollback: `git reset --hard pre-dark-mode`.

**Akar masalah v1:**
1. Tombol `light_mode` tidak mengembalikan mode terang: handler hanya ada di `resources/js/app.js` sebagai Vite module — module yang dieksekusi ulang (HMR) membuat listener klik ganda (sekali klik toggle dua kali = tampak tidak berubah), dan gagal total bila browser tidak menjangkau dev server `localhost:5173`.
2. Field tak terbaca di dark (mis. `/keuangan/hutang`): `@tailwindcss/forms` memberi `background-color:#fff` pada input/select/textarea tanpa class bg, sedangkan teks mewarisi token terang hasil flip `.dark` → putih di atas putih. Ditambah grafik SVG hutang/dashboard memakai fill teks hex gelap (`#0F172A`/`#475569`, `stroke #E2E8F0`) yang tidak berubah di dark, dan `text-primary-dark` (#0F766E, ±2:1 di permukaan gelap).

**Perbaikan v2:** handler toggle dipindah jadi script inline di `layouts/app` & `layouts/guest` (terdaftar sekali per load dari HTML, tidak bergantung Vite/HMR; `app.js` kembali placeholder); safeguard `@layer base` memaksa field gelap mengikuti token `surface/on-surface/outline` (termasuk `option`) di `.dark`; override `--color-primary-dark:#2DD4BF` khusus dark; gradient hijau (guest + sidebar aktif) memakai stop statis `dark:from-teal-700 dark:to-teal-900` agar teks putih kontras; input hutang ditambah `bg-surface text-on-surface`; fill/stroke grafik SVG hutang & dashboard owner diganti utility token (`fill-neutral-900/600`, `stroke-outline`).

**Validasi:** script toggle asli dari HTML render hutang diuji via stub DOM (klik bulan → dark + tersimpan; klik matahari → terang; berulang benar, tepat satu registrasi); `npm run build` memuat safeguard `.dark input/select`, override primary-dark, `fill-*`/`stroke-outline`, `dark:from-teal-700`; rasio kontras terhitung: neutral-900 16,96:1, neutral-600 11,95:1, primary-dark gelap 9,53:1, putih di teal-700 5,47:1 (semua di atas permukaan dark); 30/30 route HTTP 200 tanpa CDN; `pint` passed. Verifikasi visual di browser user tetap diperlukan; bila hasil v2 masih buruk, rollback ke tag `pre-dark-mode`.

## Ringkasan perbaikan hingga saat ini (update terakhir)

Seluruh perbaikan FE mockup sejak Batch 1–6 sampai dark mode v2, urut waktu:

1. **Mockup Blade Batch 1–6** — 30 halaman hardcoded pada URL asli per modul (`routes/web.php`), dikelompokkan per folder modul, mengikuti `Mockup/*.html` + field `api_contract_v1.md`. Tanpa DB/API/logic bisnis.
2. **Kerapian & kontrak API** — tombol/CTA rapi & centered; tab self-route dinetralkan (tidak reload); anotasi kontrak dirapikan; audit halaman vs kontrak v1/ERD v3 ditulis (9 halaman di luar Tahap 1 = referensi saja).
3. **Migrasi Tailwind CDN → Vite** — Tailwind v4 via `@vite` + `resources/css/app.css` (`@theme`); CDN Tailwind dihapus dari semua view (font/ikon masih `<link>`). Jangan campur mode dev (`public/hot`) dan build (`public/build`).
4. **Akar masalah layout menyempit global (1280px+)**: token `--spacing-xs..3xl` bentrok skala container Tailwind v4 → `max-w-xl` jadi 24px. Diperbaiki: token dihapus, skala `--container-*` eksplisit, 3.136 utility spacing bernama dikonversi ke numerik v4 (nilai px sama).
5. **Guest/login dibenahi setelah spacing fix**: kotak “Field Kontrak API” dipindah ke komentar Blade (tidak tampil ke user), layout guest 50:50 responsif.
6. **Tombol produk/batch + sidebar**: `/master/produk` Data/Memuat/Kosong kini toggle state tabel (sebelumnya Memuat/Kosong menavigasi ke dashboard), tombol Kolom membuka panel pemilih kolom; `/inventory/batch` tab Semua/Segera Kedaluwarsa/Kedaluwarsa/Stok Menipis memfilter baris, drawer Kartu Stok dipulihkan dari mockup; highlight sidebar aktif per route.
7. **Highlight diperkuat + dark mode v1** — menu aktif menjadi gradient hijau solid; dark mode berbasis token ditambahkan. V1 bermasalah: handler toggle di `app.js` (module Vite/HMR, bisa dobel & tidak terjangkau dari perangkat lain) dan field tak terbaca (`@tailwindcss/forms` memberi background `#fff`).
8. **Dark mode v2 (terkini)** — handler toggle dipindah ke script inline layout (satu registrasi, tidak bergantung Vite/HMR); safeguard field gelap di `@layer base`; `--color-primary-dark` diterangkan khusus dark; gradient memakai stop statis `dark:from-teal-700/900`; grafik SVG hutang/dashboard memakai fill/stroke token. Toggle ada di topbar aplikasi & pojok kanan atas guest, pilihan tersimpan (`localStorage`), default mengikuti OS. Kontras terverifikasi terhitung (teks ≥7,5:1, putih di teal-700 5,47:1).

**Status git (branch `staging`, remote `origin`):**

| Commit | Tag | Keterangan |
|---|---|---|
| `d70c8d2` | `pre-dark-mode` | Baseline sebelum dark mode — **titik rollback aman** (satu-satunya tag yang dipertahankan) |
| `bf03618` | — (tip `staging`) | Dark mode v2 (perbaikan terkini; yang di-push ke GitHub) |

- Kedua commit di atas **sudah ter-commit lokal, belum di-push** (`staging` ahead 2 dari `origin/staging`). Atas permintaan, riwayat sudah dibersihkan: commit dark mode v1 **dihapus dari branch** (tree baseline & v2 identik dengan sebelumnya, hanya hash berubah); tag `dark-mode-v1` dan `dark-mode-v2` dihapus — yang tersisa hanya `pre-dark-mode`.
- Push manual: `git push origin staging`. Tag `pre-dark-mode` hanya lokal (tidak ikut push biasa); bila ingin titik rollback juga ada di GitHub: `git push origin pre-dark-mode`.
- Rollback ke sebelum dark mode: `git checkout pre-dark-mode` (lihat saja) atau `git reset --hard pre-dark-mode` (pindah branch ke sana).
- Section ringkasan ini sengaja ditulis **belum di-add/commit** agar bisa di-add & di-push manual bersama commit berikutnya.
- Verifikasi terakhir: 30/30 route HTTP 200 tanpa CDN Tailwind; build Vite sukses; `pint` passed. Verifikasi visual interaktif terang/gelap di browser pengguna tetap langkah konfirmasi terakhir.

## Perbaikan lanjutan: kasir (spacing + total dark) & sorot baris produk

1. **Kasir — placeholder terlalu mepet ikon barcode**: ikon `qr_code_scanner` 20px di `left-3` berakhir di 32px, sedangkan input memakai `pl-8` (32px) sehingga teks mulai tepat di tepi ikon (jarak 0). Diubah ke `pl-12` (48px, jarak 16px dari tepi ikon).
2. **Kasir — nominal total tak terbaca di dark mode**: span total memakai `text-primary-deep` (#115E59) di atas `bg-primary-soft` yang di `.dark` menjadi #134E4A — hijau gelap di atas hijau gelap. Token `--color-primary-deep` sengaja tidak di-override di `.dark` (dipakai stop gradient `active:` pada sidebar/tombol), jadi fix dilakukan di level elemen: ditambah `dark:text-on-primary-soft` (#99F6E4 di atas #134E4A, kontras ±7,5:1). Light mode tidak berubah.
3. **Master produk — baris tercentang selalu hijau walau checkbox dimainkan**: baris Sanmol & Codipront membawa class `bg-primary-soft/50` hardcode dan tidak ada JS yang menyinkronkan checkbox baris ke class baris. Kini checkbox baris diberi class `row-select` + JS `change` menyinkronkan sorot baris (tercentang = `bg-primary-soft/50 hover:bg-primary-soft`, tidak tercentang = polos `hover:bg-background`), checkbox header (`products-select-all`) mencentang/melepas semua baris, dan teks bulk bar (`#bulk-count`) mengikuti jumlah tercentang. Keadaan awal tetap: Sanmol & Codipront tercentang + hijau, baris lain polos.

**Validasi:** script render `/master/produk` diuji via stub DOM (uncheck Sanmol → sorot hilang & hitungan 1; check Alprazolam → sorot muncul; select-all → 4 terpilih; unselect → semua polos); `npm run build` memuat `dark:text-on-primary-soft`, `pl-12`, `bg-primary-soft/50`, `hover:bg-primary-soft`; kedua halaman HTTP 200; `pint` passed. Perubahan file: `resources/views/penjualan/pos.blade.php`, `resources/views/master/products.blade.php` (+ section ini, belum ter-commit).

## Audit semua halaman: pola kasir/produk diterapkan menyeluruh

Audit statis seluruh `resources/views` (di luar `welcome.blade.php` bawaan Laravel) untuk tiga pola, lalu perbaikan diterapkan di semua titik yang ditemukan:

1. **Input berikon — teks terlalu mepet ikon**: ikon 18px di `left-3` berakhir di 30px; input terkait memakai `pl-8` (32px, gap 2px) di topbar aplikasi (`layouts/app`), pencarian Data Obat, varian tablet (2 input) & dark (2 input); `pl-10` (gap 10px) di 3 input login. Semua dinaikkan ke `pl-11` (44px, gap 14px); kasir tetap `pl-12` (gap 16px untuk ikon 20px).
2. **Teks/grafik tidak flip di dark mode**: (a) grafik `dashboard/owner-mobile` — `stroke="#E2E8F0"` ×3 → `stroke-outline`, `fill="#F0FDFA"` → `fill-primary-soft` (sebelumnya area grafik hampir putih di dark mode); (b) `text-neutral-500` (palette default, statis ±3,74:1 di dark) → `text-neutral-600` token project yang flip (±11,95:1) di `admin/users`, `admin/activity-logs`, `auth/branches`; (c) asterisk wajib `text-danger` (3,67:1 di surface dark) → ditambah `dark:text-on-danger-soft` (12,26:1) di login, product-form, purchase-orders, returns, shift/modal. Light mode tidak berubah pada ketiganya. Kombinasi `bg-*-soft` + teks non-flip lain: tidak ditemukan lagi (audit element-level 0 hit setelah perbaikan kasir sebelumnya).
3. **Sorot baris mengikuti checkbox** (pola yang sama dengan `/master/produk`, opacity mengikuti markup asli tiap halaman): `inventory/defecta` (/50, +script baru), `keuangan/piutang` (/40, +script baru; header select-all kini tersinkron dari state baris saat load), `keuangan/hutang` (/40, disisipkan ke IIFE tab yang ada), `penjualan/retur` (/40, tanpa checkbox header), `master/produk/tablet` (/50, standalone), `master/produk/gelap` (`bg-dark-primary-soft/40`). Checkbox header pada tiap halaman kini berfungsi memilih/melepas semua baris, dan statusnya mengikuti centangan baris. Di `master/produk` lama ditambah sinkronisasi yang sama pada header. Sengaja tidak diterapkan di: matriks permission `admin/users`, radio/checkbox form `master/product-form` & `admin/settings` (kontrol itu sendiri datanya), serta baris sorot tanpa checkbox di `keuangan/journals` (baris expanded) & `admin/activity-logs` (aktivitas terbaru) — bukan pola seleksi baris.

**Validasi:** audit ulang pola 1 gap ≥14px semua & pola 2a 0 hit; script `row-select` terekstrak dari 7 halaman render — `node --check` OK semua; uji stub DOM snippet defecta & dark (toggle per baris, select-all, header sync) + ulangan uji produk desktop — semua benar; `npm run build` memuat `pl-11`, `dark:text-on-danger-soft`, `fill-primary-soft`, `stroke-outline`, `bg-primary-soft/40|/50`, `bg-dark-primary-soft/40`; 30/30 route HTTP 200 tanpa CDN; `pint` passed.

## Status terkini + perbaikan responsif mobile/viewport kecil

**Status saat ini (sebelum push lanjutan ke staging):**

- **Tailwind CDN → Vite** selesai (`@vite` + token `@theme` di `resources/css/app.css`, tanpa CDN Tailwind di view). Mode aset tidak dicampur: dev = `public/hot` / `npm run dev`, build = `public/build` / `npm run build`.
- **Dark mode v2** aktif dan dapat dipakai (toggle topbar app + guest, tersimpan di `localStorage`, default ikut OS). Keterbacaan field/form/grafik pada titik yang dilaporkan sudah diperbaiki pada section-section di atas, tetapi **belum 100%** — masih perlu audit visual menyeluruh.
- Perbaikan lanjutan kasir/produk dan audit pola yang sama di semua halaman sudah didokumentasikan pada dua section sebelumnya.

**Isu fatal yang diperbaiki di section ini: responsivitas di HP / viewport kecil.** Sebelumnya tampilan rapi di laptop/PC tetapi berantakan di layar kecil. Akar masalah hasil audit statis seluruh view:

1. `layouts/app.blade.php`: sidebar memakai `hidden lg:flex` tanpa tombol/drawer navigasi mobile — di HP menu sama sekali tidak bisa diakses (padahal 28 halaman memakai layout ini).
2. Search topbar memakai `min-w-[220px]` (`layouts/app`) sehingga memaksa overflow horizontal di layar ~320–390px; padding shell `px-6`/`p-6` juga belum di-tune untuk mobile.
3. Sejumlah kontrol pencarian memakai lebar tetap (`w-64`/`w-56` tanpa breakpoint) dan beberapa grid dibiarkan multi-kolom di layar sempit; dua tabel tidak memiliki wrapper `overflow-x-auto`.
4. Guest: daftar fitur branding tampil penuh di HP sehingga form login jauh di bawah.

**Perbaikan yang diterapkan:**

1. **Layout aplikasi (`layouts/app.blade.php`)** — sidebar yang sama kini menjadi **drawer off-canvas di `<lg`**: `fixed inset-y-0 left-0 z-40 w-64 max-w-[85vw] -translate-x-full transition-transform lg:static lg:w-60 lg:translate-x-0` (markup/nav/state aktif tidak diduplikasi), ditambah tombol hamburger `#mobile-nav-toggle` (`lg:hidden`, `aria-expanded`/`aria-controls`/`aria-label` dinamis), backdrop `#mobile-nav-backdrop` (`bg-slate-900/50`), dan script inline penutup di akhir layout: buka/tutup via hamburger, backdrop, klik tautan menu, tombol Esc, kunci scroll body saat terbuka, dan otomatis menutup saat viewport mencapai `lg`. Desktop tidak berubah.
2. **Topbar & shell** — search `min-w-[220px]` → `min-w-0`; header `px-6` → `px-4 sm:px-6` dan gap cluster kanan `gap-4` → `gap-2 sm:gap-4`; konten utama `p-6` → `p-4 sm:p-6`.
3. **Kartu konten global** — semua `rounded-md p-6`/`rounded-lg p-6` di view (30 titik) → `p-4 sm:p-6` (desktop identik, mobile lebih lapang).
4. **Guest (`layouts/guest`)** — daftar fitur branding `hidden sm:flex` agar di HP form langsung terjangkau; desain desktop tidak berubah.
5. **Lebar kontrol pencarian** — container `w-64`/`w-56` → `w-full sm:w-64`/`w-full sm:w-56` di `/master/produk`, varian tablet, dan varian dark.
6. **Grid yang terjepit di mobile kini stack dulu** (`grid-cols-1 sm:grid-cols-N`): stepper import produk (3), stok+pajak form produk (2), dua grid form resep (2), pelanggan/tingkat harga di kasir (2), dan box detail user_id/logged_at di log aktivitas (2).
7. **Tabel** — wrapper tabel Kartu Stok (drawer batch) menjadi `overflow-x-auto overflow-y-auto`, dan tabel Harga Jual di form produk dibungkus `overflow-x-auto`.
8. **Varian standalone dark** — sidebar `hidden lg:flex` (sebelumnya `w-60` selalu tampil dan menyempitkan konten di HP; navigasi tetap tersedia lewat mockup nav di atas halaman) dan main `p-4 sm:p-6`.

**Sengaja tidak diubah (by design, bukan kelupaan):** kanvas `dashboard/owner-mobile` (max-w 390px, kartu KPI `min-w` di dalam row `overflow-x-auto snap`, bottom nav 5 kolom); sidebar ikon 64px varian tablet (nav tetap terlihat di semua ukuran); grid metode pembayaran & nominal cepat kasir serta tombol aksi struk (label pendek, muat di 320px); grid old/new values log aktivitas (nilai pendek); drawer `w-96` yang sudah dibatasi `max-w-[92vw]`/`calc(100vw-…)`; kartu login/pilih cabang `p-6 sm:p-8` di dalam guest `px-4`.

**Validasi:** script drawer asli dari HTML render diuji via stub DOM (awal tertutup → klik hamburger terbuka + backdrop tampil + `aria-expanded=true` + body terkunci → klik lagi tertutup; Esc menutup; klik tautan menu menutup; resize `<lg` tetap terbuka, resize `>=lg` menutup & scroll pulih) — semua benar; audit ulang: lebar tetap tak berbreakpoint 0 hit, tabel tanpa wrapper scroll 0 hit, `min-w` tetap hanya tersisa row snap `owner-mobile`; `npm run build` memuat `-translate-x-full`, `lg:translate-x-0`, `lg:hidden`, `max-w-[85vw]`, `sm:p-6`, `sm:grid-cols-3`, `sm:w-64`; 30/30 route HTTP 200 tanpa CDN; `pint` passed. Verifikasi visual di perangkat/browser pengguna (360/390/768/1024/1280, terang & gelap) tetap langkah konfirmasi terakhir.

**Catatan git:** perubahan section ini (layout/guest + halaman terkait + file ini) masih **belum ter-commit** — silakan add/commit lalu push manual ke `staging` seperti biasa.

## Perbaikan tombol layout utama: tutup/buka sidebar, dropdown notifikasi, logo ke dashboard

Di `resources/views/layouts/app.blade.php` (layout semua halaman aplikasi):

1. **Tombol `dock_to_right` kini berfungsi** — sebelumnya hanya `<span>` dekoratif. Sekarang `<button id="sidebar-collapse-btn">` (`aria-expanded`, `aria-controls="app-sidebar"`): di desktop klik menutup sidebar (`lg:hidden`, konten melebar penuh), dibuka lagi lewat tombol menu di topbar; di mobile klik menutup drawer. Tombol hamburger topbar kini selalu tampil (sebelumnya `lg:hidden` khusus mobile) agar sidebar desktop bisa dibuka kembali setelah ditutup.
2. **Lonceng notifikasi kini berfungsi** — sebelumnya `<a href="#">` mati. Sekarang `<button id="notif-toggle">` dengan badge `3` membuka panel `#notif-panel` (3 notifikasi dummy: stok menipis Codipront, hutang FK-KF-801 jatuh tempo, resep menunggu) yang menutup via klik luar/Esc; tombol “Tandai semua dibaca” (`#notif-mark-read`) menghilangkan badge + chip “3 baru” dan mengubah label aria menjadi “Notifikasi”. Panel dibatasi `max-w-[calc(100vw-2rem)]` agar tidak overflow di HP.
3. **Logo + nama situs kini tautan** — ikon `local_pharmacy` dan teks “SIA Apotek” di header sidebar dibungkus `<a href="{{ route('dashboard') }}">` dengan fokus ring yang terlihat, sehingga klik kembali ke `/dashboard`.
4. **Script layout dipadukan** menjadi satu script inline di akhir layout bersama handler drawer mobile dari section responsif sebelumnya (toggle sidebar desktop/mobile, backdrop, Esc, resize, dropdown notif) — tetap satu registrasi per load, tidak bergantung module Vite/HMR.

**Validasi:** script asli dari HTML render `/penjualan/kasir` diuji via stub DOM — desktop: dock menutup (`lg:hidden` + `aria-expanded=false`), hamburger membuka/menutup kembali; mobile: hamburger membuka drawer (+backdrop tampil, body terkunci), dock/Esc/klik tautan menu menutup; notifikasi: klik lonceng membuka, klik dalam panel tidak menutup, klik luar/Esc menutup, “Tandai semua dibaca” menghilangkan badge+chip. `npm run build` memuat `max-width:calc(100vw - 2rem)`; 30/30 route HTTP 200; `pint` passed. Catatan: tombol lonceng/logo pada halaman varian standalone (`master/products-tablet`, `master/products-dark`, `dashboard/owner-mobile`) tidak diubah di ronde ini.

## CSRF pada semua form FE (persiapan backend)

Seluruh `<form>` yang ada di view kini memasang `@csrf` sebagai baris pertama di dalam form (9 form di 5 file): `auth/login` (1), `admin/users` drawer Tambah Pengguna (1), `admin/settings` (5: identitas tenant, pajak, stok/harga, struk, metode pembayaran), `admin/activity-logs` filter (1), dan `shift/modal` Buka Shift (1). Token ter-render sebagai `<input type="hidden" name="_token">`, sehingga tidak mengubah styling, gap flex/grid, maupun responsivitas. `git diff` ronde ini murni 9 baris tambahan (0 baris dihapus/diubah): atribut `class` dan breakpoint responsif utuh, dan `onsubmit="return false;"` sengaja **dipertahankan** pada semua form agar perilaku mockup tidak berubah (tautan navigasi seperti tombol Masuk di login tetap berpindah halaman; tab Pengaturan/Pengguna tetap bisa berganti panel). `method`/`action` juga belum ditambah — itu disiapkan bersamaan saat backend dikerjakan dan `onsubmit` diganti.

**Validasi:** kelima halaman ter-render HTTP 200 dengan jumlah token `_token` sama dengan jumlah form per halaman (login 1/1, pengguna-dan-peran 1/1, pengaturan 5/5, log-aktivitas 1/1, shift/modal 1/1) dan `onsubmit="return false;"` tetap terpasang; rute tujuan mockup (`pilih-cabang`, `dashboard`) tetap 200; `pint` passed.

## ID, name, dan placeholder `{tabel}.{kolom}` pada semua field

Persiapan backend: seluruh field (`input`/`select`/`textarea`, **222 field di 25 file view**) kini memiliki identitas terpetakan ke asal tabel/kolomnya (acuan `erd_sia_v3.md`/`api_contract_v1.md`; tabel di luar v1 dipetakan ke tabel rencana aditifnya, mis. `purchase_orders.*`, `sale_returns.*`, `shifts.*`, `journals.*`, `receivable_payments.*`, field UI murni ke `ui.*`, dan yang benar-benar non-v1 ke `non_v1.*`).

- **Tailwind dipertahankan persis**: tidak ada atribut `class` yang berubah (terverifikasi multiset class per file identik dengan sebelum ronde ini) sehingga layout/responsif tidak berubah; 9 form tetap `@csrf` + `onsubmit="return false;"`.
- **`id`** berformat `{tabel}--{kolom}` (kolom berulang diberi akhiran `--r1`, `--r2`, …; unik per halaman). ID yang sudah dirujuk JS dipertahankan apa adanya agar interaksi mockup tidak rusak: `login-password`, `defecta-select-all`, `payables-select-all`, `receivables-select-all`, `products-select-all`, `products-dark-select-all`, `tablet-select-all`, `golongan-select`, `kas-fisik-input`, serta `tenant_code`/`email` yang dirujuk `label for`.
- **`name`** = nama kolom (yang sudah ada dipertahankan, mis. `receipt.header`, `def_jual`/`def_beli`, `tenant_code`), diisi bila sebelumnya kosong.
- **Penanda asal tabel**: `input`/`textarea` mendapat `placeholder="{tabel}.{kolom}"` (mis. `placeholder="purchases.supplier_invoice_number"`, `placeholder="users.email"`); `select`/`checkbox`/`radio` mendapat `title="{tabel}.{kolom}"` karena tidak menampilkan placeholder; input `hidden` mendapat `data-field="{tabel}.{kolom}"`. Pada field yang sudah terisi `value` mockup, placeholder tidak terlihat sehingga tampilan tidak berubah.

**Validasi:** audit seluruh view — setiap field punya `id` + `name` + penanda `{tabel}.{kolom}`, tidak ada id field duplikat per halaman, multiset `class` identik sebelum/sesudah (style/responsif utuh), 9 form tetap `@csrf` dengan token ter-render sama dengan jumlah form per halaman; 30/30 route HTTP 200; `pint` passed.

## Placeholder dikembalikan; pemetaan dipindah ke tabel bawah Field Kontrak API

Revisi atas cara penandaan ronde sebelumnya: **placeholder (dan `title` pada select/checkbox/radio) seluruh field dikembalikan persis seperti sebelum ronde field** — terverifikasi daftar placeholder/title per field identik dengan HEAD, dan `class` pada semua tag field juga tidak berubah. Atribut `id`/`name` hasil ronde sebelumnya dipertahankan sebagai persiapan backend; `data-field` pada hidden input dilepas.

Sebaliknya, asal `tabel.kolom` kini ditulis di **kotak “Field Kontrak API” bawah** tiap halaman sebagai tabel pemetaan tiga kolom: _Nilai / tampilan di form | Field | Asal tabel.kolom_. Contoh di `/pembelian/faktur`: `Amoxsan 500mg | product_name | products.name`, `Box | product_unit_id | purchase_items.product_unit_id`, `10 | qty | purchase_items.qty`, `B261109 | batch_number | purchase_items.batch_number`, `125.000 | unit_price | purchase_items.unit_price` (nama kolom batch diluruskan menjadi `batch_number` sesuai kontrak; field berulang diringkas satu baris per field unik memakai contoh baris pertama). Tabel serupa dipasang di 27 halaman; `dashboard/shell` hanya diberi catatan “tidak ada field form” karena halaman indeks; halaman tanpa input (`master/customer-detail`, `master/import-products`, `penjualan/receipt-success`, `laporan/shift-report`) dipetakan dari nilai tampilannya. **Login dikecualikan**: tidak ada tabel bawah baru di guest (kontraknya tetap komentar Blade) dan placeholder login kembali ke teks aslinya (`Contoh: apt-sehat`, `nama@apotek.com`, `Masukkan kata sandi`).

**Validasi:** placeholder/title/class per field identik HEAD dan 9 form tetap `@csrf` + `onsubmit="return false;"`; tabel pemetaan ter-render (mis. faktur memuat `purchase_items.batch_number`) dan login tidak memuat tabel bawah; 30/30 route HTTP 200; `pint` passed.
