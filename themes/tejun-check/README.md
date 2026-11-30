# Tejun Check

Tejun Check is an early-access site for a tablet app that opens every factory shift from the same checklist. A default walk is twelve checks in six groups, about four minutes per line, in five languages. The spring 2027 pilot covers 24 sites from 1 March 2027, and the studio is at 3 Kiln Street, Eastmoor.

## Structure
- `patterns/front-*.php`: split hero on a solid panel standing on a giant arc with a stats row, why-one-list narrative on an arc seam, tick-square checks sheet, three prose step cards, parallax floor band, role tabs over a dotted three-column sheet, terms table, pilot notes, dark question chips and the early-access close on a giant arc.
- `assets/sp-scroll.css`, `assets/sp-scroll.js`: scroll reveal and parallax (unchanged shared files).
- `assets/shippress-forms.css`, `inc/shippress-forms.php`: optional newsletter and contact forms (mailto fallback without plugins).
- `inc/i18n/<lang>.php`: theme strings; `demo-content.json`: sample content.

Navigation: one top menu (in-page anchors plus an "Ask for early access" item that only shows in the mobile overlay and below 1200 px) in a white slab docked at the top. Fonts: Outfit (display) and Source Sans 3 (text), both OFL-1.1, listed in `theme-meta.json`.

Design notes: `brand.md`, `brand/design-spec.md`, `brand/reference.md`.

License: GPL-2.0-or-later.

<!-- screenshots:start -->
## Screenshots

<table>
<tr>
<td valign="top"><img src="https://shots.codotx.com/tejun-check/home-desktop.webp" width="640" alt="Tejun Check home page on desktop"></td>
<td valign="top"><img src="https://shots.codotx.com/tejun-check/home-mobile.webp" width="200" alt="Tejun Check home page on mobile"></td>
</tr>
</table>

- About: [desktop](https://shots.codotx.com/tejun-check/about-desktop.webp) · [mobile](https://shots.codotx.com/tejun-check/about-mobile.webp)
- News: [desktop](https://shots.codotx.com/tejun-check/news-desktop.webp) · [mobile](https://shots.codotx.com/tejun-check/news-mobile.webp)
- Article: [desktop](https://shots.codotx.com/tejun-check/article-desktop.webp) · [mobile](https://shots.codotx.com/tejun-check/article-mobile.webp)
- Category: [desktop](https://shots.codotx.com/tejun-check/category-desktop.webp) · [mobile](https://shots.codotx.com/tejun-check/category-mobile.webp)
- Tag: [desktop](https://shots.codotx.com/tejun-check/tag-desktop.webp) · [mobile](https://shots.codotx.com/tejun-check/tag-mobile.webp)
- Newsletter: [desktop](https://shots.codotx.com/tejun-check/newsletter-desktop.webp) · [mobile](https://shots.codotx.com/tejun-check/newsletter-mobile.webp)
- Contact: [desktop](https://shots.codotx.com/tejun-check/contact-desktop.webp) · [mobile](https://shots.codotx.com/tejun-check/contact-mobile.webp)
- Other languages (home page): [zh-TW](https://shots.codotx.com/tejun-check/zh-TW/home-desktop.webp) · [ja](https://shots.codotx.com/tejun-check/ja/home-desktop.webp) · [fr](https://shots.codotx.com/tejun-check/fr/home-desktop.webp) · [de](https://shots.codotx.com/tejun-check/de/home-desktop.webp)
<!-- screenshots:end -->
