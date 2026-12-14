# Design spec — Shanai Academy (shanai-academy, plan row b54-5)

Course theme (type `business`, category education-classes, track course) for a six-week cohort course that teaches in-house communications teams to write memos people finish and to run town halls people stay for. Live cohorts (weekly online workshop + one rehearsal day); enrolment by request, not a web shop — no WooCommerce/Tutor LMS needed (declared compatible only). Five languages: en, zh-TW, ja, fr, de.

- Reference (primary): https://www.hyperisland.com/ — bold education site: two-row ruled masthead with split wordmark and a loud tab, documentary people-at-work hero with an 8px accent band and a square corner badge, heavy stats trio, black stage with stacked white 3px-framed cards. Screens: `ref/scroll-hi-first.png`, `scroll-hi-s900.png`, `scroll-hi-s1800.png`, `scroll-hi-s3600.png`.
- Secondary: https://www.duolingo.com/ — only the green relation, the media-left / text-right split and the tactile button with a 4px lower edge. Its illustrations and owl are NOT used. Screens: `ref/scroll-duo-*.png`.
- Imagery: **photo** (IMAGERY = photo in stage-a.md). Documentary, high-key, real people at work. STYLE string in §9. No illustration.
- Tokens: every number below comes from `brand/reference-tokens.md`, cited as `tok(a)`…`tok(g)`. Photos and copy are our own; no reference images, text or logo.
- Plan row rules followed: palette vivid (emerald / white on deep green), first-screen saturation ≤55%, font_direction **sans** (Manrope / Public Sans, CJK Noto Sans TC / JP), hero fingerprint `split-photo-left/beside-photo/stats-row`, archetype sticky-media, page_structure alternating-longform, top-bar nav, header required.

---

## 1. Signature techniques (3 + 1 support, all obvious at first glance)

### T1 — Ledger masthead: two ruled rows, wordmark split into two cells, emerald tab docked at the nav end (hyperisland header, `scroll-hi-first.png`, tok(c), tok(d))
- Reference: white header in two rows — logo row 84px with the wordmark "HYPER | ISLAND" set in two cells divided by a full-height black vertical rule; nav row 44px below; 3px black rules at the top, between the rows and at the bottom; an orange "TOOLBOX" tab (≈160×44, flat, black caps) docked flush at the right end of the nav row between two 3px rules.
- Ours (global header, every page): 
  - Row 1 (height 84px ≥782px, 56px below): two equal cells `grid-template-columns: 1fr 3px 1fr`. Left cell right-aligned "SHANAI", right cell left-aligned "ACADEMY", each with 32px inner padding from the rule; middle = 3px `#08140F` full-height rule. Manrope 800 uppercase, `font-size: clamp(1.5rem, 4vw, 3.25rem)`, line-height 1, letter-spacing −0.01em, colour `#08140F`. Both cells are links to home. Written as two editable paragraphs in the header template part (not CSS `content`).
  - Row 2 (44px): nav links left (Course · Formats & fees · Tutors · Stories · For teams · Journal), Public Sans 700 15px uppercase, letter-spacing .42px, gap 44px; language switcher (text, 13px caps) right; then the **tab "ENROL"**: 160px wide (auto in fr/de, min 160), full 44px height, background `#009E60`, text `#08140F` Manrope 800 15px caps letter-spacing .48px, 3px `#08140F` rules on its left and right, flush to the container's right edge. Links to `/enrol/`.
  - Rules: 3px `#08140F` at the very top, between rows, and under row 2. Header ground `#FFFFFF`. Not sticky.
- Must not be softened: rules really 3px and pure ink; the wordmark really split by the vertical rule and as big as 3.25rem at ≥1280; the tab really solid emerald, full row height, flat (radius 0).
- Mobile (≤781px): row 1 keeps two cells and the rule (1.5rem); row 2 = menu button (core navigation overlay, "MENU" caps) left + tab "ENROL" right (120px). No vertical type.
- Inner-page continuation — **ruled split head**: every inner page opens with a white band framed by 3px ink rules (top and bottom) holding the page title split into two cells by a 3px vertical rule, same grid as row 1: e.g. "SIX | WEEKS" (Course), "FORMATS | & FEES", "THE | TUTORS", "TEAM | STORIES", "FOR | TEAMS", "ENROL | NOW", "ASK | US" (Contact), "FRIDAY | MEMO" (Newsletter), "OUR | STORY" (About), "COMMON | QUESTIONS" (FAQ). Size `clamp(2.25rem, 5vw, 4.25rem)`, height 140px desktop / auto mobile (cells stack only if a word would overflow: at ≤599px font 2rem, still two cells). Under it, a one-line lead (Public Sans 20px). Used on all 11 inner pages.

### T2 — Photo foot band + square corner badge (hyperisland hero foot, `scroll-hi-first.png`, tok(f))
- Reference: an 8px orange band across the foot of the hero photograph; a 90×90 flat orange square docked to the photo's bottom-right corner, sitting on the band, holding a big thin numeral "30" top-left and two lines of tiny caps bottom-right ("YEAR / ANNIVERSARY").
- Ours (home hero): an **8px `#009E60` band** under the hero photo across the full hero width (both columns) and a **96×96 `#009E60` square badge** docked to the photo's bottom-right corner (badge bottom edge sits on the band; right edge flush with the photo/panel seam, 0 inset). Badge content: numeral "42" Manrope 300 48px line-height 1, top-left with 8px padding; bottom-right two caps lines "NEXT COHORT" / "1 MAR 2027", Public Sans 700 10px letter-spacing .06em, `#08140F`. The badge is outside the parallax layer (static).
- Must not be softened: band exactly 8px and full-bleed under the hero, badge square (radius 0), solid emerald, numeral big and thin against tiny caps — same contrast of scale as the reference.
- Mobile: badge is not absolutely positioned; band + badge merge into one in-flow emerald strip 48px tall under the photo: "42" (Manrope 300 28px) + "NEXT COHORT · 1 MAR 2027" (11px caps), ink text, left-aligned with 20px padding.
- Inner-page continuation — every photo-headed inner page (About, Course, Formats & fees, Tutors, Stories, For teams, Enrol, Contact) has its head photo (framed, 3px ink) with the 8px emerald foot band and a 96px badge at the bottom-right: About "2017 / FOUNDED", Course "06 / WEEKS", Fees "€1,450 / PER PERSON", Tutors "05 / TUTORS", Stories "03 / TEAMS", For teams "12 / SEATS MAX", Enrol "24 / SEATS", Contact "1 / WORKING DAY REPLY". Home lesson photos carry a smaller 64px badge with the week number ("01–02", "03", "04–05/06" see §4).

### T3 — Ink stage with stacked white framed cards (hyperisland "Choose your path forward", `scroll-hi-s1800.png`, tok(c), tok(d), tok(f))
- Reference: centred heavy caps H2 + one-line sub on white; under it a black block 1080px wide; inside, left column (≈45%) an orange caps eyebrow, white heavy heading, short white line; right column 2 stacked white cards (≈535 wide, 30px gap) with 3px-frame feel, caps black label, one sentence, underlined bold "Explore …" link with →.
- Ours (home block 4 "Formats"): centred H2 "ONE COURSE, THREE ROOMS" (display-l caps) + one-line sub, on white. Below, a **`#0B3B2A` stage** max-width 1080px, padding 40px (56px top/bottom), `grid-template-columns: 5fr 6fr`, gap 64px. Left: eyebrow "FORMATS" (`#4FD99A`, 15px caps 700), heading "Learn beside other teams, or bring your own." (h3 2rem white 800), 2 lines white 17px. Right: **3 stacked white cards**, 30px gap, `#FFFFFF`, 3px solid `#08140F` border, radius 0, padding 24px 24px 28px: caps label (Manrope 800 15px, `#08140F`), one sentence + one fact line (duration · price), underlined link "See the format →" (Public Sans 700 16px, underline 2px offset 4px, 16px arrow).
  - Card 1 OPEN COHORT — "Six weeks with people from other companies; one live workshop a week." · 6 weeks · €1,450 per person
  - Card 2 PRIVATE TEAM COHORT — "The same six weeks for your own team, with your real memos." · up to 12 people · €14,800
  - Card 3 TOWN-HALL CLINIC — "One day to rewrite and rehearse your next all-hands." · 1 day · €3,900
- Must not be softened: stage is truly dark and solid (no gradient, no photo), cards pure white with ink frames, label caps; stage inset (not full-bleed) — white visible left and right at ≥1280.
- Mobile: stage full width minus 20px gutters, padding 24px, one column (heading then cards).
- Inner-page continuation: Course ("What every week includes": workshop / feedback / hand-in), Formats & fees (the same 3 cards, full text), For teams (3 cards: Private cohort / Town-hall clinic / Memo review), Enrol ("Before you send": 3 cards: What to include / What happens next / Who answers), FAQ (3 cards linking to Fees, Enrol, Contact).

### T4 (support, small) — heavy stats trio + pressed button
- Stats trio (hyperisland 10M / 40+ / 2000, `scroll-hi-s900.png`): 3 equal cells, numerals 48px heavy, 14px caps labels. Ours = the hero footer (see §3), also on About ("2017 / 41 / 236").
- Duolingo tactile button: our one CTA "Enrol in cohort 42" is the reference pill (radius 64px, 3px ink border, padding 14px 40px, 16px heavy caps) + Duolingo's 4px lower edge: `box-shadow: 0 4px 0 #08140F`; `:active` → `translateY(4px)` and shadow 0, .1s. Fill `#009E60`, text `#08140F`.

T1 on 11 inner pages, T2 on 8, T3 on 5 — every signature continues on ≥4 inner pages.

---

## 2. Key visual concept

### (1) Reference first screen — concept, story, signature motion
hyperisland.com opens under its two-row ruled masthead (split wordmark, orange TOOLBOX tab) on a full-width, dimmed documentary photograph of colleagues working at a table — real people mid-task, one leaning in, one looking at a shared page. A huge condensed white three-line headline about learning, working and leading sits over the left half, with a short lead and two pill buttons (orange filled, white). An orange 8px band closes the hero and a square orange "30 year anniversary" badge is docked at its bottom-right corner. Story: *real people learn by doing the work together, and lead better for it.* Signature motion: the photograph is a muted, slowly moving looping video behind the static type — the scene is alive, the type is still; no scroll animations elsewhere.

### (2) Our transformation — town-hall and memo writing course for in-house comms teams
Same image type (documentary photograph of colleagues mid-task), same story (people learn by working on the real thing together), same motion idea (the scene moves slowly, the type stays still), translated into a **newsroom memo wall**: two in-house communicators standing at a wall of pinned printed memo drafts, one marking a line through a paragraph with a pen while the other reads. The plan's composition `split-photo-left/beside-photo/stats-row` turns the full-bleed photo into the left 52% column; the white headline moves beside it onto a solid deep green panel (`#0B3B2A`), which gives the same white-on-dark weight the dimmed photo gave the reference. The looping video becomes a slow `sp-parallax` drift of the photo inside its frame. The orange band and anniversary badge become the emerald band and the "42 / NEXT COHORT" badge. The reference's two pill buttons become one pressed emerald pill (the plan's "single way to enrol"). The stats trio, which the reference shows just below, is pulled up as the hero footer (cohorts / weeks / teams).

### (3) KV checklist (all implemented and visible in the first screen at 1280×800 and 390×844)

| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Dimmed documentary photo of colleagues working at a table | Documentary photo: two communicators at a pinned memo wall, one striking a line with a pen | Left 52% of hero, full hero height, no text on it | `sp-parallax`, `--sp-par: 6%` (slow drift = the looping video) | hero-memo-wall.webp |
| 2 | Huge condensed white 3-line caps headline | "MEMOS / PEOPLE / FINISH." Manrope 800 caps 4.75rem, white, 3 lines, preceded by eyebrow "SHANAI ACADEMY · WRITING FOR IN-HOUSE TEAMS" | Right column on deep green panel, top-aligned with 64px padding | none (no reveal in hero) | — |
| 3 | Orange 8px band at hero foot | Emerald `#009E60` 8px band | Full hero width under photo + panel | none | — |
| 4 | Square orange "30 year anniversary" badge at bottom-right | 96×96 emerald badge "42 / NEXT COHORT 1 MAR 2027" | Docked to the photo's bottom-right corner, on the band | none | — |
| 5 | Stats trio 10M / 40+ / 2000 with caps labels | Stats row "41 COHORTS SINCE 2017 · 6 WEEKS · 236 TEAMS" | Hero footer: bottom of the right column, 3 equal cells | `sp-count` on numerals (1.2s easeOutCubic) | — |
| 6 | Two pill CTAs, 3px ink border | One pressed emerald pill "Enrol in cohort 42" + underlined text link "See the six weeks ↓" | Right column under the lead | press on `:active` (.1s) | — |

Every image named here is in §9.

---

## 3. First-screen composition

**hero_composition: split-photo-left · hero_text: beside-photo · hero_footer: stats-row · hero_fingerprint: split-photo-left/beside-photo/stats-row**

- **split-photo-left**: below the header, a full-width (alignfull) two-column hero, `grid-template-columns: 52fr 48fr`, `min-height: clamp(560px, calc(100vh - 134px), 700px)` (fits 1280×800 under the 134px header; reference hero 660px, tok(c)). Left column = a `figure` with class `sp-parallax` (`--sp-par: 6%`), `overflow: clip`, the photo `object-fit: cover`, `object-position: 45% 40%`, fills the full column height, radius 0, no scrim, no text on it. Bottom-right corner: T2 badge (absolute inside the hero grid wrapper, not inside the moving layer). Under both columns: the 8px emerald band (a separate full-width Group, height 8px).
- **beside-photo**: right column = solid `#0B3B2A` panel, padding `64px clamp(32px, 5vw, 80px) 40px`, flex column with space-between. Top group, all left-aligned: eyebrow (Public Sans 700 15px caps, letter-spacing .06em, `#4FD99A`); H1 "MEMOS PEOPLE FINISH." (Manrope 800, `clamp(2.75rem, 5.4vw, 4.75rem)`, line-height .92, letter-spacing −0.015em, uppercase, `#FFFFFF`, 3 lines at 1280); lead (Public Sans 400 20px / 1.45, `rgba(255,255,255,.88)`, max 30ch… 520px): "A six-week course for in-house communications teams: memos that get read to the end, and town halls people stay for. Bring your real drafts; leave with a way of writing your whole team can use."; CTA row: T4 pressed pill + underlined white text link "See the six weeks ↓" (anchor `#weeks`), gap 24px.
- **stats-row** (hero footer): at the bottom of the right column, a 3-cell row `grid-template-columns: repeat(3, 1fr)`, gap 24px, each cell topped with a 3px `#009E60` rule and 14px padding-top. Numeral Manrope 800 3rem (48px, tok(b) stats) white, class `sp-count`; label Public Sans 700 14px caps letter-spacing .03em `rgba(255,255,255,.8)`: **41** COHORTS SINCE 2017 · **6** WEEKS PER COHORT · **236** TEAMS TAUGHT.
- Header (T1) above: 3px + 84 + 3px + 44 + 3px ≈ 137px.
- Fits 1280×800: header 137 + hero 655 + band 8 → the band touches the fold; the stats row is visible. At 1440×900 hero = 700.
- Saturation: deep green panel 48% of hero width + emerald accents (tab, band, badge, button, rules) ≈ 3%; photo high-key neutral greens. Estimated 40–48% saturated pixels; limit **55%** (vivid row). Measure with `scripts/check-first-screen.py`; if >55%, lighten the photo grade, never turn the panel to grey/beige.
- Forbidden: full-bleed photo with overlaid headline; text on the photo; centred giant type; forms, tables or search in the first screen; a second CTA button.

**Mobile 390×844**: header (56 + 44 + rules ≈ 109). Photo full width, height 300px (`object-position: 45% 35%`), still `sp-parallax` (`--sp-par: 6%`). Then the in-flow emerald strip (48px, T2 mobile). Then the deep green panel, padding 32px 20px: eyebrow 13px, H1 2.75rem/0.95 (3 lines), lead 17px, pill full width (min-height 52px), text link below, stats row 3 cells (numerals 2rem, labels 11px, labels wrap to 2 lines allowed). No vertical type, no absolute labels or badges overlapping anything; nothing overlaps at 390.

---

## 4. Home blocks (order fixed)

| # | Block (anchor) | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 0 | Header | T1 masthead, tab ENROL | §1 T1 | — | 6 links + tab |
| 1 | Hero (`#top`) | concept, promise, next cohort | §3 split | hero-memo-wall | eyebrow, H1, lead 38 words, stats |
| 2 | Six weeks (`#weeks`) | the lessons — alternating-longform + sticky-media | White. Section head left-aligned: caps eyebrow "THE COURSE" + H2 caps "SIX WEEKS, ONE MEMO AT A TIME." + intro paragraph (60 words). Then **3 alternating rows** (A photo-left, B photo-right, C photo-left), each `grid-template-columns: 5fr 6fr` (B mirrored), gap 72px, rows 120px apart. Photo column: `position: sticky; top: 32px; align-self: start`, photo 4:5 in a 3px ink frame, radius 0, with a 64px emerald T2 badge at its bottom-right ("01–02", "03", "04–06") on an 8px band under the photo. Text column (taller than the photo so the photo visibly sticks while text scrolls): caps label "WEEKS 1–2", H3 (2rem 800), 2 paragraphs, a 3-item exercise list with 3px emerald square bullets, and a ruled line "You hand in: …" (3px ink top rule, 15px 700). | week-12-desk, week-3-reading, week-46-rehearsal | 3 × ≈120 words |
| 3 | Voice (`#voice`) | one alumni quote | Paper `#F2F5F1`, 3px ink rule top and bottom (tok(f)), content 840px centred-left: 190px circle portrait left, quote right (Public Sans 700 24px / 1.35), name + role 16px, underlined link "Read Nordlane's story ↗" | voice-lotte | 40 words |
| 4 | Formats (`#formats`) | T3 stage: three ways in | §1 T3 (white ground, centred H2, deep stage 1080, 3 stacked white cards) | — | H2 + 3 × 25 words |
| 5 | Rehearsal band (`#room`) | parallax full-bleed; week-4 rehearsal day | core/cover alignfull, `sp-parallax` (§12), min-height 72vh; overlay `#08140F` 25%. Foreground: white card (3px ink frame, 460px, padding 32px) docked bottom-left inside the container: eyebrow "WEEK 4", H3 "Rehearse in front of your own people.", 2 sentences. 8px emerald band at the foot of the cover (T2 echo). | band-townhall | 40 words |
| 6 | Founder's note (`#why`) | why memos go unread; narrative ≥3 paragraphs | White. Reference "Get ready for the unknown" layout (`scroll-hi-first.png` foot / `s900`): `grid 1fr 1fr`, gap 30px. Left: H2 (2.5rem 800, sentence case) "Most memos are written for the sender." + 3 paragraphs (Public Sans 17/1.6), signed "Maren Holt, founder". Right: framed photo 2.5:1 (3px ink, radius 0, ≈625×250 tok(e)) aligned to the top of the H2, caption 14px below. | note-room | 3 paragraphs ≈190 words |
| 7 | Tutors (`#tutors`) | the five people who teach | Paper `#F2F5F1`. Left 5fr: framed 4:3 photo (3px ink) + caption. Right 7fr: ruled list of 5 tutors (3px ink top rule, 1px `rgba(8,20,15,.2)` row rules, rows 88px): name (Manrope 800 20px) · role (caps 13px 700) · one line 16px. Not a card grid. Link "Meet the tutors →" | tutors-desk | 5 × 15 words |
| 8 | Team stories (`#stories`) | 3 cases | White. H2 caps "THREE TEAMS, THREE MEMOS." Grid 3 columns, gap 30px; each story = framed 3:2 photo (3px ink) with 8px emerald band under it, caps org label, H3 (1.375rem 800), 45 words, ruled fact line "Memo: 1,400 → 420 words" etc., underlined link. `sp-stagger` parent. | story-freight, story-hospital, story-energy | 3 × 55 words |
| 9 | Fees (`#fees`) | ledger | White, 3px ink top rule full container. H2 caps "FEES" left + sub "All prices in euro, excluding VAT." Full-width table, 6 rows, columns Item / What's included / Price (nowrap, right). Underlined link "Formats & fees in full →" | — | 6 rows |
| 10 | Enrol (`#enrol`) | the single way to enrol | Paper `#F2F5F1`. One 3px-ink framed white panel (container width): left 7fr big caps "COHORT 42 OPENS 1 MARCH." (display-l), 2 sentences, pressed pill "Enrol in cohort 42"; right 5fr a 3-row ruled date list (Cohort 42 · 1 Mar–9 Apr 2027 · 9 of 24 seats left / Cohort 43 · 3 May–11 Jun 2027 / Cohort 44 · 13 Sep–22 Oct 2027). 8px emerald band under the panel. | — | 35 words |
| 11 | Friday Memo (`#letters`) | newsletter subscribe | Deep `#0B3B2A` full width (reference newsletter band, `scroll-hi-s3600.png`): left H3 white "Get the Friday Memo." + 2 lines; right `shippress_form_slot` newsletter (email + pill submit). No reveal. | — | 30 words |
| 12 | Footer | address, hours, legal | Ink `#08140F`; split wordmark "SHANAI | ACADEMY" in white between two 1px white rules with a 1px vertical divider (reference footer logo), 3 link columns, address + hours, copyright; "Back to the top" emerald flat tab (reference "JUMP TO THE TOP") right. | — | — |

Home image positions: 1 (hero) + 3 (weeks) + 1 (voice) + 1 (band) + 1 (note) + 1 (tutors) + 3 (stories) = **11** (≥8). No photo twice on home.
Home copy ≥ 600 English words; narrative paragraphs: weeks intro, founder's note ×3, rehearsal card (≥3 ✓).
The one CTA "Enrol in cohort 42" (same words, all → `/enrol/`): hero, block 10; header tab "ENROL" → `/enrol/`. Formats cards link to `/fees/#<format>`; no other buttons on home (links are underlined text).

### Comparison with recent themes

| Theme | Home order |
|---|---|
| Shitagaki Desk | hero strip → letter → week → fees → returns → questions → drafts → newsletter → close |
| Mihon Studio | hero → word-wall → tapes-services → tapes-rounds → case-wall → method → commission → fees → rehearsal-band → notes |
| Tsuzuri Partners | hero → proof → cycle → inbox → audit → band → fees → notes |
| Mondou Academy | hero → why → labs → mentors → seats → outcomes → band → fees → faq → waitlist → close |
| **Shanai Academy** | **ledger masthead + split hero with stats row → alternating sticky lessons → circle-portrait quote → ink stage of framed cards → parallax rehearsal band → founder's note with framed 2.5:1 photo → ruled tutor list → framed stories → fee ledger → framed enrol panel → Friday Memo band** |

Why it differs: none of the four opens with a split photo-left hero under a two-row ruled masthead; ours goes straight from hero into the course itself (alternating rows with sticky photos), where Mondou opens with "why" and Tsuzuri with proof; the offer is a dark inset stage of stacked white framed cards (Mondou uses seats/labs grids, Mihon tapes, Shitagaki a deep row band); the narrative note sits in the middle after the parallax band instead of second; tutors are a ruled list, not a mentor grid; enrolment is one framed panel with dates, not a close CTA band. Signature vocabulary (3px ink rules, 8px emerald band, square corner badge, pressed pill) is used by none of them.

---

## 5. Inner pages (≥8; signature continuation marked)

| Page (slug) | Content | T1 head | T2 band+badge | T3 stage | Photo |
|---|---|---|---|---|---|
| About — our story (`about`) | founded 2017 in Dublin by Maren Holt after 12 years running internal comms; what "shanai" (in-house) means to us; **a day at the academy** (daily routine: 08:30 read hand-ins, 11:00 written feedback, 15:00 live workshop, 17:00 tutor notes); stats trio 2017 / 41 / 236; values (plain words, real drafts, no scripts read aloud) | OUR \| STORY | ✓ "2017 / FOUNDED" | — | about-room (parallax head) |
| Course — the six weeks (`course`) | all 6 weeks as alternating sticky rows (photo left/right), each: goal, workshop, exercise, hand-in; weekly rhythm; tools needed (none beyond a laptop) | SIX \| WEEKS | ✓ "06 / WEEKS" + 64px week badges | ✓ "What every week includes" | week-12-desk, week-3-reading, week-46-rehearsal (+ course-head) |
| Formats & fees (`fees`) | the 3 formats (T3 full text), full fee ledger (same 6 items), payment (invoice, 30 days), cancellation (full refund to 21 days before start; seat transfer any time), company invoices, VAT | FORMATS \| & FEES | ✓ "€1,450 / PER PERSON" | ✓ | fees-pages |
| Tutors (`tutors`) | 5 tutors in alternating long rows (photo of the group head + text bios 80 words each), who teaches which week | THE \| TUTORS | ✓ "05 / TUTORS" | — | tutors-group |
| Team stories (`stories`) | 3 case stories long form (before / what we did / after, quotes), alternating rows, no outcome claims beyond facts of the work | TEAM \| STORIES | ✓ "03 / TEAMS" + photo bands | — | story-freight, story-hospital, story-energy, voice-lotte |
| For teams (`teams`) | private cohorts and town-hall clinics for one company; confidentiality (drafts stay inside the cohort; NDA on request); what HR/L&D needs; 3-card stage | FOR \| TEAMS | ✓ "12 / SEATS MAX" | ✓ | teams-session |
| Enrol (`enrol`) — booking page | cohort date ledger (42/43/44), 4 ruled steps (not a grid), `shippress_form_slot` kind contact + mailto fallback, "Before you send" stage | ENROL \| NOW | ✓ "24 / SEATS" | ✓ | enrol-laptop |
| FAQ (`faq`) | 10 questions in `details` rows (ruled 3px top / 1px rows), 3-card stage linking out | COMMON \| QUESTIONS | — | ✓ | — |
| Journal (`journal`, posts page, empty) + article + category + tag | 4 posts: "The one-screen memo", "Subject lines that get opened", "Saying the hard thing in the first line", "A town-hall run sheet in ten rows"; categories Memos / Town halls; tags | JOURNAL head on archive | — | — | featured: fees-pages, course-head, week-3-reading, band-townhall |
| Contact (`contact`) | address, hours, email, how to reach Jonah (admissions), `shippress_form_slot` contact + mailto fallback | ASK \| US | ✓ "1 / WORKING DAY REPLY" | — | contact-entrance |
| Newsletter (`newsletter`) | standalone "The Friday Memo" page: what it is (one 300-word letter every second Friday), last 3 subject lines, newsletter slot | FRIDAY \| MEMO | — | — | note-room |
| Privacy, Terms | legal text, plain, no motion | PRIVACY / TERMS (single cell allowed) | — | — | — |

Standard pages map: home, about, news → `journal`, article → first post, category → Memos, tag → one tag, newsletter → `newsletter` (standalone, not the posts page), contact → `contact`.

---

## 6. Colour (tok(a); plan row requires vivid emerald / white on deep green)

| Role | Hex | Share (page) | Source / reason |
|---|---|---|---|
| Ground | #FFFFFF | ~45% | tok(a) white (same) |
| Paper (quote, tutors, enrol) | #F2F5F1 | ~15% | tok(a) warm paper #F4F0EC, same lightness (−1%), hue moved to green-neutral: the rules forbid beige/cream |
| Deep stage / hero panel / newsletter | #0B3B2A | ~22% | tok(a) black stage (~12%) → plan row "white on deep green"; larger share because the hero panel replaces the reference's dimmed photo |
| Ink: text, 3px frames, rules, footer | #08140F | ~10% | tok(a) #000000 (≤5% lightness lift, green-tinted) |
| Accent emerald: tab, band, badges, CTA fill, stat rules, bullets | #009E60 | ~6% (first screen ≈3%) | tok(a) orange #FF7300 role and ratio (small, flat, loud) → plan hex #009E60 |
| Emerald tint (small text on deep green only: eyebrows, focus) | #4FD99A | <1% | accessibility: #009E60 on #0B3B2A is only 3.5:1; tint is 8.9:1 |
| Muted text on light | #4A5A52 | ~2% | Duolingo grey #4B4B4B, green-tinted (7.3:1 on white) |
| Error | #B42318 (light) / #FFB4A8 (dark) | — | forms only |

- Text on emerald is always ink `#08140F` (5.4:1), never white (3.5:1) — same as the reference's black-on-orange.
- Emerald text on white only at ≥24px bold (stat numerals on light, About page).
- First-screen saturated pixels ≤ **55%** (vivid row, no reference cap); target 40–48%.
- No gradients (the reference's orange gradient block is not reproduced), no shadows except the 4px button edge.
- theme.json palette slugs: `base` #FFFFFF, `paper` #F2F5F1, `deep` #0B3B2A, `ink` #08140F, `emerald` #009E60, `mint` #4FD99A, `muted` #4A5A52, `line` #D5DDD8.

## 7. Type (font_direction: **sans**)

- Latin display / headings / wordmark / buttons / numerals: **Manrope** (variable 200–800; uses 300 for badge numerals, 800 for display). Replaces ABCGravity Condensed (tok(b)); Manrope is wider, so line-height is .92 instead of .8.
- Latin body / nav / labels: **Public Sans** 400 / 700 (replaces Montserrat, tok(b)).
- zh-TW display: `"Manrope", "Noto Sans TC", sans-serif` weight 700 (Noto Sans TC subset bundled, gothic/sans). zh-TW body: `"Public Sans", "PingFang TC", "Microsoft JhengHei", "Noto Sans CJK TC", sans-serif` (system only; must not contain the bundled zh or ja family — repo gate).
- ja display: `"Manrope", "Noto Sans JP", sans-serif` weight 700 (subset bundled, gothic/sans). ja body: `"Public Sans", "Hiragino Sans", "Hiragino Kaku Gothic ProN", "Yu Gothic", "Meiryo", sans-serif`.
- No serif or Mincho anywhere. zh/ja display sizes ≈0.75× Latin, no uppercase transform effect, body line-height 1.85; fr/de `hyphens: auto` (headings: `hyphens: manual`, `overflow-wrap: anywhere` only on the T1 cells).
- All fonts loaded via theme.json `fontFamilies` + `fontFace` (woff2 in `assets/fonts/`, including the zh-TW and ja subset files), so editor and front end are identical; listed in theme-meta.json `fonts[].files` with OFL licence files; family names in readme.txt. style.css uses `:lang()` → copy `shared/inc/editor-lang.php` to `inc/` and require it. Must pass `check-editor-fonts.mjs` (en + zh-TW).

| Token | Size / LH / weight | Source |
|---|---|---|
| display-xl (hero H1) | clamp(2.75rem, 5.4vw, 4.75rem) / .92 / 800 caps, −0.015em | tok(b) H1 96/0.8 caps (Manrope wider → 76px) |
| wordmark (T1) | clamp(1.5rem, 4vw, 3.25rem) / 1 / 800 caps | reference wordmark ≈52px cap height |
| display-l (inner T1 heads, centred section H2) | clamp(2.25rem, 5vw, 4.25rem) inner / clamp(2rem, 4vw, 3rem) section / 1 / 800 caps | tok(b) H2 48/1 |
| h2 sentence case (founder's note) | 2.5rem / 1.05 / 800 | ref "Get ready for the unknown" ≈40px |
| h3 (stage heading, week titles) | 2rem / 1.08 / 800 | ref stage heading ≈32px |
| h4 card label caps | .9375rem / 1.2 / 800, .02em | ref "COURSES" label |
| stat numerals | 3rem / 1 / 800 | tok(f) 48px |
| badge numeral | 3rem / 1 / 300 | ref "30" thin |
| lead | 1.25rem / 1.45 / 400 | ref hero lead 20px |
| body | 1.0625rem (17px) / 1.6 / 400 | tok(b) 16/1.4 + Duolingo 17/24; 1.6 for longform |
| nav | .9375rem / 1 / 700 caps .42px | tok(b) nav 16/700/.42 |
| button | 1rem / 1 / 800 caps .48px | tok(b) button 900 16 .48 |
| eyebrow / labels | .9375rem / 1.2 / 700 caps .06em; stats labels .875rem .03em | ref eyebrow 16px caps |
| micro (badge caps) | .625rem / 1.2 / 700 caps .06em | ref badge 10px |
Max font size in theme.json: **4.75rem** (≥4.25rem).

## 8. Spacing, shape, decoration (tok(c), tok(d), tok(f))
- Container max 1280px content, side padding `clamp(20px, 5.5vw, 80px)` (tok(c) 80px gutter at 1440). Text measure 680px for longform columns.
- Section padding `clamp(56px, 7vw, 96px)` top/bottom (tok(c) ~72px at 1280).
- Header rows 84 / 44px, rules 3px (tok(c)). Hero 655–700px (tok(c) 660).
- Stage: max 1080px, padding 56px 40px; cards gap 30px, card padding 24px (tok(c), `scroll-hi-s1800.png`).
- Radius: 0 on photos, frames, cards, stage, badges, tab, inputs; 64px on pill buttons (tok(d)). No shadows except the button's 4px lower edge (Duolingo, tok(d)).
- Frames: 3px solid `#08140F` on photos and cards (tok(d)); rules between sections/tables 3px ink, row rules 1px `rgba(8,20,15,.2)`.
- Band: 8px `#009E60` (tok(f)). Badge 96×96 (tok(f) 90×90, +6%); small badge 64×64.
- Links: underline 2px, offset 4px, bold 16px, trailing 16px arrow →; hover arrow slides 4px right .3s ease.
- Pill: padding 14px 40px, 3px ink border, radius 64px, 4px lower edge; hover: background `#00B36D` (+5% lightness), .2s.
- Circle portrait 190px (tok(e)).

---

## 9. Images (18, one STYLE)

STYLE: `documentary photograph, high-key bright daylight, clean white walls and pale green accents, candid people mid-task, mixed international team of different ages and ethnicities, modern open-plan office and newsroom-style workroom, real printed paper and laptops, natural colour slightly cool, soft film grain, no legible text on paper or screens, no logos, no brands, no signage`

| # | File | Subject / composition | Used on (page → block) | Home |
|---|---|---|---|---|
| 1 | hero-memo-wall.webp | two communicators at a wall of pinned printed memo drafts, one striking a line with a pen, the other reading; side light; 1:1 (1800²), subjects left-centre | Home → hero | ✓ |
| 2 | week-12-desk.webp | hands editing a printed one-page memo with a pen, laptop beside, coffee; 4:5 | Home → weeks row A; Course → weeks 1–2 | ✓ |
| 3 | week-3-reading.webp | comms lead reading a draft aloud to a colleague in a small glass meeting room; 4:5 | Home → weeks row B; Course → week 3; Journal post 3 | ✓ |
| 4 | week-46-rehearsal.webp | person standing at the front of an open office rehearsing, three colleagues seated with notes; 4:5 | Home → weeks row C; Course → weeks 4–6 | ✓ |
| 5 | voice-lotte.webp | portrait of a woman in her 40s at a logistics office window, smiling slightly, shoulders up; 1:1 (circle crop) | Home → voice; Stories → story 1 quote | ✓ |
| 6 | band-townhall.webp | wide town hall in an open office: speaker with handheld mic, staff on chairs and standing, seen from the back of the room; 21:9 | Home → rehearsal band (parallax); Journal post 4 | ✓ |
| 7 | note-room.webp | the academy workroom: long table with printed drafts, people seated mid-discussion; 2.5:1 | Home → founder's note; Newsletter → head | ✓ |
| 8 | tutors-desk.webp | tutor leaning over a participant's laptop, both looking at the screen; 4:3 | Home → tutors | ✓ |
| 9 | story-freight.webp | logistics dispatch office, a manager reading a printed sheet beside screens; 3:2 | Home → stories 1; Stories → case 1 | ✓ |
| 10 | story-hospital.webp | hospital staff room, a comms officer talking with two nurses in scrubs; 3:2 | Home → stories 2; Stories → case 2 | ✓ |
| 11 | story-energy.webp | speechwriter at a desk by a window with an industrial site outside, drafts spread; 3:2 | Home → stories 3; Stories → case 3 | ✓ |
| 12 | about-room.webp | the empty Dublin workroom by tall windows, chairs, a pinned wall of drafts; 16:9 | About → head (parallax) | |
| 13 | course-head.webp | overhead of six printed memos laid out in a row on a white table, pens; 21:9 | Course → head; Journal post 2 | |
| 14 | tutors-group.webp | three tutors talking by a blank whiteboard, laughing; 3:2 | Tutors → head | |
| 15 | teams-session.webp | whole company team around a table with laptops and printed drafts; 3:2 | For teams → head | |
| 16 | fees-pages.webp | top-down printed memos with pen marks and a mug, plants; 3:2 | Fees → head; Journal post 1 | |
| 17 | enrol-laptop.webp | person typing on a laptop at a bright kitchen table, morning light; 3:2 | Enrol → head | |
| 18 | contact-entrance.webp | bright stairwell and open studio door with plants; 4:5 | Contact → head | |
Newsletter page uses note-room.webp; Journal posts use fees-pages, course-head, week-3-reading, band-townhall as featured images. Total **18 files**. The same file never appears twice on one page.

All webp ≤300 KB, ≤2000px, generated one at a time with `IMAGE_STYLE="<STYLE>" scripts/grok-image.sh`; each opened with Read and regenerated if any text, logo, broken face, odd hands or off-style grade appears. No cut-outs.

---

## 10. Fixed facts (identical on home, inner pages and all five languages)
- Brand: **Shanai Academy** — a six-week writing course for in-house communications teams: memos people finish, town halls people stay for. Founded **2017**. Room: 2nd floor, 18 Wharf Lane, Dublin 2, Ireland (fictional address). Email `hello@shanai-academy.example`. Phone not listed.
- Office hours: Mon–Fri 09:00–17:30 (Dublin time); replies within 1 working day.
- Course rhythm: one live online workshop a week, **Tuesdays 15:00–17:00 Dublin time**; written feedback on every hand-in within 48 hours; week 4 rehearsal day in the Dublin room or by video.
- Cohorts: max **24 people** per open cohort. **Cohort 42: 1 March – 9 April 2027 (9 of 24 seats left)**; Cohort 43: 3 May – 11 June 2027; Cohort 44: 13 September – 22 October 2027.
- Stats: **41** cohorts since 2017 · **6** weeks · **236** teams taught.
- Six weeks: 1 The one-screen memo · 2 Subject lines and first sentences · 3 Bad news, plainly · 4 The town-hall run sheet (rehearsal day) · 5 Questions without a script · 6 The memo after the meeting.
- People (8, fictional): Maren Holt (founder, memo tutor, weeks 1–2); Kwame Asante (town-hall coach, weeks 4–5); Inês Carvalho (plain-language editor, week 3); Priya Raman (change-communications tutor, week 6); Jonah Feld (admissions and cohort manager). Story clients: Lotte van Dijk (internal comms lead, Nordlane Freight); Samuel Adeyemi (head of employee communications, Westmere Health); Clara Jiménez (CEO speechwriter, Halden Energy). All organisations fictional.
- Stories (3): Nordlane Freight — weekly operations memo cut from 1,400 to 420 words, now written in one hour (2025); Westmere Health — rota-change town hall rebuilt as a ten-row run sheet with a rehearsed Q&A (2025); Halden Energy — a site-closure memo that says the decision in its first sentence (2026). No win, guarantee or engagement-rate claims.
- Fees (6, EUR excl. VAT): Open cohort, one person, six weeks — **€1,450** · Team of four in an open cohort — **€5,200** · Private team cohort, up to 12 people — **€14,800** · Town-hall clinic, one day for your team — **€3,900** · Memo review, one memo, written feedback in 48 h — **€180** · Alumni evening refresher — **€120**.
- Enrol process (4): 1 Send the enrol request (name, team, role, one memo you sent recently) → 2 15-minute call with Jonah within 3 working days → 3 Invoice; seat held for 14 days → 4 Week-0 pack one week before start (short reading + "bring one real memo" brief).
- Cancellation: full refund up to 21 days before start; seat transfer to a colleague or a later cohort any time.
- Newsletter: "The Friday Memo" — one 300-word letter every second Friday.

## 11. Scroll motion (sp-scroll, 3 effects)

| Effect | Where | Reference trigger / time / easing | Our setting |
|---|---|---|---|
| `sp-parallax` | Hero photo figure; rehearsal band cover; About head | hyperisland: autoplay muted looping hero video (constant slow movement, linear, tok(g)) | §12 values; linear (CSS scroll-driven) |
| `sp-count` | Hero stats numerals (41 / 6 / 236); About stats | hyperisland stats trio (static numerals, tok(f)) — we animate the count once | default 1.2s easeOutCubic; not combined with `sp-reveal` in the hero (stays visible) |
| `sp-reveal sp-reveal--up` (+ `sp-stagger` parents) | Weeks rows text columns (each column one reveal); Formats stage cards (stage right column = `sp-stagger`); story cards (`sp-stagger`); tutor list rows (`sp-stagger`); founder's note photo | Duolingo: IntersectionObserver fade/slide on section enter (not measured; tok(g)); hyperisland cards static | `--sp-dist: 24px`, `--sp-dur: .8s`, `cubic-bezier(.23,1,.32,1)`, stagger .12s |
No reveal on: hero (whole block), header, rehearsal-band foreground card, fee table, enrol panel, newsletter band and any form, FAQ, legal text, sticky photos (the sticky photo must not be a reveal target). Max 3 effect types per page.

## 12. Parallax (required)
- **Primary — Home rehearsal band (`#room`)**: core/cover alignfull, class `sp-parallax`, background **band-townhall.webp** (`.wp-block-cover__image-background`), overlay `#08140F` 25%, min-height 72vh desktop / 60vh mobile. `--sp-par: 10%` desktop, `--sp-par: 8%` at ≤781px (kept on mobile). Foreground white framed card is a normal child (never in the moving layer).
- **Hero**: left `figure.sp-parallax` with direct `img` (hero-memo-wall.webp), `--sp-par: 6%` all widths; badge, band, headline outside the moving layer.
- **About head**: about-room.webp in `sp-parallax`, `--sp-par: 8%`.
- Reference counterpart: the reference hero's slow looping video — the scene drifts while type stays still.
- Reduced motion / `?sp-static` / no JS / editor: no movement, no scale. `check-parallax.mjs` must show ≥6px delta on desktop and mobile, 0 under reduced motion.

## 13. Responsive
- 390px first screen: §3 mobile — stacked photo, in-flow emerald strip (no absolute badge), panel text; no vertical text, no absolutely positioned labels, nothing overlapping.
- Header: row 1 split wordmark kept (1.5rem); row 2 menu + ENROL tab. No horizontal overflow (long fr/de nav lives in the overlay).
- Weeks rows ≤1023px: one column, photo above text, **sticky off** (`position: static`), photo 4:5 max-height 70vh; order always photo → text.
- T3 stage ≤781px: one column; cards full width.
- Stories 3 → 2 (782–1023) → 1 column. Tutors: photo above list ≤781px.
- **Fee table ≥782px**: full container width (`width: 100%`, `table-layout: fixed`), columns Item 30% / What's included auto / Price 140px with `white-space: nowrap; text-align: right` — never cut at 800 or 1280 (Taiyo lesson). **≤781px every table stacks**: each row becomes a block — item name and price on one line (flex, space-between, price nowrap), description below, 1px rule between rows. Same for the cohort date ledger and any table on inner pages.
- Enrol panel: two columns → one ≤781px (dates under text). Footer columns stack.
- No horizontal overflow at 390 / 800 / 1280.

## 14. Forms (form contract v1 — `steps/form-contract-v1` exists)
- Copy `pipeline/assets/forms/shippress-forms.php` unchanged → `inc/`; its CSS and editor JS unchanged → `assets/`; require from functions.php. Dynamic `shippress/form` block only; no plugin detection stored at import, no fake forms, no mail/subscribe backend, no hard plugin dependency.
- **Enrol page** (booking page) — after the 4 steps, right column: `shippress_form_slot( kind=contact, fallback=<ob_start-buffered mailto pill "Email your enrol request"> )`, mailto `hello@shanai-academy.example?subject=<forms_mail_subject>`. With CF7/WPForms the first published form renders (expected fields from the plugin form: name, email, company, team size, cohort select, message, consent checkbox).
- **Contact page** — below address/hours: same slot kind contact; fallback pill "Email us" → same mailto. Fallback never links to `/contact/`.
- **Newsletter page** (standalone, not aliased to the posts page): "The Friday Memo" + `shippress_form_slot( kind=newsletter, email=hello@shanai-academy.example, label=forms_email, submit=forms_subscribe, notice=forms_mail_notice, subject=forms_mail_subject )`.
- **Home block 11** (deep green band) — same newsletter slot. Footer has only a text link to `/newsletter/` (no second form). Never in the first screen; no `sp-reveal` on any form or its parent group.
- Priority: newsletter → MailPoet (explicit id) → first MC4WP form → CF7/WPForms only via explicit newsletter id (`shippress_form_id` filter). Contact → first CF7 → WPForms → fallback. Without plugins: required `type=email` field (`autocomplete=email`) + submit, native mailto POST, notice visible: "Opens your email app. Send the request to subscribe; you are not subscribed yet."
- Fields styled: input, textarea, select, checkbox/radio, label, submit, focus, error, success (CF7, WPForms, MailPoet, MC4WP, Jetpack) via scoped classes only.
- Tokens (style.css, mapped to theme.json presets):
  - Light (white/paper): `--sp-form-surface: #FFFFFF; --sp-form-text: #08140F; --sp-form-border: #08140F` (2px inputs, radius 0); `--sp-form-accent: #009E60; --sp-form-on-accent: #08140F; --sp-form-radius: 64px` (submit = pill with 3px ink border + 4px lower edge); `--sp-form-focus: #0B3B2A` (3px outline, offset 2px). Error `#B42318` text + 3px left rule; success `#0B3B2A` text + 3px emerald left rule.
  - Dark (`#0B3B2A` home band, ink footer): surface `#FFFFFF` input (like the reference white field on dark), text `#08140F`, border `#FFFFFF`; labels/notice inherit white; accent `#009E60`, on-accent `#08140F`; focus `#4FD99A`; error `#FFB4A8`; success `#4FD99A`.
- i18n: semantic keys `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, plus `contact_email` / `enrol_email` fallback labels, added to `inc/i18n/en.php` first, translated (localised, not literal) in zh-TW, ja, fr, de; extract with `L10N_SEMANTIC=1`. Five-language copy needed: label "Your work email", submit "Subscribe", notice (above), subject "Friday Memo subscription request" / "Enrol request — cohort 42", fallback buttons.
- Gates: five-language `form-runtime-check.php` and `repo-gates.sh forms` pass; check real CF7 at 390 / desktop on light and dark grounds without submitting.

## 15. Similarity table (target 80%)

| Dimension | hyperisland.com (tok) | Shanai Academy |
|---|---|---|
| Header | 2 rows 84 + 44px, 3px black rules, split wordmark cells, orange tab at nav end | identical structure: 84 + 44, 3px ink rules, "SHANAI \| ACADEMY" cells, emerald ENROL tab 160×44 |
| Ink / ground / paper | #000 / #FFF / #F4F0EC | #08140F / #FFF / #F2F5F1 |
| Accent and its use | #FF7300 flat: buttons, 8px band, tab, 90px badge | #009E60 flat: button, 8px band, tab, 96px badge, stat rules |
| Dark stage | #000 block 1080 wide, ~12% of page | #0B3B2A block 1080 wide (+ hero panel, newsletter) ~22% |
| First-screen saturation | ~3% (dimmed photo) | 40–48% (≤55%, vivid row) |
| Hero | full-bleed dimmed photo, 660px, headline over left half | split: photo left 52%, headline on deep panel right, 655–700px (plan fingerprint) |
| Display | ABCGravity Condensed 96 / lh .8 / caps white | Manrope 800 76 / lh .92 / caps white |
| Section H2 | 48 / lh 1 caps heavy | clamp(2rem,4vw,3rem) / 1 / 800 caps |
| Body | Montserrat 14–16 / 1.4 | Public Sans 17 / 1.6 |
| Buttons | pill r64, 3px black, 14×40, 900 16 caps .48 | pill r64, 3px ink, 14×40, 800 16 caps .48 + 4px lower edge (Duolingo) |
| Nav | 700 16 caps .42 | 700 15 caps .42 |
| Frames / radius / shadow | 3px black, r0, no shadow | 3px ink, r0, no shadow (button edge only) |
| Stats | 3 cells, 48px heavy, 14px caps | 3 cells, 48px 800, 14px caps (hero footer) |
| Framed photo beside text | 2.5:1 ≈625×250, 3px frame | 2.5:1, 3px frame (founder's note) |
| Circle portrait + quote | 190px, ruled paper band | 190px, paper band, 3px rules |
| Stage cards | white, caps label, 1 line, underlined arrow link, gap 30 | same, + fact line, gap 30 |
| Newsletter | dark band, white field + pill | deep green band, white field + pill |
| Footer | black, split wordmark between rules, "JUMP TO THE TOP" orange tab | ink, split wordmark between rules, emerald "Back to the top" tab |
| Motion | looping hero video; static sections | hero + band parallax (6% / 10%), count-up stats, reveal-up 24px .8s on cards |
| Section padding / gutter | ~72px / 80px | clamp(56px,7vw,96px) / clamp(20px,5.5vw,80px) |

## 16. Home acceptance checklist
- [ ] Hero first line = `split-photo-left/beside-photo/stats-row`: photo left 52% full height, text beside on deep green, stats row as hero footer; not full-bleed, no text on the photo.
- [ ] KV items 1–6 visible at 1280×800 and 390×844 (photo, 3-line caps H1, 8px band, 96px badge "42", stats row, one pressed pill).
- [ ] T1 header: 3px ink rules ×3, split wordmark with vertical rule (3.25rem at 1280), emerald ENROL tab full row height at the nav end.
- [ ] H1 ≥4.25rem at 1280 (4.75rem), Manrope 800 caps, 3 lines.
- [ ] Weeks: 3 alternating rows, photos sticky ≥1024px while text scrolls, 64px week badges, 3px frames.
- [ ] Formats: inset deep stage 1080, 3 stacked white 3px-ink cards, caps labels, underlined arrow links; prices match §10.
- [ ] Rehearsal band parallax + founder's note 3 paragraphs + framed 2.5:1 photo.
- [ ] Tutors as ruled list (no card grid); stories 3 framed photos with bands.
- [ ] Fee ledger: 6 rows identical to §10; price column nowrap/right at 800 and 1280; stacks at 390.
- [ ] Enrol panel: cohort 42/43/44 dates as §10; one CTA wording "Enrol in cohort 42" everywhere → /enrol/.
- [ ] Newsletter slot in block 11, not in first screen, no reveal; fallback email field + submit + mailto notice visible.
- [ ] ≥8 image positions (11), none repeated, all from §9; no text/logos in photos.
- [ ] Motion: sp-parallax (hero + band) passes check-parallax.mjs desktop/mobile; sp-count on stats; reveal-up/stagger only where §11 says; reduced-motion and no-JS fully visible; hero has no `.sp-reveal`.
- [ ] Saturation ≤55% (check-first-screen.py); no beige/cream; text on emerald is ink.
- [ ] ≥600 English words, ≥3 narrative paragraphs; no guarantee/award/real-brand claims.
- [ ] Fonts: Manrope + Public Sans via theme.json fontFace, identical in editor and front end (check-editor-fonts.mjs); CJK Noto Sans TC/JP display only.
- [ ] auto-gates.mjs en pass (390/1280 no overflow, no overlap in mobile first screen, tables not cut at 800/1280).
