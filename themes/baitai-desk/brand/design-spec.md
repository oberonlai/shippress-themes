# Design spec — Baitai Desk (baitai-desk) · b50-3 · landing · arts-media · marketing track
Reference: https://corp.rakuten.co.jp/ (main) · Secondary: https://ads.spotify.com/ · Tokens: brand/reference-tokens.md · Screens: brand/ref/*.png
Industry: podcast sponsorship sales desk for B2B shows (sponsor-kit landing page). Type: landing (one long conversion page, anchor menu, one repeated CTA "Request the sample kit"). Five languages: en, zh-TW, ja, fr, de.
Imagery: **photo** — film-grain 35 mm documentary stills (from stage-a IMAGERY = photo). No illustration.
Target similarity to reference: 80% on colour relation, image treatment, motion, decoration, layout. Photos and copy are our own; no reference assets, text or logos.

---
## 1. Signature techniques (borrowed, must be obvious)

### S1 — Pair-swap tile rows (Rakuten "Innovation" mosaic) — https://corp.rakuten.co.jp/ (see ref/rakuten-1800.png, scroll-rakuten-mosaic.png)
- Reference: 360 px module grid, no gaps; a 720×480 (3:2) photo tile abuts a flat text tile (red #BF0000 / white / grey); next row swaps sides; small white triangle notch 24×12 at the seam pointing into the photo; radius 0, no shadow.
- Home: block 3 "What is in the kit" (#kit), three rows: R1 photo-left (host desk) + **flat vermilion** text tile right; R2 text tile left **flat #313036** + photo right (sponsor one-sheet); R3 photo-left (mid-roll script) + **flat #F6F6F6** tile with charcoal text.
- Shape: container 1096 px wide (token c), row = photo 720 px (66%) + tile 376 px (34%), both 480 px tall (photo 3:2 cover). Gap 0, radius 0. Notch: 24×12 CSS triangle (border trick, no `content:` text) on the tile's seam edge, vertically centred, coloured as the tile, pointing into the photo.
- Tile content: micro-label "● Kit / 01" 12 px uppercase .08em, H3 30/36 600 ls .02em, 2 short paragraphs 16/1.7, outline pill 164×52 r26 1px (white on red/charcoal, charcoal on grey) with chevron SVG.
- Must not dilute: the tile is a **flat full-saturation** colour (vermilion #E23B2F, not tint), zero gap, zero radius, sides swap, notch visible. Do not convert to cards with gaps/shadows.
- Motion: tile `sp-reveal sp-reveal--left` (or `--right` on swapped rows), photo static.
- Mobile ≤781: stack photo (3:2) then tile; notch moves to tile top edge centre pointing up.

### S2 — Slot-stack product grid (Spotify Advertising first screen) — https://ads.spotify.com/ (ref/spotifyads-0.png, scroll-spotify-cards.png)
- Reference: 64 px mixed-weight headline left (text column 640 px at x 64), right 528 px grid of portrait ad-unit cards (≈0.6:1, r10, gap 12) in three columns with staggered tops, clipped by the hero frame; white pills.
- Home: the hero (see §3). Three **equal** columns (first_screen three-equal-columns) of slot cards, ratio 0.62:1, r10, gap 12 px, column tops offset 0 / 56 px / 24 px, clipped by hero bottom (overflow: clip). Each card: grain photo filling, bottom-left tab "Slot 01 · Pre-roll 15 s" (amber numeral #FFC862, white text on rgba(23,23,26,.72) strip 40 px), white pill "Rates" inside bottom-right (r999, 28 px tall).
- Must not dilute: equal columns, portrait cards, staggered tops, clipped edge, r10. No tilt, no fan, no drift.
- Inner continuation: slot cards reused as the rate cards on Rates page and small 0.62:1 card rows on Shows page.

### S3 — Collapsing two-tier header + promo strip (Rakuten header) — https://corp.rakuten.co.jp/ (ref/rakuten-900.png, scroll-rakuten-header-after.png)
- Reference: hot strip 50 px on top, then logo/nav 80 px (total 130); after ~140 px scroll it becomes one compact 84 px row.
- Ours: vermilion strip 44 px "Rate card 2027 is open" + white pill "Request the kit" (#request); below it centred nav row 80 px (nav: centred, logo centre, anchors left/right: Kit · Fit · Rates · Request | Shows · Notes). Collapse: header `position:sticky; top:-44px` so the strip scrolls away and the nav row stays (pure CSS, no listener); optional `animation-timeline: scroll()` to shrink nav row 80→64 px over 0–140 px, wrapped in `@supports` and `prefers-reduced-motion: no-preference`. Timing ref 0.25 s ease → hover/transition tokens.
- Strip/nav text editable (written in block markup, not CSS content).

### Supporting decoration
- Rakuten micro-label row "● Kind / 12 Jan" 12 px above card titles (news, shows).
- 1 px hairline #CCC (on dark: rgba(255,255,255,.16)) under every H2, width of column, 16 px below the heading.
- Circle disc (Rakuten circle tile): 432 px circle-masked grain photo with scrim rgba(23,23,26,.45), centred label + outline pill — used **once** in block 4 (#fit).
- White round back-to-top button 40 px, 1 px outline, r50%, bottom-right.

### Continuation into inner pages (≥4)
| Page | S1 pair-swap rows | S2 slot cards | S3 header | micro-label/hairline |
|---|---|---|---|---|
| About (the desk) | 2 rows: founder story (vermilion tile), how we price (grey tile) | – | yes | yes |
| Rates & slots | – | 6 slot cards in 3 equal columns, staggered tops, then full rate table | yes | yes |
| Sample kit | 3 rows (one per kit item), swapped | – | yes | yes |
| Shows represented | 1 pair row (featured show) | 0.62:1 show cards, 3 equal cols | yes | yes |
| Case notes (stories) | each story opens with a pair row, tile charcoal | – | yes | yes |
| How it works | – | 4 step cards as slot cards (no images, numerals amber) | yes | yes |
All templates share header S3.

---
## 2. Key visual concept

**(1) Reference first screens.** Rakuten: a full-bleed sunrise over a ridge under a white two-tier header with a hot promo strip; story "a new day begins — a group that serves daily life"; signature motion: slow video loop + header collapse. Spotify Advertising: a big mixed-weight headline beside a three-column grid of portrait ad-unit mock-ups clipped at the edge; story "your ad as a native, tangible object"; motion: cards activate on entry.

**(2) Our translation.** A podcast sponsorship desk at first light. The ad units become **sponsor slots shown as objects**: three equal columns of portrait slot cards — a film-grain still of a host desk with two microphones in warm window light (the Rakuten sunrise light becomes the morning light on the desk, centre column tallest card), a printed sponsor one-sheet on charcoal, a mid-roll script page with pencil marks. Beside the grid, the desk headline "Sell the slot. Keep the rate." (Spotify mixed 800/400). Under it a card row of shows already represented. Story: B2B shows with an audience but no rate discipline get a desk, a kit and one price per slot. Motion: the light photo moves slower than the page (sp-parallax, replacing Rakuten's slow video loop), the show card row drifts (sp-marquee), the promo strip collapses away (S3). Same image type as reference: real photography.

**(3) KV checklist** (all on the first screen at 1440×900, visible):
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| K1 | Rakuten hot promo strip above two-tier header | vermilion strip 44 px "Rate card 2027 is open" + white pill "Request the kit" | top, full width | scrolls away, nav sticks (S3) | – |
| K2 | Rakuten sunrise light as the story | warm window-light grain still of the host desk, light flare on mics | hero centre column, tallest card (top offset 0, runs past hero bottom) | sp-parallax --sp-par 10% | 01-hero-desk-light.webp |
| K3 | Spotify 3-column ad-unit grid clipped at the edge | three equal columns of slot cards (desk, one-sheet, script), r10, staggered tops | hero right 58% | none (hero no reveal); hover lift 4 px 0.28 s | 01, 02-hero-onesheet.webp, 03-hero-script.webp |
| K4 | Spotify 64 px mixed-weight headline + lede + white pill | "Sell the slot. / Keep the rate." 800/400 mix, lede 20/32, vermilion pill CTA + white outline pill | hero left 40%, vertically centred | none | – |
| K5 | Rakuten "icon / date" micro-label rows | card row of 5 shows represented, each card 64 px avatar + "● B2B SaaS / 38 eps" tag + show name | hero foot, full width, 120 px tall | sp-marquee 40 s linear | 04-show-avatars-strip.webp (cropped to 5 circles via object-position) — or text-only cards if crop weak |
| K6 | Spotify slot activation look | slot tab "Slot 01 · Pre-roll 15 s" with amber numeral on each card | bottom of each slot card | none | – |

---
## 3. Hero / first screen
**hero_composition: product-grid · hero_text: beside-photo · hero_footer: card-row · hero_fingerprint: product-grid/beside-photo/card-row**
- product-grid: the photos sit as three equal-width portrait slot cards (0.62:1, r10, gap 12) in the right 58% of the container; tops offset 0 / 56 / 24 px; hero has `overflow:clip` so cards are cut at the bottom edge (Spotify clipping). Not full-bleed, no text on photos except the small slot tab.
- beside-photo: headline block in the left 40% (max 520 px), vertically centred, on charcoal #17171A. H1 clamp(3rem, 6vw, 4.75rem)/1.05, ls -0.04em; line 1 weight 800 white, line 2 weight 400 vermilion #E23B2F. Lede 20/32 500 #FFFFFF at 80% opacity, ≤ 2 sentences. Buttons: primary vermilion pill "Request the sample kit" (r999, 52 px tall, white text, hover #BF0000 0.28 s cubic-bezier(.4,0,.2,1)); secondary white outline pill "See the rates" (#rates).
- card-row: full-width row at the hero foot (120 px, top border 1px rgba(255,255,255,.16)) of 5 show cards on #313036 r10 (avatar circle 64 px + micro-label + show name), duplicated aria-hidden for sp-marquee.
- Hero height: min(100svh − header, 820 px) desktop. Header 44 + 80.
- Mobile 390: strip 44 (text shortened, pill only); headline first (H1 clamp min 3rem, max 2 lines each), lede, buttons stacked full width; then the three columns become one horizontal scroll row of 3 cards (each 62vw, snap) — not absolutely positioned, no vertical type; card row of shows below (marquee keeps running, slower 60 s). No text over photos except the in-card tab (inside card flow, not absolute over other text).
- First-screen saturated share ≤55% (vivid): vermilion strip + H1 line 2 + CTA + amber numerals ≈ 12–20%; the warm photos count — keep under 55% via scripts/check-first-screen.py.

---
## 4. Home blocks (order, landing-longform; anchors; one repeated CTA "Request the sample kit" → #request)
| # | Block (anchor) | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 1 | Hero product grid (#top) | promise + slots as objects | §3 | 01, 02, 03 (+04 avatars) | H1 6 words, lede 35 words |
| 2 | The problem (#problem) charcoal | why shows undercharge | photo left 5/12 (4:5, r0) + text right 7/12: H2 + 3 short paragraphs (≈110 words) + hairline | 05-host-recording | 110 w |
| 3 | What is in the kit (#kit) pale grey #F6F6F6 band | S1 pair-swap rows ×3 | S1 | 06-kit-desk-sheet, 07-onesheet-flatlay, 08-script-pencil | each tile 45 w |
| 4 | Audience fit (#fit) charcoal | who we take on | Rakuten circle disc 432 px left (photo 09, scrim, label "Fit check", outline pill) + 3 figures right in a row (sp-count): "3,000+ verified listeners", "12 shows on the desk", "4 slots per episode"; under them 3 fit criteria in 2-column ruled list | 09-listener-commute | 80 w |
| 5 | How a desk week runs (#week) white | Mon–Thu rhythm, 4 steps in one horizontal row (not vertical timeline) | 4 equal cards #F6F6F6, amber-less numerals 01–04 vermilion, small 3:2 photo above cards 1 and 3 only | 10-sales-call, 11-mixing-console | 4×35 w |
| 6 | Rates & slots (#rates) charcoal | price discipline | left: H2 + note; full-width rate table (6 rows) on ≥782 px; price column right, nowrap; ends with CTA pill | – (no photos; no reveal) | table |
| 7 | Full-width parallax band | breathing photo, one line statement | full-bleed Cover, image 12-studio-window, sp-parallax --sp-par 8%, foreground H2 "One price per slot, every episode." on #17171A scrim .55 left aligned in container | 12 | 1 line |
| 8 | Request the sample kit (#request) vermilion flat panel inside charcoal | the one conversion | 2 columns: left H2 white + 3 bullets of what you receive + Mara Lindqvist portrait (13-portrait-mara, 1:1 r50% 96 px); right form slot on #FFFFFF card r10 | 13 | 60 w |
| 9 | Notes + newsletter (#notes) white | 3 latest posts (micro-label row, 3:2 image) + newsletter strip (email + submit) | 3 cards + strip | post featured images 14, 15, 16 | – |
| – | Footer charcoal | address, hours, anchors, legal | 4 columns | – | – |
Home photo positions: 01,02,03,04,05,06,07,08,09,10,11,12,13 + 3 post images = 16 (≥8).
Home ≥250 English words, ≥3 narrative paragraphs (block 2 + kit tiles).

### Difference from recent themes
| Theme | Home order | Ours differs because |
|---|---|---|
| Akinai Cohort | split hero + booking bar → ticker → who-cards → band → reading wheel → 5-day columns → fees | no split photo hero, no ticker, no wheel; product grid hero + pair-swap tiles |
| Nedan Partners | hero → problem photo|text|photo → cell track → ruled case rows → ghost slate | our problem block is single photo + text; no cell track, no ghost phrase |
| Henshu Studio | rail + hero → flat-plan wall → cover shelf → essays | no rail, no wall/shelf; mosaic rows with flat colour tiles |
| Enshu Academy | full-bleed + tick strip → stage → masonry → ghost → facilitators | no full-bleed overlay hero, no masonry, no facilitator row |

---
## 5. Inner pages (≥8)
1. **About — The desk** (about): founding story 2019, Rotterdam office, pricing philosophy; 2 S1 rows; team of 7 named people as a 2-column list with small 1:1 portraits (not a 4-person grid). Images 13, 17.
2. **Rates & slots** (page-rates): 6 slot cards (S2) + full rate table + what's included + payment terms. Image 02.
3. **Sample kit** (page-kit): 3 S1 rows (host desk, one-sheet, mid-roll script) + what a sponsor sees + CTA. Images 06, 07, 08.
4. **Shows represented** (page-shows): featured show S1 row + 8 show cards 0.62:1 in 3 equal columns (5 shows from hero + 3 more). Images 04, 18.
5. **How it works** (page-process): 4 steps as slot cards, timeline in weeks (week 0–4), FAQ (6 Q). Image 10.
6. **Case notes** (stories, category "Case notes"): 4 posts, each opens with charcoal-tile S1 row. Images 14, 15, 16, 11.
7. **Contact** (contact): address, hours, form slot + mailto fallback, map-free directions text. Image 17.
8. **Newsletter — Rate Notes** (newsletter): standalone signup page (waitlist for the 2027 rate card), email + submit. Image 18.
9. **Notes** (news, posts page, empty content), single, archive/category, tag templates.
10. **Privacy**, **Terms**, **Thanks** (landing track).
Rule: no image repeats within one page.

---
## 6. Colour (source: reference-tokens.md (a); vivid; first-screen saturated ≤55%)
| Token | Hex | Share (site) | Source |
|---|---|---|---|
| base / ground | #17171A | 55% | Spotify ground #111111 +5% lightness (token a) |
| panel | #313036 | 8% | Rakuten charcoal #313036 (token a) |
| primary vermilion | #E23B2F | 12% site / ≤25% first screen | design-plan hex; Rakuten red family #BF0000 brightened for dark ground |
| primary-deep (hover) | #BF0000 | <1% | Rakuten brand red (token a) |
| white | #FFFFFF | 12% | Rakuten white |
| pale band | #F6F6F6 | 12% | Rakuten pale grey |
| ink on light | #000000 → use #17171A | text | Rakuten text #000 |
| point amber | #FFC862 | <2% (slot numerals only) | Spotify amber card fill |
| hairline light / dark | #CCCCCC / rgba(255,255,255,.16) | – | Rakuten 1px #CCC |
Contrast: white on #E23B2F 4.2:1 → buttons use 600 weight ≥16 px (large-text AA); body text on vermilion tiles 18 px 500. Kept the reference relation: dark ground + one flat red tile + white pills.

## 7. Type (font_direction: sans)
- Latin display: **Schibsted Grotesk** (400, 600, 800; variable woff2). Latin body: **Onest** (400, 500, 600).
- zh-TW stack: "Schibsted Grotesk", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif (display, bundled Noto Sans TC subset); body: "Onest", "PingFang TC", "Microsoft JhengHei", "Noto Sans TC" system, sans-serif (body must not contain bundled zh family per repo gate → use system names only).
- ja stack: display "Schibsted Grotesk", "Noto Sans JP", "Hiragino Sans", "Yu Gothic", sans-serif; body "Onest", "Hiragino Sans", "Yu Gothic", sans-serif.
- Loaded via theme.json fontFamilies + fontFace (editor = front); zh-TW/ja subsets from Hokuto/Hada method; copy shared/inc/editor-lang.php if `:lang(` rules exist.
- Scale (theme.json fontSizes): xs 0.75rem (micro-label 12px, ls .08em, uppercase) · s 0.875 · m 1rem (body 16/1.7 ls .01em; Rakuten .03em → .01em for Onest) · l 1.25rem (lede 20/32 500, Spotify) · xl 1.875rem (H3/band H2 30/36 600 ls .02em, Rakuten) · xxl clamp(2.25rem,4vw,3rem) H2 800 ls -0.03em · display clamp(3rem,6vw,4.75rem) H1 (Spotify 64 px = 4rem; max 4.75rem ≥4.25rem) ls -0.04em, lh 1.05.
- CJK: sizes ×0.75 for display, body lh 1.85; fr/de hyphens:auto.

## 8. Spacing, radius, decoration (tokens c, d, f)
- Container 1096 px (Rakuten), wide 1312 px (Spotify gutter 64 at 1440). Section pad 96 px desktop / 64 mobile (Rakuten ~90).
- Radius: tiles 0 (Rakuten); slot/show cards 10 px (Spotify); pills 999; disc 50%. No shadows anywhere.
- Outline pill 164×52 r26 1px + chevron; solid pill white or vermilion.
- Hairline under H2 1px, 16 px gap; micro-label "● Kind / 12 Jan" with 6 px dot in vermilion.
- Back-to-top 40 px circle outline.

## 9. Responsive
- 390 px: no vertical text, no absolutely positioned labels over text on the first screen; slot tabs live inside card flow. No horizontal overflow (hero card row uses overflow-x:auto inside its own container, page has none; marquee track clipped by `overflow:clip`).
- Rate table: at ≥782 px full container width (1096), columns Slot | Length | Placement | Per episode | Per quarter (4 ep.); price columns `white-space:nowrap; text-align:right`, never cut (auto-gates checks 800 and 1280). Below 782 px every table becomes stacked cards (each row a block, label: value pairs via data-label written in markup, not CSS content text).
- Pair rows stack at ≤781; 4-step row → 2×2 at ≤1024, 1 col at ≤600.

## 10. Images (12–18; STYLE string identical for all)
STYLE: `film-grain 35mm documentary photograph, 35mm portrait-film look, visible fine grain, slight halation on highlights, warm neutral colour, high contrast with deep charcoal shadows, natural window light, modern international office and studio settings, diverse people, candid, no text, no logos, no brand marks, no readable writing on paper`
| # | File | Subject / composition | Used (page · block) | Home |
|---|---|---|---|---|
| 01 | 01-hero-desk-light.webp | portrait 4:5: host desk at sunrise, two broadcast mics, window light flare, laptop closed | Home hero centre card (parallax) | ✔ |
| 02 | 02-hero-onesheet.webp | portrait: printed one-sheet (blank-looking layout blocks, unreadable) on charcoal desk, hand with pen | Home hero col 1 · Rates intro | ✔ |
| 03 | 03-hero-script.webp | portrait: script page with pencil marks beside headphones, top light | Home hero col 3 | ✔ |
| 04 | 04-show-hosts-row.webp | landscape: five diverse podcast hosts headshots in a row against plain wall (cropped into avatars) | Home hero card row · Shows | ✔ |
| 05 | 05-host-recording.webp | 4:5: host mid-sentence at mic, side light | Home problem | ✔ |
| 06 | 06-kit-desk-sheet.webp | 3:2: overhead desk with kit folder, mic, coffee | Home kit R1 · Kit page | ✔ |
| 07 | 07-onesheet-flatlay.webp | 3:2: printed sponsor sheets fanned flat, unreadable | Home kit R2 · Kit page | ✔ |
| 08 | 08-script-pencil.webp | 3:2: close-up of script and pencil, timer | Home kit R3 · Kit page | ✔ |
| 09 | 09-listener-commute.webp | 1:1: professional listening with earbuds on a train at dawn | Home fit disc | ✔ |
| 10 | 10-sales-call.webp | 3:2: account lead on a video call at a desk | Home week step 1 · How it works | ✔ |
| 11 | 11-mixing-console.webp | 3:2: hands on small mixing console, levels | Home week step 3 · Case note 4 | ✔ |
| 12 | 12-studio-window.webp | 21:9 wide: empty small studio, acoustic panels, window light | Home parallax band | ✔ |
| 13 | 13-portrait-mara.webp | 1:1: Mara Lindqvist, 40s, at desk | Home request · About | ✔ |
| 14 | 14-case-saas.webp | 3:2: two hosts recording in a meeting room | Case note 1 · Home notes | ✔ |
| 15 | 15-case-logistics.webp | 3:2: host recording on location in a warehouse office | Case note 2 · Home notes | ✔ |
| 16 | 16-case-fintech.webp | 3:2: remote interview setup, laptop + mic | Case note 3 · Home notes | ✔ |
| 17 | 17-desk-team.webp | 3:2: small team around a table reviewing rate sheets | About · Contact | |
| 18 | 18-headphones-shelf.webp | 3:2: shelf of headphones and cables, grain | Shows featured · Newsletter | |
Total 18. Under 300 KB, ≤2000 px, no cut-outs.

## 11. Fixed facts (brand.md, all pages, five languages identical numbers)
- Founded 2019, Rotterdam (Wijnhaven 88, 3011 WS Rotterdam, NL — fictional unit). Hours Mon–Thu 09:00–17:30 CET, Fri closed (writing day). Email desk@baitaidesk.example.
- People (7): Mara Lindqvist (founder, rate desk), Tobias Achterberg (sponsor accounts), Ines Duarte (show onboarding), Kenji Oduya (scripts & reads), Leila Haddad (audience data), Samuel Brandt (billing & contracts), Aiyana Moreau (kit design).
- Shows on the desk: 12. Hero row shows (fictional): Ledger Hours, Fleet Notes, Stack & Margin, The Procurement Room, Quiet Compliance; + Shift Report, Unit Economics Weekly, The Freight Desk.
- Rates (per episode, EUR, 6 items): Pre-roll 15 s €280 · Mid-roll 60 s €640 · Mid-roll 90 s host-read €820 · Post-roll 30 s €190 · Episode presenting sponsor €1,450 · Quarter package 4 episodes mid-roll 60 s €2,300. Minimum audience 3,000 verified listeners per episode; 4 slots per episode max.
- Process (4 steps, weeks): 01 Fit check (week 0, 30-min call) · 02 Kit build (week 1–2) · 03 Sponsor outreach (week 2–4) · 04 Reads & reporting (each episode, report within 7 days).
- Desk fee: 18% commission on booked slots, no retainer.
- Case notes (4): Ledger Hours (rate from €150 to €640 mid-roll), Fleet Notes (first presenting sponsor), Stack & Margin (quarter packages), The Freight Desk (cleaning up free reads). No claimed guarantees, no real brands.

## 12. Scroll effects (≤3 types + parallax; pipeline/scroll-effects-spec.md)
| Effect | sp-* | Block | Source | Trigger / time / easing |
|---|---|---|---|---|
| Parallax | `sp-parallax` | Hero centre card (img 01) `--sp-par: 10%` desktop / 6% mobile; parallax band (img 12) `--sp-par: 8%` / 6% | Rakuten hero slow video loop | scroll-driven view(); fallback IO+translate3d |
| Stagger reveal | `sp-stagger` + `sp-reveal sp-reveal--up` (kit tiles use `--left/--right`) | Kit rows (#kit), week cards (#week), notes cards | Spotify card activation | on entry, 0.8 s cubic-bezier(.23,1,.32,1), 0.12 s steps, 24 px |
| Count | `sp-count` | three fit figures (#fit) | Rakuten/Spotify figures (support) | on entry 1.2 s easeOutCubic |
| Marquee | `sp-marquee` | hero show card row | continuous | 40 s linear (CSS var), reduced-motion static |
Header collapse is theme CSS (sticky, no listener). Hero: no reveal. Forms, rate table, legal text: no reveal.
Parallax detail: block 7 Cover `sp-parallax` with background 12, foreground H2 in a static inner group (not in the moving layer); hero: card figure wraps `img` (figure>img), card has `overflow:clip`; foreground headline in a separate column. Mobile keeps both.

## 13. Form contract v1 (steps/form-contract-v1 present)
- Copy pipeline/assets/forms/shippress-forms.php → inc/, CSS & editor JS → assets/, require in functions.php.
- `shippress_form_slot` positions: Home #request (block 8, right card, type contact/kit request); Contact page main column; Kit page bottom (type contact). Each keeps a mailto fallback button "Email the desk for a sample kit" → mailto:desk@baitaidesk.example?subject=(i18n). Never link to own /contact/.
- Newsletter: standalone page "Rate Notes" (waitlist for the 2027 rate card) + home block 9 strip + footer strip: email (required) + submit. Priority MailPoet → MC4WP → explicit CF7/WPForms newsletter id; no plugin → native mailto POST with the typed address and notice "This opens your mail app to send the request — you are not subscribed yet."
- Fields (contact/kit): name*, work email*, show name*, average listeners per episode (select: <3,000 / 3,000–10,000 / 10,000+), message, consent checkbox*. Newsletter: email*.
- Tokens: light (on #FFFFFF card): bg #FFFFFF, border #CCCCCC 1px, text #17171A, radius 10 px, focus ring 2px #E23B2F offset 2px, submit vermilion pill white text, hover #BF0000. Dark (footer/newsletter on #17171A): bg #313036, border rgba(255,255,255,.24), text #FFFFFF, focus 2px #FFC862, submit white pill charcoal text. Error #FF6B5E on dark / #BF0000 on light + text message; success #2F9E6B text + icon. Map all to `--sp-form-*`.
- Five-language copy for labels, placeholders, submit, fallback, notice, mail subject via semantic keys in inc/i18n/en.php (L10N_SEMANTIC=1).
- No reveal on forms; no form on the first screen.

## 14. Home acceptance checklist
- [ ] Header: vermilion strip + centred nav; strip scrolls away, nav sticks (no scroll listener).
- [ ] Hero = product-grid/beside-photo/card-row: 3 equal portrait slot cards right, r10, staggered tops, clipped; headline left 800/400 mix ≥4.25rem max; card row of 5 shows with marquee. Not full-bleed overlay.
- [ ] KV K1–K6 all visible at 1440×900.
- [ ] S1 pair-swap rows: flat vermilion/charcoal/grey tiles, 0 gap, 0 radius, notch, sides swap.
- [ ] Circle disc used once (#fit) + 3 counted figures.
- [ ] Rate table full width ≥782, prices nowrap right; stacked on mobile; numbers match brand.md.
- [ ] Parallax on hero card and band 7; check-parallax.mjs passes desktop+mobile.
- [ ] ≥8 home images (target 16), no repeats on page, ≤300 KB.
- [ ] One CTA label "Request the sample kit" repeated (strip, hero, rates, band area, request).
- [ ] Form slot in #request with mailto fallback; newsletter strip with email+submit.
- [ ] ≥250 words, 3+ narrative paragraphs; first-screen saturated ≤55%; 390 px no overlap/overflow; auto-gates pass.

## 15. Similarity table (target 80%)
| Dimension | Reference value | This theme |
|---|---|---|
| Ground colour | Spotify #111111 65% | #17171A 55% |
| Accent | Rakuten red #BF0000 flat tile | #E23B2F flat tile, #BF0000 hover |
| Light bands | Rakuten #F6F6F6 47% | #F6F6F6 lower bands 12% |
| H1 | Spotify 64/70.4 400+800, -0.06em | clamp(3–4.75rem)/1.05 400+800, -0.04em |
| H2 band | Rakuten 30/36 600 .6px | 30/36 600 .02em (xl) |
| Body | 16 px ls .03em | 16/1.7 ls .01em |
| Container | Rakuten 1096 px | 1096 px |
| Mosaic | 720 photo + 360 tile, 0 gap, r0, notch 24×12 | 720 + 376, 0 gap, r0, notch 24×12 |
| Cards | Spotify 0.6:1 r10 gap 12, 3 cols staggered | 0.62:1 r10 gap 12, 3 equal cols, offsets 0/56/24 |
| Disc | 432 px circle, scrim, outline pill | 432 px, scrim .45, outline pill 164×52 |
| Pills | r999 white solid; outline 164×52 r26 | same |
| Header | strip 50 + 80, collapse to 84 at 140 px | strip 44 + 80, strip scrolls away, nav 64 |
| Motion | 0.28 s cubic-bezier(.4,0,.2,1); card fade-in; slow hero loop | hover 0.28 s same curve; sp-stagger; sp-parallax |
| Shadows | none | none |
| Imagery | documentary photo 3:2, portrait cards | film-grain documentary photo 3:2, 4:5, 0.62:1 |
