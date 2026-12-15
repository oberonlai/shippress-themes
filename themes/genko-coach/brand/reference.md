# Reference
- Primary: https://www.sunmark.co.jp/ (book publisher, quiet white and pale-blue, U-shaped window holding a single book object inside a white frame sheet, vertical headline pair)
- Secondary: https://www.shinchosha.co.jp/ (tab row with filled active tab, white cards with short yellow underline labels, card row cut at the right edge, yellow top rule)
Screens: ref/sunmark-first.png, ref/shinchosha-first.png, ref/scroll-sm-900.png and ref/scroll-sm-1800.png (headless capture did not scroll; same as first screen).
See reference-tokens.md for measurements and design-spec.md for the binding values.

## Element mapping (finished theme)
| Reference element | Source | Finished-theme counterpart (Genko Coach) |
|---|---|---|
| U-shaped window (flat top, round bottom) holding one blank book | sunmark.co.jp first screen | Hero: U-window holding one bound galley (img02) inside a white sheet that straddles the diagonal seam; repeated for the coach portrait (#coach) and as U-outline step numerals (#method); every inner page head has a sheet + U-window with its own photo |
| White frame sheet, radius 0, ratio 0.68 | sunmark.co.jp | White sheet 0.68, radius 0, no shadow, on the hero band and on all inner page heads |
| Sky-gradient photo column | sunmark.co.jp | Full-bleed band gradient #F3F8FA → #E5F2F7 → #BFE2EB; left part covered by the marked-up manuscript photo (img01) cut by a diagonal |
| Vertical headline pair, gradient ink, ring full stop, crossing the window edges | sunmark.co.jp | "A draft in the drawer / is a book, waiting" + ring stop in the hero sheet (desktop); per-page pairs on inner heads; one horizontal line on mobile |
| Tagline above logo, nav with 1px #E5F2F7 hairline rows | sunmark.co.jp | Top bar with spaced tagline above the wordmark, hairline-underlined nav; hairline rows reused for the bench list, FAQ and footer |
| Colours #FFFFFF / #35454E / #F3F8FA / #E5F2F7 / #BFE2EB / #66AABB / #477682 | sunmark.co.jp | Used unchanged as theme palette; stone #5A5550 (row) for the info bar and booking band |
| Fade-in sections (opacity 1000ms ease), per-section background tint, growing line | sunmark.co.jp | sp-reveal--up 1s, stepped section grounds (static), sp-reveal--wipe line in #method; parallax added on hero and the long-table band |
| Tab row with filled black active tab | shinchosha.co.jp | Tab row Windows / Method / Notes / Book, active tab #35454E, repeated as the head of #windows, #method, #notes with the active tab walking down the page; windows, method and notes pages |
| White cards with short thick yellow underline label, serif titles, row cut at the right edge | shinchosha.co.jp | Service and story cards with 28x4 ochre (#C9A34A) label bars, Source Serif 4 titles, #windows row bleeding right with a peek; post cards on notes/category/tag |
| Yellow top rule across the site | shinchosha.co.jp | 4px ochre rule above the header on every page |
