# Reference tokens (measured with getComputedStyle at 1440 x 900; values only, no assets copied)

Main reference: https://plus-nido.com/ (brand / UX design company site; violet gradient + charcoal work wall).
Secondary: https://gyre-omotesando.com/artandgallery/shibuya/ (exhibition microsite; dotted drafting grid, dimension lines).
Screens: `ref/nido-first.png`, `ref/scroll-nido-*.png`, `ref/gyre-first.png`, `ref/scroll-gyre-*.png`.

## (a) Colour
| role | main (nido) | share | ours |
|---|---|---|---|
| first-screen ground | #D2D2D2 grey grain with 1px vertical hairlines | 90% of first screen | night #0E0A1C |
| hero object | glossy violet-pink blob #8249E6 / #F1B3E7 | 9% | violet panel #7C3AED |
| gradient field (second screen) | #9571E4 violet, #EB79BD pink, #947BED blue-violet | 100% of that screen | violet to lilac gradient #7C3AED > #A78BFA, small pink #F472B6 |
| work wall ground | charcoal #353535 | ~60% of page | night #0E0A1C / #17122B |
| text on dark | #A0A0A0 captions, #FFFFFF titles | - | chalk #ECEAF4, captions #A9A4C4 |
| text on light | #151515 | - | #14102A |
| glow orb | #693B74 to #A87CE9 radial behind work pair | - | #7C3AED radial |
Secondary (gyre): white #FFFFFF with 2px dotted grid, ink #333333 label bars, accent photos.

## (b) Type
- nido: headings Cinzel 400-500 (serif caps) 138px / 117px line / -0.04em (section word), 100px / 85px, work names 44px and 32px / -0.02em; body Noto Serif JP 16px / 28.8px / 500 / -0.02em; tags Noto Sans JP 12px / 21.6px; nav Cinzel-like caps 14px.
- gyre: Noto Sans JP 700 40px titles on dark bars, body 20px / 40px lines in lead, effra (Typekit) 14px caps nav.
- ours: Outfit (display, 200-700, caps tracking 0.04em, section words 5.5-9rem weight 200) + Manrope (body 16-17px / 1.75).

## (c) Spacing
- nido: page gutter 40px, work images 570px wide (2-up at x 87 and x 783, gap 126) and a 1102px wide single at x 169; blocks ~140-200px apart; section words 117px tall.
- gyre: section padding 107px sides; two-column 746 / 436 with 60px gutter; dimension lines above each column.
- ours: container 1240, gutter 40 (20 mobile), block padding 120-160 desktop / 72 mobile.

## (d) Radius, border, shadow
- nido: radius 0 on all work images, no borders, no shadows; only glow orb. gyre: radius 0, 1px hairline #999 dimension lines, 2px label bars, no shadow.
- ours: radius 0, 1px hairlines, one soft violet glow (radial, no box shadow).

## (e) Imagery
IMAGERY: photo. Both references show real photography / product mockups on neutral ground; gyre uses documentary exhibition photos (grey, black-and-white crops, one saturated accent object). Work images are 1.78:1 and 1.4:1 landscape, square 1:1 and tall 0.62:1 crops, no masks, abutted pair (nido) or fragments with white gaps (gyre). Positions: nido work pair spans 570px each with different heights (321px and 625px tall), caption block below; gyre photos butt against grid lines and sit flush to left viewport edge at different widths.

## (f) Decoration
- nido: 1px vertical hairline columns every ~218px on the first screen (7 columns), grain overlay, caption lines "/ tag" in 12px grey.
- gyre: dimension lines 1px #999 with arrowheads and a mm label centred (746, 436), + ticks 12px at block corners, dotted grid 2px dots every 20px on #FFF, vertical caps ghost text (SHIBUYA x3) outlined, label bars with stepped lower-right notch.
- ours: tape lines (3px, chalk #ECEAF4 at 60%) along the diagonal and the gallery floor, dimension line with mm label, dotted grid on chalk bands.

## (g) Motion
- nido: Lenis 1.3.26 smooth scroll; opacity+transform transitions 400ms cubic-bezier(.4,.4,0,1); hover 300ms ease-in-out; gradient colour stops animate through CSS custom properties (--g-color-n, --g-position-n); section word fades in over the gradient field; work captions grey > white.
- gyre: jQuery + anime.js + barba page transitions; letter-roulette flicker on titles (each character repeated in DOM and cycled), "is_visible" / "is_active" class toggles by scroll position; loader word flickers.
