# Nori Leadership — design spec (stage 1, b46-3)

Leadership coach for first-time managers who still have a team to run. Type `business` (track: personal-brand; WooCommerce compatible, not required). Five languages: en, zh-TW, ja, fr, de.
Reference: https://keisosha.co.jp/ (main) · Secondary: https://coalition.co.jp/
Tokens source: `brand/reference-tokens.md`, cited below as T(a)…T(g). Screens: `brand/ref/*.png`.
Imagery: **photo** (stage-a IMAGERY = photo). The reference hero is a documentary photograph with grain; we generate our own documentary film-grain photographs with one STYLE string (section 10). No illustration.
Archetype: editorial-magazine · nav: split · palette: ink (quiet) · font_direction: **sans**.

The whole look in one sentence: **paper and ink chapters cut by flat sawtooth seams, two-tone chip labels opening every section, large light grotesque headlines, and grainy documentary photographs of real coaching conversations.** Radius 0 everywhere, no shadows, no cards-first body.

---

## 1. Signature techniques (borrowed visibly, not diluted)

### T1 — Sawtooth seam between ink and paper (keisosha.co.jp, `ref/scroll-keisosha-a900.png`, `ref/scroll-keisosha-a2700.png`, `ref/scroll-keisosha-b2700.png`)
- **Reference**: the edge between a black band and the paper (or between the hero image and the black band) is a row of flat right triangles, about 150px wide × 150px tall at 1440px, solid colour, no stroke, no gradient. Each tooth has a vertical edge on one side and a straight hypotenuse on the other, so the edge reads like a saw blade, not a zigzag. When the black band follows the photo, the teeth rise over the bottom of the image. T(f).
- **Ours**: one inline SVG component `nori-seam`, used in two orientations:
  - `nori-seam--up` (ink below, teeth point up into the section above): 10 teeth across the full viewport width, `viewBox="0 0 1000 75"`, `preserveAspectRatio="none"`, `width:100%; height:auto` → tooth width = 10% of viewport (144px at 1440 ≈ ref 150px), height 108px at 1440 (aspect 1:0.75; ref tooth is about square, we keep 0.75 so the hero fits the first screen). Each tooth polygon: `M{x},0 L{x},75 L{x+100},75 Z` (vertical edge on the left, apex top-left, hypotenuse descending to the right — exactly the a900 shape). Fill = `--wp--preset--color--ink` (#1C1C1B).
  - `nori-seam--down` (ink above, teeth point down into paper): the same SVG flipped with `transform: scaleY(-1)` and drawn on the paper side (paper fill underneath is the next section), i.e. the a2700 / b2700 shape.
  - The seam is a direct child placed at the top or bottom of the band, `display:block`, `margin:0`, never a CSS `content:` text, never a border-image. `aria-hidden="true"`, `focusable="false"`.
  - Mobile ≤781px: still 10 teeth (39px wide, 29px tall at 390). Do not reduce the count, do not blur or round them.
- **Must not dilute**: flat full-contrast ink (#1C1C1B) against paper (#FDFDF7) — never grey-on-grey, never 30% opacity, never rounded or wavy; teeth at least 100px wide on desktop; the seam goes edge to edge (full bleed), not inside the 1320px container.
- **Green pattern band (support, same family)**: keisosha's 100px band of green/black triangles (`ref/scroll-keisosha-a5400.png`, bottom) is used once on home (block 7, after the ledger) and once on the Fees page: a full-bleed 96px strip, alternating triangles #347758 / #1C1C1B, tile 132px × 96px, SVG pattern. It is the only large green on the site.
- **Inner continuation (≥4)**: About (page header ink band ends with `nori-seam--down`), Ninety Days (header + the ledger closes with the green pattern band), First conversation (the "how it runs" ink chapter with seams top and bottom), Fees (header seam + green pattern band above the table), Stories (each story chapter alternates paper/ink with seams), Coaches (header seam). Every inner page header is an ink band ending in `nori-seam--down`.

### T2 — Two-tone chip label pair (keisosha.co.jp, `ref/scroll-keisosha-a2700.png` "HOW WE THINK", `ref/scroll-keisosha-a5400.png` "OUR SERVICE", `ref/scroll-keisosha-a900.png` "MESSAGE")
- **Reference**: every chapter opens with two boxes on one line: a pale chip (#F2F0E7, local-language word, padding 5px) and a solid black chip (Latin caps title, padding 9px 10px, white text), gap 20px, type 40px, both 58px tall, radius 0. On a black band the pale chip stays pale and the second chip becomes plain white text. T(f), T(d).
- **Ours**: block pattern `nori/chip-pair` = a Group (flex row, gap 20px, wrap) with two paragraphs:
  - pale chip: background #F2F0E7, colour #1C1C1B, Instrument Sans 400, font-size 2.5rem (40px) desktop / 1.5rem mobile, line-height 1, padding 9px 10px, the section word in sentence case in the current language ("Who she sees" in English, its localised equivalent in each other language);
  - ink chip: background #1C1C1B, colour #FDFDF7, Instrument Sans 400, same size, **uppercase Latin** in every language ("PEOPLE", "HOW IT RUNS", "NINETY DAYS", "FEES", "THE COACH", "JOURNAL"), letter-spacing 0, padding 9px 10px.
  - On ink bands: pale chip unchanged, ink chip becomes transparent with #FDFDF7 text (keisosha MESSAGE behaviour).
  - Both are editable paragraphs (never CSS `content:`). Height 58px desktop (40px type + 9px×2).
  - Chip-pair to headline distance: 70px desktop (T(c) "label row to headline 70px"), 40px mobile.
- **Must not dilute**: 40px type (not a 12px eyebrow), the hard black second chip, no radius, gap 20px.
- **Inner continuation**: every inner page opens its main sections with a chip pair (About "The coach / ABOUT", Who she sees "People / PEOPLE", First conversation "First conversation / HOW IT RUNS", Ninety Days "Ninety days / PRACTICE", Fees "Fees / FEES", Coaches "The coaches / COACHES", Stories "Stories / STORIES", FAQ "Questions / FAQ", Contact "Contact / STUDIO", Newsletter "The Monday Note / LETTER", Journal archive "Journal / JOURNAL").

### T3 — Split header with outlined corner-arrow box (keisosha.co.jp, `ref/keisosha-first.png`)
- **Reference**: fixed header 56px; links left, logotype centred, links right, then a 1px outlined box "CONTACT" 130×40 with a small corner-arrow glyph (↘ drawn as a corner) at its right; nav uppercase grotesque, no background on paper sections. T(c), T(d), T(f).
- **Ours**: one header template part, `position: sticky; top: 0; z-index: 50; height: 64px; background: #FDFDF7; border-bottom: 1px solid rgba(28,28,27,.12)`. Grid `1fr auto 1fr`, padding 0 60px (T(c) gutter):
  - left: 3 links — WHO SHE SEES · FIRST CONVERSATION · NINETY DAYS;
  - centre: wordmark "Nori Leadership" Instrument Sans 400, 1.5rem (24px), letter-spacing -0.01em (text, not an image logo);
  - right: 3 links — FEES · COACHES · JOURNAL, then the outlined box "BOOK ↘": 1px solid #1C1C1B, height 40px, padding 0 14px, min-width 130px, radius 0, the arrow is an inline SVG corner glyph 12×12 (an L with a diagonal), 12px gap after the label. Hover: box fills #1C1C1B, text #FDFDF7, 0.3s ease.
  - Nav type: Public Sans 500, 0.9375rem (15px), uppercase, letter-spacing 0.02em, gap 22px. (Ref is 20px; English labels are longer, 15px keeps six links on one line at 1280. The uppercase grotesque look is kept.)
  - The same outlined corner-arrow box is the site's only button style (hero CTA, CTA band, forms submit on paper). On ink: 1px #FDFDF7 outline, text #FDFDF7.
  - ≤1100px: wordmark left, BOOK box + menu toggle right; one navigation overlay only (core Navigation block overlay). No second menu anywhere.
- **Inner continuation**: global (all pages), and the corner-arrow box appears on First conversation, Fees, Contact, Coaches page CTAs.

### T4 (support) — Stepped light headline (keisosha.co.jp, `ref/scroll-keisosha-a5400.png` "Our service")
- Two- or three-line light headline where one line is indented about 140px (≈1.6em at display size). Used on hero H1 (third line indented 1.6em), the intro statement (second line indented 1.6em) and every inner page H1 (second line indented). Implemented as separate lines inside one heading with `<span class="nori-step">` on the indented line (`display:block; padding-left:1.6em`). On mobile the indent becomes 1em.

### S1 (support, secondary site) — Warm grey grain ground with a concentric hairline field (coalition.co.jp, `ref/coalition-first.png`)
- Reference: whole first screen is a warm grey paper (#E7E4DD) with fine grain and a large field of concentric hairline circles (#CBC8C2) centred right; dark text left.
- Ours: home block 2 (intro statement) and the Newsletter page header use ground #E7E4DD + a 3% grain (SVG feTurbulence data-URI as background-image, opacity .06) + one inline SVG of 48 concentric circles, stroke #CBC8C2 0.6px, diameter 1100px, centred at 72% / 50%, as `.sp-parallax__layer` (slow drift, section 13). No coloured bars from coalition (we do not copy their gradient sticks).

---

## 2. Key visual concept

**(1) Reference first screen (keisosha.co.jp, `ref/keisosha-first.png`, `ref/scroll-keisosha-a900.png`)** — a full-bleed documentary photograph: a man with a handheld microphone speaks at a laptop on a lectern; the blurred shoulders and heads of listeners fill the foreground; the image is slightly desaturated with a visible dither/grain. A giant light white grotesque headline "From Question to Creation" (140px, weight 400) sits lower left in three lines; below it a black band rises from the bottom edge and its top edge becomes a sawtooth of flat triangles cutting over the image as you scroll. The split header (links / logotype / links / outlined CONTACT box) runs across the top. **Story**: a question put to people in the room becomes something they make themselves — the work happens in the room, with the people. **Signature motion**: headline lines rise out of a mask (y 130→0, 1.2s expo.out), the black sawtooth band slides up over the photo while scrolling (expo.inOut 1.2s), smooth scrolling.

**(2) Our translation (leadership coaching for first-time managers)** — same image type (documentary, grain, desaturated, blurred people in the foreground), same idea (the work happens in a real room with real people), same motion concept (light headline rising line by line; an ink sawtooth band under the photo; a slow photo drift). The scene: **a coach and a newly promoted manager at a small table, a notebook open between them, the manager's team just out of focus at desks behind them, one blurred shoulder in the near foreground** (img-01). Because the planned composition is `split-photo-right / on-solid-panel / timeline`, the photo takes the right 55%, the giant light headline sits on a solid ink panel on the left 45% (instead of over the photo), and the keisosha black sawtooth band becomes the hero foot: an **ink timeline band whose saw teeth rise over the bottom of the photo**, carrying the five stages of the 90-day coaching arc. **Story**: *you still have a team to run — we practise it together, one conversation at a time.* **Motion**: headline lines rise from a mask on load (CSS-only, see note), the teeth step in one by one, the photo drifts with `sp-parallax`.

**(3) KV checklist** (all six in the home first screen at 1440×900, all visible)

| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Full-bleed documentary speaker photo, grain, desaturated | Film-grain photo: coach and new manager at a small table, notebook open, cropped to 792×640 (no cut-out) | Hero right 55%, edge to edge | `sp-parallax`, `--sp-par:7%` (mobile 5%) | img-01 |
| 2 | Blurred listener shoulders/heads in the foreground | The manager's team out of focus behind the pair + one blurred shoulder at the photo's left edge (inside the same photo, toward the panel) | Inside img-01, left third and background | none (in the image) | img-01 |
| 3 | Giant light white grotesque headline, lower left, 3 lines | "Your team / is already / waiting." Instrument Sans 400, 5.75rem/0.92 (92px at 1440), #FDFDF7 on ink panel, line 3 stepped 1.6em (T4) | Hero left 45% panel, lower half | line mask-rise on load (CSS-only, 1.2s expo-out, 120ms stagger) | — |
| 4 | Black band with sawtooth edge cutting over the photo | Ink timeline band, `nori-seam--up` 10 teeth (144×108) overlapping the bottom 108px of photo and panel; 5 stage labels under the teeth: Week 1 · Week 2 · Day 30 · Day 60 · Day 90 | Hero foot, full bleed | teeth step in on load (CSS-only, 60ms stagger, 0.6s) | — |
| 5 | Split header with outlined CONTACT corner-arrow box | 3 links · "Nori Leadership" wordmark · 3 links + outlined "BOOK ↘" box | Top, sticky 64px | hover fill only | — |
| 6 | Two-tone chip label (local word + black Latin chip) | Chip pair "Leadership coaching" + "FIRST-TIME MANAGERS" at the top of the panel (pale chip + transparent white-text chip, keisosha on-black variant) | Hero panel, above H1 | none | — |

Note on motion in the hero: the gate requires **zero `sp-reveal` classes in the hero**. The mask-rise and teeth step-in are therefore plain CSS keyframes (`nori-rise`, `nori-tooth`) written only under `@media (prefers-reduced-motion: no-preference) { html.sp-js:not(.sp-no-motion) … }`, so no-JS, reduced-motion, `?sp-static` and webdriver screenshots (sp-scroll.js adds `sp-no-motion`) always show the final state. The same headline rise is repeated below the fold with `sp-reveal--up` on every section H2.

---

## 3. First screen composition (hero)

**hero_composition: split-photo-right · hero_text: on-solid-panel · hero_footer: timeline · hero_fingerprint: split-photo-right/on-solid-panel/timeline**

- **split-photo-right**: full-bleed hero (no container). Row 1 is a 2-column grid `45fr 55fr`, height `clamp(520px, calc(100svh - 64px - 150px), 680px)` (640px at 1440×900). Right column = img-01 in a `figure.nori-hero__photo.sp-parallax` (overflow clip, radius 0, `object-fit:cover; object-position: 60% 40%`); faces in the upper 70% of the crop (the bottom 108px is covered by teeth). The photo touches the right viewport edge and the header bottom. Never a full-bleed photo with overlaid text.
- **on-solid-panel**: left column = solid ink panel #1C1C1B (T(a) black band, see palette), padding 72px 56px 140px 60px. Top: chip pair (T2, on-ink variant, 1.25rem in hero: "Leadership coaching" pale chip + "FIRST-TIME MANAGERS"). 32px gap. H1 (section 7 display size) three lines, line 3 stepped. 28px gap. Lead 1.125rem/1.67 Public Sans #FDFDF7 at 82% opacity, max 34ch: "Coaching for people who were promoted last month and still have a team to run on Monday. Ninety days, twelve conversations, one notebook." 28px gap. Actions: outlined box "BOOK A FIRST CONVERSATION ↘" (on-ink variant) + text link "See the ninety days" underlined 1px offset 4px. The panel has no image and no gradient.
- **timeline**: Row 2 = ink band `nori-hero__timeline`, full bleed, background #1C1C1B, `margin-top:-108px` so its `nori-seam--up` (10 teeth, 144×108 at 1440) overlaps the bottom of the photo (over the panel the teeth are ink on ink and merge, forming an L — intended). `z-index` above the photo, below the panel content. Under the teeth a 5-column grid (each column = 2 teeth = 20% of width, padding 0 60px for the first/last) holds the stages; a 1px rgba(253,253,247,.28) hairline runs across the band at the top of the labels; stage 1 has a 9×9px #347758 square on the hairline ("you are here" — the only green in the first screen). Each stage: pale chip 0.875rem uppercase Instrument Sans ("WEEK 1") padding 4px 8px + one line 0.9375rem Public Sans #FDFDF7 below (8px gap). Band body height 150px (labels vertically centred, 28px bottom padding).
  - Week 1 — First conversation
  - Week 2 — Your first one-to-ones
  - Day 30 — The difficult conversation
  - Day 60 — Delegating without vanishing
  - Day 90 — Your own review
- **Budget at 1440×900**: header 64 + split 640 + band body 150 = 854px → the whole hero including all five labels is inside the first screen; 46px of the grey intro ground shows below (invites scroll).
- **Saturation**: panel, band and header are neutral; photo desaturated (saturation ≤ 25%); green square < 0.1%. Target first-screen saturated share ≤ 6% (cap = min(30%, reference 8.4%) = **8.4%**).
- **Mobile 390×844**: stacked, no overlap except the seam: header 56 → ink panel (padding 40px 20px 32px; chip pair 1rem on two lines allowed via wrap; H1 3.25rem/0.95, step indent 1em; lead 1rem; full-width BOOK box) → img-01 at 4:3 (`object-position: 62% 40%`), `sp-parallax --sp-par:5%` → timeline band with `nori-seam--up` (39×29 teeth, overlaps photo bottom by 29px) and the 5 stages as a horizontal scroll-snap row (`overflow-x:auto; scroll-snap-type:x mandatory`, each stage 156px wide, gap 16px, padding 20px). **No vertical text, no absolutely positioned labels over the photo or text, no horizontal page overflow** (the scroller is the only horizontally scrolling element and contains no `sp-reveal`).
- 782–1099px: grid `1fr 1fr`, H1 4.25rem, photo height 560px, timeline 5 columns with 0.8125rem labels.

---

## 4. Home blocks (order)

| # | Block | Purpose / layout | Photos | Copy |
|---|---|---|---|---|
| 1 | **Hero** (section 3) | split photo-right, ink panel, sawtooth timeline foot | img-01 | H1 + 30-word lead + 5 stage lines |
| 2 | **Intro statement** (S1 + T4) | warm grey grain ground #E7E4DD + concentric hairline field (`sp-parallax__layer`). 1320px container, grid 7/5: left — stepped H2 light 4rem "Nobody hands you a manual. / We write yours together." (line 2 indented), then 2 paragraphs (130 words) at 1.125rem/1.75; right — img-02 4:5, 100% of column, aligned to the H2 top | img-02 | 130 words |
| 3 | **Who she sees** (T2 chips + people rows) | paper. Chip pair "Who she sees" + "PEOPLE", 70px, H2 "Three people, three first years." Then **3 editorial rows** (not cards): each row = grid 3/5/4, 1px ink hairline top, padding 48px 0: col 1 portrait 4:5 (max 300px); col 2: number "01" Instrument Sans 4rem/300-look (weight 400, colour #3A3A38), name + role line (e.g. "Leila, engineering manager, team of seven"), 70-word situation paragraph; col 3: a 1.75rem/1.3 light quote in the person's voice. Link "Read the stories ↘" under the rows. `sp-stagger` on the row list, each row `sp-reveal sp-reveal--up` | img-03, img-04, img-05 | 3 × 90 words |
| 4 | **How a first conversation runs** (ink chapter, T1 both seams, T2 on-ink) | `nori-seam--up` (teeth rise into block 3's paper) → ink band #1C1C1B, padding 150px 60px (T(c)). Chip pair "First conversation" + "HOW IT RUNS" (on-ink). Grid 42/58 (T(c) message band split): left — stepped H2 4rem #FDFDF7 "Ninety minutes. / One real problem.", below it img-06 3:4 in a `sp-reveal sp-reveal--wipe` wrapper; right — 4 numbered passages (not a grid): "01 Before" / "02 The ninety minutes" / "03 The notes" / "04 Deciding", each H3 1.5rem + 50-word paragraph at 1.0625rem/1.8 #FDFDF7 85%, 48px apart, numbers 0.875rem pale chips. Ends with BOOK box (on-ink) "Book a first conversation — €180". Band ends with `nori-seam--down` into the parallax band | img-06 | 4 × 50 words |
| 5 | **The room** (full-bleed parallax photo) | Cover block, full bleed, min-height 560px (mobile 380px), img-07 background, `sp-parallax --sp-par:10%` (mobile 6%), no dim overlay beyond 10% ink. Foreground: chip pair bottom-left inside the 1320 container ("The studio" + "NORTH LANE 14") and one 25-word caption on a #FDFDF7 box (padding 16px 20px, max 420px). Faces never covered. Mobile: caption box static below the chip pair, not absolutely positioned | img-07 | 25 words |
| 6 | **What ninety days of practice looks like** (ledger, T2, T4) | paper. Chip pair "Ninety days" + "PRACTICE"; stepped H2 "Twelve conversations / over ninety days." + 60-word lead (grid 7/5, lead right). Then the **90-day ledger** = a `<table>` (core Table block, class `nori-ledger`), full container width, 5 rows: Stage · What you practise · What you bring · Sessions. Rows separated by 1px ink hairlines, first column Instrument Sans 1.5rem, row padding 28px 0. Rows from section 11. Table has no reveal | — | 5 rows × 25 words + 60 |
| 7 | **Green pattern band** (T1 support) | full-bleed 96px strip of #347758 / #1C1C1B triangles (SVG pattern, 132×96 tile). Decorative, `aria-hidden` | — | — |
| 8 | **Programmes and fees** | paper. Chip pair "Fees" + "FEES"; H2 "What it costs." Price table (class `nori-prices`, section 8 rules): 4 rows from section 11 (First conversation, Ninety Days, Ninety Days with team pulse, Team Leads Circle) — name (1.25rem Instrument Sans) · what's included (Public Sans 1rem) · price right, nowrap. Note line "All prices in euros, VAT included. Full list on the Fees page." + link ↘ | — | table + 25 words |
| 9 | **The coach** (about Nora) | pale panel #F2F0E7 full bleed, padding 150px 60px. Grid 5/7: left img-08 portrait 4:5; right chip pair "The coach" + "ABOUT NORA", H2 "Nora Lindh" 4rem, 120-word bio in 2 paragraphs, 3 short facts as a definition list in one row (Founded 2019 · Managed her first team of nine at 29 · Coached since 2016 — with hairline separators), link "Meet the coaches ↘" | img-08 | 140 words |
| 10 | **Journal + newsletter** | paper. Grid 7/5. Left: chip pair "Journal" + "JOURNAL" and 3 latest posts as a **list** (not cards): each row 1px hairline top, thumbnail 160×107 (3:2) left, date 0.8125rem + title 1.5rem Instrument Sans + category. Right: The Monday Note box on #F2F0E7, padding 40px: H3 "The Monday Note", 35-word line, `shippress_form_slot` newsletter (email + submit) | img-11, img-12, img-13 (post featured images) | 35 words |
| 11 | **CTA band** (T1 + T3) | `nori-seam--up` → ink band, padding 120px 60px 150px: stepped H2 #FDFDF7 5rem "Book a first / conversation." left 7 cols; right 5 cols: hours, studio address, video option, BOOK box (on-ink). Footer follows on the same ink (footer = ink with hairline top, 3 columns: studio + hours, pages, newsletter slot) | — | 40 words |

Home photo slots: img-01…img-08 + img-11, img-12, img-13 = **11 positions** (≥8), no image repeats on the page. English copy ≥ 600 words; ≥3 narrative paragraphs (intro ×2, people situations, first-conversation passages, coach bio).

### Comparison with recent themes (home block order)

| Theme | Home order |
|---|---|
| Miru Academy | gradient hero + twelve-week tiles > cohort/outcomes > seam-window "who the rooms are for" > hanging-badge course cards > disc-numbered trio > cobalt intake band > fees/CTA |
| Mitsuba Cargo | strip hero + booking bar > outlined product cards > full-bleed photo bands with heavy headline > news tiles > footer |
| Kurashi Clinic | photo + slate "Today's rooms" box + timeline foot > narrative > blurred-ground tiles > five photo columns "Who we see" > stories > fees |
| Hama Marine | three-pane flush hero + docked cell bar > spec mosaic > dim medallion band > logo row > footer |
| **Nori Leadership** | split photo-right ink-panel hero + **sawtooth** timeline > grey grain intro with hairline field > people rows > **ink chapter with saw seams** > parallax room > 90-day ledger > green triangle band > fees table > pale coach panel > journal list + letter > ink CTA |

Not alike because: no tiles or cards appear before block 10 (Miru, Mitsuba, Hama all open with tiles/cards/mosaics); the body alternates paper and ink chapters cut by flat sawtooth seams, which no recent theme uses (Miru's "seam" is a photo window seam, not a band edge); section heads are 40px two-tone chips rather than eyebrows; "who she sees" is three editorial rows with quotes, not Kurashi's five photo columns; Kurashi's hero foot timeline sits on a photo box, ours is an ink saw-tooth band overlapping the photo with a solid text panel. Palette is ink/paper with a single muted green, unlike Miru's cobalt/yellow, Hama's marine and Kurashi's slate.

---

## 5. Inner pages (≥8; every header = ink band + chip pair + stepped H1 + `nori-seam--down`)

| Page (slug) | Key content | Signature carried |
|---|---|---|
| About (`about`) | Nora's story (first team at 29, why "Nori"), how she coaches (3 principles as passages: "Practise, don't theorise", "Your team, not a case study", "Notes you keep"), studio photo img-07 is NOT reused here — use img-16 (studio doorway) | T1 header + ink chapter, T2, T4 |
| Who she sees (`who-she-sees`) | the four situations she works with (promoted from within the team; inherited a team; first manager in a small company; manager of managers for the first time) as editorial rows; who it is not for (honest list) | T2, T1 header, people rows |
| First conversation (`first-conversation`, booking page) | what happens in 90 minutes, the 4 passages (same text as home block 4, longer), what to bring, price €180 and credit rule, video or studio, **booking form slot** (section 12) | T1 ink chapter (both seams), T2, T3 BOOK box |
| Ninety Days (`ninety-days`) | the full ledger (5 rows + session list 1–12), Day 30 / Day 60 checkpoints, Day 90 review, sp-parallax photo band (img-11) | T1 + green pattern band, T2, T4 |
| Team Leads Circle (`team-leads-circle`) | 6 managers, 6 evenings × 2h over 12 weeks, run by Kai Hoffmann; dates; img-14 | T2, T1 header |
| Fees (`fees`) | full price table (6 rows), what's included, payment (two instalments for Ninety Days), cancellation (48h) and credit rule | T1 header + green band, T2; table rules section 8 |
| Coaches (`coaches`) | 6 named people (section 11), each as an editorial row (portrait 4:5 for Nora, Tomas, Ines — img-08/09/10; text-only rows for Kai, Amara, Rui with an ink initial chip) — not a 4-up team grid | T2, T1 header, T3 box per coach "Book with Tomas ↘" |
| Stories (`stories`) | 4 stories (Leila, Marcus, Ana, Owen) as long chapters, alternating paper/ink with seams; img-03, img-04, img-05, img-15 | T1 alternating seams, T2 |
| FAQ (`faq`) | 10 questions (core Details blocks), e.g. "Will my employer pay?", "Is this therapy?", "Can my boss see the notes?" | T2 |
| Contact (`contact`) | studio address, hours, how to reach Amara, travel note, **contact form slot** + mailto fallback; img-16 | T2, T3 box |
| Newsletter (`newsletter`) | standalone "The Monday Note" page on grey grain ground with hairline field (S1): what it is, cadence (every other Monday), last 3 subjects, **newsletter slot** | S1, T2 |
| Journal (`journal`, posts page, empty) + single, category, tag, archive, search, 404 | 6 demo posts (featured images img-11…img-15, img-02), categories "First weeks", "Hard conversations", "Delegation"; tags | T2 on archive header; single uses ink header + seam |

Standard pages map: home, about, news → `journal`, article → a demo post, category → "First weeks", tag → "one-to-ones", newsletter → `newsletter` (own page, not an alias), contact → `contact`. ≥9 reachable pages.

---

## 6. Palette (quiet)

| Role | Hex | Share | Source |
|---|---|---|---|
| Paper (ground) | #FDFDF7 | ~45% | T(a) paper #FDFDF7 (exact) |
| Ink (bands, hero panel, chips, body text) | #1C1C1B | ~33% | T(a) black #000000 lifted to the design-plan "ink" family (reason below) |
| Ink soft (secondary text, numbers, hairlines) | #3A3A38 | ~5% | design-plan hex #3A3A38 |
| Pale chip / coach panel | #F2F0E7 | ~10% | T(a) pale chip #F2F0E7 (exact) |
| Warm grey grain ground | #E7E4DD | ~4% | Secondary T(a) coalition ground #E7E4DD (exact) |
| Hairline field | #CBC8C2 | decoration | coalition hairline (exact) |
| Muted green accent | #347758 | ~3% (pattern band, focus, "you are here") | T(a) accent green #347758 (exact) |
| Text on ink | #FDFDF7 | — | T(a) |

- Change from the reference: pure black #000000 → **#1C1C1B** (+11% L). Reason: the design-plan row fixes palette "ink" (ink family, #3A3A38) and quiet energy; pure black next to grainy desaturated photos reads harsh. #1C1C1B on #FDFDF7 keeps the reference's maximum-contrast feel (contrast 16.9:1). Using #3A3A38 for the large bands was rejected: it softens the saw-tooth contrast (lesson: Tsumugi's diluted stone). #3A3A38 is kept for secondary text and numbers.
- Violet #7D57B3 (photo-only in the reference) is not used.
- **First-screen saturated cap: 8.4%** (min(30%, reference 8.4%)); target ≤6%. Green never as body text on paper below 4.5:1 (#347758 on #FDFDF7 = 5.3:1, allowed for links only if needed; default links are ink with underline).

## 7. Type (font_direction: sans)

- Latin headings/display: **Instrument Sans** (variable 400–700, OFL) — weight 400 for all display and H2 (light grotesque, T(b) "large light display, no bold"); 500 for H3/labels. Latin body: **Public Sans** (variable 300–700, OFL) 400; nav 500.
- CJK (gothic / sans direction, Noto Sans TC / JP — no Mincho/serif anywhere):
  - zh-TW headings: `"Instrument Sans", "Noto Sans TC", sans-serif` (bundled Noto Sans TC subset, weight 400/500).
  - ja headings: `"Instrument Sans", "Noto Sans JP", sans-serif` (bundled Noto Sans JP subset).
  - zh-TW body: `"Public Sans", "PingFang TC", "Heiti TC", "Microsoft JhengHei", sans-serif` (no bundled zh family, no Japanese font — repo rule).
  - ja body: `"Public Sans", "Hiragino Sans", "Hiragino Kaku Gothic ProN", "Yu Gothic", "Meiryo", sans-serif`.
  - CJK headings ×0.75 of Latin size; CJK body line-height 1.85; fr/de `hyphens:auto`.
- Loading: theme.json `fontFamilies` + `fontFace` (woff2 in `assets/fonts`, including Noto Sans TC / JP heading subsets) so editor and front end use the same files; style.css uses `:lang()` → copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and require it. All font files listed in theme-meta.json `fonts[].files` with license; family names in readme.txt. Use the Hokuto/Hada subset approach for CJK (the repo subset script is broken).
- Scale (theme.json fontSizes, rem):

| Slug | Size | Line-height | Use | Token |
|---|---|---|---|---|
| display | clamp(3.25rem, 6vw, 5.75rem) (92px at 1440) | 0.92 | hero H1 | T(b) hero 140/126 (0.9), scaled to the 45% panel |
| xxl | clamp(2.75rem, 5vw, 5rem) | 0.95 | CTA H2, inner H1 | T(b) H3 90/90 scaled |
| xl | clamp(2.25rem, 4vw, 4rem) | 1.0 | section H2 (stepped) | T(b) |
| chip | clamp(1.5rem, 2.6vw, 2.5rem) | 1 | T2 chips (40px desktop) | T(f) 40px |
| lg | 1.75rem | 1.3 | people quotes | — |
| h3 | 1.5rem | 1.3 | passages, ledger col 1 | — |
| md | 1.125rem | 1.67 | leads | — |
| base | 1rem | 1.6 (body 1.75 for long text) | body, letter-spacing 0.04em on nav/labels, 0.01em on body | T(b) 16px, 0.04em, 1.6 |
| sm | 0.875rem | 1.5 | stage chips, captions | — |

Max size 5.75rem ≥ 4.25rem. Headings letter-spacing -0.02em (display) / -0.01em (xl). No bold display weights.

## 8. Responsive rules

- **390px first screen**: no vertical text, no absolutely positioned labels or chips over the photo or over text; chip pairs wrap to two lines rather than overflow; the timeline is a horizontal scroll-snap row inside the band (page itself never scrolls horizontally).
- **Price table (`nori-prices`) at ≥782px**: spans the full 1320px container (`width:100%; table-layout:auto`), 3 columns: name 28% · included (auto) · price `white-space:nowrap; text-align:right; min-width:10ch; padding-left:24px`. Never clipped, no `overflow:hidden` on the wrapper. Prices like "€1,450 per person" stay on one line.
- **Any table < 782px** (`nori-prices`, `nori-ledger`, FAQ none): rows become stacked blocks: `thead` visually hidden, each `td` `display:block`, cell labels from `data-label` are not CSS `content:` text — instead each cell begins with a `<strong class="nori-cell-label">` inside the cell markup (editable). Price stays right-aligned on its own line.
- People rows, ink chapter 42/58, coach panel 5/7, journal 7/5 → single column below 782px, photo first. Seams keep 10 teeth at every width.
- Section padding: 150px desktop (T(c)) / 96px at 782–1099 / 64px mobile; gutter 60px / 32px / 20px.
- No horizontal overflow at 390 / 800 / 1280.

## 9. Scroll effects (sp-scroll; 3 effects + required parallax)

| Effect (sp-*) | Where | Source on reference | Trigger / time / easing on reference | Our values |
|---|---|---|---|---|
| `sp-reveal sp-reveal--up` (headline rise) | every section H2 below the fold on home (blocks 2, 3, 4, 6, 8, 9, 11) and inner page section H2s | keisosha headline mask-rise | GSAP ScrollTrigger enter ~85%, y 130→0, 1.2s expo.out | `--sp-dur:1.2s; --sp-dist:24px; --sp-ease:cubic-bezier(.16,1,.3,1)` (expo-out) set on `.nori-rise` headings |
| `sp-reveal sp-reveal--wipe` (band hand-off) | the img-06 photo wrapper inside the ink chapter (home block 4) and the photo in each Stories ink chapter; the clip is on the child (`figure`) | keisosha black band slides over the previous section | ScrollTrigger, 1.2s expo.inOut | built-in wipe 1.1s `cubic-bezier(.77,0,.175,1)` (≈ expo.inOut) |
| `sp-stagger` + `sp-reveal--up` (text fades) | home people rows (block 3), journal list rows (block 10), Coaches rows, Who-she-sees rows | keisosha section text fade-in | ScrollTrigger, 0.8s power2.out | default 0.8s, 0.12s step; `--sp-ease:cubic-bezier(.33,1,.68,1)` (power2.out) on these lists |

- Hero: no `sp-reveal` (CSS-only load keyframes, see section 2 note). Not on forms, price table, ledger, legal text, or the timeline scroller children.
- Smooth scrolling (Lenis) is not reproduced (not allowed).
- Reveal count on home ≤ 60% of blocks (7 headlines + 2 lists ≈ fine; the lists count as containers).

## 10. Images (16, one STYLE)

STYLE (identical for every image): `documentary 35mm film photograph, visible fine film grain, slightly desaturated muted colour grade, soft natural window light, bright airy exposure, modern international offices, shop back rooms, hospital corridors and quiet meeting rooms with pale walls and light wood tables, diverse adults aged 28-55 in plain everyday workwear, candid unposed moments, shallow depth of field with out-of-focus foreground shoulders or objects, no text, no logos, no brand marks, no readable screens, no readable handwriting`

| id | Subject / composition | Where (page · block) | Home? |
|---|---|---|---|
| img-01 | Coach (woman, late 40s, grey sweater) and a newly promoted manager (man, early 30s) at a small round table by a window, open notebook between them; the manager's team out of focus at desks behind; one blurred shoulder in the near-left foreground; landscape 3:2, pair right of centre, faces in the upper 60% | home hero (parallax) | ✔ |
| img-02 | Close-up: open notebook with illegible pencil notes and two hands, one holding a pen, a coffee cup edge blurred; portrait 4:5 | home intro; Journal post 6 | ✔ |
| img-03 | Leila: young woman engineering manager standing by a whiteboard with blurred sticky notes, looking at a colleague off-frame; portrait 4:5 | home people row 1; Stories ch.1 | ✔ |
| img-04 | Marcus: store manager (man, 40s) in a shop back room with boxes, talking with a staff member whose shoulder is blurred; 4:5 | home people row 2; Stories ch.2 | ✔ |
| img-05 | Ana: nurse unit lead (woman, 30s, scrubs) in a hospital break area holding a mug, colleague blurred; 4:5 | home people row 3; Stories ch.3 | ✔ |
| img-06 | Two people across a small table, hands and notebooks, coffee cups, faces partly cropped; portrait 3:4 | home ink chapter (wipe); First conversation page | ✔ |
| img-07 | The studio room wide: two chairs, small round table, tall window, plants, empty; landscape 16:9 | home "The room" parallax band | ✔ |
| img-08 | Nora Lindh portrait, half body, by a window, calm expression; 4:5 | home coach panel; About; Coaches | ✔ |
| img-09 | Tomas Achebe portrait (man, 40s), half body, meeting room wall; 4:5 | Coaches | |
| img-10 | Ines Marchetti portrait (woman, 50s), half body; 4:5 | Coaches | |
| img-11 | A new manager leading a team meeting of six around a table, from behind a blurred shoulder; 3:2 | home journal row 1 (post: "Your first team meeting"); Ninety Days parallax band | ✔ |
| img-12 | Walking one-to-one: two colleagues walking outside an office building, side view; 3:2 | home journal row 2 (post: "One-to-ones that aren't status updates"); Fees header aside | ✔ |
| img-13 | Manager alone at a laptop late afternoon, writing, screen not readable, window light; 3:2 | home journal row 3 (post: "Writing feedback you can say out loud") | ✔ |
| img-14 | Team Leads Circle: six managers on chairs in a loose circle in a bright room; 3:2 | Team Leads Circle header; Journal post 4 | |
| img-15 | Owen: warehouse shift lead (man, 30s, hi-vis vest) talking with two workers among shelves; 4:5 | Stories ch.4; Journal post 5 | |
| img-16 | Studio doorway from the street: open door, stairs, plant, morning light; 4:5 | About; Contact | |

16 images. Same page never repeats one image. Each ≤300 KB, ≤2000px, webp, no cut-outs. Review each with Read: no text, no logos, no broken faces or hands, grain and desaturation consistent; regenerate otherwise.

## 11. Fixed facts (whole site, all five languages identical numbers)

- **Name**: Nori Leadership. **Founded**: 2019. **Founder**: Nora Lindh — operations manager who ran her first team of nine at 29; that team called her "Nori". Coaching since 2016.
- **Studio**: North Lane 14, second floor, Riverside, Haverton (fictional, internationally neutral). Sessions in the studio or by video.
- **Email**: hello@nori-leadership.example. Replies within two working days.
- **Hours**: Mon–Thu 08:00–18:00, Fri 08:00–13:00; evening video sessions Tue & Thu 19:00–21:00; closed weekends and public holidays.
- **People (6)**: Nora Lindh (founder, lead coach) · Tomas Achebe (associate coach, engineering and product managers) · Ines Marchetti (associate coach, healthcare and retail team leads) · Kai Hoffmann (facilitator, Team Leads Circle) · Amara Diallo (client care and scheduling — confirms every booking) · Rui Costa (editor, The Monday Note and reading lists).
- **Prices (EUR, VAT included)** — 6 items:
  1. First conversation — 90 minutes, one real problem, written notes within 48 hours — **€180** (credited to Ninety Days if you continue within 30 days)
  2. Ninety Days — 12 × 60-minute sessions over 90 days, notes after every session, email between sessions — **€2,400** (or 2 × €1,200)
  3. Ninety Days with team pulse — as Ninety Days plus two anonymous team pulse conversations (Day 30 and Day 80) — **€3,100**
  4. Single session — 60 minutes, for alumni or one specific conversation — **€220**
  5. Team Leads Circle — 6 managers, 6 evenings × 2 hours over 12 weeks — **€1,450 per person**
  6. Day 180 check-in — 75 minutes, for alumni — **€260**
  Home shows 1, 2, 3, 5. Cancellation: free up to 48 hours before a session.
- **Stories (4, no outcome claims or percentages)**: Leila — engineering manager, team of seven, promoted from inside the team (from friend to manager) · Marcus — store manager, fourteen staff, inherited a team with an old conflict · Ana — nurse unit lead, rota and night shifts, her first difficult conversation · Owen — warehouse shift lead, twenty-two people, learning to delegate without vanishing (Stories page only).
- **Process**: book (form or email) → Amara confirms within two working days → 90-minute first conversation (studio or video) → written notes within 48 hours → you decide (Ninety Days, a single session, or nothing) → Ninety Days.
- **Timeline / ledger (90 days)**:
  - Weeks 1–2 · Learning your team — map who is on it, run your first one-to-ones · bring: your team list · sessions 1–2
  - Weeks 3–4 · Saying the hard thing — feedback you can say out loud · bring: one conversation you are avoiding · sessions 3–4, Day 30 checkpoint
  - Weeks 5–8 · Delegating without vanishing · bring: your calendar for one week · sessions 5–8, Day 60 checkpoint
  - Weeks 9–12 · Running the room — team meeting, working with your own manager · bring: last meeting's agenda · sessions 9–11
  - Day 90 · Your own review — a written review of what changed and what's next · bring: your notebook · session 12
- Hero timeline labels: Week 1 First conversation · Week 2 Your first one-to-ones · Day 30 The difficult conversation · Day 60 Delegating without vanishing · Day 90 Your own review.
- Newsletter: "The Monday Note", every other Monday, one practice per letter, no tracking promises.
- brand.md must also carry a "day" paragraph (a coaching day at the studio: 08:00 first session … 18:00 notes written) with the English word "day".

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)

- Copy `pipeline/assets/forms/shippress-forms.php` unchanged → `inc/shippress-forms.php`; its CSS and editor JS unchanged → `assets/`; `require_once` in functions.php. The slot is a PHP island inside literal block markup (pattern_source.py must pass).
- **Contact page** (`contact`): `shippress_form_slot( kind=contact )` in the right column after the address/hours text; fallback = buffered existing mailto button (outlined corner-arrow box) "Write to Amara ↘" → `mailto:hello@nori-leadership.example?subject=…` (translated subject `contact_mail_subject`). Never links back to /contact/.
- **First conversation page** (booking): same contact slot below the "what to bring" passage, on paper (not inside the ink chapter); fallback mailto button "Ask for a first conversation ↘", subject "First conversation".
- **Newsletter page** (standalone, `newsletter`) + **home block 10** + **footer**: `shippress_form_slot( kind=newsletter, email=hello@nori-leadership.example, label=forms_email, submit=forms_subscribe, notice=forms_mail_notice, subject=forms_mail_subject )`. Email (required) + submit always visible without plugins. Selection: MailPoet (explicit ID) → MC4WP; CF7/WPForms only via an explicit dedicated newsletter ID (`shippress_form_id`). No plugin → native mailto POST with the notice "Opens your email app. Send the request to subscribe; you are not subscribed yet."
- **Fields**: contact (supplied by CF7/WPForms) — name, email, message (textarea), "What's going on?" select (New in the role / Inherited a team / Team Leads Circle / Other), consent checkbox; newsletter — email only.
- **Tokens** (style.css maps theme.json presets to `--sp-form-*`):
  - Paper/pale: `--sp-form-accent: var(--wp--preset--color--ink)` (#1C1C1B), `--sp-form-on-accent: #FDFDF7`, `--sp-form-radius: 0`, `--sp-form-focus: #347758` (2px outline + 2px offset), `--sp-form-surface: #FDFDF7`, `--sp-form-text: #1C1C1B`, input border 1px #1C1C1B (submit = the outlined corner-arrow box look: 1px ink outline, fills ink on hover).
  - Ink footer: `--sp-form-surface: #FDFDF7`, `--sp-form-text: #1C1C1B`, labels inherit #FDFDF7, `--sp-form-accent: #FDFDF7`, `--sp-form-on-accent: #1C1C1B`, `--sp-form-focus: #8FC4A8`.
  - Error: text and 1px border #9B2C2C on light, #F2B8B5 on ink. Success: #347758 on light, #A9D8BF on ink. Same for CF7, WPForms, MailPoet, MC4WP (and Jetpack) scoped classes; no global `input`/`form` selectors.
- **i18n** (semantic keys in inc/i18n/en.php first, extract with `L10N_SEMANTIC=1`): `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_mail_label`, `contact_mail_subject`, `booking_mail_label`, `booking_mail_subject` — localised (not literal) in en, zh-TW, ja, fr, de, including dynamic block attributes.
- No `sp-reveal` on any form or its wrapper; no form in the home first screen (the first form is home block 10).

## 13. Parallax (required)

| Where | Layer | Foreground | `--sp-par` | Reference motion |
|---|---|---|---|---|
| Home hero right column | `figure.nori-hero__photo.sp-parallax > img` (img-01) | none in the layer; H1 is on the panel, timeline teeth are a sibling above it | 7% desktop, 5% ≤781px | keisosha: the photo stays while the sawtooth band slides over it — our photo drifts under the fixed teeth, so the teeth appear to slide over the image |
| Home block 5 "The room" | Cover `.sp-parallax`, background `.wp-block-cover__image-background` (img-07) | chip pair + caption box (not in the layer) | 10% desktop, 6% mobile | keisosha band hand-off over full-bleed imagery |
| Home block 2 intro + Newsletter header | `.sp-parallax__layer` = the concentric hairline SVG | text and img-02 | 6% | coalition hairline field slow drift (scroll linked, linear) |
| Ninety Days page | Cover parallax with img-11 | caption | 10% / 6% | same as "The room" |

Must pass `check-parallax.mjs` (shift ≥6px desktop and mobile, ≤1px with reduced motion). Text is never inside a moving layer.

## 14. Similarity target (≈80%) — similarity table

| Dimension | Reference value (token) | Nori Leadership value |
|---|---|---|
| Paper ground | #FDFDF7 T(a) | #FDFDF7 |
| Ink bands | #000000, ~35% T(a) | #1C1C1B (+11% L, design-plan ink), ~33% |
| Pale chip | #F2F0E7 T(a) | #F2F0E7 |
| Accent | green #347758 pattern band ~4% T(a) | #347758 pattern band + focus, ~3% |
| First-screen saturation | 8.4% T(a) | ≤6% (cap 8.4%) |
| Display type | neue-haas-grotesk-display 400, 140/126 T(b) | Instrument Sans 400, 92/85 (0.92) in a 45% panel |
| Secondary display | 90/90 T(b) | 5rem/0.95 (CTA, inner H1) |
| Section label | 40px chips T(b)(f) | 40px chips (2.5rem) |
| Nav | 20px uppercase grotesque T(b) | 15px uppercase Public Sans 500 |
| Body | 16px, 0.04em, lh ~1.6 T(b) | 16px Public Sans, 0.01em body / 0.04em labels, lh 1.6–1.75 |
| Weight | light display, no bold T(b) | 400 display, 500 max |
| Gutter | 60px T(c) | 60px |
| Header | 56px fixed T(c) | 64px sticky |
| Section padding | ~150px T(c) | 150px |
| Label → headline | 70px T(c) | 70px |
| Message band split | 42% / 58% T(c) | 42 / 58 (home block 4) |
| Radius / shadow | 0 / none T(d) | 0 / none |
| Contact button | 1px outline 130×40 + corner arrow T(d) | 1px outline, ≥130×40, corner-arrow SVG |
| Chip padding / height | 5px pale, 9px 10px ink, 58px T(d) | 9px 10px both, 58px |
| Photo | documentary, desaturated, grain, 1.6:1 full bleed T(e) | documentary film grain, desaturated; 1.24:1 split right 55% (planned composition) |
| Foreground blur | listeners' shoulders blurred T(e) | blurred shoulder + blurred team in img-01 |
| Sawtooth | right triangles ~150×150, flat T(f) | right triangles 144×108 at 1440, flat ink, 10 across |
| Pattern band | green/black triangles 100px T(f) | #347758/#1C1C1B triangles 96px |
| Split header | 4 + logo + 3 + box T(f) | 3 + wordmark + 3 + box |
| Headline motion | mask y 130→0, 1.2s expo.out T(g) | sp-reveal--up 24px, 1.2s cubic-bezier(.16,1,.3,1); hero CSS keyframes |
| Band motion | slide-up hand-off, expo.inOut 1.2s T(g) | sp-reveal--wipe 1.1s cubic-bezier(.77,0,.175,1) + photo parallax under the teeth |
| Fades | 0.8s power2.out T(g) | sp-reveal--up 0.8s cubic-bezier(.33,1,.68,1), 0.12s stagger |
| Grain ground (secondary) | #E7E4DD + #CBC8C2 hairline field, coalition | #E7E4DD + #CBC8C2 48 concentric circles, 6% parallax |

Photos, copy and logos are all our own; no reference images, text or logotype are copied.

## 15. Home acceptance checklist

- [ ] Hero is exactly split-photo-right / on-solid-panel / timeline: photo right 55% edge to edge, H1 on a solid ink panel left 45%, sawtooth ink timeline band at the foot overlapping the photo by one tooth height; no text on the photo; no full-bleed overlay hero.
- [ ] All 6 KV items visible at 1440×900 (photo with blurred foreground, light stepped H1, sawtooth with 5 stage labels, split header + BOOK box, chip pair).
- [ ] Teeth are flat right triangles (vertical edge + hypotenuse), ≥100px wide on desktop, full contrast ink/paper, 10 across, full bleed — in hero, block 4 (up and down), block 11.
- [ ] Every section after the hero opens with a 40px two-tone chip pair (pale + ink chip; on-ink variant on ink bands).
- [ ] Green triangle pattern band present once (block 7); green elsewhere only as tiny accent/focus.
- [ ] People rows are editorial rows (portrait / text / quote), not cards; no tiles or cards before the journal.
- [ ] 90-day ledger is a real table matching section 11; prices table 4 rows matching section 11; ≥782px full width with nowrap right-aligned price column; both stack on mobile.
- [ ] ≥8 photos on home (spec: 11), none repeated; ≥250 English words and ≥3 narrative paragraphs.
- [ ] `sp-parallax` on hero photo, "The room" cover and the hairline field; `check-parallax.mjs` passes; zero `sp-reveal` inside the hero; no reveal on forms/tables.
- [ ] Hero load keyframes only under `html.sp-js:not(.sp-no-motion)` + reduced-motion no-preference; `?sp-static` shows the final state.
- [ ] Newsletter slot in home block 10 and footer: email + submit visible without plugins; no form in the first screen.
- [ ] First-screen saturated share ≤8.4% (`check-first-screen.py`); fonts Instrument Sans / Public Sans + Noto Sans TC/JP heading subsets via theme.json fontFace, same in editor.
- [ ] 390px: no vertical text, no absolutely positioned labels over photo or text, timeline scroller only, no horizontal page overflow; `auto-gates.mjs … 1 1` pass.
