=== Ashiba College ===
Contributors: shippress
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Ashiba College is a scaffolding and working-at-height training theme for a yard with a nine-metre tower and a classroom ticket. The home page follows one course day from the 07:30 kit check to the 16:30 register, with eight course prices and group booking in plain type. Instrument Serif headlines and documentary photographs carry the pages; Nunito Sans carries the body.

== Description ==

A WordPress block theme from ShipPress (https://github.com/oberonlai/shippress-themes). See README.md for the design notes, templates and patterns.

The front page opens on two documentary photographs meeting on a diagonal, with a giant serif headline lying across the seam, a white pager of the five hours of a course day with a pause disc, and a row of four figures that count up once. Under it come two soft grey notice panels, dated news rows with dark pill chips, the course day on a horizontal hour line, four course cards on a grey band, a two-tone dark band for the tower and the classroom, a parallax standards band, three booking steps in a line and a group enquiry with an intake-letter slot.

Fonts: Instrument Serif (headings, figures and the wordmark), Nunito Sans (reading text, navigation, buttons and forms), Noto Serif TC and Noto Serif JP (Chinese and Japanese headings), all under the SIL Open Font License 1.1.

== Installation ==

1. Download ashiba-college.zip from https://github.com/oberonlai/shippress-themes/releases/download/themes/ashiba-college.zip
2. In WordPress admin, go to Appearance > Themes > Add New Theme > Upload Theme, choose the zip and click Install Now.
3. Activate Ashiba College.

On activation the theme sets itself up as a ready-to-use website (inc/demo-import.php): it creates its pages with their text and images, posts with categories and tags, the menu, and sets the front page and posts page. It never changes or deletes anything you wrote, and running it again creates nothing twice.

Optional forms: the intake letter uses a small dynamic block. With MailPoet or Mailchimp for WP active, their form is shown. Without a plugin it shows a required email field that opens your mail app with the address; you are not subscribed until you send the message.

Scroll effects use the bundled sp-scroll files (assets/sp-scroll.css and assets/sp-scroll.js): parallax on the hero photographs and the standards band, a rise-once reveal with stagger and counting figures. assets/ashiba.js only pauses the hero's hour pager on click. Everything respects prefers-reduced-motion.

Inner pages (patterns inner-*, used with the "Inner page" template): Courses, Course day, Training ground and About open on a two-photo diagonal head with the title across the seam; Courses, Training ground, Group bookings, Tickets and Contact carry grey notice panels; Course day, About, Instructors, Group bookings and Group stories use the two-tone dark band. Courses has the eight-row price list (full width from 782px, stacked below it); Course day and Training ground use a parallax photo band. Contact and Group bookings use the form slot with a mailto fallback; Newsletter has its own page with a required email field that opens your mail app when no form plugin is active.

The college, its people, places and prices are fictional.

== Photographs ==

All photographs are AI-generated for this theme and licensed GPL-2.0-or-later / CC0.

- assets/images/img-01-tower-below.webp (home hero, tower pane); GPL-2.0-or-later / CC0
- assets/images/img-02-register.webp (home hero, register pane); GPL-2.0-or-later / CC0
- assets/images/img-03-kit-check.webp (course day photograph); GPL-2.0-or-later / CC0
- assets/images/img-04-awareness.webp (course card 1); GPL-2.0-or-later / CC0
- assets/images/img-05-rescue.webp (course card 2); GPL-2.0-or-later / CC0
- assets/images/img-06-system-scaffold.webp (course card 4); GPL-2.0-or-later / CC0
- assets/images/img-07-mobile-tower.webp (course card 3); GPL-2.0-or-later / CC0
- assets/images/img-08-tower-yard.webp (tower band photograph); GPL-2.0-or-later / CC0
- assets/images/img-09-classroom.webp (instructor row 1); GPL-2.0-or-later / CC0
- assets/images/img-10-harness-hands.webp (instructor row 2); GPL-2.0-or-later / CC0
- assets/images/img-11-assessment.webp (instructor row 3); GPL-2.0-or-later / CC0
- assets/images/img-12-hall.webp (standards band (parallax)); GPL-2.0-or-later / CC0
- assets/images/img-13-van-gate.webp (book a group); GPL-2.0-or-later / CC0
- assets/images/img-14-kit-room.webp (training ground head, instructor row, contact); GPL-2.0-or-later / CC0
- assets/images/img-15-coupler.webp (about head, instructor row); GPL-2.0-or-later / CC0
- assets/images/img-16-facade-inspection.webp (courses, group bookings, group stories); GPL-2.0-or-later / CC0
- assets/images/img-17-empty-classroom.webp (about head, training ground, newsletter); GPL-2.0-or-later / CC0
- assets/images/demo/post-ticket-assessment.webp (featured image of a sample post, copy of a photograph above); GPL-2.0-or-later / CC0

== Copyright ==

Ashiba College WordPress theme, (C) 2026 ShipPress. Distributed under the terms of the GNU GPL v2 or later. Photographs in assets/images are AI-generated for this theme and released under GPL-2.0-or-later / CC0. Bundled fonts are under the SIL Open Font License 1.1 (see assets/fonts/OFL-*.txt). Fonts: Instrument Serif, Nunito Sans, Noto Serif TC, Noto Serif JP.
