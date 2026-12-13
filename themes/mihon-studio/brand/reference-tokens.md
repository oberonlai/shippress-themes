# Reference tokens — primary: https://chromatica-design.com/ (measured 2026-12-13, 1440x900, getComputedStyle)

## (a) Colour (first screen ≈ 68% saturated pixels; ours must stay ≤ 55%)
- Field (dominant, ~70%): electric blue `#3A86D8` gradient to `#182C86` deep navy (body bg `rgb(24,44,134)`), with fine film grain over everything.
- Text / secondary: warm paper `#F4ECDC` (body colour).
- Accent (~10–15%): acid lime `#B5E04A`-ish chips and tape; dark navy text on lime.
- Dark contact band `#050910`. Page ratio: blue field 70 / paper-cream text 12 / lime 12 / near-black 6.
- Our mapping: charcoal `#17171B` (field, ~55%), magenta `#E11D6A` (chips, tape, 12–18%), white `#FFFFFF` text, soft grey `#B9B9C2`, hot-pink tint `#FF7AB0` for tape alt. Keeps the "one loud colour on a flat field + grain" relation but trims saturated area.

## (b) Type
- Display: Ciclo Display / ten-mincho serif (high-contrast antique), 100px section words, lh 102px, ls -5px; hero words ~220px.
- Body JP: DNP Shuei Gothic Gin, 16px, normal lh, ls 0.64px (small labels).
- Hand note: Caveat 40px, lh 38px, rotated about -12°.
- UI micro: Roboto 11px, ls 0.88px (motion toggle pill, r999, 119px wide).
- Nav: 19px display face. Section wall text: heavy gothic 90–150px set in solid chip boxes.

## (c) Spacing
- Section padding 172.8px 57.6px (works / services / voice); hero 70px 20px 14px; wall section 20px 20px 230px; footer 72px 57.6px 14px.
- Container: full-bleed with 20–58px gutters; works grid 2 columns, offset 160px (second column starts lower).

## (d) Radius / border / shadow
- Radius 0 on images; pill r999 on toggle and filter chips; arch window radius 999px 999px 0 0 for the portrait.
- 1px hairline `rgba(244,236,220,.35)` under filter row and under each work caption. No shadows.

## (e) Imagery — IMAGERY: photo (halftone-processed portrait, work screenshots 1.6:1)
- Portrait: 863x1285 halftoned black dot screen in an arch (width 430px, 2:3), overlapped by giant type.
- Work thumbnails: 1.6:1, r0, 1px hairline caption below, second column offset down 160px.
- Word-wall photos 432x432 and 432x540 inside the chip wall.

## (f) Decoration
- Tilted tape strips: two overlapping bands rotated about -3° and +2°, lime and cream, 90px tall, 28px marquee text, diamond ✦ separators.
- Dashed concentric arc lines (lime, 2px, 14/10 dash) behind the portrait.
- Solid chip boxes holding stacked heavy words, navy text on lime, tight 6px gaps; vertical (tategaki) chips.
- Handwritten Caveat note with arrow-less tilt beside the portrait.

## (g) Motion
- Lenis smooth scroll (lerp, duration ~1.2s).
- `.rv` reveal: IntersectionObserver rootMargin `0 0 -10% 0`, threshold .05, stagger 0.08s via `--d`, translateY 48px → 0, opacity 0 → 1; underline-grow uses `background-size .7s cubic-bezier(.16,1,.3,1)`.
- Sections get `is-offscreen` toggled by IO (rootMargin 200px) to pause heavy work.
- Hero lines use `mask` line reveal. Motion toggle (ON/OFF) lets visitors disable it.
