# Sakiyomi Partners — Design spec (stage 1)

Row b49-3 · type **landing** · archetype split-screen · page_structure landing-longform · nav **split** · font_direction **sans** · palette_energy **vivid** (vermilion / white on charcoal) · **IMAGERY: photo** (high-key documentary).
Reference: https://jp.ub-speeda.com/ (business-intelligence SaaS: gradient-rim product window, red bar + key phrase headings with slanted number tags, stat sentence over a borderless logo grid, twin header pills, one repeated download CTA, long proof page). Secondary: https://satori.marketing/ (logo strip under the hero, slash-flanked captions over scenario cards). Screens in `brand/ref/`; measurements in `brand/reference-tokens.md`, cited below as `tok(a)…tok(g)`.
All facts in §8 are binding for the home page, every inner page and all five languages (en, zh-TW, ja, fr, de). Photographs, copy, wordmarks and client names are our own and fictional; no reference image, UI screenshot, text, logo or page layout is copied.

Landing track (design-plan `rules.landing_track`): home is one long conversion page; the header menu is in-page anchors plus one CTA ("Request an account map", the same label everywhere); inner pages are reached from the footer; newsletter = waitlist page; privacy, terms and thanks pages exist.

---

## 1. Borrowed signature techniques (all three must be obvious at a glance; do not "soften" any of them)

### T1 — Gradient-rim frame: a white rounded panel with a 6px pastel gradient ring holding the main picture
- **Source:** Speeda hero product window and every feature panel (`ref/speeda-first.png`, `ref/scroll-speeda-1800.png`, `ref/scroll-speeda-2700.png`, `ref/scroll-speeda-5400.png`; tok(d)(e)). A white panel, radius 24px, sitting on the #F5F5F5 ground, wrapped by a 6px ring whose colour runs pink #FF9AAE → lavender #B9A4E8 around the frame; no drop shadow; the window inside is a UI screenshot. The same frame holds the hero window, the big explainer panel (880px wide, containing the flow diagram and the comparison table) and each alternating feature screenshot.
- **Ours:** CSS class `sk-frame` on a Group (never on an image directly):
  - `background: #FFFFFF; border-radius: 24px; padding: 6px;` plus the ring as a background layer: `background: linear-gradient(#FFF,#FFF) padding-box, linear-gradient(135deg, #FF9AAE 0%, #FFB3A1 45%, #FFC9A6 100%) border-box; border: 6px solid transparent;` (pink start kept from tok(a); the lavender end is replaced by a warm peach #FFC9A6 so the ring stays in the vermilion family — §6).
  - Inner content (photo or panel content) radius 18px (`24 − 6`), `overflow: clip`.
  - No box-shadow (tok(d) "no drop shadow"). The frame always sits on #F5F5F5 or #FFFFFF, never on a photo.
  - Variants: `sk-frame--window` (holds one photograph, `object-fit: cover`), `sk-frame--panel` (holds a white content panel, padding 56px 64px inside, used for the H4 comparison panel exactly like Speeda's 880px explainer frame).
- **Home uses:** H1 hero photo (KV), H4 comparison panel (880px), H5 three case windows, H10 request photo. Four blocks.
- **Do not weaken:** the ring must be visible as a coloured 6px gradient (not a 1px border, not a grey outline, not a shadow); radius 24px outer; the white gap between ring and photo is not required (Speeda's inner window is flush), but the photo must be clipped to radius 18px. Never replace the frame with a plain rounded image.

### T2 — Red bar + key phrase + slanted number tag above every heading
- **Source:** Speeda section and feature titles (`ref/scroll-speeda-1800.png`, `ref/scroll-speeda-5400.png`; tok(b)(f)). A short red bar with a slanted right end sits above each feature heading (left-aligned); headings are ink with one phrase in red; numbered items carry a red parallelogram tag with white "01", "02"; list items use red check marks.
- **Ours:** on every H2 and H3 of the site:
  - Bar `sk-bar` (an empty paragraph/Group, `aria-hidden`, written in block markup): **28 × 6px**, #D63A2F, `clip-path: polygon(0 0, 100% 0, calc(100% - 6px) 100%, 0 100%)`, margin-bottom 20px. Left-aligned on left-aligned headings; centred on centred headings.
  - Key phrase: one `<mark class="sk-key">` per heading — `background: none; color: #D63A2F` on light ground, `color: #FF6A5C` on charcoal (contrast, §6). Written in the block markup so each language marks its own phrase.
  - Number tag `sk-tag`: inline-block, height 22px, padding 0 12px 0 8px, #D63A2F, white Manrope 0.75rem/22px 700 tabular, `clip-path: polygon(0 0, 100% 0, calc(100% - 8px) 100%, 0 100%)` — on offers 01–03, the five method moves 01–05, case numbers 01–03, FAQ numbers.
  - Check list `sk-checks`: each `li` has a 14px vermilion check (inline SVG background, 2px stroke) at left, text 1rem/1.8 #191919, 8px gap between items.
- **Do not weaken:** bar must be vermilion, slanted, above the heading (not under it, not a long rule); exactly one key phrase per heading in vermilion; tags slanted, not rounded pills.

### T3 — Proof block: one sentence with a big vermilion numeral, centred over a borderless 6 × 2 logo grid
- **Source:** Speeda hero foot (`ref/speeda-first.png`; tok(c)(e)(f)): white block 205px tall under the hero band; a centred sentence "✓ … **2,500** … companies" with the numeral in red at ~40px inside 16px text; under it 12 customer logos in a 6 × 2 grid, 160px cells, no borders, 40px row gap.
- **Ours (H1 hero foot = the row's `logo-row`):** white block 230px tall, full width. Centred sentence (Instrument Sans 1rem/1.5 500 #191919): "✓ Vertical-software teams in twelve markets have read their next accounts off our walls — **41** account maps since 2019." The check is a 14px vermilion check; **41** = Manrope 3.5rem/1 800 #D63A2F, baseline-aligned, letter-spacing −.02em. Under it the logo grid: 6 × 2, cells 160 × 50 (tok(e)), column gap = (1040 − 6×160)/5 = 16px, row gap 24px (tok(c) 40px reduced to fit 230px), no borders, no background. Logos are **typeset fictional wordmarks** (paragraphs, not images), #191919 at 78% opacity, each in a different weight/case so the grid reads as a logo wall (list and styles in §3).
- **Also on:** About (the proof block with "41 · 12 · 7"), Thanks page (proof block as reassurance), Cases page head foot.
- **Do not weaken:** numeral clearly larger and vermilion; grid borderless and evenly spaced; logos centred under the sentence, not a marquee on desktop.

### Support techniques
- **T4 Twin header pills** (Speeda header, tok(c)(d)): pale pill (#FCE9E6 fill, #D63A2F text) + solid pill (#D63A2F fill, white text), both 44px tall, radius 9999px, Instrument Sans 0.9375rem/600, padding 0 20px; each ends with a 16px icon (pale: down-arrow-to-tray "sample"; solid: arrow). Pale = "See a sample map" → `#method`; solid = "Request an account map" → `#request`. Header is **sticky** (Speeda header sticky, tok(c)), so the one CTA is always on screen; no extra fixed bar.
- **T5 Slash-flanked caption** (SATORI scenario cards, `ref/satori-first.png`): above each H3 offer card a centred caption between two short diagonal strokes: "\ for one market /" — drawn as two 1.5px × 16px vermilion strokes rotated ±25° (inline SVG in markup, `aria-hidden`), caption Instrument Sans 0.9375rem/600 #D63A2F.

### Continuation into inner pages (each technique on ≥4 inner pages)
| Page | T1 gradient-rim frame | T2 bar + key phrase + tags | T3 proof block | T4 header pills |
|---|---|---|---|---|
| About | ✔ head window img-13; studio facts panel framed | ✔ | ✔ "41 maps · 12 markets · 7 people" over the 12-wordmark grid | ✔ |
| Method | ✔ head window img-06; five moves inside one `sk-frame--panel` | ✔ tags 01–05 | — | ✔ |
| Cases | ✔ head window img-11; three case windows | ✔ case tags 01–03 + check lists | ✔ head foot | ✔ |
| Fees | ✔ head window img-10 | ✔ | — | ✔ |
| Request | ✔ head window img-12 | ✔ | — | ✔ |
| Contact | ✔ head window img-15 | ✔ | — | ✔ |
| Newsletter (waitlist) | ✔ head window img-14 | ✔ | — | ✔ |
| Notes (posts list), post | ✔ post featured image framed | ✔ on post H2s | — | ✔ |
| Thanks | — | ✔ | ✔ | ✔ |
| Privacy, Terms | — | ✔ (bar only) | — | ✔ |

**Inner page head (all inner pages except Privacy/Terms/Thanks):** same split as the hero but shorter: height 440px; left 46% #F5F5F5 with a `sk-frame--window` (1.6:1, the Speeda window ratio tok(e)) holding the page's head photo; right 54% #1D1F22 panel with bar + h1 (Instrument Sans 3.5rem/1.1 500 white, key phrase #FF6A5C) + one-line lede (1.125rem rgba(255,255,255,.8)). No logo row (home only). Privacy/Terms/Thanks: white head, bar + h1 3rem #191919.

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** Speeda's first screen is a pale grey band: on the left four underlined keyword chips (market research, competitor analysis, sales prep, new business) above a headline whose product name is painted in a red-to-violet gradient; one red "download" pill under it; in the centre a **product window held in a gradient-rim frame**; under the band a white proof block — a sentence with a big red "2,500" over a borderless 6 × 2 grid of customer logos; the header carries twin pills (pale trial + solid download). Story: *every piece of research, deep, correct and simple, in one place — and 2,500 companies already work this way.* Signature motion: the product-name phrase receives its colour in **one sweep** (background slides across hard stops, 0.7s, delay 0.7s, `cubic-bezier(0.43, 0.05, 0.17, 1)`, tok(g)); UI transitions at 0.3s `cubic-bezier(0.26, 0.06, 0, 1)`.

**(2) Our translation (account-based marketing consultancy for vertical-SaaS firms whose pipeline is still a spreadsheet; same composition idea, same motion idea; image type = photograph, because our product is a physical wall, not software).** Speeda's framed product window becomes the thing we actually deliver: **a wall-sized account map** — rows of blank white index cards pinned in columns by market segment on a white wall, vermilion string linking accounts that share a buyer, small vermilion pins on the first twenty, and two consultants standing at it (one pointing at a card, one holding a new card). It sits in the same gradient-rim frame on the left. The keyword chips become the four vertical markets we map most. The headline names the promise — "Name the next **sixty accounts**." — and the colour sweep becomes a vermilion highlight that fills behind "sixty accounts." once on first view (same timing and easing). The red download pill becomes "Request an account map". The proof block keeps its form: "**41** account maps since 2019" over twelve fictional client wordmarks. Story: *your next sixty accounts, named on one wall, before you spend a cent on outreach — and teams in twelve markets already sell from one.* The photo drifts slowly in parallax inside its frame (our scroll-driven stand-in for the product window's live UI).

**(3) KV checklist (all visible in the first screen at 1440×900; #1, #2, #3, #4 also at 390×844)**
| # | Reference element | Our version | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Product window in a gradient-rim frame (515px, r24, 6px pink→lavender ring) | Photograph of the wall-sized account map (blank cards in market columns, vermilion strings and pins, two consultants at it) in `sk-frame--window` | left 46% of the hero band on #F5F5F5, frame x 40→630, y 130→600 (590 × 470) | `sp-parallax` on the frame's inner photo Group, `--sp-par: 8%` (mobile 6%); frame and ring static | img-01 |
| 2 | Four underlined keyword chips above the h1 | "Property software · Legal software · Clinic software · Farm software" — 4 text links, 1px underline | top of the charcoal text panel, right column | none | — |
| 3 | Headline with a product-name phrase that gets colour in one sweep | h1 white on charcoal "Name the next **sixty accounts.**"; the phrase gets a vermilion #D63A2F highlight fill that sweeps left→right | charcoal panel, under the chips, vertically centred block | theme CSS sweep once on load: `background-size 0% → 100%`, 0.7s, delay 0.7s, `cubic-bezier(.43,.05,.17,1)`; reduced motion / `?sp-static` / editor = filled | — |
| 4 | Single red download pill | Solid vermilion pill "Request an account map" + 36px circle-arrow; quiet text link "See a sample map" beside it | under the h1 and lede | hover: arrow slides out right and back in from left, 0.3s `cubic-bezier(.26,.06,0,1)` | — |
| 5 | Stat sentence with big red numeral over a 6 × 2 logo grid | T3 proof block: "✓ … **41** account maps since 2019" + 12 fictional client wordmarks | hero foot, full width white, y 650→880 | none (static grid) | — |
| 6 | Twin header pills (pale + solid) | T4: pale "See a sample map" + solid "Request an account map" in a sticky white 80px split header | header right, y 0→80 | header colour/background 0.3s / 0.6s (tok(g)) on hover | — |

The scene is mandatory: img-01 must show the **wall of pinned cards with vermilion string and at least one person at it**. A generic meeting, a laptop with a dashboard, sticky notes on glass or a whiteboard of scribbles is a fail. Cards are blank (no text) by STYLE; the "logos" on the map are abstract grey marks only.

---

## 3. First-screen composition

**hero_composition: split-photo-left · hero_text: beside-photo · hero_footer: logo-row · hero_fingerprint: split-photo-left/beside-photo/logo-row**

- **split-photo-left:** block `sk-hero` = Group, full width, `display: grid; grid-template-columns: 46fr 54fr; grid-template-rows: clamp(480px, calc(100svh - 80px - 250px), 570px) auto;` (570 = Speeda hero band, tok(c)). Row 1 col 1 = Group `sk-hero__media`, background #F5F5F5 (tok(a) ground), padding 0 32px 0 40px, flex centred vertically. Inside: `sk-frame sk-frame--window` 100% wide (590px at 1440), `aspect-ratio: 590 / 470`; inside the frame a Group `sk-hero__photo sp-parallax` (`--sp-par: 8%`, `overflow: clip`, radius 18px) whose `figure>img` is img-01, `object-fit: cover; object-position: 45% 40%`. The photo is the subject of the left half; no text, badge or label on it.
- **beside-photo:** row 1 col 2 = Group `sk-hero__copy`, background #1D1F22, padding 64px 80px 64px 72px, flex column, `justify-content: center`. Contents:
  1. Keyword chips (KV 2): 4 links, Instrument Sans 0.875rem/1.75 500, letter-spacing .015em (tok(b) 14px/24.5/0.21px), white at 88%, `text-decoration: underline; text-underline-offset: 6px; text-decoration-thickness: 1px; text-decoration-color: rgba(255,255,255,.5)`, gap 16px, margin-bottom 28px. Each → `#cases`.
  2. h1 (KV 3): "Name the next <mark class="sk-sweep">sixty accounts.</mark>" Instrument Sans **4.5rem/1.1**, weight 500, letter-spacing −.005em, white. `.sk-sweep`: `color: #FFFFFF; background: linear-gradient(#D63A2F, #D63A2F) no-repeat 0 88% / 100% 0.9em; padding: 0 .08em; box-decoration-break: clone`. Animation (theme CSS, inside `@media (prefers-reduced-motion: no-preference)` and `html.sp-js:not(.sp-no-motion)`): `@keyframes sk-sweep { from { background-size: 0% 0.9em } to { background-size: 100% 0.9em } }`, `animation: sk-sweep .7s cubic-bezier(.43,.05,.17,1) .7s both`. Text is always white and readable before, during and after the sweep.
  3. Lede: "We map the companies your vertical software should sell to next — named, ranked and pinned on one wall — then spend a morning with your team deciding who calls whom." Instrument Sans 1.125rem/1.75 400, rgba(255,255,255,.80), max-width 30rem, margin 28px 0 36px.
  4. CTA row (KV 4): solid pill `sk-cta` "Request an account map" (#D63A2F, white, Instrument Sans 1rem/600, height 52px, padding 0 8px 0 28px, radius 9999px, with a 36px circle-arrow inside at the right: circle 1px rgba(255,255,255,.6), 12px arrow) → `#request`; then text link "See a sample map" (white, 1rem/500, underline offset 6px) → `#method`, gap 28px. Hover on pill: background #B82A20 0.3s `cubic-bezier(.26,.06,0,1)`; arrow `translateX(100%)` out and back in from `-100%` (tok(f)(g)).
- **logo-row:** row 2 spans both columns: Group `sk-proof` (T3), background #FFFFFF, height 230px, padding 32px 80px 36px, `border-top: 1px solid #E5E5E5`. Sentence (centred) then grid `max-width: 1040px; margin: 20px auto 0; display: grid; grid-template-columns: repeat(6, 160px); justify-content: space-between; row-gap: 24px`. The 12 fictional wordmarks (paragraph text, centred in 160 × 50 cells, `color: rgba(25,25,25,.78)`):
  1. "PELLISAND" — Manrope 1.125rem 800, letter-spacing .12em
  2. "nordquill" — Instrument Sans 1.375rem 600 lowercase, −.02em
  3. "Ferrowick" — Instrument Sans 1.25rem 700 italic
  4. "VETMORA" — Manrope 1rem 700, .28em (case 01)
  5. "Quorvel." — Instrument Sans 1.375rem 500
  6. "Stilbridge" — Manrope 1.25rem 300, .04em (case 03)
  7. "OXENDALE" — Instrument Sans 1rem 700 (stretch 85% if available), .2em
  8. "pinecrate" — Manrope 1.375rem 800 lowercase, −.03em (case 02)
  9. "Velloway" — Instrument Sans 1.25rem 400, .02em, with a 10px vermilion dot before it (the only coloured mark)
  10. "MARROWFIN" — Manrope 0.9375rem 600, .3em
  11. "Cindrel" — Instrument Sans 1.5rem 700, −.03em
  12. "Abbotsfold Systems" — Instrument Sans 1rem 500, 2 lines
  All names are invented (§8); no real company names, no image logos.
- **Header (nav: split; one menu only):** sticky (`position: sticky; top: 0; z-index: 50`), height 80px (tok(c)), #FFFFFF, `border-bottom: 1px solid #E5E5E5`, padding 0 40px, `display: grid; grid-template-columns: 1fr auto 1fr; align-items: center`. **Left:** the single Navigation block with six in-page anchors "Why · Offers · Method · Cases · Fees · FAQ" (Instrument Sans 0.9375rem/500 #191919, gap 28px, `justify-self: start`). **Centre:** wordmark "Sakiyomi Partners" (Instrument Sans 1.375rem/1 600, −.01em, #191919) preceded by a 22px mark: three 6px vermilion squares in a stepped diagonal (inline SVG = "cards on a wall"). **Right** (`justify-self: end`): the T4 twin pills (gap 12px) and the language switcher (Manrope 0.8125rem 600 caps). Below 1200px: wordmark left, solid pill (label shortened in markup to "Request a map") + menu toggle right (overlay menu, same Navigation block); pale pill hidden. On inner pages the anchors point to `/#why` etc. Header hover: colour 0.3s, background 0.6s (tok(g)).
- **Vertical budget at 1440×900:** header 0→80 · hero band 80→650 (570) · proof block 650→880 (230) = 880 ✔. All six KV items above the fold.
- **1280×800:** band `calc(100svh - 80 - 250)` → 470 (min 480 → 480), proof 230 → 790 ✔; h1 `clamp(3rem, 3.4vw + 1rem, 4.5rem)` ≈ 3.7rem; frame scales with the column.
- **Mobile 390×844:** header 64px sticky (wordmark + "Request a map" pill 36px + menu toggle). Then, in flow: `sk-hero__media` (#F5F5F5, padding 16px) with the frame 358 × 239 (3:2), parallax kept `--sp-par: 6%`; then the charcoal copy panel (padding 32px 20px 36px): chips wrap in 2 lines (0.8125rem), h1 2.5rem/1.12 (3 lines), lede 1rem, CTA pill full width 52px, text link under it; then the proof block: sentence 0.9375rem with numeral 2.5rem, wordmarks in a 3 × 4 grid (cells 110 × 44, sizes ×0.8). No vertical text, no absolutely positioned label over any text; nothing overlaps.
- **First-screen saturated share:** target **8–15%** (vivid limit 55%, `scripts/check-first-screen.py`). Sources: header solid pill, hero CTA pill, h1 highlight, numeral 41, vermilion strings/pins inside img-01, the Velloway dot. Charcoal (#1D1F22) and #F5F5F5 count as neutral. Vividness comes from vermilion on charcoal at high contrast (allowed form of "vivid": dark ground + vivid accent); do not retreat to beige or grey-tinted accents.

---

## 4. Home blocks (order fixed; anchors in brackets)

| # | Block (pattern slug) | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 0 | header | sticky split nav + T4 pills | §3 | — | — |
| H1 | hero (`#top`) | the KV and the offer | split-photo-left / beside-photo / logo-row (§3) | img-01 | chips + h1 (5 words) + lede (36 words) + CTA + proof sentence + 12 wordmarks |
| H2 | why (`#why`) | why a spreadsheet stalls — the narrative | #FFFFFF, padding 140px 80px, max 1120px, 12-col gap 32px. Cols 1–5: T2 bar + H2 "Your pipeline is <key>still a spreadsheet</key>." (2.25rem) then img-02 in a plain photo (4:3, radius 8px — tok(d) card radius) margin-top 40px. Cols 7–12: three narrative paragraphs (§4.1 p1–p3), 1rem/1.8, then a red-check list of three symptoms ("Every rep keeps their own tab", "The list was last sorted by revenue in 2023", "Nobody can say why account 212 is on it") | img-02 | 2.25rem title + 3 × ≈55 words + 3 checks |
| H3 | offers (`#offers`) | three ways in, numbered | #F5F5F5, padding 120px 80px. Centred T2 bar + H2 "Three ways to <key>start reading a market</key>." Then 3 equal cards (gap 24px, max 1120): above each card a T5 slash caption ("for one market" / "for a second market" / "to keep it current"); card = white, radius 8px, 1px #E5E5E5 (tok(d)), photo top 3:2 (radius 8px 8px 0 0), body padding 28px: `sk-tag` 01/02/03, H3 1.5rem/1.4/500 (tok(b) 24/33.6), 2 lines of text, price line (Manrope 1rem 700 #191919, nowrap) and circle-arrow link "What you get" → /method/. `sp-stagger` on the row, `sp-reveal sp-reveal--up` on each card | img-03, img-04, img-05 | 3 × (title + 28 words + price) |
| H4 | compare (`#method`) | why a wall beats a tab — Speeda's framed explainer panel | #F5F5F5 band continues (no gap; Speeda's frame starts on the grey band and runs into white, `ref/scroll-speeda-1800.png`): the upper 260px of the band is #F5F5F5, the rest #FFFFFF (`background: linear-gradient(#F5F5F5 0 260px, #FFF 260px)`). Centred `sk-frame sk-frame--panel` **880px** wide (tok(c) 880 text column), inner padding 56px 64px. Inside: (a) img-06 as a 16:9 photo, radius 12px, `sp-reveal sp-reveal--wipe` on its wrapper figure's parent Group (clip on the child, §9); (b) centred caption "What changes when the list goes on the wall" (1rem 600) and a centred H2 with red key phrase "<key>Who, why now, who else, first move</key> — on one wall." (2rem); (c) the comparison grid (Speeda's grey vs white columns, `ref/scroll-speeda-2700.png`): 3 columns `120px 1fr 1fr`, 4 rows (Who · Why now · Who else · First move); col 1 = #F0F0F0 cell, label 1rem 600 centred; col 2 header "The spreadsheet" on #F0F0F0 cells, text #555 0.9375rem; col 3 header "<key>The account map</key>" on white cells with 1px #E5E5E5 border, red-check lines 0.9375rem #191919; cells radius 6px, gap 4px. Under the panel: centred circle-arrow link "How the three weeks run" → /method/ | img-06 | caption + title + 8 cells × ≈14 words |
| H5 | cases (`#cases`) | markets already mapped — proof, Speeda's alternating feature rows (`ref/scroll-speeda-5400.png`) | #FFFFFF, padding 140px 80px. Head: T2 bar + H2 "Markets <key>already on a wall</key>." + one line. Then 3 rows, 2 columns 1fr 1fr gap 80px, alternating: row 1 window **right**, text left; row 2 window left; row 3 window right. Window = `sk-frame sk-frame--window` 3:2 (tok(e) case thumbnails 3:2). Text = `sk-tag` "Case 01" + bar + H3 (1.75rem/1.4) "Vetmora: <key>64 clinic groups</key>, ranked" + red-check list (3 lines) + one 40-word paragraph + red text link with circle arrow "Read the case" → /cases/#vetmora (0.875rem, underline, tok(f)). Text columns `sp-reveal sp-reveal--up` | img-07, img-08, img-09 | 3 × (title + 3 checks + 40 words) |
| H6 | session (`#session`) | what the working session is | #F5F5F5, padding 140px 80px, 12-col. Cols 1–7: bar + H2 "One morning, <key>one wall, your team</key>." + 50-word paragraph (§4.1 p4) + agenda as definition rows: 7 rows, 1px #CBCBCB rules (tok(a) mid grey), time Manrope 0.9375rem 700 #D63A2F width 96px nowrap, item 1rem #191919 (§8 agenda). Cols 9–12: img-10 4:5 photo, radius 8px, sticky (`position: sticky; top: 120px`) at ≥1024px. Agenda rows `sp-stagger` + `sp-reveal--up` | img-10 | ≈50 words + 7 rows |
| H7 | wall-band | the moment the map is read | full-bleed Group `sk-band sp-parallax` (`--sp-par: 10%`, mobile 6%), height `min(80svh, 720px)`, `figure>img` img-11 (the long wall seen across the room). Foreground (sibling, not in the moving layer): a white box bottom-left (`left: 80px; bottom: 64px`, max-width 520px, radius 24px, padding 36px 40px, `#FFFFFF`): bar + quote "We stopped arguing about the list and started calling it." (1.75rem/1.4 500 #191919) + attribution "Head of sales, Pinecrate (client, 2025)" 0.875rem #555. Mobile: box moves below the image in flow (no overlap) | img-11 | 11 + 5 words |
| H8 | fees (`#fees`) | what it costs | #FFFFFF, padding 140px 80px. Bar + H2 "Fixed fees, <key>agreed before we start</key>." + one line. **Price table** (§8, 6 rows) full container width (max 1120px): columns Service · What you get · Timing · Fee; fee column `white-space: nowrap; text-align: right; width: 1%`; rows 1px #E5E5E5; service 1.0625rem 600, detail 0.9375rem #555, timing Manrope 0.875rem 600, fee Manrope 1.25rem 800 #191919. First row tinted #FCE9E6 (Speeda "light" row, tok(g) keyframe colour, static here). Under it: notes (excl. VAT; payment terms) 0.875rem #555. No reveal on the table | — | 6 rows + 30 words |
| H9 | faq (`#faq`) | questions | #F5F5F5, padding 120px 80px, max 880px centred. Bar + H2 "<key>Questions</key> we hear first." Then 6 `details` rows (core Details blocks): white, radius 8px, 1px #E5E5E5, gap 12px; summary = `sk-tag` Q1…Q6 + question 1.0625rem 600 + 36px circle plus/minus at right; answer 1rem/1.8 #333 | — | 6 × (q + 45 words) |
| H10 | request (`#request`) | the single way to request an account map | #1D1F22, padding 140px 80px, 12-col. Cols 1–5: `sk-frame sk-frame--window` 4:5 with img-12 (frame on charcoal: the ring sits directly on charcoal, white 6px gap kept by `padding:6px` white so the frame reads as on Speeda). Cols 7–12: bar + H2 white "Request <key>an account map</key>." (key #FF6A5C) + 45-word paragraph (§4.1 p5) + 3 white check lines (what you send: your closed-won list, your market, two dates) + **contact form slot** (§12, dark tokens) with mailto fallback button "Request an account map" → `mailto:maps@sakiyomi-partners.example`. Under it 0.875rem rgba(255,255,255,.7): "Mara or Daniel replies within one working day." No reveal | img-12 | ≈90 words |
| F | footer | address, hours, inner pages | #191919 (tok(a) ink as ground), padding 72px 80px 40px, white text. 4 columns Instrument Sans 0.875rem/1.8: wordmark + 2-line description; address + hours; pages (About · Method · Cases · Fees · Request · Notes · Map Briefing (newsletter) · Contact); legal (Privacy · Terms) + language switcher. Bottom row 0.75rem rgba(255,255,255,.6): "© 2026 Sakiyomi Partners · Norrbridge". Footer links to the Newsletter page; no second form slot | — | — |

**Photo positions on home: 12** (img-01 … img-12; ≥8 ✔), all distinct, none repeated on the page.
**Home words (en):** H1 ≈60 + H2 ≈190 + H3 ≈110 + H4 ≈130 + H5 ≈180 + H6 ≈110 + H7 ≈16 + H8 ≈90 + H9 ≈300 + H10 ≈90 ≈ 1,270 (≥250 ✔; H2 three paragraphs + H6 + H10 = ≥3 narrative paragraphs ✔).

### 4.1 Narrative paragraphs (draft; rewrite freely, keep the facts)
1. (H2) "Most vertical-software companies we meet have a good product and a pipeline that lives in a shared spreadsheet: four hundred rows, sorted by revenue the year someone exported them, with a column for notes nobody reads."
2. (H2) "The trouble is not the tool. A list cannot show that three clinic groups share one buyer, that a property firm just opened a second region, or that your best customer's former finance lead now runs purchasing somewhere else."
3. (H2) "A wall can. We put every account worth considering on one, in columns by segment, with string between the ones that are connected. Then your team stands in front of it and the next sixty accounts become obvious."
4. (H6) "The working session is a half-day with your founders, sales and marketing in front of the finished wall. We walk it, argue about it, rank the first twenty and leave with a named owner and a first move for each."
5. (H10) "Send us your closed-won list, the market you want to grow in and two dates that suit your team. We reply within one working day with a short call slot and a sample map from a market close to yours."

### 4.2 Comparison with recent homes (structure must not repeat)
| Theme | Home order |
|---|---|
| Henshu Studio | split-photo-right hero on slate panel + masthead row, fixed issue rail · studio note · case essay (stage + board) · dark ruled cover shelf · case essay mirrored · flat-plan strip of five spreads · parallax press band · case essay · commission with fee lines · inset dark letter band |
| Enshu Academy | full-bleed photo hero with log lines and tick strip · drill-day timeline · masonry scenario cards · ghost statement band · facilitator square row · cohorts split · letter + contact |
| Shokan Studio | sunflower-field hero with circle photo and stamps · bubble chips over a card row · lifecycle node map · listing |
| Kikaku Office | slit-opened emerald photo hero · dashed centre spine with hanging cards · grey band of device frames · fees + cases · parallax band + booking |
| **Sakiyomi Partners** | **sticky split header with twin pills · split hero (framed photo on pale left, charcoal copy right) + proof sentence over 6 × 2 wordmark grid · why (narrative + photo) · three numbered offer cards with slash captions · one 880px gradient-rim explainer panel with a grey-vs-white comparison grid · three alternating framed case windows with red-check lists · session agenda rows + sticky photo · parallax wall band with white quote box · full-width fee table · FAQ details rows · charcoal request band with framed photo + form** |

Why not alike: Henshu is the only other split hero, but it is photo-right on a solid slate panel with a typeset masthead row and a fixed side rail; ours is photo-**left inside a gradient-rim frame on a pale ground**, copy on charcoal, and the foot is a **centred stat sentence with a big vermilion numeral over a borderless 6 × 2 grid** (Henshu: 7 hairline-ruled cells, no sentence). No recent home has a framed comparison panel, slanted number tags, slash-flanked captions, twin header pills or a details FAQ; Kikaku's "device frames" are grey device mockups in a band, not rimmed photo windows; Enshu's and Kikaku's timelines/spines are absent here (the session is a definition list of times). Our only dark band is the closing request band with a form, not a shelf of cards.

---

## 5. Inner pages (12 pages + Notes list + 3 posts; reached from the footer; header stays anchors + CTA, anchors become `/#why` etc. on inner pages)

| Page | Slug | Key content | Techniques | Images (no repeat within the page) | Form |
|---|---|---|---|---|---|
| About | about | founded 2019 by Mara Lindqvist after eight years selling vertical software; why walls not dashboards; how we work (one map lead per client, never more than four sprints at once); the seven people (§8) as a 4 + 3 grid of name, role, one sentence — text cards, no portraits needed; studio facts | head T1; T2; T3 proof block "41 · 12 · 7" + 12 wordmarks | head img-13; img-02, img-10 | — |
| Method | method | the five moves over three weeks (§8) inside one 880px `sk-frame--panel`: each move = tag 01–05 + H3 + what we do + what you receive + duration; then what we need from you; then the sample-map description (what is on the wall: segments, connectors, the first twenty) | head T1; T2 tags; T1 panel | head img-06; img-03, img-05, img-16 | — |
| Cases | cases | three cases (§8) as long rows: market, who came, what was on the wall, the working session, what the team did in the next ten weeks (qualitative; no guaranteed figures), one quote; alternating T1 windows | head T1; T2 + checks; T3 at head foot | head img-11; img-07, img-08, img-09 | — |
| Fees | fees | **price table** (§8, 6 rows, full width), what every fee includes, payment terms, what is not included (travel outside Norrbridge, ad spend, tools) | head T1; T2 | head img-10; img-04 | — |
| Request | request | the booking/enquiry page: what to send (closed-won list, target market, two dates), what happens in the next five working days, reply within one working day; **contact form slot** | head T1 (window img-12); T2 + checks | head img-12; img-01 | contact slot + mailto fallback (maps@) |
| Contact | contact | address, office hours, phone, two emails, how to find us (tram 7 to Cardinal Quay, 2 min walk), visits by appointment; **contact form slot** | head T1; T2 | head img-15 | contact slot + mailto fallback (hello@) |
| Newsletter (Map Briefing waitlist) | newsletter | "The Map Briefing": a quarterly early-access note with one market drawn as a sample wall; waitlist, cadence (first Tuesday of Feb, May, Aug, Nov), what each issue contains, privacy line; **newsletter slot** | head T1; T2 | head img-14 | newsletter slot |
| Notes | notes | posts list (role `posts`, empty content): rows with date (Manrope 0.875rem #555, width 140px), category (vermilion 0.8125rem 600), title 1.25rem 500, 1px #E5E5E5 rules, circle arrow right | T2 on the list title | — | — |
| Post | why-sixty-accounts | "Why we stop at sixty accounts" — category Method; tags account-map, vertical-saas; featured image in `sk-frame--window` | T1, T2 | img-16 | — |
| Thanks | thanks | after a request or waitlist: what happens next (3 checks), reply time, a link back to the sample map | T2; T3 proof block | — | — |
| Privacy | privacy | plain privacy notice (what the form collects, retention 12 months, contact) | T2 bar | — | — |
| Terms | terms | engagement terms summary (fixed fees, payment, cancellation 10 working days before the session, IP of the map belongs to the client) | T2 bar | — | — |

theme-meta `pages`: home, about, news (→ notes), article (→ post), category (Method), tag (account-map), newsletter (→ newsletter page), contact (→ contact page). `templates/tag.html` from archive.html. ≥9 reachable pages ✔ (12). Extra short posts: 2026-11-24 Cases "Drawing a market with three buyers per account"; 2026-11-10 Notes "What we pin first on an empty wall".

---

## 6. Colour (Speeda relationships and neutrals kept; accent hue = row vermilion)

| Role | Hex | Share (first screen / page) | Source token |
|---|---|---|---|
| Ground (hero media half, alternate bands) | #F5F5F5 | 20% / 35% | tok(a) Speeda ground #F5F5F5, unchanged |
| White (proof block, cards, sections, header) | #FFFFFF | 30% / 40% | tok(a) #FFFFFF |
| Ink (text on light, footer ground) | #191919 | text / 6% | tok(a) ink #191919 |
| Charcoal (hero copy panel, inner heads, request band) | #1D1F22 | 34% / 10% | row note "white on charcoal"; ink #191919 +2% lightness, slightly cool |
| **Vermilion (accent)** | **#D63A2F** | 8–15% / ≈3% | row hex (vermilion) — replaces Speeda red #E60F3D (see reason below); same roles: CTA pills, bars, tags, key phrases, numeral, checks |
| Vermilion deep (hover, links on white) | #B82A20 | text | tok(a) primary deep #D30030 relationship (−8% lightness of accent) |
| Vermilion on charcoal (key phrases) | #FF6A5C | text | lifted for ≥4.5:1 on #1D1F22 (5.6:1) |
| Tint (pale pill, first fee row) | #FCE9E6 | 1% / <1% | tok(a) tint #FFE8E8, hue shifted to vermilion (same lightness) |
| Mid grey (rules) | #CBCBCB | lines | tok(a) mid grey #CBCBCB |
| Card border | #E5E5E5 | lines | tok(d) card border #E5E5E5 |
| Comparison grey cells | #F0F0F0 | — | tok(a) ground −2% lightness (Speeda's left column cells) |
| Secondary text | #555555 | text | Speeda grey column text (`ref/scroll-speeda-2700.png`) |
| Rim gradient | #FF9AAE → #FFB3A1 → #FFC9A6 | hairline | tok(a)(d) pink #FF9AAE kept; lavender #B9A4E8 → peach #FFC9A6 so the ring stays in the vermilion family |

**Why the accent changes hue:** the row note fixes the palette to vermilion ("vivid — vermilion / white on charcoal") and Speeda's #E60F3D is a crimson (hue ≈347°); #D63A2F (hue ≈4°) keeps Speeda's saturation and lightness band (both ≈ L 50–55%) and every accent role, so the relationship (neutral grounds + one vivid accent used for actions and emphasis) is unchanged. Everything else uses Speeda hexes as measured.
Contrast: white on #D63A2F 4.6:1 ✔ (pill text ≥1rem/600); #B82A20 on white 6.1:1 ✔; #D63A2F on white 4.6:1 (headline key phrases ≥1.5rem only; body links use #B82A20); #FF6A5C on #1D1F22 5.6:1 ✔; white on #1D1F22 16:1 ✔; #555 on #F5F5F5 6.9:1 ✔.
**First-screen saturated share: target 8–15%, hard limit 55%** (vivid). Vermilion is never used as a large background (no vermilion bands); it appears as pills, bars, tags, key phrases, the h1 highlight and the numeral.

---

## 7. Type (font_direction: sans)

- **Latin display + body:** **Instrument Sans** (variable, wght 400–700, wdth 75–100, roman + italic) — Speeda sets everything in one gothic (Shorai Sans, tok(b)); Instrument Sans plays that role. **Latin labels, numerals, tags, prices:** **Manrope** (variable, wght 200–800). Both OFL, self-hosted woff2 in `assets/fonts/`, declared in theme.json `settings.typography.fontFamilies` with `fontFace` (editor iframe and front end load the same files); listed in theme-meta `fonts[].files` with license + `licenseFile`; family names in readme.txt.
- **CJK (sans / gothic direction, no Mincho/Ming serif anywhere):** headings **Noto Sans TC** (zh-TW subset woff2) / **Noto Sans JP** (ja subset woff2), weight 500/700, declared in theme.json `fontFace` (Hokuto/Hada subset workaround; the zh subset script is broken). CJK body uses system gothic (sans) fonts (no bundled CJK family in body stacks; no Japanese font in the zh stack). `palt` on CJK headings (tok(b) Speeda `palt`). style.css uses `:lang(` rules → copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once` it. `check-editor-fonts.mjs` must pass in en and zh-TW.
- **Stacks:**
  - heading en/fr/de: `"Instrument Sans", "Helvetica Neue", Arial, sans-serif`
  - body en/fr/de: `"Instrument Sans", "Helvetica Neue", Arial, sans-serif`
  - label/numeral: `"Manrope", "Instrument Sans", system-ui, sans-serif`
  - `:root:lang(zh*)` heading: `"Instrument Sans", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`; body: `"Instrument Sans", "PingFang TC", "Microsoft JhengHei", "Heiti TC", sans-serif`
  - `:root:lang(ja)` heading: `"Instrument Sans", "Noto Sans JP", "Hiragino Sans", "Yu Gothic", sans-serif`; body: `"Instrument Sans", "Hiragino Sans", "Hiragino Kaku Gothic ProN", "Yu Gothic", sans-serif`
- **Scale** (16px root; source token in brackets):
  | Use | Size / weight / line-height / tracking |
  |---|---|
  | Hero h1 (theme.json `display`) | **4.5rem** / 500 / 1.1 / −.005em (largest text ≥4.25rem ✔) [Speeda h1 32px/1.4 scaled for the landing gate]; 1280 `clamp(3rem, 3.4vw + 1rem, 4.5rem)`; 390 2.5rem |
  | Proof numeral (theme.json `numeral`) | 3.5rem / Manrope 800 / 1 / −.02em [tok(f) red stat numeral ~40px ×1.4]; 390 2.5rem |
  | Inner h1 | 3.5rem / 500 / 1.1; 390 2.25rem |
  | Section H2 | 2.25rem / 500 / 1.4 / .03em [tok(b) h1 3% tracking, 1.4 line-height]; 390 1.75rem |
  | Panel H2 (H4) | 2rem / 500 / 1.4 / .03em |
  | Card / case H3 | 1.5rem (cards) and 1.75rem (cases) / 500 / 1.4 / .03em [tok(b) h3 24/33.6/0.72px] |
  | Body | 1rem / 400 / 1.8, #191919 [Speeda body 16px] |
  | Lede | 1.125rem / 400 / 1.75 |
  | Chips, nav, small links | 0.875rem–0.9375rem / 500 / 1.75 / .015em [tok(b) 14px/24.5/0.21px] |
  | Pills | 0.9375rem (header) / 1rem (hero) / 600 |
  | Tags | Manrope 0.75rem / 700 / 22px, tabular |
  | Prices | Manrope 1.25rem / 800, tabular, nowrap |
- zh-TW / ja: heading sizes ×0.75 (h1 3.375rem), body line-height 1.85, letter-spacing .04em on headings; fr/de `hyphens: auto` and `overflow-wrap: anywhere` on h1 (German compounds in the 618px column). The highlight span in each language wraps its own phrase (the zh-TW and ja phrases are written in the localized demo content, not CSS).

---

## 8. Fixed facts (brand.md must match; identical in every language)

- **Name / what:** Sakiyomi Partners — account-based marketing consultancy for vertical-software (vertical SaaS) companies. We draw a wall-sized account map of a client's next market and run one working session on it.
- **Place:** 4th floor, Wexley House, 12 Cardinal Quay, Norrbridge (fictional). Founded **2019** by Mara Lindqvist. **7** people. **41** account maps drawn since 2019, in **12** vertical markets. One map lead per client; never more than **4** sprints running at once.
- **Hours:** office Mon–Thu 08:30–17:30, Fri 08:30–15:00; closed weekends and public holidays. Working sessions start 09:00. Requests answered within **one working day**.
- **Daily routine (brand.md "day"):** 08:30 the team walks the walls in progress with coffee; 09:00–12:00 account research and card writing; 13:00 one client call per map; 15:00 cards are pinned and strings moved; 17:00 tomorrow's session room is set (wall checked, cards counted).
- **The promise / one CTA:** "Request an account map" (same label in header, hero, H10, Request page; translated per language but one label per language).
- **Method — five moves over three weeks:** 01 Read your closed-won (week 1: your last 24 months of won and lost deals) · 02 Draw the market (week 1–2: segments as columns on the wall) · 03 Name the accounts (week 2: up to 60 named accounts, each a card with why-now) · 04 Working session (week 3: one half-day with your team) · 05 Hand over (week 3: the photographed wall, the ranked list in your CRM fields, and first moves for the top 20).
- **Working session agenda (half-day):** 09:00 Walk the wall · 09:40 Who is missing · 10:20 Break · 10:35 Rank the first twenty · 11:30 A first move per account · 12:20 Owners and dates · 13:00 Close.
- **Price list (6 rows; USD, excl. VAT/sales tax; travel outside Norrbridge billed at cost):**
  | Service | What you get | Timing | Fee |
  |---|---|---|---|
  | Account map sprint | one market, up to 60 named accounts, the working session included | 3 weeks | $9,800 |
  | Second market map | a further market for an existing client, up to 60 accounts | 2 weeks | $6,900 |
  | Working session only | half-day on your own list, wall built from it | 1 week | $2,400 |
  | Account plays, top 20 | written first moves and messages for 20 ranked accounts | 2 weeks | $5,600 |
  | Quarterly map refresh | cards added and removed, one 2-hour review | per quarter | $2,900 |
  | Embedded ABM partner | one of us two days a week with your team | per month | $11,500 |
  Payment: 50% on start, 50% on hand-over; refresh and embedded invoiced monthly. Home H3 shows: 01 Account map sprint $9,800 · 02 Second market map $6,900 · 03 Quarterly map refresh $2,900 per quarter. Home H8 shows all 6.
- **People (7):** Mara Lindqvist — founder and managing partner; Daniel Osei — partner, account research; Hana Kovač — head of mapping (runs every wall); Rafael Duarte — ABM strategist, account plays; Leila Haddad — research analyst; Sven Aaltonen — CRM and data; Amara Nwosu — client lead, working sessions.
- **Cases (3; home H5 and Cases page; clients fictional; no guaranteed results):**
  1. **Vetmora** — software for independent veterinary clinics; market: clinic groups with 3–20 sites; **64** accounts reviewed, 60 pinned; session with 6 people from Vetmora; 2024. Lead: Hana Kovač. Checks: "Clinic groups in two countries on one wall" · "Three buyers mapped per group" · "First twenty ranked in the session".
  2. **Pinecrate** — ordering software for food wholesalers; market: regional wholesalers; **58** accounts pinned; 2025. Lead: Rafael Duarte. Quote (H7): "We stopped arguing about the list and started calling it."
  3. **Stilbridge** — property-management software for housing co-operatives; market: co-ops across **3** regions; **60** accounts pinned; 2026. Lead: Daniel Osei.
- **Proof block:** "41 account maps since 2019", 12 fictional client wordmarks (§3 list): Pellisand, Nordquill, Ferrowick, Vetmora, Quorvel, Stilbridge, Oxendale, Pinecrate, Velloway, Marrowfin, Cindrel, Abbotsfold Systems.
- **Hero keyword markets:** Property software · Legal software · Clinic software · Farm software.
- **Contact:** hello@sakiyomi-partners.example (general, Contact page fallback); maps@sakiyomi-partners.example (requests: home H10, Request page fallback, and newsletter fallback recipient); +00 20 7946 0731. Tram 7 to Cardinal Quay, 2 minutes on foot.
- **Newsletter:** "The Map Briefing" — quarterly early-access note, first Tuesday of February, May, August and November, 08:00.

---

## 9. Scroll effects & parallax

Three effect families on home (limit 3): **parallax**, **reveal-up with stagger**, **reveal-wipe**; plus the hero h1 sweep and hover arrows (theme CSS, not sp classes, not scroll-driven). Set in style.css (variables only; sp-scroll files copied unchanged): `.sp-reveal { --sp-dist: 24px; }`. Speeda UI timing (0.3s `cubic-bezier(0.26,0.06,0,1)`, tok(g)) is used for all hovers.

| Effect | sp-* class | Block | Source (reference) | Trigger / time / easing |
|---|---|---|---|---|
| **Parallax — hero** | `sp-parallax` on `sk-hero__photo` (inside the frame; moving layer = `figure>img` img-01); the frame, ring, copy panel and proof block are outside it | H1 | Speeda's live product window inside a static frame (the UI moves, the frame stays) | CSS scroll-driven `animation-timeline: view()`, sp-scroll.js IO fallback; `--sp-par: 8%` desktop, `6%` <782px; linear |
| **Parallax — wall band** | `sp-parallax` on H7 `sk-band` (`figure>img` img-11); the white quote box is a sibling, not in the layer | H7 (also Cases page head band) | Speeda smooth (Lenis) scroll feel turned into a slow photo drift; no library | `--sp-par: 10%` desktop, `6%` mobile; linear |
| Reveal up + stagger | `sp-stagger` on the row + `sp-reveal sp-reveal--up` on each child | H3 three offer cards; H6 agenda rows; H5 text columns (single `sp-reveal--up`, no stagger) | Speeda `anim-section-title` fade/lift on enter, 0.3s `cubic-bezier(.26,.06,0,1)` (tok(g)) | IO, 24px, sp default 0.8s `cubic-bezier(.23,1,.32,1)`, stagger 0.12s (Speeda's 0.3s is too short for a 24px rise; kept in hovers) |
| Reveal wipe | `sp-reveal sp-reveal--wipe` on the Group that wraps the H4 panel photo (clip on its child figure, never on the observed Group; the frame Group is not observed) | H4; Method page panel photo | Speeda headline colour sweep (0.7s hard-stop sweep, tok(g)) — the same "sweep" read as an image reveal | IO, 1.1s `cubic-bezier(.77,0,.175,1)` (sp default) |
| Hero sweep (not sp) | theme CSS `sk-sweep` keyframe on the h1 `<mark>` | H1 | Speeda gradient sweep (tok(g)) | once on load, 0.7s, delay 0.7s, `cubic-bezier(.43,.05,.17,1)`; final state under reduced motion / `?sp-static` / editor / no-JS |

- No reveal in the hero or proof block, on any form (H10, Request, Contact, Newsletter), the price table (H8, Fees), the FAQ or legal text. **No `sp-marquee`** (SATORI's logo loop would be a 4th effect; the mobile wordmarks are a static 3 × 4 grid instead). No horizontal scrollers.
- `.sp-reveal` on home: 3 (H3) + 3 (H5) + 1 (H4) + 7 (H6) = 14 elements in 4 of 11 blocks (≤60% ✔); hero has 0.
- Parallax kept on mobile at 6%. Verify with `check-parallax.mjs` (≥6px desktop and mobile; ≤1px under reduced motion; ≥3 reveals hidden before entering; none transparent at the bottom).

---

## 10. Images (16; one STYLE for all)

**Imagery: photo** (stage-a IMAGERY = photo → real photography STYLE). Speeda's product window is converted into a photograph of the physical deliverable (the wall), so the image type is photographic throughout; no illustrations.

STYLE: `High-key documentary photograph, bright soft daylight, white and pale grey modern office and meeting rooms, white walls, one consistent clean daylight look, natural skin tones, small vivid vermilion-red accents only from string, round pins or a single card edge, 35mm lens, honest unposed moments of a small business-to-business marketing consultancy at work, diverse adult professionals in plain smart-casual clothing, calm focused mood, generous white space, all index cards, sheets, notebooks and screens blank or showing only abstract grey shapes and blurred marks, no text, no letters, no numbers, no logos, no brand marks, no Japanese elements.`

| id | Subject / composition | Ratio / px | Used on (★ = home) |
|---|---|---|---|
| img-01 | **KV:** a wall-sized account map on a white wall — about 80 blank white index cards pinned in 6 columns, small grey abstract marks on some, vermilion string lines linking several cards across columns, vermilion round pins on about 20 cards; two consultants stand at the wall, one pointing at a card, one holding a new blank card; subject left-centre, wall fills the upper two-thirds | 5:4, 2000×1600 | ★ H1; Request |
| img-02 | A desk with a thick stack of printed spreadsheet pages (rows of grey blurred bars, no legible figures), a highlighter, a closed laptop, a hand flipping a page | 4:3, 1600×1200 | ★ H2; About |
| img-03 | Close-up of hands sorting blank index cards into columns on a white table, one column already pinned on a board behind | 3:2, 1200×800 | ★ H3 card 01; Method |
| img-04 | Two consultants at a white table, blank cards laid in pairs, one placing a vermilion dot sticker on a card | 3:2, 1200×800 | ★ H3 card 02; Fees |
| img-05 | A person on a step stool removing one card from a finished wall and pinning a new one, mid-distance, daylight | 3:2, 1200×800 | ★ H3 card 03; Method |
| img-06 | Wide close-up of one corner of the map wall: columns of cards, vermilion strings crossing, a laptop on a stand below with a blank screen | 16:9, 2000×1125 | ★ H4 panel; Method head |
| img-07 | A small client team (three people) standing at a card wall in a bright meeting room, one marking a card with a pen (marks not legible) | 3:2, 1600×1067 | ★ H5 case 01; Cases |
| img-08 | Two people at a desk on a video call (screen blank-white glow), printed blank account cards fanned out between them | 3:2, 1600×1067 | ★ H5 case 02; Cases |
| img-09 | A long paper map rolled out on a large white table, three people leaning over it, vermilion pins on it | 3:2, 1600×1067 | ★ H5 case 03; Cases |
| img-10 | Working session: five people around a white table with coffee cups and notebooks, the card wall behind them, one person standing at the wall | 4:5, 1200×1500 | ★ H6; Fees head; About |
| img-11 | Wide view across a long white room: the whole account wall on the far side, one person walking past, lots of white floor and wall | 21:9, 2000×857 | ★ H7 parallax band; Cases head |
| img-12 | A hand pinning the first blank card with a vermilion pin onto an empty white wall, a coil of vermilion string on a ledge | 4:5, 1200×1500 | ★ H10; Request head |
| img-13 | The consultancy's room: a long white table, seven chairs, two partly built card walls, tall windows, early morning | 3:2, 1600×1067 | About head |
| img-14 | A printed briefing booklet with a blank cover and a folded paper map insert on a pale desk, coffee, top-down | 3:2, 1600×1067 | Newsletter head |
| img-15 | Bright office entrance corridor with white walls, a plant and a bench, glass door, no signage | 3:2, 1600×1067 | Contact head |
| img-16 | Close-up of blank index cards sorted into piles with vermilion and grey edge marks, a pencil | 3:2, 1600×1067 | Post featured; Method |

16 images (within 12–18). Home uses 12 (★). Each webp ≤300 KB, ≤2000px; 0 cut-outs. Inspect each with Read; regenerate any frame with legible text, numbers on cards, logos, broken hands/faces, or style drift (dark grade, saturated colour beyond the vermilion string/pins). img-01 must pass the KV scene test in §2.

---

## 11. Responsive rules

- **390px:** no vertical text; no absolutely positioned labels over text anywhere in the first screen; hero = framed photo → charcoal copy → proof block, all in flow; header 64px sticky with one pill. H3 cards 1 column; H4 panel padding 24px 16px, comparison grid stacks (each row becomes: label line, "The spreadsheet" block, "The account map" block — headers repeated as small captions in each block); H5 rows window above text (no alternation); H6 photo above the agenda (not sticky); H7 quote box below the image; H10 photo above form. No horizontal overflow at 390, 800 and 1280.
- **782–1199px:** hero keeps the 46/54 split (h1 clamp), proof grid 4 × 3; header collapses to wordmark + pill + menu toggle (<1200px).
- **Price table** (home H8 and Fees) at ≥782px: **full container width** (max 1120px), 4 columns, fee column `white-space: nowrap; text-align: right; width: 1%`, never clipped at 800 or 1280 (Timing column `white-space: nowrap` too; "What you get" takes the remaining width and wraps). **Every table at <782px stacks:** each row becomes a block — service (1.0625rem 600), detail line, then "Timing · Fee" on one line with the fee right-aligned and nowrap. Same rule for the H4 comparison grid and any table in posts.
- Agenda rows: time column 96px nowrap at every width.
- FAQ summary text wraps; the circle icon never overlaps text (grid `auto 1fr 36px`).

---

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)

- Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, its CSS and editor JS unchanged to `assets/`; `require` it in functions.php. Read `pipeline/assets/forms/README.md`. Each form is its own dynamic block via `shippress_form_slot`; **never in the first screen** of any page (home H10 is the last block; Request/Contact/Newsletter forms sit under the 440px head and an intro); **no sp-reveal** on any form or its wrapper.
- **Home H10, Request page (booking/enquiry), Contact page:** `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )` with `$fallback` = `ob_start()`-buffered literal button markup, class and href kept: H10 and Request → "Request an account map" → `mailto:maps@sakiyomi-partners.example?subject=<forms_contact_subject>`; Contact → "Write to us" → `mailto:hello@sakiyomi-partners.example?subject=<forms_contact_subject>`. Never a link to /contact/. With CF7/WPForms the plugin form renders; recommended fields for site owners: name, company, work email, role, target market (select: property / legal / clinic / farm / other), number of accounts on your current list, CRM used, two preferred session dates, message, consent checkbox.
- **Newsletter page (standalone waitlist, not an alias of Notes):** `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'maps@sakiyomi-partners.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )`. Without plugins: required `type=email` field + submit "Join the waitlist"; native mailto POST carrying the entered address; visible notice "This opens your email app to send the request. You are not on the list until we reply." MailPoet (explicit id) / Mailchimp for WP first; CF7/WPForms only via an explicit newsletter form id. No subscribe area on home (one CTA) or in the footer (footer links to the page).
- **Tokens** (style.css maps theme.json tokens to `--sp-form-*`):
  - Light ground (Request/Contact/Newsletter on #FFFFFF / #F5F5F5): `--sp-form-surface #F5F5F5` (Speeda form fields are pale grey fills on white, `ref/speeda-first.png`), `--sp-form-text #191919`, `--sp-form-border transparent` (1px #CBCBCB on #F5F5F5 grounds), `--sp-form-accent #D63A2F`, `--sp-form-on-accent #FFFFFF`, `--sp-form-focus #B82A20` (2px outline, 2px offset), `--sp-form-radius 8px` for inputs and 9999px for submit (Speeda pill).
  - Dark ground (H10 #1D1F22): surface #FFFFFF, text #191919, border transparent, accent #D63A2F, on-accent #FFFFFF, focus #FF6A5C 2px outline 2px offset; labels/notice inherit white at 86%.
  - Fields: 48px tall (Speeda fields ~47px), padding 0 16px, Instrument Sans 1rem; label above (0.875rem/600, 8px gap); placeholder #8A8A8A; textarea min 140px; select with 12px chevron; checkbox/radio 20px, `accent-color` = accent. Submit 52px, full width on mobile, with the circle arrow.
  - Error: text + 2px left border #B3261E (light) / #FF8A80 (dark), message 0.875rem under the field; success: #1E6B45 on #E6F2EB (light) / #A8DDBF text (dark). Scope all CSS to plugin classes and `.sp-newsletter-fallback`; no global input/form selectors.
- **i18n (five languages; semantic keys in inc/i18n/en.php; extract with `L10N_SEMANTIC=1`):** `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email` (fallback label), `forms_contact_subject`, `forms_name`, `forms_company`, `forms_role`, `forms_market`, `forms_accounts`, `forms_crm`, `forms_dates`, `forms_message`, `forms_consent`, `forms_error_required`, `forms_error_email`, `forms_success`. Translate the dynamic block attributes, not only visible pattern text. Pass `form-runtime-check.php` in five languages and `repo-gates.sh forms`; check real CF7 at 390px and desktop on light and dark grounds without submitting.

---

## 13. Home acceptance checklist

1. Sticky white 80px split header: six anchor links left, wordmark + stepped-squares mark centre, twin pills right (pale #FCE9E6 "See a sample map" + solid #D63A2F "Request an account map"); exactly one Navigation block.
2. Hero split: left 46% #F5F5F5 with img-01 (card wall + vermilion strings + two people) inside a radius-24 frame with a visible 6px pink→peach gradient ring; right 54% #1D1F22 with 4 underlined keyword chips, h1 "Name the next sixty accounts." 4.5rem 500 white with the vermilion highlight sweep, lede, vermilion pill with circle arrow + "See a sample map" link.
3. Proof block at the hero foot: centred sentence with vermilion "41" at 3.5rem + borderless 6 × 2 grid of 12 typeset fictional wordmarks; all six KV items visible at 1440×900.
4. Every H2/H3 has the slanted 28×6 vermilion bar and exactly one vermilion key phrase; offers/cases/FAQ have slanted number tags.
5. Offers: three white r8 cards with slash-flanked captions, photos, tags 01–03, prices $9,800 / $6,900 / $2,900 per quarter.
6. 880px gradient-rim explainer panel with photo, caption, title and the grey-vs-white comparison grid with red checks.
7. Three alternating framed case windows (Vetmora 64 / Pinecrate 58 / Stilbridge 60) with red-check lists and circle-arrow links.
8. Session block with 7 agenda rows (09:00–13:00) and a sticky 4:5 photo.
9. Full-bleed wall band in parallax with the white quote box outside the moving layer.
10. Fee table with 6 rows, full width, fees nowrap right, not clipped at 800/1280; stacks at 390.
11. Six FAQ details rows.
12. Charcoal request band with framed photo and a working contact slot (mailto fallback "Request an account map" without plugins); no reveal on it.
13. 12 distinct photos on home, no repeats, no cut-outs; first-screen saturated share 8–15% (≤55%).
14. auto-gates pass at 390/800/1280; check-parallax passes (desktop + mobile); no horizontal overflow; reduced motion, `?sp-static` and no-JS show everything (h1 highlight filled).
15. All numbers equal §8 (2019, 7 people, 41 maps, 12 markets, fees, case counts, agenda times).

---

## 14. Similarity table (target ≈80%; values from `reference-tokens.md`)

| Dimension | Reference (token) | This theme |
|---|---|---|
| Ground | #F5F5F5 40% of first screen (a) | #F5F5F5 hero media half + alternate bands (~20% first screen) |
| White | #FFFFFF 30% (a) | #FFFFFF header, proof block, cards (~30%) |
| Ink | #191919 (a) | #191919 text and footer |
| Accent | #E60F3D ~1%, pills, bars, key words, numeral (a) | #D63A2F (row vermilion, same L band) 8–15%, same roles |
| Accent deep / tint | #D30030 hover, #FFE8E8 pale pill (a) | #B82A20 hover, #FCE9E6 pale pill |
| Dark ground | none (a) | #1D1F22 copy panel and request band (row "white on charcoal") |
| Rules / borders | #CBCBCB, cards 1px #E5E5E5 (a)(d) | #CBCBCB rules, cards 1px #E5E5E5 |
| Gradient rim | 6px pink #FF9AAE → lavender #B9A4E8, r24, no shadow (a)(d) | 6px #FF9AAE → #FFB3A1 → #FFC9A6, r24, inner r18, no shadow |
| Hero layout | text col 310px at x80, window 515px at x445, band 570px, logo block 205px (c) | photo window 590px at x40 (left), copy col 618px on charcoal, band 570px, proof block 230px |
| Window ratio | ≈1.6:1 (e) | hero 1.26:1 (fills the split's photo half); inner heads 1.6:1; cases 3:2 |
| Header | 80px sticky, logo left, 6 links, two 44px pills right (c) | 80px sticky, split nav (6 anchors), two 44px pills right |
| Pills | r9999, chip padding 11 16 10 (d) | r9999, 44px header / 52px hero, padding 0 20px |
| Headline | 32px/44.8 w400 3% tracking, product name swept in colour (b) | 4.5rem/1.1 w500 −.005em (landing gate), phrase swept in vermilion |
| Section titles | red bar + ink title with red phrase + 2-digit tag (b)(f) | 28×6 slanted bar + one #D63A2F phrase + slanted Manrope tag |
| Card titles | 24/33.6 3% (b) | 1.5rem/1.4 .03em (cases 1.75rem) |
| Chips / small text | 14/24.5 0.21px, 1px underline (b)(f) | 0.875rem/1.75 .015em, 1px underline offset 6px |
| Stat sentence | 16px sentence, ~40px red numeral, centred (f) | 1rem sentence, 3.5rem Manrope 800 vermilion "41", centred |
| Logo grid | 6 × 2, 160px cells, no borders, 40px row gap (c) | 6 × 2, 160 × 50 cells, no borders, 24px row gap (fits 230px) |
| Content width | 1040px content + 880px text column, 80px side padding (c) | 1040px logo grid / 1120px sections, 880px panel, 80px side padding |
| Section padding | 120 / 140 / 160px (c) | 120px (H3, H9), 140px (H2, H5, H6, H8, H10) |
| Cards | white, r8, 1px #E5E5E5 (d) | white, r8, 1px #E5E5E5 |
| Comparison panel | grey label/left cells vs white right cells with red checks inside the 880px frame (scroll-speeda-1800/2700) | same structure: #F0F0F0 label + spreadsheet cells, white account-map cells with red checks, in the 880px frame |
| Alternating features | framed screenshot alternating sides, red bar, check list, red text link + chevron (scroll-speeda-5400) | framed photo windows alternating, bar, red checks, circle-arrow link |
| Circle arrow | 36px outline, arrow slides out/in 0.3s (f)(g) | 36px, translateX ±100%, 0.3s cubic-bezier(.26,.06,0,1) |
| Motion — sweep | 0.7s, delay 0.7s, cubic-bezier(.43,.05,.17,1), once (g) | identical values on the h1 highlight |
| Motion — UI | 0.3s cubic-bezier(.26,.06,0,1); header bg 0.6s (g) | identical for hovers and header |
| Motion — sections | anim-section-title fade/lift (g) | `sp-reveal--up` 24px + `sp-stagger` 0.12s |
| Motion — scroll | Lenis smooth scroll (g) | not used (rules); `sp-parallax` 8% hero / 10% band instead |
| Form fields | pale grey fills on white, ~47px, red pill submit (speeda-first.png) | #F5F5F5 fills, 48px, r8, vermilion pill submit |
| Imagery | UI screenshots in frames + flat figures (e) | high-key documentary photos of the account wall in the same frames |
