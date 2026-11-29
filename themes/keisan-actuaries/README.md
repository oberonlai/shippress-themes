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

<!-- screenshots:start -->
## Screenshots

<table>
<tr>
<td valign="top"><img src="https://shots.codotx.com/keisan-actuaries/home-desktop.webp" width="640" alt="Keisan Actuaries home page on desktop"></td>
<td valign="top"><img src="https://shots.codotx.com/keisan-actuaries/home-mobile.webp" width="200" alt="Keisan Actuaries home page on mobile"></td>
</tr>
</table>

- About: [desktop](https://shots.codotx.com/keisan-actuaries/about-desktop.webp) · [mobile](https://shots.codotx.com/keisan-actuaries/about-mobile.webp)
- News: [desktop](https://shots.codotx.com/keisan-actuaries/news-desktop.webp) · [mobile](https://shots.codotx.com/keisan-actuaries/news-mobile.webp)
- Article: [desktop](https://shots.codotx.com/keisan-actuaries/article-desktop.webp) · [mobile](https://shots.codotx.com/keisan-actuaries/article-mobile.webp)
- Category: [desktop](https://shots.codotx.com/keisan-actuaries/category-desktop.webp) · [mobile](https://shots.codotx.com/keisan-actuaries/category-mobile.webp)
- Tag: [desktop](https://shots.codotx.com/keisan-actuaries/tag-desktop.webp) · [mobile](https://shots.codotx.com/keisan-actuaries/tag-mobile.webp)
- Newsletter: [desktop](https://shots.codotx.com/keisan-actuaries/newsletter-desktop.webp) · [mobile](https://shots.codotx.com/keisan-actuaries/newsletter-mobile.webp)
- Contact: [desktop](https://shots.codotx.com/keisan-actuaries/contact-desktop.webp) · [mobile](https://shots.codotx.com/keisan-actuaries/contact-mobile.webp)
- Other languages (home page): [zh-TW](https://shots.codotx.com/keisan-actuaries/zh-TW/home-desktop.webp) · [ja](https://shots.codotx.com/keisan-actuaries/ja/home-desktop.webp) · [fr](https://shots.codotx.com/keisan-actuaries/fr/home-desktop.webp) · [de](https://shots.codotx.com/keisan-actuaries/de/home-desktop.webp)
<!-- screenshots:end -->
