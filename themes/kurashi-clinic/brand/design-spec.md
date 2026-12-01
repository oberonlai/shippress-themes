# Kurashi Clinic — Design spec (stage 1)

Row b44-4 · type health · archetype split-screen · page_structure narrative-problem-method-proof · nav centred · font_direction **sans** (Onest / Public Sans; CJK Noto Sans TC / Noto Sans JP) · **IMAGERY: photo** (real film-grain photography).
Reference: https://www.juntendo.ac.jp/ (Juntendo University home page; screens in `brand/ref/`, measurements in `brand/reference-tokens.md`, cited below as `tok(a)…tok(g)`). No secondary site.
All numbers in §8 are binding for the home page, every inner page and all five languages (en, zh-TW, ja, fr, de). Photographs and copy are our own; no reference photograph, text, crest/logo or page layout is copied. Measurements are taken at 1440×900 unless stated.

---

## 1. Borrowed signature techniques (all three must be obvious at a glance; do not "soften" any of them)

### T1 — Solid "Information" box with dated rows + attached black vertical tab, docked at the photo's bottom-right corner
- **Source:** juntendo.ac.jp first screen (`ref/juntendo-first.jpg`, tok(a)(d)(f)). A solid deep-violet box (407×151) sits flush on the bottom edge of the hero photo at the right; header line "ⓘ Information" (small circle icon + Latin serif word), then three rows "date + title" each with a 1px white underline; a solid black 81px-wide tab is attached flush to the box's right edge, carrying a two-line vertical label and a 1px white line running down from it to the bottom. Radius 0, no shadow. It is the only saturated object on the first screen (4.9%).
- **Ours (home H1 "Today's rooms"):** a solid slate **#3A4A55** box **416×168**, radius 0, no shadow, docked flush on the **bottom edge of the hero photo with its right edge exactly on the photo/panel seam** (x 376→792 at 1440). Header line: a 16px outlined circle "i" icon (1px white) + "Today's rooms" (Onest 1rem/500, white, letter-spacing .04em) + right-aligned text link "All rooms →" (13px, white 80%). Three rows, each 15px Public Sans white: time (600, `font-variant-numeric: tabular-nums`, width 56px) + room + task, 1px rgba(255,255,255,.75) underline, row height 32px, padding 20px 28px. Rows (§8): `09:00 Kitchen bench — pouring, carrying, the kettle` / `11:00 Stair & kerb — the bus step` / `14:00 Dressing rail — buttons, zips, shoes`. Attached **ink #0B0E10 tab 72×168**, flush to the box's right edge (x 792→864, i.e. it steps onto the pale panel), label "Today" set `writing-mode: vertical-rl` (Onest 1rem/500 white, letter-spacing .2em; zh-TW/ja: the localised word for "today", set upright), and a 1px white line from under the label to the tab's bottom edge (40px long).
- **Do not weaken:** solid fill (not a translucent card, not white with a border), radius 0, docked flush on the photo's bottom edge (no gap, no floating margin), three underlined time rows, the separate darker tab attached flush with a vertical label. It must read as one slab + one tab, exactly as the reference's violet box + black tab.
- **Not a used technique:** not a white notice card, not a notice reel/ticker, not a booking strip — a solid coloured slab with an attached vertical tab.

### T2 — Frame-tile grid around an open, centred title
- **Source:** juntendo.ac.jp "Discover" band (`ref/scroll-jt-1100.jpg`, tok(c)(d)(e)(f)). Five columns of 252×252 tiles, 10px gap, 1300px wide; each tile = 1px white frame with a 230×230 square photo inset 10px, a centred white label on the photo with a .35 black scrim; the middle cells of one row are left open and carry the title word (light serif ~72px) with a small sub-label flanked by 30px hairlines; hover changes the scrim to violet .8 in 0.2s linear; a triangular "New" ribbon (62px) in the corner of one tile.
- **Ours (home H2 "Rooms"):** identical geometry. Container 1300px, `display:grid; grid-template-columns: repeat(5, 252px); gap: 10px`. **Row 1:** tile · open title cell spanning columns 2–4 · tile. **Row 2:** five tiles. = **7 room tiles** (img-02…img-08). Tile = `figure` with `border: 1px solid rgba(255,255,255,.8)`, padding 10px, transparent background; img 230×230 (1:1) `object-fit:cover`, radius 0; overlay `rgba(11,14,16,.35)` on a pseudo-element of the inner link; label centred, Onest 1.375rem/1.25 400 white (room name) + a second line 13px Public Sans white 85% (what it rehearses, e.g. "pouring · carrying · the kettle"). Hover/focus-visible: overlay → `rgba(58,74,85,.8)` (slate .8), `transition: background-color .2s linear; transition-delay: 0s`. "New" ribbon: 62px right-angled triangle in clay **#B5683F** in the top-right corner of the *Stair & kerb* tile with "New" (11px white, rotated 45°) — ties to the post "The stair room gets a bus step". Open title cell: "Rooms" (Onest 300, 4.5rem, white, centred) + sub-label "what each room is set up to rehearse" (14px white, flanked by 30px 1px white hairlines, gap 12px).
- **Do not weaken:** the 1px frame with the 10px inset photo (not a plain card grid, not a mosaic), square tiles, the open centre cells carrying the title, labels centred on the photo, the slate hover scrim.

### T3 — The hero picture continues as a blurred, dimmed ground behind the next band
- **Source:** juntendo.ac.jp, scroll 700→1100 (`ref/scroll-jt-700.jpg`, `ref/scroll-jt-1100.jpg`, `ref/juntendo-tall.jpg`, tok(g)): after the first screen the hero still is shown again, strongly blurred and dimmed/blue-washed, as the full-bleed ground of the Discover tiles and of the centred two-line statement below them; the ground scrolls slower than the tiles.
- **Ours (home H2):** the H2 band is full-bleed, min-height 960px (tok(c) discover 936), `sp-parallax` (`--sp-par: 10%`), its moving layer `.sp-parallax__layer` = a background image **`ground-kitchen.webp`**, a derivative of img-01 made at build time (ImageMagick: resize to 1600px wide, Gaussian blur σ 28, then a flat overlay `#3A4A55` at 35% multiply; ≤150 KB) — not a new generated photo, not counted in the 18. Over the layer (but not in it): a scrim `rgba(27,35,41,.35)`. Foreground: the T2 grid (padding-top 120px), then the centred statement on the blurred ground (see H2 in §4), padding-bottom 120px.
- **Do not weaken:** it must visibly be *the same kitchen-bench picture*, blurred (you can make out the bench line and the window light), not a flat colour or an unrelated blurred photo; full-bleed edge to edge; tiles sharp on top.

### T4 (support, not counted) — two-tone half rule; vertical-label photo columns
- Two-tone rule: full-bleed 2px line, left half slate #3A4A55, right half ink #0B0E10 (tok(f) violet | black) — used under the hero (top edge of the timeline foot) and above H6 and the footer.
- Vertical-label photo columns (tok(e) faculty strip): home H4 "Who we see" — 5 edge-to-edge columns with vertical captions.

### Continuation into inner pages (each technique on ≥4 inner pages)
| Page | T1 split head + docked slate box & ink tab | T2 frame tiles around open title | T3 blurred ground |
|---|---|---|---|
| Rooms | ✔ head img-01 | ✔ the 7 rooms, full grid (as home) | ✔ ground-kitchen.webp behind the grid |
| Who we see | ✔ head img-13; box rows = the 3 most common referrals | ✔ 5 tiles (one per group) around "Who we see" (row 1: tile · open×3 · tile; row 2: 3 tiles centred) | ✔ ground from img-13 |
| First visit | ✔ head img-14; box rows = 0–15 Talk / 15–35 Watch / 35–60 Try & agree | ✔ "What to bring": one row of 5 cells = tile · tile · open title · tile · tile (4 tiles) | ✔ ground from img-14 |
| Fees | ✔ head img-16; box rows = First visit €95 · Follow-up €70 · Hand €55 | — | — |
| Therapists | ✔ head img-18; box "On today" 3 names | — | ✔ ground behind the people rows |
| About | ✔ head img-17 | ✔ 5 tiles "the clinic" around "Since 2014" (as Who we see) | ✔ ground from img-17 |
| Stories | — | — | ✔ ground behind the four stories |
| Contact / Book a first visit | ✔ head img-18 / img-12 (box = hours) | — | — |
Inner heads: same geometry as the hero (photo left 55% / pale panel 45%), height `clamp(380px, 52vh, 460px)`, h1 Onest 300 3.5rem in the panel, box 416 wide with two rows (136px tall) or three rows (168px tall, as listed in the table) + ink tab 72px with the page's vertical label (e.g. "Fees", "Rooms"). Mobile: same rules as the hero (§3).

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** Juntendo's first screen is a calm aerial still/video of the city campus — tall clinic and teaching buildings among dense ordinary streets — under a white header with a centred crest and a centred nav of hairline cells; one large light serif line "Good Health for ALL" with a small sub-line sits centred on the picture; a solid violet "Information" box with three dated rows and a black vertical "Latest" tab is docked at the bottom right. Story: *health for everyone, in the middle of ordinary life* — a big medical institution shown as part of the city, calm and approachable, and a box telling you what is happening today. Signature motion: a slow autoplay video; on scroll the same picture comes back blurred and dimmed as the ground of the next band, with sharp framed tiles on top; tiles fill with violet on hover.

**(2) Our translation (neighbourhood occupational therapy clinic; same composition logic, same motion idea, same image type = calm real photography with film grain).** The clinic's version of "health in the middle of ordinary life" is *practising ordinary tasks until they are ordinary again*. The aerial city becomes **the kitchen-height practice bench**: a film-grain photograph, eye level, of a therapist steadying the base of a kettle with one hand while a client (older adult, after a hip operation) pours into a mug, window light from the left, the bench, a tap and open shelves behind. Following our planned composition (split-photo-left / on-solid-panel / timeline), the photo takes the left 55%; the big light line sits on a solid pale panel at right instead of on the picture: **"Until it is ordinary again."** The violet Information box becomes the slate **"Today's rooms"** box with three time-stamped rows and the ink **"Today"** tab, docked on the photo's bottom edge at the seam. The hero foot is a thin **day timeline** (07:30 → 17:00) under a two-tone half rule, showing the same three room sessions as slate segments. Motion: the photo drifts slowly on scroll (`sp-parallax`, our scroll-driven equivalent of the slow video), and right after the hero **the same kitchen picture returns blurred and slate-washed** behind the framed room tiles (T3 + T2), tiles going slate on hover.

**(3) KV checklist** (all visible in the first screen at 1440×900; #1, #3, #4, #5, #6 also visible at 390×844 within the first two screens, in flow)
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Calm aerial still/video of the campus in the city, ~65% of the screen | Film-grain photo: therapist steadying a kettle while the client pours at a kitchen-height bench, eye level, window light from left | hero left 55% (x 0→792), y 172→792, flush to the viewport's left edge and to the timeline | `sp-parallax` on the photo, `--sp-par: 7%` (mobile 6%) | img-01 |
| 2 | White header, centred crest + centred nav in hairline cells with Latin word + small sub-label | White header 172px: centred mark + wordmark "Kurashi Clinic", then one centred nav row of 1px-divided cells (Onest 1.125rem + 12px sub-label) | y 0→172, full width | none (static) | — |
| 3 | Large light line "Good Health for ALL" + small sub-line | h1 **"Until it is ordinary again."** Onest 300, 4.5rem/1.04, ink #0B0E10, on the solid pale panel #EEF0F1; lede + slate button + text link | hero right 45% (x 792→1440), top-left of the panel | none (no reveal in hero) | — |
| 4 | Solid violet Information box, 3 dated rows with underlines | Solid slate box "Today's rooms", 3 time rows (09:00 / 11:00 / 14:00) with 1px white underlines | docked on the photo's bottom edge, right edge on the seam (x 376→792, y 624→792) | none on load; row links underline-grow on hover .2s linear | — |
| 5 | Black vertical "Latest" tab attached to the box | Ink #0B0E10 tab 72×168, vertical "Today", 1px white line to the foot | flush right of the box (x 792→864), on the panel's bottom-left | none | — |
| 6 | (row hero_footer = timeline; reference two-tone violet\|black rule) | Two-tone 2px half rule + day timeline 07:30→17:00 with 7 ticks and 3 slate session segments matching the box rows | y 792→888, full width; container 1300 | rule `sp-reveal--wipe` is NOT used here (first screen) — static | — |
| 7 | Video continues blurred behind Discover tiles | Blurred, slate-washed copy of the hero photo behind the 7 framed room tiles | H2, starts at y 888, seen on the first scroll | `sp-parallax` layer `--sp-par: 10%`; tiles `sp-stagger` + `sp-reveal--up` | ground-kitchen.webp (from img-01) + img-02…img-08 |
Items 1–6 are in the first screen; item 7 is the hand-off seen on the first scroll and is mandatory. The photo **must** be the kettle-pouring scene at a kitchen-height bench (two people, both hands visible on the kettle/mug); a generic clinic, a desk consultation or an empty room fails the KV.

---

## 3. First-screen composition

**hero_composition: split-photo-left · hero_text: on-solid-panel · hero_footer: timeline · hero_fingerprint: split-photo-left/on-solid-panel/timeline**

- **split-photo-left (how):** block `kc-hero` = Group, full width, `display:grid; grid-template-columns: 55fr 45fr; min-height: 620px`, position relative, no gap. Left cell = Group `kc-hero__photo sp-parallax` (`overflow: clip`, `--sp-par: 7%`) containing one `figure>img` img-01 (`object-fit: cover; object-position: 38% 50%`, 2000×1333 source), radius 0, flush to the viewport's left edge, top edge touching the header, bottom edge touching the timeline. No overlay on the photo, no text on the photo. The photo is a plain rectangle; the clip/scale is done by sp-scroll on the img only.
- **on-solid-panel (how):** right cell = Group `kc-hero__panel`, background **#EEF0F1** (solid, opaque), padding `72px 72px 216px 120px` (left 120 keeps the text clear of the ink tab; bottom 216 reserves the tab's 168px + 48px). Content top-aligned: eyebrow "Occupational therapy · Westmere" (Public Sans 0.875rem/600, letter-spacing .06em, #3A4A55) + 24px; h1 "Until it is ordinary again." (Onest 300, **4.5rem**/1.04, letter-spacing −0.01em, #0B0E10, max-width 9.5em → 3 lines at 1440: "Until it is / ordinary / again."); 28px; lede (Public Sans 1.125rem/1.7, #333333, max-width 30rem): "A neighbourhood occupational therapy clinic. We rehearse the everyday — pouring, dressing, stairs, the desk — in rooms set up like home, until each task is yours again." 32px; buttons row: solid slate button "Book a first visit" (bg #3A4A55, white, Public Sans 0.9375rem/600, 276×48, radius 0 — tok(d) 276×42 +6px for touch) + text link "How a first visit runs →" (15px #3A4A55, 1px underline offset 4px). At 1280 the h1 is `clamp(3rem, 5.2vw, 4.5rem)`; it must stay on the panel, never over the photo.
- **T1 box + tab:** absolutely positioned inside `kc-hero` but **outside** the parallax layer: box `left: calc(55% - 416px); bottom: 0; width: 416px; height: 168px`; tab `left: 55%; bottom: 0; width: 72px; height: 168px` (details §1 T1). z-index 2. Desktop only (≥782px) as absolute; below 782px they go in flow (see mobile).
- **timeline (hero_footer, how):** Group `kc-hero__day`, full width, white, height 96px, directly under the hero grid. Top edge: the T4 two-tone 2px rule (left 50% #3A4A55, right 50% #0B0E10, full-bleed). Inside the 1300 container: label left "Today, hour by hour" (Onest 1rem/500 #0B0E10, width 180px); then the line area (flex 1): a 1px #B8C1C7 horizontal line at y 56; **7 ticks** (1px × 10px #3A4A55) at 07:30, 09:00, 11:00, 12:30, 14:00, 15:30, 17:00, positioned proportionally (07:30 = 0%, 17:00 = 100%), each with its time above (Public Sans 0.8125rem/500 #333333, tabular-nums, centred on the tick); **3 session segments** as 4px #3A4A55 bars on the line: 09:00–10:30 "Kitchen bench", 11:00–12:00 "Stair & kerb", 14:00–15:30 "Dressing rail", each labelled under the bar (12px #333333); 12:30–13:30 a dashed 1px segment "lunch, rooms reset" (12px #6B767E). Right: "Open Mon–Fri 07:30–17:00 · Sat 08:30–12:30" (13px #333333, width 260px, right-aligned). Static (no animation in the first screen). The timeline is a decorative-informational row, `role="img"` with an `aria-label` that reads the three sessions; it is not a table.
- **Header (nav: centred, one menu only, tok(c)):** 172px, white, bottom 1px #E1E5E8, not sticky. Row 1 (112px): left "Mon–Fri 07:30–17:00 · Sat 08:30–12:30 · +00 20 7946 0421" (13px #333333, a paragraph); **centre**: mark (a 40px slate square with a 1px white inset line forming a "doorway" — inline SVG, our own) above the wordmark "Kurashi Clinic" (Onest 1.5rem/500 #0B0E10, letter-spacing .02em) and a sub-line "Occupational therapy" (12px #3A4A55) — centred stack like the reference crest; right: language switcher (13px) + a slate text button "Book a first visit" 180×40 (#3A4A55, white, 14px/600, radius 0). Row 2 (60px): the **single** navigation block, centred, items as cells separated by 1px #D5DADE vertical rules (also at the outer edges), cell padding 0 22px; each item = Onest 1.125rem/400 #3A4A55 (Latin word) + `<br><em>` sub-label Public Sans 0.75rem normal-style #333333 (in the link label, not CSS `content`). Items: Rooms / *what each rehearses* · Who we see / *referrals* · First visit / *60 minutes* · Fees / *per session* · Therapists / *our team* · Stories / *in their words* · About / *since 2014*. Contact, Newsletter, News live in the footer and in the "Book" button path.
- **Vertical budget at 1440×900:** header 172 + hero 620 + timeline 96 = **888** ✔ (all KV items 1–6 above the fold; H2 begins at 888).
- **Mobile 390×844 (no vertical text, no absolutely positioned labels):** header 64px: wordmark centred (mark 28px + "Kurashi Clinic" 1.125rem), menu toggle right, no utility line. Hero stacks in flow: photo 390×300 (`object-position: 40% 50%`, parallax kept `--sp-par: 6%`); then the pale panel: padding 32px 20px 28px; eyebrow; h1 Onest 300 **2.75rem**/1.06 (3 lines); lede 1rem/1.7; button full width 48px; link. Then the T1 box in flow, full width: the tab becomes a horizontal ink strip 40px tall *above* the box with "Today" set horizontally (writing-mode horizontal-tb), the box below with its three rows (row height 40px, rows wrap to two lines if needed). Then the timeline foot in flow: 2px half rule, label, line with only the 07:30 and 17:00 times shown at the ends and the 3 segments as bars; the three session labels listed under the line as three short lines (12px). Nothing overlaps; check with auto-gates mobile text overlap.
- **First-screen saturated share ≤15%** (`scripts/check-first-screen.py`), target ≈5% like the reference (4.9%, tok(a)): slate #3A4A55 (HSV S 0.32) does not count as saturated; the only saturated colour is the clay ribbon, which is not in the first screen; photo graded desaturated (§10).

---

## 4. Home blocks (order fixed)

| # | Block (pattern slug) | Purpose | Layout | Photos | Copy (en) |
|---|---|---|---|---|---|
| 0 | header | identity, one menu, booking | §3, centred, 172px | — | utility line |
| H1 | hero | the kettle scene, what we do, today's rooms, the day | §3: split-photo-left 55/45, pale panel, T1 box + tab, timeline foot | img-01 | eyebrow + h1 + lede 32 words + box 3 rows + timeline |
| H2 | rooms (`id="rooms"`) | **method**: what each room rehearses | T3 blurred ground + T2 frame tiles (5 col, row 1 tile·open·tile, row 2 five tiles); under the grid, on the same ground, the centred statement: two lines Onest 300 2.25rem/1.4 white "Seven rooms, set up like the places / where the day actually happens." + one paragraph 1rem/1.8 white 90%, max-width 640px centred (≈45 words, narrative opening) + white 1px outline button "See the rooms" 230×61 with chevron (tok(d)) | img-02…img-08 (+ ground from img-01) | 7 × (room + 3-word task line) + 2 lines + 45 words |
| H3 | why-ordinary | **narrative / problem**: why practising ordinary tasks matters | White, padding 112px 0. Section word head (reference style): "Why ordinary" Onest 300 2.25rem #0B0E10 centred + sub-label "what an occupational therapist is for" 14px flanked by 30px #B8C1C7 hairlines. Below, a **centred narrow column 680px** (the row's first_screen hint "centered-narrow-column", used here): 3 narrative paragraphs (Public Sans 1.0625rem/1.85 #333333; paragraph 1 set larger 1.25rem/1.7 #0B0E10). Under the column, a T4 two-tone half rule (full-bleed, `sp-reveal--wipe`) | — | 3 paragraphs (≈60 + 55 + 55 words) |
| H4 | who-we-see | **problem**: the five groups referred to us | **Edge-to-edge strip of 5 photo columns** (tok(e) faculty strip): each column 288×620 at 1440 (full-bleed, 1px white dividers, 0 gap), photo `object-fit:cover`, scrim `linear-gradient(180deg, rgba(11,14,16,0) 40%, rgba(11,14,16,.55) 100%)`; in each column a **vertical** caption (writing-mode vertical-rl, Onest 1.375rem/400 white, top 40px, right 28px; Latin rotated is acceptable on desktop) + a horizontal 14px white line at the bottom (24px from bottom, 2 lines max: who + typical referral). Big faded section word bottom-left over the strip: "Who we see" Onest 300 5rem rgba(255,255,255,.85) at left 70px, bottom 56px, with sub-label "five groups, one way of working" 14px white (tok(e) "Faculty" word). Hover a column: scrim → slate .8 in .2s linear. Columns: After a stroke · After hand surgery · Children at school age · Older adults at home · Back to work | img-09…img-13 | 5 × (2–3 word title + 10-word line) |
| H5 | first-visit (`id="first-visit"`) | **method**: how a first visit runs (process as prose, not a grid) | White, container 1300, padding 112px 0. Left 5/12: photo img-14 at 4:3, radius 0, with a 1px #B8C1C7 frame and 10px inset (the T2 frame language at large scale). Right 7/12 (padding-left 72px): section word "First visit" + sub-label "sixty minutes, one room" (hairline-flanked, left-aligned variant); intro 1 sentence; then **four timed passages in one column**, each: time range Onest 1.25rem/400 #3A4A55 (e.g. "0–15 min") on the left 120px + title Public Sans 1rem/600 #0B0E10 + 2 sentences 1rem/1.75 #333333; separated by 1px #D5DADE rules (tok(f) hairlines). Not numbered cards, not a vertical timeline (no line, no dots). Ends with slate button "Book a first visit" 276×48 + price line "€95 · 60 minutes" (nowrap) | img-14 | intro 20 + 4 × 35 words |
| H6 | stories | **proof**: four people, what they practised | Two-tone half rule on top. White, padding 112px 0. Reference journal layout: a **vertical headline in the centre column** (desktop ≥1024px: writing-mode vertical-rl, Onest 300 2.5rem/1.5 #0B0E10, "Ordinary, again. / In their words." two columns of vertical text, centred, column width 160px) with **two feed columns** either side (each 520px). Each item: left text (month 13px #6B767E tabular-nums + title Onest 1.125rem/500 #0B0E10, 3 lines max + 14px "who · sessions" line) and right photo 4:3 **288×216**, radius 0 (tok(e) journal). Left column: stories 1, 2; right column: story 3 + a text-only "therapist's note" item (no photo, a 1px #D5DADE framed box 288×216 with a 2-sentence quote) so the grid keeps four cells. Under the feed, centred slate button 276×42 "Read the stories" (tok(d)). At <1024px the vertical headline becomes a normal horizontal h2 above the feed | img-15, img-16, img-17 | headline + 4 × (title 10 words + line) |
| H7 | lists | notes, fees, hours (reference's three dated lists) | White, container 1300, 3 columns 420px with 20px gaps (tok(c) 3 × 450). Column heads Onest 1.125rem/600 #0B0E10 with a 2px #3A4A55 underline 32px long. **Notes**: 3 latest posts (query loop: date 14px #6B767E + category chip (1px #0B0E10 outline, 12px, padding 2px 8px — tok(d) tag chip) + title 15px), rows separated by 1px #D5DADE, "All notes ›" right. **Fees**: 5 rows from §8 (name left 15px, price right **nowrap** 15px/600 tabular-nums), 1px rules, "All fees ›". **Hours & where**: 4 rows (weekday hours, Saturday, address, how to get here), "Contact ›". No reveal on the Fees column (price list); Notes and Hours columns `sp-reveal--up` | — | posts + 5 fee rows + 4 info rows |
| H8 | quick-links | the reference's violet link band → slate | Full-bleed **#3A4A55** band, padding 72px 0, container 1300. Grid of 8 outline link buttons, 4 × 2, each **230×61**, 1px rgba(255,255,255,.9) border, radius 0, label 15px white left + chevron right (tok(d) links); gap 16px (Rooms, Who we see, First visit, Fees, Therapists, Stories, About, Contact). At the right edge of the band a vertical "Quick links" label (writing-mode vertical-rl, 13px white 80%, desktop only, as tok(f)/ref). Hover: bg rgba(255,255,255,.12), .2s linear | — | 8 labels |
| H9 | write-letter | contact + newsletter | #EEF0F1 band, padding 88px 0, container 1300, two columns 6/6 divided by a 1px #D5DADE rule. Left: Onest 2rem/300 "Write, call or come by", 2 sentences, phone, address, mailto button "Write to the front desk" (slate). Right: "The Kurashi letter" Onest 2rem/300, 1 sentence ("Room changes, Saturday hand clinics and one practical note — first Tuesday of the month."), **newsletter form slot** (§12). **No reveal on this block** | — | ≈70 words |
| F | footer | address, hours, links | Two-tone half rule on top; ink **#0B0E10**; 4 columns 14px #C9D0D5: wordmark + address; hours; links (News, Newsletter, Contact, Book a first visit, Privacy); phone + emails. Bottom line 12px #8F9AA2 "© Kurashi Clinic". | — | — |

**Photo positions on home: 17** (img-01 … img-17; ≥8 ✔), all distinct; the blurred ground is a derivative background, not a photo position. Home words (en): H1 ≈45 + H2 ≈80 + H3 ≈170 + H4 ≈65 + H5 ≈160 + H6 ≈80 + H7 ≈60 + H9 ≈70 ≈ **730** (≥250 ✔; H3 = 3 narrative paragraphs ≥20 words ✔).

### H2 statement paragraph (draft)
"Each room at Kurashi is built to the height and reach of an ordinary home: a kitchen bench with a real kettle, a staircase with a bus step at the bottom, a wardrobe rail, a bathroom, a desk. We practise there, then you practise at home."

### H3 narrative paragraphs (draft, rewrite freely but keep the facts)
1. "Most people come to us after something has made an ordinary task hard: a stroke, an operation on the hand, a fall, a long illness, or a child who cannot yet manage buttons before school. The task itself is small. Losing it is not — it decides whether you can make your own tea, get dressed without help, or go back to work."
2. "Occupational therapy works on those tasks directly. We do not start with exercises on a mat; we start with the kettle, the stair, the zip. A therapist watches how you do it now, finds the part that is hard, and changes either the way you move, the tool, or the room."
3. "Then we practise, in a room set up like the one at home, until the task stops needing thought. Most people come for six to ten sessions of 45 minutes. You leave each one with one thing to practise at home, written on a card in your own words."

### Comparison with recent homes (structure must not repeat)
| Theme | Home order |
|---|---|
| Ashiba College | 2-tier header → diagonal split hero + pager + stats → grey notice panels → news rows → course-day narrative + horizontal hour line → courses band (4 cards) → two-tone dark band → standards parallax cover → book-a-group steps → enquiry/letter → footer |
| Arata Residences | strip + header → seam-pair hero + stats row → open-weeks navy band, 3 cards → sticky-media narrative → rate-includes docked-card band → rooms list → reserve prose → crew stories → notes → letter band → footer |
| Kasan Pallets | tick-line strip hero → why a pool (tint band, big white card) → four pallet-type cards → rental/fees tint band → framed parallax band → pool in numbers (frosted cards, circle photos) → four stages → yard notes → olive CTA panel |
| Keikan Planning | split photo hero over booking strip → practice intro narrow column → who we advise → how a request runs → parallax street band → what the note contains → three site stories (bleeding row) → fees table → field notes → request band |
| **Kurashi Clinic** | **centred-crest header → split photo-left hero on pale panel with docked slate box + ink tab, day-timeline foot → blurred-ground frame-tile rooms grid with open centre title → narrow-column narrative → edge-to-edge vertical-label photo columns → first visit as timed prose beside a framed photo → journal feed with vertical centre headline → three lists (notes · fees · hours) → slate quick-link band → write/letter split → ink footer** |

Why not alike: (1) Keikan is the closest (split photo hero + narrow intro + who + how + stories + fees): ours has no booking strip, no stats, no bleeding story row and no fees table on home; our "who" is a full-bleed vertical-label photo strip, our stories are a journal feed around a vertical headline, our fees are one of three list columns, and the parallax happens on a blurred-ground tile band, not a street cover. (2) Ashiba/Kasan/Arata: no stats row, no numbered cards, no navy/dark two-tone band, no notice panels, no cover-photo parallax band. (3) The framed-tile grid, the docked box + vertical tab, the blurred hand-off and the slate link band of outline buttons appear in none of the four.

---

## 5. Inner pages (11 pages + News list + 1 post; main menu = 7, footer = the rest)

| Page | Slug | Key content | Techniques | Images (no repeat within the page) | Form |
|---|---|---|---|---|---|
| Rooms | rooms | the 7 rooms (§8): for each a framed tile + 60-word section: what is in it, the heights/reach it is built to, which tasks it rehearses, who uses it most; "how a room is reset between sessions"; the Saturday hand clinic | T1 head (box: today's rooms), T2 full grid, T3 ground | see binding list below | — |
| Who we see | who-we-see | the 5 groups (§8): signs you might be referred, what we work on, typical number of sessions, who leads; "you do not need a referral" (self-referral allowed; doctor's letter welcome) | T1 head, T2 5 tiles, T3 ground | see binding list below | — |
| First visit | first-visit | the 60 minutes in 4 passages (§8); what to bring (4 framed tiles: shoes you wear at home, any splints/aids, list of medicines, the task you most want back); after the visit (the card, the plan, next booking); accessibility (step-free, 2 bays, hearing loop) | T1 head, T2 one-row variant (tile · tile · open title · tile · tile), T3 ground | see binding list below | — |
| Fees | fees | **price table** (§8, 7 rows): Service · Length · Price; what is included; payment (card, bank transfer; receipts for insurers); cancellation (free up to 24 h before; later €30); home-visit radius 8 km | T1 head (box: 3 key prices) | see binding list below | — |
| Therapists | therapists | 8 named people (§8) as rows (not a grid, no portraits): each row = name (Onest 1.375rem), role, rooms they lead, days in clinic, one sentence, 1px rules; two at-work photos placed between groups of rows | T1 head (box "On today"), T3 ground behind the rows | see binding list below | — |
| Stories | stories | 4 stories (§8), each: who, what was hard, what we practised, number of sessions, a quote; explicit line "Everyone's progress is different; these are their words, not a promise." | T3 ground, journal layout (vertical headline) | see binding list below | — |
| About | about | founded 2014 by Mira Castell in a former bakery on Lantern Row; why the rooms look like a home; how we work (task first, home practice card, plain language); the clinic in 5 framed tiles around "Since 2014" | T1 head, T2 5 tiles, T3 ground | see binding list below | — |
| Book a first visit | book | what happens when you ask; what we need (name, phone, what is hard, preferred days); response within one working day; self-referral; price €95 | T1 head (box: hours) | see binding list below | **contact slot (booking)** + mailto fallback |
| Contact | contact | address, hours, phone, emails, how to get here (bus 7 to Lantern Row, 2 min; step-free entrance; 2 accessible parking bays); map placeholder = img-18 | T1 head (box: hours) | see binding list below | **contact slot** + mailto fallback |
| Newsletter | newsletter | "The Kurashi letter": what it contains (room changes, Saturday hand clinic dates, one practical note, e.g. "a kettle tipper"), cadence (first Tuesday of the month, 07:30), sample issue outline (3 lines), privacy line | — | see binding list below | **newsletter slot** |
| Privacy | privacy | plain-language privacy (health records kept 8 years, never shared without consent) — no images, no reveal | — | — | — |
| News | news | posts list (role `posts`, empty content), rows template like H7 Notes | — | — | — |
| Post | the-stair-room-gets-a-bus-step | "The stair room gets a bus step" — category Rooms; tags stairs, rooms | — | see binding list below | — |

**Binding image list per inner page** (no image twice on the same page; T3 grounds are blurred derivatives made the same way as `ground-kitchen.webp`):
- Rooms: head **img-01**; tiles img-02…img-08 (exactly as home).
- Who we see: head **img-13**; tiles img-09, img-10, img-11, img-12, img-15. Ground from img-13.
- First visit: head **img-14**; tiles img-02, img-06, img-08, img-16. Ground from img-14.
- Fees: head **img-16**; image in body img-04.
- Therapists: head **img-18**; body img-05, img-11.
- Stories: img-15, img-16, img-17, img-07.
- About: head **img-17**; tiles img-18, img-03, img-09, img-12, img-14. Ground from img-17.
- Therapists ground from img-18; Stories ground from img-15.
- Book: head **img-12**. Contact: head **img-18**. Newsletter: img-03. Post: img-04.

theme-meta `pages`: home, about, news, article (→ the post), category (Rooms), tag (stairs), newsletter (→ newsletter page), contact (→ contact page). ≥9 reachable pages ✔ (12 + news + post).

---

## 6. Colour (reference relationships kept; main swapped to the row hex)

| Role | Hex | Share (page) | Source token |
|---|---|---|---|
| Ground | #FFFFFF | ~40% | tok(a) page #FFFFFF, unchanged |
| Pale band / hero panel | #EEF0F1 | ~14% | tok(a) grey band #EFEFEF → slate-tinted, lightness −0.5% |
| **Main** (T1 box, buttons, H8 band, timeline segments, nav words, hover scrim) | **#3A4A55** (ai-tetsu, indigo iron) | ~8% page, ~6% first screen | row hex; replaces tok(a) violet #4F157F — *reason:* the plan row fixes the slate family, and university violet reads as an institution brand, not a neighbourhood clinic. Same positions and same area as the reference's violet. |
| Ink (tab, h1, footer, half rule right) | #0B0E10 | ~6% | tok(a) black #000 → +4% lightness, slate-tinted so tab and box read as one family |
| Text | #333333 | text | tok(a) text #333, unchanged |
| Secondary text (dates, small meta) | #6B767E | text | ours (dates; reference uses #333 + small size) |
| Rules / hairlines | #D5DADE (on white), #B8C1C7 (stronger hairlines, timeline line) | lines | tok(f) hairlines |
| On-dark muted (footer) | #C9D0D5 | text | ours |
| Point (clay) | #B5683F | <0.5%: "New" ribbon only, and focus ring on dark ground | stage-a; tok(f) "New" ribbon (violet there) |
| Photo | film-grain, desaturated | ~30% page, ~55% first screen | tok(e) |

Contrast: white on #3A4A55 = 9.3:1 ✔; #3A4A55 on #FFFFFF 9.3:1, on #EEF0F1 8.2:1 ✔; #0B0E10 on #EEF0F1 17:1 ✔; #6B767E on white 4.6:1 ✔.
First screen ratio target (tok(a) white 28 / photo 65 / main 5 / ink 2): white+pale 38 / photo 54 / slate 6 / ink 2. **Saturated share ≤15%, target ≈5%.** Never flood a section with slate except H8 (as the reference's violet link band). No cream/beige grounds.

---

## 7. Type (font_direction: sans)

- **Latin headings:** **Onest** (variable, weights 300–600). **Latin body:** **Public Sans** (variable, 400–700, plus italic 400 for quotes). Both sans, self-hosted woff2 in `assets/fonts/`, declared in theme.json `settings.typography.fontFamilies` **with `fontFace`** (the block editor iframe and the front end load the same files); every file listed in theme-meta `fonts[].files` with OFL license + `licenseFile`; family names in readme.txt.
- **CJK (gothic / sans, never Mincho / serif):** headings **Noto Sans TC** (zh-TW subset woff2, 400/500) and **Noto Sans JP** (ja subset woff2, 400/500), declared in theme.json fontFace. Use the Hokuto/Hada subset workaround (the zh subset script is broken). Body uses system gothic (the repo gate forbids the bundled zh family and any JP font in the zh body stack). style.css has `:lang(` rules → copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once` it so the editor shows the same fonts; `check-editor-fonts.mjs` must pass for en and zh-TW.
- **Stacks:**
  - heading en/fr/de: `"Onest", "Public Sans", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif`
  - body en/fr/de: `"Public Sans", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif`
  - `:root:lang(zh*)` heading: `"Onest", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`; body: `"Public Sans", "PingFang TC", "Microsoft JhengHei", "Noto Sans CJK TC", sans-serif`
  - `:root:lang(ja)` heading: `"Onest", "Noto Sans JP", "Hiragino Sans", "Yu Gothic", sans-serif`; body: `"Public Sans", "Hiragino Sans", "Yu Gothic", "Meiryo", "Noto Sans CJK JP", sans-serif`
- **Scale** (16px root; source token in brackets):
  | Use | Size / weight / line-height |
  |---|---|
  | Hero h1 (theme.json `display`, the largest) | **4.5rem** (72px) / 300 / 1.04, −0.01em [tok(b) hero line ~72px, light] ; 1280 `clamp(3rem, 5.2vw, 4.5rem)`; 390 2.75rem. Largest ≥4.25rem ✔ |
  | Title in open tile cell (H2 "Rooms") | 4.5rem / 300 / 1, white [tok(b) DISCOVER ~72px] |
  | Faded section word (H4 "Who we see") | 5rem / 300 / 1, white 85% [ref "Faculty" word] ; 390: 2.5rem, in flow |
  | Inner page h1 | 3.5rem / 300 / 1.06 ; 390 2.5rem |
  | Section word (H3, H5, H7 heads) | 2.25rem (36px) / 300 / 1.2 #0B0E10 [tok(b) section words ~32px] + sub-label 0.875rem/400 #333, 30px hairlines each side [tok(f)] |
  | Statement (H2 under grid) | 2.25rem / 300 / 1.4 white |
  | Vertical headline (H6) | 2.5rem / 300 / 1.5 |
  | List / column heads | 1.125rem / 600 / 1.4 [tok(b) list headings 18/700] |
  | Nav | Onest 1.125rem / 400 + sub-label 0.75rem Public Sans [tok(b) nav 20px serif + 12px sub] |
  | Tile label | Onest 1.375rem / 400 / 1.25 white + 0.8125rem line |
  | Body | Public Sans 1rem / 400 / 1.75, letter-spacing .01em [tok(b) body 16/32 (2.0), 0.06em — Latin set tighter] |
  | Narrative lead paragraph | 1.25rem / 400 / 1.7 |
  | Small / dates | 0.8125rem–0.875rem / 400–500, tabular-nums |
  | Buttons | 0.9375rem / 600 |
- zh-TW / ja: heading sizes × 0.75 (h1 3.375rem), body line-height **1.85**, letter-spacing .04em (tok(b) .06em); fr/de `hyphens: auto` (German nav labels may wrap to two lines inside a cell; cells never shrink below 120px). No uppercase transforms. Italic only in quotes.

---

## 8. Fixed facts (brand.md must match; identical in every language)

- **Name / place:** Kurashi Clinic — a neighbourhood occupational therapy clinic. **2 Lantern Row, Westmere** (fictional town). Founded **2014** by **Mira Castell**, occupational therapist, in a former bakery. Step-free ground floor, **7 practice rooms**, 2 accessible parking bays, hearing loop at the front desk.
- **Hours:** Mon–Fri **07:30–17:00**; Sat **08:30–12:30** (Saturday hand clinic); closed Sundays and public holidays. Lunch/room reset 12:30–13:30 (weekdays). Phone +00 20 7946 0421. Emails: hello@kurashi-clinic.example (front desk, contact fallback, newsletter fallback); book@kurashi-clinic.example (first visits, booking fallback).
- **The 7 rooms (tiles, Rooms page):** 1 Kitchen bench — pouring, carrying, the kettle · 2 Stair & kerb — the bus step (**New**) · 3 Dressing rail — buttons, zips, shoes · 4 Bathroom & transfer — bath board, toilet, towel · 5 Desk & keyboard — screen, pen, the working hour · 6 Hand table — grip, splints, fine tasks · 7 Garden path — uneven ground, gate, bin.
- **Today's rooms (hero box) / day timeline:** 09:00–10:30 Kitchen bench · 11:00–12:00 Stair & kerb · 14:00–15:30 Dressing rail. Timeline ticks 07:30, 09:00, 11:00, 12:30, 14:00, 15:30, 17:00.
- **Who we see (5):** After a stroke · After hand surgery or injury · Children at school age (dressing, handwriting, lunchtime) · Older adults living at home (after a fall or an operation) · Back to work (after illness, injury or long fatigue). Self-referral welcome; a doctor's letter helps but is not required.
- **First visit (60 minutes, 4 passages):** 0–15 min Talk — what is hard, what you want back, your home and day · 15–35 min Watch — you do the task in the matching room while we look · 35–50 min Try — one change (a movement, a tool, a layout) and you try again · 50–60 min Agree — three goals and the first home-practice card. Then **6–10 sessions of 45 minutes** is usual (wording: "most people", never a promise).
- **Fees (7 rows; per session; prices include tax):**
  | Service | Length | Price |
  |---|---|---|
  | First visit and assessment | 60 min | €95 |
  | Follow-up session | 45 min | €70 |
  | Hand therapy session | 30 min | €55 |
  | Children's session | 45 min | €70 |
  | Custom splint, made and fitted | 1 visit | from €80 |
  | Home visit (within 8 km) | 90 min | €140 |
  | Written report for work or insurer | — | €60 |
  Home H7 Fees column shows rows 1, 2, 3, 6, 5 (First visit €95 · Follow-up €70 · Hand therapy €55 · Home visit €140 · Custom splint from €80). Late cancellation (under 24 h) €30 — Fees page text only, not a row.
- **People (8):** Mira Castell — founder, occupational therapist (older adults, home visits) · Jonah Adeyemi — occupational therapist, stroke and neurology · Sun-hee Park — hand therapist (hand table, Saturday clinic) · Lucía Ortega — paediatric occupational therapist · Henrik Dahl — occupational therapist, return to work (desk room) · Priya Nair — occupational therapist, bathroom and transfers · Tomasz Wilk — therapy assistant, sets up and resets the rooms · Amara Osei — front desk and bookings.
- **Stories (4; fictional, first names only):** (1) **Ada, 71** — after a hip replacement; kitchen bench and stair & kerb; 8 sessions + 1 home visit; quote "The first thing I did at home was make tea for my neighbour." (2) **Rafael, 38**, joiner — tendon repair in his right hand; hand table + splint; 10 sessions over 12 weeks; back to light work in week 9. (3) **Noor, 7** — buttons, laces and the lunchbox before starting school; dressing rail; 6 sessions. (4, home = therapist's note, Stories page = full story) **Wen, 54** — after a stroke; desk & keyboard; 10 sessions; back to his office three mornings a week. Therapist's note on home (Jonah Adeyemi): "We never start with the hard part. We start with the part you can already do, and add one step."
- **News posts (H7 shows 3):** 2026-11-30 Rooms "The stair room gets a bus step" (the full post; tags stairs, rooms) · 2026-11-18 Clinic "Saturday hand clinic now runs every week" · 2026-11-06 Notes "What to bring to a first visit" · 2026-10-27 Clinic "Holiday hours: 24 December to 2 January".
- **Newsletter:** "The Kurashi letter", first Tuesday of each month at 07:30.
- No guaranteed outcomes, no statistics of success, no awards, no real media or brands.

---

## 9. Scroll effects & parallax

Three effect families on the home page (limit 3): **parallax**, **reveal-up + stagger**, **wipe** (half rule). Set in style.css (CSS variables only; sp-scroll files copied unchanged): `--sp-dur: .7s; --sp-dist: 24px`. Reference: juntendo runs emergence.js with no tagged elements (tok(g)), so the reveal timing is our own choice, kept calm; the reference's own motions are the scroll hand-off of the hero picture (→ parallax) and the 0.2s linear tile hover (→ CSS hover).

| Effect | sp-* class | Block | Source (reference) | Trigger / time / easing |
|---|---|---|---|---|
| **Parallax — hero (required)** | `sp-parallax` on `kc-hero__photo`; moving layer = its `figure>img` (img-01). Box, tab, h1 panel and timeline are outside the layer | H1 | juntendo hero autoplay video: slow continuous movement behind fixed text (tok(g)) | CSS scroll-driven `animation-timeline: view()`, JS IntersectionObserver fallback; `--sp-par: 7%` desktop, **6% at <782px (kept on mobile)**; linear |
| **Parallax — blurred ground (required, T3)** | `sp-parallax` on the H2 band; moving layer = `.sp-parallax__layer` with background `ground-kitchen.webp`; tiles, statement and button are foreground (not in the layer) | H2; also Rooms, Who we see, First visit, About, Stories, Therapists page grounds | juntendo: hero frame continues blurred and dimmed behind Discover, moving slower than the tiles (scrollY 700–1100, tok(g)) | `--sp-par: 10%` desktop, 6% mobile; linear |
| Reveal up + stagger | parent `sp-stagger`, children `sp-reveal sp-reveal--up` | H2 7 tiles (on the grid, children = figures); H5 four passages; H6 four feed items; H7 Notes and Hours columns | our own (emergence.js initialised but untagged on juntendo, cushion 0.25) | IntersectionObserver, 0.7s `cubic-bezier(.23,1,.32,1)`, 24px, stagger 0.12s; tile hover keeps `transition-delay: 0s` |
| Wipe | `sp-reveal sp-reveal--wipe` on the half-rule wrapper (clip on its child, never on the observed element) | the T4 half rule under H3 and above H6 (not the one in the hero) | juntendo two-tone rule (tok(f)) drawn in | 1.1s `cubic-bezier(.77,0,.175,1)` |
| Hover scrim (CSS, not sp) | — | H2 tiles, H4 columns, H8 buttons | juntendo tile hover .35 black → violet .8 (tok(d)(g)) | 0.2s linear → slate rgba(58,74,85,.8) |

- **No reveal** in the hero (H1 incl. box, tab, timeline), on H4 columns' captions (the strip is static apart from hover), on H8, on forms (H9, Contact, Book, Newsletter), on the price list (H7 Fees column, Fees page table) or on Privacy. No horizontal scrollers planned.
- `check-parallax.mjs`: ≥6px displacement desktop and mobile on both parallax blocks, 0 under reduced motion; ≥3 reveals hidden before entering; nothing left transparent at the bottom. `?sp-static` for all screenshots.

---

## 10. Images (18; one STYLE for all)

**Imagery: photo** (stage-a IMAGERY = photo → real photography STYLE; the reference is photographic).

STYLE: `Real film photograph, fine visible film grain, soft natural window light, slightly desaturated slate-blue and warm-grey palette with muted wood and white, high-key but gentle contrast, shallow depth of field, 35mm lens at eye level, quiet modern neighbourhood occupational therapy clinic with rooms set up like an ordinary home, adults and children of mixed ethnicities and ages mid-task, therapist in plain slate-grey clothing, unposed and calm, hands clearly visible and natural, no text, no letters, no numbers, no logos, no signage, no brand marks, no Japanese elements.`

| id | Subject / composition | Ratio / px | Used on (★ = home) |
|---|---|---|---|
| img-01 | **KV:** therapist (side-on, 40s) steadying the base of a stainless kettle with one hand while an older woman client pours into a white mug at a kitchen-height bench; window light from left; tap and open shelves behind; both people in the left-centre, clear space at right | 3:2, 2000×1333 | ★ H1 hero (and the blurred ground derivative for H2); Rooms head; First visit tile |
| img-02 | Kitchen bench tile: hands chopping a carrot with an angled-handle knife on a non-slip board | 1:1, 900×900 | ★ H2 tile; Rooms tile; First visit tile |
| img-03 | Stair & kerb room: a man with a cane stepping up a low "bus step" platform at the foot of a short staircase, therapist beside with a hand near his elbow | 1:1, 900×900 | ★ H2 tile; Rooms tile; About tile; Newsletter |
| img-04 | Dressing rail: a woman doing up shirt buttons in front of a wardrobe rail, a button hook on the shelf | 1:1, 900×900 | ★ H2 tile; Rooms tile; Fees body; post |
| img-05 | Bathroom & transfer: bath board across a white bath, therapist guiding a client's hand to a grab rail | 1:1, 900×900 | ★ H2 tile; Rooms tile; Therapists body |
| img-06 | Desk & keyboard: a man at a desk adjusting a monitor arm, forearm on a wrist rest | 1:1, 900×900 | ★ H2 tile; Rooms tile; First visit tile |
| img-07 | Hand table: hand therapist moulding a thermoplastic splint on a client's forearm, close | 1:1, 900×900 | ★ H2 tile; Rooms tile; Stories |
| img-08 | Garden path: an older man opening a garden gate on an uneven stone path, therapist a step behind | 1:1, 900×900 | ★ H2 tile; Rooms tile; First visit tile |
| img-09 | Column — after a stroke: a woman practising lifting a cup with her left hand, tall framing | 1:2.15, 800×1720 | ★ H4 col 1; Who we see tile; About tile |
| img-10 | Column — after hand surgery: close-up of a hand squeezing therapy putty, tall framing with forearm and table | 1:2.15, 800×1720 | ★ H4 col 2; Who we see tile |
| img-11 | Column — children: a girl of 7 lacing a shoe on a low bench, therapist kneeling beside | 1:2.15, 800×1720 | ★ H4 col 3; Who we see tile; Therapists body |
| img-12 | Column — older adults at home: an older woman putting a plate into a high cupboard with a reacher, tall framing | 1:2.15, 800×1720 | ★ H4 col 4; Who we see tile; About tile; Book head |
| img-13 | Column — back to work: a man in a cardigan carrying a box of files along a corridor, therapist watching posture | 1:2.15, 800×1720 | ★ H4 col 5; Who we see head |
| img-14 | First visit: therapist and client seated at a small table by a window, a notebook and a blank card between them, the kitchen room visible behind | 4:3, 1600×1200 | ★ H5; First visit head; About tile |
| img-15 | Story 1 (Ada): an older woman in her own kitchen pouring tea for a neighbour, mid-pour | 4:3, 1200×900 | ★ H6 item 1; Stories; Who we see tile |
| img-16 | Story 2 (Rafael): a joiner sanding a board in a workshop, a thin splint on his right wrist | 4:3, 1200×900 | ★ H6 item 2; Stories; Fees head; First visit tile |
| img-17 | Story 3 (Noor): a child zipping up a coat by a front door, school bag on the floor | 4:3, 1200×900 | ★ H6 item 3; Stories; About head |
| img-18 | Clinic front on Lantern Row: a step-free glass entrance of a former bakery in a quiet street, morning light, a person with a walking frame arriving (no signage lettering) | 3:2, 1600×1067 | Therapists head; Contact head; About tile |

18 images (within 12–18). **Home uses 17** (★ img-01…img-17). Derivative `ground-kitchen.webp` (blurred img-01) is a CSS background, not counted. Each webp ≤300 KB, ≤2000px; 0 cut-outs. Inspect each with Read; regenerate if any text/logo appears, hands or faces are malformed, colours go saturated, or the grain is missing. Keep the vertical column images (img-09…13) with the subject in the middle third so a 288px-wide crop works.

---

## 11. Responsive rules

- **390px:** no vertical text in the first screen (the "Today" tab turns into a horizontal strip, §3); no absolutely positioned labels over text anywhere in the first two screens; hero photo, panel, box, timeline all in flow. H2 grid: 2 columns of square tiles (gap 10, frame kept), the open title cell becomes a full-width row above the tiles (title 2.5rem); 7 tiles → last one spans 2 columns. H4: columns become a 2-column grid of 3:4 photos with **horizontal** captions below the scrim; the big "Who we see" word becomes a normal h2 above. H6: vertical headline becomes a horizontal h2; feed items single column, photo above text. H7: three lists stack. H8: buttons 1 column full width (61px tall), vertical "Quick links" hidden. No horizontal overflow at 390 and 1280.
- **Price table** (Fees page) at ≥782px: **full container width** (1300px max; at 800 = 800 − 2×24 gutters), 3 columns Service | Length | Price, price column `white-space: nowrap; text-align: right; font-variant-numeric: tabular-nums`, never clipped at 800 or 1280 (auto-gates). **Every table at <782px stacks**: each row a block — service (600), then "Length · Price" on one line with the price right-aligned nowrap. H7 Fees column: name left, price right nowrap at all widths.
- 782–1199px: hero keeps the 55/45 split, h1 clamps down, box 360 wide (rows 14px), timeline shows all ticks with labels 11px; H2 grid 5 columns with `minmax(0,1fr)` tiles (frame kept).
- Nav: ≥1100px single row of cells; 782–1099px the cells drop their sub-labels; <782px menu toggle (core navigation overlay).

---

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)

- Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, its CSS and editor JS unchanged to `assets/`; `require` in functions.php. Read `pipeline/assets/forms/README.md`. Each form is its own block via `shippress_form_slot`; **never in the first screen**; **no sp-reveal** on any form or its wrapper.
- **Book a first visit page** (booking) and **Contact page**: `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`, `$fallback` = the `ob_start()`-buffered literal slate button — Book: "Ask for a first visit" → `mailto:book@kurashi-clinic.example?subject=<forms_contact_subject>`; Contact: "Write to the front desk" → `mailto:hello@kurashi-clinic.example`. Fallback keeps its class and href; never a link to /contact/. With CF7/WPForms the plugin form renders; recommended fields for site owners: name, phone, email, who the visit is for (self / child / relative), what is hard at the moment (textarea), preferred days (checkboxes Mon–Sat), how you heard (select), consent checkbox.
- **Newsletter page** (standalone, not an alias of the posts list) and **home H9**: `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@kurashi-clinic.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )`. Without plugins: required `type=email` field + submit, native mailto POST carrying the entered address, and the visible notice "This opens your email app to send the request. You are not subscribed until we reply." MailPoet (explicit id) / Mailchimp for WP first; CF7/WPForms only via an explicit newsletter form id. The footer links to the Newsletter page (no second slot).
- **Tokens** (style.css maps theme.json tokens to `--sp-form-*`): light ground (H9 #EEF0F1, Book/Contact/Newsletter white) — `--sp-form-surface #FFFFFF`, `--sp-form-text #333333`, `--sp-form-border #B8C1C7`, `--sp-form-accent #3A4A55`, `--sp-form-on-accent #FFFFFF`, `--sp-form-focus #3A4A55` (2px outline, 2px offset), `--sp-form-radius 0` (tok(d) radius 0 everywhere). Dark ground (slate #3A4A55 or ink #0B0E10, e.g. a site owner moving it into the footer or H8) — surface rgba(255,255,255,.08), text #FFFFFF, border rgba(255,255,255,.45), focus #E3B391 (clay tint), accent #FFFFFF, on-accent #3A4A55. Error: text + border #A23B2C, message under the field 14px; success: #2F5A46 on #E4EEE9 (light) / #CFE5DA text (dark). Inputs 48px tall, 16px text, label 14px/600 above the field; textarea min 140px; checkbox/radio 20px, `accent-color` = accent; submit = the slate button (276×48, 15px/600). Scope CSS to supported plugin classes and `.sp-newsletter-fallback`; no global form selectors.
- **i18n (all five languages, semantic keys in inc/i18n/en.php, extract with `L10N_SEMANTIC=1`):** `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email` (fallback button label), `book_email` (booking fallback label), `forms_contact_subject`, `forms_book_subject`, `forms_name`, `forms_phone`, `forms_for_whom`, `forms_what_is_hard`, `forms_days`, `forms_heard`, `forms_consent`, `forms_message`, `forms_error_required`, `forms_error_email`, `forms_success`. Translate dynamic block attributes too (localised, not literal: e.g. ja notice in polite form, de "Sie"). Pass `form-runtime-check.php` in five languages and `repo-gates.sh forms`.

---

## 13. Home acceptance checklist

1. White 172px header: left utility line; **centred** mark + "Kurashi Clinic" + sub-line; right language switcher + slate "Book a first visit"; one centred nav of hairline-divided cells with Latin word + small sub-label (labels in the link markup, not CSS `content`). Exactly one navigation block.
2. Hero split 55/45: img-01 kettle-pouring scene at a kitchen-height bench, flush left/top/bottom, no text on it; moves in parallax.
3. Pale #EEF0F1 solid panel at right with h1 "Until it is ordinary again." at 4.5rem Onest 300 (largest type ≥4.25rem), lede, slate button, link.
4. Slate box 416×168 docked on the photo's bottom edge, right edge on the seam, "Today's rooms" + three underlined time rows; ink 72px tab attached with vertical "Today" and 1px line.
5. Timeline foot 96px under a two-tone half rule: 7 ticks 07:30→17:00, 3 slate segments matching the box rows, hours at right. Header + hero + timeline = 888px ≤ 900.
6. H2: blurred, slate-washed img-01 ground (recognisably the kitchen scene) full-bleed in parallax; 7 framed 252px tiles (1px frame, 10px inset), open centre cells with "Rooms" 4.5rem + hairline-flanked sub-label; "New" clay ribbon on Stair & kerb; slate hover scrim 0.2s; centred statement + outline button below.
7. H3 narrow 680px column, three narrative paragraphs (≥20 words each), wipe half rule.
8. H4 five edge-to-edge 288px photo columns with vertical captions and the big faded "Who we see".
9. H5 framed 4:3 photo + four timed passages with hairlines (no numbered cards, no vertical line), "€95 · 60 minutes".
10. H6 journal feed: vertical centre headline, 4 items (3 photos 288×216 + 1 framed note), "Read the stories" button.
11. H7 three lists: notes (posts), fees (prices nowrap right, equal to §8), hours & where.
12. H8 slate band, 8 outline buttons 230×61, vertical "Quick links".
13. H9 write/letter split with a working newsletter slot (email + submit + notice) without plugins; no reveal.
14. 17 distinct photos on home, none repeated, 0 cut-outs; first-screen saturated share ≤15% (target ≈5%).
15. 390px: no vertical text or absolute labels in the first screen; all tables/lists stack; no horizontal overflow at 390/800/1280; auto-gates pass; check-parallax passes desktop + mobile; reduced motion and no-JS show everything.
16. All numbers equal §8 (hours, prices, rooms, sessions, people).

---

## 14. Similarity table (target ≈80%; values from `reference-tokens.md`)

| Dimension | Reference (token) | This theme |
|---|---|---|
| Ground / grey band | #FFFFFF, #EFEFEF (a) | #FFFFFF, #EEF0F1 |
| Main colour & area | #4F157F, ~5% first screen, info box + link band + buttons + half rule (a) | #3A4A55, ~6% first screen, same positions (row hex; reason §6) |
| Ink | #000000, vertical tab + half rule (a) | #0B0E10, same uses |
| Text | #333333 (a) | #333333 |
| First-screen ratio | white 28 / photo 65 / violet 5 / black 2; saturated 4.9% (a) | white+pale 38 / photo 54 / slate 6 / ink 2; saturated ≈5% |
| Header | 200px (incl. nav), crest centred, centred nav of 1px-divided cells, Latin 20px + 12px sub-label (c)(b) | 172px, mark + wordmark centred, centred nav cells 1px #D5DADE, Onest 18px + 12px sub-label |
| Hero | 1440×646 full-bleed still under header (e) | 792×620 photo left 55% + 648×620 solid pale panel (row composition split-photo-left) |
| Hero type | light serif ~72px white, centred on photo (b) | Onest 300 72px (4.5rem) ink, on solid panel |
| Info box | 407×151 solid violet, 3 dated rows, 1px white underlines, docked bottom-right, r0 (c)(d) | 416×168 solid slate, 3 time rows, 1px white .75 underlines, docked on photo bottom at the seam, r0 |
| Vertical tab | 81px black, 2-line vertical label, 1px white line (f) | 72px ink, vertical "Today", 1px white line 40px |
| Hero foot | (none; half rule elsewhere) (f) | two-tone 2px rule + day timeline 96px (row hero_footer) |
| Hand-off | hero still returns blurred + dimmed behind Discover (g) | img-01 blurred σ28 + 35% slate wash behind the tiles, parallax 10% |
| Tile grid | 5 col, 252×252, gap 10, 1px white frame, 10px inset 230 image, open centre title, 3 rows (c)(d)(e) | 5 col, 252×252, gap 10, 1px white .8 frame, 10px inset 230 image, open centre title, 2 rows |
| Tile scrim / hover | .35 black → violet .8, 0.2s linear (d)(g) | .35 ink → slate .8, 0.2s linear |
| "New" ribbon | 62px violet triangle (f) | 62px clay triangle |
| Section word | Latin serif ~32px + sub-label flanked by 30px hairlines (b)(f) | Onest 300 36px + sub-label flanked by 30px hairlines |
| Photo columns | 10 × 144×~620 edge to edge, 1px white dividers, vertical captions, big faded word bottom-left (e) | 5 × 288×620 edge to edge, 1px white dividers, vertical captions, faded "Who we see" bottom-left |
| Journal feed | 2 columns of 4:3 288×216 items around a vertical headline (e) | same: 2 columns, 288×216, vertical centre headline |
| Lists | 3 × 450px, 18/700 heads, 1px rules (b)(c) | 3 × 420px, 18/600 heads, 1px #D5DADE rules |
| Link band | violet band, 1px white outline buttons 230×61 + chevron, vertical "Quick Links" (d)(f) | slate band, 1px white outline buttons 230×61 + chevron, vertical "Quick links" |
| Buttons | solid violet 276×42, r0 (d) | solid slate 276×48 (touch), r0 |
| Chips | 1px ink outline, 14px (d) | 1px ink outline, 12px |
| Radius / shadow | 0 / none (d) | 0 / none |
| Container / sections | 1300px; section padding 64–96px; discover 936px tall (c) | 1300px; padding 72–120px; H2 ≥960px |
| Body type | 16px / 2.0, .06em (JP) (b) | Latin 16px / 1.75, .01em; CJK 1.85, .04em |
| Motion | autoplay video; blurred scroll hand-off; 0.2s linear hovers; no reveals (g) | hero parallax 7%; blurred-ground parallax 10%; 0.2s linear hovers; reveal-up 0.7s 24px + wipe (our additions, calm) |
| Imagery | calm, slightly desaturated photos, people mid-task (e) | film-grain, desaturated photos, people mid-task |
