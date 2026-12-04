# Reference tokens (measured with getComputedStyle, 1440x900, 2026-12-05)
Main: https://www.toastmasters.org/ — Secondary: https://progate.com/ (teal/mint relationship only)

## (a) Colour (Toastmasters first screen)
| Role | Hex | Area (first screen) |
|---|---|---|
| Ground (page) | #F3F3F3 / #F8F8F8 | ~49% |
| Header / deep band | #004063 (to #022A3A) | ~12% |
| Info bar | #333333 | ~8% |
| CTA accent | #772432 (maroon) | <1% |
| Text | #333333, #1D252C | — |
Saturated share (S>0.5): 15.1% (mostly the photo). Progate: mint #88E0C8 band 24%, navy-teal text #2B546A, pink CTA #FF577B (1%); saturated 10.4%.
## (b) Type
- H1: Source Sans 3, 45px / lh 49.5px, 700, normal tracking, left aligned, 550px wide.
- H2: Source Sans 3, 38px / 41.8px, 700, #444.
- Body: Inter 18px / 25.2px (hero), 14px / 20px (UI); nav 18px.
- Progate: H1 48px / 72px lh, ls 1.44px, 700, #2B546A; body 16px / 32px, #8491A5.
## (c) Spacing
- Hero: 400px tall under a 151px two-row header; copy column x155, 550px; photo half starts x720 (50%).
- Sections: container 1140px; section blocks ~540–650px tall; 2-up photo cards 525px wide, gap 30px.
## (d) Radius / border / shadow
- Buttons: maroon rectangle, radius 3px, no shadow; photos radius 0–3px; info-bar outline buttons 1px white border, radius 0.
## (e) Imagery — IMAGERY = photo
Hero: documentary photo of a speaker at a clear lectern, audience shoulders in foreground, bright brick room, ratio ~1:1.1 (720x400) clipped by `clip-path: polygon(28% 0, 100% 0, 100% 100%, 0 100%)` (diagonal left edge, steep, leaning right). Cards: 2:1.0 photos of peer practice. Illustration only for tiny icon row (not primary).
## (f) Decoration
- Dark info bar docked directly under the hero (full width, 72px) with a line of text left and two outline buttons right.
- Arrow-down chevron 40x22 between sections; nav items separated by 1px vertical rules.
## (g) Motion
- No scroll reveals. Header compacts on scroll (logo shrinks, two rows collapse, ~0.3s). Hover on nav only.
