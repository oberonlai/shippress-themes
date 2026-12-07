=== Nedan Partners ===
Contributors: shippress
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Nedan Partners is a calm business theme for a pricing studio that works with bootstrapped software founders. The home page moves from a documentary photograph and a slate panel through six weeks of method, three client cases and a single diagnostic fee. Notes carry short essays, and the monthly price note is one email on the first Monday of each month.

== Description ==

A WordPress block theme from ShipPress (https://github.com/oberonlai/shippress-themes). See README.md for the design notes, templates and patterns.

The home page opens on a documentary photograph that bleeds off the left edge beside a solid slate panel carrying the practice name, a two-line promise and one booking button; a smaller second photograph floats over the panel corner and a six-week engagement timeline is drawn under both on a softly glowing ground. It continues with the problem as a photograph, a text column and a second photograph at a different height, the six weeks as four tall outline cells that run off the right edge in a horizontal scroller, three ruled case rows beside a sticky label and a parallax photograph, a slate band with a sliding ghost phrase and a quote, one diagnostic with its price, and note rows with a monthly price note signup. A small fixed chip links to the latest note.

Fonts: Manrope (headings, wordmark, prices and cell titles), Public Sans (reading text, buttons and forms), Noto Sans TC and Noto Sans JP (subsets of the Traditional Chinese and Japanese headings), under the SIL Open Font License 1.1.

== Installation ==

1. Download nedan-partners.zip from https://github.com/oberonlai/shippress-themes/releases/download/themes/nedan-partners.zip
2. In WordPress admin, go to Appearance > Themes > Add New Theme > Upload Theme, choose the zip and click Install Now.
3. Activate Nedan Partners.

On activation the theme sets itself up as a ready-to-use website (inc/demo-import.php): it creates its pages with their text and images, posts with categories and tags, the menu, and sets the front page and posts page. It never changes or deletes anything you wrote, and running it again creates nothing twice.

Optional forms: the home and newsletter signups use a small dynamic block. With MailPoet or Mailchimp for WP active, their form is shown. Without a plugin the signup shows a required email field that opens your mail app with the address; you are not subscribed until you send the message.

Scroll effects use the bundled sp-scroll files (assets/sp-scroll.css and assets/sp-scroll.js): a slow parallax on the hero and case photographs, rising rows and track, and a sliding ghost phrase. They respect prefers-reduced-motion and show everything without JavaScript. assets/np-track.js only handles the arrow buttons of the cell track.

WooCommerce: support is declared, nothing in the theme needs it.

== Images ==

All photographs were generated with AI for this theme and are released under CC0 / GPL-2.0-or-later.

- assets/images/k1.webp (home hero, parallax photograph); GPL-2.0-or-later / CC0
- assets/images/k2.webp (home hero, small floating photograph); GPL-2.0-or-later / CC0
- assets/images/a1.webp (home problem, left photograph); GPL-2.0-or-later / CC0
- assets/images/a2.webp (home problem, right photograph); GPL-2.0-or-later / CC0
- assets/images/c1.webp (home cases, sticky column photograph with parallax); GPL-2.0-or-later / CC0
- assets/images/c2.webp (home case row 1: Hollis on a sofa); GPL-2.0-or-later / CC0
- assets/images/c3.webp (home case row 2); GPL-2.0-or-later / CC0
- assets/images/c4.webp (home case row 3); GPL-2.0-or-later / CC0
- assets/images/d1.webp (home diagnostic); GPL-2.0-or-later / CC0
- assets/images/o1.webp (About and Team heads, Team band, Notes head); GPL-2.0-or-later / CC0
- assets/images/t1.webp (Team head, About row, Cases row); GPL-2.0-or-later / CC0
- assets/images/f1.webp (Contact head); GPL-2.0-or-later / CC0
- assets/images/demo/n1.webp (sample post 1 featured image); GPL-2.0-or-later / CC0
- assets/images/demo/n2.webp (sample post 2 featured image); GPL-2.0-or-later / CC0
- assets/images/demo/n3.webp (sample post 3 featured image); GPL-2.0-or-later / CC0
- assets/images/demo/n4.webp (sample post 4 featured image); GPL-2.0-or-later / CC0

== Changelog ==

= 1.0.0 =
* First release: home page and inner pages (About, Method, Diagnostic, Fees, Cases, Team, FAQ, Contact, Newsletter, Privacy, Notes, one article), English.

== Copyright ==

Nedan Partners, (C) 2026 ShipPress, licensed under GPL-2.0-or-later.
Manrope, Public Sans, Noto Sans TC and Noto Sans JP are under the SIL Open Font License 1.1 (see assets/fonts). Photographs are AI-generated, CC0.
