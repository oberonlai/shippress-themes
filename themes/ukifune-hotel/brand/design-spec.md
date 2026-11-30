# Ukifune Hotel: design spec (stage 1 spec, binding for implementation)

Row b43-1 · type **business** (hospitality wording; WooCommerce-compatible but not needed) · archetype editorial-magazine · nav **centered** · hero **full-bleed / below-photo / timeline** · page_structure **day-schedule** · font_direction **serif** (Fraunces / Source Serif 4 + Noto Serif TC / JP) · **Imagery: photo** (stage-a `IMAGERY: photo`; real low-key documentary photographs, our own STYLE string in §6).
Main reference: **CLASKA** (https://www.claska.com/). No secondary reference. Tokens: `brand/reference-tokens.md`, cited below as RT(a)…RT(g). Screens: `brand/ref/claska-first.png`, `scroll-claska-a.png`, `scroll-claska-b.png`, `scroll-claska-c.png`, `scroll-claska-hover.png`.

How the implementer should picture it: the site should look like **CLASKA's white, black-ruled, quiet catalogue of rooms turned into a hotel of three moored boats at dawn**. Keep these CLASKA features:
- the centred wordmark over a **3 px black rule**, spaced caps nav and a **1 px rule**;
- the one-line news strip with its small grey chip and vertical double chevron;
- the **3-across 5:4 grid of photographs with white caps names printed straight on them**, with one tile a 2×2 mosaic and one flat pale tile;
- the slow fade-in of the page and the slow 1 s hover dim;
- headings that rise out of a pale cover.

The first screen follows the plan: one full-bleed dawn photograph, the title **below** it, and a night-to-morning timeline at the foot. All photographs, copy, the wordmark and the sticker text are our own. Nothing is taken from CLASKA: no images, text, logos, brand names or illustrations.

---

## 0. Fixed brand facts (identical on every page and in every locale; brand.md is written from this list)

- **Name**: Ukifune Hotel. "Ukifune" means "a floating boat". Explain it once, in English, on About.
  - Wordmark: our own SVG mark, a single hull line over a waterline (48×20, 1.5 px ink strokes), then "UKIFUNE" in Fraunces 400 caps, ls .32em, then the sub-line "HOTEL · MOORED AT WEST QUAY" in Source Serif 4 600 .625rem caps, ls .24em.
  - The wordmark stays Latin in every locale.
- **Founded 2016**, when Maren Okafor bought the barge *Heron* and moored it at the quay.
- **Place**: Pontoon 4, West Quay, **Calder Reach**, on the River Aune. Fictional, internationally neutral town.
  - **12 minutes on foot** along the towpath from Calder Reach station.
  - Pay car park on Quay Street, 400 m away. No parking on the quay.
- **Boats (3) and cabins (6)**. The same names and numbers appear everywhere:
  1. ***Heron***: a 21 m steel barge with **3 double cabins**, the saloon and the galley.
  2. ***Reedling***: 14 m, **2 cabins**, twin or double. Cabin 2 takes one extra child's bed.
  3. ***Lantern***: 10 m, **1 cabin for two**. You get the whole boat, with its own foredeck and a wood stove.
  - Up to **12 guests** plus 2 children.
  - Every cabin has a stove or heater, wool blankets, a shower room and **its own kettle**.
- **Hours** (identical in the hero timeline, home §4, A Day Aboard, Rates, FAQ):
  | Time | What |
  |---|---|
  | **16:00–20:00** | Boarding (until 22:00 by arrangement) |
  | **19:00** | Galley supper in the Heron saloon (book by 12:00 the same day) |
  | **22:00–07:00** | Quiet hours: no engines, no music, deck lights low |
  | **06:00** | First light: a tea tray and bread at your hatch, and the kettle in your cabin |
  | **07:30–09:30** | Breakfast on deck (in the saloon when it rains) |
  | **11:00** | Leave the boat; bags kept in the harbour room until 17:00 |
  - **Harbour room** (the pontoon office): **08:00–21:00**. Emails are answered the same day.
  - Closed **15–28 January** for hull maintenance.
- **Rates (6 items, EUR, per night, a cabin for two, breakfast on deck included)**. The same table appears on Home §6, Rates and Book, in every locale:
  | Item | Price |
  |---|---|
  | Heron cabin, double, shared saloon | €148 |
  | Reedling cabin, twin or double | €164 |
  | Lantern, the whole boat for two | €228 |
  | Extra bed for a child under 12 (Reedling cabin 2 only) | €32 |
  | Galley supper, three courses, per person | €38 |
  | Late leave until 14:00 | €28 |
  - Friday and Saturday nights: two nights minimum.
  - Free cancellation until **7 days** before arrival; after that, 50 % of the first night.
- **Booking flow (4 steps; prose rows on Book, never a step grid)**:
  1. Send your dates and cabin by the form or by email.
  2. The harbour room replies the same day and **holds the cabin for 48 hours**.
  3. Confirm with a **30 % deposit** by the payment link in that reply.
  4. On the day, board between 16:00 and 20:00. Priya meets you at the pontoon gate.
- **People (7, fictional)**:
  - **Maren Okafor**: founder and harbour keeper (since 2016). Appears in P17.
  - **Teodor Lind**: boatman; moorings, hulls, stoves.
  - **Priya Nair**: host; boarding and the harbour room. Appears in P10 and P18.
  - **Elias Brandt**: galley cook; suppers. Appears in P11.
  - **Yusuf Demir**: morning host; first-light trays and breakfast on deck. Appears in P14.
  - **Clara Ruiz**: housekeeping; linen and cabins.
  - **Anouk Visser**: bookings and *The River Letter*.
  - The guest in the hero photo (P01) is unnamed.
- **Stories (3 posts; all fictional)**:
  1. "**Forty centimetres overnight**": the river rose after rain. Teodor let the mooring lines out at 02:00 and nobody woke. Category "River notes"; tags "moorings", "quiet-hours". Featured P16.
  2. "**Supper for twelve in the Heron saloon**": one table and Elias's three courses. Category "Galley"; tag "supper". Featured P11.
  3. "**Winter on the pontoon**": stoves, blankets and the 06:00 tray in January. Category "On board"; tag "winter". Featured P07.
- **Recipients**:
  - `stay@ukifune-hotel.example`: bookings.
  - `hello@ukifune-hotel.example`: general enquiries and *The River Letter*.
- **Never**: awards, media mentions, ratings, "guaranteed", real boat makers, real towns or real brands.
- **Daily routine** (for brand.md's "day" section): the day aboard is the hours table above, read in order from boarding to leaving.

---

## 1. Signature techniques (three, obvious at a glance; do not soften)

### T1: Heavy-rule centred masthead + one-line strip (CLASKA header, https://www.claska.com/ top; RT(c), RT(d), RT(f); `ref/claska-first.png` y 0–288)
- **Reference**:
  - A **1000 px centred box**. The logo is centred at the top (65×94, y 30).
  - The "ONLINE SHOP" link sits at the top right in light + bold caps.
  - A **3 px solid black rule** runs at y ≈ 156, with **7 spaced caps nav items** below it (weight 500, ~.15em, item padding 30px 10px).
  - A **1 px black rule** at y 228.
  - Then a **one-line news strip** (y 228–287): grey italic date, a tiny chip on #EFEFEF, the headline, and a **vertical double chevron** at the far right.
  - A **1 px black rule** closes the strip.
  - Header 228 px + strip 59 px; no shadow, no colour.
- **Ours** (`uk-masthead`, every page, not sticky, white `#FFFFFF`):
  - **Box**: 1000 px centred (x 220–1220 at 1440). All rules span exactly this box, not the viewport.
  - **Wordmark row** (y 0–104):
    - The wordmark is centred: the mark at y 22, "UKIFUNE" Fraunces 400 **1.75rem**, ls .32em, ink, y 48–78, and the sub-line at y 86.
    - Left (x 220, vertically centred at y 56): the language switcher as short codes "EN · ZH · JA · FR · DE", Source Serif 4 600 .6875rem caps, ls .14em, `#666666`.
    - Right (x 1220, right-aligned): "**BOOK** A NIGHT →", where "BOOK" is 600 and "A NIGHT" is 400. Source Serif 4 .75rem caps, ls .16em, ink, linking to /book/. This is CLASKA's light + bold "ONLINE SHOP" pairing.
    - It is a single link, not a second menu.
  - **3 px ink rule** (`#0D0F11`) at y 104–107.
  - **Nav row** (y 107–163, 56 px): the **single top menu**, 7 items centred and evenly spread across the 1000 box, like CLASKA's 7:
    - ABOUT · THE BOATS · A DAY ABOARD · GALLEY · RATES · GETTING HERE · JOURNAL.
    - Style: Source Serif 4 600 **.8125rem caps, ls .16em**, ink, padding 20px 10px.
    - Hover: colour `#666666`, .3 s ease (RT(g) link colour).
    - Current page: a 1 px ink underline, offset 6 px.
  - **1 px ink rule** at y 163.
  - **Strip** (`uk-strip`, y 164–212, 48 px) holds three one-line items. Each item is, in order:
    1. A label in Source Serif 4 **italic** 400 .8125rem `#666666` (CLASKA's grey italic date; we use a word, not a date, so it never goes stale).
    2. A **chip**: Source Serif 4 600 .5625rem caps, ls .12em, ink on `#EFEFEF`, padding 3px 8px, radius 0.
    3. The text: Fraunces 500 .9375rem ink, one line, ellipsis.
  - The strip items:
    1. *Tonight* · QUIET HOURS · "Engines off and deck lights low from 22:00 to 07:00."
    2. *Every evening* · GALLEY · "Supper in the Heron saloon at 19:00; book by 12:00 the same day."
    3. *Winter* · ON BOARD · "Every cabin has a stove, wool blankets and its own kettle."
  - **Pager**: at the far right of the strip, a **vertical double chevron**: inline SVG 12×16, two 1.5 px ink carets, one up and one down, `aria-hidden`.
  - **Strip motion**: the items are stacked in one grid cell (`grid-area: 1/1`).
    - **Static, no-JS, reduced motion, `?sp-static` and the editor**: item 1 is visible; items 2 and 3 have `visibility: hidden`.
    - **Motion** (`@media (prefers-reduced-motion: no-preference)`, selector starting `html.sp-js:not(.sp-no-motion) .uk-strip__item`): a CSS keyframe cross-fade. Each item holds **5 s**, then fades over **800 ms ease-in-out**, on a 15 s cycle. These are CLASKA's slick timings, RT(g).
    - Opacity and visibility only, no translate, no JS timer. Not an `sp-reveal`.
  - **1 px ink rule** at y 212.
- **Do not dilute**:
  - The **3 px over 1 px ink rule pair** framing the nav must be pure ink and full box width, not grey hairlines.
  - The nav is spaced caps and centred.
  - The strip keeps the italic grey label + pale chip + one line + double chevron.
  - Everything is monochrome: no colour fill in the header.
- **Mobile (<782)**:
  - **Wordmark row**, 64 px:
    - The mark and "UKIFUNE" (1.25rem) are centred; the sub-line is hidden.
    - A "Menu" button sits at the right; core navigation overlay with the visible text label "Menu".
    - "BOOK →" sits at the left, .6875rem.
  - **Rules**: the 3 px rule spans 100 % minus 2×16 px.
  - **Nav row**: not shown. The same menu opens in the overlay, with the language switcher at the overlay foot.
  - **Strip**: 44 px; label + chip + one line with ellipsis; chevron kept; 1 px rule below.
  - Everything is in flow. No absolute labels.
- **Inner continuation**:
  - The masthead is on every page.
  - The **strip format** (italic grey label + #EFEFEF chip + one line, framed by 1 px ink rules, 1000 box) repeats directly under the page title on **6 inner pages**, each with its own static line (no cycling on inner pages):
    | Page | Strip line |
    |---|---|
    | The Boats | *Moored* · PONTOON 4 · "Heron, Reedling and Lantern, bow to stern on West Quay since 2016." |
    | A Day Aboard | *Tonight* · QUIET HOURS · "22:00–07:00." |
    | Galley | *Every evening* · SUPPER · "19:00, book by 12:00." |
    | Rates | *Per night* · FOR TWO · "Breakfast on deck included." |
    | Getting Here | *On foot* · TOWPATH · "12 minutes from Calder Reach station." |
    | Book a Night | *Harbour room* · 08:00–21:00 · "We reply the same day." |
  - The **3 px ink rule** is also the top rule of every table, the schedule rows, the journal list and the footer (RT(c) footer rule 3 px).

### T2: Label-on-photograph tile grid with a mosaic tile and a flat tile (CLASKA home grid; RT(c), RT(e), RT(f), RT(g); `ref/claska-first.png` y 318–828, `ref/scroll-claska-b.png`, `ref/scroll-claska-hover.png`)
- **Reference**:
  - A centred 960 px grid of **300×240 (5:4) photographs, 3 across, 30 px column and row gaps**, radius 0, no border.
  - Each tile wears its **name in centred caps printed straight on the photo** (white, or black on light photos), ~20 px, tracked .12em. There is **no scrim** and no tab.
  - **Tile 4 is a 2×2 mosaic** of four abutting photos with one label across the middle.
  - Two tiles are **flat: a label on a pale colour field**.
  - A **yellow Ø80 sticker rotated about −15°** overlaps tile 1's top-left.
  - Hover: `img { opacity: .76 }`, **1 s ease**.
- **Ours** (`uk-tiles`, home §3 "The boats"):
  - Container **960**, CSS grid `repeat(3, 300px)`, **gap 30px**. Tiles are **300×240**, `aspect-ratio: 5/4`, `object-fit: cover`, radius 0.
  - Each tile is a link. The label is centred on the photo:
    - Name: Fraunces 500 **1.25rem caps, ls .14em**, white `#FFFFFF`.
    - Small sub-line: Source Serif 4 600 .625rem caps, ls .16em, white 90 %.
    - `text-shadow: 0 1px 10px rgba(13,15,17,.45)` only. **No scrim, no box, no gradient.**
  - Order (row 1 → row 2):
    1. **HERON**: "3 CABINS · FROM €148". P02, → /the-boats/#heron.
    2. **REEDLING**: "2 CABINS · FROM €164". P03, → /the-boats/#reedling.
    3. **LANTERN**: "THE WHOLE BOAT · €228". P04, → /the-boats/#lantern.
    4. **ON THE RIVER**: the **2×2 mosaic**. P06, P07, P08, P09, four 150×120 cells abutting with no gap. The label spans the middle. → /journal/.
    5. **THE GALLEY**: "SUPPER AT 19:00". P05, → /galley/.
    6. **BOOK A NIGHT**: a **flat tile**, `#EFEFEF` field.
       - Name in **ink** (CLASKA's black label on a light tile).
       - Sub-line "FROM €148 · BREAKFAST ON DECK".
       - Under it, our wordmark's hull-line SVG at 64×26, centred, 24 px above the name. No photo.
       - → /book/.
  - **Sticker** (`uk-sticker`) on tile 1:
    - Shape: **Ø80** circle, `#C98B3E` (lamp amber), rotated **−15°**, positioned top 14 px / left 14 px inside the tile (CLASKA's position).
    - Text in markup: "Moored / since / 2016", Source Serif 4 600 .625rem, ink, centred, 3 lines.
    - It is the only amber shape on the page besides the hero timeline tick.
  - **Hover**: `.uk-tiles a img { transition: opacity 1s ease } a:hover img, a:focus-visible img { opacity: .76 }` (RT(g)). The flat tile's field darkens to `#E4E4E4` over 1 s.
- **Do not dilute**:
  - 3 columns, 5:4, **30 px gaps**, radius 0.
  - Label straight on the photo, centred, caps and tracked, never in a box.
  - A mosaic tile and a flat tile must both be present.
  - A rotated round sticker on tile 1.
  - 1 s hover dim to .76.
  - Never abut tiles, never add captions under tiles, never use cards.
- **Photo direction for tiles**: every tile photo keeps a **calm, mid-to-dark zone in the middle third** where the white label sits (stated in each prompt in §6).
- **Responsive**:
  - 782–1023: 2 columns of `1fr`, gap 24, 5:4.
  - <782: 1 column, full width (358×286 at 390), gap 20. The mosaic stays 2×2. The sticker stays inside tile 1 at 12/12 and scales to Ø64.
- **Inner continuation** (same component, same tokens, same hover):
  | Page | Tiles |
  |---|---|
  | The Boats | the 3 boat tiles + the mosaic, as an index at the top of the page; each links to its section anchor |
  | Galley | 3 tiles: BREAKFAST ON DECK P14 · FIRST LIGHT TRAY P13 · THE SALOON P05 |
  | Getting Here | 3 tiles: THE PONTOON P17 · HARBOUR ROOM P18 · WEST QUAY AT NIGHT P16 |
  | About | 3 tiles: HERON P02 · THE GALLEY P05 · SMALL THINGS (mosaic P06–P09) |
  | Journal (posts index) | every post is a 300×240 label-on-photo tile (title in caps on the featured image, date in the sub-line), 3 across |

### T3: Pale-cover rise reveal on headings + slow page fade-in (CLASKA `.blackline` + `.wrap.show`; RT(g); `ref/scroll-claska-a.png`)
- **Reference**:
  - The whole `.wrap` fades **0 → 1 over 0.8 s ease, 200 ms after load**.
  - On viewport entry, heading lines rise **translateY(60px) → 0** with opacity 0 → 1 over **1 s ease**. Opacity holds at 0 until 30 % of the animation.
  - At the same time a full-size **#EFEFEF cover (::after)** wipes away.
- **Ours**:
  - **Section headings**: every h2 sits in a wrapper Group with classes `uk-cover sp-reveal sp-reveal--up sp-reveal--wipe`.
    - `--sp-dist: 24px` is our ≤ 30 px substitute for CLASKA's 60 px.
    - `sp-reveal--wipe` clips the child top → bottom over 1.1 s `cubic-bezier(.77,0,.175,1)` (sp-scroll built-in).
    - Theme CSS adds the **pale cover**:
      ```
      @media (prefers-reduced-motion: no-preference) {
        html.sp-js:not(.sp-no-motion) .uk-cover { position: relative }
        html.sp-js:not(.sp-no-motion) .uk-cover::after {
          content: ""; position: absolute; inset: 0; background: #EFEFEF;
          transform-origin: right center;
          transition: transform 1s ease .1s;
        }
        html.sp-js:not(.sp-no-motion) .uk-cover.sp-in::after { transform: scaleX(0) }
      }
      ```
      Empty `content` only; no text in CSS. No clip-path on the observed wrapper.
    - Before entry, each heading reads as a pale #EFEFEF bar, exactly CLASKA's look. On entry the bar draws away to the right while the line rises and is unclipped.
  - **Page fade-in**:
    ```
    html.sp-js:not(.sp-no-motion) .wp-site-blocks { animation: uk-in .8s ease .2s both }
    @keyframes uk-in { from { opacity: 0 } to { opacity: 1 } }
    ```
    - Inside `@media (prefers-reduced-motion: no-preference)`.
    - Never under `?sp-static`, no-JS or in the editor, so screenshots and gates see the final state.
    - This is the **only** motion that touches the hero (the hero gets no `sp-reveal`).
- **Do not dilute**:
  - The cover must be the pale `#EFEFEF` and full heading size (not a thin underline).
  - The timing must be about 1 s (not .3 s).
  - It is used on every h2, so the effect is noticed.
- **Inner continuation**: every h2 on all inner pages (About, The Boats, A Day Aboard, Galley, Rates, Book, Getting Here, The Crew, FAQ, Contact, The River Letter). **Not** on: h1s, the hero, the strip, tables, forms, FAQ `details`, legal text.

---

## 2. Key visual concept

### (1) Reference first screen: concept, story, signature motion
- **Concept**: CLASKA's first screen is a **black-and-white masthead** (centred wordmark, heavy 3 px rule, spaced caps nav, 1 px rule, one dated news line) over a **quiet grid of airy photographs**. The photos show rooms, a gallery, a leather sofa in side light, and a person resting in soft daylight, each wearing its name in centred caps.
- **Story**: "**a calm house of rooms and things, shown by looking, not by selling**". Nothing shouts. One yellow sticker is the only colour.
- **Signature motion**:
  - the whole page **fades in slowly (0.8 s)**;
  - the news line **pages vertically** one item at a time;
  - photographs **dim to 76 % over 1 s** on hover;
  - headings **rise out of a pale cover** as you scroll.

### (2) Our translation (same idea, the plan's composition, same image type: real photography, low-key)
- **The scene**: the moored houseboat hotel's "quiet room" is **the first minute of the day on the river**. In a **low-key, full-bleed documentary photograph (P01)**:
  - a guest steps from the **wet pontoon boards onto the cabin deck of a dark-hulled houseboat at dawn**;
  - a **kettle is just visible in the warm-lit cabin window**;
  - mist lies on the water and the **far bank is still dark**.
  - It is shown, not sold, as CLASKA does.
- **The masthead** stays CLASKA's: our wordmark, the 3 px / 1 px ink rules, 7 caps items, and a one-line "Tonight · QUIET HOURS" strip with the vertical double chevron. The strip cross-fades through three lines (CLASKA's paging). The page fades in over 0.8 s.
- **The plan's composition, how it is applied**: the plan forces **full-bleed / below-photo / timeline**.
  - The photo runs edge to edge under the masthead with **no text on it**.
  - The **title sits below** the photo (CLASKA never prints a headline over its photographs either; its labels belong to the tiles further down).
  - The hero foot is a **night-to-morning timeline**: 16:00 boarding → 11:00 leaving, with the 06:00 "first light" tick in lamp amber. It ties the photograph to "how a day aboard is arranged".
- **The story**: "**a night spent on the river rather than above it: board at four, quiet at ten, the kettle is yours at first light**".
- **Motion**: the slow page fade, the strip cross-fade, and a slow `sp-parallax` drift of the dawn photo. Further down, the label-on-photo grid becomes "the boats" (T2) and the headings rise out of pale covers (T3).

### (3) KV checklist (all on the home first screen at 1440×900 and visible)
| # | Reference element | Our counterpart | Position (1440×900) | Motion | Image |
|---|---|---|---|---|---|
| 1 | Centred wordmark, **3 px black rule**, 7 spaced caps nav items, 1 px rule (1000 box) | Ukifune hull-line mark + "UKIFUNE" centred; 3 px `#0D0F11` rule; 7 caps items; 1 px rule | x 220–1220, y 0–163 | link colour .3 s ease | — (own SVG) |
| 2 | "ONLINE SHOP" light + bold caps link top right | "**BOOK** A NIGHT →" caps link, top right of the wordmark row; language codes top left | x 1220 right-aligned / x 220, y 56 | .3 s colour | — |
| 3 | Dated one-line news strip: grey italic date + #EFEFEF chip + line + vertical double chevron | `uk-strip`: *Tonight* · QUIET HOURS chip · "Engines off and deck lights low from 22:00 to 07:00." + double chevron | x 220–1220, y 164–212 | 3 lines cross-fade, hold 5 s, fade 800 ms ease-in-out (static = line 1) | — |
| 4 | Quiet, muted photograph of a room / person in soft light (the grid's content) | **P01** full-bleed dawn photo: guest stepping from wet pontoon onto the cabin deck, kettle glow in the window, far bank dark | x 0–1440, y 213–633 (420 px) | `sp-parallax`, `--sp-par: 8%` (mobile 5%) | **P01** |
| 5 | Whole page fades in 0.8 s ease after 200 ms; understated caps type | Page fade (T3); below the photo: h1 "Sleep on the river." Fraunces 300 4.5rem at left + caps eyebrow and lede at right | h1 x 220, y 664–740; eyebrow/lede x 860–1220, y 664–760 | page fade 0.8 s (no reveal in the hero) | — |
| 6 | (plan) hero foot: timeline; the reference's single yellow sticker as the one colour accent | Hairline timeline across the 1000 box, 6 ticks; **06:00 First light** tick in `#C98B3E`, the only amber on the first screen | x 220–1220, y 790–868 | none (static) | — |

- Stage-a's item "pale cover wipe on the h1" moved to the §2 heading onward, because the hero takes no `sp-reveal` (common rule). The pale `#EFEFEF` is still visible on the first screen in the strip chip (#3).
- The only image in this table, P01, is listed in §6.

---

## 3. Home page

### First-screen composition (1440×900)
**hero_composition = full-bleed · hero_text = below-photo · hero_footer = timeline · hero_fingerprint = full-bleed/below-photo/timeline**
- **full-bleed, how**:
  - `uk-hero__photo` is a Group `alignfull sp-parallax` (`--sp-par: 8%`), **1440×420**, y 213–633, directly under the strip's 1 px rule, edge to edge, no margin, no radius.
  - Inside it: `figure > img` P01, `object-fit: cover`, `object-position: 50% 58%`. The guest and the cabin window sit in the vertical band 35–80 % of the source.
  - The figure's `img` is the moving layer. Nothing else is inside `.sp-parallax`.
  - Height: `clamp(300px, 29.2vw, 460px)` (420 at 1440).
  - **No text, no label, no gradient on the photo.**
- **below-photo, how** (`uk-hero__text`, 1000 box, padding-top 30 px, two columns 600 + 360, gap 40):
  - **Left (x 220–820)**: h1 "**Sleep on the river.**", Fraunces 300, **4.5rem / 1.05**, ls −.015em, ink, **one line**, y 664–740.
  - **Right (x 860–1220)**, top-aligned with the h1:
    - Eyebrow "MOORED HOUSEBOAT HOTEL · CALDER REACH", Source Serif 4 600 .6875rem caps, ls .18em, `#5C6B78`, y 664.
    - Below it, the lede in Source Serif 4 400 1rem / 1.7, `#0D0F11`, max 3 lines (wraps to 4 at 1280):
      "Three boats moored at pontoon 4 on West Quay: six cabins, a galley and a deck. You board at four, the river goes quiet at ten, and the kettle is yours at first light."
    - Then a text link "See the boats →" (Source Serif 4 600 .75rem caps, ls .16em), → /the-boats/.
- **timeline, how** (`uk-timeline`, an `ol` of 6 `li`, 1000 box, margin-top 44 px, y ≈ 790–868):
  - Flex row of 6 equal cells. Each `li` has a **1 px `#5C6B78` top border**; together they form one continuous line.
  - Each cell has a **1 px × 10 px `#5C6B78` tick** at its left edge, hanging down from the line. It is drawn with `border-left` on an inner span, not CSS text.
  - Content, top to bottom:
    - the time in Fraunces 400 1.125rem, tabular, ink, padding-top 12 px;
    - a label in Source Serif 4 400 .8125rem `#666666`.
  - Cells: **16:00** Boarding · **19:00** Galley supper · **22:00** Quiet hours · **06:00** First light · **07:30** Breakfast on deck · **11:00** Leave the boat.
  - The **06:00** cell's tick is **3 px × 14 px `#C98B3E`**, its time is set in 500 weight, and its label reads "First light: the kettle is yours" (this is the photograph's moment).
  - No connectors, no dots, no vertical layout. Not a form, not a table.
- **Saturated share**: the amber tick and sticker are not on the first screen (the sticker is in §3). The amber tick plus the warm window in P01 make ≈ **2–5 %** (target ≤ 8 %, cap 15 % via `check-first-screen.py --max 15`; plan cap 30 %). `#5C6B78` has HSV S 0.23 and is not counted.
- No table, no form, no search box, no giant centred text, no cut-out. Exactly one menu.
- **Mobile 390×844** (all normal flow):
  - Masthead 64 + strip 44.
  - Photo **390×260**, full-bleed, `object-position: 56% 58%`, parallax `--sp-par: 5%`.
  - Text, padding 24 px 16 px:
    - eyebrow (.625rem);
    - h1 **2.75rem / 1.08** on 2 lines ("Sleep on / the river.");
    - lede 1rem;
    - link.
  - Timeline: a **3×2 grid** of the same cells, each with its own 1 px top border and tick, gap 16 px 12 px. 06:00 stays amber.
  - **No vertical text, no absolutely positioned labels over text, no horizontal overflow.**

### Block order (masthead → full-bleed dawn hero, title below, timeline → logbook narrative → the boats tile grid → a day aboard schedule ledger → river parallax band → cabins & rates → from the pontoon news lines → River Letter → footer)
| § | Block | Purpose | Layout & images | Copy |
|---|---|---|---|---|
| 0 | Masthead (T1) | wordmark, ink rules, the single menu, strip | — | strip lines, menu |
| 1 | Hero (KV) | full-bleed dawn photo; title below; timeline foot | **P01**, parallax 8 % | h1 4 words, lede 32, timeline 6 × 3 words |
| 2 | "A night aboard" (logbook) | why sleep on the river; the story of the place | White, padding 100 px. 1000 box, 2 columns, see note 1 | **3 paragraphs × 55–65 words** |
| 3 | "The boats" (T2) | which boats and cabins are moored; doors into the site | White, padding 0 0 100 px. h2 in a 960 box with T3 cover. **3×2 tile grid**, see T2 | 6 labels + sticker |
| 4 | "A day aboard" (day-schedule ledger) | how the day is arranged, in order from boarding | `#EFEFEF` pale band, padding 100 px. 960 box. h2 + 1 intro line. **6 ruled rows**, see note 2 | 6 × 30 words |
| 5 | River band (parallax) | breathing room; the boats from the far bank at night | **Full-bleed** `uk-band sp-parallax`, see note 3 | 20-word caption |
| 6 | "Cabins and rates" | the 6 prices (§0) + the hours that matter | White, padding 100 px. 960 box. h2 (T3), then the table, facts row and buttons, see note 4 | 6 rows + 40 words |
| 7 | "From the pontoon" (journal as news lines, T1 strip format) | 3 posts | White, padding 0 0 100 px. 960 box. h2 (T3), then the ruled list, see note 5 | 3 × 12 words |
| 8 | "The River Letter" (newsletter) | one short letter a month | **Slate `#5C6B78` band**, white text, padding 80 px, see note 6 | 32 words |
| 9 | Footer (CLASKA footer) | contact, small links, page top | See note 7 | — |

Notes:
1. **§2 "A night aboard"**:
   - **Left 260 px "logbook" column**, 3 px ink top rule. Five ruled fact lines (1 px ink rules), each a caps label (Source Serif 4 600 .625rem, ls .16em, `#666666`) over a value in Fraunces 400 1.125rem:
     - BERTH / Pontoon 4, West Quay
     - BOATS / Heron · Reedling · Lantern
     - CABINS / 6, for up to 12 guests
     - QUIET HOURS / 22:00–07:00
     - SINCE / 2016
   - **Right 640 px**: h2 (T3 cover) "A night on the river, not above it.", then 3 paragraphs in Source Serif 4 1.0625rem / 1.85 (CLASKA's serif article body):
     1. arriving at the gate at four, the gangway and the cabin;
     2. the saloon, supper and the river going quiet at ten;
     3. waking to water light, the kettle, the tray at the hatch.
   - No photo in this section: the page has 16 others, and the text needs room.
2. **§4 "A day aboard"**:
   - The rows sit under a **3 px ink top rule**, with **1 px ink rules** between rows, padding 28 px 0.
   - Row grid: `160px 1fr 240px`, gap 30:
     - **time**: Fraunces 300 **3rem** tabular `#5C6B78`, e.g. "16:00";
     - **text**: h3 Fraunces 400 1.5rem + 2 sentences in Source Serif 4 1rem / 1.8 + a caps place label "ON THE PONTOON / IN THE SALOON / ON DECK / IN YOUR CABIN";
     - **photo**: 4:3 **240×180**, radius 0.
   - Rows and photos:
     | Time | Row | Photo |
     |---|---|---|
     | 16:00 | Boarding | P10 |
     | 19:00 | Galley supper | P11 |
     | 22:00 | Quiet hours | P15 |
     | 06:00 | First light | P13 |
     | 07:30 | Breakfast on deck | P14 |
     | 11:00 | Leave the boat | P12 |
   - The 06:00 time has a 3 px amber left tick, echoing the hero.
   - Motion: `sp-stagger` on the list, `sp-reveal--up` per row.
   - Below the list: "The whole day, hour by hour →" → /a-day-aboard/.
3. **§5 River band**:
   - Group `uk-band sp-parallax` **1440×600** (2.4:1; mobile 390×280), `--sp-par: 10%` (mobile 6%), P16 as `figure > img`, `object-position: 50% 55%`.
   - **Nothing on the photo.**
   - Below it, in the 1000 box, a CLASKA news-line caption, padding 16 px 0, 1 px ink rule under it:
     - *21:40* (italic grey);
     - chip WEST QUAY;
     - "Heron, Reedling and Lantern on pontoon 4, seen from the towpath across the river." (Fraunces 500 .9375rem).
4. **§6 "Cabins and rates"**:
   - The §0 table at **full container width**:
     - 3 px ink top rule, a head row on `#EFEFEF`, 1 px `#CCCCCC` rows, 1 px ink bottom rule.
     - Two columns, Item / Price per night; the price column is right-aligned and nowrap.
     - **No reveal on the table.**
   - Under it, a **facts row** of 4 equal cells divided by 1 px ink vertical rules:
     - BOARDING 16:00–20:00
     - QUIET HOURS 22:00–07:00
     - BREAKFAST 07:30–09:30
     - LEAVE BY 11:00
     - Each cell: caps label .625rem `#666666` over Fraunces 400 1.25rem.
   - One line of notes: "Breakfast on deck included · Friday and Saturday: two nights · Free cancellation until 7 days before."
   - Two buttons: filled ink "**Book a night**" → /book/, and outline "All rates and terms" → /rates/.
   - Facts cells: `sp-stagger` + `sp-reveal--up`; the table stays static.
5. **§7 "From the pontoon"**:
   - The list sits under a **3 px ink top rule**; each line has a 1 px ink rule below.
   - **3 one-line entries** in CLASKA's news format, 56 px rows:
     - date (Source Serif 4 italic .8125rem `#666666`, "12.11.2026");
     - chip (category on `#EFEFEF`);
     - title (Fraunces 500 1.25rem);
     - a single right chevron at the far right (inline SVG, `aria-hidden`).
   - Hover: title colour `#666666`, .3 s.
   - "All journal entries →" → /journal/.
   - Rows: `sp-stagger` + `sp-reveal--up`.
   - The 3 posts are the §0 stories.
6. **§8 "The River Letter"** (newsletter):
   - 1000 box, 2 columns.
   - **Left**: h2 "The River Letter" (T3 cover; on the slate band the cover is `#6A7885`) + 32 words: "Once a month from the harbour room: what the river did, which nights are still free, the supper menu and when the boats close for winter work."
   - **Right**: the newsletter form slot (§10, dark tokens). **No reveal on the form.**
7. **§9 Footer**:
   - White. **3 px ink top rule** across a 1040 box (RT(c)).
   - Row 1, left: CONTACT · FAQ · THE CREW · THE RIVER LETTER · PRIVACY, Source Serif 4 600 .75rem caps, ls .14em, gap 32.
   - Row 1, right: "PAGE TOP" + a small up-caret SVG (text in markup), → `#top`.
   - Row 2: "Pontoon 4, West Quay, Calder Reach · Harbour room 08:00–21:00 · `hello@ukifune-hotel.example`", .8125rem `#666666`.
   - Row 3: "© 2016–2026 Ukifune Hotel", Source Serif 4 .625rem caps, ls .1em, `#666666` (RT(c) copyright 9 px ≈ .5625–.625rem).
   - No second form in the footer. The River Letter is a link only.

Counts:
- **Home photos: P01–P16, 16 unique** (hero 1 + tiles 4 + mosaic 4 + schedule 6 + band 1). All are visible in `?sp-static` (≥ 8 ✔). There are no repeats on the page.
- **Home words**: lede 32 + §2 logbook 20 + 3 paragraphs ≈ 180 + §4 intro and rows ≈ 200 + §5 20 + §6 ≈ 45 + §7 ≈ 40 + §8 32 + tiles and timeline ≈ 40 → **≈ 610 English words** (≥ 250 ✔), with **3 narrative paragraphs ≥ 50 words** in §2 ✔.

### Comparison with the most recent themes (must not match)
| Theme | Home order |
|---|---|
| Tanmono Fabrics | film hero + name below + chevron → card row → "on the table" mosaic → cutting band → who we cut for → price table → counter → journal → letter |
| Shako Training | two-tier header → hero split + straw bar → intro → sticky 5-day timeline → numbers strip → pickup cards row → yard parallax band → fees table → newsletter |
| Kumori Layover | two-tier header → diagonal seam hero + booking bar → "between sectors" lede (668 copy + 4:5 photo) → 4 crew rows → numbered booking prose → room slider + ready list → shuttle parallax band → rates table → stories (r20 cards) → roster notes → close |
| Taira Clinic | spec not on disk (stage-a); not compared |
| **Ukifune Hotel** | **heavy-rule centred masthead + strip → full-bleed photo, title below, timeline foot → logbook fact column + 3 paragraphs (no photo) → 3×2 label-on-photo tile grid with mosaic, flat tile and sticker → 6-row day ledger on pale band → full-bleed parallax river band + news-line caption → cabins & rates table + facts row → news-line journal → slate River Letter → 3 px-rule footer** |

Why it differs:
- **Tanmono** also puts a name below a film hero. Ours has a timeline foot (not a chevron), a CLASKA masthead with ink rules and a strip (not a plain bar), and no card row. The mosaic in ours is one tile inside a 3×2 label-on-photo grid, not a section.
- **Shako**: no split hero, no sticky timeline column, no numbers strip, no card row. Our day schedule is ruled rows on a pale band, not a sticky column.
- **Kumori** (the other hotel):
  - Our header is a centred heavy-rule masthead, not two-tier with a reserve cell.
  - Our hero is full-bleed with no text on the photo, not a diagonal seam.
  - Our lede has no photo; a fact column stands in for it.
  - Our cards are label-on-photo tiles with gaps, not r20 cards.
  - The rate table comes after the cabins, **not directly after the band**.
  - The journal is text news lines, not cards.
  - There is no slider and no notice card.
- **Not used anywhere on the page**: a seam or diagonal, a sticky timeline, a card slider, a price table directly after a band (stage-a's constraints). The signatures passed ref-check against `used-refs.txt`.

---

## 4. Inner pages (11 pages + Journal + 3 posts)
Every inner page has the same parts:
- **Masthead** (T1).
- **Page head** (`uk-pagehead`), the home hero's composition at a smaller scale:
  - A **full-bleed photo strip 1440×360**, `sp-parallax` `--sp-par: 8%` (mobile 390×220, 5 %), with no text on it.
  - Below it, in the 1000 box: the h1 (Fraunces 300 **4.25rem / 1.05**, mobile 2.5rem) left, a 2-line intro right (360 px).
  - Then the **T1 strip line** for the six pages listed in T1.
- **Footer**.
- **T3 cover** on every h2.
- **Mobile**: everything stacks in flow.

| Page (slug) | Core content (key points) | Images (head; body) | Signatures |
|---|---|---|---|
| About (`about`) | 2016: Maren buys *Heron*, 18 months of refit, *Reedling* (2019) and *Lantern* (2022) join. The name "Ukifune" (a floating boat). What a night here is for (3 paragraphs). **Daily routine** of the harbour room (the brand.md "day" text). The quay rules everyone keeps (quiet hours, lines, lifejackets in every cabin) | head **P17**; tiles P02, P05, mosaic P06–P09 | T2 tiles (3), T3 |
| The Boats (`the-boats`) | Index tiles at top, then one section per boat (`#heron`, `#reedling`, `#lantern`): length, cabins, beds, heating, shower room, what's on deck, price from §0, a 6-item "in the cabin" ruled list (kettle, stove/heater, wool blankets, blackout blind, reading lamp, lifejacket). Sections are 2 columns: text 560 + a 5:4 tile-style photo 360×288 with the boat name on it | head **P16**; index tiles P02, P03, P04 + mosaic P06–P09; section photos reuse the index tiles' photos? **No**: sections are text + a ruled facts list only, so nothing repeats | T1 strip, T2 tiles, T3 |
| A Day Aboard (`a-day-aboard`, **day-schedule core**) | The full day from §0 as the **ledger rows** of home §4 (6 rows, longer text ≈ 60 words each), then "Quiet hours" rules (what is allowed after 22:00), rain plan (breakfast in the saloon), river levels and what the crew does at night | head **P01**; rows P10, P11, P15, P13, P14, P12 | T1 strip, T3 |
| Galley (`galley`) | Supper at 19:00 (three courses, €38, one table, book by 12:00), breakfast on deck 07:30–09:30 (what's on it), the 06:00 tray, dietary needs (ask by 12:00), the galley is not a restaurant (guests only) | head **P11**; tiles P14, P13, P05 | T1 strip, T2 tiles (3), T3 |
| Rates (`rates`) | The full §0 table (full width), what's included, minimum nights, cancellation (`#terms`), children and extra bed, late leave, closed 15–28 January | head **P04**; no other image | T1 strip, T1 3 px table rule, T3 |
| Book a Night (`book`, **booking**) | The 4 booking steps as prose rows (3 px / 1 px ink rules, Fraunces 300 2.5rem `#5C6B78` numerals, no grid, no connectors); what to send (dates, boat/cabin, guests, children, supper); **contact form slot** (§10) + mailto fallback to `stay@`; the rate table repeated in compact form | head **P18** | T1 strip, T3 |
| Getting Here (`getting-here`) | Address; on foot from Calder Reach station (12 min along the towpath); car park Quay Street 400 m; the pontoon gate code is sent the day before; boarding the gangway (handrail, 28 cm step; **not step-free**: said honestly); luggage trolley on the pontoon; a simple 1 px ink line map SVG (our own: river, towpath, station, pontoon 4) | head **P12**; tiles P17, P18, P16 | T1 strip, T2 tiles (3), T3 |
| The Crew (`the-crew`, people) | The 7 people of §0 as **ruled rows** (3 px top rule, 1 px between; not a team grid): name in Fraunces 1.5rem, role in caps, a 40-word note. Four rows carry a 4:3 240×180 photo at the right: Maren P17, Elias P11, Yusuf P14, Priya P18; the other three are text only | head **P10** | T3 |
| FAQ (`faq`) | 10 Q&As as 1 px-ruled `details` rows with a +/− SVG: Is the boat moving? · Will I feel the river? · Can I arrive after 20:00? · Is there parking? · Children and the extra bed · Dogs (no) · Heating in winter · Dietary needs at supper · Is it step-free? (no, honest) · Cancellation | head **P15** | T3 |
| Contact (`contact`) | Harbour room hours 08:00–21:00, `hello@`, phone placeholder "+00 000 000 000" (written as such), address, **contact form slot** (§10) | head **P03** | T3 |
| The River Letter (`newsletter`) | Standalone subscribe page (§10): what each letter contains (river, free nights, supper menu, winter works), how often (monthly), the slot on a slate panel; link to the Journal | none (slate panel) | T3 |
| Journal (`journal`, role posts, empty content) | posts as **T2 label-on-photo tiles**, 3 across, 300×240 | featured images | T2 |
| Posts (3) | §0 stories; category and tags as listed; body ≈ 300 words, one in-text photo each (the featured image only) | featured P16 / P11 / P07 | T3 |

Notes:
- **The Boats sections**: so that no photo repeats within the page, each boat section is text + facts only, and the index tiles above are the only photos.
- **Uniqueness per page**: check that every page above has no repeated photo. A Day Aboard has head P01 + six row photos, none repeated. The Crew has head P10 + P17, P11, P14, P18.
- **Signature coverage on inner pages**:
  - T1 strip: The Boats, A Day Aboard, Galley, Rates, Getting Here, Book (6).
  - T2 tiles: About, The Boats, Galley, Getting Here, Journal (5).
  - T3 cover: all 11 pages.
  - Each technique reaches ≥ 4 inner pages ✔.
- **Demo `screens`**:
  - home → home;
  - about → about;
  - news → journal;
  - article → "Forty centimetres overnight";
  - category → "River notes";
  - tag → "moorings";
  - newsletter → the-river-letter page (`newsletter` slug; standalone, not the posts list);
  - contact → contact.
- **Menus**:
  - Top menu: About, The Boats, A Day Aboard, Galley, Rates, Getting Here, Journal.
  - Book a Night is reached from the masthead "BOOK A NIGHT" link and the buttons.
  - Crew, FAQ, Contact and The River Letter are linked from the footer.

---

## 5. Colour and type

### Colour (RT(a) codes, ink ±5 % lightness; plan slate and lamp amber added, reasons below)
| Token (theme.json slug) | Hex | Share (page / first screen) | Source |
|---|---|---|---|
| `base` | #FFFFFF | ≈ 58 % / ≈ 50 % | RT(a) ground #FFFFFF |
| `ink` | #0D0F11 | ≈ 5 % / ≈ 5 %: text, 3 px / 1 px rules, filled button | RT(a) ink #000000, +5 % L with a cool cast (within ±5 %) |
| `grey` | #666666 | < 1 %: dates, labels, hover text, captions (5.7:1 on white) | RT(a) #666666 |
| `pale` | #EFEFEF | ≈ 8 % / < 1 %: day-ledger band, chips, table head, flat tile, T3 cover | RT(a) #EFEFEF |
| `line` | #CCCCCC | table inner rows only | ink at 20 % on white (derived) |
| `slate` | #5C6B78 | ≈ 6 % / < 1 %: timeline line, time numerals, eyebrows, River Letter band | plan row hex (blue-slate) |
| `slate-soft` | #6A7885 | T3 cover on the slate band; hover on slate | slate +5 % L |
| `amber` | #C98B3E | < 0.5 %: the sticker, the 06:00 tick | replaces RT(a)'s single yellow sticker |
| photographs | — | ≈ 22 % / ≈ 43 % | low-key (§6) |

- **Why**:
  - Everything structural is CLASKA's monochrome: white, near-black ink, #666, #EFEFEF, and black rules.
  - The row requires blue-slate `#5C6B78` (palette blue-slate). It takes CLASKA's "secondary grey" role, where colour is needed for the timeline, numerals and one quiet band. Its HSV S is 0.23, so it is not counted as saturated.
  - CLASKA's one yellow sticker becomes a **lamp amber** of the same role and share. It matches the kettle glow in P01. A bright yellow would fight the low-key photos.
  - Not beige, not cream. Not Kumori's navy or slate panel.
- **First-screen saturated share: target ≤ 8 %, hard cap 15 %** (reference 1.8 %, RT(a)).
- **Contrast**: ink on white 19:1; grey on white 5.7:1; white on slate 5.6:1; ink on amber 7.3:1; ink on pale 17:1.

### Type (font_direction **serif**: Latin serif + Noto Serif TC / JP  (Mincho-style serif))
- **Loading**: fonts load only through theme.json `fontFamilies` + `fontFace`, so the editor and the front end match.
  - woff2 files go in `assets/fonts/`, OFL, each listed in theme-meta `fonts[].files` with `licenseFile`; family names in readme.txt.
  - style.css uses `:lang(`, so copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once` it in functions.php.
- **Families**:
  - `fraunces`: Fraunces 300, 400, 500 (Latin, Latin-ext; variable with `opsz`, or static 72pt-optical files). Display, h1–h3, tile labels, times, strip lines, wordmark text.
  - `source-serif-4`: Source Serif 4 400, 400 italic, 600 (Latin, Latin-ext). Body, nav, caps labels, chips, table, buttons, forms.
    - RT(b): CLASKA's UI is a Gothic sans with a Mincho serif inside articles. The row asks for serif, so the UI is Source Serif 4. The caps spacing and sizes stay CLASKA's.
  - `noto-serif-tc`: Noto Serif TC 400, 600, as a zh-TW subset of every zh-TW demo string (Hokuto / Hada substitute method; the broken subset script is not used).
  - `noto-serif-jp`: Noto Serif JP 400, 600, ja subset, same method.
- **Stacks**:
  - Latin display: `Fraunces, "Iowan Old Style", Georgia, serif`.
  - Latin body: `"Source Serif 4", "Iowan Old Style", Georgia, serif`.
  - `:root:lang(zh-TW)`:
    - display `Fraunces, "Noto Serif TC", "Songti TC", "PMingLiU", serif`;
    - body `"Source Serif 4", "Songti TC", "PMingLiU", "MingLiU", serif` (no bundled TC or JP family in body, per the repo contract).
  - `:root:lang(ja)`:
    - display `Fraunces, "Noto Serif JP", "Hiragino Mincho ProN", "Yu Mincho", YuMincho, serif`;
    - body `"Source Serif 4", "Hiragino Mincho ProN", "Yu Mincho", YuMincho, serif`.
- **CJK rules**:
  - Headings use weight 400–600, never 300.
  - Sizes are ×0.75 of the Latin sizes, but the hero h1 stays ≥ 3.25rem.
  - Body line-height **1.85**, ls .04em.
  - Caps-style labels in CJK: tracking ≤ .06em.
  - Tile labels in CJK: 1.125rem, 600, ls .08em.
- **fr / de**: `hyphens: auto` on body, h2 and h3 (h1 `manual`). Nav labels must fit the 7-item row at 1280 (shorten in the dictionary if needed; never wrap to 2 lines).

| Role | Font / weight | Desktop → mobile | Line-height | Tracking | Source |
|---|---|---|---|---|---|
| hero h1 | Fraunces 300 | **4.5rem (72 px)** → 2.75rem | 1.05 | −.015em | row: largest ≥ 4.25rem |
| inner h1 | Fraunces 300 | **4.25rem** → 2.5rem | 1.05 | −.01em | |
| h2 | Fraunces 300 | 2.25rem → 1.75rem | 1.25 | 0 | |
| h3 | Fraunces 400 | 1.5rem → 1.25rem | 1.35 | 0 | |
| schedule time | Fraunces 300 tabular | 3rem → 2.25rem | 1 | 0 | |
| wordmark | Fraunces 400 caps | 1.75rem → 1.25rem | 1 | .32em | RT(b) centred logo |
| tile label | Fraunces 500 caps | **1.25rem (20 px)** → 1.125rem | 1.2 | .14em | RT(b) ~20 px, .12em |
| strip line | Fraunces 500 | .9375rem → .875rem | 1.4 | 0 | RT(b) news line 12 px, ×1.25 for serif legibility |
| nav | Source Serif 4 600 caps | **.8125rem (13 px)** | 1 | **.16em** | RT(b) 10 px base caps, ~.15em, weight 500 |
| eyebrow / caps label | Source Serif 4 600 caps | .625–.6875rem | 1.2 | .16–.18em | |
| chip | Source Serif 4 600 caps | .5625rem | 1 | .12em | RT(b) chip 8 px |
| date / strip label | Source Serif 4 italic 400 | .8125rem | 1.4 | 0 | RT(b) grey italic date |
| body | Source Serif 4 400 | **1.0625rem (17 px)** → 1rem | **1.85** | 0 | RT(b) lh 1.8 (body 12 px raised to 17 px for legibility) |
| table / facts | Source Serif 4 400 | 1rem | 1.6 | 0 | |
| price | Source Serif 4 600 tabular | 1.0625rem | 1.4 | 0 | |
| button | Source Serif 4 600 caps | .75rem | 1 | .16em | RT(b) nav style |
| footer copyright | Source Serif 4 400 caps | .625rem | 1.4 | .1em | RT(c) 9 px |
- **theme.json fontSizes**:
  - `x-small` .625rem
  - `small` .8125rem
  - `medium` 1.0625rem
  - `large` 1.5rem
  - `x-large` clamp(1.75rem, 1.3rem + 1.2vw, 2.25rem)
  - `xx-large` clamp(2.5rem, 1.2rem + 3.6vw, **4.25rem**)
  - `huge` clamp(2.75rem, 1.1rem + 4.4vw, **4.5rem**)
- **Spacing (RT(c))**:
  - Header, strip, hero text, timeline, captions: **1000 px box**.
  - Tiles, ledger, table, journal: **960 px**.
  - Copy column 640 px. Footer 1040 px.
  - Block padding **100 px** desktop / 56 px mobile.
  - Gaps **30 px** (tiles, columns) / 20 px (mobile).
- **Radius (RT(d))**: **0 everywhere**: buttons, inputs, chips, tiles, images, table. The sticker is the only circle.
- **Rules (RT(d))**:
  - 3 px ink: above the nav, and at the top of tables, ledgers, lists and the footer.
  - 1 px ink: below the nav, below the strip, between rows.
  - Table inner rows 1 px `#CCCCCC`.
  - **No shadows anywhere** (the tile label's text-shadow is the only one).
- **Buttons**:
  - Filled: ink background, white text, padding 16px 32px; hover `#666666` background, .3 s ease.
  - Outline: 1 px ink, transparent; hover ink fill, white text, .3 s.
  - No pills.

---

## 6. Photos (18, Grok, one at a time; read every one; redo any with text, logos, boat names, signage, bad hands or faces, or a style drift)
**Imagery row (stage-a): `IMAGERY: photo` → real-photography STYLE.**
- CLASKA's photographs are real, muted, quiet and uncluttered (RT(e)). We keep that look, turned into the plan's **low-key** direction: dim dawn and night light, cool blue-slate shadows, one warm lamp point.
- Generate with `IMAGE_STYLE="<STYLE>" scripts/grok-image.sh out.webp "<subject>"`.
- Every file is ≤ 300 KB webp and ≤ 2000 px. 0 cut-outs.

**STYLE** (one string for the whole theme, `IMAGE_STYLE`):
`Low-key documentary photograph, quiet moored houseboats on a calm river in an internationally neutral modern town, dim blue-hour dawn or night light, cool blue-slate shadows and soft grey river mist, one small warm lamp glow as the only warm point, dark-painted steel hulls, oiled timber decks, wet pontoon boards, wool and linen, muted desaturated palette, natural skin tones, calm candid moment, eye-level 35mm framing, generous negative space, uncluttered, international diverse adults in plain unbranded clothing, no Japanese elements, no text, no letters, no numbers, no signage, no boat names, no logos, no readable screens, photorealistic, subtle film grain`

| # | Subject / composition | Ratio / size | Used on (page § block) |
|---|---|---|---|
| **P01** ★ | **KV**: at dawn a guest (woman, 30s, dark wool coat, canvas holdall) steps from **wet pontoon boards onto the timber cabin deck** of a dark-hulled houseboat, one foot on each. To her left the **cabin window glows warm, a kettle silhouette just visible** on the sill inside. Mist on the water; the **far bank is a dark line of trees** under a pale grey-blue sky. Subject at 55–70 % x; the window at 35–45 % x; the action within the vertical band 35–80 % (safe for a 3.4:1 crop) | 2:1, 2000×1000 | Home §1 hero (parallax); A Day Aboard head |
| **P02** ★ | Heron cabin interior: a made double bed with a grey wool blanket under a long low window onto the river at dawn, a small brass reading lamp on. **Calm mid-dark centre** for the label | 5:4, 1250×1000 | Home §3 tile HERON; About tile |
| **P03** ★ | Reedling: two narrow twin bunks with linen and a porthole-style window, a folded towel, soft grey light, dark timber. Calm centre | 5:4, 1250×1000 | Home §3 tile REEDLING; Contact head |
| **P04** ★ | Lantern foredeck at dusk: two folding wooden chairs, a blanket, a small stove pipe smoking gently, the river beyond. Calm centre | 5:4, 1250×1000 | Home §3 tile LANTERN; Rates head |
| **P05** ★ | The Heron saloon / galley: a long timber table under low lamps, an enamel stove, shelves of plain jars, nobody in shot. Calm centre | 5:4, 1250×1000 | Home §3 tile THE GALLEY; About tile; Galley tile |
| **P06** ★ | Detail: a wet mooring rope wound on a steel cleat, close | 5:4, 1000×800 | Home §3 mosaic; About mosaic; The Boats mosaic |
| **P07** ★ | Detail: two plain enamel mugs steaming on a wet deck rail at first light | 5:4, 1000×800 | Home §3 mosaic; About mosaic; The Boats mosaic; post 3 featured |
| **P08** ★ | Detail: a folded grey wool blanket and a book on a cabin bench by the window | 5:4, 1000×800 | Home §3 mosaic; About mosaic; The Boats mosaic |
| **P09** ★ | Detail: rain drops on a cabin window, the dark river and a far light blurred beyond | 5:4, 1000×800 | Home §3 mosaic; About mosaic; The Boats mosaic |
| **P10** ★ | 16:00 boarding: host Priya (40s, dark knit, no badge) holds the gangway rail as a couple with bags steps aboard, flat afternoon grey light | 3:2, 1500×1000 | Home §4 row 16:00; A Day Aboard row; The Crew head |
| **P11** ★ | 19:00 supper: cook Elias (50s) sets a dish on the long saloon table where six guests sit, lamps low, dark windows | 3:2, 1500×1000 | Home §4 row 19:00; A Day Aboard row; Galley head; The Crew row (Elias); post 2 featured |
| **P12** ★ | 11:00 leaving: a guest wheels a small bag along the pontoon toward the quay steps, grey morning, boats behind | 3:2, 1500×1000 | Home §4 row 11:00; A Day Aboard row; Getting Here head |
| **P13** ★ | 06:00 first light: a tea tray with a pot, two cups and bread left on a cabin hatch; inside, a kettle on a small stove; blue light | 3:2, 1500×1000 | Home §4 row 06:00; A Day Aboard row; Galley tile |
| **P14** ★ | 07:30 breakfast on deck: two guests at a small deck table with bowls and coffee, morning host Yusuf (30s) bringing a jug; mist lifting | 3:2, 1500×1000 | Home §4 row 07:30; A Day Aboard row; Galley tile; The Crew row (Yusuf) |
| **P15** ★ | 22:00 quiet hours: one cabin window lit low, deck lamp dimmed, still dark water, nobody visible | 3:2, 1500×1000 | Home §4 row 22:00; A Day Aboard row; FAQ head |
| **P16** ★ | The three boats moored in a row at pontoon 4, seen at night **from the far bank**, windows lit softly and reflected in still water, the quay dark behind | 2:1, 2000×1000 | Home §5 parallax band; The Boats head; Getting Here tile; post 1 featured |
| P17 | Harbour keeper Maren (50s, oilskin jacket) coils a line on the pontoon in early morning, the boats soft behind her | 2:1, 2000×1000 | About head; Getting Here tile; The Crew row (Maren) |
| P18 | The harbour room: a small timber office hut interior on the pontoon, a desk with a paper ledger, a lamp, keys on a board (no numbers), Priya writing | 2:1, 2000×1000 | Book head; Getting Here tile; The Crew row (Priya) |

- ★ = used on the home page (**16 positions, P01–P16**, ≥ 8 ✔).
- **Total 18 unique** (12–18 ✔).
- No photo repeats within any single page (checked in §4).
- Every tile photo (P02–P05) is composed with a **calm, darker centre** so the white label reads without a scrim.

---

## 7. Motion and scroll (sp-scroll; effects picked from stage-a's "scroll technique candidates")
Copy `pipeline/assets/sp-scroll/` unchanged to `assets/`.
- The JS loads in head, not deferred; the CSS is also added as an editor style.
- Only `sp-*` classes: no scroll listeners, GSAP, AOS, Lenis or jQuery.

| # | Effect | sp-* class | Where | Reference trigger / time / easing (CLASKA, RT(g)) | Ours |
|---|---|---|---|---|---|
| 1 | Heading rise out of a pale cover (T3) | `sp-reveal sp-reveal--up sp-reveal--wipe` on the `uk-cover` wrapper + theme `::after` cover | every h2 on home §2, §3, §4, §6, §7, §8 and all inner pages | `.blackline`, jquery.inview on viewport enter, 1 s, translateY 60 → 0, opacity held to 30 %, #EFEFEF cover wipes, ease | `--sp-dist: 24px; --sp-dur: 1s`; wipe 1.1 s built-in; cover `transform` 1 s ease, .1 s delay |
| 2 | Tile / row rise in sequence | `sp-stagger` (parent) + `sp-reveal sp-reveal--up` (children) | home §3 tile grid (6 tiles), §4 ledger rows, §6 facts cells, §7 news lines; inner tile rows, Crew rows | stage-a "(ours) tile grid rise", IO (sp-scroll), ~.6 s, stagger 80 ms → sp-scroll built-in .12 s step | `--sp-dur: .8s; --sp-dist: 20px` on these lists (set on the parent) |
| 3 | Parallax (required) | `sp-parallax` | §7.1 | see 7.1 | see 7.1 |

- **Theme CSS motions** (not sp-*; all off under reduced motion, `?sp-static`, no-JS and in the editor):
  - page fade-in 0.8 s ease after .2 s (T3);
  - strip cross-fade, hold 5 s, fade 800 ms ease-in-out (T1);
  - image hover `opacity .76` over **1 s ease** (T2);
  - link colour .3 s ease.
- **Not on**: the hero (photo, h1, lede, timeline), the masthead and strip, the price table, forms, FAQ `details`, legal text.
- **Not used**:
  - CLASKA's header shrink after 200 px (it needs a scroll listener; the masthead stays static);
  - sp-count, sp-marquee, zoom, mask.

### 7.1 Parallax (required)
| Where | Structure | Background layer | Foreground | `--sp-par` desktop / mobile | Reference motion |
|---|---|---|---|---|---|
| **Hero** (primary) | Group `uk-hero__photo alignfull sp-parallax` > `figure > img` | **P01** | none inside: the h1, lede and timeline are siblings below the photo, outside `.sp-parallax` | **8 % / 5 %** | CLASKA's slow 0.8 s page fade and 1 s dims: the photo "breathes" slowly as you begin to scroll |
| **River band** (home §5) | Group `uk-band alignfull sp-parallax` > `figure > img` | **P16** | none on the photo; the news-line caption is a sibling below | **10 % / 6 %** | same quiet drift; the river slides past more slowly than the page |
| Inner page heads | `uk-pagehead__photo sp-parallax` > `figure > img` | each page-head photo (§4) | none; h1 below | 8 % / 5 % | same |

- Parallax is kept on mobile.
- Reduced motion, `?sp-static` and the editor: no movement.
- **Acceptance**: `check-parallax.mjs` on desktop and mobile:
  - parallax Δ ≥ 6 px, and 0 under reduced motion;
  - ≥ 3 reveals hidden before entry and final after;
  - nothing transparent at the bottom of the page.
- `.sp-reveal` count ≤ 60 % of home blocks, and 0 in the hero.

---

## 8. Responsive rules (hard)
- **390 px first screen**:
  - Masthead 64 px with the "Menu" button; strip 44 px in flow; photo 390×260; h1 2.75rem in flow below the photo; timeline as a 3×2 grid.
  - **No vertical text, no absolutely positioned labels over text, no horizontal overflow.**
  - The sticker is not on the first screen.
- **Price table at ≥ 782 px**:
  - **Full container width**: `width: 100%`, `table-layout: fixed`, 960 px.
  - The price column is `white-space: nowrap; text-align: right; width: 10rem`, never clipped. Check at 800 and 1280.
  - `figure.wp-block-table { overflow: visible }` at ≥ 782.
- **< 782 px, every table stacks**:
  - Each row becomes a block: a 1 px `#CCCCCC` bottom rule, padding 14px 0.
  - The item is on line 1 and the price on line 2, right-aligned and nowrap.
  - The column label is a visible `<span class="uk-cell-label">` in the markup, not CSS `content:`.
- **Tile grid**: 3 → 2 (782–1023) → 1 column (< 782). The mosaic stays 2×2.
- **§2**: the logbook column goes above the paragraphs, full width, at < 782.
- **§4 ledger rows** at < 782:
  - The time goes on top (2.25rem), then the text, then the photo, full width at 4:3.
  - 1 px ink rules are kept.
- **§6 facts row**: 4 → 2×2 → 2×2 (the rules become a grid).
- **§7 news lines** at < 782: the date and chip on line 1, the title on line 2, the chevron hidden.
- **§8 River Letter**: stacks below 782, with the form under the text.
- **Nav row (T1)**:
  - At 1024–1279 the item padding drops to 6 px and the tracking to .12em.
  - At 782–1023 the nav row stays on 2 centred lines if needed (no overflow).
  - Below 782 the nav goes into the Menu overlay.
- One top menu only.

---

## 9. Similarity to the reference (target ≈ 80 %; numbers from reference-tokens.md)
| Dimension | Reference value (token) | Ukifune Hotel value |
|---|---|---|
| Ground | #FFFFFF ≈ 62 % (RT(a)) | #FFFFFF ≈ 58 % page / 50 % first screen |
| Ink | #000000 text and rules (RT(a)) | #0D0F11 (+5 % L) |
| Secondary grey | #666666 (RT(a)) | #666666 |
| Pale | #EFEFEF chips, reveal cover (RT(a)) | #EFEFEF chips, cover, ledger band, flat tile |
| Accent | one yellow sticker, 1.8 % (RT(a)) | amber #C98B3E sticker + one tick, < 0.5 % |
| Added colour | none | slate #5C6B78 (row): timeline, numerals, River Letter band, ≈ 6 % |
| First-screen saturation | 1.8 % (RT(a)) | ≤ 8 % target, cap 15 % |
| Body face / size / leading | Gothic sans, 12 px, lh 1.8, 400 (RT(b)) | Source Serif 4, 17 px, lh 1.85, 400 (row: serif) |
| Article face | Hiragino Mincho in article bodies (RT(b)) | Source Serif 4 / Fraunces; CJK Noto Serif TC / JP |
| Nav | caps, ~.15em, weight 500, 7 items, 30px 10px padding (RT(b)) | caps .8125rem, .16em, 600, 7 items, 20px 10px |
| Tile label | white caps ~20 px, .12em, centred, no scrim (RT(b), RT(e)) | Fraunces 500 caps 20 px, .14em, centred, no scrim |
| News line | 12 px; grey italic date; 8 px chip on #EFEFEF (RT(b)) | Fraunces 15 px line; italic grey label; 9 px chip on #EFEFEF |
| Container | 1000 header / news, 960 tiles, 1040 footer (RT(c)) | 1000 / 960 / 1040 |
| Header | logo centred, 3 px rule, nav 71 px, 1 px rule, strip 59 px, 1 px rule (RT(c), RT(d)) | wordmark row 104, 3 px rule, nav 56, 1 px rule, strip 48, 1 px rule |
| Tiles | 300×240 (5:4), 3 cols, gaps 30 / 30 (RT(c), RT(e)) | 300×240, 3 cols, gaps 30 / 30 |
| Mosaic / flat tiles | tile 4 is a 2×2 mosaic; flat logo-on-colour tiles (RT(e)) | tile 4 is a 2×2 mosaic; tile 6 flat on #EFEFEF |
| Sticker | yellow Ø80, −15°, on tile 1 top-left (RT(f)) | amber Ø80, −15°, tile 1 at 14 / 14 |
| Pager | vertical double chevron 16 px at the strip's right (RT(f)) | 12×16 double chevron at the strip's right |
| Radius / shadow | 0 / none (RT(d)) | 0 / none (only the label's text-shadow) |
| Footer | 3 px black top rule, 2 links left, "PAGE TOP" right, 9 px copyright (RT(c), RT(f)) | 3 px ink rule, 5 links left, "PAGE TOP" right, 10 px copyright |
| Photos | real, muted, airy, quiet, 5:4, no mask, no overlap (RT(e)) | real, muted, **low-key** (plan), 5:4 tiles, no mask, no overlap |
| Hero | no hero; masthead + grid (RT(c)) | plan: full-bleed photo 1440×420, title below, timeline |
| Page fade | `.wrap` 0 → 1, 0.8 s ease, +200 ms (RT(g)) | `.wp-site-blocks` 0 → 1, 0.8 s ease, +200 ms |
| Hover | img opacity .76, 1 s ease; link .3 s ease (RT(g)) | same |
| Heading reveal | translateY 60 → 0, 1 s, #EFEFEF cover wipes (RT(g)) | translateY 24 → 0 (≤ 30 px rule), 1 s, #EFEFEF cover scales away, 1 s ease |
| News paging | manual vertical slide by one line (RT(g)) | auto cross-fade, 5 s hold, 800 ms ease-in-out (no JS) |
| Slider | slick fade 5 s / 800 ms ease-in-out (RT(g)) | timing reused in the strip; no photo slider |
| Header shrink | after 200 px, JS (RT(g)) | not used (no scroll listeners) |
| Parallax | none | required: hero 8 %, band 10 % |

Our own content: all photographs, copy, the wordmark and the sticker text. No CLASKA images, logos, brand names or illustrations.

---

## 10. Forms (form contract v1: `steps/form-contract-v1` exists)
Read `pipeline/assets/forms/README.md`.
- Copy `shippress-forms.php` unchanged to `inc/`, and the CSS + editor JS unchanged to `assets/`; `require` it in functions.php.
- Patterns stay literal block markup with a small PHP island for `shippress_form_slot`.
- **No form on the home first screen. No `sp-reveal` on any form or its wrapper.**

- **Book a Night (`book`, booking page)**:
  - Section "Ask for your night": a 640 px column on white, under a 3 px ink rule. `shippress_form_slot( kind: contact, fallback: … )`.
  - Fallback: a buffered literal mailto button "**Email the harbour room**" (`wp-element-button`, `mailto:stay@ukifune-hotel.example?subject=<forms_book_subject>`), plus the sentence: "Opens your email app. Send your dates, the boat or cabin, the number of guests and children, and whether you want supper."
    - Never link it to /book/ or /contact/.
  - Recommended CF7 fields (readme only; the theme does not create them), all with visible labels:
    - name*
    - email*
    - phone
    - arrival date*
    - nights (1–7)*
    - boat / cabin (select: Heron cabin / Reedling cabin / Lantern / No preference)*
    - guests (1–4)*
    - children under 12 (0–2)
    - galley supper (checkbox)
    - message (textarea)
    - consent checkbox* ("Ukifune Hotel may reply to me about this request")
    - submit "Ask for this night"
- **Contact (`contact`)**: the same slot, kind contact. Fallback button "**Email us**" → `mailto:hello@ukifune-hotel.example?subject=<forms_contact_subject>`, plus a one-line note. Fields: name*, email*, subject, message*, consent*.
- **The River Letter (`newsletter`)**:
  - A standalone page. The form panel sits on **slate** `#5C6B78`: radius 0, padding 64 px, white text, 3 px white top rule.
  - Slot: `shippress_form_slot( kind: newsletter, email: hello@ukifune-hotel.example, label: forms_email, submit: forms_subscribe, notice: forms_mail_notice, subject: forms_mail_subject )`.
  - Fields: email* (required, `type=email`), submit, and the visible notice.
- **Home §8**: the same newsletter slot on the slate band (dark tokens). **Footer**: a link only, no form.
- **Plugin order** (shared helper):
  - Newsletter: MailPoet (explicit id) → MC4WP. CF7 / WPForms only with an explicit dedicated newsletter id, never by reusing the contact form.
  - Contact: CF7 → WPForms.
  - Without plugins: the required email field + submit (native mailto POST with the entered address) + the visible notice. Never claim success.
- **Tokens** (style.css → theme.json presets):
  - **Light** (white / pale grounds: Book, Contact):
    - `--sp-form-accent: var(--wp--preset--color--ink)` #0D0F11; `--sp-form-on-accent: var(--wp--preset--color--base)` #FFFFFF.
    - `--sp-form-radius: 0` (RT(d)).
    - `--sp-form-focus: var(--wp--preset--color--slate)` #5C6B78 (2 px outline, offset 2 px).
    - `--sp-form-surface: #FFFFFF`; `--sp-form-text: #0D0F11`.
    - Inputs: 1 px ink border, 48 px high, Source Serif 4 400 1rem; hover border `#666666`.
    - Labels: Source Serif 4 600 .6875rem caps, ls .14em, `#0D0F11`.
    - Submit: filled ink, caps .75rem .16em, 48 px; hover `#666666`.
    - Checkbox / radio `accent-color: #0D0F11`.
    - Error: text and border `#A4262C`, message below the field.
    - Success: panel `#EFEFEF` with a 3 px ink left rule and ink text.
  - **Dark** (`.uk-dark`: home §8 band and the River Letter panel, on `#5C6B78`):
    - surface `#4A5762`; text `#FFFFFF`.
    - accent `#FFFFFF`; on-accent `#0D0F11`.
    - focus `#C98B3E` (2 px), the one larger use of amber.
    - borders rgba(255,255,255,.6); labels `#E6EAED`.
    - error `#FFC9C4`; success `#D9F0E0`.
  - States styled: input, textarea, select, checkbox / radio, label, submit, focus-visible, disabled, error, success.
  - Scoped to the CF7, WPForms, MailPoet and MC4WP classes (plus Jetpack / `.wp-block-form`) and `.sp-newsletter-fallback`. No global input or form selectors.
- **i18n semantic keys** in `inc/i18n/en.php`:
  - Extract with `L10N_SEMANTIC=1`.
  - Five locales (en / zh-TW / ja / fr / de), written as local rewrites, not literal translations.
  - Translate the dynamic block attributes too.
  | Key | English text |
  |---|---|
  | `forms_email` | "Email address" |
  | `forms_subscribe` | "Send me The River Letter" |
  | `forms_mail_notice` | "This opens your email app. Send the message to subscribe; you are not subscribed yet." |
  | `forms_mail_subject` | "Subscribe to The River Letter" |
  | `forms_contact_subject` | "Question for the harbour room" |
  | `forms_book_subject` | "A night aboard: booking request" |
  | `contact_email` | "Email us" |
  | `book_email` | "Email the harbour room" |
  | `forms_contact_note` | (contact fallback sentence) |
  | `forms_book_note` | (booking fallback sentence above) |
  - Check the rendered label, button, notice and subject in all five locales.
- **Validation**:
  - `form-runtime-check.php` in five locales without plugins, and `repo-gates.sh forms`.
  - A real CF7 check at 390 px and desktop, on light grounds (Book, Contact) and dark grounds (home §8, River Letter). Never submit.

---

## 11. Home acceptance checklist (stage 1, en, `?sp-static` for shots)
- [ ] **Masthead**:
  - 1000 box; wordmark centred.
  - **3 px ink rule** over the 7-item caps nav, then a **1 px rule**.
  - Strip with italic grey label + #EFEFEF chip + line + vertical double chevron, then a 1 px rule.
  - "**BOOK** A NIGHT →" top right; language codes top left.
  - Exactly one menu.
- [ ] **Hero photo**: P01 **full-bleed** 1440×420 directly under the strip, **no text on it**, `sp-parallax` 8 % (5 % mobile). The scene reads: guest stepping from the pontoon to the deck, kettle glow in the window, dark far bank.
- [ ] **Below the photo**: h1 "Sleep on the river." Fraunces 300 **4.5rem**, one line, left. Eyebrow + 32-word lede + link on the right.
- [ ] **Timeline**: 6 ticks (16:00 → 11:00) on a 1 px slate line; the 06:00 tick is amber; it ends above y 900. Not vertical, no dots.
- [ ] **First screen**:
  - Saturation ≤ 8 % (`check-first-screen.py --max 15` passes).
  - No table, form or search.
  - Page fade-in only in motion mode.
- [ ] **§2**: logbook column (5 ruled facts) + 3 paragraphs of ≥ 50 words. Home ≥ 250 words (≈ 610).
- [ ] **§3 tiles**:
  - 3×2 grid at 300×240 with 30 px gaps.
  - White caps labels on the photos, no scrim.
  - Tile 4 is a 2×2 mosaic; tile 6 is flat #EFEFEF with an ink label.
  - Amber Ø80 sticker rotated −15° on tile 1.
  - Hover dims to .76 over 1 s.
- [ ] **§4**: `#EFEFEF` band; 6 ledger rows under a 3 px rule (time, text, 240×180 photo); 06:00 amber tick; stagger.
- [ ] **§5**: full-bleed P16 band 1440×600, parallax 10 %, nothing on the photo, news-line caption below. `check-parallax.mjs` passes on desktop and mobile.
- [ ] **§6**:
  - Rate table **full width at 800 and 1280**; price column nowrap, right-aligned, not clipped; stacks at 390.
  - Prices exactly as §0.
  - Facts row of 4 cells.
- [ ] **§7**: 3 news lines (italic date, chip, title, chevron) under a 3 px rule.
- [ ] **§8**: slate River Letter band with the newsletter slot (email + submit + notice), dark tokens, no reveal.
- [ ] **§9**: footer with a 3 px rule, links left, PAGE TOP right.
- [ ] **T3**: every h2 rises out of a #EFEFEF cover in motion mode. Static, no-JS and reduced motion show final headings with no cover.
- [ ] **Images**: 16 unique home images (≥ 8); no repeats; none with text, logos or boat names; 0 cut-outs; each ≤ 300 KB.
- [ ] **390 px**: no overflow; no vertical or absolute labels over text in the first screen; masthead 64 px with Menu; timeline 3×2.
- [ ] **Fonts**: theme.json fontFace (Fraunces, Source Serif 4, Noto Serif TC / JP subsets); editor = front end; `inc/editor-lang.php` present.
- [ ] **Reveal**: none in the hero, on the table or on forms. Reduced motion and no-JS show everything.
- [ ] `auto-gates.mjs … en … 1 1` gives pass=true.
