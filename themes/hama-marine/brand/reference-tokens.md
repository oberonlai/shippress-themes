# Reference tokens — Snow Peak (https://www.snowpeak.co.jp/), measured 1440x900 with getComputedStyle (draft; "our mapping" column filled in stage 2)

IMAGERY: photo. Daylight/dusk documentary photographs of gear laid out for use (vehicles, tents, tables); no illustration anywhere in the main image positions. Style: natural light, shallow shadows, muted greens/olive/tan, large uncut rectangles, no cut-outs, no text baked into the photographs except campaign banners.

(a) Colour (first screen, by area): photographs ~88%; solid cells in the bottom bar: oxblood #820000 (~3%), graphite #3E3E3E (~3%), white #FFFFFF (~6%). Page: white #FFFFFF ~ 2.66M px2, pale grey #F5F5F5 / #F7F7F7 bands, black #000 closing photo band with 0.7 black veil, button grey #E6E6E6. Text #000. Saturated share of the first-screen photo area (S>0.5, V>0.3): 3.6%.
(b) Type: headings are serif (Yu Mincho / Sawarabi Mincho; Latin display EB Garamond-like), h2 40px/400, letter-spacing 0.5px, line-height 22px declared (tight single lines), h3 20px letter-spacing 0.8px; body 14px/22px sans, letter-spacing 0.5px. Hero title is a ~110px Latin serif in capitals with wide tracking, white, with a 28px CJK tagline above it. Section titles: Latin 40px centred + 14px JP subtitle below in grey.
(c) Spacing: container 1230px (ly_content), wide container 1330px; section margin-top 140px desktop (80px mobile); card mosaic gutter 16px; hero bottom bar 63px high.
(d) Radius 0 everywhere; buttons flat #E6E6E6, 52px high, 320px wide, small chevron at the right; no shadows; no borders except 1px hairline dividers between bar cells.
(e) Images: hero = three panes: left pane 60% x 631px (about 1.37:1), right column 40% split into two stacked panes (about 2.0:1 and 1.2:1), flush, 0 gap, 0 radius; below: mosaic of banner cards at mixed sizes (632x341 wide, 308x308 squares, 632x631 tall), gutter 16px, text and logo drawn on pale-grey card or overlaid on the photo; closing band: full-bleed dim photograph with a row of five circle icons (72px circle, white 90%) with caps label and a flat grey button.
(f) Decoration: slick dot pager with a 1px line (6 dots, 8px, grey, active white) at the hero's lower right; bottom docked bar of 5 cells: two solid cells (oxblood with cart icon, graphite with icon) 288px each, three white cells with centred 15px text and 1px vertical hairline dividers; circle icon medallions; thin long arrow in banners.
(g) Motion: hero panes cross-fade (slick fade, speed 3000ms, autoplay 3000ms). Scroll: ScrollOut/inview add `is_fired`; `.inviewfadeUp` = opacity 0 + translateY(30px) -> opacity 1 + 0 (opacity 3s, transform 2s); `.inviewfadeIn` = opacity 0 + blur(10px) -> clear (opacity 3s, filter 1.5s); `.scaleIn` scale .9 -> 1 (opacity 3s, transform 1s); `.slow/.logo` scale 1.25-1.5 -> 1 over 10s ease-out. Closing band `[data-scroll]` background veil 0 -> 0.7 black over 5s. Curves used elsewhere: cubic-bezier(.22,1,.36,1), (.76,0,.3,1).

## Our mapping (as built, stage 1)
| Reference | Ours |
|---|---|
| Oxblood #820000 + graphite #3E3E3E solid cells, 288 px each, 63 px bar | Rust celadon teal #5E7A74 + graphite #3E3E3E, 288 px each, 64 px bar |
| Hero serif caps title ~110 px across the seam | Manrope 300 caps, clamp(4.25rem, 7.2vw, 6.5rem), ls .08em, white on a solid #5E7A74 panel crossing the seam by 96 px |
| Three flush panes 60/40, 0 gap, 0 radius, cross-fade 3 s | Same grid; large pane cross-fades P01/P02 on a 12 s CSS cycle (3 s fades); top-right pane on sp-parallax (6 %) |
| Bar of white link cells with hairlines | Logo row: five fictional maker wordmarks (text only), 1 px #DADADA hairlines |
| Mosaic 632x341 wide, 308 squares, tall card with #F5F5F5 plate, 16 px gutter | Same sizes and gutter; plate #F5F5F5 |
| Dim photo band, five 72 px white 90 % circles, flat #E6E6E6 320x52 button | Same; veil rgba(0,0,0,.55), parallax 10 % |
| White page, #F5F5F5 bands, 140 px rhythm, h2 40 px/400 centred | Same values; Manrope / Figtree instead of serif |
| fadeUp 30 px, scaleIn, cubic-bezier(.22,1,.36,1) | sp-reveal--up (30 px, 1.6 s), sp-reveal--zoom, same easing |
