# Reference tokens (measured with getComputedStyle, 1440x900) — main reference: https://techacademy.jp/

## (a) Colour
- Hero field: diagonal gradient cyan-teal #09D0CA (top-left) to azure #0690E0 (bottom-left), soft light stripes + dot texture. Tiles white 90% (#BCEBF3 over gradient).
- Accent: acid yellow #E9F717 / #FFFF4D (one round CTA disc and the centre card header strip).
- Page: white #FFFFFF alternating with #F7F9F9 (nth-child striping), text oklch(0.32 0 0) ~ #333, grey sub text #747474, footer #333333, link/teal ink #1F7F96, per-course tints (yellow, violet, orange, blue, teal, green) as photo duotone.
- Area share on first screen: saturated colour about 31% (hero band 746 of 900 px, 37% of it saturated pixels).
- Secondary https://www.datasection.co.jp/: cobalt band #0C4FB0, deep navy #013E96, white. Services band is full-bleed cobalt with white outline selects.

## (b) Type
- Noto Sans JP, body 16px/28px, weight 400; h2 18px/700; h3 20px/35px; h4 24px/30px/700; nav 14px; letter-spacing normal. Hero headline set in dot-matrix display face (not reused).

## (c) Spacing
- Section padding 80px top and bottom (48px mobile), content column 1168px (x 136–1304), hero grid 5 columns x 4 rows, tile 158/331 wide x 164 tall, gap ~16px, hero height 746px, header 70px white.

## (d) Radius / border / shadow
- Hero tiles radius 20px, no border, no shadow; course cards radius ~6px, 1px #E5E7EB border; CTA pill radius 999px teal #1F7F96 with chevron; round numerals 36px teal discs.

## (e) Imagery
- IMAGERY = photo (portraits of mentors inside hero tiles in grey duotone; course card heads are tinted photographs with white title on top; 3:2 cards with a 4:3 photo head).
- Style: bright office / laptop documentary photos, colour-washed to one hue per course.
- Layout: course cards 3-up, 288px wide, gap 16, photo head 120px tall, text below.

## (f) Decoration
- Round numbered discs (1-3) over three-column feature text; yellow marker underline on key phrases; hanging badge ("guarantee") overlapping the card's top-left corner; logo wall 5 x 4.

## (g) Motion
- Fade-in (`te-fade-in`): opacity 0 to 1 on entering viewport, class toggled by script; hero tiles fade in staggered. No parallax. No library found (inline script).
