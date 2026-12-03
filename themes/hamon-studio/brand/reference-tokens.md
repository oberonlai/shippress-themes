# Reference tokens (measured with headless Chromium getComputedStyle, 1440x900, 2026-12-04)
Primary: https://shun-natsui.com/ (photographer portfolio, film-grain split first screen). Secondary: https://iidaphoto.com/ (photo studio, serif plan rows).

## Primary (shun-natsui.com) — measured
- (a) Colour: right panel olive-grey ~#565C54 (~40% of first screen), photo ~60% (pale sky blue-white + dark sea), body bg #FFFFFF, text #000000, accent magenta micro text (tiny, <1%). Saturated area on first screen ~0% outside photo sky (~8% pale blue).
- (b) Type: body "ivypresto-display", "Noto Serif JP", sans-serif; tiny tracked vertical caps label at the left edge of the photo; menu = two thin horizontal lines top right.
- (c) Layout: split first screen, photo x 0–864 (60%) full height 900, text/menu panel x 864–1440 (40%) full height; no header bar, only a menu glyph top right and a name/caption row at the bottom of the panel.
- (d) Radius 0, no borders, no shadow.
- (e) IMAGERY = photo. Film-grain, soft haze, desaturated pale grade, single low-angle subject; photo flush to the left, top and bottom viewport edges, no mask.
- (f) Decoration: vertical letter-spaced caps (rotated, ~11px, magenta), tiny index glyph bottom left of panel, name bottom right.
- (g) Motion: not measured in detail (intro was static at 3 s; no scroll shot change observed at 1500 px).

## Secondary (iidaphoto.com) — measured
- (a) bg #FDFCFB-ish white, text rgb(34,34,34), link grey-blue rgb(103,121,137).
- (b) Display serif (Typekit-style old-style serif, "Yu Mincho" fallback) 33.6px/53.8 lh weight 400 for plan titles; sub-label Japanese 14px; body 18px/36px lh (2.0); nav 12px, letter-spacing 1.2px, weight 400, padding 0 13px 26px; H2 section title 16.8px bold.
- (c) Container 1200 wide, content column 1050 (x 195); section padding 75px top / 102–120px bottom; two-column plan grid 500px columns, gap 50px; nav height 72.
- (d) Radius 0, no borders/shadow; "more" link plain grey text, transition opacity 0.2s ease-out.
- (e) Photo only: first screen photo inset 60px each side under the header (1320 wide, flush to header foot), plan photos 500x332 (3:2), no radius, no mask.
- (f) Decoration: handwritten script logo, hand-drawn camera "PAGE TOP" button fixed bottom right.
- (g) Motion: CSS keyframes fadeIn (translateY 12px), fadeInUp (20px), fadeInElem (5px); slick/swiper present; inview-class toggling (jQuery plugin).
