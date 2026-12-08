# Reference tokens (measured with getComputedStyle, 1440 px viewport, 2026-12-08)
Values and descriptions only; no assets, text or logos are copied.

## Main reference — https://www.cvent.com/en (event platform; conference and trade-show documentary photography)
### (a) Colour
- Ink ground `#17201C` (rgb 23,32,28), ~55 % of the page area (hero photo band, logo band, stat band, awards band). Text on ink `#FFFFFF`.
- Accent `#01EF6C` (rgb 1,239,108): header demo button, 6 px stat-frame rules, closing full-bleed CTA band (~8 % of page). Used flat, never as a gradient.
- White `#FFFFFF` ~35 % (person cards, discover tabs). Body text on white `#17201C`.
- Ours: swap the mint accent for cobalt `#1D4ED8` on ink; keep ink / white / one vivid accent as the relationship.
- First-screen saturated share: 1.6 % (ink photo). Last-screen CTA band: 31 % saturated.
### (b) Type
- Display: monospaced caps, 400 weight, `Suisse Int'l Mono`; H1 64 px / 70.4 px, H2 48 px / 52.8 px, H3 36 px / 50.4 px; uppercase, letter-spacing normal. Body 16 px `Suisse Intl` (grotesque), colour `#17201C`.
- Stat numerals 64 px mono; card micro-label 12 px caps mono; link style = caps with a trailing arrow and 1 px underline.
- Ours: Space Grotesk caps 500 for display (replaces the mono), IBM Plex Sans body.
### (c) Spacing
- Container 1440 with 40 px side padding (content 1360); stat cells 668 × 191 with 40 px padding; section padding 80–96 px; header 82 px tall, transparent over the hero, fixed.
- Logo band: 5 logos per row, each 220 × 90, pitch 242, `object-fit: contain`, white on ink; second row centred.
### (d) Radius, borders, shadows
- Radius 0 on photos and cards, 2 px on buttons. Cards: 1 px `#17201C`-ish hairline border, no shadow. No shadows anywhere.
- Stat cells: 6 px solid accent on **top and right** of the left cell, **top and left** pattern mirrored on the next, so the four cells form interlocking open L-frames (outline only on two edges each).
### (e) Imagery — IMAGERY = photo
- Documentary event photography: attendees at a conference booth, speaker on stage, crowd on an expo floor; slightly warm, grainy, dim hall light (not studio).
- Hero: full-bleed 1440 × ~600 dark photo with autoplay video loop; H1 left over it. Person cards: 3 across, each photo 3:2 (435 × 243), r0, 1 px frame, micro-label + one-line proof + underlined arrow link under it. Wide band photo 1360 × ~240 inside a framed card.
### (f) Decoration
- 6 px accent stat frames (above), 1 px outline-box button (white on ink), square 2 px-radius solid buttons, tracked-caps tab row with 2 px accent underline on the current tab, vertical 1 px accent rules with circled `+` nodes in the "format wheel" diagram (4 cells around a centre icon).
### (g) Motion
- None on scroll (no reveal, no parallax, no counters found: no opacity/transform/clip-path states before or after scroll). Only hero video loop, accordion expand, tab swap, hover underline.

## Secondary reference — https://www.sansan.com/ (English global site; B2B contact data)
- Palette: heading blue `#004E98`, button gradient sky→azure (`#3DB7E8` → `#1E9BE9`, pill r999 with soft shadow), pale ground `#E6F4FD`, mid blue band `#3B9AE8` for the video block, black body text.
- Type: Sofia Pro variable, H1 65 / 78 px weight 400 colour blue; body 21 / 1.7 px; section words in a ghost pale-blue Latin ("Works") 96 px beside the real heading.
- Hero: 3D-illustrated hands holding a glowing blue business card inside a thin orbit ring with floating device icons; faceted blue glass shards at top-left and bottom-right corners.
- Case cards "Success Stories": white cards, 1 px grey frame, photo 3:2 of two people standing at their company reception, three blue pill chips (sector / goal / size), bold company name, one-line headline, peeking carousel with round white arrow buttons at both edges and dot pager.
- Motion: 0.3 s ease colour/opacity hover transitions only; endless loop carousel; "SCROLL" vertical cue at the fold with a 1 px line and dot. No scroll reveals found.
