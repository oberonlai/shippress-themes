# Keisan Actuaries

Keisan Actuaries is an independent actuarial consultancy theme for a single conversion page and the pages around an engagement brief. Founded-firm facts, fixed fees and a calm documentary photo style are built in. The landing page runs from advice and the brief through fees, the team and a request, in English, Traditional Chinese, Japanese, French and German.

## Structure
- `patterns/front-*.php`: strip hero (framed parallax photo, headline beside it, three frosted cards docked on the photo), lede, who we advise rows, four counting facts, plum wedge band, parallax room band, fixed-fee table, people snap row with notes, aurora request panel with the subscribe slot.
- `demo-content.json` pages: about, engagements, fees, newsletter, request a brief, privacy, terms, thanks and the Notes posts page, so every menu link resolves.
- `assets/sp-scroll.css`, `assets/sp-scroll.js`: scroll reveal, count and parallax (unchanged shared files).
- `assets/shippress-forms.css`, `inc/shippress-forms.php`: optional contact and newsletter forms (mailto fallback without plugins).
- `inc/i18n/<lang>.php`: theme strings; `demo-content.json`: sample content.

Navigation: one top menu of anchors plus a single request button. Fonts: Onest (display) and Public Sans (text), both OFL-1.1, listed in `theme-meta.json`.

Design notes: `brand.md`, `brand/design-spec.md`, `brand/reference.md`.

License: GPL-2.0-or-later.
