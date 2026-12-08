# Narau Academy — Design spec (stage 1)

Row b53-1 · business · education-classes · track course · palette slate (quiet) · font_direction **sans** · IMAGERY **photo**.
Main reference: https://www.i.kyoto-u.ac.jp/ (Kyoto-u informatics). Secondary: https://piic.co.jp/ (Piic). All numbers marked `tok(x)` come from `brand/reference-tokens.md` section (x). Photos and copy are our own; no reference asset, text or logo is copied.

Product in one line: a six-week instructional design certificate for corporate learning teams who still ship courses no one finishes. Teams (2–4 people from one company) bring one real course, rebuild it in public critiques, and leave with a pilot and a certificate.

---

## 1. Borrowed signature techniques (obvious at a glance; never "softened")

### T1. Course-map constellation (Kyoto-u first screen + "About", https://www.i.kyoto-u.ac.jp/ , `ref/kyoto-first.png`, `ref/scroll-kyoto-2800.png`)
- **Reference:** behind the hero and the About ring, a field of 8–14 dots (4–8 px, primary 40–60 % opacity) joined by 1 px straight hairlines (primary 25 %), drifting slowly; it spills off the right edge and down behind the section below.
- **Home:** H1 (behind the photo strip's right half and the panel, bleeding down 120 px into the info bar row) and H2 (right column, full figure). One inline SVG per placement, `viewBox 0 0 1200 640`: **11 nodes**, 4 of which are larger (8 px) and carry outlined module chips **Brief · Practice · Critique · Transfer** (chip: 11 px Public Sans, letter-spacing .02em, r99, 1 px #A9B8C1, white fill, slate text — tok(b) chips, tok(d) chips). Dots #4F6370 at 50 %, lines #4F6370 at 25 % 1 px; three dots #A9B8C1. One dot only in amber #B7793F (the "you are here" node, 6 px).
- **Do not soften:** the field must be visible at first glance (not < 15 % opacity), must cross behind the photo strip edge, and must reach the viewport's right edge. No curves, no gradients, no icons on nodes.
- **Inner pages:** About (head band, right), Certificate (behind the week index), Modules (head band), Facilitators (behind the intro, smaller 7-node version), Reserve a cohort (behind the confirmation band). Same SVG file (`assets/img/course-map.svg`), different crop via `object-position`.

### T2. Side-index sheet (Kyoto-u News sheet, `ref/scroll-kyoto-1400.png`)
- **Reference:** a white sheet, radius 18.5 px, inset ~24 px from the viewport on a pale ground; left column ~230 px with a large Latin word ("News", ~40 px, brand colour, weight 400), a 5 px dot + sub-label, and a vertical category list; right column of ruled rows: date (11–12 px, brand colour, bold) · outlined pill chip · title, rows separated by 1 px hairlines, ~100 px row rhythm.
- **Home H3 "Six weeks":** the certificate timeline as ruled rows (page_structure process-timeline expressed as rows, NOT a vertical line). White sheet `border-radius:18px`, margin-inline 24 px at ≥1280 (sheet nearly full width like the reference), inner padding 100 px 115 px (tok(c)). Grid `230px 1fr`, gap 80 px. Left (sticky `top: 96px` at ≥1024): word **"Six weeks"** Figtree 400 2.5rem #4F6370; dot sub-label (5 px #4F6370 dot + "The certificate, week by week" 0.8125rem); vertical index: Week 1 … Week 6 links (0.875rem, 2.6 line rhythm) anchoring to rows. Right: 6 rows, each `grid-template-columns: 88px 120px 1fr 28px`, padding 30 px 0, 1 px #CBD5DB top border: **"Week 1"** (Public Sans 0.8125rem 700 #4F6370) · outlined pill (r99, 1 px #4F6370, 0.6875rem, padding 4/12, e.g. "Brief") · title (1.0625rem 500) + one line (0.9375rem #55646E) · 22 px outline round chevron (1 px #4F6370 circle, 1.5 px arrow).
- **Do not soften:** the sheet must be white on the #F3F5F7 ground with its 18 px radius visible on all four corners; the left word must be large and slate; pills must be outlined (never filled); hairlines between every row.
- **Inner pages:** Certificate (the full week sheet, 6 rows with two lines each), Notes (posts index as dated rows: date · category pill · title · chevron), Fees (fee rows on a sheet; price column right), FAQ (question rows), Studio critiques (critique calendar rows).

### T3. Round-thumbnail module list (Kyoto-u Courses, `ref/scroll-kyoto-3600.png`)
- **Reference:** two columns, gap ~80 px, rows ~70 px with 1 px hairlines, each row: 52–56 px circular photo · title · short line · outline round chevron at the right.
- **Home H4 "Modules":** 6 rows, 2 columns × 3 at ≥782 (1 column on mobile), column gap 80 px, row min-height 88 px, 1 px #CBD5DB top and bottom. Row: **56 px circle** photo (`border-radius:50%`, `object-fit:cover`) · title (Figtree 1.0625rem 600) + one line (0.875rem #55646E) · 22 px outline chevron. Section word "Modules" left above, with dot sub-label.
- **Do not soften:** circles stay 56 px (not squares, not 80 px cards), photos are real (no icons), hairlines visible.
- **Inner pages:** Modules (each of 6 modules as a larger row: 72 px circle, 3 lines), Facilitators (7 people as round-thumb rows, 64 px circles), Team stories (3 stories as index rows above the long stories), About (four "what we believe" rows reuse the row without photo but with chip).

### T4 (support, not counted). Half-flood chapter (Piic, https://piic.co.jp/ , `ref/scroll-piic-1800.png`, `ref/scroll-piic-2700.png`)
- Solid #4F6370 panel covering the left 50 % of the section (height 560 px at 1440), outlined "01" pill (40 × 24 px, 1 px white, r99, 0.75rem) + Figtree title 2.25rem white + 2 lines; a photo window (ratio 4:3, width 44 % of container, radius 14 px tok(d) cards) floats over the seam, its left edge 8 % inside the panel. Chapter 02 mirrors (panel right, photo crossing to the left). Used on home H5 and on Studio critiques + About.

### Continuation into inner pages (summary; each of T1–T3 on ≥4 inner pages)
| Page | T1 constellation | T2 side-index sheet | T3 round-thumb rows | T4 half-flood |
|---|---|---|---|---|
| About | ✓ head | — | ✓ beliefs rows | ✓ one chapter |
| Certificate | ✓ behind index | ✓ full week sheet | — | — |
| Modules | ✓ head | — | ✓ 6 large rows | — |
| Studio critiques | — | ✓ critique calendar | — | ✓ chapter pair |
| Fees | — | ✓ fee sheet | — | — |
| Facilitators | ✓ small | — | ✓ 7 people | — |
| Team stories | — | — | ✓ story index | — |
| Notes | — | ✓ dated rows | — | — |
| FAQ | — | ✓ question rows | — | — |
| Reserve a cohort | ✓ confirmation band | — | — | — |

---

## 2. Key visual concept

**(1) Reference first screen, story and signature motion.** Kyoto-u draws, on a pale lavender ground (#F6F7FC), a lab photograph (small wheeled robot, monitor, keyboard) in a window tilted about −3° at top-left (~24 % → 42 % of the width), and at its right edge the school name stacked on three solid indigo label strips, the first line smaller and lighter. Behind them a constellation of nodes and hairlines spreads to the right edge and down behind the "Pickup News" row of white r14 cards with a progress line and two round arrows. Story: *informatics connects people, society and information — separate points become one network.* Signature motion: the constellation drifts; cards slide in a draggable row; strips and photos fade in with a small rise; photos zoom out from 1.2.

**(2) Our transformation (same composition idea, same image type, our industry).** A corporate learning team's courses are loose points; the certificate joins them into one course map. On a pale cool slate ground, a **horizontal strip of three high-key photographs** — a syllabus spread across a long table (img-01), a storyboard being marked up with pencils (img-02), a team critique at a wall of pinned screens (img-03) — runs edge to edge and drifts slowly sideways (the reference's sliding card row + the lab-bench "work in progress" photo). A **solid slate panel** overlapping the strip's lower left holds the academy name and headline in white, its eyebrow on a lighter slate strip above (the reference's stacked label strips, merged into one panel per hero_text on-solid-panel). Behind both, the **course-map constellation** with four module chips drifts at a different speed (parallax). Under the strip an **info bar** — 6 weeks · 5 critiques · 12 teams per cohort · next cohort 9 Feb 2027 — with a thin progress line and one slate pill "Reserve a cohort" (the reference's progress line + round arrows + pill). Story: *your team's scattered modules become one course people finish.* Image type stays real documentary photography (reference is photographic), high-key.

**(3) KV checklist (all six are implemented and visible in the first screen at 1440 × 900 and at 390 × 844).**
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Lab photo window (work-in-progress bench) | Strip of three high-key photos: syllabus on long table / storyboard markup / wall critique; each 1.6:1, 8 px gaps, radius 14, strip duplicated for the loop | Starts 24 px under the header, full viewport width, height 46 vh (min 360, max 440 px) at desktop; 240 px on mobile | `sp-marquee` 80 s linear, pauses on hover; static under reduced motion / `?sp-static` | img-01, img-02, img-03 |
| 2 | Three stacked solid indigo label strips with the name | Solid slate panel #4F6370 (width 560 px, padding 40/44) with eyebrow strip #6E8290 "Narau Academy · Instructional design certificate", H1 white, one line of body white 86 % | Overlaps the strip: left 80 px, top = strip bottom − 160 px at 1440; on mobile in flow below the strip, overlapping it by 32 px, full width minus 20 px | None (hero: no reveal) | — |
| 3 | Constellation of nodes and hairlines | Course-map SVG with 11 nodes and 4 chips (Brief, Practice, Critique, Transfer) + one amber node | `.sp-parallax__layer` behind strip and panel; right 55 % of the hero, bleeding to the right edge and 120 px below the strip | `sp-parallax` `--sp-par: 10%` (mobile 6 %) | course-map.svg (vector, not a photo) |
| 4 | "Pickup News" row + progress line + round arrows | Info bar: 4 cells (6 weeks / 5 critiques / 12 teams per cohort / Next cohort 9 Feb 2027) with 1 px #CBD5DB dividers, a 2 px progress line (#CBD5DB track, #4F6370 fill = 1/6) above it | Directly under the strip/panel, inside the 1210 px container, white sheet r18, height 112 px | None | — |
| 5 | Solid indigo pill with small white arrow circle | Slate pill "Reserve a cohort" (height 46 px, r44, padding 11/15/11/18.5, 14 px white disc with slate arrow) | Right end of the info bar; also in header (compact) | Hover 0.3 s cubic-bezier(.23,1,.32,1): disc slides 3 px right | — |
| 6 | Pale cool ground + white sheets | Ground #F3F5F7, white r18 info-bar sheet | Whole first screen | None | — |

Do NOT write "adapted, not copied" to drop the scene: the syllabus/storyboard/critique strip, the slate name panel and the drifting course map are the KV and must all appear above the fold.

---

## 3. First-screen composition

**hero_composition = strip · hero_text = on-solid-panel · hero_footer = info-bar · hero_fingerprint = strip/on-solid-panel/info-bar**

- **strip:** the photos are a horizontal band (not full-bleed, not a single framed image): three 1.6:1 frames in a row with 8 px gaps, edge to edge across the viewport, height 46 vh (360–440 px). Ground shows above (24 px) and below; it is clearly a *strip* (the hero category framed-window: each frame has radius 14 px and a 6 px white border like the reference's white-framed photo). The strip markup is a `sp-marquee` track; frames are `<figure><img></figure>`, no text inside photos.
- **on-solid-panel:** all hero text sits on the solid slate panel, never directly on a photo. Panel: #4F6370, radius 0 except bottom-right 18 px; eyebrow strip on top (#6E8290, white 0.8125rem 600, padding 4/8, tok(f) label strips); H1 Figtree 500 clamp(2.75rem, 4.6vw, 4.25rem)/1.08 white, max 3 lines: "Courses your people actually finish."; body Public Sans 1rem/1.7 white 86 %: "A six-week certificate for corporate learning teams. Bring one real course; rebuild it in five critiques; leave with a pilot." Panel overlaps the strip's lower-left by 160 px (desktop).
- **info-bar:** white r18 sheet, 4 cells + pill as §2 #4; Figtree 1.75rem 600 numbers, Public Sans 0.75rem labels .02em. On mobile: 2 × 2 cells, pill full width beneath.
- Header (118 px at top, tok(c)): logo left, **centered nav** (row nav = centered: Certificate · Modules · Critiques · Fees · Facilitators · Notes), right: language switch + compact pill. After scroll: 64 px sticky white bar with soft shadow.
- Above the fold at 1440 × 900: header, full strip, panel, info bar, top of constellation. No table, form or search in the first screen.

---

## 4. Home blocks (order fixed; patterns `front-*.php`)

| # | Block | Purpose | Layout / photo | Copy weight |
|---|---|---|---|---|
| H1 | Hero strip | KV | §3; img-01/02/03 in the strip; constellation parallax | H1 + 1 sentence + info bar |
| H2 | Course map intro | Problem + promise | 2 columns 5/7: left a **tilted photo window** (−3°, 6 px white frame, ratio 1.28:1 tok(e)) img-04 (an unfinished e-learning module on a laptop, completion chart on a printed page) above 3 paragraphs; right the large constellation figure with the 4 chips | 3 paragraphs, ~170 words |
| H3 | Six weeks (T2 sheet) | Certificate timeline | white sheet, side index + 6 ruled rows; no photo | 6 × (title + 1 line) |
| H4 | Modules (T3) | What you practise | 2 × 3 round-thumb rows; img-05…img-10 as 56 px circles | 6 × (title + 1 line) |
| H5 | Chapters 01 / 02 (T4) | Project + critique | half-flood pair; 01 panel left + img-11 window; 02 panel right + img-12 window (`sp-reveal--zoom`) | 2 × (title + 2 lines) |
| H6 | Full-width parallax band | Breathing photo | full-bleed 520 px band, img-13 (cohort teams working at long tables, seen from a gallery) as `sp-parallax` background, a white r18 caption card bottom-left with one sentence + "Team stories" link | 1 sentence |
| H7 | Facilitators in one line | People | left: one group photo img-14 (4:3, r14); right: 7 names as hairline rows "Name — role" (no portraits grid) | 7 lines + 1 sentence |
| H8 | Fees at a glance | Price clarity | white sheet with 4 fee rows (T2 row style; price right, nowrap) + link to Fees | 4 rows |
| H9 | Notes + subscribe | Journal + newsletter | left 3 dated rows (date · pill · title · chevron); right a white card with `shippress_form_slot` newsletter (no reveal) | 3 titles + 1 sentence |
| H10 | Reserve a cohort band | Single CTA | solid #2B3A44 band, Figtree 2.5rem white "Reserve a place for your team in the February cohort.", one pill (white with slate text) + small line "Or write to cohorts@narau-academy.example"; small constellation at right (white 20 %) | 1 headline + 1 line |
| — | Footer | | #2B3A44 continued, 4 columns (address, hours, menu, newsletter link) | |

Home photo positions: img-01, 02, 03 (H1), 04 (H2), 05–10 (H4, six circles), 11, 12 (H5), 13 (H6), 14 (H7) = **14 positions, 14 distinct images**.

### 4.1 Narrative paragraphs (H2 draft; implementer may polish, facts fixed)
1. "Most corporate courses are finished by the people who built them and almost nobody else. The slides are accurate, the quiz is compliant, and the completion report still stops at module two."
2. "Narau Academy is a six-week certificate for the teams who make those courses. You arrive as a team of two to four with one real course from your company, and you rebuild it in the open: mapped to the work people actually do, tested with five critiques, piloted with real learners in week six."
3. "We have run cohorts since 2017 from a studio at Harbour Mill and online. Twelve teams per cohort, four cohorts a year, the same seven facilitators reading every draft."

### 4.2 Comparison with recent homes (structure must not repeat)
| Recent theme | Their order | Ours differs because |
|---|---|---|
| Todoke Workshops | full-bleed parallax hero + stats > frames > day hour-by-hour > why > formats mosaic > facilitators > booking band > journal | our hero is a photo strip + solid panel (not full-bleed); no hour-by-hour, no mosaic; timeline is a side-index sheet |
| Ondo Partners | split hero with sliding document strip > intro > two services > ledger > parallax band > weeks sticky-media > notes+subscribe > commission band | Ondo's strip is a vertical document slider inside a split; ours is a full-width marquee strip with overlapping panel; no sticky-media weeks (ours are ruled rows with sticky *index*); round-thumb module list and half-flood chapters do not exist there |
| Tenji Studio | hero > studio > work > materials > install > fees > people > brief > band > journal | no portfolio/work grid; people are one line each |
| Yobikomi Partners | hero > why > cycle > numbers > work > notes > request | no cycle diagram, no numbers block (figures live in the info bar only) |

---

## 5. Inner pages (12 + posts list + single; main menu 6 in centered nav, footer the rest)
1. **About** (`/about/`): story since 2017, constellation head (T1), "what we believe" 4 rows (T3 style, chips), one half-flood chapter (T4) about the Harbour Mill studio, img-15.
2. **Certificate** (`/certificate/`): full week sheet (T2) with constellation behind the index (T1); each week: deliverable, critique, hours (4–5 h/week); assessment and certificate criteria; img-02 head.
3. **Modules** (`/modules/`): 6 modules as large round-thumb rows (T3, 72 px), constellation head; img-05…img-10 reused here at 72 px (reuse across pages is allowed; no repeats within the page).
4. **Studio critiques** (`/critiques/`): how a critique runs (20-minute rounds, three readers), critique calendar rows (T2), chapter pair (T4) with img-12, img-16.
5. **Fees** (`/fees/`): fee sheet (T2) with all 6 fixed prices, what's included, invoices, refund rule; table rules §11.
6. **Facilitators** (`/facilitators/`): 7 people as round-thumb rows (T3, 64 px circles holding initials in Figtree 600 #4F6370 on #E4EAEE — no individual portraits, so the image count stays at 16), constellation (T1), img-14 head.
7. **Team stories** (`/stories/`): 3 stories, index rows (T3) then long form each with one photo (img-11, img-13, img-04).
8. **Reserve a cohort** (`/reserve/`, booking): cohort dates rows, what to prepare, `shippress_form_slot` contact form, constellation confirmation band (T1).
9. **FAQ** (`/faq/`): 10 question rows (T2).
10. **Contact** (`/contact/`): address, hours, map-free directions, `shippress_form_slot` contact, img-15.
11. **Newsletter** (`/newsletter/`): standalone subscribe page ("The Draft", monthly), form slot, last 3 issue rows, img-16.
12. **Notes** (`/notes/`, posts list, role posts, empty content) + **single** post template (dated rows on index = T2).
Legal: Privacy (footer). Standard pages map: home, about, news→/notes/, article→a post, category, tag, newsletter→/newsletter/, contact→/contact/.

---

## 6. Palette (reference relationships kept; key colour moved from Kyoto indigo to row slate)
| Token | Hex | Role | Share (first screen) | Source |
|---|---|---|---|---|
| base | #F3F5F7 | page ground | ~58 % | tok(a) ground #F6F7FC, −2 % L, hue moved to slate |
| sheet | #FFFFFF | sheets, info bar, cards | ~12 % | tok(a) sheet |
| ink | #1E272D | text | ~4 % | tok(a) ink #1A1A1C |
| primary | #4F6370 | panel, pill, section words, pills' outline | ~9 % | tok(a) primary role (#222389), row hex |
| primary-2 | #6E8290 | eyebrow strip on panel | ~1 % | tok(f) "first line lighter" |
| deep | #2B3A44 | close band, footer | 0 % (below fold) | tok(a) deep |
| tint-1 / 2 / 3 | #E4EAEE / #CBD5DB / #A9B8C1 | chips, hairlines, divider, light dots | ~3 % | tok(a) tint ladder |
| muted | #55646E | secondary text | — | derived |
| accent | #B7793F | one constellation node, link underline on hover, progress fill dot | < 1 % | tok(a) Narau mapping |
| photos | high-key | strip | ~13 % | — |
Reason for the hue change: the row fixes slate #4F6370 (quiet); Kyoto's saturated indigo is kept as a *role* (one deep colour used in solid blocks and pills). **First-screen saturation cap: ≤ 5 % (the reference's measured share; row rule min(30 %, ref)); scripts/check-first-screen.py hard limit 15 %.** Slate is below the 0.45 saturation threshold; only amber counts.
Contrast: white on #4F6370 = 6.2:1; #1E272D on #F3F5F7 ≥ 14:1; #55646E on #FFFFFF ≥ 6:1.

---

## 7. Type (font_direction: sans)
- Latin display: **Figtree** (400/500/600), Latin body: **Public Sans** (400/500/700). Both sans; no serif anywhere.
- Stacks: display `"Figtree", "Noto Sans TC", "Noto Sans JP", system-ui, sans-serif`; body `"Public Sans", system-ui, -apple-system, "Segoe UI", sans-serif`.
- zh-TW: `:root:lang(zh*)` display = `"Figtree", "Noto Sans TC", sans-serif` (bundled Noto Sans TC subset); body = `"Public Sans", "PingFang TC", "Microsoft JhengHei", sans-serif` (system, no bundled zh, no JP). ja: display `"Figtree", "Noto Sans JP", sans-serif`; body `"Public Sans", "Hiragino Sans", "Yu Gothic", "Meiryo", sans-serif`. CJK sizes ≈ 0.75 × Latin display, body line-height 1.85. fr/de: `hyphens:auto`.
- Load **only via theme.json `fontFamilies` + `fontFace`** (woff2 in assets/fonts, incl. Noto Sans TC / JP subsets), so the editor iframe and front end match; copy `shared/inc/editor-lang.php` to `inc/` and require it (style.css uses `:lang(`). List every file in theme-meta.json `fonts[].files` with license (OFL) and name families in readme.txt.
| Token | Size | Weight / LH / tracking | Source |
|---|---|---|---|
| xx-large (hero H1) | clamp(2.75rem, 4.6vw, **4.25rem**) | Figtree 500 / 1.08 / −0.01em | tok(b) hero 500 weight; enlarged to meet ≥4.25rem |
| x-large (close band, page titles) | clamp(2.25rem, 3.4vw, 3rem) | Figtree 500 / 1.15 | — |
| section word | 2.5rem (40 px) | Figtree 400 / 1.2, #4F6370, no uppercase | tok(b) display Latin word 40 px 400 |
| h3 | 1.375rem | Figtree 600 / 1.35 | — |
| body | 1rem (16 px) | Public Sans 400 / 1.8 | tok(b) body 1.8 LH (14.84 px scaled to 16) |
| small / chip / meta | 0.6875–0.8125rem | Public Sans 500 / 1.4 / .02em | tok(b) chips 11 px .02em |
| info-bar figure | 1.75rem | Figtree 600 / 1 | — |

---

## 8. Fixed facts (brand.md must match; identical in all five languages)
- **Name:** Narau Academy. **Founded:** 2017. **Location:** Harbour Mill, 3rd floor, 41 Canal Row, Alderport (fictional, international-neutral). Online sessions on the same schedule.
- **Hours:** office Mon–Thu 09:00–17:30, Fri 09:00–13:00 (CET). Live sessions Tue & Thu 15:00–17:00 CET. Critique days: Wednesdays of weeks 2–6.
- **Format:** 6 weeks · 5 critiques (weeks 2–6) · up to 12 teams per cohort · teams of 2–4 from one company · 4–5 hours per person per week · 4 cohorts per year: **9 Feb, 20 Apr, 14 Sep, 9 Nov 2027**. Next cohort: **9 February 2027** (applications close 19 Jan 2027).
- **Weeks (process):** W1 Brief — the performance problem and who must finish · W2 Map — course map, tasks before topics · W3 Practice — storyboard one practice activity · W4 Critique — mid-point studio critique of the whole map · W5 Build — production, accessibility, plain language · W6 Transfer — pilot with 8 real learners, read the data, present.
- **Modules (6):** Performance brief · Course mapping · Practice design · Feedback & assessment · Media & accessibility · Pilot & transfer.
- **Fees (6, EUR, excl. VAT):** Open session (90 min online, monthly) — Free · Individual seat — €1,450 · Team of four — €4,900 · Single course critique (outside a cohort) — €680 · Private cohort for one company (up to 16 people) — €19,500 · Certificate extension (join next cohort to finish) — €290.
- **People (7):** Ilse Varga — founder, programme lead · Daniel Osei — lead facilitator · Mei-Ling Hartmann — critique lead · Tomás Ribeiro — assessment design · Priya Nandakumar — media & accessibility · Jonas Lindqvist — cohort coordinator · Amara Okafor — alumni & pilots.
- **Team stories (3, fictional, no outcome guarantees or invented statistics):** a regional logistics company's onboarding course rebuilt from 40-minute videos into four task practices · a hospital pharmacy team's dosage-check refresher turned into case critiques · a cooperative bank's compliance course mapped to three real decisions tellers make.
- **Emails:** cohorts@narau-academy.example (reserve, newsletter), studio@narau-academy.example (contact). Phone +00 20 7000 4180 (fictional format).
- **Newsletter:** "The Draft", monthly, first Tuesday.

---

## 9. Scroll effects & parallax (`pipeline/scroll-effects-spec.md`; sp-scroll copied unchanged)
| Effect (sp-*) | Where | Source on reference | Trigger / time / easing (ours) |
|---|---|---|---|
| `sp-parallax` **(required)** ① | H1 hero: outer Group `sp-parallax`; moving layer `.sp-parallax__layer` = course-map SVG behind strip/panel. Foreground (panel text, info bar) is NOT in the layer | Kyoto-u constellation drift behind the hero | `--sp-par: 10%` desktop, `6%` at ≤781 px (kept on mobile); CSS scroll-driven, fallback IO + translate3d |
| `sp-parallax` ② | H6 full-width band: Cover background img-13 | Piic jarallax photo windows | `--sp-par: 12%` desktop, `8%` mobile; caption card stays static |
| `sp-marquee` | H1 photo strip (track duplicated once; `aria-hidden` on the clone) | Kyoto-u loop slider 24 s linear infinite | 80 s linear infinite (slower than ref because frames are large), pause on hover/focus; reduced motion → static |
| `sp-reveal--up` + `sp-stagger` | H3 sheet rows, H4 module rows, H7 name rows, H9 notes rows | Kyoto-u fadein (IO threshold 0, .75 s, delay .35/.7 s, cubic-bezier(.5,1,.89,1)) | `--sp-dist: 20px`, `--sp-dur: .75s`, stagger 90 ms, easing cubic-bezier(.5,1,.89,1) |
| `sp-reveal--zoom` | H5 chapter photo windows (on the `figure` wrapper, no clip-path on observed element) | Kyoto-u zoom-out (scale 1.2 → 1, threshold .5, delay .3 s) | `--sp-dur: .9s`, same easing |
Rules: **no reveal in the hero**, none on forms (H9 form card), fee rows or legal text; ≤ 60 % of home blocks have reveals; displacement ≤ 30 px; reduced motion / `?sp-static` / editor = final state; must pass `check-parallax.mjs` (desktop + mobile ≥ 6 px).

---

## 10. Images (16; one STYLE for all)
**Imagery: photo** (stage-a IMAGERY = photo → real high-key documentary photography; the main reference is photographic).

STYLE: `High-key documentary photograph, real location, bright soft daylight from large windows, clean whites and pale cool greys, pale ash wood, slate-blue and charcoal accents, natural low-saturation colour, gentle soft shadows, fine grain, 35mm lens, quiet unposed working moment in a modern international corporate training studio, diverse adult professionals in plain smart-casual clothes, paper printouts, sticky notes, storyboards and laptops with no legible text or numbers, no logos, no brands, no signage text, no watermark, no Japanese elements`

| id | Subject / composition | Ratio / px | Used on (★ = home) |
|---|---|---|---|
| img-01 | **KV strip 1:** a printed syllabus spread in a long row of A4 pages across a pale long table, two hands moving one page, slightly high angle | 1.6:1, 1600×1000 | ★ H1 strip; About head |
| img-02 | **KV strip 2:** storyboard sheets with sketched frames being marked up with pencils and sticky notes, top-down | 1.6:1, 1600×1000 | ★ H1 strip; Certificate head |
| img-03 | **KV strip 3:** team of four in a critique standing at a wall of pinned printed screens, one pointing, seen from behind-left | 1.6:1, 1600×1000 | ★ H1 strip; Studio critiques head |
| img-04 | Laptop with an unfinished e-learning slide (blurred), printed page with a simple bar chart, coffee, on a pale desk | 1.28:1, 1400×1094 | ★ H2 tilted window; Team stories (story 1) |
| img-05 | Two people writing a one-page brief at a table, close crop on hands and paper | 1:1, 900×900 | ★ H4 circle; Modules |
| img-06 | Course map of sticky notes and string on a whiteboard | 1:1, 900×900 | ★ H4 circle; Modules |
| img-07 | Learner trying a practice task on a tablet, facilitator watching | 1:1, 900×900 | ★ H4 circle; Modules |
| img-08 | Feedback sheet and rubric being annotated with a pen | 1:1, 900×900 | ★ H4 circle; Modules |
| img-09 | Person recording a short narration at a desk microphone, headphones | 1:1, 900×900 | ★ H4 circle; Modules |
| img-10 | Small pilot group of learners at laptops in a bright room | 1:1, 900×900 | ★ H4 circle; Modules |
| img-11 | Team at a long table rebuilding a course, laptops and printed map | 4:3, 1400×1050 | ★ H5 chapter 01; Team stories (story 2) |
| img-12 | Critique round: three readers with printouts around one presenter | 4:3, 1400×1050 | ★ H5 chapter 02; Studio critiques chapter |
| img-13 | Wide view from a mezzanine: several teams working at long tables in a bright studio | 2.6:1, 2000×770 | ★ H6 parallax band; Team stories (story 3) |
| img-14 | Seven facilitators (mixed ages and backgrounds) standing informally by a window with papers, waist-up group | 4:3, 1400×1050 | ★ H7; Facilitators head |
| img-15 | Studio entrance and reception corner of a converted mill, plants, daylight | 3:2, 1500×1000 | About chapter; Contact |
| img-16 | Desk with a printed newsletter draft, pen, cup of tea, window light | 3:2, 1500×1000 | Newsletter head; Studio critiques chapter 02 |
Rules: webp ≤ 300 KB, ≤ 2000 px, no cut-outs, no text/logos; same page never repeats an image; generate one at a time and inspect each.

---

## 11. Responsive rules
- **390 px first screen:** strip 240 px high (frames 1.6:1, marquee still runs), panel in normal flow below it (negative margin −32 px, full width minus 20 px), info bar 2 × 2 + full-width pill. **No vertical text, no absolutely positioned labels over text**, chips in the constellation hidden < 600 px (only dots/lines remain, behind nothing textual — the SVG sits under the strip only).
- Side-index sheet: < 1024 px the left column stacks above, not sticky; week index becomes a horizontal chip row (wraps, no horizontal scroll). Rows become 2 lines: "Week 1 · pill" then title.
- Round-thumb rows: 1 column < 782 px.
- Half-flood: < 782 px panel full width, photo below with −40 px overlap, no mirroring.
- **Fee table / fee sheet at ≥ 782 px must be full container width**; price column `white-space:nowrap; text-align:right`, min 9ch, never clipped (tested at 800 and 1280). **Every table stacks on mobile** (< 782 px: each row becomes a block, label above value).
- No horizontal overflow at 390 / 1280 (marquee track is inside `overflow:hidden`).

---

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)
- Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, its CSS and editor JS unchanged to `assets/`; require in functions.php. Each form is its own dynamic block; **never in a first screen; never `sp-reveal`**.
- **Reserve a cohort** (after the cohort-date rows) and **Contact** (after address/hours): `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`; `$fallback` = `ob_start()`-buffered literal button: Reserve → "Write to the cohort desk" → `mailto:cohorts@narau-academy.example?subject=<forms_contact_subject>`; Contact → "Write to the studio" → `mailto:studio@narau-academy.example?subject=…`. Never a link to /contact/. Recommended plugin fields: name, company, role (L&D lead / instructional designer / SME / other), work email, team size (select 2 / 3 / 4), preferred cohort (select: 9 Feb / 20 Apr / 14 Sep / 9 Nov 2027), the course you will bring (textarea), how did you hear (optional), consent checkbox.
- **Newsletter page** (standalone, not an alias) and **home H9 subscribe card**: `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'cohorts@narau-academy.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )` (theme's real helper). Without plugins: required `type=email` + submit, native mailto POST with the entered address, notice "This opens your email app so you can send the request. You are not subscribed until we confirm." MailPoet (explicit id) / Mailchimp for WP first; CF7 / WPForms only via an explicit newsletter id. Footer links to Newsletter (no second slot).
- **Tokens** (style.css maps theme.json tokens to `--sp-form-*`):
  - Light (#FFFFFF / #F3F5F7): surface #FFFFFF, text #1E272D, border #CBD5DB (hover #A9B8C1), accent #4F6370, on-accent #FFFFFF, focus #2B3A44 2 px outline + 2 px offset, radius 10 px inputs / submit r44 pill (tok(d)).
  - Dark (#2B3A44 / #4F6370): surface #FFFFFF, text #1E272D, border transparent, accent #FFFFFF, on-accent #2B3A44, focus #E4EAEE 2 px outline; labels/notices white 88 %.
  - Error #A2402F text + 1 px border (light) / #F2B5A8 (dark), message 0.8125rem under the field; success #1E272D on #E4EAEE with 3 px #4F6370 left rule (light) / #E4EAEE text (dark).
  - Inputs 48 px, Public Sans 1rem; labels 0.8125rem 600 above; textarea min 160 px; select 10 px chevron; checkbox/radio 18 px `accent-color` accent. Scoped to plugin classes and `.sp-newsletter-fallback` only.
- **i18n (en, zh-TW, ja, fr, de; semantic keys in inc/i18n/en.php; `L10N_SEMANTIC=1`):** forms_email, forms_subscribe, forms_mail_notice, forms_mail_subject, contact_email, forms_contact_subject, forms_name, forms_company, forms_role, forms_team_size, forms_cohort, forms_course, forms_message, forms_consent, forms_error_required, forms_error_email, forms_success, plus marquee_pause / marquee_play. Translate dynamic block attributes too. Pass `form-runtime-check.php` (five languages) and `repo-gates.sh forms`.

---

## 13. Home acceptance checklist
- [ ] First screen = strip/on-solid-panel/info-bar: three-photo strip edge to edge, slate panel overlapping its lower left with all hero text, white info bar with 4 cells + pill. No full-bleed overlay.
- [ ] All 6 KV items visible above the fold at 1440 × 900 and 390 × 844; constellation reaches the right edge.
- [ ] T1 constellation in H1 + H2; T2 white r18 side-index sheet in H3 with outlined pills and hairlines; T3 56 px round-thumb rows in H4 (2 columns); T4 half-flood pair in H5.
- [ ] Block order H1–H10 exactly as §4; 14 photo positions, no duplicates on the page.
- [ ] ≥ 250 English words, H2 three paragraphs; all numbers equal §8.
- [ ] Two `sp-parallax` (hero layer 10 %, H6 band 12 %) pass `check-parallax.mjs` desktop + mobile; marquee static under reduced motion; no reveal in H1 or on forms/fees.
- [ ] First-screen saturated share ≤ 5 % (script ≤ 15 %).
- [ ] Figtree / Public Sans via theme.json fontFace; max size 4.25rem; editor = front end.
- [ ] 390 px: no overlap, no vertical labels; fee rows nowrap price at 800/1280; tables stack on mobile.
- [ ] H9 newsletter slot renders email + submit + notice without plugins.
- [ ] auto-gates pass (`1 1` for stage 1).

---

## 14. Similarity table (target ≈ 80 %; values from `reference-tokens.md`)
| Dimension | Reference value | Narau value | Token |
|---|---|---|---|
| Ground | #F6F7FC, ~72 % | #F3F5F7, ~58 % (strip photos take the rest) | (a) |
| Sheet | #FFFFFF r18.5, no shadow | #FFFFFF r18, no shadow | (a)(d) |
| Brand colour role | #222389 solid strips, pills | #4F6370 solid panel, pills (row hex) | (a) |
| Tint ladder | #E8E8F4 / #D1D1E9 / #BABADF | #E4EAEE / #CBD5DB / #A9B8C1 | (a) |
| Ink | #1A1A1C | #1E272D | (a) |
| First-screen saturation | ~5 % | ≤ 5 % | (a) |
| Section word | ~40 px, 400, brand colour, LH 1.2 | 2.5rem Figtree 400 #4F6370, LH 1.2 | (b) |
| Body | 14.84 px / 1.8, 400 | 16 px / 1.8, 400 | (b) |
| Chips | 11 px, .02em, r99, 1 px tint border | 0.6875rem, .02em, r99, 1 px #A9B8C1 / #4F6370 | (b)(d) |
| Container / inset | 115 px each side, ~1195 wide | 115 px sheet padding, 1210 container | (c) |
| Section spacing | 80–150 px | 96 / 128 px | (c) |
| Side-index grid | ~230 px + rows, gap ~80 | 230 px + rows, gap 80 | (c) |
| Course rows | 2 cols, gap ~80, rows ~70, 1 px | 2 cols, gap 80, rows 88, 1 px | (c) |
| Header | 118 px → 64 px sticky | 118 → 64 px | (c) |
| Pill | r44, h 45.6, pad 11/15/11/18.5, white disc | r44, h 46, same padding, 14 px white disc | (d) |
| Card radius / shadow | r14, shadow #D8DEF8 blur 30 y10 | r14 photo windows; sticky header shadow rgba(79,99,112,.12) blur 30 y10 | (d) |
| Photo treatment | tilted −3° window, white frame, 1.28:1; circles 52 px; cards 1.4:1 r8 | H2 tilted −3° 1.28:1 white frame; circles 56 px; strip frames 1.6:1 r14 | (e) |
| Constellation | 8–14 nodes 4–8 px, 40–60 %, 1 px lines 25 % | 11 nodes 4–8 px, 50 %, 1 px lines 25 % | (f) |
| Label strip | solid primary, pad 4/8, first line lighter | eyebrow strip #6E8290 pad 4/8 on slate panel | (f) |
| Round chevron | 22 px outline circle | 22 px outline circle | (f) |
| Reveal | .75 s, 20 % rise, delay .35/.7, cubic-bezier(.5,1,.89,1) | .75 s, 20 px, stagger 90 ms, same easing | (g) |
| Zoom | 1.2 → 1, threshold .5, delay .3 | sp-reveal--zoom .9 s same easing | (g) |
| Loop | 24 s linear | marquee 80 s linear | (g) |
| Hover | .3 s cubic-bezier(.23,1,.32,1) | same | (g) |
| Parallax | jarallax (Piic) | sp-parallax 10 % / 12 % | (g) |
