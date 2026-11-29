---
name: coffee-trading-landing-page-design
description: Design and implement premium public landing pages for COFTRACE (Sistem Perdagangan Kopi Berbasis Harga Acuan Global). Use when creating or improving landing/public marketing pages, hero sections, B2B coffee trading storytelling, traceability visuals, or public-facing Blade pages that must stay isolated from Sneat dashboard styling.
---

# Coffee Trading Landing Page Design

## 1. Identitas & tujuan aplikasi
- **Nama**: COFTRACE — Sistem Perdagangan Kopi Berbasis Harga Acuan Global.
- **Tujuan**: platform B2B perdagangan dan manajemen rantai pasok kopi, menghubungkan farmer, collector, pengepul, cooperative, exporter, admin.
- **Bukan** toko kopi retail/e-commerce B2C.

## 2. Brand positioning
- **Konsep**: "From Origin to Global Trade".
- **Karakter**: premium, natural, trustworthy, international, professional, modern, editorial, data-driven, agriculture-inspired, B2B-oriented.

## 3. Target audience
- Petani/pemasok, collector verifikasi lapangan, pengepul, koperasi, eksportir, admin/decision maker.

## 4. Design principles
- Visual storytelling nyata: origin, quality, traceability, trade.
- Hierarki jelas, whitespace lega, komposisi editorial.
- Data hanya jika nyata; empty state elegan bila belum ada.
- Hindari SaaS generik, gradient neon, glassmorphism berlebihan, card identik berulang, angka/testimoni palsu.

## 5. Color tokens (CSS variables, namespaced)
```css
.public-landing {
  --lp-forest:#183D2B; --lp-coffee:#6F4E37; --lp-cream:#F5F0E8;
  --lp-offwhite:#FAF9F6; --lp-charcoal:#202720; --lp-muted:#5F6F5C;
  --lp-line:#D9E0D6; --lp-white:#FFFFFF; --lp-danger:#B42318;
}
```
Gunakan lokal di landing/public layout; jangan ubah variabel global Sneat.

## 6. Typography system
- **Display**: Cormorant Garamond (600/700) untuk H1/H2 editorial.
- **Body/UI**: Inter (400/500/600/700), sudah dipakai project.
- Max 2 font families. Load fonts only in public layout head.

## 7. Spacing system
- Section padding: 96px desktop, 72px tablet, 56px mobile.
- Container: Bootstrap `.container` inside `.public-landing`.
- Rhythm: 8px base; card padding 24-32px; gap 24px.

## 8. Layout & container rules
- Use Bootstrap 5 grid/utilities. Keep `.public-landing` namespace on body/main wrapper.
- Vary composition: editorial hero, split story, data panel, timeline, asymmetric role grid, CTA.

## 9. Responsive breakpoints
- Desktop 1440/1280, Tablet 991/768, Mobile 575/390/360. No horizontal overflow. Full-width CTAs on small mobile.

## 10. Button system
- Primary: forest bg, white text; hover darker forest. Secondary: outline forest/cream. Light: for dark CTA bg.
- Always real routes/actions; no decorative `#` links.

## 11. Card system
- Subtle border/shadow, radius 12-20px, hover lift only for interactive/info cards. Do not make all sections identical cards.

## 12. Navigation system
- Sticky on scroll, mobile collapse, anchor links close menu, clear Login/Register/Dashboard CTA using actual routes.

## 13. Hero section guidelines
- Strong coffee origin photography, editorial headline, B2B subheadline, 2 CTAs, value points. Overlay for readability. No dashboard-mockup-only hero.

## 14. Image treatment
- Real high-quality photos, local in `public/images/landing/`, alt text, lazy-load non-hero, hero eager. Document source/license in `docs/design/landing-page-assets.md`.

## 15. Icon usage
- Remixicon already installed. Meaningful icons only; no decorative clutter.

## 16. Motion & animation
- Subtle reveal/hover/smooth anchor. Respect `prefers-reduced-motion`. No heavy animation.

## 17. Accessibility
- Semantic HTML, heading hierarchy, keyboard nav, visible focus, contrast, alt text, accordion accessible.

## 18. SEO guidelines
- Title, meta description, OG, canonical, semantic sections, meaningful alt, no fake structured data.

## 19. Bootstrap 5 implementation conventions
- Use grid, utilities, accordion, navbar collapse, table-responsive. Avoid overriding global `.btn/.card/.container`.

## 20. Laravel Blade conventions
- Public layout separate: `layouts/public.blade.php`. Page in `pages/public/`. Components in `components/public/` if reused. Use `route()` for auth/dashboard.

## 21. Asset management conventions
- Vite inputs for page CSS/JS: `resources/assets/css/public-landing.css`, `resources/assets/js/public-landing.js`. Images in `public/images/landing/` via `asset()`.

## 22. Rules for maintaining dashboard isolation
- Never edit Sneat global SCSS/variables for landing. Namespace all selectors under `.public-landing`. Keep dashboard layout/routes untouched.

## 23. Rules for avoiding generic AI-generated design
- No fake stats/testimonials/logos/certifications. No purple SaaS gradients. No generic “lorem” business claims. Use real domain flows and real DB data where available.

## 24. Design quality checklist
- [ ] Visual hierarchy clear
- [ ] Responsive 1440/1280/768/390/360
- [ ] No horizontal overflow
- [ ] CTA hierarchy clear
- [ ] Images relevant and licensed
- [ ] No fake data
- [ ] Contrast accessible
- [ ] Keyboard/focus ok

## 25. Implementation checklist
- [ ] Audit routes/auth/data
- [ ] Asset manifest created
- [ ] Public layout isolated
- [ ] Vite inputs registered
- [ ] Build passes
- [ ] Dashboard unaffected
- [ ] Tests relevant pass

## References
- `references/brand-guidelines.md`
- `references/layout-patterns.md`
- `references/image-guidelines.md`