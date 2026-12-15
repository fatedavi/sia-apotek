# Rencana penyelarasan mockup Stitch dengan `api_contract_v1.md`

Sumber kebenaran: `api_contract_v1.md`. Tool: Stitch MCP (`get_project`, `get_screen`, `download_file`, `edit_screens`).

Project Stitch: `projects/4286821628953402301` — **SIA Apotek Management Shell**.

## Keputusan

- Screen tanpa endpoint v1 **tetap ada**, diberi badge: **“Di luar API v1 — tidak memiliki endpoint di `api_contract_v1.md`”**.
- Scope: **semua 30 screen** dari `list_screens`, termasuk Application Shell dan varian mobile/dark/tablet.
- `api_contract_v1.md` tidak diubah. Jika mockup membutuhkan field yang tidak ada di kontrak, field itu ditandai di luar v1, bukan dianggap valid.
- Nama field teknis, enum/status, dan format nilai mengikuti kontrak persis.

## Aturan verifikasi field

1. Prompt edit menyebut nama field persis dari endpoint/skema kontrak.
2. Field wajib (`**field**` di kontrak) ditandai dengan `*`.
3. Status/enum tidak diganti: `pending|posted|void`, `draft|counting|approved|canceled`, `open|dispensed|canceled`, `available|quarantine|disposed`.
4. Contoh nilai memakai format kontrak: `"270000.00"`, `"15.0000"`, `2026-12-15`, `2026-12-15T10:00:00+07:00`. Tampilan Rupiah boleh tetap, caption teknis memakai format kontrak.
5. Setiap batch selesai, baca ulang HTML via `get_screen` + `download_file`, cek field yang harus ada dan field lama yang harus hilang/berbadge.
6. Jika mismatch, screen diedit ulang sebelum lanjut batch berikutnya.

## Pembagian batch

| Batch | Fokus | Screen | Jumlah | Status |
|---|---|---|---:|---|
| 1 | Auth & Platform | Masuk; Pilih Cabang; Pengguna dan Peran; Pengaturan; Log Aktivitas | 5 | Selesai |
| 2 | Master & Produk | Data Obat; Tambah Obat; Detail Pelanggan; Import Data Obat Excel; Defecta; Purchase Order | 6 | Selesai |
| 3 | Stok & Pembelian | Pembelian & Penerimaan Faktur; Stok per Batch & Kartu Stok; Stok Opname; Pembayaran Hutang | 4 | Selesai |
| 4 | Penjualan, Resep & Struk | Kasir (POS); Pembayaran Berhasil & Struk; Pelayanan Resep; Retur Penjualan | 4 | Selesai |
| 5 | Dashboard & Laporan | Dashboard Pemilik; Dashboard Pemilik (Mobile); Piutang; Jurnal Umum; Laporan Laba Rugi | 5 | Selesai |
| 6 | Shell, Shift & Varian | Application Shell; Modal Buka/Tutup Shift; Laporan Pergantian Shift; Super Admin; Data Obat Dark Mode; Data Obat Tablet | 6 | Selesai |

Total: 30 screen.

## Urutan eksekusi baru

1. Selesaikan seluruh perbaikan di **Stitch** (Batch 1–6 selesai; 30/30 screen terverifikasi).
2. Verifikasi tiap batch lewat `get_screen` + `download_file`.
3. Setelah semua mockup final, baru implementasi ke **Laravel**: endpoint di `routes/api.php`, `routes/web.php` hanya untuk halaman Blade, frontend Blade polos.
4. `api_contract_v1.md` tetap sumber kebenaran untuk field/endpoint; Stitch menjadi sumber kebenaran untuk tampilan.

---

## Checklist field per batch

### Batch 1 — Auth & Platform

- `POST /auth/login`: `tenant_code`, `email`, `password`, `device_name`.
- Konteks cabang: `X-Branch-Id`; `Branch`: `code`, `name`, `address`, `license_number`, `pharmacist_in_charge_id`, `is_main`.
- `UserInput`: `branch_id`, `role_id`, `pharmacist_id`, `name`, `email`, `is_active`, `password`.
- `RoleInput`: `name`, `permission_ids`; `Permission.name` = `modul.aksi`.
- `PUT /tenant`: `name`, `npwp`, `is_pkp`, `vat_rate_pct`.
- `GET/PUT /settings`: `costing_method`, `sales.block_below_cost`, `stock.expiry_alert_days`, `receipt.header`, `receipt.footer`, `receipt.paper_width`.
- `GET /activity-logs`: `user_id`, `event`, `subject_type`, `subject_id`, `from`, `to`; respons `logged_at`, `old_values`, `new_values`.

### Batch 2 — Master & Produk

- `GET /products`: `q`, `product_category_id`, `product_group_id`, `is_active`, `below_min`.
- `ProductInput`: `code`, `name`, `generic_name`, `product_category_id`, `product_group_id`, `base_unit_id`, `product_type`, `rack_location`, `min_stock_base`, `is_taxable`, `is_active`.
- `ProductUnit`: `unit_id`, `conversion_to_base`, `barcode`, `is_default_sale`, `is_default_purchase`; `prices[]`: `price_level_id`, `price`.
- `PUT /product-units/{id}/prices`: `prices[]`.
- `Customer`: `code`, `name`, `price_level_id`, `phone`, `birth_date`, `allergy_notes`; riwayat `GET /sales?customer_id`.

### Batch 3 — Stok & Pembelian

- `PurchaseInput`: `supplier_id`, `warehouse_id`, `supplier_invoice_number`, `invoice_date`, `received_date`, `due_date`, `discount_amount`.
- `items[]`: `product_unit_id`, `qty`, `batch_number`, `expiry_date`, `unit_price`, `discount_pct`.
- Status pembelian `pending|posted|void`; `payment_status` `unpaid|partial|paid`; aksi `post`, `void` + `reason`.
- `GET /stock/batches`: `product_id`, `warehouse_id`, `status`, `expiring_within_days`, `expired`, `include_empty`.
- `GET /stock/card`: `product_id`, `warehouse_id`, `stock_batch_id`, `from`, `to`, `movement_type`; kolom `qty_change`, `balance_after`, `ref`.
- `StockOpnameInput`: `warehouse_id`, `opname_date`, `product_ids`; item `stock_batch_id`, `qty_physical`; status `draft|counting|approved|canceled`.
- `SupplierPaymentInput`: `payment_date`, `supplier_id`, `purchase_id`, `payment_method_id`, `amount`.
- `PayableRow`: `purchase_id`, `number`, `supplier_id`, `total_amount`, `paid_amount`, `outstanding_amount`, `days_overdue`, filter `overdue`.

### Batch 4 — Penjualan, Resep & Struk

- `GET /products/lookup`: `q`, `barcode`, `price_level_id`, `warehouse_id`, `limit`; respons `stock_available_base`, `nearest_expiry_date`, `matched_product_unit_id`.
- `SaleInput`/`SaleCheckoutInput`: `sale_type`, `customer_id`, `prescription_id`, `price_level_id`, `warehouse_id`, `discount_amount`, `service_amount`.
- `items[]`: `product_unit_id`, `qty`, `unit_price`, `discount_amount` — tanpa `stock_batch_id`.
- `payments[]`: `payment_method_id`, `amount`, `reference_number`.
- `Sale`: `status`, `rounding_amount`, `change_amount`, `payment_status`, `cogs_amount`.
- `Receipt`: `sale`, `branch`, `pharmacist_name`, `receipt_settings`.
- `PrescriptionInput`: `prescription_number`, `prescription_date`, `doctor_id`, `customer_id`, `pharmacist_id`, `source`; status `open|dispensed|canceled`.
- Void memakai `reason`.

### Batch 5 — Dashboard & Laporan

- `GET /reports/top-selling-products`: `from`, `to`, `limit`, `order_by`, `product_category_id`.
- `GET /reports/slow-moving-products`: `from`, `to`, `max_qty_sold`, `product_category_id`.
- `GET /reports/expiring-batches`: `within_days`, `include_expired`, `warehouse_id`.
- `GET /reports/below-cost-sales`: `from`, `to`.
- Metrik di luar endpoint tersebut diberi badge di luar v1.

### Batch 6 — Shell, Shift & Varian

- Navigasi mengikuti seksi kontrak: Auth, Platform, Master Data, Produk dan Harga, Stok, Pembelian, Penjualan, Resep, Laporan.
- Semua screen tanpa endpoint diberi badge “Di luar API v1”.
- Varian dark mode/tablet/mobile mewarisi field dan badge yang sama.

## Status eksekusi

- Batch 1: selesai — 5 screen diedit dan diverifikasi.
- Batch 2: selesai — Data Obat, Tambah Obat, Detail Pelanggan, Import Excel, Defecta, Purchase Order.
- Batch 3: selesai — Pembelian, Stok per Batch & Kartu Stok, Stok Opname, Pembayaran Hutang.
- Batch 4: selesai — Kasir (POS), Pembayaran Berhasil & Struk, Pelayanan Resep, Retur Penjualan.
- Batch 5: selesai — Dashboard desktop, Dashboard mobile, Piutang, Jurnal Umum, Laporan Laba Rugi.
- Batch 6: selesai — Application Shell, Shift modal, Laporan Pergantian Shift, Super Admin, Data Obat Dark Mode, Data Obat Tablet.
- **Total: 30/30 screen selesai diverifikasi.**

Catatan eksekusi: `edit_screens` mengembalikan `Precondition check failed`, sehingga semua edit dilakukan lewat `update_screen` dengan HTML yang dimodifikasi langsung. Verifikasi akhir: semua field wajib ditemukan di HTML, semua token lama yang dilarang hilang, dan struktur HTML tetap valid. Laravel (`resources/views`, `routes/api.php`, `routes/web.php`) belum disentuh—sesuai urutan baru, Stitch diselesaikan lebih dulu.
