# Reference tokens — libretto-works.com (measured, 1440x900, 2026-12-13)

Only values and descriptions; no assets, copy or logos reused.

## (a) Colour
| Role | Hex | Area |
|---|---|---|
| Ground | #FFFFFF | ~70% |
| Ink text | #1A1A1A | ~5% |
| Deep band (services) | #121119 | ~18% of page, one full-width band |
| Hairline | rgba(26,26,26,.2–.4) 1px (white .4 on dark) | <1% |
| Photograph colour (green plants, grey concrete, blue sky) | muted natural | rest |
First-screen saturation: white ground + one muted green/grey portrait photo, <6%.

## (b) Type
- Display Latin: Cinzel (serif caps), ~64px, line-height ~70px, three lines stepped to the right (each line indented ~120px more), hairline 1px under the last line.
- Section titles (JP): Shippori Mincho 20px/32px, 400; project names Cinzel 18px/28.8px, 400.
- Body: Hiragino Kaku Gothic 14px/28px, weight 300, tracking 0.06em, colour #1A1A1A.
- Micro labels Cinzel 10px, tracking 0.084em, uppercase; vertical rotated labels (JP + Latin) beside section openers.
- Huge outline marquee line in Cinzel caps (~64px) between hero and works.

## (c) Spacing
- Left rail menu (6 small rows, 11px) at x=21; right column photo flush near viewport edge; section padding ~120–160px; container ~1100px with text column starting at x≈880 (offset to the right).
- Works: two staggered columns (x 42 / 762), tiles of different sizes, 80px vertical gaps.

## (d) Corners, borders
- Radius 0 on photos; fully round pills (radius 9999px) with 1px border (white .4 on dark / ink on light), 152x40, 12px caps text tracking .07em.
- Tag chips: Cinzel 10px, 1px hairline outline, no radius.
- Circle-arrow links: 28px outline circle with a small chevron beside an underlined label.
- No shadows.

## (e) Imagery — IMAGERY: photo
- Hero portrait photo 1:1.5 (~217x368 at 720 → ≈ 430x736 at 1440), motion-blurred person in a studio with plants, placed right, overlapping the headline's third line.
- Work thumbnails: browser-screen mockups 16:9 to 4:3, various sizes, radius 0, staggered, cropped/overlapped by small secondary photos.
- Full-bleed photo band (studio interior, daylight) between sections, parallax.

## (f) Decoration
- Top hairline (≈160px) + vertical rotated label (Latin small caps + JP vertical heading) at the left of each section opener.
- Small bracket-arc outline button `( label → )` centred below sections.
- Number tags `(01)` `(02)`, dot-on-hairline markers on step columns, circle ring placeholder.
- Header: outline pill CONTACT + "MENU ●".

## (g) Motion
- jQuery on scroll (no GSAP): elements with images fade/translateY(60px)→0 when scrolled past (imgPos - vh + vh/8); `.parallax-img` children move top at −0.08 / −0.15 × scroll offset, `.parallax01/02` at 0.10 / 0.08; anchor scroll easeInOutCubic; button text slide animation .5s ease; hover transitions .2–.3s.
