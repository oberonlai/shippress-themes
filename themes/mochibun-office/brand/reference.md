# Reference - Mochibun Office
Main reference: https://www.workman.co.jp/ - a bold-colour mass-market workwear site: saturated sunflower-orange navigation strip, one fade slider of photographic campaign banners, abutting banner tiles with caption cells, cobalt and black bands, one shop CTA.
Tokens: `reference-tokens.md`. Screens: `ref/workman-first.png`, `ref/scroll-workman-900.png`, `-1800.png`, `-2700.png`, `-3600.png`, `-5400.png`.
IMAGERY: photo (the reference shows photographed people and products; no illustration).

| # | Borrowed element | Reference evidence | Our version (design-spec.md) |
|---|---|---|---|
| T1 | Full-width sunflower nav strip of equal cells with hairline dividers, docked under a white centred-logo header | first screen y 96-152, nav `#FFA900` 56px | Signature T1: white 96px header, centred wordmark, one 44px `#FFA900` disc left (Home) and two right (Vest days, Book); full-bleed `#FFA900` 56px strip, 8 equal 150px cells, 1px `#E69800` dividers, Karla 700 ink labels; the only menu, on every page; 2x4 grid at 390px |
| T2 | Black-and-yellow tile-pattern edge at the foot of a yellow band (triangle, dot-matrix block, dash block) | `scroll-workman-5400.png` top | Signature T3: three 300x85 ink tiles (triangle, `#FFA900` 6px-on-12px dot matrix = punched grant-letter holes, 45deg dashes = perforation) right-aligned at the foot of the sunflower close band on every page; own SVG |
| T3 | Four abutting banner tiles flush edge to edge, photo on top, caption cell below, 1px dividers | `scroll-workman-900.png` | Signature T2: hero card row of plan types (RSU, ESPP, Options, PSU), 4 x 25vw, 0 gap, 0 radius, 2.25:1 photos, white caption cells, 1px `#E6E9EE` dividers, 64px ringed badge on RSU; repeated on Plans, About, All-hands, Participants, Notes |
| T4 (support) | Fade slider, 1600ms, 5000ms interval, five dots | measured | Middle frame of the hero photo strip cross-fades three all-hands photos, CSS keyframes 1.6s ease / 5s each, three dots; static under reduced motion and `?sp-static` |
| T5 (support) | White r30 sheet on a pale ground with a dated row, coral chip and trailing doc glyph | `scroll-workman-900.png` lower | Home "Dates on the calendar": white r30 sheet on `#E6E9EE`, 4 dated rows with calendar glyph, coral/blue/ink chips and doc glyph; also Timeline, Fees, Calendar, Newsletter |

Colour relations taken: flat saturated yellow beside pure black pattern, cobalt-equivalent deep band (ours: night ink), white and pale cool grey grounds, tiny coral chip accents.
Scroll behaviour: reference has none beyond the slider; ours adds sp-reveal--left/--up with sp-stagger, sp-reveal--wipe on the one-page letter photo, and sp-parallax (--sp-par 10%, 6% mobile) on the all-hands band (design-spec.md section 10).
Colour: `#FFA900` kept exactly; cobalt band becomes night `#0F1420` (row palette "ink on night"); pale green sheet ground becomes `#E6E9EE`.
