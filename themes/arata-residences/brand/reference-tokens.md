# Reference tokens: ICONIA Hospitality (https://www.mystays.com/ → iconia.co.jp)
Measured with getComputedStyle at 1440x900 in a headless browser, 2026-12-02. Values only; no assets copied.

## (a) Colour
| Role | Hex | Share of page |
|---|---|---|
| Deep navy ground (announcement strip, brand and point bands) | #102A56 | ~35% of full page, ~4% of first screen |
| White (header bar, cards) | #FFFFFF | ~25% |
| Photo (hero, aerial band) | n/a | ~35% |
| Ink text | #2C2C2C | text |
| Accent: yellow CTA | #F8C21A | <1% |
| Link blue | #05A8FF | <1% |
First screen saturated share (S>0.5, V>0.25) measured on the screenshot: 9.4% (ja view) / 16.2% (en view with the side strip).

## (b) Type
Inter (system fallback). h2 35px / 600 / lh 36px / white on navy; h3 16px / 700 / lh 20px; body 16px / 400 / lh 22.9px; card copy 14px / lh 20px; notes 12px / lh 16px; nav 16px / 400, padding 8px 16px; announcement strip 12px. No letter-spacing, no uppercase except the logotype.

## (c) Spacing
Announcement strip 40px, header bar 56px. Hero photo fills from y=96 to y=863 (767px high). Point cards 3-up, 317–347px wide, gap ~30px, container ~1070px. Brand tile row: 9 tiles 140x84px, gap 6px. Photo band 1440 wide, docked card 487px wide at x=44.

## (d) Corners, borders, shadows
Cards radius ~10px, no border, no shadow; buttons radius 6–8px with 1px #D5D7DA / #000 outline; Point pills fully rounded dark navy; frosted panel radius ~10px with rgba(255,255,255,0.7)-style blur.

## (e) Imagery — IMAGERY: photo
Documentary-bright travel photography (people from behind, aerial coast). Hero: one full-bleed 1440x767 photo (en view adds a 365px-wide room-interior strip abutting at the right, 75/25 split). Aerial band: full-bleed 1440x~680, a frosted white card (r10, 487px wide) docked lower-left, overlapping the band's bottom-left. Inset video block 940x528 r8 on navy.

## (f) Decoration
Dark pill "Point 1/2/3" labels (134x36) sitting at the bottom of white cards; tab-style logo tiles on navy (active tile solid white, others 25% white); yellow circle-arrow button; floating chat bubble bottom-right.

## (g) Motion
Swiper sliders (brand tiles, hotel cards); an autoplay blurred-to-sharp video block; no scroll-triggered reveal found in HTML/JS (159 swiper references, no IntersectionObserver, ScrollTrigger or animation-timeline). Header is sticky.
