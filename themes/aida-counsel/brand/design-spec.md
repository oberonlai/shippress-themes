# Aida Counsel — Design spec (stage 1)

Row b53-3 · type **business** (category business-services; track personal-brand; page_structure narrative-problem-method-proof; WooCommerce compatible, not required) · archetype **split-screen** · hero photo-left-text-right · nav **split** · font_direction **serif** (Fraunces / Nunito Sans; CJK Noto Serif TC / Noto Serif JP, Ming/Mincho) · palette_energy **quiet** (grape-mouse mauve on near-black) · **IMAGERY: photo** (low-key, grained, desaturated documentary stills).
Reference: https://www.details.co.jp/ (brand-strategy firm: near-black grain field, huge light humanist caps with small connector words, full-width hairline section bands with a big light word left and a tiny label + category stack right, 2:1 low-key photo panels inset 18px with docked caption cards). Secondary: https://ekkyoinc.jp/ (case library only: uneven-width photo tiles with the caption *below* — title, grey client line).
Screens in `brand/ref/`, measurements in `brand/reference-tokens.md`, cited as `tok(a)…tok(g)`. Facts in §8 are binding for the home page, every inner page and all five languages (en, zh-TW, ja, fr, de). Photographs, copy, names and logos are our own; no reference photograph, text, logo or page layout is copied.

---

## 1. Borrowed signature techniques (all three must be obvious at a glance; do not "soften" any of them)

### T1. Mixed-scale stacked caps (details.co.jp first screen, `ref/details-first.png`, tok(b))
- **Source:** "DETAILS IS / A BRAND / FIRM" — three stacked lines of light (300) humanist flared caps at ~140px, line-height ≈1.0, left-aligned at x 80; the connector words "IS" and "A" drop to ≈45 % of the caps size **on the same baseline** as the big word, so each line reads as one big word + one small word. Grey #A0A0A0 on near-black, nothing else near it.
- **Ours (home H1, right column, beside the photo):** four lines of **Fraunces 300 caps** (`font-variation-settings: "opsz" 144, "SOFT" 0, "WONK" 0`), display size 5rem (80px) at 1440, line-height 1.0, letter-spacing −0.01em, colour #A79EA4:
  `ENTER` <small>the</small> / `ROOM` <small>with a</small> / `MANDATE,` / <small>not a</small> `REDLINE`
  Connector words are `<span class="ac-small">` at **0.45em**, Fraunces 300 caps, `vertical-align: baseline` (no superscript lift), 0.12em gap either side. Each line is its own `<span class="ac-line">` block (for the load motion, §9).
- **Where else:** H5 argument statement (3 lines, 4rem), every inner page head (3.5rem, 2–3 lines; §1 continuation), 404 ("PAGE <small>not</small> FOUND").
- **Must not soften:** caps only, weight 300, connector words *small on the same baseline* (not a second line, not italics, not a colour change); ≥4.5rem on desktop in the hero (here 5rem); grey-on-near-black, no box, no underline, no accent colour in the headline.

### T2. Full-width hairline band head (details.co.jp "Projects" band, `ref/details-900.png`, tok(b)(c)(f))
- **Source:** a band **137px tall between two 1px full-width hairlines (#333)**; a big light mixed-case word ("Projects", ~72px, light) at x 80; a small label (18px/700, ls 1.8px) right-aligned at x ≈1360 on the same band. Under it an "intro row" (75px above/below): one sentence left, and a **tiny right-aligned five-line category stack** (11px, 15px pitch).
- **Ours:** `ac/band-head` pattern — rules 1px #4A3F48 from x 18 to x 1422 (page margin 18, tok(c)); band height 137px; big word Fraunces 300 **4.5rem** (72px) mixed case, x 80, vertically centred; right label Fraunces 600 1.125rem ls .1em, right edge x 1360. Intro row: padding 75px 0; sentence Fraunces 300 1.375rem/1.6 #A79EA4 max 34em at x 80; at right a 5-line stack Nunito Sans 0.6875rem (11px) / line-height 15px, right-aligned, #A79EA4 80 %.
- **Where (home):** H2 "Problem", H3 "Method", H4 "Casebook", H6 "Engagements" (4 bands). On every inner page each main section starts with this band.
- **Must not soften:** both hairlines run the **full page width** (not the container); big word ≥4.5rem light; the tiny 5-line stack is present on every band that has an intro row; no background fill in the band.

### T3. Casebook tiles with the caption below (ekkyoinc.jp Projects library, `ref/ekkyo-900.png`, tok(e))
- **Source:** a grid of **uneven-width** photo tiles in one row (≈525 / 246 / 525 pattern), radius 14, equal heights, 40px row gap; caption **beneath** the photo, not on it: title 16px/700, client line 14px grey; no card ground, no border.
- **Ours (home H4b + Casebook + Notes archive + Method + About):** container 1360 (x 40→1400, ekkyo margin); tiles **525 / 246 / 525**, gap 32, height 358 (both 525 tiles crop 3:2-ish, the 246 tile crops portrait), **radius 14**; caption 20px under the photo: title Fraunces 400 1.125rem/1.45 #D8D0D5; client line Nunito Sans 0.875rem #8E848B ("Head of Legal, logistics group · 2025"); then a **thin long arrow** (SVG 40 × 8, 1px stroke #A79EA4) under the client line (details card arrow). Whole tile is one link.
- **Supporting (not counted): docked caption card** (details photo panels, `ref/details-1800.png`, `ref/details-3000.png`, tok(e)): a #1A1619 card 290px wide, r4, docked inside the bottom-right of a photo (30px from the photo's right edge, bottom flush −30px), head (11px micro category + Fraunces caps 1.5rem 400 name) / 1px rule #3A3238 / 3-line Nunito 0.9375rem/2.0 body / thin arrow at lower right. Used on the home featured case panel (H4a), the H5 coach portrait, the Casebook page head and the Prep-call page head.
- **Must not soften:** widths visibly uneven (a narrow tile between two wide ones); caption **below** the photo (never overlaid); radius 14 on these tiles only (other photos are square-cornered, as on details).

### Continuation into inner pages (each technique on ≥4 inner pages)
| Inner page | T1 mixed-scale caps | T2 hairline band head | T3 casebook tiles (caption below) | docked card (support) |
|---|---|---|---|---|
| About | ✔ page head "ONE <small>coach,</small> SEVEN <small>people</small>" | ✔ "Practice", "People" | ✔ 3 portraits as tiles 525/246/525 with name + role below | — |
| Method | ✔ "MANDATE, <small>then</small> TABLE, <small>then</small> CLOSE" | ✔ one band per phase | ✔ "Seen in" row per phase → cases | — |
| Casebook | ✔ "FOUR <small>rooms,</small> FOUR <small>mandates</small>" | ✔ one band per case | ✔ all 4 cases as tiles (2 rows) | ✔ head panel |
| Engagements & fees | ✔ "WHAT <small>you</small> ENGAGE" | ✔ "Engagements", "Terms" | ✔ 3 tiles: Mandate session / Table rehearsal / Deal coaching | — |
| Prep call | ✔ "FORTY-FIVE <small>minutes</small>" | ✔ "Before", "On the call" | — | ✔ head panel |
| Notes (archive, category, tag) | ✔ "NOTES <small>from the</small> TABLE" | ✔ archive band | ✔ post list rendered as uneven tiles (query loop, 3 per row) | — |
| FAQ / Letters / Contact | ✔ small head (3rem) | ✔ | — | — |

**Inner page head pattern (`ac/page-head`):** a smaller version of the hero split — height 480 at 1440, photo left 40 % (x 18→594, inset 18, square corners, `sp-parallax` 6 %), right column with the micro line + T1 caps 3.5rem (zh/ja 2.625rem) + one-sentence lede; bottom hairline full width. Mobile: photo 3:2 then text, in flow.

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** details.co.jp opens on a **black field of drifting film grain** that slowly resolves into a dark mineral texture on the right half; on the left, three stacked lines of **light flared caps with small connector words** state who they are ("DETAILS is a BRAND FIRM"), a one-line Mincho subline underneath; the header is a thin 70px bar with a centred, widely spaced nav and "Contact [+]" right. Scroll down: a **hairline-ruled "Projects" band** and big **low-key photographs with docked caption cards**. Story: *quiet confidence — the detail, measured and made visible, is the product.* Signature motion: the grain resolves while the headline lines **rise out of a mask** (translateY 100 % → 0, 1.2s ease-out-expo, staggered per line); cards fade (.4s linear) and rise (1.6s expo).

**(2) Our translation (negotiation coach for in-house counsel; same composition — dark grained image field beside stacked light caps with small connectors, a thin header with "[+]" CTA; same motion — lines rise, the image field moves slowly, a ruled element appears in sequence; same image type — low-key, grained, desaturated photograph).** The mineral grain becomes **a low-key grained photograph of a marked-up contract under one lamp** — the redline the counsel usually walks in with — filling the left 52 % (split-photo-left, not full-bleed). The caps statement says what the practice changes: **ENTER the ROOM with a MANDATE, not a REDLINE.** The details "Projects" hairline band becomes, at the hero's foot, a **1px timeline of the three stages of a negotiation — Mandate · Table · Close** — whose dots light one after another, the way the details lines rise one after another. Story: *you already have the perfect document; what you lack is agreed authority. Get the mandate first, then go to the table, then close — and book one 45-minute prep call to start.* The single CTA "Book a prep call [+]" sits where details puts "Contact [+]".

**(3) KV checklist (all in the home first screen at 1440 × 900, all visible; image ids from §10)**
| # | Reference element | Our counterpart | Position (1440 × 900) | Motion | Image |
|---|---|---|---|---|---|
| 1 | Grain/noise black field, resolving texture (right half on ref) | Low-key grained photo of a marked contract under a single lamp, mauve-black shadows, one highlight on the paper | left: x 18→750, y 88→882 (inset 18, square corners) | `sp-parallax` on the figure, `--sp-par: 8%` (mobile 5 %) — slow drift = the ref's slow resolve | img-01 |
| 2 | Stacked mixed-scale light caps with small connector words | "ENTER the / ROOM with a / MANDATE, / not a REDLINE" Fraunces 300 caps 5rem, connectors 0.45em | right column x 822→1382, y 176→496 | each `.ac-line` rises 28px + fades on load (opacity .4s linear, transform 1.2s cubic-bezier(.16,1,.3,1), +0.12s per line) — theme CSS, **not** sp-reveal | — |
| 3 | Mincho subline under the headline | Micro line above + 2-line Nunito lede below + text link "How the method works →" | micro y 140; lede y 528→584; link y 612 | fades with line 4 (+0.5s) | — |
| 4 | Hairline "Projects" band with tiny right label | **Timeline**: 1px mauve line across the right column with 3 stops Mandate · Table · Close, label + 1-line note under each | x 822→1382, y 738→850 | line grows scaleX 0→1 (1.2s expo, origin left, starts 0.6s); dots light brass in sequence 0.9 / 1.3 / 1.7s | — |
| 5 | 70px header, hairline, centred spaced nav, "Contact [+]" | Split nav: wordmark left, centred caps nav ls .2em, language switch + "Book a prep call [+]" right | y 0→70 | none (hover only, 0.4s expo) | — |
| 6 | Docked caption card on a low-key photo (first scroll on ref) | A small docked card on the photo's bottom-right: "Case file · SaaS renewal" + 2 lines + arrow → Casebook | x 430→720, y 690→852 (inside the photo, 30px from its right edge) | none (static; it sits outside the moving layer) | on img-01 |

---

## 3. First-screen composition

**hero_composition: split-photo-left · hero_text: beside-photo · hero_footer: timeline · hero_fingerprint: split-photo-left/beside-photo/timeline**
- **split-photo-left** — the hero is a 2-column grid `52fr 48fr` inside the 18px page margin (details tok(c)): the photo occupies the **whole left column at full hero height**, inset 18px (x 18→750, y 88→882), square corners, `object-fit: cover`, focal point 55 % 45 % (lamp highlight and the marked clause must both be in the crop). It is **not** full-bleed, and the photo does not run under the text column.
- **beside-photo** — all text (micro line, T1 caps, lede, link, timeline) sits on the #1F1A1E ground of the right column; **no headline or text over the photograph** (only the small docked case card from KV #6, which is a card with its own ground inside the photo frame, ≥782px only).
- **timeline** — the hero ends with the horizontal 3-stop timeline at the foot of the right column, aligned so its baseline meets the photo's bottom edge (y ≈850); a full-width 1px #4A3F48 hairline closes the hero at y 900 (start of the H2 band's top rule). It is horizontal (never a vertical timeline).

**Layout at 1440 × 900 (header included):**
- **Header y 0→70** (`ac/header`, details tok(b)(c)): ground #1F1A1E, 1px #4A3F48 bottom hairline, padding 0 18px. Left: wordmark "AIDA COUNSEL" Fraunces 400 1rem caps ls .05em #D8D0D5. Centre (absolute centre of the bar, flex): nav Nunito Sans 0.8125rem 600 caps ls .2em #A79EA4, gap 48: Method · Casebook · Engagements · About · Notes. Right: language switch (EN / zh-TW / ja / FR / DE, native-script labels come from the language files, 0.75rem) then "Book a prep call" Nunito 0.875rem 600 #D8D0D5 + an 18 × 18 square "+" box (#6B5B68 ground, #F1ECEF plus, r2) 10px after it → `/prep-call/`. Sticky (`position: sticky; top: 0`), same ground.
- **Hero y 70→900:** padding 18px. Left photo as above (`figure.sp-parallax`, direct `img`).
- **Right column** x 750→1422, padding 0 40px 0 72px (text x 822→1382):
  - y 140: micro line Nunito 0.6875rem 700 caps ls .2em #8E848B "NEGOTIATION COACHING FOR IN-HOUSE COUNSEL · SINCE 2016".
  - y 176→496: H1 (T1), 4 lines × 80px.
  - y 528: lede Nunito Sans 1rem/1.85 ls .05em #A79EA4, max 30em, 2–3 lines: "We coach in-house lawyers to agree their authority with the business before the meeting — so you defend a mandate at the table, not a document."
  - y 612: text link "How the method works →" Nunito 0.875rem 600 #D8D0D5, 1px underline offset 6px → `#method` (not a second CTA).
  - y 738→850: **timeline** (`ac/timeline`): 1px line #6B5B68 full column width at y 760; three stops at 0 %, 50 %, 100 % (last label right-aligned): dot 9 × 9 round **#B59F7C** (brass) on the line; under each, label Fraunces 400 1.25rem #D8D0D5 ("01 Mandate", "02 Table", "03 Close" — numbers 0.6875rem Nunito 700 #8E848B before the word) and a note Nunito 0.75rem/1.6 #8E848B: "agreed with the business, ten days out" · "two to three rounds, coach on call" · "signature, then a written debrief".
- **Docked case card (KV #6, support technique):** 290 × 162 at x 430→720, y 690→852, #1A1619 ground, r4, padding 20 24: micro "CASE FILE · SAAS RENEWAL" 0.6875rem ls .12em #8E848B / Fraunces caps 1.125rem "THE RENEWAL" / 1px #3A3238 rule / Nunito 0.8125rem/1.8 "Two rounds, one walk-away line agreed in advance." / 40px arrow right → `/casebook/#renewal`. Hidden under 782px (moves into H4 instead — no absolute labels on mobile).
- **First-screen saturation (quiet row, limit min(30 %, reference ≈0 %) → target ≤8 %):** all grounds and texts are below 25 % chroma; brass dots + "+" box ≈0.3 %; photo graded mauve-grey. Verify `scripts/check-first-screen.py <shot-1440> --max 8`.

**Mobile 390 × 844 (no vertical text, no absolutely positioned labels over text or photo):** header 60 (wordmark + "Menu" button; CTA inside the menu sheet and in the hero). Hero stacks in flow: photo 4:5 full width minus 18px margins (parallax 5 %) → micro line → H1 caps 2.75rem (connectors 0.45em, 4 lines, lh 1.0) → lede → link → timeline stays **horizontal** (3 stops, 110px each, notes hidden <480px, labels only) → a full-width outlined button "Book a prep call" (48px, 1px #D8D0D5, r2). The docked case card is not rendered in the mobile hero.

---

## 4. Home blocks (order fixed; anchors in brackets)

| # | Block | Purpose | Layout (desktop 1440) | Photo | Copy |
|---|---|---|---|---|---|
| H0 | header | nav + one CTA | §3 | — | — |
| H1 | hero `#top` | KV (narrative: who it is for) | §3 (T1 + timeline) | img-01 | ≈45 words |
| H2 | problem `#problem` | the problem: redline without mandate | **T2 band** "Problem" │ label "Why counsel lose the room". Intro row: sentence "Most in-house lawyers arrive with a perfect redline and no authority to trade any of it." + stack (Supply agreements / SaaS renewals / Licensing / Settlements / Joint ventures). Then grid `5fr 7fr` gap 64, container x 80→1360: left img-02 (4:5, square corners, height 620); right paragraph 1 + 2 (§4.1), then a **two-column hairline comparison** (no table): headings "What you bring" / "What you need" Fraunces 600 1.125rem ls .1em; 4 rows each, rows split by 1px #4A3F48, Nunito 0.9375rem/2.0: *A clean redline* ↔ *A walk-away line the business signed off*; *Fallback clauses* ↔ *Trades you are allowed to make*; *Precedent* ↔ *The counterparty's real constraint*; *Hope the CFO stays quiet* ↔ *One voice at the table*. `sp-reveal--up` on the comparison | img-02 | ≈170 words |
| H3 | method `#method` | the method in three hairline rows | **T2 band** "Method" │ "Mandate · Table · Close". Intro row sentence "Three stages, in this order, for every negotiation we coach." + stack (Mandate memo / Authority matrix / Role-play / Live rounds / Debrief). Then **three full-width hairline rows** (1px #4A3F48 top + bottom, padding 56 0, container 80→1360), grid `1fr 5fr 6fr` gap 48: col 1 number Fraunces 300 3rem #6B5B68 ("01"); col 2 phase name Fraunces 300 caps 2.25rem (MANDATE / TABLE / CLOSE) + duration line Nunito 0.8125rem #8E848B ("10 days before" / "the meeting, 2–3 rounds" / "within 5 working days"); 3-line text Nunito 1rem/1.85; "Seen in: The renewal →" link; col 3 photo 3:2 (526 × 350, square corners). Rows: img-03, img-04, img-05. **Not a step grid, no connector line.** `sp-stagger` on the rows wrapper, each row `sp-reveal sp-reveal--up` | img-03, img-04, img-05 | ≈190 words |
| H4a | casebook — featured `#casebook` | proof (one full case) | **T2 band** "Casebook" │ "Four rooms, four mandates" + stack (SaaS · Supply · Settlement · Licensing · 2023–2026). Then a **2:1 photo panel** inset 18px (x 18→1422, 1404 × 700, square corners) img-09 in `sp-parallax` (`--sp-par: 6%`), with the **docked caption card** (support) bottom-right: micro "SAAS RENEWAL · 2025" / "THE RENEWAL" / rule / 3-line body (case 1, §8) / arrow → `/casebook/#renewal` | img-09 | ≈60 words |
| H4b | casebook — tiles | proof (three more) | 40px below the panel; **T3 tiles** container 1360: 525 / 246 / 525, gap 32, h 358, r14, caption below (title + client line + arrow): case 2 img-06 (525), case 3 img-07 (246, portrait crop), case 4 img-08 (525). Then right-aligned link "Open the casebook →" Nunito 0.875rem. `sp-stagger` + `sp-reveal--up` on the three tiles | img-06, img-07, img-08 | ≈60 words |
| H5 | argument `#argument` | the argument of the practice + the coach | padding 120 0, container 80→1360, grid `7fr 5fr` gap 72. Left: **T1 statement** 3 lines Fraunces 300 caps 4rem, `sp-reveal--mask` per line: "AUTHORITY <small>is</small> / AGREED <small>before it is</small> / ARGUED". Under it paragraphs 3 + 4 (§4.1) Nunito 1rem/1.85, max 36em; signature line Fraunces italic 300 1.125rem "— Aida Brenner, founder". Right: img-10 portrait 4:5 (square corners, h 600) with the **docked caption card**: micro "FOUNDER · LEAD COACH" / "AIDA BRENNER" / rule / "Nineteen years in-house, last as general counsel of a manufacturing group. Coaching counsel since 2016." / arrow → /about/ | img-10 | ≈170 words |
| H6 | engagements `#engagements` | what you can engage + fees | **T2 band** "Engagements" │ "Fees, before VAT". Intro row sentence "Every engagement starts with a free prep call; nothing is sold on it." + stack (Mandate / Rehearsal / Deal / Team / Debrief). Then the **fee table** full container width (80→1360, §11), 6 rows from §8: columns Engagement (Fraunces 400 1.25rem #D8D0D5) · What it includes (Nunito 0.9375rem/1.8 #A79EA4) · Fee (Fraunces 400 1.25rem, `white-space: nowrap`, right). Rows split by 1px #4A3F48, padding 24 0. No reveal on the table. Link under: "Terms and cancellations →" /engagements/#terms | — | ≈130 words |
| H7 | letters `#letters` | newsletter subscribe | #2B242A panel band, padding 64 0, container 80→1360, grid `6fr 6fr`: left Fraunces 300 caps 2.25rem "ONE LETTER <small>a</small> MONTH" + Nunito 1rem "One page on mandates and tables, first Tuesday of the month. No digests, no events." Right: **newsletter form slot** (§12). No reveal | — | ≈35 words |
| H8 | prep call `#prep-call` | the single way in | **mauve #6B5B68 band**, padding 0, grid `5fr 7fr` (photo **right** this time, inset 18px, 2:1 crop of img-11 at 794 × 480, square corners). Left (padding 88 64 88 80): micro "PREP CALL · 45 MINUTES · FREE" #E5DEE2; T1 caps 3rem #F1ECEF "BRING <small>the</small> REDLINE"; 3 lines #F1ECEF Nunito 1rem/1.85 (paragraph 5); three 1px rows rgba(241,236,239,.3): "Tuesday to Thursday, 08:30–17:00 CET" / "Video or at the practice in Halvern" / "Under NDA if you ask"; **the CTA** "Book a prep call" — solid #F1ECEF button, #1F1A1E text, Nunito 0.9375rem 700 ls .08em caps, 52px, r2, + "[+]" box → `/prep-call/` | img-11 | ≈80 words |
| F | footer | address, hours, links | #1A1619, padding 72 0 32, 1px top hairline full width, container 80→1360, 4 columns Nunito 0.8125rem/1.9 #A79EA4: wordmark + address; hours; links (Method, Casebook, Engagements, About, Notes, FAQ, Letters, Prep call, Contact, Privacy); emails. Bottom line 0.6875rem "© Aida Counsel · Halvern" | — | — |

**Home photo positions: 11** (img-01…img-11), none repeated. Home English words ≈1,000 (≥250 ✔), narrative paragraphs 5 (≥3 ✔). `.sp-reveal` in 5 of 10 sections (H2 comparison, H3 rows, H4b tiles, H5 statement mask, band-head words) — H1, H6 table, H7 form, H8 have none (≤60 % ✔).

### 4.1 Narrative paragraphs (draft; rewrite freely, keep the facts)
1. (H2) In-house counsel are usually the best-prepared person in the room and the least authorised. The redline is immaculate; every fallback clause is drafted. But nobody in the business has said which of those clauses can be traded, for what, and where the walk-away line is — so the lawyer defends the whole document, and the other side negotiates with whoever on your team looks most impatient.
2. (H2) Aida Counsel coaches the part that happens before and around the document. We work with one lawyer, or one legal team, on one live negotiation at a time — a SaaS renewal, a supply agreement, a settlement, a licence — and the first thing we build is not a clause. It is the mandate.
3. (H5) A mandate is a one-page memo the business owner signs: what we want, what we can give, what we will not give, who speaks, and when we leave. It takes about ten days to get right, and it changes the meeting more than any redline. At the table you are no longer defending your drafting; you are executing an agreed position.
4. (H5) We do not negotiate for you and we do not give legal advice on your contract — your judgement stays yours. We rehearse with you against a counterpart who has sat on the other side, stay on call between rounds, and write a short debrief after signature so the next mandate starts from what you learned.
5. (H8) Every engagement starts the same way: a 45-minute prep call, free, with the redline you are worried about. Hannah sets it up; Aida or one of the coaches takes it. You leave with three questions to put to your business owner, whether or not we work together.

### 4.2 Comparison with recent homes (structure must not repeat)
| Theme | Home order |
|---|---|
| Narau Academy | lab photo window strip → three stacked indigo label strips → constellation course map → pickup-news info bar → pill CTA |
| Kimeru Academy | inset banner hero + docked countdown booking bar → promise + figures → sampler cards → sticky Demo Day → seat cards + fee table → instructors → dark stories with rotated cards → FAQ → waitlist → book banner |
| Ondo Partners | pale panel + framed report covers → ghost keyword columns → pager dots → notice label strip → ledger rows |
| Todoke Workshops | grain full-bleed stage → dust spiral → lower-left headline → stats row / HUD → white pill CTA |
| **Aida Counsel** | **dark split hero (photo left │ stacked mixed-scale caps + horizontal Mandate·Table·Close timeline) → hairline band "Problem" + portrait photo + two-column hairline comparison → band "Method" with three numbered hairline rows (photo right) → band "Casebook": 2:1 inset panel with docked card + uneven 525/246/525 tiles captioned below → caps argument + founder portrait with docked card → band "Engagements" fee table → letters panel → mauve prep-call band (photo right)** |
Why not alike: the only dark-ground home in the set; no full-bleed hero (Todoke), no inset rounded banner or booking bar (Kimeru), no label strips or constellation (Narau), no ghost keyword columns or pager dots (Ondo); no stats row, no countdown, no FAQ on home, no sticky media; the section rhythm is details' **full-width hairline bands with a big light word** (none of the four uses them); proof is shown as an inset 2:1 panel + uneven tiles with captions below, not cards or ledger rows; the timeline is a 3-stop horizontal line in the hero foot, not a booking bar or HUD. Kimeru's fee table had a sunflower/white card context; ours is a ruled list on near-black under a band head.

---

## 5. Inner pages (≥8; header nav = 5 inner pages, all others from the footer)

| Page | Slug | Key content | Techniques | Images (no repeat within a page) | Form |
|---|---|---|---|---|---|
| About | about | founding story (2016; Aida after 19 years in-house), what we believe (mandate first; we coach, we do not negotiate for you; one live matter at a time; confidentiality), **7 people** (§8) — 3 portraits as T3 tiles, then 4 more as hairline rows (name Fraunces 1.25rem, role, 2 lines) | T1 head, T2 bands, T3 tiles | head img-14; tiles img-10, img-12, img-13 | — |
| Method | method | the three stages in depth: **Mandate** (the one-page memo: 7 headings — objective, must-haves, tradeables, walk-away, speaking order, escalation, timetable — as a hairline list), **Table** (rehearsal with a counterpart; between-round calls; what we watch), **Close** (signature checklist, written debrief in 5 working days); each with "Seen in" T3 tile row | T1 head, T2 band per stage, T3 "Seen in" | head img-15; stage rows img-03, img-04, img-05 | — |
| Casebook | casebook | 4 cases (§8), each: matter, room, mandate, what happened at the table, what the debrief changed; anchors `#renewal #supply #settlement #licence`; all four as T3 tiles at top (two rows: 525/246/525, then 525 + 246 spare? → second row 1 tile 525 + text block 803) | T1 head + docked card panel, T2 band per case, T3 | head img-09 (panel + docked card); tiles img-06, img-07, img-08; case 1 inline img-01 | — |
| Engagements & fees | engagements | the 6 engagements as T3 tiles (3) + **full fee table** (§8), what is not included (legal advice, drafting, attending as your counsel), terms `#terms`: invoicing, 14 days, cancellations, confidentiality / NDA, conflicts check | T1 head, T2 bands, T3 tiles | head img-02; tiles img-03, img-15, img-04 | — |
| Prep call | prep-call | booking page: what happens in 45 min (3 hairline rows), who should come (counsel + optionally the business owner), what to send (redline, deadline, counterparty type — no confidential details needed), times, then **contact form slot** (kind contact, subject "Prep call request") with mailto fallback | T1 head + docked card panel, T2 bands | head img-11; inline img-16 | contact slot |
| Notes | notes | posts list (role `posts`, empty content); archive template renders posts as T3 tiles | T1 head (in archive template), T2, T3 | featured images | — |
| Post 1 "The mandate memo, on one page" | mandate-memo-one-page | category Mandate; tags memo, authority | — | img-03 | — |
| Post 2 "When the other side redlines your redline" | redline-your-redline | category Table; tags redline, rounds | — | img-15 | — |
| Post 3 "Debrief before you file it away" | debrief-before-filing | category Close; tags debrief, close | — | img-05 | — |
| Letters (newsletter) | letters | standalone subscribe page: what the letter is (1 page, first Tuesday monthly), 3 recent subjects as hairline rows, unsubscribe any time; form on a light "paper" card | T1 head, T2 | head img-16 | newsletter slot |
| Contact | contact | address, hours, two emails, how to reach us confidentially, map-free directions ("5 minutes from Halvern Central, 2nd floor, ring 'Aida'"); **contact form slot** with mailto fallback | T1 head, T2 | head img-17 | contact slot |
| FAQ | faq | 8 questions (§8) as `core/details` hairline rows | T1 head (3rem), T2 | head img-05 | — |
| Privacy | privacy | plain legal text, no reveal | — | — | — |
| 404 | — | T1 "PAGE <small>not</small> FOUND" + links | T1 | — | — |
theme-meta `pages`: home, about, news (→ notes), article (→ mandate-memo-one-page), category (Mandate), tag (memo), newsletter (→ letters page, **not** the posts list), contact. Templates: front-page, page, page-wide (no title; inner pages use `ac/page-head`), single, index, archive, category, `tag.html` (copy of archive, label "TAG"), 404, search.

---

## 6. Palette (reference relationship kept: near-black ground ~62 %, grey type, no saturated colour; row key = grape-mouse #6B5B68)

| Role | Hex | Share (page / first screen) | Source |
|---|---|---|---|
| Ground | #1F1A1E | 62 % / ≈45 % | details ground #1E1E1E tok(a), same lightness, hue moved to mauve |
| Deep ground (footer, caption cards) | #1A1619 | 6 % / ≈1 % | details caption card #1C1C1C tok(a) |
| Panel (letters band, form surface) | #2B242A | 8 % / 0 % | stage-a palette; details hover panel |
| Brand mauve (timeline line, numbers, CTA band, "+" box) | #6B5B68 | 10 % / ≈0.5 % | row hex |
| Hairline | #4A3F48 | — | details hairline #333 tok(d), +mauve |
| Text (headings + body) | #A79EA4 | type | details text #A0A0A0 tok(a), +mauve tint, lightness within ±5 % |
| Bright text (labels, names, hover) | #D8D0D5 | type | details "hover-lighter" tok(a) |
| Muted text (micro lines, client lines) | #8E848B | type | ekkyo client line #9A9A9A tok(e) on dark |
| Accent brass (timeline dots, focus, form submit) | #B59F7C | ≤2 % / ≈0.3 % | stage-a; replaces the ref's form-only alert red (a red accent would read as "redline" alarm, which is the problem, not the brand) |
| On-mauve text | #F1ECEF | — | — |
| Photo | low-key mauve-grey grade | rest | tok(e) |
| Form error / success | #E0726A / #9DB59A | <0.1 % | details alert #C82323 lightened for AA on dark; muted sage for success |
Contrast: #A79EA4 on #1F1A1E 6.7:1; #D8D0D5 on #1F1A1E 11.6:1; #8E848B on #1F1A1E 4.9:1; #F1ECEF on #6B5B68 5.6:1; #1F1A1E on #B59F7C 6.9:1; #E0726A on #2B242A 4.6:1 — all AA. **First-screen saturation ≤8 %** (limit min(30 %, reference ≈0 %)); no cream/beige grounds. theme.json slugs: ground, deep, panel, mauve, rule, text, bright, muted, brass, on-mauve, error, success, paper (#EDE7EA, Letters card only), ink (#1F1A1E text on paper).

## 7. Type (font_direction: serif)
- **Latin display/headings:** Fraunces (variable, opsz 9–144, wght 300–600; latin + latin-ext woff2), used at 300 for display/caps, 400 for titles, 600 for small labels; `"SOFT" 0, "WONK" 0`. **Body/UI:** Nunito Sans (variable, wght 400–700, latin + latin-ext). Both bundled in `assets/fonts/`, SIL OFL 1.1, `licenseFile`, listed in theme-meta `fonts[].files` and readme.txt.
- **CJK (serif / Ming–Mincho only, no gothic headings):** Noto Serif TC 300/500 subset (zh-TW headings) and Noto Serif JP 300/500 subset (ja headings), woff2 subsets built from the theme's own zh-TW / ja strings (Hokuto / Hada workaround; the shared subset script is broken). Stacks:
  - en/fr/de display: `Fraunces, "Iowan Old Style", Georgia, serif`; body: `"Nunito Sans", "Helvetica Neue", Arial, sans-serif`.
  - `:root:lang(zh-TW)` display: `Fraunces, "Noto Serif TC", "Songti TC", "PMingLiU", serif`; body: `"Nunito Sans", "PingFang TC", "Microsoft JhengHei", sans-serif` (no bundled zh font, no JP font in body — repo gate).
  - `:root:lang(ja)` display: `Fraunces, "Noto Serif JP", "Hiragino Mincho ProN", "Yu Mincho", serif`; body: `"Nunito Sans", "Hiragino Sans", "Yu Gothic", Meiryo, sans-serif`.
- All faces via **theme.json `fontFamilies` + `fontFace`** (editor = front end). style.css uses `:lang(` → copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once` it. Must pass `check-editor-fonts.mjs` in en and zh-TW.
- **Scale (theme.json fontSizes, fluid clamp; desktop values):** `display` **5rem** (80px, hero T1, lh 1.0, 300 caps; details H1 ~140px tok(b) scaled to fit the 52/48 split) — **max ≥4.25rem ✔**; `band` 4.5rem (72px, T2 big word, lh 1.1, 300 — details "Projects" 72px exact); `statement` 4rem (H5); `xx-large` 3.5rem (inner heads, lh 1.05); `x-large` 2.25rem (phase names, letters head); `large` 1.5rem (card caps name — details card H3 24px/400 tok(b)); `medium` 1.25rem (fee items, timeline labels, names); `lead` 1.375rem (intro-row sentence, 300); `base` 1rem (body, lh 1.85, ls .05em ≈ details .8px); `small` 0.9375rem (details card body 15px / lh 2.0 / ls .05em); `x-small` 0.8125rem (nav caps ls .2em, labels); `micro` 0.6875rem (details 11px category micro-lines, ls .12–.2em caps).
- Small connector words in T1 = `0.45em` of the line, same family/weight/case, baseline-aligned.
- zh-TW / ja: headings ×0.75 (display 3.75rem, band 3.375rem), body line-height 1.85, letter-spacing .04em, **no uppercase and no connector-size trick on CJK** — T1 lines in CJK become 2–3 short lines where the grammatical particle is set at 0.6em instead; fr/de: `hyphens: auto`, T1 lines may wrap (each `.ac-line` wraps independently; display drops to 4.25rem in de if a word exceeds the column).

## 8. Fixed facts (brand.md must match; identical in every language)
- **Name:** Aida Counsel (wordmark AIDA COUNSEL). **Founded:** 2016 by Aida Brenner. **Location:** 2nd floor, 7 Linden Court, Halvern (fictional) — prep calls by video or at the practice. **Audience:** in-house counsel (legal counsel to general counsel) and small in-house legal teams at mid-sized companies, and the business owners they negotiate for. **Tone:** calm, exact, a little dry; argued, never salesy; no guaranteed outcomes, no win rates.
- **Hours:** Mon–Fri 08:30–18:00 CET; prep calls Tue–Thu 08:30–17:00 CET (45 min); coach on call between rounds during live engagements.
- **Emails:** desk@aida-counsel.example (general), prep@aida-counsel.example (prep calls, forms, letters). No phone shown.
- **Method (3 stages = hero timeline = Method page):** 01 Mandate — one-page mandate memo signed by the business owner, ~10 days before the meeting · 02 Table — rehearsal against a counterpart role-player, then 2–3 live rounds with the coach on call · 03 Close — signature checklist, written debrief within 5 working days.
- **Process (Engagements/Prep call pages, hairline list, not a step grid):** book a prep call → 45-min call (free) → proposal within 2 working days → mandate session → table rehearsal → live rounds → close debrief.
- **Fees (6 items, EUR, VAT excluded):**
  1. Prep call — 45 minutes, one matter, three questions to take back — **Free**
  2. Mandate session — 2 hours with you and the business owner; the signed one-page memo — **€950**
  3. Table rehearsal — half day against a counterpart role-player, recorded, written notes — **€2,400**
  4. Deal coaching — one live negotiation end to end: mandate, rehearsal, up to 3 rounds on call, debrief (about 6 weeks) — **€6,800**
  5. Team programme — legal team up to 8, four half-day sessions over two months on your own matters — **€14,500**
  6. Close debrief — 90 minutes after signature, written debrief note — **€480**
  Invoice at start, payable in 14 days. Cancellation free up to 5 working days before a session, 50 % after. NDA on request before the prep call. We do not give legal advice on your contract or act as your counsel.
- **People (7):** Aida Brenner — founder, lead coach (19 years in-house, last as general counsel of a manufacturing group); Jonas Weil — coach, SaaS and commercial contracts; Mireille Duval — coach, settlements and mediation; Nadia Okonkwo — coach, licensing and IP deals; Tomás Rivera — counterpart role-player, former procurement director; Ravi Menon — counterpart role-player, former finance director; Hannah Lowe — practice manager, runs the prep-call diary.
- **Cases (4, anonymised, fictional, no percentages or money claims):** (1) **The renewal** `#renewal` — Head of Legal, logistics group · 2025 · SaaS renewal: a walk-away line agreed with the COO ten days before; closed in the second round with the liability cap the business had actually authorised. (2) **The index clause** `#supply` — Senior Counsel, food manufacturer · 2024 · supply agreement: price indexation traded against volume commitments, one speaker at the table. (3) **The ceiling** `#settlement` — General Counsel, retail chain · 2023 · employment settlement at mediation: authority ceiling set in writing before the day, so no calls to the board mid-session. (4) **The field of use** `#licence` — Legal Counsel, medical device start-up · 2026 · licence: field-of-use narrowed instead of royalty conceded; debrief became the template for the next two licences.
- **FAQ (8):** Do you negotiate for us? (no — you do; we coach) · Do you give legal advice? (no) · Is the prep call really free? (yes, 45 min, no obligation) · Do we need the business owner? (for the mandate session, yes) · Confidentiality? (NDA on request; no client names published) · Remote or in person? (both; Halvern practice) · Which matters? (commercial contracts, renewals, settlements, licences, JVs) · Team programme size? (up to 8).
- **A day (brand.md "day"):** the daily routine of a live engagement — 08:30 call with counsel before the round, the round itself, a 20-minute debrief call the same evening, the next day's adjustments to the mandate memo if the business agrees.
- **Hero copy (all languages localise, not translate):** micro line, T1 4 lines, lede, link, timeline labels/notes as in §3.

## 9. Scroll effects & parallax (sp-scroll, unchanged files in `assets/`)
| Effect | sp class | Where | Source and its motion | Our trigger / timing / easing |
|---|---|---|---|---|
| **Parallax (required)** | `sp-parallax` on the hero `figure` (direct `img`) | H1 photo img-01; foreground text is in the right column, **not** in the moving layer; the docked case card is a sibling outside the figure's image layer | details hero grain field slowly resolving (CSS animation ~2s ease-out, tok(g)) → our slow vertical drift of the contract photo | `--sp-par: 8%` desktop, `--sp-par: 5%` at ≤781px (kept on mobile); default layer scale 1.18; CSS scroll-driven, JS fallback built in |
| Parallax (second) | `sp-parallax` on the H4a panel figure | img-09 2:1 panel; docked card outside the layer | details 2:1 photo panels | `--sp-par: 6%` (mobile 4 %) |
| Parallax (inner heads) | `sp-parallax` on `ac/page-head` figure | all inner page heads | same | `--sp-par: 6%` |
| **Mask rise on headings** | `sp-reveal sp-reveal--mask` | T2 band big words (H2, H3, H4, H6 and inner bands), H5 statement lines (`sp-stagger` parent) | details: text lines slide up out of a mask, 1.2s ease-out-expo, per-line stagger (tok(g)) | `--sp-dur: 1.2s`, `--sp-ease: cubic-bezier(.16,1,.3,1)`; stagger 0.12s |
| **Fade + rise on cards/rows** | `sp-stagger` parent + `sp-reveal sp-reveal--up` | H2 comparison, H3 three method rows, H4b three tiles, inner T3 tile rows | details cards: opacity .4s linear + transform 1.6s expo with on-screen offset (tok(g)) | `--sp-dist: 24px`, `--sp-dur: 1.2s`, `--sp-ease: cubic-bezier(.16,1,.3,1)`; stagger 0.12s |
| Hero load motion (not sp, theme CSS `assets/ac-hero.css`) | `.ac-line` rise, `.ac-timeline` line + dots | H1 only | details hero H1 rise | each line `translateY(28px)→0` (≤30px) 1.2s cubic-bezier(.16,1,.3,1) + opacity 0→1 .4s linear, delays 0.1/0.22/0.34/0.46s; timeline line scaleX 0→1 1.2s from 0.6s; dots mauve→brass at 0.9/1.3/1.7s. Rules only under `html.sp-js:not(.sp-no-motion)` inside `@media (prefers-reduced-motion: no-preference)`; final state is the default; editor/no-JS/`?sp-static` show the final state. No `sp-reveal` in the hero |
- **No reveal** on: hero, forms (H7, Prep call, Letters, Contact), fee tables, FAQ, legal pages, footer. Offsets via transform only, ≤30px; no horizontal overflow. Must pass `check-parallax.mjs` (desktop + mobile ≥6px drift, 0 under reduced motion; ≥3 reveals hidden before entry; nothing transparent after scroll-to-end).
- Hover (all links/buttons/tiles): 0.4s cubic-bezier(.16,1,.3,1) — colour to #D8D0D5, tile image `scale 1.03` inside r14 clip; arrow moves 6px right.

## 10. Images (17; one STYLE for all; photo)
**STYLE (identical for every image):** `Low-key documentary still photograph, a single warm desk lamp or one narrow window as the only light source, deep mauve-black shadows with one soft highlight, desaturated muted palette of charcoal, plum-grey and old brass, fine visible 35mm film grain, 50mm lens, f/2 shallow depth of field, quiet unposed moment, modern international office and meeting-room interiors, diverse adults aged 30–60 in dark business clothes, no Japanese elements, paper and screens show only blurred illegible lines and grey pencil marks, no visible text, letters, numbers, logos or brand names.`
| id | Subject and composition | Ratio / size | Used on (no repeat within a page) | Home |
|---|---|---|---|---|
| img-01 | A printed contract on a dark desk under one lamp, margins full of grey pencil marks and crossed-out lines (illegible), a fountain pen across it, a closed folder at the edge; highlight on the page centre-right, the rest falls into shadow | 15:16, 1500 × 1600 | home H1; Casebook case 1 inline | ★ |
| img-02 | Corridor outside a meeting room: a lawyer (woman, 40s, from behind / shoulder) holding a printed draft at her side, door ajar with light from the room | 4:5, 1200 × 1500 | home H2; Engagements head | ★ |
| img-03 | Mandate: two people at a small table, one writing on a single sheet, the other (business owner) leaning in, lamp between them, faces partly in shadow | 3:2, 1500 × 1000 | home H3 row 1; Method row 1; Engagements tile; post 1 | ★ |
| img-04 | Table: a long meeting table seen from one end, water glasses, closed folders, two blurred figures on each side, dim window at the far end | 3:2 | home H3 row 2; Method row 2; Engagements tile | ★ |
| img-05 | Close: a pen resting on a signature page (illegible), a closed binder, a cup, early evening light | 3:2 | home H3 row 3; Method row 3; FAQ head; post 3 | ★ |
| img-06 | Supply: a printed agreement on a clipboard on an office sill overlooking a dim warehouse floor | 3:2 (tile 525 × 358) | home H4b tile 1; Casebook tile | ★ |
| img-07 | Settlement: an empty mediation room, two chairs angled apart, a coat on one chair back, a water jug | 2:3, 1000 × 1500 (tile 246 × 358) | home H4b tile 2; Casebook tile | ★ |
| img-08 | Licence: a small medical-device component (abstract, no markings) on a desk beside a document and a magnifier | 3:2 | home H4b tile 3; Casebook tile | ★ |
| img-09 | Featured case: a boardroom at dusk seen from the doorway, long table, one pendant lamp on, papers stacked in the middle, city lights blurred through glass | 2:1, 2000 × 1000 | home H4a panel; Casebook head panel | ★ |
| img-10 | Portrait: Aida Brenner — woman, mid-50s, short grey hair, dark blazer, seated by a window, three-quarter view, calm direct gaze, deep shadow side | 4:5, 1200 × 1500 | home H5; About tile | ★ |
| img-11 | Prep call: a closed laptop, an open notebook with a one-page sketch of three boxes (no text), a phone face down, lamp, coffee | 3:2 (cropped 2:1 on home) | home H8; Prep call head | ★ |
| img-12 | Portrait: Jonas Weil — man, 40s, beard, open-collar shirt and dark jacket, standing by a bookshelf | 4:5 | About tile | |
| img-13 | Portrait: Mireille Duval — woman, 40s, dark curly hair, holding a folder against her chest, by a window | 4:5 | About tile | |
| img-14 | The practice at Linden Court: dim room, two armchairs facing, low table, bookshelves, one lamp, no people | 16:9, 1600 × 900 | About head | |
| img-15 | Rehearsal: over-the-shoulder view of two people across a table mid-negotiation, one gesturing with an open hand | 3:2 | Method head; Engagements tile; post 2 | |
| img-16 | Hands sliding a single sheet of paper across a dark table toward another pair of hands | 3:2 | Letters head; Prep call inline | |
| img-17 | Early morning at the practice door: a briefcase and folded coat on a bench by a frosted glass door | 3:2 | Contact head | |
All webp ≤300 KB, ≤2000px; read each one; regenerate any with text, logos, broken faces/hands or style drift (too bright, saturated, red ink). No cut-outs.

## 11. Responsive rules
- **390px first screen:** no vertical text, no absolutely positioned labels over text or photo (docked case card not rendered; on H4a/H5 the docked cards move **below** their photo in normal flow, full width); T1 caps 2.75rem; timeline horizontal with labels only; no horizontal overflow.
- **Fee table (home H6, Engagements):** at ≥782px the table is **full container width** (x 80→1360 = 1280 at 1440; 100 % of the content box at 800), `table-layout: fixed`, columns 30 % / 52 % / 18 %, **Fee column `white-space: nowrap; text-align: right`**, never clipped (auto-gates checks 800 and 1280). Below 782px every table becomes **stacked rows**: each row a block — engagement name (Fraunces 1.125rem), description, fee on its own line right-aligned; `thead` visually hidden; labels are real `<span>`s in markup (no CSS `content`).
- T2 band: height auto (padding 36 0) under 782px, big word 2.75rem, right label drops under the word, 5-line stack becomes one line joined by " · ".
- H3 method rows: `1fr 5fr 6fr` → under 1000px number + name in a row, text, then photo full width.
- T3 tiles: 525/246/525 at ≥1000px; 600–999: two columns (wide tile full row, the two others side by side); <600: one column, all tiles 3:2 (the narrow one cropped 3:2 too).
- Header nav collapses into the menu sheet under 1000px; "Book a prep call [+]" stays visible ≥600px.

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)
- Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, CSS + editor JS unchanged to `assets/`; `require` in functions.php. Each form is its own dynamic block via `shippress_form_slot`; **never in the home first screen**; **no sp-reveal** on forms or their wrappers.
- **Contact-type slots** (`kind => contact`): (a) **Prep call** page after the "what to send" rows — fallback `ob_start()`-buffered literal button "Request a prep call" → `mailto:prep@aida-counsel.example?subject=<forms_prep_subject>`; (b) **Contact** page after the address rows — fallback "Write to the practice" → `mailto:desk@aida-counsel.example?subject=<forms_contact_subject>`. Never a link to /contact/ or /prep-call/. Recommended plugin form fields (CF7/WPForms): name, work email, company, role (select: legal counsel / senior counsel / head of legal / general counsel / business owner / other), matter type (select: SaaS or renewal / supply / settlement / licence / joint venture / other), deadline (date), NDA needed (checkbox), preferred slot (Tue / Wed / Thu, morning / afternoon), message (no confidential details), consent checkbox.
- **Newsletter slots** (`kind => newsletter`, `email => prep@aida-counsel.example`, label `forms_email`, submit `forms_subscribe` = "Subscribe to the letter", notice `forms_mail_notice`, subject `forms_mail_subject`): home H7 and the standalone **Letters** page (theme-meta `newsletter` → this page). Without plugins: required `type=email` field + submit, native mailto POST carrying the entered address; notice "This opens your email app so you can send the request. You are not subscribed until we confirm." MailPoet (explicit id) / Mailchimp for WP first; CF7/WPForms only via an explicit newsletter form id. Footer links to Letters (no slot).
- **Tokens** (style.css maps theme.json tokens to `--sp-form-*`; scoped, no global input/form selectors):
  - **Dark (default — home H7 panel #2B242A, Prep call and Contact on #1F1A1E):** `--sp-form-surface #1A1619`, `--sp-form-text #D8D0D5`, `--sp-form-border #6B5B68` (1px; hover #A79EA4), `--sp-form-accent #B59F7C` (submit brass), `--sp-form-on-accent #1F1A1E`, `--sp-form-focus #D8D0D5` (2px outline, 2px offset), `--sp-form-radius 2px` (details square-ish, card r4 tok(d)). Inputs 48px, labels Nunito 0.8125rem 700 caps ls .12em #A79EA4; placeholder #8E848B.
  - **Light (Letters page "paper" card #EDE7EA, r4, padding 40):** surface #FFFFFF, text #1F1A1E, border #8E848B, accent #1F1A1E, on-accent #EDE7EA, focus #6B5B68 2px; labels #4A3F48.
  - **Error:** #E0726A text + 1px border (light: #A3322A), message under the field 0.8125rem with an icon; **success:** #9DB59A text on #2B242A (light: #2F5A35 on #E6EFE4); never colour-only.
- **i18n (five languages, semantic keys in inc/i18n/en.php, extract with `L10N_SEMANTIC=1`; local rewrite; translate dynamic block attributes too):** `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email`, `forms_contact_subject`, `forms_contact_button`, `forms_prep_subject`, `forms_prep_button`, `forms_name`, `forms_company`, `forms_role`, `forms_matter`, `forms_deadline`, `forms_nda`, `forms_slot`, `forms_message`, `forms_consent`, `forms_error_required`, `forms_error_email`, `forms_success`. Pass `form-runtime-check.php` in five languages and `repo-gates.sh forms`; check real CF7 at 390px and desktop on dark and light grounds (no submit).

## 13. Home acceptance checklist
- [ ] First screen at 1440: grained low-key contract photo in the left 52 % (inset 18, square corners, not full-bleed); right column on #1F1A1E with micro line, **4-line Fraunces 300 caps at 5rem with small connector words on the same baseline**, lede, text link, and the **horizontal Mandate · Table · Close timeline** at the foot with brass dots; no text on the photo except the docked case card.
- [ ] All 6 KV checklist items visible in the first screen; img-01 clearly shows a marked contract under a lamp.
- [ ] Header 70px with hairline, centred caps nav ls .2em, "Book a prep call [+]" right; same CTA label in header, H8 and the Prep call page.
- [ ] Four T2 bands (Problem, Method, Casebook, Engagements) with **full-width** 1px hairlines, 4.5rem light word, right label, 5-line micro stack.
- [ ] H3 three numbered hairline rows with photo right (not a step grid, no connector line).
- [ ] H4a 2:1 inset panel with docked caption card; H4b tiles **525 / 246 / 525**, r14, caption below.
- [ ] H5 caps statement + founder portrait with docked card.
- [ ] H6 fee table full width at 800 and 1280, fee column nowrap right, stacked on mobile; fees = §8.
- [ ] H7 newsletter slot renders without plugins (email + submit + notice) and with MC4WP/CF7 styling.
- [ ] 11 home photos, none repeated; ≥250 words; 5 narrative paragraphs; all facts = §8.
- [ ] Parallax ≥6px on img-01 desktop and mobile; 0 under reduced motion; hero has 0 `.sp-reveal`; ≥3 reveals hidden before entry; nothing transparent after scroll-to-end.
- [ ] Saturation ≤8 % with `check-first-screen.py`; max font size 5rem; editor fonts = front end (en + zh-TW).
- [ ] 390px: no overlap, no vertical text, no absolute labels, timeline horizontal, no horizontal scroll.
- [ ] auto-gates `1 1` pass; `pattern_source.py` pass.

## 14. Similarity table (target ≈80 %; values from `reference-tokens.md`)
| Dimension | Reference value | Aida Counsel value |
|---|---|---|
| Ground / share | #1E1E1E ~62 % tok(a) | #1F1A1E 62 % |
| First-screen field | #0A0A0A grain field, ~0 % saturation tok(a) | grained low-key photo (left 52 %) on #1F1A1E, ≤8 % saturation |
| Text | #A0A0A0, hover lighter tok(a) | #A79EA4, hover/labels #D8D0D5 |
| Caption card | #1C1C1C, 1px #333 divider, r4 tok(a)(d) | #1A1619, 1px #3A3238 divider, r4 |
| Hairlines | 1px #333 full width tok(d)(f) | 1px #4A3F48 full width |
| Accent | alert #C82323 <1 %, form only tok(a) | brass #B59F7C ≤2 % (timeline, submit, focus); error #E0726A forms only |
| Display | humanist flared caps 300, ~140px, lh ~1.0, connectors ~45 % tok(b) | Fraunces 300 caps 80px (split column), lh 1.0, connectors 0.45em |
| Band word | ~72px light mixed case tok(b) | 72px (4.5rem) Fraunces 300 mixed case |
| Band label | 18px / 700 / ls 1.8px tok(b) | 1.125rem Fraunces 600 ls .1em |
| Card H3 / body / micro | 24px/400 caps · 15px/30px ls .75px · 11px tok(b) | 1.5rem/400 caps · 0.9375rem/2.0 ls .05em · 0.6875rem |
| Nav | 14px ls 2.8px centred, wordmark 16px caps ls .8px, "Contact [+]" tok(b) | 0.8125rem caps ls .2em centred, wordmark 1rem caps ls .05em, "Book a prep call [+]" |
| Body | 16px, ls .8px tok(b) | 1rem, ls .05em, lh 1.85 |
| Page margin / header | 18px, header 70px + hairline tok(c) | 18px, 70px + hairline |
| Section band | 137px tall, title x 80 tok(c) | 137px, x 80 |
| Intro row | 75px above/below tok(c) | 75px |
| Category stack | 11px, 5 lines, 15px pitch, right tok(f) | 0.6875rem, 5 lines, 15px, right |
| Photo panel | 1404 × 700 (2:1), inset 18, r0 tok(c)(e) | H4a 1404 × 700, inset 18, r0; hero 732 × 794 r0 |
| Docked card | 290 wide, bottom-right of photo tok(e) | 290 wide, 30px from right, bottom-right |
| Case tiles (secondary) | 525 / 246 / 525, r14, caption below 16/700 + 14 grey, 40px row gap tok(e) | 525 / 246 / 525, r14, caption below 1.125rem/400 + 0.875rem #8E848B, 40px gap |
| Text motion | lines rise from mask, 1.2s ease-out-expo, per-line stagger tok(g) | sp-reveal--mask 1.2s cubic-bezier(.16,1,.3,1), 0.12s stagger; hero lines 28px rise 1.2s same curve |
| Card motion | opacity .4s linear + transform 1.6s expo tok(g) | sp-reveal--up 24px 1.2s expo, stagger 0.12s |
| Hero motion | grain resolves ~2s tok(g) | photo parallax 8 % + timeline line/dots in sequence |
| Imagery | low-key desaturated studio/product photos tok(e) | low-key grained desaturated documentary stills (one STYLE) |
