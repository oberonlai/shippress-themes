# Kukan Studio — design spec (stage 1, binding for build)

Row b55-4 · type landing (rules.landing_track) · track design-studio · page_structure landing-longform · palette_energy **vivid** · font_direction **sans** · nav centered · IMAGERY **photo** (film-grain real photography).
Reference (only): https://shibuya109.jp/ — screens `brand/ref/s109-0.png` (first screen), `scroll-s109-mask-before.png` / `scroll-s109-mask-after.png` (load wipe), `s109-900.png` (topics band, wave), `s109-1800.png`, `s109-2700.png` (shop news rows), `s109-3600.png` / `s109b-3600.png` (shop search discs + tile grid), `s109-4500.png`. Tokens: `brand/reference-tokens.md`, cited below as `tok(a)…tok(g)`.
Industry: a spatial branding studio for multi-site retailers (pharmacy chains, coffee kiosks, outdoor stores, stationers, optics) that still open every branch as if it were the first. Landing page: one long home with an anchor menu and ONE repeated CTA, **Book a site walk** (→ `/book/`). The repeated CTA element is the **booking bar** (§3) — it appears 3× on home and at the foot of every inner page.

---

## 1. Signature techniques (borrowed, must be obvious)

### S1 — Shutter wipe on a poster wall (shibuya109.jp first screen; ref/scroll-s109-mask-before.png → ref/scroll-s109-mask-after.png, ref/s109-0.png)
- **Reference:** under an 80px white header, a full-width row of tall campaign posters 420×610 (0.689:1), 10px white gaps, radius 0, neighbours cropped by both viewport edges. On load each poster sits under a full-size cover that collapses toward the poster's bottom edge (`transform: scaleY(1→0)`, `transform-origin: bottom`, 1.4s, `cubic-bezier(.2,.6,.2,1)`, stagger 0.24s per poster, delay 1s, tok(g)) — the image is revealed top-down, poster after poster. Intro text then slides in from the left (GSAP x −200→0, 0.9s, power2.out, delay 1.5s).
- **Ours:** the hero is a **product grid** of retail fixtures (3 equal columns, §3). Each photo cell sits on a solid electric-violet `#6C3CE1` ground and its image is uncovered top-down (`clip-path: inset(0 0 100% 0) → inset(0)`), so a violet "shutter" collapses to the floor of each cell, cell after cell, left to right. The studio panel (solid violet, column 1) is in place from frame 0; its copy slides in from the left 30px.
- **Where on home:** (a) hero — theme CSS load animation (NOT `sp-reveal`; hero carries 0 `.sp-reveal`). (b) lower photo figures — `sp-reveal sp-reveal--wipe` on the figure (figure background `#6C3CE1`, so the clipped child image reveals over violet exactly like the hero): fixture-library photo tiles (#fixtures), notes round thumbnails (#notes).
- **Numbers (do not dilute):** gaps exactly 10px (tok c), radius 0 on every photo cell (tok d), violet ground under every wiped image (never white/grey — the violet shutter IS the signature), 4 hero cells in sequence with 0.24s stagger and 1.4s duration (tok g). Do not replace with a fade. Do not add padding/rounded frames around the cells.
- **Hero timing:** cell i (i = 0…3, order: col1-bottom, col2, col3-top, col3-bottom) `animation: kk-shutter 1.4s cubic-bezier(.2,.6,.2,1) calc(.4s + .24s * i) both`. Panel copy `animation: kk-panel-in .9s cubic-bezier(.23,1,.32,1) .5s both` (translateX(−30px)→0, opacity 0→1). Reference start delay 1s shortened to .4s because our grid needs no slider init (keeps LCP fast).
- **Safety:** both keyframes are declared ONLY under `@media (prefers-reduced-motion: no-preference) { html.sp-js:not(.sp-no-motion) .kk-hero … }` → no-JS, reduced motion, `?sp-static`, the editor and print show the final state. No pseudo-element covers, no `content:` (the violet is the figure's own background).
- **Inner pages (≥4):** every inner page head (About, Site walk, Sites, Fixtures, People, Fees) is a **mini product grid**: a solid violet title panel (1 column) + 2 photo cells with the same 10px night gaps, radius 0, wiped with `sp-reveal--wipe` (heads are below the header, not the home hero, so sp-reveal is allowed there; keep H1 text outside the wiped figure). Sites and Fixtures pages repeat the wipe on all their photo tiles.

### S2 — Endless poster drift (shibuya109.jp hero Swiper loop, ref/s109-0.png; tok(g) speed 5000, delay 0, spaceBetween 10)
- **Reference:** the poster row never stops: it drifts sideways at constant linear speed, edges cropped on both sides, no arrows, no dots.
- **Ours:** home block 3 **"Recent site walks"** — a full-bleed strip on night `#0D0A1C` of 5 tall tiles **0.69:1** (desktop 360×522, 390px: 220×319), gap **10px**, radius 0, cropped at both viewport edges, drifting left with `sp-marquee` (pattern duplicates the inner group with `aria-hidden="true"`). Each tile foot carries a solid violet **site chip** (`#6C3CE1`, white, `0.75rem/700` caps ls .1em, padding 6px 10px, radius 0) reading `SITE 12 · STATION · ROTTERDAM`, positioned 12px from the tile's left/bottom (chip sits on the photo, never over body text).
- **Speed:** sp-marquee default 30s; theme CSS overrides only the duration: `.kk-strip.sp-marquee > * { animation-duration: 48s; }` (≈ ref 5s per slide over 5 tiles + copy, slowed for calmer reading). Pause on `:hover`/`:focus-within` (`animation-play-state: paused`). No arrows, no dots (tok g).
- **Not to dilute:** tile ratio 0.69, 10px gaps, edge cropping (strip is full-bleed, wider than viewport), no reveal on the tiles (horizontal motion container rule), chips solid violet.
- **Inner pages:** Sites page head strip (same 5 tiles + chips, static on that page: no marquee, horizontal scroll-snap), About page "Where we have walked" strip (marquee, reuses tiles 05–09 — different page), Book page (a 3-tile static strip above the form), Notes posts list and single posts (post meta set as violet site chips, e.g. `SITE 12 · STATION`).

### S3 — Round format discs + mixed photo / wordmark tile grid on an arc-crowned dotted band (shibuya109.jp SHOP SEARCH, ref/s109-3600.png, s109b-3600.png)
- **Reference:** a pink band with lighter polka dots and a giant circle-arc crown at its top edge; caps title `SHOP SEARCH` white; a row of six 100px white discs (line icon inside, caption below, active disc filled deep pink); under them a 5-across grid of 200×200 tiles, 6px gap, alternating model photos and white wordmark cards, caption centred under each tile; choosing a disc fades/reshuffles the grid (opacity .3s).
- **Ours:** home block 5 **"Fixture library"** (#fixtures) on electric violet `#6C3CE1` with dots `#B49CF5` and an arc crown rising out of the lavender-white block above. Six 100px discs = **branch types**: `All branches` (default, active), `Flagship`, `Station`, `Pop-up`, `Mall`, `Outlet` — white fill, 2px `#B49CF5` ring, line icon in `#3A1E96` (inline SVG, 40px, stroke 2), caption below in white `0.875rem/600`; **active disc filled `#3A1E96`** with white icon. Grid: **5 across × 2 rows, tiles 200×200, gap 6px**, in a 1028px column (5×200 + 4×6 = 1024 + rounding), photo tiles alternate with **wordmark cards** (white `#FFFFFF`, fictional client names set in Schibsted Grotesk 800, night `#0D0A1C`) — order row 1: P W P W P, row 2: W P W P W. Caption under each tile, centred, white `0.875rem/400` (`Tidewell Pharmacy · Station`).
- **Filter:** CSS only. The disc row is one `core/html` block of 6 visually-hidden radio inputs + `<label>` discs (name `kk-type`, `All` checked). Tiles are normal core blocks with classes `kk-tile kk-type-station` etc. Rule: `.kk-library:has(#kk-f-station:checked) .kk-tile:not(.kk-type-station) { opacity: .18; }` with `transition: opacity .3s ease` (tok g). No reorder (avoids layout jump), no JS. Focus ring on discs: 3px `#C8F542` outline, 3px offset. No-JS works; editor shows all tiles full opacity.
- **Not to dilute:** discs exactly 100px round; active disc solid deep violet; 200px square tiles with 6px gaps and radius 0; wordmark cards pure white; dots and arc crown present; band is saturated violet (not pale).
- **Inner pages:** Fixtures page (full library: 6 discs + 15 tiles, 3 rows), Sites page (4 case tiles filterable by the same discs), People page (7 white **name cards** in wordmark-card style alternating with work photos, discs = roles: All / Design / Light / Signage / Rollout / Production), FAQ page (discs used as topic jump-links: Walk / Fees / Rollout / Opening / Data, no filtering).

Support (not counted as a signature): **dated rows with round 138px thumbnails, 1px dotted dividers and an outline pill "and more"** (ref/s109-2700.png) → home #notes, Notes page list styling. **Wave band edge** (ref/s109-900.png) → foot of #walk band and top of #notes band. **46px round back-to-top button** (tok f) → fixed bottom-right, white ring, violet triangle (inline SVG), `#top` link.

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** shibuya109.jp's first screen draws a **wall of tall campaign posters standing edge to edge** across the whole viewport, neighbours cut by the screen edges. Story: *the building is a stage and every floor's campaign is on right now — this is what is on today.* Signature motion: on load each poster is unveiled from a full cover that collapses downward, poster after poster (1.4s, 0.24s stagger); the wall then drifts sideways without end; the intro copy slides in from the left.

**(2) Our transformation (same scene type: a photographic wall of retail shopfronts/fixtures; same composition logic: tall photo cells edge to edge in a row, one of them a solid brand panel; same motion concept: sequential cover wipe on load + endless sideways drift below; same image type: real photography).** Kukan Studio's first screen is a **site-walk wall**: the things a branch is made of — fascia at dusk, a shelf bay, a fitting-room corridor, the floor plan on the counter — stand edge to edge in three equal columns like posters, each uncovered by a violet shutter one after another, as if branches were opening one by one. Column 1 is the studio's own "poster": a solid electric-violet panel carrying the name and one line. A booking bar docks across the foot like the opening-day notice: next walk week, start time, length, **Book a site walk**. Directly below, the wall keeps moving: the "Recent site walks" strip of tall branch tiles drifts endlessly, each with a violet site chip. Story: *every branch is a first night — walk it with us before the doors open.*

**(3) KV checklist (all visible in the first screen at 1440×900 and 1280×800; motion is final-state in `?sp-static` screenshots).**

| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Tall posters edge to edge, 10px gaps, radius 0, full width under header | Product grid: 3 equal columns, full-bleed (no outer margin), 10px night gaps, radius 0; col 2 one full-height poster cell (≈0.65:1), col 3 short over tall, col 1 panel over short | hero, full width directly under the 80px header | — (static layout) | img01 hero-fascia (col 2), img02 hero-shelf-bay (col 3 bottom), img03 hero-floor-plan (col 1 bottom), img04 hero-fitting-corridor (col 3 top) |
| 2 | Full-size cover on each poster collapsing downward, staggered | Violet `#6C3CE1` shutter under every photo cell (figure ground), image uncovered top-down via clip-path | all 4 hero photo cells | load: 1.4s, delay .4s + .24s·i, `cubic-bezier(.2,.6,.2,1)`; final state under reduced motion / no-JS / `?sp-static` / editor | img01–img04 |
| 3 | Intro copy sliding in from the left after the posters | Studio panel copy (eyebrow, H1 `Kukan Studio`, lead, link) slides in 30px from the left on the solid violet panel | hero col 1 upper cell | load: .9s, delay .5s, `cubic-bezier(.23,1,.32,1)` | — (solid panel) |
| 4 | Poster campaign labels baked into each poster (date / title on every poster) | Solid violet site chip on each hero photo cell: `FASCIA · SITE 12`, `SHELF BAY · SITE 11`, `FLOOR PLAN · SITE 12`, `FITTING ROOM · SITE 10` | bottom-left of each hero cell, 12px inset (≥782px); ≤781px static caption under the cell | none | on img01–img04 |
| 5 | The building's one visit call (access / hours line in the intro) → plan's booking-bar footer | Booking bar docked across the hero foot: `NEXT OPEN WALK WEEK 11–14 Jan 2027` · `START 08:30, before doors` · `PER BRANCH half day · from €1,800` · acid button `Book a site walk →` | hero footer, full width, 96px | none (button hover: background `#DFFF6A`, .2s) | — |
| 6 | Endless poster drift with cropped edges | In the first screen the drift is carried by the col-2 poster cell: its image drifts against the still grid with `sp-parallax` (`--sp-par: 6%`); the endless "Recent site walks" strip (5 tiles 0.69:1, violet chips, `sp-marquee`) starts directly under the booking bar (0px gap) | hero col 2 (parallax drift) + block 3 directly under the hero | parallax scroll-linked 6%; strip `sp-marquee` 48s linear | img01 (hero drift), img05–img09 (strip) |

Not used from the reference: the white header (ours is night, see §6 reason), the pink campaign colour, posters with baked-in type (our cells carry no text in the image; chips are live text), Instagram grid, social discs.

---

## 3. First screen composition

**hero_composition = product-grid · hero_text = on-solid-panel · hero_footer = booking-bar · hero_fingerprint = product-grid/on-solid-panel/booking-bar**

- **product-grid:** the hero (`.kk-hero`, a Group, `align: full`) is `height: calc(100svh - 80px)` clamped `min 640px / max 900px` on night `#0D0A1C`; inside: the grid area + the 96px booking bar. Grid area = CSS grid `grid-template-columns: repeat(3, 1fr)`, `grid-template-rows: 61fr 39fr`, `gap: 10px`, **no outer padding** (cells touch both viewport edges, like the reference's cropped posters). Cells (`figure`, radius 0, `overflow: clip`, background `#6C3CE1`, img `object-fit: cover`):
  - col 1 row 1 = **solid panel** (see on-solid-panel); col 1 row 2 = img03 hero-floor-plan (`object-position: 50% 60%`).
  - col 2 rows 1–2 (span 2) = img01 hero-fascia, the poster cell (at 1440×900: 473×724 ≈ 0.65:1 — the reference poster ratio 0.689). This cell is the hero `sp-parallax` (`--sp-par: 6%`, img is the direct child).
  - col 3 row 1 = img04 hero-fitting-corridor (short, ≈1.7:1); col 3 row 2 = img02 hero-shelf-bay (tall, ≈1.07:1). Col 3 is col 1 mirrored (short/tall vs tall/short) → staggered poster-wall rhythm.
  - Never a full-bleed photo with overlaid title; never text on a photo (chips are labels on images, not headings).
- **on-solid-panel:** col 1 row 1 is a solid `#6C3CE1` panel (no photo, no gradient), padding `clamp(28px, 3vw, 48px)`, content bottom-aligned (`justify-content: flex-end`). Contents: eyebrow `SPATIAL BRANDING FOR MULTI-SITE RETAIL` (`0.75rem/700`, caps, ls .12em, `#F4F1FF` at 80%), H1 `Kukan` / `Studio` on two lines (Schibsted Grotesk 800, `clamp(3rem, 5.6vw, 5rem)`/0.92, ls −0.02em, `#FFFFFF`), lead (`1.0625rem/1.55`, `#F4F1FF`, max 26ch, 3 lines): "Every branch opens like the first. We walk the site with you before the doors open, then hand back one plan for the next twelve." Then a text link `See how a walk runs ↓` (→ `#walk`, `0.9375rem/600`, white, 2px `#C8F542` underline offset 6px). No button in the panel — the single CTA lives in the booking bar.
- **booking-bar:** full width, height 96px, `#6C3CE1`, top edge flush with the grid's bottom gap (10px night line above it). Inner container 1280px: 3 info cells + CTA, separated by 1px `rgba(244,241,255,.35)` vertical rules; each cell = label `0.6875rem/700` caps ls .12em `#F4F1FF` at 75% opacity, value `1.0625rem/600` white. Cells: `NEXT OPEN WALK WEEK` / `11–14 Jan 2027`; `START` / `08:30, before doors`; `PER BRANCH` / `Half day · from €1,800`. CTA: `Book a site walk →` link-button (`/book/`), background acid `#C8F542`, text night `#0D0A1C` `1rem/700`, height 56px, padding 0 28px, **radius 0** (square like the posters), hover `#DFFF6A`. The bar is static markup (paragraphs + button block), **not a form** (no form in the first screen).
- **Header (nav centered):** 80px (tok c), night `#0D0A1C`, full width, not overlaying the hero. Three zones in a 1280px container: left anchors `Walk · Sites · Fixtures`; centre wordmark `KUKAN STUDIO` (Schibsted Grotesk 800, 1.25rem, ls .16em, white, links to `/`); right anchors `Fees · Notes · FAQ` + outline button `Book a site walk` (1px `#C8F542`, text `#C8F542`, 40px tall, radius 0). Anchor labels `0.875rem/600` `#F4F1FF`, hover underline `#C8F542`. One menu only (a single core/navigation; on inner pages links are `/#walk` etc.). ≤1023px: wordmark left, menu button + `Book` right, overlay menu.
- **First-screen saturation:** violet panel ≈16% + booking bar ≈11% + chips ≈1% + acid ≈1% + photo violet spill ≈8% → target **38–45%**, hard cap **55%** (vivid row; check-first-screen.py).

### 390px first screen (no vertical text, no absolutely positioned labels over text)
Header 64px (wordmark left, `Book` + menu right) → violet panel full width (padding 28px 20px; eyebrow, H1 `clamp` → 3rem, lead, link) → 2×2 photo grid (gap 6px): img01 and img02 at 3:4, img03 and img04 at 4:3, row order img01|img02 / img03|img04; chips become **static captions below each cell** (`position: static`, 0.6875rem, white on night) → booking bar stacked: 3 label/value rows (each full width, 1px divider) then full-width 52px acid button. No overlap of any text; no horizontal overflow; parallax on img01 kept with `--sp-par: 4%`.

---

## 4. Home blocks (order, purpose, layout, photos, copy)

Anchor menu: Walk · Sites · Fixtures · Fees · Notes · FAQ · **Book a site walk**.

| # | Block (anchor) | Purpose | Layout | Photos | Copy weight |
|---|---|---|---|---|---|
| 1 | Hero (#top) | identity + CTA 1 (booking bar) | §3 | img01–04 | eyebrow, H1, 1 lead, 4 chips, bar |
| 2 | Every branch is a first (#why) | narrative (3 paragraphs) | lavender-white `#F4F1FF`, padding 120/80 (tok c); 12-col: left 5 cols caps head `WHY A SITE WALK` (2.5rem/800 ls .08em `#3A1E96`) + statement (Schibsted 2rem/700 night: "Head office sees a template. The street sees a first night."); right 7 cols 3 paragraphs (Onest 1.0625rem/1.7) ≈210 words; under them a row of 3 outline pills (1px `#3A1E96`, r999, tok d): `Fascia` `Fixtures` `Floor` | none | 210 words |
| 3 | Recent site walks (#sites) | S2 | night `#0D0A1C` band, padding 80/80; head row in 1280 container: caps `RECENT SITE WALKS` white 2.5rem + right link `All sites ●` (8px `#C8F542` dot); then full-bleed `sp-marquee` strip of 5 tiles 0.69:1, 10px gap, chips | img05–09 | head + 5 chips + 1 line ("Five branches walked since September.") |
| 4 | How a site walk runs (#walk) — "the day" | process / daily routine | pale lavender `#EDE7FF` band with faint dots (`#B49CF5` at 18%), wave foot edge into the violet library band (inline SVG, 80px tall, tok f); caps head `A WALK, 08:30 TO 15:00` `#3A1E96`; **route row**: 5 stops on a horizontal 1px dotted `#3A1E96` line, each stop = 100px white disc with a line icon + time below (`08:30`, `09:00`, `10:30`, `13:00`, `15:00`, Schibsted 1.5rem/800 `#3A1E96`) + title (1.125rem/700) + 35-word text; a closing line under the row: "Five working days later: the walk file." | none | 5 × 35 + 40 words |
| 5 | Fixture library (#fixtures) | S3 | arc crown + violet `#6C3CE1` dotted band, padding 0/120; caps `FIXTURE LIBRARY` white centred; 6 discs; 5×2 tile grid (P W P W P / W P W P W), captions; outline pill `and more` (180×42, 1px white, r999, white text, tok d) → `/fixtures/` | img10–14 (photo tiles) + 5 wordmark cards | head, 1 line, 10 captions |
| 6 | Packages and fees (#fees) | price list + CTA 2 | white `#FFFFFF`, padding 120/96; caps head `PACKAGES AND FEES` `#3A1E96` + one sentence; **full-width table** (6 rows: package, what you get, length, price — price right-aligned nowrap); note line "Prices in euro, excluding VAT and travel outside the EU."; **booking bar** (same component as hero, standalone, 96px) under the table | none | table + 2 lines |
| 7 | Before doors (#floor) | breath + principle (parallax) | full-bleed band 72vh (min 520px), img15 floor-night as `sp-parallax` layer `--sp-par: 10%` (mobile 6%); foreground (outside the moving layer): solid violet card `#6C3CE1` (max 30rem, padding 40px, radius 0) anchored bottom-left at 1280 container edge: quote "We count the shelves before we draw a single one." + `— Mira Okonkwo-Lund, founder` | img15 | 30 words |
| 8 | Site-walk notes (#notes) | T4 rows (proof without claims) | pale lavender `#F4F1FF` with wave top edge; 2 cols: left 4 cols caps `SITE-WALK NOTES` `#3A1E96`; right 8 cols: 3 dated rows — round 138px thumbnail (circle crop, figure on violet ground, `sp-reveal--wipe`), date `0.875rem` `#6B6590`, title 1.125rem/700, 25-word teaser, 1px dotted `#C9BEF0` dividers (tok d); outline pill `and more` (1px `#3A1E96`, r999) → `/notes/` | img16–18 | 3 × 30 words |
| 9 | FAQ (#faq) | objections | white; 2 cols (head 4/12, list 8/12); 6 `<details>` rows, 1px dotted dividers, `+` marker in violet | none | 6 × 40 words |
| 10 | Book a site walk (#book) | CTA 3 + waitlist | night `#0D0A1C` band, padding 120/120; caps `BOOK A SITE WALK` white; large **booking bar** (violet, 112px variant); below in 2 cols: left address / hours / email (`#F4F1FF`); right **Early walk list** newsletter slot (email + submit, dark-ground tokens §10) with one line "Hear about open walk weeks before they are published." | none | 70 words |
| — | Footer | | night `#0D0A1C` with top 1px `#3A1E96` line; 3 cols: studio + address, pages (About, Sites, Fixtures, People, Fees, FAQ, Notes, Early walk list, Privacy, Terms), hours; copyright; back-to-top disc | | |

Home English words ≥ 600 (target 680). ≥3 narrative paragraphs (#why). The booking bar appears **3×** (hero, #fees, #book) + header `Book` button.

**Image positions on home (≥8, no repeats):** hero img01–04 · strip img05–09 · library img10–14 · parallax img15 · notes img16–18 = **18 positions, 18 different files**. (The marquee's `aria-hidden` duplicate group repeats img05–09 by construction; that is the sp-marquee mechanism, not a content repeat.)

### Comparison with recent home orders

| Theme | Home order | Kukan difference |
|---|---|---|
| Hatsugen Studio | split hero (ink panel + photo + 4 thumb cards) → why 7/5 + offset frame → sticky clock rail + timed cards → fees table → 6 tall coach tiles → parallax quote → 3 story cards → horizontal rundown on ink → FAQ → book + newsletter | hero is a 3-column photo grid with a booking bar (no card row, no clock rail); no coach tiles, no sticky rail, no rundown; our strip is an endless marquee of chipped branch tiles; our signature middle is a disc-filtered wordmark/photo library on an arc-crowned dotted band |
| Kasetsu Cohort | arc head → alternating inset photo/text rows in a deep rounded panel → formats pair → track cards → enrol | no arc head (our arc is a band crown mid-page), no alternating zigzag rows, no rounded panels (radius 0 everywhere except pills/discs) |
| Kekka Society | hero with charter seal → role-gate cards (cut corner) → notched label sheets on grid → parallax apply band with steps → numbers/chapters | no seal/gate/notch, no grid ground; parallax band carries a single quote card, not steps; no numbers block |
| Shanai Academy | ledger masthead → photo foot band + corner badge → ink stage with stacked framed cards → stats trio → parallax band | no masthead, no badge, no framed cards, no stats trio |

Reason it is not alike: the page is organised as a **retail building's front** — poster-wall hero with violet shutters, a drifting site strip, round format discs over a square tile library, dated round-thumb rows — vocabulary (discs, chips, 0.69 tall tiles, dotted bands, arc and wave edges) none of the four uses.

---

## 5. Inner pages (≥8) — slugs identical in all locales

Every inner page: S1 mini product-grid head (except legal/thanks/newsletter/notes), booking bar at the foot (except legal/thanks/book), header anchors point to `/#…`.

| Page (slug) | Standard role | Key content | Signatures |
|---|---|---|---|
| About the studio (`about`) | about | founded 2014 in Foundry Yard, Eastmere; why "kukan" (space between shelf and street); the walk method in 3 paragraphs; studio address + hours; "Where we have walked" strip | S1 head (img03 + img16), S2 marquee strip (img05–09), booking bar |
| How a site walk works (`site-walk`) | — | the 5 stops in full (08:30–15:00), what we bring, what you prepare (floor plan, opening hours, staff contact), the walk file contents (photo log, fixture count, fascia sheet, rollout notes), after the walk | S1 head (img18 + img04), route row with discs, booking bar |
| Sites (`sites`) — case stories | — | 4 case stories (§7) as tiles filterable by branch-type discs; each opens the matching post | S1 head (img07 + img09), S2 static strip, S3 discs + tiles (wipe), booking bar |
| Fixture library (`fixtures`) | — | 6 discs + 15 tiles (8 photos / 7 wordmark cards) with captions and 1-line notes per fixture family (counters, gondolas, wall bays, tables, kiosks) | S1 head (img12 + img10), S3 full, booking bar |
| People (`people`) | — | 7 people, 70 words each; name cards alternating with work photos; role discs | S1 head (img18 + img13), S3 name-card grid, booking bar |
| Packages and fees (`fees`) | — | full table (6), what each includes, travel, cancellation (free until 10 working days before; 50% after), payment terms | S1 head (img02 + img11), table, booking bar |
| FAQ (`faq`) | — | 12 questions in 5 topics | disc jump-links (S3), booking bar |
| Book a site walk (`book`) | contact | static 3-tile strip (img01, img06, img08), booking info, `shippress_form_slot` kind contact + mailto fallback, address, hours, what happens next (reply within 2 working days) | S2 static strip, violet panel |
| Early walk list (`newsletter`) | newsletter | standalone waitlist / early-access signup for open walk weeks; 80 words; newsletter slot | violet solid panel head, chip labels |
| Site-walk notes (`notes`) | news (posts page, role `posts`, empty content, no template) | posts list styled as round-thumb dated rows (T4); 4 case posts + 3 notes; categories `Case stories`, `Walk notes`; tags `fascia`, `fixtures`, `rollout`, `opening-week` | T4 rows, chip meta |
| Single / category / tag | article / category / tag | templates `single`, `archive`, `tag` (archive copy, TAG label) | chip meta, booking bar on single |
| Privacy (`privacy`), Terms (`terms`), Thanks (`thanks`) | legal / thanks | plain text, no motion; thanks has one link back home | — |

---

## 6. Colour, type, responsive

### Palette (source tok(a); role mapping of shibuya109.jp "one bold brand colour + white + black posters" onto the row's vivid violet-on-night)

| Token (theme.json slug) | Hex | Share (home) | Source / role |
|---|---|---|---|
| `night` | #0D0A1C | 38% | ref black #000000 poster ground / body text role (+4% lightness, violet-tinted) — header, strip band, hero gaps, #book, footer |
| `paper` | #F4F1FF | 20% | ref ground #FFFFFF −4% toward lavender — #why, #notes |
| `white` | #FFFFFF | 7% | ref #FFFFFF — #fees, #faq, wordmark cards, discs |
| `violet` (primary) | #6C3CE1 | 24% | **row hex** in the ref main pink #EE95AB role (bands, hero panel, booking bar, chips, shutters) |
| `violet-soft` | #B49CF5 | 6% | ref lighter-pink dots role — dots, disc rings, tints |
| `violet-pale` | #EDE7FF | (in #walk) | ref pale pink #FAEBF2 role — #walk band |
| `violet-deep` | #3A1E96 | 3% | ref deep pink #D05A8C role — section words on light, active disc, outline pills, route line |
| `acid` (accent) | #C8F542 | 2% | our addition (row "vivid, high contrast"): booking CTA fill, focus ring, dot link only |
| `muted` | #6B6590 | — | ref grey #878787 role — dates, captions on light |
| `rule` | #C9BEF0 | — | ref #D9D9D9 dotted divider role |

**Why the hue changes from the reference pink:** the plan row fixes the "sumire" (violet) palette `#6C3CE1` (vivid violet on night) and a pink retail palette would collide with the industry's B2B tone; we keep the reference's **relations and ratios** (one saturated brand colour ~25%, a lighter tint for dots, a deep shade for words, white ground, near-black poster ground). Contrast: white on `#6C3CE1` 6.2:1; `#3A1E96` on `#F4F1FF` 10.4:1; `#0D0A1C` on `#C8F542` 15.8:1; `#B49CF5` on night 8.3:1; `#6C3CE1` on night only for ≥24px decorative/large text (3.1:1).
First-screen saturated target 38–45%, **cap 55%**. Never fall back to beige/grey.

### Type (font_direction = sans)
- Latin display: **Schibsted Grotesk** (OFL, variable 400–900; use 700/800) — H1, section caps, wordmark cards, numbers. Latin body/UI: **Onest** (OFL, variable 400–700; use 400/600/700).
- zh-TW display stack: `"Schibsted Grotesk", "Noto Sans TC", sans-serif` (built-in Noto Sans TC 700 subset via fontFace). zh-TW body: `"Onest", "PingFang TC", "Microsoft JhengHei", "Noto Sans CJK TC", sans-serif` (system; must NOT include the built-in Noto Sans TC family name or any JP font — repo gate).
- ja display: `"Schibsted Grotesk", "Noto Sans JP", sans-serif` (Noto Sans JP 700 subset). ja body: `"Onest", "Hiragino Sans", "Hiragino Kaku Gothic ProN", "Yu Gothic", "Meiryo", sans-serif`.
- No serif or Mincho anywhere. All fonts via theme.json `fontFamilies` + `fontFace` (woff2 in assets/fonts, listed in theme-meta `fonts[].files` with licenseFile, named in readme.txt). style.css `:lang(` rules → copy `shared/inc/editor-lang.php` to `inc/`, require in functions.php; editor and front identical (check-editor-fonts.mjs, en + zh-TW). CJK subsets: use the Hokuto/Hada replacement method (the zh subset script is known broken).
- Scale (theme.json fontSizes; source tok(b)): `xs 0.75rem` (chips, eyebrows; tok 12px/16px), `sm 0.875rem` (captions, dates, nav; tok 14px/20px), `base 1rem/1.65` (tok 16/24 → 1.65 for longer copy), `md 1.0625rem` (lead, paragraphs in #why), `lg 1.25rem`, `xl 1.5rem` (route times), `2xl 2rem` (statements), `3xl 2.5rem` (section caps; tok 32–40px, ls .08em), `4xl 3.5rem`, `5xl 5rem` (H1; clamp(3rem, 5.6vw, 5rem)). Max 5rem ≥ 4.25rem ✔ (reference carries big type inside posters — taken to poster scale in live text).
- Weights: caps heads 800 ls .08em (tok b 0.08em); H1 800 ls −0.02em lh 0.92; card/row titles 700; body 400; labels 700 caps ls .12em. Body line-height 1.65 Latin, **1.85** CJK; CJK heading sizes ×0.75; fr/de `hyphens: auto`.

### Spacing, radius, decoration (source tok(c)(d)(f))
- Container 1280px (tok c ~1240 + gutters), gutters 24px desktop / 20px mobile. Band padding 120 top / 80–120 bottom (tok c 80–120). Hero/strip gaps 10px; library gap 6px.
- Radius: 0 on all photos, tiles, panels, booking bar, buttons; 999px only on outline pills and discs/round thumbs (tok d). No shadows (tok d).
- Dots: `background-image: radial-gradient(circle, var(--dot) 0 24px, transparent 25px), radial-gradient(circle, var(--dot) 0 24px, transparent 25px); background-size: 112px 112px; background-position: 0 0, 56px 56px;` — on violet `--dot: rgba(180,156,245,.32)`, on violet-pale `rgba(180,156,245,.18)` (tok f: 40–60px circles, staggered).
- Arc crown (#fixtures): an empty Group `.kk-arc` as the band's first child, height 200px, width 170vw, `margin-inline: -35vw`, background violet, `border-radius: 50% 50% 0 0 / 100% 100% 0 0`; the band (and its parent) use `overflow-x: clip`. Ground above = paper `#F4F1FF` / violet-pale (#walk ends with the wave first; arc sits on the white of the wave).
- Wave (#walk foot, #notes top): inline SVG `aria-hidden`, 80px tall, full width, `preserveAspectRatio="none"`, one smooth cubic path (tok f).
- Back-to-top: 46px circle, white fill, 2px `#B49CF5` ring, violet triangle SVG, fixed right 24px bottom 24px, `#top` (tok f).

### Responsive
- **390px first screen:** §3 (stacked panel → 2×2 grid with static captions → stacked booking bar). No vertical writing, no absolutely positioned labels over text, no overflow.
- **Strip:** tiles 220×319 at 390px, marquee kept (reduced motion → static horizontal scroll-snap row).
- **Route row (#walk):** <782px becomes stacked rows (disc 64px left, time + title + text right), dotted line hidden — no vertical timeline line.
- **Library:** ≥1080px 5×200px; 782–1079px 5 across fluid (`repeat(5, 1fr)`); <782px 2 across (tiles 1:1, gap 6px), discs in a horizontal scroll-snap row (72px discs; disc children get no sp-reveal).
- **Price table:** at ≥782px it spans the **full content width** (1280 container = 100%), `table-layout: fixed`, columns 28% / 42% / 14% / 16%, price column `white-space: nowrap; text-align: right`, never clipped (auto-gates at 800 and 1280; at 800 the "what you get" column wraps, not the price). <782px each row becomes a stacked block (`display: block`, label/value pairs via `data-label`), price on its own line, right-aligned. Every other table on the site follows the same stacking rule.
- Notes rows: <782px thumbnail 88px, text beside it. FAQ: one column.
- No horizontal overflow at 390 / 1280.

---

## 7. Fixed facts (identical on home, inner pages, five locales)

- **Name:** Kukan Studio — spatial branding for multi-site retailers. **Founded** 2014. **Address:** Unit 4, 18 Foundry Yard, Eastmere (fictional, international-neutral). **Email (mailto):** walk@kukan-studio.example.
- **Hours:** studio Mon–Fri 09:00–18:00; site walks Tue–Thu, starting 08:30 (before doors); closed weekends and public holidays.
- **Next open walk week:** 11–14 Jan 2027 (booking bar everywhere).
- **The walk (daily routine, 5 stops):** 08:30 Kerb and fascia (meet outside, read the front from across the street) → 09:00 Threshold and first metre (entry, sightline, first fixture) → 10:30 Floor and fixture count (every bay, every table, photographed and counted) → 13:00 Back of house and delivery path (stock room, staff route, deliveries) → 15:00 Debrief on site (30 min with the branch lead). Walk file delivered **5 working days** later.
- **Packages (6, EUR, excl. VAT):**

| Package | What you get | Length | Price |
|---|---|---|---|
| Site walk | one branch, 5 stops, walk file (photo log, fixture count, fascia sheet) | half day | €1,800 |
| Walk + fixture plan | site walk + measured fixture plan for that branch | 1 day + 10 working days | €3,200 |
| Extra branch walk | same city, same week as a booked walk | half day | €950 |
| Rollout plan | up to 12 branches: sequence, fixture families, budget ranges | 4 weeks | €9,800 |
| Branch kit | fascia, fixture set and lighting plan for one branch format | 6–8 weeks | €14,500 |
| Opening-week presence | 2 people on site for 5 days around one opening | 5 days | €6,400 |

- **People (7):** Mira Okonkwo-Lund — founder & spatial director; Jonas Feld — fixture designer; Ana Prado — lighting lead; Theo Marchetti — fascia & signage; Leila Haddad — rollout manager; Ruth Adeyemi — site-walk producer (walk files, photo logs); Callum Reyes — drawings & permits.
- **Case stories (4, fictional retailers, no outcome claims):** "Twelve pharmacies, one front counter" (Tidewell Pharmacy, Station/Mall branches, 2025-03-18); "A kiosk that opens at 05:40" (Fernhollow Coffee, Station, Rotterdam, 2025-09-09); "The outlet that stopped looking like a stock room" (Brassmere Outdoor, Outlet, Ghent, 2026-02-24); "Pop-up to permanent in eleven weeks" (Oldmarch Paper, Pop-up → Flagship, Lyon/Porto, 2026-06-16).
- **Wordmark cards (fictional):** TIDEWELL, Fernhollow, BRASSMERE, Oldmarch, LUMENFOLD (home); fixtures page adds HALVERN, Quaybright.
- **Recent site walks (strip):** SITE 12 · STATION · ROTTERDAM; SITE 11 · POP-UP · LYON; SITE 10 · FLAGSHIP · PORTO; SITE 09 · MALL · LEIPZIG; SITE 08 · OUTLET · GHENT.
- **Notes (3 on home):** "Measuring a threshold" (2026-11-19), "The sample board we carry" (2026-10-28), "Walking a branch from behind the till" (2026-10-07).
- **Claims:** never promise sales uplift, footfall, awards, media; no real brands, people or outlets.

---

## 8. Images (18, IMAGERY = photo)

**STYLE (one string for every image):**
`Film-grain real photography, 35mm lens look, visible fine film grain, slightly lifted blacks, mid-key true-to-life exposure, mixed retail light: warm tungsten shop lighting with cool violet-blue dusk or fluorescent spill, palette of night indigo, electric violet accents and warm white over neutral materials (plywood, brushed steel, terrazzo, glass, painted MDF), architectural retail interiors, shopfronts and fixtures as the subject, people only as small walk-through or from-behind figures of diverse ethnicities in plain clothing, contemporary international-neutral city, no text, no readable signage, no lettering on fascias, no logos, no brand marks, no Japanese elements`

| # | File | Subject / composition | Ratio (generate) | Used on (page → block) |
|---|---|---|---|---|
| 01 | hero-fascia.webp | narrow shopfront at dusk, blank illuminated fascia band, tall glass frontage, one passer-by small at kerb | 2:3 portrait | **home hero col 2 (poster cell, parallax)**; book strip |
| 02 | hero-shelf-bay.webp | tall wall bay of plywood shelving with folded goods and boxes, warm downlight | 4:5 | **home hero col 3 bottom**; fees head |
| 03 | hero-floor-plan.webp | hands on a printed floor plan (no readable text) with a tape measure on a shop counter | 3:2 | **home hero col 1 bottom**; about head |
| 04 | hero-fitting-corridor.webp | fitting-room corridor with curtains and a long mirror, violet dusk light at the end | 3:2 | **home hero col 3 top**; site-walk head |
| 05 | site-station.webp | station kiosk at early morning, commuters as blurred small figures | 2:3 | **home strip SITE 12**; about strip |
| 06 | site-popup.webp | plywood pop-up box inside an arcade, modular cubes | 2:3 | **home strip SITE 11**; about strip; book strip |
| 07 | site-flagship.webp | double-height flagship interior with open stair and wall bays | 2:3 | **home strip SITE 10**; about strip; sites head |
| 08 | site-mall.webp | mall unit with shutter half raised, work lights inside | 2:3 | **home strip SITE 09**; about strip; book strip |
| 09 | site-outlet.webp | long outlet aisle with garment rails and tables | 2:3 | **home strip SITE 08**; about strip; sites head |
| 10 | lib-counter.webp | modular pharmacy-style front counter in pale terrazzo, empty | 1:1 | **home library tile 1 (Station)**; fixtures |
| 11 | lib-coffee-bar.webp | compact steel coffee bar in a station concourse, no branding | 1:1 | **home library tile 3 (Station)**; fees head; fixtures |
| 12 | lib-gondola.webp | outdoor-store gondola shelving with rope and bottles (unbranded) | 1:1 | **home library tile 5 (Outlet)**; fixtures head |
| 13 | lib-paper-wall.webp | stationery pigeonhole wall with paper stacks | 1:1 | **home library tile 7 (Pop-up)**; people head; fixtures |
| 14 | lib-optics-table.webp | eyewear display table with small mirrors (unbranded frames) | 1:1 | **home library tile 9 (Flagship)**; fixtures |
| 15 | floor-night.webp | empty branch floor at night before opening, work lights, taped floor marks, one person far back with a clipboard | 16:9 (2000×1125) | **home #floor parallax**; site-walk (route band) |
| 16 | note-threshold.webp | tape measure stretched across a shop threshold, close | 1:1 | **home notes row 1**; about head; post "Measuring a threshold" |
| 17 | note-sample-board.webp | material sample board: laminate, steel, terrazzo swatches, no labels | 1:1 | **home notes row 2**; post "The sample board we carry" |
| 18 | note-walkers.webp | two people from behind walking an aisle with clipboard, early light | 1:1 | **home notes row 3**; site-walk head; people head |

Library wordmark-card tiles (2, 4, 6, 8, 10) are live text, not images. All 18 files are on home once. Case-story posts use img10, img05, img09, img07 as featured images (different pages). ≤300 KB, ≤2000px, webp, 0 cutouts. Read every output; regenerate on any text, logo, broken face/hand, or style drift.

---

## 9. Scroll effects (sp-scroll, copied unchanged from pipeline/assets/sp-scroll/; ≤3 effect types per page)

| Effect | Class | Block | Reference behaviour (shibuya109.jp, tok g) | Trigger / time / easing |
|---|---|---|---|---|
| **Parallax (required)** | `sp-parallax` on the #floor Cover/Group; img15 is the layer (Cover background or direct img); foreground violet quote card is **outside** the moving layer | home #7 Before doors | ref's posters keep moving while the frame stays still (drift) → our floor photo drifts behind a still violet card | scroll-linked (CSS `view()`, IO fallback), `--sp-par: 10%` desktop, `6%` ≤781px, linear |
| Parallax (hero) | `sp-parallax` on the col-2 poster figure (img01 direct child) | hero col 2 | same drift idea in the first screen | `--sp-par: 6%` desktop, `4%` ≤781px; the hero load shutter animates img `clip-path`, parallax animates `transform` — both allowed together; no sp-reveal in hero |
| **Wipe** (S1 below the fold) | figure `sp-reveal sp-reveal--wipe` (figure background `#6C3CE1`); parent `sp-stagger` on the library grid | #fixtures 5 photo tiles, #notes 3 round thumbs; inner page heads, Sites/Fixtures tiles | `maskShrinkTop` 1.4s, stagger .24s, `cubic-bezier(.2,.6,.2,1)` | IO; theme CSS overrides only timing: `.kk-wipe.sp-reveal--wipe > * { transition-duration: 1.4s; transition-timing-function: cubic-bezier(.2,.6,.2,1); }`; stagger step .12s (sp-stagger default) |
| **Marquee** (S2) | `sp-marquee` on the strip wrapper; inner group duplicated `aria-hidden` | #sites strip; About strip | Swiper loop, speed 5000, delay 0, linear | 48s linear infinite (duration override only), paused on hover/focus; tiles carry no sp-reveal |

- Hero load shutter + panel slide = theme CSS (§1 S1), gated by `html.sp-js:not(.sp-no-motion)` inside `prefers-reduced-motion: no-preference`.
- Not animated: hero (no `.sp-reveal`), price table, forms (incl. #book and their wrappers), legal pages, marquee children, disc row. `.sp-reveal` count ≤60% of home blocks. Filter fade (.3s) and hover states are plain CSS transitions with `transition-delay: 0s`.
- check-parallax.mjs (desktop + mobile): ≥6px layer displacement on #floor and hero; ≥3 below-fold reveals hidden before entry (library tiles + notes thumbs = 8); nothing transparent after scrolling to the bottom; reduced motion = instant final state.

---

## 10. Form contract v1 (`steps/form-contract-v1` present)

- Copy `pipeline/assets/forms/shippress-forms.php` → `inc/`, its CSS/JS → `assets/` unchanged; require in functions.php. Patterns stay literal block markup; the slot is a small PHP island.
- **Book page (`book`, contact role) — the only contact/booking page:** after the booking info, `shippress_form_slot( kind => 'contact', fallback => <ob_start literal mailto button "Email the studio" → mailto:walk@kukan-studio.example?subject=<forms_booking_subject>> )`. Fallback keeps that button, class and href (never a link to /book/ or /contact/). Recommended CF7/WPForms fields (documented in readme + page copy, not built by the theme): name*, company*, role, work email*, phone, number of branches (select: 1 / 2–5 / 6–12 / 13–40 / 40+), branch type (select: Flagship / Station / Pop-up / Mall / Outlet / Other), city of the branch to walk*, preferred walk week (select: 11–14 Jan 2027 / later), package (select: the 6 packages), message, consent checkbox*.
- **Newsletter page (`newsletter`, "Early walk list")**: standalone waitlist/early-access page — violet solid panel head `EARLY WALK LIST`, 80 words (what it is, about one email per open walk week, unsubscribe any time), slot `kind => 'newsletter'`, email (required) + submit. MailPoet (explicit ID) → MC4WP first form → CF7/WPForms only by explicit newsletter form ID; no plugin → native mailto POST with the visible notice.
- **Home #book**: newsletter slot on night ground (dark tokens). **Not in the first screen.** Footer: link only ("Early walk list"), no form.
- **i18n keys** (inc/i18n/en.php, translated in all five locales — in-locale rewrites, `L10N_SEMANTIC=1`): `forms_email` "Work email", `forms_subscribe` "Join the early walk list", `forms_mail_notice` "Opens your email app. Send the request to join the early walk list; you are not on the list yet.", `forms_mail_subject` "Early walk list request", `contact_email` "Email the studio", `forms_booking_subject` "Site walk booking request", plus field labels/placeholders if any copy lists them. zh-TW / ja / fr / de must read naturally (e.g. de "Ihre E-Mail-Adresse (geschäftlich)"), and the rendered label, button, notice and subject are checked in every locale.
- **Tokens → `--sp-form-*`** (scoped to the slot and plugin classes; no global input/form selectors):

| Token | Light (paper/white) | Dark (night #book) |
|---|---|---|
| surface | #FFFFFF | #1A1533 |
| border | #B49CF5 (1px; 2px on focus) | #6C3CE1 |
| text / label | #0D0A1C | #F4F1FF |
| placeholder | #6B6590 | #B49CF5 |
| accent (submit bg) | #6C3CE1 | #C8F542 |
| on-accent | #FFFFFF | #0D0A1C |
| focus (3px outline, 3px offset) | #3A1E96 | #C8F542 |
| error text / border | #C4314B | #FF8FA3 |
| success | #1F7A55 | #8EE3B5 |
| radius | 0 (inputs, submit — matches booking bar) | 0 |

- Inputs 52px tall, label above (`0.875rem/700`, caps ls .08em), checkbox/radio 20px with violet check, submit 52px `1rem/700`, error message under the field (`0.875rem`), success block with a 4px left rule in success colour. Test light + dark at 390px and desktop. **No sp-reveal on forms or their wrappers.**

---

## 11. Similarity table (target 80%: colour relations, imagery, motion, decoration, layout)

| Dimension | shibuya109.jp (tok) | Kukan Studio |
|---|---|---|
| Colour relation | white 45% / brand pink #EE95AB 25% / deep pink #D05A8C 4% / pale #FAEBF2 12% / black in posters (a) | night 38% / violet #6C3CE1 24% / deep #3A1E96 3% / pale #EDE7FF–#F4F1FF 20% / white 7% / acid 2% (row hex; reason §6) |
| First screen | 4 posters 420×610 (0.689), 10px gaps, edge-cropped, under 80px header (c,e) | 3-column product grid, poster cell ≈0.65, 10px gaps, full-bleed, under 80px header, + booking bar |
| Load motion | mask scaleY 1→0 origin bottom, 1.4s, stagger .24s, `cubic-bezier(.2,.6,.2,1)` (g) | violet shutter clip top-down, 1.4s, stagger .24s, same curve |
| Intro text | x −200→0, .9s, power2.out, delay 1.5s (g) | x −30→0, .9s, `cubic-bezier(.23,1,.32,1)`, delay .5s (≤30px rule) |
| Drift | Swiper loop linear, 5000/slide, gap 10 (g) | sp-marquee linear 48s, gap 10, tiles 0.69 |
| Discs | 100px white circles, active filled deep pink, caption below (d) | 100px white, 2px #B49CF5 ring, active #3A1E96, caption below |
| Tile grid | 200×200, gap 6, 5 across, photo / white wordmark alternating, caption centred 14px (c,e) | 200×200, gap 6, 5 across, P/W alternating, caption centred .875rem |
| Filter | opacity .3s on disc click (g) | opacity .3s (CSS :has radio) |
| Bands | pink with polka dots 40–60px, giant arc crown, wave foot (f) | violet with 48px dots, arc crown 200px, wave foot |
| News rows | round 138px thumbs, dotted 1px #D9D9D9, "and more" pill 180×42 r999 (d,e) | round 138px, dotted 1px #C9BEF0, "and more" pill 180×42 r999 |
| Radius / shadow | images 0, pills 999, no shadows (d) | images/panels/buttons 0, pills/discs 999, no shadows |
| Spacing | band padding 80–120, container ~1240, header 80 (c) | 120/80–120, container 1280, header 80 |
| Type | system sans 16/24; section caps 32–40px ls .08em (b) | Onest 16/26.4; Schibsted caps 2.5rem ls .08em; H1 5rem (poster-scale type taken live) |
| Back-to-top | 46px round, triangle (f) | 46px round, violet triangle |
| Imagery | photographic posters and portraits (e) | film-grain photographs of fixtures and shopfronts |

Own photos and copy only; no shibuya109.jp images, text, logo or poster designs.

---

## 12. Home acceptance checklist

- [ ] First screen = product-grid / on-solid-panel / booking-bar: 3 equal full-bleed columns with 10px night gaps; solid violet panel (col 1 top) holds H1 `Kukan Studio`; 4 photo cells, radius 0, each with a violet chip; 96px violet booking bar with acid `Book a site walk →`; no text on photos as headings; no full-bleed photo.
- [ ] KV 1–6 visible at 1440×900 and 1280×800 (`?sp-static` final state); with `?sp-motion` the 4 cells wipe in sequence (.24s) and panel copy slides 30px.
- [ ] Load shutter only under `html.sp-js:not(.sp-no-motion)` + reduced-motion no-preference; no-JS / reduced motion / editor show final state; hero has 0 `.sp-reveal`.
- [ ] 390px: panel → 2×2 grid with static captions → stacked bar; no vertical text, no absolute labels over text, no overflow.
- [ ] #sites marquee strip: 5 tiles 0.69, 10px gap, chips, edges cropped, pauses on hover.
- [ ] #fixtures: arc crown, dotted violet band, 6 × 100px discs (active deep violet), 5×2 grid of 200px tiles gap 6, P/W alternating, CSS filter fades .3s.
- [ ] #walk 5 stops 08:30–15:00 with discs, wave foot; #notes 3 round-thumb rows, dotted dividers, `and more` pill.
- [ ] `sp-parallax` on #floor (`--sp-par 10%`) and hero col 2 (6%) pass check-parallax.mjs desktop + mobile.
- [ ] Price table full width ≥782px, price nowrap right, not clipped at 800/1280; stacked <782px; 6 prices = §7 everywhere.
- [ ] Booking bar 3× on home; header `Book` button; every bar links `/book/`.
- [ ] 18 image positions, 18 distinct files, STYLE-consistent, no text/logos.
- [ ] ≥600 English words, ≥3 narrative paragraphs; no outcome claims; facts match §7.
- [ ] First-screen saturated 38–45% (≤55%); theme.json max 5rem; Schibsted Grotesk + Onest (+ Noto Sans TC/JP subsets) via fontFace in editor and front.
- [ ] Newsletter slot in #book (dark tokens), not first screen, no reveal; anchors Walk/Sites/Fixtures/Fees/Notes/FAQ/Book all resolve.
- [ ] auto-gates.mjs en `1 1` pass; pattern_source.py pass.

Suggested theme-meta tags (App list only): type `landing`; colors `vivid`, `purple`, `dark`, `bold`; style `photographic`, `bold`, `modular`, `kinetic`.
