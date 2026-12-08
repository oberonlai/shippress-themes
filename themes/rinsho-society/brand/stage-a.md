# Stage A — Rinsho Society (rinsho-society), b51-6

Worktree: /tmp/th-rinsho-society-themes (branch theme-rinsho-society-home)
Reference: https://www.socra.org/
Secondary: https://www.aacr.org/
IMAGERY: photo
Photo style: film-grain documentary photography, soft natural light, muted mauve-grey grade, visible fine grain, no text or logos.

Limitation: socra.org returned 403 to headless requests after the first capture, so tokens were pixel-sampled from `brand/ref/socra-first.png` and scroll effects could not be observed (see brand/reference-tokens.md). Design-spec should set exact values from the row palette.

## Signature candidates (pick 2–3; must be obvious, continue on >= 4 inner pages)
- T1. Inset ink statement panel under the full-bleed photo: starts ~12% from the left, bleeds to the right edge, carries society name + lede + one pill; a tonal gradient strip runs under its right half (socra first screen, y 589–870).
- T2. Corner-docked join tab: solid tab hanging from the top-right corner, only bottom-left rounded (r 0 0 0 28), the single repeated CTA "Join the society" (socra "Membership" tab).
- T3. Two-tier header: brand + three links, then a slim tonal gradient strip carrying secondary links (socra header).
Supporting (not counted): member-institution logo row at the hero foot (row hero_footer = logo-row), made from our own fictional wordmarks; flat 3-tile link row (aacr).

## Colour (quiet; row hex #6B5E78 mauve)
| Role | Hex | Share of first screen |
|---|---|---|
| Ground | #F4F2F5 | ~35% (photo ~45%) |
| Ink panel | #2A2431 | ~15% |
| Main mauve (fuji-nezumi) | #6B5E78 | ~4% (gradient strip, tab) |
| Secondary dusty grey-violet | #A99FB4 | ~1% |
| Accent warm sand-amber pill | #C8934E | <1% |
First-screen saturated share target: <= 10% (min(30%, reference); quiet).
Reference hexes (vivid, not copied): #27194E panel, #403993 header, #F79B22 pill.

## Recent theme home block orders
- Baitai Desk: hero product grid → problem → kit pair-swap rows → audience disc → week 4 cards → rates table → parallax band → request CTA → notes + newsletter
- Nedan Partners: glow hero with bleeding photo + slate panel + timeline → problem 3-col → six-week outline track → ruled cases → ghost-phrase slate band → …
- Akinai Cohort: cobalt headline + ribbon photo hero → line-card ticker → reading wheel → next-step band → …
- Henshu Studio: ink panel + stage photo + issue rail → cover shelf 4 cells → stage caption photo → …
Ours differs: top/bottom halves hero (photo above, ink panel + logo row below), then notice feed (dated rows with PDF chips), guidance-in-brief editorial strip, congress calendar, one join band, no wheel/ticker/track.

## Key visual concept
Reference first screen: (a) a wide photo area above a deep solid panel holding the society's name, a three-line mission and an orange pill, a gradient foot strip, a top-right membership tab; (b) story: "one society, one place to join and learn"; (c) motion: none observed.
Our translation: a film-grain photograph of a congress registration desk (lanyards, name badges, city banner out of focus) on the top half; below it the ink panel with "Rinsho Society" and one-line promise "New guidance, read together", then a row of fictional member-institution wordmarks; motion: slow parallax on the photo.

| # | Reference element | Our counterpart | Position | Motion |
|---|---|---|---|---|
| 1 | Large photo area above the panel | Film-grain registration-desk photo, full-bleed, r0 | top 0–560 px at 1440 x 900 | sp-parallax --sp-par 8% |
| 2 | Deep solid statement panel inset from the left | Ink #2A2431 panel, society name (Cormorant) + lede + pill, left offset 12% | y 560–840 | none |
| 3 | Orange pill with circle arrow | Sand-amber pill "Join the society" → #join | inside panel | hover colour only |
| 4 | Gradient foot strip | Mauve → dusty-grey strip under panel right half | y 840–870 | none |
| 5 | Top-right membership tab | Corner tab "Join" (T2), overlay header above photo | top-right | none |
| 6 | Header tiers | Overlay header: wordmark + 3 links; second thin strip of secondary links (one menu only) | y 0–72 | none |
| 7 | (row footer) | Logo row: 6 fictional institution wordmarks in hairline cells | y 840–900 | none |

## Scroll technique candidates
| Site | Effect | Trigger | Time | Easing | sp-* class |
|---|---|---|---|---|---|
| socra.org | none (not observed; 403) | — | — | — | — |
| ours (proposed) | Fade-up notice rows | IntersectionObserver | 600 ms, stagger 80 ms | cubic-bezier(0.22,1,0.36,1) | sp-reveal--up + sp-stagger |
| ours (proposed) | Hero photo parallax | CSS scroll-driven / sp-scroll fallback | scroll | linear | sp-parallax |
| ours (proposed) | Count-up on membership figures | IntersectionObserver | 1200 ms | ease-out | sp-count |

## Screenshots
brand/ref/socra-first.png, brand/ref/aacr-first.png (no scroll-*.png: site blocked)
