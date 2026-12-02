# Mitsuba Cargo

A ShipPress block theme (type landing) for a fictional Harbourside workshop that opens the first production run of forty electric cargo bikes to neighbourhood shops. This release ships the English home page (one long conversion page with a header menu of real pages (The bike, About, Journal, Contact) and the Reserve pill, and one repeated call to action, "Reserve a bike"); the inner pages and other languages follow.

## Signature
- Hero: a 2.3:1 framed strip window (1px hairline, 12px white mat) beside a heavy Outfit 800 headline, a caps line and one slate-green pill; a three-cell booking bar (run size, from price, deliveries) docked under both. Caption fades in over 0.4s, the photograph settles from 1.04 to 1 over 1.6s.
- Run cards: square, 1px hairline, no shadow; 3:2 photograph, tracked tag, heavy name, grey figure line and a right-aligned More link.
- Photo bands: two full-bleed bands (742px and 620px) with a bottom scrim and a heavy headline bottom-left, parallax on the photograph.
- Pill: the label slides up and a copy comes in from below on hover (0.3s ease), CSS only.
- Motion: sp-scroll parallax on both bands, rise-once reveal with stagger on the cards, count-up figures; all of it respects reduced motion.

## Patterns
`front-hero`, `front-run`, `front-cards`, `front-band1`, `front-reserved`, `front-facts`, `front-band2`, `front-reserve`, `front-waitlist`, header and footer.

## Type and colour
Outfit (headings) and Public Sans (reading), both OFL. Palette: white ground, cool tint #F3F6F5, ink #1E2926, grey #58626E, slate-green #4E615C for pills and tags, deep #36443F, accent #2F6F5E, hairline #D9DFDD.

## Photography
Generated high-key documentary kerbside photographs of one and the same front-box cargo bike (up to 1280px source), no text or logos, no cut-outs.

Reference: https://www.giant-bicycles.com/tw (heavy headline with caps line and a single pill, outlined product cards, full-bleed banner bands). No image, text or logo is reused. See `brand.md` and `brand/`.
