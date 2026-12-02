=== Mitsuba Cargo ===
Contributors: shippress
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Mitsuba Cargo is a block theme for a Harbourside workshop selling its first run of forty electric cargo bikes to neighbourhood shops. The long home page pairs a framed kerb photograph and a booking bar with sections on load, range, and reservation. Figures, prices, hours, and the address at 14 Quay Lane stay identical across the site.

== Description ==

A WordPress block theme from ShipPress (https://github.com/oberonlai/shippress-themes). See README.md for the design notes, templates and patterns.

The front page opens on a framed strip photograph beside a heavy headline, a caps line and one pill, with a three-cell booking bar docked underneath. It continues with a short narrative, three outlined run cards, a full-bleed parallax photo band, ruled reserved-for rows, four first-run figures that count up once with the price list, a second parallax band, three reservation steps in prose beside an FAQ, and a waitlist slot.

Fonts: Outfit (headings, figures and buttons), Public Sans (reading text, navigation and forms) and Noto Sans TC and Noto Sans JP (zh-TW and ja headings, subset), all under the SIL Open Font License 1.1.

== Installation ==

1. Download mitsuba-cargo.zip from https://github.com/oberonlai/shippress-themes/releases/download/themes/mitsuba-cargo.zip
2. In WordPress admin, go to Appearance > Themes > Add New Theme > Upload Theme, choose the zip and click Install Now.
3. Activate Mitsuba Cargo.

On activation the theme sets itself up as a ready-to-use website (inc/demo-import.php): it creates its pages with their text and images, a post with a category and tags, the menu, and sets the front page and posts page. It never changes or deletes anything you wrote, and running it again creates nothing twice.

Optional forms: the waitlist uses a small dynamic block. With MailPoet or Mailchimp for WP active, their form is shown. Without a plugin it shows a required email field that opens your mail app with the address; you are not on the waitlist until you send the message.

Scroll effects use the bundled sp-scroll files (assets/sp-scroll.css and assets/sp-scroll.js): parallax on the two photo bands, a rise-once reveal with stagger on the run cards and counting figures. They respect prefers-reduced-motion.

The workshop, its people, places and prices are fictional.

== Photographs ==

All photographs are AI-generated for this theme and licensed GPL-2.0-or-later / CC0.

- assets/images/hero-kerb-load.webp (home hero strip window); GPL-2.0-or-later / CC0
- assets/images/street-shutter-morning.webp (home kerb run); GPL-2.0-or-later / CC0
- assets/images/card-box-load.webp (run card: load); GPL-2.0-or-later / CC0
- assets/images/card-battery-swap.webp (run card: range); GPL-2.0-or-later / CC0
- assets/images/card-shop-row.webp (run card: reserved for); GPL-2.0-or-later / CC0
- assets/images/band-crates-close.webp (home band one); GPL-2.0-or-later / CC0
- assets/images/row-grocer.webp (reserved-for row: grocers); GPL-2.0-or-later / CC0
- assets/images/row-baker.webp (reserved-for row: bakers); GPL-2.0-or-later / CC0
- assets/images/row-florist.webp (reserved-for row: florists and makers); GPL-2.0-or-later / CC0
- assets/images/band-ride-street.webp (home band two); GPL-2.0-or-later / CC0
- assets/images/reserve-handover.webp (home reservation steps); GPL-2.0-or-later / CC0
- assets/images/about-bench.webp (about page band); GPL-2.0-or-later / CC0
- assets/images/about-workshop.webp (about page header); GPL-2.0-or-later / CC0
- assets/images/bike-side-studio-kerb.webp (the bike page header); GPL-2.0-or-later / CC0
- assets/images/bike-box-detail.webp (the bike page band); GPL-2.0-or-later / CC0
- assets/images/waitlist-shutter.webp (waitlist page header); GPL-2.0-or-later / CC0
- assets/images/demo/post-rounds.webp (sample post featured image); GPL-2.0-or-later / CC0

== Copyright ==

Mitsuba Cargo WordPress theme, Copyright 2026 ShipPress. Licensed under GPL-2.0-or-later. Photographs: see Photographs above. Fonts: see Fonts below.

== Fonts ==

- assets/fonts/outfit-variable-latin.woff2: Outfit, SIL Open Font License 1.1 (assets/fonts/OFL-Outfit.txt)
- assets/fonts/public-sans-variable-latin.woff2: Public Sans, SIL Open Font License 1.1 (assets/fonts/OFL-PublicSans.txt)
- assets/fonts/noto-sans-tc-zh-tw-700.woff2: Noto Sans TC, SIL Open Font License 1.1 (assets/fonts/OFL-NotoSansTC.txt)
- assets/fonts/noto-sans-jp-ja-700.woff2: Noto Sans JP, SIL Open Font License 1.1 (assets/fonts/OFL-NotoSansJP.txt)

== Changelog ==

= 1.0.0 =
* Initial release: English home page.
