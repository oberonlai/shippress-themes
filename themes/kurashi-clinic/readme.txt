=== Kurashi Clinic ===
Contributors: shippress
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Kurashi Clinic is a neighbourhood occupational therapy theme for a step-free clinic at 2 Lantern Row, Westmere, founded in 2014. The home page leads with a kitchen-bench photograph, today's three rooms, and seven practice rooms set up like home. Copy covers the first visit, fees, eight therapists and four stories in plain language, with no promised outcomes.

== Description ==

A WordPress block theme from ShipPress (https://github.com/oberonlai/shippress-themes). See README.md for the design notes, templates and patterns.

The front page opens on a split screen: a film-grain photograph at the left (slow parallax), the headline on a solid pale panel at the right, a solid slate "Today's rooms" box with an attached ink vertical tab docked at the photo's foot, and a day timeline under a two-tone half rule. The same photograph returns blurred as a parallax ground behind seven framed room tiles around an open centred title. Below: a narrow narrative column, five edge-to-edge photo columns with vertical captions, the first visit as timed prose beside a framed photograph, a journal feed around a vertical headline, three plain lists, a slate quick-link band and a write-and-letter band.

Inner pages carry the same signature: a split head (photograph left, title on a solid panel, a docked slate box with an ink vertical tab) on Rooms, Who we see, First visit, Fees, Therapists, About, Book and Contact; framed tiles around an open title on Rooms, Who we see, First visit and About; and a blurred parallax ground behind the tiles, the people rows and the stories. Fees carries a full-width price table that stacks on phones. Pages use the Wide page template, which leaves the heading to the page content.

Fonts: Onest (headings, navigation, labels) and Public Sans (reading text, forms), plus Noto Sans TC and Noto Sans JP subsets for the Traditional Chinese and Japanese texts, all under the SIL Open Font License 1.1.

== Installation ==

1. Download kurashi-clinic.zip from https://github.com/oberonlai/shippress-themes/releases/download/themes/kurashi-clinic.zip
2. In WordPress admin, go to Appearance > Themes > Add New Theme > Upload Theme, choose the zip and click Install Now.
3. Activate Kurashi Clinic.

On activation the theme sets itself up as a ready-to-use website (inc/demo-import.php): it creates its pages with their text and images, posts with a category and tags, the menu, and sets the front page and posts page. It never changes or deletes anything you wrote, and running it again creates nothing twice.

Optional forms: the letter signup on the front page and the newsletter page use a small dynamic block. With MailPoet or Mailchimp for WP active, their form is shown. Without a plugin it shows a required email field that opens your mail app with the address; you are not on the list until you send the message. With Contact Form 7 or WPForms active the contact and booking pages show the first form.

Scroll effects use the bundled sp-scroll files (assets/sp-scroll.css and assets/sp-scroll.js): parallax layers (the hero photograph and the blurred grounds on the home page, Rooms, Who we see, First visit, About, Therapists and Stories), a rise-once reveal with stagger and a wipe on the half rule. They respect prefers-reduced-motion.

The clinic, its people, places and prices are fictional.

== Photographs ==

All photographs are AI-generated for this theme and licensed GPL-2.0-or-later / CC0.

- assets/images/img-01.webp (home photograph 01); GPL-2.0-or-later / CC0
- assets/images/img-02.webp (home photograph 02); GPL-2.0-or-later / CC0
- assets/images/img-03.webp (home photograph 03); GPL-2.0-or-later / CC0
- assets/images/img-04.webp (home photograph 04); GPL-2.0-or-later / CC0
- assets/images/img-05.webp (home photograph 05); GPL-2.0-or-later / CC0
- assets/images/img-06.webp (home photograph 06); GPL-2.0-or-later / CC0
- assets/images/img-07.webp (home photograph 07); GPL-2.0-or-later / CC0
- assets/images/img-08.webp (home photograph 08); GPL-2.0-or-later / CC0
- assets/images/img-09.webp (home photograph 09); GPL-2.0-or-later / CC0
- assets/images/img-10.webp (home photograph 10); GPL-2.0-or-later / CC0
- assets/images/img-11.webp (home photograph 11); GPL-2.0-or-later / CC0
- assets/images/img-12.webp (home photograph 12); GPL-2.0-or-later / CC0
- assets/images/img-13.webp (home photograph 13); GPL-2.0-or-later / CC0
- assets/images/img-14.webp (home photograph 14); GPL-2.0-or-later / CC0
- assets/images/img-15.webp (home photograph 15); GPL-2.0-or-later / CC0
- assets/images/img-16.webp (home photograph 16); GPL-2.0-or-later / CC0
- assets/images/img-17.webp (home photograph 17); GPL-2.0-or-later / CC0
- assets/images/ground-kitchen.webp (blurred derivative of img-01, parallax ground); GPL-2.0-or-later / CC0
- assets/images/ground-who.webp (blurred derivative of img-13, parallax ground on an inner page); GPL-2.0-or-later / CC0
- assets/images/ground-visit.webp (blurred derivative of img-14, parallax ground on an inner page); GPL-2.0-or-later / CC0
- assets/images/ground-about.webp (blurred derivative of img-17, parallax ground on an inner page); GPL-2.0-or-later / CC0
- assets/images/ground-therapists.webp (blurred derivative of img-18, parallax ground on an inner page); GPL-2.0-or-later / CC0
- assets/images/ground-stories.webp (blurred derivative of img-15, parallax ground on an inner page); GPL-2.0-or-later / CC0
- assets/images/img-18.webp (clinic front, inner pages); GPL-2.0-or-later / CC0
- assets/images/demo/post-stair.webp (featured image of a sample post, copy of a photograph); GPL-2.0-or-later / CC0
- assets/images/demo/post-hand.webp (featured image of a sample post, copy of a photograph); GPL-2.0-or-later / CC0
- assets/images/demo/post-visit.webp (featured image of a sample post, copy of a photograph); GPL-2.0-or-later / CC0
- assets/images/demo/post-hours.webp (featured image of a sample post, copy of a photograph); GPL-2.0-or-later / CC0

== Copyright ==

Kurashi Clinic WordPress Theme, (C) 2026 ShipPress
Kurashi Clinic is distributed under the terms of the GNU GPL v2 or later.

== Changelog ==
= 1.0.2 =
* Fix dead links: the stat tiles of the sample content linked to #main, an id the template no longer has since 1.0.1. They now link to the main element (#wp--skip-link--target).

= 1.0.1 =
* Fix dead link: the wide page template gave its main element a fixed id, so the skip-to-content link (#wp--skip-link--target) pointed at nothing on inner pages. The id is now added by WordPress, like on the front page.

= 1.0.0 =
* First release.
