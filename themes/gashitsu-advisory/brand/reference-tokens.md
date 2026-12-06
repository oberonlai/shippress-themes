# Reference tokens (measured with getComputedStyle, 1440x900, headless Chrome, 2026-12-07)

Primary reference: https://22art.jp/ (corporate site of a small publisher; used as structure/gesture reference only).
Secondary reference: https://tokyoatlas.jp/ (international art exhibition site; used for dated event cards, outline tag chips, two-tier masthead).

## (a) Colour
| role | hex | share of full page | notes |
|---|---|---|---|
| ground | #FFFFFF | ~70 % | whole page, header, rows |
| ink (text, 1-3 px borders, outline boxes, one dark band) | #000000 | ~22 % | one full-bleed black band 1384 px tall (16 % of page) |
| accent | #CC0022 | ~2 % | logo, bullet dots, arrows, news chip, back-to-top disc |
| pale panel | #F2EACD (cream ellipse) | ~2 % | one ellipse behind the three circles |
| news chip | #FF9595 | <1 % | pill |
Our mapping: ground #FBFBF8, ink #161912, moss #5C6754 replaces the crimson accent (dots, arrows, chips, one filled CTA), pale moss #E3E7DC replaces the cream ellipse and band; one dark moss-ink band `#20251D`. First-screen saturated share: reference ~2 % (photo is desaturated, only logo red); ours target <= 8 %, limit min(30 %, reference).

## (b) Type
- Display JP serif: Noto Serif JP 600 (hero 90 px / lh 99 px / ls -6.3 px = -0.07em; section word 115.2 px lh 132 px 600; h3 46.08 px 700 lh 64.5; row titles 34 px 700 ls 1.36).
- Latin display: Geist 500 (vertical hero word 170 px lh 170 ls 5.1, writing-mode vertical-rl; section EN word 115.2 px lh 109; small EN subtitles 12 px ls 1.2 uppercase).
- Body/UI: Noto Sans JP 400 16 px lh 28.8 ls 0.64 (0.04em); nav 15 px 500; chip 12 px; news 13 px lh 23.4.
- Eyebrow: Geist 34 px 500 + bracketed JP sub 23.04 px 700 serif.
Our mapping: Newsreader (display, 600 at hero 5.5-6rem, ls -0.03em, not -0.07em), Source Sans 3 body 1rem / 1.75; CJK fallback Noto Serif TC/JP for headings.

## (c) Spacing
- Header 70 px, white, bottom rule 3 px ink; nav items are 1 px outlined rectangles 15 px/500, padding 4px 8px, gap 8, last item solid black.
- Content column max 1440, inner 1218 (x 157-1375) after a 90 px left rail; sections margin-bottom clamp(60px, 7vw, 120px); section padding-top 40-140 px.
- Hero: 1440 x 713, window photo 510 x 570 at x 906, y 97 (right), satellite photos 114x100 at (635,125) and 175x130 at (775,503); headline 90 px two lines starting x 220 and x 292 (second line indented 72 px); news strip y 693-780.
- Rows: 226 px pitch, hairline top rule 1 px, label column 487 px, text column starts at x 645.

## (d) Radius / border / shadow
- Radius 0 everywhere except pills (999 px) and three 420 px circles + one ellipse. Borders 1 px ink on images (.bdrImg, .curtainImg), 1 px outline on nav and statement boxes, 3 px rule at header foot and rail. No shadows.

## (e) Imagery
IMAGERY: photo. Documentary colour photographs, slightly soft and desaturated: reading glasses on paper, a hand holding a notebook, a pen over printed pages with a blurred keyboard; plus one comic-style illustration inside the dark band (secondary, not main). Main images: hero window 510x570 (0.89:1, r0, 1 px ink border), satellites 1.14:1 and 1.35:1, wide 16:9 band image 780x~560 (r0). Photos overlap the headline's last letters (headline over photo edge). Position: window right 35 % of width, satellites at 44 % and 54 % of width.

## (f) Decoration
- 1 px outline statement boxes holding each headline line, second box offset left (head02Bdr); 3 outline circles 420 px diameter with 1 px ink, overlapping by 20 px, linked by right-angle 1 px connector from an ellipse; red dot (8 px) before eyebrow labels; EN subtitle 12 px under JP title; outline pill with arrow 40 px tall; black full-width CTA bar with red arrow disc 34 px.
- Vertical caps word 170 px at left; a fixed left rail 90 px with 3 px right rule carrying a looping vertical sentence (skipped in our theme: sidebar prohibited).

## (g) Motion
- Smooth scroll Lenis 1.2 s, ease 1-2^(-10t). GSAP ScrollTrigger scrub for parallax (yPercent -15 -> 15, top bottom -> bottom top), scroll-scale (scale .5 -> 1, top bottom -> bottom 80 %), horizontal drift.
- Curtain image reveal: IntersectionObserver threshold 0, rootMargin 0 0 -10% 0; ink curtain scaleY 1 -> 0 (origin top) 0.8 s cubic-bezier(0.16,1,0.3,1) delay 0.2 s; image scale 1.1 -> 1 1.2 s same ease delay 0.3 s.
- Text lines fade in with blur(4px) -> 0 and scale; marquee 100 s linear infinite, translateX 0 -> -50 %; vertical sentence loop 30 s linear.
