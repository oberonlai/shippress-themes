# Reference — Kukan Studio ("our version" column filled from design-spec.md; verify against the build)

Primary: https://shibuya109.jp/ (SHIBUYA109 — bold-colour Japanese retail complex site; planned reference (a major retail-mall brand site) returned a maintenance page (503) on 2026-12-15 so was not usable)
Screens: ref/s109-0.png (first screen), ref/s109-900.png, ref/s109-1800.png, ref/s109-2700.png, ref/s109-3600.png, ref/s109-4500.png, ref/scroll-s109-mask-before.png, ref/scroll-s109-mask-after.png
Tokens: reference-tokens.md. IMAGERY: photo.

| Signature (reference) | What it is | Our version |
|---|---|---|
| Poster wall under a white mask wipe | four tall posters, each covered by a mask that shrinks up from the bottom, staggered 0.24 s | Hero product grid (3 equal full-bleed columns, 10px night gaps, radius 0): solid violet #6C3CE1 panel with H1 + 4 fixture photo cells, each uncovered top-down over violet (1.4 s, stagger 0.24 s, cubic-bezier(.2,.6,.2,1)), panel copy slides 30 px from the left; booking bar at the foot. Continued as sp-reveal--wipe on library tiles, notes thumbs and every inner page head (About, Site walk, Sites, Fixtures, People, Fees). |
| Endless linear poster strip | posters drift sideways non-stop, edges cropped | "Recent site walks" strip: 5 tiles 0.69:1, 10px gap, violet site chips (SITE 12 · STATION · ROTTERDAM), sp-marquee 48 s linear, full-bleed and edge-cropped; hero poster cell drifts with sp-parallax 6%. Also on About (marquee), Sites and Book (static strips). |
| Round category discs + mixed photo / wordmark tile grid | six 100 px discs filter a 5-across 200 px tile grid | Fixture library on a dotted violet band with an arc crown: six 100px branch-type discs (All, Flagship, Station, Pop-up, Mall, Outlet; active #3A1E96) filter a 5x2 grid of 200px tiles (gap 6) alternating film-grain photos and white fictional wordmark cards via CSS :has radios, opacity .3 s. Also Fixtures, Sites, People (name cards), FAQ (disc jump-links). |
| Dated rows with round thumbnails and dotted dividers | news list | Site-walk notes: 3 rows with round 138px thumbnails, 1px dotted #C9BEF0 dividers, outline pill "and more"; Notes page list (support) |

Scroll effects found: CSS mask wipe on load, Swiper continuous drift, GSAP slide-in text (x -200, 1.5 s delay), opacity fade on filter (.3 s). No scroll-bound tweens observed.
