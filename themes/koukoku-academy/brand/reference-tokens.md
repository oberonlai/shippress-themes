# Reference tokens (measured with getComputedStyle, 1440x900, 2026-12-07)
Main: Jellyfish Training, "Media Planning for Digital Marketing" course page. Secondary: D&AD Masterclasses course page. Values only; no assets copied.

## (a) Colour (Jellyfish)
| Role | Hex | Share (page) |
|---|---|---|
| Ground (header, hero, dark bands) | #000000 / #1A1A1A | ~35% (first screen ~60%) |
| Surface | #FFFFFF | ~45% |
| Off-white strip / tab bar | #F6F5F7, #EEEEEE | ~8% |
| Soft tint panel ("What you'll learn") | #FEF3E0 | ~7% |
| Accent (CTA only) | #F8B133 | <2% |
| Text | #000000; secondary #494949 / #6E6E6E | - |
First screen saturated pixels (S>0.5, V>0.35): 22% (hero photo glow). D&AD first screen: 2.8% (white ground, #FFC700 pill, lavender card tint ~#E9E7F4).

## (b) Type (Jellyfish)
- Display: Big Shoulders Display 700 uppercase; h1 64px/64px, h2 40px/48px.
- Body: DM Sans; lede 22px/28.6px weight 500; body 16px/24px; h3 16px 700; button 16px 700.
- D&AD: grotesque (Universal) 95px/500 page title, tight; chips 14px.

## (c) Spacing
- Container 1340px max (content 1272); hero 718px tall; header 80px; tab strip 124px tall, #EEE.
- Overview: label column ~600px left, text column from x=686 (2 columns, gap ~100px). Section gap ~96px.
- Agenda: two equal columns (84 / 708), gap 120px, bullet rows 26px.

## (d) Radius / borders / shadow
- CTA pill radius full, padding 13px 32px, 16px 700, bg #F8B133, text black.
- Tint panel radius 32px, padding 32px 24px, width 1220.
- Header shadow 0 1px 2px rgba(0,0,0,.05). No other shadows. Sticky bottom bar: black, radius ~16px, 1100px wide, floating with title left and pill right.

## (e) Imagery (IMAGERY = photo)
- Hero: one wide abstract photographic render (angled planning bars glowing amber/blue on a pale floor), full-bleed right 60%, fades to black on the left under the title (gradient scrim ~0 to 60%). Our version: documentary photograph, not render.
- D&AD: documentary event photos, 3-up cards, ratio ~3:4, radius 0, inside lavender tint cards.

## (f) Decoration
- Fact list with small amber outline icons (clock, mortar board, pin), 16px text.
- Check list: amber tick, two columns inside the tint panel.
- Tab strip: eight text tabs, evenly spaced, 3px dark underline on active (84px wide).
- D&AD: pill filter chips (yellow active), ticker marquee 10s linear, ruled spec rows (date / format / price / leader) in a lavender card.

## (g) Motion
- Jellyfish: no scroll effects. Only behaviour: sticky header, sticky tab strip, and a 60px fixed course bar that appears after the hero is scrolled past (class hidden to visible, no transition seen).
- D&AD: ticker marquee `marquee` 10s linear; menu panels slide-in 0.3s.
