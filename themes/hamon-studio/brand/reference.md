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
