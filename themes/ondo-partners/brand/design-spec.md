# Ondo Partners — Design spec (stage 1)

Row b52-5 · type business · archetype sticky-media · page_structure metrics-ledger · first_screen horizontal-scroll-strip · nav top-bar · font_direction **serif** (Newsreader / Karla; CJK Noto Serif TC / Noto Serif JP) · palette_energy **quiet** · **IMAGERY: photo** (high-key documentary, real photography).
Reference: https://www.jri.co.jp/ (research institute / consulting — pale split hero with printed covers sliding over a field of ghost keywords, pager dots + pause disc, notice label cell, hairline Latin section words, white cards with a 1px blue rule and pipe-separated links). Secondary: https://www.e-konzal.co.jp/ (energy and climate consultancy — inset navy panel with a 2px gold vertical rule, giant outlined section words over dated rows with pill chips).
Screens in `brand/ref/`, measurements in `brand/reference-tokens.md`, cited below as `tok(a)…tok(g)`. All facts in §8 are binding for the home page, every inner page and all five languages (en, zh-TW, ja, fr, de). Photographs, copy, names and logos are our own; no reference photograph, cover, text, logo or page layout is copied.

---

## 1. Borrowed signature techniques (all three must be obvious at a glance; do not "soften" any of them)

### T1. Report-cover strip over ghost keyword columns (JRI first screen)
- **Source:** https://www.jri.co.jp/ first screen (`ref/jri-first.png`; tok(a)(e)(f)(g)). The hero is a 50/50 split under the header: left half pale grey #F5F5F5 with a small label, a two-line title, two lines of text and one solid blue rectangular button (250 × 40, r0); right half a saturated field covered in **ghost keyword columns** (translucent white type 60–70px, some vertical, some horizontal) with **two framed printed covers** (portrait ≈0.78, flush, r0, white edge) standing on it. Slides move **sideways, 1000ms**; **10px dots with a 2px ring** and a **30px pause disc** sit at the foot. Contrast: flat pale half against a strongly coloured, busy half.
- **Ours (home H1):** left half pale cool grey #F2F4F6 with label, H1, lede and one slate button; right half a **slate field #3E4A56** with **ghost caps keyword columns** in Newsreader (white 14 %) and a **horizontal strip of four framed "pathway sheet" photographs** (portrait 0.78, 4px white mat, r0) — two fully visible, the third peeking 64px at the right edge — that slides one frame sideways every 6 s (1000ms), with 4 dots and a 30px pause disc at the foot. The covers become printed pages of a bank's transition plan photographed on a walnut table. Details in §3.
- **Inner pages ("cover head", every inner page):** split head, height 420px at 1440 (`min-height: 420px`): left 50 % pale #F2F4F6 with breadcrumb label (Karla 0.8125rem caps .14em #2F6A94), h1 Newsreader 3.5rem/1.1 400 #232B33, one-line lede; right 50 % slate field with **two ghost words for that page** (e.g. Fees: "FEES" / "PER PLAN") and **one** framed photo (0.78, 4px white mat, height 300px) standing in the field — static (no slider), `sp-parallax` on the ghost layer only (§9).
- **Do not weaken:** the hard vertical seam between the pale half and the coloured field; the field must be the solid slate (no gradient, no photo background); ghost words must be large (≥3.5rem) and visibly readable as words at 14 % white; frames must look like printed sheets (white mat, portrait, no radius, no shadow larger than `0 1px 2px rgba(0,0,0,.18)`); the next frame must peek at the right edge; dots + pause disc visible.

### T2. Pipe-linked service cards (JRI feature cards)
- **Source:** jri.co.jp feature cards (`ref/scroll-jri-3600.png`; tok(c)(d)): white cards (490 wide, gap 20, no shadow, r0) on a pale warm-grey band #F6F4F2; photo across the top; **centred blue title** (18px, 400); a **1px blue rule inset 20px** from the card sides; 14px text; a **footer row of 2–3 bold blue links separated by 1px vertical pipes**.
- **Ours (home H3 "SERVICES"):** two cards in the 1000px container on the pale band #F2F4F6. Card = white, r0, no shadow, 490 wide, gap 20. Photo 2.4:1 (490 × 204, `object-fit: cover`, r0). Body padding `24px 20px 28px`: title centred Newsreader 1.375rem/1.4 400 #2F6A94 → 1px #2F6A94 rule (margin 18px 0, full body width = inset 20px from the card edge) → text Karla 0.9375rem/1.8 #232B33 (2–3 lines) → price line Karla 0.875rem 700 #232B33 `white-space: nowrap` → **pipe link row**: Karla 0.875rem 700 #2F6A94, items separated by 1px × 14px #D3D8DD vertical rules (padding 0 18px; first item padding-left 0). Card 1 "Transition plan review" links: `Scope | Six weeks | Fees` → /services/#review, /approach/#weeks, /fees/. Card 2 "Financed-emissions ledger" links: `Method | Sample ledger | Fees` → /ledger/#method, /ledger/#sample, /fees/.
- **Inner pages:** Services (six cards, 2 × 3), Cases (three cards, one per case, links `Situation | What we changed | Ledger`), Approach (two cards: "What we read" / "What we write"), About (two cards: "Why regional banks" / "How we are paid"), Journal list (post cards; pipe row = category | tag | date).
- **Do not weaken:** centred coloured title, the 1px coloured rule under it, the pipe-separated bold link row at the foot; white card on pale band, no rounding, no shadow, no card hover lift (hover = link underline only).

### T3. Giant outlined section word + ledger rows (E-Konzal NEWS / MEMBER)
- **Source:** e-konzal.co.jp news (`ref/scroll-ekonzal-900.png`; tok(b)(c)(f)): left column a 14px blue label above-left of a **120px outlined display word** (transparent fill, 2px navy stroke, tracking 12px); right column **rows 73px tall** with date, a **navy pill chip** (white 14px, padding 3px 12px, r12) and a line of text, each closed by a **1px navy rule**.
- **Ours (home H4 "LEDGER" and H7 "NOTES"):** container 1200, grid `4fr 8fr`, gap 64px. Left: label Karla 0.875rem 700 #2F6A94 (e.g. "Financed emissions, 2025 book"), then the word in **Newsreader 500, 7.5rem (120px), caps, letter-spacing 0.1em (12px), line-height 1, `color: transparent; -webkit-text-stroke: 2px #3E4A56`** (fallback `@supports not (-webkit-text-stroke: 1px) { color: #3E4A56 }`). Right: rows `min-height: 73px`, padding 14px 0, `border-bottom: 1px solid #3E4A56`; row line 1 = leading meta (Karla 0.9375rem #2F6A94, tabular) + chip (#3E4A56 bg, white Karla 0.8125rem, padding 3px 12px, radius 12px); line 2 = text or figure line.
  - H4 ledger rows: meta = sector, chip = scope ("Scope 1–2 financed" / "Scope 3"), line 2 = **figure** Newsreader 2rem/1.2 400 #232B33 `tabular-nums lining-nums` + "tCO₂e" + share "· 31 % of book" (Karla 0.9375rem #5B6672). Final total row has a **2px #B98E3F rule above** (gold, E-Konzal accent) and the figure in 2.5rem.
  - H7 notes rows: meta = date "2026.11.24", chip = category, line 2 = post title (Karla 1rem #232B33, link).
- **Inner pages:** Ledger (LEDGER + full sample ledger, METHOD + five method rows), Fees (FEES + price rows), People (PEOPLE + roster rows), Cases (each case closes with a 3-row outcome ledger under the word OUTCOME), Contact (VISIT + address/hours rows), Journal archive/category/tag templates (NOTES + dated rows).
- **Do not weaken:** the word must be outlined (not filled), ≥7.5rem desktop (4rem at 390), caps, wide tracking; rows must be ruled with the dark slate 1px rule (not grey hairlines), with pill chips.

### T4 (support, not counted). Inset ink panel with a gold vertical rule (E-Konzal band) = the hero stats row
- E-Konzal's navy panel is inset 120px each side and laps the hero photo's foot; a 2px gold vertical rule separates the huge wordmark from the text. Ours: the H1 stats row (§3) is an ink #232B33 panel inset to the 1200 container, lapping 40px up over the split's foot, a JRI-style steel label cell on its left, a 2px #B98E3F vertical rule, then four figures.

### Continuation into inner pages (each technique on ≥4 inner pages)
| Page | T1 cover head | T2 pipe cards | T3 outlined word + rows |
|---|---|---|---|
| Services | ✔ (FINANCED / REVIEW) | ✔ six services | — |
| Approach | ✔ (PATHWAY / 2030) | ✔ two cards | ✔ WEEKS + 5 review rows |
| Ledger | ✔ (SCOPE 3 / LEDGER) | — | ✔ LEDGER (sample) + METHOD |
| Fees | ✔ (FEES / PER PLAN) | — | ✔ FEES price rows |
| Cases | ✔ (CASES / AGM) | ✔ three cases | ✔ OUTCOME ledger per case |
| About | ✔ (SINCE 2017 / HALVERN) | ✔ two cards | ✔ FIRM rows (founded, people, banks) |
| People | ✔ (PEOPLE / DESK) | — | ✔ PEOPLE roster |
| Commission a review | ✔ (REVIEW / BRIEF) | — | ✔ SEND rows (what to send) |
| Contact | ✔ (VISIT / WRITE) | — | ✔ VISIT rows |
| Newsletter | ✔ (NOTE / MONTHLY) | — | — |
| Journal list, archives, post | ✔ (small head on post) | ✔ post cards | ✔ NOTES rows on archives |

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** JRI's first screen is a research institute showing what it has just published. Left, a calm pale panel: a small label ("Corporate magazine"), a two-line title naming the current issue, two lines saying what it covers, one solid blue button. Right, a bright coloured field packed with ghost words — the institute's themes (finance × technology, sustainability, public–private partnership, ageing society) — set vertically and horizontally like a cloud; on it stand **two printed covers**, flat and framed, as if laid on a desk. Story: *our thinking is printed, current and you can pick it up.* Signature motion: the covers **slide sideways** (1000ms, swing) to the next pair; dots and a pause disc sit at the foot; the ghost words stay still behind. Directly below, a blue "Notice" label cell docks on a pale strip.

**(2) Our translation (climate-transition planning for regional banks; same composition — pale text half + coloured field with ghost words and framed printed sheets; same motion — sheets slide sideways one by one, dots + pause; same image type — real photography of printed documents).** Ondo's published thing is not a magazine but **the bank's own transition plan, printed for the AGM**. The framed "covers" become four photographs of printed pathway pages lying on a walnut table: the pathway page with a falling emissions line, the financed-emissions ledger printout, the tabbed AGM board pack, and a hand turning the plan's sector page. The ghost words become the vocabulary the plan has to defend in front of shareholders: FINANCED EMISSIONS · SCOPE 3 · 2030 · PATHWAY · DISCLOSURE · AGM · INTENSITY. The left half says what the partnership does, in the voice of a firm whose work ends on paper. JRI's notice cell + strip becomes the stats row: a steel label cell "Our book, 2026" docked on an ink panel with four figures (portfolios, years, disclosures, banks). Story: *a transition plan is a printed document that has to survive the next AGM — we help build it, page by page.*

**(3) KV checklist (all six visible in the first screen at 1440×900; #1, #2, #4, #5 also at 390×844 within the first two screens)**
Columns: reference element / our counterpart / position / motion / image (headers in English because theme-repo files must be English).

| # | Reference element | Our counterpart | Position (1440×900) | Motion | Image |
|---|---|---|---|---|---|
| 1 | Pale grey left panel: small label, two-line title, two text lines, one solid blue 250 × 40 button | Pale #F2F4F6 panel: label "Transition planning for regional banks", h1 "A transition plan that survives the AGM." (Newsreader 4.25rem), 2-line lede, solid slate button "Commission a review" 250 × 48 r0 | x 0→720, y 84→644; text column x 220→660 | none (no reveal in hero) | — |
| 2 | Two framed printed covers standing on the field | Four framed portrait photos (0.78, 4px white mat) of printed plan pages on walnut; 2 visible + 64px peek of the 3rd; caption under each frame (Newsreader 1rem white + Karla 0.75rem white 70 %) | right field, frames y 124→484, x 776→1066, 1090→1380, peek 1404→1440 | strip slides one frame left every 6000ms, transform 1000ms `cubic-bezier(.45,.05,.55,.95)` (jQuery swing); loops | img-01, img-02, img-03, img-04 |
| 3 | Ghost keyword columns (translucent white words, vertical + horizontal) | Ghost caps in Newsreader 300, 3.5–4.5rem, rgba(255,255,255,.14): top row "FINANCED EMISSIONS", bottom row "DISCLOSURE · AGM", left vertical "SCOPE 3", right vertical "2030"; plus "PATHWAY", "INTENSITY" mid-height behind frames | whole right field x 720→1440, y 84→644 (behind frames) | still behind the sliding frames; `sp-parallax` drift on the ghost layer `--sp-par: 6%` (desktop only) | — |
| 4 | 10px pager dots (2px ring) + 30px pause disc | 4 dots 10px rgba(255,255,255,.45), active white with 2px white ring offset 2px; pause disc 30px (2px white ring, two 3 × 10 bars; play triangle when paused) | right field foot, centred on x 1080, y 556→586 | click/keyboard; autoplay off under reduced motion / `?sp-static` (shows paused state) | — |
| 5 | Blue "Notice" label cell docked on a pale strip under the split (+ E-Konzal inset navy panel with gold rule) | Stats row: ink #232B33 panel inset to 1200 container, laps 40px over the split foot; steel #2F6A94 label cell 200px ("Our book, 2026" + 18px ring icon), 2px #B98E3F vertical rule, four figures: **41** portfolios reviewed · **9** years · **118** disclosures filed alongside · **23** regional banks | x 120→1320, y 604→748 | `sp-count` on the four figures (1.2s easeOutCubic) | — |
| 6 | Header: logo left, nav row, boxed JP/EN switch, 1px hairline under | One-row top bar 84px: wordmark left, one Navigation, boxed 5-language switch (EN ZH JA FR DE) right; 1px #D3D8DD hairline under | y 0→84 | none (static, not sticky-collapsing) | — |

The scene is mandatory: the four frames must show **printed plan pages on a walnut table** (a falling pathway line chart, a ledger printout with columns, a tabbed board pack, a hand turning a sector page). A laptop screen, wind turbines, a city skyline or a handshake is a fail. No legible text or numbers on any sheet.

---

## 3. First-screen composition

**hero_composition: split-photo-right · hero_text: beside-photo · hero_footer: stats-row · hero_fingerprint: split-photo-right/beside-photo/stats-row**

- **split-photo-right:** block `on-hero` = Group full width, `display: grid; grid-template-columns: 1fr 1fr; min-height: 560px` (y 84→644 at 1440×900; `height: clamp(520px, 62svh, 560px)`). Right cell = Group `on-hero__field sp-parallax` (`--sp-par: 6%`, background #3E4A56, `overflow: clip`, position relative). Inside it: (a) `.sp-parallax__layer` = ghost word layer (aria-hidden, `position: absolute; inset: 0` **only at ≥782px**, CSS grid of the six ghost words, `writing-mode: vertical-rl` only on "SCOPE 3" and "2030" and only at ≥782px); (b) Group `on-strip` (in flow, z-index 1, padding 40px 0 0 56px) = viewport `overflow: clip` holding track `on-strip__track` (flex, gap 24px) of four `figure` frames: each frame `width: 290px; aspect-ratio: 0.78` (≈290 × 372 → we use height 360px, width 281px at 1440; `clamp(220px, 19.5vw, 281px)`), `border: 4px solid #FFFFFF`, r0, `box-shadow: 0 1px 2px rgba(0,0,0,.18)`, img `object-fit: cover`, + figcaption under it (margin-top 12px): line 1 Newsreader 1rem/1.3 white, line 2 Karla 0.75rem/1.4 rgba(255,255,255,.7) caps .08em. Frames: img-01 "Pathway to 2030 / Page 4 of the plan", img-02 "Financed-emissions ledger / Appendix B", img-03 "Board pack, AGM 2027 / Section 6", img-04 "Sector pages / Real estate". (c) Pager row (dots + pause disc) at the field foot, y 556→586, centred, gap 10px between dots, 16px before the disc. The photographs are **only** in the right half; nothing is printed over the pale half.
- **beside-photo:** left cell = Group `on-hero__text`, background #F2F4F6, `display: flex; flex-direction: column; justify-content: center`, padding `0 60px 40px 220px` at 1440 (text starts on the 1000px container line x 220, like JRI), max text width 440px. Content: label "Transition planning for regional banks" (Karla 0.875rem/1.4 700, caps, .14em, #2F6A94, margin-bottom 20px) → **h1** "A transition plan that survives the AGM." (Newsreader **4.25rem/1.08**, weight 400, letter-spacing −0.005em, #232B33, 3 lines; theme.json `display`) → lede (Karla 1rem/1.8 #232B33, 2–3 lines, margin 24px 0 32px): "Ondo Partners reviews and builds climate-transition plans for regional banks — the financed-emissions ledger, the 2030 pathway and the pages the board will be asked about." → **button** "Commission a review" (solid #3E4A56, text white Karla 0.9375rem 700 .04em, `min-width: 250px; height: 48px`, r0, JRI 250 × 40 rect + 8px) → /commission/. Text is never on the photographs.
- **stats-row (hero footer):** Group `on-stats` (container 1200, `margin: -40px auto 0`, position relative, z-index 2, in normal flow — a negative margin, **not** absolute), background #232B33, grid `200px 2px 1fr`: (1) label cell #2F6A94, padding 24px, white: 18px ring icon (inline SVG, 1.5px stroke, "i" dot) + "Our book, 2026" (Karla 0.875rem 700 caps .1em) + "As of 30 November" (Karla 0.75rem, 80 % white); (2) 2px #B98E3F vertical rule (inset 24px top/bottom); (3) four equal cells (padding 28px 32px, divided by 1px rgba(255,255,255,.14)): figure Newsreader **3rem/1** 400 white `tabular-nums` with `sp-count` + label Karla 0.8125rem/1.4 rgba(255,255,255,.72) (2 lines max): "41 / portfolio reviews since 2017" · "9 / years of transition work" · "118 / disclosures filed alongside banks" · "23 / regional banks advised". Panel height ≈144px (y 604→748).
- **Header (top-bar, one menu only):** `on-head`, height 84px, white, `border-bottom: 1px solid #D3D8DD` (tok(f) JRI hairline), container 1200. Left: wordmark = inline SVG mark (20 × 20: three stacked horizontal bars of decreasing length — a pathway falling — 2px #3E4A56) + "Ondo Partners" Newsreader 1.5rem/1 500 #232B33. Right: **one** Navigation block: Services · Approach · Ledger · Fees · Cases · About · Contact (Karla 0.875rem/1 500, letter-spacing .05em, #232B33, gap 28px; current item 1px #2F6A94 underline offset 8px) then the language switch: boxed segments EN | ZH | JA | FR | DE (each 30 × 22, Karla 0.6875rem 700, 1px #2F6A94 border, active filled #2F6A94 white, others #2F6A94 on white; tok(f) JRI "JP | EN" box). Not fixed; static at top. <1100px: wordmark + 44px menu toggle; nav in an overlay panel (one Navigation block with overlayMenu).
- **Vertical budget 1440×900:** header 0→84 · split 84→644 (label 214, h1 250→470, lede 494→552, button 584→632; frames 124→484, captions 496→534, pager 556→586) · stats panel 604→748 · next section head "WHO WE ARE" from 844. All six KV items above the fold.
- **1280×800:** split `62svh` = 496 tall; h1 `clamp(3rem, 4.6vw, 4.25rem)` (≈3.68rem); text padding-left 140px; frames 240 wide; stats panel 1120 wide.
- **782–1099px:** split stays 50/50 down to 960; below 960 it stacks like mobile but with frames 240 wide.
- **Mobile 390×844 (stacked, in flow):** header 64px. Text block (pale, padding 40px 20px 32px): label 0.75rem, h1 **2.75rem/1.08** (3–4 lines), lede 1rem, button full width 48px. Then the slate field (padding 28px 0 24px 20px): ghost words become **two horizontal lines in flow** ("FINANCED EMISSIONS" above the strip, "2030 · AGM" below, Newsreader 2rem, 14 % white, `white-space: nowrap; overflow: clip`), the two vertical words are `display: none` (<782px), strip frames 220 × 282 (next frame peeks 60px), captions, pager row. Then the stats panel in flow (margin 0, full width): label cell as a full-width top row (padding 16px 20px), gold rule becomes a 2px horizontal rule, the four figures in a 2 × 2 grid (figure 2.25rem). **No vertical text, no absolutely positioned labels, nothing overlaps text in the first screen at 390.** Hero ghost-layer parallax off <782px (`--sp-par: 0%`, and theme CSS resets the layer `scale: 1; animation: none` inside `@media (max-width: 781px)` with `.on-hero__field` in the selector).
- **Slider behaviour (theme file `assets/on-strip.js`, small, no library, no scroll listener):** without JS the viewport is `overflow-x: auto; scroll-snap-type: x mandatory` (frames `scroll-snap-align: start`) so all four are reachable by swipe inside their own container (no page overflow). With JS (`html.sp-js`): viewport `overflow: clip`; autoplay every 6000ms translates the track by one frame + gap, `transition: transform 1000ms cubic-bezier(.45,.05,.55,.95)`; after the 4th it returns to the 1st (clone the first two frames with `aria-hidden="true"` for a seamless loop). Dots and arrow keys jump; pause disc toggles (`aria-pressed`, label "Pause slides"/"Play slides" via `_t()`); pauses on hover/focus-within and when `document.hidden`. Under `prefers-reduced-motion`, `html.sp-no-motion` (`?sp-static`, webdriver) and in the editor: no autoplay, disc shows "play", frames at position 1. Frames get **no** sp-reveal.
- **First-screen saturation:** reference main measured ≈12 % (tok(a)); quiet row = min(30 %, reference) → **cap 12 %**, target **≤8 %** (stage-a). Saturated pixels (HSV S>35 %, V>24 %): steel label cell (200 × 144 ≈2.2 %), lang switch active segment, nav underline, label text, gold rule; photographs graded high-key and muted — walnut must stay a soft desaturated brown (S < 35 % on most of the wood), paper sheets fill ≥60 % of each frame. Slate #3E4A56 (S 28 %), ink #232B33 and pale greys do not count. Verify with `scripts/check-first-screen.py <shot-1440> --max 12`.

---

## 4. Home blocks (order fixed)

| # | Block (pattern slug) | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 0 | header | one-row top bar, one menu | §3 | — | — |
| H1 | front-hero | the KV: the printed plan | split-photo-right / beside-photo / stats-row (§3) | img-01, img-02, img-03, img-04 | label + h1 (7 words) + lede (30 words) + 4 captions + 4 stats |
| H2 | front-intro | who we are | #FFFFFF, padding 96px 0 88px (tok(c) E-Konzal 100/90), container 1000. **JRI section word** centred: "WHO WE ARE" Newsreader 2.5rem/1.5 **200**, caps, .05em, #232B33 + sub-label "The partnership" Karla 0.875rem #232B33 margin-top 6px. Then two columns 6/6 gap 40: left paragraph 1 (§4.1) Karla 1.0625rem/1.8; right paragraph 2 + text link "About the partnership →" (Karla 0.9375rem 700 #2F6A94) → /about/ | — | ≈130 words |
| H3 | front-services | T2 — two services | band #F2F4F6, padding 96px 0 88px; section word "SERVICES" + sub-label "What we are commissioned to do" + one centred line (Karla 0.9375rem): "Two pieces of work, usually in this order." Then 2 pipe-linked cards (§1 T2): card 1 img-05 "Transition plan review" — "We read your draft plan as a shareholder would: every target, every sector page, every number that will be asked about." — "From €14,500 per plan" · card 2 img-06 "Financed-emissions ledger" — "We build the ledger the plan rests on, loan book by loan book, and leave you a method your team can rerun each year." — "From €21,000 in the first year". Under the cards, centred outline button "All six services" (240 × 56, 1px #3E4A56, r0, tok(d) E-Konzal) → /services/ | img-05, img-06 | ≈95 words |
| H4 | front-ledger | T3 — the ledger of financed-emissions figures (page_structure metrics-ledger) | #FFFFFF, padding 100px 0 90px, container 1200, grid `4fr 8fr` gap 64. Left: label "Example ledger · Kellbrook Cooperative Bank, 2025 book (€4.8bn)" → outlined **LEDGER** (7.5rem) → paragraph 3 (§4.1, 50 words, Karla 0.9375rem/1.8) → photo img-07 (4:5, width 100 % of the left column, r0, margin-top 32px) with caption Karla 0.75rem #5B6672 "A Kellbrook branch, Marrowdale high street." Right: 5 ruled rows + total (§8 figures): `Commercial real estate · [Scope 1–2 financed] · 118,400 tCO₂e · 31 % of book` / `Agriculture · [Scope 1–2 financed] · 152,300 · 14 %` / `SME manufacturing · [Scope 1–2 financed] · 88,700 · 11 %` / `Residential mortgages · [Scope 1–2 financed] · 64,900 · 27 %` / `Energy & utilities · [Scope 3] · 41,200 · 6 %` / gold 2px rule / `Total financed emissions · 465,500 tCO₂e · 2030 interim target −34 % intensity vs 2025`. Under the rows: text link "How the ledger is built →" → /ledger/#method | img-07 | ≈90 words + figures |
| H5 | front-band | the AGM preparation day — **parallax band** | full-bleed Group `on-band sp-parallax` (`--sp-par: 10%`, mobile 6%), height 520px at 1440 (2.77:1), direct `figure>img` img-08 (`object-fit: cover; object-position: 50% 55%`), scrim = pseudo-element on the Group, outside the moving layer: `linear-gradient(90deg, rgba(35,43,51,.62) 0, rgba(35,43,51,.18) 60%, transparent)`. Foreground Group (z-index 1, container 1200, left 6 columns, vertically centred): label "The week before the AGM" (Karla 0.8125rem 700 caps .14em white 80 %), line Newsreader 2.75rem/1.2 400 white "The plan is printed. The questions are not." , paragraph Karla 1rem/1.8 white 88 % (≈35 words): "In the last week we sit with the bank's secretary and board, read the plan aloud page by page, and write down every question a shareholder could ask — with the page that answers it." | img-08 | ≈45 words |
| H6 | front-weeks | how a review runs — **sticky-media** (archetype) | #FFFFFF, padding 100px 0 90px, container 1200, grid `5fr 7fr` gap 64. Left: img-09 (4:5, r0) `position: sticky; top: 32px` at ≥960px, caption under it (Karla 0.75rem #5B6672 "Week 4: sector pages on the table."). Right: section word left-aligned "SIX WEEKS" (Newsreader 2.5rem 200 caps) + sub-label "How a transition plan review runs", then **five ruled rows** (1px #D3D8DD, padding 28px 0, grid `120px 1fr`): week label Newsreader 1.5rem 400 #2F6A94 ("Week 1", "Weeks 2–3", "Week 4", "Week 5", "Week 6") + title Karla 1rem 700 + 2-line text Karla 0.9375rem/1.8 (§8 process). Under the rows: paragraph 4 (§4.1) + text link "Read the approach →" → /approach/ | img-09 | ≈150 words |
| H7 | front-notes | T3 again — dated notes + subscribe | band #F2F4F6, padding 100px 0 90px, container 1200, grid `4fr 8fr`. Left: label "From the desk" → outlined **NOTES** (7.5rem). Right: 4 dated rows (73px, 1px #3E4A56 rule, chip = category): 2026.11.24 [Method] "Why we restate a 2030 target before the AGM, not after" · 2026.11.03 [Sectors] "Farmland in the ledger: three ways banks undercount" · 2026.10.13 [Disclosure] "What a second read catches in a transition plan" · 2026.09.22 [Notes] "Real estate pathways for small-town lenders". Then centred outline button "All notes" (240 × 56) → /journal/. **Subscribe row** (margin-top 56px, 1px #D3D8DD top rule, padding-top 40px, grid `5fr 7fr`): left Newsreader 1.5rem "The Pathway Note" + Karla 0.9375rem "One letter a month, first Tuesday, 07:30. Sector pathways, filing dates and what boards are asking."; right **newsletter form slot** (§12). No reveal on the subscribe row | — | ≈70 words |
| H8 | front-commission | the single way to commission a review | #FFFFFF, padding 100px 0 100px, container 1000, grid `7fr 5fr` gap 56. Left: E-Konzal-style **inset ink panel** #232B33 (padding 56px 56px) with a 2px #B98E3F vertical rule between a column with Newsreader 3rem/1.1 400 white "Commission a review." and a column with paragraph 5 (§4.1, white 88 %) + 3 dark ledger lines (1px rgba(255,255,255,.16); label left, value right nowrap): "First call · 40 minutes, no charge" / "Reply · within 2 working days" / "Plan review · €14,500, six weeks" + **the CTA** solid white button "Commission a review" (white bg, #232B33 text, 250 × 48 r0) → /commission/. Right: img-10 (4:5, r0) | img-10 | ≈75 words |
| F | footer | address, hours, links | #232B33, padding 64px 0 32px, container 1200, 4 columns Karla 0.875rem/1.8 rgba(255,255,255,.8): wordmark (white) + address; hours; links (Services, Approach, Ledger, Fees, Cases, About, People, Journal, Newsletter, Commission a review, Contact); emails + phone. Bottom line 0.75rem "© Ondo Partners · Halvern". Footer links to the Newsletter page (no second form slot). | — | — |

**Photo positions on home: 10** (img-01 … img-10; ≥8 ✔), all distinct.
**Home words (en):** H1 ≈55 + H2 ≈130 + H3 ≈95 + H4 ≈90 + H5 ≈45 + H6 ≈150 + H7 ≈70 + H8 ≈75 ≈ 710 (≥250 ✔; H2 ×2, H4, H6, H8 = ≥3 narrative paragraphs ✔).

### 4.1 Narrative paragraphs (draft; rewrite freely, keep the facts)
1. (H2) "Ondo Partners works for one kind of client: regional and cooperative banks that have to publish a climate-transition plan and stand behind it at their annual general meeting. We have done this since 2017 from a third-floor office on Weir Street in Halvern. Seven of us read loan books, build financed-emissions ledgers and test pathways sector by sector."
2. (H2) "A transition plan is a printed promise. It names a 2030 target, shows the path to it and puts numbers next to every sector the bank lends to. Our job is to make sure each of those numbers can be traced to a loan, each target to a method, and each page to an answer the board can give out loud."
3. (H4) "This is the shape of the ledger we build: every lending book, its financed emissions and its share of the balance sheet, added up to one figure the plan has to reduce. The example is a composite of a cooperative bank we reviewed in 2026, published with its permission."
4. (H6) "A review takes six weeks and ends on paper: a marked-up plan, a ledger your team can rerun, and a list of the questions shareholders are likely to ask, each with the page that answers it. We do not write the plan for you, and we do not sign it."
5. (H8) "Write to us with the bank's name, the size of the loan book and the date of your next AGM. Hélène replies within two working days and books a forty-minute call with a partner. Most reviews start within a month and finish before the board signs the annual report."

### 4.2 Comparison with recent homes (structure must not repeat)
| Theme | Home order |
|---|---|
| Tenji Studio | hero · brief · work · studio · materials · install · people · fees · journal · band |
| Yobikomi Partners | hero · numbers · work · why · cycle · notes · request |
| Ajiwai Pictures | hero · brief · print · day · notes · rates · book · colophon · band |
| Rinsho Society | hero · notices · brief · congress · digest · calendar · stories · routine · join |
| **Ondo Partners** | **split hero (pale text + slate field with ghost words and a sliding strip of printed-plan frames) with a lapping ink stats panel · centred hairline "WHO WE ARE" intro · two pipe-linked service cards on a pale band · outlined LEDGER word + ruled financed-emissions rows with a gold total rule · full-bleed parallax AGM band · sticky photo + "six weeks" ruled rows · outlined NOTES word + dated chip rows + subscribe · inset ink commission panel with gold vertical rule** |

Why not alike: none of the four opens on a split with a sliding strip of framed documents over ghost words; Yobikomi's "numbers" is a separate section, ours is a panel lapping the hero foot; nobody uses an outlined giant word as a section anchor or a ledger whose rows end in a gold-ruled total; the process is ruled week rows beside a pinned photo (not a cycle diagram, not a calendar, not a day routine); the single CTA lives in an inset ink panel with a vertical gold rule, not a band or a request block. No FAQ, no team grid, no pricing table on home.

---

## 5. Inner pages (10 pages + Journal list + post; main menu 7, footer the rest)

| Page | Slug | Key content | Techniques | Images (no repeat within the page) | Form |
|---|---|---|---|---|---|
| Services | services | six services (§8 price list) as pipe cards 2 × 3, each: who it is for, what you receive, duration, price; "usual order" note (review → ledger → refresh) | T1 head; T2 six cards | head img-05; cards img-06, img-02, img-03, img-09, img-04, img-10 | — |
| Approach | approach | what a credible plan contains (target, baseline, sector pathways, financed-emissions ledger, governance, disclosure); the six-week review (WEEKS rows); what we do not do (write the plan, sign it, sell offsets, audit) | T1 head; T2 two cards; T3 WEEKS rows | head img-01; img-09, img-13; cards img-11, img-15 | — |
| Ledger | ledger | `#sample` the full Kellbrook example ledger (5 sectors + total + 2030 target), `#method` five METHOD rows (data request, loan mapping, emission factors, attribution, data-quality score 1–5), sector notes for real estate, agriculture, mortgages | T1 head; T3 LEDGER + METHOD | head img-02; img-11, img-12, img-13 | — |
| Fees | fees | **price table** (§8, 6 rows) as FEES ledger rows: service · unit · price; "Typical first engagement" total €35,500 under a gold 2px rule; included / not included; payment terms (50 % at start, 50 % at sign-off; refresh billed yearly); no success fees, no commissions from data vendors | T1 head; T3 price rows | head img-06; img-10 | — |
| Cases | cases | three cases (§8): situation, what we changed, what the bank published, each ending with a 3-row OUTCOME ledger | T1 head; T2 three cards → anchors; T3 OUTCOME | head img-04; img-07, img-11, img-12 | — |
| About | about | founded 2017 by Maren Ekdahl and Kwame Asante; why regional banks only; how we are paid; independence rules; FIRM rows (founded 2017 · 7 people · 23 banks · 41 reviews · 118 disclosures); **parallax band** img-08 | T1 head; T2 two cards; T3 FIRM rows; parallax band | head img-14; img-08, cards img-07, img-16 | — |
| People | people | 7 people (§8) as PEOPLE roster rows (name, role chip, desk, sectors, since), plus one group photo and a two-paragraph note on how the desk works ("a day at the desk", §8) | T1 head; T3 roster | head img-10; img-14, img-09 | — |
| Commission a review | commission | the booking/enquiry page: SEND rows (bank name, loan book size, AGM date, current draft or none, contact person), what happens next (§8 commission process), first call free | T1 head; T3 SEND rows | head img-16; img-01 | contact slot + mailto fallback (review@) |
| Contact | contact | VISIT rows: address, hours, phone, emails, how to find us (Halvern Central station, 6 minutes on foot), press/other enquiries | T1 head; T3 VISIT rows | head img-07; body img-14 | contact slot + mailto fallback (desk@) |
| Newsletter | newsletter | "The Pathway Note": what each letter contains (one sector pathway, filing calendar, a question boards are asking), cadence, sample contents list, privacy line | T1 head | head img-15 | newsletter slot |
| Journal | journal | posts list (role `posts`, empty content) — pipe cards 3-up; archive/category/tag templates use NOTES rows | T1 head (template), T2 / T3 | — | — |
| Post | restating-a-2030-target | "Why we restate a 2030 target before the AGM, not after" — category Method; tags 2030-targets, agm | T1 small head | img-13 | — |

theme-meta `pages`: home, about, news (→ journal), article (→ post), category (Method), tag (agm), newsletter (→ newsletter page), contact (→ contact page). ≥9 reachable pages ✔. Extra short posts: 2026-11-03 Sectors "Farmland in the ledger: three ways banks undercount"; 2026-10-13 Disclosure "What a second read catches in a transition plan"; 2026-09-22 Notes "Real estate pathways for small-town lenders".
Contact head image is **img-07** (branch exterior), body img-14; Contact and About must not share their head image.

---

## 6. Palette (reference relationships kept; colour key moved from JRI blue to the row's slate)

| Role | Hex | Share | Source token |
|---|---|---|---|
| Ground white | #FFFFFF | ~50 % page | tok(a) JRI #FFFFFF (≈55 %), unchanged |
| Pale band / hero text half | #F2F4F6 | ~28 % page | tok(a) JRI #F5F5F5 / #F6F4F2 band; hue moved to cool grey, lightness −1 % (not cream) |
| Main slate (hero field, buttons, chips, ledger rules, outlined words) | #3E4A56 | ~29 % of first screen, ~10 % page | row hex. Stands in for JRI's saturated sky field and E-Konzal navy #004189: the row fixes slate + quiet energy; the relation "one solid colour half beside a pale half" is kept |
| Ink (stats panel, commission panel, footer, text) | #232B33 | ~11 % first screen, ~6 % page | E-Konzal navy panel role (tok(a)); JRI text #000000 softened |
| Accent steel blue (labels, links, card titles + rules, label cell, lang switch) | #2F6A94 | ≈3 % | tok(a) JRI #0072CE, saturation reduced for the quiet row (JRI blue at full strength would exceed the quiet palette next to slate); same role — links, labels, card titles, notice cell |
| Gold highlight (2px vertical rule, ledger total rule) | #B98E3F | <1 % | tok(a) E-Konzal #F9BE00 2px rule, darkened/desaturated for quiet energy |
| Secondary text | #5B6672 | text | slate mid |
| Hairlines | #D3D8DD | lines | JRI header hairline / pager grey #CCCCCC, cooled |
| Ghost words | rgba(255,255,255,.14) on #3E4A56 | decoration | tok(f) JRI translucent white keywords |

Contrast: #232B33 on #FFFFFF ≈ 14:1 ✔; #232B33 on #F2F4F6 ≈ 12.8:1 ✔; white on #3E4A56 ≈ 9.2:1 ✔; white on #2F6A94 ≈ 6.1:1 ✔; #2F6A94 on #FFFFFF ≈ 6.1:1 ✔ (links); #5B6672 on #FFFFFF ≈ 5.9:1 ✔. Gold is never a text colour.
Avoid Rinsho (#2A2431 / #C8934E) and Yobikomi cobalt. First-screen saturation: cap 12 %, target ≤8 % (§3).

---

## 7. Type (font_direction: serif)

- **Latin display / headings:** **Newsreader** (variable, wght 200–800, opsz 6–72; roman + italic). **Latin body / nav / labels / buttons:** **Karla** (variable wght 200–800; roman + italic) — the row's pair. Both self-hosted woff2 in `assets/fonts/`, declared in theme.json `settings.typography.fontFamilies` with `fontFace` (the editor iframe and the front end load the same files); listed in theme-meta `fonts[].files` with license (OFL) + `licenseFile`; family names in readme.txt.
- **CJK (Ming / serif direction):** headings **Noto Serif TC** (zh-TW subset) / **Noto Serif JP** (ja subset) as bundled subset woff2 declared in theme.json fontFace (Hokuto/Hada subset workaround — the zh subset script is broken). CJK body uses system Ming (serif) fonts only (no bundled CJK family in body stacks, no Japanese font in the zh stack). style.css uses `:lang(` → copy `shared/inc/editor-lang.php` unchanged to `inc/editor-lang.php` and `require_once` it in functions.php. `check-editor-fonts.mjs` must pass in en and zh-TW.
- **Stacks:**
  - heading en/fr/de: `"Newsreader", Georgia, "Times New Roman", serif`
  - body en/fr/de: `"Karla", system-ui, -apple-system, "Segoe UI", Arial, sans-serif`
  - `:root:lang(zh*)` heading: `"Newsreader", "Noto Serif TC", "Songti TC", "PMingLiU", serif`; body: `"Karla", "Songti TC", "PMingLiU", "MingLiU", serif` (system only)
  - `:root:lang(ja)` heading: `"Newsreader", "Noto Serif JP", "Hiragino Mincho ProN", "Yu Mincho", serif`; body: `"Karla", "Hiragino Mincho ProN", "Yu Mincho", serif` (system only)
- **Scale** (16px root; source token in brackets):
  | Use | Size / weight / line-height |
  |---|---|
  | Outlined section word (theme.json `ghost`) | 7.5rem / 500 / 1, caps, .1em, 2px stroke [tok(b) E-Konzal 120px, tracking 12px] — 390: 4rem, stroke 1.5px |
  | Hero h1 (theme.json `display`, largest text size ≥4.25rem ✔) | **4.25rem** / 400 / 1.08, −0.005em [tok(b) JRI h1 24/500 scaled up: the row requires ≥4.25rem; weight kept light like JRI] ; 1280 `clamp(3rem, 4.6vw, 4.25rem)`; 390 2.75rem |
  | Ghost keywords | 3.5–4.5rem / 300 / 1, caps [tok(f) JRI 60–70px translucent] |
  | Inner h1 (cover head) | 3.5rem / 400 / 1.1; 390 2.5rem |
  | Commission title / band line | 3rem / 400 / 1.1 ; 2.75rem / 400 / 1.2 |
  | Stats figure | 3rem / 400 / 1, tabular lining; 390 2.25rem |
  | Section word (JRI hairline) | 2.5rem / **200** / 1.5, caps, .05em [tok(b) JRI h2 32/48 weight 100, tracking 1.6px] + sub-label 0.875rem |
  | Ledger figure | 2rem / 400 / 1.2 (total 2.5rem), tabular lining |
  | Card title | 1.375rem / 400 / 1.4, centred, #2F6A94 [tok(b) JRI card h3 blue 14–18px, enlarged for the serif] |
  | Week label / h3 | 1.5rem / 400 / 1.3 |
  | Lead | 1.0625rem / 400 / 1.8 |
  | Body | 1rem / 400 / 1.8 Karla [tok(b) E-Konzal 16/28.8; JRI 14/21 raised for long reading] |
  | Small / card text | 0.9375rem / 400 / 1.8 |
  | Nav | 0.875rem / 500 / 1, .05em [tok(b) JRI nav 14/400 .7px] |
  | Button | 0.9375rem / 700 / 1, .04em; solid 250 × 48 r0 [tok(d) JRI 250 × 40]; outline 240 × 56 1px r0 [tok(d) E-Konzal 240 × 57] |
  | Label / chip | 0.8125–0.875rem / 700 caps .14em; chip 0.8125rem 400, padding 3px 12px, r12 [tok(f) E-Konzal chip] |
- zh-TW / ja: heading sizes ×0.75 (h1 3.2rem, outlined words stay Latin), body line-height 1.85, no uppercase transforms on CJK strings, letter-spacing .06em; fr/de `hyphens: auto`. Ghost words, outlined words and section words stay Latin in every language (they are decoration/headings in the markup, not translated — but stay editable in blocks).

---

## 8. Fixed facts (brand.md must match; identical in every language)

- **Name / place:** Ondo Partners — climate-transition planning consultancy for regional and cooperative banks. 3rd floor, 14 Weir Street, Halvern (fictional), 6 minutes on foot from Halvern Central station. Founded **2017** by Maren Ekdahl and Kwame Asante. **7** people. As of 30 November 2026: **41** portfolio reviews, **9** years, **118** disclosures filed alongside banks, **23** regional banks advised. No offsets sold, no commissions from data vendors, no audit or assurance work; we never sign a client's plan.
- **Hours:** Mon–Thu 08:30–17:30, Fri 08:30–15:00; closed weekends and public holidays. In AGM season (March–May) Mon–Fri 08:00–18:30. Replies within **2 working days**; first call 40 minutes, free.
- **Daily routine (brand.md "day"):** 08:30 data requests and loan-file questions answered; 09:30–12:30 ledger work at the long walnut table (printouts, not screens, for second reads); 14:00 partners' read of draft pages; 16:00 calls with bank finance teams; 17:00 the day's questions-for-the-AGM list updated.
- **Review process (Approach "WEEKS", home H6):** Week 1 — intake: the draft plan, loan-book extract and last disclosure arrive; data request sent. Weeks 2–3 — ledger check: every sector's financed emissions traced to loans and factors; gaps scored 1–5. Week 4 — pathway test: each sector target tested against a published sector route; real estate, agriculture and mortgages first. Week 5 — board draft: marked-up plan and the list of likely AGM questions with answering pages. Week 6 — sign-off pack: final notes, ledger workbook and a one-page summary for the filing.
- **Commission process (Commission page):** 01 Write with bank name, loan-book size, AGM date → 02 reply within 2 working days, 40-minute call with a partner → 03 scope letter within 5 working days → 04 data request and start (most reviews start within a month) → 05 six-week review, finished before the board signs the annual report.
- **Price list (6 rows; € per bank, excl. VAT):**
  | Service | Unit | Price |
  |---|---|---|
  | Transition plan review (six weeks) | per plan | €14,500 |
  | Financed-emissions ledger build | first year | €21,000 |
  | Ledger annual refresh | per year | €8,400 |
  | Disclosure second read | per report | €4,900 |
  | AGM readiness session (board, half day) | per session | €3,600 |
  | Sector pathway note | per sector | €2,800 |
  Typical first engagement (review + ledger build) **€35,500**. Payment 50 % at start, 50 % at sign-off; refresh billed yearly. Home H3: review "From €14,500 per plan", ledger "From €21,000 in the first year"; home H8: "Plan review · €14,500, six weeks".
- **Example ledger (Kellbrook Cooperative Bank, 2025 book, €4.8bn; home H4 and Ledger page):** Commercial real estate 118,400 tCO₂e · 31 % of book; Agriculture 152,300 · 14 %; SME manufacturing 88,700 · 11 %; Residential mortgages 64,900 · 27 %; Energy & utilities 41,200 · 6 % (Scope 3); other lending 11 % not yet measured. **Total 465,500 tCO₂e**. 2030 interim target **−34 % intensity vs 2025**. Data-quality score 3.1 of 5.
- **People (7):** Maren Ekdahl — founding partner, transition plans and boards · Kwame Asante — founding partner, financed-emissions ledgers · Lucía Ferrer — senior analyst, real estate and mortgages · Daniel Novák — senior analyst, agriculture and SME lending · Priya Raman — disclosure editor (second reads) · Jonas Weber — analyst, data and sector pathways · Hélène Marchetti — client desk, replies to every request.
- **Cases (3; fictional banks):**
  1. **Kellbrook Cooperative Bank — a first plan before the 2026 AGM** (€4.8bn book). We rebuilt the ledger from loan files, found agriculture undercounted by a third, and restated the 2030 target from −40 % absolute to −34 % intensity. Lead: Kwame Asante. Outcome: sectors measured 5 · targets restated 1 · AGM questions prepared 27.
  2. **Marrowdale Savings Bank — farmland in the ledger** (€2.1bn book, 38 % farmland). Ledger build with a farm-level data request; the plan's agriculture page rewritten. Lead: Daniel Novák. Outcome: farm loans mapped 1,240 · data-quality score 2.2 → 3.4 · pages rewritten 6.
  3. **Ostergrave Regional Bank — a real estate pathway** (€3.6bn book). Commercial real estate target tested against a sector route; interim 2030 step added. Lead: Lucía Ferrer. Outcome: buildings in scope 3,870 · interim steps added 2 · disclosure second reads 2.
- **Contact:** desk@ondo-partners.example (general; Contact fallback); review@ondo-partners.example (Commission fallback, newsletter fallback); +00 31 5550 1742.
- **Newsletter:** "The Pathway Note", monthly, first Tuesday of each month at 07:30.

---

## 9. Scroll effects & parallax

Three effects (limit 3 per page): **parallax**, **reveal-up with stagger**, **count**; plus the hero strip slider (theme JS, timer/click, not a scroll listener; §3). Copy sp-scroll unchanged; style.css sets only `.sp-reveal { --sp-dist: 24px; --sp-dur: .6s; }` and the mobile hero-layer override in §3.

| Effect | sp-* class | Block | Source (reference) | Trigger / time / easing |
|---|---|---|---|---|
| **Parallax — AGM band (mandatory, primary)** | `sp-parallax` on `on-band` Group; moving layer = direct `figure>img` img-08; scrim pseudo + text Group outside the layer | H5; About band (img-08) | E-Konzal full-bleed hero photo with vegas cross-fade (tok(g) 5000/2000ms) translated into a slow scroll drift; JRI's still covers become a moving photograph only here | CSS scroll-driven `animation-timeline: view()`, sp-scroll.js IO fallback; **`--sp-par: 10%` desktop, `6%` <782px** (kept on mobile); linear |
| Parallax — hero ghost words | `sp-parallax` on `on-hero__field`; layer `.sp-parallax__layer` = ghost-word grid (aria-hidden decoration; frames, captions, pager are outside the layer) | H1; every inner cover head | JRI ghost keywords sit still behind sliding covers (tok(f)(g)) — a 6 % drift gives the depth between word field and sheets | `--sp-par: 6%` ≥782px; `0%` + layer reset <782px; linear |
| Reveal up + stagger | `sp-stagger` on parent, `sp-reveal sp-reveal--up` on children | H3 cards (2); H4 ledger rows (6); H6 week rows (5); H7 notes rows (4); H2 two columns (2) | E-Konzal sections fade in on enter (bubble swap 200ms; tok(g)); JRI none — a quiet 24px rise so the ledger reads line by line | IntersectionObserver, 0.6s, `cubic-bezier(.22,.61,.36,1)` (sp default curve acceptable), 24px, stagger 0.12s |
| Count | `sp-count` on each stats figure and the H4 total | H1 stats (4), H4 total; About FIRM rows | stage-a stats row (enter viewport) | IO, 1.2s easeOutCubic; final string restored ("465,500") |
| Hero strip (not sp) | theme `assets/on-strip.js` | H1 | JRI carouFredSel 1000ms horizontal scroll, swipe, pause disc (tok(g)) | timer 6000ms, `transform` 1000ms `cubic-bezier(.45,.05,.55,.95)`; paused under reduced motion / `?sp-static` / editor |

- **No reveal in the hero** (H1, incl. stats panel — count only), on forms (H7 subscribe row, Commission, Contact, Newsletter), on the Fees price rows or legal text; strip frames (horizontal scroller children) never get reveal.
- `.sp-reveal` on home ≈ 2 + 2 + 6 + 5 + 4 = 19 elements in 5 of 9 blocks (≤60 % ✔). Hover transitions on links/buttons carry `transition-delay: 0s` (.16s ease).
- Verify with `check-parallax.mjs` (≥6px on desktop and mobile — the AGM band carries the mobile check; ≤1px under reduced motion; ≥3 reveals hidden before entering, none transparent at the bottom).

---

## 10. Images (16; one STYLE for all)

**Imagery: photo** (stage-a IMAGERY = photo → real high-key documentary photography; both references are photographic).

STYLE: `High-key documentary photograph, real location, soft overcast daylight from large windows, bright clean whites and pale cool greys, warm but muted walnut wood, slate-blue and charcoal accents, natural low-saturation colour, gentle shadows, fine grain, 35mm lens, shallow depth of field, quiet unposed working moment in a modern international regional bank or small consultancy office, diverse adult professionals in plain business clothes, printed documents with charts and tables but no legible text or numbers, no logos, no brands, no signage text, no watermark, no Japanese elements`

| id | Subject / composition | Ratio / px | Used on (★ = home) |
|---|---|---|---|
| img-01 | **KV frame 1:** a printed page with a single falling line chart (pathway) lying on a walnut table, a pencil and steel ruler beside, top-down slightly angled, paper fills ~65 % | 0.78, 1200×1540 | ★ H1 frame 1; Approach head; Commission |
| img-02 | **KV frame 2:** stapled printout of a ledger table (dense columns, illegible) with a pale highlighter, walnut table, soft window light | 0.78, 1200×1540 | ★ H1 frame 2; Ledger head; Services |
| img-03 | **KV frame 3:** an open ring-bound board pack with coloured paper tabs (muted), reading glasses on top, walnut table | 0.78, 1200×1540 | ★ H1 frame 3; Services |
| img-04 | **KV frame 4:** a hand turning a page of a bound plan showing a bar chart, cup of tea at the edge, walnut table | 0.78, 1200×1540 | ★ H1 frame 4; Cases head; Services |
| img-05 | Two consultants and a bank officer at a walnut table reviewing spread printed pathway pages, seen from the side, window light | 2.4:1, 1800×750 | ★ H3 card 1; Services head |
| img-06 | Analyst at a desk marking figures on a printed spreadsheet, laptop closed beside, window behind | 2.4:1, 1800×750 | ★ H3 card 2; Fees head; Services |
| img-07 | Small-town regional bank branch exterior: plain stone building with tall windows, no signage, morning street, a cyclist passing | 4:5, 1200×1500 | ★ H4; Contact head; Cases; About |
| img-08 | **AGM preparation day:** a plain meeting hall with rows of empty chairs, a long table at the front with water glasses and stacked printed packs, two staff arranging papers, daylight | 2.77:1, 2000×722 | ★ H5 parallax band; About band |
| img-09 | Hands spreading four printed sector chart pages across a walnut table, small paper tabs, seen from above | 4:5, 1200×1500 | ★ H6 sticky; Approach; Services; People |
| img-10 | A partner in conversation with a bank board member by a tall window, a printed plan in hand, both faces natural, soft light | 4:5, 1200×1500 | ★ H8; People head; Fees; Services |
| img-11 | Farmland with a farm building and a rural road, low hills, overcast — an agricultural loan book | 3:2, 1600×1067 | Ledger; Cases (Marrowdale); Approach card |
| img-12 | Regional town street of mid-rise offices and shops, overcast morning — commercial real estate | 3:2, 1600×1067 | Ledger; Cases (Ostergrave) |
| img-13 | Residential street of terraced houses with rooftops in soft light — mortgages | 3:2, 1600×1067 | Ledger; Approach; post |
| img-14 | Ondo's office: long walnut table, shelves of binders, four people working on printouts, large windows | 3:2, 1600×1067 | About head; People; Contact |
| img-15 | Hands writing notes in a notebook beside a folded printed letter and a coffee, early light (no legible text) | 3:2, 1600×1067 | Newsletter head; Approach card |
| img-16 | A small meeting room with two chairs at a round walnut table, an open notebook and two glasses of water — a first call | 3:2, 1600×1067 | Commission head; About card |

16 images (within 12–18). Home uses 10 (★). Each webp ≤300 KB, ≤2000px; 0 cut-outs; same page never repeats an image. Inspect each with Read; regenerate frames with legible text/numbers, logos, broken hands/faces, a dark/low-key grade or saturated walnut/orange cast.

---

## 11. Responsive rules

- **390px:** no vertical text anywhere in the first screen; no absolutely positioned labels over text; hero order = header → text block → slate field (ghost line, strip, ghost line, pager) → stats panel (2 × 2). Outlined words 4rem above their rows (grid becomes one column). H6: photo not sticky (<960px), above the rows at 4:3; week rows stack label over text. H8: ink panel stacks (title, 2px gold horizontal rule, text, ledger lines, button full width), photo below.
- **Price table (Fees)** at ≥782px: **full container width** (1200), 3 columns (Service | Unit | Price), price column `white-space: nowrap; text-align: right; width: 1%`, never clipped at 800 or 1280; 1px #3E4A56 row rules, gold 2px rule above "Typical first engagement". **Every table at <782px stacks**: each row a block — service (Newsreader 1.125rem), then "Unit · Price" on one line, price right-aligned nowrap.
- Stats labels and ledger figures: figures nowrap at every width; ledger row at <782px = meta + chip on line 1, figure on line 2, share on line 3.
- Header: one row ≥1100px; <1100px wordmark + toggle (overlay nav, language switch inside the overlay as the same boxed segments).
- No horizontal page overflow at 390/800/1280 (`html, body { overflow-x: clip }`, strip and field `overflow: clip`).

---

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)

- Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, its CSS and editor JS unchanged to `assets/`; `require` in functions.php. Each form is its own dynamic block via `shippress_form_slot`; **never in the first screen** of any page; **no sp-reveal** on any form or its wrapper.
- **Commission a review page** (`#commission-form`, after the SEND rows) and **Contact page** (after the VISIT rows): `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`, `$fallback` = `ob_start()`-buffered literal button markup: Commission → "Write to the review desk" → `mailto:review@ondo-partners.example?subject=<forms_contact_subject>`; Contact → "Write to the desk" → `mailto:desk@ondo-partners.example?subject=<forms_contact_subject>`. Never a link to /contact/. Recommended plugin form fields: name, bank, role (finance / risk / company secretary / board), email, phone (optional), loan-book size (select: under €1bn / €1–3bn / €3–6bn / over €6bn), next AGM date, current plan status (radio: no draft / draft / published), message, consent checkbox.
- **Newsletter page** (standalone, not an alias of the posts list) and **home H7 subscribe row**: `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'review@ondo-partners.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )` (use the theme's real `_t` helper). Without plugins: required `type=email` + submit; native mailto POST with the entered address; notice "This opens your email app so you can send the request. You are not subscribed until we reply." MailPoet (explicit id) / Mailchimp for WP first; CF7/WPForms only through an explicit newsletter form id. Footer links to the Newsletter page (no second slot).
- **Tokens** (style.css maps theme.json tokens to `--sp-form-*`):
  - Light ground (#FFFFFF / #F2F4F6): `--sp-form-surface #FFFFFF`, `--sp-form-text #232B33`, `--sp-form-border #D3D8DD` (1px; hover #5B6672), `--sp-form-accent #3E4A56`, `--sp-form-on-accent #FFFFFF`, `--sp-form-focus #2F6A94` (2px outline, 2px offset), `--sp-form-radius 0` (tok(d) r0).
  - Dark ground (#232B33, e.g. Commission page form section if placed on ink): surface #FFFFFF, text #232B33, border transparent, accent #FFFFFF, on-accent #232B33, focus #B98E3F 2px outline 2px offset; labels/notices white 88 %.
  - Error: #A3352B text + 1px border (light) / #F0A69C (dark), message Karla 0.875rem under the field; success: #232B33 on #E4E9EE with a 2px #2F6A94 left rule (light) / #CFE0EE text (dark).
  - Inputs 48px tall, Karla 1rem; labels Karla 0.8125rem/700 caps .1em above the field; textarea min 160px; select with a 10px chevron; checkbox/radio 18px, `accent-color` = accent; submit = solid button (250 × 48, r0, 0.9375rem 700). Scope CSS to plugin classes and `.sp-newsletter-fallback`; no global selectors. Test 390px and desktop, light and dark grounds, without submitting.
- **i18n (five languages, semantic keys in inc/i18n/en.php, extract with `L10N_SEMANTIC=1`):** `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email`, `forms_contact_subject`, `forms_name`, `forms_bank`, `forms_role`, `forms_phone`, `forms_book_size`, `forms_agm_date`, `forms_plan_status`, `forms_message`, `forms_consent`, `forms_error_required`, `forms_error_email`, `forms_success`, plus the slider's `strip_pause` / `strip_play` / `strip_goto`. Translate dynamic block attributes too (local rewrite, not literal). Pass `form-runtime-check.php` in five languages and `repo-gates.sh forms`.

---

## 13. Home acceptance checklist

1. One-row top bar 84px: wordmark (pathway mark + Newsreader), one Navigation (7 items), boxed 5-language switch, 1px hairline under; exactly one menu.
2. Split hero: left pale #F2F4F6 half with label, h1 "A transition plan that survives the AGM." 4.25rem Newsreader 400, lede, solid slate 250 × 48 button; right solid slate #3E4A56 field — hard vertical seam, text never on a photo.
3. Ghost caps words (FINANCED EMISSIONS, SCOPE 3, 2030, PATHWAY, DISCLOSURE · AGM, INTENSITY) visible at 14 % white behind the frames on desktop; two vertical words only ≥782px.
4. Strip of framed printed-plan photos (img-01…04, 0.78, 4px white mat): two visible + right-edge peek, captions, 4 dots + 30px pause disc; slides every 6s in 1000ms; paused and on frame 1 under `?sp-static` / reduced motion.
5. Ink stats panel lapping 40px over the split foot: steel label cell, 2px gold vertical rule, 41 / 9 / 118 / 23 counting.
6. Centred hairline "WHO WE ARE" section word (Newsreader 200) + sub-label + two narrative columns.
7. Two white pipe-linked service cards on the pale band: 2.4:1 photo, centred steel title, 1px steel rule, nowrap price, pipe link row; outline "All six services" button.
8. Outlined LEDGER (7.5rem, 2px slate stroke) + six ruled rows with slate chips and tabular figures, gold 2px rule above "Total 465,500 tCO₂e"; img-07 under the word.
9. Full-bleed AGM band img-08 with parallax (10 % / 6 % mobile), text outside the moving layer.
10. Sticky img-09 beside five "SIX WEEKS" ruled rows (Week 1 … Week 6).
11. Outlined NOTES + four dated chip rows + outline "All notes" button + subscribe row with a working newsletter slot (no reveal).
12. Inset ink commission panel with 2px gold vertical rule, three ledger lines, the only white solid CTA, img-10.
13. 10 distinct photos on home, no repeats, no cut-outs; first-screen saturation ≤12 % (target ≤8 %).
14. auto-gates pass at 390/800/1280; check-parallax passes desktop + mobile; reduced motion and no-JS show everything (strip scrollable without JS); 390 first screen has no vertical or absolutely positioned labels.
15. All numbers equal §8 (2017, 7 people, 41 / 9 / 118 / 23, ledger figures, fees €14,500 / €21,000, 2 working days, 40 minutes).

---

## 14. Similarity table (target ≈80 %; values from `reference-tokens.md`)

| Dimension | Reference (token) | This theme |
|---|---|---|
| Ground | JRI #FFFFFF ≈55 %, pale band #F6F4F2 / hero #F5F5F5 ≈30 % (a) | #FFFFFF ≈50 %, #F2F4F6 ≈28 % |
| Coloured half of hero | saturated sky field with covers ≈12 % saturated (a)(e) | solid slate #3E4A56 field (row hex, quiet), saturated share ≤12 % |
| Link / label / button blue | #0072CE ≈4 % (a) | steel #2F6A94 ≈3 % (labels, links, card titles, label cell); buttons slate |
| Dark panel | E-Konzal navy #004189 inset band, footer (a) | ink #232B33 stats panel, commission panel, footer |
| Accent | E-Konzal gold #F9BE00 2px vertical rule (a)(f) | gold #B98E3F 2px vertical rule + ledger total rule |
| Text | #000000 / #333333 (a) | #232B33 |
| Hero split | 50/50, 500px tall under 106px header (c) | 50/50, 560px tall under 84px header |
| Hero title | 24px / 500, tracking 2px (b) | 4.25rem / 400 Newsreader (row minimum ≥4.25rem) |
| Hero button | solid blue 250 × 40 r0 (d) | solid slate 250 × 48 r0 |
| Covers | portrait ≈0.78, flush, r0 (e) | portrait 0.78, 4px white mat, r0 |
| Ghost words | translucent white 60–70px, vertical + horizontal (f) | rgba(255,255,255,.14) 3.5–4.5rem Newsreader 300 caps, 2 vertical + horizontal |
| Pager | 10px dots, 2px ring, 30px pause disc (f) | 10px dots, 2px ring, 30px pause disc |
| Slide motion | carouFredSel 1000ms horizontal, swing, autoplay (g) | 1000ms translateX, `cubic-bezier(.45,.05,.55,.95)`, every 6s |
| Notice cell | blue label cell 160 × 41 on pale strip 1000 × 41 (f) | steel label cell 200 wide on the ink stats panel |
| Inset panel | E-Konzal navy panel inset 120px each side, laps photo foot (c)(f) | ink panel inset to 1200 (120px each side at 1440), laps 40px over split foot |
| Section words | JRI 32px / 100 caps, lh 48, tracking 1.6px + 14px sub-label (b) | Newsreader 2.5rem / 200 caps .05em, lh 1.5 + 0.875rem sub-label |
| Outlined word | Staatliches 120px, tracking 12px, 2px navy stroke, 14px blue label (b)(f) | Newsreader 500 7.5rem caps, .1em, 2px slate stroke, 0.875rem steel label |
| Dated rows | 73px rows, 1px navy rule (c) | min 73px, 1px #3E4A56 rule |
| Chips | navy pill, white 14px, 3px 12px, r12 (f) | slate pill, white 0.8125rem, 3px 12px, r12 |
| Cards | white on pale band, 490 wide, gap 20, r0, no shadow, centred blue title, 1px blue rule, pipe links (c)(d) | same: 490, gap 20, r0, no shadow, centred steel title, 1px steel rule, pipe links |
| Card photo | feature banners ≈2.8:1 (e) | 2.4:1 |
| Buttons (secondary) | E-Konzal outline 240 × 57, 1px (d) | outline 240 × 56, 1px #3E4A56, r0 |
| Radius | 0 everywhere (d) | 0 everywhere (chips r12) |
| Container | JRI 1000 content; E-Konzal 1200 (c) | 1000 (intro, services, commission); 1200 (ledger, weeks, notes, stats) |
| Section padding | JRI 50/55; E-Konzal 100/90 (c) | 96/88 – 100/90 |
| Body type | JRI 14/21; E-Konzal 16/28.8 (b) | Karla 16/28.8 (1rem/1.8) |
| Nav | 14px / 400, .7px (b) | Karla 0.875rem / 500, .05em |
| Imagery | documentary photography + flat printed covers, flush, no masks (e) | high-key documentary photography of printed plan pages, people, branches; no masks, no cut-outs |
| Motion — content | none on JRI; E-Konzal fades 2000ms, drifting strip (g) | parallax 10 % / 6 %, reveal-up 24px .6s + stagger .12s, count 1.2s |
| Motion — hover | default (g) | .16s ease underline / fill |
