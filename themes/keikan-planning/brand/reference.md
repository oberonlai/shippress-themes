# Reference (draft, stage 1): Nikken Sekkei
Primary reference: https://www.nikken.co.jp/en/ (design plan reference; not used by any earlier theme).
No secondary site: the plan's reference already covers a quiet architecture and planning practice; one deeply measured site was preferred.
Screenshots: `ref/nikken-first.png`, `ref/nikken-scroll1..4.png`. Tokens: `reference-tokens.md`.

## What we borrow
1. The 3-cell hairline strip directly under the photograph (date | label | headline), turned into our booking bar.
2. Micro-label system: caps category, 24px accent hairline after it, 1px vertical divider, date.
3. One tall flat-colour feature card beside a hairline-boxed pale grid.
4. Calm slate-grey photography, white header, almost no saturated colour.
5. Header that hides on scroll down and returns on scroll up.

## Our mapping (final mapping; binding detail in design-spec.md)
| Reference element | Our counterpart | Where |
|---|---|---|
| 3-cell hairline news strip under the hero | T1 booking strip: 01 Site read / 02 The note / 03 Request (CTA cell), 96px, 3 x 408px, vertical hairlines | Home hero footer; About, Note, Fees, Request, Newsletter page headers |
| Caps label + 24px accent hairline + "|" date divider | T2 label: 12px caps ls .1em + 24px #62B0E2 hairline + number/date in #777777 | Above every H2 on every page; post/case/note cards |
| Tall flat accent card beside hairline-boxed pale grid (419 x 612) | T3: 420 x 610 #6E6878 card (photo P04, white pill chip) + 2x2 boxed white cells with thumbnails on #F5F5F5 | Home "What the note contains"; Note page; About habits; Field notes archive; Newsletter past topics |
| Full-bleed veiled photo of colleagues round a city model, slow still cycle, dots + pause | Split hero (binding split-photo-right): two planners tracing a street frontage / holding the survey photo; P01 to P02 cross-fade, dots + CSS pause | Home first screen |
| Calm slate photography, white header, ink #111111, #F5F5F5, sky accent | Same neutrals; sky only on hairlines/dots; #6E6878 wisteria grey on card, CTA and footer | Site-wide |
| Header hides on scroll down | Not built (needs scroll listener); sticky white 72px header | Site-wide |
| H2 row with round outline chevron link right | Same, 40px outline circle | Home sections 3, 6; inner pages |
| 3:2 case photos bleeding off the edge | Right-bleed scroll-snap row of three case notes (P11-P13) | Home "Three sites, read" |
| 64px half-disc back-to-top | Same, #6E6878 at 55% | Site-wide footer |
| Opacity transitions 0.4s cubic-bezier(0.165,0.84,0.44,1) | sp-reveal--up / sp-stagger at 0.4s on that curve; sp-parallax on the street band (P05, --sp-par 10%/6%) | Home sections 2-10; inner T3 grids |
