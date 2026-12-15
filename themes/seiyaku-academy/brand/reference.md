# Reference notes — Seiyaku Academy (draft; "our version" column filled at build)

Main reference: https://moneyforward.com/ (bold-colour Japanese fintech corporate top: photographic rounded hero with a big white line, then three colour-flooded product tiles). Screens: `ref/moneyforward.com-first.png`, `ref/scroll-mf-900.png`, `ref/scroll-mf-1800.png`. No secondary reference.
Rejected (not listed): freee.co.jp (already used by an earlier theme), sites that blocked automated access.

## Signature candidates
| # | Technique (shape / composition / position) | Source screen | Our version |
|---|---|---|---|
| T1 | Three colour-flooded tall tiles in one row, each: saturated header holding a cropped UI sheet that bleeds off its lower edge, small darker audience chip on top, white lower half with title, one line, outline pill | scroll-mf-900 | (build) |
| T2 | Two-column dot-bullet link lists, dot colour = track colour, under a big audience-chip + logo-style title | scroll-mf-1800 | (build) |
| T3 | Centred round outline pill with an external-arrow glyph, stacked two per card | scroll-mf-900 | (build) |

## Scroll-effect breakdown (HTML/CSS/JS read; values only)
- Library: none. One tiny IntersectionObserver script (threshold 0.2) adds `is-active` to `.fade-up-onscroll` and `.scale-in-onscroll`; CSS transitions do the rest. No scroll listeners, no parallax.
- On load: tiles scale 0.7 → 1 + fade, 0.8s, ease-in-out, delay 0.2s; text fades up 24px, 0.8s, delay 0.8s.
- On scroll: fade-up 24px / scale 0.95 → 1, 0.8s ease-in-out, fires at 20% visible, once.
- Before/after: `ref/scroll-mf-900.png` (tiles in), `ref/scroll-mf-1800.png` (service intro in).

## Hero concept
(a) A rounded photo window of one person looking up and forward, a single white headline lying across its top, two white pill links bottom-right; below it three saturated tiles. (b) "Move forward": money and life moving ahead, optimistic, personal. (c) Tiles pop in with a scale-up on load.
