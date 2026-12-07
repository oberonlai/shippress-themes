# Omote Studio — Design spec (stage 1)

Row b49-4 · type business · archetype card-mosaic · hero product-grid-hero · page_structure results-first-case-wall · first_screen three-equal-columns (read as: the three equal cells of the stats row) · nav **overlay** · font_direction **serif** · palette_energy **vivid** · **IMAGERY: photo** (high-key documentary).
Reference: https://record.monakadesign.com/ (one-page design-studio portfolio: grained near-black page, lime giant type, bracketed work tiles with a starburst sticker, a pinned "record player" works stage, a paper About band with a dotted-leader ledger, stacked folder-tab service cards). Screens in `brand/ref/`, measurements in `brand/reference-tokens.md`, cited below as `tok(a)…tok(g)`.
All facts in §8 are binding for the home page, every inner page and all five languages (en, zh-TW, ja, fr, de). Photographs, copy, brand names and logos are our own; no reference picture, text, logo or page layout is copied. "Omote" is the face of a thing — the side of the box that faces the aisle; that is the studio's story.

---

## 1. Borrowed signature techniques (all three must be obvious at a glance; do not "soften" any of them)

### T1 — Shelf-play stage: a turntable platter with the pack's lid as its label, a pivoting arm, the pack front as the sleeve in brackets, a giant numeral and caption column at right
- **Source:** record.monakadesign.com works section (`ref/monaka-2200.png`, `ref/scroll-monaka-3000.png`; tok(c)(d)(e)(g)). A 3997px section holding a 900px sticky stage. Left: a black vinyl record 610px diameter (x 40–650, y 145–755) with grooves, a soft sheen and a drop shadow; its centre label (≈245px) is the work, ringed by a 3px lime line. A tonearm: lime pivot disc ≈76px at x 620–696 / y 107–183, a white 8px arm down to a lime head at y ≈575, resting just off the record. Middle: a portrait sleeve 290×365, r0, with four 1px lime L-corner brackets (22px arms, ≈10px outside the picture). Right (x 1073): numeral "02" ≈90px tall lime, "/ 04  B1" small, a three-line uppercase title in lime, a caps meta line, a 1px lime hairline at 40%, an outline pill "▶ PLAY". Bottom-left: four small progress bars, the active one longer and solid. Bottom-right: "SCROLL ↓". The tracks change as you scroll.
- **Ours — the case wall (home H2, directly after the hero = results first):** for a packaging studio the record player becomes the **product-photography turntable**: every pack is "played" on the platter before it goes to the shelf. Four cases, each a full stage.
  - Wrapper Group `om-wall` (id `work`), then four Groups `om-case` (≥782px: `height: 150svh`; each holds one sticky stage). Stage = Group `om-case__stage`: `position: sticky; top: 0; height: 100svh; min-height: 720px; max-height: 960px; background: #141416` (opaque, so each next stage slides up over the previous one), grain overlay on (§6), padding 0 40px, `display: grid; grid-template-columns: 44fr 24fr 32fr; align-items: center; column-gap: 0`. Parents of sticky elements use `overflow: clip`, never `hidden`.
  - **Platter** (col 1) = Group `om-disc` (aria-hidden decoration around a real image): `width: min(610px, 42vw); aspect-ratio: 1; border-radius: 50%; position: relative; background: conic-gradient(from 200deg, transparent 0 10%, rgba(255,255,255,.10) 18%, transparent 26% 60%, rgba(255,255,255,.08) 68%, transparent 76%), repeating-radial-gradient(circle at 50% 50%, #1B1B1F 0 2px, #232328 2px 4px); box-shadow: 0 30px 60px rgba(0,0,0,.45)` (tok(d): soft drop under the disc). Centre label = `figure.om-disc__label` 40% of the platter (245px at full size), `border-radius: 50%; overflow: clip; box-shadow: 0 0 0 3px #2FD79B`, `img` object-fit cover = the **lid photo** of that pack, top-down (img-09…img-12). A 12px #141416 spindle dot in the centre (pseudo-element, `content: ""`).
  - **Spin (theme CSS, not an sp class):** the label figure rotates `om-spin 18s linear infinite` (`to { rotate: 360deg }`) only inside `@media (prefers-reduced-motion: no-preference)` and `html.sp-js:not(.sp-no-motion)`; static under `?sp-static`, reduced motion, no-JS and in the editor.
  - **Arm** = Group `om-arm` (aria-hidden), absolute, pivot centred at the platter's top-right (x = platter right + 6px, y = platter top − 38px): pivot outer circle 76px #2A2A2E, inner circle 46px #2FD79B; arm bar 8px × 62% of platter height, #EDEDE8, `transform-origin: 50% 0; transform: rotate(var(--om-arm))`; head 26×40px #2FD79B at the arm's end. `--om-arm` per case: **01 −6deg** (resting off the record, the reference pose), **02 6deg**, **03 14deg**, **04 22deg** — so the arm visibly travels onto the record as the cases go by. Hidden <1024px.
  - **Sleeve** (col 2) = Group `om-bracket` (padding 10px, the four L-corners drawn as 8 `linear-gradient` backgrounds: each corner = a 22×1px and a 1×22px #2FD79B bar, `background-repeat: no-repeat`) around `figure` 290×365 (aspect 290/365), r0, `img` = the **pack front** on white (img-05…img-08).
  - **Caption column** (col 3, padding-left 24px): row 1 numeral "01" Cormorant Garamond 600, 7rem/0.9, `font-variant-numeric: lining-nums`, #2FD79B, followed on the same baseline by "/ 04 · CARTON" (Source Sans 3 600, 0.75rem caps .12em, #2FD79B). Title = pack name, Cormorant Garamond 600 2.5rem/1.05 uppercase, letter-spacing .01em, #2FD79B, ≤3 lines ("Fennick Bakehouse — cracker cartons"). Meta line Source Sans 3 600 0.75rem caps .12em #F4F4F0 ("[Carton] 3 SKUs · regional grocers"). Hairline 1px rgba(47,215,155,.4), margin 24px 0. Two figures in one row, each Cormorant 500 2rem #F4F4F0 + caps label 0.6875rem #A9B3AE ("4 · reprints unchanged", "2023 · on shelf since"). One result sentence (Source Sans 3 0.9375rem/1.7 #A9B3AE, ≈25 words). Outline pill "▶ Read the case" (height 48px, padding 0 24px, 1px #2FD79B, radius 999px, Source Sans 3 700 0.8125rem caps .1em #2FD79B; hover fill #2FD79B text #141416, 150ms) → /work/#<case-slug>.
  - **Progress + scroll mark:** bottom-left of each stage (left 40px, bottom 32px) four bars 20×3px rgba(47,215,155,.35), gap 6px, the current case's bar 34px solid #2FD79B; bottom-right "SCROLL ↓" Source Sans 3 700 0.75rem caps .14em #F4F4F0 (written in markup, not CSS `content`).
  - **Above the four stages:** the section head (§1 support S1) "WORKS · 001 / Packs in market".
- **<782px:** no sticky, no 150svh wrappers; each case stacks in flow: platter `width: 76vw` centred (label spins only where allowed), arm hidden, sleeve 60vw centred under it with brackets, caption column below (numeral 4.5rem, title 1.75rem), progress bars hidden. Nothing absolutely positioned over text.
- **Do not weaken:** a round dark grooved platter with the lid photo as a ringed label (never a plain circle photo), a visible arm with emerald pivot and head, a bracketed portrait pack front in the middle, emerald giant numeral at right, one stage per viewport at ≥782px, the arm angle changing from case to case.

### T2 — Carton-flap service tabs: stacked cards with staggered ears, one solid emerald card, a 190px numeral
- **Source:** record.monakadesign.com Services (`ref/scroll-monaka-9800.png`; tok(b)(d)(g)). Three wide cards stacked like folder tabs; each has an ear on its top edge at a different position (left / centre / right), radius 10px 10px 0 0 on the ears, 1px lime outline on the dark ones; the front card is solid lime with ink text, "TRACK 02 / 03" top-left, a 190px "02" numeral at left, title + JP sub-line + one sentence at right, an outline star top-right. Cards are sticky and each rises over the previous one.
- **Ours (home H5 "Services"; Services, Process, Fees, Book pages):** a carton's tuck flaps. Group `om-flaps` containing three Groups `om-flap`:
  - ≥782px: each flap `position: sticky; top: calc(112px + var(--i) * 44px)` (`--i` 0, 1, 2), height 460px, margin-bottom 18svh (last one 0), full content width (x 58–1382, tok: card inset ≈58px from the 40px gutter). Ear = first child Group `om-flap__ear`: absolute, `top: -44px`, height 44px, width 34%, radius 10px 10px 0 0 (tok(d)), same fill/border as its card (border-bottom none); ear positions: flap 01 `left: 1.5%`, flap 02 `left: 33%`, flap 03 `right: 1.5%`. Ear content: "01" Cormorant 600 1.5rem + "Structure & dielines" Source Sans 3 600 0.75rem caps .14em, padding 0 18px, vertically centred.
  - Card body: padding 32px 36px; top-left "Flap 01 / 03" (caps 0.75rem .12em); top-right an 8-point asterisk 40px (outline: 1.5px stroke, inline SVG). Grid `minmax(0, 40%) minmax(0, 60%)`: left numeral "01" Cormorant Garamond 600 **11.875rem (190px)**/0.8 (tok(b) 190px numerals); right: title Cormorant 600 3rem/1.05 uppercase, sub-line Source Sans 3 600 0.75rem caps .12em, paragraph Source Sans 3 1rem/1.75 (40–50 words), three deliverable lines with 1px rules, price line "From €4,800 per format" (`white-space: nowrap`), caps link "See the service ›".
  - **Colours (the reference shows one solid card among outline cards; we keep that and add paper as the third):** flap 01 = #141416 + 1px #2FD79B border, text #F4F4F0, numeral #2FD79B; **flap 02 = solid #2FD79B, text and numeral #141416** (the reference lime card, emerald here); flap 03 = paper #F4F4F0, text #141416, numeral #0B8F62, links #08724E.
  - Section head above (S1): "SERVICES · 003 / What we make", "+ +" glyph pair top-right of the section (2 × 24px plus signs, 2px #2FD79B).
- **<782px:** flaps in normal flow (no sticky), each with its ear above it at the same horizontal position (ear width 52%), numeral 6rem above the title (single column), 40px gap between flaps.
- **Do not weaken:** ears at three different positions, one card solid emerald with ink text, 190px numerals, cards overlapping as they stack at ≥782px.

### T3 — Spot sticker on bracketed pictures: a 12-point starburst with a word straddling a picture corner, L-corner brackets, an 8-point asterisk and a checker strip, on grain
- **Source:** record.monakadesign.com first screen and About (`ref/monaka-first.png`, `ref/scroll-monaka-8900.png`; tok(d)(f)). Lime starburst stickers 52–100px rotated ≈−12deg with a word ("NEW", "HELLO") straddling a picture corner; 1px L-corner brackets (≈22px arms) around framed pictures; an 8-point asterisk 24–40px near a tile; a 200×18 checkerboard strip (6px squares) at a tile's top-right; "+ +" and "× × ×" glyph rows in dimmed lime; film grain over everything.
- **Ours (hero, home H4, and every inner page that shows a framed picture):**
  - Sticker = Group `om-sticker` (not a sp-reveal target): 96px square (home hero/H4), 72px (inner pages), `clip-path: polygon(50% 0%, 60.1% 12.3%, 75% 6.7%, 77.6% 22.4%, 93.3% 25%, 87.7% 39.9%, 100% 50%, 87.7% 60.1%, 93.3% 75%, 77.6% 77.6%, 75% 93.3%, 60.1% 87.7%, 50% 100%, 39.9% 87.7%, 25% 93.3%, 22.4% 77.6%, 6.7% 75%, 12.3% 60.1%, 0% 50%, 12.3% 39.9%, 6.7% 25%, 22.4% 22.4%, 25% 6.7%, 39.9% 12.3%)`, background #2FD79B, `rotate: -12deg`, absolute, centred on the picture's corner (top/left −40% of its own size); inside a paragraph (Cormorant Garamond 600 italic 1.125rem/1, #141416, centred, editable) — words: hero "In market", H4 "Est. 2013", Work "On shelf", Fees "Excl. VAT", Studio "Since 2013", People "Seven", Book "90 min", Journal post "Note".
  - Brackets = `om-bracket` (as in T1) on every framed photo; 1px #2FD79B on dark, 1px #141416 on paper.
  - Asterisk = inline SVG 8-point (`polygon(50% 0%, 58.4% 29.7%, 85.4% 14.6%, 70.3% 41.6%, 100% 50%, 70.3% 58.4%, 85.4% 85.4%, 58.4% 70.3%, 50% 100%, 41.6% 70.3%, 14.6% 85.4%, 29.7% 58.4%, 0% 50%, 29.7% 41.6%, 14.6% 14.6%, 41.6% 29.7%)` as a clip-path on a 36px Group is also fine), #2FD79B on dark / #141416 on paper, aria-hidden.
  - Checker strip = Group `om-checker` 200×18px, `background: repeating-conic-gradient(#2FD79B 0 25%, transparent 0 50%) 0 0 / 12px 12px` (6px squares), aria-hidden.
  - Glyph rows "+ +" and "× × ×" = paragraphs with the characters, Source Sans 3 300 1.75rem, rgba(47,215,155,.45), letter-spacing .3em, aria-hidden.
  - Grain: `body::after` fixed, `inset: 0`, `pointer-events: none`, `z-index: 60`, `opacity: .07`, `mix-blend-mode: overlay`, background = a data-URI SVG `feTurbulence` (baseFrequency .9, numOctaves 2) tile 160px. No text in CSS `content` (empty string only). Off in print.
- **<782px:** stickers stay on pictures **outside the first screen** (H4 and inner pages) at 64px; in the 390px hero the sticker, checker and glyph rows are hidden (no absolutely positioned label in the mobile first screen).
- **Do not weaken:** real starburst outline with ≥12 points (not a circle badge), rotated, physically straddling the corner (half on the photo, half off), brackets on all four corners.

### S1 (support, not counted) — Section head: platter glyph + giant serif word + hairline + index
Every home section after the hero and every inner page section title: row = platter glyph (50px circle, the same grooves as the platter, 10px emerald centre; ink version on paper) + giant word Cormorant Garamond 600 **6.5rem (104px)/0.95** uppercase, letter-spacing −0.01em (tok(b) section words 104px/98.8px) in #2FD79B on dark, #141416 on paper + a hairline (1px, flex-grow, aligned to the word's baseline, #2FD79B at 40% / ink) + right-aligned index "001" (Cormorant 500 1.5rem) over a caps sub-label (Source Sans 3 600 0.75rem .12em) — "001 / Packs in market", "002 / Who packs it", "003 / What we make", "004 / One way in", "005 / From the bench". <782px: word 3.25rem, hairline hidden, index under the word.

### Continuation into inner pages (each technique on ≥4 inner pages)
| Page | T1 shelf-play stage | T2 carton flaps | T3 sticker + brackets |
|---|---|---|---|
| Work | ✔ four full stages (as home) + long case texts | — | ✔ "On shelf" on the shelf photo |
| Services | ✔ inner head platter | ✔ three main services as flaps + three smaller services as ledger rows | ✔ brackets on img-17 |
| Process | ✔ inner head platter | ✔ four stages as four flaps (ears left / centre-left / centre-right / right) | ✔ brackets on stage photos |
| Fees | ✔ inner head platter | ✔ price list inside one flap (ear "Price list 2026") | ✔ "Excl. VAT" sticker on the flap corner |
| Studio | ✔ inner head platter | — | ✔ "Since 2013" on the bench photo, ledger box corners |
| People | ✔ inner head platter | — | ✔ "Seven" on the studio photo, brackets |
| Book a review | ✔ inner head platter | ✔ "What to send" as three flaps | ✔ "90 min" sticker |
| Contact, Newsletter, Journal, post | ✔ inner head platter | — | ✔ post hero photo brackets + "Note" |
**Inner page head (all pages, "turntable head"):** dark #141416 with grain, height `clamp(440px, 62svh, 600px)`, overlay header on top; grid `44fr 56fr`, padding 96px 40px 48px. Left: platter 420px (same CSS as T1, no arm) whose label is a lid/top-down photo (listed per page in §5), spinning where allowed. Right, vertically centred: caps breadcrumb ("Omote Studio / Services", 0.75rem #A9B3AE), page index "02 / 10" (Cormorant 500 1.5rem #2FD79B), h1 Cormorant Garamond 600 **4.25rem/0.98 uppercase #2FD79B**, lede Source Sans 3 1.125rem/1.7 #F4F4F0 max 34rem. <782px: text first, platter 64vw below it.

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** Monaka's first screen is a grained near-black table seen from above: a gigantic lime extended wordmark spanning the width; a three-cell meta row (place / tagline / year); under it three framed work pictures of different sizes floating at different heights, each held by thin lime corner brackets with tiny caps captions ("04 — [CORPORATE]", "FOCUS", "SELECTED WORK 02 — …"); a lime "NEW" starburst straddling one tile's corner; a checker strip on another; "+ +" and "× × ×" glyphs; an outline pill with the name and a two-line caps statement bottom right. Story: *a studio that wraps around what you are building — the work lies on a surface like objects you can pick up.* Signature motion: the tiles drift at different speeds as you scroll (parallax), and then the works section pins a record player and "plays" each work — the sleeve and label swap and the arm moves.

**(2) Our translation (packaging design studio for specialty food brands; same composition idea, same motion idea, same image type = photographs of the work as objects).** For a packaging studio the work literally is objects: **cartons, a flat dieline sheet, folded white samples and tins lying on a white bench**, photographed high-key from above and at the bench — the bright work on the dark page, exactly the reference's light tiles on black. The row fixes collage / beside-photo / stats-row, so the giant wordmark becomes the **studio headline set huge in emerald beside the collage** (not over it), and the meta row becomes the **stats row at the hero foot** (brands, SKUs on shelf, reprints — the studio's "results first"). The tiles keep their brackets, captions, the starburst ("In market") and the checker strip, and drift in parallax at two speeds. Scrolling on, the record player becomes the **product-photography turntable** (T1): each pack is "played" — lid on the platter as the label, pack front as the sleeve, the arm moving case by case.

**(3) KV checklist (all six visible in the first screen at 1440×900; #1, #2, #4, #5 also at 390×844)**
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Giant lime extended wordmark across the top (≈190px tall) | Studio headline "Packs that win the shelf." Cormorant Garamond 600, 6.25rem/0.92, #2FD79B, 3 lines, **beside** the collage | left column x 40–560, y 150–430 | none (no reveal in the hero) | — |
| 2 | Three bracketed work tiles at different sizes and heights, tiny caps captions | Collage of four high-key photos with emerald L-brackets and caps captions: finished carton (portrait), dieline sheet (landscape, largest), white samples stack (small landscape), tins top-down (circle) | right column x 600–1400, y 96–744, staggered tops (§3) | `sp-parallax` on the dieline tile `--sp-par: 10%` and the carton tile `--sp-par: 6%` (two speeds = floating tiles) | img-01, img-02, img-03, img-04 |
| 3 | Lime "NEW" starburst straddling a tile corner | 12-point emerald starburst "In market" (96px, −12deg) straddling the carton tile's top-left corner | collage, carton tile TL corner | none | (on img-01) |
| 4 | Three-cell meta row (place / tagline / year) | Stats row: **48** food brands packed · **640** SKUs on shelf · **212** reprint runs — three equal cells with 1px hairlines, emerald serif numerals | hero foot, full width x 40–1400, y 776–880 | `sp-count` on the three numerals (count-up 1.2s, no hiding) | — |
| 5 | Outline name pill + two-line caps statement | Two-line caps statement in emerald + outline pill "Book a dieline review" | left column under the headline, y 470–640 | hover fill only | — |
| 6 | Checker strip, 8-point star, "+ +" / "× × ×" glyphs, grain | Checker strip 200×18 on the dieline tile's top-right, 8-point asterisk at the samples tile's corner, "× × ×" under the carton tile, grain over the page | around the tiles | none | — |

The scene is mandatory: the four hero pictures must be **packaging work lying on a white bench** (carton, dieline sheet, white samples, tins). A generic studio desk, laptop, moodboard or food close-up is a fail. The headline is never laid over a photo.

---

## 3. First-screen composition

**hero_composition: collage · hero_text: beside-photo · hero_footer: stats-row · hero_fingerprint: collage/beside-photo/stats-row**

- **collage:** block `om-hero` = Group, background #141416 (+ grain), `display: grid; grid-template-columns: 560px 1fr; grid-template-rows: auto auto; column-gap: 0; padding: 96px 40px 0` (tok(c) page gutter 40px, full-bleed to the margin, no max-width box). Row 1 col 2 = Group `om-collage`, `position: relative; height: min(648px, calc(100svh - 252px))` (= x 600–1400, y 96–744 at 1440×900). Four tiles, each an `om-bracket` wrapper (absolute, percentages of the collage box) holding a clipped photo Group; captions are paragraphs inside the wrapper (Source Sans 3 600 0.6875rem caps .14em #2FD79B):
  | Tile | Image | left / top / width | Ratio | Caption (position) | Parallax | Extras |
  |---|---|---|---|---|---|---|
  | A carton | img-01 finished carton | 4% / 14% / 34% (272px) | 4:5 | "01 — Fennick Bakehouse [carton]" under, left | `sp-parallax` `--sp-par: 6%` | sticker "In market" on TL; "× × ×" row 40px under the caption |
  | B dieline | img-02 dieline sheet | 46% / 6% / 54% (432px) | 16:10 | "Selected work 02 — dieline, cracker carton" above, right, after a 120px 1px hairline | `sp-parallax` `--sp-par: 10%` | checker strip on the top-right corner (top −22px, right 0) |
  | C samples | img-03 white samples stack | 42% / 62% / 30% (240px) | 3:2 | "Focus — white samples" above, left | — | 8-point asterisk 36px at the bottom-left corner, outside (−28px, −28px) |
  | D tins | img-04 tins top-down | 78% / 58% / 22% (176px) | 1:1, `border-radius: 50%` | "Tins — Tidewell" under, centred | — | brackets around the circle's square box |
  Photos r0 (except D), `object-fit: cover`, no overlay, no text on photos. The parallax Group is the clipping box inside the bracket wrapper (brackets stay still, the picture drifts inside — the reference's floating tiles).
- **beside-photo:** row 1 col 1 = Group `om-hero__text` (flex column, padding-top 54px): eyebrow line = 8px #2FD79B dot + "Packaging design for specialty food · Est. 2013" (Source Sans 3 600 0.75rem caps .14em #2FD79B) → h1 **"Packs that win the shelf."** Cormorant Garamond 600 **6.25rem/0.92**, letter-spacing −0.01em, #2FD79B, 3 lines in 520px (margin 28px 0 36px) → statement (Source Sans 3 600 0.8125rem/2 caps .08em #2FD79B, max 26rem, ≈30 words): "A packaging studio for specialty food brands that still have to win the shelf — from the first dieline to the fourth reprint." → outline pill **"Book a dieline review"** (height 52px, padding 0 28px, 1px #2FD79B, radius 999px, Source Sans 3 700 0.8125rem caps .1em #2FD79B; hover fill #2FD79B text #141416, 150ms) → /book/. Headline and statement sit on the dark ground only, never over the collage.
- **stats-row:** row 2 spans both columns, margin-top 32px: Group `om-stats`, `display: grid; grid-template-columns: repeat(3, 1fr)`, border-top 1px rgba(47,215,155,.4), height 104px; cells separated by 1px rgba(47,215,155,.4) vertical rules, padding 18px 24px, each = numeral paragraph with class `sp-count` (Cormorant Garamond 500 3.5rem/1, `font-variant-numeric: lining-nums tabular-nums`, #2FD79B) + label (Source Sans 3 600 0.75rem caps .12em #A9B3AE): "48" / "food brands packed since 2013"; "640" / "SKUs on shelf today"; "212" / "reprint runs, artwork unchanged". (These are the "three equal columns" of the row's first_screen.)
- **Overlay header (nav: overlay; one menu only):** `position: absolute; top: 0; left: 0; right: 0`, height 72px, transparent over the dark hero, padding 0 40px, three parts like tok(c)/`ref/monaka-first.png`: left = 8px #2FD79B dot + wordmark "OMOTE STUDIO." (Source Sans 3 700 0.8125rem caps .16em #2FD79B); centre (≥1200px only) = "✦ Packaging for specialty food" (same style; ✦ written in markup); right = one Navigation block — Work · Services · Process · Fees · Studio · Journal · Contact (Source Sans 3 700 0.8125rem caps .12em #2FD79B, gap 28px, current item 1px underline offset 6px) + last item "Book a review" styled as an outline pill (height 36px, padding 0 16px, 1px #2FD79B, radius 999px). Not sticky. Same header on every page (all heads are dark).
- **Vertical budget 1440×900:** header 0–72; text column 150–640; collage 96–744; stats row 776–880 ✔. All six KV items above the fold.
- **1280×800:** collage height `calc(100svh - 252px)` = 548px; h1 `clamp(3.5rem, 5vw, 6.25rem)` (= 4rem); text column 480px; stats 104px → 800 ✔.
- **Mobile 390×844 (in flow, nothing absolute over text, no vertical text):** header 64px (wordmark + menu toggle); text block padding 88px 20px 0: eyebrow, h1 Cormorant 600 3rem/0.95 (3 lines), statement 0.75rem, pill full-width 52px; then the collage as a grid `grid-template-columns: 1fr 1fr; gap: 14px; padding: 28px 20px 0` — A carton (spans 2 rows, 4:5) left, B dieline right-top (16:10), C samples right-bottom (3:2); D tins, sticker, checker, asterisk and glyph rows hidden <782px; captions hidden <782px; brackets kept; parallax kept on B at `--sp-par: 6%`. Then stats row as three cells in one row (numerals 2rem, labels 0.625rem, two lines) with the same hairlines. The h1, statement and pill fit the first 844px; the collage starts in view.
- **First-screen saturated share (vivid, ≤55%):** expected 8–14% (emerald h1 + labels + pill + sticker + checker + stats numerals); the photos are high-key neutral; ground #141416 unsaturated. `scripts/check-first-screen.py` must report ≤55%.

---

## 4. Home blocks (order fixed)

| # | Block (pattern slug) | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 0 | header | overlay nav, one menu | §3 | — | — |
| H1 | hero | the studio, KV, results in numbers | collage / beside-photo / stats-row (§3) | img-01, img-02, img-03, img-04 | eyebrow + h1 (5 words) + statement (≈25 words) + 3 stats |
| H2 | case-wall (id `work`) | **results first**: four packs in market | S1 head "WORKS · 001 / Packs in market", then T1 ×4 stages (§1); under the fourth stage, centred caps link "See every pack on the case wall ›" → /work/ | sleeves img-05, img-06, img-07, img-08; labels img-09, img-10, img-11, img-12 | 4 × (name + meta + 2 figures + 25-word result) |
| H3 | interlude | the turn from the work to the studio (the reference "Side A" break) | full-bleed #141416 band, `min-height: min(100svh, 900px)`, grain. Corner labels (Source Sans 3 600 0.75rem caps .14em #2FD79B, in flow inside a 3-row grid, not absolute): top-left "End of the case wall", top-right link "Turn to the studio ↓" → #studio, bottom-left "OMT-2026 / 4 packs in market". Centre: Group `om-interlude__disc sp-parallax` (`--sp-par: 10%`; 540px circle, `border-radius: 50%; overflow: clip`; `figure>img` img-13 the white photography turntable with packs, top-down) and over it, as a sibling (not in the moving layer), the word **"On shelf"** Cormorant Garamond 600 **11.75rem/1** uppercase #F4F4F0 with `mix-blend-mode: difference` (reads light on black, dark on the white photo — the reference's ghosted "SIDE A" crossing the record), centred, `white-space: nowrap`. | img-13 | 2 words + 3 labels |
| H4 | studio (id `studio`) | who we are; the reprint log | paper band #F4F4F0 (+ grain), padding 140px 40px (tok(c)). S1 head in ink "STUDIO · 002 / Who packs it" (2px ink hairline, tok(d)). Grid `420px 1fr`, gap 96px, starting x 136 (tok(e) About photo x 136–556): **left** `om-bracket` (ink) around img-14 (3:4, 420×560, r0), sticker "Est. 2013" (96px, top-right corner, −12deg), under the photo "Ana Kovač" left / "Port Avery" right (caps 0.75rem ink); 8-point asterisk 40px ink at bottom-left of the band. **Right:** eyebrow "Founder · creative director" (caps 0.75rem .12em), statement Cormorant Garamond 600 3rem/1.05 uppercase ink, 4 lines: "We design the face of the box — the side that meets the aisle."; paragraphs §4.1 p1–p2 (Source Sans 3 1rem/1.75 #141416, max 36rem); then the **reprint log** in a box with two L-corners (top-left and bottom-right, 72px arms, 1px ink — `ref/scroll-monaka-8900.png`): 5 rows Source Sans 3 600 0.8125rem caps .08em, dotted leader (`border-bottom: 1px dotted rgba(20,20,22,.5)` on a flex spacer), value right `white-space: nowrap` (§8 reprint log), row gap 22px; last row sub-line "Studio opens in a former ship-chandler's on Wharf Lane" 0.75rem. | img-14 | statement 13 + ≈120 words + 5 rows |
| H5 | services | what we make | T2 (§1), dark ground, padding 140px 40px; S1 head "SERVICES · 003 / What we make"; three flaps: 01 Structure & dielines (outline), 02 Pack graphics (solid emerald), 03 Production & press (paper). Under the stack, centred caps link "All services and fees ›" → /services/ | — | 3 × (title + sub-line + 45 words + 3 deliverables + price) |
| H6 | book (id `book`) | **the single way in** | dark ground, padding 140px 40px. One frame: `border: 1px solid #2FD79B`, padding 96px 64px (the reference's closing outlined box). S1 head inside, smaller (word 5rem): "BOOK · 004 / One way in". Title Cormorant Garamond 600 5rem/0.95 #F4F4F0 "Book a dieline review." Then three columns separated by 1px rgba(47,215,155,.4) vertical rules (no cards, no icons): "Send" / "We mark it up" / "You leave with" (label caps 0.75rem #2FD79B, text Source Sans 3 1rem/1.75 #F4F4F0, ≈35 words each, §4.1 p3). Fee line with 1px rules above and below: "Dieline review · 90 minutes" left, "**€650**" right nowrap, note "credited against any project booked within 60 days". **The one solid CTA on the page:** pill "Book a dieline review" (bg #2FD79B, text #141416, Source Sans 3 700 0.875rem caps .1em, height 56px, padding 0 32px, radius 999px; hover bg #F4F4F0, 150ms) → /book/. Line under it (0.8125rem #A9B3AE): "Tuesdays and Thursdays, 10:00 and 14:00 · reply within 2 working days". | — | ≈130 words |
| H7 | notes + letter | proof of activity; monthly letter | dark ground, padding 0 40px 140px. S1 head "NOTES · 005 / From the bench". Grid 7fr 5fr, gap 64px. Left: three dated rows (1px rgba(47,215,155,.4) rules): date (Source Sans 3 600 0.75rem caps #A9B3AE, width 140px), category caps #2FD79B, title Cormorant Garamond 600 1.75rem/1.2 #F4F4F0, linked (§5 posts). Right: Group `om-letter` (background #1C1C1F, border 1px rgba(47,215,155,.4), padding 40px): "The Facing" Cormorant 600 2.25rem #2FD79B, line "A monthly letter from the bench: one pack, how it was built, what the printer taught us." (Source Sans 3 0.9375rem #F4F4F0), then the **newsletter form slot** (§12, dark tokens). No reveal on the letter panel. | — | 3 titles + 25 words |
| F | footer | address, hours, links | dark ground, padding 96px 40px 40px. Row 1: three-cell meta row like the reference's (Source Sans 3 700 1.25rem caps .04em #2FD79B): "Port Avery" left · "The face of the box." centre · "Est. 2013" right. Row 2: giant wordmark **"OMOTE STUDIO"** Cormorant Garamond 600 uppercase, `font-size: clamp(4.25rem, 14.2vw, 13rem)`, line-height .85, #2FD79B, one line full width (aria-hidden duplicate of the site title; the real site title is in the header). Row 3: four columns Source Sans 3 0.875rem/1.8 #F4F4F0 (address; hours; links Work, Services, Process, Fees, Studio, People, Journal, Newsletter; email + phone). Bottom line 0.75rem #A9B3AE "© Omote Studio · Port Avery". | — | — |

**Photo positions on home: 14** (img-01 … img-14; ≥8 ✔), all distinct, none repeated on the page.
**Home words (en):** H1 ≈40 + H2 4×≈45 + H3 ≈15 + H4 ≈135 + H5 3×≈65 + H6 ≈130 + H7 ≈40 ≈ 735 (≥250 ✔; H4 two paragraphs + H6 three columns = ≥3 narrative paragraphs ✔).

### 4.1 Narrative paragraphs (draft; rewrite freely, keep the facts)
1. (H4) "Omote Studio opened in 2013 in a former ship-chandler's on Wharf Lane, Port Avery. We design packaging for specialty food — bakers, cheesemakers, salt works, preserve kitchens — brands small enough that the pack is their only salesperson in the shop."
2. (H4) "Every pack starts as a dieline on the white bench and a stack of plain white samples, folded until the structure holds. Only then does artwork go on. We stay with a brand through its reprints: 212 runs so far, most of them with the artwork unchanged."
3. (H6) "Send: the product, your current pack or a sketch, and where it will sit on the shelf. We mark it up: Tomás and Amara go through the dieline, the face and the print spec with you for 90 minutes. You leave with: a marked-up dieline, a list of fixes in order, and a fixed quote."
- Case results (H2, ≈25 words each): see §8 cases.

### 4.2 Comparison with recent homes (structure must not repeat)
| Theme | Home order |
|---|---|
| Henshu Studio | split hero on slate panel + logo row, fixed issue rail · studio note · case essay (stage left + board) · dark ruled cover shelf · case essay (stage right) · flat-plan strip · parallax press band · case essay · commission · inset letter band |
| Enshu Academy | full-bleed dark photo hero + tick strip + booking bar · drill-day timeline · scenarios masonry · ghost band · facilitators · cohorts · private · journal rows · letter/contact |
| Shokan Studio | circle-masked photo + stamps + giant numeral hero · findings (bubble chips on a card row) · thirty-day node map · one proof · numbers panel · parallax photo band · three offers · questions · request panel |
| Kikaku Office | slit-to-window hero · keeps (device frames) · dashed centre-spine timeline · one session day · fees + case cards · journal + signup · parallax band + booking |
| **Omote Studio** | **bracketed four-tile collage hero with headline beside + stats row · four pinned turntable case stages (results first) · "On shelf" interlude with parallax disc · paper studio band with photo sticker + reprint log · three stacking carton-flap services · one outlined booking frame · notes + letter · giant-wordmark footer** |

Why not alike: no recent home puts the results first as full-viewport pinned stages (Henshu's cases are alternating essays with boards; Kikaku's cases are cards); none has a turntable platter + arm + bracketed sleeve; the services are a sticky stack of ear-tabbed flaps, not offer cards (Shokan) or a ruled shelf (Henshu); the hero is a bracketed tile collage on black with a starburst, not a circle-masked photo with stamps (Shokan), a slit window (Kikaku), a slate split (Henshu) or a full-bleed photo (Enshu); there is no timeline, spine, node map, masonry, logo row, team grid or Q&A.

---

## 5. Inner pages (10 pages + Journal list + 1 post; main menu 7 + "Book a review" pill, footer the rest)

| Page | Slug | Key content | Techniques | Images (head label · body; no repeat within the page) | Form |
|---|---|---|---|---|---|
| Work | work | the four cases as long reads: brief, the shelf they had to win, structure (board, style, closure), face (what changed), print (process, finish), result in plain facts, reprints; then "More packs on shelf": 8 further packs as dotted-leader ledger rows (brand · format · since) | head; T1 ×4 stages each followed by a 2-column text block (≈180 words); T3 sticker "On shelf" on img-15 | head img-04 · img-05…img-12 (stages), img-15 | — |
| Services | services | three main services (flaps) + three smaller: reprint updates, press-check attendance, range system; who each is for, what you get, typical length | head; T2 ×3; ledger rows; T3 brackets on img-17 | head img-09 · img-17 | — |
| Process | process | four stages (§8) as four flaps: what happens, who leads, how long, what you receive; "What we need from you" list | head; T2 ×4; T3 brackets on each flap photo | head img-10 · img-02, img-17, img-03, img-16 | — |
| Fees | fees | **price table** (§8, 6 rows) inside one flap; payment terms; what is not included (printing, board, freight, translations); how quotes work | head; T2 flap with ear "Price list 2026"; T3 sticker "Excl. VAT" | head img-11 · img-16 | — |
| Studio | studio | founded 2013 by Ana Kovač; the white bench; why only food; how we work (one lead per brand, ≤5 brands in production); a day at the studio; reprint log (full); the paper band layout of H4 extended | head; paper band; T3 sticker "Since 2013", ledger corners | head img-12 · img-18, img-14 | — |
| People | people | 7 named people (§8) as a ledger: name ······ role, with a 2-line note each (what they own, which brands) — **not a team grid** | head; T3 brackets + sticker "Seven" on img-18; ledger rows | head img-04 · img-18 | — |
| Book a review | book | the dieline review: what it is (90 min, studio or video call), what to send (three flaps: product, current pack or sketch, the shelf), slots (Tue/Thu 10:00 and 14:00), fee €650 credited within 60 days, reply within 2 working days; **booking form slot** | head; T2 three flaps; T3 sticker "90 min" on img-02 | head img-13 · img-02 | contact slot + mailto fallback (review@) |
| Contact | contact | address, studio hours, phone, two emails, how to find us (harbour tram line 2 to Wharf Lane, 4 min walk; cycle racks in the yard), visits by appointment; **contact form slot** | head; T3 brackets on img-18 | head img-12 · img-18 | contact slot + mailto fallback (studio@) |
| Newsletter | newsletter | "The Facing": what each letter contains, cadence (first Wednesday of each month, 08:00), a sample letter outline, privacy line; **newsletter slot** (paper band variant) | head | head img-11 | newsletter slot |
| Journal | journal | posts list (role `posts`, empty content) — dated rows as H7 (date / category / title, 1px rules) on dark | — | — | — |
| Post | white-samples-before-artwork | "Why we fold white samples before any artwork" — category Structure; tags dielines, white-samples | head (platter label img-03); body photo with brackets + "Note" sticker | head img-03 · img-17 | — |

theme-meta `pages`: home, about (→ studio), news (→ journal), article (→ post), category (Structure), tag (dielines), newsletter (→ newsletter page), contact (→ contact page). ≥9 reachable pages ✔. Extra posts (short, dated): 2026-11-25 Print "Halden's round box, sixth reprint"; 2026-11-11 Shelf "Reading a deli shelf at eye level"; 2026-10-28 Structure (the main post). Categories: Structure, Print, Shelf. Tags: dielines, white-samples, reprints, tins.

---

## 6. Colour (reference relation and lightness kept; hue moved from lime to emerald — reason below)

| Role | Hex | Share (first screen / page) | Source token |
|---|---|---|---|
| Ground (page, heads, stages, footer) | **#141416** | ~70% / ~70% | tok(a) ground #141416, unchanged |
| Grain overlay | SVG noise, opacity .07, overlay | all | tok(a)(e) grain on everything |
| **Signal emerald** (h1, section words, numerals, labels, brackets, sticker, pills, flap 02, the one CTA) | **#2FD79B** | ~10% / ~9% | tok(a) lime #A5E02E role; HSL lightness 51% vs lime 53% (−2%), hue moved to emerald |
| Row emerald (paper-band numerals ≥3rem, flap 03 numeral, checker/sticker on paper, hover) | **#0B8F62** | 0% / ~2% | row hex |
| Deep emerald (links and small text on paper) | #08724E | 0% / <1% | row hex −8% lightness, for ≥4.5:1 on paper |
| Paper (H4 band, flap 03, Newsletter page band) | **#F4F4F0** | 0% / ~14% | tok(a) paper #F4F4F0, unchanged |
| Ink on paper / on emerald | #141416 | text | tok(a) ink #141416 |
| Off-white text on dark | #F4F4F0 | text | tok(a) |
| Dim text on dark (labels, captions) | #A9B3AE | text | stage-a |
| Letter panel | #1C1C1F | ~2% | ground +3% lightness |
| Hairlines on dark | rgba(47,215,155,.4) | lines | tok(d) "1px lime at 40%" |
| Photos | high-key whites, kraft, pale board, small colour only inside the packs | ~25% first screen | tok(e) light work tiles on black |

**Why emerald, not lime:** the design-plan row fixes the palette family (emerald, #0B8F62; "emerald / white on near-black") and lime is already the identity of the reference; emerald keeps the role, lightness and proportion (one saturated signal colour ~10% on a ~70% near-black ground with one paper counter-band) while reading as fresh produce for a food-packaging studio. Every other hex is the reference's own.
Contrast: #2FD79B on #141416 ≈ 9.9:1 ✔; #141416 on #2FD79B ≈ 9.9:1 ✔; #F4F4F0 on #141416 ≈ 17:1 ✔; #A9B3AE on #141416 ≈ 8.7:1 ✔; #08724E on #F4F4F0 ≈ 5.4:1 ✔; #0B8F62 on #F4F4F0 ≈ 3.7:1 (only ≥3rem numerals/shapes) ✔.
**First-screen saturated share ≤55%** (vivid); expected 8–14%. No emerald background bands larger than one flap; no emerald in the photos.

---

## 7. Type (font_direction: serif)

- **Latin display:** Cormorant Garamond (600 roman, 600 italic, 500 roman) — the row's serif; set huge, tight and uppercase where the reference sets Panchang 800 uppercase (tok(b)). **Latin labels / nav / body:** Source Sans 3 (variable wght 200–900). Both self-hosted woff2 in `assets/fonts/`, declared in theme.json `settings.typography.fontFamilies` with `fontFace` (editor iframe and front end load the same files); listed in theme-meta `fonts[].files` with license (OFL) + `licenseFile`; family names in readme.txt.
- **CJK:** headings **Noto Serif TC** (zh-TW subset) / **Noto Serif JP** (ja subset) — Ming-style serif, bundled subset woff2 declared in theme.json fontFace (Hokuto/Hada workaround; the zh subset script is broken). CJK body uses system fonts (no bundled CJK font in body stacks, no Japanese font in the zh stack). style.css uses `:lang(` rules → copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once` it.
- **Stacks:**
  - display en/fr/de: `"Cormorant Garamond", "Cormorant", Garamond, "Times New Roman", serif`
  - body / labels en/fr/de: `"Source Sans 3", "Source Sans Pro", system-ui, -apple-system, "Segoe UI", sans-serif`
  - `:root:lang(zh*)` display: `"Cormorant Garamond", "Noto Serif TC", "Songti TC", "PMingLiU", serif`; body: `"Source Sans 3", "PingFang TC", "Microsoft JhengHei", sans-serif` (system only)
  - `:root:lang(ja)` display: `"Cormorant Garamond", "Noto Serif JP", "Hiragino Mincho ProN", "Yu Mincho", serif`; body: `"Source Sans 3", "Hiragino Sans", "Yu Gothic", sans-serif` (system only)
- **Scale** (16px root; source token in brackets):
  | Use | Size / weight / line-height |
  |---|---|
  | Interlude word (theme.json `huge`) | **11.75rem** / 600 / 1, uppercase [tok(b) "Side A" 187px]; 390: 4.25rem |
  | Service numeral | 11.875rem (190px) / 600 / 0.8 [tok(b) 190px]; 390: 6rem |
  | Footer wordmark | clamp(4.25rem, 14.2vw, 13rem) / 600 / 0.85 [tok(b) wordmark 1360×190] |
  | Hero h1 (theme.json `display`) | **6.25rem** / 600 / 0.92, −0.01em (largest text ≥4.25rem ✔) [tok(b) wordmark, scaled to a beside-photo column]; 1280: 4rem; 390: 3rem |
  | Section word (S1) | 6.5rem (104px) / 600 / 0.95, −0.01em, uppercase [tok(b) 104/98.8px, −2px]; 390: 3.25rem |
  | Case numeral (T1) | 7rem / 600 / 0.9 [tok(b) "01" 72px extended ≈ 112px condensed serif]; 390: 4.5rem |
  | Inner h1 | 4.25rem / 600 / 0.98 uppercase; 390: 2.5rem |
  | Book title | 5rem / 600 / 0.95 |
  | Sub-head / case title / flap title | 2.5–3rem / 600 / 1.05 uppercase [tok(b) sub-heads 40/48px] |
  | Stats numeral | 3.5rem / 500 / 1, lining tabular |
  | Body | Source Sans 3 1rem / 400 / 1.75 [tok(b) body 13–14px, 1.5–2; raised to 16px for reading] |
  | Labels, captions, nav, eyebrows | Source Sans 3 0.6875–0.8125rem / 600–700, uppercase, .08–.16em [tok(b) Montserrat 11–13px, +1 to +1.54px] |
  | Sticker word | Cormorant 600 italic 1.125rem / 1 |
- zh-TW / ja: display sizes ×0.75, body line-height 1.85; uppercase and letter-spacing on labels dropped (letter-spacing .06em); the interlude word and footer wordmark stay Latin in all languages (decorative, aria-hidden duplicates); fr/de `hyphens: auto` on body and on h1/section words (German compounds at 6.5rem: allow `overflow-wrap: anywhere` on section words <782px).

---

## 8. Fixed facts (brand.md must match; identical in every language)

- **Name / place:** Omote Studio — packaging design for specialty food brands. Unit 3, Saltmarsh Yard, 21 Wharf Lane, Port Avery (fictional), in a former ship-chandler's. Founded **2013** by Ana Kovač. **7** people around one white bench (5.4 m). **48** food brands packed since 2013; **640** SKUs on shelf today; **212** reprint runs with artwork unchanged; never more than **5** brands in production at once; one lead designer per brand.
- **Hours:** studio Mon–Fri 09:00–17:30; dieline reviews Tue & Thu at 10:00 and 14:00 (studio or video call); visits by appointment; closed weekends and public holidays. Enquiries answered within **2 working days**.
- **Daily routine (brand.md "day"):** 09:00 the day starts at the white bench with yesterday's white samples; 09:30–12:30 structure and dielines; 13:30 artwork goes onto the flat dielines; 16:00 printed proofs are folded and set on the test shelf at eye level; 17:00 the turntable shots of the day's packs are filed.
- **Process (4 stages; Process page, H6):** 01 Dieline review — 90 minutes (we mark up your current pack or sketch) · 02 Structure & white samples — 2–3 weeks (board, style, closure; plain samples folded and tested on a shelf) · 03 Face & artwork — 3–4 weeks (the face that meets the aisle, then every panel, on the real dieline) · 04 Press check & first run — 1–2 days at the printer (we sign off the sheets with you).
- **Price list (6 rows; EUR, excl. VAT; printing, board and freight not included):**
  | Service | Unit | Price |
  |---|---|---|
  | Dieline review (90 minutes) | one-off | €650 |
  | Structure & dieline | per format | from €4,800 |
  | Pack graphics | per SKU | from €2,200 |
  | Range system (up to 6 SKUs) | per range | from €14,000 |
  | Press-check attendance | per day + travel | €520 |
  | Reprint update | per SKU | €480 |
  The review fee is credited against any project booked within 60 days. Payment: 40% on start, 60% on approval of print files. Home H5 shows: flap 01 "From €4,800 per format", flap 02 "From €2,200 per SKU", flap 03 "Press check €520 per day"; H6 shows €650.
- **People (7):** Ana Kovač — founder and creative director; Tomás Ferreira — structural designer (dielines, white samples); Amara Okafor — lead graphic designer (the face); Daniel Weiss — production and print (attends every press check); Sofia Lindqvist — type and illustration; Chloé Martin — designer; Ravi Menon — studio manager and bookings.
- **Cases (4; home and Work show all four; brands fictional):**
  1. **Fennick Bakehouse** — crackers; tuck-end cartons, 3 SKUs; regional grocers; on shelf since 2023; **4** reprints unchanged. Lead: Amara Okafor. Result: "One face for three flavours, readable from the end of the aisle; reprinted four times without a change to the artwork."
  2. **Halden Creamery** — washed-rind cheese; round poplar box with a printed paper lid; on shelf since 2021; **6** reprints. Lead: Tomás Ferreira. Result: "A lid that reads from above in the counter fridge and a band that survives the cheese wire."
  3. **Tidewell Salt Co.** — flake sea salt; printed tins, 2 sizes; on shelf since 2024; **3** reprints. Lead: Sofia Lindqvist. Result: "Two tins, one lid pattern; the small tin now sits by the till as well as on the shelf."
  4. **Marrowby Preserves** — jams; jar labels + gift sleeve, 5 SKUs; on shelf since 2022; **2** reprints. Lead: Chloé Martin. Result: "Five labels and one sleeve; the sleeve flattens for shipping and folds in four moves."
- **Reprint log (H4, Studio page):** Fennick Bakehouse cracker carton …… 4 reprints · Halden Creamery round box …… 6 reprints · Tidewell Salt tins …… 3 reprints · Marrowby Preserves gift sleeve …… 2 reprints · 2013 — studio opens on Wharf Lane …… now.
- **More packs on shelf (Work page ledger, 8, fictional):** Ostrava Mill flour sacks · Quarry Lane Coffee bags · Little Sorrel teas · Brindle & Daughter mustard · Calder Oats · Sweetfern Honey · Kestrel Hill olive oil · Pelham Smokehouse.
- **Contact:** studio@omote-studio.example (Contact fallback, newsletter fallback); review@omote-studio.example (Book page fallback); +00 20 7946 0731. Harbour tram line 2 to Wharf Lane, 4 minutes on foot.
- **Newsletter:** "The Facing", monthly, first Wednesday of each month at 08:00.

---

## 9. Scroll effects & parallax

Three sp effect families on the home page (limit 3): **parallax**, **reveal-up + stagger**, **count**; plus two theme-CSS motions that are not sp classes (sticky stacking and the label spin), both off under reduced motion / `?sp-static` / editor. Set in style.css (CSS variables only; sp-scroll files copied unchanged): `.sp-reveal { --sp-dist: 24px; --sp-dur: .7s; }` and the easing `cubic-bezier(.22,1,.36,1)` (stage-a: Framer appear ≈600–800ms, ease-out, 20–40px).

| Effect | sp-* class | Block | Source (reference) | Trigger / time / easing |
|---|---|---|---|---|
| **Parallax — hero tiles** | `sp-parallax` on tile B (`--sp-par: 10%`) and tile A (`--sp-par: 6%`); moving layer = `figure>img`; brackets, captions, sticker and headline outside the layer | H1 | Monaka hero tiles drift at different speeds as the page scrolls (tok(g); stage-a table row 2) | CSS scroll-driven `animation-timeline: view()`, sp-scroll.js IO fallback; linear; mobile tile B only at 6% |
| **Parallax — interlude disc** | `sp-parallax` on `om-interlude__disc` (`--sp-par: 10%`, `figure>img` img-13); the "On shelf" word is a sibling | H3 | Monaka "Side A" record drifting under the word (`ref/scroll-monaka-5200.png`) | linear; mobile `--sp-par: 6%` |
| Reveal up + stagger | `sp-reveal sp-reveal--up` on each T1 caption column (no stagger), on the H4 statement+paragraph group; `sp-stagger` on the H4 reprint log and H7 notes list with `sp-reveal sp-reveal--up` on each row | H2, H4, H7 (Work and Studio pages the same) | Monaka sections/rows fade and rise on enter (stage-a row 3: ≈600–800ms, stagger ≈80ms, ease-out) | IO, .7s, `cubic-bezier(.22,1,.36,1)`, 24px; stagger .12s (sp default) |
| Count | `sp-count` (alone, no sp-reveal — nothing is hidden) on the three stats numerals | H1 stats row | Monaka "01 / 04" counters on enter (stage-a row 6, ≈1s ease-out) | IO, 1.2s easeOutCubic (sp default), final string restored ("640") |
| Sticky stage / flap stack (not sp) | plain CSS `position: sticky` | H2 stages, H5 flaps (Work, Services, Process) | Monaka works stage pinned 900px in a 3997px section; services cards stack (stage-a rows 1 and 4) | scroll position, linear; ≥782px only |
| Label spin (not sp) | theme CSS `om-spin 18s linear infinite` on `om-disc__label` | H2, inner heads | Monaka vinyl spinning | continuous; off under reduced motion / `?sp-static` / no-JS / editor |

- **No reveal** in the hero (H1), the interlude word, the flaps (sticky + transform would fight), the booking frame (H6), any form (H7 letter, Book, Contact, Newsletter), the price table, or legal text. No horizontal scrollers.
- `.sp-reveal` on home: 4 caption columns + 1 + 5 + 3 = 13 elements in 3 blocks (H2, H4, H7) of 8 blocks ✔ (≤60%).
- Parallax kept on mobile (6%). Verify with `check-parallax.mjs` (≥6px desktop and mobile, ≤1px under reduced motion; ≥3 reveals hidden before entering; none transparent at the bottom).

---

## 10. Images (18; one STYLE for all)

**Imagery: photo** (stage-a IMAGERY = photo → documentary/still-life photography STYLE; the reference shows its work as photographed objects).

STYLE: `High-key bright documentary still-life photograph, soft even daylight from a large north window, clean white workbench or white seamless surface, packaging design studio for specialty food, unbranded cartons, dielines, white board samples, tins, jars and boxes, natural kraft, pale board white, soft greys, small muted colour fields only on the packs, crisp focus, 50mm lens, gentle soft shadows, calm precise mood, generous white space, modern international studio, diverse adult hands when people appear, faces out of frame or turned away, no text, no letters, no numbers, no legible type on any pack, label or sheet, no logos, no brand marks, no Japanese elements.`

| id | Subject / composition | Ratio / px | Used on (★ = home) |
|---|---|---|---|
| img-01 | **KV tile A:** one finished tall tuck-end carton standing on the white bench, three-quarter view, a second carton lying flat behind it; muted wheat colour field on the face, no type | 4:5, 1200×1500 | ★ H1 tile A |
| img-02 | **KV tile B:** top-down flat printed dieline sheet on the white bench — die-cut outline with crease lines, panels with soft colour fields, a steel rule and a scalpel at the edge | 16:10, 2000×1250 | ★ H1 tile B; Process; Book |
| img-03 | **KV tile C:** a stack of plain white board sample cartons, some folded, some flat, on the bench | 3:2, 1600×1067 | ★ H1 tile C; Process; post head |
| img-04 | **KV tile D:** top-down cluster of round printed tins (lids up, plain colour fields, no type) on white | 1:1, 1200×1200 | ★ H1 tile D; Work head; People head |
| img-05 | Sleeve 01: Fennick cracker carton front, straight-on, standing on white seamless | 290:365 (≈4:5), 1160×1460 | ★ H2 case 1; Work |
| img-06 | Sleeve 02: round poplar cheese box, side view with printed paper band, on white | 4:5, 1160×1460 | ★ H2 case 2; Work |
| img-07 | Sleeve 03: tall flake-salt tin standing, a small tin beside it, on white | 4:5, 1160×1460 | ★ H2 case 3; Work |
| img-08 | Sleeve 04: preserve jar in a folded paper gift sleeve, on white | 4:5, 1160×1460 | ★ H2 case 4; Work |
| img-09 | Label 01: top-down of crackers' carton top flap and a few crackers on a white plate (centred, fills a circle) | 1:1, 1000×1000 | ★ H2 case 1 label; Work; Services head |
| img-10 | Label 02: top-down of the cheese box lid (paper lid, soft colour field, no type) | 1:1, 1000×1000 | ★ H2 case 2 label; Work; Process head |
| img-11 | Label 03: top-down of a salt tin lid with a scatter of salt flakes | 1:1, 1000×1000 | ★ H2 case 3 label; Work; Fees head; Newsletter head |
| img-12 | Label 04: top-down of a jam jar lid with a square of linen and a spoon | 1:1, 1000×1000 | ★ H2 case 4 label; Work; Studio head; Contact head |
| img-13 | Interlude: top-down white product-photography turntable (round platter) with three small packs on it, white seamless around | 1:1, 1400×1400 | ★ H3 disc; Book head |
| img-14 | Studio: hands folding a white sample carton on the bench, person in an apron seen from the side, face out of frame | 3:4, 1200×1600 | ★ H4; Studio |
| img-15 | The shelf: a specialty deli shelf at eye level with rows of unbranded packs (cartons, tins, jars), bright store light | 16:9, 2000×1125 | Work ("On shelf") |
| img-16 | Press check: carton sheets at the delivery end of a press, two hands holding a printed sheet under a viewing light, loupe | 3:2, 1600×1067 | Process; Fees |
| img-17 | Structure: a flatbed sample cutting table cutting white board, the cut sheet half lifted | 3:2, 1600×1067 | Services; Process; post body |
| img-18 | The studio room: one long white bench, shelves of packs along the wall, tall windows, morning light, nobody in shot | 16:9, 2000×1125 | Studio; People; Contact |

18 images (within 12–18). Home uses 14 (★). Each webp ≤300 KB, ≤2000px; 0 cut-outs. Inspect each with Read; regenerate any frame with legible text, logos, brand marks, broken hands, or style drift (dark moody grade, saturated colour, food close-up instead of packaging). Lids (img-09…12) and img-04/img-13 must be centred so they survive a circle crop.

---

## 11. Responsive rules

- **390px:** hero per §3 (in flow; no vertical text; no absolutely positioned labels in the first screen; sticker/checker/glyphs/tile D/captions hidden). T1 stages unpinned and stacked; T2 flaps unstacked; S1 heads word 3.25rem with index below. H3 disc 300px, word 4.25rem (mix-blend kept), corner labels as three stacked lines above/below. H4 photo full width above text, sticker 64px on its corner (it is below the first screen). H6 three columns stack with 1px horizontal rules; fee line keeps price right `nowrap`. H7 rows then the letter panel. Footer meta row stacks, wordmark `14.2vw`. No horizontal overflow at 390, 800 and 1280 (`html, body { overflow-x: clip }`; sticker rotation stays inside its picture wrapper's padding).
- **782–1023px:** T1 stage grid `1fr 1fr` (platter + caption; sleeve under the caption at 200px), arm hidden; flaps sticky with ears.
- **Header:** nav collapses to the menu toggle below 1100px; centre tagline hidden below 1200px.
- **Price table** (Fees page) at ≥782px: **full container width** (flap width, i.e. viewport − 2×58px), 3 columns (Service | Unit | Price), price column `white-space: nowrap; text-align: right; width: 1%`, never clipped at 800 or 1280; 1px rules (rgba(47,215,155,.4) on dark / #141416 at 20% on paper), Source Sans 3 1rem service, 0.8125rem caps unit, Cormorant 600 1.5rem price. **Every table at <782px stacks:** each row a block — service (Source Sans 3 600), then "Unit · Price" on one line with the price right-aligned and nowrap.
- Reprint log and People ledger: dotted leader shrinks; value `nowrap`; at <420px the value drops under the label (leader hidden).

---

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)

- Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, its CSS and editor JS unchanged to `assets/`; `require` in functions.php. Read `pipeline/assets/forms/README.md`. Each form is its own dynamic block via `shippress_form_slot`; **never in the first screen** of any page (the turntable head fills the first screen of Book/Contact/Newsletter); **no sp-reveal** on any form or its wrapper.
- **Book a review page** (booking) and **Contact page:** `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`, `$fallback` = `ob_start()`-buffered literal button markup kept with its class and href: Book → "Write to book a review" → `mailto:review@omote-studio.example?subject=<forms_contact_subject>`; Contact → "Write to the studio" → `mailto:studio@omote-studio.example?subject=<forms_contact_subject>`. Never a link to /contact/. With CF7/WPForms the plugin form renders; recommended fields for site owners: name, brand, email, phone (optional), what you make (product), current pack or sketch link, where it is sold, preferred slot (Tue/Thu 10:00 / 14:00, studio or video), message.
- **Newsletter page** (standalone page, not an alias of the posts list) and **home H7 letter panel:** `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'studio@omote-studio.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )`. Without plugins: required `type=email` field + submit; native mailto POST carrying the entered address; visible notice "This opens your email app to send the request. You are not subscribed until we reply." MailPoet (explicit id) / Mailchimp for WP first; CF7/WPForms only via an explicit newsletter form id. The footer links to the Newsletter page (no second slot).
- **Tokens** (style.css maps theme.json tokens to `--sp-form-*`):
  - Dark ground (home H7 panel #1C1C1F, Book/Contact form section on #141416): `--sp-form-surface #141416`, `--sp-form-text #F4F4F0`, `--sp-form-border rgba(47,215,155,.55)`, `--sp-form-accent #2FD79B`, `--sp-form-on-accent #141416`, `--sp-form-focus #2FD79B` (2px outline, 2px offset), labels #A9B3AE caps 0.75rem .12em.
  - Light ground (Newsletter page paper band #F4F4F0): `--sp-form-surface #FFFFFF`, `--sp-form-text #141416`, `--sp-form-border` #141416 at 35%, `--sp-form-accent #141416` (submit = ink pill, the paper band's ink-on-paper relation), `--sp-form-on-accent #F4F4F0`, `--sp-form-focus #08724E` (2px outline, 2px offset); labels #141416 at 70%.
  - Radius: inputs 0 (tok(d) r0 on rectangles), submit 999px (tok(d) pills). Inputs 52px tall, Source Sans 3 1rem; textarea min 160px; select with a 1px chevron; checkbox/radio 20px, `accent-color` = accent.
  - Error: text and border #FF8A80 (dark) / #B3261E (light), message 0.875rem under the field; success: #2FD79B text on rgba(47,215,155,.12) (dark) / #08724E on #E3F3EC (light).
  - Scope CSS to plugin classes (CF7, WPForms, MailPoet, MC4WP, Jetpack blocks) and `.sp-newsletter-fallback`; no global input/form selectors.
- **i18n (five languages, semantic keys in inc/i18n/en.php, extract with `L10N_SEMANTIC=1`):** `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email` (fallback label), `forms_contact_subject`, `forms_name`, `forms_brand`, `forms_phone`, `forms_product`, `forms_pack_link`, `forms_where_sold`, `forms_slot`, `forms_message`, `forms_error_required`, `forms_error_email`, `forms_success`. Translate the dynamic block attributes, not only visible pattern text. Pass `form-runtime-check.php` in five languages and `repo-gates.sh forms`; check CF7 styling at 390px and desktop on dark and light grounds (no submission).

---

## 13. Home acceptance checklist

1. Overlay header in three parts (dot + "OMOTE STUDIO." · centre tagline · one Navigation block + "Book a review" outline pill), emerald caps, not sticky; exactly one menu.
2. Hero: #141416 + grain; h1 "Packs that win the shelf." 6.25rem Cormorant 600 emerald **beside** (not over) the collage; caps statement + outline pill.
3. Collage of four packaging photos on the white bench (carton, dieline, white samples, tins) at staggered sizes/heights with emerald L-brackets and caps captions; "In market" 12-point starburst straddling the carton tile's corner; checker strip; asterisk; "× × ×"; tiles A and B drift in parallax at two speeds.
4. Stats row of three equal cells (48 · 640 · 212) with hairlines and counting numerals; all six KV items visible at 1440×900; at 390 the h1, statement, pill visible, no vertical/absolute labels.
5. "WORKS · 001" section head with platter glyph, 104px word, hairline, index.
6. Four turntable stages, one per viewport at ≥782px: grooved platter with a ringed lid label (spinning in motion mode), arm with emerald pivot/head at −6/6/14/22deg, bracketed pack front, 7rem numeral "0n / 04", uppercase title, two figures, result sentence, "▶ Read the case" pill, progress bars, "SCROLL ↓".
7. "On shelf" interlude: 540px disc photo in parallax with the giant difference-blended word across it and three corner labels.
8. Paper studio band: bracketed photo with "Est. 2013" sticker, uppercase statement, two paragraphs, reprint log with dotted leaders and corner box.
9. Three carton-flap service cards stacking with ears at left/centre/right; 02 solid emerald with ink; 190px numerals; prices nowrap.
10. One outlined booking frame with three columns, €650 fee line and the only solid emerald pill on the page.
11. Notes rows + "The Facing" letter panel with a working newsletter slot (email + submit + notice) without plugins; no reveal on it.
12. Footer meta row + giant "OMOTE STUDIO" wordmark + four columns.
13. 14 distinct photos on home, no repeats, no cut-outs; first-screen saturated share ≤55% (expected ≈8–14%).
14. auto-gates pass at 390/800/1280; check-parallax passes (desktop + mobile); no horizontal overflow; reduced motion, `?sp-static` and no-JS show everything (sticky off is fine, all content visible).
15. All numbers equal §8 (2013, 7 people, 48 / 640 / 212, case reprints, fees, hours).

---

## 14. Similarity table (target ≈80%; values from `reference-tokens.md`)

| Dimension | Reference (token) | This theme |
|---|---|---|
| Ground | #141416 + grain, ~72% (a) | #141416 + SVG grain .07, ~70% |
| Accent | lime #A5E02E ~10%, text/rules/sticker/one solid card (a) | emerald #2FD79B ~10%, same roles (row palette; lightness −2%) |
| Paper band | #F4F4F0, one band lower down (a) | #F4F4F0, H4 studio band + flap 03 |
| Ink | #141416 (a) | #141416 |
| First-screen saturation | ~10% lime (a) | ≈8–14% emerald (≤55% vivid cap) |
| Display type | Panchang 800 extended uppercase (b) | Cormorant Garamond 600 uppercase (row serif), same sizes |
| Wordmark / hero type | 1360×190px across the top (b) | h1 6.25rem beside the collage (row: beside-photo) + footer wordmark clamp(…13rem) full width |
| Section words | 104px / 98.8px, −2px (b) | 6.5rem / 0.95, −0.01em |
| Numerals | 72px (case), 190px (services) (b) | 7rem (case, serif), 11.875rem (services) |
| Sub-heads | 40/48px uppercase (b) | 2.5–3rem/1.05 uppercase |
| Labels | Montserrat 600–700 11–13px, +1–1.54px caps (b) | Source Sans 3 600–700 0.6875–0.8125rem, .08–.16em caps |
| Gutter / container | 40px, full-bleed, no max-width (c) | 40px (20px mobile), full-bleed |
| Section padding | 140px top (c) | 140px |
| Hero meta row | three cells place / tagline / year (c) | three equal stats cells at the hero foot; place/tagline/year row in the footer |
| Works stage | 3997px section, 900px sticky (c) | 4 × 150svh wrappers, 100svh sticky stages (min 720, max 960) |
| Disc | 610px vinyl, label ≈245px, 3px lime ring, drop shadow (e)(d) | min(610px, 42vw) grooved platter, 40% label, 3px #2FD79B ring, 0 30px 60px rgba(0,0,0,.45) |
| Tonearm | lime pivot ≈76px, white arm, lime head, off-record (e) | 76/46px pivot, 8px #EDEDE8 arm, 26×40 emerald head; −6→22deg across cases |
| Sleeve | 290×365, r0, 4 corner brackets (e) | 290×365, r0, 4 brackets 22px 1px emerald, 10px out |
| Work tiles | 330×200, 470×250, 250×160, r0, brackets, caps captions (e) | 272×340, 432×270, 240×160, 176 circle; r0; brackets; caps captions |
| Radius | 0 pictures; 999px pills/discs; 10px 10px 0 0 tab ears (d) | identical |
| Borders | 1px lime, 1px lime 40%, 2px ink on paper (d) | 1px #2FD79B, rgba(47,215,155,.4), 2px #141416 on paper |
| Brackets | L-shapes ≈22px arms, 1px (d) | 22px arms, 1px |
| Stickers | lime 8–12-point starburst 52–100px, −12deg, word inside (f) | 12-point #2FD79B 96px (72px inner, 64px mobile), −12deg, Cormorant italic word |
| Other decoration | 8-point asterisk 24–40px, "+ +", "× × ×", checker 200×18 (6px), record glyph 50px + hairline + "001" (f) | identical shapes and sizes in emerald/ink; platter glyph 50px |
| Service cards | 3 stacked folder tabs, ears L/C/R, one solid lime with ink (b)(d) | 3 sticky flaps, ears L/C/R (34% wide), 02 solid emerald with ink, 01 outline, 03 paper |
| About band | paper, photo 420×560 at x 136 with sticker, ledger with dotted leaders and box corners (e)(f) | paper, 420×560 at x 136 with sticker, reprint log with dotted leaders and 72px corners |
| Interlude | "Side A": disc + giant word 187px across it, three corner labels (scroll-monaka-5200) | "On shelf": 540px disc photo (parallax) + 11.75rem difference-blended word + three corner labels |
| Closing | 1px lime outlined box with a pill (scroll-monaka-9800 foot) | 1px #2FD79B outlined booking frame with the one solid pill |
| Imagery | flat work mock-ups and a grained portrait, light tiles on black (e) | high-key photos of real packaging work on a white bench, light tiles on black |
| Motion — tiles | slight parallax float (g) | `sp-parallax` 10% / 6% on two tiles |
| Motion — works | pinned stage, arm + sleeve swap by scroll (g) | sticky stages sliding over each other, arm angle steps, label spin 18s |
| Motion — services | sticky stacking cards (g) | sticky flaps, top 112px + 44px per flap |
| Motion — sections | fade + 20–40px rise, ≈600–800ms ease-out, stagger ≈80ms (g) | `sp-reveal--up` 24px .7s cubic-bezier(.22,1,.36,1), stagger .12s |
| Motion — counters | numerals on enter ≈1s (g) | `sp-count` 1.2s easeOutCubic |
| Ground inversion | dark → paper → dark hard cut (g) | one paper band (H4), hard edges |
