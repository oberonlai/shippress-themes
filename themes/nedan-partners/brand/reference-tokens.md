# Reference tokens (measured with getComputedStyle at 1440x900, 2026-12-07)

Primary reference: https://willstyle.co.jp/ (Kobe web/branding studio; photographic, pale, quiet).
Secondary reference: https://www.loyal.co.jp/ (print/web content studio; pale paper ground, slate-blue band).
Only values and descriptions are recorded; no assets, text or logos are copied.

## (a) Colour (willstyle)
| Role | Hex | Share |
|---|---|---|
| Ground | #F0F0F0 (body) with pale pastel glow washes | ~70% |
| Text | #2C2F32 | ~10% |
| Card / button white | #FFFFFF | ~8% |
| Ink pill (header CTA) | #1A1A1A | <1% |
| Hairline | #DDDDDD | <1% |
| Photo content | documentary, mid-tone | ~12% |
Loyal adds: ground #F5F5F5, text rgba(0,0,0,.8), slate band #4D637D (about 6% of the page), accent blue #3E8BE5 (hero only; NOT borrowed).
First-screen saturation of the reference: ~0% (hero is a pale glow; one saturated element would be the photos). Our cap: min(30%, ref) -> keep well under 15%.

## (b) Type
- Family: Manrope (Latin, weight 300-500) + CJK gothic fallback. Body 16/25.6 (1.6), weight 400, normal tracking, no uppercase.
- Hero statement: 50px / 75px line height (1.5), weight 400, two lines.
- Section label: 24px / 38.4px weight 500; eyebrow with a small grey dot, 14px, grey.
- Service cell title: Latin, 52px / 52px (lh 1.0), weight 400 (reads light), two lines, tight; sub-label 22px / 35px; caption 12px.
- Button: 14px / 16.8px, weight 400.
- Loyal: Latin labels 33.5px / 600 / 0.07em in accent colour; giant ghost phrase ~190px light grey (rgba .08).

## (c) Spacing
- Container 1320px (60px side padding at 1440); grid 12 cols.
- Service cells: 518 x 738, padding 40, three across with the track running off the right edge.
- Hero: 3308px tall scroll stage with a 900px sticky ground; about block 791px; case block 1349px; footer block 504px.
- Loyal sections: padding 204px top or bottom, side 46.5px.

## (d) Corners, borders, shadows
- Cells: 1px #DDD right rule only, radius 0. Buttons: white, radius 8px, padding 9.6 x 19.2, with a 24px arrow glyph before the label. Header CTA: ink pill, radius 999, 120 x 42. Round 40px icon buttons.
- News chip fixed bottom-right: white, radius 8, 290 x 60, thumbnail 44px grey square, date 12px grey + 2-line title 14px; no shadow.
- Loyal chips: radius 32px, bg rgba(0,0,0,.06), 14px, with a 6px accent dot before the label.

## (e) Imagery - IMAGERY: photo
Documentary photographs of people at work and desks (hand holding light, person at laptop on pale wood desk, group outdoors, walking shadow on grass) plus UI screenshots in grey frames. Ratios: 1.5:1 landscape (≈409x278 hero tiles), 4:3 (333x225), 1:1.2 portrait (360x342), about-row photos 360 and 430 wide. Radius 0. Photos float at different depths across the pale field (translate drift, slight scale), the left photo bleeds off the viewport edge. In the about block: photo | text column (≈350px) | photo, text between at 33%.

## (f) Decoration
- Fixed bottom-left rotating text ring "20th anniversary" (≈100px) - not borrowed (already used by another theme).
- Soft multi-colour glow washes drifting behind the pale ground (radial, very low contrast).
- Eyebrow = 6px grey dot + 14px label. Hairline cell dividers 1px #DDD. Line icons 40px, 1.5px stroke, above each cell title.

## (g) Motion
- Lenis smooth scroll + GSAP ScrollTrigger: hero photos drift on scrub (different speeds), services block pinned ~3480px while the three-cell track slides left.
- IntersectionObserver reveals: 0.8s cubic-bezier(0.19, 1, 0.22, 1) and 1s same ease; hover 0.2s cubic-bezier(0.215, 0.61, 0.355, 1); 0.3s for buttons.
- Loyal: hero word-by-word fade (Latin line), ScrollTrigger-driven giant ghost phrase that slides sideways, horizontal swiper for works.
