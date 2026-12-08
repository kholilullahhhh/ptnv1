# Landing Page Blueprint — COFTRACE

## 1. Design direction

- **Concept**: "From Origin to Global Trade".
- **Positioning**: Premium B2B coffee trading & supply chain platform.
- **Tone**: Trustworthy, natural, international, data-driven, editorial.
- **Audience**: Farmer, collector, kelompok, cooperative, exporter, admin/decision makers.

## 2. Target audience

| Audience | Kebutuhan utama | Pesan landing |
|---|---|---|
| Farmer | Harga transparan, data lahan, riwayat penjualan | Platform mendokumentasikan asal dan memberi visibilitas perdagangan. |
| Collector | Tugas verifikasi, dokumentasi survei | Verifikasi lapangan terstruktur, bukan transaksi. |
| Kelompok | Pembelian, stok, penjualan | Pengelolaan pemasok dan alur perdagangan. |
| Cooperative | Konsolidasi, kualitas, stok, penawaran | Standardisasi dan konsolidasi pasokan. |
| Exporter | RFQ, kontrak, pengiriman, traceability | Akses pasokan terverifikasi dan dapat ditelusuri. |
| Admin | Monitoring, konfigurasi, audit | Kontrol operasional dan visibilitas sistem. |

## 3. Page structure

1. Navbar sticky
2. Hero editorial (photo background/split)
3. Trust/value strip
4. About / problem-solution story
5. Global reference price (DB data)
6. Traceability / origin-to-export timeline
7. Ecosystem roles
8. How it works
9. Quality & transparency
10. Benefits by role
11. FAQ
12. Final CTA
13. Footer

## 4. Section-by-section layout

### Navbar
- Brand logo + COFTRACE.
- Anchors: Beranda, Tentang, Harga Acuan, Ekosistem, Alur, Traceability, FAQ.
- CTA: Login outline, Daftar primary (jika `allow_registration`), Dashboard jika auth.

### Hero
- Left: eyebrow, headline serif, subheadline, CTA primary/secondary, value points.
- Right/Background: high-quality coffee plantation image, overlay gradient, floating data card (konsep, bukan angka palsu).
- Mobile: stack, image after/below headline or background with safe overlay.

### Trust strip
- 4 items: Transparent Reference Price, Verified Coffee Origin, Quality Traceability, Integrated Supply Chain.

### About
- Split layout: image origin + narrative problem/solution.
- Emphasize B2B trade management, not retail coffee shop.

### Global Reference Price
- Left: explanation, disclaimer “indikatif, bukan harga transaksi lokal”.
- Right: table from `GlobalPrice` active. Empty state if no data.
- Source/update/commodities count from real data.

### Traceability
- Timeline: Petani > Lahan > Verifikasi > Panen > Lot > Quality Check > Koperasi > Perdagangan > Ekspor.
- Supporting image and checklist.

### Ecosystem
- 6 role cards with distinct icons and concise role descriptions.
- Collector note: verifikasi lapangan, bukan pelaku transaksi.

### How it works
- 6-step process cards/timeline, aligned with actual business domain.

### Benefits
- 6 role benefit cards; content factual by capability domain, no fake metrics.

### FAQ
- Bootstrap accordion, 6-8 questions. Answers must not claim unavailable features.

### Final CTA
- Strong headline, short text, register/login/dashboard CTAs by auth state.

### Footer
- Brand, short description, navigation, auth links, copyright. No fake contact/social.

## 5. Typography

- **Display**: `Cormorant Garamond` 600/700 for H1-H2/Hero accent.
- **Body/UI**: `Inter` 400/500/600/700 (already used by project).
- **Scale**: H1 clamp(2.4rem,5vw,4.5rem), H2 clamp(1.8rem,3vw,3rem), body 1rem/1.7.

## 6. Color palette

- Forest `#183D2B`, Coffee `#6F4E37`, Cream `#F5F0E8`, Offwhite `#FAF9F6`, Charcoal `#202720`, Muted `#5F6F5C`, Line `#D9E0D6`, White `#FFFFFF`.
- Contrast checked for primary text/buttons; avoid neon green.

## 7. Component inventory

- `.lp-navbar`, `.lp-btn`, `.lp-hero`, `.lp-value-strip`, `.lp-story`, `.lp-data-panel`, `.lp-timeline`, `.lp-role-card`, `.lp-step-card`, `.lp-benefit-card`, `.lp-faq`, `.lp-cta`, `.lp-footer`.
- All styles under `.public-landing` namespace in `public-landing.css`.

## 8. Interaction specification

- Sticky navbar background on scroll.
- Mobile nav collapse closes on anchor click.
- Smooth anchor scrolling with reduced-motion fallback.
- Hover lift only on interactive cards/buttons.
- Accordion keyboard accessible (Bootstrap default).

## 9. Responsive behavior

- 1440/1280: full split layouts, timeline horizontal/structured.
- 768: stacked columns, table scroll, reduced hero height.
- 390/360: single column, full-width CTAs, readable font sizes, no horizontal overflow.

## 10. Asset mapping

| Section | Asset | Type |
|---|---|---|
| Hero | `hero-coffee-plantation.jpg` | Local photo |
| About/Origin | `origin-coffee-farmer.jpg` | Local photo |
| Quality | `quality-green-beans.jpg` | Local photo |
| Supply chain/CTA bg optional | `supply-chain-warehouse.jpg` | Local photo |
| Traceability | `traceability-coffee-cherries.jpg` | Local photo |

## 11. Content strategy

- Indonesian primary copy, professional and clear.
- No fake stats/testimonials/partners/certifications.
- Global price presented as indicative reference.
- Collector explicitly field verification, not trading actor.
- Kelompok distinct from collector.