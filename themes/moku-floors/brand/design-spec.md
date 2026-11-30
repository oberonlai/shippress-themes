# Moku Floors: design spec (stage 1 spec, binding for implementation)

Row b43-4 · type **store** (independent wood flooring showroom; shops-hobbies; WooCommerce-compatible, not required, the site works without it) · archetype **card-mosaic** · nav **top-bar** · first screen **top-bottom-halves** · hero **product-grid / on-solid-panel / info-bar** · page_structure **spec-catalogue** · font_direction **sans** (Schibsted Grotesk / Manrope + Noto Sans TC / JP, CJK gothic) · **Imagery: photo** (stage-a `IMAGERY: photo`; film-grain daylight photographs, our own STYLE string in §6).
Main reference: **Woodone** (http://www.woodone.co.jp/ — the https:// address answers 403 to plain clients). No secondary reference. Tokens: `brand/reference-tokens.md`, cited below as RT(a)…RT(g). Screens: `brand/ref/woodone-first.png`, `ref/scroll-wd-900.png`, `-1800`, `-2700`, `-3600`, `-4500`, `-5400`.

How the implementer should picture it: **Woodone's home, moved into a small independent showroom where boards are compared at a north window.** A **solid white panel** on the left with a bold three-line statement and a **small grid of board-sample cards with two round dark arrows and a dot pager**, beside **one tall daylight photograph flush to the right edge of the viewport**; a **pale band starts at the foot of the first screen** and carries an info bar; a **fixed brown tab with rounded top corners** sits bottom-right. Further down: a pale band whose top edge is **one huge shallow arc**, with a **giant ghost word cropped at the right edge**, carrying **3×2 photo tiles with centred 2 px white outline label boxes**; then an **offset wide photo running to the right edge** with the same outline label, over a **4-up captioned grid**. Keep these features obviously; do not soften them into hairlines or pale tints:
- Woodone's **white-panel / right-flush-photo split** (panel 640 px, photo 800 px to the viewport edge, radius 0) and the **slider card with round arrows + dots** under the headline (T1).
- Woodone's **arc-topped band with a ghost glyph** and **outline-box label tiles** (T2).
- Woodone's **offset wide photo to the right edge + 4-up 2:1 catalogue grid** (T3).
- Woodone's **fixed bottom-right tab with 30 px top radius**, **outline pill button 380×62 with an arrow**, **Latin title + small sub-label on one baseline**, **1150 container**, **no shadows, radius 0 on photos**.

All photographs, copy, wordmark and icons are our own. Nothing is taken from Woodone: no image, text, product name, logo, the orange house mark or the Japanese ghost kanji. Their bright family-in-the-kitchen photographs become **film-grain daylight photographs of a showroom and the rooms it lays** (same image type: photography of people using wood in daylight).

---

## 0. Fixed brand facts (identical on every page, in every locale, in brand.md)

- **Name**: Moku Floors. "Moku" is explained once on About as the founder's nickname for the end-grain block she used as a tapping block for 17 years (no claim about any language).
  - Wordmark (our own SVG + text): three short horizontal bars, 4 px high, stacked with 3 px gaps and staggered lengths 22 / 16 / 22 px with the middle bar offset 6 px right (laid board ends), in `#7A6556`; then **MOKU** Schibsted Grotesk 800 1.5rem ls .08em `#2A2522` and **FLOORS** Manrope 600 .6875rem ls .24em `#7A6556` under it. Stays Latin in every locale. Must not resemble Woodone (no house shape, no circle "O", no orange, no teal).
- **Founded 2013** by **Maren Holt**, after 17 years as a floor fitter, because clients kept choosing boards from printed swatches under shop lights and then disliked the colour once it was in their own room.
- **Place**: 14 Coopers Row, **Halden Wharf**, Halden (fictional, internationally neutral). A former cooperage warehouse; the showroom has **a 2-metre north-facing window**. 8 minutes on foot from the Halden Wharf tram stop (line 3); 4 parking spaces in the yard.
- **The showroom (fixed numbers)**: **8 species on the floor**, **312 sample boards on the wall**, **the daylight table: 2.4 m long, at the north window**, **3 test floors of 6 m² each** to walk on in socks.
- **Hours**: showroom Tuesday–Saturday 10:00–17:00, **Thursday until 19:00**; closed Sunday and Monday. **Daylight table best 10:00–14:00.** Fitting crews work Monday–Friday.
- **Contact**: hello@moku-floors.example · 040 218 5560.
- **Species on the floor (spec catalogue; 8 rows; supply price per m², EUR, VAT included; identical everywhere)**:
  | Species | Board (width × thickness) | Construction | Finish | Supply from |
  |---|---|---|---|---|
  | European oak | 180 × 14 mm | engineered, 4 mm oak wear layer | natural oil | €64 / m² |
  | Smoked oak | 180 × 14 mm | engineered, 4 mm wear layer | smoked, matt oil | €78 / m² |
  | Oak herringbone | 90 × 14 × 540 mm | engineered | white oil | €86 / m² |
  | Ash | 160 × 14 mm | engineered, 4 mm wear layer | natural oil | €61 / m² |
  | Maple | 140 × 20 mm | solid | matt lacquer | €72 / m² |
  | American black walnut | 160 × 20 mm | solid | natural oil | €118 / m² |
  | Siberian larch | 200 × 20 mm | solid | white oil | €69 / m² |
  | Douglas fir wide plank | 280 × 28 mm | solid | soap finish | €96 / m² |
- **Price list (7 items, EUR, VAT included; identical everywhere)**:
  | Item | Detail | Price |
  |---|---|---|
  | Daylight table visit | 45 minutes, up to six boards side by side | Free |
  | Take-home sample set | four 30 cm boards, for one week | €25, credited on order |
  | Room measure and moisture survey | home visit, up to 120 m² | €95, credited on order |
  | Fitting: floating engineered boards | underlay and skirting trims included | €28 / m² |
  | Fitting: glued or nailed solid boards | adhesive or fixings included | €44 / m² |
  | Fitting: herringbone | with one border row | €58 / m² |
  | Sand and re-oil an existing wood floor | dust-extracted sanding, two coats | €36 / m² |
  Worked example used in copy (keep exact): "European oak supplied and floated from €92 / m²" (= €64 + €28).
- **How a room is measured (5 stages; horizontal, never a vertical timeline or a step grid)**:
  1. **Daylight table** (showroom, **45 min**): up to six boards at the north window; you leave with a shortlist of two or three.
  2. **Room measure** (home visit, about an hour per floor, Elias): laser measure, subfloor moisture reading (screed max 2 % CM, timber subfloor max 12 %), thresholds and door clearances photographed.
  3. **Written quote** (within **3 working days**, Ruth): board count plus an **8 %** cutting allowance (12 % for herringbone), fitting method, dates.
  4. **Seven days in the room** (Dario): boards delivered and left flat in the room for **7 days** before anyone fits them.
  5. **Fitting and oiling** (Kofi, Hanne): **1–3 days** per room; we come back at **6 weeks** to check the gaps and buff the oil.
- **People (7, named everywhere the same way)**:
  1. **Maren Holt** — founder; fitted floors for 17 years before opening the showroom.
  2. **Priya Natarajan** — showroom lead; runs the daylight table.
  3. **Elias Ferreira** — measurer; every room measure and moisture survey.
  4. **Kofi Mensah** — senior fitter; herringbone and solid boards.
  5. **Hanne Sørli** — finisher; oils, sanding and re-oiling.
  6. **Dario Kessler** — warehouse and delivery; stock and the seven days in the room.
  7. **Ruth Abara** — office and orders; quotes, dates and invoices.
- **Rooms we have laid (4 cases)**:
  1. **Hallway, Old Town terrace** — smoked oak 180 mm, **22 m²**, floating, 1 day.
  2. **Loft, Wharf Street warehouse flat** — Douglas fir wide plank 280 mm, **64 m²**, nailed to joists, 3 days.
  3. **Kitchen-diner, Elm Rise** — oak herringbone with one border row, **38 m²**, glued, 3 days.
  4. **Bedroom, Canal Row flat** — American black walnut 160 mm, **16 m²**, glued, 1 day.
- **Who we lay for (4)**: homes (one room or a whole floor) · rented flats (landlords who want a floor that can be sanded again) · small studios and shops (up to 200 m²) · restorers (matching old boards in older houses).
- **Journal (3 posts)**:
  1. "Why we judge boards at the north window" (Priya; category *Showroom*; tags daylight, choosing).
  2. "Seven days in the room" (Dario; category *Fitting*; tags acclimatising, moisture).
  3. "A hallway in smoked oak" (Kofi; category *Rooms*; tags smoked oak, hallway).
- **Tone**: plain, warm, exact; the trade's own words (wear layer, cutting allowance, acclimatise, floating, border row); short sentences. No superlatives, no guarantees, no "best", no awards, no real brands.
- **A day / daily routine** (brand.md must contain the word "day"): 09:30 Dario takes the morning delivery and stacks boards to rest → 10:00 doors open, Priya clears and sets the daylight table → 10:00–14:00 most table visits (best light) → Elias out on room measures, back by 15:00 with readings → 16:00 Ruth sends the day's quotes → 17:00 (19:00 Thursday) doors close.

---

## 1. Signature techniques (three, visible at a glance; do not soften)

### T1. Solid white product panel (headline + board-card grid with round arrows and dots) beside a tall photo flush to the right edge, pale info strip at the foot
Source: Woodone home first screen (http://www.woodone.co.jp/; `ref/woodone-first.png`; RT(c) "hero 734 px", RT(e) "photo 824×734 flush to the right viewport edge (x 616–1440), r0; left 616 px white with headline + slider card 418×266", RT(f) "slick dot pager 6 px, two 32 px round dark arrows", RT(a) "beige strip begins at the foot").
- **What Woodone does**: under a 110 px header, the left 616 px are plain white: a bold three-line statement (44 px / 700) at y 230–410, then a 418×266 slider card with two Ø32 dark round arrow buttons and 4 small dots centred below it. The right 824 px is one tall daylight photograph (people at a pale-oak kitchen) running to the viewport edge with no radius, no margin, no mask. A beige strip begins at y ≈ 875. An orange tab with rounded top corners sits fixed bottom-right.
- **Ours (home hero)**: the same split. White solid panel x 0–640 with the H1 "Boards, compared / in daylight." (3 lines), a lede, and in the place of the slider card a **2×2 grid of board-sample cards** (oak, ash, walnut, larch) the same footprint as Woodone's card (420×260), with **two Ø32 round arrows `#2A2522` and 4 dots** centred under it; the active card has a 2 px `#7A6556` outline that moves card to card. Right: **P01** (fitter kneeling with two oak planks tilted to the side window) x 640–1440 flush right, radius 0. The **pale-oak band `#ECE7E0` starts at the hero foot as a 70 px info bar** with four text cells.
- **Shape, numbers (1440×900)**: header y 0–96; hero y 96–830 (734 px, RT(c)); panel 640 / photo 800 (ratio 0.44 / 0.56 like the reference 616 / 824); card grid x 120–540, y 512–772; arrows y 790–822; info bar y 830–900. Photo `object-fit: cover; object-position: 38% 50%` (the fitter's hands and the two planks stay inside the frame at every width).
- **Not to be softened**: the panel is **solid white, not a tint**; the photo touches **the right viewport edge and the header's foot and the info bar's top** (no gutter, no radius, no border); the arrows are **filled dark circles**, not outlines; the cards are real photos of boards, not colour chips; the info bar is the band colour across the full width.
- **Inner pages (T1 page head, "spec head")**: About, Species, Visit, Measure, Fitting, Rooms. Height 460 (390: stacked): white panel x 0–640 holding breadcrumb, H1 3.5rem, a 2-line lede and **a 1×3 row of spec chips** (small cards 132×72 with a 2 px outline on the first, e.g. on Species "8 species · 312 boards · 2.4 m table"), photo x 640–1440 flush right; a 56 px `#ECE7E0` info strip at the foot with 3 text cells (page-specific: e.g. Measure "€95, credited on order · about an hour per floor · quote within 3 working days").

### T2. Arc-topped pale band with a giant ghost word, carrying 3×2 photo tiles with centred 2 px white outline label boxes
Source: Woodone "Style Select" (`ref/scroll-wd-1800.png` y 320–900; RT(c) "tile grid 3 columns, tile 333×266, gap 40/30", RT(d) "label box 220×94 with 2 px white border, r0", RT(f) "band whose top edge is one huge shallow ellipse arc … giant pale ghost kanji cropped at the right edge (about 360 px glyph, colour just darker than the band)"). The same arc band repeats in `scroll-wd-2700` (Catalog) and `scroll-wd-3600` (Product).
- **What Woodone does**: the beige band's top edge is one huge ellipse wider than the viewport; at the viewport edges it starts ~85 px lower than at the centre. A giant ghost glyph, one step darker than the band, is cropped by the right edge. The section title "WOODONE Style Select" (32 px / 500, `#444`) carries a small Japanese sub-label on the same baseline. Six photo tiles 333×266 in 3 columns (gaps 40 / 30), each dimmed by a scrim and holding a centred **220×94 box with a 2 px white outline**, a white bold title and a small white sub-line.
- **Ours (home §3 "In the showroom")**: band `#ECE7E0`, arc top, **ghost word "Oak"** (Schibsted Grotesk 800, 22rem / .8, `#E2DBD1`, cropped by the right viewport edge, top at the arc, aria-hidden markup paragraph — never CSS `content`). Six tiles **P07–P12**: "The daylight table / Six boards at the north window" · "The sample wall / 312 boards, eight species" · "Room measure / Laser, moisture, thresholds" · "Seven days in the room / Boards rest before fitting" · "Fitting / Floating, glued or nailed" · "Oil and care / Natural, white or smoked". **Not numbered** (these are places and services that link to pages; not a six-step grid).
- **Shape, numbers**: arc cap = decorative empty Group `mk-arc__cap` (aria-hidden) `position: absolute; left: -15%; width: 130%; height: 360px; top: -110px; border-radius: 50%; background: #ECE7E0`; the band itself `position: relative; overflow-x: clip` so the cap never widens the page; visible rise from viewport edge to centre 85–95 px (RT ref y 410 → 325). Title row at band top + 110 px. Tiles x 180, 553, 927 (333 × 266, 1.25:1, gaps 40 / 30). Scrim `rgba(42,37,34,.28)` on each tile (hover .40, `.3s ease-in-out`, RT(g)). Label box 220×94 centred, `border: 2px solid #FFFFFF`, radius 0, padding 14 12; title Schibsted Grotesk 700 1.125rem white; sub-line Manrope 500 .75rem white, ls .02em. The whole tile is the link (`a` around the image + label).
- **Not to be softened**: the arc is a **visible curve** (≥ 80 px rise), not a straight band or a hairline; the ghost word is **≥ 300 px tall** and cropped by the right edge; the outline is **2 px white** and the box sits **on the photo**, centred; six tiles, three across.
- **Inner pages**: Species (4 tiles on P03–P06 strips: "European oak / 180 × 14 mm" …, ghost "Grain"), Fitting (3 tiles P11, P16, P12: "Floating / Click and float", "Herringbone / Glued, one border row", "Oil finishes / Natural, white, smoked, soap", ghost "Lay"), Rooms (the arc band behind the 4 cases, ghost "Room"), Care (3 tiles P12, P09, P07: "Buff", "Re-oil", "Sand", ghost "Oil"), Visit (arc band behind the "what to bring" tiles P07, P08, P02). ≥ 4 ✓.

### T3. Offset wide photo running to the right viewport edge with the same outline label, above a 4-up 2:1 captioned grid
Source: Woodone product block (`ref/scroll-wd-4500.png`; RT(e) "offset wide photo 1094×437 (2.5:1) starting at x 346, running to the viewport right edge, with the same outline label box centred", "product grid 255×128 (2:1) photos with centred caption under them"). Variant in `scroll-wd-3600.png` (photo from x 0 to 1094 under "Product").
- **What Woodone does**: on the beige band, a wide 2.5:1 photo starts at about 24 % of the viewport and runs to the right edge (no gutter); a 2 px white outline box with a white title and a white line icon sits centred on it. Under it, a 4-column grid of small 2:1 photos with centred one-line captions.
- **Ours (home §4 "On the floor now")**: **P13** (a finished living room, wide pale oak boards in low side light, a person reading on the floor against a sofa) x 346–1440 × 437, radius 0, with the outline box "On the floor now / Eight species, 312 boards" and a 32 px white line icon of three stacked boards (our own inline SVG). Under it the **4-up "Rooms we have laid"**: P14–P17, 255×128, caption centred (room name) + spec line (species · width · m²).
- **Shape, numbers**: photo wrapper x 346 → right edge (left offset 24 %); outline box 360×88 centred, same border/typography as T2, icon right inside the box. Grid x 150–1290, 4 × 255, gap 40; caption Manrope 600 1rem ink centred, spec Manrope 400 .8125rem `#6E625A` centred, 8 px under the caption.
- **Not to be softened**: the photo really **reaches the right viewport edge** and **starts left of the container's 30 % line** (not centred in the container); photos 2:1, captions centred under, no cards, no borders, no shadows.
- **Inner pages**: About (P18 wide offset with label "Since 2013 / 14 Coopers Row"; 4-up: four people at work P09, P11, P12, P02 captions = names), Species (P13 wide "Eight species" + 4-up strips), Rooms (each case opens with its own offset wide photo, alternating left-flush / right-flush, with a 4-up spec line under it), Fitting (P10 wide "Seven days, then one to three"; no 4-up on this page), Measure (P09 wide "About an hour per floor"). ≥ 4 ✓.

### T4 (support, not counted). Fixed bottom-right tab with rounded top corners
Source: RT(f) "fixed orange support tab bottom-right (x 1180–1368, rounded top 30 px, white icon + label)". Ours: `#7A6556` tab, 188×75, radius `30px 30px 0 0`, at `right: 72px; bottom: 0` (x 1180–1368 at 1440), white 24 px line icon (a window with a sun ray, our SVG) above the label "Book a daylight visit" Manrope 700 .9375rem white; link to `/visit/#book`. Hover `#66544A`, `.3s` (RT(g)). Hidden < 782 px. It is a link, not a menu.

Check against `steps/used-refs.txt` (ref-check passed): no used entry combines a white solid panel holding a board-card grid with arrows/dots beside a right-flush photo; arc band + ghost word + outline label tiles and the offset-to-edge wide photo are not on the list.

---

## Key visual concept

### (1) Reference first screen: concept, story, signature motion
- **What it shows** (`ref/woodone-first.png`): a white left half with a bold three-line statement ("living together — wood, people and the planet") and beneath it a small image card (a slider of articles) with two round dark arrows and a dot pager; the right half is one tall bright photograph of a parent and toddler at a table and a man at a pale-oak kitchen island, under a pale wooden ceiling, running off the right edge. A beige strip begins at the foot; an orange support tab sits bottom-right.
- **Story**: wood as part of an ordinary daylit home; the maker's materials are the stage for daily life.
- **Signature motion**: the hero photo **cross-fades** (slick `fade:1`, `speed:500`, RT(g)) while the left card slider and its dots advance with it; nothing moves on scroll; hover transitions .2–.3 s ease-in-out.

### (2) Our translation (same split, same card-and-photo pairing, same motion idea, same image type: photographs)
- **The scene**: the Moku showroom at the north window. **P01**: a fitter (woman, 40s, knee pads, plain grey workwear) **kneels on a pale oak test floor holding two oak planks tilted toward a tall side window**, comparing them in the light; **stacks of sample boards on edge recede along the grey plaster wall** behind her. **P02** (second still): Priya and a customer stand at the same window holding up a walnut board and an ash board side by side.
- **The story**: "**Compare the board in the daylight it will live in, before you order.**" Woodone's "wood in a daylit home" becomes "wood judged in daylight before it reaches the home".
- **The cards**: Woodone's article card becomes the **boards on that table**: four sample cards (European oak · Ash · American black walnut · Siberian larch) with a board-face photo strip, species name and width × thickness (= §0 catalogue).
- **The motion**: the photo **cross-fades P01 ↔ P02** and the **active card outline steps** oak → ash → walnut → larch in the same rhythm (500 ms fade, 4.5 s hold; RT(g)); arrows and dots move it by click; on scroll the photo layer drifts with `sp-parallax` (our addition, required).
- **The plan's composition** (product-grid / on-solid-panel / info-bar) is followed exactly: the **product grid** of board cards sits in the hero; the **text is on a solid white panel**, never on the photo; the hero ends in an **info bar**. **Not full-bleed with text over the photo.**

### (3) KV checklist (all on the home first screen at 1440×900 and visible)
| # | Reference element | Our counterpart | Position (1440×900) | Motion | Image |
|---|---|---|---|---|---|
| 1 | 44 px / 700 three-line statement on white (RT(b)) | H1 "Boards, compared / in daylight." Schibsted Grotesk **700 4.5rem / 1.04**, ink, on the solid white panel; eyebrow above, 2-line lede below | panel x 120–600; eyebrow y 150; H1 y 176–401; lede y 424–476 | none (hero: no reveal) | — |
| 2 | 418×266 slider card + two Ø32 round dark arrows + dots (RT(e)(f)) | **2×2 board-sample card grid** 420×260 (cards 204×124: photo strip 204×80 + species + size), active card 2 px `#7A6556` outline; Ø32 filled `#2A2522` arrows + 4 dots (6 px, active ink, others `#C9C0B5`) centred below | grid x 120–540, y 512–772; arrows/dots y 790–822, centred on x 330 | active outline steps every 5 s (4.5 s hold + .5 s fade), click on arrows/dots; static = oak active | **P03, P04, P05, P06** |
| 3 | Tall photo flush to the right edge, 824×734, r0 (RT(e)) | **P01** film-grain photo: fitter kneeling, two oak planks tilted to the side window, sample stacks receding along the wall; **P02** cross-fades in | x 640–1440, y 96–830 (800×734), r0, no gutter | cross-fade P01 ↔ P02 500 ms in step with the cards; `sp-parallax` `--sp-par: 8%` | **P01**, **P02** |
| 4 | Beige strip at the foot (RT(a)) | **Info bar** on the `#ECE7E0` band: 4 text cells separated by 1 px `#D4CBBF` rules — "OPEN / Tue–Sat 10:00–17:00 · Thu to 19:00" · "SHOWROOM / 14 Coopers Row, Halden Wharf" · "DAYLIGHT TABLE / North window, best 10:00–14:00" · "CALL / 040 218 5560" | x 0–1440 band, cells x 145–1150, y 830–900 | none | — |
| 5 | Fixed orange support tab, rounded top 30 px (RT(f)) | Fixed `#7A6556` tab "Book a daylight visit" with a white window-and-ray icon | x 1180–1368, y 825–900 | hover .3 s ease-in-out only | — |
| 6 | Header: logo left, nav row, hairline under it (RT(c)(d)) | One top bar: wordmark left, the **one** menu (About · Species · Visit · Measure · Fitting · Rooms · Prices), outline pill "Book a visit" right; 1 px `#E5DFD0` hairline at the foot | y 0–96 | link colour .2 s ease-in-out | — |

- Every image in the table (P01–P06) is in §6 and marked HOME.
- "Adapt, don't copy" means: no Woodone photo, text, card content, product name, logo or icon is reused; **the white panel + right-flush photo split, the card with round arrows and dots, the cross-fade, the strip at the foot and the fixed rounded tab are all kept.**

---

## 3. Home page

### First-screen composition (1440×900)
**hero_composition = product-grid · hero_text = on-solid-panel · hero_footer = info-bar · hero_fingerprint = product-grid/on-solid-panel/info-bar**
- **product-grid, how**: `mk-hero` (Group, full width, `display: grid; grid-template-columns: 640px 1fr; min-height: 734px`, `overflow-x: clip`). Column 1 = the panel (below). Inside the panel the **product grid** `mk-cards` (Group, CSS grid 2 × 2, `gap: 12px`, width 420): four `mk-card` Groups, each a link to `/species/#oak` etc., 204×124: `figure` img 204×80 (`object-fit: cover`, the board's grain running horizontally), then species name (Manrope 700 .875rem ink) and size line (Manrope 400 .75rem `#6E625A`, e.g. "180 × 14 mm · natural oil"); padding 0 0 8 0; background white; 1 px `#E5DFD0` border; active card `outline: 2px solid #7A6556; outline-offset: -2px`. Under the grid the controls `mk-cards__nav`: two `<button>` Ø32, `#2A2522` fill, white 14 px chevrons, `aria-label` "Previous board" / "Next board", and 4 dot buttons (6 px, gap 10, `aria-label` "European oak" etc.). Without JS / in static mode the controls stay visible but inert, the oak card active, P01 shown (they are buttons, not hidden content).
- **on-solid-panel, how**: column 1 is `mk-hero__panel` (Group, background `#FFFFFF` solid, padding 54px 40px 0 120px). Content top to bottom:
  - eyebrow (y 150): "INDEPENDENT WOOD FLOORING SHOWROOM · HALDEN" Manrope 700 .75rem caps ls .12em `#7A6556`;
  - **H1** (y 176–401): "Boards, compared / in daylight." — Schibsted Grotesk **700 4.5rem / 1.04**, ls −.02em, ink `#2A2522`, sentence case, three lines at 1440 ("Boards," / "compared" / "in daylight."; set with `<br>` only after "Boards," and let "compared in daylight." wrap at max-width 480 px);
  - lede (y 424–476, max 440 px): "Eight species on the floor, a 2.4-metre table at the north window, and a measurer who sees your room before anyone talks about an order." Manrope 400 1.0625rem / 1.6 ink;
  - card grid y 512–772, controls y 790–822.
  - No button in the panel (the CTA is the header pill and the fixed tab; the panel stays as calm as Woodone's).
- **Photo column**: `mk-hero__photo` (Group, **`sp-parallax`**, `--sp-par: 8%`, `overflow: clip`, no clip-path, no radius) containing `mk-hero__stills` (**`sp-parallax__layer`**, one-cell grid) with two `img` (P01, P02) stacked, `object-fit: cover; object-position: 38% 50%`. P02 is `opacity: 0` only under `html.sp-js:not(.sp-no-motion)` during its off phase; static = P01.
- **info-bar, how**: `mk-infobar` (Group, full width, background `#ECE7E0`, height 70, `display: flex` in the 1150 container x 145–1150, 4 cells equal width, `border-left: 1px solid #D4CBBF` on cells 2–4, padding 0 24). Each cell: label Manrope 700 .6875rem caps ls .12em `#7A6556` (RT(b) micro 11 px) above value Manrope 500 .9375rem ink. Paragraphs, not a table, not a list menu. The band continues to the right edge behind the fixed tab.
- **Header (nav top-bar)**: white, 96 px, 1 px `#E5DFD0` bottom hairline across the 1150 container (RT(d)). Wordmark x 145, y 30. The **one** navigation, right-aligned to x 1110: About · Species · Visit · Measure · Fitting · Rooms · Prices, Manrope 500 .9375rem ink, gap 28 (RT(b) nav 14–16 px). Then the outline pill "Book a visit" (1 px ink border, radius 31, 40 px high, padding 0 20, Manrope 600 .875rem, arrow →) at x 1150–1295. Language links, Journal, Care, Contact and Floor Notes live in the footer. Not sticky (no scroll JS; Woodone's gnav-fix is not reproduced).
- **Saturated share**: P01/P02 are low-saturation film-grain daylight; `#7A6556` has HSV S 0.30 (not counted). Target ≤ 5 % (reference 2.2 %, RT(a)); hard cap 15 % (`check-first-screen.py`); plan cap 30 %.
- No table, no form, no search, no inputs in the first screen. Exactly one menu. No cut-outs. No vertical text.
- **1280×800**: header 88; hero 640 (y 88–728) with panel 580 / photo 700; H1 **4.25rem**; panel padding-left 80; eyebrow y 116; lede 1 line shorter (max 420); cards 188×112 (strip 188×70), grid 388×236 at y 432–668; controls y 680–712; info bar y 728–800 (cells x 80–1040).
- **782–1023 px**: same split with panel 52 % / photo 48 %, H1 3.5rem, cards 2×2 at 160 px wide; info bar wraps to 2 × 2 cells (height auto, normal flow).
- **Mobile 390×844** (normal flow, single column, **no absolute positioning of any text**): header 64 (wordmark left, "Menu" button right; the pill moves into the menu overlay) → panel: eyebrow (2 lines allowed) → H1 **2.75rem / 1.06**, 3 lines → lede → photo P01 390×300 (full bleed, `--sp-par: 6%`) → card grid 2×2 at 171 px cards, gap 8, padding 0 16 → controls → info bar as 2×2 cells (1 px rules top and left), in flow. Fixed tab hidden < 782. No horizontal overflow; nothing overlaps the H1.

### Block order
**header → §1 hero (KV, T1) → §2 "Compare first, order second" narrative + founder photo + pill → §3 arc band "In the showroom" (T2, 3×2 tiles) → §4 "On the floor now" offset wide photo + "Rooms we have laid" 4-up (T3) → §5 "Eight species on the floor" spec catalogue → §6 "How a room is measured" plan drawing + five ruled stages with counting figures → §7 "Who we lay for" → §8 "What it costs" price list → §9 "From the journal" dated rows → §10 arc band "Visit the north window" + Floor Notes → footer**

| § | Block | Purpose | Layout & images | Copy |
|---|---|---|---|---|
| 1 | Hero (KV, T1) | scene and promise | white panel + **P01**/**P02** right-flush + card grid **P03–P06** + info bar | eyebrow, H1 4 words, lede 26 words |
| 2 | "Compare first, order second" + sub-label "Why the showroom works this way" | the story, why boards are judged in daylight | 1150 container, white. Title row (Latin title 2rem + sub-label on one baseline). Two columns: left x 145–640 **3 narrative paragraphs**; right x 720–1295 **P18** 3:2 (575×383, r0). Centred under both: outline **pill 380×62** "How a visit works →" (RT(d)) | ≈ 210 words |
| 3 | "In the showroom" + sub-label "Six places a floor passes through" (T2) | navigation into the showroom's services | `#ECE7E0` arc band, ghost "Oak", 3×2 tiles **P07–P12** with outline labels; `sp-stagger` + `sp-reveal--up` on tiles | 6 × (title 3–4 words + sub-line 5 words) |
| 4 | "On the floor now" (T3) + "Rooms we have laid" | proof: what the boards look like laid | same band continues (no break): offset wide **P13** to the right edge with outline label (`sp-reveal--left` wrapper, `sp-parallax` inner); then 4-up **P14–P17** captions + spec lines; text link "All four rooms →" centred; band ends 90 px below | 4 × (room + spec line) + 1 lede line |
| 5 | "Eight species on the floor" + sub-label "Board, construction, finish, supply price" | the spec catalogue (page_structure spec-catalogue) | white. Full-width 1150 table, 8 rows (§0 species), a 40×8 px tone bar per species in the first cell (CSS background on a `<span>`, decorative, not an image), price column right `nowrap`; under it a 2-line note + outline pill "Full species catalogue →". **No reveal** | 8 rows + 30 words |
| 6 | "How a room is measured" + sub-label "Five stages, one room at a time" | the process | white. Left x 145–560: our **inline SVG room plan** (4.20 × 3.60 m room, window on the north wall, board-direction hatching toward the window, dimension lines with ticks, door swing; 1.5 px `#7A6556` lines, `#ECE7E0` window fill; aria-hidden with a visually-hidden caption). Right x 620–1295: 5 **horizontal ruled rows** (1 px `#E5DFD0` top rules, 88 px each): big figure `sp-count` (Schibsted Grotesk 600 2.5rem `#7A6556`, 150 px column) · stage title (Schibsted Grotesk 600 1.125rem) · one sentence (Manrope 1rem). Figures: **45 min · 3 days · 8 % · 7 days · 6 weeks** | 5 × 20 words |
| 7 | "Who we lay for" + sub-label "Four kinds of room" | audience | `#F7F5F2` (very pale) ground. Four text blocks in one row (x 145–1295, 4 × 257, gap 40), each with a 2 px `#7A6556` top rule 40 px long, title Schibsted Grotesk 600 1.25rem, 32-word paragraph, "Typical: …" line (Manrope 600 .8125rem `#6E625A`). No photos, no portraits | 4 × 40 words |
| 8 | "What it costs" + sub-label "Prices include VAT" | decision | `#ECEBE7` (RT(a) store band) ground. Price table 7 rows (§0), **full 1150 width**, price `nowrap` right; note "European oak supplied and floated from €92 / m². Room measure and sample set are credited on order." Buttons: filled "Book a daylight visit" + outline pill "All prices →". **No reveal** | 7 rows + 30 words |
| 9 | "From the journal" + sub-label "Notes from the floor" | 3 posts | white. Woodone-style news rows (RT "News long list"): 3 rows 72 px, 1 px `#E5DFD0` rules: date (Manrope 600 .8125rem `#6E625A`, 120 px) · category tag (outline 1 px `#7A6556`, radius 31, .75rem) · title (Schibsted Grotesk 500 1.125rem) · chevron. Link "All journal notes →" right. **No images** (keeps the home free of repeats) | 3 titles |
| 10 | "Visit the north window" + sub-label "Hours, address, Floor Notes" | visit + newsletter | second `#ECE7E0` **arc band** (T2 cap repeated, ghost "Daylight" cropped right). Left x 145–640: hours (4 lines), address, tram line 3, parking, buttons "Book a daylight visit" (filled `#7A6556`) + "Call 040 218 5560" (outline pill). Right x 720–1295: white panel (padding 40, r0) "Floor Notes" — 2 sentences + **newsletter slot** (email + submit + notice). **No reveal on the form or its panel** | ≈ 90 words |
| 11 | Footer (`#2A2522`) | address, hours, links, languages | white wordmark (bars in `#C9B8A8`), address + hours left; 3 link columns (Showroom: Species, Visit, Measure, Fitting, Rooms, Prices · About: About, Journal, Care, Floor Notes, Contact · Languages: EN · zh-TW · ja · FR · DE, each labelled in its own language in the locale files); © line, 1 px `rgba(255,255,255,.18)` rule | — |

**Home photo positions**: P01, P02 (§1 photo), P03, P04, P05, P06 (§1 cards), P18 (§2), P07–P12 (§3), P13, P14, P15, P16, P17 (§4) = **18 positions, 18 unique images**; 17 visible in static mode (P02 sits under P01). ≥ 8 ✓. No image repeats on the home page.

**Home word count**: ≥ 250 English words required; planned ≈ 900 (hero 30 + §2 210 + §3 50 + §4 60 + §5 80 + §6 120 + §7 160 + §8 50 + §10 90). ≥ 3 narrative paragraphs of ≥ 20 words: §2's three.

Notes per block:
1. **Section titles everywhere**: Latin title Schibsted Grotesk 500 2rem / 1.2 `#4A423C` + sub-label Manrope 400 1rem `#6E625A` on the **same baseline**, 20 px gap (RT(b) "WOODONE Style Select" + Japanese sub-label; ours is Latin title + English sub-label; in zh-TW / ja the sub-label is local text, the title stays as a local heading — both translated, no mixed-script requirement).
2. **§2 paragraphs**:
   1. Maren's 17 years of fitting, the clients who chose from printed swatches under shop light and then disliked the colour at home; why she opened a showroom at a north window in 2013 (≈ 70 words).
   2. What the daylight table is: 2.4 m, up to six boards, the same board seen at 10:00 and at 14:00; why oak looks pink under warm lamps and grey under cloud (≈ 70 words).
   3. What we do not do: no order on the first visit, no quote before a room measure, no boards fitted before seven days in the room (≈ 60 words).
   **P18**: Maren at the workbench, planing a board end beside the window (3:2). Pill "How a visit works →" links `/visit/`.
3. **§3 tile links**: Daylight table → `/visit/` · Sample wall → `/species/` · Room measure → `/measure/` · Seven days in the room → `/fitting/#rest` · Fitting → `/fitting/` · Oil and care → `/care/`.
4. **§4**: lede line above the photo, left in the container: "Four rooms from the last two years, in four of the eight species." Captions: "Hallway, Old Town terrace" / "Smoked oak · 180 mm · 22 m²"; "Loft, Wharf Street" / "Douglas fir · 280 mm · 64 m²"; "Kitchen-diner, Elm Rise" / "Oak herringbone · 38 m²"; "Bedroom, Canal Row" / "Walnut · 160 mm · 16 m²". Each links `/rooms/#hallway` etc.
5. **§5 table**: columns Species · Board · Construction · Finish · Supply from. Tone bars: oak `#C9A97E`, smoked oak `#7B5E45`, herringbone `#CDB08A`, ash `#D8C4A2`, maple `#E2CFAE`, walnut `#5A3F30`, larch `#C79E6E`, fir `#B98A5C` (decorative 40×8 px; total area tiny). Header row Manrope 700 .75rem caps ls .1em `#7A6556`, 1 px ink bottom rule; rows 56 px, 1 px `#E5DFD0` rules; species Schibsted Grotesk 600 1rem; others Manrope 400 .9375rem; price Manrope 700 1rem `tabular-nums`.
6. **§6 rows**: "45 min — The daylight table: up to six boards at the north window; you leave with two or three." · "3 days — The written quote, after Elias has measured the room and read the subfloor." · "8 % — The cutting allowance on the board count (12 % for herringbone)." · "7 days — Boards rest flat in your room before anyone fits them." · "6 weeks — We come back to check the gaps and buff the oil." `sp-count` only on the figures with ASCII digits (all five). Below the rows: pill "How a room is measured →" (`/measure/`).
7. **§7**: Homes ("Typical: oak, 20–60 m²") · Rented flats ("Typical: ash or oak, floating, can be sanded twice more") · Small studios and shops ("Typical: larch or fir, up to 200 m²") · Restorers ("Typical: solid boards matched to an old floor").
8. **§10 hours**: "Tuesday–Saturday 10:00–17:00 · Thursday until 19:00 · Closed Sunday and Monday · Daylight table best 10:00–14:00."

### Comparison with the most recent themes (must not match)
| # | Shikai Eye Clinic | Kuren College | Tejun Check | Keisan Actuaries | **Moku Floors** |
|---|---|---|---|---|---|
| 1 | strip + bar | photo hero with slate wedge, title below, logo-row | giant arc ground hero | frosted card shelf on photo hero | **white solid panel + board-card grid + right-flush photo + info bar** |
| 2 | triptych hero | course-week ruled sheet | tick-square sheet with dotted rows | plum wedge band of services | **narrative + founder photo + centred pill** |
| 3 | problem narrative | sticky-media narrative | arrow-tab buttons | aurora CTA panel | **arc band, ghost word, 3×2 outline-label tiles** |
| 4 | giant word + 4 symptom rows | gradient figure squares | … | … | **offset wide photo to the edge + 4-up rooms** |
| 5 | mist band + 2×2 chapters | 3 outline cards | | | **species spec table (8 rows)** |
| 6 | parallax band | parallax yard band | | | **SVG room plan + 5 counting ruled rows** |
| 7 | portrait + ring roundels | named rows beside a photo | | | **who we lay for (4 text blocks)** |
| 8 | 3 cards | fee table | | | **price list on stone band** |
| 9 | fee table | 3 posts | | | **dated journal rows** |
| 10 | newsletter panel | entry band | | | **second arc band: visit + Floor Notes** |

Why it is not the same: none of the four opens with a **solid white panel holding a product grid beside a photo flush to the right edge**; none uses an **arc-topped band with a ghost word** or **outline label boxes on photo tiles**; the only parallax here is inside the hero and the offset photo, not a separate full-bleed band (Shikai and Kuren both have a parallax band at §6 — we deliberately have none). Kuren's "named rows beside a photo" is not used (our people live on About as T3 captions). Tejun's arc is a ground behind the hero; ours is a band's top edge mid-page with tiles on it.

---

## 4. Inner pages (10 pages + Journal list + 3 posts)

Every page: one top bar, a T1 spec head (or a plain white head on utility pages), section titles with sub-labels, 1150 container, dark footer, fixed tab ≥ 782. Same-page images never repeat.

| Page (slug) | Core content | Techniques | Images |
|---|---|---|---|
| **About** (`about`) | the cooperage warehouse; 2013; Maren's reason; the name; the 7 people (named rows inside T3 captions: four on the 4-up, three more as a ruled list below); what we do not do | **T1 head** (chips: "Since 2013 · 7 people · 1 north window"), **T3** offset P18 + 4-up people at work | P08 head, P18, P09, P11, P12, P02 |
| **Species** (`species`) | the spec catalogue: the 8-row table (as home §5) + one section per species (`#oak`, `#smoked-oak`, `#herringbone`, `#ash`, `#maple`, `#walnut`, `#larch`, `#fir`): board, construction, finish, how it looks at 10:00 vs 14:00, rooms it suits, supply price | **T1 head** (chips "8 species · 312 boards · 2.4 m table"), **T2** arc band with 4 strip tiles (P03–P06), **T3** P13 wide + 4-up rooms by species | P07 head, P03–P06, P13, P14–P17 |
| **Visit** (`visit`) | the daylight table; what happens in 45 minutes; what to bring (a photo of the room, a door offcut, a cushion or tile you live with); hours; the booking form (`#book`) | **T1 head** (chips "45 min · free · best 10:00–14:00"), **T2** arc band 3 tiles "What to bring" (P07, P08, P02) | P01 head, P07, P08, P02 |
| **Room Measure** (`measure`) | the 5 stages in full; the SVG plan; moisture limits; what the quote contains; €95 credited on order | **T1 head** (chips "€95 · ~1 h per floor · 3 days"), **T3** P09 wide "About an hour per floor" + 4-up "What we photograph" (P13 "Thresholds", P14 "Board direction", P16 "Borders", P18 "Old boards to match") | P10 head, P09, P13, P14, P16, P18 |
| **Fitting & Finishes** (`fitting`) | floating / glued or nailed / herringbone; seven days in the room (`#rest`); oils (natural, white, smoked, soap); fitting times; fitting prices | **T1 head** (chips "7 days rest · 1–3 days · from €28 / m²"), **T2** 3 tiles (P11, P16, P12), **T3** P10 wide "Seven days, then one to three" | P15 head, P11, P16, P12, P10 |
| **Rooms** (`rooms`) | the 4 cases (`#hallway`, `#loft`, `#kitchen`, `#bedroom`): room, species, m², method, days, what the client wanted, what we changed after the measure | **T1 head** (chips "4 rooms · 140 m² · 4 species"), **T2** arc band behind, **T3** each case = offset wide photo alternating sides + spec line | P13 head, P14, P15, P16, P17 |
| **Prices** (`prices`) | the 7-item price list; the 8 species supply prices; worked example (oak floated €92 / m²); deposit (30 % on order, rest after fitting); cancellation (free up to 7 days before delivery) | **T1 head** (chips "Free visit · €95 measure · from €28 / m²"), tables full width | P05 head |
| **Care & FAQ** (`care`) | daily care, re-oil every 1–2 years, sand and re-oil €36 / m²; 10 Q&A in 4 groups (Choosing · Measuring · Fitting · Living with it) as `details` rows | **T2** 3 tiles (P12, P09, P07) | P12, P09, P07 |
| **Contact** (`contact`) | address, tram, parking, phone, hours, contact form slot | plain white head; 3 ruled info columns; form | P04 |
| **Floor Notes** (`newsletter`) | what the letter holds (four a year: new boards on the wall, one room laid, one care note); subscription slot | white panel on the `#ECE7E0` arc band (T2 cap) | P06 |
| **Journal** (`journal`) | posts list (role `posts`, empty content) | archive: dated rows like home §9 (date · category pill · title · chevron) + featured thumbs 2:1 on the right | — |
| Posts ×3 | §0 journal | single: 720 text column in 1150, featured image 2:1 above | P02 (post 1), P10 (post 2), P14 (post 3) |

Standard pages map: home, about, news (→ Journal), article (→ post 1), category (→ *Showroom*), tag (→ *daylight*), newsletter (→ Floor Notes, its own page), contact (→ Contact). Templates: `front-page`, `page`, `page-newsletter` (or page), `page-contact` (or page), `single`, `archive`, `category` (or archive), `tag.html` (from archive, label TAG), `search`, `404`, `index`. Exactly one page with role `posts` (Journal). Posts have categories and tags.

Technique carry-over count: T1 on 7 inner pages (About, Species, Visit, Measure, Fitting, Rooms, Prices), T2 on 6 (Species, Visit, Fitting, Rooms, Care, Floor Notes cap), T3 on 5 (About, Species, Measure, Fitting, Rooms). ✓ ≥ 4.

---

## 5. Colour and type

### Colour (reference relationship; one hue replaced, band cooled; reasons below)
| Token (theme.json slug) | Hex | Role | Source | First-screen share |
|---|---|---|---|---|
| `base` | `#FFFFFF` | ground, hero panel | RT(a) ground `#FFFFFF` (same) | ≈ 52 % |
| `ink` | `#2A2522` | H1, body text, arrows | RT(a) ink `#212529` (same lightness, warmed toward the wood) | ≈ 3 % |
| `heading` | `#4A423C` | section titles | RT(b) heading grey `#444444` (warmed, ±0 % L) | — |
| `muted` | `#6E625A` | sub-labels, meta, spec lines | — | < 1 % |
| `accent` | `#7A6556` | tab, active card outline, eyebrow, figures, filled buttons | plan palette chojicha, clove brown (replaces RT(a) orange `#FF4D00`) | ≈ 2 % (tab) |
| `accent-deep` | `#66544A` | hover | — | — |
| `band` | `#ECE7E0` | hero foot info bar, arc bands | RT(a) band beige `#F1EADA` → cooled (L 91 % vs 93 %, within 5 %) | ≈ 8 % |
| `stone` | `#ECEBE7` | price band | RT(a) store band `#ECEBE7` (same) | — |
| `ghost` | `#E2DBD1` | ghost words | RT(f) "just darker than the band" | — |
| `hairline` | `#E5DFD0` | header rule, table rules, card borders | RT(d) `#E5DFD0` (same) | < 1 % |
| `rule` | `#D4CBBF` | info-bar cell rules | — | — |
| `paper` | `#F7F5F2` | §7 ground | — | — |
| `footer` | `#2A2522` | footer band | ink | — |
| photo | film-grain daylight | — | RT(e) photo ≈ 36 % | ≈ 35 % |

- **Why the orange is replaced**: Woodone's orange `#FF4D00` is a fully saturated warning colour used only on the support tab; the plan fixes palette chojicha (clove brown) `#7A6556` and a quiet first screen (note: "Quiet palette"). We keep its **role and area** (one small accent on the fixed tab, ≈ 2 %) and drop its saturation. The logo teal is dropped entirely (no second hue, our wordmark is brown).
- **Why the band is cooled**: common rule "do not default to beige / cream"; `#F1EADA` reads cream next to oak photos. `#ECE7E0` keeps the same lightness band (−2 %) and the same warm-grey relationship to white, so photos of pale oak still separate from it. Ground, store band and hairline keep the reference values exactly.
- **First-screen saturation**: measured S > 0.5 & V > 0.35 ≤ 5 % target (reference 2.2 %); `check-first-screen.py` hard cap 15 %; plan cap 30 %. Board-tone photos are low-saturation (STYLE).
- Contrast: white on `#7A6556` 5.6:1; `#7A6556` on white 5.6:1 (eyebrow 12 px bold caps OK); `#6E625A` on white 6.2:1; ink on `#ECE7E0` 12.9:1.

### Type (font_direction **sans**: Latin sans for headings and body + Noto Sans TC / JP, CJK gothic)
- **Headings**: **Schibsted Grotesk** (variable, wght 400–900, roman) — `"Schibsted Grotesk", "Noto Sans TC", "Noto Sans JP", system-ui, sans-serif` (per-locale stacks below).
- **Body**: **Manrope** (variable, wght 200–800) — `"Manrope", system-ui, -apple-system, "Segoe UI", sans-serif`.
- **zh-TW** (`:root:lang(zh*)`): display `"Schibsted Grotesk", "Noto Sans TC", sans-serif`; body `"Manrope", "PingFang TC", "Microsoft JhengHei", sans-serif` (body must not contain Noto Sans TC or any Japanese font).
- **ja** (`:root:lang(ja)`): display `"Schibsted Grotesk", "Noto Sans JP", sans-serif`; body `"Manrope", "Hiragino Sans", "Yu Gothic", "Meiryo", sans-serif`.
- No serif or Mincho anywhere. CJK sizes ≈ 0.75 × Latin heading sizes (H1 3.375rem, H2 1.5rem), body line-height 1.85, caps labels `text-transform: none` under `:lang(zh*)`, `:lang(ja)`. fr/de: `hyphens: auto` (headings `hyphens: manual` + `overflow-wrap: anywhere` guard for long German compounds in the hero panel).
- Load **all** fonts through theme.json `fontFamilies` + `fontFace` (Schibsted Grotesk, Manrope, Noto Sans TC subset 500/700, Noto Sans JP subset 500/700; woff2 in `assets/fonts/`, each listed in theme-meta.json `fonts[].files` with licenseFile (OFL), each family named in readme.txt). Use the Hokuto/Hada subsetting workaround (the shared zh subset script is broken). Editor and front end show the same faces: copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and require it (style.css uses `:lang(`). `check-editor-fonts.mjs` must pass en and zh-TW.

| Use | Family / weight | Size / line-height | Extras | Source token |
|---|---|---|---|---|
| H1 (hero) | Schibsted Grotesk 700 | **4.5rem** / 1.04 (1280: 4.25rem; 782–1023: 3.5rem; 390: 2.75rem) | ls −.02em, sentence case | RT(b) hero 44 / 700 — enlarged to the ≥ 4.25rem rule, weight kept |
| theme.json `huge` | — | 4.5rem | largest preset ≥ 4.25rem ✓ | — |
| Ghost words | Schibsted Grotesk 800 | 22rem / .8 (desktop only) | `#E2DBD1`, aria-hidden | RT(f) ~360 px glyph |
| Section titles (H2) | Schibsted Grotesk 500 | 2rem / 1.2 | `#4A423C` + sub-label Manrope 400 1rem `#6E625A` on the baseline | RT(b) H2 32 / 500 / 38.4 `#444` |
| Page H1 (spec heads) | Schibsted Grotesk 700 | 3.5rem / 1.06 | | — |
| H3 | Schibsted Grotesk 400 | 1.5rem / 1.2 | | RT(b) H3 24 / 400 / 28.8 |
| Label-box titles | Schibsted Grotesk 700 | 1.125rem | white | RT(e) 18 / 700 |
| Figures (§6) | Schibsted Grotesk 600 | 2.5rem / 1 | `#7A6556`, tabular | — |
| Body | Manrope 400 | 1rem / 1.8 | ink | RT(b) body 16 / 28.8 |
| Lede | Manrope 400 | 1.0625rem / 1.6 | | — |
| Nav | Manrope 500 | .9375rem | ink | RT(b) nav 14–16 / 400 |
| Buttons / pill | Manrope 600 | .90625rem (14.5 px) | ls .04em | RT(b) button 14.5 |
| Micro labels | Manrope 700 | .6875rem / .75rem | caps ls .12em `#7A6556` | RT(b) micro 11 |
theme.json sizes: `small` .8125rem, `medium` 1rem, `large` 1.5rem, `x-large` 2rem, `xx-large` 3.5rem, `huge` 4.5rem (fluid off for `huge` above 1024).

---

## 6. Photos (18, Grok, one at a time; Read every one; redo any with text, letters, numbers, logos, brand marks, bad hands or faces, or style drift)

**STYLE** (one string for the whole theme; `IMAGE_STYLE="<STYLE>" scripts/grok-image.sh out.webp "<subject>"`):
> Film photograph with fine silver grain, soft natural daylight from one tall side window, slightly lifted blacks, low saturation, warm pale wood tones against cool grey plaster and white walls, quiet real interiors, 35mm lens at eye level or low, calm documentary composition with generous negative space, candid adults at work or at home, diverse people in plain unbranded clothing, natural skin tones, international-neutral modern setting, no Japanese elements, no text, no letters, no numbers, no logos, no brand names, no signage, no watermark.

| # | Subject (prompt core) | Crop | Used on | Home |
|---|---|---|---|---|
| P01 | a woman fitter in her 40s with knee pads and plain grey workwear kneels on a pale oak test floor holding two long oak planks tilted toward a tall side window, comparing them in the light; stacks of sample boards on edge recede along a grey plaster wall behind her | 4:5 → 800×734 | Home hero still 1; Visit head | **HOME** |
| P02 | at the same tall window, a showroom assistant (South Asian woman, 30s) and a customer (older man) hold up a dark walnut board and a pale ash board side by side, looking at them | 4:5 | Home hero still 2; Visit tile; About 4-up; post 1 | **HOME** |
| P03 | flat daylight close-up of one pale European oak board face, natural oil, grain running horizontally, filling the frame | 5:2 | Home hero card (oak); Species tile | **HOME** |
| P04 | same framing, ash board, pale with strong straight grain | 5:2 | Home hero card (ash); Species tile; Contact | **HOME** |
| P05 | same framing, American black walnut board, chocolate brown with soft figure | 5:2 | Home hero card (walnut); Species tile; Prices head | **HOME** |
| P06 | same framing, Siberian larch board, honey tone with tight knots | 5:2 | Home hero card (larch); Species tile; Floor Notes | **HOME** |
| P07 | a 2.4 m pale wooden table under a tall north window with six boards laid across it, two pairs of hands moving one board, seen from slightly above | 5:4 | Home §3 tile; Species head; Visit tile; Care tile | **HOME** |
| P08 | hundreds of sample boards stacked on edge in long shelves along a grey plaster wall, receding into the room, daylight from the left | 5:4 | Home §3 tile; About head; Visit tile | **HOME** |
| P09 | a man in his 30s kneels on a bare concrete subfloor in an empty room, pressing a pin moisture meter to the floor, a laser measure beside his knee, window light | 5:4 | Home §3 tile; Measure T3 wide; About 4-up; Care tile | **HOME** |
| P10 | bundled wood flooring packs resting flat on spacers in an empty daylit room with white walls, nothing else in the room | 5:4 | Home §3 tile; Measure head; Fitting T3 wide; post 2 | **HOME** |
| P11 | a fitter (Black man, 40s, knee pads) taps a floor board into place with a tapping block and rubber mallet, half-laid floor, low angle | 5:4 | Home §3 tile; Fitting tile; About 4-up | **HOME** |
| P12 | a hand with a cotton pad buffing oil into a pale oak floor in raking window light, sheen visible | 5:4 | Home §3 tile; Fitting tile; Care tile; About 4-up | **HOME** |
| P13 | a finished living room with wide pale oak boards in low afternoon side light, a woman reading on the floor leaning against a linen sofa, sparse furniture | 5:2 (wide) | Home §4 T3 wide; Species T3 wide; Rooms head; Measure 4-up | **HOME** |
| P14 | a narrow terrace-house hallway with a smoked oak floor running to the front door, daylight from a fanlight, a coat on a hook, no text | 2:1 | Home §4 grid; Rooms (hallway); Species 4-up; Measure 4-up; post 3 | **HOME** |
| P15 | a tall warehouse loft with very wide Douglas fir planks, steel window, a long table, soft morning light | 2:1 | Home §4 grid; Rooms (loft); Species 4-up; Fitting head | **HOME** |
| P16 | a kitchen-diner with an oak herringbone floor and one border row, wooden table and chairs, daylight from a garden door | 2:1 | Home §4 grid; Rooms (kitchen); Species 4-up; Measure 4-up; Fitting tile | **HOME** |
| P17 | a calm bedroom with a dark walnut floor, white bed linen, a window with a thin curtain | 2:1 | Home §4 grid; Rooms (bedroom); Species 4-up | **HOME** |
| P18 | the founder (woman, late 50s, short grey hair, canvas apron) at a workbench beside a tall window, planing the end of a board, shavings on the bench | 3:2 | Home §2; About T3 wide; Measure 4-up | **HOME** |

18 unique images, all 18 on the home page (17 visible in static mode), 0 cut-outs, each ≤ 300 KB webp and ≤ 2000 px. No image repeats within a page (checked per page in §4).

---

## 7. Motion and scroll (sp-scroll; from stage-a "scroll-effect candidates")

Copy `pipeline/assets/sp-scroll/` unchanged into `assets/`; enqueue CSS + JS in `<head>` (not deferred); `add_editor_style('assets/sp-scroll.css')`. Effects chosen: **reveal (up / left) with stagger, count, parallax**. Hero: **no reveal**. Forms, price list, species table and legal text: no reveal. `--sp-dist: 24px`, `--sp-dur: .8s`, easing `cubic-bezier(.23,1,.32,1)` (sp-scroll default).

| Where | Class | Source (Woodone, RT(g)) | Trigger / time / easing |
|---|---|---|---|
| §3 six tiles; T2 tiles on Species, Fitting, Care, Visit | parent `sp-stagger`, each tile `sp-reveal sp-reveal--up` | Style Select tiles (static on Woodone; their hover is .2–.3 s ease-in-out, kept as plain CSS) — our addition | IO enter; 120 ms steps; 24 px; .8 s |
| §4 offset wide photo wrapper; T3 wide photos inner pages | `sp-reveal sp-reveal--left` on the wrapper Group (`mk-offset`) | product wide photo (static on Woodone) — our addition: it slides 24 px in from the side it is flush to | IO enter; .8 s |
| §4 4-up grid; T3 4-ups | parent `sp-stagger`, each item `sp-reveal sp-reveal--up` | product grid | 120 ms steps |
| §6 figures; T1 chips on Measure / Fitting | paragraph `sp-reveal sp-count` | — (ours) | count 1.2 s easeOutCubic; "45 min", "3 days", "8 %", "7 days", "6 weeks" |
| Hero photo | `sp-parallax` `--sp-par: 8%` (mobile 6 %) | hero slick fade, 500 ms | CSS scroll-driven; JS fallback |
| §4 offset wide photo (inner Group) | `sp-parallax` `--sp-par: 6%` (mobile 5 %) | — (ours) | CSS scroll-driven |

**Hero cross-fade + card step** (theme CSS + `assets/js/mk-hero.js`, ≈ 40 lines, click only, no scroll listener, no library): a 10 s cycle = 2 × (4.5 s hold + .5 s fade) for P01 ↔ P02; the active card class moves every 5 s (oak → ash → walnut → larch, 20 s loop); outline change uses `transition: outline-color .5s ease`. Only under `html.sp-js:not(.sp-no-motion)` and `@media (prefers-reduced-motion: no-preference)`; otherwise P01 + oak active. Clicking an arrow or a dot sets the active card, shows P01 for oak/ash and P02 for walnut/larch, and pauses autoplay for 15 s. `aria-live="off"` on the grid; `aria-pressed` on the dots.

Count of `.sp-reveal` on home ≤ 60 % of blocks; 0 inside §1.

### 7.1 Parallax (required)
1. **Hero** (`mk-hero__photo`, Group `sp-parallax`): background = P01/P02 inside `.mk-hero__stills.sp-parallax__layer`; foreground = none on the photo (all text is in the panel and the info bar, outside the moving layer). `--sp-par: 8%` desktop, 6 % ≤ 781 px (mobile keeps it). Woodone counterpart: the hero photo's slow fade gives the right half life while the left stays still; we add depth to the same half.
2. **§4 offset wide photo** (`mk-offset__photo`, Group `sp-parallax` inside the `sp-reveal--left` wrapper): `figure > img` P13; foreground = the outline label box, a **sibling** of the parallax Group, absolutely centred in the wrapper (not inside the moving layer). `--sp-par: 6%`, mobile 5 %.
- `check-parallax.mjs` (desktop + mobile): layer displacement ≥ 6 px; 0 with reduced motion; reveal checks pass (≥ 3 hidden before entry: §3 tiles, §4 wrapper, §4 grid items, §6 figures).

---

## 8. Responsive rules (hard)
- **390 px first screen**: single column in normal flow; **no vertical text, no absolutely positioned labels over text**; nothing overlaps the H1; fixed tab hidden; ghost words hidden (< 782); info bar cells in flow (2 × 2).
- **No horizontal overflow** at 390 and 1280: `overflow-x: clip` on html/body, on `mk-hero`, on every arc band (the cap is 130 % wide) and on the T3 wrapper.
- **Price list and species table** (home §5, §8, Species, Prices): at ≥ 782 px they span the **full 1150 container** (`width: 100%`, `table-layout: auto`); the price column `white-space: nowrap; text-align: right` and never clipped (check at 800 and 1280); no fixed column widths that push the price out; no `overflow: hidden` on the table wrapper.
- **Every table < 782 px stacks**: each row becomes a block — name bold on line 1, detail cells as "Label: value" lines (labels written in markup as visually-hidden-on-desktop `<span class="mk-th">`, not CSS `content`), price right-aligned on its own line.
- **T2 tiles**: 3 → 2 columns (< 1024) → 1 column (< 600, tile 1.25:1 full width); label box stays 220×94 centred (min 200 wide). Arc cap height 200 px < 782 (rise ≈ 40 px).
- **T3**: offset 24 % ≥ 1024; 12 % at 782–1023; < 782 the photo is full width 2.5:1 with no offset and the label box 260×72; 4-up → 2 × 2 (< 1024) → 2 × 2 at 390 with 171 px items.
- §6 SVG plan above the rows < 1024 (max-width 360, centred); rows keep figure + text side by side down to 390 (figure column 110 px, 2rem).
- §7 four blocks → 2 × 2 (< 1024) → 1 column (< 600).
- Section padding 90 px desktop (RT(c)), 56 px mobile; container 1150 + 20 px gutters on mobile.

---

## 9. Similarity to the reference (target ≈ 80 %; numbers from reference-tokens.md)

Photographs and copy are our own; dimensions copy Woodone's measured values unless noted.

| Dimension | Woodone (RT) | Moku Floors |
|---|---|---|
| Ground / ink | `#FFFFFF` / `#212529` (a) | `#FFFFFF` / `#2A2522` |
| Heading grey | `#444444` (b) | `#4A423C` |
| Band | beige `#F1EADA` (a) | `#ECE7E0` (cooled, not cream) |
| Store band | `#ECEBE7` (a) | `#ECEBE7` |
| Accent | orange `#FF4D00`, tab only, ~1.5 % (a) | `#7A6556`, tab + small accents, ~2 % |
| Hairline | 1 px `#E5DFD0` (d) | 1 px `#E5DFD0` |
| First-screen saturation | 2.2 % (a) | ≤ 5 % |
| Hero split | white 616 / photo 824 × 734 flush right (c)(e) | white 640 / photo 800 × 734 flush right |
| Hero statement | 44 / 700, 3 lines, ink (b) | 72 / 700, 3 lines, ink (≥ 4.25rem rule) |
| Slider card | 418 × 266, Ø32 dark round arrows, 6 px dots (e)(f) | 2 × 2 card grid 420 × 260, Ø32 dark round arrows, 6 px dots |
| Hero foot | beige strip (a) | 70 px band info bar |
| Header | 110 px, utility row + nav, hairline (c)(d) | 96 px, one nav row (one-menu rule), hairline |
| Body type | 16 / 28.8 (1.8) 400 (b) | Manrope 16 / 28.8 400 |
| H2 | 32 / 500 / 38.4, `#444`, + sub-label on baseline (b) | 32 / 500 / 38.4, `#4A423C`, + sub-label on baseline |
| H3 | 24 / 400 / 28.8 (b) | 24 / 400 / 28.8 |
| Button / pill | 14.5 px; outline pill 380 × 62, 1 px ink, r31, arrow right (b)(d) | 14.5 px; outline pill 380 × 62, 1 px ink, r31, arrow right |
| Container | 1150 (x 145–1295) (c) | 1150 (x 145–1295) |
| Section padding | 90 / 90 (c) | 90 / 90 (56 mobile) |
| Tiles | 333 × 266 (1.25:1), 3 cols, gap 40 / 30 (c)(e) | 333 × 266, 3 cols, gap 40 / 30 |
| Label box | 220 × 94, 2 px white, r0, title 18 / 700, sub 11 (d)(e) | 220 × 94, 2 px white, r0, title 18 / 700, sub 12 |
| Arc band | ellipse wider than viewport, ~85 px rise, ghost glyph ~360 px (f) | ellipse 130 % wide, 85–95 px rise, ghost word 352 px |
| Offset wide photo | 1094 × 437 (2.5:1) from x 346 to the edge (e) | 1094 × 437 from x 346 to the edge |
| Product grid | 255 × 128 (2:1), 4 cols, centred caption 16 px (c)(e) | 255 × 128, 4 cols, gap 40, centred caption 16 px + spec 13 px |
| Fixed tab | 188 × 75, r 30 30 0 0, x 1180–1368 (f) | 188 × 75, r 30 30 0 0, x 1180–1368 |
| Radius / shadow | photos r0, no shadows (d) | photos r0, no shadows |
| Image treatment | bright daylit interiors with people, low saturation (e) | film-grain daylight interiors with people, low saturation |
| Motion | slick fade 500 ms; hover .2–.3 s ease-in-out; no scroll reveal (g) | cross-fade 500 ms + card step; hover .2–.3 s; reveal .8 s; count 1.2 s; parallax 8 / 6 % |
| Decoration | hairlines, outline pill, dots + round arrows, ghost glyph, arc, fixed tab (f) | hairlines, outline pill, dots + round arrows, ghost word, arc, fixed tab, SVG room plan |

---

## 10. Forms (form contract v1: `steps/form-contract-v1` exists)
Read `pipeline/assets/forms/README.md`. Copy `shippress-forms.php` unchanged to `inc/`, the CSS and editor JS unchanged to `assets/`; require it in functions.php. Patterns stay literal block markup with a small PHP island for `shippress_form_slot`. **No form on the home first screen. No `sp-reveal` on any form, form panel or its wrapper.**

- **Visit (`visit`, booking, `#book`)**: white panel (padding 40, r0, 1 px `#E5DFD0`) on white, 720 px column, title "Book a daylight visit" + sub-label "45 minutes, free". `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`.
  - Fallback (buffered literal markup, unchanged class/href): filled button "**Email the showroom**" (`wp-element-button`, `mailto:hello@moku-floors.example?subject=<forms_book_subject>`) + sentence "Opens your email app. Tell us the room, the species you are curious about and two times that suit you; best light is 10:00–14:00." Never link to /visit/ or /contact/.
  - Recommended CF7 fields (readme only; the theme does not create them), visible labels: name* · email* · phone · preferred day (select Tue–Sat)* · time (select: 10:00, 11:00, 12:00, 13:00, 14:00, 15:00, 16:00; Thursday also 17:00, 18:00)* · species of interest (checkboxes: the 8 §0 species) · room and size (text, "e.g. living room, 24 m²") · message (textarea) · consent* ("Moku Floors may reply about this visit") · submit "Book the visit".
- **Contact (`contact`)**: under the three info columns. Same slot, kind contact. Fallback button "**Email us**" → `mailto:hello@moku-floors.example?subject=<forms_contact_subject>` + one line. Fields: name*, email*, phone, subject, message*, consent*.
- **Floor Notes (`newsletter`)**: standalone page (not an alias of Journal); white panel on the arc band. `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@moku-floors.example', 'label' => forms_email, 'submit' => forms_subscribe, 'notice' => forms_mail_notice, 'subject' => forms_mail_subject ) )`. Fields: email* (`type=email`, required) + submit + visible notice.
- **Home §10**: the same newsletter slot in the white panel on the band (light tokens). **Footer**: a link "Floor Notes" only, no form.
- **Plugin order** (shared helper): newsletter MailPoet (explicit id) → MC4WP; CF7/WPForms only with an explicit dedicated newsletter id. Contact/booking CF7 → WPForms. Without plugins: required email + submit (native mailto POST with the entered address) + notice; never claim success.
- **Tokens** (style.css → theme.json presets):
  - **Light** (Visit, Contact, Floor Notes, home §10): `--sp-form-accent: var(--wp--preset--color--accent)` #7A6556; `--sp-form-on-accent: #FFFFFF`; `--sp-form-radius: 0` (inputs) — submit uses the pill radius 31 px via scoped CSS; `--sp-form-focus: var(--wp--preset--color--ink)` #2A2522 (2 px outline, offset 2); `--sp-form-surface: #FFFFFF`; `--sp-form-text: #2A2522`. Inputs 1 px `#C9C0B5` border, 48 px high, Manrope 1rem; hover border `accent`. Labels Manrope 600 .8125rem ink. Submit filled `accent`, white, Manrope 600 .90625rem ls .04em, 48 px, hover `accent-deep`. Checkbox/radio `accent-color: #7A6556`. Error: text and border `#A33A2B`, message under the field. Success: `#ECE7E0` panel with a 3 px `accent` left rule, ink text.
  - **Dark** (`.mk-dark`, for a form on the footer ink): surface `#3A332F`, text `#FFFFFF`, accent `#E2DBD1`, on-accent `#2A2522`, focus `#FFFFFF`, borders rgba(255,255,255,.5), labels `#ECE7E0`, error `#FFC0B5`, success `#D9E4D2`. Tested even though no shipped page uses it.
  - States styled: input, textarea, select, checkbox/radio, label, submit, focus-visible, disabled, error, success; scoped to CF7, WPForms, MailPoet, MC4WP (plus Jetpack / `.wp-block-form`) and `.sp-newsletter-fallback`; no global selectors.
- **i18n semantic keys** in `inc/i18n/en.php` (extract with `L10N_SEMANTIC=1`; en / zh-TW / ja / fr / de as local rewrites; translate dynamic block attributes too):
  | Key | English |
  |---|---|
  | `forms_email` | "Email address" |
  | `forms_subscribe` | "Send me Floor Notes" |
  | `forms_mail_notice` | "This opens your email app. Send the message to subscribe; you are not subscribed yet." |
  | `forms_mail_subject` | "Subscribe to Floor Notes" |
  | `forms_contact_subject` | "A question for Moku Floors" |
  | `forms_book_subject` | "Daylight visit: booking request" |
  | `contact_email` | "Email us" |
  | `book_email` | "Email the showroom" |
  | `forms_contact_note` | contact fallback sentence |
  | `forms_book_note` | booking fallback sentence above |
- **Validation**: `form-runtime-check.php` in five locales without plugins; `repo-gates.sh forms`; a real CF7 check at 390 px and desktop on light and dark (`.mk-dark` test block) grounds. Never submit.

---

## 11. Home acceptance checklist (stage 1, en, `?sp-static` for shots)
- [ ] **Header**: white, 96 px, wordmark left, **one** menu (About · Species · Visit · Measure · Fitting · Rooms · Prices), outline pill "Book a visit", 1 px `#E5DFD0` hairline.
- [ ] **Hero = product-grid / on-solid-panel / info-bar**: solid white panel 640 px with eyebrow, H1 "Boards, compared in daylight." Schibsted Grotesk **700 4.5rem**, lede, **2×2 board-card grid (P03–P06)** with oak card outlined 2 px `#7A6556`, **Ø32 dark round arrows + 4 dots**; **P01 flush to the right viewport edge** (800×734, r0, touching header foot and info bar); **info bar** on `#ECE7E0` with 4 text cells; fixed `#7A6556` tab "Book a daylight visit" bottom-right with 30 px top radius. Nothing written on the photo.
- [ ] No reveal in the hero; first-screen saturation ≤ 5 % (`check-first-screen.py` passes); no table/form/search/inputs in the first screen.
- [ ] Motion mode: P01 ↔ P02 cross-fade 500 ms; active card steps every 5 s; arrows and dots work by click and keyboard; static / no-JS / reduced motion show P01 + oak.
- [ ] **§2**: title + sub-label on one baseline; 3 narrative paragraphs ≥ 20 words; P18 right; centred outline pill 380×62 with arrow. Home ≥ 250 words (planned ≈ 900).
- [ ] **§3**: `#ECE7E0` band with a **visible arc top (≥ 80 px rise)** and ghost "Oak" cropped by the right edge; 6 tiles 333×266 (P07–P12) with **2 px white outline label boxes 220×94** centred; stagger reveal.
- [ ] **§4**: P13 **from x 346 to the right viewport edge** (1094×437) with outline label + icon; 4-up P14–P17 at 255×128 with centred captions + spec lines.
- [ ] **§5**: species table 8 rows = §0; **full width at 800 and 1280**, supply column nowrap right, not clipped; stacks at 390.
- [ ] **§6**: SVG room plan + 5 ruled rows; figures 45 min · 3 days · 8 % · 7 days · 6 weeks count up.
- [ ] **§7** four audiences; **§8** price list 7 rows = §0, full width, nowrap right, stacks at 390; **§9** 3 dated journal rows; **§10** second arc band with hours/address + Floor Notes panel (email + submit + notice), no reveal.
- [ ] **Footer**: `#2A2522`, white wordmark, link columns, language links (EN · zh-TW · ja · FR · DE, each labelled in its own language in the locale files).
- [ ] **Parallax**: hero 8 % and §4 offset photo 6 %; `check-parallax.mjs` passes desktop + mobile.
- [ ] **Images**: 18 unique on home (17 visible static), no repeats, none with text/letters/numbers/logos; 0 cut-outs; each ≤ 300 KB; one STYLE string.
- [ ] **390 px**: no overflow; no vertical text or absolute labels over text; tab and ghost words hidden; info bar in flow.
- [ ] **Fonts**: theme.json fontFace (Schibsted Grotesk, Manrope, Noto Sans TC / JP subsets); editor = front end; `inc/editor-lang.php` present; no serif/Mincho anywhere.
- [ ] **Radius 0** on photos, tiles, label boxes, panels; pills r31; tab r 30 30 0 0; no shadows; container 1150.
- [ ] `auto-gates.mjs … en … 1 1` gives pass=true; `pattern_source.py` passes.
