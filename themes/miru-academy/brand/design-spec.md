# Miru Academy — design spec (stage 1, b46-1)

Product-analytics academy for growth teams. Type `education` (track: course → Tutor LMS + WooCommerce checkout in stage 2). Five languages: en, zh-TW, ja, fr, de.
Reference: https://techacademy.jp/ (main) · Secondary: https://www.datasection.co.jp/
Tokens source: `brand/reference-tokens.md` (cited below as T(a)…T(g)). Screens: `brand/ref/*.png`.
Imagery: **photo** — documentary, bright high-key real photographs (stage-a IMAGERY = photo; the reference uses real mentor/learner photos with colour washes, no illustration).

---

## 1. Signature techniques (borrowed, not diluted)

### S1 — Week-tile row on a saturated gradient (techacademy.jp first screen, `ref/techacademy.jp-first.png`)
- Reference: whole hero is a cyan→azure gradient field (#09D0CA→#0690E0) with dot texture, holding a 5×4 grid of white-90% tiles, radius 20px, gap 16px, no border, no shadow; one round acid-yellow CTA disc (#E9F717) breaks the grid. T(a), T(c), T(d).
- Ours (home, hero foot = `hero_footer: card-row`): a full-width strip (content width 1168px inside a full-bleed band) with a **diagonal gradient cobalt #1E4BBE → azure #0690E0** (135deg) + 2px dot texture (radial-gradient white 18% opacity, 14px grid). On it **one row of 5 tiles + 1 disc**:
  - tiles 1,2,4,5: white at 90% (`rgba(255,255,255,.9)`), radius 20px, height 164px, padding 20px; small Latin label top-left 12px/0.08em ("Weeks 1–2"), title 20px/700 two lines ("Asking the question"), one 14px line under.
  - tile 3: **photo tile** (img-02 tutor's hand tracing a funnel on paper), radius 20px, object-fit cover, grey-cobalt duotone via `mix-blend-mode:multiply` overlay #1E4BBE at 18% — mirrors the reference portrait tiles.
  - disc: 164px circle, #E9F717, ink #0B1633 text 20px/700 "Apply for the January intake" + 28px round arrow icon above; the only yellow element above the fold.
  - Grid desktop: `repeat(5, 1fr) 164px`, gap 16px. Strip padding 24px 0.
- Must not dilute: radius 20 (not 8), white tiles on saturated gradient (not white-on-white), the yellow disc round and bright, tiles carry two-line short promises.
- Inner continuation: **Curriculum** (12-week map rendered as 4 rows × 3 tiles on the same gradient), **Apply** (3 tiles: dates / seats / fee + yellow disc), **Tracks** page header strip (one row of track tiles), **Journal archive** top (category tiles row, no photo tile), **Newsletter** page (single tile + disc look for the sign-up lead).

### S2 — Hanging-badge course cards with duotone photo head (techacademy.jp, `ref/techacademy.jp-1800.png`)
- Reference: 3-up cards 288px, gap 16, radius ~6px, 1px #E5E7EB border; photo head colour-washed per course with **white title set on the photo**; a round badge (~52px) hangs over the card's top-left corner. T(d), T(e), T(f).
- Ours (home §2 "Tracks"): 3 cards (Core Cohort, Evening Track, Team Room) in a 1168px grid, gap 24px; card radius 6px, border 1px #E5E7EB, white body. Head: photo 4:3 cropped to height 180px, overlay `linear-gradient(0deg, rgba(30,75,190,.72), rgba(6,144,224,.45))` (one hue per card: cobalt / azure / ink-navy #013E96), title 24px/700 white centred on photo. Badge: 56px circle, cobalt #1E4BBE with 2px white ring, white 12px/700 two-line label ("12 wks", "Evenings", "3 seats"), positioned `top:-14px; left:-14px`. Body: 2 lines 16px/28px + price line "from €2,400" + text link.
- Must not dilute: title ON the photo (not under), badge overlapping the corner (not inside), colour wash visible (≥45% overlay).
- Inner continuation: **Tracks** (full card list of 6 offers), **Workshops** (single-day workshop cards), **Tutors** (tutor cards with role badge — portrait photo head, no wash beyond 20%), **Journal** posts list (post cards, badge = category).

### S3 — Disc-numbered trio with yellow marker underline (techacademy.jp, `ref/techacademy.jp-1800.png`)
- Reference: three columns on #F7F9F9 panels, each topped by a 36px teal numeral disc, centred heading 20px/700, body 16/28 with key phrases bold teal + yellow marker underline. T(f).
- Ours (home §4 "How a week runs"): 3 columns on mist #F2F5FB panels (radius 6px, padding 40px 32px), disc 40px cobalt #1E4BBE white numeral 18px/700, heading 20px/700 centred, body 16/28 left; one phrase per column wrapped in `<mark class="miru-marker">` → `background: linear-gradient(transparent 62%, #E9F717 62%)`, text colour cobalt, weight 700.
- Inner continuation: **Apply** (3-step process: apply → 20-min call → seat confirmed), **About** (three principles), **FAQ** (three "before you apply" points), **Curriculum** (the three weekly rhythms), **Team Room** (three stages for companies).

### Support (datasection.co.jp, not a main signature)
- **Seam label boxes** (`ref/datasection-first.png`): two photos abutting in one r8 window (left 66% / right 34%, 3px white seam), white label boxes (radius 6, padding 10px 20px, 28px/700 ink) straddling the seam at lower left. Used in home §3 "Who the rooms are for".
- **Full-bleed cobalt band with huge light Latin word** (`ref/datasection-1800.png`): cobalt #0C4FB0 band, word 120px/300 white (desktop), white 1px outline boxes (radius 4, 260×60). Used in home §6 "Intake band".

---

## 2. Key visual concept

**(1) Reference first screen** — techacademy.jp fills the first screen with a cyan→azure gradient field and 20 rounded white tiles: four mentor portraits (grey duotone) next to short promises ("keep learning fun", "consult a mentor"), icon tiles and one big round yellow CTA disc, around a centre card with a yellow header strip carrying the main promise. Story: *many small, friendly supports around one promise — we keep your learning going*. Signature motion: the tiles fade in one by one (`te-fade-in`, opacity 0→1, ~0.5s, ~80ms stagger).

**(2) Our translation** — analytics academy for growth teams. The scene is the support itself, documented: **a cohort of four around one laptop while the tutor traces a funnel on paper** (real photo, left of the split), the main promise in a headline card directly under the photo, and the "many small supports" become **the twelve-week map as rounded tiles** docked at the hero foot on the same saturated gradient, with a tutor-hand photo tile among them and one round yellow disc as the only call to action. Story: *learn to read the dashboard together, week by week*. Motion: same concept — tiles appear one by one (stagger), plus a slow parallax on the cohort photo (datasection's photo window motion).

**(3) KV checklist** (all in the home first screen at 1440×900, all visible)

| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Cyan→azure gradient field with dot texture | Cobalt→azure 135deg gradient strip with 14px dot texture carrying the card row; cobalt panel right of the photo | hero foot (full-bleed strip) + right column | static (none) | — |
| 2 | Mentor portrait tiles (duotone) | Photo tile of the tutor's hand tracing a funnel, 18% cobalt multiply | card row, slot 3 | static in hero (no reveal); stagger fade repeated below the fold, see note | img-02 |
| 3 | Short-promise tiles | 4 week tiles: "Weeks 1–2 Asking the question", "3–5 Funnels on paper", "6–9 Cohorts & retention", "10–12 The team review" | card row slots 1,2,4,5 | static in hero; stagger on Curriculum/Tracks rows | — |
| 4 | Round acid-yellow CTA disc | 164px #E9F717 disc "Apply for the January intake" | right end of row | hover scale 1.04, .3s ease | — |
| 5 | Centre card with coloured header strip | Headline card under the photo: 8px cobalt top strip, H1 + lead | below photo, left 7/12 | none | — |
| 6 | Documentary mentor/learner photos | Main cohort photo, 4:3, radius 20 | hero left 7/12 | `sp-parallax` `--sp-par:8%` (mobile 5%) | img-01 |

Note on #2/#3 motion: hero may not use `sp-reveal` (rule). The tile fade-in is reproduced **below the fold** on the Curriculum and Tracks rows; in the hero the row is static (immediately visible). Do not add reveal classes inside the hero.

---

## 3. First-screen composition (hero)

**hero_composition: split-photo-left · hero_text: below-photo · hero_footer: card-row · hero_fingerprint: split-photo-left/below-photo/card-row**

- **split-photo-left**: 1168px container, 12-col grid gap 24px. Left 7 cols (≈668px): img-01 cohort photo, aspect 4:3 cropped to 16:10 (668×418), radius 20px, inside `.sp-parallax` wrapper (overflow clip, radius on wrapper). Right 5 cols: cobalt #1E4BBE panel, radius 20px, same height as the photo, padding 40px; white text: eyebrow 13px/0.08em "Next intake", date line 32px/700 "12 January 2027", three facts (12 weeks · 14 seats · Tue & Thu, 18:30–20:30 + Sat lab), a 1px white/30% rule, a white text link "See the twelve-week map →". No headline here.
- **below-photo**: directly under the photo (left 7 cols, margin-top 24px) the headline card: white, 8px cobalt top strip (= reference yellow header strip translated to brand colour), padding 28px 32px 32px. H1 68px/1.05/800 Figtree ink "Read the dashboard together." + lead 18px/30px Manrope (2 sentences). Right 5 cols beside it: two short lines + ghost button "Visit an open session" (outline 1px ink, radius 999px). Headline never sits on the photo.
- **card-row**: full-bleed gradient strip (S1) with 5 tiles + yellow disc, top edge 24px below the headline card. At 1440×900 the top 60% of the tiles must be visible in the first screen (header 72 + photo 418 + 24 + card ~190 = 704; strip starts ≈728).
- Saturated share of first screen: cobalt panel (~13%) + gradient strip (~19%) + disc (~2%) ≈ 34% ≤ 55% (vivid cap).
- **Mobile 390**: stacked: photo (4:3, radius 16) → cobalt panel (auto height) → headline card (H1 44px) → card row as a horizontal scroll list (`overflow-x:auto`, tile 220px wide, scroll-snap) with the disc as the last item; or a 2-col grid if implementer prefers — but **no absolute-positioned labels over the photo, no vertical text**. Parallax kept with `--sp-par:5%`.

---

## 4. Home blocks (order)

| # | Block | Purpose / layout | Photos | Copy |
|---|---|---|---|---|
| 1 | **Hero** (§3) | split photo-left / headline below / week-tile row | img-01, img-02 | H1 + 40-word lead + 3 facts |
| 2 | **Tracks** (S2) | intro left 5 cols (h2 + 60 words) above, then 3 hanging-badge cards | img-03, img-04, img-05 | 3 × 30 words |
| 3 | **Who the rooms are for** (seam) | datasection seam window: img-06 (66%) + img-07 (34%), two white label boxes on the seam; below, 3 short columns (Growth PMs / Marketers / Founders-analysts) | img-06, img-07 | 90 words |
| 4 | **How a week runs** (S3) | mist band #F2F5FB, centred h2, 3 disc columns with yellow markers | — | 3 × 45 words |
| 5 | **The room** (full-bleed parallax photo) | `sp-parallax` cover, img-08 (Saturday lab wide shot), white caption card bottom-left inside container (not over faces), 1 quote 30 words | img-08 | 30 words |
| 6 | **Intake band** (datasection cobalt) | full-bleed #0C4FB0→use #1E4BBE, huge light word "TWELVE WEEKS" 120px/300 white, 3 count figures (`sp-count`: 12 weeks, 14 seats, 6 tutors), two white outline boxes "Curriculum" / "Fees" links | — | 50 words |
| 7 | **Tutors** | 2-col: left text (h2 + 70 words, link to Tutors), right 3 tutor cards horizontally (portrait 3:4 radius 6, name, role) — NOT a 4-person grid | img-09, img-10, img-11 | 70 words |
| 8 | **Fees** | price table, full width, 4 rows (Core, Evening, Team Room, Workshop) + link to full Fees page | — | table |
| 9 | **Stories** | 3 cohort stories as cards (photo 3:2 + 40 words) | img-12, img-13, img-14 | 3 × 40 words |
| 10 | **Journal + newsletter** | 3 latest posts list left 7 cols; right 5 cols: newsletter tile (white on cobalt gradient, S1 tile look) with `shippress_form_slot` newsletter | (post featured images use journal images img-15/16) | 40 words |

Home photo slots: img-01…img-14 = 14 positions (≥8). English copy ≥ 450 words, ≥3 narrative paragraphs (hero lead, tracks intro, who, tutors).

### Comparison with recent themes

| Theme | Home order |
|---|---|
| Mitsuba Cargo | hero, run, cards, band1, reserved, facts, band2, reserve, waitlist |
| Kurashi Clinic | hero, rooms, why, who, first-visit, stories, lists, links, letter |
| Hama Marine | hero, mosaic, bench, shelves, band, prices, yard, journal, notes |
| Fuda Signworks | hero, approach, sites, day, samples, visit, request, notes, diary |
| **Miru Academy** | split hero + tile row, badge cards, seam window, disc trio, parallax room, cobalt word band, tutors, fees, stories, journal+newsletter |

Not alike because: none of them has a split photo-left hero with a docked tile row; badge-over-corner cards, seam label window and disc trio do not appear in any of them; the vivid cobalt/yellow palette differs from their muted palettes.

---

## 5. Inner pages (≥8)

| Page (slug) | Key content | Signature carried |
|---|---|---|
| About (`about`) | founded 2019, why "Miru" (to look), three principles (disc trio), studio photo img-17 | S3 |
| Curriculum (`curriculum`) | 12-week map: 12 tiles in 4×3 on gradient (sp-stagger), each week: topic, artefact you produce | S1 |
| Tracks (`tracks`) | 6 offers as hanging-badge cards with full details, prices identical to Fees | S2 + S1 strip header |
| Tutors (`tutors`) | 7 named people, portrait cards with role badge, 60-word bios | S2 |
| Fees (`fees`) | full price table (6 rows), what's included, payment in 3 instalments, refund rule (before week 2) | table rules §8 |
| Apply (`apply`) | 3-step process (S3 discs), intake dates tiles + yellow disc (S1), booking form slot | S1, S3, form |
| Workshops (`workshops`) | 1-day workshops (Saturday labs), cards | S2 |
| Stories (`stories`) | 4 cohort stories long form | seam window header |
| FAQ (`faq`) | 10 Q&A, three "before you apply" disc points | S3 |
| Contact (`contact`) | address, hours, map-free text, contact form slot | — |
| Newsletter (`newsletter`) | standalone subscribe page (form slot) | S1 tile + disc |
| Journal (`journal`, posts page) + single / category / tag | articles on analytics practice | S2 post cards |

---

## 6. Palette (vivid)

| Role | Hex | Share (first screen) | Source |
|---|---|---|---|
| Cobalt main | #1E4BBE | ~20% | design-plan hex; datasection cobalt #0C4FB0 (+8% lightness, within brand row) |
| Azure gradient end | #0690E0 | ~12% | techacademy hero T(a) |
| Ink | #0B1633 | text, footer | datasection navy family |
| Deep navy (hover/footer band) | #013E96 | — | datasection T(a) |
| Acid yellow accent | #E9F717 | ~2% (disc, markers only) | techacademy T(a) |
| White | #FFFFFF | ~55% | T(a) |
| Mist (striping) | #F2F5FB | bands | techacademy #F7F9F9 tinted toward cobalt (−3% L) |
| Line | #E5E7EB | card borders | T(d) |
| Sub text | #5A6275 | captions | T(a) #747474 shifted cool for AA contrast |

Change from reference: teal-cyan #09D0CA start → cobalt, because the design-plan row fixes cobalt; the cyan reference kept as the azure end. First-screen saturated cap **55%**, target ≈34%. Yellow never as text colour on white.

## 7. Type (font_direction: sans)

- Latin headings: **Figtree** (700/800); Latin body: **Manrope** (400/600). Both sans.
- CJK: zh-TW headings `"Figtree", "Noto Sans TC", sans-serif`; ja headings `"Figtree", "Noto Sans JP", sans-serif`; body zh-TW `"Manrope", "PingFang TC", "Microsoft JhengHei", sans-serif` (no bundled CJK in body, per repo rule); ja body `"Manrope", "Hiragino Sans", "Yu Gothic", sans-serif`. No Mincho/serif anywhere.
- Load via theme.json `fontFamilies` + `fontFace` (woff2 in assets/fonts, Noto Sans TC/JP subset files for headings), same in editor and front end; copy `shared/inc/editor-lang.php` since style.css uses `:lang()`.
- Scale (rem): display 4.25 (68px, hero H1, line-height 1.05, −0.01em), xxl 3 (intake word mobile/h2 large), h2 2.25/1.2/800, h3 1.5/1.3/700 (ref h4 24px), card title 1.25/1.4/700 (ref h3 20px), body 1/1.75 (16/28, T(b)), small 0.875, label 0.75/0.08em uppercase. Intake band word 7.5rem/300 desktop (custom size, datasection). CJK headings ×0.75, body line-height 1.85.

## 8. Responsive rules
- 390px first screen: no vertical text, no absolutely positioned labels over text or photo; seam labels (home §3) become static boxes stacked under the photos below 782px.
- Price table ≥782px: full container width (1168), price column `white-space:nowrap; text-align:right`, min-width 9ch, never clipped; <782px each row stacks (name → details → price) as a card.
- Any table on mobile stacks. Tile row: horizontal scroll with snap on mobile, the row container (not children) gets reveal where used outside the hero.
- No horizontal overflow at 390 / 1280.

## 9. Images (15, one STYLE)

STYLE: `bright high-key documentary photograph, natural window light, modern international training studio with white walls and pale wood tables, laptops, paper sketches and sticky notes, diverse adults aged 25-50 in casual workwear, candid unposed moments, neutral true-to-life colour grade, shallow depth of field, 35mm, no text, no logos, no brand marks, no readable screens`

| id | Subject / composition | Where | Home? |
|---|---|---|---|
| img-01 | Cohort of four around one laptop, tutor's hand tracing a funnel on paper, 3/4 view, landscape | home hero (parallax) | ✔ |
| img-02 | Close-up hand with pen drawing a funnel of boxes on paper, top-down | home hero tile 3 | ✔ |
| img-03 | Two learners pointing at a laptop chart (screen blurred) | home Tracks card 1; Tracks page Core | ✔ |
| img-04 | Evening session, warm lamps, woman taking notes | home Tracks card 2; Tracks Evening | ✔ |
| img-05 | Team of three at a whiteboard of sticky notes | home Tracks card 3; Tracks Team Room | ✔ |
| img-06 | Wide: room of 10 learners, tutor at front, from the back | home Who (left 66%) | ✔ |
| img-07 | Laptop + printed charts + coffee on table, detail | home Who (right 34%) | ✔ |
| img-08 | Saturday lab wide shot, long table, light from big windows | home Room parallax; Workshops header | ✔ |
| img-09 | Portrait tutor Mira Okafor, half-body, studio wall | home Tutors; Tutors page | ✔ |
| img-10 | Portrait tutor Jonas Feld | home Tutors; Tutors page | ✔ |
| img-11 | Portrait tutor Aiko Brandt | home Tutors; Tutors page | ✔ |
| img-12 | Learner presenting to peers, standing | home Stories 1; Stories page | ✔ |
| img-13 | Pair reviewing printouts at a window | home Stories 2; Stories page | ✔ |
| img-14 | Small group laughing over a laptop in break | home Stories 3; Stories page | ✔ |
| img-15 | Empty studio morning, chairs and tables, wide | About header; Contact; Journal post | |
| img-16 | Notebook with hand-drawn retention curve, top-down | Curriculum header; Journal post | |
| img-17 | Founder and tutor talking at the studio door | About story | |

17 images total. Same page never repeats an image (the Tracks/Stories/Tutors pages reuse home images but each once per page). All ≤300 KB, ≤2000px, no cutouts.

## 10. Fixed facts (whole site, all languages)

- Name: Miru Academy. Founded 2019. Studio: Kade 14, 3rd floor, Harbour Quarter (fictional neutral city "Northport"). Email hello@miru-academy.example.
- Hours: studio office Mon–Fri 10:00–18:00; sessions Tue & Thu 18:30–20:30, Saturday lab 10:00–13:00.
- Intakes: 12 January 2027, 13 April 2027, 14 September 2027; 14 seats per cohort; 12 weeks.
- Prices (EUR): Core Cohort (12 weeks) €2,400 · Evening Track (12 weeks, evenings only) €1,950 · Team Room (3 seats, private review) €6,300 · Saturday Workshop (one day) €180 · Office Hours (4 × 45 min) €320 · Alumni Refresh (4 weeks) €260. Home shows the first 4.
- People (7): Mira Okafor (founder, lead tutor), Jonas Feld (funnels & experiments), Aiko Brandt (retention & cohorts), Samir Haddad (SQL & data modelling), Lucía Ortega (product research), Tom Ivers (programme manager), Nadia Petrov (admissions).
- Stories (3 on home + 1 on Stories): Priya (growth PM, subscription app) — rebuilt onboarding funnel review; Ben (marketer, travel startup) — first cohort retention report; Hana & Leo (two-person team) — weekly metrics review ritual; Carla (founder, B2B tool) — dropped vanity metrics. No outcome guarantees or percentages.
- Process: apply online → 20-minute call with Nadia → seat confirmed with deposit → week 0 setup.
- 12-week map: Wk1–2 Asking the question · Wk3–5 Funnels on paper · Wk6–9 Cohorts & retention · Wk10–12 The team review.

## 11. Scroll effects (sp-scroll)
- **sp-reveal--up + sp-stagger** — source techacademy `te-fade-in` (on-enter, ~0.5s, ~80ms stagger, ease). Applied: home Tracks cards, Stories cards, Curriculum 12-tile grid, Tutors cards. `--sp-dur:.6s`, `--sp-dist:20px`, easing default `cubic-bezier(.23,1,.32,1)`.
- **sp-count** — home Intake band figures 12 / 14 / 6 (1.2s easeOutCubic).
- **sp-parallax** — see §12.
- Not in hero (no reveal), not on forms, not on price table.

## 12. Parallax (required)
- Hero: wrapper of img-01 gets `sp-parallax`, `--sp-par:8%` desktop, `5%` ≤781px; foreground (headline card, cobalt panel) is outside the moving layer. Corresponds to datasection's photo-window motion on scroll (stage-a).
- Home §5 "The room": full-bleed Cover with img-08 background, `sp-parallax`, `--sp-par:10%` (mobile 6%); caption card is foreground, not in the layer.
- Must pass `check-parallax.mjs` (≥6px shift, 0 under reduced motion).

## 13. Forms (contract v1 — `steps/form-contract-v1` exists)
- Copy `pipeline/assets/forms/shippress-forms.php` → `inc/`, CSS/JS → `assets/`, require in functions.php.
- **Contact page**: `shippress_form_slot(kind=contact)` after the address/hours column; fallback = buffered existing mailto button "Write to the studio" → `mailto:hello@miru-academy.example`.
- **Apply page** (booking/enquiry): same contact slot under the 3-step trio; fallback mailto button "Ask for an intro call" with subject.
- **Newsletter page** (standalone): lead + `shippress_form_slot(kind=newsletter)` with email (required) + submit; **home §10** and **footer** subscribe tile also newsletter slot. MailPoet (explicit ID) → MC4WP; CF7/WPForms only by explicit dedicated ID. No plugin: native mailto POST with notice "Opens your email app. Send the request to subscribe; you are not subscribed yet."
- Fields: contact (CF7/WPForms supplied) name, email, message, select, checkbox; newsletter email only.
- Tokens: `--sp-form-accent:#1E4BBE`, `--sp-form-on-accent:#FFFFFF`, `--sp-form-radius:6px`, `--sp-form-focus:#E9F717` (3px outline, offset 2px) on dark, `#0690E0` on light; surface #FFFFFF, text #0B1633. On cobalt tiles/footer: surface #FFFFFF, text inherits white for labels, accent #E9F717 / on-accent #0B1633. Error #B42318 text + 1px border; success #0F7B4C on light, #CFF7E0 on dark.
- i18n semantic keys: `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, plus contact fallback label/subject — in all five languages (en, zh-TW, ja, fr, de), localised not literal.
- No reveal on forms; no form in the home first screen.

## 14. Similarity target (≈80%)

| Dimension | Reference value (token) | Miru value |
|---|---|---|
| Hero field | gradient #09D0CA→#0690E0 + dots T(a) | #1E4BBE→#0690E0 135deg + 14px dots (strip + panel) |
| Tile radius / gap | 20px / 16px T(c)(d) | 20px / 16px |
| Tile fill | white 90% T(a) | rgba(255,255,255,.9) |
| CTA disc | round acid yellow #E9F717 T(a) | 164px #E9F717 |
| Header | white 70px T(c) | white 72px, ink nav 14px |
| Body type | 16/28, 400 T(b) | 16/28 Manrope 400 |
| Headings | h3 20/35, h4 24/30 700 | card 20/28 700, h3 24/31 700 |
| Section padding | 80px / 48px mobile T(c) | 80px / 48px |
| Column | 1168px T(c) | 1168px |
| Card radius/border | ~6px, 1px #E5E7EB T(d) | 6px, 1px #E5E7EB |
| Card head | tinted photo, white title on photo T(e) | cobalt/azure wash ≥45%, white title on photo |
| Badge | hanging round badge top-left T(f) | 56px cobalt disc at −14px/−14px |
| Numerals | 36px teal discs T(d) | 40px cobalt discs |
| Marker | yellow underline T(f) | linear-gradient 62% #E9F717 |
| Striping | white / #F7F9F9 T(a) | white / #F2F5FB |
| Pill CTA | radius 999 teal + chevron T(d) | radius 999 cobalt + chevron |
| Motion | fade-in on enter, staggered T(g) | sp-reveal--up + sp-stagger .6s |
| Photo window (secondary) | r8 two-photo seam + label boxes | r8 66/34 seam + white labels |
| Big band (secondary) | cobalt #0C4FB0, light Latin word | #1E4BBE, 7.5rem/300 white word |

Photos, copy, logos are all our own.

## 15. Home acceptance checklist
- [ ] Hero exactly split-photo-left / below-photo / card-row; no text on photo; no full-bleed overlay.
- [ ] Tile row: 4 white r20 tiles + 1 photo tile + round yellow disc, on cobalt→azure gradient, visible in first screen at 1440×900.
- [ ] Badge cards: title on washed photo, badge overlaps corner.
- [ ] Disc trio with yellow marker phrases.
- [ ] Seam window with labels across the seam (desktop); stacked on mobile.
- [ ] Cobalt band with huge light word + sp-count figures.
- [ ] ≥8 photos (spec: 14), no repeats on the page; ≥250 English words, ≥3 paragraphs.
- [ ] Prices identical to §10; price table full width ≥782, nowrap right price column; stacked on mobile.
- [ ] sp-parallax on hero photo and room cover (check-parallax pass); no reveal in hero/forms/table.
- [ ] Newsletter slot on home §10 and footer, email + submit visible without plugins.
- [ ] First-screen saturation ≤55%; fonts Figtree/Manrope + Noto Sans TC/JP via theme.json fontFace.
- [ ] 390px: no vertical text, no overlapping labels, no horizontal overflow; auto-gates pass.
NOTE hero deviation: H1 card holds the headline only; lead sentence + ghost button sit in the right column beside it (keeps tile row in first screen)
