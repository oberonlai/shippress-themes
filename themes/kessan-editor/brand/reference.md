# Reference notes — Kessan Editor (ours column filled at spec)
Industry: independent annual-report editor for listed-company boards. Track personal-brand, archetype card-mosaic, hero collage / on-solid-panel / card-row.

Primary: https://www.iwanami.co.jp/ — a long-established book publisher. Why: a quiet ink-and-grain palette, serif section titles, a cover shelf with soft-shadowed covers on grey mats, and a paper-grain page ground. The nearest real-world match for an editor who sells finished printed books.
Secondary: https://www.heibonsha.co.jp/ — a publisher's catalogue home: navy rounded title bar with feed tag, left series list with coloured squares, 5-up cover grid with titles under. Used only for the title bar and the series list.

## Signature candidates (3 chosen, 1 support)
1. T1 Cover-mat card: grey square mat, portrait cover centred with soft shadow, white date tab docked on the mat's bottom-right edge, dash-prefixed orange category above a serif title, 4-up with dotted vertical dividers. (iwanami new-releases grid, ref/scroll-iwanami-900.png)
2. T2 Grain hump band: paper-grain ground band whose top corners curve ~200px so it rises out of a white page, open-book icon between two 320px hairlines above a serif title, white rounded-20 card inside. (iwanami "talk of the town" band, ref/scroll-iwanami-1800.png)
3. T3 Dome-tab pair: two half-disc tabs (active white, inactive grey) with a line icon and a heavy serif label, fused to the white sheet of dated rows below. (iwanami news/events, ref/scroll-iwanami-3600.png)
4. Support: navy title bar with a feed tag and a series list with coloured squares (heibonsha, ref/scroll-heibon-900.png).
Hero (iwanami): five-slide strip of poster banners, centred 720x400 slide with dimmed neighbours, dots + round arrows, then the "this month's new books" tab row. Ours converts it to a three-equal-column collage with a solid ink name panel and a card row of reports in hand (see stage-a.md).

## Scroll effects (reverse-engineered)
None on the reference besides Swiper slide transition (0.3s ease) and 0.2s image hover. Ours: sp-stagger on cover cards, sp-reveal--up on band cards, sp-parallax on the grain band photo.

Screenshots: ref/iwanami-first-2.png, ref/scroll-iwanami-{900,1800,2700,3600}.png, ref/heibon-first.png, ref/scroll-heibon-{900,1800}.png. Tokens: reference-tokens.md.
## Ours (finished mapping, see design-spec.md)
| Reference | Ours (home) | Ours (inner pages) |
|---|---|---|
| T1 cover-mat card + docked date tab (iwanami new releases) | hero card row: 4 report covers on 120px #E9E9E9 mats, "Print 04 Dec" tabs; problem-block draft mat | About, Services, Reports (8 cards), Languages (5 editions), Notes archive |
| T2 grain hump band, radius 200 (iwanami talk of the town) | "Reports that went to print": report+pencil icon between 320px hairlines, white radius-20 case card, band-press photo with sp-parallax 8%, sp-count figures | About, Method, Fees, Reports, Contact |
| T3 dome-tab pair (iwanami news/events) | Notes / Print calendar half-discs over a 3x2 sheet of dated notes | Notes archive, Fees (Single / Retainer), Booking |
| Support: navy title bar + series list (heibonsha) | ink #2C2A28 title bar above the fee list | Fees, Booking, Services series list |
| Hero: centred lit slide + dimmed neighbours + release shelf | three-equal-column film-grain collage, lit centre spread (sp-parallax 6%), ink name panel, card row | — |
