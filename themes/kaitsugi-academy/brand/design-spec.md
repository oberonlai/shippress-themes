# Kaitsugi Academy — design spec (stage 1, binding for build)

Row b56-1 · type **landing** (track course, page_structure landing-longform) · archetype split-screen · nav top-bar · palette_energy **vivid** (cobalt #1246FF) · font_direction **sans** (Manrope / Figtree, CJK Noto Sans TC / JP) · **Imagery: photo** (documentary, high-key real photography, STYLE in §8).
Reference (primary): https://weathernews.jp/ — screens `brand/ref/wn-first.png` (first screen 1440×900), `brand/ref/scroll-wn-900.png`, `scroll-wn-1800.png`, `scroll-wn-2700.png`. No secondary reference.
Tokens: `brand/reference-tokens.md`, cited as `tok(a)…tok(g)`; pixel values read from the screenshots are cited as `shot(wn-first)` etc. at 1440 wide.
Industry: an in-person **procurement negotiation course for in-house buyers**, taught as table exercises: twelve buyers sit at a role-play table with a scenario pack, a supplier player and a finance seat, negotiate in three timed rounds and get a written debrief. Landing theme: home is one long conversion page with an anchor menu and ONE repeated action, **Book a table** (→ `#book` on home and → `/booking/`). It is not an online course: no Tutor LMS, no WooCommerce checkout (theme declares WooCommerce-compatible only; booking = form slot + mailto).

---

## 1. Signature techniques (borrowed, must be obvious)

### T1 — Data chips pinned on the scene → seat chips pinned on the table photo (weathernews.jp, `shot(wn-first)` map, tok(e))
- **Reference:** on the 490×490 blue forecast panel, eleven white chips (~52×72, radius 3, white ~85% opacity, 1px light border, no shadow) are pinned on cities at hand-set positions and different heights. Each chip = 3–4 stacked cells: a place-name label strip (11px/700), a 52×52 pictograph cell (solid orange sun / grey cloud), a hi/lo row (red / blue numbers 13px/700), a bold percentage row. Some chips touch or overlap the panel edge.
- **Ours:** 4 **seat chips** pinned on the seats of the role-play table photo (img01). Chip 96×118 at ≥1024px: `background: rgba(255,255,255,.88)`; `border: 1px solid #D6DDF0`; `border-radius: 4px`; no shadow; overflow hidden. Cells top→bottom:
  1. label strip 22px, `#FFFFFF`, Figtree .6875rem/700 caps ls .08em #0B1230, centred: `BUYER` / `SUPPLIER` / `FINANCE` / `COACH`;
  2. picto cell 48px, solid fill (BUYER #F0960A, SUPPLIER #1246FF, FINANCE #F0960A, COACH #1246FF) with a 28px white line-icon (inline SVG, stroke 2px, no text): price tag / truck / calendar / stopwatch;
  3. position row 24px, Manrope .8125rem/800, tabular nums: opening value in vermilion #D81E0B, a slash in #8A93A8, walk-away in cobalt #1246FF;
  4. bold row 24px, Manrope .875rem/800 #0B1230.
  Chip texts (Table 07, round 1): BUYER `−6 / −2%` · `Net 60`; SUPPLIER `+9 / +4%` · `MOQ 20 t`; FINANCE `Q2 / Q3` · `€1.2M cap`; COACH `45 / 15` · `min`.
- **Where on home:** (a) hero, KV2 (§2/§3); (b) `#seats` — the same four chips on img03 at round 2 values (stagger rise); (c) the parallax band — three enlarged chips (160×196) carry the fixed numbers (sp-count).
- **Shape / ratio / position / contrast (not to dilute):** stacked cells with a SOLID saturated picto cell (amber or cobalt, never pale or outlined); white translucent body; radius 4 (not pills, not rounded cards); hand-set, uneven heights (never a tidy row or grid on desktop); **chip 1 (BUYER) crosses the photo's left edge** onto the pale brief panel by 28px. Chips are a separate static overlay, never inside the parallax layer.
- **Inner pages (≥4):** every inner page head photo carries 2 seat chips with that page's own values (texts in §5): about, exercises, schedule, fees, coaches, cases, faq, booking, newsletter.

### T2 — Dated day-tab row fused to the media module (weathernews.jp, `shot(wn-first)` y229, tok(d))
- **Reference:** eight day tabs in one row directly on top of the map + bulletin module (740px wide, each ~93×37): day number 15px/700 + weekday superscript 11.25px; active tab flat charcoal #3B434B with white text, radius 6px 6px 0 0, sitting flush on the panel (no gap); inactive tabs no fill, dark text; Saturday label blue, Sunday label red. Click swaps map and bulletin instantly.
- **Ours:** eight **session-date tabs** across the full width of the hero module (1240px at 1440 → 8 × 155px), height 44px, flush on the module (0 gap). Each tab: day numeral Manrope 1.0625rem/800 + weekday Figtree .6875rem/700 raised (`vertical-align: super`), plus a second line in .6875rem/500 `#5A6478` with the format (`One-day`, `Taster`, `Intensive`). Active (first) tab #3B434B fill, #FFFFFF text, `border-radius: 6px 6px 0 0`; inactive #FFFFFF with #303030 text, 1px #E3E8F2 bottom border; Saturday numeral + weekday #1246FF, Sunday #D81E0B. Tabs are **links** to the dated rows of `#tables` (`#t-0114` …), hover background #F0F3F9 `.2s ease-in-out` (tok(g)); no JS swap, no scroll listener. Dates in §7.
- **Where on home:** hero (dates); `#seats` (`Round 1 · Round 2 · Round 3`, Round 2 active, fused to the photo); `#tables` (`January · February · March`, January active, fused to the schedule list).
- **Not to dilute:** dark filled active tab with 6px top corners touching the module (not an underline tab, not a pill); weekend tints; a single row, never wrapped at ≥1024px.
- **Inner pages (≥4):** every inner page head carries a tab row of sibling pages fused to the head module — `Exercises · Schedule · Fees · Coaches · Cases · FAQ · Book a table`, current page active (about/newsletter show the row with no active tab).

### T3 — Pale bulletin panel flush to the media + amber attention strip (weathernews.jp, `shot(wn-first)`, tok(a)(d)(f))
- **Reference:** a #F0F3F9 bulletin panel (250×490, radius 0) flush against the map's right edge: bold dark headline (~17px/700) + a 14-line paragraph. Above the module a full-width pale strip (#F0F3F9, 39px tall, radius 100px) holding an orange pill (#F0960A, radius 100, "attention") and an underlined orange link.
- **Ours:** the hero's **left half is a #F0F3F9 brief panel, radius 0, flush against the photo frame (0 gap)** holding the academy name and the brief of the next table (§3). Above the tab row: **notice strip**, container width, 40px, #F0F3F9, radius 100px, padding 0 8px; inside an amber pill `Next table` (#F0960A fill, #0B1230 text Figtree .75rem/700, 26px tall, padding 0 12px, radius 100px) and a link `Thu 14 Jan 2027 · Table 07 · 4 of 12 seats left` in Figtree .875rem/700 **#A65500** with a 2px #F0960A underline (offset 3px) → `#t-0114`.
- **Where on home:** hero (brief panel + strip); `#scenario` (the narrative sits in a pale bulletin panel flush to img02); `#faq` (questions on a pale panel, reference area-list panel `shot(scroll-wn-1800)` radius 8).
- **Not to dilute:** panel touches the media with no gap and no radius; the strip is a full pale pill with an amber pill inside (not a toast, not a banner image); amber appears only as pill / link underline / picto cell.
- **Inner pages (≥4):** every inner page head = notice strip (that page's own notice, §5) + tab row + pale panel (H1 + lead) flush to a cobalt-framed photo with 2 seat chips.

Support (borrowed, not counted): cobalt full-width menu bar with white bold labels, a darker top gradient on the active item and a white triangle caret per item (tok(f)); quick-link chip rail on a pale band cut at the right edge (tok(f)) → our **skills rail**; white "more" pill with a circled arrow (tok(f)); 3-across news cards, 1px border, radius 4, gap 10 (tok(c)(d)).

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** weathernews.jp opens on a white page under a saturated deep-blue menu bar (#0C419A) and a pale quick-link rail. An amber "attention" pill in a pale strip announces one thing. Below, the national forecast module: eight dated day tabs fused to a 490×490 **blue-gradient map panel** (#006EB9 → #004EB2 → #001ED0) with **white data chips pinned on the cities** (pictograph, hi/lo, %), and a **pale bulletin panel flush against it** with a bold headline and a paragraph of the forecaster's call. Story: *before you go out, read the conditions — the map is the evidence, the bulletin is the call, the tab is the day.* Signature motion: the day tab swaps map + bulletin instantly; on scroll the header collapses (menu bar `translateY(-100%)`, opacity 0, .3s ease-in-out, delay .3s) and the top row keeps a shadow; hovers fade .2s ease-in-out. No reveal, no parallax (tok(g)).

**(2) Our transformation (same scene logic, same composition of module + chips + tabs + bulletin, image type photo as the plan row requires).** *Before you walk into a supplier meeting, read the table.* The map becomes a **documentary photograph of a role-play negotiation table** seen at a ¾ high angle (two buyers on one side, one supplier player opposite, term sheets, one open laptop, a cobalt folder) inside a **cobalt-gradient frame** (the reference's blue panel). The city chips become **seat chips pinned on the seats** — each seat's opening position and walk-away, exactly the hi/lo reading of a forecast. The day tabs become the **eight dated table exercises** of the winter term; the active tab is the next table. The bulletin becomes the **brief panel** on the left (hero_text beside-photo): academy name, promise, and the brief of Table 07. The amber attention strip announces the next table and its seats; the **booking bar** (hero_footer) books it. Story: *read the position before you sit down.* Motion: the photo drifts at 8% behind the static chips (sp-parallax), the header keeps the reference's fixed-state shadow, tab hover fades .2s; below the fold the same chips rise with stagger on the round-2 photo.
The reference's map is a data illustration; we keep the row's **real photography** and keep "data pinned onto a scene" — that is the concept, and it is fully preserved.

**(3) KV checklist — all six implemented and visible in the first screen at 1440×900 and 1280×800 (390px handling in §6).**

| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Blue-gradient forecast map panel, 490×490, radius 0 | Role-play table photo inside a cobalt-gradient frame (`linear-gradient(180deg, #1246FF 0%, #004EB2 55%, #001ED0 100%)`), radius 0, white caption `Table 07 — round 1` on the frame top strip | hero module, right 50% (620×560 at 1440) | `sp-parallax` on the photo, `--sp-par: 8%` (mobile 5%) | img01 hero-table |
| 2 | White data chips pinned on cities (label / picto / hi-lo / %) | Four seat chips BUYER / SUPPLIER / FINANCE / COACH pinned on the seats, chip 1 crossing the photo's left edge | over the photo at hand-set positions (§3) | static in the hero (no reveal); stagger rise only in `#seats` | (on img01) |
| 3 | Eight dated day tabs, charcoal active tab 6px top corners, Sat blue / Sun red | Eight session-date tabs 14 Jan – 28 Jan 2027, #3B434B active, Sat cobalt, Sun vermilion | top edge of the hero module, full module width | hover fade .2s ease-in-out; links to `#tables` rows | — |
| 4 | Pale bulletin panel flush to the map: bold headline + paragraph | #F0F3F9 brief panel flush to the photo frame: eyebrow, H1 `Kaitsugi Academy`, promise, Table 07 brief | hero module, left 50% | none | — |
| 5 | Amber attention pill in a pale strip, underlined amber link | `Next table` amber pill + `Thu 14 Jan 2027 · Table 07 · 4 of 12 seats left` link | strip between header and tabs | none | — |
| 6 | Saturated deep-blue menu bar, white bold items, darker active gradient + caret | #0C419A anchor menu bar 44px, white 1rem/700 items, active item `linear-gradient(rgba(0,0,0,.33), rgba(90,90,90,0))`, white 8px caret | header, full bleed | sticky header with the reference's fixed-state shadow (CSS only) | — |

Plus the mandated **booking bar** (hero_footer) under the module (§3). Not used: the reference's search box (no search in the first screen), its ads and side column, its live-video strip.

---

## 3. First screen composition

**hero_composition = split-photo-right · hero_text = beside-photo · hero_footer = booking-bar · hero_fingerprint = split-photo-right/beside-photo/booking-bar**

- **split-photo-right:** container 1240px (tok(c) 1070 content scaled to our 1240 grid; side column of the reference dropped — no sidebars). Hero module = grid `1fr 1fr`, gap 0, `height: clamp(420px, calc(100vh - 340px), 560px)` (1440×900 → 560; 1280×800 → 460). **Right cell = photo frame**: background the KV1 gradient, padding 48px 16px 16px; top strip of the frame (48px) carries the white caption `Table 07 — round 1` (Manrope 1.25rem/800 #FFFFFF, left 20px, like the reference's white "today" label on the map). Under it the photo box (img01, `object-fit: cover; object-position: 50% 45%`, radius 0) = the `sp-parallax` container (`overflow: clip`, img direct child). The photo fills its cell; no text on the photo except the seat chips.
- **Seat chips (KV2)**: a sibling overlay `.ka-seats` absolutely positioned over the whole module (not inside the clipped photo box), `pointer-events: none`. Positions as % of the photo box (left / top of chip): BUYER −28px from the photo's left edge / 56%; FINANCE 28% / 22%; SUPPLIER 62% / 12%; COACH 76% / 60%. The generated img01 must have seats at roughly those places (prompt in §8). At 1024–1279px chips shrink to 84×104 (cells 20/42/21/21).
- **beside-photo:** **left cell = brief panel** #F0F3F9, radius 0, flush to the frame, padding 40px 48px, flex column, `justify-content: space-between`:
  - eyebrow `PROCUREMENT NEGOTIATION · TABLE EXERCISES FOR IN-HOUSE BUYERS` Figtree .75rem/700 caps ls .12em #1246FF;
  - H1 `Kaitsugi Academy` Manrope 800 `clamp(2.75rem, 5vw, 4.5rem)` / 1.0, ls −.02em, #0B1230 (two lines at 1440);
  - promise Manrope 1.375rem/700 lh 1.35 #0B1230: `Read the position before you sit down.`;
  - bulletin head (reference headline) Figtree 1.0625rem/700 #101010: `Table 07 · A 9% resin price-increase letter`;
  - bulletin paragraph Figtree .9375rem/1.6 #303030, ≤45 words: "Your packaging supplier has written to raise resin prices by nine percent from March. You hold the buyer's seat with a finance colleague and a budget cap. Three rounds of forty-five minutes, one supplier player, one coach with a stopwatch."
- **booking-bar:** directly under the module, gap 16px, container width, height 72px, background #1246FF, text #FFFFFF, radius 0. Cells separated by 1px `rgba(255,255,255,.28)`: `NEXT TABLE` (Figtree .6875rem/700 caps ls .14em, #C9D6FF) + `Thu 14 Jan 2027 · 09:30–17:00` (Manrope 1rem/800); `SEATS` + `4 of 12 left`; `FORMAT` + `One-day table exercise · €890`; right-flush button `Book a table →` #F0960A fill, #0B1230 text, Figtree .9375rem/700, 48px tall, padding 0 28px, radius 100px (the reference's attention pill shape), → `#book`.
- **Header (top-bar)** (tok(c)): top row 56px white: left mark (24px SVG: three stacked cells, top white with 1px border, middle #1246FF, bottom #F0960A — a tiny seat chip) + wordmark `Kaitsugi Academy` Manrope 1.25rem/800 #0B1230; right `Next table · Thu 14 Jan` Figtree .8125rem/600 #5A6478 + compact button `Book a table` (#1246FF fill, white, 40px, radius 100px). Then the **menu bar** 44px full bleed #0C419A: anchor links `Scenario · Seats · Tables · The day · Fees · Coaches · FAQ` Figtree 1rem/700 #FFFFFF, items evenly spaced across 1240 (≈ 177px each), each with an 8px white solid triangle caret at right (CSS border triangle, `content: ""`); the active/hovered item gets the reference gradient. Whole header `position: sticky; top: 0`, with `box-shadow: 0 2px 4px rgba(0,0,0,.15)` (the reference's fixed state — static, no scroll listener). Only one menu.
- **Notice strip (KV5)** 16px under the header, then tabs 12px under the strip.
- **Heights:** 1440×900: 100 (header) + 16 + 40 (strip) + 12 + 44 (tabs) + 560 + 16 + 72 = **860px** ✓. 1280×800: 100 + 68 + 44 + 460 + 88 = **760px** ✓ (brief paragraph wraps to 4–5 lines at 1280; if it overflows the panel, the module grows — never clamp text away).
- **Saturated pixels (s>0.5, v>0.35):** menu bar 1440×44 + frame ~66k px + booking bar 1240×72 + amber pills/chip cells ≈ **18–22%** of 1440×900 (reference 19%); hard cap 55% (vivid). Never flood the page blue.
- Hero has **zero** `.sp-reveal`; only `sp-parallax` on the photo.

---

## 4. Home blocks (order, purpose, layout, photos, copy)

Grounds alternate white / #F0F3F9 like the reference's pale panels on white. Section H2: Manrope 800 `clamp(1.75rem, 3vw, 2.5rem)` / 1.15 #101010, preceded by a cobalt eyebrow (.75rem/700 caps ls .12em).

| # | Block (anchor) | Ground | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|---|
| 1 | Hero | white | identity, KV, action | §3 | img01 | H1, promise, brief, bar |
| 2 | Skills rail | #F0F3F9 band 64px | what you practise (reference quick-link rail) | one row of white chips (radius 5, `box-shadow: 0 1px 2px rgba(0,0,0,.15)`, 40px tall, padding 0 14px, 18px cobalt line picto + label Figtree .875rem/700 #1246FF), gap 6px, starts at container left and is **cut at the right viewport edge**, `overflow-x: auto`, no reveal on chips. Chips (not links): Opening anchor · Walk-away point · Concession ladder · Should-cost sheet · Index clause · Payment terms · Volume tiers · Silence · Second offer · Debrief note | — | 10 labels |
| 3 | `#scenario` Why a table | white | narrative (≥3 paragraphs) | grid 7/5, gap 0: left = pale bulletin panel (#F0F3F9, padding 48px) with H2 `A spreadsheet and a hope is not a position` + 3 paragraphs Figtree 1.0625rem/1.75; right = img02 4:5 flush to the panel (T3) | img02 | 240 words |
| 4 | `#seats` The four seats | white | explain the chips | grid 7/5: left = tab row `Round 1 · Round 2 · Round 3` (Round 2 active) fused to img03 (3:2) in the cobalt frame (padding 12px) with the 4 seat chips at round-2 values (BUYER `−4 / −2%` · `Net 45`; SUPPLIER `+6 / +4%` · `MOQ 15 t`; FINANCE `Q2 / Q3` · `€1.15M`; COACH `45 / 30` · `min`), chip group `sp-stagger`, each chip `sp-reveal sp-reveal--up`; right = H2 `Four seats, four positions` + 4 rows (1px #E0E0E0 bottom border, 20px padding): 40×40 picto cell (same colour as chip) + seat name Manrope 1.125rem/800 + 2 lines | img03 | 4 × 35 words |
| 5 | `#tables` Winter term | #F0F3F9 | the eight dated tables (T2) | container: H2 `Eight tables this winter`; tab row `January · February · March` fused to a white list panel; 8 rows (id `t-0114` …), each 72px: date cell 96px (numeral Manrope 1.75rem/800 + weekday .6875rem sup, Sat cobalt / Sun vermilion), table no. + scenario (Manrope 1.0625rem/800), format (.875rem #5A6478), seats left `4 of 12` (Manrope 800 #1246FF), link `Book →`. A schedule list built as a table (see §6 responsive). February/March tabs link to `/schedule/` | — | 8 rows |
| 6 | `#day` The table day | white | how one day runs (3 rounds, not a timeline) | 3 cards across, gap 10px (tok(c)), card #FFFFFF, 1px #E0E0E0, radius 4, photo 4:3 on top (radius 4 4 0 0), body padding 16px 20px 20px: time label in an amber-outlined pill (1px #F0960A, #A65500 .75rem/700, radius 100) `09:30 – 11:00`, title Manrope 1.25rem/800, 45 words. Cards: Prep & round 1 · Rounds 2 and 3 · Debrief. Parent `sp-stagger`, cards `sp-reveal--up` | img04, img05, img06 | 3 × 45 + 50 intro |
| 7 | Parallax band | — | breath + fixed numbers | full-bleed Group `sp-parallax` (`--sp-par: 10%`, mobile 6%), height 64vh (min 440px, max 620px), img07 layer; foreground (outside the layer): container, three enlarged seat chips (160×196, same cell structure, picto cells cobalt/amber/cobalt) bottom-left, gap 16px: `12` seats per table · `3` rounds per day · `45` minutes per round (numbers Manrope 2.5rem/800 with `sp-count`), label strip caps. No headline on the photo | img07 | 3 figures |
| 8 | `#fees` Fees | white | 6-row price list | H2 left with amber pill label `FEES`; full-width table (container 1240 = 100%), §6/§7; note line under it (payment, cancellation) + white "more" pill `Book a table →` (tok(f): white, radius 100, `box-shadow: 0 1px 4px rgba(0,0,0,.18)`, circled arrow) | — | table + 45 words |
| 9 | `#coaches` Coaches | #F0F3F9 | people | grid 5/7: left img08 lead portrait 4:5 in the cobalt frame (padding 12px) with one seat chip pinned at its lower-left edge (`COACH` · picto stopwatch · `since 2017` · `Lead`); right H2 `The people at the table`, 2 paragraphs (Mireille, 110 words), then a **2-column roster grid** (reference weather-menu grid `shot(scroll-wn-1800)` right column): 6 cells 64px each, 1px #E0E0E0 borders, 28px picto (cobalt) + name Figtree 1rem/700 #1246FF + role .8125rem #5A6478; below the grid img09 3:2 (supplier player at work), radius 0 | img08, img09 | 180 words |
| 10 | `#cases` Case tables | white | 3 anonymised cases (proof without claims) | header row: H2 left + white "more" pill right `All cases →` (reference "see more" pill); 3 cards as #6 (photo 16:9 top, title Figtree 1rem/700 lh 1.6, date .8125rem #808080 at foot — reference news card `shot(scroll-wn-900)`), parent `sp-stagger` | img10, img11, img12 | 3 × 30 words |
| 11 | `#faq` Questions | white | objections | pale panel #F0F3F9 radius 8 padding 32px (reference area list panel); 6 `<details>` rows, 1px #DDE3EF separators, summary Figtree 1.0625rem/700, `+` drawn with CSS borders | — | 6 × 40 words |
| 12 | `#book` Book a table | #0B1230 (ink) | final action + waitlist | H2 `Take a seat at Table 07` #FFFFFF; the booking bar repeated (cobalt, identical cells/numbers); below it 2 cols: left 60 words + mailto line `tables@kaitsugi-academy.example` and link to `/booking/`; right "Waitlist for spring tables" newsletter slot (dark tokens §10) with 1 line: "One email when the spring term opens. Nothing else." | — | 90 words |
| — | Footer | #F0F3F9 | inner pages | 4 cols: mark + wordmark + address + hours; Academy (about, exercises, schedule, fees, coaches); Read (cases, notes, faq); Book (booking, waitlist, privacy, terms). Copyright .75rem. Link to waitlist page, no form in footer | — | — |

Home English words ≥ 600 (target 720); narrative paragraphs ≥3 (`#scenario` 3, `#coaches` 2).
**Image positions on home: img01, 02, 03, 04, 05, 06, 07, 08, 09, 10, 11, 12 = 12 positions, 12 different files.**
`.sp-reveal` used in #seats (chips), #day, #cases, plus `sp-reveal--up` on #scenario panel and #coaches roster → 5 of 12 blocks ≤ 60%. Hero 0.

### Comparison with recent home orders

| Theme | Home order | Kaitsugi difference |
|---|---|---|
| Genko Coach | diagonal-split hero + info bar → drawer essay → tab-row cards bleeding right → fees → parallax sheet band → 4-column method → coach hairline rows → notes cards → FAQ → stone book band | our hero is a fused tab + panel + framed-photo module with pinned chips; no bleeding card row, no 4-column method, no U-window; our tabs are dated/round tabs fused to media, not a walking section tab head |
| Naibu Forum | framed-window hero + stats → offset intro → masonry notice feed → tonal join cards → 3-col ring ledger → 4-chapter portrait strip → daily routine → parallax band → stories → FAQ → newsletter + apply | no masonry, no ring ledger, no portrait strip; our "day" is three bordered cards; our band carries data chips, not a quote |
| Kukan Studio | booking-bar hero → why narrative → night site-walk strip → 4-step day on lavender → 5×2 fixture tiles → fees → parallax floor band → notes rows → FAQ → night book band | Kukan's bar sits under a full-bleed image; ours is under a split module with text beside the photo; no night/dark strip mid-page, no tile grid, no 4-step band; our only dark block is the final ink #book |
| Saiyo Partners | split hero + logo bar → case wall with counts → charcoal statement band → 3 abutting service tiles → parallax voice band → 4 phase columns → fees → team split → journal + newsletter → charcoal ENTRY | no logo bar, no statement band, no voice card on parallax, no phase columns; our second block is a chip rail and our structure is driven by chips/tabs/panels |

Reason it is not alike: the page is built from the forecast-portal grammar — **pinned data chips, dated tabs fused to media, pale bulletin panels flush to blue frames, a cobalt menu bar and amber attention pills** — none of the four uses chips on photos, fused dated tabs or a bulletin-panel split.

---

## 5. Inner pages (≥8) — slugs identical in all five locales

**Page head (all inner pages except notes/single/archives/legal):** notice strip (page notice) → sibling tab row (T2) → head module height 400px desktop: pale panel left 50% (eyebrow, H1 Manrope 800 `clamp(2.25rem, 4vw, 3.25rem)`, lead 1.125rem ≤40 words) flush to cobalt-framed photo right 50% (frame padding 40px 12px 12px, white caption on the frame strip) with **2 seat chips** (T1). Every page ends with the booking bar (cobalt, same numbers) — except privacy/terms/thanks.

| Page (slug) | Standard role | Key content | Head image · caption · 2 chips | Notice strip |
|---|---|---|---|---|
| The academy (`about`) | about | founded 2017, why tables not slides, Harbour Hall room, principles (no outcome promises, no real supplier data without NDA, scenarios fictional or anonymised), address & hours | img13 · `Harbour Hall, room 3` · `FOUNDED · 2017`, `SEATS · 12` | `Visits on table days by appointment` |
| Table exercises (`exercises`) | — | the 4 public formats + private team table + scenario build, who each is for, what you bring, what you get (scenario pack, debrief note); the 4 seats explained | img05 · `Round 2` · BUYER `−4 / −2%`, SUPPLIER `+6 / +4%` | `Scenario packs arrive 7 days before` |
| Schedule (`schedule`) | — | winter term Jan–Mar 2027: January 8 tables (same as home) + February/March tables (§7), schedule list with fused month tabs; stacked on mobile | img14 · `Winter term 2027` · `JAN · 8 tables`, `FEB · 6 tables` | `Next table Thu 14 Jan · 4 seats left` |
| Fees (`fees`) | — | full table (6 rows) + what is included (pack, lunch, debrief note), payment, cancellation, company invoices | img15 · `Fees in euro` · `ONE-DAY · €890`, `TEAM · €8,400` | `Prices excl. VAT, invoice on request` |
| Coaches (`coaches`) | — | Mireille long bio + 6 people (60 words each) in the 2-column roster grid with picto cells, img09 in body | img09 · `Supplier seat` · `COACH · 7 people`, `RATIO · 1 : 6` | `Every table has two coaches` |
| Case tables (`cases`) | — | 3 anonymised cases (cards → the 3 case posts), what was on the table, what the debrief said; no savings claims | img11 · `Case table` · `CASES · 3`, `NAMES · anonymised` | `Cases are anonymised and approved` |
| Questions (`faq`) | — | 10 questions on the pale panel (beginners, sales people, language, confidentiality, company invoices, what to bring, accessibility, food, cancellation, private tables) | img16 · `Break, 11:00` · `ROUNDS · 3`, `MIN · 45` | `Answers within one working day` |
| Book a table (`booking`) | contact | the 4-step booking path (§7), form slot (contact) + mailto fallback, address, hours, next table, privacy note | img17 · `Reception` · `NEXT · 14 Jan`, `SEATS · 4 left` | `Booking confirmed by email within one working day` |
| Waitlist (`newsletter`) | newsletter | standalone signup page: spring term waitlist (one email when the term opens, early seats held 72 hours), newsletter slot | img18 · `Spring term` · `OPENS · Mar 2027`, `HOLD · 72 h` | `Spring tables open in March 2027` |
| Notes (`notes`) | news (role `posts`, empty content) | posts list: 3 cases + 1 launch note; categories `Cases`, `Notes`; tags `price-increase`, `index-clause`, `single-source`, `payment-terms` | text-only head: pale panel + tab row, no photo | `Case tables and term notes` |
| Thanks (`thanks`) | — | post-signup / post-booking thanks, what happens next, link back to home | img07 small 16:9 | — |
| Single / category / tag | article / category / tag | templates single, archive (category), tag (copy of archive, label TAG); single head = pale panel + post image framed cobalt (no chips) | post featured image | — |
| Privacy (`privacy`), Terms (`terms`) | legal | plain text, no motion, no chips | — | — |

Signature continuity: T1 chips + T2 tab row + T3 pale panel / notice strip on **about, exercises, schedule, fees, coaches, cases, faq, booking, newsletter** (9 pages ≥ 4). Fees and schedule tables have no reveal.

---

## 6. Colour, type, responsive

### Palette (source: tok(a); reference hex kept exactly unless noted)

| Token (slug) | Hex | Share (home) | Source / note |
|---|---|---|---|
| base | #FFFFFF | ~55% | tok(a) base, exact |
| pale (panels, rail, strip, footer) | #F0F3F9 | ~18% | tok(a) pale panel, exact |
| cobalt (booking bar, picto, links, Sat) | #1246FF | ~8% | row hex; sits inside the reference gradient family (#006EB9→#001ED0) |
| deep (menu bar) | #0C419A | ~3% | tok(a) menu bar, exact |
| mid (gradient middle) | #004EB2 | in gradient | tok(a), exact |
| ultramarine (gradient end) | #001ED0 | in gradient | tok(a), exact |
| ink (headings on light, #book band, footer text) | #0B1230 | ~8% | row note "white on ink"; reference has no dark block — ink is the final band only |
| text | #303030 | body | tok(a) body text, exact |
| title | #101010 | section titles | tok(a), exact |
| charcoal (active tab) | #3B434B | <1% | tok(a), exact |
| amber (pills, picto cells, button) | #F0960A | ~2% | tok(a) attention pill, exact |
| amber-deep (amber link text) | #A65500 | text only | amber darkened for 4.8:1 on #F0F3F9 (reference's orange link fails contrast) |
| vermilion (Sun, opening values) | #D81E0B | tiny | tok(a) Sunday red #E8200C, −5% lightness for 4.5:1 |
| muted text | #5A6478 | — | grey-blue between text and pale |
| line | #E0E0E0 (cards), #E3E8F2 (tabs), #DDE3EF (panel rows) | ~1% | tok(d) card border |
| cobalt-tint (label on cobalt) | #C9D6FF | — | cobalt tint |

Ratio ≈ white 55 / pale 18 / blue family 13 / ink 8 / amber 2 / rest 4. **First-screen saturated target 18–22%, cap 55%** (vivid). Contrast: #303030 on white 12.6:1; #1246FF on white 6.3:1, white on #1246FF 6.3:1, white on #0C419A 9.6:1; #0B1230 on #F0960A 7.6:1; #A65500 on #F0F3F9 4.8:1; #D81E0B on white ≥4.5:1. Avoids recent mains (Genko stone/mist, Naibu, Kukan violet, Saiyo charcoal).

### Type (font_direction = sans)
- Latin display: **Manrope** (OFL, variable woff2, 700/800). Latin body/UI: **Figtree** (OFL, variable woff2, 400/500/700). Both sans — no serif anywhere.
- zh-TW display: `"Manrope", "Noto Sans TC", sans-serif` (Noto Sans TC 700 subset bundled via fontFace). zh-TW body: `"Figtree", "PingFang TC", "Microsoft JhengHei", "Noto Sans CJK TC", sans-serif` (system; must NOT contain the bundled "Noto Sans TC" nor any JP family — repo gate).
- ja display: `"Manrope", "Noto Sans JP", sans-serif` (Noto Sans JP 700 subset bundled). ja body: `"Figtree", "Hiragino Sans", "Hiragino Kaku Gothic ProN", "Yu Gothic", "Noto Sans CJK JP", sans-serif` (tok(b) gothic stack).
- All via theme.json `fontFamilies` + `fontFace` (no front-only enqueue). style.css uses `:lang(` → copy `shared/inc/editor-lang.php` to `inc/` and require it; editor = front (check-editor-fonts.mjs en + zh-TW). zh subset: Hokuto/Hada substitute approach. Every font file in theme-meta.json `fonts[].files` + licenseFile; family names in readme.txt.
- Scale (theme.json fontSizes; reference sizes from tok(b) in brackets): `xs .75rem` (eyebrows, chip labels [11px]), `sm .875rem` (cards meta, rail chips [13px chips]), `base 1rem/1.7` (body [15px/22]), `md 1.0625rem` (menu items, bulletin head [17px/700]), `lg 1.375rem` (promise, card titles [21–22px H2]), `xl 1.75rem` (section H2 min, schedule numerals), `2xl 2.5rem` (section H2 max, band numbers), `3xl 3.25rem` (inner H1 max), `4xl 4.5rem` (home H1 `clamp(2.75rem, 5vw, 4.5rem)`). Max 4.5rem ≥ 4.25rem ✓. The reference's titles are small (18–22px); we scale up the H1 only, keep everything else close to tok(b).
- Weights: display 800 (Manrope), UI 700, body 400. Headings lh 1.0–1.2, ls −.02em at ≥2.5rem; caps labels ls .08–.14em. CJK: sizes ×0.75 for display, lh 1.85 body, ls .04em; fr/de `hyphens: auto`.

### Responsive
- **390px first screen:** header top row 56px (mark + wordmark + `Book` button 36px), menu bar 40px as a horizontal scroll row of the anchor links (`overflow-x: auto`, cut at the right edge — no hamburger needed, no second menu); notice strip wraps (radius 20px, pill on line 1, link line 2); tab row = horizontal scroll row (8 tabs × 76px) **on the row itself**, no page overflow; brief panel full width (padding 24px 20px; H1 2.75rem; promise 1.125rem; bulletin paragraph kept); photo frame full width, photo 4:3, `--sp-par: 5%`; **chips leave the photo**: rendered as a static 2×2 grid in normal flow under the photo (gap 8px, each chip full size 1fr × 118px), no absolute positioning, no overlap with any text; booking bar stacked: 3 rows (label + value per row, 1px rule between), button full width 52px. **No vertical text, no absolutely positioned labels over text** (auto-gates).
- 782–1023px: module stays split 1fr 1fr but height auto (min 420); chips at 84×104; menu bar scroll row.
- `#seats` / `#coaches` chips on photos follow the same rule: absolute ≥1024px, static grid below the photo under 1024px.
- **Price table (`#fees`, fees page):** at ≥782px spans the full content width (home container 1240 = 100%; inner content column 100%), `table-layout: fixed`; columns: format (auto), length (9rem), seats (7rem), price (8.5rem, `white-space: nowrap; text-align: right; font-variant-numeric: tabular-nums`); header row Figtree .75rem/700 caps on #F0F3F9; rows 64px with 1px #E0E0E0; never clipped at 800 and 1280. Under 782px every row becomes a stacked block (`display: block`), each cell with a visible label written in the markup (`<span class="ka-cell-label">`, not CSS content), price on its own line right-aligned.
- **Schedule list (`#tables`, schedule page)** is also a table → same stacking under 782px (date cell becomes a row header line).
- 3-card rows (#day, #cases) → 2 columns 782–1023 → 1 column under 782. Roster grid 2 cols → 1 col under 600.
- No horizontal page overflow at 390 / 1280 (rails and tab rows scroll inside themselves; hero `overflow: clip` except the chip overlay, which stays inside the container).

---

## 7. Fixed facts (identical on home, inner pages and all five locales)

- **Name:** Kaitsugi Academy (procurement negotiation table exercises for in-house buyers). **Founded:** 2017. **Address:** Harbour Hall, 3rd floor, room 3, 21 Quay Street, Northgate (fictional, international-neutral). **Email:** tables@kaitsugi-academy.example (mailto + form recipient).
- **Hours:** office Mon–Fri 09:00–18:00; one-day tables 09:30–17:00; tasters Tue 19:00–21:00; intensives Sat–Sun 09:30–17:00. Closed public holidays.
- **Table:** 12 seats per table; 3 rounds of 45 minutes per day; two coaches per table (ratio 1 : 6); scenario pack emailed 7 days before; written debrief note within 5 working days.
- **January 2027 (the eight hero tabs, rows `#t-MMDD`):**

| Tab | Date | Table | Scenario | Format | Seats left |
|---|---|---|---|---|---|
| 14 Thu | Thu 14 Jan 2027 | Table 07 | A 9% resin price-increase letter | One-day | 4 of 12 |
| 16 Sat | Sat 16 Jan 2027 | Table 08 | The single-source motor supplier | One-day | 7 of 12 |
| 19 Tue | Tue 19 Jan 2027 | Taster T3 | Your first opening anchor | Taster | 9 of 12 |
| 21 Thu | Thu 21 Jan 2027 | Table 09 | Freight without an index clause | One-day | 6 of 12 |
| 23 Sat | Sat 23 Jan 2027 | Intensive A, day 1 | Packaging tender, three suppliers | Intensive | 5 of 12 |
| 24 Sun | Sun 24 Jan 2027 | Intensive A, day 2 | Packaging tender, three suppliers | Intensive | 5 of 12 |
| 26 Tue | Tue 26 Jan 2027 | Taster T4 | Silence and the second offer | Taster | 10 of 12 |
| 28 Thu | Thu 28 Jan 2027 | Table 10 | A software licence renewal | One-day | 12 of 12 |

  February 2027 (schedule page, 6 tables): Thu 4 Table 11, Tue 9 Taster T5, Thu 11 Table 12, Sat 20–Sun 21 Intensive B, Thu 25 Table 13. March 2027 (4): Thu 4 Table 14, Tue 9 Taster T6, Thu 18 Table 15, Thu 25 Table 16. Spring term waitlist opens March 2027.
- **Fees (6, EUR, excl. VAT):**

| Format | Length | Seats | Price |
|---|---|---|---|
| Taster table (one scenario, one round, short debrief) | 2 hours, evening | 12 | €190 |
| One-day table exercise (scenario pack, 3 rounds, lunch, debrief note) | 1 day | 12 | €890 |
| Two-day intensive (two scenarios, 6 rounds, recorded debrief) | Sat–Sun | 12 | €1,640 |
| Team table (private, your category, up to 12 of your buyers) | 1 day | up to 12 | €8,400 |
| Scenario build (a case written from your category data, under NDA) | 2 weeks | — | €3,200 |
| Coach debrief 1:1 (after a real supplier meeting) | 60 min | 1 | €240 |

  Payment by company invoice, 14 days. Cancellation free up to 10 days before the table; after that the seat can be transferred to a colleague.
- **Booking path (4 steps, text only — no step grid):** 1 Book a seat (form or email) → 2 Pre-read (scenario pack, 7 days before) → 3 Table day (3 rounds + debrief) → 4 Debrief note (within 5 working days; optional 1:1).
- **People (7):** **Mireille Andersson** — founder & lead coach (15 years as a category manager in packaging and chemicals before 2017); **Kofi Mensah** — coach, plays the supplier seat (former sales director); **Hana Novak** — coach, finance seat and should-cost sheets; **Priya Raman** — coach, contracts, payment terms and index clauses; **Diego Ferreira** — scenario writer; **Tomasz Wiśniewski** — role-player, supplier side; **Leila Haddad** — programme manager and bookings.
- **Cases (3, anonymised, posts; no savings claims):** "The resin letter" (a packaging buyer, 2026-03-10, tags price-increase), "Freight with no index" (a logistics buyer, 2026-06-02, tags index-clause, payment-terms), "The single-source motor" (an engineering buyer, 2026-09-22, tags single-source). **Note (1):** "Winter term 2027 tables are open" (2026-12-01, category Notes).
- **Claims:** never promise savings percentages, promotions, certification or outcomes; no real suppliers, companies, people, brands or media; scenarios are fictional or anonymised with permission.
- **A typical day** (brand.md, word "day"/"daily routine"): 09:30 coffee and seat cards, 10:00 round 1, 11:00 break, 11:15 round 2, 12:30 lunch, 13:30 round 3, 14:30–17:00 debrief wall and notes.

---

## 8. Images (18, IMAGERY = photo)

**Imagery:** photo — real photography (documentary, high-key) generated one at a time with `IMAGE_STYLE="<STYLE>" scripts/grok-image.sh`, the same STYLE for all 18. Own images only; nothing from weathernews.jp (its map is an illustration; we do not draw maps or weather glyphs).

**STYLE (identical for every image):**
`High-key documentary photograph, bright soft daylight from large windows, clean white and pale blue-grey modern training room or office, a few saturated cobalt-blue objects (folders, chairs, lanyards) and small amber accents, natural colour, low contrast, gentle shadows, 35mm lens, candid unstaged moment, real people of diverse ethnicities and ages in plain business-casual clothing, no staged smiles, printed papers with illegible blurred text only, laptop screens show soft blur, no readable text, no letters, no numbers, no logos, no brand marks, no Japanese elements`

| # | File | Subject / composition | Ratio (px) | Used on (page → block) |
|---|---|---|---|---|
| 01 | hero-table.webp | role-play negotiation table from a ¾ high angle: two buyers (woman 30s, man 50s) on the left side, one supplier player (man 40s) on the right, a finance colleague at the far end, term sheets, one open laptop, a cobalt folder; seats spread across the frame (left-middle, upper-centre, upper-right, lower-right) leaving clean table surface near each person for chips | 10:9 (1500×1350) | **home hero** |
| 02 | scenario-pack.webp | close-up of a printed scenario pack, a highlighter and a calculator, a hand marking a line on a price chart (illegible) | 4:5 (1200×1500) | **home #scenario** |
| 03 | supplier-side.webp | across-table view from behind a buyer's shoulder to a supplier player (woman 50s) leaning back, arms crossed, papers between them | 3:2 (1800×1200) | **home #seats**; exercises body |
| 04 | prep-hands.webp | buyer's hands on a term sheet, pen hovering over a figure, sticky flags, coffee cup | 4:3 (1600×1200) | **home #day card 1** |
| 05 | round-two.webp | mid-round: four people at the table, one gesturing, a coach standing behind holding a stopwatch | 4:3 | **home #day card 2**; exercises head |
| 06 | debrief-wall.webp | debrief wall with blank sticky notes in columns, a coach pointing, participants standing | 4:3 | **home #day card 3** |
| 07 | room-wide.webp | wide: the training room before the day, long tables in a U, tall windows, cobalt chairs, lots of white wall | 16:9 (2000×1125) | **home parallax band**; thanks |
| 08 | coach-mireille.webp | portrait of the lead coach (woman, 50s, short silver hair, navy blazer) at the table edge holding a folder, looking off-camera | 4:5 | **home #coaches** |
| 09 | coach-supplier.webp | the supplier-seat coach (man, 40s, Ghanaian, open-collar shirt) mid-sentence across the table, hand on papers | 3:2 | **home #coaches**; coaches head |
| 10 | case-resin.webp | clear sample bag of plastic resin pellets beside a printed letter (illegible) on a white desk | 16:9 | **home #cases card 1**; case post 1 |
| 11 | case-freight.webp | a buyer on the phone at a window, shipping containers in a port soft-focused outside | 16:9 | **home #cases card 2**; cases head; case post 2 |
| 12 | case-motor.webp | an electric motor component on a meeting table next to a spec sheet and a laptop | 16:9 | **home #cases card 3**; case post 3 |
| 13 | about-hall.webp | entrance of a modern brick-and-glass harbour hall in daylight, people walking in | 6:5 (1500×1250) | about head |
| 14 | schedule-planner.webp | a paper wall planner with blank grid and cobalt dot stickers, a hand placing one | 6:5 | schedule head |
| 15 | fees-folder.webp | top view: calculator, printed quote (illegible), pen and a cobalt folder on a white table | 6:5 | fees head |
| 16 | faq-break.webp | two participants talking by a window with coffee cups during a break | 6:5 | faq head |
| 17 | booking-badges.webp | reception desk with blank name badges and cobalt lanyards laid in rows | 6:5 | booking head |
| 18 | waitlist-notebook.webp | open notebook with blank pages, phone face-down, pen, amber pencil case on a pale desk | 6:5 | newsletter head; launch note post |

Home uses 01–12 (12 positions, each once). No image repeats within a page. webp, ≤300 KB, ≤2000px, cut-outs 0. Read each output; regenerate on visible letters/numbers, logos, broken faces/hands, darkness or style drift.

---

## 9. Scroll effects (sp-scroll, copied unchanged from `pipeline/assets/sp-scroll/`)

Reference motion (tok(g)): header collapse on scroll (`translateY(-100%)` + opacity, .3s ease-in-out, delay .3s, top row keeps `0 2px 4px rgba(0,0,0,.15)`), instant tab swap, hover .2s ease-in-out; no reveal, no parallax. We translate them CSS-only (sticky header with the fixed-state shadow; tab/chip/pill hovers `transition: background-color .2s ease-in-out, opacity .2s ease-in-out`) and add three sp-* effects taken from stage-a's candidates:

| Effect | Class | Block(s) | Source / reference behaviour | Trigger / time / easing |
|---|---|---|---|---|
| **Parallax (required)** | `sp-parallax` on the hero photo box (img01 direct child) | home hero right cell; chips + all text outside the layer | stage-a "photo drifts behind static chips" — the reference's static chips over a moving scene become chips over a drifting photo | CSS scroll-driven (`animation-timeline: view()`), fallback IO + translate3d in sp-scroll.js; **`--sp-par: 8%`** desktop, **5%** ≤781px; linear |
| Parallax (band) | `sp-parallax` on the full-bleed Group, img07 as layer | home block 7; enlarged chips outside the layer | — | `--sp-par: 10%` desktop, `6%` mobile |
| Parallax (inner heads) | `sp-parallax` on each inner head photo box | about, exercises, schedule, fees, coaches, cases, faq, booking, newsletter | — | `--sp-par: 6%`, mobile 4% |
| Chips rise (stagger) | parent `sp-stagger`; chips/cards `sp-reveal sp-reveal--up` | home #seats chips, #day cards, #cases cards; inner exercises/cases cards | stage-a: chips and position cards rise | IntersectionObserver; `--sp-dur: .6s`, `--sp-dist: 16px`, easing `cubic-bezier(.2,.7,.2,1)`; stagger .12s (built-in) |
| Fade up | `sp-reveal sp-reveal--up` | #scenario panel, #coaches roster | — | same as above |
| Count | `sp-reveal sp-count` | band chips `12`, `3`, `45` | stage-a: figures count up | 1.2s easeOutCubic (built-in) |

Not animated: hero (0 reveal), skills rail chips, tab rows, schedule and price tables, forms and their wrappers, legal pages, booking bars. Reduced motion / `?sp-static` / editor: final state. `check-parallax.mjs` must pass desktop + mobile (≥6px shift, 0 with reduced motion).

---

## 10. Form contract v1 (`steps/form-contract-v1` present)

- Copy `pipeline/assets/forms/shippress-forms.php` → `inc/` unchanged, CSS + editor JS → `assets/` unchanged, require in functions.php. Patterns stay literal block markup with one small PHP island; no inc/blocks.php, no PHP block helpers.
- **Booking page (`booking`, contact role — the only enquiry page):** after "How booking works" (4-step text) and before address/hours: buffered literal mailto button `Email the academy` → `mailto:tables@kaitsugi-academy.example?subject=<forms_booking_subject>` as `$fallback`, then `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`. Never falls back to a link to /booking/ or /contact/. Recommended CF7/WPForms fields (readme + page copy): name*, work email*, company, table (select: the 8 January dates + "February / March"), seats (1–4), your seat preference (Buyer / Finance / no preference), message, consent checkbox*.
- **Waitlist page (`newsletter`):** standalone (not an alias of notes): head (§5), 70 words (one email when the spring term opens, seats held 72 hours, unsubscribe any time), slot `kind => 'newsletter'`, `email => 'tables@kaitsugi-academy.example'`, `label => forms_email`, `submit => forms_subscribe`, `notice => forms_mail_notice`, `subject => forms_mail_subject`. MailPoet / Mailchimp for WP first; CF7/WPForms only by an explicitly configured newsletter form id (never the contact form). No plugin → native mailto POST with the visible notice: "Opens your email app. Send the request to join the waitlist; you are not on the list yet."
- **Home `#book`** carries the same newsletter slot on ink (dark tokens) — block 12, far below the first screen. Footer: link to the waitlist page only. No form in the hero.
- i18n semantic keys in inc/i18n/en.php first, `L10N_SEMANTIC=1`, all five locales rewritten locally (incl. dynamic block attributes): `forms_email` "Your work email", `forms_subscribe` "Join the waitlist", `forms_mail_notice` (above), `forms_mail_subject` "Waitlist request — spring tables", `contact_email` "Email the academy", `forms_booking_subject` "Seat request — table exercise", plus field labels if sample CF7 copy ships.
- Tokens → `--sp-form-*`, scoped to `.sp-form-slot` and plugin classes only (CF7, WPForms, MailPoet, MC4WP, Jetpack); no global `input` / `form` selectors:

| Token | Light (white / #F0F3F9) | Dark (ink #0B1230) |
|---|---|---|
| surface | #FFFFFF | #16204A |
| border | #C9D1E3 (1px) | #3A4A8A (1px) |
| label / text | #303030 | #FFFFFF |
| placeholder | #5A6478 | #AFC0F5 |
| accent (submit bg) | #1246FF | #F0960A |
| on-accent (submit text) | #FFFFFF | #0B1230 |
| focus (2px outline, 2px offset) | #1246FF | #F0960A |
| error text + border | #C0190A | #FF9C8F |
| success text + border | #1F7A4D | #8FE0B5 |
| radius | 4px fields, 100px submit (reference pill) | same |

- Inputs 48px, label above (Figtree .875rem/700), checkbox/radio 18px with `accent-color` = accent; submit 48px, padding 0 28px, Figtree .9375rem/700; error/success messages .875rem with 3px left border in the state colour. No `sp-reveal` on forms or wrappers; never in the first screen. `form-runtime-check.php` (5 locales, no plugin) and `repo-gates.sh forms` must pass; check real CF7 at 390 + desktop on light and ink without submitting.
- Five-locale copy needed for: all field labels, submit labels, mailto fallback button, notice, subjects, waitlist intro, success/error hints shown by the theme.

---

## 11. Similarity table (target 80%)

| Dimension | Reference value (token) | Kaitsugi Academy value |
|---|---|---|
| Base / pale / text / title | #FFFFFF, #F0F3F9, #303030, #101010 (tok a) | identical |
| Blue family | menu #0C419A; panel #006EB9→#004EB2→#001ED0 (tok a) | menu #0C419A; frame #1246FF→#004EB2→#001ED0; booking bar #1246FF (row hex) |
| Accent / weekend | #F0960A pill; Sat blue, Sun red #E8200C (tok a) | #F0960A pill + picto cells; Sat #1246FF, Sun #D81E0B (−5%) |
| Saturated share, first screen | 19% (tok a) | 18–22% target (cap 55%) |
| Layout of the media module | tabs 740 wide fused to map 490×490 + bulletin 250×490, radius 0 (tok c, shot) | tabs 1240 fused to photo frame 620×560 + brief panel 620×560, radius 0 (mirrored: text left, photo right, per hero_composition) |
| Data chips | ~52×72, radius 3, white ~85%, 1px border, no shadow, label/picto/hi-lo/% cells (tok e) | 96×118, radius 4, white 88%, 1px #D6DDF0, no shadow, label/picto/position/bold cells |
| Day tabs | ~93×37, 15px/700 + 11.25px sup, active #3B434B radius 6 6 0 0 (tok b, d) | 155×44, 1.0625rem/800 + .6875rem sup, active #3B434B radius 6 6 0 0 |
| Attention strip | 39px, #F0F3F9, radius 100, pill #F0960A radius 100, underlined orange link (tok d, f) | 40px, #F0F3F9, radius 100, pill #F0960A radius 100, #A65500 link with #F0960A underline |
| Menu bar | 36px, #0C419A, white 17px/700, active gradient `rgba(0,0,0,.33)→rgba(90,90,90,0)`, caret (tok b, f) | 44px, #0C419A, white 1rem/700, same gradient, 8px caret |
| Header | top row 52px, fixed-state shadow `0 2px 4px rgba(0,0,0,.15)` (tok c) | top row 56px, same shadow, sticky |
| Quick-link rail | white chips radius 5, shadow `0 1px 2px rgba(0,0,0,.15)`, pictogram + blue bold label, cut at right edge (tok d, f) | skills rail, same values, cobalt picto + label |
| Cards | 3 across, gap 10px, 1px #E0E0E0, radius ~4, thumbnail top, date grey (tok c, d) | 3 across, gap 10px, 1px #E0E0E0, radius 4, photo top, date #808080 |
| "More" link | white pill, soft shadow, circled arrow (tok f) | same |
| Type | gothic sans, H1 18px/600, H2 21–22px/700, body 15px/22 (tok b) | Manrope/Figtree sans; H2 1.75–2.5rem/800, body 1rem/1.7; H1 up to 4.5rem (theme rule ≥4.25rem) |
| Container | 1070 content, 30px gutter, block gap ~40px (tok c) | 1240 content, 32px gutter, block gap 96px desktop (landing rhythm) |
| Motion | header collapse .3s ease-in-out delay .3s; hover .2s ease-in-out; no reveal / parallax (tok g) | sticky header with fixed-state shadow; hover .2s ease-in-out; + required parallax 8/10/6%, chip stagger .6s, count 1.2s |
| Imagery | illustrated data map + photographic news thumbnails (tok e) | documentary high-key photos; chips carry the data layer |

Own photos and copy only; no weathernews.jp images, map, pictograms, text or logo.

---

## 12. Home acceptance checklist

- [ ] First screen = split-photo-right / beside-photo / booking-bar: pale brief panel left (H1 `Kaitsugi Academy`, promise, Table 07 brief) flush to the cobalt-framed table photo right; cobalt booking bar under it with `Thu 14 Jan 2027 · 09:30–17:00`, `4 of 12 left`, `One-day table exercise · €890`, amber `Book a table →`. Not a full-bleed photo with text on it.
- [ ] KV 1–6 visible at 1440×900 and 1280×800: gradient frame, 4 seat chips (BUYER crossing the photo's left edge), 8 dated tabs with #3B434B active and Sat/Sun tints, brief panel, amber notice strip, #0C419A menu bar with active gradient + carets.
- [ ] 390px: no vertical text, chips as a static 2×2 grid below the photo, menu/tabs scroll inside themselves, booking bar stacked, no horizontal overflow.
- [ ] Chips repeated in #seats (round 2 values, stagger) and the parallax band (count); tab rows in #seats and #tables; pale bulletin panels in #scenario and #faq; skills rail cut at the right edge.
- [ ] `sp-parallax` hero photo 8% and band 10% pass check-parallax.mjs (desktop + mobile); hero 0 `.sp-reveal`; reveal ≤60% of blocks.
- [ ] Price table full width ≥782px, price column nowrap right, not clipped at 800/1280; schedule + price tables stack under 782px; 6 fee rows and 8 January rows exactly as §7.
- [ ] 12 image positions, 12 distinct files, one STYLE, no letters/logos.
- [ ] ≥600 English words, ≥3 narrative paragraphs; no outcome/savings claims; all numbers match §7.
- [ ] First-screen saturated ≈18–22% (≤55%); theme.json max 4.5rem; Manrope + Figtree (+ Noto Sans TC/JP subsets) via fontFace, editor = front.
- [ ] Waitlist slot in #book on ink (dark tokens), not in the first screen, no reveal; booking page contact slot + mailto fallback (stage 2).
- [ ] `auto-gates.mjs` en `1 1` passes; `pattern_source.py` passes.
