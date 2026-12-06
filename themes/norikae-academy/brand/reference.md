# Reference notes ("Our version" column = design-spec.md decisions)

Main reference: https://www.freee.co.jp/ (cobalt SaaS front page with one repeated sign-up CTA). Measured values in `reference-tokens.md`; screenshots in `ref/`.

## Why this reference
Course = onboarding for SaaS customer-success teams. freee shows the genre's grammar: white page, one saturated cobalt, deep-blue headings, pale-cobalt wash bands, cobalt bars as the only action, documentary customer photographs cut in circles. Imagery follows the photographic zones (IMAGERY: photo).

## Signature candidates
| # | Technique | Shape / composition / position | Our version |
|---|---|---|---|
| T1 | Audience pair with fused toggle tab | Two equal 518 px cards, pale-cobalt head with 24/700 deep-blue title, white sub-panel with a chevron tab centred at the bottom (freee two audience cards, `ref/freee-first.png` y 480–585) || Home H2 `#for-you`: two 518px cards (gap 32), `#EBF0FF` head with `#1E3AA8` 1.5rem/700 title and oversized key word ("You inherited the accounts" / "You own the renewal"), white body with 16:10 photo + 3 lines, centred chevron tab linking to `#lessons`; inner: Preview, Curriculum, Enrol, About, Contact |
| T2 | Cobalt foot-bar cards | White card, photo/mock on top, a full-width solid cobalt bar fused to the bottom edge (r16 only on bottom corners) carrying label + chevron (freee "learn more" bars, `ref/scroll-freee-1000.png` y 139–203) || Hero card row (3 x 340px lesson cards, 56px cobalt/navy foot bars), H4 lesson cards with photos overlapping the warm-grey band by 160px (64px bars), H4b topics panel with full-width bar; inner: Preview, Curriculum, Enrol, Instructors, Stories, Waitlist |
| T3 | Circle-cut documentary cluster | Five round portraits (200–560 px) at different sizes around a centred statement on a pale-cobalt band with a soft curved top edge and a thin 96 px down arrow (`ref/scroll-freee-3200.png`) || Home H5 `#handover`: five circle photos (420/270/200/280/225px) around a cobalt 1.875rem statement on an `#EBF0FF` band with an SVG curved top and a thin 96px `#6FA8FF` arrow; inner: Instructors, Stories, About |
| T4 (support) | Notched outline pill label | Fully round 1px outline pill whose top and bottom edges break at centre, above section titles (`ref/freee-first.png` y 665–730) || Notched 1px `#1E3AA8` pill (56px tall, 1.25rem/600) above chapter h2s on home and every inner page; dotted eyebrow rule in hero and inner banner heads |

## Scroll behaviour
The reference has almost no scroll effects (see tokens (g)): Swiper hero autoplay with a pause control, hover transitions, fixed white header. Our motion is chosen from the sp-scroll set, not copied.

## Colour roles
Cobalt `#2541D4` (plan hex) as action and accent; deep navy as the ground of one band; pale cobalt wash `#EBF0FF`; white page; ink `#16224A`. Map: freee `#2864F0` → ours `#2541D4` (deeper, more indigo to stay distinct from the reference).

## Key visual (built from design-spec.md section 2)
freee's rounded sky-blue banner (text left, product scene right, award badge, timed slides with pause control, then two audience cards) becomes a rounded cobalt split banner: headline and one white CTA left, a documentary lesson-table photo right that cross-fades once from a blank onboarding map to a marked-up one, a white "Next cohort" badge on the photo, a three-marker timeline line and a row of three lesson foot-bar cards. Hero photo in `sp-parallax` (8%, mobile 6%).
