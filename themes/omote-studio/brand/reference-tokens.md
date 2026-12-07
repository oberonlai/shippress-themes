# Reference tokens — measured (getComputedStyle, 1440×900, Chromium) from the primary reference

Source: https://record.monakadesign.com/ (a one-page design-studio portfolio, built in Framer). Only values and descriptions are recorded; no assets, copy or logos are copied.

## (a) Colour
| Role | Hex | Share of first screen |
|---|---|---|
| Ground (near-black, grain-noise overlay) | #141416 | ~72% dark pixels |
| Main accent (lime) | #A5E02E | ~10% saturated pixels (text, rules, sticker) |
| Paper (About band, ground inversion) | #F4F4F0 | 0% first screen, one full band lower |
| Ink on paper | #141416 / #1B1B22 | text |
| Off-white text on dark | #F4F4F0 | captions |
| Work-tile colours (red-coral, yellow) | in the pictures only | ~10% |

## (b) Type
- Display: Panchang 800, extended grotesque, uppercase. Wordmark 1360 px wide ≈ 190 px tall; section words 104 px / 98.8 px line, -2 px tracking; numerals "01" 72 px (hero case) and 190 px (service cards); "Side A" 187 px.
- Sub-heads: Panchang 700, 40/48 px, -0.6 px, uppercase.
- Label/caption: Montserrat 600–700, 11–13 px, +1 to +1.54 px tracking, uppercase; body Montserrat 500 13–14 px, line-height 1.5–2.
- JP sub-lines: Zen Kaku Gothic New 11–14 px.

## (c) Spacing
Page gutter 40 px; section padding-top 140 px; container full-bleed to a 40 px margin (no max-width box); three-cell meta row under the wordmark (left / centre / right); works section is 3997 px tall holding a 900 px sticky stage.

## (d) Radius, borders, shadow
Radius 0 on pictures; 100 px / 50% only on pills, discs and the vinyl; 10 px 10 px 0 0 on service tab ears. Borders: 1 px lime, 1 px lime at 40%, 2 px ink on paper. Corner brackets (L-shapes, ~22 px arms, 1 px lime) around framed pictures. No box shadows except a soft drop under the tonearm/disc.

## (e) Imagery — IMAGERY: photo
Pictures are flat work mock-ups (logo on a gradient field, a poster, a red-coral abstract print) plus one blurred, heavily grained black-and-white portrait; everything carries a film-grain noise overlay. Work tiles: landscape 330×200 (corporate card), landscape 470×250 (event), small 250×160 (portrait blur), portrait sleeve 290×365 in the pinned stage. Square (r0) edges, corner brackets, a lime starburst "NEW" sticker straddling the top-left tile corner, captions in tiny caps beneath/above. Pinned stage: round disc 610 px diameter on the left (vinyl, with the work as the label), tonearm crossing to the centre, portrait sleeve in the middle, caption column right.

## (f) Decoration
Lime starburst stickers (8–12 points, 52–100 px, rotated ~-12deg, with a word in them); 8-point asterisk outline 24–40 px; "+ +" and "× × ×" glyph rows in dimmed lime; a checkerboard strip 200×18 px (6 px squares) top-right of the section head; hairline rule after each section word with "001" index and a JP sub-label under it; a small spinning-record glyph (50 px) left of each section word.

## (g) Motion
Framer Motion (no GSAP/Lenis found). Pinned works stage swaps tracks while scrolling (arm + sleeve), Services cards stack as folder tabs and each rises over the previous (sticky); the hero tiles float with slight parallax, sections reveal with short fade + 20–40 px rise. Values are estimated from scroll sampling (see stage-a.md table).
