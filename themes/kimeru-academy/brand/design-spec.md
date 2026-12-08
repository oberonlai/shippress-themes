# Kimeru Academy — Design spec (stage 1)

Row b53-2 · type **landing** (page_structure landing-longform; category education-classes; track course — a **live cohort bootcamp**, not a self-paced online course, so **no Tutor LMS and no checkout**: enrolment runs through the syllabus call; WooCommerce compatible, not required) · archetype **sticky-media** · hero text-left-photo-right · nav **top-bar** (in-page anchors + one CTA) · font_direction **sans** (Schibsted Grotesk / Onest; CJK Noto Sans TC / Noto Sans JP, gothic/Hei) · palette_energy **vivid** (sunflower / ink on white) · **IMAGERY: photo** (high-key documentary, real photography).
Reference: https://hahow.in/ (Taiwanese course platform — rounded course-launch banner with instructor portrait beside a huge title, countdown digit tiles, funding progress bars with % at right, pastel type chips). Secondary: https://www.codecademy.com/ (inset 12px-radius documentary photo, headline set in black tag boxes on the photo's top-left, outlined docked card at the photo foot, yellow CTA on black, two rotated course cards).
Screens in `brand/ref/`, measurements in `brand/reference-tokens.md`, cited as `tok(a)…tok(g)`. Facts in §8 are binding for the home page, every inner page and all five languages (en, zh-TW, ja, fr, de). Photographs, copy, names and logos are our own; no reference photograph, banner, text, logo or page layout is copied.

---

## 1. Borrowed signature techniques (all three must be obvious at a glance; do not "soften" any of them)

### T1. Countdown digit-tile bar → hero **booking bar** (hahow.in top bar + codecademy docked card)
- **Source:** https://hahow.in/ top announcement bar (`ref/hahowin-first.png`, tok(f)(g)): a saturated bar carries **square digit tiles** (28 × 28, r4, translucent white) — `[1] days [19] hrs [51] min` — each number in its own tile with a tiny unit word between, then a small white pill button. The digits tick (setInterval). https://www.codecademy.com/ (`ref/codecademy-first.png`, tok(d)): a **black docked card with a 1.5px lime outline and soft green glow**, r12, narrower than the photo (x 224→1216 vs photo 96→1344), lapping ≈96px over the photo's bottom edge; yellow #FFD300 button inside.
- **Ours (home H1 foot):** an **ink #0A0D1C booking bar**, r12, 1.5px #F5B301 outline + glow `0 0 40px rgba(245,179,1,.28)`, inset 96px from each side of the 1248 hero container (x 192→1248 at 1440), height 112, lapping **40px** over the bottom of the hero banner. Inside, left→right: label column ("Next syllabus call" Onest 0.8125rem 600 caps .08em sunflower; date "Thu 7 Jan 2027 · 17:00 CET" Schibsted 1.25rem 700 white) · **digit tiles**: `[06] days [14] hrs [30] min` — tiles 44 × 44, r4, rgba(255,255,255,.12) ground, digits Schibsted 1.5rem 800 #F5B301 tabular-nums, unit words Onest 0.8125rem white 70 %, 8px gaps (hahow proportion: square tile, unit word between) · seat line "Cohort 07 · 11 of 14 seats taken" + 4px seat bar (T2) 160px wide · **the CTA** solid #F5B301 button "Book the syllabus call" (ink text, Onest 1rem 700, 52px tall, r4 — codecademy Sign Up shape) → `#book`.
- **Tick:** theme file `assets/ki-countdown.js` (≈40 lines, no library, no scroll listener): finds `.ki-countdown`, reads the first `time[datetime]` inside the bar, updates the three tiles **every 60 s** (`setInterval(…, 60000)`; hahow ticks minutes in the bar — the minute tile is the smallest unit shown). If no JS, past date, `html.sp-no-motion` (`?sp-static`), reduced motion or editor: tiles keep the static markup values `06 / 14 / 30` (screenshots deterministic). Tiles carry `aria-hidden="true"`; a visually-hidden sentence repeats the date.
- **Must not soften:** square tiles with unit words between (not a sentence "6 days left"); ink bar with sunflower outline + glow; overlap onto the banner on ≥782px; sunflower digits.

### T2. Funding progress rows with pastel chips → **seat-fill rows** (hahow.in course cards)
- **Source:** hahow.in "latest crowdfunding courses" cards (`ref/scroll-hahowin-900.png`, tok(b)(f)): a **pastel type chip** (mint #EEFCF8 / teal text, 4px r, 12–14px bold) before an 18px/28px 600 title; "by <instructor>" grey 14px; then a coloured line "funding ends in 76 days" left and "15560 %" grey right, above a **4px full-width progress bar** (teal #00CCB4 on light track); then price 20px 700 with struck-through original.
- **Ours:** every cohort / module row uses the same stack: chip (Discovery = mint #EEFCF8 text #00806E; Demo = wash #FFF6D6 text #7A5800; Scoping = warm #FFF6EB text #B4560A — hahow's chip grounds, tok(a)) → title Schibsted 1.125rem/1.556 600 → "by Ines Varga" Onest 0.875rem #595959 → line "Starts Tue 12 Jan" (left, #7A5800 600) + "11 / 14 seats" (right, #595959) → **4px bar**, track #EEF0F2, fill #F5B301 width = seats taken / 14 (Cohort 07 78.6 %, 08 42.9 %, 09 14.3 %), r2 → price "€2,400" Schibsted 1.25rem 700 + struck "€2,700" grey 0.8125rem *only* for the early-seat price (€2,100 vs €2,400; no fake discounts elsewhere).
- **Where:** home H5 cohorts (3 rows), home H3 sampler cards (chip + by-line, no bar), hero booking bar (one bar), inner pages (§1 continuation).
- **Must not soften:** the 4px bar must be sunflower on a visible track and full card/row width; the number sits right-aligned on the same line above the bar; chips stay pastel with dark text (not outlined).

### T3. Ink tag-box headline beside an inset rounded photo (codecademy hero + hahow banner)
- **Source:** codecademy first screen (`ref/codecademy-first.png`, tok(b)(d)(f)): the H1 is set in **black rectangular tag boxes** (r8, padding ≈16/18) — one box per line, line 2 in a second box, shorter, with a blinking caret — sitting on the top-left of an **inset photograph** (r12, 24px inner offset). hahow banner (`ref/hahowin-first.png`): a 12px-radius rounded banner, portrait on one side, huge title on the other, a ribbon chip ("funding passed 5000%") on the top-left corner.
- **Ours (home H1, `inset-card/beside-photo/booking-bar`):** a rounded **banner card** (r12, 1248 × 520, inset 96px from the 1440 edges) split 50/50: left **sunflower #F5B301 panel** with the H1 in two **ink tag boxes** (`Demo the` / `buyer's job|` — line 2 box shorter, white text, 3px sunflower caret blinking 1.06 s steps(1) — static under reduced motion), right the **documentary photo** (img-01) flush to the banner's top/right/bottom. A small ink **corner tag** "KIMERU ACADEMY · COHORT 07" (Onest 0.75rem 700 caps .12em white on #0A0D1C, r4, padding 8/12) straddles the seam at the photo's top-left (x = seam − 0, y = 24px; ≥782px only) — hahow's corner ribbon position, codecademy's box colour. **Text is beside the photo, never on it** (only the 11-word corner tag touches it).
- **Must not soften:** H1 boxes are solid ink (#0A0D1C) with white type at ≥4.5rem desktop, not outlines or tints; banner radius 12; photo occupies the full right half (not a small thumb).

### Support (not counted). Two rotated cards (codecademy "Live Bootcamps" card, `ref/scroll-cc-900.png`, tok(f)): two story cards rotated −6° and +4°, overlapping by 64px — home H7 and Stories page.

### Continuation into inner pages (each technique on ≥4 inner pages)
| Inner page | T1 booking bar | T2 seat-fill / chip rows | T3 tag-box beside inset photo |
|---|---|---|---|
| Syllabus | ✔ foot of page (same bar, same countdown) | ✔ 12 session rows with chips (no bar) + 3 cohort rows | ✔ page head |
| Cohorts & fees | ✔ under the cohort rows | ✔ 3 cohort rows with seat bars | ✔ page head |
| Demo Day | ✔ foot | ✔ 3 Demo Day dates with seat bars | ✔ page head |
| Stories | ✔ foot | ✔ chips on each story (track learned) | ✔ page head + rotated cards |
| About | ✔ foot | ✔ chips on instructor rows (what they teach) | ✔ page head |
| Contact / Newsletter / Thanks | — (form pages) | — | ✔ page head (smaller, 3rem boxes) |
**Inner page head pattern (`kimeru/page-head`):** container 1248, banner r12, height 360, 5fr sunflower panel (tag-box H1 3.5rem, one-line lede ink) + 7fr inset photo; no booking bar overlap, no parallax required (allowed, 6 %). Mobile: panel then photo, stacked.

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** hahow.in's first screen is a **course-launch stage**: inside a big rounded banner an instructor smiles beside a huge two-line course title, a corner ribbon brags how far funding has gone, and a dark strip at the foot names the early-bird deadline; above the header a teal bar **counts down in square digit tiles** to the deadline, and the course cards below each show a **funding bar** filling up. Codecademy's first screen sets **one learner in daylight at a laptop** inside an inset rounded photo, the promise written in **black tag boxes** on the photo's corner with a blinking caret, and a **docked outlined card** with the sign-up button lapping over the photo's foot. Story: *a real person is about to learn this; the class is filling; here is exactly when it starts and the one button to join.* Signature motion: digits tick down, the caret blinks, the banner slides.

**(2) Our translation (sales-engineering bootcamp for pre-sales teams; same composition — rounded banner with a person beside a huge title, corner tag, docked countdown bar; same motion — ticking tiles, blinking caret, gentle photo drift; same image type — real documentary photography).** The "instructor beside the title" becomes **a sales engineer mid-demo at a whiteboard**, marker in hand, turning to a buyer: the board shows the buyer's job mapped as boxes and arrows (no legible text), the laptop with the product tour is pushed aside, closed. The huge title says what the academy teaches — *Demo the buyer's job* — in ink tag boxes on sunflower. The funding ribbon becomes the corner tag "Kimeru Academy · Cohort 07"; the deadline countdown becomes **the next syllabus call** in digit tiles; the funding bar becomes **"11 of 14 seats taken"** for Cohort 07. Story: *a cohort of fourteen SEs is filling; on Thursday you can sit in on a 30-minute syllabus call and see a lesson sampled live.* The same booking bar returns at the foot of the home page (H10) and of five inner pages — one call, repeated.

**(3) KV checklist (all in the home first screen at 1440 × 900, all visible; image ids from §10)**
| # | Reference element | Our counterpart | Position (1440 × 900) | Motion | Image |
|---|---|---|---|---|---|
| 1 | hahow rounded banner with instructor portrait on one side | Inset banner card r12; right half = documentary photo of an SE at a whiteboard turning to a buyer | banner x 96→1344, y 96→616; photo x 720→1344 | `sp-parallax` on the photo `--sp-par: 8%` (mobile 5%) | img-01 |
| 2 | Huge course title beside the portrait (hahow) set in black tag boxes (codecademy) | H1 "Demo the / buyer's job" in two ink #0A0D1C boxes, white Schibsted 4.75rem 800, on the sunflower left half | panel x 96→720; boxes from x 144, y 168→382 | caret blink 1.06 s steps(1) (static under reduced motion) | — |
| 3 | Corner ribbon / tag box on the photo's top-left | Ink corner tag "KIMERU ACADEMY · COHORT 07" straddling the seam | x 720 (seam) → ≈980, y 120→152 | none | — (sits on img-01 edge) |
| 4 | Countdown digit tiles with unit words (hahow top bar) | `06 days 14 hrs 30 min` sunflower digits in 44px translucent tiles to the next syllabus call | inside booking bar, x ≈520→820, y 616→660 | `ki-countdown.js` ticks every 60 s | — |
| 5 | Funding progress bar with number at right | "Cohort 07 · 11 of 14 seats taken" + 4px sunflower bar 160px (78.6 %) | booking bar, x ≈860→1020 | bar fill `sp-reveal--wipe` is **not** used in hero; static | — |
| 6 | Docked outlined card with the yellow sign-up button lapping the photo foot (codecademy) | Ink booking bar r12, 1.5px sunflower outline + glow, laps 40px over the banner; sunflower CTA "Book the syllabus call" | x 192→1248, y 576→688; button x ≈1050→1224 | button hover 0.3 s `cubic-bezier(.19,1,.22,1)` (hahow) | — |

---

## 3. First-screen composition

**hero_composition: inset-card · hero_text: beside-photo · hero_footer: booking-bar · hero_fingerprint: inset-card/beside-photo/booking-bar**
- **inset-card** — the photo lives inside a rounded **banner card** (r12, `overflow: clip`) inset 96px from both viewport edges at 1440 (container 1248, codecademy tok(c)); white page ground shows around it (24px above, 96px sides). It is **not** full-bleed and there is **no text over the photograph**.
- **beside-photo** — the banner is a 2-column grid `1fr 1fr`: the H1, lede and corner context sit on the sunflower left half; the photo fills the right half edge-to-edge (object-fit cover, focal point 60 % 40 %: SE's face and the whiteboard must both be inside the crop).
- **booking-bar** — the hero ends with the ink booking bar (T1) docked over the banner's foot; nothing else follows inside the hero.

**Layout at 1440 × 900 (header included):**
- Header y 0→72: white, 1px rgba(0,0,0,.06) bottom rule (hahow tok(d)); container 1248. Wordmark "Kimeru Academy" Schibsted 1.375rem 800 ink, a 10 × 10 sunflower square before it. Anchor menu Onest 0.9375rem 500 #262626 gap 28: Syllabus · Demo Day · Cohorts · Instructors · Stories · FAQ (→ `#syllabus #demo-day #cohorts #instructors #stories #faq`). Language switch (EN / zh-TW / ja / FR / DE dropdown, native-script labels come from the language files, 0.875rem). CTA "Book the syllabus call" sunflower r4 40px (→ `#book`; on inner pages `/#book`). Sticky on scroll (`position: sticky; top: 0`), white.
- Hero section: white ground, padding 24px 0 72px.
  - Banner y 96→616 (520 tall).
  - Left sunflower panel padding 72px 48px 0 48px. Top: small line Onest 0.8125rem 700 caps .1em ink "SALES-ENGINEERING BOOTCAMP · 6 WEEKS · LIVE" (y 120). H1 tag boxes from y 168: box 1 `Demo the` (padding 6px 18px 10px, r8), box 2 `buyer's job` + caret, 8px gap between boxes. Lede (y ≈410) Onest 1.125rem/1.6 ink, max 26em, 3 lines: "A six-week bootcamp for pre-sales teams who still walk buyers through features. Twelve live evening sessions, one in-person Demo Day, fourteen seats per cohort." Then a text link (not a second CTA) "See the 12 sessions ↓" Onest 0.9375rem 600 ink underline 2px → `#syllabus` (y ≈520).
  - Right photo img-01 x 720→1344, y 96→616, inside `figure.sp-parallax`.
  - Corner tag on the seam (T3).
  - Booking bar y 576→688 (laps 40px).
- Below the bar (y 720→780): hahow-style meta line centred, Onest 0.875rem #595959: "Run since 2019 · 312 sales engineers taught · Sessions Tue & Thu 17:00–18:30 CET" with 1px vertical dividers (hahow section-title divider). The H2 of H2-block peeks at y ≈860.
- **First-screen saturation (vivid row, cap 55 %):** sunflower panel 624 × 520 ≈ 25 % + header CTA ≈ 0.6 % + bar outline/digits/CTA ≈ 2 % + warm accents in photo ≈ 2 % → **target ≤ 32 %**, hard limit 55 %. Ink is not saturated. Verify `scripts/check-first-screen.py <shot-1440> --max 55`.

**Mobile 390 × 844:** header 60 (wordmark + "Menu" button + compact CTA hidden → in menu sheet). Hero stacked in flow, **no absolute positioning, no vertical text**: banner r12 with 16px side margins → sunflower panel (padding 28px 20px; caps line; corner tag becomes a normal inline chip above H1; H1 boxes 2.75rem, box padding 4/12) → photo 4:3 below the panel inside the same banner (parallax 5 %) → booking bar **after** the banner (margin-top 16, no overlap), stacked: label/date, tiles row, seat line + bar, full-width CTA 52px. The text link "See the 12 sessions" stays.

---

## 4. Home blocks (order fixed; anchors in brackets)

| # | Block | Purpose | Layout (desktop) | Photo | Copy |
|---|---|---|---|---|---|
| H0 | header | anchors + one CTA | §3 | — | — |
| H1 | hero `#top` | KV, one CTA | §3 (T1+T3) | img-01 | ≈35 words |
| H2 | promise `#why` | the problem and the promise | white, padding 96/96, container 1140, grid `5fr 7fr` gap 64. Left: hahow section head (§7) "Why Kimeru" + 1px rule + caption "what we teach first"; then H2 Schibsted 2.5rem/1.2 800 "Most demos answer a question the buyer never asked." Right: paragraphs 1 + 2 (§4.1); then three figures in a row (hairline top rule #E6E8EA): **6** weeks · **12** live sessions · **14** seats per cohort (Schibsted 3rem 800 ink, unit Onest 0.875rem #595959; `sp-count`). Under the figures img-02 (16:9, r8, full right-column width) | img-02 | ≈120 words |
| H3 | sampler `#syllabus` | sample the syllabus (row signature "syllabus-sampler") | #F5F7F9 ground (hahow tok(a)), padding 96/96, container 1140. Section head "Sample the syllabus" │ "three of the twelve sessions" … right link "All 12 sessions ›" → /syllabus/. **3 hahow cards** 360 wide gap 30 (tok(c)): 16:9 photo r8; on card 1 an orange-on-cream ribbon top-left "Sampled on the call" (#FFF6EB ground, #B4560A text, 0.75rem 700, r0 0 4 0); chip + title + by-line + meta "Week 1 · Session 1 · 90 min" (clock icon 14px). Cards: [Discovery] "The buyer's job, not the feature list" by Tomasz Reiner; [Demo] "The three-scene demo" by Amara Okafor; [Scoping] "A proof of value that ends" by Priya Raman. Under cards: a two-column hairline list of all 12 session titles (Onest 0.9375rem; week number Schibsted 700 sunflower-dark #7A5800 left) — **a list, not a step grid**. `sp-stagger` + `sp-reveal--up` on the 3 cards | img-03, img-04, img-05 | ≈150 words |
| H4 | sticky-media `#demo-day` | what Demo Day is like (archetype) | white, padding 96/96, container 1248, grid `6fr 6fr` gap 64. Left: **sticky** figure `position: sticky; top: 104px` img-06 (4:5, r12, height ≤ 680). Right scroll column: section head "Demo Day" │ "Saturday after week six, in the studio"; paragraph 3; then **four moments** as hairline rows (1px rgba(0,0,0,.06), padding 28 0): time Schibsted 1.5rem 800 tabular (09:30 · 11:00 · 14:00 · 16:30) + title 1.125rem 600 + 2-line text. Between moment 2 and 3: img-07 (3:2, r8). No vertical connector line, no dots | img-06, img-07 | ≈190 words |
| H5 | cohorts + fees `#cohorts` | seats and prices (T2) | #F5F7F9, padding 96/96, container 1140. Section head "Cohorts" │ "fourteen seats each". **3 cohort cards** (white, r8, padding 24, gap 30, 3 × 360): chip [Open cohort] + "Cohort 07 · 12 Jan – 18 Feb 2027" + "Demo Day Sat 20 Feb" + line "Starts Tue 12 Jan" / "11 / 14 seats" + 4px bar (`sp-reveal--wipe` on the bar wrapper) + price "€2,400" with "€2,100 early seat until 13 Dec" note. Cohorts 08 (6/14), 09 (2/14) per §8. Then **fee table** full width (§11): 6 rows (§8 fees), columns: Item (Schibsted 1.0625rem 600) · What's included (Onest 0.9375rem #595959) · Price (Schibsted 1.25rem 700, nowrap, right). No reveal on the table | — | ≈130 words |
| H6 | instructors `#instructors` | who teaches | white, padding 96/96, container 1140. Section head "Instructors" │ "all of them still sell". **3 cards** (not 4): portrait 4:5 r8, name Schibsted 1.25rem 700, role chip, 2-line bio, "Teaches sessions 1–4" meta. Ines Varga, Tomasz Reiner, Amara Okafor. Under: one hairline row "Also on the team: Priya Raman (scoping) · Luca Bertrand (buyer panel) · Hanna Sjöberg (cohorts) · Mateo Ruiz (demo clinic)" → /about/. `sp-stagger` + `sp-reveal--up` on the cards | img-08, img-09, img-10 | ≈110 words |
| H7 | stories `#stories` | three alumni stories | **ink #0A0D1C ground** (codecademy dark band), padding 112/112, container 1140, grid `5fr 7fr` gap 64. Left: section head white "Stories" │ white 60 % "what changed on Monday"; story 1 quote Schibsted 1.75rem/1.35 700 white; attribution Onest 0.875rem white 70 %; story 3 as one short hairline row (white 16 % rule). Right: **two rotated cards** (support technique): white cards r12 360 wide, rotate −6° / +4°, overlap 64px, each = 4:3 photo r8 + chip + 2-line story + name/role — story 1 card (img-11) and story 2 card (img-12). Link "Read all three stories ›" sunflower → /stories/. `sp-reveal--up` on left column only (rotated cards static) | img-11, img-12 | ≈140 words |
| H8 | FAQ `#faq` | objections | white, padding 96/72, container 960. Section head "FAQ" │ "before the call". 7 `core/details` rows, hairline 1px rgba(0,0,0,.08), summary Schibsted 1.125rem 600 with sunflower + icon 20px, answer Onest 1rem/1.75 #595959. Questions in §8 | — | ≈220 words |
| H9 | waitlist | newsletter / waitlist slot | #FFF6D6 wash band, padding 64/64, container 1140, grid `5fr 7fr`. Left: Schibsted 1.75rem 700 "Cohort 07 is nearly full." + Onest 1rem "Join the waitlist: one email when Cohort 08 opens, one note a month on discovery and demo craft." Right: **newsletter form slot** (§12). No reveal | — | ≈40 words |
| H10 | book `#book` | the one CTA, repeated (T1+T3) | white, padding 96/120, container 1248. **Banner card** r12 1248 × 440 split `1fr 1fr`: left sunflower panel with tag-box H2 "Book the" / "syllabus call|" (3.5rem boxes), paragraph 4 (ink), 3 lines with 1px ink 16 % rules: "30 minutes · free · up to 20 people" / "Every Thursday 17:00 CET" / "One session sampled live"; right img-13 (parallax 6 %). **Same booking bar** docked on its foot (same countdown, same CTA → scrolls to the form just below). Under the bar (margin-top 56): `#book-form` **contact form slot** (§12) in a white card r12 1px #E6E8EA, max 760 centred, heading "Tell us who is coming" | img-13 | ≈90 words |
| F | footer | address, hours, links | ink #0A0D1C, padding 72/32, container 1140, 4 columns Onest 0.875rem/1.8 white 80 %: wordmark (white + sunflower square) + address; hours; links (Syllabus, Cohorts & fees, Demo Day, Stories, About, News, Waitlist, Contact, Privacy, Terms); emails. Bottom 0.75rem "© Kimeru Academy · Ardley". Links to the Newsletter page (no second slot) | — | — |

**Home photo positions: 13** (img-01…img-13), none repeated. Home English words ≈1,150 (≥250 ✔), narrative paragraphs 4 (≥3 ✔). `.sp-reveal` in 6 of 11 blocks (≤60 % of sections: H2 figures, H3, H4 moments, H5 bars, H6, H7 — H1, H8, H9, H10 and tables have none).

### 4.1 Narrative paragraphs (draft; rewrite freely, keep the facts)
1. (H2) Most sales engineers learned to demo by watching someone else demo. So the first call becomes a tour: log in, open the dashboard, click through the menu, show the integration screen, hope something lands. The buyer politely waits for the part that is about them, and it never comes.
2. (H2) Kimeru Academy teaches the other way round. Before a single screen is shown, you map the buyer's job — what their Monday morning looks like, what breaks, who notices, what it costs — and then you build a demo of three scenes that walks through that job and nothing else. Six weeks, twelve live sessions on Tuesday and Thursday evenings, your own real deal as the case.
3. (H4) Demo Day is the last Saturday of each cohort, in our studio at Canal Row. Every participant runs their three-scene demo for a panel of real buyers — procurement leads and operations managers who have sat through hundreds of tours — and gets their questions, not ours. You leave with a recording, a written review and a scoping document you can send on Monday.
4. (H10) The syllabus call is the only way into a cohort, and it costs nothing. Thirty minutes on a Thursday at 17:00 CET: Hanna walks through the six weeks, one instructor samples a session live, and you can ask whether your team is ready. Fourteen seats per cohort; Cohort 07 has three left.

### 4.2 Comparison with recent homes (structure must not repeat)
| Theme | Home order |
|---|---|
| Ondo Partners | split hero (cover strip) / intro / 2 services / ledger / parallax band / sticky weeks / dated notes / commission |
| Todoke Workshops | full-bleed hero / five-frame stage / parallax day band / why + ledger / formats mosaic / facilitators / sage book band / notes |
| Tenji Studio | hero / studio / work / materials / people / install / fees / brief / band / journal |
| Yobikomi Partners | L-frame stat wall hero / why / work case wall / show-cycle tabs / numbers / request / notes |
| **Kimeru Academy** | **inset banner hero + docked countdown booking bar / promise + figures / 3 sampler cards + session list / sticky-media Demo Day / cohort seat cards + fee table / 3 instructors / dark stories with rotated cards / FAQ / waitlist wash / book banner (same bar) + form** |
Why not alike: no other recent home is a one-page conversion flow with a single repeated CTA and anchor menu; ours is the only one whose hero is a rounded *inset banner* with a docked bar (Ondo split strip, Todoke full-bleed, Yobikomi L-frame); no recent home uses progress-bar seat rows, digit tiles, tag-box headlines or rotated cards; Ondo's sticky block is a week list beside text, ours is a sticky photograph beside time-stamped moments of a single day; the dark band in ours is the stories block (codecademy dark ground), not a parallax photo band (Ondo, Todoke); no journal/notes block on the home (landing rule).

---

## 5. Inner pages (12 pages incl. home + 1 post; header = anchors, inner pages reachable from footer)

| Page | Slug | Key content | Techniques | Images (no repeat within a page) | Form |
|---|---|---|---|---|---|
| About | about | founding story (2019, Ines after 14 years in pre-sales), what we believe (buyer's job first, small cohorts, real buyers), the **7 people** as hairline rows (portrait 1:1 r8 80px, name, role chip, 2 lines) | T3 head, T2 chips, T1 foot | head img-14; rows img-08, img-09, img-10 (thumbs) | — |
| Syllabus | syllabus | the 12 sessions in 3 tracks × 2 weeks as hahow rows: chip + session title + instructor + 3-line description + "homework" line; Demo Day as last row; materials you receive | T3 head, T2 rows, T1 foot | head img-03; inline img-04, img-05 | — |
| Cohorts & fees | cohorts | 3 cohort cards with seat bars; full fee table (§8); payment terms (invoice, 14 days, VAT); team and private cohorts; refund and transfer rules; FAQ subset (4) | T3 head, T2 cards, T1 under cards | head img-16; img-02 | — |
| Demo Day | demo-day | what happens 09:30–17:00 (4 moments, sticky photo as home but with img-07 sticky); who the buyer panel are (Luca + rotating guests, no real names/companies); what you take home; 3 Demo Day dates with seats | T3 head, T2 date rows, T1 foot | head img-06; sticky img-07; img-15 | — |
| Stories | stories | 3 alumni stories (§8) each: before / what changed / Monday after; rotated card pair at top | T3 head, T2 chips, T1 foot | head img-11; img-12, img-13 | — |
| News | news | posts list (role `posts`, empty content) | — | featured images of posts | — |
| Post: "Cohort 07 opens: what changed in the syllabus" | cohort-07-opens | launch note; category Announcements, tags cohort, syllabus | — | img-16 | — |
| Post: "Three scenes, not thirty clicks" | three-scenes | method note; category Method, tags demo, discovery | — | img-04 | — |
| Newsletter (waitlist) | waitlist | standalone early-access / waitlist page: what you get (1 email on cohort open, 1 note/month), how often, unsubscribe | T3 head | head img-13 | newsletter slot |
| Contact | contact | general enquiries, team invoices, press; studio address, office hours, 2 emails | T3 head | head img-15 | contact slot |
| Privacy | privacy | plain legal text (no reveal) | — | — | — |
| Terms | terms | enrolment terms, transfer/refund rules = §8 | — | — | — |
| Thanks | thanks | post-signup page: what happens next (3 lines), link back home | T3 head (small) | head img-01 (only image on page) | — |
theme-meta `pages`: home, about, news, article (→ cohort-07-opens), category (Announcements), tag (cohort), newsletter (→ waitlist page), contact. Menu (header) = home anchors + CTA; footer lists all inner pages. Templates: front-page, page, page-wide (no title, for landing-style pages), single, index/archive, category, `tag.html` (copy of archive, "TAG"), 404, search.

---

## 6. Palette (reference codes kept; key colour = the row's sunflower, relationship = codecademy yellow-on-black + hahow white/cool-grey grounds)

| Role | Hex | Share (page / first screen) | Source |
|---|---|---|---|
| Base | #FFFFFF | 50 % / 55 % | hahow white tok(a) |
| Section ground | #F5F7F9 | 22 % / 0 % | hahow ground tok(a), exact |
| Primary (sunflower) | #F5B301 | 8 % / ≈25 % | row hex; codecademy CTA yellow #FFD300 relationship (same yellow-on-ink role; hue moved 6° warmer to the row's sunflower, within the vivid list) |
| Ink | #0A0D1C | 12 % / ≈9 % | codecademy navy-black tok(a), exact (tag boxes, booking bar, stories band, footer) |
| Heading text | #262626 | — | hahow headings tok(a) |
| Body text | #4F4F4F (≈ rgba(0,0,0,.65) on white, rounded for tokens) / meta #595959 | — | hahow tok(a)(b) |
| Wash (waitlist band, chip Demo) | #FFF6D6 | 3 % | hahow chip ground #FFF6EB re-hued to sunflower |
| Chip Discovery | #EEFCF8 / text #00806E | <1 % | hahow mint wash #EEFCF8 exact; text = hahow teal darkened for AA |
| Chip Scoping / ribbon | #FFF6EB / text #B4560A | <1 % | hahow warm chip exact |
| Rules | rgba(0,0,0,.06) / #E6E8EA | — | hahow tok(d) |
| Bar track | #EEF0F2 | — | hahow progress track |
| Dark-ground text | #FFFFFF / 70 % | — | codecademy |
Why not hahow teal as key: the row fixes sunflower (vivid amber), and the secondary reference supplies the yellow-on-black relationship; teal survives only as the Discovery chip, as on hahow's chips. Contrast: ink on sunflower 10.4:1, sunflower on ink 10.4:1, #7A5800 on #FFF6D6 6.0:1, #00806E on #EEFCF8 4.6:1, #B4560A on #FFF6EB 4.6:1 — all AA. Sunflower is never used as text on white (only #7A5800).
theme.json slugs: base, ground, primary, ink, heading, body, meta, wash, chip-mint, chip-mint-text, chip-warm, chip-warm-text, rule, track.

## 7. Type (font_direction: sans)
- **Latin display/headings:** Schibsted Grotesk 700 / 800 (variable, latin + latin-ext woff2). **Body/UI:** Onest 400 / 500 / 600 / 700 (variable, latin + latin-ext + cyrillic not needed). Both bundled in `assets/fonts/`, SIL OFL 1.1, `licenseFile`, listed in theme-meta `fonts[].files` and readme.txt.
- **CJK (sans/gothic only, no Ming/Mincho serif anywhere):** Noto Sans TC 700 subset (headings, zh-TW) and Noto Sans JP 700 subset (headings, ja), woff2 subsets built from the theme's own zh-TW / ja strings (use the Hokuto / Hada workaround, the shared subset script is broken). Stacks:
  - en/fr/de display: `"Schibsted Grotesk", "Helvetica Neue", Arial, sans-serif`; body: `Onest, "Helvetica Neue", Arial, sans-serif`.
  - `:root:lang(zh-TW)` display: `"Schibsted Grotesk", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`; body: `Onest, "PingFang TC", "Microsoft JhengHei", "Heiti TC", sans-serif` (no bundled zh font, no JP font in body — repo gate).
  - `:root:lang(ja)` display: `"Schibsted Grotesk", "Noto Sans JP", "Hiragino Sans", "Yu Gothic", sans-serif`; body: `Onest, "Hiragino Sans", "Hiragino Kaku Gothic ProN", "Yu Gothic", Meiryo, sans-serif`.
- All faces via **theme.json `fontFamilies` + `fontFace`** (editor = front end); because style.css uses `:lang(`, copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once` it. Must pass `check-editor-fonts.mjs` in en and zh-TW.
- **Scale (theme.json fontSizes):** `display` 4.75rem (76px, codecademy h1 76/91.2 → lh 1.2, weight 800) — **max ≥ 4.25rem ✔**; `xx-large` 3.5rem (inner heads, H10 boxes, lh 1.15); `x-large` 2.5rem (H2, lh 1.2, 800); `large` 1.75rem (quotes, lh 1.35, 700); `medium` 1.25rem (prices hahow 20px 700, names); `card` 1.125rem (hahow card title 18/28 600); `base` 1rem (hahow body 16/28 → lh 1.75); `small` 0.875rem (hahow meta 14); `x-small` 0.75rem (chips, tags, 700, caps .12em Latin only). Letter-spacing: display −0.02em, H2 −0.01em, body 0.
- **Section head (hahow tok(b)):** H2 + 16px gap + 1px × 20px rule rgba(0,0,0,.2) + caption Onest 0.9375rem #595959; optional right link "… ›" Onest 0.875rem #262626. Used on every home block except H1/H9/H10.
- zh-TW / ja: headings ×0.75 (display 3.5rem, H2 1.875rem, tag-box H1 still in boxes), body line-height 1.85, letter-spacing .04em, no uppercase on CJK; caps lines stay in Latin case only for en/fr/de. fr/de: `hyphens: auto`, tag-box lines allowed to wrap into a third box (each line is its own box via `<mark>`-like span per line; boxes `box-decoration-break: clone`).

## 8. Fixed facts (brand.md must match; identical in every language)
- **Name:** Kimeru Academy (wordmark). **Founded:** 2019 by Ines Varga. **Location:** Studio 3, 18 Canal Row, Ardley (fictional) — Demo Days and office; all 12 sessions are live online. **Audience:** sales engineers, solutions consultants and pre-sales leads at B2B software companies (1–8 years in role) and their managers. **Tone:** direct, practical, warm, a little dry; no hype, no guaranteed outcomes.
- **Hours:** office Mon–Fri 09:00–17:30 CET; sessions Tue & Thu 17:00–18:30 CET; syllabus call every Thu 17:00–17:30 CET; Demo Day Sat 09:30–17:00.
- **Emails:** hello@kimeru-academy.example (general), book@kimeru-academy.example (syllabus calls, forms). No phone.
- **Format:** 6 weeks · 12 live sessions (90 min) · 1 in-person Demo Day · 14 seats per cohort · 3 tracks: Discovery (weeks 1–2), Demo (3–4), Scoping (5–6). Run since 2019; **312 sales engineers taught** (through Cohort 06 of 2026 and earlier yearly runs).
- **Cohorts:** Cohort 07 — Tue 12 Jan – Thu 18 Feb 2027, Demo Day Sat 20 Feb, **11 / 14 seats**. Cohort 08 — Tue 9 Mar – Thu 15 Apr 2027, Demo Day Sat 17 Apr, **6 / 14**. Cohort 09 — Tue 11 May – Thu 17 Jun 2027, Demo Day Sat 19 Jun, **2 / 14**. Next syllabus call: **Thu 7 Jan 2027, 17:00 CET** (`datetime="2027-01-07T17:00:00+01:00"`; countdown fallback 06 / 14 / 30).
- **Fees (6 items, EUR, VAT excluded):**
  1. Open cohort seat — 12 sessions, Demo Day, written review — **€2,400**
  2. Early seat (booked ≥ 30 days before start) — same — **€2,100**
  3. Team of three (same cohort) — 3 seats + one team debrief — **€6,300**
  4. Private team cohort (up to 14, your dates) — full syllabus + private Demo Day — **€22,000**
  5. Demo clinic — one recorded demo, written + 60-min live review — **€450**
  6. Alumni refresher — a seat at any later Demo Day — **€180**
  Syllabus call: free. Invoice on seat confirmation, payable in 14 days. Transfer to a later cohort free up to 14 days before start; refund 100 % up to 30 days before start, 50 % until 14 days, none after (transfer still possible).
- **Process (enrol page / terms; render as hairline list, not a step grid):** book the syllabus call → short intake form (+ optional recorded demo) → seat confirmed and invoice → six weeks, 12 sessions → Demo Day with the buyer panel → written review within 5 working days.
- **People (7):** Ines Varga — founder, lead instructor (Discovery 1–2, Demo Day host); Tomasz Reiner — Discovery instructor (sessions 1–4); Amara Okafor — Demo instructor (5–8); Priya Raman — Scoping instructor (9–12); Luca Bertrand — buyer panel lead, former procurement head; Hanna Sjöberg — cohort coordinator, runs the syllabus calls; Mateo Ruiz — demo clinic reviewer and alumni lead.
- **Sessions (12):** 1 The buyer's job, not the feature list · 2 Discovery calls that map a Monday morning · 3 Pain, numbers and the person who signs · 4 Writing the discovery recap · 5 The three-scene demo · 6 Cutting the tour · 7 Live data without the risk · 8 Handling "can it also…" · 9 A proof of value that ends · 10 The scoping document · 11 Security reviews and the champion · 12 Rehearsal for Demo Day.
- **Stories (3, alumni first names + fictional unnamed employers):** (1) Noor, SE at a logistics software company — rebuilt her first demo around a dispatcher's Monday morning; three scenes instead of the full tour. (2) Felix and two colleagues, payroll software team (team-of-three seat) — one shared scoping document template that ends every proof of value with a date. (3) Sofia, account executive moving into pre-sales — used Demo Day's buyer panel to rehearse her first solo technical evaluation. No percentages or revenue claims.
- **FAQ (7):** Who is it for? · How much time per week? (3 h live + ≈2 h homework) · Do I need my own deal? (yes, a live or recent one; anonymised) · What if I miss a session? (recording + 15-min catch-up with the instructor) · Can my company pay? (invoice, VAT) · Is Demo Day required? (strongly recommended; remote panel slot possible) · Can we run it privately? (private team cohort, §fees 4).
- **A day (brand.md "day"):** the daily routine of a cohort week — Tuesday 17:00 session, Wednesday homework on your own deal, Thursday 17:00 session, Friday written feedback from the instructor.

## 9. Scroll effects & parallax (sp-scroll, unchanged files in `assets/`)
| Effect | sp class | Where | Source and its motion | Our trigger / timing / easing |
|---|---|---|---|---|
| **Parallax (required)** | `sp-parallax` on the hero `figure` (direct `img`) | H1 photo img-01 (foreground text is on the sunflower panel, **not** in the moving layer; corner tag and booking bar are siblings outside the figure) | hahow banner slides / codecademy inset photo — we turn the banner motion into a slow vertical drift of the photo inside its fixed rounded frame | `--sp-par: 8%` desktop, `--sp-par: 5%` at ≤781px (kept on mobile); layer scale 1.18 default; CSS scroll-driven, JS fallback built in |
| Parallax (second) | `sp-parallax` on H10 figure | img-13 | same | `--sp-par: 6%` |
| Reveal up + stagger | `sp-stagger` parent, `sp-reveal sp-reveal--up` children | H3 sampler cards (3), H6 instructor cards (3), H4 moment rows (4), H2 figures row (1), H7 left column (1) | codecademy card hover transform 0.35 s ease-out; hahow hover 0.3 s cubic-bezier(0.19,1,0.22,1) tok(g) — no scroll reveal on either site, so we move their card motion onto entry | `--sp-dist: 20px`, `--sp-dur: .7s`, `--sp-ease: cubic-bezier(.19,1,.22,1)`; stagger 0.12 s steps |
| Wipe on seat bars | `sp-reveal sp-reveal--wipe` on the bar wrapper (clip on the child fill) | H5 three seat bars; Cohorts & fees and Demo Day pages | hahow progress bar (filling bar = funding) | default wipe 1.1 s `cubic-bezier(.77,0,.175,1)` |
| Count | `sp-count` | H2 figures (6 / 12 / 14), H5 "11 / 14" etc. on cards (not in hero) | hahow ticking digits | default 1.2 s easeOutCubic |
| Countdown (not sp) | theme `assets/ki-countdown.js` | hero + H10 booking bars, inner booking bars | hahow setInterval digit tick | 60 s interval; static under reduced motion / `?sp-static` / editor / no JS |
| Caret blink (not sp) | CSS `@keyframes` on `.ki-caret` inside `html.sp-js:not(.sp-no-motion)` + `prefers-reduced-motion: no-preference` | hero H1 box 2, H10 box 2 | codecademy caret | 1.06 s steps(1) infinite |
- **No reveal** in the hero (H1), on forms (H9, H10 form, Contact, Waitlist), on the fee table, FAQ, legal pages, rotated cards. Position offsets only via transform ≤ 30px; no horizontal overflow. Must pass `check-parallax.mjs` (desktop + mobile ≥ 6px drift, 0 under reduced motion; ≥ 3 reveals hidden before entry) and auto-gates sp-motion scroll-to-end.

## 10. Images (16; one STYLE for all; photo)
**STYLE (identical for every image):** `High-key documentary photograph, bright natural daylight from large windows, white and pale grey modern interiors with small warm sunflower-yellow accents (a mug, a chair, a sticky note), candid unposed moment, 35mm lens at eye level, f/2.8 shallow depth of field, soft true-to-life colour, gentle contrast, clean airy composition with negative space, diverse adults aged 25–55 in smart-casual clothes, international neutral setting, no Japanese elements, no visible text, letters, numbers, logos or brand names; whiteboards, paper and screens show only abstract boxes, arrows, lines and blurred shapes.`
| id | Subject and composition | Ratio / size | Used on (no repeat within a page) | Home |
|---|---|---|---|---|
| img-01 | Sales engineer (woman, 40s) at a whiteboard, marker in hand, turning toward two seated buyers at the left edge; board covered in boxes and arrows; closed laptop on the table; subject at right third, face + board in the 60/40 focal area | 6:5, 1600 × 1334 | home H1; Thanks head | ★ |
| img-02 | Over-the-shoulder: buyer leaning back, arms crossed, while a demo tour runs on a blurred screen — the problem | 16:9, 1600 × 900 | home H2; Cohorts & fees | ★ |
| img-03 | Discovery practice: two people at a small table, one taking notes on paper with a hand-drawn flow, the other talking with hands | 16:9 1600 × 900 | home H3 card 1; Syllabus head | ★ |
| img-04 | Hands sketching three storyboard boxes on a paper pad (three-scene demo), pen, coffee cup in sunflower yellow | 16:9 | home H3 card 2; Syllabus inline; post "three-scenes" | ★ |
| img-05 | Two people reviewing a printed document with a timeline drawn (shapes only) — scoping | 16:9 | home H3 card 3; Syllabus inline | ★ |
| img-06 | Demo Day: participant presenting to a panel of three buyers in a bright studio, seen from behind the panel | 4:5, 1200 × 1500 | home H4 sticky; Demo Day head | ★ |
| img-07 | Buyer panel member asking a question, hand raised mid-sentence, notebook open | 3:2, 1500 × 1000 | home H4 inline; Demo Day sticky | ★ |
| img-08 | Portrait: Ines Varga — woman, 40s, at a window, relaxed half-smile, sunflower-yellow chair edge | 4:5 1200 × 1500 | home H6; About row | ★ |
| img-09 | Portrait: Tomasz Reiner — man, 30s, beard, by a whiteboard | 4:5 | home H6; About row | ★ |
| img-10 | Portrait: Amara Okafor — woman, 30s, holding a laptop closed against her chest | 4:5 | home H6; About row | ★ |
| img-11 | Alumna at her desk on a video call, headset, warm daylight (story 1) | 4:3 1400 × 1050 | home H7 card 1; Stories head | ★ |
| img-12 | Three colleagues around one laptop and a printed template (story 2) | 4:3 | home H7 card 2; Stories | ★ |
| img-13 | Syllabus call seen from the host's side: laptop with a blurred grid of faces, notebook, yellow mug | 6:5 1600 × 1334 | home H10; Waitlist head; Stories | ★ |
| img-14 | Whole cohort (8–10 people) around a long table in the studio, mid-discussion, wide | 16:9 1600 × 900 | About head | |
| img-15 | Studio interior at Canal Row: bright room, chairs in a U, whiteboard, plants, no people | 16:9 | Contact head; Demo Day | |
| img-16 | Desk still life: printed syllabus pages (abstract lines), pen, calendar with no numbers, sunflower sticky notes | 16:9 | Cohorts & fees head; post "cohort-07-opens" | |
All webp ≤ 300 KB, ≤ 2000px; read each one; regenerate any with text, logos, broken faces/hands or style drift. No cut-outs.

## 11. Responsive rules
- **390px first screen:** no vertical text, no absolutely positioned labels over text or photo (corner tag becomes inline chip; booking bar in normal flow below the banner); H1 boxes 2.75rem; no horizontal overflow (rotated cards scaled and contained by `overflow: clip` on their wrapper).
- **Fee table (H5, Cohorts & fees):** at ≥782px the table is **full container width** (1140), `table-layout: fixed`, column widths 30 % / 52 % / 18 %, price column `white-space: nowrap; text-align: right` and never clipped (auto-gates checks 800 and 1280). Below 782px every table becomes **stacked cards**: each row = block with item (600), description, price on its own line right-aligned; `thead` visually hidden; `data-label` not used in CSS `content` (repo rule) — labels are real `<span>`s in markup.
- Cards: 3 → 2 (≥600 <1000) → 1 column. Sticky media (H4) becomes a normal image above the moments under 1000px. Rotated cards: 1 column, rotation reduced to −2° / +2° under 600px. Header anchors collapse into the menu sheet under 1000px; CTA stays visible ≥600px.
- Booking bar: ≥1000 single row; 600–999 two rows (label+date / tiles+seat+CTA); <600 stacked.

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)
- Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, CSS + editor JS unchanged to `assets/`; `require` in functions.php. Each form is its own dynamic block via `shippress_form_slot`; **never in any first screen**; **no sp-reveal** on forms or their wrappers.
- **Contact-type slots** (`kind => contact`): (a) home H10 `#book-form` — fallback `ob_start()`-buffered literal button "Book the syllabus call" → `mailto:book@kimeru-academy.example?subject=<forms_book_subject>`; (b) Contact page after the address rows — fallback "Write to us" → `mailto:hello@kimeru-academy.example?subject=<forms_contact_subject>`. Never a link to /contact/. Recommended plugin form fields (CF7/WPForms): name, work email, company, role (select: sales engineer / solutions consultant / pre-sales lead / account executive / other), team size joining (1 / 2–3 / 4+), preferred cohort (07 / 08 / 09 / private), preferred syllabus call date, message, consent checkbox.
- **Newsletter slots** (`kind => newsletter`, `email => book@kimeru-academy.example`, label `forms_email`, submit `forms_subscribe` = "Join the waitlist", notice `forms_mail_notice`, subject `forms_mail_subject`): home H9 and the standalone **Waitlist** page (theme-meta `newsletter` → this page, not the posts list). Without plugins: required `type=email` + submit, native mailto POST carrying the address; notice "This opens your email app so you can send the request. You are not on the waitlist until we reply." MailPoet (explicit id) / Mailchimp for WP first; CF7/WPForms only via an explicit newsletter form id. Footer links to the Waitlist page (no slot).
- **Tokens** (style.css maps theme.json tokens to `--sp-form-*`):
  - Light (white / #F5F7F9 / #FFF6D6): `--sp-form-surface #FFFFFF`, `--sp-form-text #262626`, `--sp-form-border #D5D8DC` (1px; hover #8A8F96), `--sp-form-accent #0A0D1C` (submit ink), `--sp-form-on-accent #FFFFFF`, `--sp-form-focus #F5B301` (2px outline, 2px offset + 1px ink inner ring for contrast on white), `--sp-form-radius 4px` (codecademy buttons tok(d)). Inputs 48px tall, label Onest 0.875rem 600.
  - Dark (ink #0A0D1C, if a form is ever placed on the stories band/footer): surface #FFFFFF, text #262626, border transparent, accent #F5B301, on-accent #0A0D1C, focus #FFFFFF 2px; labels/notices white 85 %.
  - Error: text + 1px border #B3261E, message under field 0.8125rem; success: #0B6E4F text on #EEFCF8 (hahow mint) panel; never colour-only (icon + text).
- **i18n (five languages, semantic keys in inc/i18n/en.php, extract with `L10N_SEMANTIC=1`; local rewrite, translate dynamic block attributes too):** `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email`, `forms_contact_subject`, `forms_book_subject`, `forms_book_button`, `forms_name`, `forms_company`, `forms_role`, `forms_team_size`, `forms_cohort`, `forms_call_date`, `forms_message`, `forms_consent`, `forms_error_required`, `forms_error_email`, `forms_success`, plus `countdown_days`, `countdown_hours`, `countdown_minutes`, `countdown_sr` (screen-reader date sentence). Pass `form-runtime-check.php` in five languages and `repo-gates.sh forms`; check real CF7 at 390px and desktop on light and dark grounds (no submit).

## 13. Home acceptance checklist
- [ ] First screen at 1440: rounded inset banner (r12) — sunflower left with H1 in two ink tag boxes + caret, documentary photo right edge-to-edge; corner tag on the seam; ink booking bar with sunflower outline + glow docked 40px over the banner foot with digit tiles, seat bar and the sunflower CTA. No text on the photo; not full-bleed.
- [ ] All 6 KV checklist items visible in the first screen; img-01 shows a whiteboard of boxes/arrows and a person turning to buyers.
- [ ] Header: anchors to 6 home sections + one CTA → `#book`; all anchors land on the right block (scroll-margin-top 88px).
- [ ] Same CTA text "Book the syllabus call" in header, hero bar, H10 bar; same date/countdown in both bars.
- [ ] H3 three hahow cards with chips, ribbon on card 1, session list of 12 (two columns, not a step grid).
- [ ] H4 sticky photo works at ≥1000px; moments as hairline rows, no timeline line.
- [ ] H5 three seat bars (78.6 / 42.9 / 14.3 %), fee table full width at 800 and 1280, price column nowrap right, stacked on mobile.
- [ ] H7 dark band with two rotated cards (−6° / +4°), no horizontal overflow at 390.
- [ ] H9 newsletter slot and H10 contact slot render without plugins (email + submit; mailto button) and with CF7.
- [ ] 13 home photos, none repeated; ≥ 250 words; 4 narrative paragraphs; all facts = §8.
- [ ] Parallax ≥ 6px on img-01 desktop and mobile; 0 under reduced motion; ≥ 3 reveals hidden before entry; nothing transparent after scroll-to-end; hero has 0 `.sp-reveal`.
- [ ] Saturation ≤ 55 % (target ≤ 32 %) with `check-first-screen.py`; max font size 4.75rem; editor fonts = front end.
- [ ] 390px: no overlap, no vertical text, booking bar stacked, CTA full width.
- [ ] auto-gates `1 1` pass; `pattern_source.py` pass.

## 14. Similarity table (target ≈80 %; values from `reference-tokens.md`)
| Dimension | Reference value | Kimeru value |
|---|---|---|
| Key colour relationship | codecademy yellow #FFD300 CTA on black #000 / navy #0A0D1C tok(a) | sunflower #F5B301 on ink #0A0D1C (CTA, digits, outline, panel) |
| Grounds | hahow #FFFFFF ~45 % + #F5F7F9 ~32 % tok(a) | #FFFFFF 50 % + #F5F7F9 22 % (+ ink band 12 %) |
| Chips | hahow mint #EEFCF8, warm #FFF6EB, 4px r, 12–14px bold tok(b)(d)(f) | #EEFCF8 / #FFF6EB / #FFF6D6, r4, 0.75–0.8125rem 700 |
| Headline | codecademy 76px/91.2 in black boxes r8 tok(b)(f) | 76px (4.75rem)/1.2, 800, ink boxes r8, caret |
| Section head | hahow 24/32 600 + divider + grey caption tok(b) | 2.5rem 800 + 1×20px divider + #595959 caption (scaled for landing) |
| Card title / body / meta / price | 18/28 600 · 16/28 · 14 · 20 700 tok(b) | 1.125rem/1.556 600 · 1rem/1.75 · 0.875rem · 1.25rem 700 |
| Containers | hahow ~1140; codecademy 1248 tok(c) | content 1140; hero/book banners 1248 |
| Card grid | 3 × 360 gap 30 tok(c) | 3 × 360 gap 30 |
| Section gap | ~96px tok(c) | 96px (112 on dark band) |
| Radius | photo/card 8, banner 12, buttons 4–8, chips 4 tok(d) | cards/photos 8, banners 12, buttons 4, chips 4, tiles 4 |
| Docked card | r12, 1.5px lime outline + glow, laps photo foot tok(d) | r12, 1.5px sunflower outline + 40px glow, laps 40px |
| Countdown tiles | 28 × 28 r4 translucent white, unit word between tok(f) | 44 × 44 r4 rgba(255,255,255,.12), unit word between (bar is 112 tall) |
| Progress bar | 4px, teal, % right above tok(f) | 4px, sunflower on #EEF0F2, seats right above |
| Photo treatment | inset photo 1248 × 580 r12; thumbnails 16:9 r8 tok(e) | banner photo 624 × 520 r12 (right half); cards 16:9 r8; portraits 4:5 r8 |
| Rotated cards | about −6° / +4° tok(f) | −6° / +4°, 64px overlap |
| Rules / shadow | 1px rgba(0,0,0,.06), no shadow tok(d) | same; only the booking bar glows |
| Hover motion | 0.3 s cubic-bezier(0.19,1,0.22,1) / 0.35 s ease-out tok(g) | 0.3 s cubic-bezier(.19,1,.22,1) on links/cards/buttons |
| Entry motion | none on site (hover only) tok(g) | sp-reveal--up 0.7 s same curve, 20px; wipe on bars |
| Ticking motion | countdown 1 s setInterval tok(g) | countdown 60 s interval (minutes shown, as hahow's bar) |
| Imagery | documentary learner photo + instructor portraits tok(e) | high-key documentary SE / buyer / cohort photos + instructor portraits |
