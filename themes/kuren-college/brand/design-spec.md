# Kuren College: design spec (stage 1 spec, binding for implementation)

Row b43-3 · type **business** (education-classes; WooCommerce-compatible but not needed) · archetype **sticky-media** · nav **split** · first screen **top-bottom-halves** · hero **diagonal-split / below-photo / logo-row** · page_structure **process-timeline** · font_direction **serif** (Newsreader / Literata + Noto Serif TC / JP, Mincho) · **Imagery: photo** (stage-a `IMAGERY: photo`; documentary, high-key daylight yard photographs, our own STYLE string in §6).
Main reference: **Tadano** (https://www.tadano.co.jp/, English corporate home). No secondary reference. Tokens: `brand/reference-tokens.md`, cited below as RT(a)…RT(g). Screens: `brand/ref/tadano-first.png`, `scroll-tadano-900.png`, `scroll-tadano-1800.png`, `scroll-tadano-2700.png`.

How the implementer should picture it: **Tadano's home, re-shot in daylight on a training yard.** A wide documentary photograph with a boom running across it, a **slate wedge with a steep diagonal edge under the photo's right foot**, a **white sheet of ruled rows lapping over the wedge**, **staggered gradient squares carrying figures** beside a calm text column, **2 px outline cards** three across, and a slate footer. Keep these features obviously; do not soften them into hairlines or pale tints:
- Tadano's **wedge** (a solid polygon, ~54° edge, 11–14 % of the first screen) and the **white sheet with soft shadow that overlaps it** (T1).
- Tadano's **140 px gradient squares** with white line icons, **staggered ±60 px in a loose two-column field**, figure + caption under each (T2).
- Tadano's **2 px outline cards** with a big caps heading inside, three across at 20 px gaps (T3).
- Tadano's **square 50 px outline pager arrows**, **caps section titles** in the primary colour, **radius 0 everywhere**, **1040 px container**.

All photographs, copy, wordmark, icons and affiliation names are our own. Nothing is taken from Tadano: no image, text, product name, logo or the slanted "T" mark. Tadano's dark night product shot is translated into **daylight documentary photographs of people at work** (same image type: photography).

---

## 0. Fixed brand facts (identical on every page, in every locale and in brand.md)

- **Name**: Kuren College. Named after the **Kuren pit**, the old gravel quarry whose levelled floor became the training yard. Explained once, on About.
  - Wordmark (our own SVG + text): a 22 × 22 square outline (2 px) with one diagonal line from its bottom-left corner to its top-right corner ("a boom in a square"), then **KUREN** in Newsreader 600 caps, 2rem, ls .14em; sub-line **College · Mobile crane training** in Literata 600 .8125rem, ls .04em. Stays Latin in every locale. Must not resemble Tadano's slanted-T mark (no solid parallelogram, no wedge in the logo).
- **Founded 2009** by **Dagny Arvidsen**, after 22 years operating all-terrain cranes, because new operators were arriving on sites with a licence and very few real lifts behind them.
- **Place**: Yard 4, Old Quarry Road, **Eastmere** (fictional, internationally neutral). 12 minutes by bus 31 from Eastmere station (stop "Quarry Gate"); free parking for 20 cars inside the gate.
- **The yard**: **2.4 hectares** of hard-standing; **3 cranes** (a 25 t city crane, a 40 t and a 60 t all-terrain crane, none branded in photos); a steel mock structure 14 m high; test weights 0.5–6 t; a classroom cabin for 12.
- **Course week (the spine; process-timeline)**: Foundation mobile crane operator course, **5 days, Monday–Friday, 07:30–16:00**, at most **6 trainees**, **1 instructor to 2 trainees** on each crane, **at least 14 hours at the controls** per trainee.
  1. **MON — Ground and set-up**: site walk, ground bearing, outriggers on mats, reading the load chart. *Logged*: a signed set-up sheet.
  2. **TUE — Radio and signals**: working with a slinger-signaller, hand signals, radio calls, lifting blind on the dummy load. *Logged*: signals checklist.
  3. **WED — Controlled lifts**: test weights 0.5–2 t, slewing, tag lines, landing on painted marks. *Logged*: 12 recorded lifts.
  4. **THU — The lift plan**: reading and following a written lift plan, pre-use checks, a lift beside the mock structure. *Logged*: a lift-plan briefing given back to the instructor.
  5. **FRI — Assessment**: practical assessment by the independent assessor (Sunita Rao) and a 40-question theory paper. *Result*: an assessed lift record and the paperwork for the licence application. The college prepares and records; it never issues licences or promises a pass.
- **Who the yard takes** (entry): aged 18 or over · a current medical (eyesight and hearing; the office can book one) · able to follow radio calls in the course language · own safety boots (helmet, gloves, hi-vis and radio are lent) · no previous crane experience needed for the foundation course; the refresher needs a logbook with at least 200 operating hours.
- **Intake**: a new foundation course week starts **every second Monday**, **22 course weeks a year**. Open yard visits on **Saturdays 09:00–12:00** by appointment.
- **Hours**: office Monday–Friday 07:00–17:00 · course days 07:30–16:00 · Saturday yard visits 09:00–12:00 · closed Sunday and public holidays.
- **Contact**: office@kuren-college.example · 021 480 3120.
- **Fees** (per trainee, EUR, VAT included; helmet, radio, lunch on the yard and Friday's assessment fee included; 7 items, identical everywhere):
  | Course | Days | You leave with | Price |
  |---|---|---|---|
  | Yard day (taster) | 1 | an hour at the controls and an honest view of the job | €260 |
  | Slinger-signaller | 3 | an assessed signalling record | €890 |
  | Mobile crane operator, foundation | 5 | an assessed lift record + licence paperwork | €1,980 |
  | Lift supervisor | 4 | a supervised lift-plan portfolio | €1,640 |
  | Operator refresher | 2 | a refreshed assessed lift record | €720 |
  | Extra yard hours (one-to-one) | 2 h | logged lifts | €190 |
  | Assessment re-sit | ½ | a new assessment attempt | €340 |
- **People (7, named everywhere the same way)**:
  1. **Dagny Arvidsen** — founder and principal instructor; 22 years on all-terrain cranes.
  2. **Tomasz Weller** — senior instructor; cranes up to 100 t; teaches Wednesday's lifts.
  3. **Abena Owusu-Hart** — slinger-signaller lead; radio and hand signals (Tuesday).
  4. **Rafael Moreau** — lift planning; runs the lift supervisor course and Thursday.
  5. **Lin Haoran** — yard manager; cranes, mats, test weights and daily checks.
  6. **Sunita Rao** — independent assessor; on the yard on Fridays; not employed by the college.
  7. **Joel Brennan** — office and intake; bookings, medicals, paperwork.
- **Stories (3 posts)**:
  1. "What the radio is for" (Abena; category *Course week*; tags radio, signals).
  2. "Mats before metal: why Monday never lifts" (Lin; category *Yard notes*; tags outriggers, ground).
  3. "From the warehouse floor to the cab" (a trainee, Marcus Ilunga, 41, former forklift driver; category *Trainee stories*; tags foundation, career change). No outcome promise; he describes the week.
- **Fictional "crews we train for" (logo-row)**: Harlow Lifting Services · Eastmere Port Works · Brandt & Noor Construction · Valecross Wind · Northgate Plant Hire. Plain text wordmarks only (no symbols); they stand for local employers who send staff; never real companies, never "accredited by".
- **Tone**: plain, calm, exact; short sentences; the yard's own vocabulary (pad, mats, slew, tag line, lift plan). No superlatives, no guarantees, no pass rates.
- **A day / daily routine** (brand.md must contain the word "day"): 07:15 Lin's daily crane checks → 07:30 briefing in the cabin → yard until 12:00 → lunch on the yard → 12:45–15:30 yard → 15:30 logbooks → 16:00 gate closes.

---

## 1. Signature techniques (three, visible at a glance; do not soften)

### T1. Diagonal photo foot + slate wedge + white ruled sheet lapping over it
Source: Tadano home first screen and the band under it (https://www.tadano.co.jp/; `ref/tadano-first.png` y 744–900, `ref/scroll-tadano-900.png` y 0–428; RT(e) "navy polygon x 930→1040 at the 150 px mark", RT(c) news rows 64 px, RT(d) sheet shadow).
- **What Tadano does**: under the full-width hero photo, a solid navy polygon fills the right side; its left edge is a steep diagonal (dx/dy ≈ 0.72, about 54° from horizontal). A white list sheet (1040 px, rows 64 px, soft shadow) starts below the caps title "LATEST NEWS" and its right end lies on top of the polygon; the polygon continues past the sheet and ends ~430 px further down.
- **Ours (home hero + §2)**: the photo's foot is cut on a gentle diagonal (left 540 px → right 468 px at 1440 wide); the **slate wedge `#3C4B5C`** starts on that foot at x 760 and runs down with the same 0.72 slope; the **course-week sheet** (white, 1040 px, five 64 px rows Mon–Fri) laps over it exactly like Tadano's news sheet.
- **Shape, numbers**: wedge polygon in page coordinates at 1440: (760, 521) → (1440, 468) → (1440, 1330) → (1342, 1330) → back to (760, 521). Edge slope 0.72 (keep within 0.68–0.76). Sheet x 200–1240, top at y 980 (H2 at y 920–964); at its top edge the wedge begins at x 1090, so the sheet's right 150 px lie on the wedge, tapering to 0 at y ≈ 1188; the wedge then shows alone to the right of the sheet down to y 1330 (as in RT(e)). Sheet shadow `0 2px 6px rgba(0,0,0,.08)` (RT(d)). Radius 0.
- **Not to be softened**: the wedge is solid `#3C4B5C`, not a tint, gradient or hairline; it is visible in the first screen (≥ 14 % of 1440×900, planned ≈ 17 %); the sheet must visibly overlap it by ≥ 150 px at its top edge.
- **Inner pages** (T1 page head): About, Courses, The Course Week, The Yard, Book a Place. Photo 1440×420 (foot 420 → 360), wedge from x 880 down 300 px, the white intro sheet (breadcrumb, H1, lede) lapping over the wedge by ≥ 120 px.

### T2. Staggered gradient squares with a figure and caption, beside a text column
Source: Tadano "TADANO GROUP" key facts and environmental goals (`ref/scroll-tadano-900.png` y 600–900, `ref/scroll-tadano-1800.png` y 0–300, `ref/scroll-tadano-2700.png`; RT(e) "140×140 squares … staggered -60/0/+60").
- **What Tadano does**: 140 × 140 squares with a navy→azure horizontal gradient and a white 60 px line icon; under each, a bold figure (~34 px, navy) and a two-line caption; squares sit in a loose two-column field where the second column is 60 px higher than the first; a text column (caps H2, tagline with a slash graphic, paragraphs, filled button) on the right; a pale blue wash fills the right edge.
- **Ours (home §4 "Kuren College")**: four squares, gradient `#4A5B71 → #5B7C99` (90deg), white 56 px line icons of our own (clock, pair of helmets, people-six, hard-standing grid); figures **14 h** at the controls per trainee · **1:2** instructor to trainees · **6** trainees a week at most · **2.4 ha** of hard-standing.
- **Shape, numbers**: field x 200–700; column 1 centre x 330, column 2 centre x 571 (RT). Column 1 squares at y +60 and +460, column 2 at y 0 and +400 (relative to section content top). Figure Newsreader 700 2.125rem `#4A5B71` tabular; caption Literata 400 .9375rem / 1.2, centred, max 2 lines. Text column x 738–1240.
- **Not to be softened**: squares are solid gradient fills at full 140 px; the stagger is visible (≥ 60 px); no rounding, no outline-only version.
- **Inner pages**: About (4 history figures: 2009, 22 weeks a year, 7 people, 3 cranes), Instructors (each person row starts with a 96 px gradient square holding their years on cranes; the rows alternate +0 / +48 px offset), The Yard (25 t / 40 t / 60 t / 14 m), Fees & Dates (6 trainees, 22 weeks, 07:30–16:00, 14 h).

### T3. 2 px outline cards, three across, big caps heading inside, a caps legend in the top border
Source: Tadano History / Investors / News cards (`ref/scroll-tadano-1800.png` y 554–752; RT(d) "2px #0082C4 border, 22px inner padding", RT(c) "gap 20px").
- **What Tadano does**: three equal outline boxes (2 px azure) in the 1040 container, 20 px gaps, a big caps heading in navy and two lines of copy; a pale wash behind the row on the right.
- **Ours (home §5 "Three ways onto the yard")**: three cards (Operator, Signaller, Supervisor). Border 2 px `#5B7C99`, padding 22 px, min-height 220. A small caps **legend** sits in the top border, 20 px from the left (white background behind it so it cuts the line): "5 DAYS · €1,980", "3 DAYS · €890", "4 DAYS · €1,640" — Literata 600 .75rem caps ls .1em `#4A5B71`, padding 0 8 px. Heading Newsreader 600 2rem caps `#4A5B71`; copy Literata 1rem; a line "Certifies: …"; caps link "COURSE DETAILS →".
- **Not to be softened**: 2 px (never 1 px), radius 0, heading at ≥ 2rem caps, three across on desktop.
- **Inner pages**: Courses (5 cards, 3 + 2), Fees & Dates (the fee table sits inside a T3 frame with the legend "FEES PER TRAINEE · VAT INCLUDED"), Book a Place (the form panel frame "ASK FOR A PLACE"), FAQ (topic cards), Contact (Office / Yard visits / Getting here), Yard Notes (form frame).

Check against `steps/used-refs.txt`: hojo-brokers "slate wedge head + photo-first split" is the nearest; ours differs in the overlapping ruled sheet, the photo-foot diagonal and the 54° edge continuing past the sheet. kensa-laboratory "4×2 outline tiles" and kikan-college tiles differ from T3 (three across, legend in the border, heading inside). No used entry has staggered gradient figure squares (T2).

---

## 2. Key visual concept

### (1) Reference first screen: concept, story, signature motion
- **What it shows**: a dark, full-width documentary/product photograph (city at night) of a rough-terrain crane with its **boom running diagonally across the frame**; the header sits over the photo in white (logo left with a sub-line, nav right, utility row above); a caps headline bottom-left and a one-line lede; **two square outline arrows** bottom-right. Under the photo's right foot, a **navy wedge** with a steep edge, and the white **news sheet** that laps over it.
- **Story**: "the machine that lifts further" — the crane is the hero; the company is the people behind the lift.
- **Signature motion**: a slow fade carousel (autoplay ≈ 3 s, 500 ms fade, RT(g)) driven by the square outline arrows; the header hides on scroll-down.

### (2) Our translation (same scene type, same diagonal, same motion idea, same image type: photographs)
- **The scene**: daylight on the Kuren yard. **P01**: instructor Dagny, on the right third, **points up along a raised boom** that crosses the frame bottom-left → top-right (Tadano's diagonal), while a trainee beside her **holds a radio at chest height**, looking where she points. Outriggers on mats and a test weight in the lower left. Pale sky fills the upper half.
- **The story**: "**We teach the lift before the licence.**" The crane is still the hero of the picture; the people are the hero of the story.
- **The motion**: the photo slowly **cross-fades between three yard moments** (P01 → P02 → P03, Tadano's carousel, 500 ms fade); square outline arrows with a "01 / 03" counter sit on the wedge; the photo layer moves with `sp-parallax` as the page scrolls.
- **The plan's composition** (diagonal-split / below-photo / logo-row) is followed exactly: the photo occupies the top half with a **diagonal foot**, the wedge continues the split on the right, **the title is set below the photo** on white (never on the photo), the hero ends in a **row of affiliation wordmarks**. **Not full-bleed with text on the photo.**

### (3) KV checklist (all on the home first screen at 1440×900 and visible)
| # | Reference element | Our counterpart | Position (1440×900) | Motion | Image |
|---|---|---|---|---|---|
| 1 | Full-width dark hero photo, boom on the diagonal (RT(e)) | Daylight photo of an instructor pointing along a raised boom + trainee with radio at chest; foot cut on a diagonal (clip on the inner wrapper `.kc-hero__cut`, never on the observed `.sp-parallax` node) | x 0–1440, y 0 → foot 540 (left) / 468 (right) | `sp-parallax` `--sp-par: 6%` on `.kc-hero__stills.sp-parallax__layer`; CSS cross-fade P01 → P02 → P03, 4 s dwell, 500 ms fade (static = P01) | **P01**, P02, P03 |
| 2 | Headline bottom-left, white caps, lede under it | **H1 below the photo**, left: "The lift before / the licence." Newsreader 500 **4.5rem** / 1.04, ink `#1E252E`; lede 2 lines; filled square button + text link | x 80–700, y 572–818; button x 680–900, y 770 | none (hero: no reveal) | — |
| 3 | Square outline pager arrows bottom-right (RT(d) 50×50, 2 px white) | Two 50×50 square outline arrows (2 px white) + "01 / 03" counter in white caps, **on the wedge** at the photo's right foot | x 1265–1390, y 540–590; counter x 1180 | buttons switch the still (theme JS `kc-hero.js`, click only); keyboard focus ring 2 px white offset 3 | — |
| 4 | Navy wedge under the photo's right foot, white news sheet lapping over it (RT(e)) | **Slate wedge `#3C4B5C`** from x 760 on the photo foot, slope 0.72; continues behind §2's course-week sheet to y 1330 | right side, y 468–900 in view (≈ 17 % of the screen) | none on the wedge; the sheet below gets `sp-reveal--up` | — |
| 5 | Header over the photo: logo + sub-line left, nav right, utility above (RT(b)) | Split header on a top scrim: wordmark + "College · Mobile crane training" left; the one menu right on the sub-line's baseline; utility: phone + outline button "BOOK A PLACE" top-right | y 40–124 | link colour .3 s ease | — |
| 6 | (plan hero_footer) Tadano's identity row in the footer | **Logo-row**: caps label "CREWS WE TRAIN FOR" + 5 fictional text wordmarks, grey `#7C8693`, separated by 1 px `#D5DCE3` rules | x 80–960, y 840–888 | none | — |

- Every image in the table (P01, P02, P03) is in §6 and marked HOME.
- "Adapt, don't copy" means: no Tadano photo, text, product, logo or icon is reused; **the diagonal boom, the dark-to-daylight hero, the wedge, the lapping sheet, the square arrows and the fade carousel are kept.**

---

## 3. Home page

### First-screen composition (1440×900)
**hero_composition = diagonal-split · hero_text = below-photo · hero_footer = logo-row · hero_fingerprint = diagonal-split/below-photo/logo-row**
- **diagonal-split, how**: `kc-hero` (Group, full width, white, `overflow-x: clip`). Its first child `kc-hero__photo` (Group, **`sp-parallax`**, `--sp-par: 6%`, height `clamp(300px, 60svh, 540px)`, no clip-path on it) contains `kc-hero__cut` (absolute inset 0, `clip-path: polygon(0 0, 100% 0, 100% 86.67%, 0 100%)`, so at 1440 the foot runs from y 540 at the left to y 468 at the right), which contains `kc-hero__stills` (**`sp-parallax__layer`**, a one-cell grid) holding three `img` (P01, P02, P03), `object-fit: cover`, `object-position: 60% 42%`. A top scrim inside the cut (`linear-gradient(180deg, rgba(30,37,46,.55) 0, rgba(30,37,46,0) 200px)`) keeps the white header legible on a pale sky. The **wedge** `kc-wedge` is an empty decorative Group (aria-hidden) in the wrapper `kc-front-top` (which holds the hero and §2), `position: absolute`, `clip-path: polygon(760px 521px, 100% 468px, 100% 1330px, calc(100% - 98px) 1330px)` scaled with `calc()` for other widths (keep x start = 52.8 % of the width, slope 0.72), colour `#3C4B5C`, `z-index: 0`; all text has `z-index: 1`. The split is therefore diagonal twice: the photo foot (gentle) and the wedge edge (steep).
- **below-photo, how**: the text sits on white under the photo, never on it. Left column x 80–700:
  - eyebrow (y 572): "MOBILE CRANE OPERATOR TRAINING · EASTMERE · SINCE 2009", Literata 600 .8125rem caps ls .08em `#4A5B71`;
  - H1 (y 596–746): "The lift before / the licence." Newsreader **500 4.5rem / 1.04**, ls −.01em, `#1E252E`, sentence case (2 lines);
  - lede (y 762–818, max 560 px): "Five days on a working yard: ground, signals, controlled lifts, a written plan, then an independent assessment. Six trainees a week, two to each instructor." Literata 400 1.125rem / 1.6 `#1E252E`.
  - To the right of the H1's end, x 680–900, y 770 (the wedge edge is at x 939 there): filled square button **"BOOK A PLACE"** (`#4A5B71`, white, Literata 600 .8125rem caps ls .08em, 48 px high, padding 0 24, radius 0) and under it the caps text link "SEE THE COURSE WEEK →" (`#4A5B71`, 1 px underline offset 4).
- **Pager on the wedge**: two 50×50 buttons (2 px `#FFFFFF` outline, transparent, white 20 px arrow SVG) at x 1265 and 1340, y 540; counter "01 / 03" Literata 600 .8125rem white caps ls .12em at x 1180, y 557. Buttons are `<button>` elements with `aria-label` "Previous yard moment" / "Next yard moment"; without JS or in static mode they are hidden (`html:not(.sp-js) .kc-pager, html.sp-no-motion .kc-pager { display: none }`) and P01 shows.
- **logo-row, how** (`kc-logos`, y 840–888, x 80–960, left of the wedge's edge): 1 px `#D5DCE3` top rule; caps label "CREWS WE TRAIN FOR" Literata 600 .75rem ls .12em `#4A5B71`; then the 5 fictional wordmarks as paragraphs in Newsreader 600 1rem `#7C8693`, ls .04em, with 1 px `#D5DCE3` vertical separators, `gap: 28px`, one line. Text, not images; no symbols.
- **Header (nav split)**: absolute over the photo, y 0–128. Left: wordmark (white), y 44; sub-line y 104. Right: the **one** navigation (About · Courses · The Week · Instructors · The Yard · Fees · Contact), Literata 600 1.0625rem white, gap 24, baseline aligned with the sub-line (y 112, RT(b) "nav ~18px 600 white on the photo"). Utility at y 52 right: phone "021 480 3120" (Literata 600 .8125rem white caps) + outline button "BOOK A PLACE" (2 px white, 40 px high). The utility items are a paragraph and a button, **not a second menu**. Language links live in the footer. The header is not sticky (no scroll JS).
- **Saturated share**: P01–P03 are high-key with muted hi-vis; the slate/steel colours have HSV S ≤ 0.42 at V ≤ 0.6 and are not counted. Target ≤ 8 % (stage-a), hard cap 15 % (`check-first-screen.py`), plan cap 30 %.
- No table, no form, no search, no inputs in the first screen. Exactly one menu. No cut-outs.
- **1280×800**: photo height 480 (foot 480 → 416), H1 4.25rem, eyebrow at y 512, logo-row ends ≤ y 796 (label + 5 marks may wrap to 4 marks; the fifth hides < 1320 px).
- **Mobile 390×844** (normal flow, single column): header 64 px over the photo (wordmark white left, "Menu" button right; utility hidden, "Book a place" in the menu overlay and as the hero button) → photo 390×300 (foot 300 → 264) → wedge as a small triangle under the right foot only (from x 230 at the foot to 390, height 52 px), carrying nothing (pager hidden < 782) → eyebrow (2 lines allowed) → H1 **2.75rem / 1.06** → lede → full-width button → text link → logo-row: label, then wordmarks in a 2-column wrap (5 → 2+2+1), separators become 1 px top rules. **No vertical text, no absolutely positioned labels over text, no horizontal overflow.** Text starts below the wedge triangle (padding-top 24 px after it).

### Block order
**header over photo → hero (KV, T1) → the course week sheet (T1, process spine) → "Lift first" sticky-media narrative → "Kuren College" figures (T2) → three ways onto the yard (T3) → yard parallax band → who stands on the pad → fees → from the yard (stories) → who the yard will take → Yard Notes → slate footer**

| § | Block | Purpose | Layout & images | Copy |
|---|---|---|---|---|
| 1 | Hero (KV, T1) | the scene and promise | **P01** (+P02, P03 fade), wedge, H1 below, logo-row | eyebrow, H1 6 words, lede 28 words |
| 2 | "THE COURSE WEEK" sheet (T1) | the process spine: Mon–Fri, what each day logs | Caps H2 left at x 200 (y 920–964; sheet top y 980); white sheet x 200–1240 lapping the wedge; head strip + 5 rows; caps link right below; `sp-reveal--up` on the sheet | 5 × ~14 words |
| 3 | "LIFT FIRST" (sticky-media, narrative) | why lifts come before the licence | Container 1240. Left 46 %: **P04** 4:5 (520×650) `position: sticky; top: 96px`. Right 46 %: H2 caps + italic tagline + **3 paragraphs** + **P05** 3:2 + paragraph + **P06** 3:2 + button | ≈ 260 words |
| 4 | "KUREN COLLEGE" figures (T2) | the yard in four numbers | Pale wash. Left field: 4 staggered gradient squares + figures (`sp-stagger`, `sp-count`). Right: H2 caps, tagline with slanted rule, 2 paragraphs, filled button "ABOUT THE COLLEGE" | ≈ 110 words |
| 5 | "THREE WAYS ONTO THE YARD" (T3) | what each stage certifies | 3 outline cards with legends, x 200–1240, gap 20; wash at the right; `sp-stagger` + `sp-reveal--up` per card | 3 × 40 words |
| 6 | Yard band (parallax) | breathing space: the yard itself | **P07** full-bleed 1440×560 `sp-parallax` `--sp-par: 10%`; caption line below in the container | 22 words |
| 7 | "WHO STANDS ON THE PAD WITH YOU" | the people | Left 600: **P08** 3:2. Right 400: 4 named rows (Dagny, Tomasz, Abena, Sunita), 1 px rules, caps link "ALL SEVEN INSTRUCTORS AND STAFF →" | ≈ 110 words |
| 8 | "FEES, PER TRAINEE" | decision | The §0 table, full 1040, inside a T3 frame with legend; notes line; buttons | 7 rows + 30 words |
| 9 | "FROM THE YARD" | the 3 posts | 3 columns: **P10, P11, P12** 3:2, date caps, Newsreader title, 20-word excerpt | 3 × 30 words |
| 10 | "WHO THE YARD WILL TAKE" | entry, visits, address | Mist `#EDF0F3` band. Left **P13** 4:5 (440×550). Right: 5 entry lines with 10 px square markers, hours (4 lines), address, buttons "BOOK A PLACE" + "ASK THE OFFICE" | ≈ 120 words |
| 11 | "YARD NOTES" (newsletter) | four letters a year | T3 frame (legend "YARD NOTES · FOUR A YEAR"), text left, newsletter slot right. **No reveal.** | 35 words |
| 12 | Footer (slate `#2B3A42`) | address, hours, links, languages | White wordmark block left; caps underlined links right; language links; © line | — |

Home photo positions: P01, P02, P03 (hero), P04, P05, P06 (§3), P07 (§6), P08 (§7), P10, P11, P12 (§9), P13 (§10) = **12 positions, 12 unique images**; 10 visible in static mode (P02/P03 sit under P01). ≥ 8 ✓. No image repeats on the home page.

Notes per block:
1. **§2 sheet**: H2 "THE COURSE WEEK" Newsreader 600 2.25rem caps `#4A5B71` (Tadano "LATEST NEWS"). Sheet head strip (56 px, inside the sheet, `#FFFFFF`): a **horizontal 2 px `#5B7C99` rule** across the sheet with 5 filled 10 px `#4A5B71` squares at equal fifths, labels "MON … FRI" above each (Literata 600 .75rem caps) and "07:30–16:00" at the right end — this is the process timeline axis (horizontal, never vertical, never a step grid). Then 5 rows, 64 px each, white, separated by 1 px `#EDF0F3`, padding 0 20: day "MON" (Literata 600 1rem caps, 80 px) · stage title (Newsreader 600 1.125rem `#1E252E`, e.g. "Ground and set-up") · *logged* outcome right-aligned (Literata 400 .9375rem `#4A5B71`, e.g. "Set-up sheet signed") · 14 px chevron `#5B7C99`. Each row links to `/course-week/#mon` etc. Under the sheet, right-aligned: "SEE THE WHOLE WEEK" Literata 700 .9375rem caps ls .12em `#4A5B71` (RT "EXPLORE ALL NEWS"). Mobile: rows become 2-line blocks (day + title on line 1, outcome on line 2), axis strip becomes 5 labels in one row with the rule, no squares overlapping text.
2. **§3 paragraphs** (right column; H2 "LIFT FIRST", tagline Newsreader italic 1.75rem "The licence follows the lifts, not the other way round."):
   1. Dagny's 22 years and the new operators who arrived with a card and few real lifts; why she opened the yard in 2009 (≈ 65 words).
   2. Monday never lifts: ground, mats and the load chart first; the slinger-signaller is half the lift (≈ 60 words). → **P05** (a slinger fitting a chain sling to a test weight, gloved hands).
   3. Wednesday's twelve recorded lifts, Thursday's written plan, two trainees per instructor, every lift logged (≈ 65 words). → **P06** (trainee giving a raised-arm signal, radio on vest).
   4. Friday: an assessor who does not work for us; the college prepares and records, the licence is applied for afterwards (≈ 50 words). Button "HOW THE WEEK RUNS" (outline).
   Left: **P04** sticky (Dagny and a trainee walking the ground with a probe, crane behind). Sticky only ≥ 1024 px; below, P04 sits above the text.
3. **§4**: background `radial-gradient(ellipse 60% 80% at 100% 60%, #C9D6E2 0, #E8EEF3 40%, #FFFFFF 75%)` (RT(a) wash). Text: H2 "KUREN COLLEGE"; tagline "Lift first, then the card" Newsreader italic 1.75rem with a 2 px `#5B7C99` slanted rule (40 px, 54°) between "first," and "then" (our version of Tadano's slash tagline graphic, drawn as inline SVG, not text); 2 paragraphs (founding, the pit, two to an instructor); button.
4. **§5 cards**: Operator — "5 DAYS · €1,980", "Ground, signals, controlled lifts, a plan, an assessment." Certifies: an assessed lift record and licence paperwork. Signaller — "3 DAYS · €890". Supervisor — "4 DAYS · €1,640". Below the row: caps link "ALL FIVE COURSES →" (Yard day and Refresher are on Courses).
5. **§6 caption**: "THE YARD AT KUREN PIT · 2.4 HECTARES · CRANES OF 25, 40 AND 60 TONNES · NOBODY LIFTS ALONE" Literata 600 .8125rem caps ls .08em `#4A5B71`, 1 px `#D5DCE3` top rule, padding 20 0.
6. **§7 rows**: name Newsreader 600 1.25rem; role Literata 600 .75rem caps `#4A5B71`; one sentence Literata 1rem. Not a team grid; no portraits in a row.
7. **§8**: legend "FEES PER TRAINEE · VAT INCLUDED"; notes "Helmet, radio, lunch on the yard and Friday's assessment fee are included. A medical is not; the office can book one." Buttons "BOOK A PLACE" (filled) + "FEES AND DATES" (outline). No reveal on the table.
8. **§10 entry lines** are §0 "Who the yard takes"; hours §0; address §0.

### Comparison with the most recent themes (must not match)
| # | Tejun Check | Keisan Actuaries | Tanmono Fabrics | Shako Training (nearest: training yard) | **Kuren College** |
|---|---|---|---|---|---|
| 1 | hero | hero | hero | hero (split: illustrated window + pine panel) | **hero: photo with diagonal foot, wedge, title below, logo-row** |
| 2 | opening | lede | who | intro | **course-week ruled sheet lapping the wedge** |
| 3 | why | brief | cutting | courses (card row) | **sticky-media narrative "Lift first"** |
| 4 | checks | advise | counter | yard | **staggered gradient figure squares** |
| 5 | roles | figures | table | days (sticky day-by-day timeline) | **three outline cards with legends** |
| 6 | notes | room | prices | figures | **full-bleed parallax yard band** |
| 7 | terms | team | journal | fees | **people rows beside one photo** |
| 8 | questions | fees | letter | intake bar | **fees in a T3 frame** |
| 9 | band | request | — | visit | **stories** |
| 10 | close | — | — | news / newsletter | **who the yard takes → Yard Notes** |

Why it is not the same: Shako's spine is a **sticky day timeline** with an intake bar and an illustrated hero; ours puts the week in a **white ruled sheet on a diagonal wedge** directly under a daylight photo, and the only sticky element is one photo beside a narrative. No other recent theme has a wedge, a lapping sheet, staggered figure squares or legend outline cards. Keisan's plum wedge band is a horizontal band with a rising edge inside a section; ours is a steep polygon joining the hero and the next block.

---

## 4. Inner pages (11 pages + News list + 3 posts)

Every page: header over a T1 photo head (or a plain white head on utility pages), caps H2 titles in `#4A5B71`, 1040 container, slate footer. Same-page images never repeat.

| Page (slug) | Core content | Techniques | Images |
|---|---|---|---|
| **About** (`about`) | the Kuren pit; 2009 founding; Dagny's reason; how the yard is run; what the college does not do (issue licences, promise passes) | **T1 head**, **T2** history figures (2009 · 22 weeks · 7 people · 3 cranes), narrative 4 paragraphs | P14 head, P08 |
| **Courses** (`courses`) | 5 courses (Yard day, Slinger-signaller, Foundation operator, Lift supervisor, Refresher) + extra hours + re-sit | **T1 head**, **T3** cards (3 + 2) with day/price legends; "Certifies" line on each | P15 head, P05 |
| **The Course Week** (`course-week`) | the spine in detail: horizontal axis Mon–Fri, then five day sections (`#mon`…`#fri`) each: hours, what happens, who teaches, what is logged | **T1 head**, horizontal-rule axis (as §2), day sections alternate photo left/right | P17 head, P03 (Mon), P06 (Tue), P02 (Wed), P04 (Thu); Fri text only |
| **Instructors** (`instructors`) | the 7 people, roles, years, which day they teach | **T2** rows with 96 px gradient squares (years), staggered 0/48 px | P09, P08, P13 |
| **The Yard** (`the-yard`) | 2.4 ha, cranes, mock structure, cabin, how to get there, parking, Saturday visits | **T1 head**, **T2** (25 t / 40 t / 60 t / 14 m), **parallax band** P07 | P16 head, P07, P11 |
| **Fees & Dates** (`fees`) | the §0 table, what is included, payment (50 % to hold a place, rest by the Monday), cancellation (full refund up to 14 days before), intake rhythm | **T3** frame around the table, **T2** (6 · 22 · 07:30–16:00 · 14 h) | P10 |
| **Book a Place** (`book`) | who the yard takes; what to bring; the booking form slot | **T1 head**, **T3** frame around the form panel ("ASK FOR A PLACE") | P18 head |
| **FAQ** (`faq`) | 10 Q&A grouped by topic (Entry, The week, Money, After Friday) | **T3** topic cards with legends; `details` rows inside | P12 |
| **Contact** (`contact`) | office, phone, hours, address, bus 31, contact form slot | **T3** three cards (Office / Yard visits / Getting here) | P18 |
| **Yard Notes** (`newsletter`) | what the letter contains (four a year: dates, a yard story, a safety note), subscription slot | **T3** form frame | P11 |
| **News** (`news`) | posts list (role `posts`, empty content) | archive: Tadano-style dated rows (date · title · chevron) on a white sheet with shadow | — |
| Posts ×3 | §0 stories | single: 1040 column 720 text, featured 3:2 | P10, P11, P12 |

Standard pages map: home, about, news (→ News), article (→ post 1), category (→ *Course week*), tag (→ *radio*), newsletter (→ Yard Notes, its own page), contact (→ Contact). Templates: `front-page`, `page`, `page-newsletter` (or page), `page-contact` (or page), `single`, `archive`, `category` (or archive), `tag.html` (from archive, label TAG), `search`, `404`, `index`.

Technique carry-over count: T1 on 5 inner pages (About, Courses, Course Week, The Yard, Book), T2 on 4 (About, Instructors, The Yard, Fees), T3 on 6 (Courses, Fees, Book, FAQ, Contact, Yard Notes). ✓ ≥ 4.

---

## 5. Colour and type

### Colour (reference relationship, one hue family replaced; reasons below)
| Token (theme.json slug) | Hex | Role | Source | First-screen share |
|---|---|---|---|---|
| `base` | `#FFFFFF` | ground | RT(a) ground `#FFFFFF` (same) | ≈ 45 % |
| `ink` | `#1E252E` | headings, body text | RT(a) ink `#000000` / `#221714`, cooled to sit with slate | ≈ 3 % |
| `primary` | `#4A5B71` | H2 caps, buttons, figures, links | RT(a) navy `#004295` → plan palette kon-nezumi | ≈ 1 % |
| `primary-deep` | `#3C4B5C` | the wedge, button hover | RT(e) wedge `#003A7A` (darker than primary, same relation) | ≈ 17 % |
| `steel` | `#5B7C99` | 2 px outlines, axis rule, gradient end, chevrons | RT(a) azure `#0082C4` (secondary, borders) | < 1 % |
| `mist` | `#EDF0F3` | row separators, §10 band | RT(a) pale wash | — |
| `wash` | `#C9D6E2` | wash end in §4 / §5 | RT(a) `#A9D3E8` | — |
| `rule` | `#D5DCE3` | hairlines, logo-row separators | — | < 1 % |
| `grey` | `#7C8693` | logo-row wordmarks, meta | — | < 1 % |
| `footer` | `#2B3A42` | footer band | RT(a) footer slate `#2B3A42` (identical) | — |
| photo | high-key yard | — | RT(e) photo band | ≈ 37 % |

- **Why the navy/azure pair is replaced**: Tadano's `#004295` and `#0082C4` are fully saturated; the plan row fixes palette kon-nezumi `#4A5B71` and a quiet first screen. We keep the **relationship** (one deep cool primary on white, a darker shade for the wedge, a lighter cool companion for outlines and gradient ends, pale cool wash, near-black ink, slate footer) and the **areas** (wedge ≈ 17 % vs the reference 11 %, white ≥ 45 %). Footer and ground stay at the reference values.
- **First-screen saturation**: measured S > 0.5 & V > 0.35 must be ≤ 8 % (stage-a target; reference 7.5 %); `check-first-screen.py` hard cap 15 %; plan note cap 30 %. Hi-vis in photos is "muted, desaturated" (STYLE).
- Contrast: white on `#4A5B71` 7.2:1; `#4A5B71` on white 7.2:1; `#5B7C99` only for 2 px lines and ≥ 18 px bold text; `#7C8693` wordmarks are decorative names at 16 px 600 (3.9:1, AA large not required for logos; keep it ≥ 3:1).
- Gradient squares: `linear-gradient(90deg, #4A5B71, #5B7C99)` (RT(e) navy→azure horizontal).

### Type (font_direction **serif**: Latin serif + Noto Serif TC / JP, Mincho)
- **Headings**: **Newsreader** (variable, opsz 6–72, wght 400–700, roman + italic 400) — `"Newsreader", "Noto Serif TC", "Noto Serif JP", Georgia, serif` (per-locale stacks below).
- **Body**: **Literata** (variable, wght 400–700, roman + italic 400) — `"Literata", Georgia, serif`.
- **zh-TW** (`:root:lang(zh*)`): display `"Newsreader", "Noto Serif TC", serif`; body `"Literata", "Songti TC", "PMingLiU", serif` (body must not contain Noto Serif TC or any Japanese font).
- **ja** (`:root:lang(ja)`): display `"Newsreader", "Noto Serif JP", serif`; body `"Literata", "Hiragino Mincho ProN", "Yu Mincho", serif`.
- CJK sizes ≈ 0.75 × the Latin heading sizes (H1 3.375rem, H2 1.75rem, caps titles without letter-spacing beyond .04em), body line-height 1.85, no uppercase transform for CJK (`text-transform: none` under `:lang(zh*)`, `:lang(ja)`). fr/de: `hyphens: auto`.
- Load **all** fonts through theme.json `fontFamilies` + `fontFace` (Newsreader, Literata, Noto Serif TC subset 500/600, Noto Serif JP subset 500/600; woff2 in `assets/fonts/`, each listed in theme-meta.json `fonts[].files` with licenseFile (OFL), each family named in readme.txt). Use the Hokuto/Hada subsetting workaround (the shared zh subset script is broken). Editor and front end show the same faces: copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and require it (style.css uses `:lang(`). `check-editor-fonts.mjs` must pass en and zh-TW.

| Use | Family / weight | Size / line-height | Extras | Source token |
|---|---|---|---|---|
| H1 (hero) | Newsreader 500 | **4.5rem** / 1.04 (1280: 4.25rem; 390: 2.75rem) | ls −.01em, sentence case | RT(b) H1 48/52 700 — enlarged to the ≥ 4.25rem rule |
| theme.json `huge` | — | 4.5rem | largest size ≥ 4.25rem ✓ | — |
| H2 section titles | Newsreader 600 | 2.25rem / 1.22 | **caps**, ls .02em, `#4A5B71` | RT(b) H2 36/43.9 800 caps navy |
| Page H1 (inner heads) | Newsreader 500 | 3.25rem / 1.1 | sentence case | — |
| H3 / card heads | Newsreader 600 | 2rem / 1.15 caps (T3) · 1.375rem / 1.3 (posts) | | RT(b) |
| Figures | Newsreader 700 | 2.125rem / 1.1 | tabular-nums, `#4A5B71` | RT(b) stat ~34 px 700 navy |
| Body | Literata 400 | 1.125rem / 1.6 | `#1E252E` | RT(b) body 18/28 |
| Small / captions | Literata 400 | .9375rem / 1.5 | | — |
| Caps labels, buttons | Literata 600 | .8125rem | caps, ls .08em | RT(b) buttons 13–14 caps ls .08em |
| Nav | Literata 600 | 1.0625rem | white on photo | RT(b) nav ~18 600 |
theme.json sizes: `small` .9375rem, `medium` 1.125rem, `large` 1.375rem, `x-large` 2.25rem, `xx-large` 3.25rem, `huge` 4.5rem (fluid off for `huge` above 1024).

---

## 6. Photos (18, Grok, one at a time; read every one; redo any with text, letters, numbers, logos, brand colours on cranes, readable screens, bad hands or faces, or a style drift)

**STYLE** (one string for the whole theme; `IMAGE_STYLE="<STYLE>" scripts/grok-image.sh out.webp "<subject>"`):
> Documentary photograph, high-key natural daylight on an open crane training yard with concrete hard-standing, pale overcast-bright sky, true-to-life muted colours (slate blue, concrete grey, white and light grey unbranded cranes, desaturated lime-yellow hi-vis), soft shadows, 35mm lens, eye level or slightly low angle, candid adults at work, diverse crew in plain unbranded hi-vis vests, white helmets and gloves, international-neutral modern setting, natural skin tones, calm composition with generous sky, no text, no letters, no numbers, no logos, no brand names, no signage, no watermark.

| # | Subject (prompt core) | Crop | Used on | Home |
|---|---|---|---|---|
| P01 | a female instructor in her 50s on the right third points up along a raised telescopic boom that crosses the frame from bottom-left to top-right; beside her a young trainee holds a handheld radio at chest height and looks where she points; outriggers on mats, a test weight lower left, big pale sky | 16:9 (crop 8:3) | Home hero still 1 | **HOME** |
| P02 | a rigger guides a suspended concrete test block with a tag line, boom and hook block above, two colleagues watching at a distance | 16:9 | Home hero still 2; Course Week (Wed) | **HOME** |
| P03 | an instructor and a trainee kneel by an extended outrigger on a composite mat, checking the pad, crane boom stowed behind | 16:9 | Home hero still 3; Course Week (Mon) | **HOME** |
| P04 | instructor and trainee walk the yard ground with a ground probe, a mobile crane behind them, morning light | 4:5 | Home §3 sticky; Course Week (Thu) | **HOME** |
| P05 | gloved hands fit a chain sling onto the hook of a test weight, close documentary | 3:2 | Home §3; Courses | **HOME** |
| P06 | a trainee gives a raised-arm hand signal, radio clipped to her vest, a load hanging soft in the background | 3:2 | Home §3; Course Week (Tue) | **HOME** |
| P07 | wide yard panorama: three unbranded cranes, one boom raised against a pale sky, mats, cones, a steel mock structure, tiny figures | 21:9 | Home §6 parallax band; The Yard band | **HOME** |
| P08 | the founder (woman, 50s, grey hair under helmet) talks with a trainee beside an outrigger pad | 3:2 | Home §7; About; Instructors | **HOME** |
| P09 | a woman in her 30s, slinger-signaller lead, holding a handheld radio, half-portrait on the yard | 4:5 | Instructors | — |
| P10 | two trainees practise radio calls beside a test load, one with hand raised | 3:2 | Home §9 (post 1 featured); Fees | **HOME** |
| P11 | hands laying a composite outrigger mat flat on concrete, a boot at the edge | 3:2 | Home §9 (post 2 featured); The Yard; Yard Notes | **HOME** |
| P12 | a trainee man in his 40s on the step of a crane cab, helmet in hand, slight smile | 3:2 | Home §9 (post 3 featured); FAQ | **HOME** |
| P13 | trainees signing in on a clipboard at a small yard cabin in the morning, coffee cups | 4:5 | Home §10; Instructors | **HOME** |
| P14 | six trainees in a half circle at a morning briefing with an instructor, cranes behind | 16:9 | About head | — |
| P15 | a city crane with an extended boom, test weights on the ground, a trainee at the controls seen from a distance | 16:9 | Courses head | — |
| P16 | a load being landed on a steel mock structure frame, two people guiding | 16:9 | The Yard head | — |
| P17 | an assessor with a blank clipboard watches a lift from a measured distance, trainee in the cab | 16:9 | Course Week head | — |
| P18 | white helmets and handheld radios on a rack inside a yard cabin, daylight from a window, still life | 3:2 | Book head; Contact | — |

18 unique images, 12 on the home page (10 visible in static mode), 0 cut-outs, each ≤ 300 KB webp and ≤ 2000 px. No image repeats within a page.

---

## 7. Motion and scroll (sp-scroll; from stage-a "scroll-effect candidates")

Copy `pipeline/assets/sp-scroll/` unchanged into `assets/`; enqueue CSS + JS in `<head>` (not deferred); `add_editor_style('assets/sp-scroll.css')`. Effects on any page ≤ 3 kinds (reveal, count, parallax). Hero: **no reveal**. Forms, fee tables and legal text: no reveal.

| Where | Class | Source (Tadano) | Trigger / time / easing |
|---|---|---|---|
| §2 course-week sheet (and inner News sheet) | `sp-reveal sp-reveal--up` on the sheet Group | Tadano news sheet lapping the wedge (static in the reference; we let it settle onto the wedge) | IO enter; `--sp-dist: 24px`, `--sp-dur: .7s`, `cubic-bezier(.2,.7,.2,1)` |
| §4 figure squares; T2 on About, Yard, Fees | parent `sp-stagger`, each square column `sp-reveal sp-reveal--up`, figure paragraphs `sp-count` | Tadano staggered key-fact squares (static; we keep the stagger and add rise + count) | 120 ms steps; count 1.2 s easeOutCubic ("14 h", "6", "2.4 ha"; "1:2" not counted) |
| §5 T3 cards; inner T3 cards (not on form frames or the fee table) | parent `sp-stagger`, cards `sp-reveal sp-reveal--up` | Tadano outline cards | 120 ms steps, 24 px, .7 s |
| Hero photo | `sp-parallax`, `--sp-par: 6%` (mobile 5 %) | Tadano hero carousel (fade) — kept as a CSS cross-fade, 4 s dwell, 500 ms ease | CSS scroll-driven; JS fallback |
| §6 yard band; The Yard band | `sp-parallax`, `--sp-par: 10%` (mobile 6 %) | (ours, required) | CSS scroll-driven |

Hero cross-fade: theme CSS keyframes on the three stills (12 s cycle = 3 × (3.5 s hold + .5 s fade)), only under `html.sp-js:not(.sp-no-motion)` and `@media (prefers-reduced-motion: no-preference)`; otherwise P01 only. `kc-hero.js` (theme, ≈ 30 lines): pager click sets `data-still` and pauses the keyframes; no scroll listener, no library. Tadano's header hide-on-scroll is **not** reproduced (no scroll JS).

### 7.1 Parallax (required)
1. **Hero** (`kc-hero__photo`): background = stills P01/P02/P03 inside `.kc-hero__stills.sp-parallax__layer`; foreground = nothing on the photo (header links only, in the header, not in the layer); title below. `--sp-par: 6%` desktop, 5 % ≤ 781 px. Tadano counterpart: the hero carousel's slow photo movement.
2. **§6 yard band** (`kc-band`): Group `sp-parallax` 1440×560 (390×300 mobile), `figure > img` P07, `object-fit: cover`; foreground = none (caption below the band, outside the moving layer). `--sp-par: 10%` desktop, 6 % mobile.
- `check-parallax.mjs` (desktop + mobile): layer displacement ≥ 6 px; 0 with reduced motion; reveal checks pass (≥ 3 hidden before entry: §2 sheet, §4 squares, §5 cards).

---

## 8. Responsive rules (hard)
- **390 px first screen**: no vertical text, no absolutely positioned labels over text, nothing overlapping the H1; pager hidden; wedge a small triangle under the photo with nothing on it; logo-row wraps in normal flow.
- **No horizontal overflow** at 390 and 1280 (`overflow-x: clip` on html/body and on `kc-front-top`; the wedge never widens the page).
- **Fee table** (home §8 and Fees): at ≥ 782 px it spans the **full 1040 container** (`width: 100%`, `table-layout: auto`), the price column `white-space: nowrap; text-align: right` and never clipped (check at 800 and 1280); no fixed widths that push the price out.
- **Every table on mobile (< 782 px) stacks**: each row becomes a block with the course name bold, then "Days · You leave with" and the price right-aligned on its own line (`display: block` with `data-label` prefixes written in markup, not CSS `content` text).
- §2 sheet rows stack to 2 lines < 782; the wedge below 1024 ends at the sheet's top (no long tail); T2 squares: 2 columns, stagger 32 px < 782, 1 column < 480 with no stagger; T3 cards: 3 → 2 (< 1024) → 1 (< 700); sticky in §3 only ≥ 1024.
- Section padding 80 px desktop (RT(c)), 56 px mobile; container 1040 + 20 px gutters on mobile.

---

## 9. Similarity to the reference (target ≈ 80 %; numbers from reference-tokens.md)

Photographs and copy are our own; dimensions below copy Tadano's measured values unless noted.

| Dimension | Tadano (RT) | Kuren College |
|---|---|---|
| Ground / ink | `#FFFFFF` / `#000`, `#221714` (a) | `#FFFFFF` / `#1E252E` |
| Primary | navy `#004295` (a) | slate-navy `#4A5B71` (plan kon-nezumi; saturation rule) |
| Wedge | `#003A7A` polygon, x 930 → 1040 over 156 px (e) | `#3C4B5C`, slope 0.72, from x 760 on the photo foot |
| Secondary | azure `#0082C4` borders, gradient end (a) | steel `#5B7C99` borders, gradient end |
| Wash | `#DCEBF5 → #A9D3E8` right edge (a) | `#E8EEF3 → #C9D6E2` right edge |
| Footer | `#2B3A42` (a) | `#2B3A42` |
| First-screen saturation | 7.5 % (a) | ≤ 8 % |
| Body type | Montserrat 18/28 400 (b) | Literata 18/28.8 400 (serif per plan) |
| H2 | 36/43.9, caps, 800, navy (b) | 36/43.9 (2.25rem/1.22), caps, Newsreader 600, primary |
| H1 | 48/52 700 white caps on photo (b) | 72/75 500 ink sentence case **below** the photo (plan + ≥ 4.25rem rule) |
| Stat figures | ~34 px 700 navy (b) | 34 px (2.125rem) 700 primary |
| Buttons | 13–14 px caps ls .08em, filled navy, radius 0 (b)(d) | 13 px caps ls .08em, filled primary, radius 0, 48 px |
| Nav | ~18 px 600 white on photo (b) | 17 px 600 white on photo, scrim |
| Container | 1040 (x 200–1240) (c) | 1040 (x 200–1240) |
| Section padding | 80 / 80 (c) | 80 / 80 (56 mobile) |
| Hero height | 744 px, full width (c)(e) | 540 → 468 diagonal (top half; plan top-bottom-halves) |
| List rows | 64 px, white, soft shadow `0 2px 6px rgba(0,0,0,.08)` (c)(d) | 64 px, white, same shadow |
| Radius | 0 everywhere (d) | 0 everywhere |
| Outline cards | 2 px `#0082C4`, padding 22, gap 20, three across (c)(d) | 2 px `#5B7C99`, padding 22, gap 20, three across + legend |
| Pager | 50×50 square, 2 px white outline (d) | 50×50 square, 2 px white outline, on the wedge |
| Stat squares | 140×140 gradient, white 60 px icon, stagger −60/0/+60 (e) | 140×140 gradient, white 56 px icon, stagger 0/+60 |
| Image treatment | one full-width hero photo, dark scrim (e) | full-width hero with diagonal foot, top scrim only; 11 more photos (documentary, 3:2 / 4:5 / 21:9, radius 0) |
| Motion | carousel 3 s, 500 ms fade; no reveal; no parallax (g) | cross-fade 3.5 s hold + 500 ms; reveal-up .7 s; count 1.2 s; parallax 6 / 10 % |
| Decoration | caps titles, short navy rule, chevrons/file glyphs in rows, slash tagline (f) | caps titles, axis rule with squares, chevrons in rows, slanted-rule tagline |

---

## 10. Forms (form contract v1: `steps/form-contract-v1` exists)
Read `pipeline/assets/forms/README.md`. Copy `shippress-forms.php` unchanged to `inc/`, the CSS and editor JS unchanged to `assets/`; require it in functions.php. Patterns stay literal block markup with a small PHP island for `shippress_form_slot`. **No form on the home first screen. No `sp-reveal` on any form, form frame or its wrapper.**

- **Book a Place (`book`, booking)**: T3 frame "ASK FOR A PLACE", 720 px column on `base`. `shippress_form_slot( kind: contact, fallback: … )`.
  - Fallback (buffered literal markup, unchanged class/href): filled square button "**EMAIL THE OFFICE**" (`wp-element-button`, `mailto:office@kuren-college.example?subject=<forms_book_subject>`) + sentence "Opens your email app. Tell us the course, the weeks that suit you and whether you already hold a medical." Never link to /book/ or /contact/.
  - Recommended CF7 fields (readme only; the theme does not create them), visible labels: name* · email* · phone · course (select: the 7 §0 items)* · preferred start (select: "Next course week", "The one after", "Later this year")* · current medical (radio Yes / No / Need one booked)* · experience (select: None / Forklift or plant / Crane operator with logbook) · message (textarea) · consent* ("Kuren College may reply about this request") · submit "Ask for a place".
- **Contact (`contact`)**: under the three T3 cards. Same slot, kind contact. Fallback button "**EMAIL US**" → `mailto:office@kuren-college.example?subject=<forms_contact_subject>` + one line. Fields: name*, email*, subject, message*, consent*.
- **Yard Notes (`newsletter`)**: standalone page (not an alias of News); T3 frame "YARD NOTES · FOUR A YEAR", padding 40. Slot `shippress_form_slot( kind: newsletter, email: office@kuren-college.example, label: forms_email, submit: forms_subscribe, notice: forms_mail_notice, subject: forms_mail_subject )`. Fields: email* (`type=email`, required) + submit + visible notice.
- **Home §11**: the same newsletter slot in its T3 frame (light tokens). **Footer**: a link "Yard Notes" only, no form.
- **Plugin order** (shared helper): newsletter MailPoet (explicit id) → MC4WP; CF7/WPForms only with an explicit dedicated newsletter id. Contact/booking CF7 → WPForms. Without plugins: required email + submit (native mailto POST with the entered address) + notice; never claim success.
- **Tokens** (style.css → theme.json presets):
  - **Light** (Book, Contact, Yard Notes, home §11): `--sp-form-accent: var(--wp--preset--color--primary)` #4A5B71; `--sp-form-on-accent: #FFFFFF`; `--sp-form-radius: 0`; `--sp-form-focus: var(--wp--preset--color--steel)` #5B7C99 (2 px outline, offset 2); `--sp-form-surface: #FFFFFF`; `--sp-form-text: #1E252E`. Inputs 1 px `#AEB8C3` border, 48 px high, Literata 1rem; hover border `primary`. Labels Literata 600 .8125rem caps ls .06em `ink`. Submit filled `primary`, white, Literata 600 .8125rem caps ls .08em, 48 px, hover `primary-deep`. Checkbox/radio `accent-color: #4A5B71`. Error: text and border `#A4302A`, message under the field. Success: `#EDF0F3` panel with a 3 px `primary` left rule, ink text.
  - **Dark** (`.kc-dark`, for a form on the footer slate or the wedge): surface `#36454E`, text `#FFFFFF`, accent `#FFFFFF`, on-accent `#2B3A42`, focus `#C9D6E2`, borders rgba(255,255,255,.55), labels `#E8EEF3`, error `#FFC2BC`, success `#D6E6DA`. Tested even though no shipped page uses it.
  - States styled: input, textarea, select, checkbox/radio, label, submit, focus-visible, disabled, error, success; scoped to CF7, WPForms, MailPoet, MC4WP (plus Jetpack / `.wp-block-form`) and `.sp-newsletter-fallback`; no global selectors.
- **i18n semantic keys** in `inc/i18n/en.php` (extract with `L10N_SEMANTIC=1`; en / zh-TW / ja / fr / de as local rewrites; translate dynamic block attributes too):
  | Key | English |
  |---|---|
  | `forms_email` | "Email address" |
  | `forms_subscribe` | "Send me Yard Notes" |
  | `forms_mail_notice` | "This opens your email app. Send the message to subscribe; you are not subscribed yet." |
  | `forms_mail_subject` | "Subscribe to Yard Notes" |
  | `forms_contact_subject` | "A question for Kuren College" |
  | `forms_book_subject` | "Course place: booking request" |
  | `contact_email` | "Email us" |
  | `book_email` | "Email the office" |
  | `forms_contact_note` | contact fallback sentence |
  | `forms_book_note` | booking fallback sentence above |
- **Validation**: `form-runtime-check.php` in five locales without plugins; `repo-gates.sh forms`; a real CF7 check at 390 px and desktop on light and dark (`.kc-dark` test block) grounds. Never submit.

---

## 11. Home acceptance checklist (stage 1, en, `?sp-static` for shots)
- [ ] **Header**: white wordmark + sub-line left, one menu right on the sub-line baseline, phone + outline "BOOK A PLACE" top-right, over a top scrim; exactly one menu.
- [ ] **Hero = diagonal-split / below-photo / logo-row**: P01 (instructor pointing along the diagonal boom, trainee with radio at chest) with the foot cut 540 → 468; **solid `#3C4B5C` wedge** with a 0.72-slope edge visible at the right (≥ 14 % of the screen); **square outline arrows + 01 / 03 on the wedge**; H1 "The lift before the licence." Newsreader **4.5rem** **below** the photo; lede; filled button; logo-row of 5 fictional wordmarks ends above y 900. Nothing written on the photo.
- [ ] No reveal in the hero; first-screen saturation ≤ 8 % (`check-first-screen.py` passes); no table/form/search/inputs on the first screen.
- [ ] Motion mode: stills cross-fade (500 ms); pager works by click and keyboard; static / no-JS / reduced motion show P01 only, pager hidden.
- [ ] **§2**: caps "THE COURSE WEEK"; white sheet with shadow **lapping the wedge by ≥ 150 px**; horizontal axis (2 px rule, 5 squares, MON–FRI); 5 rows of 64 px with day · stage · logged outcome · chevron; caps link right; `sp-reveal--up`.
- [ ] **§3**: P04 sticky (≥ 1024) beside H2 "LIFT FIRST", italic tagline, ≥ 3 narrative paragraphs of ≥ 20 words, P05 and P06 inline. Home ≥ 250 words (planned ≈ 900).
- [ ] **§4**: 4 gradient 140 px squares, staggered 60 px, figures 14 h · 1:2 · 6 · 2.4 ha counting; wash at the right; text column with slanted-rule tagline.
- [ ] **§5**: 3 outline cards, 2 px `#5B7C99`, legends cutting the top border, caps 2rem headings, prices = §0.
- [ ] **§6**: full-bleed P07 band, `sp-parallax` 10 %, nothing on the photo; `check-parallax.mjs` passes desktop + mobile (hero 6 % too).
- [ ] **§7**: P08 + 4 named rows (no team grid). **§9**: P10–P12 story cards. **§10**: P13 + entry list + hours + address. **§11**: Yard Notes T3 frame with the newsletter slot (email + submit + notice), no reveal.
- [ ] **§8**: fee table **full width at 800 and 1280**, price column nowrap right, not clipped; stacks at 390; 7 prices exactly §0.
- [ ] **Footer**: `#2B3A42`, white wordmark block left, caps underlined links right, language links (EN · zh-TW · ja · FR · DE, each labelled in its own language in the locale files).
- [ ] **Images**: 12 unique on home (≥ 8 visible static), no repeats, none with text/letters/numbers/logos or branded cranes; 0 cut-outs; each ≤ 300 KB.
- [ ] **390 px**: no overflow; no vertical text or absolute labels over text; wedge a small triangle; pager hidden.
- [ ] **Fonts**: theme.json fontFace (Newsreader, Literata, Noto Serif TC / JP subsets); editor = front end; `inc/editor-lang.php` present; no sans fallback for headings.
- [ ] **Radius 0** on buttons, cards, images, sheet; 2 px outlines; container 1040.
- [ ] `auto-gates.mjs … en … 1 1` gives pass=true; `pattern_source.py` passes.
