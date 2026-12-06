# Henshu Studio — Design spec (stage 1)

Row b48-4 · type business · archetype horizontal-strip · page_structure alternating-longform · first_screen timeline-line · nav **overlay** · font_direction **serif** · palette_energy **quiet** · **IMAGERY: photo** (high-key documentary).
Reference: https://ndc.co.jp/en/ (design-studio project reel — right year rail with sliding pill, full-height photo stage with white caption bottom-left, white board overlapping the stage, ghost word). Secondary: https://magculture.com/ (ruled four-cell cover shelf on a dark band, red caps links with chevron, dark inset newsletter band). Screens in `brand/ref/`, measurements in `brand/reference-tokens.md`, cited below as `tok(a)…tok(g)`.
All facts in §8 are binding for the home page, every inner page and all five languages (en, zh-TW, ja, fr, de). Photographs, copy, masthead names and logos are our own; no reference photograph, text, logo or page layout is copied.

---

## 1. Borrowed signature techniques (all three must be obvious at a glance; do not "soften" any of them)

### T1 — Issue rail: fixed right-hand rail, hairline dashed above / solid below an outlined pill that slides down with the page
- **Source:** ndc.co.jp/en/ every screen (`ref/ndc-first.png`, `ref/scroll-ndc-stage2.png`, `ref/scroll-ndc-stage4.png`; tok(c)(d)(f)(g)). A 101px #FCFCFC column flush to the right viewport edge, full height, beside the photo; menu icon at its top; a 1px #1A1A1A vertical line from y 144 to y 756, **dashed above the pill and solid below it**; an outlined pill 63×26, radius 999px, 1px ink, 16.87px text (the year, "2026" → "2025"…) that slides down the line as the reel scrolls.
- **Ours (site-wide, starting on the home H1):** block `hs-rail` (a Group in the `header` template part, `position: fixed; top: 0; right: 0; width: 101px; height: 100svh; background: #FCFCFC; border-left: 1px solid rgba(26,26,26,.08); z-index: 40`). At ≥1200px the page body gets `padding-right: 101px` (so full-bleed bands and the hero photo stop at the rail, exactly like NDC's photo stopping at x 1339 of 1440). Contents, top to bottom:
  1. y 24–52: the language switcher (Outfit 0.8125rem/500, uppercase, letter-spacing .14em, #1A1A1A, centred) — NDC's menu icon position.
  2. Line track: `top: 144px; bottom: 144px` (= y 144→756 at 900px tall), x centred (50px from the rail's right).
  3. Pill `hs-rail__pill`: min-width 63px, height 26px, padding 0 10px, radius 999px, 1px solid #1A1A1A, background #FCFCFC, Outfit 1.0625rem (17px)/26px, 400, #1A1A1A, tabular figures. **Dashed segment above** = `::before` of the pill (`content:""`, 1px wide, `height: 100vh`, `bottom: 100%`, `background: repeating-linear-gradient(#1A1A1A 0 3px, transparent 3px 6px)`), clipped by the track's `overflow: clip`; **solid segment below** = `::after` (1px #1A1A1A, `top: 100%`, `height: 100vh`). So as the pill moves down, the dashed part grows and the solid part shrinks — the NDC look.
  4. Pill text = the **folio of the page you are on**, as in a magazine: a vertical stack of nine paragraphs inside a 26px-tall window: "p. 01", "p. 02" … "p. 09" (written in the template part's block markup so the editor can change them; **no CSS `content:` text**). On every page the stack is the same nine folios (the page is read as one issue).
- **Motion (theme CSS, not an sp class — no JS, no scroll listener):** inside `@supports (animation-timeline: scroll())` and `@media (prefers-reduced-motion: no-preference)` and `html.sp-js:not(.sp-no-motion)`: the pill gets `animation: hs-rail-move linear both; animation-timeline: scroll(root block)` translating `0 → calc(100svh - 288px - 26px)`; the folio stack gets `animation: hs-folio steps(8, jump-none) both; animation-timeline: scroll(root block)` translating `0 → -208px` (8 × 26px). Everywhere else (Firefox without scroll timelines, reduced motion, `?sp-static`, no-JS, editor) the pill sits at the top of the track reading "p. 01". The rail is decorative: `aria-hidden="true"` on the track (the language switcher stays accessible).
- **Hidden below 1200px** (`display:none`; language switcher moves into the header). No rail in the 390px first screen.
- **Do not weaken:** the rail must be a separate pale column the photo stops against (never a line floating over the photo); line dashed above / solid below; outlined 999px pill (not a filled dot, not a progress bar); the pill visibly travels on scroll in Chrome.
- **Not a sidebar:** no navigation list, no widgets, no text except the folio and the language switcher.

### T2 — Ruled cover shelf: four cells sharing 1px rules on a dark band, a printed issue centred in each, title + issue line, red caps link with chevron
- **Source:** magculture.com "New this week" / "New launches" (`ref/scroll-mag-1800.png`, `ref/scroll-mag-3600.png`; tok(a)(c)(d)(e)(f)). Full-bleed #262626 band, section title white centred (~2.5rem bold), four equal cells 340px wide sharing 1px dusty rules (the frame is one continuous grid, cells abut), cover image centred in the upper part of each cell at ≈0.7:1, title white bold centred under it, price under that, red caps link "BROWSE MORE LAUNCHES ›" centred under the grid; cells ≈1:1.1.
- **Ours (home H4 "On the shelf this season"):** full-bleed band (to the rail) #262626, padding 140px 40px (tok(c) MagCulture section padding ~140px, page margin 40px). Title "On the shelf this season" Fraunces 2.5rem/1.1 400 white, centred, margin-bottom 56px. Grid: `display:grid; grid-template-columns: repeat(4, 1fr); max-width: 1360px; margin: 0 auto; border-top: 1px solid rgba(184,155,152,.45); border-left: 1px solid rgba(184,155,152,.45)`; each cell `border-right` + `border-bottom` same rule (so rules are shared, never doubled), `aspect-ratio: 1 / 1.1`, padding 32px 28px, flex column centred. In each cell: the **printed issue photograph** (img-03…img-06, a real-looking printed magazine photographed flat on a pale steel surface, cropped tight to the cover, ratio 0.7:1, height 62% of the cell, `box-shadow: 0 10px 24px rgba(0,0,0,.28)` — tok(d) "covers sit with soft paper shadow"), then title Outfit 1.25rem/600 white centred ("Quiet Acre No. 31"), then issue line Outfit 0.9375rem/400 rgba(255,255,255,.72) ("Winter 2026 · 128 pp · uncoated"), then caps link "READ THE CASE ›" (Outfit 0.8125rem/500, uppercase, .14em, #FF6B5E on dark — the MagCulture red lifted for contrast, §6). Under the grid, centred, margin-top 40px: caps link "SEE ALL FOURTEEN TITLES ›" → /titles/.
- **Do not weaken:** dark band (not white cards), four cells **sharing** single rules (no gaps, no rounded corners, no individual card shadows), the printed issue centred and smaller than the cell, red caps links with a chevron.
- **Covers are our own photos of unbranded printed issues** — the photographed cover may show a photograph or an abstract colour field but no type, logo or masthead (STYLE forbids text). The masthead name is the caption under it.

### T3 — Stage caption: big documentary photograph with a white caption bottom-left, a thin ghost word across it and a white board overlapping its top corner
- **Source:** ndc.co.jp/en/ project stages (`ref/scroll-ndc-stage2.png`, `ref/scroll-ndc-stage4.png`; tok(b)(e)(f)). Photo stage 1339×900 r0; white caption h2 37.95px/49.3 weight 520 at bottom-left (x 101, y ≈800); ghost word ~190px weight 200 white 20% running across the middle of the stage behind the subject ("e-SNEAKER"); a #FCFCFC board 428×261, radius 0, **overlapping the top-right of the stage** at x 894–1322, y 17–278.
- **Ours (home H3, H5, H8 case essays and H7 press band):** each case essay is a stage photo + long-form column, alternating sides (page_structure alternating-longform):
  - Stage = Group `hs-stage` (8 of 12 columns, `aspect-ratio: 1339 / 900` ≈ 1.49:1, r0, `overflow: clip`, position relative). Image `object-fit: cover`. Bottom gradient overlay `linear-gradient(180deg, rgba(26,26,26,0) 55%, rgba(26,26,26,.45) 100%)` (pseudo on the stage).
  - **Caption** (paragraph, in the stage, absolute `left: 6.25%; bottom: 7%`, max-width 70%): Fraunces 2.375rem (38px)/1.3, weight 500, white — e.g. "Quiet Acre, rebuilt for uncoated paper". 
  - **Ghost word** (paragraph, `aria-hidden`, absolute, `top: 34%; left: -2%; white-space: nowrap`): Fraunces 11.875rem (190px), weight 200, letter-spacing -.01em, `color: rgba(255,255,255,.2)`, `pointer-events:none` — words: "uncoated" (case 1), "issue zero" (case 2), "galleys" (case 3), "press check" (H7). The word may run off the stage edge (clipped by the stage).
  - **White board** (Group `hs-board`, absolute, on the stage corner **opposite** the text column, inset 17px from the stage top and 17px from that side, width 32% of the stage, min-height 0, background #FCFCFC, radius 0, padding 24px 28px): board title Fraunces 1.5625rem (25px)/1.6 weight 500 #1A1A1A (the title name), then a 3-row definition list Outfit 0.875rem/1.6 with 1px #C3C9CC rules: "Brief · Redesign", "Format · 230 × 300 mm, 128 pp", "Since · 2025". This is NDC's white board turned into the case card.
  - Long-form column (4 of 12, vertical-align top, padding-top 64px): eyebrow (Outfit 0.8125rem/500 caps .14em #4A5964) "Case 01 · Redesign", title Fraunces 2.75rem/1.1 300, two paragraphs (≈60 + 50 words, Fraunces 1.0625rem/1.7), one pull line (Fraunces 1.5rem italic 300, 1px #1A1A1A rule above), caps link in red "READ THE FULL CASE ›".
  - Alternation: H3 stage left/text right, board top-**right** (NDC position); H5 stage right/text left, board top-**left**; H8 stage left again, board top-right.
- **Mobile (<782px):** stage full width 4:3, caption stays bottom-left inside the photo at 1.5rem (it is the photo's own caption, not a floating label over text; not in the first screen), ghost word 5rem, **board moves out of the photo** and sits under it as a normal block (no overlap), text column below.
- **Do not weaken:** caption on the photo at bottom-left (never under the photo on desktop), the ghost word at ~20% white crossing the subject, the square white board physically overlapping the photo's top corner.

### Continuation into inner pages (each technique on ≥4 inner pages)
| Page | T1 issue rail | T2 ruled shelf | T3 stage caption |
|---|---|---|---|
| Work | ✔ | ✔ 4 cases as a ruled shelf (light variant) above the essays | ✔ four case essays, alternating, each with caption + ghost word + board |
| Titles | ✔ | ✔ 14 titles: 4-col ruled shelf (3 dark rows + a last row of 2) using covers img-03…img-06 + typeset masthead cells for the rest | — |
| Process | ✔ | — | ✔ each of the five stages opens with a stage photo + caption (stages 01, 03, 05 have photos; ghost words "flat-plan", "templates", "press check") |
| Services | ✔ | ✔ four services as a 4-cell ruled shelf (dark band, photo in each cell) | ✔ head stage "Four ways into a title" |
| About | ✔ | — | ✔ "The studio" stage with board (founded / desks / titles) |
| Fees | ✔ | ✔ "What a fee covers" 4 ruled cells (light variant, text only) | — |
| People | ✔ | ✔ 7 people as a ruled grid (4 + 3) with hands-at-work photos, name, role | — |
| Commission | ✔ | — | ✔ head stage "Start with one issue" with board (reply time / first call / fee) |
| Contact, Newsletter, Journal, post | ✔ | — | — |
Light shelf variant (Work, Fees): ground #F3F4F2, rules #C3C9CC, text #1A1A1A, same geometry.
Inner page head (all pages): same split as the hero — slate panel 42% with h1 + lede, photo right 58%, height `clamp(420px, 58svh, 560px)`, overlay header on top, **no logo row** (that stays home-only); h1 Fraunces 4.25rem 300 white.

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** NDC's first screen is one full-height documentary photograph of a client project (an excavator's flank in close-up, a Naples alley with laundry, an e-scooter on grey with a ghost word) filling everything except a thin pale column at the right; in that column a hairline runs down the screen with an outlined pill carrying the year; a hairline logo mark sits top-left; one white caption sits bottom-left. Story: *the studio's work is a line you travel down, one project per screen* — the year pill tells you where you are on that line. Motion: scroll-snap from project to project while the pill slides down the line and its year changes; the stage cross-fades (~600ms ease) and a ghost word drifts across the photo.

**(2) Our translation (editorial design studio for independent magazines; same composition idea, same motion idea, same image type = documentary photography).** For a magazine studio the line is the **issue** itself: a magazine is read page by page, so the rail's pill becomes the **folio** ("p. 01" → "p. 09") and slides down as you read the site like an issue. The documentary photograph is the studio's equivalent of NDC's project in the field: **a flat-plan (rows of small thumbnail spreads) pinned to a pale wall above a steel table with stacked, folded printed signatures and a proof under a loupe**, hands of a designer moving a signature — the moment an issue is being put in order. Because the row fixes split-photo-right / on-solid-panel, NDC's white caption bottom-left becomes the **issue title on a solid slate panel** to the left of the photo, its ghost word ("flat-plan") sits faint at the panel's foot, and the hero foot carries the **logo row** of titles the studio has designed (the "years" of our reel). The photo drifts in parallax on scroll (our scroll-driven stand-in for the reel's stage motion); the pill travels on the rail as the page scrolls.

**(3) KV checklist (all visible in the first screen at 1440×900; #1, #2, #6 also at 390×844)**
| # | 參考站元素 Reference element | 我們的對應 Our counterpart | 位置 Position | 動態 Motion | 用哪張圖 Image |
|---|---|---|---|---|---|
| 1 | Full-height documentary photo of a client project (stage 1339×900, r0) | Documentary photo: flat-plan of thumbnail spreads pinned on a pale wall, steel table below with stacked folded signatures, a proof and loupe, a designer's hands moving a signature | right 58% of the content width (x 562→1339), y 0→760, r0, flush to top and to the rail | `sp-parallax` `--sp-par: 8%` (mobile 6%) | img-01 |
| 2 | White caption h2 bottom-left on the stage (38px, 520) | Issue title on the solid panel #4A5964: eyebrow + h1 "Magazines that still go to print." Fraunces 4.75rem/1.02 300 white + lede + caps link | left 42% (x 0→562), y 0→760; text block bottom-aligned (padding-bottom 72px), like NDC's bottom-left caption | none (no reveal in hero) | — |
| 3 | Right rail: hairline dashed above / solid below, outlined pill with the year | T1 issue rail: pale #FCFCFC column 101px, line y 144→756, pill "p. 01" | x 1339→1440, full height | pill slides down with page scroll (CSS scroll timeline), folio steps p. 01→p. 09 | — |
| 4 | Hairline logo mark top-left | Overlay header: wordmark "Henshu Studio" (Fraunces 1.375rem 400 white) with a 26×18 hairline flat-plan mark (inline SVG: 2 rows × 3 outlined rectangles, 1px white) | top-left over the panel, x 48, y 24 | none | — |
| 5 | Ghost word ~190px weight 200 white 20% across the stage | Ghost word "flat-plan" Fraunces 11.875rem/1 200, rgba(255,255,255,.2) | panel foot, baseline at y ≈740, starts x 24, clipped by the panel; behind the h1 block (z-index below text) | none in hero (static; T3 ghost words elsewhere also static) | — |
| 6 | (row hero_footer) — NDC has none; our footer element | Logo row: label "Titles we have designed" + six fictional mastheads typeset in our fonts in hairline cells | y 760→880, x 0→1339, ground #FCFCFC | none | — |

The scene is mandatory: img-01 must show the flat-plan wall + steel table + stacked signatures (the "line of an issue"). A generic studio desk, laptop or moodboard is a fail.

---

## 3. First-screen composition

**hero_composition: split-photo-right · hero_text: on-solid-panel · hero_footer: logo-row · hero_fingerprint: split-photo-right/on-solid-panel/logo-row**

- **split-photo-right:** block `hs-hero` = Group (full content width, i.e. viewport minus the 101px rail at ≥1200px; `display:grid; grid-template-columns: 42fr 58fr; grid-template-rows: minmax(620px, calc(100svh - 140px)) auto;` capped at 760px for row 1 on 900px-tall screens). Row 1 col 2 = Group `hs-hero__photo sp-parallax` (`--sp-par: 8%`, `overflow: clip`, position relative) whose direct child `figure>img` is img-01, `object-fit: cover; object-position: 40% 45%`, r0, flush to the top edge, the panel edge and the rail. **No overlay text on the photo**, no gradient except the header gradient (top 160px, `linear-gradient(180deg, rgba(26,26,26,.38), rgba(26,26,26,0))` as a pseudo-element on the photo group, outside the moving layer).
- **on-solid-panel:** row 1 col 1 = Group `hs-hero__panel`, background #4A5964 (solid, no texture, no transparency), position relative, `overflow: clip`, padding 0 56px 72px 48px, flex column `justify-content: flex-end`. Contents bottom-aligned: eyebrow "Editorial design for independent magazines" (Outfit 0.8125rem/500, caps, .14em, rgba(255,255,255,.72), margin-bottom 24px) → h1 "Magazines that still go to print." (Fraunces 4.75rem/1.02, weight 300, opsz 144, letter-spacing -.015em, #FFFFFF; 4 lines in 458px) → lede (Fraunces 1.125rem/1.65 400, rgba(255,255,255,.86), max-width 26rem, margin-top 28px): "Henshu Studio designs independent magazines from the first flat-plan to the press check — one title at a time, one issue after another." → caps link "READ THE CASES ›" white (Outfit 0.8125rem/500 .14em, chevron 10px, underline offset 6px, 1px) → #cases. Ghost word "flat-plan" (KV 5) absolute at the panel foot, `aria-hidden`, z-index 0 (text z-index 1). Overlay header sits in the top 72px of both columns.
- **logo-row:** row 2 spans both columns: Group `hs-logo-row`, background #FCFCFC, height 120px, `border-bottom: 1px solid #C3C9CC`, grid `160px repeat(6, 1fr)`: cell 0 = label "Titles we have designed" (Outfit 0.75rem/1.4 500 caps .14em #4A5964, two lines); cells 1–6 = masthead wordmarks **typeset as text** (paragraphs, not images), each centred vertically, divided by 1px #C3C9CC vertical rules, #1A1A1A at 82% opacity:
  1. "BRACKWATER" — Outfit 1.25rem 600, letter-spacing .22em
  2. "Quiet Acre" — Fraunces 1.625rem 300 italic
  3. "Fernhouse Review" — Fraunces 1.25rem 600, small caps (`font-variant-caps: all-small-caps`)
  4. "slow ferry" — Outfit 1.5rem 300 lowercase, letter-spacing -.02em
  5. "MARROW & SALT" — Fraunces 1.125rem 400 caps, letter-spacing .3em
  6. "Ledger of Small Things" — Fraunces 1.125rem 400 italic, 2 lines
  Names are fictional; they are the 6 of our 14 titles listed in §8. Links: each name links to /titles/#<slug>.
- **Overlay header (nav: overlay; one menu only):** `position:absolute; top:0; left:0; right:0` (right edge = rail edge), height 72px (tok(c) header 4.5rem), transparent. Left (over the panel): mark + wordmark (KV 4). Right (over the photo, on the 160px gradient): one Navigation block — Work · Titles · Process · Services · Fees · About · Contact (Outfit 0.9375rem/500, #FFFFFF, gap 28px, current item 1px underline) — then an outlined pill "Start a commission" (height 36px, padding 0 18px, 1px #FFFFFF, radius 999px, white text 0.875rem/500; hover fill #FFFFFF text #1A1A1A, 150ms — tok(g) MagCulture hover 150ms) → /commission/. Not sticky (NDC header scrolls away; the rail is what stays). On inner pages the same overlay header sits on the inner panel/photo head.
- **Vertical budget at 1440×900:** stage 0→760 (panel + photo) + logo row 760→880 = 880 ✔; rail 0→900. All six KV items above the fold.
- **1280×800:** stage row `calc(100svh - 140px)` = 660, logo row 120 → 780 ✔; h1 `clamp(3.25rem, 4.4vw, 4.75rem)`.
- **Mobile 390×844:** no rail (language switcher in the header). Order: **panel first** (with the overlay header on it: wordmark + menu toggle, 64px) — panel padding 88px 20px 36px, eyebrow, h1 Fraunces 2.75rem/1.05 300 white (4 lines), lede 1rem, caps link; ghost word hidden <782px; then photo img-01 full width 390×260 (3:2), parallax kept at `--sp-par: 6%`; then logo row as a 2-column grid (label spans both columns, then 3 rows × 2 names, 1px rules, font sizes ×0.8). No vertical text; no absolutely positioned labels; nothing overlaps text.
- **First-screen saturated share ≤15%** (row says min(30%, reference); NDC chrome 0% accent; target ≤6%): slate #4A5964 has HSL saturation ≈15% and is not counted as saturated; no red in the first screen at all (the header CTA is white outline); img-01 is graded neutral (steel grey, paper white, a touch of warm skin and kraft).

---

## 4. Home blocks (order fixed)

| # | Block (pattern slug) | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 0 | header + rail | overlay nav, one menu; T1 rail | §3, §1 T1 | — | — |
| H1 | hero | what the studio is, the KV | split-photo-right / on-solid-panel / logo-row (§3) | img-01 | eyebrow + h1 (6 words) + lede (26 words) + 6 mastheads |
| H2 | studio-note | who we are, in three paragraphs | #FCFCFC, padding 140px 96px, 12-col grid gap 2rem. Col 1–5: one sentence set large (Fraunces 2.25rem/1.3 300 #1A1A1A): "We are seven people around one steel table, and we only design magazines." Col 7–12: paragraphs 1 and 2 (§4.1) Fraunces 1.0625rem/1.7, then a three-figure line with 1px #C3C9CC rules above and below: "2014 · founded" / "14 · titles designed" / "212 · issues sent to press" (figures Fraunces 2.25rem 300, labels Outfit 0.8125rem caps .14em #4A5964) — static, no count animation | — | 14 + 110 words |
| H3 | case-quiet-acre (id `cases`) | case essay 1 — redesign | T3: stage **left** (cols 1–8) img-02, caption "Quiet Acre, rebuilt for uncoated paper", ghost "uncoated", board top-right (Quiet Acre · Redesign · 230 × 300 mm, 128 pp · since 2025); text cols 9–12 | img-02 | eyebrow + title + 60 + 50 words + pull line |
| H4 | shelf | the titles on press now | T2 dark ruled shelf, 4 cells | img-03, img-04, img-05, img-06 | title + 4×(name + issue line) + 2 links |
| H5 | case-brackwater | case essay 2 — launch | T3 mirrored: text cols 1–4, stage **right** (cols 5–12) img-07, caption "Brackwater, from issue zero", ghost "issue zero", board top-**left** (Brackwater · Launch · 210 × 280 mm, 176 pp · since 2023) | img-07 | same as H3 |
| H6 | flat-plan-strip | the process (archetype horizontal-strip) | #F3F4F2 band, padding 120px 96px. Head row: eyebrow "Process" + title "From flat-plan to press check" (Fraunces 2.75rem 300) left, caps link "HOW A COMMISSION RUNS ›" right. Then a 21:9 photo img-08 full width, r0. Under it **one horizontal strip of five spreads** drawn like a flat-plan: five equal cells in one row sharing 1px #1A1A1A rules (a flat-plan row), each cell a "spread" with a 1px dashed centre fold line (rgba(26,26,26,.35)); inside: number Fraunces 2.5rem 300 #4A5964 ("01"…"05"), stage name Outfit 1rem/600, duration Outfit 0.8125rem caps .14em #4A5964, one sentence Fraunces 0.9375rem/1.6. Not a card grid: no gaps, no radius, no shadows. | img-08 | 5 × (name + duration + 18 words) |
| H7 | press-band | the moment an issue is finished | full-bleed (to the rail) Group `sp-parallax` (`--sp-par: 10%`), height `min(88svh, 760px)`, `figure>img` img-09 (press check under the viewing booth light); T3 caption bottom-left in white: "The press check is where an issue is finished." (Fraunces 2.375rem/1.3 500) + one line Outfit 0.9375rem rgba(255,255,255,.86) "Mateo stands at the press with every title, on every issue."; ghost word "press check"; **no board** here (it is the band); caption and ghost are siblings of the figure, not inside the moving layer | img-09 | 9 + 12 words |
| H8 | case-fernhouse | case essay 3 — issue production | T3: stage left img-10, caption "Fernhouse Review, twenty-seven issues on", ghost "galleys", board top-right (Fernhouse Review · Issue production · 170 × 240 mm, 96 pp · since 2019) | img-10 | same as H3 |
| H9 | commission (id `commission`) | the single way to start | #FCFCFC, padding 140px 96px, 12-col. Cols 1–6: photo img-11 (4:5, r0) of the studio table with a first flat-plan sketch. Cols 8–12: eyebrow "Commissions" → title "Start with one issue." (Fraunces 3.5rem 300) → paragraph (≈55 words, §4.1 p3) → a 3-line fee summary with 1px #C3C9CC rules (Title review & flat-plan audit **€1,800** · Redesign **from €14,500** · Issue production **from €4,200 per issue**; label left, price right `white-space:nowrap`) → **the one CTA**: solid button "Start a commission" (bg #C9101A, white, Outfit 0.9375rem/500, height 52px, padding 0 28px, radius 999px) → /commission/; under it caps link "SEE ALL FEES ›" | img-11 | ≈90 words |
| H10 | letter | newsletter (MagCulture subscribe band) | inset band: margin 0 25px 25px, background #262626, padding 72px 40px, centred: line "Subscribe to The Flat-plan, our monthly letter on making magazines" (Fraunces 1.75rem/1.4 300 white), sub-line (Outfit 0.9375rem rgba(255,255,255,.72)) "First Tuesday of each month: one spread, how it was made, what we learned at the press.", then the **newsletter form slot** (§12) in one row: email field 360×50 + submit "Sign up" (bg #C9101A, white) — MagCulture geometry 360×50 / 100×50 (`ref/scroll-mag-3600.png`). No reveal. | — | 30 words |
| F | footer | address, hours, links | #FCFCFC, 1px #C3C9CC top, padding 64px 96px, 4 columns Outfit 0.875rem/1.7 #1A1A1A: wordmark + address; studio hours; links (Journal, People, Newsletter, Commission, Fees); contact emails + phone. Bottom line 0.75rem #4A5964 "© Henshu Studio · Eastmere". | — | — |

**Photo positions on home: 11** (img-01 … img-11; ≥8 ✔), all distinct, none repeated on the page.
**Home words (en):** H1 ≈35 + H2 ≈125 + H3/H5/H8 3×≈130 + H4 ≈45 + H6 ≈110 + H7 ≈21 + H9 ≈90 + H10 ≈30 ≈ 845 (≥250 ✔; H2 + three case essays = ≥3 narrative paragraphs ✔).

### 4.1 Narrative paragraphs (draft; rewrite freely, keep the facts)
1. (H2) "Henshu Studio opened in 2014 in a former print finisher's on Tannery Row. We design magazines made by small, independent publishers — quarterlies, biannuals, literary reviews — and we stay with a title for years rather than months."
2. (H2) "Every issue starts on the wall as a flat-plan: rows of small rectangles, one for each spread, moved around until the reading order holds. Every issue ends at the printer, where one of us stands at the press with the publisher and signs off the sheets."
3. (H9) "Write to us with the title, a recent issue or a sketch of the idea, and the date you need to go to press. Yusuf replies within two working days. The first call is free; most commissions begin with a title review and a flat-plan audit."
- Case essay paragraphs (H3/H5/H8): see §8 cases; each = what the publisher came with (≈60 words) + what we changed and what happened at the press (≈50 words) + pull line.

### 4.2 Comparison with recent homes (structure must not repeat)
| Theme | Home order |
|---|---|
| Shokan Studio | collage hero → findings → thirty-day map → one proof → numbers panel → parallax photo band → three offers → questions → request panel |
| Kikaku Office | diagonal photo window hero → keeps (device frames) → adviser story on dashed spine → ninety-day spine rows → one session day → fees + case cards → journal + signup → parallax band + single booking |
| Honshitsu Academy | split photo hero + stats row → why references fail → four outcomes → four module posters → sample module over photo band → two instructors → fee card → questions → scarlet close with form |
| Koeage Academy | diagonal-split hero on solid panel → twelve-week rail → what changes → weekly method deck → cohort + price card → graduates' talks → coaches → studio hours → journal → close |
| **Henshu Studio** | **split hero on slate panel + logo row, fixed issue rail · studio note · case essay (stage left + board) · dark ruled cover shelf · case essay (stage right) · flat-plan strip of five spreads · parallax press band with stage caption · case essay · commission with fee lines · inset dark letter band** |

Why not alike: no recent home is built from three alternating photo-stage case essays with captions on the photo and an overlapping white board; none has a site-wide fixed rail with a travelling pill (Koeage's "rail" is an in-page twelve-week row, Kikaku's spine is a dashed vertical line inside a section); the only dark band is a four-cell ruled shelf of printed issues, not offer cards or posters; the process is a single flat-plan row of spreads, not a spine, map or deck; the hero foot is a typeset masthead row, not a stats row (Honshitsu) or nothing (Koeage); there is no Q&A, no instructors/coaches block, no price card, no four-outcome grid.

---

## 5. Inner pages (11 pages + Journal list + 1 post; main menu 7, header CTA → Commission, footer the rest)

| Page | Slug | Key content | Techniques | Images (no repeat within the page) | Form |
|---|---|---|---|---|---|
| Work | work | the four cases as long essays (Quiet Acre, Brackwater, Fernhouse Review, Slow Ferry): brief, format, stock, what changed, a spread description, press notes, pull quote from the publisher | head; T2 light shelf of 4 cases (text-only cells: name, brief, format, since — index links to each essay); T3 ×4 alternating | head img-12; img-02, img-07, img-10, img-16 | — |
| Titles | titles | all 14 titles (§8): ruled shelf, each cell name + type of title + our role + since; anchors `#<slug>` from the logo row | head; T2 dark shelf ×(4+4+4+2) | head img-14; img-03, img-04, img-05, img-06 (cover cells for 4 titles; other 10 cells typeset mastheads on #262626) | — |
| Process | process | five stages (§8) each as a section: what happens, who leads, duration, what the publisher receives; the five-spread strip (text only, no photo) repeated at the top as an index | head; T3 stages 01/03/05; H6 strip | head img-08; img-01, img-13, img-09 | — |
| Services | services | four services: Title review & flat-plan audit; Redesign; New launch; Issue production + art direction retainer — who it is for, what you get, typical length | head T3 stage; T2 dark shelf of 4 services | head img-15 (stage); img-02, img-07, img-10, img-13 | — |
| Fees | fees | **price table** (§8, 7 rows), what a fee covers (4 ruled cells, light), payment (40% on start, 60% on handover; issue production invoiced per issue on press day), what is not included (print, paper, postage) | head; T2 light | head img-14; img-11 | — |
| About | about | founded 2014 by Ines Varga in a former print finisher's; the steel table; why only magazines; how we work with publishers (one designer per title, never more than six titles in production); studio facts | head; T3 stage with board | head img-12; img-15, img-16 | — |
| People | people | 7 named people (§8) in a 4+3 ruled grid: hands-at-work photo (no posed portraits; face turned away or out of frame), name, role, titles they work on | head; T2 light grid | head img-15; img-13, img-14, img-16, img-08, img-11, img-12, img-10 (7 cells) | — |
| Commission | commission | how to start (3 things to send: title, a recent issue or sketch, press date), what happens in the first two weeks, reply within 2 working days, first call free; **enquiry form slot** | head T3 stage + board; | head img-11; img-01 | contact slot + mailto fallback (commissions@) |
| Contact | contact | address, studio hours, phone, two emails, how to find us (tram 4 to Tannery Row, 3 min walk; bicycle racks in the yard), visits by appointment | head | head img-12 | contact slot + mailto fallback (studio@) |
| Newsletter | newsletter | "The Flat-plan": what each letter contains, cadence (first Tuesday of each month, 08:00), a sample issue outline, privacy line | head | head img-13 | newsletter slot |
| Journal | journal | posts list (role `posts`, empty content) — dated rows: date Outfit 0.875rem #4A5964 (width 140px), category caps red link, title Fraunces 1.25rem, 1px #C3C9CC rules | — | — | — |
| Post | flat-plan-for-a-quarterly | "How we flat-plan a 128-page quarterly" — category Process; tags flat-plan, quarterly | head | img-08 | — |

theme-meta `pages`: home, about, news (→ journal), article (→ post), category (Process), tag (flat-plan), newsletter (→ newsletter page), contact (→ contact page). ≥9 reachable pages ✔. Extra posts (short): 2026-11-26 Press "Fernhouse Review No. 27 on press"; 2026-11-12 Titles "Brackwater No. 06 goes to 176 pages"; 2026-10-29 Process "Choosing an uncoated stock".

---

## 6. Colour (reference hexes kept; panel = row hex; accent = MagCulture red −5% lightness)

| Role | Hex | Share (page) | Source token |
|---|---|---|---|
| Ground (page, rail, logo row, boards) | #FCFCFC | ~45% | tok(a) NDC ground #FCFCFC, unchanged |
| Soft band (H6 strip, light shelves) | #F3F4F2 | ~10% | stage-a paper; NDC ground −3% lightness |
| Panel (hero/inner heads) | #4A5964 | ~28% first screen, ~8% page | row hex (藍鼠); replaces NDC's photo-only chrome as the row requires a solid panel |
| Ink (text, rail line, pill outline) | #1A1A1A | text | tok(a)(f) NDC ink #1A1A1A |
| Dark band (shelf, letter band) | #262626 | ~10% | tok(a) MagCulture ink band #262626 |
| Shelf rules on dark | rgba(184,155,152,.45) | lines | tok(a)(d) MagCulture dusty rose rule #B89B98 |
| Rules on light | #C3C9CC | lines | stage-a soft rule (slate-tinted hairline) |
| Secondary text / eyebrows on light | #4A5964 | text | row hex |
| **Accent** (caps links on light, the one CTA button, newsletter submit) | **#C9101A** | <3% | tok(a) MagCulture red #E30613, lightness −5% to sit with the quiet slate palette (stage-a's #C8452C dropped: the reference red is the signature of T2's links) |
| Accent on dark (caps links on #262626) | #FF6B5E | <1% | derived from #E30613 for ≥4.5:1 on #262626 (5.4:1) |

Contrast: white on #4A5964 ≈ 7.2:1 ✔; #C9101A on #FCFCFC ≈ 5.8:1 ✔; white on #C9101A ≈ 5.6:1 ✔; #4A5964 on #FCFCFC ≈ 7:1 ✔; white on #262626 ≈ 15:1 ✔.
**First-screen saturated share ≤15%** (`scripts/check-first-screen.py`; row min(30%, reference); target ≤6%). Red never in the first screen, never as a band or background, never on more than one button per page.

---

## 7. Type (font_direction: serif)

- **Latin display + body:** Fraunces (variable: wght 100–900, opsz 9–144, roman + italic) — NDC sets body in a serif (Source Serif 4, tok(b)) and headings at 520; Fraunces covers both. **Latin labels / nav / caps / pill:** Outfit (variable wght 100–900). Both self-hosted woff2 in `assets/fonts/`, declared in theme.json `settings.typography.fontFamilies` with `fontFace` (editor iframe and front end load the same files); listed in theme-meta `fonts[].files` with license (OFL) + `licenseFile`; family names in readme.txt.
- **CJK:** headings **Noto Serif TC** (zh-TW subset) / **Noto Serif JP** (ja subset) — 明體, bundled subset woff2 declared in theme.json fontFace (Hokuto/Hada subset workaround; the zh subset script is broken). CJK body uses system fonts (no bundled CJK font in body stacks, no Japanese font in the zh stack). style.css uses `:lang(` rules → copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once` it.
- **Stacks:**
  - heading en/fr/de: `"Fraunces", Georgia, "Times New Roman", serif`
  - body en/fr/de: `"Fraunces", Georgia, "Times New Roman", serif`
  - label en/fr/de: `"Outfit", system-ui, -apple-system, "Segoe UI", sans-serif`
  - `:root:lang(zh*)` heading: `"Fraunces", "Noto Serif TC", "Songti TC", "PMingLiU", serif`; body: `"Fraunces", "Songti TC", "PMingLiU", "PingFang TC", serif` (system only)
  - `:root:lang(ja)` heading: `"Fraunces", "Noto Serif JP", "Hiragino Mincho ProN", "Yu Mincho", serif`; body: `"Fraunces", "Hiragino Mincho ProN", "Yu Mincho", serif` (system only)
  - labels in zh/ja keep Outfit for Latin, then `"PingFang TC"` / `"Hiragino Sans"` system fallback.
- **Scale** (16px root; source token in brackets):
  | Use | Size / weight / line-height |
  |---|---|
  | Hero h1 (theme.json `display`) | **4.75rem** / 300 / 1.02, −0.015em, opsz 144 (largest ≥4.25rem ✔) [stage-a ≥4.25rem; NDC caption scaled up for the panel]; 1280 `clamp(3.25rem, 4.4vw, 4.75rem)`; 390: 2.75rem |
  | Inner h1 | 4.25rem / 300 / 1.04; 390: 2.5rem |
  | Ghost word | 11.875rem (190px) / 200 / 1, rgba(255,255,255,.2) [tok(b) ghost ~190px w200 20%]; 390: 5rem (stages only) |
  | Section title | 2.75rem / 300 / 1.1 #1A1A1A |
  | Shelf title (on dark) | 2.5rem / 400 / 1.1 white, centred [MagCulture "New this week" ~40px] |
  | Stage caption (on photo) | 2.375rem (38px) / 500 / 1.3 white [tok(b) H2 on photo 37.95/49.3 w520] |
  | Board title | 1.5625rem (25px) / 500 / 1.6 #1A1A1A [tok(b) H2 on white board 25.3/40.5 w520] |
  | Body | 1.0625rem (17px) / 400 / 1.7 Fraunces opsz 14 [tok(b) body 16.87px serif] |
  | Pull line | 1.5rem / 300 italic / 1.45 |
  | Rail pill | 1.0625rem (17px) / 400 / 26px Outfit, tabular [tok(b)(f) pill 16.87px] |
  | Caps link / eyebrow | 0.8125rem (13px) / 500 Outfit, uppercase, .14em [tok(b) MagCulture caps 13px .14em] |
  | Nav | 0.9375rem / 500 Outfit |
  | Shelf cell title / issue line | 1.25rem/600 Outfit · 0.9375rem/400 Outfit |
- zh-TW / ja: heading sizes ×0.75 (ghost words ×0.6 and set in Latin — keep the Latin ghost words untranslated in all languages, they are decorative and `aria-hidden`), body line-height 1.85; fr/de `hyphens: auto`. Uppercase only on caps links/eyebrows/language switcher (Latin languages; zh/ja no transform, letter-spacing .06em).

---

## 8. Fixed facts (brand.md must match; identical in every language)

- **Name / place:** Henshu Studio — editorial design studio for independent magazines. Unit 4, Canal Works, 18 Tannery Row, Eastmere (fictional), in a former print finisher's building. Founded **2014** by Ines Varga. **7** people around one steel table (4.2 m). **14** titles designed since 2014; **212** issues sent to press; never more than **6** titles in production at once; one lead designer per title.
- **Hours:** studio Mon–Fri 09:30–18:00; visits by appointment; closed weekends and public holidays. Press checks attended on any day the printer runs. Enquiries answered within **2 working days**; the first call is free.
- **Daily routine (brand.md "day"):** 09:30 the day starts at the steel table with the flat-plans of every title in production pinned on the wall; 10:00–13:00 layout; 14:00 proofs come back and are read aloud against the flat-plan; 17:30 the wall is updated and tomorrow's press checks confirmed.
- **Process (5 stages; H6, Process page, post):** 01 Reading the title — 2 weeks (we read the last six issues and meet the editors) · 02 Flat-plan — 1 week (the issue on one wall, spread by spread) · 03 Templates & type — 3–4 weeks (grid, masthead, type system, picture rules) · 04 Issue make-up — 3 weeks per issue (layout, proofs, picture edit) · 05 Press check — 1–2 days at the printer (we sign off the sheets with the publisher).
- **Price list (7 rows; excl. VAT; print, paper and postage not included):**
  | Service | Unit | Price |
  |---|---|---|
  | Title review & flat-plan audit | one-off | €1,800 |
  | Redesign — masthead, grid, type system, templates | per title | from €14,500 |
  | New launch — identity, templates and issue zero | per title | from €18,900 |
  | Issue production, up to 96 pages | per issue | €4,200 |
  | Issue production, 97–176 pages | per issue | €6,100 |
  | Press check attendance | per day + travel | €480 |
  | Art direction retainer | per month | €2,600 |
  Payment: 40% on start, 60% on handover; issue production invoiced on press day. Home H9 shows rows 1, 2 and "Issue production from €4,200 per issue".
- **People (7):** Ines Varga — founder and creative director; Kwame Asante — art director; Lena Hoffmann — senior designer, typography; Mateo Ruiz — production and print (attends every press check); Priya Nair — picture editor; Elin Sørensen — designer; Yusuf Demir — studio manager and commissions.
- **Cases (4; home shows 1–3, Work shows all):**
  1. **Quiet Acre** — rural land quarterly; redesign 2025; 230 × 300 mm, 128 pp, moved from gloss to an uncoated 120 g stock; current No. 31 (Winter 2026). Lead: Lena Hoffmann. Pull line: "The pictures got quieter and the long reads got longer."
  2. **Brackwater** — coastal culture biannual; launch 2023 (issue zero, 176 pp); 210 × 280 mm; current No. 06 (2026), 176 pp. Lead: Kwame Asante. Pull line: "Issue zero was flat-planned eleven times before it went to press."
  3. **Fernhouse Review** — literary review; issue production since 2019; 170 × 240 mm, 96 pp; current No. 27 (Autumn 2026). Lead: Elin Sørensen. Pull line: "Twenty-seven issues, the same grid, never the same issue."
  4. **Slow Ferry** — travel-by-water magazine; redesign 2021; 200 × 260 mm, 144 pp; current No. 12 (2026). Lead: Ines Varga. (Work page only.)
- **Shelf (home H4 four cells):** Quiet Acre No. 31 · Winter 2026 · 128 pp · uncoated; Brackwater No. 06 · 2026 · 176 pp; Fernhouse Review No. 27 · Autumn 2026 · 96 pp; Slow Ferry No. 12 · 2026 · 144 pp.
- **14 titles (Titles page; logo row shows 1–6; all fictional):** Brackwater, Quiet Acre, Fernhouse Review, Slow Ferry, Marrow & Salt, Ledger of Small Things, Hedgerow Notes, Tin Roof, Night Bus, Second Harbour, Long Field, The Allotment Paper, Pale Ink, Field & Fold.
- **Contact:** studio@henshu-studio.example (general, Contact page fallback); commissions@henshu-studio.example (Commission page fallback and newsletter fallback); +00 20 7946 0412. Tram 4 to Tannery Row, 3 minutes on foot.
- **Newsletter:** "The Flat-plan", monthly, first Tuesday of each month at 08:00.

---

## 9. Scroll effects & parallax

Three effect families on the home page (limit 3): **parallax**, **reveal-zoom**, **reveal-up with stagger**; plus the T1 rail pill (theme CSS scroll timeline, not an sp class). Set in style.css (CSS variables only; sp-scroll files copied unchanged): `.sp-reveal { --sp-dist: 24px; }`, `.sp-reveal--zoom { --sp-dur: .8s; }` (NDC stage cross-fade ~600–800ms, tok(g)).

| Effect | sp-* class | Block | Source (reference) | Trigger / time / easing |
|---|---|---|---|---|
| **Parallax — hero** | `sp-parallax` on `hs-hero__photo` (moving layer = `figure>img` img-01); panel text, header, logo row outside it | H1 | NDC stage motion behind the fixed caption/rail (tok(g)) | CSS scroll-driven (`animation-timeline: view()`), sp-scroll.js IO fallback; `--sp-par: 8%` desktop, `6%` <782px; linear |
| **Parallax — press band** | `sp-parallax` on H7 Group (`figure>img` img-09); caption + ghost word are siblings, not in the layer | H7 (also Process page stage 05) | NDC stage drift / ghost word drift (tok(g)) | `--sp-par: 10%` desktop, `6%` mobile; linear |
| Reveal zoom | `sp-reveal sp-reveal--zoom` on the **stage image's wrapper figure inside** `hs-stage` (the stage Group itself keeps `overflow:clip` and carries no clip-path; caption, ghost and board are not revealed) | H3, H5, H8 stages; Work page stages | NDC stage cross-fade into place on snap enter, ~600ms ease (tok(g)) | IntersectionObserver, `--sp-dur: .8s`, `cubic-bezier(.23,1,.32,1)`, scale 1.06→1 + fade |
| Reveal up + stagger | `sp-stagger` on the row, `sp-reveal sp-reveal--up` on each child | H4 four shelf cells; H6 five spreads; H3/H5/H8 text columns (single `sp-reveal--up`, no stagger) | MagCulture has none (hover 150ms only) — we add a quiet 24px rise so the shelf reads cell by cell | IO, 0.8s sp default, `cubic-bezier(.23,1,.32,1)`, 24px, stagger 0.12s |
| Rail pill (not sp) | theme CSS `hs-rail-move` / `hs-folio` with `animation-timeline: scroll(root block)` | site-wide | NDC year pill sliding down the rail (tok(f)(g)) | continuous, linear; folio `steps(8, jump-none)`; static "p. 01" without support / reduced motion / `?sp-static` / editor |

- No reveal in the hero (H1) or the logo row, on the forms (H10, Commission, Contact, Newsletter), the price table, or legal text. No horizontal scrollers planned (so no reveal-in-scroller issue). Ghost words and boards are never revealed or moved.
- `.sp-reveal` count on home ≈ 4 + 5 + 3 + 3 = 15 elements across 4 blocks (≤60% of 11 blocks = 6 blocks ✔ — reveals are in H3, H4, H5, H6, H8 = 5 blocks).
- Parallax kept on mobile at 6%. Verify with `check-parallax.mjs` (≥6px desktop and mobile, ≤1px under reduced motion; ≥3 reveals hidden before entering, none transparent at the bottom).

---

## 10. Images (16; one STYLE for all)

**Imagery: photo** (stage-a IMAGERY = photo → documentary photography STYLE; both reference sites are photographic).

STYLE: `High-key documentary photograph, soft natural daylight from tall studio windows, neutral and quiet palette (steel grey, slate blue-grey, paper white, kraft brown, pale concrete, small muted colour only inside printed pages), fine film grain, 35mm lens, honest unposed moment in a modern international editorial design studio or print works, diverse adult designers and printers, hands at work, calm and precise mood, clean composition with generous wall or table space, printed matter shown as abstract photographs and colour fields only, no text, no letters, no numbers, no legible type on any page, cover or screen, no logos, no brand marks, no Japanese elements.`

| id | Subject / composition | Ratio / px | Used on (★ = home) |
|---|---|---|---|
| img-01 | **KV:** a flat-plan of ~40 small thumbnail spreads pinned in rows on a pale wall; below it a brushed steel table with stacks of folded printed signatures, a proof sheet and a loupe; a designer's hands sliding one signature along the table; subject weighted to the left-centre, wall in the upper half | 4:3, 2000×1500 (cropped portrait-ish in hero) | ★ H1; Process; Commission |
| img-02 | Quiet Acre case: an open uncoated-paper magazine spread on a steel table, soft landscape photograph across the spread, pencil beside, daylight raking across the paper texture | 3:2, 2000×1333 | ★ H3; Work; Services |
| img-03 | Printed magazine (cover only, abstract field landscape photo, no type) lying flat on pale steel, tight top-down crop, slight paper shadow | 0.7:1, 840×1200 | ★ H4 cell 1; Titles |
| img-04 | Printed magazine cover, abstract coastal water/colour field, no type, flat on pale steel | 0.7:1, 840×1200 | ★ H4 cell 2; Titles |
| img-05 | Printed magazine cover, plain uncoated cream with a small black-and-white photograph of leaves, no type | 0.7:1, 840×1200 | ★ H4 cell 3; Titles |
| img-06 | Printed magazine cover, photograph of a ferry deck rail and grey sea, no type | 0.7:1, 840×1200 | ★ H4 cell 4; Titles |
| img-07 | Brackwater case: a launch dummy — several blank-bound mock-up issues fanned on a table beside colour swatches and paper samples, a designer's hand flipping a page | 3:2, 2000×1333 | ★ H5; Work; Services |
| img-08 | Wide view of the studio wall covered with flat-plans of three titles, two designers standing and moving thumbnails, steel table in the foreground | 21:9, 2000×857 | ★ H6; Process head; People; post |
| img-09 | Press check: a printer and a designer under a viewing booth light at the delivery end of an offset press, inspecting a printed sheet, loupe in hand | 16:9, 2000×1125 | ★ H7 parallax band; Process stage 05 |
| img-10 | Fernhouse Review case: galley proofs laid out in a long row on the table, a red pencil, hands marking a correction (marks not legible) | 3:2, 2000×1333 | ★ H8; Work; Services; People |
| img-11 | Commission: the corner of the steel table with a first hand-drawn flat-plan sketch on squared paper, a cup of coffee, a recent printed issue, morning light | 4:5, 1200×1500 | ★ H9; Commission head; Fees; People |
| img-12 | The studio room: one long steel table, seven chairs, tall windows, flat-plans on the far wall, empty at 09:30 | 16:9, 2000×1125 | Work head; About head; Contact head; People |
| img-13 | Close-up of hands folding and collating a printed signature on a bone folder, paper grain visible | 3:2, 1600×1067 | Newsletter head; Process; Services; People |
| img-14 | Paper stock library: shelves of paper sample books and stacked uncoated sheets in quiet greys and creams | 3:2, 1600×1067 | Titles head; Fees head; People |
| img-15 | A designer at the table seen from behind/side (face turned away), arranging picture prints on a layout grid sheet | 4:5, 1200×1500 | Services head; About; People head |
| img-16 | Bindery/delivery: shrink-wrapped stacks of a finished printed issue on a pallet at the print works, morning light | 3:2, 1600×1067 | Work (Slow Ferry); About; People |

16 images (within 12–18). Home uses 11 (★). Each webp ≤300 KB, ≤2000px; 0 cut-outs. Inspect each with Read; regenerate any frame with legible text, mastheads, logos, broken hands/faces, or style drift (saturated colour, dark moody grade). The four cover shots (img-03…06) must look like real printed magazines without any type.

---

## 11. Responsive rules

- **390px:** no vertical text; no absolutely positioned labels over text anywhere in the first screen; hero = panel (text) → photo → logo row in flow; ghost word hidden in the hero; rail hidden (<1200px). Stages: caption stays inside the photo bottom-left at 1.5rem (photo caption, outside the first screen); board moves below the photo in flow; text column below. Shelf: 2 columns (≥600px) / 1 column (<600px), rules still shared (grid borders as specified). H6 strip: the five spreads stack vertically (each still a spread with a fold line, 1px shared rules) — responsive fallback, not a designed vertical timeline. H9 photo above text. H10 form: field and button stack full width. No horizontal overflow at 390, 800 and 1280.
- **1024–1199px:** no rail, no body right padding; header nav collapses to the menu toggle below 1100px.
- **Price table** (Fees page) at ≥782px: **full container width** (max 1500px − 2×96px), 3 columns (Service | Unit | Price), price column `white-space: nowrap; text-align: right; width: 1%` (shrink to content), never clipped at 800 or 1280; 1px #C3C9CC row rules, Fraunces 1.0625rem service, Outfit 0.875rem unit, Fraunces 1.25rem price. **Every table at <782px stacks**: each row a block — service (Fraunces 600), then "Unit · Price" on one line with the price right-aligned and nowrap.
- H9 fee lines: label left, price right nowrap, at every width.
- Logo row: 7 cells ≥1200px; 1+3×2 grid below 1200px.

---

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)

- Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, its CSS and editor JS unchanged to `assets/`; `require` in functions.php. Read `pipeline/assets/forms/README.md`. Each form is its own dynamic block via `shippress_form_slot`; **never in the first screen** of any page; **no sp-reveal** on any form or its wrapper.
- **Commission page** (the booking/enquiry page) and **Contact page:** `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`, `$fallback` = `ob_start()`-buffered literal button markup, kept with its class and href: Commission → "Write to commissions" → `mailto:commissions@henshu-studio.example?subject=<forms_contact_subject>`; Contact → "Write to the studio" → `mailto:studio@henshu-studio.example?subject=<forms_contact_subject>`. Never a link to /contact/. With CF7/WPForms the plugin form renders; recommended fields for site owners: name, publication/title, email, phone (optional), what you need (review / redesign / launch / issue production), page count, press date, message, link to a recent issue.
- **Newsletter page** (standalone page, not an alias of the posts list) and **home H10:** `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'commissions@henshu-studio.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )`. Without plugins: required `type=email` field + submit; native mailto POST carrying the entered address; visible notice "This opens your email app to send the request. You are not subscribed until we reply." MailPoet (explicit id) / Mailchimp for WP first; CF7/WPForms only via an explicit newsletter form id. The footer links to the Newsletter page (no second slot).
- **Tokens** (style.css maps theme.json tokens to `--sp-form-*`):
  - Light ground (Commission/Contact/Newsletter pages on #FCFCFC): `--sp-form-surface #FFFFFF`, `--sp-form-text #1A1A1A`, `--sp-form-border #C3C9CC`, `--sp-form-accent #4A5964`, `--sp-form-on-accent #FFFFFF`, `--sp-form-focus #4A5964` (2px outline, 2px offset), `--sp-form-radius 0` for inputs (MagCulture square field) and 999px for submit (NDC pill).
  - Dark ground (H10 #262626, MagCulture subscribe band): surface #FFFFFF (MagCulture white field on dark), text #1A1A1A, border transparent, accent **#C9101A** (MagCulture red SIGN UP), on-accent #FFFFFF, focus #FFFFFF 2px outline 2px offset; label/notice text #FFFFFF at 86%.
  - Error: text and border #B3261E (light) / #FF8A80 (dark), message 0.875rem under the field; success: #2E5E4E on #E7EFEA (light) / #BFE3D0 text (dark).
  - Inputs 50px tall, 1rem Outfit text, label 0.8125rem/500 caps .14em above the field (visually hidden on H10 with placeholder "Enter email address", label still in the DOM). Checkbox/radio 20px, `accent-color` = accent. Scope CSS to plugin classes and `.sp-newsletter-fallback`; no global input/form selectors.
- **i18n (five languages, semantic keys in inc/i18n/en.php, extract with `L10N_SEMANTIC=1`):** `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email` (fallback label), `forms_contact_subject`, `forms_name`, `forms_title`, `forms_phone`, `forms_need`, `forms_pages`, `forms_press_date`, `forms_message`, `forms_error_required`, `forms_error_email`, `forms_success`. Translate the dynamic block attributes, not only visible pattern text. Pass `form-runtime-check.php` in five languages and `repo-gates.sh forms`.

---

## 13. Home acceptance checklist

1. Overlay header (mark + wordmark on the panel, one Navigation block + white outline pill on the photo); exactly one menu; not sticky.
2. Fixed issue rail at ≥1200px: #FCFCFC 101px column, photo stops at it; line dashed above / solid below an outlined 999px pill "p. 01"; pill travels down on scroll in Chrome; static under `?sp-static` and reduced motion.
3. Hero split: slate #4A5964 panel 42% with eyebrow, h1 "Magazines that still go to print." at 4.75rem 300 white bottom-aligned, lede, caps link, ghost "flat-plan"; photo img-01 (flat-plan wall + steel table + signatures) 58%, no text on it, parallax 8%.
4. Logo row with label + six typeset fictional mastheads in hairline cells; all KV items visible at 1440×900.
5. Studio note with the large sentence and the 2014 · 14 · 212 line.
6. Three case essays alternating (stage left / right / left), each with white caption bottom-left on the photo, 190px 20% ghost word, white square board overlapping the top corner opposite the text, long-form column with pull line and red caps link.
7. Dark #262626 ruled shelf: four cells sharing single rules, printed issues centred with paper shadow, names/issue lines, red caps links with chevrons.
8. #F3F4F2 flat-plan strip: 21:9 photo + five spreads in one ruled row with fold lines.
9. Full-bleed press band moving in parallax with its caption and ghost word not in the layer.
10. Commission block with three fee lines (nowrap prices) and the only red button on the page.
11. Inset dark letter band with a working newsletter slot (email + submit + notice) without plugins; no reveal on it.
12. 11 distinct photos on home, no repeats, no cut-outs; first-screen saturated share ≤15% (target ≤6%).
13. auto-gates pass at 390/800/1280; check-parallax passes (desktop + mobile); no horizontal overflow; reduced motion and no-JS show everything.
14. All numbers equal §8 (2014, 7 people, 14 titles, 212 issues, fees, issue numbers).

---

## 14. Similarity table (target ≈80%; values from `reference-tokens.md`)

| Dimension | Reference (token) | This theme |
|---|---|---|
| Ground | #FCFCFC (a) | #FCFCFC |
| Ink / lines | #1A1A1A (a)(f) | #1A1A1A |
| Dark band | MagCulture #262626 (a) | #262626 (shelf, letter band) |
| Accent | MagCulture red #E30613 <4%, caps links + SIGN UP (a) | #C9101A (−5% lightness) <3%, caps links + one CTA + Sign up |
| Shelf rules | dusty rose #B89B98, shared 1px (a)(d) | rgba(184,155,152,.45) on dark, shared 1px |
| Panel colour | none — photo ~93% of first screen (a) | slate #4A5964 panel ~28% (row requires on-solid-panel) + photo ~45% |
| First-screen saturation | 0% chrome accent; colour from photos (a) | ≤15%, target ≤6%; no red in the first screen |
| Rail | 101px #FCFCFC column x 1339–1440, full height (c) | 101px #FCFCFC, fixed, full height, ≥1200px |
| Rail line | 1px ink y 144–756, dashed above pill / solid below (c)(f) | 1px #1A1A1A, top 144 / bottom 144, dashed above / solid below |
| Pill | 63×26, r999, 1px ink, 16.87px, year (d)(f) | min 63×26, r999, 1px #1A1A1A, 17px Outfit, folio "p. 01…09" |
| Stage photo | 1339×900 ≈1.49:1, r0, no mask (e) | hero 777×760 photo r0; case stages 1.49:1 r0 |
| Stage caption | white 37.95/49.3 w520 bottom-left x 101 / y 800 (b)(e) | Fraunces 2.375rem/1.3 w500 white, left 6.25% bottom 7% |
| White board | 428×261 r0 #FCFCFC overlapping top-right, inset 17px (e) | 32% of stage width, r0, #FCFCFC, inset 17px top/side, top-right (mirrored top-left on H5) |
| Board title | 25.3/40.5 w520 ink (b) | Fraunces 1.5625rem/1.6 w500 #1A1A1A |
| Ghost word | ~190px w200 white 20% (b)(f) | Fraunces 11.875rem w200 rgba(255,255,255,.2) |
| Logo mark | hairline outline mark 46×26 top-left (f) | hairline flat-plan mark 26×18 + wordmark top-left |
| Header | 4.5rem, no visible nav (menu icon in rail) (c) | 4.5rem overlay, one nav + outline pill; language switcher in the rail |
| Body | 16.87px serif (b) | Fraunces 1.0625rem/1.7 |
| Caps links | 13px .14em red + chevron (b)(f) | Outfit 0.8125rem 500 .14em #C9101A (#FF6B5E on dark) + chevron |
| Container / grid | 1500px max, 12 cols, gap 2rem, side 6rem (c) | 1500px max, 12 cols, gap 2rem, side 96px (20px mobile) |
| Section padding | MagCulture ~140px, page margin 40px (c) | 140px (H2, H4, H9), 120px (H6); shelf margin 40px |
| Shelf cells | 4 × 340px, ≈1:1.1, cover 0.7:1 centred, soft shadow (c)(e)(d) | 4 equal (≈340px at 1440), 1:1.1, cover 0.7:1 at 62% cell height, shadow 0 10px 24px rgba(0,0,0,.28) |
| Newsletter band | dark inset band, white field 360×50 + red button (scroll-mag-3600) | #262626 inset 25px, field 360×50 + #C9101A "Sign up" |
| Radius | cards 7px, pill 999px, MagCulture 0 (d) | photos/boards/shelf/inputs 0; pills/buttons 999px; (no 7px cards — none used) |
| Shadows | none (NDC); paper shadow on covers (MagCulture) (d) | none except shelf covers |
| Motion — rail | pill slides with scroll, year swaps ~200ms (g) | CSS scroll timeline, linear; folio steps |
| Motion — stage | snap + cross-fade ~600ms ease, ghost drift (g) | `sp-reveal--zoom` .8s cubic-bezier(.23,1,.32,1); `sp-parallax` 8% hero / 10% press band; no scroll-snap (would trap readers on long essays) |
| Motion — sections | MagCulture none; hover 150ms (g) | `sp-reveal--up` 24px + `sp-stagger` .12s on shelf and strip; hover 150ms |
| Imagery | documentary photography, neutral grounds (e) | high-key documentary, steel/paper neutrals |
