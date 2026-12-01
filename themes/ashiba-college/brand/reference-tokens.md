# Reference tokens — takenaka.co.jp (top page, 1440x900, measured with getComputedStyle; later loads were blocked by bot protection, so values come from the first load and the screenshots in ref/)

## (a) Colour
| Role | Hex | Share of first screen |
|---|---|---|
| Text | #333333 (body), #222222 (headings), #000 (card lead) | ~3% |
| Page / base | #FFFFFF | ~45% (header + below fold) |
| Soft panel (notices, Pick UP band) | #F0F0F0 | ~12% |
| Dark band (People & Story, left / right) | #222222 / #3D3A3A | 0% on first screen, full width below |
| Accent (headings eyebrow, pager active, round buttons) | #861C3C (maroon) | ~1% |
| Photographs | five saturated architectural strips (blue glass, green roof, red tower, white dome, teal roofs) | ~40% — this is the only saturated mass; ours will be muted documentary photography |
Ours: accent maps to bamboo olive #5E6248, never a flood.

## (b) Type
- Body: Yu Gothic / Hiragino stack, 16px / 500 / lh 20.8px (1.3), normal tracking, #333.
- h1-style hero word: bold condensed grotesque, about 180px cap height ~150px, white, tight tracking; second line Japanese ~64px, 60% white.
- h2 eyebrow (Latin): Roboto 28px / 500 / lh 28px / +1.4px tracking, maroon; Japanese title beneath 40px / 700 / lh 40px #222 (on dark band a Mincho-like serif, white).
- Card title 20px / 700; card text 15px lh ~1.6, grey-ink.
- News rows: date 16px grey #777, chip 12px white on #333 pill, title 16px.

## (c) Spacing
- Container 1370px (35px side gutter at 1440), 4-up card grid with ~20px gap, card width ~328px.
- Section padding about 80-120px top and bottom. Hero 550px tall under an 85px two-tier header. Notice panels 10px from the viewport edge, 68px tall, 10px apart.
- Split band 50/50 at 720px each, padding 60-70px.

## (d) Radius, border, shadow
- Notice panels radius ~12px, no border, no shadow; cards radius 0 (photos), project slide radius 8px.
- Pager pill radius 999px, white 85% background; pause disc 24px, maroon.
- Outline button: 1px maroon, radius 999px, 275x57, with 24px filled maroon disc at the right and a white chevron.
- Hairline rows: 1px #DDD between news items.

## (e) Imagery — IMAGERY: photo
Documentary architecture and site photography, colour-true, no illustration in the main positions (one small illustrated banner among the Pick UP cards only).
- Hero: five vertical strips 288px wide x 550px, 0 gap, 0 radius, flush to both viewport edges; the headline runs across all of them.
- Pick UP cards 328x174 (1.9:1), r0, title under, 2-line text. Project slide 635x420 (1.5:1), r8, with date and place chip beneath. Feature rows: photo 635px wide half, text half.
- No clip-path / masks; overlap only from the headline over the photos.

## (f) Decoration
- Pager: 11 numerals "01"–"11" in a white pill bottom-right, active numeral bold maroon with 2px underline, round maroon pause button.
- Category chips: dark #333 pill 120x22, white 12px label; "info" chips grey #999.
- Eyebrow + big title lockup (Latin maroon over local-language black).
- Cookie bar dark 85% black full-width bottom (ignored by us).

## (g) Motion
- Hero: slick slider, slide/fade between the five-strip scenes, autoplay with 11-step numeric pager and pause button; the headline stays fixed while photographs change.
- Project slider: slick, autoplay, numeric pager with underline on active, pause disc.
- Sections: class `inview` (library-triggered fade up on enter). Exact duration/easing not measurable after the block; assume ~0.6s ease-out, 20-30px translate. Header shrinks from two tiers to one on scroll.
