# Reference tokens (draft, stage 1) — measured with headless Chromium at 1440x900

Primary: https://ndc.co.jp/en/  (design-studio project reel; Astro site, no scroll library, CSS scroll-snap)
Secondary: https://magculture.com/  (magazine shop; Shopify, static, no scroll animation)

## (a) Colour (NDC)
| Role | Hex | Area |
|---|---|---|
| Ground (page/rail) | #FCFCFC | ~7% (right rail), 100% behind text pages |
| Ink | #1A1A1A | text, rail line, pill outline |
| Photo stage | project photograph, full viewport | ~93% of first screen (documentary, mixed hues) |
| Accent | none on chrome; colour comes only from photos | 0% |
MagCulture: ink #262626 band, white ground, red accent ~#E30613 for caps links and the 1px frame (<4%), dusty rose rule ~#B89B98.
Our translation: steel slate #4A5964 panel (saturation low), paper #F3F4F2, ink #1B2127, one signal accent for the single CTA only.

## (b) Type (NDC)
- Sans: acumin-variable / Helvetica Neue; serif body: Source Serif 4 variable.
- H2 on photo 37.95px / 49.3px lh, weight 520, normal tracking, white; H2 on white board 25.3px / 40.5px lh, weight 520, ink #1A1A1A.
- Year pill 16.87px, sentence case. Ghost word on photo ~190px, weight 200, white at ~20% opacity.
- Body 16.87px serif. No uppercase except MagCulture caps links (letter-spacing ~.14em, 13px, red).
Our translation: Fraunces (display, opsz high, weight 300–400), Outfit (labels), CJK Noto Serif TC/JP.

## (c) Spacing (NDC)
- Container limit 93.75rem (1500px); grid 12 cols, gap 2rem; side padding 6rem; header height 4.5rem; each project item 100svh.
- Right indicator rail: x 1339–1440 (101px wide), full height; body line y 144–756 (612px).
MagCulture: 40px page margin, 4 equal cells of 340px, section padding ~140px.

## (d) Radius / border / shadow
- NDC: --border-radius .4375rem (7px) on white cards; pill radius 999px, 1px ink outline; no shadow.
- MagCulture: radius 0, 1px dusty rose rule, shared between cells; cover images sit with soft paper shadow.

## (e) Imagery — IMAGERY: photo
Documentary photography throughout (street, objects, product on neutral grey), full-bleed 16:10 stage 1339x900 (≈1.49:1), no radius, no mask; a white board 428x261 (≈1.64:1, radius 0) overlaps top-right of the stage at x 894–1322, y 17–278; caption white 38px bottom-left at x 101–260, y 800. Photos fill ~93% of width. MagCulture: tiles 1:1.1 with covers centred at 0.7:1 ratio, 4 across.

## (f) Decoration
- Year rail: 1px ink line, dashed above the pill (y 144–190) and solid below (y 218–756), pill 63x26 radius 999px 1px outline at x 1358, the pill slides down the line with scroll progress and shows the project year.
- Logo outline mark top-left 46x26, hairline.
- Ghost word 190px weight 200 white 20% behind product.
- MagCulture: red 1px frame around 4-cell mosaic, vertical mono captions on tile edges (rotated 90deg, 11px, tracking .12em), red caps link with chevron.

## (g) Motion
- NDC: scroll-snap-type y mandatory; scroll-snap-stop always; items 100svh, snap-align center; the year pill position and number update with scroll position (JS, scroll-linked); stage content cross-fades ~600ms ease; ghost word drifts horizontally with scroll.
- MagCulture: none beyond hover colour (150ms) and carousel arrows.
