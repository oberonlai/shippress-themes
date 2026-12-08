# Reference tokens (measured with getComputedStyle, 1440x900, 2026-12-09)
Main reference: https://www.i.kyoto-u.ac.jp/ (a graduate school of informatics, S5-Style "education" category).
Secondary: https://piic.co.jp/ (a recruitment-design company, S5-Style "HR / talent" category). Only values and descriptions are recorded; no assets, text or logos are copied.

## (a) Colour (main reference; area share of the first screen 1440x900)
| Role | Hex | Share | Note |
|---|---|---|---|
| Ground (base) | #F6F7FC | ~72 % | pale cool grey-lavender page ground |
| Sheet | #FFFFFF | ~12 % | white rounded sheets (news sheet, cards) |
| Ink (text) | #1A1A1C | ~6 % | body and headings |
| Primary (brand) | #222389 | ~4 % | label strips, pill buttons, section words |
| Primary tint ladder | #E8E8F4 / #D1D1E9 / #BABADF | ~2 % | chips, hairlines, tinted bands |
| Hairline | #C9C9E4 | thin | borders |
| Photograph | mixed, dark robot lab | ~4 % | one tilted window, top-left |
Saturated area on the first screen: about 5 % (measured by script on the screenshot, saturation > 0.45).
Secondary (Piic): ground #EEEADF-ish warm paper, cyan #0090C4 type, solid cyan half-panels, lime #CBEB00 contact tab. Used only for the half-flood chapter idea; its colours are NOT used.
Narau mapping: ground #F3F5F7, ink #1E272D, primary slate #4F6370, deep slate #2B3A44, tint ladder #E4EAEE / #CBD5DB / #A9B8C1, one small amber accent #B7793F (< 2 % of the first screen).

## (b) Type (main reference)
- Families: BIZ UDPGothic (body, CJK grotesque), Noto Sans JP (UI), Alata (Latin display words: "Pickup News", "News", "Courses"). Narau uses Figtree (display) and Public Sans (body); CJK Noto Sans TC / JP.
- Body 14.84 px / line-height 26.7 px (1.8), weight 400, letter-spacing normal. The site scales type with the viewport (rem tied to width / 1536).
- Display Latin word (section title): about 40 px at 1440, weight 400, primary colour, no uppercase, line-height 1.2.
- Hero H1 (white on indigo strips): about 32 px at 1440, weight 500, each line on its own strip.
- Chips and meta: 11 px, weight 400, letter-spacing .02em.
- Piic secondary: H2 36 px / 54 px weight 300 grotesque; H3 64 px Libre Bodoni 600 (not used); body 13 px weight 500 letter-spacing 1 px.

## (c) Spacing
- Container: content inset 115 px each side at 1440 (width about 1195); sheets sit full-width inside the page padding.
- Section top margins: 80–150 px (classes -pcMt8 / -pcMt10 / -pcMt12 / -pcMt15). Sheet inner padding 0 115 px, vertical about 100 px.
- Grid: news sheet = left title column about 230 px, right ruled rows; courses = two columns, gap about 80 px, rows 70 px with 1 px hairlines.
- Header: 118 px at top, then 64 px sticky white bar after the first screen.

## (d) Radius, border, shadow
- Sheet radius 18.5 px; cards radius about 14 px; pill buttons radius 44 px (height 45.6 px, padding 11 / 15 / 11 / 18.5); chips radius 99 px with 1 px primary-tint border.
- Borders 1 px #C9C9E4 / #333 at 20 %. Shadow: card soft shadow with colour #D8DEF8 (blur about 30, y 10, low opacity); no shadow on sheets.

## (e) Imagery: IMAGERY = photo
Main type is documentary photography: a lab bench with a small wheeled robot and keyboard (dark, grey, low-key), research portraits in daylight, campus shots. Ratios: pickup cards 1.4:1 with radius 8; hero photo about 1.28:1 shown as a tilted (rotated about -3 deg) window cropped by a thin white frame; course thumbnails are 1:1 circles about 52 px. Photos are layered above a faint network of nodes and hairlines; the first photo window is placed top-left at about 24 % of the width, the label strips start at about 40 % so they overlap the photo's right edge. Secondary: a stack of 4 overlapping portrait photos with white edges, stepping down-right, at about 18–22 % width each.

## (f) Decoration
- Constellation field: 8–14 nodes (dots 4–8 px, primary at 40–60 % opacity) joined by 1 px straight lines (primary at 25 % opacity); lines drift slowly; appears behind the hero, behind "About" and at the edges of the page ground.
- Label strips: solid primary rectangles hugging each line of text (padding 4 / 8 px), white type, the first line smaller and a lighter blue.
- Dot sub-label: a 5 px primary dot + 12 px label under each section word, plus a vertical list of category links.
- Round chevron: 22 px outline circle with a thin arrow at the right of every row.
- Pill buttons: solid primary with a small white circle (14 px) holding an arrow at the right end.
- Ring figure "About": a 3-sector disc with a white centre circle and outlined tag chips on the sectors.
- Secondary: numbered outline pill "01" (40 x 24 px, white 1 px border) above a serif title; half-flood chapters (solid colour half-panel + photo window floating over the seam, mirrored on the next chapter).

## (g) Motion
- Main: data-inview attribute system, IntersectionObserver per element, thresholds 0 (fade-in) and 0.5 (zoom-out, slider); animations "fadein", "zoomout", "slider". Pickup slider: Splide, free drag, thin progress line and two round arrow buttons. Image reveal: clip-path polygon from full rectangle to a centre split (0 0, 100% 0, 100% 100%, 0 100% -> 50% 0, 50% 50%, 50% 50%, 50% 100%) with rotateY 0 -> -35 deg and scale 1 -> 1.15, duration 1.75 s, easing cubic-bezier(.95,.05,.795,.035) (used when closing a panel). Link hover: 0.3 s cubic-bezier(.23,1,.32,1). Loop slider (logo strip): 24 s linear infinite, offset -12 s.
- Secondary (Piic): GSAP 3.12 + ScrollTrigger. Contact box background white -> transparent, scrub 1, start "top center+=100", end "top center-=200". Next-page link: opacity 0 -> 1, y 40 -> 0, 1.0 s, power3.out, start "top 85%", reverse on leave. Footer background image follows the pointer: x/y = offset * 0.03, 1.5 s power2.out. Jarallax parallax on photo windows.
