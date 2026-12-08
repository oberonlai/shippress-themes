# Design spec — Yobikomi Partners (yobikomi-partners) · b52-3 · business · business-services · marketing track
Reference: https://www.cvent.com/en (main) · Secondary: https://www.sansan.com/ · Tokens: brand/reference-tokens.md · Screens: brand/ref/*.png
Industry: demand-generation agency for industrial IoT vendors (sensors, gateways, edge controllers). Their pipeline still starts on the trade-show stand; we plan the accounts before the show, run the stand programme, and hand qualified scans to sales after it. Type: business (WooCommerce-compatible, not required). Five languages: en, zh-TW, ja, fr, de.
Imagery: **photo**, documentary trade-show photography (IMAGERY = photo in stage-a.md). No illustration. Sansan's 3D hero art is not used.
Plan row: archetype card-mosaic · hero product-grid-hero · nav split · first_screen three-equal-columns · page_structure results-first-case-wall · palette vivid cobalt `#1D4ED8` / white on ink · font_direction sans.
Similarity target: 80% on colour relationship, image treatment, scroll motion, decoration and layout. All photos and copy are our own. No reference assets, text or logos.
One CTA label site-wide: **"Request an account map"** → `/account-map/`.

---
## 1. Signature techniques (borrowed, must be obvious)

### S1 — Open-L stat wall (Cvent stat cells) — https://www.cvent.com/en (ref/scroll-cv-900.png)
- Reference: ink band, 2×2 cells, each 668×191, gap 24 px. Every cell has a **6 px solid accent rule on its top edge and right edge only**, so the cells read as four open "⌐" frames stepping across the band. Numeral 64 px mono 400 white, label 18 px 600 white under it. Cell padding 40 px. No fill, no radius, no shadow.
- Ours: home block 3 (#numbers), ink `#0A1020`. 2×2 grid at container 1360, gap 24 px. Each cell has min-height 191 px and padding 48/40 px. Borders are `border-top: 6px solid #1D4ED8; border-right: 6px solid #1D4ED8`, with the left and bottom edges open. Numeral is Space Grotesk 400 4rem/1 (64 px), white, ls -0.01em. Label is IBM Plex Sans 600 1.125rem, white. A one-line note follows in 0.9375rem `#9DB8FF`.
- Cell content (fixed, §11): `11` shows worked in 2026 · `40` accounts on every map · `48 h` from badge scan to your CRM · `5` languages on our stands.
- Must not dilute: 6 px (not 2 px), full-saturation cobalt (not tint), only two edges per cell, ink ground. Do not add a fill, a radius or an icon. Do not turn it into a dashboard or chart.
- Motion: numerals use `sp-reveal sp-count`.
- Mobile ≤781: one column. Each cell keeps top and right rules, padding 32/24, numeral 3rem.

### S2 — Metric-first case wall (Sansan "Success Stories" cards + Cvent person cards) — https://www.sansan.com/ (ref/scroll-sn-3000.png), https://www.cvent.com/en (ref/scroll-cv-2700.png)
- Reference: Sansan uses white cards with a 1 px grey frame, a 3:2 photo of two people at a company reception, three **solid blue pill chips** (sector / goal / size), a bold company name and a one-line headline. Cvent person cards are 437 px wide (3 across at gap 24), r0, with a 1 px dark frame, a 3:2 photo flush to the top, a 12 px caps micro-label, a bold proof figure line and a caps link with a trailing arrow and 1 px underline.
- Ours: home block 2 (#work), white ground, placed directly under the hero (results-first). There are 4 cases (§11).
  - **Featured card** (case 01, full container 1360): 1 px `#0A1020` frame, r0. Photo on the left is 816×544 (3:2, flush to the frame). The text column on the right has padding 48. Order inside the text column: metric in Space Grotesk 500 4rem cobalt `#1D4ED8` ("+12 pts"), then a metric label in Plex 0.9375rem `#4A5368`, then the chip row, then the company name in Plex 600 1.125rem, then a 2-line proof in Plex 1.0625rem/1.7, then a caps link "Read the case →".
  - **Three cards** below (cases 02–04), each 437 wide, gap 24, margin-top 24. Each has a 1 px `#0A1020` frame and r0. Order: **metric block first** (padding 24/24/16, Space Grotesk 500 2.5rem cobalt figure + 0.875rem label), then the photo 3:2 flush across the full card width, then the body (padding 24): chips, company, one-line proof, link.
  - Chips: three pills, r999, height 28, padding 0 14, Plex 500 0.8125rem, solid cobalt `#1D4ED8` with white text, gap 8, wrapping. Order: sector / goal / company size. This is the Sansan solid pill, kept solid rather than outlined so the cobalt reads vivid.
  - Link: Space Grotesk 500 0.875rem caps, ls .08em, `#0A1020`, `border-bottom: 1px solid currentColor`, padding-bottom 6, trailing "→" written in the markup. On hover the text and line go cobalt over 0.3 s ease (Sansan hover token).
- Must not dilute: the metric comes **before** the photo, the frame is dark 1 px (not grey and not a shadow), chips are solid cobalt, radius is 0.
- Motion: the wall Group has `sp-stagger`, and each card has `sp-reveal sp-reveal--up`.
- Mobile: all four cards stack in one column. The featured card stacks as metric/text first, then the photo.

### S3 — Show-cycle tab panel (Cvent "Discover the difference") — https://www.cvent.com/en (ref/scroll-cv-3600.png)
- Reference: centred mono caps H2 at 48 px. Below it is a tab row of tracked caps labels at 20 px: the current tab is ink with a **2 px accent underline**, and the others are mid-grey. Under the row is a framed wide card with a 1 px frame and r0: the photo flush on the left (~544 px) and a caps H3 at 36 px with text on the right.
- Ours: home block 5 (#cycle), white ground. H2 "THE SHOW CYCLE" is centred, caps, 3rem. The tab row is centred with gap 64 and has three tabs: **BEFORE THE SHOW · ON THE STAND · AFTER THE SHOW**. Tabs are Space Grotesk 500 1.25rem caps, ls .06em. The current tab is `#0A1020` with a 2 px `#1D4ED8` underline, offset 10 px. Inactive tabs are `#6B7385`, and hover shows the underline at 0.3 s.
- Panel: a 1360 card with a 1 px `#0A1020` frame. The photo column on the left is 50% width (680), 3:2 crop, min-height 453, and wrapped in `sp-parallax` with `--sp-par: 8%`. The text column on the right has padding 56/48 and contains: micro-label "Phase 01 · weeks −10 to 0", H3 caps Space Grotesk 500 2.25rem/1.25, two paragraphs, a 3-item list with 6 px cobalt square bullets, and a caps link.
- Tab mechanics: the tab row is a `core/buttons`-free Group with class `yp-tabs`. It holds three paragraph links (`href="#cycle-before"` and so on), and `aria-current="true"` on the active link. There are three panel Groups with class `yp-tabpanel` and ids `cycle-before`, `cycle-stand` and `cycle-after`. A small click-only script `assets/yp-tabs.js` does no scroll listening. It sets `hidden` on the inactive panels, `aria-selected` and `role=tab`/`tabpanel`, and handles arrow keys. **No-JS and the editor show all three panels stacked**, and each panel has its own H3, so nothing is lost. `?sp-static` still runs the tab script, so screenshots show panel 1.
- Must not dilute: the 2 px cobalt underline on the active tab, caps tracked labels, a framed flush photo and caps H3. No pills, no rounded tabs, and not an accordion.
- Mobile: the tab row becomes a 3-cell grid with labels on 2 lines at 0.875rem. Do not make it horizontally scrolling. The panel stacks with the photo on top (3:2) and the text below (padding 24).

### Supporting decoration
- **Logo row (Cvent logo band)**: 5 fictional vendor wordmarks per row at 220×90, white on ink, pitch 232 px. Used as the hero foot (§3).
- **Cobalt caret**: Cvent has an accent vertical bar beside the H1. Ours is a 6 px × 0.9em cobalt bar left of the H1 line 1, as a `border-left` on the H1 with padding-left 24. It is not text.
- **Caps arrow link** with 1 px underline (Cvent), everywhere.
- **Buttons**: solid cobalt, r2, height 52, padding 0 28, Space Grotesk 500 1rem caps, ls .06em. Outline button: 1 px white on ink or 1 px ink on white, same size.
- **Micro-label**: Space Grotesk 500 0.75rem caps, ls .12em, `#6B7385` on white and `#9DB8FF` on ink, above section H2s and card titles ("Case 02 · Process metering").
- No shadows anywhere. Radius 0 on photos and cards.

### Continuation into inner pages (≥4; each S-technique appears on ≥3 inner pages)
| Page | S1 open-L cells | S2 metric-first cards / chips | S3 tab panel | Logo row / caret |
|---|---|---|---|---|
| Work (case wall) | 2×2 "across four cases" figures | full wall: featured + 3 cards, plus a filter-free chip legend | – | logo row 10 (2 rows) |
| Case study: Halden Controls | 2×2 result cells (meetings, rate, scans, days) | chip row under H1 | Before / On the stand / After tabs for this case | caret on H1 |
| Services | 4 service cells in open-L 2×2 (map, outreach, stand, follow-up) | – | tab panel repeated per phase (3 tabs, other photos) | caret |
| Show cycle (method) | – | chips on each phase ("weeks −10 to 0") | the main page body: large tab panel, then all 3 phases in full text | caret |
| Pricing | open-L frame around the "Full show cycle" highlight cell | chips "per show / per day / per year" on rows | – | caret |
| About | 2×2 agency facts (founded 2016, 7 people, 11 shows, 5 languages) | people as framed text cards with role chips | – | logo row |
| Account map (request) | 2×2 "what is in the map" cells | – | – | caret |

---
## 2. Key visual concept

**(1) Reference first-screen concept.** Cvent's first screen (ref/cvent-first.png) is a dim, grainy documentary video loop of a conference networking crowd: people with lanyards talking over coffee in a hall. A monospaced caps headline sits at left in three lines with an accent caret, with a one-line lede under it. On the right are a solid mint "Explore the platform" button and an outline white "Request a demo" button. Directly below the footage, an ink band carries a row of customer logos in white (ref/scroll-cv-900.png). Story: *events are where business relationships and revenue actually begin, and serious organisations trust us to run them.* Signature motion: the hall footage keeps moving under a still headline, while the page around it stays calm (no scroll reveals).

**(2) Our conversion scene.** Industrial IoT vendors still win their pipeline on the expo stand. Our first screen shows the same story of *business begins on the event floor*, with the same image type (documentary hall photography, people and lanyards, real light) and the same motion concept (the picture moves, the words stay still). The scene is split across the three moments we sell: **a crowded vendor booth**, **a badge being scanned at the stand counter**, and **an engineer demonstrating a sensor on a test rig to two visitors**. The plan fixes the composition as collage / below-photo / logo-row, so the single video band becomes **three equal documentary photo columns**. Each column drifts at its own parallax speed, our still equivalent of a live loop. The headline moves **below** the pictures, and the Cvent logo band becomes the hero foot with 5 fictional vendor wordmarks. The single cobalt CTA "Request an account map" replaces the demo button.

**(3) KV checklist (all six are built in the first screen at 1440×900 and visible without scrolling, except K6 which is home block 3):**
| # | Reference element | Our equivalent | Position (1440×900) | Motion | Image |
|---|---|---|---|---|---|
| K1 | Dim documentary hall footage filling the hero | Three equal photo columns, 0 gap, r0, 1 px `rgba(255,255,255,.16)` hairlines between: booth crowd / badge scan / sensor demo | y 82–522, x 40–1400, 3 × 453×440 | `sp-parallax` per column, `--sp-par` 6% / 10% / 8% (mobile 6/6/6) | 01, 02, 03 |
| K2 | Mono caps H1 at left with accent caret | Space Grotesk 500 caps H1 4.5rem/1.05, ls .04em, white on ink, **below the photos**, left, with 6 px cobalt caret | y 562–714, x 40–900 | none (hero: no reveal) | – |
| K3 | One-line lede beside the headline zone | Lede 1.0625rem/1.7 `#9DB8FF`→white, 3 lines, right column | y 566–653, x 960–1400 | none | – |
| K4 | Solid accent button + outline button | Solid cobalt "Request an account map" + caps underline link "See the case wall →" (#work) | y 677–729, x 960–1400 | 0.3 s ease colour on hover | – |
| K5 | White customer logo band on ink | Logo row: micro-label "On the floor with" + 5 fictional vendor wordmarks 220×90, white at 85% | y 778–868, x 40–1400 (1 px hairline above at y 762) | static ≥782; `sp-marquee` <782 | SVG marks (no photo) |
| K6 | Stat cells with 6 px accent rules (directly below the logo band) | Open-L stat wall (S1) as home block 3, after the case wall | home block 3 | `sp-count` | – |
Header (support, not a KV row): ink split header, so the photos start right under it. Cvent's dim footage sits under a white header. Ours is ink so the whole first screen is one dark field like the reference footage band.

---
## 3. Hero / first screen
**hero_composition: collage · hero_text: below-photo · hero_footer: logo-row · hero_fingerprint: collage/below-photo/logo-row**
- **collage**: a three-equal-column photo collage of documentary photos 01, 02 and 03. It is a disciplined grid: equal widths, equal tops, 0 gap with 1 px hairlines, r0. It is not scattered, tilted, overlapping or cut-out. Container is 1360 (40 px side padding, Cvent). Each column is a Group `sp-parallax` with style `--sp-par:6%` / `10%` / `8%`, `overflow:clip`, height 440 (desktop), containing `figure>img` with object-fit cover. Crops: 01 people mid-frame, 02 hands and scanner centred, 03 rig and engineer centred. No text, labels or chips over any photo.
- **below-photo**: the H1 and lede sit entirely **under** the photo band on the ink ground (padding-top 40). This is a 2-column row. The left column (8/12) holds the H1 "THE PIPELINE STILL STARTS ON THE STAND" in 2 lines at 1440, with the cobalt caret. The right column (4/12) holds the lede ("We plan the accounts before the show, run your stand like a sales floor and hand qualified scans to your team within 48 hours.") and a CTA row. Nothing overlaps a photo. This is **not** full-bleed overlay.
- **logo-row**: a 1 px hairline `rgba(255,255,255,.16)`, then a row with the micro-label "ON THE FLOOR WITH" (200 px) and 5 wordmarks (Gridline Sensors, Halden Controls, Norrvik Instruments, Ferro Telemetry, Kestrel Edge). Each wordmark is an inline SVG geometric mark (24 px: ring, hex, bars, triangle, square) plus the name as a paragraph in Space Grotesk 600 1.125rem white with opacity .85. Fictional names only, no real brands.
- Ground `#0A1020`, padding-bottom 32. Total height ≈ 900 at 1440: header 82 + photos 440 + 40 + text 152 + 48 + logo 90 + 32 ≈ 884.
- Difference from Baitai Desk's three-column hero: Baitai used portrait r10 cards with gap 12 and staggered tops, placed beside the headline. Ours is a zero-gap, square-cornered, equal-top band across the full container, with the headline below it and a logo foot.
- **Mobile 390×844**: header 64 (wordmark + "Menu" button). Photo 01 spans full width at 4:3 (390×292). Photos 02 and 03 sit side by side below it at 195×195 (1 px hairline). Then the H1 at 2.5rem caps (4 lines, ~176 px), the lede, and the CTA button at full width. The logo row starts below the fold and becomes `sp-marquee` (single line, duplicated `aria-hidden` group, clipped by `overflow:clip`). There is no vertical text, and no absolutely positioned label or chip over text or photos.

---
## 4. Home blocks (order; anchors)
| # | Block (anchor) | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 0 | Header (split) | nav | Ink 82 px. Left: wordmark "YOBIKOMI PARTNERS" (Space Grotesk 600 caps, with a 10 px cobalt square before it) + Work · Services · Show cycle. Right: Pricing · Notes · Contact + cobalt button "Request an account map". Sticky, no scroll listener. One menu only. | – | labels |
| 1 | Hero (#top) | KV, §3 | collage / below-photo / logo-row | 01, 02, 03 | H1 7 words, lede 30 words |
| 2 | Case wall (#work) | results first | S2: featured case + 3 metric-first cards; H2 left "THE CASE WALL" + micro-label "Results first"; caps link "All work →" right | 04 (featured), 05, 06, 07 | ~130 words |
| 3 | Numbers (#numbers) | agency facts | S1 open-L 2×2 on ink; H2 "HOW WE WORK THE FLOOR" left above the grid, 1 sentence right | – | ~60 words |
| 4 | Why the stand (#why) | narrative | Tint `#E8EEFF`. Left 5/12: micro-label + H2 caps "A SENSOR SELLS WHEN SOMEONE HOLDS IT". Right 7/12: **3 paragraphs** (~200 words). Below: framed full-container photo 1360×520 (`sp-parallax --sp-par:10%`, 1 px ink frame) | 08 | ~200 words |
| 5 | Show cycle (#cycle) | method | S3 tab panel, 3 panels | 09, 10, 11 | ~150 words (50 per panel) |
| 6 | Request (#request) | single conversion | Full-bleed **flat cobalt `#1D4ED8`** band (Cvent closing band). Left 7/12: micro-label white 70%, H2 caps white "REQUEST AN ACCOUNT MAP", lede, list of 3 items (what the map contains), price line "€2,400 per show · 40 accounts · ready in 10 working days", white solid button (ink text) "Request an account map" → /account-map/. Right 5/12: photo 4:5 framed 1 px white | 12 | ~80 words |
| 7 | Floor notes (#notes) | journal + newsletter | White. H2 "FLOOR NOTES" + "All notes →". Query loop of 3 latest posts: card with 1 px frame, 3:2 featured image, micro-label category · date, title Plex 600 1.25rem. Below: ink panel (1360, padding 48) with H3 "One email after every show season", a short line, and the **newsletter form slot** on the right | 13, 14, 15 (post featured images) | ~50 words |
| 8 | Footer | info | Ink. Wordmark + address + hours + email (§11). Columns: Work / Services / Company. Text link "Newsletter" (no second form on home). 1 px hairline, © line | – | – |
Home photo positions: 01–15 = **15** (≥8), with no repeats on the page.

### Difference from recent themes
| Theme | Home order | Ours differs because |
|---|---|---|
| Rinsho Society | full-bleed photo → ink statement panel → amber pill → gradient strip → logo row → join tab → long info | no full-bleed overlay; logo row is the hero foot, not mid-page; case wall comes second |
| Ajiwai Pictures | KV photo + caption track → red CTA → info bar → plate spreads → lookbooks → book | no caption track or spreads; three equal columns, then metric-first cards |
| Madoguchi Studio | dimmed full-bleed + giant H1 → four pilot cards → process timeline → framed panel → triptych → CTA | no overlay H1, no timeline (process is a tab panel), no 4-card row |
| Baitai Desk | product grid beside headline → problem → kit pair rows → disc + figures → 4-step row → rates table → parallax band → request → notes | equal-top zero-gap band with text below + logo foot; no pair rows, no disc, no rate table on home; stats are open-L cells |

---
## 5. Inner pages (≥8, slugs identical in five languages)
1. **Work** `/work/`: H1 caps + caret. Logo row with 10 wordmarks (2 rows, centred second row like Cvent). S1 "across four cases" cells. Full S2 wall (same 4 cases, longer proof, 2 paragraphs each). CTA band (cobalt). Photos 04–07 and 18.
2. **Case study: Halden Controls** `/work/halden-controls/` (child page): H1 + chip row; hero photo 04 at 3:2 with `sp-parallax 8%`; S1 2×2 result cells (31 → 74 meetings over two shows; 9% → 21% booth-to-meeting; 1,180 scans triaged; 48 h to CRM); S3 tabs telling this case Before / On the stand / After (photos 09, 10, 11); quote from the client's head of sales (fictional, named in §11); CTA.
3. **Services** `/services/`: intro; S1 open-L 2×2 of the four services (each cell has H3, 2 lines, and "from €" matching §11); S3 tab panel; "What we don't do" list (no paid ads, no booth construction); CTA. Photos 10 and 17.
4. **Show cycle** `/show-cycle/`: method page. Full-width framed photo 18 with `sp-parallax 10%`. Large S3 tab panel. Then the three phases written out in full (H2 + 3 paragraphs each) with chips "weeks −10 to 0 / show days / days 1–30". A 4-step process **list** (not a timeline): 01 Account map → 02 Pre-show outreach → 03 On the stand → 04 Follow-up and handoff. Photos 18, 09, 10 and 11.
5. **Pricing** `/pricing/`: the price table (§11, 7 rows). An S1 open-L highlight cell for "Full show cycle €14,500". Notes: EUR excl. VAT, travel billed at cost, no set-up fee. FAQ (5 questions as `core/details`). CTA. Photo 08.
6. **About** `/about/`: story (founded 2016 in Hannover after the founder ran booths for a sensor maker). S1 facts. People as 7 framed text cards (name, role chips, 2 lines; founder card has photo 16). Logo row. Photo 17 (team briefing).
7. **Account map** `/account-map/` (request page): what is in the map (S1 2×2: 40 accounts / named buyers / meeting hooks / floor plan route), price and timing, **contact form slot** (§13), mailto fallback. Photo 12.
8. **Notes** `/notes/`: the posts page (role `posts`, empty content). Archive cards like home block 7.
9. **Newsletter** `/newsletter/`: standalone subscribe page "Floor Notes by email": what you get (3 bullets), frequency (one email after each show season, ≈4 a year), newsletter form slot, privacy line. Photo 13.
10. **Contact** `/contact/`: address, hours, email, show-week note; **contact form slot**; map-free (address text only). Photo 15.
11. Posts (6 demo): categories *Before the show*, *On the stand*, *After the show*; tags *badge-scans*, *demo-scripts*, *account-maps*, *follow-up*. Featured images reuse 13, 14, 15, 09, 10 and 11.
Standard screens: home → front · about → /about/ · news → /notes/ · article → first post · category → /category/on-the-stand/ · tag → /tag/badge-scans/ · newsletter → /newsletter/ · contact → /contact/.
Templates: front-page, page, single, archive, category, tag (copy of archive with TAG wording), index, 404, search; header and footer parts.

---
## 6. Colour (source: reference-tokens.md (a); vivid; first-screen saturated cap 55%)
| Token | Hex | Role | Share | Source |
|---|---|---|---|---|
| ink | `#0A1020` | ground: hero, numbers, notes panel, footer, header; body text on white | ~45% | Cvent ink `#17201C` (L≈11%). Ours L≈8%, within ±5%. Hue moved from green-black to blue-black because the plan fixes cobalt, and green-cast ink makes cobalt look muddy |
| cobalt | `#1D4ED8` | buttons, stat rules, chips, metrics, tab underline, caret, request band | ~16% page (first screen ≈6%) | Cvent mint `#01EF6C` accent role (flat, never gradient) → plan hex `#1D4ED8`; Sansan blue `#004E98`/`#1E9BE9` relationship |
| cobalt-deep | `#1E40AF` | hover/pressed on light | <1% | derived |
| white | `#FFFFFF` | ground of case wall, cycle, notes; text on ink | ~32% | Cvent white |
| sky | `#9DB8FF` | secondary text and micro-labels on ink | small | derived from Sansan `#3DB7E8` sky relation |
| tint | `#E8EEFF` | narrative band (#why), table zebra | ~5% | Sansan pale `#E6F4FD` (±5%) |
| slate | `#4A5368` | secondary text on white | small | Cvent body grey |
| mist | `#6B7385` | inactive tab, micro-label on white | small | Cvent inactive tab grey |
| line | `#0A1020` 1 px / on ink `rgba(255,255,255,.16)` | frames and hairlines | – | Cvent card frame |
| signal | `#FFD23F` | focus ring on ink only | <1% | ours (keyboard visibility) |
- Contrast: white on cobalt 6.7:1 ✓, `#9DB8FF` on ink 9.6:1 ✓, slate on white 7.9:1 ✓.
- First screen: ink + photos dominate. Saturated pixels (cobalt button, caret, header button) ≈ 4–8%, plus whatever colour is in the photos. **Cap 55% (vivid)**, target ≤40%. Vividness comes from flat cobalt surfaces lower on the page (stat rules, chips, the full cobalt request band ≈ Cvent's 31% closing band). Do not tone the cobalt down to a tint.
- Avoid recent mains: Baitai vermilion, Rinsho amber, Ajiwai red. Cobalt is new.

---
## 7. Type (font_direction: sans)
- Latin display: **Space Grotesk** (variable woff2, 400–700, OFL). Latin body: **IBM Plex Sans** (400, 500, 600 woff2, OFL). Both are sans; no serif anywhere.
- zh-TW: display `"Space Grotesk", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif` (bundled Noto Sans TC 500 subset); body `"IBM Plex Sans", "PingFang TC", "Microsoft JhengHei", sans-serif` (repo gate: body must not contain the bundled zh family or a Japanese family).
- ja: display `"Space Grotesk", "Noto Sans JP", "Hiragino Sans", "Yu Gothic", sans-serif` (bundled Noto Sans JP 500 subset); body `"IBM Plex Sans", "Hiragino Sans", "Yu Gothic", sans-serif`.
- Load every family through theme.json `fontFamilies` + `fontFace` so the editor and front end match, including zh-TW and ja subsets made with the Hokuto/Hada method. Copy shared/inc/editor-lang.php to inc/ and require it, because style.css has `:lang(` rules. List every file in theme-meta.json `fonts[].files` with licenseFile, and put the family names in readme.txt.
- Scale (theme.json fontSizes; source Cvent token (b)):
  - `display` clamp(2.5rem, 5vw, **4.5rem**): H1 500 caps, lh 1.05, ls .04em (Cvent H1 64/70.4 mono caps → 72 px Space Grotesk caps; tracking imitates mono)
  - `xxl` clamp(2rem, 3.4vw, 3rem): H2 500 caps, lh 1.1, ls .04em (Cvent H2 48/52.8)
  - `xl` 2.25rem: H3 panel caps 500, lh 1.25 (Cvent H3 36/50.4)
  - `stat` 4rem: numerals 400, lh 1 (Cvent 64 mono)
  - `l` 1.25rem: card titles, tabs (Plex 600 / Space Grotesk 500 caps)
  - `m` 1.0625rem: body 17/1.7 Plex 400 (Cvent 16; Sansan 21/1.7 → middle)
  - `s` 0.875rem: links caps, meta
  - `xs` 0.75rem: micro-label caps ls .12em (Cvent 12 px caps)
- CJK: `text-transform` has no effect. Headings use ls .02em, size ×0.75 for display and H2, body lh 1.85, weight 500 for headings. fr/de: `hyphens:auto` on body and H2/H3; check the H1 wraps at 390 (de "DIE PIPELINE …" may need 2.25rem).

---
## 8. Spacing, radius, decoration (tokens c, d, f)
- Container (wide) 1360 = 1440 − 2×40 (Cvent). Text measure 760. Section padding 96 desktop / 64 mobile (Cvent 80–96). Card gap 24 (Cvent 437×3 + 24×2 = 1359).
- Header 82 px (Cvent), mobile 64.
- Radius: photos and cards 0 · buttons 2 px (Cvent) · chips 999 (Sansan) · inputs 2 px.
- Borders: card frame 1 px ink; on ink 1 px `rgba(255,255,255,.16)`; stat rules 6 px cobalt top+right; tab underline 2 px cobalt.
- Shadows: none (Cvent none; Sansan's soft button shadow not used).
- Photo ratios: hero columns 453×440 (≈1.03:1) · cards 3:2 · featured 3:2 816×544 · tab panel 3:2 · narrative band 1360×520 (≈2.6:1) · request 4:5 · notes 3:2.
- Transitions: hover 0.3 s ease (Sansan). Reveal 0.8 s `cubic-bezier(.23,1,.32,1)`, 24 px, stagger 0.12 s (sp-scroll defaults).

---
## 9. Responsive
- **390 px first screen**: no vertical text. No absolutely positioned labels, chips or captions over photos or text. H1 does not overlap the lede. No horizontal overflow (marquee clipped by `overflow:clip`).
- **Price table** (Pricing page; no table on home): at ≥782 px it spans the full container width (1360; never a narrow column). Columns: Service | What's included | Unit | Price (EUR). The price column has `white-space:nowrap; text-align:right` and a min-width of 9ch and is never cut (auto-gates check 800 and 1280). Below 782 px **every table** stacks: each row becomes a block with label/value pairs. The labels are written in markup (`<span class="yp-cell-label">`), never in CSS `content`.
- Grids: case cards 3 → 1 at ≤781 (2 at 782–1023). Stat wall 2×2 → 1 col at ≤781. Tab panel stacks at ≤781. Request band stacks with the photo after the text. Hero columns use the mobile collage in §3.
- Header: at ≤1023 the split links collapse into one "Menu" overlay (core navigation overlay). The CTA button stays visible at ≥600, and lives in the overlay below that.

---
## 10. Images (18; one STYLE string for all)
STYLE: `documentary trade-show photograph, high-key but honest exhibition-hall light, natural colour with a slight cool cast, fine 35mm grain, candid moment, shallow depth of field, modern international industrial technology expo, diverse professionals with plain blank lanyards and badges, neutral grey and white stand surfaces with small cobalt-blue accents, no text, no logos, no brand marks, no readable screens or signage`
| # | File | Subject / composition | Used (page · block, no repeats within a page) | Home |
|---|---|---|---|---|
| 01 | 01-hero-booth-crowd.webp | 4:5 → crop 1:1: busy vendor booth, small crowd of 5–6 visitors leaning toward a demo table, depth into the aisle | Home hero col 1 | ✔ |
| 02 | 02-hero-badge-scan.webp | 4:5: close-up of hands scanning a blank visitor badge with a handheld scanner at the stand counter, second person's lanyard in frame | Home hero col 2 | ✔ |
| 03 | 03-hero-sensor-demo.webp | 4:5: engineer mounting a small vibration sensor on a pump test rig, two visitors watching closely | Home hero col 3 | ✔ |
| 04 | 04-case-halden.webp | 3:2: two people at a stand beside an electric-motor rig with clip-on sensors, mid-conversation | Home case featured · Work · Case study hero | ✔ |
| 05 | 05-case-norrvik.webp | 3:2: cut-away pipe section with inline flow meter on a stand, visitor asking a question | Home case 02 · Work | ✔ |
| 06 | 06-case-ferro.webp | 3:2: gateway device held in hand at a high table, laptop closed, two people | Home case 03 · Work | ✔ |
| 07 | 07-case-kestrel.webp | 3:2: open edge-controller cabinet on a stand, small group looking in | Home case 04 · Work | ✔ |
| 08 | 08-aisle-morning.webp | 21:9 wide: expo aisle before doors open, staff setting up stands, long perspective | Home #why parallax band · Pricing | ✔ |
| 09 | 09-before-mapping.webp | 3:2: two people at an office table with printed account lists (unreadable) and a laptop, planning | Home cycle panel 1 · Case study tab 1 · Show cycle · post | ✔ |
| 10 | 10-stand-meeting.webp | 3:2: booked meeting at a stand high table, tablet face-down, product on a plinth | Home cycle panel 2 · Case study tab 2 · Services · Show cycle · post | ✔ |
| 11 | 11-after-call.webp | 3:2: follow-up call at a desk, headset, window light, notebook | Home cycle panel 3 · Case study tab 3 · Show cycle · post | ✔ |
| 12 | 12-map-floorplan.webp | 4:5 overhead: hands placing small cobalt markers on a printed expo floor plan (lines only, no text) | Home #request · Account map | ✔ |
| 13 | 13-note-lanyards.webp | 3:2: pile of blank badges and lanyards on a registration table | Home notes (post) · Newsletter | ✔ |
| 14 | 14-note-crates.webp | 3:2: demo crates and a pallet in the hall loading bay, morning | Home notes (post) | ✔ |
| 15 | 15-note-coffee.webp | 3:2: two professionals talking at a hall café table, lanyards | Home notes (post) · Contact | ✔ |
| 16 | 16-portrait-ilse.webp | 1:1: Ilse Varga, 40s, standing in an empty stand before opening, arms relaxed | About (founder card) · Case study quote | |
| 17 | 17-team-briefing.webp | 3:2: team of five briefing in a stand before doors open, diverse | About · Services | |
| 18 | 18-hall-mezzanine.webp | 21:9: whole expo hall seen from the mezzanine, rows of stands | Show cycle header parallax · Work | |
Total 18. Each ≤300 KB, ≤2000 px, webp, no cut-outs. Read each image: regenerate it if there is text, a logo, a broken face or hand, or the style drifts. Home uses 01–15.

---
## 11. Fixed facts (brand.md; same on all pages and in all five languages)
- **Name** Yobikomi Partners. **Founded** 2016. **Location** Hallenweg 14, Unit 3, 30539 Hannover, Germany (fictional unit). **Email** hello@yobikomi.example (contact), maps@yobikomi.example (account maps). **Hours** Mon–Fri 08:30–17:30 CET. During show weeks the team is on the floor and replies within one working day.
- **People (7)**: Ilse Varga (founder, account maps) · Daniel Okafor (show strategy) · Mei Lindahl (stand programmes) · Rafael Quintero (demo scripts) · Anouk Brandsma (CRM handoff & data) · Priya Ranganathan (follow-up sequences) · Tomasz Wierzbicki (field team & badge-scan triage). Client quote in the case study: Jonas Ekholm, head of sales, Halden Controls (fictional).
- **Audience**: industrial IoT vendors with 30–500 staff selling sensors, gateways, edge controllers and monitoring software at automation, process and energy trade shows.
- **Fictional vendors (logo row, 10)**: Gridline Sensors, Halden Controls, Norrvik Instruments, Ferro Telemetry, Kestrel Edge (hero) + Ostrava Drives, Lumen Valve Works, Calder Systems, Pelion Robotics, Tarn Metering (Work, About).
- **Numbers wall**: 11 shows worked in 2026 · 40 accounts on every map · 48 h from badge scan to your CRM (service standard) · 5 languages on our stands (EN, DE, FR, JA, ZH).
- **Cases (4; results as reported by each client, illustrative, no guarantee)**:
  1. Halden Controls: condition monitoring · booked meetings · 100–250 staff. **+12 pts** booth-to-meeting rate (9% → 21% over two shows; meetings 31 → 74).
  2. Norrvik Instruments: process metering · pre-booked meetings · 50–100 staff. **31** meetings booked before the doors opened.
  3. Ferro Telemetry: connectivity · faster handoff · under 50 staff. **48 h** scans in CRM, down from three weeks.
  4. Kestrel Edge: edge computing · pipeline from scans · 250–500 staff. **14** opportunities opened within 30 days of one show.
- **Prices (EUR, excl. VAT; 7 items)**:
  | Service | Unit | Price |
  |---|---|---|
  | Account map (40 target accounts, one show) | per show | €2,400 |
  | Pre-show outreach (6 weeks) | per show | €6,800 |
  | Stand programme (demo script + scan triage) | per show day | €1,900 |
  | Field team (two qualifiers on the stand) | per show day | €1,450 |
  | After-show follow-up (30 days) | per show | €4,200 |
  | Full show cycle (before, on the stand, after; up to 3 days) | per show | €14,500 |
  | Season retainer (3 shows) | per year | €36,000 |
  Travel is billed at cost. No set-up fee. The account map is ready in 10 working days.
- **Process (4 steps, as a list, not a timeline)**: 01 Account map (weeks −10 to −8) · 02 Pre-show outreach (weeks −8 to 0) · 03 On the stand (show days) · 04 Follow-up and handoff (days 1–30). Three tab phases: Before the show = 01+02, On the stand = 03, After the show = 04.
- **Daily routine** (brand.md "a day"): show-day routine. 07:30 stand briefing, 09:00 doors, scans triaged every two hours, 18:00 debrief, scans in the client's CRM by 09:00 the next day.
- **Newsletter**: "Floor Notes", one email after each show season (about 4 a year).
- Tone: plain, practical, floor-level. No guarantees, no awards, no real shows, media, people or brands.

---
## 12. Scroll effects (pipeline/scroll-effects-spec.md; 3 effects + parallax)
| Effect | sp-* | Block | Source | Trigger / time / easing |
|---|---|---|---|---|
| Parallax (required) | `sp-parallax` | Hero: each of the 3 column Groups (figure>img 01/02/03), `--sp-par` 6% / 10% / 8% desktop, 6% each on mobile. #why framed band (img 08) `--sp-par:10%` (mobile 6%). Cycle panel photos (09/10/11) `--sp-par:8%` | Cvent hero video loop: the image moves, the words stay still | CSS scroll-driven `view()`; IO + translate3d fallback; linear |
| Stagger + reveal up | `sp-stagger` on the wall Group; `sp-reveal sp-reveal--up` on each case card, notes card and stat cell | #work, #numbers, #notes cards | Sansan story cards entering one after another | IO entry, 0.8 s `cubic-bezier(.23,1,.32,1)`, 0.12 s step, 24 px |
| Count | `sp-reveal sp-count` on the 4 numerals | #numbers; Work / About / Case S1 cells | Cvent stat wall (static there; count added) | IO entry, 1.2 s easeOutCubic |
| Marquee (mobile only) | `sp-marquee` | hero logo row <782 px | Sansan endless loop carousel | 30 s linear infinite; static ≥782; reduced-motion static |
- Hero: **no reveal** on the H1, lede, CTA or logos. Forms, the price table and legal text get no reveal. Do not put `sp-reveal` on marquee children.
- Parallax detail: the outer Group gets `sp-parallax` and `overflow:clip`, and the img scales 1.15 by the sp-scroll default. The foreground (H1, captions, H2) is never inside a moving layer: the hero text is in a separate Group below, and the #why H2 sits above the band. Reduced-motion, `?sp-static` and the editor keep it static. `check-parallax.mjs` must pass on desktop and mobile (≥6 px difference).

---
## 13. Form contract v1 (steps/form-contract-v1 present)
- Copy pipeline/assets/forms/shippress-forms.php unchanged to `inc/`, and its CSS and editor JS unchanged to `assets/`. `require_once` it in functions.php. No fake form, no mail backend, no hard plugin dependency.
- **Contact slots** (`shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`, PHP island in a literal-markup pattern):
  - `/contact/`, main column right of the address block. Fallback: cobalt button "Email the team" → `mailto:hello@yobikomi.example?subject=` (i18n subject).
  - `/account-map/` (request/booking-type page), below the "what is in the map" cells. Fallback: cobalt button "Email us for an account map" → `mailto:maps@yobikomi.example?subject=` (i18n). Never link to our own /contact/.
- **Newsletter slots** (`kind => newsletter`, `email => hello@yobikomi.example`, `label/submit/notice/subject` = `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`):
  - `/newsletter/`, a standalone page (not an alias of /notes/).
  - Home block 7 ink panel (right half). This is the only form on home and it is **not in the first screen**.
  - The footer has a text link to /newsletter/ only, so there are no duplicate forms on home.
  - Priority: MailPoet (explicit id) → MC4WP → CF7/WPForms only with an explicit newsletter id. With no plugin: a native mailto POST carrying the typed email, a required `type=email` field plus submit, and the visible notice "Opens your email app. Send the request to subscribe; you are not subscribed yet."
- **Fields** (wanted when the owner builds a CF7/WPForms contact form; listed in the Contact page copy and readme): name*, work email*, company*, product category (select: Sensors · Gateways & connectivity · Edge & controllers · Monitoring software · Other), next show and month, number of target accounts (select: up to 40 · 40–100 · 100+), message, consent checkbox*. Newsletter: email*.
- **Tokens** (map to `--sp-form-*` from theme.json presets, not fixed colours):
  - Light (white/tint): surface `#FFFFFF`, border 1 px `#8A93A8`, text `#0A1020`, radius 2 px, label Plex 500 0.875rem, focus ring 2 px `#1D4ED8` offset 2 px, submit cobalt with white caps text (hover `#1E40AF`), error `#B42318` text + border with a message under the field, success `#157F3D` text with a 1 px success border box.
  - Dark (ink panel, newsletter page hero on ink): surface `#141C30`, border 1 px `rgba(255,255,255,.28)`, text `#FFFFFF`, placeholder `#9DB8FF`, focus ring 2 px `#FFD23F`, submit cobalt with white text (hover: white bg, ink text), error `#FF8A80`, success `#7EE2A8`.
  - Checkbox/radio: 18 px with cobalt accent-color, labels inherit the section colour.
- **Five languages**: labels, placeholders, submit ("Subscribe", "Send request"), fallback buttons, notice and mail subjects ("Account map request", "Floor Notes subscription") all go through semantic keys in inc/i18n/en.php (`L10N_SEMANTIC=1`), translated in zh-TW, ja, fr and de, including dynamic block attributes.
- No `sp-reveal` on any form or its parent. No form in the first screen.

---
## 14. Home acceptance checklist
- [ ] Hero is collage / below-photo / logo-row: three equal zero-gap photo columns (01/02/03) under an ink header; H1 caps ≥4.25rem **below** the photos with the cobalt caret; lede and one cobalt CTA at right; 5-wordmark logo row at the foot. All visible at 1440×900. No overlay text on photos.
- [ ] KV K1–K5 visible in the first screen. K6 (open-L) is in block 3.
- [ ] Case wall comes right after the hero: featured + 3 cards, metric before photo, solid cobalt chips, 1 px ink frame, r0.
- [ ] Stat wall: 6 px cobalt top+right rules on 4 cells, ink ground, numerals count.
- [ ] Narrative band has 3 paragraphs (≥250 words on home in total) and the framed parallax photo 08.
- [ ] Tab panel: 3 caps tabs, 2 px cobalt underline on the active tab, framed photo + caps H3. No-JS shows all three panels.
- [ ] Request band is flat cobalt full-bleed with a white button, and its price matches Pricing (€2,400, 40 accounts, 10 working days).
- [ ] Notes: 3 posts + ink newsletter panel with a working email field + submit (fallback notice visible without plugins).
- [ ] 15 home images, no repeats, each ≤300 KB.
- [ ] Parallax on hero columns, #why band and cycle photos; check-parallax.mjs passes desktop and mobile. ≥3 reveals hidden before entry. Reduced-motion is static.
- [ ] 390 px: no vertical text, no overlap, no horizontal overflow; logo marquee clipped.
- [ ] First-screen saturated share ≤55% (expected ≤15%). One top menu only. Header split with the CTA.
- [ ] Numbers (prices, people, cases, hours) identical to §11 in all five languages. auto-gates pass.

---
## 15. Similarity table (target 80%)
| Dimension | Reference value (token) | This theme |
|---|---|---|
| Ground | Cvent ink `#17201C`, ~55% (a) | ink `#0A1020`, ~45% |
| Accent | Cvent mint `#01EF6C` flat: button, 6 px stat rules, closing band (a) | cobalt `#1D4ED8` flat: same three roles |
| Light | Cvent white ~35%; Sansan pale `#E6F4FD` (a) | white ~32%; tint `#E8EEFF` ~5% |
| H1 | Cvent mono caps 64/70.4, 400 (b) | Space Grotesk caps 72/75.6, 500, ls .04em |
| H2 / H3 | 48/52.8 · 36/50.4 caps (b) | 48/52.8 · 36/45 caps |
| Body | 16 px grotesque; Sansan 21/1.7 | 17/1.7 IBM Plex Sans |
| Micro-label / link | 12 px caps mono; caps link + arrow + 1 px underline (b) | 12 px caps ls .12em; same link |
| Container | 1440, 40 px side pad, 1360 content (c) | same |
| Header | 82 px (c) | 82 px ink split |
| Section pad | 80–96 px (c) | 96 / 64 |
| Logo band | 5 per row, 220×90, pitch 242, white on ink (c) | 5 per row, 220×90, pitch 232, white 85% on ink |
| Stat cells | 2×2, 668×191, pad 40, 6 px accent top+right (d) | 2×2, 668×≥191, pad 48/40, 6 px cobalt top+right |
| Radius | 0 photos and cards, 2 px buttons (d) | same; chips 999 (Sansan) |
| Shadows | none (d) | none |
| Cards | Cvent 437 wide ×3, gap 24, 1 px frame, photo 3:2 flush; Sansan 3 solid blue chips (e) | 437 ×3, gap 24, 1 px ink frame, 3:2 flush, 3 solid cobalt chips, metric first |
| Tabs | caps tracked 20 px, 2 px accent underline, framed photo card (f) | caps 20 px ls .06em, 2 px cobalt underline, framed 680 photo card |
| Imagery | documentary event photography, dim hall light, people with lanyards (e) | documentary trade-show photography, honest hall light, lanyards, IoT demos |
| Motion | hero video loop; 0.3 s ease hover; no scroll reveals (g) | hero column parallax (loop analogue); 0.3 s ease hover; stagger reveal + count added |
