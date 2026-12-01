# Reference tokens — primary reference https://www.juntendo.ac.jp/ (measured 2026-12-02, 1440x900, headless Chromium)
Screens: `ref/juntendo-first.jpg`, `ref/juntendo-tall.jpg`, `ref/scroll-jt-*.jpg`. Measurements only; no assets, text or logo are copied.

## (a) Colour
| Role | Hex | Where | Area on first screen |
|---|---|---|---|
| Main (deep violet) | #4F157F | Information box, News/links bands, buttons, 2px half-rule | ~4.9% saturated share (box 407x151 + 1px accents) |
| Ink / second | #000000 | vertical "Latest" tab, half of the two-tone rule, theme toggle | ~1% |
| Text | #333333 | body | - |
| Ground | #FFFFFF page, #EFEFEF grey band (Topics) | header, news, topics | white header 254 px tall of 900 (28%) |
| Photo | blue-grey aerial still, low saturation | hero 1440x646 | ~65% |
Saturated share of first screen (S>0.5, V>0.25): 4.9%. Ratio ≈ white 28 / photo 65 / violet 5 / black 2.

## (b) Type
- JP body: Yu Gothic Medium stack, 16px / 32px line-height (2.0), letter-spacing 0.96px (0.06em), weight 400. Latin display: Cormorant Garamond 400 (hero line ~72px, section words ~32px, tracked), Barlow for 10px icon captions, Noto Serif JP for JP display. Journal logo word: geometric bold sans.
- h2 32px / 400 white on photo; list headings (News / Press Release / Events) 18px / 700; nav: Latin serif 20px + 12px JP sub-label under it, centred.
- Uppercase: section words in title case; small captions uppercase-free.

## (c) Spacing
- Container 1300px (x 70-1370) on 1440; hero 700px tall under a 200px header (header = crest centred + centred nav row 50px).
- Section heights: discover 936, faculty 831, journal 1145, topics 621, news 761, links 572. Section padding ~64-96px.
- Discover grid: 5 columns, tiles 252x252, gap 10px. Three columns for News / Press / Events, 450px each, 0 gap between lists.

## (d) Radius, borders, shadow
- Radius 0 everywhere. Discover tiles: 1px white frame around a 230x230 inset image (10px inside the frame). Links: 1px white outline buttons 230x61 with a chevron. Buttons: solid violet 276x42, no radius. Tag chips: 1px ink outline, 14px text.
- Shadows: none. Hover: image scrim rgba(0,0,0,.35) -> rgba(79,21,127,.8), transition 0.2s.
- Two-tone rule: 2px line, left half violet, right half black, full width, between sections.

## (e) Imagery — IMAGERY: photo
Mostly photographs (campus aerial video still, clinician portraits, lab and hallway scenes); a few diagrams in the Topics row. Calm, natural light, slightly desaturated, people mid-task.
- Hero: full-bleed video 1440x646 (2.2:1), no radius, headline centred on it; Information box docked bottom-right.
- Discover tiles 1:1 inset in frames, label centred over the image, scrim .35.
- Faculty strip: 10 vertical columns 144x~620 (about 1:4.3) edge to edge, 1px white dividers, vertical caption (JP) plus Latin vertical sub-caption, photo of a person at work in each.
- Journal: 4:3 photos (288x216) in a two-column feed either side of a vertical headline; Topics: 4 slides 4:3, caption below.

## (f) Decoration
- Square-bracket-free: only hairlines. Section words with a 30px hairline flanking a small sub-label ("--- sub-label ---").
- Vertical black tab 81px wide, "Latest" two-line vertical label, with a 1px white line near its foot.
- "New" corner ribbon 62px triangle in violet on a tile.
- Circle icon row top right (10px captions), square 38px outline toggle buttons.

## (g) Motion
- Hero: autoplay muted video loop; Information list is a slider.
- After the hero the video frame continues as a blurred, scrim-darkened backdrop behind the Discover tiles (observed at scrollY 700-1100, `ref/scroll-jt-1100.jpg`).
- Tile hover 0.2s linear scrim colour change; link buttons 0.2s linear.
- emergence.js is initialised (reset:false, elemCushion 0.25, scroll listener) but no home element is tagged, so no reveal is visible. Sliders: slick (topics 4-up, pickup 3-up, autoplay dots).
