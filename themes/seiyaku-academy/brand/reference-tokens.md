# Reference tokens — https://moneyforward.com/ (measured 2026-12-15, 1440×900, CSS + computed values; values only, no assets copied)

## (a) Colour
| Role | Hex | Area on first screen / page |
|---|---|---|
| Primary (product tile 1 header) | #0068D5 (tag chip on it #0054AC) | ~11% saturated pixels in first screen (blue tile top edge only); the tile row is the main colour mass below |
| Secondary (tile 2 header) | #ED7100 (tag chip #C25200) | same row |
| Tertiary (tile 3 header) | #85969E (tag chip #5E6A70) | same row |
| Page ground | #F6F6F6 → #FAFAFB, white sections | ~60% |
| Text | #323232 | — |
| Hero | photo, cool desaturated blue-grey sky + skin tones | ~45% of first screen |
Takeaway for us: one flooded brand colour per card, a darker chip of the same hue for the tag, neutral grey page; our pair is cobalt on night with one warm accent.

## (b) Type
- Family: a Japanese rounded gothic (licensed webfont, "palt" feature on). Ours: Schibsted Grotesk (display) / Figtree (body), CJK Noto Sans TC/JP.
- H1 over photo: ~72px (4.5rem), weight 700, white, line-height 1.2, single line at 1440.
- Section title: 40px, line-height 1, centred. Card tagline 20px / 1.6 centred. Body 16px / 1.75. Tag chip 14px / 700. Small 12–14px.
- Fluid sizes via clamp(.8125rem, .35vw + .73rem, 1.125rem) for chips.

## (c) Spacing
- Container max-width 1800px, padding-inline 24px (<1000), 80px (≥1000) — inner content ≈1185px at 1440.
- Tile grid: 3 columns, column gap 40px (≥1000px), row gap 24px stacked below; sections padding-block 80px.
- Hero window top offset 124px (below 100px header), height ≈480px.

## (d) Radius / border / shadow
- Hero window radius ≈24px; tiles radius 16px with overflow hidden; tag chips radius 10px; outline buttons fully round (calc(infinity*1px)), 1px #323232 border, 240×48.
- Shadows: none (flat). Hairlines #C8C7CC.

## (e) Imagery — IMAGERY = photo
- Hero: one real portrait photograph (woman, three-quarter profile, looking up-left, blurred green/blue city), crop 1185×480 (2.47:1), radius 24, soft white-grey wash at top so white headline reads.
- Tiles: flat colour header holding a product UI screenshot (laptop/phone mock) cropped at the card's lower edge, centred, ~78% of card width; logo + 20px tagline below on white.
- No cut-outs; screenshots bleed off the bottom of the coloured header.

## (f) Decoration
- Tag chips (audience): 8px padding, radius 10, white 14px bold, darker tone of the tile colour.
- Bullets: 6px round dot in the track colour (orange for personal, blue for business) before link text, two columns.
- External-link icon (box with arrow) right inside outline buttons, 16px.
- Fixed header: logo left, one dark pill (login / sign-up) right, 100px tall, no nav labels on first screen.

## (g) Motion (see scroll notes in reference.md)
- Tiles: class scale-in-onload — keyframes scaleIn from opacity 0 / scale(0.7) to 1, 0.8s ease-in-out, delay 0.2s, forwards.
- Hero-adjacent text: fade-up-onload — translateY(24px)→0, 0.8s ease-in-out, delay 0.8s.
- Below the fold: fade-up-onscroll (24px, 0.8s) and scale-in-onscroll (scale 0.95→1, 0.8s), triggered when 20% visible.
- Hover: buttons transition 0.3s.
