# Reference tokens — SUUMO (https://suumo.jp/), measured 2026-12-15 at 1440x900 (headless Chromium, getComputedStyle + pixel sampling)
Only values and descriptions. No assets, text or logos copied.

## (a) Colour
| Role | Hex | Area (first screen, approx.) |
|---|---|---|
| Top bar / header green | #5AAE08 (bar), #6FBA2C | 5% (44px bar) |
| Section / h2 green | #68AF29 (h2), #358D23 (section titles), #6BA439 (footer band) | text + label bars, 6% |
| Sky blue (illustrated band) | #79D6FF / sampled #20C0F0 | ~7% |
| Hill greens in the illustration | #50A000, #70C020, #A0D080 | ~10% |
| Pale green panels | #E8EFE2, #F5F8F3, #DDE5D7, #E9F6DC | 8% |
| Page white | #FFFFFF | 54% |
| Body text | #333333; button text #263C2A | - |
| Link | #004CCA | - |
Saturated-pixel share of the first screen (s>0.5, v>0.3): 21.6%. The bold read comes from one saturated green carried by bar, labels, frame and hills, against white, plus one cyan sky.

## (b) Type
Family: system Japanese gothic stack (Meiryo, Hiragino Kaku Gothic). Body 12px / 16.8px / 400 / #333. H2 23px / 32.2px / 700 / #68AF29. Section title 16px / 16px / 700 / #358D23 with 8px 0 5px 8px padding. Button label 14px / 700 (19.6px lh), small 12px / 700. No tracking, no uppercase. Dense, 12–14px.

## (c) Spacing
Container about 950px (x 245–1195 at 1440); left column 650px, right column 280px, gap 20px. Panels pad 5–14px. Section gaps 40–60px. Footer band 240px. Sky illustration band 44–350px tall (first screen top).

## (d) Radius / border / shadow
Buttons: r5, 1px light-grey border, inner lower-edge 2px grey (pressed look), white fill. Map card: 4px solid green frame (#68AF29) over white, r5, light inner border. Label bars: solid green, white 18px bold centred, square top. Right-column boxes: 1px #CCC border with 3px green top edge, grey-gradient header. Section heads: 4px left green bar + pale grey gradient underline. Shadow: none, one subtle inner shade on buttons.

## (e) Imagery
IMAGERY: illustration for the first screen and the decorative bands (flat vector panorama: hills, houses, ferris wheel, river, snow in winter, tiny mascot characters, a gold "No.1" medal); photos only in small promo/article thumbnails (120x75, r0, 1px frame). The panorama is full-width x 306px, edges fade into white by a wavy hill line; shapes are flat fills with thin darker outlines, no gradients except sky. Mascots (rounded blob characters in 5 colours) appear in section corners holding props (book, laptop).

## (f) Decoration
Gold circular "No.1" medal 90px, placed left of the hero card, overlapping the sky band. Mascot cluster at the foot of the sky band (left and right ends), one peeking mascot per section head (60–70px, right end of the head). Pale cloud shapes in the sky band. Seasonal background swap (id "monthly background"): snowman and flakes in December.

## (g) Motion
No CSS keyframes, no transitions on load, no scroll effects; document.getAnimations() empty at rest. Only the monthly illustration swap (server-driven) and link hovers. Scroll-effect note: none.
