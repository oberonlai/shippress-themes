# Tejun Check: design spec (stage 1 spec, binding for implementation)

Row b42-6 · type **landing** (page_structure **landing-longform**; business-services; WooCommerce-compatible but not needed) · archetype single-column-longform · hero **split-photo-right / on-solid-panel / stats-row** · nav split · font_direction **sans** (Outfit / Source Sans 3 + Noto Sans TC / JP) · IMAGERY **photo, high-key** (stage-a.md).
Main reference: **Cybozu Kintone** (https://kintone.cybozu.co.jp/). Secondary: **Jobcan** (https://jobcan.ne.jp/), for the role-tab pattern only. Tokens: `brand/reference-tokens.md` = RT(a)…RT(g) below. Screens: `brand/ref/kt-first.png`, `scroll-kt-hero-arc.png`, `scroll-kt-circles-after.png`, `scroll-kt-wave-seam.png`, `scroll-kt-awards-sheet.png`, `scroll-jc-tabs-bar.png`.
Rule of thumb for the implementer: the site should read as **Kintone's round, plain, friendly work-app home turned into an early-access page for a factory shift-start checklist**. Keep the giant flat circle arcs that rise from the foot of sections and drift on scroll, the white arrow-tab button with its small label tab, and the white tick-square sheet with dotted rows. The first screen is the plan's split: a solid rust-grey panel on the left with the headline, a high-key photograph of a supervisor on the right standing on the arc, and a stats row at the foot. Photos and copy are our own. Nothing comes from Kintone or Jobcan: no images, illustrations, text, logo or mascot.

---

## 0. Fixed brand facts (identical on every page and in every locale; brand.md is written from this list)

- **Name**: Tejun Check. Wordmark "tejun check" in Outfit 700 lowercase, ls −.01em, with a 22 px solid `#6E675F` disc holding a 10 px white tick before it (inline SVG). The wordmark stays Latin in every locale. Founded **2024**.
- **What it is**: a tablet app that opens every factory shift from the same checklist. Early access only; the **spring 2027 pilot cohort** has **24 sites** and starts **1 March 2027**.
- **Place**: studio at **3 Kiln Street, Eastmoor** (fictional, neutral). Pilot sites are never named.
- **Hours**: studio **Mon–Fri 08:00–17:00**. The early-access desk answers requests within **2 working days**.
- **The default shift-start list: 12 checks in 6 groups** (the same 6 groups on Home §3, Checks, How it works and every locale):
  1. **Guards and stops**: machine guards closed and latched; emergency stops tested.
  2. **Lockout status**: lockout tags match the board; no open lockout left from the last shift.
  3. **Walkways**: aisles and exits clear; spills marked or cleaned.
  4. **Protective gear**: eye and hearing protection at the station; gloves for the job.
  5. **Fluids and air**: oil and coolant at level; no leaks under the machine; air lines quiet.
  6. **Handover**: last shift's notes read; open issues carried over by name.
  - A 12-check walk is built to take **about 4 minutes per line**.
  - Any check marked "not OK" takes a photo and a note and is flagged to maintenance.
- **How a shift is opened (3 steps, written as prose cards, never a step grid or a timeline)**:
  1. **Pick up the tablet at the line board.** The shift opens on the same 12 checks, with last shift's handover notes on top.
  2. **Walk the line and tick.** Each check is OK or not OK; not OK asks for a photo and one line, and goes to maintenance at once.
  3. **Sign the shift open.** Your name and the time are stamped; the next shift starts from what you left.
- **Who it is for (3 roles; the same 3 on Home §6 and About)**: shift supervisor (opens the shift), maintenance lead (gets the flags), plant manager (sees every line opened, by shift).
- **Languages**: the app and every list run in **5 languages** (English, Traditional Chinese, Japanese, French, German); two people on one line can read the same list in two languages.
- **Early-access terms (6 items, EUR, excl. VAT)**. The same table appears on Home §7, Early access, Questions and in every locale:
  | Item | Price |
  |---|---|
  | Pilot, 90 days, up to 3 production lines | Free |
  | Per production line, per month (after the pilot) | €24 |
  | Annual plan, per line, billed yearly | €240 |
  | Rugged tablet kit with wall mount, per month | €18 |
  | Site setup visit, half a day (optional) | €380 |
  | A list translated into a further language | €60 |
  - Unlimited supervisors per line. No contract during the pilot; stop at any time.
  - Lists stay yours: export to CSV or PDF at any time.
- **People (7, fictional)**:
  - **Mira Okafor**: co-founder, product. Ran a stamping-line night shift for nine years before Tejun Check.
  - **Jonas Weber**: co-founder, engineering; offline-first sync.
  - **Lena Haddad**: list design; writes the default lists with site safety engineers.
  - **Tomasz Nowak**: field lead; sets up pilot sites and mounts the tablets.
  - **Priya Raman**: languages and support.
  - **Samuel Osei**: hardware; tablet kits and charging docks.
  - **Carla Mendes**: early-access coordinator; answers every request.
- **Stories (3 posts; the launch note plus 2 pilot notes; sites unnamed)**:
  - "**Early access opens for the spring 2027 cohort**" (launch note; category Updates; tags early-access, pilot).
  - "**Check 9 on the night shift**": a coolant leak found under a press at 22:04, before the first part ran (category Pilot notes; tags fluids, night-shift).
  - "**One list, two languages**": a line where the supervisor reads German and the operator reads Traditional Chinese (category Pilot notes; tags languages, handover).
- Recipients: `early@tejun-check.example` (early access), `hello@tejun-check.example` (general).
- Never: real customer names, real plant names, logos, safety certifications, "guaranteed", "zero accidents", ratings, awards, media.

---

## 1. Signature techniques (three, obvious at a glance; do not soften)

### T1: Giant circle arc ground that drifts on scroll (Kintone hero arc and circle seams, https://kintone.cybozu.co.jp/ ; RT(f), RT(g); `ref/kt-first.png` y 720–900, `ref/scroll-kt-wave-seam.png`)
- **Reference**: a huge flat amber circle (3200–4900 px wide) is clipped so only a shallow arc rises from the foot of the hero; at the next seam a cream circle rises into the amber section the same way. Small discs (60 / 184 px) sit near the rim. On scroll the circles drift upward at different speeds (scrub, −80 / −150 px).
- **Ours** (`tj-arc`):
  - Construction: an absolutely positioned decor `div` (`aria-hidden="true"`) with `border-radius: 50%`, **width 4120 px, height 4120 px**, background a flat token colour, inside a clipping wrapper. No clip-path anywhere (scroll spec §4). No gradients, no outline, no shadow.
  - **Hero foot**: `#6E675F` circle, centre at x 1040, top of circle at y 720 (1440×900 first screen). At x 1440 the rim is at y ≈ 760, at x 800 it is at y ≈ 734; it joins the solid left panel seamlessly (same colour) and the photo stands on it.
  - **Seam into §2**: §2's ground `#F6F1E8` is a second circle (4120 px, centre x 560) rising into a 160 px `#6E675F` band at the top of §2, rim highest at x 560 (rise 120 px). This is the reference's wave seam.
  - **Close (§10)**: the early-access section sits on a `#6E675F` circle (4120 px) rising from the stone ground: rim 160 px above the section content, centre x 720.
  - Discs: **184 px `#B9AFA3`** and **60 px `#C2612C`** near the photo's top-left (see §3); 30 px `#6E675F` dot disc before every Latin eyebrow (RT(f)).
  - Motion: each arc and disc sits in its own `sp-parallax` wrapper as `.sp-parallax__layer` (see §7.1).
- **Do not dilute**: the arcs must be **solid, flat, wide and shallow** (a circle many times the viewport, never a wave path, never a dome under a heading, never a gradient fade). The colour change across the seam must be hard-edged. At least three arcs on the home page (hero foot, §2 seam, §10 close).
- **Inner continuation**: every inner page head (About, Checks, How it works, Early access, Questions, Updates, Contact) is a `#6E675F` head panel whose foot is cut by a rising stone `#F6F1E8` arc (4120 px, rise 96 px, centre x 520), with a 60 px rust disc on the rim, `sp-parallax` 6 %. Privacy / Terms / Thanks use the same head without photo.

### T2: White arrow-tab button with a label tab (Kintone "know kintone" / "seminar" button; RT(d); `ref/kt-first.png` x 131–296, y 572–662)
- **Reference**: a white r8 button 66 px tall with a 1 px `#D6D5D5` border, label left, and a **dark `#333` square arrow tab (22×54, r6)** inside its right end; a small yellow **label tab** with dark text sits on its top-left edge.
- **Ours** (`tj-btn`), the single repeated CTA "**Ask for early access**":
  - Box: `#FFFFFF`, radius **8 px**, border 1 px `#D6D5D5`, **height 66 px**, padding **5px 5px 5px 20px**, min-width 300 px, inline-flex, gap 24 px.
  - Label: Source Sans 3 700 1.0625rem `#2A2521`, ls .02em.
  - Arrow tab: `span.tj-btn__tab` **22×54 px**, `#333333`, radius **6 px**, white 8 px chevron (inline SVG), flush 5 px inside the right end.
  - Label tab: `span.tj-btn__flag` above the top-left edge: `#C2612C`, white Source Sans 3 700 .75rem, padding 3px 8px, radius 6px 6px 0 0, top −22 px, left 0. Text "**Early access · 24 sites**". It is part of the link (in markup), not CSS `content`.
  - Hover: border `#6E675F`; the arrow tab slides **6 px right** in **.34 s `cubic-bezier(.165,.84,.44,1)`** (RT(g)). Focus-visible: 2 px `#C2612C` outline, offset 3 px.
  - Links: on Home it points to `#early-access`; on every inner page to `/early-access/`.
  - Header version: same button scaled to height 48, arrow tab 18×38, no label tab.
- **Do not dilute**: never a pill, never filled colour, never an outline circle-arrow. The dark square tab must sit **inside** the white button, and the label tab must sit on the top-left edge. One CTA text only, everywhere.
- **Inner continuation**: About, Checks, How it works, Questions, Updates (end of each page) and the header on all pages. Early access uses it as the section anchor at the top.

### T3: Tick-square sheet with dotted rows (Kintone intro check list + awards sheet; RT(d), RT(f); `ref/scroll-kt-circles-after.png` y 880, `ref/scroll-kt-awards-sheet.png`)
- **Reference**: orange square check marks (18 px, r4, white tick) before benefit lines; a grey r24 sheet with three columns divided by 1 px dotted vertical lines; dark `#333` speech-bubble chips with a tail inside a pale r16 panel.
- **Ours** (`tj-sheet`):
  - Sheet: `#FFFFFF`, radius **16 px**, no border, no shadow, padding 56px 64px, on the stone ground.
  - Row: 18 px tick square `#C2612C`, radius 4, white 10 px tick (inline SVG), 16 px gap, text Source Sans 3 400 1rem/1.7; rows separated by **1 px dotted `#B9AFA3`**; row padding 16px 0.
  - Columns inside a sheet are divided by **1 px dotted vertical `#B9AFA3` lines** (awards sheet).
  - Grey variant (`tj-sheet--grey`): `#F3F3F3`, radius **24 px** (Questions).
  - Question chips (`tj-chip`): `#333333`, radius 8, white Source Sans 3 700 .9375rem, padding 14px 18px, a 10 px triangle tail at the bottom-right (inline SVG). Placed 3 in a row inside a grey r24 sheet with a `#B9AFA3` quarter-disc (120 px) in its top-right corner.
  - Slash caption "\ … /" above sheets: two 2 px × 18 px `#2A2521` strokes rotated ±25° as inline SVG either side of a short caption (Source Sans 3 700 1.125rem). Text in markup.
- **Do not dilute**: squares not circles, rust not grey; dotted (not solid) dividers; the sheet is white on stone with a real 16 px radius.
- **Inner continuation**: Checks (all 12 checks in 6 dotted groups), How it works (each step's tick rows), Early access (what the pilot includes + terms), About (what we believe, 5 rows), Questions (chips + grey sheet).

Secondary (Jobcan, https://jobcan.ne.jp/; `ref/scroll-jc-tabs-bar.png`): the **role tab heads** on Home §6. Not counted as a signature.

---

## 2. Key visual concept

### (1) Reference first screen: concept, story, signature motion
Kintone opens on a **cream page with a huge flat amber circle segment rising from the bottom**, a pale quarter-disc and a small amber disc at the top left, a heavy short headline ("everyone can use it"), four short lead lines and **one white arrow-tab button with a label tab**. A white header slab is docked at the top with one round corner. The story is "**a work app so plain and friendly that everyone on the team can use it**"; the flat people stand on yellow plinths and circles. The signature motion: **circles and arcs drift upward at different speeds as you scroll** (scrubbed parallax), and the next section slides over the arc.

### (2) Our translation (same idea, the plan's composition, same image type: real photography, high-key)
The factory version of "everyone can use it" is **the start of a shift**: the same list, held at chest height by a supervisor on a bright plant floor, before the first part runs. The story becomes "**every shift starts from the same list, simple enough for anyone on the line**".
- The plan forces **split-photo-right / on-solid-panel / stats-row**: the headline sits on a solid `#6E675F` panel on the left; the photo is on the right.
- Kintone's amber arc becomes our `#6E675F` arc rising from the hero foot. It joins the left panel, so panel and arc read as one big flat shape, and the **photograph stands on the arc** the way Kintone's figures stand on their circles.
- Kintone's flat people become one high-key photograph: P01, a supervisor holding a tablet at chest height with machines receding behind.
- The discs stay (184 px tint, 60 px rust) at the photo's top-left corner, and the white arrow-tab button with its label tab is the only action.
- The motion is the same: the arc and the discs drift at different speeds on scroll (`sp-parallax`).

### (3) KV checklist (all on the home first screen at 1440×900 and visible)
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Cream page ground | Stone `#F6F1E8` ground behind the photo | hero right half, x 800–1440 | none | — |
| 2 | Giant amber circle segment from the foot | `#6E675F` 4120 px circle, rim at y 720 (x 1040) → 760 (x 1440), joined to the solid left panel | hero foot, full width | `sp-parallax` `--sp-par: 8%` (mobile 6 %) | — |
| 3 | Small discs near the top-left | 184 px `#B9AFA3` disc behind the photo's top-left corner; 60 px `#C2612C` disc in front, overlapping the corner | disc 1 x 776–960, y 116–300; disc 2 x 846–906, y 300–360 | each its own `sp-parallax` wrapper, 12 % / 6 % | — |
| 4 | Heavy short headline + 4 lead lines | Outfit 700 **4.5rem** "Start every shift from the same list." + 3-line lead, white on the panel | panel x 120–720, h1 y ≈ 236–436 | none (no reveal in the hero) | — |
| 5 | White arrow-tab button with label tab | T2 "Ask for early access" + flag "Early access · 24 sites" | panel, x 120, y 604–670 | arrow tab slides 6 px on hover | — |
| 6 | Flat people standing on a circle / plinth | **P01**: high-key photo of a supervisor holding a tablet at chest height, machines receding behind, standing on the arc | x 872–1312, y 150–700 (4:5, 440×550), r16; foot overlaps the arc rim by 20 px | none on the photo (the arc behind it moves) | **P01** |
| 7 | (plan) stats-row at the foot | 4 figures in a hairline row on the arc colour | x 120–1320, y 780–872 | none (no sp-count in the hero) | — |
All images in this table are listed in §6 (P01).

---

## 3. Home page

### First-screen composition (1440×900)
**hero_composition = split-photo-right · hero_text = on-solid-panel · hero_footer = stats-row · hero_fingerprint = split-photo-right/on-solid-panel/stats-row**
- **Header slab** (`tj-header`, borrowed from Kintone's docked slab, RT(d)): white `#FFFFFF`, x 10–1440, y 0–96, only the **bottom-left corner round 48 px**, shadow `0 2px 4px rgba(0,0,0,.08)` (the only shadow in the theme), sticky top 0.
  - Upper row (y 14–36): plain text "Spring 2027 pilot · 24 sites" and the language switcher, Source Sans 3 400 .8125rem `#2A2521`, right-aligned at x 1100. Not a menu.
  - Main row (y 44–84): wordmark at x 40; the **single menu** (in-page anchors) Source Sans 3 700 1rem `#2A2521`, gap 32 px: Checks · Opening a shift · Who it's for · Terms · Questions; then the compact T2 button (48 px) at the right, x ≈ 1150–1400, with a 1 px dotted `#B9AFA3` vertical rule (40 px) before it (RT(f) dotted divider).
  - On inner pages the anchors are `/#checks` etc.
- **split-photo-right, how**:
  - Hero `tj-hero` y 0–900 (the header slab overlays its top 96 px), full width, `overflow: clip`, ground `#F6F1E8`.
  - **Solid panel** `tj-hero__panel`: x 0–800 (55.5 %), y 0–900, `#6E675F`, square corners; it carries all hero text. Its bottom merges into the T1 arc.
  - **Arc**: `tj-hero__arcwrap sp-parallax` absolute x 0–1440, y 600–900, `--sp-par: 8%`; its `.sp-parallax__layer` holds the 4120 px `#6E675F` circle (centre x 1040, top y 720 in hero coordinates).
  - **Photo** `tj-hero__photo`: figure absolute at x 872–1312, y 150–700 (4:5, 440×550), radius **16 px**, `object-fit: cover`, `object-position: 50% 40%`, z-index above the arc, so its foot overlaps the rim (the photo stands on the arc). It sits on the stone ground, not on the panel. The photo itself is static.
  - **Discs**: wrapper 1 (`sp-parallax`, `--sp-par: 12%`) x 776–960, y 116–300, holds the 184 px `#B9AFA3` disc, z-index below the photo. Wrapper 2 (`--sp-par: 6%`) x 846–906, y 300–360, holds the 60 px `#C2612C` disc, z-index above the photo.
  - Not full-bleed. No text on the photo.
- **on-solid-panel, how** (all on `#6E675F`, left-aligned at x 120, max-width 600):
  - Eyebrow (y 176): 30 px `#F6F1E8` dot disc + "Shift-start checklist for factory floors", Source Sans 3 700 1rem `#F6F1E8`.
  - h1 (y ≈ 236–436): Outfit 700 **4.5rem / 1.12**, ls −.01em, `#FFFFFF`, 3 lines: "Start every shift / from the same / list."
  - Lead (y ≈ 470–568): Source Sans 3 600 1.125rem / 1.83, `#FFFFFF`, 3 lines, ~34 words: "Tejun Check puts one shift-start list on a tablet at the line. Twelve checks, about four minutes, the same every shift. Anything not OK goes to maintenance with a photo before the first part runs."
  - T2 button (y 604–670, flag at y 582): "Ask for early access" → `#early-access`.
  - Text is in a non-moving layer (z-index 3), never inside a parallax layer.
- **stats-row, how** (`tj-stats`):
  - x 120–1320, y 780–872, on the arc colour `#6E675F`; 1 px `rgba(255,255,255,.28)` rule on top; 4 equal cells separated by 1 px dotted `rgba(255,255,255,.4)` vertical lines (T3 dotted divider).
  - Each cell: figure Outfit 700 2.25rem `#FFFFFF`, tabular, over a label Source Sans 3 400 .875rem `#F6F1E8`:
    1. "12" / "checks on the default list"
    2. "≈ 4 min" / "to open a line"
    3. "6" / "check groups, one sheet"
    4. "5" / "languages on the floor"
  - The right two cells sit over the arc under the photo; the photo foot (y 700) never touches the row (80 px gap).
  - No links, no inputs.
- Saturated share: the 60 px rust disc + the label tab (≈ 190×22) + small rust in P01 ≈ **1–3 %** (cap 15 % via `check-first-screen.py --max 15`; target ≤ 8 %). `#6E675F` has HSV S 0.14 and `#B9AFA3` 0.12; neither counts.
- No table, no form, no search, no giant centred text in the first screen.
- **Mobile 390 × 844**:
  - Header slab 64 px (bottom-left radius 32), wordmark + "Menu" button (text label in markup); the compact CTA moves into the menu panel.
  - Panel in flow, `#6E675F`, padding 32px 20px 40px: eyebrow, h1 **2.75rem / 1.12** (4 lines), lead 1rem, T2 button full width (flag stays on its top-left edge, in flow with margin-top 22 px).
  - Photo in flow on the stone ground: width 310 px centred, 4:5, r16, margin-top 32 px; the 60 px disc sits on its top-left corner (decor only).
  - Arc: an in-flow `sp-parallax` wrapper (390×140, `--sp-par: 6%`) pulled up under the photo foot (`margin-top: -60px`, z-index below the photo).
  - Stats row in flow on `#6E675F`: 2×2 grid with dotted lines; figures 1.75rem.
  - **No vertical text; no absolutely positioned labels over text.**

### Block order (header slab → split hero on solid panel + stats → why one list on the arc seam → checks sheet → opening a shift (3 prose cards) → parallax floor band → who it's for (role tabs + awards-style sheet) → early-access terms → pilot notes → questions (chips) → early access on the giant arc → footer)
| § | Block (anchor) | Purpose | Layout & images | Copy |
|---|---|---|---|---|
| 0 | Header slab | anchors + the one CTA | — | menu labels |
| 1 | Hero (KV) | split + panel + stats | P01, arc, discs | h1 7 words, lead 34, stats 16 |
| 2 | "Why one list" (`#why`) | the narrative: why the shift starts from the same list | Top: 160 px `#6E675F` band with the stone T1 arc rising into it. Then stone. Container 1200: **left 640 px column**: eyebrow dot + "Why one list", h2 Outfit 700 3.25rem, 3 paragraphs. **Right 440 px**: P04 in a white-rim frame (6 px white border, r8, 4:5, 440×550) with a 60 px rust disc overlapping its top-right corner (RT(e) photo with disc). `sp-reveal--up` on the column and the figure | **3 paragraphs × 55–65 words**: the night shift that started from memory; why a list that never changes is the point; what happens to a "not OK" |
| 3 | "What the list checks" (`#checks`) | the 6 groups / 12 checks | Stone ground. Slash caption "\ 12 checks, one sheet /" centred, then h2. **T3 sheet** 1200 wide: left 2 columns of 3 groups each (group title Outfit 700 1.375rem + 2 tick rows), divided by a dotted vertical line; right 360 px P05 3:2 → 360×240 r8 at the top, with a 2-line caption under it. `sp-reveal--up` on the sheet, `sp-stagger` on the group list | 6 × 25 words |
| 4 | "How a shift is opened" (`#opening`) | the 3 steps | White band `#FFFFFF`. h2 left, 1 intro line. **3 prose cards** in 1200, gap 10 (RT(c)), each: white, r8, 1 px `#D6D5D5`; photo 3:2 at the top (r8 8 0 0); a 40 px `#6E675F` disc holding the step number in white Outfit 700; h3 Outfit 700 1.375rem; 2 sentences. Under the row: T2 button. `sp-stagger` + `sp-reveal--up` on cards. Not a grid of 6, no connector lines, no timeline | P06, P07, P08; 3 × 40 words |
| 5 | Floor band (parallax) | breathing room: the floor before the first part | **Full-bleed** Cover `tj-band sp-parallax`, 1440×560 (mobile 390×300), P09 as the Cover background, `--sp-par: 10%` (mobile 6 %), no overlay tint. A white r16 card (360 px, padding 28 px) at bottom 48 / left 120, **outside the moving layer** (Cover inner container): slash caption "\ 05:58, line 3 /" + 1 sentence "The machines are still. The list is already open." | P09; 15 words |
| 6 | "Who it's for" (`#roles`) | 3 roles | Stone. h2 centred. **Role tab heads** (Jobcan): 3 heads 393×96 in a row, gap 10; the first "Shift supervisor · opens the shift" is solid `#6E675F` with white text and a 10 px downward pointer (inline SVG triangle) into the sheet; the other two are white with 1 px `#D6D5D5`. Under them **one white r16 T3 sheet** with 3 columns divided by dotted vertical lines (awards sheet): each column P10 / P11 / P12 3:2 r8 + 3 tick rows of what that role gets. `sp-reveal--up` on the sheet | P10, P11, P12; 3 × 30 words |
| 7 | "Early-access terms" (`#terms`) | the 6 prices (§0) | Stone. h2 + 1 line. **T3 sheet full container width (1200)**: the 6-row table (item / price) at 100 % of the sheet, dotted `#B9AFA3` row rules, head row Source Sans 3 700 .875rem caps ls .06em `#5E5852`. Price column `white-space: nowrap; text-align: right; width: 9rem`, Outfit 600 1.25rem tabular-nums. Under the table 2 tick rows: "Unlimited supervisors per line" · "No contract during the pilot; stop at any time". **No reveal** on the sheet or table | 6 rows + 25 words |
| 8 | "Notes from the pilot" (`#notes`) | 3 posts | White band. 3 cards in 1200, gap 10: white, r8, 1 px `#D6D5D5`; photo 3:2; date + category (Source Sans 3 700 .8125rem `#C2612C`); h3 Outfit 700 1.25rem; 20-word excerpt; "Read the note →". `sp-stagger` + `sp-reveal--up` | P13, P14, P15; 3 × 20 words |
| 9 | "Questions" (`#questions`) | 6 FAQs | Stone. **Grey r24 sheet** `#F3F3F3` 1200 with the 120 px `#B9AFA3` quarter-disc top-right: slash caption "\ Asked most often /", **3 dark chips** (anchors to #q1–#q3), then 6 `details` rows with dotted rules, + / − inline SVG, Source Sans 3 700 1.0625rem questions. No reveal on `details` | 6 × 35 words |
| 10 | "Ask for early access" (`#early-access`) | the single conversion | The **giant `#6E675F` arc** rises from the stone (rim 160 px above content, `sp-parallax` 8 %). On the arc colour, container 960: h2 Outfit 700 3.25rem white "One list. Every shift. Starting March." + 2 lines white; left column 3 tick rows (white tick squares on rust); right column the **newsletter slot** (§10, dark tokens), its submit reads the CTA text "Ask for early access"; under it a plain text link "Read the full terms →" `/early-access/` (no second T2 button). No reveal | 45 words |
| 11 | Footer | address, hours, links to inner pages (About, Checks, How it works, Early access, Updates, Questions, Contact, Privacy, Terms), "↑ Top" | continues on `#6E675F` (as Kintone's amber footer), text `#FFFFFF`/`#F6F1E8`, 1 px `rgba(255,255,255,.28)` rule; wordmark in white | — |
Home photos: **P01, P04–P15 = 13 unique positions** visible in `?sp-static` (≥ 8 ✔, no repeats on the page).
Word count: lead 34 + §2 180 + §3 150 + §4 130 + §5 15 + §6 90 + §7 30 + §8 60 + §9 210 + §10 45 ≈ **940 words** (≥ 250 ✔). §2 alone has 3 narrative paragraphs ≥ 55 words ✔.

### Comparison with the most recent themes (must not match)
| Theme | Home order |
|---|---|
| Tanmono Fabrics | hero photo window + product card row → tile mosaic → how a length is cut → who we cut for → price per metre → counter → journal → newsletter |
| Keisan Actuaries | strip hero with frosted shelf → lede (5/7) → client-type rows → brief → wedge band → fees → people → notes → aurora request panel |
| Shako Training | two-tier header → split hero + logo row → intake bar → intro → sticky-media timeline → numbers strip → courses row → parallax yard → fees → stories + notices → newsletter → visit |
| Kumori Layover | two-tier header + reserve cell → diagonal-split hero, notice card, booking bar → copy column → crew rows → booking rows → cross-fade slider → shuttle parallax → rates → stories → roster notes → slate close |
| **Tejun Check** | **docked header slab → split hero on solid panel standing on a giant arc + stats row → arc seam narrative + framed photo → tick-square checks sheet → 3 prose step cards → full-bleed floor parallax → role tabs into a 3-column dotted sheet → terms sheet → pilot notes → dark question chips in a grey r24 sheet → conversion on a giant arc** |

Why it differs:
- No other recent home uses **flat giant circle arcs** as section seams, an arrow-tab button, or tick-square sheets.
- Shako also has a split hero, but with a logo row and an intake bar; ours stands the photo on an arc over a stats row, and there is no timeline, no slider, no notice bar, no tile mosaic, no wedge band.
- Kumori's hero is a diagonal seam with a booking bar; ours is a straight split with a curved arc foot.
- The price list is not directly after a band (§6 roles sit between the parallax band and the terms).
- It is a landing: one repeated CTA, anchor menu, one page that converts.

---

## 4. Inner pages (10 pages + Updates + 3 posts)
Every page has:
- The header slab (anchors point to `/#…`; the T2 CTA → `/early-access/`).
- A **page head** (`tj-pagehead`): `#6E675F` panel 1440×420 (mobile auto), h1 left (Outfit 700 **4.25rem** → 2.5rem, white), a 1-line lead, and on the right a 3:2 photo 480×320 r16 standing on the stone T1 arc that rises at the head's foot (arc `sp-parallax` 6 %; 60 px rust disc on the rim).
- The footer on `#6E675F`.
| Page (slug) | Core content | Images | Signatures |
|---|---|---|---|
| About (`about`) | 2024 story; Mira's founding note (3 paragraphs: nine years of night shifts, the clipboard that was never the same twice, building the list with Lena); "what we believe" (5 tick rows); the 7 people as dotted-rule rows (name, role, 25-word note; no team grid); a **daily routine** of the studio ("a day at Tejun Check": 08:00 requests, 10:00 list reviews, afternoons on pilot floors) | head P16; Mira row P02 crop 3:2 240 px | T1 head, T3 belief sheet, T2 end CTA |
| Checks (`checks`) | the 6 groups with both checks each and why each check exists (60 words per group); how a not-OK is flagged; how sites add their own checks (max 20 per list) | head P05 crop; P07 inside the Fluids group | T1, **T3 full 12-check sheet**, T2 |
| How it works (`how-it-works`) | the 3 steps, longer, each as a section with a T3 tick list; offline mode (lists open without Wi-Fi, sync later); handover notes; what the plant manager sees | head P03; step photos P06, P08 | T1, T3 ×3, T2 |
| Early access (`early-access`, **newsletter** page code) | who the pilot is for (sites with 1–3 lines and shift work); what the pilot includes (T3 sheet, 6 rows); the full 6-item terms table (§0); the **newsletter slot** (§10); what happens after you send it (Carla answers within 2 working days) | head P17 | T1, T3 terms sheet, T2 flag at top |
| Updates (`updates`, role posts, empty content) | posts as r8 cards 3 across (as Home §8) | featured images | T1 head (no photo), T2 end CTA |
| Questions (`questions`) | 12 Q&As in 3 groups (The list · The pilot · Data and languages), grey r24 sheet + dark chips as group index; repeats the terms table in "The pilot" | head P02 | T1, T3 chips/grey sheet, T2 |
| Contact (`contact`) | general enquiries, studio address and hours, `hello@` address, **contact form slot** (§10) | head P18 | T1 |
| Privacy (`privacy`) | plain privacy text (what the request form collects, retention 12 months, no tracking pixels) | none | T1 head (no photo) |
| Terms (`terms`) | pilot terms in plain language; pilot free for 90 days; stop at any time; export; no liability for site safety decisions (the list supports, it does not replace, site safety rules) | none | T1 head (no photo) |
| Thanks (`thanks`) | post-signup page: "If your email went out, Carla will answer within 2 working days." Links back to Checks and Updates | P15 crop 3:2 | T1 head, T2 to /checks/ ("Read the 12 checks") |
| Post "Early access opens for the spring 2027 cohort" | category Updates; tags early-access, pilot | featured P15 | — |
| Post "Check 9 on the night shift" | category Pilot notes; tags fluids, night-shift | featured P13 | — |
| Post "One list, two languages" | category Pilot notes; tags languages, handover | featured P14 | — |
No photo repeats within a page.

Signature coverage on inner pages:
- T1 arc page head: all 10 pages.
- T2 button: About, Checks, How it works, Questions, Updates, Thanks, Early access (7).
- T3 sheet: About, Checks, How it works, Early access, Questions (5) ✔.
Demo `screens`: news → updates, newsletter → early-access, contact → contact, about → about, article → the launch post, category / tag → the launch post's.
Footer holds the inner-page links (landing rule: inner pages reachable from the footer).

---

## 5. Colour and type

### Colour (RT(a) relations; the main colour from the row, reason below)
| Token (theme.json slug) | Hex | Share (page / first screen) | Source |
|---|---|---|---|
| `base` white | #FFFFFF | ≈ 15 % / ≈ 8 % (header slab, sheets, cards) | RT(a) white |
| `stone` ground | #F6F1E8 | ≈ 50 % / ≈ 30 % | RT(a) ground #FFF5E1 role, neutralised (see below) |
| `sabi` main | #6E675F | ≈ 25 % / ≈ 58 % (panel + arc, low chroma S 0.14) | row hex; RT(a) main #FFBF00 role |
| `tint` | #B9AFA3 | ≈ 3 % (big disc, dotted rules, quarter-disc) | RT(a) secondary #FFDB4F role |
| `rust` accent | #C2612C | < 2 % (tick squares, small discs, label tab, dates) | RT(a) accent #FF8C00 role |
| `ink` | #2A2521 | text on light | RT(a) #231200 (warm near-black, kept) |
| `chip` | #333333 | < 1 % (arrow tab, question chips) | RT(a) #333333 exact |
| `line` | #D6D5D5 | card / button borders | RT(a) #D6D5D5 exact |
| `grey-sheet` | #F3F3F3 | Questions sheet | RT(a) #F3F3F3 exact |
| `muted` | #5E5852 | captions, table head (6.3:1 on stone) | sabi −8 % L |
- **Why the main colour is not Kintone's amber**: the row fixes palette "sabi-iro" (rust grey) #6E675F ("quiet palette"), and the plan's on-solid-panel split puts ≈ 58 % of the first screen in the main colour. With #FFBF00 the first screen would be > 50 % saturated (cap 15 %). So the rust-grey takes **exactly amber's roles** (panel, giant arcs, footer), and the ground follows from it: Kintone's cream #FFF5E1 is too yellow next to a grey-brown (and cream is to be avoided), so it becomes a pale warm stone. Black, chip grey, line grey, sheet grey and white are Kintone's codes as is.
- Contrast: white on #6E675F 5.6:1; ink on stone 13.6:1; white on #C2612C 4.9:1; white on #333 12.6:1.
- **First-screen saturated share: target ≤ 8 %, hard cap 15 %** (row: never above 30 %).

### Type (font_direction **sans**)
Fonts load only through theme.json `fontFamilies` + `fontFace` (woff2 in `assets/fonts/`, OFL, listed in theme-meta `fonts[].files` with `licenseFile`, family names in readme.txt), so the editor and the front end match. style.css uses `:lang(`, so copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once` it in functions.php.
- `outfit`: Outfit 600, 700 (Latin, Latin-ext; variable file allowed). Display, headings, figures, numbers, prices. RT(b) heavy rounded headings → geometric sans.
- `source-sans-3`: Source Sans 3 400, 600, 700 (Latin, Latin-ext). Body, nav, labels, table, buttons, forms.
- `noto-sans-tc`: Noto Sans TC 500, 700, zh-TW subset of every zh-TW demo string (Hokuto / Hada substitute subsetting method; the broken subset script is not used).
- `noto-sans-jp`: Noto Sans JP 500, 700, ja subset, same method. (RT(b) Kintone uses Noto Sans JP.)

Stacks:
- Latin display `Outfit, "Helvetica Neue", Arial, sans-serif`. Latin body `"Source Sans 3", "Helvetica Neue", Arial, sans-serif`.
- `:root:lang(zh-TW)`:
  - display `Outfit, "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`
  - body `"Source Sans 3", "PingFang TC", "Microsoft JhengHei", sans-serif` (no bundled TC/JP in body, per the repo contract)
- `:root:lang(ja)`:
  - display `Outfit, "Noto Sans JP", "Hiragino Sans", "Hiragino Kaku Gothic ProN", "Yu Gothic", sans-serif`
  - body `"Source Sans 3", "Hiragino Sans", "Hiragino Kaku Gothic ProN", "Yu Gothic", Meiryo, sans-serif`
- Sans (gothic / hei) only; no Mincho / Ming anywhere.
- CJK headings weight 700; sizes ×0.75 of Latin (h1 ≥ 3.25rem); body line-height **1.85**, ls .05em (RT(b) 0.05em).
- fr / de: `hyphens: auto` on body, h2, h3 (h1 `manual`).

| Role | Font / weight | Desktop → mobile | Line-height | Tracking | Source |
|---|---|---|---|---|---|
| hero h1 | Outfit 700 | **4.5rem (72 px)** → 2.75rem | 1.12 | −.01em | RT(b) 64 px / 800; row ≥ 4.25rem |
| inner h1 | Outfit 700 | **4.25rem** → 2.5rem | 1.15 | −.01em | |
| h2 section | Outfit 700 | **3.25rem (52 px)** → 2rem | 1.44 | .02em | RT(b) 52 / 75 / 700 |
| sub-head | Outfit 700 | 2rem → 1.5rem | 1.6 | .02em | RT(b) 32 / 51 |
| h3 card | Outfit 700 | **1.375rem (22 px)** → 1.25rem | 1.2 | .02em | RT(b) 22 / 26 / 800 |
| stats figure | Outfit 700 tabular | 2.25rem → 1.75rem | 1 | 0 | |
| lead | Source Sans 3 600 | **1.125rem (18 px)** → 1rem | 1.83 | .02em | RT(b) 18 / 33 / 700 |
| eyebrow (with 30 px dot) | Source Sans 3 700 | 1rem | 1.4 | .02em | RT(b) 16 / 700 |
| nav | Source Sans 3 700 | 1rem | 1 | .02em | |
| body | Source Sans 3 400 | **1rem (16 px)** | **1.6875 (27 px)** | .02em (CJK .05em) | RT(b) 16 / 27 / .05em |
| button | Source Sans 3 700 | 1.0625rem | 1 | .02em | |
| table cell / price | Source Sans 3 400 1rem / Outfit 600 1.25rem | | 1.6 | 0 | |
theme.json fontSizes: `small` .875rem · `medium` 1rem · `large` 1.375rem · `x-large` clamp(1.5rem, 1.1rem + 1.4vw, 2rem) · `xx-large` clamp(2rem, 1.2rem + 2.6vw, 3.25rem) · `huge` clamp(2.75rem, 1.2rem + 4.6vw, **4.5rem**); inner h1 uses clamp(2.5rem, 1.2rem + 4.2vw, 4.25rem).

Spacing (RT(c)):
- Container **1200 px** (x 120–1320); wide panels 1280 (sheets may use 1200).
- Section padding top **100 / 137 / 160 px** (plain / after a seam / before the close); bottoms 100 px, except sections followed by a rising arc, which get +160 px.
- Card gap **10 px** (RT(c) 4-up gap 10); sheet column gap 64 px with the dotted line centred.
Radius (RT(d)): buttons / cards / photo frames **8**, arrow tab **6**, tick square 4, sheets **16**, grey sheet **24**, hero and page-head photos 16, header slab bottom-left **48**.
Borders: 1 px `#D6D5D5` (cards, buttons); dotted 1 px `#B9AFA3` (sheet rows and column dividers). Shadow only on the header slab.

---

## 6. Photos (18, Grok, one at a time; read every one; redo any with text, logos, readable screens, floor lettering, bad hands/faces)
**IMAGERY = photo** (stage-a): real photography, high-key. Kintone's flat people on circles become photographs standing on the same flat colour fields (arcs, discs). We do not draw illustrations.

**STYLE** (one string for the whole theme, `IMAGE_STYLE`):
`High-key documentary photograph, bright modern light-industrial factory floor under white skylights and even daylight LED light, pale polished concrete floor, light grey machines with warm-grey panels, soft low-contrast shadows, airy white, stone and warm-grey palette with small touches of muted rust, natural skin tones, factual eye-level framing, 35mm lens, calm candid working moment, uncluttered, international diverse workers in plain grey or charcoal workwear and plain light-grey safety vests without logos, clear safety glasses, tablet screens turned away or showing only soft blank light, no Japanese elements, no text, no letters, no numbers, no signage, no floor lettering, no labels, no brands, no logos, photorealistic, subtle film grain`

| # | Subject / composition | Ratio / size | Used on (page § block) |
|---|---|---|---|
| P01 ★ | Shift supervisor (woman, 40s, grey workwear, light-grey vest, safety glasses pushed up, ear defenders round the neck) standing on a bright plant floor, holding a rugged tablet **at chest height** with both hands, screen facing her; a **row of machines recedes** behind her to the left under skylights; she fills the centre, head at the top third | 4:5, 1600×2000 | Home §1 hero |
| P02 | Mira (woman, 50s) at a workbench in a bright studio, a tablet and a stack of blank paper checklists, safety glasses on the bench | 3:2, 1500×1000 | Questions head; About Mira row |
| P03 | A tablet in a wall mount beside a blank line board at shift change; two hands reaching for it | 3:2, 1500×1000 | How it works head |
| P04 ★ | Close: a gloved hand tapping a tablet held at an angle (screen only soft light), machine guard blurred behind | 4:5, 1000×1250 | Home §2 framed photo |
| P05 ★ | Operator's hand checking a machine guard latch beside a red-and-yellow emergency stop button (no text), bright | 3:2, 1500×1000 | Home §3 sheet; Checks head |
| P06 ★ | Supervisor lifting a tablet from a charging dock on a pale line board at 06:00, empty aisle behind | 3:2, 1200×800 | Home §4 card 1; How it works step 1 |
| P07 ★ | Operator crouching to check an oil sight glass on a machine base, tablet in the other hand | 3:2, 1200×800 | Home §4 card 2; Checks Fluids group |
| P08 ★ | Two supervisors at the line at shift change, one handing the tablet to the other, light smiles | 3:2, 1200×800 | Home §4 card 3; How it works step 3 |
| P09 ★ | Wide plant floor at dawn, very bright, long row of machines receding along a clean aisle with plain painted lane lines (no lettering), one small figure with a tablet far away | 2.57:1, 2000×778 | Home §5 parallax band |
| P10 ★ | Shift supervisor at the start of a line, tablet at chest height, looking along the machines | 3:2, 1200×800 | Home §6 column 1 |
| P11 ★ | Maintenance technician with a tool cart reading a flagged item on a tablet beside an open machine panel | 3:2, 1200×800 | Home §6 column 2 |
| P12 ★ | Plant manager on a bright mezzanine walkway overlooking the floor, tablet in hand | 3:2, 1200×800 | Home §6 column 3 |
| P13 ★ | Night shift, still bright overhead light: an operator kneeling with a small torch looking under a press at a coolant puddle | 3:2, 1200×800 | Home §8 card 1; post "Check 9" featured |
| P14 ★ | Two operators reading the same tablet together at a station, one pointing | 3:2, 1200×800 | Home §8 card 2; post "One list" featured |
| P15 ★ | Morning briefing: five workers in a loose half-circle in front of a line, a supervisor with a tablet speaking | 3:2, 1200×800 | Home §8 card 3; launch post featured; Thanks |
| P16 | The team (4 people) in a bright studio around a long table with tablets and wall-mount kits | 3:2, 1500×1000 | About head |
| P17 | A rugged tablet kit in a wall mount with a charging dock on a pale wall at a line, a plain grey carry case on a shelf below | 3:2, 1500×1000 | Early access head |
| P18 | Carla at a bright desk with a headset and a laptop (screen away), window light | 3:2, 1500×1000 | Contact head |
★ = home (13). Total **18 unique**; 0 cut-outs; each ≤ 300 KB webp, ≤ 2000 px. No photo repeats within one page.

---

## 7. Motion and scroll (sp-scroll; 3 effects from the stage-a candidates)
Copy `pipeline/assets/sp-scroll/` unchanged to `assets/`. JS in head, not deferred; CSS also as editor style. Only `sp-*` classes; no scroll listeners, GSAP, AOS, Lenis or jQuery.
| Effect | sp-* | Where | Reference trigger / time / easing | Ours |
|---|---|---|---|---|
| Parallax | `sp-parallax` | §7.1 | Kintone circles drift up, ScrollTrigger scrub 1.2–1.4, "top bottom" → "bottom top", −80 / −150 px (mobile −40), linear | see 7.1 |
| Rise once | `sp-reveal sp-reveal--up` | Home §2 column + figure, §3 sheet, §4 cards, §6 sheet, §8 cards; inner: sheets, rows, cards | Kintone AI panel: once at "top center", 0.34 s, delay 0.2 s, `cubic-bezier(.25,.46,.45,.94)`, ~12 px | `--sp-dist: 12px; --sp-dur: .34s`; `.tj-site .sp-reveal { transition-timing-function: cubic-bezier(.25,.46,.45,.94); transition-delay: .2s }` (stagger children keep sp-scroll's own delays) |
| Stagger | `sp-stagger` (parent) | §3 group list, §4 cards, §8 cards; inner T3 rows, people rows | Kintone list items, 0.34 s, step 0.1 s | sp-scroll's built-in .12 s step (do not rewrite) |
- **Not** on: the hero (h1, panel, photo, button, stats), the header, the terms table / §7 sheet, forms and §10, FAQ `details`, legal pages.
- Not used: sp-count, sp-marquee, zoom, wipe, mask. Max 3 effects per page.
- Hover: arrow tab 6 px, .34 s `cubic-bezier(.165,.84,.44,1)`; cards border → `#6E675F`, .28 s `cubic-bezier(.25,.46,.45,.94)` with `transition-delay: 0s` (RT(g)).

### 7.1 Parallax (required)
| Where | Structure | Moving layer | Foreground (outside the layer) | `--sp-par` desktop / mobile | Reference motion |
|---|---|---|---|---|---|
| **Hero arc** (primary) | `tj-hero__arcwrap sp-parallax` (absolute, 1440×300 at the hero foot) > `.sp-parallax__layer` (the 4120 px circle) | the `#6E675F` arc | panel text, P01, stats row are siblings | **8 % / 6 %** | Kintone hero arc drifting up (scrub) |
| Hero discs | two separate `sp-parallax` wrappers, each > `.sp-parallax__layer` disc | 184 px tint disc; 60 px rust disc | — | **12 %** and **6 %** / 8 % and 4 % | Kintone small discs at −150 vs −80 px (different speeds) |
| **Floor band** (home §5) | Cover `tj-band sp-parallax` with P09 as `.wp-block-cover__image-background` | P09 | the white caption card in the Cover inner container | **10 % / 6 %** | same drift, on a photograph |
| §2 seam arc and §10 close arc | wrapper `sp-parallax` > layer circle | stone arc / sabi arc | section content | 8 % / 6 % | Kintone seams |
| Inner page heads | arc wrapper at the head foot | stone arc + rim disc | h1, photo | 6 % / 4 % | same |
- Parallax is kept on mobile. Reduced motion, `?sp-static` and the editor: no movement.
- Arc layers are decor `div`s with `aria-hidden="true"`; the wrapper's `overflow: clip` must not cut text (text is never inside a wrapper).
- Acceptance: `check-parallax.mjs` on desktop + mobile (Δ ≥ 6 px, 0 under reduced motion; ≥ 3 reveals hidden before, final after; nothing transparent at the bottom).

---

## 8. Responsive rules (hard)
- **390 px first screen**: no vertical text and no absolutely positioned labels over text; panel, button, photo and stats in normal flow; header 64 px; no horizontal overflow (arcs live inside `overflow: clip` wrappers; `html, body { overflow-x: clip }`).
- **Price / terms tables at ≥ 782 px**: full container width (`width: 100%`, `table-layout: fixed`; the sheet is 1200 at 1280+, container width between).
  - Price column `white-space: nowrap; text-align: right; width: 9rem`, never clipped (check at 800 and 1280). `figure.wp-block-table { overflow: visible }` at ≥ 782.
- **< 782 px, every table stacks**: each row becomes a block with a dotted `#B9AFA3` bottom rule, padding 14px 0; item on line 1, price on line 2 right-aligned and nowrap; a visible `<span class="tj-cell-label">` in the markup gives the column label (no CSS `content:`).
- §2, §6, §10 two/three-column layouts stack below 782 px, image first; §6 tab heads become a vertical list of 3 (pointer only on the first), the sheet columns stack with dotted horizontal dividers.
- §4 and §8 cards: 3 → 1 column below 782, 3 → 2 + 1 between 782 and 1023.
- Hero between 782 and 1199: panel 56 %, photo 4:5 scaled to the right column width minus 48 px; stats row 4 cells with figures 1.75rem. Below 782: the mobile spec above.
- Header: below 1024 the anchors and CTA move into the Menu panel. One top menu only.

---

## 9. Similarity to the reference (target ≈ 80 %; numbers from reference-tokens.md)
| Dimension | Reference value (token) | Tejun Check value |
|---|---|---|
| Ground | #FFF5E1 cream ≈ 62 % (RT(a)) | #F6F1E8 stone ≈ 50 % (row: brown family, cream avoided) |
| Main colour role | #FFBF00 arcs, footer ≈ 16 % first screen (RT(a)) | #6E675F panel + arcs + footer (row hex; low chroma) |
| Secondary / accent | #FFDB4F tint ≈ 3 %, #FF8C00 < 2 % (RT(a)) | #B9AFA3 ≈ 3 %, #C2612C < 2 % (same roles) |
| Ink / chips / lines / sheet | #231200, #333333, #D6D5D5, #F3F3F3 (RT(a)) | #2A2521, **#333333, #D6D5D5, #F3F3F3** |
| First-screen saturation | 16.6 % (RT(a)) | ≤ 8 % target, cap 15 % |
| Type | Roboto + Noto Sans JP, sans only (RT(b)) | Outfit / Source Sans 3 + Noto Sans TC / JP, sans only |
| Sizes | H1 64 / 800; H2 52/75/700; card 22/26/800; lead 18/33/700; body 16/27/.05em (RT(b)) | H1 72 / 700; H2 52/75/700; h3 22/26/700; lead 18/33/600; body 16/27/.02em (CJK .05em) |
| Container / panels | 1200 (x 120–1320) / 1280 (RT(c)) | 1200 (x 120–1320) / 1200 sheets |
| Section padding | 100 / 137 / 160 top, big bottoms before arcs (RT(c)) | 100 / 137 / 160, +160 before arcs |
| Card grid | 4-up 293, gap 10 (RT(c)) | 3-up 393, gap 10 |
| Header | white slab, bottom-left r≈48, inset 10, shadow 0 2 4 .08, utility row above (RT(d)) | same values; utility text + language only |
| Button | white r8, 1 px #D6D5D5, 66 tall, padding 5 5 5 20, dark tab 22×54 r6, label tab top-left (RT(d)) | identical geometry; rust label tab |
| Panels | r16 card, r24 grey sheet (RT(d)) | r16 white sheet, r24 grey sheet |
| Imagery | flat illustrated people on plinths; photo in a white-rim r8 frame with a disc (RT(e)) | high-key photos on arcs; P04 in a white-rim r8 frame with a rust disc (row: real photography) |
| Decoration | 3200–4916 px circles, 60 / 184 px discs, 30 px eyebrow dots, slash captions, dotted dividers, 18 px r4 check squares, dark tailed chips (RT(f)) | 4120 px circles, 60 / 184 px discs, 30 px dots, slash captions, dotted dividers, 18 px r4 tick squares, dark tailed chips |
| Motion | circle scrub −80 / −150 px, panel once .34 s / .2 s delay, hover .16–.34 s (RT(g)) | sp-parallax 8 % / 12 % / 6 %, reveal-up 12 px .34 s / .2 s, stagger; hover .28 / .34 s |
| Sticky bottom bar (Jobcan) | 100 px CTA bar | not used (one CTA, no fixed bar) |

---

## 10. Forms (form contract v1: `steps/form-contract-v1` exists)
Read `pipeline/assets/forms/README.md`.
- Copy `shippress-forms.php` unchanged to `inc/`, the CSS + editor JS unchanged to `assets/`; `require` it in functions.php.
- Patterns stay literal block markup with a small PHP island for `shippress_form_slot`.
- **No form on the home first screen. No `sp-reveal` on any form or its wrapper.**
- **Early access (`early-access`, newsletter page code)**: standalone, usable subscribe page. Section "Ask for a place" on a `#6E675F` panel (radius 16, padding 64 px, white text, dark tokens):
  - `shippress_form_slot( kind: newsletter, email: early@tejun-check.example, label: forms_email, submit: forms_subscribe, notice: forms_mail_notice, subject: forms_mail_subject )`.
  - Without plugins: required `type=email` field + submit (native mailto POST) + the visible notice. Never claim the request is done.
  - Recommended plugin form fields (readme only; MailPoet / MC4WP, or a dedicated CF7 / WPForms id), all with visible labels: work email*; name; site / plant (free text)*; production lines (1–3)*; shift pattern (select: 2 shifts / 3 shifts / continuous); list languages (checkboxes: en, zh-TW, ja, fr, de); consent checkbox* ("Tejun Check may email me about the pilot").
- **Home §10** (`#early-access`): the same newsletter slot on the `#6E675F` arc (dark tokens). **Footer**: link to /early-access/ only, no second form.
- **Contact (`contact`)**: `shippress_form_slot( kind: contact, fallback: … )` in a 640 px column on white. Fallback: buffered literal mailto button "**Email the team**" (`wp-element-button`, `mailto:hello@tejun-check.example?subject=<forms_contact_subject>`) plus "Opens your email app. We answer within 2 working days." Never links to /contact/. Recommended CF7 fields: name*, email*, company, subject, message*, consent*.
- Plugin order: newsletter MailPoet → MC4WP (CF7 / WPForms only with an explicit newsletter id); contact CF7 → WPForms.
- **Tokens** (style.css → theme.json presets):
  - **Light** (white / stone): `--sp-form-accent` `var(--wp--preset--color--sabi)` #6E675F; `--sp-form-on-accent` #FFFFFF; `--sp-form-radius: 8px` (RT(d)); `--sp-form-focus` #C2612C (2 px outline, offset 2 px); `--sp-form-surface` #FFFFFF; `--sp-form-text` #2A2521. Inputs 1 px #D6D5D5 (hover #6E675F), 52 px high, Source Sans 3 400 1rem; labels Source Sans 3 700 .875rem #2A2521; submit filled sabi, 52 px, hover #5E5852. Error text + border #B3261E with the message below the field; success panel #E7F0E8 / text #2F5B3A.
  - **Dark** (`.tj-dark`: home §10 arc, Early access panel, footer): surface #FFFFFF (inputs stay white like the T2 button), text #2A2521 inside inputs; labels and notice #FFFFFF; accent #FFFFFF with on-accent #2A2521 (submit white r8 with a `#333333` arrow tab, the T2 look); focus #F6F1E8 2 px; borders rgba(255,255,255,.5); error #FFD2C7; success #CFE6D3.
  - Styled states: input, textarea, select, checkbox/radio (`accent-color: #C2612C`), label, submit, focus-visible, disabled, error, success. Scoped to CF7, WPForms, MailPoet, MC4WP (+ Jetpack / `.wp-block-form`) classes and `.sp-newsletter-fallback`; no global selectors.
- **i18n semantic keys** in `inc/i18n/en.php` (extract with `L10N_SEMANTIC=1`; en / zh-TW / ja / fr / de as local rewrites):
  | Key | English |
  |---|---|
  | `forms_email` | "Work email" |
  | `forms_subscribe` | "Ask for early access" |
  | `forms_mail_notice` | "This opens your email app. Send the message to ask for a place; you are not on the pilot list yet." |
  | `forms_mail_subject` | "Early access request" |
  | `forms_contact_subject` | "Question for Tejun Check" |
  | `contact_email` | "Email the team" |
  | `forms_contact_note` | "Opens your email app. We answer within 2 working days." |
  - Verify the rendered label, button, notice and subject in all five locales.
- Validation: `form-runtime-check.php` in five locales without plugins and `repo-gates.sh forms`; real CF7 check at 390 px + desktop on light (Contact) and dark (Early access, home §10). Never submit.

---

## 11. Home acceptance checklist (stage 1, en, `?sp-static` for shots)
- [ ] **Header slab**: white, bottom-left r48, inset 10 px, shadow 0 2 4 .08; utility row (text + language); one anchor menu; compact T2 button; dotted rule before it.
- [ ] **Hero**: solid `#6E675F` panel x 0–800 carrying eyebrow, h1, lead, T2 button; P01 4:5 r16 on the right on stone, standing on the arc; not full-bleed, no text on the photo.
- [ ] **h1** Outfit 700 4.5rem, white, 3 lines; lead 18/33.
- [ ] **T1 arc** at the hero foot (4120 px circle, hard edge, same colour as the panel), 184 px tint disc + 60 px rust disc at the photo's top-left; three `sp-parallax` wrappers (8 / 12 / 6 %).
- [ ] **T2 button**: 66 px, r8, 1 px #D6D5D5, dark 22×54 r6 arrow tab inside, rust label tab "Early access · 24 sites" on the top-left edge.
- [ ] **Stats row**: 4 cells with dotted dividers on `#6E675F`, figures 12 / ≈ 4 min / 6 / 5; visible within 900 px.
- [ ] **First screen**: saturation ≤ 8 % (`check-first-screen.py --max 15` passes); no table, form or search.
- [ ] **§2**: stone arc rising into a sabi band; 3 paragraphs ≥ 55 words; P04 in a white-rim r8 frame with a rust disc.
- [ ] **§3**: white r16 T3 sheet, 6 groups / 12 tick rows with dotted rules and a dotted column divider; P05.
- [ ] **§4**: 3 prose cards (r8, 1 px #D6D5D5, gap 10) with P06–P08 and numbered discs; no grid/timeline.
- [ ] **§5**: full-bleed P09 Cover, parallax 10 %, caption card outside the moving layer.
- [ ] **§6**: 3 tab heads (first solid with pointer) over a 3-column dotted sheet with P10–P12.
- [ ] **§7**: terms table full sheet width at 800 and 1280; price column nowrap, right-aligned, not clipped; stacks at 390; prices exactly as §0; no reveal.
- [ ] **§8** 3 cards P13–P15; **§9** grey r24 sheet with dark tailed chips + 6 details rows; **§10** giant sabi arc with the newsletter slot (email + submit + notice), no reveal.
- [ ] **Images**: 13 visible home images (≥ 8), no repeats, none with text, logos or readable screens; 0 cut-outs.
- [ ] **390 px**: no overflow; no vertical or absolute labels over text; hero parts in flow.
- [ ] **Fonts**: theme.json fontFace (Outfit, Source Sans 3, Noto Sans TC / JP subsets); editor = front end; `inc/editor-lang.php` present; no serif anywhere.
- [ ] **Motion**: no reveal in the hero, table or forms; reduced motion and no-JS show everything; `check-parallax.mjs` passes desktop + mobile.
- [ ] Home ≥ 250 words (≈ 940); `auto-gates.mjs … en … 1 1` gives pass=true.
