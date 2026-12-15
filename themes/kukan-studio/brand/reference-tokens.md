# Reference tokens — shibuya109.jp (measured 2026-12-15, 1440x900, headless Chrome)

IMAGERY: photo. Hero = four tall campaign posters (photographic, dark/red studio lighting, large type baked in); shop grid = fashion portraits mixed with white wordmark tiles. No illustration at the main image positions (only small line-icon discs).
Our film-grain real-photography direction therefore matches.

## (a) Colour
| Role | Value | Where / share |
|---|---|---|
| Ground | #FFFFFF | header, hero strip frame, gaps (about 45% of home) |
| Main pink | #EE95AB | Topics and Shop-search bands, polka-dot pattern in lighter pink (about 25%) |
| Deep pink (text, accents) | #D05A8C | section words, nav label, active disc, button text (about 4%) |
| Pale pink | #FAEBF2 (+ #EFD3DE) | Shop News ground with faint dots (about 12%) |
| Plum | #7A405C | footer / small text |
| Black | #000000 | poster ground, body text (about 10%, mostly inside posters) |
| Grey | #EEEEEE / #F6F7F7 / #878787 | cards, hairlines, captions |
First-screen saturated-pixel share (S>0.5, L 0.2-0.85): about 20% (posters carry the colour; frame is white).

## (b) Type
- Body: system sans stack (ui-sans-serif ...), 16px / 24px, weight 400; JP fallback renders as Noto Sans JP.
- Nav: 14-16px, 400, colour #000 / deep pink icons.
- Section words (SHOP NEWS, SHOP SEARCH, INSTAGRAM, TOPICS): geometric-sans caps, about 32-40px, letter-spacing about 0.08em, colour #D05A8C on pale ground, white on pink ground. Shipped as SVG for TOPICS and INSTAGRAM.
- Dates 14px/20px weight 400 grey (oklch 0.55 0.03 264); card titles 16px/24px, bold 700 for shop names, small 12px/16px for sub-labels.
- Display size on home: 40px max in live text, posters carry the big type. (We need a 4.25rem+ display; take it from poster-scale type.)

## (c) Spacing
- Header: 80px high white bar, logo 100px wide at left (x 100), nav right, 4 icon+label items + MENU glyph; container about 1240.
- Hero strip: directly under header, posters 420 x 610 each (ratio 0.689), gap 10px, row is full-bleed, edges cropped (peeking neighbours).
- Band padding: 80-120px top, 80px bottom; band edge is a wave (hero-foot) or a huge circle arc (shop search).
- Shop tiles 200 x 200, gap 6px, 5 across in a 1040px column; label under tile, centred, 14px.
- News grid: 3 columns of 211 x 158 (4:3) thumbs, gap 20, date then 2-3 line title.

## (d) Radius, border, shadow
- Posters/tiles radius 0. Pills: "and more" 180 x 42, 1px border #D05A8C (white on pink band), radius 999.
- Discs: 100px circles, white fill, 2px pale border; active disc filled #D05A8C.
- Dividers: 1px dotted #D9D9D9 between news rows. No shadows.

## (e) Imagery
- Hero posters: portrait 0.689:1, radius 0, no mask; each starts covered by a white full-size mask (see g). Left/right neighbours cropped by the viewport.
- News rows: round 138px thumbnails (circle crop) with dotted divider; grid cards 4:3 square-corner.
- Shop grid: 1:1 tiles, alternating model photo and white wordmark card (logo centred on white); pale caption beneath.
- Instagram strip: 218 x 218 squares.

## (f) Decoration
- Polka-dot pattern (lighter-pink circles, about 40-60px, staggered) on pink and pale-pink bands.
- Band edges: gentle wave at the foot of Topics; one giant circle arc crown on Shop search.
- Round back-to-top button 46px, deep-pink triangle in white ring, fixed bottom-right.

## (g) Motion
- Hero poster mask: `.mask-reveal` white cover (absolute, full tile), `transform: scaleY(1) -> scaleY(0)`, transform-origin bottom, 1.4s, `cubic-bezier(.2,.6,.2,1)`, stagger 0.24s per tile (CSS var --reveal-index), start delay 1s, fill both. CSS keyframes `maskShrinkTop`, no JS apart from index var.
- Poster strip: Swiper loop, slidesPerView auto, spaceBetween 10, speed 5000, autoplay delay 0 -> endless linear drift.
- Intro text: GSAP `fromTo(x:-200, opacity:0 -> x:0, opacity:1)`, delay 1.5s, 0.9s, `power2.out`, reduced-motion = final state.
- Shop filter: results fade (opacity .3s) and reshuffle on category disc click; shop cover hover opacity 0 -> 1 in .3s.
- Shop-news slide: Swiper, speed 3000, autoplay 5000 ms, pause on hover.
