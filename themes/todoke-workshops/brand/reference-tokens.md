# Reference tokens (measured with getComputedStyle, 1440 x 900, 2026-12-09)

Main reference: tsuguvi.com (EN/JA product site, scroll-driven journey). Secondary: steeq.jp (service company home). Only values and descriptions below; no assets, copy or logos reused.

## (a) Colour (main, tsuguvi.com)
| Role | Hex | Area |
|---|---|---|
| Hero ground (journey stage) | #A8A9A6 warm grey | ~100% of first screen, ~22,000 px tall stage |
| Page ground below stage | #E3E3DF | content sections |
| Ink | #17181A | body text |
| Hero foreground | #FFFFFF | headline, counter, nav on the grey stage |
| Accent | lime-green square ~8 px (#A6E22E family) | eyebrow bullet only, <0.1% |
| Pill CTA | #FFFFFF fill, #17181A text | one header pill |
First-screen saturation: ~0% (grey + white); particles are neutral/greyed.
Secondary (steeq.jp): ground #F4F4F4 with paper-grain texture, ink #343434, one solid crimson CTA #BF012D (r6, caps 18px, 1px tracking) = 1 element.

## (b) Type
- Sans: Inter (EN) / Noto Sans JP; serif Instrument Serif only in the logo; mono IBM Plex Mono for counter and eyebrows.
- Body 16px / 27.2px (1.7). H1 43.2px / 58.3px, 500, normal tracking, white on grey. Section H2 up to ~64px, weight 500.
- Eyebrow: IBM Plex Mono 12px, 0.1em, caps, lime square bullet. HUD counter: IBM Plex Mono 11px, line-height 1.7, right-aligned, 60% opacity.
- Secondary: Manrope caps nav 16px, "OUR SOLUTIONS" ~64px weight 400, sub-line 32px/56px.

## (c) Spacing
- Gutter clamp(16px, 4vw, 56px) (56px at 1440). Sections: 160px 56px; closing band 220px 56px. Header fixed, 76px.
- Secondary: grid gap 8px between photos, big tile 915x686 beside 451x338 stack.

## (d) Radius / border / shadow
- Pill CTA r999, height ~40, padding 0 18px. Hairline 1px white rules at ~35% opacity between list rows. No shadows; text-shadow on white copy over photos (soft, ~20px blur).
- Secondary: card r6, white cards, 0 shadow, photos r0.

## (e) Imagery
IMAGERY = photo (the journey is made of real documentary photographs: call-centre desk, warehouse aisle, meeting table, scanned sheets). Treatment: cut into vertical slats (each photo ~7 px wide strips) that form a rotating horizontal ring; photos are portrait-ish 3:4 and landscape 3:2, flat, r0, slightly desaturated/greyed so they sit on the #A8A9A6 ground; shown in perspective, closer ones larger. Before the ring: neutral particle spiral (dust motes) on the grey ground.
Secondary: r0 photos, 4:3 / 1.33 ratio, 8px gap mosaic.

## (f) Decoration
- Eyebrow: lime square + mono caps label above every headline. Left rail list "01 Connect / 02 ... / Try it": 1px 32px line, mono 13px, current item bright, others 40%.
- Fixed bottom-right counter block (DAY / RECORDS / ANSWERS) mono 11px, three rows, right edge at the gutter, bottom 22px, counts up while scrolling.
- White 1px full-width rules between rows with label cell at left 56px + giant 56px row text at x ~293.

## (g) Motion
- Journey stage: scroll progress drives a three.js scene; scroll maps to scene stretches (journey height = sum of stretches + 2 screens); eased with lerp (frame damping), no GSAP.
- `.rise`: opacity 0 / translateY(18px) -> 1 / 0, transition .8s (opacity and transform), IntersectionObserver threshold .15, unobserve after first. Reduced motion: no transition, final state.
- Counter text updates per frame from scroll progress (DAY, RECORDS, ANSWERS climb).
- Nav gets class "solid" when the journey ends.
- Secondary uses GSAP ScrollTrigger + Lenis + Swiper (smooth scroll, card reveals).
