# Reference tokens: freee (measured with getComputedStyle, 1440 x 900, headless Chromium)

Source: https://www.freee.co.jp/ — screenshots in `ref/freee-first.png`, `ref/scroll-freee-1000.png`, `-2000`, `-3200`, `-4500`. Values only; no assets, copy or logos reused.

## (a) Colour
| Role | Hex | Where | Area (first screen) |
|---|---|---|---|
| Primary cobalt | `#2864F0` (rgb 40,100,240) | header CTA (r5, 14/700 white), full-width card foot bars, 14 elements | ~8% flat; hero banner gradient sky-blue adds ~25% |
| Deep blue (links, h3, headings on pale) | `#1E46AA` (30,70,170) | h3 24/700, section pill labels | text only |
| Navy | `#143278` (20,50,120) / `#1D46A9` | dark foot bars | <3% |
| Pale cobalt wash | `#EBF3FF` (235,243,255) | persona bands, card heads, tiles | ~20% below the fold |
| Warm grey ground | `#F7F5F5` (247,245,245) | company band | ~15% |
| Text | `#323232` headings/body, `#595959` body default | | |
| Accent (CTA on hero only) | orange `#FF6A13`-ish | hero banner CTA | <3% |
| White | `#FFFFFF` | page, cards (24 elements) | ~45% |
Ratio: white 45 / pale cobalt 20 / grey 15 / cobalt 10 / navy+text 8 / accent 2.

## (b) Type
- Family: Noto Sans JP only (Latin falls back to it). Body 16/24 (lh 1.5), weight 400, `#595959`.
- h2 34/51, 500, letter-spacing 1.36px (0.04em), `#323232`. h3 24/36, 700, `#1E46AA`. Pill label 24/700.
- CTA text 14 px 700 header; hero CTA ~26 px 700. No uppercase (JP).

## (c) Spacing
- Container 1068 px (hero banner 1068 x 300, r16); header content 1290 wide.
- Section padding: 48/80, 75/120, 120/140 px. Two-up cards 518 px each, gap 32. Page height 6896 px.

## (d) Radius, border, shadow
- Hero banner r16; cards r16 on foot bar corners only (`0 0 16px 16px`); header CTA r5; pill labels fully rounded outline 1px `#1E46AA`-ish with notches; soft card shadow `0 2px 8px rgba(0,0,0,.12)`.
- Buttons: solid cobalt full-width bars fused to the card bottom, white 18 px 700 label + chevron `>`.

## (e) Imagery — IMAGERY: photo
Mixed site: hero banner is a 3D mascot render and flat line illustrations carry the persona bands, but the customer-story zones use documentary photographs. We follow the photographic zone (design-plan requires real documentary photography): customer portraits cut as circles (200–275 px, one 560 px) clustered around a centred statement on a pale-cobalt band whose top edge is a soft curve; a desaturated, blurred photo wall (4 stacked tiles each side, ~50% grey wash) behind a white-ish statement block; product mockups in 16:10 cards. Light, natural, unposed, warm skin tones, no studio gloss.

## (f) Decoration
- Notched outline pill label above section titles (1px border broken at top and bottom centre, flanked by small dotted line under hero label).
- Pager: two-bar pause button under the hero (ø20). Chevron `v` toggle tab under audience cards. Down arrow 96 px thin line between photo cluster and next block. Cloud outlines (illustration) — not borrowed.
- Product tiles: two rows of pale-cobalt rounded tiles (r10, 112 x 112 icons and 274 x 112 wordmarks) drifting in opposite directions.

## (g) Motion
Almost none: Swiper hero slider (autoplay with a pause button), button hover `transition .2s ease`, mega-menu `.5s/.3s ease`. Fixed header (position fixed, white). No scroll reveals, no parallax; sticky signup modal on scroll (fixed, bottom).
