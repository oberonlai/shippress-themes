# Reference tokens (measured with getComputedStyle, 1440 x 900, 2026-12-07)
Main reference: https://findy-code.io/ (top page). Secondary: https://diveintocode.jp/ (top page). Numbers only; no assets, copy or logos reused.

## (a) Colour (main reference, share of styled elements / area)
| Role | Hex | Where | Share |
|---|---|---|---|
| Ink text | #1B2025 | body copy, nav | ~55% of text nodes |
| Primary cobalt | #0D69D2 | H1/H2 text, pill CTA, full-bleed CTA bands, chips, icons | ~25% of coloured nodes; bands = 215 px tall x 2 on a 10 625 px page (~4% of page area), first screen ~12% |
| Cobalt hover/deep | #155AA8 / #0A52A4 | nav sign-up, CTA hover | <1% |
| White | #FFFFFF | header, cards, pill on cobalt | ~30% |
| Page grey | #F4F4F5 | page ground behind cards | ~45% of page area |
| Mid grey text | #636B71 | captions | small |
| Hairline | #C5CDD1 | dividers | small |
| Pale blue | #DBECFF | chips, diagram fills | ~1% |
Accent: a pink/peach gradient inside the 3D ring only (not UI). First-screen saturated share: about 12% (cobalt H1 + ring + nav button).
Secondary (diveintocode.jp): ink-slate #3A464E text, sky #0086D0 (10% tint #E3F3FA band), cream #F9FAF1 band, orange #FF9800 CTA (we do not use orange), yellow marker highlight.

## (b) Type (main reference)
- Family: Noto Sans JP (system-ui fallback). H1 68 px / 700 / lh 79.6 px (1.17) / ls -1.36 px (-0.02em), colour cobalt. H2 40 px / 700 / lh 50 / ls +1.6 px. Block label (H3 on cobalt strip) 16 px / 700 / lh 24, white on cobalt. Lead 20 px / 500 / lh 30. CTA label 20 px / 700. Nav 12 px / 700. Body in cards 14 px / lh ~1.7. No uppercase Latin except tiny chips.
- Secondary: YuGothic stack, H1 on photo 36-40 px / 700 centred; section label = tiny cobalt caps (WHAT IS ... / EMPLOYMENT RECORD) above a 24 px bold title with an icon at left.

## (c) Spacing
- Container 1200 px content (text starts x = 120 at 1440), hero top padding ~60 px under a 54 px header. Page sections: cards band padding-bottom 80 px; cobalt CTA band 215 px tall, padding 48 px 0, content centred, width 1440 full-bleed. Card strip: cards 240 x 347, gap 8 px, full width, edge-cropped at both ends. Three-up card row: 3 x ~280 px, gap 4 px (cards almost touch).
- Secondary: section height 515-916 px, cream/pale-blue bands alternating; half-and-half split (text left 50%, photo flush right 50%, 472 px tall).

## (d) Radius, borders, shadow
- Cards radius 4 px, no border, shadow rgba(201,210,220,.2) 0 16px 14px 0. Pill CTA radius 9999 px, 320 x 60 (hero) and 290 x 60 (on cobalt, white fill, cobalt text). Header sign-up button radius 4 px, 80 x 33. Focus: 2 px cobalt outline, 3 px offset. Chips: pill, 1 px cobalt text on pale fill.

## (e) Imagery
- IMAGERY (main): the first-screen object is a 3D-rendered cobalt ribbon ring with a pink-peach gradient, soft ambient shading, no strokes; the rest of the page uses flat product UI mock-ups and line icons. There is no photograph on the Findy top page. Because the plan row demands real photography, we take the concept (a single looped, glossy cobalt object on the right of a grey field) and translate it to a photograph; the picture type comes from the secondary reference (diveintocode.jp), which runs bright photographs of two people at a desk: 3:2 hero photo, full bleed, no mask, flush right in the split section (50% width, 472 px tall), subjects mid-task, daylight, shallow depth, soft blue-grey colour grade.
- Findy ring: ~330 x 600 px at x 950-1330, bleeds off the top edge of the hero; a lighter blurred copy sits lower centre at 60% opacity.
- Logo/job cards: 240 x 347, white, 4 px radius, logo top, role chip, salary line, outline pill link "view jobs" with circle arrow.

## (f) Decoration
- Laurel stat badges: hand-drawn laurel branch each side of a bold 40 px cobalt numeral with a small caption above (two badges, 245 and 215 px wide, at x 120 and 400, y 525-600).
- Chips row: 8 pill tags (PdM, Engineer ...) height 26 px, cobalt 14 px/700 on white, radius 9999, gap 8 px, under the lead.
- CTA icon: 20 px white circle with a cobalt chevron inside the pill's right end; hover turns it #0A52A4.
- Diagram: centre ring (320 px) with six white discs (72 px) at hexagon positions, two titled panels left and right, each panel header a solid cobalt bar (280 x 48) and three rows split by dotted rules, joined to the ring by a 1 px cobalt line ending in a 6 px dot.

## (g) Motion
- Job-card marquee: CSS keyframes `translate(0)` to `translate(-50%)`, 120 s, linear, infinite; pauses on focus-within.
- Button / link colour transitions 0.2 s ease-in-out; drawer 0.3 s transform; overlay 0.4 s opacity.
- Diagram SVG parts start at opacity 0 and fade in when the block enters the viewport (IntersectionObserver; no GSAP / Lenis / AOS present); step cards fade up as they enter (observed at y 2700 -> 3600 captures).
- Secondary: scroll arrow bob 1 s ease-in-out infinite; nav dropdown slide-down 0.2 s linear; the floating CTA pill is fixed at the bottom centre.
