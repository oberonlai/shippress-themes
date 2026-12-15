# Reference tokens — Weathernews (https://weathernews.jp/), measured 2026-12-15 at 1440x900 with getComputedStyle

Screens: `ref/wn-first.png`, `ref/scroll-wn-900.png`, `ref/scroll-wn-1800.png`, `ref/scroll-wn-2700.png`. Only values and descriptions are recorded; no assets, copy or logo are reused.

## (a) Colour (first screen, area by painted pixels)
| Role | Hex | Where | Share of first screen |
|---|---|---|---|
| Primary deep | #0C419A | full-width global menu bar (36 px tall) | ~4% |
| Primary gradient | #006EB9 top to #004EB2 middle to #001ED0 bottom | 490x490 forecast-map panel | ~17% |
| Secondary dark | #3B434B | active day tab (flat charcoal) | <1% |
| Base | #FFFFFF | page, header, chips | ~62% |
| Pale panel | #F0F3F9 | bulletin panel beside the map, notice strip, quick-link rail | ~9% |
| Text | #303030 (body), #101010 (section titles) | | - |
| Accent | #F0960A | "attention" pill (radius 100px) | <1% |
| Weekend tints | blue #1A5CFF-ish Saturday, red #E8200C-ish Sunday | day-tab labels | tiny |
Saturated-pixel share of the first screen (s>0.5, v>0.35): **19%**. The page is bold because of one saturated blue bar and one saturated blue image panel against white; it is not a blue-flooded page.

## (b) Type
- Family stack: Arial, Droid Sans, Roboto, Hiragino Kaku Gothic ProN, Meiryo (grotesque / gothic sans only).
- Page H1 18px / 600 / lh 27px, #303030. Section H2 21-22px / 700 / lh 31.5px or 22px. Sidebar H3 19px / 700 / lh 28.5px. Menu items 17px / 700 white. Day tab 15px / 700 with a 11.25px weekday superscript. Chips 13px / 700. Body in the bulletin 15px / 300-400, lh ~22px, tracking normal. No uppercase transforms (Japanese), Latin labels tight.

## (c) Spacing
- Container 1100px (menu) / 1070px content (x 185-1255); main column 740px + 300px side column, 30px gutter.
- Header: top row 52px (white, shadow `0 2px 4px rgba(0,0,0,.15)` when fixed), menu bar 36px, quick-link rail 42px (#F0F3F9 band), notice strip 39px tall at y138, H1 at y187, tab row y229, map y261.
- Block gap ~40px; card grid 3 across, gap 10px.

## (d) Radius, border, shadow
- Active day tab radius 6px 6px 0 0 (fused to the panel below). Quick-link chips radius 5px, white, shadow `0 1px 2px rgba(0,0,0,.15)`, 1px none. Notice strip radius 100px, #F0F3F9; its pill radius 100px, #F0960A. Cards (news) 1px #E0E0E0-ish border, radius ~4px, no shadow. Map panel radius 0.

## (e) Imagery — **IMAGERY = photo** for our theme
Reference: main imagery is an illustrated-data map (blue gradient, light green land shape, white/orange weather glyph chips), plus photographic news thumbnails and live-broadcast stills (people at desks with data overlays). The first screen picture is a **map panel**, 1:1 (490x490), radius 0, flat on white, with data chips pinned on locations: each chip ~52x72, radius 3, white 85% panel, top label strip (place name 11px/700), a 52x52 orange/grey pictograph cell, a red/blue hi-lo row, a bold percentage row. Chips overlap the map at hand-set positions, no shadow, 1px light border. Our theme replaces the map with a documentary photograph (high-key, real role-play table) and the pictographs with seat chips (see stage-a.md).

## (f) Decoration
- Menu active item: darker top-to-transparent gradient (`linear-gradient(rgba(0,0,0,.33), rgba(90,90,90,0))`) with a white solid triangle caret at right edge of each item.
- Quick-link rail: white chips with a 16px coloured pictogram + blue bold label, horizontally overflowing and cut at the right edge.
- Notice strip: full pale pill carrying an orange pill label and an underlined orange link.
- Day tabs: weekday superscript; Saturday blue, Sunday red; active tab dark filled.
- "More" links: white pill with a soft shadow and a circled arrow at the right.
- Live strip: horizontal 220px cards, a red "LIVE" corner flag on the first card, a pale "more" pill at the section's right.

## (g) Motion
- Header: on scroll the global header gets `is-fixed`; the menu bar slides up (`translateY(-100%)`, opacity to 0, `.3s ease-in-out`, delay `.3s`) and the top row keeps a shadow. Item hover/opacity `.2s ease-in-out`; card hover shadow `.2s ease-in-out`.
- Day tab: instant content swap (Vue state), no animation.
- Libraries: jQuery 3.0, Vue 2, axios, dayjs. No GSAP / ScrollTrigger / AOS. No parallax, no reveal-on-scroll.
