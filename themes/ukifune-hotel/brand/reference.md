# Reference notes
Main reference: https://www.claska.com/ (S5-Style category: hotel / design lodging; quiet photographs of rooms and objects). No secondary reference (one site is enough; the first screen is a masthead + tile grid).
Reference screenshots: `ref/claska-first.png`, `ref/scroll-claska-a.png`, `-b.png`, `-c.png`, `-hover.png`. Tokens: `reference-tokens.md`. Binding spec: `design-spec.md`.

## Palette (reference -> ours, as fixed in design-spec.md §5)
| Role | Reference | Ours (theme.json slug) |
|---|---|---|
| Ground | #FFFFFF | #FFFFFF `base` |
| Ink | #000000 | #0D0F11 `ink` (+5 % L, cool cast) |
| Secondary | #666666 | #666666 `grey`; row colour #5C6B78 `slate` (blue-slate) for timeline, numerals, River Letter band |
| Pale panel | #EFEFEF | #EFEFEF `pale` (chips, day-ledger band, flat tile, T3 cover) |
| Accent | one yellow sticker (1.8 %) | lamp amber #C98B3E `amber`, < 0.5 % (sticker on tile 1, 06:00 tick) |
Saturated share of the first screen: reference 1.8 %; ours target <= 8 % (hard cap 15 %).

## Signatures and their counterpart in the finished theme
| # | Reference technique | Counterpart in Ukifune Hotel (design-spec.md) | Home block | Inner pages |
|---|---|---|---|---|
| 1 | Heavy-rule masthead: centred wordmark, 3 px ink rule above spaced caps nav, 1 px rule below, one-line news strip with grey italic date, #EFEFEF chip and vertical double chevron | Own hull-line wordmark centred, 3 px #0D0F11 rule, 7 caps items, 1 px rule; `uk-strip` "Tonight · QUIET HOURS" line cross-fading through 3 lines (5 s hold, 800 ms fade), double chevron | Masthead + strip (y 0-212) | Masthead on every page; strip line under the page head on six pages (T1 list in spec) |
| 2 | Label-on-photograph tile grid: 3 across, 300 x 240 (5:4), 30 px gaps, centred caps label straight on the photo, one 2 x 2 mosaic tile, one flat tile, hover dim to .76 over 1 s, yellow sticker on tile 1 | "The boats" grid: HERON, REEDLING, LANTERN, THE GALLEY, 2 x 2 mosaic (P06-P09), flat #EFEFEF tile; white Fraunces caps labels, no scrim; amber Ø80 sticker rotated -15deg on tile 1; hover .76 / 1 s | Home §3 | About, The Boats, Galley, Getting Here tile rows |
| 3 | Pale-cover rise reveal (`.blackline`) + slow page fade-in (0.8 s) | `sp-reveal--up` + `sp-reveal--wipe` with a #EFEFEF cover on every h2; page fade 0.8 s after .2 s (theme CSS, off in reduced motion / sp-static) | Every h2 from §2 on (never the hero) | Every inner page h2 |

## Key visual counterpart
| Reference first screen | Ukifune Hotel first screen |
|---|---|
| Black-and-white masthead over a quiet grid of airy room / people photographs ("a calm house shown by looking") | Same masthead, then one full-bleed low-key dawn photograph P01 (guest stepping from the wet pontoon onto the cabin deck, kettle glow in the window, far bank dark), `sp-parallax` 8 % / 5 % mobile |
| Labels printed on photographs, no headline over images | Title "Sleep on the river." below the photo (plan: below-photo), eyebrow + lede at right |
| One yellow sticker as the only colour | 16:00-11:00 hairline timeline at the hero foot (plan: timeline) with the 06:00 tick in lamp amber as the only colour |
| Page fade 0.8 s, news strip paging, 1 s hover dim | Page fade 0.8 s, strip cross-fade, slow parallax drift; hover dim on the tiles below |

All photographs, copy, the wordmark and the sticker text are our own; no CLASKA images, text, logos or brand names are reused.
