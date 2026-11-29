# Shako Training Centre

Shako Training Centre is a training yard in Eastmoor for forklift, reach-truck and pallet-stacker operators who need a certificate for local depot work. Novice courses run five days and 35 hours on a 2,400 m² marked yard, with three candidates to each instructor. Founded in 2011 by Mara Okonkwo-Hale at Unit 7, Harrow Quay Logistics Park.

## Structure
- `patterns/front-*.php`: hero (illustrated yard window with a three-scene cross-fade, pine panel, week timeline and operator names), next-intake straw bar, intro, sticky day-by-day timeline, figures, course card row, parallax yard band, fees table, stories and notices, newsletter slot, visit.
- `demo-content.json` pages: about, courses (and the counterbalance course), schedule, training days, instructors, employers, stories, FAQ, book, contact and newsletter, so every menu link resolves; contact, book and newsletter use `patterns/inner-form-*.php` (form slot with a mailto fallback).
- `assets/sp-scroll.css`, `assets/sp-scroll.js`: scroll reveal, count and parallax (unchanged shared files).
- `assets/shippress-forms.css`, `inc/shippress-forms.php`: optional contact and newsletter forms (mailto fallback without plugins).
- `inc/i18n/<lang>.php`: theme strings; `demo-content.json`: sample content.

Navigation: one top menu in a pinned pine bar under a white utility tier. Fonts: Instrument Sans (display) and Hanken Grotesk (text), both OFL-1.1, listed in `theme-meta.json`.

Design notes: `brand.md`, `brand/design-spec.md`, `brand/reference.md`.

License: GPL-2.0-or-later.
