# Reference tokens — Danwa Studio (measured 2026-12-07, 1440×900, headless Chromium)

Main reference: https://media.kirinholdings.com/ (corporate editorial magazine, "masthead + dated article desk").
Secondary: https://nbgcp.com/ (an editorial campaign site: giant serif words, fixed right-edge text index). Only values and descriptions are recorded; no assets, text or logos are copied.
Screens: `ref/kirink-first.png` (an age-confirm modal and cookie bar sit over the first screen; the masthead and the strip are readable behind them), `ref/scroll-kirink-masthead-after.png`, `ref/scroll-kirink-1800.png`, `ref/nbgcp-first.png`, `ref/scroll-nbgcp-concept.png`, `ref/scroll-nbgcp-visual-stack.png`.

## (a) Colour (main, by area on the first screen)
| Role | Hex | Share |
|---|---|---|
| Masthead band / page wash | `#E5E5E0` (grey, sampled bucket E0E0E0) | ≈ 55% |
| Page ground below the fold | `#FFFFFB` (body computed rgb(255,255,251)) | — |
| Ink (text, wordmark, rules) | `#000000` | ≈ 6% |
| Photograph (slide) | neutral suit greys + warm wood | ≈ 30% |
| Accents (tab-head strips, edge stripes, dots) | pale blue `#A8D1E7`, yellow `#E3DC4C`, red dot `#D63A2A`, edge stripes in 5 hues, each ≤ 14 px wide | ≈ 2% |
Saturated share of the first screen (S>0.5, V>0.3): 1.6% (k-first), 4.3% after scroll. Secondary (NB): 8.0%, olive `#434722` ground, ochre `#6A5530`, warm paper `#EFEAD8`.
**Our reading (quiet row, saturation cap = min(30%, reference) → ≤ 4%)**: graphite `#3E4650` as the one dark, a cool paper `#F3F3F0` ground, a slightly deeper wash `#E4E5E3` for the masthead, ink `#1B1F24`; accents only as 1–2 px marks (see stage-a.md).

## (b) Type
- Main: Noto Sans JP (body 16/24, 400); section H2 18 px/600 `lh 18` (small list heads) and 32 px/700 `lh 40` (feature heads, `text-24 lg:text-32`); Latin numerals and dates in Manrope (day numeral ≈ 40 px/700, month "Dec." 18 px underlined, year 12 px in a small outlined pill). Giant wordmark ≈ 520×60 SVG at first screen, shrinks to 230×28 centred in the sticky bar.
- Secondary: condensed Garamond display (80 px/96 section word "Visual", 64 px/67.8 hero line, 30 px/36 small), tight tracking; CJK body bold-ish 14–15 px at line-height 2.3.
- Ours: Instrument Serif (display) + Figtree (text), CJK Noto Serif TC/JP for headings; uppercase micro-labels tracked 0.14em.

## (c) Spacing
Header sticky 80 px; masthead block (date | wordmark | note) ≈ 180 px tall under it, separated by 1px vertical hairlines at x 357 and x 1067; dotted rule at y 263; slide strip starts y 288; page margin 32; slide 945×640 with 32 gap (neighbours at x −913 and x 977 — the next slide peeks 463 px at the right); right column list x 1000–1393 with 147 px-tall dotted-separated rows. Section top padding ≈ 160 px (H2 at y 1117 after the desk).

## (d) Radius, borders, shadow
Dotted 1px black borders everywhere (masthead rules, modal frame, tag pills, row separators); tag pills stadium with dotted outline, 11 px text; thumbs 144×96 with ≈10 px visual radius; strip slides r 12 in the viewport; no shadows. Tab-head card strip: 32 px tall tinted bar with label left, dotted leader, series name right, sitting on top of the photo.

## (e) Imagery — IMAGERY: photo
Dominant type: documentary photographs (executives, interiors, product), with a minority of flat illustrated panels in the pale-blue/yellow tab series. Slide 945×640 (1.48:1), object-fit cover, no mask; thumbs 3:2; one hero slide at a time, neighbours cut by the viewport. Our images are all real photography with film grain (photo_direction "film-grain": visible 35 mm grain, soft halation, dark wood desk, annotated paper).

## (f) Decoration
Bracket labels "( Category )" with a 6 px coloured dot inside; dated column (month / day / year) 60×40 left of each row; round-arrow circle 28 px outline at row ends; slide arrows 48×32 outlined stadium buttons bottom-left over the photo; edge stripes: 6–14 px vertical colour bars at the viewport margins that change hue by segment; keyword marquee strip; secondary: fixed right-edge text index (6 lines, 14 px condensed, right aligned, x 1373–1416, y 375–520).

## (g) Motion
Kirink: GSAP + Splide (splideMotion). Header `transition-colors duration-310`; masthead wordmark collapses from 520 px to 230 px and moves into the sticky bar on first scroll (~1 header height); slider autoplays horizontally with peeking neighbours; keyword marquee track scrolls continuously (`marquee-track`); list rows enter on scroll. Exact easing not extractable from the bundled build; recorded as ease-out ≈ 0.6–0.8 s, translateY ≈ 24 px (to be tuned in design).
NB: loading counter "100%" over a flat olive screen, then the hero lifts; sections are stacked and each poster rises over the one before; fixed right index highlights the current section; CJK copy appears line by line.
