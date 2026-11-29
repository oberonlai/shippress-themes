# Reference (the "our version" column is filled from design-spec.md)

Primary reference: https://www.jisha.or.jp/ (a national workplace-safety training association home page). Secondary: none; one reference was enough and the ones tried had no relation to a training yard.

Screenshots (in `ref/`): `jisha-first.png` (first screen), `scroll-jisha-header-before.png` / `scroll-jisha-header-after.png` (header collapse), `scroll-jisha-news.png` (tabbed news list), `scroll-jisha-search.png` (green search band), `scroll-jisha-foot.png` (footer).

## What the reference does
| # | Reference element | Our version (filled later) |
|---|---|---|
| 1 | Illustrated hero window: people in hard hats inside heart / clover shaped plates, safety cross emblem in the middle, neighbour slides cut at the edges | Illustrated yard window (left 58 % of split hero): instructor + trainee + forklift on four-lobed mint plates, next scene sliver cut at the edge, 3-scene CSS cross-fade 5000/500 (spec S1, KV 1-2) |
| 2 | Two-tier header: utility links + outline pills, then a full-width green nav bar; segmented "Standard | Large" text-size switch | Two-tier header: chevron utility links, outline pill, solid 'Book a place' pill, CSS-only 'Standard | Large' switch; full-width sticky pine nav bar (spec S2) |
| 3 | Yellow notice bar directly under the hero, flat r8 | Straw #EBD775 next-intake bar, 1100 x 72, r8, three start dates, under the hero and on 4 inner pages (spec S3) |
| 4 | Centred two-span section titles (local title over small uppercase Latin label) | Centred two-span titles: 2rem/500 local title over 0.875rem/600 uppercase pine label, mb 32 |
| 5 | Pickup card slider on a pale green band with square dots and a pause control | Courses pickup row on pale sage band: 4 white r6 cards, 2:1 illustrations, circle chevrons, 15 px square dots |
| 6 | News list: tab bar, dated rows, pastel category chips | Tab-look notices/stories list with pastel r2 chips + story card |
| 7 | Inset green search band with three white cards, line icons and circle chevrons | Not used (similar banded-card shapes already in used-refs) |
| 8 | Pale gradient footer with small link row | Footer gradient 135deg #DCE6D8 40 % -> #EEF3E6 100 %, small link row, newsletter row |

## Palette (reference -> ours)
Reference green `#00873C` becomes a muted pine near `#556656`; the yellow notice `#FFE76B` becomes a softer straw; illustration orange and mint are kept as small accents only. First-screen saturated share must stay <= 12 %.

## Scroll effects found
None beyond the slick autoplay slider, the collapsing header and jQuery smooth anchor scroll (see reference-tokens.md section g). Our scroll effects come from sp-scroll.
