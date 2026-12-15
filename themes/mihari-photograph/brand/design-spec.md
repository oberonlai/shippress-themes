# Mihari Photograph — design spec (stage 1, binding for build)

Row b57-2 · slug `mihari-photograph` · type business (WooCommerce-compatible, not required) · track personal-brand · palette_energy quiet · font_direction **serif** · IMAGERY **photo**.
Industry: an independent architecture photographer who photographs buildings for practice portfolios, websites and competition boards (clients are small and mid-size architecture practices whose portfolios still mix phone snaps with renders).
Reference: https://huftonandcrow.com/ (main) · Secondary: https://iwanbaan.com/ · Tokens: `brand/reference-tokens.md` (cited below as tok(a)…tok(g)) · Screens: `brand/ref/hc-first.png`, `hc-menu.png`, `ib-first.png`.
Rule of thumb for the builder: **the photograph is the only colour on the page; everything else is paper, ink and a 1px hairline.** If a block starts to need a coloured panel, a card shadow, a rounded corner or an icon, it is wrong.

---

## 1. Signature techniques (borrowed, must be obvious)

### S1 — The plate on a white mat with a hairline foot rule (huftonandcrow.com home, `ref/hc-first.png`; tok(c)(d)(f))
- **Reference:** one architectural photograph held inside a white mat (50px on top/left/right at 1440×900), no radius, no shadow. Directly under the plate a single 1px grey rule (#ABAAA6) runs from x=250 to the right frame edge at y≈865; the caps-tracked wordmark sits at the left end (x=50) on the same line, and a tiny bold 11px text toggle ("Open Menu") hangs under the rule. That rule is the whole interface.
- **Ours (home hero):** the right column holds a **plate on a white mat** — mat `#FFFFFF`, 28px on all four sides at desktop (scaled from tok(c) 50px for a half-width frame), 1px rebate line `rgba(58,53,50,.18)` drawn *inside* the mat around the photo, radius 0, no shadow. The mat sits on the paper ground (#F3F1EE), so the white reads as a print mat exactly like H+C's white frame against the screen edge. Under the whole hero, a **1px hairline (#ABAAA6) runs the full content width** (50px side margins at 1440, tok(c)); its left 200px carry the caps-tracked label, the rule starts at 250px (same offset as H+C), and the rule itself is the **commission timeline** (6 year ticks, §3).
- **Shape / proportion / contrast that must not be softened:** white mat vs paper ground must be visible (do not make the mat the same colour as the page); the rule must be a true 1px line, not a 2px border or a dotted line; ticks are 1px×9px; no boxes, no pills, no background fills around timeline labels. Plate occupies ≥ 38% of the 1440×900 first screen.
- **Inner pages:** every page hero image and every case plate uses the same mat + rebate (About portrait, Work index plates, case story plates, Contact door plate, Newsletter plate). The hairline-with-ticks returns on **About** (studio years 2014–2026), **Work** (commission years as row ticks), **Process** (the 5 stages on one hairline), **Case stories** (shoot day 05:40 → 19:10 on a hairline under the lead plate).

### S2 — The caption line under the plate (iwanbaan.com home, `ref/ib-first.png`; tok(b)(c))
- **Reference:** one centred line of plain text 28px under the big photo: "Project — Architect", 14/22.4px, grey #4C4C4C, nothing else (no card, no icon).
- **Ours:** every photograph on the site that is a "plate" (hero, commissions, parallax band, case plates) gets one **centred caption line** 18px under the mat: `Building — Place — Year — plate 03/12`, Karla 0.8125rem/1.6, colour #5A5450, em-dashes with a thin space either side; the plate counter is tabular figures (`font-variant-numeric: tabular-nums`). Caption is a `core/paragraph` (or figure caption) — never text on the photo.
- **Must not be softened:** always centred under the plate, always one line at desktop (allowed to wrap on mobile), never in a box, never bold.
- **Inner pages:** Work index plates, every case story plate, About portrait, Process band, Licensing example plate — all have the caption line.

### S3 — The tiny bold text toggle on the rule: "Index +" (huftonandcrow.com "Open Menu", `ref/hc-menu.png`; tok(b) 11px/700)
- **Reference:** a lone, tiny, bold grey text toggle under the hairline that opens the site index upward; no hamburger icon, no button chrome.
- **Ours:** at the **right end of the hero hairline**, a `core/details` block whose summary reads `Index +` (Karla 0.75rem/700, letter-spacing .02em, colour #5A5450; `+` turns to `–` when open via `details[open] summary` text swap done in markup: summary text is "Index" and the +/– is a 1px-stroke inline SVG rotated 45° when open — **no CSS `content:` text**). Opening it reveals one line directly under the rule listing the six commissions as anchor links to `#commissions` rows (Karla 0.8125rem, separated by ` · `), 0.3s height/opacity transition (tok(g) IB menu 0.2s `cubic-bezier(.64,0,.35,1)` → ours 0.3s same curve). Works without JS (native details).
- **Must not be softened:** text only, 12px, bold, on the rule — not a button, not an icon, not a pill.
- **Inner pages:** the same `Index +` toggle on the hairline under the page title of **Work** (opens list of all 38 commissions by year), **Journal** (opens category/tag index), and **Case story** single (opens "other case stories").

---

## 2. Key visual concept

### (1) Reference first screen — concept, story, signature motion
huftonandcrow.com opens on **one large architectural photograph of a single building** (a twisted glass tower at dusk over a city), held in a white mat, with nothing else but a hairline foot rule, a caps wordmark and a tiny "Open Menu". **The story: the building is the subject; the website gets out of the way so the visitor reads one plate at a time**, like turning the pages of a monograph. **Signature motion:** the plate slowly **crossfades to the next building**; thin 1px chevrons at the frame edges fade in on hover. iwanbaan.com adds the centred caption line naming project and architect beneath the plate (Flickity, 0.4s opacity).

### (2) Our translation — same scene, same story, same motion, same image type
Industry: architecture photographer for practice portfolios. Scene: **one film-grain photograph of a single building detail — a cast-concrete stair rising through a library atrium in soft overcast light** — held on a white mat on the right, with the practice-facing headline beside it on the left (split-photo-right). Story: *your building is the subject; the portfolio should read one plate at a time, not a mix of phone snaps and renders.* Motion: **the plate slowly crossfades through three commissioned buildings** (concrete stair → timber school hall → brick courtyard housing), the caption line under the plate swaps with it, and **the active year tick on the hairline timeline moves with the plate**. Thin 1px chevrons on the plate edges fade in on hover and step the plates manually. Same image type as the reference: real architectural photography, large plates, no people posing, no text on images.

### (3) KV checklist (all items implemented and visible in the first screen at 1440×900 and 390×844)

| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | One building plate on a white mat (H+C) | Film-grain concrete library stair, 4:5, white mat 28px, 1px inner rebate | Right column, x≈786–1390 at 1440, top under header | Crossfade every 6s through 3 plates, 1.2s `cubic-bezier(.45,0,.2,1)` opacity | `hero-stair.webp` (P1), `hero-hall.webp` (P2), `hero-court.webp` (P3) |
| 2 | Hairline foot rule with caps wordmark at left (H+C) | 1px #ABAAA6 rule full content width; left label `COMMISSIONS 2014—2026` in caps tracked; rule starts at 250px | Hero bottom, full width | none (static rule) | — |
| 3 | Plate index / gallery position | 6 year ticks on the rule (2014, 2016, 2018, 2021, 2023, 2026) each naming a building; active tick = 2021/2023/2026 in sync with the plate | On the rule | Active tick dot (5px, accent) moves with the crossfade, 0.6s opacity | — |
| 4 | "Open Menu" tiny bold toggle (H+C) | `Index +` details toggle (12px/700) opening a one-line commission index under the rule | Right end of the rule | 0.3s `cubic-bezier(.64,0,.35,1)` open | — |
| 5 | Thin long 1px chevrons at frame mid-height (H+C) | 1px white chevrons 18×36px, 14px inside the photo's left/right edge, mid-height; `button` elements "Previous plate" / "Next plate" | On the plate, mid-height | opacity 0 → .85 on plate hover/focus, 0.4s ease | — |
| 6 | Centred caption line under the plate (Iwan Baan) | `Concrete stair — Harbour Library, Northmere — 2021 — plate 01/03` | Centred under the mat, 18px gap | Swaps with the plate (same 1.2s crossfade) | — |

Static state (no JS, `?sp-static`, reduced motion, editor): plate 1 (stair), caption 1, tick 2021 active; chevrons hidden.

---

## 3. First screen composition

**hero_composition: `split-photo-right` · hero_text: `beside-photo` · hero_footer: `timeline` · hero_fingerprint: `split-photo-right/beside-photo/timeline`**

- **split-photo-right** — Two columns inside the 1340px content box (50px side margins at 1440, tok(c)): text column left 7/12 minus gap (≈ 660px, x=50–710), plate column right ≈ 604px (x=786–1390), column gap 76px. The plate is NOT full-bleed and NOT behind the text. Plate photo 548×685 (4:5) + 28px white mat = frame 604×741 would be too tall: **at 1440×900 use photo 512×640 + 28px mat → frame 568×696**, right-aligned to x=1390. Header 64px + 20px gap + frame 696 + caption row 38 + hairline row 72 = 890 ≤ 900. On viewports shorter than 860px, cap the photo height at `calc(100svh - 260px)` (min 420px) and keep 4:5 by width.
- **beside-photo** — Text sits beside the plate, vertically centred on the plate (align-items: center), never on top of it. Content, top to bottom:
  1. Eyebrow: `Architecture photography for practice portfolios` — Karla 0.75rem/700, caps, ls .08em, #5A5450.
  2. H1 (Fraunces, opsz 144, wght 340, 4.75rem/1.02, ls −.015em, #3A3532, max 12ch per line ≈ 3 lines): `Your buildings, one plate at a time.`
  3. Lead (Karla 1.1875rem/1.6, #3A3532, max-width 34rem, 46–52 words): "Mihari Photograph is the studio of Mira Hallett, photographing finished buildings for small and mid-size practices since 2014. One scout walk, one weather window, one set of grain-matched plates — so the portfolio, the website and the next competition board finally look like the same office."
  4. Buttons row (gap 20px): primary `See the commissions` (ink #3A3532 fill, paper text, radius 0, 0.875rem/700, padding 15px 26px) → `#commissions`; secondary text link `Enquire about a shoot →` (ink, 1px underline offset 4px) → `/contact/`.
  5. Small fact line (Karla 0.8125rem, #5A5450, tabular): `38 buildings · 21 practices · 9 cities · since 2014` (no count animation in the hero).
- **timeline (hero footer)** — A full-width row under the plate's caption: left 200px label `COMMISSIONS 2014—2026` (Karla 0.8125rem/500 caps, ls .06em, #3A3532 — the H+C wordmark treatment, tok(b) ~15px tracked .06em caps); 1px #ABAAA6 rule from x=250 to 1390; 6 ticks spaced proportionally by year (2014 at 0%, 2026 at 100% minus the 90px reserved for `Index +`). Each tick: 1px×9px #ABAAA6 line rising from the rule; below it the year (Karla 0.75rem/700, tabular, #3A3532) and the building (Karla 0.75rem/400, #5A5450, one line, ≤ 18 characters). Active tick: 5px accent dot centred on the rule + year in ink; inactive years #8A847E. Right end: `Index +` (S3). The row is NOT a vertical timeline and NOT a table.
- Ticks: 2014 Lowfield Bathhouse · 2016 Quay Street Studios · 2018 St Aud Chapel · **2021 Harbour Library** (plate 1) · **2023 Fenwick School Hall** (plate 2) · **2026 Calder Yard Housing** (plate 3).
- Implementation of the plate stack: plates, captions and tick states are stacked with CSS grid (`grid-area: 1/1`) — **no absolute positioning for captions or labels**. Active state is a class `.is-active` on plate/caption/tick toggled by a ≤1.2 KB vanilla `assets/plates.js` (setInterval 6000ms, chevron buttons step, pauses on hover/focus, stops when `html.sp-no-motion` or `prefers-reduced-motion`). This is a gallery timer, not a scroll listener. Opacity transition 1.2s `cubic-bezier(.45,0,.2,1)`. Chevrons are rendered only when `html.sp-js` is present (hidden otherwise).

### 390px first screen (no vertical text, no absolutely positioned labels over text)
Single column, order: eyebrow → H1 (2.5rem/1.06, 4 lines max) → lead (1.0625rem, trim to the first sentence + second sentence; same copy, no hidden text) → primary button full width + text link under it → plate frame full width (mat 12px, photo 4:5) → caption (wraps to 2 lines centred) → timeline row: label above the rule (not beside it), rule full width with 6 ticks showing **years only** (building names hidden below 600px via a utility class, still in the Index), `Index +` on its own line right-aligned under the rule. Nothing is absolutely positioned; chevrons hidden below 782px (swipe not required; the crossfade still runs). The top of the plate must be visible at 844px height.

---

## 4. Home blocks (order, purpose, layout, photos, copy)

Section vertical rhythm: 128px top/bottom desktop (`--wp--preset--spacing--80`), 72px mobile. Content width 1340px (50px margins, tok(c)); text measure 38rem.

| # | Block (anchor) | Purpose | Layout | Photo(s) | Copy |
|---|---|---|---|---|---|
| 1 | **Plate hero** (`#top`) | KV; who/what; route to work & enquiry | §3 split-photo-right/beside-photo/timeline | P1, P2, P3 (crossfade stack) | H1 7 words, lead ~50 words, fact line |
| 2 | **How a portfolio is photographed** (`#story`) — people-story | Story of one practice's portfolio, told through named people | Editorial two-column: left 4/12 a section label `01 — The story` (Karla caps 0.75rem) + H2 (Fraunces 3rem/1.08) "The practice that stopped sending phone photos"; right 7/12: **3 narrative paragraphs** (≈ 210 words total) about Priya Natarajan (Natarajan Lowe Architects) sending 40 phone snaps, the scout walk with Mira, and the board that went out with six plates; after paragraph 2 an inset plate on mat 3:2 (width 100% of column) with caption line | P4 `story-table` | 3 paragraphs + caption; paragraphs `sp-reveal--up` in an `sp-stagger` group |
| 3 | **Commissions** (`#commissions`) | Proof: the six timeline buildings as plates + index | Top: stats line on a hairline (4 numbers, `sp-count`): `38` buildings · `21` practices · `9` cities · `12` years. Then asymmetric plate pair: left 7/12 large plate 3:2 (P5 Harbour Library facade), right 5/12 plate 4:5 (P6 St Aud Chapel), both on white mats, bottom-aligned, each with caption line. Then an **index list** (6 rows, hairline separated; columns: year · building · practice · city · plates; Fraunces 1.375rem for building name, Karla 0.875rem rest; each row links to its case story or `/work/`); `Index +` row ids match the hero toggle | P5, P6 | H2 "Six buildings on the line", 40-word intro, 6 rows |
| 4 | **A day on site** (`#day`) | Show the working day: makes the service tangible | Full-width plate 21:9 on mat (P7 dawn plaza with tripod), caption line; under it a horizontal hairline with **4 time stamps** (05:40 first light / 09:15 interiors before the users arrive / 14:30 drawing-led details / 19:10 the dusk plate), each 50–60 words in 4 columns (2×2 at tablet, stacked at mobile) — not a step grid: no numbers in circles, no boxes, only the hairline and times in Fraunces 2rem tabular | P7 | H2 "One weather window, one day", 4×55 words; columns `sp-reveal--up` in `sp-stagger` |
| 5 | **Fees** (`#fees`) | Transparent prices | Left 4/12: H2 "Fees", 60 words on licensing (portfolio, website, awards submissions included), plate 1:1 on mat (P10 lightbox negatives) with caption; right 8/12: **fee table, 6 rows** (§7), hairline rows, name + one-line scope left, price right (`white-space: nowrap; text-align: right`, Fraunces 1.5rem tabular), no reveal | P10 | 6 rows + 60 words + note "Travel outside Northmere billed at cost." |
| 6 | **Parallax plate** (`#plate`) | Breathing band; the single plate, big | Full-width band on paper ground; white mat 50px (exact tok(c)) around a 21:9 photo clipped frame that **moves on scroll (`sp-parallax`, §9)**; above the band a single pull quote in Fraunces italic 2rem centred (from Priya Natarajan, ≤ 22 words); under the band the caption line | P8 `band-colonnade` | quote + caption |
| 7 | **The photographer** (`#about`) | Personal brand: Mira + small team | Split: left 5/12 portrait plate 4:5 on mat (P9 Mira at a view camera, seen from the side, face partly hidden by the camera) with caption; right 6/12: H2 "Mira Hallett", 2 paragraphs (≈ 120 words: trained as an architect, switched to photography 2014, works with 3 people), then a 3-line team list on hairlines (Tomas Reyes — lighting & second camera; Anouk Lindqvist — scanning & grading; Sami Achebe — producer & schedules), link `More about the studio →` | P9 | 120 words + list |
| 8 | **Enquire + Plate letter** (`#enquire`) | Conversion | Ink band (#3A3532 ground, paper text). Left 6/12: H2 "Tell us about the building", 70 words (what to send: drawings, completion date, who uses the building, the deadline), studio address, hours, mailto button `Email the studio` (paper fill, ink text). Right 5/12 separated by a 1px rgba(243,241,238,.28) vertical rule: "The plate letter" H3 + 35 words + **newsletter slot** (dark tokens, §10) | — | 105 words + form |

Home image positions: P1, P2, P3, P4, P5, P6, P7, P8, P9, P10 = **10** (≥ 8). Total English words on home ≈ 900 (≥ 250, ≥ 3 narrative paragraphs in #story).

### Comparison with recent home orders

| Theme | Home block order | Ours differs because |
|---|---|---|
| Naibu Forum | framed window + text + stats row / intro offset head / notice feed masonry / tonal pair join / ring-ledger benefits | No masonry, no feeds, no stats row in hero; our hero is a mat plate + timeline rule; story is narrative paragraphs, not a feed |
| Genko Coach | U-window hero / drawer narrative / tabs+cards / fees table / parallax table band / method 4 columns / coach portrait | No tabs, no cards, no 4-column method; our fees sit beside a plate not as a solo table; our parallax is a matted photograph not a table band; portrait comes after the plate band with a team list |
| Kukan Studio | poster grid hero + booking bar / why narrative / dark band / day walk steps / fixture library arc band / fees / parallax floor | No poster grid, no booking bar, no arcs, no coloured bands except the final ink enquiry; our "day" is 4 time stamps on a hairline under one 21:9 plate (not numbered steps) |
| Saiyo Partners | split hero + logo bar / case wall / statement band / service tiles / entry block | Our split has the photo on the right on a white mat with a timeline foot (no logo bar); no tiles, no case wall — cases are a plate pair + text index |

---

## 5. Inner pages (≥ 8) — slugs identical in all locales

All page heads: H1 Fraunces 3.5rem left, a 1px hairline under it with the page's small caps label at the left 200px (S1 echo), optional `Index +` at the right end (S3).

| Page (slug) | Role | Key content | Photo | Signature carry-over |
|---|---|---|---|---|
| About (`about`) | about | Mira's story (2014 switch from architecture), team of 4 with roles, how the studio works (one building at a time, film-grain grading), studio address & hours; horizontal **studio hairline 2014–2026** with 5 ticks (2014 founded · 2016 first competition set · 2018 medium-format film added · 2021 Harbour Library · 2026 38th building) | P12 `about-studio` (mat 3:2, caption) | S1 mat + tick hairline, S2 caption |
| Work (`work`) | commissions | Index of all **38 commissions** grouped by year (hairline rows: year · building · practice · city), 2 featured plates in a 2-column mat grid (P13 4:5, P14 1:1) with caption lines, links to the 3 case stories | P13, P14 | S1 mats, S2 captions, S3 `Index +` jumping by year |
| Process (`process`) | how a portfolio is photographed | 5 stages on one horizontal hairline (Call & drawings · Scout walk · Weather window · Edit & grain-matched grade · Delivery), each 70–90 words; what to prepare; delivery formats (TIFF 16-bit, web set, contact sheet PDF); turnaround 5 working days | P11 `process-scout` (mat 3:2), P7 not reused | S1 hairline with 5 ticks, S2 caption |
| Fees (`fees`) | prices | Same 6-row fee table as home (identical numbers), licensing explanation, travel, weather reschedule rule (free reschedule up to 48 h before), payment (40% to book, 60% on delivery) | P15 `journal-models` (mat 3:2, caption) | S2 caption, table hairlines |
| Licensing (`licensing`) | usage | What the fee includes (practice website, portfolio, awards, press for the practice), what needs a third-party licence (manufacturers, contractors, developers), credit line format, archive policy (plates kept 10 years) | no photo; a matted plate counter example (text) | S1 hairline head |
| Journal (`journal`) | posts (role `posts`, empty content) | Archive of case stories and field notes; category filter via `Index +` | post featured images | S3 toggle, S2 captions on featured images |
| Case story: Harbour Library (post `harbour-library`) | article screen | Natarajan Lowe Architects, 2021: brief, the scout walk, the stair at 07:10, 14 plates delivered; under the lead plate a hairline with the shoot-day times 05:40 → 19:10 | P5 lead plate, P14 inline | S1, S2, S3 ("Other case stories") |
| Case story: Fenwick School Hall (post) | article | Orme & Daughter Architects, 2023, timber hall, shot on a school holiday | P2 | S1, S2 |
| Case story: Calder Yard Housing (post) | article | Esi Mensah, Mensah Ward Studio, 2026, brick courtyard housing, residents' consent process | P3 | S1, S2 |
| Field note: Why we grade every plate the same (post) | article | Grain, white balance, overcast preference; 400 words | P15 | S2 |
| Newsletter (`newsletter`) | newsletter | "The plate letter": one email per season with 4 new plates and one field note; 80 words + newsletter slot on paper ground (§10) | P17 `newsletter-prints` on mat | S1, S2 |
| Contact (`contact`) | contact | Enquiry: what to send, address, studio hours, response within 2 working days, form slot (contact) with mailto fallback | P16 `contact-door` on mat | S1, S2 |

Categories: `case-stories`, `field-notes`. Tags: `concrete`, `timber`, `brick`, `film`, `competition`. Each post has one category and ≥ 2 tags. Templates required: front-page, page, single, archive, category, tag (copied from archive, label TAG), index, 404, search, page-contact (or page), page-newsletter (or page).

Header (all pages): **split nav** — grid `1fr auto 1fr`, height 64px, paper ground, 1px #ABAAA6 bottom hairline. Left: one `core/navigation` (Work · Process · Fees · Journal · About; Karla 0.875rem/500, gap 28px; collapses to overlay "Menu" at < 782px). Centre: site title `MIHARI PHOTOGRAPH` (Karla 0.9375rem/600 caps, ls .06em — tok(b) H+C wordmark). Right: `Enquire` text link (0.875rem/700 underline) + language switcher. One menu set only.
Footer: paper ground, hairline top; 4 columns (studio address & hours / pages / journal categories / "The plate letter" link — **link only, no form**), bottom row © 2026 Mihari Photograph.

---

## 6. Colour, type, responsive

### Palette (source tok(a); reference hex kept within ±5% lightness except ink — reason given)

| Token | Hex | Share (first screen / page) | Source |
|---|---|---|---|
| `paper` (base ground) | **#F3F1EE** | 45% / 70% | H+C ground #FFFFFF −5% L (warm), so the white mat reads |
| `mat` (plate mat, cards) | **#FFFFFF** | 14% / 8% | H+C ground/mat #FFFFFF exact |
| `ink` (text, buttons, enquiry band) | **#3A3532** | text ≈ 6% / 10% (band) | Row palette 煤 #3A3532; replaces H+C #000 / IB #4C4C4C. Reason: the row's palette is fixed to 煤 ink; #000 on warm paper looked harsh in grain-photo context; #3A3532 sits 8% darker than IB's #4C4C4C, same role |
| `ink-soft` (secondary text, captions) | **#5A5450** | 1% | H+C mid grey #666 −4% L, warm-shifted |
| `muted` (inactive ticks, meta) | **#8A847E** | <1% | H+C caption grey #888 −1% L |
| `hairline` | **#ABAAA6** | 1% | H+C hairline #ABAAA6 exact |
| `rule-soft` (table row rules on mat) | **#E6E3DE** | <1% | H+C rule #EEE −5% L |
| `bar` (utility strip, table head, form surface on paper) | **#ECEAE6** | <1% | IB bar #F2F2F2 −3% L |
| `accent` (active tick dot, hover underline, success) | **#1E8ECA** | <1% | H+C link accent #219EDF −5% L (for ≥3:1 on paper). Never a fill larger than 8px; never text body |
| photographs | — | 33% / 20% | tok(e): photo is the only colour |

- First-screen saturated colour: script limit **15%** (`scripts/check-first-screen.py`; row allows min(30%, ref) but quiet palette): **target ≤ 8%** — the film-grain plates are graded low-saturation (concrete/timber), the accent is a 5px dot.
- No beige panels, no gradients, no coloured section backgrounds except the final ink band (#3A3532).

### Type (font_direction = **serif**)
- Latin display: **Fraunces** (variable: opsz 9–144, wght 300–700, normal + italic), OFL. Latin body/UI: **Karla** (variable wght 300–700), OFL. (Reference uses Helvetica Neue / Georgia, tok(b); the row fixes Fraunces/Karla — Fraunces carries the Georgia-serif nav feel of Iwan Baan, Karla the plain grotesque UI of H+C.)
- CJK display (Ming): **Noto Serif TC** (zh-TW), **Noto Serif JP** (ja), OFL, subset to the characters used in demo-content (Hokuto/Hada substitute subset method; the repo zh subset script is broken).
- Stacks (theme.json `fontFamilies` + `fontFace`, loaded identically in editor and front end; `inc/editor-lang.php` copied from shared/ and required because style.css uses `:lang()`):
  - `display` (en/fr/de): `"Fraunces", "Iowan Old Style", Georgia, serif`
  - `body` (en/fr/de): `"Karla", "Helvetica Neue", Arial, sans-serif`
  - `:root:lang(zh*)` display: `"Fraunces", "Noto Serif TC", "Songti TC", "PMingLiU", serif`; body: `"Karla", "PingFang TC", "Microsoft JhengHei", sans-serif` (no built-in zh / ja family in body stacks — repo contract)
  - `:root:lang(ja)` display: `"Fraunces", "Noto Serif JP", "Hiragino Mincho ProN", "Yu Mincho", serif`; body: `"Karla", "Hiragino Sans", "Yu Gothic", sans-serif`
- Scale (theme.json fontSizes; max ≥ 4.25rem ✓):

| Slug | Size | Use |
|---|---|---|
| `x-small` | 0.75rem | eyebrows, tick labels, `Index +` (tok(b) 11px → 12px) |
| `small` | 0.8125rem | captions (tok(b) IB 14px → 13px), meta |
| `medium` | 1.0625rem | body (lh 1.7; CJK 1.85) |
| `large` | 1.375rem | lead, index building names (Fraunces) |
| `x-large` | 2rem | H3, quotes, time stamps |
| `xx-large` | clamp(2.25rem, 3.4vw, 3rem) | H2 (Fraunces wght 360, lh 1.08) |
| `huge` | clamp(2.5rem, 5.4vw, 4.75rem) | H1 hero (wght 340, lh 1.02, ls −.015em) |
- Weights: Fraunces 340–400 (never bold headings), Karla 400 body / 500 nav / 700 labels and buttons (tok(b) H+C nav/captions 700). CJK headings 0.75× Latin size, wght 500, lh 1.35; CJK body lh 1.85. de/fr `hyphens: auto`.

### Spacing, radius, decoration (source tok(c)(d)(f))
- Side margin 50px at ≥ 1280 (tok(c) H+C mat), 32px at 782–1279 (tok(c) IB inset), 20px at < 782. Content max 1340px.
- Mat: hero 28px; full-width band 50px (exact tok(c)); grid plates 20px; mobile 12px. Rebate line 1px `rgba(58,53,50,.18)` inside the mat.
- Radius **0 everywhere** (buttons, inputs, images, details). No shadows (tok(d)). Borders = 1px only.
- Hairlines: #ABAAA6 on paper, #E6E3DE inside white mats/tables, `rgba(243,241,238,.28)` on ink.
- Chevrons: 1px stroke SVG 18×36 (tok(f) 24×40 scaled to the half-width plate), white at .85.
- Caption gap 18px (tok(c) IB 28px scaled to plate width).
- Photos: no overlay, no duotone, no text on photos; grain is in the image, not a CSS overlay.

### Responsive
- 390px first screen: see §3 — no vertical text, no absolutely positioned labels/captions over text; tick labels years only.
- **Fee table at ≥ 782px**: the table block is full content width (`alignwide` inside 1340 or the full 8/12 column — never a fixed px width), `table-layout: auto`; price column `white-space: nowrap; text-align: right; width: 1%` with 24px left padding; nothing clipped or overflowing at 800 and 1280 (auto-gates).
- **Any table below 782px stacks**: each row becomes a block — name (Fraunces 1.25rem) / scope line / price right-aligned on its own line; header row hidden visually (kept for screen readers via `data-label` duplication in markup, not CSS `content:`). Same for the commissions index (year · building · practice · city become 2 lines).
- Plate pairs and 2-column grids stack at < 782px; time stamps 2×2 at 782–1099, stacked below.
- No horizontal overflow at 390 and 1280 (timeline ticks use percentage positions inside the rule's own width; labels `max-width` and `overflow-wrap:anywhere` at < 600px).

---

## 7. Fixed facts (identical on home, inner pages, five locales)

- **Studio:** Mihari Photograph — architecture photography for practice portfolios. Founded **2014** by **Mira Hallett**.
- **Location:** Studio 4, 17 Calder Lane, Northmere (fictional, internationally neutral). Shoots anywhere within the region; travel beyond Northmere billed at cost.
- **Hours:** Studio Mon–Fri 09:30–17:30. Shoot days are scheduled by weather window, any day of the week. Replies within 2 working days.
- **Contact:** studio@mihari-photograph.example (all mailto links use this address).
- **Numbers:** 38 buildings photographed · 21 practices · 9 cities · 12 years (2014–2026) · delivery in 5 working days · competition sets in 72 hours · plates archived 10 years.
- **People (7):** Mira Hallett — founder, photographer · Tomas Reyes — lighting & second camera · Anouk Lindqvist — film scanning & grading · Sami Achebe — producer, schedules & permits · Priya Natarajan — partner, Natarajan Lowe Architects (Harbour Library client) · Henrik Orme — director, Orme & Daughter Architects (Fenwick School Hall) · Esi Mensah — founder, Mensah Ward Studio (Calder Yard Housing).
- **Timeline commissions (6):** 2014 Lowfield Bathhouse · 2016 Quay Street Studios · 2018 St Aud Chapel · 2021 Harbour Library (Natarajan Lowe) · 2023 Fenwick School Hall (Orme & Daughter) · 2026 Calder Yard Housing (Mensah Ward Studio).
- **Case stories (3) + 1 field note:** Harbour Library (14 plates), Fenwick School Hall (18 plates), Calder Yard Housing (22 plates); field note "Why we grade every plate the same".
- **Fees (6), EUR, VAT excluded:**

| Item | Scope | Price |
|---|---|---|
| Scout walk & shot list | Half-day site walk, annotated plan, weather window | €380 |
| Half-day shoot | One building, up to 12 plates | €1,450 |
| Full-day shoot | One building, up to 24 plates, dusk plate included | €2,600 |
| Competition set | 8 plates of model or site, delivered in 72 hours | €1,900 |
| Portfolio refresh | Three completed buildings, 36 plates, one grade | €6,800 |
| Film edition (add-on) | 6 medium-format negatives, scanned, 2 fibre prints | €980 |

  Booking: 40% to book, 60% on delivery. Free weather reschedule up to 48 h before the shoot. Licence included: practice website, portfolio, awards submissions, press about the practice.
- **Process (5 stages):** 1 Call & drawings → 2 Scout walk & shot list → 3 Weather window & shoot day → 4 Edit & grain-matched grade (5 working days) → 5 Delivery (16-bit TIFF, web set, contact-sheet PDF).
- **A day on site (4 stamps):** 05:40 first light · 09:15 interiors before users arrive · 14:30 drawing-led details · 19:10 the dusk plate.
- **brand.md** must also include audience (small and mid-size architecture practices, 3–40 people), tone (quiet, exact, first person plural, no superlatives), and a "daily routine" paragraph (word `day`/`daily`/`routine` present). No awards, no real media, no real brands, no guaranteed results.

---

## 8. Images (17, IMAGERY = photo)

**STYLE (identical for every image):**
`Documentary architectural photograph on 35mm/medium-format colour negative film, visible fine film grain, soft overcast daylight, low contrast, muted natural palette of concrete grey, pale timber, brick and glass, slightly lifted blacks, true verticals (shift-lens look), calm composition with generous negative space, contemporary international architecture, no people posing (only partial figures from behind or hands when stated), no text, no signage, no logos, no watermarks, no Japanese elements`

| # | File | Subject / composition | Ratio | Used on (page · block) | Home |
|---|---|---|---|---|---|
| P1 | `hero-stair.webp` | Cast-concrete stair rising diagonally through a library atrium, skylight from above, one handrail line, empty | 4:5 | Home · hero plate 1 | ✓ |
| P2 | `hero-hall.webp` | Timber school hall interior, glulam roof beams, clerestory light on a pale floor, empty | 4:5 | Home · hero plate 2; post Fenwick School Hall lead | ✓ |
| P3 | `hero-court.webp` | Brick courtyard housing, deck-access balconies around a small planted court, overcast | 4:5 | Home · hero plate 3; post Calder Yard lead | ✓ |
| P4 | `story-table.webp` | Overhead: architectural plan drawings and small grey contact prints on a site table, two hands pointing (architect), pencil | 3:2 | Home · #story inset | ✓ |
| P5 | `work-library.webp` | Harbour library facade, long concrete fins, water edge in front, morning haze | 3:2 | Home · #commissions large plate; post Harbour Library lead | ✓ |
| P6 | `work-chapel.webp` | Small chapel interior, single roof-light washing a rough plaster wall, simple timber benches | 4:5 | Home · #commissions plate | ✓ |
| P7 | `day-dawn.webp` | Tripod with a camera in an empty stone plaza at dawn facing a low civic building, long shadows | 21:9 | Home · #day plate | ✓ |
| P8 | `band-colonnade.webp` | Long concrete colonnade with raking light and rhythmic shadows, vanishing point centre-left | 21:9 (source 2000×860) | Home · #plate parallax band | ✓ |
| P9 | `portrait-photographer.webp` | Photographer (woman, side view, face mostly hidden by the camera) at a large-format view camera on a rooftop, dark focusing cloth | 4:5 | Home · #about portrait | ✓ |
| P10 | `fees-lightbox.webp` | Medium-format colour negatives in sleeves on a lightbox, loupe, no readable markings | 1:1 | Home · #fees | ✓ |
| P11 | `process-scout.webp` | Empty finished building interior with a tape measure and a notebook on a concrete ledge, morning | 3:2 | Process · head | |
| P12 | `about-studio.webp` | Studio room: wall of pinned grey work prints (images only, no text), long table, north light | 3:2 | About · head | |
| P13 | `work-housing.webp` | Mid-rise housing facade with loggias, overcast noon, frontal elevation | 4:5 | Work · featured plate 1 | |
| P14 | `work-joinery.webp` | Close detail of timber joinery and a steel bolt plate, raking light | 1:1 | Work · featured plate 2; post Harbour Library inline | |
| P15 | `journal-models.webp` | White card architectural models on an office table, window light | 3:2 | Fees · side plate; field-note post lead | |
| P16 | `contact-door.webp` | Studio entrance: plain timber door in a pale brick wall, quiet street, overcast | 4:5 | Contact · head | |
| P17 | `newsletter-prints.webp` | Stack of matted photographic prints interleaved with tissue paper on a table (images not readable) | 3:2 | Newsletter · head | |

Rules: ≤ 300 KB, ≤ 2000px long edge, WebP; generate one at a time with `scripts/grok-image.sh`; Read every image and regenerate on any text, logo, warped faces/hands, or style drift (must look like the same film stock). No cut-outs. No image repeats within one page.

---

## 9. Scroll effects (sp-scroll, copied unchanged from pipeline/assets/sp-scroll/)

Reference note: both reference homes are single-screen galleries with no scroll effects (tok(g)); their motion is the plate crossfade (H+C jQuery fade; IB Flickity 0.4s opacity, ease). The crossfade lives in the hero (§3, not sp-*). For the scrolling blocks we map the reference's "one plate slowly changing" into three sp effects:

| Effect | sp class | Block | Source & timing |
|---|---|---|---|
| Paragraph rise | `sp-reveal sp-reveal--up` on each child, `sp-stagger` on the parent | #story 3 paragraphs + inset plate; #day 4 time-stamp columns; inner pages: Process stages, About paragraphs | IB slide opacity 0.4s ease → sp default 0.8s `cubic-bezier(.23,1,.32,1)`, `--sp-dist: 18px` (quieter than 24px), stagger 0.12s |
| Count | `sp-reveal sp-count` | #commissions stats line (38 / 21 / 9 / 12) | 1.2s easeOutCubic (sp default) |
| Parallax (required) | `sp-parallax` | #plate band (home); Process page head plate | see below |

- **Parallax:** outer Group `sp-parallax` = the 50px white mat frame (`overflow: clip`), inner `figure > img` = P8 `band-colonnade.webp`, `scale: 1.15`, `--sp-par: 10%` desktop, `--sp-par: 6%` at < 782px (kept on mobile). Foreground (quote above, caption below) sits **outside** the moving layer. Reference counterpart: H+C/IB slow plate change — we turn the slow change into a slow drift of the plate inside its fixed mat, the frame stays still like the H+C mat. Process page head: P11 with `--sp-par: 8%`.
- Not animated: hero (no reveal, only the crossfade), fee table, licensing text, forms and their wrappers, header/footer, the `Index +` rows.
- Hard rules: reduced-motion / `?sp-static` / editor = final state; no-JS visible (hidden states only under `html.sp-js`); transforms only, ≤ 30px; no horizontal scroll; no clip-path on observed elements. `plates.js` stops in `html.sp-no-motion`. Validate with `check-parallax.mjs` (desktop + mobile, ≥ 6px parallax delta, ≥ 3 reveal elements hidden before entry).

---

## 10. Form contract v1 (`steps/form-contract-v1` present)

- Copy `pipeline/assets/forms/shippress-forms.php` → `inc/`, its CSS/JS → `assets/` unchanged; `require_once` in functions.php. Patterns remain literal block markup; the slot is a small PHP island (`ob_start()` for the contact fallback). Run `pattern_source.py` and `form-check.py`.
- **Contact page (`contact`)** — the only contact/booking page: after "What to send" copy and the studio details, `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => <buffered literal mailto button> ) )`. Fallback: the existing button `Email the studio` (`wp-element-button`, ink fill) → `mailto:studio@mihari-photograph.example?subject=<forms_enquiry_subject>`; keep its class and href; never link back to /contact/. Recommended CF7/WPForms fields (documented in readme + page copy; not built by the theme): name*, practice*, role, email*, phone, building name*, city*, completion date, building type (select: Housing / Education / Civic / Cultural / Workplace / Other), what the plates are for (checkboxes: Portfolio / Website / Competition board / Awards submission), preferred month (select), message, consent checkbox*.
- **Newsletter page (`newsletter`)** — standalone "The plate letter" page: head plate P17 on mat + caption, 80 words (one email per season, 4 new plates + one field note, unsubscribe any time), slot `kind => 'newsletter'` with email (required) + submit. Priority: MailPoet (explicit ID via `shippress_form_id`) → MC4WP first published form → CF7/WPForms only with an explicit newsletter form ID; no plugin → native mailto POST to studio@mihari-photograph.example with the visible notice. Not aliased to the posts page.
- **Home #enquire** (block 8, ink ground, far below the first screen): newsletter slot with dark tokens. **Never in the first screen.** Footer: link "The plate letter" only, no form.
- **i18n semantic keys** (inc/i18n/en.php first, then zh-TW/ja/fr/de as in-locale rewrites; `L10N_SEMANTIC=1`): `forms_email` "Your email", `forms_subscribe` "Send me the plate letter", `forms_mail_notice` "Opens your email app. Send the message to join the plate letter — you are not subscribed yet.", `forms_mail_subject` "Plate letter subscription request", `contact_email` "Email the studio", `forms_enquiry_subject` "Shoot enquiry". Check rendered label, button, notice and subject in all five locales (e.g. de "Ihre E-Mail-Adresse", fr "Votre adresse e-mail", ja 「メールアドレス」, zh-TW「您的電子郵件」 — final wording by translator, natural not literal).
- **Tokens → `--sp-form-*`** (in style.css, scoped to `.sp-form-slot`, plugin classes and `.sp-newsletter-fallback`; mapped to theme.json presets; no global input/form selectors):

| Token | Light (paper / white) | Dark (ink #enquire) |
|---|---|---|
| `--sp-form-surface` | #FFFFFF | #2E2A28 |
| `--sp-form-border` | #ABAAA6 (1px; ink on focus) | rgba(243,241,238,.38) |
| `--sp-form-text` / label | #3A3532 | #F3F1EE |
| placeholder | #8A847E | #B9B3AB |
| `--sp-form-accent` (submit bg) | #3A3532 | #F3F1EE |
| `--sp-form-on-accent` | #F3F1EE | #3A3532 |
| `--sp-form-focus` (2px outline, 3px offset) | #1E8ECA | #8CCBEB |
| error text / border | #A3342A | #F2A79E |
| success | #2F6B4F (with 3px left rule) | #A9D8BE |
| `--sp-form-radius` | 0 | 0 |

- Inputs 48px tall, label above (Karla 0.75rem/700 caps ls .06em), placeholder Karla 1rem, textarea min 160px, checkbox/radio 18px with `accent-color` ink (paper on dark), submit 48px Karla 0.875rem/700 caps ls .06em, error message under the field 0.8125rem, success block with 3px left rule. The fallback notice is Karla 0.8125rem in `ink-soft` (paper .8 on dark). Test light + dark at 390px and desktop with real CF7 (no submissions). **No sp-reveal on forms or their wrappers.**

---

## 11. Similarity table (target 80%: colour relations, imagery, motion, decoration, layout)

| Dimension | Reference value (token) | Mihari value |
|---|---|---|
| Ground / mat | white #FFFFFF page = mat (a) | paper #F3F1EE (−5% L) page + white #FFFFFF mat |
| Text | #000 / #666 / #888 (a); IB #4C4C4C | #3A3532 / #5A5450 / #8A847E (row ink; see §6 reason) |
| Hairline | #ABAAA6 1px (a)(d) | #ABAAA6 1px (exact) |
| Accent | #219EDF, rare link (a) | #1E8ECA (−5% L), < 1%, dot/hover/focus only |
| Colour source | only the photograph is colourful (a) | only the photograph; UI neutral (≤ 8% saturated first screen) |
| Mat width | 50px (c) | 50px band, 28px hero half-width plate, 20px grid, 12px mobile |
| Plate share of first screen | 74% (a) | ≈ 33% (split composition required) — plate still the largest single element |
| Plate ratio | 1.45:1 / IB 1.83:1 (e) | hero 4:5 (split-right), bands 21:9, grid 3:2 & 4:5 |
| Foot rule | 1px rule x=250→1390, wordmark x=50 (c) | 1px rule x=250→1390, caps label x=50, ticks on rule |
| Wordmark | caps, ~15px, ls .06em (b) | header & foot label caps Karla 15px/13px, ls .06em |
| Toggle | "Open Menu" 11px 700 grey (b)(f) | "Index +" 12px 700 #5A5450 |
| Caption | IB centred 14/22.4 #4C4C4C, 28px under (b)(c) | centred 13/20.8 #5A5450, 18px under |
| Chevrons | 1px, 24×40, mid-height, hover fade 0.4s (f)(g) | 1px, 18×36, mid-height, hover fade 0.4s |
| Radius / shadow | 0 / none (d) | 0 / none |
| Image motion | crossfade (H+C), 0.4s opacity ease (IB) (g) | crossfade 1.2s every 6s + caption + tick sync |
| Menu motion | 0.2s cubic-bezier(.64,0,.35,1) (g) | 0.3s cubic-bezier(.64,0,.35,1) |
| Scroll motion | none on home (g) | sp-reveal--up 18px, sp-count, sp-parallax 10%/6% (added for the scrolling home) |
| Type | Helvetica Neue 11px body; Georgia nav (b) | Karla body 17px, Fraunces display (row fonts) |
| Decoration | no icons, no badges (f) | no icons, no badges, no cards |

Photographs and copy are our own; no reference images, text or logo are copied.

---

## 12. Home acceptance checklist

1. First screen at 1440×900 is split-photo-right / beside-photo / timeline: text left, matted 4:5 plate right, 1px hairline timeline under both; not full-bleed, no text on the photo.
2. White mat (#FFFFFF) visibly distinct from paper ground (#F3F1EE); 1px rebate; radius 0; no shadow.
3. Caption line centred under the plate (`… — plate 01/03`), one line at desktop.
4. Hairline rule starts at x≈250 with `COMMISSIONS 2014—2026` at the left; 6 year ticks with building names; active tick 2021 in static mode; `Index +` at the right end opens the one-line index without JS.
5. Crossfade (only with `?sp-motion` / normal browsing): 3 plates, caption and active tick in sync; chevrons fade in on hover; static/reduced-motion shows plate 1.
6. H1 at 4.75rem Fraunces (theme.json max ≥ 4.25rem); eyebrow, lead, primary + text button present.
7. 390px: single column, no vertical text, no absolutely positioned labels over text, ticks show years only, plate top visible within 844px, no horizontal overflow.
8. Home has ≥ 8 image positions (10: P1–P10), no repeats; images ≤ 300 KB, same film-grain style, no text/logos.
9. Blocks in order: hero · story (3 narrative paragraphs) · commissions (count + plate pair + index) · a day on site · fees · parallax plate · the photographer · enquire + plate letter (ink band).
10. Fee table: 6 rows, prices identical to §7, full width at ≥ 782px with nowrap right-aligned prices, stacked < 782px, no reveal.
11. `sp-parallax` on the #plate band (P8, `--sp-par` 10% / 6% mobile) passes `check-parallax.mjs` desktop + mobile; ≥ 3 reveal elements hidden before entry and visible after; nothing left transparent at the bottom; reduced-motion static.
12. Saturated colour in the first screen ≤ 15% (target ≤ 8%) by `check-first-screen.py`.
13. Newsletter slot on the ink band works without plugins (email required + submit + notice); not in first screen; no reveal on it; footer has link only.
14. Header split nav: menu left, caps wordmark centre, Enquire + language right; one menu set; mobile overlay "Menu".
15. ≥ 250 English words (≈ 900) and all numbers (38 / 21 / 9 / 12, fees, hours, address) match brand.md and inner pages.
16. `auto-gates.mjs … en … 1 1` pass=true; `check-editor-fonts.mjs` passes (Fraunces/Karla and Noto Serif TC/JP same in editor and front end).
