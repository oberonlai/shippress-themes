# Reference tokens — Gogoro (https://www.gogoro.com/), measured with getComputedStyle at 1440x900

Screens: `ref/gogoro-first.png`, `ref/scroll-gogoro-{900,1800,2700,3600,4500}.png`.

## (a) Colour
| Role | Hex | Area / use |
|---|---|---|
| Ink / dark ground | #121215 (footer), #20202C (coverage band), #000 hero stage | ~35% of page |
| Text on light | #323237 | body |
| White | #FFFFFF | headline on photo, page ground ~35% |
| Action blue | #0074FF | pill button (r20), caps text links |
| Link cyan | #28C3FF | nav links on dark |
| Banner red | ~#E5352F gradient to #C23030 | JEGO banner field, ~100% of that screen |
| Banner green-cyan | #22D9DB to #3DF07B diagonal gradient with #1F4FE0 corner | Network banner field |
First-screen saturated share (hero photo with green LED slots): ~25–30%; the banner screens go to 70–100%. One saturated field per screen, white type on it, ink around it.

## (b) Type
Graphik (system fallback PingFang TC / Noto Sans TC), sans only.
- Hero h2: 144px / 158px (1.1), weight 500, tracking normal, white, mixed case ("Swap&Go")
- Banner title: ~44px weight 600; strapline 18–22px weight 400; h3 36px/43px weight 600
- Body 18px normal; small p 13px / 17px, tracking 0.26px
- Links/CTA: 14–18px, weight 500–600, UPPERCASE, trailing chevron ›

## (c) Spacing
Container 1140 inside 1440 (x 150–1290); section padding 96px 48px (news), 120px 30px (feature), 0 for full-bleed banners; banner heights 900–980px (full viewport); hero 900px.

## (d) Shape
Buttons r20 pill (blue #0074FF, white 14px/600); inputs r pill white; no card shadows on banners; product object sits free on the colour field.

## (e) Imagery — IMAGERY: photo
Hero is a real film still/video of a hand pulling a battery from a wall of rounded slots (low-key, cool grey-blue, green LED glow). Banners are studio product renders on flat gradient fields. Full-bleed 1440x~620 hero photo, no radius, no mask; product images centred ~560 wide, ratio ~0.8, no radius, overlapped by oversized white wordmark letters (JE-GO) that pass behind the object.

## (f) Decoration
No lines or dots; chevron after caps links; sticky dark nav 60px high; a white 50px notice strip under nav ("Gogoro is now publicly traded" + blue caps link).

## (g) Motion
No GSAP/ScrollTrigger/AOS/Lenis/jQuery/Swiper loaded (Vue SPA, plain CSS). Nav items colour transition 0.3s ease. Hero is a muted looping mp4. Banner section is 1900px tall = two stacked 900–980px full-viewport banners with scroll-linked layering (word behind object). Only keyframe found: modal-fade-in.
