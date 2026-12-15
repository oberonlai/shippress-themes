# Reference tokens (measured with getComputedStyle, 1440x900, 2026-12-15) — values and descriptions only
Primary reference: https://www.iwanami.co.jp/ (book publisher home). Secondary: https://www.heibonsha.co.jp/.

## (a) Colour (iwanami)
| role | hex | share of first screen |
|---|---|---|
| page ground (with paper-grain texture image bg.jpg) | #EFEFEF | ~38% |
| white (header, card, slide text panel) | #FFFFFF | ~25% |
| ink text | #222222 | ~4% |
| dark slide / photo content (varies) | #0F1B33 area, photo | ~22% |
| search bar band | #636363 | ~6% |
| accent: search button teal (read from screenshot) | ~#14A0B4 | <1% |
| accent: category orange / rose labels (screenshot) | ~#F39800 / ~#D6004E | <0.5% |
| pale tab fill | #E1E9EB | <1% |
| nav-arrow disc, slider dots | #333333 / #9E9E9E | <0.5% |
Saturated share of first screen: ~3% (the slide photo is neutral-to-dark; only the teal button and the 12px category labels are chromatic). Heibonsha: navy #1B2455 bar ~4%, red banner is content.

## (b) Type
- iwanami: body Inter + Noto Sans JP 16px, line-height 1.2 default / 1.8 in prose, letter-spacing 1px everywhere. Section H2: Noto Serif JP 700 30px, ls 1px. Card/tab H3: Noto Serif JP 900 20px, ls 1px. Tab labels Noto Serif JP 900 16px, #7B7B7B inactive. Date 16px #999 with small "release" suffix. No uppercase (Japanese), Latin sub-labels 11–12px caps ls 1px.
- heibonsha: system gothic 12px, H3 13.9px 700, no letter-spacing; used only for structure.

## (c) Spacing
- Container: content 1100px (cards grid x170–1270), header 1440 full; slider 720px slides centred with 360px peek each side.
- Section padding: ~64–96px vertical; grain band top padding 64px under a 60px icon; card gap 0 with 1px vertical dotted dividers; card cell 240px photo mat + 285 pitch.
- Header 92px (logo + nav) + dark tool bar 56px (#636363).

## (d) Radius, border, shadow
- Grain band: top corners radius ~200px (a hump rising out of the page ground). White cards radius 20px, shadow none/soft. Buttons: 1px #222 outline pill, radius 30px, 272x56, with a 28px round dark chevron disc inside right.
- Cover image: no radius, shadow rgba(0,0,0,.16) 0 3px 6px. Slide active: shadow #AAA 0 0 6px, neighbours dimmed with grey 40% overlay.
- Tabs: folder tabs 46px tall, flat #EFEFEF inactive, white active with 1px #222 top/side line open at the bottom.
- Heibonsha: navy #1B2455 title bar radius 6px with "RSS" at right; framed banner 1px #CCC radius 6px.

## (e) Imagery — IMAGERY: photo
Main images are photographs/scans of book covers and portraits (photo-type, uneven editorial quality). Ours: real photography, film grain, documentary desk scenes of report spreads, proofs and marked-up pages.
- Cover tile: portrait ~0.7:1 (127x180 shown), radius 0, centred inside a 240x240 square grey mat (#E9E9E9) with soft shadow; date tab 130x30 white with 1px #AAA border docked at the mat's bottom-right edge.
- Slide: 720x400 (1.8:1), radius 0, neighbours cut by viewport edges and dimmed.
- Small notice thumbnails: 110x110 white rounded-10 frame with 1px #DDD border, icon/portrait inside.
- Peek: first-screen slider occupies 720 centre + two dimmed halves.

## (f) Decoration
- Book icon (open book, teal outline, ~60px) centred above section titles, flanked by two 320px 1px #222 hairlines (lines at y icon+30).
- Dome tabs: two half-disc tabs (news / events), 380px wide, active white, inactive grey #D5D5D5, line icon above label, fused to the white sheet below.
- Category label: orange or rose small caps with a leading dash, 14px 700.
- Slider dots 10px, 1px #9E9E9E ring, active #333; round arrow buttons 35px #333.
- Dotted 1px dividers between card cells and rows; tag icon + orange tag text.

## (g) Motion
- Swiper slide change, centred slides, ~0.3s ease on pagination spans; image hover 0.2s ease all. No scroll-triggered reveals, no parallax (observed by scrolling 0/900/1800/2700/3600 and diffing screenshots). Libraries: Swiper, jQuery. Heibonsha: jQuery 1.10 + tile.js, no scroll motion.
