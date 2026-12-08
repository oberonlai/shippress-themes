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

## Our adaptation (filled in by the build step)
(empty)
