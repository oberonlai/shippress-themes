# Reference tokens - Workman (https://www.workman.co.jp/), measured 2026-12-15 at 1440x900 with getComputedStyle
Only values and descriptions. No assets, text or logos are copied. Screens: `ref/workman-first.png`, `ref/scroll-workman-*.png`.

## (a) Colour
| role | value | share of page | note |
|---|---|---|---|
| signal sunflower-orange | `#FFA900` (rgb 255,169,0) | ~14% (nav strip, footer sitemap, CTA band, round icon buttons) | main brand colour, flat, never gradient |
| ink | `#000000` | ~12% (nav text, logo pattern, netshop band) | black triangles / dot matrix beside yellow |
| body text | `#555555` | text | Lato 17.78px |
| cobalt band | `#224EB6` (rgb 34,78,182) | ~35% of page height (store-info article, 2798px tall) | white H2 20px/700 on it |
| cool pale ground | `#F5F6F8` and `#E6E9EE` | ~15% | news list and pick-up banner ground |
| pale green ground | approx `#DAFAD0` (screenshot, not computed) | ~4% | white r30 sheet sits on it |
| tag chips | coral approx `#F0645A`, blue approx `#1B7FBF` | <1% | small flat chips, white 12px text |
| white | `#FFFFFF` | ~25% | header, cards |
First-screen saturated-pixel share (S>0.55, V>0.35): **21.9%** (orange nav strip + teal/pink campaign banner), page-scroll frames 22.1% and 7.7%. The reference is bold-colour: saturated yellow nav strip, cobalt band, black pattern.

## (b) Type
- Family: Lato (Latin) + Japanese gothic stack (Hiragino Kaku Gothic ProN, Yu Gothic Medium...). Body 17.78px / 1.625 / weight 400 / letter-spacing normal.
- Nav links 14.44px / 700 / lh 19.26px, black, centred in equal cells. H2 band titles 20px / 700 / lh 31px. H3 16.9px / 700. Card captions ~20px / 700 / lh 1.55 (dark).
- Home has no visible H1 (logo is the h1, 0px text). Hero message lives inside the campaign banner image (giant heavy type, ~170px, on the photo).
- Our translation: Newsreader (serif) display + Karla body; keep the heavy-weight contrast by setting display at 700.

## (c) Spacing
- Header: 96px white (logo centred 96x50; left: round 40px home button + pill search 270x40; right: three 50px round icon buttons with 10px captions), then a **56px full-width sunflower nav strip** of 10 equal cells, then a 48px banner row. Total chrome 152px.
- Container 1200px (x 120-1320); band padding ~60px top/bottom; blue article 2798px tall; news container 1125px; footer sitemap 735px.
- Campaign slider 1440x576 immediately under the chrome (y 200-776), 12px inset frame with r~30 corners inside the slide image.
- Pick-up banner row: 4 equal tiles 360px wide, flush edge to edge (no gap), image 160px tall, caption cell ~134px with 30px padding.

## (d) Radius, border, shadow
- Nav cells: radius 0, 1px lighter hairline dividers between cells. Round icon buttons: 50% (40-50px). White sheet on green ground: radius ~30px, no heavy shadow. Search pill radius 999px. Chips radius 3-4px. Back-to-top disc 48px orange with white chevron, fixed bottom-right. Transitions `all 0.2-0.3s ease-in-out`.

## (e) Imagery - IMAGERY = photo
- Type: photographic. Hero slides are bright studio/lifestyle photos of two people in the product, warm colour, soft daylight, with big heavy type and a price band composed on top (composited banner). Tiles use product/shop photos at 2.25:1 (360x160) with overlaid heavy yellow-and-white lettering. Shop banners use a halftone dot pattern and triangle blocks in yellow and black (logo-derived).
- Hero slide: 1416x560 inside the 1440 slider, ~2.5:1, r~30 inset corners, edge-to-edge in the strip. Tiles flush, no gaps, no radius.
- Photo style description (ours): high-key, daylight, documentary, people with paper and screens; no cut-outs.

## (f) Decoration
- Yellow and black **tile-pattern edge**: a band foot where the flat yellow field meets black blocks - one black triangle, one black block with yellow dot-matrix (dots ~6px on 12px pitch), one black block with diagonal yellow dashes. About 300px per tile, 85px tall, right-aligned.
- Equal-cell nav with 1px dividers; round yellow icon buttons with white glyphs; red-coral date chip + calendar glyph on dated rows; grey hairline rows with a PDF glyph at the right end; fixed round back-to-top.

## (g) Motion
- Hero slider: jQuery Slick, `fade: true`, speed 1600ms, autoplay 5000ms, `cssEase: ease`, five dots below the frame, arrows at left and right edges.
- Hover/focus: `transition: all 0.2s-0.3s ease-in-out` on buttons, icon discs and nav links.
- No scroll-reveal, no parallax, no marquee, no counter. (Workman is a static scroll with one fade slider.)
