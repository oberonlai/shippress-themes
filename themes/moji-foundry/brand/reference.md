# Reference (our-version column filled in from design-spec.md)
Reference: https://pangrampangram.com/
Secondary: https://grillitype.com/
IMAGERY: photo

## Screens
`ref/pp-first.png`, `ref/scroll-pp-900.png`, `-1800`, `-2700`, `-3600`, `-5400`; `ref/gr-first.png`, `ref/scroll-gr-*.png`.

## Signature candidates
| # | Reference technique | Where seen | Our version |
|---|---|---|---|
| T1 | Specimen cards: tall pale r20 cards, name + meta top-left, giant glyph bottom-left, status pill straddling the top-right edge, full-width bar button under the grid | pp `scroll-pp-1800.png`, `-2700.png` | Home §2 "Newest typefaces": 8 cards 4×2 (296, 0.73:1, r24, #E6E8E9), name + 2 meta top-left, 6.375rem "Aa" on the foot in theme fonts, New (#E8501E) / Early access (#CFDAE3) pills at top −11 px, 1260×49 r20 accent bar. Inner: Typefaces (14), Moji Sans 2.0 widths, Licensing licence cards (price on the foot), Trial fonts, Newsletter |
| T2 | Stacked rounded photo banners with a giant two-weight title and pill pair, the picture drifting inside the frame | pp first screen, `scroll-pp-5400.png` | Home §3: banner A 1260×519 (P02) + banner B 1260×726 (P03), r20, 30 px apart, veil, two-weight 7.5rem name bottom-left (house rule: no giant centred text), tagline, pill pair; sp-parallax 11 %. Inner heads 1260×420 r20 parallax 8 %: About, Moji Sans 2.0, Custom type, Trial fonts, Contact |
| T3 | Head row with count + Card view / List view switch + outline pill, over a 50% two-column hairline opener | pp `scroll-pp-1800.png`, gr `scroll-gr-3600.png` | Head row "Newest typefaces · Showing 8 of 14 families · Card view / List view · All typefaces" (home §2, Typefaces, In use, Journal, Support); 1 px #B9BEC2 50/50 openers with #8A9095 "→" links on every section (home §4–§8, all inner pages) |

## Colour relationship
Quiet ground #FAFAFA, tint cards #EDEDED, black ink, one saturated accent used only on badges and one bar (<3%). Ours: ground #F3F4F4, tint #E6E8E9, ink #1B1E21, graphite #454A4F (plan lead: numbers, footer), hairline #B9BEC2, accent #E8501E ≤ 2 % (one bar, New pills), pale #CFDAE3 ≤ 1 %. First screen ≤ 3 % saturated.

## Scroll effects (see stage-a.md)
Banner parallax (JS, 12%), 0.6s ease-out-cubic image transition, staggered copy delays, frosted header, carousel pager. No library.
Ours: sp-parallax (hero 10 %, banners 11 %, inner heads 8 %), sp-stagger + sp-reveal--up (banner copy, cards, hairline rows), sp-count (stats), static frosted sticky header, 0.2 s / 0.6 s cubic-bezier(.33,1,.68,1) CSS transitions; in-use strip as CSS scroll-snap with 4 anchor dots.
