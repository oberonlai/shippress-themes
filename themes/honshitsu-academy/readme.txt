=== Honshitsu Academy ===
Contributors: shippress
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Honshitsu Academy is a twelve-week course for API documentation teams who inherited an unclear reference. Classes run online from a studio at 14 Wijnhaven Quay in Rotterdam, founded in 2019, with live sessions on Tuesday and Thursday. Cohort 7 starts on 11 Feb 2027 and holds 24 seats.

== Description ==

A WordPress block theme from ShipPress (https://github.com/oberonlai/shippress-themes). See brand/design-spec.md for the design notes.

The home page is one long conversion page with an anchor menu and one repeated action, "Preview the syllabus". The first screen has three equal columns: a high-key photograph of a hand marking a printed endpoint list with a red pen (it drifts slowly as you scroll, with a scarlet 12-weeks disc, a pink dot grid and an amber ring at its corner), the three-line headline with one scarlet word, and a white next-cohort card, over a full-width scarlet stats row with three counting figures. It continues with a pale call-to-action strip, four mini module posters (Read, Rewrite, Review, Ship) in four grounds, a short account of why inherited references fail beside a photograph, four outcome cards with scarlet numerals hung on their top edges, a full-width scarlet band with three white week cards and one white button, a drifting photo band with the sample module, two instructors, one fee card with a four-row table, six FAQ cards and a scarlet close with the waitlist form.

Fonts: Manrope (headings, buttons, figures) and Figtree (reading text, labels and forms), under the SIL Open Font License 1.1. Noto Sans TC and Noto Sans JP (bold subsets for the zh-TW and ja sample text) are under the same licence.

== Installation ==

1. Download honshitsu-academy.zip from https://github.com/oberonlai/shippress-themes/releases/download/themes/honshitsu-academy.zip
2. In WordPress admin, go to Appearance > Themes > Add New Theme > Upload Theme, choose the zip and click Install Now.
3. Activate Honshitsu Academy.

On activation the theme sets itself up as a ready-to-use website (inc/demo-import.php): it creates its pages with their text and images, posts with categories and tags, the menu, and sets the front page and posts page. It never changes or deletes anything you wrote, and running it again creates nothing twice.

Optional forms: the waitlist uses a small dynamic block. With MailPoet or Mailchimp for WP active, their form is shown. Without a plugin it shows a required email field that opens your mail app with the address; you are not on the waitlist until you send the message and we reply. The contact page uses Contact Form 7 or WPForms when present and falls back to a mailto button.

Scroll effects use the bundled sp-scroll files (assets/sp-scroll.css and assets/sp-scroll.js): a slow parallax on the hero photograph and the sample band, cards that rise in steps, a zoom pop on the 12-weeks disc and count-up figures. They respect prefers-reduced-motion and show full content without JavaScript.

The academy, its people, places and figures are fictional.

== Photographs ==

All photographs are AI-generated for this theme and licensed GPL-2.0-or-later / CC0.

- assets/images/about-studio.webp; GPL-2.0-or-later / CC0
- assets/images/cohort-room.webp; GPL-2.0-or-later / CC0
- assets/images/contact-window.webp; GPL-2.0-or-later / CC0
- assets/images/curriculum-desk.webp; GPL-2.0-or-later / CC0
- assets/images/hero-hand-redpen.webp; GPL-2.0-or-later / CC0
- assets/images/instructor-maren.webp; GPL-2.0-or-later / CC0
- assets/images/instructor-tomas.webp; GPL-2.0-or-later / CC0
- assets/images/outcome-changelog.webp; GPL-2.0-or-later / CC0
- assets/images/outcome-example-code.webp; GPL-2.0-or-later / CC0
- assets/images/outcome-glossary.webp; GPL-2.0-or-later / CC0
- assets/images/outcome-review-pair.webp; GPL-2.0-or-later / CC0
- assets/images/problem-inherited-docs.webp; GPL-2.0-or-later / CC0
- assets/images/sample-before-after.webp; GPL-2.0-or-later / CC0
- assets/images/sample-workshop.webp; GPL-2.0-or-later / CC0
- assets/images/demo/post-changelog.webp (featured image of a sample post, copy of a photograph above); GPL-2.0-or-later / CC0
- assets/images/demo/post-glossary.webp (featured image of a sample post, copy of a photograph above); GPL-2.0-or-later / CC0
- assets/images/demo/post-quickstart.webp (featured image of a sample post, copy of a photograph above); GPL-2.0-or-later / CC0
- assets/images/demo/post-review-loop.webp (featured image of a sample post, copy of a photograph above); GPL-2.0-or-later / CC0

== Fonts ==

- Manrope and Figtree, Latin subsets, and Noto Sans TC / Noto Sans JP bold subsets (assets/fonts/); SIL Open Font License 1.1.

== Copyright ==

Honshitsu Academy WordPress theme, (C) 2026 ShipPress. Distributed under the terms of the GNU GPL v2 or later. Photographs in assets/images are AI-generated for this theme and released under GPL-2.0-or-later / CC0. Bundled fonts are under the SIL Open Font License 1.1 (see assets/fonts/OFL-*.txt). Fonts: Manrope, Figtree, Noto Sans TC, Noto Sans JP.

== Changelog ==

= 1.0.0 =
* First release.
