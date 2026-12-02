# Reference tokens — main: https://keisosha.co.jp/ (measured 1440x900, Chromium getComputedStyle + pixel samples)

## (a) Colour
| Role | Hex | Area |
|---|---|---|
| Paper (page ground) | #FDFDF7 | ~45% |
| Ink / black bands | #000000 | ~35% |
| Pale chip / panel | #F2F0E7 | ~8% |
| Accent green (pattern band) | #347758 | ~4% |
| Accent violet (photo only) | #7D57B3 | <2% |
Text on paper #000, on ink #FFF / #FDFDF7. First-screen saturated share measured at 8.4% (photo content only).
Secondary (https://coalition.co.jp/): ground #E7E4DD, ink #272727 / #292929, hairline field #CBC8C2, one slate-teal #42718C stroke.

## (b) Type
Latin: neue-haas-grotesk-display (Helvetica-like grotesque), weight 400. CJK display: Kozuka / Hiragino Mincho. Hero H2 140px/126px (0.9), secondary H3 90px/90px, section label 40px, nav 20px uppercase, body 16px letter-spacing 0.04em, line-height ~1.6. Large light display, tight leading, no bold.

## (c) Spacing
Page gutter 60px; header 56px tall, fixed; section padding about 150px top/bottom; label row to headline 70px; two-column text split at 42% / 58% in the message band.

## (d) Radius / border / shadow
Radius 0 everywhere; contact button 1px solid outline, 130x40, corner-arrow glyph at right; no shadows. Label chips: padding 5px (pale) and 9px 10px (ink), 58px tall.

## (e) Imagery — IMAGERY: photo
Documentary photograph (a speaker with a handheld microphone and laptop, listeners' shoulders blurred in the foreground), slightly desaturated, grain-like dither. Full-bleed in the reference; ratio 1.6:1. A second hero frame is a child-scribble collage (not used by us).

## (f) Decoration
Sawtooth edge: row of right triangles 150px wide x about 150px tall, flat colour, between the black band and the paper (and photo and black). Two-tone bilingual label: pale chip with local-script word + ink chip with Latin caps, 20px gap, 40px type. Pattern band of green/black triangles 100px tall. Split header: 4 links left, logotype centred, 3 links + outlined box right.

## (g) Motion
GSAP + ScrollTrigger + Lenis smooth scroll. Headline masks: y 130 to 0, expo.out 1.2s; fades 0.8s power2.out; band hand-off expo.inOut 1.2s. Sawtooth bands slide up over the previous section while scrolling.
