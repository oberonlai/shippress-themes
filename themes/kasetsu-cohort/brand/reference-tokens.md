# Reference tokens — Le Wagon (primary), measured with getComputedStyle at 1440 × 900 (English page)

Imagery: IMAGERY = photo. Documentary colour photographs of real working people (laptops, brick walls, plants), warm, shallow depth of field, people smiling, mid-key. No illustration.

## (a) Colour
| Role | Hex | Share of page |
|---|---|---|
| Primary action | #670BFF (buttons, links, arrows, active icons) | ~3% |
| Deep panel | #371373 (the big rounded panel, rows of text + photo) | ~28% of the page height |
| Ground | #FFFFFF | ~60% |
| Text | #1B1717 (body), #212529 (nav), white on deep | — |
| Accent | amber chip bg ≈ #FFF1D6 with #9A5B00 text (hours chips), amber clock icon | <1% |
| Hero | photo (brick red / plant green) under ~35% dark scrim; white type | first screen saturated share ≈ 2% (pixel-measured, hue-saturated violet only on buttons) |
Secondary (Reforge): ground #0B0C0E, buttons #586CD1 (periwinkle), type light grey; shows the dark-ground + one saturated action colour relation.

## (b) Type
- Display: CircularStd-Medium (geometric grotesque), h2 44px / 48px line height, weight 500, letter-spacing −1px; hero h1 ≈ 4.2rem white, two lines.
- Body: Inter 16/24, deep-panel body 17px/24 white 85%. Card title 18px 700. Chip 12px 700 caps, tracking .04em. Buttons 15px 700.
- Case: sentence case headings, caps only on chips.

## (c) Spacing
- Container 1280 (x 80–1360); hero window x 92–1348 (1256 wide), top 85, bottom 655 (570 tall) on the 900 screen. Section padding 80px top; deep panel inset 80px each side, 1984px tall, rows spaced ≈ 100px. Card grid 4 across, 294 wide, 24 gap (x 84–1332), photo 294 × 150, body padding 16.

## (d) Radius, border, shadow
- Hero window r16; buttons r8; 1px outlined twin button (white on photo, violet on white); cards r8 with 0 4px 14px rgba(0,0,0,.12) soft shadow; deep panel r40 top corners; row photos r30 with mixed corners (one corner larger); chips r999.

## (e) Image presentation
- Hero: one photo 1256 × 570 (2.2:1), r16, portrait person at right, left third dark enough for text. Course cards: 294 × 150 (1.96:1) photo flush top. Deep panel rows: photos 440 × 300 (1.47:1), alternating left/right, r30. Photographs only.

## (f) Decoration
- Full-time / Part-time pair: 24px line icon (violet calendar, amber clock) + bold label + grey sub-line, two cells centred above the cards. Pill tab switch (grey r999 capsule, 4 tabs). "Learn more →" violet text + thin arrow. Deep panel carries white outline button with arrow (r8, 1px).

## (g) Motion
- No scroll animation library (no GSAP / AOS / ScrollTrigger); Stimulus + Bootstrap. Tab panes `.fade` 150ms linear. Splide carousel (slide, 400ms ease). Header gets a hairline shadow after scroll. Hover on cards: shadow lift.
