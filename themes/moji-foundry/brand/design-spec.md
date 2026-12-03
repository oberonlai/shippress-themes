# Moji Foundry: design spec (stage 1 spec, binding for implementation)

Row b46-6 · type **business** (a type foundry storefront; WooCommerce-compatible but not needed, licences are bought by email or form) · archetype **card-mosaic** · nav **split** · hero **full-bleed / overlay-left / stats-row** · page_structure **spec-catalogue** · palette **lead #454A4F**, palette_energy **quiet** · font_direction **sans** (Schibsted Grotesk / Albert Sans + Noto Sans TC / JP, gothic style) · **Imagery: photo** (stage-a `IMAGERY: photo`; low-key documentary photographs, one STYLE string in §6).
Main reference: **Pangram Pangram Foundry** (https://pangrampangram.com/). Secondary: **Grilli Type** (https://grillitype.com/). Tokens: `brand/reference-tokens.md`, cited below as RT(a)…RT(g). Screens: `brand/ref/pp-first.png`, `scroll-pp-900/1800/2700/3600/5400.png`, `gr-first.png`, `scroll-gr-900/1800/2700/3600/5400.png`.

How the implementer should picture it: **Pangram Pangram's pale, rounded, catalogue-like storefront, turned graphite and low-key, as if the lights in the foundry were down to one desk lamp.** Keep these reference features, plainly visible:
- the **tall pale r24 specimen cards** with a name + meta at top-left, a **giant "Aa" sitting on the card's foot**, a **status pill straddling the top-right edge**, and a **full-width r20 bar button** under the grid (T1);
- **stacked inset r20 photo banners** (1260 wide) with a **huge two-weight family name**, a pill pair, and the photograph **drifting inside the frame** (T2);
- the **head row** "bold label · Showing 8 of 14 · Card view / List view · outline pill", and Grilli's **full-width 1 px hairline opener split 50/50** (label left, grey arrow link right) (T3);
- sentence case everywhere, no shadows, pills everywhere, a sticky frosted header.

The first screen follows the plan: one **full-bleed** low-key photograph, the headline **overlaid on the left**, and a **stats row** at the foot. All photographs, copy, family names and the wordmark are our own. Nothing is taken from either reference: no images, text, logos, family names or illustrations.

---

## 0. Fixed brand facts (identical on every page and in every locale; brand.md is written from this list)

- **Name**: Moji Foundry. "Moji" is the Japanese word for a written character; explain it once, in English, on About. The wordmark is plain text "Moji Foundry" in Schibsted Grotesk 700, 1rem, ls −.01em, ink; it stays Latin in every locale.
- **Founded 2014** by Ines Halvorsen, who left a newspaper's design desk to draw one text face, Moji Sans, for herself.
- **Place**: The Press Yard, 9 Fenwick Lane, **Aldmoor** (fictional, internationally neutral town). Second floor, above a print finisher. 6 minutes on foot from Aldmoor Central station. No car park; bicycle racks in the yard.
- **Hours** (same on Home footer, About, Contact, Support):
  | When | What |
  |---|---|
  | **Tue–Fri 10:00–17:00** | Studio open; support emails answered |
  | **Thursday 14:00–17:00** | Proof room: see printed proofs, by appointment |
  | Mon, Sat, Sun | Closed; trial downloads still work |
  | **1–15 August** | Studio closed for the summer |
  - Support replies **within 2 working days**.
- **Catalogue: 14 families, 612 styles** (the same names, counts and order everywhere; the home shows the first 8, Typefaces shows all 14):
  | # | Family | Styles | Meta line 2 | Pill | "Aa" rendering (theme fonts only) |
  |---|---|---|---|---|---|
  | 1 | **Moji Sans 2.0** | 96 + variable | Four widths, hairline to black | **New** (accent) | Schibsted Grotesk 700 |
  | 2 | **Ropewalk Grotesk** | 64 + variable | Including italics | **Early access** (pale) | Albert Sans 800 |
  | 3 | **Drywell Text** | 48 | Text sizes, including italics | — | Albert Sans 400 italic |
  | 4 | **Bench Mono** | 24 | Fixed width, code and tables | — | Schibsted Grotesk 500, `font-variant-numeric: tabular-nums`, ls .04em |
  | 5 | **Lampglass Display** | 36 | Display sizes only | **New** (accent) | Albert Sans 200 |
  | 6 | **Moji Serif** | 48 | Including italics | — | Schibsted Grotesk 400 italic |
  | 7 | **Quayside Text** | 40 | Latin, Greek, Cyrillic | — | Albert Sans 500 |
  | 8 | **Punchcut Serif** | 72 + variable | Including italics | **Early access** (pale) | Schibsted Grotesk 900 |
  | 9 | Narrowgate Condensed | 32 | Condensed and compressed | — | Albert Sans 700, `transform: scaleX(.78)` origin left |
  | 10 | Sortbox Stencil | 12 | Display, three weights | — | Schibsted Grotesk 800 |
  | 11 | Kettlehole Rounded | 30 | Including italics | — | Albert Sans 600 |
  | 12 | Aldmoor Display | 28 | Display sizes only | — | Albert Sans 300 |
  | 13 | Tallowlight | 18 | Hairline and thin only | — | Albert Sans 100 |
  | 14 | Proofline Slab | 64 | Including italics | — | Schibsted Grotesk 600 italic |
  - Sum = **612** styles. Scripts: Latin, Greek, Cyrillic (all families Latin; 7 families also Greek and Cyrillic).
- **Hero stats row** (4 cells, same numbers on About): **14** families · **612** styles · **4** licence types · since **2014**.
  - (Stage-a suggested "3,800 licences"; replaced with "4 licence types" so no sales volume is claimed.)
- **Licences and prices (7 items, EUR, excl. VAT)**. The same list appears on Home §5 (as cards + a line), Licensing (as the table) and the family page, in every locale:
  | Item | Price |
  |---|---|
  | Trial fonts: all 14 families, for testing and pitches only | Free |
  | Desktop licence, up to 5 users, per style | €60 |
  | Desktop licence, full family, up to 5 users | from €420 |
  | Web licence, up to 100,000 monthly views, per style | €60 |
  | App licence, one app, per style | €180 |
  | Broadcast and campaign licence, per family, one year | from €1,200 |
  | Custom family commission | from €18,000 |
  - Extra desktop users: priced in steps of 5 users at the same rate. Students: 50 % off desktop licences with a school email.
  - Licences never expire, except broadcast (one year, renewable).
- **Commission (3 stages, 20 weeks; the home and Custom type show the same three cells)**:
  1. **Brief and sketches**, weeks 1–3: a 90-minute brief, a word list, three pencil directions on tracing paper.
  2. **Drawing and proofs**, weeks 4–14: one direction drawn in full; **two paper proof rounds** in the proof room; screen tests in your own layouts.
  3. **Mastering and delivery**, weeks 15–20: spacing, kerning, hinting, the variable build, and a specimen booklet.
  - Payment: **40 %** to start, **30 %** after the first proof round, **30 %** on delivery.
- **People (7, fictional)**:
  - **Ines Halvorsen**: founder, type designer (since 2014). Draws Moji Sans.
  - **Kofi Mensah**: type designer; Ropewalk Grotesk, Lampglass Display.
  - **Mateo Ferraz**: font engineer; mastering, variable builds, hinting.
  - **Priyanka Rao**: type designer; Greek and Cyrillic.
  - **Elsa Lindqvist**: licensing and support.
  - **Jonah Whitcombe**: proof room; letterpress proofs and the few metal sorts (hands in P11).
  - **Dara Novak**: commissions producer; runs briefs and schedules.
- **In-use cases (4; fictional clients)**:
  1. **Northmarsh Public Library**: wayfinding in Ropewalk Grotesk. Category "Signage". Photo P07.
  2. **Long Field Quarterly**: a magazine set in Drywell Text. Category "Editorial". P08.
  3. **Aldmoor Ferries**: timetable app in Bench Mono. Category "Interface". P09.
  4. **Quay Street Playhouse**: season posters in Lampglass Display. Category "Posters". P10.
- **Journal (3 posts; all fictional)**:
  1. "**Moji Sans 2.0 is out**": four widths, 96 styles, what changed since 2014. Category "Releases"; tags "moji-sans", "variable". Featured P12.
  2. "**Proof room Thursdays**": why we still print every family before release. Category "Studio"; tags "proofs", "printing". Featured P13.
  3. "**A drawer of metal sorts**": the few sorts Jonah casts each year, and what they teach about spacing. Category "Studio"; tags "metal-type", "spacing". Featured P14.
- **Recipients**:
  - `hello@moji-foundry.example`: general, newsletter (*Release Notes*).
  - `licensing@moji-foundry.example`: licences, trials, support.
  - `custom@moji-foundry.example`: commissions.
- **Newsletter**: *Release Notes*, one email per new family, about four a year.
- **Daily routine** (brand.md "day" section, use the word "day"): 10:00 support inbox and licences; 11:00 drawing; 14:00 proofs pulled in the proof room; 16:00 mastering builds and font tests; 17:00 the lamp goes off.
- **Never**: awards, media mentions, ratings, client logos, "guaranteed", real typeface names, real foundries, real towns or brands.

---

## 1. Signature techniques (three, obvious at a glance; do not soften)

### T1: Specimen card mosaic (Pangram Pangram catalogue, https://pangrampangram.com/ "Our newest fonts"; RT(b), RT(c), RT(d), RT(f); `ref/scroll-pp-1800.png`, `ref/scroll-pp-2700.png`)
- **Reference**: 4 columns of tall pale cards (296 × ~405, ≈ 0.73:1, r ~24, #EDEDED on #FAFAFA, no shadow, gap 25). Top-left: family name 17.7 px/600, then two grey meta lines 14 px/400. Bottom-left: a **102 px "Aa"** in that family, sitting on the card foot. A **23 px status pill** (accent "New", pale blue "Early access") **straddles the top edge** at the right. Under the grid, a **full-width 1260 × 49 r20 accent bar** "View all fonts".
- **Ours, home §2 "Newest typefaces"**: 8 cards, 4 × 2, families 1–8 from §0.
  - Card `mj-spec`: width 1fr of the 1260 grid (296 at 1440), `aspect-ratio: 0.73`, background `#E6E8E9`, `border-radius: 24px`, padding 26px 26px 0, `position: relative`, no shadow, no border.
  - Name: Schibsted Grotesk 600 1.125rem/1.3, `#1B1E21`. Meta: Albert Sans 400 .875rem/1.3, `#6B7176`, two lines ("96 styles + variable" / "Four widths, hairline to black").
  - **"Aa"**: a paragraph `mj-spec__aa` at the card's bottom-left, **6.375rem**, line-height .8, rendered per §0's table, `margin-top: auto` (card is a flex column), padding-bottom 34px, ink. It must be the dominant shape of the card (≈ 35 % of card width).
  - **Pill** `mj-pill`: absolute, `top: -11px; right: 16px`, height 23px, padding 0 11px, r999, Albert Sans 500 .8125rem. "New" = `#E8501E` / text `#1B1E21`; "Early access" = `#CFDAE3` / ink. Half of it above the card edge: **never move it inside the card**.
  - A small 22 × 22 "multi-style" icon (inline SVG of two stacked squares with "Aa", 1.25 px ink strokes) top-right inside the card on families with "+ variable" (#1, #2, #8), at `top: 26px; right: 26px` (RT(f)).
  - Whole card is a link to the family / Typefaces page; hover: background `#DCDFE1`, 0.2s ease (RT(g)).
  - **Bar button** `mj-bar` under the grid, margin-top 32px: full 1260 width, height 49px, r20, `#E8501E`, text "See all 14 families" Albert Sans 400 1.25rem `#1B1E21`, centred. Hover `#D4461A`. This is the **one** accent bar on the home page.
  - Grid: 4 → 2 (600–1023) → 1 column (< 600; cards keep 0.73 until 480, then `aspect-ratio: auto; min-height: 340px`).
- **Not to soften**: tall card ratio, the giant "Aa" on the foot, the straddling pill, the full-width bar. No photos in these cards, no shadows, no hover lifts.
- **Inner pages**: Typefaces (all 14 cards, card view), Moji Sans 2.0 (4 "width" cards: Normal / Wide / Narrow / Compressed with "Aa"), Licensing (licence cards: the price replaces the "Aa"), Trial fonts (one tall card "All 14 families · Free"), Newsletter (one card holding the form, pill "Four a year").

### T2: Stacked release banners with a drifting photograph (Pangram Pangram first screen and banners; RT(a), RT(b), RT(c), RT(e), RT(g); `ref/pp-first.png`, `ref/scroll-pp-5400.png`)
- **Reference**: inset photo banners 1260 wide (1260 × 519 ≈ 2.43:1; others 1260 × 726), **r20**, a 35 % dark veil, a **huge white family name** (121–169 px, 600), a one-line tagline, **two pills** (filled pale + outline white), a small accent "New" pill, stacked **30 px** apart. The picture moves inside the frame as you scroll (≈ 11.8 %).
- **Ours, home §3 "Releases"**: two banners stacked 30 px apart in the 1260 box.
  - Banner A `mj-banner` (Moji Sans 2.0): **1260 × 519**, r20, `overflow: hidden`, Cover block with P02 as background, veil `#1B1E21` at 40 %. `sp-parallax`, `--sp-par: 11%`.
  - Banner B (Ropewalk Grotesk): **1260 × 726** (1.74:1), same treatment, P03.
  - Content (Cover inner container, padding 56px 64px, content justified to the **bottom-left**):
    - pill: A "New" (accent), B "Early access" (pale);
    - **two-weight family name**: A "Moji **Sans 2.0**" = "Moji" in **Albert Sans 200** (Schibsted has no weight below 400) + "Sans 2.0" in **Schibsted Grotesk 700**, both **7.5rem/1**, ls −.03em, `#F3F4F4`. B: "Ropewalk" Albert Sans 200 + "Grotesk" Schibsted 800.
    - tagline Albert Sans 400 1.25rem `#F3F4F4` (A: "Four widths. Ninety-six styles. One family." B: "A grotesk drawn for signs you read while walking.");
    - pill pair: filled `#E6E8E9` / ink "Explore the family" + outline 1px `#F3F4F4` / white "Try it free" (h 40, padding 0 22, r999, Albert Sans 500 1rem).
  - House rule ("no giant centred text") moves the name from the reference's centre to the **bottom-left**; size, weight contrast, veil, radius and pills are kept as measured.
  - Mobile: banners 390-32 wide, aspect 4:5 (A) and 3:4 (B), name 3.5rem, `--sp-par: 6%`.
- **Not to soften**: r20 inset frame, the huge two-weight name, the pill pair, the 30 px stack, the photo moving inside the frame.
- **Inner pages** (page heads are T2 banners, 1260 × 420, r20, parallax 8 %): About (P15), Moji Sans 2.0 (P02), Custom type (P16), Trial fonts (P17), Contact (P13). Each carries the page title in the two-weight treatment at 5rem, bottom-left.

### T3: Count + view-switch head row over a 50/50 hairline opener (Pangram Pangram head row + Grilli Type section opener; RT(b), RT(c), RT(d), RT(f); `ref/scroll-pp-1800.png`, `ref/scroll-gr-3600.png`, `ref/gr-first.png`)
- **Reference**: PP: one row across 1260: bold label 14/600 · "Showing 12 of 65 fonts" 14/400 · Card view (accent 4-square icon, accent text) / List view (list icon) · outline pill "View all fonts" (1 px black, h 32, r20) at right. Grilli: a **full-width 1 px #999 hairline**, a two-column 50/50 row under it, section name 24/500 black left, **grey link with "→"** 24/500 right-column start.
- **Ours**:
  - **Head row** `mj-headrow` (home §2, Typefaces, In use, Journal): grid `200px 1fr auto auto`, align centre, height 32, margin-bottom 45px (RT(c)):
    - "Newest typefaces" Schibsted 600 1rem ink;
    - "Showing 8 of 14 families" Albert Sans 400 .875rem `#6B7176` (starts at x = 1/4 of the box, like the reference);
    - switch: "Card view" (4-square 18 px SVG in `#E8501E` + accent text, `aria-current`) and "List view" (list SVG, ink) → on home: "List view" links to `/typefaces/#list`; on Typefaces the two link to `#cards` and `#list` (both ids exist on that page);
    - outline pill "All typefaces" (1 px `#1B1E21`, h 32, padding 0 15, r999, .8125rem) at right.
  - **Opener** `mj-opener` (home §4, §5, §6, §7, §8; every inner section): a Group with `border-top: 1px solid #B9BEC2`, full 1260, padding-top 14px, two equal columns: left label Schibsted 500 **1.5rem** ink; right column starts at 50 %, link Schibsted 500 1.5rem `#8A9095` with " →" as text, hover ink. Margin-bottom 56px.
- **Not to soften**: the 50 % split, the hairline (not a heavy rule, not a box), the grey link, the count text, the two-option switch with the accent icon.
- **Inner pages**: every inner page uses openers; head rows on Typefaces, In use ("Showing 4 of 4 cases"), Journal ("Showing 3 of 3 notes"), Support ("12 questions").

---

## 2. Key visual concept

### (1) Reference first screen: concept, story, signature motion
- **Concept**: Pangram Pangram's first screen is **one rounded grey paper-texture banner**, pattern-printed with "Aa" specimens and line-drawn heads radiating arrows, with **one huge white family name** in the middle, a one-line tagline, **two pills**, and a small **red "New" badge** at the top. Below it, the next banner already peeks in.
- **Story**: "**one typeface, nine universes**": a new family is released like an event; the foundry is a place where letters are made and launched.
- **Signature motion**: the banner picture **drifts slower than the page** (translateY −43 → +4 px over 400 px, ≈ 12 %), the banner copy **rises in steps** (u-delay-1…5, ≈ 0.1 s, 0.6 s ease-out), the header becomes a **frosted band** after the fold, image transitions 0.6 s cubic-bezier(.33,1,.68,1).

### (2) Our translation (same idea, the plan's composition, same image type: real photography, low-key)
- **The scene**: the moment before a release, **on the foundry bench at night**. A low-key, full-bleed documentary photograph (**P01**): printed **specimen proof sheets** spread on a dark wooden bench, an open **type-case drawer of metal sorts**, a composing stick and a loupe, lit by **one warm desk lamp** pooling light on the right third; the left 45 % falls into graphite shadow where the headline sits. The reference's printed "Aa" pattern becomes the **real proofs and sorts in the photograph** (no glyphs drawn over the photo).
- **The plan's composition, how it is applied**: **full-bleed** (edge to edge, not the reference's inset frame; the inset r20 frame lives on in the release banners, T2), **overlay-left** (the reference's centred huge name becomes a left-aligned headline over the shadowed side), **stats-row** foot (the "next banner peeking" becomes a hairline row of the foundry's numbers).
- **The story**: "**Letters cut for screens and for paper, released one family at a time**": the small "New: Moji Sans 2.0" pill keeps the release-as-event idea.
- **Motion**: the photograph drifts inside the hero (`sp-parallax` 10 %, the reference's 12 % drift); the stats numbers count up (`sp-count`); the header is a frosted graphite-tinted band (CSS only). The hero copy does **not** use reveal (house rule); the reference's staggered copy rise is used on the release banners' content below (§7).

### (3) KV checklist (all on the home first screen at 1440×900 and visible)
| # | Reference element | Our counterpart | Position (1440×900) | Motion | Image |
|---|---|---|---|---|---|
| 1 | Rounded paper-texture banner photo under a ~35 % dark veil | **Full-bleed** low-key photo of proof sheets, sorts drawer, loupe; lamp pool at right; veil `#1B1E21` 35 % + left gradient | x 0–1440, y 55–900 | `sp-parallax`, `--sp-par: 10%` (mobile 6 %) | **P01** |
| 2 | Huge white family name, 169 px / 600 / lh 1 | h1 "**Letters cut for screens and for paper.**" Schibsted Grotesk 600 **6rem**/.98, ls −.025em, `#F3F4F4`, 3 lines, left | x 90–850, y 300–582 | none (no reveal in hero) | — |
| 3 | Tagline + two pills (filled pale, outline white) | Lede (2 lines) + filled `#E6E8E9` pill "Browse the typefaces" + outline white pill "Commission a family" | x 90–700, y 606–734 | button colour 0.2 s ease | — |
| 4 | Red "New" badge on the banner top | Accent pill "**New: Moji Sans 2.0**" `#E8501E`, 23 px high, links to the family page | x 90, y 256–279 | none | — |
| 5 | "Aa" specimen pattern printed on the banner | Real proofs and metal sorts inside the photo (no overlay glyphs) | photo, right 55 % | moves with #1 | **P01** |
| 6 | Frosted header after the fold | Sticky header, `rgba(243,244,244,.82)` + `backdrop-filter: blur(16px)`, feathered side edges | y 0–55 | CSS only (no scroll listener) | — |
| 7 | (plan) next banner peeking at the foot → stats row | 4 cells: **14** families · **612** styles · **4** licence types · since **2014**; 1 px hairline top `rgba(243,244,244,.4)`, cell dividers | x 90–1350, y 776–900 | `sp-count` on 14 and 612 (1.2 s easeOutCubic) | — |

- P01 is listed in §6. All seven items must be visible in the 1440×900 screenshot.

---

## 3. Home page

### First-screen composition (1440×900)
**hero_composition = full-bleed · hero_text = overlay-left · hero_footer = stats-row · hero_fingerprint = full-bleed/overlay-left/stats-row**
- These are the plan's three values and are followed literally. The "do not turn it into full-bleed overlay text" rule is respected by what the overlay is **not**: no centred giant title, no text across the whole photo, no bottom "info bar" of links; the copy is a left column over the photo's shadow side and the foot is a numeric stats row.
- **full-bleed, how**:
  - Header (55 px, ground) sits **above** the hero, not over it. The hero `mj-hero` is a **Cover block `alignfull sp-parallax`**, `--sp-par: 10%`, min-height `calc(100svh - 55px)`, clamped `min 640px / max 900px` (845 at 1440×900), edge to edge, **radius 0**, no margin.
  - Background: P01 (`.wp-block-cover__image-background`, the moving layer), `object-position: 62% 55%` (lamp pool and drawer in the right 55 %).
  - Veil: the Cover's own gradient overlay `linear-gradient(90deg, rgba(27,30,33,.62) 0%, rgba(27,30,33,.38) 48%, rgba(27,30,33,.12) 100%)` (averages ≈ 35 %, RT(a) veil; darker on the left for text, lighter on the right to keep the lamp). No extra overlay layers.
- **overlay-left, how** (Cover inner container = the 1260 box, x 90–1350; content is a flex column justified to the end):
  - pill "New: Moji Sans 2.0" (T1 pill style, accent) → margin-bottom 20px;
  - h1 (KV #2), `max-width: 12.5ch`, `text-wrap: balance`, three lines: "Letters cut for / screens and / for paper.";
  - lede, Albert Sans 400 **1.25rem/1.5**, `#E6E8E9`, max-width 34rem, 2 lines: "An independent foundry in Aldmoor. Fourteen families, drawn by hand, proofed on paper and tested on screens, released one at a time." margin 24px 0;
  - pill pair (h 44, padding 0 24, r999, Albert Sans 500 1rem): filled `#E6E8E9` / ink "Browse the typefaces" → /typefaces/; outline 1px `#F3F4F4` / `#F3F4F4` "Commission a family" → /custom-type/. Hover: filled → `#FFFFFF`; outline → background `rgba(243,244,244,.12)`.
  - All copy sits in x 90–850; nothing crosses into the lamp pool.
- **stats-row, how** (`mj-stats`, last child of the hero content, margin-top 42px, full 1260):
  - 4-column grid, each cell `border-top: 1px solid rgba(243,244,244,.4)`, cells 2–4 also `border-left: 1px solid rgba(243,244,244,.25)`, padding 16px 20px 22px (cell 1 padding-left 0).
  - Number: Schibsted Grotesk 500 **3rem/1**, `#F3F4F4`, tabular-nums; paragraph class `sp-count` on "14" and "612" (the "since 2014" cell is static; "4" static).
  - Label: Albert Sans 400 .875rem `#B9BEC2`: "families" · "styles, Latin, Greek, Cyrillic" · "licence types, desktop to broadcast" · "drawing letters in Aldmoor".
  - Ends at y ≈ 900 (bottom padding 28 px inside the hero).
- **Saturated share**: accent pill ≈ 0.3 %; the lamp is graded warm but muted (STYLE says desaturated). Target **≤ 3 %** (stage-a), measured with `check-first-screen.py --max 15` and noted in gate.md.
- No table, no form, no search box, no giant centred text, no cut-out. Exactly one menu.
- **Mobile 390×844** (all normal flow, no absolute labels):
  - Header 56 (wordmark + Menu).
  - Hero min-height `calc(100svh - 56px)`, `object-position: 72% 50%` (lamp and drawer), parallax 6 %; gradient becomes vertical `linear-gradient(180deg, rgba(27,30,33,.25) 0%, rgba(27,30,33,.72) 55%, rgba(27,30,33,.85) 100%)`.
  - Content padding 24px 16px: pill; h1 **3rem/1.02**, 4 lines; lede 1.0625rem (3 lines); pills stacked full width (gap 10); stats as **2 × 2** grid (number 2.25rem), each cell with its own hairline top.
  - **No vertical text, no absolutely positioned labels over text, no horizontal overflow.**

### Header (split nav, T-frosted)
- Sticky `top: 0`, height 55, background `rgba(243,244,244,.82)`, `backdrop-filter: blur(16px)`, a 1px `rgba(185,190,194,.5)` bottom hairline, side feathering via `mask-image: linear-gradient(90deg, transparent 0, #000 40px, #000 calc(100% - 40px), transparent 100%)` on a background pseudo-layer only (never on text).
- Left (x 90): wordmark. Centre: nav Albert Sans 500 .875rem ink, gap 24: **Typefaces · Custom type · In use · Licensing · Journal · About**. Right: language switcher (EN / ZH / JA / FR / DE, .8125rem, grey, current ink) + outline pill "Trial fonts" + text link "Contact".
- < 1024: nav into a Menu overlay; wordmark + "Menu" button only. One menu only.

### Block order (frosted split header → full-bleed lamp-lit hero, headline left, stats row → newest-typefaces card mosaic with head row and bar → two stacked release banners → commission in three hairline cells → licence cards → in-use strip → studio narrative + names line → journal rows → one dark commission CTA → graphite footer with Release Notes)
| § | Block | Purpose | Layout & images | Copy |
|---|---|---|---|---|
| 0 | Header | brand, single menu, languages | — | nav |
| 1 | Hero (KV) | the bench at night; release-as-event; numbers | **P01**, parallax 10 % | pill 4, h1 7, lede 24, stats 4 × 5 |
| 2 | Newest typefaces (T1 + T3 head row) | catalogue doors | Ground `#F3F4F4`, padding 120px 0 100px. Head row, 8 cards 4 × 2 (gap 25), bar button | 8 × (name + 2 meta) |
| 3 | Releases (T2) | the two current releases, event-like | Ground, padding 0 0 120px. Banner A **P02** 1260×519, banner B **P03** 1260×726, 30 px apart | 2 × (name, 9-word tagline, 2 pills) |
| 4 | Custom type: how a commission runs | process, 3 stages, 20 weeks | Ground, padding 0 0 120px. T3 opener "Custom type" / "Commission a family →". **3 equal hairline cells**, see note 1 | intro 45 + 3 × 55 words |
| 5 | Licences | who the licences are written for; prices | Ground. Opener "Licences" / "Read the licence terms →"; 4 licence cards (T1 shape) + one hairline line of the remaining 3 items, see note 2 | 4 × 25 words + line |
| 6 | In use | the letters out in the world | Ground, padding 0 0 120px. Opener "In use" / "All cases →"; scroll-snap strip of 4 slides **P07–P10**, see note 3 | 4 × (client + 1 line) |
| 7 | The studio | narrative: who draws, how, why paper | Ground. Opener "The studio" / "About the foundry →"; 7/5 columns: 3 paragraphs + **P11**; names line, see note 4 | **3 paragraphs × 60–70 words** + 7 names |
| 8 | Journal | 3 posts | Ground. T3 opener "Journal" / "All notes →"; 3 hairline rows with **P12–P14** thumbs, see note 5 | 3 × 14 words |
| 9 | CTA | the one call to action: commission | Inset dark band `#1B1E21` 1260 × 408, r20 (RT(c)/(d) dark band), see note 6 | h2 6 words + 22 words + 2 pills |
| 10 | Footer | Release Notes (newsletter slot), hours, address, links | Full-bleed graphite `#454A4F`, see note 7 | — |

Notes:
1. **§4 Commission cells**: intro sentence under the opener (Albert Sans 1.25rem/1.5, ink, max 46rem): "A custom family takes twenty weeks and three stages. You see pencil on paper first, then printed proofs, then fonts that work in your own layouts."
   - 3-column grid (gap 0) across 1260; each cell `border-top: 1px solid #B9BEC2`, cells 2–3 `border-left: 1px solid #B9BEC2`, padding 18px 24px 0 (cell 1 left 0).
   - In each cell: number "01/02/03" Schibsted 500 3rem `#454A4F`; title Schibsted 600 1.25rem; weeks Albert Sans .875rem `#6B7176` ("Weeks 1–3"); 55-word text Albert Sans 1rem/1.6; photo **4:3 r20** at the cell foot (P04 / P05 / P06), margin-top 24.
   - Horizontal only: **no vertical timeline, no connectors, no circles**. Mobile: cells stack, each keeps its hairline top, border-left removed.
2. **§5 Licence cards**: 4-up grid (gap 25), T1 card shape but `aspect-ratio: auto; min-height: 380px`, `#E6E8E9`, r24, padding 26:
   - top: name (Schibsted 600 1.125rem) "Desktop" / "Web" / "App" / "Custom family"; meta 2 lines `#6B7176` ("Up to 5 users, per style" / "Up to 100,000 views a month, per style" / "One app, per style" / "Twenty weeks, three stages");
   - middle: 25-word "written for" line (Albert Sans 1rem/1.55): who it is for;
   - foot (where T1 has "Aa"): the price **Schibsted 600 3.5rem/1**, `white-space: nowrap`, ink: "€60", "€60", "€180", "from €18,000" (the last at 2.5rem so it never wraps or clips at 296 px);
   - straddling pill (T1 position): Desktop "Per style" pale `#CFDAE3`; Custom family "From" pale. Web and App: no pill. No "most popular" style labels.
   - Under the grid, one hairline line (1 px `#B9BEC2` top, padding 16 0, Albert Sans .9375rem): "Trial fonts **Free** · Full family desktop **from €420** · Broadcast and campaign **from €1,200** per year · Students 50 % off desktop". Prices nowrap. Then outline pill "Licence terms" → /licensing/.
   - Mobile: cards 1 column, min-height auto.
3. **§6 In-use strip**: a horizontally scrolling `ul` (`overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none`), contained in the page (no page overflow), padding-inline `calc(50% - 482px)` so slide 1 centres and the next peeks at the right (RT(e) neighbours peeking).
   - Slides `li#inuse-1…4`: **965 × 543 (16:9), r20**, gap 20, `scroll-snap-align: center`; photo `object-fit: cover`; bottom gradient `rgba(27,30,33,.0)→.65`; at bottom-left (padding 32): category pill (pale `#CFDAE3` on ink text), client name Schibsted 600 2.25rem `#F3F4F4`, one line Albert Sans 1rem `#E6E8E9`, white filled pill "Read the case" → /in-use/#case-N.
   - Under the strip, 4 dots (8 px, gap 8, `#B9BEC2`, first ink) as `<a href="#inuse-N">` with `aria-label`. No autoplay, no JS. **No sp-reveal on the slides.**
   - Mobile: slides `86vw × 16:9`, title 1.5rem.
4. **§7 The studio**: grid 7/5 (gap 64). Left: 3 paragraphs Albert Sans 1.125rem/1.65, ink (the home's main narrative, ≥ 180 words total): the bench and the lamp; drawing for screens and paper; why every family is proofed on paper on Thursdays. Right: **P11** at 4:5, r20.
   - Below, full 1260, a **names line**: one hairline-topped row, Albert Sans .9375rem, names in ink and roles in `#6B7176`, separated by " · ", wrapping naturally: "Ines Halvorsen founder · Kofi Mensah type design · Mateo Ferraz font engineering · Priyanka Rao Greek and Cyrillic · Elsa Lindqvist licensing · Jonah Whitcombe proof room · Dara Novak commissions". **No portrait grid.**
5. **§8 Journal rows**: 3 rows, each `border-top: 1px solid #B9BEC2`, padding 20 0, grid `160px 1fr 180px 140px` (thumb · title · category · date), align centre. Thumb 160 × 107 r12 (P12/P13/P14). Title Schibsted 500 1.5rem ink; category Albert .875rem in a pale pill; date Albert .875rem `#6B7176` right. Last row also has a bottom hairline. Mobile: thumb left 96 px + title; category and date on a second line.
6. **§9 CTA band**: 1260 × 408, r20, `#1B1E21`, content centred vertically, left-aligned at padding 72: h2 "Need letters of your own?" Schibsted 600 **4.25rem**/1, `#F3F4F4`; 22-word line `#B9BEC2`: "Tell us what the letters must do. Dara replies within two working days with a first schedule and a fee range."; pill pair: filled `#E6E8E9` "Start a commission" → /custom-type/#enquiry; outline `#F3F4F4` "Email custom@moji-foundry.example" (mailto). No form here.
7. **§10 Footer** (`#454A4F`, text `#F3F4F4`, padding 80 0 32):
   - Row 1 (T3 opener in light hairline `rgba(243,244,244,.35)`): left "Release Notes" 1.5rem + 18-word line "One email when a new family is released, about four a year. Nothing else."; right column: **newsletter slot** (dark tokens, §10).
   - Row 2 (4 columns, hairline top): address + hours (§0) · Typefaces links · Studio links (About, Custom type, In use, Journal) · Help (Licensing, Trial fonts, Support, Contact, Newsletter).
   - Row 3: "© 2026 Moji Foundry" + language switcher, .8125rem `#B9BEC2`.
- **Home words**: hero 35 + §2 cards 60 + §3 30 + §4 210 + §5 140 + §6 50 + §7 ≈ 200 + names 40 + §8 40 + §9 30 + footer 40 → **≈ 875 English words** (≥ 250 ✔), with **3 narrative paragraphs ≥ 50 words** in §7 ✔ (§4 cells add three more 55-word texts).
- **Home photo positions**: P01, P02, P03, P04, P05, P06, P07, P08, P09, P10, P11, P12, P13, P14 = **14** (≥ 8 ✔), no repeats.

### Comparison with the most recent themes (must not match)
| Theme | Home order |
|---|---|
| Iroha Identity | hero → intro → ghost-word ticker → services → work → studio → process → table → journal → brief |
| Nobasu Growth | hero → street/proof → method → looks → floor → team → fees → questions → brief |
| Nori Leadership | hero → intro → ledger → coach → people → room → first-conversation → fees → greenband → journal → cta |
| Toki Workshops | hero → promise → series → who → day → room → people → stories → dates → fees → faq → enrol |
| **Moji Foundry** | **frosted split header → full-bleed lamp-lit photo hero, headline left, stats row → T1 specimen card mosaic + head row + accent bar → T2 two stacked r20 release banners → 3 hairline commission cells → T1-shaped licence cards (no table) → in-use 16:9 snap strip → studio narrative + names line → journal hairline rows → inset dark CTA band → graphite footer with Release Notes** |

Why it differs:
- None of the four opens with a **catalogue of product cards** directly after the hero; ours does (T1), and it is the page's main body.
- No intro / promise block after the hero; the narrative sits late (§7) beside one photo.
- Their process blocks (Iroha process, Nobasu method, Toki day) are lists or timelines; ours is **three horizontal hairline cells with photos at the foot**.
- Their fees are tables (Iroha table, Nobasu/Nori/Toki fees); ours are **tall pale cards with the price on the foot** (table only on Licensing).
- Their people blocks (Nobasu team, Nori people, Toki people) are grids; ours is **one names line**.
- No ticker, no FAQ, no dates block; ours adds **inset r20 release banners** and a **horizontal in-use strip** none of them has.

---

## 4. Inner pages (11 pages + Journal posts page + 3 posts)
Every inner page: header, then either a **T2 banner head** (1260 × 420, r20, parallax 8 %, two-weight title 5rem bottom-left) or a **T3 head** (h1 Schibsted 600 4.25rem on ground, then head row), then T3 openers per section. No photo repeats within a page.

| # | Page (slug) | Head | Sections and key points | Photos | Signature |
|---|---|---|---|---|---|
| 1 | **About** (`about`) | T2 banner **P15**, "About **the foundry**" | Opener "Since 2014" + 3 paragraphs (the name "Moji" explained; Ines and the newspaper desk; screens and paper); stats row (same 4 numbers, ink on ground, hairline cells); "The studio" opener + **P11**; people: 7 **hairline rows** (name · role · what they draw · since), not cards; hours table (§0) as hairline rows; address | P15, P11, P16 | T2, T3 |
| 2 | **Typefaces** (`typefaces`) | T3 head: h1 "Typefaces" + head row "All families · Showing 14 of 14 · Card view / List view · Trial fonts pill" | `#cards`: 14 T1 cards (4/2/1 cols); bar button "Download all trial fonts" → /trial-fonts/; `#list`: opener "List view" + 14 hairline rows (name 1.5rem · styles · scripts · pill) | none (glyph cards) | T1, T3 |
| 3 | **Moji Sans 2.0** (`moji-sans`) | T2 banner **P02**, "Moji **Sans 2.0**" + pills | Opener "Four widths": 4 T1 cards (Normal / Wide / Narrow / Compressed, "Aa" in Schibsted 700 with scaleX 1 / 1.15 / .85 / .72); opener "Waterfall": the sentence "Letters cut for screens and for paper" at 4.25 / 3 / 2 / 1.25 / 1rem, hairline between sizes; opener "Styles": 12 weights as hairline rows; licences: the 7-item price table (same as Licensing); opener "In use" + **P07** 16:9 r20 | P02, P07 | T1, T2, T3 |
| 4 | **Custom type** (`custom-type`) | T2 banner **P16**, "Custom **type**" | Intro 2 paragraphs; the 3 hairline commission cells (P04/P05/P06, same text as home); payment 40/30/30 as hairline rows; fee "from €18,000"; 4 FAQ `details`; `#enquiry`: contact form slot → custom@ | P16, P04, P05, P06 | T2, T3 |
| 5 | **Licensing** (`licensing`) | T3 head: h1 "Licensing" + 1 line; then **P18** 1260 × 420 r20 (parallax 8 %) | Opener "Prices": **price table**, 7 rows (§0), full width; opener "Which licence": 4 licence cards (T1 shape, same as home §5); opener "Terms in plain words": 6 hairline rows (users, views, apps, students, never expires, broadcast renewal) | P18 | T1, T3 |
| 6 | **In use** (`in-use`) | T3 head: h1 "In use" + head row "All cases · Showing 4 of 4 cases" | 4 cases `#case-1…4`, each: 16:9 r20 photo (P07–P10) full 1260, then opener (client / family →) and 2 paragraphs (brief, how the family was used) | P07, P08, P09, P10 | T3 (+T2 framing) |
| 7 | **Trial fonts** (`trial-fonts`) | T2 banner **P17**, "Trial **fonts**" | One tall T1 card "All 14 families · Free" (pill "Free", "Aa" foot) beside 3 paragraphs of trial terms; 3 hairline steps (ask, receive a link within 2 working days, test); contact form slot → licensing@ (request trial pack) | P17 | T1, T2, T3 |
| 8 | **Support** (`support`) | T3 head: h1 "Support" + head row "Questions · 12 questions" | 12 `details` in hairline rows, grouped by 3 openers (Licences, Files and formats, Commissions); hours; link to Contact | none (text page) | T3 |
| 9 | **Journal** (posts page, `journal`, role `posts`, content empty) | archive template: T3 head "Journal" + head row "All notes · Showing 3 of 3 notes" | Hairline rows like home §8 (thumb, title, category, date) | post featured images | T3 |
| 10 | **Contact** (`contact`) | T2 banner **P13**, "Contact **the studio**" | Opener "Write to us": contact form slot (→ hello@) + three recipients listed; opener "Visit": address, 6 minutes from Aldmoor Central, hours table, proof room Thursdays by appointment | P13 | T2, T3 |
| 11 | **Newsletter** (`newsletter`) | T3 head: h1 "Release Notes" | One T1-shaped card (r24 `#E6E8E9`, pill "Four a year") containing 2 lines + **newsletter slot** (light tokens); opener "Recent releases" + 3 hairline rows (Moji Sans 2.0, Ropewalk Grotesk early access, Lampglass Display) with **P12** thumb on the first | P12 | T1, T3 |
| — | Posts (single) | title + meta + featured image r20 16:9 + body 46rem | Post 1 P12, post 2 P13, post 3 P14 | — | T3 opener "More notes" at foot |

- Standard pages for repo gates: home, about, news → `journal`, article → post 1, category → "Releases", tag → "moji-sans", newsletter → `newsletter`, contact → `contact`. `templates/tag.html` from archive.
- Inner pages using a signature: T1 on 5 (Typefaces, Moji Sans 2.0, Licensing, Trial fonts, Newsletter); T2 on 5 (About, Moji Sans 2.0, Custom type, Trial fonts, Contact); T3 on all. ≥ 4 ✔ for each.
- Prices, family counts, hours and people are copied from §0 only.

---

## 5. Colour and type

### Colour (RT(a) relationships, plan graphite lead)
| Role | Hex | Share (page / first screen) | Source |
|---|---|---|---|
| Ground | **#F3F4F4** | ~45 % / 0 % (header only) | RT(a) #FAFAFA, −3 % L, cooled toward the plan grey |
| Card tint / filled pill | **#E6E8E9** | ~18 % / pills | RT(a) #EDEDED, −3 % L, cooled |
| Lead graphite (numbers, footer, hero veil tone) | **#454A4F** | ~12 % | plan row hex (lead) |
| Deep ink (text, CTA band, veils) | **#1B1E21** | ~10 % + photo darks / ~40 % via veil | RT(a) #000000; lifted to the plan's graphite family (reason: low-key photos already supply the black; pure black text on #F3F4F4 looked harsh against the grey palette) |
| Grey text | **#6B7176** | meta | RT(b) grey meta |
| Grey link (openers) | **#8A9095** | small | RT(f) Grilli grey link (#999-ish) |
| Hairline | **#B9BEC2** | lines | RT(d) #999 hairline, lightened for the grey ground |
| Accent | **#E8501E** | ≤ 2 % (home bar, "New" pills, Card-view icon) / ≈ 0.3 % | RT(a) #FF2F00 → warmer, −8 % S (reason: plan quiet palette; it echoes the lamp) |
| Pale accent chip | **#CFDAE3** | ≤ 1 % | RT(a) #C9E1FF-ish, desaturated to sit with graphite |
| Hover card | #DCDFE1 | — | derived |
- **First-screen saturated share ≤ 3 %** (stage-a; ref 0.3 %); hard cap 15 % by script.
- No beige, no cream. No red banners (the reference's 14.7 % red screen is not copied).
- theme.json palette slugs: `ground`, `tint`, `graphite`, `ink`, `muted`, `link-grey`, `hairline`, `accent`, `pale`, `white` (#FFFFFF).

### Type (font_direction **sans**: Latin sans for headings and body + Noto Sans TC / JP, gothic style)
- **Display**: **Schibsted Grotesk** (OFL, variable 400–900 + italic, woff2). **Body/UI**: **Albert Sans** (OFL, variable 100–900 + italic). Both stand in for the reference's Neue Montreal grotesque (RT(b)).
- **CJK**: Noto Sans TC (zh-TW) and Noto Sans JP (ja), subset woff2 for display headings, loaded via theme.json `fontFace`; same in the editor and the front end (`inc/editor-lang.php` copied from shared/ and required).
- Stacks (theme.json fontFamilies; `:root:lang()` overrides in style.css):
  - display (en/fr/de): `"Schibsted Grotesk", "Helvetica Neue", Arial, sans-serif`
  - body (en/fr/de): `"Albert Sans", "Helvetica Neue", Arial, sans-serif`
  - zh-TW display: `"Schibsted Grotesk", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`
  - zh-TW body (no theme zh font, no JP font): `"Albert Sans", "PingFang TC", "Microsoft JhengHei", "Heiti TC", sans-serif`
  - ja display: `"Schibsted Grotesk", "Noto Sans JP", "Hiragino Sans", "Yu Gothic", sans-serif`
  - ja body: `"Albert Sans", "Hiragino Sans", "Hiragino Kaku Gothic ProN", "Yu Gothic", Meiryo, sans-serif`
  - **No serif (mincho) faces anywhere.** Subsetting: use the Hokuto / Hada replacement method (the zh subset script is known broken).
- **Scale** (theme.json fontSizes; max ≥ 4.25rem ✔):
  | Slug | Size / lh / weight / ls | Use | Token |
  |---|---|---|---|
  | `colossal` | **7.5rem** / 1 / 200 + 700 pair / −.03em | T2 banner names | RT(b) 121 px banner title |
  | `hero` | **6rem** / .98 / 600 / −.025em | hero h1 | RT(b) 169 px / 1 / 600 (smaller: 3-line left overlay) |
  | `xx-large` | 4.25rem / 1 / 600 / −.02em | inner h1, CTA h2, waterfall top | — |
  | `glyph` | 6.375rem / .8 | "Aa" on T1 cards | RT(b) 102 px |
  | `x-large` | 3rem / 1 / 500 | stats, cell numbers | — |
  | `large` | 1.5rem / 1.25 / 500 | T3 openers, row titles | RT(b) Grilli 24 / 500 |
  | `medium` | 1.25rem / 1.5 / 400 | lede, intro | — |
  | `card` | 1.125rem / 1.3 / 600 | card titles | RT(b) 17.7 / 23 / 600 |
  | `body` | 1.0625rem / 1.6 / 400 / −.0125em | body | RT(b) ls −0.2 px |
  | `small` | .875rem / 1.3 / 400–600 | meta, nav (500), head-row label (600) | RT(b) 14 / 400–600 |
  | `pill` | .8125rem / 1 / 500 | pills | RT(f) 12.4 px |
  - **Sentence case** everywhere; no uppercase tracking (RT(b)).
  - CJK: sizes ×0.75 for display (colossal 5.6rem, hero 4.5rem), body line-height **1.85**, `letter-spacing: 0`, `word-break: keep-all` for zh/ja headings off (use `normal`), `text-wrap: balance` on headings.
  - fr/de: `hyphens: auto` on body and on `colossal`/`hero` (long German words).

### Radius, spacing (RT(c), RT(d))
- Container 1260 inside 90 px margins at 1440 (`contentSize` 1260, wideSize 1260, side padding `clamp(16px, 6.25vw, 90px)`).
- Radius: cards 24, banners / photos / slides / CTA 20, pills 999, thumbs 12, form fields 12, buttons 999. **No shadows anywhere.**
- Spacing: section gap 120 (banner to head row ~100, RT(c)); head row to cards 45; card gap 25; banners 30 apart; opener margin-bottom 56.

---

## 6. Photos (18, Grok, one at a time; read every one; redo any with legible text, logos, letter-perfect signage, brand marks, bad hands or a style drift)
**Imagery row (stage-a): `IMAGERY: photo` → real-photography STYLE.**
- Pangram Pangram shows type through documentary and editorial photographs (RT(e)). We keep real photography in the plan's **low-key** direction: graphite shadows, one warm lamp pool, paper and metal.
- Generate with `IMAGE_STYLE="<STYLE>" scripts/grok-image.sh out.webp "<subject>"`. Every file ≤ 300 KB webp, ≤ 2000 px. 0 cut-outs.
- Letters in the photos must be **out of focus, cropped, reversed (metal sorts) or abstract shapes**: never a readable word.

**STYLE** (one string for the whole theme):
`Low-key documentary photograph inside a small independent type foundry studio in an internationally neutral modern town, deep graphite and charcoal shadows, one warm desk-lamp pool of light as the only warm point, muted desaturated palette of graphite, cool grey and off-white paper, printed proof sheets, metal type sorts, steel punches, wooden type-case drawers, worn dark timber benches, matte paper textures, shallow depth of field, any letters are out of focus, cropped, reversed or abstract so nothing is readable, calm candid moment, faces absent or turned away, international diverse adults in plain unbranded clothing, no Japanese elements, no readable text, no words, no numbers, no logos, no brand marks, no readable screens, photorealistic, 35mm, subtle film grain`

| # | Subject / composition | Ratio / size | Used on (page § block) |
|---|---|---|---|
| **P01** ★ | **KV**: dark wooden bench at night seen at a low 3/4 angle: printed specimen proof sheets fanned out, an open shallow type-case drawer of metal sorts, a composing stick and a brass loupe; **one desk lamp at right** pooling warm light on the sheets; the **left 45 % falls into graphite shadow** (clean area for the headline); letters on sheets blurred | 16:9, 1920×1080 | Home §1 hero (parallax) |
| **P02** ★ | Macro of rows of metal sorts standing in a tray, reversed worn faces catching lamp light, shallow focus, dark mid-centre-left | 2.43:1, 2000×824 | Home §3 banner A; Moji Sans 2.0 head |
| **P03** ★ | Brass and steel punches laid in a line on dark felt beside a file and a small anvil, raking lamp light from the right, dark lower-left | 1.74:1, 2000×1150 | Home §3 banner B |
| **P04** ★ | Hands with a pencil sketching large letter shapes on tracing paper (abstract curves), eraser crumbs, lamp light | 4:3, 1200×900 | Home §4 cell 01; Custom type cell 01 |
| **P05** ★ | Printed proofs pinned in a grid on a cork wall, a person seen from behind marking one with a grey pencil, dim room | 4:3, 1200×900 | Home §4 cell 02; Custom type cell 02 |
| **P06** ★ | A brass loupe resting on a printed test sheet next to a closed laptop and a ruler, lamp light, shapes blurred | 4:3, 1200×900 | Home §4 cell 03; Custom type cell 03 |
| **P07** ★ | Library corridor at dusk with tall plain wayfinding panels whose large letter shapes are abstract and out of focus, a reader walking away | 16:9, 1600×900 | Home §6 slide 1; In use case 1; Moji Sans 2.0 "In use" |
| **P08** ★ | Stack of matte quarterly magazines on a dark table, one open, columns of text completely blurred, lamp at the edge | 16:9, 1600×900 | Home §6 slide 2; In use case 2 |
| **P09** ★ | A hand holding a phone at a ferry quay at blue hour, the screen glow soft and unreadable, water and a dark hull behind | 16:9, 1600×900 | Home §6 slide 3; In use case 3 |
| **P10** ★ | Posters pasted on a dark brick wall at night, big abstract black-and-grey letter blocks, one street lamp, wet pavement | 16:9, 1600×900 | Home §6 slide 4; In use case 4 |
| **P11** ★ | A punchcutter's hands filing a small steel punch in a bench vice, magnifier lamp, filings, no face | 4:5, 1000×1250 | Home §7; About "The studio" |
| **P12** ★ | A fresh blank-covered specimen booklet on a bench under the lamp, a pencil beside it | 3:2, 1500×1000 | Home §8 row 1; post 1 featured; Newsletter row |
| **P13** ★ | The proof room: a small proof press with an inked roller and a sheet of paper, lamp light, dark walls | 3:2, 1500×1000 | Home §8 row 2; post 2 featured; Contact head |
| **P14** ★ | A wooden type-case drawer pulled half out, compartments of sorts, a hand reaching in | 3:2, 1500×1000 | Home §8 row 3; post 3 featured |
| P15 | The studio at dusk: a long room with tall windows, two desks each with a lamp, shelves of specimen books, one person from behind | 3:1, 2000×667 | About head |
| P16 | Three people around a long table reviewing printed proofs, seen from the side and behind, faces turned to the sheets | 3:1, 2000×667 | Custom type head; About people |
| P17 | Folded specimen sheets and plain envelopes tied with string on a bench, lamp light | 3:1, 2000×667 | Trial fonts head |
| P18 | A hand holding a loupe over a printed waterfall of letter shapes, all blurred, graphite shadows | 3:1, 2000×667 | Licensing head |

- ★ = used on the home page (**14 positions, P01–P14**, ≥ 8 ✔). **Total 18 unique** (12–18 ✔). No photo repeats within any page (checked in §4).
- Banner photos (P02, P03, P15–P18) need a **darker, calm lower-left** for the two-weight title; parallax layers are scaled 1.18 by sp-scroll, so keep subjects away from the edges.

---

## 7. Motion and scroll (sp-scroll; effects picked from stage-a's "scroll effect candidates")
Copy `pipeline/assets/sp-scroll/` unchanged to `assets/`; CSS also as editor style. Only `sp-*` classes: no scroll listeners, GSAP, AOS, Lenis or jQuery.

| # | Effect | sp-* class | Where | Reference trigger / time / easing | Ours |
|---|---|---|---|---|---|
| 1 | Photo drifting inside the frame | `sp-parallax` | §7.1 | PP banner image, JS scroll-linked, translateY −43 → +4 px over 400 px (≈ 12 %), transform only (RT(g)) | see 7.1 |
| 2 | Banner copy rising in steps | `sp-stagger` on the banner's inner content Group + `sp-reveal sp-reveal--up` on pill, name, tagline, pill row | home §3 banners A and B; inner T2 heads **below the fold only** (not on the home hero) | PP u-delay-1…5 on load, ≈ 0.1 s steps, 0.6 s ease-out (RT(g)) | `--sp-dist: 24px; --sp-dur: .6s`; built-in .12 s steps |
| 3 | Hairline rows / cards appearing in sequence | `sp-stagger` (parent) + `sp-reveal sp-reveal--up` (children) | home §2 cards (8), §4 cells (3), §5 licence cards (4), §8 journal rows (3); Typefaces cards, About people rows, In use cases | Grilli opener rows on intersect ≈ 0.5 s ease-out | `--sp-dist: 20px; --sp-dur: .6s` |
| 4 | Stats count-up | `sp-count` alone on the number paragraph (no `sp-reveal` in the hero) | hero stats "14", "612"; About stats | stage-a (ours) 1.2 s ease-out | built-in 1.2 s easeOutCubic |

- **Theme CSS (not sp-*)**: pills, cards and links 0.2s ease (RT(g)); image hover inside cards `transform: scale(1.02)` 0.6s `cubic-bezier(.33,1,.68,1)` (RT(g)) on in-use slides and journal thumbs only. Off under reduced motion.
- **Frosted header**: static CSS (always frosted, sticky). No state class, no listener.
- **Not on**: hero content (no reveal), in-use slides (horizontal row), price table, forms, `details`, legal text, footer.
- `.sp-reveal` ≤ 60 % of home blocks.

### 7.1 Parallax (required)
| Where | Structure | Background layer | Foreground | `--sp-par` desktop / mobile | Reference motion |
|---|---|---|---|---|---|
| **Hero** (primary) | Cover `mj-hero alignfull sp-parallax` | **P01** (`.wp-block-cover__image-background`) | pill, h1, lede, pills, stats row in the Cover inner container (static, not in the layer) | **10 % / 6 %** | PP banner image drift ≈ 11.8 % |
| **Release banners** (home §3) | Cover `mj-banner sp-parallax` (r20, overflow hidden) | **P02**, **P03** | pill, two-weight name, tagline, pill pair (static) | **11 % / 6 %** | same, inside the inset r20 frame |
| Inner T2 heads + Licensing photo | Cover `mj-banner mj-banner--head sp-parallax` | P15, P02, P16, P17, P13, P18 | page title (static) | 8 % / 5 % | same |

- Kept on mobile (smaller). Reduced motion, `?sp-static` and the editor: no movement.
- **Acceptance**: `check-parallax.mjs` desktop + mobile: parallax Δ ≥ 6 px, 0 under reduced motion; ≥ 3 reveals hidden before entry and final after; nothing transparent at the bottom.

---

## 8. Responsive rules (hard)
- **390 px first screen**: header 56 (wordmark + Menu); hero in flow (pill, h1 3rem, lede, stacked pills, 2 × 2 stats). **No vertical text, no absolutely positioned labels over text, no horizontal overflow.**
- **T1 pills** are absolute but only on cards (never in the first screen) and never over text: the card's padding-top (26) keeps names clear.
- **Price table (Licensing, Moji Sans 2.0) at ≥ 782 px**: **full container width** (`width: 100%`, `table-layout: fixed`, 1260 px); columns Licence (auto) · Covers (40 %) · Price; **price column `white-space: nowrap; text-align: right; width: 11rem`**, never clipped (check 800 and 1280); `figure.wp-block-table { overflow: visible }` at ≥ 782. Rows with 1 px `#B9BEC2` hairlines, no zebra, no radius.
- **< 782 px, every table stacks**: each row a block with a 1 px hairline bottom, padding 14px 0; item on line 1, covers on line 2 (`#6B7176`), price on line 3 right-aligned, nowrap. Column labels as visible `<span class="mj-cell-label">` in markup (no CSS `content:`).
- Grids: T1 cards 4 → 2 → 1; licence cards 4 → 2 → 1; commission cells 3 → 1; studio 7/5 → stacked (photo after text); journal rows as in §3 note 5; footer 4 → 2 → 1.
- T2 banners: 4:5 / 3:4 on mobile, name 3.5rem, content bottom-left in flow.
- In-use strip: slides 86vw; the strip scrolls inside itself; the page never scrolls sideways.
- Head row (T3) < 782: label and count on line 1, switch on line 2, pill on line 3 (left). Opener < 782: label and grey link stack (link under label, 1.125rem).
- One top menu only.

---

## 9. Similarity to the reference (target ≈ 80 %; numbers from reference-tokens.md)
| Dimension | Reference value (token) | Moji Foundry value |
|---|---|---|
| Ground | #FAFAFA ≈ 55 % (RT(a)) | #F3F4F4 ≈ 45 % (−3 % L) |
| Card tint | #EDEDED ≈ 20 % (RT(a)) | #E6E8E9 ≈ 18 % (−3 % L) |
| Ink | #000000 (RT(a)) | #1B1E21 (plan graphite family; reason §5) |
| Accent | #FF2F00 < 3 %, bar + "New" (RT(a)) | #E8501E ≤ 2 %, one bar + "New" pills + Card-view icon |
| Pale accent | #C9E1FF chip < 1 % (RT(a)) | #CFDAE3 "Early access" < 1 % |
| Dark band | #000, r20, 1260 × 408 (RT(a), RT(c)) | #1B1E21, r20, 1260 × 408 (home §9) |
| First-screen saturation | 0.3 % (RT(a)) | ≤ 3 % (≈ 0.3–1 % expected) |
| Type family | Neue Montreal grotesque 400/530/600 (RT(b)) | Schibsted Grotesk 400–900 + Albert Sans 100–900 |
| Banner title | 121–169 px / 1 / 600, white, centred (RT(b)) | 7.5rem (120 px) / 1, two weights 200 + 700, #F3F4F4, bottom-left (house rule) |
| Hero title | 169 px / 1 / 600 (RT(b)) | 6rem (96 px) / .98 / 600, left overlay (plan) |
| Card title / meta | 17.7 / 23 / 600; 14 / 400 grey (RT(b)) | 18 / 23.4 / 600; 14 / 400 #6B7176 |
| Glyph "Aa" | 102 px, bottom-left, bleeding to the foot (RT(b)) | 6.375rem (102 px), lh .8, bottom-left, padding-bottom 34 |
| Section label / nav | 14 / 600; nav 14 / 530 (RT(b)) | 16 / 600; nav 14 / 500 |
| Opener heads | Grilli 24 / 500, grey link (RT(b), RT(f)) | 24 / 500, #8A9095 link with → |
| Case | sentence case, no tracking (RT(b)) | same |
| Container | 1260 in 90 margins (RT(c)) | 1260 in 90 margins |
| Card grid | 4 cols × 296, gap 25 (RT(c)) | 4 cols × 296, gap 25 |
| Section gaps | banner → head row ~100; head row → cards 45; banners 30 apart (RT(c)) | 120; 45; 30 |
| Header | 55 px, wordmark x 90, nav centred, icons right (RT(c)) | 55 px, wordmark x 90, nav centred, languages + pill right (split) |
| Radius | cards ~24, banners 20, pills 20/999, no shadow (RT(d)) | cards 24, banners 20, pills 999, no shadow |
| Outline pill | 1 px #000, h 32, 12.4 px (RT(d)) | 1 px #1B1E21, h 32, 13 px |
| Bar button | 1260 × 49, r20, accent (RT(d)) | 1260 × 49, r20, #E8501E |
| Hairlines | Grilli 1 px #999, full width (RT(d)) | 1 px #B9BEC2, full 1260 |
| Status pills | 23 px, r999, straddling top edge (RT(f)) | 23 px, r999, top −11 px right 16 px |
| Photos | documentary/editorial, 2.43:1 and 1.74:1 banners, 16:9 r20 slides with peeking neighbours (RT(e)) | documentary low-key, 2.43:1 and 1.74:1 banners, 965 × 543 r20 slides peeking |
| Hero | inset r20 banner, centred name (RT(c)) | plan: full-bleed photo, left overlay, stats row |
| Header on scroll | translucent grey + blur, feathered edges (RT(f)) | sticky, rgba(243,244,244,.82) + blur 16, feathered |
| Pager | 8 dots, active black (RT(f)) | 4 dots, active ink (anchor links) |
| View switch | Card / List, orange active icon (RT(f)) | Card / List, #E8501E active icon |
| Parallax | ≈ 11.8 %, transform only, JS (RT(g)) | sp-parallax 10 % hero, 11 % banners, 8 % heads |
| Transitions | image 0.6 s cubic-bezier(.33,1,.68,1); buttons 0.2 s ease (RT(g)) | same |
| Copy stagger | u-delay-1…5, ≈ 0.1 s (RT(g)) | sp-stagger .12 s steps, .6 s, 24 px |

Our own content: all photographs, copy, family names, glyph renderings and the wordmark. No Pangram Pangram or Grilli Type images, fonts, logos, names or text.

---

## 10. Forms (form contract v1: `steps/form-contract-v1` exists)
Read `pipeline/assets/forms/README.md`. Copy `shippress-forms.php` unchanged to `inc/`, CSS + editor JS unchanged to `assets/`; `require` in functions.php. Patterns stay literal block markup with a small PHP island for `shippress_form_slot`.
- **No form on the home first screen. No `sp-reveal` on any form or its wrapper.**
- **Contact (`contact`)**: section "Write to us", 760 px column on ground under a T3 opener. `shippress_form_slot( kind: contact, fallback: … )`. Fallback (buffered literal markup): filled ink pill button "**Email the studio**" (`wp-element-button`, `mailto:hello@moji-foundry.example?subject=<forms_contact_subject>`) + one line `forms_contact_note`: "Opens your email app. Tell us what you are working on and which families you are looking at." Never links to /contact/.
  - Recommended CF7 fields (readme only): name*, email*, organisation, subject (select: Licence question / Trial fonts / Custom type / Something else)*, message*, consent* ("Moji Foundry may reply to me about this message"), submit "Send message".
- **Custom type `#enquiry`** (enquiry page): same slot, kind contact. Fallback button "**Email custom@moji-foundry.example**" → `mailto:custom@moji-foundry.example?subject=<forms_custom_subject>` + note `forms_custom_note`: "Opens your email app. Tell us where the letters will be used, which scripts you need and when you need them."
  - Fields: name*, email*, organisation*, where it will be used (select: Brand / Signage / Editorial / Interface / Other)*, scripts (checkboxes Latin / Greek / Cyrillic), target date, budget range (select: €18–30k / €30–60k / over €60k), message*, consent*, submit "Send the brief".
- **Trial fonts** (request page): same slot, kind contact. Fallback "**Request the trial pack**" → `mailto:licensing@moji-foundry.example?subject=<forms_trial_subject>` + note `forms_trial_note`: "Opens your email app. We send a download link within two working days." Fields: name*, email*, studio or school, what you are testing (textarea), consent*, submit "Request trial fonts".
- **Newsletter (`newsletter`)**: standalone page. Slot inside the T1 card (light tokens): `shippress_form_slot( kind: newsletter, email: hello@moji-foundry.example, label: forms_email, submit: forms_subscribe, notice: forms_mail_notice, subject: forms_mail_subject )`. Fields: email* (`type=email`, required) + submit + visible notice.
- **Footer (every page incl. home §10)**: the same newsletter slot on graphite (dark tokens). The home has no other form.
- **Plugin order** (shared helper): newsletter MailPoet (explicit id) → MC4WP; CF7 / WPForms only with an explicit newsletter form id, never the contact form. Contact-kind: CF7 → WPForms. Without plugins: email field + submit (native mailto POST with the entered address) + the notice; never claims success.
- **Tokens** (style.css → `--sp-form-*`, scoped to CF7, WPForms, MailPoet, MC4WP, Jetpack / `.wp-block-form` and `.sp-newsletter-fallback`; no global input/form selectors):
  - **Light** (ground / tint): accent `var(--wp--preset--color--ink)` #1B1E21, on-accent #F3F4F4; surface #FFFFFF; text #1B1E21; radius **12** fields / **999** submit; border 1px #B9BEC2, hover #6B7176; field height 48, Albert Sans 1rem; labels Albert Sans 600 .875rem ink (sentence case); submit filled ink pill h 44; **focus** 2px outline `#E8501E` offset 2px; checkbox/radio `accent-color: #1B1E21`; error text + border `#B3261E` with message below; success panel `#E6E8E9`, r12, 3px `#454A4F` left rule, ink text; disabled opacity .5.
  - **Dark** (`.mj-dark`: footer on #454A4F): surface `#3A3F44`; text #F3F4F4; border `rgba(243,244,244,.45)`; labels #E6E8E9; accent #F3F4F4 / on-accent #1B1E21 (submit filled pale pill); focus `#E8501E` 2px; error `#FFB4A8`; success `#D7E8DA` text on `#3A3F44`.
- **i18n semantic keys** in `inc/i18n/en.php` (extract with `L10N_SEMANTIC=1`; five locales as local rewrites; translate the dynamic block attributes too):
  | Key | English |
  |---|---|
  | `forms_email` | "Email address" |
  | `forms_subscribe` | "Get Release Notes" |
  | `forms_mail_notice` | "This opens your email app. Send the message to subscribe; you are not subscribed yet." |
  | `forms_mail_subject` | "Subscribe to Release Notes" |
  | `forms_contact_subject` | "Question for Moji Foundry" |
  | `forms_custom_subject` | "Custom type brief" |
  | `forms_trial_subject` | "Trial fonts request" |
  | `contact_email` | "Email the studio" |
  | `custom_email` | "Email custom@moji-foundry.example" |
  | `trial_email` | "Request the trial pack" |
  | `forms_contact_note` / `forms_custom_note` / `forms_trial_note` | sentences above |
  - Check labels, buttons, notice and subjects in en / zh-TW / ja / fr / de.
- **Validation**: `form-runtime-check.php` in five locales without plugins; `repo-gates.sh forms`; a real CF7 check at 390 px and desktop on light (Contact, Custom type) and dark (footer) grounds. Never submit.

---

## 11. Home acceptance checklist (stage 1, en, `?sp-static` for shots)
- [ ] **Header**: 55 px sticky frosted (rgba ground .82 + blur 16), wordmark at x 90, nav centred (6 items), languages + "Trial fonts" outline pill + Contact right. One menu.
- [ ] **Hero**: P01 **full-bleed** edge to edge under the header (no radius), lamp pool on the right, shadow on the left; `sp-parallax` 10 % (6 % mobile); left gradient veil.
- [ ] **Overlay-left**: accent "New: Moji Sans 2.0" pill, h1 "Letters cut for screens and for paper." Schibsted 600 **6rem**, 3 lines, x 90–850; lede; filled + outline pills. Nothing centred.
- [ ] **Stats row**: 4 hairline cells (14 · 612 · 4 · 2014) inside the hero, ending above y 900; `sp-count` on 14 and 612 in motion mode.
- [ ] **First screen**: saturation ≤ 3 % (`check-first-screen.py --max 15` passes); no table, form or search; KV items 1–7 visible.
- [ ] **§2 T1**: head row (label · "Showing 8 of 14 families" · Card/List switch with accent icon · outline pill); 8 cards 296 × ~405, r24, #E6E8E9, name + 2 meta lines, **"Aa" 102 px on the foot** in 8 different renderings, **pills straddling the top-right edge** (New ×2, Early access ×2), multi-style icon on 3; **full-width 1260 × 49 accent bar**.
- [ ] **§3 T2**: banner A 1260 × 519 (P02) and banner B 1260 × 726 (P03), r20, 30 px apart, veil, **two-weight 7.5rem name** bottom-left, tagline, pill pair; photos drift (parallax 11 %).
- [ ] **§4**: T3 hairline opener (label left, grey link at 50 %); 3 horizontal hairline cells with numbers, weeks, text and 4:3 r20 photos P04–P06. No vertical timeline.
- [ ] **§5**: 4 licence cards with prices on the foot (nowrap, not clipped at 296 px), pale pills; hairline line with the other 3 prices; prices exactly as §0.
- [ ] **§6**: 965 × 543 r20 snap slides P07–P10 with the next one peeking, 4 dot anchors to existing ids, no page overflow, no reveal on slides.
- [ ] **§7**: 3 paragraphs (≥ 50 words each) + P11 4:5; one names line with 7 people. No portrait grid.
- [ ] **§8**: 3 hairline journal rows with P12–P14 thumbs, category pill, date.
- [ ] **§9**: dark #1B1E21 r20 band 1260 × 408 with h2 4.25rem and pill pair (no form).
- [ ] **§10 footer**: graphite #454A4F; Release Notes newsletter slot (email + submit + notice) with dark tokens; hours and address from §0.
- [ ] **Words**: ≥ 250 English words (≈ 875) and ≥ 3 narrative paragraphs.
- [ ] **Images**: 14 unique home images (≥ 8); none with legible text, logos or brand marks; 0 cut-outs; each ≤ 300 KB.
- [ ] **390 px**: no overflow; no vertical or absolute labels over text in the first screen; stats 2 × 2; banners 4:5 / 3:4.
- [ ] **Fonts**: theme.json fontFace (Schibsted Grotesk, Albert Sans, Noto Sans TC / JP subsets); editor = front end; `inc/editor-lang.php` present. No serif anywhere.
- [ ] **Motion**: reveal not in the hero, table, forms or slides; reduced motion / no-JS show everything; `check-parallax.mjs` passes desktop + mobile.
- [ ] **Fragments**: every `#…` link (`#list`, `#cards`, `#inuse-N`, `#case-N`, `#enquiry`) points to an existing id.
- [ ] `auto-gates.mjs … en … 1 1` gives pass=true.
