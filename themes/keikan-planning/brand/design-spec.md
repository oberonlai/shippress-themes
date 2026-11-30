# Keikan Planning: design spec (stage 1, binding for implementation)

Row b43-5 · type **landing** · archetype single-column-longform · font_direction **sans** · IMAGERY **photo**.
Reference: https://www.nikken.co.jp/en/ (Nikken Sekkei). Screenshots `brand/ref/nikken-first.png`, `nikken-scroll1..4.png`. Tokens: `brand/reference-tokens.md` (cited below as **tok(a)…tok(g)**).
We borrow structure, techniques, colour relationships and the key-visual concept. We never copy the reference's photos, text, logo or full-page layout. All copy and photographs are our own.

Landing rules (rules.landing_track): the home page is one long conversion page with an anchor menu and **one** repeated CTA ("Request a pre-application note"). Newsletter = early-access signup for "The Site Read letter". Privacy, terms and thanks pages are included.

---

## 1. Signature techniques (three; obvious at a glance; never softened)

### T1. Three-cell hairline strip directly under the photograph → our booking bar (Nikken news strip, `ref/nikken-first.png` bottom edge)
- **Reference:** under the 720px hero sits a 3-column strip in the 1224px container. 1px vertical hairlines separate the cells. Each cell shows `date | category caps` on one line, then a headline. White ground, no box, no shadow.
- **Ours (home, hero_footer = booking-bar):** full content width (1224px container, 1440 viewport) directly under the split hero, **96px high** at desktop, white ground, 1px top hairline `#DEDEDE` across the full viewport and 1px vertical hairlines between cells. Three equal cells (408px), padding 28px 32px:
  - `01 | SITE READ` / "We walk the street before we read the file."
  - `02 | THE NOTE` / "14 to 18 pages, delivered in 10 working days."
  - `03 | REQUEST` / **"Request a pre-application note →"**. This cell is the CTA: the whole cell is the link, the arrow is a 40px outline round chevron (1px `#6E6878` border) on the right, and on hover the arrow moves 4px right (0.3s ease-out, tok(g)).
  - Cell grammar is fixed: number in Instrument Sans 12px/500 caps, ls 0.1em, colour `#777777`; then a 1px × 12px vertical divider `rgba(0,0,0,.13)` with 10px margins; then the category caps label 12px/500 ls 0.1em ink; headline below in Public Sans 16px/1.55 ink (tok(b), news titles 15–16px).
- **Never soften:** the strip stays **directly under** the photo (0px gap), the vertical hairlines stay visible (not shortened to dots), and there are always exactly three cells. Not a card, not a coloured bar.

### T2. Caps micro-label with a trailing accent hairline and a dated divider (Nikken TOPICS/NEWS captions, `ref/nikken-scroll2.png`)
- **Reference:** `PRESS RELEASE ——` caps 11–12px, ls 0.1em, followed by a 24px accent hairline; under the title, `NEWS | 2026.10.28` with a 1px vertical divider.
- **Ours:** above **every** H2 and on every note/case/post card: `LABEL` (Instrument Sans 12px/500, uppercase, ls 0.1em, ink `#111111`) + 12px gap + **24px × 1px hairline in sky `#62B0E2`** + optional `|` divider + number or date in `#777777` (e.g. `THE NOTE —— | No. 02`, `CASE NOTE —— | 2025.09`). The label text is editable block markup (paragraph with class `kp-label`); the hairline is a CSS `::after` border (no text content).
- **Never soften:** the hairline stays 24px and coloured; the label stays caps; it appears on every H2 of every page.

### T3. One tall flat-colour feature card beside a hairline-boxed pale grid (Nikken TOPICS, `ref/nikken-scroll2.png`)
- **Reference:** on a `#F5F5F5` band, a **419 × 612** flat accent card (photo on top, white pill chip, white title, date) sits left; to its right a 2-column grid of white cells boxed by 1px hairlines, each with a label + trailing hairline, title, `NEWS | date`, and a small thumbnail right.
- **Ours (home §3 "What the note contains"):** `#F5F5F5` band, 1224px container, gap 40px. Left: a **420 × 610** card filled `#6E6878` (radius 0): top 420 × 260 photo P04 (object-fit cover), below it padding 28px: white pill chip `PRE-APPLICATION NOTE` (12px caps, 4px 12px, r 999, bg `#FFFFFF`, text `#6E6878`), white title 24px/1.45 Instrument Sans 400 "One document that reads your site before anyone draws it.", a 2-sentence white lead (Public Sans 15px/1.7), and `No. 01–04 | 14–18 pages` in white 70%. Right: 2 × 2 grid of white cells (each ~382 × 305), 1px `rgba(0,0,0,.13)` borders shared (collapsed), padding 28px, each cell = T2 label + 18px title + 2-line text + 160 × 107 thumbnail (3:2) bottom-right.
- **Never soften:** card stays the flat `#6E6878` (no gradient, no transparency, no shadow), keeps the tall 0.69:1 proportion and sits **left**; the grid keeps visible hairline boxes on white over the pale band.

### Supporting (not counted as signatures)
- Section title row: H2 left + 40px outline round chevron link right on one baseline (tok(c)).
- Case photo row that bleeds off the right viewport edge with the next card peeking (Nikken EXPERTISE/PROJECTS, tok(e)).
- 64px half-disc "back to top" fixed bottom-right, `#6E6878` at 55% opacity, white chevron; plain `<a href="#top">`, no JS (tok(f)).
- Header hide-on-scroll is **not** built (it needs a scroll listener, which is forbidden). The header is `position: sticky` instead.

### Continuation to inner pages (≥4 required; we do 6)
| Page | T1 strip | T2 labels | T3 card + boxed grid |
|---|---|---|---|
| About the practice | Under the split page header: `FOUNDED | 2014` · `PLANNERS | Six` · `HOURS | Mon–Fri 09:00–17:30` | every H2 | Card = "How we read a site" principle; grid = 4 cells: the four habits (walk first, read history, name the risk, write plainly) |
| The note (sample) | `CONTENTS | Four parts` · `LENGTH | 14–18 pages` · `TURNAROUND | 10 working days` | every H2 + each part `PART —— | No. 0n` | Card = the note cover; grid = the four parts in full (same as home, longer text) |
| Fees & process | `DESK READ | €480` · `NOTE | €1,450` · `REQUEST →` (CTA cell) | every H2 | — (fees table + 4-step hairline row) |
| Field notes (posts page) | — | every post card `CATEGORY —— | date` | Latest post = tall `#6E6878` card left; older posts = boxed white cells right (exact reference TOPICS use) |
| Request a note (contact) | `EMAIL | requests@keikanplanning.example` · `HOURS | Mon–Fri 09:00–17:30` · `ADDRESS | 14 Calder Street` | every H2 | — (form slot) |
| The Site Read letter (newsletter) | `MONTHLY | First Tuesday` · `LENGTH | One street` · `JOIN →` | every H2 | Card = what one letter holds; grid = 4 past letter topics |
| Single post | — | `SITE READS —— | 2025.10.14` above title | — |

---

## 2. Key visual concept

### (1) Reference first screen: concept, story, signature motion
- **Concept / scene:** a white 70px header over a large documentary photograph of colleagues leaning round a white city massing model on a table (other stills: a tablet AR view of a stair, project stills), dimmed under a slate veil `rgba(30,40,50,.35)`. Directly beneath it, the 3-cell news strip.
- **Story:** people reading a place together before anything is built ("experience, integrated"): a quiet, collective act of looking.
- **Signature motion:** slow cycling of stills with pager dots and a pause control; the first photo resolves from a veiled state; header and strip stay still; opacity transitions 0.4s `cubic-bezier(0.165, 0.84, 0.44, 1)`.

### (2) Our transformation (independent town planning, same scene, same image type, same motion idea)
Two planners at a wide table read a site before any drawing is filed: one traces a street frontage on a printed plan with a pencil, the other holds the survey photograph of that street flat on the table. Same documentary photography, same "reading a place together" story, same slow still-cycle with dots and pause. Composition is the binding **split-photo-right** (not full-bleed): headline and lead left, photo right, booking strip at the foot.

### (3) KV checklist (all in the first screen at 1440×900; rows 1, 2, 4, 5 also at 390×844)
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | White 70px header, caps nav, utility links right | White 72px top bar: logo left; anchors SITE READ · THE NOTE · WHO WE ADVISE · FEES · FIELD NOTES (15px caps ls .08em); right: "Request a note" text link + language switcher | top, full width, sticky | none (sticky; hide-on-scroll not built) | — |
| 2 | Colleagues round a white city model on a table | Two planners at a wide table, one tracing a street frontage on a printed plan, the other holding the survey photo flat | right column, x 588→1440 (touches right viewport edge), y 72→804, object-fit cover, focal point 40% 55% | still A → still B cross-fade, 1.0s, each held 7s, loop | **P01** (still A), **P02** (still B) |
| 3 | Slate veil, quiet tone | Pale wisteria-grey cast only at the photo foot: linear-gradient(to top, rgba(110,104,120,.22) 0, transparent 28%); no overlay on faces or hands | bottom 28% of the photo | none | P01/P02 |
| 4 | Caption bottom-left with round chevron "READ DETAILS" | T2 label `PRE-APPLICATION NOTES —— | Since 2014`, H1, 2-sentence lead, round chevron + caps text link "SEE WHAT THE NOTE HOLDS" (→ #note) | left column, x 108→540, vertically centred in the hero | static (no reveal on hero) | — |
| 5 | 3-cell news strip directly under the hero | T1 booking strip: Site read / The note / Request (CTA cell) | full container width under the hero, 96px | arrow +4px on hover, 0.3s ease-out | — |
| 6 | Pager dots + pause bars | 2 dots (8px, active `#62B0E2`, idle `#C9C6CF`) + 2-bar pause toggle (CSS checkbox, `:has(:checked)` pauses `animation-play-state`) | under the photo, right-aligned, 16px above the strip, inside the photo column | active dot follows the cross-fade | — |

The cross-fade is theme CSS (`@keyframes kp-kv` 16s infinite on the second still's opacity), not sp-scroll. Under `prefers-reduced-motion`, `html.sp-no-motion` (`?sp-static`) and in the editor, still A shows statically and the dots show state 1. Both stills are real `<img>` elements with alt text; still B is `aria-hidden` (decorative repeat of the scene).

---

## 3. First screen (Hero composition)

**hero_composition: split-photo-right · hero_text: beside-photo · hero_footer: booking-bar · hero_fingerprint: split-photo-right/beside-photo/booking-bar**

- **split-photo-right:** the hero is a 2-column grid: text column 108→540 (in the 1224 container's left 36%), gap 48px, photo column from x 588 to the **right viewport edge** (852px wide at 1440, bleeding out of the container on the right only). Height = 100svh − 72px header − 96px strip (732px at 900 tall), min 560px, max 820px. Photo radius 0. No photo on the left; the left ground is white `#FFFFFF`.
- **beside-photo:** all hero text sits in the left column on white, **never on the photo**. Order: T2 label → H1 (4.5rem/1.08, Instrument Sans 400, ink, max 11ch per line, 3 lines: "Read the site / before the / drawing is filed.") → lead (Public Sans 19px/1.7, `#3A3A3A`, max 30em, 2 sentences) → chevron text link. Vertically centred.
- **booking-bar:** the T1 strip (section 1) is the hero footer, attached at 0px under the hero across the full viewport (hairline top), content in the 1224 container. It holds the page's single CTA ("Request a pre-application note"), linking to `/request/`.
- Forbidden in the first screen: full-bleed photo with overlaid title, tables, forms, search fields, saturated fills. The first screen holds no form (the newsletter form lives in the footer and on the newsletter page only).
- Saturated share of the first screen: **≤ 8%** (hard ceiling 15% per scripts/check-first-screen.py; row note caps it at 30%). The photos are slightly desaturated; only the sky dot and label hairline are saturated.

**390 × 844:** header 60px (logo + "Menu" button) → text block (label, H1 2.5rem/1.12, lead 17px, link) with 24px side padding → photo 4:3 full width (390 × 293), dots/pause under it, right-aligned → booking strip as **3 stacked rows** (each full width, 1px top hairline, no vertical hairlines, row 3 = CTA). No vertical text, no absolutely positioned label over text or photo.

---

## 4. Home page (en ≥ 450 words; ≥ 3 narrative paragraphs of ≥ 20 words; anchor menu targets in brackets)

| # | Block | Use | Layout | Photos | Copy weight |
|---|---|---|---|---|---|
| 0 | Header (sticky top bar) | Anchor menu + request link | white 72px, 1px bottom hairline | — | menu labels |
| 1 | Hero split + booking strip (T1) | KV + single CTA | section 3 | **P01, P02** | label, H1, 2-sentence lead, 3 strip cells |
| 2 | Practice intro [#site-read] | Who we are, why read before drawing | **single narrow column 720px centred**, T2 label `SITE READ —— | Since 2014`, H2 "WE READ THE STREET FIRST", 2 narrative paragraphs (≥ 60 words each), then a 720 × 480 (3:2) photo inside the column with a 13px caption `#777777` below | **P03** | 2 paragraphs ≈ 140 words |
| 3 | What the note contains [#note] (T3) | Product explained | `#F5F5F5` band, T2 label + H2 row with round chevron "THE FULL NOTE" right; T3 card left (P04) + 2×2 boxed grid with thumbnails | **P04, P06, P07, P08, P09** | card lead + 4 × (title + 2 lines) ≈ 120 words |
| 4 | Parallax street band (`sp-parallax`) | Breathing pause; the street we read | full viewport width, 560px tall, photo layer moves; white caption box 420px wide bottom-left at container edge (y −48px from band foot), holding T2 label `ON SITE —— | 90 minutes` + one sentence + round chevron "HOW A REQUEST RUNS" (→ #process) | **P05** | 1 sentence |
| 5 | Who we advise [#who] | Audience | single 720px column; H2 "WHO WE ADVISE"; 4 hairline rows (1px top border each, padding 24px 0): row = T2-style caps label left 180px + paragraph right (homeowners · small developers · architects without an in-house planner · residents' and community groups) | — | 4 × 35 words; 3rd narrative paragraph above rows (≥ 40 words) |
| 6 | Three site stories [#stories] | Proof without claims | H2 row "THREE SITES, READ" + round chevron "ALL FIELD NOTES" right; horizontal scroll-snap row in the container that **bleeds off the right viewport edge**: 3 cards 560 × 373 (3:2) photo + `CASE NOTE —— | 2025.09` + 20px title + 2-line summary; gap 20px; the 3rd card peeks; no reveal on children (reveal on the row) | **P11, P12, P13** | 3 × 40 words |
| 7 | How a request runs [#process] | Process + people | single 720px column: H2, then a **4-cell horizontal hairline strip** (T1 grammar: `01 | REQUEST`, `02 | SITE WALK`, `03 | DESK READ`, `04 | NOTE & CALL`; desktop 4 equal cells across 1224, mobile stacked rows); below, column photo 720 × 480 P14 + paragraph naming the two lead planners (Ines Varga, Daniel Okafor) | **P14** | 4 × 20 words + 60-word paragraph |
| 8 | Fees [#fees] | Price list | `#F5F5F5` band; H2 + fees table full container width (5 rows, section 7) on white; footnote "Prices exclude VAT. One site per request." Repeated CTA button below (filled `#6E6878`, white text, r 0, 16px 32px) "Request a pre-application note" | — | table + 1 line |
| 9 | Field notes [#field-notes] | Latest 3 posts | Query loop: T3 mini version (latest post as `#6E6878` text card, 2 boxed white cells), T2 meta `SITE READS —— | date` | featured images not shown on home (avoid repeating P11–P13) | titles + excerpts |
| 10 | Request band | Final repeated CTA | white, 720 column, H2 "SEND US THE ADDRESS", 1 sentence, same CTA button + email line | — | 30 words |
| 11 | Footer | Address, hours, letter signup | `#6E6878` ground, white text; 3 columns: address & hours · pages · "The Site Read letter" with **newsletter form slot** (dark-ground tokens); bottom row privacy · terms · ©; back-to-top half disc | — | short |

Home image positions: P01, P02, P03, P04, P05, P06, P07, P08, P09, P11, P12, P13, P14 = **13** (≥ 8). No photo repeats on the page.

### Comparison with recent themes (home block order must not resemble)
| Theme | Order | Why ours differs |
|---|---|---|
| Kuren College | header over photo > hero KV with wedge > week sheet > sticky-media narrative > figures > three outline cards > parallax yard band > people rows > fees table > posts > entry band > newsletter > footer | Ours: white header **above** a split hero (no header over photo, no wedge); no sticky-media, no figures band, no outline cards; a T3 flat card + boxed grid, a bleeding case row, a 4-cell process strip; newsletter only in the footer |
| Shikai Eye Clinic | strip + bar > triptych hero > problem > what we see > morning > parallax band > who > case notes > fees > field notes > sheet curve > footer | No triptych, no strip above the hero (ours is the hero's footer), no sheet-curve closer; parallax comes 4th directly after the note card |
| Tejun Check | header slab > split hero on solid panel + stats > arc seam > checks sheet > 3 prose cards > parallax floor band > roles tabs > terms sheet > notes > FAQ > giant arc CTA > footer | Our split photo sits on white (no solid panel, no stats); no arc/sheet shapes, no tabs, no FAQ, no giant CTA; closer is a plain 720 column |
| Keisan Actuaries | hero with frosted card shelf on photo > services > plum wedge band > aurora CTA > footer | No frosted cards, no wedge, no gradient panel; ours is a long single-column page with 11 blocks |

---

## 5. Inner pages (10 pages incl. home; landing track)

| Page (slug) | Template / screens key | Points |
|---|---|---|
| Home (`/`) | front-page · `home` | section 4 |
| About the practice (`/about/`) | page · `about` | Split page header (text left, P10 right, 3:2, 480px tall) + T1 strip; 720 column history (founded 2014 at 14 Calder Street, Westmere; why independent; ≥ 250 words); T3 card + 4 habits grid; **six people** as hairline text rows (name, role, one line; no photo grid); office hours |
| The pre-application note (`/pre-application-note/`) | page | Split header with P17 + T1 strip; the four parts each as a 720 column section with `PART —— | No. 0n` label; T3 card + grid; "What the note does not do" (no guarantee of permission; not legal advice); CTA |
| Fees & process (`/fees/`) | page | Split header with P07 + T1 strip (CTA cell); fees table (section 7, identical numbers); 4-step hairline row with timings; cancellation and revision terms in prose |
| Field notes (`/field-notes/`) | posts page (empty, role `posts`) · `news` | Archive: T3 layout (latest post tall card left, others boxed cells right); pagination with small caps |
| Single post | single · `article` | T2 meta label, H1 3rem, 720 column, featured image 3:2; 3 demo posts (category **Site reads**; tags *frontage*, *conservation area*, *change of use*): "Reading a corner plot" (P11), "A rear extension in a conservation area" (P12), "Workshops in an old warehouse" (P13) |
| Category / Tag | archive / tag · `category`, `tag` | T2 label header + boxed grid |
| Request a note (`/request/`) | page-request · `contact` | Split header P15 + T1 strip (email/hours/address); what to send (address, what you want to build, any previous decisions); **contact form slot** (section 12); office details |
| The Site Read letter (`/newsletter/`) | page-newsletter · `newsletter` | Split header P16; T1 strip; early-access copy; **newsletter form slot**; T3 card + 4 past topics grid |
| Privacy (`/privacy/`), Terms (`/terms/`) | page | 720 column legal text, T2 labels, no reveal |
| Thanks (`/thanks/`) | page | 720 column, "We have your request. Ines or Daniel will reply within 2 working days."; link home |

---

## 6. Colour (tok(a) relationship; ±5% lightness at most)
| Role | Hex | Share (site / first screen) | Source |
|---|---|---|---|
| Ink (text, H1/H2, nav) | **#111111** | 6% / 2% | tok(a) ink #111111 |
| Base | **#FFFFFF** | 55% / 35% | tok(a) header/base |
| Pale ground (bands §3, §8, inner header strips) | **#F5F5F5** | 22% / 0% | tok(a) --color-bg-base |
| Sub text, numbers, captions | **#777777** (on white 4.5:1) | 2% | tok(a) sub text |
| Hairline | **rgba(0,0,0,.13)** ≈ #DEDEDE; light divider rgba(0,0,0,.08) | — | tok(a)/(d) |
| Flat card / footer / CTA button / chips text | **#6E6878** (fujinezu, wisteria grey) | 8% / 0% | **replaces** reference sky on text-bearing fills: design-plan palette family *purple*; white on #62B0E2 is 2.3:1 (fails AA), white on #6E6878 is 5.4:1; also keeps us away from Kuren slate-blue #5B7C99 and Keisan plum #62586A (ours is greyer and lighter) |
| Accent (decorative only: label hairlines, active dot, focus ring offset, chevron hover fill) | **#62B0E2** (reference sky, unchanged) | ≤ 1% / ≤ 0.5% | tok(a) accent |
| Idle dot / disabled | #C9C6CF | — | derived |
Photos: slightly desaturated cool grey with soft wisteria shadows (STYLE). No beige/cream anywhere.
First-screen saturated share ≤ 8% (measured target ~2–4%).

## 7. Type (font_direction **sans**; all via theme.json `fontFamilies` + `fontFace`, same in editor and front)
- **Display / UI:** Instrument Sans (400, 500; woff2 latin) → stack `"Instrument Sans", "Noto Sans TC", "Noto Sans JP", system-ui, sans-serif` (lang-specific below). Replaces Futura PT (tok(b)): geometric-leaning, same light, open feel.
- **Body:** Public Sans (400, 500, italic 400) → `"Public Sans", system-ui, sans-serif`. Replaces Minion (serif) because the row's direction is sans.
- **zh-TW** (`:root:lang(zh*)`): display `"Instrument Sans", "Noto Sans TC", sans-serif` (bundled Noto Sans TC subset, 400/500, gothic sans); body `"Public Sans", "PingFang TC", "Microsoft JhengHei", sans-serif` (system gothic sans only: the repo gate forbids the bundled zh family and any Japanese font in the body stack).
- **ja** (`:root:lang(ja)`): display `"Instrument Sans", "Noto Sans JP", sans-serif` (bundled subset, gothic sans); body `"Public Sans", "Hiragino Sans", "Yu Gothic", "Meiryo", sans-serif`.
- No Mincho / Noto Serif anywhere. zh/ja subsets loaded through theme.json fontFace (Hokuto/Hada subset method); copy shared/inc/editor-lang.php to inc/ and require it, because style.css uses `:lang(`.
- Sizes (desktop; fluid clamp down to mobile):
| Token | Size / line-height / weight / tracking | Source |
|---|---|---|
| H1 hero (`xx-large`) | **4.5rem** (72px) / 1.08 / 400 / −0.005em, sentence case | largest ≥ 4.25rem rule; tok(b) light weight |
| H1 inner pages | 3.5rem / 1.12 / 400 | — |
| H2 (`x-large`) | 3rem (48px) / 1.2 / 400 / **0.04em, uppercase** | tok(b) H2 48/57.6, ls 1.92px |
| H3 card title | 1.5rem / 1.45 / 400 | tok(b) feature title |
| Cell headline | 1rem (16px) / 1.55 / 400 | tok(b) 15–16/25 |
| Body | 1.0625rem (17px) / 1.75 / 400 | — |
| Lead | 1.1875rem (19px) / 1.7 | — |
| Label (T2) | 0.75rem (12px) / 1.4 / 500 / 0.1em uppercase | tok(b) |
| Nav | 0.9375rem (15px) / 1 / 500 / 0.08em uppercase | tok(b) nav 16–18 caps (slightly smaller for 5 anchors) |
- zh/ja: headings ≈ 0.75× the Latin sizes, letter-spacing 0.04em, no uppercase effect; body line-height 1.85. de/fr: `hyphens: auto` on body and H2.

## 8. Fixed numbers (identical on home, inner pages and all five languages)
- **Name:** Keikan Planning · independent town planning consultancy · founded **2014** · **14 Calder Street, Westmere** (fictional) · email requests@keikanplanning.example · phone +00 20 7946 0142 (fictional format).
- **Hours:** Mon–Fri 09:00–17:30; closed weekends and public holidays. Site walks Tue–Thu.
- **People (6):** Ines Varga (founding planner), Daniel Okafor (planner, heritage), Mira Lindqvist (planner, housing), Samuel Ortega (urban design), Priya Raman (policy researcher), Hana Kowal (office and scheduling).
- **Turnaround:** site walk within **5 working days** of request; walk lasts **90 minutes**; note delivered **10 working days** after the walk; note length **14–18 pages**; follow-up call **45 minutes**; reply to requests within **2 working days**.
- **Process (4):** 01 Request → 02 Site walk → 03 Desk read → 04 Note & call.
- **Note contents (4):** Site & context · Policy reading · Constraints & risks · Options & next steps.
- **Fees (5, EUR, excl. VAT):**
| Service | Price |
|---|---|
| Desk read (no site walk, 4-page memo) | €480 |
| Pre-application note (walk + 14–18 page note + 45-min call) | €1,450 |
| Note with attendance at the council pre-application meeting | €2,100 |
| Conservation area or listed-building add-on | €380 |
| Revision after the council's written response | €290 |
- **Stories (3):** Corner shop to two flats, Ferris Lane · Rear extension in a conservation area, Orchard Terrace · Warehouse to workshop studios, Dock Road. Stories describe what the note said and what the client chose; never claim approval or success rates.
- **Letter:** The Site Read letter, monthly, first Tuesday, one street per issue.
- No guarantees, no awards, no real media, people or brands.

## 9. Responsive rules
- **390px first screen:** no vertical text, no absolutely positioned label over text or photo; text block first, photo second, strip as stacked rows (section 3). H1 2.5rem, no overflow.
- **Fees table at ≥ 782px:** full container width (1224px at 1440; 100% at 800), 2 columns: service (left, wraps) and price (`white-space: nowrap; text-align: right; min-width: 8ch`), never clipped; table `width:100%; table-layout:auto`; no horizontal scroll at 800 or 1280.
- **Any table < 782px:** stacked: each row a block with 1px top hairline, service on line 1, price on line 2 right-aligned bold; `thead` visually hidden.
- T3 at < 960px: card full width (height auto, photo 16:9) then grid 1 column. Case row: 85vw cards, scroll-snap, no horizontal page overflow (row scrolls within itself). 4-cell process strip stacks below 782px. Parallax band 380px tall on mobile.
- Sticky header 60px on mobile with a "Menu" overlay (one menu only).

## 10. Scroll effects (sp-scroll; from stage-a candidates; hero gets **no** reveal)
| Effect | sp-* class | Where | Reference source | Trigger / time / easing |
|---|---|---|---|---|
| Fade-up of section content | `sp-reveal sp-reveal--up` with `--sp-dur: .4s; --sp-ease: cubic-bezier(0.165,0.84,0.44,1); --sp-dist: 16px` | §2 paragraphs + photo, §5 rows, §7 strip, §10 band (not hero, not fees table, not forms, not legal pages) | Nikken opacity/visibility transitions 0.4s cubic-bezier(0.165,0.84,0.44,1) (tok(g)) | IntersectionObserver enter; 0.4s |
| Stagger of boxed cells | parent `sp-stagger`, each cell `sp-reveal sp-reveal--up` | §3 T3 grid (card first, 4 cells after), §9 field-notes cells, inner T3 grids | Nikken TOPICS cells appearing in sequence | 0.12s steps |
| Parallax | `sp-parallax` | §4 street band | see section 11 | scroll-driven |
Case row (§6): reveal on the **row container** only (horizontal scroller). If the sp CSS has no `--sp-ease` variable, keep its default easing and set only `--sp-dur`/`--sp-dist`.

## 11. Parallax (required)
- **Block:** home §4 "street band" (full width Group, class `sp-parallax`, `--sp-par: 10%` desktop; `@media (max-width:781px) { --sp-par: 6% }` on mobile, kept active).
- **Background:** `figure > img` P05 (2000 × 860 street frontage), object-fit cover, height 100%.
- **Foreground:** the white caption box (T2 label + sentence + chevron) is a sibling Group, positioned in normal flow overlapping the band foot via negative margin, **not** inside the moving layer.
- **Reference analogue:** Nikken has no parallax; its motion is the slow still that resolves from a veil and slides past. We translate that slow drift of a photograph past a fixed caption into the parallax band. Reduced-motion, `?sp-static` and editor: no movement. Verified by check-parallax.mjs (≥ 6px shift).
- Optional second (inner): About page header photo P10 with `sp-parallax`, `--sp-par: 6%`.

## 12. Forms (contract v1; `steps/form-contract-v1` exists)
- Copy `pipeline/assets/forms/shippress-forms.php` → `inc/`, CSS + editor JS → `assets/` unchanged; require in functions.php.
- **Request a note (`/request/`, contact kind):** pattern `request-form.php` calls `shippress_form_slot(['kind'=>'contact','fallback'=>…])` in the 720 column after "What to send". Fallback = existing literal mailto button "Email your request" → `mailto:requests@keikanplanning.example?subject=…` (subject from `_t('forms_mail_subject_request')`); never links to `/contact/`. Suggested CF7 fields for site owners (documented in readme, not created): name, email, site address, what you want to build (textarea), project type (select: home extension / new homes / change of use / other), "I understand this is advice, not a decision" checkbox, submit.
- **Newsletter (`/newsletter/` page AND footer):** `shippress_form_slot(['kind'=>'newsletter','email'=>'requests@keikanplanning.example','label'=>_t('forms_email'),'submit'=>_t('forms_subscribe'),'notice'=>_t('forms_mail_notice'),'subject'=>_t('forms_mail_subject')])`. Without plugins: required email field + submit, native mailto POST, notice "Opens your email app. Send the request to join; you are not on the list yet." MailPoet / MC4WP first; CF7/WPForms only by explicit newsletter form id.
- Not in the first screen; **no sp-reveal** on any form or its parent group.
- **Tokens (light ground):** `--sp-form-accent: #6E6878; --sp-form-on-accent: #FFFFFF; --sp-form-radius: 0; --sp-form-focus: #111111` (2px outline, 2px offset, plus #62B0E2 inner 1px); surface #FFFFFF; border rgba(0,0,0,.13) → #6E6878 on hover; labels 12px caps 500 ls .1em.
- **Dark ground (footer #6E6878):** `--sp-form-surface: #FFFFFF; --sp-form-text: #111111; --sp-form-accent: #FFFFFF; --sp-form-on-accent: #111111; --sp-form-focus: #FFFFFF`; labels and notices inherit white.
- Error: text + 1px border `#A23B3B` (light) / `#FFD5D5` text on dark; success `#2F6B4F` (light) / `#D8F0E3` on dark; messages in Public Sans 14px.
- **i18n (five languages, semantic keys in inc/i18n/en.php, `L10N_SEMANTIC=1`):** `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `forms_mail_subject_request`, `contact_email` (button), `forms_join_title`, `forms_join_lead`; localised, not literal, in en, zh-TW, ja, fr, de.

## 13. Images (17, Grok, one at a time; read each one; ≤ 300 KB, ≤ 2000px, no cut-outs)
**STYLE:** `High-key documentary photograph, natural north window light, quiet and slightly desaturated cool-grey palette with soft wisteria-grey shadows, white and pale grey surfaces, matte paper plans and survey prints, 35mm lens at eye level, gentle depth of field, unposed working moment, nobody looking at the camera, modern international setting, diverse people, no readable text, no numbers, no logos, no brands, no Japanese elements.`
Imagery row: **photo** (reference is photographic; its one flat illustration card is not imitated).

| ID | Subject / composition | Ratio / px | Used on | Home |
|---|---|---|---|---|
| P01 | Two planners at a wide white table seen from a slight high angle; one (woman, 40s) traces a street frontage on a large printed plan with a pencil, the other (man, 30s) holds a survey photograph flat beside it with both hands; plan fills lower half; window light from left | 4:3 · 1600×1200 | Home hero still A | ✔ |
| P02 | Closer view of the same scene: hands holding the survey photograph flat next to the plan, pencil line along the frontage, ruler | 4:3 · 1600×1200 | Home hero still B | ✔ |
| P03 | Planner on a pavement looking up at a row of three-storey terraced fronts, notebook in hand, soft morning light | 3:2 · 1600×1067 | Home §2 | ✔ |
| P04 | Bound printed note open on a table (diagrams, blank-looking pages) beside a folded site plan and a pencil | 3:2 · 1200×800 (cropped 420×260 in card) | Home §3 card | ✔ |
| P05 | Wide quiet mixed-use street: corner shop, three-storey buildings, street trees, overcast soft light, no signage text | 21:9 · 2000×860 | Home §4 parallax | ✔ |
| P06 | Measuring tape on a pavement kerb at a building line, planner's hand | 3:2 · 800×533 | Home §3 cell 1 | ✔ |
| P07 | Zoning map print with translucent pale overlays under a steel ruler, no text | 3:2 · 1200×800 | Home §3 cell 2; Fees header | ✔ |
| P08 | Planner photographing a rear lane wall with a compact camera | 3:2 · 800×533 | Home §3 cell 3 | ✔ |
| P09 | Tracing paper with three pencil massing sketches over a plan | 3:2 · 800×533 | Home §3 cell 4 | ✔ |
| P10 | Practice studio: long table, plans pinned on a wall, two planners working, large window | 3:2 · 1600×1067 | About header | |
| P11 | Corner shop at a street junction with flats above, quiet morning | 3:2 · 1600×1067 | Home §6 case 1; post 1 | ✔ |
| P12 | Rear garden extension in a terrace of older brick houses, from the garden | 3:2 · 1600×1067 | Home §6 case 2; post 2 | ✔ |
| P13 | Brick warehouse with roller doors, planner measuring the facade | 3:2 · 1600×1067 | Home §6 case 3; post 3 | ✔ |
| P14 | Two planners and a client at a table, seen over the client's shoulder, client's hand on the plan | 3:2 · 1600×1067 | Home §7 | ✔ |
| P15 | Pale desk with a folded plan, an envelope, pencil and a phone face down | 3:2 · 1600×1067 | Request header | |
| P16 | Stack of folded plan sheets tied with string, top-down on a pale table | 3:2 · 1600×1067 | Newsletter header | |
| P17 | Planners leaning round a white massing model of a street block on a table (reference scene, our own) | 3:2 · 1600×1067 | The note header | |

## 14. Similarity to reference (target 80%)
| Dimension | Reference value (token) | This theme |
|---|---|---|
| Ink / base / pale | #111111 / #FFFFFF / #F5F5F5 (a) | identical |
| Sub text / hairline | #777777 / rgba(0,0,0,.13) (a) | identical |
| Accent | #62B0E2 on dots, hairlines, feature card (a) | #62B0E2 on dots/hairlines; feature card and CTA fills #6E6878 (contrast + plan palette) |
| First-screen saturation | 0.2% (a) | ≤ 8% (target 2–4%) |
| Header | white 70px, caps nav 16–18 ls .08em (c)(b) | white 72px, caps nav 15px ls .08em |
| H2 | 48/57.6, weight 400, ls 0.04em caps (b) | 48/57.6, 400, 0.04em caps |
| Labels | 11–12px caps ls .1em + 24px accent hairline (b)(f) | 12px caps ls .1em + 24px #62B0E2 hairline |
| Container / padding | 1224px; sections ~110px (c) | 1224px; sections 112px desktop, 72px mobile |
| Strip | 3 cols ~408px, vertical hairlines, 28px padding (c) | 3 × 408px, hairlines, 28px 32px |
| Radius / shadow | 0 photos and cards; pills r999 chips; no shadow (d) | same |
| Round chevrons | 40px outline circle (d) | 40px outline circle, 1px #6E6878 |
| Feature card | 419×612 flat accent, pill chip (f) | 420×610 flat #6E6878, white pill |
| Photos | documentary, desaturated slate, 3:2 cases, bleed rows, 4px/20px gaps (e) | documentary, desaturated cool grey, 3:2 cases, right-bleed row, 20px gap |
| Hero | full-bleed 1440×720 stills, veil, dots + pause (e)(g) | **split** (binding), 852×732 photo right, foot veil, dots + pause |
| Motion | 0.4s cubic-bezier(.165,.84,.44,1); hover .2s; transforms .3s ease-out (g) | reveal .4s same curve; hover .2s; chevron .3s ease-out; parallax added |
| Back to top | 64px half disc, accent 55% (f) | 64px half disc, #6E6878 55% |

## 15. Home acceptance checklist (stage 1 review)
- [ ] First screen 1440×900: white header; split hero with text left on white, photo P01 right touching the viewport edge; T1 strip with 3 hairline cells at 0px under the photo; CTA in cell 3; dots + pause under photo. Not full-bleed, no text on the photo.
- [ ] All 6 KV checklist rows visible; cross-fade P01→P02 works with `?sp-motion`, static with `?sp-static`.
- [ ] H1 4.5rem Instrument Sans; H2s 48px caps ls .04em; every H2 has a T2 label with a 24px sky hairline.
- [ ] T3 card #6E6878 420×610 left + 2×2 boxed white grid with thumbnails on #F5F5F5.
- [ ] Parallax band P05 moves (check-parallax ≥ 6px desktop and mobile; 0 with reduced motion).
- [ ] 13 home images, none repeated; ≥ 450 en words, ≥ 3 narrative paragraphs.
- [ ] Fees table 5 rows, prices exactly as section 8, nowrap right-aligned, full width at 800 and 1280; stacked at 390.
- [ ] Only one CTA wording, repeated (strip, fees, request band); one top menu; anchors work.
- [ ] Footer newsletter slot shows email + submit + mailto notice on the dark ground; no reveal on forms; no form in first screen.
- [ ] 390px: no horizontal overflow, no vertical/absolute labels, strip stacked.
- [ ] First-screen saturated share ≤ 8%; no beige/cream; no high-chroma fills.
- [ ] auto-gates `1 1` pass; pattern_source.py passes.
