# Koeage Academy: design spec (stage 1 spec, binding for implementation)

Slug `koeage-academy`, a public-speaking academy for technical founders, type **business** (WooCommerce compatible, not required; the site must work with WooCommerce off). This is an **in-person cohort academy** (studio sessions, no online course delivery), so no Tutor LMS. Row b47-5: archetype split-screen, hero **diagonal-split**, first screen **top-bottom-halves**, nav **top-bar**, page structure **process-timeline**, palette seiji (celadon) (quiet), font direction **sans**, five languages (en, zh-TW, ja, fr, de).

- Main reference: **Toastmasters International** https://www.toastmasters.org/ (public-speaking education; diagonal-clipped lectern photo hero, dark info bar docked under it, centred section heads, membership price card).
- Secondary: **Progate** https://progate.com/ (course landing; pale ground, one mint field carrying a framed product mock, peeking slide cards).
- Measurements: `brand/reference-tokens.md`, quoted below as **RT(a)…RT(g)**. Screens: `brand/ref/tm-first.png`, `scroll-tm-900.png`, `scroll-tm-1800.png`, `scroll-tm-2700.png`, `pg-first.png`, `scroll-pg-900.png`, `scroll-pg-1800.png`, `scroll-pg-2700.png`.
- **Imagery: photo** (stage-a IMAGERY = photo: Toastmasters leads with a documentary photograph of a speaker at a lectern; its small icon illustrations are secondary and are replaced by our own line icons, not counted as imagery).

We borrow structure, techniques, colour relationships, measurements and the key-visual concept. We never copy the references' photographs, illustrations, mascot, copy, icons, logo or a whole page layout.

Prefix for classes and patterns: `ka-`.

---

## 0. Fixed brand facts (identical on every page, in every language)

- **Koeage Academy** ("koeage" = raising your voice), a speaking studio for technical founders. Founded **2019** by Ruth Okonkwo-Hale. Studio: **2F, 9 Foundry Yard, Larkhill** (fictional, international-neutral; local address order per language in brand.md). Phone **+00 20 7184 3306** (fictional format). Email `hello@koeage.example` (the one recipient for every mailto and form fallback).
- **Studio hours**: **Tue–Fri 10:00–21:30**, **Sat 09:00–14:00**, closed Sun–Mon and public holidays.
- **Cohort sessions** (2 hours, weekly): **Tuesday evening cohort 19:00–21:00** or **Saturday morning cohort 09:30–11:30**. **Open rehearsal** (alumni and current members, free): **Thursday 18:00–20:00**.
- **The cohort**: **8 founders** per cohort, **12 weeks**, one 2-hour session a week, ending with **Demo Night** in week 12 (an invited audience of **40** in the studio). Cohorts start **four times a year** (February, May, September, November). Next starts: **Tuesday 2 March 2027** and **Saturday 6 March 2027** (copy line: "Next cohorts start 2 and 6 March").
- **The twelve-week arc (3 phases, the rail)**:
  - Weeks 1–4 **Find the story** (who is listening, the one sentence, a three-minute outline).
  - Weeks 5–8 **Build the deck** (slides that carry one idea each, the live demo, what to cut).
  - Weeks 9–12 **Stand and deliver** (voice, stance, questions from the floor, Demo Night).
  - Week labels W1…W12; each week has a one-line title in brand.md (W1 "Who is in the room", W2 "One sentence", W3 "The three-minute outline", W4 "First run-through", W5 "One idea per slide", W6 "The live demo", W7 "What to cut", W8 "Second run-through", W9 "Voice and pace", W10 "Questions from the floor", W11 "Dress rehearsal", W12 "Demo Night").
- **The weekly method (4 steps, every session)**: **01 Draft** (20 min: rewrite this week's outline on cards) → **02 Rehearse** (6 min each on the studio floor in front of the cohort) → **03 Record** (every run-through on a fixed camera) → **04 Review** (peer notes on the night, coach notes within 48 hours).
- **Figures used by `sp-count`**: **12** weeks · **8** founders per cohort · **2** hours a week · **40** seats at Demo Night.
- **Named people (7, all fictional; no real credentials, no awards)**:
  1. **Ruth Okonkwo-Hale** — founder and lead coach; spent ten years as an engineering lead before teaching. *Hero K1 is not her (K1 is a founder); she is C1.*
  2. **Daniel Marchetti** — coach, story structure (Weeks 1–4).
  3. **Priya Raman** — coach, slides and live demos (Weeks 5–8).
  4. **Signe Aalto** — coach, voice and presence (Weeks 9–12).
  5. **Tomás Ferreira** — recording and review lead (runs the camera, edits review clips).
  6. **Yusuf Demir** — studio manager and cohort coordinator.
  7. **Clara Weiss** — admissions; runs every discovery call.
- **Fees (6 items, EUR in every language, no conversion)**:
  | Item | Time | Price |
  |---|---|---|
  | Discovery call with admissions | 20 min | Free |
  | Twelve-week cohort | 12 × 2 h + Demo Night | €1,480 |
  | Team seat (two or more founders from one company, per person) | 12 × 2 h + Demo Night | €1,280 |
  | One-to-one coaching | 60 min | €160 |
  | Pitch sprint (three one-to-ones before a raise or keynote) | 3 × 60 min | €420 |
  | Studio hire with camera and lectern | 2 h | €90 |
  Note line (everywhere fees appear): "Prices include VAT. Pay in two parts. Full refund up to 14 days before week 1. Alumni open rehearsal on Thursdays is free."
  Home price card shows only the cohort: **€1,480** "per founder, twelve weeks" + small "*team seat €1,280 per person".
- **Graduates' stories (4; first names, "in her/his case" framing, no guaranteed-result wording, no real events, companies or media)**:
  1. **Mei — database tooling founder.** Had never spoken to more than her own team; at Demo Night gave a ten-minute talk on why her query planner exists, then gave it again at a local developer meetup. (Home featured.)
  2. **Jonas — robotics hardware CTO.** Learned to run a live demo that survives a failure; uses the "what to cut" week for every investor update.
  3. **Adaeze — climate data founder.** Practised questions from the floor for three weeks; now chairs her company's quarterly customer panel.
  4. **Luis — developer tools founder.** Turned his week-6 demo into a recorded two-minute launch video, shot in the studio.
- **Discovery → join (the single way to join, 4 parts, written as prose rows, never a step grid)**: **Discovery call** (20 min, free, with Clara) → **Pick a cohort** (Tuesday evening or Saturday morning) → **Pay in two parts** (half to hold the seat, half by week 6) → **Week 1** (bring one talk you have to give this year).

---

## 1. Signature techniques (three, all obvious at a glance; not to be diluted)

### T1. Steep diagonal-clipped lectern photo beside a pale solid copy column (Toastmasters hero, RT(c)(e))
- **Reference (tm-first.png):** under a 151 px navy header, a 400 px hero. Left: a pale solid column (#F3F3F3 → white), copy at x 155, 550 px wide: H1 45 px Source Sans 700, an 18 px lead whose first sentence is bold, one maroon rectangle CTA (200 × 42, radius 3). Right: from x 720 (50%) a documentary photo of a speaker at a clear lectern with audience shoulders in the foreground, clipped by `polygon(28% 0, 100% 0, 100% 100%, 0 100%)` — the cut leans so the photo is narrow at the top and widest at the bottom; the pale column shows through the triangle.
- **Ours (home hero, §3):** identical geometry: photo container `left: 50%`, `width: 50%`, clip `polygon(28% 0, 100% 0, 100% 100%, 0 100%)`, radius 0, photo K1 (founder at a small lectern with a clicker, peers' shoulders in the foreground). Copy on a solid `#E6EFEB` panel at x 155, max-width 600 px. Plus our addition: a **slide-counter tab** docked on the diagonal's midpoint (see KV #5).
- **Inner pages:** every inner page head is the same split at a lower height: 360 px (desktop), pale `#E6EFEB` panel left with eyebrow + H1 (`clamp(2.5rem, 4vw, 3.5rem)`) + one-line lead, photo right 50% with the same 28% clip, the page's own photo (§4). Counter tab on inner heads shows the page's week range (e.g. Program "W1–W12", Method "Every week", Fees "From 2 March").
- **Not to be diluted:** the cut must be steep and visible (28% of the photo width at the top, i.e. ≈ 200 px horizontal run at 1440 — not a 5% sliver); radius 0; the photo touches the top of the hero and the bottom of the hero (no inset, no frame, no shadow); copy is on a **solid** panel, never over the photo; no gradient fade on the cut edge.

### T2. Dark rail docked directly under the hero (Toastmasters info bar, RT(f)), rebuilt as the twelve-week tick rail
- **Reference:** a full-width `#333333` bar, 72 px tall, docked flush under the hero: one bold white line of text at left (x 150), two **white 1 px outline rectangle buttons** (200 × 42, radius 0) at right.
- **Ours (`ka-arc-rail`, its own section directly after the hero; not part of the hero group):** full-width band `#2E3532`, **120 px** tall at ≥ 1024 (72 px reference + one tick row). Inside the 1140 container:
  - Left (x 155, 260 px): bold white line "The twelve-week arc" (Plus Jakarta Sans 700 1.125rem) and under it a thin chevron link "See the weeks ↓" (0.875rem, `#CFE0D9`) anchoring to `#program` on the Program page.
  - Middle (560 px): **12 ticks** — 1 px × 14 px white vertical marks at equal spacing, labels W1…W12 under each (Plus Jakarta Sans 600 0.6875rem, letter-spacing 0.08em, `#CFE0D9`); behind the ticks three phase spans as 4 px bars: W1–4 `#5E8A7A`, W5–8 `#8FB3A5`, W9–12 `#E6EFEB`; phase names above the bars (0.75rem, white): "Find the story · Build the deck · Stand and deliver". The current phase (home: W1–4, next cohort start) gets a white 1 px outline box around its span.
  - Right: **two outline rectangle buttons** exactly as RT(f): 1 px white border, radius 0, 180 × 42, white label 0.9375rem 600: "Studio hours" (→ `#hours` on home) and "Cohorts & fees" (→ Fees page).
- **Inner pages:** a compact rail (64 px, ticks + labels only, no buttons) docked under every inner page head on About, Program, Method, Fees, Talks, Apply, Studio (7 pages); the highlighted span changes per page (About: none, all ticks equal; Program: all three phases labelled; Method: a dot on every tick "every week"; Fees: W1 marked "2 March"; Talks: W12 marked "Demo Night"; Apply: W1 "your first week"; Studio: every tick dotted, label "open rehearsal every Thursday").
- **Not to be diluted:** the rail is dark, flush (0 gap) under the hero photo bottom edge, full bleed; outline buttons radius 0 with 1 px white border (not pills, not filled); ticks evenly spaced, all 12 present at ≥ 782 px.

### T3. Mint field carrying a framed product mock with peeking slides (Progate, pg-first.png + scroll-pg-900.png)
- **Reference:** a full-width mint `#88E0C8` field (24% of the first screen) under a pale header block; inside, a framed white "browser" mock 687 px wide with a grey title bar, overlapping a dark code panel; further down, a row of lesson slides (pale `#C8E5EB` cards ≈ 590 px wide, radius 6) with the neighbours peeking left and right inside a 1000 px pale frame.
- **Ours (`ka-method`, home block 4; also Method and Program pages):** full-width field `#C9E2D8` (softened mint, see §5), padding 96 / 96. Centred H2 above the frame (on the field). The frame: white "deck" card **1000 px** wide, radius 6 px, `box-shadow: 0 1px 0 rgba(31,58,52,.08)`, a 40 px title bar `#EEF2F0` with three 10 px circles (`#9C4A3A`, `#C9A24A`, `#5E8A7A`, gap 8 px, at x 20) and a centred small label "Weekly session — 2 hours" (0.8125rem `#5B6662`). Inside the frame: a **horizontal scroll-snap row of 4 slides** (`scroll-snap-type: x mandatory`, `overflow-x: auto`, scrollbar hidden), each slide **760 px** wide, gap 24 px, so the next slide **peeks ≈ 190 px** at the right (as Progate). Each slide: photo left 55% (3:2, radius 4) + text right 45% (step number Inter Tight 700 3rem `#5E8A7A` "01", step title 1.375rem 700, 2 sentences 1rem / 2.0 per Progate body). A **numbered pager** under the frame: 4 rectangle tabs 48 × 32 "01 02 03 04" (anchor links to each slide id; current `#1F3A34` fill white text, others `#FFFFFF` with 1 px `#1F3A34` border), no JS, no autoplay, no carousel library.
- Under the frame on the field: the figures line with `sp-count` (§7).
- **Inner pages:** Method page (full T3, same 4 slides), Program page (T3 frame holding the three phases as 3 slides, photos M2, P1, G1 per §4); Fees page uses the framed white card (title bar + 3 dots) for the price card.
- **Not to be diluted:** the field is a single flat mint colour, full bleed, ≥ 640 px tall at 1440; the white frame with title bar + three dots must read as a "deck window"; the next slide visibly peeks inside the frame at ≥ 782 px; slides keep the 01–04 big numbers.

### Supporting (from the reference, required, not counted as signatures)
- **Chevron dividers** (RT(f)): a 40 × 22 thin chevron (2 px stroke `#1F3A34`, open V) centred between home blocks 3→4, 6→7 and above the close; decorative only (`aria-hidden`), SVG inline.
- **Centred section heads** (tm 900/1800): H2 centred, 2.375rem (38 px) 700, colour `#3F4744`, 64 px above content.
- **Rectangle buttons** (RT(d)): primary maroon `#772432`, white label Plus Jakarta Sans 600 0.9375rem, 200 × 42 min, radius **3 px**, no shadow; hover background `#5E1B27` 0.2s ease. Secondary: white with 1 px `#772432` border and `#772432` label (tm-900 "In-person/hybrid clubs"). On dark: 1 px white outline, radius 0 (T2).
- **Header** (RT(c)): deep band `#1F3A34` (Toastmasters navy, swapped per §5), single row, **88 px** at ≥ 1024: wordmark "Koeage Academy" Inter Tight 700 1.5rem white at x 155; nav right, Plus Jakarta Sans 500 1.0625rem white, items separated by **1 px vertical rules** `rgba(255,255,255,.5)` 18 px tall (RT(f)); last a white-filled rectangle button "Join a cohort" (`#1F3A34` label, radius 3, 160 × 40, RT header "FIND A CLUB"). One menu only (no utility row). Static, not sticky (no scroll listener; the reference compaction is not reproduced). < 1024: 64 px, wordmark + menu button (white outline square 44 px, label "Menu").
- **Membership price card** (tm-900): rendered in the home "Cohorts" block (§3 #7) and on Fees.

---

## 2. Key visual concept

### (1) Reference first screen: concept, story, signature motion
- **Draws:** a bright, white-brick community room with pendant bulbs; a man in a grey suit stands at a clear acrylic lectern holding a handheld mic, smiling and mid-sentence; in the foreground, out of focus, the shoulders and heads of three seated listeners face him, so the viewer sits in the audience. The photo occupies the right half, cut by a steep diagonal; on the pale left column the headline "Express yourself better", a bold-led two-sentence lead and one maroon "Find/visit a club" button. Directly below, a dark bar with a line inviting you to browse speakers and two outline buttons.
- **Story:** speaking well is a skill you practise in a friendly room with peers, a little each time; you can start now, in a club near you.
- **Signature motion:** none on scroll (RT(g)); the header compacts on scroll (≈ 0.3 s), hover on nav. The photo itself carries the "moment" (speaker mid-gesture, audience leaning in).

### (2) Our translation (same composition, same motion idea, same image type)
A bright studio with pale teal walls and a big window: a technical founder in a T-shirt and open overshirt stands at a small light-oak lectern, a slide clicker in one hand, the other hand open mid-gesture, mid-sentence; in the soft-focus foreground the shoulders of three cohort peers at a studio table, laptops closed, one holding a pen over index cards. The viewer sits in the cohort. Same right-half diagonal cut, same pale solid copy column on the left with a short two-line headline, a bold-led lead and one maroon rectangle button. Directly below, the dark rail turns the reference's info bar into the twelve weeks the founder is in the middle of; a small dark tab on the diagonal says which run-through this is ("Run-through 03 / 12"). Story: **"Ship the talk like you ship the product — in small weekly iterations, with eight peers, for twelve weeks."** Motion: the photo is still, as in the reference, but drifts slowly against the panel on scroll (parallax), the only scroll-linked movement in the first screen.

### (3) KV checklist (all implemented on the home first screen at 1440 × 900 and visible)
| # | Reference element | Our counterpart | Position | Motion | Image (which photo) |
|---|---|---|---|---|---|
| 1 | Diagonal-clipped documentary photo of a speaker at a lectern, right half | Founder at a small oak lectern with a clicker, mid-gesture, high-key studio | x 720–1440, y 88–528 (hero height 440), clip `polygon(28% 0,100% 0,100% 100%,0 100%)` | `sp-parallax`, `--sp-par: 8%` (mobile 6%) on the photo layer | **K1** |
| 2 | Pale solid left copy column with H1, bold-led lead, maroon CTA | Solid `#E6EFEB` panel: eyebrow, H1 "Speak like / you ship.", lead (first sentence bold), maroon "Join the March cohort" + text link "How a week works →" | x 0–(diagonal), copy x 155, max-width 600; H1 top y 190 | none (hero has no reveal) | — |
| 3 | Audience shoulders in the soft-focus foreground | Three cohort peers' shoulders and the table edge with index cards, soft focus, bottom-left of the photo (so they sit along the diagonal cut) | inside K1, lower-left third | (moves with K1) | **K1** (composition requirement in the prompt) |
| 4 | Dark info bar docked flush under the hero with a bold line and two outline buttons | T2 twelve-week tick rail `#2E3532`, bold line, 12 ticks with 3 phase spans, two white outline rectangle buttons | full width, y 528–648 | none in the first screen (static; ticks are not revealed because they sit in the first screen) | — |
| 5 | Arrow-down chevron leading on (tm-900) | Chevron link "See the weeks ↓" at the rail's left under the bold line; plus the **slide-counter tab** "Run-through 03 / 12" (`#1F3A34`, white 0.8125rem 600, 168 × 36, radius 0) docked on the diagonal edge's midpoint | chevron: rail x 155, y 600; tab: centred on the diagonal at hero mid-height (x ≈ 821, y ≈ 308) | chevron hover translateY 3 px 0.2s; tab static | — |
| 6 | Maroon rectangular CTA r3 + white header button | `#772432` rectangle 220 × 44 r3 "Join the March cohort" under the lead; white header button "Join a cohort" | CTA x 155, y ≈ 430; header button right end of nav | hover darken `#5E1B27` 0.2s ease | — |

K1 is in the image list (§6) and marked **home**. Below the rail (y 648–900) the bottom half of the first screen shows the start of block 3 (chevron + centred H2), see §3.

---

## 3. Home page

### First screen composition (1440 × 900)
**hero_composition: diagonal-split · hero_text: on-solid-panel · hero_footer: none · hero_fingerprint: diagonal-split/on-solid-panel/none**

- **diagonal-split:** the hero is one group, height **440 px** at ≥ 1024 (`min-height: 440px`; RT(c) 400 px + 10% for the larger H1), full bleed. Background of the whole group is the solid panel colour `#E6EFEB`. The photo figure is absolutely positioned inside the group on the right: `left: 50%; width: 50%; top: 0; bottom: 0`, `clip-path: polygon(28% 0, 100% 0, 100% 100%, 0 100%)` on the **figure** (outer wrapper), K1 `object-fit: cover; object-position: 60% 40%`. The diagonal therefore runs from x 922 at the top to x 720 at the bottom at 1440 (and scales with the viewport). > 1440: the group stays full bleed, copy column stays inside the 1140 container. 1024–1439: same proportions.
- **on-solid-panel:** all hero text sits on the flat `#E6EFEB` panel to the left of the cut, never on the photo: eyebrow "Twelve-week speaking cohorts for technical founders" (Plus Jakarta Sans 600 0.8125rem, 0.1em, uppercase in Latin only, `#5E8A7A`); H1 "Speak like / you ship." Inter Tight 700, `clamp(2.75rem, 5vw, 4.5rem)` / 1.05, `#1B2523`, two lines; lead Plus Jakarta Sans 1.125rem / 1.4 (RT(b) 18/25.2), max-width 540 px, `#1B2523`: "**Twelve weeks, eight founders, one studio.** Each week you draft, rehearse, record and review one talk you actually have to give, until you give it to a room of forty." Then the maroon CTA + text link (KV #6). Copy block vertically centred in the 440 px. The text column is constrained to `max-width: min(600px, 42vw)` so it never reaches the diagonal (at 1024 the diagonal's lowest x is 512; copy ends at ≤ 430 + 155).
- **none (hero_footer):** the hero group contains nothing at its bottom edge: no stats bar, no logo strip, no scroll cue, no overlay band. The T2 rail is a **separate section** (`ka-arc-rail`, its own Group after the hero, its own pattern) that only touches the hero's bottom edge, exactly as the reference's info bar is a separate block.
- **Header:** y 0–88 deep `#1F3A34` (§1 supporting).
- **Bottom half (y 528–900):** the T2 rail (y 528–648), then the top of block 3 on `#F6F8F7`: chevron 40 × 22 centred at y 680, centred H2 "What twelve weeks change" at y ≈ 740, and the start of the three columns.
- **Forbidden in the first screen:** table, form, search box, giant centred text, any reveal, full-bleed photo with text over it, vertical text.
- **Tablet 782–1023:** same split, hero 420 px, H1 clamp min 2.75rem, counter tab hidden, rail ticks keep labels W1, W4, W8, W12 only (all 12 marks drawn), buttons under the tick row (rail grows to 180 px).
- **Mobile 390 (no absolute text):** header 64 px. Photo first, in normal flow, full width, aspect 4:3, clip **`polygon(0 0, 100% 0, 100% 86%, 0 100%)`** (the diagonal moves to the bottom edge so the cut survives), `sp-parallax --sp-par: 6%`. Then the solid `#E6EFEB` panel in flow, padding 28 / 20: eyebrow, H1 2.5rem / 1.08 (two lines), lead 1.0625rem / 1.5, CTA full width (−40 px), text link. Counter tab: rendered **in flow** as the first line of the panel (above the eyebrow, `position: static`, inline-block) — never on the photo. Then the rail stacked: bold line, 12 ticks in a 350 px row with labels W1, W4, W8, W12 only, three phase names as a 3-line list, two outline buttons full width stacked. No vertical text, no absolutely positioned label over text in the first 844 px.

### Block order (process-timeline: hero → arc → change → method → hours → coaches → cohort & fee → talks → room → journal → close)
| # | Pattern | Purpose | Layout and photos | Copy |
|---|---|---|---|---|
| 1 | `ka-hero` | KV, promise | §2 / first screen. **K1** | H1 + 30-word lead |
| 2 | `ka-arc-rail` | T2: the twelve weeks at a glance | §1 T2; dark band flush under the hero | phase names + 2 buttons |
| 3 | `ka-change` | narrative: why founders come (reference "Joining … can help you" + 2-up photo cards, tm-first / tm-1800) | `#F6F8F7`, padding 64 / 112. Chevron; centred H2 "What twelve weeks change" (2.375rem); one centred narrative paragraph max-width 760 px (1.0625rem / 1.7). **Three columns** (container 1140, 3 × 340, gap 60): each a 64 px teal line icon (own SVG: an outline document with a single line → "One sentence"; a stick figure at a lectern → "Standing up"; a camera on a tripod → "Seeing yourself") + H3 1.25rem 700 + 2 sentences. Then **2-up photo cards** exactly RT(c): 2 × 525 px, gap 30 px, 525 × 300 (≈ 1.75:1 as tm-1800), radius 3, captions centred below (1.0625rem): **P1** peer feedback at the studio table ("Peers give notes the same night"), **P2** a founder watching herself on the fixed camera's monitor with Tomás ("Every run-through is recorded"). `sp-stagger` on the column row and on the card row, each child `sp-reveal sp-reveal--up`. | 1 paragraph 70 words + 3 × 30 + 2 captions |
| 4 | `ka-method` | T3: the weekly session (Draft / Rehearse / Record / Review) | §1 T3 mint field, frame, 4 peeking slides: **M1** Draft, **M2** Rehearse, **M3** Record, **M4** Review; pager 01–04; then the figures line on the field: **12** weeks · **8** founders · **2** hours a week · **40** seats at Demo Night (Inter Tight 700 3.5rem `#1F3A34` numbers, 0.875rem labels), `sp-count`. Section H2 "One talk, four steps, every week". | 4 × 35 words |
| 5 | `ka-hours` (`id="hours"`) | studio hours and the room (row signature: "studio hours") | `#FFFFFF`, padding 112 / 112. Left 6/12: **S1** the empty studio (8 chairs in an arc, small lectern, big window) 4:3, radius 3, with a second, smaller T1 cut on its left edge (`polygon(14% 0,100% 0,100% 100%,0 100%)`, smaller than the hero's 28% so the hero stays dominant). Right 5/12: eyebrow "STUDIO HOURS", H2 "The studio is open most evenings.", one paragraph, then a definition list (not a table): Tue–Fri 10:00–21:30 · Sat 09:00–14:00 · Sun–Mon closed · Tuesday cohort 19:00–21:00 · Saturday cohort 09:30–11:30 · Open rehearsal Thursday 18:00–20:00 (free for alumni); rows separated by 1 px `#D5DFDB`; address line; secondary rectangle button "Visit the studio". | 1 paragraph 60 words + 6 rows |
| 6 | `ka-coaches` | who teaches | `#F6F8F7`, padding 112 / 112. Left 5/12: eyebrow "COACHES", H2 "Seven people, one studio.", 1 paragraph, a **text list** of the 7 people from §0 in two columns (name Inter Tight 700 1.0625rem + role 0.9375rem `#5B6662`), each preceded by a 12 px × 2 px teal tick (echo of the rail). Right 7/12: **C1** Ruth demonstrating stance to a founder, 3:2, radius 3, bleeding to the right viewport edge (`margin-right: calc(50% - 50vw)`). Text link "Meet the coaches →". No portrait grid. | 1 paragraph 55 words + 7 names |
| 7 | `ka-cohort` | cohort & fee (reference "Find a club…" + membership card, tm-900) | Pale gradient-free `#EEF1F0` band, padding 112 / 112, chevron at top and bottom. Left 6/12: H2 "Pick the evening or the morning." (2.375rem, with *the morning* in italic 700 as tm "*your*"), two bullet lines (1.0625rem / 1.55): "Tuesday evenings, 19:00–21:00, for founders who code by day." · "Saturday mornings, 09:30–11:30, for founders who travel in the week." Two rectangle buttons: secondary "Tuesday cohort", primary "Saturday cohort" (both → Apply with a query `?cohort=`). Right 4/12 (x 905–1275): **price card** as tm-900: 370 px wide, radius 10 px, deep `#1F3A34` header band 58 px "Twelve-week cohort" (white 700 1.125rem centred), white body 200 px: "€1,480" Inter Tight 700 2.25rem `#1B2523` + "per founder, twelve weeks" + small 0.8125rem "*team seat €1,280 per person · pay in two parts", deep footer band 82 px "Talk to Clara on a free 20-minute call first." (white 700 1.125rem centred). Card frame 3 px `#1F3A34` (the header/footer colour wraps the white body as in tm). Text link under the card "All fees →". No photo (as reference). | 2 lines + card |
| 8 | `ka-talks` | proof: graduates' talks | `#FFFFFF`, padding 112 / 112, centred H2 "What they went on to say". Row 1: **G1** Mei at Demo Night 16:9, width 7/12, left; right 5/12: eyebrow "IN HER CASE", H3 "Mei — database tooling founder", 2 paragraphs. Row 2: two smaller 2-up cards (525 px each, gap 30, aspect 1.75:1 as block 3, captions centred): **G2** Jonas running a live robot-arm demo, **G3** Adaeze answering a question from the floor; each caption = name + one sentence + link. `sp-stagger` + `sp-reveal--up` on the row-2 cards. | 2 paragraphs 90 words + 2 × 25 |
| 9 | `ka-room` | full-bleed photo band (parallax 2) | Full-bleed Group `sp-parallax` `--sp-par: 10%` (mobile 7%), height 520 px (mobile 300 px), **R1** (morning light in the studio, lectern and empty chairs facing a blank pale screen) as the direct `img` layer, `object-fit: cover`. No text on the photo; a caption line under the band, left-aligned in the container (0.875rem `#5B6662`): "The studio at 9:00 on a Saturday, before the morning cohort." | caption |
| 10 | `ka-journal` | journal + newsletter | `#F6F8F7`, padding 96 / 96. Left 7/12: H2 "From the studio journal", Query Loop 3 latest posts as text rows (date 0.8125rem `#5B6662`, title Inter Tight 700 1.125rem `#1F3A34` underline on hover, 1-line excerpt), 1 px `#D5DFDB` rules, no thumbnails. Right 4/12: a white panel (radius 6, padding 32, 1 px `#D5DFDB`): H3 "Rehearsal Notes", one sentence "One letter a month: an exercise you can do before your next talk.", then **`shippress_form_slot` kind newsletter** (§8). No reveal on the panel. | Query Loop + 25 words |
| 11 | `ka-close` | close: a single way to join (row signature) | Reference "Experience your personal transformation" grey band (tm-1800): `#EEF1F0`, padding 96 / 112, chevron on top, centred H2 "Bring one talk you have to give this year." (2.375rem), one centred paragraph (the 4 join parts from §0 in one sentence each, bold the part names), one centred maroon button 220 × 44 "Book a discovery call". | 70 words |
| — | footer | access | deep `#1F3A34`, padding 72 / 32: wordmark, address, studio hours, phone, email, nav columns (Program · Method · Fees · Coaches · Talks · Studio · FAQ · Journal · Contact), **newsletter slot** (dark variant, §8) at the right; bottom line © 2027 Koeage Academy. |  |

Home photo positions: K1, P1, P2, M1, M2, M3, M4, S1, C1, G1, G2, G3, R1 = **13** (≥ 8), none repeated.
English home ≥ 250 words with narrative paragraphs in #3, #5, #6, #8, #11. CJK home ≥ 500 characters.

### Comparison with the most recent themes (block order, from stage-a)
| # | Sousa Studio | Tsutaeru Bureau | Hamon Studio | Moji Foundry | **Koeage Academy** |
|---|---|---|---|---|---|
| 1 | hero | hero | hero | hero | **diagonal-split hero on solid panel** |
| 2 | wall | service | intro | catalogue | **dark twelve-week tick rail (docked)** |
| 3 | results | ninety | sheet | releases | **3 icon columns + 2-up captioned cards** |
| 4 | process | proof | plans | custom | **mint field with framed deck + peeking slides** |
| 5 | studio | floor | room | licences | **studio hours: cut photo + hours list** |
| 6 | journal | log | day | in-use | **coaches text list + bleeding photo** |
| 7 | close | fees | story | studio | **cohort choice + framed price card** |
| 8 | — | faq | studio | journal | **graduates' talks: feature + 2-up** |
| 9 | — | brief | notes | cta | **full-bleed parallax room band** |
| 10 | — | — | close | — | **journal rows + newsletter panel** |
| 11 | — | — | — | — | **close band** |
Why not alike: none of the four has a hero cut by a diagonal, a dark rail docked under the hero, a mint field with a framed deck window, or a price card with dark header/footer bands; their second blocks are walls, service lists, intros and catalogues, ours is a timeline rail; the order hero → rail → change → method → hours → coaches → cohort → talks matches none of them beyond "hero first" and "close last". Also distinct from Hibiki Speech (torn photos, crayon marks, vertical headings): no torn edges, no marks, no vertical text.

---

## 4. Inner pages (12 pages + post templates; each continues T1 + T2, T3 where noted)

Every inner page: **T1 head** (pale panel + H1 + diagonal 28% photo right, 360 px; counter tab with the page's week range) → **T2 compact rail** (where listed) → body → **close line** (`#EEF1F0` band, centred one-line H2 + maroon "Book a discovery call"). No sidebar. Chevron dividers between major body sections.

| # | Page (slug) | Head photo | Rail | Body points | T3 / extras |
|---|---|---|---|---|---|
| 1 | About (`about`) | R1 | yes (all 12 equal) | Founded 2019 by Ruth after a decade as an engineering lead; why cohorts of 8 and 12 weeks; "a day at the studio" (morning one-to-ones, afternoon studio hire, Tuesday cohort, Thursday open rehearsal) as prose; values: rehearse more than you write, record everything, kind notes that are specific; **K1** 16:9 between sections | 2-up cards P2 / C1 with captions |
| 2 | Program (`program`, `id="program"` on the weeks) | M2 | yes (3 phases labelled) | process-timeline: the three phases as three wide prose blocks, each with its 4 weeks as **horizontal rows** (W number Inter Tight 700 2rem `#5E8A7A` left 120 px, week title + 2 sentences right; 1 px rules), no vertical line, no step grid; Demo Night explained | **T3** frame with 3 slides: P1 (Find the story), M1 (Build the deck), G1 (Stand and deliver) |
| 3 | Method (`method`) | P1 | yes (dot on every tick) | the weekly session minute by minute (19:00 check-in · 19:10 Draft · 19:30 Rehearse · 20:30 Review · 21:00 close) as a definition list; how notes are written; how recordings are kept (private, deleted after 90 days) | **T3** full: M1 M2 M3 M4 slides + `sp-count` figures 12 / 8 / 2 / 40 |
| 4 | Cohorts & fees (`fees`) | S1 | yes (W1 "2 March") | the price card (framed deck window with title bar + 3 dots around the tm-style card); **full fee table** (§0, 6 rows) full width; payment in two parts; refund; team seats; next start dates; **D1** 3:2 beside the "discovery call first" paragraph | T3 frame on the price card |
| 5 | Coaches (`coaches`) | C1 | — | the 7 people: name, focus, the weeks they lead, languages spoken, one sentence; text list in two columns with teal ticks (no portrait grid); **M4** 3:2 (Signe reviewing with a founder) | — |
| 6 | Graduates' talks (`talks`) | M3 | yes (W12 "Demo Night") | 4 stories alternating photo left/right (photo 7/12 with a small 14% T1 cut on its inner edge): Mei **G1**, Jonas **G2**, Adaeze **G3**, Luis **J1**; "in her/his case" framing; `sp-stagger` + `sp-reveal--up` on story rows | — |
| 7 | Studio & hours (`studio`) | F1 | yes (dotted "open rehearsal every Thursday") | hours (dl), the room (8 chairs, lectern, fixed camera, big window), studio hire, getting there (tram line 4, Foundry Yard stop, step-free entrance, lift), **R1** full-bleed `sp-parallax` band (`--sp-par: 8%`) | — |
| 8 | Apply (`apply`; booking/enquiry page) | D1 | yes (W1 "your first week") | the 4 join parts from §0 as prose rows (bold part name left 240 px, text right); what to bring; **form slot kind contact** (§8) with mailto fallback "Email admissions"; Clara's hours for calls (Tue–Fri 10:00–17:00) | — |
| 9 | FAQ (`faq`) | J2 | — | 10 questions in `<details>` (I have never spoken in public · Can my co-founder join · What if I miss a week · Is it online · Which languages · Do I need slides · Is the recording shared · Refunds · Team seats · Can I hire the studio) | — |
| 10 | Contact (`contact`) | F1 | — | address, studio hours, phone, email, getting there; **form slot kind contact** with mailto fallback "Email the studio" (§8) | — |
| 11 | Newsletter (`newsletter`) | J1 | — | standalone subscribe page "Rehearsal Notes": what you get (one exercise a month, first Thursday), 3 recent subjects as a short list, **form slot kind newsletter** in a white panel; privacy line | — |
| 12 | Journal (posts index `journal`, role `posts`, empty content) + `archive.html`, `category`, `tag.html`, `single.html` | index head: G2 | — | list rows as home #10 plus featured image on single (3:2, 14% diagonal cut on its left edge). **4 posts** (category "Practice" / "Studio"; tags "outline", "demo", "voice", "recording"): 1 "The three-minute outline we start every cohort with" → **J2**; 2 "Why we record every run-through" → **M3**; 3 "Explaining your product without the architecture diagram" → **J1**; 4 "What happens on a discovery call" → **D1** | — |
| — | 404 / search | — | — | pale panel + H1 + maroon button home | — |

T1 on all 12 inner heads (≥ 4). T2 rail on About, Program, Method, Fees, Talks, Studio, Apply (7 ≥ 4). T3 on Program, Method, Fees (3).
Standard pages map (theme-meta `pages` + demo `screens`): home → front; about → `about`; news → `journal` (posts page); article → post 1; category → "Practice"; tag → "outline"; newsletter → `newsletter`; contact → `contact`.
Each image at most once per page (checked: head photo never reused in that page's body).

---

## 5. Colour, type

### Colour (reference RT(a) codes; swaps with reasons)
| Role | Hex | Source token | Use | Share of a page |
|---|---|---|---|---|
| Ground | `#F6F8F7` | RT(a) ground `#F8F8F8` (−0.5% L, teal tint) | page ground, change/journal blocks | ≈ 45% |
| White | `#FFFFFF` | RT(a) / tm hero left | hours, talks, deck frame, panels | ≈ 15% |
| Solid panel (hero, inner heads) | `#E6EFEB` | RT(c) pale hero column `#F3F3F3` → tinted seiji (celadon) wash | hero text panel, inner heads | ≈ 10% |
| Band grey | `#EEF1F0` | tm grey bands `#EFEFEF` (teal tint) | cohort band, close band | ≈ 8% |
| **Deep header / card bands / footer** | `#1F3A34` | **swap** of RT(a) header navy `#004063` | header, price-card bands, footer, pager current | ≈ 10% |
| Rail | `#2E3532` | RT(a) info bar `#333333` (≈ −4% L, teal tint) | T2 rail | ≈ 3% |
| Main seiji (celadon) | `#5E8A7A` | design-plan row hex | eyebrows, tick spans, icons, big step numbers, focus ring | ≤ 3% |
| Mint field | `#C9E2D8` | **softened** Progate mint `#88E0C8` | T3 field only | ≈ 8% |
| Text | `#1B2523` | RT(a) text `#1D252C` (same L, hue to teal) | body, H1 | — |
| Heading grey | `#3F4744` | RT(b) H2 `#444` (teal tint) | centred H2 | — |
| Muted text | `#5B6662` | derived | captions, dates, roles | — |
| Rule | `#D5DFDB` | derived | rules, panel borders | — |
| **CTA maroon** | `#772432` | RT(a) CTA `#772432` (as is) | primary buttons, secondary button border/label | ≤ 1.5% |
| CTA hover | `#5E1B27` | maroon −8% L | hover | — |

- **Swap reasons:** (1) Header navy `#004063` → deep seiji (celadon) ink `#1F3A34`: the row requires the seiji (celadon) (teal) family and a quiet palette; navy reads as a membership organisation, and at S 100% it is the single biggest saturated area of the reference first screen. The relationship (deep cool header + pale ground + dark docked bar + one maroon CTA) is kept exactly. (2) Progate mint `#88E0C8` → `#C9E2D8`: the row is "quiet"; at full strength the mint field would be the loudest surface of the site; same hue family, same "one flat colour field" role. Maroon stays the reference code (it pairs well with seiji (celadon) and is ≤ 1.5% of the page).
- **First-screen saturated share** (HSV S > 35%, V > 24%): reference **15.1%**; our cap = min(30%, reference) → **15%** (`check-first-screen.py --max 15`); target **6–11%**. Not saturated by the metric: `#1F3A34` (V 23%), `#2E3532`, `#5E8A7A` (S 32%), panels. Saturated sources: maroon CTA, small parts of K1 (keep clothes and room low-chroma: white, grey, oak, pale teal; one muted rust overshirt at most).
- Not beige-led; no saturated full-bleed field; maroon never a section background.
- Contrast: white on `#1F3A34` 12.4:1; `#CFE0D9` on `#2E3532` 9:1; white on `#772432` 10.4:1; `#1B2523` on `#C9E2D8` 13:1; `#5E8A7A` eyebrow on `#E6EFEB` 3.6:1 → eyebrows 600, ≥ 0.8125rem uppercase Latin, decorative label duplicated by H1 (acceptable); body text never `#5E8A7A`.

### Type (font_direction **sans**)
- Latin headings: **Inter Tight** (600, 700). Latin body/UI: **Plus Jakarta Sans** (400, 500, 600, 700). Both sans (reference: Source Sans 3 headings + Inter body, RT(b)).
- Stacks (theme.json `fontFamilies`):
  - heading: `"Inter Tight", "Noto Sans TC", "Noto Sans JP", system-ui, sans-serif`
  - body: `"Plus Jakarta Sans", system-ui, -apple-system, "Segoe UI", sans-serif` (+ per-language rules below)
  - `:root:lang(zh-TW)` headings: `"Inter Tight", "Noto Sans TC", sans-serif`; body: `"Plus Jakarta Sans", "PingFang TC", "Microsoft JhengHei", sans-serif` (repo contract: zh body stack must not contain the bundled zh family nor a Japanese font).
  - `:root:lang(ja)` headings: `"Inter Tight", "Noto Sans JP", sans-serif`; body: `"Plus Jakarta Sans", "Hiragino Sans", "Yu Gothic", "Noto Sans JP", sans-serif`.
  - style.css has `:lang(` rules → copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once` it.
- CJK: **Noto Sans TC** / **Noto Sans JP** (gothic) only; no Ming (serif) CJK faces anywhere. zh-TW / ja subsets via the Hokuto/Hada workaround (the subset script is known broken).
- All faces loaded through **theme.json `fontFace`** (woff2 in `assets/fonts/`, each listed in theme-meta `fonts[].files` with licence; family names in readme.txt) so the editor iframe and front end match (`check-editor-fonts.mjs` en + zh-TW).
- Sizes (theme.json presets):
  | Preset | Value | Use | Source |
  |---|---|---|---|
  | small | 0.875rem / 1.45 | captions, dates, labels | RT(b) UI 14/20 |
  | base | 1rem / 1.75 (CJK lh 1.85, ls 0.04em) | body | RT(b) 18/25.2 scaled for long reading; Progate body 16/32 in T3 slides (1rem / 2.0) |
  | medium | 1.125rem / 1.4 | hero lead, bullets | RT(b) hero lead 18/25.2 |
  | large | 1.375rem / 1.35, 700 | H3, step titles | — |
  | x-large | 2.375rem / 1.1, 700, `#3F4744` | H2 (centred heads) | RT(b) H2 38/41.8 |
  | xx-large | clamp(2.5rem, 4vw, 3.5rem) / 1.08, 700 | inner H1 | RT(b) H1 45/49.5 scaled |
  | huge | clamp(2.75rem, 5vw, **4.5rem**) / 1.05, 700, ls −0.01em | home hero H1, price numbers | RT(b) H1 45 px → raised to meet the ≥ 4.25rem rule |
  Max preset 4.5rem (≥ 4.25rem). Nav 1.0625rem 500 (RT(b) nav 18 px). zh-TW/ja headings ≈ 0.75× Latin (hero H1 `clamp(2.1rem, 3.8vw, 3.4rem)`), body line-height 1.85; fr/de `hyphens: auto`; German hero H1 may wrap to 3 lines (allowed; never shrink below 2.5rem).

---

## 6. Photos (17, Grok, one at a time, read every one)

**Imagery: photo.** STYLE (exact string on every prompt):
`high-key documentary photograph, bright soft daylight from a large window, white and pale sage-teal walls, light oak furniture, airy small speaking studio, 35mm lens at seated eye level, gentle shadows, low-saturation palette of white, grey, oak and pale teal with at most one muted rust accent, diverse technical founders in their late 20s to 40s in T-shirts, hoodies and overshirts, candid moments mid-sentence or mid-gesture, natural hands, nobody looking at the camera, modern international setting, screens and cards blank or showing simple shapes only, no text, no letters, no numbers, no logos, no brand marks, no signage, no Japanese elements`

No cutouts (0 transparent PNG). Each ≤ 300 KB, ≤ 2000 px, webp; one `readme.txt` line per image (AI-generated, CC0). Regenerate any frame with text on screens, slides, cards, T-shirts, broken faces or strange hands.

| ID | Subject / composition | Ratio | Used on (page → block) | Home |
|---|---|---|---|---|
| K1 | founder (woman, 30s, overshirt over T-shirt) at a small light-oak lectern, slide clicker in right hand, left hand open mid-gesture, speaking; foreground lower-left: soft-focus shoulders and backs of heads of three seated peers at a table with closed laptops and index cards; big window right; blank pale screen behind | 1:1.1 (wide-safe crop 4:3, subject right of centre) | Home hero; About body | **home** |
| P1 | five founders around a studio table writing peer notes on cards, one speaking, laughing a little | 7:4 | Home change card 1; Method head; Program T3 slide 1 | **home** |
| P2 | a founder watching her run-through on a small monitor beside a fixed camera, the recording lead (man, 30s) pointing at the screen (blank shapes only) | 7:4 | Home change card 2; About 2-up | **home** |
| M1 | Draft: hands rearranging blank index cards on oak next to a closed laptop and a pen, a founder leaning in | 3:2 | Home T3 slide 1; Method T3; Program T3 slide 2 | **home** |
| M2 | Rehearse: a founder standing on the studio floor (no lectern), seven peers seated in an arc facing him, camera behind the peers | 3:2 | Home T3 slide 2; Program head; Method T3 | **home** |
| M3 | Record: a camera on a tripod in sharp focus foreground, a founder speaking at the lectern in soft focus behind | 3:2 | Home T3 slide 3; Talks head; Method T3; post 2 | **home** |
| M4 | Review: a coach (woman, 50s) and a founder side by side at a laptop, coach writing a note | 3:2 | Home T3 slide 4; Coaches body; Method T3 | **home** |
| S1 | the empty studio: eight chairs in a shallow arc, the small lectern, a fixed camera, big window, pale teal wall | 4:3 | Home hours; Fees head | **home** |
| C1 | lead coach (woman, 50s, Black, short grey hair) demonstrating an open stance to a young founder (man, 20s, hoodie), both standing, studio floor | 3:2 | Home coaches; Coaches head; About 2-up | **home** |
| G1 | Demo Night: a founder (Asian woman, 30s) on the studio floor speaking to a full audience of about forty seen from behind, warm evening light, bright | 16:9 | Home talks feature; Talks (Mei); Program T3 slide 3 | **home** |
| G2 | a robotics founder (man, 40s) running a live demo with a small robot arm on a table, peers watching | 7:4 | Home talks card; Talks (Jonas); Journal index head | **home** |
| G3 | a founder (woman, 40s, West African) answering a question from the floor, one audience hand raised in the soft foreground | 7:4 | Home talks card; Talks (Adaeze) | **home** |
| R1 | the studio at morning, wide: lectern, empty chairs, blank pale screen, long window light across the floor, no people | 21:9 (2000 × 860) | Home room band (parallax); About head; Studio band | **home** |
| J1 | a founder rehearsing alone at an office desk, standing, reading from a few cards, window behind | 3:2 | Newsletter head; Talks (Luis); post 3 | — |
| J2 | close-up: a hand holding a slide clicker and three blank index cards | 3:2 | FAQ head; post 1 | — |
| F1 | studio entrance: the coordinator (man, 30s) greeting a visitor at a light-oak counter with plants, step-free entrance, coat rack | 4:3 | Studio head; Contact head | — |
| D1 | discovery call: admissions lead (woman, 40s) on a video call at a laptop with headphones, notebook, smiling | 3:2 | Apply head; Fees body; post 4 | — |

Per-page check (no repeats): Home 13 (K1 P1 P2 M1 M2 M3 M4 S1 C1 G1 G2 G3 R1). About R1 + K1 P2 C1. Program M2 + P1 M1 G1. Method P1 + M1 M2 M3 M4. Fees S1 + D1. Coaches C1 + M4. Talks M3 + G1 G2 G3 J1. Studio F1 + R1. Apply D1. FAQ J2. Contact F1. Newsletter J1. Journal index G2; singles J2 / M3 / J1 / D1.

---

## 7. Motion and scroll effects

Toastmasters and Progate have **no scroll-driven effects** (RT(g); Toastmasters only compacts its header, which we do not copy because it needs a scroll listener). The reference's motion is the still "moment" in the photo; we add three calm sp-scroll effects from the stage-a candidates. ≤ 3 sp effects per page. Copy `pipeline/assets/sp-scroll/` unchanged into `assets/`; JS in head, not deferred; `add_editor_style('assets/sp-scroll.css')`.

| Effect | Where | Source and timing | Class / implementation |
|---|---|---|---|
| **1. Parallax (required)** | **home hero photo K1**; home room band R1; Studio page R1 band; inner head photos | stage-a "hero photo drift": CSS scroll-driven, scroll-linked, linear; stands in for the reference's only motion (header movement on scroll) as a scroll-linked, listener-free drift | Hero: `figure.ka-cut` (absolute, carries the clip-path) **>** `div.sp-parallax` (observed; no clip-path; `overflow: clip`; 100% × 100%) **>** direct `img` K1. `--sp-par: 8%` desktop, `6%` ≤ 781 px (kept on mobile). Foreground (panel text, counter tab) are siblings outside the moving layer. Room band: Group `sp-parallax` with direct `img` R1, `--sp-par: 10%` / mobile `7%`. Inner heads: `--sp-par: 6%`. Validate with `check-parallax.mjs` (≥ 6 px, reduced-motion 0). |
| **2. Rise + stagger** | home change columns (3) and 2-up cards (2); home talks row-2 cards (2); Talks page story rows; About 2-up | stage-a "week ticks rise": IO, 600 ms, 60 ms stagger, 16 px, `cubic-bezier(.2,.7,.2,1)` — moved off the rail because the rail is in the first screen | parent `sp-stagger`, children `sp-reveal sp-reveal--up`; theme CSS sets `--sp-dur: .6s; --sp-dist: 16px; --sp-ease: cubic-bezier(.2,.7,.2,1)` on `.ka-*` sections. Not on: hero, rail (first screen), price card, fee table, forms, FAQ, legal text, T3 slides (horizontal row children). |
| **3. Count-up** | home method figures 12 / 8 / 2 / 40; Method page figures | stage-a: IO, 1200 ms, ease-out | `sp-reveal sp-count` on each figure paragraph (number first in the text node, e.g. `40 <small>seats at Demo Night</small>`) |
| Hover | buttons, chevrons, journal titles | RT(g) hover only, 0.2 s ease | CSS `:hover` (background darken, chevron translateY 3 px, underline) |

---

## 8. Forms (form contract v1 — this theme has `steps/form-contract-v1`)

Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/shippress-forms.php`, `shippress-forms.css` and `shippress-forms-editor.js` unchanged to `assets/`; `require_once` from functions.php. No fake forms, no mail/subscribe backend, no plugin dependency, no import-time plugin detection. Forms are **never** in the home first screen and **never** carry `sp-reveal`/`sp-stagger`.

### Slots
| Page / place | Kind | Position | Fallback (no plugin) |
|---|---|---|---|
| Contact (`contact`) | `contact` | body, right 6/12 beside the address/hours column, inside a white panel (radius 6, 1 px `#D5DFDB`, padding 40) | buffered literal mailto button (secondary rectangle), label `contact_email` "Email the studio", `href="mailto:hello@koeage.example?subject=…"` (subject key `contact_subject`) + one line "We answer within two working days." |
| Apply (`apply`, booking/enquiry) | `contact` | after the 4 join prose rows, full 8/12 column, white panel as above | buffered literal mailto **primary** maroon button, label `apply_email` "Email admissions", subject `apply_subject` "Discovery call request" + line "Clara replies with two call times." Never links to the site's own /contact/. |
| Newsletter page (`newsletter`) | `newsletter` | centred white panel 640 px under the intro | native: email (required) + submit + notice |
| Home `ka-journal` | `newsletter` | right 4/12 white panel (block 10) | native |
| Footer (dark `#1F3A34`) | `newsletter` | right column, under "Rehearsal Notes" H3 | native, dark tokens |

Newsletter call (all three places): `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@koeage.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )` (use the theme's real translation helper). Plugin order: MailPoet (explicit ID via `shippress_form_id`), then first MC4WP form; CF7/WPForms only by explicit dedicated newsletter form ID. Contact: first CF7 form, then WPForms.

### Fields (recommended CF7/WPForms setup, documented in readme.txt; the theme styles them, it does not create them)
- Contact / Apply: Name (text, required) · Email (email, required) · Company or product (text, optional) · The talk you have coming up (select: Investor pitch / Conference or meetup talk / Product demo / Team all-hands / Not sure yet) · Preferred cohort (radio: Tuesday evening / Saturday morning / One-to-one only) · Message (textarea, 5 rows) · Consent checkbox ("I agree to be contacted about my enquiry") · Submit "Send".
- Newsletter: Email (required) · Submit "Subscribe" · (MailPoet/MC4WP consent checkbox if the plugin form has one).

### States and tokens (style.css, scoped to plugin classes and `.sp-newsletter-fallback` only; no global input/form selectors)
| Token / state | Light ground (white, `#F6F8F7`) | Dark ground (footer `#1F3A34`) |
|---|---|---|
| `--sp-form-accent` | `var(--wp--preset--color--maroon)` `#772432` | `var(--wp--preset--color--panel)` `#E6EFEB` |
| `--sp-form-on-accent` | `#FFFFFF` | `#1F3A34` |
| `--sp-form-radius` | `3px` (button radius token) | `3px` |
| `--sp-form-focus` | `#5E8A7A`, 2 px outline, 2 px offset | `#9FC7B8` |
| `--sp-form-surface` | `#FFFFFF` | `#24443D` |
| `--sp-form-text` | `#1B2523` | `#F6F8F7` |
| `--sp-form-border` | `#B9C8C2` (1 px) | `rgba(246,248,247,.45)` |
| Labels | Plus Jakarta Sans 600 0.875rem, above the field, inherit section colour | same |
| Inputs | height 48 px, padding 0 14 px, 1rem; textarea min 140 px | same |
| Error (`.wpcf7-not-valid-tip`, `.wpforms-error`, MailPoet/MC4WP error) | `#A3262F` 0.875rem + 1 px `#A3262F` field border | `#F2B8B5` |
| Success (`.wpcf7-mail-sent-ok`, `.wpforms-confirmation-container-full`, plugin success) | `#2F6B57` text, 1 px `#2F6B57` left border 3 px, `#E6EFEB` background | `#A8D5C2` text, transparent background |
| Native newsletter notice | 0.875rem `#5B6662` under the button | `#CFE0D9` |
Test input, textarea, select, checkbox/radio, submit, focus, error, success on light and dark, at 390 px and desktop (real CF7, no submission).

### Copy keys (five languages, in `inc/i18n/en.php` first, `L10N_SEMANTIC=1` on extract)
`forms_email` "Email address" · `forms_subscribe` "Subscribe" · `forms_mail_notice` "This opens your email app with a subscription request. Send it to join; you are not subscribed yet." · `forms_mail_subject` "Subscribe me to Rehearsal Notes" · `contact_email` "Email the studio" · `contact_subject` "Question for Koeage Academy" · `apply_email` "Email admissions" · `apply_subject` "Discovery call request" · `newsletter_title` "Rehearsal Notes" · `newsletter_lead` "One letter a month: an exercise you can do before your next talk." All rewritten locally (not literal) in zh-TW, ja, fr, de, including the dynamic block attributes. Gates: `form-check.py`, `form-runtime-check.php` (five locales), `repo-gates.sh forms`.

---

## 9. Responsive rules (hard)

- **390 px first screen:** photo (in flow, bottom-edge diagonal), then the solid panel with counter tab in flow, eyebrow, H1, lead, CTA; then the rail stacked. No vertical text, no absolutely positioned label over text; `auto-gates` text-overlap must pass.
- Hero ≥ 782: copy column `max-width: min(600px, 42vw)` so text never crosses the diagonal; counter tab hidden < 1024.
- T2 rail: 12 tick marks always; labels thin out (W1, W4, W8, W12) < 1024; buttons stack < 782.
- T3: frame 1000 px → 100% − 32 px; slides 760 px → 86% of the frame (next slide peeks) < 1024; < 782 slide = photo on top, text under, 88% width; pager stays; no autoplay.
- **Fee table** `table.ka-fees` (Fees page): ≥ 782 px `width: 100%` of the 1140 container (alignwide), columns item (auto) / time (16ch) / price (`white-space: nowrap; text-align: right; width: 1%; padding-left: 2rem`), price Inter Tight 700 1.125rem; never clipped at 800 and 1280. ≤ 781 px: each row `display: grid` stacked (item bold on line 1; time left and price right on line 2), `thead` visually hidden. Any other table stacks the same way.
- Price card: 370 px at ≥ 1024, full width (max 420, centred) under the text < 1024.
- 2-up cards → one column < 782; coaches photo stops bleeding < 782 (full width 3:2).
- No horizontal overflow at 390 / 1280 (`html, body { overflow-x: clip }`; bleeding photos clipped by their section with `overflow-x: clip`).

---

## 10. Similarity to the reference (target 80%)

| Dimension | Reference (token) | Koeage Academy |
|---|---|---|
| Ground | `#F3F3F3` / `#F8F8F8` (RT(a)) | `#F6F8F7` ground, `#E6EFEB` hero panel, `#EEF1F0` bands |
| Header band | navy `#004063`, 2 rows 151 px (RT(a)(c)) | deep seiji (celadon) `#1F3A34`, 1 row 88 px (one-menu rule) — swap, see §5 |
| Docked bar | `#333333`, 72 px, 2 white outline buttons r 0 (RT(a)(f)) | `#2E3532`, 120 px (ticks added), 2 white outline buttons r 0, 180 × 42 |
| CTA | maroon `#772432`, rectangle r 3 (RT(a)(d)) | same code, rectangle r 3, 220 × 44 |
| Text | `#333333`, `#1D252C`; H2 `#444` (RT(a)(b)) | `#1B2523`; H2 `#3F4744` |
| Mint field (secondary) | `#88E0C8`, 24% of its first screen (Progate) | `#C9E2D8` softened, one flat field |
| First-screen saturated share | 15.1% (RT(a)) | target 6–11%, cap 15% |
| Type families | Source Sans 3 700 headings + Inter body (RT(b)) | Inter Tight 700 + Plus Jakarta Sans; Noto Sans TC/JP |
| H1 | 45 / 49.5, 700, left, 550 px wide (RT(b)) | clamp → 4.5rem / 1.05, 700, left, ≤ 600 px (raised for the ≥ 4.25rem rule) |
| H2 | 38 / 41.8, 700, centred (RT(b)) | 2.375rem / 1.1, 700, centred |
| Lead | 18 / 25.2, first sentence bold (RT(b)) | 1.125rem / 1.4, first sentence bold |
| Body (Progate) | 16 / 32 (Progate) | 1rem / 2.0 in T3 slides; 1rem / 1.75 elsewhere |
| Hero size | 400 px tall under the header (RT(c)) | 440 px |
| Hero copy | x 155, 550 px column (RT(c)) | x 155, ≤ 600 px column |
| Hero photo | right 50% from x 720, `polygon(28% 0,100% 0,100% 100%,0 100%)`, r 0 (RT(c)(e)) | identical |
| Container | 1140 (RT(c)) | 1140 |
| 2-up cards | 525 × ≈300, gap 30, captions centred (RT(c), tm-1800) | identical (change + talks blocks) |
| Section height | 540–650 px blocks (RT(c)) | 560–700 px blocks, padding 112 |
| Price card | navy header + white body + navy footer, r ≈10, ≈370 wide (tm-900) | `#1F3A34` header 58 + white 200 + footer 82, r 10, 370 wide |
| Buttons / borders | r 3, no shadow; outline buttons 1 px white r 0 (RT(d)) | same |
| Shadows | none (RT(d)) | none (deck frame 1 px line shadow only) |
| Decoration | chevron 40 × 22; nav 1 px vertical rules (RT(f)) | same sizes |
| Framed mock + peeking slides (Progate) | white browser mock 687 px with title bar; slides ≈ 590 px peeking | deck frame 1000 px with title bar + 3 dots; slides 760 px peeking ≈ 190 px |
| Imagery | high-key documentary speaker photo, audience shoulders foreground (RT(e)) | same type and composition, our own photo |
| Motion | none on scroll; header compaction ≈ 0.3 s; hover (RT(g)) | static header; parallax hero 8% + room 10%; rise+stagger 600 ms / 16 px; count-up 1.2 s; hover 0.2 s |
| Footer | dark navy footer (tm) | `#1F3A34` footer |
Photos and copy are our own; no reference asset, text, mascot or logo.

---

## 11. Home acceptance checklist

1. First screen at 1440: deep `#1F3A34` header 88 px with 1 px nav rules and white "Join a cohort" button; hero 440 px with K1 on the right 50% cut by `polygon(28% 0,100% 0,100% 100%,0 100%)`, peers' shoulders soft in the lower-left of the photo; all text on the solid `#E6EFEB` panel at x 155 (eyebrow, H1 "Speak like / you ship.", bold-led lead, maroon CTA r3, text link); "Run-through 03 / 12" tab on the diagonal midpoint; T2 rail flush under the hero with 12 ticks, 3 phase spans, chevron link and two white outline buttons r 0; below it the chevron and centred H2 of block 3. All 6 KV items present. No hero footer element inside the hero.
2. 390: photo (bottom diagonal) → panel (tab in flow, H1, lead, CTA) → stacked rail; no vertical text, no overlap; auto-gates pass.
3. `check-first-screen.py --max 15` passes (target ≤ 11%); no table/form/search in the first screen.
4. T1 cut steep (28%), radius 0, no fade; T2 dark, flush, outline r 0 buttons; T3 flat mint field ≥ 640 px, white deck frame with title bar + 3 dots, next slide visibly peeking, 01–04 pager.
5. Block order exactly §3 (hero, rail, change, method, hours, coaches, cohort, talks, room, journal, close); differs from the four recent themes per the table.
6. 13 home photo positions from §6, none repeated; no text/letters/logos in photos; one STYLE string.
7. Price card shows €1,480 and team seat €1,280 identical to the Fees table; all §0 numbers (12 weeks, 8 founders, 2 hours, 40 seats, hours, start dates) identical on Home, Program, Method, Fees, Studio, FAQ, Apply and in all five languages. Fee table on Fees full width ≥ 782 with price nowrap right, not cut at 800 / 1280; stacked on mobile.
8. `sp-parallax` on the hero photo layer (`--sp-par` 8% / 6%) and on the room band (10% / 7%); `check-parallax.mjs` passes desktop + mobile; rise+stagger and count-up only where §7 says; no reveal in the hero, rail, forms, price card or tables.
9. Newsletter slot in home journal panel and footer (dark tokens) shows an email field + submit without plugins with the mailto notice; not in the first screen; no reveal.
10. Fonts: Inter Tight / Plus Jakarta Sans / Noto Sans TC / Noto Sans JP via theme.json fontFace, identical in editor and front end; max preset 4.5rem.
11. English home ≥ 250 words, ≥ 3 narrative paragraphs ≥ 20 words; no guaranteed outcomes, awards, real events, media or brands; founded 2019, Larkhill, hours as §0.
