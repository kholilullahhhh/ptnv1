# COFTRACE Demo Data Plan

## Audit Ringkasan (berdasarkan kode aktual)

- **Framework**: Laravel 12, PHP 8.2+, SQLite `:memory:` untuk test, Pest 3.
- **RBAC**: `roles`, `menus`, `role_menu` (can_create/read/update/delete). `CheckPermission` fail-closed; `super-admin` bypass di `User::hasPermission`.
- **Role utama bisnis**: `admin/super-admin`, `farmer`, `kelompok`, `collector`, `cooperative`, `exporter`, `buyer`. Legacy `user`, `visitor` ada di RoleAndMenuSeeder.
- **User model**: `name,email,password,role_id,avatar`; password hashed cast. Tidak ada kolom status aktif/nonaktif.

## Tabel/Model Relevan

| Domain | Tabel | Model | Catatan |
|---|---|---|---|
| Auth/RBAC | users, roles, menus, role_menu | User, Role, Menu | User punya 1 role_id |
| Organisasi | organizations | Organization | type: kelompok/cooperative/exporter, status active/inactive, unique user_id |
| Petani | farmer_profiles | FarmerProfile | unique user_id, nik nullable/unique, farmer_group_id wajib, softDeletes |
| Kelompok petani | farmer_groups | FarmerGroup | unique leader_user_id (ketua role farmer), status active/inactive, softDeletes |
| Lahan | farmer_lands | FarmerLand | status draft/submitted/verified/rejected/revision, softDeletes |
| Penugasan | collector_assignments | CollectorAssignment | status assigned/in_progress/completed/cancelled |
| Verifikasi | land_verifications | LandVerification | append-only; action approve/reject/request_revision |
| Laporan collector | collector_reports | CollectorReport | recommendation approve/reject/revision; no updated_at |
| Master kopi | coffee_commodities,varieties,grades | CoffeeCommodity/Variety/Grade | seeded CoffeeMasterSeeder |
| Panen | coffee_harvests | CoffeeHarvest | belongs farmer, land, variety |
| Lot | coffee_lots | CoffeeLot | unique code, softDeletes, status available/reserved/sold/shipped/consumed |
| Lineage | lot_lineages | LotLineage | append-only, no updated_at |
| Inspeksi | coffee_quality_inspections | CoffeeQualityInspection | status pending/passed/failed, append-only semantics by business |
| Harga global | global_prices | GlobalPrice | unique commodity/source/effective_date/currency/unit; status active/inactive |
| Kurs/formula/kalkulasi | exchange_rates, price_formulas, price_calculations | ExchangeRate, PriceFormula, PriceCalculation | indikatif; calculation append-only |
| Trading | offers, transactions, transaction_items | Offer,Transaction,TransactionItem | offer direction purchase/sale; tx type purchase/sale |
| Stok | inventory_stocks, stock_movements | InventoryStock, StockMovement | stock movement no updated_at; stock per lot unique |
| Kontrak/pembayaran | contracts, payments | Contract, Payment | payment status pending/confirmed/rejected; method transfer/cash/other |
| Notifikasi/audit | notifications, activity_logs | Laravel DB notification, ActivityLog | SimpleDbNotification digunakan |
| Settings | settings | Setting | SettingSeeder |

## Modul Belum Didukung Schema (tidak dibuat)

- **RFQ**: tidak ada tabel/model `rfqs`, `rfq_offers`. `contracts.rfq_id/rfq_offer_id` nullable; akan dibiarkan null dan didokumentasikan.
- **Shipment**: tidak ada tabel/model `shipments`. DashboardService sudah cek `Schema::hasTable('shipments')`.
- **Payment partial/failed/paid**: enum aktual `pending/confirmed/rejected`; variasi akan mengikuti enum aktual.

## Status Enum Aktual (harus diikuti)

- FarmerLand: draft, submitted, verified, rejected, revision
- CollectorAssignment: assigned, in_progress, completed, cancelled
- LandVerification action: approve, reject, request_revision
- CollectorReport recommendation: approve, reject, revision
- CoffeeLot: available, reserved, sold, shipped, consumed
- CoffeeQualityInspection: pending, passed, failed
- Offer: draft, pending, accepted, rejected, expired, cancelled
- Transaction: pending, confirmed, completed, cancelled
- Contract: draft, active, partially_fulfilled, fulfilled, cancelled, expired
- Payment: pending, confirmed, rejected
- GlobalPrice: active, inactive

## Target Data Demo

| Entitas | Target |
|---|---:|
| Users total | 38 (1 super-admin + 1 admin + 15 farmer + 5 kelompok + 5 collector + 3 cooperative + 5 exporter + 3 buyer) |
| Farmer profiles | 15 |
| Kelompok petani | 3 (masing-masing 5 petani + 1 ketua) |
| Organizations | 13 (5 kelompok + 3 cooperative + 5 exporter) |
| Farmer lands | 25 |
| Collector assignments | 25 (satu per lahan, bervariasi status) |
| Land verifications | >=20 (histori append-only) |
| Collector reports | >=20 |
| Harvests | 40 |
| Lots | 30 |
| Quality inspections | >=20 |
| Global prices | 30 hari simulasi x komoditas aktif (terkontrol) |
| Exchange rates | secukupnya |
| Price formulas/calculations | secukupnya indikatif |
| Offers | >=20 |
| Transactions | >=20 |
| Transaction items | >=20 |
| Inventory stocks | sesuai lot yang dimiliki |
| Stock movements | setiap perubahan stok terlacak |
| Contracts | 6 (target prompt; RFQ tidak ada, rfq_id null) |
| Payments | >=8 jika terkait transaksi/kontrak valid |
| Notifications | per role, DB notifications |

## Akun Demo (development only)

Password semua akun demo: `Demo@12345`

| Role | Email | Nama |
|---|---|---|
| super-admin | superadmin@coftrace.test | Super Admin COFTRACE |
| admin | admin@coftrace.test | Admin COFTRACE |
| farmer | farmer01@coftrace.test .. farmer15@coftrace.test | Petani Demo 01..15 |
| kelompok | kelompok01@coftrace.test .. kelompok05@coftrace.test | Kelompok Demo 01..05 |
| collector | collector01@coftrace.test .. collector05@coftrace.test | Collector Demo 01..05 |
| cooperative | cooperative01@coftrace.test .. cooperative03@coftrace.test | Koperasi Demo 01..03 |
| exporter | exporter01@coftrace.test .. exporter05@coftrace.test | Eksportir Demo 01..05 |
| buyer | buyer01@coftrace.test .. buyer03@coftrace.test | Pembeli Demo 01..03 |

Akun lama dari `UserSeeder` juga ikut di-seed oleh `coftrace:seed-demo` agar tidak hilang:

| Email | Password | Role |
|---|---|---|
| superadmin@gmail.com | `password` | super-admin |
| admin@gmail.com | `password` | admin |
| user@gmail.com | `password` | user |

## Urutan Seeding

1. Roles/Menus/Master coffee/settings existing seeders (dipanggil bila belum ada).
2. Demo users + role assignment.
3. Farmer profiles, kelompok petani (3 kelompok × 5 petani, ketua = farmer01/06/11), & organizations.
4. Farmer lands.
5. Collector assignments, reports, verifications; update land status.
6. Harvests.
7. Lots + initial inventory stocks + stock movements.
8. Quality inspections.
9. Global prices (SIMULATED), exchange rates, price formulas/calculations.
10. Offers, transactions, transaction items; stock movements/ownership updates konsisten.
11. Contracts + payments.
12. Notifications.

## Skenario Bisnis

- Lahan: campuran draft/submitted/verified/rejected/revision.
- Collector hanya ditugaskan ke lahan tertentu; verifikasi oleh collector yang ditugaskan.
- Panen hanya dari lahan petani yang sesuai; sebagian lahan verified.
- Lot berasal dari panen; kepemilikan bisa pindah lewat transaksi (stock movement transfer/in).
- Offer: pending/accepted/rejected/expired/cancelled; accepted memiliki transaksi.
- Transaction: confirmed/completed/cancelled; total = qty*unit_price.
- Contracts: draft/active/partially_fulfilled/fulfilled/cancelled/expired; tanpa RFQ (schema belum ada).
- Payments: pending/confirmed/rejected; terhubung contract/transaction; amount valid.
- Collector tidak pernah seller/buyer/offerer transaksi.
- Global price diberi `source=SIMULATED_GLOBAL_COFFEE_PRICE` dan notes simulasi.

## Risiko / Batasan

- RFQ/Shipment tidak ada di schema: tidak dibuat; kontrak tidak punya rfq/shipment.
- `StockService::transferLot` memiliki asumsi sederhana (lot penuh pindah) — seeding akan memakai update langsung yang konsisten dengan schema/business rule, bukan memaksa service untuk semua skenario historis.
- `payments.status` tidak punya paid/failed/partial; dipetakan ke enum aktual.
- `notifications` butuh tabel notifications Laravel; migration ada.
- Demo data harus idempotent; gunakan kode/email deterministik `DEMO-*`/`@coftrace.test`.
- Jangan jalankan di production; command akan guard environment.

## Strategi Keamanan

- Command `coftrace:seed-demo` hanya jalan di local/testing atau dengan konfirmasi eksplisit.
- Tidak ada `migrate:fresh`, `db:wipe`, `truncate`.
- Semua record demo diberi marker yang dapat dilacak (email domain `@coftrace.test`, kode `DEMO-`/`CFT-DEMO-`, notes `[DEMO]`).
- Seeder idempotent via `updateOrCreate/firstOrCreate`.
