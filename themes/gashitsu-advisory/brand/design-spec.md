# Gashitsu Advisory — Design spec (stage 1)

Row b48-6 · type business · archetype editorial-magazine · page_structure narrative-problem-method-proof · first_screen centered-narrow-column · nav **centered** · font_direction **serif** · palette "Koke" (moss, olive family) · palette_energy **quiet** · **IMAGERY: photo** (film-grain documentary).
Reference: https://22art.jp/ (corporate site of a small publisher: framed photo window with two satellite photos, giant vertical Latin word, stepped two-line serif promise, news strip docked under the hero, boxed stepped statement, ruled service rows, ink curtain image reveal, black CTA bar). Secondary: https://tokyoatlas.jp/ (dated event cards with outline tag chips and an outline "All Events" button). Screens in `brand/ref/`, measured values in `brand/reference-tokens.md`, cited below as `tok(a)…tok(g)`.
All facts in §8 are binding for the home page, every inner page and all five languages (en, zh-TW, ja, fr, de). Photographs, copy, names and logo are our own; no reference photograph, text, logo or page layout is copied.

---

## 1. Borrowed signature techniques (all three must be obvious at a glance; do not "soften" any of them)

### T1 — Window + satellites: a framed photo window, two small framed photos overlapping its edges at different heights, a giant vertical Latin word in the gutter
- **Source:** 22art.jp first screen (`ref/22art-first.png`; tok(c)(d)(e)). A tall documentary photo 510×570 (0.89:1, r0) sits at the right; two small photos 114×100 and 175×130 float at different heights beside it, the lower one overlapping the big photo's left edge; a 170px vertical Latin word (Geist 500, caps, `writing-mode: vertical-rl`) runs down the left edge; all photos are plain rectangles with hard edges, no shadow, no rounding. The photos are about paper and hands (people reading and deciding), not product.
- **Ours (home H1; inner page heads):** the window is **centred** (row first_screen centered-narrow-column, hero_composition framed-window), and the headline goes **under** it (hero_text below-photo). Exact geometry in §3. What must survive from 22art:
  1. One large framed photograph, r0, **1px ink border** (`#0C0E0A`), no shadow, no radius, no mask.
  2. **Two** satellite photos, each r0 + 1px ink border, **different sizes** (150×128 and 204×150, ratios 1.17:1 and 1.36:1 = tok(e) 1.14 / 1.35) at **different heights**, each **overlapping the window's edge** by ~40% of its own width (one on the right edge high up, one on the left edge low down). They sit above the window (z-index 2), so the overlap is physically visible.
  3. A **vertical Latin word** "GASHITSU" in the left gutter, Source Sans 3 600, caps, `writing-mode: vertical-rl`, 8rem (128px), letter-spacing .03em (tok(b) 170px / 5.1px ls; scaled so the word spans the frame + headline height, ≈ y 96→730), colour ink. Written as a paragraph in block markup (`aria-hidden="true"`), not CSS `content:`. Shown only ≥1200px.
- **Do not weaken:** the satellites must overlap the window (not sit in a neat row beside it); the borders stay 1px ink (not grey, not 0.5 opacity); the vertical word is big (≥7rem) and solid ink, not a ghost; no rounded corners anywhere on these photos.

### T2 — Boxed stepped lines: each line of a statement in its own 1px ink outline box, the second box shifted so the corners overlap
- **Source:** 22art.jp SERVICE section (`ref/scroll-22art-1800.png`; tok(f) `head02Bdr`). Line 1 sits in a 1px black box (x 157→702, height ≈66px); line 2 in a second 1px box directly below, wider (x 157→1063), **its top border overlapping the bottom of box 1** and its left edge aligned, so the pair reads as a stepped staircase of outlined lines; serif 46px/700 on white, no fill.
- **Ours:** block `gs-boxed` = Group containing one paragraph per line, each paragraph `display: table; border: 1px solid currentColor; padding: .18em .5em .22em; margin: 0; background: transparent`; line 2 gets `margin-top: -1px; margin-left: 0` (shared border) and is the longer line; optional line 3 `margin-left: 4.5%` (stepped further). Type: Newsreader 2.875rem (46px)/1.4, weight 600, letter-spacing .01em (tok(b) h3 46.08px 700 — Newsreader 600 is the visual match). Boxes take the text width (`width: fit-content`), never full-width bars.
  - Home H2 (problem statement, ink on ground): "Most office art is bought once," / "hung once, and never looked at again."
  - Home H4 (worked case pull line, **white boxes on the ink band**: `color:#FFFFFF`): "Forty-one works came out of the basement" / "and into the rooms where people meet."
- **Do not weaken:** every line has its own box; boxes share the 1px border (stepped, not stacked with a gap); 1px solid currentColor (not dashed, not tinted, no fill, no radius); the type inside is a heavy serif ≥2.5rem on desktop.
- **Mobile (<782px):** font 1.625rem/1.45; boxes still `fit-content` but `max-width: 100%` so a long line wraps **inside** its box (the box grows taller; no horizontal overflow).

### T3 — Ink curtain unveil: framed photographs are uncovered by an ink curtain as they scroll in; ruled index rows lead to them
- **Source:** 22art.jp `.curtainImg` / `.bdrImg` (`ref/scroll-22art-curtain-before.png` → `ref/scroll-22art-curtain-after.png`; tok(g)): every framed image first shows as a solid black rectangle with a 1px border; on entering the viewport (IO, rootMargin bottom −10%) the black cover is withdrawn (scaleY 1→0, 0.8s, delay 0.2s, `cubic-bezier(.16,1,.3,1)`) while the image settles from scale 1.1 to 1 (1.2s, delay 0.3s). Paired with the ruled service rows (`ref/scroll-22art-3600.png`): 1px hairline above each row, red 8px dot + small label, serif title 34px, 12px caps EN subtitle, text column starting at 45% of the width, outline pills with an arrow.
- **Ours:** class `gs-curtain` on a Group/figure wrapper **plus** `sp-reveal sp-reveal--wipe` (sp-scroll, unchanged): the wrapper has `background: #0C0E0A; border: 1px solid #0C0E0A; overflow: clip` and its direct child is the `img`. While the child is clipped by the sp wipe (`clip-path: inset(0 0 100% 0)` → `inset(0)`), the visitor sees the **ink rectangle**; the photo is drawn down over it top-to-bottom in 1.1s `cubic-bezier(.77,0,.175,1)` (sp default; the wipe direction and easing come from sp-scroll and are not rewritten). Set `--sp-delay: .2s` on `gs-curtain` (tok(g) delay 0.2s). Theme CSS adds the 1.1→1 settle on the image, keyed on sp's own state classes so it obeys the safety rules:
  `html.sp-js:not(.sp-no-motion) .gs-curtain.sp-reveal--wipe:not(.sp-in) > img { transform: scale(1.1); }`
  `html.sp-js:not(.sp-no-motion) .gs-curtain.sp-reveal--wipe > img { transition: clip-path 1.1s cubic-bezier(.77,0,.175,1) .2s, transform 1.2s cubic-bezier(.16,1,.3,1) .3s; }`
  (inside `@media (prefers-reduced-motion: no-preference)`; the observed element is the wrapper and never gets a clip-path).
  Used on every framed photograph below the first screen: home H2 photo, H5 card photos (whole card row is the observed element, see §9), H6 photo; all inner page body photos.
  Ruled rows `gs-rows` (home H3, Services, Method, Fees summary): each row `border-top: 1px solid #0C0E0A` (last row also border-bottom), padding 56px 0, grid `columns: 38% 1fr` with a 7% gap (text column starts at ≈45% = tok(c) x 645 of 1440); left: moss 8px dot + label (Source Sans 3 0.9375rem/500) → title Newsreader 2.125rem (34px)/1.3 600 → caps EN subtitle Source Sans 3 0.75rem/500 .1em uppercase (in zh/ja/fr/de the subtitle stays English, as on 22art); right: paragraph (Source Sans 3 1rem/1.8) → one to three outline pills (height 40px, padding 0 20px, 1px ink, radius 999px, Source Sans 3 0.875rem/600, moss arrow "→" 14px after the label, hover fill #E3E7DC 150ms).
- **Do not weaken:** the curtain is **ink** (#0C0E0A), not grey or moss; the photo is framed by a 1px ink border before and after; every non-hero framed photo uses it (not one token photo); rows use hairline rules and outline pills, never cards with backgrounds.

### Continuation into inner pages (each technique on ≥4 inner pages)
| Page | T1 window + satellites | T2 boxed stepped lines | T3 curtain + ruled rows |
|---|---|---|---|
| About | ✔ head window + 1 satellite | ✔ "We hang art for the people who walk past it" (2 lines) | ✔ studio photo curtain; rows: founded / people / collections |
| Services | ✔ head window + 1 satellite | ✔ opening statement (2 lines) | ✔ four ruled service rows with pills; each row has a curtain photo |
| Method | ✔ head window + 1 satellite | ✔ each of the 4 steps opens with a one-line box (step number + name) | ✔ ruled step rows; curtain photos on steps 01 and 03 |
| Collections | ✔ head window + 1 satellite | ✔ the pull line of each of the 3 cases (white boxes on the ink band for case 1, ink boxes for 2 and 3) | ✔ case photos curtain |
| Walkthroughs | ✔ head window + 1 satellite | — | ✔ dated cards with chips (T3 curtain on card row) |
| Fees | ✔ head window + 1 satellite | ✔ "The first walkthrough is free." (1 box) + "Everything after it is priced by the work." (box 2) | ✔ price table uses the same hairline rule language (no reveal on the table) |
| People | ✔ head window + 1 satellite | — | ✔ seven people as ruled rows (portrait curtain left, role + text right) |
| Request a walkthrough | ✔ head window + 1 satellite | ✔ "Tell us about the building," / "not the budget." | — (form page: no reveal) |
| Contact, Newsletter, Journal, post | ✔ head window (no satellite on Journal list/post) | — | — |

**Inner page head (all inner pages):** same family as the hero, smaller: centred frame `width: min(66vw, 950px)`, ratio 21:9, 1px ink border, `sp-parallax` (`--sp-par: 6%`), one satellite 150×128 overlapping the frame's right edge at top 28px (hidden <600px; image per page fixed in §10: img-02 on About/Services/Method/Fees, img-03 on Collections/Walkthroughs/People/Request, img-10 on Contact/Newsletter — never the same image as that page's head or body); under the frame, h1 Newsreader 4.25rem/1.05 600 left-aligned to the frame's left edge (one line; when it wraps, line 2 indented 5%), lede Newsreader italic 1.25rem; then a **page info row** with the same anatomy as the hero info bar (1px top rule + 3px bottom rule): left "Gashitsu Advisory", moss chip with the page's section name, a one-line summary, right an outline pill to the next logical page (e.g. Services → "Method →"). No vertical word on inner pages.

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** 22art.jp opens on a white page under a 3px black header rule. A tall, soft, desaturated photograph of printed pages with a pen and a blurred keyboard fills the right third; two tiny photographs — reading glasses lying on paper, a hand holding a notebook on a lap — float at different heights next to it, the lower one overlapping its edge. A giant vertical Latin word "22ART" runs down the left edge. A huge two-line serif promise ("rather than something that sells, something people believe in"), its second line stepped in, runs over the photo's edge; under it a spaced one-line subtitle and a small caps "CORPORATE SITE OF …" caption. A one-line news strip is docked at the bottom: date, pink pill chip, headline, "2 / 4" counter, outline pill "list →". **Story:** *trust is made by people reading and deciding with their hands, not by selling* — real paper, real hands, a working desk. **Signature motion:** ink curtains lift off each framed photograph as it enters while the picture settles from 1.1 to 1; images drift in parallax (GSAP scrub, yPercent −15→15); statements fade in line by line; the news strip steps through four items (2 / 4).

**(2) Our transfer — corporate art advisory for workplace collections.** Same composition family (big framed photograph + two small framed photos at different heights overlapping it + giant vertical Latin word + stepped two-line serif promise + docked strip with chip, counter and outline pill), same image type (soft documentary colour photographs of real hands, paper and rooms), same motion ideas (photo drifting inside its frame, satellites settling, strip stepping through four items, ink curtains on everything below). Scene: **a working meeting room on an ordinary weekday morning** — a long pale table with four or five people mid-conversation, laptops closed, one **large abstract canvas** on the end wall, and through an open glass door **a quiet corridor beyond** with two smaller framed works. Satellite 1 is a **condition report and a pencil on a desk** (the adviser's paper — 22art's glasses-on-paper); satellite 2 is **a hand levelling a frame on a wall** (the hands — 22art's hand-with-notebook). Story: *a collection that lives with the people who work beside it, not in a vault.* The headline says it: "Art that lives / where people work." The strip under it lists the four collection services in turn (22art's news strip → our service strip). Per the row's hero fields the headline sits **under** the frame (not over the photo) and the window is centred.

**(3) KV checklist** (all six are built in the first screen at 1440×900 and visible without scrolling; motion obeys "no reveal in the hero")

| # | Reference element | Our version | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Tall documentary photo window, r0, hard edge | Framed film-grain photograph: meeting room with one large abstract canvas, people at the table, quiet corridor beyond; 1px ink border, r0 | centred; at 1440×900 frame 828×466 (16:9) at x 306→1134, y 97→563 | `sp-parallax`, `--sp-par: 6%` (photo drifts inside the clipped frame; 22art parallax) | img-01 |
| 2 | Two small satellite photos at different heights (glasses on paper; hand with notebook) | Sat-1: condition report + pencil on a desk, 150×128; Sat-2: hand levelling a framed work on a wall, 204×150; both r0, 1px ink border, overlapping the window | Sat-1 over the window's **right** edge, top 36px (x 1078→1228, y 133→261); Sat-2 over the **left** edge, bottom 28px (x 186→390, y 385→535) | CSS settle on load: translateY(16px)→0, opacity stays 1, .9s `cubic-bezier(.16,1,.3,1)`, delays .2s / .32s; none under reduced motion / `?sp-static` | img-02, img-03 |
| 3 | Giant vertical Latin word (170px, Geist 500) | "GASHITSU" Source Sans 3 600 caps, 8rem, vertical-rl, ink | left gutter, x 40→142, y 96→730 (≥1200px only) | none (static) | — |
| 4 | Huge serif two-line promise, line 2 stepped in | h1 "Art that lives / where people work." Newsreader 5.25rem/1.02 600, ls −.03em, line 2 indented 5% (≈41px) | under the frame, left-aligned to the frame's left edge (x 306), y 595→766 | none (immediately visible) | — |
| 5 | Spaced subtitle + small caps EN caption | Newsreader italic 1.25rem "For offices, studios and campuses that keep their art on the walls." + Source Sans 3 0.75rem/500 caps .12em "CORPORATE ART ADVISORY FOR WORKPLACE COLLECTIONS" | one row under the h1: italic line left (x 306), caps caption right-aligned to the frame's right edge (x 1134), y 782→812 | none | — |
| 6 | News strip docked under the hero (date · pink chip · headline · "2 / 4" · outline pill "list →") | Info bar: "Westerby · Est. 2011" · 1px divider · chip "Service" · one service line · "1 / 4" · outline pill "All services →" | bottom of first screen, full content width (x 32→1408), y 828→900, 1px top rule + 3px ink bottom rule | ≥782px: service line + counter step through 4 items every 5s (CSS steps, stacked in a 1-line clipped window); static on item 1 under reduced motion, `?sp-static`, no-JS-animation, and <782px | — |

Images img-01, img-02, img-03 are in the image list (§10). Nothing in the KV is dropped as "content"; the scene (meeting room + canvas + corridor + paper + hands) is the brief for img-01…03.

---

## 3. First-screen composition

**hero_composition: framed-window · hero_text: below-photo · hero_footer: info-bar · hero_fingerprint: framed-window/below-photo/info-bar**

- **framed-window:** block `gs-hero` = Group, `min-height: calc(100svh - 73px)` (73 = header 70 + 3px rule), flex column, `padding: 24px 32px 0`. Inside, a Group `gs-hero__stage` (position relative, width = frame width, margin 0 auto) holding:
  - Frame `gs-hero__frame sp-parallax` (`--sp-par: 6%`): `height: clamp(300px, calc(100svh - 434px), 520px); aspect-ratio: 16 / 9; width: auto; max-width: min(58vw, 924px)`; `border: 1px solid #0C0E0A; border-radius: 0; overflow: clip; background: #0C0E0A`; direct child `figure>img` img-01, `object-fit: cover; object-position: 50% 45%`. At 1440×900 → 828×466 (57.5% of the width, x 306→1134 ≈ 21%→79%, stage-a). The frame is never full-bleed and never carries text.
  - Satellites `gs-sat gs-sat--1` / `gs-sat--2` (figures, `position: absolute; z-index: 2; border: 1px solid #0C0E0A; border-radius: 0; background: #FBFBF8`): sat-1 img-02 150×128, `top: 36px; right: -96px`; sat-2 img-03 204×150, `bottom: 28px; left: -120px`. Outside the parallax layer (siblings of the frame).
  - Vertical word `gs-vword` (paragraph, `aria-hidden`), `position: absolute` relative to `gs-hero` (not the stage), `left: 40px; top: 23px`; ≥1200px only.
- **below-photo:** under the stage, a Group `gs-hero__text` with the **same width as the frame**, margin 0 auto, padding-top 32px: h1 (two paragraphs-in-heading via `<br>`; line 2 wrapped in `<span class="gs-indent">` = `display:inline-block; padding-left: 5%`) → row `gs-hero__sub` (flex, `justify-content: space-between; align-items: baseline; margin-top: 16px`): italic subtitle left, caps caption right. No text on the photo; no gradient on the photo.
- **info-bar:** Group `gs-infobar` pinned to the bottom of `gs-hero` (`margin-top: auto`), full content width (max 1376px, margin 0 auto), height 72px, `border-top: 1px solid #C9CEC2; border-bottom: 3px solid #0C0E0A` (22art's 1px rule above, 3px rule below the strip — tok(c)(d)), grid `auto 1px auto 1fr auto auto`, gap 24px, align centre, Source Sans 3:
  1. "Westerby · Est. 2011" 0.875rem/500 ink, tabular figures (22art date cell 13–15px).
  2. 1px × 24px vertical rule #0C0E0A (22art dotted divider rendered solid).
  3. Chip "Service": height 26px, padding 0 14px, radius 999px, `background: #BFC7B4; border: 1px solid #0C0E0A`, 0.75rem/600 ink (tok(a) pill chip #FF9595 + 1px ink → moss tint).
  4. Service line window: `height: 1.5em; overflow: clip`, inside a stack of four paragraphs (0.9375rem/1.5 400 ink): "Collection audit — every work counted, photographed and condition-checked." · "Placement plans — the right work for each room, floor by floor." · "Care and rotation — two visits a year, one rotation." · "Acquisition advice — buying for the walls you already have." (all four written in block markup).
  5. Counter window (same mechanism): "1 / 4" … "4 / 4", 0.9375rem, colour #8A9182 (22art grey counter).
  6. Outline pill "All services →" (height 40px, padding 0 20px, 1px ink, radius 999px, 0.875rem/600; moss arrow) → /services/.
  Motion: inside `@media (prefers-reduced-motion: no-preference) and (min-width: 782px)` and `html.sp-js:not(.sp-no-motion)`: both stacks `animation: gs-ticker 20s steps(1, end) infinite` with keyframes at 0/25/50/75% translating 0 / −1.5em / −3em / −4.5em. Otherwise the stacks show item 1 (other items `visibility: hidden` outside the window are clipped; <782px items 2–4 are `display: none`). No absolutely positioned overlapping text.
- **Header (nav: centered; one menu only):** template part `header`, height 70px, `background: #FBFBF8; border-bottom: 3px solid #0C0E0A` (tok(c)), not sticky. Grid `1fr auto 1fr`: left = logo mark (a 22×22 square outline with a smaller filled moss square offset into its corner — a "frame and satellite" mark, SVG) + wordmark "Gashitsu Advisory" Newsreader 1.375rem/600; **centre = the one Navigation block**: About · Services · Method · Collections · Walkthroughs · Fees · Journal, each item a 1px ink outlined rectangle (padding 4px 10px, gap 8px, Source Sans 3 0.9375rem/500, radius 0; current page: `background: #E3E7DC`) — tok(c) outlined nav rectangles; right = language switcher (0.8125rem/500, caps) + **solid ink button** "Request a walkthrough" (height 36px, padding 0 14px, background #0C0E0A, white 0.9375rem/600, radius 0 — tok(c) "last item solid black") → /request/. At <1200px the nav collapses into the menu toggle (outlined 40×40 square), the CTA stays.
- **Vertical budget 1440×900:** header 0→73 · padding 24 · frame 97→563 · gap 32 · h1 595→766 · sub 782→812 · gap 16 · info bar 828→900. All six KV items above the fold ✔.
- **1280×800:** frame height `100svh − 434px` = 366 → 651×366; h1 `clamp(3.5rem, 5.8vw, 5.25rem)` = 74px → 151px; info bar ends at 800 ✔. Vertical word: 7rem, shown (≥1200px).
- **Mobile 390×844:** header 60px (wordmark + menu toggle + CTA collapsed into the menu); hero padding 16px 20px 0; frame full width 350×262 (4:3), parallax `--sp-par: 5%`; **sat-1 only** (sat-2 hidden <600px), 96×82, placed **inside** the frame's bottom-right corner (`right: 10px; bottom: 10px`) — an image over the image, never over text; no vertical word; h1 2.5rem/1.08 (3 lines, line-2 indent removed); subtitle 1.0625rem italic, caps caption on its own line under it; info bar: two rows (row 1: "Est. 2011" + chip "Service" + counter; row 2: service item 1, wrapping), pill "All services →" moved below the bar as a text link. No vertical text, no absolutely positioned label near text, nothing overlapping. ≈ 60+16+262+24+130+56+96 = 644px ✔.
- **First-screen saturated share ≤15%** (`scripts/check-first-screen.py`; row: min(30%, reference); reference ≈2% (only the logo red); **target ≤4%**): moss #5C6754 (HSL sat ≈10%) and chip #BFC7B4 are not saturated; img-01…03 are graded soft and desaturated (one muted ochre/moss canvas is the only colour).

---

## 4. Home blocks (order fixed)

Section opener (22art, `ref/scroll-22art-1800.png`): each of H2, H3, H5 starts with a **12px solid ink bar** across the content width (x 157→1375 at 1440 → here `max-width: 1218px`), then the eyebrow pair: Latin word Source Sans 3 2.125rem (34px)/1.2 500 ink + bracketed italic Newsreader 1.4375rem (23px) — e.g. "Problem (why office art goes unseen)" (tok(b) eyebrow Geist 34px + bracketed serif 23px). Content column max 1218px, side padding 32px (20px mobile); section spacing `clamp(60px, 7vw, 120px)` (tok(c)).

| # | Block (pattern slug) | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 0 | header | centred outlined nav, one menu | §3 | — | — |
| H1 | hero | the KV | framed-window / below-photo / info-bar (§3) | img-01, img-02, img-03 | h1 7 words + subtitle 13 + caption + 4 service lines |
| H2 | problem | the problem (narrative) | opener bar + eyebrow "Problem (why office art goes unseen)" → giant serif line **"Bought once, never seen again."** Newsreader `clamp(3.5rem, 8vw, 7.2rem)`/1.15 600 left (tok(b) section word 115.2px) → caps EN line 0.9375rem/500 .08em "THE PROBLEM WITH MOST WORKPLACE COLLECTIONS" (margin 40px 0 56px) → **T2 boxed statement** (2 lines, `sp-stagger` + each box `sp-reveal sp-reveal--up`) → two narrative paragraphs side by side (each 42% wide, gap 8%, Source Sans 3 1rem/1.8, ls .02em; §4.1 p1, p2) → framed photo img-04 (storage room with wrapped canvases, 3:2, width 44%, aligned right, margin-top 72px, **T3 curtain**) with a caption under it (0.8125rem italic Newsreader "A basement store in 2023: 41 works, wrapped since the move.") | img-04 | 13 + 120 words |
| H3 | method | the method | opener + eyebrow "Method (how a collection is kept working)" → giant line "Audit. Place. Rotate." (same 7.2rem) → **T3 ruled rows ×3** (`sp-stagger` on the rows Group, each row `sp-reveal sp-reveal--up`): 01 "Every work counted" · **Collection audit** · COLLECTION AUDIT · text 38 words · pills "What the audit covers →" "Fees →"; 02 "The right room for each work" · **Placement plan** · PLACEMENT PLAN · 36 words · pills "How we plan a floor →"; 03 "Twice a year, by hand" · **Care and rotation** · CARE AND ROTATION · 40 words · pills "Care visits →" "Rotation →" → **black CTA bar** centred, width 525px (tok: 22art bar 504→1029 of 1440), height 68px, background #0C0E0A, white Source Sans 3 1rem/600 left "See how the method runs", moss **arrow disc** right (34px circle #5C6754, white "→") → /method/ | — | 15 + 114 words |
| H4 | proof (id `proof`) | proof: one worked case on the ink band | **full-bleed ink band** #0C0E0A, padding 140px 0 120px (22art black band). Inside, column 1218px: eyebrow (white) "Proof (one building, two years)" → white serif line "Halden & Weir, six floors, 212 works." Newsreader 3.5rem/1.15 600 → **wide photo** `gs-band__photo sp-parallax` (`--sp-par: 10%`; Group with `overflow: clip`, 1px solid rgba(255,255,255,.4) border, r0, aspect 16:9, width 100% of the column, direct child `figure>img` img-05 = the same law firm's meeting floor after placement) → under it a 2-column row: left (50%) **T2 boxed pull line in white** ("Forty-one works came out of the basement" / "and into the rooms where people meet."); right (42%) paragraph §4.1 p3 (white 86%) + three figures in a hairline row (rules rgba(255,255,255,.3)): "212 · works catalogued" / "41 · brought out of storage" / "2 · rotations a year" (figures Newsreader 2.5rem 500 white, labels Source Sans 3 0.8125rem caps .1em white 72%), static (no count) → white outline pill "Read the case →" → /collections/#halden-weir | img-05 | 8 + 70 words |
| H5 | walkthroughs | proof you can visit: dated open walkthroughs (Tokyo Atlas cards) | ground #FBFBF8; opener + eyebrow "Walkthroughs (see a working collection)" → serif line "Come and see one." Newsreader 3.5rem → three cards in a row (grid 3 × 1fr, gap 48px; `sp-stagger` on the row; cards `sp-reveal sp-reveal--up`): image well `aspect-ratio: 1.36/1; background: #E3E7DC` with the photo top-cropped inside it at 100% width / 74% height (Tokyo Atlas photo on a grey well, `ref/scroll-atlas-1800.png`), photo is a `gs-curtain` (wipe) → date line Source Sans 3 0.9375rem/700 "Jan 14 · 10:00–11:30" → title Source Sans 3 1rem/600 1.9 (2 lines) → "Venue: …" 1rem/600 → primary outline tag (height 28px, padding 0 10px, 1px ink, **radius 2px**, 0.8125rem/600) + secondary outline tags in a second row (1px #C9CEC2) — Tokyo Atlas chips → after the row, outline rectangle button "All walkthroughs" (height 48px, padding 0 30px, 1px ink, radius 2px) → /walkthroughs/ | img-06, img-07, img-08 | 3 × 25 words |
| H6 | day | how a placement lives (narrative, "a day with the collection") | pale moss band #E3E7DC, padding 120px 32px; 2 columns 5/12 + 6/12 (gap 1/12): left **framed tall photo** img-09 (4:5, `gs-curtain` wipe; someone pausing in a corridor in front of a mid-size abstract canvas, coffee in hand) with **one small satellite** img-10 (164×132, 1px ink border, hand-written label card being pinned beside a frame) overlapping its right edge at 60% height (T1 echo); right: eyebrow (Source Sans 3 0.9375rem/500, moss dot) "A day with the collection" → title Newsreader 2.875rem/1.2 600 "What changes is the walk to the meeting room." → §4.1 p4 → a 3-line hairline list (1px #0C0E0A rules): "08:30 — the night shift hands over in front of the same canvas" / "12:30 — someone reads the label card for the first time" / "17:00 — a rotation crate waits by the lift for Thursday" (time Newsreader 1.25rem 600, text Source Sans 3 1rem) | img-09, img-10 | 12 + 95 words |
| H7 | request (id `request`) | the single way in | ground; centred column 720px: serif line "Request a walkthrough." Newsreader 4.25rem/1.05 600 (line 2 none) → paragraph §4.1 p5 (centred, 1.0625rem/1.8) → fee hint row (hairline rules top/bottom, label left, price right `white-space: nowrap`): "First walkthrough of your building — **Free**" / "Collection audit, up to 150 works — **€3,800**" → **the one primary CTA**: full-width black bar (as H3, width 100% of the 720 column, height 76px) "Request a walkthrough" + moss arrow disc → /request/ → under it a plain link "or write to hello@gashitsu-advisory.example" | — | 60 words |
| F | footer | address, hours, links, newsletter link | `border-top: 3px solid #0C0E0A`, padding 72px 32px 40px; 4 columns Source Sans 3 0.875rem/1.8: (1) mark + wordmark + address; (2) office hours + walkthrough slots; (3) links People · Contact · Newsletter · Journal · Fees; (4) emails + phone + "The Rotation Note, monthly →" (link to /newsletter/, no form in the footer). Bottom row 0.75rem #5C6754 "© Gashitsu Advisory · Westerby". | — | — |

**Photo positions on home: 10** (img-01 … img-10; ≥8 ✔), all distinct, none repeated on the page. No form on the home page (and none in any first screen).
**Home words (en):** H1 ≈45 + H2 ≈135 + H3 ≈130 + H4 ≈80 + H5 ≈90 + H6 ≈110 + H7 ≈65 ≈ 655 (≥250 ✔; H2 ×2, H4, H6, H7 = 5 narrative paragraphs ≥3 ✔).

### 4.1 Narrative paragraphs (draft; rewrite freely, keep the facts)
1. (H2) "Most companies buy art at the moment they move in. The fit-out budget has a line for it, a consultant chooses forty pieces in a week, and then nobody owns them. Within three years half are behind filing cabinets, one is in the basement, and nobody can say who painted the large canvas in reception."
2. (H2) "Gashitsu Advisory has looked after working collections since 2011. We are seven people in Westerby, and we only take on art that has to share a building with the people who work in it — offices, studios, control rooms and campuses, never a vault."
3. (H4) "Halden & Weir asked for a valuation. We counted 212 works on six floors, found 41 in the basement and wrote a placement plan that put them in the rooms where clients and staff actually meet. Two years on, the collection is rotated every spring and autumn, and every work has a label someone has read."
4. (H6) "A placed work is part of a day: the corridor to a meeting, the wall behind a video call, the canvas the night shift sees at handover. We plan for those moments, write a short label for every work, and come back twice a year to check, clean and move what has gone invisible."
5. (H7) "Every engagement starts the same way: Hana Park walks your building with whoever looks after it, for about two hours, and we send a written note within a week. The first walkthrough is free. Grace Osei answers requests within two working days."

### 4.2 Comparison with recent homes (structure must not repeat)
| Theme | Home order |
|---|---|
| Henshu Studio | split hero on slate panel + logo row, fixed issue rail · studio note · case essay (stage left + board) · dark ruled cover shelf · case essay (stage right) · flat-plan strip · parallax press band · case essay · commission with fee lines · inset dark letter band |
| Shokan Studio | circle-masked hero + stamps · band · method · numbers · findings · proof · pricing · thirty-day · FAQ · request |
| Kikaku Office | slit-window hero · story · keeps · ninety days (dashed spine) · day · fees · journal · close |
| Honshitsu Academy | hero · strip · problem · modules · curriculum · instructors · sample · outcomes · fees · FAQ · close |
| **Gashitsu Advisory** | **centred framed window + two satellites + vertical word, headline under the frame, docked service strip · problem (giant line + boxed stepped statement + curtain photo) · method (3 ruled rows + black CTA bar) · proof on the ink band (parallax wide photo + white boxed pull line) · dated walkthrough cards with outline tags · a day with the collection (tall framed photo + satellite on moss tint) · request with black CTA bar** |

Why not alike: no recent hero is a centred framed photo with overlapping satellite photos, a vertical Latin word and a docked ticker strip (Henshu = split panel + logo row; Kikaku = slit window; Shokan = circle mask; Honshitsu = split + stats); the boxed stepped outline statement appears in none of them; the method is three hairline index rows with outline pills, not a spine (Kikaku), a strip of spreads (Henshu) or module posters (Honshitsu); proof is one case on a single ink band plus visitable dated cards — no case-essay alternation (Henshu), no numbers panel (Shokan), no FAQ, no pricing grid, no instructors, no journal or newsletter block on the home page; the only CTA is a black bar with a moss arrow disc, not a red button (Henshu) or a scarlet close (Honshitsu).

---

## 5. Inner pages (11 pages + Journal list + 1 post + category + tag)

Main menu (7, centred): About · Services · Method · Collections · Walkthroughs · Fees · Journal. Header CTA → Request a walkthrough. Footer: People · Contact · Newsletter. Every inner page: inner head (§1 continuation) + ≥2 body sections + a closing black CTA bar "Request a walkthrough →" (except Request/Contact/Newsletter).

| Page (slug) | Key content | Photos |
|---|---|---|
| About (`about`) | Head img-11. T2 "We hang art for the people / who walk past it." Story 2011→today (3 paragraphs: founded by Ana Ribeiro after ten years as a museum registrar; the first client, an engineering firm, in 2011; why "working collections"). Ruled rows: Founded 2011 · 7 people · 24 collections under care · 3,900 works catalogued. Curtain photo img-12 (the office). "What we will not do" short list: no art sold from our own stock, no gallery commissions, no storage-only contracts. | img-11, img-12 |
| Services (`services`) | Head img-05. T2 opening "Four services, / one collection at a time." Four ruled rows (Collection audit, Placement plan, Care and rotation, Acquisition advice), each: dot label, title, EN subtitle, 70–90 words, what you receive (3 bullet lines), price line (nowrap), curtain photo 3:2 at the right of the text column (img-04, img-13, img-14, img-15). | img-05, img-04, img-13, img-14, img-15 |
| Method (`method`) | Head img-13. Four steps as ruled rows, each opening with a T2 one-line box ("01 Walkthrough", "02 Collection audit", "03 Placement plan", "04 Installation and care"), duration, who does it, what you receive. Curtain photos on 01 (img-09) and 03 (img-16). Full-bleed parallax band (img-14, `--sp-par: 10%`) "Rotation day" with a 2-sentence white caption below the band (not on the photo). | img-13, img-09, img-16, img-14 |
| Collections (`collections`) | Head img-12. Three cases (§8) — case 1 on the ink band like home H4 (img-05, white T2 boxes), cases 2 and 3 on ground with ink T2 pull lines and curtain photos (img-07, img-08). Each: client type, building, works, what we did, what changed, year, lead adviser, figures row (static). | img-12, img-05, img-07, img-08 |
| Walkthroughs (`walkthroughs`) | Head img-05. Intro (what a walkthrough is, 90 minutes, groups of 8, free, booking required). The three dated cards (§8) as on home + a "Past walkthroughs" plain list of 4 dated lines (Oct–Nov 2026). Ruled "How to book" rows → /request/. | img-05, img-06, img-07, img-08 |
| Fees (`fees`) | Head img-15. T2 "The first walkthrough is free." / "Everything after it is priced by the work." Price table (7 rows, §8; full width, §11), payment terms, what is not included (framing, transport over 50 km, insurance). | img-15 |
| People (`people`) | Head img-10. Seven people as ruled rows: portrait (hands-at-work or three-quarter-from-behind photo, curtain, 4:5, 240px) left, name Newsreader 2.125rem, role caps subtitle, 40-word bio right. Portraits: img-16 (Samir Haddad) and img-17 (Tomás Lindgren); the other five rows are text-only with a moss dot (no image repeated on the page). | img-10, img-16, img-17 |
| Request a walkthrough (`request`, booking page) | Head img-09. T2 "Tell us about the building, / not the budget." What happens (3 ruled rows: we reply in 2 working days · a two-hour walk · a written note within a week). **Form slot `kind: contact`** (§12) below the rows, with mailto fallback to walkthroughs@. Office address + hours beside it. | img-09 |
| Contact (`contact`) | Head img-11. Address, map-free directions (tram 2 to Linden Wharf, 4 minutes on foot), hours, phone, two emails. **Form slot `kind: contact`** with mailto fallback to hello@. | img-11 |
| Newsletter (`newsletter`, standalone) | Head img-17. "The Rotation Note" — monthly, first Monday 08:00; what is in it (one work, one room, one rotation); 3 past issue titles (static list). **Form slot `kind: newsletter`** (§12). | img-17 |
| Journal (`journal`, role `posts`, empty content) | Archive template: inner head (frame img-18, no satellite), posts as ruled rows (date · category chip · title · excerpt · outline pill "Read →"), Tokyo Atlas chips for categories. | img-18 |
| Post (single) + category + tag | Single: frame head with the featured image, Newsreader 1.1875rem/1.8 body column 680px, one T2 box pull quote, tag chips. Demo posts (3): "Why we write a label for every work" (Notes), "What a condition report actually says" (Method), "A night shift and a canvas" (Collections); each with categories + tags. `templates/tag.html` from archive with "TAG" wording. | featured: img-18, img-14, img-06 |

---

## 6. Colour (reference relationships kept; reference hexes within ±5% lightness except the accent)

| Role | Hex | Share (page) | Source token |
|---|---|---|---|
| Ground (page, header, rows, cards) | **#FBFBF8** | ~68% | tok(a) ground #FFFFFF, −1.4% lightness, a trace of green-grey so it is not stark (not beige) |
| Ink (text, 1–3px rules, borders, outline boxes, nav boxes, curtain, ink band, CTA bars) | **#0C0E0A** | ~22% (band ≈14% of page) | tok(a) ink #000000, +4.7% lightness with a moss cast |
| **Accent moss** (dots, arrows, arrow discs, current-page cues, footer small print) | **#5C6754** | ~3% | design-plan row palette "Koke" (moss) #5C6754 replaces 22art crimson #CC0022 — **reason:** the row fixes palette Koke (moss) / olive and palette_energy quiet, and red was the main accent of the previous theme (Henshu #C9101A); role, size and share copied from the crimson (8px dots, arrows, 34px disc, chip) |
| Chip tint | #BFC7B4 | <1% | tok(a) pill chip #FF9595 + 1px ink → moss tint of #5C6754 at the same "light fill + ink outline" relationship |
| Pale panel (H6 band, nav current item, pill hover, card image wells) | **#E3E7DC** | ~7% | tok(a) cream panel #F2EACD → same lightness (≈90%), moss hue (not beige) |
| Hairline on light (secondary rules, info-bar top rule, secondary tags) | #C9CEC2 | lines | tok(c) 22art row hairline (light grey) in moss hue |
| Secondary text / counter | #8A9182 | text (large) | tok(a) 22art grey counter |
| On ink: text #FFFFFF, secondary rgba(255,255,255,.72), rules rgba(255,255,255,.3) | — | — | 22art black band white type |

Contrast: #0C0E0A on #FBFBF8 ≈ 19:1 ✔; #5C6754 on #FBFBF8 ≈ 5.9:1 ✔ (dots/arrows; never body text); white on #5C6754 ≈ 6.1:1 ✔ (arrow disc); white on #0C0E0A ≈ 19:1 ✔; #0C0E0A on #E3E7DC ≈ 16:1 ✔; #8A9182 used only ≥0.9375rem counters (3.4:1, decorative counter, also exposed in text elsewhere).
**First-screen saturated share ≤15%** (row: min(30%, reference ≈2%) → keep ≤4%). No saturated colour fills anywhere; no colour band other than the ink band and the pale moss band.

---

## 7. Type (font_direction: serif)

- **Latin display (h1–h4, giant lines, T2 boxes, figures, italic subtitles):** **Newsreader** (variable, wght 200–800, opsz 6–72, roman + italic). 22art sets every heading in a heavy serif (Noto Serif JP 600/700, tok(b)); Newsreader 600 with opsz 72 is the Latin match.
- **Latin body / UI / nav / chips / caps labels / vertical word:** **Source Sans 3** (variable, wght 200–900, roman). 22art body is a sans (Noto Sans JP 400) and its Latin display word is a geometric sans (Geist 500, tok(b)); Source Sans 3 covers both. Serif-direction rule satisfied: headings serif in every language.
- **CJK:** headings **Noto Serif TC** (zh-TW subset) / **Noto Serif JP** (ja subset) — Mincho-style serif, bundled subset woff2 declared in theme.json `fontFace` (use the Hokuto/Hada subset workaround; the zh subset script is broken). CJK body uses **system** fonts only (no bundled CJK font in body stacks; no Japanese font in the zh stack).
- **Loading:** all faces self-hosted woff2 in `assets/fonts/`, declared in theme.json `settings.typography.fontFamilies[].fontFace` (so the editor iframe and the front end load the same files); listed in theme-meta `fonts[].files` with license (OFL) + `licenseFile`; family names in readme.txt. style.css has `:lang(` rules → copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once` it. Must pass `check-editor-fonts.mjs` (en + zh-TW).
- **Stacks:**
  - display en/fr/de: `"Newsreader", "Iowan Old Style", Georgia, "Times New Roman", serif`
  - body en/fr/de: `"Source Sans 3", "Helvetica Neue", Arial, system-ui, sans-serif`
  - `:root:lang(zh*)` display: `"Newsreader", "Noto Serif TC", "Songti TC", "PMingLiU", serif`; body: `"Source Sans 3", "PingFang TC", "Microsoft JhengHei", "Noto Sans TC", sans-serif` (system only)
  - `:root:lang(ja)` display: `"Newsreader", "Noto Serif JP", "Hiragino Mincho ProN", "Yu Mincho", serif`; body: `"Source Sans 3", "Hiragino Sans", "Yu Gothic", "Noto Sans JP", sans-serif` (system only)
- **Scale** (16px root; source token in brackets):
  | Use | Size / weight / line-height / tracking |
  |---|---|
  | Giant section line (H2, H3) | `clamp(3.5rem, 8vw, 7.2rem)` / 600 / 1.15 / −.02em [tok(b) section word 115.2px/132 600] — **largest size ≥4.25rem ✔** |
  | Hero h1 (theme.json `display`) | **5.25rem** / 600 / 1.02 / −.03em, opsz 72 [tok(b) hero 90px/99 600, ls −.07em → −.03em for Latin]; 1280: `clamp(3.5rem, 5.8vw, 5.25rem)`; 390: 2.5rem/1.08 |
  | Vertical word | Source Sans 3 8rem (7rem at 1200–1439) / 600 / 1 / .03em, caps [tok(b) Geist 170px 500 ls 5.1px] |
  | Inner h1 / request line | 4.25rem / 600 / 1.05; 390: 2.25rem |
  | Section serif line (H4, H5, H6) | 3.5rem (H6 2.875rem) / 600 / 1.15 [tok(b) h3 46px 700] |
  | T2 boxed line | 2.875rem (46px) / 600 / 1.4 [tok(b) h3 46.08px 700]; 390: 1.625rem |
  | Eyebrow pair | Source Sans 3 2.125rem (34px) 500 + Newsreader italic 1.4375rem (23px) [tok(b) Geist 34px 500 + 23.04px serif] |
  | Row title | 2.125rem (34px) / 600 / 1.3 / .04em [tok(b) row titles 34px 700 ls 1.36] |
  | EN subtitle caps | Source Sans 3 0.75rem (12px) / 500 / 1.4 / .1em uppercase [tok(b) 12px ls 1.2] |
  | Body | Source Sans 3 1rem (16px) / 400 / 1.8 / .02em [tok(b) 16px lh 28.8 ls .04em → .02em for Latin] |
  | Nav | Source Sans 3 0.9375rem (15px) / 500 [tok(b) nav 15px 500] |
  | Info bar / news | 0.9375rem / 400 / 1.5 [tok(b) news 13px lh 23.4, raised for Latin legibility] |
  | Chip / tag | 0.75rem / 600 (hero chip) · 0.8125rem / 600 (cards) [tok(b) chip 12px] |
- zh-TW / ja: heading sizes ×0.75 (giant lines `clamp(2.75rem, 6vw, 5.4rem)`), body line-height 1.85, letter-spacing .04em (22art value), no uppercase transform; the vertical word "GASHITSU" and the EN subtitles stay Latin in every language (decorative, as on 22art). fr/de: `hyphens: auto`; h1 may need 4.5rem in de (`:root:lang(de) .gs-hero h1 { font-size: clamp(3.25rem, 5vw, 4.75rem) }`).

---

## 8. Fixed facts (brand.md must match; identical in every language)

- **Name / what:** Gashitsu Advisory — corporate art advisory for workplace collections (offices, studios, control rooms, campuses). Audience: office managers, workplace and facilities leads, partners of firms that already own art.
- **Place:** 3rd floor, The Ropeworks, 9 Linden Wharf, Westerby (fictional). Tram 2 to Linden Wharf, 4 minutes on foot. Phone +00 20 7946 0731. Emails: hello@gashitsu-advisory.example (general; Contact fallback) · walkthroughs@gashitsu-advisory.example (requests; Request fallback and newsletter fallback).
- **Founded 2011** by Ana Ribeiro. **7 people.** **24 collections under care**, **3,900 works catalogued**, rotations **twice a year** (spring and autumn). We sell no art from our own stock and take no gallery commission.
- **Hours:** Mon–Fri 09:00–17:30; closed weekends and public holidays. Walkthroughs Tue and Thu at 10:00 and 15:00 (≈2 hours at your building) or the dated open walkthroughs below. Requests answered within **2 working days**; written note within **one week** of a walkthrough.
- **Daily routine (brand.md "day"):** 09:00 the team meets at the long table with the week's condition reports; 10:00–15:00 two people are out on site (audits, care visits, installs); 15:30 photographs and notes are entered in each client's catalogue; 17:00 crates for the next rotation are checked and labelled.
- **Process (4 steps; H3, Method page, post):** 01 Walkthrough — about 2 hours, free (Hana Park + your facilities lead) · 02 Collection audit — 2–4 weeks (every work counted, photographed, measured, condition-checked; catalogue delivered) · 03 Placement plan — 3 weeks (floor by floor, room by room, with label texts) · 04 Installation and care — 1–3 install days per floor, then two care visits a year with one rotation.
- **Price list (7 rows; EUR, excl. VAT):**
  | Service | Unit | Price |
  |---|---|---|
  | First walkthrough of your building | first visit | Free |
  | Collection audit, up to 150 works | one-off | €3,800 |
  | Collection audit, each further 50 works | per 50 works | €900 |
  | Placement plan with label texts | per floor | €1,600 |
  | Installation day (two handlers, tools, fixings) | per day | €1,250 |
  | Care and rotation (two visits, condition report, one rotation) | per year | from €6,400 |
  | Acquisition advice | of purchase price | 8% |
  Payment: audits 50% on start, 50% on delivery of the catalogue; care plans invoiced yearly in advance. Not included: framing, transport beyond 50 km, insurance. Home H7 shows rows 1 and 2 only.
- **People (7):** Ana Ribeiro — founder and principal adviser · Daniel Mensah — head of collections (audits) · Clara Weiss — registrar (catalogue, condition, insurance records) · Tomás Lindgren — installation lead · Hana Park — curator (placement plans, walkthroughs) · Samir Haddad — conservator (care visits) · Grace Osei — client manager (requests).
- **Cases (3; home H4 shows case 1; Collections shows all):**
  1. **Halden & Weir** (`halden-weir`) — law firm, six floors, **212 works**; audit 2023 found **41 works in the basement**; placement plan put them in meeting rooms; care and rotation since 2024, rotated each spring and autumn. Lead: Daniel Mensah. Pull line: "Forty-one works came out of the basement / and into the rooms where people meet."
  2. **Northline Water operations centre** (`northline-water`) — 24-hour control room and two corridors, **58 works**; placement plan 2024 chose quiet, low-contrast works for night shifts. Lead: Hana Park. Pull line: "The night shift asked for the blue one back."
  3. **Fenmoor Engineering campus** (`fenmoor`) — three buildings, canteen and corridors, **340 works**; care and rotation since 2019. Lead: Samir Haddad. Pull line: "Seven years, fourteen rotations, no work in storage for long."
- **Open walkthroughs (3 dated cards; home H5 + Walkthroughs page):**
  1. **Jan 14, 2027 · 10:00–11:30** — "Halden & Weir: a law firm's working collection" — Venue: Halden & Weir, 4 Mill Street, Westerby — tag **Walkthrough**; secondary: Booking required · Groups of 8.
  2. **Jan 28, 2027 · 15:00–16:00** — "Night shift: art in a control room" — Venue: Northline Water operations centre, Westerby — tag **Walkthrough**; secondary: Booking required · Safety briefing.
  3. **Feb 11, 2027 · 10:00–12:00** — "Rotation day at Fenmoor" — Venue: Fenmoor Engineering campus, Building B — tag **Rotation**; secondary: Booking required · Hands-on.
  Past (Walkthroughs page only): Oct 8, 2026 Halden & Weir · Oct 22, 2026 Fenmoor · Nov 5, 2026 Northline Water · Nov 19, 2026 Fenmoor.
- **Hero service strip (4 items, fixed wording):** see §3 info-bar.
- **Newsletter:** "The Rotation Note" — monthly, first Monday at 08:00; one work, one room, one rotation.

---

## 9. Scroll effects & parallax

Three effect families (limit 3): **wipe curtain**, **parallax**, **reveal-up with stagger**. sp-scroll files copied unchanged; only CSS variables and the §1 T3 image-settle rule are added in style.css: `.sp-reveal { --sp-dist: 20px; }` (22art satellites/lines rise ≈20px), `.gs-curtain { --sp-delay: .2s; }`.

| Effect | sp-* class | Block(s) | Source (22art) | Trigger / time / easing |
|---|---|---|---|---|
| **Ink curtain (T3)** | `gs-curtain sp-reveal sp-reveal--wipe` on the figure wrapper (ink background, 1px ink border); clip acts on the child `img` | H2 photo img-04; H6 photo img-09; inner body photos (About, Services ×4, Method ×2, Collections, People) | `.curtainImg`: IO threshold 0, rootMargin 0 0 −10% 0; cover scaleY 1→0 0.8s delay 0.2s `cubic-bezier(.16,1,.3,1)`; image scale 1.1→1 1.2s delay 0.3s | sp IO (once); clip 1.1s `cubic-bezier(.77,0,.175,1)` delay .2s; image scale 1.1→1 1.2s `cubic-bezier(.16,1,.3,1)` delay .3s |
| **Curtain on card rows** | H5: the **row Group** is `sp-stagger`; each card is `sp-reveal sp-reveal--up`; the card photo wrapper is `gs-curtain sp-reveal sp-reveal--wipe` | H5, Walkthroughs page | Tokyo Atlas cards are static; 22art curtain applied | as above; stagger .12s |
| **Parallax — hero frame** | `sp-parallax` on `gs-hero__frame` (moving layer `figure>img` img-01); satellites, vertical word, h1, info bar are outside it | H1 + every inner head frame (`--sp-par: 6%`) | `.parallaxImg` GSAP scrub yPercent −15→15, start "top bottom", end "bottom top", linear | CSS scroll-driven (`animation-timeline: view()`), sp-scroll.js IO fallback; `--sp-par: 6%` desktop, 5% <782px; linear |
| **Parallax — ink band photo** | `sp-parallax` on `gs-band__photo` (moving layer `figure>img` img-05); white T2 boxes, paragraph and figures are siblings below, never in the layer | H4; Method "Rotation day" band (img-14) | same `.parallax` data-speed 15 | `--sp-par: 10%` desktop, 6% mobile; linear |
| **Reveal up + stagger** | `sp-stagger` on the parent, `sp-reveal sp-reveal--up` on children | H2 T2 boxes (2 lines); H3 three ruled rows; H5 three cards | `fadeInMojiT` line-by-line fade (opacity + scale + blur 4px→0, ≈0.8s); we drop blur and scale, keep line-by-line timing | IO once; sp default .8s `cubic-bezier(.23,1,.32,1)`; 20px; stagger .12s |

- **Hero (H1): no sp-reveal.** Hero motion = frame parallax + CSS satellite settle (translate only, opacity always 1, wrapped in `html.sp-js:not(.sp-no-motion)` + reduced-motion no-preference) + the info-bar ticker (§3). None of these hide content.
- No reveal on forms (Request, Contact, Newsletter), the price table, legal text, the info bar, footer, or the H4 figures. The black CTA bars are not revealed.
- `.sp-reveal` on home: 2 + 3 + 3 + 3 (card wipes) + 2 (H2/H6 curtains) = 13 elements in 4 blocks (H2, H3, H5, H6) ≤ 60% of 8 blocks ✔; 0 in H1 ✔. No horizontal scrollers (cards stack on mobile).
- **Parallax is kept on mobile** (5–6%). Verify with `check-parallax.mjs` (≥6px desktop and mobile, ≤1px under reduced motion; ≥3 reveals hidden before entering and settled after; nothing transparent at the bottom).
- Not adopted from 22art: Lenis smooth scroll (no libraries), ghost-word marquee (used by earlier themes), looping vertical sentence rail (sidebar prohibited), scroll-scale 0.5→1 (too large a jump; the curtain carries the image entrance).

---

## 10. Images (18; one STYLE for all)

**Imagery: photo** (stage-a IMAGERY = photo → documentary photography STYLE; 22art is photographic).

STYLE: `Soft documentary colour photograph shot on 35mm film, visible fine film grain, bright diffuse daylight, high-key and airy (never dark or moody), gently desaturated palette of moss green, warm grey, off-white walls, pale oak, linen and paper, small muted ochre or slate accents only inside artworks, honest unposed moment in a modern international workplace (offices, studios, control rooms, corridors, meeting rooms), diverse adults, hands at work, calm and considerate mood, clean composition with generous wall space, artworks shown only as abstract paintings, colour fields or simple prints without any recognisable famous artwork, no text, no letters, no numbers, no legible writing on any paper, label or screen, no logos, no brand marks, no Japanese elements.`

| id | Subject / composition | Ratio / px | Used on (★ = home) |
|---|---|---|---|
| img-01 | **KV window:** a working meeting room, weekday morning: long pale oak table, four or five people mid-conversation (seen from the side, faces soft/turned), laptops closed, one **large abstract canvas** (muted moss and ochre fields) on the end wall; an open glass door at the right reveals **a quiet corridor beyond** with two smaller framed works; subject centred, room wide | 16:9, 2000×1125 | ★ H1 frame |
| img-02 | **Satellite 1:** a printed condition-report sheet (no legible text) on a desk with a pencil, a tape measure and reading glasses, top-down, tight crop | 1.17:1, 900×770 | ★ H1 sat-1; inner-head satellite on About, Services, Method, Fees |
| img-03 | **Satellite 2:** a hand holding a small spirit level against the bottom edge of a framed work on a white wall, close-up, other hand steadying the frame | 1.36:1, 1000×735 | ★ H1 sat-2; inner-head satellite on Collections, Walkthroughs, People, Request |
| img-04 | Basement store: wrapped canvases in bubble wrap and cardboard leaning against a concrete wall, a single bulb and a daylight window well, one corner unwrapped showing an abstract colour field | 3:2, 1600×1067 | ★ H2 curtain; Services row 1 |
| img-05 | Proof: the same firm's meeting floor after placement — two glass-walled meeting rooms, each with one medium abstract canvas, a person walking past along the corridor, wide | 16:9, 2000×1125 | ★ H4 parallax band; Services head; Collections case 1; Walkthroughs head |
| img-06 | Walkthrough card 1: a small group of six adults listening to a curator in a corridor in front of a framed print, from behind | 1.36:1, 1200×882 | ★ H5 card 1; Walkthroughs card 1; post 3 featured |
| img-07 | Walkthrough card 2: a 24-hour control room at dusk, operators at desks, a calm blue-grey abstract canvas on the side wall, soft screen glow (screens show only abstract shapes) | 1.36:1, 1200×882 | ★ H5 card 2; Collections case 2; Walkthroughs |
| img-08 | Walkthrough card 3: rotation day — two art handlers in grey work clothes lifting a framed work from a padded crate in a bright canteen | 1.36:1, 1200×882 | ★ H5 card 3; Collections case 3; Walkthroughs |
| img-09 | A person pausing in a sunlit corridor in front of a mid-size abstract canvas, coffee cup in hand, seen three-quarter from behind | 4:5, 1200×1500 | ★ H6 tall curtain; Method step 01; Request head |
| img-10 | Small satellite: a hand pinning a small blank label card on the wall beside a frame | 1.24:1, 820×660 | ★ H6 satellite; People head; inner-head satellite on Contact, Newsletter |
| img-11 | Our office: a long pale table with condition reports, a laptop, a catalogue binder, crates against the wall, tall windows | 16:9, 2000×1125 | About head; Contact head |
| img-12 | The team's work room seen wider: wall of small framed proofs and swatch boards, two people measuring a frame | 3:2, 1600×1067 | About body; Collections head |
| img-13 | Audit: a registrar photographing a canvas on an easel with a camera on a tripod, grey card, measuring tape | 3:2, 1600×1067 | Services row 2; Method head |
| img-14 | Rotation: a padded crate on a trolley by a lift door, a framed work half inside, soft daylight | 16:9, 2000×1125 | Services row 3; Method "Rotation day" parallax band; post 2 featured |
| img-15 | Acquisition advice: two people looking at three small works laid on a table in a gallery back room, hands pointing | 3:2, 1600×1067 | Services row 4; Fees head |
| img-16 | Conservator's hands cleaning the edge of a frame with a soft brush, close-up | 4:5, 1200×1500 | Method step 03; People row (Samir Haddad) |
| img-17 | Installation lead on a step ladder measuring a wall with a laser level, a framed work waiting on padded blocks below | 4:5, 1200×1500 | People row (Tomás Lindgren); Newsletter head |
| img-18 | Reading room at work: a quiet open office corner, an armchair, a small framed print and a plant, morning light | 16:9, 2000×1125 | Journal head; post 1 featured |

18 images (within 12–18). Home uses 10 (★ img-01…img-10), all distinct on the page. No image repeats within any single page (checked per row above). Each webp ≤300 KB, ≤2000px; 0 cut-outs. Inspect each with Read; regenerate any frame with legible text, logos, recognisable famous art, broken hands/faces, or style drift (dark grade, saturated colour, no grain).

---

## 11. Responsive rules

- **390px first screen:** no vertical text (vertical word hidden <1200px); no absolutely positioned labels near text; only sat-1, inside the frame's corner; h1 and subtitle in normal flow under the frame; info bar in flow (2 rows). Nothing overlaps.
- **T2 boxes** wrap inside their box (`max-width: 100%`), 1.625rem. **Ruled rows** stack: label/title/subtitle, then text, then pills (wrap). **H5 cards:** 1 column <782px, 2 columns 782–1099 (3rd card full row), 3 ≥1100. **H4:** wide photo 4:3 on mobile, pull boxes then text then figures (figures as a 3-row list). **H6:** photo first (satellite hidden <600px), then text. **CTA bars** full width.
- **Header:** nav → menu toggle below 1200px; CTA stays as a smaller ink button ≥600px, inside the menu <600px.
- **Price table (Fees, Services price lines)** at ≥782px: **full container width** (max 1218px), 3 columns Service | Unit | Price; price column `white-space: nowrap; text-align: right; width: 1%`; 1px #0C0E0A top and bottom rule, 1px #C9CEC2 row rules; never clipped or overflowing at 800 and 1280. **Every table <782px stacks:** each row a block — service (Newsreader 1.125rem 600), then "Unit · Price" on one line, price right-aligned, nowrap.
- H7 fee hint rows: label left, price right nowrap at every width.
- No horizontal overflow at 390, 800, 1280 (satellites' negative offsets are inside `gs-hero__stage`, and `html, body { overflow-x: clip }` from sp-scroll; at 782–1199px reduce offsets to −48px / −60px).

---

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)

- Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, its CSS and editor JS unchanged to `assets/`; `require` it in functions.php. Read `pipeline/assets/forms/README.md`. Each form is its own dynamic block through `shippress_form_slot`; **never in any first screen** (always below the inner head and at least one section); **no sp-reveal** on a form or its wrapper; patterns stay literal block markup with only the small PHP slot island.
- **Request a walkthrough** (booking page) and **Contact**: `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`; `$fallback` = `ob_start()`-buffered literal button markup, kept with its class and href: Request → "Write to request a walkthrough" → `mailto:walkthroughs@gashitsu-advisory.example?subject=<forms_contact_subject>`; Contact → "Write to Gashitsu Advisory" → `mailto:hello@gashitsu-advisory.example?subject=<forms_contact_subject>`. Never a link back to /contact/. With CF7 or WPForms present, the plugin form renders. Recommended fields for site owners (documented in readme / Request page copy): name, organisation, email, phone (optional), building address, number of works (approx.), floors, preferred walkthrough day (Tue/Thu, 10:00/15:00), message.
- **Newsletter** (standalone page; not an alias of the posts list): `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'walkthroughs@gashitsu-advisory.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )`. Without plugins: required `type=email` field + submit, native mailto POST carrying the entered address, and the visible notice "This opens your email app to send the request. You are not subscribed until we reply." MailPoet (explicit id) / Mailchimp for WP first; CF7/WPForms only with an explicit newsletter form id. Home and footer have **no** subscribe form (footer links to /newsletter/), so there is exactly one newsletter slot.
- **Tokens** (style.css maps theme.json tokens to `--sp-form-*`):
  - Light ground (Request, Contact, Newsletter on #FBFBF8): `--sp-form-surface #FFFFFF`, `--sp-form-text #0C0E0A`, `--sp-form-border #0C0E0A` (1px — 22art outlined boxes), `--sp-form-accent #0C0E0A` (submit = black bar like the CTA, white text), `--sp-form-on-accent #FFFFFF`, `--sp-form-focus #5C6754` (2px outline, 2px offset), `--sp-form-radius 0`.
  - Dark ground (if a site owner places a form on the ink band): surface #FFFFFF, text #0C0E0A, border #FFFFFF, accent #E3E7DC with on-accent #0C0E0A, focus #E3E7DC 2px; labels and notices white 86%.
  - Error: border and message #9B2C1F (light) / #F2A493 (dark), message 0.875rem below the field with `aria-describedby`; success: #2F4A2A on #E3E7DC (light) / #CFE3C6 text (dark).
  - Inputs 52px tall (textarea 160px), Source Sans 3 1rem; label above the field Source Sans 3 0.875rem/600; checkbox/radio 20px with `accent-color: #5C6754`; submit height 56px, padding 0 28px, Source Sans 3 1rem/600, followed by the moss arrow. Scope CSS to plugin classes and `.sp-newsletter-fallback`; no global input/form selectors.
- **i18n (five languages, semantic keys in inc/i18n/en.php, extract with `L10N_SEMANTIC=1`):** `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email` (fallback label), `forms_contact_subject`, `forms_name`, `forms_organisation`, `forms_phone`, `forms_address`, `forms_works`, `forms_floors`, `forms_day`, `forms_message`, `forms_error_required`, `forms_error_email`, `forms_success`. Translate the dynamic block attributes too, not only visible pattern text (localised, not literal; each language says plainly that the mail app opens and that subscription is not yet complete). Pass `form-runtime-check.php` in five languages and `repo-gates.sh forms`; check with real CF7 at 390px and desktop on light and dark grounds without submitting.

---

## 13. Home acceptance checklist

1. Header 70px + 3px ink rule; logo left, **one** centred Navigation block of 1px outlined rectangles, solid ink "Request a walkthrough" button right; not sticky.
2. Hero: centred framed photo img-01 (meeting room + large canvas + corridor beyond), 1px ink border, r0, ≈58% width at 1440, 16:9, parallax 6% inside the frame; no text on it.
3. Two satellites (img-02 condition report, img-03 hand + level) with 1px ink borders, different sizes and heights, **overlapping** the window's right and left edges.
4. Vertical "GASHITSU" in the left gutter ≥1200px (≈8rem Source Sans 3 600 ink).
5. h1 "Art that lives / where people work." **under** the frame, Newsreader 5.25rem 600, line 2 indented; italic subtitle + caps caption row.
6. Info bar at the bottom of the first screen with "Westerby · Est. 2011", divider, chip, service line, "1 / 4", outline pill; 1px top / 3px bottom rules; ticker steps on desktop with motion, static with `?sp-static`.
7. All six KV items visible at 1440×900 and 1280×800 without scrolling.
8. H2: 12px ink opener bar, eyebrow pair, giant 7.2rem line, **boxed stepped** two-line statement (shared 1px borders), two paragraphs, ink-curtain photo img-04.
9. H3: three hairline ruled rows (moss dot, 34px title, caps subtitle, text at ≈45%, outline pills) + centred black CTA bar with moss arrow disc.
10. H4: full-bleed ink band, parallax wide photo img-05 (10%), **white boxed** pull line, three static figures, white outline pill.
11. H5: three Tokyo Atlas dated cards with grey wells, outline tags (radius 2px) and an outline "All walkthroughs" button; dates/venues equal §8.
12. H6: pale moss band, tall framed curtain photo img-09 + satellite img-10, the three-line day list.
13. H7: request block with Free / €3,800 lines (nowrap) and the full-width black bar CTA; no form on home.
14. 10 distinct photos on home; no repeats; first-screen saturated share ≤15% (target ≤4%).
15. auto-gates pass at 390/800/1280 (no overflow, no overlap in the 390 first screen, ≥8 images, ≥9 pages); check-parallax passes desktop + mobile; reduced motion and no-JS show everything; no reveal inside H1.
16. Every number equals §8 (2011, 7 people, 24 collections, 3,900 works, 212 / 41 / 2, €3,800, dates).

---

## 14. Similarity table (target ≈80%; values from `reference-tokens.md`)

| Dimension | Reference (token) | This theme |
|---|---|---|
| Ground | #FFFFFF ~70% (a) | #FBFBF8 ~68% |
| Ink / borders / band | #000000 ~22%, one black band 16% of page (a) | #0C0E0A ~22%, one ink band (H4) ≈14% |
| Accent | crimson #CC0022 ~2%: logo, dots, arrows, chip, disc (a) | moss #5C6754 ~3%: dots, arrows, arrow discs, mark (plan palette; red avoided after Henshu) |
| Pale panel | cream #F2EACD ~2% ellipse (a) | pale moss #E3E7DC ~7% (H6 band, wells, nav current) |
| Chip | #FF9595 fill + 1px ink, pill (a) | #BFC7B4 fill + 1px ink, pill |
| First-screen saturation | ≈2% (photo desaturated, logo red) (a) | ≤4% (limit 15%) |
| Header | 70px, white, 3px ink bottom rule; outlined nav rectangles 15px/500, pad 4×8, gap 8, last item solid black (c) | 70px, #FBFBF8, 3px ink rule; one centred nav of 1px outlined rectangles 15px/500, pad 4×10, gap 8; solid ink CTA |
| Hero photo | 510×570 window, r0, 1px ink border, right 35% (c)(e) | 828×466 window, r0, 1px ink border, centred 57.5% (row requires framed-window, centred column) |
| Satellites | 114×100 (1.14:1) and 175×130 (1.35:1), different heights, overlapping (c)(e) | 150×128 (1.17:1) and 204×150 (1.36:1), right-high / left-low, overlapping the window edge |
| Vertical word | Geist 500, 170px, ls 5.1px, vertical-rl, left edge (b)(f) | Source Sans 3 600, 128px, ls .03em, vertical-rl, left gutter (≥1200px) |
| Hero headline | serif 600, 90px/99, ls −.07em, 2 lines, line 2 indented 72px (b)(c) | Newsreader 600, 84px/1.02, ls −.03em, 2 lines, line 2 indented 5% (≈41px); below the photo (row rule) |
| News strip | y 693–780 (≈87px), date · divider · pill chip · text · "2 / 4" · outline pill, 1px rule above, 3px below (c)(f) | 72px info bar, same seven parts, 1px #C9CEC2 above, 3px ink below; ticker of 4 services |
| Section opener | 12px ink bar, Geist 34px word + 23px bracketed serif (b) | 12px ink bar, Source Sans 3 34px + Newsreader italic 23px bracketed |
| Section word | serif 115.2px/132 600 (b) | Newsreader `clamp(3.5rem, 8vw, 7.2rem)` (115px) /1.15 600 |
| Boxed statement | 1px ink boxes per line, shared border, serif 46px 700 (f)(b) | 1px currentColor boxes per line, shared border, Newsreader 46px 600 |
| Ruled rows | 226px pitch, 1px rule, 8px red dot + label, title 34px 700 ls 1.36, EN 12px caps, text from x 645 (c)(b)(f) | 56px padding (≈226px pitch), 1px ink rule, 8px moss dot + label, title 34px 600 ls .04em, EN 12px caps .1em, text from 45% |
| Pills | outline 999px, 40px tall, red arrow (d)(f) | outline 999px, 40px, 1px ink, moss arrow |
| CTA bar | black 525×68, white text, 34px red arrow disc (f) | ink 525×68 (H3) / full column (H7), white text, 34px moss arrow disc |
| Event cards (secondary) | image on grey well, date bold, title, venue, outline tags radius ≈2px, "All Events" outline button (scroll-atlas-1800) | image on #E3E7DC well, date 700, title, venue, outline tags radius 2px, "All walkthroughs" outline button |
| Radius | 0 everywhere, pills 999px, circles only in the diagram (d) | 0 everywhere, pills 999px, tags 2px; no circles (only the 34px arrow disc) |
| Shadows | none (d) | none |
| Body | Noto Sans JP 16px / 28.8 (1.8), ls .04em (b) | Source Sans 3 16px / 1.8, ls .02em (CJK .04em) |
| Content width / spacing | inner 1218px; sections clamp(60px, 7vw, 120px) (c) | 1218px; clamp(60px, 7vw, 120px); band padding 140/120 |
| Imagery | soft desaturated documentary photos of paper, hands, glasses (e) | film-grain soft documentary photos of rooms, paper, hands, frames |
| Motion — curtain | black cover scaleY 1→0 0.8s +0.2s, image 1.1→1 1.2s +0.3s, `cubic-bezier(.16,1,.3,1)` (g) | ink ground + sp wipe 1.1s `cubic-bezier(.77,0,.175,1)` +0.2s; image 1.1→1 1.2s `cubic-bezier(.16,1,.3,1)` +0.3s |
| Motion — parallax | GSAP scrub yPercent −15→15, linear (g) | `sp-parallax` 6% hero frame, 10% ink band, linear |
| Motion — text | line-by-line fade, blur 4px→0 (g) | `sp-reveal--up` 20px + `sp-stagger` .12s (no blur) |
| Motion — strip | 4 news items, "2 / 4" (f) | CSS step ticker, 4 items / 20s, static with reduced motion |
| Not copied | Lenis, marquee, left rail sentence, circles diagram, comic illustration | — (none used) |
