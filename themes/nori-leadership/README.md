# Nori Leadership

Nori Leadership is a WordPress theme for a leadership coach who works with first-time managers. It sets out the coaching arc, who she sees, how a first conversation runs, the ninety days of practice, fees and the studio. The front page leads with a film-grain photograph of a coach and a new manager, an ink panel and a sawtooth timeline.

## Structure
- `templates/front-page.html`: header, the home page content, footer. The home page is a stack of patterns (`patterns/front-*.php`): split hero with the sawtooth timeline, intro statement, people rows, the ink chapter, the parallax room, the ninety-day ledger, the green triangle band, fees, the coach, the journal list with the newsletter box and the closing call to action.
- `patterns/tpl-*.php`: list and single templates. Inner pages (who she sees, first conversation, ninety days, fees, coaches, about, newsletter, contact) are linked from the navigation; their full layouts follow in the inner-page step.
- `inc/i18n/<lang>.php`: theme strings; `demo-content.json`: sample content (English for now).
- `assets/sp-scroll.css`, `assets/sp-scroll.js`: scroll reveal and parallax (unchanged shared files).
- `assets/shippress-forms.css`, `inc/shippress-forms.php`: optional contact and newsletter forms.

Design notes: `brand.md`, `brand/design-spec.md`, `brand/reference.md`.

License: GPL-2.0-or-later.

## Photography
Twelve film-grain photographs in `assets/images/` (one shared look: documentary 35mm, slightly desaturated, soft window light). The coach portrait and the hero coach are the same person. Photographs get a slight desaturation and a fine grain layer in CSS (no text added by CSS).

<!-- screenshots:start -->
## Screenshots

<table>
<tr>
<td valign="top"><img src="https://shots.codotx.com/nori-leadership/home-desktop.webp" width="640" alt="Nori Leadership home page on desktop"></td>
<td valign="top"><img src="https://shots.codotx.com/nori-leadership/home-mobile.webp" width="200" alt="Nori Leadership home page on mobile"></td>
</tr>
</table>

- About: [desktop](https://shots.codotx.com/nori-leadership/about-desktop.webp) · [mobile](https://shots.codotx.com/nori-leadership/about-mobile.webp)
- News: [desktop](https://shots.codotx.com/nori-leadership/news-desktop.webp) · [mobile](https://shots.codotx.com/nori-leadership/news-mobile.webp)
- Article: [desktop](https://shots.codotx.com/nori-leadership/article-desktop.webp) · [mobile](https://shots.codotx.com/nori-leadership/article-mobile.webp)
- Category: [desktop](https://shots.codotx.com/nori-leadership/category-desktop.webp) · [mobile](https://shots.codotx.com/nori-leadership/category-mobile.webp)
- Tag: [desktop](https://shots.codotx.com/nori-leadership/tag-desktop.webp) · [mobile](https://shots.codotx.com/nori-leadership/tag-mobile.webp)
- Newsletter: [desktop](https://shots.codotx.com/nori-leadership/newsletter-desktop.webp) · [mobile](https://shots.codotx.com/nori-leadership/newsletter-mobile.webp)
- Contact: [desktop](https://shots.codotx.com/nori-leadership/contact-desktop.webp) · [mobile](https://shots.codotx.com/nori-leadership/contact-mobile.webp)
- Other languages (home page): [zh-TW](https://shots.codotx.com/nori-leadership/zh-TW/home-desktop.webp) · [ja](https://shots.codotx.com/nori-leadership/ja/home-desktop.webp) · [fr](https://shots.codotx.com/nori-leadership/fr/home-desktop.webp) · [de](https://shots.codotx.com/nori-leadership/de/home-desktop.webp)
<!-- screenshots:end -->
