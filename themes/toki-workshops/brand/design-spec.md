# Toki Workshops: design spec (stage 1, binding for implementation)

Slug `toki-workshops`, plan row b46-2, type **landing** (landing-longform, single column), track course, palette_energy **vivid**, font_direction **serif**.
Industry: a facilitation-skills workshop series ("Hold the Room") that trains people to run a room: opening, questions, disagreement, decisions. Workshop-enrolment landing page: home is one long conversion page with an anchor menu and one repeated CTA, **"Take a place"**.
Reference (main): https://www.recruit.co.jp/ (see `reference.md`, `reference-tokens.md`, `ref/*.png`). We borrow structure, component shapes, rhythm, motion and the key-visual concept. We never copy its photos, copy, logos or arcs artwork; all photos are generated, all copy is ours.

---

## 0. Fixed facts and numbers (identical on home, inner pages and all five languages)

| Item | Value |
|---|---|
| Name | Toki Workshops (series name: **Hold the Room**) |
| Founded | **2019** |
| Location | Toki Workshops studio, Lloydkade 40, 3024 Rotterdam, Netherlands (fictional address; local formats per language in brand.md) |
| Email | hello@tokiworkshops.example |
| Office hours | Mon–Fri **10:00–17:00 CET** |
| Workshop day | Thursdays, doors **09:00**, workshop **09:30–17:00**, lunch included |
| Series | **4 workshop days**, one Thursday a week for four weeks |
| Cohort size | **12 places**, **2 facilitators** in every room |
| Currency | **EUR** in every language (no conversion) |

### Cohorts 2027 (the three hero pager segments and the Dates section)
| Cohort | Days (all Thursdays) | Status line |
|---|---|---|
| Spring | 11, 18, 25 Mar + 1 Apr 2027 | 12 places |
| Early summer | 6, 13, 20, 27 May 2027 | 12 places |
| Autumn | 9, 16, 23, 30 Sep 2027 | Waitlist opens 1 Jun 2027 |

### The four days
1. **Opening a room**: check-ins, purpose, agreements, the first ten minutes.
2. **Questions that work**: open, narrowing and deciding questions; silence; the brown-paper question.
3. **Holding disagreement**: naming tension, pairs and trios, keeping the quiet voices in.
4. **Closing with decisions**: dot voting, consent rounds, owners and dates, the last ten minutes.

### A day, three movements (T2 cells on home)
Open 09:30–11:30 · Hold 11:45–15:00 (lunch 12:45–13:30) · Close 15:15–17:00.

### Fees (6 rows, price list)
| # | Item | Price |
|---|---|---|
| 1 | Full series, 4 days (one place) | €1,280 |
| 2 | Single day (any one of the four) | €360 |
| 3 | Team of three, full series | €3,450 |
| 4 | Reduced place (non-profit, freelancer, teacher) | €880 |
| 5 | In-house day for your team (up to 14 people) | €4,200 |
| 6 | Follow-up coaching call, 60 min | €140 |
All prices include materials and lunch; VAT shown on invoice. Payment: 30% deposit to hold a place, balance 14 days before Day 1. Cancellation up to 21 days before Day 1: full refund minus €60.

### People (8 named; all fictional)
| Name | Role |
|---|---|
| Ines Varela | Founder (2019), lead facilitator, Days 1 and 4 |
| Tomasz Wierzbicki | Facilitator, Day 3 (disagreement) |
| Amara Nwosu | Facilitator, Day 2 (questions) |
| Mei-Lin Arroyo | Graphic facilitator, the brown-paper walls |
| Henrik Dahl | Room host, studio and logistics |
| Leila Haddad | Programme coordinator, enrolment and invoices |
| Jonas Becker | Participant story 1: engineering team lead, retrospectives |
| Sofía Marín | Participant story 2: deputy head of a secondary school, staff meetings |
(Third story, Priya Raman, programme manager at a community NGO, consultations, appears only in the Stories block and the About page; she is the 9th name and is allowed because she is a story subject, not staff.)

### Stories (3)
Jonas (retros that end with owners), Sofía (staff meeting with 40 teachers in a hall), Priya (a neighbourhood consultation that kept the quiet voices in). Phrasing is personal experience, no promised results, no figures.

### Enrolment process (rendered as T4 hairline rows, never a step grid)
1 Choose a cohort → 2 A 20-minute fit call with Leila → 3 Deposit (30%) holds the place → 4 Pre-work pack 14 days before Day 1 → 5 Four Thursdays → 6 Follow-up call 30 days after Day 4.

---

## 1. Signature techniques (from recruit.co.jp, all obvious at a glance)

### T1. Framed photo window + solid caption panel + segmented booking bar (Recruit hero: caption slab + 3-bar pager + pause disc)
- **Reference**: https://www.recruit.co.jp/ first screen (ref/rc-first.png). Full-width 2.36:1 photo (1440×610) directly under a 117px white header; a white ~80% translucent caption slab 493×104 sits flush-left on the photo's lower part with a 30px circle arrow at its right end; under the photo a segmented pager of three 3px bars (~165px each, active one fills in accent blue as the slide timer) and a 24px outline circle pause disc.
- **Ours** (home block 1, `toki-hero`): the photo becomes a **framed window** inset 32px on a night ground; the slab becomes a **solid vermilion panel** (opaque, never translucent) holding the H1; the pager becomes the **booking bar** whose three segments are the three cohorts.
- Geometry at 1440×900 (hero section ground `#14110F`, min-height 100vh, max 900px):
  - Overlay header 0–88px (see §5).
  - Window: x 32→1408 (1376 wide), y 88→672 (584 tall) = **2.36:1** (token c: hero 1440×610 = 2.36:1). Radius 0 (token d). `object-fit: cover`.
  - Panel: x 32→632 (**600px** wide, 41.7% of window; ref slab 493/1440 = 34%, enlarged to carry the 4.5rem H1), y 452→712: height 260px, **extends 40px below the window's bottom edge** onto the night ground, left edge flush with the window's left edge. Padding 40px. Content: H1, one sub-line, 30px circle arrow at the right end of the sub-line (white fill, vermilion arrow, links to `#dates`).
  - Booking bar: y 736→808, x 32→1408, on night. Left: three segments, each **200px** wide with 24px gaps (ref ~165px + gaps; widened for labels): a 3px bar (track `rgba(246,239,227,.28)`, fill `#E0312A`), label under it 8px gap: cohort name Source Serif 4 0.8125rem 600 uppercase letter-spacing .08em cream + date "from Thu 11 Mar 2027" 0.9375rem cream. Then the **24px outline pause disc** (1px cream border, two 2×8px bars) 24px right of segment 3 (ref pause at x555 right after the bars). Right end (flush right x1408): a line "12 places · €1,280 the series" 0.9375rem cream 70% and the CTA button "Take a place" (vermilion `#E0312A`, white text 1rem 600, padding 14px 28px, radius 0) → `#enrol`.
- **Must not be diluted**: panel is opaque vermilion (not translucent, not cream, not a tint); it overlaps the window edge (half on photo, 40px on night); the bars are 3px hairlines, not dots or pills; the pause disc is a circle; the window is inset on night (visible night frame on left, right and top), not full-bleed.

### T2. Open ruled cells (Recruit "Service" cards, ref/rc-s1800.png)
- **Reference**: three 346px columns separated by 1px vertical rules (`#E0E3EA`), the outer cell box open at the bottom; inside each a 3:2 photo (265×177) inset 40px, a three-line title 18px/30px weight 500, a 30px circle arrow bottom-right, and a 2–3px pale underline closing the cell.
- **Ours**: home blocks 3 (`toki-day`, A day in three movements) and 6 (`toki-who`, Who it is for). Container 1040px; 3 columns of 346px; 1px `#E0E3EA` rules on top, left and right of each cell, no bottom rule on the box; cell padding 40px; photo 3:2 full inner width (266px), radius 0; time/eyebrow line Source Serif 4 0.8125rem 600 vermilion uppercase ("09:30–11:30"); title Fraunces 1.25rem/1.6 weight 500 (exactly three lines in en, `<br>` allowed); body 0.9375rem/1.75 ~30 words; 30px circle arrow right-aligned (white fill, 1px `#E0E3EA`, vermilion arrow; hover fills vermilion, arrow white, 1s ease (token g)); a **3px `#DDDDDD` underline** across the inner width closing the cell (hover: underline turns vermilion).
- **Must not be diluted**: vertical 1px rules between cells are visible; photos are inset inside the cell (not edge-to-edge); 3px closing underline; circle arrow (not a text link only). No card shadows, no rounded cards.

### T3. Vermilion Latin section words revealed character by character (Recruit "Service / Culture / Careers / Information / Featured" + animated-text-char)
- **Reference**: every section opens with a Latin word ~36px bold in the accent colour, characters split into spans revealing one by one, 0.6s cubic-bezier(0.165,0.84,0.44,1) (ref/scroll-rc-before.png → scroll-rc-after.png).
- **Ours**: every home section after the hero and every inner page section opens with one Latin word in **Fraunces 2.25rem (36px) weight 700, `#E0312A`**: Promise, Day, Series, Who, Dates, Fees, People, Stories, FAQ, Enrol. Under it (16px gap) the serif H2 (Fraunces 2.6rem/1.15 weight 500 ink). The word is a paragraph `p.tk-word` in block markup (editable, not CSS `content`); each letter wrapped in `<span class="sp-reveal sp-reveal--up">` inside `p.tk-word.sp-stagger`, with `aria-label` = the word on the paragraph and `aria-hidden="true"` on the spans' wrapper. See §8 for timing. The word stays Latin in all five languages; H2 is translated.
- **Must not be diluted**: the word is vermilion and bold, ≥ 2.25rem, sits directly above the heading, left-aligned to the 1040 container.

### T4 (support). Dated hairline rows with circle arrows on a tinted band + dotted-leader figure panel (Recruit "Information" ref/rc-s5400.png and "Culture" ref/rc-s3600.png)
- Rows **81px** tall, 1px rules (`#E0E3EA` on light, `rgba(246,239,227,.2)` on night), date column 264px Source Serif 4 1rem 700, text column, 30px circle arrow at the right end (inset 25px). Used for: the four days (block 5), the three cohorts (block 7 on night), the facilitators (block 9), enrolment process (Enrol page), post list (News).
- Dotted-leader panel: white card on the cream band, padding 40px, rows: label 1rem ink, 1px dotted `#8A8278` leader filling the gap, value in **Fraunces 1.75rem 600 vermilion** + small unit 0.8125rem ink (ref: big blue numerals + small unit words). Used for Fees (block 8) and the Enrol page.

### Continuation to inner pages (≥ 4 required; all listed are mandatory)
| Page | T1 | T2 | T3 | T4 |
|---|---|---|---|---|
| About | mini window (see below) with P15 | three principles cells (no photos, text only, same rules + underline) | yes | 2019→2027 milestones rows |
| The Series | mini window P08 | "What you take home" 3 text-only cells (same rules + underline) | yes | four days rows (expanded, 2 lines each) |
| Facilitators | mini window P13 | — | yes | one row per person (6 staff) |
| Enrol (booking) | mini window P14 + the same 3-segment cohort bar (static, no timer) | — | yes | cohort rows + process rows + dotted-leader fee panel |
| News (posts list) | mini window P07 crop | — | yes | post list as dated hairline rows (exactly the ref Information layout) |
| Single post / category / tag | — | — | category word as T3 above title | related posts as rows |
| Newsletter (waitlist) | mini window P16 | — | yes | — |
| Contact | mini window P04 (crop) | — | yes | contact details rows (address, email, office hours, workshop days) |
| Privacy / Terms / Thanks | — | — | yes | — (long text; no reveal) |

**Mini window** (inner page head): night ground band, window inset 32px, **2.36:1 at 1376 wide but capped at 420px tall** (crop `object-position` per page), solid vermilion panel flush-left overlapping the window's bottom edge by 40px, 520px wide, holding the page H1 (Fraunces 3.25rem white) and a one-line sub; under it on night a 3-segment hairline bar used as an in-page anchor index (labels = the page's three main sections; the first bar is filled vermilion, no animation).

---

## 2. Key visual concept

### (1) Reference first screen: concept, story, signature motion
recruit.co.jp opens with a wide, bright aerial photograph of a city skyline under a pale sky. Thin multi-coloured arcs rise from different points of the skyline and meet in one sweep across the sky: many paths converging. The caption reads, in translation, "An encounter that does not exist yet. Faster, simpler, closer." The story is **connecting people**. Signature motion: a slow cross-fade slider (3 slides, ~6s each, 1s fade) whose segmented pager bar fills as the timer, plus a pause disc; header hides on scroll down and returns on scroll up (0.5s ease-in-out).

### (2) Our translation (facilitation workshop, same composition, same motion idea, same image type = high-key documentary photo)
A bright, high-key room: a facilitator pins **one question card** high on a wall of brown paper while four colleagues lean in towards it. Over the photo, four thin vermilion lines (our own SVG, not the reference artwork) rise from the four colleagues and converge on the pinned question: many people, one question, the room connecting. The caption on the solid panel says it in our words: **"Hold the room."** / "Four Thursdays on opening, questioning, disagreeing and deciding, with twelve people and two facilitators." The slider cross-fades three scenes from the same room (P01–P03); the booking bar under the window is the reference pager, and each segment is a cohort, so "the next encounter" becomes "the next cohort".

### (3) KV checklist (every item implemented and visible on the first screen at 1440×900)
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Full-width 2.36:1 skyline photo under the header | Framed window 1376×584 (inset 32px on night), facilitator pinning a question on brown paper, four colleagues leaning in | x32–1408, y88–672 | CSS cross-fade between 3 stacked figures, 18s loop (6s each, 1s fade, `ease`); reduced-motion / `?sp-static` = P01 only | P01, P02, P03 |
| 2 | Thin multi-colour arcs rising and converging over the city | Four 1.5px vermilion `#E0312A` SVG curves from the four colleagues (start points at 30/40/48/56% x, 62–70% y of the window) converging on a 10px vermilion pin dot at **66% x, 28% y** (the pinned question); stroke-linecap round, opacity .9 | over the window, right of centre, never under the panel | stroke draw-on 1.2s `cubic-bezier(0.165,0.84,0.44,1)` once on load (stroke-dashoffset), lines stay; reduced-motion / `?sp-static` = fully drawn | drawn on P01 (stays over P02/P03; prompts put the paper wall and question in the same region) |
| 3 | Translucent white caption slab with tagline + 30px circle arrow | **Solid vermilion panel** 600×260, H1 "Hold the room." Fraunces 4.5rem white + sub-line + white circle arrow → #dates | flush-left on the window, y452–712 (40px below window edge) | static (no reveal in hero) | — |
| 4 | Segmented 3-bar timer pager + 24px pause disc | **Booking bar**: three 200px cohort segments (3px bars + cohort/date labels), pause disc, price line, "Take a place" button | y736–808, full window width | active bar fills 0→100% over 6s in sync with the slide (`linear`); pause disc toggles `is-paused` (animation-play-state) and also pauses on hover/focus-within; reduced-motion = bar 1 full | — |
| 5 | Header: logo left, nav right | Overlay header on the night frame: wordmark left, 6 anchor links + "Take a place" right | y0–88 | link opacity .5s `cubic-bezier(0.075,0.82,0.165,1)` on hover (token g); no scroll-hide (no scroll listener allowed) | — |
| 6 | Latin accent word starting the next section, visible at the fold | "Promise" in vermilion Fraunces 2.25rem begins at y≈860 (first characters peek above the fold at 900) | below booking bar, x200 | T3 char reveal (first section after hero) | — |

Images P01–P03 are in the image list (§9). The arcs, panel, booking bar and pause disc are required on the first screen; dropping any of them fails the spec.

---

## 3. First screen composition

**hero_composition = framed-window · hero_text = on-solid-panel · hero_footer = booking-bar · hero_fingerprint = framed-window/on-solid-panel/booking-bar**

- **framed-window**: the photo never touches the viewport edges; 32px night frame left, right and top (under the header), night continues under it. Not full-bleed. 2.36:1 on desktop; on 782–1279px the window keeps 32px inset and 2.1:1; on mobile 16px inset and 6:5.
- **on-solid-panel**: all hero text (H1, sub-line, circle arrow) lives inside the opaque vermilion panel; **no text is set directly on the photo**. The panel overlaps the window's bottom edge (−40px onto night). The SVG lines are drawing, not text.
- **booking-bar**: a full-window-width bar under the photo on night with the three cohort segments, pause disc, price line and the CTA. This is the hero footer; there is no other info strip.
- Forbidden: full-bleed photo with overlaid title + bottom info strip; tables, forms, search boxes on the first screen; giant centred type.
- Saturated share (scripts/check-first-screen.py, vivid row): limit **55%**; target **18–28%** (panel 600×260 ≈ 12% of 1440×900, CTA + bars + lines ≈ 2%, photo is high-key with low saturation; night and cream are unsaturated).
- Text sizes: H1 Fraunces **4.5rem (72px)/1.02, weight 600, letter-spacing −0.01em**, white, one line in en (zh-TW/ja 3.375rem, fr/de may wrap to two lines: panel grows upwards, bottom edge stays at y712). Sub-line Source Serif 4 1.25rem/1.5 (token b: sub-line ~20px) white, max 2 lines.

### Mobile 390×844
- Header bar 64px night, wordmark left, "Menu" button right (overlay menu with anchors + CTA).
- Window: x16–374 (358 wide), height 298 (6:5), `object-position: 60% 35%` so the pin and two colleagues stay in frame; SVG lines kept (scaled by the same viewBox and `preserveAspectRatio="xMidYMid slice"`).
- Panel: **in normal flow** (no absolute positioning), `margin-top: -24px`, width calc(100% − 32px), left flush with the window, padding 24px; H1 2.75rem; sub-line 1.0625rem.
- Booking bar: in flow under the panel, segments stacked as three rows (3px full-width bar, label under), pause disc on the right of row 1, price line, then full-width CTA button 52px tall.
- No vertical text, no absolutely positioned labels over text, no horizontal overflow.

---

## 4. Home page (landing-longform, single column, anchor menu)

Container 1040px (x200–1240 at 1440, token c), section padding 176px top/bottom on light (token c), 128px on night bands. White ground `#FFFFFF` by default; cream band `#F6EFE3` replaces the reference's `#F3F5FA` tint.

| # | Pattern / anchor | Purpose | Layout and photos | Copy |
|---|---|---|---|---|
| 1 | `toki-hero` `#top` | promise + next cohorts + CTA | T1 + KV (§2, §3). Night. **P01, P02, P03** | H1 3 words + 22-word sub + bar labels |
| 2 | `toki-promise` `#promise` | one-sentence promise + why | White. T3 word "Promise", H2 "Meetings are rooms. Someone has to hold them." in a 720px column starting at x200; two narrative paragraphs (1.125rem/1.8); signature line "Ines Varela, founder" 0.875rem with a 40px vermilion 3px rule above it | 120 words, 2 paragraphs |
| 3 | `toki-day` `#day` | what a day covers | White. T3 "Day", H2 "One Thursday, three movements."; one intro sentence; **T2** three cells: Open 09:30–11:30 (**P04**), Hold 11:45–15:00 (**P05**), Close 15:15–17:00 (**P06**); arrows → The Series page | 3 × 30 words + 25 intro |
| 4 | `toki-room` | breathing photo band, parallax | Full-bleed **P07** band 1440×560 inside `sp-parallax` (`--sp-par: 10%`). Foreground (not in the moving layer): a night slab bottom-left at x200, 520 wide, padding 32px, Fraunces 1.75rem cream: "Twelve people, two facilitators, one long wall of brown paper." | 12 words |
| 5 | `toki-series` `#series` | the four days | Cream band. T3 "Series", H2 "Four Thursdays, one skill at a time."; **T4** four 81px rows: "Day 1" (vermilion Fraunces 1.25rem) / title (Fraunces 1.25rem) / one line (0.9375rem) / circle arrow → Series page. Under the rows, a 3:2 photo **P08** at 680px wide right-aligned to the container with a 0.8125rem caption left of it ("Day 2: sorting the questions before we ask them.") | 4 × 18 words + 40 |
| 6 | `toki-who` `#who` | who it is for | White. T3 "Who", H2 "For people who run the meeting, not just attend it."; **T2** cells: Team leads (**P09**), Teachers and school leaders (**P10**), Organisers and programme staff (**P11**); arrows → Enrol | 3 × 30 words |
| 7 | `toki-dates` `#dates` | the three cohorts | **Night** `#14110F` band. T3 "Dates" (vermilion on night), H2 cream "Three cohorts in 2027."; **T4** rows on night: cohort name / four dates / "12 places" or "Waitlist opens 1 Jun 2027" / circle arrow (cream outline, vermilion arrow) → `#enrol` | 3 rows + 20 |
| 8 | `toki-fees` `#fees` | price list | Cream band. T3 "Fees", H2 "One price per place, lunch included."; **dotted-leader panel** (T4) full 1040 width, 6 rows from §0; under it 0.875rem notes (deposit, cancellation). No reveal. | 6 rows + 40 |
| 9 | `toki-people` `#people` | facilitators | White. T3 "People", H2 "Two facilitators in every room."; framed **P12** (4:5, 420 wide) left + right column 540: Ines narrative paragraph (60 words) then **T4** rows for Ines, Tomasz, Amara, Mei-Lin (name Fraunces 1.25rem / role / day) → Facilitators page. Not a team grid. | 60 + 4 rows |
| 10 | `toki-stories` `#stories` | 3 participant stories | Cream band. T3 "Stories", H2 "What changed in their rooms."; **P13** 2.36:1 framed at 1040 wide (radius 0) then three stacked quotes, each: 3px × 40px vermilion rule, quote Fraunces italic 1.5rem/1.5 (35–45 words), name + role 0.875rem. Separated by 1px `#E3DACB` rules. | 3 × 45 words |
| 11 | `toki-faq` `#faq` | FAQ-lite | White. T3 "FAQ", 5 `core/details` rows, 81px min, 1px rules, summary Fraunces 1.125rem, + icon in a 30px circle (rotates to × .3s). Questions: Do I need experience? / Can I take a single day? / Is it online? (no, in person only) / What if I miss a Thursday? / Do you run in-house days? | 5 × 40 words |
| 12 | `toki-enrol` `#enrol` | the one conversion block | Night band. Mini **T1**: framed **P14** (3:2, 1040 wide, inside `sp-parallax --sp-par: 7%`) with a solid vermilion panel flush-left overlapping its bottom edge by 40px: T3 word "Enrol" (white), H2 white "Take a place in the next cohort.", one line "Spring cohort from Thu 11 Mar 2027 · €1,280", buttons: "Take a place" (white ground, vermilion text) → Enrol page, "Ask a question" (text link, white underline) → Contact | 30 |
| — | footer (template part) | waitlist signup + links | Night. Newsletter slot ("Hear when the autumn cohort opens"), address, office hours, links to About, Series, Facilitators, News, Newsletter, Contact, Privacy, Terms | 40 |

- One CTA wording everywhere: **"Take a place"** (header, hero bar, block 7 rows, block 12). Anchor menu (6): Day · Series · Who · Dates · Fees · People.
- English home ≥ 250 words (planned ≈ 900), narrative paragraphs in blocks 2 (×2), 9, 10 (≥ 3 required). CJK home ≥ 500 characters.
- **Home photo positions: 14** (P01, P02, P03, P04, P05, P06, P07, P08, P09, P10, P11, P12, P13, P14), no repeats; ≥ 11 visible in `?sp-static` (P02/P03 are stacked hidden slides).

### Comparison with the most recent themes (home block order)
| # | Mitsuba Cargo | Kurashi Clinic | Hama Marine | Fuda Signworks | **Toki Workshops** |
|---|---|---|---|---|---|
| 1 | heavy headline + single pill beside moving-subject photo | info box with vertical tab docked on photo | flush three-pane product hero | three abutting square tiles at stepped offsets | **framed window on night + solid vermilion panel + booking bar** |
| 2 | outlined product cards | frame-tile grid around open title | docked cell bar | pen-ellipse words | **narrow promise column** |
| 3 | full-bleed photo bands with scrim headline | blurred hero continuation band | mixed-size spec mosaic | translucent header slab + caption strip | **open ruled cells (day)** |
| 4 | — | — | dim medallion band | — | **parallax room band with night slab** |
| 5–12 | — | — | — | — | hairline rows (series) → ruled cells (who) → night dated rows → dotted-leader fees → portrait + rows → stories → FAQ → enrol window |
Why not alike: no tiles, mosaics or stepped offsets; no pill-only hero, no docked info box or vertical tab; no translucent slab (ours is solid); no scrim headline on full-bleed photos; the page is one long single column driven by hairline rows and ruled cells, with the booking bar as a unique hero footer.

---

## 5. Header, footer, global chrome
- **Overlay header** (plan nav = overlay): `position:absolute` over the hero's night frame, transparent, 88px tall, padding-inline 32px. Wordmark "Toki Workshops" Fraunces 1.5rem 600 cream (no image logo). Right: 6 anchor links Source Serif 4 0.9375rem/1.47 (15/22, token b) cream, gap 32px; then the CTA button vermilion 0.9375rem 600, padding 12px 22px (token c 22/28 → ours 12/22 for the smaller header), radius 0. On inner pages the header sits over each page's night mini-window band, links point to `/#day` etc. Exactly one top menu.
- < 960px: 64px header bar (in flow, night), "Menu" button opens a full-screen night overlay with the anchors stacked (Fraunces 1.75rem) and the CTA.
- Footer: night, 3 columns at ≥ 960 (newsletter slot 1/2, address + hours, links), stacked on mobile; bottom line 0.8125rem cream 60% "© 2027 Toki Workshops · Rotterdam". Top edge: a 3px vermilion hairline the full container width (echo of the pager bars).

---

## 6. Inner pages (≥ 8 + post templates)
Every page: mini T1 head → T3-led sections → closing line with circle arrow "Take a place" → footer. No sidebar.

1. **About** (`about`): head P15 (studio doorway); story in 3 sections (2019: Ines leaves project management to run rooms; why brown paper and Thursdays; why 12 places); three principles as text-only T2 cells (Start with the room / Ask before you tell / End with a name and a date); milestones T4 rows (2019 first open Thursday, 2021 Day 3 added, 2023 move to Lloydkade 40, 2025 in-house days, 2027 three cohorts). Priya's longer story.
2. **The Series** (`series`): head P08; four day rows expanded (each 2 lines + "you leave with…"); a day timetable as hairline rows (09:00 doors … 17:00 close); "What you take home" text cells; P17 (lunch table) 3:2 inside the text column.
3. **Facilitators** (`facilitators`): head P13; T4 row per staff member (6: Ines, Tomasz, Amara, Mei-Lin, Henrik, Leila) with role, days, a 40-word bio; P12 portrait once beside Ines's row. Not a grid of portraits.
4. **Enrol** (`enrol`, booking page): head P14 + static cohort bar; cohort rows; dotted-leader fee panel (6 rows identical to §0); process rows (6); **booking form slot** (§11); payment and cancellation notes.
5. **News** (`news`, the posts page, empty content, role `posts`): head P07 crop; posts as dated hairline rows (date 264px column, title, circle arrow), the reference Information layout.
6. **Single post / category / tag** (`single.html`, `archive.html`, `tag.html`): category T3 word, title Fraunces 3.25rem, date, featured image 2.36:1 framed (no radius), text column 680px; tag template copies archive with "TAG".
7. **Newsletter** (`newsletter`, waitlist / early access): head P16; 2 paragraphs (what you get: cohort openings first, one letter a month); **newsletter slot**; privacy line.
8. **Contact** (`contact`): head **P04** (crop on the circle of chairs); contact rows (address, email, office hours, workshop day hours); **contact form slot**; directions paragraph (tram 23 stop "Lloydstraat", fictional wording kept generic).
9. **Privacy**, 10. **Terms** (fees, deposit, cancellation identical to §0), 11. **Thanks** (after signup/booking: what happens next, Leila replies within 2 working days).

Posts (4, each with category + tags): "Spring 2027 cohort is open" (Cohorts; cohort-2027) P03 · "Why we still use brown paper" (Practice; room-setup) P07 · "Three questions that open a room" (Practice; questions) P05 · "What happens on Day 3" (Practice; disagreement) P16. Categories: Cohorts, Practice.

---

## 7. Colour, type, tokens

### Palette (source + share)
The reference's colour system is white / ink `#2D3133` / blue `#0066C0` / tint `#F3F5FA`. We keep its **ground, ink and rule values** and swap the accent and the dark band to the plan row (vermilion on night, palette_energy vivid). Reason for the accent change: the plan row fixes vermilion `#E0312A` and requires a vivid first screen; a corporate blue would clash with the plan and with the "on night" direction.

| Role | Hex | Source | Use | Share |
|---|---|---|---|---|
| Ground | `#FFFFFF` | ref ground (token a) | default section ground | ~45% |
| Ink | `#2D3133` | ref text (token a, exact) | body text, headings on light | text |
| Night | `#14110F` | plan row ("on night") | hero frame, mini-window heads, Dates, Enrol, footer | ~25% |
| Vermilion | `#E0312A` | plan row hex; role of ref accent `#0066C0` | hero panel, CTA, T3 words, pager fill, KV lines, circle-arrow glyphs, fee numerals | ~10% (first screen 18–28%, cap 55%) |
| Cream band | `#F6EFE3` | role of ref tint `#F3F5FA` (plan "cream") | Series, Fees, Stories bands; text on night | ~18% |
| Paper | `#FFFDF8` | ours | fee panel card on cream, form surfaces | ~2% |
| Rule | `#E0E3EA` | ref border (token d, exact) | rules on white | — |
| Rule warm | `#E3DACB` | `#E0E3EA` warmed for cream | rules on cream | — |
| Underline | `#DDDDDD` | ref card underline (token d) | T2 closing 3px line | — |
| Ochre | `#E8A33D` | ours | focus ring on night only | < 1% |
Contrast: ink on white 12.7:1; ink on cream 11.6:1; cream on night 17:1; white on vermilion 4.5:1 (only ≥ 18px 600 or ≥ 24px); vermilion on night 4.1:1 (only the 36px T3 words and arrows, never body text); vermilion on white 4.6:1.

### Type (font_direction = serif)
- Latin display: **Fraunces** (variable, opsz on; weights 400, 500, 600, 700, italic 400). Latin body: **Source Serif 4** (400, 600, italic 400).
- zh-TW: display stack `"Fraunces", "Noto Serif TC", serif` (bundled Noto Serif TC subset, Ming serif); body stack `"Source Serif 4", "Songti TC", "PMingLiU", serif` (system Ming serif, no bundled zh, no JP font).
- ja: display `"Fraunces", "Noto Serif JP", serif` (bundled subset); body `"Source Serif 4", "Hiragino Mincho ProN", "Yu Mincho", serif`.
- All loaded via **theme.json `fontFamilies` + `fontFace`** (woff2 in assets/fonts, each listed in theme-meta `fonts[].files` with licence, OFL); editor and front end identical; copy `shared/inc/editor-lang.php` because style.css uses `:lang()`. zh/ja subsets via the Hokuto/Hada method.
- Sizes (theme.json presets): small 0.8125rem · base 1rem · body 1.0625rem/1.75 · medium 1.25rem · large 1.75rem · section-word 2.25rem · x-large 2.6rem · xx-large **4.5rem** (max ≥ 4.25rem ✓). CJK headings ×0.75, CJK body line-height 1.85; fr/de `hyphens:auto`.
- Line heights: H1 1.02, H2 1.15, card titles 1.6 (ref 18/30), nav 1.47 (ref 15/22), body 1.75.

### Radius, borders, shadows (token d)
Radius **0** everywhere except circles (30px arrows, 24px pause disc, FAQ icon). Borders 1px. No shadows anywhere.

---

## 8. Scroll and motion

| Effect | sp-* | Where | Source (reference) | Trigger / time / easing |
|---|---|---|---|---|
| Char-by-char section word | `p.tk-word.sp-stagger` > `span.sp-reveal.sp-reveal--up` (per letter, `display:inline-block`) | every T3 word on home blocks 2,3,5,6,7,9,10,11 and inner pages | recruit.co.jp animated-text-char | IntersectionObserver (sp-scroll.js); `--sp-dur: .6s`, `--sp-ease: cubic-bezier(0.165,0.84,0.44,1)`, `--sp-dist: 18px`; theme CSS overrides `--sp-delay` per letter: `.tk-word > .sp-reveal:nth-child(n)` = (n−1) × 40ms up to 12 letters (overriding the default .12s steps) |
| Cells rise | `.sp-stagger` on the T2 row, each cell `sp-reveal sp-reveal--up` | home blocks 3, 6; About principles | recruit.co.jp card entrance (our timing) | 0.7s, steps .12/.24s (sp-stagger default), `--sp-dist: 24px`, `--sp-ease: cubic-bezier(0.165,0.84,0.44,1)` |
| Parallax | `sp-parallax` | home block 4 (P07, `--sp-par: 10%`, mobile 6%) and block 12 (P14, `--sp-par: 7%`, mobile 5%) | ref hero's slow photographic drift (Swiper fade) translated to scroll | CSS scroll-driven / JS IO fallback, layer scale 1.18 |
- **Parallax (required)**: block 4 `toki-room`: outer full-bleed Group `sp-parallax` with `--sp-par:10%` (≤ 781px: 6%), background = `figure > img` P07 1440×560 `object-fit:cover`; foreground = the night slab with the sentence, positioned in a separate inner Group (not in the moving layer). Reference counterpart: the slow cross-fading skyline (static photo that keeps moving gently). Second one on block 12 P14. `check-parallax.mjs` must show ≥ 6px drift desktop and mobile, 0 under reduced motion.
- Hero: **no reveal**; only its own CSS keyframes (cross-fade, bar fill, line draw), all disabled under `prefers-reduced-motion`, `html.sp-no-motion` and `?sp-static` (first slide, bar 1 full, lines drawn). Pause button = `<button class="tk-pause" aria-pressed>` with a ≤ 15-line `assets/toki-hero.js` click toggle (no scroll listener).
- Never reveal: hero, fee panel, forms, legal text, FAQ answers. Reveals below the fold ≥ 3. Header scroll-hide is **not** implemented (would need a scroll listener).
- Hover: circle arrows fill 1s ease; links opacity .5s `cubic-bezier(0.075,0.82,0.165,1)`; with `transition-delay:0s` on hover rules.

---

## 9. Images (17, Grok, one at a time; read each one)

IMAGERY = **photo**. STYLE (exact string for every image):
`high-key documentary photograph, bright white workshop room with large windows and soft daylight, walls covered in plain brown kraft paper and blank pale sticky notes, diverse adults in relaxed smart-casual clothes in white, grey, navy and oatmeal, natural candid poses, leaning in and listening, soft shadows, warm neutral skin tones, 35mm lens, clean modern international city setting, no text, no letters, no logos, no brand marks, no Japanese elements`

No cutouts; ≤ 300 KB, ≤ 2000px; one readme line each.

| ID | Subject / composition | Ratio | Used on (once per page) |
|---|---|---|---|
| P01 | **KV**: facilitator (woman, 40s) on the right third reaching up to pin one blank card high on a brown-paper wall (card at ~66% x, 28% y); four colleagues seated/leaning in at the left-centre (heads 30–56% x, 40–60% y), lower-left third calm (floor/table) for the panel | 2.36:1 | Home hero (slide 1) |
| P02 | same room, facilitator standing at the brown-paper wall on the right, group in a half-circle of chairs facing it, lower-left calm | 2.36:1 | Home hero (slide 2) |
| P03 | three people standing at the brown-paper wall placing blank sticky notes, facilitator watching from the right, lower-left calm | 2.36:1 | Home hero (slide 3); post "Spring 2027 cohort is open" |
| P04 | morning arrival: circle of chairs, two people with coffee cups talking, daylight | 3:2 | Home Day/Open; Contact head (crop) |
| P05 | two participants in a paired conversation, one listening intently | 3:2 | Home Day/Hold; post "Three questions" |
| P06 | hands placing small coloured dot stickers on blank cards on brown paper (dot voting) | 3:2 | Home Day/Close |
| P07 | wide room from the back, a long brown-paper wall covered with blank cards, twelve people seated, facilitators at the wall | 2.36:1 | Home room band (parallax); News head; post "Brown paper" |
| P08 | overhead: hands sorting blank sticky notes into clusters on a white table | 3:2 | Home Series; Series head |
| P09 | team lead with four engineers standing at a laptop-free stand-up near a window | 3:2 | Home Who/Team leads |
| P10 | school staff room, a teacher leading a small meeting around a table | 3:2 | Home Who/Teachers |
| P11 | community hall, organiser with a mixed-age group on folding chairs | 3:2 | Home Who/Organisers |
| P12 | portrait of the founder (woman, 40s, short grey-streaked hair) standing by the brown-paper wall, calm | 4:5 | Home People; Facilitators (Ines row) |
| P13 | two facilitators taping brown paper to the wall before a session | 2.36:1 | Home Stories; Facilitators head |
| P14 | empty prepared room: twelve chairs in a circle, paper on walls, morning light | 3:2 | Home Enrol (parallax); Enrol head |
| P15 | bright white brick building entrance with tall windows and a plain door, daylight | 4:5 | About head |
| P16 | participant writing in a notebook by a window after a session | 4:5 | Newsletter head; post "Day 3" |
| P17 | long lunch table, group eating and talking | 3:2 | Series page |
Home uses P01–P14 (14 positions, no repeats).

---

## 10. Responsive rules
- 390px: no vertical text, no absolutely positioned labels over text, no horizontal scroll; hero per §3.
- T2 cells: < 782px one column (cells keep side rules and the 3px underline); 782–1039 one row of 3 at reduced padding 24px.
- T4 rows: < 600px date/label on its own line above the text, circle arrow right; min-height auto.
- **Fee panel**: at ≥ 782px full container width (1040 or 100% − 64px), label left, dotted leader flex:1, price `white-space:nowrap; text-align:right`, never clipped; < 600px rows stack (label line, price line right-aligned, leader hidden). Any `<table>` (privacy/terms none planned) stacks into label/value blocks on mobile.
- Mini window heads: mobile 16px inset, 16:10, panel in flow with −24px overlap.

---

## 11. Forms (form contract v1 — `steps/form-contract-v1` exists)
- Copy `pipeline/assets/forms/shippress-forms.php` → `inc/`, CSS and editor JS → `assets/` unchanged; `require_once` in functions.php. No fake forms, no mail/subscribe backend, no import-time plugin detection; slots are their own blocks.
- **Contact** (`contact`): `shippress_form_slot( kind: contact )` under H2 "Write to the studio", after the contact rows, column 760px. **Enrol** (`enrol`, booking page): same slot under H2 "Take a place", after the fee panel and process rows. CF7 first, then WPForms. **Fallback** (buffered literal markup, unchanged): vermilion button `<a href="mailto:hello@tokiworkshops.example?subject=…">` "Email the studio" (Contact) / "Take a place by email" (Enrol), subjects "Question — Toki Workshops" / "Place request — Toki Workshops", plus office-hours line. Never link back to /contact/.
- **Newsletter** (`newsletter`, standalone waitlist page, not an alias of News): slot under the two paragraphs, column 760px; also in the **footer** on every page (dark ground). MailPoet (explicit ID via `shippress_form_id`) then MC4WP; CF7/WPForms only by an explicit dedicated ID. No plugin: required `type=email` + submit, native mailto POST, visible notice "Opens your email app. Send the request to join the waitlist; you are not subscribed yet."
- **Fields**: contact = name, email, organisation (optional), "I'm asking about" select (Spring / Early summer / Autumn cohort / in-house day / something else), message, consent checkbox. Enrol = name, email, cohort select (3), place type select (full series / single day / team of three / reduced place), number of places (1–3), dietary needs (optional), message, consent. Newsletter = email (+ consent if the plugin provides it).
- **Styling** (scoped to CF7, WPForms, MailPoet, MC4WP, Jetpack, `.wp-block-form`, `.sp-newsletter-fallback`; no global selectors): label Source Serif 4 0.8125rem 600; input/select height 50px, textarea 160px, surface `#FFFDF8`, 1px `#2D3133` border, radius 0, placeholder `#6B6560`; checkbox/radio `accent-color:#E0312A`; submit = vermilion button (white 1rem 600, 14/28px, radius 0); **focus** 2px outline `#2D3133` offset 3px on light; **error** text `#A3201A` + 1px `#A3201A` border + message under the field prefixed "Error:" (not colour alone, since the accent is also red); **success** ink text on `#F6EFE3` with 4px `#2E7D4F` left edge.
- **Tokens light**: `--sp-form-accent: var(--wp--preset--color--vermilion)`, `--sp-form-on-accent:#FFFFFF`, `--sp-form-radius:0`, `--sp-form-focus: var(--wp--preset--color--ink)`, `--sp-form-surface: var(--wp--preset--color--paper)`, `--sp-form-text: var(--wp--preset--color--ink)`. **Dark** (footer `#14110F`): surface `#FFFDF8`, text ink inside fields, labels/notice cream `#F6EFE3`, accent vermilion, on-accent white, focus `#E8A33D` (ochre) 2px, error `#FF9C8F`, success edge `#7BC79A`.
- **i18n semantic keys** in `inc/i18n/en.php` (then `L10N_SEMANTIC=1`; localised in zh-TW, ja, fr, de): `forms_email` "Your email address", `forms_subscribe` "Join the waitlist", `forms_mail_notice` (above), `forms_mail_subject` "Waitlist request — Toki Workshops", `contact_email`, `booking_email`, `contact_subject`, `booking_subject`, newsletter intro and privacy line ("One letter a month, cohort openings first. Unsubscribe any time; we never share your address.").
- **No `sp-reveal` on forms; never in the home first screen** (home's only slot is in the footer). `form-runtime-check.php` (five languages, no plugins) and `repo-gates.sh forms` must pass; check real CF7 at 390 / desktop on white and the night footer without submitting.

---

## 12. Similarity to the reference (target 80%)
| Dimension | recruit.co.jp (token) | Toki Workshops |
|---|---|---|
| Ground / tint | `#FFFFFF` / `#F3F5FA` 85/15 (a) | `#FFFFFF` / `#F6EFE3` ~45/18 + night 25% |
| Ink | `#2D3133` (a) | `#2D3133` |
| Accent | `#0066C0` <3% (a) | `#E0312A` ~10% (plan vivid; reason §7) |
| Rules | 1px `#E0E3EA`, underline 3px `#DDD` (d) | identical |
| Radius / shadow | 0 / none, circles 30px (d) | identical |
| Hero photo | 1440×610 2.36:1 under header (c) | 1376×584 2.36:1 framed 32px on night |
| Caption slab | 493×104, white 80% alpha, flush-left, circle arrow (e) | 600×260 solid vermilion, flush-left, −40px overlap, circle arrow |
| Pager | 3 × ~165×3px + 24px pause disc (f) | 3 × 200×3px + 24px pause disc + CTA |
| Container | 1040px, x200–1240 (c) | 1040px, x200–1240 |
| Section spacing | 176px (c) | 176px light / 128px night |
| Cards | 346px cells, 40px padding, 3:2 inset photo, 3-line title 18/30 500 (b,c,e) | 346px cells, 40px padding, 3:2, Fraunces 20/32 500 three lines |
| Info rows | 81px, 1px rules, circle arrows (c) | 81px, same |
| Figure panel | dotted leaders, big accent numerals + small units (ref s3600) | identical structure for fees |
| Section words | Latin ~36px bold accent (b) | Fraunces 36px 700 vermilion |
| Nav | 15/22 (b), header 117px | 15/22, header 88px overlay |
| Body | Noto Sans JP 400 (b) | Source Serif 4 1.0625/1.75 (plan serif) |
| Motion | chars 0.6s cubic-bezier(0.165,0.84,0.44,1); fade slider 6s/1s; circle fill 1s ease; link .5s cubic-bezier(0.075,0.82,0.165,1) (g) | identical values; + parallax 10%/7% |
| Imagery | high-key documentary people photos (e) | high-key documentary workshop photos |

---

## 13. Home acceptance checklist
- [ ] 1440×900: night frame visible left/right/top; window x32–1408 y88–672 (2.36:1, radius 0); opaque vermilion panel x32–632 y452–712 overlapping the window bottom by 40px with H1 "Hold the room." 4.5rem white + circle arrow; booking bar y736–808 with three 3px segments, cohort dates, 24px pause disc, price line, "Take a place".
- [ ] All six KV items visible; four vermilion lines converge on the pin dot over P01; slides cross-fade under `?sp-motion`; static/reduced = P01, bar 1 full, lines drawn; pause button works and has aria-pressed.
- [ ] No text on the photo except inside the panel; no full-bleed overlay hero; saturated share ≤ 55% (target 18–28%).
- [ ] 390px: in-flow panel and stacked booking bar, no vertical/absolute labels, no overlap, no horizontal scroll.
- [ ] Block order 1–12 as §4; 14 home photo positions, no repeats; ≥ 250 English words, ≥ 3 narrative paragraphs.
- [ ] T2 cells (blocks 3, 6): 1px vertical rules, inset 3:2 photos, 3-line titles, circle arrows, 3px closing underline.
- [ ] T3 vermilion Latin words on every section, char reveal 0.6s with 40ms steps; T4 81px rows (series, dates on night, people); dotted-leader fee panel.
- [ ] Fees: 6 rows identical to §0, full width at ≥ 782, price nowrap right, stacked on mobile; no reveal.
- [ ] `sp-parallax` on blocks 4 and 12 passes check-parallax (desktop + mobile, 0 under reduced motion); hero has no reveal; ≥ 3 reveals below the fold; no residual hidden elements.
- [ ] Footer newsletter slot shows email + submit without plugins and the mailto notice; no reveal on forms.
- [ ] Fonts Fraunces / Source Serif 4 (+ Noto Serif TC/JP subsets) via theme.json fontFace; max 4.5rem; editor equals front end.
- [ ] One top menu (6 anchors + CTA); all CTAs read "Take a place".
- [ ] auto-gates (en, `1 1`) pass; pattern_source.py passes.
