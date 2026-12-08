# SYSTEM DESIGN — Sistem Perdagangan Kopi Berbasis Harga Acuan Global

Dokumen perancangan (Phase 2). Sumber kebenaran: implementasi aktual base project (lihat `AGENTS.md`).
Status: **RANCANGAN — menunggu persetujuan sebelum implementasi.**

---

## 1. System Architecture

```
Blade (Sneat layoutMaster, pages/{modul}/)
   │  @vite per halaman · resources/assets/js/app-*.js · AlertHandler/toastr
   ▼
routes/web.php  ── require ──►  routes/modules/*.php   (satu file per modul)
   │  middleware: auth → check.permission:{slug} → ownership check di service
   ▼
Controller (tipis: validasi FormRequest → panggil Service → redirect/view/AJAX)
   ▼
Service (business logic, kalkulasi harga, transisi status,
         DB::transaction untuk stok/transaksi/kontrak/pembayaran)
   ▼
Repository (contract di app/Contracts/Repositories + binding manual di AppServiceProvider)
   ▼
Eloquent Model (+ LogsActivity) → MySQL (db: ptnv1)
```

Cross-cutting: `LogsActivity`/`ActivityLogService` (audit), `FileUploadService`+`Media` (foto lahan/dokumentasi),
`ResponseHelper` (envelope AJAX), `SettingHelper`/`@setting` (global settings).

---

## 2. Rekonsiliasi Dengan Spesifikasi (keputusan desain)

| Spesifikasi | Keputusan | Alasan |
|---|---|---|
| Tabel `permissions` | **Tidak dibuat** — pakai matriks `role_menu` (can_create/read/update/delete) yang sudah ada | RBAC existing sudah menutupi; menghindari duplikasi |
| Tabel `audit_logs` | **Pakai `activity_logs` existing** (+ trait `LogsActivity`) | Sudah berfungsi, polymorphic, old/new values |
| Pivot `role_user` (multi-role) | **Pakai `users.role_id` single-role** | Desain existing; business rule hanya mewajibkan "setiap pengguna memiliki role" |
| Tabel `notifications` | **Pakai database notifications bawaan Laravel** (User sudah pakai `Notifiable`) | Standar, tanpa reinvent |
| Role legacy `user`, `visitor` | **Dipertahankan** (tidak dihapus, tidak destruktif), tidak diberi grant modul baru | Aturan database safety |
| — (tambahan wajib) | **`lot_lineages`** — di luar daftar minimal, WAJIB untuk business rule #16 (penggabungan lot tetap menelusuri asal) | Traceability |
| Role `super-admin` | **Dipertahankan** sebagai bypass sistem (Gate::before) | Sudah ada, dipakai test & seeding |

---

## 3. Database Schema

Konvensi: `BIGINT` auto-increment PK, FK `constrained()`, `timestamps()`, soft deletes hanya pada data transaksi utama,
index pada kolom status/tanggal/owner, unique pada kode dokumen. 35 tabel baru (15 existing tidak diubah).

### 3.1 Fondasi & Organisasi

**`organizations`** — entitas kelompok/koperasi/eksportir.
`user_id` (unique FK users) · `type` enum(kelompok, cooperative, exporter) · `name` · `legal_name` · `address` · `phone` · `email` · `npwp` nullable · `status` enum(active, inactive) · softDeletes.
> Petani perorangan memakai `farmer_profiles`, bukan organizations.

**`farmer_groups`** — kelompok petani beserta ketuanya.
`name` · `leader_user_id` (unique FK users, role farmer / label "Ketua Petani") · `address` · `village` · `district` · `phone` · `founded_at` nullable · `status` enum(active, inactive) · `notes` nullable · softDeletes.
> Satu user hanya boleh menjadi ketua satu kelompok. Ketua otomatis tercatat sebagai anggota kelompoknya.

**`farmer_profiles`** — `user_id` (unique FK users) · `farmer_group_id` (FK farmer_groups, wajib untuk petani baru) · `joined_at` nullable · `nik` unique nullable (registrasi mandiri belum mengumpulkan NIK) · `birth_date` · `address` · `phone` · `bank_account` nullable · `is_complete` bool · softDeletes.

### 3.2 Lahan & Verifikasi

**`farmer_lands`** — `farmer_id` FK users · `name` · `address` · `latitude`/`longitude` (decimal) · `area_hectares` decimal(10,2) · `variety_id` FK coffee_varieties nullable · `planting_year` · `photos` json nullable · `status` enum(draft, submitted, verified, rejected, revision) · `submitted_at` nullable · softDeletes.
Index: (`farmer_id`, `status`).

**`collector_assignments`** — `land_id` FK · `collector_id` FK users · `assigned_by` FK users · `status` enum(assigned, in_progress, completed, cancelled) · `assigned_at` · `completed_at` nullable.

**`land_verifications`** — `land_id` FK · `collector_id` FK users · `assignment_id` FK nullable · `action` enum(approve, reject, request_revision) · `notes` · `verified_area` decimal nullable · `condition_report` text nullable · `findings` json nullable · `photos` json nullable · `verified_at`.
> Append-only (histori). Status `farmer_lands` berubah di sini lewat Service + DB transaction.

**`collector_reports`** — `assignment_id` FK · `land_id` FK · `collector_id` FK users · `report` text · `checked_area` decimal · `coffee_type_observed` nullable · `plant_condition` enum · `photos` json · `recommendation` enum(approve, reject, revision) · `created_at`.

### 3.3 Master Komoditas

**`coffee_commodities`** — `name` · `slug` unique · `description` nullable · `is_active` bool.
**`coffee_varieties`** — `commodity_id` FK · `name` · `slug` · `description` nullable · `is_active`.
**`coffee_grades`** — `commodity_id` FK nullable · `code` (A, B, PB, …) · `name` · `min_score`/`max_score` decimal nullable · `sort_order` · `is_active`. Unique: (`commodity_id`, `code`).

### 3.4 Panen, Lot, Kualitas

**`coffee_harvests`** — `farmer_id` FK users · `land_id` FK · `variety_id` FK · `harvest_date` date · `season` string (mis. "2026-Q1") · `quantity_kg` decimal(12,2) · `notes` nullable. Index (`farmer_id`, `harvest_date`).

**`coffee_lots`** — `code` **unique** (format `LOT-YYYYMMDD-XXX`) · `harvest_id` FK nullable (null bila hasil konsolidasi) · `owner_id` FK users (**pemilik saat ini**) · `variety_id` FK · `grade_id` FK nullable · `commodity_id` FK · `quantity_kg` decimal(12,2) · `remaining_kg` decimal(12,2) · `processing_method` enum(natural, washed, honey, wet-hulled) · `status` enum(available, reserved, sold, shipped, consumed) · `origin_land_id` FK nullable · `location` nullable · softDeletes. Index (`owner_id`, `status`), (`code`).

**`lot_lineages`** — `source_lot_id` FK · `target_lot_id` FK · `quantity_kg` · `created_at`. (Jejak asal lot saat penggabungan/processing.)

**`coffee_quality_inspections`** — `lot_id` FK · `inspector_id` FK users · `inspected_at` · `total_score` decimal(5,2) · `grade_id` FK nullable · `moisture_content` decimal(5,2) · `defect_count` int · `cup_notes` text nullable · `details` json nullable · `status` enum(pending, passed, failed) · `notes` nullable.
> Append-only — **histori pemeriksaan per lot** (business rule #11).

### 3.5 Harga Acuan & Kalkulasi

**`global_prices`** — `commodity_id` FK · `variety_id` FK nullable · `source` string (ICE, manual, dll) · `price` decimal(18,6) · `currency` (USD) · `unit` enum(kg, lb) · `effective_date` date · `fetched_at` · `status` enum(active, inactive) · `notes` nullable · `created_by` FK users.
Unique: (`commodity_id`, `source`, `effective_date`, `currency`, `unit`). **Data indikatif — bukan harga transaksi.**

**`exchange_rates`** — `currency` (USD, IDR, EUR) · `rate` decimal(18,6) · `rate_date` date · `source` · Unique: (`currency`, `rate_date`, `source`).

**`price_formulas`** — `name` · `commodity_id` FK · `variety_id` FK nullable · `grade_id` FK nullable · `processing_cost_per_kg` decimal · `distribution_cost_per_kg` decimal · `margin_percent` decimal(5,2) · `target_currency` · `is_active` bool · `version` int.

**`price_calculations`** (histori, append-only) — `formula_id` FK · `global_price_id` FK · `exchange_rate_id` FK · `lot_id` FK nullable · `commodity_id` FK · `grade_id` FK nullable · `quantity_kg` decimal · `inputs` json (snapshot semua faktor) · `indicative_price` decimal(18,2) · `currency` · `calculated_at` · `created_by` FK users.
> **Tidak pernah menjadi harga final** — hanya indikatif dan tersimpan untuk ditelusuri (business rule #10, §11 spesifikasi).

### 3.6 Penawaran & Transaksi

**`offers`** — `code` unique · `direction` enum(purchase, sale) · `offerer_id` FK users · `receiver_id` FK users · `lot_id` FK nullable · `commodity_id` FK · `variety_id` FK nullable · `grade_id` FK nullable · `quantity_kg` · `unit_price` decimal(18,2) · `currency` · `total_amount` decimal(18,2) · `status` enum(draft, pending, accepted, rejected, expired, cancelled) · `valid_until` date · `notes` nullable · `accepted_at` nullable · `transaction_id` FK nullable.
> **Penawaran tidak mengubah stok** (business rule #12).

**`transactions`** — `code` unique · `type` enum(purchase, sale) · `seller_id` FK users · `buyer_id` FK users · `offer_id` FK nullable · `contract_id` FK nullable · `transacted_at` · `currency` · `total_amount` decimal(18,2) · `status` enum(pending, confirmed, completed, cancelled) · `notes` nullable · softDeletes. Index (`seller_id`), (`buyer_id`), (`transacted_at`).

**`transaction_items`** — `transaction_id` FK · `lot_id` FK · `quantity_kg` · `unit_price` · `subtotal`.

### 3.7 Inventori & Pengolahan

**`inventory_stocks`** — `owner_id` FK users · `lot_id` FK (unique) · `commodity_id` FK · `variety_id` FK · `grade_id` FK nullable · `quantity_kg` · `reserved_kg` default 0 · `location` nullable · timestamps.
> Satu baris per lot per pemilik. **Hanya diubah oleh `stock_movements` dalam DB transaction.**

**`stock_movements`** — `lot_id` FK · `movement_type` enum(in, out, transfer, adjust, consolidate_in, consolidate_out, process_in, process_out) · `quantity_kg` · `before_qty` · `after_qty` · `from_owner_id` FK nullable · `to_owner_id` FK nullable · `reference_type`/`reference_id` polymorphic (transaction, shipment, processing_batch) · `notes` nullable · `created_by` FK users. Index (`lot_id`, `created_at`).

**`processing_batches`** — `code` unique · `owner_id` FK users · `process_method` enum(sorting, cleaning, drying, hulling, consolidation) · `status` enum(planned, running, completed, cancelled) · `started_at`/`finished_at` nullable · `notes`.

**`processing_outputs`** — `batch_id` FK · `lot_id` FK (lot hasil) · `quantity_kg` · `grade_id` FK nullable.
> Input batch dicatat sebagai `stock_movements(process_in/out)` + `lot_lineages` → asal lot terjaga.

### 3.8 RFQ, Kontrak, Pengiriman, Pembayaran

**`rfqs`** — `code` unique · `exporter_id` FK users · `commodity_id` FK · `variety_id` FK nullable · `grade_id` FK nullable · `quantity_kg` · `specifications` json (kelembaban, defek, proses, dsb) · `target_price` decimal nullable · `currency` · `valid_until` date · `status` enum(open, evaluating, closed, cancelled) · softDeletes.

**`rfq_offers`** — `rfq_id` FK · `cooperative_id` FK users · `offered_price` · `currency` · `quantity_kg` · `delivery_terms` nullable · `notes` nullable · `status` enum(submitted, shortlisted, accepted, rejected, withdrawn) · `contract_id` FK nullable. Unique (`rfq_id`, `cooperative_id`).

**`contracts`** — `code` unique · `rfq_id` FK nullable · `rfq_offer_id` FK nullable · `buyer_id` FK users (eksportir) · `seller_id` FK users (koperasi/kelompok) · `commodity_id` FK · `grade_id` FK nullable · `quantity_kg` · `unit_price` · `currency` · `total_value` · `start_date`/`end_date` · `fulfilled_quantity_kg` default 0 · `payment_terms` json · `status` enum(draft, active, partially_fulfilled, fulfilled, cancelled, expired) · softDeletes.
> Histori pemenuhan: turunan dari `shipments` + `payments` yang ber-`contract_id`, plus audit `LogsActivity` pada setiap transisi status.

**`shipments`** — `code` unique · `contract_id` FK nullable · `transaction_id` FK nullable · `seller_id` FK users · `buyer_id` FK users · `origin` · `destination` · `shipped_at` nullable · `eta` nullable · `received_at` nullable · `status` enum(preparing, in_transit, delivered, received, cancelled) · `notes` · softDeletes.

**`shipment_items`** — `shipment_id` FK · `lot_id` FK · `quantity_kg`.

**`payments`** — `code` unique · `contract_id` FK nullable · `transaction_id` FK nullable · `payer_id` FK users · `payee_id` FK users · `amount` decimal(18,2) · `currency` · `method` enum(transfer, cash, other) · `paid_at` nullable · `status` enum(pending, confirmed, rejected) · `reference` nullable · `notes` · `confirmed_at` nullable.
> **Pembayaran bertahap = banyak baris per kontrak** (business rule #15).

### 3.9 Notifikasi

**`notifications`** — tabel bawaan Laravel (morphs `notifiable`, `type`, `data` json, `read_at`). Dipakai bell-icon navbar + halaman notifikasi.

---

## 4. Entity Relationships (ringkas)

```
users ─1:1─ farmer_profiles          users ─1:1─ organizations(type)
users ─1:1─ farmer_groups(leader_user_id)  farmer_groups ─1:N─ farmer_profiles
users ─1:N─ farmer_lands(farmer_id)  farmer_lands ─1:N─ collector_assignments ─1:N─ collector_reports
farmer_lands ─1:N─ land_verifications(collector_id → users)
coffee_commodities ─1:N─ coffee_varieties / coffee_grades
coffee_harvests(farmer, land, variety) ─1:N─ coffee_lots(harvest_id, owner_id, grade_id)
coffee_lots ─1:N─ coffee_quality_inspections ─N:1─ coffee_grades
coffee_lots ─1:N─ lot_lineages(source|target) ─► coffee_lots
coffee_lots ─1:N─ inventory_stocks(lot, owner) ─1:N─ stock_movements
offers ─N:1─ coffee_lots · offers ─1:1─ transactions ─1:N─ transaction_items ─N:1─ coffee_lots
rfqs ─1:N─ rfq_offers ─1:1─ contracts ─1:N─ shipments ─1:N─ shipment_items ─N:1─ coffee_lots
contracts ─1:N─ payments
global_prices ─N:1─ coffee_commodities · price_calculations ─N:1─ global_prices/exchange_rates/price_formulas
```

---

## 5. Role & Permission Matrix

Role: `super-admin` (bypass), `admin`, `farmer`, `kelompok`, `collector`, `cooperative`, `exporter`.
Kunci: **C**reate **R**ead **U**pdate **D**elete · `—` = tanpa akses · `own` = hanya data sendiri (dicek di backend/service, bukan hanya menu).

| Menu slug | admin | farmer | kelompok | collector | cooperative | exporter |
|---|---|---|---|---|---|---|
| `dashboard` | R | R | R | R | R | R |
| `user.index` `role.index` `menu.index` `permission.index` `organizations.index` | CRUD | — | — | — | — | — |
| `farmers.index` | CRUD | — | R (pemasok) | R (tugasan) | R | — |
| `farmer-groups.index` | CRUD | R | R | — | R | R |
| `lands.index` | CRUD | CRUD **own** | R | R **assigned** + proses verifikasi | R (verified only) | — |
| `verifications.index` | R | R **own** | — | CRUD **assigned** | — | — |
| `assignments.index` | CRUD | — | — | R **own** | — | — |
| `harvests.index` | R | CRUD **own** | R | — | R | — |
| `lots.index` | R | R **own** | CRUD | — | CRUD | — |
| `inspections.index` | R | R **own lot** | CR (ajukan) | — | CR | — |
| `commodities.index` (komoditas+varietas+grade) | CRUD | R | R | — | R | R |
| `prices.index` `rates.index` `formulas.index` | CRUD | R | R | — | R | R |
| `offers.index` | R | R **own** + accept/reject | CRUD | — | CRUD | R (incoming) |
| `transactions.index` | R | R **own** | R **own** | — | R **own** | R **own** |
| `stock.index` | R | — | R **own** | — | R **own** | — |
| `processing.index` | R | — | — | — | CRUD | — |
| `rfqs.index` | R | — | — | — | R + respond | CRUD |
| `contracts.index` | R | — | R (bila seller) | — | R + fulfil | CRUD |
| `shipments.index` | R | — | R (bila seller) | — | CRUD (seller) | R + confirm receipt |
| `payments.index` | R | R **own** | R **own** | — | R **own** | R **own** |
| `reports.index` | R (global) | R (scoped) | R (scoped) | R (tugas) | R (scoped) | R (pembelian) |
| `activity-log.index` `settings.index` `system.health` `profile.index` | CRUD/R | R | R | R | R | R |

Aturan teknis:
- Setiap route wajib `check.permission:{slug}` → **fail-closed**; suffix tak dikenal harus ditambahkan ke `$actionMap`/`$routeNameMap` di `CheckPermission`.
- Menu baru = baris `menus` (parent + child, pola `RoleAndMenuSeeder`/`ExtraMenuSeeder`) + `role_menu` grant, **di-seed idempoten** (`updateOrInsert`/`syncWithoutDetaching`).
- Ownership **wajib** diverifikasi di Service/Controller (`abort_unless($model->owner_id === auth()->id(), 403)`), bukan hanya menyembunyikan menu.

---

## 6. Business Workflows

**W1 — Verifikasi Lahan**
`draft → submitted` (petani) → admin `collector_assignments` → collector `in_progress` → isi survei (`collector_reports` + `land_verifications`) → **approve** → `verified` | **reject** → `rejected` | **request_revision** → `revision` → petani revisi → `submitted` (ulang).
Semua transisi: DB transaction + `logCustomActivity()`.

**W2 — Panen → Lot → Jual**
Petani catat `coffee_harvests` → lot dibuat (`code` unik, `available`) → kelompok buat `offers` (purchase) → petani accept/reject → **accept** membuat `transactions` + `transaction_items` + `stock_movements(out dari petani, in ke kelompok)` + perbarui `inventory_stocks` (DB transaction) → status lot `sold`/pindah `owner_id`.

**W3 — Inspeksi Kualitas**
Pemilik lot ajukan inspeksi → inspector isi skor/kelembaban/defek → baris `coffee_quality_inspections` baru (histori) → `grade_id` lot diperbarui bila passed.

**W4 — Kalkulasi Harga Indikatif**
`global_prices` (USD/kg) × `exchange_rates` → dasar → `price_formulas` (+ biaya proses/distribusi/margin) → simpan `price_calculations` (snapshot inputs). **Tidak pernah menulis harga transaksi.**

**W5 — RFQ → Kontrak → Kirim → Bayar**
Exporter buat `rfqs` → koperasi kirim `rfq_offers` → exporter accept → `contracts` (status `active`) → seller buat `shipments` + `shipment_items` (lot keluar via `stock_movements`) → buyer confirm receipt → `payments` (boleh bertahap, banyak baris) → `fulfilled_quantity_kg` bertambah → `fulfilled`.
Tiap transisi status: DB transaction + audit log.

**W6 — Penggabungan/Processing**
`processing_batches` → input lot: `stock_movements(process_in)` → output lot baru + `lot_lineages` (asal terjaga) + `processing_outputs`.

**Aturan stok (ditegakkan di Service)**: stok HANYA berubah lewat `stock_movements` dalam `DB::transaction`; penawaran tidak menyentuh stok; setiap movement mencatat `before/after` + referensi dokumen.

---

## 7. Route Structure (keputusan)

**Keputusan: split per modul** — `routes/web.php` tetap satu-satunya entrypoint (tanpa ubah `withRouting`), berisi group `auth` dasar dan `require` per modul:

```php
// routes/web.php
Route::middleware(['auth'])->group(function () {
    // ... route inti existing tetap ...
});
require __DIR__ . '/modules/farmer.php';      // tiap file daftarkan group-nya sendiri:
require __DIR__ . '/modules/land.php';         // Route::middleware(['auth'])->group(...)
require __DIR__ . '/modules/trading.php';      // Route::resource(...)->middleware('check.permission:...')
// ...
```

Alasan: 27 modul akan membuat `web.php` tidak terkelola; pola resource + `check.permission` tetap sama persis dengan existing.
*Alternatif (tetap monolitik) tersedia bila Anda menginginkan 100% pola lama.*

Naming: `Route::resource('{plural}')` → nama route `{plural}.index|create|store|show|edit|update|destroy` = slug menu `{plural}.index` (konsisten dengan `products.index`).

---

## 8. Module Dependency & Implementation Priority

**Fase 3 — Fondasi** (tanpa dependensi lintas modul)
1. Role: tambah `farmer, kelompok, collector, cooperative, exporter` (seeder idempoten, rapikan grant)
2. `organizations` + `farmer_profiles` + manajemen user per-role (form penugasan role)
3. Master data: `coffee_commodities`, `coffee_varieties`, `coffee_grades`
4. **Dashboard 6 role** (query DB nyata, kartu + ApexCharts existing)

**Fase 4 — Inti bisnis** (butuh fondasi)
5. `farmer_lands` + foto (FileUploadService) + Leaflet koordinat
6. `collector_assignments` + `collector_reports` + `land_verifications` (W1)
7. `coffee_harvests` → `coffee_lots` + `lot_lineages` (W2 awal)
8. `coffee_quality_inspections` (W3)
9. `global_prices` + `exchange_rates` + `price_formulas` + `price_calculations` (W4)

**Fase 5 — Trading** (butuh 7, 8, 9)
10. `offers` (W2)
11. `transactions` + `transaction_items` + `inventory_stocks` + `stock_movements` (W2, aturan stok)
12. `processing_batches` + `processing_outputs` (W6)
13. `rfqs` + `rfq_offers` (W5)
14. `contracts` → `shipments` → `payments` (W5)

**Fase 6 — Reporting**
15. `reports.index` (agregasi lintas modul + export Excel/PDF, pola `ProductsController`)
16. Notifikasi database (bell navbar + halaman)
17. Perluasan audit log (sudah otomatis via `LogsActivity`)

**Fase 7 — Testing**
Pest per alur: auth, permission matrix (tiap role), ownership (403 lintas petani/collector), W1–W6, kalkulasi harga, audit log.

**DoD per modul**: migration → model+`LogsActivity` → contract+binding → service (+`DB::transaction`) → FormRequest → controller → route+`check.permission` → seed menu+grant → halaman Blade pola existing (+JS `resources/assets/js/` bila perlu) → Pest test → `composer test` hijau → `npm run build` bila ada Blade baru → catat di `CHANGELOG.md` (`[Unreleased]`).

---

## 9. Risiko & Mitigasi (dari Phase 1)

| Risiko | Mitigation |
|---|---|
| Lupa seed menu/grant → 403 diam-diam | Checklist DoD + seeder idempoten per fase |
| `make:feature` tak membuat model/migration | Selalu `php artisan make:model X -m` manual; stub view wajib disesuaikan |
| Test pre-existing 1 gagal & Pint tak clean | Jangan kejar; jangan formatting massal (lihat `AGENTS.md`) |
| `migrate:fresh` destruktif di db `ptnv1` | Hanya migration baru; tanpa fresh tanpa persetujuan |
| `View::composer('*')` query menu tiap render | Jangan diubah; perhatikan pada halaman berat |
| Model plural `Products` | Jangan ditiru; modul baru singular |
| Ownership lemah | Pola `abort_unless` di service sejak Fase 4 + test 403 |
