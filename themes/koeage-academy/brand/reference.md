# Reference (counterparts filled from design-spec.md)
- Main: https://www.toastmasters.org/ (public-speaking education; diagonal-split hero, speaker at lectern). Screenshots: ref/tm-first.png, ref/scroll-tm-900.png, -1800.png, -2700.png
- Secondary: https://progate.com/ (course landing; pale ground + one mint field). Screenshots: ref/pg-first.png, ref/scroll-pg-*.png
- Tokens: reference-tokens.md. IMAGERY: photo.
| Signature | Reference | Our counterpart |
|---|---|---|
| T1 | Steep diagonal clip of a lectern photo on the right half, copy on pale solid left | Home hero: K1 (founder at a small oak lectern with a clicker, peers' shoulders foreground) at right 50%, same `polygon(28% 0,100% 0,100% 100%,0 100%)`, r 0, `sp-parallax` 8%; H1 "Speak like / you ship." + bold-led lead + maroon `#772432` r3 CTA on solid `#E6EFEB` panel at x 155; "Run-through 03 / 12" tab on the diagonal. Inner heads: same split at 360 px on all 12 inner pages |
| T2 | Dark info bar docked under hero with outline buttons | `ka-arc-rail`: `#2E3532` band 120 px flush under the hero, bold line + chevron link, 12 ticks W1-W12 with three phase spans, two white 1 px outline buttons r 0 ("Studio hours", "Cohorts & fees"). Compact 64 px rail under 7 inner heads (About, Program, Method, Fees, Talks, Studio, Apply) |
| T3 | Progate mint field carrying a framed product mock | `ka-method`: flat `#C9E2D8` field, white 1000 px deck frame with title bar + three dots, scroll-snap row of 4 slides (Draft / Rehearse / Record / Review, M1-M4) with the next slide peeking, 01-04 pager, `sp-count` figures 12 / 8 / 2 / 40. Also on Program (3 phase slides), Method, Fees (price card frame) |
Scroll: none in reference (header compaction only). Ours: `sp-parallax` (hero K1 8%, room band R1 10%), `sp-stagger` + `sp-reveal--up` (600 ms, 16 px), `sp-count` (1.2 s). Supporting: chevron dividers 40x22, centred 38 px H2, tm-style price card (dark header/footer bands) in home cohort block and Fees.
