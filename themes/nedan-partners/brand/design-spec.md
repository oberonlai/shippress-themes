# Nedan Partners: design spec (stage 1 spec, binding for implementation)

Slug `nedan-partners`, pricing consultancy for bootstrapped software founders. Type **business** (WooCommerce compatible, not required; the site must work with WooCommerce off). Row b50-2: archetype sticky-media, hero **photo-left-text-right**, nav **split**, page structure **narrative-problem-method-proof**, palette Ai-nezumi (indigo mouse grey) `#3A4654` (slate), palette energy **quiet**, font direction **sans**, track personal-brand.

References (S5-Style, unused by any earlier theme, see `brand/reference.md`):
- **Primary: will style (willstyle.co.jp)** https://willstyle.co.jp/ (Kobe web and branding studio). Screens `brand/ref/willstyle-first.png`, `scroll-ws-900.png`, `scroll-ws-1800.png`, `scroll-ws-3600.png`.
- **Secondary: Loyal (loyal.co.jp)** https://www.loyal.co.jp/ (print and web content studio). Screens `brand/ref/loyal-first.png`, `scroll-loyal-1800.png`, `scroll-loyal-3000.png`.
- Measurements: `brand/reference-tokens.md`, quoted below as **RT(a)…RT(g)**.

**Imagery: photo** (stage-a IMAGERY = photo: willstyle's hero and about blocks are documentary colour photographs of people at work, floating on a pale field). One STYLE string for the whole theme (§6).

We borrow structure, techniques, colour relationships, measurements and the key-visual concept. We never copy either site's photographs, screenshots, copy, icons, logo, the "20th anniversary" ring, or a page layout as a whole.

---

## 0. Fixed brand facts (identical on every page, in every language)

- **Nedan Partners**: pricing consultancy for bootstrapped (self-funded) software founders who have one product and no pricing team. Founded **2017**. Studio: **2F, 14 Weaver's Yard, Halden Quay** (fictional, international-neutral; local address order per language in brand.md). Phone **+00 41 2280 6614** (fictional format). Email `hello@nedanpartners.example`.
- Hours: **Mon–Thu 09:00–17:30**, **Fri 09:00–13:00**, closed Sat, Sun and public holidays. Diagnostics by video or at the studio.
- Promise line (used in the hero lede, never as a guarantee): *one published price, decided with your own customers' words and your own billing data.*
- **Named people (6, all fictional)**:
  1. **Mara Lindqvist** — founder and principal; ran pricing for a small self-funded software company for nine years. *Hero K1 (at the whiteboard), ghost-band quote.*
  2. **Tomás Echeverría** — partner; packaging and plan design. *Leads the Decide weeks.*
  3. **Priya Raman** — research lead; customer interviews. *Leads the Listen weeks.*
  4. **Jonas Albrecht** — analyst; billing exports, churn and discount history. *Measure week.*
  5. **Adaeze Okonkwo** — writer; pricing pages and price-change letters. *Write and Publish weeks.*
  6. **Lucie Marchetti** — client coordinator; diagnostics, scheduling, invoices.
- **Fees (6 items, EUR in every language, no conversion, no "from")**:
  | Item | Length | Price |
  |---|---|---|
  | Pricing diagnostic (90-minute session + written memo) | 90 min + memo in 5 working days | €650 |
  | Six-week pricing engagement | 6 weeks | €9,800 |
  | Customer interview set (8 interviews + synthesis) | 3 weeks | €3,200 |
  | Pricing page rewrite | 2 weeks | €2,400 |
  | Price-change plan for existing customers | 2 weeks | €1,900 |
  | Quarterly price review (past clients) | 90 min | €450 |
  Note line (everywhere the fees appear): "Fixed prices, invoiced in euros, half at the start. The diagnostic fee is credited to an engagement booked within 30 days."
- **The six weeks (one horizontal timeline; never a vertical timeline or step grid)**: **W1 Listen** (customer interviews) · **W2 Measure** (billing export, discounts, churn) · **W3 Decide** (value metric and plans) · **W4 Test** (the new price shown to 5 customers) · **W5 Write** (pricing page and change letter) · **W6 Publish** (price live, existing customers told).
- **Three phases (the T1 track)**: **Weeks 1–2 Listen** · **Weeks 3–4 Decide** · **Weeks 5–6 Publish**; fourth cell **Afterwards Review** (quarterly price review).
- **How to start (4 parts, prose rows)**: **Book** a diagnostic (reply within 1 working day) → **Diagnostic** session (90 min) → **Memo** (within 5 working days) → **Engagement** starts (within 3 weeks, if you want one).
- **Cases (4; first name + product description, outcomes qualitative only, "in their case" framing, no percentages or revenue figures)**:
  1. **Hollis, solo founder of a scheduling tool for private tutors** — three plans and a "contact us" tier became one published price per active tutor; stopped negotiating on calls. *(home row 1, photo C2)*
  2. **Ines and Ruben, two-person team behind an invoicing app for freelance translators** — moved from per-user to per-document pricing; existing customers kept their old price for twelve months. *(home row 2, photo C3)*
  3. **Odile, founder of a backup service for small agencies** — retired a lifetime deal, introduced a published annual plan, wrote the change letter herself with Adaeze. *(home row 3, photo C4)*
  4. **Kwame, founder of a form builder for physiotherapy clinics** — replaced "price on request" with a published clinic price and a clear upgrade line. *(Cases page only, photo T1)*
- **Notes (journal posts, 4)**: "Why three tiers are one guess too many" (N1) · "Grandfathering without apology" (N2) · "The discount you give on every call" (N3) · "What we read in a billing export" (N4). Categories: Pricing, Letters, Data. Tags: tiers, discounts, grandfathering, billing.
- **Newsletter**: "The monthly price note", one email on the first Monday of each month.
- No claims of guaranteed revenue, statistics, awards, real media, real companies or real people. Year 2017 only.

---

## 1. Signature techniques (three, all obvious at a glance; not to be diluted)

### T1. Bleeding outline cell track (willstyle service block, scroll-ws-3600.png)
- **Reference:** under a small grey-dot label, a row of tall cells 518 × 738 (RT(c)) separated by 1 px `#DDDDDD` vertical rules (left rule on the first cell, right rule on every cell) and a 1 px top rule across the whole row; radius 0; padding 40; a 40 px line icon (1.5 px stroke) at the top; a two-line giant Latin title 52 px / lh 1.0, reads light; a 22 px sub-label under it. The third cell is cut by the right viewport edge; the section is pinned and the row slides left on scroll.
- **Ours (home block 3 "The six weeks"):** 4 cells, each **518 px wide × 680 px tall** at ≥ 1280 (width `clamp(320px, 36vw, 518px)`), first cell starts at the container's left edge (x 60), so cell 3 is cut by the viewport edge at 1440 and cell 4 is off-screen. 1 px `#D9DCDF` top rule across the row, left rule on cell 1, right rule on every cell. Padding 40. Cell content top to bottom: own 40 px line icon (1.5 px stroke `#2C2F32`), 120 px gap, title Manrope 300 **3.25rem / 1.0**, letter-spacing −0.01em, two lines (`Listen /` `closely`, `Decide /` `the metric`, `Publish /` `one price`, `Review /` `quarterly`), sub-label Public Sans 400 1.375rem / 1.6 `#5E656C` ("Weeks 1–2", "Weeks 3–4", "Weeks 5–6", "Afterwards"), then pushed to the bottom (`margin-top: auto`): 2-sentence body 1rem / 1.6 and three deliverables in 0.875rem rows with 1 px `#D9DCDF` rules between.
- **Motion:** no pinning and no scroll listener (sp-scroll does not offer scrub). The row is a native horizontal scroller: `overflow-x: auto; scroll-snap-type: x mandatory; scroll-padding-inline: 60px`, cells `scroll-snap-align: start`, `tabindex="0"`, `role="region"`, `aria-label`. Below the row at the right: two 40 px round white buttons (RT(d) round 40 px icon buttons) with ← → arrows; tiny inline script calls `scrollBy({left: ±cellWidth, behavior: 'smooth'})` on click (a click handler, not a scroll listener; without JS the buttons are hidden by `html:not(.sp-js) .np-track__nav {display:none}` and the row still scrolls). Scrollbar: 2 px `#D9DCDF` thumb on transparent track.
- **Inner pages:** Method (6 cells, one per week), Diagnostic (3 cells: Before / The session / The memo), Fees (4 cells: Diagnostic / Engagement / Single pieces / Review, each with its price at the bottom), About (3 cells: Listen first / Publish the price / Stay small). ≥ 4 inner pages.
- **Not to be diluted:** cells must be tall (≥ 600 px desktop), outline-only (no fill, no shadow, no radius), title must be giant light Latin two lines; the row must visibly run off the right edge at 1280 and 1440 (third cell cut). Never centre the row; never shrink it to three equal columns inside the container.

### T2. Fixed note chip (willstyle news chip, willstyle-first.png bottom right)
- **Reference:** fixed bottom-right white card, radius 8, 290 × 60, no shadow, 44 px grey square thumbnail at left, date 12 px grey and a two-line 14 px title.
- **Ours (every page ≥ 782 px except Diagnostic, Contact, Newsletter):** `position: fixed; right: 24px; bottom: 24px; z-index: 40`, white `#FFFFFF`, radius 8, 290 × 60, padding 8, no shadow, 1 px `#E4E7EA` border only when over white (not needed on the pale ground). Thumb 44 × 44 `#D9DCDF` square with an own 20 px line icon (a price tag outline, `#3A4654`) — a grey placeholder like the reference, **not a photo** (avoids repeating N1 on the same page). Text: date Public Sans 0.75rem `#8A9097` (`core/post-date`, site date format per locale), title Public Sans 500 0.875rem / 1.3 `#2C2F32`, 2-line clamp. Content: latest post (Query Loop, perPage 1). Whole card is one link. Hover: background `#F7F8F9`, 0.2 s cubic-bezier(0.215, 0.61, 0.355, 1) (RT(g)). Hidden < 782 px and in print.
- Implemented once in `parts/footer.html` (Query Loop group with class `np-chip`) so it appears on every template; the three form pages use a footer variant `footer-noform-chip` or `body.page-template-page-form .np-chip {display:none}`.
- **Not to be diluted:** exact size 290 × 60, radius 8, no shadow, fixed bottom-right, visible on the first screen.

### T3. Pale glow ground (willstyle hero, willstyle-first.png / scroll-ws-1800.png)
- **Reference:** the whole page sits on `#F0F0F0` with very large, very soft pastel radial washes (a warm one and a cool one) that drift slowly behind floating photographs.
- **Ours (every page):** body background `#F0F1F2`; a fixed layer `body::before` (pseudo-element without text, allowed) `position: fixed; inset: -20vh -20vw; z-index: -1; pointer-events: none` with two radial gradients: `radial-gradient(circle at 22% 28%, rgba(201,211,222,.70) 0, rgba(201,211,222,0) 38vw)` (cool slate wash `#C9D3DE`) and `radial-gradient(circle at 78% 72%, rgba(234,225,214,.60) 0, rgba(234,225,214,0) 34vw)` (warm grey wash `#EAE1D6`), `filter: blur(40px)`. Drift: CSS keyframes `np-glow` translate(0,0) → translate(4vw, −3vh) → translate(−3vw, 2vh), 28 s ease-in-out infinite alternate. Reduced motion, `?sp-static` and editor: no animation (static at 0,0). The washes stay below 8% visible tint (no beige look).
- Solid surfaces on the glow: slate panels and bands `#3A4654`, white cards/buttons, mist band `#DCE1E6`.
- **Not to be diluted:** the glow must be visible as soft colour fields at 1440 on the first screen (not a flat grey), never a hard edge.

### Supporting (required, not counted as signatures)
- **S1. Label-left / text-right split** (Loyal ABOUT, scroll-loyal-1800.png): Latin label in the left 4/12 column, Manrope 600 **2.125rem** (34 px, RT(b) 33.5) letter-spacing 0.07em, uppercase, colour `#3A4654` (replaces Loyal accent blue); the text column starts at 7/12 (x 720 at 1440, Loyal 721); a small photo sits bottom-left of the label column; an outline arrow text link "→" ends the text column. Used: home Proof, home Diagnostic, About, Team, Cases, FAQ.
- **S2. Dot eyebrow** (willstyle section label): 6 px circle `#9AA1A8` + 14 px Public Sans 400 `#5E656C` label, 10 px gap. Every section starts with one.
- **S3. Dot chip** (Loyal works filter chips): radius 32, background `rgba(0,0,0,.06)`, 0.875rem, padding 4 × 14, a 6 px `#B07A3A` dot before the text. Used for post categories and case product types.
- **S4. Arrow button** (willstyle): white `#FFFFFF`, radius 8, padding 0.6rem 1.2rem (RT(d) 9.6 × 19.2), Public Sans 0.875rem `#2C2F32`, 24 px arrow glyph (inline SVG) **after** the label on our buttons (reference puts it after too in scroll-ws-3600 "read more →" button); hover background `#E9ECEF` 0.3 s. Header CTA: ink pill `#1A1A1A` radius 999, 42 px tall, padding 0 22 px, white 0.875rem.

---

## 2. Key visual concept

### (1) Reference first screen: concept, story, signature motion
- **Draws (willstyle):** a pale, softly glowing field (`#F0F0F0` with pastel washes). On it, documentary photographs and site captures of the studio's real client work float at different depths and sizes: a framed screenshot top-centre, a ship photo bleeding off the left edge, a team on a lakeshore bleeding off the right edge, a group of young women reading at the bottom, flowers lower right. A calm two-line promise sits left ("towards a valuable future / a reliable solution to the problem", second line partly in a warm accent), with one small Latin subline; a two-line company introduction floats at the right. Header: wordmark left, links, ink pill CTA, round icon buttons. Corners: rotating anniversary ring bottom-left (not borrowed), news chip bottom-right.
- **Story:** "This is the actual work we have made with real people; our promise is small and plain: a reliable answer to your problem."
- **Signature motion:** the hero is a 3308 px scroll stage with a sticky 900 px ground; as you scroll, the photographs drift upward at different speeds (GSAP scrub, Lenis smooth scroll), the glow washes shift slowly behind them; the chip stays fixed.

### (2) Our translation (same idea, same image type, row composition split-photo-left / on-solid-panel / timeline)
A pricing consultant's "real work" is a working session. The left of the first screen is a large documentary photograph of exactly that: **Mara at a whiteboard covered in three erased plan columns and one circled box, a founder seated at the desk beside her with a notebook and a laptop with a dark screen, window light** (K1). It bleeds off the left edge like willstyle's left photo. A second, smaller photograph floats at a different depth over the top-right corner of the slate panel: **two hands, a pen and a notebook page with three crossed-out boxes and one circled** (K2) — the "different depths" of the reference, in two layers instead of six. The calm promise becomes live text on a solid slate panel at the right (row: on-solid-panel): practice name, a two-line H1 **"One price, / published."**, a two-sentence lede, one button. Under both, on the glowing ground, the six-week engagement is a thin horizontal line with six ticks (row: hero_footer timeline) — our version of the reference's long scroll stage: the story of what happens after you book. Motion: K1 drifts with the scroll (sp-parallax), the glow drifts behind everything, the accent line draws once across the six weeks on load, and the note chip sits fixed bottom-right exactly like the reference.

### (3) KV checklist (all implemented on the home first screen at 1440 × 900 and visible)
| # | Reference element | Our version | Position | Motion | Image used |
|---|---|---|---|---|---|
| 1 | Pale glow field behind everything (`#F0F0F0` + pastel washes) | T3 glow ground `#F0F1F2` + cool `#C9D3DE` and warm `#EAE1D6` radial washes | whole viewport, fixed layer behind header, hero and timeline; visible above the panel (y 80–140), right of the panel (x 1380–1440) and around the timeline (y 720–900) | 28 s drift (keyframes `np-glow`); static under reduced motion | — (CSS) |
| 2 | Large documentary photo bleeding off the left edge, at a different depth from the others | Whiteboard session: Mara at the whiteboard, founder seated with notebook, laptop dark screen | x 0–792, y 80–720 (792 × 640, 1.24:1), bleeds left, radius 0, starts flush under the header | `sp-parallax`, `--sp-par: 8%` desktop / 5% mobile | **K1** |
| 3 | Smaller photo floating at another depth, overlapping | Hands, pen and notebook with crossed-out boxes and one circled | x 1170–1380, y 96–254 (210 × 158, 4:3), overlapping the slate panel's top-right corner by 114 × 210 px; radius 0 | static (depth contrast against the moving K1) | **K2** |
| 4 | Calm two-line promise + short introduction + white arrow button | On the slate panel: eyebrow "• Pricing for bootstrapped software" → practice name "Nedan Partners" → H1 "One price, / published." → 2-sentence lede → white r8 arrow button "Book a diagnostic →" + text link "See the six weeks" | panel x 792–1380, y 140–720, `#3A4654`; text block x 856–1316, top of eyebrow y 300 (below K2) | none (hero has no reveal) | — |
| 5 | Fixed news chip bottom-right | T2 chip: grey thumb + date + "Why three tiers are one guess too many" | fixed, x 1126–1416, y 816–876 | hover only | — (grey placeholder) |
| 6 | Long hero scroll stage (the story continues as you scroll) + wordmark / links / ink pill header | Six-week timeline foot: 1 px `#9AA1A8` rule with 6 ticks W1–W6 and labels; header split: wordmark left, 6 links centre, ink pill "Book a diagnostic" + round 40 "EN" language button right | timeline x 60 → `calc(100% − 360px)` (x 60–1080 at 1440), rule at y 800, labels y 816–870; header y 0–80 | accent `#B07A3A` 2 px progress line draws W1 → W6 once on load (`scaleX 0 → 1`, 1.6 s, delay 0.4 s, cubic-bezier(0.19, 1, 0.22, 1)); 8 px accent dot ends on W6; reduced motion / `?sp-static`: final state | — |

K1 and K2 are in the image list (§6) and marked **home**.

---

## 3. Home page

### First screen composition
**hero_composition: split-photo-left · hero_text: on-solid-panel · hero_footer: timeline · hero_fingerprint: split-photo-left/on-solid-panel/timeline**

- **split-photo-left:** K1 occupies the left 55% (x 0–792 at 1440; `width: 55vw`), from directly under the header (y 80) to y 720, bleeding off the left viewport edge (no left margin, radius 0), `object-fit: cover; object-position: 40% 50%` so Mara and the whiteboard stay in frame. The photo is the larger half; it is never behind text.
- **on-solid-panel:** all hero text sits on a solid `#3A4654` panel at the right (x 792–1380, y 140–720; 60 px of glow ground visible above it and to its right; its left edge touches K1). Padding 64 px. Text in white / white 78%. No text on the photo, no gradient scrim, no full-bleed photo with overlaid title.
- **timeline:** the hero's bottom element is the six-week line on the glow ground under both halves (y 752–880), not a logo row, not an info bar.

1440 × 900 detail:
- **Header (y 0–80)**, transparent on the glow: wordmark "Nedan Partners" Manrope 600 1.25rem `#2C2F32` at x 60; nav centred (About · Method · Fees · Cases · Notes · Contact), Public Sans 400 0.875rem `#2C2F32`, gaps 28 px; right: ink pill "Book a diagnostic" (120 min-width × 42, `#1A1A1A`, radius 999) then 12 px gap and a round 40 px white button showing the current language code (opens the 5-language list). Header not sticky on scroll (willstyle's is, but our chip already stays fixed; keep header static to avoid covering K1).
- **Panel text** (x 856–1316, max-width 460): eyebrow at y 300 (S2 dot in `#B07A3A`, label white 70% 0.875rem "Pricing for bootstrapped software"); practice name Manrope 500 1.5rem / 1.4 white, 16 px below; H1 Manrope **300 4.5rem / 1.08**, letter-spacing −0.02em, white, two lines `One price,` / `published.`, 20 px below; lede Public Sans 1.0625rem / 1.7 white 78%, max 40ch: "Pricing for founders who built a product with their own money and now have three guesses at a price. Six weeks, your customers' words, your billing data, and one price you can publish." (the first sentence may be shortened in CJK); 32 px below: S4 white arrow button "Book a diagnostic" + 24 px gap + white-underlined text link "See the six weeks" (anchors to block 3).
- **Timeline (y 752–880):** S2 eyebrow "• Six weeks, start to publish" at x 60, y 760; rule 1 px `#9AA1A8` from x 60 to x 1080 at y 800; six ticks (1 px × 10 px, `#5E656C`) at equal intervals (0, 20, 40, 60, 80, 100%); under each tick: "W1" Manrope 600 0.75rem `#5E656C` and the label Public Sans 0.875rem `#2C2F32` (Listen, Measure, Decide, Test, Write, Publish); accent progress line 2 px `#B07A3A` over the rule (animated as KV #6), 8 px accent dot at W6. Each tick is a link to `/method/#week-n` (hit area 44 px tall).
- **Chip** fixed x 1126–1416, y 816–876 (timeline stops at x 1080, so they never overlap).
- Hero section height: `min-height: max(800px, 100vh)`; at > 1440 the photo stays 55vw and the panel fills to `100vw − 60px`.
- **Forbidden:** table, form, search box, giant centred text, any `sp-reveal` in the hero, vertical text, text over the photo, a full-bleed photo.
- **Tablet 782–1279:** same composition; K1 55vw, panel to `100vw − 40px`, H1 clamp down to 3.5rem, K2 160 × 120; timeline right end `calc(100% − 340px)`; chip still shown.
- **Mobile 390 (≤ 781):** header 64 px (wordmark left, ink pill shrinks to "Book" 36 px tall, round language button; nav in a menu). Then **K1 full width, 4:3 (390 × 292)** with `sp-parallax --sp-par: 5%`; K2 120 × 90 **inside the K1 figure wrapper** at its bottom-right corner offset −24 px down (photo over photo, never over text). Then the slate panel full width in normal flow, padding 40 / 24: eyebrow, name, H1 **2.75rem / 1.1** (two lines), lede, button full width − 48 px, text link. Then the timeline in normal flow on the glow: rule full width − 48, six ticks with "W1"–"W6" and labels 0.6875rem centred under each tick (≈ 57 px per tick; longest "Publish"/"Mesurer"/"Veröffentl." labels wrap onto 2 lines with `hyphens: auto`, never overlap). No absolutely positioned text anywhere in the first 844 px; chip hidden; no vertical text.

### Block order (narrative → problem → method → proof)
| # | Pattern | Purpose | Layout, photos, position | Copy |
|---|---|---|---|---|
| 1 | `np-hero` | KV, promise | §2 + first screen above. **K1, K2** | H1 + 35-word lede |
| 2 | `np-problem` | problem / narrative: "One product, three guesses" (willstyle about block: photo \| text \| photo, scroll-ws-3600.png top) | On the glow, padding 160 / 160. Three columns at 1440: **A1** photo x 60–420 (360 × 342, ≈1:0.95), top at block y 0; text column x 503–850 (347 px), starting at y 40: S2 eyebrow "• The problem", H2 Manrope 500 1.5rem / 1.6 (RT 24/38.4) "One product, three guesses at a price.", three short paragraphs Public Sans 1rem / 1.6 with 24 px gaps, S4 arrow button "Why one price"; **A2** photo x 950–1380 (430 × 470, ≈1:1.1) top at y −40 (sits higher than A1: different depths). Radius 0. `sp-stagger` on the row; A1, text, A2 each `sp-reveal sp-reveal--up`. Mobile: A1 full width 4:3, text, A2 70% width aligned right. | 3 paragraphs, 120 words |
| 3 | `np-weeks` | method: the T1 track | Section on the glow, padding 120 / 120. S2 eyebrow "• The six weeks" at x 60; H2 Manrope 500 1.5rem "Six weeks, three decisions, one price." and one 40-word paragraph in a 560 px column at x 60. 56 px below: **T1 track** (§1) of 4 cells (Listen / Decide / Publish / Review) bleeding off the right edge; nav buttons ← → right-aligned under it at x 1290–1380; `sp-reveal sp-reveal--up` on the **track container only** (not on cells). No photos (line icons as in the reference). | 40 + 4 × 45 words |
| 4 | `np-cases` | proof: ruled case rows (S1 split, Loyal ABOUT) | On the glow, padding 160 / 120, container 1320. Left 4/12 (x 60–480): Latin label "CASES" (S1 style) at top; at the bottom of the column **C1** 420 × 300 (7:5) inside `sp-parallax` (`--sp-par: 10%`), the label column is `position: sticky; top: 120px` on ≥ 1024 (archetype sticky-media; plain CSS sticky, no class). Right from x 720 to 1380: intro paragraph Public Sans 1.0625rem / 1.8 (60 words), then **three ruled case rows**: each row 1 px `#D9DCDF` top rule, padding 32 / 0, grid `200px 1fr`: thumb (C2 / C3 / C4, 200 × 150, 4:3, radius 0) left; right: S3 dot chip with the product type ("Scheduling for tutors" etc.), name line Manrope 500 1.25rem / 1.5, 2 sentences 1rem / 1.6, outline arrow text link "Read the case →". Last row also has a bottom rule. `sp-stagger` on the rows wrapper, each row `sp-reveal sp-reveal--up`. Mobile: label, C1 full width 7:5 (parallax 5%), rows with thumb 120 × 90. | 60 + 3 × 45 words |
| 5 | `np-ghost` | narrative turn: why publish (Loyal giant ghost phrase, scroll-loyal-3000.png) | **Full-bleed slate band `#3A4654`**, padding 180 / 180. Behind: `sp-marquee` line "One price. Published. One price. Published." Manrope 300 **11.875rem** (190 px, RT(b) loyal ≈190) `rgba(255,255,255,.08)` (loyal rgba .08), single line, `--sp-marquee-dur: 60s`, aria-hidden copy per spec, vertically centred, overflow clip. Foreground (container 1320): S2 eyebrow white 70% "• Why publish" at x 60; quote Manrope 300 **2.5rem / 1.35** white, max 22ch, at x 60: "A price you can't put on the page is a price you're still guessing."; attribution 0.875rem white 70% "Mara Lindqvist, founder"; S4 arrow button "About the practice" (white). No photo. | 1 quote + 1 line |
| 6 | `np-diagnostic` | single CTA (book a diagnostic) | **Mist band `#DCE1E6`** full-bleed, padding 140 / 140. S1 split: left 6/12 **D1** 640 × 427 (3:2) at x 60, radius 0; right from x 760: Latin label "START HERE" (S1), H2 Manrope 500 1.5rem "Start with a 90-minute diagnostic.", paragraph (50 words), four what-you-get rows (Public Sans 1rem, 1 px `#C3CAD1` rules: "A 90-minute session with Mara or Tomás", "We read your pricing page and billing export first", "A written memo within 5 working days", "Fee credited to an engagement booked within 30 days"), price line: "€650" Manrope 300 **3.25rem** `#2C2F32` + "fixed, by video or at the studio" 0.875rem; ink pill "Book a diagnostic" + text link "All fees". `sp-reveal sp-reveal--up` on D1 only. Not a form. | 50 words + 4 rows |
| 7 | `np-notes` | notes + newsletter (willstyle news list) | On the glow, padding 140 / 160. Left 3/12: H2 Manrope 500 1.5rem "Notes" + text link "All notes →". Right 9/12 (x 420–1380): Query Loop 4 latest posts as rows: grid `120px 1fr 160px`: date Public Sans 0.8125rem `#8A9097`; title Manrope 500 1.125rem / 1.5 + S3 category chip under it; featured image 160 × 107 (3:2) at the right (N1–N4); 1 px `#D9DCDF` rules. `sp-stagger` + `sp-reveal--up` on rows. Then 64 px below: **newsletter card** white `#FFFFFF`, radius 8, padding 40, grid `1fr 1fr`: left "The monthly price note" Manrope 500 1.25rem + one sentence; right `shippress_form_slot` kind **newsletter** (email + submit inline, see §8). No reveal on the card. | Query Loop + 25 words |
| — | footer | access | `#2B3440` deep slate, white text, padding 96 / 40: wordmark, address, hours, phone, email; nav columns (Practice / Work with us / Notes / Languages); bottom row 1 px `rgba(255,255,255,.14)` rule, © 2017–2026, Privacy. T2 chip lives here (fixed). |  |

Home photo positions: **K1, K2, A1, A2, C1, C2, C3, C4, D1, N1, N2, N3, N4 = 13** (≥ 8), none repeated (the chip uses a grey placeholder, not N1).
English home ≥ 250 words (≈ 600 planned) with narrative paragraphs in #2 (3), #4 (1), #6 (1). CJK home ≥ 500 characters.

### Comparison with the most recent themes
| # | Henshu Studio | Enshu Academy | Shokan Studio | Kikaku Office | **Nedan Partners** |
|---|---|---|---|---|---|
| 1 | split-photo-**right** hero, solid panel, logo row | full-bleed photo hero + tick strip + booking bar | hero | hero | **split-photo-left, slate panel, six-week timeline foot, floating K2, glow ground, fixed chip** |
| 2 | studio note | drill-day stage (rounded dark panel) | proof | story | **photo \| text \| photo at two depths (problem)** |
| 3 | case essay 1 | scenarios masonry | findings | keeps | **bleeding outline cell track (4 tall cells)** |
| 4 | dark ruled shelf of 4 covers | ghost statement band | method | day | **sticky label + parallax photo + ruled case rows** |
| 5 | case essay 2 | facilitators square row | numbers | ninety days | **slate band with sliding ghost phrase (marquee) + quote** |
| 6 | flat-plan process strip | cohorts | pricing | fees | **mist band single diagnostic CTA with one price** |
| 7 | press band (parallax) | private booking | thirty-day | journal | **note rows + newsletter card** |
| 8 | case essay 3 | journal rows | FAQ / request / close | close | — (footer) |
Why not alike: Henshu's hero is the mirror composition with a logo row, ours puts the photo left and a timeline under both on a glowing ground; no cover shelf, no masonry, no square portrait row, no numbers block, no fees table on the home page (one price only), no FAQ on home. Enshu's ghost band is static grey type on paper; ours is a full-bleed slate band with a moving 190 px phrase and a foreground quote. Proof is ruled rows beside a sticky label, not essays. The tall bleeding outline track and the fixed chip appear in none of them.

---

## 4. Inner pages (12 pages + post templates; T2 chip and T3 glow on all, T1 on ≥ 4, S1 on ≥ 4)

**Inner page head (all pages):** split head continuing the hero: left photo 50vw × 420 px bleeding left (radius 0, `sp-parallax --sp-par: 6%`), right slate `#3A4654` panel to `100vw − 60px` × 420 (top offset 40 px lower than the photo, glow above it), padding 56: S2 eyebrow (white 70%), H1 Manrope 300 **3.25rem / 1.1** white, one-sentence lede white 78%. Mobile: photo 4:3 full width, then the panel in flow, H1 2.25rem. Body on the glow. Close: one line "Start with a 90-minute diagnostic — €650." + ink pill "Book a diagnostic" (not on the Diagnostic page itself).

| # | Page (slug) | Head photo | Body points | Signature carry-over |
|---|---|---|---|---|
| 1 | About (`about`) | O1 | Founded 2017 by Mara after nine years pricing a self-funded product; who we work with (one product, 1–20 people, no outside investors, paying customers already); why fixed fees; how we work (video or studio); T1 track of 3 values (Listen first / Publish the price / Stay small); a photo \| text \| photo row with **T1** (team) and **A2**; S1 split "STUDIO" with address and hours | **T1**, S1, problem-row layout |
| 2 | Method (`method`) | K2 | The six weeks in full: horizontal six-week line (same as hero foot, larger, anchor targets `#week-1`…`#week-6`); **T1 track of 6 cells** (one per week: what we do, what you do, what you get); what we need from you (billing export, 2 hours a week, 8 customer introductions); after: quarterly review; **C1** inside the page as a 7:5 parallax photo beside "Test week" text | **T1**, timeline |
| 3 | Diagnostic (`diagnostic`) — booking | D1 | The 90-minute session; T1 track of 3 cells (Before: we read your pricing page and export / The session / The memo); price €650 and the credit rule; how to book: **`shippress_form_slot` kind `contact`** (booking page, see §8) with mailto fallback "Email to book a diagnostic"; reply within 1 working day; no chip on this page | **T1**, S1 |
| 4 | Fees (`fees`) | N2 | T1 track of 4 cells (Diagnostic €650 / Six-week engagement €9,800 / Single pieces from the table / Quarterly review €450) each with its price at the bottom in Manrope 300 2.5rem; full fee table (§0, 6 rows, §7 rules); note line; payment terms (half at start, half at publish); what is not included (implementation in your billing system) | **T1**, fee table |
| 5 | Cases (`cases`) | C2 | 4 cases (§0) as long rows: S1 label left ("CASE 01"…) sticky, photo + 3 paragraphs right (before / what we decided / in their case); photos C2 is head so rows use C3, C4, T1 (Kwame) and A1 (Hollis, his desk) | S1, ruled rows |
| 6 | Team (`team`) | T1 | The 6 people (§0): text list in ruled rows (name Manrope 500 1.25rem, role, 2 sentences, languages spoken); no portrait grid; one photo **O1** in an S1 split ("Where we work") | S1 |
| 7 | Notes (`notes`, posts index, `home.html`) | O1 (static head photo; N1–N4 appear as row thumbs) | 4 posts as home note rows (date, title, chip, 160 × 107 thumb); pagination; newsletter card at the bottom (slot kind newsletter) | rows, chip |
| 8 | FAQ (`faq`) | A1 | 10 questions in `<details>`: Do you work with funded companies? (rarely) · Do you set the price for us? (you decide; we bring evidence) · What if we have no customers yet? · Per-seat or usage? · Will existing customers leave? · Do you write the pricing page? · Which billing tools? · Languages? (en, fr, de) · Can we pay in another currency? (euros only) · Can we stop after week 2? (yes, half fee). S1 label "FAQ" left | S1 |
| 9 | Contact (`contact`) | F1 | Address, hours, phone, email, getting there (tram stop Weaver's Yard, step-free entrance, lift); **`shippress_form_slot` kind `contact`** with mailto fallback (§8); no chip | S1 |
| 10 | Newsletter (`newsletter`) | N4 | Standalone subscribe page: what the monthly price note is (one email, first Monday, one pricing question answered, no tracking pixels), last three issue titles as text rows; **`shippress_form_slot` kind `newsletter`** (§8); no chip | rows |
| 11 | Privacy (`privacy`) | none (text page with a slim slate title bar) | Plain text, no reveal | — |
| 12 | Single post (`single.html`) | featured image as the head photo (split head) | Post body max 680 px, S3 chips for categories/tags, prev/next rows, newsletter card | split head, chip |
| — | Archive / category / tag (`archive.html`, `category.html`, `tag.html` with "TAG" wording), search, 404 | glow + slate title bar | Note rows; 404 has an S4 button home | |

T1 track on About, Method, Diagnostic, Fees (4 inner pages). Image per page never repeats (checked in §6).

---

## 5. Colour, type

### Colour (reference codes; one swap with reason)
| Role | Hex | Source token | Use | Share of a page |
|---|---|---|---|---|
| Ground | `#F0F1F2` | RT(a) willstyle ground `#F0F0F0` (+0.5% blue, within ±5%) | page ground under the glow | ≈ 55% |
| Glow cool | `#C9D3DE` @70% | RT(f) pastel washes (cool one) | T3 radial wash | (inside ground) |
| Glow warm | `#EAE1D6` @60% | RT(f) pastel washes (warm one) | T3 radial wash | (inside ground) |
| **Slate (theme main)** | `#3A4654` | row hex (Ai-nezumi); replaces Loyal slate band `#4D637D` | hero panel, inner head panels, ghost band | ≈ 15% |
| Deep slate | `#2B3440` | derived (slate −8% L) | footer | ≈ 5% |
| White | `#FFFFFF` | RT(a) card / button white | buttons, chip, newsletter card | ≈ 6% |
| Mist | `#DCE1E6` | derived from Loyal slate, very light | diagnostic band | ≈ 5% |
| Text | `#2C2F32` | RT(a) text | headings, body | ≈ 8% |
| Muted text | `#5E656C` | derived | sub-labels, eyebrows | — |
| Faint text | `#8A9097` | derived | dates | — |
| Hairline | `#D9DCDF` | RT(a) hairline `#DDDDDD` (−1.5% L, slight cool shift) | T1 rules, row rules | — |
| Ink | `#1A1A1A` | RT(a) ink pill | header / CTA pills | < 1% |
| Accent | `#B07A3A` | warm accent of willstyle's headline second line (brown-orange) | timeline progress line, dots, chip dot only | ≤ 1% |

- **Swap reason:** Loyal's band `#4D637D` has HSV saturation 38% (counts as saturated in `check-first-screen.py`, S > 35%) and the slate panel covers ≈ 25% of the first screen; the row's own slate `#3A4654` (S 31%) keeps the same relation (cool grey-blue solid on pale ground) and is the plan's main colour. Loyal's accent blue `#3E8BE5` is not borrowed.
- **First-screen saturated share:** reference willstyle ≈ 0–5% (pale glow, mid-tone photos); row rule min(30%, ref); **ours target < 8%, hard cap 15%**. Sources: accent line (< 0.3%), K1/K2 graded low-saturation (STYLE), glow washes S < 15%. Slate panel not counted (S 31%).
- Not beige-led (warm wash ≤ 60% opacity at its centre, fades to ground); no saturated section; white text on `#3A4654` contrast 9.6:1; `#2C2F32` on `#F0F1F2` 12.5:1; `#5E656C` on `#F0F1F2` 5.3:1; white 70% on slate ≈ 5.4:1 (eyebrows only, ≥ 0.875rem).

### Type (font_direction **sans**)
- Latin headings: **Manrope** (300, 400, 500, 600) — the reference's own family (RT(b)). Latin body: **Public Sans** (400, 500, 600). Both sans; no serif anywhere.
- Stacks (theme.json `fontFamilies`):
  - heading: `"Manrope", "Noto Sans TC", "Noto Sans JP", system-ui, sans-serif`
  - body: `"Public Sans", system-ui, -apple-system, "Segoe UI", sans-serif` (zh body: `"Public Sans", "PingFang TC", "Microsoft JhengHei", sans-serif`; ja body: `"Public Sans", "Hiragino Sans", "Yu Gothic", "Meiryo", sans-serif` — repo gate: body stacks must not contain the bundled zh or ja families)
  - `:root:lang(zh-TW)` heading: `"Manrope", "Noto Sans TC", sans-serif`; `:root:lang(ja)` heading: `"Manrope", "Noto Sans JP", sans-serif` → style.css has `:lang(` rules, so copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once` it.
- CJK: **Noto Sans TC / Noto Sans JP** (gothic, hei) for headings (subsets from the Hokuto/Hada workaround; the subset script is known broken). No Ming (serif) faces.
- All faces via **theme.json `fontFace`** (woff2 in `assets/fonts/`, each listed in theme-meta.json `fonts[].files` with license; family names in readme.txt), so editor iframe and front end are identical (`check-editor-fonts.mjs` en + zh-TW).
- Sizes (theme.json presets):
  | Preset | Value | Use | Source |
  |---|---|---|---|
  | x-small | 0.75rem / 1.4 | dates, timeline W-numbers, chip date | RT caption 12 px |
  | small | 0.875rem / 1.5 | eyebrows, buttons, chips, nav | RT button / eyebrow 14 px |
  | base | 1rem / 1.6 (CJK 1.85, ls 0.04em) | body | RT body 16/25.6 |
  | medium | 1.0625rem / 1.7 | ledes | RT body +1 |
  | large | 1.375rem / 1.6 | T1 sub-labels, H3 | RT sub-label 22/35 |
  | x-large | 1.5rem / 1.6, 500 | section H2 | RT section label 24/38.4 |
  | xx-large | 2.125rem, 600, ls 0.07em, uppercase | S1 Latin labels | Loyal 33.5 px / 600 / 0.07em |
  | huge | 3.25rem / 1.0, 300 | T1 cell titles, price, inner H1 | RT cell title 52/52 |
  | display | clamp(2.75rem, 5vw, **4.5rem**) / 1.08, 300, ls −0.02em | hero H1 | RT hero 50 px scaled to the ≥ 4.25rem rule |
  | ghost | 11.875rem / 1, 300 | ghost marquee (custom CSS var, not a preset) | Loyal ≈190 px |
  Max preset 4.5rem. zh-TW / ja headings ≈ 0.75× Latin (H1 3.375rem), body line-height 1.85; fr / de `hyphens: auto` on headings and T1 titles (German "Veröffentlichen" must hyphenate in the 518 px cell).

---

## 6. Photos (16, Grok, one at a time, read every one)

**Imagery: photo.** STYLE (exact string on every prompt):
`candid documentary photograph, high-key bright natural window light, soft shadows, muted low-saturation colour grade with cool grey and pale slate tones, white walls and pale wood, small modern studio or home office, 35mm lens at eye level, people absorbed in their work and not looking at the camera, diverse founders and consultants in their 30s to 50s, laptops and phones with dark blank screens, whiteboards and paper showing only abstract boxes, arrows, lines and erased smudges, no readable text, no letters, no numbers, no logos, no brand marks, no signage, no Japanese elements, international neutral setting`

No cutouts. Each webp ≤ 300 KB, ≤ 2000 px; one readme.txt line per image (AI-generated, CC0). Regenerate any frame with letters, digits, logos, broken faces or hands, or a saturated colour cast.

| ID | Subject / composition | Ratio | Used on (page → block) | Home |
|---|---|---|---|---|
| K1 | woman in her 40s (Mara) standing at a large whiteboard with three erased plan columns and one circled empty box, marker in hand, turned toward a seated founder (man, 30s) at a pale wood desk with a notebook and closed-ish laptop with dark screen; window light from the right; subject in left-centre | 5:4 | Home hero (big, parallax) | **home** |
| K2 | close-up from above: hands holding a pen over a notebook page with three hand-drawn boxes, two crossed out, one circled; coffee cup edge | 4:3 | Home hero (small floating); Method head | **home** |
| A1 | founder alone at a kitchen table at dusk, laptop dark, chin on hand, three sticky notes on the table edge, thinking | 1:0.95 | Home problem (left); FAQ head; Cases (Hollis row) | **home** |
| A2 | two co-founders at a standing desk disagreeing calmly, one pointing at a printout with three blank columns, the other with folded arms, light from a tall window | 1:1.1 portrait | Home problem (right, higher); About body row | **home** |
| C1 | consultant (Priya) and a founder at a long table laying out printed interview notes (blank lines only) and index cards in rows, seen from a slight high angle | 7:5 | Home cases (sticky column, parallax); Method body (Test week) | **home** |
| C2 | Hollis: man in his 30s at a desk by a window, tutor calendar on a paper planner (no text), relaxed | 4:3 | Home case row 1; Cases head | **home** |
| C3 | Ines and Ruben: two people in their 30s at a shared table with laptops back-to-back, one laughing | 4:3 | Home case row 2; Cases (row 2) | **home** |
| C4 | Odile: woman in her 50s writing a letter by hand at a desk with a laptop beside, focused | 4:3 | Home case row 3; Cases (row 3) | **home** |
| D1 | video call setup in the studio: consultant (Tomás, 40s) with headphones and a notebook facing a laptop with a dark screen, a second chair empty, pale wall | 3:2 | Home diagnostic; Diagnostic head | **home** |
| N1 | three plain paper cards of different sizes laid side by side on pale wood, one card lifted by a hand | 3:2 | Home note row 1 (post 1 featured) ; single post 1 | **home** |
| N2 | an old envelope and a new folded letter on a desk next to a laptop, morning light (grandfathering) | 3:2 | Home note row 2 (post 2 featured); Fees head | **home** |
| N3 | founder on a phone call by a window, notebook open with a crossed-out box (the discount on every call) | 3:2 | Home note row 3 (post 3 featured); Notes index row thumb | **home** |
| N4 | printed pages of a spreadsheet with only blank grid cells and highlighter strokes, a ruler and pencil (billing export) | 3:2 | Home note row 4 (post 4 featured); Newsletter head | **home** |
| T1 | the six-person team around one table mid-discussion, cups, notebooks, a whiteboard behind with abstract boxes | 16:9 | Team head; About body row; Cases (Kwame row) | — |
| O1 | the empty studio in morning light: long pale table, six chairs, a whiteboard on wheels, plants, tall windows | 16:9 | About head; Team body (Where we work) | — |
| F1 | the building entrance: a quiet street door with step-free entry, bicycle rack, plane tree shadow, no signage | 4:3 | Contact head | — |

Per-page check (no repeats): **Home** 13 (K1 K2 A1 A2 C1 C2 C3 C4 D1 N1 N2 N3 N4). About O1 + T1 A2. Method K2 + C1. Diagnostic D1. Fees N2. Cases C2 + C3 C4 T1 A1. Team T1 + O1. Notes index O1 + row thumbs N1 N2 N3 N4. FAQ A1. Contact F1. Newsletter N4. Single posts: own featured image only.

---

## 7. Motion and scroll effects

Reference motion (RT(g)): willstyle uses Lenis + GSAP ScrollTrigger scrub for hero photo drift and a pinned service track; IntersectionObserver reveals 0.8 s / 1 s `cubic-bezier(0.19, 1, 0.22, 1)`; hovers 0.2–0.3 s `cubic-bezier(0.215, 0.61, 0.355, 1)`. Loyal slides a giant ghost phrase sideways on scroll. We translate these into three sp-scroll effects (no Lenis, GSAP or own scroll listeners).

| Effect | Where | Source and timing | Class / implementation |
|---|---|---|---|
| **1. Parallax (required)** | **Home hero K1** (primary); home cases C1; inner page head photos | willstyle hero photos drifting at different speeds on scrub (scroll-ws-900 → 1800) | Hero: `figure.np-hero__photo.sp-parallax` (overflow clip, no clip-path) > direct `img` K1. `--sp-par: 8%` desktop, `5%` ≤ 781 px (kept on mobile). Foreground (panel text, K2, timeline) are siblings outside the figure, K2 static → the two depths of the reference. Cases C1: `--sp-par: 10%`. Inner heads: `6%`. |
| **2. Rise + stagger** | home problem row (A1, text, A2), home case rows (3), home note rows (4), T1 track container, diagnostic D1; Cases and Team rows | willstyle IO reveal: translateY 24 px, **0.8 s cubic-bezier(0.19, 1, 0.22, 1)**, stagger 0.12 s | parent `sp-stagger`, children `sp-reveal sp-reveal--up`; set `--sp-dur: .8s; --sp-ease: cubic-bezier(0.19,1,0.22,1)` on `:root`. Never in the hero, never on T1 cells (inside a horizontal scroller), fee table, FAQ, forms, newsletter card, legal text. |
| **3. Marquee** | home ghost band phrase only | Loyal ghost phrase sliding sideways (scrub) → continuous slow slide | `sp-marquee` on the phrase group (pattern contains the duplicate `aria-hidden` group), `--sp-marquee-dur: 60s` linear infinite; reduced motion: static. |
| Glow drift | T3 ground | willstyle glow shift | CSS keyframes 28 s (§1 T3); off under reduced motion / `?sp-static` |
| Timeline draw | hero foot | ours (load, not scroll) | CSS keyframes scaleX 0 → 1, 1.6 s, delay 0.4 s, cubic-bezier(0.19,1,0.22,1); final state under reduced motion / `?sp-static` |
| Hover | buttons, chip, rows, track nav | willstyle 0.2 s / 0.3 s cubic-bezier(0.215, 0.61, 0.355, 1) | plain CSS; rows: title colour `#3A4654` + arrow translateX 4 px |
| Sticky | home cases label column | archetype sticky-media | plain CSS `position: sticky; top: 120px` ≥ 1024; parent `overflow: clip` not hidden |

Copy `pipeline/assets/sp-scroll/` unchanged into `assets/`; JS in head, not deferred; `add_editor_style('assets/sp-scroll.css')`. ≤ 3 sp effects per page. Validate with `check-parallax.mjs` (desktop + mobile, ≥ 6 px, reduced-motion 0, ≥ 3 reveals hidden before entering).

---

## 8. Forms (form contract v1 — `steps/form-contract-v1` exists)

- Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/shippress-forms.php`, its CSS and editor JS unchanged to `assets/`; `require_once` in functions.php. Forms are dynamic `shippress/form` blocks via `shippress_form_slot`, each its own block (not inside a paragraph/button). No fake forms, no mail/subscribe backend, no hard plugin dependency, no import-time plugin detection.
- **Contact page** (`contact`): body S1 split: left label "CONTACT" + address/hours/phone; right from x 720: H2 "Write to us", one line "We answer within one working day.", then `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )` where `$fallback` is the buffered literal markup of the existing ink-pill button `mailto:hello@nedanpartners.example?subject=…` (label `_t( 'contact_email' )`, "Email Nedan Partners"). Plugin forms (CF7 first, then WPForms) render in the same column, max-width 640.
- **Diagnostic page** (`diagnostic`, the booking page): same slot `kind => 'contact'`, fallback = mailto pill "Email to book a diagnostic" with subject "Diagnostic booking" (translated), below the T1 track, in the mist band `#DCE1E6`.
- **Newsletter page** (`newsletter`): standalone page (not an alias of the posts list), white card radius 8 padding 48 max-width 720 on the glow: `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@nedanpartners.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )`. MailPoet (explicit id via `shippress_form_id`) → MC4WP first form; CF7/WPForms only by explicit dedicated id. Without plugins: required `type=email` field + submit, native mailto POST, notice visible under the field.
- **Home** block 7 newsletter card and **Notes index / single post** cards: the same newsletter slot. **Footer**: no form (link "The monthly price note →" to the newsletter page).
- **Fields and states** (all via `--sp-form-*` tokens in style.css, scoped to supported plugin classes and `.sp-newsletter-fallback`, no global input selectors):
  - Light ground (glow / white card / mist): `--sp-form-surface: #FFFFFF`, `--sp-form-text: #2C2F32`, input border 1 px `#C3CAD1`, radius **8** (`--sp-form-radius: 8px`, RT(d)), height 48, padding 0 16, label Public Sans 500 0.875rem above the field; `--sp-form-accent: #1A1A1A` (submit = ink pill, radius 999, 48 tall), `--sp-form-on-accent: #FFFFFF`; `--sp-form-focus: #3A4654` (2 px outline, 2 px offset); checkbox/radio 18 px accent `#3A4654`; textarea min-height 160; select same as input with own chevron.
  - Dark ground (slate panel or footer if a form is ever placed there): surface `rgba(255,255,255,.08)`, text `#FFFFFF`, border `rgba(255,255,255,.32)`, accent `#FFFFFF`, on-accent `#2C2F32`, focus `#DCE1E6`.
  - Error: text and 1 px border `#A3392B` (on light) / `#F2B8AE` (on dark), message 0.8125rem under the field; success: `#2F6B4F` (light) / `#BFE3CF` (dark), message in a row with 1 px rule; never colour alone (icon + text).
  - Contact fields expected from plugins: name, email, company/product (optional), message, consent checkbox; newsletter: email (+ consent where the plugin provides it).
- **Five-language copy needed** (semantic keys in `inc/i18n/en.php` before extraction, `L10N_SEMANTIC=1`; translate en, zh-TW, ja, fr, de): `forms_email` ("Your email"), `forms_subscribe` ("Subscribe"), `forms_mail_notice` ("This opens your email app. Send the message to subscribe — you are not subscribed yet."), `forms_mail_subject` ("Subscribe to the monthly price note"), `contact_email` ("Email Nedan Partners"), `diagnostic_email` ("Email to book a diagnostic"), `diagnostic_subject` ("Diagnostic booking"), `contact_subject` ("Enquiry from the website"), plus headings and intro lines of the three form pages. Check rendered labels, fallback, subject and notice in every locale.
- No `sp-reveal` on any form or its card; no form, field or search box on the home first screen; T2 chip hidden on Contact, Diagnostic and Newsletter.

---

## 9. Responsive rules (hard)

- 390 px first screen: no vertical text, no absolutely positioned label over text (K2 inside the K1 figure, chip hidden), H1 / lede / button / timeline in normal flow; `auto-gates` text-overlap must pass.
- **T1 track:** ≥ 782: cells `clamp(320px, 36vw, 518px)` × 680 (inner pages 600), bleeding right; ≤ 781: cells 82vw × auto (min 520), snap, 1.15 cells visible, nav buttons hidden (swipe). The scroller must not widen the page (`overflow-x: auto` on the track only; section `overflow-x: clip`).
- **Fee table** `table.np-fees` (Fees page): ≥ 782 px `width: 100%` of the 1320 container (alignwide), columns item (auto) / length (16ch, nowrap) / price (`white-space: nowrap; text-align: right; width: 1%; padding-left: 2rem`), price Manrope 500 1.25rem; rows 1 px `#D9DCDF`; never clipped at 800 and 1280. ≤ 781 px: each row `display: grid` stacked (item bold line 1; length left and price right on line 2), `thead` visually hidden. Any other table (Contact hours) stacks the same way.
- No horizontal overflow at 390 / 1280 (`html, body { overflow-x: clip }`; bleeding K1 / track clipped by their sections).
- Home case rows: thumb 120 × 90 on mobile; sticky label off < 1024.
- Ghost phrase on mobile: 5.5rem, marquee kept (reduced-motion static).

---

## 10. Similarity to the reference (target 80%)

| Dimension | Reference (token) | Nedan Partners |
|---|---|---|
| Ground | `#F0F0F0` + pastel glow washes, drifting (RT(a), RT(f)) | `#F0F1F2` + cool `#C9D3DE` / warm `#EAE1D6` washes, 28 s drift |
| Text / white / ink / hairline | `#2C2F32` / `#FFFFFF` / `#1A1A1A` / `#DDDDDD` (RT(a)) | `#2C2F32` / `#FFFFFF` / `#1A1A1A` / `#D9DCDF` |
| Solid band | Loyal slate `#4D637D`, ≈ 6% of page (RT(a)) | row slate `#3A4654` (swap, §5) hero panel + ghost band, deep `#2B3440` footer |
| Accent | willstyle warm headline accent (brown-orange) | `#B07A3A` ≤ 1% (timeline, dots) |
| First-screen saturation | ≈ 0–5% (RT(a)) | < 8%, cap 15% |
| Family | Manrope 300–500 + CJK gothic (RT(b)) | Manrope 300–600 + Public Sans, Noto Sans TC/JP |
| Body | 16 / 25.6 (1.6), 400 (RT(b)) | 1rem / 1.6, 400 |
| Hero statement | 50 / 75, 400, two lines (RT(b)) | 4.5rem / 1.08, 300, two lines (≥ 4.25rem rule) |
| Section label | 24 / 38.4, 500; 6 px grey dot eyebrow 14 px (RT(b), RT(f)) | H2 1.5rem / 1.6, 500; S2 eyebrow 6 px `#9AA1A8` dot + 0.875rem |
| Cell title | 52 / 52, reads light, 2 lines; sub-label 22 / 35 (RT(b)) | 3.25rem / 1.0, 300, 2 lines; sub-label 1.375rem / 1.6 |
| Latin label (Loyal) | 33.5 px, 600, 0.07em, accent (RT(b)) | 2.125rem, 600, 0.07em, slate |
| Ghost phrase (Loyal) | ≈ 190 px light, rgba .08 (RT(b)) | 11.875rem, 300, white rgba .08 on slate |
| Container | 1320, side 60 at 1440 (RT(c)) | 1320, side 60 |
| Service cells | 518 × 738, padding 40, 1 px rules, runs off right edge (RT(c), RT(d)) | 518 × 680, padding 40, 1 px `#D9DCDF`, runs off right edge |
| About row | photo 360 \| text ≈350 at 33% \| photo 430 (RT(e)) | A1 360 × 342 \| text 347 at x 503 \| A2 430 × 470 |
| Photo radius / style | 0, documentary, mid-tone, at different depths, left photo bleeds (RT(e)) | 0, documentary high-key low saturation, K1 bleeds left, K2 at another depth |
| Buttons | white r8, 9.6 × 19.2, 14 px, arrow (RT(d)) | same |
| Header CTA | ink pill r999, 120 × 42; round 40 icon buttons (RT(d)) | same + round 40 language button |
| News chip | fixed bottom-right, white r8, 290 × 60, 44 thumb, 12 / 14 px, no shadow (RT(d)) | same (T2) |
| Chips (Loyal) | r32, rgba(0,0,0,.06), 14 px, 6 px dot (RT(d)) | same, dot `#B07A3A` |
| Section spacing | Loyal 204 px; willstyle about 791 px block (RT(c)) | 120–180 px per section |
| Hero motion | scrub drift at different speeds (RT(g)) | sp-parallax 8% on K1, K2 static |
| Reveal | IO, 0.8 s / 1 s cubic-bezier(0.19, 1, 0.22, 1) (RT(g)) | sp-reveal--up 24 px, 0.8 s same curve, stagger 0.12 s |
| Track motion | pinned + scrub slide ~3480 px (RT(g)) | native horizontal scroll-snap + arrow buttons (no pin) — deliberate gap (no scroll listener allowed) |
| Ghost motion | scrub sideways (RT(g)) | sp-marquee 60 s linear |
| Hover | 0.2 / 0.3 s cubic-bezier(0.215, 0.61, 0.355, 1) (RT(g)) | same |
| Not borrowed | anniversary ring, site screenshots, accent blue `#3E8BE5`, Loyal hero | — |
Photos and copy are our own; no reference asset, text or logo.

---

## 11. Home acceptance checklist

1. First screen 1440: hero fingerprint **split-photo-left / on-solid-panel / timeline** exactly: K1 bleeding left x 0–792, y 80–720; slate panel x 792–1380, y 140–720 with name, two-line 4.5rem H1, lede, white arrow button; K2 overlapping the panel's top-right; six-week line under both with the accent line drawn to W6; glow washes visible; T2 chip fixed bottom-right; split header with ink pill and round language button. All 6 KV items visible.
2. 390: K1 (with K2 inside its frame) → slate panel → timeline in flow; no vertical text, no overlap; auto-gates pass.
3. `check-first-screen.py` < 15% (target < 8%); no table / form / search on the first screen; no full-bleed photo with overlaid title.
4. T1: 4 tall outline cells, giant light two-line Latin titles, third cell cut by the right edge at 1280 and 1440, horizontal scroll works with mouse, keyboard and arrow buttons. T2 chip 290 × 60 r8 no shadow. T3 glow visible on every page.
5. Block order exactly §3 (hero, problem, weeks, cases, ghost band, diagnostic, notes + newsletter); differs from the four recent themes per the table.
6. 13 home photo positions from §6, none repeated; no text, digits or logos in photos; one STYLE.
7. Every number identical to §0 (€650, €9,800, 6 weeks, 90 min, 5 working days, 30 days, founded 2017, hours) on Home, Method, Diagnostic, Fees, FAQ and in all 5 languages. Fee table (Fees page) full width ≥ 782 with price nowrap right, stacked on mobile.
8. `sp-parallax` on K1 (`--sp-par` 8% / 5%) and C1; `check-parallax.mjs` passes desktop + mobile; reveals only where §7 says; none in the hero, T1 cells, forms.
9. Newsletter card on home uses `shippress_form_slot` kind newsletter with email + submit without plugins; no reveal on it.
10. Fonts: Manrope / Public Sans / Noto Sans TC / Noto Sans JP via theme.json fontFace, identical in editor and front end; max size 4.5rem.
11. English home ≥ 250 words, ≥ 3 narrative paragraphs; no guaranteed-result claims, no statistics.
