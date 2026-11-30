# Shikai Eye Clinic

Shikai Eye Clinic is the site of an eye clinic on the second floor of 31 Orchard Lane in Wrenfield, founded in 2014 by Dr Ines Halvorsen. A first visit is one patient and one doctor from 08:00 to 11:00, and the written result follows by 17:00 the next working day.

## Structure
- `patterns/front-*.php`: case-file hero (tick list, framed window, tilted print, stats row), problem narrative, giant-word symptom rows, mist-band morning, parallax quiet-room band, who reads it with ring figures, case notes, fee table and the Field Notes panel.
- `patterns/header-main.php`, `patterns/footer-main.php`: strip and hairline bar; rounded sheet over a green gradient footer with a circle-mark hours grid.
- `assets/sp-scroll.css`, `assets/sp-scroll.js`: scroll reveal, count and parallax (unchanged shared files).
- `assets/shippress-forms.css`, `inc/shippress-forms.php`: optional newsletter and contact forms (mailto fallback without plugins).
- `inc/i18n/<lang>.php`: theme strings; `demo-content.json`: sample content.

Inner pages: demo content includes short real pages for every menu, pill and footer link (Symptoms with #blurred/#dry/#halos/#floaters anchors, First Visit, Clinicians, Fees & Hours, Access, Book, About, Tests & Care, FAQ, Contact, Field Notes, Privacy); stage 2 expands them.

Navigation: one top menu in the hairline bar; the "Book a first visit" item only shows in the mobile menu. Fonts: Figtree (display) and Nunito Sans (text), both OFL-1.1, listed in `theme-meta.json`.

Design notes: `brand.md`, `brand/design-spec.md`, `brand/reference.md`, `brand/reference-tokens.md`.

License: GPL-2.0-or-later.
