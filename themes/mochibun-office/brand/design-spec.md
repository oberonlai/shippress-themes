# Mochibun Office — design spec (stage 1, design director)

Row b56-6 · business / business-services · employee share-plan administrator for listed companies · five languages (en, zh-TW, ja, fr, de) · palette_energy **vivid** (first-screen saturated limit 55%) · font_direction **serif** · IMAGERY **photo**.
Main reference: Workman — https://www.workman.co.jp/ (tokens `reference-tokens.md` = `tok-a … tok-g`; screens `ref/workman-first.png`, `ref/scroll-workman-900/1800/2700/3600/5400.png`). No secondary reference.
Copy, photos and logo are our own. Nothing from Workman (images, words, logo, the logo-derived pattern drawing) is copied; we borrow structure, shape, proportion, colour relation and motion timing.

---

## 0. Brand facts (fixed — identical on home, inner pages and in all five languages)

| fact | value |
|---|---|
| Name | Mochibun Office (wordmark: "Mochibun" Newsreader 700 + "Office" Karla 700 caps, tracked .12em) |
| What | Administers employee share plans (RSU, ESPP, options, PSU) for listed companies: plan reading, one-page grant letters, vest-day processing, all-hands explainers, participant desk |
| Founded | 2011 |
| Location | 4th floor, 18 Lantern Quay, Eastport (fictional, international-neutral) |
| Hours | Office Mon–Fri 08:30–18:00 · participant desk Mon–Fri 09:00–17:00 · vest-day desk 07:30–20:00 on the four vest days |
| Vest days (every year) | 15 March · 15 June · 15 September · 15 December |
| Standard schedule used in all explainers | 4 years · 12-month cliff · 25% at the cliff · then quarterly |
| Email | hello@mochibun-office.example (all mailto fallbacks) |
| Promise line | "Vesting, explained on one page." |
| Single CTA (everywhere, one wording) | "Book a plan read" → `/book/` |
| Audience | HR, reward and company-secretary teams at listed companies; their employees as participants |
| Voice | plain, warm, exact; short sentences; no jargon without a one-line gloss; never promises returns or tax outcomes |

**People (7, named the same in every language):**
1. Ines Kowalczyk — founder, plan administrator
2. Tomas Achebe — head of plan design
3. Mei Lindqvist — participant desk lead
4. Rafael Duarte — tax and withholding coordinator
5. Hana Sørensen — trading windows and blackout calendar
6. Kofi Mensah — systems and register reconciliation
7. Priya Raman — explainers and all-hands presenter

**Fees (7 lines, EUR, excl. VAT — same numbers on Home close line, Fees page, Book page, all languages):**
| # | item | price |
|---|---|---|
| 1 | Plan set-up (one plan: rules read, one-page letter template, calendar) | €4,800 one-off |
| 2 | Administration, per participant per year | €38 |
| 3 | Vest-day processing, per vest day | €650 |
| 4 | ESPP purchase-period run, per period | €1,200 |
| 5 | All-hands explainer (90 min, recorded, Q&A) | €1,500 |
| 6 | One-page grant letters, per grant round (up to 500 letters) | €900 |
| 7 | Leaver review, per case | €120 |
Home only quotes line 2 ("from €38 per participant a year") and line 5.

**Milestones (home timeline, Timeline page, posts — always these five, in this order):**
1. Grant — Month 0 — the letter arrives; nothing is yours yet.
2. Cliff — Month 12 — 25% vests at once.
3. Vesting — Months 13–48 — the rest vests quarterly on the four vest days.
4. Window — open trading windows — when you may sell or exercise; blackout dates on the calendar.
5. Exercise — your choice — buy (options) or keep/sell (RSU, PSU); tax is withheld at vest or exercise.

**Onboarding process (4 stages, Book page + home process block):** 1 Plan read (weeks 1–2) · 2 Letter rewrite (weeks 3–4) · 3 All-hands (week 5) · 4 Run (every vest day after that).

**Stories (3, fictional companies, no figures claimed):**
- Northfield Biologics — a fourteen-page RSU letter rewritten as one page before their first vest day.
- Corran Home Stores — first ESPP enrolment explained to shop-floor staff in two all-hands sessions.
- Ardent Ledger Software — a leaver process that used to live in email threads, now one checklist.

**A day (daily routine, brand.md must contain the word "daily routine"):** 08:30 trading-window check · 10:00 participant desk opens · 13:00 register reconciliation · 15:30 letters proofed aloud · 17:30 day close and tomorrow's dates.

---

## 1. Signature techniques (3, from Workman — must be obvious at a glance)

### T1 — Equal-cell sunflower nav strip under a white centred-logo header
- **Source:** Workman header + nav, https://www.workman.co.jp/ (`ref/workman-first.png` y 0–152; tok-c "96px white header, 56px full-width sunflower nav strip of 10 equal cells", tok-d radius 0 + 1px dividers).
- **Reference:** white 96px header, logo centred, a round 40px orange home disc left, round 50px orange icon discs right with 10px captions; directly beneath, a flat `#FFA900` band 56px tall running edge to edge, cells of equal width with 1px hairline dividers, black bold 14.44px labels centred in each cell.
- **Ours (every page, global header part):** white header 96px; wordmark centred; **left** one 44px round `#FFA900` disc (house glyph, ink) → Home, caption "Home" 11px under it; **right** two 44px round discs: calendar glyph → `/calendar/` ("Vest days"), and arrow glyph → `/book/` ("Book a plan read"). Below: a full-bleed `#FFA900` strip **56px**, container 1200px holding **8 equal cells** (150px each) with **1px `#E69800` dividers** at the left of each cell and right of the last one; labels Karla 700 0.9rem ink, centred: Plans · Timeline · All-hands · Fees · Calendar · About · Notes · Contact. Current page cell: ink fill, sunflower label. Hover: ink fill, sunflower label, `transition: background-color .2s ease-in-out, color .2s ease-in-out`. This is the **only** menu.
- **Not to be diluted:** the strip is flat, full-bleed, saturated `#FFA900`, 56px, square cells with visible dividers. Not a thin underline nav, not pale yellow, not a black keyword bar, not pills.

### T2 — Abutting caption tiles (flush photo tiles, caption cell below, 1px dividers)
- **Source:** Workman pick-up banner row, https://www.workman.co.jp/ (`ref/scroll-workman-900.png` top; tok-c "4 equal tiles 360px, flush edge to edge, image 160px, caption ~134px with 30px padding"; tok-e 2.25:1).
- **Reference:** four tiles across the full 1440 width with **no gap, no radius**; photo on top at 2.25:1; white caption cell beneath with bold dark ~20px two-line title, 30px padding; tiles divided only by a 1px light grey rule; one tile carries a round ringed badge on the photo.
- **Ours (home):** the hero's **card row** of plan types — four tiles at 25vw each, full-bleed, 0 gap, 0 radius, photo **2.25:1** (360×160 at 1440), caption cell white, padding **24px 30px**, 1px `#E6E9EE` vertical dividers and a 1px `#E6E9EE` top rule. Caption: Newsreader 700 1.25rem/1.3 ink title ("RSU"), Karla 400 0.9375rem `#555555` one line ("Shares that arrive on a schedule"), and a trailing 20px ink arrow at the right edge of the caption. The RSU tile carries a **64px round badge** (`#FFA900` fill, 3px `#0F1420` ring, ink Karla 700 0.75rem two lines "4 vest / days") at top-right of its photo, 12px in.
- **Not to be diluted:** flush tiles (no gap, no rounded cards, no shadow), the wide 2.25:1 photo, the separate white caption cell, the badge.

### T3 — Tile-pattern edge at the foot of a yellow band
- **Source:** Workman net-shop band foot, https://www.workman.co.jp/ (`ref/scroll-workman-5400.png` top; tok-f "one black triangle, one black block with yellow dot-matrix (dots ~6px on 12px pitch), one black block with diagonal yellow dashes, ~300px per tile, 85px tall, right-aligned").
- **Ours:** the sunflower close band on every page ends in a right-aligned run of **three 300×85 tiles flush to the band's bottom-right edge** (at 1440: x 540–1440, the band's bottom 85px): tile 1 = ink `#0D0E10` triangle (right-angle, filling the lower-right half), tile 2 = ink block with a `#FFA900` dot matrix (**6px dots, 12px pitch** — our motif: the punched holes of a perforated grant letter), tile 3 = ink block with diagonal `#FFA900` dashes (14×5px, 45°, 18px pitch — our motif: the tear-off perforation). Drawn as our own inline SVG in `assets/edge-tiles.svg` (not traced from Workman's logo). The pill CTA sits centred above the tiles, overlapping nothing.
- **Not to be diluted:** pure ink on pure sunflower, hard edges, full 85px height, right-aligned at the very foot of the band.

### Supporting (not counted as signature, but required)
- **S1 Fade slider** (Workman slick: fade 1600ms, interval 5000ms, ease, dots under the frame; tok-g) → middle hero frame cross-fades three photos, three dots under the strip.
- **S2 Dated-row sheet** (Workman catalogue schedule: white r30 sheet on a tinted ground, calendar glyph + date + coloured chip + title + trailing document glyph, `ref/scroll-workman-900.png` lower; tok-d, tok-f) → home "Dates on the calendar" and the Calendar/Notes pages.
- **S3** fixed 48px round `#FFA900` back-to-top disc bottom-right 24px, ink chevron (tok-d).

### Continuation into inner pages (each technique on ≥4 inner pages)
| page | T1 nav strip | T2 abutting tiles | T3 tile edge | S2 sheet |
|---|---|---|---|---|
| About | ✔ | 3 tiles: the three stories | ✔ close band | — |
| Plans | ✔ | 4 tiles: RSU / ESPP / Options / PSU (larger, 2.25:1, each links to its anchor) | ✔ | — |
| Timeline | ✔ | 5 milestone tiles under the line | ✔ | ✔ dates of the next vest days |
| All-hands | ✔ | 3 tiles: session formats (in person, hybrid, recorded) | ✔ | — |
| Fees | ✔ | — | ✔ | ✔ fee lines inside a white r30 sheet |
| Calendar | ✔ | — | ✔ | ✔ full year of dated rows |
| Participants | ✔ | 4 tiles: "I just got a letter" / "My cliff is coming" / "I'm leaving" / "Tax at vest" | ✔ | — |
| Notes (posts index) | ✔ | posts as abutting tiles, 3 per row | ✔ | — |
| Newsletter | ✔ | — | ✔ (band holds the form above the tiles) | ✔ sample of the date sheet |
| Contact / Book | ✔ | — | ✔ | — |
T1 on all 11, T2 on 6, T3 on all 11, S2 on 4.

---

## 2. Key visual concept

### (1) Reference first screen — concept, story, signature motion
Workman's first screen (`ref/workman-first.png`): a white header with the logo centred between round orange icon discs, the flat **sunflower nav strip**, then a **576px fade-slider banner**: two ordinary people on a sofa in daylight, reading, wearing the product; giant heavy lettering beside them ("the warmest"); a **price/product band across the banner foot**; five dots under it. **Story:** real people living in the product, one loud colour, one honest promise, one shop CTA. **Signature motion:** the banner **cross-fades every 5 s with a 1.6 s ease fade**, dots follow; nav and icon discs answer hover in 0.2–0.3 s ease-in-out. Directly below the fold: **flush pick-up tiles** with caption cells.

### (2) Our translated scene
An employee share-plan administrator's office in high-key daylight. **The product is the one-page grant letter** and the people living in it are employees reading it. The strip of photographs shows the moment the PDF problem is solved: *hands holding a single printed page* (left frame), *an all-hands room where a wall screen shows a plain stepped vesting chart* (middle frame, the slider), *a colleague reading her letter at a desk and smiling* (right frame). Beside the photographs, on the sunflower panel, the office name and the giant promise **"Vesting, explained on one page."** — Workman's giant heavy lettering beside people, made serif. Across the foot, where Workman runs its price/product band, our **card row of plan types** (RSU · ESPP · Options · PSU) docks as flush caption tiles. Motion is the same idea: the middle frame cross-fades between three all-hands moments every 5 s with a 1.6 s fade; three dots follow. Same image type (bright documentary photographs of ordinary people with the product), same composition logic (people photos + big words beside + a product band at the foot), same motion.

### (3) KV checklist (all visible in the 1440×900 first screen and on the 390 first screens of the stacked hero)
| # | Reference element | Our equivalent | Position (1440×900) | Motion | Image |
|---|---|---|---|---|---|
| 1 | White header, centred logo, round orange icon discs | White 96px header, centred Mochibun Office wordmark, 1 disc left (Home), 2 discs right (Vest days, Book) | y 0–96 | discs: background darkens to `#E69800` 0.3s ease-in-out on hover | — (SVG glyphs) |
| 2 | Full-width sunflower equal-cell nav strip | `#FFA900` 56px strip, 8 equal cells, 1px `#E69800` dividers, ink Karla 700 labels | y 96–152 | cell fills ink, label turns sunflower, 0.2s ease-in-out | — |
| 3 | Fade-slider banner of photographed people | Strip hero: three abutting high-key photos at the right 62%, middle frame cross-fades three all-hands moments | x 547–1440, y 152–644 | middle frame: CSS keyframe cross-fade, 1.6s ease fade, 5s each, 15s loop; static under reduced motion / `?sp-static` / editor | P01, P02, P03, P04, P05 |
| 4 | Giant heavy lettering beside the people | Sunflower panel (left 38%) with the name lockup + H1 "Vesting, explained on one page." Newsreader 700 4.5rem ink | x 0–547, y 152–644 | page-load fade 0.6s ease (CSS, no sp-reveal) | — |
| 5 | Price/product band across the banner foot | Card row of 4 plan-type tiles, flush, 2.25:1 photos + white caption cells (T2), RSU badge | y 644–900 | none (hero gets no reveal); hover: photo scale 1.03 over 0.3s ease-in-out | P06, P07, P08, P09 |
| 6 | Slider dots under the banner | Three 10px dots centred under the photo strip on the strip's 12px inset, active dot ink, others `#C9CDD4` | y 628, centred under x 547–1440 | follow the cross-fade (same keyframes, step) | — |

---

## 3. First-screen composition

**hero_composition: strip · hero_text: beside-photo · hero_footer: card-row · hero_fingerprint: strip/beside-photo/card-row** (hero class framed-window)

- **strip** — under the 152px chrome, a hero 492px tall (y 152–644 at 1440×900; `min-height: calc(100svh - 152px - 256px)`, min 440px). The right 62% (x 547–1440) is a **horizontal strip of three abutting photographs**, inset **12px** from top, right and bottom inside a `#F5F6F8` frame, the strip group clipped with **radius 30px** on all four corners (tok-c "12px inset frame with r~30 corners"). Frame widths 27% / 46% / 27% of the strip; between frames a **2px white rule** (no gap colour other than white). Crops: left P01 portrait crop (object-position 50% 40%), middle P02/P03/P04 landscape crop centred on the wall screen (object-position 50% 35%), right P05 portrait crop (object-position 45% 30%). Height of all three = 468px. **Not** full-bleed, **no** text on the photos.
- **beside-photo** — the left 38% (x 0–547) is a flat `#FFA900` panel, full height of the hero, padding 56px 48px 48px max(24px, calc((100vw - 1200px)/2)). Top: wordmark lockup "Mochibun Office" Newsreader 700 1.75rem + 1px ink rule 64px wide below (12px gap). Then H1 **"Vesting, explained on one page."** Newsreader 700 **4.5rem / 1.04**, letter-spacing −0.01em, ink `#0D0E10`, max 3 lines. Then lede Karla 400 1.125rem/1.6 ink, max 2 lines: "We run share plans for listed companies and turn the PDF nobody finishes into one page everyone reads." Then the single CTA: ink pill button (r999, 52px tall, padding 0 28px, Karla 700 1rem, `#FFFFFF` text, trailing arrow) "Book a plan read". Text never sits on a photograph.
- **card-row** — y 644–900: four flush tiles (T2) at 25vw: photo 2.25:1 (160px at 1440), caption cell 96px (padding 24px 30px). Full-bleed, 0 gap, 0 radius, 1px `#E6E9EE` dividers. The caption title must be fully visible at 900px height (check: tile bottom ≤ 900).
- **Saturation budget (first screen):** nav strip 1440×56 (6.2%) + panel 547×492 (20.8%) + 4 disc icons + RSU badge (~0.5%) ≈ **28%** + photo accents (sunflower clip, chart) ≈ 30% ≤ 55% cap. Do not add more yellow to the first screen.
- **390px:** header 64px (discs 40px, wordmark 1.25rem); nav strip becomes a **2×4 grid of equal cells** (each 97.5×44px, 1px dividers both ways, labels 0.8125rem, wrap to 2 lines allowed, no horizontal scroll); then sunflower panel full width (padding 32px 20px, H1 2.75rem/1.06, lede, CTA full width); then the photo strip (3 frames side by side, 30/40/30, height 240px, 8px inset, r20); dots under; then the card row as a **2×2 grid** (photo 2.25:1, caption padding 16px 18px, title 1.0625rem). No vertical type, no absolutely positioned labels over text; the RSU badge is 48px, inside the photo box top-right, never over a caption.

---

## 4. Home blocks (order, en) — 10 blocks, ≥8 photo positions (14 used)

| # | block | purpose | layout | photos | copy |
|---|---|---|---|---|---|
| H0 | Header + T1 nav strip | global | §1 T1 | — | 8 labels |
| H1 | **Strip hero + plan-type card row** | KV | §3 | P01, P02/P03/P04 (fade), P05; P06–P09 tiles | name, H1, 1 lede, 1 CTA, 4×(title+line) |
| H2 | **"The PDF nobody finishes"** | the problem, 3 paragraphs | white ground, container 1200: left 5/12 H2 Newsreader 700 2.75rem/1.12 "Most people never read their grant to the end." + eyebrow; right 7/12 three paragraphs Karla 1.125rem/1.625 `#555555` (≈150 words). A 1px ink rule 100% wide above the block, eyebrow "Why we exist" Karla 700 0.8125rem caps .12em | — | 3 paragraphs |
| H3 | **Milestone timeline: grant → exercise** (page_structure) | the promise | `#F5F6F8` band, padding 96px 0. Head centred: H2 2.75rem "Five dates, one line." Above the line a row of three key figures in Newsreader 700 4.25rem ink: "4 years" · "12 months" · "25%" with 0.875rem captions. Then a **2px ink horizontal rule** across the 1200 container; on it **5 nodes** at equal spacing (20px `#FFA900` discs with 3px ink ring); above each node the date label Karla 700 0.8125rem caps (MONTH 0 / MONTH 12 / MONTHS 13–48 / OPEN WINDOWS / YOUR CHOICE); below each node a column: Newsreader 700 1.5rem title + Karla 0.9375rem 2–3 lines. Columns `sp-stagger` + `sp-reveal sp-reveal--left`. Link "See the whole timeline →" to `/timeline/`. | — | 5×(title+40 words) |
| H4 | **Parallax all-hands band** | the explainer in the room | Full-bleed Cover 1440×560 (`sp-parallax`, `--sp-par:10%`), background P11; foreground: a white caption cell flush bottom-left (x container-left, width 520, padding 32px 36px, radius 0 — T2 caption language), Newsreader 700 2rem "Ninety minutes, one slide, every question answered." + Karla line + link "All-hands sessions →". Cover dim 0 (photo is high-key; the white cell carries contrast). | P11 | 1 heading, 1 line |
| H5 | **The one-page letter** | the product | white ground; grid 7/5: left photo P10 4:3 in a figure with `sp-reveal sp-reveal--wipe` (page printed top-down); right H2 2.5rem "What fits on the page" + 6 numbered hairline rows (1px `#E6E9EE`, 56px tall, number Newsreader 700 ink in a 32px `#FFA900` disc): grant date · units granted · vest schedule · cliff · tax at vest · who to ask. Rows `sp-stagger` + `sp-reveal--up`. | P10 | 6 rows of 8–14 words |
| H6 | **How we start (night band)** | process, 4 stages | `#0F1420` band (Workman cobalt role), padding 96px 0; grid 5/7: left P12 4:5, radius 0; right white H2 2.5rem "From your PDF to vest day in five weeks", then 4 ruled rows (1px `rgba(255,255,255,.18)`): week label in `#FFA900` Karla 700 caps (WEEKS 1–2 …), title Newsreader 700 1.375rem white, line Karla `#C9CDD4`. Rows `sp-stagger` + `sp-reveal--up`. | P12 | 4 rows |
| H7 | **A day at the office (daily routine)** | warmth, real people | white ground; grid 6/6: left P13 3:2 large, with P14 4:5 at 46% width set **below and right-aligned** in the right column top (no overlap of photos); right/bottom: H2 2.25rem "A day at Lantern Quay" + 5 time rows (time Newsreader 700 1.5rem tabular, text Karla) 08:30 / 10:00 / 13:00 / 15:30 / 17:30. Rows `sp-stagger` + `sp-reveal--up`. Under rows: the 7 people named in one line ("Ines, Tomas, Mei, Rafael, Hana, Kofi and Priya") + "Meet the team →" `/about/`. | P13, P14 | 1 intro + 5 rows |
| H8 | **Dates on the calendar (S2 sheet) + date-sheet subscribe** | trust + newsletter | `#E6E9EE` band, padding 80px 0. White sheet r30, width 1130 centred, padding 48px 30px. H2 centred Newsreader 700 1.75rem "Dates on the calendar". 4 dated rows (1px `#E6E9EE` top/bottom, 64px): calendar glyph + date Karla 700 ("15 Mar 2027") + chip (r4, white 0.75rem: coral `#F0645A` "Vest day" / blue `#1B7FBF` "Window opens" / ink "Blackout" / coral "Vest day") + title Karla 500 + trailing document glyph (links to `/calendar/`). Rows: 15 Mar 2027 vest day · 22 Mar 2027 window opens · 1 Jun 2027 blackout begins · 15 Jun 2027 vest day. Below the sheet (outside it), centred 640 wide: line "Get the date sheet by email four times a year." + **newsletter slot** (email + submit) on the light ground. **No reveal on this block.** | — | 4 rows + 1 line |
| H9 | **Close band (sunflower) with T3 edge** | single CTA | full-bleed `#FFA900`, padding 96px 0 181px (85px tile edge + 96). Centred H2 Newsreader 700 3rem ink "Bring the PDF. We'll bring back one page." Karla line "Plans from €38 per participant a year; an all-hands explainer is €1,500." White pill CTA (r999, 60px, ink text, Workman white pill on yellow) "Book a plan read". Foot: T3 three tiles right-aligned. | — | 1 heading, 1 line |
| H10 | Footer (night) | global | `#0F1420`, 4 columns: wordmark + address + hours · Plans links · Office links · Participants links; legal line; links white, hover `#FFA900`. | — | — |

Home copy ≥ 250 English words with ≥3 narrative paragraphs: H2 (3 paragraphs) + H3 columns + H7 intro → ≈ 520 words.
Photo positions on home: P01, P02, P03, P04, P05, P06, P07, P08, P09, P10, P11, P12, P13, P14 = **14 distinct**.

### Comparison with recent themes (home block order)
| theme | order | how Mochibun differs |
|---|---|---|
| Naibu Forum | split-nav header → framed-window hero + stats row → offset intro → notice masonry → join pair → ring ledger → portrait strip → briefing day → parallax → stories → FAQ → newsletter | we have a centred header + full sunflower equal-cell strip; hero is a 3-photo strip beside a coloured panel with a photo card row, not a framed window + stats; no masonry, no FAQ, no stories block on home |
| Genko Coach | hero + info bar → drawer narrative → window cards bleeding right → fees table → parallax → 4-col method → coach → notes → FAQ → book | no fees table on home, no 4-column method, no FAQ; card row is flush and inside the hero |
| Kukan Studio | booking-bar hero → paragraphs → night site walks → how a walk runs → tile library → fees → parallax → notes → FAQ → book | our night band is process with a portrait photo, not a showcase; no fees, no FAQ |
| Saiyo Partners | split-photo-left hero + logo bar → case wall → statement band → phases → fees → parallax → breakfasts → FAQ → CTA | no case wall, no logo bar; the horizontal milestone line (H3) is unique to this theme; close is a sunflower band with a tile-pattern edge, not a CTA block after FAQ |
Unique to Mochibun: equal-cell colour nav strip, 3-photo strip with cross-fade middle frame, flush caption-tile card row in the hero, 5-node horizontal timeline, dated-row sheet, ink tile-pattern edge.

---

## 5. Inner pages (11 + post templates; ≥9 reachable)

All inner pages open with the **strip head**: height 360px (desktop), left 38% `#FFA900` panel with eyebrow + H1 Newsreader 700 3.25rem + one-line lede; right 62% one photo in the same 12px-inset r30 frame (no cross-fade). Mobile: panel then photo (16:9, r20). Every page ends with the H9 close band (T3) before the footer.

| page (slug) | head photo | content |
|---|---|---|
| About (`about`) | P15 | founding story 2011 (3 paragraphs), Lantern Quay office, the 7 people as a **two-column ruled list** (name Newsreader 700, role Karla; no portrait grid), T2 tiles of the 3 stories (photos P01/P13/P12), values in 3 short paragraphs |
| Plans (`plans`) | P06 | T2 row of 4 plan tiles (P06–P09) linking to anchors; then 4 sections (RSU, ESPP, Options, PSU): what it is, what the participant does, what we do, typical vest pattern; each section split 6/6 text + definitions list |
| Timeline (`timeline`) | P02 | the 5 milestones at full length (horizontal line on desktop as home H3, then one section per milestone with 120–160 words), worked example "Grant of 400 units" (100 at month 12, then 25 per quarter), S2 sheet with the next four vest days |
| All-hands (`all-hands`) | P11 | what the 90-minute session covers (agenda as 5 ruled rows), T2 tiles of 3 formats (in person P03, hybrid P04, recorded P14), price €1,500, story Corran Home Stores |
| Fees (`fees`) | P16 | the 7-line fee table inside a white r30 sheet on `#E6E9EE`; notes (VAT, what is included); onboarding 4 stages; link Book |
| Calendar (`calendar`) | P17 | S2 sheet with all dated rows for 2027: 4 vest days, 4 window openings (22 Mar, 22 Jun, 22 Sep, 22 Dec), 4 blackout starts (1 Mar, 1 Jun, 1 Sep, 1 Dec), ESPP purchase dates (30 Jun, 31 Dec); legend of chips |
| Participants (`participants`) | P05 | for employees: T2 tiles of 4 situations (P01, P10, P13, P16); then question-and-answer sections in plain prose (not accordion-heavy); participant desk hours; email |
| Notes (`notes`, posts page, role posts, empty content) | — (archive head uses P18 via template) | posts as T2 tiles, 3 per row |
| Newsletter (`newsletter`) | P17 | "The date sheet": what it contains, 4 issues a year (the week before each vest day), sample S2 sheet (3 rows), **newsletter slot** in a sunflower band above the T3 edge (form sits on the band, no reveal) |
| Contact (`contact`) | P18 | address, hours, email, how to reach the participant desk; **contact slot** with mailto fallback; small map-free directions paragraph |
| Book a plan read (`book`) | P12 | what happens in the plan read (weeks 1–2), what to send (plan rules PDF, last grant letter, headcount), fee line 1 (€4,800), **contact slot** (booking) with mailto fallback |
| Article (single), Category, Tag, Archive, 404, Search | — | single: title in strip head (panel only, no photo), featured image 16:9 below; category/tag/archive = Notes layout with TAG/CATEGORY eyebrow |

Posts (4, categories Explainers / Calendar; tags RSU, ESPP, Vesting, Tax): "Why a grant letter should fit on one page" · "What a cliff is, in one paragraph" · "Blackout windows without the panic" · "ESPP purchase day: what happens to your payslip". Featured images: P10, P02, P17, P07.

---

## 6. Colour (tok-a; Workman relations kept)

| token | hex | role | share | source |
|---|---|---|---|---|
| `sunflower` | **#FFA900** | nav strip, hero panel, close band, icon discs, number discs, back-to-top | ~14% page / ~28% first screen | tok-a signal `#FFA900` (exact) |
| `sunflower-deep` | #E69800 | dividers in the strip, hover of discs | <1% | tok-a −5% lightness |
| `ink` | #0D0E10 | headings, buttons, T3 tiles, active nav cell | ~12% | tok-a `#000000` +5% lightness (softens on screen) |
| `text` | #555555 | body copy | text | tok-b body `#555555` (exact) |
| `night` | #0F1420 | process band, footer | ~20% | replaces cobalt `#224EB6` — **±5% exceeded, reason:** the row palette is "sunflower / ink on night"; cobalt+yellow would read as a retail flyer, night keeps the vivid yellow loud but the business trustworthy |
| `white` | #FFFFFF | header, cards, sheet | ~30% | tok-a |
| `pale` | #F5F6F8 | timeline band, hero frame | ~12% | tok-a (exact) |
| `pale-2` | #E6E9EE | sheet ground, dividers | ~6% | tok-a (exact; replaces the pale green `#DAFAD0` sheet ground — reason: green would add a fourth hue; the r30 sheet relation is kept) |
| `coral` | #F0645A | "Vest day" chips | <1% | tok-a chip |
| `chip-blue` | #1B7FBF | "Window opens" chips | <1% | tok-a chip |
| `mist` | #C9CDD4 | inactive dots, muted text on night | <1% | ours |
Row hex `#F5B400` is not used: the reference value `#FFA900` wins under the similarity rule (same sunflower family). Contrast: ink on sunflower 10.9:1; ink on white 19:1; `#555555` on white 7.5:1; white on night 17.6:1; white on coral chip text at 0.75rem 700 — chips use `#FFFFFF` on `#F0645A` (3.0:1, large-bold-ish label; acceptable as decorative label with the date carrying the meaning). First-screen saturated limit **55%**; target ≈30%.

---

## 7. Type (font_direction **serif**)

- Latin display: **Newsreader** (variable, 400–700, opsz) — headings at 700 to keep Workman's heavy-weight contrast (tok-b).
- Latin body / UI: **Karla** (400, 500, 700) — tok-b body is a humanist sans (Lato); Karla keeps that.
- zh-TW headings: `"Newsreader", "Noto Serif TC", serif` (Ming/Mincho serif, bundled subset); ja headings: `"Newsreader", "Noto Serif JP", serif` (bundled subset).
- zh-TW body: `"Karla", "PingFang TC", "Microsoft JhengHei", "Noto Sans CJK TC", sans-serif` (system Chinese, **no** bundled zh family, no JP font). ja body: `"Karla", "Hiragino Sans", "Yu Gothic", "Noto Sans CJK JP", sans-serif`.
- All faces via **theme.json `fontFamilies` + `fontFace`** (Newsreader, Karla, Noto Serif TC subset, Noto Serif JP subset) so editor and front end match; `:lang()` rules → copy `shared/inc/editor-lang.php`. Subset with the Hokuto/Hada workaround.
- Scale (theme.json fontSizes): small 0.875rem · base 1.125rem (tok-b 17.78px) · medium 1.25rem (tile captions, tok-b ~20px) · large 1.75rem · x-large 2.75rem · xx-large 3.25rem · **huge 4.5rem** (H1; max ≥4.25rem ✔).
- Line heights: body 1.625 (tok-b); headings 1.04 (H1) / 1.12 (H2) / 1.3 (H3); CJK headings ×0.75 size, body line-height 1.85; de/fr `hyphens: auto`.
- Nav labels Karla 700 0.9rem (tok-b 14.44px/700). Eyebrows Karla 700 0.8125rem caps letter-spacing .12em.

---

## 8. Spacing, radius, decoration (tok-c, tok-d, tok-f)
- Container 1200px (tok-c), wide 1440 full-bleed; section padding 96px desktop / 64px mobile (tok-c ~60px bands, opened up for long copy); block gap 24px.
- Header 96px + strip 56px = 152px chrome (tok-c, exact).
- Radius: nav cells 0, tiles 0, photos in body 0, hero strip group 30 (tok-c), sheets 30 (tok-d), pills 999, chips 4 (tok-d 3–4), discs 50%.
- Borders: 1px `#E6E9EE` hairlines; 1px `#E69800` in the strip; 2px ink timeline rule.
- Shadows: none (tok-d "no heavy shadow").
- Decoration: T3 tile edge, round discs with glyphs, calendar glyph + doc glyph on dated rows (own SVGs), number discs. No other ornaments, no blobs, no gradients.
- Hover: `transition: background-color .3s ease-in-out, color .3s ease-in-out, transform .3s ease-in-out` (tok-d 0.2–0.3s ease-in-out; never `transition: all`).

---

## 9. Responsive rules
- **390px first screen:** no vertical type, no absolutely positioned labels over text; nav strip 2×4 grid; panel then photo strip then 2×2 card row (§3).
- **Fee table (Fees page):** at ≥782px the table spans the full sheet width (100% of the 1130 sheet), columns `item` (auto) | `price` (`white-space: nowrap; text-align: right; width: 1%; padding-left: 32px`), never clipped or overflowing at 800 and 1280. Below 782px every row stacks: item on its own line, price under it right-aligned bold; `thead` hidden visually.
- **Any table** (Calendar, Timeline example): stacks below 782px the same way.
- Timeline H3: below 782px the 2px rule becomes a vertical rule at the left (24px), nodes on it, columns stacked; figures row wraps to 1 column, figures 3rem.
- T2 rows: 4 → 2×2 below 1024px; Notes 3 → 2 → 1. T3 tiles: below 782px each tile 33.33vw × 56px (keep ratio feel), still right-aligned in a run.
- H5/H6/H7 grids stack: photo first, then text; P14 goes full width under P13.
- No horizontal overflow at 390 and 1280 (`html, body { overflow-x: clip }`).

---

## 10. Scroll effects (sp-scroll; Workman itself has none beyond the slider — tok-g)
Workman's only motion is the slick fade (1600ms, 5000ms, ease) and 0.2–0.3s ease-in-out hovers. Our picks come from stage-a "Scroll effects" candidates and keep Workman's calm, short timing.

| # | effect | sp-* classes | where | trigger / timing / easing | source |
|---|---|---|---|---|---|
| E1 | milestone columns slide in left→right, reading grant → exercise | parent `sp-stagger`, each column `sp-reveal sp-reveal--left` (`--sp-dist: 24px`) | H3 timeline columns; Timeline page head line | IO once; 0.8s, 0.12s step; `cubic-bezier(.23,1,.32,1)` | stage-a candidate (ours), timing paced to Workman's sequential slide order |
| E2 | rows rise in | parent `sp-stagger`, rows `sp-reveal sp-reveal--up` (24px) | H5 letter rows, H6 process rows, H7 day rows; inner: About people list, All-hands agenda | IO once; 0.8s, 0.12s step | stage-a candidate "plan-type tiles rise in" moved off the hero (hero gets no reveal) |
| E3 | the letter prints top-down | figure `sp-reveal sp-reveal--wipe` (clip on the img child, per sp-scroll §4) | H5 photo P10; Plans page first section photo | IO once; 1.1s `cubic-bezier(.77,0,.175,1)` | stage-a "timeline line draws" re-aimed: wipe is top-down in sp-scroll, so it goes on the page photo, where it reads as a page coming out of a printer |
| P | parallax | `sp-parallax` on the Cover | H4 all-hands band; All-hands page band | scroll-driven, linear, `--sp-par: 10%` desktop / `6%` ≤781px | stage-a candidate; the Workman equivalent is the moving banner (slider) — our second "moving picture" |
Not animated: hero (no sp-reveal; CSS cross-fade only), H8 sheet + form, Fees table, legal text, T2 tile rows inside any horizontal scroller. Max three reveal kinds per page.

### Parallax (required)
- **Block:** H4 all-hands band — `core/cover` alignfull, min-height 560px desktop / 420px mobile, class `sp-parallax`, style `--sp-par:10%` (mobile `--sp-par:6%` via a `@media (max-width:781px)` override on `.mbo-allhands-band`).
- **Background:** P11 (wide all-hands room) as the Cover background (`.wp-block-cover__image-background`), focal point 50% 45%.
- **Foreground:** white caption cell (static, not in the moving layer) — heading, one line, link.
- **Reference motion:** Workman's banner moves by fading; ours moves by depth: the room drifts slower than the page while the caption cell stays put. Reduced motion / `?sp-static` / editor: no movement. Must pass `check-parallax.mjs` (≥6px desktop and mobile).

### Hero cross-fade (not sp-*)
`.mbo-fade > figure` ×3 absolutely stacked in the middle frame; `@keyframes mbo-fade` over 15s: each slide opacity 1 for 5s with a 1.6s `ease` fade in/out, `animation-delay` 0 / 5s / 10s; dots use the same timing. Under `@media (prefers-reduced-motion: reduce)`, `html.sp-no-motion` (`?sp-static`) and `.editor-styles-wrapper`: animation none and slide 1 shown. The cross-fade is pure CSS (no JS needed); slide 1 is visible by default, slides 2–3 are `aria-hidden="true"` with empty alt so screen readers hear the strip once.

---

## 11. Forms (form contract v1 — `steps/form-contract-v1` exists)
- Copy `pipeline/assets/forms/shippress-forms.php` → `inc/`, CSS + editor JS → `assets/` unchanged; require in functions.php.
- **Contact page** and **Book page**: PHP pattern calls `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`; fallback = the literal mailto ink pill button to `mailto:hello@mochibun-office.example?subject=…` (label key `contact_email`, Book page label "Book a plan read by email"), never a link to `/contact/`.
- **Newsletter page** (standalone page, not an alias of Notes) and **home H8**: `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@mochibun-office.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )`. Without plugins: required email input + submit, native mailto POST, notice "Opens your email app. Send the request to subscribe to the date sheet; you are not subscribed yet." MailPoet (explicit id) → MC4WP first; CF7/WPForms only by explicit newsletter id.
- **Fields (when CF7/WPForms provides the contact form; documented in readme for site owners):** name, work email (required), company, stock exchange, plan types (checkboxes RSU/ESPP/Options/PSU), approx. participants (select: <250 / 250–1,000 / 1,000–5,000 / >5,000), message (textarea), consent checkbox. Newsletter: email (required) + submit.
- **Tokens:** `--sp-form-accent: var(--wp--preset--color--ink)`, `--sp-form-on-accent: #FFFFFF`, `--sp-form-radius: 4px` (inputs; submit pill uses 999 via theme button), `--sp-form-focus: #1B7FBF` (3px outline, 2px offset) on light; inputs white with 1px `#C9CDD4` border, label Karla 700 0.875rem ink. **On the sunflower band (Newsletter page):** surface `#FFFFFF`, text ink, accent ink, focus ink. **On night (if a form is ever placed there):** surface `#1A2130`, text `#FFFFFF`, border `#3A4458`, accent `#FFA900`, on-accent ink, focus `#FFA900`. Error text `#B3261E` + 1px border same; success `#1E7A46`; messages inherit section colour on dark (use `#FF9A8F` error / `#7ED6A0` success there).
- **Five-language copy needed:** `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email`, `book_email`, newsletter intro line, consent line — added to `inc/i18n/en.php` first, extracted with `L10N_SEMANTIC=1`, translated (local rewrite) in zh-TW, ja, fr, de.
- No sp-reveal on any form or its wrapper; no form in the first screen.

---

## 12. Images (18; IMAGERY = photo; ≤300 KB, ≤2000px, webp; no cut-outs)

**STYLE (identical for every image):**
`High-key bright documentary photograph, soft daylight from large windows, white and pale grey modern international office, clean desks with paper documents, diverse adults in smart-casual clothes, natural candid moments, small warm sunflower-yellow accents (paper clips, folders, mug), shallow depth of field, crisp, realistic colour, no readable text, no numbers, no logos, no brands, no Japanese elements, no cut-outs, 35mm lens look`

| id | file | subject / composition | ratio | used on (one use per page) | home |
|---|---|---|---|---|---|
| P01 | hero-letter-hands.webp | two hands holding a single printed page with blank grey lines, a yellow clip at the top corner, desk blurred behind | 4:5 | Home H1 left frame; About story tile | ★ |
| P02 | hero-allhands-slide.webp | all-hands room from behind the audience, a wall screen showing a simple stepped yellow-and-grey bar chart (no text) | 16:10 | Home H1 fade 1; Timeline head; post "cliff" | ★ |
| P03 | hero-allhands-qa.webp | presenter at the front smiling, an employee in the audience raising a hand | 16:10 | Home H1 fade 2; All-hands tile "in person" | ★ |
| P04 | hero-letters-table.webp | one-page letters and white envelopes fanned on a white table, a yellow folder, hands sorting | 16:10 | Home H1 fade 3; All-hands tile "hybrid" | ★ |
| P05 | hero-desk-reading.webp | a colleague at a bright desk reading a one-page letter, relaxed half smile | 4:5 | Home H1 right frame; Participants head | ★ |
| P06 | tile-rsu.webp | a neat stack of documents with yellow clips beside a laptop | 9:4 | Home H1 RSU tile; Plans head + RSU tile | ★ |
| P07 | tile-espp.webp | a payslip-style blank paper, a calculator and a mug on a desk, top-down | 9:4 | Home H1 ESPP tile; Plans ESPP tile; post "ESPP" | ★ |
| P08 | tile-options.webp | a person by a window looking at a laptop showing a plain rising line chart (no text) | 9:4 | Home H1 Options tile; Plans Options tile | ★ |
| P09 | tile-psu.webp | two colleagues at a whiteboard sketching simple bars with a yellow marker | 9:4 | Home H1 PSU tile; Plans PSU tile | ★ |
| P10 | home-one-page-letter.webp | top-down single page on a pale desk with pen and ruler, generous white space | 4:3 | Home H5; Participants tile; post "one page" | ★ |
| P11 | band-allhands-room.webp | wide view of a bright all-hands room from the back, rows of people, big screen with soft yellow chart | 21:9 | Home H4 parallax; All-hands head | ★ |
| P12 | home-plan-read.webp | long-table meeting, a printed thick document with yellow highlighter marks, three people discussing | 4:5 | Home H6; Book head; About story tile | ★ |
| P13 | day-morning-desk.webp | morning open-plan office, two people at desks, coffee, sunlight | 3:2 | Home H7; Participants tile; About story tile | ★ |
| P14 | day-participant-call.webp | staff member with a headset on a call, notebook open, friendly | 4:5 | Home H7; All-hands tile "recorded" | ★ |
| P15 | about-team.webp | seven colleagues standing loosely together in a bright office, diverse, candid | 3:2 | About head | |
| P16 | fees-calculator.webp | blank forms, calculator, pen and a yellow folder on a white desk | 3:2 | Fees head; Participants tile | |
| P17 | calendar-wall.webp | a wall planner grid with yellow round stickers on a few days (no text), hand placing one | 3:2 | Calendar head; Newsletter head; post "blackout" | |
| P18 | contact-office.webp | bright office reception with a plant and glass door, no signage | 3:2 | Contact head; Notes/archive head | |
Home uses 14 distinct images (≥8 ✔). Re-check every image with Read: regenerate if any readable text, logo, broken face or hand, or style drift.

---

## 13. Similarity targets (≈80%) — numbers from `reference-tokens.md`

| dimension | Workman (token) | Mochibun Office |
|---|---|---|
| Main colour | `#FFA900` flat, never gradient (tok-a) | `#FFA900` flat |
| Dark | `#000` pattern / nav text (tok-a) | `#0D0E10` (+5% L) |
| Deep band | cobalt `#224EB6` ~35% height (tok-a) | night `#0F1420` ~20% (row palette, reason §6) |
| Pale grounds | `#F5F6F8`, `#E6E9EE` (tok-a) | same |
| Chips | coral `#F0645A`, blue `#1B7FBF`, r3–4 (tok-a, tok-d) | same, r4 |
| First-screen saturation | 21.9% (tok-a) | ≈28–30% (cap 55%) |
| Body type | Lato 17.78px/1.625/400, `#555` (tok-b) | Karla 1.125rem/1.625/400, `#555555` |
| Nav label | 14.44px/700 centred in equal cells (tok-b) | Karla 0.9rem/700 centred in equal cells |
| Display | heavy banner lettering ~170px in image (tok-b) | Newsreader 700 4.5rem live text |
| Card captions | ~20px/700/1.55 (tok-b) | Newsreader 700 1.25rem/1.3 + Karla line |
| Chrome | 96 header + 56 strip = 152 (tok-c) | 96 + 56 = 152 |
| Nav cells | 10 equal, 1px dividers, r0 (tok-c, tok-d) | 8 equal, 1px dividers, r0 |
| Container | 1200 (tok-c) | 1200 |
| Hero frame | 12px inset, r~30 (tok-c) | 12px inset, r30 strip |
| Tiles | 4 × 360, flush, image 160 (2.25:1), caption 30px padding (tok-c, tok-e) | 4 × 25vw, flush, 2.25:1, caption padding 24/30 |
| Sheet | white r30 on tinted ground (tok-d) | white r30 on `#E6E9EE` |
| Pattern edge | triangle / dot matrix 6px@12px / dashes, ~300×85, right (tok-f) | same geometry, own SVG |
| Icon discs | 40–50px round orange (tok-c) | 44px round `#FFA900` |
| Back-to-top | 48px orange disc, fixed bottom-right (tok-d) | 48px `#FFA900` disc, ink chevron |
| Slider | fade 1600ms / 5000ms ease, dots (tok-g) | CSS cross-fade 1.6s / 5s ease, 3 dots |
| Hover | 0.2–0.3s ease-in-out (tok-d, tok-g) | 0.2s (nav) / 0.3s ease-in-out |
| Shadows | none heavy (tok-d) | none |
| Imagery | bright daylight photos of ordinary people with the product (tok-e) | high-key documentary office photos with the one-page letter |
| Scroll | none (tok-g) | E1–E3 + parallax (pipeline requirement) |

---

## 14. Home acceptance checklist
1. Header: centred wordmark, one round sunflower disc left, two right, white 96px; the full-bleed `#FFA900` 56px strip of 8 equal cells with 1px dividers is the only menu.
2. First line of the hero is the strip/beside-photo/card-row composition: sunflower panel left with name lockup + H1 4.5rem, three abutting photos right in a 12px-inset r30 frame, no text on photos, not full-bleed.
3. Middle frame cross-fades P02 → P03 → P04 (1.6s fade, 5s each) with 3 dots; static under `?sp-static` and reduced motion.
4. Card row of 4 flush plan-type tiles (2.25:1 photo, white caption cell, 1px dividers, RSU badge) fully visible within 1440×900.
5. First-screen saturated share ≤55% (`check-first-screen.py`), visibly vivid (≈30%).
6. H3 horizontal 5-node timeline with the three figures; labels exactly the five milestones in §0.
7. H4 parallax band moves ≥6px on desktop and mobile (`check-parallax.mjs`), 0 under reduced motion.
8. H5 letter photo wipes in; H5/H6/H7 rows stagger in; no reveal in the hero, H8 sheet, forms.
9. H8 white r30 sheet with 4 dated rows (calendar glyph, chip, doc glyph) + working newsletter slot (email + submit, mailto notice).
10. H9 sunflower close band, white pill "Book a plan read", T3 three-tile ink edge right-aligned at the foot.
11. 14 distinct photos on home, none repeated; ≥250 English words, ≥3 paragraphs; numbers equal to §0.
12. 390px: nav 2×4 grid, no vertical text, no overlapping labels, no horizontal overflow; 1280: no overflow.
13. Fonts: Newsreader + Karla (+ Noto Serif TC/JP for zh/ja headings) loaded via theme.json fontFace, same in editor.
14. `auto-gates.mjs … en … 1 1` pass; `pattern_source.py` pass; `form-check.py` pass.
