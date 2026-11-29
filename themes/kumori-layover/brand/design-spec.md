# Kumori Layover Hotel: design spec (stage 1 spec, binding for implementation)

Row b42-3 · type **business** (hospitality wording, WooCommerce-compatible but not needed) · archetype editorial-magazine · hero **diagonal-split / split-over-seam / booking-bar** · page_structure **booking-led** · font_direction **serif** (Fraunces / Newsreader + Noto Serif TC / JP) · IMAGERY **photo, low-key** (stage-a.md).
Main reference: **Tokyu Stay** (https://www.tokyustay.co.jp/). No secondary reference. Tokens: `brand/reference-tokens.md` = RT(a)…RT(g) below. Screens: `brand/ref/tokyu-first.png`, `tokyu-full.png`, `scroll-tokyu-lower.png`.
Rule of thumb for the implementer: the site should read as **Tokyu Stay's plain, white, hairline-ruled direct-booking hotel site turned into a crew layover hotel at night**. Keep the two-tier header with its solid blue reserve cell, the small rounded notice card docked on the photo, and the slow 1 s cross-fade. The first screen is the plan's diagonal split: a slate panel on the left, a low-key night-desk photo on the right, the headline across the seam and a booking bar at the foot. Photos and copy are our own. Nothing comes from Tokyu Stay: no images, text, logo, coupon art or chat button.

---

## 0. Fixed brand facts (identical on every page and in every locale; brand.md is written from this list)

- **Name**: Kumori Layover Hotel. Wordmark "KUMORI" (Fraunces 400 caps, ls .18em) + "LAYOVER HOTEL" (Newsreader 500 .6875rem caps, ls .24em) on a second line. The wordmark stays Latin in every locale. Founded **2011**.
- **Place**: 14 Apron Way, **Northfield**. **6 minutes by shuttle from the Northfield International Airport crew centre**, and 2.4 km by road. The city is fictional and neutral.
- **Rooms**: **96** across 4 floors. **72 Crew Standard** rooms (blackout, door seal), **16 Captain** rooms (larger, with a desk), **8 Rest-day** rooms (kitchenette, for 2+ nights). Floors 2–4 are **quiet floors** around the clock.
- **Hours**:
  - Front desk: **24 hours**.
  - **Block desk** (layover block requests): **07:00–22:00**, answers within **2 hours**.
  - **Crew shuttle**: **04:00–01:00**, every **30 minutes**.
  - **Crew breakfast**: **03:30–11:00**.
  - **Late kitchen**: **21:00–02:00**.
  - Check-in at any hour. Standard check-out is **2 hours after the rostered pickup**, or 12:00, whichever is later.
- **Prices (6 items, EUR, per room per night unless stated; breakfast included; airline contract rates)**. The same table appears on Home §7, Crew Rates, Rooms, Book a Block and in every locale:
  | Item | Price |
  |---|---|
  | Crew Standard room, per night (block of 6+ rooms) | €96 |
  | Captain room, per night | €128 |
  | Rest-day room with kitchenette, per night (2+ nights) | €118 |
  | Ad-hoc room, same night, no block | €112 |
  | Day room, 06:00–18:00 (up to 10 hours) | €62 |
  | Late check-out to 18:00 | €24 |
  - Shuttle, wake-up calls, the uniform steamer and the late meal box are included.
  - Cancellation is free until 18:00 local time on the day before arrival.
  - Diversions are never charged a cancellation fee.
- **Crews we take (4 kinds; the same 4 on Home §3 and Crews)**:
  1. **Long-haul flight deck and cabin crews**: 24–72 h layovers, 12–18 rooms per block.
  2. **Short-haul night-stop crews**: one night, 4–6 rooms, late in and early out.
  3. **Positioning and ferry crews**: 1–3 people, booked at short notice.
  4. **Engineering and line-maintenance teams**: 2–5 nights during a check.
- **Block booking flow (4 steps, written as prose rows, never a step grid or a timeline)**:
  1. The airline's crewing office sends the roster or a request by email or the form.
  2. The block desk confirms the rooms within 2 hours (07:00–22:00), with a block reference.
  3. Crew names can change until arrival. Key wallets are laid out **by name and pickup time**.
  4. On arrival: shuttle, key wallet at the desk, and a wake-up call set **60 minutes before pickup**.
- **Ready in the room (8 items; the same 8 on Home §5, Rooms and Facilities)**:
  1. Blackout curtains and a door seal
  2. Room preset to **20 °C**
  3. Wake-up call set from the roster
  4. Valet stand and uniform steamer
  5. Iron and board
  6. 1.5 L of water
  7. A late meal box on request
  8. Quiet floor, with no housekeeping knock until after pickup minus 3 h.
- **People (7, fictional)**:
  - Ines Varga: general manager, founded the hotel in 2011.
  - **Tomas Reyes**: night manager, the man in the hero photo.
  - Amara Eze: block desk lead, crew relations.
  - Henrik Dahl: shuttle lead.
  - Mei Lin Ho: housekeeping lead, quiet floors.
  - Rafael Costa: kitchen, crew breakfast and late meals.
  - Noor Haddad: day manager, rest-day guests.
- **Stories (3; the post plus 2 journal teasers)**. All fictional, crews unnamed, no airline names:
  - "**The 02:40 diversion**": 14 crew diverted by fog, rooms ready in 40 minutes.
  - "**Four nights for the check**": an engineering team on a hangar check.
  - "**A rest day on floor three**": cabin crew on a 48 h layover.
- Recipients:
  - `blocks@kumori-layover.example` for block requests.
  - `desk@kumori-layover.example` for general contact.
  - Never use real airline names, logos or liveries. No awards, no media, no "guaranteed", no ratings.

---

## 1. Signature techniques (three, obvious at a glance; do not soften)

### T1: Two-tier header with a solid reserve cell (Tokyu Stay header, https://www.tokyustay.co.jp/ top; RT(f), `ref/tokyu-first.png` y 0–140)
- **Reference**: a white header 140 px tall in two rows.
  - Top row (0–80): the logo at the left; small "▾" utility links in blue; a **solid deep-blue cell 172×80 px** flush to the top edge carrying the reserve label in white (2 lines: big word + small note); a member-login link to its right.
  - Second row (80–139): a centred sub-nav in dark grey text, separated by **hairline vertical pipes**.
  - Under it, **1 px deep-blue rule** across the full width.
- **Ours** (`kl-header`, every page):
  - **Top row (80 px)**:
    - Left: wordmark at x 40.
    - Centre-right: utility items in Newsreader 500 .9375rem `#055F8C`, each prefixed with a small ▾ SVG caret (inline SVG in markup, not CSS `content`). The items are "▾ Desk open 24 h" (plain text), "▾ Crew shuttle every 30 min" (link → /facilities/#shuttle) and "▾ Language" (language switcher).
    - Right: the **solid cell**, 188×80 px, `#055F8C`, flush to the top and right edges (x 1252–1440), no radius. It reads "**Book a block**" (Fraunces 400 1.25rem white) over "Block desk 07:00–22:00" (Newsreader .6875rem white 85%). Link → /book-a-block/. Hover `#006595`, .3 s ease.
  - **Second row (58 px)**:
    - The single top menu, centred: Crews · Rooms · Book a Block · Crew Rates · Facilities · Getting Here · Night Desk · FAQ. Newsreader 400 1.0625rem `#4C4948`.
    - Items are separated by **1 px × 18 px `#4C4948` vertical pipes**, as `border-left` on `li + li`, not text characters. Horizontal padding 16 px.
  - Under the second row: **1 px `#055F8C` rule** full width.
  - The header is white `#FFFFFF`, `position: sticky; top: 0`.
  - **Sub-nav tuck**: the second row collapses as the page scrolls, as a CSS scroll-driven animation `kl-tuck`. It runs inside `@supports (animation-timeline: scroll())` and `@media (prefers-reduced-motion: no-preference)`. The selector starts with `html.sp-js:not(.sp-no-motion)`. Over scroll range 0–160 px it goes from max-height 58 px → 0 and opacity 1 → 0, and the navy rule stays.
  - No scroll listener. Under `?sp-static`, reduced motion, no-JS and in the editor the second row is always visible.
- **Do not dilute**:
  - The cell must be a **solid, saturated blue block touching the top edge**, not an outline button or a pill.
  - The pipes must be visible hairlines between every item.
  - The navy rule stays under the header.
  - Exactly one menu: the utility row is not a second nav. It holds text, one link and the language switcher.
- **Mobile (<1024)**:
  - Top row 64 px: wordmark (1.125rem); a "Menu" button (text label in markup) that opens the same menu; and the cell compacted to **96×64** ("Book a block" on 2 lines, Fraunces 1rem).
  - The pipe row moves into the menu panel as a pipe-separated wrap.
  - The navy rule stays under the 64 px bar.
- **Inner continuation**:
  - The header itself is on every page.
  - The **pipe row also repeats as an in-page index** directly under the page head on Rooms, Crews, Facilities, Crew Rates and FAQ: anchors to the page's sections in the same Newsreader 1rem with 1 px pipes, centred, 1 px `#D8D8D8` rules above and below, 56 px tall.

### T2: Rounded notice card docked on the photo top-left (Tokyu Stay hero coupon card; RT(d), RT(e), `ref/tokyu-first.png` x 115–475, y 188–488)
- **Reference**: a ~360×300 card with a **15 px radius** sits on the hero photograph near its top-left corner, about 48 px in from the photo's top and left edges. It carries a short dated notice, and it is the only element on the site with a shadow.
- **Ours** (`kl-notice`): white `#FFFFFF`, **radius 15 px**, **shadow `0 8px 24px rgba(20,24,32,.28)`** (the only shadow in the theme), width **360 px**, padding 24px 28px.
  - Contents, top to bottom:
    1. A row with an **8 px `#F1C71D` dot** (the only yellow on the page) and the eyebrow "CREW NOTICE" in Newsreader 500 .6875rem caps, ls .16em, `#055F8C`.
    2. Title, Fraunces 400 1.5rem `#2B2F38`, 2 lines: "Diversion tonight? Rooms in 40 minutes."
    3. One line of Newsreader .9375rem `#4C4948`: "Call the night desk; we hold 6 rooms for diversions every night."
    4. A 1 px `#D8D8D8` rule.
    5. A foot row: "From €112 ad-hoc" on the left; "Night desk →" on the right (link to /night-desk/) in `#055F8C`.
  - Desktop hero: absolutely positioned on the photo, **top 48 px, 48 px right of the seam** at that height (left: 752 px at 1440). See §3.
- **Do not dilute**:
  - Radius 15 exactly; real shadow; white card on top of the **photo** (not on the slate panel); docked top-left of the photo; yellow dot present.
  - It must not straddle the seam (the headline does that).
- **Mobile**: the card leaves the photo and sits in normal flow under it, `margin-top: -40px`, width `calc(100% - 32px)`, centred, z-index above the photo. It is not absolute.
- **Inner continuation**: a **compact notice card** (320 px, same radius, shadow and dot) is docked at the top-left of the page-head photo on 5 pages:
  - Rooms: "Captain rooms: 16, ask in the block".
  - Book a Block: "Block desk answers within 2 hours".
  - Crew Rates: "Diversions: no cancellation fee".
  - Getting Here: "Shuttle every 30 min, 04:00–01:00".
  - Night Desk: "Desk open 24 hours".
  - On Home §6 (parallax band) the same card shows the shuttle notice.

### T3: Slow 1 s cross-fade (Tokyu Stay slick hero slider: fade, 1000 ms, autoplay; RT(g))
- **Reference**: room photographs replace each other by a **slow cross-fade (1000 ms)** on autoplay. Room sliders are 3:2 with small pager dots.
- **Ours** (`kl-fade`), CSS only, no slider library, no JS timers:
  - The slides are stacked figures in one grid cell (`grid-area: 1 / 1`).
  - **Static / no-JS / reduced motion / `?sp-static` / editor**: no opacity is touched. The **last figure in DOM order sits on top and is the one you see**, so put the intended static slide last.
  - **Motion** (`@media (prefers-reduced-motion: no-preference)`, selector `html.sp-js:not(.sp-no-motion) .kl-fade > figure`): `animation: kl-fade var(--kl-cycle) linear infinite`, delays `calc(var(--kl-hold) * n)`.
    - Each slide fades in over **1 s (`cubic-bezier(.25,.1,.25,1)`, i.e. "ease")**, holds, then fades out over 1 s.
    - **Hero**: 3 slides, hold 7 s, cycle 24 s.
    - **Room slider**: 3 slides, hold 5 s, cycle 18 s.
  - Pager: 3 dots, 8 px circles, 12 px gap, bottom-centre under the image (not over it). Inactive `#D8D8D8`, active `#055F8C`. The dots animate in sync via the same keyframe timing on `background-color`. Static: the dot for the static slide is active.
  - Dots are decorative `aria-hidden="true"` spans. Each slide has real alt text.
- **Do not dilute**: the fade must be 1 s (not .3 s), autoplay, and opacity-only (no slide or zoom). The room slider is 3:2 with dots.
- **Inner continuation** (same component, 3 slides each, 3:2):
  - **Rooms**: one slider per room type, 3 types.
  - **Facilities**: shuttle / breakfast / late kitchen.
  - **About**: the building at 3 hours: 03:00 / 11:00 / 19:00.
  - **Getting Here**: shuttle stop / canopy / desk.
  - The hero version runs on Home only. Inner page heads are single photos.

---

## 2. Key visual concept

### (1) Reference first screen: concept, story, signature motion
Tokyu Stay opens on a **wide, bright, factual photograph of a ready room**: made beds, a wooden table, a TV and the door, at eye level with nobody in it. A white two-tier header sits above it with a solid blue "reserve" cell docked at the top right. The story is "**this room is ready; book it directly, here**". A small rounded notice card on the photo's top-left announces the current offer. The signature motion is a **slow 1 s cross-fade** between room photographs on autoplay. The sub-nav tucks away as you scroll. Nothing else moves.

### (2) Our translation (same idea, the plan's composition, same image type: real photography, low-key)
The crew layover hotel's "ready room" is **the moment the room is handed over**. In a **low-key photograph**, night manager Tomas passes a **key wallet** across a dim desk. A **crew trolley** waits in the lobby behind, and one warm desk lamp lights the scene. The story becomes "**your crew's rooms are held and ready, whatever time you land; book the block directly**".
- The plan forces **diagonal-split / split-over-seam / booking-bar**, so the photo occupies the right ~60 % of the hero, cut on a diagonal seam against a slate panel.
- The serif headline runs across the seam.
- A booking bar docks at the hero foot. It is a row of facts plus one button, **not a form** (forms and search boxes are banned on the first screen).
- Tokyu Stay's devices stay recognisable: two-tier header + solid reserve cell (T1), rounded notice card on the photo's top-left (T2), and the slow 1 s cross-fade in the photo, which moves on to the lobby and then the ready room (T3).
- We add a slow parallax drift to the photo layer.

### (3) KV checklist (all on the home first screen at 1440×900 and visible)
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Wide room photograph, eye level, factual | **P01**: low-key night desk, Tomas passing a key wallet across the desk, crew trolley in the lobby behind | Hero right, x 470–1440, y 140–836; the left edge cut by the diagonal seam (233 px slant) | `sp-parallax` `--sp-par: 8%` (mobile 6%) on the layer | **P01** |
| 2 | Autoplay cross-fade 1000 ms between rooms | Hero `kl-fade` stack: P02 (lobby, trolleys, crew arriving) → P03 (ready room, blackout drawn, one lamp) → P01 (static/top) | Same photo layer | 1 s ease fade, hold 7 s, 24 s cycle; static = P01 | **P01, P02, P03** |
| 3 | Rounded notice card r15 docked top-left on the photo | `kl-notice` "Diversion tonight? Rooms in 40 minutes." + yellow dot + shadow | top 188 (48 px below the photo top), left 752 (48 px right of the seam) | static (no reveal in hero) | — |
| 4 | Two-tier header, pipe sub-nav, 1 px blue rule | T1 header: 80 px utility row + 58 px pipe-separated menu + 1 px `#055F8C` rule | y 0–140, full width | second row tucks on scroll (CSS scroll-driven; static in sp-static) | — |
| 5 | Solid blue reserve cell top-right | **Book a block** cell `#055F8C` 188×80 | x 1252–1440, y 0–80 | hover tint .3 s | — |
| 6 | (plan) headline straddling the seam + booking bar at the foot | Fraunces 300 4.5rem "Rooms held between your sectors." crossing the seam; booking bar of 4 fact cells + a navy button cell | h1 y ≈ 420–580 from x 120; bar y 800–888, x 120–1320 | none | — |
All images in this table are listed in §6 (P01, P02, P03).

---

## 3. Home page

### First-screen composition (1440×900)
**hero_composition = diagonal-split · hero_text = split-over-seam · hero_footer = booking-bar · hero_fingerprint = diagonal-split/split-over-seam/booking-bar**
- **diagonal-split, how**:
  - The hero `kl-hero` (y 140–836, height **696 px**, full width) has slate `#3E4656` as its background.
  - The photo block `kl-hero__photo` is absolutely positioned at **x 470–1440 (970 px) × full hero height**.
  - The diagonal is drawn **without clip-path** (clip-path near observed elements breaks IntersectionObserver; see scroll spec §4).
    - An empty `::before` (`content: ""`) on `kl-hero__photo` covers its left 233 px with `background: linear-gradient(to bottom right, #3E4656 50%, transparent calc(50% + 1px))`.
    - The seam therefore runs from **x 703 at the top to x 470 at the bottom** (≈ 18.5° from vertical).
  - Inside the photo block: `kl-hero__par sp-parallax` (inset 0, no clip-path) > `.sp-parallax__layer` > `kl-fade` stack of P02, P03, **P01 last**, each `object-fit: cover`.
    - P01 uses `object-position: 62% 50%`: the key-wallet handover sits right of centre, and the dark lobby wall falls on the seam side.
  - Plain rectangle edge on the right. Photo ≈ 59 % of the hero width on average, slate panel ≈ 41 %.
  - **Not** full-bleed, and no text over a full-bleed photo.
- **split-over-seam, how**:
  - Eyebrow: "CREW LAYOVER HOTEL · NORTHFIELD AIRPORT". Newsreader 500 .75rem caps, ls .2em, `#D8DCE3`, at x 120, y 380.
  - h1: Fraunces 300, **4.5rem / 1.08**, ls −.01em, white, x 120, max-width 780, y ≈ 420–580, two lines: "Rooms held between / your sectors."
    - **Both lines cross the seam**. Line 1 runs to ≈ x 830 while the seam is at x ≈ 610 at that height, so ≥ 200 px of each line sits on the photo.
  - Legibility: the photo's left 30 % gets a `linear-gradient(to right, rgba(44,50,62,.72), rgba(44,50,62,0) 38%)` scrim, as a second empty `::after` layer above the image and below the text. The photo direction keeps that zone dark.
  - The h1 is in a non-moving layer (z-index 3), never inside the parallax layer.
  - Lede on slate only: Newsreader 400 1.125rem / 1.7, `#D8DCE3`, max-width 400, x 120, y ≈ 600–690, ~32 words: "Kumori keeps 96 quiet rooms six minutes from the crew centre, with a desk that never closes, a shuttle every half hour and a block desk that confirms your crew's rooms within two hours."
  - The notice card (T2) sits on the photo at the top, away from the h1 (y 188–~372, x 752–1112).
- **booking-bar, how** (`kl-bookbar`):
  - Box: **x 120–1320 (1200 px), y 800–888 (88 px)**. It overlaps the hero foot by 36 px and sits on the white page below. White `#FFFFFF`, 1 px `#D8D8D8` border, radius 0, no shadow.
  - **Four fact cells** separated by the T1 hairline pipes (1 px × 40 px `#D8D8D8`). Each cell has a label in Newsreader 500 .6875rem caps `#6B707B` over a value in Fraunces 400 1.25rem `#2B2F38`:
    1. "BLOCK DESK" / "07:00–22:00, answer in 2 h"
    2. "CREW STANDARD" / "€96 per night"
    3. "SHUTTLE" / "Every 30 min"
    4. "ROOMS" / "96 · quiet floors"
  - Then a **navy cell 240 px wide `#055F8C`** flush right inside the bar: "Request a layover block →" (Fraunces 400 1.125rem white), linking to /book-a-block/. This is the T1 reserve cell again, and the bar's only action.
  - **No inputs, no selects, no date pickers.** It is links and text only (no form on the first screen).
- Saturated share: the navy cell 188×80 + navy bar cell 240×88 + the yellow dot + warm lamp pixels in P01 ≈ **6–9 %** (cap 15 % via `check-first-screen.py --max 15`; target ≤ 10 %). Slate `#3E4656` has HSV S 0.28 and does not count.
- No table, no form, no search, no giant centred text in the first screen.
- **Mobile 390 × 844**:
  - Header 64 px.
  - The slate panel is in flow: padding 32px 20px 72px, holding the eyebrow, then the h1 **2.75rem / 1.1** (3 lines), then the lede at 1rem.
  - The photo follows in flow: 390 × 300, `margin-top: -56px`, z-index below the h1.
    - Its seam becomes a **top diagonal**: `::before` slate triangle 390 × 56, `linear-gradient(to bottom left, #3E4656 50%, transparent calc(50% + 1px))`.
    - The h1's **last line runs over the seam**, the mobile split-over-seam. Everything is normal flow with a negative margin; the h1 has a text-shadow `0 1px 12px rgba(0,0,0,.35)`.
  - The notice card is in flow under the photo (margin-top −40 px).
  - The booking bar is in flow under the card: a 2×2 grid of the 4 fact cells (1 px `#D8D8D8` lines), then the navy button full width, 56 px.
  - **No vertical text; no absolutely positioned labels over text.**

### Block order (header → seam hero → night desk lede → crews rows → how a block is booked → ready in the room slider → shuttle parallax band → crew rates → night-desk stories → roster notes → close)
| § | Block | Purpose | Layout & images | Copy |
|---|---|---|---|---|
| 0 | Header (T1) | two-tier, reserve cell, pipe menu | — | menu labels |
| 1 | Hero (KV) | diagonal split + seam headline + notice card + booking bar | P01/P02/P03 fade stack, parallax | h1 5 words, lede 32, card 20, bar 16 |
| 2 | "Between sectors" | the reason the hotel exists | White. Container 960. **Left 668 px copy column** (RT(c)): h2 + 3 paragraphs. **Right** 252 px column: P04 4:5 (252×315), top aligned at the h2, with a 1-line caption under it (.8125rem `#6B707B`) "Key wallets, laid out by name and pickup time." | **3 paragraphs × 50–60 words**: the 03:00 arrival; rooms held by roster, not by luck; the quiet floors and the desk |
| 3 | "Crews we take" | the 4 kinds of crew | `#F2F2F2` band. Container 960. **4 hairline rows** (1 px `#D8D8D8` top/bottom). Row = photo 3:2 **240×160** left (radius 0) · middle: h3 Fraunces 1.5625rem + 2-line description · right column 200 px, right-aligned: "Typical stay" label + value ("24–72 h · 12–18 rooms"). `sp-stagger` on the list, `sp-reveal--up` per row. Link row under the list: "All crew types →" /crews/ | P05, P06, P07, P08 | 4 × 30 words |
| 4 | "How a layover block is booked" | booking-led core | White. 2 columns in 1200: **left P09 4:5 (480×600)**, `sp-reveal--up`; **right**: h2 + 4 **prose rows**. Each row has a small Fraunces 300 2.5rem `#055F8C` numeral (01–04) on the left, a bold lead sentence and 2 more sentences, separated by 1 px `#D8D8D8` rules. Then 2 buttons: navy filled "Request a block" (/book-a-block/) + text link "Read the block terms" (/crew-rates/#terms). Not a grid, no connector lines, no vertical timeline. | P09 | 4 × 35 words |
| 5 | "Ready in the room" (T3) | what's ready when they open the door | White. Container 960. **Left: T3 room slider 3:2 at 560×373** (P10, P11, **P12 last = static**), dots under it. **Right (360 px)**: h2 + the 8 ready-items as a 1 px-ruled list, each item a 20 px line SVG icon + text, Newsreader 1rem. Under it: "See the rooms →" /rooms/ | P10, P11, P12 | 8 items + 40-word intro |
| 6 | Shuttle band (parallax) | breathing room; the shuttle | **Full-bleed** Group `kl-band sp-parallax` 1440×560 (≈ 2.57:1; mobile 390×300), `--sp-par: 10%` (mobile 6%), P13 as `figure > img`. A **T2 notice card** sits at top 48 / left 48 as a sibling outside the moving layer: "CREW SHUTTLE" / "Every 30 minutes, 04:00–01:00" / "Six minutes to the crew centre." No other text on the photo. | P13 | 20 words |
| 7 | "Crew rates" | price list (§0, 6 items) | White. Container 960, **full container width** table: 2 columns (item / price), 1 px `#D8D8D8` rows, head row `#F2F2F2`. Price column `white-space: nowrap; text-align: right; width: 10rem`, Newsreader 500 tabular-nums. Under it, 3 notes as a pipe-separated line: "Breakfast included \| Free cancellation until 18:00 the day before \| Diversions: no cancellation fee". Then "Full rates and block terms →" /crew-rates/. No reveal on the table. | — | 6 rows + 25 words |
| 8 | "From the night desk" | 3 stories | `#F2F2F2` band. 3 cards in 960 (gap 30 px, RT(c)). White card, **radius 20 px** (RT(d) large cards), no border, no shadow. Photo 3:2 on top (radius 20 20 0 0), then date + category label, h3 Fraunces 1.375rem, 25-word excerpt, "Read →". `sp-stagger` + `sp-reveal--up`. | P14, P15, P16 | 3 × 25 words |
| 9 | "Roster notes" | newsletter (§10) | `#EDF4F7` tint band. 2 columns in 960: left h2 + 30 words ("One short letter a month: shuttle times, kitchen hours, quiet-floor works"); right the newsletter slot (light tokens). No reveal. | — | 30 words |
| 10 | Close "Request a layover block" | the single way to book | Slate `#3E4656` band, white text, 960. **Left**: h2 Fraunces 300 2.75rem + 2 lines. **Right**: 3 ruled fact lines (1 px rgba(255,255,255,.25)): "Block desk 07:00–22:00 · answer in 2 h", "`blocks@kumori-layover.example`", "14 Apron Way, Northfield". Then the **navy cell button** 240×64 `#055F8C` "Request a block →". | — | 30 words |
| 11 | Footer | address, hours, menu repeat (pipe row), contact, link to Roster Notes (no second form) | `#2C323E`, text `#C9CDD5`, 1 px navy rule on top, PAGETOP-style "↑ Top" small link at the bottom right (text in markup) | — |
Home photos: **P01–P16**. **13 positions are visible in `?sp-static`** (P01, P04–P09, P12–P16); P02, P03, P10 and P11 are additional cross-fade slides. That is ≥ 8 ✔ and no repeats on the page.
Word count: lede 32 + §2 165 + §3 120 + §4 140 + §5 80 + §6 20 + §7 25 + §8 75 + §9 30 + §10 30 ≈ **720 words** (≥ 250 ✔). §2 alone has 3 narrative paragraphs of ≥ 50 words ✔.

### Comparison with the most recent themes (must not match)
| Theme | Home order |
|---|---|
| Taira Clinic | front-hero → problem → symptoms → method → case → notes → news → close |
| Hakuji Laboratory | front-hero → band → account → upload → cases → fees → team → shade → notices → visit |
| Makido Shutters | front-hero → lead → before → doors → pin → work → list → prices → site → crew → close |
| Sazanami Hotel | hero → stay → rooms → breakfast → around → journal → band → letter → booking |
| Hako Capsule (recent hospitality) | framed header + slab → full-bleed stage + speech card → narrow narrative → 5-cell bay wall → comparison table → parallax band → notched numerals → rules row → story rows → letter → book band |
| **Kumori Layover** | **two-tier header + reserve cell → diagonal-split hero, seam headline, notice card, booking bar → 668 copy column + 4:5 photo → 4 hairline crew rows → 4:5 photo + 4 prose booking rows → 3:2 cross-fade room slider + ruled checklist → full-bleed parallax band with notice card → 2-col rate list → r20 story cards → tint newsletter → slate close** |

Why it differs:
- Sazanami is the other hotel. It goes rooms → breakfast → around and books only at the end. Ours is **booking-led**: the booking bar is in the hero and the block procedure is §4, before the rooms.
- No recent home uses a diagonal seam hero with a docked booking bar.
- Hako (the most recent hospitality theme) has a full-bleed photo with no text on it, a cell wall and a comparison table. We have no wall and no comparison table, and our text sits on the seam.
- Our signatures (two-tier header with a solid reserve cell, docked r15 notice card, 1 s cross-fade) passed ref-check against used-refs.

---

## 4. Inner pages (11 pages + Journal + 1 post)
Every page has:
- The T1 header.
- A **page head**: slate band 360 px with a diagonal split. The h1 on the slate side crosses the seam, and the photo sits on the right 50 % with the same `::before` seam (180 px slant). `sp-parallax` 8 % / 6 % on the photo.
- The footer.
Inner h1 is Fraunces 300 **4.25rem** → 2.5rem. Mobile page head: slate block + photo 390×220 with a top-diagonal seam, as on the home hero.
| Page (slug) | Core content | Images | Signatures |
|---|---|---|---|
| About (`about`) | 2011 story; Ines's founding note (3 paragraphs); why "kumori" (overcast: the light at most landings); the building over a day, as **T3 slider** 03:00 / 11:00 / 19:00; daily routine of the desk (the "day" text for brand.md) | head P17; slider P02, P15, P13 | T3 |
| Crews (`crews`) | the 4 crew types, each a section: who, typical stay, rooms, what we prepare differently (e.g. engineering: boot rack, early breakfast 03:30) | head P05; rows P06, P07, P08 | T1 pipe index (4 anchors) |
| Rooms (`rooms`) | Crew Standard 72 / Captain 16 / Rest-day 8. Each: **T3 slider** (3 slides), size, bed, desk, price (from §0), "ready" list | head P11; sliders: Standard P10, P12, P01 · Captain P09, P04, P16 · Rest-day P18, P03, P15 | T2 compact "Captain rooms: 16, ask in the block", T3 ×3, T1 pipe index |
| Book a Block (`book-a-block`, **booking**) | the 4 steps (prose rows as on home §4, longer), what to send (roster, crew count, pickup times), changes and names until arrival, **contact form slot** (§10), mailto fallback to blocks@ | head P09 | T2 compact "Block desk answers within 2 hours", T1 navy cell buttons |
| Crew Rates (`crew-rates`) | full 6-item rate table (§0), inclusions, block terms (`#terms`): block = 6+ rooms, free cancellation until 18:00 day before, diversions no fee, invoicing monthly to the airline | head P12 | T2 compact "Diversions: no cancellation fee", T1 pipe index |
| Facilities (`facilities`) | shuttle (`#shuttle`, 04:00–01:00 every 30 min), crew breakfast 03:30–11:00, late kitchen 21:00–02:00, laundry and uniform care, quiet floors, small gym; **T3 slider** shuttle / breakfast / late kitchen | head P13; slider P14, P15, P16 | T3, T1 pipe index |
| Getting Here (`getting-here`) | address, shuttle stop at the crew centre, 2.4 km by road, taxi rank, a simple 1 px slate SVG line map (our own drawing); **T3 slider** shuttle stop / canopy / desk | head P17; slider P13, P02, P01 | T2 compact "Shuttle every 30 min, 04:00–01:00", T3 |
| Night Desk (`night-desk`, people) | 7 people (§0) as **hairline rows** (not a team grid): name, role, 30-word note; Tomas's row with P01 crop 3:2 240 px, Mei Lin with P11, Rafael with P15 | head P02 | T2 compact "Desk open 24 hours" |
| FAQ (`faq`) | 10 Q&As as ruled `details` rows (1 px `#D8D8D8`), + / − SVG | none | T1 pipe index (Booking · Rooms · Shuttle · Billing) |
| Contact (`contact`) | general enquiries, desk phone placeholder, desk@ address, hours, **contact form slot** (§10) | head P04 (2:1 crop) | T1 |
| Roster Notes (`newsletter`) | standalone subscribe page (§10); what's in each letter; archive link to Journal | none (slate panel) | T1 |
| Journal (`journal`, role posts, empty content) | posts as r20 cards, 3 across | featured images | r20 cards |
| Post "The 02:40 diversion" | category "Night desk", tags "diversion", "crew-standard" | featured P14 | — |
All slider frames and page heads above are unique within each page (Rooms: head P11 + 9 slider frames P10, P12, P01, P09, P04, P16, P18, P03, P15).

Signature coverage on inner pages:
- T1 pipe index: Crews, Rooms, Crew Rates, Facilities, FAQ (5).
- T2 compact card: Rooms, Book a Block, Crew Rates, Getting Here, Night Desk (5).
- T3 slider: About, Rooms, Facilities, Getting Here (4) ✔.
Demo `screens`: news → journal, newsletter → newsletter, contact → contact, article → the post, category / tag → the post's.

---

## 5. Colour and type

### Colour (RT(a) codes used as is; slate from the row, reason below)
| Token (theme.json slug) | Hex | Share (page / first screen) | Source |
|---|---|---|---|
| `base` white | #FFFFFF | ≈ 55 % / ≈ 14 % | RT(a) (page ground) |
| `pale` | #F2F2F2 | ≈ 12 % bands | RT(a) #f2f2f2 |
| `hairline` | #D8D8D8 | all rules, table lines | RT(a) #d8d8d8 |
| `tint` | #EDF4F7 | ≈ 4 % (newsletter band) | RT(a) #edf4f7 |
| `text` | #4C4948 | body text | RT(a) #4c4948 |
| `ink` | #2B2F38 | headings on white | stage-a (deep ink, kept dark next to #4C4948) |
| `navy` | #055F8C | ≈ 5 % / ≈ 3 %: reserve cell, bar button, links, rules under the header, numerals | RT(a) #055f8c |
| `navy-hover` | #006595 | hover | RT(a) #006595 |
| `slate` | #3E4656 | ≈ 15 % / ≈ 40 %: hero panel, page heads, close band | row hex ("indigo iron") |
| `slate-deep` | #2C323E | footer, scrim | slate −8 % L |
| `muted` | #6B707B | labels, captions, bar labels (4.9:1 on white) | derived from text/slate |
| `signal` | #F1C71D | < 0.5 %: notice-card dot only | RT(a) #f1c71d (rare yellow) |

- **Why slate instead of reference blue for the big panel**: the plan's diagonal split forces a ~40 % colour panel into the first screen. With Tokyu Stay's #055F8C (HSV S 0.96) that would make the first screen ~45 % saturated, over the 15 % cap. So the reference blue keeps exactly its reference **role and share (≈ 5 %: reserve cell, links, rule)**, and the panel takes the row's slate #3E4656 (S 0.28, not counted). That suits a hotel at night. Every other code is Tokyu Stay's.
- **First-screen saturated share: target ≤ 10 %, hard cap 15 %.**
- Not beige, not cream. White text on slate is 9.5:1; white on navy is 6.9:1.

### Type (font_direction **serif**)
Fonts load only through theme.json `fontFamilies` + `fontFace` (woff2 in `assets/fonts/`, OFL, listed in theme-meta `fonts[].files` with `licenseFile`, family names in readme.txt), so the editor and the front end match. style.css uses `:lang(`, so copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once` it in functions.php.
- `fraunces`: Fraunces 300, 400 (Latin, Latin-ext; `opsz` axis if variable; otherwise static 72pt-optical files). Used for display, headings, numerals and cell labels. RT(b) serif headings (Noto Serif JP) → Latin serif.
- `newsreader`: Newsreader 400, 500 (Latin, Latin-ext). Used for body, nav, labels, table, buttons and forms. RT(b) uses a UD sans for UI; the row asks for serif, so the UI uses Newsreader too.
- `noto-serif-tc`: Noto Serif TC 400, 600, as a zh-TW subset of every zh-TW demo string (Hokuto / Hada substitute subsetting method; the broken subset script is not used).
- `noto-serif-jp`: Noto Serif JP 400, 600, ja subset, same method.

Stacks:
- Latin display `Fraunces, "Iowan Old Style", Georgia, serif`. Latin body `Newsreader, "Iowan Old Style", Georgia, serif`.
- `:root:lang(zh-TW)`:
  - display `Fraunces, "Noto Serif TC", "Songti TC", "PMingLiU", serif`
  - body `Newsreader, "Songti TC", "PMingLiU", "MingLiU", serif` (no bundled TC/JP in body, per the repo contract)
- `:root:lang(ja)`:
  - display `Fraunces, "Noto Serif JP", "Hiragino Mincho ProN", "Yu Mincho", YuMincho, serif`
  - body `Newsreader, "Hiragino Mincho ProN", "Yu Mincho", YuMincho, serif`
- CJK headings use weight 400–600, never 300.
  - Sizes are ×0.75 of the Latin sizes; the h1 stays ≥ 3.25rem.
  - Body line-height **1.85**, ls .04em.
  - No caps tracking > .06em on CJK labels.
- fr / de: `hyphens: auto` on body, h2 and h3 (h1 `manual`).

| Role | Font / weight | Desktop → mobile | Line-height | Tracking | Source |
|---|---|---|---|---|---|
| hero h1 | Fraunces 300 | **4.5rem (72 px)** → 2.75rem | 1.08 | −.01em | largest ≥ 4.25rem (row) |
| inner h1 | Fraunces 300 | **4.25rem** → 2.5rem | 1.1 | −.01em | |
| h2 section | Fraunces 400 | **2.1875rem (35 px)** → 1.75rem | 1.3 | .01em | RT(b) 3.5rem on a 10 px root = 35 px |
| h2 close band | Fraunces 300 | 2.75rem → 2rem | 1.2 | 0 | |
| h3 | Fraunces 400 | **1.5625rem (25 px)** → 1.3125rem | 1.4 | 0 | RT(b) 2.5rem@10 px |
| numeral (steps) | Fraunces 300 tabular | 2.5rem → 2rem | 1 | 0 | |
| notice title | Fraunces 400 | 1.5rem → 1.3125rem | 1.3 | 0 | RT(b) 2.5rem-ish |
| nav (pipe row) | Newsreader 400 | **1.0625rem (17 px)** | 1 | .02em | RT(b) nav 1.6–1.7rem@10 px |
| utility row | Newsreader 500 | .9375rem | 1 | .02em | RT(b) |
| body | Newsreader 400 | **1.0625rem (17 px)** → 1rem | **1.8** | .005em | RT(b) UI size; lh est. from screenshot |
| label / eyebrow | Newsreader 500 caps | .6875–.75rem | 1 | .16–.2em | |
| table cell | Newsreader 400 | 1rem | 1.6 | 0 | |
| price | Newsreader 500 tabular-nums | 1.125rem | 1.4 | 0 | |
| button | Newsreader 500 | 1rem (no caps) | 1 | .02em | |
theme.json fontSizes:
- `small` .875rem
- `medium` 1.0625rem
- `large` 1.5625rem
- `x-large` clamp(1.75rem, 1.2rem + 1.6vw, 2.1875rem)
- `xx-large` clamp(2.5rem, 1.2rem + 3.6vw, **4.25rem**)
- `huge` clamp(2.75rem, 1.1rem + 4.4vw, **4.5rem**)

Spacing (RT(c)):
- Content container **960 px**; copy column **668 px**.
- Wide container 1200 px (hero bar, §4).
- Block padding **100 px** desktop / 50 px mobile (top and bottom).
- Gaps **30 px** (cards) / 20 px (lists).
Radius (RT(d)):
- **15 px** notice cards.
- **20 px** story / journal cards.
- **0** everywhere else: buttons, cells, images, table.
Rules: 1 px `#D8D8D8`; the header rule is 1 px `#055F8C`.

---

## 6. Photos (18, Grok, one at a time; read every one; redo any with text, logos, airline liveries, signage, readable screens, bad hands/faces)
**IMAGERY = photo** (stage-a): our own real-photography STYLE in the plan's low-key direction. Tokyu Stay's factual, eye-level framing is kept; the bright daylight becomes dim night light.

**STYLE** (one string for the whole theme, `IMAGE_STYLE`):
`Low-key documentary photograph, dim night interior lit by a few warm desk lamps and cool slate-blue ambient light, deep slate and charcoal shadows, matte grey and white surfaces, light oak and brushed steel, desaturated cool palette with small pools of warm light, natural skin tones, modern airport-area crew hotel, factual eye-level framing, 35mm lens, calm candid moment, uncluttered, international diverse people in plain dark uniforms without insignia, no airline logos, no liveries, no wings badges, no Japanese elements, no text, no letters, no numbers, no signage, no readable screens, photorealistic, subtle film grain`

| # | Subject / composition | Ratio / size | Used on (page § block) |
|---|---|---|---|
| P01 ★ | Night manager (40s, dark suit, no badge) passes a slim grey **key wallet** across a dim oak desk to a crew member whose hand reaches in from the right; one warm desk lamp; behind, out of focus in the lobby, a **crew trolley** (cabin bag on wheels) waits beside a pillar. Subjects right of centre, left third dark wall | 3:2, 2000×1333 | Home §1 hero (static slide, parallax); Getting Here slider; Night Desk row crop; Rooms Standard slider |
| P02 ★ | Lobby at 03:00: four crew members in dark uniforms walking in with trolleys through glass doors, cool light, floor reflections | 3:2, 2000×1333 | Home §1 hero slide 2; About slider; Getting Here slider; Night Desk head |
| P03 ★ | Ready crew room: bed made with white linen, blackout curtains fully drawn, one bedside lamp on, valet stand by the wall | 3:2, 2000×1333 | Home §1 hero slide 3; Rooms Rest-day slider |
| P04 ★ | Close: a tray of grey key wallets laid out in rows on a dark desk, each with a blank paper tag, one lamp | 4:5, 1000×1250 | Home §2; Rooms Captain slider; Contact head (2:1 crop) |
| P05 ★ | Long-haul crew of ~10 at the desk at night, trolleys in a line | 3:2, 1200×800 | Home §3 row 1; Crews head |
| P06 ★ | Two short-haul crew with roller bags waiting at a lift, steel doors, cool light | 3:2 | Home §3 row 2; Crews row |
| P07 ★ | One positioning pilot alone at a dark window with a flight bag, runway lights blurred far outside | 3:2 | Home §3 row 3; Crews row |
| P08 ★ | Two engineers in plain grey work jackets carrying a tool case through the lobby, early morning blue light | 3:2 | Home §3 row 4; Crews row |
| P09 ★ | Block desk coordinator at a desk with a phone and blank printed sheets, lamp, slate wall | 4:5, 1000×1250 | Home §4; Book a Block head (2:1 crop); Rooms Captain slider |
| P10 ★ | Blackout curtain edge and door with a seal strip, dim room, a thin line of corridor light at the door foot | 3:2, 1500×1000 | Home §5 slider 1; Rooms Standard slider |
| P11 ★ | Dark uniform jacket on a valet stand, a handheld steamer on the desk, lamp light | 3:2, 1500×1000 | Home §5 slider 2; Rooms head; Night Desk row (Mei Lin) |
| P12 ★ | Desk by the bed: 1.5 L water bottle, analogue alarm clock without numerals, folded note card (blank) | 3:2, 1500×1000 | Home §5 slider 3 (static); Rooms Standard slider; Crew Rates head |
| P13 ★ | Crew walking out under a canopy to a plain white shuttle van at dawn, blue hour, wet ground | 2.57:1, 2000×778 | Home §6 parallax band; Facilities head; About slider; Getting Here slider |
| P14 ★ | Lobby late at night filled with a diverted crew, trolleys clustered, desk lit, one staff member pointing toward the lifts | 3:2, 1200×800 | Home §8 card 1; Post featured; Facilities slider |
| P15 ★ | Crew breakfast at 04:30: engineers and a pilot at a long table, coffee, dark windows | 3:2 | Home §8 card 2; About slider; Rooms Rest-day slider; Facilities slider; Night Desk row (Rafael) |
| P16 ★ | Rest-day morning: a cabin crew member reading in an armchair by a window with soft grey daylight | 3:2 | Home §8 card 3; Facilities slider; Rooms Captain slider |
| P17 | Hotel exterior at dusk: low four-storey slate building, lit lobby, covered drop-off, no signs | 2:1, 2000×1000 | About head; Getting Here head |
| P18 | Rest-day room kitchenette: small hob, kettle, two mugs, daylight through sheer curtain | 3:2 | Rooms Rest-day slider |
★ = home (16). Total **18 unique**; 0 cut-outs; each ≤ 300 KB webp, ≤ 2000 px. No photo repeats within one page (check the Rooms assignment in §4).

---

## 7. Motion and scroll (sp-scroll; 3 effects from the stage-a candidates)
Copy `pipeline/assets/sp-scroll/` unchanged to `assets/`. The JS loads in head, not deferred; the CSS is also added as an editor style. Only `sp-*` classes; no scroll listeners, GSAP, AOS, Lenis or jQuery.
| Effect | sp-* | Where | Reference trigger / time / easing | Ours |
|---|---|---|---|---|
| Parallax | `sp-parallax` | §7.1 | Tokyu Stay: none (static slick hero); stage-a substitute for the slider's sense of motion | see 7.1 |
| Rise | `sp-reveal sp-reveal--up` | home §2 copy column + P04, §3 rows, §4 P09 + rows, §5 checklist, §8 cards; inner: rows, cards, sections | stage-a "(ours) section photos rise in", IO, 700 ms, 20 px, `cubic-bezier(.2,.7,.2,1)` | `--sp-dist: 20px; --sp-dur: .7s`; easing set on `.kl-site .sp-reveal { transition-timing-function: cubic-bezier(.2,.7,.2,1) }` |
| Stagger | `sp-stagger` (parent) | §3 crew list, §4 rows, §8 cards; inner crew/people rows, journal cards | stage-a "rows stagger", 80 ms | sp-scroll's built-in .12 s step (do not rewrite); visually it reads as the reference's quiet sequence |

- **Not** on: the hero (h1, notice card, booking bar), the header, the price table, forms, FAQ details, legal text, or the slider children (the slider wrapper may rise).
- Not used: sp-count, sp-marquee, zoom, wipe, mask.
- T3 cross-fade and the T1 sub-nav tuck are theme CSS. Both are off under reduced motion, `?sp-static` and in the editor. No-JS safe: nothing is hidden outside `html.sp-js` selectors.
- Hover transitions .3 s ease (RT(g) .3–.5 s) on links, the reserve cell, cards (cards: `transition-delay: 0s` override).

### 7.1 Parallax (required)
| Where | Structure | Background layer | Foreground | `--sp-par` desktop / mobile | Reference motion |
|---|---|---|---|---|---|
| **Hero** (primary) | `kl-hero__photo` (absolute, seam ::before) > `kl-hero__par sp-parallax` (inset 0, **no clip-path**) > `.sp-parallax__layer` > `kl-fade` stack (P02, P03, **P01**) | **P01** (static) / fade stack | none in the layer: h1, scrim, notice card and booking bar are siblings outside `.sp-parallax`, so the booking bar is not cut by `overflow: clip` | **8 % / 6 %** | Tokyu Stay's slow hero cross-fade: the photo "breathes" while the header tucks |
| **Shuttle band** (home §6) | Group `kl-band sp-parallax` with `figure > img` P13 | P13 | the T2 notice card is a sibling **outside** the moving figure | **10 % / 6 %** | same quiet drift |
| Inner page heads | photo half: `sp-parallax` wrapper inside the seam block, as on the hero | each page-head photo (§4) | none | 8 % / 6 % | same |
- Parallax is kept on mobile.
- Reduced motion, `?sp-static` and the editor: no movement.
- Acceptance: `check-parallax.mjs` on desktop + mobile (Δ ≥ 6 px, 0 under reduced motion; ≥ 3 reveals hidden before, final after; nothing transparent at the bottom).

---

## 8. Responsive rules (hard)
- **390 px first screen**:
  - No vertical text and no absolutely positioned labels over text.
  - Notice card and booking bar in normal flow.
  - Header 64 px with the compact 96×64 reserve cell.
  - No horizontal overflow.
- **Price / rate tables at ≥ 782 px**: full container width (`width: 100%`, `table-layout: fixed`, 960 px).
  - Price column `white-space: nowrap; text-align: right; width: 10rem`, never clipped (check at 800 and 1280).
  - `figure.wp-block-table { overflow: visible }` at ≥ 782.
- **< 782 px, every table stacks**:
  - Each row becomes a block: 1 px `#D8D8D8` bottom rule, padding 14px 0.
  - The item is on line 1 and the price on line 2, right-aligned and nowrap.
  - A visible `<span class="kl-cell-label">` in the markup gives the label; no CSS `content:`.
- Home §2, §4, §5 and §9 two-column layouts stack below 782 px, image first.
- §3 rows: the photo goes full width above the text, and "Typical stay" goes below.
- §8 cards: 3 → 1 column.
- Slider: full width 3:2, dots below.
- Booking bar: 2×2 + full-width button below 782; between 782 and 1199 it shrinks to the container width with values at 1.0625rem; the pipes stay.
- Diagonal hero below 1024: the slate panel is 100 % wide with text on top, and the photo is below with the top-diagonal seam (as in the mobile spec).
- Pipe row (T1): at 1024–1279 the padding drops to 10 px; below 1024 it moves into the Menu panel.
- One top menu only.

---

## 9. Similarity to the reference (target ≈ 80 %; numbers from reference-tokens.md)
| Dimension | Reference value (token) | Kumori Layover value |
|---|---|---|
| Ground / bands / rules | #FFFFFF, #F2F2F2, #D8D8D8 (RT(a)) | same |
| Text | #4C4948 (RT(a)) | #4C4948; headings #2B2F38 |
| Brand blue role & share | #055F8C / #006595, ≈ 5 % first screen (reserve cell, links, rule) (RT(a)) | #055F8C / #006595, ≈ 3–5 % (cell, bar button, links, rule) |
| Tint / rare accent | #EDF4F7; yellow #F1C71D rare (RT(a)) | #EDF4F7 newsletter band; #F1C71D dot < 0.5 % |
| Big colour field | none (≈ 90 % photo) | slate #3E4656 diagonal panel ≈ 40 % (row + plan composition; low-saturation) |
| First-screen saturation | < 8 % (RT(a)) | ≤ 10 % target, cap 15 % |
| Heading face | Noto Serif JP (RT(b)) | Fraunces (Latin serif) + Noto Serif TC / JP |
| Section sizes | 2 / 2.5 / 3 / 3.5rem on a 10 px root = 20–35 px (RT(b)) | h3 25 px, h2 35 px; h1 72 px (row: ≥ 4.25rem) |
| Nav | 16–17 px (RT(b)) | 17 px Newsreader |
| Container / copy column | 960 / 668 px (RT(c)) | 960 / 668 px |
| Block padding / gaps | 50–100 px / 20–30 px (RT(c)) | 100 / 50 px; 30 / 20 px |
| Radius | 15 notice, 20 large cards, 0 else (RT(d)) | 15 notice, 20 story cards, 0 else |
| Rules / shadow | 1 px #D8D8D8; shadow only on notice card (RT(d)) | same; shadow only on notice cards |
| Header | two-tier 80 + 58, pipe sub-nav, solid blue cell 172×80 top-right, 1 px blue rule (RT(f)) | 80 + 58, pipes, solid #055F8C cell 188×80, 1 px #055F8C rule |
| Notice card | ≈ 360×300, r15, docked top-left of the hero photo ≈ 48 px in (RT(e)) | 360 × ≈184, r15, 48 px in from the photo top and the seam |
| Hero photo | full-bleed 16:10, bright room (RT(e)) | diagonal-split, ≈ 59 % width, low-key night desk (plan) |
| Slider | fade 1000 ms autoplay; room sliders 3:2 (RT(e), RT(g)) | 1 s fade autoplay, hold 7 s / 5 s; 3:2 with dots |
| Hover | .3–.5 s (RT(g)) | .3 s ease |
| Sub-nav on scroll | hides on scroll down (JS) (RT(g)) | collapses via CSS scroll-driven animation (no listener) |
| Scroll reveal | none (RT(g)) | rise 20 px .7 s + stagger (stage-a choice), parallax 8–10 % |
| Page-top | PAGETOP caret bottom-right (RT(f)) | "↑ Top" link in footer, bottom-right |
| Chat button | round, fixed | not used (no fake chat) |

---

## 10. Forms (form contract v1: `steps/form-contract-v1` exists)
Read `pipeline/assets/forms/README.md`.
- Copy `shippress-forms.php` unchanged to `inc/`, and the CSS + editor JS unchanged to `assets/`; `require` it in functions.php.
- Patterns stay literal block markup with a small PHP island for `shippress_form_slot`.
- **No form on the home first screen** (the booking bar is links only). **No `sp-reveal` on any form or its wrapper.**

- **Book a Block (`book-a-block`, booking page)**:
  - Section "Send a block request": a 668 px column on white, `shippress_form_slot( kind: contact, fallback: … )`.
  - Fallback: buffered literal mailto button "**Email the block desk**" (`wp-element-button`, `mailto:blocks@kumori-layover.example?subject=<forms_block_subject>`) plus the sentence: "Opens your email app. Send the dates, the number of rooms and crew, and the pickup times." Never link it to /book-a-block/ or /contact/.
  - Recommended CF7 fields (readme only; the theme does not create them), all with visible labels:
    - airline / operator*
    - contact name*
    - email*
    - phone
    - arrival date*
    - nights (1–14)*
    - rooms (1–40)*
    - room type (select: Crew Standard / Captain / Rest-day / Day room)*
    - pickup times (textarea)
    - notes (textarea)
    - consent checkbox* ("Kumori Layover Hotel may contact me about this request")
    - submit "Send block request"
- **Contact (`contact`)**: same slot, kind contact. Fallback button "**Email the desk**" → `mailto:desk@kumori-layover.example?subject=<forms_contact_subject>`. Fields: name*, email*, subject, message*, consent*.
- **Roster Notes (`newsletter`)**:
  - A standalone page whose form panel sits on **slate** #3E4656: radius 0, padding 64 px, text #FFFFFF.
  - Slot: `shippress_form_slot( kind: newsletter, email: desk@kumori-layover.example, label: forms_email, submit: forms_subscribe, notice: forms_mail_notice, subject: forms_mail_subject )`.
  - Fields: email* (required `type=email`), submit, plus the notice.
- **Home §9**: the same newsletter slot on the **tint** #EDF4F7 band (light). Footer: link only.
- Plugin order (shared helper):
  - Newsletter: MailPoet → MC4WP. CF7 / WPForms only with an explicit dedicated newsletter id.
  - Contact: CF7 → WPForms.
  - Without plugins: the required email field + submit (native mailto POST) + the visible notice. Never claim success.
- **Tokens** (style.css → theme.json presets):
  - **Light** (white / tint / pale):
    - `--sp-form-accent: var(--wp--preset--color--navy)` #055F8C; `--sp-form-on-accent: var(--wp--preset--color--base)` #FFFFFF.
    - `--sp-form-radius: 0` (RT(d)).
    - `--sp-form-focus: #055F8C` (2 px outline, offset 2 px).
    - `--sp-form-surface: #FFFFFF`; `--sp-form-text: #2B2F38`.
    - Inputs: 1 px #D8D8D8 border (hover #6B707B), 48 px high, Newsreader 400 1rem.
    - Labels: Newsreader 500 .8125rem #4C4948.
    - Submit: filled navy, Newsreader 500 1rem, 48 px, hover #006595.
    - Error: text + border #B3261E, message below the field. Success: panel #E8F2EC with text #24573A.
  - **Dark** (`.kl-dark`: Roster Notes panel, slate close band, footer):
    - surface #2C323E; text #FFFFFF.
    - accent #FFFFFF; on-accent #3E4656.
    - focus #F1C71D (2 px), the one place yellow is used larger.
    - borders rgba(255,255,255,.45); labels #D8DCE3.
    - error #F4B4AE; success #B6DCC4.
  - States styled: input, textarea, select, checkbox/radio (`accent-color`), label, submit, focus-visible, disabled, error, success.
  - Scoped to the CF7, WPForms, MailPoet and MC4WP classes (+ Jetpack / `.wp-block-form`) and `.sp-newsletter-fallback`. No global input selectors.
- **i18n semantic keys** in `inc/i18n/en.php` (extract with `L10N_SEMANTIC=1`; five locales en / zh-TW / ja / fr / de, written as local rewrites):
  | Key | English text |
  |---|---|
  | `forms_email` | "Email address" |
  | `forms_subscribe` | "Send me Roster Notes" |
  | `forms_mail_notice` | "This opens your email app. Send the message to subscribe; you are not subscribed yet." |
  | `forms_mail_subject` | "Subscribe to Roster Notes" |
  | `forms_contact_subject` | "Desk enquiry" |
  | `forms_block_subject` | "Layover block request" |
  | `contact_email` | "Email the desk" |
  | `block_email` | "Email the block desk" |
  | `forms_contact_note` | (fallback sentence) |
  | `forms_block_note` | (fallback sentence) |
  - Verify the rendered label, button, notice and subject in all five locales.
- Validation:
  - `form-runtime-check.php` in five locales without plugins, and `repo-gates.sh forms`.
  - A real CF7 check at 390 px + desktop on light (Book a Block, Contact, home §9) and dark (Roster Notes) grounds. Never submit.

---

## 11. Home acceptance checklist (stage 1, en, `?sp-static` for shots)
- [ ] **Header**:
  - Two tiers, 80 + 58 px; the 1 px #055F8C rule under them.
  - Solid #055F8C "Book a block" cell 188×80, flush to the top and right edges.
  - Pipe hairlines between every menu item; exactly one menu.
  - Second row tucks on scroll in motion mode; visible in sp-static.
- [ ] **Hero**:
  - Slate panel left; P01 on the right ≈ 59 %; diagonal seam from x 703 (top) to 470 (bottom); no clip-path on observed elements.
  - Not full-bleed overlay; `sp-parallax` 8 % (6 % mobile).
  - Fade stack with P01 static on top.
- [ ] **h1**: Fraunces 300 4.5rem; both lines cross the seam (≥ 200 px on the photo); legible over the scrim. The lede sits on slate.
- [ ] **Notice card**:
  - Radius 15, shadow, yellow dot, 360 px wide.
  - On the photo 48 px from its top and 48 px right of the seam; does not straddle the seam.
- [ ] **Booking bar**:
  - 1200×88, white, 1 px #D8D8D8; 4 fact cells with pipes; navy 240 px cell "Request a layover block →".
  - No inputs; visible within 900 px.
- [ ] **First screen**: saturation ≤ 10 % (`check-first-screen.py --max 15` passes); no table, form or search.
- [ ] **§2**: 668 px column with 3 paragraphs of ≥ 50 words each + P04 4:5. Home ≥ 250 words (≈ 720).
- [ ] **§3**: 4 hairline rows on #F2F2F2, 240×160 photos, "Typical stay" right column; stagger.
- [ ] **§4**: P09 4:5 + 4 prose rows with navy numerals. No grid, no timeline.
- [ ] **§5**: 3:2 slider 560×373 with a 1 s fade, dots under it, static = P12; 8-item ruled checklist with icons.
- [ ] **§6**: full-bleed P13 band with parallax 10 %, notice card outside the moving layer. `check-parallax.mjs` passes desktop + mobile.
- [ ] **§7**: rate table full width at 800 and 1280; price column nowrap, right-aligned, not clipped; stacks at 390. Prices exactly as §0.
- [ ] **§8**: 3 white r20 cards on #F2F2F2. **§9**: newsletter slot (email + submit + notice) on #EDF4F7, no reveal. **§10**: slate close with the navy cell button.
- [ ] **Images**: 13 visible home images (≥ 8), no repeats on the page, none with text, logos or liveries; 0 cut-outs.
- [ ] **390 px**: no overflow; no vertical or absolute labels over text; notice card and booking bar in flow; header 64 px with the compact cell.
- [ ] **Fonts**: theme.json fontFace (Fraunces, Newsreader, Noto Serif TC / JP subsets); editor = front end; `inc/editor-lang.php` present.
- [ ] **Reveal**: no reveal in the hero or on the table or forms; reduced motion and no-JS show everything.
- [ ] `auto-gates.mjs … en … 1 1` gives pass=true.
