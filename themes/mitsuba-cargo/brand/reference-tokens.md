# Reference tokens — Giant (https://www.giant-bicycles.com/tw, 1440 x 900 viewport, measured with getComputedStyle)
Values only; no assets, text or logos copied. Screens in `ref/` (`giant-tw-0/900/1800/2700/3600.png`, `scroll-giant-before/after.png`).

## (a) Colour (first screen and page)
| Role | Hex | Share |
|---|---|---|
| Page ground | #FFFFFF | ~62% of page, 0% of first screen (first screen is the photo) |
| Photo (dimmed grey-blue, scrim ~ rgba(0,0,0,.25)) | #4A4D52 range | ~100% of first screen |
| Body ink | #333333 / #222222 | text |
| Secondary text (price) | #58626E | small |
| CTA label | #06038D (navy) on #FFFFFF pill | <1% |
| Link blue | #316CA0 | <1% |
| Saturated share of first screen (S>0.5, V>0.25) | measured 1.0% | far under the 15% limit |
Our mapping: ground #FFFFFF, soft tint #F3F6F5, ink #1E2926, main/secondary slate-green #4E615C (seidon, slate-green), accent #2F6F5E sparingly, hairline #D9DFDD.

## (b) Type
- Latin body: "Open Sans" 14px / 400 / lh 20px, colour #333. Display: "Overpass" bold (800), uppercase on banners.
- H1 and banner H2: 80px / 800 / lh 80px / uppercase-capable / white, left aligned, width ~540-720px.
- Sub-line under H1: ~34px caps, weight 700, white, tracking normal.
- Product name 20px / 600 Overpass; price 20px / 600 #58626E.
- Link "learn more": 14px with arrow glyph, right aligned in card.
- Ours: Outfit (display, 800 for the hero word, 1 line 5rem+) and Public Sans (body 1.0625rem / 1.75).

## (c) Spacing
- Container: content inset 45px from viewport edge at 1440 (no max-width box); 3 product cards 425px wide, 30px gutter (1380 total).
- Hero banner 742px tall (about 82% of 900). Tiles section padding 50px 0 25px. Banner bands 742px.
- Card inner padding ~21px; card height ~480 with image on top (393x262, 3:2).

## (d) Radius, borders, shadow
- Cards: 1px #D9D9D9 border, radius 0 (corners square), no shadow.
- Pill CTA: radius 37.5px, 2px transparent border, 12px 5px padding, 90x48 min, white fill.
- Header: transparent over the hero, 64px tall, no border on the hero.

## (e) Imagery — IMAGERY = photo
- Real photography: riders in motion on a track, close macro of shoe in grass (dimmed, grainy, saturated-low), product cut-outs on white (we use 0 cut-outs; ours are kerb-side photos).
- Hero 1920x1000 (1.92:1) full bleed; cards 3:2 (600x400); news thumbs 4-up ~1.34:1, no radius.
- Banner photo bands: full-bleed 742px, dark scrim, headline bottom-left.
- Ours (strip hero): framed window 2.3:1 high-key, subject at right 55-90%, text left.

## (f) Decoration
- Small caps label "NEW BEST SELLER" above product names (12px, bold, tracked) — ours "FIRST RUN".
- Right-aligned "learn more ->" arrow link at the bottom of each card.
- Hamburger + 3 text links left, logo centre, outlined search pill right (split nav) — ours split nav: 3 anchors left, wordmark centre, 2 right + one CTA.

## (g) Motion
- Caption (H1 + sub + pill): AOS-style fade-in, 0.4s ease, on load; article cards: same fade when entering at ~top of viewport; no parallax.
- Pill CTA hover: label slides up out and a duplicate slides in from below (`motion-track-slides`, two spans, translateY 100%, ~0.3s).
- Menu: slide-over panel from the hamburger.
