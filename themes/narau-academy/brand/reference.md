# Narau Academy - reference notes (draft; "our adaptation" column filled after the build)

Reference: https://www.i.kyoto-u.ac.jp/
Secondary: https://piic.co.jp/
Found via the S5-Style gallery (education / HR-talent categories, colour blue / white, "network" motif). Neither domain is on the used list (ref-check input: used-refs.txt).

IMAGERY: photo (documentary, high-key, bright; the main reference is photographic).

## Why these two
- Kyoto-u informatics: a quiet pale-cool ground, white rounded sheets, a thin network of nodes behind everything, ruled dated rows with outlined chips, round-thumbnail course rows. It talks about connecting people, society and information, which maps to "connecting course design to what learners finish".
- Piic: a pale paper ground with half-flood chapters (a solid half panel with a numbered outline pill and a photo window floating over the seam) and light scroll motion (scrubbed colour fade, fade-up with y 40, pointer-follow background).

## Signature candidates taken from the main reference
1. Course-map constellation (nodes + hairlines behind the hero and chapter bands; module chips on a few nodes).
2. Side-index sheet (white r18 sheet, sticky title + category index at left, ruled rows at right with outlined pill and round chevron).
3. Round-thumbnail module list (two columns, 56 px circle photo, title, one line, outline round chevron, hairline rows).
Support (secondary): half-flood chapter panels with an outlined "01" pill.

## Scroll effects seen (see reference-tokens.md (g))
Kyoto-u: fade-in (IntersectionObserver, threshold 0; first child span opacity 0 -> 1 and translate 0 20% -> 0 over .75 s, delay .35 s, easing cubic-bezier(.5,1,.89,1); second child 0 10%, delay .7 s), zoom-out (scale 1.2 -> 1, opacity 0 -> 1, threshold .5, delay .3 s), Splide slider with progress line, clip-path split + rotateY close animation 1.75 s.
Piic: ScrollTrigger scrub 1 background white -> transparent, fade-up y 40 over 1.0 s power3.out at top 85 %, pointer-follow background x0.03, jarallax photo windows.

## Screenshots (brand/ref)
kyoto-first.png, scroll-kyoto-700.png (pickup cards + progress line), scroll-kyoto-1400.png (news sheet), scroll-kyoto-2800.png (About ring + constellation), scroll-kyoto-3600.png (course rows), piic-first.png, scroll-piic-1800.png, scroll-piic-2700.png, scroll-piic-3600.png.

## Our adaptation (planned in design-spec.md; build must match)
| Reference element | Narau Academy counterpart | Where |
|---|---|---|
| Kyoto-u tilted lab photo window + sliding pickup row | Three-photo strip (syllabus on a long table, storyboard markup, wall critique) drifting sideways (sp-marquee 80 s) | Home H1 |
| Kyoto-u stacked indigo label strips with the name | Solid slate #4F6370 panel with a lighter #6E8290 eyebrow strip, overlapping the strip's lower left | Home H1 |
| Kyoto-u constellation of nodes and hairlines | Course-map constellation (11 nodes, chips Brief / Practice / Critique / Transfer) as sp-parallax layer | Home H1, H2, H10; About, Certificate, Modules, Facilitators, Reserve |
| Kyoto-u pickup row + progress line + round arrows | White r18 info bar: 6 weeks / 5 critiques / 12 teams / next cohort, progress line, slate pill | Home H1 |
| Kyoto-u News side-index sheet | "Six weeks" certificate timeline as ruled rows with sticky week index | Home H3; Certificate, Fees, Critiques, Notes, FAQ |
| Kyoto-u round-thumbnail course rows | Six module rows with 56 px circle photos, two columns | Home H4; Modules, Facilitators, Team stories, About |
| Piic half-flood chapters with outlined "01" pill | Slate half panel + floating photo window, mirrored pair | Home H5; Studio critiques, About |
| Piic jarallax photo windows | Full-width parallax band (sp-parallax 12 %) | Home H6 |
| Kyoto-u fade-in / zoom-out | sp-reveal--up + sp-stagger rows; sp-reveal--zoom chapter photos | Home H3, H4, H5, H7, H9 |
Colours: Kyoto-u relationships kept (pale cool ground, white sheets, one deep brand colour, tint ladder); key colour moved from indigo to slate per the plan row. No reference photo, text or logo is reused.
