# Kikitori Cohort: design spec (stage 1, b47-1)

Type: landing (course track). Industry: UX research bootcamp, 12-week cohort. Five languages: en, zh-TW, ja, fr, de.
Reference: https://www.kikagaku.co.jp/ (only reference; tokens in `brand/reference-tokens.md`, screenshot `brand/ref/kk-first.png`).
Imagery: **photo**: documentary, high-key, natural window light, warm neutral grade (stage-a IMAGERY = photo).
Font direction: **sans**. Palette energy: **vivid** (first-screen saturated limit 55%).
Form contract v1: **yes** (`steps/form-contract-v1` exists).

---

## 1. Signature techniques (borrow 3, do not dilute)

All three come from https://www.kikagaku.co.jp/ (home first screen + page source).

### T1. Pinned framed window with a sunflower timeline sheet rising over its foot
- **Reference:** the hero photo is `fixed top-0 -z-10 h-screen` (token g): it stays put while white content sheets slide up over it. Aerial city photo, white text centred.
- **Ours (home hero):** a framed 16:9 documentary photo (P01) inside the page grid; the photo moves slower than the page (`sp-parallax`, reads as "pinned") and a **solid sunflower `#F5A300` timeline sheet** overlaps the frame's lower edge by **72px** (desktop) / **40px** (mobile), like the reference's sheet sliding over the pinned hero.
- **Shape/proportion:** frame = content width 1200px, aspect 16:9, radius 16px, no border, no shadow. Sheet = width 1200px minus 64px inset each side (1072px), radius 16px, padding 28px 40px, ink text on sunflower. Sheet holds the 12-week line: 12 equal week cells separated by 2px ink ticks, 3 phase labels above them (Weeks 01–04 Listen / 05–08 Make sense / 09–12 Decide), start date left, "Demo day" right.
- **Different from hatoba-college (framed window + docked caption + week ticks):** ours is not a docked caption bar; it is a separate solid vivid sheet that overlaps the photo and sits on a different plane (photo parallax, sheet static), with phase groups and an sp-count week counter. No pager notch.
- **Must not dilute:** sheet stays full sunflower (not tint, not outline), overlaps the photo visibly (≥40px), 12 ticks visible at 390px (cells shrink to ~24px; labels drop to phase names only).
- **Inner pages (≥4):** Syllabus, Cohorts & dates, Admissions, About each start with a framed 16:9 (or 21:9 on Admissions) photo window + an overlapping sunflower sheet carrying that page's key line (Syllabus: 3 phase chips; Dates: next 3 cohort start dates; Admissions: 4 steps; About: founding year + people count). Same radius, overlap and colour.

### T2. Giant clip-revealed numerals (grey to ink)
- **Reference:** section words in Figtree 600, `text-[4rem] md:text-[6.25rem]`, line-height 1, with `data-scroll-clip` (clip-path reveal, delay 1) and `data-scroll-gradient-gray` (grey-to-ink fill) (tokens b, g).
- **Ours:** numerals, not words (to differ from shirabe-research): giant phase numerals **"01–04", "05–08", "09–12"** in the syllabus, "12" in the stats strip, cohort numbers "C09 / C10 / C11" in the dates block. Bricolage Grotesque 700, **6.25rem desktop / 4rem mobile**, line-height 1, letter-spacing -0.02em. Colour: grey `#C9C5BC` on the first digit pair, ink `#1F1F1F` on the second (static two-tone that echoes the grey-to-ink fill), revealed with `sp-reveal sp-reveal--wipe`.
- **Must not dilute:** ≥6.25rem at ≥1024px, two-tone grey→ink stays, one numeral per phase row, left aligned with the copy column at 1fr.
- **Inner pages:** Syllabus (week numerals 01–12 per row at 4rem), Cohorts & dates (C09–C11), Admissions (step 1–4), Fees (plan numerals), Mentors (count "07"). 

### T3. Header pair: outline pill + solid ink pill, the one repeated CTA
- **Reference:** white rounded header bar inset 16px, height ~80px, radius ~12px; outline pill 1px charcoal radius 999 + solid charcoal `#2F2F2F` pill (tokens c, d).
- **Ours:** white bar inset 16px from viewport top/sides, height 80px (64px mobile), radius 12px, sticky. Right side: outline pill "Syllabus" (1px `#1F1F1F`, radius 999, 44px tall, padding 0 22px) + solid ink pill **"Join the cohort"** (`#1F1F1F` bg, `#FAFAF7` text, radius 999, 44px tall, padding 0 26px). Anchor menu (Syllabus, Field day, Who, Dates, Fees, FAQ) in Figtree 500 15px.
- **Same CTA everywhere:** the solid ink pill with the exact text "Join the cohort" appears in header, after Dates, and in the final Enrol block (3 on home), and at the end of Syllabus, Dates, Fees, Admissions pages. No other CTA wording.
- **Must not dilute:** pills stay pill-shaped (999), solid one stays ink (not sunflower), header stays an inset rounded white card (not full-width flush).

---

## Key visual concept

**(1) Reference first screen.** kikagaku.co.jp opens on an aerial photograph of a dense city with a pale sky, filling the screen; one wide-tracked white headline (meaning "release people's potential through proper education") sits on it; a white rounded header card floats inset above. Story: scale and ambition, education as infrastructure for a whole city. Signature motion: the hero is pinned (`fixed`, -z-10) and content sheets slide up over it; section words clip-reveal with grey-to-ink fill.

**(2) Our translation.** Same image type (real documentary photograph as the stage), same "photo stays, sheet slides over" motion, same rounded header card. Scene: a UX researcher sits across a small shop counter from a shopkeeper, notebook open, sticky notes on the counter, listening. Story: **listen before you survey**, the cohort is learned in the field, not in a slide deck. Composition is converted to the plan's framed-window: the city-scale photo becomes a framed window, the headline moves below it, the sliding sheet becomes the sunflower 12-week timeline that overlaps the frame foot. Motion: photo drifts slower than the page (parallax 8%) while the page and the sheet move over it.

**(3) KV checklist** (all visible on the home first screen at 1440×900; images listed in §9)

| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Photo as the stage (aerial city) | Framed 16:9 documentary photo: researcher + shopkeeper + sticky-note notebook across a counter | top, inset window 1200px, under header | `sp-parallax` `--sp-par:8%` (mobile 5%) | P01 |
| 2 | One wide-tracked headline | H1 below the photo, Bricolage Grotesque 700, 4.5rem, 2 lines, tracking -0.01em; eyebrow above it tracked 0.12em | under the sheet, left column | none (hero: no reveal) | – |
| 3 | Rounded header card, outline + solid pill | White inset header, "Syllabus" outline + "Join the cohort" ink pill | top, inset 16px | none (sticky) | – |
| 4 | Pinned hero, sheets slide over it | Sunflower 12-week timeline sheet overlapping frame foot by 72px | bottom of frame | photo parallax beneath a static sheet; week counter `sp-count` 0→12 | – |
| 5 | Grey-to-ink section words | Two-tone counter "12" in the sheet (grey `#6B675E` "weeks" label, ink numeral), Bricolage 700 3rem | sheet, left | `sp-count` 0→12, 1.2s | – |
| 6 | Single dark CTA pill | Ink "Join the cohort" pill in header + a second one right of the H1 with the next start date | header + hero text row right | none | – |

Item 5 is visible on the first screen as the sheet counter; the full 6.25rem two-tone numerals continue in block 3.

---

## 2. First-screen composition

**hero_composition: framed-window · hero_text: below-photo · hero_footer: timeline · hero_fingerprint: framed-window/below-photo/timeline**

- **framed-window:** P01 in a framed window, content width 1200px centred, aspect 16:9 (at 1440 → 1200×675 is too tall for one screen, so desktop frame height is fixed at **min(56vh, 520px)** with `object-fit:cover`, focus 50% 40%), radius 16px, top margin 112px (header 80 + inset 16 + 16). Ground around it `#FAFAF7`. Never full-bleed; ≥120px ground visible left/right at 1440.
- **hero_footer: timeline:** the sunflower sheet (T1) overlaps the frame bottom by 72px, inset 64px each side. Contents: left `12 weeks` (sp-count) + "Cohort 10 · starts 15 Feb 2027"; centre 12 week cells grouped 4/4/4 with phase labels; right "Demo day · 10 May 2027". Sheet height 120px desktop.
- **hero_text: below-photo:** below the sheet, 2-column row (7/5): left = eyebrow "UX research bootcamp · 12-week cohort" (Figtree 600 13px, 0.12em, `#6B675E`) + H1 "Sit with your customers before you write the survey." (4.5rem / line-height 1.02 / 2 lines at 1440); right = 2-line lead (Figtree 18px/1.6) + ink pill "Join the cohort" + text link "See the syllabus →" in `#B87400`.
- At 1440×900 the H1's first line must be above the fold; the CTA row may sit just below.
- **Mobile 390px:** header 64px; frame full width minus 16px margins, aspect 4:3, radius 12; sheet overlaps by 40px, inset 12px, shows "12 weeks" + 12 ticks only (phase labels and dates move to a line under the sheet, normal flow). H1 2.5rem, 4 lines max. **No vertical text, no absolutely positioned labels over text**; the sheet is in normal flow with negative top margin, not absolute.
- No form, table or search on the first screen.

---

## 3. Home blocks (landing-longform; anchor menu targets in brackets)

| # | Block | Purpose | Layout | Photo | Copy |
|---|---|---|---|---|---|
| 1 | Hero `#top` | KV, promise, CTA | §2 | P01 (parallax) | eyebrow, H1 9 words, lead 32 words |
| 2 | Why listen first `#why` | the problem: teams survey too early | 1 column 760px longform, 3 short paragraphs + pull line in sunflower underline 6px; P02 inset 5:4 right at 420px (wraps beside paragraphs 2–3 at ≥1024) | P02 | 150 words |
| 3 | Syllabus by phase `#syllabus` | 3 phases × 4 weeks | 3 stacked rows, each: giant two-tone numerals (T2) left 4/12, phase title + 4 week lines (week no. + topic + 1 sentence) right 8/12, hairline `#E4E0D6` between rows; one 3:2 photo per row on the right column top | P03, P04, P05 | 3×(title + 4 lines) ~200 words |
| 4 | Stats strip | proof without claims | full-bleed sunflower band, padding 64px, 4 numbers in ink: 12 weeks, 18 seats, 6 field sessions, 7 mentors (`sp-count`) | – | 4 labels |
| 5 | A day in the field `#field` | what a session looks like | **full-bleed photo band** P06 (21:9, `sp-parallax` 10%) with a white card (max 520px) below-left overlapping its bottom by 64px: timeline of the day 09:30 / 11:00 / 13:30 / 16:00 as 4 rows | P06 | 4 rows, 60 words |
| 6 | Who it is for `#who` | 3 profiles | 3 columns of text cards (no photo cards grid): designer / PM / founder, each 3 lines + "you'll leave with" line; P07 wide 21:9 above the row inside a framed window (T1 language, no sheet) | P07 | 120 words |
| 7 | Mentors | named people | 2-row horizontal list: 7 mentors as round-cornered 1:1 photo (3 photographed: P08, P09, P10) + name/role rows for the other 4 as text-only ruled list (no 4-up team grid) | P08–P10 | 7 names + roles |
| 8 | Cohort dates `#dates` | next 3 cohorts | 3 ruled rows: giant cohort numeral C10/C11/C12 (T2 two-tone) + start/end dates + format + seats left; CTA ink pill after row 3 | – | 3 rows |
| 9 | Fees `#fees` | 4 price options | price list (table semantics), full width 1200px at ≥782px; price column `white-space:nowrap; text-align:right`; stacked on mobile | – | 4 rows |
| 10 | Stories | 3 alumni stories | 3 columns: 3:2 photo + quote 40 words + name/team | P11, P12 + text-only third card (Elena) on sunflower tint `#FDE7B3` | 3×50 words |
| 11 | FAQ `#faq` | 6 questions | details/summary list, 1 column 860px | – | 6 Q/A |
| 12 | Enrol + waitlist | single CTA + newsletter slot | ink `#1F1F1F` band; left: H2 "Join cohort 10." + ink-on-sunflower pill (inverted: sunflower bg, ink text, same wording); right: newsletter `shippress_form_slot` (waitlist email) on dark tokens | – | 40 words |

Home photo positions: P01, P02, P03, P04, P05, P06, P07, P08, P09, P10, P11, P12 = **12** (≥8).

### Comparison with recent themes

| Theme | Home order |
|---|---|
| Iroha Identity | hero, intro, brief, ghost ticker, services, work, process, studio, table, journal |
| Nobasu Growth | hero, brief, method, street, floor, looks, proof, team, fees, questions |
| Nori Leadership | hero, intro, coach, room, first-conversation, greenband, fees, people, ledger, journal, cta |
| Toki Workshops | hero, promise, series, day, who, room, dates, people, fees, stories, faq, enrol |
| **Kikitori Cohort** | framed hero + timeline sheet, why, syllabus-by-phase numerals, stats band, field day (full-bleed parallax), who (framed), mentors list, cohort dates, fees, stories, faq, enrol+waitlist (dark) |

Not the same: Toki (closest, also education) opens with a promise block and puts "day" third; ours puts a 12-row syllabus with giant numerals second-to-third, uses a vivid sunflower stats band and a dark enrol band, its hero is framed-window with an overlapping timeline sheet, and its "day" is a full-bleed parallax band with an overlapping card. No 4-person team grid, no 6-step grid, no vertical timeline (the day timeline is 4 horizontal-ruled rows inside a card), no dashboard.

---

## 4. Inner pages (landing track: ≥8 reachable)

| Page | Slug | Key content | T1 | T2 | T3 |
|---|---|---|---|---|---|
| Syllabus | syllabus | 12 week rows, deliverable per week, tools, reading list; P14 header | ✓ frame+sheet | week numerals 4rem | CTA end |
| Cohorts & dates | dates | C10–C12 dates, schedule (Tue/Thu 18:30–21:00 CET online + 6 Saturday field sessions), seats | ✓ | C10–C12 | CTA |
| Fees | fees | 4 price rows (§7), payment instalments, refund policy, team pricing | – | plan numerals | CTA |
| Admissions | admissions | 4 steps (apply, 20-min call, small task, offer), criteria; P15 header 21:9 | ✓ | step 1–4 | CTA |
| About | about | story, founding 2019, studio address, mentors full list (7); P13 | ✓ | "07" | – |
| News (posts list) | news | journal list; role `posts`, empty content | – | – | – |
| Article (single) | – | field notes posts (3 demo posts, categories + tags); P16 featured | – | – | – |
| Newsletter / waitlist | newsletter | standalone waitlist page with newsletter slot | – | – | – |
| Contact | contact | address, hours, email, contact form slot + mailto fallback | – | – | – |
| Privacy, Terms, Thanks | privacy, terms, thanks | legal text (no reveal), thanks after enrol | – | – | – |

Category + tag archives use `archive.html` / `tag.html`.

---

## 5. Colour (reference-tokens (a); plan row)

| Role | Hex | Share | Source |
|---|---|---|---|
| Ground off-white | `#FAFAF7` | ~50% | plan; replaces reference white `#FFFFFF` (+2% warmth) |
| Sunflower primary | `#F5A300` | ~30% overall, ≤35% of first screen | plan row hex |
| Ink | `#1F1F1F` | ~15% | reference charcoal `#2F2F2F` −5% lightness (stronger contrast on sunflower) |
| Warm grey (support text) | `#6B675E` | – | stage-a |
| Deep amber (links on light) | `#B87400` | – | stage-a; 4.6:1 on `#FAFAF7` |
| Numeral grey | `#C9C5BC` | – | T2 grey of the grey-to-ink fill |
| Hairline | `#E4E0D6` | – | – |
| Sunflower tint | `#FDE7B3` | – | story card |
| White card | `#FFFFFF` | – | header card, field-day card |

Reason for not using the reference blue: the reference home is a steel-blue photo grade + white; the plan requires a vivid sunflower family and the brief describes the reference brand as bold yellow. We keep the reference's relationship (white rounded card + charcoal pills over a dominant image/colour field), swapping the blue field for sunflower.
First screen saturated limit: **55%** (vivid). Expected: sheet ~9% + photo warm tones ~15% → well under. Ink on sunflower contrast 9.0:1; never white text on sunflower.

## 6. Type (font_direction = sans)

- Display: **Bricolage Grotesque** (700, 600), body/UI: **Figtree** (400, 500, 600). Both sans; no serif anywhere.
- Stacks:
  - en/fr/de heading: `"Bricolage Grotesque", "Figtree", system-ui, sans-serif`; body: `"Figtree", system-ui, -apple-system, "Segoe UI", sans-serif`.
  - zh-TW heading: `"Bricolage Grotesque", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`; body: `"Figtree", "PingFang TC", "Microsoft JhengHei", sans-serif` (body must not include the bundled Noto Sans TC or any JP font, per repo gate).
  - ja heading: `"Bricolage Grotesque", "Noto Sans JP", "Hiragino Kaku Gothic ProN", "Yu Gothic", sans-serif`; body: `"Figtree", "Hiragino Kaku Gothic ProN", "Yu Gothic", "Meiryo", sans-serif`.
- Loaded only via theme.json `fontFamilies` + `fontFace` (woff2 in assets/fonts, incl. Noto Sans TC / JP subsets made with the Hokuto/Hada workaround). Editor and front end identical; copy `shared/inc/editor-lang.php` if any `:lang(` rule exists.
- Sizes (reference token b): hero H1 4.5rem (mobile 2.5rem); T2 numerals **6.25rem** (mobile 4rem), lh 1, Bricolage 700; H2 3rem/1.08 (mobile 2rem); H3 1.5rem/1.25; lead 1.25rem/1.55; body 1.0625rem/1.7; small/eyebrow 0.8125rem 600 tracking 0.12em uppercase (latin only). theme.json largest size `6.25rem` (≥4.25rem). CJK: headings ×0.75, body line-height 1.85, no uppercase/tracking on eyebrows. fr/de: `hyphens:auto`.

## 7. Fixed facts (whole site, all 5 languages)

- Studio: Kikitori Cohort, founded **2019**, studio at **Harbour Works, 14 Quay Lane, Unit 3** (fictional, internationally neutral harbour town). Hours: **Mon–Fri 10:00–18:00**. Email `hello@kikitori-cohort.example`.
- Cohort: **12 weeks**, **18 seats**, Tue + Thu evenings 18:30–21:00 (online) + **6 Saturday field sessions** 09:30–16:30. Cohort 10: 15 Feb – 10 May 2027; Cohort 11: 7 Jun – 30 Aug 2027; Cohort 12: 4 Oct – 20 Dec 2027.
- Phases: 01–04 Listen · 05–08 Make sense · 09–12 Decide.
- Fees (4): Individual seat **€2,400**; Early-bird seat (until 31 Dec) **€2,100**; Team of three **€6,300**; Field module only (6 Saturdays) **€900**. Instalments: 3 × €800.
- People (7): Mira Okafor (founder, lead mentor); Daniel Ferreira (field research); Hana Lindqvist (synthesis); Theo Marchetti (product strategy); Aiko Brandt (accessibility research); Sami Haddad (service design); Lucía Varga (cohort manager).
- Stories (3): Priya, product designer, logistics app; Jonas, PM, municipal service; Elena, founder, bakery supplies shop.
- Admissions flow (4): apply online → 20-minute call → small listening task → offer within 5 working days.
- No guarantees, no job-placement promises, no real companies/media/awards.

## 8. Responsive

- 390px first screen: no vertical text, no absolutely positioned labels over text; sheet in flow; no horizontal overflow.
- Fees table at ≥782px: full content width (1200px), price column `white-space:nowrap; text-align:right`, min-width 9ch, never clipped (checked at 800 and 1280). <782px: each row stacks (name, description, price on its own line, left aligned).
- Every table (fees, dates) stacks on mobile; dates rows become cards with the numeral on top at 3rem.
- Syllabus rows: numeral above text <782px. Field-day card: full width under the photo, overlap 32px.
- Mentor list: 3 photos in a horizontal scroll row <600px (no sp-reveal on its children).

## 9. Images (16, photo)

STYLE (one string for all): `documentary photograph, high-key, soft natural window light, warm neutral grade, real people at work in a modern internationally neutral setting, diverse ages and ethnicities, candid not posed, 35mm lens look, shallow depth of field, clean uncluttered background, no text, no logos, no brand names, no signage, no Japanese elements`

| ID | Subject / composition | Use (page · block) | Home |
|---|---|---|---|
| P01 | Researcher (30s, notebook) and shopkeeper across a small shop counter, sticky notes on the counter, 16:9, subjects left-centre, space at bottom for the sheet overlap | Home · hero (KV 1) | ✓ |
| P02 | Close-up of hands writing a quote on a sticky note beside a coffee cup, 5:4 | Home · why | ✓ |
| P03 | Two learners interviewing a cyclist outside a repair shop, 3:2 | Home · syllabus phase 1 | ✓ |
| P04 | Wall of clustered sticky notes, three people sorting them, 3:2 | Home · syllabus phase 2 | ✓ |
| P05 | Small team around a table pointing at a printed journey map, 3:2 | Home · syllabus phase 3 | ✓ |
| P06 | Wide street scene, cohort members with notebooks walking past a market at morning, 21:9 | Home · field day (parallax) | ✓ |
| P07 | Evening online/in-studio session, laptop and printed notes, three people, 21:9 | Home · who | ✓ |
| P08 | Portrait Mira Okafor, mentor in studio, 1:1 | Home · mentors; About | ✓ |
| P09 | Portrait Daniel Ferreira in a street setting, 1:1 | Home · mentors | ✓ |
| P10 | Portrait Hana Lindqvist at a whiteboard, 1:1 | Home · mentors | ✓ |
| P11 | Alumni Priya presenting findings to her team, 3:2 | Home · stories | ✓ |
| P12 | Alumni Jonas talking with a citizen at a service desk, 3:2 | Home · stories | ✓ |
| P13 | The studio space, long table, daylight, 16:9 | About · header frame | |
| P14 | Notebook spread with interview notes and a voice recorder, 16:9 | Syllabus · header frame | |
| P15 | Video call admissions chat, mentor at laptop, 21:9 | Admissions · header frame | |
| P16 | Researcher listening at a bakery counter, 3:2 | Field-notes post featured, Dates header | |

Images ≤300 KB, ≤2000px, webp; no cut-outs; no repeats on one page (About uses P08 only in its mentor list, P13 in header).

## 10. Scroll effects (from stage-a candidates)

| Effect | sp class | Where | Source | Trigger / time / easing |
|---|---|---|---|---|
| Pinned hero, sheet over it | `sp-parallax` | Hero frame (P01) `--sp-par:8%` (mobile 5%); Field day band (P06) `--sp-par:10%` (mobile 6%); inner T1 frames 6% | kikagaku hero `fixed -z-10` (token g) | CSS scroll-driven `view()`, linear |
| Section clip reveal (grey→ink) | `sp-reveal sp-reveal--wipe` | T2 numerals (syllabus rows, cohort dates, inner numerals) | kikagaku `data-scroll-clip` delay 1 | in view, 1.1s `cubic-bezier(.77,0,.175,1)`; delay via `sp-stagger` 0.12s steps |
| Lead lines in | `sp-reveal sp-reveal--up` (24px) | Why paragraphs, who cards (parent `sp-stagger`), stories, mentors heading | kikagaku gradient text fill (approximated) | in view, 0.8s `cubic-bezier(.23,1,.32,1)` |
| Counters | `sp-count` | Hero sheet "12", stats band 12/18/6/7 | ours | in view, 1.2s easeOutCubic |

No reveal on: hero (block 1), fees table, FAQ, forms, legal pages, mentor horizontal-scroll children. Reveal count ≤60% of home blocks.

### Parallax (required)
- **Hero:** outer Group `sp-parallax` with `figure>img` P01 as moving layer; foreground (sheet, H1) is outside the moving layer. `--sp-par:8%` desktop, 5% at <782px. Reference counterpart: kikagaku's pinned fixed hero with sheets sliding over.
- **Field day:** full-bleed Group `sp-parallax`, `figure>img` P06, foreground white card outside the layer. `--sp-par:10%`, mobile 6%.
- Check: `check-parallax.mjs` ≥6px delta desktop + mobile, 0 under reduced motion.

## 11. Forms (contract v1)

- Copy `pipeline/assets/forms/shippress-forms.php` → `inc/`, CSS/JS → `assets/` unchanged; require in functions.php.
- **Contact page:** after the address/hours block, `shippress_form_slot(['kind'=>'contact','fallback'=>$fallback])`, fallback = the existing ink pill `mailto:hello@kikitori-cohort.example` (label `_t('contact_email')`). CF7 then WPForms if present.
- **Admissions page** (enquiry): same contact slot below the 4 steps, same mailto fallback with subject "Cohort application".
- **Newsletter page (waitlist):** standalone page: H1 "Join the waitlist", 2 paragraphs (what you get: dates first, one email per cohort), then `shippress_form_slot(['kind'=>'newsletter','email'=>'hello@kikitori-cohort.example','label'=>_t('forms_email'),'submit'=>_t('forms_subscribe'),'notice'=>_t('forms_mail_notice'),'subject'=>_t('forms_mail_subject')])`. MailPoet (explicit ID) → MC4WP; CF7/WPForms only via explicit `shippress_form_id`.
- **Home block 12 (dark enrol band) and footer:** same newsletter slot. Never in the first screen; never `sp-reveal`.
- Fields: contact (plugin form) name, email, message, consent as provided; fallback = mailto button. Newsletter fallback: one required `type=email` input + submit, native mailto POST, notice "Opens your email app. Send the request to join the waitlist; you are not on the list yet."
- Tokens (light): `--sp-form-accent:#1F1F1F`, `--sp-form-on-accent:#FAFAF7`, `--sp-form-radius:999px` (buttons) / inputs 12px, `--sp-form-focus:#F5A300` (3px outline, offset 2px), `--sp-form-surface:#FFFFFF`, `--sp-form-text:#1F1F1F`, border `#C9C5BC`. Dark band: `--sp-form-accent:#F5A300`, `--sp-form-on-accent:#1F1F1F`, `--sp-form-surface:#2A2A2A`, `--sp-form-text:#FAFAF7`, focus `#FDE7B3`. Error `#B3261E` text + 2px border (dark: `#FF8A80`); success ink on `#FDE7B3` (dark: `#FDE7B3` text).
- i18n keys in all 5 languages (semantic, `L10N_SEMANTIC=1`): `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email`, plus waitlist page copy. Run form-runtime-check.php and `repo-gates.sh forms`.

## 12. Similarity table (target 80%)

| Dimension | Reference (token) | Ours |
|---|---|---|
| Header | white rounded card, inset 16px, h~80, r12 (c,d) | same: inset 16, h80, r12 |
| Header CTAs | outline pill 1px charcoal r999 + solid `#2F2F2F` pill (d) | outline pill 1px `#1F1F1F` r999 + solid `#1F1F1F` pill |
| Hero image | full-bleed aerial photo, pinned fixed (e,g) | framed 16:9 documentary photo r16, parallax 8% (plan forces framed) |
| Hero headline | bold 54px, tracking 12px, white centred (b) | Bricolage 700 72px, below photo, left (plan: below-photo) |
| Section words | Figtree 600 6.25rem / 4rem, lh 1 (b) | Bricolage 700 6.25rem / 4rem, lh 1, numerals |
| Section motion | clip reveal, delay 1; grey→ink (g) | sp-reveal--wipe 1.1s + stagger 0.12s; grey `#C9C5BC`→ink two-tone |
| Sheet over hero | white sheets slide over pinned hero (g) | sunflower sheet overlaps frame by 72px |
| Colour relation | white card + charcoal pills over dominant field (a) | white card + ink pills over sunflower/off-white |
| Shadows | none except H1 text-shadow (d) | none |
| Decoration | chevrons, external-link glyph (f) | chevron on "Syllabus" pill, ↗ on external links, week ticks |

## 13. Home acceptance checklist

- [ ] Header: inset white card r12, outline "Syllabus" + ink "Join the cohort" pills.
- [ ] Hero: framed P01 (not full-bleed), sunflower sheet overlaps ≥40px with 12 ticks, H1 below the photo, first H1 line above the fold at 1440×900.
- [ ] P01 and P06 parallax pass check-parallax (≥6px, 0 reduced motion); hero has no sp-reveal.
- [ ] T2 two-tone numerals ≥6.25rem at desktop in syllabus and dates.
- [ ] "Join the cohort" exact wording ×3 on home; no other CTA wording.
- [ ] 12 home images, all different; no text/logos in photos.
- [ ] Fees full width at ≥782px, price nowrap right; stacked at 390.
- [ ] 390: no overflow, no vertical/absolute labels over text.
- [ ] Newsletter slot in dark enrol band + footer, not in first screen, no reveal; dark tokens readable.
- [ ] ≥250 English words, ≥3 narrative paragraphs; facts match §7.
- [ ] First-screen saturation ≤55%; auto-gates pass.
