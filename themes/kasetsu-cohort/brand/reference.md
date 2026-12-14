# Kasetsu Cohort — reference notes

Primary reference: https://www.lewagon.com/ (bold-colour education site: saturated violet action colour, deep violet panels, documentary photography).
Secondary: https://www.reforge.com/ (dark ground, one saturated action colour, cohort-course framing).
IMAGERY: photo.

Screens (brand/ref/): lewagon-first.png, scroll-lewagon-900/1800/2700/3600.png, reforge-first.png.

## What is borrowed
| Reference trait | Where | Our translation | Implementation |
|---|---|---|---|
| Photo window with white left-aligned two-line H1 over it, chip above, two buttons (solid + outlined) | Le Wagon hero | Full-bleed documentary photograph of the experiment wall, H1 left, chip "Cohort 12 · starts 2 March", solid cobalt + outlined buttons, timeline foot | Home hero `core/cover.kc-hero.sp-parallax` (hero-wall.webp, --sp-par 8%), overlay-left text, 8-dot W1–W8 timeline foot; inner page heads keep the r16 2.2:1 window (design-spec §2–3) |
| Big rounded deep panel with alternating text / photo rows | Le Wagon "why" panel | Deep navy panel (r40) for the eight-week arc, alternating rows | Home block 3 `#arc` (4 rows, photos r30 + one 96px corner); The arc (8 rows), About (3), Formats (2), Readouts (3) (spec T1) |
| Hour chips + full-time / part-time pair | Le Wagon course cards | Amber "2 evenings · 90 min" chips, "Weekly cohort / Intensive fortnight" pair | Home block 2 twin pair + chips on every card/row/eyebrow; pair again on Formats & dates and Fees (spec T2) |
| 4-up photo-top cards, soft shadow, "Learn more →" | Le Wagon programs | Four tracks of the cohort | Home block 2 track cards (1.96:1, r8, 0 4px 14px); Tracks, Fees, Readouts, Journal archive (spec T3) |
| Dark ground with a single periwinkle action colour | Reforge | Deep navy ground with cobalt buttons | Navy #0B1F5C panel / #07143D footer + cobalt #2454D6 actions, cobalt r40 enrol band (spec §6) |
