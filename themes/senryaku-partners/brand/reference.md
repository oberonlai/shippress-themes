# Reference notes — Senryaku Partners ("Our version (finished)" filled from design-spec.md)

Reference: https://www.rakuten.co.jp/ — see `reference-tokens.md`; screenshots `ref/rakuten-first.png`, `ref/scroll-rakuten-900.png`, `-1800`, `-2700`.
IMAGERY: photo (product photographs; high-key documentary photos for us).

## Palette (relationship kept, hue adapted)
| Role | Reference | Ours | Share | Our version (finished) |
|---|---|---|---|---|
| Ground | #FFFFFF | #FFFFFF / #F6F6F4 panels | 55–60% | #FFFFFF page; #F6F6F4 inset panels (r8, inset 40px) for the sprint and fees blocks, footer |
| Brand | crimson #BF0000 | vermilion #E34234 (deep #B8281C for text on white) | 20–30% first screen (vivid, cap 55%) | #E34234 hero field + seam wedges; #D63A2C buttons (white text 4.6:1); #B8281C numerals/eyebrows; first screen target 18–28% |
| Ink | #333 | #14141A | 10–15% | #14141A headings, hairlines, close slab; body #333333 |
| Accent | yellow #FFF100 | sun #FFD60A, chips only | <2% | #FFD60A deliverable chips + pill ring only; Rakuten's large yellow ground becomes the #F6F6F4 panel |

## Signature candidates (final choice in design-spec.md §1: T1, T2, T3 + support T4)
1. Diagonal seam where the firm name changes colour (ink to vermilion) at the cut, over a category-map photo and a workshop photo (reference: three-column banner with a centred headline between two product walls).
2. Perforated coupon-stub cards: side notches, dashed tear line, big numeral + small unit (reference: coupon tiles in the sale row; price figures with small unit).
3. Query-bar CTA: one long white bar, ink hairline, flush vermilion square button; the one repeated CTA (reference: search field + crimson square button).
4. (support) Round arrow discs half outside the card rail; fixed bottom-left pill chip.

## Scroll effects seen on reference
Sliders with arrow discs and dots (jQuery), fixed floating pill, sticky sidebar. No reveal or parallax. We map to sp-reveal/sp-stagger/sp-count/sp-parallax (see stage-a.md).

## Section map (reference to ours)
Header stack (promo / utility / search) to our slim header with anchor menu; banner to diagonal hero; coupon row to booking bar and ticket stubs; ranking rows to sprint-day rows; brand logos row to client-type marquee (text only); recommendation rows to case snapshots.

## Our version (finished)
| Reference element | Our version (finished) | Where |
|---|---|---|
| Three-column sale banner: product wall · centred heavy headline · product wall | T1 colour-change seam: map wall img-01 · white band with "Senryaku Partners" 7rem crossing the seam (ink → white) · vermilion field with workshop photo img-02; three parallel ~14° diagonals | home hero; seam head on every inner page |
| Coupon tiles with big numeral + small unit | T2 perforated stubs: notches, dashed tear, 1:1 thumbnail, DAY chip, 4rem numeral + 1rem unit | home sprint week (5); Sprint, Fees (price stub), Book (6 small), Thanks (ticket), Cases (headers) |
| Search field + flush crimson square button | T3 query-bar CTA: white bar, 1px ink hairline, flush #D63A2C button "Book a positioning sprint" — the one repeated CTA; hero variant = booking bar with three equal cells | home hero, problem, band, close; About, Sprint, Cases, Fees, Updates, Privacy, Terms |
| Pager dots + arrow discs | 3 dots + "01 / 03" in the hero; 32px arrow discs on "see all" links | home hero; section heads |
| Fixed "ask AI" pill bottom-left | "Ask the sprint desk" pill with gradient ring, ≥782px | site-wide |
| Product rails / ranking rows | ranked deliverables (1–3, yellow chips), before → after case cards with day figures | home deliverables, cases |
| Brand logo row | product-type row (text only, vermilion dots) | home |
| Slider motion (0.5s ease) | two-speed hero parallax 8 % / 12 %, band parallax 10 %, reveal-up 20px .6s with .12s stagger, count 1.2s | home + inner pages |
