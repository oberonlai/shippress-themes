# Akinai Cohort — Design spec (stage 1)

Theme: **Akinai Cohort** (`akinai-cohort`), plan row b50-1. A five-day buying cohort ("Review Week") for independent shop owners who still write orders off a PDF line sheet. Type **landing** (rules.landing_track): the home page is one long conversion page with an anchor menu and **one repeated CTA, "Reserve a seat"**; standard pages plus newsletter (early-access letter), privacy, terms, thanks.
Five languages: en, zh-TW, ja, fr, de. Palette energy: **vivid** (cobalt / white on ink). Font direction: **sans**. Imagery: **photo**.

Main reference: **https://findy-code.io/** (top page). Secondary: **https://diveintocode.jp/** (top page). Measurements: `brand/reference-tokens.md` (cited below as tok(a)…tok(g)). Screenshots: `brand/ref/fy-first.png`, `scroll-fy-{0,900,1800,2700,3600}.png`, `dpro-first.png`, `scroll-dpro-{0,900,1800,2700}.png`.
We borrow structure, techniques, colour relationships, measurements and the key-visual concept. We do **not** reuse any reference image, copy, icon, logo or the whole-page layout; every photo is generated for us and every sentence is ours.

---

## 1. Borrowed signature techniques (all three must be obvious at a glance — do not "soften" any of them)

### T1 — Cobalt next-step band (the one CTA, repeated)
- **Source:** findy-code.io, between chapters (`scroll-fy-1800.png`, y 547–762): a full-bleed solid cobalt strip 215 px tall, square edges, a single centred white question line and one white pill button with the cobalt circle-chevron disc. The site repeats it after each chapter with the same button wording. tok(a), tok(c), tok(d).
- **Ours:** home H4, H8, H11. Full-bleed (alignfull, 100vw), background **#0D69D2**, **height 215 px at ≥782 px** (padding 48 px 0; content vertically centred, gap 24 px), radius **0**, no gradient, no photo, no pattern.
  - Question line: Figtree 700, 1.25rem / 1.5, #FFFFFF, centred, max 2 lines (max-width 760 px).
  - Pill: **290 × 60 px**, radius 9999 px, fill #FFFFFF, label "Reserve a seat" Instrument Sans 700 1.25rem #0D69D2, circle disc 20 px #0D69D2 with a white chevron (inline SVG), disc 12 px right of label. Hover/focus: pill background #DBECFF, disc #0A52A4, 0.2 s ease-in-out (tok(g)). Focus ring 2 px #FFFFFF outline, offset 3 px (on cobalt).
  - Href: home → `#reserve`; inner pages → `/reserve/` (the Reserve a seat page).
  - Three different questions on home (copy in §4). The **button wording never changes**, sitewide.
- **Do not dilute:** never round the band corners, never tint it pale, never shrink it below 200 px on desktop, never put a second button in it, never use a different button label.
- **Mobile 390:** height auto, padding 40 px 20 px, question 1.125rem, pill full width max 320 px × 56 px.

### T2 — Line-card ticker (endless strip of white cards under the hero)
- **Source:** findy-code.io first screen (`fy-first.png`, y 700→): a row of 240 × 347 px white cards (logo top, company line, chip, salary line, outline pill link) running across the full viewport, cropped at both edges, drifting left endlessly (keyframes translate 0 → −50 %, **120 s linear infinite**, pauses on focus-within). tok(c), tok(e), tok(g).
- **Ours:** home H2 "Lines on the rail", starting **directly under the booking bar so its top 110–140 px is visible in the 1440 × 900 first screen**. Six original line cards + the `aria-hidden="true"` clone group required by `sp-marquee`.
  - Card: **240 × 347 px**, #FFFFFF, radius **4 px**, no border, shadow `0 16px 14px 0 rgba(201,210,220,.2)` (tok(d)), gap **8 px** (tok(c)), padding 0 0 16 px.
  - Inside: photo **240 × 140** (top corners 4 px, object-fit cover, one product close-up per card, img-05…img-10) → padding 16 px: maker name Figtree 700 0.9375rem #1B2025 → line name Figtree 400 0.875rem #636B71 → category chip (pill, height 22 px, #DBECFF fill, #0A52A4 0.75rem 700) → **three term rows** (not a `<table>`; three paragraphs/flex rows split by a 1 px dotted #C5CDD1 rule: "Minimum" / "Lead time" / "Margin at RRP", label 0.75rem #636B71 left, value Instrument Sans 700 0.9375rem #1B2025 right) → outline pill "Read this line" (height 32, radius 9999, 1 px #0D69D2, label 0.8125rem 700 #0D69D2, 14 px circle-chevron disc) linking to `#how`.
  - Motion: `sp-marquee` on the strip wrapper. Theme CSS overrides only the duration and pause (inside the same `prefers-reduced-motion: no-preference` guard and `html:not(.sp-no-motion)`): `.ak-ticker.sp-marquee > * { animation-duration: 120s; }` and `.ak-ticker.sp-marquee:hover > *, .ak-ticker.sp-marquee:focus-within > * { animation-play-state: paused; }`. Do not change sp-scroll files. Cards carry **no** sp-reveal.
  - Reduced motion / `?sp-static`: the strip is static; the first group stays at x 0 and is cropped at the right viewport edge (`overflow: clip`); the clone is hidden by sp-marquee CSS behaviour — make sure the second group does not cause horizontal page overflow (scrollWidth == innerWidth).
  - Mobile 390: same cards at the same size (240 × 347), still running, still cropped at both edges.
- **Do not dilute:** keep cards white on the #F4F4F5 ground with the soft shadow, keep 4 px radius and 8 px gaps (cards nearly touch), keep the strip full-bleed and edge-cropped, keep it moving slowly (never <90 s per loop, never a carousel with arrows or dots).

### T3 — Reading wheel (ring + six satellite discs + two cobalt-headed panels)
- **Source:** findy-code.io mid page (diagram block, tok(f)): a centre ring ~320 px with six white 72 px discs at hexagon positions, flanked by two titled panels whose header is a solid cobalt bar (280 × 48) and whose three rows are split by dotted rules; each panel is joined to the ring by a 1 px cobalt line ending in a 6 px dot. Parts fade in when the block enters (IntersectionObserver).
- **Ours:** home H5 "How a line is read". Three-column grid in the 1200 container: left panel 280 px · wheel 440 px · right panel 280 px, column gap 100 px; the connectors cross the gaps.
  - Ring: inline SVG (PHP image/SVG helper allowed), outer diameter **320 px**, stroke **28 px** #0D69D2, one **60° arc** at the lower right painted with the accent gradient #F9C8B8 → #F6A5C0 (the only place besides the hero halo where the gradient appears). Hub inside the ring: Instrument Sans 700 1.5rem #0D69D2 "One line", caption 0.8125rem #636B71 "six questions, one order".
  - Six satellites: **72 px** white discs, shadow as T2 cards, 1 px #DBECFF ring, a 28 px cobalt line icon inside (own SVG: thread spool, coin, percentage, stack, clock, shop front). Labels are **HTML paragraphs** (editable, translatable), Figtree 700 0.8125rem #1B2025, placed outside each disc (below for the lower three, above for the upper three). Hexagon positions on a 380 px circle around the ring centre (0°, 60°, … 300°, starting at top). Order clockwise from top: **Cloth, Cost, Margin, Minimum, Lead time, Fit with shop**.
  - Panels: 280 px wide, white, radius 4 px, shadow as T2. Header bar **280 × 48** solid #0D69D2, Figtree 700 1rem #FFFFFF, padding 0 20 px. Three rows, 56 px each, padding 0 20 px, Figtree 500 0.9375rem #1B2025, split by **1 px dotted #C5CDD1** rules. Left panel "What the sheet tells you": Wholesale price and RRP · Minimum order and pack size · Delivery window. Right panel "What the rail tells you": Hand and weight of the cloth · Finish, seams and care · How it sits beside what you already stock.
  - Connectors: 1 px #0D69D2 horizontal line from panel edge to the ring edge with a **6 px #0D69D2 dot** at the ring end (CSS pseudo-element with `content: ""` only — no text in `content`).
  - Under the diagram: one paragraph (≈60 words, centred, max 720 px) on how the six questions are asked in the same order for every line.
  - Motion: wrapper `sp-stagger`; the two panels `sp-reveal sp-reveal--up`; the six satellite groups `sp-reveal sp-reveal--up`; ring and hub are **not** hidden (always visible).
  - Mobile 390: ring 240 px with hub, satellites become a **3 × 2 grid** of discs + labels under the ring (no absolute positioning), then the two panels stacked full width, connectors hidden.
- **Do not dilute:** keep the solid cobalt panel headers, the dotted rows, the single gradient arc and the 1 px line + 6 px dot connectors; never replace the wheel with a numbered list or a six-step grid.

### Supporting details (not counted as signatures, but required)
- **Section tab with notch** (tok(f), `scroll-fy-1800.png` top): above every home H2 a small cobalt tab — pill-ish rectangle radius 4 px, padding 6 px 16 px, Figtree 700 0.875rem #FFFFFF on #0D69D2, with an 8 px downward triangle notch centred under it (CSS border triangle, `content: ""`). Text examples: "Who it's for", "How a line is read", "The week", "Take home", "Fees & dates", "The letter".
- **Laurel badges** (tok(f)): two badges in the hero, each 230 px wide: laurel branch SVG left and right (own drawing, cobalt 1.5 px strokes, 24 × 64 px), caption 0.75rem 700 #0D69D2 above a 2.5rem Instrument Sans 700 #0D69D2 numeral + 1rem unit. Badge 1: caption "Days in the room", numeral "5", unit "days". Badge 2: caption "Seats per week", numeral "12", unit "seats". Facts only, never claims.
- **Pale-cobalt marker** (secondary, `scroll-dpro-900.png` yellow marker → ours pale cobalt): key phrases in H7 and inner page intros: `background: linear-gradient(transparent 58%, #DBECFF 58%)`, font-weight 700. Max 2 per section.
- **Tiny cobalt caps label over a bold title** (secondary): inner-page section labels, Figtree 700 0.75rem, letter-spacing .08em, uppercase (Latin only), #0D69D2, 8 px above a 1.5rem 700 title.

### Continuation into inner pages (each technique on ≥4 inner pages)
| Technique | Inner pages |
|---|---|
| T1 cobalt band | About, The week, How a line is read, Fees & dates, Leads, Shop stories, FAQ (7) — always the last block before the footer; the question changes per page, the button never |
| T2 line-card ticker | The week ("Lines on the rail in Week 14"), How a line is read ("Lines read last season"), Shop stories ("Lines these shops ordered"), Fees & dates (directly under the page head) (4) — same card spec, 4–6 cards, 120 s |
| T3 reading wheel | How a line is read (full size, each satellite expanded into a section below), The week (wheel with each satellite tagged by its day: Mon Cloth, Tue Cost, Wed Margin + Minimum, Thu Lead time + Fit), Leads (each satellite labelled with the lead who reads it), About (compact wheel, 260 px ring, no panels, "the six questions we have asked since 2019") (4) |
| Split page head (hero fingerprint) | every inner page except legal/thanks: text left, photo flush right 50 %, **420 px tall**, `sp-parallax` `--sp-par: 6%`; Fees, The week and Reserve add the booking bar under the head |

---

## 2. Key visual concept

### (1) Reference first screen — concept, story, signature motion
- **What it draws** (`fy-first.png`): a pale grey #F4F4F5 field under a white 54 px header. Top-left, a huge cobalt two-line headline (68 px / 700), a grey lead, a row of eight pill role chips, a big cobalt pill CTA with a circle chevron, two laurel stat badges and a tiny legal note. At the right, one glossy cobalt **3D ribbon ring** with a peach-pink sheen, bleeding off the top edge, with a blurred faint copy of the ring lower in the centre. Under all of it, a full-width **row of white company cards** already entering the first screen.
- **Story:** "your experience, to the next stage" — one person's career, read and analysed, then matched with many waiting companies. The looped ribbon is the link between a person and a company; the endless card row says the options are many and keep coming.
- **Signature motion:** the card row drifts left for ever (120 s linear); the CTA disc darkens on hover (0.2 s); below the fold the diagram fades in.

### (2) Our translation — same composition, same motion idea, same picture role, this industry
- **Scene:** a bright, high-key studio ("the Rail Room"). An independent shop owner stands beside a **sample rail** — linen shirts, a knit, printed cloth swatches clipped to hangers — holding a printed line sheet in one hand and feeling a cloth sample with the other. Over the rail hangs a **long cobalt satin ribbon tied in a loose loop**, its top running out of frame at the top edge — the descendant of Findy's ring (same colour, same looped shape, same top-edge bleed, real object in a real photograph because IMAGERY = photo).
- **Story:** "Stop ordering off a PDF. Read the line on the rail, with eleven other owners, then write the order." The person is the reader; the ribbon is the thread between a shop and a line; the endless strip under the hero is the lines waiting to be read.
- **Motion:** the strip of **line cards** drifts left for ever at 120 s (sp-marquee); the hero photo drifts slower than the text (sp-parallax 6 %); the CTA disc darkens 0.2 s on hover. Hero text never reveals.
- **Composition is fixed by the plan** (split-photo-right / beside-photo / booking-bar): the reference already has text left and the object right, so we keep that and turn the object into a flush-right photograph; the booking bar takes the place of Findy's legal note line and sits between the hero and the strip.

### (3) KV checklist (all six must be implemented in the first screen and visible at 1440 × 900 without scrolling; at 390 items 1–5 are in the first 1.5 screens)
| # | Reference element | Our equivalent | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Cobalt 68 px / 700 headline, top-left, two-line, tight tracking | H1 "Read the line, then write the order." 4.25rem Instrument Sans 700, #0D69D2, lh 1.17, −0.02em | left column, x 120, top y ≈ 104 (48 px under the header) | none (no reveal in the hero) | — |
| 2 | Glossy cobalt ribbon ring bleeding off the top-right | Photo: owner beside a sample rail with a cobalt satin ribbon loop running off the top edge | right 50 %, flush to the right viewport edge, full hero height, radius 0 | `sp-parallax`, `--sp-par: 6%` (mobile 4 %) | **img-01** |
| 3 | Pill role chips row under the lead | Shop-type chips: Boutique · Homeware · Stationery · Apothecary · Café retail · Gift | under the lead, gap 8 px | none | — |
| 4 | Big cobalt pill CTA with circle chevron (320 × 60) | "Reserve a seat" pill 320 × 60, #0D69D2, white label, white 20 px disc with cobalt chevron → `#reserve` | under the chips | disc #DBECFF→#FFFFFF, pill #0D69D2→#0A52A4, 0.2 s ease-in-out | — |
| 5 | Two laurel stat badges | Laurel badges "5 days" / "12 seats" (facts) | under the CTA, x 120 and x 374 | none | — |
| 6 | Full-width row of white cards entering the first screen | Line-card ticker (T2) under the booking bar; top 110–140 px of the cards visible | full-bleed, y ≈ 760–900 at 1440 × 900 | `sp-marquee` 120 s linear, pause on hover/focus | **img-05 … img-10** |
Plus (not a checklist item): the faint blurred ring copy → a **halo**: a CSS conic/radial gradient ring (#F9C8B8 → #F6A5C0 → #DBECFF, 360 × 360, ring thickness 40 px, `filter: blur(18px)`, opacity .45) placed behind the booking bar at x ≈ 560–920, partly hidden behind the bar; decorative, `aria-hidden`, part of the hero section's background (pseudo-element with `content: ""`), never over text. Hidden at <782 px.

Do not reduce this to "a person in a shop": the rail, the cloth, the printed sheet in hand and the **cobalt ribbon loop out of the top edge** must all be in img-01, and the strip of white line cards must start inside the first screen.

---

## 3. First-screen composition

**hero_composition: split-photo-right · hero_text: beside-photo · hero_footer: booking-bar · hero_fingerprint: split-photo-right/beside-photo/booking-bar**

- **split-photo-right:** the hero section (alignfull, background #F4F4F5) is a two-column layout: text column left, photo column right. The photo column is **exactly 50 % of the viewport width, flush to the right viewport edge (no right margin, no radius, no border, no shadow)**, full hero height. At 1440: photo x 720–1440, 720 × 632 px, `object-fit: cover`, `object-position: 38% 50%` (keeps owner + rail + ribbon loop in frame). The photo is a `figure > img` inside a Group with class `sp-parallax` (`--sp-par: 6%`); the group clips (`overflow: clip`).
- **beside-photo:** all hero text lives in the left column, beside — never on — the photo. Left column starts at x 120 (container left edge), max width 560 px, right padding 40 px to the photo; vertically: top padding 48 px under the header, bottom padding 40 px. Order: H1 (3 lines at 1440) → 20 px → lead (Figtree 500 1.25rem / 1.5, #1B2025, ≤2 lines, 46 words max: "A five-day buying cohort for independent shop owners. Twelve owners, one sample rail, six questions for every line — and on Friday you write the order you came to write.") → 20 px → chips row (height 26, pill, #FFFFFF fill, #0D69D2 0.875rem 700 label, 1 px #DBECFF border, gap 8 px, wraps to 2 lines at most) → 28 px → CTA pill 320 × 60 → 24 px → laurel badges row (gap 24 px). No text, label, badge or chip may overlap the photo.
- **booking-bar:** directly under the two hero columns (no gap), centred in the 1200 px container, **height 72 px**, background #FFFFFF, radius 4 px, shadow as T2 cards, sitting on the grey ground. Five cells, left → right, separated by 1 px #C5CDD1 vertical hairlines (inset 16 px top/bottom): **Next review week** "Week 14 · 8–12 Feb 2027" · **Seats per week** "12" · **Fee per seat** "€1,450" · **Where** "The Rail Room, Northbridge" · last cell **solid #0D69D2, width 240 px, "Reserve a seat →"** Instrument Sans 700 1.125rem #FFFFFF, links to `#reserve` (right corners 4 px). Each cell: label Figtree 700 0.75rem #636B71 above, value Instrument Sans 700 1.0625rem #1B2025, padding 0 24 px. The bar is **links/text only — no form, no input, no table element**. The photo column ends at the bar's top edge; the bar overlaps nothing.
- Then the ticker (T2) begins 24 px below the bar. Vertical budget at 1440 × 900: header 0–56, hero 56–688, bar 688–760, ticker cards from 784 (116 px visible). If the hero text measures taller, reduce the H1 to `clamp(3rem, 4.2vw + 0.5rem, 4.25rem)` before cutting content; the ticker must stay partly visible.
- **Header** (above the hero, sticky, 56 px, #FFFFFF, 1 px #E6E9EC bottom line, tok(c) 54 px): wordmark left (own SVG ring-with-gap glyph 22 px #0D69D2 + "Akinai Cohort" Instrument Sans 700 1.125rem #1B2025); anchor menu right (Figtree 700 0.8125rem #1B2025, gap 28 px): Who it's for · How a line is read · The week · Fees & dates · The letter; language switcher (0.8125rem, globe icon + code); header button "Reserve a seat" **radius 4 px**, 132 × 34, #0D69D2, white 0.8125rem 700 (tok(d) 80 × 33 r4, widened for the label). One menu only. Mobile: wordmark + button + "Menu" toggle opening the same menu as an overlay (0.3 s transform, tok(g)).
- **Saturated share of the first screen** (scripts/check-first-screen.py): cobalt H1 + CTA pill + booking cell + header button + chips text + ribbon in the photo ≈ **18–22 %** (limit **55 %**, vivid row). Ground stays #F4F4F5; do not add cobalt fills to raise it, do not grey the H1 to lower it.
- **Mobile 390 (no vertical text, no absolutely positioned labels in the first screen):** single column: header 56 → text block (padding 24 px 20 px): H1 2.5rem / 1.15, lead 1.0625rem, chips wrap (max 3 rows), CTA full width 56 px, badges side by side (each 160 px, numeral 2rem) → photo full width, 4:3, still `sp-parallax` with `--sp-par: 4%` → booking bar as a 2 × 2 grid of cells (hairlines horizontal + vertical) with the cobalt "Reserve a seat" cell full width under it (56 px) → ticker. Everything is in normal flow.

---

## 4. Home blocks (order fixed; landing page with anchors)

| # | id (anchor) | Block | Purpose | Layout | Photos | Copy weight | Motion |
|---|---|---|---|---|---|---|---|
| H1 | — | Hero (split-photo-right) + booking bar | promise + the one action + next date | §3 | img-01 | H1 7 words, lead 30–46 words | parallax 6 % |
| H2 | `lines` | Lines on the rail (T2 ticker) | the lines waiting to be read; the "many options" story | full-bleed strip, 6 cards + clone; a one-line caption above at container left: tab "Lines on the rail" + Figtree 0.9375rem #636B71 "Six of the lines on the rail for Week 14. Every one is read with the same six questions." | img-05, 06, 07, 08, 09, 10 (one per card) | per card: maker, line, chip, 3 terms | sp-marquee 120 s |
| H3 | `who` | Who the week is for | three kinds of owner; 3 white cards that nearly touch | tab + H2 centred ("For owners who buy alone"); 3 cards 1200 container, **gap 4 px** (tok(c)), each 397 px, r4, shadow; photo top 397 × 240 (img), padding 32 px: title Figtree 700 1.25rem #0D69D2 centred, body 0.9375rem / 1.75 #1B2025 3–4 lines | img-02, img-03, img-04 | intro 1 sentence + 3 × 45 words | sp-stagger + sp-reveal--up on cards |
| H4 | — | T1 band #1 | CTA | §1 T1 | — | "Writing next season's order from a PDF again?" | sp-reveal--up on the inner group |
| H5 | `how` | How a line is read (T3 wheel) | the method | §1 T3; tab + H2 "Six questions for every line" | — | H2 + 60-word paragraph + panel rows | sp-stagger + sp-reveal--up on panels/satellites |
| H6 | `week` | The week (five days) | what happens Mon–Fri | tab + H2 "Five days, one order"; **five columns in one row** (5 × 232, gap 10 px), white cards r4 shadow, padding 24 px: day caps "MON" Figtree 700 0.75rem #0D69D2 ls .08em → Instrument Sans 700 1.25rem title → 3 lines 0.9375rem → bottom row "09:30–16:30" 0.8125rem #636B71 above a 1 px dotted rule. Above the row a single 1 px #0D69D2 horizontal line with five 6 px dots aligned to card centres (horizontal, never vertical). Mobile: one column, the line hidden | — | intro 40 words + 5 × 30 words | sp-stagger + sp-reveal--up on cards |
| H7 | `take-home` | What you take home (half-and-half) | outcome + proof via shop stories | alignfull band #E3F3FA (secondary pale-blue band): left 50 % text (padding 72 px 64 px 72 px 120 px), right 50 % **photo flush right, 560 px tall, no radius** — tab "Take home", 1.75rem 700 #1B2025 title "You leave with an order, and the reasons for it." with marker on "the reasons for it", 2 paragraphs (≈110 words), then three story rows (shop name 700 #0D69D2, town, one sentence; 1 px #C5CDD1 rules) linking to `/stories/` | img-11 (parallax 10 %) | ≈150 words | photo `sp-parallax --sp-par:10%`; text sp-reveal--up |
| H8 | — | T1 band #2 | CTA | §1 T1 | — | "Want the rail, the people and the week?" | sp-reveal--up |
| H9 | `reserve` | Reserve a seat (fees & dates) | the single conversion block | tab + H2 "Fees & dates" → wide room photo 1200 × 420, r4 (img-12) → two columns (gap 64): left "Review weeks in 2027" four date rows (week, dates, "12 seats", status) / right "Every seat includes" six bullet rows with a cobalt check SVG → **fee table full container width** (§8, 6 rows) → one centred CTA pill 320 × 60 "Reserve a seat" → `/reserve/` → FAQ chips row (6 pill chips, white, #0D69D2 label) each opening a `core/details` answer below | img-12 | 120 words + table + 6 FAQ (≤50 words each) | **none** on table/FAQ; date rows none |
| H10 | `letter` | The order-week letter (early access) | waitlist / newsletter | grey ground; two columns: left tab "The letter" + 1.75rem title "Seat dates before anyone else" + 70 words (what each issue holds, cadence: once a month, unsubscribe any time); right white card r4 padding 32 with **newsletter slot** (§12) + photo strip on top of the card 100 % × 160 (img-16) | img-16 | 70 words + form | **none** (no reveal on forms) |
| H11 | — | T1 band #3 | final CTA | §1 T1 | — | "One seat, five days, one order you can stand behind." | sp-reveal--up |
| — | — | Footer | facts, pages, legal | ink #1B2025, 4 columns (brand + address; hours; pages: About, The week, How a line is read, Fees & dates, Leads, Shop stories, FAQ, Contact, Newsletter, Journal; legal: Privacy, Terms), white / #B9C2CA text 0.875rem, links underline on hover, bottom row © 2026 Akinai Cohort + language switcher | — | — | none |

**Home photo positions: 12** (img-01, 02, 03, 04, 05, 06, 07, 08, 09, 10, 11, 12) + img-16 in H10 = **13 distinct images, none repeated** (the marquee clone group is the mechanical duplicate required by sp-marquee and is `aria-hidden`). ≥8 ✔.
**Home English copy ≥ 250 words and ≥3 narrative paragraphs:** H3 intro + cards, H5 paragraph, H6 intro, H7 two paragraphs, H9 intro (total ≈ 650 words).

### Draft narrative copy (rewrite freely, keep the facts)
- H5: "Every line on the rail gets the same six questions, in the same order: the cloth, the cost, the margin, the minimum, the lead time, and whether it fits the shop you already have. The sheet answers half of them. The rail answers the rest. When both halves agree, the line goes on the order."
- H7 p1: "Most owners arrive with a folder of PDF line sheets and a feeling. On Friday afternoon you leave with a written order, a short note on each line you bought, and a shorter note on each line you left for next season."
- H7 p2: "Twelve owners read the same rail in the same week, so you hear how a stationer and a café owner read the same pack size. The leads keep the questions in order; the decisions stay yours."

### Comparison with recent homes (structure must not repeat)
| Theme | Home order | First block after hero | CTA device | Ours differs because |
|---|---|---|---|---|
| Henshu Studio | header+rail → hero split (solid panel, logo row) → studio note → case 1 → ruled shelf → flat-plan strip → parallax press band → case 2 → case 3 → commission → letter | studio note (text) | one commission block near the end | we open with a moving card strip, repeat a solid full-bleed CTA band three times, and have a ring diagram; no case-study sequence |
| Enshu Academy | full-bleed hero + tick strip + booking bar → drill-day stage → scenarios masonry → ghost band → facilitators → cohorts → private → journal → letter/contact | drill-day stage (dark photo window) | booking bar + reserve page | our hero is split with the photo flush right (not full-bleed), light grey/cobalt not dark, no masonry, no ghost type, no facilitator row on home |
| Shokan Studio | hero → numbers → method → findings → proof → thirty → band → pricing → faq → request | numbers | single band before pricing | our first block is the line-card ticker; three identical bands; method is a wheel, not a list |
| Kikaku Office | hero → story → ninety days → day → keeps → fees → journal → close | story | close block | no story-first opening, no journal on home; days shown as five horizontal columns; fees merged with dates and FAQ into one reserve block |
Ours: hero split + booking bar → **ticker** → three near-touching cards → **band** → **wheel** → five day columns → half-and-half pale band → **band** → reserve (fees, dates, FAQ chips) → letter → **band**. No other recent home has a moving card strip in the first screen or a thrice-repeated full-bleed solid band.

---

## 5. Inner pages (12 pages + Journal list + 1 post)

Header menu stays the home anchor menu (on inner pages the anchors point to `/#who` etc.); every inner page is linked from the footer; Reserve a seat is the header button. Each inner page opens with the **split page head** (H1 3rem Instrument Sans 700 #0D69D2 + 1-sentence lead left, photo flush right 50 %, 420 px, `sp-parallax --sp-par:6%`; mobile: text then 4:3 photo). Images never repeat within one page.

| Page | Slug | Key content | Techniques | Images | Form |
|---|---|---|---|---|---|
| About | about | founded 2019 by Ines Albrecht after 14 years as a buyer for a regional department store; why a cohort and not a course ("owners buy better beside other owners"); the Rail Room (2nd floor, 18 Tannery Row, Northbridge; one 9 m sample rail, one long table, 12 chairs); four house rules (one rail, one order of questions, nobody sells to you in the room, the order is yours); 13 weeks run since 2019 | head, compact T3 wheel, T1 | head img-12; img-15 | — |
| The week | the-week | a **day** in the Review Week (daily routine): doors 09:15, morning read 09:30–12:30, lunch 12:30–13:15, afternoon rail 13:15–16:00, 30-minute order desk 16:00–16:30; the five days as five sections (Mon Cloth & make, Tue Cost & price, Wed Margin & minimum, Thu Lead time & fit, Fri Write the order) each with who leads it and what you write down; what to bring (your PDF line sheets, last season's sell-through, your open-to-buy figure); booking bar under the head | head + bar, T3 (days), T2, T1 | head img-15; img-14, img-16 | — |
| How a line is read | how-a-line-is-read | full T3 wheel, then six sections (one per question: what the sheet says, what the rail says, the one sentence you write); worked example of one fictional line "Kettle & Loom — spring shirting" through all six | head, T3 full, T2, T1 | head img-11; img-05, img-13 | — |
| Fees & dates | fees | **fee table** (6 rows, §8, full width); the four 2027 Review Weeks; what every seat includes; payment (invoice, 14 days), seat hold (5 working days), cancellation (full refund to 21 days before; free transfer to another week up to 7 days before); booking bar under the head | head + bar, T2, T1 | head img-03; ticker img-05…10 | — |
| Reserve a seat | reserve | the booking page: pick a week, number of seats (1–2 per shop), what we need (name, shop name, town, shop type, email, phone, the week, how many line sheets you will bring), what happens next (seat held 5 working days, invoice, line pack posted 10 days before); booking bar under the head | head + bar | head img-16; img-02 | **contact slot (booking)** + mailto fallback "Write to reserve a seat" |
| Leads | leads | 7 people (§8) as rows (not a 4-person grid): photo or monogram 120 px circle left, name 1.25rem 700, role, 60-word background, which wheel question they read; wheel labelled with lead names on top | head, T3, T1 | head img-13; img-14 (Priya), img-15 (group row) | — |
| Shop stories | stories | 3 stories (§8): shop, town, type, what they brought, what they changed, quote; each as a split row (text / photo flush right on alternating sides inside the container) | head, T2 (4 cards: img-05…08), T1 | head img-17; story rows img-04, img-09, img-10 | — |
| FAQ | faq | 12 questions in `core/details` (2 columns at ≥1024), grouped: Before the week, During the week, Money, After the week | head, T1 | head img-02 | — |
| Contact | contact | address, studio hours, phone, three emails (hello@, seats@, press@akinai-cohort.example), directions (tram 3 to Tannery Row, 4 minutes on foot), accessibility (step-free entrance, lift, hearing loop); plain address card (no map image) | head | head img-17 | **contact slot** + mailto fallback "Write to us" |
| Newsletter | newsletter | standalone "The order-week letter" page: what each issue holds (one line read with the six questions, next week's seat dates first, one note from the order desk), monthly on the first Tuesday, sample issue outline, privacy line | head | head img-16 | **newsletter slot** |
| Privacy | privacy-policy | plain legal text, 1-column 720 px | — | — | — |
| Terms | terms | booking terms (same numbers as Fees) | — | — | — |
| Thanks | thanks | "Thank you — check your email app" + links back to Fees and The week | — | img-16 small | — |
| Journal | journal | posts list (role `posts`, empty content), rows: date, category chip, title, 2-line excerpt | — | — | — |
| Post | review-week-dates-2027 | "Review Week dates for February to September 2027", category **Review weeks**, tags **review-week**, **line-sheets**; featured img-15 | T1 at foot | img-15 | — |

theme-meta `pages`: home, about, news (→ Journal), article (→ the post), category (Review weeks), tag (review-week), newsletter (→ Newsletter page, standalone), contact (→ Contact). Reachable pages ≥9 ✔. Templates: `tag.html` copied from archive.

---

## 6. Colour (reference hexes kept — tok(a))

The row suggested #1D4ED8; the instruction is to keep the reference's codes for ≈80 % similarity, and Findy's #0D69D2 is already a vivid cobalt in the row's palette family, so we **use the reference hexes unchanged**. (stage-a.md listed #1D4ED8 / #F4F5F7 / #0F172A; this spec supersedes it.)

| Role | Hex | Share (home) | Source / note |
|---|---|---|---|
| **Primary cobalt** (H1/H2, bands, CTA pill, header button, booking cell, ring, panel headers, icons) | **#0D69D2** | ≈17 % | tok(a) #0D69D2. White on it 5.29:1 ✔; on #F4F4F5 4.81:1 ✔ |
| Cobalt deep (hover, chip text on pale) | #0A52A4 | <1 % | tok(a); on #DBECFF 6.33:1 ✔ |
| Cobalt mid (secondary hover) | #155AA8 | <1 % | tok(a) |
| Page grey (ground) | #F4F4F5 | ≈34 % | tok(a) |
| White (cards, header, booking bar) | #FFFFFF | ≈38 % | tok(a) |
| Ink (text, footer ground) | #1B2025 | ≈6 % | tok(a); 14.9:1 on grey |
| Mid text (captions, labels) | #636B71 | small | tok(a); 4.93:1 on grey ✔ |
| Hairline / dotted rules | #C5CDD1 | small | tok(a) |
| Pale cobalt (chips, marker, disc rings) | #DBECFF | ≈1 % | tok(a). Never put #0D69D2 small text on it (4.4:1) — use #0A52A4 |
| Pale-blue band (H7, inner split rows) | #E3F3FA | ≈4 % | secondary tok(a) sky 10 % tint |
| Accent gradient | #F9C8B8 → #F6A5C0 | ≤2 % | tok(a) "pink/peach gradient inside the ring": only the wheel arc and the hero halo |
| Footer text on ink | #FFFFFF / #B9C2CA; links on ink #7FB2EE (7.4:1) | — | derived |
| Header bottom line | #E6E9EC | — | derived from hairline, lighter |

- No orange (secondary's CTA orange is not used), no beige/cream.
- **First-screen saturated share ≤55 %** (vivid); expected ≈18–22 %.
- Recent primaries avoided: Henshu red #C9101A, Enshu amber #D8A24A — cobalt is distinct.
- theme.json palette slugs: `primary` #0D69D2, `primary-deep` #0A52A4, `primary-mid` #155AA8, `ground` #F4F4F5, `base` #FFFFFF, `ink` #1B2025, `muted` #636B71, `line` #C5CDD1, `pale` #DBECFF, `sky` #E3F3FA, `peach` #F9C8B8, `pink` #F6A5C0.

---

## 7. Type (font_direction: sans)

- **Latin display/headings:** **Instrument Sans** (variable woff2, wght 400–700; 700 used for H1/H2, 600 for small titles). **Latin body:** **Figtree** (variable woff2, wght 400–700; 400 body, 500 lead, 700 labels/nav). Both OFL, self-hosted in `assets/fonts/`, declared in theme.json `settings.typography.fontFamilies[].fontFace` (editor iframe and front end load the same files; not only `wp_enqueue`/`@font-face`); listed in theme-meta `fonts[].files` with license + `licenseFile`; family names in readme.txt.
- **CJK (sans = CJK gothic (hei), never Mincho):** headings **Noto Sans TC** (zh-TW subset woff2) and **Noto Sans JP** (ja subset woff2), bundled and declared via theme.json fontFace; use the Hokuto/Hada subset workaround (the zh subset script is broken). Body stacks use system CJK sans and must **not** contain the bundled Noto families. style.css has `:lang(` rules → copy `shared/inc/editor-lang.php` unchanged to `inc/editor-lang.php` and `require_once` it (check-editor-fonts.mjs must pass in en and zh-TW).
- **Stacks:**
  - display en/fr/de: `"Instrument Sans", "Segoe UI", system-ui, -apple-system, sans-serif`
  - body en/fr/de: `"Figtree", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif`
  - `:root:lang(zh*)` display: `"Instrument Sans", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`; body: `"Figtree", "PingFang TC", "Microsoft JhengHei", sans-serif`
  - `:root:lang(ja)` display: `"Instrument Sans", "Noto Sans JP", "Hiragino Sans", "Yu Gothic", sans-serif`; body: `"Figtree", "Hiragino Sans", "Yu Gothic", "Meiryo", sans-serif`
- **Scale** (16 px root; source token in brackets):
  | Use | Size / weight / line-height / tracking |
  |---|---|
  | Hero H1 (theme.json `display`, the largest size) | **4.25rem** / Instrument Sans 700 / 1.17 / −0.02em, #0D69D2 [tok(b) 68 px / 700 / 79.6 / −1.36 px] ≥4.25rem ✔; 1280: `clamp(3rem, 4.2vw + .5rem, 4.25rem)`; 390: 2.5rem |
  | Section H2 | 2.5rem / 700 / 1.25 / +0.04em, #0D69D2, centred [tok(b) 40 / 700 / 50 / +1.6 px]; 390: 1.75rem |
  | Inner page H1 | 3rem / 700 / 1.17 / −0.02em; 390: 2.125rem |
  | Block title (H7, inner section) | 1.75rem / 700 / 1.4, #1B2025 |
  | Card title | 1.25rem / Figtree 700 / 1.5, #0D69D2 |
  | Band question | 1.25rem / Figtree 700 / 1.5, #FFFFFF [tok(b) 16 px strip label, raised for a single line] |
  | Lead | 1.25rem / Figtree 500 / 1.5 [tok(b) 20 / 500 / 30] |
  | CTA label | 1.25rem / Instrument Sans 700 [tok(b) 20 / 700] |
  | Body | 1rem / Figtree 400 / 1.75 [tok(b) 14 px / ~1.7, raised to 16 px] |
  | Small / card body | 0.9375rem / 400 / 1.7 |
  | Labels, chips, tab | 0.75–0.875rem / Figtree 700 / 1.3 |
  | Nav | 0.8125rem / Figtree 700 [tok(b) 12 / 700] |
  | Numerals (badges, fees) | Instrument Sans 700, `font-variant-numeric: tabular-nums` |
- zh-TW / ja: heading sizes ×0.75 (H1 3.2rem), body line-height 1.85, no uppercase, no letter-spacing on CJK (H2 tracking 0.02em max); fr/de `hyphens: auto` on body and card text. No italic anywhere.

---

## 8. Fixed facts (brand.md must match; identical on home, inner pages and in all five languages)

- **Name / what:** Akinai Cohort — a five-day buying cohort ("Review Week") for independent shop owners.
- **Place:** **The Rail Room, 2nd floor, 18 Tannery Row, Northbridge** (fictional). Tram 3 to Tannery Row, 4 minutes on foot. Step-free entrance, lift, hearing loop.
- **Founded:** **2019** by **Ines Albrecht**. **13** Review Weeks run since 2019; the next is **Week 14**.
- **Format:** **12 seats** per week, **5 days** (Mon–Fri), max **2 seats per shop**, **6 questions** for every line, one 9 m sample rail.
- **Review Weeks 2027:** Week 14 **8–12 Feb 2027** · Week 15 **12–16 Apr 2027** · Week 16 **14–18 Jun 2027** · Week 17 **20–24 Sep 2027** (all Monday–Friday).
- **Hours:** studio office **Mon–Fri 09:00–17:30**; Review Week days doors 09:15, **09:30–16:30** (lunch 12:30–13:15, order desk 16:00–16:30); Line Clinic **Tuesdays 14:00–17:30** online; closed weekends and public holidays.
- **Contact:** hello@akinai-cohort.example · seats@akinai-cohort.example · press@akinai-cohort.example · phone +00 20 5550 148 (fictional format).
- **Fees (excl. VAT), 6 items:**
  | Item | Price |
  |---|---|
  | Review Week seat — five days, one person, lunches and the printed line pack | €1,450 |
  | Second seat from the same shop, same week | €980 |
  | Line Clinic — one half-day online, bring one PDF line sheet | €240 |
  | Order-sheet markup — we read your draft order and return notes within 48 hours | €180 |
  | Private rail day — your team and your lines at the Rail Room, up to 6 people | €2,600 |
  | After-season call — 45 minutes, 8–10 weeks after your goods land | €90 |
- **Booking terms:** seat held **5 working days**; invoice payable in **14 days**; full refund up to **21 days** before the week; free transfer to another week up to **7 days** before; line pack posted **10 days** before.
- **Every seat includes (6):** five days in the Rail Room · the printed line pack · lunches · a seat at the Friday order desk · the six-question worksheet for every line · one Order-sheet markup after the week.
- **Process (5):** 1 Reserve a seat → 2 send your PDF line sheets and last season's sell-through two weeks before → 3 the Review Week → 4 Friday order desk (draft order read with a lead) → 5 after-season call.
- **The five days:** Mon Cloth & make · Tue Cost & price · Wed Margin & minimum · Thu Lead time & fit · Fri Write the order.
- **People (7):**
  1. **Ines Albrecht** — founder, lead reader; reads *Fit with shop*. Former department-store buyer (14 years).
  2. **Tomas Reyes** — cloth and make; reads *Cloth*. Trained as a pattern cutter.
  3. **Priya Raman** — cost and price; reads *Cost*. Former retail finance controller.
  4. **Amara Okafor** — margin and the shop floor; reads *Margin*. Runs a homeware shop four days a week.
  5. **Johan Lindqvist** — minimums and wholesale terms; reads *Minimum*. Former wholesale agent.
  6. **Mei Lin Ho** — lead times and deliveries; reads *Lead time*. Former logistics planner.
  7. **Lucas Moreau** — studio and rail keeper; bookings and the line pack.
- **Shop stories (3, fictional shops, no numeric results claimed):**
  1. **Hollis Paper Co.**, stationery, Wexley — came with eleven PDF line sheets, left with one order across six lines and a written reason for each line that waited.
  2. **Marlow Apothecary**, soaps and candles, Saltmere — tested two soap lines on the rail; split one large delivery into two smaller drops.
  3. **Field House Homeware**, two owners, Brackenfield — two seats, one week; agreed on one stoneware line instead of three.
- **Ticker lines (6, fictional makers):** Kettle & Loom — spring shirting (Clothing; Min 12 units; Lead 8 weeks; Margin 2.2×) · Ashgrove Stoneware — table mugs (Homeware; 24; 6 weeks; 2.4×) · Paperhouse Mills — dot-grid notebooks (Stationery; 30; 4 weeks; 2.5×) · Sel & Sage — bar soaps (Apothecary; 48; 5 weeks; 2.6×) · Leafward — loose-leaf tea tins (Café retail; 20; 3 weeks; 2.3×) · Northknit — lambswool scarves (Clothing; 10; 10 weeks; 2.1×). "Margin at RRP" is the maker's stated RRP ÷ wholesale, shown as the sheet's own figure, not a promise.
- No guarantees, no invented statistics, awards, press, real people or real brands.

---

## 9. Scroll effects & parallax (max 3 effect types per page: marquee, reveal(+stagger), parallax)

| Effect | sp-* class | Where | Source site and its behaviour | Our values |
|---|---|---|---|---|
| Endless card strip | `sp-marquee` on `.ak-ticker` (clone group `aria-hidden`) | home H2; The week, How a line is read, Shop stories, Fees | findy-code.io job cards: CSS keyframes translate 0 → −50 %, **120 s, linear, infinite**, pause on focus-within (tok(g)) | duration overridden to **120 s** linear infinite; pause on `:hover`/`:focus-within`; no reveal on children |
| Fade-up on enter | `sp-reveal sp-reveal--up` (+ `sp-stagger` on the parent) | H3 cards, H5 panels + satellites, H6 day cards, H7 text group, band inner groups (H4/H8/H11), inner-page sections | findy-code.io diagram parts / step cards: IntersectionObserver, opacity 0 → 1, ≈0.5–0.6 s, ease / ease-out, children ≈0.1 s apart (tok(g)) | `--sp-dur: .6s`, `--sp-ease: cubic-bezier(0,0,.58,1)` (ease-out), `--sp-dist: 24px` (≤30 px), stagger step = sp-scroll default 0.12 s |
| Parallax | `sp-parallax` (Group around `figure > img`) | **home H1 hero photo** (img-01, `--sp-par: 6%`; 390: 4 %), **home H7 half photo** (img-11, `--sp-par: 10%`; 390: 6 %), every inner split head (6 %) | reference motion counterpart: Findy's ring sits still while the card strip slides; DPro's flush-right half photo. We give the photo a slower vertical drift than the text so the ribbon "hangs" while the page moves | front text never inside the moving layer; group `overflow: clip`; reduced-motion / `?sp-static` / editor = no movement; check-parallax.mjs ≥6 px shift desktop and mobile |
- **No reveal** on: the hero (H1 and booking bar), the ticker cards, the fee table, FAQ, any form or form wrapper (H10, Reserve, Contact, Newsletter), legal text, footer.
- Button/link colour transitions 0.2 s ease-in-out (theme CSS, not sp-scroll).
- No custom scroll listeners, no GSAP/AOS/Lenis/jQuery. Hidden states only from `html.sp-js` selectors; no-JS shows everything.

---

## 10. Images (17; one STYLE for all; Grok via `scripts/grok-image.sh`, one at a time, each checked with Read)

**Imagery: photo** (stage-a IMAGERY = photo).
**STYLE:** `high-key documentary photography, bright daylight from a large window, clean white and pale grey surroundings, soft blue-grey colour grade with a few cobalt blue objects, shallow depth of field, natural unposed mid-task moments, diverse adults aged 30–60, international neutral modern retail and studio settings, no text, no logos, no brands, no readable writing on paper or tags`

Rules: no text/logos (line sheets and tags must be blank or illegible), no Japanese elements, no cut-outs, ≤300 KB, ≤2000 px, webp. Regenerate if faces/hands break or the grade drifts.

| # | File | Subject / composition | Ratio | Used on (no repeat within a page) | Home |
|---|---|---|---|---|---|
| img-01 | hero-rail.webp | a woman shop owner (~45) standing beside a white sample rail of linen shirts and printed cloth swatches on hangers, holding a printed sheet (blank) in one hand, feeling a cloth sample with the other; a long **cobalt satin ribbon tied in a loose loop over the rail**, its top running out of the top edge; subject on the left third facing left toward the text; white walls, window light | 8:7 (1600 × 1400) | home H1 | ★ |
| img-02 | owner-boutique.webp | boutique owner (man, ~35) folding a knit at a pale wood counter | 4:3 | home H3 card 1; Reserve a seat; FAQ head | ★ |
| img-03 | owner-homeware.webp | homeware owner (woman, ~55) lifting a stoneware bowl to window light | 4:3 | home H3 card 2; Fees head | ★ |
| img-04 | owner-stationery.webp | stationery / apothecary owner (woman, ~40) at a shelf of notebooks and soap bars, writing on a clipboard | 4:3 | home H3 card 3; Shop stories | ★ |
| img-05 | line-shirting.webp | close-up: linen shirt collars on hangers with a blank swatch card | 12:7 (1200 × 700) | home ticker card 1; How a line is read | ★ |
| img-06 | line-mugs.webp | close-up: stacked stoneware mugs with glaze test tiles | 12:7 | home ticker card 2; inner tickers | ★ |
| img-07 | line-notebooks.webp | close-up: notebooks and paper samples fanned on white | 12:7 | home ticker card 3; inner tickers | ★ |
| img-08 | line-soaps.webp | close-up: bar soaps and amber bottles on a white tray | 12:7 | home ticker card 4; inner tickers | ★ |
| img-09 | line-tea.webp | close-up: tea tins and sample pouches, one cobalt tin | 12:7 | home ticker card 5; Shop stories | ★ |
| img-10 | line-scarves.webp | close-up: folded lambswool scarves with blank yarn tags | 12:7 | home ticker card 6; Shop stories | ★ |
| img-11 | two-owners-sheet.webp | two owners at a long white table comparing a printed sheet (blank) against a cloth sample, closed laptop | 3:2 | home H7 (parallax); How a line is read head | ★ |
| img-12 | rail-room.webp | the Rail Room empty: long white table, 12 chairs, 9 m sample rail, big windows, one cobalt chair cushion | 21:9 (2000 × 857) | home H9; About head | ★ |
| img-13 | lead-cloth.webp | a lead (man, ~55) weighing a cloth sample on a small scale, tape measure | 3:2 | Leads head; How a line is read | — |
| img-14 | lead-cost.webp | a lead (woman, ~40) with a calculator and swatch cards at a desk (no screen text) | 3:2 | The week; Leads (Priya) | — |
| img-15 | group-rail.webp | five–six participants around the rail, mid-discussion, one pointing at a hanger | 3:2 | The week head; About; Leads; post featured | — |
| img-16 | order-hands.webp | hands writing an order on a clipboard next to cloth swatches and a cobalt pen | 3:2 | home H10; Reserve head; Newsletter head; The week; Thanks | ★ |
| img-17 | shop-after.webp | a small bright independent shop interior with a tidy table of goods, owner in the background | 3:2 | Shop stories head; Contact head | — |
Home uses 13 (★). Total 17 (within 12–18). Within any page no image appears twice (inner tickers never repeat a file used elsewhere on the same page: How a line is read uses img-05 in a section → its ticker uses img-06…10; Shop stories uses img-09/10 in story rows → its ticker uses img-05…08).

---

## 11. Responsive rules

- **390 px first screen:** no vertical text, no absolutely positioned labels/chips/badges, nothing overlapping the photo or other text (auto-gates checks). The hero is normal flow (§3).
- **Price/fee table at ≥782 px (800 and 1280):** full container width (100 % of the 1200 / content box, never a narrow centred column), two columns: item (left, wraps) and price (**right-aligned, `white-space: nowrap`, min-width 7rem, tabular numerals**), row padding 18 px 0, 1 px #C5CDD1 row rules, header row Figtree 700 0.8125rem #636B71. Nothing cut, no horizontal scroll.
- **Every table on mobile (<782 px) stacks:** each row becomes a block (item on top, price under it, left-aligned, 1.125rem 700 #0D69D2); `thead` visually hidden; no horizontal scrolling table.
- Booking bar: ≥1024 five cells in one row; 782–1023 cells wrap 3 + 2 with the cobalt cell full width; <782 2 × 2 + full-width cobalt cell.
- Ticker: same card size everywhere; never causes page overflow (`overflow: clip` on the wrapper; `html, body { overflow-x: clip }`).
- H3 cards: ≥1024 3 across (gap 4 px); 782–1023 3 across smaller photo; <782 stacked, gap 12 px.
- H6 days: ≥1200 five across; 782–1199 horizontal 3 + 2; <782 one column (horizontal line hidden).
- H7: <782 photo goes under the text, full width 4:3 (parallax 6 %).
- T3 wheel: <960 mobile variant (§1 T3).
- T1 band: <782 §1 T1 mobile.
- Header: <960 menu toggle.
- 390 and 1280: `scrollWidth == innerWidth`.

---

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)

- Read `pipeline/assets/forms/README.md`. Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, its CSS and editor JS unchanged to `assets/`; `require` from functions.php. Each form is its own block via `shippress_form_slot` (a small PHP island inside literal block markup; no PHP block builders). **Never in the first screen** (the booking bar is links only). **No sp-reveal** on any form or its wrapper. No fake forms, no mail/subscription backend, no hard plugin dependency, no import-time plugin detection.
- **Contact page:** `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`; `$fallback` = `ob_start()`-buffered literal button "Write to us" (class `wp-element-button`) → `mailto:hello@akinai-cohort.example?subject=<forms_contact_subject>`.
- **Reserve a seat page (booking):** same slot, fallback "Write to reserve a seat" → `mailto:seats@akinai-cohort.example?subject=<forms_reserve_subject>`. Fallbacks keep their class and href, never link to /contact/. With CF7/WPForms the plugin form renders (first published CF7, then WPForms). Recommended fields for site owners: name, shop name, town, shop type (select: Boutique, Homeware, Stationery, Apothecary, Café retail, Gift, Other), email (required), phone, Review Week (select: Week 14…17), seats (1–2), number of line sheets, message, consent checkbox (required).
- **Newsletter page** (standalone, not an alias of the posts list) and **home H10**: `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'seats@akinai-cohort.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )` (use the theme's real translation helper). Without plugins: a required `type=email` field + submit, native mailto POST carrying the entered address, and the visible notice "This opens your email app to send the request. You are not on the list until we reply." MailPoet (explicit id via `shippress_form_id`) / Mailchimp for WP first; CF7/WPForms only via an explicit newsletter form id. **Footer:** a link to the Newsletter page (no second slot).
- **Tokens** (style.css maps theme.json tokens to `--sp-form-*`; scoped to plugin classes and `.sp-newsletter-fallback`, no global input/form selectors):
  - **Light ground (default — every form sits on #FFFFFF cards over #F4F4F5):** `--sp-form-surface: #FFFFFF` (card) / `#F4F4F5` (fields inside the white card), `--sp-form-text: #1B2025`, `--sp-form-border: #C5CDD1`, `--sp-form-accent: var(--wp--preset--color--primary)` #0D69D2, `--sp-form-on-accent: #FFFFFF`, `--sp-form-focus: #0D69D2` (2 px outline, 3 px offset, tok(d)), `--sp-form-radius: 4px` (fields, tok(d)); submit button radius 9999 px (pill, as the CTA).
  - **Dark ground (cobalt band or ink footer, if a site owner places a form there):** surface rgba(255,255,255,.08) on ink #1B2025 / #FFFFFF on cobalt, text #FFFFFF (on ink) / #1B2025 (fields on cobalt), border rgba(255,255,255,.4), accent #FFFFFF, on-accent #0D69D2, focus #FFFFFF.
  - Inputs 48 px tall, 1rem Figtree, label Figtree 700 0.8125rem above the field, placeholder #636B71; textarea min 140 px; select with own chevron; checkbox/radio 20 px, `accent-color: #0D69D2`. Submit: #0D69D2 pill, Instrument Sans 700 1rem, 52 px, hover #0A52A4 (0.2 s). Error: #B3261E text + border, message under the field 0.875rem (dark ground #FFB4AB). Success: #0A52A4 text on #DBECFF (dark ground #FFFFFF on rgba(255,255,255,.12)). Test input, textarea, select, checkbox/radio, submit, focus, error/success on light and dark grounds at 390 px and desktop (real CF7, no submission).
- **i18n (all five languages; semantic keys in inc/i18n/en.php first; extract with `L10N_SEMANTIC=1`; translate dynamic block attributes too):** `forms_email` ("Your email"), `forms_subscribe` ("Send the request"), `forms_mail_notice`, `forms_mail_subject` ("Join The order-week letter"), `contact_email` ("Write to us"), `forms_contact_subject` ("Question for Akinai Cohort"), `forms_reserve_label` ("Write to reserve a seat"), `forms_reserve_subject` ("Seat request — Review Week"), `forms_name`, `forms_shop`, `forms_town`, `forms_shop_type`, `forms_phone`, `forms_week`, `forms_seats`, `forms_sheets`, `forms_message`, `forms_consent`, `forms_error_required`, `forms_error_email`, `forms_success`. Localised, not literal. Pass `form-runtime-check.php` in five languages and `repo-gates.sh forms`.

---

## 13. Home acceptance checklist

1. Sticky 56 px white header, one anchor menu, language switcher, 4 px-radius cobalt "Reserve a seat" button.
2. Hero is **split-photo-right / beside-photo / booking-bar**: text left from x 120, img-01 flush right at exactly 50 % width, no radius, full hero height; nothing overlaps the photo; not full-bleed with overlaid text.
3. H1 4.25rem Instrument Sans 700 #0D69D2 −0.02em; lead; 6 shop-type chips; 320 × 60 pill with circle disc; two laurel badges (5 days / 12 seats).
4. img-01 visibly shows owner + sample rail + cloth swatches + a cobalt ribbon loop leaving the top edge.
5. Booking bar 72 px, five cells with hairlines, cobalt "Reserve a seat →" cell; links/text only.
6. Ticker cards (240 × 347, r4, gap 8, soft shadow) visible inside the 1440 × 900 first screen, moving at 120 s/loop with `?sp-motion`, pausing on hover; static and overflow-free with `?sp-static`.
7. Three T1 bands (H4, H8, H11): 215 px, #0D69D2 full-bleed, square, white 290 × 60 pill, identical button label.
8. T3 wheel: 320 px ring with one peach-pink arc, six 72 px discs with HTML labels, two panels with 280 × 48 cobalt headers and dotted rows, 1 px connectors + 6 px dots; mobile variant without absolute labels.
9. H3 three cards nearly touching (gap 4 px); H6 five day columns in one row (no vertical timeline); H7 pale-blue band with flush-right photo (parallax 10 %).
10. H9 fee table full width at 800 and 1280, price column nowrap right-aligned; stacked on 390; same six prices as §8 and the Fees page.
11. H10 newsletter slot works without plugins (required email + submit + notice); no reveal on it.
12. ≥8 photos on home (13), no duplicate on the page, none with text/logos.
13. Section tabs with notch above every H2; ≤2 marker highlights per section.
14. First-screen saturated share ≤55 % (check-first-screen.py); H1/H2 contrast ≥4.5:1.
15. check-parallax.mjs passes (hero + H7 ≥6 px desktop and mobile; 0 with reduced motion); reveal: ≥3 hidden before entry, all visible after scrolling to the bottom; no reveal in the hero.
16. auto-gates.mjs `… en … 1 1` pass=false → fix until pass (390/1280 overflow, tables, mobile first-screen overlap, images, lang).
17. Fonts identical in editor and front end (check-editor-fonts.mjs en + zh-TW); theme.json max size 4.25rem.
18. ≥250 English words on home, ≥3 narrative paragraphs; facts match §8.

---

## 14. Similarity table (target ≈80 %; values from `reference-tokens.md`)

| Dimension | Reference value (token) | Akinai Cohort value |
|---|---|---|
| Primary colour | #0D69D2 (tok(a)) | #0D69D2 (same) |
| Hover / deep | #155AA8 / #0A52A4 (tok(a)) | #155AA8 / #0A52A4 (same) |
| Page ground | #F4F4F5, ~45 % (tok(a)) | #F4F4F5, ≈34 % |
| Ink / mid / hairline | #1B2025 / #636B71 / #C5CDD1 (tok(a)) | same |
| Pale blue | #DBECFF (tok(a)) | #DBECFF; plus secondary band #E3F3FA |
| Accent | pink/peach gradient in the ring only (tok(a)) | #F9C8B8 → #F6A5C0 on the wheel arc + hero halo only, ≤2 % |
| First-screen saturation | ≈12 % (tok(a)) | ≈18–22 % (limit 55 %) |
| H1 | 68 px / 700 / 1.17 / −0.02em, cobalt (tok(b)) | 4.25rem (68 px) / 700 / 1.17 / −0.02em, cobalt |
| H2 | 40 px / 700 / 50 px / +1.6 px (tok(b)) | 2.5rem / 700 / 1.25 / +0.04em |
| Lead | 20 / 500 / 30 (tok(b)) | 1.25rem / 500 / 1.5 |
| CTA label | 20 / 700 (tok(b)) | 1.25rem / 700 |
| Nav | 12 / 700 (tok(b)) | 0.8125rem / 700 |
| Body | 14 px / ~1.7 (tok(b)) | 16 px / 1.75 (readability) |
| Family | Noto Sans JP, sans (tok(b)) | Instrument Sans + Figtree, CJK Noto Sans TC/JP (sans) |
| Container | 1200, text from x 120 at 1440 (tok(c)) | same |
| Header | 54 px white (tok(c)) | 56 px white |
| CTA band | 215 px, padding 48, full-bleed (tok(c)) | 215 px, padding 48, full-bleed |
| Card strip | 240 × 347, gap 8, edge-cropped (tok(c)) | 240 × 347, gap 8, edge-cropped |
| Three-up cards | ~280 wide, gap 4 (tok(c)) | 397 wide (1200 container), gap 4 |
| Card radius / shadow | 4 px, 0 16 14 rgba(201,210,220,.2) (tok(d)) | same |
| Pill CTA | 320 × 60 hero, 290 × 60 on cobalt, r9999 (tok(d)) | same |
| Header button | 80 × 33, r4 (tok(d)) | 132 × 34, r4 |
| Focus | 2 px cobalt, 3 px offset (tok(d)) | same |
| Chips | pill 26 px, cobalt 14/700, gap 8 (tok(f)) | pill 26 px, #0D69D2 0.875rem 700, gap 8 |
| Laurel badges | 2, 40 px numeral, caption above (tok(f)) | 2, 2.5rem numeral, caption above |
| Diagram | ring 320, six 72 px discs, 280 × 48 cobalt headers, dotted rows, 1 px line + 6 px dot (tok(f)) | same |
| Hero object | 3D cobalt ribbon ring right, bleeding off top (tok(e)) | photo, cobalt ribbon loop leaving the top edge, right 50 % |
| Photo treatment | secondary: 3:2, no mask, flush-right half 50 % × 472 (tok(e)) | hero 50 % flush right no mask; H7 50 % × 560 flush right, no radius |
| Marquee | 120 s linear infinite, pause on focus (tok(g)) | 120 s linear infinite, pause on hover/focus |
| Reveal | IO fade-in ~0.5–0.6 s, ease-out (tok(g)) | sp-reveal--up 0.6 s ease-out, 24 px |
| Button transitions | 0.2 s ease-in-out (tok(g)) | 0.2 s ease-in-out |
| Drawer | 0.3 s transform (tok(g)) | 0.3 s transform (mobile menu) |
| Parallax | none on Findy (still ring vs moving strip) | hero 6 %, H7 10 % (required addition) |
| Imagery | rendered 3D + UI mock-ups; secondary photos | photos only, one STYLE, own generated |
