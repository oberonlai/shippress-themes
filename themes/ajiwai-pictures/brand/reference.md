# Reference (draft, stage 1 research)

Primary: https://dancyu.jp/ (food magazine; Swiper-driven key-visual with the image slider and the overview-text slider as two separate tracks; black / white / one red accent).
Secondary: https://www.secondary.com/ (editorial serif + sans pairing, smooth-scroll, quiet white ground).

IMAGERY: photo (film-grain, real photography, as in design-plan).

## Measured (HTML/CSS fetched 2026-12-08)
- dancyu css: accent #CC0700 (9 uses), ink #000 / #262626, ground #FFF; transitions 0.3-0.5 s, easing cubic-bezier(.23,1,.32,1); Swiper slides for key visual (7 slides), overview text is a parallel swiper (`block__key-visual-overview` vs `block__key-visual-image`); font-size base 15 px, 1.5-1.8 rem section text.
- secondary: fonts the secondary reference-Serif-Text / the secondary reference-Sans; SmoothScroll.js, site header module; white ground.
- Screenshots: headless capture was blank or hung on both sites in this run (ads/lazy load); no ref PNGs saved. Stage 2 must not cite ref PNGs.

## Our translation (finished mapping; see design-spec.md)
| Reference trait | Ours | Where built |
|---|---|---|
| Image track and caption track are separate (dancyu key visual), caption long | T1 two-track key visual: plate img-01 in an ink film-rebate (notches, frame code "14A > PLATE 01") left 50%, red label + H1 + ~60-word Fraunces caption + red CTA + "01 / 12" counter right; ink info bar below | Home H0 hero (`aj-hero`, `aj-rebate`, `aj-infobar`); T1 heads on About, Lookbooks, Kitchen day, Rates, Contact, Newsletter, posts; closing rebate "PLATE 12" in home H7 |
| Swiper image track moving independently of the text track | `sp-parallax` on the rebate image (--sp-par 8%, mobile 6%) beside a still caption track; window band parallax 10% | Home H0, H3; Kitchen day band |
| Red numerals / red category words in ruled lists (dancyu lists) + the secondary reference contents index | T2 red-numeral index rows: call sheet, lookbook index, colophon credits, price ledger, note rows | Home H2, H4, H5, H6, H8; About, Lookbooks, Kitchen day, Rates, Contact, Newsletter, Notes |
| the secondary reference narrow reading column + large photo with a one-line sans caption | T3 plate-and-caption spreads: 640px column, 880px photo or abutting two-photo spread, red "Plate NN" caption | Home H1, H3, H4; About, Lookbooks, Kitchen day, posts |
| Black / white + one red (#CC0700) | White #FFFFFF ground, ink #2C2A28, red #CC0700 kept unchanged at <3% | theme.json palette; all pages |
| Radius 0, 1px ink borders, no shadows | r0 everywhere, 1px ink list tops, 1px rules, no shadows | all blocks and forms |
| Transitions .3-.5s cubic-bezier(.23,1,.32,1) | hovers .3s and reveals .8s on the same curve | style.css, sp-scroll variables |
