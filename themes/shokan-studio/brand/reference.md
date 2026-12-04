# Reference notes

Main reference: https://timee.co.jp/ (Timee, same-day work marketplace; sunflower field, ink type, conversion-led first screen).
Secondary: https://loops.so/ (Loops, lifecycle-email platform for SaaS teams; workflow node map, product window, edge colour stripes).
Imagery: photo (both sites are photo / product-UI led; neither is mainly illustrated).
Shots: ref/timee-*.png, ref/loops-*.png, ref/scroll-*.png (captured 1440 x 900, headless Chrome).

## Timee (main)
First screen: 80 px white header (logo left, two text links, outline pill right), then a 578 px full-width sunflower (#FFD700) field with
faint diagonal-stripe corners. Left 587 px: one big circle-masked photo of a hand holding a phone, three white speech-bubble stamps
(tails pointing at the phone) and a slanted caption above. Right 451 px: small label, bold H1 line, a giant "No.1" numeral in an
ink-to-grey vertical gradient (about 195 px tall), two store badges, tiny footnote.
Below: white band with a marker-underlined H2, three tailed yellow bubbles with blue check discs, a 4-column photo-card grid (226 x 160 photos,
title, hours, price). Then a second full yellow band with another 4-column grid, a white band with an age donut and a tabbed testimonial
carousel (yellow rim card, peeking neighbours, round arrows, dots), a grey (#EAEAEA) band of six white r25 feature cards with giant yellow
numerals 01 to 06 hanging above the top-left edge and a phone mock cropped at the foot, a yellow flow band, details, FAQ on grey.
Fixed bottom dock: yellow label bubble, two black badges, round dark MENU disc. A floating promo card bottom right.

Signature candidates taken:
1. Circle-masked hero photo + giant gradient numeral on the solid field + tailed white stamps.
2. Tailed yellow bubble chips holding a check disc, pointing down at a card row.
3. Pressable pill CTA: pill, 8 px hard solid shadow of a darker tone, sinks on press (the single repeated CTA).

## Loops (secondary)
Warm off-white page (#F9F9F8), serif headline (Newsreader 44 px / 500 / -0.02em), Inter UI, ink pill CTA + outline pill,
logo strip, then a framed product window: tabs, chat column, workflow canvas on a dot grid. Lifecycle workflow: white node cards
(icon, title, subtitle) joined by right-angle hairline connectors that branch and rejoin, ending in an "Exit" node. Left and right page
edges carry narrow vertical colour stripes (amber to rust) and a tick position indicator.

Signature candidate taken:
4. Lifecycle node map: white nodes on a dot grid with right-angle hairline connectors (our 30-day onboarding map).

## Scroll effects
Timee: no scroll animation (page source has no keyframes or scroll-timeline); only a Swiper 8.4.7 carousel (testimonials) and
a fixed dock. Loops (Framer site): section content fades and rises on entering the viewport (Framer appear effect). Exact timings were
not measured with a timeline; recorded as approximate and mapped to sp-reveal presets.

## Our counterpart (filled at design-spec; details in design-spec.md)
| Reference element | Our counterpart (Shokan Studio) | Where |
|---|---|---|
| Timee sunflower field `#FFD700` with striped corners under an 80 px header | Inset flat `#FFD100` panel (1392 x 520, radius 0 0 28 28) with 45-degree stripe quarter circles TL + BR | home hero, numbers band, request close, all inner heads |
| Timee circle-masked hand-and-phone photo (about 587 px) | 480 px circle of a film-grain photo of a printed thirty-day lifecycle map being marked up (K1), plus two overlapping prints (K2 inbox proof, K3 desk) = hero collage | home hero; 300 px circles on inner heads |
| Timee three white tailed stamps on the circle | Three white tailed stamps "Day 0: five asks, no first step", "Day 3: silence", "Day 14: the wrong nudge" (in-flow chips on mobile) | home hero; one stamp per inner head |
| Timee giant ink-gradient "No.1" | Giant gradient "30" inside the H1 "Your users' first 30 days, rewritten." (15rem) | home hero; page numerals on inner heads |
| Timee app badges + footnote | Pressable pill "Request a teardown" + footnote "Ten working days, from EUR 1,900, four teardowns a month" | home hero |
| Timee 4-column work cards under the field | Hero card row: 4 teardown-finding cards (photo 1.41:1, two-line title, meta row with bold right value) | home hero footer; teardowns and journal grids |
| Timee tailed yellow bubbles with check discs over a card grid | Three `#FFD100` bubbles with ink check discs over 3 deliverable cards | home "findings"; About, Teardowns, Pricing, Request |
| Timee white r25 feature cards on grey | Three r25 offer cards on `#EEEEEE` | home pricing; Pricing page |
| Timee pill CTA with hard 8 px darker shadow | Ink pill, sunflower (or sunflower-deep on yellow) 8 px hard shadow, sinks on press; the one repeated CTA | everywhere |
| Loops workflow canvas: dot grid, white r8 nodes, right-angle connectors, branch + rejoin, Exit, inspector | "The thirty-day map" window built from blocks, nodes marked rewritten / kept / new, inspector with Print, Mark up, Rewrite, Hand over | home method; Method, Teardowns (mini maps), Request (chain), About (week chain) |
| Loops appear (fade + 20 px rise, 0.6 s, ease-out) | sp-reveal--up + sp-stagger on bubbles, cards, nodes, prose rows | below the fold only |
| (stage-a) parallax on photo | sp-parallax inside the hero circle (8%) and the R1 studio-wall band (10%) | home, inner head circles (6%) |
