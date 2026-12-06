# Enshu Academy — Design spec (stage 1)

Row b48-5 · type business (category education-classes, track course) · archetype asymmetric-masonry · page_structure process-timeline · nav top-bar · font_direction **sans** · palette ink #14171C, energy quiet · **IMAGERY: photo** (low-key documentary).
Reference: https://digital-academy.kyoshin.co.jp/ (Kyoshin Digital Academy top page). Secondary: https://careers.resilire.jp/ (Resilire careers, only the dark film stage + chapter tabs). Screens in `brand/ref/`, measured values in `brand/reference-tokens.md`, cited below as `tok(a)…tok(g)`.
All numbers in §8 are binding for the home page, every inner page and all five languages (en, zh-TW, ja, fr, de). Photographs and copy are our own; no reference photograph, text, logo, WebGL scene or page layout is copied.
CSS prefix for theme classes: `ea-`.

---

## 1. Borrowed signature techniques (all three must be obvious at a glance; do not "soften" any of them)

### T1 — Drill-clock stage: a photo window with chapter ticks on a 1px line, a progress marker and a film-style subtitle underneath
- **Source:** careers.resilire.jp, `ref/scroll-resilire-900.png` + tok(e)(g): a dark rounded stage (#202030, radius ~24px) holding a 16:9 film window inset 56px; a subtitle caption centred under the window with a soft warm glow; a thin progress line bottom-right (short white segment on a grey line); chapter tabs (INTRO / CORP / CAR / CLOSING) swapping while the stage is sticky. Kyoshin adds the numbered rail "00–04" in 34px circles (`ref/kyoshin-first.png`, tok(f)).
- **Ours, two places on home:**
  1. **Hero tick strip (H1):** directly under the full-bleed photo, a 56px strip with one 1px line rgba(230,232,235,.22) across the container and **six ticks** (1px × 10px) labelled `T+00  T+20  T+45  T+90  T+180  T+240` (Sora 500, 0.75rem, letter-spacing .08em, #8E96A0; active label #D8A24A). An 8×8px amber square marker sits on the line at the active tick and steps through the six ticks (CSS `steps`, 4s per tick, 24s loop; see §9).
  2. **Drill-day stage (H2):** rounded stage panel #1D2229, radius **24px**, padding **56px**, inside the 1140 container; a **16:9 photo window** (img-05, radius 0, full inner width 1028px) — the facilitator reading the first inject card to a team; under it a **centred subtitle caption** Sora 400 1.125rem #E6E8EB with `text-shadow: 0 0 18px rgba(216,162,74,.35)`: "T+45. Freeze the card rail or keep it open? You have half the facts and nine minutes."; bottom-right inside the stage a **progress line** 120px × 1px rgba(230,232,235,.3) with a 40px #D8A24A segment at its 3rd sixth (chapter 3 of 6). Under the stage, the **horizontal chapter line** (the Resilire chapter tabs + Kyoshin rail, turned horizontal): 1px line across the container, six nodes (10px rings, 1px #8E96A0; T+45 node filled #D8A24A), and per node: tick label Sora 500 0.8125rem #D8A24A, clock time Sora 300 1.75rem #E6E8EB, title IBM Plex Sans 600 1rem, one sentence 0.9375rem/1.7 #8E96A0.
- **Do not weaken:** the radius-24 dark stage with the photo window inset 56px; the glowing centred subtitle; the six tick labels exactly as written (T+ notation); the amber marker on a 1px line. Never turn the chapter line into a card grid or a vertical list at ≥782px.

### T2 — Split-channel fringe: photos carry a misregistered teal and amber offset along their edges
- **Source:** digital-academy.kyoshin.co.jp first screen (`ref/kyoshin-first.png`, tok(e)): tilted photo cards on the dark ground, each with an RGB-split ghost offset 2–4px (red/blue) — a glitch accent that makes photographs look like they are being received over a wire.
- **Ours (every content photo on every page; the hero main photo is the only exception):** on the `img` of `figure.ea-fringe`: `filter: drop-shadow(-3px 2px 0 rgba(79,168,163,.55)) drop-shadow(3px 3px 0 rgba(216,162,74,.45));` radius 8px (tok(d)). Visible result: a 3px teal band on the left/bottom-left and a 3px amber band on the right/bottom-right of every photo. Hover (pointer devices only): offsets grow to 5px over 150ms `cubic-bezier(.4,0,.2,1)` (tok(g) CSS transition); reduced motion: no hover change.
- **Hero insets:** two small photos docked on the lower right of the hero photo, tilted (−4deg and +3deg), with the same fringe — the Kyoshin tilted cards (KV #3).
- **Do not weaken:** both colours visible at 100% zoom on every photo; offset ≥3px; never replaced by a plain border or shadow; never applied to text.

### T3 — Ghost statement: giant thin lines at low opacity, in three different indents, over a blurred dim scene, drifting sideways
- **Source:** digital-academy.kyoshin.co.jp (`ref/scroll-kyoshin-2700.png`, tok(f)(g)): three lines of thin Orbitron ~100px at ~25% white ("Creating a Future Where / People Grow with Grace / Through Digital Power."), line 1 flush left, line 2 with wide word gaps, line 3 indented ~360px and bleeding off the right edge, over a blurred and dimmed copy of the hero scene; lines slide horizontally on scroll.
- **Ours (home H4 and the closing band of ≥4 inner pages):** full-bleed band, min-height 560px (desktop) / 420px (mobile). Background: Cover with a photo (home: img-10, the empty drill room at dusk) with `filter: blur(14px) brightness(.45) saturate(.6)` on the image, in an `sp-parallax` layer (`--sp-par: 12%`). Foreground (outside the moving layer): three lines **Sora 200, 6.25rem/1.08 (100px, tok(f)), letter-spacing −0.01em, color rgba(230,232,235,.28)**: line 1 `margin-left: 0` "Most plans are read."; line 2 `margin-left: 8vw`, an **`sp-marquee`** strip drifting left (content duplicated once with `aria-hidden="true"`), "Few are ever run out loud, with the clock on."; line 3 `margin-left: 25vw` and allowed to bleed off the right edge (`white-space: nowrap`, band `overflow: clip`) "We run yours." The three ghost lines are `aria-hidden="true"`; the band also carries a visually hidden h2 with the same sentence, and a readable foot line (IBM Plex Sans 1rem, rgba(230,232,235,.78), container left): "One Thursday a month, twelve seats, three facilitators, one clock." The page's faint 40px grid continues over the band.
- **Do not weaken:** three lines, three different indents, ~25–30% white, thin weight 200, line 3 cut by the viewport edge; the blurred photographic background (not a flat colour); size ≥5.5rem at 1440.

### Continuation into inner pages (each technique on ≥4 inner pages)
Inner page head = the hero recipe at smaller scale (fingerprint kept): full-bleed photo band `height: clamp(240px, 40vh, 380px)` with `sp-parallax` (`--sp-par: 6%`), the T1 tick strip under it with that page's own chapters (anchors to the page's sections), then below the strip: section numeral circle + giant one-word title (Sora 300, 4.5rem) + subtitle. No text on any head photo.

| Page | T1 tick strip (head) | T2 fringe photos | T3 ghost band (closing) |
|---|---|---|---|
| The Tabletop Day | ✔ T+00 … T+240 (anchors to the six chapter sections); also a full T1 stage around img-05 | ✔ img-02, img-13, img-07, img-15 | ✔ "Read it. / Run it. / Write down what happened." on img-10 |
| Scenarios | ✔ S1 … S6 | ✔ img-06, img-07, img-03, img-08, img-09 | ✔ "Six scenarios. / One of them is your next Thursday. / Run it first." on img-10 |
| Cohorts & fees | ✔ 2027.01.21 · 2027.02.25 · 2027.03.18 · Fees · Terms | ✔ img-15 | — |
| Reserve a seat | ✔ 01 Date · 02 Seats · 03 Confirm | ✔ img-17 | — |
| Private tabletop | ✔ 01 Scope · 02 Scenario · 03 Drill day · 04 After-action | ✔ img-12, img-17 | ✔ "Your stack. / Your people. / Our clock." on img-10 |
| Facilitators | ✔ MV · KA · PR · LM · HK · DA · SL (initials, anchors) | ✔ img-11, img-12, img-13, img-14 | — |
| Stories | ✔ Northquay · Tallis · Brightwell | ✔ img-16, img-14, img-09 | ✔ "Nobody failed the drill. / Everyone found something. / Most fixed it in a month." on img-08 |
| About | ✔ 2019 · 2021 · 2023 · 2026 | ✔ img-11, img-04 | ✔ "A plan you have never run / is a plan / you have only read." on img-01 |
| Contact | ✔ Address · Hours · Write | ✔ img-02 | — |
| Newsletter | ✔ Issue · Cadence · Sign up | — (head only) | — |
T1 on 10 inner pages, T2 on 9, T3 on 5 ✔.

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** Kyoshin's first screen is a near-black violet space with a faint square grid (≈40px, 4–6% white). A curved ring of real classroom photographs, tilted between −12 and +14deg and fringed with an RGB split, floats on glowing horizontal light bars (blue/magenta, 8–14px tall). Across it runs one giant thin two-word title with a slash mark between the words ("Digital ⁄ Human"), with a one-line subline under it. A small dated news card with a 3:2 thumbnail sits bottom-right, a numbered right rail "00–04" in 34px circles runs behind a full-height 1px hairline, and a "Scroll" micro label sits at the bottom. **Story:** digital power and people together; an academy that is a working organisation in motion. **Signature motion:** the photo cards orbit along the curve and glitch with the RGB split (WebGL), the light bars stream past, and scrolling advances the orbit and fades the title. Further down, the background scene blurs between sections and the ghost statement lines slide sideways (GSAP ScrollTrigger + Lenis, tok(g)).

**(2) Our translation (incident-response tabletop course for fintech teams; same composition idea, same motion idea, same image type = real photography).** The "digital × human" story becomes **"plan / run"**: a written incident plan and the people who have never run it. The ring of photos around a digital space becomes **one low-key full-bleed photograph of a darkened ops table**: open laptops glowing cool, a printed incident checklist and stacks of inject cards, one warm desk lamp, people as dim silhouettes leaning in. The faint grid stays on the ink ground. The glowing light bars become **thin amber and teal "log lines"** crossing the lower part of the photo. Two of the tilted cards survive as **two small tilted inset photos with the RGB-style fringe** (the checklist being ticked, a face lit by a laptop), docked on the photo's lower right. The giant two-word title with a slash mark becomes **"Plan ⁄ Run."**, set **below the photo** (row hero_text = below-photo) at Sora 300, 8rem, with the same 1px slash mark. The numbered right rail becomes the **drill-clock tick strip T+00 … T+240** under the photo. The dated news card becomes the **booking bar**: next cohort date, seats left, place, price, a 3:2 thumbnail and "Reserve a seat". Motion: the photo drifts in parallax behind the fixed log lines and insets (scroll-driven, our equivalent of the orbit), the amber marker steps along the drill clock (our equivalent of the rail/scene advance), and the fringes widen on hover (the glitch).

**(3) KV checklist (all visible in the first screen at 1440×900; #1, #2, #4, #5, #6 also at 390×844)**

| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Faint square grid (≈40px, 4–6% white) on the near-black ground | Same grid: 1px lines rgba(230,232,235,.045), 40px pitch, on the #14171C ground of the whole page, visible around the headline and the booking bar | page ground; under and beside the H1 text and the bar | none (static) | — |
| 2 | Real photographs on a dark stage (the orbit of classroom photos) | One full-bleed low-key photo of a darkened ops table: laptops glowing, printed incident checklist, inject cards, desk lamp, silhouettes | y 64→550 at 1440×900, edge to edge | `sp-parallax`, `--sp-par: 8%` (mobile 6%) | img-01 |
| 3 | Floating blue/magenta light bars, 8–14px tall, 150–450px long | Five "log lines" 2px tall, 120–360px long, at −2deg: 2 amber rgba(216,162,74,.7), 2 teal rgba(79,168,163,.6), 1 white rgba(230,232,235,.25); across the lower 35% of the photo | over the photo, lower band; outside the parallax layer so the photo slides beneath them | static lines over a moving photo (relative drift) | — |
| 4 | Tilted photo cards with an RGB-split fringe | Two inset photos with the T2 fringe: inset A 200×150 at −4deg (printed checklist being ticked), inset B 150×200 at +3deg (face in profile lit by a laptop) | lower right of the photo, inset A `right: 232px; bottom: 40px`, inset B `right: 72px; bottom: 64px` (desktop) | fringe widens 3→5px on hover, 150ms | img-02, img-03 |
| 5 | Giant thin two-word title with a slash mark + one subline | "Plan ⁄ Run." Sora 300 8rem/0.9, slash = 1px #E6E8EB line 0.62em tall rotated 28deg; subline (lede) on the right | below the photo and tick strip, title left (7/12), lede right (5/12) | none (no reveal in hero) | — |
| 6 | Numbered right rail 00–04 in circles | Drill-clock tick strip T+00 … T+240 on a 1px line with an amber square marker | directly under the photo, 56px strip | marker steps tick to tick, 4s each (paused on hover/focus; static under reduced motion) | — |
| 7 | Dated news card with a 3:2 thumbnail, bottom-right | Booking bar (hero footer): 3:2 thumbnail of the set drill room + next cohort "Thursday 21 January 2027 · 09:00–16:30" + "4 of 12 seats left" + "The Drill Room, Harbourgate" + "€890 per seat" + amber "Reserve a seat" | bottom of the first screen, full width, y 812→900 | none | img-04 |

Not "adapted so loosely the scene is gone": img-01 MUST be the darkened ops table with laptops and a printed checklist, and the two insets MUST be the checklist close-up and the laptop-lit profile. A generic office photo is a fail.

---

## 3. First-screen composition

**hero_composition: full-bleed · hero_text: below-photo · hero_footer: booking-bar · hero_fingerprint: full-bleed/below-photo/booking-bar**

- **full-bleed:** block `ea-hero` (Group, full width, no side padding). First child `ea-hero__stage` (position relative, full viewport width, `height: clamp(300px, 54vh, 500px)` → 486px at 900 tall). Inside it: (a) `ea-hero__photo sp-parallax` (absolute, inset 0, `overflow: clip`, `--sp-par: 8%`) containing `figure > img` img-01, `object-fit: cover; object-position: 50% 55%`, plus a `figure::after` overlay `linear-gradient(180deg, rgba(20,23,28,.10) 0%, rgba(20,23,28,0) 40%, rgba(20,23,28,.85) 100%)` so the photo's bottom melts into the ink ground (overlay on the figure, never on the img). The photo runs **edge to edge, 0 radius, 0 gap, no text on it**. (b) `ea-hero__lines` (absolute, inset 0, `aria-hidden`, pointer-events none): five 2px divs per KV #3, rotated −2deg. (c) `ea-hero__insets` (absolute) with the two `figure.ea-fringe` insets per KV #4 (img-02 4:3, img-03 3:4, radius 8px). (b) and (c) are siblings of the parallax container, not inside it.
- **Tick strip:** `ea-ticks` (56px, container 1140px, `margin: 0 auto`, side padding clamp(16px, 6vw, 96px)), layout per T1. The ticks are an `<ol>` of six items (text, editable), evenly spaced; the marker is a CSS pseudo-element on the list, not text.
- **below-photo (headline area):** `ea-hero__text` container 1140px, padding 28px 0 20px, two columns 7/5, `align-items: end`. Left: h1 "Plan ⁄ Run." Sora 300, **8rem/0.9**, letter-spacing −0.02em, #FFFFFF (tok(b): Orbitron ~150px 400–500; Sora 300 at 128px matches the optical weight). The slash is a `<span class="ea-slash" aria-hidden="true">` (inline-block, 0.5em wide, 1px #E6E8EB line 0.62em tall rotated 28deg, margin 0 .12em), followed by a screen-reader-only word "then" so the h1 reads "Plan then Run." Right: lede IBM Plex Sans 400 1.25rem/1.7 #E6E8EB, max-width 30rem: "A one-day incident-response tabletop for fintech teams who have a plan and have never run it out loud." Under it, 0.9375rem #8E96A0: "Open cohorts on Thursdays in Harbourgate. Private tabletops at your office." Localisation: zh-TW/ja/fr/de keep the "word ⁄ word." shape with local words for plan and drill (for example "Plan ⁄ Exercice." and "Plan ⁄ Ernstfall."); in fr/de the h1 may wrap to two lines at <1280px; never shrink below 5rem at 1440.
- **booking-bar:** `ea-book` — full-bleed band #1D2229, top 1px rgba(230,232,235,.14), height 88px; inner container 1140px, a single row of cells separated by 1px vertical lines rgba(230,232,235,.14): [thumb 120×80 img-04, radius 8, T2 fringe] [label "Next open cohort" / value "Thursday 21 January 2027 · 09:00–16:30"] [label "Seats" / value "4 of 12 left"] [label "Where" / value "The Drill Room, Harbourgate"] [label "Per seat" / value "€890", `white-space: nowrap`] [button "Reserve a seat" + "↗"]. Labels Sora 500 0.6875rem, letter-spacing .12em, uppercase, #8E96A0; values Sora 400 1rem #E6E8EB. Button: background #D8A24A, text #14171C, Sora 500 0.9375rem, height 48px, padding 0 24px, **radius 0** (tok(d) square buttons), hover background #E3B366 (150ms `cubic-bezier(.4,0,.2,1)`). Links: button → /reserve/; the date value → /cohorts/. This is a bar of facts and a link, **not a form**.
- **Header (nav top-bar, one menu only, Kyoshin header):** 64px, `position: sticky; top: 0`, background rgba(20,23,28,.82) + `backdrop-filter: blur(10px)`, bottom 1px rgba(230,232,235,.2) (tok(c)(d)). Left: wordmark "Enshu" Sora 300 + "Academy" Sora 500, 1.125rem, #E6E8EB (two weights, like the reference wordmark). Centre: the single navigation block — The day · Scenarios · Cohorts & fees · Private tabletop · Facilitators · About · Contact (Sora 400 0.875rem, letter-spacing .02em, rgba(230,232,235,.85), gap 32px; current item gets a 1px #E6E8EB underline flush with the header's bottom edge, as on the reference). Right: a 260px cell separated by a 1px vertical hairline running the full header height, containing the language switcher (0.75rem) and the link "↗ Reserve a seat" (Sora 400 0.9375rem). At <1200px the nav collapses into the menu toggle (one menu, overlay).
- **Vertical budget at 1440×900:** header 64 + photo 486 + ticks 56 + headline area 206 (28 + 115 h1 + 20, lede beside it) + booking bar 88 = **900** ✔. At 1280×800: photo 432, h1 `clamp(4.5rem, 9vw, 8rem)` = 115px → everything above 800 ✔.
- **Mobile 390×844:** header 56px (wordmark + "Reserve" text link + menu toggle). Photo 390×260 full-bleed, parallax kept (6%), three log lines, **inset A only** (112×84, `right: 16px; bottom: 16px`, −4deg; inset B hidden). Tick strip 48px, six labels at 0.6875rem in one row (no wrap; they fit in 358px). h1 below on the ink ground, **3.5rem**/0.95, left-aligned; lede 1.0625rem under it. Booking bar in flow under the lede: 2×2 grid of cells (date, seats, where, price) with 1px rules + full-width button 52px; thumbnail hidden. **No vertical text, no absolutely positioned labels over text, nothing overlapping the h1** (insets and log lines live only inside the photo box).
- **First-screen saturated share:** row note = min(30%, reference). Reference measured **5.9%** (tok(a)) → design cap **≤6%** for our first screen; the script hard limit of 15% (`scripts/check-first-screen.py`) must also pass. Amber appears only in the button, the marker, the active tick and two log lines; teal only in two log lines and the fringes. img-01 must be graded muted (lamp glow small, see §10). If the script reports >6%, regenerate img-01 with a smaller lamp, or reduce log line opacity. Do not add any amber area.

---

## 4. Home blocks (order fixed)

Every section head follows the Kyoshin "01 DX Vision" head (`ref/scroll-kyoshin-900.png`): numeral in a 34px circle (1px rgba(230,232,235,.4), Sora 400 0.8125rem) at the top-left of a giant one-word label (Sora 300 **5rem**/1, #FFFFFF; tok(b) section words ~96px), then a subtitle sentence (IBM Plex Sans 600 1.5rem/1.5, #E6E8EB). Section padding 120px top / 160px bottom (tok(c)), side padding clamp(16px, 6vw, 96px), container 1140px. Ground everywhere #14171C with the 40px grid; panels #1D2229 / #262C34.

| # | Block (pattern slug) | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 0 | header | one top bar, one menu | §3 | — | — |
| H1 | hero | the scene + next cohort | §3: full-bleed photo with log lines + 2 tilted fringe insets → tick strip → "Plan ⁄ Run." + lede → booking bar | img-01, img-02, img-03, img-04 | h1 + 2 lede lines (≈30 words) + bar |
| H2 | drill-day (id `drill-day`) | how a drill day runs (process timeline) | head "01 · Drill day" + "One day, six chapters, one clock." → **T1 stage** (radius 24, img-05 16:9 window, glowing subtitle, progress line) → **horizontal chapter line** with six nodes (§8 chapters; `sp-stagger`, each node `sp-reveal sp-reveal--up`) → three narrative paragraphs in two columns (col 1 = paragraph 1 at 1.125rem/1.8; col 2 = paragraphs 2 and 3 at 1rem/1.8) → text link "The full day, hour by hour →" /tabletop-day/ | img-05 | 3 paragraphs (≈65 + 55 + 55 words) + 6 × 14 words |
| H3 | scenarios (archetype **asymmetric-masonry**) | the six scenarios we run | head "02 · Scenarios" + "Six ways a Thursday goes wrong." with a 2-sentence intro to the right (5/12). Then a **12-column grid, gap 24px, three columns with staggered tops**: col A span 5 (top 0): S1 photo tile **4:5** (img-06) → S3 text tile; col B span 4 (`margin-top: 120px`): S2 photo tile **1:1** (img-07) → S4 text tile; col C span 3 (`margin-top: 48px`): S5 photo tile **3:4** (img-08) → S6 photo tile **4:3** (img-09). Photo tile: `figure.ea-fringe` (r8) → code "S1" Sora 500 0.8125rem #D8A24A → title Sora 400 1.375rem/1.3 #FFFFFF → first inject, 0.9375rem/1.7 #8E96A0. Text tile: panel #1D2229, r8, 1px rgba(230,232,235,.14), padding 32px, min-height 240px: code, title, 2 sentences, "Roles tested:" line 0.8125rem #8E96A0. `sp-stagger` on each column, `sp-reveal sp-reveal--up` on each tile. Link "All six scenarios →" /scenarios/ under col A | img-06, img-07, img-08, img-09 | 6 × (title + 15–30 words) |
| H4 | ghost | the statement | **T3 ghost band** (§1) on img-10 blurred, `sp-parallax` `--sp-par: 12%`, middle line `sp-marquee` | img-10 | 3 ghost lines + 1 foot line |
| H5 | facilitators | the people in the room | head "03 · Facilitators" + "Three of them in every room." + 1 sentence. Then the **Kyoshin square row**: four **288×288 squares, radius 8, gap 29px** (tok(c)(e)), starting at the container's left edge and running past the right viewport edge; the 5th tile is a #1D2229 panel square "All seven facilitators ↗" cut off by the viewport (section `overflow-x: clip`; no horizontal scroll on desktop). Under each photo: name Sora 400 1rem #FFFFFF, role 0.8125rem #8E96A0. Row container `sp-reveal sp-reveal--up` (not the children). Mobile: horizontal scroll-snap row of 240×240 tiles, no reveal on children | img-11, img-12, img-13, img-14 | 4 names/roles + 1 sentence |
| H6 | cohorts | open dates and seats | head "04 · Cohorts" + "Open cohorts, on Thursdays." Two columns 5/7: left `figure.ea-fringe` img-15 **4:5**, r8; right three **dated glass cards** stacked, gap 16px (the Kyoshin news card): panel #1D2229, r8, padding 24px 28px; date Sora 400 0.875rem #8E96A0 in reference format "2027.01.21"; title Sora 400 1.375rem "Tabletop Day — Cohort 47"; meta 0.9375rem #E6E8EB "09:00–16:30 · The Drill Room · 4 of 12 seats left · €890 per seat" (price nowrap); right-aligned link "Reserve ↗". Under the cards: 2 lines on the team pack and two-day cohort with prices + link "All fees and terms →" /cohorts/. `sp-stagger` + `sp-reveal--up` on the cards. No table | img-15 | ≈75 words |
| H7 | private | the single way to commission a private tabletop | head "05 · Private" + "One way to commission a private tabletop." Two columns 6/6. Left: paragraph (≈70 words); **three steps in one horizontal row** (01 Scope call · 02 Scenario on your stack · 03 Drill day at your office): numeral Sora 300 2.25rem #D8A24A, 1px rgba(230,232,235,.22) top rule, label 600 1rem, 1–2 sentences 0.9375rem #8E96A0; price line "Half day from €6,400 · full day €9,800 · up to 16 people" (nowrap per price); **one** amber button "Commission a private tabletop" → /private-tabletop/. Right: `figure.ea-fringe` img-16 **3:2**, r8, with a glass card (#262C34 at 92%, r8, padding 24px, max-width 340px) overlapping its bottom-left corner by −32px/−32px (desktop only): the Tallis Lending quote + "Head of Operations, Tallis Lending" | img-16 | ≈130 words |
| H8 | journal | news | head "06 · Journal" + "Notes from the drill room." Four dated rows from posts (query loop, 4, no thumbnails): date "2026.12.01" Sora 0.875rem #8E96A0 (width 140px), category chip (1px rgba(230,232,235,.3), r0, 0.6875rem uppercase), title Sora 400 1.125rem #E6E8EB, "↗" at the right; rows separated by 1px rgba(230,232,235,.14), padding 22px 0. Link "All notes →" | — | from posts |
| H9 | letter-contact | newsletter + how to reach us | panel band #1D2229 (full-bleed), container 1140, two columns 6/6 split by a 1px vertical rule. Left: "The after-action letter" Sora 300 2.5rem; 1 sentence (§8 cadence); **newsletter form slot** (§12). Right: "Talk to us" Sora 300 2.5rem; address, office hours, phone, email link. **No reveal on this block** | — | ≈60 words |
| F | footer | address, links | #14171C with the grid, top 1px rule; 4 columns 0.875rem #8E96A0: wordmark + address; hours; links (Stories, Journal, Newsletter, Reserve a seat, About); contact. Bottom line 0.75rem | — | — |

**Photo positions on home: 16** (img-01 … img-16, ≥8 ✔), all different, none repeated on the page.
**Home words (en):** H1 ≈30 + H2 ≈260 + H3 ≈150 + H4 ≈30 + H5 ≈35 + H6 ≈75 + H7 ≈130 + H9 ≈60 ≈ **770** (≥250 ✔; H2 holds 3 narrative paragraphs ✔).

### H2 narrative paragraphs (draft; rewrite freely, keep the facts)
1. "Doors open at 08:30 and the clock starts at 09:30. Until then you get a coffee, a seat at one of two tables of six, and a role card: incident lead, engineering, fraud operations, communications, compliance, or the executive who has to say yes. Nobody gets a slide deck. You bring your plan on paper, and we read nothing out of it to you."
2. "At T+00 the first inject lands: a short card read aloud by the lead facilitator, then a second one twenty minutes later. Each card changes what you know. You decide, write the decision in the log, and the clock moves on whether you are ready or not."
3. "By T+240 the incident is over and the hot wash begins: what the plan said, what the room actually did, and who owns each fix. At 16:30 you leave with the after-action notes, written by our observer during the day, and a date for the 30-day follow-up call."

### Comparison with recent homes (structure must not repeat)
| Theme | Home order |
|---|---|
| Shokan Studio | hero → band → proof → findings → method → numbers → thirty → pricing → faq → request |
| Kikaku Office | hero → story → keeps → ninety → day → fees → journal → close |
| Honshitsu Academy | hero → strip → problem → modules → curriculum → sample → outcomes → instructors → fees → faq → close |
| Koeage Academy | hero → rail → change → method → talks → coaches → cohort → hours → room → journal → close |
| **Enshu Academy** | **full-bleed photo + tick strip + headline below + booking bar → radius-24 film stage + horizontal drill clock → asymmetric masonry of scenarios → blurred ghost statement band → square row bleeding off the edge → dated glass cohort cards → single commission path → dated journal rows → letter/contact panel** |

Why not alike: none of the four starts with a booking bar under the headline, or follows the hero with a rounded film stage; none has an asymmetric three-column masonry with staggered column tops, a blurred-photo ghost statement, or a square row cut off by the viewport. There is no FAQ, no fee table on home, no numbers strip and no "strip/rail" band under the hero (our tick strip is part of the hero, not a separate band). The only shared idea is a journal near the end, and ours is dated rows without thumbnails.

---

## 5. Inner pages (11 pages + Journal list + 1 post; main menu = 7, footer = the rest)

| Page | Slug | Key content | Techniques | Images (no repeat within the page) | Form |
|---|---|---|---|---|---|
| The Tabletop Day | tabletop-day | the whole day 08:30 → 16:30 as the six chapters (§8), each its own section with the T+ label, clock time, what happens, who is under pressure, what gets written in the log; who should come (6 roles); what to bring (your plan on paper, one laptop per team, nothing else); what you take home | T1 head + stage, T2, T3 | head img-05; img-02 (T+20), img-13 (T+90), img-07 (T+180), img-15 (T+240); ghost img-10 | — |
| Scenarios | scenarios | the six scenarios (§8): sector, first inject, second inject, roles tested, which regulator clock applies, best for which team; asymmetric masonry as on home, larger | T1, T2, T3 | head img-01; img-06, img-07, img-03, img-08, img-09; ghost img-10 | — |
| Cohorts & fees | cohorts | three dated cohort cards; **price table** (8 rows, §8); what is included (lunch, printed scenario pack, after-action notes, follow-up call); cancellation and transfer terms | T1, T2 | head img-04; img-15 | — |
| Reserve a seat | reserve | booking page: pick a cohort, number of seats, what we need (names, roles, invoice address); seats held 5 working days; how payment works (invoice, 14 days) | T1, T2 | head img-02; img-17 | **contact slot (booking)** + mailto fallback "Write to reserve seats" |
| Private tabletop | private-tabletop | the single commission path, 4 steps (scope call 45 min → scenario on your stack, 3 weeks → drill day at your office → after-action report + 30-day call); what we need from you; half/full day, executive drill, custom inject pack prices; confidentiality (we sign your NDA; notes stay yours) | T1, T2, T3 | head img-16; img-12, img-17; ghost img-10 | **contact slot (enquiry)** + mailto fallback "Write to commission a tabletop" |
| Facilitators | facilitators | 7 people (§8) as rows: photo (4 of them) or initials monogram (3), name, role, background in one paragraph, which chapters they run | T1, T2 | head img-05; img-11, img-12, img-13, img-14 | — |
| Stories | stories | 3 team stories (§8): firm, team, scenario, what broke, what they fixed, quote | T1, T2, T3 | head img-15; img-16, img-14, img-09; ghost img-08 | — |
| About | about | founded 2019 by Maren Voss; why tabletops and not slides; four rules (no blame in the room, the clock never stops, everything goes in the log, notes belong to the team); history ticks 2019/2021/2023/2026; numbers | T1, T2, T3 | head img-10; img-11, img-04; ghost img-01 | — |
| Contact | contact | address, office hours, drill day hours, phone, three emails, directions (tram 4, 3 minutes on foot), accessibility (step-free, lift) | T1, T2 | head img-04; img-02 | **contact slot** + mailto fallback "Write to us" |
| Newsletter | newsletter | "The after-action letter": what each issue holds (one 20-minute inject to run with your team, next cohort dates, one note from the hot wash), cadence, sample issue outline, privacy line | T1 | head img-17 | **newsletter slot** |
| Journal | journal | posts list (role `posts`, empty content), dated rows as H8 | — | — | — |
| Post | cohort-dates-january-to-march-2027 | "Cohort dates for January to March 2027", category Cohorts, tags cohorts, tabletop; featured img-17 | T2 | img-17 | — |

theme-meta `pages`: home, about, news (→ Journal), article (→ the post), category (Cohorts), tag (tabletop), newsletter (→ Newsletter page, standalone), contact (→ Contact page). Reachable pages ≥9 ✔ (11 + Journal + post). Templates: `tag.html` copied from archive.

---

## 6. Colour (reference relationships kept; hues moved to the row's ink)

| Role | Hex | Share (page / first screen) | Source token |
|---|---|---|---|
| Ground | **#14171C** | ~60% / ~58% | tok(a) ground #100020 / #000010 ~72% → row hex #14171C (same lightness band, violet removed) |
| Grid lines | rgba(230,232,235,.045), 40px pitch | — | tok(f) faint grid 4–6% white, ~40px |
| Panel 1 (stage, bar, text tiles, cards, H9) | #1D2229 | ~12% / ~8% | tok(a) glass panels #707070-ish on dark, tok(e) Resilire stage #202030 (≈ +1% lightness) |
| Panel 2 (overlapping quote card, hover) | #262C34 | ~2% | same family |
| Hairlines | rgba(230,232,235,.14) (rules), .2 (header), .22 (tick line) | lines | tok(d) header hairline rgba(255,255,255,.2) |
| Display text | #FFFFFF | text | tok(a) display #FFFFFF |
| Text | #E6E8EB | text | tok(a) white; softened 4% |
| Body paragraphs | rgba(230,232,235,.78) | text | tok(b) body white 75% |
| Muted (labels, dates, roles) | #8E96A0 | text | ours (≈ white 55% on ink) |
| **Signal accent** (button, marker, active tick, codes, step numerals, 2 log lines, fringe right) | **#D8A24A** amber | ~2% / ≤2% | replaces tok(a) blue #3040FF. *Reason:* the row's palette is quiet ink; electric blue/magenta neon reads as gaming/edtech, while amber is the colour of an alert lamp in an ops room. Same positions and share as the reference's accents |
| **Fringe secondary** (fringe left, 2 log lines) | **#4FA8A3** teal | <1% / ≤1% | replaces tok(a) magenta #A030C0 / the red-blue RGB split. Same role: the second channel of the glitch |
| Error / success (forms only) | see §12 | — | ours |

Contrast: #E6E8EB on #14171C 14.9:1 ✔; #8E96A0 on #14171C 6.0:1 ✔ (on #1D2229 5.4:1 ✔); #D8A24A on #14171C 8.0:1 ✔; #14171C on #D8A24A 8.0:1 ✔.
**First-screen saturated share: cap ≤6%** (min(30%, reference 5.9%); script limit 15% must also pass). Never fill a section with amber or teal; no light sections anywhere (the whole site is on ink, as the reference is).

---

## 7. Type (font_direction: sans)

- **Latin display/headings:** Sora (variable woff2, weights 200–600 used). **Latin body:** IBM Plex Sans (400, 500, 600 woff2). Both self-hosted in `assets/fonts/`, declared in theme.json `settings.typography.fontFamilies` with `fontFace` (so the editor iframe and the front end load the same files; never only `wp_enqueue`/`@font-face` in style.css); listed in theme-meta `fonts[].files` with license (OFL) + `licenseFile`; family names in readme.txt.
- **CJK (sans = gothic, never Mincho):** headings Noto Sans TC (zh-TW subset woff2) / Noto Sans JP (ja subset woff2), bundled and declared in theme.json fontFace; use the Hokuto/Hada subset workaround (the zh subset script is broken). Body stacks use system CJK sans and must **not** include the bundled Noto families (repo rule). style.css will have `:lang(` rules → copy `shared/inc/editor-lang.php` unchanged to `inc/editor-lang.php` and `require_once` it in functions.php (check-editor-fonts.mjs must pass in en and zh-TW).
- **Stacks:**
  - display en/fr/de: `"Sora", "Segoe UI", system-ui, sans-serif`
  - body en/fr/de: `"IBM Plex Sans", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif`
  - `:root:lang(zh*)` display: `"Sora", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`; body: `"IBM Plex Sans", "PingFang TC", "Microsoft JhengHei", sans-serif`
  - `:root:lang(ja)` display: `"Sora", "Noto Sans JP", "Hiragino Sans", "Yu Gothic", sans-serif`; body: `"IBM Plex Sans", "Hiragino Sans", "Yu Gothic", "Meiryo", sans-serif`
- **Scale** (16px root; source token in brackets):
  | Use | Size / weight / line-height |
  |---|---|
  | Hero h1 (theme.json `display`, the largest size) | **8rem** / Sora 300 / 0.9, −0.02em (≥4.25rem ✔) [tok(b) ~150px, 400–500]; 1280: `clamp(4.5rem, 9vw, 8rem)`; 390: 3.5rem |
  | Section word (giant label) | 5rem / Sora 300 / 1, −0.01em [tok(b) section words ~96px]; 390: 2.75rem |
  | Inner page title (below head photo) | 4.5rem / Sora 300 / 1; 390: 2.5rem |
  | Ghost lines | 6.25rem / Sora 200 / 1.08, rgba(230,232,235,.28) [tok(f) ~100px at ~25%]; 390: 2.5rem |
  | Section subtitle | 1.5rem / IBM Plex Sans 600 / 1.5 |
  | Card / tile title | 1.375rem / Sora 400 / 1.3 |
  | Lede | 1.25rem / IBM Plex Sans 400 / 1.7 |
  | Body | 1rem / IBM Plex Sans 400 / 1.8 [tok(b) body 14.4px, leading-loose ~2; raised to 16px for reading on dark] |
  | Small text / tile text | 0.9375rem / 400 / 1.7 |
  | Labels, tick labels, dates | 0.6875–0.8125rem / Sora 500 / 1.2, letter-spacing .08–.12em, uppercase for bar labels only [tok(b) nav/labels 12–16px uppercase wide tracking] |
  | Nav | 0.875rem / Sora 400, letter-spacing .02em [tok(b)] |
  | Section numeral | 0.8125rem / Sora 400 in a 34px circle [tok(f)] |
- zh-TW / ja: heading sizes ×0.75, body line-height 1.85, no uppercase, no letter-spacing on CJK; fr/de `hyphens: auto`. No italic anywhere.

---

## 8. Fixed facts (brand.md must match; identical in every language)

- **Name / place:** Enshu Academy — an incident-response tabletop course for fintech teams. **The Drill Room, 3rd floor, 41 Ledger Lane, Harbourgate** (fictional). Founded **2019** by **Maren Voss**. **46** open cohorts run since 2019 (the next is Cohort 47).
- **Format:** open cohorts on **Thursdays**, **12 seats** (two tables of six), **3 facilitators** in every room (lead, inject runner, observer). Drill clock 240 minutes, **6 chapters**.
- **Hours:** office Mon–Fri 09:00–17:30; drill day doors 08:30, **09:00–16:30**; closed weekends and public holidays.
- **Drill day (daily routine; used by the hero ticks, H2, The Tabletop Day page):** 08:30 doors and role cards · 09:00 briefing · then the six chapters:
  | Tick | Clock | Chapter | One line |
  |---|---|---|---|
  | T+00 | 09:30 | The alert | A fraud-monitoring spike on card payments lands in the on-call channel. |
  | T+20 | 10:15 | Roles | Name an incident lead, open the bridge, start the log. |
  | T+45 | 11:15 | Contain | Freeze a payment rail or keep it open: decide with half the facts. |
  | T+90 | 13:30 | Notify | The regulator clock and the customer message, drafted on paper. |
  | T+180 | 14:45 | Recover | Restore, reconcile the ledger, decide when it is over. |
  | T+240 | 15:45 | Hot wash | What the plan said, what the room did, who owns each fix. |
  12:30 lunch · 16:30 after-action notes handed over.
- **Price list (8 rows; EUR, VAT excluded):**
  | Item | Detail | Price |
  |---|---|---|
  | Open cohort seat | Tabletop Day, one person | €890 |
  | Team pack | four seats in one cohort | €3,200 |
  | Two-day cohort | Tabletop Day + Playbook Rewrite day, per person | €1,540 |
  | Private tabletop, half day | at your office, up to 12 people | €6,400 |
  | Private tabletop, full day | at your office, up to 16 people | €9,800 |
  | Executive drill | 90 minutes, up to 8 people | €4,200 |
  | Custom inject pack | a scenario written on your stack | €3,600 |
  | After-action report | written report + 30-day follow-up call | €1,200 |
  Included in every seat: lunch, printed scenario pack, after-action notes, the 30-day follow-up call. Seats held **5 working days**; invoice, payable in **14 days**. Free transfer to another cohort until **10 working days** before; 50% refund between 10 and 5 working days; none after.
- **Cohorts:** Cohort 47 — Thursday **21 January 2027**, **4 of 12** seats left · Cohort 48 — Thursday **25 February 2027**, 9 of 12 left · Cohort 49 — Thursday **18 March 2027**, 12 of 12 left.
- **Private tabletop (the single commission path, 4 steps):** 01 Scope call, 45 minutes · 02 Scenario written on your stack, 3 weeks · 03 Drill day at your office · 04 After-action report + 30-day call. We sign your NDA; the notes stay yours.
- **Scenarios (6):** S1 Card-fraud spike (card issuing) · S2 End-of-day ledger mismatch (payments, reconciliation) · S3 KYC vendor outage (onboarding, third party) · S4 Leaked API key in a public repository (engineering, security) · S5 Ransomware in the back office (operations) · S6 Payday payment-rail outage (payments, customers).
- **People (7):** Maren Voss — founder and lead facilitator · Kofi Asante — scenario designer (fraud and payments) · Priya Raman — facilitator, regulatory notification (plays the regulator) · Lucas Moreau — facilitator, cloud and infrastructure · Hana Kowalczyk — communications lead (customer and press statements) · Diego Alvarez — observer, writes the after-action notes · Sofia Lindqvist — cohort coordinator (bookings and office). Home H5 shows Maren (img-11), Kofi (img-12), Priya (img-13), Hana (img-14).
- **Stories (3, fictional firms):** (1) **Northquay Pay** — card issuer, 140 staff; team of 6 in Cohort 41 (March 2026), scenario S1; found that nobody held the authority to freeze card authorisations after 18:00; fixed in 9 days. Quote: "We had the plan. We had never said any of it out loud." (2) **Tallis Lending** — SME lending platform; private half-day tabletop, September 2026, scenario S3; rewrote the vendor-outage page of their plan. Home H7 quote: "Three weeks later the vendor really did go down, and the room already knew who calls whom." — Head of Operations, Tallis Lending. (3) **Brightwell Mutual** — credit union digital team; executive drill, June 2026, scenario S6; the board agreed a customer-message owner in the room.
- **Journal posts (dated rows):** 2026.12.01 Cohorts "Cohort dates for January to March 2027" (the full post) · 2026.11.20 Scenarios "What a good inject card looks like" · 2026.11.06 Notes "Why we run the regulator clock on paper" · 2026.10.22 Notes "After-action notes: the four lines that matter".
- **Newsletter:** "The after-action letter", the **second Tuesday of each month, 08:00**: one inject you can run in 20 minutes, next cohort dates, one note from a hot wash.
- **Contact:** hello@enshu-academy.example (general) · seats@enshu-academy.example (reservations; also the newsletter fallback recipient) · private@enshu-academy.example (private tabletops) · +00 20 7946 0417. Tram 4 to Ledger Lane, 3 minutes on foot; step-free, lift to the 3rd floor.

---

## 9. Scroll effects & parallax

Three effect families on home (limit 3): **parallax**, **reveal-up with stagger**, **marquee**. Set on `.sp-reveal` in style.css (variables only; sp-scroll files copied unchanged): `--sp-dur: .6s`, `--sp-dist: 24px`, `--sp-ease: cubic-bezier(0,0,.2,1)` (tok(g) Kyoshin ease-out curve).

| Effect | sp-* class | Block | Source (reference) | Trigger / time / easing |
|---|---|---|---|---|
| **Parallax — hero (required)** | `sp-parallax` on `ea-hero__photo` (moving layer = `figure>img` img-01). Log lines, insets, ticks, headline and bar are **outside** the layer | H1 | Kyoshin hero: the photo orbit advances with scroll (WebGL, scrubbed) | CSS scroll-driven (`animation-timeline: view()`), JS IntersectionObserver fallback; `--sp-par: 8%` desktop, `6%` at <782px; linear |
| **Parallax — ghost band** | `sp-parallax` on the H4 Cover (background img-10, blurred); ghost text not in the layer | H4 + the ghost bands of 5 inner pages | Kyoshin: the blurred background scene moves/blurs between sections (tok(g)) | `--sp-par: 12%` desktop, `8%` mobile |
| Parallax — inner heads | `sp-parallax` on each inner page head photo | inner heads | same as hero | `--sp-par: 6%` (all widths) |
| Marquee | `sp-marquee` on the middle ghost line (inner group duplicated once, `aria-hidden="true"`) | H4 + inner ghost bands | Kyoshin ghost statement lines sliding sideways (GSAP scrub) | sp default 30s linear infinite; theme CSS may set `animation-duration: 60s` on `.ea-ghost .sp-marquee > *` for a slower drift (no edit to sp-scroll files) |
| Reveal up + stagger | `sp-stagger` on the parent, `sp-reveal sp-reveal--up` on children | H2 six chapter nodes; H3 masonry columns' tiles; H5 row container; H6 cohort cards; H7 three steps; section heads H2–H8 | Kyoshin/Resilire fade-up on entry (~24px, ~0.6s) | IntersectionObserver, 0.6s, `cubic-bezier(0,0,.2,1)`, 24px, stagger 0.12s |
| Drill-clock marker (not an sp class) | theme CSS keyframes `ea-tick` on `.ea-ticks` marker + active label | H1 tick strip, inner head strips | Resilire chapter tabs advancing; Kyoshin rail active state (150ms `cubic-bezier(.4,0,.2,1)`) | `steps(6)` 24s loop (4s per tick), label colour transition 150ms; paused on `:hover`/`:focus-within`; `prefers-reduced-motion`, `html.sp-no-motion` and the editor show T+00 statically |

- No reveal in the hero, on the booking bar, on any form (H9, Reserve, Private tabletop, Contact, Newsletter), on the price table, or on legal text. No reveal on children of the H5 mobile scroller (only on the row container). No custom scroll listeners, no GSAP/Lenis/AOS.
- Parallax kept on mobile (6% hero, 8% band). Verify with `check-parallax.mjs` (displacement ≥6px desktop and mobile, 0 under reduced motion; ≥3 reveals hidden before entering, none left transparent at the bottom). Screenshots and gates use `?sp-static`.

---

## 10. Images (17; one STYLE for all)

**Imagery: photo** (stage-a IMAGERY = photo → real documentary photography STYLE). The reference uses daylight people photos; the row's photo_direction is low-key, so we keep photography and darken it.

STYLE: `Low-key documentary photograph, dark room lit by the cool glow of laptop and monitor screens and one small warm desk lamp, deep shadows, ink-black and graphite tones with muted teal highlights and only a little amber, low colour saturation, natural fine film grain, 35mm lens, honest unposed moment in a modern international fintech operations room or training room, diverse adult professionals in plain office clothes, printed paper checklists and blank index cards, calm and focused mood, faces mostly in profile or turned away, no text, no letters, no numbers, no legible screens, no logos, no brand marks, no signage, no Japanese elements.`

| id | Subject / composition | Ratio / px | Used on (★ = home) |
|---|---|---|---|
| img-01 | **KV.** A long dark ops table seen at a low three-quarter angle: six open laptops glowing cool, a printed incident checklist and stacks of index cards in the middle, one small warm desk lamp, four people as dim silhouettes leaning in at the far end; top 40% dark wall, subject across the middle band, lower part table surface | 16:9, 2000×1125 | ★ H1 hero photo; Scenarios head; About ghost band |
| img-02 | Close-up: a pen ticking a box on a printed checklist (lines and boxes only, nothing legible), lamp light from the right, dark desk | 4:3, 1200×900 | ★ H1 inset A; The Tabletop Day (T+20); Reserve head; Contact |
| img-03 | A woman in profile lit only by a laptop screen, hands on the keyboard, dark background | 3:4, 900×1200 | ★ H1 inset B; Scenarios (S4) |
| img-04 | The Drill Room before 09:00: two tables of six, laptops closed, stacks of inject cards at each place, blinds with thin light stripes, dim | 3:2, 1200×800 | ★ H1 booking-bar thumb; Cohorts head; About; Contact head |
| img-05 | A facilitator standing at the table end reading an index card aloud to a seated team of six who lean in; lamp and screen light; wide | 16:9, 1600×900 | ★ H2 stage window; The Tabletop Day head; Facilitators head |
| img-06 | Hands holding a phone whose screen throws a red-orange alert glow (no readable UI), dark desk, a mug | 4:5, 1000×1250 | ★ H3 S1; Scenarios S1 |
| img-07 | Printed ledger sheets with a highlighter and a ruler, two hands comparing columns (figures blurred, not legible) | 1:1, 1200×1200 | ★ H3 S2; Scenarios S2; The Tabletop Day (T+180) |
| img-08 | Dark back office at night: one lit monitor, an empty chair, cables, a desk lamp off | 3:4, 900×1200 | ★ H3 S5; Scenarios S5; Stories ghost band |
| img-09 | A hand placing a blank sticky note on a whiteboard covered in drawn arrows and boxes (no writing), cool light | 4:3, 1200×900 | ★ H3 S6; Scenarios S6; Stories |
| img-10 | The Drill Room wide at dusk, empty: chairs pushed back, papers and cards left on the tables, blinds striping the last light | 21:9, 2000×857 | ★ H4 ghost band (blurred); The Tabletop Day, Scenarios, Private tabletop ghost bands; About head |
| img-11 | Lead facilitator (woman, 50s) at the head of the table mid-sentence, in profile, one hand resting on a stopwatch | 1:1, 1000×1000 | ★ H5 Maren; Facilitators; About |
| img-12 | Scenario designer (man, 40s) writing index cards by hand under a desk lamp, shoulder and hands, face turned down | 1:1, 1000×1000 | ★ H5 Kofi; Facilitators; Private tabletop |
| img-13 | Facilitator (woman, 30s) on a desk phone playing the regulator, a stopwatch and a notepad in front, profile | 1:1, 1000×1000 | ★ H5 Priya; Facilitators; The Tabletop Day (T+90) |
| img-14 | Communications lead (woman, 40s) drafting at a laptop (screen not legible), a printed draft beside it, mug, profile | 1:1, 1000×1000 | ★ H5 Hana; Facilitators; Stories |
| img-15 | Hot wash: a team standing at a glass wall with rows of blank sticky notes, seen from behind and in profile, cool light | 4:5, 1000×1250 | ★ H6; The Tabletop Day (T+240); Cohorts; Stories head |
| img-16 | A team in their own open-plan office after hours running a drill: screens glowing, one person standing and pointing at a printed timeline taped to a pillar (no text) | 3:2, 1600×1067 | ★ H7; Private tabletop head; Stories |
| img-17 | The after-action notes pack on a table: stapled pages and index cards held by a clip, a pen, lamp light (nothing legible) | 4:3, 1200×900 | Newsletter head; Private tabletop; Reserve; Journal post featured |

17 images (within 12–18). Home uses 16 (★). Each webp ≤300 KB, ≤2000px; 0 cut-outs. Generate one at a time with `IMAGE_STYLE="<STYLE>" scripts/grok-image.sh`; inspect each with Read; regenerate any frame with legible text or numbers, logos, broken hands or faces, bright saturated colour (img-01 especially: the lamp must be small, see the §3 saturation cap), or daylight (style drift).

---

## 11. Responsive rules

- **390px:** no vertical text anywhere; no absolutely positioned labels over text. In the hero, only the log lines and inset A sit over the photo, and they never reach the h1. The h1, lede and booking bar are in flow below the photo. H3 masonry becomes one column (S1…S6 in order, column offsets removed). The H5 row becomes a scroll-snap scroller (reveal on the row only). H7 quote card goes in flow under the photo (no overlap). The H9 columns stack. Ghost lines are 2.5rem; line 3 still bleeds off the edge (`overflow: clip`, never horizontal scroll). No horizontal overflow at 390 or 1280.
- **Price table** (Cohorts & fees) at ≥782px: **full container width** (1140px max), 3 columns (Item | Detail | Price), price column `white-space: nowrap; text-align: right; min-width: 7rem`, never clipped at 800 or 1280. **Every table at <782px stacks**: each row is a block with the item (600), then the detail, then the price right-aligned and nowrap. The same applies to the cohort dates table on the Cohorts page.
- Chapter line: six nodes in one row ≥1200px; 3 + 3 rows at 782–1199 (still horizontal lines); below 782 the nodes stack with a plain 1px left border as the responsive fallback (not a designed vertical timeline).
- Booking bar: one row ≥1024px; at 782–1023 the thumbnail hides and the cells wrap into 2 rows; <782 2×2 + full-width button.
- Header: full nav ≥1200px; menu toggle below.

---

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)

- Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, its CSS and editor JS unchanged to `assets/`; `require` in functions.php. Read `pipeline/assets/forms/README.md`. Each form is its own block via `shippress_form_slot`; **never in the first screen** (the booking bar is links only); **no sp-reveal** on any form or its wrapper.
- **Contact page:** `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`, `$fallback` = `ob_start()`-buffered literal button "Write to us" → `mailto:hello@enshu-academy.example?subject=<forms_contact_subject>`.
- **Reserve a seat page (booking):** same slot, fallback "Write to reserve seats" → `mailto:seats@enshu-academy.example?subject=<forms_reserve_subject>`.
- **Private tabletop page (enquiry):** same slot, fallback "Write to commission a tabletop" → `mailto:private@enshu-academy.example?subject=<forms_private_subject>`.
  Fallbacks keep their class and href and never link to /contact/. With CF7/WPForms the plugin form renders. Recommended fields for site owners: name, company, work email, phone, role, cohort date (Reserve) or preferred month (Private), number of seats / people, message, consent checkbox.
- **Newsletter page** (standalone page, not an alias of the posts list) and **home H9**: `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'seats@enshu-academy.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )`. Without plugins: a required `type=email` field + submit, a native mailto POST carrying the entered address, and the visible notice "This opens your email app to send the request. You are not subscribed until we reply." MailPoet (explicit id) / Mailchimp for WP first; CF7/WPForms only via an explicit newsletter form id. Footer: a link to the Newsletter page (no second slot).
- **Tokens** (style.css maps theme.json tokens to `--sp-form-*`):
  - **Dark ground (default; every form on this site sits on #14171C or #1D2229):** `--sp-form-surface: #14171C` (on #1D2229 panels) / `#1D2229` (on the ink ground), `--sp-form-text: #E6E8EB`, `--sp-form-border: rgba(230,232,235,.28)`, `--sp-form-accent: #D8A24A`, `--sp-form-on-accent: #14171C`, `--sp-form-focus: #D8A24A` (2px outline, 2px offset), `--sp-form-radius: 0` (tok(d) square buttons and fields).
  - **Light ground (if a site owner places a form on a light group):** surface #FFFFFF, text #14171C, border #8E96A0, accent #14171C, on-accent #FFFFFF, focus #8A6420, radius 0.
  - Error: dark #F08A7E text + border, light #B3261E; message under the field, 0.875rem. Success: dark #8FD3B6 text on rgba(79,168,163,.12); light #1E6B4E on #E3F1EA. Inputs 48px tall, 1rem text, label 0.8125rem Sora 500 above the field, placeholder #8E96A0. Checkbox/radio 20px, `accent-color: #D8A24A`. Submit: amber, Sora 500, 48px, radius 0, hover #E3B366. Scope CSS to plugin classes and `.sp-newsletter-fallback`; no global input/form selectors. Test input, textarea, select, checkbox/radio, submit, focus, error/success on dark and light grounds at 390px and desktop.
- **i18n (all five languages, semantic keys in inc/i18n/en.php, extract with `L10N_SEMANTIC=1`, translate dynamic block attributes too):** `forms_email` ("Work email"), `forms_subscribe` ("Send the request"), `forms_mail_notice`, `forms_mail_subject` ("Subscribe to The after-action letter"), `contact_email` ("Write to us"), `forms_contact_subject`, `forms_reserve_label` ("Write to reserve seats"), `forms_reserve_subject` ("Seat reservation"), `forms_private_label` ("Write to commission a tabletop"), `forms_private_subject` ("Private tabletop enquiry"), `forms_name`, `forms_company`, `forms_phone`, `forms_role`, `forms_cohort`, `forms_seats`, `forms_message`, `forms_consent`, `forms_error_required`, `forms_error_email`, `forms_success`. Pass `form-runtime-check.php` in five languages and `repo-gates.sh forms`.

---

## 13. Home acceptance checklist

1. Sticky 64px top bar with blur, 1px bottom hairline, two-weight wordmark, one centred menu, a right cell behind a full-height 1px vertical hairline holding the language switcher and "↗ Reserve a seat".
2. img-01 (dark ops table, laptops, printed checklist, lamp) runs edge to edge with no text on it and moves in parallax (≥6px desktop and mobile).
3. Five thin amber/teal/white log lines across its lower band; two tilted fringe insets (img-02, img-03) on its lower right (inset A only on mobile).
4. Tick strip T+00 … T+240 under the photo with the amber marker (static at T+00 under `?sp-static`).
5. "Plan ⁄ Run." at 8rem Sora 300 **below** the photo with the 1px slash; lede on the right.
6. Booking bar visible within 1440×900: thumbnail img-04, 21 January 2027, 4 of 12 seats, The Drill Room, €890, amber square "Reserve a seat".
7. The faint 40px grid is visible on the ink ground.
8. H2: a radius-24 stage with img-05 inset 56px, glowing centred subtitle and progress line; six chapter nodes on one horizontal line; three narrative paragraphs.
9. H3: a three-column asymmetric masonry with staggered column tops (0 / 120 / 48px), four fringe photos (4:5, 1:1, 3:4, 4:3) and two panel text tiles.
10. H4: three ghost lines at ~28% white, three indents, line 3 cut by the edge, middle line drifting; blurred img-10 behind them moving in parallax.
11. H5: four 288px squares plus a cut-off fifth tile running off the right edge, with no horizontal scrollbar.
12. H6 dated glass cards in "2027.01.21" format; H7 one commission path with one button; H8 dated rows; H9 newsletter slot (email + submit + notice) working without plugins, no reveal.
13. Section heads use a 34px numeral circle + 5rem word.
14. 16 different photos on home, no repeats, no cut-outs; every content photo has the teal/amber fringe.
15. First-screen saturated share ≤6% (and the script's 15% passes).
16. auto-gates pass at 390/800/1280; check-parallax passes; no horizontal overflow; reduced motion and no-JS show everything.
17. All numbers equal §8.

---

## 14. Similarity table (target ≈80%; values from `reference-tokens.md`)

| Dimension | Reference (token) | This theme |
|---|---|---|
| Ground | near-black violet #100020 ~72% (a) | near-black ink #14171C ~58–60% (row hex) |
| Grid | faint square grid ~40px, 4–6% white (f) | 40px, 4.5% white |
| Panels | dark glass cards, news card (a)(e); Resilire stage #202030 (secondary) | #1D2229 / #262C34 |
| Text | white display, body white 75% (a)(b) | #FFFFFF display, body rgba(230,232,235,.78) |
| Accents | blue #3040FF / magenta #A030C0, 5.9% first screen (a) | amber #D8A24A / teal #4FA8A3, ≤6% first screen (reason §6) |
| Header | 64px, 1px hairline rgba(255,255,255,.2), right cell behind a vertical hairline (c)(d) | identical values; sticky with blur |
| Hero title | ~150px thin geometric, two words with a 1px slash mark (b)(f) | 8rem (128px) Sora 300, "Plan ⁄ Run." with a 1px slash |
| Hero imagery | tilted real photo cards with RGB fringe on dark (e) | full-bleed low-key photo + 2 tilted fringe insets (row hero = full-bleed) |
| Light bars | 8–14px coloured bars (f) | 2px log lines (quiet palette) |
| News card | 216px glass card, 3:2 thumb 187×125, date (e) | booking bar with 120×80 3:2 thumb, date, seats, price |
| Rail | numbered 00–04 in 34px circles (f) | T+ tick strip; section numerals in 34px circles |
| Section head | "01" + ~96px word + subtitle (b) | 34px numeral circle + 5rem word + 1.5rem subtitle |
| Body type | 14.4px, lh ~2 (b) | 16px, lh 1.8 |
| Section spacing | 120px top / 160px bottom, side clamp(16px, 6vw, 96px), content ~1140 (c) | identical |
| Photo radius | 8px (d) | 8px |
| Buttons | square, radius 0 (d) | radius 0 |
| Square row | 288×288, gap ~29px, bleeding off the right edge (c)(e) | 288×288, gap 29px, 5th tile cut off |
| Stage | Resilire radius ~24, 16:9 window inset 56px, glowing subtitle, progress line (e) | radius 24, inset 56px, glowing subtitle, progress line |
| Ghost statement | 3 lines thin ~100px at ~25% white, 3 indents, over blurred scene (f) | 3 lines Sora 200 100px at 28%, indents 0 / 8vw / 25vw, over blurred img-10 |
| Shadows | none, glow only (d) | none; glow only on the stage subtitle |
| Fringe | RGB split 2–4px (e) | teal/amber drop-shadow offsets 3px (5px on hover) |
| Motion — hero | WebGL orbit scrubbed by scroll (g) | `sp-parallax` 8% + drill-clock marker steps |
| Motion — sections | ghost lines slide sideways, scene blurs (g) | `sp-marquee` middle line + `sp-parallax` 12% on blurred band |
| Motion — reveals | fade-up ~0.6s (g) | `sp-reveal--up` 0.6s, 24px, `cubic-bezier(0,0,.2,1)`, stagger 0.12s |
| Transitions | 150ms `cubic-bezier(.4,0,.2,1)` (g) | identical (hover, nav, fringe) |
| Imagery | daylight documentary people photos (e) | low-key documentary photos (row photo_direction) |
