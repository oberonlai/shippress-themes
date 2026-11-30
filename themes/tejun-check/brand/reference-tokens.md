# Reference tokens (measured with getComputedStyle at 1440 x 900, headless Chrome, 2026-11-30)

Main reference: https://kintone.cybozu.co.jp/ (simple work-record apps on a clean screen). Secondary: https://jobcan.ne.jp/ (work-record SaaS, quiet hero + problem tabs). Values only; no assets, copy or logos were taken.

## (a) Colour
| Role | Hex | Where (kintone) | Area on first screen |
|---|---|---|---|
| Ground | #FFF5E1 | hero + body ground | ~62 % |
| Main saturated | #FFBF00 | huge circle arc rising from the bottom, footer | ~16 % (arc) |
| Secondary tint | #FFDB4F / #FFE84F | corner quarter-disc, plugin panel | ~3 % |
| Accent | #FF8C00 | intro disc, check squares | < 2 % |
| Ink | #231200 | text, 52 px headings | text |
| Chevron tab / chips | #333333 | square arrow tab, dark question chips | < 1 % |
| White | #FFFFFF | header slab, cards (r8, 1 px #D6D5D5) | ~8 % |
| Grey sheet | #F3F3F3 | awards sheet (r24) | below fold |
Saturated share of the first screen (S > 0.45): kintone 16.6 %; jobcan 2.3 %. Ours stays <= 15 % (the planning row says the quiet palette never exceeds 30 %; we target <= 12 %).

## (b) Type
- Family: Roboto + Noto Sans JP, sans only. Body 16 px / 27 px / 400 / letter-spacing 0.8 px (0.05 em), colour ink.
- Hero H1 ~64 px weight 800 (first screen), lead 18 px / 33 px / 700.
- Section H2 52 px / 75 px / 700 / 2.6 px tracking (0.05 em); sub-heads 32 px / 51 px / 700; card titles 22 px / 26 px / 800 / 1.1 px.
- Small Latin eyebrow with a dot disc: 16 px / 700 ("Intro to ...", "Solutions", "Customer Stories").
- Jobcan: giant light-weight (300) first-line word ~130 px with one blue word; H2 ~32 px / 500 / 0.1 em with a short 80 x 6 gradient bar under it.

## (c) Spacing
- Container 1200 (x 120-1320); wide panels 1280 (x 80-1360); first-screen text starts at x 131.
- Section padding: 100 / 101 / 137 / 160 px top, 0 / 160 / 560 px bottom (bottoms are big because the next circle rises into them).
- Card grids: 4-up at 293 px, gap 10; awards 3-up with dotted vertical dividers.

## (d) Radius, borders, shadow
- Header slab: white, only the bottom-left corner round (~48 px), soft shadow, inset 10 px from the left edge; two dark-ink utility links above the main row.
- Buttons/cards: radius 8, 1 px #D6D5D5, white, 66 px tall, padding 5 5 5 20, a dark #333 square arrow tab (r6, 22 x 54) at the right end inside the button.
- Big panels r24 (awards sheet), r16 (AI card, plugin panel). Shadows: only the header (0 2 4 rgba(0,0,0,.08)).

## (e) Imagery
- IMAGERY: illustration for kintone (flat vector people on yellow plinths, no outlines, two flat colours per figure). Product screenshots in laptop frames; one cropped photograph of an office worker in a white-rim r8 frame overlapped by an orange disc.
- Our theme follows the planning row: real photography, high-key (bright plant floor, supervisor with tablet). IMAGERY: photo. The reference's "illustration on a plinth" becomes a photograph standing on the same kind of colour field.
- Ratios: video frame 560 x ~315 (16:9, r8, 1 px grey); laptop mock about 3:2; logo discs 80-150 px circles overlapping a laptop.

## (f) Decoration
- Huge solid circles (3200-4916 px wide) clipped by the section so only a shallow arc shows; they sit between sections and switch ground colour (cream <-> amber <-> white).
- Small discs: 60 px and 184 px orange/pale-yellow circles near headings; a 30 px dot disc before each Latin eyebrow.
- Slashes "\ caption /" flanking short captions; dotted vertical dividers 1 px; check-square list markers 18 px orange r4 with white tick.
- Dark #333 speech-bubble chips with a tail (3-up) inside a pale r16 panel.

## (g) Motion (GSAP ScrollTrigger, see reference.md for the table)
- Circles drift upward on scroll with scrub 1.2-1.4 (y -80 / -150 px desktop, -40 mobile).
- Panel entrance toggled once at "top center" (class is-active); blob shapes rotate 20-40 s linear loops; hover transitions 0.16-0.28 s cubic-bezier(.25,.46,.45,.94); arrow tab slide 0.34 s cubic-bezier(.165,.84,.44,1).

## Jobcan (secondary) numbers
- Ground #F7F9FB, blue #0A72F0 / gradient #1AA0E8 -> #1B67C8, orange button #FFA700 (r4, 270 x 55). Problem tabs: 3 cards 360 x 113, active card solid blue with a 10 px downward pointer, white r4 panel below. Sticky bottom bar 100 px tall, blue gradient, two CTA buttons.
