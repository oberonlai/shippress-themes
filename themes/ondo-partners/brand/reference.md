# Reference notes — Ondo Partners

Main: https://www.jri.co.jp/ — Secondary: https://www.e-konzal.co.jp/
Screenshots: `ref/jri-first.png`, `ref/scroll-jri-{900,1800,2700,3600,5000}.png`, `ref/ekonzal-first.png`, `ref/scroll-ekonzal-{900,1800,2700,3600}.png`. Measurements: `reference-tokens.md`.

## What was observed
- JRI first screen: a 106px two-row header, then a 500px split. Left half pale grey with a small category label, a 24px two-line title, two lines of text and one blue rectangular button. Right half: a slide of printed covers over a blue field of ghost vertical keywords; slides move sideways, dots and a pause disc sit at the foot. A blue "Notice" cell plus pale strip sits right under the split. Then centred hairline Latin section words with a small sub-label, five flush tall photo columns with centred white caps, white cards with a blue title, a 1px blue rule and pipe-separated sub-links.
- E-Konzal: team photograph full bleed, a deep navy panel inset 120px each side lapping its foot (huge wordmark left, 2px gold vertical rule, text right), then a news list under a giant outlined word, a centred work slider, and a drifting strip of member portraits. A fixed vertical double hairline at the right edge carries a caption bubble.

## Signature candidates (shape, composition, position)
1. Report-cover strip over ghost keyword columns (JRI hero): framed cover cards on a pale slate field with vertical ghost words, sliding sideways, dots and pause disc.
2. Pipe-linked service cards (JRI feature cards): white card, photo top, centred blue title over a 1px rule, text, then a footer of pipe-separated links.
3. Outlined giant section word + ledger rows (E-Konzal NEWS / MEMBER): 120px outline word with a tiny label above, rows with date, category chip and a 1px rule.
4. Inset navy statement panel with a gold vertical rule (E-Konzal) — supporting only.

## Our counterpart (finished theme; details in `design-spec.md`)
| Reference technique | Source | Ondo Partners counterpart | Where |
|---|---|---|---|
| Report-cover strip over ghost keyword columns, dots + pause disc, 1000ms sideways slide | JRI first screen (`ref/jri-first.png`) | T1: pale #F2F4F6 text half + solid slate #3E4A56 field with ghost caps words (FINANCED EMISSIONS, SCOPE 3, 2030, PATHWAY, DISCLOSURE, AGM) and a strip of four framed photos of printed transition-plan pages on a walnut table (0.78, 4px white mat), next frame peeking, 4 dots + 30px pause disc, slide every 6s in 1000ms | Home hero; static "cover head" (one frame + two ghost words) on every inner page |
| Pipe-linked feature cards (photo top, centred blue title, 1px blue rule, pipe-separated links) | JRI feature cards (`ref/scroll-jri-3600.png`) | T2: white r0 cards on the pale band, 2.4:1 photo, centred steel #2F6A94 Newsreader title, 1px steel rule, nowrap price, pipe link row | Home services (2 cards); Services (6), Cases (3), Approach (2), About (2), Journal list |
| Giant outlined section word + dated rows with pill chips and 1px navy rules | E-Konzal NEWS (`ref/scroll-ekonzal-900.png`) | T3: Newsreader 7.5rem outlined word (2px slate stroke) + 73px rows with slate chips and 1px slate rules; ledger total closed by a 2px gold rule | Home LEDGER (financed emissions) and NOTES; Ledger, Fees, People, Cases, About, Commission, Contact, archives |
| Notice label cell on a pale strip (JRI) + inset navy panel with a 2px gold vertical rule (E-Konzal) | `ref/jri-first.png`, `ref/scroll-ekonzal-900.png` | T4 (support): ink #232B33 stats panel lapping the hero foot, steel label cell "Our book, 2026", 2px gold rule, figures 41 / 9 / 118 / 23; same panel shape for the home commission block | Home hero foot, home commission panel |
| Hairline Latin section words with a small sub-label | JRI BUSINESS / NEWS | Newsreader 200 caps 2.5rem centred word + 0.875rem sub-label | Home intro, services, weeks |
| Colour relation: white + pale grey + one mid blue for links/labels; navy panel + gold rule | tok(a) | white / #F2F4F6 / slate #3E4A56 (row hex) / steel #2F6A94 / ink #232B33 / gold #B98E3F | Site-wide |
| Motion: horizontal cover slide; background drift / fade | tok(g) | hero strip slider (theme JS, no scroll listener); `sp-parallax` on the AGM photo band (10 %, mobile 6 %) and hero ghost layer (6 %); `sp-reveal--up` + `sp-stagger` on rows and cards; `sp-count` on stats | Home + inner pages |

Photographs, copy, names and logos are our own; no reference image, cover, text or logo is reused.
