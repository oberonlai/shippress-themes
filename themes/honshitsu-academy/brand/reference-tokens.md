# Reference tokens (measured with getComputedStyle, 1440x900, 2026-12-05)
Main reference: https://paypay.ne.jp/ (English page). Secondary: https://maven.com/ (course page). Screens in `ref/`.

## (a) Colour (PayPay)
| role | hex | share |
|---|---|---|
| ground | #FFFFFF / #F7F7F7 (alternating bands) | ~60% |
| text | #242323 (body 16/22.4), sub #606060 | - |
| primary field | #F24F4F (start band, 48px/80px padding, full width; title and numerals also #F24F4F) | ~12% page, 34% of the "start" screen |
| brand logo red | #FF0033 area icon only | tiny |
| CTA blue | #3895FF (button 250px min, r6) | accent |
| soft decor | #FFA5A5 dot grids, #FFC24A / #FFA31A orange and yellow rings and dots, #EF3F3F red dot | tiny |
First screen saturated share: 4.7% (hero is a blurred grey photograph); scroll screen 7500 (red step band): 34%.
Maven: ink navy #080C28 header, white page, blue #0F2BFF enroll button and 4px rule, pale lilac chip #D9DCFF.

## (b) Type
PayPay: Noto Sans JP + Hiragino stack. h1 50px/700, lh 79.5px (1.59), white on photo. h2 42px/700, lh 67px, #242323 (first h2 in red #F24F4F). h3 35px/700 #F24F4F. Card title 20px/700. Body 16px/400, lh 1.4 (22.4). Notes 11-14px #606060. No uppercase, letter-spacing normal.
Maven: serif display h1 56px/200, sans body 16/300; section titles 24px serif.

## (c) Spacing
Containers 1128px (foreword), cards grid 1080 (2x2, col gap 40px, row gap 64px), banners row 4 x 178px. Section padding: 100/0, 100/64, 180/200, 90/80, 140/270, 68/74, 72/100, 48/80 (start band), 90/0. Header 2 tiers 60px + 60px.

## (d) Radius, border, shadow
Cards r10 white on #F7F7F7, no border, no shadow; photo cards r12 top; banner cards r8 with 1px #E5E5E5 hairline on the pale one; blue button r6; app badges r8; back-to-top 50px circle 2px red outline. Header has a faint 1px bottom hairline.

## (e) Imagery
IMAGERY = photo. The key visual and the 2-up photo cards are real photographs (hand holding the phone, blurred shop ground; two 512x260 r12 photos of a barcode scan and a QR scan with white caption plates). Body step/merit pictures are flat pastel vector illustrations (apron staff, basket, shield). Photographs dominate the first two screens and the hero, so the theme follows photo. Photo ratios: hero 1440x404 (3.56:1 full width, left 50% copy, phone right), cards 1.97:1, banner cards 0.89:1 (178x200). Hero photo is softly blurred behind the copy (grey wash), foreground phone sharp.

## (f) Decoration
Pale pink dot grid triangles 85px, solid dots 12px (#EF3F3F, #FFA5A5), yellow outline ring 24px 2px, pink dot, scattered around the centred illustration; numerals "01-04" 48px/700 #F24F4F hung half above the card top edge at the left; red circle arrow 50px (SCROLL label above, 14px #F24F4F); floating back-to-top outline circle bottom-right; bottom docked grey bar with store badges.

## (g) Motion
jQuery window scroll listener. Fade-in: children of .animation--fadein get class when scroll > top - vh + 200px; keyframe opacity 0 -> 1 and translateY 50px -> 0 (13.3vw on phones), 1s ease, delay 0.2s x nth-child (0.2, 0.4, 0.6, 0.8, 1.0). Scale pop: elements .animation--scale start opacity 0, trigger at scroll > top - vh + vh/4; keyframe matrix3d scale 0 -> 1.085 overshoot -> 1, 1400ms linear, delay 0-0.2s. Float: translateY 0 -> -5px -> 0, 1s ease infinite on small icons. Hover on blue button: .3s all. No parallax, no smooth-scroll library.
