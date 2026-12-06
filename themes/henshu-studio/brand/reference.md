# Reference research — Henshu Studio ("our counterpart" column filled with the stage 1 design spec)

## Sites
- Primary: https://ndc.co.jp/en/ — design studio reel: full-viewport documentary photograph per project, right-hand year rail with moving pill, white caption bottom-left.
- Secondary: https://magculture.com/ — magazine shop and consultancy: ruled four-cell cover shelf, red caps links, mono vertical captions.
Raw measurements: reference-tokens.md. Screenshots: ref/ (ndc-first, scroll-ndc-stage2, scroll-ndc-stage4, mag-first, scroll-mag-*).

## Signature candidates
| # | Candidate | Source | Our counterpart |
|---|---|---|---|
| C1 | Year/issue rail: 1px line dashed above and solid below with an outlined pill that slides down as you scroll, pill text = issue number | NDC right rail | Site-wide fixed issue rail (101px #FCFCFC column at ≥1200px, line dashed above / solid below an outlined 999px pill reading the folio "p. 01…p. 09", moved by a CSS scroll timeline); starts in the home hero, continues on every inner page (design-spec §1 T1) |
| C2 | Ruled cover shelf: four cells sharing 1px dusty rules, cover centred, title + price/issue below, red caps link with chevron | MagCulture "We love…" | Home H4 "On the shelf this season": #262626 band, four cells sharing 1px dusty rules, unbranded printed issues photographed flat (img-03…06) with paper shadow, name + issue line, red caps link with chevron; continued on Titles, Work, Services, Fees, People (§1 T2) |
| C3 | Caption-on-stage: oversized serif caption bottom-left of a photograph, hairline logo mark, ghost word drifting | NDC stage | Case-essay stages (home H3/H5/H8, H7 press band; Work, Process, Services, About, Commission): white Fraunces caption bottom-left on the photo, 190px ghost word at 20% white, square #FCFCFC board overlapping the top corner with title / brief / format / since (§1 T3) |
| C4 | Mono vertical micro-captions on tile edges | MagCulture first screen | Not used (vertical mono captions would clash with CJK and the 390px no-vertical-text rule) |
Chosen: C1 + C2 + C3 (hero keeps split-photo-right on a solid panel). Key visual: NDC "one project per screen on a line" → the issue read page by page: flat-plan wall + steel table with signatures (img-01) beside the issue title on the slate panel, logo row of titles designed, folio pill on the rail. Full spec: brand/design-spec.md.

## Scroll effects
See stage-a.md table (NDC snap + indicator, no library; MagCulture none).
