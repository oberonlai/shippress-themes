# Reference notes: Sakiyomi Partners

Stage 1 research and spec (2026-12-07). The "Our version" column follows `design-spec.md` (sections 1-3).

## Sources
- Main: https://jp.ub-speeda.com/ (business-intelligence SaaS home; vivid red on neutral, one repeated download CTA, a long proof page).
- Secondary: https://satori.marketing/ (marketing automation; logo strip under the hero, three scenario cards with slash-flanked captions).
- Screens in `ref/`: `speeda-first.png`, `scroll-speeda-900.png` (before), `scroll-speeda-after.png` (after a 1500px wheel), `scroll-speeda-1800.png`, `-2700.png`, `-5400.png`, `satori-first.png`, `scroll-satori-900.png`.
- Numbers: `reference-tokens.md`.

## Signature techniques borrowed
| # | Technique | Where in the source | Our version (as built) |
|---|---|---|---|
| T1 | Gradient-rim frame: a white rounded panel with a 6px pale-to-vivid gradient ring holding the main picture | Speeda hero and every feature panel | `sk-frame`: radius 24, 6px ring #FF9AAE → #FFB3A1 → #FFC9A6, inner photo r18, no shadow; hero photo (img-01, the account wall), the 880px comparison panel, three case windows, the request photo; inner page heads (About, Method, Cases, Fees, Request, Contact, Newsletter) |
| T2 | Red bar + key phrase: a 24 x 4px red bar above each heading, one phrase of the heading set in the accent, a two-digit tag | Speeda section titles and lists | `sk-bar` 28 x 6px vermilion with slanted end above every H2/H3; one `sk-key` phrase per heading in #D63A2F (#FF6A5C on charcoal); slanted Manrope tags 01-05; red check lists; on every page |
| T3 | Proof block: one sentence with a big accent numeral, centred over a borderless 6 x 2 logo grid | Speeda hero foot | `sk-proof` hero foot (row logo-row): "41 account maps since 2019" with a 3.5rem vermilion numeral over a borderless 6 x 2 grid of 12 typeset fictional wordmarks; repeated on About, Cases head, Thanks |
| Support | Twin header pills (pale tint + solid accent) repeating one request label; fixed bottom bar on small screens | Speeda header and bottom bar | Sticky 80px split header with pale #FCE9E6 "See a sample map" + solid #D63A2F "Request an account map" pills; no extra fixed bar (the sticky header carries the one CTA); SATORI slash-flanked captions over the three offer cards |

## Layout facts
- Hero: copy left, framed picture centre, form right in the source. Ours: split-photo-left, text beside the photo, logo row footer (design-plan composition).
- Header: logo left, 6 links, two pills right, 80px.
- Long page, single repeated CTA, anchor menu.

## Palette
Source relationships: neutral ground (#F5F5F5 and white), ink #191919, one vivid red #E60F3D used small. Ours: vermilion #D63A2F, charcoal #1D1F22, white, with a pale tint #FCE9E6. See `stage-a.md` in the run folder for the ratios.

## Our version, by area
- Hero: split-photo-left / beside-photo / logo-row. Left 46% #F5F5F5 with the account-wall photo in the gradient-rim frame (parallax 8%); right 54% charcoal #1D1F22 with four underlined market chips, h1 "Name the next sixty accounts." with a one-time vermilion highlight sweep (0.7s, delay 0.7s, cubic-bezier(.43,.05,.17,1)), one vermilion pill; proof block at the foot.
- Palette: Speeda neutrals kept (#F5F5F5, #FFFFFF, #191919, #CBCBCB, #E5E5E5); accent hue moved from #E60F3D to the row vermilion #D63A2F with the same roles; charcoal #1D1F22 for the copy panel and the request band.
- Long page: why, three offers, framed comparison panel, three framed cases, session agenda, parallax wall band, fee table, FAQ, request band with form. One CTA label everywhere.
- Motion: sp-parallax (hero 8%, wall band 10%), sp-reveal--up + sp-stagger (offers, agenda, case text), sp-reveal--wipe (panel photo); hovers 0.3s cubic-bezier(.26,.06,0,1).
