# Design spec — Kasetsu Cohort (kasetsu-cohort, plan row b55-1)

Business theme (type `business`, category education-classes, track course) for an eight-week experiment-design cohort for in-house growth analysts. One conversion goal everywhere: **"Enrol in cohort 12"** → `/enrol/`. Five languages: en, zh-TW, ja, fr, de.

- Reference (primary): https://www.lewagon.com/ — bold-colour coding school: saturated violet action colour, one big deep-violet rounded panel with alternating photo/text rows, amber hour chips, photo-top soft-shadow course cards, documentary photographs of real people at laptops.
- Secondary: https://www.reforge.com/ — dark ground with ONE saturated periwinkle action colour, cohort-course framing (supports navy + cobalt).
- Imagery: **photo** (IMAGERY = photo). Real-photography STYLE string in §9. No illustration.
- Palette energy: **vivid** (cobalt / white on deep navy); first-screen saturated-pixel limit **55%**.
- Tokens: every number is taken from `brand/reference-tokens.md`, cited `tok(a)…tok(g)`. Photos and copy are our own; no Le Wagon / Reforge photos, text, icons or logo.

---

## 1. Signature techniques (3, all obvious at first glance)

### T1 — One deep inset rounded panel with alternating photo / text rows (lewagon.com "why Le Wagon" panel)
- Reference (`ref/scroll-lewagon-2700.png`, tok(c)(d)(e)): a single deep violet `#371373` panel inset 80px from each viewport edge, top corners r40, ≈1984px tall (≈28% of page height); inside, rows ≈100px apart alternating photo right / photo left; photos 440×300 (1.47:1) with r30 and ONE corner noticeably larger; white H3 (44/48, 500, −1px) + white 85% body 17/24 + white 1px outline button r8 with a thin arrow "Explore student projects →".
- Ours (Home → block 3 "The eight-week arc", `#arc`): one panel `#0B1F5C`, `margin-inline: 80px` (≥1280; `clamp(16px, 5.5vw, 80px)` below), `border-radius: 40px 40px 40px 40px` (reference has top corners r40 and the panel runs into the next section; we close it with r40 bottom too because the parallax band follows), padding `clamp(56px, 7vw, 112px)` vertical / `clamp(24px, 6vw, 96px)` horizontal. Section head inside: white chip-free H2 "Eight weeks, one test you can read." (display-m), 1 intro line. Then **4 rows** (Weeks 1–2, 3–4, 5–6, 7–8), grid `1fr 1fr` gap 96px, `align-items:center`, row gap 100px. Row A photo right, B photo left, C right, D left. Photo 1.47:1, `border-radius: 30px 30px 30px 96px` on photo-right rows and `30px 30px 96px 30px` on photo-left rows (the one oversize corner always points to the panel's centre-bottom). Text: amber week chip (T2) "WEEKS 1–2", H3 white (2.75rem/1.09, 500, −1px), 2 sentences white 85% 17/24, 3-item list "you hand in" with 6px cobalt-light `#8FA8F0` dots, then on row D only the white outline arrow button "See the eight weeks →" (1px white, r8, 15px 700, 48px tall).
- Must NOT be softened: the panel really deep navy (not a tint), really inset with a visible white margin, real r40, rows really alternate, the one big corner visible on every photo, white type on navy. Only one such panel on home (≈28% of page height, tok(a)).
- Inner pages: The arc (`/the-arc/`) = the same panel with 8 rows (one per week); About = panel with 3 rows (why we started / how we teach / who teaches); Readouts = panel with the 3 stories as rows; Formats & dates = panel with 2 rows (weekly / intensive). (4 inner pages.)

### T2 — Amber hour chip + centred twin-format pair (lewagon.com course cards)
- Reference (`ref/scroll-lewagon-900.png`, tok(a)(f)): above the course cards a centred two-cell pair: 24px line icon (violet calendar / amber clock) + bold label + grey sub-line ("Full-time · 9 weeks" / "Part-time · 24 weeks"); on every card a small amber caps chip, bg ≈`#FFF1D6`, text `#9A5B00`, 12px 700 caps tracking .04em, r999.
- Ours (Home → block 2 "Two ways to join", `#formats`): centred pair, two cells 280px wide, gap 64px, 1px `#D6DDF3` divider between them. Cell 1: 24px stroke-1.75 calendar icon in cobalt `#2454D6` + "Weekly cohort" (Figtree 18px 700) + "8 weeks · Tue & Thu evenings" (Public Sans 15px `#5A6178`). Cell 2: amber `#FFB000` clock icon + "Intensive fortnight" + "2 weeks · Mon–Thu, full days". Icons are inline SVG in the pattern (no icon font).
- Chip: `background:#FFF1D6; color:#8A5300; font: 700 12px/1 Public Sans; letter-spacing:.04em; text-transform:uppercase; padding:6px 10px; border-radius:999px` (tok(a) amber; text darkened 3% for 4.9:1 contrast). Text is block markup, e.g. "2 EVENINGS · 90 MIN", "WEEKS 3–4", "COHORT 12".
- Must not be softened: chip stays amber (never grey/cobalt), always caps, always pill. Twin pair stays centred above cards with icons.
- Inner pages: chip on every inner page H1 eyebrow (About "SINCE 2019", Tracks "4 TRACKS", Fees "EUR · EXCL. VAT", Formats "2 FORMATS", Enrol "COHORT 12", Readouts "3 STORIES"); twin pair repeated on Formats & dates and Fees pages.

### T3 — Photo-top soft-shadow cards with a cobalt "Learn more →" link (lewagon.com programs)
- Reference (tok(c)(d)(e)): 4 across, 294 wide, gap 24, photo 294×150 (1.96:1) flush top, r8 card, shadow `0 4px 14px rgba(0,0,0,.12)`, body padding 16, title 18px 700, one line text, violet "Learn more →" with thin arrow; hover = shadow lift.
- Ours (Home → block 2 under the pair): 4 track cards, grid `repeat(4,1fr)` gap 24px (container 1280 → card ≈ 302px), photo `aspect-ratio:1.96/1` flush top (radius `8px 8px 0 0`), card `border-radius:8px; background:#fff; box-shadow:0 4px 14px rgba(11,31,92,.12)`, body padding 16px 16px 20px: amber chip, title Figtree 18px 700 `#14182B`, one sentence 15px/22 `#5A6178`, link "Learn more →" Public Sans 15px 700 `#2454D6` (arrow = 12px thin SVG, gap 6px). Hover: shadow `0 10px 28px rgba(11,31,92,.18)`, `transform: translateY(-2px)`, .2s ease. Whole card is not a link — only "Learn more →" (avoids nested links).
- Tracks: (1) Question & metric — chip "WEEKS 1–2"; (2) Power & sample size — "WEEKS 3–4"; (3) Reading results — "WEEKS 5–6"; (4) The one-page readout — "WEEKS 7–8".
- ≤1023px 2 columns; ≤600px 1 column (no horizontal scroller).
- Inner pages: Tracks page (4 cards, longer), Journal archive (post cards same style), Readouts page "other stories" (3 cards), Fees page "what's included" (4 cards without photos are NOT allowed — use the same photo-top cards). (≥4 inner pages.)

---

## 2. Key visual concept

### (1) Reference first screen — concept, story, signature motion
Le Wagon opens on a white page with a top bar (logo, 5 menu items, violet solid "Apply" + violet outline "See tuition and financing") and under it one wide rounded photo window (1256×570, 2.2:1, r16): a smiling woman at a laptop in a warm room of brick and plants, sitting on the right; a ~35% dark scrim keeps the left third readable. Over the left: a cream pill chip with a ranking line, a two-line white H1 ("Build your future. / Learn Tech & AI."), a 3-line lead, and two buttons — violet solid + white 1px outline. A small caption names the person at the bottom right. **Story:** "you learn by doing, in a real room, next to people who stay with you — one clear next step." **Motion:** calm — no scroll library; tab panes fade 150ms, a Splide carousel slides 400ms, the header gains a hairline shadow after scroll, cards lift on hover (tok(g)).

### (2) Our transformation — experiment-design cohort for growth analysts
Same story — *learn by doing, in a real room, with people who stay with you* — told through **a growth team's weekly experiment wall**: a documentary photograph, warm and shallow-focus like the reference, of a brick-and-plant team room where printed A5 test cards (charts and sticky flags, no legible text) are pinned in rows on a wall; two analysts stand at the right, one pointing at a card, a laptop open on the table in the foreground. Same image type (documentary colour photograph of real working people), same composition (people right, readable darker left third, white two-line H1 + chip + twin buttons on the left), same caption convention (name + role at bottom right). The plan's hero composition turns the rounded window into a **full-bleed** photo, and its timeline foot becomes the eight-week arc: the cohort's weeks run along the foot of the photo the way the test cards run along the wall. Motion translated: Le Wagon's only movement is calm and attention-light; ours keeps that calm — the photo drifts slowly with `sp-parallax` (8%), header hairline shadow after scroll (CSS, scroll-driven, no listener), buttons/cards hover-lift. Nothing in the hero is revealed or animated in.

### (3) KV checklist (all implemented and visible in the first screen at 1280×800 and 390×844)

| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Warm documentary photo: person at laptop, brick + plants, subject right, dark left third | Full-bleed photo of a team room's experiment wall (printed test cards in rows, brick, plants), two analysts at right, laptop foreground; 45% navy scrim left→ 15% right | Whole first screen, edge to edge, behind header-free area (header sits above on white) | `sp-parallax`, `--sp-par: 8%` (5% ≤781px) | `hero-wall.webp` |
| 2 | White two-line H1 left, 4.2rem | "Read the test / before you ship it." white Figtree 600, 4.5rem/1.05, −0.02em, overlay-left | Left column, max-width 620px, container-aligned at x≈80 (1280) | none (no reveal in hero) | — |
| 3 | Cream pill chip above H1 (ranking line) | Amber T2 chip on the cream variant: bg `#FFF1D6`, text `#8A5300` "COHORT 12 · STARTS 2 MARCH 2027" | Directly above H1, 24px gap | none | — |
| 4 | 3-line lead + violet solid + white outline twin buttons | Lead (≈30 words, white 85%, 18/28) + cobalt solid "Enrol in cohort 12" + white 1px outline "See the eight weeks" | Under H1, 32px gap; buttons 52px tall, r8, gap 16px | hover: solid → `#1C44B4`, outline → white 10% fill, .2s | — |
| 5 | Caption "Daniella, Software Engineer" bottom right of photo | Caption "Ines Varga, lead tutor — Thursday test review" Public Sans 14px white 85% | Bottom right of the photo, ABOVE the timeline, normal flow (right-aligned row, not absolutely positioned) | none | (same photo) |
| 6 | Course cards under the window (next thing you see) | **Timeline foot**: the eight-week arc W1–W8 as a horizontal line with 8 dots and labels, current week of the next cohort ring-highlighted | Bottom band of the full-bleed photo, on a navy gradient scrim | none (static; header-only CSS shadow) | (same photo) |
| 7 | Top bar with violet solid "Apply" + violet outline secondary | White top bar: wordmark, one menu, cobalt solid "Enrol" + cobalt 1px outline "Fees & dates" | Top, 84px | hairline shadow after scroll (CSS `animation-timeline: scroll()`; plain static hairline fallback) | — |

All images in column "image" are in §9.

---

## 3. First-screen composition

**hero_composition: full-bleed · hero_text: overlay-left · hero_footer: timeline · hero_fingerprint: full-bleed/overlay-left/timeline**

- **full-bleed**: `core/cover` `alignfull`, class `kc-hero sp-parallax`, `min-height: calc(100svh - 84px)` with `max-height: 900px` and `min-height ≥ 640px` desktop; image `hero-wall.webp` as the cover background (`object-position: 62% 50%` so the analysts stay right of centre; on 390px `object-position: 70% 50%`). Edge to edge, radius 0 (the plan replaces Le Wagon's r16 window). Overlay = CSS gradient on the cover's overlay span: `linear-gradient(90deg, rgba(11,31,92,.72) 0%, rgba(11,31,92,.45) 45%, rgba(11,31,92,.15) 100%)` plus a bottom gradient `linear-gradient(0deg, rgba(7,20,61,.88) 0, rgba(7,20,61,0) 220px)` for the timeline. (Reference: ~35% dark scrim on the left third, tok(a); we use navy instead of black so the scrim carries the brand colour.)
- **overlay-left**: inner container 1280 (padding 0 80px ≥1280, 24px on mobile). Text column max-width 620px, vertically centred in the area above the timeline: chip → 24px → H1 (2 lines, forced by a `<br>` that stays in every language) → 20px → lead (18/28 white 85%, max 34ch) → 32px → twin buttons. Caption row (KV 5) right-aligned at the bottom of the content area, 24px above the timeline. This is NOT "full-bleed overlay with bottom info bar": there is no data row of facts; the foot is a drawn timeline.
- **timeline (hero_footer)**: inside the cover, last child, normal flow, full container width, height 112px desktop: an `<ol class="kc-timeline">` of 8 items laid out `display:grid; grid-template-columns:repeat(8,1fr)`. A 2px line `rgba(255,255,255,.35)` runs through the dot centres (drawn as `background` on the `ol`, linear-gradient at y=12px). Each item: 12px dot (white fill; the W1 item of the next cohort is a 20px cobalt `#2454D6` dot with a 4px white ring = "starts here"), then "W1" Figtree 14px 700 white, then label Public Sans 13px white 75%: W1 Question · W2 Metric · W3 Power · W4 Design review · W5 Launch · W6 Read · W7 Readout · W8 Hand-over. Under the line at the far right, an amber chip "16 EVENINGS · 90 MIN". The timeline is horizontal (the plan forbids a vertical timeline).
- Header (top-bar, one menu, outside the cover on white, 84px): wordmark "Kasetsu Cohort" Figtree 22px 700 `#0B1F5C` with an 18px cobalt square-dot mark before it (inline SVG, our own); menu Public Sans 15px 500 `#14182B`: The arc · Tracks · Formats & dates · Fees · Readouts · Journal; right: cobalt solid "Enrol" (r8, 15px 700, 44px tall) + cobalt 1px outline "Fees & dates". Mobile: wordmark + "Enrol" + core navigation overlay button.
- 390×844: cover `min-height: 760px`; chip, H1 `2.75rem/1.08` (2–3 lines OK), lead 16/26, buttons stacked full-width (52px), caption hidden ≤600px (it is decorative; same text sits in the photo `alt`). Timeline = same 8-column grid in normal flow, labels hidden ≤600px except W numbers; dots 10px; the line still spans. **No vertical text, no absolutely positioned label over text, no overlap.**
- Fits 1280×800: header 84 + cover 716 (content ≈ 430 + timeline 112). Forbidden in the first screen: tables, forms, search.
- First-screen saturation: estimate 25–40% (navy scrim + cobalt buttons + photo) — must be ≤55% in `scripts/check-first-screen.py`. If over, raise the right-hand scrim transparency, never switch the palette to grey.

---

## 4. Home blocks (order fixed)

| # | Block (anchor) | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 0 | Header | one menu + twin buttons | §3 | — | 6 links + 2 buttons |
| 1 | Hero (`#top`) | concept, promise, next cohort, the arc at a glance | §3 full-bleed / overlay-left / timeline | hero-wall | chip, H1, lead 30 words, 8 timeline labels |
| 2 | Two ways to join + four tracks (`#tracks`) | formats and what you learn | White, padding-top 80px (tok(c)). Centred H2 "Two ways to sit the same eight weeks." (display-m), 1 line intro. T2 twin pair centred. 48px. T3 4-up cards. Under the cards, centred text link "Compare formats & dates →". `sp-stagger` on the card grid, each card `sp-reveal sp-reveal--up`. | track-question, track-power, track-reading, track-readout | H2 + 2×8 words + 4 × 22 words |
| 3 | The eight-week arc (`#arc`) | process (page_structure process-timeline) | **T1** deep inset panel, 4 alternating rows (§1). Each row `sp-reveal sp-reveal--up` (photo and text inside one row move together). | arc-question, arc-power, arc-read, arc-readout | H2 + 4 × (35 words + 3 list items) |
| 4 | Thursday review band (`#review`) | the "real room" moment, required parallax | full-bleed `core/cover`, `sp-parallax` (§12), min-height 72vh (60vh mobile), overlay `#0B1F5C` 20%. Foreground: white card r16 (tok(d) hero window radius), 460px, padding 40px, docked left in the container, shadow `0 4px 14px rgba(0,0,0,.12)`: amber chip "EVERY THURSDAY · 18:30 GMT", H3 "Every test is read aloud before it ships." (2rem 600), 2 sentences, link "How review evenings work →" | band-review | 45 words |
| 5 | Readouts (`#readouts`) | 3 alumni stories (no outcome claims) | Pale tint `#EEF2FD`, padding 96px. H2 left "Three tests, read properly." + 1 line. 3 columns gap 24px: each = white r8 card with soft shadow: photo 1.47:1 flush top with `border-radius: 8px 8px 0 0` → body: chip with the test type ("CHECKOUT TEST"), quote Figtree 20/28 600 (≈30 words), name 15px 700 + role 14px `#5A6178`, ruled fact line (1px `#D6DDF3` top) "Readout: 14 slides → 1 page", link "Read the readout →". `sp-stagger` parent. | story-lucia, story-samuel, story-hannah | 3 × 45 words |
| 6 | The cohort in numbers + founder's letter (`#why`) | scale (no claims) + narrative ≥3 paragraphs | White. Top: 4 figures in a row divided by 1px `#D6DDF3` verticals: "8 weeks" · "16 evenings" · "24 seats" · "1 readout each" — numeral Figtree 4.25rem/1 600 `#2454D6` with `sp-count`, label 15px 700 `#14182B`, note 14px `#5A6178`. 80px. Then grid `5fr 7fr` gap 72px: left photo founder-desk 4:5 with `border-radius: 30px 30px 96px 30px` (T1 corner echo); right H2 "Most tests are run well and read badly." + 3 paragraphs Public Sans 17/28 (≈200 words) signed "Ines Varga, founder and lead tutor". Text paragraphs `sp-reveal--up`. | founder-desk | 3 paragraphs ≈200 words + 4 × 8 words |
| 7 | Fees & dates (`#fees`) | prices + next dates | White, 1px `#D6DDF3` top rule. H2 left "Fees" + chip "EUR · EXCL. VAT". Full-width fee table (6 rows from §10; columns Item 32% / What's included auto / Price 160px `nowrap; text-align:right`, Figtree 18px 700). No reveal. Under it a 3-row ruled date list (Cohort 12 · 2 Mar – 22 Apr 2027 · 9 of 24 seats left / Cohort 13 · 4 May – 24 Jun 2027 / Intensive · 13 – 23 Sep 2027), link "Formats & dates in full →". | — | 6 rows + 3 dates |
| 8 | Enrol (`#enrol`) — the single way in | the one CTA | A second, smaller deep panel would dilute T1 → instead a **cobalt** `#2454D6` full-container band, r40 (inset like T1, 80px margins), padding 72px, 2 columns: left H2 white "Cohort 12 opens 2 March." (display-m) + 2 sentences white 85% (how to enrol: 1 apply · 2 20-minute call · 3 seat + pre-work · 4 week one) as an inline ordered list; right: white solid button `#FFFFFF` text `#0B1F5C` "Enrol in cohort 12" (56px, r8) + white outline "Talk to Tomás first" → `/contact/`. | — | 40 words |
| 9 | Journal + The Thursday Letter (`#notes`) | 3 latest posts + newsletter | White. grid `8fr 4fr` gap 48px: left H2 "From the journal" + 3 latest posts as T3 cards (3 across, photo 1.96:1, featured image, date, title, "Read →"), core/query; right: pale tint `#EEF2FD` r16 box, H3 "The Thursday Letter", 30 words, **newsletter `shippress_form_slot`** (§14). No reveal on the form column. | (post featured images: news-*, §9) | 3 posts + 30 words |
| 10 | Footer | address, hours, links, subscribe line | `#07143D` full band: wordmark white, address, hours, email; columns: Course (The arc, Tracks, Formats & dates, Fees) · School (About, Readouts, Journal, Contact) · small newsletter slot (dark tokens §14); legal row (Privacy · Terms) 13px white 60%. | — | — |

Home image positions: 1 (hero) + 4 (tracks) + 4 (arc) + 1 (band) + 3 (readouts) + 1 (founder) = **14** (≥8), plus 3 post thumbnails. No photo repeats on home.
Home copy ≥ 500 English words; ≥3 narrative paragraphs (founder's letter).
CTA "Enrol in cohort 12" appears: hero, header ("Enrol"), arc row D (outline button "See the eight weeks" → /the-arc/, plus inline "Enrol in cohort 12" link), fees block end, enrol band — all → `/enrol/`.

### Comparison with recent themes

| Theme | Home order |
|---|---|
| Shanai Academy | masthead → split hero → six weeks (alternating + sticky) → voice → formats stage → parallax band → founder note → tutors → stories → fees → enrol → newsletter |
| Kekka Society | split nav → diagonal hero + cards → charter on grid → four numbers → member paths → chapter marquee → voices → dues table → apply band → notes |
| Mihon Studio | product-grid hero → tapes → case wall → word wall → rehearsal band → method → tapes → fees → commission chip-words → notes |
| Shitagaki Desk | strip hero → letter → returns band → marked drafts → review week → fees ledger → FAQ → newsletter → parallax close |
| **Kasetsu Cohort** | **full-bleed hero with timeline foot → format pair + 4 photo-top tracks → deep inset navy arc panel → Thursday parallax band → 3 readout cards → numbers + founder letter → fees & dates → cobalt enrol band → journal + letter** |

Why it differs: none opens full-bleed with a drawn horizontal timeline foot (Shanai split, Kekka diagonal, Mihon grid, Shitagaki strip). Shanai (also a course) puts its weeks as white alternating rows with a sticky photo and a 3px ink frame; ours puts the arc inside ONE deep navy inset r40 panel with oversize-corner photos and white type — different shape, ground and contrast. Formats come second as a centred icon pair + photo-top card row (no one used the twin pair or soft-shadow cards); no voice block, no tutor list, no FAQ, no marquee; numbers sit with the founder letter instead of a stair-step or stand-alone band; the enrol CTA is a cobalt inset r40 band, not a framed panel or apply cover.

---

## 5. Inner pages (≥8; signature continuation marked)

| Page (slug) | Content | T1 panel | T2 chip/pair | T3 cards | Photo (head / body) |
|---|---|---|---|---|---|
| About — the school (`about`) | founded 2019 by Ines Varga after 9 years reading other people's tests; how we teach (one real test per analyst, read aloud weekly); the 4 tutors and Tomás; a cohort **day** ("a daily routine" during the cohort: 08:30 Slack questions answered by 12:00, 18:30 session, 20:00 office hour on Thursdays) | ✓ 3 rows | chip "SINCE 2019" | — | about-room (head, `sp-parallax` 8%) ; tutors-table in panel row |
| The arc (`the-arc`) — process page | 8 weeks, one row each: what you learn, what you hand in, the evening's review; pre-work; what "hand-over" means | ✓ 8 rows | week chips | — | arc-question…arc-readout (4), hero-wall not reused |
| Tracks (`tracks`) | the 4 tracks with longer copy, tools used (spreadsheet, SQL, any notebook — no brand claims) | — | chips | ✓ 4 cards | track-* (4) |
| Formats & dates (`formats`) | weekly vs intensive, dates of cohorts 12, 13 and the intensive, seats, time zones, recordings policy | ✓ 2 rows | ✓ twin pair | — | band-review, tutors-table |
| Fees (`fees`) | full fee table (same 6 prices), what's included, company invoices, refunds (full refund until 14 days before start), team seats | — | ✓ twin pair + chip | ✓ "what's included" 4 cards | fees-desk (head) |
| Readouts (`readouts`) | 3 stories long form: the test, the question, the readout before / after (no outcome claims) | ✓ 3 rows | chips | ✓ 3 cards "other readouts" link to Journal | story-* (3) |
| Enrol (`enrol`) — booking page | 4 enrol steps, cohort 12 seats, **form slot** (§14) + mailto fallback, what happens next | — | chip "COHORT 12" | — | enrol-call (side) |
| Contact (`contact`) | address, hours, email, **form slot** + mailto fallback, "Talk to Tomás first" | — | chip | — | contact-door |
| Journal (`journal`, posts page, empty) + single + category + tag | 4 posts: "A pre-registration on one page", "Why we stop peeking", "Power, without the maths anxiety", "The readout your director reads" | — | chips as category | ✓ archive cards | news-preregister, news-peeking, news-power, news-readout |
| Newsletter (`newsletter`) | "The Thursday Letter": one test read aloud per week, 1 email/week, standalone page + slot | — | chip "WEEKLY" | — | newsletter-cards |
| Privacy, Terms, Thanks | plain legal text, no reveal; Thanks = "Your application is in" + next steps | — | — | — | — |

T1 continues on About, The arc, Formats, Readouts; T2 on all; T3 on Tracks, Fees, Readouts, Journal → each signature on ≥4 inner pages. Inner page head (all): white, chip eyebrow + H1 Figtree 600 `clamp(2.5rem, 5vw, 3.5rem)` + lead 18/28, photo r16 2.2:1 under it (tok(e) hero window ratio — the inner pages keep Le Wagon's rounded window so the reference hero shape still appears).

---

## 6. Colour (vivid; reference relations from tok(a))

Hue note: tok(a) primary is violet `#670BFF` / deep `#371373`. The plan row fixes palette family **blue** (`#2454D6`), and recent themes avoided violet; so the hue is moved to cobalt/navy while keeping the reference's relations: same lightness steps (action ≈ L48, deep ≈ L20–25, ground white), same shares, same amber chip. All other colours are tok(a) values.

| Role | Hex | Share | Source |
|---|---|---|---|
| Ground | `#FFFFFF` | ~55% | tok(a) ground #FFFFFF |
| Pale tint (readouts, letter box) | `#EEF2FD` | ~8% | ours: cobalt at 7% on white (Le Wagon uses pale violet tints in tabs) |
| Deep panel | `#0B1F5C` | ~25% (arc panel + band overlay) | tok(a) deep #371373 → navy (plan) |
| Footer deep | `#07143D` | ~5% | deep −5% lightness |
| Primary action | `#2454D6` (hover `#1C44B4`) | ~5% (buttons, links, dots, numerals, enrol band) | tok(a) action #670BFF → cobalt (plan hex) |
| Cobalt light on dark | `#8FA8F0` | <1% (list dots on navy, focus on dark) | ours |
| Text | `#14182B`; secondary `#5A6178` | ~3% | tok(a) text #1B1717 → blue-black ±5% |
| Hairline | `#D6DDF3` light / `rgba(255,255,255,.2)` dark | <1% | ours |
| Accent amber | chip bg `#FFF1D6`, text `#8A5300`, icon `#FFB000` | <1% | tok(a) amber chip #FFF1D6 / #9A5B00 (text −5% for contrast) |
| Reforge relation | dark ground + one saturated action | — | secondary: #0B0C0E + #586CD1 |

First screen saturated share ≤55% (expected 25–40%). No beige/cream grounds. Amber only on chips and the clock icon.

---

## 7. Type (font_direction: **sans**)

- Display / headings: **Figtree** (geometric grotesque ≈ CircularStd, tok(b)), weights 500, 600, 700, variable woff2, latin + latin-ext.
- Body / UI: **Public Sans** (≈ Inter, tok(b)), 400, 500, 700, variable woff2.
- Stacks (theme.json fontFamilies, loaded with `fontFace`, so editor iframe = front end):
  - heading: `"Figtree", "Noto Sans TC", "Noto Sans JP", system-ui, sans-serif` → `:root:lang(zh-TW)` heading `"Figtree", "Noto Sans TC", sans-serif`; `:root:lang(ja)` heading `"Figtree", "Noto Sans JP", sans-serif` (Noto Sans TC/JP bundled as zh-TW / ja subsets via theme.json fontFace — use the Hokuto/Hada subset method, not the broken subset script).
  - body: `"Public Sans", system-ui, -apple-system, "Segoe UI", sans-serif`; zh-TW body `"Public Sans", "PingFang TC", "Microsoft JhengHei", sans-serif` (no bundled zh/ja font in body, per repo gate); ja body `"Public Sans", "Hiragino Sans", "Yu Gothic", sans-serif`.
  - No serif or Mincho anywhere. `inc/editor-lang.php` copied from shared/ because style.css has `:lang(` rules.
- Scale (theme.json fontSizes; tok(b) values in brackets):

| Token | Size | Line / weight / tracking | Use |
|---|---|---|---|
| display-xl | `clamp(2.75rem, 5.4vw, 4.5rem)` (max **4.5rem**, ≥4.25 ✓) [H1 ≈4.2rem] | 1.05 / 600 / −0.02em | hero H1 |
| display-l | `clamp(2.5rem, 5vw, 3.5rem)` | 1.08 / 600 / −0.015em | inner H1 |
| display-m | `clamp(2rem, 3.4vw, 2.75rem)` [44/48] | 1.09 / 500 / −1px | H2, panel H3 |
| title | 1.25rem | 1.4 / 700 | card titles 18–20px [18 700] |
| lead | 1.125rem | 1.56 (18/28) | leads |
| body | 1rem (panel 1.0625rem) [16/24, 17/24] | 1.6 / 400 | body |
| small | 0.875rem | 1.5 | captions, meta |
| chip | 0.75rem [12 700 caps .04em] | 1 / 700 / .04em caps | chips |
| button | 0.9375rem [15 700] | 1 / 700 | buttons |
- CJK: sizes × 0.75 on display tokens, body line-height 1.85, `word-break: keep-all` off for zh/ja; fr/de `hyphens:auto`. Headings sentence case; caps only on chips (tok(b)).

---

## 8. Spacing, shape, decoration (tok(c), tok(d), tok(f))
- Container 1280 (`contentSize` 1120 for text, `wideSize` 1280); side padding 80px ≥1280, `clamp(20px,5vw,48px)` below. Section padding 80px top / 96px bottom desktop (tok(c) 80), 64/64 mobile.
- Deep panel inset 80px, r40; rows 100px apart (tok(c)(d)).
- Radius: buttons 8 (tok(d)); cards 8; inner hero window 16; enrol band 40; panel photos 30 with one 96px corner; chips 999; form inputs 8.
- Shadow: cards `0 4px 14px rgba(11,31,92,.12)` (tok(d) rgba(0,0,0,.12) tinted navy); hover `0 10px 28px rgba(11,31,92,.18)`. No other shadows.
- Buttons: solid cobalt / white-on-cobalt-band; outline 1px (white on photo/navy, cobalt on white) (tok(d)). Height 48–52px, padding 0 24px. Arrow = 12px thin SVG after text, gap 8px.
- Decoration: amber chips, twin pair icons, timeline dots, "Learn more →". Nothing else (no blobs, no grid backgrounds, no cut-outs).

---

## 9. Images (18, STYLE shared)

STYLE (all images, one string): `documentary colour photograph, warm mid-key light, soft window daylight, shallow depth of field, real working people of mixed ages and ethnicities, modern international team room with exposed brick, plants and laptops, printed charts and cards with no legible text, natural candid moment, no logos, no brands, no readable text, no Japanese elements`

| # | File | Subject / composition | Used on (page → block) | Home |
|---|---|---|---|---|
| 1 | hero-wall.webp | experiment wall of printed A5 test cards in rows on brick, two analysts at right (one pointing), laptop in left foreground, left third darker, 16:9 wide 2000px | Home → hero (parallax) | ✓ |
| 2 | track-question.webp | analyst writing a hypothesis on a card at a table, sticky flags, 1.96:1 | Home → track 1; Tracks page | ✓ |
| 3 | track-power.webp | two analysts at a laptop with a hand-drawn curve on paper beside it, 1.96:1 | Home → track 2; Tracks page | ✓ |
| 4 | track-reading.webp | analyst comparing two printed charts side by side, pen in hand, 1.96:1 | Home → track 3; Tracks page | ✓ |
| 5 | track-readout.webp | person presenting a single printed page to a colleague across a table, 1.96:1 | Home → track 4; Tracks page | ✓ |
| 6 | arc-question.webp | small group around a table sorting test cards, 1.47:1 | Home → arc row A; The arc row W1 | ✓ |
| 7 | arc-power.webp | tutor at a whiteboard sketch, two learners listening, 1.47:1 | Home → arc row B; The arc row W3 | ✓ |
| 8 | arc-read.webp | analyst at a laptop in evening light, notebook open, 1.47:1 | Home → arc row C; The arc row W6 | ✓ |
| 9 | arc-readout.webp | analyst pinning a one-page readout on the wall, others watching, 1.47:1 | Home → arc row D; The arc row W7 | ✓ |
| 10 | band-review.webp | Thursday review evening: people seated facing a screen/wall of cards, warm lamps, wide 16:9 | Home → Thursday band (parallax); Formats row 1 | ✓ |
| 11 | story-lucia.webp | woman in her 30s at a standing desk, laptop, plants, 1.47:1 | Home → readout 1; Readouts row 1 | ✓ |
| 12 | story-samuel.webp | man in his 40s at a café-style table with a laptop and printouts, 1.47:1 | Home → readout 2; Readouts row 2 | ✓ |
| 13 | story-hannah.webp | woman in her 20s in a meeting room, holding a printed chart, 1.47:1 | Home → readout 3; Readouts row 3 | ✓ |
| 14 | founder-desk.webp | founder (50s) at a desk by a brick wall, laptop and cards, looking aside, 4:5 | Home → founder's letter; About row 1 | ✓ |
| 15 | about-room.webp | empty team room with the card wall and long table, wide 2.2:1 | About → head (parallax) ; Journal post 1 | |
| 16 | tutors-table.webp | four tutors around a table mid-discussion, 1.47:1 | About row 3; Formats row 2 | |
| 17 | fees-desk.webp | top-down desk: notebook, laptop, coffee, printed schedule (illegible), 2.2:1 | Fees → head; Journal post 3 | |
| 18 | contact-door.webp | bright entrance of a brick studio with plants, 2.2:1 | Contact → head; Enrol → side; Newsletter → head (cropped) | |

Journal post featured images (reuse, never twice on one page): post 1 about-room, post 2 arc-read, post 3 fees-desk, post 4 track-readout. All webp ≤300 KB, ≤2000px, no cut-outs; Read every image and regenerate on any legible text, logo, broken face or hands. Same image never twice on one page.
(Generate with `IMAGE_STYLE="<STYLE>" scripts/grok-image.sh out.webp "<subject>"`, one at a time.)

---

## 10. Fixed facts (identical everywhere, all five languages)
- Brand: **Kasetsu Cohort** — an experiment-design cohort for in-house growth analysts. Founded **2019**. Studio: **Unit 4, Linden Yard, 18 Canal Walk, Dublin D08** (fictional address); sessions live online + Thursday review evenings in the studio. Email `hello@kasetsu-cohort.example`.
- Hours: office Mon–Fri 09:00–17:30 GMT; sessions Tue & Thu 18:30–20:00 GMT; replies within 1 working day.
- Formats: **Weekly cohort** — 8 weeks, Tue & Thu evenings, 90 min, 16 evenings, 24 seats. **Intensive fortnight** — 2 weeks, Mon–Thu 09:30–16:30, 8 days, 16 seats.
- Dates: **Cohort 12: 2 March – 22 April 2027, 9 of 24 seats left**; Cohort 13: 4 May – 24 June 2027; Intensive: 13 – 23 September 2027.
- Arc (8): W1 Question · W2 Metric · W3 Power · W4 Design review · W5 Launch · W6 Read · W7 Readout · W8 Hand-over. Tracks (4): Question & metric (W1–2) · Power & sample size (W3–4) · Reading results (W5–6) · The one-page readout (W7–8).
- Fees (6, EUR excl. VAT): Weekly cohort **€2,400** · Intensive fortnight **€2,900** · Team of three seats **€6,300** · Readout review, one test **€420** · Alumni review evenings, one year **€360** · Company workshop, one day up to 12 **€4,800**. Refund in full until 14 days before start.
- People (8, fictional): Ines Varga (founder, lead tutor) · Daniel Osei (tutor, power & sample size) · Mira Lindqvist (tutor, readouts) · Rafael Costa (tutor, reading results) · Tomás Herrera (programme manager, enrolment) · alumni: Lucía Ferreira (growth analyst, grocery delivery app) · Samuel Adeyemi (analyst, travel booking site) · Hannah Brooks (analyst, subscription publisher).
- Readouts (3, no outcome claims): Lucía — checkout test, pre-registration on one page, readout 14 slides → 1 page (cohort 9, 2026); Samuel — onboarding test, early peeking replaced by a sequential plan (cohort 10, 2026); Hannah — paywall test, power calc showed 6 weeks not 2, metric changed before launch (cohort 11, 2026).
- Enrol process (4): 1 Apply (short email form) → 2 20-minute call with Tomás → 3 Seat confirmed + pre-work → 4 Week one.
- Numbers on home: 8 weeks · 16 evenings · 24 seats · 1 readout each.

---

## 11. Scroll motion (sp-scroll, 3 effects + parallax)

Le Wagon has no scroll animation (tok(g): Bootstrap fade 150ms linear, Splide 400ms ease, hover lift); effects below are the calm sp-scroll set chosen in stage-a.md.

| Effect (class) | Where | Source / trigger / time / easing | Our setting |
|---|---|---|---|
| `sp-reveal sp-reveal--up` + parent `sp-stagger` | Home: track cards (block 2), arc rows (3), readout cards (5), founder paragraphs (6), journal cards (9); inner: same blocks | stage-a "Cards / rows fade up": IntersectionObserver, 600ms, `cubic-bezier(.2,.7,.2,1)`; reference analogue = Le Wagon tab fade 150ms | `--sp-dist: 20px`, `--sp-dur: .6s`, easing `cubic-bezier(.2,.7,.2,1)`, stagger .12s (sp-scroll default) |
| `sp-count` | Home numbers (block 6): 8 / 16 / 24 / 1 | stage-a: IntersectionObserver, 1200ms ease-out | default 1.2s easeOutCubic |
| `sp-parallax` | Hero cover, Thursday band, About head | §12 | §12 |
| Header hairline shadow | header | Le Wagon: after scroll, instant | CSS only (`animation-timeline: scroll()` on header box-shadow 0→`0 1px 0 #D6DDF3`); no JS listener |
No reveal on: hero (incl. timeline), fee table, date list, enrol band buttons, forms and their columns, legal text, footer. Timeline ticks are static (stage-a suggested lighting ticks in sequence; dropped because hero must not reveal).

## 12. Parallax (required)
- **Primary — Home hero**: `core/cover` `kc-hero sp-parallax`, background **hero-wall.webp**; foreground (chip, H1, lead, buttons, caption, timeline) is in the cover's inner container, NOT in the moving layer. `--sp-par: 8%` desktop, `--sp-par: 5%` ≤781px (kept on mobile). Reference counterpart: Le Wagon's photo window is static; its calm motion (hover lift, fades) is matched by a slow drift — stage-a "(ours) Hero photo drift, CSS scroll-driven view(), linear".
- **Second — Home block 4 Thursday band**: `core/cover` alignfull `sp-parallax`, background **band-review.webp**, overlay `#0B1F5C` 20%, white card static. `--sp-par: 10%` desktop, 6% mobile.
- **Third — About head**: about-room.webp in `figure.sp-parallax`, `--sp-par: 8%`.
- `check-parallax.mjs` must show ≥6px delta desktop and mobile; 0 under reduced motion / `?sp-static` / editor.

## 13. Responsive
- 390px first screen: per §3 — no vertical text, no absolutely positioned labels, caption hidden, buttons stacked, timeline single row of 8 dots with W numbers only, no overlap (auto-gates).
- Twin pair: stacks vertically ≤600px (divider becomes horizontal). Cards 4 → 2 (≤1023) → 1 (≤600).
- Arc panel ≤781px: margin 16px, r24, rows one column, photo first then text in every row (no alternation), row gap 56px; oversize corner 64px.
- **Fee table ≥782px: full container width (1120–1280), 3 columns, price column 160px `white-space:nowrap; text-align:right`, never cut at 800 or 1280.** ≤781px: every row stacks (item + price on one flex line space-between, description below). Date list stacks too. **Every table on every page stacks on mobile.**
- Enrol band ≤781px: one column, buttons full width. Readouts 3 → 1 column. No horizontal overflow at 390/1280.

## 14. Forms (form contract v1 — `steps/form-contract-v1` exists)
- Copy `pipeline/assets/forms/shippress-forms.php` → `inc/`, its CSS + editor JS → `assets/`, require from functions.php. Dynamic `shippress_form_slot` block only; no plugin detection stored at import, no fake form, no backend, no hard plugin dependency.
- **Enrol page** (`/enrol/`, booking): right column after the 4 steps: `shippress_form_slot( kind=contact, fallback=<ob_start mailto button> )`. Fallback: cobalt `wp-element-button` "Email your application" → `mailto:hello@kasetsu-cohort.example?subject=<forms_enrol_subject>` (keeps class/href; never links to /contact/ or /enrol/). CF7/WPForms when present (expected fields: name, email, company, role, cohort select [12 / 13 / Intensive], "a test you are running now" textarea, consent checkbox).
- **Contact page**: same slot, fallback "Email Tomás" → `mailto:hello@kasetsu-cohort.example?subject=<forms_mail_subject>`; fields name, email, message.
- **Newsletter page** (standalone, not aliased to posts) "The Thursday Letter" + **home block 9** box + **footer** small line: `shippress_form_slot( kind=newsletter, email=hello@kasetsu-cohort.example, label=forms_email, submit=forms_subscribe, notice=forms_mail_notice, subject=forms_mail_subject )`. Priority MailPoet → MC4WP → CF7/WPForms only with an explicit newsletter form id (`shippress_form_id` filter), never the contact form. Without plugins: required `type=email` (autocomplete=email) + submit "Subscribe", native mailto POST, visible notice: "This opens your email app. Send the request to subscribe — you're not on the list yet."
- Never in the first screen; no `sp-reveal` on any form or its parent column.
- Tokens (light, white / tint ground): `--sp-form-accent:#2454D6; --sp-form-on-accent:#FFFFFF; --sp-form-radius:8px; --sp-form-surface:#FFFFFF; --sp-form-border:#B9C4E6; --sp-form-text:#14182B; --sp-form-focus:#2454D6` (2px outline, offset 2px). Dark (footer `#07143D`, any navy panel): `surface: rgba(255,255,255,.06); border: rgba(255,255,255,.35); text:#FFFFFF; accent:#FFFFFF; on-accent:#0B1F5C; focus:#8FA8F0`. Error: `#B42318` text + 2px left rule (dark: `#FFB4A8`); success: `#14182B` text with 1px cobalt rule (dark: white). Labels Public Sans 14px 700; inputs 48px tall, 16px text; checkbox/radio accent-color cobalt.
- i18n: semantic keys `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `forms_enrol_subject`, `forms_enrol_fallback`, `forms_contact_fallback` added to `inc/i18n/en.php` first, localised in zh-TW, ja, fr, de (rewritten, not literal); extract with `L10N_SEMANTIC=1`, including dynamic block attributes. Five-language `form-runtime-check.php` and `repo-gates.sh forms` must pass; check real CF7 at 390px and desktop, light and dark, without submitting.

## 15. Similarity table (target 80%)

| Dimension | Le Wagon (tok) | Kasetsu Cohort |
|---|---|---|
| Action / deep / ground | #670BFF / #371373 / #FFFFFF | #2454D6 / #0B1F5C / #FFFFFF (hue → blue per plan, same lightness steps) |
| Shares | action ~3%, deep ~28%, ground ~60% | action ~5%, deep ~25–30%, ground ~55% + tint 8% |
| Amber chip | #FFF1D6 / #9A5B00, 12px 700 caps .04em r999 | #FFF1D6 / #8A5300, 12px 700 caps .04em r999 |
| Display | CircularStd 500, H2 44/48 −1px; H1 ≈4.2rem 2 lines white | Figtree 500/600, H2 2.75rem/1.09 −1px; H1 4.5rem/1.05 2 lines white |
| Body | Inter 16/24; panel 17/24 white 85% | Public Sans 16/25.6; panel 17/24 white 85% |
| Container / padding | 1280, x 80; section top 80 | 1280, x 80; section top 80 |
| Hero | rounded window r16, 2.2:1, person right, ~35% scrim | full-bleed (plan), people right, 45→15% navy scrim; inner page heads keep r16 2.2:1 window |
| Hero chip + twin buttons | cream pill + solid / 1px outline, r8 | amber-cream pill + cobalt solid / white 1px outline, r8 |
| Deep panel | inset 80, r40, ≈1984px, rows ≈100 apart | inset 80, r40, ≈1900px, rows 100 apart |
| Panel photos | 440×300 1.47:1, r30 + one larger corner, alternating | 1.47:1, r30 + one 96px corner, alternating |
| Panel button | white 1px outline r8 + arrow | white 1px outline r8 + arrow |
| Cards | 4-up 294w gap 24, photo 1.96:1 flush, r8, 0 4px 14px .12, 18px 700, "Learn more →" | 4-up ≈302w gap 24, photo 1.96:1 flush, r8, 0 4px 14px (navy .12), 18px 700, "Learn more →" |
| Twin pair | 24px icon + bold label + grey sub-line, centred | identical construction (cobalt calendar / amber clock) |
| Imagery | warm documentary photos, brick, plants, laptops | same STYLE family, own photos |
| Motion | no scroll lib; fade 150ms; hover lift; header hairline | reveal-up 600ms (calm), hover lift .2s, CSS header hairline, + required parallax 8–10% |

## 16. Home acceptance checklist
- [ ] Hero = full-bleed/overlay-left/timeline: full-bleed hero-wall photo, left text column on navy scrim, drawn 8-dot horizontal timeline foot (W1–W8 labels); no fact info-bar.
- [ ] KV items 1–7 visible at 1280×800 and 390×844; H1 "Read the test / before you ship it." 4.5rem at ≥1280.
- [ ] Amber cream chip above H1; cobalt solid + white outline buttons; caption bottom right (desktop).
- [ ] Twin-format pair centred with icons + 4 photo-top soft-shadow cards with amber chips and cobalt "Learn more →".
- [ ] One deep navy inset r40 arc panel, 4 alternating rows, photos r30 with one 96px corner, white outline arrow button.
- [ ] Thursday band and hero pass check-parallax.mjs (≥6px desktop + mobile; 0 reduced motion).
- [ ] sp-reveal--up / sp-stagger / sp-count as §11; nothing in hero revealed; no-JS and reduced-motion all visible; sp-motion scroll-to-bottom leaves nothing hidden.
- [ ] ≥8 image positions (14), no repeats, all from §9; no text/logos in photos.
- [ ] Fee table 6 rows matching §10; at 800 and 1280 full width, price nowrap right, not cut; stacks at 390.
- [ ] Cohort 12 dates/seats identical in hero chip, fees block, enrol band (2 March 2027; 9 of 24 seats).
- [ ] Newsletter slot in block 9 + footer, not in first screen, no reveal; mailto notice visible without plugins.
- [ ] First-screen saturation ≤55% (check-first-screen.py); no beige; amber only on chips/icon.
- [ ] ≥500 English words, founder letter 3 paragraphs; no guaranteed results, no awards, no real brands.
- [ ] Fonts Figtree / Public Sans + Noto Sans TC/JP via theme.json fontFace; editor = front end (check-editor-fonts.mjs).
- [ ] auto-gates.mjs en pass (390/1280 no overflow, no overlap, tables intact, ≥8 images).
