# Reference (stage 1 draft)
Main: https://www.nuno.com/ (quiet textile company; full-width film still of a working cloth-printing table, brush logo and "Scroll down" below it, then a loose mosaic of square and 2:1 photos that rise in as you scroll).
Secondary: none (one strong reference; the plan row names it).
Screens: brand/ref/nuno-first.png, scroll-nuno-700.png, -1500.png, -2400.png, -3600.png, -4800.png. Tokens: brand/reference-tokens.md.
Imagery: photo (film grain). Saturated share on the first screen: 0 % (grey-scale); ours stays under 8 %.
## Signature candidates
1. Wide photo window with the wordmark and a "Scroll down" cue on white directly beneath it (hero text below the photo).
2. Mosaic on a 252 px module: mixed square / 2:1 tiles, deliberate holes, vertical offsets per tile (0 / 80 / 100 / 120 px).
3. Hover mask on tiles with a small category glyph top-left and white title.
4. Header that appears only after the landing and then stays fixed.
## Colour
Ground #FAFAFA / #FFFFFF, text #676767, logo #000000; ours maps to ground #F8F6F6, ink #2B2528, text #5A5256, accent #7A6166 (planned), tint #E9E2E3.
## Product mapping (filled at stage 1 spec; see design-spec.md)
| Reference element | Our equivalent | Where |
|---|---|---|
| Full-width film of the silk-screen printing table, 1440 x 710 | P01 film-grain photo: cutter unrolling ash wool across the oak table, weights and bolts behind; full bleed 1440 x 590, `sp-parallax` 8 % (6 % mobile), no text on it | Home hero (T1); inner T1 heads 1440 x 440 on 10 pages |
| Thin nav floating in the top of the film | Split nav (3 + 3 links, EB Garamond 15 px, 30 px gap) in white over a soft top scrim | Home landing header |
| Brush logo centred below the film, padding 72 / 32 | "Tanmono Fabrics" wordmark h1, Cormorant Garamond 400 4.5rem, centred on #FAFAFA | Home hero; inner pages carry the page h1 4.25rem in the same place |
| "Scroll down" + thin double chevron | Same cue, 13 px #676767 + 1 px chevron, 2.4 s bob (off under reduced motion) | Home hero; every T1 head; under the Home §3 band |
| Tile mosaic on a 252 module with holes and 0 / 80 / 100 / 120 px drops | Hero card row (5 cells of 252 x 100); Home §2 six-department mosaic with 3 holes and the same drops | Home §1 foot, §2, §7; Cloths, Journal, About, Shop |
| Tile hover mask with category icon top-left, .7 s ease .2 s | #7A6166 82 % mask, white Cormorant title, own 24 px line glyph top-left, width + price line | All tiles and card thumbnails; Cloths, Haberdashery, Journal, About, Shop |
| Tile fade/scale 800 ms and rise 700 ms easeOutCirc | `sp-reveal--zoom` (tiles) and `sp-reveal--up` + `sp-stagger` (rows, post tiles), easeOutCirc | Home §2-§7; inner mosaics and rows (never the hero, tables or forms) |
| Header absent on the landing, then fixed white 90 px | CSS scroll-driven header: transparent over P01, white 90 px bar after 590 px (logo x 36, nav x 155) | Home; inner pages white from the start |
| "Jp / En" switch with dotted underline | Five-language switch with a dotted underline under the current language | Header utilities, all pages |
| Grey palette #FAFAFA / #FFFFFF / #676767 / #000000 | Same codes (ink #0D0D0D); only accent is the row's #7A6166 at about 2 % | Site-wide |
