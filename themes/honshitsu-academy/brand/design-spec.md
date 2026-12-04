# Honshitsu Academy — Design spec (stage 1, design director)
Theme: honshitsu-academy · row b48-1 · type landing (track course) · archetype single-column-longform · palette scarlet vivid · font_direction sans · IMAGERY photo.
Reference (main): PayPay — https://paypay.ne.jp/ · Secondary: Maven — https://maven.com/ (course page). Tokens: `brand/reference-tokens.md` (all numbers below cite it as [tok a–g]). Screens: `brand/ref/`.
Industry: a twelve-week technical-writing course for API documentation teams who inherit unclear references. Landing page: one long conversion page, anchor menu, ONE repeated CTA = "Preview the syllabus" (→ #syllabus / newsletter waitlist page).

## 1. Signature techniques (borrowed, must be obvious)
| # | Source | What the reference does | Our home block | Shape / ratio / position / contrast | Must NOT be diluted |
|---|---|---|---|---|---|
| T1 | PayPay `start` band, https://paypay.ne.jp/ (`ref/scroll-paypay-7500.png`) | Full-width scarlet field, 3 white r10 step cards in a row, one white r6 button centred below | Block 6 "Twelve weeks" (#curriculum) | Full-bleed #FF0033 field, padding 80px top / 80px bottom [tok c 48/80 → we use 80/80 for 3-card height]; container 1080px; 3 equal white cards r10, gap 32px, each card: small white tab 64×22 r6-top hanging 22px above the card top with "Weeks 1–4" etc. in scarlet 13px/700; card body 32px padding, h3 24px/800 ink, 3 bullet lines; one white button r6 min-width 250px, ink text 17px/700 + chevron, centred 48px under cards. Bottom edge of band meets the next #F5F5F7 band with a 2px #16161C rule. | Scarlet must be the solid page-wide field (not a tint, not a stripe); cards pure white, no shadow; white button on scarlet. |
| T2 | PayPay `merit`, https://paypay.ne.jp/ (`ref/scroll-paypay-3600.png`) | 2×2 white r10 cards on #F7F7F7, big red numerals 01–04 hung half above the card's top-left edge, right column dropped | Block 5 "What you will be able to do" (#outcomes) | Band #F5F5F7, padding 120/120; grid 1080px, column gap 40px, row gap 64px [tok c]; right column offset `margin-top:56px`; numeral 64px/800 Manrope #FF0033, line-height 1, positioned `top:-32px; left:32px` (half above edge); card padding 48/32/32; text left 60%, 140px round high-key photo crop right (border-radius 50%). | Numerals must straddle the edge (half outside); the 56px stagger of the right column must be visible; numerals stay scarlet. |
| T3 | PayPay first-screen banner row, https://paypay.ne.jp/ (`ref/paypay-first.png`) | Pale strip with app CTA + badges, then 4 mini banner cards 178×200 r8 in four grounds | Block 2 "CTA strip" + Block 3 "Four modules" | Strip #F5F5F7 full width, 28px vertical padding, centred: scarlet button "Preview the syllabus" r6 + 2 ink chips r999 ("12 weeks", "Cohort of 24"). Then 4 cards 178×200 (ratio 0.89) r8, gap 24px, centred row; grounds: #FF0033 (white text), #16161C (white text), #FFFFFF + 1px #E5E5E5 hairline (ink text), #FFE3E8 pale pink (ink text). Each: module no. 13px/700, title 24px/800 (Read / Rewrite / Review / Ship), 1 line 14px. | Four DIFFERENT grounds; exact small poster proportion (not stretched to 4 equal wide columns); centred cluster with white space either side at 1440. |
| T4 support | PayPay decoration [tok f] | Pink dot-grid triangles, amber ring, solid dots, SCROLL circle arrow | Hero photo corner, outcomes band, close band | Dot grid 85px triangle of 4px #FFB0BE dots at 12px pitch; 24px amber #FFC23D outline ring 2px; 12px solid #FF0033 dot. Inline SVG in markup (no CSS content text). | Max 3 decor items per section. |
| Maven (secondary) | https://maven.com/ course page | Sticky anchor tabs, syllabus accordion of outline cards, sticky enrol card | Header anchor menu (sticky), Curriculum page accordion, Fee card | Sticky header with anchor links; accordion = core/details in outline cards r10 1px #E5E5E5 with chevron. | — |

### Continuation on inner pages (≥4)
- **Curriculum** (`/curriculum/`): T1 scarlet band at top with the 3 white phase cards (same tabs), then 12 week accordion (Maven) below.
- **Sample module** (`/sample-module/`): T2 hung numerals 01–04 on the four lesson steps of Module 2 "Rewrite".
- **Instructors** (`/instructors/`): T3 mini posters — one 178×200 poster per instructor fact block (4 grounds), plus photos.
- **Fees & dates** (`/fees/`): T1 band as the enrolment steps (Preview → Apply → Start) + white button.
- **Newsletter / waitlist** (`/newsletter/`): T3 pale strip + scarlet close band look; form in white card on scarlet (no reveal).
- **About** (`/about/`): T2 hung numerals for the four principles.

## 2. Key visual concept
**(1) Reference first screen.** PayPay's hero is a bright, softly blurred everyday shop ground; a sharp hand holds a phone with the app open at the right; a bold three-line headline sits to the left with no frame; below, a pale strip with "Get the app" + two black badges, and a centred row of four colourful mini banner cards. Story: "paying is quick and easy — just your phone." Signature motion: cards fade up in 0.2s steps (50px, 1s ease), illustrations/badges pop with an overshoot scale (0 → 1.085 → 1, 1400ms), small icons float [tok g].
**(2) Our translation (same scene type, composition concept and motion, photo imagery).** A bright, soft-focus white desk by a window; one SHARP hand of an instructor marks a printed endpoint list (an abstract list of lines, no legible text) with a red pen beside an open laptop. Story: "an unclear API reference becomes a clear one in twelve weeks." The hand-held object (phone → printed reference + red pen) is the product moment. Composition is converted to the row's split-photo-left: photo occupies the left column, headline beside it (not on it), stats row at the foot. Motion: module posters rise in 0.12s steps; a scarlet "12 weeks" disc pops onto the photo corner with overshoot; stats count up; photo drifts by parallax.
**(3) KV checklist (all must be implemented and visible in the first screen / first scroll at 1440×900):**
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Sharp hand holding phone | Instructor's hand marking a printed endpoint list with a red pen | Hero column 1 (left third), 4:5 crop, full column height | `sp-parallax` (photo layer only, --sp-par:8%) | `hero-hand-redpen.webp` |
| 2 | Blurred bright shop ground | Out-of-focus pale desk, laptop, window daylight — inside the same photo | Background of hero photo | (same layer) | `hero-hand-redpen.webp` |
| 3 | 3-line bold headline, no frame | Ink headline 4.5rem/800 Manrope, 3 lines, "clear" in scarlet; 30-word lede; scarlet CTA | Hero column 2 (centre third) beside the photo | none (no reveal in hero) | — |
| 4 | Pale strip + two badges | #F5F5F7 strip: "Preview the syllabus" + chips "12 weeks" / "Cohort of 24" | Full width under hero stats row | none | — |
| 5 | Four mini banner cards | Four module posters Read / Rewrite / Review / Ship (scarlet / ink / white / pink) | Centred row under the strip | `sp-stagger` + `sp-reveal--up` | — |
| 6 | Dots, rings, pop-in badge | Dot grid + amber ring + scarlet disc "12 weeks" (120px circle, white 15px/800 text) | Hero column 1, lower-right corner overlapping photo edge by 24px (desktop only; on mobile static below photo, not overlapping text) | `sp-reveal--zoom` | inline SVG |
| 7 | Scarlet emphasis numerals ("76 million users") | Stats row: 3 cells on #FF0033 — "412 graduates", "96% finished all 12 weeks", "38 teams" | Hero foot, full width | `sp-count` | — |
Hero column 3 = white "Next cohort" preview card (see §3). All three image items above are in the image list (§9).

## 3. First screen composition
`hero_composition: split-photo-left · hero_text: beside-photo · hero_footer: stats-row · hero_fingerprint: split-photo-left/beside-photo/stats-row`
- **split-photo-left**: three equal columns (first_screen three-equal-columns) inside a 1320px container on white: column 1 = photo `hero-hand-redpen.webp`, aspect 4:5, r12, `object-fit:cover; object-position:40% 50%`, height ~560px; it is the ONLY photo and it sits left. No full-bleed photo; nothing laid over the photo except the decorative disc/ring at its outer corner.
- **beside-photo**: column 2 holds eyebrow "API documentation course · Cohort 7" (14px/700 scarlet), H1 (4.5rem/800, lh 1.08, -0.02em, ink, 3 lines: "Turn unclear / API references / into *clear* ones." — "clear" #FF0033), lede 18px/1.6 #26262B ~30 words, primary button scarlet r6 "Preview the syllabus", text link "See the twelve weeks →". Column 3 = white card r10 with 1px #E5E5E5: "Next cohort" label, start date "Starts 11 Feb 2027", "12 weeks · 2 live sessions a week", fee "€1,480 per seat", a secondary outline button "View syllabus" (Maven). Vertically centred against the photo.
- **stats-row**: directly under the three columns, full-bleed #FF0033 band 120px tall, 3 equal cells divided by 1px rgba(255,255,255,.35): numeral 3rem/800 white `sp-count`, label 15px/600 white. Then the pale CTA strip (T3).
- At 1440×900: header (2 tiers, 56+52px) + hero 600px + stats 120px fit ~900px; scarlet share = stats band + button + disc ≈ 22–30% (limit 55%).
- Mobile 390: stack photo (4:5 → 1:1 crop, 100% width) → text → card → stats (3 rows). No vertical writing, no absolutely positioned labels overlapping text; disc becomes inline static under photo.

## 4. Home blocks (order, landing-longform)
| # | Block (anchor) | Purpose | Layout | Photo(s) | Copy |
|---|---|---|---|---|---|
| 1 | Hero (#top) | KV, story | §3 three columns + stats row | hero-hand-redpen | H1 + 30 w lede + card |
| 2 | CTA strip | repeated action #1 | T3 pale strip | — | 1 line + chips |
| 3 | Four modules (#modules) | 12 weeks in 4 posters | T3 4×178×200 | — | 4×(title+1 line) |
| 4 | Why references fail (#problem) | narrative | 2 columns: left 5/12 text (3 short paragraphs, ~140 words), right 7/12 wide photo 3:2 r12 | problem-inherited-docs | 140 words |
| 5 | Outcomes (#outcomes) | four skills | T2 2×2 hung numerals on #F5F5F7, round crops | outcome-glossary, outcome-review-pair, outcome-example-code, outcome-changelog | 4×40 words |
| 6 | Twelve weeks (#curriculum) | curriculum | T1 scarlet band, 3 phase cards + white button "Preview the syllabus" | — | 3×3 bullets |
| 7 | Sample module (#sample) | proof of teaching | full-width photo band `sp-parallax` (sample-workshop, 21:9, 520px tall) with a white r10 card at left (not over text-critical photo area) describing Module 2 "Rewrite an endpoint page" + 4 numbered steps | sample-workshop | 90 words |
| 8 | Instructors (#instructors) | 2 lead instructors (not a team grid) | 2 rows alternating: photo 4:5 r12 left/right, text 2/3 | instructor-maren, instructor-tomas | 2×60 words |
| 9 | Fee & dates (#fees) | one card (Maven enrol card) | centred 720px white card r10 on #F5F5F7; price list rows (table, nowrap right) + one scarlet button | — | 4 fee rows |
| 10 | FAQ (#faq) | objections | core/details accordion, outline cards r10 | — | 6 Q&A |
| 11 | Close (#preview) | repeated action, waitlist | scarlet #FF0033 band, white headline 3rem, photo cohort-room 3:2 r12 right, newsletter slot form in white card left (NOT first screen, no reveal) | cohort-room | 40 words |
Footer: ink #16161C, 4 columns, legal links. Home photo positions: hero, problem, 4 outcome crops, sample, 2 instructors, cohort-room = **10** (≥8).

### Comparison with recent themes
| Theme | Order | Why ours differs |
|---|---|---|
| Jikai Audio | full-bleed photo+docked panel → formats 4 photo cards → reel → index → reasons → diagram → story → journal → CTA | Ours: split 3-column hero, no full-bleed photo, poster row of non-photo cards, scarlet band |
| Koeage Academy | diagonal photo hero → tick rail → change → mint method strip → hours → coaches → fee → talks → room → journal → close | Same course track but: no rail, no peeking slides; curriculum is a solid scarlet field with hung tabs; no journal on home; 2 instructors not a coach grid |
| Sousa Studio | tile wall → giant word + filter rail → split band | No tile wall, no giant word |
| Tsutaeru Bureau | stone tile wall → caps question → log panel → black opener | No tile wall, white/grey alternating bands |

## 5. Inner pages (≥8)
1. **Curriculum** — T1 band (3 phases) + 12-week accordion (week, topic, deliverable, 2 sessions); photo curriculum-desk.
2. **Sample module** — Module 2 "Rewrite": before/after endpoint description (code-styled text, not a screenshot), T2 numerals for 4 steps; photo sample-before-after.
3. **Instructors** — Maren Holt, Tomás Ferreira full bios + 4 guest reviewers short entries (2-column text list, no photo grid); T3 posters.
4. **Fees & dates** — price table (all 6 rows), cohort dates, refund policy, T1 steps Preview → Apply → Start.
5. **About** — founding 2019, studio in Rotterdam, principles with T2 numerals; photo about-studio.
6. **Stories (news / posts list)** — 4 graduate stories as posts with category "Stories" + tags; featured images.
7. **Article** single — story template, pale band, photo 3:2.
8. **Newsletter / waitlist** — standalone signup page (form contract), T3 strip.
9. **Contact** — form slot + mailto fallback, address and hours.
10. Privacy, Terms, Thanks (legal; no reveal).

## 6. Palette
| Role | Hex | Share | Source |
|---|---|---|---|
| Scarlet (fields, numerals, CTA) | #FF0033 | ~14% page / 25–30% first screen | PayPay logo red #FF0033 [tok a]; field red #F24F4F swapped for logo red because the row hex is #FF0033 and vivid energy asks a purer red |
| Deep scarlet (hover, focus) | #D90029 | ~1% | −15% L of #FF0033 |
| Ink | #16161C | ~14% (footer, posters, text) | PayPay text #242323 darkened (−5%) for contrast; replaces blue CTA #3895FF (no second hue) |
| White | #FFFFFF | ~50% | [tok a] |
| Pale grey band | #F5F5F7 | ~18% | #F7F7F7 [tok a] −1% |
| Pale pink (poster, dots) | #FFE3E8 / #FFB0BE | ~1% | #FFA5A5 [tok f] |
| Amber ring | #FFC23D | <1% | #FFC24A [tok f] |
| Body / notes text | #26262B / #6B6B73 | — | #242323 / #606060 [tok b] |
| Hairline | #E5E5E5 | — | [tok d] |
First-screen saturated limit 55% (vivid); target 25–30%. White text on #FF0033 only ≥18px bold (contrast 4.0:1 → large text only); body text never on scarlet below 18px.

## 7. Type (font_direction: sans)
- Latin display: **Manrope** 700/800 (theme.json fontFace, woff2, latin). Latin body: **Figtree** 400/600.
- Display stack: `"Manrope", "Noto Sans TC", "Noto Sans JP", system-ui, sans-serif`; body stack: `"Figtree", system-ui, -apple-system, "Segoe UI", sans-serif`.
- zh-TW: `:root:lang(zh*)` display = `"Manrope", "Noto Sans TC", sans-serif` (bundled subset of Noto Sans TC 700), body = system Chinese sans (`"PingFang TC", "Microsoft JhengHei", sans-serif`, no bundled zh/ja). ja: display `"Manrope", "Noto Sans JP", sans-serif` (subset 700), body `"Hiragino Sans", "Yu Gothic", sans-serif`. No serif/ anywhere.
- All fonts via theme.json fontFamilies + fontFace (editor = frontend), copy shared/inc/editor-lang.php if `:lang(` used; zh/ja subsets via the Hokuto/Hada method.
- Scale (from [tok b], scaled up to row minimum): xx-large 4.5rem (72px, H1, ≥4.25rem) /800/1.08/-0.02em; x-large 2.75rem (44px; PayPay h2 42px) /800/1.25; large 2.25rem (h3 35px→36) /800/1.3 scarlet allowed; medium 1.5rem card titles (20→24) /800; body 1.0625rem (17px; PayPay 16) /400/1.65; small 0.875rem notes #6B6B73. Numerals T2 4rem/800. CJK: headings ×0.75, body line-height 1.85; de/fr `hyphens:auto`. No uppercase, letter-spacing normal (headlines −0.02em).

## 8. Responsive
- 390px first screen: no vertical text, no absolutely positioned labels over text; disc/decor static or hidden; H1 clamp(2.5rem, 9vw, 4.5rem).
- Price table at ≥782px: full container width (720px card → table 100% of card), price column `white-space:nowrap; text-align:right`, never clipped; on <782px every table becomes stacked rows (label above value).
- Posters: 4 in a row ≥960; 2×2 at 600–959; on 390 horizontal 2×2 at 165×184 (keep 0.89 ratio). T2 grid → 1 column, right-column offset removed, numerals still hung. T1 cards stack, tabs stay.
- No horizontal overflow (parallax layers clipped by parent `overflow:clip`).

## 9. Images (15, all photo, none cut out)
STYLE (identical for every image): `high-key bright documentary photograph, white desk and pale-grey room, soft window daylight, shallow depth of field, natural skin tones, clean modern international-neutral setting, diverse adults, printed pages with abstract unreadable lines, red pen marks, laptops with blurred screens, no text, no logos, no readable screens, no Japanese elements, 35mm lens, airy, subtle scarlet accents`
| # | File | Subject / composition | Used on | Home? |
|---|---|---|---|---|
| 1 | hero-hand-redpen.webp | Close-up of an instructor's sharp hand marking a printed endpoint list with a red pen, laptop and window blurred behind; 4:5 | Home hero col 1 | ★ |
| 2 | problem-inherited-docs.webp | Writer at a desk surrounded by stacked printed reference pages, puzzled, 3:2 | Home #problem | ★ |
| 3 | outcome-glossary.webp | Sticky notes arranged in a grid on white wall, hand placing one; 1:1 | Home outcome 01 | ★ |
| 4 | outcome-review-pair.webp | Two writers reviewing a page together, one pointing; 1:1 | Home outcome 02 | ★ |
| 5 | outcome-example-code.webp | Laptop on white desk with blurred code-like lines, coffee cup; 1:1 | Home outcome 03 | ★ |
| 6 | outcome-changelog.webp | Hand ticking a printed checklist with red pen; 1:1 | Home outcome 04 | ★ |
| 7 | sample-workshop.webp | Wide bright workshop room, cohort at a long table with laptops and printouts, 21:9 | Home #sample (parallax) | ★ |
| 8 | instructor-maren.webp | Woman in her 40s, instructor, standing by whiteboard (blank), 4:5 | Home #instructors, Instructors | ★ (home) |
| 9 | instructor-tomas.webp | Man in his 30s, instructor, seated with printed pages, 4:5 | Home #instructors, Instructors | ★ (home) |
| 10 | cohort-room.webp | Small group laughing over a printed draft, 3:2 | Home close band | ★ |
| 11 | curriculum-desk.webp | Overhead of desk with 12 numbered blank cards arranged, 16:9 | Curriculum | |
| 12 | sample-before-after.webp | Two printed pages side by side, one heavily marked in red, 3:2 | Sample module | |
| 13 | about-studio.webp | Bright studio space with long white tables and plants, 16:9 | About | |
| 14 | story-graduate.webp | Writer presenting to a small team at a screen (blurred), 3:2 | Stories posts / Article | |
| 15 | contact-window.webp | Empty bright meeting room with a laptop and notebook, 3:2 | Contact / Newsletter | |
Instructor photos repeat only across different pages (not within one page). ≤300 KB, ≤2000px, webp.

## 10. Fixed facts (site-wide, all 5 languages)
- Name: Honshitsu Academy; founded 2019; studio: 14 Wijnhaven Quay, 3011 Rotterdam (fictional address); classes online + optional studio days.
- Office hours: Mon–Fri 09:00–17:00 CET; live sessions Tue & Thu 16:00–17:30 CET.
- Cohort: 12 weeks, 4 modules (Read wk1–3, Rewrite wk4–6, Review wk7–9, Ship wk10–12), 24 seats, Cohort 7 starts 11 Feb 2027, applications close 20 Jan 2027.
- Stats: 412 graduates · 96% finished all 12 weeks · 38 teams (cohorts 1–6, own records; no guarantees).
- Prices (EUR, 6 rows): Individual seat €1,480 · Team of 3 €3,990 · Team of 6 €7,560 · Syllabus preview (free) €0 · Single module (self-paced) €390 · 1:1 reference review (90 min) €260.
- People (7): Maren Holt (lead instructor, founder), Tomás Ferreira (instructor, OpenAPI), Ines Bakker (programme manager), guest reviewers Kwame Mensah, Lina Sørensen, Arjun Mehta, Chloé Martin.
- Stories (4): payments-team glossary rebuild; logistics API changelog; health-data SDK quickstart; open-source maintainer review loop (fictional companies, no real brands).
- Process: Preview syllabus → Apply (15-min call) → Start week 1.

## 11. Scroll effects
| Block | sp class | Source | Reference trigger / time / easing | Ours |
|---|---|---|---|---|
| Four modules (#3), outcomes cards (#5), T1 cards (#6) | `sp-stagger` + `sp-reveal--up` | PayPay fade-in [tok g] | scroll > top − vh + 200px; 50px; 1s ease; 0.2s nth-child steps | --sp-dist 24px (≤30), --sp-dur 0.9s, stagger 0.12s step |
| Hero disc, close disc | `sp-reveal--zoom` | PayPay scale pop [tok g] | top − vh + vh/4; 0 → 1.085 → 1; 1400ms | zoom with overshoot easing `cubic-bezier(.34,1.56,.64,1)` via CSS var, 0.9s |
| Hero stats | `sp-count` | PayPay "76 million" emphasis | — | 1.2s easeOutCubic |
| Sample band, hero photo | `sp-parallax` | ours (PayPay has none; reproduces the depth of its sharp-hand-on-blur photo) | — | see §12 |
Hero text: no reveal. Forms, fee table, FAQ, legal: no reveal. Maven sticky tabs = CSS `position:sticky` header only.

## 12. Parallax (required)
- **Hero column 1**: Group `.hk-hero-photo.sp-parallax` with `figure>img` hero-hand-redpen; foreground = nothing inside (text is in column 2); `--sp-par: 8%` desktop, `6%` ≤781px. Parent `overflow:clip`, r12.
- **#sample band**: Group `.sp-parallax` full width, 520px tall (360px mobile), image sample-workshop as `.sp-parallax__layer`; foreground white card is a sibling outside the moving layer; `--sp-par: 10%` desktop, `6%` mobile.
- Reference equivalent: PayPay's sharp hand over a blurred ground creates depth; we turn that into scroll-linked depth. reduced-motion / `?sp-static` / editor: static. Must pass check-parallax.mjs (≥6px).

## 13. Form contract v1
- **Contact** page: `shippress_form_slot` (type contact) in the right 7/12 column under the heading "Ask about the course"; fields (via CF7/WPForms when present): name*, work email*, team size (select 1 / 2–3 / 4–6 / 7+), message*, consent checkbox*; fallback = existing mailto button `mailto:hello@honshitsu.example?subject=<_t contact subject>` with class kept, never linking to /contact/. Left column: address, hours, response time "within 2 working days".
- **Newsletter (waitlist)** standalone page `/newsletter/`: white card r10 on #FF0033 band; `shippress_form_slot` newsletter: email* + submit "Join the waitlist"; MailPoet / MC4WP first, CF7/WPForms only with explicit newsletter form id; no-plugin fallback = native form, required email input, mailto POST with the typed address, notice: "This opens your email app to send the request — you are not subscribed until we reply."
- **Home close band (#11)** and **footer** subscribe: same newsletter slot (email + submit). Not in first screen; no reveal on any form.
- Tokens → `--sp-form-*`: bg #FFFFFF, text #16161C, border 1px #C9C9CF r6, focus 2px #FF0033 outline + 2px offset, label 14px/600, submit bg #FF0033 / text #FFF / hover #D90029, error #D90029 text + border, success #0B7A3E on #EAF7EF. Dark ground (scarlet/ink): input stays white, label white, submit on scarlet = #16161C bg / white text; error message on white pill so it stays readable.
- Five-language semantic keys (en, zh-TW, ja, fr, de): labels, placeholders, submit, mailto subject, fallback notice, success, error, consent.

## 14. Home acceptance checklist
- [ ] Hero = split-photo-left / beside-photo / stats-row; photo left third, headline centre, preview card right; no text on photo.
- [ ] Scarlet stats row with 3 counting figures directly under hero.
- [ ] Pale strip + 4 posters 178×200 in 4 different grounds, centred.
- [ ] T2: numerals 64px scarlet half above card edges, right column dropped 56px.
- [ ] T1: full-width #FF0033 band, 3 white cards with hanging tabs, one white button.
- [ ] Parallax visible in hero photo and #sample band; check-parallax pass.
- [ ] One CTA label "Preview the syllabus" repeated ≥4 times (hero, strip, T1, close) + sticky header button.
- [ ] ≥10 photos, none repeated on home; ≥250 English words, ≥3 narrative paragraphs.
- [ ] Fee card table: nowrap right-aligned prices at 800 & 1280; stacked at 390.
- [ ] First-screen saturation ≤55%; H1 4.5rem Manrope 800; Figtree body.
- [ ] Mobile 390: no overlapping labels, no horizontal scroll.
- [ ] Facts match §10.

## 15. Similarity target (~80%) — tokens
| Dimension | Reference (token) | This theme |
|---|---|---|
| Primary field colour | #F24F4F field / #FF0033 logo [a] | #FF0033 |
| Ground alternation | #FFF / #F7F7F7 [a] | #FFF / #F5F5F7 |
| Text | #242323 / #606060 [a,b] | #26262B / #6B6B73, ink #16161C |
| H1 | 50px/700 lh1.59 [b] | 72px/800 lh1.08 (row minimum 4.25rem) |
| H2 / H3 | 42/700, 35/700 red [b] | 44/800, 36/800 scarlet allowed |
| Body | 16/400 lh1.4 [b] | 17/400 lh1.65 |
| Card grid | 1080, gaps 40/64 [c] | 1080, gaps 40/64 |
| Start band padding | 48/80 [c] | 80/80 |
| Card radius | r10, no shadow [d] | r10, no shadow |
| Photo radius | r12 [d] | r12 |
| Banner cards | 178×200 r8 [d,e] | 178×200 r8 |
| Button | r6, 250 min [a,d] | r6, 250 min |
| Numerals | 48px/700 red hung [f] | 64px/800 #FF0033 hung half |
| Decor | dot grids 85px, ring 24px, dots 12px [f] | same sizes |
| Fade-in | 50px, 1s ease, 0.2s steps [g] | 24px, 0.9s, 0.12s steps (sp limits) |
| Pop | 0→1.085→1, 1400ms [g] | sp-reveal--zoom overshoot 0.9s |
| Header | 2 tiers 60+60, hairline [c,d] | 2 tiers 56+52, hairline |
Photos and copy are our own; no PayPay/Maven assets, text or logos.
