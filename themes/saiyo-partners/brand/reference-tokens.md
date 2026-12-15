# Reference tokens (measured with getComputedStyle, 1440x900; values only, no assets copied)
Main: https://careers.proni.co.jp/  Secondary: https://branding-career.co.jp/lp/recruit

## (a) Colour (main)
- Primary signal red ~#E41E1E (ENTRY pill, arrow discs, wordmark), floating accent disc #FD3131. Area on first screen <1% (red is a small, sharp accent on a photo).
- Ground: white #FFFFFF and pale grey #F6F6F6 (alternating bands, ~70%). Ink #1A1A1A (text, ~8%). Tan label #9F7356 (Latin sub-labels). Pastel blue #9BB0D3 (circle behind portraits).
- Secondary site: pale grey #E4E3E1 ground, charcoal #262626 / #1F1F1F (ENTRY block, text), red particle grain (#E8504F family) up to ~6% saturated pixels in motion states.
- Ours: vermilion #E23C2F as the one signal colour, charcoal #1D1D1F, white. Target ratios: white/pale 52%, charcoal 26%, vermilion 16%, soft grey 6%.

## (b) Type (main)
- JP body: Noto Sans JP 16px / 28.8px (1.8), weight 500, letter-spacing 1.6px (0.1em), #1A1A1A. Headings Noto Sans JP 700: H2 24px/36-43px ls 1.2-1.6px; section title 40px/50px 700.
- Latin labels: Schibsted Grotesk 14px 600, normal spacing, tan #9F7356, uppercase.
- Secondary: helvetica-neue-lt-pro / YakuHanJPs, nav 15px caps, hero headline heavy italic-slanted, red-textured fill.
- Ours: Hanken Grotesk (display) + Albert Sans (body); CJK Noto Sans TC / JP. Body lh 1.8 EN, 1.85 CJK.

## (c) Spacing
- Header 80px tall with 1px hairline under; wordmark block 180px wide with vertical hairline divider. Section padding-top 100px+, content column 1120px (x160-1280), text column starts at 50% (x731) in the story block. Card row gap 70px.

## (d) Radius, border, shadow
- Pills radius 50px (nav) / 40px (80px-high link pill, white on grey); cards radius 16px white, no shadow; outline role-tag pill 1px ink, radius 16; no gradients except bottom scrim on photo cards.

## (e) Imagery - IMAGERY: photo
- Documentary photography of employees: hero 100vw x 900 (profile portrait, sky background, soft high-key); culture row = 3 abutting 480x~560 tiles (4:5-ish) with bottom dark scrim and in-image title + hairline + white circle arrow; interview cards 634x315 white r16 with portrait photo on the right half, pale-blue quarter disc behind it, card cut by the viewport edge (horizontal scroll row).
- Secondary: no photos; particle canvas of grey/red grain.

## (f) Decoration
- Floating Ø96 red disc half off-screen left (z above cards, drifts); two black handwritten hashtag tags on white boxes 237x48 at hero bottom-left; diagonal white wedge edge between sections (rise ~120px over 1440); bottom notice bar 80px (date, outline chip, text, white arrow disc 32px); arrow discs Ø32 red with white arrow.
- Secondary: left 126px pale rail with caps nav 15px, charcoal ENTRY block 126x150 with arrow ↗ and slanted italic sub-line, 4 dot pager, "SKIP" link.

## (g) Motion
- Main: GSAP + ScrollTrigger (webpack vendors bundle) start "top bottom" for reveals, tweens .32s / .5s / 1s, ease "none" for scrubbed parts; one IntersectionObserver (threshold 0). Hero catch lines fade in with a hand-drawn feel.
- Secondary: canvas particle field scrubbed by ScrollTrigger (pinned sections), CSS cubic-bezier(0.25,1,0.5,1), durations .15-.4s on UI.
