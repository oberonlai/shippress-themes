# Hama Marine: design spec (stage 1 spec, binding for implementation)

Row b44-2 · type **store** (WooCommerce shop, product, cart, checkout and account templates styled to match; checkout must work) · archetype card-mosaic · nav **centered** · hero **product-grid / on-solid-panel / logo-row** · page_structure **spec-catalogue** · font_direction **sans** (Manrope / Figtree + Noto Sans TC / JP, gothic/hei) · **Imagery: photo** (stage-a `IMAGERY: photo`; real high-key documentary photographs, STYLE string in §6).
Main reference: **Snow Peak** (https://www.snowpeak.co.jp/). No secondary reference. Tokens: `brand/reference-tokens.md`, cited below as RT(a)…RT(g). Screens: `brand/ref/snowpeak-first.png`, `scroll-sp-900.png`, `scroll-sp-1800.png`, `scroll-sp-2700.png`, `scroll-sp-3600.png`, `scroll-sp-5400.png`.

How the implementer should picture it: **Snow Peak's quiet white catalogue of gear laid out for use, turned into a boat chandlery's daylight bench.** Keep these Snow Peak features:
- the **flush three-pane photo hero** (one 60 % pane + two stacked 40 % panes, 0 gap, 0 radius) with a big caps title lying **across the lower seam**, a small dot pager with a hairline, and the panes slowly cross-fading;
- the **docked cell bar** at the foot of the first screen: two solid cells, then hairline-divided cells;
- the **mixed-size banner mosaic** (wide 2:1, squares, one tall card with a pale-grey plate) on a **16 px gutter**;
- the **dim photograph band with a row of white circle medallions and one flat grey button**;
- radius 0 everywhere, no shadows, white pages with `#F5F5F5` bands, 140 px section rhythm, Latin 40 px section titles with a small grey subtitle.

The first screen follows the plan: **product-grid**, the title **on a solid panel**, a **logo row** at the foot. All photographs, copy, wordmarks and icons are our own. Nothing is taken from Snow Peak: no images, text, logos, brand names or icons.

---

## 0. Fixed brand facts (identical on every page and in every locale; brand.md is written from this list)

- **Name**: Hama Marine. "Hama" is a word for the shore, and the founder's family name. Explain once on About.
  - Wordmark: "HAMA MARINE" in Manrope 700 caps, ls .28em, with the sub-line "CHANDLERY · EST. 1994" in Figtree 600 .625rem caps, ls .2em, `#666666`. Our own SVG mark to its left: a 20×20 rope-coil glyph (three concentric open arcs, 1.5 px ink stroke). The wordmark stays Latin in every locale.
- **Founded 1994** by **Ada Hama**, who started with one bench, a rope wall and a book of yard accounts.
- **Place**: **Ropewalk Yard 3, East Basin, Port Calloway** (fictional, internationally neutral harbour town).
  - 6 minutes on foot from the Harbour Gate bus stop. 8 customer parking bays in the yard. Hand trolleys to the pontoons, free, returned by closing.
- **Hours** (identical in the logo row, home §6, Visit, FAQ, footer):
  | Day | Counter |
  |---|---|
  | Monday–Friday | **07:30–17:30** |
  | Saturday | **08:00–15:00** |
  | Sunday (April–October) | **09:00–12:00** |
  | Sunday (November–March) | closed |
  - **Yard deliveries**: Tuesday and Thursday, **10:00–14:00**, within East and West Basin.
- **Counter services and prices (6 items, EUR)**. The same list on Home §6, Services & Prices and FAQ, in every locale:
  | Service | Price |
  |---|---|
  | Rope cut to length and whipped (rope bought here) | Free |
  | Three-strand eye splice, up to 14 mm | €18 |
  | Double-braid eye splice, up to 12 mm | €32 |
  | Coating tinted and shaken, per tin | €4 |
  | Yard delivery within the basin, per drop (free over €250) | €12 |
  | Rigging check at your berth, 1 hour | €55 |
- **Stocked products (WooCommerce, 8; the same names and prices on Home §2/§4, catalogue pages and the shop)**:
  1. Three-strand polyester rope, 12 mm — **€3.40 / m** (Rope & Line)
  2. Double-braid polyester halyard, 10 mm — **€4.90 / m** (Rope & Line)
  3. HMPE-core sheet line, 8 mm — **€6.80 / m** (Rope & Line)
  4. Tung-oil varnish, 750 ml — **€29** (Coatings)
  5. Epoxy primer kit, 750 ml — **€46** (Coatings)
  6. Copper-free antifouling, 2.5 l — **€112** (Coatings)
  7. Bronze horn cleat, 150 mm — **€38** (Hardware)
  8. Bronze D-shackle, 8 mm — **€12.50** (Hardware)
- **Yard account flow (4 steps; prose rows, never a step grid)**:
  1. Send the yard's name, VAT number and the two people who may sign for orders (form on Yard Accounts or `accounts@hama-marine.example`).
  2. Lars replies within **2 working days** and sets a credit line (**from €1,500**).
  3. Order at the counter, by phone or by email under your account number; collect or take a Tuesday/Thursday delivery.
  4. One **monthly statement**, **30-day terms**, **8 % off list** on rope, coatings and hardware.
- **People (7, fictional)**:
  - **Ada Hama**: founder (1994); buys rope and hardware. Photo P04 (the counter scene; she is the one holding the drawing).
  - **Joaquín Ferrer**: counter lead and splicer. Photo P15.
  - **Nkechi Obi**: coatings desk; tints and test boards. Photo P11.
  - **Lars Henning**: yard accounts and deliveries. Photo P14.
  - **Mei Chen**: rigging checks at the berth.
  - **Samir Haddad**: stock room and the Saturday counter. Photo P17.
  - **Ruth Ellery**: online orders and *Bench Notes*.
- **Stories (3 posts; all fictional)**:
  1. "**Why we still whip every rope end by hand**" — category "On the bench"; tags "rope", "splicing". Featured P10.
  2. "**Choosing a varnish for a teak rubbing strake**" — category "Coatings"; tags "varnish", "teak". Featured P18.
  3. "**Spring commissioning: what yards ask for first**" — category "Yard notes"; tags "commissioning", "yard-accounts". Featured P08.
- **Recipients**: `counter@hama-marine.example` (contact, orders), `accounts@hama-marine.example` (yard accounts), `notes@hama-marine.example` (*Bench Notes*, monthly, first Tuesday).
- **Fictional stocked marks** (text wordmarks in the logo row only; never drawn as logos): KELVANE ROPEWALK · ORRIN BRASS · SALTMERE COATINGS · TIDEWICK · HOLLIS BLOCKS. State on About that they are small makers the shop buys from (fictional names).
- **Never**: awards, media mentions, ratings, "guaranteed", certifications, real rope/paint/hardware brands, real towns.
- **Daily routine** (brand.md "day" section): the counter opens at 07:30 with yard orders already pulled from the stock room; rope is cut and whipped through the morning; Tuesday and Thursday deliveries leave at 10:00; coatings are tinted after lunch; the bench is cleared and the trolleys counted at 17:30.

---

## 1. Signature techniques (three, obvious at a glance; do not soften)

### T1: Flush three-pane product hero, giant caps title on a solid panel across the seam (Snow Peak hero, https://www.snowpeak.co.jp/ top; RT(e), RT(f), RT(g); `ref/snowpeak-first.png` y 204–835)
- **Reference**:
  - Left pane **60 % × 631 px** (≈1.37:1) and a right column of **two stacked panes** (≈2.0:1 over ≈1.2:1). Flush: **0 gap, 0 radius, no border**.
  - A ~110 px **white caps title with wide tracking** sits low and **crosses the vertical seam** between the left pane and the lower-right pane, with a small tagline above it.
  - A **dot pager** (8 px dots) on a **1 px hairline** at the lower right.
  - Panes **cross-fade** (fade speed 3000 ms, autoplay 3000 ms).
- **Ours** (`hm-hero`, home first screen):
  - Group `alignfull`, CSS grid `grid-template-columns: 60% 40%; grid-template-rows: 1fr 1fr` (right column split **52 % / 48 %**), height `clamp(420px, 43.8vw, 680px)` (**631 px at 1440**), y 104–735. Gap 0, radius 0.
  - **Pane A** (left, rows 1–2, 864×631): `figure` holding **two stacked `img`**: **P01** (state 1) and **P02** (state 2), `object-fit: cover`.
  - **Pane B** (top right, 576×328 ≈ 1.76:1): **P03**, wrapped in `sp-parallax` (`--sp-par: 6%`; see §7.1).
  - **Pane C** (bottom right, 576×303 ≈ 1.9:1): **P04**.
  - **Solid panel** (`hm-hero__panel`): `#5E7A74`, docked **bottom-left of Pane A** (left 0, bottom 0), width **min(960px, 66.7vw)** — at 1440 it runs to x 960, i.e. **96 px across the seam onto Pane C**. This crossing is the Snow Peak title-across-the-seam; it must not stop at the seam.
    - Padding 32px 48px 36px 48px.
    - Tagline: Manrope 300 **1.5rem**, ls .06em, white `#FFFFFF`, one line: "Rope, coatings and brass, laid out in daylight before they go aboard."
    - h1: "**DECK READY**", Manrope 300, **clamp(4.25rem, 7.2vw, 6.5rem) / 1**, **caps, ls .08em**, white, one line, margin-top 12 px.
    - Panel height ≈ 222 px (y ≈ 513–735).
  - **Pager** (`hm-pager`): bottom-right of Pane C, right 40 px, bottom 28 px: a **120 px × 1 px white 80 % hairline** with **2 dots** (8 px circles) above its right end, gap 12; active dot white, inactive white 40 %. `aria-hidden`.
  - **Cross-fade**: P02 sits over P01 at opacity 0. Under `@media (prefers-reduced-motion: no-preference)` with a selector starting `html.sp-js:not(.sp-no-motion) .hm-hero__b`: keyframes on a **12 s cycle** — hold 3 s, fade in 3 s, hold 3 s, fade out 3 s (RT(g) slick speed/autoplay 3000 ms), `ease`. The pager's active dot swaps with the same keyframes. Static, no-JS, `?sp-static`, editor: P01 only, dot 1 active. Opacity only; not an `sp-reveal`.
- **Do not dilute**: 60/40 flush panes with **zero gap**; the title is **giant caps with wide tracking** (not sentence case, not ≤3.5rem); the panel **crosses the seam**; the panes are photographs filling the boxes (no white margins, no cards, no radius).
- **Inner continuation** (`hm-head`, **7 inner pages**: About, Rope & Line, Coatings, Hardware, Yard Accounts, Services & Prices, Visit): the same grid at **360 px** high (60 % pane + two 180 px stacked panes), same `#5E7A74` panel docked bottom-left, width min(760px, 60vw) crossing the seam by ≥ 40 px, h1 Manrope 300 **3.5rem caps ls .08em** white, a one-line tagline in Manrope 300 1.125rem. No cross-fade, no reveal. Images per page in §4.

### T2: Docked cell bar — two solid cells + five hairline wordmark cells (Snow Peak bottom bar; RT(c), RT(f); `ref/snowpeak-first.png` y 835–900)
- **Reference**: a **63 px** bar flush under the hero, full width: **two solid cells 288 px each** (oxblood with an icon, graphite with an icon, white bold text) then **three white cells** with centred 15 px text split by **1 px vertical hairlines**.
- **Ours** (`hm-logorow`, home first screen, y 735–799, `alignfull`, **64 px**, white, 1 px `#DADADA` bottom rule):
  - Cell 1 (**288 px**, `#5E7A74`): own 18 px line icon (ledger book) + "Open a yard account" — Figtree 600 .9375rem, white, ls .04em. → /yard-accounts/.
  - Cell 2 (**288 px**, `#3E3E3E`): own 18 px line icon (map pin) + "Visit the counter" — same type. → /visit/.
  - Cells 3–7 (`1fr` each, 172.8 px at 1440): the **five fictional stocked marks** as text wordmarks, centred, each set differently so it reads as a logo row, all in `#3E3E3E`, opacity .8:
    - KELVANE ROPEWALK — Manrope 800 .75rem, ls .22em
    - ORRIN BRASS — Figtree 400 italic .9375rem, ls .02em
    - SALTMERE COATINGS — Manrope 600 .6875rem, ls .3em
    - TIDEWICK — Manrope 300 1.125rem, ls .12em
    - HOLLIS BLOCKS — Figtree 700 .8125rem caps, ls .14em
  - **1 px `#DADADA` vertical hairlines** between cells 3–7, inset 18 px top/bottom (RT(f)). An `h2` visually hidden "Makers on our shelves" precedes the row for screen readers.
  - Hover on cells 1–2: background darkens 8 % over .3 s.
- **Do not dilute**: the bar touches the hero (0 gap), solid cells are **flat and full height**, exactly two of them, the rest are hairline-divided white cells. Not pills, not buttons with margins.
- **Inner continuation** (`hm-bar`, same 64 px bar, the two solid cells + **five text link cells** instead of wordmarks), as the **foot of the last content section** on **6 inner pages**: Rope & Line, Coatings, Hardware (link cells: the other catalogue pages + Prices + FAQ), Yard Accounts, Services & Prices, Visit. Also above the site footer on every page.

### T3: Mixed-size spec mosaic on a 16 px gutter (Snow Peak banner mosaic; RT(c), RT(e); `ref/scroll-sp-1800.png`)
- **Reference**: in a 1280 box, a left column of a **wide 632×341 banner** over **two 308×308 squares**, beside a **tall 632×631 card** whose lower part is a **pale-grey `#F5F5F5` plate** carrying the text; **16 px gutters**, radius 0, text either on the photo foot or on the plate.
- **Ours** (`hm-mosaic`, home §2 "On the bench this week"): container **1280** (`wide` 1330 token, content 1280 here), grid 2 columns `1fr 1fr`, gap **16 px**:
  - **Left column**:
    - Card 1 (wide, 632×341, 1.85:1): **P05** rope wall. Label at the photo foot on a **white 92 % strip 56 px high**: "ROPE & LINE" Manrope 600 .875rem ls .16em + spec line Figtree 400 .8125rem `#3E3E3E` "Three-strand, double-braid, HMPE-core · 6–24 mm · from €3.40 / m", and a thin long arrow (own SVG, 40×8, 1 px) at the right (RT(f) "thin long arrow in banners").
    - Cards 2–3 (squares 308×308, side by side, gap 16):
      - Card 2: **P07** brass. Label on the photo foot (white text, `text-shadow: 0 1px 8px rgba(0,0,0,.35)`, no box): "BRASS & BRONZE" + "Cleats, shackles, blocks · from €12.50".
      - Card 3: **P08** yard. Same label style: "YARD ACCOUNTS" + "30-day terms · 8 % off list".
  - **Right column**: Card 4 (tall, 632×631): **P06** coatings shelf in the top **395 px** (1.6:1), then the **`#F5F5F5` plate 236 px**: eyebrow "COATINGS DESK" Figtree 600 .6875rem ls .2em `#666666`; title "Varnish, primer and antifouling, tinted while you wait" Manrope 400 1.75rem / 1.3 `#0D0D0D`; spec line "Tung-oil varnish €29 · Epoxy primer kit €46 · Copper-free antifouling €112"; thin long arrow.
  - Every card is one link. Hover: `img { transform: scale(1.03) }` over 1 s `cubic-bezier(.22,1,.36,1)` inside `overflow: clip`.
  - Motion: parent `sp-stagger`, each card `sp-reveal sp-reveal--up` (§7).
- **Do not dilute**: **mixed sizes** (one wide, two squares, one tall with a pale plate) — never four equal cards; **16 px** gutter exactly; radius 0; no shadows.
- **Inner continuation** (same component and tokens):
  | Page | Mosaic |
  |---|---|
  | Rope & Line | wide: three-strand (P10) · squares: double-braid (P15), HMPE-core (P05) · tall plate: "Splicing at the counter" (P09) |
  | Coatings | wide: varnish (P18) · squares: primer (P02), antifouling (P06) · tall plate: "Test boards on the bench" (P11) |
  | Hardware | wide: cleats (P07) · squares: shackles (P12), blocks (P03) · tall plate: "Bring the old fitting" (P04) |
  | Shop (WooCommerce archive) | products as T3 cards: first product wide, next two square, fourth tall with plate; then a regular 3-up grid of square cards with the plate under each (16 px gutter, radius 0) |
  | Journal (posts index) | first post wide, the other two square, with the date + category on the photo foot |

### T4 (support, not counted): dim band with five circle medallions + one flat grey button (`ref/scroll-sp-3600.png`) — home §5, see §3 note 5.

---

## 2. Key visual concept

### (1) Reference first screen: concept, story, signature motion
- **Concept**: Snow Peak opens on **three flush daylight/dusk photographs of gear in use** — a vehicle with a roof tent in a forest camp (large pane), a lakeside table and chairs set from a car's tailgate (top right), two people at a lit dusk table under a tarp (bottom right) — with a giant white serif caps word "FIELD RISE" and a small tagline lying across the lower seam, a dot pager, and a **docked bar of two solid cells and white text cells** at the foot.
- **Story**: "**a base for play, as you like it**": gear is shown **ready for use, in the place it will be used**, by people about to use it. Nothing is cut out; the product is the scene.
- **Signature motion**: the panes **cross-fade slowly (3 s)** while the title stays still; on scroll, content **rises 30 px and fades in over 2–3 s**; photographs and logos settle from a slow scale over 10 s.

### (2) Our translation (boat chandlery; same composition idea, same motion idea, same image type: real photographs, high-key)
- **The scene**: the chandlery's "base" is **the bench by the open shutter in the morning**, where yards and owners compare gear in daylight before it goes aboard.
  - **Large pane (P01)**: rope coils, brass fittings and tins of varnish set out in a loose grid on a worn wooden bench, a paper tag on each coil (blank), daylight from the left. Its second state (**P02**) is the same bench later: varnish and primer tins opened, a stir stick and test strips of wood.
  - **Top right (P03)**: a paper nautical chart open on the bench with brass dividers and one bronze shackle on it (the "where it will be used" pane, like Snow Peak's lakeside table).
  - **Bottom right (P04)**: a yard owner and Ada at the counter, checking a bronze cleat against a pencil drawing (the people pane, like Snow Peak's dusk table).
- **The plan's composition, how it is applied**: product-grid = the three flush panes are a grid of products in use; on-solid-panel = the giant caps title sits on a `#5E7A74` panel instead of over the photo, still crossing the seam; logo-row = the docked bar keeps its two solid cells and turns its white cells into the makers on our shelves.
- **The story**: "**gear laid out in daylight, compared on the bench, then carried down to the boat**" — "DECK READY".
- **Motion**: the large pane cross-fades bench state 1 → 2 → 1 (3 s fades); the chart pane drifts on `sp-parallax`; below the fold the spec mosaic rises 30 px with a stagger (T3), and the medallion band drifts on parallax.

### (3) KV checklist (all on the home first screen at 1440×900, visible)
| # | Reference element | Our counterpart | Position (1440×900) | Motion | Image |
|---|---|---|---|---|---|
| 1 | Large left pane, 60 % × 631, gear in use in its place | Bench photo: rope coils, brass fittings, varnish tins in a grid on a worn bench | x 0–864, y 104–735 | 12 s cross-fade P01 ↔ P02 (3 s fades); static = P01 | **P01**, **P02** |
| 2 | Two stacked right panes (place + people) | Top: open paper chart with brass dividers and shackle. Bottom: Ada and a yard owner checking a cleat against a drawing | x 864–1440, y 104–432 / 432–735 | top pane `sp-parallax` `--sp-par: 6%` | **P03**, **P04** |
| 3 | Giant caps title + small tagline across the lower seam | "DECK READY" Manrope 300 6.5rem caps ls .08em + tagline, on a solid `#5E7A74` panel docked bottom-left, crossing the seam by 96 px | x 0–960, y 513–735 | none (no reveal on hero) | — |
| 4 | Dot pager on a 1 px hairline, lower right | 2 dots + 120 px hairline, white | x 1280–1400, y ≈ 700 | active dot follows the cross-fade | — |
| 5 | Docked bar: 2 solid cells + hairline text cells | Logo row: teal "Open a yard account" + graphite "Visit the counter" + 5 fictional maker wordmarks with hairlines | x 0–1440, y 735–799 | hover darken .3 s | — (text + own icons) |
| 6 | Banner mosaic begins right under the fold | Top of §2 spec mosaic: section title "On the bench this week" visible at the bottom of the first screen | y 799–900 (title at y ≈ 860 with the 60 px top padding used only for this first section) | sp-stagger rise (below fold) | P05 (top edge only) |

The images P01–P05 are in §6.

---

## 3. Home page

### First-screen composition (1440×900)
**hero_composition = product-grid · hero_text = on-solid-panel · hero_footer = logo-row · hero_fingerprint = product-grid/on-solid-panel/logo-row**
- **Header** (`hm-header`, y 0–104, white, centred nav per plan, not sticky):
  - Row 1 (56 px): wordmark centred. Left (x 56): language switcher of five short codes "EN · ZH · JA · FR · DE", Figtree 600 .6875rem caps ls .12em `#666666`. Right (x 1384, right-aligned): "Shop" text link + cart icon with count (WooCommerce), Figtree 600 .8125rem. These are links, not a second menu.
  - Row 2 (48 px): the **single top menu**, centred, 7 items, Figtree 600 .8125rem ls .06em `#0D0D0D`, gap 36 px: Rope & Line · Coatings · Hardware · Yard Accounts · Services & Prices · Visit · Journal. Hover `#5E7A74` .3 s; current page 1 px underline offset 6 px.
  - 1 px `#DADADA` rule under the header (y 104).
- **product-grid, how**: T1 grid above (y 104–735). Each pane is a flush photograph (`object-fit: cover`); P01 `object-position: 50% 55%`, P03 `50% 50%`, P04 `40% 45%`. Nothing but the panel and pager is laid over the photos.
- **on-solid-panel, how**: T1 panel. The text is never set directly on a photograph. White on `#5E7A74` = contrast 4.6:1 (AA for the 1.5rem tagline and large h1).
- **logo-row, how**: T2 bar, y 735–799, flush with the hero foot.
- Below (y 799–900): §2's section title row is visible.
- **Saturated share**: `#5E7A74` (HSV S .23) and `#3E3E3E` are not counted; saturated pixels come only from photo detail (brass, rope tan) — target **≤ 8 %**, cap 15 % (`check-first-screen.py --max 15`), plan cap 30 %. Photos must stay high-key and low-saturation (§6).
- No table, no form, no search box, no giant centred text, no cut-out. Exactly one menu.
- **Responsive**:
  - **1024–1279**: same grid; panel min(960px, 66.7vw); h1 clamp → ≈ 5.3rem at 1280; logo-row solid cells 240 px, wordmark cells 1fr.
  - **782–1023**: grid 60/40 kept, height 420; panel width 72vw, h1 4.25rem; logo-row: two solid cells 50 % each on row 1 (56 px), five wordmark cells on row 2 (56 px, hairlines).
  - **< 782 (390×844), all normal flow**:
    - Header 60 px: wordmark centred, "Menu" button right (core navigation overlay, visible text "Menu"), cart icon left. Language switcher inside the overlay foot.
    - Pane A full width **390×292** (P01, cross-fade kept).
    - **Panel in flow directly under Pane A**, full width, flush: padding 20px 16px 24px; tagline Manrope 300 1rem (2 lines); h1 **3rem / 1.02** ("DECK / READY" may wrap to 2 lines), ls .06em. It does **not** overlap the photo.
    - Panes B and C side by side, **195×146 each**, flush (parallax on B with `--sp-par: 4%`).
    - Logo row: the two solid cells side by side (195 px each, 56 px, label .8125rem, may wrap to 2 lines centred); the five wordmarks in a **3 + 2 grid** of 48 px cells with hairlines. No horizontal scroll, no marquee.
    - **No vertical text, no absolutely positioned labels over text, no horizontal overflow.** The pager is hidden < 782.

### Block order (centred header → product-grid hero + panel + logo row → spec mosaic → "the bench" narrative with dated facts → shelves spec catalogue → dim medallion band (parallax) → counter services & prices → yard account rows + slim bar → journal rows → Bench Notes newsletter → slim bar + footer)
Section rhythm: **140 px** top padding desktop, 80 px mobile (RT(c)); container 1230 (`content`), 1280 for the mosaic. Section titles: **Latin 2.5rem Manrope 400 centred, ls .02em + subtitle Figtree .8125rem `#666666` ls .12em centred 12 px below** (RT(b) "Latin 40px centred + 14px subtitle in grey"), except §3 and §8 which use the left-column title (RT news layout).

| § | Block | Purpose | Layout & images | Copy |
|---|---|---|---|---|
| 0 | Header | wordmark, single centred menu, shop/cart | — | menu |
| 1 | Hero + logo row (KV, T1 + T2) | gear laid out for use; the two ways in | **P01/P02, P03, P04** | tagline 11 words, h1 2 words, 2 cell labels |
| 2 | "On the bench this week" (T3) | the four doors into the catalogue | white; 60 px top padding (only this one, so the title shows in the first screen); 1280 mosaic | 4 titles + 4 spec lines |
| 3 | "The bench" (narrative) | who we are and how the counter works | white; see note 1; **P09** | **3 paragraphs × 50–70 words** + 4 fact rows |
| 4 | "On the shelves" (spec catalogue) | what lines are stocked, with specs | `#F5F5F5` band; see note 2; **P10, P11, P12** | 3 × (title + 5 spec rows + link) |
| 5 | Medallion band (T4, parallax) | the five things the counter does | full-bleed dim photo; see note 3; **P13** | 5 labels + 1 button + 22-word line |
| 6 | "Counter services and prices" | the 6 prices + hours | white; see note 4 | 6 rows + 40 words |
| 7 | "Yard accounts" | how a yard opens an account | white; see note 5; **P14**; ends with the slim T2 bar | 4 prose rows × 25 words |
| 8 | "Journal" (news rows) | 3 posts | white; see note 6 | 3 titles |
| 9 | "Bench Notes" (newsletter) | monthly letter | `#F5F5F5` band; see note 7 | 30 words + form slot |
| 10 | Slim bar + footer | contact, hours, links | see note 8 | — |

Notes:
1. **§3 "The bench"** (RT news layout, `ref/scroll-sp-900.png`): 1230 box, 2 columns **300 + 885**, gap 45.
   - Left: "THE BENCH" Manrope 400 2.5rem caps ls .04em; subtitle "Hama Marine since 1994" Figtree .8125rem `#666666`; then at the column foot a text link "About the shop ›" Figtree 700 .875rem.
   - Right: three narrative paragraphs, Figtree .9375rem / 1.75 `#0D0D0D`, max-width 720. Draft (brand.md may polish; keep facts):
     - "Hama Marine is an independent chandlery on Ropewalk Yard, a short walk from the pontoons of East Basin. Ada Hama opened it in 1994 with one long bench, a rope wall and a book of yard accounts, and the bench is still the middle of the shop."
     - "Most of what goes aboard is laid out there first. You can unroll a halyard beside your old one, hold a cleat against your drawing or brush two varnishes onto a test board before you choose. Joaquín splices while you wait, and Nkechi tints coatings at the desk behind him."
     - "Boatyards and owners use the counter in the same way. Yards keep an account with monthly statements and Tuesday and Thursday deliveries; owners come in on a Saturday morning with a list. Either way, someone who has done the job will look at it with you."
   - Under the paragraphs: **P09** at 885×498 (16:9), radius 0, `sp-reveal sp-reveal--zoom`.
   - Under P09: 4 fact rows (1 px `#DADADA` rules, like the news rows): date-style grey label left (Figtree 600 .9375rem `#8A8A8A`, tabular, 120 px) + text: "1994 · Ada Hama opens the bench on Ropewalk Yard" / "07:30 · The counter opens, Monday to Friday" / "Tue · Thu · Yard deliveries, 10:00–14:00" / "6 min · On foot from the Harbour Gate bus stop".
2. **§4 "On the shelves"** (spec-catalogue; `#F5F5F5` band, 140 px padding): centred title "On the shelves" + subtitle "Rope · Coatings · Hardware". 1230 box, **3 equal columns**, gap 32:
   - Each column: photo 4:3 (P10 rope ends whipped / P11 test boards / P12 bronze hardware drawer), radius 0; h3 Manrope 500 1.25rem ls .04em (RT(b) h3 20 px); then **5 spec rows** (`dl`, 1 px `#DADADA` rules, row 44 px, label left Figtree .875rem `#666666`, value right Figtree 600 .875rem tabular, `white-space: nowrap`):
     - Rope & Line: Three-strand polyester · 6–24 mm / Double-braid halyard · 8–14 mm / HMPE-core sheet · 6–10 mm / Cut and whipped · free / From · €3.40 / m
     - Coatings: Tung-oil varnish · 750 ml €29 / Epoxy primer kit · 750 ml €46 / Copper-free antifouling · 2.5 l €112 / Tinting · €4 per tin / Test boards · on the bench
     - Hardware: Bronze horn cleat · 150 mm €38 / Bronze D-shackle · 8 mm €12.50 / Blocks · 30–60 mm sheaves / Fasteners · A4 stainless / Old fitting matching · bring it in
   - Then a text link "See all rope ›" / "See all coatings ›" / "See all hardware ›".
   - Columns: parent `sp-stagger`, each column `sp-reveal sp-reveal--up`. The `dl` rows are part of the column (not a price table) — acceptable; the §6 price list gets no reveal.
3. **§5 Medallion band** (T4, `ref/scroll-sp-3600.png`): `alignfull`, height **560**, Group `hm-band sp-parallax` (`--sp-par: 10%`, mobile 6%) with **P13** as `.sp-parallax__layer` img, `object-fit: cover`; static veil `rgba(0,0,0,.55)` as a sibling layer above the image (not moving); front content centred (not inside the moving layer):
   - One line above: Figtree .9375rem white 90 % "What the counter does, from the first coil to the last delivery of the week." (22 words max).
   - **Five medallions** in a row, gap 64: **72 px circles, white 90 %**, own 32 px line icons in `#0D0D0D` 1.5 px stroke (rope coil, open tin, cleat, delivery trolley, counter bell); under each a caps label Manrope 400 1.25rem ls .08em white (ROPE · COATINGS · BRASS · YARD · COUNTER) and a sub-label Figtree .75rem white 80 % (Cut & spliced · Tinted · Matched · Delivered · Open 07:30).
   - Button: **flat `#E6E6E6`, 320×52**, radius 0, "See counter services" Figtree 600 .875rem `#0D0D0D` centred, a small chevron (own SVG 6×10) 16 px from the right edge (RT(d)). → /services-prices/.
   - Mobile: height auto (min 520), medallions as a **3 + 2 wrap** (56 px circles), button 100 % max 320.
4. **§6 "Counter services and prices"**: 1230 box. Left-aligned head row: h2 "Counter services and prices" (Manrope 400 2.5rem) left, and right (max 420) Figtree .9375rem: "Prices are per job and include the materials named. Rope bought here is cut and whipped free. Ask at the counter if a job is not listed."
   - Price list (`hm-prices`, a `table` or `dl`, **full 1230 width at ≥782**): 6 rows from §0, row 64 px, 1 px `#DADADA` rules, top rule **2 px `#0D0D0D`**. Service: Figtree .9375rem left; price: Manrope 500 1.25rem, **`white-space: nowrap`, right-aligned, column width auto (min 120 px)**, never cut. No reveal.
   - Below: a facts line in three cells with hairline dividers (Figtree .875rem): "Mon–Fri 07:30–17:30" · "Sat 08:00–15:00 · Sun Apr–Oct 09:00–12:00" · "Deliveries Tue & Thu 10:00–14:00".
   - Mobile: each row stacks (service on line 1, price on line 2 right-aligned); no horizontal scroll.
5. **§7 "Yard accounts"**: 1230 box, 2 columns 50/50, gap 64. Left: **P14** 4:5 (Lars loading a delivery trolley at a boatyard), radius 0, `sp-reveal sp-reveal--zoom`. Right: h2 "Yard accounts" + subtitle "For boatyards, riggers and clubs"; then the **4 flow steps as prose rows** (§0), each with a small numeral "01–04" in Manrope 500 .875rem `#A8844A` (brass point colour, the only brass on the page) and 1 px `#DADADA` rules — no circles, no connectors, no grid. Text link "Open a yard account ›".
   - Section foot: the **slim T2 bar** (`hm-bar`, 64 px, 1230 wide): teal "Open a yard account" · graphite "Visit the counter" · link cells "Rope & Line", "Coatings", "Hardware", "Prices", "FAQ".
6. **§8 "Journal"** (RT news rows, `ref/scroll-sp-900.png`): 1230 box, 300 + 885. Left: "JOURNAL" Manrope 400 2.5rem caps + subtitle "From the counter" + link "All entries ›". Right: 3 rows (latest posts query): date Figtree 600 .9375rem `#8A8A8A` tabular (e.g. "2026.11.24"), category chip (`#8A8A8A` background, white Figtree .6875rem ls .1em, 100×18, centred), title Figtree .9375rem `#0D0D0D`; row padding 26px 0; 1 px `#DADADA` rule under each. No images (photos are on the posts).
7. **§9 "Bench Notes"** (`#F5F5F5` band, 120 px padding): centred title "Bench Notes" + subtitle "One letter a month, the first Tuesday"; one line Figtree .9375rem: "New rope in stock, what the coatings desk is mixing, and which days the yard deliveries are full. Nothing else." Then the **newsletter form slot** (§10), max-width 560 centred. No reveal.
8. **§10 Footer**: the full-width **T2 bar** (64 px: teal "Open a yard account", graphite "Visit the counter", link cells Shop · Journal · FAQ · Bench Notes · Contact) then white footer, 1230 box, 4 columns: wordmark + address; hours (§0 table as lines); contact (`counter@…`, `accounts@…`); links (About, Team, FAQ, Privacy). Bottom row: "© 1994–2026 Hama Marine" Figtree .6875rem `#666666`. No second form in the footer (link to Bench Notes only).

Counts:
- **Home photos visible in `?sp-static`: P01, P03, P04, P05, P06, P07, P08, P09, P10, P11, P12, P13, P14 = 13** (≥ 8 ✔); P02 appears only in motion. No repeats on the page.
- **Home words**: hero ≈ 15 + mosaic ≈ 60 + narrative ≈ 180 + facts ≈ 35 + shelves ≈ 90 + band ≈ 35 + prices ≈ 75 + yard ≈ 120 + journal ≈ 30 + letter ≈ 30 → **≈ 670 words** (≥ 250 ✔), **3 narrative paragraphs ≥ 20 words** ✔.

### Comparison with the most recent themes (must not match)
| Theme | Home order |
|---|---|
| Kasan Pallets | tick-line hero with solid headline panel → framed wide photo → big white r50 card on tint band with split-bar heading → frosted figure cards zig-zag beside circular photos |
| Keikan Planning | photograph with three-cell hairline strip under it + booking bar → caps micro-label dated rows → tall flat feature card beside hairline pale grid → case row |
| Moku Floors | white product panel beside tall flush photo → arc-topped pale band with 3×2 tiles → offset wide photo with outline label → 4-up caption row |
| Kuren College | diagonal photo foot + slate wedge + ruled sheet → staggered gradient squares + text → three 2 px outline cards |
| **Hama Marine** | **centred two-row header → flush 60/40 three-pane photo grid with a teal title panel crossing the seam + docked 2-solid/5-wordmark logo row → mixed-size 16 px mosaic (wide/2 squares/tall plate) → 300/885 narrative with photo + dated fact rows → 3 spec columns on pale band → dim parallax band with 5 circle medallions + flat grey button → full-width price list → 50/50 yard account prose rows + slim cell bar → dated journal rows → pale newsletter band → cell bar + footer** |

Why it differs:
- Kasan also has a solid headline panel, but over a single tick-line photo; ours is a **three-pane flush grid** with the panel crossing a pane seam, followed by a **cell bar** — no framed wide photo, no r50 card, no circular photos (our circles are icon medallions on a dim band).
- Keikan's hero has a three-cell strip under one photograph; ours is **three photographs** with a **seven-cell bar of two solid fills + five wordmarks** — different shape and content (makers, not facts), and we have no booking bar.
- Moku's product panel sits beside one tall photo; ours has no side panel, the photos are a 60/40 grid, and the next block is a **mixed-size mosaic** not 3×2 equal tiles.
- Kuren uses diagonals, gradients and outline cards; we use none (radius 0, flat fills, no gradients, no outlines).
- No recent theme has a dim photograph band with circle medallions or a news-row journal with grey chips.

---

## 4. Inner pages (13 pages + Journal + 3 posts; WooCommerce templates)
Every inner page: the T1 head `hm-head` (360 px, three panes, teal panel with the h1) unless noted; T3/T2 where listed; section rhythm 140/80; no photo repeated on the same page.

| Page (slug) | Head panes (A / B / C) | Content |
|---|---|---|
| About (`about`) | P09 / P16 / P04 | Story of Ada and the bench since 1994; the name "Hama"; how the counter works; the five fictional makers (text, "names of small makers we buy from"); 3 narrative paragraphs; news-row facts (1994, 2003 coatings desk, 2011 yard deliveries, 2019 online orders). Ends with T2 bar. |
| Rope & Line (`rope-line`) | P05 / P10 / P15 | T3 mosaic (see T1 table); spec rows for the 3 ropes (diameters, breaking loads given as ranges "ask at the counter for your size" — no invented test claims); splicing prices link; products from WooCommerce category "Rope & Line"; T2 bar foot. |
| Coatings (`coatings`) | P06 / P11 / P18 | T3 mosaic; tinting at the desk (€4); test boards; three products; safety note "read the tin, ventilate"; T2 bar foot. |
| Hardware (`hardware`) | P07 / P12 / P03 | T3 mosaic; "bring the old fitting" matching; cleats, shackles, blocks, fasteners; two products; T2 bar foot. |
| Yard Accounts (`yard-accounts`) | P14 / P08 / P01 | The 4-step flow as prose rows (§0), terms (30 days, 8 %, from €1,500), deliveries Tue/Thu 10:00–14:00; **account application form slot** (kind contact, mailto `accounts@…` fallback, §10); T2 bar foot. |
| Services & Prices (`services-prices`) | P15 / P09 / P13 | Full price list (§0, 6 rows, full width), what each job includes, rigging checks by Mei at the berth; hours; T2 bar foot. |
| Visit (`visit`) | P16 / P13 / P03 | Address, 6-minute walk, 8 bays, trolleys, hours table, delivery days; a plain map-like drawing is **not** needed — use a dated-rows "How to find the counter" list; T2 bar foot. |
| The Counter Team (`team`) | no T1 head: simple title row (h1 Manrope 300 3.5rem caps) + P17 wide 2:1 | 7 people as **ruled rows** (name, role, one sentence; photos only for the four with photos, 4:5 at 240 wide, left) — not a 4-person grid. |
| FAQ (`faq`) | title row only | 10 questions (`details`), incl. prices, hours, deliveries, yard accounts, returns (unused stock within 30 days with receipt), cut rope not returnable. |
| Contact (`contact`) | title row + P16 2:1 | Address, hours, emails; **contact form slot** (kind contact, mailto `counter@…` fallback). |
| Bench Notes (`newsletter`) | title row + P11 2:1 | What the letter contains, monthly first Tuesday, past topics as news rows; **newsletter form slot** (§10). Standalone page, not an alias of the posts page. |
| Journal (`journal`, role `posts`, empty content) | — | Template: T3 mosaic of posts (first wide, then squares) + news-row list. |
| Privacy (`privacy`) | title row only | short plain text; no reveal. |
| Shop (WooCommerce `shop`) + product, cart, checkout, my-account templates | archive head: title row "Shop" + category links | T3 product cards (first 4 as mosaic, rest 3-up squares with plate), price Manrope 500 nowrap; single product: 60/40 flush image + spec rows `dl`; buttons flat `#5E7A74`, radius 0. |

- Theme-meta `pages` mapping: home, about, news → journal, article → post 1, category → "On the bench", tag → "rope", newsletter → `newsletter`, contact → `contact`.
- **Signature continuation count**: T1 head on 7 inner pages; T2 bar on 6 inner pages (+ every footer); T3 mosaic on Rope & Line, Coatings, Hardware, Shop, Journal (5). ✔ ≥ 4 each.

---

## 5. Colour and type

### Colour (RT(a) codes; one substitution, reason below)
| Role | Hex | Share (first screen / page) | Source |
|---|---|---|---|
| Page white | `#FFFFFF` | header + bar ≈ 14 % / ≈ 60 % | RT(a) white |
| Pale band | `#F5F5F5` | 0 % / ≈ 20 % (§4, §9, mosaic plate) | RT(a) pale grey |
| Ink | `#0D0D0D` | text | RT(a) `#000` +5 % lightness (softer on white) |
| Graphite cell | `#3E3E3E` | ≈ 2 % (cell 2) | RT(a) graphite cell, unchanged |
| **Rust-teal sabi-seiji (accent)** | `#5E7A74` | ≈ 18 % (panel 16 % + cell 2 %) / ≈ 3 % | **replaces RT(a) oxblood `#820000`**: the plan row fixes the palette to sabi-seiji (rust celadon) teal (palette spread across recent themes) and oxblood reads as a clearance/warning red in a marine shop; teal keeps the same role (one solid title fill + one bar cell) and the same dark-on-white weight (L 43 % vs oxblood 25 %; white text contrast 4.6:1) |
| Button grey | `#E6E6E6` | 0 % / band button, chips' hover | RT(d) |
| Hairline | `#DADADA` | dividers | RT(f) 1 px hairlines |
| Secondary text | `#666666`, date grey `#8A8A8A` | — | RT(b) grey subtitles, news dates |
| Point brass | `#A8844A` | 0 % / < 1 % (§7 numerals only) | stage-a point colour (photo brass) |
| Error / success (forms) | `#9B3B2E` / `#3F6B5A` | forms only | own, muted |
- First-screen **saturated** share (S > 0.5, V > 0.3): photo detail only, **≤ 8 %** target, hard cap **15 %**; teal and graphite are below S .5.
- theme.json palette slugs: `base` #FFFFFF, `pale` #F5F5F5, `ink` #0D0D0D, `graphite` #3E3E3E, `teal` #5E7A74, `grey-btn` #E6E6E6, `line` #DADADA, `muted` #666666, `brass` #A8844A.

### Type (font_direction **sans**: Latin sans for headings and body + Noto Sans TC / JP gothic; never a mincho/ming serif)
- **Fonts** (all via theme.json `fontFamilies` + `fontFace`, so the editor and front end load the same files; woff2 in `assets/fonts/`, each listed in theme-meta `fonts[].files` with OFL licence files):
  - **Manrope** variable 200–800 (display / headings, Latin).
  - **Figtree** variable 300–900 + italic (body, UI, Latin).
  - **Noto Sans TC** subset (zh-TW display, weights 300/500) and **Noto Sans JP** subset (ja display, 300/500) — use the Hokuto/Hada subsetting workaround (the shared zh subset script is known broken).
- **Stacks**:
  - display (en/fr/de): `Manrope, "Helvetica Neue", Arial, sans-serif`
  - body (en/fr/de): `Figtree, "Helvetica Neue", Arial, sans-serif`
  - `:root:lang(zh*)` display: `Manrope, "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`; body: `Figtree, "PingFang TC", "Heiti TC", "Microsoft JhengHei", sans-serif` (body must not contain the bundled Noto Sans TC or any JP font — repo contract).
  - `:root:lang(ja)` display: `Manrope, "Noto Sans JP", "Hiragino Sans", "Yu Gothic", sans-serif`; body: `Figtree, "Hiragino Sans", "Hiragino Kaku Gothic ProN", "Yu Gothic", Meiryo, sans-serif`.
  - style.css has `:lang(` rules → copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and require it.
- **Scale** (RT(b) values, rem at 16 px):
  | Use | Font | Size / line-height | Weight | Tracking | Source |
  |---|---|---|---|---|---|
  | Hero h1 | Manrope caps | clamp(4.25rem, 7.2vw, **6.5rem**) / 1 | 300 | .08em | RT(b) ~110 px caps, wide tracking |
  | Hero tagline | Manrope | 1.5rem / 1.4 | 300 | .06em | RT(b) 28 px tagline |
  | Inner h1 (panel) | Manrope caps | 3.5rem / 1.05 | 300 | .08em | T1 inner |
  | h2 section | Manrope | **2.5rem / 1.3** | 400 | .02em | RT(b) h2 40 px/400, ls .5 px |
  | Section subtitle | Figtree | .8125rem / 1.5 | 400 | .12em | RT(b) 14 px grey subtitle |
  | h3 | Manrope | 1.25rem / 1.4 | 500 | .04em | RT(b) h3 20 px ls .8 px |
  | Body | Figtree | **.9375rem / 1.75** | 400 | .02em | RT(b) 14 px/22 px ls .5 px (+1 px for Latin reading) |
  | Small / meta | Figtree | .8125rem / 1.6 | 600 | .04em | RT(b) |
  | Bar cell labels | Figtree | .9375rem | 600 | .04em | RT(f) 15 px bar text |
  | Price figures | Manrope | 1.25rem | 500 | 0, tabular-nums | own |
  - theme.json `fontSizes` must include `xx-large` = 6.5rem (largest ≥ 4.25rem ✔).
  - zh-TW / ja: heading sizes ×0.75 (hero h1 clamp(3.25rem, 5.4vw, 4.875rem); the theme.json scale itself keeps 6.5rem), body line-height 1.85, tracking 0 for CJK; caps transforms do not apply to CJK.
  - fr / de: `hyphens: auto` on body, h2 and h3.
  - The hero h1 is localised, not kept in English (fr "PRÊT À BORD", de "BORDKLAR"; zh-TW and ja: a short 2–4 character phrase meaning "ready for the deck", written in the locale demo-content files). It stays one line at ≥ 1024 (reduce to the clamp minimum if needed) and may wrap to 2 lines on mobile only.

---

## 6. Photos (18, Grok, one at a time; Read every one; regenerate any with text, logos, brand names on tins or ropes, bad hands or faces, or style drift)
**STYLE** (one string for all 18):
`High-key daylight documentary photograph, soft natural window light from the left, pale and airy, low saturation with muted sea-green, rope tan, brass and white paper tones, worn pale wood and whitewashed walls, shallow soft shadows, real materials and textures, calm and orderly, 35mm lens, no text, no labels, no logos, no brand names, no signage, no watermark, modern international harbour town setting, diverse adults, natural hands.`

| # | Subject / composition | Ratio (gen → crop) | Used (page · block) | Home |
|---|---|---|---|---|
| P01 | Overhead-oblique view of a worn wooden bench by an open shutter: rope coils (white, tan, sea-green), brass fittings and small unlabeled varnish tins set in a loose grid, blank paper tags on the coils; calm lower-left area for the panel | 3:2 → 1.37:1 | Home hero A (state 1); Yard Accounts head C | ✔ |
| P02 | Same bench later: unlabeled tins opened, a wooden stir stick, three strips of varnished test wood, a folded cloth | 3:2 → 1.37:1 | Home hero A (state 2, motion only); Coatings mosaic square | (motion) |
| P03 | Paper nautical chart (no legible text, soft blur on any printing) open on the bench, brass dividers and one bronze shackle on it, a pencil | 16:9 → 1.76:1 | Home hero B (parallax); Hardware head C + mosaic square; Visit head C | ✔ |
| P04 | At the shop counter: a woman (Ada, 60s) and a yard owner compare a bronze cleat against a pencil drawing on paper; hands and cleat in focus, faces partly turned | 16:9 → 1.9:1 | Home hero C; About head C; Hardware mosaic tall | ✔ |
| P05 | A rope wall: coils hanging on wooden pegs in rows, white, tan and sea-green, daylight | 2:1 | Home §2 wide card; Rope & Line head A + mosaic square | ✔ |
| P06 | Coatings shelf: rows of plain unlabeled tins in pale colours on white shelves, a tinting machine edge | 3:2 → 1.6:1 | Home §2 tall card; Coatings head A + mosaic square | ✔ |
| P07 | Brass and bronze cleats and shackles laid on a linen cloth, top-down, airy | 1:1 | Home §2 square; Hardware head A + mosaic wide | ✔ |
| P08 | Boatyard in daylight: a hull on stands, a delivery crate of rope and tins on a hand trolley beside it | 1:1 | Home §2 square; Yard Accounts head B; post 3 featured | ✔ |
| P09 | Inside the shop: the long bench, a man (Joaquín, 40s) splicing rope while a customer watches, shelves softly behind | 16:9 | Home §3; About head A; Services head B; Rope & Line mosaic tall | ✔ |
| P10 | Close-up of whipped rope ends with waxed twine and a sailmaker's palm on the bench | 4:3 | Home §4 col 1; Rope & Line head B + mosaic wide; post 1 featured | ✔ |
| P11 | Coatings desk: a woman (Nkechi, 30s) brushing varnish onto numbered-free wooden test boards | 4:3 | Home §4 col 2; Coatings head B + mosaic tall; Bench Notes page | ✔ |
| P12 | An open shallow drawer of bronze blocks, sheaves and shackles sorted in wooden compartments | 4:3 | Home §4 col 3; Hardware head B + mosaic square | ✔ |
| P13 | Late-afternoon basin pontoon: people carrying rope coils and a tin crate toward moored sailboats, water calm, soft low sun (exposure kept bright enough under a 0.55 veil) | 16:9 | Home §5 parallax band; Services head C; Visit head B | ✔ |
| P14 | Boatyard: a man (Lars, 50s) loading a hand trolley with rope and tins beside a hull, clipboard on the crate | 4:5 | Home §7; Yard Accounts head A | ✔ |
| P15 | Hands making an eye splice in three-strand rope with a fid, close-up on the bench | 3:2 | Rope & Line head C + mosaic square; Services head A | — |
| P16 | Exterior of a small whitewashed shop building with a wide open shutter onto a yard, rope coils visible inside, no signage | 3:2 | About head B; Visit head A; Contact | — |
| P17 | The stock room: a man (Samir, 30s) on a short ladder taking a rope reel from tall shelves | 2:1 | Team | — |
| P18 | A tin of varnish being stirred, brush resting across the rim, teak strake piece beside it | 3:2 | Coatings head C + mosaic wide; post 2 featured | — |
- 18 unique; home uses 13 visible (P01, P03–P14) + P02 in motion. Cut-outs 0. Each file ≤ 300 KB webp, ≤ 2000 px. No two identical images on one page (check the tables in §1 T3 and §4: verified).

---

## 7. Motion and scroll (sp-scroll; from stage-a "Scroll effect candidates")
Copy `pipeline/assets/sp-scroll/` unchanged. Three effects, plus the hero cross-fade (CSS, not sp-*):

| Effect | Where | Source (stage-a) | Trigger / time / easing |
|---|---|---|---|
| `sp-stagger` + `sp-reveal sp-reveal--up` | Home §2 mosaic cards (4), §4 shelf columns (3); inner T3 mosaics; Journal post cards | Snow Peak `.inviewfadeUp` (opacity 3 s, transform 2 s, translateY 30 px, inview on entry) | IO entry (sp-scroll); `--sp-dist: 30px`; `--sp-dur: 1.6s` (shortened from 2–3 s so the page never feels stuck); easing `cubic-bezier(.22,1,.36,1)` (RT(g)); stagger .12 s (built-in) |
| `sp-reveal sp-reveal--zoom` | Home §3 P09, §7 P14; inner: About P09 body photo, Yard Accounts body photo | Snow Peak `.scaleIn` (.9 → 1, opacity 3 s, transform 1 s) | IO entry; built-in 1.06 → 1 over 1.6 s |
| `sp-parallax` | Home hero pane B (P03, 6 %), §5 band (P13, 10 %) | Snow Peak `.slow` (scale 1.25 → 1 over 10 s ease-out) — translated into a slow drift | CSS scroll-driven (`view()`), IO+translate3d fallback |
- **Hero**: no `sp-reveal`. The cross-fade (T1) is opacity keyframes under reduced-motion no-preference with `html.sp-js:not(.sp-no-motion)` selectors; it is not on the same element as the parallax (pane A has no parallax: both would use `animation`).
- **Never** on: hero, T2 bars, price list, forms, FAQ `details`, legal text, header/footer. `.sp-reveal` count ≤ 60 % of home blocks.
- Reduced motion / `?sp-static` / no-JS / editor: all final state; cross-fade shows P01.

### 7.1 Parallax (required)
| Block | Background image | Foreground | `--sp-par` desktop / mobile | Reference motion |
|---|---|---|---|---|
| Home §5 medallion band (`hm-band sp-parallax`, alignfull, 560 px) | **P13** as `.sp-parallax__layer` img | veil (static sibling) + line + 5 medallions + button, outside the moving layer | **10 % / 6 %** | Snow Peak dim closing band (`.slow` scale settle + 5 s veil) |
| Home hero pane B (`figure.sp-parallax` with direct img) | **P03** | none (pager sits on pane C) | **6 % / 4 %** | Snow Peak hero panes (slow settle) |
- Mobile keeps both (smaller speed). `check-parallax.mjs` must show ≥ 6 px layer offset on the band at 1280 and 390, 0 under reduced motion.

---

## 8. Responsive rules (hard)
- **390 px first screen**: everything in normal flow (header, pane A, panel, panes B/C, logo row); **no vertical text, no absolutely positioned labels over text**, no overlap; the panel never sits over a photo below 782.
- **No horizontal overflow** at 390 and 1280 (`overflow-x: clip` on html/body; logo row wraps, never scrolls).
- **Price list at ≥ 782** (tested at 800 and 1280): full container width; price column `white-space: nowrap`, right-aligned, never cut or overflowing; service text wraps. **< 782**: each row stacks (service, then price right-aligned).
- **Every table** (prices, hours, WooCommerce cart/checkout tables, spec `dl`s) stacks on mobile: `display: block` rows with the label above the value; no horizontal scroll.
- Mosaic: 782–1023 → 2 columns (wide card spans 2, squares 1 each, tall card spans 2 at 1.6:1 + plate); < 782 → 1 column, squares at 1:1, tall card's photo 4:3 + plate.
- Shelves: 3 → 1 column < 782 (2 columns 782–1023 with the third spanning).
- Medallions: 5 in a row ≥ 782; 3 + 2 wrap below.
- Header < 782: one "Menu" overlay; still exactly one menu.
- Touch targets ≥ 44 px; focus rings 2 px `#5E7A74` offset 2 px (white on teal/graphite cells).

---

## 9. Similarity to the reference (target ≈ 80 %; numbers from reference-tokens.md)
| Dimension | Snow Peak (RT) | Hama Marine |
|---|---|---|
| Page colours | white #FFFFFF, pale #F5F5F5/#F7F7F7, text #000, button #E6E6E6 (RT(a),(d)) | #FFFFFF, #F5F5F5, #0D0D0D (+5 %), #E6E6E6 |
| Bar cells | oxblood #820000 + graphite #3E3E3E, 288 px each, 63 px bar | **teal #5E7A74** (plan palette) + graphite #3E3E3E, 288 px each, 64 px bar |
| First-screen saturation | 3.6 % saturated (photo) | ≤ 8 % target (photo only) |
| Hero geometry | 60 % × 631 + stacked ≈ 2.0:1 / 1.2:1, 0 gap, 0 radius | 60 % × 631 + stacked 1.76:1 / 1.9:1, 0 gap, 0 radius |
| Hero title | ~110 px caps serif, wide tracking, across the seam, white | 104 px (6.5rem) caps Manrope 300, ls .08em, white on teal panel across the seam |
| Pager | 6 × 8 px dots + 1 px line, lower right | 2 × 8 px dots + 120 px 1 px line, lower right |
| Hero motion | cross-fade 3000 ms / autoplay 3000 ms | cross-fade 3 s fade / 3 s hold, 12 s cycle |
| Section titles | Latin 40 px/400 centred, ls .5 px + 14 px grey subtitle | Manrope 2.5rem/400 centred, ls .02em + Figtree .8125rem #666 subtitle |
| h3 / body | 20 px ls .8 px / 14 px/22 px ls .5 px | 1.25rem ls .04em / .9375rem/1.75 ls .02em |
| Container / rhythm | 1230 (wide 1330), section 140 px / 80 mobile | 1230 (mosaic 1280), 140 / 80 |
| Mosaic | 632×341 wide, 308² squares, 632×631 tall with #F5F5F5 plate, 16 px gutter | same sizes and 16 px gutter, plate #F5F5F5 |
| Radius / shadow | 0 / none | 0 / none |
| Button | flat #E6E6E6, 320×52, chevron right | flat #E6E6E6, 320×52, chevron right |
| Medallions | 72 px circles white 90 %, caps labels, dim photo, veil 0.7 | 72 px circles white 90 %, caps labels, dim photo P13, veil 0.55 (static) |
| Hairlines | 1 px vertical dividers in bar, 1 px news rules | 1 px #DADADA in bars, news rows, spec rows |
| News rows | date grey + grey chip + title, 1 px rules, 300 title column | same (journal, facts), 300 + 885 |
| Scroll motion | fadeUp 30 px, 2–3 s; scaleIn .9→1; slow scale 10 s | sp-reveal--up 30 px 1.6 s; sp-reveal--zoom 1.6 s; parallax 6–10 % |
| Easing | cubic-bezier(.22,1,.36,1) | cubic-bezier(.22,1,.36,1) |
| Imagery | daylight/dusk documentary gear-in-use photos, uncut rectangles | high-key daylight documentary gear-on-the-bench photos, uncut rectangles |
| Type family | serif headings, sans body | **sans** headings and body (plan `font_direction: sans`, a deliberate difference) |
Photos, copy, wordmarks and icons are our own; no Snow Peak material is used.

---

## 10. Forms (form contract v1: `steps/form-contract-v1` exists)
- Copy `pipeline/assets/forms/shippress-forms.php` → `inc/shippress-forms.php`, its CSS + editor JS → `assets/`, unchanged; `require` in functions.php. Dynamic block `shippress/form` only; no fake forms, no mail/subscribe backend, no import-time plugin checks.
- **Slots**:
  | Page / block | kind | Fallback | Recipient |
  |---|---|---|---|
  | Contact (`contact`), below the address/hours, max-width 640 | `contact` | existing mailto button "Email the counter" (literal markup in `ob_start()`, class `wp-element-button`) | `counter@hama-marine.example` |
  | Yard Accounts (`yard-accounts`), after the 4-step rows ("Apply for an account") | `contact` | mailto button "Email the accounts desk" | `accounts@hama-marine.example` |
  | Bench Notes (`newsletter`), standalone page | `newsletter` | email (required) + submit + notice, native mailto POST | `notes@hama-marine.example` |
  | Home §9 Bench Notes band | `newsletter` | same | `notes@…` |
  - Footer: link to Bench Notes only (no second form). **No form in the first screen; no `sp-reveal` on any form.**
- **Plugin order** (from the shared helper): contact → CF7, then WPForms; newsletter → MailPoet (explicit ID), then MC4WP; CF7/WPForms only via an explicit newsletter form ID (`shippress_form_id` filter). Fallback otherwise.
- **Fields the styling must cover** (scoped to CF7 / WPForms / MailPoet / MC4WP / Jetpack / `.sp-newsletter-fallback` classes, never global): label, text, email, tel, textarea, select, checkbox, radio, submit, focus, error, success, spinner.
  - Contact (when a plugin form exists, recommended fields for the owner): name, email, boat or yard name, message; yard account: yard name, VAT number, two signatories, email, phone.
  - Newsletter fallback: email (required, `autocomplete="email"`) + submit.
- **Tokens** (`style.css`, mapped to theme.json presets):
  - Light ground (white / `#F5F5F5`): `--sp-form-accent: var(--wp--preset--color--teal)`; `--sp-form-on-accent: #FFFFFF`; `--sp-form-radius: 0`; `--sp-form-focus: var(--wp--preset--color--teal)` (2 px outline, offset 2 px); `--sp-form-surface: #FFFFFF`; `--sp-form-text: var(--wp--preset--color--ink)`; input border 1 px `#DADADA`, height 52 px (matches the 52 px flat button); submit flat teal, 52 px, Figtree 600 .875rem.
  - Dark ground (`#3E3E3E` / teal cells or any dark section, e.g. if a form is placed on the band): `--sp-form-surface: #FFFFFF`, `--sp-form-text: #0D0D0D` inside the field, labels/notices inherit white; `--sp-form-accent: #E6E6E6`, `--sp-form-on-accent: #0D0D0D`, focus white.
  - Error `#9B3B2E` text + 1 px border; success `#3F6B5A` text on `#F5F5F5`; both readable on light and dark.
- **Copy keys** (add to `inc/i18n/en.php` first, `L10N_SEMANTIC=1`, translate into zh-TW, ja, fr, de — localised, not literal; dynamic block attributes included):
  - `forms_email`: "Your email address"
  - `forms_subscribe`: "Ask for Bench Notes"
  - `forms_mail_notice`: "This opens your email app with your address filled in. Send that email to ask for Bench Notes; you are not subscribed yet."
  - `forms_mail_subject`: "Bench Notes: please add me"
  - `contact_email` (button): "Email the counter"; `accounts_email`: "Email the accounts desk"
  - Contact/account mailto subjects: "Question for the counter" / "Yard account application".
- Validation: `form-check.py`, five-locale `form-runtime-check.php`, `repo-gates.sh forms` must pass; real CF7 visual check at 390 px and desktop on light and dark grounds; never submit.

---

## 11. Home acceptance checklist (stage 1, en, `?sp-static` for shots)
- [ ] Header: centred wordmark row + centred single menu (7 items); one menu only; shop/cart link right.
- [ ] Hero is **product-grid / on-solid-panel / logo-row**: 60/40 flush three panes (P01, P03, P04), 0 gap, 0 radius, 631 px at 1440.
- [ ] Teal `#5E7A74` panel docked bottom-left, **crossing the seam** (right edge ≈ x 960 at 1440), tagline + "DECK READY" Manrope 300 caps ≥ 6rem at 1440, ls .08em, white.
- [ ] Pager (2 dots + hairline) on pane C; cross-fade P01 ↔ P02 runs with `?sp-motion`, static shows P01.
- [ ] Logo row flush under the hero: teal 288 + graphite 288 + 5 hairline wordmark cells, 64 px, all visible at 1440×900.
- [ ] §2 title visible at the bottom of the first screen; mosaic has wide / 2 squares / tall with `#F5F5F5` plate on a **16 px** gutter; prices match §0.
- [ ] §3 narrative: 3 paragraphs (≥ 20 words each), P09, 4 dated fact rows.
- [ ] §4 three spec columns on `#F5F5F5` with 5 rows each.
- [ ] §5 dim band: P13 with parallax (`--sp-par` 10 %), veil, five 72 px white medallions with caps labels, flat `#E6E6E6` 320×52 button with chevron.
- [ ] §6 price list: 6 rows from §0, full width at 800 and 1280, price nowrap right, not cut; stacked at 390.
- [ ] §7 yard account prose rows (no step grid) + P14 + slim T2 bar.
- [ ] §8 journal news rows (date, grey chip, title, rules).
- [ ] §9 Bench Notes newsletter slot with email + submit (no reveal); footer with T2 bar, hours, emails.
- [ ] ≥ 8 photos visible (13), none repeated; ≥ 250 words; no cut-outs; radius 0; no shadows.
- [ ] First-screen saturated share ≤ 15 % (`check-first-screen.py`).
- [ ] Largest type ≥ 4.25rem; Manrope/Figtree loaded via theme.json fontFace (editor = front end).
- [ ] 390 px: no overflow, no vertical/absolute labels over text, panel in flow under pane A.
- [ ] `auto-gates.mjs … en … 1 1` pass; `check-parallax.mjs` pass (band ≥ 6 px; reveal hidden-then-shown ≥ 3; reduced motion static).
- [ ] No `sp-reveal` in the hero, on bars, price list or forms.
