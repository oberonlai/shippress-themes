# Genko Coach

Genko Coach is a booking-led WordPress theme for an independent book coach for first-time business authors. A diagonal hero splits a marked-up manuscript from a bound galley held in a U-shaped window on a white sheet, with the coach name below and a stone info bar for the next coaching window. Pale sky grounds, square tabbed cards and hairline rows lead from the drawer to one draft-call booking path, closing on a sky band with a white sheet.

## Structure
- `templates/front-page.html`: the diagonal hero (`patterns/front-hero.php`), then the home page content.
- `patterns/front-*.php`: the drawer essay, tabbed coaching-window cards, fee table, long-table parallax band, method, the coach, notes and stories, questions and the draft-call close (sky band, white sheet, newsletter slot in a U-shaped frame).
- Navigation points to the inner pages (`/windows/`, `/about/`, `/notes/`, `/newsletter/`, `/booking/`); the home tab rows link to home sections.
- `inc/i18n/<lang>.php`: theme strings; `demo-content.json`: sample content (English for now).
- `assets/sp-scroll.css`, `assets/sp-scroll.js`: scroll reveal, wipe and parallax (unchanged shared files).
- `assets/shippress-forms.css`, `inc/shippress-forms.php`: optional contact and newsletter forms.

Design notes: `brand.md`, `brand/design-spec.md`, `brand/reference.md`.

License: GPL-2.0-or-later.
