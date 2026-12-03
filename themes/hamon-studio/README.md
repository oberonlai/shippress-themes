# Hamon Studio

Hamon Studio — a block theme for a one-room founder-portrait studio. A film-grain photograph flush to the left edge at 60 per cent with a tiny rotated caps label, a flat olive-grey panel at 40 per cent holding a light Fraunces headline, a booking bar of three hairline cells and one lamp-amber request cell, a contact sheet with frame numbers and grain, centred serif plan blocks in a 2 by 2 grid, a slow-drifting full-width room photograph, five hairline time rows and a single request-a-date band. Fraunces for headings, Nunito Sans for reading. Sample content in English. Works without WooCommerce.

## Structure
- `patterns/front-*.php`: the ten home sections (hero, intro, sheet, plans, room, day, story, studio, notes, close); `booking-bar.php` is shared.
- `patterns/page-*.php`: request a date, newsletter and contact (form slots); `tpl-*.php`: archive, single, search, 404.
- `inc/i18n/<lang>.php`: theme strings; `demo-content.json`: sample content.
- `assets/sp-scroll.*`: shared scroll reveal and parallax (copied unchanged); `inc/shippress-forms.php`: optional forms.
- Photos: `assets/images/` (AI-generated, GPL-2.0-or-later / CC0). See `readme.txt`.

Design notes: `brand.md`, `brand/design-spec.md`, `brand/reference.md`.

License: GPL-2.0-or-later.

<!-- screenshots:start -->
## Screenshots

<table>
<tr>
<td valign="top"><img src="https://shots.codotx.com/hamon-studio/home-desktop.webp" width="640" alt="Hamon Studio home page on desktop"></td>
<td valign="top"><img src="https://shots.codotx.com/hamon-studio/home-mobile.webp" width="200" alt="Hamon Studio home page on mobile"></td>
</tr>
</table>

- About: [desktop](https://shots.codotx.com/hamon-studio/about-desktop.webp) · [mobile](https://shots.codotx.com/hamon-studio/about-mobile.webp)
- News: [desktop](https://shots.codotx.com/hamon-studio/news-desktop.webp) · [mobile](https://shots.codotx.com/hamon-studio/news-mobile.webp)
- Article: [desktop](https://shots.codotx.com/hamon-studio/article-desktop.webp) · [mobile](https://shots.codotx.com/hamon-studio/article-mobile.webp)
- Category: [desktop](https://shots.codotx.com/hamon-studio/category-desktop.webp) · [mobile](https://shots.codotx.com/hamon-studio/category-mobile.webp)
- Tag: [desktop](https://shots.codotx.com/hamon-studio/tag-desktop.webp) · [mobile](https://shots.codotx.com/hamon-studio/tag-mobile.webp)
- Newsletter: [desktop](https://shots.codotx.com/hamon-studio/newsletter-desktop.webp) · [mobile](https://shots.codotx.com/hamon-studio/newsletter-mobile.webp)
- Contact: [desktop](https://shots.codotx.com/hamon-studio/contact-desktop.webp) · [mobile](https://shots.codotx.com/hamon-studio/contact-mobile.webp)
- Other languages (home page): [zh-TW](https://shots.codotx.com/hamon-studio/zh-TW/home-desktop.webp) · [ja](https://shots.codotx.com/hamon-studio/ja/home-desktop.webp) · [fr](https://shots.codotx.com/hamon-studio/fr/home-desktop.webp) · [de](https://shots.codotx.com/hamon-studio/de/home-desktop.webp)
<!-- screenshots:end -->
