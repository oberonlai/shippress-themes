# Reference (stage 1 research; mapping completed at stage 1 spec)

Main: https://www.takram.com/ — two-column project tile wall (large + stacked small + one flat accent tile), tight 64px headline, in-tile bottom-left captions. Tile rise 0.5s.
Secondary: https://goodpatch.com/ — vivid saturated band, huge two-tone section word, filter rail with dot, 50/50 split band with hairline and lens circle.
Screens: `ref/takram-first.png`, `ref/scroll-takram-*.png`, `ref/goodpatch-first.png`, `ref/scroll-goodpatch-*.png`. Measured values: `reference-tokens.md`.

IMAGERY: photo (low-key real photography of dashboards on dark desks, prototypes, screens, hands; device-screen crops allowed).

## Signature candidates
- T1 Asymmetric case wall: two columns, one tall tile left, stacked pair and one flat violet graphic tile right, bottom-left in-tile captions (Takram tile wall).
- T2 Two-tone giant section word (violet line over white line) beside a vertical filter rail with a dot marker (Goodpatch "Featured Work").
- T3 Two-state split band: ghosted left statement, lit right statement, 1px centre hairline and a circular lens window on the seam (Goodpatch split band).

## Colour (ours)
Night #0B0A14 55% / violet #6D28D9 20% / light violet #A78BFA tints / white text / mist #C9C5DA / coral #FF6B4A point.

## Mapping table (reference element -> built as)
Spec: `brand/design-spec.md` (binding). "Built as" = the planned block / class; the file column is completed at build.

| # | Reference element (site) | Built as (our element) | Block / class | Where | File |
|---|---|---|---|---|---|
| 1 | Large dark product-photo tile, 690 px, radius 4 (Takram) | Rounded inset card r20, glowing dashboard photo P01, sp-parallax 8 % | `ss-hero__card sp-parallax` | Home hero; mini card on 9 inner heads | patterns/hero.php, patterns/page-head.php |
| 2 | Tight 64 px grotesque statement, ls -0.04em + tagline (Takram) | h1 below the card, Hanken Grotesk 700 4.5rem, two-tone white / #A78BFA; tagline right | `ss-hero__text` | Home hero | patterns/hero.php |
| 3 | Wall evidence (Takram) | Stats row: 38 / 26 / 9 / 12 wk, hairline cells, sp-count | `ss-stats` | Home hero foot; Ledgerly case | patterns/hero.php, patterns/case-stats.php |
| 4 | Flush two-column tile wall, 12 px gap, 339 / 690 tiles, in-tile bottom-left captions, fade + rise 0.5 s (Takram) | 4-col flush grid, gap 12, 8 tiles, captions inside tiles, sp-stagger + sp-reveal--up .5 s cubic-bezier(.6,0,.2,1.05) | `ss-wall sp-stagger` | Home §3; Work; Ledgerly, About, Process mini walls; Journal tiles | patterns/case-wall.php |
| 5 | Flat cobalt tile with white arc cut-out (Takram) | Flat violet #6D28D9 tile with night arc cut-out and "38" | `ss-tile--flat` | Home wall; mini walls; close band (scaled arc) | patterns/case-wall.php, patterns/close.php |
| 6 | Giant two-tone "Featured / Work" + vertical filter rail with dot (Goodpatch) | "Shipped / results" violet / night, clamp(5rem,12vw,11.875rem); rail with 6 px dot and counts; result rows | `ss-giant`, `ss-rail` | Home §4; Work, Engagements, People, Questions, Release notes, Journal heads | patterns/results.php, patterns/giant-head.php |
| 7 | Blue split band: ghost left, lit right, 1 px seam, 436 px ringed lens (Goodpatch) | Violet split band, ghost .34 / lit right-aligned, seam, 400 px lens with 3 rings (P09, sp-parallax 10 %), 3 phase cells | `ss-split`, `ss-lens sp-parallax` | Home §5; Process, Engagements, About, Ledgerly, Start a brief | patterns/split-band.php |
| 8 | White pill "Contact" in header + header hairline (Goodpatch) | White pill "Start a brief" in a 64 px overlay header with 1 px hairline | header template part | Every page | parts/header.html |
| 9 | Pill chips 22 px, 13 px / 700 (Goodpatch) | 24 px violet-tint chips in result rows and labels | `ss-chip` | Home §4, §5; Work | patterns/results.php |
| 10 | Coral heart accent (Goodpatch) | One 6 px coral #FF6B4A status dot | `ss-dot--coral` | Home hero stats cell 4 | patterns/hero.php |
| 11 | Brand-blue saturated field (Goodpatch) | Full-bleed violet close band with night arc and one white pill | `ss-close` | Home §8; end of single posts | patterns/close.php |
