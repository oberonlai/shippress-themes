# Reference tokens: Speeda (main) + SATORI (secondary)

Measured 2026-12-07 with a headless Chrome at 1440x900 (getComputedStyle where noted, otherwise read off the screenshot). Only numbers and descriptions; no assets, copy or logos reused.

Main: https://jp.ub-speeda.com/ (screens: `ref/speeda-first.png`, `ref/scroll-speeda-*.png`)
Secondary: https://satori.marketing/ (`ref/satori-first.png`, `ref/scroll-satori-900.png`)

## (a) Colour (Speeda, share of painted area on the first screen / whole page)
| Role | Hex | Share | Where |
|---|---|---|---|
| Ink | #191919 | text only | headings, body |
| Primary (vivid red) | #E60F3D | about 1% (button + dash marks) | download CTA pill, short bars above headings, highlight words, stat numeral |
| Primary deep | #D30030 | hover | CTA hover |
| Primary bright | #F72A48 | gradient stop | headline sweep |
| Tint | #FFE8E8 | small | pale pill CTA, light-up row |
| Ground | #F5F5F5 | 40% of the first screen | hero band and alternate sections |
| White | #FFFFFF | 30% | logo block, cards, sections |
| Mid grey | #CBCBCB | 4% | rules, dividers |
| Gradient rim | pink #FF9AAE to lavender #B9A4E8 | hairline | 6px rim around framed panels |
Vivid share (saturation >0.55, value >0.45) of the first screen: Speeda 2.7%, SATORI 32.4% (teal band + orange CTA). Our version raises the saturated area to a vivid 20-30% with a vermilion ground block, still under the 55% cap.
SATORI: teal #22757A to #3FA98A band, orange CTA #FF8800 (r6, shadow `rgba(34,117,122,.24) 6px 6px 12px`), white cards.

## (b) Type (Speeda)
- Family: Shorai Sans (gothic, loaded via fontplus) with Noto Sans JP 500 fallback; `palt` feature on, root `font-size: 62.5%`.
- h1 32px / 44.8px / weight 400 (Demi face) / tracking 0.96px (3%) / ink; product name inside it gets a gradient fill.
- h3 (card titles) 24px / 33.6px / tracking 0.72px (3%).
- Chips and links 14px / 24.5px / tracking 0.21px.
- Section titles are set with a coloured key phrase: ink words plus 1-2 words in red, with a 2-digit tag ("01", "02", "03").
- SATORI: h1 40px weight 700, CTA 16px / 700, YakuHan JP + Noto Sans JP.

## (c) Spacing
- Page: 1040px content area + sticky 400px right column on desktop (the form rail); inside it 880px text column, 80px side padding.
- Header 80px tall, sticky, two pills at right (pale pill + solid red pill, 44px tall).
- Section padding 120px / 140px / 160px top and bottom (three sections measured: 120, 140, 160).
- Hero: left text column 310px wide at x80, framed image 515px wide at x445, 570px tall hero band, logo block under it 205px tall.
- Logo grid 6 x 2, 160px cells, no borders, 40px row gap.

## (d) Radius, border, shadow
- Chips and pills: radius 9999px; chip padding 11px 16px 10px; white fill.
- Framed panel: radius 24px, 6px gradient rim (pink to lavender), white fill inside, no drop shadow.
- Cards: white, radius 8px, 1px #E5E5E5.
- SATORI cards: white, radius 6px, soft shadow `0 4px 12px rgba(0,0,0,.08)`.

## (e) Imagery
IMAGERY: photo (decided for our theme, see stage-a.md). Speeda's own imagery is mixed: product UI screenshots inside gradient-rim frames, flat vector use-case figures (240 x 170, line plus pastel fill), and a stat block. SATORI uses light flat illustration. Neither is photo-led, so our photo set is a conversion of the concept (a framed "product window") into a real photograph of a wall-sized account map, high-key and bright.
- Framed window: ratio about 1.6:1, radius 24px, gradient rim 6px, centred in the left half.
- Logo tiles: 160 x 50 greyscale marks, even grid.
- Case thumbnails: 3:2, radius 8px.

## (f) Decoration
- Short red bar (about 24 x 4px) above each heading or list item.
- Key phrase in red inside an ink headline.
- Underlined keyword chips above the h1 (4 keywords, 1px ink underline, 14px).
- Stat sentence: a big red numeral (about 40px) inside a 16px sentence, centred over the logo grid.
- Circle arrow (36px outline circle, arrow slides out and in on hover: `-translate-x-full` and back).
- SATORI: "slash-flanked" caption above each scenario card, teal text between two short diagonal strokes.

## (g) Motion
- Smooth scroll: Lenis (class `lenis` on html).
- Headline gradient sweep: `background` slides across hard colour stops, 0.7s, delay 0.7s, `cubic-bezier(0.43, 0.05, 0.17, 1)`, runs once on load.
- UI transitions: 0.3s `cubic-bezier(0.26, 0.06, 0, 1)` for colour, opacity and transform; header button colour 0.3s, background 0.6s.
- Header fades 0.5s.
- Row "light" keyframe: background flashes to #FFE8E8 at 25%.
- Hover: circle-arrow slides out and in, 0.3s.
- SATORI: logo strip is a Swiper autoplay loop; popups 0.3s ease-in-out.
