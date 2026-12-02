# Iroha Identity

Iroha Identity is a WordPress theme for a naming and brand identity studio that draws the mark last. The front page opens on a tilted window of printed boards drifting in two lanes, then a client logo row, an asymmetric case wall with lowercase client names, a slate band with a giant ghost word, ruled process rows and a quiet fee table.

## Structure
- `templates/front-page.html`: header, the home page content, footer. The home page is a stack of patterns (`patterns/front-*.php`): hero with the tilted board field and the client logo row, studio intro with counted facts, the case wall, the ghost-word band, process rows, the parallax table photo, the fee table, the studio and people, journal rows with the newsletter box, and the closing brief band.
- `patterns/tpl-*.php`: list, single, search and 404 templates. Inner pages are linked from the navigation.
- `inc/i18n/<lang>.php`: theme strings; `demo-content.json`: sample content.
- `assets/sp-scroll.css`, `assets/sp-scroll.js`: scroll reveal, marquee and parallax (unchanged shared files).
- `assets/shippress-forms.css`, `inc/shippress-forms.php`: optional contact and newsletter forms.

Design notes: `brand.md`, `brand/design-spec.md`, `brand/reference.md`.

License: GPL-2.0-or-later.

## Photography
Twelve high-key studio photographs in `assets/images/` (one shared look: soft north-window daylight on white paper). Client marks are invented SVG shapes in `assets/images/marks/`.

<!-- screenshots:start -->
## Screenshots

<table>
<tr>
<td valign="top"><img src="https://shots.codotx.com/iroha-identity/home-desktop.webp" width="640" alt="Iroha Identity home page on desktop"></td>
<td valign="top"><img src="https://shots.codotx.com/iroha-identity/home-mobile.webp" width="200" alt="Iroha Identity home page on mobile"></td>
</tr>
</table>

- About: [desktop](https://shots.codotx.com/iroha-identity/about-desktop.webp) · [mobile](https://shots.codotx.com/iroha-identity/about-mobile.webp)
- News: [desktop](https://shots.codotx.com/iroha-identity/news-desktop.webp) · [mobile](https://shots.codotx.com/iroha-identity/news-mobile.webp)
- Article: [desktop](https://shots.codotx.com/iroha-identity/article-desktop.webp) · [mobile](https://shots.codotx.com/iroha-identity/article-mobile.webp)
- Category: [desktop](https://shots.codotx.com/iroha-identity/category-desktop.webp) · [mobile](https://shots.codotx.com/iroha-identity/category-mobile.webp)
- Tag: [desktop](https://shots.codotx.com/iroha-identity/tag-desktop.webp) · [mobile](https://shots.codotx.com/iroha-identity/tag-mobile.webp)
- Newsletter: [desktop](https://shots.codotx.com/iroha-identity/newsletter-desktop.webp) · [mobile](https://shots.codotx.com/iroha-identity/newsletter-mobile.webp)
- Contact: [desktop](https://shots.codotx.com/iroha-identity/contact-desktop.webp) · [mobile](https://shots.codotx.com/iroha-identity/contact-mobile.webp)
- Other languages (home page): [zh-TW](https://shots.codotx.com/iroha-identity/zh-TW/home-desktop.webp) · [ja](https://shots.codotx.com/iroha-identity/ja/home-desktop.webp) · [fr](https://shots.codotx.com/iroha-identity/fr/home-desktop.webp) · [de](https://shots.codotx.com/iroha-identity/de/home-desktop.webp)
<!-- screenshots:end -->
