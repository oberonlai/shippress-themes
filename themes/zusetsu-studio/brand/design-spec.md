# Zusetsu Studio: design spec (stage 1 spec, binding for implementation)

Slug `zusetsu-studio`. A scientific illustration studio that draws figures for journals, textbooks and museum walls. Type **business** (WooCommerce compatible, not required; the site works fully without it). Row b53-5: archetype **card-mosaic**, hero **product-grid-hero**, nav **centered**, page structure **results-first-case-wall**, palette **vivid cobalt / ink on white**, font direction **serif**, track design-studio. Five languages: en, zh-TW, ja, fr, de.

References (S5-Style, not used by any earlier theme, ref-check passed):
- **Main: Visual Science** https://www.visualscience.com/ (medical animation company). Screens `brand/ref/vs-first.png`, `scroll-vs-900.png`, `scroll-vs-2700.png`, `scroll-vs-3600.png`.
- **Secondary: Medical Artist** https://medical-artist.com/ (medical and scientific illustration studio). Screens `brand/ref/mart-first.png`, `scroll-mart-900.png`.
- Measurements: `brand/reference-tokens.md`, quoted below as **RT(a)…RT(g)**.

**Imagery: photo** (stage-a IMAGERY = photo). The reference's hero image is a 3D render; the row asks for real documentary photography, so the render's role (one striking, specimen-like image that fills the top of the page) is played by documentary photographs of plates in progress, with the physical specimen beside each drawing.

We borrow structure, techniques, colour relationships, measurements and the key-visual concept. We never copy the references' images, copy, icons, logos or a whole page layout.

---

## 0. Fixed brand facts (identical on every page, in every language)

- **Zusetsu Studio**, scientific illustration studio. Founded **2009** by Ilse Varga. Address **Studio 3, 41 Calder Mews, Linnford** (fictional, international-neutral; local address order per language in brand.md). Phone **+00 44 2081 6630** (fictional format). Email `studio@zusetsu.example`.
- Hours: **Mon–Fri 09:00–17:30**. Studio visits (see the specimen drawers) **Thursdays 14:00–17:00 by appointment**. Closed weekends and public holidays.
- Promise line (used wherever the commission CTA sits): **"A first pencil sketch within 5 working days of the brief."**
- Stats (hero stats row, About, Cases; `sp-count`): **1,240** plates drawn · **86** journals and presses · **17** years at the drawing table.
- Named people (**7**, all fictional; no doctorates claimed, no real institutions):
  1. **Ilse Varga** — founder, lead illustrator; botany and shells, graphite and watercolour. *Hero plate H1, case 4.*
  2. **Tomasz Reyes** — illustrator; anatomy and bones, pen and ink. *Case 2.*
  3. **Priya Nandakumar** — illustrator; cells and microscopy, digital colour. *Case 1.*
  4. **Jonah Whitfield** — illustrator; insects, stipple and line. *Case 4 (with Ilse).*
  5. **Sofia Marchetti** — colour and textbook layout; prepares print files. *Case 3.*
  6. **Kwame Asante** — science editor; checks every label against the author's source.
  7. **Léa Fournier** — studio manager; briefs, quotes, licences and invoices.
- Services (4): **Journal figures** · **Textbook plates** · **Covers and posters** · **Museum and field-guide plates**.
- **Fees (6 items, EUR in every language, no currency conversion, no "from")**:
  | Item | Scope | Price |
  |---|---|---|
  | Single-panel journal figure | line art, 1 panel, 2 label rounds | €380 |
  | Multi-panel journal figure | up to 4 panels, colour | €1,150 |
  | Textbook plate | full page, full colour | €720 |
  | Journal or book cover image | 1 image, print + web files | €1,600 |
  | Museum or poster plate | up to A0, print-ready | €2,400 |
  | Extra revision after delivery | per hour | €65 |
  Note line (everywhere fees appear): "Licence for one publication and its later editions included. 30% on commission, the rest on delivery."
- **Commission process (4 parts; written as prose rows, never a step grid or vertical timeline)**: **Brief** (30-minute call with Léa and an illustrator, free) → **Specimen and sketch** (we see the specimen, slide or source images; pencil sketch within 5 working days) → **Author check** (Kwame checks labels; two rounds of corrections included) → **Final files** (journal-size TIFF, EPS or PDF, CMYK and RGB, within the agreed date).
- **Cases (4; fictional clients, no outcome claims)**:
  1. **"Polyp to plate"** — four-panel journal figure of a reef coral polyp in cross-section, for the Halden Marine Lab; Priya; **6 weeks**; graphite then digital colour.
  2. **"Twenty-seven bones"** — 14 textbook plates of the human hand and wrist, for Corran Press; Tomasz; **4 months**; ink and watercolour.
  3. **"The ammonite wall"** — a 2 × 1 m gallery plate of an ammonite and its living relatives, for the Linnford Museum of the Earth; Sofia with Ilse; **10 weeks**.
  4. **"Moths of the night garden"** — 32 species plates for a regional field guide, for Ashgrove Field Guides; Jonah and Ilse; **5 months**; watercolour and stipple.
- Client note (hero quote card): "They redrew the gill arch until every label pointed at the right cell." — **Hanne Ostrowski, managing editor, Halden Marine Lab Bulletin** (fictional).
- A day in the studio (brand.md "day"): 09:00 specimens out of the drawers, light tables on; morning drawing; 13:30 label check with Kwame; afternoon colour and files; 17:00 specimens back, plates pinned on the wall for the next morning.
- No claims of awards, rankings, guaranteed acceptance, real journals, real people, real brands. Year 2009 only.

---

## 1. Signature techniques (three, all obvious at a glance; not to be diluted)

### T1. Flush plate grid → name below → tag chips → cobalt stats panel (Visual Science hero, RT(e)(f); `ref/vs-first.png`)
- **Reference:** the hero image (molecule render) fills the top two thirds of a white page with no frame; below it, left-aligned: eyebrow "Medical Animation Company" (24 px w500), a row of three light grey chips (#EEE, r2, 6 px padding), the tight headline (44 px / 48.4, ls −1.76 px, w500); right of the headline a big light grey quote glyph (#EDEDED ≈160 px) with a 64 px round portrait and a two-line quote; two 46 × 46 black square up/down arrow buttons at bottom right. Further down, claims with figures ("98.3%", "3×").
- **Ours (home hero, §3):** the image area becomes a **flush photo grid of plates in progress** (5 cells, 8 px gaps, r4, `2fr 1fr 1fr` × 2 rows), each cell with a small white **specimen-tag chip** in its bottom-left corner (r2, `#FFFFFF` 92%, Source Sans 3 600 0.75rem ink, 6 px 8 px padding, led by an 8 × 8 `#E4472B` square: "Pl. 01 · Murex shell · graphite"). Below the grid, left: three grey chips, H1 studio name, subtitle; right: quote card; bottom: a **cobalt `#1C45C4` stats panel** (full container width, r4, 116 px) with three counting figures in white.
- **Inner pages:** every inner page head (§4) is a **plate strip**: one row of three flush cells (`2fr 1fr 1fr`, height 300 px at 1440, gap 8, r4, tag chip on the big cell), then below it the three grey chips (page-specific: e.g. Fees → "Per figure · Licence included · EUR") and the H1 left at 4rem. The cobalt stats panel recurs on About, Cases, Process (same 116 px panel, three figures from §0 or page figures).
- **Not to be diluted:** the photos are **flush** (8 px gaps, no white mats, no captions under cells), the grid fills the full 1313 px container width, the name sits **below** the photos (never on them), the stats panel is a solid saturated cobalt block (not a tint, not an outline), chips are flat grey r2 rectangles (not pills).

### T2. Tabbed case stage with an inset ink caption card (Visual Science stage, RT(e)(d); `ref/scroll-vs-900.png`)
- **Reference:** three tab buttons (46 px tall, r4; active white on black, idle `#1C1C1C`, 20 px w500), under them a full-width 16:7 framed image r0 (x 56–1369); at its left, inset 32 px, a dark caption card 380 × 316 (85% black, r4) holding a 28 px title, one meta line "High-end 3D • 90s • 6 weeks", and two full-width black link buttons (48 px, chevron right); two 46 px square prev/next buttons at the image's top-right inset 32 px.
- **Ours (home "Case wall" opening, §3 block 2; Cases page; three service pages):** tabs **Journals / Textbooks / Museum & posters**; stage photo 16:7, 1313 × 574 at 1440, r4 (we keep r4 on all photos for one system); inset **ink card** `rgba(11,16,32,.88)` 380 × 316, r4, 32 px from the stage's top-left: title (Source Serif 4 500 1.75rem / 1.2 white), meta line (Source Sans 3 1.125rem `#C9D2EE`: "Journal figure • 4 panels • 6 weeks"), two full-width **cobalt** buttons 48 px r4 (label left, chevron right, 20 px padding): "See the case" and "Journal figures". Prev/next 46 px ink squares at top-right inset 32 px step through the three tabs.
- **Tab mechanics:** native buttons `role="tab"` + panels; a ≤40-line click-only script `assets/zs-tabs.js` (no scroll listeners) toggles `aria-selected` / `hidden`. No-JS: all three panels render stacked (each complete), tabs become in-page anchor links. Editor: all panels visible.
- **Inner pages:** Cases page (tabs = cases 1–3, case 4 as a row below), Journal figures, Textbook plates, Covers & museum (one stage each with tabs = 2–3 examples from §0 cases), About (stage with tabs "Drawers / Light tables / Proof wall", the studio itself).
- **Not to be diluted:** the photo is wide 16:7 (not 3:2), the caption card is **inside** the photo (overlapping it, dark, 85–90% opacity), two full-width buttons stacked in the card, square arrow buttons on the photo; tabs are solid rectangles r4 with a filled active state.

### T3. Ink band with ruled plus-cards and a faint parallax plate behind (Visual Science claims band RT(f) `ref/scroll-vs-2700.png` + Medical Artist faint-image dark band `ref/scroll-mart-900.png`)
- **Reference:** a black band (#000); left a large white headline (64 px / 70.4, w500, sentence case) with a grey paragraph (22 px / 1.5) and a white button; right a stack of dark `#1C1C1C` cards (100 px tall, r4, 16 px apart), one claim each at 28 px white, a 24 px thin plus at the right. Secondary: dark band `#333` with a faint anatomical image behind the title.
- **Ours (home "Process notes", §3 block 4; Process page; Team page; About):** full-bleed **ink `#0B1020`** band, padding 160 / 160; behind everything a faint full-bleed photo P1 (light table with tracing layers) at opacity 0.16 in `.sp-parallax__layer` (`--sp-par: 10%`). Left 553 px: H2 white Source Serif 4 500 4rem / 1.1, ls −0.02em; paragraph Source Sans 3 1.375rem / 1.5 `#A9B1C7`; white button "How a commission runs". Right from x 737 to 1369: **four `<details>` cards**, background `#1A2236`, r4, min-height 100 px, gap 16, padding 0 32 px, summary Source Serif 4 500 1.75rem white, 24 px plus (2 px stroke, white) at the right that rotates 45° when open (0.3 s ease-out); the open body Source Sans 3 1.125rem / 1.6 `#C9D2EE`.
- Claims (en): "We draw the specimen, not a photo of it." · "Every label is checked against your source." · "Files arrive at the journal's own size." · "The figure's licence is in the quote."
- **Not to be diluted:** the band is near-black ink (not cobalt, not grey), the cards are darker-than-band rectangles stacked at the right with visible plus icons, the left headline is large (≥ 4rem at 1440). Plus-cards are `<details>`, never sp-reveal'd individually (the stack gets one `sp-reveal--up`).

### Supporting (from the references, required, not counted as signatures)
- **Case cards with hook arrow** (Medical Artist RT(e) `ref/scroll-mart-900.png`): 4:3 photo r4, title Source Serif 4 500 1.375rem / 1.3, "Read the case ↪" Source Sans 3 600 1.125rem ink with a 20 px hook arrow (SVG, 2 px). Home wall: 4 across at ≥ 1100 px (each 310 px, gap 24 px); 2 × 2 at 782–1099; mobile horizontal scroll-snap 1.15 visible + 4 dots Ø8 (`#1C45C4` current, `#C9D2EE` others) as anchor links.
- **Square arrow buttons** 46 × 46 ink `#0B1020`, r4, white 2 px chevron (RT(d)).
- **Line icons** 40 px, 2 px ink stroke, above feature titles (RT(f)): shell spiral, leaf vein, slide with cover glass, magnifier, pen nib, ruler. Inline SVG in patterns.
- **Flat CTA** (Medical Artist RT(a) blue CTA r0 → ours r4): cobalt `#1C45C4`, white Source Sans 3 500 1.125rem, height 48, padding 0 24 px, arrow → 18 px at the right. Hover: background `#1638A3` (cobalt −8% L), 0.2 s.
- **Header** (centred nav, row): 88 px white, sticky (`position: sticky; top: 0`, 1 px `#E6E9F2` bottom rule once below the hero is not needed — always on). Left: wordmark "Zusetsu Studio" Source Serif 4 600 1.375rem ink with a 10 × 10 `#E4472B` square before it. Centre: 5 links (Cases · Services · Process · Fees · Studio) Source Sans 3 500 1.0625rem ink, gap 32 px. Right: cobalt flat button "Commission a figure" (48 px). The reference's floating docked pill (RT(g)) is translated to this sticky header only: no scroll-driven change, no scroll listeners. < 1024 px: 64 px, wordmark left, a 46 × 46 ink square menu button (RT square button) right.

---

## 2. Key visual concept

### (1) Reference first screen: concept, story, signature motion
- **Draws:** on a bright white page, a glossy molecule (grey spheres with crimson ribbon strands) enters from the top edge and sweeps down to the right edge, filling the top two thirds; the wordmark and two nav buttons sit on top of it. Under it, bottom-left: eyebrow "Medical Animation Company", three grey chips (PhD-led / Science-first / Technology-driven), a four-line tight headline. Bottom-right: a huge pale quote glyph with a scientist's small portrait inside it, a two-line quote and the name; two black square arrow buttons.
- **Story:** "science made legible by people who are scientists": the specimen itself is the hero, rendered with precision; the people and their credentials sit underneath, quietly, with a peer's endorsement.
- **Signature motion:** the stage steps (square up/down arrows change the featured content); headings and rows appear with a short rise as they enter; after scrolling, the header collapses into a floating docked "menu + Get a quote" pill.

### (2) Our translation (same composition, same motion idea, same image type)
The specimen-first hero becomes **the studio's drawing tables seen from above and close**: five documentary photographs of plates in progress fill the top of the page as one flush grid, each with the real specimen beside the drawing: a murex shell on a stand next to its graphite plate under a daylight lamp (big cell), a pressed fern beside a dip-pen inking, a pinned beetle under a magnifier next to a stylus drawing on a tablet, a bird skull on grey card beside a watercolour plate, a microscope slide on a light box beside a cell sketch. Under the grid, quietly, like the reference: three chips, the studio name and a one-line promise; to the right a client's note with her small portrait inside a pale quote glyph; at the foot, the cobalt stats panel counts up plates, journals and years. The big cell steps between two plates (murex shell → fern frond) with the square arrows and on its own every 7 s, and drifts slowly with the scroll (parallax), the way the reference's render sweeps across the top.

### (3) KV checklist (all implemented on the home first screen at 1440 × 900 and visible)
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Molecule render filling the top two thirds of the page | Flush 5-cell plate grid of drawings in progress, each beside its specimen; big cell 2 rows high | x 56–1369, y 104–544 (grid 1313 × 440, `2fr 1fr 1fr`, gap 8, r4) | big cell: `sp-parallax --sp-par: 6%`; cross-fade H1 ⇄ H6 (1.2 s fade, 7 s hold, CSS keyframes, 16.4 s cycle) | **H1, H6** (big), **H2, H3, H4, H5** (small) |
| 2 | Three grey attribute chips | Three grey chips "Journals", "Textbooks", "Museum walls" + specimen-tag chips on every grid cell | chips x 56, y 568–596; tag chips 12 px from each cell's bottom-left | none | — |
| 3 | Tight large headline under the image | H1 "Zusetsu Studio" Source Serif 4 500 4.5rem / 1.0, ls −0.02em; subtitle "Scientific illustration for journals, textbooks and museum walls — drawn from the specimen." 1.375rem / 1.35 | x 56, H1 y 608–680, subtitle y 692–752, max-width 760 | none (hero has no reveal) | — |
| 4 | Quote glyph + small portrait + 2-line quote + name | Client note card: `#EDEDED` quote glyph 120 px, Q1 64 px round portrait inside its lower right, quote 1.125rem / 1.45 ink 2–3 lines, name + role `#6B7080` | x 800–1300, y 600–752 | none | **Q1** |
| 5 | Square up/down arrow buttons stepping the stage | Two 46 × 46 ink square buttons "previous / next plate" stepping the big cell H1 ⇄ H6 (pauses the auto cycle) | inside the big cell, bottom-right, 16 px inset, stacked vertically with 8 px gap | click state change (opacity 0.4 s) | — |
| 6 | Claims with figures (98.3%, 3×) + black "Get a quote" button in the header | Cobalt stats panel: **1,240** plates drawn · **86** journals and presses · **17** years at the drawing table; white flat button "Commission a figure →" at its right end; cobalt header button | panel x 56–1369, y 784–900 (116 px, r4); header button x 1150–1369, y 20–68 | figures `sp-count` (1.2 s easeOutCubic) on enter; no reveal | — |

All hero images (H1–H6, Q1) are in the image list (§6) and marked **home**.

---

## 3. Home page

### First screen composition (1440 × 900)
**hero_composition: product-grid · hero_text: below-photo · hero_footer: stats-row · hero_fingerprint: product-grid/below-photo/stats-row**

- **product-grid:** the photo area is a grid of separate photo cells (not one full-bleed image): 5 cells in `grid-template-columns: 2fr 1fr 1fr; grid-template-rows: 216px 216px; gap: 8px`, the big cell spanning both rows (648 × 440, ≈ 3:2), four small cells 324 × 216 (3:2). Each cell `object-fit: cover`, r4, a tag chip bottom-left. Grid at y 104 (16 px under the 88 px header), within the 1313 px container (56 px side margins, RT(c)).
- **below-photo:** all hero text sits under the grid on white, never on a photo: chips row (y 568), H1 (y 608), subtitle (y 692) in the left column `max-width: 760px`; quote card in the right column (x 800–1300). Nothing but the tag chips and the two arrow buttons overlaps photos.
- **stats-row:** the hero's foot is the cobalt stats panel (y 784–900): three figures in a row, each figure Source Serif 4 500 2.75rem / 1 white with its label under it Source Sans 3 1rem `#DCE3F8`, columns 1fr 1fr 1fr + auto (button), padding 0 40 px, figures vertically centred; 1 px `rgba(255,255,255,.25)` vertical rules between columns.
- Hero section height: content-driven (≈ 812 px below the header); at 1440 × 900 the stats panel's bottom touches the fold. At wider screens the grid stays 1313 wide (container), cells grow only in height up to 240 px per row.
- **Forbidden:** full-bleed photo with overlaid title; text on photos; table, form, search box; any reveal in the hero; giant centred text.
- **Tablet 782–1099:** grid `2fr 1fr` with 3 cells (big + H2 + H3; H4/H5 hidden), rows 180 px; quote card moves under the subtitle (full width); stats panel stays (figures 2.25rem).
- **Mobile 390:** header 64 px. Grid: big cell full width 3:2 (358 × 239), then H2 and H3 side by side (175 × 117), H4/H5 hidden. Tag chip only on the big cell (inside the image, bottom-left, no text near it); arrow buttons hidden (auto cross-fade continues). Then in normal flow: chips (wrap), H1 2.75rem / 1.05, subtitle 1.125rem / 1.45, stats panel stacked as one column of three rows (figure left, label right, 64 px rows), the white button full width under it; the quote card follows **after** the stats panel (outside the first 844 px is fine). No vertical text, no absolutely positioned label near text.

### Block order (results-first case wall)
| # | Pattern | Purpose | Layout and photos | Copy |
|---|---|---|---|---|
| 1 | `zs-hero` | KV: plates, name, proof figures | §2 / first screen. **H1, H6, H2, H3, H4, H5, Q1** | H1 + subtitle 16 words + quote 18 words |
| 2 | `zs-case-stage` | results first: three finished figures | White, padding 120 / 64. Head row: left H2 "Figures that went to print" (Source Serif 4 500 4rem / 1.1, ls −0.02em), right (x 737) one paragraph Source Sans 3 1.375rem / 1.5 `#6B7080` (55 words). Then **T2** stage: tabs Journals / Textbooks / Museum & posters, stage photos **T1** (journal: coral polyp figure, case 1), **T2** (textbook: hand bones plate, case 2), **T3** (museum: ammonite plate going up on a gallery wall, case 3), inset ink card per tab. | 55 words + 3 × (title, meta) |
| 3 | `zs-case-wall` | the wall: all four cases as cards | White, padding 0 / 120. Four case cards (supporting style): **W1** (coral polyp, finished panels pinned), **W2** (hand bones plates on a light table), **W3** (ammonite fossil beside the gallery proof), **W4** (moth plates with pinned moths). Title + client line `#6B7080` 1rem ("Halden Marine Lab · 6 weeks") + "Read the case ↪". Under the row, right-aligned: text link "All cases →". `sp-stagger` on the row, each card `sp-reveal sp-reveal--up` (≥ 782 px; on mobile the row is a horizontal scroller, so the reveal goes on the row container instead, per sp-scroll §4). | 4 × 12 words |
| 4 | `zs-specimen` | narrative: why we draw from the specimen | White. Two-column split (RT(c)): left 553 px: H2 "We draw the thing itself." 4rem, then **I1** 4:5 photo r4 (Ilse measuring a shell with dividers, the plate beside) width 553; right from x 737: lead paragraph 1.375rem / 1.5 ink (60 words), then three features each with a 40 px line icon (shell spiral, slide, ruler), H3 Source Serif 4 500 1.75rem / 1.2 (RT H3 36/39.6 scaled), body 1.125rem / 1.6 `#6B7080` (45 words each): "Specimen on the desk", "One illustrator, start to finish", "Labels you can defend". Pale `#EEF2FC` 1 px top rule between features. `sp-reveal--up` on the H2 and on each feature (stagger parent on the feature list). | 60 + 3 × 45 words |
| 5 | `zs-process-band` | process notes (T3) | **T3** ink band, full bleed, faint **P1** parallax layer; H2 "Pencil before pixels, every time." + paragraph (50 words) + white button; four plus-cards. | 50 words + 4 claims × 35-word bodies |
| 6 | `zs-services` | what we draw (card mosaic) | White, padding 120 / 120. H2 "Four kinds of plate" left; mosaic grid `2fr 1fr 1fr`, 2 rows, gap 8: big cell spanning 2 rows is a **pale `#EEF2FC` icon cell** (120 px pen-nib line icon, H3 "Drawn to be printed" 2.75rem, 30 words; on the Services page this cell is photo **W2**); four text cells `#EEF2FC` r4, padding 32: line icon 40 px, H3 1.5rem, 25 words, "Journal figures →" etc. (Journal figures · Textbook plates · Covers and posters · Museum and field-guide plates). Cells link to the service pages. `sp-stagger` + `sp-reveal--up` on the four text cells. | 4 × 25 words |
| 7 | `zs-fees` | fees preview | White, container 1313. Left 553: label "FEES" (Source Sans 3 600 0.8125rem, ls 0.12em, cobalt), H2 "Priced per figure." 4rem, note line. Right x 737–1369: **fee table** `table.zs-fees` 6 rows (§0), columns item / scope / price, 1 px `#E6E9F2` rules, price Source Serif 4 500 1.375rem `nowrap` right-aligned. Under: flat cobalt CTA "Commission a figure". No reveal on the table. | 6 rows + note |
| 8 | `zs-people` | who draws | `#EEF2FC` band, padding 120 / 120. Left 7/12: **G1** 3:2 photo r4 (four illustrators around the big light table with a plate pinned, from above at 45°). Right 5/12: label "THE STUDIO", H2 "Seven people, one long table." 2.75rem, paragraph 55 words, then the 7 people as a **two-column text list** (name Source Serif 4 600 1.125rem, focus Source Sans 3 1rem `#6B7080`), each name led by an 8 × 8 `#E4472B` square. Text link "Meet the studio →". No portrait grid. | 55 words + 7 lines |
| 9 | `zs-notes` | from the drawing table (posts) | White, padding 120 / 64. Left 553: H2 "Notes" 4rem; right: Query Loop, 3 latest posts as rows (date Source Sans 3 0.875rem `#6B7080`, title Source Serif 4 500 1.5rem ink, 1-line excerpt), 1 px `#E6E9F2` rules, **no thumbnails on Home** (post images are W1/T1/I1/H1, already used on this page). | Query Loop |
| 10 | `zs-letter` | newsletter subscribe (form contract v1) | `#EEF2FC` panel inside the container, r4, padding 48. Left: H3 "The plate letter" 1.75rem + 1 line "One email a month: a plate in progress and the specimen behind it." Right: `shippress_form_slot` kind newsletter (§7). No reveal. | 20 words |
| 11 | `zs-commission` | the single way to commission | Full-bleed **cobalt `#1C45C4`** band, padding 120 / 120. Left 6/12: H2 white "Commission a figure." 4rem; the 4 process parts as **prose rows** (part name Source Serif 4 600 1.25rem white, 180 px column; text Source Sans 3 1.125rem `#DCE3F8`), 1 px `rgba(255,255,255,.25)` rules; promise line; white flat button (ink label) "Start a brief" → contact; text link "studio@zusetsu.example". Right 5/12: **C1** 4:5 photo r4 (Léa and an author at a table with a specimen box, sketches spread). | 4 rows × 20 words |
| — | footer | access | Ink `#0B1020`, padding 96 / 40: wordmark, address, hours, phone, email; nav columns (Cases, Services, Studio, Notes, Newsletter, Contact); bottom row © and legal in `#A9B1C7`. Link to the Newsletter page (no second form in the footer). |  |

Home image positions: H1, H6, H2, H3, H4, H5, Q1 (hero) · T1, T2, T3 (stage) · W1, W2, W3, W4 (wall) · I1 (specimen) · P1 (process band) · G1 (people) · C1 (commission) = **18 positions, 18 distinct images** (≥ 8). The services mosaic big cell is a pale icon cell and the notes Query Loop has no thumbnails, so nothing repeats.

English home ≥ 250 words with narrative paragraphs in blocks 2, 4, 5, 8 (and 11). CJK home ≥ 500 characters.

### Comparison with the most recent themes
| # | Aida Counsel | Kimeru Academy | Narau Academy | Ondo Partners | **Zusetsu Studio** |
|---|---|---|---|---|---|
| 1 | hero | hero | hero | hero | **flush plate grid, name below, cobalt stats panel** |
| 2 | problem | promise | band | band | **tabbed 16:7 case stage with inset ink card** |
| 3 | argument | sampler | map | intro | **4-card case wall (4:3, hook arrows)** |
| 4 | method | cohorts | modules | services | **specimen split: H2 + 4:5 photo / icon features** |
| 5 | engagements | instructors | chapters | ledger | **ink band, plus-cards, faint parallax plate** |
| 6 | casebook | stories | weeks | weeks | **services card mosaic (photo + 4 pale cells)** |
| 7 | prepcall | demoday | people | notes | **fee table** |
| 8 | letters | faq | notes | commission | **people text list on pale band** |
| 9 | — | book | fees | — | **notes rows** |
| 10 | — | waitlist | close | — | **plate letter (newsletter slot)** |
| 11 | — | — | — | — | **cobalt commission band with prose rows** |
Why not alike: results come **first** (blocks 2–3 are finished work, before any "about"), none of the four opens with a photo grid or a tabbed stage; no band/ledger/week rows; no problem/argument; the only dark band is the ink plus-card band and the only saturated band is the cobalt commission close. Ondo ends with "commission" as a text close; ours is a cobalt band with prose rows and a 4:5 photo, and it follows a newsletter panel, not notes.

---

## 4. Inner pages (12 pages; each continues T1, plus T2 or T3 where noted — T2 on 5 pages, T3 on 4 pages)

Every inner page: **T1 plate-strip head** (three flush cells `2fr 1fr 1fr` 300 px, tag chip on the big cell, three grey chips, H1 4rem left, 1-line lead) → body → close: the cobalt commission strip (cobalt band 160 px, H3 white "Commission a figure." + promise line + white button). No sidebar.

| # | Page (slug) | Head strip (big / small / small) | Body points | Signature extras |
|---|---|---|---|---|
| 1 | Studio / About (`about`) | I1 / H4 / H5 | founded 2009 by Ilse Varga; why we draw from the specimen; the drawers, light tables and proof wall; a day in the studio (§0) as prose rows; stats panel (1,240 / 86 / 17) | **T2** stage tabs "Drawers / Light tables / Proof wall" with P1, G1, H3; cobalt stats panel |
| 2 | Services (`services`) | T1 / H2 / H3 | the 4 services as the home card mosaic (big cell = photo W2), each with scope, typical time, price from §0 | line icons |
| 3 | Journal figures (`journal-figures`) | H5 / T1 / W1 | single and multi-panel figures, label checking, journal file sizes, licence | **T2** stage tabs "Single panel: bird skull" (H3), "Line art: cell sketch" (H4) |
| 4 | Textbook plates (`textbook-plates`) | W2 / H2 / H4 | series planning, consistent style across 14+ plates, print colour, editions | **T2** stage tabs "Hand and wrist (case 2)", "Fern life cycle": T2, H6 |
| 5 | Covers, posters & museum (`museum-plates`) | W3 / H1 / C1 | covers, posters up to A0, gallery plates, field guides | **T2** stage tabs "Ammonite wall (case 3)", "Night garden (case 4)": T3, W4 |
| 6 | Cases (`cases`) | T1 / W3 / W4 | the 4 cases in full: brief, specimen, sketch, check, files; who drew it; time; no outcome claims; stats panel | **T2** stage with 3 tabs = cases 1–3 (W1, T2, T3); case 4 as a text + photo row below (H2); cobalt stats panel |
| 7 | Process (`process`) | H3 / I1 / G1 | the 4 commission parts as prose rows; what to send us (specimen, slides, source papers); label rounds; file formats | **T3** ink band with plus-cards (8 questions), P1 parallax layer; stats panel (5 days / 2 rounds / 4 parts) |
| 8 | Fees (`fees`) | C1 / H2 / H5 | full fee table (§0) full width, payment terms, licence explained, rush work (+30%), cancellations | **T3** ink band with 4 plus-cards about licences |
| 9 | Studio people (`team`) | G1 / H4 / I1 | the 7 people: name, focus, media, one sentence; two-column text list with signal squares | **T3** ink band "How we split a figure" (3 plus-cards), P1 parallax |
| 10 | Notes (posts index `home.html`, `archive.html`, `single.html`, `tag.html`) | index: H6 / H2 / H3 | 4 posts: "Drawing a shell's growth lines" (featured H1) · "Why we still start in pencil" (I1) · "Checking labels with authors" (T1) · "Sizing a figure for a two-column journal" (W1); single: featured image r4 3:2, tag chips | T1 head on index + archive |
| 11 | Newsletter (`newsletter`) | W4 / H3 / H5 | "The plate letter": what arrives (one plate in progress a month, the specimen behind it), how to leave; the newsletter form slot (§7) | T1 chips "Monthly · Free · Leave any time" |
| 12 | Contact & visit (`contact`) | C1 / I1 / G1 | address, hours, Thursday studio visits, phone, email; what to put in a brief (6 bullet lines); contact form slot with mailto fallback (§7) | T1; promise line |
| — | FAQ (`faq`) | P1 / H4 / W2 | 10 `<details>` questions (licences, file formats, specimen loans, rush work, languages, credit lines); styled as **T3** plus-cards on ink | **T3** |
| — | 404 / search | plate strip H2/H3/H4 + flat CTA home | | |

T1 on all pages; T2 on About, Journal figures, Textbook plates, Museum plates, Cases (5); T3 on Process, Fees, Team, FAQ (4). Every image at most once per page (§6 per-page table is authoritative).

---

## 5. Colour, type

### Colour (reference RT(a) relationships; black UI replaced by ink + cobalt with reason)
| Role | Hex | Source token | Use | Share of a page |
|---|---|---|---|---|
| Base | `#FFFFFF` | RT(a) page white | ground, header, cards | ≈ 45% |
| Ink | `#0B1020` | RT(a) black `#000000`, +4% L toward blue (within ±5%) | text, process band, footer, arrow buttons, caption card | ≈ 13–20% |
| Dark card | `#1A2236` | RT(a) dark card `#1C1C1C` on black, same L, blue hue | plus-cards on ink | ≈ 2% |
| **Cobalt (primary)** | `#1C45C4` | design-plan row hex (gunjo, ultramarine), replaces RT(a) black buttons and the secondary's blue CTA `#008ADF` (RT(a) secondary) | buttons, stats panel, commission band, labels, active tab | ≈ 15–30% |
| Cobalt hover | `#1638A3` | cobalt −8% L | button hover | — |
| Pale | `#EEF2FC` | derived from cobalt (replaces RT light grey areas) | services cells, people band, letter panel, rules | ≈ 10% |
| Chip grey | `#EEEEEE` | RT(f) chip fill `#EEE` | hero/inner chips | < 1% |
| Quote glyph | `#EDEDED` | RT(f) quote glyph | hero quote glyph | < 1% |
| Muted text | `#6B7080` | RT(a) grey `#8A8A8A` darkened for 4.5:1 on white (reason: accessibility at 1.125rem) | secondary copy on white | — |
| Muted on ink | `#A9B1C7` / `#C9D2EE` | RT(a) `#F5F5F5`/grey on black, blue hue | band paragraphs, meta | — |
| On cobalt | `#DCE3F8` | derived | labels on cobalt | — |
| Rule | `#E6E9F2` | derived | table rules, header rule | — |
| Signal | `#E4472B` | RT(a) crimson in the render (image accent) | plate marker squares only (tag chips, wordmark, people list) | < 1% |

- Swap reason: the reference UI is monochrome black/white with colour only in its renders; the row requires a vivid cobalt palette, so cobalt takes the black **button / claims / CTA** roles (and the secondary's flat blue CTA), while ink keeps the black **band and text** roles. Proportions follow RT(a): white ≈ 45, dark ≈ 40 → ink + cobalt ≈ 35–45, image accent ≈ 12 → photos + signal.
- **First-screen saturated share (vivid row): cap 55%** (`check-first-screen.py` vivid limit), target **18–30%**: stats panel ≈ 12%, header button ≈ 1%, photos (graded with cobalt-free neutrals, a few warm specimen colours) ≈ 6–12%. No pale beige/cream anywhere.
- Contrast: white on cobalt 7.4:1; `#DCE3F8` on cobalt 5.6:1; white on ink 18:1; `#A9B1C7` on ink 8.6:1; `#6B7080` on white 4.9:1; ink on `#EEF2FC` 17:1.

### Type (font_direction **serif**)
- Latin headings: **Source Serif 4** (variable, weights 400–600 used). Latin body: **Source Sans 3** (variable, 400/500/600). (Reference RT(b): one geometric sans w500 everywhere; the row asks serif headings — we keep the reference's tight tracking and w500 on headings.)
- CJK headings: **Noto Serif TC** / **Noto Serif JP** (Mincho / Ming serif), 500/600, bundled subsets for zh-TW and ja (Hokuto/Hada workaround; the subset script is known broken).
- Stacks (theme.json `fontFamilies`):
  - heading: `"Source Serif 4", "Noto Serif TC", "Noto Serif JP", Georgia, serif`; `:root:lang(ja)` heading: `"Source Serif 4", "Noto Serif JP", Georgia, serif`.
  - body: `"Source Sans 3", system-ui, -apple-system, "Segoe UI", sans-serif`; `:root:lang(zh*)` body: `"Source Sans 3", "PingFang TC", "Microsoft JhengHei", sans-serif` (no bundled zh family, no Japanese family); `:root:lang(ja)` body: `"Source Sans 3", "Hiragino Sans", "Yu Gothic", "Meiryo", sans-serif`.
  - Because style.css has `:lang(` rules: copy `shared/inc/editor-lang.php` to `inc/editor-lang.php`, `require_once` it in functions.php.
- All faces loaded by **theme.json `fontFace`** (woff2 in `assets/fonts/`, each listed in theme-meta.json `fonts[].files` with licence OFL; family names in readme.txt) so the editor iframe and the front end show the same fonts (`check-editor-fonts.mjs` en + zh-TW).
- Sizes (theme.json presets; px at 1440):
  | Preset | Value | Use | Source token |
  |---|---|---|---|
  | x-small | 0.75rem / 1.3, 600 | tag chips | RT(f) chip 13 px |
  | small | 0.875rem / 1.4 | dates, labels (0.8125rem caps ls 0.12em) | — |
  | base | 1.125rem / 1.6 (CJK 1rem / 1.85) | body | RT(b) body 22/1.5 scaled for long copy |
  | medium | 1.375rem / 1.5 | lead paragraphs, subtitle | RT(b) body 22/1.5 (exact) |
  | large | 1.75rem / 1.2, 500 | H3, card titles, plus-card claims | RT(b) H3 36/39.6 scaled, claim cards 28 px |
  | x-large | 2.75rem / 1.1, 500, ls −0.02em | H2 secondary, stats figures | RT(b) tagline 44/48.4 ls −1.76 |
  | xx-large | 4rem / 1.1, 500, ls −0.02em | H2 section heads, inner H1 | RT(b) H2 64/70.4 ls −1.28 |
  | huge | clamp(2.75rem, 5vw, **4.5rem**) / 1.0, 500, ls −0.02em | hero H1 | ≥ 4.25rem rule |
  Buttons Source Sans 3 500 1.125rem (RT 20 px w500). zh-TW / ja headings ≈ 0.75× (H2 3rem, hero H1 3.375rem), ls 0.02em, body line-height 1.85; fr / de `hyphens: auto` on body and H2/H3.

---

## 6. Images (18 total, all used on Home; Grok, one at a time, read every one)

**Imagery: photo.** STYLE (exact string on every prompt):
`documentary photograph, high-key bright daylight from a large north window, clean white studio walls and pale grey desks, scientific illustrators at work, pencil, ink, watercolour or tablet drawings beside the real specimen (shells, leaves, insects, bones, microscope slides), hands and tools in sharp focus, soft natural shadows, neutral modern international studio, diverse people in their 20s to 60s, cool neutral colour grade with small warm specimen tones, no blue cast, no text, no letters, no numbers, no labels on drawings, no logos, no brand marks, no signage, no Japanese elements`

No cutouts. Each webp ≤ 300 KB, ≤ 2000 px; one readme.txt line each (AI-generated, CC0). Drawings must show pictures only (no handwriting, no labels); regenerate any frame with letters, logos, broken hands or faces.

| ID | Subject / composition | Ratio | Used on (page → block) | Home |
|---|---|---|---|---|
| H1 | top-down 45°: a murex shell on a small stand beside a large graphite plate of the same shell, hand with pencil mid-stroke, daylight lamp arm | 3:2 | Home hero big cell; Museum plates head; Notes post 1 | **home** |
| H6 | same desk type: a pressed fern frond beside an ink drawing of it, dip pen in hand | 3:2 | Home hero big cell (cross-fade); Textbook plates stage; Notes index head | **home** |
| H2 | close: a pinned beetle under a round magnifier lamp, stylus drawing on a tablet beside it | 3:2 | Home hero cell; Services head; Textbook plates head; Cases (case 4 row); Fees head; Notes index head; 404 | **home** |
| H3 | a bird skull on grey card beside a watercolour plate, small brush, water jar | 3:2 | Home hero cell; About stage; Services head; Journal figures stage; Process head; Notes index head; Newsletter head; 404 | **home** |
| H4 | microscope on the desk, a slide on a light box, a cell sketch in pencil under the illustrator's hand | 3:2 | Home hero cell; About head; Journal figures stage; Textbook plates head; Team head; FAQ head; 404 | **home** |
| H5 | a leaf skeleton on a light table with tracing paper over it, fine-liner drawing in progress | 3:2 | Home hero cell; About head; Journal figures head; Fees head; Newsletter head | **home** |
| Q1 | portrait, woman in her 50s (editor), seated at a desk with printed proofs, natural light, looking slightly off camera (used as 64 px circle; face centred) | 1:1 | Home hero quote card only | **home** |
| T1 | an author and Priya at a large monitor reviewing a four-panel coral polyp drawing (no letters), a coral fragment in a dish on the desk | 16:7 | Home case stage (Journals); Services head; Journal figures head; Cases head; Notes post 3 | **home** |
| T2 | a series of hand-and-wrist bone plates in ink and watercolour laid out in a row on a long table, a skeleton hand model beside them | 16:7 | Home case stage (Textbooks); Textbook plates stage; Cases stage | **home** |
| T3 | in a bright gallery, two people lifting a large ammonite plate print onto a white wall, the fossil on a plinth in front | 16:7 | Home case stage (Museum); Museum plates stage; Cases stage | **home** |
| W1 | finished coral polyp panels pinned on a cork proof wall, a hand pinning the last one | 4:3 | Home case wall 1; Journal figures head; Cases stage; Notes post 4 | **home** |
| W2 | hand-bone plates on a light table, a ruler and a loupe | 4:3 | Home case wall 2; Services mosaic big cell; Textbook plates head; FAQ head | **home** |
| W3 | an ammonite fossil beside its printed gallery proof, colour swatches | 4:3 | Home case wall 3; Museum plates head; Cases head | **home** |
| W4 | watercolour moth plates with pinned moths in a specimen box beside them | 4:3 | Home case wall 4; Museum plates stage; Cases head; Newsletter head | **home** |
| I1 | Ilse (woman, 50s) measuring a shell with brass dividers, the plate in progress beside, side view | 4:5 | Home specimen split; About head; Process head; Team head; Contact head; Notes post 2 | **home** |
| P1 | top-down: a light table with layered tracing sheets of a fern, pencils, specimen drawers half open at the edge (used faint 16% on ink) | 16:9 | Home process band (parallax layer, 16%); About stage; Process band; Team band; FAQ head | **home** |
| G1 | four illustrators around a long light table with a plate pinned, from above at 45°, mugs, specimen boxes | 3:2 | Home people; About stage; Process head; Team head; Contact head | **home** |
| C1 | Léa and an author at a table with an open specimen box and sketches spread, morning light | 4:5 | Home commission; Museum plates head; Fees head; Contact head | **home** |


### Per-page check (authoritative; no image twice on one page)
- **Home (18 positions, 18 distinct = all 18 images):** H1, H6, H2, H3, H4, H5, Q1 (hero) · T1, T2, T3 (stage) · W1, W2, W3, W4 (wall) · I1 (specimen) · P1 (process band) · G1 (people) · C1 (commission). Services mosaic big cell = pale icon cell; Notes Query Loop without thumbnails.
- About: I1, H4, H5 (head) · P1, G1, H3 (stage).
- Services: T1, H2, H3 (head) · mosaic big cell W2.
- Journal figures: H5, T1, W1 (head) · stage tabs H3 ("Bird skull, single panel"), H4 ("Cell sketch, line art").
- Textbook plates: W2, H2, H4 (head) · stage tabs T2, H6.
- Museum plates: W3, H1, C1 (head) · stage tabs T3, W4.
- Cases: T1, W3, W4 (head) · stage tabs cases 1–3: W1, T2, T3 · case 4 row (insect plates, Jonah and Ilse): H2. Stats panel.
- Process: H3, I1, G1 (head) · P1 (T3 band layer).
- Fees: C1, H2, H5 (head) · T3 band (no layer image).
- Team: G1, H4, I1 (head) · P1 (T3 band layer).
- Notes index: H6, H2, H3 (head); posts: post 1 H1, post 2 I1, post 3 T1, post 4 W1 (cards on the index; single shows only its own).
- Newsletter: W4, H3, H5.
- Contact: C1, I1, G1.
- FAQ: P1, H4, W2.
- 404 / search: H2, H3, H4.

---

## 7. Forms (form contract v1 — `steps/form-contract-v1` exists)

Read `pipeline/assets/forms/README.md`. Copy `shippress-forms.php` unchanged to `inc/`, its CSS / editor JS unchanged to `assets/`, `require_once` in functions.php. Patterns stay literal block markup; the slot is a small PHP island.

- **Contact page (`contact`)** — position: right column (x 737–1369) of the body row "Write to us", under the 6 brief bullet lines on the left. Pattern code: `ob_start()` → existing literal mailto button markup (cobalt flat button, `href="mailto:studio@zusetsu.example?subject=…"`, label `_t('contact_email')`) → `$fallback = ob_get_clean(); echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );`. With CF7 / WPForms present: first published form renders; otherwise the mailto button stays (never a link back to /contact/). Expected fields when a plugin form is configured (documented in readme for site owners, not created by the theme): name, email, institution, figure type (select: journal figure / textbook plate / cover or poster / museum plate), deadline, message (textarea), consent checkbox, submit "Send the brief".
- No other booking/enquiry page exists (commission CTAs link to `contact`).
- **Newsletter page (`newsletter`)** — standalone subscribe page (not the posts list): T1 head, a two-column body (left: what arrives, 80 words; right: slot). **Home block 10 `zs-letter`** — same slot. Footer: link only.
  `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'studio@zusetsu.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )`.
  Order: MailPoet (explicit ID via `shippress_form_id`) → first MC4WP form → CF7 / WPForms only with a dedicated newsletter form ID. No plugin: required email input + submit, native mailto POST, notice visible under the field.
- **Semantic keys** (inc/i18n/en.php first, then the four other dictionaries; extract with `L10N_SEMANTIC=1`):
  zh-TW and ja wordings live in `inc/i18n/zh-TW.php` / `ja.php` (localised, not literal; the run copy of this spec lists them).
  | key | en | fr | de |
  |---|---|---|---|
  | forms_email | Email address | Adresse e-mail | E-Mail-Adresse |
  | forms_subscribe | Subscribe | S'abonner | Abonnieren |
  | forms_mail_notice | Opens your email app. Send the message to ask for the plate letter; you are not subscribed yet. | Votre messagerie va s'ouvrir. Envoyez le message pour demander la lettre ; l'abonnement n'est pas encore fait. | Ihr E-Mail-Programm öffnet sich. Senden Sie die Nachricht, um den Brief anzufordern; Sie sind noch nicht angemeldet. |
  | forms_mail_subject | Plate letter subscription | Abonnement à la lettre des planches | Anmeldung zum Tafelbrief |
  | contact_email | Email the studio | Écrire au studio | Dem Studio schreiben |
- **Tokens** (style.css): `--sp-form-accent: var(--wp--preset--color--cobalt)`, `--sp-form-on-accent: #FFFFFF`, `--sp-form-radius: 4px`, `--sp-form-focus: var(--wp--preset--color--cobalt)` (2 px outline, 2 px offset), `--sp-form-surface: #FFFFFF`, `--sp-form-text: var(--wp--preset--color--ink)`. Inputs 48 px tall, 1 px `#C9D2EE` border, r4, Source Sans 3 1.125rem; label Source Sans 3 600 0.875rem; error text and border `#B3261E` (on white 6.2:1) with a 16 px icon; success text `#1C6B3A` on `#EAF5EE`. **Dark grounds** (any slot on ink or cobalt): `--sp-form-surface: #FFFFFF`, `--sp-form-text: #0B1020` inside fields; labels / notices inherit white; `--sp-form-accent: #FFFFFF`, `--sp-form-on-accent: #0B1020`, focus `#FFFFFF`. On home the slot sits on pale `#EEF2FC` (light tokens). Scoped to plugin classes and `.sp-newsletter-fallback`; no global input/form selectors.
- Forms never carry `sp-reveal`; no form on the home first screen (the letter panel is block 10). Validate with `form-check.py`, five-language `form-runtime-check.php`, `repo-gates.sh forms`; CF7 visual check 390 / desktop, light and dark, without submitting.

---

## 8. Motion and scroll effects

From stage-a candidates (Visual Science appear effects, stage swap, docked header; Medical Artist faint dark-band image). Framer timings are not measurable (RT(g)); we use the sp-scroll defaults.

| Effect | Where | Source and timing | Class / implementation |
|---|---|---|---|
| **1. Parallax (required)** | (a) **home hero big cell** (H1/H6) — `figure.zs-cell--big.sp-parallax` (no clip-path on it; r4 via `overflow: clip` + `border-radius`) > two direct `img`; `--sp-par: 6%` desktop, `5%` ≤ 781 px (kept on mobile). Foreground (tag chip, arrow buttons) are siblings positioned in the figure but not inside the moving `img`. (b) **process band** (home block 5, Process, Team) — the Group `sp-parallax` with `--sp-par: 10%` (mobile 7%) and a `.sp-parallax__layer` div holding P1 at opacity 0.16; headings and cards are outside the layer. | visualscience render sweeping across the top (slow drift translated to scroll); medical-artist faint image behind the dark band | sp-scroll v2 parallax (CSS `animation-timeline: view()`, IO + translate3d fallback). `check-parallax.mjs` ≥ 6 px desktop + mobile; reduced-motion 0. |
| **2. Rise + stagger** | H2 head rows of blocks 2, 4, 6, 9; case wall cards; specimen features; services text cells; inner: case rows, people list columns | visualscience Framer appear (opacity + short upward shift, viewport enter) | `sp-reveal sp-reveal--up` (24 px, 0.8 s, `cubic-bezier(.23,1,.32,1)`); parents `sp-stagger` (0.12 s steps). Not on hero, fee table, plus-cards individually, forms, case-stage tabs, mobile horizontal rows' children. |
| **3. Count-up** | hero stats panel (1,240 / 86 / 17), About and Cases stats panels, Process panel (5 / 2 / 4) | ours (translating the reference's claim figures) 1.2 s easeOutCubic | `sp-count` **only** in the hero (no `sp-reveal`, figures visible immediately at final values without JS); `sp-reveal sp-count` on inner panels |
| Stage swap | T2 tabs / arrows; hero big cell arrows | visualscience tab/arrow state change | `zs-tabs.js` click-only; opacity transition 0.4 s ease-out; hero H1 ⇄ H6 auto cycle CSS keyframes (7 s hold, 1.2 s fade); reduced-motion / `?sp-static`: H1 only, no cycle |
| Plus rotate | T3 `<details>` | visualscience plus icon | CSS `transform: rotate(45deg)` 0.3 s ease-out on `[open]` |
| Hover | flat buttons, case cards (photo `scale(1.03)` inside r4 clip, 0.4 s `cubic-bezier(.23,1,.32,1)`; hook arrow translateX 4 px) | — | CSS; hover transitions set `transition-delay: 0s` |

Copy `pipeline/assets/sp-scroll/` unchanged into `assets/`; JS in head, not deferred; `add_editor_style('assets/sp-scroll.css')`. Three sp effects per page maximum (parallax, rise, count).

---

## 9. Responsive rules (hard)

- 390 px first screen: grid (big + 2 small), chips, H1, subtitle, stats panel all in normal flow; tag chip only inside the big photo; arrow buttons hidden; no vertical text; no absolutely positioned label near text. `auto-gates` text-overlap must pass.
- Header < 1024 px: 64 px, wordmark + 46 px square menu button (core Navigation overlay); no second menu.
- T2 stage < 782 px: tabs become a horizontal scroll row of tab buttons (no reveal on them); photo 3:2; the ink card moves **below** the photo in flow (full width, r4 bottom only), arrows hidden.
- T3 band < 782 px: one column; heading 2.5rem; plus-cards full width; parallax kept at 7%.
- **Fee table** `table.zs-fees`: ≥ 782 px `width: 100%` of its column (and full container width on the Fees page, alignwide 1313), `table-layout: auto`, columns item (auto) / scope (auto) / price (`white-space: nowrap; text-align: right; width: 1%; padding-left: 2rem`); never clipped or overflowing at 800 and 1280 (on Home at 782–1099 the fee block becomes one column so the table is full width). ≤ 781 px: rows `display: grid` stacked (item bold line 1, scope line 2, price right-aligned line 3), `thead` visually hidden. Any other table (Contact hours) stacks the same way.
- Case wall: 4 / 2 × 2 / horizontal scroll-snap (1.15 visible, dots). Services mosaic: ≥ 1100 `2fr 1fr 1fr`; 782–1099 photo on top full width + 2 × 2; < 782 one column.
- No horizontal overflow at 390 / 1280: `html, body { overflow-x: clip }`.

---

## 10. Similarity to the reference (target 80%)

| Dimension | Reference (token) | Zusetsu Studio |
|---|---|---|
| Ground / text | white `#FFFFFF`, text `#000` (RT(a)) | white, ink `#0B1020` (+4% L) |
| Dark band | black `#000`, cards `#1C1C1C` (RT(a)) | ink `#0B1020`, cards `#1A2236` |
| Buttons | black solid, white text, r4, 48 h, 20 px w500 (RT(a)(d)) | cobalt `#1C45C4` solid, white, r4, 48 h, 1.125rem w500 |
| Secondary CTA | flat blue `#008ADF` r0 with arrow (RT(a) secondary) | flat cobalt r4 with arrow |
| Accent | crimson in imagery only (RT(a)) | signal `#E4472B` squares only + specimen colours in photos |
| Proportions | white 45 / black 40 / image 12 (RT(a)) | white 45 / ink + cobalt 40 / photos 12 |
| First screen | white 80 / image 12 / black 8 (RT(a)) | white ≈ 55 / photos ≈ 30 / cobalt + ink ≈ 15; cap 55% saturated (vivid row) |
| Heading type | sans w500, H2 64/70.4 ls −1.28, tagline 44/48.4 ls −1.76, H3 36/39.6 (RT(b)) | Source Serif 4 w500, H2 4rem/1.1 ls −0.02em, x-large 2.75rem/1.1, H3 1.75rem/1.2 |
| Body | 22 px / 1.5 grey (RT(b)) | lead 1.375rem / 1.5 `#6B7080`; body 1.125rem / 1.6 |
| Container | 1313 px, 56 px margins (RT(c)) | 1313 px wide size, 56 px margins |
| Two-column split | heading left 553, content at x 737 (RT(c)) | same (specimen, fees, process band, notes) |
| Band padding | 120–170 px (RT(c)) | 120 (white blocks), 160 (ink band) |
| Radius | r4 buttons/cards/tabs, chips r2 (RT(d)) | same; photos r4 |
| Shadows | none (RT(d)) | none |
| Hero image | render fills top ⅔, unframed (RT(e)) | plate grid fills y 104–544 (≈ 50% of 900), flush 8 px gaps |
| Stage | tabs 46 h, 16:7 image, inset card 380 × 316 85% black, 2 full-width buttons, square arrows (RT(e)(d)) | same metrics; card ink 88%, cobalt buttons |
| Chips | 3 grey `#EEE` r2, 6 px padding, 13 px (RT(f)) | same; plus white tag chips with signal square on photos |
| Quote | `#EDEDED` glyph ≈160 px, 64 px round portrait, 2-line quote (RT(f)) | glyph 120 px `#EDEDED`, 64 px Q1 portrait, 2–3 lines |
| Arrows | 46 × 46 black square (RT(d)(f)) | 46 × 46 ink square |
| Claim cards | dark, 100 h, r4, 24 px plus (RT(f)) | `#1A2236`, ≥ 100 h, r4, 24 px plus, `<details>` |
| Icons | 40 px line, 2 px stroke (RT(f)) | same size/stroke, own drawings |
| Case cards | 260 square-ish 4:3 + title + "Read more ↪" + dots (RT(e) secondary) | 310 wide 4:3 + title + "Read the case ↪"; dots on mobile |
| Motion | Framer appear (rise), stage swap, docked header (RT(g)) | sp-reveal--up 0.8 s `cubic-bezier(.23,1,.32,1)` + stagger, tab swap 0.4 s, sticky header |
| Dark band image | faint image behind dark band (RT(g) secondary) | P1 at 16% with parallax 10% |
Photos and copy are our own; no reference image, text, icon or logo.

---

## 11. Home acceptance checklist

1. First screen 1440 × 900 shows: centred-nav sticky header with cobalt "Commission a figure"; flush 5-cell plate grid (x 56–1369, y 104–544, gaps 8, r4) with tag chips; ink square arrows in the big cell; three grey chips, H1 "Zusetsu Studio" (4.5rem) and subtitle **below** the grid; quote card with Q1 portrait right; cobalt stats panel 1,240 / 86 / 17 at the foot. All 6 KV items visible. Fingerprint product-grid / below-photo / stats-row; no text on photos, no full-bleed hero.
2. 390: big cell + 2 small, chips, H1, subtitle, stacked stats panel in flow; no overlap, no vertical text; auto-gates pass.
3. `check-first-screen.py` saturated ≤ 55% (vivid), aimed 18–30%; no table/form/search on the first screen.
4. T2 stage below the hero: 3 tabs, 16:7 photo, inset ink card with two cobalt full-width buttons, square arrows; tabs work by click; no-JS stacked panels.
5. Case wall of 4 (4:3, hook arrows) right after the stage: results first.
6. T3 ink band with 4 plus-cards and faint P1 moving (parallax).
7. Block order exactly §3 (hero, case stage, case wall, specimen, process band, services, fees, people, notes, letter, commission); differs from the four recent themes per the table.
8. 18 home image positions, 18 distinct images, none repeated; Query Loop without thumbnails; no letters/logos in photos; one STYLE.
9. Fee table: full width of its column at ≥ 782 (one column 782–1099), price column nowrap right, not cut at 800 / 1280; stacked on mobile; numbers identical to §0 on Home, Services, Fees, FAQ and in all five languages.
10. `sp-parallax` on the hero big cell (6% / 5%) and the process band (10% / 7%); `check-parallax.mjs` passes desktop + mobile; rise+stagger and count-up only where §8 says; no reveal in the hero; no reveal on forms or the fee table.
11. Newsletter slot in `zs-letter` (email + submit even without plugins, notice visible); not on the first screen.
12. Fonts: Source Serif 4 / Source Sans 3 / Noto Serif TC / Noto Serif JP via theme.json fontFace, identical in editor and front end; max preset 4.5rem.
13. English home ≥ 250 words, ≥ 3 narrative paragraphs; founded 2009, Linnford, hours, 7 names, 4 cases as §0; no awards or guarantee claims.
