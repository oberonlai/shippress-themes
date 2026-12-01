# Hama Marine

A WordPress block theme for an independent boat chandlery (five languages: en, zh-TW, ja, fr, de). Design notes are in `brand/design-spec.md`; brand facts in `brand.md`.

- Templates: front-page, home (journal), page, page-wide, single, archive, category, tag, search, 404.
- Patterns: `front-hero`, `front-mosaic`, `front-bench`, `front-shelves`, `front-band`, `front-prices`, `front-yard`, `front-journal`, `front-notes`, plus header and footer.
- Scroll effects: `assets/sp-scroll.css|js` (reveal up with stagger, zoom reveal, parallax on the hero chart pane and the medallion band); the hero large pane cross-fades with CSS only.
- Forms: `inc/shippress-forms.php` (dynamic `shippress/form` block; newsletter works without plugins through a disclosed mailto fallback).
