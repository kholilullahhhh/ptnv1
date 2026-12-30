# Audit Rumus & Asumsi — KALKULATOR PERDAGANGAN KOPI

Sumber acuan: `Robusta.xlsx` (7 sheet: `Robusta`, `Robusta Lampung`, `Robusta Lampung (2)`, `Grafik`, `Greenbean`, `Ceri merah`, `Sheet3`). File sumber disimpan di `storage/app/Robusta.xlsx`.

Prinsip: **tidak ada angka bisnis yang di-hardcode di kode aplikasi.** Semua koefisien berasal dari tabel `calculator_parameters` (dapat diubah admin, berversi, punya sumber & tanggal efektif), dan semua perhitungan berasal dari input skenario pengguna.

## 1. Ringkasan rumus baku (formula version 1.0)

| Tahap | Rumus | Keterangan |
|---|---|---|
| Produksi ceri | `produksi_ceri_kg = pohon/ha × ceri/pohon_kg × luas_ha` | Input skenario |
| Biaya budidaya per kg ceri | `Σ biaya_per_ha / produksi_ceri_kg` (atau basis `per_tree`, `per_kg_ceri`, `percent_subtotal`) | Sheet3: pra-panen 21.000.000/ha; panen 5.500/kg → 9.000/kg pada 6.000 kg/ha |
| Harga ceri asalan | `pembulatan(biaya_total_per_kg_ceri / step_pembulatan)` | Pembulatan ke Rp500 sesuai contoh workbook |
| Harga ceri merah | `pembulatan(asalan_raw × multiplier_ceri_merah)` | Default multiplier 2 (rumus `=C18*2` di sheet Robusta & Lampung) |
| Harga ceri reject | `pembulatan(asalan_harga × multiplier_reject)` | Default 0.5 (`=G14/2`) |
| Bahan baku GB | `harga_ceri_merah × (1 / rendemen)` | Rasio 5:1 → ×5; 5,5:1 → ×5,5 |
| Biaya proses variabel | `Σ biaya basis per_kg_gb + Σ (biaya basis per_kg_ceri × rasio)` | Greenbean F32–F37 |
| Overhead tetap per kg | `Σ biaya_operasional_bulanan / kapasitas_gb_bulanan` | Greenbean D109: Rp6.000.000 / 2.000 kg = Rp3.000/kg |
| HPP per kg GB | `bahan_baku + total_biaya_proses` | Termasuk overhead teralokasi |
| Harga jual | `HPP × (1 + target_margin%)` | Dapat di-override input `selling_price_per_kg_gb` |
| Laba bulanan | `(harga_jual × volume_bulanan) − (biaya_variabel × volume) − biaya_tetap` | Model biaya tetap vs variabel |
| BEP unit | `biaya_tetap_bulanan / (harga_jual − biaya_variabel_per_kg)` | Tidak dihitung bila contribution margin ≤ 0 (validasi) |
| BEP omzet | `BEP_unit × harga_jual` | |
| Distribusi nilai | Lihat bagian 5 | Dihitung dari komponen rumus, bukan persentase statis |

## 2. Parameter master (kategori, basis, versi)

Kategori: `konversi`, `budidaya`, `panen`, `pascapanen`, `operasional`, `pasar`, `distribusi`.
Setiap parameter memiliki `code`, `name`, `unit`, `basis`, `source`, `effective_date`, `is_active`, dan riwayat di `calculator_parameter_versions` (nilai, nilai sebelumnya, versi, pengubah, catatan).

Basis yang didukung engine:
- `per_ha_cycle` — biaya per hektar per siklus.
- `per_tree` — biaya per pohon.
- `per_kg_ceri` — biaya per kg ceri (dikonversi ke per kg GB dengan rasio konversi untuk pascapanen).
- `per_kg_gb` — biaya per kg green bean.
- `per_month` — biaya tetap bulanan (kategori operasional).
- `percent_subtotal` — persentase dari subtotal biaya budidaya+panen.

Nilai default parameter bersumber dari sheet berikut:

| Parameter | Default | Sumber |
|---|---|---|
| Pemangkasan | 1.800.000/ha/siklus | Ceri merah B15 |
| Pemupukan berimbang | 12.500.000/ha/siklus | Ceri merah B51 |
| Penyiangan & rorak | 2.880.000/ha/siklus | Ceri merah B67 |
| PHT | 2.400.000/ha/siklus | Ceri merah B88 |
| Penyusutan alat | 1.420.000/ha/siklus | Sheet3 D13 |
| Upah petik merah selektif | 4.500/kg ceri | Sheet3 E17 |
| Angkut kebun & sortir awal | 1.000/kg ceri | Sheet3 E18 |
| Sortasi rambang & cuci | 300/kg ceri basah | Greenbean B57 |
| Penjemuran | 600/kg ceri | Greenbean S74 / B8 (Rp3.000/kg GB pada 5:1) |
| Hulling & grading | 1.500/kg GB | Greenbean I94 |
| Sortasi manual | 500/kg ceri | Greenbean D103 (Rp2.500/kg GB pada 5:1) |
| Kemasan simpan | 1.500/kg GB | Greenbean F36 |
| Overhead (4 komponen) | 6.000.000/bulan | Greenbean F111–F119 |
| London USD/kg | 2.666 | Greenbean B2 |
| Kurs IDR/USD | 18.417 | Greenbean D2 |
| Differential USD/kg | 0.8 | Greenbean E2 |
| Kapasitas GB/bulan | 2.000 kg | Greenbean B108 |
| Jasa kolektor | 500/kg ceri | Grafik E9 |
| Bagi hasil koperasi | 20% dari margin | Asumsi COFTRACE (dapat diubah admin) |
| Harga GB asumsi | 70.000/kg | Greenbean B26 |
| Multiplier ceri merah | 2 | Robusta C17, Lampung C19 |
| Multiplier reject | 0.5 | Robusta C19 |

## 3. Temuan inkonsistensi workbook & keputusan normalisasi

1. **HPP campuran satuan.** Sheet `Robusta` F38, `Robusta Lampung` F40, dan `Robusta Lampung (2)` F40 menjumlahkan *biaya produksi per kg GB* (F29/F32/F42) dengan *total biaya operasional 3 bulan* (F34/F36/F39). Ini mencampur biaya per kg dengan biaya periode. Normalisasi: biaya operasional diperlakukan sebagai biaya tetap bulanan dan dialokasikan per kg dengan kapasitas produksi bulanan (pendekatan `Greenbean` D109), bukan dijumlahkan langsung.
2. **Harga jual & HPP pada sheet Robusta.** F42 hanya `F40 + 10%` dari biaya produksi, mengabaikan operasional; F45 BEP memakai `F34/(F42-F29)`. Normalisasi: harga jual = HPP total × (1 + margin), BEP = biaya tetap / (harga jual − biaya variabel per kg).
3. **Profit sheet `Robusta Lampung`.** F48 = total produksi × harga jual (omzet), F49 mengurangkan omzet BEP (F53). Normalisasi: laba = omzet − biaya variabel total − biaya tetap; omzet BEP tetap ditampilkan terpisah.
4. **Rendemen 5,5:1 di `Greenbean`.** Kolom H (H32–H37) berisi angka manual 1.650 / 3.150 / 1.500 / 2.700 / 1.500 / 3.000 = 13.500. Engine menurunkan biaya dari komponen parameter (basis `per_kg_ceri` mengikuti rasio, `per_kg_gb` tetap): pada 5:1 = **13.000** (sama dengan workbook), pada 5,5:1 = **13.700** (workbook manual 13.500; selisih Rp200 berasal dari angka manual H33/H35 yang tidak mengikuti rasio secara konsisten). Bahan baku 5:1 = 70.000 dan 5,5:1 = 77.000 tetap sama persis dengan workbook.
5. **Multiplier ceri merah.** Sheet Robusta/Lampung memakai `asalan × 2`, sedangkan Sheet3 E21 memakai `asalan + 50%` (×1,5). Engine memakai parameter `ceri_merah_multiplier` (default 2) dan menerima input `ceri_merah_price` atau override parameter sehingga skenario ×1,5 dapat direplikasi.
6. **Sheet `Grafik`.** Nilai `H3 = SUM(E4,E6,E10,C14)` mencampur biaya per kg ceri dan harga ceri merah terpilih; `H6 = 50000` (Koperasi) berasal dari sel biaya operasional yang tidak konsisten (E28–E30) dan sel cache E34/E35/E43 sudah basi. Normalisasi: distribusi nilai dihitung dari komponen HPP & margin aktual:
   - **Petani** = harga ceri × rasio − jasa kolektor.
   - **Kolektor** = jasa kolektor per kg ceri × rasio.
   - **Koperasi** = `% bagi hasil koperasi × margin` (jika margin positif).
   - **Prosesor** = biaya proses total per kg GB + margin − porsi koperasi.
   Total keempat komponen = harga jual per kg GB, sehingga persentase selalu berjumlah 100%.
7. **Basis distribusi nilai** didefinisikan eksplisit di hasil (`sections.distribution.basis`): persentase terhadap harga jual per kg green bean sebagai nilai akhir rantai pasok.
8. **Harga acuan global.** Sheet `Greenbean` memakai London × kurs + differential + biaya proses. Engine menampilkan konteks pasar dari data `global_prices`, `exchange_rates`, `price_formulas` yang aktif (indikatif, bukan harga transaksi) dan memakai parameter pasar sebagai fallback bila data belum tersedia (`is_fallback = true`).

## 4. Rekonsiliasi contoh workbook

| Contoh | Workbook | Engine (parameter default) |
|---|---|---|
| Greenbean rasio 5:1 | Bahan baku 70.000; proses 13.000; HPP break-even 80.500; margin 15% → harga jual 92.575 | Bahan baku 70.000; proses 13.000; HPP 80.500; harga jual 92.575 |
| Greenbean rasio 5,5:1 | Bahan baku 77.000; proses manual 13.500; HPP break-even 90.500; harga jual 104.075 | Bahan baku 77.000; proses turunan 13.700; HPP 90.700; harga jual 104.305 (selisih manual Rp200 terdokumentasi) |
| Sheet3 budidaya+panen | 21.000.000/ha ÷ 6.000 kg = 3.500; panen 5.500; total 9.000; petani +50% = 13.500 | Pra-panen 3.500/kg; panen 5.500/kg; total 9.000/kg; harga ceri merah default ×2 = 18.000 (dapat diubah ke 13.500 via override) |
| Ceri merah 1 ton → GB 5:1 | 1.000 × 20% = 200 kg GB; bahan baku 13.500.000 → 67.500/kg | 200 kg GB; bahan baku 67.500/kg pada harga ceri 13.500 |

## 5. Integrasi modul lain

- **Komoditas/klon/grade**: skenario menautkan `commodity_id`, `variety_id`, `grade_id`.
- **Harga acuan, kurs, formula**: `global_price_id`, `exchange_rate_id`, `price_formula_id` dipakai sebagai konteks pasar indikatif; tidak diduplikasi.
- **Petani & lahan**: `farmer_id`, `land_id`; data luas, jumlah pohon, dan produksi hanya dipakai untuk prefill input, pengguna tetap dapat mengubah.
- **LOT / traceability**: `lot_id` dapat ditautkan tanpa mengubah riwayat lot/lineage.
- **Penawaran/transaksi**: tombol "Gunakan di Penawaran" mewajibkan konfirmasi eksplisit, menyimpan snapshot terlebih dahulu, lalu membuat `offers` dengan tautan `calculator_scenario_id` dan `calculator_snapshot_id`. Tidak ada mutasi stok/transaksi otomatis sampai penawaran diterima melalui alur yang sudah ada.

## 6. Snapshot & riwayat

Setiap simpan/hitung ulang skenario membuat snapshot (`calculator_result_snapshots`) berisi: input, peta parameter (nilai + versi), versi formula, hasil lengkap, dan hash. `calculator_results` menyimpan hasil terbaru untuk listing/dashboard. Perubahan parameter setelahnya tidak mengubah snapshot lama; detail skenario dapat menampilkan snapshot versi mana pun.
