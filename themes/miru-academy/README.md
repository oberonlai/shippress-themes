# Miru Academy

Miru Academy is a WordPress theme for a twelve-week product-analytics school aimed at growth teams. It sets out the cohort, evening track, team room, tutors, fees, and intake dates for the Northport studio. The front page leads with a documentary class photograph, a week-by-week tile row, and a clear path to apply.

## Structure
- `templates/front-page.html`: header, the home page content, footer. The home page is a stack of patterns (`patterns/front-*.php`): split photo hero with the week-tile row, hanging-badge track cards, the seam window, the numbered week trio, the parallax room, the cobalt word band, tutors, fees, stories and the journal with the newsletter tile.
- `patterns/page-*.php`, `patterns/tpl-*.php`: inner pages and template bodies.
- `inc/i18n/<lang>.php`: theme strings; `demo-content.json`: sample content (English for now).
- `assets/sp-scroll.css`, `assets/sp-scroll.js`: scroll reveal, count and parallax (unchanged shared files).
- `assets/shippress-forms.css`, `inc/shippress-forms.php`: optional contact and newsletter forms.

Design notes: `brand.md`, `brand/design-spec.md`, `brand/reference.md`.

License: GPL-2.0-or-later.
