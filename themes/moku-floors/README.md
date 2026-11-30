# Moku Floors

Moku Floors is a WordPress theme for an independent wood flooring showroom at 14 Coopers Row, Halden Wharf. It sets out eight species, daylight-table visits, room measures and fitting prices in plain language, with film-grain photographs of the showroom and the rooms it lays. Maren Holt founded the showroom in 2013.

## Structure
- `patterns/front-*.php`: hero (solid white panel with board cards beside a tall photograph, info bar), story, arc band with outline-label tiles, offset wide photo with four rooms, species catalogue, room plan with five stages, who we lay for, price rows, journal rows, visit band with the Floor Notes slot.
- `demo-content.json`: pages (about, species, visit, measure, fitting, rooms, prices, care, contact, Floor Notes, Journal) and three journal posts, so every menu link resolves.
- `assets/sp-scroll.css`, `assets/sp-scroll.js`: scroll reveal, count and parallax (unchanged shared files). `assets/js/mk-hero.js`: board cards and photo cross-fade on click and timer.
- `assets/shippress-forms.css`, `inc/shippress-forms.php`: optional contact and newsletter forms (mailto fallback without plugins).
- `inc/i18n/<lang>.php`: theme strings; `demo-content.json`: sample content.

Navigation: one top menu plus a single "Book a visit" pill. Fonts: Schibsted Grotesk (display) and Manrope (text), both OFL-1.1, listed in `theme-meta.json`.

Design notes: `brand.md`, `brand/design-spec.md`, `brand/reference.md`.

License: GPL-2.0-or-later.

<!-- screenshots:start -->
## Screenshots

<table>
<tr>
<td valign="top"><img src="https://shots.codotx.com/moku-floors/home-desktop.webp" width="640" alt="Moku Floors home page on desktop"></td>
<td valign="top"><img src="https://shots.codotx.com/moku-floors/home-mobile.webp" width="200" alt="Moku Floors home page on mobile"></td>
</tr>
</table>

- About: [desktop](https://shots.codotx.com/moku-floors/about-desktop.webp) · [mobile](https://shots.codotx.com/moku-floors/about-mobile.webp)
- News: [desktop](https://shots.codotx.com/moku-floors/news-desktop.webp) · [mobile](https://shots.codotx.com/moku-floors/news-mobile.webp)
- Article: [desktop](https://shots.codotx.com/moku-floors/article-desktop.webp) · [mobile](https://shots.codotx.com/moku-floors/article-mobile.webp)
- Category: [desktop](https://shots.codotx.com/moku-floors/category-desktop.webp) · [mobile](https://shots.codotx.com/moku-floors/category-mobile.webp)
- Tag: [desktop](https://shots.codotx.com/moku-floors/tag-desktop.webp) · [mobile](https://shots.codotx.com/moku-floors/tag-mobile.webp)
- Newsletter: [desktop](https://shots.codotx.com/moku-floors/newsletter-desktop.webp) · [mobile](https://shots.codotx.com/moku-floors/newsletter-mobile.webp)
- Contact: [desktop](https://shots.codotx.com/moku-floors/contact-desktop.webp) · [mobile](https://shots.codotx.com/moku-floors/contact-mobile.webp)
- Other languages (home page): [zh-TW](https://shots.codotx.com/moku-floors/zh-TW/home-desktop.webp) · [ja](https://shots.codotx.com/moku-floors/ja/home-desktop.webp) · [fr](https://shots.codotx.com/moku-floors/fr/home-desktop.webp) · [de](https://shots.codotx.com/moku-floors/de/home-desktop.webp)
<!-- screenshots:end -->
