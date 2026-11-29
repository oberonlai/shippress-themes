# Reference tokens: www.claska.com (measured 2026-11-30, Chromium 1440 x 900, computed styles)
Only values and descriptions; no assets, copy or logos reused.

## (a) Colour
| Role | Hex | Share of first screen |
|---|---|---|
| Ground | #FFFFFF | ~62 % |
| Ink (text, 3 px masthead rule, 1 px rules) | #000000 | ~3 % |
| Secondary grey (hover text, dates) | #666666 | <1 % |
| Pale panel (reveal cover) | #EFEFEF | <1 % |
| Photographs (muted, pastel, near-grey) | various | ~34 % |
Saturated pixels (S>0.45, V>0.24) on the first screen: **1.8 %** (one yellow sticker). The page is monochrome chrome around quiet photographs.

## (b) Type
- Body: Hiragino Kaku Gothic ProN / YuGothic sans, html 10 px, body line-height 1.8, weight 400; p 1.2rem (12 px).
- Nav: uppercase Latin, 10 px base scaled by rem, weight 500, letter-spacing wide (~0.15em), padding 30px 10px per item, 7 items across a 1000 px box.
- Tile labels: white (or black) geometric caps, ~20 px, tracked 0.12em, centred on the photo; wordmark logo images.
- Serif (Hiragino Mincho) only inside article bodies. News line: 12 px, date in grey italic, category chip 8 px on #EFEFEF.

## (c) Spacing
- Container 1000 px (header + news box), tiles container 960 px at x 240; header 228 px tall (logo 65 x 94 at y 30; nav y 157-228; news strip y 228-287).
- Tiles 300 x 240 (5:4), column gap 30, row gap 30; 3 columns; 8 tiles; whole page only 1507 px tall.
- Footer: 3 px black top rule, two text links left, "PAGE TOP" right, copyright 9 px.

## (d) Radius, border, shadow
- Radius 0 everywhere. Borders: 3 px #000 above nav, 1 px #000 below nav and below news strip. No shadows.

## (e) Imagery (IMAGERY: photo)
- Main images are real photographs of rooms, products and people (muted, pastel, airy), a few flat logo-on-colour tiles. One tile is a 2 x 2 mosaic of four product photos.
- Ratio 5:4 (300 x 240), radius 0, no mask, no overlap; the centred brand label is printed straight onto the photograph (no scrim), occupying the tile centre. Grid is 3 across, centred, with 30 px gaps.

## (f) Decoration
- 3 px / 1 px ink rules framing the nav; a yellow Ø80 sticker rotated ~-15deg on tile 1; vertical double-chevron stepper at the news strip right (16 px). Footer rule 3 px. No dots, no shapes.

## (g) Motion
- Whole `.wrap` fades 0 -> 1, 0.8 s ease, 200 ms after load (class `show`).
- Image hover: `a:hover img { opacity: .76 }`, transition 1 s ease; link colour 0.3 s ease.
- `.inview` (jquery.inview, viewport-enter): `.blackline` text rises translateY(60px) -> 0 with opacity 0 -> 1 over 1 s (keyframes hold opacity 0 to 30 %), while a #EFEFEF cover (::after, full size) wipes away; hidden state removed on first view.
- Header shrinks to a small variant after 200 px scroll (class `small_header`, scroll listener).
- News strip: manual vertical paging (next/back), one article visible, slide by one article height.
- Gallery pages: slick fade slider, autoplay 5 s, fade speed 800 ms, ease-in-out.
