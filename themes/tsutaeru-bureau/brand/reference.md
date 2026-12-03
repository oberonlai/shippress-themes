# Reference: plan-b.co.jp ("Ours" column = finished mapping, see design-spec.md)
Digital marketing company site: saturated studio-photo hero in two halves, black section band, white service cards with solid red "+" bars, a grey tile wall and a white news panel. Single primary accent on grey / white / black.

## Signature techniques (candidates)
| # | Reference technique | Ours |
|---|---|---|
| T1 | Grey ground wall of white service cards: photo on top, text, then a full-width solid red bar with a "+" and a caps label | Home #service: three white cards 453 wide on stone `#E9E8E6`, 20 px gaps, 1.39:1 photo flush, solid `#D21C22` bar 45 px inset 20 ("+ CAMPAIGN BOARDS" etc.); home #proof tile wall: 690 x 320 dimmed case tiles with caps titles and red "+ Read the case" buttons, one ink tile, one half tile, one empty stone cell. Inner: Ninety days, Work, Fees, Studio, Notes |
| T2 | Three-line, 0.2em tracked bold caps headline stacked beside a short rule and a one-line tagline, then a solid rectangular button with "+" | Home hero: "GOT A / BRIEF / READY?" Manrope 800, .18em, white on a vermilion panel (36 %) beside three photo columns, 50 x 3 rule, tagline, white "+ Send a brief" rectangle; CTA band "ONE / BRIEF / IS ENOUGH." Inner heads: Studio, Ninety days, Send a brief, Brief Letter |
| T3 | Fixed-height white news panel with an outlined scroll bar, solid accent date chips and 1 px rows | Home #log "Brief log": 690 white panel, list 420 px with outlined pill scrollbar, red 142 x 24 chips, grey dates, 1 px rows, 6 entries. Inner: Notes archive, Send a brief (what happens next), Brief Letter (past letters), Thanks, Studio (people) |
| T4 (support) | Full-bleed black section opener: caps title, 30 x 2 rule, small sub-label | Ink `#111111` openers: home SERVICE, PROOF, FEES; the hero's ninety-day timeline band sits where the reference's black band peeks at the fold; every inner page opens with one |

## Key visual
Ours: three abutting tall high-key photographs (campaign board, red-pen page proof, machined part with spec sheet) drifting at different parallax speeds, beside a vermilion question panel, with an ink ninety-day timeline at the foot (product-grid / beside-photo / timeline).

Reference: Hero is two abutting studio portraits (surprised faces, make-up props) on a pink backdrop with a stacked tracked headline asking a question over the seam, rule, tagline and one red button. Story: a playful "got the best plan?" prompt that sells marketing as surprise and delight. Motion: the two halves ease in from opposite vertical directions.

## Colours
Ours: accent `#D21C22` (reference +3 % L), hover `#E23C28`, ink `#111111`, stone `#E9E8E6`, white, meta `#6F6E6B`.

Reference: Accent `#C8161D` (hover `#E60012`), ink `#111`, ground `#EEE`, white, black band `#000`, meta `#999`.

## Scroll effects seen
Ours: `sp-parallax` on the three hero columns (6 / 10 / 8 %) and the floor band (10 %), `sp-stagger` + `sp-reveal--up` on cards and tiles, `sp-count` on the ninety-day figures; button and photo-hover timings copied from the reference.

Reference: Hero halves entering (1 s, cubic-bezier(.8,0,.24,1), opposite translateY 6 %), header bar sliding in after the hero, card photo zoom on hover (0.6 s), button colour change. No scroll reveals on the body sections.

## Screens
`ref/planb-first.png`, `ref/scroll-planb-900.png`, `ref/scroll-planb-1800.png`, `ref/scroll-planb-2700.png`.
