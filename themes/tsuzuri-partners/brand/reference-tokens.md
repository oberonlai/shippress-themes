# Reference tokens — main reference https://rckt.jp/ (measured with getComputedStyle at 1440 x 900; values only, no assets copied)

## (a) Colour
| Role | Hex | Share of first screen / page |
|---|---|---|
| Ground (pale grey paper) | #F0F0F0 | ~58% first screen, ~58% every screen |
| Primary ink / night navy | #010223 | ~11% first screen, ~32% on the "Media" screen |
| Accent sunflower | #F5BD1F | ~19% first screen, ~35% on the "DX" screen |
| White (cards, memo sheet) | #FFFFFF | ~10% |
| Body text | #333333 | headline text is the ink navy |
| Link/arrow chip | sunflower disc with ink arrow (on navy) / ink disc with white arrow (on sunflower) | small |
First-screen saturated pixels (S>0.5, V>0.4): 25.9% (limit for us: 55%). Rule: saturated colour only in tilted slabs and tags, never a full-bleed flood; pale ground stays the majority.

## (b) Type
- Latin display: Work Sans 600, 56px / lh 78px (1.4) on section words (Media, Promotion, DX, News, UseCase); no letter-spacing. Sentence case.
- JP headline: a mincho face 400, 40px, lh 56px, letter-spacing 4px, ink navy (hero memo card). Our equivalent: sans (Hanken Grotesk / Noto Sans) per font_direction.
- Body / card text: gothic 16px, lh 25.6px (1.6), weight 400, letter-spacing 0.8px (JP); list titles weight 900 16px.
- Nav: 16px / 400, eight text links, no pills; one solid navy "ask us" tag is the only emphasised control.
- Decorative cursive: italic high-contrast serif in sunflower, rotated about -20 deg along a slab edge ("Re:mind", "Retail Digital Transformation"); caps-free.

## (c) Spacing
- Container: wide, free-form composition; text blocks 430-660 px wide, page gutters 76-80 px.
- Section rhythm: one big tilted slab per screen (≈ 900 px tall steps), 240-480 px of ground between slabs; footer slab 400 px.
- News block: title left (80 px), ledger right, rows 90 px pitch.

## (d) Corners, borders, shadow
- Radius 0 on every slab and card (paper, not UI); 1 px #333 outline sheets offset 8-14 px behind main sheets and as "UseCase" frames with an empty tab square above the thumbnail.
- Dashed 1 px rules between news rows (dash 4 / gap 3, #333 at ~60%).
- Shadow: none (flat). Depth comes from rotation (-8 deg to +9 deg) and duplicate outline sheets.

## (e) Imagery
- **IMAGERY: illustration.** Hero memo has no picture; the three service slabs carry flat vector illustrations: thin ink outlines (1-2 px), flat fills in navy / sunflower / white, tiny people and objects (storefront, delivery van, phone mock, laptop) on a pale ground, no gradients, no shading, generous white space. Two-colour plus white palette per slab (navy slab: white+yellow figures; yellow slab: ink figures). Aspect ≈ 1.19:1 (630 x 529) and 1.14:1 (262 x 231) inside slabs; placed at the right 45-55% of a slab, text left.
- Case thumbnails: 4:3 white frames with 1 px outline, empty tab square above (UseCase).
- Slabs are rotated panels (transform rotate), 0 radius, overlapping; ghost white sheet peeks under.

## (f) Decoration
- Punched eyelet: 12-14 px white circle with 1 px ink ring at the top-left (hero memo) or top-right (slabs).
- Ruled lines inside the memo (1 px #333 at 40%, 40 px pitch).
- Hand-drawn ellipse highlight (sunflower, 3 px) around one hero word; scribble arrow (thin curl) pointing to the "ask us" tag; small spark ticks beside "News".
- "ask us" tag: navy, 220 x 70 px, bottom-right fixed to the viewport corner, white eyelet dot top-left, sunflower curly stroke, white 600 label.
- Footer: sunflower slanted slab (-4 deg) with ink logo, link columns; tilted 1 px outlined address sheet overlapping its right edge.

## (g) Motion
- One-shot reveal: IntersectionObserver adds `appear` then `appear-active`; fade + short settle, observed transition 0.5 s `cubic-bezier(0.4, 0.4, 0, 1)`; elements unobserved after first intersect; lazy-load rootMargin 200%.
- Hover: 0.3 s `cubic-bezier(0.4, 0.4, 0, 1)` on arrow chips, links, tag.
- No scroll-linked parallax, no GSAP / Lenis (Studio runtime, Vue). Page scrolls natively 1:1.
