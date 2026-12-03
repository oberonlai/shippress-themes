# Iroha Identity — design spec (stage 1, b46-5)

A brand identity studio that names companies and draws their marks — and draws the mark **last**. Type `business` (track: design-studio; WooCommerce compatible, not required). Five languages: en, zh-TW, ja, fr, de.
Reference: https://and-dsgn.com/ (main) · Secondary: https://3create.jp/
Tokens source: `brand/reference-tokens.md`, cited below as T(a)…T(g). Screens: `brand/ref/*.png`.
Imagery: **photo** (stage-a IMAGERY = photo). The reference shows finished identity work as flat photographs on white; we generate our own high-key studio photographs with one STYLE string (section 10). Client marks are our own invented SVG marks, never text inside photos. No illustration.
Archetype: asymmetric-masonry · hero: product-grid-hero · nav: top-bar · page_structure: results-first-case-wall · palette: dull slate (row "dun-qing") #4E5964 (quiet) · font_direction: **serif**.

The whole look in one sentence: **a white studio table seen through a tilted window where two lanes of printed boards drift in opposite directions, a hairline row of client marks under it, lowercase serif client names with two tiny colour dots, and a slate band where a giant ghost word "name · system · mark" runs behind lines that light up one by one.** Radius 0 everywhere, no shadows, works shown flat at native ratios.

---

## 1. Signature techniques (borrowed visibly, not diluted)

### T1 — Counter-drifting board lanes in a tilted field (and-dsgn.com, `ref/and-first.png`)
- **Reference**: the whole first screen is a white field of finished work (posters, flyers, logo boards, mockups, mixed ratios 0.7 / 1.0 / 1.6), the field rotated about −20°, rows drifting in opposite directions in a 40s linear loop; items sit at ~60% of their cell with 48–128px white gaps (`clamp(3rem, 2.08×grid, 8rem)`), flat, no frame, no shadow. T(e), T(g).
- **Ours** (home block 1, the hero window): `figure.iroha-field` — a rectangular window, full container-bleed (edge to edge of the viewport), height `clamp(380px, 52svh, 480px)` (468px at 1440×900), background cool paper #F3F4F5 (the table), `overflow: clip`, radius 0. Inside, `div.iroha-field__tilt` positioned `inset: -30% -20%`, `transform: rotate(-12deg)` (stage-a T1: −12°, gentler than ref −20° so boards stay readable in a 468px window), flex column, gap 40px, centred vertically. It holds **two lanes**:
  - Lane A (`.iroha-lane.iroha-lane--a.sp-marquee`) drifts **left**; Lane B (`.iroha-lane.iroha-lane--b.sp-marquee`) drifts **right** (`.iroha-lane--b.sp-marquee > * { animation-direction: reverse; }`). Both `animation-duration: 40s` (T(g); CSS variable override only, sp-scroll JS untouched). Lane height 200px desktop, 120px mobile.
  - Each lane = one inner group (flex row, `gap: 48px` = T(e) minimum gap, `align-items: center`, `padding-inline-end: 48px`) + an identical `aria-hidden="true"` duplicate group (sp-marquee contract).
  - Lane items (8 distinct, 4 per lane), mixed ratios, flat, radius 0, no shadow:
    - Lane A: img-01 (pencil wordmark sketch, 3:2, 300×200) · board "lowtide" (A-series 0.707 portrait, 141×200) · img-02 (colour chip fan, 1:1, 200×200) · board "okra press" (4:5, 160×200).
    - Lane B: board "marrow & kiln" (1:1, 200×200) · img-03 (stacked blank boards and cards, 4:5, 160×200) · board "norrow" (3:2, 300×200) · board "ottoline" (A 0.707, 141×200).
  - A **drawn board** = `div.iroha-board` paper #FFFFFF, 1px solid #E3E6E8 edge (T(e) ours), the invented client mark centred as an inline-SVG / `<img src="assets/marks/<client>.svg" alt="">` at 46% of the board width, and at its foot a 12px colour-chip strip split 50/50 in that client's pair (section 6). The mark is an SVG (not a text node) so the moving field never contains text that could trip the mobile overlap gate.
- **Must not dilute**: the field is tilted (−12°, never 0°), the two lanes move in **opposite** directions, ratios stay mixed (portrait, square, landscape in each lane), the boards bleed off both viewport edges, flat white-on-paper contrast with 1px edges (no cards, no shadows, no rounded corners, no grey overlay). It is a framed window above the text — not a full-bleed background behind a headline.
- **Static / reduced motion / `?sp-static`**: lanes do not move; the theme CSS must keep each lane a non-wrapping flex row (`.iroha-lane { display:flex; flex-wrap:nowrap; }`) and hide the duplicate: `html.sp-no-motion .sp-marquee > [aria-hidden="true"], @media (prefers-reduced-motion: reduce) { .sp-marquee > [aria-hidden="true"] } { display:none }` (write as two rules). The static frame must look composed: lane A starts with img-01 at the left edge, lane B starts with the "marrow & kiln" board offset 120px (`margin-inline-start:120px` on lane B's first item).
- **Inner continuation (≥4)**: Work index header (a single tilted lane of all 8 items, 140px tall, drifting left), each of the 4 case pages (a single lane of that client's boards + its photos, drifting left, under the case head), Services page header (single lane of the 3 hero photos + 3 boards, drifting right), 404 page (static single lane). Same −12° tilt, same 1px edges, same chip strips.

### T2 — Ghost-word ticker band with lines that light up (and-dsgn.com, `ref/scroll-and-900.png`, `ref/scroll-and-3600.png`, `ref/scroll-and-5400.png`)
- **Reference**: a black band where a giant lowercase word "& brand" (~260px tall, #1A1A1A on #000, ~7–10% lift) runs as a 32–44s ticker; the small "and" wordmark is pinned at the left edge and a katakana mark at the right edge, both at ~1.2rem lift above the ticker centre line; centred white description lines (24px / 52.8px, weight 600) light up one at a time on scroll. Opacity climbs from 0.05–0.1 to 1. T(f), T(g).
- **Ours** (home block 4, "the mark comes last"): full-bleed band, background slate #4E5964, padding 200px 0 (T(c) 240px reduced to our section rhythm), min-height 820px.
  - Ghost ticker `div.iroha-ghost.sp-marquee` absolutely centred vertically in the band (it is decoration, `aria-hidden="true"`, `pointer-events:none`, z-index 0): text "name · system · mark ·" (lowercase, written in the block markup in English in every language — it is the studio's motto word set; localised versions keep the Latin words), Newsreader italic 300, `font-size: clamp(8rem, 18vw, 16.25rem)` (260px at 1440 = T(f)), line-height 1, colour #5C6873 (≈7% lift over #4E5964, same relation as ref #1A1A1A/#000), `white-space: nowrap`, 44s linear (T(g) upper value). Wrapped in `.sp-reveal.sp-reveal--up` with `--sp-dist: 12px; --sp-dur: 1.6s` so it brightens in when the band enters (stand-in for the scroll-linked 0.05→1 opacity).
  - Pinned marks at the ghost's centre line (z-index 1): left — the studio wordmark "iroha" Newsreader italic 400, 2.5rem, #FFFFFF, flush to the viewport left edge (padding-left 0, like ref "and"); right — the studio's drawn mark (inline SVG, 56×56, white stroke 2px: a circle with one pencil stroke through it), flush right. Both sit `translateY(-1.2rem)` above the ticker centre line (T(f) 1.2rem lift). On ≤781px they move into normal flow above the lines (no absolute positioning on mobile).
  - Foreground (z-index 2, `max-width: 760px`, centred): an H2 "The mark comes last." Newsreader 300 2.875rem white, then a `.sp-stagger` group of **5 statement lines**, each its own paragraph with `sp-reveal sp-reveal--up`, Newsreader 400 1.5rem / 2.2 (24px / 52.8px = T(b) description lines), #FFFFFF, centred:
    1. "We start with the words people already use."
    2. "Then a name, tested out loud and on paper."
    3. "Then colour, type and a grid that can carry it."
    4. "Only then do we draw the mark."
    5. "Drawn last, it has something to say."
  - Under the lines: two 11px dots (#FFFFFF and #8C969F) bouncing (T3 dots) and a square chip on slate "how we work" → /process/ (white fill, ink text).
- **Must not dilute**: the ghost word is **giant** (≥16rem at 1440, cropped by both edges), it **moves**, it stays a near-tone of the band (not white at 20% opacity, not a different hue), the band is solid slate full-bleed (not a light grey), lines are centred and short.
- **Inner continuation (≥4)**: About header (ghost "since 2015 ·", slate band, H1 "One white table, eleven years."), Process page header (ghost "brief · listen · name · system · mark ·"), Services page middle band (ghost "name · system · mark ·" behind the 3 service principles), Start-a-brief page header (ghost "start with words ·"), Newsletter page header (ghost "margin notes ·"). All slate #4E5964, same size and colour relation.

### T3 — Palette-pair case head: two dots, lowercase serif client name, discipline tag row, square chip (and-dsgn.com, `ref/scroll-and-5400.png` "mellon inc." head, `ref/and-first.png` contact chip)
- **Reference**: every case starts with two tiny dots in the client's two colours (11px, radius 50%, gap 8px, bouncing 4s ease-in-out-sine), then the client name in a lowercase geometric display (64px / 64px, weight 500), a local-language legal name line, and a row of discipline tags (14px, grey, gap 16px) — "total branding · logo · graphic · web". The only button anywhere is a tiny square black chip "contact" (65×20, radius 0). T(b), T(d), T(f).
- **Ours** (home block 3 case wall; every case card and case page):
  - Dots: two `span.iroha-dot` 11px circles, gap 8px, in the client pair (section 6); animation `iroha-bob 4s cubic-bezier(.37,0,.63,1) infinite` (ease-in-out-sine), `translateY(0 → -4px → 0)`, second dot delayed 0.5s; only under `@media (prefers-reduced-motion: no-preference) { html.sp-js:not(.sp-no-motion) … }`.
  - Client name: H3, Newsreader **italic** 400, **lowercase**, 4rem / 1 (64px / 64px = T(b)), letter-spacing -0.01em, ink #1B1F23, margin 16px 0 8px. Wrapped in `.sp-reveal.sp-reveal--wipe` (stand-in for the ref particle reveal).
  - Sector line: Instrument Sans 400 0.9375rem, #5F686A ("sea-swimming club and sauna").
  - Tag row: Instrument Sans 500 0.75rem uppercase, letter-spacing 0.12em, #5F686A, items separated by 16px gap and a 1px × 10px slate hairline: NAMING · MARK · SYSTEM · PRINT (only the disciplines that apply).
  - Result line: Newsreader 400 1.25rem / 1.5, ink, one sentence.
  - Square chip (the site's only button style): `a.iroha-chip` Instrument Sans 500 0.8125rem lowercase, padding 5px 12px, background #1B1F23, colour #FFFFFF, radius 0, no border; hover/focus = invert (white fill, 1px ink border, ink text, 0.2s linear). On slate/ink grounds: white fill, ink text; hover invert. Used for: header "start a brief", hero CTA, case "see the case", band CTAs, form submit.
- **Must not dilute**: the dots stay tiny (11px) and in **client** colours (not slate), the name stays **lowercase** and big (4rem), the chip stays square, small and solid (no outline-only, no pill, no arrow icon).
- **Inner continuation (≥4)**: Work index (all 4 cases + 3 smaller projects with dot pairs), the 4 case pages (head), People page (each person's row opens with two slate-family dots and a lowercase name in 2.5rem), Journal archive and single (category dots: Naming #018273/#F6544B, Marks #E08A1E/#1B1F23, Systems #5F686A/#1B1F23), Services (each service row's tag row). Square chip on every page.

### S1 (support) — Client logo row under the hero (3create.jp restraint, `ref/3create-first.png`; and-dsgn pinned wordmarks)
- 7 invented client marks (SVG, `assets/marks/*.svg`, ink #1B1F23 at 72% opacity, each 28px tall, max 140px wide) in one row directly under the hero text, 1px #D5DADE hairline above, row height 88px, `sp-marquee` 60s linear (slower than the lanes). Static mode = the first group only, centred with `justify-content: space-between` in the 1296px container. Marks: lowtide, okra press, marrow & kiln, norrow water, ottoline, mossgrave, kestry. Each `<img alt="<client name>">`.
- Secondary restraint from 3create: pure white ground, generous quiet space, no gradient, one solid dark chip button top right.

### S2 (support) — Stacked lowercase nav in the footer (and-dsgn.com, `ref/and-first.png` bottom right)
- Because the plan requires a top-bar header, and-dsgn's stacked right-aligned lowercase nav moves into the footer: Newsreader 400 lowercase 2.5rem / 1.15 (40px, 46px pitch = T(b)), right-aligned, white on ink, 6 links (work · services · process · studio · people · journal), then a small line "faq · contact · newsletter" Instrument Sans 0.875rem, then the square chip "start a brief". Tiny "© 2026 iroha identity" top right of the footer (Instrument Sans 500 0.8125rem), like ref.

---

## 2. Key visual concept

**(1) Reference first screen (and-dsgn.com, `ref/and-first.png`)** — a white screen filled with the studio's finished work: business cards with a brush mark, a festival flyer, poster and site mockups, logo boards, photographed flat, at mixed ratios, the whole field **tilted ~20°** so the work runs diagonally across the screen. Rows **drift in opposite directions** (40s linear), single items **flip** now and then (800ms, overshoot), the "and" wordmark pins at the left edge, a katakana mark at the right, a tiny © line top right, a stacked lowercase nav bottom right and one square "contact" chip. **Story**: "everything we have made, all at once — the brand comes out of the work". Below the fold the black band with the ghost "& brand" word that brightens as you scroll, then the work feed with lowercase client names and two-colour dots.

**(2) Our translation (brand identity studio, "we draw the mark last")** — the same image type (high-key photographs of printed identity work laid flat), the same composition idea (a tilted field of mixed-ratio pieces, bleeding off both edges), the same motion concept (two lanes drifting in opposite directions, continuous, linear). The scene: **the studio's white table in daylight** — pencil sketches of a wordmark on tracing paper, a fan of muted colour chips, stacks of blank printed boards and cards, and the finished boards of our (invented) clients, each with its colour-chip strip. Story: "names, colours, paper — and the mark comes last". Because the plan's hero is `collage / below-photo / logo-row`, the field is a framed window (not full-bleed behind text), the H1 sits below it, and the and-dsgn pinned wordmarks become a hairline row of client marks.

**(3) KV checklist** (all six visible in the home first screen at 1440×900)

| # | Reference element | Our counterpart | Position | Motion | Image used |
|---|---|---|---|---|---|
| 1 | Tilted field of finished work, mixed ratios, bleeding off both edges | Two-lane board field rotated −12° in a 468px window, 4 items per lane (photo tiles + drawn client boards), bleeds both viewport edges | Hero window, y 72–540px at 1440×900, full width | lanes drift: A left, B right, `sp-marquee` 40s linear | img-01, img-02, img-03 + 5 drawn boards (SVG marks) |
| 2 | Pieces sit flat on white at ~60% of cell, white gaps | Boards paper-white with 1px #E3E6E8 edge + 12px client chip strip, 48px gaps, on cool-paper table #F3F4F5 | Inside both lanes | moves with lane only (no flip) | img-01 (3:2), img-02 (1:1), img-03 (4:5) |
| 3 | Brush/pen marks on cards (the "making" of a mark) | Pencil wordmark sketch on tracing paper as the first tile of lane A, the largest item (300×200) | Lane A, first item, left third of window in static frame | drifts with lane A | img-01 |
| 4 | Pinned "and" / katakana wordmarks at the field's edges | Hairline logo row of 7 invented client marks directly under the hero text | Hero foot, y ≈ 812–900px | `sp-marquee` 60s linear (static: first group, space-between) | 7 SVG marks (`assets/marks/`) |
| 5 | Square black "contact" chip, the only button | "start a brief" square ink chip in the header right + "see selected identities" chip under the lead | Header right; hero text right column | hover invert 0.2s | — |
| 6 | Client colours readable inside the work (and two-dot client pairs) | Colour-chip fan photo + per-board 12px chip strips in the 4 client pairs | img-02 in lane A; strips at every board foot | drift with lanes | img-02 |

Hero motion rule: **zero `sp-reveal` inside the hero** (gate). The only motion is `sp-marquee` (CSS only), which stops in `?sp-static`, reduced motion and the editor.

---

## 3. First screen composition (hero)

**hero_composition: collage · hero_text: below-photo · hero_footer: logo-row · hero_fingerprint: collage/below-photo/logo-row**

- **collage**: the tilted two-lane board field of T1 (`figure.iroha-field`), viewport-wide (outside the 1296px container), height `clamp(380px, 52svh, 480px)` = 468px at 900px tall (stage-a proposed 62%; set to 52% so H1 and the logo row both fit the first screen). It sits directly under the 72px header with no gap. Collage items are photographs and drawn boards — rectangles at native ratios, never cut-outs, no shadows, no breaking out of the window (`overflow: clip`). This is the only collage on the site.
- **below-photo**: under the window, inside the 1296px container, padding-top 36px. 12-column grid, gap 24px:
  - cols 1–8: H1 "We draw the mark last." Newsreader 300, 4.5rem / 1.02 (72px), letter-spacing -0.02em, ink #1B1F23, max 2 lines (one line at 1440).
  - cols 9–12 (aligned to the H1's first baseline, `align-self:end`): lead (25 words) Instrument Sans 400 1.125rem / 1.75, #1B1F23 at 80%: "Iroha Identity names companies and builds their identities at one white table: words first, then colour, type and paper, and only then the mark." Below, 16px: square chip "see selected identities" → #work (home block 3).
  - No text sits on the photo window; nothing is absolutely positioned over text.
- **logo-row**: S1 — hairline 1px #D5DADE across the container, 24px under the H1 block; row height 88px; caption at the left in Instrument Sans 500 0.75rem caps ls 0.12em #5F686A "SOME OF THE NAMES ON OUR TABLE" (fixed, 220px wide column), then the marquee of 7 marks.
- **Header (top-bar)**: height 72px, background #FFFFFF, no border, sticky. Container 1296px, gutters 72px (3create T(c)). Left: wordmark "iroha identity" Newsreader 400 italic lowercase 1.5rem. Centre: 5 links lowercase Instrument Sans 500 1rem, gap 32px: work · services · process · studio · journal. Right: square chip "start a brief" → /start-a-brief/. ≤1023px: wordmark + chip + menu toggle (core Navigation overlay; one menu only).
- **Budget at 1440×900**: header 72 + window 468 + gap 36 + H1 74 + gap 24 + logo row 88 = 762px → whole hero (incl. logo row) inside the first screen; 138px of block 2 white shows.
- **Saturation**: white, paper, ink; chip fan photo uses muted chips; strips ≤1%. Target first-screen saturated share ≤ 6% (cap = min(30%, reference 5.3%) → **≤ 5.3% measured; aim 4%**). If check-first-screen.py measures more, desaturate img-02 first.
- **Mobile 390×844**: header 60px (wordmark + chip + toggle) → window 300px (tilt −12°, lanes 120px tall, items scaled 0.6, gap 28px, marquee keeps running 40s) → container padding 24px 20px: H1 2.75rem / 1.05 (max 3 lines) → lead 1rem → full-width chip → logo row (caption on its own line above, marks 22px tall, marquee) — the logo row may fall below 844px on mobile. No vertical text, no absolutely positioned labels, no text on the window.
- 782–1023px: window 400px, H1 3.5rem cols 1–12, lead + chip below H1 (cols 1–8).

---

## 4. Home blocks (order)

| # | Block | Purpose / layout | Photos | Copy |
|---|---|---|---|---|
| 1 | **Hero** (section 3) | tilted two-lane board window, H1 + lead below, logo row | img-01, img-02, img-03 | H1 + 25-word lead |
| 2 | **Studio intro + facts** (3create quiet white) | white #FFFFFF, padding 200px 0 160px. Grid 7/5 in 1296 container. Left: eyebrow "THE STUDIO" (Instrument Sans 500 0.75rem caps ls .12em #5F686A), H2 Newsreader 300 2.875rem "A naming and identity studio of seven, around one table." then 2 paragraphs (140 words, 1.125rem / 1.95). Right: 4 facts as a definition list, each row 1px #D5DADE top, padding 24px 0: number Newsreader 300 4.25rem `sp-count` + label Instrument Sans 0.875rem: **2015** founded · **64** identities · **41** names · **7** people. Parent `.sp-stagger`, rows `sp-reveal sp-reveal--up`. | — | 140 words |
| 3 | **Selected identities** (results-first case wall, asymmetric masonry, T3) | white, id `work`, padding 0 0 200px. Head row: H2 "Selected identities" Newsreader 300 2.875rem left; right a square chip "all work" → /work/. Masonry on a 12-col grid, gap 24px horizontal / 120px vertical: **case A lowtide** cols 1–7, img-04 4:5; **case B okra press** cols 9–12, `margin-top: 240px`, img-05 3:2; **case C marrow & kiln** cols 2–6, `margin-top:-120px`, img-06 1:1; **case D norrow water** cols 7–12, `margin-top: 80px`, img-07 3:2. Images flat, no frame, radius 0, full column width. Under each image (24px): T3 head (dots, lowercase name 4rem, sector line, tag row, result line), then chip "see the case" → case page. Each card `sp-reveal sp-reveal--up`; name wrapper `sp-reveal--wipe`. | img-04, img-05, img-06, img-07 | 4 × 30 words |
| 4 | **The mark comes last** (T2 ghost ticker band) | slate #4E5964 full bleed, section 1 T2 spec | — | H2 + 5 lines (45 words) |
| 5 | **How a naming and mark engagement runs** | white, padding 200px 0. Grid 4/8: left sticky column (`position:sticky; top:120px`) with eyebrow "PROCESS", H2 "Fourteen weeks, five stages." 2.875rem, 50-word lead, chip "the full process" → /process/. Right: **5 ruled rows** (not cards, not a timeline): each row = 1px #1B1F23 top hairline (the last row also has a bottom hairline), padding 32px 0, grid `80px 1fr 160px`: number "01" Instrument Sans 500 0.875rem #5F686A · stage name Newsreader 400 2rem + 40-word description (1rem / 1.85) + tag row of deliverables · weeks label right-aligned Instrument Sans 500 0.875rem nowrap. Row 05 "Mark" has the two slate dots before its name. Rows `sp-reveal--up` in `.sp-stagger`. | — | 5 × 40 + 50 words |
| 6 | **The table** (full-bleed parallax photo, section 13) | Cover block, full bleed, min-height 640px (mobile 400px), img-08 background, `sp-parallax`, `--sp-par: 10%` (mobile 6%), no overlay. Foreground: white box bottom-left in the container (padding 24px 28px, max 440px, radius 0): eyebrow "MILL YARD 48" + Newsreader 400 1.5rem "Everything is laid out flat, in daylight, before anything is final." + 20-word caption. | img-08 | 35 words |
| 7 | **Services and fees** | cool paper #F3F4F5 full bleed, padding 200px 0. Head: eyebrow "SERVICES", H2 "What studios and companies ask us for." left 7 cols; right 5 cols 60-word lead ("Every engagement starts with a paid brief session…"). Then the **price table** `table.iroha-prices` full container width (section 8 rules), 6 rows from section 11: service (Newsreader 400 1.5rem lowercase-first-letter normal case) · what's included (Instrument Sans 1rem) · duration (nowrap) · price (Newsreader 400 1.5rem, nowrap, right, tabular). Note line under it: "Prices in euros, excluding VAT. Every quote is fixed after the brief session." Chip "services in detail" → /services/. No reveal on the table. | — | 60 + table |
| 8 | **The studio and its people** | white, padding 200px 0. Grid 7/5. Left: img-09 3:2 (two designers pinning boards on a white wall), 100% col width. Right: eyebrow "STUDIO", H2 "Seven people who read before they draw." 2.875rem, 110 words in 2 paragraphs, then the **people list**: 7 ruled lines (1px #D5DADE top, padding 14px 0, grid `1fr auto`): lowercase-italic Newsreader 1.25rem name · role Instrument Sans 0.875rem #5F686A right. Under the list: img-10 founder portrait 4:5 at 50% of the right column + caption "Ines Marlow, founder" + chip "meet the studio" → /people/. | img-09, img-10 | 110 words + 7 names |
| 9 | **Journal + Margin Notes** | white, padding 160px 0 200px. Grid 7/5. Left: eyebrow "JOURNAL", 2 latest posts as **rows** (1px top hairline, padding 28px 0, grid `240px 1fr`): thumbnail 3:2 (img-11, img-12 via featured images) · category dots + date (Instrument Sans 0.8125rem) + title Newsreader 400 1.75rem + 30-word excerpt. Right: newsletter box on #F3F4F5, padding 40px, radius 0: eyebrow "MARGIN NOTES", H3 Newsreader 300 2rem "One letter a month on names and marks.", 35 words, `shippress_form_slot` newsletter (section 12). | img-11, img-12 | 2 × 30 + 35 words |
| 10 | **Start a brief + footer** (ink, S2) | ink #1B1F23 full bleed. CTA part: padding 200px 0 120px, grid 7/5: left H2 Newsreader 300 4.5rem white "Start with the words." + 40 words; right: studio address, hours (section 11), square chip (white) "start a brief" → /start-a-brief/. Footer part (same ink, 1px rgba(255,255,255,.16) top): left column — "iroha identity" wordmark, address, email, newsletter slot (dark tokens); right — S2 stacked lowercase nav; bottom line © 2026 + legal-free note "Client names on this site are fictional." | — | 40 words |

Home photo positions: img-01…img-12 = **12 positions** (≥8), no image repeats on the page (the marquee duplicates are `aria-hidden` copies of the same lane, not extra positions). English copy ≥ 650 words; narrative paragraphs ≥3 (intro ×2, block 5 lead + rows, studio ×2).

### Comparison with recent themes (home block order)

| Theme | Home order |
|---|---|
| Nori Leadership | split photo-right ink-panel hero + sawtooth timeline > grey grain intro > people rows > ink chapter with saw seams > parallax room > 90-day ledger > green triangle band > fees table > coach panel > journal + letter > ink CTA |
| Toki Workshops | framed window hero + booking bar > promise column > open ruled day cells > series/dates > people > stories > FAQ details > night enrol band |
| Miru Academy | split hero + tile row > badge cards > seam window > disc trio > parallax room > cobalt word band > tutors > fees > stories > journal + newsletter |
| Mitsuba Cargo | heavy headline + pill beside photo > outlined product cards > full-bleed photo bands > run/reserve > waitlist |
| **Iroha Identity** | **tilted two-lane board collage + H1 below + client logo row** > quiet intro + counted facts > **asymmetric masonry case wall (results first)** > **slate ghost-word ticker band** > sticky-head ruled process rows > parallax table photo > fee table on paper > studio photo + people list > journal rows + letter > ink brief band with stacked lowercase footer nav |

Not alike because: none opens with a moving tilted collage (Toki's framed window is a static single photo with a booking bar; the others are split or headline-beside-photo heroes); none has a client logo row; results (the case wall) come second, before process and fees, where all four lead with people, product cards or programmes; the only dark chapters are a slate ghost-ticker band and the ink footer (no sawtooth seams, no word band in a saturated colour like Miru's cobalt); the process is five ruled rows beside a sticky head, not Nori's ledger table nor Toki's day cells; no tiles, badges, discs or outlined cards anywhere.

---

## 5. Inner pages (≥8; every page opens with either a T2 slate ghost header or a T1 lane strip, and uses T3 chips)

| Page (slug) | Key content | Signature carried |
|---|---|---|
| About / studio (`studio`) | T2 slate header (ghost "since 2015 ·", H1 "One white table, eleven years."); story: Ines Marlow left a large agency in 2015 to work at one table with "words first"; why "Iroha" (the studio's founding notebook: a habit of writing every possible name before drawing anything — no claim about the word's origin); 3 principles as ruled passages ("Words before shapes", "Paper before screens", "The mark comes last"); img-13 (brief session) and img-17 (studio door, daylight) | T2, T3 chips |
| Work (`work`) | T1 single-lane strip header (140px, all 8 items, drifting left); H1 "Selected identities"; the 4 cases in the same asymmetric masonry as home (img-04…07); then "Smaller projects" — 3 ruled text rows with dot pairs (ottoline bakehouse: mark refresh; mossgrave: naming only; kestry: print kit) | T1, T3 |
| Case — lowtide (`work-lowtide`) | T3 head (dots #018273/#F6544B, "lowtide", sea-swimming club and sauna, NAMING · MARK · SYSTEM), T1 single lane of its boards, img-04 large; chapters: Brief · The name (from the tide table they read every morning) · The system (teal, coral, a tide-line grid) · The mark, last; facts dl (12 weeks · 2025 · Harbourside); next case link | T1, T3 |
| Case — okra press (`work-okra-press`) | publisher of short essays; MARK · SYSTEM · PRINT; 10 weeks; img-05 + img-16 (proofs on the press) | T1, T3 |
| Case — marrow & kiln (`work-marrow-and-kiln`) | ceramics studio and café; NAMING · MARK · PRINT; 9 weeks; img-06 | T1, T3 |
| Case — norrow water (`work-norrow-water`) | community water co-operative; SYSTEM · PRINT · WAYFINDING; 14 weeks; img-07 | T1, T3 |
| Services (`services`) | T1 lane strip header (drifting right); 6 services as ruled rows with tag rows; middle T2 slate band (ghost "name · system · mark ·", 3 principles); **full price table** (6 rows, section 8); what is and is not included; payment terms (40% at start, 30% after the name/system stage, 30% at handover); img-16 | T1, T2, T3 |
| Process (`process`) | T2 slate header (ghost "brief · listen · name · system · mark ·", H1 "Fourteen weeks, five stages."); 5 stages long form (same names, weeks and deliverables as home block 5, longer text); "What we need from you" list; parallax band img-13 (`--sp-par: 8%`); FAQ link | T2, T3, parallax |
| People (`people`) | H1 "The studio"; 7 people as editorial rows (grid 3/9; portraits img-10, img-14, img-15 for Ines, Teodor, Hana; text-only rows for Luca, Mira, Arjun, Noor opening with two slate dots) — lowercase italic names 2.5rem, role, 50-word note each — not a team grid | T3 |
| Start a brief (`start-a-brief`, booking) | T2 slate header (ghost "start with words ·", H1 "Start a brief."); what the €650 brief session is (half a day, studio or video, credited within 60 days); what to prepare (5 items); **contact form slot** (section 12) with mailto fallback chip "write your brief"; img-13 | T2, T3 |
| FAQ (`faq`) | 10 questions (core Details blocks): "Do you only do the mark?", "Can you rename an existing company?", "Who owns the files?", "Do you work remotely?", "What if we don't like the name?", etc. | T3 chips |
| Contact (`contact`) | address, hours, email, how to get there (tram stop "Mill Yard", 4 minutes on foot), img-17; **contact form slot** + mailto fallback chip "write to the studio" | T3 |
| Newsletter (`newsletter`) | standalone "Margin Notes" page: T2 slate header (ghost "margin notes ·"), what it is (first Tuesday of the month, one essay on a name or a mark), last 3 subjects as ruled rows, **newsletter slot** on #F3F4F5 | T2, T3 |
| Journal (`journal`, posts page, empty) + single, archive, category, tag, search, 404 | 6 demo posts (featured: img-11, img-12, img-13, img-16, img-02, img-05); categories Naming / Marks / Systems (dot pairs), tags paper, colour, type; single = T3 dots + lowercase title, 720px text column; 404 = static T1 lane | T1 (404), T3 |

Standard pages map: home, about → `studio`, news → `journal`, article → a demo post, category → "naming", tag → "paper", newsletter → `newsletter` (own page), contact → `contact`. ≥9 reachable pages.

---

## 6. Palette (quiet, slate row)

| Role | Hex | Share (home) | Source |
|---|---|---|---|
| Ground white | #FFFFFF | ~58% | T(a) and-dsgn page #FFFFFF (54% of first screen) — same value |
| Cool paper (table, fees, newsletter box) | #F3F4F5 | ~16% | stage-a; ours (3create ground #F2F2F0 cooled) |
| Ink (text, footer, chip) | #1B1F23 | ~10% | T(a) text/band #000000 → #1B1F23 (+11% lightness; see note) |
| Primary slate (ghost band) | #4E5964 | ~12% | design-plan row hex (dull slate); replaces and-dsgn black brand band |
| Ghost word on slate | #5C6873 | (in band) | T(f) relation #1A1A1A on #000 (≈7% lift) |
| Muted slate (meta text, tags) | #5F686A | ~1% | T(a) accent pair grey #5F686A — exact |
| Muted slate 2 / hairline | #8C969F / #D5DADE | ~2% | stage-a |
| Board edge | #E3E6E8 | <1% | T(e) ours |
| Client pairs (dots 11px, chip strips 12px only) | lowtide #018273 + #F6544B · okra press #E08A1E + #1B1F23 · marrow & kiln #A4442C + #6E6849 · norrow water #5F686A + #1B1F23 | <1% | T(a) accent pairs (#FF9900 → #E08A1E, −5% lightness, warmer ochre to stay quiet) |
| Focus ring | #018273 | — | client teal, 2px |

Notes: pure black (#000) is replaced by ink #1B1F23 and the black brand band by slate #4E5964 because the plan row fixes a quiet slate palette; contrast is kept high (white on slate 7.2:1, white on ink 16:1) so the and-dsgn "black/white" punch is not diluted into grey-on-grey. No beige, no cream. First-screen saturated share ≤ 5.3% (min(30%, ref 5.3%)); slate and ink count as unsaturated.

theme.json palette slugs: `base` #FFFFFF, `paper` #F3F4F5, `ink` #1B1F23, `slate` #4E5964, `slate-ghost` #5C6873, `muted` #5F686A, `muted-2` #8C969F, `line` #D5DADE, `edge` #E3E6E8, `teal` #018273, `coral` #F6544B, `ochre` #E08A1E, `rust` #A4442C, `olive` #6E6849.

---

## 7. Type (font_direction: serif)

- **Latin display**: Newsreader (variable, opsz 6–72, wght 200–800, roman + italic; OFL) — H1/H2/H3, client names, statement lines, footer nav, prices.
- **Latin UI / body**: Instrument Sans (variable wght 400–700; OFL) — body, nav, tags, labels, chips.
- **CJK display** (Ming serif, serif direction): zh-TW `"Newsreader", "Noto Serif TC", serif`; ja `"Newsreader", "Noto Serif JP", serif`. Subset files for zh-TW and ja shipped in `assets/fonts/` and declared in theme.json `fontFace` (use the Hokuto/Hada subset workaround; the old zh subset script is broken).
- **CJK body**: zh-TW `"Instrument Sans", "PingFang TC", "Noto Sans TC", "Microsoft JhengHei", system-ui, sans-serif`; ja `"Instrument Sans", "Hiragino Sans", "Noto Sans JP", "Yu Gothic", system-ui, sans-serif` — body stacks contain **no** bundled serif CJK family (repo contract).
- All faces via theme.json `fontFamilies` + `fontFace` (editor = front end). Because style.css uses `:lang(` rules, copy `shared/inc/editor-lang.php` → `inc/editor-lang.php` and require it.

| Token | Use | Font | Size / line-height | Weight / tracking | Source |
|---|---|---|---|---|---|
| `huge` | hero H1, CTA H2 | Newsreader | 4.5rem / 1.02 (72px) | 300, -0.02em | T(b) display 64px, +12% for serif colour; max ≥4.25rem |
| `x-large` | client names (lowercase italic), fact numbers | Newsreader | 4rem / 1 (64/64) · facts 4.25rem | 400 italic · 300 | T(b) Youth Trial 64/64 |
| ghost | T2 ticker | Newsreader italic | clamp(8rem, 18vw, 16.25rem) / 1 | 300 | T(f) 260px |
| `large` | H2 | Newsreader | 2.875rem / 1.1 (46px) | 300, -0.01em | T(b) 3create H2 44–46px w300 |
| statement | T2 lines | Newsreader | 1.5rem / 2.2 (24/52.8) | 400 | T(b) description 24/52.8 |
| `medium` | H3, footer nav | Newsreader | 2rem / 1.2 · nav 2.5rem / 1.15 | 400 | T(b) heading 30/60; nav 40px/46 pitch |
| body | paragraphs | Instrument Sans | 1.125rem / 1.95 (18/35) | 400, 0.02em | T(b) body 20/40, ls 1px (scaled for Latin) |
| small | meta, people roles | Instrument Sans | 0.875rem / 1.6 | 400–500 | — |
| tag | tags, eyebrows | Instrument Sans | 0.75rem / 1.4 | 500, 0.12em, uppercase | T(b) ours |
| chip | buttons | Instrument Sans | 0.8125rem / 1 | 500, lowercase | T(d) contact chip |

CJK: display sizes ×0.75 (`:root:lang(zh-TW)`, `:lang(ja)`), body line-height 1.85, no italic on CJK (client names stay Latin italic; localised headings roman). fr/de: `hyphens: auto` on body and H2/H3. Mobile: H1 2.75rem, H2 2rem, client names 2.5rem, ghost 8rem, statement 1.125rem / 2.

Spacing/structure tokens: container 1296px (T(c) 3create x72–1368), gutters 72px desktop / 20px mobile; section padding 200px desktop (T(c) and-dsgn 240px, shortened by 1/6) / 96px mobile; radius 0 everywhere (T(d)); no box-shadow anywhere (T(d)); hairlines 1px #D5DADE, row rules on process 1px #1B1F23.

---

## 8. Responsive rules

- **390px first screen**: no vertical (`writing-mode`) text anywhere; no absolutely positioned labels over text; the tilted window has no text nodes (marks are SVG images); H1/lead/chip are in normal flow under the window. T2 pinned marks become in-flow on ≤781px.
- **Price tables ≥782px**: `table.iroha-prices` width 100% of the 1296px container (never inside a narrower column), `table-layout: fixed`, columns 28% / 44% / 12% / 16%; duration and price cells `white-space: nowrap`, price `text-align: right`, `font-variant-numeric: tabular-nums`; no `overflow:hidden` on the wrapper; verified at 800 and 1280 by auto-gates.
- **Tables on mobile (≤781px)**: every table stacks: `thead` visually hidden, each `tr` a block with 1px top hairline and 20px padding, each `td` a block; price on its own line right-aligned under the description; the label for duration/price via a visible `<span class="iroha-cell-label">` in the markup (not CSS `content:`).
- Masonry (home block 3, work page) on ≤781px: one column, all `margin-top` offsets 0, images at native ratio, 72px between cases. 782–1023px: two columns (A/B, C/D), offsets halved.
- Process rows ≤781px: grid becomes number + weeks on one line, then name, then text; sticky head becomes static.
- Header ≤1023px: overlay menu; chip stays visible.
- No horizontal overflow at 390 / 1280: `html, body { overflow-x: clip }`, all marquees and the tilt inside `overflow: clip` parents.

---

## 9. Scroll effects (sp-scroll; 3 effects + required parallax)

| Effect (sp-*) | Where | Source (site, trigger, timing, easing) | Our values |
|---|---|---|---|
| `sp-marquee` | Hero lanes A/B (opposite), logo row, T2 ghost ticker; inner T1 strips | and-dsgn MV field: CSS animation, 40s linear, two rows opposite; ghost ticker 32–44s linear infinite | lanes 40s (B reversed via `animation-direction: reverse`), logo row 60s, ghost 44s, inner strips 48s; linear; duplicates `aria-hidden`; static = first group only |
| `sp-reveal--up` + `sp-stagger` (+ `--wipe` on client names) | Block 2 fact rows; block 4 statement lines (one by one); block 3 case cards; block 5 process rows; inner page sections | and-dsgn description lines: scroll progress per line, start .82 / end .66 viewport, smoothstep; case titles "particle" text reveal ~1s on scroll | `--sp-dist: 24px`, `--sp-dur: .8s`, `--sp-ease: cubic-bezier(.23,1,.32,1)`, stagger .12s steps; wipe 1.1s `cubic-bezier(.77,0,.175,1)` on the name wrapper's child; ghost wrapper `--sp-dur:1.6s`, `--sp-dist:12px` |
| `sp-count` | Block 2 facts (2015, 64, 41, 7); case page facts (weeks) | (supporting; and-dsgn has no counters — paced to its 0.8s rhythm) | 1.2s easeOutCubic (library default) |
| `sp-parallax` (required) | Block 6 table photo; Process page band | and-dsgn field drift / photo section motion (stage-a 3b last row) | section 13 |

Rules: no reveal in the hero, on forms, on the price table, on legal text; no reveal on marquee children (only on the marquee's container); dot bob is plain CSS (transform only) gated by reduced-motion and `html.sp-js:not(.sp-no-motion)`; the and-dsgn item flip (800ms overshoot) is **not** used. Copy `pipeline/assets/sp-scroll/` unchanged; only CSS variable overrides and the two theme rules for lane B direction and static duplicate hiding.

---

## 10. Images (17, one STYLE)

**STYLE** (identical for every image):
`High-key documentary studio photograph, soft north-window daylight, white and very light grey surfaces, matte uncoated paper, gentle soft shadows, slight overhead angle, calm and orderly, natural colour with muted slate, sage, ochre, rust and teal accents only on small objects, fine paper texture, 35mm lens look, shallow but readable depth of field, modern international studio, no Japanese elements, no text, no letters, no numbers, no logos, no brand marks, no watermarks`

People (img-09, -10, -13, -14, -15, -16): diverse adults, natural poses, hands correct; portraits plain light grey wall.

| # | Subject / composition | Ratio, export | Used on | Home |
|---|---|---|---|---|
| img-01 | Pencil sketches of an abstract wordmark shape on tracing paper sheets, a pencil and eraser crumbs, on a white table, top-down (shapes only, no readable letters) | 3:2, 1200×800 | Home hero lane A; Services strip | ✓ |
| img-02 | A fan of muted paint/colour chips (slate, sage, ochre, rust, pale teal) spread on white paper, overhead | 1:1, 1000×1000 | Home hero lane A; Services strip; post | ✓ |
| img-03 | Stack of blank white printed boards and thick blank business cards, embossed edges, soft side light | 4:5, 960×1200 | Home hero lane B; Services strip | ✓ |
| img-04 | lowtide applications: folded teal towels, a coral-edged blank tote and blank membership cards on a white bench by a bright window | 4:5, 1200×1500 | Home case A; Work; case lowtide | ✓ |
| img-05 | okra press: three blank ochre and black book covers and spines on white table, a bone folder | 3:2, 1500×1000 | Home case B; Work; case okra; post | ✓ |
| img-06 | marrow & kiln: rust and olive glazed cups and blank kraft tags on white linen | 1:1, 1200×1200 | Home case C; Work; case marrow | ✓ |
| img-07 | norrow water: blank grey-slate signage panels and folded blank paper maps leaning on a white wall | 3:2, 1500×1000 | Home case D; Work; case norrow | ✓ |
| img-08 | Wide white studio table from above, boards and sheets laid in a loose grid, window light stripes | 21:9, 2000×857 | Home parallax band | ✓ |
| img-09 | Two designers (three-quarter back view) pinning blank boards on a white wall, daylight | 3:2, 1500×1000 | Home studio block | ✓ |
| img-10 | Portrait, Ines Marlow (founder, 40s), light grey wall, soft light | 4:5, 960×1200 | Home studio; People | ✓ |
| img-11 | Pencils, a sharpener, eraser shavings and layered tracing paper, close | 3:2, 1200×800 | Home journal; post | ✓ |
| img-12 | Paper samples in whites and greys with deckled edges, fanned | 3:2, 1200×800 | Home journal; post | ✓ |
| img-13 | Brief session: three people at a white table with blank cards and sticky notes, hands and torsos | 3:2, 1500×1000 | Studio; Process band (parallax); Start a brief; post | |
| img-14 | Portrait, Teodor Vass (design director, 50s) | 4:5, 960×1200 | People | |
| img-15 | Portrait, Hana Okafor (naming lead, 30s) | 4:5, 960×1200 | People | |
| img-16 | Hands checking an offset proof sheet of colour blocks with a loupe beside a small press | 3:2, 1500×1000 | Services; case okra; post | |
| img-17 | Studio doorway and white stair in daylight, a plant, no signage | 4:5, 960×1200 | Studio; Contact | |

All ≤300 KB, ≤2000px, WebP; no cut-outs; read each one and regenerate if any text/letters/logos, broken hands or style drift. No image repeats within a page.

---

## 11. Fixed facts (whole site, all five languages identical numbers)

- **Studio**: Iroha Identity, a naming and identity studio. Founded **2015** by Ines Marlow. **7** people.
- **Address**: Mill Yard 48, second floor, Easton (fictional, international-neutral). Tram stop "Mill Yard", 4 minutes on foot.
- **Hours**: Monday–Thursday 9:30–18:00, Friday 9:30–16:00; closed weekends. Studio visits by appointment.
- **Email**: hello@iroha-identity.example
- **Facts block**: 2015 founded · 64 identities · 41 names · 7 people.
- **People (7)**: Ines Marlow — founder, creative director · Teodor Vass — design director, systems · Hana Okafor — naming lead and writer · Luca Brandt — type and lettering · Mira Solberg — producer, first contact for briefs · Arjun Dev — print and production · Noor Haddad — designer, digital systems.
- **Process (14 weeks)**: 01 Brief — week 0, half a day · 02 Listening — weeks 1–2 (interviews, audit of what exists) · 03 Name — weeks 3–6 (long list, short list, tested out loud and on paper; skipped when the name stays) · 04 System — weeks 7–10 (colour, type, grid, paper) · 05 Mark — weeks 11–14 (drawn last, then guidelines and handover).
- **Prices (EUR, excl. VAT)**:
  1. Brief session — half a day, studio or video — **€650** (credited against any engagement booked within 60 days)
  2. Naming — 6 weeks — **from €6,800**
  3. Mark and wordmark — 8 weeks — **from €9,500**
  4. Identity system (naming optional) — 14 weeks — **from €24,000**
  5. Print launch kit — 4 weeks — **from €4,200**
  6. Identity care — monthly, minimum 6 months — **€1,900 / month**
  Payment: 40% at start, 30% after the System stage, 30% at handover.
- **Cases (4)**: lowtide (sea-swimming club and sauna; naming · mark · system; 12 weeks; 2025) · okra press (publisher of short essays; mark · system · print; 10 weeks; 2024) · marrow & kiln (ceramics studio and café; naming · mark · print; 9 weeks; 2024) · norrow water (community water co-operative; system · print · wayfinding; 14 weeks; 2023). Smaller: ottoline bakehouse, mossgrave, kestry. All fictional; no metrics, awards or press claims.
- **Newsletter**: "Margin Notes", first Tuesday of each month.
- A **day** at the studio (brand.md "daily routine"): 9:30 table walk (everything pinned yesterday is read out loud), naming hour before lunch, afternoon drawing and proofs, 17:30 boards laid flat for tomorrow.

---

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)

- Copy `pipeline/assets/forms/shippress-forms.php` unchanged → `inc/shippress-forms.php`; its CSS and editor JS unchanged → `assets/`; `require_once` in functions.php. The slot is a small PHP island inside literal block markup (`pattern_source.py` must pass).
- **Start a brief** (`start-a-brief`, booking): `shippress_form_slot( kind=contact )` below "what to prepare", in a white section (not on slate); fallback = buffered existing mailto chip "write your brief" → `mailto:hello@iroha-identity.example?subject=…` (`brief_mail_subject`). Never links back to /contact/.
- **Contact** (`contact`): same slot in the right column after address/hours; fallback chip "write to the studio" (`contact_mail_subject`).
- **Newsletter** (standalone `newsletter` page) + **home block 9** + **footer**: `shippress_form_slot( kind=newsletter, email=hello@iroha-identity.example, label=forms_email, submit=forms_subscribe, notice=forms_mail_notice, subject=forms_mail_subject )`. Email (required) + submit always visible without plugins. Selection: MailPoet (explicit ID) → MC4WP; CF7/WPForms only via an explicit dedicated newsletter form ID (`shippress_form_id`), never reusing the contact form. No plugin → native mailto POST with the notice "Opens your email app. Send the request to subscribe; you are not subscribed yet." No success claim.
- **Fields**: contact/brief (supplied by CF7/WPForms) — name, email, organisation, "What do you need?" select (Naming / Mark and wordmark / Identity system / Print launch kit / Not sure yet), budget select (under €10,000 / €10,000–25,000 / over €25,000), message textarea, consent checkbox; newsletter — email only.
- **Tokens** (style.css maps theme.json presets to `--sp-form-*`):
  - Light (white / #F3F4F5): `--sp-form-accent: var(--wp--preset--color--ink)` #1B1F23, `--sp-form-on-accent: #FFFFFF`, `--sp-form-radius: 0`, `--sp-form-focus: var(--wp--preset--color--teal)` #018273 (2px outline, 2px offset), `--sp-form-surface: #FFFFFF`, `--sp-form-text: #1B1F23`; inputs 1px #8C969F border, ink on focus; submit = square chip look.
  - Dark (ink footer, any slate band): `--sp-form-surface: #FFFFFF`, `--sp-form-text: #1B1F23`, labels inherit #FFFFFF, `--sp-form-accent: #FFFFFF`, `--sp-form-on-accent: #1B1F23`, `--sp-form-focus: #7FD1C5`.
  - Error: text + 1px border #B3261E on light, #F6A49E on dark. Success: #01695D on light, #9EE0D4 on dark. Same across CF7, WPForms, MailPoet, MC4WP (and Jetpack) scoped classes; no global `input`/`form` selectors.
- **i18n** (semantic keys in `inc/i18n/en.php` first, extract with `L10N_SEMANTIC=1`): `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_mail_label`, `contact_mail_subject`, `brief_mail_label`, `brief_mail_subject` — localised (not literal) in en, zh-TW, ja, fr, de, including dynamic block attributes.
- No `sp-reveal` on any form or wrapper; no form in the home first screen (first form = home block 9).

---

## 13. Parallax (required)

- **Home block 6 "The table"**: core Cover block, full bleed, class `sp-parallax iroha-table-band`, background = img-08 (`.wp-block-cover__image-background`), `--sp-par: 10%` desktop, `@media (max-width:781px) { .iroha-table-band { --sp-par: 6%; } }` (mobile kept). Min-height 640px / 400px mobile, `object-position: 50% 45%`, no dim overlay (`dimRatio: 0`). Foreground (white caption box, see block 6) is in the Cover inner container — never in the moving layer.
- **Process page band**: Cover, img-13, `sp-parallax`, `--sp-par: 8%` (mobile 5%), min-height 520px, caption box "Half a day, one table, no slides."
- Reference motion it stands for: and-dsgn's field of photographs drifting past the viewport (stage-a 3b "photo bands" → `sp-parallax`); the 40s lane drift stays in the hero as `sp-marquee`.
- Verify: `check-parallax.mjs` desktop + mobile ≥6px layer shift; reduced motion 0; reveals hidden before entry (≥3 below the fold: block 2 rows, block 3 cards, block 4 lines, block 5 rows), none left transparent at the bottom.

---

## 14. Similarity target (≈80%) — similarity table

| Dimension | Reference value (token) | Iroha Identity value |
|---|---|---|
| Page ground | #FFFFFF, 54% of first screen (T(a)) | #FFFFFF ~58% |
| Text colour | #000000 (T(a)) | #1B1F23 ink |
| Dark band | #000000 brand band (T(a)) | slate #4E5964 (plan row), ink #1B1F23 footer |
| Accent | client colour pairs, <1% (T(a)) | same pairs (#FF9900 → #E08A1E), dots and 12px strips only, <1% |
| First-screen saturation | 5.3% (T(a)) | ≤5.3%, aim 4% |
| Body type | gothic 20px / 40px, ls 1px (T(b)) | Instrument Sans 18px / 35px, ls 0.02em |
| Display / client names | geometric sans 64/64 w500 lowercase (T(b)) | Newsreader italic 64/64 w400 lowercase |
| Section H2 | 3create 44–46px w300 (T(b)) | Newsreader 46px w300 |
| Description lines | 24px / 52.8px, centred, on black (T(b)) | Newsreader 24px / 52.8px, centred, white on slate |
| Nav | stacked lowercase right, 40px / 46 pitch (T(b)) | top-bar lowercase 16px (plan) + footer stacked lowercase 40px / 46 pitch |
| Button | square black chip 65×20, radius 0 (T(d)) | square ink chip ~118×26, radius 0, lowercase |
| Radius / shadow | 0 / none (T(d)) | 0 / none |
| Section padding | 240px (T(c)) | 200px |
| Container | 3create 1296px, gutter 72px (T(c)) | 1296px, gutter 72px |
| Hero image field | ~14 items, mixed 0.7/1.0/1.6, rotated −20°, gaps 48–128px (T(e)) | 8 items ×2 (duplicate), mixed 0.707/0.8/1.0/1.5, rotated −12°, gaps 48px |
| Work images | flat, native ratio, no frame (T(e)) | flat, native ratio, no frame, masonry |
| Ghost word | "& brand" ~260px, #1A1A1A on #000, ticker (T(f)) | "name · system · mark" 260px, #5C6873 on #4E5964, ticker |
| Pinned marks | "and" left / katakana right, 1.2rem lift (T(f)) | "iroha" left / drawn mark right, 1.2rem lift |
| Dots | 11px pair, 4s ease-in-out-sine bounce (T(f)) | 11px pair, 4s `cubic-bezier(.37,0,.63,1)`, −4px |
| Field motion | 40s linear, rows opposite (T(g)) | 40s linear, lanes opposite |
| Ticker motion | 32–44s linear, opacity 0.05→1 on scroll (T(g)) | 44s linear, fades in 1.6s on entry |
| Line reveal | per line, smoothstep, .82→.66 viewport (T(g)) | per line, 0.8s `cubic-bezier(.23,1,.32,1)`, 0.12s stagger |
| Case title reveal | particle text ~1s (T(g)) | wipe 1.1s `cubic-bezier(.77,0,.175,1)` |
| Footer | black, one screen, stacked lowercase nav (T(c)) | ink, stacked lowercase nav right, © top right |

Not copied: no reference images, copy, logos, the "and" wordmark, katakana or client names. All photos are generated (section 10); all client marks are invented SVGs.

---

## 15. Home acceptance checklist

1. Hero = collage/below-photo/logo-row: tilted (−12°) two-lane field in a framed window under the header, H1 + lead + chip **below** it, client logo row on a hairline under that — all inside 1440×900. No text on the window; not full-bleed overlay.
2. Lanes drift in opposite directions in `?sp-motion` (40s); in `?sp-static` and reduced motion nothing moves and no duplicate row is visible; logo row shows one centred group.
3. KV checklist items 1–6 visible on the first screen; img-01/02/03 legible in the window.
4. Case wall (block 3) comes before process and fees; 4 cases in asymmetric masonry with offsets; each has 11px client-colour dots, lowercase italic 4rem name, tag row, square chip.
5. Slate ghost band (block 4): giant ghost word ≥16rem at 1440 cropped at both edges and moving; "iroha" and drawn mark pinned left/right; 5 centred lines reveal one by one.
6. Price table full container width at 800 and 1280, duration and price nowrap, price right-aligned and fully visible; stacked on 390.
7. Parallax block 6 passes check-parallax (desktop + mobile ≥6px; reduced motion 0).
8. ≥12 photo positions on home, no repeats; every photo high-key, no text/logos.
9. Square chip is the only button style (header, hero, cases, bands, submit).
10. Footer: ink, stacked lowercase nav right-aligned 2.5rem, newsletter slot with dark tokens; home block 9 newsletter slot with light tokens; no reveal on forms.
11. Fonts identical in editor and front end (Newsreader + Instrument Sans; zh-TW/ja Noto Serif subsets on display only).
12. First-screen saturated share ≤5.3%; no beige; no shadows; radius 0.
13. 390px: no horizontal overflow, no overlapping text, no vertical text; masonry one column.
14. English copy ≥650 words, ≥3 narrative paragraphs; all numbers equal section 11.
15. auto-gates en `1 1` pass; reveal count in hero = 0.
