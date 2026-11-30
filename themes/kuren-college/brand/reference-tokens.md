# Reference tokens — Tadano corporate site (https://www.tadano.co.jp/, English home, measured 2026-12-01 at 1440x900)
Imagery: IMAGERY = photo (hero is a dark documentary/product photograph of a rough-terrain crane boom; section art is flat icon squares).

## (a) Colour
| Role | Hex | Share |
|---|---|---|
| Ink / text | #000000, headings #221714 | 8% |
| Primary navy (headings, wedge, buttons) | #004295 | 9% (wedge ~11% of the lower first-screen band) |
| Secondary azure (gradient end, borders, links) | #0082C4 | 3% |
| Ground | #FFFFFF with a pale blue wash (#DCEBF5 → #A9D3E8) at the right edge | 60% |
| Hero photo | near-black navy (#0A1020) with cool city light | first 744 px band |
| Footer slate | #2B3A42 | band |
First-screen saturated share (S>0.5, V>0.35) measured on the 1440x900 capture: 7.5%; 45% of pixels are near-black (the photo).

## (b) Type
- Body: Montserrat 18px / 28px, weight 400, colour #000.
- Headings: Helvetica Neue LT / Arial, uppercase, 800 weight, 36px / 43.9px (H2); hero H1 48px / 52px, weight 700, white; stat figures ~34px 700 navy.
- Nav: Montserrat ~18px 600, white on the photo; utility row 13px caps.
- Buttons: 13-14px caps, letter-spacing ~0.08em.

## (c) Spacing
- Container 1040px (x 200 to 1240) for body content; header spans full width with 50px margins.
- Section padding 80px top/bottom; hero 744px tall with 139px top padding for the header.
- News rows 64px high, 1px-less white cards with a soft shadow; 3 outline cards gap 20px.

## (d) Radius / border / shadow
- Radius 0 everywhere. Outline cards 2px #0082C4 border, 22px inner padding. Soft shadow under the news sheet (0 2px 6px rgba(0,0,0,.08)).
- Pager buttons: 50x50 square, 2px white outline, transparent.

## (e) Imagery
- Hero: 1440x744 full-width photo, dark scrim bottom (gradient to #000 at ~60%), crane subject centred-right, 16:8.3.
- Below hero: a navy (#003A7A) polygon at the right (x 930 to 1440 at top, cutting diagonally to x 1040 at the 150px mark) sitting directly under the photo foot; it carries the right end of the white news sheet (overlap).
- Stat tiles: 140x140 squares with navy-to-azure horizontal gradient, white line icon 60px; staggered vertical offsets (-60 / 0 / +60 px) in a loose 2-column field.
- No other photographs on the home in the measured scroll.

## (f) Decoration
- Section titles: navy uppercase word with no rule; a 140px navy short rule above the second stat column.
- Pager arrows bottom-right of the hero; chevron / file / link glyphs right-aligned in news rows.
- Footer: slate band, white logo block left, social discs right, underlined caps links.

## (g) Motion
- Hero: jQuery slick-style carousel, autoplay ~3 s, fade 500 ms (from app.js settings), arrows square-outlined.
- Header: a `scroll-up` class toggles on scroll (hide/show header).
- No scroll-reveal, no parallax, no counters found in the bundle (only the slick/fancybox animations). Stat columns are static but vertically staggered.
