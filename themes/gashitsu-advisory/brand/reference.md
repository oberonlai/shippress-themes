# Reference notes: Gashitsu Advisory ("our version" column filled from design-spec.md)

Primary: https://22art.jp/ (S5-Style collection, category Art). Secondary: https://tokyoatlas.jp/.
Screens: `ref/22art-first.png`, `ref/scroll-22art-1800.png`, `ref/scroll-22art-2700.png`, `ref/scroll-22art-3600.png`, `ref/scroll-22art-curtain-before.png`, `ref/scroll-22art-curtain-after.png`, `ref/scroll-22art-6300.png`, `ref/tokyoatlas-first.png`, `ref/scroll-atlas-1800.png`. Measured values: `reference-tokens.md`.

## What the reference does
- First screen: white page, 3 px black header rule, outlined rectangular nav, a giant vertical Latin word at the left edge, a huge two-line serif headline whose second line is indented and runs over the edge of a tall documentary photo, two small satellite photos at different heights, and a one-line news strip docked under the hero with a pill chip and a counter.
- Story: "something trusted over something sold" in the first screen; the photos are paper, glasses, hands, a pen (people reading and writing), not product.
- Body: giant serif section word, boxed stepped statement, three overlapping outline circles, ruled service rows with a dot label and an outline pill link, one black band, a black full-width CTA bar.

## Signature candidates (adopted)
| # | Reference gesture | Our version (design-spec.md) |
|---|---|---|
| T1 | Window + satellites: tall photo window, two small photos overlapping at different heights, two-line stepped serif headline, vertical Latin word | Home H1: centred 16:9 framed photo (meeting room, large canvas, corridor beyond; 1px ink border, r0, ~58% width, parallax 6%) with two satellites 150x128 / 204x150 overlapping its right-high and left-low edges; vertical "GASHITSU" Source Sans 3 8rem in the left gutter; headline "Art that lives / where people work." under the frame, line 2 indented; docked info bar of four services with chip, "1 / 4" ticker and outline pill. Inner heads: 21:9 frame + one satellite + page info row (spec §1, §3). |
| T2 | Boxed stepped lines: every line of a statement in its own 1 px outline box, the second box offset, overlapping corner | Home H2 problem statement (ink boxes) and H4 worked-case pull line (white boxes on the ink band); Newsreader 46px 600, 1px currentColor, shared border, fit-content; About, Services, Method, Collections, Fees, Request openers (spec §1 T2). |
| T3 | Ink curtain unveil: black cover wipes up off a framed photo while the image eases from 1.1 to 1 | `gs-curtain` + `sp-reveal--wipe`: ink ground behind every framed photo below the first screen (home H2, H5 cards, H6; inner body photos); image settles 1.1 to 1; paired with hairline ruled rows (moss dot, 34px title, caps EN subtitle, outline pills) on home H3, Services, Method, People (spec §1 T3, §9). |
| T4 (support) | Ruled rows with dot label, EN subtitle, outline pill; dated event cards with outline tag chips (secondary) | Ruled rows folded into T3; Tokyo Atlas dated cards = home H5 and Walkthroughs page: three open walkthroughs (Jan 14, Jan 28, Feb 11, 2027) on pale moss wells, outline tags radius 2px, "All walkthroughs" outline button. |

## Not adopted
Left fixed rail with looping sentence (sidebar prohibited), ghost-word marquee band (used in earlier themes), Lenis smooth scroll (not allowed).

## Colour and type mapping (finished)
| Reference | Ours |
|---|---|
| ground #FFFFFF | #FBFBF8 |
| ink #000000 (text, borders, black band, CTA bar) | #0C0E0A |
| crimson #CC0022 (dots, arrows, chip, disc) | moss #5C6754 (plan palette Koke; red avoided after the previous theme) |
| cream #F2EACD panel | pale moss #E3E7DC |
| chip #FF9595 + 1 px ink | #BFC7B4 + 1 px ink |
| Noto Serif JP 600 headings / Geist 500 Latin word / Noto Sans JP body | Newsreader 600 / Source Sans 3 600 / Source Sans 3 400; CJK headings Noto Serif TC / JP |
