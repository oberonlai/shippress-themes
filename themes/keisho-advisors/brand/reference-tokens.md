# Reference tokens (primary: Egon Zehnder home, measured 1440x900 with getComputedStyle; secondary: PwC family-business page)

## (a) Colour
| Role | Hex | Share (first 2 screens) |
|---|---|---|
| Ground | #FFFFFF | ~62% |
| Text / ink | #242424 | ~6% |
| Photo (low-key, dark-warm, desaturated, plum-tinted at left) | ~#2B2224–#8A8478 | ~30% |
| Pale gradient wash band (white to cool mist) | #FFFFFF to ~#DCE8F0 | consultants band |
| Accent (links, round buttons, arrows) | #B61A37 | <2% |
| Footer pre-band | #58585A | strip |
PwC secondary: ink #000 / body #2D2D2D, panel grey #F5F7F8, accent orange used only in video caption; sticky strip #F5F7F8.
First-screen saturated share: ~3% (accent only). Ours must be ≤ min(30%, reference) = quiet, saturated <= 8%.

## (b) Type
- Display: serif (coranto-2) 400, h1/h2 40px/50px, normal tracking, sentence case; h3 21px/27.3px. PwC h1 55px/65px, h2 38px/49.4px (Charter, 400).
- Body/UI: MessinaSansWeb 400, 16px/24px; lead 18px/24px weight 700; nav 16px 400 #242424 (header 86px, white, fixed).
- PwC body 16px/27.2px; h3 sans 700 28px/36.4px.

## (c) Spacing
- Container content x 120 to 1320 (1200 wide); hero slide full 1440 wide, 570 tall (ratio 2.53), 50px below header with ~0 side inset; intro block centred 902 wide starting y~803 (below the photo).
- Section padding ~80–96px; two-column split heading/lede at 120 / 740 (gap ~40). Card grid 3 columns 384 wide, gap 24 (portraits 384x216).
- PwC: container 50–1390, hero 1340x350 (3.83:1) under title + one-line subline.

## (d) Radius / border / shadow
- Buttons: full pill (~27px radius), solid #B61A37 white text 16px/600, padding ~16x34; secondary pill outline 2px #B61A37 with pin icon. Portrait images radius 0–4px; insight cards radius 12px. No shadows; no borders on cards.
- PwC: sharp rectangles, hairline 1px #DDD dividers, no radius.

## (e) Imagery — IMAGERY: photo
Real documentary photography, shallow depth, desaturated and dark-warm (low-key), blurred-motion slides in the hero carousel. Hero 2.53:1 (1440x570), 0 radius, soft white feather on left and right edges (CSS gradient fade element `__fade--start/--end`), carousel arrows at x=45 / 1395, 4 dash pager marks centred at y~672 (30x3, grey, active white), round white 60px play disc centred. Portraits 16:9-ish 384x216, flush to the container, caption below (name serif, role sans, "Read more →" accent). PwC hero: group photo of mixed generations at a table, low-key warm, 3.83:1, 0 radius, 1340 wide; secondary mid photo 1.77:1.

## (f) Decoration
Thin 30x3 dash pager; 12px-radius feature cards; pale gradient wash (white to mist, with fine grain) behind the consultants band; "Read more →" arrow links accent #B61A37 with 20px thin arrow; PwC sticky sub-strip (#F5F7F8, 50px) of related-services links and bottom docked "Get in touch" bar 70px with serif title.

## (g) Motion
Hero: Splide carousel (loop, draggable), slow cross-fade between slides (Splide fade type; duration not measured). Cards/insights: Vue `fadein-enter-active` transitions on enter (opacity fade, short). Header fixed white. No parallax, no scroll-jacking. PwC: no scroll effects; docked bar slides up after the first screen (not measured).
