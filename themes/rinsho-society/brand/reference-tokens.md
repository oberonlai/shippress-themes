# Reference tokens — primary reference https://www.socra.org/ (first screen, 1440 x 900)

Measurement note: the site began answering headless requests with HTTP 403 (bot protection) after the first capture, so the computed-style pass (getComputedStyle) could not be completed. Values below are sampled from the saved first-screen capture (`ref/socra-first.png`, pixel sampling) plus what was visible; anything not measurable is marked "n/a — to be set by design-spec from the row's palette".

## (a) Colour (pixel-sampled, share of the 1440 x 900 first screen)
| Role | Hex | Share |
|---|---|---|
| Ground (hero image area did not load; white page) | #FFFFFF | 42% |
| Solid statement panel (deep ink violet) | #27194E | 20% |
| Header tier (indigo) | #403993 | 19% |
| Panel foot gradient (to violet) | #5B38A6 → #8B55F8 | ~3% |
| Accent pill (amber) | #F79B22 | 0.8% |
| Secondary strip (amber → teal → violet gradient) | #F79B22 → #48CECA → #8B55F8 | ~6% |
Saturated share is high (vivid). Ours must stay quiet: keep only the relationship (large pale ground, one deep solid panel, one small warm pill), re-coloured to mauve #6B5E78 / ink #2A2431.

## (b) Type
Sans (Montserrat-like geometric) bold 700 for the panel title (~36 px), body ~20 px / 1.4, nav 18–20 px 600. Ours: Cormorant Garamond + Nunito Sans (row), so only hierarchy is borrowed: one bold title + 3-line lede on the panel.

## (c) Spacing
Panel starts at x 173 (inset from the left edge), bleeds to the right edge, y 589–870 (≈ 31% of the viewport height), padding 45 px; header 210 px tall + 60 px second tier.

## (d) Radius / border / shadow
Pill CTA radius 999, no shadow. Membership tab radius 0 0 0 28 (rounded bottom-left only). Panel radius 0.

## (e) Imagery
IMAGERY = photo. Hero area is a large photograph region above the panel (full width, ~320 px visible in capture; not loaded in headless). Ours: film-grain photograph of a congress registration desk, 1440 x ~520, full-bleed, r0.

## (f) Decoration
Gradient foot strip under the panel (right 55% of width, 65 px tall, dark → violet → pale); amber outline-less pill with a circle-arrow glyph; corner tab top-right. Ours: tonal mauve gradient strip, one pill.

## (g) Motion
n/a (not observed). Ours: sp-reveal--up on notice rows, sp-parallax on the hero photo.
