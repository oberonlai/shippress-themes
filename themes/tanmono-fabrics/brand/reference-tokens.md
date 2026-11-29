# Reference tokens: https://www.nuno.com/en/ (measured 2026-11-30, 1440 x 900, getComputedStyle + css/js read)
IMAGERY: photo (documentary, soft natural light, mostly neutral/grey; installation and cloth close-ups). No illustration.
## (a) Colour (first screen is a grey-scale film still: saturated share 0 %)
| Role | Hex | Area |
|---|---|---|
| Page ground | #FAFAFA (landing foot and header #FFFFFF) | ~55 % |
| Photo shadows (machine bed, wood) | ~#202020 / #404040 | ~28 % of the first screen |
| Photo lights (paste, cloth) | ~#E0E0E0 | ~30 % of the first screen |
| Text and nav | #676767 | 1 % |
| Logo | #000000 | <1 % |
| Accent | none (all colour comes from the tile photos) | 0 |
## (b) Type
Body and nav: Hiragino Kaku Gothic Pro / Meiryo sans, 12 px, weight 400, line-height 1.7 (20.4 px), letter-spacing normal, colour #676767. Nav is thin and spaced (about 30 px between items). No large display type at all: the only big mark is the brush logo image 146 x 40.
## (c) Spacing
Landing: video 1440 x 710 (full bleed, ~79 % of the 900 px screen), then logo block padding 72 / 32, "Scroll down" line 14 px bottom. Header after the landing: 90 px tall white bar, logo left at x 36, main nav from x 155, utilities right. Tile area: container 1320 (x 60–1320 of 1440), unit = 252 px, grid of 5 % gutters; big tiles 504, small 252, news tiles 504 x 252.
## (d) Radius, border, shadow
Radius 0 everywhere, no borders, no shadows. Tile hover: translucent dark mask with white title and a small category icon at top-left (45–74 x 23).
## (e) Imagery
Photos only. Hero: video loop of a silk-screen printing table (white paste pooled at a squeegee), 960:540 source scaled to 1440 wide. Tiles: square 504, square 252, 2:1 (504 x 252); cloth close-ups, installation shots, portraits of products; 0 radius; sizes mixed on a 252 module; tiles offset vertically (exhibition tiles start 0 / 80 / 100 / 120 px lower), textile tiles start at scale .8–.9; spacer cells (150 / 350 wide) leave deliberate holes.
## (f) Decoration
Brush-lettered black logo. Small category icons (news, project, textile, exhibition). "Scroll down" with a thin double chevron. Language switch "Jp / En" with a dotted underline under the current one. No rules, no dots, no shapes.
## (g) Motion
- Tiles (scroll listener, jQuery transit): textile tile scale .8–.9 → 1 + opacity 0 → 1, 800 ms easeOutCirc; exhibition / project tile translateY 80–120 → 0 + opacity, 700 ms easeOutCirc; fires when the tile top passes scrollTop + header + viewport/2. Hover: mask opacity .7 s ease, 200 ms delay.
- Header: the landing header is absolute at the foot of the first screen and becomes fixed top 0 once scrolled past the window height.
- Video loop muted, no scroll link.
