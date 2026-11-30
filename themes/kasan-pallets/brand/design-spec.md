# Kasan Pallets: design spec (stage 1 spec, binding for implementation)

Row b43-6 · type **landing** (pallet pooling service, account-opening landing page; business-services; WooCommerce-compatible, not required) · archetype **horizontal-strip** · nav **centered** · first screen **horizontal-scroll-strip** · hero **framed-window / strip / on-solid-panel / card-row** · page_structure **landing-longform** (one long conversion page, anchor menu, one repeated CTA) · font_direction **sans** (Hanken Grotesk / Albert Sans + Noto Sans TC / JP, CJK gothic) · **Imagery: photo** (stage-a `IMAGERY: photo`; high-key daylight documentary photographs, STYLE in §6).
Main reference: **LOGISTEED** (https://www.logisteed.com/en/). No secondary reference. Tokens: `brand/reference-tokens.md`, cited below as RT(a)…RT(g). Screens: `brand/ref/logisteed-first.png`, `ref/scroll-lg-before-900.png`, `ref/scroll-lg-after-1800.png`, `ref/scroll-lg-network-2700.png`, `ref/scroll-lg-cafe-4800.png`.

How the implementer should picture it: **LOGISTEED's home, moved into a pallet pool's depot yard.** Under a two-row header with a **centred menu**, a **solid pale-olive panel** carries a very large two-line headline; a **1 px ink line with a T-cap drops from the panel into a wide framed photograph** (50 px gutters, no radius) of a dock lead counting a painted pallet stack against a clipboard, trailer doors open behind; **three frosted r30 cards** with circular photo thumbs sit across the foot of the photo strip. Further down: **centred 64 px section words with a two-segment rule**, a **huge white r50 card** whose heading carries a **diagonal two-colour 2 × 40 px bar**, **outline pill buttons r80 with a small chevron**, and **frosted r30 figure cards zig-zagging beside 1:1 circular photos** over a faint dotted route map. Keep these features obviously; do not soften them into hairlines or pale tints:
- LOGISTEED's **tick-line hero**: catch line → 1 px tick line with T-cap → framed wide window at 50 px gutter (T1).
- LOGISTEED's **big white r50 card with the split-bar heading** on a tinted band, centred section word + 2-segment rule + 40 px lead statement, outline pill with chevron (T2).
- LOGISTEED's **frosted r30 figure cards + circular photos bleeding toward the edge over a faint line map**, figures 70 px (T3).

All photographs, copy, wordmark, icons and the route map are our own. Nothing is taken from LOGISTEED: no image, text, logo, the slash mark, the gradient artwork, the world map, the "CAFÉ" banner or their figures. Their gradient art window becomes **a high-key photograph** (same frame, same place); their quiet warehouse/port photographs become **high-key photographs of a pallet pool's docks, yards and repair shop** (same image type: documentary daylight photography).

---

## 0. Fixed brand facts (identical on every page, in every locale, in brand.md)

- **Name**: Kasan Pallets. "Kasan" is the founder's family name (Mira Kasan). Stated once on About. No claim about any language.
  - Wordmark (our own SVG + text): three short horizontal bars 18 × 3 px stacked with 3 px gaps (a pallet seen end-on: top deck, blocks, bottom deck), the middle bar split in three 4 px blocks, in `#5C6652`; then **KASAN** Hanken Grotesk 800 1.375rem ls .06em `#1E241B` and **PALLETS** Albert Sans 600 .625rem ls .28em `#5C6652` beneath. Stays Latin in every locale. Must not resemble LOGISTEED (no slashes, no italic, no blue/red).
- **Founded 2011** by **Mira Kasan**, after 14 years as a dock lead at a food distributor, where she counted owned pallets every Friday and still wrote off about one in nine each year.
- **What the pool does** (one sentence used on home and About): "We own the pallets; you use them. We issue them to your dock, count them in and out once a month, collect them twice a week and repair them in our own shop."
- **Head office and Depot 1**: 7 Dock Road, **Ostmark Freight Park**, Ostmark (fictional, internationally neutral). Customer desk on the first floor above Gate 2.
- **Depots (6, fixed order)**: Ostmark (Depot 1, repair shop) · Brenford · Larrow Quay · Halden Cross · Wickmere · Tolland Junction.
- **Hours**: customer desk Monday–Friday 07:00–17:00; depot gates Monday–Friday 06:00–18:00, Saturday 07:00–12:00; closed Sunday. **Collection runs: every Tuesday and Friday.** Monthly tally on the **first working day** of each month.
- **Contact**: hello@kasan-pallets.example · 030 4410 2208.
- **Pool figures (home §4, About; fixed, never "live")**: **48,000 pallets in the pool** · **6 depots** · **11 days average time on a customer's dock** · **2 collection runs a week**.
- **Pallet types (4; identical everywhere)**:
  | Type | Size | Entry | Weight | Safe load (dynamic / static) | Issue fee |
  |---|---|---|---|---|---|
  | Pool 1208 | 1200 × 800 mm | four-way | 25 kg | 1,500 / 4,000 kg | €2.40 |
  | Pool 1210 | 1200 × 1000 mm | four-way | 32 kg | 1,250 / 4,000 kg | €2.80 |
  | Half 0806 | 800 × 600 mm | four-way | 10 kg | 500 / 1,500 kg | €1.90 |
  | Quarter 0604 | 600 × 400 mm | four-way, display | 5 kg | 250 / 750 kg | €1.40 |
  All pool pallets have **olive-painted block ends** (the "painted stack"), heat-treated softwood, repaired in the Ostmark shop.
- **Fees (7 lines, EUR, excluding VAT; identical everywhere)**:
  | Item | Detail | Price |
  |---|---|---|
  | Issue fee, Pool 1208 | per pallet issued to your dock | €2.40 |
  | Issue fee, Pool 1210 | per pallet | €2.80 |
  | Issue fee, Half 0806 / Quarter 0604 | per pallet | €1.90 / €1.40 |
  | Daily hire | per pallet per day on your account, all types | €0.03 |
  | Transfer to another pool account | per pallet, when your customer keeps the load | €0.35 |
  | Collection under 40 pallets | per visit; 40 or more collected free | €38 |
  | Lost or unreturned pallet | per Pool 1208 (others pro rata) | €14.00 |
  **No deposit, no joining fee, no minimum term.** Minimum issue 40 pallets a month. Worked example used in copy (keep exact): "200 Pool 1208 pallets kept 11 days: €480 issue + €66 hire = €546 a month."
- **How an account opens (4 stages; horizontal row, never vertical timeline, never a step grid)**:
  1. **Ask** — form, email or phone; reply within **1 working day** (Sun-hee).
  2. **Yard visit** — about **45 minutes** at your dock (Jonas): dock doors, stacking space, the pallets you already have, your customers' docks.
  3. **Agreement** — account number and tally sheet within **5 working days** of the visit; no deposit.
  4. **First issue** — pallets arrive on the next Tuesday or Friday run; the **first tally** is on the first working day of the next month (Lucía).
- **People (7, named the same way everywhere)**:
  1. **Mira Kasan** — founder; 14 years a dock lead before 2011.
  2. **Jonas Adeyemi** — accounts lead; every yard visit.
  3. **Lucía Ferro** — tally clerk; the monthly count in and out.
  4. **Pieter Vos** — repair shop lead, Ostmark; inspects and repaints.
  5. **Amara Okafor** — driver; Tuesday and Friday collection runs.
  6. **Henrik Lund** — depot manager, Larrow Quay.
  7. **Sun-hee Park** — customer desk and billing.
- **Accounts we run (3 cases)**:
  1. **Hollin Bakehouse**, a regional bread wholesaler — 180 Pool 1208 a month, out at 04:00, back on Tuesday runs; stopped buying pallets in 2019.
  2. **Greenrow Garden Supply**, seasonal — from 120 to **600 Pool 1210** in March–May, back to 120 in June, no pallets bought for the peak.
  3. **Tarn Springs**, a water co-op — Half 0806 and Quarter 0604 for shop displays, **transfers** to 14 shops that keep the load.
- **Who the pool is for (4)**: wholesalers and food distributors · seasonal suppliers · makers shipping to retail displays · small 3PL warehouses.
- **Yard notes (3 posts)**:
  1. "Why our pallets have painted ends" (Pieter; category *Pool*; tags inspection, repair).
  2. "Counting a stack in two minutes" (Lucía; category *Tally*; tags tally, dock).
  3. "A spring with 600 extra pallets" (Jonas; category *Accounts*; tags seasonal, Greenrow).
- **Newsletter page = "Depot waitlist"** (landing track waitlist): get told when a depot opens near you, plus the monthly one-page pool bulletin.
- **Tone**: plain, calm, exact; the dock's own words (issue, tally, transfer, collection run, write-off, four-way). Short sentences. No superlatives, no guarantees, no savings promises, no awards, no real brands.
- **A day / daily routine** (brand.md must contain "day"): 06:00 gates open, the repair shop sorts yesterday's returns → 07:00 customer desk opens → Tuesday and Friday 07:30 collection runs leave (Amara) → 10:00–14:00 yard visits (Jonas) → 14:00 inspection and repainting (Pieter) → 16:30 Lucía closes the day's tally lines → 17:00 desk closes, 18:00 gates close.

---

## 1. Signature techniques (three, visible at a glance; do not soften)

### T1. Tick-line hero: solid panel with a huge headline, a 1 px T-capped tick line dropping into a wide framed photo window at 50 px gutters
Source: LOGISTEED home first screen (https://www.logisteed.com/en/; `ref/logisteed-first.png`; RT(b) "hero catch line ~100px, ls ~.08em, centred", RT(c) "page gutters 50px", RT(e) "hero gradient window 1340×(~660) at 50px gutter, no radius", RT(f) "1px vertical tick line with T-cap (50px) dropping from the hero title into the window").
- **What LOGISTEED does**: under a 3-row header (~179 px), a centred ~100 px catch line on white; ~90 px below it a 1 px navy vertical line with a 12 px T-cap at the top, 120 px long, whose lower 50 px cross into a 1340 px wide gradient window inset 50 px from both viewport edges (no radius, no border); a 3-line lead sits inside the window.
- **Ours (home hero)**: a **solid panel** `#E4E8DE` (x 50–1390, same 50 px gutters) carrying the eyebrow, the **H1 "Pallets that stay / in circulation."** and the 3-line lead; directly below it, flush, the **photo window** P01 (x 50–1390, 1340 × 360, r0); the **tick line** (1 px `#1E241B`, T-cap 12 × 1 px) starts 24 px under the H1 inside the panel at x 720 (viewport centre, as the reference) and runs **120 px**, its lower **64 px over the photo**. The card row (hero_footer) overlaps the window's foot.
- **Not to be softened**: the window is **wide and short (≈ 3.7:1), inset exactly 50 px**, r0, no border, no shadow; the panel is a **solid colour** with the same width and gutters (text never on the photo); the tick line is **ink, 1 px, with a visible T-cap, and really crosses into the photo**; H1 ≥ 5rem desktop.
- **Inner pages (T1 page head "tick head")**: About, Pallet types, Opening an account, Fees, Depots, Accounts (6). Panel `#E4E8DE` x 50–1390 with breadcrumb, H1 3.75rem left, 2-line lede right; tick line 96 px (lower 48 px over the photo) at x 720; photo window 1340 × 300 (4.5:1) r0. Mobile: panel full width, tick 48 px in flow, photo 358 × 180.

### T2. Big white r50 card on a tint band, with a split-bar heading; section word 64 px + 2-segment rule + 40 px lead; outline pill r80 with chevron
Source: LOGISTEED "Services" (`ref/scroll-lg-before-900.png`, `ref/scroll-lg-after-1800.png`; RT(b) "H2 section word 64px / lh 76.8 / 700, centred", "lead statement 40px / lh 72 / 700", "card heading 24 / 48 / 700"; RT(d) "big white cards radius 50px (no shadow)", "outline pill r80, 1px ink, padding 8px 64px, chevron 7px at right 27px"; RT(f) "2px vertical bar left of card headings: diagonal split (135deg), 40px tall; centred 2-segment 40px rule").
- **What LOGISTEED does**: on a tinted band, a centred word "Services" (64 px) with a two-colour 2-segment rule under it (two 38 px × 2 px segments, 2 px gap), a 40 px bold lead statement (2 lines, centred), then a 1240 px white card with 50 px radius; the card's H3 has a 2 × 40 px bar at its left, split diagonally into two colours; an outline pill (1 px ink, r80) with a small chevron sits bottom-right of the card.
- **Ours (home §2 "Why a pool", §6 "Rental and fees")**: band `#ECEEE8`; section word **"Why a pool"** Hanken Grotesk 700 4rem / 1.2 `#1E241B` centred; rule = two 38 × 2 px segments `#5C6652` + `#B8863B`, 4 px gap, 24 px under the word; lead statement 2.5rem / 1.8 700, 40 px under the rule. Card 1240 wide, r50, white, padding 60 50, no shadow. Card H3 24 px / 48 / 700 with the **split bar** (`::before`, 2 × 40 px, `linear-gradient(135deg, #5C6652 50%, #B8863B 50%)`, 24 px left of the text — decorative pseudo-element, no `content` text). Pill bottom-right: 1 px ink, r80, padding 8 64, Albert Sans 700 1rem, chevron 7 px (a rotated 1 px border square, CSS) at right 27 px.
- **Not to be softened**: radius **50 px** (not 16, not 24); the card is **pure white on a visible tint** (not white on white); the bar is **two colours split diagonally**, 40 px tall; the rule is **two coloured segments**, not one grey hairline; the pill is **outline r80** with the chevron.
- **Inner pages**: About (card "Why Mira started the pool"), Pallet types (one r50 card per type), Opening an account (card with the 4 stages + form panel), Fees (card with the price table), Depots (card with the 6 depots table), Contact (card with the address and the form). ≥ 4 ✓. Every inner section title uses the section word + 2-segment rule.

### T3. Frosted r30 figure cards zig-zagging beside 1:1 circular photos over a faint dotted route map
Source: LOGISTEED "Network" (`ref/scroll-lg-after-1800.png` lower half, `ref/scroll-lg-network-2700.png`; RT(d) "stat cards radius 30px, 1px #D6D7D9 border, backdrop-filter blur(50px) rgba(255,255,255,.3)", RT(e) "circular masks diameter ~320–400, border-radius 50%, bleeding to the viewport edge, 1:1", RT(b) "numerals 70px 700 blue; small label 14–16 700 blue", RT(f) "faint line-art network map as the section ground").
- **What LOGISTEED does**: over a faint grey node-and-line world map, three frosted cards (r30, 1 px hairline, blur) zig-zag on the left (x 120–697, 190–590, 120–520) each with a blue label, a line icon and a 70 px blue figure; on the right, three Ø ≈ 350 circular photos (warehouse exterior, warehouse interior, port) alternate x ≈ 735 and x ≈ 1020 and run toward the right viewport edge.
- **Ours (home §4 "The pool, in numbers")**: ground = our own **inline SVG route map** (aria-hidden): 6 depot nodes (Ø 8, `#C9D1C0` fill) joined by dotted lines (1.5 px, `#C9D1C0`, dasharray 2 6) plus 40 small nodes (Ø 4) in loose clusters, spanning 1240 × 820; three frosted cards **x 120–697 (577 × 245), x 190–590 (400 × 275), x 120–520 (400 × 275)** stacked with 60 px gaps; each: label Albert Sans 700 1rem `#5C6652` centred, a 64 px line icon of our own (stacked pallets / depot roof / truck, 1.5 px `#1E241B` stroke with one `#5C6652` detail), figure Hanken Grotesk 700 4.375rem / 1 `#5C6652` `sp-count` + unit Albert Sans 700 1rem ink. Circles: **P10** Ø370 at x 1030–1400, **P11** Ø350 at x 735–1085, **P12** Ø370 at x 1020–1440+ (its right 60 px are cut by the viewport; the section has `overflow-x: clip`).
- **Not to be softened**: the cards are **frosted** (`background: rgba(255,255,255,.3); backdrop-filter: blur(50px)`, 1 px `#D5D9CF`, r30) and the map **shows through them**; circles are **true 1:1 circles ≥ 350 px**, one crossing the right viewport edge; the figures are **70 px olive**.
- **Inner pages**: About ("Since 2011": 3 cards 2011 · 7 people · 6 depots with P14/P11/P15 circles), Depots (6 depots as 2 × 3 frosted cards with "Collection: Tue · Fri" over the same map, P15 + P12 circles), Accounts (each case: one frosted card with its monthly figure beside a circle photo), Pallet types (4 frosted spec chips over the map behind the type cards). ≥ 4 ✓.

Check against `steps/used-refs.txt` (ref-check passed: 1 domain, 3 techniques): no used entry combines a solid panel + T-capped tick line + 50 px gutter photo window; the r50 split-bar card and the frosted-card / circle zig-zag over a route map are not on the list.

---

## Key visual concept

### (1) Reference first screen: concept, story, signature motion
- **What it shows** (`ref/logisteed-first.png`): a white page; a 3-row header (wordmark left, brand mark right, utility row, centred menu); a huge calm catch line "Taking on the Future" centred at ~100 px with wide tracking; a thin ink tick line with a T-cap dropping from it into a **wide framed window** (50 px gutters) of soft blue-to-coral colour wash, carrying a 3-line white lead about going beyond the conventional domain of logistics.
- **Story**: logistics stepping past its usual job into a calm, confident future; the line is the thread from the promise into the world it opens.
- **Signature motion**: lead lines fade in on load, the tick line reads as being drawn into the window, sections fade up as they enter (`.js-scroll-view` → `.isView`, IO rootMargin −75 px, once; ~.8 s ease, RT(g)); header turns translucent after the fold; anchor scroll is smooth with 92–100 px padding.

### (2) Our translation (same frame, same line, same motion idea, same image type: photographs)
- **The scene**: a depot dock in morning daylight. **P01**: a dock lead (woman, 40s, high-vis vest over a plain grey sweatshirt, clipboard in one hand, pencil in the other) **counts a tall stack of pallets with olive-painted block ends against a paper tally**; behind her a **trailer stands at the dock with its doors open**, more painted stacks inside; white concrete, soft overcast light, high-key.
- **The story**: "**Pallets that stay in circulation.**" LOGISTEED's "beyond the conventional domain" becomes "beyond owning pallets": the pool keeps the pallet moving between docks instead of sitting on your books; the tick line is the count — the line from the promise into the stack being counted.
- **The window**: LOGISTEED's gradient window becomes the photo window (same 50 px gutters, same no-radius frame, same position under the line). Text that LOGISTEED put inside the window goes onto the **solid panel** (hero_text on-solid-panel).
- **The motion**: on load the **tick line draws downward** (scaleY 0→1, .9 s ease, .3 s delay) into the photo; the lead lines fade in (.8 s ease, 120 ms steps); the three cards rise 16 px and fade in (.8 s ease, 120 ms steps, after the line); the photo drifts with `sp-parallax` 8 %; the header is translucent white with blur (CSS only).
- **The composition** (strip / on-solid-panel / card-row) is followed exactly: **strip** = the wide short photo window inset at 50 px; **on-solid-panel** = all hero text on the solid `#E4E8DE` panel above it; **card-row** = three cards across the foot (a horizontal scroll strip on small screens). **Not full-bleed, no text over the photo.**

### (3) KV checklist (all on the home first screen at 1440×900, visible)
| # | Reference element | Our counterpart | Position (1440×900) | Motion | Image |
|---|---|---|---|---|---|
| 1 | Centred ~100 px catch line, wide tracking (RT(b)) | H1 "Pallets that stay / in circulation." Hanken Grotesk **700 5rem / 1.0**, ls .02em, ink, left in the panel; eyebrow above | panel x 50–1390, y 136–396; H1 x 106–850, y 196–356 | none (hero: no reveal) | — |
| 2 | 1 px tick line with T-cap into the window (RT(f)) | same: 1 px `#1E241B`, cap 12 px, 120 px long, lower 64 px over P01 | x 720, y 380–500 | draws down on load .9 s ease (static: drawn) | — |
| 3 | Framed gradient window 1340 wide at 50 px gutter, r0 (RT(e)) | **P01** photo window: dock lead counting a painted stack against a paper tally, trailer doors open behind | x 50–1390, y 396–756 (1340 × 360), r0 | `sp-parallax` `--sp-par: 8%` | **P01** |
| 4 | 3-line lead in the window (RT(b)) | 3-line lead on the panel, right column | x 900–1334, y 266–356 | fade in on load .8 s, 120 ms steps | — |
| 5 | Below-the-fold content cards peeking (Services card r50, network cards r30) | **card-row**: 3 frosted r30 cards with Ø72 circle thumbs: "Pallet types / Four sizes, one pool" · "Open an account / No deposit, five working days" · "The monthly tally / Count in, count out" | x 100–1340 (3 × 396, gap 26), y 708–884, overlapping the window foot by 48 | rise 16 px + fade on load, 120 ms steps (not sp-reveal) | **P02, P03, P04** |
| 6 | Outline pill r80 with chevron (RT(d)) | the one CTA "Open an account" as header pill (filled olive) + card 2 link; same pill repeats in §2, §5, §6, §8 | header x 1170–1390, y 14–54 | hover bg/opacity .3 s, chevron +4 px .3 s | — |
| 7 | 3-row header, centred menu (RT(c)) | 2 rows: wordmark left + phone + CTA pill right; centred anchor menu below | y 0–112 | translucent white + blur (CSS) | — |

- Every image in the table (P01–P04) is in §6 and marked HOME.
- "Adapt, don't copy" means no LOGISTEED image, text, logo, gradient or map is reused; **the solid catch-line field, the T-capped tick line, the 50 px framed window, the peeking cards, the pill and the centred menu are all kept.**

---

## 3. Home page (one long landing page; anchor menu; one CTA "Open an account")

### First-screen composition (1440×900)
**hero_composition = strip · hero_text = on-solid-panel · hero_footer = card-row · hero_fingerprint = strip/on-solid-panel/card-row**
- **strip, how**: `kp-hero` (Group, full width, white, `overflow-x: clip`, padding 24 50 16). Inside: `kp-hero__panel` (below) and directly under it `kp-hero__window` (Group, **`sp-parallax`**, `--sp-par: 8%`, height 360, `overflow: clip`, r0, no border, no clip-path) holding `figure > img` P01 (`object-fit: cover; object-position: 62% 55%` — the dock lead and her stack sit in the right half, the trailer doors right of them; the left 40 % is open dock floor and sky-white wall so nothing important is under the tick line or the cards). The window is the **strip**: 1340 × 360, ratio ≈ 3.7:1, 50 px from both viewport edges.
- **on-solid-panel, how**: `kp-hero__panel` (Group, background `#E4E8DE` solid, width 1340, height 260, padding 32 56 40, `display: grid; grid-template-columns: 1fr 434px; column-gap: 50px; align-items: end`). Left column: eyebrow "PALLET POOLING · SIX DEPOTS · SINCE 2011" Albert Sans 700 .8125rem caps ls .14em `#5C6652` (y 168); **H1** "Pallets that stay / in circulation." Hanken Grotesk **700 5rem / 1.0**, ls .02em, `#1E241B`, two lines (`<br>` after "stay"), y 196–356. Right column: 3-line lead "We own the pallets and you use them. We issue them to your dock, count them once a month and collect them every Tuesday and Friday." Albert Sans 400 1.125rem / 1.65 ink, bottom-aligned with the H1 (y 266–356). No button in the panel (the CTA is in the header and card 2).
- **Tick line**: an empty decorative Group `kp-tick` (aria-hidden) absolutely positioned **inside `kp-hero`** (not in the moving layer, not a text label): `left: 50%; top: 244px (relative to hero); width: 1px; height: 120px; background: #1E241B; z-index: 2`, T-cap = `::before` 12 × 1 px centred at its top (no `content` text, `content: ""`). Desktop/tablet ≥ 782 only; on mobile it is an in-flow 1 × 48 px line between panel and photo.
- **card-row, how**: `kp-cardrow` (Group, `display: grid; grid-template-columns: repeat(3, 396px); gap: 26px; justify-content: center; margin-top: -48px; position: relative; z-index: 2`). Each `kp-card` (link to its anchor) 396 × 176: `background: rgba(255,255,255,.86); backdrop-filter: blur(20px)`, 1 px `#D5D9CF`, **r30**, padding 24 28, `display: grid; grid-template-columns: 72px 1fr 16px; gap: 20px; align-items: center`. Circle thumb Ø72 (`border-radius: 50%`, `object-fit: cover`): P02 / P03 / P04. Text: label Albert Sans 700 .875rem `#5C6652` ("01 Pallet types" / "02 Open an account" / "03 The monthly tally"); title Hanken Grotesk 700 1.25rem / 1.4 ink with the **split bar** (2 × 28 px, small variant of T2) ("Four sizes, one pool" / "No deposit, five working days" / "Count in, count out"); one line Albert Sans 400 .9375rem / 1.6 `#4D5547`. Chevron 7 px ink at right; hover: chevron +4 px, bg `rgba(255,255,255,.96)`, .3 s ease. Links: `#types`, `/open-an-account/`, `#account`.
- **Header (nav centered)**: `kp-header`, `position: sticky; top: 0; z-index: 50; background: rgba(255,255,255,.88); backdrop-filter: blur(12px)`; 1 px `#D5D9CF` bottom hairline. Row 1 (y 0–64): wordmark x 50; right: phone "030 4410 2208" Albert Sans 500 .875rem `#4D5547` + **filled pill "Open an account ›"** (`#5C6652`, white, Albert Sans 700 .9375rem, r80, padding 9 28, hover `#4A5342`). Row 2 (y 64–112): the **one** menu, centred: Why a pool · Pallet types · The pool · Opening an account · Fees · Yard notes (anchors `#why`, `#types`, `#pool`, `#account`, `#fees`, `#notes`), Albert Sans 400 1rem ink, gap 30 (RT nav). Inner pages use the same menu with `/#why` etc. `html { scroll-behavior: smooth; scroll-padding-top: 128px }` (RT(g) 92–100 + our taller header). Language links, About, Depots, Accounts, Contact, Depot waitlist, Privacy, Terms in the footer.
- **Saturated share**: P01 high-key, low saturation; `#E4E8DE` S .04; `#5C6652` S .20 (pill only). Target ≤ 6 %; hard cap 15 % (`check-first-screen.py`); plan cap 30 % (reference measured 17 %, RT(a), from its gradient — ours is a photo, so far lower).
- No table, no form, no search, no inputs in the first screen. Exactly one menu. No cut-outs. No vertical text.
- **1280×800**: header 104 (row 1 60, row 2 44); panel 1180 × 240 (x 50–1230, y 128–368), H1 **4.5rem**, lead column 400; tick x 640, 100 px; window 1180 × 300 (y 368–668); cards 3 × 364, gap 20, 164 tall, y 624–788.
- **782–1023 px**: panel single column (eyebrow, H1 3.5rem, lead under it); window 300 tall at 32 px gutters; card-row becomes a **horizontal scroll strip** (`overflow-x: auto; scroll-snap-type: x mandatory`, cards 320 wide, snap start, 24 px side padding) — the scroll stays inside the strip, the page never scrolls sideways.
- **Mobile 390×844** (normal flow, single column, **no absolute text, no vertical text**): header 64 (wordmark left, "Menu" button right; the CTA pill moves into the overlay and into card 2) → panel full width (16 px gutters, padding 24 20): eyebrow (2 lines allowed) → H1 **2.75rem / 1.04**, 3 lines → lead → tick line 1 × 48 px centred, in flow → P01 window 358 × 220 (`--sp-par: 6%`) → card-row as a **horizontal scroll strip** (cards 300 × 168, gap 12, snap, margin-top −32 px, no reveal on the children). Nothing overlaps the H1.

### Block order
**header → §1 hero strip (KV, T1) → §2 #why "Why a pool" tint band + r50 card (T2) → §3 #types "Pallet types" 4 cards → §4 #pool "The pool, in numbers" frosted cards + circles over the route map (T3) → §5 "We collect from your dock" framed parallax band → §6 #account "Opening an account" 4 stages row → §7 #fees "Rental and fees" tint band + r50 card with the fee table (T2) → §8 #notes "Yard notes" grey news panel → §9 #apply CTA panel + Depot waitlist → footer**

| § | Block | Purpose | Layout & images | Copy |
|---|---|---|---|---|
| 1 | Hero strip (KV, T1) | scene and promise | solid panel + tick + **P01** window + card-row **P02–P04** | eyebrow, H1 5 words, lead 28 words, 3 cards |
| 2 | `#why` "Why a pool" (T2) | the story: why owning pallets costs more than it looks | `#ECEEE8` band, padding 110. Section word + 2-segment rule + lead statement "Your dock keeps the pallets moving, not your books." (2 lines). **White r50 card** 1240, padding 60 50, 2 columns: left x 150–760 split-bar H3 "A pallet you own is a pallet you count, store and chase." + **3 narrative paragraphs**; right x 810–1290 **P05** 480 × 360 (4:3, r30). Bottom-right of card: outline pill "How an account opens ›" → `#account` | ≈ 230 words |
| 3 | `#types` "Pallet types" | what the pool issues | white, padding 110. Section word + rule + lead "Four sizes, all four-way, all with painted ends." Four cards in one row (4 × 290, gap 26, x 100–1340), white, 1 px `#D5D9CF`, **r30**, `overflow: clip`: photo 290 × 218 (4:3) **P06–P09** on top; padding 24 28: split-bar H3 (24 / 1.6 / 700) "Pool 1208"; spec lines (size, weight, load) Albert Sans .9375rem / 1.8; issue fee "€2.40 issue fee" Hanken Grotesk 700 1.125rem `#5C6652`. Under the row centred outline pill "All pallet types ›" → `/pallet-types/`. `sp-stagger` + `sp-reveal--up` on cards | 4 × 25 words + lead |
| 4 | `#pool` "The pool, in numbers" (T3) | proof of scale | white with the SVG route map ground (1240 × 820, centred, `#C9D1C0`), padding 110. Section word + rule + lead "Six depots, two runs a week, one count a month." Left: 3 **frosted r30 cards** zig-zag (positions in T3) with figures **48,000** "pallets in the pool" · **6** "depots" · **11** "days on a dock, on average"; right: circles **P10, P11, P12** (Ø370 / Ø350 / Ø370). Figures `sp-reveal sp-count`; cards `sp-reveal--up` | 3 labels + 3 short lines |
| 5 | "We collect from your dock" | the service rhythm, a breath | **framed parallax band** x 100–1340 (1240 × 420, r0, RT banner 1240 wide) `sp-parallax` `--sp-par: 10%` with **P13**; foreground (sibling, not in the moving layer): two **white boxed labels** centred (RT banner): small box "Every Tuesday and Friday" Albert Sans 500 1.125rem ls .06em, padding 4 16; big box "We collect from your dock." Hanken Grotesk 700 3rem, padding 6 24, ink on white. Under the band, right-aligned: outline pill "See the six depots ›" → `/depots/` | 2 lines |
| 6 | `#account` "Opening an account" | the process | white, padding 110. Section word + rule + lead "Four stages, about two weeks from first call to first pallet." Row of **4 columns** (x 100–1340, 4 × 310) with a 1 px `#D5D9CF` top rule and 1 px vertical hairlines between columns, padding 40 30: numeral "01"–"04" Hanken Grotesk 700 4.375rem `#5C6652` (no count), H3 24 / 48 / 700 with split bar, 2 sentences, meta line Albert Sans 700 .875rem `#5C6652` ("1 working day · Sun-hee" / "45 minutes · Jonas" / "5 working days" / "next Tue or Fri run · Lucía"). Centred under: **filled pill "Open an account ›"** + text "or call 030 4410 2208". `sp-stagger` + `sp-reveal--up` on the 4 columns | 4 × 35 words |
| 7 | `#fees` "Rental and fees" (T2) | decision | `#ECEEE8` band. Section word + rule + lead "No deposit, no joining fee, no minimum term." **White r50 card** 1240, padding 60 50: split-bar H3 "Seven lines on one monthly invoice", **fee table full card width (1140)**, 7 rows (§0), price column `nowrap` right; note with the worked example; outline pill "Fees in full ›" → `/fees/`. **No reveal** | 7 rows + 40 words |
| 8 | `#notes` "Yard notes" | 3 posts | white, padding 110. Section word + rule. **Grey news panel** `#ECEEE8`, r30, 1240, padding 40 60 (RT grey news panel): 3 dated rows 80 px, 1 px `#D5D9CF` rules: date Albert Sans 700 .875rem `#5C6652` (130 px) · category chip (r16, bg white, `#5C6652` text, .8125rem, RT(d) tag chips) · title Hanken Grotesk 600 1.125rem · chevron. Link "All yard notes ›" right. No images | 3 titles |
| 9 | `#apply` "Open an account" + Depot waitlist | the repeated CTA + waitlist | framed **olive panel** `#5C6652` x 50–1390 (gutters 50, r0, padding 80 90 — echoes the hero window frame), 2 columns: left white text: H2 "Open an account" Hanken Grotesk 700 3rem white, 2 sentences (`#E4E8DE`), **white filled pill "Open an account ›"** (`#5C6652` text) → `/open-an-account/`, phone + hours line. Right: **white r30 card** (padding 40) "Depot waitlist" H3 + 2 sentences + **newsletter slot** (email + submit + notice; light tokens). **No reveal on the panel or form** | ≈ 80 words |
| 10 | Footer `#1E241B` | address, hours, pages, languages | white wordmark (bars `#C9D1C0`), address + hours; 3 link columns (The pool: Pallet types, Opening an account, Fees, Depots, Accounts · Company: About, Yard notes, Depot waitlist, Contact · Legal: Privacy, Terms); language links EN · zh-TW · ja · FR · DE (each labelled in its own language in the locale files); © line, 1 px `rgba(255,255,255,.16)` rule | — |

**Home photo positions**: P01 (§1), P02, P03, P04 (§1 cards), P05 (§2), P06, P07, P08, P09 (§3), P10, P11, P12 (§4), P13 (§5) = **13 positions, 13 unique images**, all visible in static mode. ≥ 8 ✓. No repeats on the home page.

**Home word count**: ≥ 250 required; planned ≈ 900 (hero 45 + §2 230 + §3 130 + §4 40 + §5 15 + §6 160 + §7 70 + §8 30 + §9 80 + cards 30). ≥ 3 narrative paragraphs ≥ 20 words: §2's three.

Notes per block:
1. **§2 paragraphs**: (1) Mira's 14 years as a dock lead: counting owned pallets every Friday, about one in nine written off a year, a yard corner full of broken ones nobody would repair (≈ 75 words). (2) What the pool changes: we own the pallets, you rent the days you use them; we issue, collect on Tuesday and Friday, repair in Ostmark and repaint the block ends olive so a pool pallet is seen at a glance on any dock (≈ 80 words). (3) What we do not do: no deposit, no minimum term, no charge for pallets your customer keeps when you transfer them — €0.35 moves them to their account (≈ 60 words). **P05**: a yard corner with mixed unpainted owned pallets stacked high against a fence, a worker looking at them.
2. **§3 cards**: Pool 1208 "1200 × 800 mm · 25 kg · 1,500 kg dynamic" €2.40 (P06); Pool 1210 "1200 × 1000 mm · 32 kg · 1,250 kg dynamic" €2.80 (P07); Half 0806 "800 × 600 mm · 10 kg · 500 kg dynamic" €1.90 (P08); Quarter 0604 "600 × 400 mm · 5 kg · display" €1.40 (P09). Each card links `/pallet-types/#1208` etc.
3. **§4 figures**: "48,000" + "pallets" / label "In the pool"; "6" + "depots" / label "Collection"; "11" + "days" / label "Average time on a dock". One line under each figure (Albert Sans .9375rem): "Every one repaired and repainted in Ostmark." / "Ostmark, Brenford, Larrow Quay, Halden Cross, Wickmere, Tolland Junction." / "Issued Monday, back on the next Tuesday or Friday run."
4. **§6 stages** = §0 stages (Ask · Yard visit · Agreement · First issue). Not a vertical timeline, not a step grid (4 columns in one row).
5. **§7 note**: "Example: 200 Pool 1208 pallets kept 11 days cost €480 issue + €66 hire = €546 a month, excluding VAT. Pallets your customer keeps move to their account for €0.35 each."
6. **§9**: "Tell us your dock and roughly how many pallets leave it each week. Jonas visits within five working days of your call." · hours line "Customer desk Monday–Friday 07:00–17:00".

### Comparison with the most recent themes (must not match)
| # | Moku Floors | Keikan Planning | Kuren College | Shikai Eye Clinic | **Kasan Pallets** |
|---|---|---|---|---|---|
| 1 | white panel + card grid + right-flush photo + info bar | split hero + booking strip | header over photo, hero with wedge | strip + bar, triptych hero | **solid panel + T-capped tick line + 50 px-gutter photo strip + card row** |
| 2 | narrative + founder photo | narrow-column intro | week sheet | problem narrative | **tint band + r50 split-bar card (narrative + photo)** |
| 3 | arc band 3×2 tiles | grey band + feature card / 2×2 | sticky-media narrative | what we see rows | **4 type cards r30 with photos** |
| 4 | offset wide photo + 4-up | parallax street band | figures | morning | **frosted figure cards + circle photos over route map** |
| 5 | species table | hairline audience rows | three outline cards | parallax band | **framed parallax band with white boxed labels** |
| 6 | room plan process | scroll-snap case cards | parallax band | who | **4-stage hairline row with 70 px numerals** |
| 7 | audience | 4-cell process strip | people rows | case notes | **fees in r50 card on tint band** |
| 8 | prices | fees | fees table | fees | **grey r30 news panel, dated rows** |
| 9 | journal rows | field notes | posts | field notes | **olive framed CTA panel + waitlist card** |
| 10 | visit arc band | request band | entry band | sheet curve | footer |

Why it is not the same: none of the four opens with a solid panel above a short framed photo strip with a tick line crossing into it; none uses r50 cards with a diagonal split bar, frosted cards over a route map with circle photos, or centred 64 px section words with a two-colour rule. Keikan's and Kuren's parallax bands are full-bleed; ours is framed at 100 px gutters with boxed labels. Keikan's 4-cell process strip is a compact strip of cells; ours is a ruled 4-column row with 70 px numerals inside the page rhythm. Fees follow the cards rather than a table on a plain band.

---

## 4. Inner pages (12 pages + Yard notes list + 3 posts)

Every page: same 2-row header and centred menu (anchors as `/#why` …), T1 tick head (or a plain panel head on utility pages), section words with the 2-segment rule, 1240 container, dark footer. Same-page images never repeat.

| Page (slug) | Core content | Techniques | Images |
|---|---|---|---|
| **About** (`about`) | 2011; Mira's 14 years on the dock; the name; what the pool does (§0 sentence); the 7 people as **ruled name rows** (name · role · one line, 2 columns × 4 rows, no portraits grid); the day routine | **T1 head**, **T2** r50 card "Why Mira started the pool", **T3** "Since 2011" frosted cards (2011 · 7 people · 6 depots) + circles | P14 head, P11, P15, P18 |
| **Pallet types** (`pallet-types`) | one section per type (`#1208`, `#1210`, `#0806`, `#0604`): size, entry, weight, loads, what it suits, issue fee; the painted ends; inspection grades (A reissue, B repair, C recycle); the 4-row type table | **T1 head**, **T2** one r50 card per type with split bar, **T3** frosted spec chips over the route map | P02 head, P06, P07, P08, P09 |
| **Opening an account** (`open-an-account`) | the 4 stages in full; what to have ready (dock doors, weekly volume, customer docks); the **application form** `#apply` (booking/enquiry slot) | **T1 head**, **T2** r50 card with the 4-stage row and the form panel | P03 head, P17, P05 |
| **Fees** (`fees`) | the 7-line fee table; the type table issue fees; worked example; invoice on the first working day; transfers; loss charges; payment 30 days | **T1 head**, **T2** r50 cards with tables (full width) | P04 head |
| **Depots & collection** (`depots`) | 6 depots: address line, gate hours, collection days, which types stocked; how a collection run works (Amara); the repair shop (Pieter) | **T1 head**, **T2** r50 card with the depots table, **T3** 6 frosted depot cards over the route map + P12, P10 circles | P15 head, P12, P10, P13 |
| **Accounts we run** (`accounts`) | 3 cases (`#hollin`, `#greenrow`, `#tarn`): what they had before, monthly numbers, what changed | **T1 head**, **T3** each case a frosted figure card beside a circle photo, alternating sides | P16 head, P01, P07, P08 |
| **Yard notes** (`notes`) | posts list (role `posts`, empty) | archive: grey r30 news panel with dated rows + 2:1 thumb right | — |
| **Depot waitlist** (`newsletter`) | what you get (an email when a depot opens near you; a one-page monthly pool bulletin); the subscribe slot | panel head (no photo), **T2** r50 white card on tint band holding the form | P13 |
| **Contact** (`contact`) | desk hours, phone, email, head office, gate hours; contact form slot | panel head, **T2** r50 card (address left, form right) | P17 |
| **Privacy** (`privacy`) | plain legal text | panel head, 760 text column, no reveal | — |
| **Terms** (`terms`) | account terms summary (hire days, transfers, loss, collection) | same | — |
| **Thanks** (`thanks`) | after a signup or application: what happens next (reply within 1 working day) | panel head + outline pill back to home | — |
| Posts ×3 | §0 yard notes | single: 760 text column in 1240, featured image 2:1 r30 above, split-bar H3s | P18 (post 1), P04 (post 2), P16 (post 3) |

Standard pages map: home, about, news (→ Yard notes), article (→ post 1), category (→ *Pool*), tag (→ *inspection*), newsletter (→ Depot waitlist, its own page), contact (→ Contact). Templates: `front-page`, `page`, `page-newsletter` (or page), `page-contact` (or page), `single`, `archive`, `category` (or archive), `tag.html` (from archive, label TAG), `search`, `404`, `index`. Exactly one page with role `posts` (Yard notes). Posts have categories and tags.

Technique carry-over count: T1 on 6 inner pages (About, Pallet types, Opening an account, Fees, Depots, Accounts); T2 on 7 (About, Pallet types, Opening an account, Fees, Depots, Depot waitlist, Contact); T3 on 4 (About, Pallet types, Depots, Accounts). ✓ ≥ 4.

---

## 5. Colour and type

### Colour (reference relationship and areas; LOGISTEED's hues replaced by the plan's olive; reasons below)
| Token (theme.json slug) | Hex | Role | Source | First-screen share |
|---|---|---|---|---|
| `base` | `#FFFFFF` | page ground, cards | RT(a) `#FFFFFF` (same) | ≈ 30 % |
| `ink` | `#1E241B` | H1, text, tick line, footer | RT(a) ink `#00132C` (navy-black → olive-black, same lightness) | ≈ 6 % |
| `body` | `#4D5547` | secondary text | — | ≈ 1 % |
| `accent` | `#5C6652` | figures, labels, CTA fill, rule segment 1, bar half 1 | row hex "kaimiru-cha" olive (replaces RT(a) accent blue `#1A5FE8`) | ≈ 1 % |
| `accent-deep` | `#4A5342` | hover | — | — |
| `point` | `#B8863B` | rule segment 2, bar half 2 (only) | replaces RT(a) red `#E60019` in the split bar | < .1 % |
| `panel` | `#E4E8DE` | hero / page-head solid panel | RT(e) window area → solid wash (S .04) | ≈ 20 % |
| `tint` | `#ECEEE8` | §2 / §7 bands, news panel | RT(a) neutral panel `#EBECEE` (same L, olive cast) | — |
| `wash` | `#C9D1C0` | route map lines, footer wordmark bars | — | — |
| `hairline` | `#D5D9CF` | header rule, card borders, table rules | RT(a)(d) `#D6D7D9` (same L) | < 1 % |
| photo | high-key daylight | — | RT(e) window area ≈ 17 % → photo | ≈ 30 % |

- **Why the hues change**: LOGISTEED's blue `#1A5FE8` and red `#E60019` are its corporate identity (its logo colours); copying them would read as their brand and break the plan's "quiet palette". The row fixes palette "kaimiru-cha" olive `#5C6652`. We keep **every role and area**: white ground, near-black ink, one accent for figures/labels, a two-colour split bar and rule (olive + pallet-paint ochre instead of blue + red), a cool-grey neutral panel (olive-cast, same lightness), the same hairline lightness. Shikai Eye Clinic's `#5A6A64` is a blue-green grey (hue ≈ 157°); ours is olive (hue ≈ 90°) with an ochre point, so the main colour does not repeat.
- **First-screen saturation**: target ≤ 6 % (S > .35); hard cap 15 % (`check-first-screen.py`); plan cap 30 %. The olive pill and the split bars are the only accent pixels.
- Contrast: ink on `#E4E8DE` 13.6:1; white on `#5C6652` 6.2:1; `#5C6652` on white 6.2:1 (labels 13–16 px bold OK); `#4D5547` on white 7.9:1; `#B8863B` is decorative only (never text).

### Type (font_direction **sans**: Latin sans for headings and body + Noto Sans TC / JP, CJK gothic)
- **Headings**: **Hanken Grotesk** (variable, wght 100–900) — `"Hanken Grotesk", "Noto Sans TC", "Noto Sans JP", system-ui, sans-serif`.
- **Body**: **Albert Sans** (variable, wght 100–900) — `"Albert Sans", system-ui, -apple-system, "Segoe UI", sans-serif`.
- **zh-TW** (`:root:lang(zh*)`): display `"Hanken Grotesk", "Noto Sans TC", sans-serif`; body `"Albert Sans", "PingFang TC", "Microsoft JhengHei", sans-serif` (body never contains Noto Sans TC or any Japanese font).
- **ja** (`:root:lang(ja)`): display `"Hanken Grotesk", "Noto Sans JP", sans-serif`; body `"Albert Sans", "Hiragino Sans", "Yu Gothic", "Meiryo", sans-serif`.
- No serif or Mincho anywhere. CJK headings ≈ 0.75 × Latin sizes (H1 3.75rem, section word 3rem, lead 1.875rem), body line-height 1.85 (Latin 2.0), caps labels `text-transform: none` and letter-spacing .04em under `:lang(zh*)`, `:lang(ja)`. fr/de: `hyphens: auto` on body; headings `hyphens: manual; overflow-wrap: anywhere` guard so German compounds never overflow the hero panel.
- Load **all** fonts through theme.json `fontFamilies` + `fontFace` (Hanken Grotesk, Albert Sans, Noto Sans TC subset 500/700, Noto Sans JP subset 500/700; woff2 in `assets/fonts/`, each listed in theme-meta.json `fonts[].files` with licenseFile (OFL), each family named in readme.txt). Use the Hokuto/Hada subsetting workaround. Editor and front end identical: copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and require it. `check-editor-fonts.mjs` must pass en and zh-TW.

| Use | Family / weight | Size / line-height | Extras | Source token |
|---|---|---|---|---|
| H1 hero | Hanken Grotesk 700 | **5rem / 1.0** (1280: 4.5rem; 782–1023: 3.5rem; 390: 2.75rem / 1.04) | ls .02em, sentence case | RT(b) catch ~100 px, ls .08em (reduced to fit the panel; ≥ 4.25rem ✓) |
| theme.json `huge` | — | 5rem | largest preset ✓ | — |
| Section word (H2) | Hanken Grotesk 700 | **4rem / 1.2** (390: 2.5rem) | centred, ink | RT(b) 64 / 76.8 / 700 |
| Lead statement | Hanken Grotesk 700 | **2.5rem / 1.8** (390: 1.5rem / 1.6) | centred, max 1140 | RT(b) 40 / 72 / 700 |
| Page H1 (tick heads) | Hanken Grotesk 700 | 3.75rem / 1.05 | left | — |
| Card H3 | Hanken Grotesk 700 | **1.5rem / 2** | split bar | RT(b) 24 / 48 / 700 |
| Figures | Hanken Grotesk 700 | **4.375rem / 1** | `#5C6652`, tabular | RT(b) numerals 70 / 700 |
| Labels | Albert Sans 700 | .875–1rem | `#5C6652` | RT(b) small label 14–16 / 700 |
| Body | Albert Sans 400 | **1rem / 2** | ink | RT(b) body 16 / 32 |
| Lead (hero) | Albert Sans 400 | 1.125rem / 1.65 | | — |
| Nav | Albert Sans 400 | 1rem | ink | RT nav ~15–16 |
| Buttons / pill | Albert Sans 700 | 1rem | r80, padding 8 64 (outline) / 9 28 (header) | RT(d) |
| Eyebrow / micro | Albert Sans 700 | .8125rem | caps, ls .14em, `#5C6652` | — |
theme.json sizes: `small` .875rem, `medium` 1rem, `large` 1.5rem, `x-large` 2.5rem, `xx-large` 4rem, `huge` 5rem.

---

## 6. Photos (18, Grok, one at a time; Read every one; redo any with text, letters, numbers, logos, brand marks, bad hands or faces, or style drift)

**STYLE** (one string for the whole theme; `IMAGE_STYLE="<STYLE>" scripts/grok-image.sh out.webp "<subject>"`):
> High-key documentary photograph, bright soft overcast daylight, white and pale grey concrete, clean modern logistics depot, muted olive green and warm grey tones, low saturation, lifted shadows, airy and calm, 35mm lens at eye level, generous negative space, candid adults at work in plain unbranded workwear and high-visibility vests without any print, diverse crews, natural skin tones, wooden pallets with olive-painted block ends, international-neutral setting, no Japanese elements, no text, no letters, no numbers, no logos, no brand names, no signage, no labels, no watermark.

| # | Subject (prompt core) | Crop | Used on | Home |
|---|---|---|---|---|
| P01 | a dock lead (woman, 40s) in a plain high-vis vest over a grey sweatshirt stands beside a tall stack of wooden pallets with olive-painted block ends, counting with a pencil against a clipboard; behind her a trailer at a loading dock with its rear doors open and more painted stacks inside; wide view, subject in the right half, open pale floor on the left | 16:9 → 1340×360 | Home hero window; Accounts (Hollin) circle | **HOME** |
| P02 | close-up of the ends of many wooden pallets stacked high, every block end painted matt olive green, soft daylight | 1:1 | Home card 1 (Ø72); Pallet types head | **HOME** |
| P03 | at a small depot office window, a man (40s) and a woman (30s) sit at a plain table going through a paper agreement on a clipboard, a pen in hand, depot yard visible outside | 1:1 / 16:9 | Home card 2 (Ø72); Opening an account head | **HOME** |
| P04 | a blank clipboard and a pencil resting on top of a stack of olive-ended pallets, out of focus loading dock behind, no writing visible | 1:1 / 16:9 | Home card 3 (Ø72); Fees head; post 2 | **HOME** |
| P05 | a yard corner where mixed unpainted old wooden pallets, some broken, are stacked high against a chain fence; a worker in a plain vest looks at them, hands on hips | 4:3 | Home §2 card; Opening an account | **HOME** |
| P06 | a neat stack of standard rectangular wooden pallets with olive-painted ends on a clean concrete warehouse floor, three-quarter view, plain white wall | 4:3 | Home §3 (Pool 1208); Pallet types | **HOME** |
| P07 | a forklift lowering a single larger square wooden pallet with olive-painted ends onto a stack, warehouse daylight | 4:3 | Home §3 (Pool 1210); Pallet types; Accounts (Greenrow) | **HOME** |
| P08 | a small half-size wooden pallet with olive ends loaded with neat plain cardboard boxes, standing in a clean bright warehouse aisle | 4:3 | Home §3 (Half 0806); Pallet types; Accounts (Tarn) | **HOME** |
| P09 | a small quarter-size display pallet with olive ends carrying plain unlabelled crates of apples, in a bright shop back room | 4:3 | Home §3 (Quarter 0604); Pallet types | **HOME** |
| P10 | a forklift driver (Black man, 30s) carrying a tall stack of olive-ended pallets across a bright open depot yard | 1:1 | Home §4 circle; Depots circle | **HOME** |
| P11 | in a bright repair shop, a man (50s, grey beard, canvas apron) checks a pallet deck board with a hammer, other pallets waiting on trestles | 1:1 | Home §4 circle; About circle | **HOME** |
| P12 | high view of a depot yard with long tidy rows of stacked olive-ended pallets on pale concrete, a few people walking | 1:1 | Home §4 circle; Depots circle | **HOME** |
| P13 | a curtain-sided trailer at a loading dock being loaded with pallet stacks by a pallet truck, wide view, bright overcast day | 3:1 → 1240×420 (source 16:9) | Home §5 parallax band; Depots; Depot waitlist | **HOME** |
| P14 | the founder (woman, late 50s, short grey hair, plain olive jacket) at a depot office window looking out over the yard, a clipboard under her arm | 16:9 → 1340×300 | About head | — |
| P15 | a depot gate in early morning, a lorry waiting at the barrier, rows of pallet stacks behind a low fence, soft light | 16:9 → 1340×300 | Depots head; About circle | — |
| P16 | a bakery loading bay at dawn, plain bread crates stacked on olive-ended pallets, a worker pushing a pallet truck | 16:9 → 1340×300 | Accounts head; post 3 | — |
| P17 | at a customer desk with a large window over a yard, a woman (East Asian, 30s) on a headset making notes on paper | 4:3 | Opening an account; Contact | — |
| P18 | close-up of a hand with a brush painting the block end of a wooden pallet matt olive green, repair shop daylight | 2:1 | About; post 1 | — |

18 unique images; 13 on the home page; 0 cut-outs; each ≤ 300 KB webp, ≤ 2000 px. No image repeats within a page (per page in §4). Circles use the 1:1 sources with `border-radius: 50%` (masks only, not cut-outs).

---

## 7. Motion and scroll (sp-scroll; from stage-a "scroll-effect candidates")

Copy `pipeline/assets/sp-scroll/` unchanged into `assets/`; enqueue CSS + JS in `<head>` (not deferred); `add_editor_style('assets/sp-scroll.css')`. Effects chosen: **reveal--up with stagger** (LOGISTEED `.isView`), **count**, **parallax**. Hero: **no reveal**. Forms, fee tables, legal text: no reveal. Theme variables: `--sp-dist: 24px; --sp-dur: .8s; --sp-ease: ease` (RT(g) CSS transition ~.8 s ease).

| Where | Class | Source (LOGISTEED, RT(g)) | Trigger / time / easing |
|---|---|---|---|
| Section word + rule + lead groups (§2, §3, §4, §6, §8 and all inner sections) | `sp-reveal sp-reveal--up` on the heading Group | `.js-scroll-view` → `.isView`, IO rootMargin −75 px, threshold 0, once | IO enter (sp-scroll); .8 s ease; 24 px |
| §3 type cards; §6 four stage columns; Pallet types cards; About name rows | parent `sp-stagger`, children `sp-reveal sp-reveal--up` | same, blocks entering one after another | 120 ms steps |
| §4 frosted cards (each) + figures | card `sp-reveal sp-reveal--up`; figure paragraph `sp-count` inside | Network figures (their numerals appear with the card) | count 1.2 s easeOutCubic: "48,000", "6", "11" |
| §1 window; T1 photo on inner heads | `sp-parallax` `--sp-par: 8%` (mobile 6 %) | hero window stays calm while the page scrolls under the translucent header | CSS scroll-driven; JS fallback |
| §5 framed band | `sp-parallax` `--sp-par: 10%` (mobile 7 %) | network section's fixed map ground (moves slower than the page) | CSS scroll-driven |

**Hero load motion** (theme CSS only, no JS, no scroll listener; only under `html.sp-js:not(.sp-no-motion)` inside `@media (prefers-reduced-motion: no-preference)`; static/no-JS/editor = final state): `kp-tick` `transform-origin: top; animation: kp-draw .9s ease .3s both` (scaleY 0→1); lead lines and cards `animation: kp-rise .8s ease both` with delays .2/.32/.44 s (lead) and .9/1.02/1.14 s (cards), `kp-rise` = opacity 0→1 + translateY(16px)→0. These are not `.sp-reveal`, so the hero has 0 reveals.

**Hover** (RT(g)): pills `transition: background-color .3s, opacity .3s`; outline pill hover bg `#ECEEE8`; chevrons `transition: transform .3s ease` +4 px; cards `.3s ease` background. Hover transitions carry `transition-delay: 0s` on staggered children.

Count of `.sp-reveal` on home ≤ 60 % of blocks; 0 inside §1; none on §7 table, §9 panel/form, footer.

### 7.1 Parallax (required)
1. **Hero window** (`kp-hero__window`, Group `sp-parallax`): moving layer = `figure > img` **P01**; foreground = none on the photo (the panel, tick line and cards are siblings outside the window Group, so no text is in the moving layer). `--sp-par: 8%` desktop, 6 % ≤ 781 px (kept on mobile). LOGISTEED counterpart: the hero window is the calm field the page scrolls away from while the header turns translucent; we give the same window depth.
2. **§5 framed band** (`kp-band`, outer Group `position: relative` 1240 × 420; inner Group `kp-band__photo` with `sp-parallax`, `overflow: clip`, P13 `figure > img`); foreground = the two white boxed labels in a **sibling** Group absolutely centred over the band (≥ 782; on mobile the labels are in flow below the band top, still over the photo via grid stacking, not absolute). `--sp-par: 10%`, mobile 7 %. LOGISTEED counterpart: the network map held fixed while the content scrolls over it, and the 1240 wide photo banner with white boxed text (`ref/scroll-lg-cafe-4800.png`).
- `check-parallax.mjs` (desktop + mobile): layer displacement ≥ 6 px; 0 with reduced motion; reveal checks pass (≥ 3 hidden before entry: §2 heading, §3 cards, §4 cards, §6 columns).

---

## 8. Responsive rules (hard)
- **390 px first screen**: single column in normal flow; **no vertical text, no absolutely positioned labels over text**; nothing overlaps the H1; tick line in flow (1 × 48); card-row is a horizontal scroll strip inside its own container (snap), never page overflow.
- **No horizontal overflow** at 390 and 1280: `overflow-x: clip` on html/body, `kp-hero`, §4 (circle P12 crosses the right edge), §5.
- **Fee table, type table, depots table** (home §7, Pallet types, Fees, Depots): at ≥ 782 px they span the **full card width** (1140 inside the 1240 card; `width: 100%`, `table-layout: auto`); the price column `white-space: nowrap; text-align: right` and never clipped (check at 800 and 1280); no fixed column widths; no `overflow: hidden` on wrappers. At 782–1023 the r50 card padding drops to 40 24 so the table keeps ≥ 700 px.
- **Every table < 782 px stacks**: each row becomes a block — item bold on line 1, detail as a second line, price right on its own line; header labels for stacked cells written in markup as `<span class="kp-th">` (visually hidden ≥ 782), never CSS `content`.
- **T2 cards**: r50 → r30 below 782, padding 32 20; split bar unchanged. Section word 2.5rem, lead 1.5rem / 1.6.
- **T3**: < 1024 the cards stack in one column (max 520, centred) with circles in a row of three (Ø200) below; < 600 circles Ø150, the third still crosses the right edge (clipped). Route map scales (`width: 100%`).
- §3 four cards → 2 × 2 (< 1024) → 1 column (< 600). §6 four columns → 2 × 2 (< 1024) → 1 column with top rules (< 600) — still numbered rows, not a timeline (no connecting line).
- §5 band: < 782 full width minus 16 px gutters, 358 × 260; labels in flow.
- §9: < 1024 stacked (CTA text, then waitlist card); panel padding 40 20.
- Section padding 110 desktop (RT(c)), 64 mobile; container 1240 + 16 px gutters on mobile; hero/CTA frames at 50 px gutters ≥ 1024, 32 px 782–1023, 16 px mobile.

---

## 9. Similarity to the reference (target ≈ 80 %; numbers from reference-tokens.md)

Photographs and copy are our own; dimensions copy LOGISTEED's measured values unless noted.

| Dimension | LOGISTEED (RT) | Kasan Pallets |
|---|---|---|
| Ground / ink | `#FFFFFF` / `#00132C` (a) | `#FFFFFF` / `#1E241B` |
| Accent | blue `#1A5FE8` numerals, labels (a) | olive `#5C6652` numerals, labels |
| Split bar / rule | red `#E60019` + blue `#006AB7`, 2 × 40 px diagonal; 2-segment 40 px rule (a)(f) | olive `#5C6652` + ochre `#B8863B`, 2 × 40 px diagonal 135°; two 38 × 2 px segments |
| Neutral panel | `#EBECEE` (a) | `#ECEEE8` |
| Hairline | `#D6D7D9` (d) | `#D5D9CF` |
| First-screen saturation | ≈ 17 % gradient window (a) | ≤ 6 % (photo window) |
| Area split | white 60 / ink 8 / window 17 / grey 10 (a) | white ≈ 30 + panel 20 / ink 6 / photo window 30 / cards 10 |
| Hero | catch ~100 px centred, tick line T-cap, window 1340 at 50 px gutter, r0 (b)(e)(f) | H1 80 px on solid panel, tick line T-cap 120 px at x 720, window 1340 × 360 at 50 px gutter, r0 |
| Header | 3 rows ~179 px, centred nav (c) | 2 rows 112 px, centred nav (one menu), translucent |
| Container / gutters | 1240 (1140 inner), 50 px gutters (c) | 1240 (1140 inner), 50 px gutters |
| Section padding | 100–120 px (c) | 110 px |
| Section word | 64 / 76.8 / 700 centred (b) | 64 / 76.8 / 700 centred |
| Lead statement | 40 / 72 / 700 (b) | 40 / 72 / 700 |
| Card heading | 24 / 48 / 700 (b) | 24 / 48 / 700 |
| Body | 16 / 32 / 400 (b) | Albert Sans 16 / 32 / 400 |
| Numerals | 70 / 700 blue (b) | 70 / 700 olive |
| Heading → lead | 40 px (c) | 40 px |
| Card padding | 40–50 (c) | 60 50 (r50), 24 28 (r30) |
| Big card | white r50, no shadow (d) | white r50, no shadow |
| Stat cards | r30, 1 px `#D6D7D9`, blur(50px) rgba(255,255,255,.3) (d) | r30, 1 px `#D5D9CF`, blur(50px) rgba(255,255,255,.3) |
| Pill | outline r80, 1 px ink, padding 8 64, chevron 7 px at right 27 (d) | same |
| Tag chips | r15–18, bg `#EBECEE`, blue text (d) | r16, bg white on `#ECEEE8` panel, olive text |
| Circle photos | Ø 320–400, 1:1, toward the edge (e) | Ø 350–370, 1:1, one crossing the edge |
| Banner | 1240 wide, 16:5, white boxed text (e) | 1240 × 420 (≈ 3:1), white boxed labels, parallax |
| Image treatment | quiet daylight documentary photos of warehouses / ports (e) | high-key daylight documentary photos of docks / yards / repair shop |
| Decoration | tick line, split bar, 2-segment rule, line map, line icons (f) | tick line, split bar, 2-segment rule, dotted route map, line icons (our own) |
| Motion | isView fade-up ~.8 s ease, IO −75 px once; translucent header; smooth anchors; hover .3 s (g) | sp-reveal--up .8 s ease, once; stagger 120 ms; count 1.2 s; parallax 8 / 10 %; hero line draw .9 s; translucent header (CSS); smooth anchors; hover .3 s |

---

## 10. Forms (form contract v1: `steps/form-contract-v1` exists)
Read `pipeline/assets/forms/README.md`. Copy `shippress-forms.php` unchanged to `inc/`, the CSS and editor JS unchanged to `assets/`; require it in functions.php. Patterns stay literal block markup with a small PHP island for `shippress_form_slot`. **No form on the home first screen. No `sp-reveal` on any form, form panel or its wrapper.**

- **Opening an account (`open-an-account`, enquiry/booking, `#apply`)**: inside the T2 r50 card, a white panel 760 wide with 1 px `#D5D9CF`, r30, padding 40; title "Apply for an account" + line "We reply within one working day." `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`.
  - Fallback (buffered literal markup, unchanged class/href): filled pill "**Email the customer desk**" (`wp-element-button`, `mailto:hello@kasan-pallets.example?subject=<forms_apply_subject>`) + sentence "Opens your email app. Tell us your company, the dock address and roughly how many pallets leave it each week." Never link to /contact/ or the page itself.
  - Recommended CF7 fields (readme only; the theme does not create them), visible labels: company* · name* · email* · phone* · dock address* · pallet types (checkboxes: Pool 1208, Pool 1210, Half 0806, Quarter 0604) · pallets leaving per week (select: under 40, 40–100, 100–300, over 300)* · nearest depot (select: the 6 depots) · message (textarea) · consent* ("Kasan Pallets may contact me about this application") · submit "Send the application".
- **Contact (`contact`)**: right column of the T2 card. Same slot, kind contact. Fallback "**Email us**" → `mailto:hello@kasan-pallets.example?subject=<forms_contact_subject>` + one line. Fields: name*, company, email*, phone, subject, message*, consent*.
- **Depot waitlist (`newsletter`)**: standalone page (not an alias of Yard notes); r50 white card on `#ECEEE8` band. `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@kasan-pallets.example', 'label' => forms_email, 'submit' => forms_subscribe, 'notice' => forms_mail_notice, 'subject' => forms_mail_subject ) )`. Fields: email* (`type=email`, required) + submit + visible notice.
- **Home §9**: the same newsletter slot inside the white r30 card on the olive panel (light tokens). **Footer**: a link "Depot waitlist" only, no form.
- **Plugin order** (shared helper): newsletter MailPoet (explicit id) → MC4WP; CF7/WPForms only with an explicit dedicated newsletter id (never reuse the contact form). Contact/apply: CF7 → WPForms. Without plugins: required email + submit (native mailto POST with the entered address) + notice "this opens your email app; you are not on the list yet"; never claim success.
- **Tokens** (style.css → theme.json presets):
  - **Light** (apply, contact, waitlist, home §9): `--sp-form-accent: var(--wp--preset--color--accent)` `#5C6652`; `--sp-form-on-accent: #FFFFFF`; `--sp-form-radius: 12px` (inputs) and submit r80 pill via scoped CSS; `--sp-form-focus: #1E241B` (2 px outline, offset 2); `--sp-form-surface: #FFFFFF`; `--sp-form-text: #1E241B`. Inputs 1 px `#C9D1C0` border, 48 px high, Albert Sans 1rem; hover border `accent`. Labels Albert Sans 700 .875rem ink. Submit filled `accent`, white, Albert Sans 700 1rem, 48 px, padding 0 40, hover `#4A5342` .3 s. Checkbox/radio `accent-color: #5C6652`. Error: text and border `#A23B2A`, message under the field. Success: `#ECEEE8` panel, 3 px `accent` left rule, ink text.
  - **Dark** (`.kp-dark`, a form placed directly on the olive panel or the footer): surface `rgba(255,255,255,.08)`, text `#FFFFFF`, accent `#FFFFFF`, on-accent `#1E241B`, focus `#FFFFFF`, borders `rgba(255,255,255,.5)`, labels `#E4E8DE`, error `#FFC2B4`, success `#DDE6D3`. Tested even though shipped pages use the light card.
  - States styled: input, textarea, select, checkbox/radio, label, submit, focus-visible, disabled, error, success; scoped to CF7, WPForms, MailPoet, MC4WP (plus Jetpack / `.wp-block-form`) and `.sp-newsletter-fallback`; no global selectors.
- **i18n semantic keys** in `inc/i18n/en.php` (extract with `L10N_SEMANTIC=1`; en / zh-TW / ja / fr / de written as local rewrites; translate dynamic block attributes too):
  | Key | English |
  |---|---|
  | `forms_email` | "Work email" |
  | `forms_subscribe` | "Join the depot waitlist" |
  | `forms_mail_notice` | "This opens your email app. Send the message to join; you are not on the list yet." |
  | `forms_mail_subject` | "Depot waitlist: please add me" |
  | `forms_contact_subject` | "A question for Kasan Pallets" |
  | `forms_apply_subject` | "Account application" |
  | `contact_email` | "Email us" |
  | `apply_email` | "Email the customer desk" |
  | `forms_contact_note` | contact fallback sentence |
  | `forms_apply_note` | apply fallback sentence above |
- **Validation**: `form-runtime-check.php` in five locales without plugins; `repo-gates.sh forms`; a real CF7 check at 390 px and desktop on light and dark (`.kp-dark` test block). Never submit.

---

## 11. Home acceptance checklist (stage 1, en, `?sp-static` for shots)
- [ ] **Header**: 2 rows, 112 px, translucent white + blur, sticky; wordmark left, phone + filled olive pill "Open an account ›" right; **one** centred anchor menu (Why a pool · Pallet types · The pool · Opening an account · Fees · Yard notes); 1 px `#D5D9CF` hairline.
- [ ] **Hero = strip / on-solid-panel / card-row**: solid `#E4E8DE` panel 1340 wide at 50 px gutters with eyebrow, **H1 "Pallets that stay / in circulation." Hanken Grotesk 700 5rem**, 3-line lead right; **P01 photo window 1340 × 360, r0, 50 px gutters** directly under it; **1 px ink tick line with T-cap at x 720 crossing ≥ 60 px into the photo**; **3 frosted r30 cards** with Ø72 circle thumbs (P02–P04) overlapping the window foot. No text on the photo.
- [ ] No reveal in the hero; first-screen saturation ≤ 6 % target, `check-first-screen.py` passes; no table/form/search/inputs in the first screen.
- [ ] Motion mode: tick line draws, lead lines and cards rise on load; static / no-JS / reduced motion show the final state.
- [ ] **§2**: tint band, centred 64 px "Why a pool" + **two-colour 2-segment rule** + 40 px lead; **white r50 card** with **diagonal split bar** H3, 3 narrative paragraphs ≥ 20 words, P05 r30; outline pill r80 + chevron. Home ≥ 250 words (planned ≈ 900).
- [ ] **§3**: 4 type cards r30 with P06–P09, split-bar H3s, issue fees = §0.
- [ ] **§4**: dotted SVG route map; 3 **frosted r30 cards** zig-zag with 70 px olive figures 48,000 / 6 / 11 (count up); circles P10–P12 Ø ≥ 350, P12 crossing the right edge.
- [ ] **§5**: framed 1240 × 420 parallax band P13 with two white boxed labels.
- [ ] **§6**: 4 stages in one ruled row, 70 px numerals 01–04, meta lines; filled CTA pill.
- [ ] **§7**: fee table 7 rows = §0 inside the r50 card, **full card width at 800 and 1280**, price nowrap right, not clipped; stacks at 390; no reveal.
- [ ] **§8**: grey r30 news panel with 3 dated rows (date · chip · title · chevron).
- [ ] **§9**: olive framed CTA panel with white pill + **Depot waitlist** card (email + submit + notice), no reveal. **Footer** `#1E241B` with link columns and languages.
- [ ] **Parallax**: hero window 8 % and §5 band 10 %; `check-parallax.mjs` passes desktop + mobile.
- [ ] **Images**: 13 unique on home, no repeats, none with text/letters/numbers/logos; 0 cut-outs; each ≤ 300 KB; one STYLE string.
- [ ] **390 px**: no overflow; no vertical text or absolute labels over text; card-row scrolls inside its strip; tables stacked.
- [ ] **Fonts**: theme.json fontFace (Hanken Grotesk, Albert Sans, Noto Sans TC / JP subsets); editor = front end; `inc/editor-lang.php`; no serif/Mincho.
- [ ] **Radii**: photo window / band r0; big cards r50; stat/type/hero cards r30; pills r80; no shadows; container 1240; gutters 50.
- [ ] `auto-gates.mjs … en … 1 1` gives pass=true; `pattern_source.py` passes.
