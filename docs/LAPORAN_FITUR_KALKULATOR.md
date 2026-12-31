# Laporan Lengkap Fitur Kalkulator Perdagangan Kopi (COFTRACE)

**Tanggal laporan:** 31 Desember 2026  
**Status kode:** mengacu pada kondisi repository saat ini (HEAD `4d6183a` — restyle UI kalkulator admin)  
**Ruang lingkup:** seluruh fitur modul Kalkulator Kopi (`/calculator`) yang ada di sistem, termasuk mesin hitung, parameter master, persistensi, riwayat, perbandingan, ekspor, dashboard, hak akses, UI, integrasi penawaran, dan pengujian.

---

## 1. Ringkasan Eksekutif

Fitur **Kalkulator Perdagangan Kopi** adalah modul analisis biaya dan harga pada aplikasi COFTRACE. Modul ini menghitung rantai nilai kopi dari lahan petani hingga green bean siap jual, lalu menyediakan riwayat skenario, snapshot audit, perbandingan, ekspor laporan, dan integrasi ke penawaran.

Fakta utama implementasi saat ini:

| Aspek | Kondisi Saat Ini |
|---|---|
| Jumlah modul kalkulasi | 6 modul: Biaya Budidaya, Harga Ceri, Produksi Green Bean, HPP & Harga Jual, Profit & BEP, Distribusi Nilai |
| Halaman pendukung | Dashboard Kalkulator, Riwayat Simulasi, Detail Skenario, Perbandingan, Pengaturan Parameter (index/create/edit), PDF, Cetak |
| Versi formula | `1.0` (`config/calculator.php`) |
| Mesin hitung | Satu mesin terpusat `CalculatorEngine` yang selalu menghitung **seluruh** rantai nilai; modul hanya menyorot input/output tertentu |
| Sumber angka | 32 parameter master di tabel `calculator_parameters`, dapat diubah admin, berversi, dan dapat di-override per skenario |
| Prinsip utama | Tidak ada angka bisnis utama yang di-hardcode di engine; nilai default berasal dari parameter master hasil audit `Robusta.xlsx` (`docs/CALCULATOR_FORMULA_AUDIT.md`) |
| Audit & reproduksibilitas | Setiap simpan/hitung ulang membuat baris snapshot baru berisi input, peta parameter + versi, versi formula, hasil, dan hash SHA-256 |
| Ekspor | PDF (DomPDF, A4 portrait), Excel (Maatwebsite/Laravel Excel), dan halaman cetak browser |
| Integrasi | Skenario dapat ditautkan ke komoditas, klon, grade, lahan, petani, LOT, harga acuan global, kurs, formula harga; hasil snapshot dapat dipakai membuat penawaran (`offers`) dengan konfirmasi eksplisit |
| RBAC | 9 menu aktif + 7 menu kapabilitas tersembunyi (`is_active = false`), middleware `check.permission` fail-closed |
| UI | Mengikuti komponen/tema Sneat (card, table, badge, progress, button) dengan CSS inline khusus kalkulator; halaman cetak/PDF memakai palet COFTRACE |
| Pengujian | `tests/Feature/CalculatorTest.php` berisi 12 test lulus (168 assertion); total suite saat ini 187 lulus, 1 gagal pre-existing di `UserPostTest` (tidak terkait kalkulator) |

---

## 2. Peta File & Arsitektur

Modul kalkulator mengikuti pola aplikasi: **Route → Controller → Request → Service/Engine → Repository → Model → View**.

| Lapisan | File Utama | Peran |
|---|---|---|
| Route | `routes/modules/calculator.php` (di-require dari `routes/web.php`) | Semua route prefix `/calculator`, nama route `calculator.*`, middleware `auth` + `check.permission` |
| Controller | `app/Http/Controllers/Calculator/CalculatorBaseController.php` | Data view bersama, pengecekan izin UI, otorisasi skenario (owner / view-all), resolver skenario dari query `?scenario=` |
| Controller | `CalculatorDashboardController.php` | Merender dashboard dengan data agregat sesuai cakupan izin |
| Controller | `CalculatorModuleController.php` | Definisi 6 modul, halaman input, aksi hitung/preview/simpan skenario |
| Controller | `CalculatorScenarioController.php` | Riwayat, detail, update, hitung ulang, duplikat, hapus, perbandingan, ekspor, cetak, buat penawaran |
| Controller | `CalculatorParameterController.php` | CRUD parameter master, riwayat versi, respon JSON |
| Request | `CalculatorPreviewRequest.php` | Validasi input modul & preview + link data master |
| Request | `CalculatorScenarioRequest.php` | Validasi simpan/update skenario (mewajibkan nama) |
| Request | `CalculatorComparisonRequest.php` | Validasi perbandingan 2–6 skenario |
| Request | `CalculatorParameterRequest.php` | Validasi parameter master & `change_notes` |
| Request | `CalculatorUseInOfferRequest.php` | Validasi pembuatan penawaran dari skenario |
| Service | `app/Services/Calculator/CalculatorEngine.php` | Mesin rumus murni (tanpa persistensi), mengembalikan result array lengkap |
| Service | `CalculatorService.php` | Orkestrasi parameter map, pembersihan input/link, konteks pasar, persistensi skenario/result/snapshot/cost item, duplikasi, perbandingan, integrasi offer, data dashboard |
| Service | `CalculatorParameterService.php` | CRUD parameter dan penonaktifan alih-alih hapus permanen |
| Repository | `app/Repositories/CalculatorParameterRepository.php`, `CalculatorScenarioRepository.php`, `CalculatorSnapshotRepository.php`, `CalculatorComparisonRepository.php` | Query terfilter/paginated dan koleksi khusus engine |
| Kontrak | `app/Contracts/Repositories/Calculator*.php` | Interface repository (di-bind manual di `AppServiceProvider::register()`) |
| Model | `app/Models/CalculatorParameter.php`, `CalculatorParameterVersion.php`, `CalculatorScenario.php`, `CalculatorResult.php`, `CalculatorResultSnapshot.php`, `CalculatorCostItem.php`, `CalculatorComparison.php` | Eloquent model, relasi, cast JSON/decimal |
| Migrasi | `database/migrations/2026_12_30_000001` s.d. `000008` | 7 tabel kalkulator + 2 kolom FK di `offers` |
| Seeder | `database/seeders/CalculatorParameterSeeder.php`, `CalculatorMenuSeeder.php` | 32 parameter default dan menu/izin kalkulator |
| Export | `app/Exports/CalculatorScenarioExport.php` | Susunan baris laporan Excel |
| Helper | `app/Helpers/CalculatorHelper.php` (autoload `composer.json` bagian `files`) | `calc_rp()` format Rupiah, `calc_num()` format angka Indonesia |
| Konfigurasi | `config/calculator.php` | `formula_version`, `lb_per_kg`, label modul, teks basis distribusi |
| Dokumentasi rumus | `docs/CALCULATOR_FORMULA_AUDIT.md` | Audit rumus, asumsi, normalisasi workbook, rekonsiliasi angka |
| Tampilan | `resources/views/pages/calculator/**` | 27 file Blade (halaman, partial hasil, form parameter, PDF/cetak, style, script) |
| Pengujian | `tests/Feature/CalculatorTest.php` | 12 test fitur kalkulator |

---

## 3. Rute & Middleware

Semua route berada dalam grup `middleware(['auth'])->prefix('calculator')->name('calculator.')`. Otorisasi tambahan memakai middleware alias `check.permission:{slug},{aksi}` (implementasi `app/Http/Middleware/CheckPermission.php`, fail-closed).

### 3.1 Daftar Route

| Method | Path | Nama Route | Aksi / Permission |
|---|---|---|---|
| GET | `/calculator` | `calculator.dashboard.index` | Dashboard — `calculator.dashboard,read` |
| GET | `/calculator/biaya-budidaya` | `calculator.cultivation.index` | Modul Biaya Budidaya — `calculator.cultivation,read` |
| POST | `/calculator/biaya-budidaya/hitung` | `calculator.cultivation.calculate` | Hitung/simpan — `calculator.cap.simulate,create` |
| GET | `/calculator/harga-ceri` | `calculator.ceri-price.index` | Modul Harga Ceri — `calculator.ceri-price,read` |
| POST | `/calculator/harga-ceri/hitung` | `calculator.ceri-price.calculate` | Hitung/simpan — `calculator.cap.simulate,create` |
| GET | `/calculator/produksi-green-bean` | `calculator.production.index` | Modul Produksi GB — `calculator.production,read` |
| POST | `/calculator/produksi-green-bean/hitung` | `calculator.production.calculate` | Hitung/simpan — `calculator.cap.simulate,create` |
| GET | `/calculator/hpp-harga-jual` | `calculator.hpp.index` | Modul HPP & Harga Jual — `calculator.hpp,read` |
| POST | `/calculator/hpp-harga-jual/hitung` | `calculator.hpp.calculate` | Hitung/simpan — `calculator.cap.simulate,create` |
| GET | `/calculator/profit-bep` | `calculator.profit-bep.index` | Modul Profit & BEP — `calculator.profit-bep,read` |
| POST | `/calculator/profit-bep/hitung` | `calculator.profit-bep.calculate` | Hitung/simpan — `calculator.cap.simulate,create` |
| GET | `/calculator/distribusi-nilai` | `calculator.distribution.index` | Modul Distribusi Nilai — `calculator.distribution,read` |
| POST | `/calculator/distribusi-nilai/hitung` | `calculator.distribution.calculate` | Hitung/simpan — `calculator.cap.simulate,create` |
| GET | `/calculator/riwayat` | `calculator.scenarios.index` | Riwayat — `calculator.history,read` |
| POST | `/calculator/riwayat` | `calculator.scenarios.store` | Simpan skenario — `calculator.cap.simulate,create` |
| POST | `/calculator/riwayat/perbandingan` | `calculator.scenarios.compare` | Bandingkan skenario — `calculator.history,read` |
| GET | `/calculator/riwayat/perbandingan/{comparison}` | `calculator.comparisons.show` | Lihat perbandingan tersimpan — `calculator.history,read` |
| GET | `/calculator/riwayat/{scenario}` | `calculator.scenarios.show` | Detail skenario — `calculator.history,read` |
| PUT | `/calculator/riwayat/{scenario}` | `calculator.scenarios.update` | Ubah skenario — `calculator.cap.edit-parameter,update` |
| POST | `/calculator/riwayat/{scenario}/hitung-ulang` | `calculator.scenarios.recalculate` | Hitung ulang — `calculator.cap.edit-parameter,update` |
| POST | `/calculator/riwayat/{scenario}/duplikat` | `calculator.scenarios.duplicate` | Duplikat — `calculator.cap.simulate,create` |
| DELETE | `/calculator/riwayat/{scenario}` | `calculator.scenarios.destroy` | Hapus (soft delete) — `calculator.cap.delete-simulation,delete` |
| GET | `/calculator/riwayat/{scenario}/export/pdf` | `calculator.scenarios.export.pdf` | Ekspor PDF — `calculator.cap.export,read` |
| GET | `/calculator/riwayat/{scenario}/export/excel` | `calculator.scenarios.export.excel` | Ekspor Excel — `calculator.cap.export,read` |
| GET | `/calculator/riwayat/{scenario}/cetak` | `calculator.scenarios.print` | Halaman cetak — `calculator.cap.export,read` |
| POST | `/calculator/riwayat/{scenario}/gunakan-penawaran` | `calculator.scenarios.use-in-offer` | Buat penawaran — `calculator.cap.use-in-offer,create` |
| GET | `/calculator/parameter` | `calculator.parameters.index` | Daftar parameter — `calculator.parameters,read` |
| GET | `/calculator/parameter/create` | `calculator.parameters.create` | Form tambah parameter — `calculator.parameters,read` |
| POST | `/calculator/parameter` | `calculator.parameters.store` | Simpan parameter — `calculator.cap.manage-parameters,create` |
| GET | `/calculator/parameter/{parameter}/edit` | `calculator.parameters.edit` | Form ubah/lihat parameter — `calculator.parameters,read` |
| PUT | `/calculator/parameter/{parameter}` | `calculator.parameters.update` | Ubah parameter — `calculator.cap.manage-parameters,update` |
| DELETE | `/calculator/parameter/{parameter}` | `calculator.parameters.destroy` | Hapus/nonaktifkan parameter — `calculator.cap.manage-parameters,delete` |
| GET | `/calculator/parameter/{parameter}/versions` | `calculator.parameters.versions` | Riwayat versi dalam JSON — `calculator.parameters,read` |

### 3.2 Catatan Rute

- Tidak ada route API khusus kalkulator di `routes/api.php`; seluruh fitur kalkulator adalah route web `auth` yang juga mengembalikan JSON bilarequest memakai `Accept: application/json` / `postJson`, atau pada endpoint `parameters.versions` yang selalu JSON.
- Aksi `update`, `recalculate`, `destroy`, `duplicate`, dan `useInOffer` memvalidasi ulang kepemilikan skenario di controller (`authorizeScenarioView` / `authorizeScenarioEdit`).
- `CalculatorScenarioController::update` dan `recalculate` membutuhkan izin `calculator.cap.edit-parameter` (update), bukan hanya izin simulasi.
- `CalculatorModuleController::calculate` dengan `save_scenario=1` menyimpan skenario tanpa terlebih dahulu melakukan preview terpisah; `saveScenario()` menghitung dan menyimpan sekaligus. Tanpa `save_scenario`, hasil hanya di-preview dan tidak disimpan.

---

## 4. Modul Kalkulator & Halaman

### 4.1 Enam Modul Perhitungan

Definisi modul ada di konstanta `CalculatorModuleController::MODULES`.

| Modul (key) | Judul | Path | Record `module` tersimpan | Input utama di form | Partial hasil |
|---|---|---|---|---|---|
| `cultivation` | Kalkulator Biaya Budidaya | `/calculator/biaya-budidaya` | `cultivation` | luas lahan, populasi pohon/ha, produksi ceri/pohon, override parameter `budidaya` & `panen`; estimasi produksi ceri live via JS | `result-cultivation` |
| `ceri-price` | Kalkulator Harga Ceri | `/calculator/harga-ceri` | `full` | area, pohon/ha, ceri/pohon, multiplier ceri merah, harga asalan/merah/reject eksplisit (opsional), override `budidaya` & `panen` | `result-ceri-price` |
| `production` | Kalkulator Produksi Green Bean | `/calculator/produksi-green-bean` | `production` | harga ceri merah opsional, rendemen ideal, rendemen konservatif, kapasitas GB/bulan, area, override `pascapanen` & `operasional` | `result-production` |
| `hpp` | Kalkulator HPP & Harga Jual | `/calculator/hpp-harga-jual` | `hpp` | harga ceri merah opsional, rendemen, target margin, kapasitas, harga jual eksplisit (opsional), override `pascapanen` & `operasional` | `result-hpp` |
| `profit-bep` | Kalkulator Profit & BEP | `/calculator/profit-bep` | `profit-bep` | harga jual eksplisit, volume produksi/bulan, kapasitas teralokasi, harga ceri merah, rendemen, target margin, override `operasional` & `pascapanen` | `result-profit-bep` |
| `distribution` | Simulasi Distribusi Nilai | `/calculator/distribusi-nilai` | `distribution` | harga jual eksplisit, target margin, rendemen, harga ceri merah, jasa kolektor, bagi hasil koperasi, kapasitas, override `pascapanen` & `operasional` | `result-distribution` |

**Penting:** Semua halaman modul memakai mesin yang sama (`CalculatorEngine::calculate`) dan menghasilkan **seluruh** section hasil. Perbedaan modul hanya pada field input yang ditampilkan, nilai `module` yang disimpan, dan partial hasil yang dirender. Karena itu, bahkan halaman "Biaya Budidaya" pun mengembalikan data HPP/profit/distribusi di payload hasil.

### 4.2 Perilaku Form Modul

- Setiap halaman modul menampilkan `partials/scenario-meta` (nama, catatan, tautan petani, lahan, LOT, komoditas, klon, grade, harga acuan global, kurs, formula harga) dan `partials/overrides` untuk kategori parameter tertentu.
- **Tanpa skenario baru:** checkbox "Simpan sebagai skenario dan buat snapshot" + tombol hitung. Jika checkbox tidak dicentang, hasil hanya ditampilkan di halaman (preview), tidak tersimpan.
- **Dengan `?scenario={id}`:** controller memuat skenario, mengisi ulang input default + input skenario, menampilkan snapshot terpilih (`?snapshot={id}`) atau snapshot terbaru. Jika pengguna punya izin edit, form berubah menjadi `PUT` ke `calculator.scenarios.update` dengan tombol "Perbarui & Hitung Ulang"; tanpa izin, fieldset dinonaktifkan dan muncul badge mode baca.
- **Skenario milik orang lain:** `resolveScenario` memanggil `authorizeScenarioView`; pemilik atau pemegang `calculator.cap.view-all-history` (read) boleh melihat, selain itu 403.
- Submit `save_scenario=1` pada mode calculate: nama kosong diisi otomatis `"{Judul Modul} {d/m/Y H:i}"`, label snapshot `"Simpan dari {Judul Modul}"`, lalu redirect ke detail skenario (atau JSON `{scenario_id, redirect}`).
- Input angka memakai `step="any"`/`step` sesuai jenis, sehingga nilai desimal seperti `1` atau `3,75` tidak terblokir validasi HTML5.
- Prefill petani/lahan (`partials/scripts.blade.php`): memilih lahan mengisi otomatis petani terkait, `inputs[area_ha]` dari luas lahan, dan `inputs[trees_per_ha]` dari `plant_count / area_hectares`. Pengguna tetap bisa mengubah manual.
- Form memiliki loading state global untuk semua `form[data-calc-form]` (spinner + teks "Menghitung.../Menyimpan...").

### 4.3 Dashboard Kalkulator

- Route `GET /calculator`, data dari `CalculatorService::dashboardData($userId, $viewAll)`.
- Cakupan data mengikuti izin `calculator.cap.view-all-history,read`: pengguna biasa hanya melihat skenario miliknya; admin/pemegang izin melihat semua.
- Kartu metrik: Total Skenario Tersimpan, Total Snapshot Audit, Parameter Master Aktif, Harga Jual Terbaru per kg GB.
- Jika belum ada skenario: empty state dengan ajakan membuka kalkulator.
- Jika ada data, menampilkan 5 grafik Chart.js:
  1. **Struktur Biaya per kg GB** (doughnut): Bahan Baku, Proses Variabel, Overhead Tetap dari hasil skenario terbaru.
  2. **HPP vs Harga Jual (10 Skenario Terakhir)** (bar): HPP dan harga jual per skenario.
  3. **Harga Ceri per Skenario** (line): asalan, ceri merah, reject.
  4. **HPP Rendemen Ideal vs Konservatif** (bar): HPP ideal vs konservatif.
  5. **Distribusi Nilai Rantai Pasok** (pie): komponen distribusi skenario terbaru.
- Tabel "Skenario Terbaru" menampilkan 10 skenario terakhir dengan HPP, harga jual, laba bulanan, dan tautan detail.
- Kartu "Jelajahi Modul Kalkulator" menautkan ke 6 modul.
- Chart.js dimuat via `@vite(['resources/assets/vendor/libs/chartjs/chartjs.js'])`; palet grafik memakai warna Sneat (`#696cff`, `#03c3ec`, `#71dd37`, `#ffab00`, `#8592a3`, `#ff3e1d`).

### 4.4 Riwayat Simulasi (`/calculator/riwayat`)

- Query repository `CalculatorScenarioRepository::paginated()`:
  - default 15 per halaman, dibatasi 10–100;
  - filter `search` pada `code`, `name`, `description`;
  - filter `status` (`saved`, `draft`, `archived` tersedia di UI; sistem saat ini hanya mengisi status `saved` saat create);
  - filter `module` (`full`, `cultivation`, `production`, `hpp`, `profit-bep`, `distribution` di UI);
  - urutan terbaru `created_at` lalu `id`;
  - eager load `creator`, `result`, `commodity`, `variety`, `grade`, `lot` dan `withCount('snapshots')`.
- Daftar menampilkan checkbox untuk memilih 2–6 skenario, tombol "Bandingkan" yang mengirim form ke `calculator.scenarios.compare` dengan nama otomatis `Perbandingan d/m/Y H:i`, tombol detail, duplikat (jika `canSimulate`), hapus (jika `canDeleteSimulation`), serta info modul, jumlah snapshot, komoditas/grade/LOT.
- Menampilkan daftar "Perbandingan Tersimpan" (10 perbandingan terakhir) dengan tautan lihat.

### 4.5 Detail Skenario (`/calculator/riwayat/{scenario}`)

- Menampilkan identitas skenario: dibuat oleh, tanggal dibuat, terakhir dihitung, `formula_version`, modul, jumlah snapshot, komoditas/klon/grade/LOT, petani/lahan, harga acuan global, kurs.
- Menampilkan tabel riwayat snapshot: versi, label, formula, penyimpan, waktu, potongan hash 12 karakter, tombol "Lihat versi" (`?snapshot={id}`).
- Menampilkan seluruh partial hasil (meta ringkasan + 6 section), termasuk kartu referensi harga acuan global dan status fallback.
- Aksi berdasarkan izin: "Buka & Ubah" (diarahkan ke modul sesuai `scenario->module`; `full` → halaman Harga Ceri), PDF/Excel/Cetak (`canExport`), Hapus (`canDeleteSimulation`), Duplikat (`canSimulate`), Hitung Ulang (`canEditParameter`), dan form "Gunakan Hasil Kalkulator dalam Penawaran" (`canUseInOffer`).
- Form penawaran menampilkan arah (sale/purchase), penerima, LOT opsional (default LOT skenario), kuantitas (default volume bulanan), harga satuan (default harga jual snapshot terpilih), mata uang default IDR, berlaku sampai (default +7 hari), catatan, dan checkbox konfirmasi eksplisit.

### 4.6 Perbandingan (`compare.blade.php`)

- POST `/calculator/riwayat/perbandingan` memvalidasi `scenario_ids` array 2–6 exists di `calculator_scenarios`.
- `CalculatorService::compare()` menyusun `metrics` (10 metrik), `columns` per skenario, dan `rendemen_comparison` per skenario.
- Bila `name` diisi, hasil perbandingan disimpan ke `calculator_comparisons` (`scenario_ids`, `comparison`, `notes`, `created_by`) dan ditampilkan banner "Perbandingan disimpan".
- Halaman menampilkan kartu ringkas per skenario, tabel "Matriks Perbandingan Metrik", dan tabel "Perbandingan Rendemen Ideal vs Konservatif" (rendemen ideal/konservatif, HPP ideal/konservatif, selisih HPP).
- GET `/calculator/riwayat/perbandingan/{comparison}` memuat ulang data tersimpan dan menampilkan halaman yang sama.

---

## 5. Parameter Master & Versioning

### 5.1 Struktur & Kategori

Model `CalculatorParameter` (menggunakan `LogsActivity`) memiliki kolom: `code` (unik), `name`, `category`, `basis`, `unit`, `value_type`, `current_value` (decimal 24,6), `source`, `effective_date`, `is_active`, `sort_order`, `notes`, timestamps.

Kategori (`CalculatorParameter::CATEGORIES`):

| Key | Label |
|---|---|
| `konversi` | Konversi & Default |
| `budidaya` | Budidaya |
| `panen` | Panen |
| `pascapanen` | Pascapanen & Pengolahan |
| `operasional` | Operasional Tetap |
| `pasar` | Pasar & Kurs |
| `distribusi` | Distribusi Nilai |

Basis perhitungan yang didukung dan divalidasi:

| Basis | Perilaku di Engine |
|---|---|
| `per_ha_cycle` | Nilai × luas lahan; untuk kategori `budidaya` (default fallback) |
| `per_tree` | Nilai × (pohon/ha × luas lahan); didukung di `budidaya` dan `panen` |
| `per_kg_ceri` | Nilai × produksi ceri total (kg); di `pascapanen` dikonversi ke per kg GB dengan dikali rasio rendemen |
| `per_kg_gb` | Biaya langsung per kg green bean (kategori pascapanen) |
| `per_month` | Biaya tetap bulanan (kategori operasional), dialokasikan per kg GB = total biaya bulanan / kapasitas bulanan |
| `percent_subtotal` | Persentase dari subtotal biaya pra-panen + panen per kg ceri; dihitung sebagai item premi terpisah |
| `value` | Nilai langsung (dipakai parameter konversi/distribusi) |
| `currency` | Parameter mata uang/kurs (kategori pasar) |

`value_type` pilihan form: `decimal`, `integer`, `percentage`, `currency` (disimpan sebagai metadata).

### 5.2 Daftar 32 Parameter Default (`CalculatorParameterSeeder`)

Seeder bersifat idempoten: parameter dengan `code` yang sudah ada hanya diperbarui metadata (`name`, `category`, `basis`, `unit`, `source`, `notes`, `sort_order`) tanpa menimpa `current_value`, sehingga perubahan admin tidak hilang saat seeder dijalankan ulang.

#### Kategori `konversi` (10)

| Code | Nama | Default | Satuan | Basis | Sumber |
|---|---|---:|---|---|---|
| `default_area_ha` | Luas lahan default | 1 | ha | value | Input default |
| `default_trees_per_ha` | Populasi pohon default | 1.600 | pohon/ha | value | Robusta B2 / Ceri merah B1 |
| `default_ceri_per_tree_kg` | Produksi ceri per pohon default | 3,75 | kg/pohon | value | Sheet3 B4/B3 |
| `default_rendemen_percent` | Rendemen ideal default | 20 | % | value | Greenbean B7/B10 |
| `rendemen_conservative_percent` | Rendemen konservatif | 18,18 | % | value | Greenbean E6/E10 |
| `default_target_margin_percent` | Target margin default | 10 | % | value | Robusta F41 |
| `default_monthly_capacity_gb_kg` | Kapasitas produksi green bean per bulan | 2.000 | kg/bulan | value | Greenbean B108 |
| `ceri_merah_multiplier` | Multiplier harga ceri merah | 2 | x | value | Robusta C17 / Lampung C19 |
| `ceri_reject_multiplier` | Multiplier harga ceri reject | 0,5 | x | value | Robusta C19 |
| `rounding_step_rp` | Pembulatan harga ceri | 500 | Rp | value | Robusta D17:D19 / Lampung D19:D21 |

#### Kategori `budidaya` (5) — total Rp21.000.000/ha/siklus

| Code | Nama | Default (Rp/ha/siklus) | Basis | Sumber |
|---|---|---:|---|---|
| `biaya_pemangkasan` | Pemangkasan (lepas panen & wiwilan) | 1.800.000 | per_ha_cycle | Ceri merah B15 |
| `biaya_pemupukan` | Pemupukan berimbang | 12.500.000 | per_ha_cycle | Ceri merah B51 |
| `biaya_penyiangan_rorak` | Penyiangan gulma & perawatan rorak | 2.880.000 | per_ha_cycle | Ceri merah B67 |
| `biaya_pht` | Pengendalian hama & penyakit terpadu (PHT) | 2.400.000 | per_ha_cycle | Ceri merah B88 |
| `biaya_penyusutan_alat` | Penyusutan alat & lainnya | 1.420.000 | per_ha_cycle | Sheet3 D13 |

#### Kategori `panen` (2) — total Rp5.500/kg ceri

| Code | Nama | Default | Satuan | Basis | Sumber |
|---|---|---:|---|---|---|
| `upah_petik_merah` | Upah petik merah selektif | 4.500 | Rp/kg ceri | per_kg_ceri | Sheet3 E17 |
| `angkut_sortir_awal` | Angkut kebun & sortir awal | 1.000 | Rp/kg ceri | per_kg_ceri | Sheet3 E18 / Ceri merah B115 |

#### Kategori `pascapanen` (5)

| Code | Nama | Default | Satuan | Basis | Sumber |
|---|---|---:|---|---|---|
| `sortasi_rambang` | Sortasi rambang & pencucian awal | 300 | Rp/kg ceri | per_kg_ceri | Greenbean B57/F32 |
| `penjemuran` | Tenaga kerja penjemuran & perawatan para-para | 600 | Rp/kg ceri | per_kg_ceri | Greenbean S74/F33 |
| `hulling_grading` | Jasa hulling & grading ayakan | 1.500 | Rp/kg GB | per_kg_gb | Greenbean I94/F34 |
| `sortasi_manual` | Sortasi manual (hand picking) | 500 | Rp/kg ceri | per_kg_ceri | Greenbean D103/F35 |
| `kemasan_simpan` | Kemasan simpan (inner plastik + karung goni) | 1.500 | Rp/kg GB | per_kg_gb | Greenbean F36 |

#### Kategori `operasional` (4) — total Rp6.000.000/bulan

| Code | Nama | Default (Rp/bulan) | Basis | Sumber |
|---|---|---:|---|---|
| `opex_penyusutan` | Penyusutan peralatan & fasilitas | 2.400.000 | per_month | Greenbean F111 |
| `opex_utilitas` | Utilitas listrik, air & bahan bakar | 1.200.000 | per_month | Greenbean F113 |
| `opex_mutu` | Pengujian mutu & sampel (QC) | 1.000.000 | per_month | Greenbean F115 |
| `opex_administrasi` | Administrasi, pencatatan & biaya tak terduga | 1.400.000 | per_month | Greenbean F117 |

#### Kategori `pasar` (4)

| Code | Nama | Default | Satuan | Basis | Sumber |
|---|---|---:|---|---|---|
| `default_london_price_usd_per_kg` | Harga London default | 2,666 | USD/kg | currency | Greenbean B2 |
| `default_exchange_rate_idr_usd` | Kurs default IDR/USD | 18.417 | Rp/USD | currency | Greenbean D2 |
| `default_differential_usd_per_kg` | Differential default | 0,8 | USD/kg | currency | Greenbean E2 |
| `default_greenbean_price_per_kg` | Asumsi harga green bean | 70.000 | Rp/kg GB | currency | Greenbean B26 |

#### Kategori `distribusi` (2)

| Code | Nama | Default | Satuan | Basis | Sumber |
|---|---|---:|---|---|---|
| `collector_fee_per_kg_ceri` | Jasa angkut/penanganan kolektor | 500 | Rp/kg ceri | per_kg_ceri | Grafik E9 |
| `koperasi_profit_share_percent` | Bagi hasil koperasi dari margin | 20 | % | value | Asumsi COFTRACE |

### 5.3 Versioning Parameter

Model `CalculatorParameter::booted()` menangani riwayat di `calculator_parameter_versions`:

- **Saat dibuat:** otomatis membuat versi `1` berisi nilai awal, `previous_value = null`, effective date, source, catatan `"Nilai awal parameter"`, `changed_by = Auth::id()`.
- **Saat di-update:** hanya membuat versi baru jika `current_value` berubah signifikan (`abs(selisih) >= 0.000001`). Versi baru = `max(version) + 1`, menyimpan nilai baru, nilai lama (`getOriginal`), effective date, source, catatan dari input `change_notes` (fallback `"Perubahan nilai parameter"`), dan `changed_by`.
- Perubahan metadata saja (nama, kategori, unit, catatan, status aktif) tidak membuat versi baru.
- Halaman edit menampilkan tabel "Riwayat Versi" lengkap (versi, nilai baru, nilai sebelumnya, tanggal efektif, sumber, catatan perubahan, pengubah, waktu) dan ringkasan "Versi aktif".
- Endpoint `GET /calculator/parameter/{parameter}/versions` mengembalikan JSON melalui `ResponseHelper::success($versions, ...)` dengan relasi `changedBy`.

### 5.4 CRUD & Validasi Parameter

- **Filter daftar:** `search` (code/name/source), `category`, `status` (`active`/`inactive`), pagination `per_page` 10–100 (default 15), urut `category`, `sort_order`, `name`.
- **Form tambah/ubah:** code (readonly saat edit, tidak diubah service), nama, kategori (7 pilihan), basis (8 pilihan), nilai, satuan, tanggal efektif, urutan, sumber, tipe nilai, toggle aktif, catatan/asumsi, dan khusus edit: alasan perubahan (`change_notes`).
- **Validasi (`CalculatorParameterRequest`):**
  - `code` wajib saat POST, nullable saat edit, regex `^[a-z0-9_]+$`, unik di `calculator_parameters` (ignore ID saat edit);
  - `name` required max 255;
  - `category` required in key `CATEGORIES`;
  - `basis` required in 8 basis;
  - `current_value` required numeric;
  - `unit` max 40; `source` max 255; `effective_date` date; `is_active` boolean; `sort_order` integer 0–9999; `notes` max 2000; `change_notes` max 500.
- **Penghapusan (`CalculatorParameterService::delete`):** jika parameter sudah punya riwayat versi (praktis selalu, karena versi 1 dibuat otomatis), parameter **dinonaktifkan** (`is_active = false`), bukan dihapus permanen. Hapus fisik hanya terjadi jika tidak ada versi. Pesan flash/JSON memakai frasa "dihapus/nonaktifkan".
- **Dampak penonaktifan:** repository `forEngine()` hanya memuat parameter aktif. Jika kode parameter inti nonaktif, engine melempar `RuntimeException` (`"Parameter kalkulator '{code}' belum tersedia atau nonaktif..."`) saat perhitungan.
- **Akses baca vs kelola:** pengguna dengan `calculator.parameters,read` bisa melihat daftar/form/versi. Form edit otomatis `fieldset disabled` dan tombol simpan/hapus disembunyikan bila tidak punya capability kelola. `GET parameter/create` hanya butuh izin baca, tetapi submit POST tetap ditolak 403 tanpa `calculator.cap.manage-parameters,create`.
- **Audit activity:** perubahan model `CalculatorParameter` juga dicatat oleh trait `LogsActivity`.

---

## 6. Input Skenario, Validasi & Integrasi Data Master

### 6.1 17 Input Numerik Skenario (`CalculatorService::INPUT_KEYS`)

| Key | Default berasal dari | Validasi (`CalculatorPreviewRequest`) | Keterangan |
|---|---|---|---|
| `area_ha` | `default_area_ha` (1) | numeric, min 0.0001, max 1.000.000 | Luas lahan (ha) |
| `trees_per_ha` | `default_trees_per_ha` (1600) | numeric, min 0.0001, max 100.000 | Populasi pohon/ha |
| `ceri_per_tree_kg` | `default_ceri_per_tree_kg` (3.75) | numeric, min 0.0001, max 100.000 | Produksi ceri/pohon (kg) |
| `rendemen_percent` | `default_rendemen_percent` (20) | numeric 0.01–80 | Rendemen ideal (%) |
| `conservative_rendemen_percent` | `rendemen_conservative_percent` (18.18) | numeric 0.01–80 | Rendemen konservatif (%) |
| `target_margin_percent` | `default_target_margin_percent` (10) | numeric -100–1000 | Target margin harga jual |
| `monthly_capacity_gb_kg` | `default_monthly_capacity_gb_kg` (2000) | numeric min 0.0001 | Kapasitas alokasi overhead |
| `monthly_production_kg` | sama dengan kapasitas default (2000) | numeric min 0 | Volume produksi bulanan untuk profit |
| `ceri_merah_multiplier` | `ceri_merah_multiplier` (2) | numeric 0–100 | Override multiplier ceri merah |
| `collector_fee_per_kg_ceri` | `collector_fee_per_kg_ceri` (500) | numeric min 0 | Jasa kolektor untuk distribusi |
| `koperasi_profit_share_percent` | `koperasi_profit_share_percent` (20) | numeric 0–100 | Bagi hasil koperasi dari margin |
| `assumed_greenbean_price` | `default_greenbean_price_per_kg` (70000) | numeric min 0 | Asumsi harga GB untuk implikasi harga ceri |
| `ceri_asalan_price` | kosong (dihitung) | numeric min 0 | Override eksplisit harga asalan |
| `ceri_merah_price` | kosong (dihitung) | numeric min 0 | Override eksplisit harga ceri merah |
| `ceri_reject_price` | kosong (dihitung) | numeric min 0 | Override eksplisit harga reject |
| `selling_price_per_kg_gb` | kosong (dihitung dari margin) | numeric min 0 | Override eksplisit harga jual |
| `differential_usd` | `default_differential_usd_per_kg` (0.8) | numeric -100–100 | Differential harga pasar |

Ditambah `inputs.overrides` berupa array `kode_parameter => angka` (validasi `nullable|array`, tiap nilai `nullable|numeric`). `CalculatorService::cleanInputs()` hanya menyimpan input yang numeric/valid dan mem-filter override numeric. Engine hanya menerapkan override jika kode ada di peta parameter aktif; kode asing diabaikan.

### 6.2 9 Tautan Data Master (`CalculatorService::LINK_KEYS`)

| Key | Validasi exists | Fungsi |
|---|---|---|
| `commodity_id` | `coffee_commodities,id` | Konteks komoditas; fallback pencarian global price & formula harga |
| `variety_id` | `clones,id` | Klon/varietas skenario |
| `grade_id` | `coffee_grades,id` | Grade kopi |
| `land_id` | `farmer_lands,id` | Prefill luas lahan/populasi (data tidak diubah) |
| `farmer_id` | `users,id` | Petani terkait |
| `lot_id` | `coffee_lots,id` | LOT traceability; juga dipakai saat membuat penawaran |
| `global_price_id` | `global_prices,id` | Harga acuan global terpilih |
| `exchange_rate_id` | `exchange_rates,id` | Kurs terpilih |
| `price_formula_id` | `price_formulas,id` | Formula harga acuan terpilih |

Controller `linksFromRequest()` mengambil key-key tersebut dari request jika terisi, dikonversi ke integer. Opsi dropdown di `CalculatorBaseController::commonViewData()` dibatasi untuk performa (lahan 200, LOT 100, harga global 30, kurs 30). Semua tautan hanya referensi; tidak mengubah data sumber.

### 6.3 Konteks Pasar (`CalculatorService::buildMarketContext`)

Urutan resolusi:

1. **Harga acuan global:** `global_price_id` → jika tidak ada dan ada `commodity_id`, ambil `GlobalPrice` aktif untuk komoditas itu (terbaru berdasarkan `effective_date`, `id`) → fallback `GlobalPrice` aktif terbaru → fallback parameter `default_london_price_usd_per_kg`.
2. **Kurs:** `exchange_rate_id` → fallback `ExchangeRate` USD terbaru (`rate_date`, `id`) → fallback rate lain terbaru → fallback parameter `default_exchange_rate_idr_usd`.
3. **Formula harga:** `price_formula_id` → jika tidak ada dan ada `commodity_id`, `PriceFormula` aktif komoditas tersebut terbaru → null.
4. **Differential:** input `differential_usd` skenario → fallback parameter `default_differential_usd_per_kg`.
5. `is_fallback = true` bila tidak ada `global_price` dan tidak ada `rate` yang ditemukan.
6. Jika formula tersedia, dihitung nilai konteks `price_formula_indicative = (price_per_kg_usd * kurs + processing_cost_per_kg + distribution_cost_per_kg) * (1 + margin_percent/100)`. Nilai ini disimpan di section `market_reference` sebagai konteks, bukan menggantikan harga jual.

---

## 7. Mesin Perhitungan & Formula (Formula Version 1.0)

Implementasi: `app/Services/Calculator/CalculatorEngine.php`. Engine menerima `inputs` (termasuk `overrides` dan `_market_context` dari service) dan `parameters` (map code → value/name/basis/unit/category/sort_order/latest_version). Engine tidak menyimpan data; semua output dikembalikan sebagai array.

### 7.1 Alur 9 Tahap Engine

#### Tahap 1 — Resolusi input & parameter efektif

- Nilai parameter efektif = nilai master, lalu ditimpa `inputs.overrides` bila kode cocok dan numeric.
- Input utama diambil dengan fallback ke parameter default dan batas aman:
  - `area_ha >= 0.0001`; `trees_per_ha >= 0.0001`; `ceri_per_tree_kg >= 0.0001`
  - `rendemen_percent` di-clamp 0,01–80; `conservative_rendemen_percent` di-clamp 0,01–80
  - `target_margin_percent` fallback `default_target_margin_percent`
  - `monthly_capacity_gb_kg >= 0.0001`; `monthly_production_kg >= 0` (default = kapasitas)
  - `ceri_merah_multiplier >= 0`; `ceri_reject_multiplier` dari parameter (>= 0)
  - `rounding_step_rp >= 1`
  - `collector_fee_per_kg_ceri >= 0`; `koperasi_profit_share_percent` 0–100
  - `assumed_greenbean_price >= 0`

#### Tahap 2 — Biaya budidaya & panen per kg ceri

- Produksi ceri/ha = `trees_per_ha × ceri_per_tree_kg`
- Produksi ceri total = `produksi_ceri_ha × area_ha`
- Parameter kategori `budidaya` diproses sesuai basis:
  - `per_ha_cycle`: `total = nilai × area_ha`; `per_kg_ceri = total / produksi_ceri_kg`
  - `per_tree`: `total = nilai × (trees_per_ha × area_ha)`; `per_kg_ceri = total / produksi_ceri_kg`
  - `per_kg_ceri`: `total = nilai × produksi_ceri_kg`; `per_kg_ceri = nilai`
  - `percent_subtotal`: dikumpulkan dulu ke `percentSubtotal`, tidak dihitung pada loop utama
- Parameter kategori `panen`:
  - `per_tree`: seperti di atas
  - selain itu dianggap `per_kg_ceri`: `per_kg_ceri = nilai`, `total = nilai × produksi_ceri_kg`
  - `percent_subtotal`: dikumpulkan
- Premi persentase (`percent_subtotal`) = `(pre_harvest_per_kg + harvest_per_kg) × total_persen / 100`; muncul sebagai item biaya tersendiri dengan total `premi_per_kg × produksi_ceri_kg`.
- Total biaya budidaya per kg ceri = `pre_harvest_per_kg + harvest_per_kg + premium_per_kg`
- Total biaya per ha = `total_cost_per_kg_ceri × produksi_ceri_kg`
- `monthly_cost_reference` pada section cultivation berisi `total_cost_per_ha` (nilai referensi, bukan pembagi profit).

#### Tahap 3 — Harga ceri asalan, merah, reject

- `asalan_raw = total_cost_per_kg_ceri`
- `asalan_price = input ceri_asalan_price` bila diisi; jika kosong `roundToStep(asalan_raw, rounding_step)`
- `ceri_merah_raw = asalan_raw × ceri_merah_multiplier`
- `ceri_merah_price = input ceri_merah_price` bila diisi; jika kosong `roundToStep(ceri_merah_raw, rounding_step)`
- `ceri_reject_raw = asalan_raw × ceri_reject_multiplier`
- `ceri_reject_price = input ceri_reject_price` bila diisi; jika kosong `roundToStep(asalan_price × ceri_reject_multiplier, rounding_step)`
- `roundToStep(v, step) = round(v / step) × step`
- Margin petani = `ceri_merah_price - total_cost_per_kg_ceri`; persentase = `margin / total_cost_per_kg_ceri × 100`

#### Tahap 4 — Produksi green bean & perbandingan rendemen

Untuk suatu pasangan `(rendemen%, harga ceri)`:

- `rasio = 1 / (rendemen% / 100)` (rendemen dibatasi 0,0001–0,8 di builder; praktis 0,01%–80% dari validasi)
- `bahan_baku_per_kg_gb = harga_ceri × rasio`
- Parameter kategori `pascapanen`:
  - basis `per_kg_ceri`: `per_kg_gb = nilai × rasio`
  - basis lain (`per_kg_gb`): `per_kg_gb = nilai`
- `biaya_proses_variabel = Σ per_kg_gb` seluruh item pascapanen
- `overhead_per_kg_gb = total_biaya_operasional_bulanan / monthly_capacity_gb_kg`
- `processing_total = biaya_proses_variabel + overhead_per_kg_gb`
- `hpp_per_kg_gb = bahan_baku_per_kg_gb + processing_total`
- Turunan tambahan yang disimpan: `output_from_1_ton_ceri_kg = 1000 × rendemen`, `cost_1_ton_ceri = 1000 × harga_ceri + biaya_proses_variabel × 1000 × rendemen + fixed_cost_per_month`, `assumed_greenbean_price`, `implied_ceri_price_from_gb = assumed_greenbean_price × rendemen`.

Perbandingan rendemen:

- `ideal` = builder memakai `rendemen_percent` dan `ceri_merah_price`
- `conservative` = builder memakai `conservative_rendemen_percent` dan `ceri_merah_price`
- `difference` = nilai konservatif dikurangi ideal untuk rasio, bahan baku, total biaya proses, HPP, dan harga jual
- Harga jual ideal/konservatif di comparison = `hpp_per_kg_gb × (1 + target_margin% / 100)`
- Catatan engine: `"Perbandingan dihitung ulang dari komponen rumus yang sama (bukan angka statis)."`
- `production` utama memakai rendemen ideal.

#### Tahap 5 — HPP & Harga Jual

- `target_margin_percent` = input atau fallback parameter default.
- `selling_price_per_kg_gb` = input eksplisit bila diisi; jika kosong `hpp_per_kg_gb × (1 + target_margin / 100)`
- `margin_amount = selling_price - hpp_per_kg_gb`
- `actual_margin_percent = margin_amount / hpp_per_kg_gb × 100` (0 bila HPP 0)
- Warning bila `selling_price <= 0`: `"Harga jual harus lebih besar dari 0."`
- Warning bila `target_margin < 0`: `"Target margin negatif menghasilkan harga jual di bawah HPP."`

#### Tahap 6 — Profit & BEP

- `biaya_variabel_per_kg = bahan_baku_per_kg_gb + biaya_proses_variabel`
- `contribution_margin_per_kg = selling_price - biaya_variabel_per_kg`
- `fixed_cost_per_month = Σ parameter operasional` (default Rp6.000.000)
- Jika `contribution_margin_per_kg > 0`:
  - `bep_units_kg = fixed_cost / contribution_margin_per_kg`
  - `bep_revenue = bep_units_kg × selling_price`
- Jika tidak: `bep_units_kg = null`, `bep_revenue = null`, warning `"Harga jual tidak melebihi biaya variabel per kg green bean; BEP unit tidak dapat dihitung."`, status `unavailable`.
- `monthly_volume = monthly_production_kg` (default = kapasitas)
- `revenue = selling_price × monthly_volume`
- `total_variable_cost = biaya_variabel_per_kg × monthly_volume`
- `total_cost = total_variable_cost + fixed_cost`
- `profit_monthly = revenue - total_cost`
- `profit_annual = profit_monthly × 12`
- `profit_per_kg = profit_monthly / monthly_volume` (0 bila volume 0)
- `margin_of_safety_kg = monthly_volume - bep_units_kg` (null bila BEP tidak tersedia)
- `margin_of_safety_percent = margin_of_safety_kg / monthly_volume × 100` (null bila tidak tersedia/volume 0)
- Status: `break_even` bila `abs(profit_monthly) < 0.01`; `profit` bila > 0; `loss` bila < 0; dipaksa `unavailable` bila BEP null.

#### Tahap 7 — Distribusi Nilai

Basis: persentase dihitung terhadap **harga jual per kg green bean** (nilai akhir rantai pasok).

- `rasio = 1 / rendemen_ideal`
- `raw_total = bahan_baku_per_kg_gb` (= harga ceri merah × rasio)
- **Kolektor** = `min(max(0, collector_fee_per_kg_ceri × rasio), raw_total)`
- **Petani** = `max(0, raw_total - kolektor)`
- `total_margin = selling_price - hpp_per_kg_gb`
- **Koperasi** = `total_margin > 0 ? total_margin × koperasi_profit_share_percent / 100 : 0`
- **Prosesor** = `biaya_proses_variabel + overhead_per_kg_gb + (total_margin - koperasi)`
- Persentase tiap komponen = `amount / selling_price × 100`
- Total `sum_amount` dan `sum_percent` dihitung dari keempat komponen; secara matematis jumlah amount = harga jual dan jumlah persen = 100%.
- Section menyimpan `basis`, `components` (label, amount, percent, definition), `collector_fee_per_kg_ceri`, `koperasi_profit_share_percent`, `sum_amount`, `sum_percent`.

#### Tahap 8 — Konteks Harga Acuan Global

Dari `_market_context` (lihat 6.3) atau parameter pasar fallback:

- `price_unit` kg/lb; jika `lb`, `price_per_kg_usd = harga_london × 2.20462` (konstanta `LB_PER_KG` di engine)
- `base_idr_per_kg = price_per_kg_usd × kurs`
- `differential_idr_per_kg = differential_usd × kurs`
- `reference_price_idr_per_kg = base_idr_per_kg + differential_idr_per_kg`
- `indicative_greenbean_price_idr_per_kg = reference_price_idr_per_kg + processing_total_per_kg_gb`
- `difference_vs_selling_price = selling_price - indicative_greenbean_price_idr_per_kg`
- Menyimpan metadata sumber: `global_price_id/source/effective_date`, `exchange_rate_id/date`, `price_formula_id/name/indicative`, `is_fallback`.

#### Tahap 9 — Ringkasan (`summary`) & Struktur Output

Ringkasan berisi: `total_farm_cost_per_kg_ceri`, `harga_ceri_merah`, `harga_ceri_asalan`, `harga_ceri_reject`, `hpp_per_kg_gb`, `selling_price_per_kg_gb`, `profit_monthly`, `profit_annual`, `bep_units_kg`, `bep_revenue`, `value_petani_percent`, `value_kolektor_percent`, `value_prosesor_percent`, `value_koperasi_percent`.

Struktur hasil lengkap:

```text
{
  formula_version, calculated_at, warnings[],
  summary { ... },
  sections {
    cultivation { area_ha, trees_per_ha, ceri_per_tree_kg, production_ceri_kg_per_ha, production_ceri_kg,
                  pre_harvest_total, pre_harvest_per_kg_ceri, harvest_per_kg_ceri, premium_percent,
                  premium_per_kg_ceri, total_cost_per_kg_ceri, total_cost_per_ha, monthly_cost_reference, items[] },
    ceri_price { asalan_raw, asalan_price, ceri_merah_raw, ceri_merah_price, ceri_merah_multiplier,
                 ceri_reject_raw, ceri_reject_price, ceri_reject_multiplier, rounding_step,
                 farmer_profit_per_kg, farmer_margin_percent },
    production { rendemen_percent, rendemen_ratio, ceri_price, raw_material_per_kg_gb,
                 variable_processing_per_kg_gb, fixed_cost_per_month, monthly_capacity_gb_kg,
                 overhead_per_kg_gb, processing_total_per_kg_gb, hpp_per_kg_gb,
                 output_from_1_ton_ceri_kg, cost_1_ton_ceri, assumed_greenbean_price,
                 implied_ceri_price_from_gb, items[] },
    rendemen_comparison { ideal, conservative, difference, notes },
    hpp { target_margin_percent, margin_amount, actual_margin_percent, raw_material_per_kg_gb,
          variable_processing_per_kg_gb, overhead_per_kg_gb, processing_total_per_kg_gb,
          hpp_per_kg_gb, selling_price_per_kg_gb },
    profit_bep { selling_price_per_kg_gb, variable_cost_per_kg_gb, contribution_margin_per_kg_gb,
                 fixed_cost_per_month, monthly_volume_kg, bep_units_kg, bep_revenue, revenue,
                 variable_cost_total, fixed_cost_total, total_cost, profit_monthly, profit_annual,
                 profit_per_kg, margin_of_safety_kg, margin_of_safety_percent, status },
    distribution { basis, total_value_per_kg_gb, components { petani, kolektor, prosesor, koperasi },
                   collector_fee_per_kg_ceri, koperasi_profit_share_percent, sum_amount, sum_percent },
    market_reference { ... }
  }
}
```

### 7.2 Contoh Angka Baseline (Parameter Default, Tanpa Input)

Diverifikasi oleh `CalculatorTests` dan sesuai audit:

| Metrik | Nilai |
|---|---:|
| Produksi ceri (1 ha × 1600 pohon × 3,75 kg) | 6.000 kg |
| Pra-panen per kg ceri (Rp21.000.000 / 6.000) | Rp3.500 |
| Panen per kg ceri (4.500 + 1.000) | Rp5.500 |
| Total biaya budidaya per kg ceri | Rp9.000 |
| Harga ceri asalan | Rp9.000 |
| Harga ceri merah (×2, pembulatan Rp500) | Rp18.000 |
| Harga ceri reject (×0,5) | Rp4.500 |
| Rasio rendemen ideal 20% | 5:1 |
| Bahan baku per kg GB (18.000 × 5) | Rp90.000 |
| Biaya proses variabel per kg GB ((300+600+500)×5 + 1.500 + 1.500) | Rp10.000 |
| Overhead tetap per kg GB (6.000.000 / 2.000) | Rp3.000 |
| Total biaya proses per kg GB | Rp13.000 |
| HPP per kg GB | Rp103.000 |
| Harga jual dengan margin 10% | Rp113.300 |
| Biaya variabel per kg GB (90.000 + 10.000) | Rp100.000 |
| Contribution margin per kg GB | Rp13.300 |
| Biaya tetap per bulan | Rp6.000.000 |
| BEP unit (6.000.000 / 13.300) | ±451,13 kg GB |
| Omzet BEP (BEP unit × 113.300) | ±Rp51.112.782 |
| Omzet bulanan (113.300 × 2.000 kg) | Rp226.600.000 |
| Total biaya bulanan (100.000 × 2.000 + 6.000.000) | Rp206.000.000 |
| Laba bulanan | Rp20.600.000 |
| Status profit | `profit` |
| Distribusi: Petani / Kolektor / Prosesor / Koperasi | Rp87.500 (77,23%) / Rp2.500 (2,21%) / Rp21.240 (18,75%) / Rp2.060 (1,82%) |
| Rendemen konservatif 18,18% (rasio ±5,5:1) | Biaya proses ±Rp13.700; HPP ±Rp112.711; selisih HPP ±Rp9.711 |
| Harga acuan indikatif default | (2,666 + 0,8) × 18.417 = Rp63.833,32 + proses 13.000 = Rp76.833,32/kg GB |

Audit `docs/CALCULATOR_FORMULA_AUDIT.md` mendokumentasikan normalisasi terhadap workbook `Robusta.xlsx`: pemisahan biaya per kg vs biaya periode, penurunan biaya proses 5,5:1 dari komponen (selisih Rp200 vs angka manual workbook), penggantian angka distribusi statis dengan komponen aktual, dan penggunaan harga acuan global sebagai konteks indikatif.

---

## 8. Persistensi, Skenario, Snapshot & Audit

### 8.1 Skema Tabel

| Tabel | Kolom Penting | Relasi / Catatan |
|---|---|---|
| `calculator_parameters` | `code` unique, `name`, `category`, `basis`, `unit`, `value_type`, `current_value` decimal(24,6), `source`, `effective_date`, `is_active`, `sort_order`, `notes` | Index `(category, is_active)` |
| `calculator_parameter_versions` | `parameter_id` FK cascade, `version`, `value`, `previous_value`, `effective_date`, `source`, `notes`, `changed_by` FK users nullOnDelete | Unique `(parameter_id, version)` |
| `calculator_scenarios` | `code` unique, `name`, `description`, `module`, `status` default `saved`, 9 FK data master nullOnDelete, `inputs` JSON, `formula_version`, `last_calculated_at`, `created_by`, `updated_by`, `deleted_at` | SoftDeletes, LogsActivity, index `(created_by, created_at)` & `(status, module)` |
| `calculator_results` | `scenario_id` unique FK cascade, `result` JSON, `parameter_snapshot_hash`, kolom ringkasan numeric (`total_farm_cost_per_kg_ceri`, `harga_ceri_merah`, `hpp_per_kg_gb`, `selling_price_per_kg_gb`, `profit_monthly`, `bep_units_kg`, `bep_revenue`), `calculated_at`, `calculated_by` | Satu baris hasil terbaru per skenario (`updateOrCreate`) |
| `calculator_result_snapshots` | `scenario_id` FK cascade, `version`, `label`, `inputs` JSON, `parameters` JSON, `formula_version`, `result` JSON, `snapshot_hash`, `saved_by` | Unique `(scenario_id, version)`, index `snapshot_hash` |
| `calculator_cost_items` | `scenario_id` FK cascade, `snapshot_id` FK nullOnDelete, `parameter_code`, `code`, `name`, `category`, `basis`, `quantity`, `unit`, `unit_cost`, `amount_per_unit`, `total_amount`, `sort_order` | Index `(scenario_id, category)` dan `snapshot_id` |
| `calculator_comparisons` | `name`, `scenario_ids` JSON, `comparison` JSON, `notes`, `created_by` | Menyimpan hasil perbandingan bernama |
| `offers` (tambahan) | `calculator_scenario_id` FK nullOnDelete, `calculator_snapshot_id` FK nullOnDelete | Relasi `Offer::calculatorScenario()` dan `Offer::calculatorSnapshot()` |

### 8.2 Alur Simpan Skenario (`CalculatorService::saveScenario`)

1. Dibungkus `DB::transaction`.
2. Membersihkan `inputs` dan `links`.
3. Jika skenario baru: generate kode `KALK-YYYYMMDD-####` (urutan 4 digit, mengecek juga data terhapus), set `status = saved`, `created_by`, `updated_by`, `formula_version`.
4. Jika update: `updated_by` diisi, update metadata dan input.
5. Memanggil `calculateAndPersist($scenario, $snapshotLabel)`.

`calculateAndPersist`:

1. Membangun `links` dari kolom FK skenario, memanggil `preview(inputs, links)`.
2. Menghitung `parameter_snapshot_hash = sha256(json_encode(map code => value, sorted))`.
3. `CalculatorResult::updateOrCreate(['scenario_id' => ...])` dengan hasil JSON, hash, kolom ringkasan, `calculated_at = now()`, `calculated_by`.
4. Membuat snapshot baru: `version = max(version) + 1`, label default `Snapshot v{version}`, `inputs` = input skenario + `_market_context` dari hasil `market_reference`, `parameters` = map code → `{value, version, name, unit, basis, category}`, `formula_version`, `result`, `snapshot_hash = sha256(paramHash + json_encode(result))`, `saved_by`.
5. `persistCostItems`: menghapus seluruh `calculator_cost_items` milik skenario lalu insert ulang:
   - item hasil `cultivation.items` (kategori asli budidaya/panen);
   - item hasil `production.items` (kategori `pascapanen`);
   - parameter aktif kategori `operasional` dengan `amount_per_unit = nilai / kapasitas` dan `total_amount = nilai`.
6. Update skenario: `formula_version`, `last_calculated_at`.
7. Refresh dan load `result`, `latestSnapshot`, `snapshots`.

### 8.3 Operasi Skenario Lain

- **Hitung ulang** (`recalculateScenario`): memakai input dan tautan skenario saat ini, parameter master terbaru, lalu `calculateAndPersist` dengan label default `"Hitung ulang dengan parameter terbaru"`. Menambah snapshot baru; snapshot lama tidak berubah.
- **Duplikat** (`duplicateScenario`): membuat skenario baru dengan nama `"{nama} (Salinan)"`, menyalin deskripsi, modul, input, dan 9 tautan; label snapshot `"Duplikasi dari {kode sumber}"`; kode baru; snapshot versi 1.
- **Hapus** (`deleteScenario`): soft delete skenario (`deleted_at`); data result/snapshot/cost item tetap tersimpan di database, skenario hilang dari query default.
- **Update via form modul**: `saveScenario` dengan objek skenario yang ada, label snapshot default dari request atau `"Perubahan skenario"`, lalu membuat snapshot baru.
- **Skenario tanpa hasil**: skenario selalu dibuat melalui `saveScenario` yang langsung menghitung, sehingga normalnya selalu ada result & minimal satu snapshot. Export membalas 422 `"Skenario belum memiliki hasil perhitungan."` bila result tidak ditemukan.

### 8.4 Audit & Immutabilitas

- Snapshot menyimpan **input + nilai & versi parameter + versi formula + hasil + hash** sehingga hasil lama dapat direproduksi walau parameter master berubah.
- Perubahan parameter setelah snapshot tidak mengubah snapshot lama (diverifikasi test: v1 tetap margin 10%, v2 setelah update parameter margin 15%).
- Model `CalculatorScenario` dan `CalculatorParameter` memakai trait `LogsActivity` (activity log otomatis untuk created/updated/deleted). Model result/snapshot/cost item/comparison tidak memakai `LogsActivity`; jejak audit utamanya adalah snapshot dan hash.
- `CalculatorParameterVersion` `changed_by` menyimpan pengguna yang mengubah nilai parameter.

---

## 9. Riwayat, Perbandingan, Ekspor & Cetak

### 9.1 Perbandingan Skenario

- Dibatasi 2–6 skenario per perbandingan (`CalculatorComparisonRequest`).
- 10 metrik yang dibandingkan:
  1. `total_farm_cost_per_kg_ceri` — Biaya Budidaya / kg Ceri
  2. `harga_ceri_merah` — Harga Ceri Merah / kg
  3. `raw_material_per_kg_gb` — Bahan Baku / kg GB
  4. `variable_processing_per_kg_gb` — Biaya Proses Variabel / kg GB
  5. `overhead_per_kg_gb` — Overhead Tetap / kg GB
  6. `hpp_per_kg_gb` — HPP / kg GB
  7. `selling_price_per_kg_gb` — Harga Jual / kg GB
  8. `profit_monthly` — Laba Bulanan
  9. `bep_units_kg` — BEP (kg)
  10. `bep_revenue` — Omzet BEP
- Data diambil dari `scenario->result->result` (hasil terbaru, bukan snapshot historis tertentu).
- Ringkasan rendemen per skenario memuat rendemen ideal/konservatif dari input dan HPP ideal/konservatif dari hasil.
- Jika request mengirim `name`, `CalculatorComparison` disimpan; jika tidak (mis. JSON tanpa name), perbandingan hanya dikembalikan tanpa disimpan.
- Halaman riwayat menampilkan 10 perbandingan tersimpan terakhir.

### 9.2 Ekspor PDF

- Route `GET /calculator/riwayat/{scenario}/export/pdf?snapshot={id opsional}`.
- Resolusi data: `resolveExportData` memuat skenario + result + snapshots + creator + relasi komoditas/grade/LOT; memvalidasi akses lihat; memilih snapshot dari query (harus milik skenario) atau snapshot terbaru, fallback ke `scenario->result`; 422 bila tidak ada hasil.
- Render Blade `pages.calculator.pdf` via `Barryvdh\DomPDF\Facade\Pdf` (`barryvdh/laravel-dompdf`), kertas A4 portrait, nama file `kalkulator-{code}.pdf`.
- Isi PDF: header identitas (nama, kode, dibuat oleh, formula/snapshot, tanggal cetak, komoditas/LOT, keterangan), peringatan validasi, ringkasan 6 kartu, 7 bagian (budidaya, harga ceri, produksi & rendemen, HPP & harga jual, profit & BEP, distribusi nilai, referensi harga acuan global), footer hash snapshot dan referensi audit.
- Gaya PDF memakai palet COFTRACE: forest `#183D2B`, coffee `#6F4E37`, cream `#F5F0E8`, background `#FAF9F6`, dark `#382015`, font DejaVu Sans/Serif.

### 9.3 Ekspor Excel

- Route `GET /calculator/riwayat/{scenario}/export/excel?snapshot={id opsional}`, nama file `kalkulator-{code}.xlsx`.
- `CalculatorScenarioExport` implementasi `FromArray`, `WithHeadings`, `ShouldAutoSize`, `WithStyles`, `WithTitle`; judul sheet `"Kalkulator Kopi"`; heading `Bagian | Komponen | Nilai | Keterangan`.
- Baris mencakup: identitas skenario, 7 ringkasan, biaya budidaya per item + subtotal + total, harga ceri, rendemen & item proses + HPP, perbandingan rendemen, HPP & margin, profit & BEP, distribusi nilai, harga acuan, dan daftar peringatan.
- Baris heading pertama di-style bold putih dengan fill hijau `#183D2B`.

### 9.4 Cetak (Print)

- Route `GET /calculator/riwayat/{scenario}/cetak?snapshot={id opsional}` merender view standalone `pages.calculator.print` (tanpa layout Sneat) dengan tombol toolbar "Kembali ke Detail Skenario" dan "Cetak Sekarang" (`window.print()`), toolbar disembunyikan saat `@media print`.
- Konten sama dengan PDF (7 bagian + ringkasan + footer hash). Gaya memakai palet COFTRACE dengan font Georgia untuk heading dan Inter/Segoe UI untuk body.
- Pemilihan snapshot mengikuti logika yang sama dengan PDF/Excel, termasuk validasi akses dan 422 bila belum ada hasil.

---

## 10. Integrasi Penawaran (`offers`)

Alur "Gunakan Hasil Kalkulator dalam Penawaran":

1. User membuka detail skenario dan memilih snapshot (default snapshot terpilih di halaman), mengisi form penawaran: arah `sale`/`purchase`, penerima (`receiver_id`), LOT opsional, komoditas opsional (tidak tampil di form; diambil dari skenario bila ada), kuantitas, harga satuan (default harga jual snapshot), mata uang, berlaku sampai, catatan, dan **wajib mencentang konfirmasi eksplisit**.
2. Route `POST /calculator/riwayat/{scenario}/gunakan-penawaran`, middleware `calculator.cap.use-in-offer,create`, validasi `CalculatorUseInOfferRequest`:
   - `confirmed` wajib `accepted` (form mengirim nilai `1`); pesan `"Anda harus mencentang konfirmasi eksplisit sebelum menggunakan hasil kalkulator."`
   - `snapshot_id` nullable exists di `calculator_result_snapshots`;
   - `direction` required in `purchase,sale`;
   - `receiver_id` required exists users;
   - `lot_id`, `commodity_id`, `variety_id`, `grade_id` nullable exists;
   - `quantity_kg` required numeric min 0.01;
   - `unit_price` nullable numeric min 0;
   - `currency` nullable string max 10;
   - `valid_until` nullable date after_or_equal today;
   - `notes` nullable string max 2000.
3. Controller memeriksa `authorizeScenarioView` (pemilik atau `view-all-history`).
4. `CalculatorService::createOfferFromScenario`:
   - `abort_unless($confirmed, 422, ...)`;
   - memilih snapshot dari `snapshot_id` dan memastikan snapshot milik skenario (422 jika bukan); jika kosong ambil snapshot pertama skenario; jika skenario belum punya snapshot, hitung dulu dan buat snapshot label `"Snapshot sebelum penawaran"`;
   - `unit_price` default = `snapshot.result.summary.selling_price_per_kg_gb`;
   - LOT default dari `scenario->lot_id`; komoditas default dari `scenario->commodity_id`; wajib salah satu ada, jika tidak 422 `"Tautkan skenario ke komoditas atau LOT terlebih dahulu sebelum membuat penawaran."`;
   - data offer: `direction`, `receiver_id`, `lot_id`, `commodity_id`, `variety_id`/`grade_id` dari request atau skenario, `quantity_kg`, `unit_price`, `currency` default IDR, `valid_until`, `notes` default `"Dibuat dari skenario kalkulator {code} snapshot v{version}"`, `offerer_id = Auth::id()`, `calculator_scenario_id`, `calculator_snapshot_id`;
   - memanggil `OfferService::create()` → generate kode `OFR-YYYYMMDD-####`, total = `quantity_kg × unit_price`, status default `pending`, jika ada `lot_id` maka `commodity_id/variety_id/grade_id` diisi dari LOT bila kosong.
5. Respon redirect ke `offers.show` dengan flash sukses, atau JSON `{offer_id, redirect}`.
6. Penawaran tidak mengubah stok/transaksi sampai diterima melalui alur penawaran yang sudah ada (`OfferService::accept` membuat transaksi, item transaksi, transfer stok, dan notifikasi).
7. Relasi `CalculatorScenario::offers()` (`hasMany Offer`) dan `Offer::calculatorScenario()` / `Offer::calculatorSnapshot()` tersedia di model.
8. Catatan UI saat ini: halaman detail penawaran (`resources/views/pages/offers/show.blade.php`) belum menampilkan tautan skenario/snapshot kalkulator; datanya tersimpan di database dan dapat diakses lewat relasi model.

---

## 11. RBAC, Menu & Kepemilikan Data

### 11.1 Struktur Menu

Disiapkan oleh `CalculatorMenuSeeder` (idempoten `updateOrInsert`):

- Parent: slug `calculator`, nama "Kalkulator Kopi", icon `ri-calculator-line`, path null, order 9, aktif.
- 9 child aktif:
  1. `calculator.dashboard` — Dashboard Kalkulator — `calculator` — `ri-dashboard-3-line`
  2. `calculator.cultivation` — Biaya Budidaya — `calculator/biaya-budidaya` — `ri-plant-line`
  3. `calculator.ceri-price` — Harga Ceri — `calculator/harga-ceri` — `ri-price-tag-3-line`
  4. `calculator.production` — Produksi Green Bean — `calculator/produksi-green-bean` — `ri-seedling-line`
  5. `calculator.hpp` — HPP & Harga Jual — `calculator/hpp-harga-jual` — `ri-money-dollar-circle-line`
  6. `calculator.profit-bep` — Profit & BEP — `calculator/profit-bep` — `ri-line-chart-line`
  7. `calculator.distribution` — Distribusi Nilai — `calculator/distribusi-nilai` — `ri-pie-chart-2-line`
  8. `calculator.history` — Riwayat Simulasi — `calculator/riwayat` — `ri-history-line`
  9. `calculator.parameters` — Pengaturan Parameter — `calculator/parameter` — `ri-settings-4-line`
- 7 kapabilitas tersembunyi (`is_active = false`, `parent_id = null`, order 90–96):
  - `calculator.cap.simulate` — Buat Simulasi
  - `calculator.cap.edit-parameter` — Ubah Parameter Skenario
  - `calculator.cap.delete-simulation` — Hapus Simulasi
  - `calculator.cap.manage-parameters` — Kelola Parameter Master
  - `calculator.cap.view-all-history` — Lihat Semua Riwayat
  - `calculator.cap.export` — Ekspor Laporan
  - `calculator.cap.use-in-offer` — Gunakan Hasil di Penawaran

Sidebar memakai pivot `role_menu` (`can_read`); menu kapabilitas `is_active=false` tidak tampil di sidebar tetapi tetap dipakai pengecekan `hasPermission($slug, $action)`.

### 11.2 Matriks Hak Akses Bawaan Seeder

| Role | Menu terlihat (`can_read`) | Simulasi (`cap.simulate`) | Edit skenario (`cap.edit-parameter`) | Hapus (`cap.delete-simulation`) | Kelola parameter (`cap.manage-parameters`) | Lihat semua riwayat | Ekspor | Pakai di penawaran |
|---|---|---|---|---|---|---|---|---|
| `super-admin`, `admin` | Semua child | C,R | C,R,U | C,R,U,D | C,R,U,D | R | R | C,R |
| `user` | Semua child | C,R | C,R,U | `can_create=false`, R,U,D=true | — | — | R | C,R |
| `prosesor`, `cooperative` | Semua child | C,R | C,R,U | `can_create=false`, R,U,D=true | — | R | R | C,R |
| `farmer`, `kelompok`, `collector`, `exporter`, `buyer` | Semua child | C,R | C,R,U | — | — | — | R | Hanya `kelompok`, `collector`, `exporter`, `buyer` (C,R); `farmer` tidak |
| `visitor` | — | — | — | — | — | — | — | — |

Keterangan: `C=create`, `R=read`, `U=update`, `D=delete`. Middleware `check.permission` dipanggil dengan aksi eksplisit (mis. `calculator.cap.simulate,create`, `calculator.cap.delete-simulation,delete`) sehingga nilai action tersebut yang dicek. Role dengan `can_read` menu child mendapat akses halaman GET; capability tambahan menentukan aksi.

### 11.3 Aturan Kepemilikan & Otorisasi Skenario

- `authorizeScenarioView($scenario)` (dipakai show, resolveScenario, export/print, useInOffer, duplicate): pemilik (`created_by == auth id`) **atau** pemegang `calculator.cap.view-all-history` (read). Selain itu 403 `"Anda tidak memiliki izin melihat skenario milik pengguna lain."` (pesan khusus di method; default 403 untuk tanpa user).
- `authorizeScenarioEdit($scenario)` (update, recalculate, destroy): pemilik **atau** pemegang `calculator.cap.view-all-history` (read). Selain itu 403 `"Anda tidak memiliki izin mengubah skenario milik pengguna lain."`
- Daftar riwayat (`scenarios.index`) difilter `created_by` kecuali `view-all-history`.
- Dashboard difilter `created_by` kecuali `view-all-history`; total snapshot ikut filter tersebut.
- **Catatan:** daftar perbandingan tersimpan (`CalculatorComparison`) di halaman riwayat diambil 10 terakhir tanpa scope pembuat; halaman `showComparison` juga tidak memanggil otorisasi kepemilikan (siapa pun dengan `calculator.history,read` bisa membuka perbandingan tersimpan). Ini konsisten dengan semangat berbagi histori untuk role pemegang izin, tetapi perlu diketahui bila ingin pembatasan per pengguna.

### 11.4 Pengecekan Izin di UI

`CalculatorBaseController::commonViewData()` menyediakan flag: `canSimulate`, `canEditParameter`, `canDeleteSimulation`, `canManageParameters` (salah satu create/update/delete), `canViewAllHistory`, `canExport`, `canUseInOffer`. Flag ini menyembunyikan/menonaktifkan tombol/form sesuai kapabilitas, sementara middleware dan controller tetap menjadi penjaga utama.

Sidebar aktif state: `verticalMenu.blade.php` mengumpulkan seluruh path menu (`collectMenuPaths`, `$GLOBALS['sidebarMenuPaths']`) lalu mencocokkan path dengan aturan exact/segment agar path pendek `calculator` tidak tetap aktif saat berada di submenu seperti `/calculator/harga-ceri`; edit parameter `/calculator/parameter/{id}/edit` tetap menyorot menu Pengaturan Parameter.

---

## 12. UI/UX, Tema & Komponen

### 12.1 Halaman Admin (Sneat)

- Seluruh halaman kalkulator di bawah layout `layouts/layoutMaster` dan menyisipkan `pages.calculator.partials.styles` ke section `page-style`.
- CSS inline `.calc-app` memetakan variabel ke token Bootstrap/Sneat: `--calc-primary` (`--bs-primary`), border, muted, heading, card bg/shadow. Komponen:
  - `.calc-hero` header halaman dengan breadcrumb, judul, subtitle, tombol aksi;
  - `.calc-card` card dengan header/body;
  - `.calc-metric` kartu metrik/KPI;
  - `.calc-badge` varian `forest`, `warn`, `danger`;
  - `.calc-table` tabel responsif dengan kolom `.num` dan `.total-row`;
  - `.calc-form-actions`, `.calc-kv`, `.calc-note`, `.calc-empty`;
  - `.calc-chart-wrap` container Chart.js;
  - tombol loading `.is-loading` + `.calc-spinner` dengan animasi `calc-spin`.
- Chart dashboard memakai palet Sneat (bukan palet landing publik); print/PDF tetap memakai palet COFTRACE.
- Responsif: `table-responsive`, grid Bootstrap (`col-md-*`, `col-xl-*`), media query `max-width: 767px` menyesuaikan padding card, tombol form full-width, tinggi minimum grafik 240px.
- Komponen form memakai class Bootstrap `form-control`, `form-select`, `form-check`, `is-invalid`, `invalid-feedback`, `fieldset disabled`, `@error`.
- Aksesibilitas dasar: label `for` pada input, `aria-label` pada checkbox perbandingan, `role="progressbar"` dengan `aria-valuenow/min/max`, tombol `title`.

### 12.2 JavaScript Halaman

- `partials/scripts.blade.php`:
  - loading state semua form `[data-calc-form]` dengan label `data-loading-text`;
  - prefill lahan/petani dari JSON `#calc-prefill-data` (dibagi via `scenario-meta`).
- Script tambahan `cultivation.blade.php`: kalkulasi live estimasi produksi ceri (`area × pohon/ha × ceri/pohon`) ke `#estimate_ceri_preview`.
- Dashboard: 5 inisialisasi Chart.js, formatting rupiah via `Intl.NumberFormat('id-ID')`, tooltip khusus (persentase distribusi & total).

### 12.3 Daftar File View Kalkulator

- Halaman utama: `dashboard.blade.php`, `cultivation.blade.php`, `ceri-price.blade.php`, `production.blade.php`, `hpp.blade.php`, `profit-bep.blade.php`, `distribution.blade.php`
- Riwayat: `history/index.blade.php`, `history/show.blade.php`, `history/compare.blade.php`
- Parameter: `parameters/index.blade.php`, `parameters/create.blade.php`, `parameters/edit.blade.php`, `parameters/partials/form.blade.php`
- Partial: `partials/styles.blade.php`, `partials/scripts.blade.php`, `partials/scenario-meta.blade.php`, `partials/overrides.blade.php`, `partials/result-meta.blade.php`, `partials/result-cultivation.blade.php`, `partials/result-ceri-price.blade.php`, `partials/result-production.blade.php`, `partials/result-hpp.blade.php`, `partials/result-profit-bep.blade.php`, `partials/result-distribution.blade.php`
- Dokumen: `pdf.blade.php`, `print.blade.php`

---

## 13. Respon JSON/AJAX & Pesan

- Helper `App\Helpers\ResponseHelper`:
  - sukses: `{ success: true, message, data }` HTTP 200;
  - error: `{ success: false, message, data }`;
  - validationError: `{ success: false, message: "Validation Error", errors }` HTTP 422 (disediakan helper; validasi form request memakai `BaseRequest::failedValidation` yang mengembalikan `{ status: false, message: "Validation error", errors }` HTTP 422 untuk request JSON).
- Endpoint dengan respon JSON bila `expectsJson`:
  - `POST calculator/{modul}/hitung` → sukses `data = result` atau `{ scenario_id, redirect }` bila `save_scenario`; error RuntimeException dari engine → `ResponseHelper::error($message)` HTTP 400 (untuk mode preview non-save).
  - `POST/PUT calculator/riwayat...` (store, update, recalculate, destroy, compare, useInOffer) → envelope sukses dengan ID/redirect/data.
  - `PUT/DELETE calculator/parameter/...` → envelope sukses.
  - `GET calculator/parameter/{id}/versions` → selalu `ResponseHelper::success($versions, 'Riwayat versi parameter.')`.
- Non-JSON memakai redirect dengan flash `success`/`error` berbahasa Indonesia (contoh: `"Skenario kalkulator berhasil disimpan."`, `"Skenario berhasil diperbarui dan snapshot baru tersimpan."`, `"Skenario dihitung ulang dengan parameter terbaru."`, `"Skenario {code} dihapus."`, `"Parameter master diperbarui dan versi baru tercatat."`, `"Penawaran {code} dibuat dari snapshot kalkulator."`).
- Validation gagal non-JSON kembali ke form sebelumnya dengan `old()` dan error field; halaman modul mempertahankan input lewat helper `$val = old("inputs.$key", ...)`.

---

## 14. Pengujian & Verifikasi

File `tests/Feature/CalculatorTest.php` (Pest, `RefreshDatabase`, seed `RoleAndMenuSeeder`, `CoffeeRolesSeeder`, `CalculatorMenuSeeder`, `CalculatorParameterSeeder`) menguji:

1. Engine default: produksi 6.000 kg, pra-panen 3.500, panen 5.500, total 9.000, asalan 9.000, merah 18.000, reject 4.500, rasio 5, bahan baku 90.000, proses 13.000, HPP 103.000, margin 10%, harga jual 113.300, biaya variabel 100.000, contribution 13.300, fixed 6.000.000, BEP, total biaya 206.000.000, laba 20.600.000, status profit, tanpa warning.
2. Perbandingan rendemen konservatif 5,5:1 (18,18%) memakai rumus yang sama; HPP konservatif, selisih HPP, dan biaya proses ±13.700.
3. BEP tidak dihitung bila contribution margin negatif (harga jual 90.000): BEP null, status `unavailable`, laba negatif, warning muncul.
4. Distribusi nilai: urutan komponen petani/kolektor/prosesor/koperasi, total amount = total harga jual 113.300, total persen = 100, angka petani/kolektor/koperasi sesuai rumus, persentase ±77,23% dan ±1,82%.
5. Versioning parameter: update `current_value` menambah versi, nilai versi terbaru tersimpan, engine memakai nilai baru (harga jual 103.000 × 1,15).
6. Simpan skenario: redirect ke detail, kode diawali `KALK-`, result & snapshot & cost items tersimpan, harga jual snapshot v1 113.300; setelah ubah parameter margin ke 15 dan recalculate, snapshot jadi 2, snapshot v1 tetap 113.300 dan parameter terekam 10, snapshot terbaru harga jual 118.450 dan parameter 15; halaman detail dirender.
7. Render dashboard & 6 modul untuk admin; simpan via modul (`save_scenario=1`) membuat skenario bernama; riwayat, print, export PDF, export Excel mengembalikan 200.
8. Perbandingan 2 skenario margin 10% vs 15%: POST compare 200, menyimpan `CalculatorComparison`, `scenario_ids` benar, 2 kolom, halaman comparison tersimpan 200.
9. RBAC: visitor 403 di dashboard; farmer boleh lihat parameter index tapi 403 saat update parameter; farmer 403 melihat skenario milik admin, daftar riwayat farmer tidak menampilkan skenario admin, admin bisa buka detail.
10. Menu kapabilitas: 7 slug tersembunyi (`is_active=false`, parent null); parent calculator aktif dengan 9 child aktif.
11. CRUD parameter admin: index/create/store parameter baru (versi 1), edit page menampilkan "Riwayat Versi", update nilai 250→300 menambah versi dengan catatan `"Naik menjadi 300"`, delete menonaktifkan parameter (`is_active=false`) bukan menghapus.
12. Integrasi penawaran: tanpa konfirmasi (`confirmed` tidak dikirim) → 422 dan tidak ada offer; dengan `confirmed=1` → redirect, offer tersimpan dengan `calculator_scenario_id`, `calculator_snapshot_id`, `unit_price` 113.300, dan `commodity_id` dari skenario.

Hasil eksekusi terakhir:

- `tests/Feature/CalculatorTest.php`: **12 passed (168 assertion)**.
- `composer test`: **187 passed, 1 failed (1.414 assertion)**; kegagalan satu-satunya adalah `UserPostTest > admin can create a user` (pre-existing, mengharapkan email `coftrace` padahal tersimpan `coftrace@gmail.com`, tidak terkait kalkulator).

Hal yang belum tercakup test otomatis: pengujian browser/end-to-end interaksi JS (prefill, chart render, loading state), pengujian export isi file, dan pengujian JSON endpoint secara eksplisit.

---

## 15. Catatan Teknis, Batasan & Rekomendasi

1. **Satu engine untuk semua modul.** Semua modul menghitung rantai penuh; perubahan pada satu section dapat memengaruhi section lain. Ini disengaja agar konsisten, tetapi UI modul perlu komunikasi jelas bahwa hasil bersifat simulasi rantai penuh.
2. **`calculator_cost_items` hanya menyimpan rincian perhitungan terakhir.** Saat hitung ulang, baris lama dihapus dan diganti baris snapshot baru. Rincian historis tetap ada di JSON `calculator_result_snapshots.result`, tetapi tidak dinormalisasi per item untuk snapshot lama.
3. **Item operasional di `calculator_cost_items` memakai nilai master aktif**, bukan nilai override skenario (kode `persistCostItems` membaca `parameterRepository->forEngine()`). Untuk skenario dengan override biaya operasional, total di cost item bisa berbeda dari hasil engine/snapshot. Hasil engine dan snapshot sendiri tetap benar memakai override.
4. **Penonaktifan parameter inti dapat memblokir simulasi.** Karena engine melempar exception bila kode parameter yang dibutuhkan tidak ada di peta parameter aktif, admin perlu hati-hati menonaktifkan parameter wajib.
5. **Status skenario.** UI filter riwayat menyediakan `saved`, `draft`, `archived`, tetapi kode saat ini hanya menetapkan `saved` saat create; belum ada aksi untuk mengubah status atau mengarsipkan. Filter status selain `saved` akan kosong kecuali diisi manual di database.
6. **Perbandingan tersimpan bersifat global.** Daftar 10 perbandingan terakhir tidak difilter per pembuat dan halaman detail perbandingan tidak mengecek kepemilikan; pertimbangkan penambahan scope/otorisasi bila diperlukan.
7. **Tautan kalkulator di halaman penawaran.** Kolom `calculator_scenario_id` dan `calculator_snapshot_id` sudah ada di `offers` dan model, tetapi `pages/offers/show.blade.php` belum menampilkannya. Rekomendasi: tampilkan kode skenario, versi snapshot, atau tautan kembali ke skenario/PDF.
8. **Konfigurasi belum terpakai penuh.** `config/calculator.php` mendefinisikan `modules` dan `distribution_basis`, tetapi kode engine/UI saat ini memakai konstanta/label sendiri (teks basis juga di-hardcode di engine). `LB_PER_KG` di engine berupa konstanta `2.20462`, sementara service membaca `config('calculator.lb_per_kg')`; sebaiknya disatukan agar perubahan konfigurasi berlaku konsisten.
9. **Hash & verifikasi.** `parameter_snapshot_hash` dan `snapshot_hash` dihitung dan disimpan, tetapi belum ada endpoint/tombol verifikasi ulang hash di UI. Nilai ini berguna untuk audit forensik.
10. **Duplikasi skenario selalu membuat snapshot baru** (versi 1 untuk skenario salinan), bukan menyalin riwayat snapshot lama. Ini sesuai desain audit karena hasil dihitung ulang dengan parameter saat duplikasi.
11. **Soft delete skenario** membuat data anak tetap ada. Belum ada route restore di UI kalkulator; frasa konfirmasi "dapat dipulihkan oleh admin" bersifat potensi operasional database.
12. **Harga acuan global hanya konteks indikatif.** Harga jual skenario tetap dari HPP + margin; `price_formula_indicative` disimpan sebagai konteks, bukan pengganti harga jual. Perlu dipastikan pengguna memahami perbedaan ini di UI (sudah ada catatan di kartu referensi).

---

## 16. Daftar File Referensi Utama

- Route: `routes/modules/calculator.php`
- Config: `config/calculator.php`
- Controller: `app/Http/Controllers/Calculator/*.php`
- Request: `app/Http/Requests/Calculator*.php`
- Service/Engine: `app/Services/Calculator/*.php`
- Repository/Contract: `app/Repositories/Calculator*.php`, `app/Contracts/Repositories/Calculator*.php`
- Model: `app/Models/Calculator*.php`, `app/Models/Offer.php`
- Migrasi: `database/migrations/2026_12_30_000001`–`000008`
- Seeder: `database/seeders/CalculatorParameterSeeder.php`, `database/seeders/CalculatorMenuSeeder.php`, `database/seeders/DatabaseSeeder.php`
- Export/Helper: `app/Exports/CalculatorScenarioExport.php`, `app/Helpers/CalculatorHelper.php`
- Middleware: `app/Http/Middleware/CheckPermission.php`
- Tampilan: `resources/views/pages/calculator/**`
- Layout/sidebar: `resources/views/layouts/layoutMaster.blade.php`, `resources/views/layouts/sections/menu/verticalMenu.blade.php`
- Dokumentasi audit: `docs/CALCULATOR_FORMULA_AUDIT.md`
- Test: `tests/Feature/CalculatorTest.php`
- Provider binding: `app/Providers/AppServiceProvider.php`
