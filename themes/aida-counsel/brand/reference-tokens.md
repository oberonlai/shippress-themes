# Reference tokens (measured with getComputedStyle, 1440x900, 2026-12-09)
Primary: https://www.details.co.jp/ (brand-strategy firm, dark editorial). Secondary: https://ekkyoinc.jp/ (case library grid only).
Screens: ref/details-first.png, details-900.png, details-1800.png, details-3000.png, ekkyo-first.png, ekkyo-900.png, ekkyo-1800.png (+ *-tokens.json).

## (a) Colour
| role | hex | area |
|---|---|---|
| ground | #1E1E1E (rgb 30,30,30) | ~62% (body, bands) |
| first-screen field | #0A0A0A near-black + grain highlights #9A9A9A | hero |
| text / headline | #A0A0A0 (rgb 160,160,160); hover-lighter | all type |
| caption card | #1C1C1C on photo, 1px hairline #333 | ~6% |
| alert (form only) | #C82323 | <1% |
Mono; no saturated colour at all (first-screen saturated share ~0%). Secondary (ekkyo) ground #FFFFFF, text #424242.

## (b) Type
- Display Latin: Optima-like humanist flared caps (optima-nova-lt-pro, serif fallback). H1 stack ~140px caps weight 300, lines tight (lh ~1.0), small connector words ("IS", "A") at ~45% of the caps size on the same line.
- "Projects" section word: ~72px light mixed case, with a tiny CJK label (18px / 700 / ls 1.8px, Mincho) at right of the same hairline band.
- Card H3: 24px / 400 / lh 24px, caps, ls normal. Card body: Mincho 15px / lh 30px / ls .75px. Category micro-line 11px.
- Nav: Mincho 14px, ls 2.8px, centred; wordmark left 16px caps ls .8px; "Contact + [+] box" right.
- Body default 16px, ls .8px.

## (c) Spacing
Container: full width, 18px page margin (photo bands inset 18px both sides), header 70px with 1px bottom hairline. Section head band: 137px tall, hairline above and below, title x=80. Intro row: 75px above/below. Photo panel height ~700px (1404 x 700). Two-up tiles: 701 x 701 abutting with a 2px gap.

## (d) Radius / border / shadow
Radius 0 on photos; caption card r4, 1px hairline divider between its head and body; no shadow. Hairlines 1px #333 full width.

## (e) Imagery — IMAGERY = photo
Low-key, desaturated or dark-toned studio/product photographs (kitchen with grey stone wall, chrome product, dark shelf). Full-bleed hero is a monochrome grain/noise field. Photos 2:1 wide panel (1404x700) or 1:1 tiles. Captions are docked cards at the bottom-right of each photo, 290x305 (tiles) / 290x~270, text head (micro category + caps name) over 1px rule over 3-line Mincho body + thin long arrow at lower right. Secondary: grid of 3 uneven-width tiles (525 / 525 / 246 / 525 / 246 / 525), r14, caption BELOW (title 16px/700 grey #424242, client line 14px #9A9A9A), 40px row gap.

## (f) Decoration
1px hairlines across the full width between bands; tiny right-aligned category stack (11px, 5 lines, 15px pitch) opposite the intro sentence; "+" 14px square toggle by Contact; no dots, no gradients; film-grain noise on hero.

## (g) Motion
Text lines slide up out of a mask: translateY(100%) -> 0, 1.2s var(--ease-out-expo) (~cubic-bezier(.16,1,.3,1)), per-line stagger via --_index * --_column-interval + --_base-delay. Images/cards: opacity .4s linear + transform 1.6s ease-out-expo with on-screen offset (translateY ~var(--_on-screen-offset-y)). Hero: noise visual resolves while the H1 letters rise. Nav hover scale with ease-out-expo. No GSAP/jQuery animation; module script + CSS transitions toggled by IntersectionObserver-style data attributes.
