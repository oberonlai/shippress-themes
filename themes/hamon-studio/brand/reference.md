# Reference research (draft; "our counterpart" column filled at design stage)
Primary: https://shun-natsui.com/ — photographer, 60/40 split first screen: full-height film-grain photograph flush left, olive-grey panel right with only a menu glyph and name. Secondary: https://iidaphoto.com/ — studio, serif plan blocks, inset first photo, quiet nav.
Screens: ref/natsui-first.png, ref/scroll-natsui-1500.png, ref/iida-first.png, ref/scroll-iida-*.png.

## Palette (ours; quiet, first-screen saturated ≤ 8%)
Ink `#1C1917` (~25%), olive-grey panel `#565C54` taken from the primary (~30%), cool paper `#ECEDEA` (~40%), lamp accent `#B8893F` for the booking bar rule and links only (<3%), muted text `#6A6862`. Not beige/cream: ground is a cool light grey.

## Signature candidates (ours)
- T1 Film-grain 60% photograph flush to left/top/bottom edges, tiny rotated tracked caps label on the photo's left edge, and an olive-grey panel on the right holding the H1 (primary).
- T2 Booking bar under the split: three hairline cells (sitting length, hours, fee) with one lamp-amber "Request a date" cell (secondary plan-block logic, kept in a bar).
- T3 Contact-sheet strip: row of frames with film-rebate frame numbers (01–06), grain overlay, centred serif captions below (secondary plan blocks + primary grain).

## Scroll effects observed
- iidaphoto.com: fadeIn translateY 12px / 20px via inview class toggling (jQuery); hover opacity 0.2s ease-out. No parallax.
- shun-natsui.com: static at 1500px; no visible change.

## Finished counterparts (filled at design stage; see design-spec.md)
| Reference element | Source | Our counterpart | Where |
|---|---|---|---|
| 60 % film-grain photo flush left, full height | shun-natsui.com first screen (RT1(c), RT1(e)) | P01 founder by one north window + one lamp, x 0–864, flush left, sp-parallax 8 % | Home hero (T1); mini split heads on About, Sittings, Portraits, Process, Stories, Request a date, Contact |
| Rotated tracked caps micro-label on the photo edge | shun-natsui.com (RT1(b), RT1(f)) | "FOUNDER PORTRAITS · WENMOUTH · SINCE 2019", 11 px, ls .5em, vertical bottom-up; horizontal in flow < 782 px | Home hero + every split head |
| Flat olive-grey panel #565C54, 40 % | shun-natsui.com (RT1(a)) | Same colour, holds eyebrow + Fraunces 300 4.5rem h1 + lead (beside-photo) | Home hero + split heads |
| Coloured micro caption pair at the panel foot | shun-natsui.com (RT1(f)) | "Frame 01" / *Ilse Varga, photographer* in lamp-pale #EBD5AA | Home hero + split heads |
| Magenta micro accent | shun-natsui.com (RT1(a)) | Lamp amber #B8893F (< 3 %) + lamp-pale #EBD5AA (story colour; reason in design-spec §5) | Booking cell, CTA button, underlines |
| Plan name + sub-label + short line | iidaphoto.com plan rows (RT2(b)) | Booking bar: 3 hairline cells + solid amber "Request a date" cell (T2) | Home hero foot; Sittings, Process, Stories, Before your sitting, About, single post |
| Centred serif plan titles, 2 × 500 columns, 3:2 photos | iidaphoto.com (RT2(b), RT2(c), RT2(e)) | 2 × 2 sittings blocks, Fraunces 2.125rem / 1.6 centred, 500 × 332 photos | Home §4; Sittings |
| Film grain + centred serif captions | both (RT1(e), RT2(b)) | Contact-sheet strip, six 4:5 frames on ink with frame numbers 01–06 (T3) | Home §3; Portraits, Stories, About, Notes, single post |
| fadeIn 12 px / fadeInUp 20 px on view | iidaphoto.com (RT2(g)) | sp-reveal--up 12 px; sp-stagger + sp-reveal--up 20 px | Sections below the hero |
| Date + title news rows | iidaphoto.com news | 3 hairline rows: date · title · category | Home §9; Founders' notes |
