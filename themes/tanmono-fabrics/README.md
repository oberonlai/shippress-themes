# Tanmono Fabrics

A quiet serif block theme for an independent fabric and haberdashery shop that cuts cloth from the bolt. See `brand.md` for the brief and `brand/design-spec.md` for the design spec.

## What is in the theme

- **Home**: a full-width photograph window with the name beneath it, a row of four cloth cards, a holed tile mosaic with rose-grey hover masks, the cutting steps over a drifting photograph, who the shop cuts for, a price-per-metre table, the counter, the journal and the Cloth Letter.
- **Inner pages** (demo content): Cloths (spec catalogue of seven cloths), About, Visit (address, hours, contact form slot), The Cloth Letter (subscribe page) and the Journal posts page. The main menu links to these pages.
- **Templates**: front page, page, single, archive, category, tag, search, home (posts page) and 404.
- **Type**: Cormorant Garamond for the wordmark and headings, EB Garamond for text. Traditional Chinese and Japanese headings use Noto Serif TC and Noto Serif JP. All fonts are bundled (OFL) and loaded through `theme.json`, so the editor and the front end match.
- **Motion**: gentle scroll effects from the shared `sp-scroll` set (parallax on the photograph windows, zoom reveal on tiles). Everything is in its final state with reduced motion, without JavaScript and inside the editor.
- **Forms**: contact and newsletter use the shared form slot. With Contact Form 7, WPForms, MailPoet or Mailchimp for WP active they render the plugin form; without a plugin they fall back to a mail link.
- **WooCommerce**: optional. Without it the Cloths page lists the same cloths with their prices and orders go by email.

## Demo content

Activating the theme imports the pages, three journal posts and the main menu from `demo-content.json`. All names, places and figures are fictional.
