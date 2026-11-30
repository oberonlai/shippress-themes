=== Keikan Planning ===
Contributors: shippress
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Keikan Planning is an independent town planning consultancy founded in 2014 at 14 Calder Street, Westmere. The theme is a single long page for requesting a pre-application note, with pages for the practice, the note, fees, field notes and The Site Read letter. The voice is calm and specific, and the photographs show people reading streets and plans.

== Description ==

A WordPress block theme from ShipPress (https://github.com/oberonlai/shippress-themes). See README.md for the design notes, templates and patterns.

The front page opens on a split screen: the headline on white at the left, a documentary photograph bleeding off the right edge that slowly cross-fades between two stills, and a three-cell hairline booking strip directly under the photo that carries the one request link. Every heading has a caps label with a trailing sky hairline. A tall flat wisteria-grey card sits beside a hairline-boxed grid, a street photograph drifts in a parallax band, three case cards run past the right edge, and the fees sit in a plain table.

Fonts: Instrument Sans (headings, labels, navigation, prices) and Public Sans (reading text, captions, tables and forms), plus Noto Sans TC and Noto Sans JP subsets for the Traditional Chinese and Japanese texts, all under the SIL Open Font License 1.1.

== Installation ==

1. Download keikan-planning.zip from https://github.com/oberonlai/shippress-themes/releases/download/themes/keikan-planning.zip
2. In WordPress admin, go to Appearance > Themes > Add New Theme > Upload Theme, choose the zip and click Install Now.
3. Activate Keikan Planning.

On activation the theme sets itself up as a ready-to-use website (inc/demo-import.php): it creates its pages with their text and images, posts with a category and tags, the menu, and sets the front page and posts page. It never changes or deletes anything you wrote, and running it again creates nothing twice.

Pages: home, about, the pre-application note, fees and process, field notes (posts page), request a note, The Site Read letter, privacy, terms and thanks, plus one sample post. The about page has a second parallax street band.

Optional forms: the request page and the letter signup (page and footer) use a small dynamic block. With Contact Form 7 or WPForms active the request page shows the first form; suggested fields: name, email, site address, what you want to build (textarea), project type (select: home extension, new homes, change of use, other), a checkbox "I understand this is advice, not a decision" and submit. Without a plugin it keeps an email button. The letter signup in the footer uses the same block. With MailPoet or Mailchimp for WP active, their form is shown. Without a plugin it shows a required email field that opens your mail app with the address; you are not on the list until you send the message.

Scroll effects use the bundled sp-scroll files (assets/sp-scroll.css and assets/sp-scroll.js): a parallax street band, a rise-once reveal and a stagger. They respect prefers-reduced-motion. The hero cross-fade is plain CSS and can be paused with the toggle under the photo.

The practice, its people, places and prices are fictional.

== Photographs ==

All photographs are AI-generated for this theme and licensed GPL-2.0-or-later / CC0.

- assets/images/p01-hero-plan.webp (home hero still 1); GPL-2.0-or-later / CC0
- assets/images/p02-hero-survey.webp (home hero still 2); GPL-2.0-or-later / CC0
- assets/images/p03-pavement.webp (practice intro); GPL-2.0-or-later / CC0
- assets/images/p04-note-open.webp (note card); GPL-2.0-or-later / CC0
- assets/images/p05-street-wide.webp (parallax street band); GPL-2.0-or-later / CC0
- assets/images/p06-tape-kerb.webp (note grid, part 01); GPL-2.0-or-later / CC0
- assets/images/p07-zoning-map.webp (note grid, part 02); GPL-2.0-or-later / CC0
- assets/images/p08-rear-lane.webp (note grid, part 03); GPL-2.0-or-later / CC0
- assets/images/p09-tracing.webp (note grid, part 04); GPL-2.0-or-later / CC0
- assets/images/p11-corner-shop.webp (case 1); GPL-2.0-or-later / CC0
- assets/images/p12-rear-extension.webp (case 2); GPL-2.0-or-later / CC0
- assets/images/p13-warehouse.webp (case 3); GPL-2.0-or-later / CC0
- assets/images/p14-client-table.webp (how a request runs); GPL-2.0-or-later / CC0
- assets/images/p10-studio.webp (about page header); GPL-2.0-or-later / CC0
- assets/images/p15-desk.webp (request page header); GPL-2.0-or-later / CC0
- assets/images/p16-plan-sheets.webp (letter page header); GPL-2.0-or-later / CC0
- assets/images/p17-model.webp (note page header); GPL-2.0-or-later / CC0
- assets/images/demo/post-corner.webp (featured image of a sample post, copy of a home photograph); GPL-2.0-or-later / CC0
- assets/images/demo/post-rear.webp (featured image of a sample post, copy of a home photograph); GPL-2.0-or-later / CC0
- assets/images/demo/post-warehouse.webp (featured image of a sample post, copy of a home photograph); GPL-2.0-or-later / CC0

== Copyright ==
Keikan Planning WordPress Theme, (C) ShipPress
Keikan Planning is distributed under the terms of the GNU GPL v2 or later.
Instrument Sans, Public Sans, Noto Sans TC and Noto Sans JP are licensed under the SIL Open Font License 1.1 (assets/fonts/OFL-*.txt).
