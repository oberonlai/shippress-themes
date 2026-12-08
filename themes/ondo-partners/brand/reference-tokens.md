# Reference tokens (measured with getComputedStyle at 1440x900, 2026-12-09)

Main reference: https://www.jri.co.jp/ (research institute / consulting). Secondary: https://www.e-konzal.co.jp/ (energy and climate consultancy). Numbers only; no assets, copy or logos reused.

## (a) Colour
Main (JRI): ground #FFFFFF (about 55% of the page), pale warm-grey band #F6F4F2 / hero panel #F5F5F5 (about 30%), text #000000, link / button / label blue #0072CE (about 4% of area: one button, one notice label, headings of cards), pager dots #CCCCCC, covers carry a saturated sky field (about 12% of the first screen by pixel measure, `ref/jri-first.png`).
Secondary (E-Konzal): ground #FFFFFF, deep navy #004189 (inset band, nav, outlined words, footer), accent gold #F9BE00 (bubble, TOP disc, 2px vertical rule), text #333333. First-screen saturated share 33.6% (navy band) — we do not follow it; we follow the main reference (about 12%).
Reading: white ground + pale grey band + one mid-saturation blue used for links and labels only; photographs carry the colour.

## (b) Type
JRI: sans only. Body 14px / 21px (1.5), weight 400, tracking normal. H1 24px / 500, tracking 2px. Section H2 32px / weight 100 (hairline Latin caps, e.g. "BUSINESS"), line-height 48px, tracking 1.6px, with a 14px JP sub-label centred below. Nav 14px / 400, tracking 0.7px. Card H3 blue 14-18px 400.
E-Konzal: display words in Staatliches 120px, tracking 12px, outlined (transparent fill, 2px navy stroke), small 14px blue label above; nav Staatliches 18px tracking 1.8px; body 16px / 28.8px (1.8) #333.

## (c) Spacing
JRI: container 1000px centred (content), full-bleed bands; section padding 50px top / 55px bottom (tight), band heights 650-670px; hero 500px tall under a 106px two-row header. Gaps: cards 20px, business columns 0 (flush, 250 x 400 each).
E-Konzal: container 1200px (120px inset navy panel), section padding 100px / 90px, side padding 80px, news list rows 73px with 1px navy bottom rules.

## (d) Radius / border / shadow
Both: radius 0 everywhere. 1px rules (navy / blue) under card titles and news rows. White cards on the pale band with no shadow (JRI); text shadow only on white labels over photos. Buttons: JRI solid blue 250 x 40 rect; E-Konzal 240 x 57 outline 1px.

## (e) Imagery — IMAGERY: photo
Documentary-style photography: people in motion (blurred crowd), wind turbine and towers, glass roof with a handshake, a hand on a network graphic, server racks; plus flat magazine cover renders. Ratios: business columns 250:400 (0.625), hero cover cards about 0.78, news / feature thumbs 2.8:1 banners. No rounding, no masks. Photographs sit flush against each other; labels centred over them in white caps with soft shadow. E-Konzal: team portrait outdoors in grass (full-bleed 1440 x 830), member portraits 240 x 250 squares on a drifting strip.

## (f) Decoration
JRI: blue label cell "Notice" (160 x 41) docked left of a pale grey strip (full 1000 x 41); 10px round pager dots with a 2px ring, pause disc 30px; ghost vertical keyword columns (translucent white 60-70px type) behind the covers; thin hairline between header rows.
E-Konzal: outlined display word + 14px blue label above-left; pill category chips (navy, white 14px, padding 3px 12px, radius 12px) on dated rows; vertical double hairline fixed at the right edge carrying a round character and a gold caption bubble that changes per section; gold "TOP" ring at its foot.

## (g) Motion
JRI hero: carouFredSel, 1000ms horizontal scroll between two cover slides, swipe, pause button, 10 dots; no entrance reveals; nav row collapses on scroll (header becomes one row after 20px scroll).
E-Konzal: vegas background cross-fade (delay 5000ms, fade 2000ms, first fade 1500ms); scroll listener swaps the bubble caption from the section data attribute at viewport-bottom (0.2s); slick centre-mode work slider; infinite-slide strip of member portraits (speed 50px/min, pause on hover); anchor scroll 500ms swing.
