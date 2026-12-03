# Reference tokens: plan-b.co.jp (measured with getComputedStyle, 1440 x 900, 2026-12-04)
Only values and descriptions. No assets, text or logo are copied.

## (a) Colour
| Role | Hex | Where | Share of home |
|---|---|---|---|
| Accent (main) | `#C8161D` | full-width "+" bars under cards, news chips, hero button, tile buttons | ~3 % |
| Accent hover | `#E60012` | bar background on card hover | |
| Ink | `#111111` | body, card titles | text |
| Ground | `#EEEEEE` | page ground between tiles, header after the fold `rgb(240,240,240)` | ~45 % |
| White | `#FFFFFF` | service cards, news panel | ~25 % |
| Black band | `#000000` | "SERVICE" section opener, full-bleed, ~220 px tall | ~8 % |
| Meta grey | `#999999` | dates | text |
| First screen | warm pink photo pair (two portraits) 700 px tall + black band 200 px | | photo ~78 % of first screen |

## (b) Type
- Headline: OpenSans-Bold 80 px (8rem) / lh 1.375 (110 px), weight 700, letter-spacing 0.2em, uppercase, three stacked lines, white on photo (dark variant `#111` switches by a background-brightness check, threshold 57).
- Sub line: display slab face 18 px / 38 px, weight 600, ls 0.1em, white.
- Section title (caps): OpenSans-Semibold 24 px / 1, ls 0.1em, white on black band; sub-label 13 px bold, lh 1.92, with a 30 x 2 px white rule above it.
- Card title: 18 px / 32, regular, ink. Card text: 12 px / 18. Bar label: 14 px, lh 1, uppercase Latin.
- News: heading 20 px ls 0.1em; chip 12 px bold ls 0.06em white on accent; date 15 px `#999`; item title 15 px / 26, ls 0.05em.
- Menu: 14 px bold, ls 0.05em; header height 100 px.

## (c) Spacing
- Page gutter 20 px; tile gap 20 px; container full width (1400 px content at 1440).
- Service cards: 3 equal columns 453 px, photo 453 x 326 (1.39:1), text padding 40 20, bar inset 20 px (413 px wide, 45 px high).
- Section opener band: padding ~ 70 px top, 34 px bottom.
- Mixed tile wall: 690 px wide tiles (two columns, 20 px gap), 320 px high; news panel 690 px wide.

## (d) Corners, borders, shadow
- Radius 0 everywhere. No shadows. Cards separated by the grey ground only. News rows split by 1 px `#DDD` rules. Scroll bar of the news list is an outlined pill (1 px dark, 12 px wide) at the right.

## (e) Imagery: IMAGERY = photo
- Photographs, high-key, saturated colour backdrop in the hero (pink studio set), documentary office portraits in cards (bright, daylight, plants, laptops).
- Hero: two photos, 50 / 50, each 720 x 700, full height of the KV, abutting, no gap; the headline crosses the seam.
- Service cards: 1.39:1 photo on top, flush to card edges (0 radius).
- Link tiles: 690 x 320 (2.16:1) photo dimmed to ~55 % with caption block at left 20 %, vertically centred; one tile is a flat grey card with a logo.
- Hover: photo scale 1.0 to 1.05, 0.6 s, cubic-bezier(.3,.74,.5,.93).

## (f) Decoration
- Short rule under the headline: 3 px x 50 px ink / white, centred.
- Rule above section sub-label: 30 x 2 px white (15 x 1 on mobile).
- "+" glyph before every bar label (16 px, white).
- Date chip: solid accent rectangle 142 x 24.

## (g) Motion
- Hero halves: left half `translateY(6%) scale(1.05)`, right half `translateY(-6%)`, opacity 0 to 1, 1 s, cubic-bezier(.8,0,.24,1), right half delayed 0.08 s; trigger = class `show` added after the image loader finishes. Overlay rule fades in 0.6 s with 1 s delay.
- Header: transparent over the KV; once scrollTop >= KV height - header height a `scroll` class slides a solid bar in (0.4 s cubic-bezier(.47,0,.275,.8)).
- Buttons: background 0.6 s cubic-bezier(.3,.74,.5,.93).
- News list: custom scrollbar, drag/inertia scroll.
- Library: jQuery + own helper (lib.js), easeljs for the loader. No GSAP / AOS.
