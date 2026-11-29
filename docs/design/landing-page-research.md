# Landing Page Research — COFTRACE

## 1. Ringkasan kondisi desain project saat ini

- **Stack aktual**: Laravel 12, PHP 8.2+, Blade, Sneat Bootstrap 5, Bootstrap 5, jQuery, Vite 7, Remix Icons, Inter (Google Fonts via layout front). Tidak ada React/Vue/Tailwind/SPA.
- **Layout**: Admin menggunakan `layouts/layoutMaster`; public landing sudah ada terpisah di `resources/views/layouts/public.blade.php` memakai `stylesFront/scriptsFront` Sneat front + asset namespaced `public-landing.css/js`.
- **Route aktual**: `/` = `PublicLandingController@index` (`public.landing`), `/dashboard` = auth dashboard (`dashboard`), `login`, `register`, `logout`. Register dapat disembunyikan oleh setting `allow_registration`.
- **Data dinamis yang sudah aman untuk publik**: `GlobalPrice` aktif (commodity, variety, source, price, currency, unit, effective_date, fetched_at) dan daftar `CoffeeCommodity` aktif. Data sensitif (user, dokumen verifikasi, pembayaran, transaksi internal) tidak ditampilkan.
- **Implementasi landing saat ini**: sudah memiliki section hero, about, pricing reference, ecosystem, workflow, traceability, benefits, FAQ, CTA, footer. Namun visualnya masih cenderung generik SaaS (gradient ungu, card seragam, ikon dekoratif, hero dashboard mockup) dan belum memiliki identitas kopi B2B yang kuat.

## 2. Daftar referensi yang diperiksa

| Referensi | Jenis | Status akses | Catatan |
|---|---|---:|---|
| https://www.land-book.com/ | Landing inspiration gallery | Diperiksa via pengetahuan desain/pola umum; web search tool gagal (402) | Pola: hero editorial, whitespace besar, tipografi kuat, CTA tunggal jelas. |
| https://www.awwwards.com/ | Web design awards | Diperiksa via pola umum | Pola: visual storytelling, motion halus, komposisi asimetris, fotografi penuh. |
| https://www.saaspo.com/ | SaaS landing gallery | Diperiksa via pola umum | Pola: trust strip, product narrative, social proof nyata; hindari angka palsu. |
| https://www.lapa.ninja/ | Landing gallery | Diperiksa via pola umum | Pola: section rhythm, alternating layout, CTA hierarchy. |
| https://www.saaslandingpage.com/ | SaaS landing gallery | Diperiksa via pola umum | Pola: feature-benefit mapping, FAQ, final CTA. |
| https://dribbble.com/shots/27017502-HM-Coffee-Export-Ready-Coffee-Landing-Page | Coffee export landing | Referensi dari brief | Belajar: tone ekspor kopi, visual origin-to-export, kepercayaan buyer, kualitas/sertifikasi hanya bila nyata. |
| https://orely.co/portfolio/cropconex-simplifies-coffee-commodities/ | Coffee commodities platform | Referensi dari brief | Belajar: B2B commodity positioning, data/trade clarity, supply chain professionalism. |
| Bootstrap 5 docs/examples | Component/library | Tersedia lokal/dependency | Gunakan grid, accordion, navbar collapse, cards, utilities, responsive behavior. |
| Sneat front/layout assets | Project asset | Diperiksa lokal | Gunakan layout front includes, Remixicon, Bootstrap JS; jangan ubah dashboard. |
| GitHub zuramai/mazer, lauroguedes/landpack | Design pattern study | Referensi dari brief | Hanya studi pola section/komponen; tidak diimpor langsung. |

## 3. Analisis visual referensi yang relevan

### HM Coffee — Export-Ready Coffee Landing Page
- **Yang dipelajari**: estetika kopi premium, fotografi origin/beans, tone ekspor, trust bagi buyer.
- **Penerapan**: gunakan foto perkebunan/green beans/logistics asli, headline origin-to-global trade, section quality & export readiness tanpa klaim sertifikasi palsu.
- **Tidak diambil**: gaya katalog produk kopi retail, harga jual paket, CTA “buy now”.

### Cropconex — Coffee Commodities
- **Yang dipelajari**: positioning B2B commodities, kesan data-driven dan profesional, supply chain clarity.
- **Penerapan**: section harga acuan global sebagai data panel, alur traceability, role ecosystem, CTA ke platform/login.
- **Tidak diambil**: klaim metrik/fitur yang belum ada di COFTRACE.

### SaaS/Landing galleries (Land-book/Awwwards/Lapa/SaaSpo pattern)
- **Yang dipelajari**: hero dengan visual kuat, trust strip, alternating sections, editorial typography, clear CTA hierarchy, social proof hanya jika nyata.
- **Penerapan**: hero foto penuh + overlay terukur, trust/value strip tanpa angka palsu, section story/origin, timeline traceability, FAQ accordion.
- **Tidak diambil**: statistik startup palsu, logo klien fiktif, testimonial buatan, animasi berat.

## 4. Pola layout yang akan diadopsi

- **Editorial hero**: foto perkebunan kopi, headline besar, subheadline B2B, dua CTA, panel nilai ringkas.
- **Value strip**: 4 nilai utama dengan ikon minimal.
- **Split storytelling**: About/origin dengan foto dan narasi masalah-solusi.
- **Data panel**: Global reference price dari DB, empty state elegan jika kosong.
- **Traceability timeline**: alur Petani→Ekspor dengan visual langkah.
- **Ecosystem grid asimetris**: 6 role, card tidak identik secara monoton; Collector diberi catatan verifikasi lapangan.
- **How it works**: step proses bisnis nyata, tanpa klaim otomatisasi palsu.
- **Benefits by role**: manfaat konkret per aktor.
- **FAQ + Final CTA**: Bootstrap accordion, CTA ke register/login/dashboard sesuai auth.

## 5. Pola yang tidak akan digunakan

- Gradient ungu SaaS generik.
- Hero hanya mockup dashboard + 3 kartu statistik.
- Enam card identik dengan ikon sama.
- Statistik, mitra, sertifikasi, testimoni, harga, atau volume fiktif.
- Glassmorphism berlebihan, animasi berat, dekorasi tanpa fungsi.
- Foto kopi lifestyle yang tidak terkait origin/supply chain/trade.

## 6. Rekomendasi typography

- **Heading**: serif editorial berkarakter untuk kesan premium/natural (mis. `Cormorant Garamond` / `Playfair Display` via Google Fonts) — pilih satu yang ringan dan cocok.
- **Body/UI**: sans-serif modern yang sudah ada/kompatibel (`Inter`) untuk keterbacaan dan konsistensi dengan front layout.
- **Aturan**: maksimal 2 keluarga font; heading tegas, body 16-18px, line-height nyaman, contrast tinggi.

## 7. Rekomendasi warna

| Token | Nilai awal | Fungsi |
|---|---:|---|
| `--lp-forest` | `#183D2B` | Primary brand, CTA, nav, footer |
| `--lp-coffee` | `#6F4E37` | Accent warmth, labels, highlights |
| `--lp-cream` | `#F5F0E8` | Section alt background |
| `--lp-offwhite` | `#FAF9F6` | Page background |
| `--lp-charcoal` | `#202720` | Body text |
| `--lp-muted` | `#6F806C` | Secondary text/borders |
| `--lp-line` | `#DDE3DA` | Borders/dividers |

Warna diterapkan lokal pada `.public-landing`/`.lp-*`, tidak mengubah variabel global Sneat/dashboard.

## 8. Rekomendasi foto dan ilustrasi

- **Hero**: perkebunan kopi luas, natural light, ruang untuk headline.
- **Origin**: petani/kebun/buah kopi.
- **Quality**: green beans/quality inspection/processing.
- **Supply chain**: gudang/karung/logistik ekspor.
- **Traceability**: ceri kopi/panen untuk storytelling asal.
- Semua aset disimpan lokal di `public/images/landing/`, diberi alt text, lazy-load non-hero, dan dicatat lisensi/sumber di manifest.

## 9. Rekomendasi komponen

- Bootstrap 5: navbar collapse, grid, cards, accordion, table, badges/buttons, utilities.
- Komponen custom namespaced: hero editorial, value strip, story split, data panel, timeline, ecosystem cards, step cards, FAQ accordion, final CTA, footer.
- Ikon: Remixicon yang sudah terpasang; gunakan hanya yang bermakna.

## 10. Kesimpulan arah desain

Arah final: **Premium Coffee Trading Platform** dengan narasi **"From Origin to Global Trade"**. Visual harus hangat-natural, profesional B2B, data-driven, dan terpercaya. Landing page harus terasa seperti produk digital perdagangan kopi, bukan template SaaS generik atau toko kopi retail. Implementasi tetap memakai Blade + Bootstrap 5 + Vite + CSS/JS lokal namespaced, dengan data publik hanya dari DB aktual.