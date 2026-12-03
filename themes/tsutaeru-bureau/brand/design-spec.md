# Tsutaeru Bureau: design spec (stage 1 spec, binding for implementation)

Row b47-3 · type **landing** (rules.landing_track: home is one long conversion page with an anchor menu and one repeated CTA) · archetype **sticky-media** · nav **split** · hero **product-grid / beside-photo / timeline** · page_structure **landing-longform** · palette **vivid** (plan vermilion (shu), reference red, ink on stone) · font_direction **sans** (Manrope / Public Sans + Noto Sans TC / JP, sans CJK) · **Imagery: photo** (stage-a `IMAGERY: photo`; high-key bright documentary photographs, one STYLE string in §6).
Main reference: **PLAN-B** (https://www.plan-b.co.jp/). No secondary. Tokens: `brand/reference-tokens.md`, cited below as RT(a)…RT(g). Screens: `brand/ref/planb-first.png`, `scroll-planb-900.png`, `scroll-planb-1800.png`, `scroll-planb-2700.png`.

How the implementer should picture it: **PLAN-B's grey-white-black marketing site with one hard red, rebuilt for a studio that writes for factories.** Square corners everywhere, no shadows, a cool stone ground that shows between white panels in 20 px gutters, black bands that open each section, and solid red bars that say "+ SOMETHING" in caps. Keep these reference features, plainly visible:
- the **white service cards on a stone ground** with a photo flush on top and a **full-width solid red bar with "+" and a caps label** inset at the card foot (T1);
- the **three-line, widely tracked, heavy caps question** with a **short 50 × 3 rule**, a one-line tagline and a **solid rectangular "+" button** (T2), here set on a vermilion panel beside a grid of photographs;
- the **fixed-height white log panel**: red date chips, grey dates, 1 px rows and an **outlined pill scrollbar** at the right (T3);
- the **full-bleed black section opener**: caps title, 30 × 2 white rule, small sub-label (T4);
- the **mixed tile wall**: 690 × 320 photo tiles dimmed to about 55 % with a caps title and a red "+" button at the left, one flat ink tile, and an empty stone cell left open at the end (part of T1's wall logic).

The first screen follows the plan literally: **product-grid / beside-photo / timeline** (§3). It is not a full-bleed photograph with text on it. All photographs, copy, names and the wordmark are our own. Nothing is taken from PLAN-B: no images, text, logo or illustrations.

---

## 0. Fixed brand facts (identical on every page and in every locale; brand.md is written from this list)

- **Name**: Tsutaeru Bureau. "Tsutaeru" is the Japanese verb for "to get something across"; explain it once, in English, on Studio. Wordmark: a 26 × 26 vermilion square (`#D21C22`) with a white horizontal bar 14 × 3 centred in it (inline SVG, our own mark), then "TSUTAERU BUREAU" in Manrope 800, 1.0625rem, ls .08em, ink. Latin in every locale.
- **What it is**: a content studio for industrial manufacturers. It writes and designs the material that explains machines, parts and coatings to the people who buy them: printed campaign boards for trade fairs, product landing pages and two-page spec-to-story sheets. One brief, one product line, ninety days.
- **Founded 2016** by Mara Lindqvist (a trade-press editor) and Tobias Wren (a technical writer from a pump maker) in a rented corner of a machine shop.
- **Place**: Unit 4, Gauge Works, 21 Millrace Road, **Kellbridge** (fictional, internationally neutral town). Ground floor of a converted gauge factory. 8 minutes on foot from Kellbridge station; four visitor parking spaces in the yard.
- **Email**: `brief@tsutaeru-bureau.example` (briefs, contact form fallback) and `letter@tsutaeru-bureau.example` (Brief Letter newsletter fallback). Phone: +00 120 4400 210 (fictional format).
- **Hours** (same on Home §fees note, footer, Studio, Send a brief, Thanks):
  | When | What |
  |---|---|
  | **Mon–Fri 08:30–17:30** | Studio open; briefs answered |
  | **Tue and Thu 10:00–12:00** | Brief calls (30 minutes, book by email) |
  | Sat, Sun, public holidays | Closed |
  | **24 Dec – 1 Jan** | Studio closed |
  - Every brief gets a reply **within one working day**.
- **People (7)** (same names, roles and order everywhere; Studio page lists all 7, home §6 names them in one line):
  | # | Name | Role | One line |
  |---|---|---|---|
  | 1 | **Mara Lindqvist** | Founder, editorial director | Reads every draft aloud before it goes to the client. |
  | 2 | **Tobias Wren** | Co-founder, lead writer | Spent nine years writing manuals for dosing pumps. |
  | 3 | **Aiko Brandt** | Design lead, campaign boards | Designs boards to be read from four metres away. |
  | 4 | **Samuel Okafor** | Web lead, landing pages | Builds the pages on the client's own site. |
  | 5 | **Priya Natarajan** | Research and interviews | Runs the bench and floor interviews. |
  | 6 | **Lucas Ferreira** | Photographer | Shoots parts on the bench and people on the floor. |
  | 7 | **Hannah Kovač** | Producer | Runs the ninety-day calendar and the printer. |
- **Services (3, the T1 cards, same order everywhere)**: 1 **Campaign boards** (printed boards and trade-fair walls) · 2 **Landing pages** (one product, written, designed, built) · 3 **Spec-to-story sheets** (two pages that turn a datasheet into a reason to call).
- **The ninety-day brief (5 marks, same everywhere: hero foot, home §3, Ninety days page, Thanks)**:
  | Day | Name | What happens | Who |
  |---|---|---|---|
  | **0** | Brief workshop | Half a day at your plant: the part, the bench, the people who sell it | Mara, Priya |
  | **14** | Storyline signed | One page: who buys it, what they doubt, the one sentence | Tobias, Mara |
  | **30** | Boards printed | Six boards and the trade-fair wall, proofed on paper | Aiko, Hannah |
  | **60** | Landing page live | The page, its photographs and the sheets, on your site | Samuel, Lucas |
  | **90** | Review | What sales used, what they skipped, what to write next | Mara, Hannah |
- **Fees (8 items, EUR, excl. VAT; same numbers everywhere; home shows items 1–6, Fees page shows 1–8)**:
  | # | Item | Includes | Price |
  |---|---|---|---|
  | 1 | Brief workshop | Half a day on site, two people, written notes within 3 days | **€1,200** |
  | 2 | Spec-to-story sheet | One product, two pages, written and designed, print-ready | **€2,400** |
  | 3 | Product photography day | Bench and floor, 25 edited photographs | **€2,900** |
  | 4 | Campaign board set | Six printed boards plus the trade-fair wall file | **€6,800** |
  | 5 | Landing page | One product, written, designed and built on your site | **€8,500** |
  | 6 | Ninety-day campaign | Items 1–5 for one product line, in ninety days | **€19,500** |
  | 7 | Extra language | One landing page in one more language | **€900** per language |
  | 8 | Extra printed board | Same design system, printed and delivered | **€650** per board |
- **Cases (4, fictional clients, same order everywhere; ids `#case-1`…`#case-4` on Work)**:
  | # | Client (fictional) | Product | What we made | Time |
  |---|---|---|---|---|
  | 1 | **Halvard Pumps** | Dosing pumps for water plants | Ninety-day campaign: 6 boards, landing page, 3 sheets | 90 days, 2025 |
  | 2 | **Brennick Bearings** | Slewing bearings for cranes | 8 spec-to-story sheets, one photography day | 6 weeks, 2025 |
  | 3 | **Vossberg Valve Works** | Ball valves for process plants | Board set and trade-fair wall, photography day | 5 weeks, 2026 |
  | 4 | **Ternway Coatings** | Anti-corrosion coatings | Landing page in three languages | 8 weeks, 2026 |
  - No result percentages, awards or guarantees. Each case ends with one fictional quote from a named client contact (e.g. "Our sales engineers open every call with the page now." Ilse Marten, Halvard Pumps).
- **Brief log (6 entries, home T3 panel; the same 6 on Thanks; Notes shows the 3 posts)**:
  | Chip | Date | Title | Link |
  |---|---|---|---|
  | BOARDS | 2026-11-24 | Six boards for Vossberg are at the printer | /work/#case-3 |
  | PAGE LIVE | 2026-11-12 | Ternway's coating page is live in three languages | /work/#case-4 |
  | NOTE | 2026-10-30 | Why we start every brief at the bench | post 1 |
  | NOTE | 2026-10-09 | Writing a pump curve so a buyer can read it | post 2 |
  | WORKSHOP | 2026-09-22 | A half day at Brennick: fourteen questions | /work/#case-2 |
  | NOTE | 2026-09-03 | The ninety-day brief, on one page | post 3 |
- **Posts (3)**: the three NOTE entries. Categories **Method** (posts 1, 3) and **Craft** (post 2). Tags `interviews`, `landing-pages`, `trade-fairs`, `datasheets` (each post 2 tags).
- **Voice**: plain, specific, short sentences, workshop words (bench, part, tolerance, drawing). Never hype. No "revolutionary", no promised results.
- **A day at the studio** (brand.md must contain the word "day"/"daily routine"): 08:30 the printer proofs come in; 09:00 the daily read-aloud of yesterday's drafts; mornings on the floor or the bench with a client; afternoons writing; 17:00 Hannah updates the ninety-day calendars.
- **Single CTA everywhere**: "**+ Send a brief**" → `/send-a-brief/` (contact). Same label in header, hero, §2 cards' last link, fees, CTA band, footer.

---

## 1. Signature techniques (three, obvious at a glance; do not soften)

### T1: Stone tile wall of white cards with a solid red "+" bar (PLAN-B "SERVICE" cards and the mixed tile wall, https://www.plan-b.co.jp/; RT(a), RT(c), RT(d), RT(e), RT(f); `ref/scroll-planb-900.png`, `ref/scroll-planb-1800.png`)
- **Reference**: on a `#EEE` ground with 20 px gutters, three equal white cards (453 wide at 1440): photo 1.39:1 flush on top, card title 18/32, 12/18 text, then a **full-width solid red bar** (inset 20, 45 high) with a white "+" and an uppercase Latin label. Hover: bar lighter red, photo scales 1.05 (0.6 s). Below, a **tile wall**: 690 × 320 photo tiles dimmed to ~55 % with a caps title and a red "+" button at the left 20 %, one flat grey tile, an empty cell at the end.
- **Ours, home §2 (#service)**: exactly three cards on `#E9E8E6`, container 1400 at 1440 (20 px page gutter), gap 20: Campaign boards (H04) · Landing pages (H05) · Spec-to-story sheets (H06). Card = white, radius 0, no shadow. Photo 453 × 326 flush; text padding 40 20 0; title Manrope 600 1.25rem/1.6 ink; body Public Sans .9375rem/1.6 (3–4 lines); "From €…" line Public Sans 700 .875rem; bar: margin 24 20 20, height 45, `#D21C22`, white "+" 16 px + label Manrope 700 .875rem uppercase ls .05em ("+ CAMPAIGN BOARDS", "+ LANDING PAGES", "+ SPEC SHEETS") → `/fees/#fee-4`, `#fee-5`, `#fee-2`. The whole bar is the link (`<a class="tb-bar">`).
- **Ours, home §4 (#proof) tile wall**: 2-column grid, gap 20, tiles 690 × 320: row 1 case 1 (H08) + case 2 (H09); row 2 case 3 (H10) + case 4 (H11); row 3 **flat ink tile** `#111111` 690 × 320 ("WORK" caps + "All four campaigns, start to finish" + button → /work/) + **half tile** 335 × 320 photo H12 ("STUDIO" → /studio/) + **empty stone cell** 335 (left open on purpose, as on the reference).
  - Photo tiles: image `object-fit: cover`, dim layer `rgba(17,17,17,.45)` (the image reads at ~55 %), content box left at 20 % (x 138 in 690), vertically centred: label Public Sans 700 .9375rem ls .2em white (client name), title Manrope 700 2.5rem/1.2 uppercase ls .2em white (the product in 1–2 words: "DOSING PUMPS", "SLEWING BEARINGS", "BALL VALVES", "COATINGS"), then a red button 200 × 50 "+ Read the case" (Manrope 700 .875rem ls .1em) margin-top 26 → `/work/#case-N`.
- **Do not soften**: the bar is solid, full card width minus 20 px insets, 45 px tall, `#D21C22`; never an outline, never a text link. The stone must show between cards (20 px). Radius 0. No shadows. The empty stone cell stays empty.
- **Inner pages**: Ninety days (3 deliverable cards with bars) · Fees (3 "what's included" cards with bars) · Work (each case ends with a full-width bar "+ SEND A SIMILAR BRIEF"; the case head is a T1 photo tile) · Studio (tile wall row: ink tile + H12 half tile + empty cell) · Notes archive (post cards: white, photo flush on top 1.39:1, bar "+ READ THE NOTE").

### T2: Stacked tracked-caps question, short rule, one-line tagline, "+" button (PLAN-B first screen, https://www.plan-b.co.jp/; RT(b), RT(f), RT(g); `ref/planb-first.png`)
- **Reference**: three short caps lines, 80 px bold, **letter-spacing 0.2em**, stacked left-aligned and crossing the seam of the two photographs; a 50 × 3 rule centred below; a one-line slab tagline 18/38 ls .1em; a solid red rectangular button (240 × 56) with a white "+" and a label.
- **Ours, home §1 hero**: the headline sits on a **vermilion panel beside the photo grid** (plan: beside-photo): "GOT A / BRIEF / READY?" Manrope 800 uppercase, ls **.18em**, white, three lines (one word group per line, forced `<br>`); 50 × 3 white rule; tagline one sentence; **white** rectangular button with ink "+ Send a brief" (the red is the panel, so the button inverts; hover ink background, white text).
- **Do not soften**: three lines, never two or one; tracking ≥ .18em; weight 800; uppercase; the rule is exactly 50 × 3; the button is a rectangle (radius 0) with a "+".
- **Inner pages** (head pattern `tb-head`: vermilion panel 36 % + one photo 64 %, same headline rules at `display` size 4.25rem): Studio "WHO / WRITES / IT?" (H15) · Ninety days "WHAT / HAPPENS / WHEN?" (H18) · Send a brief "WHAT / ARE YOU / MAKING?" (H16) · Brief Letter "WANT / THE / LETTER?" (H17). Home CTA band (§9) uses the same stack in white on ink: "ONE / BRIEF / IS ENOUGH."

### T3: Fixed-height white log panel with an outlined pill scrollbar (PLAN-B "News", https://www.plan-b.co.jp/; RT(b), RT(c), RT(d), RT(f); `ref/scroll-planb-1800.png`)
- **Reference**: a 690-wide white panel; heading 20 px ls .1em left, "+ all" link right; rows with a **solid red chip 142 × 24** (12 px bold ls .06em white), a grey date 15 px, a title 15/26 ls .05em; rows split by 1 px `#DDD`; the list has a fixed height and an **outlined pill scrollbar** (1 px dark, 12 px wide) on the right.
- **Ours, home §6 (#log)**: right half of a 2-column row (690 + 20 + 690), panel white, padding 38; head row: "Brief log" Manrope 700 1.25rem ls .1em + "+ All notes" (Public Sans 700 .9375rem) → /notes/; list `tb-log__list` **height 420 px**, `overflow-y: auto`, `tabindex="0"`, `aria-label="Brief log"`, 6 rows (§0) each padding 24 0, 1 px `#DDDDDD` bottom; chip `#D21C22` 142 × 24 centred label Manrope 700 .75rem ls .06em uppercase white; date Public Sans 400 .9375rem `#6F6E6B` (margin-left 12); title Public Sans 400 .9375rem/1.73 ls .05em ink, link underline on hover only.
  - Scrollbar: `scrollbar-width: thin; scrollbar-color: #111111 transparent` (Firefox) and `::-webkit-scrollbar { width: 12px } ::-webkit-scrollbar-thumb { border: 1px solid #111; border-radius: 6px; background: transparent; } ::-webkit-scrollbar-track { background: transparent }` (the outlined pill). Padding-right 18 on the list so text clears the bar.
- **Do not soften**: fixed height with its own scrollbar (not a full-height list), chips solid red rectangles (radius 0, 142 × 24), 1 px rows.
- **Inner pages**: Notes (archive list in the same panel, full 1400, no fixed height, chips = category) · Send a brief ("What happens next" panel: 5 rows, chips DAY 0 … DAY 90) · Thanks (the 6 log rows, fixed height 420) · Brief Letter (past letters: 6 rows, chips = month) · Studio (people panel: 7 rows, chip = role in two words, title = name + one line) · category/tag archives.

### T4 (support): Full-bleed black section opener (PLAN-B SERVICE band; RT(b), RT(c), RT(f); `ref/planb-first.png`, `ref/scroll-planb-900.png`)
- Full-bleed `#111111`, padding 70 0 34, centred: caps title Manrope 600 1.5rem ls .1em white; a 30 × 2 white rule (margin 14 auto 12); sub-label Public Sans 700 .8125rem/1.92 white. Height ≈ 200.
- Home: §2 "SERVICE / What we make", §4 "PROOF / Recent campaigns", §7 "FEES / What a brief costs". Every inner page starts its main content (under the T2 head or as the page top) with one.

---

## 2. Key visual concept

### (1) Reference first screen: concept, story, signature motion
- **Scene**: two abutting full-height studio photographs on a pink backdrop, each half 720 × 700 with no gap: on the left a face mid make-up (brush, curler, lipstick), on the right a surprised face in hair curlers with a hand over the mouth. Over the seam, a three-line heavy, widely tracked caps question, a short rule, a one-line tagline, one red "+" button. Below the fold edge, the black SERVICE band already shows.
- **Story**: "Got the best plan?" Marketing as the moment of surprise: the work in progress on the left, the reaction on the right. The question is addressed to the visitor.
- **Signature motion**: after a loader, the halves ease in from opposite directions (left `translateY(6%) scale(1.05)`, right `translateY(-6%)`, opacity 0 → 1, 1 s, `cubic-bezier(.8,0,.24,1)`, right +0.08 s); the rule fades in 1 s later; the header turns into a solid bar after the hero (RT(g)).

### (2) Our translation (same idea, the plan's composition, same image type: real photography, high-key)
- **Scene**: the studio's own work in progress, photographed bright and documentary: three tall photographs side by side with no gap, each a different stage of the same job: **a printed campaign board pinned to a white wall**, **a landing-page proof on a desk marked in red pen**, **the machined part itself on a white bench beside its spec sheet**. The work in progress (boards, proofs) next to the thing being explained (the part) replaces PLAN-B's "making up / reaction" pair.
- **Story**: the same question addressed to the visitor, turned to industry: "**GOT A BRIEF READY?**" asked of an engineer or product manager whose product nobody can explain in one sentence. Tagline: "Content for the parts nobody can explain in a sentence." The hero foot answers "what happens next" with the ninety-day timeline, exactly where PLAN-B shows its black band.
- **Motion**: PLAN-B's halves move vertically against each other. Ours: the three photo columns **drift vertically at three different speeds** while scrolling (`sp-parallax` per column: 6 % / 10 % / 8 %), so the grid shears gently like the reference's halves. The hero itself has no reveal (rule). Header is solid from the start (see KV 6).
- **Composition**: plan's product-grid / beside-photo / timeline (§3), never a full-bleed photograph with text over it.

### (3) KV checklist (all on the home first screen at 1440 × 900, all visible)
| # | Reference element | Our equivalent | Position (1440 × 900) | Motion | Image |
|---|---|---|---|---|---|
| 1 | Two abutting full-height studio photographs, no gap | **Three equal tall photo columns, 0 gap, 0 radius**: campaign board on a pin wall · red-pen landing-page proof · machined valve body beside its spec sheet | x 520–1440, y 100–770 (each 306.7 × 670) | `sp-parallax` on each column, `--sp-par` 6 % / 10 % / 8 % | **H01, H02, H03** |
| 2 | Three-line heavy tracked caps question | "GOT A / BRIEF / READY?" Manrope 800, 4.5rem at 1440, ls .18em, uppercase, white, left-aligned on the vermilion panel abutting column 1 | panel x 0–520, y 100–770; text x 48–472, top y 170 | none (hero) | – |
| 3 | 50 × 3 rule + one-line tagline | 50 × 3 white rule + "Content for the parts nobody can explain in a sentence." Public Sans 700 1.25rem/1.6 white | under the headline, x 48 | none | – |
| 4 | Solid red "+" rectangular button | White rectangle 240 × 56, ink "+ Send a brief" Manrope 700 .9375rem ls .05em → /send-a-brief/ | panel, under tagline (y ≈ 620–676) | hover background/colour 0.6 s `cubic-bezier(.3,.74,.5,.93)` | – |
| 5 | Black SERVICE band peeking at the fold | **Ink ninety-day timeline** full width: caption "THE NINETY-DAY BRIEF", 1 px line, 5 vermilion tick squares at Day 0 / 14 / 30 / 60 / 90 (proportional spacing), labels under each | full width, y 770–900 | static | – |
| 6 | Header that becomes a solid light bar | Split header, **solid stone `#E9E8E6`**, 100 px, sticky (PLAN-B's post-KV state from the first paint; a transparent header over a non-full-bleed hero would sit on the vermilion panel and photos and lose the wordmark) | y 0–100 | none (static CSS) | – |
- KV images H01–H03 are in the image list (§6) and marked ★.

---

## 3. Home page

### First-screen composition (1440 × 900)
**hero_composition = product-grid · hero_text = beside-photo · hero_footer = timeline · hero_fingerprint = product-grid/beside-photo/timeline**
- **product-grid, how**: a 3-column grid of tall photographs on the right **64 %** of the hero (x 520–1440, 920 wide), columns exactly equal (`grid-template-columns: repeat(3, 1fr)`), **gap 0, radius 0**, height 670 (y 100–770 at 1440 × 900; the hero is `min-height: calc(100svh - 100px)` clamped to 640–760 for the grid row, then the timeline). Each column is its own Group `tb-hero__col sp-parallax` with a direct `figure > img` (the sp-scroll JS moves only the first layer per `.sp-parallax`, so each column needs its own container), `--sp-par: 6%`, `10%`, `8%` (left → right). `object-fit: cover`; object-position H01 `50% 40%`, H02 `45% 50%`, H03 `55% 55%`. The three photos are cropped to tall 0.46:1 slices from 9:16 originals. They abut the panel and each other: no white lines, no borders.
- **beside-photo, how**: the headline lives in its own **vermilion panel** (`#D21C22`) on the left **36 %** (x 0–520), full grid-row height, abutting column 1. Panel padding 70 48 56. Content top-aligned: h1 (T2) → 32 px → rule 50 × 3 white → 28 px → tagline (max-width 22rem, two lines) → 40 px → white button 240 × 56. Text never sits on a photograph. Headline font-size `clamp(2.75rem, 5vw, 5rem)` (72 px at 1440, 64 px at 1280), line-height 1.2, ls .18em: the longest line "READY?" ≈ 390 px at 1440 inside the 424 px text box; at 1280 the panel is 461 wide and "READY?" ≈ 346 px. No `nowrap` needed; the `<br>` breaks are fixed.
- **timeline, how**: the hero's last row, full bleed `#111111`, height 130 (y 770–900), container 1400:
  - Row 1 (y 790): left caption "THE NINETY-DAY BRIEF" Manrope 700 .8125rem ls .2em white; right link "+ How the ninety days run" Public Sans 700 .875rem white → `#ninety`.
  - Row 2: a CSS grid `grid-template-columns: 14fr 16fr 30fr 30fr minmax(10rem, auto)` (proportional to Day 0/14/30/60/90) over a 1 px `rgba(255,255,255,.4)` top border at y 826. Each cell: a 10 × 10 vermilion square at its left edge sitting on the line (`margin-top: -5px`, in flow, not absolute), then "DAY 0" Manrope 800 .8125rem ls .2em white, then label Public Sans 400 .875rem `#BDBDBA`: "Brief workshop" · "Storyline signed" · "Boards printed" · "Landing page live" · "Review". The last cell is right-aligned (square at its right edge).
  - No count animation, no reveal (hero).
- **Saturated share**: vermilion panel 520 × 670 ≈ 27 % of 1440 × 900 + ticks + vermilion props in photos (pins, red pen, calipers; STYLE allows red only in props) ≈ **30–38 %**. Limit **55 %** (vivid); run `scripts/check-first-screen.py --max 55` and record the number in gate.md. If it goes over 50 %, desaturate props in H01–H03 first, never the panel.
- No table, no form, no search box, no cut-out, no giant centred text. Exactly one menu.
- **Mobile 390 × 844** (everything in normal flow; **no vertical text, no absolutely positioned labels over text**):
  - Header 64 (mark + wordmark left, "+ Brief" small red button and "Menu" right).
  - Vermilion panel full width, padding 32 20 36: h1 `2.5rem`/1.2 ls .16em (3 lines, "READY?" ≈ 225 px), rule, tagline 1.0625rem/1.6 700, button full width 52 high. Panel height ≈ 380.
  - Photo row: the same three columns side by side, each 130 × 220, 0 gap, `--sp-par: 4% / 6% / 5%`.
  - Timeline: ink, padding 16 20 20; caption line only (link hidden < 782); grid `repeat(5, 1fr)` (equal, not proportional); each cell: square, "0"/"14"/"30"/"60"/"90" Manrope 800 1rem, one-word label .75rem ("Brief", "Story", "Boards", "Live", "Review"). Fits 350 px with no overlap.
  - Saturated share target ≤ 50 % at 390 (panel ≈ 45 %).

### Header (split nav)
- Sticky `top: 0`, height **100** (RT(b) header 100 px), background `#E9E8E6` (RT(a) header after the fold `rgb(240,240,240)` −3 % L), 1 px `#D6D5D2` bottom rule. Container 1400.
- **Left group** (x 20): anchor links Manrope 700 .875rem ls .05em ink (RT(b) menu 14 bold .05em), gap 36: **Service** (#service) · **90 days** (#ninety) · **Proof** (#proof).
- **Centre**: wordmark (§0), absolutely centred by grid (`grid-template-columns: 1fr auto 1fr`), not by `position: absolute`.
- **Right group** (justify end): **Log** (#log) · **Fees** (#fees) · **FAQ** (#faq) · language switcher (compact current-language button with the shared five-locale list, .8125rem, grey `#6F6E6B`, current ink) · red button 45 high, padding 0 22, `#D21C22`, white "+ Send a brief" Manrope 700 .875rem ls .05em → /send-a-brief/ (hover `#E23C28`, 0.6 s).
- On inner pages the anchor links point to `/#service` etc.
- < 1100: left and right link groups collapse into one "Menu" overlay (stone background, links 1.5rem Manrope 700 uppercase ls .1em); wordmark moves left; red button stays. **One top menu only.**

### Block order (stone split header → vermilion question panel beside three photo columns, ink ninety-day timeline foot → ink SERVICE opener + three white cards with red bars → sticky photo beside the ninety-day narrative + counted figures → ink PROOF opener + 2-column case tile wall with ink tile and empty cell → full-bleed floor photo band (parallax) with white caption card → "How we write" white panel beside the Brief log panel → ink FEES opener + full-width price table + red bar → FAQ white panel → ink CTA band with stacked question → white footer with Brief Letter slot)

| § | Block (anchor) | Purpose | Layout & images | Copy (en, approx.) |
|---|---|---|---|---|
| 1 | Hero `#top` | The question, the single CTA, the 90-day promise | §3 first screen: panel 36 % + 3 columns **H01 H02 H03** + ink timeline | h1 3 lines, tagline 9 words, button, 5 labels |
| 2 | Service `#service` | What we make | T4 opener "SERVICE / What we make"; then stone, padding 34 20 60: intro line centred (Public Sans 1.125rem/1.7, max 44rem) + T1 three cards **H04 H05 H06** | intro 30 words; each card title + 40–50 words + "From €2,400 / €6,800 / €8,500" + bar |
| 3 | Ninety days `#ninety` (sticky-media) | How one brief runs | stone, container 1400, 2 columns 690 / 20 / 690. **Left**: `position: sticky; top: 120px` photo **H07** 690 × 862 (4:5), radius 0. **Right**: white panel padding 56 48: caps label "THE NINETY-DAY BRIEF" (Manrope 700 .8125rem ls .2em, `#D21C22`), h2 "One brief, one product line, ninety days." Manrope 700 2.25rem/1.3; **3 narrative paragraphs**, each starting with a red chip (T3 style 142 × 24): "DAY 0–14", "DAY 14–60", "DAY 60–90"; then a figures row (4 cells, 1 px `#DDD` top rules): **14** interview questions · **6** printed boards · **1** landing page · **90** days (Manrope 800 3rem, `sp-reveal sp-count`); then text link "+ The whole calendar" → /ninety-days/. Not a vertical timeline, not a step grid: prose with chips | 3 paragraphs × 50–60 words |
| 4 | Proof `#proof` | Recent campaigns | T4 opener "PROOF / Recent campaigns"; stone padding 34 20 20; T1 tile wall (§1): **H08 H09 H10 H11** case tiles, ink tile, half tile **H12**, empty cell. Parent `sp-stagger`, tiles `sp-reveal sp-reveal--up` | per tile: client, product title, button |
| 5 | Floor band | Show where the writing starts | full-bleed Group `tb-floor sp-parallax`, height 560, `--sp-par: 10%`, background **H13** (direct `figure > img`, `object-position: 50% 45%`); foreground: a white card (static, **not in the moving layer**) 460 wide, padding 40, bottom-left at x 20 / bottom 40: caps label "ON THE FLOOR" + one paragraph ("We write next to the machine…") | 45 words |
| 6 | Log `#log` | How we write + recent activity | stone padding 20; 2 columns 690 / 20 / 690, equal height. **Left**: white panel; photo **H14** 690 × 330 flush top; padding 40 38: caps "HOW WE WRITE" Manrope 700 1.25rem ls .1em + 30 × 2 `#D21C22` rule + **3 short paragraphs** (bench first; one sentence per product; we read it aloud) + names line "Mara Lindqvist, Tobias Wren, Aiko Brandt, Samuel Okafor, Priya Natarajan, Lucas Ferreira, Hannah Kovač" (Public Sans .875rem `#6F6E6B`) + link "+ Meet the studio" → /studio/. **Right**: T3 Brief log panel (§1, 6 rows) | 3 × 40 words |
| 7 | Fees `#fees` | Prices, no surprises | T4 opener "FEES / What a brief costs"; stone padding 34 20 60; white panel full 1400, padding 40 48: **price table** items 1–6 (§0), columns Item (28 %) · Includes (auto) · Price (nowrap, right, 9rem); row 6 (Ninety-day campaign) on `#F6F5F3` with its item in Manrope 700; note line "Prices exclude VAT. Travel inside the region is included. Add-ons on the fees page." + link → /fees/; then a full-width red bar (T1 bar, 1304 × 45) "+ SEND A BRIEF" → /send-a-brief/. **No reveal on the table** | table + 25 words |
| 8 | FAQ `#faq` | Objections | stone padding 0 20 60; white panel 1400, padding 40 48; caps h2 "QUESTIONS" + 30 × 2 red rule; 6 `details` rows, 1 px `#DDD`, summary Manrope 600 1.125rem, "+" marker as an inline SVG/real text span in markup (not CSS `content:`) in `#D21C22`, rotates 45° open (0.3 s). Qs: Do you need to visit the plant? · Can you write in our engineers' terms? · Who owns the files? · Do you build on our site? · What if our launch date moves? · Can we start with one sheet? | 6 × 35 words |
| 9 | Brief CTA `#brief` | The one action | full-bleed `#111111`, padding 100 20; container 1400, 2 columns 50/50: left T2 stack white "ONE / BRIEF / IS ENOUGH." Manrope 800 `display` 4.25rem ls .18em lh 1.2 + 50 × 3 white rule; right (vertically centred): paragraph Public Sans 1.125rem/1.7 `#E9E8E6` ("Send us the part, the datasheet and the date of the fair…") + red button 240 × 56 "+ Send a brief" + "Reply within one working day · brief@tsutaeru-bureau.example" .875rem `#BDBDBA`. **No form here** | 45 words |
| 10 | Footer | Pages, contact, Brief Letter | white `#FFFFFF`, padding 80 20 40, container 1100 (RT reference footer is centred and narrower). Row 1: col A (240) large mark 96 × 96 + wordmark + address; col B "STUDIO" links (Studio, Ninety days, Work, Fees); col C "NOTES" links (Notes, Brief Letter, Thanks is not linked); col D "LEGAL" (Privacy, Terms). Links Public Sans .875rem ink with a 1 px underline offset 6 (RT footer links underlined). Row 2: **Brief Letter newsletter slot** (§10, light tokens) in a 560-wide block, label "THE BRIEF LETTER: one email a month, one example, no tracking pixels." Row 3: outlined button group (1 px `#111`, h 50): "+ Send a brief" · language switcher; hours (§0) and email; "© 2026 Tsutaeru Bureau" | 60 words |

- Words: ≈ 900 English words on the home; ≥ 3 narrative paragraphs ≥ 20 words (§3 has 3, §6 has 3).
- Photos on the home: **H01–H14 = 14 positions** (≥ 8 ✔), no repeats.
- Section rhythm: stone sections are joined by 20 px stone gutters (the reference never puts white space between tiles, only stone). Ink openers at §2, §4, §7; ink CTA §9.

### Comparison with the most recent themes (must not match)
| Theme | Home order | Tsutaeru Bureau differs by |
|---|---|---|
| Moji Foundry | frosted split header → full-bleed lamp-lit hero + stats → card mosaic + bar → stacked release banners → 3 hairline commission cells → licence cards → in-use strip → studio narrative → journal rows → dark CTA → graphite footer | No full-bleed hero (ours: vermilion panel + 3-column photo grid + ink timeline); no rounded cards or pills (radius 0 everywhere); stone tile wall with 20 px gutters instead of a card mosaic; no slide strip; no stats row in the hero |
| Kikitori Cohort | pinned framed window + timeline sheet hero → why-listen longform → 3 phase rows with giant numerals → stats → field-day band → 3 profile columns → mentors → dates → fees → stories → FAQ → enrol + waitlist | Kikitori's hero timeline is a sheet inside a framed window; ours is an ink band under a photo grid. No giant numerals rows (our 90 days is prose with chips + a sticky photo), no profile columns, no mentor list |
| Iroha Identity | counter-drifting board lanes hero → intro → masonry case wall → services → ghost-word ticker → process → studio → brief → journal | Iroha's cases are a masonry wall; ours are equal 690 × 320 dimmed tiles in a strict 2-column grid with an ink tile and an empty cell. No ticker band, no lanes; our drift is three fixed columns in a grid beside a solid panel |
| Nobasu Growth | viewfinder-window hero → street → method → looks → proof → floor → team → fees → questions → brief | No framed/viewfinder window; no team grid; our sections are opened by full-bleed black bands and live on a stone tile ground, which none of the four uses |

Plan-specific checks: no framed-window hero, no giant numerals rows, no masonry, no ticker band, no four-person team grid, no six-step grid, no vertical timeline, no dashboard.

---

## 4. Inner pages (11 pages + Notes posts page + 3 posts)
All inner pages: same header (anchors go to `/#…`), same footer. Page top pattern A = **T2 head** (`tb-head`: vermilion panel 36 % with a 3-line question at `display` 4.25rem + rule + one-line intro, photo 64 %, height 520 at 1440; mobile: panel then photo 4:3), followed by a T4 opener. Pattern B = T4 opener only (h1 in the opener, Manrope 600 2rem ls .1em uppercase).

| # | Page (slug, std code) | Top | Content (in order) | Signature use | Photos |
|---|---|---|---|---|---|
| 1 | Home (`/`, home) | §3 | §3 | T1 T2 T3 T4 | H01–H14 |
| 2 | Studio (`/studio/`, **about**) | A "WHO / WRITES / IT?" | T4 "STUDIO / Since 2016"; white panel 2 columns: story (4 paragraphs: founding in a machine shop, the name, Kellbridge, a day at the studio) + facts list (founded, address, hours); **T3 people panel** (7 rows: chip = role short, name Manrope 600, one line), full 1400, no fixed height; T1 wall row: ink tile "WORK" + H12 half tile + empty cell; CTA band | T2, T3, T1, T4 | H15, H12 |
| 3 | Ninety days (`/ninety-days/`) | A "WHAT / HAPPENS / WHEN?" | T4 "NINETY DAYS / One brief, one product line"; the hero timeline at large size (white panel, proportional grid, labels + who + 2-line description per mark; horizontal); "What you hand us" vs "What you get" two-column hairline lists; **T1 three deliverable cards** (boards / page / sheets, photos H04 H05 H06, bars → fees anchors); FAQ (4 rows); CTA band | T2, T1, T4 | H18, H04, H05, H06 |
| 4 | Work (`/work/`) | B "WORK / Four recent campaigns" | 4 cases `#case-1`…`#case-4`: each = T1 photo tile full 1400 × 420 (H08…H11, dim .45, client + product caps), then white panel 3 columns (The brief / What we made / What changed, 60 words each) + client quote, then full-width red bar "+ SEND A SIMILAR BRIEF"; 20 px stone between cases | T1, T4 | H08–H11 |
| 5 | Fees (`/fees/`) | B "FEES / What a brief costs" | intro; **price table items 1–8** (`#fee-1`…`#fee-8` on rows; items 7–8 under a sub-heading "Add-ons"); notes (VAT, travel, payment 40/60, cancellation); **T1 three "what's included" cards** (workshop, writing, printing; photos H07, H14, H03) with bars; CTA band | T1, T4 | H07, H14, H03 |
| 6 | Send a brief (`/send-a-brief/`, **contact**) | A "WHAT / ARE YOU / MAKING?" | T4 "SEND A BRIEF / Reply within one working day"; 2 columns 690/690: left white panel with the **contact form slot** (§10); right **T3 "What happens next" panel** (5 rows DAY 0…DAY 90) + address, hours, phone, email; map-free | T2, T3, T4 | H16 |
| 7 | Brief Letter (`/brief-letter/`, **newsletter**) | A "WANT / THE / LETTER?" | T4 "THE BRIEF LETTER / Once a month"; ink panel (`#111`, 1400, padding 56 48) with the **newsletter slot** (dark tokens) and 3 bullet promises; **T3 past letters panel** (6 rows, chip = month "NOV 2026"…"JUN 2026", titles), fixed height 420 | T2, T3, T4 | H17 |
| 8 | Notes (`/notes/`, **news**, the posts page, content empty) | B "NOTES / From the bench" | template: T3 archive panel (rows: chip = category, date, title, excerpt) above T1 post cards (3 columns, photo 1.39:1, bar "+ READ THE NOTE") | T3, T1, T4 | post featured images |
| 9 | Thanks (`/thanks/`) | B "THANK YOU / Your brief is on its way" | white panel: 2 paragraphs (what we do with it, reply in one working day) + red button "+ Back to the start" → `/`; **T3 Brief log panel** (6 rows, 420 fixed) | T3, T4 | – |
| 10 | Privacy (`/privacy/`) | B "PRIVACY" | white panel 760 text column: data we hold, mail fallback, analytics none, contact; no reveal | T4 | – |
| 11 | Terms (`/terms/`) | B "TERMS" | white panel 760: briefs, fees and payment 40/60, ownership (client owns final files), cancellations; no reveal | T4 | – |
| P | Posts 1–3 (single) | B with category chip + date in the opener | white panel 760, featured image 1.39:1 flush on top; body; tags as small outlined rectangles; "+ Send a brief" bar at end | T4, T1 bar | post 1 H06, post 2 H08, post 3 H18 |
| – | Category / tag archive | B "CATEGORY: METHOD" / "TAG: …" | T3 archive panel + T1 post cards | T3, T1, T4 | – |

- Standard codes: about → /studio/, news → /notes/, article → post 1, category → Method, tag → interviews, newsletter → /brief-letter/, contact → /send-a-brief/. `templates/tag.html` copied from archive.
- Signature continuity: T1 on Ninety days, Work, Fees, Studio, Notes; T2 on Studio, Ninety days, Send a brief, Brief Letter; T3 on Studio, Send a brief, Brief Letter, Notes, Thanks; T4 on every page (≥ 4 inner pages for each of T1–T3 ✔).
- No photo appears twice on one page (Fees uses H03 in a card; H03 is not elsewhere on Fees).

---

## 5. Colour and type

### Colour (RT(a) relationships; vivid)
| Role | Hex | Share (home) | Source / change |
|---|---|---|---|
| **Accent / main red** | **`#D21C22`** | ≈ 6 % page; first screen ≈ 30 % (panel) | RT(a) `#C8161D` +3 % lightness, hue kept. The plan's vermilion `#E23C28` is 8° more orange and 8 % lighter (outside ±5 %); the reference red wins, and the plan's vermilion takes the hover role below. White on `#D21C22` = 5.3:1 (AA for all text) |
| Accent hover (brighter) | `#E23C28` | hover only | RT(a) hover `#E60012` is a brighter red; we use the plan's vermilion for it |
| **Ink** (text, bands, CTA, ink tile) | **`#111111`** | ≈ 14 % (3 openers, timeline, CTA) | RT(a) ink `#111111` and black band `#000000` merged into one ink (pure black reads harsh next to the vermilion panel; −0 % / +7 % L) |
| **Ground (stone)** | **`#E9E8E6`** | ≈ 45 % | RT(a) `#EEEEEE` −2 % L, a hair warmer so H-photos' white benches separate from it; still grey, not cream |
| White (cards, panels, footer) | `#FFFFFF` | ≈ 28 % | RT(a) |
| Rules | `#DDDDDD` | lines | RT(d) |
| Meta grey | `#6F6E6B` | dates, notes | RT(a) `#999999` darkened for 4.6:1 on white (accessibility; dates are body-size text) |
| Light grey on ink | `#BDBDBA` | timeline labels, CTA small print | derived |
| Tint row | `#F6F5F3` | fee row 6 | derived |
| Header rule | `#D6D5D2` | header bottom | derived |
- Saturated colour appears **only** as: hero panel, red bars, chips, ticks, buttons, small rules, the mark, and red props inside photos. No red section backgrounds outside the hero and the inner T2 heads.
- First screen: vivid limit **55 %**, target 30–38 % desktop, ≤ 50 % at 390.
- theme.json palette slugs: `accent` #D21C22, `accent-hover` #E23C28, `ink` #111111, `stone` #E9E8E6, `white` #FFFFFF, `rule` #DDDDDD, `meta` #6F6E6B, `ink-soft` #BDBDBA, `tint` #F6F5F3.

### Type (font_direction **sans**: Latin sans for headings and body + Noto Sans TC / JP sans CJK)
- **Display / UI**: **Manrope** (OFL, variable 200–800, woff2). **Body**: **Public Sans** (OFL, variable 100–900 + italic, woff2). Both stand in for the reference's Open Sans Bold / Semibold (RT(b)).
- **CJK**: Noto Sans TC (zh-TW) and Noto Sans JP (ja), subset woff2 for display headings, loaded with theme.json `fontFace`; identical in the block editor and the front end (`shared/inc/editor-lang.php` copied to `inc/editor-lang.php` and required, since style.css uses `:lang()`).
- Stacks (theme.json fontFamilies; `:root:lang()` overrides in style.css):
  - display (en/fr/de): `Manrope, "Helvetica Neue", Arial, sans-serif`
  - body (en/fr/de): `"Public Sans", "Helvetica Neue", Arial, sans-serif`
  - zh-TW display: `Manrope, "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`
  - zh-TW body (no theme zh font, no JP font): `"Public Sans", "PingFang TC", "Microsoft JhengHei", "Heiti TC", sans-serif`
  - ja display: `Manrope, "Noto Sans JP", "Hiragino Sans", "Yu Gothic", sans-serif`
  - ja body: `"Public Sans", "Hiragino Sans", "Hiragino Kaku Gothic ProN", "Yu Gothic", Meiryo, sans-serif`
  - **No serif and no Ming/Mincho anywhere.** Subsetting: the Hokuto / Hada replacement method (the zh subset script is known broken).
- **Scale** (theme.json fontSizes; max ≥ 4.25rem ✔):
  | Slug | Size / lh / weight / ls | Use | Token |
  |---|---|---|---|
  | `hero` | `clamp(2.5rem, 5vw, 5rem)` (72 px at 1440) / 1.2 / 800 / .18em, uppercase | home h1 (T2) | RT(b) 80 px / 1.375 / 700 / .2em |
  | `display` | **4.25rem** / 1.2 / 800 / .18em, uppercase | inner T2 heads, CTA band stack | RT(b) |
  | `x-large` | 3rem / 1 / 800 | figures (§3), case numbers | – |
  | `tile` | 2.5rem / 1.2 / 700 / .2em, uppercase | T1 tile titles | RT(b) tile caps ≈ 40 px .2em |
  | `large` | 2.25rem / 1.3 / 700 | section h2 in panels | – |
  | `opener` | 1.5rem / 1 / 600 / .1em, uppercase | T4 opener titles | RT(b) 24 / 1 / .1em |
  | `medium` | 1.25rem / 1.6 / 600–700 | card titles, log heading (ls .1em), tagline | RT(b) card 18 / 32; news heading 20 / .1em |
  | `lede` | 1.125rem / 1.7 / 400 | intros | RT(b) sub line 18 |
  | `body` | 1rem / 1.75 / 400 / .02em | body | – |
  | `card` | .9375rem / 1.6 / 400 / .05em | card text, log titles | RT(b) news title 15 / 26 / .05em (card text 12 / 18 enlarged for legibility) |
  | `small` | .875rem / 1.4 / 700 / .05em | nav, bar labels (uppercase), buttons | RT(b) menu 14 bold .05em; bar label 14 |
  | `label` | .8125rem / 1.92 / 700 | opener sub-label, timeline caption (.2em) | RT(b) 13 bold / 1.92 |
  | `chip` | .75rem / 1 / 700 / .06em, uppercase | chips | RT(b) 12 bold .06em |
  - Latin uppercase + tracking for headlines, openers, bars, chips (RT(b)); sentence case for body, card titles and FAQ.
  - CJK: sizes ×0.75 for `hero`/`display`/`tile` (hero clamp max 3.75rem, display 3.2rem), **`letter-spacing: .06em`** instead of .18em (caps tracking does not apply), `text-transform: none`, body line-height **1.85**, `text-wrap: balance` on headings. The T2 stacks in zh/ja stay 3 lines with fixed `<br>` placed by the translator.
  - fr/de: `hyphens: auto` on body, card titles and T1 tile titles; T2 lines are short words chosen by the translator so ls .18em still fits (check "READY?" equivalents at 1280: ≤ 9 characters per line, else drop to ls .12em for that locale only).

### Radius, spacing (RT(c), RT(d))
- Container **1400** at 1440 (20 px page gutter), `contentSize` 1400, `wideSize` 1400; text columns 760 on legal and post pages.
- Radius **0** everywhere (cards, tiles, buttons, chips, form fields, images). **No shadows anywhere.**
- Gutters 20 (tile gap, page gutter); card text padding 40 20; bar inset 20; T4 opener padding 70 0 34; panel padding 40 38 (log) / 40 48 (table, FAQ) / 56 48 (§3).
- Buttons: rectangle 240 × 56 (hero/CTA) or 200 × 50 (tiles), header 45 high; "+" glyph 16 px, gap 10.

---

## 6. Photos (18, Grok, one at a time; read every one; redo any with legible text, logos, brand marks, bad hands, broken faces or a style drift)
**Imagery row (stage-a): `IMAGERY: photo` → real-photography STYLE.**
- PLAN-B uses bright documentary office photographs in its cards and a saturated studio set in its hero (RT(e)). We keep real photography, high-key, and move the colour from the backdrop into **vermilion props** (pins, a red pen, calipers, tape) so the panel, not the photographs, carries the red.
- Generate with `IMAGE_STYLE="<STYLE>" scripts/grok-image.sh out.webp "<subject>"`. Each file ≤ 300 KB webp, ≤ 2000 px. 0 cut-outs. Datasheets, boards and screens must show only **blurred or abstract shapes, lines and blocks**, never readable words or numbers.

**STYLE** (one string for the whole theme):
`High-key bright documentary photograph for a content studio that works with industrial manufacturers, soft even daylight from large windows, white walls, white benches and light cool-grey stone surfaces, clean airy composition with generous light negative space, machined steel and aluminium parts, printed campaign boards and proof sheets with only abstract blurred blocks and lines, saturated vermilion red appears only in small props such as pins, a red pen, tape, calipers or a folder, otherwise neutral whites, greys and steel, candid working moment, diverse international adults in plain unbranded workwear or shirts, internationally neutral modern setting, no Japanese elements, no readable text, no words, no numbers, no logos, no brand marks, no readable screens, photorealistic, 35mm, natural colour, slight film grain`

| # | Subject / composition | Ratio / size | Used on (page § block) |
|---|---|---|---|
| **H01** ★ | **KV col 1**: a printed campaign board (abstract product photo block + blurred text blocks) pinned to a white wall with vermilion pins; a person's hands pressing the top corner; daylight from the left | 9:16, 1080×1920 | Home §1 hero column 1 |
| **H02** ★ | **KV col 2**: top-down tall crop of a white desk: printed landing-page proofs (abstract layout blocks) marked with a vermilion pen, a hand holding the pen, a steel ruler | 9:16, 1080×1920 | Home §1 hero column 2 |
| **H03** ★ | **KV col 3**: a machined steel valve body standing on a white bench beside a printed spec sheet (blurred drawing lines), vermilion digital calipers resting against it, soft side light | 9:16, 1080×1920 | Home §1 hero column 3; Fees card 3 |
| **H04** ★ | Two people fixing large printed boards to a white trade-fair stand wall, one on a low step, boards show only abstract blocks | 1.39:1, 1400×1007 | Home §2 card 1; Ninety days card 1 |
| **H05** ★ | A writer and a designer side by side at a white table, a laptop (screen soft and unreadable) and printed page wireframes, one pointing with a pen | 1.39:1, 1400×1007 | Home §2 card 2; Ninety days card 2 |
| **H06** ★ | An engineer in a grey work jacket explaining a small machined part held in the hand to a writer with a notebook, at a white workbench | 1.39:1, 1400×1007 | Home §2 card 3; Ninety days card 3; post 1 featured |
| **H07** ★ | Brief workshop: five people around a white table with a steel part sample in the middle, blank index cards and vermilion tape, seen from a high angle | 4:5, 1200×1500 | Home §3 sticky photo; Fees card 1 |
| **H08** ★ | Case 1: a compact dosing pump on a white test rig with clear tubing, steel fittings, bright plant room | 2.16:1, 1600×740 | Home §4 tile 1; Work case 1 head; post 2 featured |
| **H09** ★ | Case 2: a large slewing-bearing ring lying on a white floor, a technician kneeling beside it with a tablet (screen unreadable) | 2.16:1, 1600×740 | Home §4 tile 2; Work case 2 head |
| **H10** ★ | Case 3: a row of polished ball valves on white plinths on a trade-fair stand before opening, soft overhead light | 2.16:1, 1600×740 | Home §4 tile 3; Work case 3 head |
| **H11** ★ | Case 4: coated steel sample panels fanned out on a light stone table, a hand turning one to the light, one vermilion folder | 2.16:1, 1600×740 | Home §4 tile 4; Work case 4 head |
| **H12** ★ | The studio: long white room in a converted factory, tall windows, printed boards on the wall (abstract), two people at desks, one walking | 1.05:1, 1000×952 | Home §4 half tile; Studio tile row |
| **H13** ★ | Factory floor wide: a writer with a notebook interviewing a machine operator beside a clean CNC machine, bright hall, lots of light floor | 21:9, 2000×857 | Home §5 floor band (parallax) |
| **H14** ★ | Close desk still life: a notebook with handwriting scribbles (unreadable), a small recorder, a machined bracket, a vermilion pencil, white surface | 2.1:1, 1400×667 | Home §6 "How we write" panel; Fees card 2 |
| H15 | Studio team of four reviewing printed boards laid on a long white table, seen from the side, mixed ages and backgrounds | 3:2, 1500×1000 | Studio head |
| H16 | A brief pack on a white desk: a folder, a small boxed machined part, a printed datasheet (blurred), a vermilion paper clip | 3:2, 1500×1000 | Send a brief head |
| H17 | A short stack of printed letters and a folded single sheet on a light stone desk by a window, a vermilion clip, a mug | 3:2, 1500×1000 | Brief Letter head |
| H18 | A long white pin board with five columns of blank cards and vermilion tape strips, a person placing a card, daylight | 3:2, 1500×1000 | Ninety days head; post 3 featured |

- ★ = home (**14 positions, H01–H14**, ≥ 8 ✔). **Total 18 unique** (12–18 ✔). No repeats inside any page (checked against §4).
- Parallax layers are scaled 1.18 by sp-scroll: keep subjects central in H01–H03 and H13.

---

## 7. Motion and scroll (sp-scroll; picked from stage-a's scroll-effect breakdown)
Copy `pipeline/assets/sp-scroll/` unchanged to `assets/`; enqueue CSS + JS in the head (JS not deferred); CSS also as editor style. Only `sp-*` classes: no scroll listeners, GSAP, AOS, Lenis or jQuery.

| # | Effect | sp-* class | Where | Reference trigger / time / easing | Ours |
|---|---|---|---|---|---|
| 1 | Photos moving against each other | `sp-parallax` | §7.1 | PLAN-B hero halves: opposite translateY 6 %, 1 s, `cubic-bezier(.8,0,.24,1)`, on load (RT(g)) | scroll-linked, three columns at different speeds; floor band |
| 2 | Cards and tiles appearing in sequence | `sp-stagger` (parent) + `sp-reveal sp-reveal--up` (children) | home §2 three cards, §4 six tiles (not the empty cell); Ninety days cards; Fees cards; Notes post cards; Work case panels (one reveal per panel) | PLAN-B has no body reveals (RT(g)); stage-a adds one. Timing borrowed from the reference hero ease: | `--sp-dist: 24px; --sp-dur: .8s`; easing var set to `cubic-bezier(.23,1,.32,1)` (sp default); built-in .12 s steps |
| 3 | Figures counting | `sp-reveal sp-count` | home §3 figures (14, 6, 1, 90) | stage-a (ours), 1.2 s | built-in 1.2 s easeOutCubic |

- **Theme CSS (not sp-*)**, from RT(g): buttons and bars `background-color, color` 0.6 s `cubic-bezier(.3,.74,.5,.93)`; card and tile photo hover `transform: scale(1.05)` 0.6 s same curve (inside `overflow: hidden` figures); FAQ marker rotate 0.3 s. All off under `prefers-reduced-motion`.
- **Header**: static solid stone, sticky. No state class, no listener.
- **Not on**: the hero (no reveal; parallax only), price tables, forms, `details`, legal text, footer, the T3 scroll list.
- `.sp-reveal` count ≤ 60 % of home blocks.

### 7.1 Parallax (required)
| Where | Structure | Moving layer | Foreground (static) | `--sp-par` desktop / mobile | Reference motion |
|---|---|---|---|---|---|
| **Hero columns** (primary) | three Groups `tb-hero__col sp-parallax`, each with a direct `figure > img` | **H01**, **H02**, **H03** | none inside the columns; the headline is on the separate vermilion panel | **6 % / 10 % / 8 %** desktop, **4 % / 6 % / 5 %** mobile (per-column inline style) | PLAN-B halves moving in opposite vertical directions (6 %, 1 s, `cubic-bezier(.8,0,.24,1)`) |
| **Floor band** (home §5) | full-bleed Group `tb-floor sp-parallax`, height 560 (mobile 420), direct `figure > img` | **H13** | white caption card, a sibling positioned over the band (not inside the figure) | **10 % / 6 %** | same idea on a full-width photograph |
| Inner T2 heads | photo half of `tb-head` as `sp-parallax` | H15, H18, H16, H17 | panel text (separate column) | 8 % / 5 % | same |

- Kept on mobile (smaller). Reduced motion, `?sp-static`, no-JS and the editor: no movement.
- **Acceptance**: `check-parallax.mjs` desktop + mobile: parallax Δ ≥ 6 px, 0 under reduced motion; ≥ 3 reveals hidden before entry and final after; nothing transparent at the bottom.

---

## 8. Responsive rules (hard)
- **390 px first screen**: §3 mobile list. **No vertical text, no absolutely positioned labels over text, no horizontal overflow.** The timeline uses an equal 5-column grid on mobile.
- **Price tables (home §7, Fees) at ≥ 782 px**: **full container width** (`width: 100%`, `table-layout: fixed`; 1304 px inside the 1400 panel), columns Item 28 % · Includes auto · Price **9rem**; **price column `white-space: nowrap; text-align: right`**, never clipped (check at 800 and 1280; "€900 per language" must fit: at < 1100 the price column grows to 11rem); `figure.wp-block-table { overflow: visible }` at ≥ 782. Rows 1 px `#DDDDDD`, padding 18 0, no zebra except the row-6 tint, no radius.
- **< 782 px, every table stacks**: each row a block with a 1 px rule bottom, padding 14 0: item (Manrope 700) line 1, includes line 2 (`#6F6E6B`), price line 3 right-aligned nowrap. Column labels as visible `<span class="tb-cell-label">` in the markup (no CSS `content:`).
- Grids: T1 cards 3 → 1 (≤ 781); tile wall 2 → 1 (tiles 4:3 on mobile, title 1.75rem; the empty stone cell is hidden < 782; the half tile becomes full width); §3 sticky media → stacked (photo 4:5 first, `position: static`); §6 two panels → stacked (log list keeps height 360 and its own scroll); CTA band 2 → 1 (stack 2.75rem); footer 4 → 2 → 1.
- T2 inner heads: panel then photo; display stack 2.5rem ls .16em.
- T3 log on mobile: chip and date on line 1, title line 2.
- Header < 1100: Menu overlay; one top menu only.

---

## 9. Similarity to the reference (target ≈ 80 %; numbers from reference-tokens.md)
| Dimension | Reference value (token) | Tsutaeru Bureau value |
|---|---|---|
| Accent | `#C8161D`, bars, chips, buttons, ≈ 3 % (RT(a)) | `#D21C22` (+3 % L), same uses + hero panel; ≈ 6 % page |
| Accent hover | `#E60012` brighter (RT(a)) | `#E23C28` brighter (plan vermilion) |
| Ground | `#EEEEEE` ≈ 45 % (RT(a)) | `#E9E8E6` ≈ 45 % (−2 % L) |
| White panels | `#FFFFFF` ≈ 25 % (RT(a)) | `#FFFFFF` ≈ 28 % |
| Black band | `#000000`, full bleed, ≈ 220 px, ≈ 8 % (RT(a), RT(c)) | `#111111`, full bleed, ≈ 200 px, ≈ 10 % (3 openers + timeline + CTA) |
| Ink / meta | `#111` / `#999` (RT(a)) | `#111111` / `#6F6E6B` (contrast) |
| First-screen saturation | ≈ 78 % pink photo (RT(a)) | 30–38 % (vermilion panel + props), vivid limit 55 % |
| Headline | Open Sans Bold 80 px / 1.375 / 700 / .2em / uppercase, 3 lines (RT(b)) | Manrope 800, 72 px at 1440 (max 80) / 1.2 / .18em / uppercase, 3 lines |
| Sub line | 18 / 38, 600, .1em (RT(b)) | 20 / 32, 700 |
| Opener | 24 / 1 / .1em caps; rule 30 × 2; sub 13 bold / 1.92 (RT(b), RT(f)) | 24 / 1 / 600 / .1em caps; rule 30 × 2; sub 13 / 1.92 / 700 |
| Card title / text | 18 / 32 regular; 12 / 18 (RT(b)) | 20 / 32 / 600; 15 / 24 (legibility) |
| Bar label | 14, uppercase, "+" 16 (RT(b), RT(f)) | 14 / 700 / .05em uppercase, "+" 16 |
| News | head 20 .1em; chip 12 bold .06em; date 15 #999; title 15 / 26 .05em (RT(b)) | same sizes; date `#6F6E6B` |
| Menu / header | 14 bold .05em; header 100 (RT(b)) | 14 / 700 / .05em; header 100, split |
| Gutter / gap | 20 / 20, full-width container (RT(c)) | 20 / 20, container 1400 |
| Service cards | 3 × 453, photo 453 × 326 (1.39:1), padding 40 20, bar 413 × 45 inset 20 (RT(c)) | identical |
| Opener padding | ≈ 70 top / 34 bottom (RT(c)) | 70 / 34 |
| Tiles | 690 × 320 (2.16:1), dim ≈ 55 %, caption at left 20 % (RT(c), RT(e)) | 690 × 320, dim .45 overlay, caption at x 138 |
| News panel | 690 wide, white, 1 px `#DDD` rows, outlined pill scrollbar 12 px (RT(c), RT(d)) | identical, list 420 high |
| Radius / shadow | 0 / none (RT(d)) | 0 / none |
| Decoration | rule 50 × 3 under headline; 30 × 2 opener rule; "+" before bar labels; chip 142 × 24 (RT(f)) | identical (headline rule left-aligned on the panel, not centred: beside-photo composition) |
| Hero layout | two abutting photos 50/50, headline over the seam (RT(e)) | plan: vermilion panel 36 % abutting three photo columns 64 %, timeline foot |
| Photos | bright documentary + saturated studio hero (RT(e)) | high-key documentary throughout, red only in props |
| Hero motion | halves opposite translateY 6 %, 1 s, `cubic-bezier(.8,0,.24,1)` (RT(g)) | columns parallax 6 / 10 / 8 % |
| Button / hover | background 0.6 s `cubic-bezier(.3,.74,.5,.93)`; photo scale 1.05 0.6 s (RT(g)) | identical |
| Header on scroll | transparent → solid light bar, 0.4 s (RT(g)) | solid stone from the start (static; reason in KV 6) |
| Footer | white, logo left, underlined link columns, outlined button group, address (`ref/scroll-planb-2700.png`) | white, mark left, underlined link columns, outlined "+ Send a brief" group, address, hours, newsletter |

Our own content: all photographs, copy, client names, people and the wordmark. No PLAN-B images, logo, text or layout files.

---

## 10. Forms (form contract v1: `steps/form-contract-v1` exists)
Read `pipeline/assets/forms/README.md`. Copy `shippress-forms.php` unchanged to `inc/`, the forms CSS and editor JS unchanged to `assets/`; `require` in functions.php. Patterns stay literal block markup with a small PHP island for `shippress_form_slot`.
- **No form on the home first screen. No `sp-reveal` on any form or its wrapper.**
- **Contact (`/send-a-brief/`)**: left white panel (690, padding 40 38) under the T4 opener, heading "Tell us about the part" (Manrope 700 1.25rem ls .1em uppercase) + one line. Slot: `shippress_form_slot( kind: contact, fallback: … )`. Fallback (buffered literal markup, unchanged when a plugin form appears): red rectangular button 240 × 56 "**+ Email the brief**" (`wp-element-button`, `href="mailto:brief@tsutaeru-bureau.example?subject=<forms_contact_subject>"`) + one line `forms_contact_note`: "Opens your email app. Tell us the product, the date of your fair or launch, and attach the datasheet." Never links to /send-a-brief/ or /contact/.
  - Recommended CF7 / WPForms fields (readme only): name*, work email*, company*, product or part*, what you need (select: Campaign boards / Landing page / Spec-to-story sheets / Ninety-day campaign / Not sure yet)*, target date (fair or launch), budget (select: under €5,000 / €5,000–10,000 / €10,000–20,000 / over €20,000), message*, consent* ("Tsutaeru Bureau may reply to me about this brief"), submit "+ Send the brief". Redirect to /thanks/ is the site owner's plugin setting (documented in the readme).
- **Newsletter (`/brief-letter/`)**: standalone page. Slot inside the ink panel (dark tokens): `shippress_form_slot( kind: newsletter, email: letter@tsutaeru-bureau.example, label: forms_email, submit: forms_subscribe, notice: forms_mail_notice, subject: forms_mail_subject )`. Fields: email* (`type=email`, required) + submit + visible notice. Never an alias of /notes/.
- **Footer (every page, including the home)**: the same newsletter slot on white (light tokens). The home has no other form (§9 CTA band is a button).
- **Plugin order** (shared helper): newsletter MailPoet (explicit id) → MC4WP; CF7 / WPForms only with an explicit newsletter form id, never the contact form. Contact kind: CF7 → WPForms. Without plugins: email field + submit (native mailto POST with the entered address) + the notice; it never claims success.
- **Tokens** (style.css → `--sp-form-*`, scoped to CF7, WPForms, MailPoet, MC4WP, Jetpack / `.wp-block-form` and `.sp-newsletter-fallback`; no global input/form selectors):
  - **Light** (white footer, white contact panel): accent `var(--wp--preset--color--accent)` #D21C22, on-accent #FFFFFF; surface #FFFFFF; text #111111; **radius 0**; border 1px #8A8A88, hover #111111; field height 50, Public Sans 1rem; labels Manrope 700 .8125rem uppercase ls .1em ink; submit red rectangle h 50, "+" + label Manrope 700 .875rem ls .05em, hover #E23C28 (0.6 s); **focus** 2px solid #111111 outline, offset 2px (not red, so it never reads as an error); checkbox/radio `accent-color: #D21C22`; **error**: 2px border #A3121A + message below in #A3121A with a "!" prefix in markup (colour is not the only signal); **success**: panel #F6F5F3, 3px #111111 left rule, ink text; disabled opacity .5.
  - **Dark** (`.tb-dark`: Brief Letter ink panel, and any ink section): surface #1D1D1D; text #FFFFFF; border rgba(255,255,255,.5), hover #FFFFFF; labels #E9E8E6; accent #FFFFFF / on-accent #111111 (white rectangle submit, as the hero button); focus 2px #FFFFFF offset 2; error #FF9A8F; success text #FFFFFF on #2A2A2A with a 3px #FFFFFF left rule.
  - Check input, textarea, select, checkbox/radio, submit, focus, error and success on light and dark grounds at 390 px and desktop (real CF7 smoke test; do not submit).
- **i18n semantic keys** in `inc/i18n/en.php` (extract with `L10N_SEMANTIC=1`; all five locales en, zh-TW, ja, fr, de as local rewrites, not literal translations; translate the dynamic block attributes too, not just visible pattern text):
  | Key | English | French | German |
  |---|---|---|---|
  | `forms_email` | "Work email" | "E-mail professionnel" | "Geschäftliche E-Mail" |
  | `forms_subscribe` | "+ Join the Brief Letter" | "+ Recevoir la Brief Letter" | "+ Brief Letter abonnieren" |
  | `forms_mail_notice` | "This opens your email app. Send the message to ask for the Brief Letter; you are not subscribed yet." | "Votre messagerie va s'ouvrir. Envoyez le message pour demander la Brief Letter ; vous n'êtes pas encore inscrit." | "Ihr E-Mail-Programm öffnet sich. Senden Sie die Nachricht, um die Brief Letter anzufordern; Sie sind noch nicht angemeldet." |
  | `forms_mail_subject` | "Brief Letter request" | "Demande de Brief Letter" | "Anfrage Brief Letter" |
  | `forms_contact_subject` | "New brief for Tsutaeru Bureau" | "Nouveau brief pour Tsutaeru Bureau" | "Neues Briefing für Tsutaeru Bureau" |
  | `forms_contact_note` | "Opens your email app. Tell us the product, the date of your fair or launch, and attach the datasheet." | (local rewrite) | (local rewrite) |
  | `contact_email` | "+ Email the brief" | "+ Envoyer le brief" | "+ Briefing per E-Mail" |
  - zh-TW and ja: natural local rewrites of the same meaning (Traditional Chinese for Taiwan, Japanese business register); the notice must say plainly that the mail app opens and that the visitor is not yet subscribed. The newsletter name "Brief Letter" stays Latin.

---

## 11. Home acceptance checklist (stage 1, en, `?sp-static` for shots)
- [ ] **Header**: 100 px sticky solid stone, split: Service · 90 days · Proof | centred mark + wordmark | Log · Fees · FAQ · language · red "+ Send a brief". One menu. All anchors resolve to existing ids.
- [ ] **Hero = product-grid / beside-photo / timeline**: vermilion `#D21C22` panel x 0–520 abutting **three equal photo columns H01 H02 H03** (0 gap, 0 radius) x 520–1440; no text over any photo; not full-bleed.
- [ ] **T2**: "GOT A / BRIEF / READY?" Manrope 800 uppercase ls .18em, 3 lines, white; 50 × 3 rule; tagline; white rectangular "+ Send a brief" button.
- [ ] **Timeline foot**: ink band y 770–900, caption + link, 1 px line, 5 vermilion squares Day 0 / 14 / 30 / 60 / 90 in a proportional grid (equal on mobile), labels visible.
- [ ] **First screen**: saturation ≤ 55 % (`check-first-screen.py --max 55`; expected 30–38 %); no table, form or search; KV items 1–6 visible.
- [ ] **§2 T4 + T1**: ink opener "SERVICE" + 30 × 2 rule + sub-label; three white cards 453 wide on stone, 20 px gaps, photo 1.39:1 flush, **solid red 45 px "+" bars** inset 20.
- [ ] **§3**: sticky H07 left; white panel right with 3 chip-led paragraphs and 4 counted figures (14 · 6 · 1 · 90). No vertical timeline or step grid.
- [ ] **§4**: opener "PROOF"; 4 dimmed 690 × 320 case tiles (H08–H11) with caps titles and red "+ Read the case" buttons; ink tile; half tile H12; **empty stone cell**.
- [ ] **§5**: full-bleed H13 band moving (parallax 10 %), static white caption card.
- [ ] **§6**: "How we write" panel (H14, 3 paragraphs, 7 names) beside the **T3 log**: 6 rows, red 142 × 24 chips, grey dates, 1 px rows, **fixed 420 px list with outlined pill scrollbar**.
- [ ] **§7**: opener "FEES"; full-width price table items 1–6 exactly as §0, price column nowrap right, not clipped at 800 / 1280; red bar "+ SEND A BRIEF".
- [ ] **§8**: FAQ, 6 `details`, red "+" markers in markup.
- [ ] **§9**: ink CTA band, "ONE / BRIEF / IS ENOUGH." 4.25rem stack, red button; no form.
- [ ] **§10 footer**: white, underlined link columns, outlined button group, hours/address from §0, **Brief Letter newsletter slot** (email + submit + notice, light tokens).
- [ ] **Words**: ≥ 250 English words (≈ 900) and ≥ 3 narrative paragraphs.
- [ ] **Images**: 14 unique home images (≥ 8); no legible text, logos or brand marks; 0 cut-outs; each ≤ 300 KB.
- [ ] **390 px**: no overflow; no vertical or absolutely positioned labels over text in the first screen; panel → photo row → equal-grid timeline; tables stacked.
- [ ] **Fonts**: theme.json fontFace (Manrope, Public Sans, Noto Sans TC / JP subsets); editor = front end; `inc/editor-lang.php` present. No serif anywhere. Largest size ≥ 4.25rem.
- [ ] **Motion**: no reveal in the hero, tables, forms, `details`, T3 list; hero columns + floor band parallax; reduced motion / no-JS show everything; `check-parallax.mjs` passes desktop + mobile.
- [ ] **Fragments**: every `#…` link (`#top`, `#service`, `#ninety`, `#proof`, `#log`, `#fees`, `#faq`, `#brief`, `/work/#case-N`, `/fees/#fee-N`) points to an existing id.
- [ ] `pattern_source.py` passes; `auto-gates.mjs … en … 1 1` gives pass=true.
