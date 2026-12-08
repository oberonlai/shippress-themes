# Todoke Workshops — Design spec (stage 1)

Row b52-6 · type **business** (category education-classes, track course: in-person cohorts, **not** an online course, so no Tutor LMS; WooCommerce compatible, not required) · archetype **horizontal-strip** · first_screen full-bleed-photo-info-bar · page_structure **day-schedule** · nav **overlay** · font_direction **sans** · palette_energy **quiet** · **IMAGERY: photo** (film-grain documentary photography).
Reference: https://tsuguvi.com/ja/ (company-brain product site: flat warm-grey stage, white headline lower-left with a mono eyebrow and a lime square, fixed bottom-right mono counter DAY / RECORDS / ANSWERS, one white pill in a fixed 76px header; scrolling turns a dust spiral into a ring of slat-cut documentary photographs; "What it reads" ledger rows with giant 56px row text over the dimmed ring). Secondary: https://steeq.jp/ (paper-grain #F4F4F4 ground, 8px-gap photo mosaic 915x686 + 451x338 stack, docked labels). Screens in `brand/ref/`, measurements in `brand/reference-tokens.md`, cited below as `tok(a)`…`tok(g)`.
All facts in section 8 are binding for the home page, every inner page and all five languages (en, zh-TW, ja, fr, de). Photographs, copy, names and the logo are our own; no reference photograph, text, logo, 3D scene or page layout is copied.

Brand in one line: **Todoke Workshops** runs hands-on accessibility workshops for in-house design-system teams who still find contrast errors in the last sprint. One table, one day (or two), five working sessions, a hand-off report. Every text colour in this theme passes WCAG 2.2 AA (an accessibility brand that fails contrast is a fail); where the reference sets white text on its grey stage (2.36:1) we set ink instead (7.52:1) — see section 6.

---

## 1. Borrowed signature techniques (three; all must be obvious at a glance — do not soften)

### S1. Mono counter: stats row under the photo + fixed bottom-right HUD (tsuguvi counter DAY / RECORDS / ANSWERS)
- **Source:** tsuguvi.com first screen (`ref/tsuguvi-first.png`; tok(b)(f)): three right-aligned mono rows at the bottom-right gutter (IBM Plex Mono 11px / 1.7, caps, label left, figure right, ~60 % opacity), bottom 22px, right edge at the 56px gutter; the figures climb as you scroll. Same mono voice in every eyebrow (12px, .1em caps, lime 8px square bullet).
- **Ours (home H1 foot, fixed HUD, every inner head):**
  1. **Stats row** (= row hero_footer `stats-row`) directly under the H1 band: a full-container row with a 1px top rule; four cells divided by 1px vertical rules; in each cell a **mono caps label left and a mono figure right on one baseline** — exactly the reference counter's "label …… figure" line, set larger: `HOURS 14` · `COMPONENT AUDITS 312` · `TEAMS 58` · `NEXT COHORT 12–13 JAN 2027`. Figures 1–3 carry `sp-count` (climb once on load, 1.2s easeOutCubic).
  2. **HUD** (desktop ≥1100px, home only): a fixed three-row mono block bottom-right (right 56px, bottom 22px; tok(f)) `HOURS 14 / AUDITS 312 / TEAMS 58`, 11px/1.7, right-aligned figures, with a 64px × 1px progress hairline above it that fills left→right with page scroll (theme CSS scroll timeline, see section 9). Decorative duplicate → `aria-hidden="true"`.
- **Inner pages:** every inner head ends in a 3-cell mini stats row with the same cell anatomy (page-specific figures, section 5).
- **Do not weaken:** mono typeface (IBM Plex Mono), caps labels, label-left/figure-right on one line, hairline rules, bottom-right placement of the HUD. Not big centred numerals, not icon tiles, not cards.

### S2. Slat-cut frame strip (tsuguvi photo ring)
- **Source:** tsuguvi.com scroll stage (`ref/scroll-tsuguvi-5400.png`, `-7200.png`; tok(e)): flat, r0, desaturated documentary photographs (3:4 portrait and 3:2 landscape) **cut into vertical slats** (~7px strips with gaps of the grey stage showing through), arranged in a ring — front frames larger, side frames smaller, on the flat warm-grey stage #A8A9A6. The dust spiral of the first screen resolves into this ring.
- **Ours (home H2 "One day, five frames"):** the ring flattened into a **horizontal strip** (row archetype horizontal-strip) on a full-bleed **#A8A9A6 stage**: five frames, one per session of the day, centre-aligned on one horizontal axis, **sizes rising to the centre** like the front of the ring (widths 12 / 17 / 34 / 17 / 12 % of the container; ratios 3:4, 3:4, 3:2, 3:4, 3:4), 8px gaps (steeq gap, tok(c)), r0. Each frame carries a **permanent slat overlay**: `repeating-linear-gradient(90deg, transparent 0 11px, rgba(168,169,166,.55) 11px 12px)` (1px stage-grey slat lines every 12px) as a `::after` with `content: ""` (no text). On entry each frame opens with `sp-reveal--wipe` (clip on the child figure), staggered left→right, and its slat overlay drops from `rgba(168,169,166,.95)` 4px-wide slats to the permanent 1px state (see section 9). Under each frame a mono caption: `09:00 TABLE AUDIT` … `16:30 HAND-OFF`.
- **Inner pages:** Programme (3-frame strip per day), About (3-frame strip "the room"), Stories (one slat frame per story head), Facilitators (strip of 4 working portraits, faces turned or soft).
- **Do not weaken:** slat lines visible on every strip frame in the final state; sizes visibly rising to the centre frame; the grey stage behind; 8px gaps; no rounded corners, no shadows, no captions on top of the photos.

### S3. Row ledger over a dimmed photo, with the mono eyebrow index (tsuguvi "What it reads")
- **Source:** `ref/scroll-tsuguvi-7200.png` (tok(f)): over the dimmed photo ring, full-width 1px white rules (~35 % opacity) separate rows; a small label cell at the left gutter (category + one-line note) and a **giant 56px row text** starting at x ≈293; above it the mono eyebrow with the lime square ("WHAT TSUGUVI READS"); at the left a rail "01 Connect / 02 … / Try it" with a 32px line before the current item (bright) and the others at 40 %.
- **Ours (home H3 "The day, hour by hour"):** a full-bleed band whose background is the dimmed room photograph img-07 (`sp-parallax`), deep overlay; **five ledger rows** of the day: left label cell (mono time `09:00` + one-line note) and right **3.5rem (56px) Inter Tight row text** ("Table audit", "Screen-reader pass", "Type and contrast lab", "Fix-it sprint", "Hand-off") starting at x 293 (tok(f)); full-width 1px rules rgba(255,255,255,.35). Above the rows: the eyebrow `■ THE DAY · 09:00–17:00` and an **index list** at the left of the section head: `—— 01 Day one` (bright, 32px line) / `— 02 Day two` / `— 03 Follow-up` / `— Book` (40 % white), each an anchor link to /programme/#day-one … /book/.
- **Inner pages:** Programme (Day one and Day two ledgers, full), Fees (price ledger on light ground with the same row anatomy, price right-aligned nowrap), Cohorts (open-dates ledger), Venue (access ledger), Book (process ledger). The **mono eyebrow with the lime square** sits above every H2 on every page.
- **Do not weaken:** row text at 56px desktop (not 32px), label cell at the left, full-width hairline rules, the photograph visible behind (overlay ≤ 78 %), the lime square on every eyebrow.

### Continuation into inner pages (each technique on ≥4 inner pages)
| Page | S1 stats row / mono counter | S2 slat frames | S3 ledger + eyebrow index |
|---|---|---|---|
| Programme | ✔ HOURS 14 · SESSIONS 10 · SEATS 12 | ✔ two 3-frame strips (Day one, Day two) | ✔ Day one + Day two ledgers, index list |
| Cohorts | ✔ FORMATS 3 · OPEN DATES 6 · SEATS 12 | — | ✔ open-dates ledger |
| Fees | ✔ COHORT €9,600 · SEAT €780 · FOLLOW-UP 90 DAYS | — | ✔ price ledger |
| Facilitators | ✔ PEOPLE 7 · SINCE 2019 · TEAMS 58 | ✔ 4-frame strip | ✔ roster ledger |
| Stories | ✔ STORIES 3 · FOUND 228 · FIXED 208 | ✔ one slat frame per story | ✔ outcome ledger per story |
| About | ✔ FOUNDED 2019 · AUDITS 312 · TEAMS 58 | ✔ 3-frame strip "the room" | — |
| Venue & access | ✔ ROOM 3 · STEP-FREE · 6 MIN FROM STATION | — | ✔ access ledger |
| Book a cohort | ✔ REPLY 2 DAYS · CALL 30 MIN · NEXT 12–13 JAN | — | ✔ process ledger (5 rows) |
| Contact, Newsletter, Journal, post | ✔ (head row) | — | eyebrow only |

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** tsuguvi.com opens on a **flat warm-grey stage #A8A9A6, full bleed**, with a loose **spiral of dust motes** drifting in the middle; a **small white headline lower-left** (43px / 500) under a **mono caps eyebrow with a lime square**; a **three-row mono counter bottom-right** (DAY 0121 / RECORDS 48,284 / ANSWERS 2,668); one white pill "Get notified" in a 76px header. Story: *scattered, unusable company knowledge becomes ordered and readable.* Signature motion: as you scroll, the specks gather and **resolve into a ring of slat-cut documentary photographs** (call centre, warehouse, meeting table, scanned sheets) while the **counters climb**; later the ring dims behind ledger rows.

**(2) Our translation (accessibility workshops for in-house design-system teams; same scene structure — loose specks resolving into documentary photographs of real work; same motion idea — a still stage that drifts, counters that climb, frames that open from slats; same image type — desaturated documentary photography).** The dust becomes the **"last-sprint specks"**: the small contrast errors scattered through a design system. The stage becomes a **film-grain photograph of the workshop table seen from above at a low angle, in sage-grey window light**: an open laptop running a screen reader (screen soft, nothing legible), over-ear headphones, a fan of grey contrast swatch cards, printed type-specimen sheets with large out-of-focus letter shapes, a loupe, blank sticky notes, two participants' hands at the edges. A **sparse field of fine specks** (our drawn SVG dots, not a figure) sits on the photo's upper half and settles on load — errors before the day starts. Row composition is full-bleed / below-photo / stats-row, so the reference's lower-left headline moves **below the photo** onto the ground, and its bottom-right counter becomes the **stats row** under the headline plus the fixed HUD. Scrolling, the specks "resolve" into the **slat-cut strip of five session frames** (H2) on the reference's own grey stage, and the ring-behind-ledger becomes **the day schedule ledger over the dimmed room photo** (H3).

**(3) KV checklist (all six visible in the first screen at 1440×900; #1, #3, #4, #5 also at 390×844)**
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Flat warm-grey stage #A8A9A6, full bleed, ~100 % of first screen | Film-grain full-bleed photograph of the workshop table (screen-reader laptop, headphones, grey swatch fan, type specimens, loupe, hands), sage-grey grade — the stage | y 0→548 at 1440×900, x 0→1440 edge to edge, header on top | `sp-parallax`, `--sp-par: 8%` (mobile 5%) | img-01 |
| 2 | Dust-mote spiral | ~70 fine specks (2–3px dots, white 55 % and ink 35 %, 3 of them lime #A9D44B) in a loose open arc over the photo's upper-right half | inline SVG `td-specks`, absolute over the photo Group, x 640→1300, y 90→420; sibling of the moving figure (does not move with it) | on load drift 10px toward the arc centre + opacity 1→0.6, 1.6s `cubic-bezier(.23,1,.32,1)` (transform/opacity only; final state static) | — (SVG) |
| 3 | White headline lower-left, 43/500 | H1 "Accessible from / the first sprint." Inter Tight 4.5rem/1.02 500, ink #17181A, **below the photo**, left at the 56px gutter | y 608→755, x 56→~760 | none (hero: no reveal) | — |
| 4 | Mono eyebrow with lime square | `■ TODOKE WORKSHOPS · ACCESSIBILITY FOR DESIGN-SYSTEM TEAMS` IBM Plex Mono 12px .1em caps, 8px lime #A9D44B square | y 576→592, x 56 | none | — |
| 5 | Bottom-right three-row mono counter DAY / RECORDS / ANSWERS | Stats row HOURS 14 · COMPONENT AUDITS 312 · TEAMS 58 · NEXT COHORT 12–13 JAN 2027 (mono label left, mono figure right) + fixed HUD HOURS / AUDITS / TEAMS bottom-right (≥1100px) | stats y 784→860 full container; HUD right 56 / bottom 22 | `sp-count` on 14 / 312 / 58 (1.2s easeOutCubic, once); HUD hairline fills with page scroll | — |
| 6 | One white pill CTA in a 76px overlay header | Overlay header 76px: wordmark left, nav, EN switch, **white pill "Book a cohort"** (the only CTA wording site-wide) | y 0→76 over the photo, pill right edge x 1384 | hover: pill background #E3E3DF, `.2s ease` | — |

The scene is mandatory: img-01 must show **laptop with headphones (screen reader), the grey swatch fan and printed specimen sheets on one table**. A generic meeting room, a whiteboard or people at monitors is a fail. Specks must be visible (not 1 or 2 dots, not a texture).

---

## 3. First-screen composition

**hero_composition: full-bleed · hero_text: below-photo · hero_footer: stats-row · hero_fingerprint: full-bleed/below-photo/stats-row**

- **full-bleed:** block `td-hero` = Group alignfull, two rows. Row 1 = Group `td-hero__photo sp-parallax` (`--sp-par: 8%`; `overflow: clip`; `position: relative`; height `min(61svh, 600px)` = 548px at 900 tall; min-height 320px) whose **direct child `figure>img`** is img-01, `object-fit: cover; object-position: 50% 58%`, r0, flush to both viewport edges and the top of the page. Top scrim for the overlay nav = `::before` on the photo Group (outside the moving figure): `linear-gradient(180deg, rgba(23,24,26,.46) 0, rgba(23,24,26,0) 150px)`, `content: ""`, pointer-events none. Specks SVG `td-specks` = absolute child of the photo Group (z-index above the figure, below the header), `aria-hidden="true"`. **No text on the photo** except the header.
- **below-photo:** row 2 = Group `td-hero__text`, ground #E3E3DF (tok(a) page ground), padding 28px 56px 0, 12-column grid, gap 24px. Eyebrow (S1/T3 style, section 7) cols 1–12 at y 576. H1 cols 1–7: "Accessible from<br>the first sprint." (Inter Tight `clamp(2.75rem, 5vw, 4.5rem)` = 72px at 1440 / line-height 1.02 / 500 / -0.02em / #17181A; two lines; y 608→755). Lede cols 9–12, bottom-aligned with the H1 (`align-self: end`): Hanken Grotesk 1.0625rem/1.6 #4A524D, ≈34 words: "Two days at one table with your own components. We audit, listen with a screen reader, fix contrast and type in your tokens, and hand back a report before your next sprint starts."
- **stats-row (hero footer):** Group `td-stats` cols 1–12, margin-top 28px (y 784), `border-top: 1px solid rgba(23,24,26,.22)`; grid `repeat(4, 1fr)`; each cell padding 18px 24px 22px 0 (first cell padding-left 0, others padding-left 24px), `border-left: 1px solid rgba(23,24,26,.22)` from cell 2. Cell = flex row `justify-content: space-between; align-items: baseline`: label IBM Plex Mono 0.6875rem/1.7 caps .08em #4A524D (`HOURS`, `COMPONENT AUDITS`, `TEAMS`, `NEXT COHORT`) — figure IBM Plex Mono 2.25rem/1 400 #17181A, `font-variant-numeric: tabular-nums`, `white-space: nowrap` (`14`, `312`, `58`, cell 4 figure 1.125rem "12–13 Jan 2027"). Figures 1–3 are paragraphs with class `sp-count` (no sp-reveal). Ends y ≈ 860; 40px ground below to the fold.
- **Overlay header (nav: overlay; one menu only):** `position: absolute; top: 0; left: 0; right: 0; height: 76px; z-index: 40` on the home page, transparent, padding 0 56px (tok(c) header 76, gutter 56). Left: wordmark = inline SVG mark 22×22 (two overlapping squares, one white outline, one filled #A9D44B 6×6 at the corner — the eyebrow square) + "Todoke Workshops" Inter Tight 1.25rem/500 -0.01em white. Right: **one** Navigation block (Programme · Cohorts · Fees · Facilitators · Stories · About; Hanken Grotesk 0.9375rem/500 white, gap 32px, sentence case as tok(b) nav), language switcher "EN" (same style), then the pill "Book a cohort" (#FFFFFF fill, #17181A text, Hanken 0.9375rem/600, height 40px, padding 0 18px, r999; tok(d)). After the hero the header scrolls away (no fixed bar on home; the HUD is the fixed element). Inner pages: same header absolute over the head photo band. White nav on the scrimmed photo ≥ 4.5:1 (verify at 1440 and 1280).
- **HUD:** `.td-hud` Group, `position: fixed; right: 56px; bottom: 22px; z-index: 30`, ≥1100px only, `aria-hidden="true"`, IBM Plex Mono 0.6875rem/1.7 caps, `mix-blend-mode: difference`, color #FFFFFF at 70 % (reads dark on the light ground and light on the dark band), grid `auto auto` gap 0 24px, figures right-aligned tabular; above it the 64×1px hairline (background rgba(255,255,255,.3)) with a child bar that scales X 0→1 via `animation-timeline: scroll(root)`. Shown only under `html.sp-js:not(.sp-no-motion)` inside `@supports (animation-timeline: scroll())`; hidden otherwise (screenshots, `?sp-static`, reduced motion, editor). It is a duplicate of the stats row, so hiding it loses no content.
- **Vertical budget 1440×900:** header 0→76 (over photo) · photo 0→548 · eyebrow 576 · H1 608→755 · lede 650→755 (right) · stats 784→860. All six KV items above the fold.
- **1280×800:** photo `min(61svh, 600px)` = 488; H1 `clamp` = 64px; lede cols 8–12; stats labels 0.625rem, figures 2rem; fits by y ≈ 790.
- **Mobile 390×844:** header 64px absolute over the photo (wordmark 1.0625rem left, menu toggle right; navigation in the core overlay; pill inside the overlay menu, plus the CTA below). Photo 390×340 (`object-position: 42% 60%` so laptop + swatch fan stay in frame), `--sp-par: 5%`; specks reduced to 30 (scale the SVG viewBox, `x 140→380`). Below: padding 20px; eyebrow (wraps to two lines), H1 2.5rem/1.05 (3 lines max), lede 1rem/1.6, then stats as a **2×2 grid** (cells: label on top, figure below, 1.75rem; NEXT COHORT cell 0.9375rem), 1px rules. **No vertical text, no absolutely positioned labels, nothing overlaps the H1; HUD not rendered.**
- **First-screen saturation:** reference measured ≈0 % (grey + white, tok(a)); stage-a cap **3 %**, target ≤1 %. Saturated pixels only in the lime squares (eyebrow, wordmark, 3 specks). img-01 graded sage-grey (S < 25 % everywhere; no coloured sticky notes, no blue screens, no warm wood).

---

## 4. Home blocks (order fixed)

Gutter `clamp(16px, 4vw, 56px)` (56 at 1440 → container 1328, x 56→1384; tok(c)). Section padding 160px top/bottom desktop, 88px at <782px (tok(c) 160px 56px); the booking band 220px (tok(c) closing band).

| # | Block (pattern slug) | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 0 | header | overlay header, one menu | section 3 | — | — |
| H1 | front-hero | KV: table, specks, series, stats | full-bleed / below-photo / stats-row (section 3) | img-01 | eyebrow + H1 (5 words) + lede (34 words) + 4 stats |
| H2 | front-frames | S2: one day in five frames; intro paragraph | full-bleed stage **#A8A9A6**, padding 160px 56px. Head grid: cols 1–5 eyebrow `■ ONE DAY, FIVE FRAMES` + H2 "Specks become a working day." (Inter Tight 4rem/1.08 500 #17181A); cols 7–12 narrative p1 (§4.1, Hanken 1.125rem/1.65 #17181A). Then the strip (S2): flex row `align-items: center; gap: 8px`, widths 12/17/34/17/12 %, ratios 3:4, 3:4, 3:2, 3:4, 3:4, margin-top 96px; each frame = Group `td-frame sp-reveal sp-reveal--wipe` > figure>img + slat `::after`; caption under each frame (Plex Mono 0.6875rem caps .08em #17181A, margin-top 12px): `09:00 TABLE AUDIT` / `11:00 SCREEN-READER PASS` / `13:30 TYPE AND CONTRAST LAB` / `15:00 FIX-IT SPRINT` / `16:30 HAND-OFF`. Parent `sp-stagger`. | img-02, img-03, img-04, img-05, img-06 | eyebrow + H2 + 75 words + 5 captions |
| H3 | front-day | S3: the day, hour by hour | full-bleed Group `td-day sp-parallax` (`--sp-par: 10%`, mobile 6%), min-height 900px, direct `figure>img` img-07 (`object-fit: cover`), overlay `::before` `rgba(46,54,49,.78)` (deep, outside the figure); content z above, padding 160px 56px, white text. Head: cols 1–3 index list (S3: Plex Mono 0.8125rem, line 32×1px before the current item, white; others 40 %); cols 4–12 eyebrow `■ THE DAY · 09:00–17:00` + H2 "The day, hour by hour." (4rem white) + one line "Lunch 12:30–13:30 at the table; two short breaks; nothing to install." Then 5 rows, full container, `border-top: 1px solid rgba(255,255,255,.35)` each + last border-bottom; row grid `237px 1fr` (row text starts at x 293, tok(f)); padding 28px 0; label cell: `09:00` Plex Mono 0.8125rem white + note Hanken 0.875rem/1.5 rgba(255,255,255,.78) ("Your 20 components, printed and pinned"); row text Inter Tight **3.5rem/1.1 500** white (tok(f) 56px), text-shadow `0 0 20px rgba(0,0,0,.25)` (tok(d)). Under the rows a link "Full two-day programme →" (Hanken 1rem/600 white, underline 1px offset 4px) → /programme/. Rows: `sp-stagger` parent, each row `sp-reveal sp-reveal--up`. | img-07 (background) | eyebrow + H2 + line + 5×(time, 8-word note, row text) |
| H4 | front-why | why contrast errors survive to the last sprint | ground #E3E3DF, padding 160px 56px, 12 cols. Cols 1–5: img-08 (4:5, r0, `sp-reveal sp-reveal--up`). Cols 7–12: eyebrow `■ WHY THE LAST SPRINT` + H2 "Most errors are already in the tokens." (Inter Tight 3rem/1.12 500) + narrative p2 and p3 (§4.1, Hanken 1.0625rem/1.7 #17181A, max-width 38rem) + a 3-row mini ledger (1px rules rgba(23,24,26,.22); label Plex Mono caps left, text right): `TOKENS` "Grey steps that were never checked against their backgrounds" / `COMPONENTS` "States drawn for the mouse, not for the keyboard" / `REVIEW` "Contrast checked once, at the end, on a screenshot". | img-08 | H2 + 150 words + 3 rows |
| H5 | front-formats | three cohort formats (steeq mosaic) | ground #F4F4F2 with the steeq paper grain (SVG `feTurbulence` noise at 4 % opacity as background-image of the section, tok(a) secondary), padding 160px 56px. Head: eyebrow `■ FORMATS` + H2 "Three ways to sit at the table." (4rem) left; right link "Compare formats and dates →" (/cohorts/). Mosaic grid (steeq, tok(c)): `grid-template-columns: 2fr 1fr; gap: 8px` — big tile left (img-09, 4:3, ≈884×663 at 1440) spans 2 rows; right column two 4:3 tiles (img-10, img-11, ≈436×327), r0. Each tile has a docked **white r6 card** inside, bottom-left inset 16px (steeq label chips + white cards, tok(d)), padding 16px 20px, max-width 86 %: number `01` Plex Mono 0.75rem #4A524D, title Inter Tight 1.5rem/1.2 500 #17181A ("Two-day cohort" / "One-day intensive" / "Audit clinic"), one line Hanken 0.9375rem #4A524D ("Your team, up to 12, both days of the programme"), price line Plex Mono 0.8125rem nowrap #17181A ("€9,600 per team" / "€5,200 per team" / "€2,400, half day"). Cards: `sp-stagger` on the grid, each tile `sp-reveal sp-reveal--up`. | img-09, img-10, img-11 | H2 + 3 × (title, 12 words, price) |
| H6 | front-table | who runs the table | ground #E3E3DF, padding 160px 56px. Cols 1–6: eyebrow `■ FACILITATORS` + H2 "Seven people who still ship components." (3rem) + narrative p4 (§4.1) + ruled list of 4 rows (1px rules; name Inter Tight 1.25rem/500 left, focus Hanken 0.9375rem #4A524D right): "Mirei Okada-Lund — colour and contrast tokens" / "Tomás Varga — screen-reader pass" / "Ayo Bensley — type and contrast lab" / "Ingrid Solheim — fix-it sprint and token repair"; link "All seven facilitators →". Cols 8–12: img-12 (4:5, r0), caption under it Plex Mono 0.6875rem caps "13:30 · TYPE AND CONTRAST LAB · COHORT 41". No reveal (keeps reveal blocks ≤60 %). | img-12 | H2 + 80 words + 4 rows |
| H7 | front-book | the single way to book | full-bleed **sage band #6A756E**, padding 220px 56px (tok(c)), white text. Cols 1–7: eyebrow `■ BOOK A COHORT` (white, lime square) + H2 "Bring your components. Leave with a report." (Inter Tight 4rem/1.08 500 white) + narrative p5 (§4.1, Hanken 1.125rem/1.65 rgba(255,255,255,.92)). Cols 9–12: 3-row ledger on sage (1px rules rgba(255,255,255,.35); label Plex Mono caps left, value right nowrap): `NEXT OPEN COHORT` 12–13 Jan 2027 / `TWO-DAY COHORT` €9,600 per team / `REPLY` within 2 working days; then the **white pill "Book a cohort"** (same as header pill; height 48px, padding 0 24px) → /book/. No reveal. | — | H2 + 60 words + 3 rows + CTA |
| H8 | front-notes | journal + subscribe | ground #E3E3DF, padding 160px 56px. Head: eyebrow `■ NOTES` + H2 "Notes from the table." (3rem) + "All notes →". Query Loop 3 latest posts as **S3 ledger rows** (no images): row grid `237px 1fr auto`, 1px rules rgba(23,24,26,.22), padding 24px 0: date Plex Mono 0.8125rem (`2026.11.24`), title Inter Tight 1.75rem/1.25 500, category Plex Mono caps right. Below, 48px gap, a white panel (#FFFFFF, r6, padding 40px 48px) split 5/7: left eyebrow `■ THE CONTRAST LOG` + "One letter a month: one component, before and after, and the dates of the next cohorts." (Hanken 1.0625rem); right the **newsletter form slot** (section 12). Rows `sp-stagger` + `sp-reveal--up`; the form panel no reveal. | — | H2 + 3 titles + 25 words + form |
| F | footer | address, hours, links | ground deep #2E3631, padding 96px 56px 40px, 4 columns Hanken 0.875rem/1.7 rgba(255,255,255,.82): wordmark + one line "Accessibility workshops for in-house design-system teams."; address (section 8) + room hours; links (Programme, Cohorts, Fees, Venue & access, Journal, Newsletter, Contact); emails + phone. Bottom row Plex Mono 0.6875rem caps: "© 2026 Todoke Workshops · Aldmere" left, "Every text colour on this site passes WCAG 2.2 AA" right. No second form in the footer (links to Newsletter). | — | — |

**Photo positions on home: 12** (img-01 … img-12; ≥8 ✔), all distinct, no repeats.
**Home words (en):** H1 ≈45 + H2 ≈90 + H3 ≈75 + H4 ≈180 + H5 ≈60 + H6 ≈110 + H7 ≈80 + H8 ≈45 ≈ 685 (≥250 ✔; p1–p5 = 5 narrative paragraphs ≥20 words ✔).

### 4.1 Narrative paragraphs (draft; rewrite freely, keep the facts)
1. (H2) "Every design system collects small errors: a grey that is one step too light, a focus ring that only shows on hover, an icon button with no name. Alone they are specks. In the last sprint they become a backlog. A Todoke cohort spends one working day turning them into frames you can fix."
2. (H4) "Most contrast errors are not drawn by tired designers. They are inherited from tokens that were never checked against the backgrounds they ended up on, and from components reviewed as static screenshots. By the time a release candidate is tested, fixing one grey touches forty screens."
3. (H4) "So we start where the errors start. Your team sends twenty components and the token file two weeks before the cohort. On the day we print them, pin them to the table and check every pairing by hand, then by ear with a screen reader, then in the type and contrast lab."
4. (H6) "Mirei Okada-Lund started the series in 2019 after six years maintaining a design system for a public-transport app. Every facilitator still works on a component library for at least half the year, so the examples on the table are from this year's work, not from a slide deck."
5. (H7) "Write to us with your team size, the components you want on the table and two possible dates. Hana Kessler replies within two working days and books a thirty-minute scoping call. Most teams sit at the table four to six weeks later; the hand-off report arrives within five working days of the cohort."

### 4.2 Comparison with recent homes (structure must not repeat)
| Theme | Home order |
|---|---|
| Tenji Studio | hero (booking bar) · studio · work · INSTALL process band · materials masonry · parallax band · fees table · people roster · journal + letter · brief band |
| Yobikomi Partners | split header · collage hero · case wall · numbers 2×2 · why (3 paragraphs + framed photo) · show-cycle tabs · cobalt request band · floor notes |
| Ajiwai Pictures | hero + info bar · centred brief · sticky kitchen day + call sheet · window parallax band · print spreads · colophon · rates list · book band · notes + letter |
| Rinsho Society | overlay header · hero · notice feed · brief band + tiles · half-and-half routine · congress parallax · calendar rows · three stories · join panel · digest band |
| **Todoke Workshops** | **full-bleed photo with specks, series name and mono stats row below · slat-cut strip of five session frames on the grey stage · day ledger with 56px rows over a dimmed parallax room · why (photo + paragraphs + mini ledger) · steeq 8px mosaic with docked white cards · facilitators (text rows + photo) · sage booking band · ledger notes + subscribe panel** |

Why not alike: no recent home has a horizontal strip of frames with sizes rising to the centre and visible slats; the day is a giant-type row ledger laid **over** a dimmed parallax photo (Ajiwai's day is a sticky column + call sheet on paper, Rinsho's routine a half-and-half photo split); the hero foot is a mono counter row in the reference's label/figure voice (Tenji's is a booking bar, Ajiwai's an info bar, Yobikomi's a logo row); formats are an 8px-gap mosaic with docked cards (not a masonry, not a case wall); the closing band is flat sage, not ink or cobalt. Signatures are not on `steps/used-refs.txt` (no giant cropped wordmark, no pinned portrait, no seam-cut diagonal).

---

## 5. Inner pages (11 pages + Journal list + 1 post; main menu 6 + pill, footer the rest)

**Inner head (all pages, S1 + T1-style continuation):** full-bleed photo band Group `td-head__photo sp-parallax` (`--sp-par: 6%`), height `clamp(280px, 42svh, 420px)`, direct `figure>img`, same top scrim, overlay header on it; **below the photo** on #E3E3DF: eyebrow (lime square, page name in mono caps), H1 Inter Tight **4.25rem**/1.04 500 (390: 2.5rem), lede 1.125rem (max 40rem) right-aligned to cols 8–12 when it fits, else under; then a **3-cell mini stats row** (S1 anatomy, figures with `sp-count` where numeric). No text on the head photo.

| Page | Slug | Key content | Techniques | Images (no repeat within the page) | Form |
|---|---|---|---|---|---|
| Programme | programme | Day one ledger (09:00 Table audit · 11:00 Screen-reader pass · 13:30 Type and contrast lab · 15:00 Fix-it sprint · 16:30 Hand-off), Day two ledger (09:00 Keyboard and focus · 11:00 Motion and reduced motion · 13:30 Forms and error messages · 15:00 Token repair · 16:30 Backlog hand-off); each row: what you do, what you leave with; what to send before (20 components, token file, 2 weeks ahead); what to bring (laptops, headphones) | S1 head; S2 two 3-frame strips; S3 two ledgers over dimmed img-07 band (Day one) and on light ground (Day two), index list | head img-13; strip img-02, img-03, img-04 / img-05, img-06, img-14; band img-07 | — |
| Cohorts | cohorts | three formats (steeq mosaic, as H5); open dates 2027 ledger (6 rows: date, place, seats left as "open"/"few", format); in-house cohorts at your office (within 3 hours of Aldmere; travel at cost) | S1 head; S3 dates ledger; mosaic | head img-09; img-10, img-11, img-15 | — |
| Fees | fees | **price ledger** (section 8, 6 rows) full width; what's included (printed kit, lunch, report, 90-day follow-up call); payment (50 % at booking, 50 % 14 days before; invoice in EUR, VAT added); cancellation (free up to 30 days before, 50 % after; date change once free) | S1 head; S3 price ledger | head img-15; img-08 | — |
| Facilitators | facilitators | 7 people (section 8) as a roster ledger: name (1.75rem), role, sessions led, one line of current library work; 4-frame strip of working portraits | S1 head; S2 4-frame strip; S3 roster | head img-12; strip img-03, img-05, img-10, img-16 | — |
| Stories | stories | 3 stories (section 8): team, what was on the table, what we found, what they fixed, outcome ledger (components / errors found / fixed in the sprint) | S1 head; S2 slat frame per story; S3 outcome ledgers | head img-04; img-02, img-06, img-11 | — |
| About | about | why the series exists; founded 2019; principles (we fix your components, not a demo; no overlays or plug-ins; no certificates promised; reports stay yours); the room in Aldmere; 3-frame strip | S1 head; S2 3-frame strip | head img-14; strip img-01, img-07, img-09 | — |
| Venue & access | venue | Room 3, 22 Weaver's Quay; step-free entrance and lift; hearing loop; quiet room; captioned sessions on request; adjustable desks; screen readers provided (NVDA on Windows, VoiceOver on macOS); arrival by tram (6 minutes from Aldmere Central); hours | S1 head; S3 access ledger | head img-16; img-01 | — |
| Book a cohort | book | booking/enquiry page: what to send (team, size, components, two dates), process ledger (section 8, 5 rows), first call free | S1 head; S3 process ledger | head img-10; img-06 | **contact slot** + mailto fallback (cohorts@) at `#book-form` |
| Contact | contact | address, office hours, phone, two emails, map-free directions | S1 head | head img-16 | **contact slot** + mailto fallback (hello@) |
| Newsletter | newsletter | "The Contrast Log": what each letter contains, cadence, privacy line | S1 head | head img-08 | **newsletter slot** |
| Journal | journal | posts list (role `posts`, content empty) rendered as S3 ledger rows (date · title · category) | eyebrow | — | — |
| Post | why-grey-on-grey-survives-review | "Why grey-on-grey survives design review" — category Method; tags contrast, tokens | S1 small head | img-13 | — |

theme-meta `pages`: home, about, news (→ journal), article (→ post), category (Method), tag (contrast), newsletter (→ newsletter page, standalone), contact (→ contact page). ≥9 reachable pages ✔. Extra short posts: 2026-11-24 Method "Testing focus rings on every background"; 2026-11-03 Cohorts "Spring 2027 dates are open"; 2026-10-13 Stories "Forty-one greys, fourteen tokens".

---

## 6. Palette (reference values kept; one plan colour added)

| Role | Hex | Share (page) | Source token |
|---|---|---|---|
| Ground | #E3E3DF | ~50 % page, ~35 % first screen | tok(a) tsuguvi page ground #E3E3DF, unchanged |
| Stage grey (strip section) | #A8A9A6 | ~10 % page | tok(a) tsuguvi journey stage #A8A9A6, unchanged |
| Paper (formats section) | #F4F4F2 + 4 % grain | ~8 % | tok(a) steeq ground #F4F4F4, 1 % toward the ground hue |
| Main sage (booking band, photo grade) | #6A756E | ~8 % page; photo grade in first screen | row hex (Rikyu-nezumi). **Added**, not replacing: tsuguvi has no brand colour beyond grey; the plan fixes the sage family, so sage takes the one coloured band and the photo grade |
| Deep (day overlay, footer) | #2E3631 | ~12 % | stage-a support deep; tsuguvi dims its ring toward ink #17181A — ours dims toward deep sage |
| Ink | #17181A | text | tok(a) tsuguvi ink, unchanged |
| Secondary text | #4A524D | text | ink lightened toward sage |
| White | #FFFFFF | cards, pill, text on dark | tok(a) tsuguvi foreground / pill |
| Rules on light | rgba(23,24,26,.22) | lines | tok(d) 1px rules (on light) |
| Rules on dark | rgba(255,255,255,.35) | lines | tok(d) white rules ~35 % |
| Accent lime | #A9D44B | <0.5 % (eyebrow squares, wordmark square, 3 specks, HUD bar, focus ring on dark) | tok(a) lime #A6E22E, lightness +3 % and saturation reduced (quiet row) — within ±5 % |

Contrast (computed): #17181A on #E3E3DF 13.8:1 · on #A8A9A6 7.5:1 · #4A524D on #E3E3DF 6.3:1 · on #FFFFFF 8.1:1 · #FFFFFF on #6A756E 4.8:1 · on #2E3631 12.4:1 · #A9D44B on #2E3631 7.2:1. **#6A756E is never text on light grounds (3.7:1)**; lime is never text on light. Reference white-on-#A8A9A6 (2.36:1) is replaced by ink on #A8A9A6.
First-screen saturation: reference ≈0 % → cap **3 %** (stage-a), target ≤1 %.

---

## 7. Type (font_direction: sans)

- **Latin display / headings:** **Inter Tight** (variable wght 100–900; we use 500 and 600). **Latin body / nav / buttons:** **Hanken Grotesk** (variable wght; 400, 500, 600). **Labels / eyebrows / counters / times / prices in ledgers:** **IBM Plex Mono** 400 (Latin subset only) — the reference's counter and eyebrow face (tok(b)); it is the S1/S3 signature, so it is the one extra family. All self-hosted woff2 in `assets/fonts/`, declared in theme.json `settings.typography.fontFamilies` with `fontFace` (editor iframe and front end load the same files), listed in theme-meta `fonts[].files` with license OFL + `licenseFile`; all family names in readme.txt.
- **CJK (sans, Hei-style gothic):** headings **Noto Sans TC** (zh-TW subset, 500) / **Noto Sans JP** (ja subset, 500), bundled subset woff2 via theme.json fontFace (Hokuto/Hada subset workaround; the zh subset script is broken). Body uses system gothic only (no bundled CJK font in body stacks; no Japanese font in zh stacks). Mono labels in zh/ja: Plex Mono for Latin digits/caps, falling back to the CJK body stack for characters. style.css uses `:lang(` → copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once` it.
- **Stacks:**
  - heading en/fr/de: `"Inter Tight", "Helvetica Neue", Arial, sans-serif`
  - body en/fr/de: `"Hanken Grotesk", system-ui, -apple-system, "Segoe UI", Arial, sans-serif`
  - mono: `"IBM Plex Mono", ui-monospace, "SFMono-Regular", Menlo, Consolas, monospace`
  - `:root:lang(zh*)` heading: `"Inter Tight", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`; body: `"Hanken Grotesk", "PingFang TC", "Microsoft JhengHei", sans-serif` (system only)
  - `:root:lang(ja)` heading: `"Inter Tight", "Noto Sans JP", "Hiragino Sans", "Yu Gothic", sans-serif`; body: `"Hanken Grotesk", "Hiragino Sans", "Yu Gothic", "Meiryo", sans-serif` (system only)
  - No serif or Mincho anywhere.
- **Scale** (16px root; theme.json fontSizes; source token in brackets):
  | Use | Size / weight / line-height |
  |---|---|
  | Hero H1 (`display`) | **4.5rem** / 500 / 1.02, −0.02em (largest ≥4.25rem ✔); `clamp(2.75rem, 5vw, 4.5rem)`; 390 2.5rem [tok(b) H1 43/58 500 — raised: the H1 sits on ground below the photo and the theme needs ≥4.25rem] |
  | Inner H1 (`xx-large`) | 4.25rem / 500 / 1.04; 390 2.5rem |
  | Section H2 (`x-large`) | 4rem / 500 / 1.08, −0.015em [tok(b) H2 up to ~64px 500]; 390 2.25rem |
  | Ledger row text (`ledger`) | 3.5rem / 500 / 1.1 [tok(f) 56px row text]; 390 1.75rem |
  | Secondary H2 (H4, H6, H8) | 3rem / 500 / 1.12 |
  | H3 / card title | 1.5rem / 500 / 1.2; roster names 1.75rem |
  | Lead | 1.125rem / 400 / 1.65 (Hanken) |
  | Body | 1rem / 400 / 1.7 (Hanken) [tok(b) 16/27.2] |
  | Nav | 0.9375rem / 500 sentence case [tok(b) header links] |
  | Button / pill | 0.9375rem / 600, h 40 (header) / 48 (bands), padding 0 18px / 0 24px, r999 [tok(d)] |
  | Eyebrow | Plex Mono 0.75rem / 1.4, caps, .1em, 8px square #A9D44B, gap 10px [tok(b)(f)] |
  | Counter label / caption | Plex Mono 0.6875rem / 1.7, caps, .08em [tok(b) HUD 11/1.7] |
  | Counter figure | Plex Mono 2.25rem / 1 / tabular (stats row); 0.6875rem (HUD) |
- zh-TW / ja: heading sizes ×0.75, body line-height 1.85, no uppercase transform (letter-spacing .06em on mono labels); fr/de `hyphens: auto`; ledger row text may wrap to 2 lines (never shrink below 2.5rem desktop).

---

## 8. Fixed facts (brand.md must match; identical in every language)

- **Name / place:** Todoke Workshops — accessibility workshop series for in-house design-system teams. **Room 3, 22 Weaver's Quay, Aldmere** (fictional). Founded **2019** by Mirei Okada-Lund. **7** facilitators. Since 2019: **312** component audits, **58** teams. A cohort = up to **12** people from one team (open cohorts: mixed teams, 12 seats). Two-day cohort = **14** hours (2 × 7), **10** sessions.
- **Hours:** workshop room Tue–Fri 08:30–17:30 (cohort days 09:00–17:00, lunch 12:30–13:30); office (bookings, email, phone) Mon–Fri 09:00–17:00; closed public holidays and 24 Dec–2 Jan. Replies within **2 working days**.
- **Daily routine (brand.md "day"):** 08:30 room opens, components printed and pinned; 09:00 Table audit; 11:00 Screen-reader pass; 12:30 lunch at the table; 13:30 Type and contrast lab; 15:00 Fix-it sprint; 16:30 Hand-off; 17:00 close. Day two: 09:00 Keyboard and focus; 11:00 Motion and reduced motion; 13:30 Forms and error messages; 15:00 Token repair; 16:30 Backlog hand-off.
- **Open cohort dates 2027 (Tue–Wed, two-day):** 12–13 Jan · 9–10 Feb · 16–17 Mar · 13–14 Apr · 11–12 May · 8–9 Jun. Next = **12–13 Jan 2027** everywhere.
- **Booking process (Book page, 5 rows):** 01 Write to us (team size, components, two dates) → 02 30-minute scoping call within 2 working days → 03 send 20 components and the token file 2 weeks before → 04 the cohort (one or two days) → 05 hand-off report within 5 working days; follow-up call at 90 days.
- **Price list (6 rows; EUR, excl. VAT):**
  | Item | Unit | Price |
  |---|---|---|
  | Two-day cohort — your team, up to 12 people | per team | €9,600 |
  | One-day intensive — Day one only, up to 12 people | per team | €5,200 |
  | Audit clinic — half day, up to 6 people, your components | per session | €2,400 |
  | Open seat in a mixed cohort (two days) | per person | €780 |
  | Token contrast report — written, up to 120 tokens | one-off | €1,600 |
  | Follow-up review at 90 days — remote, 2 hours | per team | €900 |
  Included in cohorts: printed kit, lunch, hand-off report, 90-day follow-up call (30 min). Payment 50 % at booking, 50 % 14 days before. Cancellation free up to 30 days before. Home H5: €9,600 per team · €5,200 per team · €2,400, half day. Home H7: €9,600 per team.
- **People (7):** Mirei Okada-Lund — founder, colour and contrast tokens; Tomás Varga — screen-reader pass; Ayo Bensley — type and contrast lab; Ingrid Solheim — fix-it sprint and token repair; Samir Haddad — keyboard and focus; Rafael Duarte — audit methods and hand-off reports; Hana Kessler — cohort coordinator (replies to bookings).
- **Stories (3; fictional teams, companies unnamed):**
  1. **"Forty-one greys, fourteen tokens"** — a payments app's design-system team (9 people), two-day cohort, March 2026: 41 grey tokens reduced to 14; lead Mirei Okada-Lund. Ledger: components 160 · errors found 118 · fixed in the next sprint 104.
  2. **"Sixty-three buttons without names"** — a public-transport app team (12 people), one-day intensive, June 2026: icon buttons with no accessible name; lead Tomás Varga. Ledger: components 140 · errors found 63 · fixed 63.
  3. **"Red is not an error message"** — a university's web team (7 people), audit clinic + token report, September 2026: colour-only form errors rewritten; lead Samir Haddad. Ledger: components 112 · errors found 47 · fixed 41.
  Stories head stats: **STORIES 3 · FOUND 228 · FIXED 208** (sums: found 118+63+47 = 228; fixed 104+63+41 = 208; components 160+140+112 = 412).
- **Contact:** hello@todoke-workshops.example (general; Contact fallback); cohorts@todoke-workshops.example (Book fallback and newsletter fallback); +00 20 7946 0412. Tram line 3 from Aldmere Central, 6 minutes, stop "Weaver's Quay"; step-free entrance.
- **Newsletter:** "The Contrast Log", monthly, first Tuesday of each month at 08:00.
- **No claims:** no guaranteed compliance, no certification, no legal advice, no awards, no real client or brand names.

---

## 9. Scroll effects & parallax

Three sp effects (limit 3): **parallax**, **reveal (wipe + up, with stagger)**, **count**; plus three theme CSS motions that are not sp (hero specks settle, slat overlay drop, HUD progress). Copy sp-scroll unchanged; style.css sets `.sp-reveal { --sp-dist: 18px; --sp-dur: .8s; }` (tok(g) `.rise` 18px / .8s).

| Effect | sp-* class | Block | Source (reference) | Trigger / time / easing |
|---|---|---|---|---|
| **Parallax — hero** | `sp-parallax` on `td-hero__photo` (moving layer = direct `figure>img` img-01); specks, scrim, header and all text outside the layer | H1; every inner head (`--sp-par: 6%`) | tsuguvi scroll-scrubbed stage (three.js, lerp, tok(g)) → a slow drift of the still stage | CSS `animation-timeline: view()`, sp-scroll.js IO + translate3d fallback; `--sp-par: 8%` desktop, **5 % <782px (kept on mobile)**; linear |
| **Parallax — day band** | `sp-parallax` on `td-day` (layer `figure>img` img-07; overlay `::before` and rows outside the layer) | H3; Programme Day-one band | tsuguvi ring dimmed behind "What it reads" rows (tok(f)) | `--sp-par: 10%` desktop, 6 % mobile; linear |
| Reveal wipe + stagger | `sp-stagger` on the strip row; each `td-frame` = `sp-reveal sp-reveal--wipe` (clip on the child figure, never on the observed Group) | H2 strip; Programme, About, Facilitators strips | tsuguvi slat ring forming (tok(e)(g)) | IO, 1.1s `cubic-bezier(.77,0,.175,1)` (sp default), stagger .12s left→right |
| Reveal up + stagger | `sp-stagger` parent, `sp-reveal sp-reveal--up` children | H3 rows (5), H4 photo (1), H5 tiles (3), H8 rows (3) | tsuguvi `.rise` (tok(g): opacity 0 + 18px → rest, .8s, threshold .15, once) | IO once, .8s, sp default curve, 18px, stagger .12s |
| Count | `sp-count` on stats figures (no sp-reveal) | H1 stats 14 / 312 / 58; inner head figures | tsuguvi counters climbing (tok(f)(g)) | IO once, 1.2s easeOutCubic, final string restored |
| Specks settle (theme CSS) | `@keyframes td-specks` translate(10px,-6px)→0, opacity 1→0.6; only `html.sp-js:not(.sp-no-motion)` + `prefers-reduced-motion: no-preference`; final state = static SVG at opacity .6 | H1 specks | tsuguvi dust spiral | on load, 1.6s `cubic-bezier(.23,1,.32,1)` |
| Slat drop (theme CSS) | `html.sp-js:not(.sp-no-motion) .td-frame:not(.sp-in)::after` slats 4px @ .95 → `.sp-in::after` 1px @ .55 (background-size transition) | strip frames | tsuguvi slats straightening | .9s, delay .2s, `cubic-bezier(.23,1,.32,1)`; transition-delay 0s on hover |
| HUD progress (theme CSS) | `.td-hud__bar` `scale: 0 1 → 1 1`, `animation-timeline: scroll(root)` | fixed HUD ≥1100px | tsuguvi counter per-frame update | linear with scroll; hidden when unsupported / reduced / `?sp-static` / editor |

- **No reveal in the hero** (H1) or any inner head, none on forms (H8 subscribe panel, Book, Contact, Newsletter), the Fees price ledger, or legal text. Strip frames are not inside a horizontal scroller (mobile uses a grid, section 11), so `--wipe` on them is safe.
- `.sp-reveal` on home: 5 frames + 5 rows + 1 + 3 + 3 = 17 elements in 5 of 9 blocks (H2, H3, H4, H5, H8 ≈ 56 % ≤ 60 % ✔); H1, H6, H7 and the footer have none.
- Verify with `check-parallax.mjs` (≥6px desktop and mobile on H1 and H3; ≤1px under reduced motion; ≥3 reveals hidden before entering; none transparent at the bottom).

---

## 10. Images (16; one STYLE for all)

**Imagery: photo** (stage-a IMAGERY = photo → real film-grain documentary photography; both references are photographic).

STYLE: `Film-grain documentary photograph, real location, mid-key soft window light from one side, a pale workshop table in a modern international design studio room, desaturated sage-grey colour grade (soft greys, pale sage, off-white paper, graphite, muted green), visible fine 35mm film grain, flat honest exposure, 35mm lens at table height, quiet unposed working moment, diverse adult participants seen from behind, in profile or out of focus, hands at work; no legible text, no letters or numbers, no readable screens, no logos, no brand marks, no Japanese elements, no saturated colour, not illustration, not a cut-out.`

| id | Subject / composition | Ratio / px | Used on (★ = home) |
|---|---|---|---|
| img-01 | **KV:** workshop table from a low three-quarter angle, open laptop with over-ear headphones beside it (screen soft and blank-ish), a fan of grey contrast swatch cards, printed type-specimen sheets with large out-of-focus letter shapes (nothing legible), a loupe, blank sticky notes, two participants' hands at the edges, window light from the left; open table area top-right (for the specks) | 2:1, 2000×1000 | ★ H1; About strip; Venue |
| img-02 | 09:00 Table audit: printed component sheets pinned in a grid on the table, a hand placing small pale-sage dot stickers on some | 3:4, 1200×1600 | ★ H2 frame 1; Programme strip; Stories |
| img-03 | 11:00 Screen-reader pass: participant in over-ear headphones, eyes lowered, hand on a keyboard, laptop screen dark | 3:4, 1200×1600 | ★ H2 frame 2; Programme strip; Facilitators strip |
| img-04 | 13:30 Type and contrast lab: two people comparing grey swatch cards against printed type specimens with a loupe, overhead-ish | 3:2, 1800×1200 | ★ H2 frame 3 (centre); Programme strip; Stories head |
| img-05 | 15:00 Fix-it sprint: two people pairing at one laptop, sticky notes on the table edge, one pointing | 3:4, 1200×1600 | ★ H2 frame 4; Programme strip 2; Facilitators strip |
| img-06 | 16:30 Hand-off: a printed, clipped report passed across the table between two hands | 3:4, 1200×1600 | ★ H2 frame 5; Programme strip 2; Stories; Book |
| img-07 | Wide view of the workshop room: one long table, ten people seated working, afternoon window light, low-key | 2:1, 2000×1000 | ★ H3 band; Programme band; About strip |
| img-08 | Last-sprint evening: a laptop with a soft design grid on screen, a printed release checklist, cold coffee, desk lamp off, grey window | 4:5, 1200×1500 | ★ H4; Fees; Newsletter head |
| img-09 | Two-day cohort: twelve people around the long table, facilitator standing at the end holding up a grey card | 4:3, 1600×1200 | ★ H5 big tile; Cohorts head; About strip |
| img-10 | One-day intensive: a wall of pinned printouts with small grey squares, two people discussing, seen from behind | 4:3, 1600×1200 | ★ H5 tile 2; Cohorts; Facilitators strip; Book head |
| img-11 | Audit clinic: three people at a small table with component printouts and a laptop, close | 4:3, 1600×1200 | ★ H5 tile 3; Cohorts; Stories |
| img-12 | Facilitator in profile explaining with a grey swatch card, two listeners soft in the foreground | 4:5, 1200×1500 | ★ H6; Facilitators head |
| img-13 | Close-up: headphones resting on a closed laptop beside a keyboard, window light | 3:2, 1800×1200 | Programme head; post |
| img-14 | The empty room at 08:30: chairs tucked in, printed sheets stacked at each place, morning light | 3:2, 1800×1200 | About head; Programme strip 2 |
| img-15 | Printed audit report pages fanned with paper clips, a ruler and a pencil on the table | 3:2, 1800×1200 | Fees head; Cohorts |
| img-16 | Building entrance on a quay at morning: step-free glass door, a tram passing soft in the background, no signage | 3:2, 1800×1200 | Venue head; Contact head; Facilitators strip |

16 images (within 12–18). Home uses 12 (★). Each webp ≤300 KB, ≤2000px; 0 cut-outs. Inspect each with Read; regenerate frames with legible text, numbers or letters, logos, broken hands/faces, coloured sticky notes, blue screens or a warm/saturated grade.

---

## 11. Responsive rules

- **390px first screen:** header 64 → photo 340 → eyebrow → H1 → lede → 2×2 stats; **no vertical text, no absolutely positioned labels over text** (specks are an aria-hidden SVG on the photo only, never over text); HUD not rendered <1100px.
- **H2 strip <782px:** not a scroller — grid: centre frame (img-04, 3:2) full width first, then img-02, img-03, img-05, img-06 in a 2×2 grid, gap 8px; captions under each; slats kept. 782–1099: same 5-in-a-row with widths 14/18/30/18/14 %.
- **H3 day ledger <782px:** rows stack: time + note on one line, row text 1.75rem/1.15 below; index list becomes a horizontal wrap of four links above the H2.
- **H5 mosaic <782px:** one column, tiles 4:3 full width, cards docked below each photo (not over it) with the same white r6.
- **Price ledger** (Fees, and any price table) at ≥782px: **full container width** (1328 at 1440, 1168 at 1280), 3 columns (Item | Unit | Price), price column `white-space: nowrap; text-align: right; width: 1%`, never clipped at 800 or 1280. **Every table at <782px stacks**: each row a block — item (Inter Tight 1.25rem/500), then "Unit · Price" on one line, price right-aligned nowrap.
- Stats rows, H5 price lines, H7 ledger values: nowrap at every width. Header: full nav ≥1100px; below 1100px wordmark + toggle (pill inside the overlay menu and in H7).

---

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)

- Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, its CSS and editor JS unchanged to `assets/`; `require` in functions.php. Each form is its own dynamic block via `shippress_form_slot`; **never in the first screen** of any page (always after the inner head and its stats row); **no sp-reveal** on any form or its wrapper.
- **Book a cohort** (`#book-form`, after the process ledger) and **Contact** (after the address block): `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`; `$fallback` = `ob_start()`-buffered literal button markup: Book → "Write to the cohort desk" → `mailto:cohorts@todoke-workshops.example?subject=<forms_contact_subject>`; Contact → "Write to us" → `mailto:hello@todoke-workshops.example`. Rendered with CF7 (first published form) or WPForms when present; fallback keeps the same class/href/text, never a link to /contact/.
- **Newsletter page** (standalone page, not an alias of the posts list) and **home H8 subscribe panel**: `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'cohorts@todoke-workshops.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )`. Order: MailPoet (explicit ID) → Mailchimp for WP → CF7/WPForms only by explicit newsletter id. Without plugins: required `type=email` field + submit; native mailto POST carrying the entered address; notice: "Opens your email app. Send the request to subscribe; you are not subscribed yet." Footer: link to the Newsletter page only.
- **Fields (when CF7/WPForms supply them, styled identically):** Book: name, work email, organisation, team size (select 1–6 / 7–12 / 13+), format (select: two-day / one-day / audit clinic / open seat / token report), preferred dates (two), components to bring (textarea), access needs (textarea, optional), consent checkbox. Contact: name, email, subject, message, consent. Newsletter: email (+ consent when the plugin has it).
- **Tokens** (style.css maps theme.json tokens to `--sp-form-*`):
  - Light ground (#FFFFFF panel / #E3E3DF): `--sp-form-surface #FFFFFF`, `--sp-form-text #17181A`, `--sp-form-border rgba(23,24,26,.35)` (1px), `--sp-form-accent #17181A`, `--sp-form-on-accent #FFFFFF`, `--sp-form-focus #17181A` (2px outline, 2px offset), `--sp-form-radius 6px` (steeq r6, tok(d)); submit = pill r999 (header pill style, ink fill).
  - Dark ground (sage #6A756E / deep #2E3631 if a form is ever placed there): surface #FFFFFF, text #17181A, border transparent, accent #FFFFFF, on-accent #17181A, focus **#A9D44B** 2px outline 2px offset; labels and notices white 92 %.
  - Error: text + border #9B2C2C on light (6.9:1 on #FFFFFF) / #F3B1A8 on dark, message Hanken 0.875rem under the field, `aria-describedby` kept from the plugin; success: #17181A on #DDE6D2 (light) / #DDE6D2 text (dark). Never colour alone: error text always present (brand promise).
  - Inputs 48px tall, Hanken 1rem; labels Plex Mono 0.75rem caps .08em above the field; checkbox/radio 20px, `accent-color` = accent; textarea min 140px. Scope CSS to CF7 / WPForms / MailPoet / MC4WP (and Jetpack) classes and `.sp-newsletter-fallback`; no global input/form selectors.
- **i18n (five languages; semantic keys in inc/i18n/en.php, extract with `L10N_SEMANTIC=1`):** `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email`, `forms_contact_subject`, `forms_book_button`, `forms_contact_button`, `forms_name`, `forms_organisation`, `forms_team_size`, `forms_format`, `forms_dates`, `forms_components`, `forms_access_needs`, `forms_message`, `forms_consent`, `forms_error_required`, `forms_error_email`, `forms_success`. Translate the dynamic block attributes, not only visible pattern text; check rendered label, fallback, subject and notice in en, zh-TW, ja, fr, de.
- Pass `form-runtime-check.php` (five languages, no plugins) and `repo-gates.sh forms`; then real CF7 at 390px and desktop on light and dark grounds (no submission).

---

## 13. Home acceptance checklist

1. Overlay header 76px on the photo: wordmark with lime square, one Navigation, EN, **white pill "Book a cohort"**; nav readable on the scrim; exactly one menu.
2. Hero photo img-01 full-bleed 0→548 at 1440×900 showing **laptop + headphones + grey swatch fan + type specimens**; parallax 8 % (mobile 5 %); no text on it.
3. Specks visible over the photo's upper-right (≈70 dots, 3 lime), static in screenshots.
4. Below the photo on #E3E3DF: mono eyebrow with lime square + H1 "Accessible from / the first sprint." 4.5rem 500 ink + lede right.
5. Stats row: 1px top rule, four cells with mono label left / mono figure right (HOURS 14 · COMPONENT AUDITS 312 · TEAMS 58 · NEXT COHORT 12–13 Jan 2027); counts in motion mode.
6. HUD bottom-right at ≥1100px in motion mode only (hidden in `?sp-static`).
7. Grey stage #A8A9A6 section: five slat-cut frames, sizes rising to the centre, 8px gaps, mono captions 09:00…16:30, wipe + stagger in motion mode; slats visible in the static state.
8. Day band: dimmed img-07 with parallax, index list with 32px line, five rows with 56px row text and white 35 % rules.
9. Why block with photo, two paragraphs and a 3-row mini ledger.
10. Formats mosaic: 8px gaps, big tile + two stacked tiles, docked white r6 cards with numbers and nowrap prices.
11. Facilitators: four ruled name rows + photo; sage band with 3-row ledger and the white pill; notes as ledger rows + white subscribe panel with a working newsletter slot (no reveal).
12. 12 distinct photos on home, no repeats, no cut-outs; first-screen saturation ≤3 % (target ≤1 %).
13. auto-gates pass at 390/800/1280; check-parallax passes desktop + mobile; reduced motion and no-JS show everything; 390 first screen has no vertical/absolute labels over text.
14. All numbers equal section 8 (2019, 7 people, 312 audits, 58 teams, 14 hours, 12 seats, €9,600 / €5,200 / €2,400 / €780 / €1,600 / €900, 12–13 Jan 2027, 2 working days).
15. Every text/background pair ≥4.5:1 (large text ≥3:1); visible focus ring on every link and button.

---

## 14. Similarity table (target ≈80 %; values from `reference-tokens.md`)

| Dimension | Reference (token) | This theme |
|---|---|---|
| Page ground | #E3E3DF (a) | #E3E3DF |
| Stage | #A8A9A6 full-bleed stage (a) | #A8A9A6 strip stage (H2); first screen = sage-grey graded photo (row requires full-bleed photo) |
| Ink | #17181A (a) | #17181A |
| Foreground on stage | #FFFFFF (a) | #FFFFFF on photo/dark/sage; ink on #A8A9A6 (contrast fix, 7.5:1) |
| Accent | lime square ~8px, <0.1 % (a)(f) | #A9D44B 8px square, <0.5 % |
| First-screen saturation | ≈0 % (a) | cap 3 %, target ≤1 % |
| Header | fixed 76px, transparent, white links, white pill r999 h40 pad 0 18 (c)(d) | 76px overlay, white links, white pill r999 h40 pad 0 18 (absolute, not fixed — HUD is the fixed element) |
| Headline | 43.2/58.3 500, lower-left (b) | 4.5rem/1.02 500 lower-left **below** the photo (row fingerprint) |
| Section H2 | up to ~64px 500 (b) | 4rem (64px) 500 |
| Body | 16/27.2 (1.7) Inter (b) | 1rem/1.7 Hanken Grotesk |
| Eyebrow | Plex Mono 12px .1em caps + lime square (b)(f) | Plex Mono 0.75rem .1em caps + 8px lime square |
| Counter | Plex Mono 11/1.7, 3 rows, bottom-right, right 56, bottom 22, 60 % (b)(f) | stats row Plex Mono 11px labels + 2.25rem figures; HUD Plex Mono 11/1.7, right 56, bottom 22, 70 % difference blend |
| Gutter / sections | clamp(16px, 4vw, 56px); 160px 56px; closing 220px (c) | same: clamp(16px, 4vw, 56px); 160px 56px; booking band 220px |
| Ledger rows | 1px white ~35 % rules, label at 56, 56px row text at x ≈293 (f) | rgba(255,255,255,.35) rules, label at 56, 3.5rem row text at x 293 |
| Index rail | 32px line, mono 13px, current bright, others 40 % (f) | 32px line, Plex Mono 0.8125rem, current white, others 40 % |
| Photos | r0, 3:4 + 3:2, desaturated, slat-cut ~7px, front larger (e) | r0, 3:4 + 3:2, sage-grey film grain, 1px slats every 12px (4px during entry), centre largest |
| Mosaic | steeq 8px gap, 915×686 + 451×338 stack (c) | 8px gap, 884×663 + 436×327 stack |
| Cards | steeq white r6, 0 shadow (d) | white r6 docked cards, no shadow; subscribe panel r6 |
| Text shadow | soft ~20px on white copy over photos (d) | `0 0 20px rgba(0,0,0,.25)` on day-band row text |
| Reveal | `.rise` opacity 0 + 18px, .8s, IO .15, once (g) | sp-reveal--up 18px, .8s, once |
| Scrub motion | three.js stage, lerp (g) | sp-parallax 8 % / 10 % (CSS view timeline) + wipe/slat drop on frames |
| Counters | climb with scroll (g) | sp-count 1.2s on load + HUD scroll-progress bar |
| Nav solid after stage | class "solid" (g) | n/a (header absolute on the photo; scrolls away) |
