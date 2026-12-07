# Reference tokens (measured with getComputedStyle, 1440x900, Chrome headless)

Primary reference: https://www.georgeson.com/us (proxy solicitation, governance advisory). Secondary: https://www.hermes-investment.com/us/en/ (Federated Hermes; stewardship, dark serif hero). Screens: `ref/scroll-georgeson-*.png`, `ref/scroll-hermes-*.png`.

## (a) Colour (Georgeson; ours is re-keyed to pine, the relationships are borrowed)
| Role | Ref hex | Area (first screen) | Ours |
|---|---|---|---|
| Ground | #F1F1F1 (news band), #FFFFFF (header, cards) | ~0 % first screen, 45 % page | #EEF1EE cool paper, #FFFFFF |
| Photo | desaturated boardroom at ~35 % grey scrim | 100 % of first screen | low-key board table, dark |
| Primary | #93186C magenta (headings, buttons, rules) | < 3 % | pine #1C2822 |
| Dark band | #6B104F plum footer / promo | page foot | #141C18 |
| Text | #444444 | — | #1C2822 / #3C4A43 |
| Accent | white outline button on photo | — | brass #A8874A (rules, ticks only), sage #8DB26A for the short accent rule (Hermes green #7AB800 rule, 100 x 4) |
Secondary: Hermes navy #000D36 text, cards #EBEEF3, accent green rule. First-screen saturated share of reference: ~3 %.

## (b) Type
Georgeson: Interstate (sans) h1 60/72 500, h2 40/52 500, h3 28/36, card h3 20/28; body Arial 16/22, lead 18/28; nav 14 uppercase 700.
Hermes: Bauer Bodoni Black (serif display) h1 61/61 400 white; h2 20/24; body Avenir 16.
Ours: Source Serif 4 display, IBM Plex Sans body (design plan).

## (c) Spacing
Container 1170 (x 135-1305); first screen full-bleed 760 tall under a 90 px header; section bands 120-130 px tall paddings; news cards 3 across, 365 wide, gap 24; text column 760.

## (d) Radius, border, shadow
Cards r0 with 4 px top rule in primary and 0 2px 4px rgba(0,0,0,.12) shadow; outline buttons r7, 2 px border, 13/26 padding, uppercase 16/700; Hermes cards r16 #EBEEF3 with 100 x 4 green rule under the title.

## (e) Imagery: IMAGERY = photo
Georgeson: real office photography, boardroom, men and women in suits; first screen full-bleed, desaturated and dimmed by a grey scrim; promo band photo 1440 x 447 (3.2:1) with centred white text and outline button. Hermes: low-key street photograph under a navy gradient scrim from the left, bottom edge cut by a concave arc. No cut-outs.

## (f) Decoration
Gateway panel docked at the hero right (380 wide, magenta head 68 tall, white rows 105 tall with 1 px rules and chevrons); 4 px top rule on cards; line icons 80 px; underlined link titles; Hermes 100 x 4 accent rule, carousel pills 40 x 6.

## (g) Motion
Georgeson: jQuery/Bootstrap, header goes transparent over photo -> solid white once the page scrolls (scroll class toggle), `.5s all` and `.16s` hover transitions, no reveal. Hermes: autoplay carousel, three pill dots, 0.3 s fades.
