# Mihon Studio — Design spec (stage 1)

Row b54-3 · type business · archetype card-mosaic · hero product-grid-hero · nav **centered** · page_structure results-first-case-wall · first_screen centered-narrow-column (reference only; the hero fingerprint below is binding) · font_direction **sans** · palette_energy **vivid** (first-screen saturated ≤55%) · **IMAGERY: photo** (film-grain documentary).
Reference: https://chromatica-design.com/ (bold-colour one-person design studio: electric-blue grained field, giant antique-serif greeting, halftone portrait in an arch, dashed concentric arcs, tilted handwritten note, chip-box word wall, two tilted crossing tape marquees, two-column offset works wall).
Secondary: https://kicets.com/ (design office: full-bleed documentary photo, giant grotesque wordmark set low-left, tiny place/date meta line top-right, "Scroll to Content" cue bottom-right).
Screens in `brand/ref/` (chroma-first, scroll-chroma-900/1800/2700/3600, kicets-first); measured values in `brand/reference-tokens.md`, cited below as `tok(a)…tok(g)`.
All facts in §8 are binding for the home page, every inner page and all five languages (en, zh-TW, ja, fr, de). Photographs, copy, client names and wordmarks are our own; no reference picture, text, logo or page layout is copied. "Mihon" is the printer's sample — the sheet pulled before the run. The studio's story: **last year's slides, rewritten into this year's round.**
Class prefix for theme CSS: `mh-`.

---

## 1. Borrowed signature techniques (all three must be obvious at a glance; do not "soften" any of them)

### T1 — Crossing tape strips: two tilted full-bleed bands, magenta and white, marqueeing with ✦ separators
- **Source:** chromatica-design.com, the divider before "Works" (`ref/scroll-chroma-2700.png`; tok(f)(g)). Two bands run edge to edge and past the viewport, ≈90px tall, the upper one lime rotated ≈−3°, the lower one cream rotated ≈+2°; they overlap by about a third of their height so they visibly cross; 28px text set in one line, items separated by a ✦ diamond; the text scrolls sideways continuously. The bands are the loudest object on the screen at that moment.
- **Ours (home H2 directly under the hero, home H7 before the fees; Work, Services, Fees, Studio, Commission pages):** Group `mh-tapes` (full width, `overflow-x: clip`, `padding-block: 64px`, `position: relative`, `z-index: 2`), containing two Groups:
  - `mh-tape mh-tape--magenta`: `width: 112vw; margin-left: -6vw; height: 90px; background: #E11D6A; rotate: -3deg; display: flex; align-items: center` (tok(f) 90px, −3°). Inside: Group `sp-marquee` with two identical child Groups (second one `aria-hidden="true"`), each a single paragraph: Figtree 700, **1.75rem (28px)**/1, `white-space: nowrap`, colour #FFFFFF, items separated by `  ✦  ` (✦ written in markup, 0.75em, same colour).
  - `mh-tape mh-tape--white`: same size, `background: #FFFFFF`, `rotate: 2deg`, `margin-top: -30px` (overlap one third, tok(f)), text #17171B, ✦ #E11D6A; marquee runs the opposite way (`.mh-tape--white .sp-marquee > * { animation-direction: reverse; animation-duration: 40s; }` — theme CSS override only, sp-scroll files unchanged).
  - Text: H2 magenta = the four case clients and deck types ("Kestrel Grid — Series A deck ✦ Fernwood Diagnostics — Series A deck ✦ Tallyline — Series A deck + demo film ✦ Ondine Labs — Series A deck + data-room cover ✦"); H2 white = what founders bring ("Last year's slides ✦ A 41-slide deck ✦ Three versions of the market slide ✦ A demo that runs long ✦ The partner meeting on Thursday ✦"). H7 magenta = services ("Deck audit ✦ Series A rewrite ✦ Full round kit ✦ Market & metrics slides ✦ Rehearsal day ✦ Demo film ✦"), H7 white = "Four weeks ✦ Three rehearsals ✦ One deck ✦ Four rounds at a time ✦". Inner pages use their own lists (§5).
- **<782px:** height 56px, text 1.125rem, rotation −3°/+2° kept, overlap −18px, `padding-block: 40px`; no horizontal overflow (wrapper clips).
- **Do not weaken:** both bands full-bleed and wider than the viewport, both tilted in opposite directions and crossing, magenta solid (not a tint), ✦ separators, continuous sideways motion (static under reduced motion / `?sp-static`). No sp-reveal on the tapes or their children.

### T2 — Chip-box word wall: stacked heavy words, some set inside solid chips, one vertical chip column
- **Source:** chromatica-design.com self-introduction wall (`ref/scroll-chroma-900.png`, `ref/scroll-chroma-1800.png`; tok(b)(f)). A full-viewport wall of heavy gothic words at 90–150px, set flush and tight, rows of different sizes justified to the full width; some phrases sit in solid lime chip boxes with navy text, others are plain lime text on the navy field; one or two chips run vertically (tategaki); 6px gaps between chips; small three-line phrases sit beside big ones; a square photo sits inside the wall.
- **Ours (home H4 "What founders bring us"; Studio, Services, People, Commission pages and the H9 commission block):** Group `mh-wall` on charcoal #17171B + grain, padding `20px 20px 230px` (tok(c) wall section), `display: grid; grid-template-columns: repeat(12, 1fr); gap: 6px` (tok(f) 6px). Words are paragraphs (editable), Inter Tight 800, letter-spacing −0.04em, line-height 0.92. Three kinds of cell:
  - **Plain** — white #FFFFFF text on the field.
  - **Magenta chip** `mh-chip` — background #E11D6A, text #FFFFFF, padding .06em .14em, r0.
  - **White chip** `mh-chip mh-chip--white` — background #FFFFFF, text #17171B, r0.
  - **Vertical chip** `mh-chip--v` — `writing-mode: vertical-rl` (Latin rotated, reads top-to-bottom) — **desktop ≥1024px only**; <1024px it becomes a normal horizontal chip.
  - Home H4 wall content and placement (desktop 1440, 12-column grid, row by row):
    | Row | Cells (span) | Size | Kind |
    |---|---|---|---|
    | 1 | "Last year's" (span 7) · "slides" (span 3) · vertical chip "REWRITE" (span 2, rows 1–3) | 9rem · 9rem · 6.5rem | plain · magenta chip · magenta vertical |
    | 2 | "41 slides" (span 6) · "for a" (span 1 three-line small: "for a / 20-minute / meeting", 1.5rem/1.05) · "TAM in" (span 3) | 9rem · 1.5rem · 7rem | white chip · plain · plain |
    | 3 | square photo img-12 (span 3, rows 3–4, `aspect-ratio: 1`, r0) · "three colours" (span 7) | — · 7rem | photo · plain |
    | 4 | "The appendix" (span 5) · "nobody reads" (span 4, magenta chip) | 6rem · 6rem | plain · magenta chip |
    | 5 | small three-line phrase "A demo / that runs / four minutes long" (span 3, 1.5rem) · "Slide 9." (span 6, white chip) · vertical chip "AGAIN" (span 2) | 1.5rem · 9.375rem (150px, tok(b) max) · 6rem | plain · white chip · magenta vertical |
  - Under the wall (same section, padding-top 96px, gutter 57.6px): Group grid `5fr 7fr`, gap 64px. Left: bracket label "[ The studio ]" (Figtree 500 0.8125rem, #B9B9C2) + Inter Tight 800 3rem/1 white "We rewrite decks. We don't decorate them." Right: narrative paragraphs §4.1 p1 and p2 (Figtree 400 1.125rem/1.7 #FFFFFF, max 40rem), then link "About the studio ›" (Figtree 600 1rem #FF7AB0, underline offset 4px) → /studio/.
- **<782px:** grid becomes `repeat(6, 1fr)`; every word cell spans 6 (full width) except small phrases (span 3) and the photo (span 3); sizes: 9rem → 3.5rem, 7rem → 3rem, 6rem → 2.5rem, 150px → 4rem; vertical chips become horizontal; `overflow-wrap: anywhere` only for de/fr. No word overflows 390px.
- **Do not weaken:** words at ≥6rem on desktop filling the full width; at least four solid chips (two magenta, two white) and two vertical chips on desktop; 6px gaps; the square photo inside the wall; no cards, icons or rounded corners in the wall.

### T3 — Giant grotesque wordmark set low-left, under / on the picture, with a tiny meta line and a scroll cue at right
- **Source:** kicets.com first screen (`ref/kicets-first.png`; stage-a). A full-bleed documentary photo; the studio name in a heavy neo-grotesque at ≈190px cap-height, white, set flush low-left with a 40px inset; top-right a tiny place · date · time line; bottom-right "Scroll to Content [↓]" in 11px.
- **Ours:**
  - **Hero (H1):** the wordmark "Mihon Studio" set **below the deck grid** (row: hero_text below-photo), low-left, Inter Tight 800, `font-size: clamp(4.25rem, 9.6vw, 9rem)`, line-height 0.82, letter-spacing −0.045em, #FFFFFF; meta line and scroll cue to its right (§3).
  - **Rehearsal band (H5):** the kicets composition proper — full-bleed parallax photo img-13, giant "Slide one, again." low-left Inter Tight 800 `clamp(4.25rem, 8.4vw, 8rem)`/0.86 white, top-right meta "Room 2 · Thursday 10:00 · Rehearsal 3 of 3" (Figtree 500 0.75rem, letter-spacing .04em), bottom-right "Scroll to method [↓]" (Figtree 500 0.75rem).
  - **Footer:** "Mihon Studio" again low-left at `clamp(4.25rem, 13vw, 12rem)`, with the place/hours meta top-right.
  - **Every inner page head ("grid head", below):** page word low-left under a three-tile photo strip.
- **Do not weaken:** wordmark flush left at the gutter, never centred; ≥9rem on desktop hero; one line on desktop; heavy grotesque (800), tight tracking; meta line tiny (≤0.8125rem) on the right. Never laid over the hero photos.

### S1 (support, not counted) — Film grain + arch halftone window + dashed concentric arcs
- Grain: `body::after { content: ""; position: fixed; inset: 0; pointer-events: none; z-index: 60; opacity: .09; mix-blend-mode: overlay; background: url("data:image/svg+xml,…feTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='2' stitchTiles='stitch'…") 0 0 / 180px 180px; }` (tok(a) fine grain over everything). Static. Off in print.
- Arch halftone window (hero arch tile, Studio head, Commission head): `border-radius: 999px 999px 0 0` (tok(d)); figure background #E11D6A; `img { filter: grayscale(1) contrast(1.35) brightness(1.08); mix-blend-mode: multiply; }`; `figure::after` halftone screen `background: radial-gradient(circle, rgba(23,23,27,.6) 0 1.1px, transparent 1.6px) 0 0 / 5px 5px; mix-blend-mode: multiply; pointer-events: none` (tok(e) halftone dot portrait in an arch). Result: a magenta duotone dot-screen picture.
- Dashed concentric arcs: inline SVG (aria-hidden) behind the hero grid, 5 circles centred on the arch tile centre, r = 250 / 330 / 410 / 490 / 570px, `stroke: #E11D6A; stroke-width: 2; stroke-dasharray: 14 10; opacity: .6; fill: none` (tok(f) lime 2px 14/10). Clipped by the hero (`overflow: clip`). Hidden <782px.
- Section head (all home sections after H2 and inner sections): word Inter Tight 800 **6.25rem/1.02**, letter-spacing −0.05em (tok(b) 100px/102px, −5px) white + bracket label "[ Case wall ]" Figtree 500 0.8125rem #B9B9C2 set on the word's baseline to its right (`ref/scroll-chroma-2700.png` "Works [ works ]"). <782px: 3.25rem, label under.

### Continuation into inner pages (each technique on ≥4 inner pages)
| Page | T1 crossing tapes | T2 chip wall / chips | T3 low-left wordmark (grid head) |
|---|---|---|---|
| Work | ✔ under the head (client names) | ✔ result chips on each case ("41 → 16 slides") | ✔ |
| Services | ✔ under the head (deliverables) | ✔ deliverables wall (each service name as a chip row) | ✔ |
| Method | — | ✔ step numbers as magenta chips 01–04 | ✔ |
| Fees | ✔ before the table ("Prices excl. tax ✦ 50% to start ✦ …") | ✔ "Excl. tax" white chip beside the table title | ✔ |
| Studio | ✔ between story and the wall | ✔ full "Why decks fail" wall (as H4, different words) + arch halftone portrait | ✔ |
| People | — | ✔ each name set in a chip (alternating magenta / white) in a ledger | ✔ |
| Commission | ✔ under the head ("Tue · Wed · Thu 10:00 and 15:00 ✦ …") | ✔ "One way in." chip title | ✔ (+ arch halftone tile) |
| Contact, Newsletter, Journal, post | — | ✔ page index chip | ✔ |

**Inner page head ("grid head", all pages):** charcoal #17171B + grain, padding `96px 20px 14px` (tok(c) hero 70/20/14 + header). Row 1: a three-tile photo strip, `display: grid; grid-template-columns: 1fr 1.2fr 1fr; gap: 12px; height: clamp(200px, 30svh, 280px)`, photos r0 object-fit cover (the middle tile arch-topped with the halftone treatment on Studio and Commission; plain on other pages); images per page in §5. Row 2 (margin-top 28px): grid `1fr 360px`: left page word Inter Tight 800 **`clamp(4.25rem, 8vw, 7.5rem)`/0.84**, −0.045em, white, low-left (h1); right: magenta chip with page index "03 / 10" (Inter Tight 800 1.25rem) + breadcrumb "Mihon Studio / Method" (Figtree 500 0.75rem #B9B9C2) + lede Figtree 400 1.125rem/1.6 white (≤30 words). <782px: strip shows two tiles (middle + left), height 180px; word 3.25rem; right column under it.

---

## Key visual concept

**(1) Reference first screen, story, signature motion.** Chromatica's first screen is an electric-blue field covered in film grain. A cream antique-serif greeting "Hello! I am MOYOKO" fills the screen in two giant lines (≈220px). In the centre stands an **arch-topped window** holding a **black dot-screen (halftone) photographic portrait**, so large that the giant letters overlap it. **Dashed lime concentric arcs** radiate from the portrait across the whole field. A **tilted handwritten note** ("Nice to meet you!", ≈−12°) sits beside the arch. A small Motion ON/OFF pill and a light serif nav sit at the top. Story: *a one-person studio introduces itself loudly — personality first, a picture of the person, then the work.* Signature motion: the headline lines are revealed by a line mask on load, blocks rise in with a 0.08s stagger, Lenis smooth scroll, and then the **two tilted tapes** cross the page and slide sideways before the works wall. Kicets adds the documentary photo with the studio's name set huge low-left and a tiny place/time line.

**(2) Our translation (pitch-deck design studio for Series A founders; same idea: a field of grain, a picture window in the middle with arcs radiating from it, a note in the margin, giant type, then the tapes).** The thing the studio makes is a deck in revision, so the first screen is **a film-grain grid of decks being rewritten**: printed slides pinned to a wall with magenta tabs, red-pen marks on a printout, a projector throwing a chart onto a dark wall, a stack of bound decks, a storyboard of slides laid on the floor. The row fixes product-grid / below-photo / logo-row, so the portrait-in-an-arch becomes the **centre tile of the grid, arch-topped, a founder rehearsing in front of the projected slide, as a magenta halftone**; the dashed arcs radiate from it behind the whole grid exactly as in the reference. The greeting becomes **"Mihon Studio" set giant and low-left below the grid** (kicets wordmark, chromatica scale), with a one-line statement and a tiny meta line at right. The handwritten "Nice to meet you!" becomes a **tilted revision note "v7 — cut slide 9"** on the arch's edge. The hero foot is the **logo row of six founders' wordmarks** (fictional, text-set) — "rounds we've designed for". At the fold the **two tapes cross** (T1) and slide sideways, listing the four rounds — then the case wall begins (results first). Same image type as the reference (photographs, one of them halftoned in an arch).

**(3) KV checklist (all six visible in the first screen at 1440×900; #1, #2, #3, #6 also at 390×844)**
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Electric-blue field with film grain over everything | Charcoal #17171B field + SVG film grain (opacity .09, overlay) over the whole page; photos themselves shot with 35mm grain | whole first screen | static grain | — |
| 2 | Arch-topped halftone portrait window in the centre | Centre tile of the deck grid, arch-topped (999px 999px 0 0), magenta duotone + 5px dot screen: a founder seen from behind rehearsing before a projected slide | grid centre column, spans both rows (x ≈ 584–856, y 88–520) | `sp-parallax` on the arch `figure` (`--sp-par: 8%`): the picture drifts inside the arch as you scroll | img-04 |
| 3 | Product/work pictures around it (works shown as screenshots further down; here: the scene of making) | Six film-grain tiles of decks in revision around the arch: pinned slide wall, laptop + red-pen pages, red-pen hand, projector beam, bound deck stack, floor storyboard | grid columns 1–2 and 4–5, two rows (y 88–520) | none (hero has no reveal); grid is static | img-01, img-02, img-03, img-05, img-06, img-07 |
| 4 | Dashed lime concentric arcs radiating from the portrait | Five dashed magenta circles (2px, 14/10 dash, .6 opacity) centred on the arch, behind the tiles, visible in the gaps, the margins and behind the wordmark | behind grid and wordmark, centred on the arch | static | — |
| 5 | Tilted handwritten "Nice to meet you!" beside the portrait | Revision note "v7 — cut slide 9" Figtree 700 italic 1.5rem white, rotated −10°, with a 2px magenta underline stroke, straddling the arch's left edge at 58% height | grid, arch left edge | none | (on img-04) |
| 6 | Giant greeting lines + kicets low-left wordmark | "Mihon Studio" Inter Tight 800 9rem/0.82 white, low-left **below** the grid (h1); right of it a 1.25rem statement, a micro meta line and "Scroll for cases ↓" | y 548–690, x 20–940 (wordmark) and x 1060–1420 (statement) | none | — |
| — | (hero_footer) founder voices / kicets meta | **Logo row:** label "Rounds we've designed for" + six fictional founders' wordmarks set in type (no images), hairline above | y 740–860, full width | none | — |
| — | (fold) tilted crossing tapes | T1 tapes start right under the logo row (top of H2 just under the fold at 1440×900; visible from 1280×1000 up) | H2 | `sp-marquee` | — |

The scene is mandatory: the seven hero pictures must be **decks in revision** (printed slides, red pen, projector, storyboards, bound copies, rehearsal). A generic office, laptop-only stock scene, team meeting or abstract tech picture is a fail. No text is laid over the hero photos (the note #5 is a small sticker straddling the arch edge only on ≥782px).

---

## 3. First-screen composition

**hero_composition: product-grid · hero_text: below-photo · hero_footer: logo-row · hero_fingerprint: product-grid/below-photo/logo-row**

- **product-grid:** block `mh-hero` = Group, background #17171B (+ grain), `position: relative; overflow: clip; padding: 88px 20px 14px` (tok(c) hero 70/20/14 + 18px for the 72px header that sits above it in flow — the header is not overlaid). Row 1 = Group `mh-grid`, `display: grid; grid-template-columns: 0.85fr 1fr 1.1fr 1fr 0.85fr; grid-template-rows: 1fr 1fr; gap: 12px; height: clamp(300px, calc(100svh - 470px), 432px); position: relative; z-index: 1`. Tiles are Image blocks (`figure`), r0, `object-fit: cover`, `width/height: 100%`:
  | Tile | Grid cell | Image | Notes |
  |---|---|---|---|
  | A | col 1, rows 1–2 | img-01 printed slides pinned to a wall, magenta tabs | tall |
  | B | col 2, row 1 | img-02 laptop + red-pen printouts on a desk | |
  | C | col 2, row 2 | img-03 hand marking a printed slide with a red pen | |
  | **Arch** | col 3, rows 1–2 | img-04 founder from behind before a projected slide | `mh-arch sp-parallax` (`--sp-par: 8%`), arch radius + magenta duotone + dot screen (S1); note #5 on its left edge |
  | D | col 4, row 1 | img-05 projector beam on a dark wall, chart shapes | |
  | E | col 4, row 2 | img-06 stack of bound printed decks, top-down, magenta tabs | |
  | F | col 5, rows 1–2 | img-07 slides laid out in a long row on the floor, top-down | tall |
  Behind the grid (z-index 0): the arcs SVG (S1), `position: absolute`, centred on the arch centre. Above each tile nothing; no captions in the hero.
- **below-photo:** Row 2 = Group `mh-hero__name`, margin-top 28px, `display: grid; grid-template-columns: 1fr 360px; align-items: end; column-gap: 40px`:
  - Left: **h1 "Mihon Studio"** (T3) Inter Tight 800, `clamp(4.25rem, 9.6vw, 9rem)`/0.82, −0.045em, #FFFFFF, one line, flush left at x 20.
  - Right (aligned to the wordmark baseline): statement paragraph Figtree 500 **1.25rem/1.45** #FFFFFF (≈22 words): "Pitch decks for Series A founders who are still presenting last year's slides. Four weeks, three rehearsals, one deck you can defend." Under it, meta line Figtree 500 0.75rem/1.6, letter-spacing .04em, #B9B9C2: "Linden Quay, Westmere · Est. 2019 · 4 rounds at a time" (kicets meta), then "Scroll for cases [↓]" same style, linking to `#work`.
  - The wordmark and statement sit on the charcoal field only, never over a photo.
- **logo-row:** Row 3 = Group `mh-logos`, margin-top 40px, border-top 1px rgba(255,255,255,.35) (tok(d) hairline), padding 20px 0 6px, `display: grid; grid-template-columns: 200px repeat(6, 1fr); align-items: center`. First cell label "Rounds we've designed for" Figtree 500 0.75rem #B9B9C2. Then six fictional founders' wordmarks, **set in type, not images**, each a paragraph in white at 78% opacity, centred in its cell, height ≤40px, each with its own type treatment (all fictional, §8):
  1. "Kestrel Grid" — Inter Tight 800 1.375rem, −0.03em
  2. "fernwood dx" — Figtree 300 1.5rem lowercase, +0.02em
  3. "TALLYLINE" — Inter Tight 600 1rem caps, +0.22em
  4. "Ondine/Labs" — Figtree 800 1.375rem, slash in #FF7AB0
  5. "Brightmoor Air" — Figtree 600 italic 1.375rem
  6. "QUILLSEY" — Inter Tight 800 1.125rem caps, +0.08em, inside a 1px white outline box padding 2px 8px
  No marquee here (static row).
- **Centered header (nav: centered; one menu only):** in flow above the hero, height 72px, background #17171B, padding 0 20px, `display: grid; grid-template-columns: 1fr auto 1fr; align-items: center`. Left: site title "Mihon Studio" Inter Tight 800 1.125rem −0.02em white + "Pitch decks" Figtree 500 0.75rem #FF7AB0 after it (chromatica "Chromatica Design" pattern). **Centre: one Navigation block** — Work · Services · Method · Fees · Studio · Journal · Contact (Figtree 500 1rem white, gap 32px; current item: 8px #E11D6A dot before it, tok(f) "● Contact"). Right: pill **"Commission a deck"** (height 40px, padding 0 20px, radius 999px, background #E11D6A, text #FFFFFF Figtree 700 0.875rem) → /commission/ — this is a header link to the single commission page, not a second commission block. Sticky: no. Same header on every page. <1100px: nav collapses to the overlay menu toggle (centre column shows the site title instead, left empty).
- **Vertical budget 1440×900:** header 0–72; hero padding to 88; grid 88–520; wordmark row 548–666; logo row 706–766 (+ padding to ≈780); H2 tapes begin ≈790 — the magenta tape's upper edge shows at the fold ✔. All six KV items above the fold.
- **1280×800:** grid height `calc(100svh − 470px)` = 330px; wordmark 9.6vw = 123px; logo row 56px → ends ≈ 760 ✔.
- **Mobile 390×844 (in flow, nothing absolute over text, no vertical text):** header 64px (site title left, menu toggle right, the "Commission" pill hidden <600px — it is in the menu). Hero padding 76px 16px 0. Grid becomes `grid-template-columns: 1fr 1.25fr 1fr; grid-template-rows: 1fr 1fr; height: 300px; gap: 8px`: B (col 1 row 1), C (col 1 row 2), **arch** (col 2, rows 1–2), D (col 3 row 1), E (col 3 row 2); tiles A and F hidden <782px; arcs and the revision note hidden <782px; parallax kept on the arch at `--sp-par: 6%`. Then the wordmark on **two lines** "Mihon / Studio" Inter Tight 800 **4.25rem/0.84** (margin-top 20px), statement 1.0625rem/1.5, meta line; then logo row as a 3×2 grid (label on its own line above, wordmarks scaled to 0.875–1rem). h1 + statement visible within 844px; logo row starts in view.
- **First-screen saturated share (vivid, ≤55%):** arch magenta duotone ≈10%, arcs ≈1%, header pill + dots ≈0.5%, magenta tabs / gel light inside photos ≈3–8% → expected **15–22%**. `scripts/check-first-screen.py` must report ≤55%. If it reports <8% the arch duotone is missing — fix the arch, not the cap.

---

## 4. Home blocks (order fixed)

| # | Block (pattern slug) | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 0 | header | centered nav, one menu | §3 | — | — |
| H1 | hero | the studio, KV | product-grid / below-photo / logo-row (§3) | img-01, img-02, img-03, img-04, img-05, img-06, img-07 | h1 + statement (22 words) + meta + 6 wordmarks |
| H2 | tapes-rounds | T1 at the fold; lists the four rounds | §1 T1 (H2 texts) | — | 2 tape lines |
| H3 | case-wall (id `work`) | **results first**: four Series A decks | charcoal, padding 172.8px 57.6px (tok(c)). Section head "Rounds [ Case wall ]". Filter-style row (tok(d), `ref/scroll-chroma-3600.png`): a magenta pill "All rounds (4)" (radius 999px, Figtree 600 0.9375rem, bg #E11D6A, white) → /work/, then plain text "Climate (1) · Health (1) · Fintech (1) · Devtools (1)" Figtree 500 0.9375rem white 80%, then a 1px hairline rgba(255,255,255,.35) full width; under it "Four of 64 decks since 2019" Figtree 400 0.875rem #B9B9C2. **Wall:** `display: grid; grid-template-columns: 1fr 1fr; column-gap: 24px; row-gap: 96px`, the right column offset `margin-top: 160px` (tok(c) works grid 2 cols, 160px offset; right column = cases 2 and 4). Each case = Group `mh-case sp-reveal sp-reveal--up`: photo 1.6:1 r0 (tok(e)); on the photo's top-left corner (inside, 16px inset) a **magenta chip** with the result in figures (Inter Tight 800 1.5rem white, e.g. "41 → 16 slides") — T2; title Figtree 600 1.75rem/1.3 white (client + deck), client line Figtree 400 1rem #B9B9C2 (sector · round · year), 1px hairline rgba(255,255,255,.35) margin 20px 0, result sentence Figtree 400 1rem/1.7 white (≈30 words, §8), category tag Figtree 500 0.8125rem #FF7AB0. Whole card links to /work/#<slug>. Under the wall, right-aligned link "See every round on the case wall ›" Figtree 600 1rem #FF7AB0. | img-08, img-09, img-10, img-11 | 4 × (title + line + 30 words + chip) |
| H4 | word-wall | what founders bring us + who we are | T2 (§1) wall, then studio intro grid (statement + p1, p2) | img-12 | wall ≈30 words + statement 7 + ≈130 words |
| H5 | rehearsal-band | the room where the deck gets defended (kicets composition) | full-bleed Group `mh-band sp-parallax` (`--sp-par: 10%`), `height: min(100svh, 900px); min-height: 560px; position: relative; overflow: clip`; moving layer = `figure>img` img-13 (cover); a static gradient overlay `linear-gradient(180deg, rgba(23,23,27,.2) 0%, rgba(23,23,27,0) 40%, rgba(23,23,27,.65) 100%)` as a sibling **outside** the moving layer; foreground grid (3 rows, in flow, padding 20px 40px 24px): top-right meta "Room 2 · Thursday 10:00 · Rehearsal 3 of 3" (Figtree 500 0.75rem, .04em, white); bottom-left giant "Slide one, again." (T3, Inter Tight 800 `clamp(4.25rem, 8.4vw, 8rem)`/0.86, −0.045em, white, max 2 lines); bottom-right "Scroll to method [↓]" → #method (Figtree 500 0.75rem white). | img-13 | 3 lines |
| H6 | method (id `method`) | how a round gets made; the people | **white band** #FFFFFF, text #17171B, padding 172.8px 57.6px. Section head "Method [ Four weeks ]" in #17171B. Grid `5fr 7fr`, gap 64px: left photo img-14 (3:4, r0) with, under it, a caption line "Noor Haddad and Julian Brandt at the slide wall" Figtree 400 0.875rem #5A5A66; right: narrative p3 (Figtree 400 1.125rem/1.7, max 38rem), then **four ruled rows** (not cards, not a vertical timeline: one row each, 1px #17171B at 20% rules): magenta chip "01" (Inter Tight 800 1.25rem, white on #E11D6A, padding 4px 10px) · step name Inter Tight 800 1.75rem · duration right-aligned Figtree 600 0.9375rem `white-space: nowrap` · one line description (Figtree 400 1rem/1.6) under. Rows wrapped in `sp-stagger`, each row `sp-reveal sp-reveal--up`. Then a people line: "Seven people. Noor Haddad, Julian Brandt, Adaeze Okoro, Tomasz Nowak, Camila Reyes, Hugo Lefèvre, Priya Raman." Figtree 500 1rem, names #17171B, link "Meet the studio ›" #B0124F → /people/. | img-14 | ≈80 words + 4 rows + people line |
| H7 | tapes-services | T1 again, services list | §1 T1 (H7 texts) | — | 2 tape lines |
| H8 | fees | what it costs | charcoal, padding 172.8px 57.6px. Section head "Fees [ 2026 ]". **Price list** full container width (1324.8px at 1440): 4 rows from §8 (Deck audit, Series A deck rewrite, Full round kit, Rehearsal day), each row `display: grid; grid-template-columns: 1fr auto` — left: service Inter Tight 800 2rem white + one line Figtree 400 1rem #B9B9C2; right: price Inter Tight 800 2rem white, `white-space: nowrap; text-align: right`; rows separated by 1px rgba(255,255,255,.35). White chip "Excl. tax" (Inter Tight 800 1rem) beside the section label. Note under: "Payment 50% on start, 50% on delivery of final files. Market & metrics slides and demo films are priced on the Fees page." Figtree 0.9375rem #B9B9C2; link "All fees ›" #FF7AB0 → /fees/. No buttons. No reveal. | — | 4 rows + 2 lines |
| H9 | commission (id `commission`) | **the single way to commission the round** | charcoal, padding 172.8px 57.6px 120px. A chip-word composition (T2) on a 12-col grid, gap 6px: row 1 "Commission" (span 8, Inter Tight 800 9rem, plain white) + vertical magenta chip "ROUND" (span 2, rows 1–2, ≥1024px) ; row 2 "the round." (span 8, 9rem, magenta chip). Under it (margin-top 56px) grid `7fr 5fr`, gap 64px: left narrative p4 (Figtree 1.125rem/1.7 white) + three short lines with 1px rules: "Start with a 90-minute deck audit — $1,200, credited if you commission within 30 days" / "Audits Tue, Wed, Thu at 10:00 and 15:00 (studio or video)" / "We reply within 2 working days"; right: **the one solid CTA on the page** — white pill "Commission a deck" (height 64px, padding 0 36px, radius 999px, bg #FFFFFF, text #17171B Figtree 800 1.125rem; hover bg #E11D6A text #FFFFFF, 150ms) → /commission/, and under it "or write to commission@mihon-studio.example" Figtree 0.875rem #B9B9C2. No reveal on this block. | — | ≈90 words |
| H10 | notes + letter | proof of activity; fortnightly letter | charcoal, padding 0 57.6px 172.8px. Section head "Notes [ Journal ]". Grid `7fr 5fr`, gap 64px. Left: three dated rows in `sp-stagger`, each `sp-reveal sp-reveal--up` (1px rgba(255,255,255,.35) rules, padding 24px 0): date Figtree 500 0.8125rem #B9B9C2 (width 120px) · category #FF7AB0 0.8125rem · title Inter Tight 800 1.5rem/1.2 white, linked (§5 posts). Right: Group `mh-letter` (background #222228, border 1px rgba(255,255,255,.35), padding 40px, r0): white chip "The Redline" (Inter Tight 800 2rem) + line "Every other Tuesday: one slide from a real round, what was wrong with it, and the rewrite." (Figtree 1rem white) + **newsletter form slot** (§12, dark tokens). No reveal on the letter panel. | — | 3 titles + 20 words |
| F | footer | address, hours, links | background #0B0B0E (tok(a) dark contact band #050910 → +3% lightness), padding 72px 57.6px 14px (tok(c)). Row 1: kicets meta top-right "Linden Quay, Westmere · Mon–Fri 09:00–18:00" Figtree 500 0.75rem white. Row 2: four columns Figtree 0.9375rem/1.8 white (address; hours; links Work, Services, Method, Fees, Studio, People, Journal, Newsletter, Commission, Contact; emails + phone). Row 3: giant wordmark "Mihon Studio" low-left (T3) Inter Tight 800 `clamp(4.25rem, 13vw, 12rem)`/0.8, −0.05em, white, aria-hidden duplicate. Bottom line 0.75rem #B9B9C2 "© Mihon Studio · Linden Quay, Westmere". | — | — |

**Photo positions on home: 14** (img-01 … img-14; ≥8 ✔), all distinct, none repeated on the page.
**Home words (en):** H1 ≈40 + H3 4×≈45 + H4 ≈170 + H5 ≈15 + H6 ≈130 + H8 ≈70 + H9 ≈110 + H10 ≈40 ≈ 755 (≥250 ✔; H4 p1–p2 + H6 p3 + H9 p4 = 4 narrative paragraphs ✔).

### 4.1 Narrative paragraphs (draft; rewrite freely, keep the facts)
1. (H4) "Mihon Studio opened in 2019 on Linden Quay, Westmere, to do one thing: rewrite pitch decks for founders raising a Series A. Most of them arrive with last year's seed deck stretched to 40 slides, three versions of the market slide and a demo that runs long."
2. (H4) "We take it back to the story first — what a partner has to believe by slide 6, and what they will ask on slide 9 — and only then design. We work on no more than four rounds at a time, so the people who write your deck are in the room when you rehearse it."
3. (H6) "A round takes four weeks. We start with a 90-minute audit of the deck you have. In week one the storyline goes up on the slide wall as paper; in weeks two and three we design and rebuild the numbers; in week four we rehearse it with you three times, with the questions a partner will ask."
4. (H9) "There is one way to start: book a deck audit. Send the deck you are presenting now and the date of your first partner meeting. Noor or Julian goes through it with you for 90 minutes and you leave with a marked-up PDF, a slide order and a fixed quote for the round."

### 4.2 Comparison with recent homes (structure must not repeat)
| Theme | Home order |
|---|---|
| Tsuzuri Partners | hero → band → audit → cycle → proof → fees → notes → inbox |
| Mondou Academy | hero → band → why → labs → mentors → outcomes → seats → fees → faq → waitlist → close |
| Keisho Advisors | hero → dock → question → advisers → cases → milestones → fees → briefing → notes → close |
| Zusetsu Studio | hero → specimen → services → case-stage → case-wall → process-band → people → fees → letter → commission → notes |
| (same row type) Omote Studio | bracketed collage hero beside headline + stats → pinned turntable case stages → interlude disc → paper studio band → stacking flap services → booking frame → notes + letter |
| **Mihon Studio** | **arch-centred deck grid hero + wordmark below + founders' logo row → crossing tapes → two-column offset case wall → chip-box word wall + studio intro → full-bleed rehearsal band (parallax, low-left word) → white method band (four ruled rows) → crossing tapes → full-width price list → chip-word commission (one CTA) → notes + letter → giant-wordmark footer** |

Why not alike: Mihon is the only one whose cases come **immediately** after the hero (results first; Zusetsu puts specimen and services before its case wall, Keisho puts cases fifth); none of the recent homes uses crossing tilted tapes, a chip-box word wall, an arch halftone tile in a photo grid or a logo row of founders' wordmarks; the cases are a two-column offset wall of 1.6:1 photos with result chips, not pinned stages (Omote), a case-stage (Zusetsu) or proof rows (Tsuzuri); process is four ruled rows in a white band, not a cycle diagram (Tsuzuri), milestones (Keisho) or a process band (Zusetsu); there is no FAQ, team grid, timeline, stats row, dashboard or seat counter.

---

## 5. Inner pages (10 pages + Journal list + 1 post; main menu 7 + "Commission a deck" pill, footer the rest)

All pages use the grid head (§1). Images: head strip (3) · body; no image repeats within a page.

| Page | Slug | Key content | Techniques | Images (head strip · body) | Form |
|---|---|---|---|---|---|
| Work | work | the four rounds as long reads (≈220 words each): the deck they arrived with (slides, length), what a partner had to believe, storyline (slide order before/after), the market and metrics slides, rehearsal notes, what was used where (meetings, data room), lead designer; result chip per case. Then "More rounds" — 8 further fictional clients as a ledger (client · sector · year) | head; T1 tapes (client names); T2 result chips on each case photo | img-02, img-04, img-06 · img-08, img-09, img-10, img-11 | — |
| Services | services | six services (§8 price list) each: who it is for, what you get (deliverables list), how long, price line `nowrap`; then a deliverables wall (T2: "Deck ✦ Send-ahead PDF ✦ Data-room cover ✦ One-page memo ✦ Demo film ✦ Speaker notes" as chips) | head; T1; T2 wall | img-01, img-18, img-05 · img-17, img-10 | — |
| Method | method | the four steps in depth (what happens, who leads, how long, what you receive, what we need from you), each step a section with a magenta chip number and a photo; "What to send before the audit" list; rehearsal rules (three run-throughs, partner questions, a timer) | head; T2 chips 01–04 | img-03, img-14, img-07 · img-15, img-17, img-16, img-13 | — |
| Fees | fees | **price table** (§8, 6 rows, 3 columns Service · Unit · Price); "Excl. tax" white chip; payment terms (50/50); what is not included (printing, translation, video voice talent, travel outside Westmere); audit fee credited within 30 days; how quotes work | head; T1 tapes ("Prices excl. tax ✦ 50% on start ✦ 50% on delivery ✦ Audit credited within 30 days ✦"); T2 chip | img-06, img-12, img-01 · img-17 | — |
| Studio | studio | founded 2019 by Noor Haddad; the name (mihon = the printer's sample sheet); the slide wall; why only Series A; four rounds at a time; a day at the studio (§8); the "Why decks fail" word wall (T2, different words: "Slide 9", "Too many logos", "TAM", "Appendix", "The ask", vertical "AGAIN") | head (middle tile arch halftone img-16); T1; T2 wall | img-15, img-16 (arch), img-05 · img-12, img-14 | — |
| People | people | 7 named people (§8) as a ledger: each name in a chip (alternating magenta / white), role, two lines on what they own and which rounds they led — **not a team grid**, no portraits per person; one studio photo | head; T2 chips | img-14, img-15, img-03 · img-16 | — |
| Commission | commission | the deck audit: what it is (90 min, studio or video), what to send (deck, date of first partner meeting, last round's investor list optional), slots (Tue/Wed/Thu 10:00 and 15:00), $1,200 credited within 30 days, reply within 2 working days, then what a round costs (link to Fees); **booking form slot** | head (middle tile arch halftone img-04); T1 tapes (slots); T2 title chips "One way in." | img-13, img-04 (arch), img-02 · img-16 | contact slot + mailto fallback (commission@) |
| Contact | contact | address, studio hours, phone, two emails, how to find us (Westmere Line tram to Linden Quay, 3 min walk; bike racks in the courtyard), visits by appointment; **contact form slot** | head; T2 index chip | img-15, img-07, img-05 · img-18 | contact slot + mailto fallback (studio@) |
| Newsletter | newsletter | "The Redline": what each letter contains (one real slide, what was wrong, the rewrite), cadence (every other Tuesday, 08:00 Westmere time), a sample outline, privacy line; **newsletter slot** on the white band variant | head; T2 chip | img-12, img-03, img-06 · — | newsletter slot |
| Journal | journal | posts list (role `posts`) — dated rows as H10 on charcoal | head (strip img-01, img-05, img-07) | — | — |
| Post | why-slide-nine | "Why slide 9 is always the problem" — category Storyline; tags market-slide, rehearsal | head (strip img-03, img-12, img-02) | body img-18 | — |

theme-meta `pages`: home, about (→ studio), news (→ journal), article (→ post), category (Storyline), tag (market-slide), newsletter (→ newsletter page), contact (→ contact page). ≥9 reachable pages ✔. Extra posts (short, dated): 2026-11-24 Rehearsal "Three run-throughs, not five"; 2026-11-10 Numbers "One chart per claim"; 2026-10-27 Storyline (the main post). Categories: Storyline, Numbers, Rehearsal. Tags: market-slide, rehearsal, data-room, demo-film.

---

## 6. Colour (reference relation and proportions kept; hues moved to the row's magenta-on-charcoal — reason below)

| Role | Hex | Share (first screen / page) | Source token |
|---|---|---|---|
| Field (page, hero, heads, wall, fees, commission) | **#17171B** charcoal | ~55% / ~60% | tok(a) field role (electric blue `#3A86D8`→`#182C86`, ~70%) → row "on charcoal" |
| Grain overlay | SVG noise, opacity .09, overlay | all | tok(a)(e) fine grain over everything |
| **Signal magenta** (arch duotone, arcs, chips, tape 1, nav dot, header pill, price-free accents) | **#E11D6A** | ~15% / ~12% | tok(a) lime accent role ~12%; row hex unchanged |
| Text / tape 2 / white chips / white band | **#FFFFFF** | ~22% / ~20% | tok(a) cream `#F4ECDC` text role → row "white" (no beige) |
| Pink tint (small text links, accents on charcoal) | **#FF7AB0** | ~1% / ~2% | stage-a tint; for ≥4.5:1 small text on charcoal |
| Soft grey (labels, meta, captions on charcoal) | **#B9B9C2** | ~3% / ~4% | stage-a |
| Deep magenta (links/small text on white band) | **#B0124F** | 0% / <1% | row hex −10% lightness for small text on white |
| Grey on white band (captions) | #5A5A66 | 0% / <1% | — |
| Letter panel | #222228 | 0% / ~2% | field +4% lightness |
| Footer band | **#0B0B0E** | 0% / ~4% | tok(a) dark contact band `#050910` (+3% lightness) |
| Hairlines on charcoal | rgba(255,255,255,.35) | lines | tok(d) `rgba(244,236,220,.35)` |
| Photos | film grain, lifted blacks, neutral room tones with magenta gel accents | ~40% first screen | stage-a photo style |

**Why not the reference blue/lime/cream:** the design-plan row fixes the palette ("vivid — magenta / white on charcoal", hex #E11D6A); blue/lime is the reference's own identity. We keep the relation exactly: **one flat dominant field + grain, one loud signal colour used for chips/tapes/arcs at ~12–15%, one light colour for type and the second tape, a near-black closing band** — and the chromatica ratio field 70 / light 12 / accent 12 / near-black 6 becomes 55–60 / 20–22 / 12–15 / 4–6. The white band (H6, Newsletter form band) replaces chromatica's lighter-blue works field as the one change of ground.
**Contrast:** #FFFFFF on #17171B 17.6:1 ✔; #FFFFFF on #E11D6A 4.6:1 ✔ (chips, pill, tape 1); #17171B on #FFFFFF 17.6:1 ✔; #FF7AB0 on #17171B 7.4:1 ✔; #B9B9C2 on #17171B ≈9.1:1 ✔; #B0124F on #FFFFFF 7.0:1 ✔; #E11D6A on #17171B 3.9:1 → only for shapes, arcs, ≥2rem chip numerals — never small text; never #17171B text on #E11D6A.
**First-screen saturated share ≤55%** (vivid); expected 15–22%. Do not fill whole sections with magenta; the largest magenta surfaces are the arch tile, the tape and single chips.

---

## 7. Type (font_direction: sans)

- **Latin display:** **Inter Tight** (800, 700, 600) — the grotesque for the wordmark, section words, word wall, tapes-free headings (kicets wordmark, chromatica wall weight). **Latin body / UI / labels / tapes:** **Figtree** (variable 300–900, roman + italic). Both self-hosted woff2 in `assets/fonts/`, declared in theme.json `settings.typography.fontFamilies` with `fontFace` (editor iframe and front end load the same files), OFL, listed in theme-meta `fonts[].files` + `licenseFile`, named in readme.txt. No serif anywhere; no third family (the revision note is Figtree 700 italic).
- **CJK (gothic sans, not mincho serif):** **Noto Sans TC** (zh-TW subset) and **Noto Sans JP** (ja subset), weights 400 and 700, subset woff2 declared in theme.json fontFace. zh-TW headings and the word wall use Noto Sans TC; zh-TW body uses system Traditional Chinese faces (PingFang TC, Microsoft JhengHei), not the bundled display face. Japanese headings and body use Noto Sans JP. No Japanese font in the zh stack and vice versa. style.css uses `:lang(` rules → copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once` it so the editor gets the same lang class.
- **Stacks:**
  - display en/fr/de: `"Inter Tight", "Inter", "Helvetica Neue", Arial, sans-serif`
  - body en/fr/de: `"Figtree", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif`
  - `:root:lang(zh)` display: `"Inter Tight", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`; body: `"Figtree", "PingFang TC", "Microsoft JhengHei", sans-serif`
  - `:root:lang(ja)` display: `"Inter Tight", "Noto Sans JP", "Hiragino Sans", "Yu Gothic", sans-serif`; body: `"Figtree", "Noto Sans JP", "Hiragino Sans", "Yu Gothic", sans-serif`
- **Scale** (16px root; source token in brackets):
  | Use | Size / weight / line-height / tracking |
  |---|---|
  | Word wall max cell | **9.375rem (150px)** / 800 / 0.92 / −0.04em [tok(b) wall 90–150px]; 390: 4rem |
  | Hero wordmark h1 (theme.json `huge`) | **clamp(4.25rem, 9.6vw, 9rem)** / 800 / 0.82 / −0.045em [tok(b) hero words ~220px, kicets wordmark] — largest ≥4.25rem ✔; 390: 4.25rem two lines |
  | Footer wordmark | clamp(4.25rem, 13vw, 12rem) / 800 / 0.8 / −0.05em |
  | Commission words, wall large | 9rem / 800 / 0.92 / −0.04em; 390: 3.5rem |
  | Rehearsal band word | clamp(4.25rem, 8.4vw, 8rem) / 800 / 0.86; 390: 3rem |
  | Inner page word (h1) | clamp(4.25rem, 8vw, 7.5rem) / 800 / 0.84; 390: 3.25rem |
  | Section word (theme.json `xx-large`) | **6.25rem** / 800 / 1.02 / −0.05em [tok(b) 100px / 102px / −5px]; 390: 3.25rem |
  | Wall medium cells | 6–7rem / 800 / 0.92 |
  | Case title | 1.75rem / 600 / 1.3 (Figtree) |
  | Price row / step name | 2rem / 800 / 1.15 (Inter Tight); 390: 1.375rem |
  | Tape text | 1.75rem (28px) / 700 / 1 (Figtree) [tok(f) 28px]; 390: 1.125rem |
  | Hero statement | 1.25rem / 500 / 1.45 (Figtree) |
  | Body | Figtree 1.125rem (lead) / 1rem / 400 / 1.7 [tok(b) body 16px] |
  | Labels, meta, brackets | Figtree 0.75–0.8125rem / 500 / 1.6 / .04em [tok(b) 11px micro + .88px; raised to 12–13px] |
  | Nav | Figtree 1rem / 500 [tok(b) nav 19px display → 16px] |
  | Revision note | Figtree 1.5rem / 700 italic, −10° [tok(b) Caveat 40px −12°] |
- **zh-TW / ja:** display sizes ×0.75 (wordmark and footer wordmark stay Latin "Mihon Studio" in all languages); body line-height 1.85; word wall phrases are rewritten locally (not literal) and set in Noto Sans TC/JP 900 — this is exactly the reference wall's gothic, so keep chips and vertical chips (vertical chips in zh/ja use real `writing-mode: vertical-rl` upright CJK, desktop only); letter-spacing on CJK 0 (no negative tracking). **fr / de:** `hyphens: auto` on body and headings; section words and wall cells `overflow-wrap: anywhere` <782px; German wall phrases kept ≤14 characters per cell.

---

## 8. Fixed facts (brand.md must match; identical in every language)

- **Name / place:** Mihon Studio — pitch-deck design studio for Series A founders. 3rd floor, 14 Linden Quay, Westmere (fictional city). Founded **2019** by Noor Haddad. **7** people. **64** Series A decks since 2019. Never more than **4** rounds in the studio at once. One round = **4 weeks**, **3** rehearsals.
- **Hours:** studio Mon–Fri 09:00–18:00; deck audits Tue, Wed, Thu at 10:00 and 15:00 (studio or video call); visits by appointment; closed weekends and public holidays. Replies within **2 working days**.
- **A day at the studio (brand.md "day"):** 09:00 stand-up at the slide wall; 09:30–12:30 storyline and slide order on paper; 13:30 design and numbers; 15:00 audit or rehearsal slot; 17:30 the day's slides printed and pinned to the wall.
- **Method (4 steps; home H6, Method page):** 01 **Audit** — 90 minutes (we mark up the deck you have; you get a slide order and a fixed quote) · 02 **Storyline** — week 1 (the story on paper on the slide wall; what a partner must believe by slide 6) · 03 **Design & numbers** — weeks 2–3 (design, market and metrics slides rebuilt; two rounds of edits) · 04 **Rehearsal** — week 4 (three run-throughs with partner questions, speaker notes, send-ahead PDF).
- **Price list (6 rows; USD, excl. tax; printing, translation, voice talent and travel outside Westmere not included):**
  | Service | Unit | Price |
  |---|---|---|
  | Deck audit (90 minutes + marked-up PDF) | one-off | $1,200 |
  | Series A deck rewrite (12–18 slides, two rounds of edits) | per deck | from $14,000 |
  | Full round kit (deck + send-ahead PDF + data-room cover + one-page memo) | per round | from $24,000 |
  | Market & metrics slides (up to 6 charts) | per set | from $5,500 |
  | Rehearsal day (half-day, three run-throughs) | per day | $2,400 |
  | Demo film (60–90 seconds, screen + voice) | per film | from $7,800 |
  The audit fee is credited against any round commissioned within **30 days**. Payment: **50%** on start, **50%** on delivery of final files. Home H8 shows rows 1, 2, 3, 5; H9 shows $1,200.
- **People (7):** Noor Haddad — founder, deck director; Julian Brandt — narrative lead (story and slide order); Adaeze Okoro — information designer (market and metrics slides); Tomasz Nowak — presentation designer; Camila Reyes — rehearsal coach; Hugo Lefèvre — motion and demo films; Priya Raman — studio producer and bookings.
- **Cases (4; home H3 and Work; all clients fictional):**
  1. **Kestrel Grid** — battery-storage software for municipal grids · Climate · Series A deck · 2025 · chip **"41 → 16 slides"** · lead Julian Brandt. Result: "Forty-one slides became sixteen, with the grid-operator pilot moved to slide 4. The same deck was used in 22 partner meetings over six weeks."
  2. **Fernwood Diagnostics** — at-home kidney test · Health · Series A deck · 2025 · chip **"33 → 14 slides"** · lead Adaeze Okoro. Result: "The market slide was rebuilt from three charts into one, and the clinical-study page now fits on a single slide with its sources in the appendix."
  3. **Tallyline** — payroll for seasonal workforces · Fintech · Series A deck + demo film · 2026 · chip **"90-second demo"** · lead Hugo Lefèvre. Result: "A four-minute live demo became a 90-second film that runs on slide 7, so the meeting stays on the numbers instead of the wifi."
  4. **Ondine Labs** — open-source observability for edge devices · Devtools · Series A deck + data-room cover · 2026 · chip **"52 → 18 slides"** · lead Tomasz Nowak. Result: "Fifty-two slides became eighteen and a 22-page appendix; the community metrics moved from the appendix to slide 5."
- **Founders' wordmarks (hero logo row, fictional, text-set):** Kestrel Grid · fernwood dx · TALLYLINE · Ondine/Labs · Brightmoor Air · QUILLSEY.
- **More rounds (Work ledger, 8, fictional):** Brightmoor Air (climate, 2024) · Quillsey (consumer, 2024) · Saltmarch Robotics (industrial, 2023) · Pemberly Health (health, 2023) · Arkwell Pay (fintech, 2022) · Lumen Hollow (devtools, 2022) · Thistle Freight (logistics, 2021) · Corriemoor Foods (food, 2020).
- **Contact:** studio@mihon-studio.example (Contact fallback, newsletter fallback); commission@mihon-studio.example (Commission page fallback, H9 line); +00 20 7946 0842. Westmere Line tram to Linden Quay, 3 minutes on foot.
- **Newsletter:** "The Redline", every other Tuesday at 08:00 (Westmere time).

---

## 9. Scroll effects & parallax

Three sp effect families on the home page (limit 3): **parallax**, **reveal-up + stagger**, **marquee**. No sp-count. Set in style.css (CSS variables only; sp-scroll files copied unchanged): `.sp-reveal { --sp-dist: 30px; --sp-dur: .7s; --sp-ease: cubic-bezier(.16,1,.3,1); }` (tok(g): translateY 48px capped to 30px, 0.7s, cubic-bezier(.16,1,.3,1)).

| Effect | sp-* class | Block | Source (reference) | Trigger / time / easing |
|---|---|---|---|---|
| **Parallax — rehearsal band** (primary) | `sp-parallax` on `mh-band`, `--sp-par: 10%`; moving layer `figure>img` img-13; the gradient overlay and all text are siblings outside the layer | H5 | kicets full-bleed photo + chromatica's smooth Lenis scroll feel (stage-a row 6: sp-parallax on a full-bleed band, 8%) — the photo moves slower than the giant word | CSS scroll-driven `animation-timeline: view()`, sp-scroll.js IO fallback; linear; **mobile kept at `--sp-par: 7%`** |
| **Parallax — hero arch** | `sp-parallax` on the arch figure, `--sp-par: 8%` (mobile 6%); the note and arcs outside the layer | H1 | chromatica portrait in the arch drifting under the giant type as the page moves | same |
| Reveal up + stagger | `sp-reveal sp-reveal--up` on each of the 4 case cards (H3; the right column's offset makes them arrive in a zig-zag); `sp-stagger` on the H4 wall grid with `sp-reveal sp-reveal--up` on each word cell (not on the photo); `sp-stagger` on H6 method rows and H10 notes rows | H3, H4, H6, H10 (Work cases, Studio wall, Method steps the same) | chromatica `.rv`: IO rootMargin `0 0 -10% 0`, threshold .05, 48px rise, stagger 0.08s, `cubic-bezier(.16,1,.3,1)` (tok(g)) | IO (sp-scroll), .7s, `--sp-ease` above, 30px; stagger .12s (sp default) |
| Marquee | `sp-marquee` inside each tape (two identical child groups, second `aria-hidden`) | H2, H7 (Work, Services, Fees, Studio, Commission) | chromatica tilted tape marquees (`ref/scroll-chroma-2700.png`, tok(g)) | continuous, 30s linear (magenta), 40s reverse (white); static under reduced motion / `?sp-static` |

- **No reveal** in the hero (H1), the tapes, the rehearsal band text, the price list (H8), the commission block (H9), the letter panel and any form, legal text. Not on horizontal-scroller children.
- Count of `.sp-reveal` on home: 4 + ≈16 wall cells + 4 + 3 ≈ 27 elements in 4 of 11 blocks (≤60% of blocks ✔).
- Lenis smooth scroll and the hero line mask are **not** used (no libraries, no scroll listeners; hero gets no reveal).
- Verify with `check-parallax.mjs` (≥6px layer offset desktop and mobile, ≤1px under reduced motion; ≥3 reveals hidden before entering, back in place after; nothing transparent at the bottom).

---

## 10. Images (18; one STYLE for all)

**Imagery: photo** (stage-a IMAGERY = photo → film-grain documentary photography; the reference's own pictures are photographs, one of them halftoned).

STYLE: `Documentary photograph shot on 35mm film, visible fine film grain, slightly lifted blacks, soft natural window light mixed with one magenta gel accent light, pitch-deck design studio for startup founders, printed presentation slides with abstract shapes and simple charts only, red pen marks, magenta sticky tabs, projectors, paper storyboards, modern international studio and meeting rooms, neutral charcoal, white and grey tones with small magenta accents, candid unposed moments, diverse adults, faces turned away or out of focus, natural hands, 35mm lens, no readable text, no letters, no numbers, no words on any slide, screen or paper, no logos, no brand marks, no Japanese elements.`

| id | Subject / composition | Ratio / px | Used on (★ = home) |
|---|---|---|---|
| img-01 | **KV tile A:** a wall of printed slides pinned in a grid, three magenta sticky tabs, a hand pinning one more; vertical | 2:3, 1000×1500 | ★ H1 tile A; Services head; Fees head; Journal head |
| img-02 | **KV tile B:** desk with an open laptop (screen a blurred grid of slide thumbnails) and printed slides covered in red-pen marks | 4:3, 1400×1050 | ★ H1 tile B; Work head; Commission head; post head |
| img-03 | **KV tile C:** close-up of a hand striking through a printed chart slide with a red pen | 4:3, 1400×1050 | ★ H1 tile C; Method head; People head; Newsletter head; post head |
| img-04 | **KV arch:** a founder seen from behind standing before a large projected slide (abstract bar chart) in a dim room; centred figure, head in the upper third (survives arch + halftone) | 2:3, 1000×1500 | ★ H1 arch; Work head; Commission head (arch) |
| img-05 | **KV tile D:** projector beam crossing a dark room onto a wall, simple chart shapes on the wall, dust in the beam | 4:3, 1400×1050 | ★ H1 tile D; Services head; Studio head; Contact head; Journal head |
| img-06 | **KV tile E:** top-down stack of bound printed decks on a charcoal table, magenta tabs along the edges | 4:3, 1400×1050 | ★ H1 tile E; Work head; Fees head; Newsletter head |
| img-07 | **KV tile F:** top-down, printed slides laid in a long row on a wooden floor like a storyboard, a person kneeling at the end (hands only) | 2:3, 1000×1500 | ★ H1 tile F; Method head; Contact head; Journal head |
| img-08 | Case 1 Kestrel Grid: meeting-room table with a printed deck fanned out beside a small model of grey battery cabinets | 1.6:1, 1600×1000 | ★ H3 case 1; Work |
| img-09 | Case 2 Fernwood: printed deck pages next to a plain white home test kit box, soft daylight | 1.6:1, 1600×1000 | ★ H3 case 2; Work |
| img-10 | Case 3 Tallyline: laptop on a stand facing two people across a table (backs/shoulders), screen glow, a phone timer on the table | 1.6:1, 1600×1000 | ★ H3 case 3; Work; Services |
| img-11 | Case 4 Ondine: wall of printed slides above a shelf of small bare circuit boards and edge devices | 1.6:1, 1600×1000 | ★ H3 case 4; Work |
| img-12 | Word wall square: one printed slide on a table with a large red-pen cross over it and a magenta sticky tab | 1:1, 1200×1200 | ★ H4 wall; Fees head; Studio; Newsletter head; post head |
| img-13 | **Rehearsal band (parallax):** wide dim rehearsal room, a founder standing at the front beside a glowing projected slide, two people seated in silhouette at a long table, magenta gel light on the side wall; subject in the right half so the left-bottom stays calm for the giant word | 16:9, 2000×1125 | ★ H5; Method; Commission head |
| img-14 | Method: two people (seen from the side, faces turned to the wall) moving printed slides on a slide wall | 3:4, 1200×1600 | ★ H6; Method head; Studio; People head |
| img-15 | Studio room: daylight studio, long white table, a whole wall of pinned printouts, tall windows, nobody in shot | 16:9, 2000×1125 | Studio head; People head; Method; Contact head |
| img-16 | Rehearsal coaching: coach with a notebook beside a founder at a lectern, side view, faces turned away | 3:2, 1600×1067 | Studio head (arch); People; Method; Commission |
| img-17 | Proofs: printed slide proofs on a light table with a loupe and a red pen | 3:2, 1600×1067 | Services; Method; Fees |
| img-18 | Send-ahead: a tablet showing a blurred slide and a printed one-page memo with a paperclip, on a charcoal desk | 3:2, 1600×1067 | Services head; Contact; post body |

18 images (12–18 ✔). **Home uses 14 (★ img-01 … img-14).** Each webp ≤300 KB, ≤2000px; 0 cut-outs. Generate one at a time with `IMAGE_STYLE="<STYLE>" scripts/grok-image.sh`; inspect each with Read; regenerate any frame with legible text/numbers on slides, logos, broken hands, deformed faces, or style drift (clean digital look without grain, all-magenta wash, stock-office smiles). img-04 must have the figure centred so the arch crop and halftone read as a person.

---

## 11. Responsive rules

- **390px:** hero per §3 (in flow; wordmark two lines; tiles A, F, arcs and the revision note hidden; **no vertical text and no absolutely positioned label in the first screen**). Tapes 56px. Case wall single column, no offset, row-gap 56px. Word wall per T2 <782px (6-col, vertical chips horizontal). Rehearsal band `height: 620px`, word 3rem, meta and cue as in-flow lines (top and bottom), parallax 7%. Method band: photo above, rows stacked; duration moves under the step name. Commission: words 3.5rem, vertical chip hidden, pill full width 56px. Notes rows then the letter panel. Footer columns stack, wordmark 13vw. No horizontal overflow at 390, 800, 1280 (`html, body { overflow-x: clip }`; tapes are clipped by `mh-tapes`).
- **782–1023px:** hero grid keeps 5 columns at height 300px; wall vertical chips horizontal; case wall 2 columns with offset 96px.
- **Header:** nav collapses to the overlay menu toggle below 1100px.
- **Price table** (Fees page; home H8 list too) at ≥782px: **full container width** (viewport − 2×57.6px), columns Service | Unit | Price, price column `white-space: nowrap; text-align: right; width: 1%`, never clipped at 800 or 1280; rules 1px rgba(255,255,255,.35); service Inter Tight 800 1.5rem, unit Figtree 0.875rem #B9B9C2, price Inter Tight 800 1.5rem. **Every table at <782px stacks:** each row becomes a block — service on its own line, then "Unit · Price" on one line with the price right-aligned and `nowrap`. No `overflow-x: auto` scrollers.
- Logo row: ≥1024px one row of 7 cells; 600–1023px label + 3×2; <600px label + 3×2 at 0.875rem.
- People ledger / More rounds ledger: value `nowrap`; <420px value drops under the name.

---

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)

- Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, its CSS and editor JS unchanged to `assets/`; `require` in functions.php. Read `pipeline/assets/forms/README.md`. Each form is its own dynamic block via `shippress_form_slot`; **never in the first screen** of any page (the grid head fills the first screen of Commission / Contact / Newsletter); **no sp-reveal** on any form or its wrapper. No fake forms, no mail/subscription backend, no hard plugin dependency, no plugin detection stored at import.
- **Commission page** (booking) and **Contact page:** PHP pattern island `ob_start()` → literal fallback button markup (class `wp-element-button mh-mail`, translated label) → `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`:
  - Commission → "Write to book a deck audit" → `mailto:commission@mihon-studio.example?subject=<forms_contact_subject>`.
  - Contact → "Write to the studio" → `mailto:studio@mihon-studio.example?subject=<forms_contact_subject>`.
  - Never a link back to /contact/. With CF7/WPForms the first published form renders. Recommended fields for site owners (documented in readme + brand.md): name, company, email, phone (optional), round (Seed extension / Series A / Series B), date of first partner meeting, link to the current deck, preferred audit slot (Tue/Wed/Thu 10:00 / 15:00, studio or video), message.
- **Newsletter page** (standalone page, not an alias of the posts list; form on a white band) and **home H10 letter panel** (dark): `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'studio@mihon-studio.example', 'label' => <forms_email>, 'submit' => <forms_subscribe>, 'notice' => <forms_mail_notice>, 'subject' => <forms_mail_subject> ) )` using the theme's translation helper. Without plugins: required `type=email` field + submit; native mailto POST carrying the entered address; visible notice "This opens your email app to send the request. You are not subscribed until we reply." MailPoet (explicit id) then Mailchimp for WP first; CF7/WPForms only via an explicit newsletter form id (never auto-reuse the contact form). The footer only links to the Newsletter page (no second slot).
- **Tokens** (style.css maps theme.json tokens to `--sp-form-*`):
  - Dark (home H10 panel #222228; Commission/Contact form section on #17171B): `--sp-form-surface #17171B`, `--sp-form-text #FFFFFF`, `--sp-form-border rgba(255,255,255,.45)`, `--sp-form-accent #E11D6A`, `--sp-form-on-accent #FFFFFF`, `--sp-form-focus #FF7AB0` (2px outline, 2px offset); labels Figtree 500 0.8125rem #B9B9C2.
  - Light (Newsletter page white band): `--sp-form-surface #FFFFFF`, `--sp-form-text #17171B`, `--sp-form-border rgba(23,23,27,.4)`, `--sp-form-accent #17171B` (ink submit pill), `--sp-form-on-accent #FFFFFF`, `--sp-form-focus #B0124F` (2px outline, 2px offset); labels #5A5A66.
  - Radius: inputs 0 (tok(d) r0), submit 999px (tok(d) pills). Inputs 52px tall, Figtree 1rem; textarea min-height 160px; select with a 1px chevron; checkbox/radio 20px with `accent-color` = accent.
  - Error: text + border #FF8FA3 (dark) / #B3261E (light), message 0.875rem under the field; success: #FFFFFF on rgba(225,29,106,.18) (dark) / #17171B on #FCE4EE (light).
  - Scope CSS to CF7, WPForms, MailPoet, MC4WP, Jetpack blocks and `.sp-newsletter-fallback` classes; no global input/form selectors.
- **i18n (five languages; semantic keys first in inc/i18n/en.php; extract with `L10N_SEMANTIC=1`; translate dynamic block attributes, not only visible pattern text):** `forms_email` ("Your email"), `forms_subscribe` ("Get The Redline"), `forms_mail_notice`, `forms_mail_subject` ("Subscribe to The Redline"), `contact_email` (fallback label), `forms_contact_subject` ("Deck audit request"), plus `forms_name`, `forms_company`, `forms_phone`, `forms_round`, `forms_meeting_date`, `forms_deck_link`, `forms_slot`, `forms_message`, `forms_error_required`, `forms_error_email`, `forms_success`. Pass `form-runtime-check.php` in five languages and `repo-gates.sh forms`; check real CF7 styling at 390px and desktop on dark and light grounds (no submission).

---

## 13. Home acceptance checklist

1. Centered header: site title + "Pitch decks" left, one Navigation block centred with the magenta current-item dot, magenta "Commission a deck" pill right; one menu only; header in flow (not over the hero).
2. Hero = **product-grid**: charcoal + grain; 5-column grid of seven film-grain deck photos (A, B, C, arch, D, E, F); the centre tile arch-topped, magenta duotone with a visible dot screen, drifting in parallax; five dashed magenta arcs radiating from it behind the grid; the tilted "v7 — cut slide 9" note on the arch edge.
3. **below-photo:** "Mihon Studio" h1 9rem Inter Tight 800 low-left under the grid, never over a photo; statement + meta line + "Scroll for cases [↓]" at right.
4. **logo-row:** hairline + label + six text-set fictional founders' wordmarks in six treatments; all KV items visible at 1440×900; at 390 the grid (5 tiles), h1 on two lines and statement visible, no vertical or absolute labels.
5. Crossing tapes at the fold: magenta −3° over white +2°, full-bleed, overlapping, ✦ separators, marqueeing in opposite directions.
6. Case wall immediately after the tapes: section word "Rounds" 6.25rem + bracket label; magenta "All rounds (4)" pill + sector counts + hairline; 2 columns, right column 160px lower; 1.6:1 photos with magenta result chips; reveal-up.
7. Word wall: ≥6rem words across the full width, ≥4 solid chips (magenta + white), 2 vertical chips, 6px gaps, a square photo inside; studio statement + two paragraphs below.
8. Rehearsal band: full-bleed photo in parallax, "Slide one, again." giant low-left, meta top-right, cue bottom-right.
9. White method band: photo, paragraph, four ruled rows with magenta chip numbers and nowrap durations, people line.
10. Second crossing tapes (services).
11. Fees price list full width, four rows, prices right and nowrap, "Excl. tax" chip, no buttons.
12. Commission chip-word block "Commission / the round." with the **only** solid CTA in page content (white pill) and the audit line ($1,200, 30 days, slots, 2 working days).
13. Notes rows + "The Redline" panel with a working newsletter slot (email + submit + notice) without plugins; no reveal on it.
14. Footer: meta top-right, four columns, giant "Mihon Studio" wordmark low-left.
15. 14 distinct photos on home, no repeats, no cut-outs; first-screen saturated share ≤55% (expected 15–22%).
16. auto-gates pass at 390/800/1280; check-parallax passes on desktop and mobile; reduced motion, `?sp-static` and no-JS show everything with tapes static.
17. All numbers equal §8 (2019, 7 people, 64 decks, 4 rounds at a time, 4 weeks, 3 rehearsals, prices, slots, case chips).

---

## 14. Similarity table (target ≈80%; values from `reference-tokens.md`)

| Dimension | Reference (token) | This theme |
|---|---|---|
| Field | electric blue #3A86D8→#182C86 + grain, ~70% (a) | charcoal #17171B + SVG grain .09, ~55–60% (row palette) |
| Signal colour | lime ~12%: chips, tapes, arcs, nav dot (a) | magenta #E11D6A ~12–15%: chips, tape 1, arcs, nav dot, arch duotone |
| Light colour | cream #F4ECDC text + tape 2 (a) | white #FFFFFF text + tape 2 + white chips + one white band |
| Closing band | near-black #050910 (a) | #0B0B0E footer |
| Hairline | 1px rgba(244,236,220,.35) (d) | 1px rgba(255,255,255,.35) |
| First-screen saturation | ~68% (a) | 15–22% (≤55% vivid cap) |
| Display face | antique serif hero 220px; heavy gothic wall 90–150px (b) | Inter Tight 800 (row sans): hero 9rem, wall up to 150px |
| Section words | 100px / 102px / −5px (b) | 6.25rem / 1.02 / −0.05em |
| Body | 16px, ls .64px small labels (b) | Figtree 16–18px / 1.7; labels 12–13px +.04em |
| Hand note | Caveat 40px, −12° (b) | Figtree 700 italic 1.5rem, −10° |
| Micro UI / meta | Roboto 11px +.88px (b) | Figtree 12px +.04em |
| Section padding | 172.8px 57.6px (c) | 172.8px 57.6px |
| Hero padding | 70px 20px 14px (c) | 88px 20px 14px (+header in flow) |
| Wall padding / gaps | 20px 20px 230px, 6px gaps (c)(f) | 20px 20px 230px, 6px gaps |
| Footer padding | 72px 57.6px 14px (c) | 72px 57.6px 14px |
| Works grid | 2 columns, 2nd column 160px lower (c) | 2 columns, right column 160px lower |
| Work image ratio / radius | 1.6:1, r0, hairline caption (e)(d) | 1.6:1, r0, hairline under title |
| Arch window | 999px 999px 0 0, halftone dots, ~430px wide 2:3 (d)(e) | 999px 999px 0 0, 5px dot screen + magenta duotone, grid centre column (~270px × 432px) |
| Pills | r999 filter chips / toggle (d) | r999 "All rounds" pill, header pill, CTA, form submit |
| Tapes | 2 bands ~90px, −3° / +2°, 28px text, ✦ (f) | 2 bands 90px, −3° / +2°, 28px Figtree 700, ✦ |
| Concentric arcs | lime 2px, 14/10 dash (f) | magenta 2px, 14/10 dash, .6 opacity |
| Chip wall | solid chips, navy text on lime, 6px gaps, vertical chips (f) | magenta chips white text + white chips charcoal text, 6px gaps, 2 vertical chips |
| Wordmark low-left (secondary) | kicets ≈190px grotesque, white, 40px inset, meta top-right, scroll cue bottom-right | hero 9rem below the grid; band 8rem on photo; footer 12rem; meta right, cue right |
| Reveal | IO −10% / .05, 48px, .7s, cubic-bezier(.16,1,.3,1), stagger .08s (g) | sp-reveal--up 30px, .7s, `--sp-ease` cubic-bezier(.16,1,.3,1), sp-stagger .12s |
| Marquee | continuous tapes (g) | sp-marquee 30s / 40s reverse |
| Smooth scroll / parallax | Lenis ~1.2s (g) | none (rule); sp-parallax 10% band, 8% hero arch instead |
| Motion toggle | Motion ON/OFF pill (g) | not built; reduced-motion honoured by sp-scroll |

Own material only: photographs generated to §10, copy written for Mihon, fictional clients and wordmarks; no reference image, text, logo or page layout copied.
