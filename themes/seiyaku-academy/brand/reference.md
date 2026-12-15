# Reference notes — Seiyaku Academy ("our version" filled from design-spec.md)

Main reference: https://moneyforward.com/ (bold-colour Japanese fintech corporate top: photographic rounded hero with a big white line, then three colour-flooded product tiles). Screens: `ref/moneyforward.com-first.png`, `ref/scroll-mf-900.png`, `ref/scroll-mf-1800.png`. No secondary reference.
Rejected (not listed): freee.co.jp (already used by an earlier theme), sites that blocked automated access.

## Signature candidates
| # | Technique (shape / composition / position) | Source screen | Our version |
|---|---|---|---|
| T1 | Three colour-flooded tall tiles in one row, each: saturated header holding a cropped UI sheet that bleeds off its lower edge, small darker audience chip on top, white lower half with title, one line, outline pill | scroll-mf-900 | Home block 3 "Three tracks": 3 tiles r16, gap 40 px, flooded headers #0068D5 / #ED7100 / #85969E with darker chips, an editable sheet mock (discount request / order redline / approval matrix) 78 % wide cut 80 px by the header edge, white half with track title, 20 px tagline, two stacked arrow pills; sp-stagger + sp-reveal--zoom 0.8 s ease-in-out. Also For teams, Journal cards, Thanks. |
| T2 | Two-column dot-bullet link lists, dot colour = track colour, under a big audience-chip + logo-style title | scroll-mf-1800 | Home block 6 "Curriculum": per track a flooded chip, 2.5rem title, 2-sentence body, arrow pill, then two 50 % columns (Weeks 1-3 / 4-6) of module lines with 6 px dots in the track colour. Also About (people), Playbook sample, Waitlist, Contact, Article, legal index. |
| T3 | Centred round outline pill with an external-arrow glyph, stacked two per card | scroll-mf-900 | `sy-pill`: 240 x 48, fully round, 1 px #323232 (white on dark), 16 px arrow-box glyph right, hover fill 0.3 s; stacked in pairs in tiles; the only link style besides the solid "Enrol in Cohort 9" pill. Used on every page. |

## Scroll-effect breakdown (HTML/CSS/JS read; values only)
- Library: none. One tiny IntersectionObserver script (threshold 0.2) adds `is-active` to `.fade-up-onscroll` and `.scale-in-onscroll`; CSS transitions do the rest. No scroll listeners, no parallax.
- On load: tiles scale 0.7 → 1 + fade, 0.8s, ease-in-out, delay 0.2s; text fades up 24px, 0.8s, delay 0.8s.
- On scroll: fade-up 24px / scale 0.95 → 1, 0.8s ease-in-out, fires at 20% visible, once.
- Before/after: `ref/scroll-mf-900.png` (tiles in), `ref/scroll-mf-1800.png` (service intro in).

## Hero concept
(a) A rounded photo window of one person looking up and forward, a single white headline lying across its top, two white pill links bottom-right; below it three saturated tiles. (b) "Move forward": money and life moving ahead, optimistic, personal. (c) Tiles pop in with a scale-up on load.

## Our version of the hero concept
Full-bleed low-key photo (redlined order on a meeting-room wall screen, one seller in three-quarter profile looking up at it) at the reference's 2.47:1 crop; the white headline moves onto a solid #0068D5 panel (r24, the reference window radius) straddling the photo's bottom edge; the two pills become one white solid CTA + one outline arrow pill in the panel; the tile row becomes a night stats row (8 cohorts / 186 sellers / 6 weeks) with cobalt / amber / slate bars, followed by the three flooded tiles. Motion: photo parallax 8 % (the "forward" drift), tiles scale in with a stagger right after the hero. Fingerprint full-bleed/on-solid-panel/stats-row. Details: design-spec.md sections 3-4.
