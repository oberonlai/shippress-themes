# Reference (draft, stage 1)

Main: https://tsuguvi.com/ja/ (captures: ref/tsuguvi-first.png, ref/scroll-tsuguvi-1800.png, ref/scroll-tsuguvi-5400.png, ref/scroll-tsuguvi-7200.png)
Secondary: https://steeq.jp/ (ref/steeq-first.png, ref/scroll-steeq-1800.png)
IMAGERY: photo. Film-grain documentary photography, desaturated grey-sage, never illustration.

## What the main reference does (first screen)
A flat warm-grey stage, full bleed, with a loose spiral of dust motes. A small headline lower left, a mono eyebrow with a lime square, a fixed three-row mono counter (DAY / RECORDS / ANSWERS) bottom right, one white pill in the header. Scrolling turns the dust into a ring of photographs cut in slats and the counters climb.
Story: scattered, unusable information becomes something ordered and readable as you scroll.

## Signature candidates (not on the used list) and final mapping (Todoke Workshops)
| # | Candidate | Shape / composition / position | Final mapping (design-spec.md) |
|---|---|---|---|
| C1 | Fixed mono HUD counter | Bottom-right, 3 rows, right-aligned at gutter, 11px mono, counts up with scroll progress | **S1 adopted**: hero stats row under the H1 (HOURS 14 / COMPONENT AUDITS 312 / TEAMS 58 / NEXT COHORT 12-13 Jan 2027, mono label left, figure right, sp-count) + fixed HUD bottom-right at >=1100px (right 56, bottom 22, scroll-progress hairline); 3-cell mini stats row on every inner head |
| C2 | Slat-cut photo ring / strip | Photos made of vertical slats that straighten as they scroll in (horizontal strip of frames) | **S2 adopted**: home H2 strip of five session frames (09:00-16:30) on the #A8A9A6 stage, sizes rising to the centre (12/17/34/17/12 %), 8px gaps, permanent 1px slats, sp-reveal--wipe + stagger; strips on Programme, About, Facilitators, Stories |
| C3 | Mono eyebrow with lime square + left rail "01 Connect" list with 32px line | Left rail current item bright, others 40% | **Adopted inside S3**: lime-square mono eyebrow above every H2 site-wide; index list (01 Day one / 02 Day two / 03 Follow-up / Book) in the day band head, in-content (not a side rail) |
| C4 | Row ledger: label cell left, giant 56px row text right, full-width 1px white rules, over a dimmed photo | Used in "What it reads" | **S3 adopted**: home H3 day schedule over dimmed img-07 (sp-parallax 10 %), 3.5rem row text at x 293, rgba(255,255,255,.35) rules; same anatomy on Programme, Fees (price ledger), Cohorts, Venue, Book, Stories, Facilitators |
| C5 (secondary) | 8px-gap photo mosaic: one 915x686 tile + 451x338 stack | steeq solutions wall on paper-grain ground | **Supporting**: home H5 formats mosaic (884x663 + two 436x327, 8px gap) on #F4F4F2 grain with docked white r6 cards; Cohorts page |

## Mapping to our theme (Todoke Workshops) — final
- Key visual: the grey stage becomes a film-grain, sage-grey full-bleed photograph of the workshop table (screen-reader laptop and headphones, grey swatch fan, type specimens); the dust spiral becomes ~70 drawn specks ("last-sprint" contrast errors) that settle on load; the white lower-left headline moves below the photo (row fingerprint full-bleed/below-photo/stats-row); the counter becomes the stats row + HUD; the ring of slat photos becomes the five-frame strip; the ring dimmed behind "What it reads" becomes the day-schedule ledger.
- Colours kept from tokens: ground #E3E3DF, stage #A8A9A6, ink #17181A, white pill; lime accent #A9D44B (from #A6E22E, within 5 %); added plan sage #6A756E (booking band, photo grade) and deep #2E3631 (day overlay, footer). Reference white-on-grey text (2.36:1) replaced by ink on grey (7.5:1).
- Type: Inter Tight / Hanken Grotesk (row) + IBM Plex Mono (reference counter and eyebrow face); CJK Noto Sans TC / JP headings.
- Motion: tsuguvi scroll scrub -> sp-parallax (hero 8 %, day band 10 %); `.rise` 18px / .8s -> sp-reveal--up; slat ring -> sp-reveal--wipe + slat drop; counters -> sp-count + HUD scroll bar.
