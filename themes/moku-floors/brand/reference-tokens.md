# Reference tokens: Woodone (http://www.woodone.co.jp/, 1440×900, measured with getComputedStyle, 2026-12-01)
Note: https:// answers 403 to plain clients; http:// with a normal browser UA works. Screens: `ref/woodone-first.png`, `ref/scroll-wd-900.png` … `scroll-wd-5400.png`.

## (a) Colour (first screen, share of area)
- Ground white `#FFFFFF` ~62%; photo (daylit interior, pale oak, grey wall) ~36%; saturated colour ~2% (logo teal + orange tab). Measured saturated share (S>0.5): 2.2%.
- Ink `#212529` (body, headline), heading grey `#444444`; band beige `#F1EADA` (lower sections, Style Select band, hero foot); store band `#ECEBE7`.
- Accent: orange `#FF4D00` only on the fixed "customer support" tab (about 188×75 px). Logo teal `#00967F`-like on the wordmark only.
- Ours: ground `#FFFFFF`, ink `#2A2522`, band pale oak grey `#ECE7E0` (cooler than the reference beige), moku brown `#7A6556` for the tab, rules, links, small caps labels. No orange.

## (b) Type
- Noto Sans JP (system CJK fallback) everywhere, one family. Hero line 44px / 700 / normal lh, ink; section H2 32px / 500 / 38.4px, `#444`; H3 24px / 400 / 28.8px; body 16px / 400 / 28.8px (1.8); nav 14–16px / 400; button text 14.5px; micro nav 11px.
- Headings carry a Latin title + small Japanese sub-title on one baseline ("WOODONE Style Select  (JP text)").
- Ours: Schibsted Grotesk (headings, hero 4.5rem+) and Manrope (body 1rem/1.8); Latin title + small sub-label on one baseline.

## (c) Spacing
- Container 1150 px (x 145–1295); section padding 90 px top/bottom (drama 90/0, news 0/90); header 110 px (utility row + main nav row); hero 734 px tall under the header; tile grid 3 columns, tile 333×266, gap 40/30; product grid 4 columns, photo 255×128 (2:1), caption centred 16px; slider cards 418×266.

## (d) Radius, border, shadow
- Photos r0; slider/banners r0; outline pill button 380×62, 1 px ink border, r31, arrow at right; top-rounded support tab radius 30 30 0 0; label box 220×94 with 2 px white border, r0; no shadows (shadow none everywhere measured). Hairline under header 1 px `#E5DFD0`.

## (e) Imagery — IMAGERY: photo
Real daylight interior photographs, people in use (parent and child at a table, man at a kitchen island), pale oak floors and cabinets, grey walls, soft window light, no hard flash; some product close-ups (flooring plank, stair, door) on flat light. Colour: low saturation, warm wood against grey/white. No illustration in the main image slots (a small line-illustration banner exists in the card slider only, under 20% of image area).
- Hero: photo 824×734 flush to the right viewport edge (x 616–1440), r0, no mask; left 616 px white with headline + slider card. Slider cards 418×266 (about 1.57:1).
- Style Select tiles 333×266 (1.25:1), r0, each with a centred white 2 px outline box 220×94 holding title 18px/700 white and sub-line 11px white, over a dim scrim.
- Offset wide photo 1094×437 (2.5:1) starting at x 346, running to the viewport right edge, with the same outline label box centred.
- Product grid: 255×128 (2:1) photos with centred caption under them.

## (f) Decoration
- Beige band whose top edge is one huge shallow ellipse arc (about 1440 wide, 300 tall bite), with a giant pale ghost kanji cropped at the right edge (about 360 px glyph, colour just darker than the band).
- 1 px hairline rules (header foot); outline pill "View Collection →"; slick dot pager (6 px dots, active ink) with two 32 px round dark arrow buttons under the hero slider; fixed orange support tab bottom-right (x 1180–1368, rounded top 30 px, white icon + label).

## (g) Motion
- Hero: slick slider (bundle shows `fade:1`, `speed:500`, an autoplay setting beginning 3…, value truncated in my grep), dots + arrows; left card slider moves with it.
- Header: gnav-fix.js (inferred: keeps the nav fixed), 0.2 s all ease-in-out hover transitions; support tab 0.3 s.
- No scroll-reveal observed: element opacity and transform before and after scrolling to each section were identical (checked tiles, drama, news). GSAP ScrollTrigger is bundled but nothing visible uses it. One element carries a constant scale(1.4) transform both before and after scrolling (not scroll-driven; purpose not confirmed).
