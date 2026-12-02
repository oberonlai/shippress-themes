# Reference tokens — https://www.recruit.co.jp/ (measured 1440x900, computed styles, Dec 2026)
Note: the plan row calls the reference "crimson"; the live site is actually white / ink / corporate blue with rainbow line art. We keep its STRUCTURE, rhythm, motion and component shapes and swap the colour system to the plan row (vermilion on night).

## (a) Colour (reference measured -> our mapping)
| Role | Reference | Area | Ours |
|---|---|---|---|
| Ground | #FFFFFF, band #F3F5FA | ~85% / 15% | cream #F6EFE3 body bands, night #14110F for hero-adjacent + footer bands |
| Text | #2D3133 | - | night #14110F on cream, cream on night |
| Accent | blue #0066C0 (Latin section words, arrow glyphs) | <3% | vermilion #E0312A |
| Secondary | rainbow hairline arcs in photo | art | none; ochre #E8A33D only as a tiny tag tint |
First-screen saturated share (reference ~8% line art). Ours: vermilion panel + booking bar budget <= 40% of first screen (limit 55%).

## (b) Type
Noto Sans JP 400 body; hero tagline 30px/45px weight 400, no tracking; sub-line ~20px; Latin section words (Service/News/Featured) ~36px bold in accent blue; card titles 18px/30px 500; dates 16px bold; nav 15px/22px; micro 10-12px. Ours: Fraunces (display, 4.5rem hero word) + Source Serif 4 body 1.0625rem/1.75; CJK Noto Serif TC/JP.

## (c) Spacing
Header 117px tall (logo 234x30 left, nav right, 22/28px button padding). Container 1040px (x200-1240). Section bottom padding 176px. Cards 346px columns, 40px inner padding. Info rows 81px with 1px rules. Hero photo 1440x610 (2.36:1) directly below header, full width.

## (d) Radius / border / shadow
Radius 0 everywhere except 30px circle arrow buttons (white fill, 1px pale rule, accent arrow). Borders 1px #E0E3EA. Card closing underline 2-3px #DDD. No shadows.

## (e) Imagery — IMAGERY: photo
High-key documentary photography of people at work (pairs of colleagues in bright offices and streets, soft daylight, white walls). Hero 2.36:1 full-bleed under header; card thumbnails 3:2 (265x177) inset 40px inside 1px-ruled cells; featured thumbnail 260x180. No masks, no overlaps except the translucent caption slab (493x104, white ~80% alpha, flush left, overlapping photo bottom by ~40px with a circle arrow at its right end).

## (f) Decoration
Segmented 3-bar pager under the hero (each ~165x3px, active bar accent and filling) + 24px circle pause button at x555; circle-arrow link (30px) before "view more" text; vertical 1px rules between cards; thin multi-colour arcs over the skyline photo.

## (g) Motion
Heading characters split into spans (animated-text-char) revealing one by one, 0.6s cubic-bezier(0.165,0.84,0.44,1); header 0.5s ease-in-out show/hide on scroll; link opacity 0.5s cubic-bezier(0.075,0.82,0.165,1); circle icon fill 1s ease; hero Swiper slider (autoplay, fade, 3 slides, pager bar fills as the timer). Library: Swiper (232 hits in HTML).
