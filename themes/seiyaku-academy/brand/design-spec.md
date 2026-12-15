# Seiyaku Academy - design spec (stage 1, opus, binding for build)
Row b57-1 · type **landing** (rules.landing_track, page_structure landing-longform) · track course · archetype single-column-longform · nav top-bar (header required) · palette_energy **vivid** (first-screen saturated cap 55 %) · font_direction **sans** · photo_direction **low-key** · form-contract-v1 **applies**.
Main reference: https://moneyforward.com/ (Money Forward corporate top). No secondary reference.
Tokens: `brand/reference-tokens.md` (cited as `tok:a` … `tok:g`). Screens: `brand/ref/moneyforward.com-first.png`, `brand/ref/scroll-mf-900.png`, `brand/ref/scroll-mf-1800.png`.
Similarity target: ~80 % in colour relations, image treatment, scroll motion, decoration and layout. Photos, copy, wordmark and UI mocks are all our own; nothing (images, text, logo, product screenshots) is copied from the reference.

**Imagery: photo** (stage-a IMAGERY = photo; the reference hero is a real photograph and its tiles carry product screens, nothing is illustrated). Real-photography STYLE in section 11, **low-key** as the row requires (not the default high-key).

Theme CSS prefix: `sy-`. All class names below are additional CSS classes on core blocks.

---

## 1. Brand facts (fixed numbers - identical on home, inner pages and all five languages)
- Name: **Seiyaku Academy** ("seiyaku" = a closed deal). A live, instructor-led cohort course on deal-desk practice for enterprise software sellers. Founded **2019** (first cohort 2023). Studio: **Studio 4, 27 Ropewalk Yard, Dublin 8, Ireland** (fictional address). Office hours **Mon-Fri 09:00-17:30 (Dublin time)**; fit calls **Mon-Thu 10:00-16:00**. Email `enrol@seiyaku-academy.example` (the one mailto used everywhere).
- What it is NOT: not a self-paced online course and not a shop. Enrolment is by application + invoice, so **no WooCommerce / Tutor LMS** (type landing; the "online course → Tutor" rule does not apply to a live cohort with no on-site lessons).
- Audience: account executives, deal-desk analysts and finance partners at B2B software companies (50-2,000 staff) who still approve discounts from "a spreadsheet nobody owns".
- Tone: direct, calm, practical; short sentences; numbers only where they are facts about the course. Never promises win rates, margin percentages or revenue.
- A day / the daily routine (brand.md must use the word **daily** or **routine**): mornings the faculty read the live deals participants sent in; 15:00 live session; 16:30 the session's redlined order goes into the shared playbook; Fridays a 45-minute clinic.
- **The course - "The Deal Desk Playbook"**: **6 weeks**, **12 live sessions** (Tue + Thu 15:00-16:30 Dublin time, online), **3 clinics** (Fri 12:00-12:45 in weeks 2, 4, 6), **24 seats** per cohort, printed playbook (**6 chapters, 148 pages**) shipped in week 0, certificate of completion (not an accredited qualification). Language of instruction: English.
- **Next cohort: Cohort 9 - Tue 2 February 2027 to Thu 11 March 2027.** Applications close Fri 22 January 2027. Cohort 10 opens 13 April 2027 (waitlist).
- **Three tracks** (the T1 tiles, each has a fixed colour):
  | Track | Audience chip | Tile headline | Colour |
  |---|---|---|---|
  | A | Account executives | Ask for a discount that survives review. | cobalt `#0068D5` / chip `#0054AC` |
  | B | Deal desk | Own the order form, not the spreadsheet. | amber `#ED7100` / chip `#C25200` |
  | C | Finance partners | Approve faster with a matrix everyone reads. | slate `#85969E` / chip `#5E6A70` |
- **Playbook chapters (6)**: 01 The spreadsheet nobody owns · 02 The discount ladder · 03 Give-gets: never discount for nothing · 04 Redlining the order form · 05 The approval matrix · 06 Quarter-end without panic.
- **People (7)**: Maren Okafor-Lund (founder, faculty lead) · Daniel Ferreira (Track A lead, account executives) · Hana Kowalczyk (Track B lead, deal desk) · Arjun Pillai (Track C lead, finance partners) · Clodagh Byrne (clinics and office hours) · Tomás Weber (playbook editor) · Leila Haddad (cohort manager).
- **Stories (3)** - fictional participant companies:
  1. **Northlake Software** (HR software, 40 account executives) - 6 sellers on Track A, Cohort 6. Line: "Discount requests now arrive with a reason and a give."
  2. **Quarry Metrics** (data platform) - 3 deal-desk analysts on Track B, Cohort 7. Line: "One order form, one owner, one redline round."
  3. **Brightwater Cloud** (payments infrastructure) - 2 finance partners on Track C, Cohort 8. Line: "The approval matrix is printed and pinned in the deal room."
- **Stats row (hero foot, static)**: **8** cohorts taught · **186** sellers · **6** weeks per cohort. Stories facts row (home block 8, count-up): **8** cohorts · **186** sellers · **41** companies that sent sellers.
- **Enrolment process (4 steps, written as a sentence row, not a step grid)**: 01 Apply (form or email) → 02 20-minute fit call (Mon-Thu) → 03 Invoice, seat confirmed → 04 Playbook shipped in week 0, cohort starts.
- **Fees (6, EUR, excl. VAT)**:
  | Item | Price |
  |---|---|
  | Cohort seat, one track (6 weeks, 12 live sessions, 3 clinics, printed playbook) | EUR 1,850 |
  | Two-track seat (any two tracks, same cohort) | EUR 2,900 |
  | Team of four seats (same cohort, any tracks) | EUR 6,400 |
  | Playbook only (printed + PDF templates, no sessions) | EUR 240 |
  | Deal review clinic (one live order, 60 minutes, two faculty) | EUR 420 |
  | Private cohort for one company (up to 20 sellers, 6 weeks) | EUR 24,000 |
- FAQ (6): Is it live? · How much time per week (about 4 hours)? · Can I bring a real deal (yes, anonymised)? · Do I need a deal desk already? · What if I miss a session (recordings for 30 days)? · Refunds (full refund until applications close).

## 2. Borrowed signatures (3) - all obvious at a glance, never toned down

### T1 - Three colour-flooded track tiles, screen-sheet bleeding off the header (Money Forward product tiles, https://moneyforward.com/, `scroll-mf-900.png`, first screen bottom)
- Reference: directly under the hero window, 3 equal tiles in one row, column gap 40 px, radius 16 with overflow hidden, no shadow (`tok:c`,`tok:d`). Each tile = a **flooded colour header** (blue `#0068D5` / orange `#ED7100` / slate `#85969E`) with a big white centred headline, a darker **chip** of the same hue under it (radius 10, white 14 px 700), then a product UI screenshot ~78 % of tile width, centred, **cropped by the header's lower edge**; below it a **white lower half**: logo-style title, 20 px two-line centred tagline, one or two outline pills (T3). Ground `#F6F6F6`.
- Ours = **home block 3 "Three tracks"** (id `tracks`), immediately after the hero, on `#F6F6F6`. Container 1185 px (`tok:c`), grid 3 columns, gap 40 px; each tile ~368 px wide; header height 440 px, white lower half 400 px (tile total ≈ 840 px, proportion header:body ≈ 52:48 as in the reference). Header: white H3 Schibsted Grotesk 700 2.25rem/1.25 centred (the track headline, max 2 lines), padding-top 32 px; chip (audience) centred under it; then the **sheet mock** (`sy-sheet`) 78 % wide, top at 220 px, height 300 px so it is **cut 80 px by the header's bottom edge** (header `overflow: hidden`). White half: track name as a wordmark-style title ("Track A · Account executives" - Schibsted 700 1.75rem, coloured in the track colour), tagline Figtree 500 1.25rem/1.6 centred 2 lines, then T3 pills stacked: "See the curriculum" (anchor `#curriculum-a|b|c`) and "Preview chapter 0X ↗" (/playbook-sample/).
- **Sheet mock** (block markup, not an image; real editable text): white card, radius 10 10 0 0, `box-shadow: none`, inner padding 20 px, 5 hairline rows (`#C8C7CC` 1 px) Figtree 0.8125rem `#323232`. Track A sheet "Discount request": rows List price / Requested / ~~22 %~~ → 14 % (strike in amber `#ED7100`, 2 px) / Give: 24-month term / Approver: Deal desk. Track B sheet "Order form redline": clause rows with two amber strike bars and one margin chip "Owner: you". Track C sheet "Approval matrix": a 3 × 3 grid of div cells (tiers ≤10 % / ≤20 % / >20 % × AE lead / Deal desk / CFO) with filled dots in track colours - divs, never a `<table>`.
- Must not dilute: **saturated flooded headers in three different colours** (not tinted, not outlined), the darker same-hue chip, the sheet **cut by the header edge**, white lower half, r16, 40 px gap, no shadows.
- Motion: `sp-stagger` on the grid + `sp-reveal sp-reveal--zoom` on each tile (section 9).

### T2 - Audience chip + big title + two-column dot-bullet lists, dot colour = track colour (Money Forward service intro, `scroll-mf-1800.png`)
- Reference: left-aligned block: small flooded chip (radius 10, 8 px padding, white 14 px 700), large logo-style title, 2-line body 16/1.75, one outline pill (T3), then sub-headings (24 px, weight 500) with two columns of links each led by a **6 px round dot in the product colour** (orange for personal, blue for business); column split at 50 % of the 1185 px container (`tok:f`).
- Ours = **home block 6 "Curriculum"** (id `curriculum`): three stacked sub-blocks, one per track (ids `curriculum-a`, `-b`, `-c`), each 1185 px container, separated by 96 px: chip (track colour, e.g. "Account executives") → title Schibsted 700 2.5rem `#323232` ("Track A - The seller's side of the desk") → body Figtree 1rem/1.75, max 760 px, 2 sentences → T3 pill "Preview chapter 02 ↗" → two columns (`grid 1fr 1fr`, gap 64 px), each with a sub-heading Schibsted 500 1.5rem ("Weeks 1-3" / "Weeks 4-6") + description 1rem/1.75 + 3-4 dot-bullet module lines (Figtree 1rem, row gap 20 px, **dot 6 px in the track colour**, 10 px gap to text). Modules = the 12 sessions split across tracks (each track lists 6-8 lines).
- Must not dilute: the flooded chip above the title, the **coloured 6 px dots** (one hue per track), the strict two columns at 50 %, white ground, no cards/borders around the lists.

### T3 - Round outline pill with an external-arrow glyph, stacked in pairs, the only secondary link style (Money Forward, `scroll-mf-900.png`)
- Reference: 240 × 48 px, fully round (`calc(infinity * 1px)`), 1 px `#323232` border, transparent, label 16 px 500 centred, **16 px box-with-arrow glyph** at the right inside (right padding 20 px); stacked two per tile with 16 px gap (`tok:d`,`tok:f`). Hover transition 0.3 s (`tok:g`).
- Ours: `sy-pill` (core Button, outline style): min-width 240 px, height 48 px, radius 999 px, 1 px border `#323232` (on dark grounds `#FFFFFF`), Figtree 500 1rem, inline SVG arrow-box glyph 16 px (`currentColor`) right-aligned via `display:flex; justify-content:space-between; padding: 0 20px 0 32px`. Hover: background `#323232`, text white, 0.3 s ease-in-out. The arrow glyph is the same for internal and external links (the reference uses it for both).
- **Only two link styles site-wide**: the solid CTA "Enrol in Cohort 9" (night `#0E1424` pill on light grounds / white pill on cobalt) and `sy-pill`. No text-arrow links, no underlined "read more".
- Must not dilute: 240 × 48, fully round, 1 px dark line, glyph at the right, stacked pairs in tiles.

### Continuation on inner pages (≥ 4 required; planned 8)
| Inner page | T1 tiles | T2 chip + dot lists | T3 pills | Cobalt solid panel header (hero echo) |
|---|---|---|---|---|
| Playbook sample `/playbook-sample/` | - | ✓ chapter list with track-coloured dots | ✓ | ✓ |
| For teams `/for-teams/` | ✓ (3 tiles, team versions) | ✓ | ✓ | ✓ |
| About `/about/` | - | ✓ 7 people as 2-column dot list | ✓ | ✓ |
| Journal (posts page) + category/tag | ✓ post cards use the tile shape (flooded header with the featured photo instead of a sheet, chip = category) | - | ✓ | ✓ |
| Article (single) | - | ✓ "In this note" dot list | ✓ | chip + panel title |
| Newsletter / waitlist `/waitlist/` | - | ✓ "What you get" dot list | ✓ | ✓ |
| Contact `/contact/` | - | ✓ "What to prepare" dot list | ✓ | ✓ |
| Thanks `/thanks/` | ✓ one tile per track "Next step" | - | ✓ | ✓ |
| Privacy, Terms | - | dot list for the section index | ✓ | ✓ (small) |

---

## 3. Key visual concept

**(1) Reference first screen (Money Forward).** Under a clean white header (logo left, one dark pill right) sits a **rounded photo window** (1185 × 480, r24) of **one person in three-quarter profile looking up and forward**, a soft cool blurred city behind; **one big white headline lies across the top of the photo**, and **two white pill links** sit at its bottom-right. Directly below, the top of **three colour-flooded product tiles** (blue / orange / slate) appears inside the first screen. Story: **"move forward"** - money and life moving ahead; optimistic, personal, one clear next step. Signature motion: the three tiles **pop in with a scale-up** on load (0.7 → 1, 0.8 s ease-in-out, delay 0.2 s), text **fades up 24 px** (0.8 s, delay 0.8 s); on scroll, fade-up 24 px and scale 0.95 → 1 at 20 % visibility (`tok:g`).

**(2) Our scene (same image type: one real photograph; same story shape; same motion concept).** A **low-key full-bleed photograph of a meeting room**: on a wall screen a **redlined order** glows (strike-through bars and margin marks in amber, unreadable), one **seller in three-quarter profile looks up at the screen** from the right third (the reference's forward gaze, turned to the deal), two colleagues sit in shadow at the table. Story: **"a discount that has an owner"** - the order stops living in a spreadsheet nobody owns and moves forward, reviewed. The reference's white headline becomes our headline on a **solid cobalt panel** (the row's hero_text), the two white pills become the one CTA + one T3 pill on that panel, and the reference's tile row becomes the **stats row** in the hero foot with the three track colours, followed immediately by the T1 tiles (block 3). Motion concept kept: **the photo moves forward slowly** (sp-parallax, the "forward" motion carried by the image) and **the three tiles scale in with a stagger** right after the hero; no reveal inside the hero.

**(3) KV checklist** (all six implemented and visible in the first screen at 1440 × 900):
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Rounded photo window: one person in three-quarter profile looking up/forward, cool blurred background | Full-bleed low-key photo: redlined order glowing on a meeting-room wall screen, one seller in three-quarter profile looking up at it (right third), two colleagues in shadow | y 80-660, full viewport width, focal point 62 % 40 % | `sp-parallax` `--sp-par: 8%` (mobile 5 %); foreground panel not in the layer | 01 `hero-redline-room.webp` |
| 2 | Big white headline across the photo top | Kicker "Seiyaku Academy · Cohort 9" + H1 "Discounts with an owner." white, Schibsted 700 4.5rem, on the **solid cobalt `#0068D5` panel** (not over the photo) | panel x 120 → 800, y 300 → 780, straddling the photo's bottom edge | none (no reveal in hero) | - |
| 3 | Two white pill links bottom-right of the photo | In the panel, bottom: solid white pill "Enrol in Cohort 9" (night text) + T3 outline pill (white 1 px) "Preview the playbook ↗" side by side | panel bottom row | hover 0.3 s ease-in-out only | - |
| 4 | Clean white header, logo left, one dark pill right | White header 80 px: wordmark "Seiyaku Academy" left, anchor menu (Tracks · Playbook · Curriculum · Faculty · Fees · FAQ), night pill "Enrol in Cohort 9" right | y 0-80 | hover 0.3 s | - |
| 5 | Three colour-flooded tiles entering the bottom of the first screen | Stats row on night `#0E1424`: three cells, each topped by a 48 × 6 px bar in cobalt / amber / slate (the three tile colours): **8** cohorts taught · **186** sellers · **6** weeks | y 660-900, cells x 880 → 1320 (right of the panel) | static (sp-count is a reveal, banned in hero) | - |
| 6 | Product UI screenshot cropped at the tile edge | A **sheet mock** ("Discount request", 5 rows, amber strike) peeking from the panel's right edge: white card 240 × 160 r10, rotated 0°, cut by the hero's bottom edge (y 900) at 1440 × 900 - same "screen cut by an edge" device as the tiles | ≥ 1100 px only: x 640 → 880 (overlapping the panel's lower-right corner), y 700 → 900, clipped by the hero's bottom edge | none | - (markup) |

Row 6 detail (to remove ambiguity): the hero section (`sy-hero`, `overflow: clip`) contains, after the panel, a small `sy-sheet sy-sheet--peek` absolutely positioned **only at ≥ 1100 px**: left 640 px, top 700 px, width 240 px, so it overlaps the panel's lower-right corner by 160 px horizontally and is clipped at the hero's bottom (y 900). It holds no text that the panel text could collide with (it sits below the panel's button row: buttons end at y 732). At < 1100 px it is `display: none` (the T1 tiles below carry the full sheets).

Not allowed: text directly over the photo, full-bleed photo with overlaid title + info strip, any form/table/search in the first screen, reveal animation in the hero.

---

## 4. First-screen composition
**hero_composition = full-bleed / hero_text = on-solid-panel / hero_footer = stats-row - hero_fingerprint = full-bleed/on-solid-panel/stats-row**
- **full-bleed**: photo 01 spans the full viewport width (no container, no radius, no side margins) from y = 80 (under the 80 px header) to y = 660 → 1440 × 580, **aspect ≈ 2.48:1, the same crop ratio as the reference's 2.47:1 window** (`tok:e`). `object-fit: cover`, `object-position: 62% 40%` (seller's face and the screen both visible, the screen left-of-centre, seller right third). Low-key: a 0-12 % night gradient wash at the bottom (`linear-gradient(to bottom, transparent 70%, rgba(14,20,36,.35))`) so the photo merges into the stats band. Implemented as a Cover block (`sy-hero__photo sp-parallax`, min-height 580 px, background image = 01, dimRatio 0, no inner text).
- **on-solid-panel**: a Group `sy-hero__panel`, **solid `#0068D5`, opaque**, radius 24 px (= reference window radius, `tok:d`), width 680 px, padding 48 px, positioned with `margin-top: -360px` (in flow, not absolute) at the container's left edge (x = 120 at 1440: container 1185 centred → left 127; use the 1185 container), so it covers y ≈ 300 → 780: the upper 360 px over the photo, the lower 120 px over the stats band. Contents top-down: kicker "SEIYAKU ACADEMY · COHORT 9 · FROM 2 FEB 2027" Schibsted 700 0.875rem caps, letter-spacing 0.08em, white 80 %; H1 "Discounts with an owner." Schibsted 700 **4.5rem/1.1**, -0.01em, white, 2 lines; lead Figtree 500 1.125rem/1.6 white 90 %, max 2 lines ("A six-week live course for sellers, deal desks and finance partners who still discount from a spreadsheet nobody owns."); button row gap 16 px: solid white pill "Enrol in Cohort 9" (night `#0E1424` text, 48 px, padding 0 32 px, → `#enrol`) + `sy-pill` on dark "Preview the playbook ↗" (→ `#playbook`). No other text on the photo.
- **stats-row**: the hero's bottom band, solid night `#0E1424`, y 660 → 900 (240 px), full width. The panel overlaps its left part; the **three stat cells sit to the right of the panel**: grid of 3 equal cells from x = 880 to x = 1312 (the container's right edge), vertically centred in the band below the panel overlap line. Each cell: 48 × 6 px bar (cobalt `#0068D5` / amber `#ED7100` / slate `#85969E`), 16 px gap, number Schibsted 700 3rem/1 white, caption Figtree 500 0.875rem white 72 % ("cohorts taught", "sellers through the playbook", "weeks per cohort"). Thin 1 px `rgba(255,255,255,.16)` dividers between cells. Static numbers (no sp-count in the hero).
- Saturation budget (check-first-screen.py, cap 55 %): panel 680 × 480 ≈ 25 % + bars, header pill none (night), peek sheet amber strike < 1 %, cobalt screen glow in photo ~4 % → **~30 %**. Night band + header text + photo shadows are dark/neutral. Do not add more cobalt to reach the cap; do not lighten the panel.
- **Mobile 390 px**: header 64 px (wordmark left, menu toggle right; the night pill moves into the drawer). Photo full width 390 × 260 (3:2), same focal point, parallax `--sp-par: 5%`. Panel **in flow directly under the photo, no overlap, no negative margin**, full width, radius 0, padding 24 px: kicker 0.75rem, H1 **2.75rem/1.1**, lead 1rem, buttons stacked full width (white pill then outline pill). Stats row under the panel on night, 3 columns, number 1.75rem, caption 0.75rem, bars 32 × 4 px. No vertical text, no absolutely positioned labels, the peek sheet hidden. First 844 px shows photo + panel (H1 + buttons).
- Tablet 782-1099 px: panel width 72 %, `margin-top: -200px`; stats row cells span the full width below the panel (no right placement).

---

## 5. Home blocks (order fixed; one long conversion page, anchor menu, one repeated CTA "Enrol in Cohort 9")
| # | Block (anchor id) | Purpose | Layout | Image | Copy |
|---|---|---|---|---|---|
| 1 | Header | anchors + CTA | white `#FFFFFF` 80 px (reference 100 px → 80 px, `tok:f`), no border; wordmark Schibsted 700 1.375rem `#323232` ("Seiyaku" 700 + " Academy" 400); anchor links Figtree 500 0.9375rem gap 28 px; night pill "Enrol in Cohort 9" 44 px r999 (`#0E1424`, reference `#323232` pill darkened to our night); sticky with white bg after 80 px scroll | - | 6 links |
| 2 | Hero | KV (sections 3, 4) | full-bleed photo + cobalt panel + night stats row | 01 | kicker + H1 + 22 w |
| 3 | Three tracks (`tracks`) | T1, who it is for | `#F6F6F6` ground, padding-block 80 px; centred section title "Three tracks, one desk" Schibsted 700 2.5rem; 3 flooded tiles with sheet mocks + white halves + stacked T3 pills | - (markup sheets) | title + 3 × 30 w |
| 4 | The problem (`problem`) | narrative 1: the spreadsheet nobody owns | white, padding 120 px; split 6/6 in 1185: left photo 02 **r24** 4:3 (reference window radius); right: chip `Why this course` (cobalt) + H2 2.5rem + 2 paragraphs 1rem/1.75 + T3 pill "Read chapter 01 ↗" | 02 | 120 w |
| 5 | Playbook preview (`playbook`) | show the product | **night `#0E1424` band**, padding 120 px; centred title white "Look inside the playbook"; a large **white sheet** `sy-spread` 1185 × 620 r16 (paper `#FFFFFF`): left 45 % photo 03 (the printed playbook open on a desk, low-key) flush to the sheet's left/top/bottom edges; right 55 % padding 56 px: "6 chapters · 148 pages" label, 6 chapter rows (number Schibsted 700 1.5rem in cobalt, title Figtree 500 1.125rem, page no. right, 1 px `#C8C7CC` hairlines), T3 pill "Preview chapter 02 ↗" → /playbook-sample/. Whole sheet `sp-reveal sp-reveal--zoom` | 03 | title + 6 rows + 30 w |
| 6 | Curriculum (`curriculum`) | T2, what each track covers | white, padding 120 px; 3 sub-blocks A/B/C (chip + title + body + T3 + two dot-list columns); between sub-blocks B and C one wide photo 05 (2.4:1, r24, full container width 1185 × 490, "a live session") | 05 | 3 × 90 w + lists |
| 7 | Parallax band (`voices`) | narrative 2: what changes on the desk | full-bleed 100vw × 640 (mobile 440), `sp-parallax` with photo 04 as Cover background; foreground solid cobalt panel r24 560 px wide at container left (echo of hero panel), white quote Schibsted 500 1.75rem/1.4 (40 w) + name line "Hana Kowalczyk, Track B lead" | 04 | 40 w + 60 w sub |
| 8 | Stories (`stories`) | 3 participant stories | `#F6F6F6`, centred title "Three desks, after the course"; 3 cards in the **tile shape** (r16, white lower half) but the header is photo 06/07/08 (16:10, cropped, no text or chip on it); white half: track chip at top, company H3 1.5rem, line 1.125rem/1.6, small facts "6 sellers · Track A · Cohort 6" 0.875rem `#85969E`; sp-stagger + up; facts row above cards: `sp-count` 8 / 186 / 41 ("companies sent sellers") | 06, 07, 08 | 3 × 35 w |
| 9 | A week in the cohort (`week`) | narrative 3: the rhythm | white; split 5/7: left photo 09 r24 4:5 (clinic, two faculty and a seller over a printed order); right: H2 + 1 paragraph 80 w + 4 ruled rows (Tue 15:00 Live session 90 min · Thu 15:00 Live session 90 min · Fri 12:00 Clinic 45 min (weeks 2, 4, 6) · Any day: send one live deal for review), hairlines `#C8C7CC`, day label Schibsted 700 cobalt; under it the enrolment sentence row "Apply → 20-minute fit call → Invoice → Playbook in week 0" with dot separators | 09 | 80 w + 4 rows |
| 10 | Faculty (`faculty`) | 7 named people | white, top hairline; split 6/6: left photo 10 r24 3:2 (faculty of seven around a table in the Dublin studio); right: chip `Faculty` + H2 + 50 w + **2-column dot list (T2)** of the 7 names (Schibsted 600 1.125rem) with role under each (0.875rem `#5E6A70`), dot in the track colour of the person's track (founder/editor/manager/clinics = night dot) | 10 | 50 w + list |
| 11 | Fees (`fees`) | 6 prices + dates | `#F6F6F6`; title centred; Cohort 9 date line (chip "Applications close Fri 22 Jan 2027"); full-width price list (section 10 rules) white sheet r16 padding 48 px; under it T3 pill "Team or private cohort ↗" → /for-teams/; no animation | - | 6 rows + 30 w |
| 12 | FAQ (`faq`) | 6 questions | white; 2-column at ≥ 1000 (title left 4/12, details list right 8/12); `details/summary` rows, 1 px hairlines, plus icon 16 px | - | 6 × 40 w |
| 13 | Enrol (`enrol`) | the one CTA, repeated | **cobalt `#0068D5` full-width band** padding 96 px; left: H2 white Schibsted 700 3.25rem "Enrol in Cohort 9" + dates line + 2 sentences; right: photo 11 r24 4:3 (a seller signing an order at dusk, low-key); buttons: white solid pill "Enrol in Cohort 9" → /contact/ and white outline `sy-pill` "Join the Cohort 10 waitlist ↗" → /waitlist/ | 11 | 50 w |
| 14 | Footer | nav, address, waitlist form | night `#0E1424`, 4 columns: wordmark + address + hours + email · Pages (About, Journal, Playbook sample, For teams, Contact) · Legal (Privacy, Terms) · **waitlist newsletter slot** (section 12); bottom line © 2027 | - | - |
Home photo slots: 01, 02, 03, 05, 04, 06, 07, 08, 09, 10, 11 = **11** (≥ 8), no repeats. English copy ≥ 600 words; narrative paragraphs in blocks 4, 7, 9 (≥ 3).


### Comparison with recent homes (must not repeat)
| Theme | Home order | Seiyaku difference |
|---|---|---|
| Naibu Forum | framed hero + stats → offset intro → notice feed (masonry) → tonal join cards → ring ledger → portrait strip → briefing day → parallax band → stories → FAQ → newsletter+apply | full-bleed photo with a solid panel (not a frame); three flooded tiles right after the hero; no feed, no ring ledger, no portrait strip; playbook spread on night |
| Genko Coach | arch window hero → drawer narrative → tabs + cards → fees table → parallax table → method 4 columns → coach → notes → FAQ → book | no arch, no tabs, no 4-column method; curriculum is T2 dot lists; fees after stories |
| Kukan Studio | grid hero + booking bar → why → poster-drift strip → site-walk day → disc/tile library → fees → parallax floor → notes rows → FAQ → book (night) | no drift strip, no disc library; tiles are saturated product-style cards with cropped sheets; final CTA is cobalt, not night |
| Saiyo Partners | split hero + logo bar → case wall cut by viewport → statement band → 3 service tiles (photo scrim) → parallax quote → 4-phase row → fees → team split → journal+newsletter → final CTA | hero is full-bleed + panel + stats; tiles are flooded colour headers with mocks (not photo scrims); no case wall, no logo marquee, no 4-phase row |
Reason: the Money Forward vocabulary (three flooded tiles with screens cut by the header, chip + dot-bullet lists, 240 × 48 arrow pills, r24 photo windows) and the "playbook spread" product block appear in none of the four; the order tracks → problem → product → curriculum is a product-landing sequence none of them uses.

---

## 6. Inner pages (10 + archives)
| Page | Slug | Key content | Signatures |
|---|---|---|---|
| About | /about/ | founding story 2019 (first cohort 2023), Maren's background, the daily routine, photo 12 (founder at the studio window), the 7 people as a T2 two-column dot list with 2-line bios, address + hours | panel header, T2, T3 |
| Playbook sample | /playbook-sample/ | chapter 02 "The discount ladder" preview: 3 short sections (~350 w), a 4-rung ladder built as div rows (≤10 % / ≤15 % / ≤20 % / >20 % with who approves and what give is required), chapter list as T2 dot list, photo 13 (hands marking a printed order with an amber pen) | panel header, T2, T3, `sy-sheet` |
| For teams | /for-teams/ | team of four and private cohort: who it suits, how a private cohort is run (6 weeks, your own deals), prices from section 1 (same numbers), photo 14 (deal room with a team), T1 tiles A/B/C "for your AEs / desk / finance" | panel header, T1, T2, T3 |
| Journal (posts page, empty content, role `posts`) | /journal/ | post cards in the T1 tile shape (photo header, chip = category, white half with title + T3 pill) | T1, T3 |
| Article (single) | post "Cohort 9 opens: what changed in the playbook" (launch note) + post 2 "Why give-gets beat percentages" | featured image 16:9 r24, text column 720 px, "In this note" dot list | T2, T3 |
| Waitlist (newsletter) | /waitlist/ | Cohort 10 waitlist / early-access signup, standalone page: 60 w intro, newsletter slot, "What you get" dot list (dates first, one chapter sample, no more than 2 emails a month), photo 15 (a printed playbook chapter beside a laptop, low-key) | panel header, T2, T3 |
| Contact (enrol / enquire) | /contact/ | fit-call hours, address, enrolment 4-step sentence row, "What to prepare" T2 dot list (team size, track, one anonymised deal), **contact slot** + mailto fallback, photo 16 (Dublin studio room at dusk) | panel header, T2, T3 |
| Thanks | /thanks/ | post-signup page: "Check your email app" + what happens next, 3 small T1 tiles (one per track: "Read chapter 01/02/05 ↗") | T1, T3 |
| Privacy | /privacy/ | plain privacy notice (what the form collects, mailto, no tracking claims), section index as dot list | small panel header, T2 |
| Terms | /terms/ | booking terms: invoice, refund until applications close, recordings 30 days, certificate not accredited | small panel header, T2 |
Category (`Cohort notes`) / tag (`pricing`) archives reuse the Journal layout; `templates/tag.html` from archive (label TAG). theme-meta `pages`: home, about, news (→ /journal/), article (→ launch note post), category, tag, newsletter (→ /waitlist/, standalone), contact (→ /contact/). Header menu = home anchors + CTA; inner pages reachable from the footer.
**Inner page header (hero echo):** every inner page starts with a cobalt `#0068D5` solid panel r24 (1185 container, padding 56 px, min-height 280 px; small variant 200 px for Privacy/Terms): chip, H1 Schibsted 700 3.25rem white, 1-line lead. No photo behind it (photo is placed in the page body).

---

## 7. Colour
| Role | Hex | Share (home) | Source |
|---|---|---|---|
| Cobalt (primary, Track A, panels, enrol band) | `#0068D5`; chip/hover `#0054AC` | ~18 %; first screen ~25 % | Money Forward tile 1 blue `#0068D5` / chip `#0054AC` (`tok:a`), unchanged. Row hex `#245BFF` was a suggestion only; the reference blue is equally vivid cobalt. |
| Amber (Track B, redline marks) | `#ED7100`; chip `#C25200` | ~5 % | MF tile 2 orange (`tok:a`), unchanged |
| Slate (Track C) | `#85969E`; chip `#5E6A70` | ~3 % | MF tile 3 (`tok:a`), unchanged |
| Night (stats band, playbook band, footer, CTA pill) | `#0E1424` | ~22 % | **Not in the reference** - added because the row asks for "cobalt / white on night" and low-key photography; the reference's dark pill `#323232` is pushed to blue-black so it sits with cobalt |
| Ground grey | `#F6F6F6` (alt `#FAFAFB`) | ~25 % | MF page ground (`tok:a`) |
| White | `#FFFFFF` | ~25 % | MF |
| Text | `#323232`; muted `#5E6A70` | text | MF text `#323232` |
| Hairline | `#C8C7CC` | lines | MF hairline (`tok:d`) |
Contrast: white on `#0068D5` = 5.0:1 (all text OK). White on `#ED7100` ≈ 3.0:1 and on `#85969E` ≈ 3.0:1 → on those headers only the ≥ 2rem 700 headline is white; chips use the dark chip tones (`#C25200` 4.6:1, `#5E6A70` 5.6:1 with white 0.875rem 700). Body text is never cobalt/amber/slate. Not beige, not grey-washed: the vivid mass is the cobalt panel + tiles + enrol band. First-screen saturated cap **55 %** (planned ~30 %).

## 8. Type
- Direction **sans**: Latin display **Schibsted Grotesk** (500/700), Latin body **Figtree** (400/500/600). CJK: **Noto Sans TC** (zh-TW) and **Noto Sans JP** (ja), Gothic (hei) only, no Mincho anywhere.
- Stacks: display `"Schibsted Grotesk", "Figtree", system-ui, sans-serif`; body `"Figtree", system-ui, -apple-system, "Segoe UI", sans-serif`; `:root:lang(zh-TW)` display `"Schibsted Grotesk", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`, body `"Figtree", "PingFang TC", "Microsoft JhengHei", sans-serif` (no bundled zh/ja family in body, per repo gate); `:root:lang(ja)` display `"Schibsted Grotesk", "Noto Sans JP", "Hiragino Sans", "Yu Gothic", sans-serif`, body `"Figtree", "Hiragino Sans", "Yu Gothic", sans-serif`.
- Load all faces via theme.json `fontFamilies` + `fontFace` (woff2 in assets/fonts; Noto Sans TC/JP subsets via the Hokuto/Hada workaround); copy shared/inc/editor-lang.php to inc/ and require it, so the editor iframe and the front end show the same fonts (check-editor-fonts.mjs en + zh-TW).
- Scale (theme.json, sources `tok:b`): **xxl 4.5rem** (hero H1, 700, lh 1.1; reference 72 px 700 lh 1.2 → 1.1 because ours wraps to 2 lines) · xl 3.25rem (enrol H2, inner H1, 700, lh 1.15) · l **2.5rem** (section H2, 700, lh 1.2, centred for block titles - reference 40 px lh 1.0, raised to 1.2 for wrapping in fr/de) · tile 2.25rem (T1 header headline, 700, lh 1.25) · m 1.5rem (H3, T2 sub-heads 500, lh 1.4) · tagline 1.25rem (500, lh 1.6, `tok:b` 20/1.6) · base **1rem** (lh **1.75**, `tok:b` 16/1.75) · s 0.875rem (chips 700, captions 500; `tok:b` 14 px 700) · xs 0.8125rem (sheet mocks). Chips fluid: `clamp(.8125rem, .35vw + .73rem, 1.125rem)` (`tok:b`).
- CJK: headings ≈ 0.75 × EN, body lh 1.85, letter-spacing 0.04em, `font-feature-settings: "palt"` on headings (the reference uses palt). fr/de `hyphens: auto`.
- Mobile: H1 2.75rem, H2 1.875rem, tile headline 1.75rem, enrol H2 2.25rem.

## 9. Scroll effects (sp-scroll, classes unchanged; 3 effects + parallax)
| Effect | Class | Where | Source (trigger / time / easing) | Ours |
|---|---|---|---|---|
| Tiles scale in, staggered | `sp-stagger` on the tile grid, `sp-reveal sp-reveal--zoom` on each tile | home 3 (tracks), home 8 story cards, For teams tiles, Thanks tiles | MF `scale-in-onload`: scale 0.7 → 1 + fade, 0.8 s ease-in-out, delay 0.2 s (`tok:g`) | IO (sp-scroll), stagger 0.12 s; override on `.sy-tiles .sp-reveal--zoom { --sp-dur: .8s; --sp-ease: cubic-bezier(.42,0,.58,1); }` (= ease-in-out, 0.8 s). Scale comes from sp-scroll (1.06 → 1); do not edit the class or JS |
| Fade-up 24 px | `sp-reveal sp-reveal--up` | section titles (blocks 3-12), T2 sub-blocks in Curriculum, problem/week/faculty text columns | MF `fade-up-onscroll`: 24 px, 0.8 s ease-in-out, at 20 % visible (`tok:g`) | `--sp-dist: 24px` (default), `--sp-dur: .8s`, ease-in-out override as above |
| Scale-settle on the product | `sp-reveal sp-reveal--zoom` | playbook spread (block 5) | MF `scale-in-onscroll` 0.95 → 1, 0.8 s | same override, 0.8 s |
| Count-up | `sp-reveal sp-count` | block 8 facts row (8 / 186 / 41) only | ours (reference has static numbers) | 1.2 s easeOutCubic |
Never on: the hero (no sp-reveal or sp-count in section 1), forms, price list, FAQ answers, legal text. Hover transitions 0.3 s ease-in-out (`tok:g`). `.sp-reveal` count ≤ 60 % of home blocks.

### Parallax (required)
1. **Hero photo** (primary - the reference's "forward" motion carried by the image): Cover `sy-hero__photo sp-parallax`, background = photo 01, **`--sp-par: 8%`** desktop, **`5%`** at ≤ 781 px. Foreground (panel, stats) is outside the moving layer (the panel is a sibling after the Cover, pulled up with negative margin; it never sits inside `.wp-block-cover__inner-container`).
2. **Home block 7 band**: Cover `sy-band sp-parallax` full-bleed 100vw × 640 (mobile 440), background = photo 04, **`--sp-par: 10%`** (mobile 6 %); foreground cobalt quote panel inside the Cover inner container (static).
Reference motion: MF has no parallax (`tok:g` "no scroll listeners, no parallax"); ours translates its load-time scale-up "move forward" into a slow drift of the photo. Reduced motion / `?sp-static` / editor: no movement. check-parallax.mjs must show ≥ 6 px difference on desktop and mobile.

## 10. Responsive rules
- 390 px first screen: no vertical text, no absolutely positioned labels or sheets (peek sheet hidden < 1100 px), panel in flow under the photo, no horizontal overflow, no overlapping text.
- Tiles: 3 columns ≥ 1000 px; 1 column < 782 px (tile header 360 px, sheet cut kept); 782-999 px 1 column max 560 px centred (no horizontal scroller).
- T2 dot lists: 2 columns ≥ 782 px, 1 column below.
- Price list at ≥ 782 px: **full container width (1185 px sheet, 1089 px inner)**, grid `1fr auto`, price cell `white-space: nowrap; text-align: right; font-variant-numeric: tabular-nums`, Schibsted 700 1.25rem; item Figtree 500 1.0625rem with a 0.875rem description line; 1 px `#C8C7CC` rows, row padding 20 px 0. Never clipped at 800 or 1280. Built with div rows (or a table with mobile stacking); ≤ 781 px each row stacks (item, then price left-aligned below).
- Any table (week rows, approval matrix, ladder, fees) stacks on mobile; the approval-matrix mock is divs and scales down, never scrolls sideways.
- Splits (problem, week, faculty, enrol, spread) stack photo-first < 782 px; spread photo becomes 16:10 on top.

## 11. Images (16) - STYLE
STYLE (one string, every image): `Low-key documentary photograph, modern international B2B software office, dim meeting rooms and desks lit mainly by cool screen glow and one window at dusk, deep navy shadows, cobalt-blue light cast from screens, a single small warm amber lamp accent, diverse adults in business casual, candid unposed moments, faces partly in shadow, 35mm lens, shallow depth of field, screens and paper show only abstract blurred lines, blocks and coloured strike marks, no readable text, no numbers, no logos, no brand marks, no signage`
| # | File | Subject / composition | Used on | Home |
|---|---|---|---|---|
| 01 | hero-redline-room.webp | meeting room, large wall screen left-of-centre showing a document with amber strike-through bars (unreadable), a seller in three-quarter profile on the right third looking up at it, two colleagues in shadow at the table; 2.5:1 wide, generate 2000 × 800 | Home hero (parallax) | ✓ |
| 02 | problem-spreadsheet.webp | late evening desk, laptop with an abstract grid of cells glowing, a hand hovering, sticky notes in shadow; 4:3 | Home block 4 | ✓ |
| 03 | playbook-open.webp | thick printed playbook open on a dark desk, amber pen marks in the margins, a ruler, cool window light; 4:5 | Home block 5 spread | ✓ |
| 04 | band-deal-room.webp | wide deal room at dusk, long table, four people leaning over printed orders, city window behind; 21:9, subject low centre | Home block 7 parallax band | ✓ |
| 05 | live-session.webp | a seller at home office joining a live session, laptop light on face, headset, notes; 2.4:1 | Home block 6 | ✓ |
| 06 | story-northlake.webp | two account executives standing at a whiteboard of blank boxes and arrows; 16:10 | Home stories 1 | ✓ |
| 07 | story-quarry.webp | deal-desk analyst at dual monitors with abstract redline blocks, colleague pointing; 16:10 | Home stories 2 | ✓ |
| 08 | story-brightwater.webp | finance partner pinning a printed grid sheet to a corkboard in a deal room; 16:10 | Home stories 3 | ✓ |
| 09 | clinic-review.webp | two faculty and a seller over one printed order with amber marks, close medium shot; 4:5 | Home block 9 | ✓ |
| 10 | faculty-table.webp | seven people around a table in a small studio, mid-discussion, low warm lamp; 3:2 | Home block 10 | ✓ |
| 11 | enrol-signing.webp | a seller's hand signing a printed order form under a desk lamp, blue screen glow behind; 4:3 | Home block 13 | ✓ |
| 12 | founder-window.webp | founder (woman, 50s) half body by a studio window at dusk, calm; 4:5 | About | |
| 13 | ladder-marking.webp | close-up hands marking a printed order with an amber pen; 3:2 | Playbook sample | |
| 14 | team-deal-room.webp | team of five in a glass-walled deal room, one presenting at a screen of abstract bars; 3:2 | For teams | |
| 15 | waitlist-chapter.webp | printed chapter pages beside a closed laptop and coffee, top-down 3/4; 4:3 | Waitlist | |
| 16 | studio-dusk.webp | the Dublin studio room at dusk: long table, plants, window, empty chairs; 3:2 | Contact; post 1 (launch note) featured | |
Post 2 featured = 13 (not on the same page as Playbook sample's use). Journal cards show 16 and 13 (different page from their other use). Each image ≤ 300 KB, ≤ 2000 px; no cut-outs; no repeats on one page; read every image and regenerate if text, logos, broken faces/hands or style drift appear.

## 12. Forms (contract v1 - `steps/form-contract-v1` present)
- Copy pipeline/assets/forms/shippress-forms.php → inc/, CSS + editor JS → assets/, `require_once` in functions.php. Dynamic `shippress_form_slot`; no fake form, no backend, no plugin required, no import-time plugin detection.
- **Contact (/contact/)** - the enrol/enquiry page (no separate booking page exists; every "Enrol in Cohort 9" button points to /contact/ or `#enrol`): section "Apply for Cohort 9" below the 4-step sentence row and the "What to prepare" list, above the address block. `shippress_form_slot( kind=contact )` with fallback = the existing mailto button (`mailto:enrol@seiyaku-academy.example`, translated label key e.g. `contact_email`, class `wp-element-button`, same href/class/text) buffered with `ob_start()`. Expected plugin-form fields (CF7/WPForms, documented in readme for site owners): Name*, Work email*, Company*, Role (select: Account executive / Deal desk / Finance partner / Sales leader), Track (radio A / B / C / Two tracks), Number of seats (select 1, 2, 3-4, team of four, private cohort), One deal you would bring (textarea, anonymised), consent checkbox.
- **Waitlist = newsletter (/waitlist/)**: standalone page (not an alias of the posts list): intro 60 w "Cohort 10 opens 13 April 2027. Join the waitlist for dates first and one free chapter.", slot `kind=newsletter`, `email=enrol@seiyaku-academy.example`, keys `forms_email`, `forms_subscribe` (label "Join the waitlist"), `forms_mail_notice`, `forms_mail_subject`; then the T2 "What you get" list. **Footer** carries the same newsletter slot (night ground). No subscribe form in the home body (the home's waitlist route is the enrol-band pill → /waitlist/). Without plugins: required email input + submit, native mailto POST, visible notice "Opens your email app. Send the request to join the waitlist; you are not on it yet." MailPoet (explicit id) / MC4WP preferred; CF7/WPForms only with an explicit dedicated newsletter form id.
- **Tokens** (style.css maps `--sp-form-*` to theme.json presets): light ground - `--sp-form-surface: #FFFFFF`, `--sp-form-text: #323232`, border 1 px `#C8C7CC` (hover `#323232`), `--sp-form-radius: 10px` inputs (chip radius `tok:d`), submit pill radius 999 px `--sp-form-accent: #0068D5`, `--sp-form-on-accent: #FFFFFF`, hover `#0054AC`, height 48 px; `--sp-form-focus: #0068D5` (2 px outline, offset 2 px); labels Figtree 600 0.875rem; error `#B3261E` text + border; success `#1F7A4D`; notice 0.875rem `#5E6A70`. Dark ground (footer `#0E1424`): surface `#1A2238`, text `#FFFFFF`, border `rgba(255,255,255,.4)`, focus `#7FB4FF`, submit white with night text, notice `rgba(255,255,255,.75)`, error `#FF8A80`, success `#7DD3A8`. Class-scoped to CF7, WPForms, MailPoet, MC4WP (Jetpack/`.wp-block-form` when present) and `.sp-newsletter-fallback` - no global input/form selectors. Checkbox/radio accent `#0068D5`.
- i18n: labels, submit, fallback button, subject, notice via semantic keys in inc/i18n/en.php, translated in en, zh-TW, ja, fr, de (`L10N_SEMANTIC=1`); check rendered output in every locale.
- Forms are never in the first screen and never get `sp-reveal`.

## 13. Similarity table (target ~80 %)
| Dimension | Reference value (`tok`) | Seiyaku value |
|---|---|---|
| Primary colour | `#0068D5`, chip `#0054AC` (a) | same |
| Tile colours | blue / orange `#ED7100` / slate `#85969E`, chips `#0054AC` `#C25200` `#5E6A70` (a) | same three, as Track A/B/C |
| Ground / text / hairline | `#F6F6F6`-`#FAFAFB` / `#323232` / `#C8C7CC` (a, d) | same |
| Dark | pill `#323232` | night `#0E1424` (row "on night") |
| Hero image | one real photo, 1185 × 480 (2.47:1), r24, person looking forward (e) | one real photo, full-bleed 1440 × 580 (2.48:1), seller looking up at the redline screen; panel r24 |
| Hero headline | 72 px 700 lh 1.2 white across the photo (b) | 4.5rem 700 lh 1.1 white on the cobalt panel |
| Hero links | two white pills bottom-right (f) | white solid pill + white outline arrow pill in the panel |
| Header | white 100 px, logo left, dark pill right (f) | white 80 px, wordmark left, anchors, night pill right |
| Tiles | 3 × flooded header + chip + UI screenshot cut by edge + white half, r16, gap 40 (c, d, e) | same, sheet mock 78 % cut by 80 px, r16, gap 40 |
| Chips | 8 px pad, r10, white 14 px 700, darker same hue (f) | same |
| Bullets | 6 px dot in product colour, 2 columns (f) | same, dot = track colour |
| Outline pill | 240 × 48, round, 1 px `#323232`, 16 px arrow-box glyph (d, f) | same |
| Section title | 40 px centred, lh 1.0 (b) | 2.5rem centred, lh 1.2 |
| Body | 16 / 1.75 (b) | 1rem / 1.75 |
| Tagline | 20 / 1.6 centred (b) | 1.25rem / 1.6 centred |
| Container | 1185 inner, padding 80 px ≥ 1000, 24 px below (c) | same |
| Section padding | 80 px (c) | 80 px tiles; 120 px narrative blocks |
| Shadows | none (d) | none |
| Load/scroll motion | scale 0.7→1 0.8 s ease-in-out stagger; fade-up 24 px 0.8 s; scale 0.95→1 at 20 % (g) | sp-reveal--zoom (1.06→1) 0.8 s ease-in-out + sp-stagger 0.12 s; sp-reveal--up 24 px 0.8 s; spread zoom 0.8 s |
| Parallax | none (g) | hero 8 %, band 10 % (required by pipeline) |
| Hover | 0.3 s (g) | 0.3 s ease-in-out |

## 14. Home acceptance checklist
- [ ] First screen 1440 × 900 shows all six KV rows; fingerprint **full-bleed/on-solid-panel/stats-row**: photo edge to edge, no text on the photo, headline on the opaque cobalt r24 panel straddling the photo edge, night stats row (8 / 186 / 6) with cobalt/amber/slate bars, peek sheet clipped at the bottom.
- [ ] White 80 px header with anchors + night "Enrol in Cohort 9" pill; same CTA wording everywhere.
- [ ] Block 3 tiles: three flooded headers (`#0068D5`, `#ED7100`, `#85969E`), darker chips, sheet mocks cut by the header edge, white halves with stacked 240 × 48 arrow pills; zoom stagger.
- [ ] Curriculum: chip + big title + two-column lists with 6 px dots in the track colour.
- [ ] Playbook spread on night with photo 03 and 6 chapter rows (same chapter names everywhere).
- [ ] ≥ 8 photo slots (planned 11), none repeated, no text/logos in photos, low-key STYLE consistent.
- [ ] Parallax on hero photo and band 04 moves ≥ 6 px on desktop and mobile; reduced-motion static; no reveal/count in the hero; forms, fees, FAQ not animated.
- [ ] Fees: 6 prices identical to section 1, full width ≥ 782 px, price nowrap right; stacked at 390 px.
- [ ] Facts identical everywhere: Cohort 9 2 Feb-11 Mar 2027, 6 weeks, 12 sessions, 3 clinics, 24 seats, 148 pages, 8 cohorts, 186 sellers, 41 companies, 7 people, 3 stories.
- [ ] ≥ 600 English words, ≥ 3 narrative paragraphs; 390 px no overflow, no overlap, no vertical text; first-screen saturation ≤ 55 % (planned ~30 %).
- [ ] Footer waitlist newsletter slot (email + submit + notice) readable on night; no form in the first screen; fonts identical in editor and front end (Schibsted Grotesk / Figtree / Noto Sans TC/JP).
