# Reference tokens (measured with getComputedStyle, 1440x900, Dec 2026)
Main: https://www.visualscience.com/ (Framer site). Secondary: https://medical-artist.com/ (WordPress, Nectar-style theme).
Screens: ref/vs-first.png, ref/scroll-vs-900.png, ref/scroll-vs-2700.png, ref/scroll-vs-3600.png, ref/mart-first.png, ref/scroll-mart-900.png.

## (a) Colour (main)
- Page white #FFFFFF (text areas, ~45% of page), black bands #000000 (~40%), dark card #1C1C1C on black, text #000 on white, #F5F5F5 on black, secondary copy grey ~#8A8A8A.
- Accent comes only from the imagery (crimson / violet renders), UI itself is monochrome. Black solid buttons with white text, white buttons on black.
- First screen: white 80%, image colour (red/grey) ~12%, black UI ~8%.
- Secondary: white #FFF, dark band #333 with faint image, one saturated blue CTA #008ADF (flat, r0).
- Our mapping: white, ink #0B1020, cobalt #1C45C4 replaces the black buttons and bands; pale #EEF2FC; small signal orange-red #E4472B for plate markers only.

## (b) Type
- Main: Euclid Circular A Medium (geometric sans), H1 24px/24 (eyebrow-size), tagline H3 44px/48.4 ls -1.76px w500, H2 64px/70.4 ls -1.28px w500 (sentence case), H3 36px/39.6 w500, body ~22px/1.5 grey, button 20px w500.
- Secondary: Jost 400 for headings (H1 48/55, H2 42/48, H3 24/28), Poppins 16/28.8 body.
- Ours: Source Serif 4 headings (tight, -0.02em), Source Sans 3 body; CJK Noto Serif TC/JP.

## (c) Spacing
- Container 1313px content (x 56-1369), 56px side margin. Black band sections ~120-170px vertical padding. Two-column splits: heading left 553-633px, content right at x 737 (~48%).
- Secondary: 1188px container, project cards 260px wide, gap ~50px.

## (d) Radius, borders, shadow
- Buttons r4 (46px square arrow buttons, 48px tall labelled buttons), dark cards r4, tab buttons r4 (white active / black idle, 46px tall), tag chips r2 light grey fill. No shadows. Floating header utility: grey rounded frame 238x54 with black inner button.

## (e) Imagery: IMAGERY = photo for our build (reference imagery is 3D render, treated as documentary stand-in; design-plan row says real-photography / documentary)
- Reference imagery: glossy 3D molecule renders (grey + crimson) bleeding off the top right with no frame; large 16:7 framed stage image r0 (x 56-1369) with an inset dark caption card (380x316, 85% black, r4) at its left; secondary uses 260x260 square cards (4:3 crop) with title below.
- Ours: documentary photographs of plates in progress (pencil, ink, tablets, specimens, light tables), 3:2 and 4:5, r4, flush grid with 8px gaps.

## (f) Decoration
- Tag chips row (3 chips, 13px caps-less, 6px 6px padding, #EEE) under the eyebrow; big quote glyph in light grey (#EDEDED, ~160px) with 64px round portrait and 2-line quote; up/down square arrow buttons 46x46 black at bottom right; plus-icon accordion rows (dark card, 100px tall, 24px plus right).
- Line icons (atom/network, 40px, 2px stroke) above feature titles.

## (g) Motion
- Framer built-in appear effects on headings and rows (opacity + small upward shift), tab switch swaps the stage image/caption card, header collapses into a floating "menu + Get a quote" docked pill at top right after scrolling. Exact durations not measured (Framer runtime is minified); we use sp-reveal defaults.
