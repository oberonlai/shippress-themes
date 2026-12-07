# Koukoku Academy — Design spec (stage 1)

Row b49-5 · type business (category education-classes, track course) · archetype asymmetric-masonry · page_structure audience-gateway · first_screen centered-narrow-column · nav top-bar · font_direction **sans** (Hanken Grotesk / Albert Sans; CJK Noto Sans TC / Noto Sans JP) · palette "usuzumi" (thin ink) #5C5A66 (mauve), energy **quiet** · **IMAGERY: photo** (high-key documentary).
Reference: https://www.jellyfish.com/en-gb/training/courses/media-planning-for-digital-marketing (Jellyfish Training course page). Secondary: https://www.dandad.org/masterclasses/course/team-magic-through-media (D&AD Masterclasses; only the lavender spec card, pill chips and ticker). Screens in `brand/ref/`, measured values in `brand/reference-tokens.md`, cited below as `tok(a)…tok(g)`.
All numbers in §8 are binding for the home page, every inner page and all five languages (en, zh-TW, ja, fr, de). Photographs and copy are our own; no reference photograph, render, text, logo, star rating or page layout is copied.
CSS prefix for theme classes: `kk-`.

---

## 1. Borrowed signature techniques (all three must be obvious at a glance; do not "soften" any of them)

### T1 — Plan-seam hero: two photographs cut by one 12° diagonal, a slanted ink plate with condensed-feel caps across the seam
- **Source:** Jellyfish course hero (`ref/jf-0.png`, tok(a)(b)(e)): a wide photographic render of **angled planning bars** (a flighting chart lying on a floor) on the right ~60%, fading into **black** on the left, with a big **uppercase condensed title** (Big Shoulders 700, 64px/64px) over the black, a 22px lede, a rating line and an **amber pill** "Book this course" (#F8B133, radius full, 13px 32px, 16px/700).
- **Ours (home H1):** the angled bars become the **diagonal itself**: the hero stage is cut by one 12° seam into two photographs — left img-01 (a monitor showing a channel schedule of bars across weeks), right img-02 (printed rate cards fanned on a pale table). The black fade becomes a **solid ink plate #2A2933 whose left and right edges are slanted at the same 12°**, centred across the seam (row `centered-narrow-column` + `split-over-seam`). Inside it: uppercase Hanken Grotesk 800 title, 1.375rem lede, an amber pill and the cohort line. Three thin 2px bars drawn parallel to the seam (SVG) echo the reference's angled bars.
- **Shape / proportion / position / contrast:** seam runs from x=58% (top) to x=49% (bottom) of the stage (≈12.2° off vertical at 600px tall), visible as an **8px white gap**; plate width `min(640px, 46vw)`, top 22% of the stage, centred on the seam point at its own vertical centre; plate edges slanted 12° (clip-path offset 64px); contrast = white caps on ink beside a high-key right photo (Jellyfish: white caps on black beside a bright glow).
- **Do not weaken:** both photos visible on both sides of the plate; the white seam visible above **and** below the plate; slanted plate edges parallel to the seam (never a plain rectangle at ≥782px); uppercase title ≥4.5rem at 1440; ink plate (not translucent, not mauve-grey, not white); one amber pill.

### T2 — Course dock: anchor tab strip under the hero + floating ink course bar with one pill
- **Source:** Jellyfish (`ref/jf-0.png` bottom, `ref/jf-900.png`, `ref/scroll-jf-bar-before.png` / `scroll-jf-bar-after.png`, tok(c)(d)(f)(g)): an evenly spaced strip of text tabs (Overview / What you'll learn / Course Agenda / Who it's for / … / FAQs) sitting at the foot of the first screen, a grey 1px line under it with a **3px dark segment (84px)** under the active tab; after the hero a **black floating bar, radius ~16px, 1100px wide, 60px tall**, course title left, amber pill right, fixed near the bottom of the viewport.
- **Ours (home H2 + wrapper of H3–H8; every inner page):**
  - **Dock strip `kk-dock`** directly under the logo row: white, height 60px, container 1272px; six tabs (Overview · What you'll learn · Agenda · Who it's for · Next cohort · FAQ) as anchor links (`#overview`, `#learn`, `#agenda`, `#who`, `#cohort`, `#faq`), `justify-content: space-between`, Albert Sans 500 1.0625rem #2A2933; under them a 1px #DAD8E0 line across the container; the first tab carries a **3px #2A2933 underline 84px wide** flush on that line; hover/focus moves the 3px underline to the hovered tab (150ms ease). `position: sticky; top: 0; z-index: 20` (no band colour; plain text tabs on white, per stage-a's isomorphism note).
  - **Floating course bar `kk-coursebar`**: ink #2A2933, radius 16px, `width: min(1100px, calc(100% - 32px))`, height 64px, padding 0 8px 0 32px, centred; left: "Media Planning for In-house Teams · Cohort 7 · 3 March 2027" Albert Sans 700 1rem white (the "· Cohort…" part 400 rgba(255,255,255,.72)); right: amber pill "Join cohort 7" (48px tall). Implementation **without a scroll listener**: it is the **last child of the wrapper Group `kk-dockwrap`** that contains H3–H8, with `position: sticky; bottom: 16px; margin-top: 64px`. It therefore rises into view as soon as the wrapper's top passes the viewport bottom (after the hero) and lands in flow at the end of H8. Not visible in the first screen.
- **Do not weaken:** the 3px underline segment on a 1px line; tabs spaced across the full container (not left-packed pills); the bar is ink with radius 16 and a single amber pill, floating (not full-bleed, not a header copy).

### T3 — Overview split + lavender r32 panel with a two-column tick list
- **Source:** Jellyfish "Course overview" + "What you'll learn" (`ref/jf-900.png`, `ref/jf-1800.png`, tok(b)(c)(d)(f)): uppercase section title; left ~40%: an **icon fact list** (amber outline icons — clock, mortar board, pin — 16px text); right column from x≈686 of 1440 (48%): **22px/28.6 weight 500 lede** + 16px/24 body paragraphs; then a **soft tint panel radius 32px** spanning the container with a **two-column list of amber ticks**. D&AD adds the lavender card tint #E9E7F4.
- **Ours (home H3 `#overview` and H4 `#learn`):** H3 = 12-col grid; cols 1–5: h2 "COURSE OVERVIEW" then the fact list (5 facts, §8) with 20px amber outline icons (1.5px stroke, inline SVG: clock, calendar, certificate, pin, people), 1rem/1.5 #2A2933, rows 40px apart; under the facts a 4:3 photo img-03 (radius 0), width 100% of the column. Cols 7–12 (starting x≈48% at 1440): lede Albert Sans 500 1.375rem/1.3 + three body paragraphs (1rem/1.55). H4 = panel `kk-tint` #E9E7F4, **radius 32px**, padding 48px 40px, full container width (1272px): h2 "WHAT YOU'LL LEARN" + line "By the end of the course you will be able to:" + **two-column `<ul>` of 8 items** with 18px amber check icons (#E9A93C, 2px stroke), item text 1.0625rem/1.4 500, row gap 20px, column gap 64px.
- **Do not weaken:** the fact list stays on the left with the long text column starting at ≈48% (not two equal columns, not cards); the panel radius is 32px and the tint lavender; ticks amber; two columns at ≥782px.

### Supporting (D&AD, secondary) — lavender spec card with ruled rows + pill chips + ticker
Used in H8 (next cohort) and on Cohorts, Join, Private, Course: a #E9E7F4 card (radius 0, padding 32px 28px) with the course title (Albert Sans 500 1.5rem/1.3) and **ruled rows** (1px rgba(42,41,51,.14) top rules, row height 48px, label 0.875rem #5C5A66 width 120px, value 1rem #2A2933): Dates · Format · Price · Tutor · Seats. Pill chips (radius 999px, padding 8px 18px, 0.875rem, #F6F5F7 ground; active = #E9A93C ground) above the card. The D&AD ticker becomes the H6 channel ticker (`sp-marquee`).

### Continuation into inner pages (each technique on ≥4 inner pages)
**Inner page head (all inner pages) = T1 at smaller scale:** stage height `clamp(340px, 44vh, 420px)`, the same 12° seam (58% → 49%) and 8px white gap, the page's own pair of photos (§5), the slanted ink plate centred on the seam with eyebrow + page title (Hanken 800 uppercase 3.75rem/1) + one-line lede (no pill unless stated). No logo row. Then the **T2 dock strip** with that page's own anchors; the floating course bar on the pages marked ✔.

| Page | T1 seam head | T2 dock strip (anchors) + floating bar | T3 overview split / lavender panel | D&AD spec card |
|---|---|---|---|---|
| The course | ✔ img-03 \| img-16 | ✔ Overview · Modules · Clinics · Bring · Certificate · FAQ + bar | ✔ facts + lede split; panel "What you'll learn" (8 ticks) | ✔ next cohort card |
| Who it's for | ✔ img-05 \| img-06 | ✔ Inherited a budget · Brief an agency · New channel · Not for you + bar | ✔ one split per audience (facts = "you are…", lede = the problem); panel "You will leave with" per audience | — |
| Cohorts & fees | ✔ img-09 \| img-02 | ✔ Dates · Fees · Included · Terms + bar | ✔ panel "Included in every seat" (6 ticks) | ✔ three cohort cards |
| Join a cohort | ✔ img-09 \| img-10 | ✔ Choose · What we need · Pay · Write | ✔ split: steps left, lede right | ✔ card of the chosen cohort |
| Private cohort | ✔ img-04 \| img-06 | ✔ Format · Steps · Fees · Enquire + bar | ✔ split + panel "What changes in a private cohort" | ✔ private card (format/price/size) |
| Channels | ✔ img-01 \| img-10 | ✔ Search … Influencer (12 anchors, horizontal scroll on mobile) + bar | ✔ each channel row = fact list (buying model, minimum, lead time) left + text right | — |
| Tutors | ✔ img-08 \| img-03 | ✔ seven initials + bar | ✔ split per tutor (facts: teaches, since, module) | — |
| Stories | ✔ img-11 \| img-02 | ✔ Fernway · Brightwater · Halden | ✔ split per story (facts: team, cohort, channels) + panel "What they changed" | — |
| About | ✔ img-03 \| img-09 | ✔ 2024 · The room · A course day · People | ✔ panel "A course day" (daily routine ticks) | — |
| FAQ | ✔ img-16 \| img-10 | ✔ Before · During · After · Money | — (accordion rows) | — |
| Contact | ✔ img-09 \| img-01 | ✔ Address · Hours · Write | ✔ split: facts (address, hours, phone) left, form right | — |
| Newsletter | ✔ img-10 \| img-11 | ✔ The letter · Sign up | ✔ split: facts (cadence, contents) left, form right | — |
T1 on 12 inner pages, T2 on 12 (floating bar on 6), T3 on 11 ✔.

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** Jellyfish's course page opens on a black header and a 718px hero: on the right ~60% a glowing photographic render of **angled planning bars** — blue, white and orange strips with small round markers, like a flighting chart tilted onto a pale floor — fading into **pure black** on the left; over the black, a two-line **uppercase condensed title** ("Media planning for digital marketing"), a 22px lede about planning media around audiences rather than single channels, a 5-star rating line and an **amber "Book this course" pill**. The first screen ends with a pale grey strip of **anchor tabs**. **Story:** plan media around audiences, not around channels; a practical one-day course. **Signature motion:** nothing animates on scroll; the page's movement is structural — the tab strip sticks, and a **black floating course bar with the amber pill** appears once the hero has been scrolled past.

**(2) Our translation (media planning course for in-house brand teams; same composition idea, same motion idea, same image type = photography).** The abstract render of planning bars becomes **the real desk where a plan is made**: a documentary photograph of an in-house brand team's **monitor showing a channel schedule** (coloured bars across week columns, no legible text) on the left of a 12° diagonal, and **printed agency rate cards fanned on a pale table** with a highlighter on the right — the two halves of the job our students inherit: the plan on screen and the prices on paper. The diagonal itself is the reference's angled bar, and three thin 2px bars parallel to it repeat the motif. The black fade becomes the **slanted ink plate** across the seam carrying the uppercase course title "PLAN THE WHOLE BUDGET.", the lede, the amber pill "Join cohort 7" and the cohort line (instead of a rating we cannot claim). The rating/strip foot becomes the **logo row** of six fictional teams already taught (row hero_footer) followed by the **dock strip** of anchor tabs. Motion follows the same "structural" idea: the right photo drifts in slow parallax (`--sp-par: 8%`) behind the static plate and seam, the dock strip sticks, and the ink course bar floats up after the hero.

**(3) KV checklist (all visible in the first screen at 1440×900; #1–#4 and #6 also at 390×844)**

| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Angled coloured planning bars (flighting chart render) | Left photo: a monitor with a channel schedule (rows of muted lavender, grey and one amber bar across week columns, no text), shot so the bars run slightly diagonal; plus three 2px SVG bars (#C9C5DD, 120/180/90px long, 14px apart) drawn parallel to the seam just right of it in the top 30% of the stage | left zone of the hero stage, x 0 → seam (58%→49%), y 80→680 | none (static) | img-01 |
| 2 | Wide bright photo on the right ~60% | Right photo: printed rate cards and media packs fanned on a pale table, a highlighter, a hand marking one card, high-key | right zone, seam → 100%, y 80→680; clip-path on the figure, not on the moving img | `sp-parallax` `--sp-par: 8%` (mobile 6%) | img-02 |
| 3 | Black fade + uppercase condensed title on the left | Slanted ink plate #2A2933 across the seam: eyebrow "Media planning course for in-house brand teams" + h1 "PLAN THE / WHOLE BUDGET." Hanken Grotesk 800 uppercase 4.5rem/0.98 white + lede | centred on the seam, plate `min(640px,46vw)` wide, top 22% of stage | none (no reveal in hero) | — |
| 4 | Amber "Book this course" pill + rating line | Amber pill "Join cohort 7 →" (#E9A93C, ink text) + line "Cohort 7 · starts Wednesday 3 March 2027 · 9 of 16 seats left" 0.9375rem rgba(255,255,255,.78) | inside the plate, under the lede | hover darkens 150ms | — |
| 5 | Pale anchor-tab strip at the foot of the first screen | Dock strip: 6 tabs, 1px line, 3px ink underline 84px under "Overview" | y 776→836 at 1440×900 | `position: sticky; top: 0` | — |
| 6 | (row hero_footer) logo row | Label "Teams who have planned with us" + 6 fictional team wordmarks typeset in our fonts in hairline cells | y 680→776, white band | none | — |

The scene is mandatory: img-01 MUST be a monitor with a bar schedule on an in-house desk and img-02 MUST be printed rate cards on a table. A generic laptop-in-a-meeting or a classroom photo in the hero is a fail. The floating course bar (T2) is part of the concept but intentionally appears only after the hero (as on the reference), so it is not a first-screen KV item.

---

## 3. First-screen composition

**hero_composition: diagonal-split · hero_text: split-over-seam · hero_footer: logo-row · hero_fingerprint: diagonal-split/split-over-seam/logo-row**

- **diagonal-split:** block `kk-hero` = Group, full width, `position: relative`, background #FFFFFF. Child `kk-hero__stage` (position relative, full viewport width, `height: clamp(440px, calc(100svh - 236px), 600px)`; 600px at 1440×900, 564px at 1280×800; `overflow: clip`). Seam variables on the stage: `--kk-seam-top: 58%; --kk-seam-bot: 49%; --kk-gap: 4px`.
  - Left zone: Group `kk-hero__left` (absolute, inset 0) holding `figure` img-01 with `clip-path: polygon(0 0, calc(var(--kk-seam-top) - var(--kk-gap)) 0, calc(var(--kk-seam-bot) - var(--kk-gap)) 100%, 0 100%)`; img `object-fit: cover; object-position: 30% 45%` (the monitor sits in x 8–40%). Static.
  - Right zone: Group `kk-hero__right sp-parallax` (absolute, inset 0, `overflow: clip`, `--sp-par: 8%`; **no clip-path on this group**) → `figure` with `clip-path: polygon(calc(var(--kk-seam-top) + var(--kk-gap)) 0, 100% 0, 100% 100%, calc(var(--kk-seam-bot) + var(--kk-gap)) 100%)` → `img` img-02 (the moving layer), `object-fit: cover; object-position: 70% 50%`.
  - The 8px gap shows the white stage ground = the visible seam. Seam bars: an inline SVG `kk-hero__bars` (`aria-hidden`, absolute, pointer-events none, outside both zones) with three 2px lines #C9C5DD rotated to the seam angle, starting 24px right of the seam at y 6%, 10%, 14%.
  - No gradient scrim on either photo (the plate supplies the dark).
- **split-over-seam:** Group `kk-hero__plate` (absolute; `top: 22%`; `width: min(640px, 46vw)`; `left: calc(53.5% - min(640px, 46vw) / 2)` — the seam's x at the plate's vertical centre), background #2A2933, `clip-path: polygon(64px 0, 100% 0, calc(100% - 64px) 100%, 0 100%)` (edges slanted parallel to the seam), padding 44px 96px 40px 100px. Contents (all left-aligned, white):
  - eyebrow "Media planning course for in-house brand teams" Albert Sans 500 0.8125rem, letter-spacing .08em, uppercase, rgba(255,255,255,.72), margin-bottom 16px;
  - h1 "PLAN THE<br>WHOLE BUDGET." Hanken Grotesk **800, 4.5rem/0.98, letter-spacing −0.02em, uppercase**, #FFFFFF (tok(b) 64px/64 Big Shoulders 700 uppercase; Hanken is wider, so 72px with tight tracking gives the same block weight); at 1280: `clamp(3.5rem, 5.4vw, 4.5rem)`;
  - lede Albert Sans 500 1.25rem/1.35, rgba(255,255,255,.9), max-width 26rem, margin 20px 0 28px: "You inherited a budget and a dozen channels. Two days in the room and two clinics later, you have one plan you can defend.";
  - pill `kk-pill` "Join cohort 7 →" → /join/ (bg #E9A93C, text #2A2933, Albert Sans 700 1rem, padding 13px 32px, radius 999px; hover #D9982C 150ms ease; focus 2px #FFFFFF outline offset 3px);
  - cohort line 0.9375rem rgba(255,255,255,.78), margin-top 16px: "Cohort 7 · starts Wednesday 3 March 2027 · 9 of 16 seats left".
  The plate is a sibling of both zones (never inside the moving layer). Localisation: the h1 may wrap to 3 lines in fr/de (plate grows downward; keep ≥3.5rem at 1440); CJK h1 not uppercase, Noto Sans TC/JP 700 at 0.75× (3.375rem).
- **logo-row:** Group `kk-logos` under the stage, white, height 96px, container 1272px, top and bottom 1px #E2E0E8. Grid of 7 cells separated by 1px #E2E0E8 vertical rules: cell 1 = label "Teams who have planned with us" (Albert Sans 500 0.8125rem, uppercase, .08em, #5C5A66, max-width 140px); cells 2–7 = six fictional team wordmarks (§8) typeset as text, #5C5A66, each a different treatment from our two fonts so they read as logos: Hanken 800 caps 1.125rem / Albert Sans 400 lowercase 1.375rem / Hanken 500 with .2em tracking 0.9375rem / Albert Sans 700 italic-free 1.25rem / Hanken 300 1.5rem / Albert Sans 500 small-caps 1.0625rem. Static, no reveal, no marquee. Each cell links to /stories/ only for the three teams that have stories (Fernway, Brightwater, Halden); others are plain text.
- **Dock strip:** `kk-dock` (T2) directly under the logo row, 60px.
- **Header (nav top-bar, one menu only):** 80px (tok(c)), solid #2A2933, `box-shadow: 0 1px 2px rgba(0,0,0,.05)` (tok(d)), not sticky (the dock strip is the sticky element). Container 1340px. Left: wordmark "Koukoku" Hanken 800 + " Academy" Hanken 400, 1.25rem, #FFFFFF. Centre/right: one navigation block — The course · Who it's for · Cohorts & fees · Channels · Tutors · Stories · About (Albert Sans 500 1rem, #FFFFFF, gap 32px; hover underline 2px #E9A93C offset 8px); language switcher (0.875rem rgba(255,255,255,.78)); then the amber header pill "Join cohort 7" (same `kk-pill`, padding 11px 24px) — the reference's header "Contact us" pill. Below 1200px the nav collapses to the menu toggle (overlay); the header pill stays down to 600px.
- **Vertical budget at 1440×900:** header 80 + stage 600 + logo row 96 + dock 60 = **836** ✔ (all six KV items above the fold). At 1280×800: 80 + 564 + 96 + 60 = **800** ✔; plate width 589px, h1 69px.
- **Mobile 390×844:** header 64px (wordmark 1.0625rem + menu toggle; header pill hidden). Stage 390×300 with **the same diagonal** (seam 62% → 45%, gap 6px; img-01 left `object-position: 20% 50%`, img-02 right), parallax kept (`--sp-par: 6%`), seam bars hidden. The plate is **in flow** below the stage (static, not absolute): `margin: -40px 16px 0` so it overlaps the bottom of the seam (split-over-seam kept), clip-path `polygon(24px 0, 100% 0, 100% 100%, 0 100%)` (only the top-left corner slanted), padding 28px 24px 28px; h1 **2.75rem/1** (3 lines), lede 1.0625rem, pill full width 52px tall, cohort line 0.875rem. Then logo row as a 2-column grid (label spans both, 3 rows × 2 wordmarks, 1px rules, sizes ×0.85). Then the dock strip as a horizontal scroll row (`overflow-x: auto; scroll-snap-type: x`; no reveal on its children). **No vertical text, no absolutely positioned labels over text**; the only overlap is the in-flow plate over the photo bottom, with nothing written on the photo.
- **First-screen saturated share:** row note = min(30%, reference). Reference measured **22.1%** (tok(a)); stage-a target **≤12%** (quiet row) → design cap **≤12%**; the script limit 15% (`scripts/check-first-screen.py`) must pass. Amber appears only in two pills and one bar inside img-01. img-01's bars must be muted (lavender/grey with one amber bar); img-02 high-key white/grey paper. If >12%: regenerate img-01 with greyer bars; never shrink the pill.

---

## 4. Home blocks (order fixed)

Section titles follow the reference: **uppercase Hanken Grotesk 800 2.75rem/1.1, −0.015em, #2A2933** (tok(b) h2 40px/48px uppercase), left-aligned at the container edge, margin-bottom 40px. Container 1340px max with 1272px content (tok(c)); side padding `clamp(16px, 5vw, 84px)`; section gap 96px (tok(c)). Ground #FFFFFF unless stated.

| # | Block (pattern slug) | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 0 | header | one top bar, one menu | §3 | — | — |
| H1 | hero | the scene + the next cohort | §3: diagonal-split stage (img-01 \| img-02) + slanted ink plate + logo row | img-01, img-02 | eyebrow + h1 (4 words) + lede (25 words) + pill + cohort line + 6 wordmarks |
| H2 | dock | in-page navigation (T2) | §1 T2 dock strip, sticky | — | 6 tab labels |
| H3 | overview (id `overview`) | what the course is | T3 split: cols 1–5 h2 "COURSE OVERVIEW" + 5 facts (icons) + img-03 4:3; cols 7–12 lede (1.375rem/1.3 500) + 3 paragraphs (§4.1). Section opens the `kk-dockwrap` wrapper. `sp-reveal sp-reveal--up` on the text column; `sp-stagger` on the fact list with `sp-reveal sp-reveal--up` per fact | img-03 | lede 35 words + 3 × ~60 words |
| H4 | learn (id `learn`) | outcomes | T3 lavender r32 panel, two-column list of 8 amber ticks (§8). `sp-stagger` on the list, `sp-reveal sp-reveal--up` per item | — | 8 × 12–16 words |
| H5 | agenda (id `agenda`) | the four modules + clinics | h2 "COURSE AGENDA"; **two equal columns, gap 120px** (tok(c) agenda); each column holds two modules (col 1: M1, M2 = Day 1; col 2: M3, M4 = Day 2). Module: kicker "Day 1 · 09:30–12:30" Albert Sans 500 0.8125rem uppercase .08em #5C5A66 → title Albert Sans 700 1.125rem (tok(b) h3 16px 700) → 5 bullets (disc #E9A93C, 1rem/1.6, row 26px tok(c)). Under both columns a full-width ruled row (1px #DAD8E0 above and below, 72px tall) with the two clinics: "Clinic 1 · Wed 17 March 2027 · 16:00–17:30 online — bring your draft plan" and "Clinic 2 · Wed 31 March 2027 · 16:00–17:30 online — present it to the group", then text link "The full syllabus →" /course/. `sp-stagger` on each column, `sp-reveal sp-reveal--up` per module | — | 4 × (title + 5 × 8 words) + clinics |
| H6 | channels-ticker | the dozen channels (D&AD ticker) | full-bleed band #F6F5F7, height 72px, top/bottom 1px #E2E0E8; `sp-marquee`: the 12 channels (§8) in Hanken 500 1.5rem #5C5A66 separated by a 6px amber square; inner group duplicated once `aria-hidden="true"`. Theme CSS `.kk-ticker .sp-marquee > * { animation-duration: 48s }` | — | 12 words |
| H7 | who (id `who`) | **audience gateway** (page_structure) | (a) **parallax photo band**: Group `kk-band sp-parallax` full-bleed, height `min(70svh, 620px)`, `--sp-par: 10%` (mobile 7%), `figure>img` img-04 (team at a wall schedule); foreground (outside the layer) a white card bottom-left (container edge, `bottom: 56px`, width 480px, padding 32px 36px, radius 0): h2 "WHO IT'S FOR" + 1 sentence "Three people tend to arrive on the first morning. Most teams send one of each." (b) **gateway, asymmetric masonry** below the band, 12-col, gap 32px: **large card** cols 1–7 (img-05 **4:3**, then kicker "01 · You inherited a budget", title Albert Sans 700 1.5rem/1.3, 2 sentences, link "Read more →" `/who-its-for/#inherited`); right cols 8–12 **two stacked horizontal cards** offset down 64px (`margin-top: 64px`): photo **1:1** 180px left (img-06; img-07) + kicker/title/1 sentence/link right (`#agency`, `#new-channel`), separated by 1px #DAD8E0. `sp-reveal sp-reveal--up` on the large card; `sp-stagger` on the right stack | img-04, img-05, img-06, img-07 | 18 + 3 × ~40 words |
| H8 | cohort (id `cohort`) | the single way to join | 12-col: cols 1–5 photo img-08 **3:4** (tutor at the wall chart), radius 0; cols 6–12: h2 "NEXT COHORT", pill chips row ("Open cohort" active amber, "Team of four", "Private cohort" → /private/) then the **D&AD lavender spec card** (§1 supporting): title "Media Planning for In-house Teams — Cohort 7" + ruled rows: Dates "Wed 3 & Thu 4 March 2027 · clinics 17 & 31 March" · Format "Two days in the Planning Room, Westmere + two online clinics" · Price "€1,450 per seat (excl. VAT)" (nowrap) · Tutor "Ines Achterberg with Tomasz Reyes" · Seats "9 of 16 left"; under the card **one** amber pill "Join cohort 7 →" /join/ + text link "All dates and fees →" /cohorts/. `sp-reveal sp-reveal--up` on the photo only (not on rows with prices). The wrapper's sticky course bar lands after this block | img-08 | 2 sentences + card |
| H9 | faq (id `faq`) | objections | 12-col: cols 1–4 h2 "FAQS" + 1 sentence + link "All questions →" /faq/; cols 6–12 six `details/summary` rows (§8 FAQ 1–6): summary Albert Sans 700 1.125rem, 1px #DAD8E0 rules, 24px padding, plus/minus 16px icon right; answers 1rem/1.55 max 60ch. Closed by default; no reveal | — | 6 Q + 6 × 40 words |
| H10 | journal | news | #F6F5F7 band, padding 96px 0. h2 "FROM THE JOURNAL" + link "All notes →" right. Three rows (query loop, 3 latest posts): featured image **3:2, 200×133** left, date "1 December 2026" 0.875rem #5C5A66, category chip (radius 999, 1px #C9C5DD, 0.75rem), title Albert Sans 700 1.25rem, 1-line excerpt; rows separated by 1px #DAD8E0, padding 28px 0. `sp-stagger` + `sp-reveal--up` on rows | img-09, img-10, img-11 (post featured images) | from posts |
| F | footer | address, links, newsletter | ink #2A2933, padding 80px 0 32px, 4 columns: (1) wordmark + address + hours; (2) The course links; (3) About/Stories/Journal/FAQ/Contact; (4) **"The Flighting Note"** title (Hanken 800 uppercase 1.25rem white) + 1 sentence + **newsletter form slot** (§12, dark tokens). Bottom line 0.8125rem rgba(255,255,255,.6) + legal links. No reveal | — | ~50 words |

**Photo positions on home: 11** (img-01 … img-11, ≥8 ✔), all different, none repeated.
**Home words (en):** H1 ≈45 + H3 ≈215 + H4 ≈110 + H5 ≈200 + H7 ≈140 + H8 ≈60 + H9 ≈270 + footer ≈50 ≈ **1,090** (≥250 ✔; H3 holds 3 narrative paragraphs ✔).

### 4.1 H3 narrative paragraphs (draft; rewrite freely, keep the facts)
- **Lede:** "Most in-house planners never chose their budget. They inherited it — with a dozen channels, last year's invoices and an agency plan nobody on the team wrote. This course is for that moment."
- **P1:** "Over two days in the Planning Room in Westmere, sixteen people from in-house brand teams take one real budget apart. We start with last year's spend by channel and by audience, decide which commitments are fixed and which are habits, and put the people you need to reach in front of the channels you happen to own."
- **P2:** "On the second day you build a twelve-week schedule by hand: the mix, the flighting, the rate cards and the test cells. Then you write the one-page report your managing director will actually read, and the brief your agency should have been given in the first place."
- **P3:** "Two online clinics follow over four weeks. In the first, you bring the draft plan for your own budget and a tutor reviews it with three other teams; in the second, you present it. You leave with a plan you can defend, a certificate of completion and a cohort you can call."

### 4.2 Comparison with recent homes (structure must not repeat)
| Theme | Home order |
|---|---|
| Henshu Studio | split hero on slate panel + logo row → studio note → case essay → dark ruled cover shelf → case essay → flat-plan strip → parallax press band → case → commission → letter band |
| Enshu Academy | full-bleed photo + tick strip + booking bar → film stage + drill clock → staggered masonry → ghost statement band → square row → cohort cards → private → journal rows → letter/contact |
| Shokan Studio | sunflower field hero with stamps → bubble chips + cards → lifecycle node map → teardown rows → pricing → request |
| Kikaku Office | slit-to-window hero on emerald → dashed-spine rows → device-frame band → cases → contact |
| **Koukoku Academy** | **diagonal two-photo seam + slanted ink plate + logo row → sticky anchor dock → overview split (facts + photo left, lede right) → lavender r32 tick panel → two-column agenda + clinic row → channel ticker → parallax band + 1-large/2-stacked audience gateway → photo + lavender spec card → FAQ accordion → journal rows; ink course bar floating over H3–H8** |

Why not alike: no recent hero uses a diagonal seam between two photographs or a slanted plate across it (Henshu's split is a vertical panel/photo split; Kikaku's is a slit window); none has a sticky anchor dock or a floating course bar; none has a lavender radius-32 tick panel, a two-column agenda, a ticker band or an FAQ accordion; the gateway is one large card plus two stacked horizontal cards (not Enshu's three staggered columns); the cohort block is a single ruled spec card beside one photo (not dated glass cards). Avoided per stage-a: dark grid stage, ruled cover shelf, vertical timeline/spine, ghost statement band, case-essay stages. Shared ideas (logo row from the row's hero_footer; a journal near the end) use different forms: typeset wordmarks in a 7-cell hairline row under a diagonal stage, and journal rows with 3:2 thumbnails on an off-white band.

---

## 5. Inner pages (12 pages + Journal list + 1 post; main menu = 7, footer = the rest)

| Page | Slug | Key content | Techniques | Images (no repeat within the page) | Form |
|---|---|---|---|---|---|
| The course | course | overview split (facts + lede); lavender panel "What you'll learn" (8); the four modules hour by hour (§8 course day) as four sections with kicker/title/5–7 bullets; the two clinics; what to bring (last year's spend by channel, one current agency plan, a laptop); certificate of completion (not accredited); 6 FAQs | T1, T2+bar, T3, spec card | head img-03 \| img-16; img-08 (M3 module photo 3:2), img-11 (M1 photo 3:2) | — |
| Who it's for | who-its-for | three audiences (`#inherited`, `#agency`, `#new-channel`), each: who you are, the problem in your words, what you will do differently, which modules matter most; "Not for you if…" (agency media buyers, people wanting platform certification) | T1, T2+bar, T3 | head img-05 \| img-06; img-07, parallax band img-04 | — |
| Cohorts & fees | cohorts | three cohort spec cards (C7, C8, C9); **price table** (6 rows, §8); lavender panel "Included in every seat"; booking & cancellation terms | T1, T2+bar, T3, spec cards | head img-09 \| img-02; img-08 | — |
| Join a cohort | join | booking: pick a cohort, seats, what we need (names, roles, team, invoice address), seats held 7 days, invoice payable in 21 days | T1, T2, T3, spec card | head img-09 \| img-10; img-03 | **contact slot (booking)** + mailto fallback "Write to join a cohort" |
| Private cohort | private | the course run for one company at its office (up to 12), built on its own budget; 4 steps (§8); fees; what changes; enquiry | T1, T2+bar, T3, spec card | head img-04 \| img-06; img-03 | **contact slot (enquiry)** + mailto fallback "Write to plan a private cohort" |
| Channels | channels | the 12 channels (§8): what each is good for, how it is bought (auction, rate card, programmatic, sponsorship deal), typical minimum spend in our examples, lead time, what to ask the agency; rows with T3 fact list left + text right | T1, T2+bar, T3 | head img-01 \| img-10; img-02 (between rows 6 and 7, full-width 21:9 parallax band `--sp-par: 8%`) | — |
| Tutors | tutors | the seven people (§8): role, what they teach, background in one paragraph; four with photos, three with initials in 1:1 ink squares | T1, T2+bar, T3 | head img-08 \| img-03; img-12, img-13, img-14, img-15 | — |
| Stories | stories | three stories (§8), each: team, cohort, the budget they inherited, what they changed, a quote; lavender panel "What they changed" | T1, T2, T3 | head img-11 \| img-02; img-05, img-07, img-06 | — |
| About | about | founded 2024 by Ines Achterberg; the Planning Room; "A course day" (daily routine, §8) in a lavender panel; the people behind it; what we do not do (no media buying, no platform certifications, no guaranteed results) | T1, T2, T3 | head img-03 \| img-09; img-12, img-04 | — |
| FAQ | faq | 12 questions in four groups (Before · During · After · Money), accordion rows | T1, T2 | head img-16 \| img-10 | — |
| Contact | contact | address, hours, phone, emails, how to get there (tram 3, 4 minutes on foot; step-free); split facts left + form right | T1, T2, T3 | head img-09 \| img-01 | **contact slot** + mailto fallback "Write to us" |
| Newsletter | newsletter | standalone subscribe page: what "The Flighting Note" is, cadence, three recent subjects, form | T1, T2, T3 | head img-10 \| img-11 | **newsletter slot** |
| Journal | journal | posts list (role `posts`, empty content, no template) | archive head = T1 at 340px with img-09 \| img-02 | post featured images | — |
| Post | cohort-7-opens-3-march-2027 | "Cohort 7 opens: 3 March 2027", category Cohorts, tags cohorts, planning; featured img-09 | single template with a 21:9 featured image under a slanted-plate title band | img-09 | — |

Other demo posts: "Reading a rate card without the sales deck" (Planning; tags rate-cards, planning; img-10) and "Why we start with last year's invoices" (Notes; tags budgets, planning; img-11).
theme-meta `pages`: home, about, news (→ Journal), article (→ the Cohort 7 post), category (Cohorts), tag (planning), newsletter (→ Newsletter page, standalone), contact (→ Contact page). Reachable pages ≥9 ✔. Templates: `tag.html` copied from archive (label TAG). Main menu: The course · Who it's for · Cohorts & fees · Channels · Tutors · Stories · About. Footer: FAQ · Journal · Newsletter · Private cohort · Join a cohort · Contact.

---

## 6. Colour (reference relationships kept; black moved to the row's mauve ink)

| Role | Hex | Share (page / first screen) | Source token |
|---|---|---|---|
| Surface | **#FFFFFF** | ~45% / ~15% | tok(a) surface #FFFFFF ~45%, unchanged |
| Ink (header, hero plate, floating bar, footer, all headings and body text) | **#2A2933** | ~14% / ~22% | tok(a) ground #000000/#1A1A1A → mauve-tinted ink (lightness +4% over #1A1A1A, hue from row hex). *Reason:* the row palette (usuzumi, thin ink) is a mauve grey; pure black would break the row and repeat Enshu's ink |
| Mauve (secondary text, labels, wordmarks, icons' secondary strokes, ticker text) | **#5C5A66** | text / ~5% | row hex; replaces tok(a) secondary #494949 / #6E6E6E (same role, between them in lightness) |
| Off-white (ticker band, journal band, chips) | **#F6F5F7** | ~8% / 0 | tok(a) #F6F5F7, unchanged |
| Lavender tint (r32 panel, spec cards) | **#E9E7F4** | ~7% / 0 | tok(a) D&AD card tint #E9E7F4 (secondary site); replaces Jellyfish #FEF3E0. *Reason:* common.md forbids defaulting to beige/cream and the row is mauve; D&AD's lavender is a measured reference token in the same role |
| Hairlines | #DAD8E0 (dock line, rules), #E2E0E8 (logo row cells), rgba(42,41,51,.14) (spec card rows) | lines | tok(f) tab-strip grey line; ours tinted to mauve |
| Seam bars | #C9C5DD | lines | ours (lavender, −10% lightness) |
| **Accent** (pills, ticks, icons, bullets, ticker squares, active chip) | **#E9A93C** dusty amber; hover **#D9982C** | <2% / <1.5% | tok(a) #F8B133, lightness −5% and chroma reduced. *Reason:* the row is quiet; full #F8B133 next to mauve reads as a sale banner. Same positions and share as the reference |
| Text on accent | #2A2933 | — | tok(d) black text on amber |
| Error / success (forms only) | see §12 | — | ours |

Contrast: #2A2933 on #FFFFFF 14.6:1 ✔; #5C5A66 on #FFFFFF 6.6:1 ✔ (on #E9E7F4 5.4:1 ✔, on #F6F5F7 6.1:1 ✔); #FFFFFF on #2A2933 14.6:1 ✔; #2A2933 on #E9A93C 7.1:1 ✔; rgba(255,255,255,.72) on #2A2933 ≈ 8.4:1 ✔.
**First-screen saturated share: cap ≤12%** (min(30%, reference 22.1%) → stage-a quiet target 12%; script limit 15% must pass). No section filled with amber; no large mauve-violet fields.

---

## 7. Type (font_direction: sans)

- **Latin headings/display:** Hanken Grotesk (variable woff2, weights 300–800 used: 300, 400, 500, 800). **Latin body/UI:** Albert Sans (variable woff2, 400, 500, 700). Both OFL, self-hosted in `assets/fonts/`, declared in theme.json `settings.typography.fontFamilies` **with `fontFace`** (editor iframe and front end load the same files; never only `wp_enqueue` / `@font-face` in style.css); every file listed in theme-meta `fonts[].files` with license + `licenseFile`; family names in readme.txt.
- **CJK (sans = gothic/hei, never Mincho/serif):** headings Noto Sans TC (zh-TW subset woff2) / Noto Sans JP (ja subset woff2), bundled and declared in theme.json fontFace; use the Hokuto/Hada subset workaround (the zh subset script is broken). Body stacks use system CJK sans and must **not** include the bundled Noto families or any Japanese font in zh (repo rule). style.css will have `:lang(` rules → copy `shared/inc/editor-lang.php` unchanged to `inc/editor-lang.php` and `require_once` it in functions.php (check-editor-fonts.mjs must pass in en and zh-TW).
- **Stacks:**
  - display en/fr/de: `"Hanken Grotesk", "Helvetica Neue", Arial, sans-serif`
  - body en/fr/de: `"Albert Sans", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif`
  - `:root:lang(zh*)` display: `"Hanken Grotesk", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`; body: `"Albert Sans", "PingFang TC", "Microsoft JhengHei", sans-serif`
  - `:root:lang(ja)` display: `"Hanken Grotesk", "Noto Sans JP", "Hiragino Sans", "Yu Gothic", sans-serif`; body: `"Albert Sans", "Hiragino Sans", "Yu Gothic", "Meiryo", sans-serif`
- **Scale** (16px root; theme.json fontSizes slugs in brackets; source token after):
  | Use | Size / weight / line-height |
  |---|---|
  | Hero h1 [`display`, the largest] | **4.5rem** / Hanken 800 / 0.98, −0.02em, uppercase (≥4.25rem ✔) — tok(b) h1 64/64 Big Shoulders 700 uppercase; 1280 `clamp(3.5rem, 5.4vw, 4.5rem)`; 390 2.75rem |
  | Inner page title [`title`] | 3.75rem / Hanken 800 / 1, −0.02em, uppercase; 390 2.25rem |
  | Section h2 [`h2`] | 2.75rem / Hanken 800 / 1.1, −0.015em, uppercase — tok(b) h2 40/48; 390 2rem |
  | Card / gateway title [`h3`] | 1.5rem / Albert Sans 700 / 1.3 |
  | Module title, FAQ summary | 1.125rem / Albert Sans 700 / 1.35 — tok(b) h3 16px 700 |
  | Lede [`lede`] | 1.375rem / Albert Sans 500 / 1.3 — tok(b) lede 22/28.6 500 |
  | Body [`base`] | 1rem / Albert Sans 400 / 1.55 — tok(b) 16/24 |
  | Tabs | 1.0625rem / Albert Sans 500 / 1 |
  | Small, captions, dates [`small`] | 0.875rem / 400 / 1.5 |
  | Eyebrows, kickers, labels | 0.8125rem / Albert Sans 500 / 1.2, uppercase, .08em |
  | Buttons | 1rem / Albert Sans 700 — tok(b) button 16px 700 |
  | Ticker | 1.5rem / Hanken 500 |
- zh-TW / ja: heading sizes ×0.75, weight 700, no uppercase, no negative tracking; body line-height 1.85. fr/de: `hyphens: auto` on body and h2/h3 (not on h1). No italic anywhere.

---

## 8. Fixed facts (brand.md must match; identical in every language)

- **Name / place:** Koukoku Academy — a media planning course for in-house brand teams. **The Planning Room, 2nd floor, 18 Canal Yard, Westmere** (fictional). Founded **2024** by **Ines Achterberg**. First cohort March 2025; three open cohorts a year (March, June, October); **6 cohorts run, 88 people from 34 teams** (the next is Cohort 7).
- **Course:** "Media Planning for In-house Teams" — **2 days in the room + 2 online clinics over 4 weeks**; **16 seats** per cohort; 2 tutors in the room; certificate of completion (not an accredited qualification). Language of instruction: English (materials in en/fr/de).
- **Hours:** office Mon–Fri 09:00–17:30; course days doors 09:00, **09:30–17:00**, lunch 12:30–13:30; clinics **16:00–17:30** online. Closed weekends and public holidays.
- **A course day (daily routine; used by H5, The course, About):** 09:00 doors, coffee, your budget sheet on the table · 09:30 module (morning) · 11:00 break · 12:30 lunch · 13:30 module (afternoon) · 15:15 break · 16:30 plan review at the tables · 17:00 close.
- **Modules (4):**
  | # | When | Title | Five bullets (short) |
  |---|---|---|---|
  | M1 | Day 1 · 09:30–12:30 | Read the budget you inherited | last year's spend by channel and audience · fixed commitments vs habits · contracts already signed · what the agency plan assumed · the one-page budget map |
  | M2 | Day 1 · 13:30–17:00 | Audiences before channels | three audiences per brand · moments they can be reached · reach and frequency in plain numbers · which channel does which job · cutting channels you only own by habit |
  | M3 | Day 2 · 09:30–12:30 | The schedule: mix, flighting, rate cards | a twelve-week flighting chart by hand · reading a rate card · what is negotiable · test cells and holdouts · always-on vs bursts |
  | M4 | Day 2 · 13:30–17:00 | Measure, report, re-plan | one KPI per stage · the one-page monthly report · when to move money mid-flight · the agency brief · presenting the plan |
  Clinics: **Clinic 1** (week 2) review of your draft plan in groups of four · **Clinic 2** (week 4) present your plan.
- **What you'll learn (8 ticks):** read an inherited budget and separate fixed commitments from habits · define three audiences and the moments they can be reached · choose channels by the job they do, not by who owns them · build a twelve-week flighting schedule · read a rate card and know what is negotiable · set up a test cell and a holdout · write a one-page monthly report · brief an agency with a plan they can follow.
- **Facts list (home H3, The course):** 2 days in the room + 2 online clinics · Next cohort: 3 March 2027 · Certificate of completion · The Planning Room, Westmere · 16 seats per cohort.
- **Cohorts:** **Cohort 7** — Wed 3 & Thu 4 March 2027, clinics Wed 17 & Wed 31 March 2027, **9 of 16** seats left · **Cohort 8** — Wed 2 & Thu 3 June 2027, clinics 16 & 30 June, 14 of 16 left · **Cohort 9** — Wed 6 & Thu 7 October 2027, clinics 20 October & 3 November, 16 of 16 left.
- **Price list (6 rows; EUR, VAT excluded):**
  | Item | Detail | Price |
  |---|---|---|
  | Open cohort seat | 2 days + 2 online clinics, one person | €1,450 |
  | Team of four | four seats in one cohort | €5,200 |
  | Clinic-only pass | the two online clinics again, for alumni | €290 |
  | Plan review | written review of your current plan + 60-minute call | €1,900 |
  | Agency brief workshop | half day at your office, up to 10 people | €4,600 |
  | Private cohort | the full course at your office, up to 12 people | €11,800 |
  Included in every seat: lunch and coffee on both days, the printed planning workbook, the budget-map and flighting templates, both clinics, certificate. Seats held **7 days**; invoice payable in **21 days**. Free transfer to another cohort until **14 days** before day 1; 50% refund between 14 and 7 days; none after.
- **Private cohort (4 steps):** 01 Scope call, 45 minutes · 02 We read your budget and plans, 2 weeks · 03 Two course days at your office · 04 Two clinics on your real plan. We sign your NDA; your numbers stay yours.
- **12 channels (ticker, Channels page; this order):** Search · Paid social · Online video · Connected TV · Linear TV · Audio & podcasts · Out-of-home · Retail media · Print · Sponsorship · Affiliates · Influencers.
- **Audiences (gateway):** 01 **You inherited a budget** (brand or marketing manager taking over a budget planned by someone else) · 02 **You brief an agency** (in-house lead who signs off the agency's plan) · 03 **You own a new channel** (a channel specialist now asked to plan across all of them).
- **People (7, all fictional):** Ines Achterberg — founder and lead tutor (M1, M4) · Tomasz Reyes — tutor, flighting and rate cards (M3) · Amara Okafor — tutor, audiences and research (M2) · Jun Halvorsen — tutor, measurement and reporting (M4) · Clara Dubois — agency brief workshop lead · Ravi Menon — clinic lead (online clinics) · Elsa Lindgren — cohort coordinator (bookings and office). Photos: Ines img-12 (and img-08 at the wall chart), Tomasz img-13, Amara img-14, Jun img-15; Clara, Ravi and Elsa as initials squares.
- **Stories (3, fictional teams):** (1) **Fernway Outdoor** — outdoor clothing brand, marketing team of 3; Cohort 4 (March 2026); inherited a budget spread over 11 channels; rebuilt it into a 7-channel, twelve-week schedule with two test cells. Quote: "For the first time I could explain every line of the plan to our finance director." — Head of Brand, Fernway Outdoor. (2) **Brightwater Coffee** — coffee roaster with its own shops; Cohort 5 (June 2026); replaced a 14-tab agency report with the one-page monthly report. Quote: "The report fits on one page, so people read it." (3) **Halden Home** — homeware retailer; private cohort, September 2026, 11 people; wrote their first agency brief together and moved retail media into the main plan. Quote: "We stopped planning channel by channel."
- **Logo row (6 fictional teams):** Fernway Outdoor · Brightwater Coffee · Halden Home · Oakline Bikes · Tessel Skincare · Northmill Foods.
- **FAQ (home 1–6; FAQ page has 12):** 1 Do I need media buying experience? (No; you need a budget you are responsible for.) · 2 Can I bring my real numbers? (Yes; they stay on your laptop and in your workbook.) · 3 What if I miss a clinic? (Join the next cohort's clinic at no cost.) · 4 Is it online? (The two days are in Westmere; only the clinics are online.) · 5 Can my agency come? (Agency staff may join private cohorts; open cohorts are for in-house teams.) · 6 How do we pay? (Invoice, payable in 21 days.)
- **Journal posts:** 1 December 2026 · Cohorts · "Cohort 7 opens: 3 March 2027" (img-09) · 18 November 2026 · Planning · "Reading a rate card without the sales deck" (img-10) · 4 November 2026 · Notes · "Why we start with last year's invoices" (img-11).
- **Newsletter:** "The Flighting Note", monthly, the **first Thursday of each month at 08:00**: one chart, one rate-card question, the next cohort dates.
- **Contact:** hello@koukoku-academy.example (general, Contact fallback) · cohorts@koukoku-academy.example (Join fallback and newsletter fallback recipient) · private@koukoku-academy.example (Private cohort fallback) · +00 20 7946 0523. Tram 3 to Canal Yard, 4 minutes on foot; step-free, lift to the 2nd floor.
- Never claim guaranteed results, awards, real media owners, real brands or real people.

---

## 9. Scroll effects & parallax

Three effect families on home (limit 3): **parallax**, **reveal-up with stagger**, **marquee**; plus the reference's structural CSS sticky (dock strip, floating course bar; not sp classes). Set on `.sp-reveal` in style.css (variables only; sp-scroll files copied unchanged): `--sp-dur: .6s`, `--sp-dist: 24px`, `--sp-ease: cubic-bezier(0,0,.2,1)` (stage-a: rise ≤24px, 600ms, ease-out).

| Effect | sp-* class | Block | Source (reference) | Trigger / time / easing |
|---|---|---|---|---|
| **Parallax — hero (required)** | `sp-parallax` on `kk-hero__right` (moving layer = `figure>img` img-02; clip-path on the figure). Left photo, seam, bars, plate, logo row are **outside** the layer | H1 | Jellyfish hero: the planning-bar render is static, but the page reads as a still stage with the course bar moving over it; stage-a assigns slow photo parallax to KV #2 | CSS scroll-driven (`animation-timeline: view()`), sp-scroll.js IO fallback; `--sp-par: 8%` desktop, `6%` <782px; linear |
| **Parallax — who band** | `sp-parallax` on `kk-band` (`figure>img` img-04); white card is a sibling, not in the layer | H7; Who it's for; Channels (img-02 band) | stage-a "second one on a full-width photo band in who it's for" | `--sp-par: 10%` desktop / `7%` mobile (Channels band 8%) |
| Parallax — inner heads | `sp-parallax` on each inner head's right zone | all inner heads | same as hero | `--sp-par: 6%` all widths |
| Reveal up + stagger | `sp-stagger` on the parent, `sp-reveal sp-reveal--up` on children | H3 text column + fact list; H4 tick list; H5 modules; H7 large card + right stack; H8 photo; H10 rows; section h2s H3–H10 | Jellyfish content sections are static; stage-a's chosen equivalent (sp-reveal--up on overview text, sp-stagger on tick list) | IntersectionObserver, 0.6s, `cubic-bezier(0,0,.2,1)`, 24px, stagger 0.12s |
| Marquee | `sp-marquee` on the H6 ticker (inner group duplicated once, `aria-hidden="true"`) | H6 channel ticker | D&AD ticker `marquee` 10s linear infinite (tok(g)) | linear infinite; theme CSS `animation-duration: 48s` (12 long items; D&AD's 10s is for 4 short items — same speed ≈ 60px/s) |
| Sticky dock (CSS) | none — `position: sticky; top: 0` on `kk-dock` | H2 + inner docks | Jellyfish sticky tab strip | instant; underline moves on hover/focus 150ms ease |
| Floating course bar (CSS) | none — `position: sticky; bottom: 16px` as last child of `kk-dockwrap` | over H3–H8 | Jellyfish fixed bar shown after the hero (no transition) | rises with the scroll, no transition |

- No reveal in the hero, logo row, dock strip, the course bar, the FAQ accordion, the price table, the spec-card rows, any form (Join, Private, Contact, Newsletter, footer) or legal text. Ticker children carry no reveal. No custom scroll listeners, no GSAP/Lenis/AOS.
- Parent of sticky elements uses `overflow: clip` never `hidden`; `html, body { overflow-x: clip }`.
- Verify with `check-parallax.mjs` (displacement ≥6px desktop and mobile, 0 under reduced motion; ≥3 reveals hidden before entering, none left transparent at the bottom). Screenshots and gates use `?sp-static`.

---

## 10. Images (16; one STYLE for all)

**Imagery: photo** (stage-a IMAGERY = photo → real documentary photography STYLE). Jellyfish's hero is a photographic render and D&AD uses documentary event photos; we use real high-key documentary photographs of in-house planning work.

STYLE: `High-key documentary photograph, bright natural daylight from large windows, white and pale grey surfaces with soft lavender-grey and muted mauve accents and only a small touch of warm amber, low colour saturation, gentle soft shadows, 35mm lens, honest unposed moment in a modern international office or training room, diverse adult professionals in plain smart-casual clothes, printed planning sheets, rate cards and laptops, calm focused mood, no text, no letters, no numbers, no legible screens or paper, no logos, no brands`

| id | Subject / composition | Ratio / px | Used on (★ = home) |
|---|---|---|---|
| img-01 | **KV left.** An in-house desk by a window: a large monitor showing a schedule of horizontal bars across week columns (muted lavender, grey, one amber bar; no text), shot from a low three-quarter angle so the bars run slightly diagonal; a hand on a mouse, a coffee cup, a printed sheet; monitor in the left-centre of the frame | 3:2, 1800×1200 | ★ H1 left zone; Channels head; Contact head |
| img-02 | **KV right.** Printed rate cards and media packs fanned on a pale table, a yellow-amber highlighter, a pen, a hand marking a row (cells and blocks only, nothing legible); high-key, overhead-oblique | 3:2, 1800×1200 | ★ H1 right zone (parallax); Cohorts head; Stories head; Channels band |
| img-03 | The Planning Room in use: two long tables of eight, laptops and printed schedules, a tutor standing by a wall chart, daylight | 4:3, 1600×1200 | ★ H3 overview; The course head; Tutors head; About head; Join; Private |
| img-04 | **Who band.** Wide: four people of an in-house team at a wall where a twelve-week schedule is built from paper strips in rows (no writing), one person moving a strip, daylight | 21:9, 2000×857 | ★ H7 parallax band; Who it's for band; Private head; About |
| img-05 | A brand manager alone at a desk with a thick folder of last year's invoices open and a laptop, pen in hand, thinking | 4:3, 1600×1200 | ★ H7 gateway large (01); Who it's for head; Stories (Fernway) |
| img-06 | An in-house lead across a table from two agency planners reviewing a printed plan together, seen from the side | 1:1, 1200×1200 | ★ H7 gateway 02; Who it's for head; Private head; Stories (Halden) |
| img-07 | A social media specialist at a desk with a phone on a small tripod, studying a printed channel map with many boxes and arrows (no text) | 1:1, 1200×1200 | ★ H7 gateway 03; Who it's for; Stories (Brightwater) |
| img-08 | Lead tutor (woman, 50s) at the wall chart explaining with a marker, two students' shoulders in the foreground | 3:4, 1200×1600 | ★ H8 next cohort; Tutors head; The course (M3); Cohorts |
| img-09 | The Planning Room empty in the early morning: chairs set, a printed workbook and a cup at each seat, light through tall windows | 3:2, 1800×1200 | ★ H10 journal (Cohort 7 post featured); Cohorts head; Join head; About head; Contact head; Journal head |
| img-10 | Macro: a highlighter crossing a row on a printed rate card, shallow depth of field (nothing legible) | 3:2, 1500×1000 | ★ H10 journal (rate-card post); Join head; Channels head; FAQ head; Newsletter head |
| img-11 | A stack of printed invoices, a calculator and a ruler on a pale desk, a hand turning a page | 3:2, 1500×1000 | ★ H10 journal (invoices post); The course (M1); Stories head; Newsletter head |
| img-12 | Ines Achterberg portrait at work: woman, 50s, seated at a table with a printed plan, looking off-camera, natural light | 1:1, 1200×1200 | Tutors; About |
| img-13 | Tomasz Reyes: man, 40s, sticking paper strips onto a flighting wall chart, three-quarter profile | 1:1, 1200×1200 | Tutors |
| img-14 | Amara Okafor: woman, 30s, talking with a small group at a table, mid-gesture, profile | 1:1, 1200×1200 | Tutors |
| img-15 | Jun Halvorsen: man, 30s, at a laptop with a one-page printed report beside him (nothing legible) | 1:1, 1200×1200 | Tutors |
| img-16 | Online clinic: a person at a home-office desk joining a video call on a laptop (screen a soft blur, no faces legible on it), notebook open | 3:2, 1800×1200 | The course head; FAQ head |

16 images (within 12–18). Home uses 11 (★: img-01 … img-11). Each webp ≤300 KB, ≤2000px; 0 cut-outs. Generate one at a time with `IMAGE_STYLE="<STYLE>" scripts/grok-image.sh out.webp "<subject>"`; inspect each with Read; regenerate any frame with legible text or numbers, logos, broken hands or faces, saturated colour (img-01's bars and img-02's highlighter must stay small and muted — first-screen cap 12%), or dim light (style drift). Avoid identical framings between img-02 and img-10 (img-02 wide fan of cards, img-10 macro).

---

## 11. Responsive rules

- **390px:** no vertical text anywhere; no absolutely positioned labels over text. The hero stage has no text on it; the plate is in flow below (−40px overlap, §3). Logo row 2 columns. Dock strip is a horizontal scroll row. H3 stacks (facts → photo → lede → paragraphs). H4 tick list one column. H5 modules one column (M1–M4 in order). H7 band 390×420 with the white card in flow under the photo (not overlaid); gateway cards one column, the two small cards keep photo-left 96px. H8 photo above the card. Course bar: 8px from the edges, title hidden <600px, pill fills the bar. No horizontal overflow at 390 or 1280 (`overflow-x: clip` on html/body; ticker clipped).
- **Price table** (Cohorts & fees; also the private fee lines) at ≥782px: **full container width** (1272px max), 3 columns (Item | Detail | Price), price column `white-space: nowrap; text-align: right; min-width: 7.5rem`, never clipped at 800 or 1280 (check with auto-gates). **Every table at <782px stacks:** each row becomes a block — item (700), detail, price right-aligned and nowrap — separated by 1px rules. Same for the cohort dates table and the Channels comparison table.
- Spec cards: label column 120px ≥782px; <782px label above value.
- Agenda two columns ≥1024px; one column below. Gateway 7/5 ≥1024px; 782–1023 large card full width, two small side by side; <782 stacked.
- Header: full nav ≥1200px; menu toggle below; header pill hidden <600px.

---

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)

- Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, its CSS and editor JS unchanged to `assets/`; `require` in functions.php. Read `pipeline/assets/forms/README.md`. Each form is its own block via `shippress_form_slot`; **never in the first screen** (the hero has links only); **no sp-reveal** on any form or its wrapper.
- **Contact page:** `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )` in the right column of the split, `$fallback` = `ob_start()`-buffered literal button "Write to us" (`kk-pill`) → `mailto:hello@koukoku-academy.example?subject=<forms_contact_subject>`.
- **Join a cohort page (booking):** same slot under "Write" section, fallback "Write to join a cohort" → `mailto:cohorts@koukoku-academy.example?subject=<forms_join_subject>`.
- **Private cohort page (enquiry):** same slot under "Enquire", fallback "Write to plan a private cohort" → `mailto:private@koukoku-academy.example?subject=<forms_private_subject>`.
  Fallbacks keep their class and href and never link to /contact/. With CF7/WPForms present, the plugin form renders instead. Recommended fields for site owners (documented in readme): name, work email, company/team, role, phone (optional), cohort (Join: Cohort 7 / 8 / 9 select) or preferred month and group size (Private), number of seats, message (textarea), consent checkbox.
- **Newsletter page** (standalone page, not an alias of the posts list; split: facts left, form right) and the **footer newsletter column** (every page, incl. home): `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'cohorts@koukoku-academy.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )`. Without plugins: required `type=email` field + submit, native mailto POST carrying the entered address, visible notice "This opens your email app to send the request. You are not subscribed until we confirm." MailPoet (explicit id) / Mailchimp for WP first; CF7/WPForms only via an explicit newsletter form id (`shippress_form_id` filter), never the contact form.
- **Tokens** (style.css maps theme.json tokens to `--sp-form-*`):
  - **Light ground (Contact, Join, Private, Newsletter pages: #FFFFFF or the #E9E7F4 panel):** `--sp-form-surface: #FFFFFF`, `--sp-form-text: #2A2933`, `--sp-form-border: #C9C5DD`, `--sp-form-accent: #E9A93C`, `--sp-form-on-accent: #2A2933`, `--sp-form-focus: #2A2933` (2px outline, 2px offset), `--sp-form-radius: 8px` for fields; submit uses the pill radius 999px.
  - **Dark ground (footer #2A2933):** surface `#35343F`, text #FFFFFF, border rgba(255,255,255,.28), accent #E9A93C, on-accent #2A2933, focus #E9A93C, radius 8px.
  - Error: light #B3261E text + border, message under the field 0.875rem; dark #F2A89F. Success: light #1E6B4E on #E3F1EA; dark #9FD8BC on rgba(159,216,188,.12). Inputs 48px tall, 1rem Albert Sans, label 0.8125rem Albert Sans 500 above the field, placeholder #5C5A66 (light) / rgba(255,255,255,.6) (dark). Checkbox/radio 20px, `accent-color: #E9A93C`. Submit: amber, Albert Sans 700 1rem, 48px, padding 0 28px, hover #D9982C. Scope all CSS to the plugin classes (CF7, WPForms, MailPoet, MC4WP, Jetpack) and `.sp-newsletter-fallback`; no global input/form selectors. Test input, textarea, select, checkbox/radio, submit, focus, error/success on light and dark grounds at 390px and desktop.
- **i18n (all five languages, semantic keys in inc/i18n/en.php first, extract with `L10N_SEMANTIC=1`, translate dynamic block attributes too):** `forms_email` ("Work email"), `forms_subscribe` ("Send the request"), `forms_mail_notice`, `forms_mail_subject` ("Subscribe to The Flighting Note"), `contact_email` ("Write to us"), `forms_contact_subject` ("Question for Koukoku Academy"), `forms_join_label` ("Write to join a cohort"), `forms_join_subject` ("Seat request — Cohort 7"), `forms_private_label` ("Write to plan a private cohort"), `forms_private_subject` ("Private cohort enquiry"), plus the recommended field labels for readme/demo (`forms_name`, `forms_company`, `forms_role`, `forms_phone`, `forms_cohort`, `forms_seats`, `forms_message`, `forms_consent`). Local rewrites, not literal translations; check the rendered labels, fallback button, subject and notice in every locale. `form-runtime-check.php` (5 locales) and `repo-gates.sh forms` must pass.

---

## 13. Home acceptance checklist

1. 80px ink header, one menu, language switcher and an amber "Join cohort 7" pill.
2. Hero stage 600px at 1440×900: img-01 (monitor with bar schedule) left and img-02 (rate cards) right, cut by **one 12° seam** with an 8px white gap visible above and below the plate; three 2px seam bars.
3. Slanted ink plate (edges parallel to the seam) centred across the seam with "PLAN THE WHOLE BUDGET." Hanken 800 uppercase 4.5rem, lede, amber pill, cohort line "Cohort 7 · starts Wednesday 3 March 2027 · 9 of 16 seats left".
4. img-02 moves in parallax (≥6px desktop and mobile), the plate and left photo do not.
5. Logo row: label + six fictional wordmarks in 1px hairline cells, inside the first screen.
6. Dock strip with six tabs and the 3px underline (84px) on a 1px line, inside the first screen at 1440×900 and 1280×800; sticks to the top on scroll.
7. Floating ink course bar (radius 16, ≤1100px) appears after the hero and lands after H8; one amber pill.
8. H3: fact list with amber icons + photo on the left, 1.375rem lede and three paragraphs from ≈48%.
9. H4: lavender #E9E7F4 panel, radius 32px, two columns of 8 amber ticks.
10. H5: two columns gap 120px with four modules and the ruled clinic row.
11. H6: channel ticker drifting (static under `?sp-static`).
12. H7: parallax band img-04 with the white card, then one large 4:3 card + two stacked 1:1 cards offset 64px.
13. H8: 3:4 photo + chips + lavender spec card with ruled rows; one join pill; prices = §8.
14. H9 accordion (6), H10 three journal rows with 3:2 thumbnails, footer newsletter slot (email + submit + notice) working without plugins, no reveal on it.
15. 11 different photos on home, no repeats, no cut-outs.
16. First-screen saturated share ≤12% (and the 15% script passes).
17. auto-gates pass at 390/800/1280; check-parallax passes; no horizontal overflow; reduced motion and no-JS show everything; 390px first screen has no vertical text and no overlapping labels.
18. All numbers equal §8; ≥250 words with ≥3 narrative paragraphs.

---

## 14. Similarity table (target ≈80%; values from `reference-tokens.md`)

| Dimension | Reference (token) | This theme |
|---|---|---|
| Ground / surface | black header + hero ~35% page, white ~45% (a) | ink #2A2933 header, plate, bar, footer ~14%; white ~45% |
| Off-white strip | #F6F5F7 / #EEEEEE ~8% (a) | #F6F5F7 ~8% (ticker, journal band, chips) |
| Tint panel | #FEF3E0 r32 (a)(d); D&AD lavender #E9E7F4 | #E9E7F4 r32 (reason §6) |
| Accent | #F8B133, CTA only, <2% (a) | #E9A93C (−5% lightness, quieter), pills/ticks only, <2% |
| Text | #000000; secondary #494949/#6E6E6E (a) | #2A2933; secondary #5C5A66 |
| First-screen saturation | 22.1% (a) | ≤12% (quiet row) |
| Display type | Big Shoulders 700 uppercase, h1 64/64, h2 40/48 (b) | Hanken Grotesk 800 uppercase, h1 72/70.5, h2 44/48.4 |
| Body type | DM Sans; lede 22/28.6 500; body 16/24; h3 16 700; button 16 700 (b) | Albert Sans; lede 22/28.6 500; body 16/24.8; module title 18 700; button 16 700 |
| Container | 1340 max, content 1272 (c) | identical |
| Header | 80px, shadow 0 1px 2px rgba(0,0,0,.05) (c)(d) | 80px, identical shadow, ink |
| Hero height | 718px (c) | 600px (diagonal stage) + 96 logo row |
| Hero imagery | angled bars render right ~60%, fading to black left (e) | two documentary photos split by a 12° seam (row hero = diagonal-split) |
| Hero title zone | black fade, title left (e) | slanted ink plate across the seam (row text = split-over-seam) |
| CTA pill | radius full, 13px 32px, 16px 700, amber, black text (d) | identical geometry, #E9A93C, ink text |
| Tab strip | 124px tall #EEE, 8 tabs evenly spaced, 3px dark underline 84px (c)(f) | 60px white, 6 tabs evenly spaced, 1px line, 3px ink underline 84px (no band, see T2) |
| Floating bar | black, radius ~16, 1100 wide, 60px, title left, pill right (d)(g) | ink, radius 16, ≤1100 wide, 64px, title left, pill right |
| Overview | label column ~600 left, text from x=686, gap ~100 (c) | facts cols 1–5, text from col 7 (≈x 686 at 1440), gap 96 |
| Fact icons | small amber outline icons, 16px text (f) | 20px amber outline icons, 16px text |
| Tick list | amber ticks, 2 columns in tint panel (f) | identical, 8 items |
| Tint panel padding | 32px 24px, width 1220 (d) | 48px 40px, width 1272 |
| Agenda | two equal columns, gap 120, bullet rows 26px (c) | identical; amber discs |
| Section gap | ~96px (c) | 96px |
| Shadows | header only (d) | header only |
| Photo radius | 0 (D&AD cards 0) (e) | 0 (spec card 0; panel 32 is the only round surface besides pills/bar) |
| Spec card | D&AD lavender card, ruled rows date/format/price/leader (f) | identical structure, + seats row |
| Chips | D&AD pills, yellow active, 14px (f) | 999px pills, 14px, amber active |
| Ticker | D&AD marquee 10s linear (g) | `sp-marquee` 48s linear (same px/s for 12 items) |
| Motion — hero | none (g) | `sp-parallax` 8% on the right photo only |
| Motion — sections | none; sticky tab strip; bar appears after hero (g) | sticky dock; sticky-bottom course bar; `sp-reveal--up` 0.6s 24px `cubic-bezier(0,0,.2,1)` stagger 0.12s (stage-a) |
| Imagery | photographic render + D&AD documentary photos ~3:4 (e) | high-key documentary photos; 3:4 in the spec-card block like D&AD |
