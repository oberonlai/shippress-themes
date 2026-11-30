# Reference tokens (measured with getComputedStyle, 1440x900, 2026-12-01)

Primary: https://ans-skin.com/ (online dermatology clinic, photographic). Secondary: https://machino-kousen-saitama.com/ (specialist phototherapy clinic, illustrated hero, photographic body).
Only values and descriptions are recorded; no assets, copy or logos are copied.

## (a) Colour (area share, first screen / whole page)
ANS: ground #FCFAFA (~55%), warm photo tones (~35%), text #0D0D0D, grey #676767, accent #FF4E00 (top strip 1440x39 + pill outlines + giant section words, ~5% of first screen, ~3% of page), band #EBE5DB (Why section), panel #F7F5F2, deep taupe-brown case band (~6% of page).
Machino: paper ground #F2F1E6 with grain (~60%), ink green #34483A text, mid green #44834B headings and pills, light #FBFAF3, footer gradient from #3B7552 to #55805A (full-width, ~12% of page).
Ours (translating relationships, never the hues): main Aonibi green-grey #5A6A64 (hairlines, giant words, pills, one deep band), base #F8FAF9, mist band #E3EAE6, ink #1F2A26, soft grey #6B7672, one tiny warm signal #C9703F (<1% - dots and a single underline only). First-screen saturated share target <= 4%.

## (b) Type
ANS: Neue Haas style grotesque for Latin display (Nhg, 133px / 115.7px line / weight 500 on the hero line; section words ~9rem, weight 500, accent colour), Japanese body in a standard gothic 14px / 1.5; H3 lead 28px weight 700 / lh 1.56; plan titles 22.5px 700; labels 11.5px, tracking normal; buttons 16px, pill r22.
Machino: rounded old-style Japanese face for everything, h1 32.9px, h2 30px tracking .17em, h3 16.4px tracking .14em in mid green; body 16.4px; generous tracking and line height 2.2.
Ours: Figtree light 300 for display (4.5-6rem), Figtree 600 for leads, Nunito Sans 400 for body 1rem / 1.75; labels 0.75rem tracking .12em uppercase.

## (c) Spacing
ANS: header 119px (39px strip + 80px bar), hero 100vh split in two 720px panels, section padding 60-100px 0, content column 1026px starting x=207, card gap 24px, footer padding 96px 85px.
Machino: content column 960-1000px, row gap 60px, two-column text/photo with photo 478px wide, text from x=772.
Ours: container 1200px, section padding 96-120px, row gap 64px.

## (d) Radius, border, shadow
ANS: photos 0 or 8-10px, cards r10 with 1px accent top rule, pills r22 with 1px accent border, 1px full-width hairlines, no shadows. Machino: photo frame 4px dark wood border with 12px soft shadow, footer sheet bottom corners ~80px, pills r999 with gradient fill.
Ours: photos r4-8, frame 2px #E9EEEB + 24px soft shadow rgba(31,42,38,.12), pills r999 outline 1px #5A6A64, footer sheet bottom radius 72px.

## (e) Imagery
IMAGERY = photo. ANS: high-key studio photographs, soft window light, pale warm backdrops, shallow depth of field, portraits and still lifes; ratios 1:1 (823x823), 2:1 (823x411), tall 0.99:1 (948x956) hero panels each 720x(900-119); no masks; placement: edge-bleeding on the left, inset right, never cut out. Machino: the hero is a watercolour-and-paper-collage illustration, but the body uses documentary clinic photographs (3:2, r0) paired with text; we follow ANS (photo).

## (f) Decoration
ANS: 1px accent hairline under header and under section titles, three thin ring roundels (127px) holding figures, small numerals 01/02/03 above leads, outline pills with an external-link arrow, orange announcement strip. Machino: vertical text lines flanking the hero frame, white vertical case tag on the frame (28x70), tilted neighbouring framed prints cropped by the viewport edges, check-box list at the left, fixed round reserve disc, hours grid card with a dark header row and circle marks.

## (g) Motion
ANS (GSAP 3.11 + ScrollTrigger): hero tagline from y 110% to -5%, 1.2s power4.out (cubic-bezier .165,.84,.44,1); blocks from opacity 0, y 100px, 1.2s power4.out at default trigger (top 80%); section title scrubbed (scrub .5); body class toggled at section top so page ground colour transitions 1.2s cubic-bezier(.325,0,.1,1); header campaign bar background .6s. Machino: Lenis smooth scroll, Barba page transitions, slick sliders; no per-element reveals found.
