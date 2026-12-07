# Reference tokens: main reference https://schoo.jp/ (measured with getComputedStyle, 1440 x 900, 2026-12-08)

Screens: `ref/schoo-0.png` (first screen), `ref/schoo-900.png`, `ref/schoo-1800.png`, `ref/schoo-2700.png`; business subpage `ref/schoo-biz-*.png` (blank hero, only used for header and CTA logic). Only values and descriptions are recorded; no assets, text or logos are copied.

## (a) Colour
| Role | Hex | Approx. area (first screen) |
|---|---|---|
| Canvas | #FFFFFF (header at 95% white) | 55% |
| Blurred slide ground (enlarged, softened copy of the active banner) | pastel pink / lavender wash | 30% |
| Warm panel (rounded "free classes" panel, grey bands #F2F2F2) | #F5F2EE | 8% |
| Primary CTA (pill) | #D8934E, white label | 2% |
| Ink / outline CTA | #1E1E1E on white, 1 px outline | 3% |
| Text | #1F1F1F body, #1E1E1E headings | - |
| Secondary accent (AI search pill) | violet to pink gradient | 1% |
Saturated share of the first screen (S > 0.5, V > 0.4): about 2%. Relationship to borrow: a calm neutral field, one saturated pill as the single action, a pale rounded panel as the "breathing" block. Ours inverts this to near-black ground with cobalt as the one saturated colour and ice (#DCE8FF) in the pale-panel role.

## (b) Type
- Body: Avenir / Helvetica Neue / Yu Gothic stack, 14 px, weight 400, line-height 1.6 (22.4 px), colour #1F1F1F.
- Display H2: Noto Sans JP 52 px / 67.6 px, weight 700, letter-spacing -1.04 px (-0.02em); numerals in the figure are the largest element ("1,000" at 52 px with a smaller unit at ~30 px).
- H1 / section title: 36 px / 51.8 px, weight 700, no tracking.
- Section heads in lists: ~28 px, weight 700, tracking 0.04em, with a text link "see all" + chevron at the right end.
- Day heads in the schedule: ~24 px, weight 700, tracking 0.08em, followed by a 1 px hairline that runs to the column edge.
- Slide captions: 12 px / 19 px, weight 400, grey-ink, under each card.
- CTA labels: 18 px, weight 700. Chips on top of CTAs: 12 px, weight 700.

## (c) Spacing
- Header: two tiers, 66 px utility row + 49 px nav row = 115 px; collapses to about 84 px after scrolling (logo smaller, shadow `0 4px 8px rgba(30,30,30,.05)`).
- Hero strip: cards 285 to 320 px wide, gap about 55 px, centre card larger (320 x 240 plus bold caption), strip height about 330 px; dots row 28 px below; CTA pair 56 px below the dots.
- Container: content column 1100 px (x 170 to 1270) for lists; 980 px (x 230 to 1210) for feature columns; rounded panel 848 px wide (x 296 to 1144).
- Section rhythm: roughly 120 to 140 px between sections; list rows 24 px apart.

## (d) Radius, border, shadow
- Slide cards r8, no border. Warm panel r32. Pills r50 (CTA height 64 px). Outline pill 1 px #1E1E1E. Category chips: r999, 1 px #D8D8D8 outline, label + chevron.
- Shadow only on the header and on slide cards (very soft, 0 4px 8px at 5%).
- Rounded panel has a small downward pointer (triangle, 28 px wide) under its bottom centre.

## (e) Imagery
- **IMAGERY: illustration.** Main imagery on the first screens: flat vector banner illustrations (pastel fills, rounded cartoon people, plant and furniture props, bold rounded Japanese display lettering on the banner) and thin-line character illustrations in the feature block (1.5 px charcoal outline, flat skin-tone and one accent fill, light hatch shading, small spark and speech-bubble marks, no background). Photographs only appear as tiny lesson thumbnails and as the blurred ground.
- Banners: ratio 1.3 : 1 to 1.35 : 1, r8, drop shadow 5%, centre one enlarged and bold-captioned, neighbours at ~100% opacity but smaller.
- Feature illustrations: free-standing, no frame, 240 x 120 px, centred above a 3-line paragraph.
- Hero ground: the active banner scaled ~6x and blurred, with a white veil (`js-slideBgWhite`).

## (f) Decoration
- Ghost numerals 1 to 5 (about 110 px, pale tan, weight 700 italic-feel) overlapping the left edge of each ranking thumbnail (thumbnail 210 x 105, r12).
- Thick highlighter underline (about 8 px, orange, offset under the baseline) under the key figure "1,000 ... free".
- Chip badges straddling the top edge of each CTA pill (white chip with orange label; dark chip with white label), 12 px label, height 32 px, r999.
- Date heads with trailing 1 px hairline; time rows with a hollow 24 px circle at the right end of each row.
- Information bar: label "INFORMATION" tracked caps + 1 px vertical divider + date + one-line notice on a #F5F5F5 strip, 50 px high.

## (g) Motion
- Hero: jQuery Slick, `centerMode: true`, `centerPadding: 30px`, `variableWidth: true`, 3 slides visible, `autoplaySpeed: 3000`, dots + arrows appended to a controls row, `focusOnSelect: true`, infinite. Background (`js-slideBg`) follows the active slide.
- Header: sticky, compacts after the first scroll (CSS class toggle, ~0.3 s).
- Lists (ranking, schedule): horizontal Slick/Flickity rows with a chevron button; thumbnails lazy-load with a spinner (`loadingAnimation`).
- No scroll-reveal on content blocks.
