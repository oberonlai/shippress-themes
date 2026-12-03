# Reference tokens (measured with getComputedStyle, 1440x900, 2026-12-04)
Main reference: https://pangrampangram.com/ (independent type foundry storefront). Secondary: https://grillitype.com/ (hairline ruled section heads, fixed top bar). Only values and descriptions are recorded; no assets, text or logos are copied.

## (a) Colour
| Role | Hex | Share of first screen / page |
|---|---|---|
| Ground | #FAFAFA | ~55% of page |
| Card tint | #EDEDED | ~20% (specimen cards, pill buttons) |
| Text / ink | #000000 | small text + banner photo darks |
| Photo field | mid-grey paper photo (~#7F8383 after a 35% dark veil) | first screen banner, 1260 x 519 |
| Accent | #FF2F00 (full-width button, "New" badge) | <3% |
| Pale accent | #C9E1FF-ish chip (Early access) | <1% |
| Dark band | #000000, r20, 1260 x 408 | one band near the foot |
Measured saturated share (S>0.45, V>0.3): first screen 0.3%, worst scrolled screen 14.7% (red banner). Secondary site first screen 2.4%.

## (b) Type
- Family: Neue Montreal (grotesque), weights 400 / 530 / 600. Secondary: a neutral grotesque, 400/500, letter-spacing -0.2px.
- Banner title: 169px / line-height 1 (first banner), 121px on the following banners, weight 600, colour #FAFAFA over the photo, centred.
- Section label: 14px / 600 (h6). Card title 17.7px / 23px / 600. Meta 14px / 400, grey. Nav 14px / 530.
- Secondary: wordmark + nav 44px/regular grey-and-black, section heads 24px / 500, hero statement 156px / 400.
- Glyph specimen "Aa": 102px, weight varies per card, black, bottom-left of each card, partly bleeding to the card foot.
- Case: sentence case everywhere; no uppercase tracking.

## (c) Spacing
- Container: 1260px inside 90px page margins (1440 viewport). Card grid 4 columns, 296px cards, gap 25px.
- Section gap: banner to head row about 100px; head row to cards 45px; stacked banners 30px apart.
- Header 55px, wordmark left at x=90, nav centred, icons right.

## (d) Radius, borders, shadow
- Cards and banners r20 (banners 20, specimen cards ~24), buttons r20 (pill), no shadow anywhere.
- Outline pill: 1px solid #000, height 32px, 12.4px text. Full-width CTA bar: 1260 x 49, r20, solid accent.
- Secondary: 1px #999 hairline rules full width, no radius, no shadow.

## (e) Imagery
IMAGERY = photo. The foundry shows type as design in use: a darkened paper/texture photograph with huge white type over it, a carousel of "in use" photographs (editorial portrait, packaging, posters), and flat tinted cards holding a black glyph. Photographs are documentary and editorial, no cut-outs; main images take the full 1260px width at about 2.4:1 (1260 x 519) or 1.74:1 (1260 x 726 with the picture moving inside). In-use slides 965 x 543 (16:9, r20) with neighbours peeking at both edges. Specimen cards ~0.73:1.
- Our translation: low-key photographs of specimen sheets, metal sorts, punches and a desk lamp; flat specimen cards use our own glyph rendering.

## (f) Decoration
- Pill status badges 23px high, r999, straddling the top edge of cards: solid accent "New", pale blue "Early access".
- Small "Aa" glyph icon top-right of multi-style collection cards.
- Header on scroll: translucent grey with backdrop blur, feathered left/right edges.
- Dot pager under the carousel (8 dots, active black). Card view / List view toggle with orange active icon.
- Secondary: 50% two-column hairline section opener ("Grilli in use" left, "All in-use ->" grey link right).

## (g) Motion
- Banner image parallax: translateY -42.8px at scrollY 0, -19.3 at 200, +4.3 at 400 (about 11.8% of scroll distance, JS driven, transform only).
- Image transition 0.6s cubic-bezier(0.33, 1, 0.68, 1); buttons 0.2s ease; staggered text delays (classes u-delay-1..5) on banner copy.
- No GSAP / ScrollTrigger / Lenis / AOS detected (custom module script). Carousel auto-advances with dot pager.
