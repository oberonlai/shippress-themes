# Reference tokens (measured with getComputedStyle at 1440x900, Dec 2026)
Primary: https://www.recurse.com/ (home). Secondary: https://www.sovereign.tech/ (home, programme rows).

## (a) Colour (Recurse home)
- Page ground white #FFFFFF (about 80% of area); off-white #F7F8F8 for quiet bands.
- Text darkest gray #2A2D2D (headings and body); dark gray #626A6A (captions); light gray rules #D7DADA.
- Accent green #3DC06C (header Apply button and primary pill, ~1% of the first screen), dark green #23A050 (links/hover).
- Pull-quote accents: purple #956BC3 (quote mark + attribution), highlighter yellow #FFF480 behind key phrases, yellow CTA band #E7DD6F near the foot.
- First-screen saturated share measured ~6% (photos), everything else neutral.
Secondary (Sovereign): ground white, ink #171228, body #4A445B, ghost lavender wash #EAECFA on the first screen, deep indigo #170843 pill buttons, 1px grey rules #9A9AAB.

## (b) Type
- Recurse: InterVariable. H1 54.4px / 58.8px line, weight 700, ls -1.09px, two-line lead where line 1 is the lighter coloured clause. H2 32px weight 200 (very light), line 51px. Body 16px / 25.6px weight 400. Nav 16px weight 400.
- Sovereign: Fabrikat. H1 ~96px display weight 700 (first screen), section H2 32px/38px weight 700, lead 18px/27px weight 400 in #4A445B, small caps-free.

## (c) Spacing and layout
- Recurse: masthead 68px sticky, centred nav with logo in the middle; content column 1024 wide with 48px side padding, text column only 576px wide (single column long-form); section gap ~ 4rem (64px); photo row full container 1408 wide, 3 columns, gap 2rem (32px), margin 3rem auto.
- Sovereign: container 1280 (80px side), programme rows = 2 columns (label 5/12 left, text 7/12 right at x=630) separated by 1px rules, row padding ~ 64px.

## (d) Radius, borders, shadow
- Recurse: photo radius 8px, circular portrait 50% (140px), button green pill radius 999px / small buttons 6px; no shadows anywhere.
- Sovereign: pills radius 999px, 1px rules, no shadows.

## (e) Imagery - IMAGERY: photo
- Documentary, natural-light photos of working programmers in a shared studio (people at desks, wide room, close-up of hands on hardware). Landscape 4:3 (448x336), r8, three across with equal gaps; full-width video poster 928x522 (16:9) square corners; circular 140px portraits beside pull quotes, alternating left/right. No overlay, no cut-outs.
- Position: photo trio sits 80px under the headline, before any copy; portrait circles sit beside quotes and break the 576px column (margin -8rem).

## (f) Decoration
- Highlighter marker: yellow #FFF480 band behind the key phrase of each quote (inline, box-decoration-break clone), purple 40px quote mark top-left, purple attribution "- Name, Batch" 15px 600.
- Sovereign: small stepped squares in indigo/lavender at corners of the first screen (stack of 2 squares 67px and 120px), sticky section titles at lg (`lg:sticky lg:top-3`).

## (g) Motion
- Recurse: none beyond hover (all transitions 0.15s linear; sticky masthead). No scroll effects.
- Sovereign (GSAP ScrollTrigger): `.js-animate-appear` y:30 to 0, opacity 0 to 1, duration .2s, delay .25s, ease power1.out, start "top bottom-=10px". `.js-animate-group` children stagger .15s, same y:30. Horizontal groups x:30, stagger .1s. Header logo roll on load: duration .5 expo. Disabled under prefers-reduced-motion and before print.
