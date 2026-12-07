# Reference tokens (draft, stage 1) — measured with headless Chromium at 1440x900

Primary: https://hellon.com/ (service-design / AI transformation consultancy; HubSpot CMS, jQuery only, no scroll library; reveal uses a CSS transition-delay stagger set by a small script).
Note: measurements taken with web fonts blocked (fallback sans); sizes, weights and spacing are the site's own.

## (a) Colour
| Role | Hex | Area |
|---|---|---|
| Ground | #000000 | ~100% of every band after the hero |
| Text | #E5E5E5 (headings/lede), #D1D1D1 (body) | text |
| Hero | low-key documentary still, dimmed by a dark scrim | 100% first screen, ~1% saturated pixels |
| Accent | a 5 px multicolour gradient stripe (pink to yellow to green to blue) | <1% |
| Frame | 1 px mid-grey hairline (~#333) | card frames |
| Pop block | one coral-orange (#DB7A5A) illustration tile inside a frame | ~5% of that band |
Our translation: ground #0B0A10, violet #5B21E6 as stripe + CTA + one solid card, ice #BFE6FF for the stripe's end and micro-labels, text #ECEAF5.

## (b) Type
- Sans (DM Sans). H1 82px / 98.4px, weight 700, UPPERCASE, normal tracking, #E5E5E5.
- H2 lede 32px / 41.6px, weight 300. Section H1/H2 51px / 56px weight 400.
- Body 21px / 28.9px weight 300, #D1D1D1. Nav 21px weight 700. Buttons 21px caps weight 400.
- Eyebrow: ~13px caps, letter-spacing ~.25em, light grey.
Our translation: Inter Tight (display 700 caps for the H1, 300 for ledes) + Outfit (labels, buttons), CJK Noto Sans TC/JP.

## (c) Spacing
- Container: x 65 to 1375 (1310 px wide at 1440), side padding 65 px; section gaps ~160 px.
- Framed panels: two columns 654 px image | text starting x 784; panel padding 64.
- Triptych: three columns 393 px, gap 66 px.

## (d) Radius / border / shadow
- Radius 0 on frames; 1 px hairline frame; no shadows. Link = caps text + 24 px outline circle with arrow.

## (e) Imagery — IMAGERY: photo
Documentary / portrait photography, low-key, dimmed, full-bleed in the hero (1440x900, no radius, no mask); in bands, flat colour illustration tiles flush left in framed panels (654x310). Logo wall of 21 grey marks (not reproduced).

## (f) Decoration
- 5 px gradient stripe 1310 wide drawn BETWEEN the two lines of the H1 (class "gradient-line"), so the headline is split by the stripe.
- Tracked caps eyebrows above panel titles; hairline frames; underlined "READ CASE" links; outline circle arrow.

## (g) Motion
- Hero: headline lines settle in; body blocks fade up with an index-based transition-delay (base + index x increment, ~0.1 s). Hero media slow video/still, no parallax. No pinning.
