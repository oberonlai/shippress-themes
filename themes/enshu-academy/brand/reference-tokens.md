# Reference tokens (measured 2026-12-07, 1440x900, headless Chromium)

Main reference: Kyoshin Digital Academy (digital-academy.kyoshin.co.jp). Secondary: Resilire careers (careers.resilire.jp). Only values and descriptions are recorded; no assets, copy or logos are reused.

## (a) Colour (main reference, first screen sampled)
| Role | Hex | Share of first screen |
|---|---|---|
| Ground (near-black violet) | #100020 / #000010 | ~72% |
| Neutral photo greys / glass | #707070 | ~14% |
| Saturated accents (blue/magenta light bars) | #3040FF / #A030C0 | 5.9% (saturation > 0.5 and value > 0.35) |
| Text | rgba(255,255,255,0.75) body, #FFFFFF display | — |
Secondary (Resilire): light ground #F0F0F0 (~90%), dark rounded stage #202030 (~12% of scroll 900 screen), single orange accent (CTA, gradient headline) ~2% first screen; saturated share 2.1% first screen, 15.8% with the video still. Relationship borrowed: near-black ground with neutral glass panels, a tiny accent share, photo as the only colourful thing.
Our mapping: ground #14171C, panel #1D2229 and #262C34, line rgba(230,232,235,0.14), text #E6E8EB, muted #8E96A0, signal accent #D8A24A (amber), faint secondary #4FA8A3 (teal, fringe only). Saturated share in first screen target <= 12%.

## (b) Type (main)
- Display: Orbitron (wide geometric techno caps/lowercase), ~150px hero word estimated from screenshot (cap height ~110px), weight 400–500, tight tracking; section words ~96px.
- Body: Noto Sans JP, 14.4px (clamp 14–16), weight 400, line-height 1.5 base, `leading-loose` (~2) on paragraphs, white at 75%.
- Nav/labels: Orbitron 12–16px uppercase, wide tracking; numerals "00–04" in small circles.
- Ours: Sora (display, weight 300–500) + IBM Plex Sans (body); CJK Noto Sans TC/JP.

## (c) Spacing
- Section: padding-top 120px, bottom 160px, side padding clamp(16px, 6vw, 96px); content width ~1140 at 1440.
- Header height 64px with 1px bottom hairline; 1px vertical hairline at x=1224 running the full height (right rail 216px).
- Card row: 288 x 288 squares, gap ~29px, bleeding off the right edge.

## (d) Radius / borders / shadow
- Photo cards radius ~8px (hero cards) and 8px (squares); buttons square (0); header hairline 1px rgba(255,255,255,0.2); no shadows, glow only (bloom on light bars). Resilire stage radius ~24px, CTA pills radius 6px.

## (e) Imagery
- IMAGERY: photo. Real documentary photography of people in plain offices and classrooms, daylight, clear and slightly desaturated; on the dark ground the hero photos are floated as tilted cards with an RGB-split fringe (red/blue ghost offset 2–4px) as a glitch accent.
- Hero cards: ~3:4 and 4:3 mixed, ~200–330px wide, radius 8, tilted -12 to +14 deg on a curved orbit, overlapping a giant title; one large portrait cropped at the bottom-left.
- About row: 1:1 squares 288px, radius 8, object-fit cover, 5 across with next one cut off by viewport.
- News card: 187x125 thumbnail (3:2) on a dark glass card at bottom-right of first screen (about 216px wide, x 965–1181).
- Resilire: dark rounded stage with a 16:9 film window inset 56px, subtitle caption centred underneath with a soft glow, thin progress line at lower right.

## (f) Decoration
- Faint square grid (about 40px pitch, 4–6% white) over the whole ground.
- Floating horizontal light bars (blue/magenta, 8–14px tall, 150–450px long) at slight angles, behind and in front of the photo cards.
- Small slashed "x" mark between two giant words, thin white line 1px, ~45px.
- Right rail: fixed list of five items "00 Top … 04", 34px circles, active circle ringed; "Scroll" and "Back to Top" vertical micro labels at the bottom right.
- Ghost statement: three lines of thin Orbitron 100px at ~25% white, offset to different indents, over a blurred copy of the hero scene.

## (g) Motion
- Libraries found in the shipped script bundle: three.js (WebGL), GSAP + ScrollTrigger, Lenis smooth scroll; CSS transitions use cubic-bezier(.4,0,.2,1) 150ms and cubic-bezier(0,0,.2,1).
- Hero: photo cards orbit on a curved path (WebGL), RGB-split glitch on the cards; scrolling advances the orbit and fades the title.
- Sections: the fixed background scene blurs and dims between sections; the right rail marks the active section; ghost statement lines slide horizontally while scrolling.
- Resilire: gradient blobs drift behind staggered rounded photos; a sticky dark stage swaps chapters (INTRO / CORP / CAR / CLOSING) as the page scrolls.
