# Reference tokens (measured, main reference: a national workplace-safety training association, home page, 1440 x 900)

Source: https://www.jisha.or.jp/ (measured with getComputedStyle in headless Chrome; screenshots in `ref/`). Only numbers and descriptions are recorded; no asset, text or logo is copied.

## (a) Colour and area
| Role | Hex | Share of first screen |
|---|---|---|
| Ground | white `#FFFFFF` | ~58 % |
| Primary (nav bar, buttons, link marks, footer wash) | `#00873C` | ~6 % on first screen, ~14 % of the full page (search band) |
| Pale wash (slider band, news panel, footer gradient) | `#E4F2CB` -> `#F2FFCC` (footer: 135deg, 40 % -> 100 %) | ~9 % |
| Notice bar | `#FFE76B` | ~6 % |
| Illustration orange (hearts, work clothes) | ~`#F5A64A` | ~3 % |
| Illustration mint (clover shapes) | ~`#8BE0A8` | ~2 % |
| Text | `#222222` | - |
Measured saturated share (S > 0.5, V > 0.3) of the first screen: ~19 %, mostly the illustration and the nav bar. Our target is <= 12 %: the green is muted to pine and the illustration is toned down.

## (b) Type
- Family: Noto Sans JP (single family, sans). Body 16 px / 400 / line-height 28.8 px (1.8), normal tracking.
- Section title: two stacked spans, a 30 px / 500 local title (line-height 30 px) over a ~14 px / 600 uppercase Latin sub-label in primary green; both centred; 32 px under the pair.
- Nav items: 18 px / 500, white on green, padding 10 14 10 14 (34 right for the chevron), radius 5 px.
- Header utility links: ~16 px, underlined, green chevron before each; round outline pills (r ~24) with a small external-link icon; contact pill solid green r160.
- Hero slide headline (inside the illustration): ~44 px / 500, wide tracking, two-colour (green + orange) second line; English tagline ~24 px tracked.
- Largest type on the page is the slide headline (~44 px); our theme must reach >= 4.25rem.

## (c) Spacing
- Container 1100 px content column (slider uses 1100 px centre + peeking neighbours either side).
- Header 158 px: top tier 110 px (logo left, utility links and pills right) + 48 px green nav bar full width.
- Section rhythm: ~70-130 px between blocks; section title margin-bottom 32 px.
- Notice bar 1100 x 72, padding 25 px, margin 0 163 px 60 px.
- Search band: full 1300 px wide inset by 63 px from the edges, three 348 x 254 cards with 28 px gaps.
- Footer 188 px high, 40 px padding.

## (d) Corners, borders, shadow
- Notice bar r8, no border, no shadow. Search cards r6, white, no shadow. Search band r~20 at the bottom corners, gradient.
- Nav items r5. Buttons r160 (pill). Tabs flat rectangles, active = solid green, others `#F0F0F0`.
- Pager dots are 15 px squares (active dark green, inactive pale mint) with a "pause" glyph + label; no shadows anywhere.

## (e) Imagery
- IMAGERY: **illustration**. Hero slides are flat-vector people in orange and green work clothes (hard hats, clipboards) standing inside heart-shaped and four-lobed clover-shaped pale tint plates, on a pastel peach-to-mint gradient ground; thin dark outlines only on faces and small props; no photographic texture. Pickup cards (5 at 260 px wide) mix poster-like graphics and illustration, ratio about 2:1 image above a text body; search cards carry a single line-icon (green stroke, amber bulb) 100 px wide.
- Hero window: 1100 px centre slide with the neighbouring slides cut by the viewport edge (centre-mode slider, centre padding = (100% - 1102 px) / 2), 403 px tall = 2.7:1, no radius, 2 px grey frame.
- Pickup cards: 260 x ~420, white, r6, image on top ~150 px, body text 15 px; horizontal slider with square dots on a pale-green band.
- No clip-paths on photographs; the shapes (heart, clover) are part of the drawings.

## (f) Decoration
- Square pager dots 15 px, 6 px gap, pause bar glyph + "stop" label to the right.
- Green cross emblem (white cross cut into a green square, ~80 px) centred in the hero slide.
- Underlined text links with a green chevron mark before them; green circle-chevron (22 px) at card feet.
- Text-size switch: segmented control "Standard | Large" (2 cells, 50 x 30, active = solid green, inactive `#E8E8E8`), top right of the header.
- Vertical "PAGE TOP" label fixed at the right edge, green, with a chevron.
- Category chips in the news list: pastel fills (mint, sand, pink) r2, 180 x 26, centred 14 px label.

## (g) Motion
- Hero slider (slick, centre mode): autoplay every 5000 ms, slide speed 500 ms, ease, infinite, 3 slides; pause button. No fade.
- Header: jQuery headFix; the utility tier collapses on scroll, the green nav bar stays pinned (see `ref/scroll-jisha-header-*.png`).
- Anchor links: jQuery animate scroll. Tabs: 150 ms fade out / in. Hover: 300 ms ease-in-out on opacity, colour, background.
- No scroll-reveal, no parallax, no counters.
