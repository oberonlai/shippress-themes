# Norikae Academy — Design spec (stage 1)

Row b49-1 · type **landing** (category education-classes, track course) · archetype single-column-longform · page_structure landing-longform · nav top-bar (in-page anchors + one CTA) · font_direction **sans** · palette "gunjo" (ultramarine) `#2541D4`, energy **vivid** · **IMAGERY: photo** (high-key documentary).
Reference: https://www.freee.co.jp/ (freee front page). No secondary reference. Screens in `brand/ref/`, measured values in `brand/reference-tokens.md`, cited below as `tok(a)…tok(g)`.
All numbers in §8 are binding for the home page, every inner page and all five languages (en, zh-TW, ja, fr, de). Photographs and copy are our own; no freee photograph, illustration, mascot, copy, logo or page layout is copied.
CSS prefix for theme classes: `na-`. Content width 1068px (tok(c)), wide 1290px (tok(c) header width).

---

## 1. Borrowed signature techniques (all must be obvious at a glance; never "soften" them)

### T1 — Audience pair with a fused chevron tab
- **Source:** freee.co.jp, `ref/freee-first.png` y 480–585, tok(c)(d): directly under the hero banner, two equal cards 518px wide with a 32px gap. Each card = a pale-cobalt head (#EBF3FF, ~62px tall) carrying a large deep-blue title (24/700, #1E46AA, the key word bigger than the rest), fused to a white sub-panel underneath with a small chevron `v` centred at the bottom; soft shadow `0 2px 8px rgba(0,0,0,.12)`, radius 8–16. The pair splits the audience in two before anything else is said.
- **Ours (home H2 `#for-you`):** two equal cards, 518px each, gap 32px, inside the 1068 container. Head: background `#EBF0FF`, height 72px, title Schibsted Grotesk 700 1.5rem `#1E3AA8`, the key word at 1.875rem (left card: "You **inherited** the accounts", right card: "You **own** the renewal"). White body: padding 32px; a 16:10 photo (img-03 left, img-04 right, radius 8px); three short lines (Public Sans 1rem/1.65, `#555A66`) each starting with a 6px cobalt dot. Bottom: a 48px tab zone with a 20px chevron-down (1.5px stroke `#1E3AA8`) centred, the whole tab a link to `#lessons`. Card radius 16px, shadow `0 2px 8px rgba(0,0,0,.12)` (tok(d)), the head and body fused (no gap, no border between them).
- **Do not weaken:** exactly two cards of equal width side by side at ≥782px; the pale head with the deep-blue oversized key word; the centred chevron tab at the bottom; the shadow (not a border).

### T2 — Cobalt foot-bar cards
- **Source:** freee.co.jp, `ref/scroll-freee-1000.png` y 139–203 and y 662–726, tok(d): white cards whose **bottom edge is a full-width solid cobalt bar** (#2864F0, 64px tall, radius `0 0 16px 16px`) carrying a centred white 18/700 label and a `>` chevron. The bar is the card's only action; the big panel "all products" uses the same bar across 1068px. Some bars are navy (#143278 / #1D46A9).
- **Ours, three places on home:**
  1. **Hero card row (H1 foot):** three cards, each 1068 − 2×24 gap ÷ 3 = **340px** wide; white body 100px (lesson number "01/02/03" Schibsted 600 0.8125rem `#2541D4`, title Schibsted 700 1.25rem `#2A2D38`, meta line Public Sans 0.875rem `#555A66` e.g. "Weeks 1–2 · 4 live sessions"); foot bar **56px**, `#2541D4` for lesson 1 ("Preview lesson 1 ›"), `#142E78` for lessons 2 and 3 ("Lesson 2 plan ›", "Lesson 3 plan ›"); radius `0 0 16px 16px`, top corners 16px, shadow tok(d).
  2. **Lesson cards (H4 `#lessons`):** three tall cards (340px each, gap 24) each with a 16:10 photo flush to the card top (img-07, img-08, img-09; radius 16 16 0 0), padding 28px, lesson number + title (Schibsted 700 1.5rem), duration line, four bullet lines, then the **64px foot bar** (lesson 1 cobalt "Preview lesson 1 ›" → `/preview/`; lessons 2/3 navy "Read the lesson 2 plan ›" → `/curriculum/#lesson-2`, "…lesson 3…" → `/curriculum/#lesson-3`). The cards overlap the bottom of the H3 warm-grey band by 160px (negative top margin), exactly as freee's product cards overlap its photo-wall band.
  3. **Topics panel (H4b):** one white panel 1068px, radius 16, shadow tok(d), holding the two drifting tile rows (§9) and a centred statement, closed by a **full-width 64px cobalt bar** "See the six-week curriculum ›" → `/curriculum/`.
- **Do not weaken:** the bar is fused to the card (no gap, no margin, no outline-button replacement), full card width, solid colour, white bold label with chevron; ≥56px tall; only bottom corners rounded.

### T3 — Circle-cut documentary cluster on a pale band with a curved top edge and a thin down arrow
- **Source:** freee.co.jp, `ref/scroll-freee-3200.png`, tok(e)(f): five documentary portraits cut as circles at different sizes (≈200, 220, 275 and one large ~560 partly above), scattered left and right around a centred two-line statement in cobalt (26/500); the band is pale cobalt and its top edge is a soft sweeping curve; a thin 1px pale-blue down arrow (~96px) sits under the statement and leads into the next block.
- **Ours (home H5 `#handover`):** full-width band `#EBF0FF`, min-height 760px at 1440. Top edge: decorative inline SVG (aria-hidden) 1440×140 viewBox, `preserveAspectRatio="none"`, path `M0,140 C360,40 900,0 1440,70 L1440,140 Z` filled `#EBF0FF`, sitting on the white section above (white above the curve, wash below). Five circles (`border-radius:50%`, `object-fit:cover`, no border, no shadow) absolutely placed inside the 1290px wide area at ≥1024px:
  | Circle | Image | Diameter | Position (in the 1290×760 area) |
  |---|---|---|---|
  | C1 | img-10 | 420px | left 3%, top −90px (crosses the curve into the white, like freee's large circle) |
  | C2 | img-11 | 270px | left 0, top 380px |
  | C3 | img-12 | 200px | left 25%, top 500px |
  | C4 | img-13 | 280px | right 2%, top 70px |
  | C5 | img-14 | 225px | right 16%, top 330px (overlaps C4 by ~40px, C5 in front) |
  Centre column (x 34–66%, top 250px): statement Schibsted Grotesk 600 **1.875rem/1.45 `#2541D4`**, two lines, centred: "Every account changes hands. / Most handovers happen on a Friday afternoon."; under it a narrative paragraph (Public Sans 1.0625rem/1.65 `#555A66`, max 30rem, centred); under that the **thin down arrow**: inline SVG 48×96, a 1.5px vertical line + a 48px open chevron, stroke `#6FA8FF`, aria-hidden. At <1024px the circles leave absolute positioning: statement first, then a centred flex-wrap cluster of the five circles at 160/120/104/136/112px with gaps 12px (no overlaps, no labels).
- **Do not weaken:** real photographs cut as circles in ≥3 different sizes; one circle larger than 380px crossing the curved edge; the curve (not a straight band edge); the statement in cobalt centred between the circles; the thin arrow.

### T4 (support) — Notched outline pill label
- **Source:** freee.co.jp `ref/freee-first.png` y 665–730, tok(f): a fully round 1px outline pill around a 24/700 section label, its border broken by short gaps (upper-left and lower-right), plus a small dotted rule under the hero eyebrow.
- **Ours:** above every h2 on home and inner pages that opens a "chapter" (H3, H5 uses none, H6, H8, H10, and each inner page's first section). Pill: `display:inline-flex`, height 56px, padding 0 36px, `border:1px solid #1E3AA8`, `border-radius:999px`, label Schibsted Grotesk 600 1.25rem `#1E3AA8`. Notches: `::before` top, left 22%, width 56px, height 3px, top −2px; `::after` bottom, right 22%, same size, bottom −2px; both `content:""` and `background: var(--na-pill-bg, #fff)` (set `--na-pill-bg` to the section background: `#F7F5F5` on warm grey, `#EBF0FF` on wash). Label text is block markup (editable), never CSS content.
- **Dotted eyebrow rule (hero and inner heads):** under the eyebrow, `border-bottom: 2px dotted rgba(255,255,255,.55)` 180px wide (on cobalt) or `#6FA8FF` (on white), preceded by a 8px white/cobalt dot.

### Continuation into inner pages (each technique on ≥4 inner pages)
**Inner page head = the hero banner at smaller scale:** rounded cobalt banner (radius 16, 1068px, height 300px desktop), title left in white (Schibsted 700 clamp(2.25rem, 3.6vw, 3.25rem)) with eyebrow + dotted rule, a 1-line lead, and a photo filling the right 50% of the banner, the photo in an `sp-parallax` wrapper (`--sp-par: 6%`). No text on the photo. Then the page body starts with a T4 pill label.

| Page | Banner photo | T1 audience pair | T2 foot-bar cards | T3 circle cluster | T4 pill |
|---|---|---|---|---|---|
| Preview lesson 1 `/preview/` | img-15 | ✔ "Watch it if you inherited accounts" / "Watch it if you lead the team" | ✔ 5 chapter cards, last bar "Hold a seat in Cohort 07 ›" | — | ✔ |
| Curriculum `/curriculum/` | img-08 | ✔ "Path A: inherited book" / "Path B: renewal owner" | ✔ 3 lesson cards (as H4, with week lists) | — | ✔ |
| Enrol `/enrol/` | img-16 | ✔ "Individual seat" / "Team seat" | ✔ 3 cohort date cards, bars "Hold a seat ›" (anchor to form) | — | ✔ |
| Instructors `/instructors/` | img-01 | — | ✔ 3 lead-instructor cards (img-10, img-13, img-14), bars "Read Maren's notes ›" etc. (anchors) | ✔ guest cluster (img-11, img-12, img-15) | ✔ |
| Stories `/stories/` | img-05 | — | ✔ 3 story cards, bars "Read the Brightloop story ›" (anchors) | ✔ smaller cluster (3 circles img-06, img-09, img-17) | ✔ |
| About `/about/` | img-17 | ✔ "Why we started" / "What we refuse to teach" | — | ✔ 3-circle cluster (img-02, img-03, img-04) | ✔ |
| Waitlist (newsletter) `/waitlist/` | img-06 | — | ✔ one panel whose foot bar is the form area heading strip (static, non-link) | — | ✔ |
| Contact `/contact/` | img-04 | ✔ "Questions about a seat" / "A private cohort for your team" | — | — | ✔ |
T1 on 5 inner pages, T2 on 6, T3 on 3, T4 + banner head on all 8 ✔.

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** freee's first screen is a white page under a fixed white header with a cobalt "start free" button. A **rounded sky-blue banner** (1068×300, r16, a gradient from saturated sky blue to a pale warm glow) carries, on the left, a small eyebrow with a dot and a dotted underline, a one-line lead, a big two-colour promise headline and **one big orange CTA with an arrow**; on the right, the product shown as **tidy floating ledger cards on a phone** with a 3D mascot in front of a mountain photo, and a white **award laurel badge** in the top-right corner. Under the banner a small **pause control** (the banner is a Swiper slider). Under that, **two audience cards with chevron tabs** split the visitor into companies vs individuals. **Story:** "make the back-office chores light, so you can spend time on what you like" — one big action, two audiences, the product as friendly cards. **Signature motion:** the banner slides/cross-fades on a timer (~5s) with a pause button; hover transitions 0.2s ease; otherwise calm and confident (tok(g)).

**(2) Our translation (customer-success onboarding course for SaaS teams; same composition idea, same motion idea, same image type = photographs).** The story becomes **"the account you inherited becomes legible"**: a CSM receives a book of accounts after the launch team has moved on; in six weeks the mess turns into a readable map. The rounded banner stays — **cobalt gradient, r16, inside the 1068 container** — with the eyebrow + dotted rule, a one-line lead, the big headline and **one high-contrast CTA** on the left. freee's floating ledger cards on a phone become **a documentary photograph of a lesson table** (open laptops with blank screens, a printed onboarding map with sticky notes, coffee cups, two hands pointing at the map) filling the banner's right side. freee's timed slide change becomes a **one-time cross-fade between the same table at 09:00 (map blank) and at 16:00 (map marked up)** — the "legible" story told by the photograph itself. The award laurel becomes a **white "Next cohort" badge** on the photo's corner (a fact, not an award). The pause control + slider dots become the **timeline line with three markers 01–02–03**, and the two audience cards with chevrons become the **card row of three lesson blocks with fused foot bars** (row hero_footer = card-row); the two-audience split moves to H2 right below, keeping freee's order "banner → split cards".

**(3) KV checklist (all six visible in the first screen at 1440×900; #1–#4 and #6 also at 390×844)**

| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Rounded sky-blue banner (1068×300, r16, gradient) holding text left + scene right | Rounded cobalt banner 1068×500, r16, `linear-gradient(115deg,#2541D4 0%,#2F52E0 55%,#4D78EE 100%)`; left 46% text, right 54% photo flush to the banner's top/right/bottom edges | y 96→596 at 1440×900, centred in container | banner static; photo `sp-parallax` `--sp-par: 8%` (mobile 6%) | img-01 |
| 2 | Product as tidy floating cards on a phone + mascot (the "scene") | Documentary photo of the lesson table: laptops (blank screens), printed onboarding map, sticky notes, two hands pointing; cross-fades once to the same table at 16:00 with the map marked up | right 54% of the banner | one-time cross-fade img-01 → img-02 at 2.5s over 1.5s (CSS, total 4s, stops; reduced-motion / `?sp-static`: img-02 shown directly) | img-01, img-02 |
| 3 | Eyebrow with dot + dotted underline, one-line lead, big two-colour headline | Eyebrow "● Cohort 07 · six weeks · live online" + 180px dotted white rule; lead "A course for the people who inherit the accounts." (1.25rem white 90%); headline "Inherited accounts, **made legible.**" (Schibsted 700, clamp(2.75rem,4.7vw,4.25rem), white; "made legible." in `#BFD0FF`) | banner left, padding 56px | none (hero has no reveal) | — |
| 4 | One big orange CTA with arrow | One big white button "Preview lesson 1 →" (64px tall, r6, `#2541D4` text Schibsted 700 1.25rem); the only CTA on the banner and the one repeated across the page | under headline, banner left | hover 0.2s ease: background `#EBF0FF`, arrow moves 4px right (tok(g)) | — |
| 5 | Pause control under the slider + the two audience cards with chevron tabs | Timeline line: 1px `#C9D4FF` line across the 1068 container with three 14px cobalt ring markers labelled 01 · 02 · 03, each above its card; under it the card row of three lesson blocks with fused foot bars (T2) | y 620→636 line, y 652→808 cards | line draws left→right once on load, 900ms `cubic-bezier(.2,.7,.2,1)` (CSS `scale-x` from 0; reduced-motion/static: full line). Cards: no reveal (first screen) | — |
| 6 | White award laurel badge top-right of banner | White badge with two thin laurel-like brackets drawn as 1px arcs (inline SVG, no text in SVG): "Next cohort · 12 Jan 2027 · 18 seats" (Public Sans 600 0.8125rem `#16224A`, white background, r999, padding 8/16) | top-right corner of the photo, 20px inset (desktop); at <782px moves into the text column under the eyebrow (static, not absolute) | none | — |

All images of the checklist (img-01, img-02) are in §10 and marked HOME.

---

## 3. First-screen composition

**hero_composition = split-photo-right · hero_text = beside-photo · hero_footer = card-row · hero_fingerprint = split-photo-right/beside-photo/card-row**

- **split-photo-right:** the photo occupies the **right 54%** of the rounded banner (≈577×500px at 1440, aspect ≈1.15:1, `object-fit: cover`, focal point at the printed map, `object-position: 40% 55%`), flush with the banner's top, right and bottom edges; the banner's radius clips the photo's right corners (banner `overflow: clip`). The photo is never full-bleed to the viewport and never sits behind the text.
- **beside-photo:** the text column is the **left 46%** of the banner on the cobalt gradient, vertically centred, padding 56px left / 48px right; eyebrow → dotted rule → lead → H1 → CTA. No text on the photo except the white badge (KV #6), which is a small chip, not a headline.
- **card-row:** under the banner, the **timeline line** (KV #5) and the **row of three lesson foot-bar cards** (T2.1), aligned to the banner edges (same 1068 width), all visible above the fold at 1440×900 (bottom of cards ≈ 808px).
- **Header (72px, white, fixed on scroll as freee, tok(g)):** logo text "Norikae Academy" left (Schibsted 700 1.25rem `#16224A`, with a small cobalt "N→" glyph drawn as inline SVG), anchor menu centre (For you · Lessons · Handover · Fees · Instructors · FAQ, Public Sans 500 0.9375rem `#2A2D38`), right: cobalt button "Preview lesson 1" (r5, 40px tall, Schibsted 700 0.9375rem white, tok(d)) + language switcher. One menu only. Mobile: logo + "Preview" button + menu toggle (core navigation overlay).
- **Mobile 390×844:** banner becomes a stacked card (radius 16, margin 16): text block first (padding 28/24; eyebrow; badge as a static chip under the eyebrow; lead; H1 2.5rem; CTA full width 56px), then the photo 4:3 under it inside the same rounded banner (still `sp-parallax`, 6%). Under the banner: the timeline line with three markers (short, 1px) and the three cards stacked vertically (gap 12). No vertical text, no absolutely positioned labels over text.
- First-screen saturated share target ≈ 30% (banner text half ≈ 19%, foot bars ≈ 4%, header CTA, markers); limit 55% (vivid).

---

## 4. Home blocks (order fixed; anchor menu targets in `#`)

| # | Block (anchor) | Purpose | Layout & images | Copy amount |
|---|---|---|---|---|
| H1 | Hero `#top` | Promise + the one action | §3: cobalt split banner (img-01 → img-02 cross-fade), badge, timeline line, 3 lesson foot-bar cards | eyebrow, lead (9 words), H1 (4 words), CTA, 3×(title + meta) |
| H2 | Audience pair `#for-you` (T1) | Split the visitor: inherited book vs renewal owner | two 518px cards, pale head + white body with 16:10 photos img-03 (left), img-04 (right), chevron tabs → `#lessons` | 2 titles + 2×3 lines; intro line above (1 sentence, centred, 1.125rem) |
| H3 | Why this course `#why` (T4 + photo walls) | Narrative 1: what goes wrong after launch | warm grey `#F7F5F5` band, full width, 640px tall; **photo walls** left and right (freee photo-wall band): img-05 left, img-06 right, each 360px wide × full band height, `object-fit:cover`, `filter: grayscale(.55) brightness(1.08)`, overlay `rgba(247,245,245,.45)`; centre column 560px: T4 pill "Why Norikae", h2 (2 lines), 2 paragraphs | **narrative paragraph 1 + 2** (≈130 words) |
| H4 | Lessons `#lessons` (T2.2) | The three lesson blocks in depth | three 340px foot-bar cards with img-07, img-08, img-09, overlapping H3's bottom by 160px; h2 + 1-line intro above them (left aligned) | 3×(title, duration, 4 bullets) |
| H4b | Topics panel (T2.3) | Everything the six weeks touch | white panel 1068, two rows of pale-cobalt tiles drifting in opposite directions (`sp-marquee`), centred statement h3 + 2 lines, full-width cobalt foot bar → `/curriculum/`. Tiles: `#EBF0FF`, r10, height 96px; word tiles 260px (Schibsted 600 1.125rem `#1E3AA8`: "Handover notes", "Health signals", "Stakeholder map", "Renewal calendar", "QBR in one page", "Escalation path", "Usage review", "The first 90 days") alternating with 96px square icon tiles (simple 1.5px cobalt line icons, inline SVG: note, map pin, calendar, people, chart, flag) | 8 tile words + 2-line statement |
| H5 | Handover cluster `#handover` (T3) | Narrative 2: the human side of a handover | §1 T3: curved-top wash band, 5 circles img-10…img-14, centred statement + paragraph + thin arrow | statement (2 lines) + **narrative paragraph 3** (≈70 words) |
| H6 | Inside lesson 1 `#preview` | What the free preview contains | wash band continues (no edge); two columns 50/50: left = photo img-15 in a **large white circle backdrop** (freee's mock-in-circle, `ref/scroll-freee-3200.png` bottom): white circle 560px behind, photo 16:10 r16 480px wide on it with shadow tok(d); right = T4 pill "Lesson 1 preview", quoted h2 "“I got 40 accounts and one spreadsheet.”" (the quote marks in cobalt), paragraph, 5 chapter lines with timestamps (00:00 / 06:40 / 14:15 / 23:30 / 31:05) in a 1px-ruled list, the cobalt CTA "Preview lesson 1 →" (r6, 56px) | quote + 60-word paragraph + 5 chapter lines |
| H7 | What you leave with `#leave-with` | Artefacts (deep navy band) | full-width `#0E1A4F`, padding 120/140; left h2 white + paragraph `rgba(255,255,255,.78)`; right 2×2 grid of outline tiles (1px `rgba(111,168,255,.45)`, r16, padding 28): number in `#6FA8FF` (Schibsted 600 0.875rem), title white 1.25rem 700, one line. Tiles: Handover note, Account map, Renewal calendar, First-90-days plan. No photo (the band is the page's one dark rest) | h2 + 50 words + 4×(title+line) |
| H8 | Fees & dates `#fees` | Prices and the three cohorts | white; T4 pill "Fees"; h2; **price table full width 1068** (§11): 6 rows (§8 fees), columns Item · What's included · Price (right, nowrap, Schibsted 700 1.25rem `#2A2D38`); under it three cohort date cards (T2 small: white, r16, shadow tok(d)), each with date, seats, foot bar navy "Hold a seat ›" → `/enrol/`; one line "Prices exclude VAT…" | table + 3 date cards + 1 note line |
| H9 | Instructors `#instructors` | People who teach | white; split 5/7: left photo img-16 (the three lead instructors at the lesson table, 4:5, r16); right: T4 pill "Instructors", h2, a two-column list of the 7 people (name Schibsted 700 1.125rem `#2A2D38`, role 0.875rem `#555A66`, one line each, separated by 1px `#E3E7F2` rules), link "Meet the instructors ›" → `/instructors/` | h2 + 7×(name, role, 1 line) |
| H10 | FAQ `#faq` | Objections | warm grey band; T4 pill "FAQ"; 6 `core/details` items in a single 760px column, white rows r10, summary Schibsted 600 1.125rem, chevron `#2541D4` right | 6 Q + 6×(40–60 words) |
| H11 | Close `#start` | The one action, last time | rounded cobalt banner again (1068, r16, same gradient), but text centred: display line Schibsted 700 **4.5rem** white "Read the account before the renewal reads you." (2 lines at 1440), one line lead, the white CTA "Preview lesson 1 →" + a text link "or join the waitlist for Cohort 08" → `/waitlist/`; no photo | display line + 1 line |
| — | Footer | Navigation + waitlist slot | `#0E1A4F`; 4 columns: brand + address + hours, Course (Preview, Curriculum, Enrol, Fees), Academy (About, Instructors, Stories, Journal, Contact), Waitlist (newsletter form slot, §12, on dark tokens); bottom row privacy · terms, © 2027 | — |

**Home ≥8 photo positions:** img-01, img-02 (H1), img-03, img-04 (H2), img-05, img-06 (H3), img-07, img-08, img-09 (H4), img-10…img-14 (H5), img-15 (H6), img-16 (H9) = **16 photographs, all different**.

### Narrative paragraphs (draft; keep the facts, rewrite freely)
1. (H3) "Launch teams are good at launches. Then they move on to the next product, and somebody else receives forty accounts, a shared folder and a calendar full of renewals they did not negotiate. Nobody wrote down why the customer bought, who actually uses the product, or which promise was made on the last call."
2. (H3) "Norikae Academy is a six-week cohort for that somebody. Twelve live sessions, three lesson blocks and one rule: everything you learn is applied to an account you already own, in the week you learn it. You leave with a handover note, an account map and a renewal calendar you can show your manager."
3. (H5) "A handover is a conversation between three people who are rarely in the same room: the person leaving, the person arriving and the customer. We teach the first meeting, the second call and the note that makes the third one unnecessary."

### Comparison with recent homes (structure must not repeat)
| Theme | Home order | How Norikae differs |
|---|---|---|
| Shokan Studio | hero → band → numbers → method → thirty-day map → findings → proof → pricing → faq → request | No number band, no map/method grid; Norikae's spine is banner → audience pair → photo-wall band with overlapping foot-bar cards → circle cluster |
| Kikaku Office | hero → story → day → keeps → ninety (alternating rows, dashed spine) → fees → journal → close | No alternating rows, no dashed spine, no journal on home |
| Honshitsu Academy | hero → strip → problem → modules → curriculum → outcomes → sample → instructors → fees → faq → close | Same industry family, so the difference is deliberate: no module grid/strip; lessons appear as fused foot-bar cards overlapping a photo-wall band; fees come **before** instructors; the instructors block is one photo + name list (no portrait grid) |
| Koeage Academy | hero → rail (12-week ticks) → change → method → cohort → coaches → room → hours → talks → journal → close | No week rail or ticks (only a 3-marker line), no coach portraits, no room/hours blocks |
Shared only by convention: FAQ → close at the end. The signature pieces (rounded split banner, audience pair with chevron tabs, foot-bar cards, curved circle cluster, notched pills, drifting tile rows) appear in none of them.

---

## 5. Inner pages (landing track: footer-reachable; header menu = anchors + CTA)

| # | Page (slug) | Template / pattern | Key content |
|---|---|---|---|
| 1 | Preview lesson 1 (`preview`) | page-preview | The CTA destination. Banner head (img-15). A 16:9 "video still" panel (img-07, with a 72px white circular play mark as inline SVG, not a real player), T1 pair "who should watch", 5 chapter foot-bar cards (00:00 Read the folder you were given · 06:40 The three questions for the leaver · 14:15 Find the real user · 23:30 The note you write on day five · 31:05 What to say on the first customer call), transcript excerpt (180 words), "Get the full preview by email" line + newsletter slot (kind newsletter → waitlist list, §12), last foot bar "Hold a seat in Cohort 07 ›" → `/enrol/` |
| 2 | Curriculum (`curriculum`) | page-curriculum | Six weeks in three lessons; anchors `#lesson-1/2/3`; each lesson = foot-bar card with photo (img-07/08/09) + a ruled list of its 4 sessions (title, 90 min, date pattern Tue/Thu); T1 pair Path A/Path B; artefacts navy band (reuse H7 layout) |
| 3 | Enrol (`enrol`) — booking page | page-enrol | T1 pair Individual/Team seat; fee table (same 6 rows as home); 3 cohort date cards; 5-step process list (§8); `shippress_form_slot` kind contact with mailto fallback "Email us to hold a seat" (§12); refund + VAT terms |
| 4 | Instructors (`instructors`) | page-instructors | 3 lead instructors as foot-bar cards with portraits (img-10 Maren Holt, img-13 Daniel Osei, img-14 Priya Raman), 4 more people in a ruled list; T3 cluster of guest CSMs in working moments |
| 5 | Stories (`stories`) | page-stories | 3 stories (Brightloop, Tallyfield, Kestrel Desk; §8) as foot-bar cards + long text sections with pull quotes; T3 small cluster |
| 6 | About (`about`) | page-about | Founding story 2021, Rotterdam room, timeline paragraph (prose, not a vertical timeline), principles T1 pair, T3 3-circle cluster, address + hours |
| 7 | Waitlist (`waitlist`, page code **newsletter**) | page-newsletter | Early access to Cohort 08 (9 Mar 2027) and the monthly "Handover Notes" letter; what you get, cadence (first Tuesday monthly), newsletter form slot (email + submit) in a white panel on wash, privacy line |
| 8 | Contact (`contact`) | page-contact | T1 pair (seat questions / private cohort); address, hours, email; `shippress_form_slot` kind contact + mailto fallback |
| 9 | Thanks (`thanks`) | page-thanks | Post-signup page: "Check your inbox", what happens next (3 lines), link back to preview |
| 10 | Privacy (`privacy`) | page-legal | Plain-language privacy (no reveal effects) |
| 11 | Terms (`terms`) | page-legal | Enrolment terms: refunds, transfers, recordings |
| 12 | Journal (`journal`, role posts, page code **news**) | home.html / archive | Posts list; 3 posts: "Cohort 07 dates are set" (category Announcements, tags cohort, dates), "What a good handover note contains" (category Notes, tags handover, templates), "The second call" (category Notes, tags renewal, calls). screens: article → post 2, category → Notes, tag → handover |
Footer: all of 1–12. Header CTA → `/preview/`.

---

## 6. Colour (reference relationships kept)

| Role | Ours | freee (tok(a)) | Δ / reason | Share |
|---|---|---|---|---|
| Primary cobalt (CTA, foot bars, banner, markers) | `#2541D4` | `#2864F0` | Hue 222°→230°, L −6%: the row's assigned hex (gunjo ultramarine); keeps the catalogue distinct from freee while the cobalt role stays identical | 15% |
| Banner gradient end / hover | `#4D78EE` | sky gradient `#4A9BE0`-ish | same direction (darker top-left → lighter right), kept within cobalt so white text holds ≥4.5:1 on the text side | in banner |
| Deep blue (h3, pill labels, links on pale) | `#1E3AA8` | `#1E46AA` | L −3%, hue toward our cobalt | text |
| Navy foot bars | `#142E78` | `#143278` | ≈ same | <3% |
| Deep navy (H7 band, footer) | `#0E1A4F` | navy `#143278` | darker: row note "cobalt / white on deep navy" requires one deep navy ground | 12% |
| Pale cobalt wash | `#EBF0FF` | `#EBF3FF` | within ±2% | 18% |
| Warm grey ground | `#F7F5F5` | `#F7F5F5` | identical | 12% |
| White | `#FFFFFF` | `#FFFFFF` | identical | 35% |
| Heading ink | `#2A2D38` | `#323232` | −4% L, slight cool | text |
| Body text | `#555A66` | `#595959` | ≈ same, slight cool | text |
| Accent (on navy only) | `#6FA8FF` | orange `#FF6A13` (hero CTA only) | changed: freee's orange is a second action colour; this course has **one** repeated CTA, so the hero CTA is white-on-cobalt and the accent becomes sky blue on navy/arrows only | <2% |
| Rules / borders | `#E3E7F2`, `#C9D4FF` (timeline) | light greys | — | — |
| Light on cobalt | `#BFD0FF` (headline second colour) | freee two-colour headline (white + cobalt) | inverted for the cobalt ground | — |

- **First-screen saturation:** target ≈30%, **limit 55%** (palette_energy vivid; `scripts/check-first-screen.py`). Never fill the whole first screen with cobalt: header and page ground stay white.
- Contrast: white on `#2541D4` 7.0:1, white on `#2F52E0` 5.8:1 (text side), `#555A66` on white 6.9:1, `#1E3AA8` on `#EBF0FF` 8:1, white on `#0E1A4F` 16:1.
- theme.json palette slugs: `cobalt`, `cobalt-bright`, `deep-blue`, `navy`, `deep-navy`, `wash`, `warm-grey`, `white`, `ink`, `body`, `sky`, `rule`.

---

## 7. Type (font_direction: **sans**)

- **Latin headings:** **Schibsted Grotesk** (600, 700; OFL). **Latin body:** **Public Sans** (400, 500, 600; OFL). Both sans — no serif anywhere.
- **CJK:** zh-TW **Noto Sans TC** (Gothic / sans; 500, 700, subset), ja **Noto Sans JP** (Gothic / sans; 500, 700, subset). No Noto Serif.
- Stacks (theme.json `fontFamilies` with `fontFace`, so editor iframe and front end load the same files):
  - heading: `"Schibsted Grotesk", "Noto Sans TC", "Noto Sans JP", system-ui, sans-serif`
  - body: `"Public Sans", system-ui, -apple-system, "Segoe UI", sans-serif`
  - `:root:lang(zh-TW)` display: `"Schibsted Grotesk", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`; body: `"Public Sans", "PingFang TC", "Microsoft JhengHei", sans-serif` (no theme zh font, no JP font in body — repo contract).
  - `:root:lang(ja)` display: `"Schibsted Grotesk", "Noto Sans JP", "Hiragino Sans", "Yu Gothic", sans-serif`; body: `"Public Sans", "Hiragino Sans", "Yu Gothic", sans-serif`.
  - Because style.css uses `:lang(`, copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and require it. CJK subsets: use the Hokuto/Hada replacement method (the zh subset script is broken).
- **Scale (theme.json fontSizes; tok(b) in brackets):**
  | Token | Size | Weight / line-height / tracking | Use |
  |---|---|---|---|
  | display | **4.5rem** (72px) | 700 / 1.05 / −0.02em | H11 close line (max token ≥4.25rem ✔) |
  | hero | clamp(2.75rem, 4.7vw, **4.25rem**) | 700 / 1.04 / −0.02em | H1 |
  | x-large (h2) | clamp(1.875rem, 2.6vw, 2.375rem) | 600 / 1.3 / 0 | section titles [freee h2 34/51 500] |
  | large (h3) | 1.5rem | 700 / 1.45 / 0, `#1E3AA8` on pale | card titles [freee h3 24/36 700 #1E46AA] |
  | statement | 1.875rem | 600 / 1.45 | T3 statement, H6 quote |
  | medium | 1.25rem | 600–700 / 1.4 | pill labels [freee pill 24/700], lead, prices |
  | body | 1.0625rem | 400 / 1.65 | paragraphs [freee 16/24] |
  | small | 0.875rem | 400–500 / 1.55 | meta, footer |
  | label | 0.8125rem | 600 / 1.3 / 0.06em uppercase (Latin only) | lesson numbers, badges |
- CJK: headings ≈0.8× Latin size (H1 zh/ja clamp(2.25rem,3.8vw,3.375rem)), letter-spacing 0.04em (freee's JP tracking tok(b)), body line-height **1.85**; no uppercase. fr/de: `hyphens: auto` on body and h2/h3; H1 `overflow-wrap: anywhere` fallback.
- Buttons: header CTA Schibsted 700 0.9375rem, r5, 40px; hero/close CTA 1.25rem 700, r6, 64px (mobile 56px); foot bars Schibsted 700 1.125rem (tok(d) 18/700) + chevron.

---

## 8. Fixed facts (brand.md must match; identical in every language)

- **Name:** Norikae Academy. **Founded:** 2021 by Maren Holt. **Place:** Studio 3B, Havenkade 14, 3011 Rotterdam, Netherlands (fictional unit). Live sessions online; one optional in-person kick-off morning per cohort at the studio.
- **Audience:** customer-success managers and team leads at B2B SaaS companies (10–500 staff) who inherit accounts after a launch or reorganisation.
- **Course:** 6 weeks · **12 live sessions × 90 min** (Tuesdays and Thursdays, 16:00–17:30 CET) · **3 lesson blocks** · **18 seats** per cohort · recordings for 12 months.
  - Lesson 1 — *Read the account you inherited* (weeks 1–2, sessions 1–4)
  - Lesson 2 — *Map the people and the product* (weeks 3–4, sessions 5–8)
  - Lesson 3 — *Own the renewal* (weeks 5–6, sessions 9–12)
- **Free preview:** Lesson 1 preview, **38 minutes**, 5 chapters (timestamps §5), email only, no card.
- **Cohorts:** Cohort 07 starts **Tue 12 Jan 2027** (18 seats); Cohort 08 starts **Tue 9 Mar 2027** (waitlist open); Cohort 09 starts **Tue 4 May 2027**.
- **Fees (6 items, EUR, excl. VAT):**
  | Item | Included | Price |
  |---|---|---|
  | Lesson 1 preview | 38-minute recorded preview, 5 chapters, handover-note template | Free |
  | Individual seat | 12 live sessions, 3 lesson blocks, recordings 12 months, 4 templates | €1,290 |
  | Team seat (3+ from one company) | Same as individual seat, per person | €1,090 |
  | Private cohort (up to 12 people) | 12 sessions on your accounts, scheduled with your team | €11,800 |
  | Account review add-on | 60-minute one-to-one with an instructor on one live account | €180 |
  | Alumni refresher | Re-join any one lesson block in a later cohort | €240 |
  Full refund until 14 days before the first session; one free transfer to a later cohort.
- **People (7):** Maren Holt — founder, lead instructor (Lesson 1); Daniel Osei — instructor (Lesson 2, stakeholder maps); Priya Raman — instructor (Lesson 3, renewals); Tomás Vidal — cohort lead (sessions, recordings); Elise Marchetti — programme coordinator (enrolment, invoices); Hana Kobler — guest, support operations; Lucas Ferreira — guest, onboarding analytics.
- **Stories (3, fictional companies, qualitative):** Brightloop (scheduling SaaS; a CSM inherited 40 accounts and rebuilt the handover notes in four weeks); Tallyfield (invoicing SaaS; a team of five took Lesson 3 before their first renewal season and agreed one renewal calendar); Kestrel Desk (help-desk SaaS; a team lead used the private cohort to write one handover format for the whole team). No percentages or guaranteed outcomes.
- **Artefacts (4):** Handover note, Account map, Renewal calendar, First-90-days plan.
- **Enrolment process (5 steps):** 1 Watch the Lesson 1 preview → 2 Hold a seat (form or email) → 3 20-minute intro call → 4 Invoice and course access → 5 Kick-off session.
- **Hours:** enquiries answered Mon–Fri 09:00–17:00 CET, within one working day. **Email:** hello@norikae-academy.example.
- **A day (brand.md "day" / daily routine):** a cohort Tuesday — 09:00 Tomás uploads Thursday's recording; 11:00 instructors review handover notes; 16:00 live session; 17:30 office hour in the shared room.

---

## 9. Scroll effects & parallax (≤3 effect types per page; hero has no reveal)

| Effect | sp class | Where | Source | Trigger / timing / easing |
|---|---|---|---|---|
| **Parallax** (required) | `sp-parallax` on the hero banner's photo wrapper `figure.na-hero__photo` (img-01/img-02 are the moving layer; text column and badge are **outside** the moving layer) | H1; inner page heads (`--sp-par: 6%`); H3 photo walls are **not** parallax (keep to one per screen) | freee Swiper slide motion (timed movement inside the banner, tok(g)) translated into scroll-linked drift | CSS scroll-driven `view()`; IO+translate3d fallback; **`--sp-par: 8%`** desktop, **6%** at <782px (still ≥6px displacement); layer scale 1.18; linear (scroll-linked). Reduced-motion / `?sp-static` / editor: no movement |
| Reveal up + stagger | `sp-stagger` on the parent, `sp-reveal sp-reveal--up` on children | H2 two cards; H4 three lesson cards; H5 five circles + statement (desktop); H7 four tiles; H9 name list; inner foot-bar card rows | freee card hover/entrance calm (0.2s ease, tok(g)); our entrance from the sp set (stage-a) | IO, 1% in view; theme CSS: `--sp-dur: .6s`, `--sp-dist: 16px`, `--sp-ease: cubic-bezier(.2,.7,.2,1)`; stagger 0.12s steps (sp default). Cards with hover set `transition-delay:0s` on hover rules |
| Marquee | `sp-marquee` on each tile row of H4b (content duplicated once, `aria-hidden="true"`) | H4b rows; row 2 gets theme class `na-marquee--rev` (`animation-direction: reverse`) | freee product tiles drifting in two rows, opposite directions (`ref/scroll-freee-1000.png`, tok(f)) | `animation-duration: 40s` linear infinite (theme override of sp default 30s); reduced-motion: static first set |
- Not used: sp-count, zoom, wipe, mask. No reveal on: H1, forms, the price table (H8 table), FAQ content, legal pages, footer.
- Hero-only CSS animations (not sp-scroll): photo cross-fade (KV #2) and timeline line draw (KV #5); both wrapped in `@media (prefers-reduced-motion: no-preference)` and disabled under `html.sp-no-motion` (final state: img-02 visible, line full).
- Validation: `check-parallax.mjs` (hero layer displacement ≥6px desktop and mobile; ≥3 reveals hidden before entry; none left transparent; reduced-motion 0).

---

## 10. Images (17; one STYLE for all; webp ≤300 KB, ≤2000px; no cut-outs)

**STYLE (IMAGERY: photo — identical string for every image):**
`High-key natural-light documentary photograph, real working moment in a bright modern office or co-working studio with white walls and pale wood tables, soft daylight from large windows, unposed, shallow depth of field, warm natural skin tones, diverse adults in casual business clothing, subtle cool blue accents in objects (notebooks, mugs, sticky notes), clean and uncluttered, 35mm lens look, no studio gloss, no text, no letters, no numbers, no logos, no brand marks, laptop and phone screens blank or softly out of focus, international neutral setting, no Japanese elements.`

| id | Subject / composition | Ratio | Used on | HOME |
|---|---|---|---|---|
| img-01 | Lesson table from slightly above at morning light: two open laptops (blank screens), a large printed onboarding map (boxes and arrows, no readable text) with a few blank sticky notes, two coffee cups, two hands pointing at the map; empty right third | 4:3 | H1 banner (base); Instructors head | ✔ |
| img-02 | Same table, same framing, late afternoon warm light: the map now covered with blue sticky notes and drawn lines, laptops closed halfway, a notebook open | 4:3 | H1 banner (cross-fade end); About T3 circle | ✔ |
| img-03 | A CSM at a desk opening a thick shared folder of printouts, laptop beside, slightly overwhelmed but calm, side view | 16:10 | H2 left card; About circle; Contact head | ✔ |
| img-04 | A team lead at a standing desk on a video call (screen out of focus), calendar printout pinned beside | 16:10 | H2 right card; Contact head; About circle | ✔ |
| img-05 | Wide view of an open-plan office corner with people working in small groups, natural light (for desaturated photo wall) | 3:4 | H3 left wall; Stories head | ✔ |
| img-06 | Three people at a whiteboard, one drawing boxes and arrows (account stages), backs and profiles | 3:4 | H3 right wall; Waitlist head; Stories circle | ✔ |
| img-07 | Close-up: hands writing a handover note on paper next to a laptop, a printed list of account names (unreadable) | 16:10 | H4 lesson 1; Preview video still; Curriculum lesson 1 | ✔ |
| img-08 | Two people mapping stakeholders with sticky notes on a glass wall | 16:10 | H4 lesson 2; Curriculum head + lesson 2 | ✔ |
| img-09 | A CSM on a call with a headset, a printed renewal calendar in front, focused smile | 16:10 | H4 lesson 3; Curriculum lesson 3; Stories circle | ✔ |
| img-10 | Portrait in working context: woman in her 40s (Maren Holt) explaining at a lesson table, mid-gesture, head and shoulders, centred for circle crop | 1:1 | H5 C1 (420px); Instructors card | ✔ |
| img-11 | Portrait: young man at a laptop laughing with a colleague off-frame | 1:1 | H5 C2; Instructors cluster | ✔ |
| img-12 | Portrait: two colleagues handing over a folder, both smiling, handshake-free | 1:1 | H5 C3; Instructors cluster | ✔ |
| img-13 | Portrait: man in his 30s (Daniel Osei) at a whiteboard, turned toward camera | 1:1 | H5 C4; Instructors card | ✔ |
| img-14 | Portrait: woman in her 30s (Priya Raman) with a headset, listening, notebook in hand | 1:1 | H5 C5; Instructors card | ✔ |
| img-15 | Small cohort (5 people) around one table with laptops, one person presenting from a printed map, wide | 16:10 | H6 preview photo; Preview head; Instructors cluster | ✔ |
| img-16 | The three lead instructors standing together at the lesson table, relaxed, looking at a printed map, three-quarter view | 4:5 | H9 instructors; Enrol head | ✔ |
| img-17 | The empty studio room at Havenkade in morning light: long table, chairs, whiteboard, plants, window | 16:9 | About head; Stories circle; Thanks | — |
Home uses 16 (all different). Same image never twice on one page (Instructors: head img-01, cards img-10/13/14, cluster img-11/12/15). Per-image prompt = subject column; generation one by one with `scripts/grok-image.sh`; read each, regenerate any with text, logos, broken faces/hands or style drift.

---

## 11. Responsive rules

- **390px first screen:** no vertical (writing-mode) text, no absolutely positioned labels over text; the badge is a static chip in the text column; the banner stacks text → photo; H1 2.5rem max, ≤4 lines; no horizontal overflow (`html, body {overflow-x: clip}`).
- **Price table (H8, Enrol):** at ≥782px the table spans the **full 1068px content width**; columns 28% / auto / 18%; the price column `white-space: nowrap; text-align: right`, never clipped (check at 800 and 1280); "Free" also right aligned. At <782px every table becomes **stacked cards**: each row a block (item bold, included below, price on its own line right-aligned), `thead` visually hidden. Any other table (session list, legal) stacks the same way.
- Audience pair, lesson cards, cohort date cards: 2/3 columns at ≥1024px, 2 at 782–1023 (third card full width), 1 column <782px; foot bars stay fused.
- T3 cluster: absolute layout only ≥1024px; below, statement then wrapped circle cluster (§1).
- H4b marquee rows: tile height 72px on mobile, 2 rows kept; overflow clipped within the panel.
- H6: columns stack (photo first), white circle backdrop 320px.
- H7 grid: 2×2 → 1 column.
- Header: menu collapses to overlay <960px; CTA stays visible.

---

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)

Read `pipeline/assets/forms/README.md`; copy `shippress-forms.php` to `inc/`, CSS/editor JS to `assets/` unchanged, require in functions.php.
- **Enrol (`/enrol/`, booking page)** and **Contact (`/contact/`)**: PHP pattern, `ob_start()` around the literal mailto button markup (`mailto:hello@norikae-academy.example?subject=…`, label `_t('enrol_email')` / `_t('contact_email')`), then `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`. Position: Enrol — after the 5-step process, in a white panel (r16, shadow tok(d), padding 40) under T4 pill "Hold a seat"; Contact — right column beside the address block. CF7 first, then WPForms; otherwise the mailto button. Never a link to `/contact/`.
- **Newsletter / waitlist:** `/waitlist/` page (page code newsletter; standalone, not an alias of the journal) in a white panel on wash; **footer** waitlist column on deep navy; **Preview** page after the chapter list. Each: `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@norikae-academy.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )`. MailPoet (explicit ID) → MC4WP; CF7/WPForms only via explicit newsletter ID. No plugin: required email input + submit, native mailto POST, notice "Opens your email app. Send the request to join the waitlist; you are not on the list yet."
- **Fields:** contact plugins render their own; the theme styles input, textarea, select, checkbox/radio, label, submit, focus, error, success. Fallback newsletter: email (required, autocomplete email) + submit.
- **Tokens (style.css):** light ground — `--sp-form-accent: var(--wp--preset--color--cobalt)`, `--sp-form-on-accent: #fff`, `--sp-form-radius: 6px`, `--sp-form-focus: 0 0 0 3px rgba(37,65,212,.35)`, `--sp-form-surface: #fff`, `--sp-form-text: var(--wp--preset--color--ink)`; inputs 1px `#C9D4FF` border, 48px tall. Dark ground (footer `.na-footer`): `--sp-form-accent: #6FA8FF`, `--sp-form-on-accent: #0E1A4F`, `--sp-form-surface: rgba(255,255,255,.08)`, `--sp-form-text: #fff`, focus `0 0 0 3px rgba(111,168,255,.55)`. Error `#B3261E` on light / `#FFB4AB` on dark; success `#1E7A46` / `#8FE3B0`. Scoped selectors only.
- **i18n (5 languages):** semantic keys in `inc/i18n/en.php` first (`forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `enrol_email`, `contact_email`), extract with `L10N_SEMANTIC=1`, translate en/zh-TW/ja/fr/de including dynamic block attributes.
- **No reveal on any form; no form in the first screen.** Validate with `form-runtime-check.php` (5 locales) and `repo-gates.sh forms`.

---

## 13. Home acceptance checklist (1440×900 and 390×844, `?sp-static` unless noted)

1. First screen shows the rounded cobalt banner with text left / photo right, the badge, the timeline line with 01·02·03 markers and three foot-bar cards — all six KV items; no full-bleed photo with text on it.
2. Hero photo moves in parallax (`check-parallax.mjs`, ≥6px desktop and mobile); cross-fade ends on img-02; reduced-motion shows img-02 with no movement.
3. T1: two equal pale-head cards with chevron tabs directly after the hero.
4. H3 warm-grey band with desaturated photo walls left and right and a notched pill label; H4 lesson cards overlap its bottom edge.
5. T2: every lesson card and the topics panel end in a fused solid foot bar (cobalt or navy).
6. H4b two tile rows drift in opposite directions (`?sp-motion`), static under reduced motion.
7. T3: five circles of three+ sizes around a cobalt statement, a curved top edge and a thin arrow; at 390 the circles wrap without overlap.
8. H7 deep-navy band present (the only dark band besides footer).
9. Price table full width at 800 and 1280, price column right-aligned and fully visible; stacked at 390.
10. ≥16 distinct photographs on home, none repeated; ≥250 English words; 3 narrative paragraphs.
11. Max font size ≥4.25rem (H11 4.5rem); headings Schibsted Grotesk, body Public Sans; zh-TW/ja headings Noto Sans TC/JP in editor and front end.
12. First-screen saturated share ≤55%.
13. One menu (anchors), one repeated CTA "Preview lesson 1".
14. Footer waitlist slot shows email + submit with notice on navy.
15. `auto-gates.mjs … en … 1 1` pass.

---

## 14. Similarity table (target ≈80%; values from `reference-tokens.md`)

| Dimension | freee (tok) | Norikae Academy |
|---|---|---|
| Page ground | white 45%, pale cobalt 20%, warm grey 15% (a) | white 35%, wash `#EBF0FF` 18%, warm grey `#F7F5F5` 12%, deep navy 12% |
| Primary | `#2864F0` CTA + foot bars (a) | `#2541D4` CTA + foot bars + banner |
| Deep blue headings on pale | `#1E46AA` 24/700 (a)(b) | `#1E3AA8` 1.5rem/700 |
| Navy bars | `#143278` (a) | `#142E78` |
| Pale wash | `#EBF3FF` (a) | `#EBF0FF` |
| Text | `#323232` / `#595959` (a) | `#2A2D38` / `#555A66` |
| Accent | orange on hero CTA only (a) | white CTA on cobalt; sky `#6FA8FF` on navy only |
| Container | 1068px; header 1290 (c) | 1068px; wide 1290 |
| Section padding | 75/120, 120/140 (c) | 120/140 desktop, 72/80 mobile |
| Two-up cards | 518px, gap 32 (c) | 518px, gap 32 (T1) |
| Banner | 1068×300, r16, gradient (c)(d) | 1068×500, r16, cobalt gradient (taller for split photo) |
| Card radius / shadow | r16, foot corners `0 0 16px 16px`, `0 2px 8px rgba(0,0,0,.12)` (d) | identical |
| CTA radius | header r5 (d) | header r5; hero r6 |
| Foot bar | full width, 64px, 18/700 + `>` (d) | full width, 56–64px, 1.125rem/700 + `›` |
| Pill label | round 1px outline, notches, 24/700 (f) | identical shape, 1.25rem/600 `#1E3AA8` |
| Body type | 16/24, 400 (b) | 17/28 (1.0625rem/1.65), 400 |
| h2 | 34/51, 500, 0.04em (b) | 30–38px, 600, lh 1.3, 0 (Latin; CJK 0.04em) |
| Imagery | circle-cut documentary portraits 200–560px on pale band with curved top, desaturated photo walls (e) | 5 circles 200–420px on curved wash band; grey photo walls in H3 |
| Decoration | dotted eyebrow rule, chevron tabs, thin 96px down arrow, drifting tiles (f) | all four kept |
| Motion | slider ~5s fade + pause; hover .2s ease; fixed header (g) | one-time photo cross-fade; hover .2s ease; fixed header; + parallax 8%, reveal-up .6s/16px, tile marquee 40s |
| Layout | banner → audience pair → photo-wall band with overlapping cards → tiles panel → circle cluster (screens) | same sequence H1→H5, then preview, navy artefacts, fees, instructors, FAQ, close |
Photos, copy and logo are our own; freee's mascot, illustrations, cloud outlines and orange are not used.
