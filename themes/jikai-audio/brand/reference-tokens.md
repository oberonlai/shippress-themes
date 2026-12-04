# Reference tokens: Main reference https://www.aza.co.jp/avsystemsolution (measured 1440x900, Chromium, 2026-12-05)
Numbers only; no assets copied. Source language is Japanese; text omitted.

## (a) Colour
| role | hex | share |
|---|---|---|
| Hero / works ground (near-black, warm) | #000000 hero video, #3B3535 works band | ~38 % of page |
| Light ground | #FFFFFF, #EFEFEF panels | ~45 % |
| Text | #333333 | - |
| Accent word (mauve grey) | #B2A0A0 (h1 first lines, "3 reasons" tail word) | ~2 % |
| Point (signal red) | #D0021B-range logo tile + header cell + menu disc | ~4 % of first screen |
First-screen saturated share about 4 % (red logo tile 160x130 plus menu disc); everything else is black, grey, white.

## (b) Type
LINE Seed JP (geometric grotesque), fallback Hiragino. h1 60 / 72 px weight 400 (bold face file), colour mauve #B2A0A0 then white; h2 section 14 px label + 40-ish px bold head (2 lines, second part mauve); h3 card 20 / 28 px bold underlined; body 14 / 24.5; nav 12 px; button 16 px 600. Latin giant marquee word "STUDY/CASE" about 96 px bold, mauve, uppercase, no tracking.

## (c) Spacing
Fixed header two tiers: 50 px top bar + 80 px keyword bar of 160 px cells (1 px hairlines); after the first screen it collapses to one 50 px bar with a 124 px red logo tile and 9 cells. Section padding 100 px top / 170-210 px bottom. Container 1320 (x 60-1380). Index rail 304 px + 30 gap + content column.

## (d) Radius, borders, shadow
Light panels: top corners 40 px (two sections overlap upward), grey card panel radius 20 px with 1 px #DDD edge; pill buttons 60 px radius, 60 px high; circle arrow disc 60 px; hairline 1 px rgba(255,255,255,.2) on dark, #CCC on light; dotted 1 px vertical dividers between cards; no shadows.

## (e) Imagery
IMAGERY = photo. Dark documentary stills of immersive rooms and install crews, 2:1 and 3:2 crops, radius 0-4 px, no masks. Works cards: photo 303x155 (about 1.96:1) over underlined title, grey pill tag, #hashtag text links. Service cards: 270x140 photo on a rounded grey panel, four across, dotted dividers, numeral 01-04 bottom-left. Video box 1280x816 inset 80 px on white, expands to full width on scroll.

## (f) Decoration
Ring-trace stat medallions: 124 px circles, dotted tick ring (SVG circle r56, white stroke, drawn trace) with 48 px bold figure and tiny label above and unit below, at hero top-left (x 32-154, y 160-285). Red logo tile. Underlined titles. Left icon filter rail with active row outlined red. Circle arrow disc beside outline pill (pill 303x60, disc 60).

## (g) Motion
Hero stat rings draw their SVG stroke trace on load (IntersectionObserver, y 62 start). Section-motion: IntersectionObserver + getBoundingClientRect progress, video box scales from inset to edge. Thumbnail slide: translateX +-24 px, 720 ms and 940 ms, cubic-bezier(.65,0,.25,1). Button hover: scale 0.38 s cubic-bezier(.165,.84,.44,1). Lenis smooth scroll; Splide carousels. Line reveal via IntersectionObserver (headline lines).
