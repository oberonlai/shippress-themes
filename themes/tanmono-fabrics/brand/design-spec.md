# Tanmono Fabrics: design spec (stage 1 spec, binding for implementation)

Row b42-4 · type **store** (WooCommerce shop, product, cart, checkout and account templates styled; plugin not required, the site still works without it) · archetype card-mosaic · hero **product-grid / below-photo / card-row** · nav **split** · page_structure **spec-catalogue** · font_direction **serif** (Cormorant Garamond / EB Garamond + Noto Serif TC / JP) · IMAGERY **photo, film grain** (stage-a.md).
Main reference: **NUNO** (https://www.nuno.com/). No secondary reference. Tokens: `brand/reference-tokens.md` = RT(a)…RT(g) below. Screens: `brand/ref/nuno-first.png`, `scroll-nuno-700.png`, `-1500.png`, `-2400.png`, `-3600.png`, `-4800.png`.

Rule of thumb for the implementer: the site should read as **NUNO's quiet grey textile site turned into a fabric shop that cuts cloth from the bolt**. Keep its three signatures at full strength: the wide photo window with the name and "Scroll down" on the plain ground beneath it, the sharp-cornered 252 px tile mosaic with deliberate holes and dropped tiles, and the dark hover mask with a small glyph in the top-left corner. Everything is grey, white and photo; the only colour is the row's rose-grey #7A6166, used in small amounts. Photos and copy are our own. Nothing comes from NUNO: no images, video, text, brush logo or icons.

---

## 0. Fixed brand facts (identical on every page and in every locale; brand.md is written from this list)

- **Name**: Tanmono Fabrics. The wordmark is "Tanmono Fabrics" set in Cormorant Garamond 400. It stays Latin in every locale. Founded **2008**. The name means a bolt of cloth: a length rolled at the width it was woven. The shop sells from that roll.
- **Place**: 41 Cardew Street, **Ashworth** (fictional, neutral). It is a corner shop with two windows, a long oak cutting table (4.2 m) and about **400 bolts** on the shelves.
- **Hours** (shop and cutting table):
  - Tuesday to Friday: **10:00–18:00**.
  - Thursday: open late to **20:00**, with the **bolt-end table from 16:00**.
  - Saturday: **10:00–17:00**.
  - Sunday and Monday: closed.
  - Online orders are cut and posted within **3 working days**. Swatch cards go out within **2 working days**.
- **How a length is sold** (fixed rules, the same everywhere):
  - **At the table and by email**: a **minimum of 50 cm**, then in **10 cm steps**, measured along the selvedge.
  - **Online shop**: in whole metres (quantity = metres). For half metres, email or come in.
  - Cloth is cut with shears and never torn. Linen is squared by pulling a thread first.
- **Prices (8 items, EUR, per metre unless stated)**. The same table appears on Home §5, Prices, Cloths (spec rows), Cutting Service, Swatches and in every locale:
  | Item | Width | Price |
  |---|---|---|
  | Cotton shirting and twill | 145 cm | €18 / m |
  | Washed linen | 150 cm | €26 / m |
  | Silk crepe de chine | 140 cm | €38 / m |
  | Wool suiting and wool crepe | 148–150 cm | €44 / m |
  | Wool coating (melton) | 150 cm | €62 / m |
  | Bolt-end remnants, under 1 m, as marked | various | from €8 a piece |
  | Swatch card by post, up to 6 cloths | | €4, refunded on your first order |
  | Cut-to-pattern layout: we lay out your pattern and cut it | | €15 per garment |
- **Cloths on the table (7 named cloths, also the 7 WooCommerce sample products + the swatch card = 8 products)**:
  | Cloth | Fibre | Width | Weight | Price | Photo |
  |---|---|---|---|---|---|
  | Ash herringbone wool | 100 % wool | 150 cm | 330 g/m² | €44 / m | P02 |
  | Oatmeal washed linen | 100 % linen | 150 cm | 190 g/m² | €26 / m | P03 |
  | Faded rose wool crepe | 100 % wool | 148 cm | 260 g/m² | €44 / m | P04 |
  | Blue-grey striped shirting | 100 % cotton | 145 cm | 110 g/m² | €18 / m | P05 |
  | Charcoal melton coating | 90 % wool, 10 % polyamide | 150 cm | 560 g/m² | €62 / m | P06 |
  | Pale grey silk crepe de chine | 100 % silk, 16 momme | 140 cm | 70 g/m² | €38 / m | P08 |
  | Navy cotton twill | 100 % cotton | 145 cm | 240 g/m² | €18 / m | P09 |
- **Six departments** (the six mosaic tiles on Home §2, with the same glyphs everywhere):
  1. Wool and coating (glyph: selvedge edge)
  2. Linen (glyph: pulled thread)
  3. Silk (glyph: fold)
  4. Cotton and shirting (glyph: stripe)
  5. Haberdashery (glyph: button)
  6. Bolt ends (glyph: rolled end)
  - All six glyphs are our own 24 × 24 line SVGs, 1.25 px stroke, white on the mask.
- **How a length is cut and sold (5 prose rows; never a step grid or a timeline)**:
  1. **Bring the pattern or the yardage.** Bring the envelope, or tell us the width you need. We will tell you how much to buy, and you will not need extra "just in case".
  2. **The bolt is unrolled on the table.** We look the cloth over for flaws in good light before anything is measured.
  3. **It is measured along the selvedge.** The minimum is 50 cm, then 10 cm steps. The brass rule is set into the table edge.
  4. **It is cut with shears, never torn.** Linen is squared by pulling a thread first.
  5. **It is folded and wrapped in paper.** A slip names the cloth, fibre, width and care, so you can buy the same again.
- **Who we cut for (3, on Home §4 and About)**:
  1. **Home sewists**: a first skirt length, a shirt, curtains for one window.
  2. **Dressmakers and tailors**: coat lengths, linings and canvas, cut the same day.
  3. **Small workrooms**: costume, small upholstery and curtain makers who need one bolt end, not a roll.
- **People (7, fictional, international)**:
  - **Margit Lund**: founder (2008), buyer. She is the cutter in the hero photo.
  - **Kofi Asante**: head cutter, wools and coatings.
  - **Priya Raman**: linens, silks and shirting.
  - **Tomasz Wolny**: haberdashery counter (thread, buttons, interfacing, zips cut to length).
  - **Lucía Ferrer**: pattern advice. She works the table on Saturdays.
  - **Ada Okafor**: online orders and swatch post.
  - **Jonah Weiss**: stockroom and the Thursday bolt-end table.
- **Stories (3 posts; the Journal and Home §7)**. All fictional, customers unnamed:
  1. "**A first coat, 2.6 metres**": Kofi cuts charcoal melton for a first-time coat maker (post, P15).
  2. "**Thursdays at the bolt-end table**": remnants under one metre, and what people make from them (post, P16).
  3. "**Pulling a thread to square linen**": Priya shows why linen is never cut by eye (post, P17).
- **Recipients**:
  - `hello@tanmono-fabrics.example` for general contact and the Cloth Letter.
  - `swatches@tanmono-fabrics.example` for swatch and cutting requests.
- **Newsletter**: "**The Cloth Letter**", once a month: new bolts on the table and the next bolt-end Thursday.
- **Never**: real brands, mills, designers or media; awards; "guaranteed"; ratings; Japanese-only motifs (no kimono, no indigo-dye clichés).

---

## 1. Signature techniques (three, obvious at a glance; do not soften)

### T1: Photo window with the name and "Scroll down" on the plain ground beneath it
Source: NUNO first screen (https://www.nuno.com/, `ref/nuno-first.png`, RT(c), RT(e), RT(f)).
- **Reference**: a full-bleed film still, 1440 × 710 (≈ 79 % of the screen). Nothing sits on it except the thin centred nav. Below, on white, the black brush logo (146 × 40) sits centred with padding 72 / 32. Under it is "Scroll down" in 12 px grey with a thin double chevron. The photo is everything, and the name waits underneath it.
- **Home §1**: the hero (see §3 for geometry). The P01 photo window runs edge to edge from y 0 to 590. Below it, on #FAFAFA, the centred wordmark h1, one italic descriptor and "Scroll down" with a double chevron sit between y 590 and 780. The window ends at 590 rather than 710 so that the plan's card row (T2 in miniature) fits on the first screen.
- **Do not soften**:
  - No text, button, badge or card on the photo, except the white nav row at the top.
  - The photo has a straight bottom edge, radius 0, no frame and no shadow.
  - The wordmark sits centred under the photo and is the h1.
  - "Scroll down" always comes with the double chevron.
- **Inner pages (T1-inner, on 10 pages)**: under the fixed white 90 px header comes a full-bleed photo window, 1440 × 440 (390 × 240 on mobile). Below it, centred on #FAFAFA: the page h1 (Cormorant 300, 4.25rem), a one-line italic descriptor, and "Scroll down" with the chevron. Pages: Cloths, Haberdashery, Cutting Service, Prices, Swatches, About, Visit, Journal, The Cloth Letter, Contact.

### T2: Cut-length mosaic on a 252 px module, with holes and dropped tiles
Source: NUNO tile area (`ref/scroll-nuno-1500.png`, `-2400.png`, `-3600.png`, RT(c), RT(e), RT(g)).
- **Reference**: a 1320 container (x 60–1380). The unit is 252 px. Tiles are 504 square, 252 square or 2:1 (504 × 252), with radius 0 and no border. Spacer cells leave big empty holes. Tiles start 0 / 80 / 100 / 120 px lower than their neighbours. The page looks like a scatter of photos across a pale floor, like lengths laid out on a table.
- **Home §2 "On the table"**: six department tiles in a 5-column grid (columns 252 px, gap 15 px; a 2-column tile is 519 px). Exact placement:
  | Tile | Photo | Span (col / row) | Size | margin-top | Glyph |
  |---|---|---|---|---|---|
  | Wool and coating | P06 | 1–2 / 1–2 | 519 × 519 | 0 | selvedge |
  | Linen | P07 | 3 / 1 | 252 × 252 | **120 px** | pulled thread |
  | Silk | P08 | 4–5 / 1 | 519 × 252 (2:1) | **80 px** | fold |
  | Cotton and shirting | P09 | 4 / 2 | 252 × 252 | **100 px** | stripe |
  | Haberdashery | P11 | 1 / 3 | 252 × 252 | **80 px** | button |
  | Bolt ends | P10 | 2–3 / 3 | 519 × 252 (2:1) | 0 | rolled end |
  | *hole* | none | 3 / 2, 5 / 2, 4–5 / 3 | | | |
  - Grid rows are 252 px with a 15 px gap; the offsets use `margin-top` (never transform, which reveal owns).
  - The block is about 1000 px tall.
  - The section heading sits above the grid, left-aligned at x 60: h2 "On the table" (Cormorant 400, 2.5rem), then 2 sentences (EB Garamond 1.125rem, #676767, max-width 520).
- **Do not soften**:
  - All three holes stay empty, with no text or colour in them.
  - The drops are 80 / 100 / 120 px; they are not "equalised".
  - Tiles have radius 0, no gap fill, no caption bar.
  - The tile edges never align into a neat grid.
- **Inner pages**:
  - **Cloths**: 8 cloth tiles, same module, 2 holes, drops 0 / 80 / 100 / 120.
  - **Journal**: post tiles 519 × 252 and 252 square, drops 0 / 80 / 40.
  - **About**: 3 tiles of the shop.
  - **Shop** (WooCommerce product archive): products on the 252 module with alternating drops of 0 / 60 px; holes allowed only at the row end.

### T3: Category hover mask with a glyph top-left
Source: NUNO tile hover (RT(d), RT(f), RT(g)).
- **Reference**: on hover a translucent dark mask covers the tile. A white title sits on it, with a small category icon (45–74 × 23) at the top-left. Opacity runs .7 s ease after a 200 ms delay.
- **Ours, on every mosaic tile and the hero card thumbnails**:
  - Mask: `rgba(122,97,102,.82)` (#7A6166 at 82 %), covering the full tile.
  - Glyph 24 × 24, white, at top 20 / left 20.
  - Title: Cormorant Garamond 500, 1.5rem, white, bottom-left, inset 20 px.
  - Under the title, one line of EB Garamond .8125rem, white at 85 %: "From €44 / m · cut to order". On cloth tiles it gives the width and price instead: "150 cm · €44 / m".
  - Transition `opacity .7s ease .2s` (RT(g)). The mask also appears on `:focus-visible` (the tile is a single link).
  - Under `(hover: none)` and below 782 px the mask is replaced by a visible caption under the tile. The caption has the glyph in #7A6166, the title in Cormorant 1.25rem, and the line in .8125rem #676767.
- **Do not soften**:
  - The mask is opaque enough to read white text (contrast ≥ 4.5:1).
  - The glyph is always present.
  - No zoom of the photo inside the mask, and no shadow.
- **Inner pages**: Cloths, Journal, About, Shop archive and Haberdashery (department tiles) all use it.

### T4 (support, not counted): header absent on the landing, then a fixed white bar
Source: NUNO `#header_landing` (RT(g)).
- **Home ≥ 1024 px**:
  - The header (`position: fixed; top: 0; height: 90px`) starts transparent, with white nav text over a scrim on P01: `linear-gradient(rgba(13,13,13,.34), rgba(13,13,13,0))`, 0–150 px, inside the hero.
  - The logo slot is hidden.
  - A CSS scroll-driven animation (`animation-timeline: scroll(root)`, `animation-range: 520px 590px`) turns it into a #FFFFFF bar with #0D0D0D text. The logo appears at x 36, the nav sits from x 155, and the utilities sit on the right (RT(c)).
  - Browsers without scroll timelines show the white bar from the start.
  - No scroll listener.
- **Inner pages and every page < 1024 px**: a white 90 px bar (64 px on mobile) from the start, sticky.

---

## 2. Key visual concept

### (1) Reference first screen: concept, story, signature motion
- **What it shows**: a full-width looping film of a silk-screen printing table. It has a black perforated screen bed, a pool of white paste at the squeegee, and worn wood and steel in cool grey.
- **Story**: here is the workshop floor where the cloth is made. The shop shows the work before its name, and the name waits quietly underneath.
- **Motion**:
  - The film loops silently.
  - "Scroll down" waits below.
  - Once you scroll, a fixed white header appears.
  - The tiles fade, scale and rise in one by one (700–800 ms, easeOutCirc).

### (2) Our translation (same idea: the working table first, then the cloths; same image type: real photography, film grain)
- **What it shows**: P01. Margit unrolls a length of ash-grey wool across the worn oak cutting table. Paper pattern weights hold one corner, the brass rule is set in the table edge, and the shelves of bolts behind are out of focus.
- **Story**: the cut is about to be made, so this is the table where your length will be cut. Beneath the photo is the name. Beneath that sits a row of the four cloths on the table this week with their width and price, and then the mosaic of departments.
- **Motion**:
  - The photo drifts slowly with parallax (`sp-parallax`, 8 %). This stands in for the looping film; no autoplay video is used.
  - The chevron bobs.
  - The header turns into the white bar after the photo.
  - Below the fold the tiles zoom in at the reference's 800 ms easeOutCirc.
- **Composition**: the plan's product-grid. The photo window is on top, the text is below the photo, and the card row is at the foot.

### (3) KV checklist (all on the home first screen at 1440 × 900 and visible)
| # | Reference element | Our equivalent | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Full-width film of the printing table | P01 film-grain photo of the cutter unrolling wool across the oak table, weights at one corner, bolts behind; no text on it | y 0–590, x 0–1440, full bleed | `sp-parallax` `--sp-par: 8%` (6 % mobile) | **P01** |
| 2 | Thin nav floating inside the top of the film | Split nav over the photo top: 3 links left, 3 links + cart + language right, EB Garamond 15 px white, gap 30 px, over a soft top scrim | y 0–90 | none on the landing; becomes the fixed white bar after 590 px (T4) | (P01 behind) |
| 3 | Brush logo centred below the film | h1 wordmark "Tanmono Fabrics", Cormorant Garamond 400 **4.5rem**, #0D0D0D, centred | y 630–702 | none (no hero reveal) | none |
| 4 | "Scroll down" with a thin double chevron | Italic descriptor, then "Scroll down" .8125rem #676767 + a 14 × 10 double chevron (1 px strokes) | y 714–774 | chevron bobs 4 px, 2.4 s ease-in-out infinite; off under reduced motion / `sp-no-motion` | none |
| 5 | Sharp tile mosaic on a 252 module | Card row on the same module: 5 cells of 252 × 100, gap 15. Four cloth cards (100 px square photo + name, width, price) + a fifth text cell "All cloths on the table →" | y 790–890, x 60–1380 | none (part of the hero) | **P02, P03, P04, P05** |
| 6 | Hover mask with category glyph | The same T3 mask on each card thumbnail (glyph only, no title at 100 px) and on the whole card on focus | on the cards | opacity .7 s ease .2 s | P02–P05 |

---

## 3. Home page

### First-screen composition (1440 × 900)
**hero_composition: product-grid · hero_text: below-photo · hero_footer: card-row · hero_fingerprint: product-grid/below-photo/card-row**
- **product-grid**: the first screen is one grid, aligned to the 1320 container and the 252 module.
  - The top cell is the photo window (full bleed; the outer grid column spans the viewport).
  - The bottom cells are five product cells on the module.
  - The photo is never a background behind text. Not full-bleed overlay: no title, lede, button or info bar on the photo.
- **below-photo**: all the hero text sits on the #FAFAFA ground under the photo, centred:
  - The h1 wordmark.
  - The descriptor (EB Garamond italic 1.125rem #676767): "An independent fabric and haberdashery shop in Ashworth. Cloth cut from the bolt, by the metre, since 2008."
  - "Scroll down" with the chevron.
  - Padding: 40 px above the h1, 12 px between items, 16 px under the cue (RT(c) logo block 72 / 32, tightened so the card row fits).
- **card-row**: the hero's foot. A row of 5 cells, 252 × 100 each, gap 15, on the #FAFAFA ground; each card surface is #FFFFFF with radius 0, no border and no shadow.
  - Cards 1–4 hold:
    - a 100 × 100 square photo, flush left;
    - the cloth name (Cormorant Garamond 500, 1.125rem, #0D0D0D);
    - the spec line (EB Garamond .8125rem #676767, e.g. "150 cm · 330 g/m²");
    - the price (EB Garamond 500 .875rem #7A6166, e.g. "€44 / m").
    - Text padding is 12 / 14.
  - Each card links to the product (or to the Cloths anchor when WooCommerce is off).
  - Cell 5 is a text cell on #FAFAFA. It reads "All cloths on the table →" in Cormorant italic 1.25rem #0D0D0D, with a 1 px #7A6166 underline, bottom-left.
  - Above the row, at x 60 and y 782, is the label "This week on the table" (.75rem caps, .14em, #676767). It may overlap the card band by 0 px; it sits in the 8 px above it.
- **Vertical map**:
  - Header: 0–90 (over the photo).
  - Photo: 0–590.
  - h1: 630–702.
  - Descriptor: 714–742.
  - Cue: 750–774.
  - Label: 776–788.
  - Cards: 790–890.
- **Mobile 390 × 844**:
  - The header is a white 64 px bar (wordmark 1.375rem left, cart + "Menu" right).
  - Photo 390 × 300 (`object-position: 38% 55%`), parallax 6 %.
  - h1 2.75rem centred (it may wrap to 2 lines).
  - Descriptor .9375rem.
  - Cue.
  - The 4 cards in a 2 × 2 grid (each 50 % − 6 px, thumbnail 64 px), with the fifth cell full width beneath. All in normal flow, with no absolutely positioned labels.

### Block order (hero → on the table → how a length is cut → who we cut for → price per metre → the counter → journal → Cloth Letter)
| § | Block | Purpose | Layout and photos | Copy |
|---|---|---|---|---|
| 1 | **Hero** (T1 + card row, T4 header) | name, scene, this week's cloths | as above. P01 window; P02–P05 cards | h1 + 1 sentence + 4 card lines |
| 2 | **On the table** (T2 + T3) | the six departments | h2 + 2 sentences left at x 60, then the 6-tile mosaic with 3 holes (table in §1 T2). P06, P07, P08, P09, P11, P10 | 40 words + tile titles and lines |
| 3 | **How a length is cut** | how cloth is sold here | (a) full-bleed band P12 (1440 × 600, 2.4:1) with `sp-parallax` 10 %, nothing on it. (b) Directly below, a centred T1-echo caption: "The cutting table, 4.2 m of oak" (.8125rem #676767) + the chevron. (c) Two columns in 1320: left 519 (2 module cols): h2 "How a length is cut" + 2 paragraphs; right 771 (3 cols): the 5 prose rows of §0, each with a Cormorant italic numeral "1."–"5." (1.5rem #7A6166), bold lead-in, a 1-sentence follow-on, and a 1 px #E0E0E0 rule between rows | ≈ 230 words |
| 4 | **Who we cut for** | the 3 kinds of customer | 660 copy column at x 60 (h2 + 3 paragraphs, each led by a Cormorant 500 1.5rem name), right: P13 4:5 (504 × 630) at col 4–5 with **margin-top 120 px** (T2 drop). No team grid | ≈ 190 words |
| 5 | **Price per metre** (spec-catalogue) | the 8 prices | #FFFFFF band, full 1320 table: Item / Width / Price (price column right, nowrap). Below: 2 notes (minimum 50 cm then 10 cm steps; online whole metres). Link "All prices →" | table + 40 words |
| 6 | **The haberdashery counter** | notions + visit | P14 (2:1, 771 × 386) left at cols 1–3, right 519: h2 "At the counter" + 1 paragraph (thread in 120 colours, buttons by the card, interfacing and zips cut to length) + address + hours (as a definition list, not a table) + "Visit →" | ≈ 110 words |
| 7 | **From the journal** | 3 stories | 3 post tiles (T2 + T3): 519 × 252 (P15), 252 × 252 (P16), 519 × 252 (P17); drops 0 / 80 / 40; date + title below each tile (Cormorant 1.375rem). "All journal notes →" | titles + dates |
| 8 | **The Cloth Letter** | newsletter | #EFEAEB band, centred 660 column: h2 "The Cloth Letter" + 1 sentence + newsletter slot (§10). No photo, no reveal | 35 words |
| | Footer | | #202020, 4 columns (address and hours / cloths / shop / journal + legal), wordmark Cormorant 2rem white | |

- **Home images**: P01, P02, P03, P04, P05, P06, P07, P08, P09, P10, P11, P12, P13, P14, P15, P16, P17 = **17 unique positions** (≥ 8); none repeats.
- **Home English words**: about 650 (≥ 250). Narrative paragraphs ≥ 20 words: §3 ×2, §4 ×3, §6 ×1 = 6 (≥ 3).

### Comparison with the most recent themes (must not match)
| Theme | Home order | Why ours differs |
|---|---|---|
| Kumori Layover | header cell → diagonal hero → copy + photo → 4 hairline rows → how a block is booked → slider → parallax band → rates table → 3 story cards → newsletter → close | ours has no diagonal split, slider or close band; the hero is a photo window over a product card row; the body is led by a holed tile mosaic |
| Shako Training | two-tier header → split hero + logo row → intake bar → intro → sticky-media timeline → numbers strip → courses row → parallax band → fees → stories + notices → newsletter → visit | no split hero, no timeline, no number strip, no sticky media; ours puts prices after customers, not after a band |
| Taira Clinic | front hero → problem → symptoms → method → case → notes → news → close | no problem/solution arc; ours is a catalogue (departments → how sold → prices) |
| Hakuji Laboratory | front hero → band → account → upload → cases → fees → team → shade → notices → visit | no team block, no upload flow; mosaic and photo window are new to the queue |
- The structure is new to the last four themes: **mosaic directly after the hero; parallax photo before the process; no closing band; the newsletter is last**.
- T1 to T3 are not in `used-refs.txt` (ref-check passed).

---

## 4. Inner pages (11 pages + Journal posts page + 3 posts + WooCommerce templates)
Every page has the T1-inner head (photo window 1440 × 440 + centred h1 below) and the T4 white header. No two photos repeat on a page.
| Page (slug) | Head photo | Content points | T2 / T3 | Other photos |
|---|---|---|---|---|
| **Cloths** (`cloths`) | P12 | intro (2 paragraphs). Mosaic of the 7 cloths + bolt ends (8 tiles, 2 holes, drops 0/80/100/120) with the T3 mask showing width and price. Then the **spec catalogue**: one row per cloth with Cloth / Fibre / Width / Weight / Care / Price, using the §0 values. Note on how a length is sold | T2 + T3 | P02, P03, P04, P05, P06, P08, P09, P10 |
| **Haberdashery** (`haberdashery`) | P14 | Tomasz's counter. Six department tiles on a 3-up module row, plus haberdashery lines as prose groups: thread (120 colours), buttons (sold by the card or singly), interfacing (cut to length), zips (cut to length, metal and nylon), needles and pins, tapes and bindings | T3 on the tiles | P11 (2:1), P07, P10 |
| **Cutting Service** (`cutting`) | P01 | the 5 prose rows in full. Minimums. Cut-to-pattern layout (€15 per garment). How online orders are cut (3 working days). What the paper slip says | — (T1 head; rows) | P17, P13 |
| **Prices** (`prices`) | P09 | the full 8-row table (§0), notes (minimum, steps, online in whole metres, postage: €6 within the country, free over €120, written once and the same everywhere), swatch refund | — | P10 |
| **Swatches** (`swatches`, enquiry page) | P08 | how a swatch card works (up to 6 cloths, €4, refunded, sent in 2 working days). Contact form slot (§10). Also used for cutting requests | — | P04 |
| **About** (`about`) | P18 | story since 2008 (3 paragraphs), "a day at the table" (Tuesday opening to Thursday bolt ends), the 7 people as prose rows (name in Cormorant 1.5rem, role, 1 sentence; no portrait grid), the 3 kinds of customer | T2 (3 tiles: P12, P15, P16) + T3 | P12, P15, P16 |
| **Visit** (`visit`) | P18 | address, hours (definition list), getting there (tram line 4, Cardew Street stop, 2 minutes; bicycle racks outside), step-free entrance, Thursday bolt-end table | — | P14 |
| **Journal** (posts page, `journal`) | P06 | posts in the T2 mosaic (519 × 252 and 252 square, drops 0/80/40) + T3 masks; the archive / category / tag templates use the same tiles | T2 + T3 | post featured images |
| **The Cloth Letter** (`newsletter`) | P04 | what it brings (new bolts, the next Thursday, one note from the table), once a month, unsubscribe any time; newsletter slot on the dark panel (§10) | — | P03 |
| **Contact** (`contact`) | P11 | address, hours, the two addresses, contact slot (§10) | — | P05 |
| **Shop** (WooCommerce `shop`) | P02 | product archive on the 252 module with T3 masks (title, width, price). Single product: photo in 2 module cols + **spec list** (fibre, width, weight, care, price per metre), quantity labelled "Metres", note "Half metres: email us". Cart, checkout, my account and order confirmation are styled with the same tokens, radius 0 | T2 + T3 | product photos |
| Privacy (`privacy`) | none (plain head, h1 only) | short privacy note | — | — |
- **Posts (3)**: each with a category ("From the table", "Bolt ends", "Techniques") and 2 tags. Single template: a T1-inner head with the featured image as the photo window, then a 660 column.
- theme-meta `pages`: home, about, cloths, haberdashery, cutting, prices, swatches, visit, news → journal, article → post 1, category, tag, newsletter → the Cloth Letter page (standalone, **not** an alias to the posts page), contact, shop, product.
- WooCommerce: `store.plugin = woocommerce`, `required: false`, 8 sample products (§0). Without the plugin, the Cloths page shows the same cloths and orders go by email.
- **Signature coverage on inner pages**:
  - T1: all 10 listed pages.
  - T2: Cloths, Journal, About and Shop (4).
  - T3: Cloths, Haberdashery, Journal, About and Shop (5).
  - T4: everywhere.

---

## 5. Colour and type

### Colour (RT(a) codes used as is; the accent comes from the row)
| Token (theme.json slug) | Hex | Share (page / first screen) | Source |
|---|---|---|---|
| `base` ground | #FAFAFA | ≈ 55 % / ≈ 22 % | RT(a) page ground |
| `surface` white | #FFFFFF | header bar, cards, price band ≈ 12 % / ≈ 6 % | RT(a) header and landing foot #FFFFFF |
| `line` | #E0E0E0 | 1 px rules (table, process rows, inputs) | RT(a) photo lights ~#E0E0E0 |
| `text` | #676767 | body, nav (on white), captions (5.4:1 on #FAFAFA) | RT(a) #676767 |
| `ink` | #0D0D0D | wordmark, h1–h3, card names | RT(a) logo #000000, +5 % lightness |
| `shadow` | #404040 | secondary dark text, footer rules | RT(a) photo shadows #404040 |
| `night` | #202020 | footer, Cloth Letter dark panel | RT(a) photo shadows #202020 |
| `rose` accent | #7A6166 | ≈ 2 % / ≤ 2 %: prices on cards, numerals, link underlines, T3 mask | row hex ("beni-keshi-nezumi", red-grey) |
| `rose-deep` | #654F54 | link hover, focus on light | rose −8 % L |
| `rose-tint` | #EFEAEB | ≈ 4 % (Cloth Letter band only) | rose at 12 % on white |

- **Why there is an accent**: NUNO has none, because all its colour comes from the photos (RT(a)). The plan row asks for the red-grey #7A6166, so it is used only in NUNO's quietest places: prices, numerals, underlines and the hover mask. #7A6166 has HSV S 0.20, so it does not count as saturated.
- **First-screen saturated share: target ≤ 8 %, hard cap 15 %** (`check-first-screen.py`). The photos are muted film grain; P04 (faded rose) is the only warm thumbnail.
- Not beige or cream: the ground is NUNO's neutral #FAFAFA.
- White on the mask (rgba(122,97,102,.82) over photo) ≥ 4.5:1. #7A6166 on #FFFFFF is 5.9:1.

### Type (font_direction **serif**)
Fonts load only through theme.json `fontFamilies` + `fontFace`, so the editor and the front end match:
- woff2 files live in `assets/fonts/`, under the OFL;
- each is listed in theme-meta `fonts[].files` with `licenseFile`;
- the family names appear in readme.txt.

style.css uses `:lang(`, so copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once` it in functions.php.
- `cormorant-garamond`: Cormorant Garamond 300, 400, 500, plus italic 400 (Latin, Latin-ext). Used for the wordmark, h1–h3, card names, tile titles, numerals and the "All cloths →" links. RT(b) has no display type (the logo is an image), so Cormorant plays the logo's role.
- `eb-garamond`: EB Garamond 400, 500, plus italic 400 (Latin, Latin-ext). Used for body, nav, labels, table, buttons and forms. RT(b) uses a gothic UI face; the row asks for serif.
- `noto-serif-tc`: Noto Serif TC 400, 600, as a zh-TW subset of every zh-TW demo string (Hokuto / Hada substitute method; the broken subset script is not used).
- `noto-serif-jp`: Noto Serif JP 400, 600, ja subset, same method.

Stacks:
- Latin display: `"Cormorant Garamond", "EB Garamond", Garamond, "Times New Roman", serif`.
- Latin body: `"EB Garamond", Garamond, "Times New Roman", serif`.
- `:root:lang(zh-TW)`:
  - display `"Cormorant Garamond", "Noto Serif TC", "Songti TC", "PMingLiU", serif`
  - body `"EB Garamond", "Songti TC", "PMingLiU", "MingLiU", serif` (no bundled TC or JP in body, per the repo contract)
- `:root:lang(ja)`:
  - display `"Cormorant Garamond", "Noto Serif JP", "Hiragino Mincho ProN", "Yu Mincho", YuMincho, serif`
  - body `"EB Garamond", "Hiragino Mincho ProN", "Yu Mincho", YuMincho, serif`
- CJK rules:
  - CJK headings use weight 400–600, never 300.
  - Sizes are ×0.75 of the Latin sizes; the hero h1 stays ≥ 3.25rem.
  - Body line-height **1.85**, ls .04em.
  - No caps tracking > .06em on CJK labels.
  - The wordmark stays Latin Cormorant.
- fr / de: `hyphens: auto` on body, h2 and h3 (h1 `manual`).

| Role | Font / weight | Desktop → mobile | Line-height | Tracking | Source |
|---|---|---|---|---|---|
| hero h1 (wordmark) | Cormorant Garamond 400 | **4.5rem (72 px)** → 2.75rem | 1.0 | .01em | row: largest ≥ 4.25rem; RT(f) logo centred |
| inner h1 | Cormorant Garamond 300 | **4.25rem** → 2.5rem | 1.05 | 0 | |
| h2 | Cormorant Garamond 400 | 2.5rem → 1.875rem | 1.2 | 0 | |
| h3 / tile title | Cormorant Garamond 500 | 1.5rem → 1.25rem | 1.3 | 0 | |
| card name | Cormorant Garamond 500 | 1.125rem | 1.25 | 0 | |
| numeral | Cormorant Garamond italic 400 | 1.5rem | 1 | 0 | |
| nav | EB Garamond 400 | **.9375rem (15 px)**, gap **30 px** | 1 | .04em | RT(b) nav thin and spaced, ~30 px between items |
| body | EB Garamond 400 | **1.125rem** → 1.0625rem | **1.7** | 0 | RT(b) lh 1.7 (size raised from 12 px for a serif) |
| descriptor | EB Garamond italic 400 | 1.125rem → .9375rem | 1.5 | 0 | |
| caption / "Scroll down" | EB Garamond 400 | .8125rem | 1.4 | .02em | RT(f) |
| label | EB Garamond 500 caps | .75rem | 1 | .14em | |
| table cell | EB Garamond 400 | 1.0625rem | 1.5 | 0 | |
| price | EB Garamond 500 `tabular-nums` (lining) | 1.0625rem | 1.4 | 0 | |
| button | EB Garamond 500 | 1rem | 1 | .04em | |
theme.json fontSizes:
- `small` .8125rem
- `medium` 1.125rem
- `large` 1.5rem
- `x-large` clamp(1.875rem, 1.3rem + 1.6vw, 2.5rem)
- `xx-large` clamp(2.5rem, 1.2rem + 3.6vw, **4.25rem**)
- `huge` clamp(2.75rem, 1.1rem + 4.4vw, **4.5rem**)

Spacing (RT(c)):
- Container **1320 px** (x 60–1380 at 1440).
- Module **252 px**, gap **15 px**.
- Copy column 660 px.
- Header **90 px** (logo x 36, nav from x 155).
- Section padding **120 px** desktop / 64 px mobile.
- T1 text block padding 40 / 16 on home, **72 / 32** on inner heads (RT(c) exact).
Radius / border / shadow (RT(d)):
- **0 everywhere**: images, cards, buttons, inputs.
- **No shadows.**
- Borders only as 1 px #E0E0E0 rules on tables, process rows and inputs.
Buttons:
- Primary: a solid #0D0D0D rectangle with #FFFFFF text, 48 px high, padding 0 28, hover #404040.
- Links: #0D0D0D with a 1 px #7A6166 underline at 4 px offset, hover #654F54.
Decoration (RT(f)):
- "Scroll down" + double chevron (on T1 heads).
- The 6 line glyphs.
- Language switch "EN / ZH / JA / FR / DE" (each shown in its own script) in the header utilities, with a 1 px **dotted** underline under the current language (RT(f) "Jp / En" dotted underline).
- Nothing else: no dots, no shapes, no rules for decoration.

---

## 6. Photos (18, Grok, one at a time; read every one; redo any with text, logos, labels, readable tags, bad hands or faces)
**IMAGERY = photo** (stage-a). Our own documentary photography with film grain; NUNO's quiet grey, cloth-close framing is kept.

**STYLE** (one string for the whole theme, `IMAGE_STYLE`):
`Documentary film-grain photograph, soft window light from one side, slightly lifted blacks, visible fine grain, muted natural colour: wool grey, oatmeal, faded rose-brown, charcoal, pale stone; worn oak cutting table, paper pattern weights, bolts of cloth rolled on plain shelves; independent fabric shop in a modern European city, calm candid moment, 35mm lens, shallow depth of field, international diverse people in plain workwear without logos, no Japanese elements, no text, no letters, no numbers, no labels, no price tags, no signage, no logos, no cut-outs, photorealistic`

| # | Subject / composition | Ratio / size | Used on (page § block) |
|---|---|---|---|
| P01 ★ | Hero. A woman in her 50s (grey cardigan, sleeves pushed up) unrolls an ash-grey wool length across a worn oak table from a bolt at the left. Paper pattern weights hold the far corner, a brass rule sits along the table edge, and shears lie closed. Shelves of bolts behind are out of focus. Hands and cloth sit in the centre-right; the top 20 % is calm (shelves) for the nav | 16:7, 2000 × 875 | Home §1 hero (parallax); Cutting head |
| P02 ★ | Close: the end of a bolt of ash herringbone wool, rolled edge and selvedge visible, on oak | 1:1, 1000 × 1000 | Home §1 card 1; Cloths tile; Shop head; product |
| P03 ★ | Oatmeal washed linen folded in three on the table, soft creases, window light | 1:1 | Home §1 card 2; Cloths tile; Cloth Letter content; product |
| P04 ★ | Faded rose wool crepe draped over the table edge, the fold catching light | 1:1 | Home §1 card 3; Cloths tile; Swatches content; Cloth Letter head; product |
| P05 ★ | Blue-grey striped cotton shirting, the stripes running diagonally across the frame, close | 1:1 | Home §1 card 4; Cloths tile; Contact content; product |
| P06 ★ | Charcoal melton coating bolts stacked on a low shelf, ends facing the camera, deep grain | 1:1, 1200 × 1200 | Home §2 tile (big); Cloths tile; Journal head; product |
| P07 ★ | Linen lengths hung over a wooden rail by a window, light through the weave | 1:1 | Home §2 tile; Haberdashery content; Swatch card product |
| P08 ★ | Pale grey silk crepe de chine in a soft fold, sheen, very close | 2:1, 1400 × 700 | Home §2 tile (2:1); Cloths tile; Swatches head; product |
| P09 ★ | A stack of folded navy cotton twill and shirting cottons, seen from the side | 1:1 | Home §2 tile; Cloths tile; Prices head; product |
| P10 ★ | Bolt ends: short rolls of mixed cloth tied with plain string in a shallow wooden crate | 2:1, 1400 × 700 | Home §2 tile (2:1); Cloths tile; Haberdashery content; Prices content |
| P11 ★ | Haberdashery: a shallow wooden tray of loose buttons (horn, shell, metal) beside spools of thread, from above | 1:1 | Home §2 tile; Haberdashery content; Contact head |
| P12 ★ | Wide shop interior: the long oak cutting table in the foreground, floor-to-ceiling shelves of bolts, tall window light, one cutter working at the far end | 2.4:1, 2000 × 833 | Home §3 parallax band; Cloths head; About tile |
| P13 ★ | A dressmaker (man, 30s) pins a tissue paper pattern onto wool on a home sewing table, close on hands and pins | 4:5, 1000 × 1250 | Home §4; Cutting content |
| P14 ★ | Haberdashery counter: a wall of shallow drawers and thread spools in graded colours, a staff hand lifting one spool | 2:1, 1600 × 800 | Home §6; Haberdashery head; Visit content |
| P15 ★ | A customer holds a charcoal coating length wrapped in plain paper at the counter, face partly out of frame | 2:1, 1400 × 700 | Home §7 tile; post 1 featured; About tile |
| P16 ★ | Thursday evening: three people browsing the bolt-end table under warm lamps, mixed remnants | 1:1, 1000 × 1000 | Home §7 tile; post 2 featured; About tile |
| P17 ★ | Close on hands pulling a single thread from the cut edge of oatmeal linen, the pulled line visible | 2:1, 1400 × 700 | Home §7 tile; post 3 featured; Cutting content |
| P18 | Shop exterior on a quiet street corner: two tall windows with bolts on shelves inside, plain grey-painted front, no sign lettering, a bicycle against the wall | 16:7, 2000 × 875 | About head; Visit head |
★ = home (17).
- Total **18 unique**; 0 cut-outs.
- Each ≤ 300 KB webp, ≤ 2000 px.
- Inner heads use a 1440 × 440 crop (`object-fit: cover`, focal point per photo).
- Check that no page repeats a photo (Cloths, About and Haberdashery are listed in §4).

---

## 7. Motion and scroll (sp-scroll; 3 effects from the stage-a candidates)
Copy `pipeline/assets/sp-scroll/` unchanged to `assets/`. The JS loads in head, not deferred; the CSS is also added as an editor style. Only `sp-*` classes; no scroll listeners, GSAP, AOS, Lenis or jQuery.
| Effect | sp-* | Where | Reference trigger / time / easing (RT(g)) | Ours |
|---|---|---|---|---|
| Parallax | `sp-parallax` | §7.1 | NUNO hero film loop (continuous, not scroll-linked); stage-a substitute | see 7.1 |
| Tile zoom-in | `sp-reveal sp-reveal--zoom` | home §2 tiles; Cloths, Journal, About and Shop mosaic tiles | NUNO textile tiles: scale .8–.9 → 1 + fade, **800 ms easeOutCirc** `cubic-bezier(.075,.82,.165,1)`, fires when the tile top passes mid-viewport | on the tile `figure`: `--sp-dur: .8s; --sp-ease: cubic-bezier(.075,.82,.165,1)`. sp-scroll's built-in scale (1.06 → 1) is kept, not rewritten |
| Rise + stagger | `sp-reveal sp-reveal--up` in an `sp-stagger` parent | home §3 process rows, §4 paragraphs + P13, §6 text, §7 post tiles; inner prose rows and people rows | NUNO exhibition / project tiles: translateY 80–120 → 0 + fade, **700 ms easeOutCirc** | `--sp-dist: 24px` (cap 30 px); `--sp-dur: .7s; --sp-ease: cubic-bezier(.075,.82,.165,1)`; sp-stagger's built-in .12 s step |

- The T2 drop offsets are `margin-top`, so they never fight the reveal transform.
- The mosaic wrapper gets `overflow-x: clip` so the 1.06 scale never causes horizontal scroll.
- **Not** on:
  - the hero (h1, descriptor, cue and card row);
  - the header;
  - the price table and spec catalogue;
  - forms and the Cloth Letter band;
  - legal text.
  - The reveal count in the first section is 0.
- Not used: sp-count, sp-marquee, wipe, mask, left/right.
- Theme CSS (not sp-*):
  - T3 mask: opacity .7 s ease .2 s.
  - T4 header: CSS scroll-driven animation.
  - Chevron bob: 2.4 s.
  - All of these are off under reduced motion and `html.sp-no-motion`; the editor shows the final states.
- No-JS safe: nothing is hidden outside `html.sp-js` selectors.

### 7.1 Parallax (required)
| Where | Structure | Background layer | Foreground | `--sp-par` desktop / mobile | Reference motion |
|---|---|---|---|---|---|
| **Hero photo window** (primary) | `tf-hero__window sp-parallax` (height 590, `overflow: clip`, no clip-path) > `figure > img` P01 | **P01** | none in the window; the nav is the fixed header (outside), and the h1, cue and card row are siblings below the window | **8 % / 6 %** | NUNO's looping printing-table film: the scene keeps moving while everything else is still |
| **Cutting-table band** (home §3a) | Group alignfull `tf-band sp-parallax` (1440 × 600) > `figure > img` P12 | **P12** | none; the caption is below the band, outside the moving layer | **10 % / 6 %** | same quiet drift |
| Inner T1 heads | `tf-pagehead__window sp-parallax` (1440 × 440) > `figure > img` | each head photo (§4) | none; the h1 sits below the window | 8 % / 6 % | same |
- Parallax is kept on mobile.
- Reduced motion, `?sp-static` and the editor: no movement.
- Acceptance: `check-parallax.mjs` desktop + mobile:
  - parallax Δ ≥ 6 px, and 0 under reduced motion;
  - ≥ 3 reveals hidden before entry, final after;
  - nothing transparent at the bottom.

---

## 8. Responsive rules (hard)
- **390 px first screen**:
  - No vertical text, no absolutely positioned labels over text, and no text over the photo.
  - White 64 px header.
  - The cards form a 2 × 2 grid in flow.
  - No horizontal overflow.
- **Price tables and the spec catalogue at ≥ 782 px**:
  - Full container width: `width: 100%`, `table-layout: fixed`, 1320 px on home; 1060 px max on Prices and Cloths.
  - Price column: `white-space: nowrap; text-align: right; width: 11rem`. It is never clipped (check at 800 and 1280).
  - `figure.wp-block-table { overflow: visible }` at ≥ 782.
- **< 782 px, every table stacks**:
  - Each row becomes a block with a 1 px #E0E0E0 bottom rule and padding 14px 0.
  - The item is on line 1. Width and price are on line 2, the price right-aligned and nowrap.
  - Visible `<span class="tf-cell-label">` labels sit in the markup; no CSS `content:`.
- **Mosaic (T2)**:
  - 782–1099 px: 4 columns of `calc((100% - 45px) / 4)`; drops halved (40 / 50 / 60); 1 hole kept.
  - < 782 px: 2 columns (gap 12), 2:1 tiles span both columns, drops 0 / 24 px alternating, no holes.
  - T3 captions show below tiles (also under `hover: none`).
- **Two-column blocks**:
  - §3c, §4 and §6 stack below 900 px, image first (P13 loses its 120 px drop).
  - The process rows go full width.
- **Hero card row**:
  - 2 × 2 below 782 px.
  - 782–1099 px: 4 cards in one row, with the 5th cell wrapping to a full-width link row.
- **Header**: < 1024 px, the split nav moves into the "Menu" panel (the same single navigation block, overlay). The language switch and cart stay visible.
- One top menu only.

---

## 9. Similarity to the reference (target ≈ 80 %; numbers from reference-tokens.md)
| Dimension | Reference value (token) | Tanmono Fabrics value |
|---|---|---|
| Page ground / bar | #FAFAFA, #FFFFFF (RT(a)) | #FAFAFA ground, #FFFFFF header and cards |
| Text | #676767 12 px (RT(a), RT(b)) | #676767 at 18 px body |
| Logo / ink | #000000 (RT(a)) | #0D0D0D (+5 % L) |
| Photo shadows | #202020 / #404040 (RT(a)) | #202020 footer and dark panel; #404040 secondary |
| Accent | none (RT(a)) | #7A6166 ≤ 2 % (row palette, NUNO's quiet roles only) |
| First-screen saturation | 0 % (RT(a)) | ≤ 8 % target, cap 15 % |
| Hero photo window | full bleed, 1440 × 710, ≈ 79 % (RT(c), RT(e)) | full bleed, 1440 × 590, ≈ 66 % (plan card row must fit) |
| Name under the photo | brush logo 146 × 40 centred, padding 72 / 32 (RT(c), RT(f)) | Cormorant wordmark h1 4.5rem centred, padding 40 / 16 (home), 72 / 32 (inner) |
| Scroll cue | "Scroll down" 12 px + thin double chevron (RT(f)) | "Scroll down" 13 px + 1 px double chevron |
| Nav | thin, ~30 px apart, inside the photo top (RT(b), RT(c)) | 15 px EB Garamond, 30 px gap, inside the photo top, split |
| Header after landing | fixed white 90 px; logo x 36, nav x 155 (RT(c), RT(g)) | fixed white 90 px; logo x 36, nav x 155 (CSS scroll-driven) |
| Container / module | 1320 (x 60–1320), unit 252; tiles 504 / 252 / 504 × 252 (RT(c)) | 1320, unit 252 + gap 15; tiles 519 / 252 / 519 × 252 |
| Holes and drops | spacer cells; drops 0 / 80 / 100 / 120 (RT(e)) | 3 holes; drops 0 / 80 / 100 / 120 |
| Radius / border / shadow | 0 / none / none (RT(d)) | 0 / 1 px #E0E0E0 on tables only / none |
| Hover mask | dark translucent, white title, icon top-left, .7 s ease .2 s delay (RT(d), RT(g)) | #7A6166 82 %, white Cormorant title, glyph 24 px top-left, .7 s ease .2 s |
| Tile motion | scale .8–.9 → 1, 800 ms easeOutCirc; rise 80–120 px, 700 ms easeOutCirc (RT(g)) | sp zoom 1.06 → 1, 800 ms easeOutCirc; rise 24 px, 700 ms easeOutCirc + .12 s stagger |
| Hero motion | looping film (RT(g)) | parallax 8 % on the still (6 % mobile) |
| Type | gothic sans 12 px, lh 1.7 (RT(b)) | serif (row): EB Garamond 18 px, lh 1.7; Cormorant display |
| Language switch | "Jp / En" with dotted underline under the current one (RT(f)) | five languages, dotted underline under the current one |
| Imagery | photos only, grey, cloth close-ups and interiors (RT(e)) | photos only, film grain, cloth close-ups and shop interiors |

---

## 10. Forms (form contract v1: `steps/form-contract-v1` exists)
Read `pipeline/assets/forms/README.md`.
- Copy `shippress-forms.php` unchanged to `inc/`, and the CSS + editor JS unchanged to `assets/`; `require` it in functions.php.
- Patterns stay literal block markup with a small PHP island for `shippress_form_slot`.
- **No form on the home first screen.** **No `sp-reveal` on any form or its wrapper.**

- **Swatches (`swatches`, the enquiry page; also cutting requests)**:
  - Section "Ask for a swatch card": a 660 px column on #FFFFFF, containing `shippress_form_slot( kind: contact, fallback: … )`.
  - Fallback: a buffered literal mailto button "**Email for swatches**" (`wp-element-button`, `mailto:swatches@tanmono-fabrics.example?subject=<forms_swatch_subject>`).
  - Under it, the sentence: "This opens your email app. Name up to six cloths and the postal address." It never links to /swatches/ or /contact/.
  - Recommended CF7 fields (readme only; the theme does not create them), all with visible labels:
    - name*
    - email*
    - postal address* (textarea)
    - cloths wanted (textarea, up to 6)*
    - request type (select: swatch card / cut length / cut-to-pattern)*
    - length in metres (number, step 0.1, min 0.5)
    - notes (textarea)
    - consent checkbox* ("Tanmono Fabrics may contact me about this request")
    - submit "Send request"
- **Contact (`contact`)**:
  - The same slot, kind contact.
  - Fallback button "**Email the shop**" → `mailto:hello@tanmono-fabrics.example?subject=<forms_contact_subject>`.
  - Fields: name*, email*, subject, message*, consent*.
- **The Cloth Letter (`newsletter`)**:
  - A standalone page. The form panel sits on **night** #202020 (radius 0, padding 64, text #FFFFFF).
  - Slot: `shippress_form_slot( kind: newsletter, email: hello@tanmono-fabrics.example, label: forms_email, submit: forms_subscribe, notice: forms_mail_notice, subject: forms_mail_subject )`.
  - Fields: email* (required `type=email`), submit, and the notice.
- **Home §8**: the same newsletter slot on the **rose-tint** #EFEAEB band (light). Footer: link only ("The Cloth Letter →").
- Plugin order (shared helper):
  - Newsletter: MailPoet → MC4WP. CF7 / WPForms only with an explicit dedicated newsletter id.
  - Contact: CF7 → WPForms.
  - Without plugins: the required email field + submit (native mailto POST) + the visible notice. Never claim success.
- **Tokens** (style.css → theme.json presets):
  - **Light** (#FAFAFA / #FFFFFF / #EFEAEB):
    - `--sp-form-accent: var(--wp--preset--color--ink)` #0D0D0D; `--sp-form-on-accent: var(--wp--preset--color--surface)` #FFFFFF.
    - `--sp-form-radius: 0` (RT(d)).
    - `--sp-form-focus: var(--wp--preset--color--rose)` #7A6166 (2 px outline, offset 2 px).
    - `--sp-form-surface: #FFFFFF`; `--sp-form-text: #0D0D0D`.
    - Inputs: 1 px #E0E0E0 border (hover #676767), 48 px high, EB Garamond 400 1.0625rem.
    - Labels: EB Garamond 500 .8125rem #676767.
    - Submit: solid #0D0D0D, EB Garamond 500 1rem, 48 px, hover #404040.
    - Error: text + border #A33A3A, message below the field. Success: panel #EAF1EC with text #2F5A3C.
  - **Dark** (`.tf-dark`: Cloth Letter panel, footer):
    - surface #2B2B2B; text #FFFFFF.
    - accent #FFFFFF; on-accent #202020.
    - focus #D9C5C9 (rose light, 2 px).
    - borders rgba(255,255,255,.4); labels #CFCFCF.
    - error #F0B2AE; success #B9DCC2.
  - States styled: input, textarea, select, checkbox/radio (`accent-color`), label, submit, focus-visible, disabled, error, success.
  - Scoped to the CF7, WPForms, MailPoet and MC4WP classes (+ Jetpack / `.wp-block-form`) and `.sp-newsletter-fallback`. No global input selectors.
- **i18n semantic keys** in `inc/i18n/en.php` (extract with `L10N_SEMANTIC=1`; five locales en / zh-TW / ja / fr / de, written as local rewrites):
  | Key | English text |
  |---|---|
  | `forms_email` | "Email address" |
  | `forms_subscribe` | "Send me the Cloth Letter" |
  | `forms_mail_notice` | "This opens your email app. Send the message to subscribe; you are not subscribed yet." |
  | `forms_mail_subject` | "Subscribe to the Cloth Letter" |
  | `forms_contact_subject` | "Question for the shop" |
  | `forms_swatch_subject` | "Swatch or cutting request" |
  | `contact_email` | "Email the shop" |
  | `swatch_email` | "Email for swatches" |
  | `forms_contact_note` | (contact fallback sentence) |
  | `forms_swatch_note` | (swatch fallback sentence) |
  - Verify the rendered label, button, notice and subject in all five locales.
- Validation:
  - `form-runtime-check.php` in five locales without plugins, and `repo-gates.sh forms`.
  - A real CF7 check at 390 px + desktop on light (Swatches, Contact, home §8) and dark (Cloth Letter) grounds. Never submit.

---

## 11. Home acceptance checklist (stage 1, en, `?sp-static` for shots)
- [ ] **Header**:
  - Transparent on the landing, with white split nav (3 + 3, 15 px, 30 px gap) over P01's top scrim.
  - The logo is hidden there.
  - It becomes a fixed white 90 px bar (logo x 36, nav x 155) after 590 px in motion mode.
  - Exactly one menu; the language switch has a dotted underline on the current language.
- [ ] **Hero window**:
  - P01 full bleed, y 0–590, radius 0, no text on it.
  - `sp-parallax` 8 % (6 % mobile).
  - Not full-bleed overlay.
- [ ] **Below the photo**:
  - h1 "Tanmono Fabrics" Cormorant 400 4.5rem centred at ≈ y 630.
  - Italic descriptor.
  - "Scroll down" + double chevron.
  - All on #FAFAFA.
- [ ] **Card row**:
  - 5 cells of 252 × 100 on the 1320 container, fully visible within 900 px.
  - 4 cloth cards (P02–P05) with name, spec and #7A6166 price matching §0.
  - Cell 5 "All cloths on the table →".
  - T3 mask + glyph on hover and focus.
- [ ] **First screen**: saturation ≤ 8 % (`check-first-screen.py --max 15` passes); no table, form or search; no reveal in the hero.
- [ ] **§2 mosaic**:
  - 6 tiles exactly as in the T2 table (spans, drops 0 / 80 / 100 / 120, 3 empty holes), radius 0.
  - T3 mask with glyph on each.
  - zoom reveal 800 ms easeOutCirc.
- [ ] **§3**:
  - P12 full-bleed band with parallax 10 % and the caption below it.
  - 2 paragraphs + 5 prose rows with rose italic numerals.
  - Not a step grid or timeline.
- [ ] **§4**: 3 customer paragraphs + P13 4:5 dropped 120 px. No team grid.
- [ ] **§5**:
  - Price table full width at 800 and 1280.
  - Price column nowrap, right-aligned, not clipped; stacks at 390.
  - The 8 prices exactly as §0.
- [ ] **§6**: P14 2:1 + counter text + address + hours (as §0).
- [ ] **§7**: 3 post tiles P15 / P16 / P17 with drops 0 / 80 / 40, T3 masks, dates + titles.
- [ ] **§8**: newsletter slot (email + submit + notice) on #EFEAEB, no reveal.
- [ ] **Footer**: #202020.
- [ ] **Images**: 17 home images (≥ 8), no repeats on the page, none with text, logos or tags; 0 cut-outs; all in the one STYLE.
- [ ] **Copy**: ≥ 250 English words (≈ 650), ≥ 3 narrative paragraphs of ≥ 20 words. Prices, hours and the address match §0.
- [ ] **390 px**: no overflow; no vertical or absolute labels over text; cards 2 × 2 in flow; mosaic 2 columns with captions.
- [ ] **Fonts**: theme.json fontFace (Cormorant Garamond, EB Garamond, Noto Serif TC / JP subsets); editor = front end; `inc/editor-lang.php` present.
- [ ] **Reveal**: none in the hero or on the table or forms; reduced motion and no-JS show everything; `check-parallax.mjs` passes.
- [ ] `auto-gates.mjs … en … 1 1` gives pass=true.
