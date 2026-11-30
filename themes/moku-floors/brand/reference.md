# Reference notes ("our counterpart" filled from design-spec.md, stage 1 spec)
Primary: http://www.woodone.co.jp/ (Woodone, wood building-materials maker; flooring, doors, stairs). Screens in `ref/`. Secondary: none (one candidate second site could not be rendered in the headless browser, so it was not used).
Imagery: photo (daylit interiors with people; low saturation).

## Structure (home, top to bottom, 1440)
1. Utility row (trade, book showroom, company, catalogue, language) + main nav row (6 links), 110 px, white.
2. Hero 734 px: left white 616 px with 44px/700 three-line headline and a 418×266 slider card + dots + round arrows; right photo 824×734 flush to the viewport edge. Beige strip begins at the foot.
3. "Timeless standard collection" product intro, outline pill "View Collection →".
4. "WOODONE Style Select" on a beige band with a huge arc top and ghost kanji: 3×2 photo tiles with centred outline label boxes.
5. Offset wide photo (to the right edge) with outline label, then a 4-column captioned product grid, more tiles.
6. Catalogue, Product line-up, Showroom (two blocks), Magazine, Ki-Mama, Drama set cases, Online store (grey band), Topics, Notice, News (long list), Movie, SNS, footer.
- Fixed bottom-right support tab all the way down.

## Signature candidates (we use T1–T3 visibly; T4 supporting)
- T1 Product-grid first screen: solid white panel (headline + sample-card slider with arrows and dots) beside a tall photo flush to the right edge.
- T2 Outline-box label tiles on a band whose top edge is a huge shallow arc.
- T3 Offset wide photo running to the viewport edge with a centred outline label, above a 4-up captioned catalogue grid.
- T4 Fixed bottom-edge tab with rounded top corners.

## Our counterpart (finished mapping; numbers in design-spec.md)
| Reference element | Our counterpart | Where |
|---|---|---|
| Header: utility row + 6-link nav, 110 px, hairline `#E5DFD0` | One top bar, 96 px: wordmark, one menu (7 links), outline pill "Book a visit", same hairline | every page |
| T1 hero: white 616 px panel, 44 px / 700 three-line statement, 418×266 slider card, Ø32 round dark arrows + dots; photo 824×734 flush right | White solid panel 640 px, H1 "Boards, compared in daylight." 4.5rem / 700, 2×2 board-sample card grid 420×260 (oak, ash, walnut, larch) with Ø32 dark arrows + 4 dots; P01 fitter kneeling with two oak planks at the side window, 800×734 flush right; cross-fade P01 ↔ P02 500 ms; `sp-parallax` 8 % | home first screen; T1 "spec head" on About, Species, Visit, Measure, Fitting, Rooms, Prices |
| Beige strip at the hero foot | 70 px `#ECE7E0` info bar: hours, address, daylight table, phone | home first screen; 56 px strip under inner spec heads |
| T2 Style Select: arc-topped beige band, ghost kanji, 3×2 tiles 333×266 with 2 px white outline label boxes 220×94 | `#ECE7E0` arc band, ghost word "Oak" (Latin, ours), 3×2 tiles P07–P12 with the same outline boxes: daylight table, sample wall, room measure, seven days in the room, fitting, oil and care | home §3; Species, Visit, Fitting, Rooms, Care, Floor Notes |
| T3 offset wide photo 1094×437 to the right edge with outline label; 4-up 255×128 grid with centred captions | P13 finished oak living room, x 346 to the right edge, label "On the floor now"; 4-up "Rooms we have laid" P14–P17 with spec lines | home §4; About, Species, Measure, Fitting, Rooms |
| "View Collection →" outline pill 380×62 | "How a visit works →" and other pills, same size | home §2, §5, §6, §8 |
| News long list | Journal dated rows with category pill | home §9; Journal |
| Fixed orange support tab, rounded top 30 px | Fixed `#7A6556` tab "Book a daylight visit" | every page ≥ 782 px |
| Motion: slick fade 500 ms, hover .2–.3 s, no scroll reveal | Same fade and hover; added `sp-reveal` (up / left) + `sp-stagger`, `sp-count`, `sp-parallax` (hero 8 %, offset photo 6 %) | home + inner |
| Colour: white, ink `#212529`, beige `#F1EADA`, store `#ECEBE7`, orange tab | white, ink `#2A2522`, band `#ECE7E0`, store `#ECEBE7`, clove brown `#7A6556` tab | all |
