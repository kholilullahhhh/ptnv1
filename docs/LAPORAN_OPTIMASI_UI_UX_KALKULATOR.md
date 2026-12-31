# Laporan Optimasi UI/UX Kalkulator Perdagangan Kopi COFTRACE

Tanggal: 31 Desember 2026

## 1. Ringkasan Eksekutif

Optimasi UI/UX kalkulator telah diselesaikan pada seluruh halaman antarmuka pengguna kalkulator (6 modul perhitungan, dashboard, riwayat, detail skenario, perbandingan, dan halaman parameter master). Fokus perubahan adalah **menyederhanakan pengalaman pengguna petani tanpa mengubah logika bisnis**: formula, hasil perhitungan, validasi, alur simpan skenario, snapshot, versi parameter, audit trail, integrasi penawaran, rute, permission/RBAC, dan struktur service-repository tetap utuh.

Perubahan dilakukan terbatas pada Blade view, partial UI, CSS inline, dan JavaScript halaman. Tidak ada perubahan pada `CalculatorEngine`, service, controller, request, model, migration, seeder, route, maupun konfigurasi permission.

Hasil validasi:

- Seluruh view Blade berhasil dikompilasi (`php artisan view:cache`).
- `tests/Feature/CalculatorTest.php`: **12 passed (168 assertions)**.
- `composer test`: **187 passed, 1 failed (1.414 assertions)**. Satu kegagalan adalah kegagalan bawaan yang sudah diketahui sebelumnya pada `tests/Feature/UserPostTest.php > admin can create a user` (tidak terkait kalkulator).

---

## 2. Ruang Lingkup & Batasan

### Dalam ruang lingkup

- Penataan ulang tampilan dashboard kalkulator.
- Penyederhanaan form 6 modul: budidaya, harga ceri, produksi green bean, HPP & harga jual, profit & BEP, dan distribusi nilai.
- Progressive disclosure untuk data master/teknis, override biaya, dan analisis lanjutan.
- Hirarki hasil baru: ringkasan hasil utama lebih dulu, tabel rincian dapat dibuka bila diperlukan.
- Perbaikan navigasi proses dan tampilan mobile-first.
- Penyederhanaan riwayat, detail skenario, dan perbandingan tanpa menghilangkan informasi/aksi.
- Harmonisasi tampilan halaman parameter master untuk admin.
- Dokumentasi laporan optimasi ini.

### Di luar ruang lingkup / tidak diubah

- Rumus dan hasil `CalculatorEngine`.
- Skema database, migration, seeder, model, dan relasi.
- Route URL dan nama route.
- Middleware permission, RBAC, dan menu kapabilitas.
- Alur simpan skenario, snapshot, versioning parameter, audit trail, serta penggunaan hasil di penawaran.
- Struktur service-repository dan controller.
- Tampilan publik landing page (palet publik tetap terpisah).
- `pdf.blade.php` dan `print.blade.php` (tetap dipertahankan agar konten audit/ekspor tidak berubah).

---

## 3. Temuan Audit Sebelum Perubahan

Audit fitur lengkap tersedia di `docs/LAPORAN_FITUR_KALKULATOR.md`. Ringkasan temuan UI/UX sebelum optimasi:

1. **Beban kognitif tinggi pada form.** Semua input, tautan data master, dan override biaya ditampilkan langsung dalam satu halaman. Bagi petani, istilah teknis dan pilihan master membingungkan sebelum mereka melihat hasil.
2. **Tidak ada pemisahan tegas antara input wajib dan lanjutan.** Data seperti petani/lahan/LOT/komoditas/harga acuan/kurs/formula serta tabel override ditampilkan setara dengan input inti.
3. **Hirarki hasil belum jelas.** Banyak kartu metrik dan tabel tampil bersamaan tanpa satu angka utama yang langsung menjawab pertanyaan pengguna.
4. **Dashboard terlalu padat.** Grafik dan statistik ditampilkan lebih dulu/bersamaan, sementara navigasi modul tidak menjadi fokus utama.
5. **Navigasi antar modul belum menunjukkan posisi proses.** Pengguna tidak langsung tahu sedang berada di tahap keberapa dari 6 modul.
6. **Tampilan mobile belum optimal.** Tabel lebar harus digeser horizontal, tombol/tindakan berhimpitan, dan card bertumpuk tanpa ritme visual yang jelas.
7. **Belum ada pembatas/perilaku konsisten untuk mode baca.** Form read-only masih terlihat seperti form aktif pada beberapa konteks.
8. **Halaman riwayat/detail/perbandingan informatif tetapi padat.** Aksi, metadata, snapshot, referensi pasar, dan form penawaran tampil sebagai blok-blok besar yang setara.
9. **Belum ada state tombol loading yang konsisten** untuk form yang memicu perhitungan/simpan, sehingga pengguna bisa menekan tombol berulang.

### Temuan validitas backend/UX yang sudah ada dan tidak diubah

Temuan berikut dicatat dari laporan fitur dan tetap menjadi batasan yang perlu ditindaklanjuti secara terpisah (tidak diperbaiki secara sepihak karena menyentuh logika backend):

- `calculator_cost_items` hanya menyimpan rincian perhitungan terakhir; item operasional memakai nilai parameter master aktif, bukan override skenario, sehingga total cost item dapat berbeda dari hasil engine/snapshot untuk kasus override operasional.
- Filter status riwayat menyediakan `saved`, `draft`, `archived`, tetapi saat ini hanya `saved` yang diisi otomatis; belum ada aksi arsip/draft di UI.
- Perbandingan tersimpan tidak dibatasi per pembuat dan halaman detail perbandingan belum memeriksa kepemilikan.
- `pages/offers/show.blade.php` belum menampilkan tautan skenario/snapshot kalkulator meskipun data tersimpan di database.
- `config/calculator.php` belum sepenuhnya dipakai engine/UI (antara lain `modules`, `distribution_basis`, dan `lb_per_kg`).
- Hash snapshot/parameter tersimpan tetapi belum ada tombol verifikasi ulang di UI.
- Soft delete skenario belum memiliki route restore di UI kalkulator.
- Harga acuan global adalah konteks indikatif, bukan dasar harga jual skenario.

---

## 4. Rencana UX & Design System Baru

### Prinsip

- **Input-first, result-oriented**: pengguna mengisi sedikit input inti lalu langsung melihat hasil utama.
- **Progressive disclosure**: data teknis/master dan override disembunyikan default dalam `<details>` yang dapat dibuka dan tetap dapat diakses.
- **Bahasa petani**: label lebih manusiawi dan menjelaskan makna angka (contoh: “Hasil green bean ideal”, “Kemampuan produksi per bulan”, “Sisa untuk petani”).
- **Satu fokus utama per layar**: setiap halaman modul memiliki hero proses, kartu form, dan hero hasil yang jelas.
- **Mobile-first**: tabel rincian berubah menjadi kartu bertumpuk di layar kecil; tombol aksi melebar penuh.
- **Konsisten dengan template admin**: menggunakan token dan pola visual Sneat (warna primer dinamis dari `--bs-primary`, heading/body/border/card memakai CSS variable template,`.card` shadow/radius, `.btn`, `.form-control`, `.table`, dan label badge), tanpa nesting card berlebihan dan tanpa badge berlebihan.

### Komponen baru / dirombak

- `.calc-process`: stepper horizontal 6 modul dengan posisi aktif (`aria-current="step"`).
- `.calc-module-grid` / `.calc-module-card`: kartu modul dashboard dengan nomor langkah, ikon, tujuan, dan CTA.
- `.calc-disclosure`: pola `<details>` standar untuk pengaturan lanjutan, override, rincian hasil, analisis dashboard, dan metadata skenario.
- `.calc-result-hero`: hero hasil utama dengan satu nilai utama, sub-nilai, mini metrik pendukung, dan disclaimer estimasi.
- `.calc-form-actions`: area aksi form di luar `fieldset`, berisi opsi simpan skenario dan tombol submit dengan state loading, atau badge mode baca.
- `.calc-table-stack`: tabel responsif yang berubah menjadi daftar kartu berlabel pada lebar ≤767px.
- `.calc-fact-strip`, `.calc-chart-panel`, `.calc-section-head`, `.calc-inline-actions`: pendukung dashboard yang lebih ringkas.
- `.calc-result-warnings`: partial peringatan terpusat agar tidak duplikatif.
- `.calc-spinner` / `.is-loading`: state loading tombol submit.

---

## 5. Implementasi

### 5.1 Design system & partial bersama

File baru:

- `partials/styles.blade.php` - ditulis ulang mengikuti style template admin Sneat: warna primer mengikuti `--bs-primary`/`--bs-primary-rgb` (termasuk tema kustom pengguna), tipografi Inter, card shadow/radius template, label badge ala `bg-label-*`, tombol dan form memakai style `.btn`/`.form-control` template, komponen baru, media query mobile, serta penyesuaian kelas lama agar halaman parameter/riwayat tetap konsisten.
- `partials/module-hero.blade.php` — breadcrumb, judul/subjudul, tombol Detail Skenario/Riwayat, dan navigasi proses 6 langkah.
- `partials/form-actions.blade.php` — checkbox `save_scenario` (hanya saat membuat skenario baru), tombol submit dengan loading text, dan badge mode baca.
- `partials/result-highlight.blade.php` — hero hasil utama yang spesifik per modul beserta 4 mini metrik pendukung.
- `partials/result-warnings.blade.php` — menampilkan peringatan hasil (`$result['warnings']`) satu kali.

File yang dirombak:

- `partials/scenario-meta.blade.php` — seluruh field/ID/name tetap sama, tetapi dibungkus `<details id="calcScenarioDetails">`; terbuka otomatis bila ada `old()` input. Termasuk `#calc-prefill-data`.
- `partials/overrides.blade.php` — tabel override dibungkus `<details>`; terbuka otomatis bila ada override; semua input `inputs[overrides][kode]` dipertahankan.
- `partials/scripts.blade.php` — menambah state loading, pemulihan tombol saat `pageshow`, pembukaan otomatis detail skenario saat checkbox `save_scenario` dicentang, dan mempertahankan logika prefill lahan/petani.
- Semua partial hasil (`result-meta`, `result-cultivation`, `result-ceri-price`, `result-production`, `result-hpp`, `result-profit-bep`, `result-distribution`) - rincian tabel/komposisi dipindah ke `<details>` dengan opsi `$openDetails` (default tertutup), tetap menampilkan metrik utama, dan bar komposisi/distribusi serta grafik dashboard kini memakai warna template admin (primary/info/warning/success/secondary/danger, dengan primary mengikuti tema aktif).

### 5.2 Perubahan per modul

| Modul | Sebelum | Sesudah |
|---|---|---|
| Dashboard | Statistik, grafik, dan daftar bercampur; fokus tidak jelas | Hero + 6 kartu modul dengan tujuan & CTA lebih dulu; ringkasan hasil terakhir; daftar skenario terbaru (5); grafik analisis lanjutan dalam `<details>` dengan inisialisasi Chart.js malas saat dibuka; fact strip ringkas (skenario, snapshot, parameter). |
| 1. Biaya Budidaya | Semua field, meta, dan override tampil langsung | Input inti kebun dalam satu kartu; preview estimasi panen tetap live; meta & override dalam disclosure; tombol simpan/hitung jelas; hero hasil total biaya/kg ceri + rincian tabel dalam disclosure. |
| 2. Harga Ceri | Harga manual bercampur dengan input panen | Input panen fokus; harga manual opsional masuk disclosure “Tentukan harga sendiri”; meta & override dalam disclosure; hero harga ceri merah + mini metrik asalan/reject/margin; tabel perbandingan pembulatan dalam disclosure. |
| 3. Produksi Green Bean | Input rendemen, kapasitas, dan biaya bercampur | Dua bagian jelas: hasil green bean & kapasitas/luas kebun; meta/override dalam disclosure; hero HPP/kg GB + output 1 ton + rendemen konservatif; rincian komponen & perbandingan ideal vs konservatif tetap lengkap. |
| 4. HPP & Harga Jual | Banyak field dan penjelasan teknis langsung terlihat | Dua bagian: bahan baku & rendemen; target keuntungan & harga jual; meta/override dalam disclosure; hero harga jual rekomendasi + HPP/margin; tabel HPP dan bar komposisi harga dalam disclosure. |
| 5. Profit & BEP | Tabel panjang dan validasi model langsung tampil | Bagian penjualan bulanan dan biaya bahan baku/rendemen; meta/override dalam disclosure; hero estimasi laba bulanan + BEP/omzet/biaya tetap/margin kontribusi; status laba/rugi/impas jelas; rincian BEP & validasi model dalam disclosure. |
| 6. Distribusi Nilai | Tabel dan bar langsung memenuhi layar | Dua bagian: harga jual & rendemen, pembagian ke lembaga; meta/override dalam disclosure; hero nilai diterima petani + porsi aktor lain; tabel & proporsi nilai tetap lengkap. |

Catatan penting: input `ceri_asalan_price`, `ceri_merah_price`, `ceri_reject_price` pada modul Harga Ceri tetap dikirim dengan nama field yang sama; pada halaman detail/riwayat seluruh section hasil tetap dirender agar data audit tidak hilang.

### 5.3 Riwayat & Detail Skenario

- `history/index.blade.php`
  - Filter dipadatkan dan tetap lengkap (pencarian, status, modul).
  - Form `#calcCompareForm` tetap ada dengan CSRF, `name`, dan checkbox `scenario_ids[]` via atribut `form="calcCompareForm"`.
  - Kolom tanggal digabung ke informasi skenario agar tabel lebih ringkas; tetap menampilkan kode, jumlah snapshot, komoditas/grade/LOT, pembuat, HPP, harga jual, laba, serta aksi detail/duplikat/hapus.
  - Tabel skenario & perbandingan tersimpan kini memakai `calc-table-stack` untuk mobile.

- `history/show.blade.php`
  - Breadcrumb, badge kode, pembuat, waktu dibuat, dan waktu hitung terakhir ditata di hero.
  - Aksi utama: Buka & Ubah, ekspor PDF/Excel/Cetak, dan hapus (sesuai izin).
  - Ditambahkan `result-highlight` sesuai modul asal skenario (`full` dipetakan ke `ceri-price`), diikuti `result-meta` dan seluruh partial hasil agar konten audit lengkap.
  - Identitas/integrasi skenario dipindah ke disclosure; riwayat snapshot, referensi harga acuan global, form penawaran (`direction`, `receiver_id`, `lot_id`, `quantity_kg`, `unit_price`, `currency`, `valid_until`, `notes`, `confirmed`, `snapshot_id`), dan aksi skenario (duplikat, hitung ulang, kembali) tetap dipertahankan.

- `history/compare.blade.php`
  - Hero + ringkasan skenario + heading `Matriks Perbandingan Metrik`.
  - Perbandingan rendemen ideal vs konservatif tetap ada (dalam disclosure).
  - Nama skenario dan notifikasi perbandingan tersimpan tetap terlihat.

### 5.4 Parameter Master

- `parameters/index.blade.php`: tabel parameter memakai `calc-table-stack` agar mobile-friendly; memperbaiki kondisi ganda `@if($canManageParameters && $canManageParameters)` menjadi `@if($canManageParameters)`.
- `parameters/create.blade.php`, `parameters/edit.blade.php`, `parameters/partials/form.blade.php`: tidak diubah secara fungsional; sudah mengikuti style template admin (card, badge, fieldset read-only, riwayat versi).
- Semua label/field/name, validasi, tombol, dan alur create/update/delete/nonaktifkan tetap utuh.

### 5.5 Halaman ekspor & cetak

- `pdf.blade.php` dan `print.blade.php` tidak diubah. Keduanya tetap memuat konten audit lengkap sesuai kebutuhan ekspor.

---

## 6. Daftar File yang Diubah / Ditambahkan

### File diubah (22 file)

1. `resources/views/pages/calculator/dashboard.blade.php`
2. `resources/views/pages/calculator/cultivation.blade.php`
3. `resources/views/pages/calculator/ceri-price.blade.php`
4. `resources/views/pages/calculator/production.blade.php`
5. `resources/views/pages/calculator/hpp.blade.php`
6. `resources/views/pages/calculator/profit-bep.blade.php`
7. `resources/views/pages/calculator/distribution.blade.php`
8. `resources/views/pages/calculator/history/index.blade.php`
9. `resources/views/pages/calculator/history/show.blade.php`
10. `resources/views/pages/calculator/history/compare.blade.php`
11. `resources/views/pages/calculator/parameters/index.blade.php`
12. `resources/views/pages/calculator/partials/styles.blade.php`
13. `resources/views/pages/calculator/partials/scripts.blade.php`
14. `resources/views/pages/calculator/partials/scenario-meta.blade.php`
15. `resources/views/pages/calculator/partials/overrides.blade.php`
16. `resources/views/pages/calculator/partials/result-meta.blade.php`
17. `resources/views/pages/calculator/partials/result-cultivation.blade.php`
18. `resources/views/pages/calculator/partials/result-ceri-price.blade.php`
19. `resources/views/pages/calculator/partials/result-production.blade.php`
20. `resources/views/pages/calculator/partials/result-hpp.blade.php`
21. `resources/views/pages/calculator/partials/result-profit-bep.blade.php`
22. `resources/views/pages/calculator/partials/result-distribution.blade.php`

### File baru

1. `resources/views/pages/calculator/partials/module-hero.blade.php`
2. `resources/views/pages/calculator/partials/form-actions.blade.php`
3. `resources/views/pages/calculator/partials/result-highlight.blade.php`
4. `resources/views/pages/calculator/partials/result-warnings.blade.php`
5. `docs/LAPORAN_OPTIMASI_UI_UX_KALKULATOR.md` (laporan ini)

Tidak ada perubahan pada file PHP backend, migration, seeder, route, config, test, atau asset Vite.

---

## 7. Validasi Pelestarian Alur Bisnis

### Kontrak form & route

- Semua field input inti modul tetap memakai nama yang sama (`inputs[...]`), termasuk:
  - `inputs[area_ha]`, `inputs[trees_per_ha]`, `inputs[ceri_per_tree_kg]`
  - `inputs[rendemen_percent]`, `inputs[conservative_rendemen_percent]`, `inputs[ceri_merah_price]`
  - `inputs[monthly_capacity_gb_kg]`, `inputs[monthly_production_kg]`, `inputs[collector_fee_per_kg_ceri]`, `inputs[koperasi_profit_share_percent]`
  - `inputs[target_margin_percent]`, `inputs[selling_price_per_kg_gb]`, `inputs[ceri_asalan_price]`, `inputs[ceri_reject_price]`
  - `inputs[ceri_merah_multiplier]`, `inputs[overrides][kode]`
- Field meta skenario tetap lengkap: `name`, `description`, `farmer_id`, `land_id`, `lot_id`, `commodity_id`, `variety_id`, `grade_id`, `global_price_id`, `exchange_rate_id`, `price_formula_id`, `module`, `scenario_id`, `_method`, `save_scenario`, `snapshot_id`.
- `save_scenario` dipindahkan ke partial `form-actions` (di luar `<fieldset>`) sehingga tetap dapat dicentang dan terkirim saat form valid; secara struktur tetap berada di dalam `<form>` yang sama.
- Form aksi skenario (duplikat, hitung ulang, hapus), form export/print, dan form penawaran tetap memakai route dan field yang sama.
- Semua route yang dipakai halaman kalkulator tetap mengarah ke nama route yang sudah ada; tidak ada route/URL baru.

### Permission & RBAC

- Tidak ada perubahan middleware, controller, atau pengecekan permission.
- Visibilitas aksi tetap mengikuti flag dari controller: `$canSimulate`, `$canEditParameter`, `$canDeleteSimulation`, `$canManageParameters`, `$canViewAllHistory`, `$canExport`, `$canUseInOffer`.
- Mode baca modul tetap menonaktifkan fieldset (`@disabled(!$canSubmit)`) dan menampilkan badge “Mode baca” di area aksi.
- Test RBAC pada `CalculatorTest` tetap lulus (visitor 403, petani tidak dapat mengelola parameter dan tidak melihat riwayat pengguna lain).

### Snapshot, versioning, audit, penawaran

- Alur simpan skenario (checkbox `save_scenario`), update skenario (`PUT`), hitung ulang, duplikat, dan hapus tidak diubah.
- Halaman detail tetap menampilkan snapshot, versi formula, hash singkat, pembuat snapshot, dan tombol “Lihat versi”.
- Form penawaran tetap memuat konfirmasi eksplisit `confirmed` dan `snapshot_id`; test integrasi penawaran lulus.
- Rincian hasil pada halaman detail tetap dirender lengkap; tidak ada data audit yang dihapus, hanya dipindah ke area yang dapat dibuka.

### Logika perhitungan

- `CalculatorEngine`, service, repository, dan formula tidak disentuh.
- Semua perubahan hasil tampilan hanya membaca struktur data hasil yang sudah ada.
- Live preview estimasi panen di modul Budidaya tetap memakai rumus tampilan yang sama untuk umpan balik cepat.

---

## 8. Hasil Validasi & Regresi

### Kompilasi view

```bash
php artisan view:cache
# INFO Blade templates cached successfully.
```

### Test khusus kalkulator

```bash
php artisan test tests/Feature/CalculatorTest.php
```

Hasil:

```text
PASS  Tests\Feature\CalculatorTest
✓ engine menghitung biaya budidaya, rendemen 5:1 vs 5,5:1, HPP, margin, profit dan BEP dari parameter master
✓ perbandingan rendemen konservatif dihitung dari rasio 5,5:1 yang sama
✓ BEP tidak dihitung bila contribution margin negatif dan validasi memberi peringatan
✓ distribusi nilai dihitung dari komponen rumus dan totalnya sama dengan harga jual
✓ parameter master memiliki riwayat versi saat nilainya diubah
✓ admin dapat menyimpan skenario, hasil dan snapshot tersimpan; riwayat snapshot tidak berubah setelah parameter diubah
✓ dashboard dan modul kalkulator dapat dirender untuk admin dengan data nyata
✓ perbandingan skenario menyimpan dan menampilkan metrik antar skenario
✓ RBAC: visitor ditolak, petani tidak dapat mengelola parameter dan tidak melihat riwayat pengguna lain
✓ menu kapabilitas kalkulator tersembunyi dari sidebar namun tetap dipakai untuk izin
✓ admin dapat mengelola parameter master dan halaman pengaturan dirender
✓ integrasi penawaran memerlukan konfirmasi eksplisit dan menyimpan tautan skenario serta snapshot

Tests: 12 passed (168 assertions)
```

### Seluruh suite

```bash
composer test
```

Hasil:

- **187 passed, 1 failed (1.414 assertions)**.
- Satu-satunya kegagalan: `Tests\Feature\UserPostTest > admin can create a user`, karena test mengharapkan email `coftrace` sedangkan data tersimpan `coftrace@gmail.com`. Ini kegagalan pre-existing yang sudah tercatat di `AGENTS.md` dan tidak terkait perubahan kalkulator.

### Pemeriksaan statis lain

- `git diff --check`: tidak ada error whitespace.
- Perbandingan nama field form lama vs baru pada modul/partial: seluruh field tetap ada; `save_scenario` berpindah ke partial `form-actions` dan masih berada dalam form yang sama.
- Tidak ada perubahan pada file backend (`app/`, `routes/`, `database/`, `config/`).

### Keterbatasan validasi

- Belum dilakukan pengujian browser end-to-end/visual nyata (misalnya Playwright) untuk memeriksa rendering grafik, interaksi `<details>`, prefill lahan, dan perilaku responsive di perangkat fisik. Validasi saat ini berbasis kompilasi Blade, feature test HTTP, dan pemeriksaan markup/CSS statis.
- Belum dilakukan uji isi file ekspor PDF/Excel dan cetak karena view ekspor tidak diubah.

---

## 9. Temuan Tersisa (Tidak Diperbaiki pada Optimasi Ini)

1. **Item operasional pada `calculator_cost_items` memakai parameter master aktif**, bukan override skenario. Hasil engine/snapshot sudah benar, tetapi rincian cost item untuk skenario dengan override operasional dapat berbeda. Perlu keputusan bisnis sebelum memperbaiki.
2. **Filter status riwayat belum fungsional penuh.** Hanya status `saved` yang diisi saat create; belum ada aksi draft/arsip di UI.
3. **Perbandingan tersimpan belum dibatasi per pembuat** dan halaman detail perbandingan belum memeriksa kepemilikan.
4. **Halaman detail penawaran belum menampilkan tautan skenario/snapshot kalkulator.**
5. **Konfigurasi `config/calculator.php` belum dipakai penuh** oleh engine/UI (antara lain `modules`, `distribution_basis`, `lb_per_kg`).
6. **Verifikasi hash snapshot/parameter belum tersedia di UI.**
7. **Belum ada route restore skenario soft-delete di UI kalkulator.**
8. **Label harga acuan global harus tetap dipahami sebagai indikatif**, bukan harga jual utama. UI sudah menegaskan hal ini di disclosure dan catatan, namun edukasi pengguna tetap diperlukan.

---

## 10. Rekomendasi Lanjutan

1. **Uji browser end-to-end** pada viewport mobile (360–414px), tablet, dan desktop; prioritaskan dashboard (chart lazy init), modul Harga Ceri (custom price disclosure), detail skenario (offer form), dan halaman riwayat (compare selection).
2. **Sinkronkan `calculator_cost_items` dengan override skenario** atau beri label eksplisit pada rincian biaya bahwa item operasional memakai nilai master aktif.
3. **Lengkapi alur status skenario** (draft/arsip) atau sederhanakan filter status agar tidak membingungkan pengguna.
4. **Batasi/kendalikan perbandingan tersimpan** sesuai kebutuhan privasi dan kepemilikan data.
5. **Tampilkan tautan skenario/snapshot di halaman penawaran** agar jejak audit kalkulator mudah ditelusuri.
6. **Unifikasi konfigurasi kalkulator** ke `config/calculator.php` dan tambahkan aksi verifikasi hash bila diperlukan untuk audit forensik.
7. **Pertimbangkan panduan singkat satu kali (tooltip/onboarding)** untuk pengguna baru, terutama perbedaan harga acuan global indikatif dan harga jual skenario.

---

## 11. Kesimpulan

Optimasi UI/UX kalkulator telah mencapai tujuan utama: pengalaman pengguna petani menjadi lebih sederhana, terarah, dan ramah perangkat mobile, sementara seluruh logika bisnis, alur penyimpanan, snapshot, audit, RBAC, dan integrasi penawaran tetap berjalan seperti sebelumnya. Seluruh test kalkulator lulus dan satu-satunya kegagalan suite adalah kegagalan pre-existing yang tidak terkait pekerjaan ini.
