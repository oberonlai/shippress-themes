=== Shokan Studio ===
Contributors: shippress
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A landing theme for an onboarding-email consultancy. The home page opens on a collage hero on a solid sunflower panel: a circle-cropped film-grain photograph with two overlapping prints, three tailed white stamps and a giant ink-gradient 30 in the headline, with a four-card finding row underneath. It continues with tailed sunflower bubbles over deliverable cards, a sticky-photo story of the first thirty days, a dot-grid node map in a framed window, a counted numbers panel, one product proof, a parallax photo band, three offer cards, native question rows and a sunflower request panel. Instrument Sans and Albert Sans, sunflower, ink and white. Sample content in English, Traditional Chinese, Japanese, French and German. WCAG AA colours.

== Description ==

A WordPress block theme from ShipPress (https://github.com/oberonlai/shippress-themes). See README.md for the design notes, templates and patterns.

Shokan Studio is an onboarding-email studio for SaaS products. We print every email from the first thirty days after signup, mark it up by hand, and rewrite the messages that matter. Founded in 2019 by Ines Vidal, the studio at Studio 4, 12 Ropewalk Lane, Harbourside takes four teardowns a month.

== Installation ==

1. Download shokan-studio.zip from https://github.com/oberonlai/shippress-themes/releases/download/themes/shokan-studio.zip
2. In WordPress admin, go to Appearance > Themes > Add New Theme > Upload Theme, choose the zip and click Install Now.
3. Activate Shokan Studio.

On activation the theme sets itself up as a ready-to-use website (inc/demo-import.php): it creates its pages with all their text and images, journal entries with categories and tags, the menu, and sets the front page and posts page. It never changes or deletes anything you wrote, and running it again creates nothing twice.

Languages: the sample content comes in English (demo-content.json), with Traditional Chinese, Japanese, French and German following. The importer uses the `shippress_demo_lang` option (set by ShipPress from its interface language), else the site language.

Optional forms: the contact, request and newsletter pages and the footer use a dynamic form block (inc/shippress-forms.php). Without a form plugin the contact and request pages keep an email button and the newsletter shows an email field with a submit button that opens the visitor's email app with the request ready to send (the theme sends nothing itself). With Contact Form 7 or WPForms (contact), or MailPoet (explicit form ID) or Mailchimp for WP (newsletter), that plugin's form is shown instead. Suggested contact fields: name, email, company, message, consent. Suggested request fields: name, work email, product URL, email tool, who signs up, notes, consent.

Scroll effects: assets/sp-scroll.css and assets/sp-scroll.js (reveal, stagger, count and parallax). They respect prefers-reduced-motion and show everything without JavaScript.

The studio, its people, clients, address, telephone number and prices are fictional.

== Copyright ==

Shokan Studio is distributed under the terms of the GNU GPL v2 or later.
Fonts: Instrument Sans (OFL-1.1), Latin variable; Albert Sans (OFL-1.1), Latin variable; both WOFF2; Noto Sans TC and Noto Sans JP (OFL-1.1), subset to the Traditional Chinese and Japanese sample text; see assets/fonts/.

= Images =

Images: AI-generated for this theme with Grok Build image_gen as film-grain documentary photographs, released under GPL-2.0-or-later / CC0 (no stock images, no real or famous people, no brands; the studio is fictional). No transparent cut-outs are used. All are in assets/images/ (the ones imported into the Media Library are copied in assets/images/demo/).
- assets/images/hero-map-marker.webp (home hero circle: a hand circling one box on a printed lifecycle map)
- assets/images/hero-inbox-proof.webp (home hero print: a printed email with a yellow highlighter stroke)
- assets/images/hero-desk.webp (home hero print: a consultant's desk from above)
- assets/images/finding-welcome.webp (home hero card 1: a phone beside a printed welcome email)
- assets/images/finding-stalled.webp (home hero card 2: a user hesitating at a laptop)
- assets/images/finding-silence.webp (home hero card 3: a phone face down on a sofa cushion)
- assets/images/finding-halfway.webp (home hero card 4: two teammates at one laptop)
- assets/images/deliver-prints.webp (home findings card 1: printed emails in rows)
- assets/images/deliver-markup.webp (home findings card 2: hands annotating a printout)
- assets/images/deliver-walkthrough.webp (home findings card 3: a walkthrough of printouts)
- assets/images/story-dusk.webp (home first thirty days: a founder holding a phone at dusk)
- assets/images/proof-tallyloom.webp (home proof: two people at a table of printed emails)
- assets/images/studio-wall.webp (home parallax band: a studio wall of pinned maps)
- assets/images/request-ines.webp (home request circle: Ines holding a printed map)
- assets/images/demo/deliver-prints.webp (copy of deliver-prints.webp used as a journal featured image in the Media Library; AI-generated, CC0)
- assets/images/demo/finding-silence.webp (copy of finding-silence.webp used as a journal featured image in the Media Library; AI-generated, CC0)
- assets/images/demo/finding-welcome.webp (copy of finding-welcome.webp used as a journal featured image in the Media Library; AI-generated, CC0)
- assets/images/demo/finding-halfway.webp (copy of finding-halfway.webp used as a journal featured image in the Media Library; AI-generated, CC0)
