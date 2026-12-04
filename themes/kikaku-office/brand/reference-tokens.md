# Reference tokens (measured with getComputedStyle, 1440 x 900, headless Chromium)

Primary reference: https://line.me/en/ (home). Secondary: https://linebiz.com/jp/ (first screen only: notice-bar card, ribbons crossing the photo).
Screens: `ref/line-first.png`, `ref/scroll-line-900.png`, `ref/scroll-line-1800.png`, `ref/scroll-line-2700.png`, `ref/scroll-linebiz-900.png`.

## (a) Colour (area share on the full page)
| Role | Hex | Share |
| --- | --- | --- |
| Page white | #FFFFFF | ~55 % |
| Soft band grey | #F7F8F9 (also #F6F7F8) | ~35 % |
| Ink (headings, nav, logo) | #1E1E1E | text |
| Body grey | #616161 | text |
| Brand emerald (sub-lines, tiles, phone screens, pills) | #07B53B (brand mark #06C755) | ~4 % |
| Hairline / dashed spine | #B2B2B2 / #CCC | lines |
First screen: the hero photograph carries the colour; saturated pixels measured 11.5 % at 1440 x 900 (phone screen), below the fold 0.4–1.2 %. Our vivid plan allows up to 55 %, so emerald is pushed bigger than the reference (see stage-a.md).

## (b) Type
- Display: LINE Seed (geometric heavy sans), h2 70 px / 700 / line-height normal, centred; hero title ~150 px / 700 white on photo, tight tracking (~ -0.02em).
- Sub-titles h3 40 px / line 48 px / 700 `#1E1E1E`; emerald sub-line 20 px 400 `#07B53B`.
- Body: SF Pro, Arial, Noto Sans JP; 20 px / line 32 px / 400 `#616161`; buttons/labels 13–14 px 700.
- Nav 17 px 700, current item underlined with a 3 px ink bar.
- Case: sentence case, no uppercase except the 11 px "Scroll" cue.

## (c) Spacing
- Header 75 px high, white, 1 px hairline below; logo at x 30, nav centred, language switch right.
- Content container: text column starts x 160 (hero 150), photo/text halves meet at the page centre x 720; section height 1,430 px (about 1.6 viewports); white band then #F7F8F9 band.
- Section heading block: h2 at 120 px under the band start, sub text at +30 px, columns start 130 px below.
- Column gap in the device row: 3 columns of 420 px on a 1,320 px measure; 2 columns centred below.

## (d) Radius, border, shadow
- Outline square buttons: 60 x 60 icon boxes and 150 x 60 text box, 1 px #CCC border, radius 0–2 px, white fill; label 14 px with an external-link glyph.
- Selected pill filter: 36 px high, radius 50 px, fill #07B53B, 1 px same border, 13 px 700 white.
- App icon tile: 80 x 80, radius ~20 px, white, 1 px #E5E5E5, green bar inside.
- Phone mock frame: 10 px black rim, radius ~38 px, soft shadow `0 10px 30px rgba(0,0,0,.18)`.
- No other shadows; no card borders besides the buttons.

## (e) Imagery (IMAGERY: photo)
- Type: documentary / lifestyle photographs (people with phones in real rooms and stations), bright, natural light, slightly desaturated warm tone; UI phone mock-ups overlay some photos.
- Hero: full-bleed photo, 1440 x 825, copy bottom-left over it; photo opens from a 720 x 160 slit to the full viewport in 2.1 s.
- Feature rows: photo 580 x 430 (about 4:3), square corners, flush to the page-centre line, running to the page edge (x 140–720 or 720–1300); a phone mock 190 x 400 overlapping the outer edge by about 100 px and dropping 40 px below the photo; text half opposite.
- Device row: phone screenshots 160 x 245 cropped at the bottom edge, no photo.
- Photos not duplicated between rows.

## (f) Decoration
- 1 px dashed vertical spine (#B2B2B2) down the exact page centre through each feature row, from the row top to its bottom, ending in a 20 px ring node (1 px grey ring, 4 px grey dot) sitting on the band edge.
- Green short bar (28 x 4 px, radius 2) as a badge inside each app tile.
- Hero "Scroll" cue: 11 px white label with a 1 x 80 px white line that grows and falls (0.9 s ease-in-out loop).
- Hero intro: green block (#07B53B) wipes in (scaleX 0 to 1 then out the right), "Life on LINE" 48 px white inside.

## (g) Motion
- Intro (CSS keyframes, 5 s): green box `startBox` scaleX 0 -> 1 in 0–8 %, hold, scaleX -> 0 from the right at 35–40 %; text fade-out 25–39 %.
- Photo `startMv` 2.1 s: width 0 -> 720 x 160 slot (0–65 %), then expands to 100 vw x 100 vh (72–100 %); image inside `startMvImg` slides from top calc(-50vh + 160px) to 0. Header `startHeader` slides down at 82 % (translateY -105 % -> 0).
- Scroll cue `lineMove` 0.9 s ease-in-out infinite; `equallyBound` 1.4 s ease infinite.
- Lazy images fade `opacity 0 -> 1 .5s`. Scroll listener only for header hide/show (direction + 'resize' class). Swiper 11 for the services carousel. No GSAP, ScrollTrigger, AOS or Lenis.
