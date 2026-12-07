# Giketsu Advisors — Design spec (stage 1)

Row b49-6 · type business · archetype sticky-media · page_structure metrics-ledger · first_screen top-bottom-halves · nav **centered** · font_direction **serif** · palette_energy **quiet** · **IMAGERY: photo** (low-key documentary, real photography).
Reference: https://www.georgeson.com/us (proxy solicitation and governance advisory — dimmed full-bleed boardroom photo, "How can we help you today?" gateway rows with chevrons, 4 px top-rule news cards, full-bleed promo photo band with centred line + outline button). Secondary: https://www.hermes-investment.com/us/en/ (stewardship — white serif headline with a 100 × 4 green rule, tinted r16 capability cards with the same rule, carousel pills). Screens in `brand/ref/`, measurements in `brand/reference-tokens.md`, cited below as `tok(a)…tok(g)`.
All facts in §8 are binding for the home page, every inner page and all five languages (en, zh-TW, ja, fr, de). Photographs, copy, names and logos are our own; no reference photograph, text, logo or page layout is copied.

---

## 1. Borrowed signature techniques (all three must be obvious at a glance; do not "soften" any of them)

### T1. Seam halves + hanging season flags (Georgeson full-bleed boardroom photo + Hermes serif headline with a short accent rule)
- **Source:** georgeson.com/us first screen (`ref/scroll-georgeson-0.png`; tok(a)(c)(e)): a desaturated boardroom photograph under a ~35 % grey scrim, edge to edge, 760 px tall under a 90 px header; white title 60/72. hermes-investment.com first screen (`ref/scroll-hermes-0.png`; tok(b)(f)): white serif headline 61/61 with a **100 × 4 green rule** under it.
- **Ours (home H1, and every inner page head):** the first screen is cut horizontally at a **seam**: top = full-bleed low-key photograph (img-01), bottom = flat pine slab #1C2822 with the serif headline. A **1 px brass #A8874A line runs along the seam** across the container (x 135→1305 at 1440) and **five paper flags hang from it** on 1 px brass stems of different lengths — the voting season drawn as a timeline (row hero_footer = timeline). Details in §3.
- **Inner pages:** "seam head" = photo strip `clamp(240px, 34svh, 320px)` full-bleed, brass seam line, pine slab (padding 48px 0 56px) with h1 4.25rem white + sage 100 × 4 rule + lede; **two flags** hang from the seam at the right (the page's place in the season, e.g. Fees: "INVOICED · Day 0" / "PAID · Day 30").
- **Do not weaken:** the seam must be a hard horizontal edge (no gradient fade from photo to slab); headline **below** the photo on the solid slab (never on the photo); the brass line visible edge to edge of the container; flags visibly hanging (stems of 4 different lengths), paper-coloured, not pills, not dots.

### T2. Marked-slate gateway rows (Georgeson "How can we help you today?" panel, set beside a sticky photograph)
- **Source:** Georgeson hero gateway panel (`ref/scroll-georgeson-0.png`; tok(f)): 380 px wide, a magenta head 68 px tall ("How can we help you today?"), white rows 105 px tall divided by 1 px rules, line icon left, two-to-three-line question, chevron right.
- **Ours (home H3 "Which vote is in front of you?"):** sticky-media: left 5/12 = sticky photo img-02 (marked slate, 4:5, r0, `position: sticky; top: 110px` at ≥960px) with a caption strip under it; right 7/12 = **gateway panel**: a **pine head bar** (#1C2822, height 68px, padding 0 32px, Source Serif 4 1.375rem/500 white: "Which vote is in front of you?") then **five ruled rows** (min-height 105px, padding 24px 32px, background #FFFFFF, `border-bottom: 1px solid #D5DBD6`, border-left/right 1px same): grid `56px 1fr 24px`: numeral "01"…"05" (Source Serif 4 1.5rem/400 #5A6B62), question (Source Serif 4 1.375rem/1.3 500 #1C2822) + one-line answer under it (IBM Plex Sans 0.9375rem/1.55 #444444), chevron 10 × 16 (1.5px stroke, #1C2822) at right. **Row 03 is "marked"**: background #1C2822, text white, numeral replaced by an **inline SVG tick box** (20 × 20, 1.5px brass #A8874A square with a brass tick) — the slate as a trustee marks it. Hover on any row: background #EEF1EE, chevron moves 4px right, `.16s ease` (tok(g)).
- Rows: 01 "A contested director election" · 02 "A vote on executive pay" · 03 "A merger or asset sale" (marked) · 04 "A shareholder proposal" · 05 "A routine annual meeting". Each links to /mandates/#… .
- **Inner pages:** Mandates (gateway panel of the six fee lines → anchors), Approach (five questions we ask of every item), Cases (three cases as gateway rows → anchors), Request (what you want to talk about, rows link to the form section anchor `#request-form`).
- **Do not weaken:** coloured head bar + white ruled rows + chevrons, one row filled pine with the brass tick box; rows are a single panel with shared 1px rules (not cards with gaps); photo stays pinned while the rows scroll on desktop.

### T3. Ledger rows with double-rule totals (Georgeson 4 px top-rule cards + Hermes tinted cards with 100 × 4 accent rule, reduced to an accountant's ledger)
- **Source:** Georgeson news cards (`ref/scroll-georgeson-900.png`; tok(d)): r0, **4 px top rule** in the primary colour, shadow `0 2px 4px rgba(0,0,0,.12)`. Hermes capability cards (`ref/scroll-hermes-900.png`; tok(d)(f)): tint #EBEEF3, r16, **100 × 4 green rule** under the title.
- **Ours (home H4 "A season, in figures"):** a tinted panel #E3E8E4, radius 16px, padding 56px 64px, **4 px pine top rule** (`border-top: 4px solid #1C2822`), title Source Serif 4 2.5rem/1.3 500 + **sage 100 × 4 rule** (#8DB26A) 20px under it. Then the ledger: rows `grid-template-columns: 1fr 2fr auto`, padding 18px 0, `border-bottom: 1px solid #B9C4BC`: label (IBM Plex Sans 0.8125rem/700 caps .08em #1C2822), note (Plex Sans 0.9375rem/1.55 #444444), figure right-aligned (Source Serif 4 **3.5rem**/1 400, `font-variant-numeric: tabular-nums lining-nums`, `white-space: nowrap`, #1C2822). Above the last row a **brass double rule** (`border-top: 3px double #A8874A`) and the last row label "SEASON TOTAL". Figures `sp-count`.
- **Inner pages:** Fees (price table = ledger with double rule above "Typical first-year total"), Seasons (season ledger per spring/autumn/special), About (firm ledger: founded, people, schemes, meetings), Cases (each case ends in a 3-row ledger with double rule), People (roster ledger: name, desk, seasons covered).
- **Do not weaken:** right-aligned big serif figures on hairline rows; the double brass rule above the total; tinted panel with the 4px top rule and the 100 × 4 sage rule.

### Continuation into inner pages (each technique on ≥4 inner pages)
| Page | T1 seam head + flags | T2 gateway rows | T3 ledger |
|---|---|---|---|
| Approach | ✔ (flags "ITEM READ · Day 14" / "ADVICE ISSUED · Day 24") | ✔ five questions we ask of every item | — |
| Voting seasons | ✔ (all five flags, full version) | — | ✔ three season ledgers |
| Mandates | ✔ | ✔ six mandates → anchors | — |
| Fees | ✔ | — | ✔ price ledger with double-rule total |
| Cases | ✔ | ✔ three cases → anchors | ✔ outcome ledger per case |
| About | ✔ | — | ✔ firm ledger |
| People | ✔ | — | ✔ roster ledger |
| Request | ✔ | ✔ topic rows | — |
| Contact, Newsletter, Journal, post | ✔ | — | — |

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** Georgeson's first screen is a dimmed, desaturated full-bleed photograph of a boardroom — people in suits talking across a long table with glasses and papers — under a transparent white header; a 60px white title with a single services line sits on the left; on the right the **"How can we help you today?" panel** docks over the photo with five chevron rows. Story: *whatever vote a shareholder is facing, there is a route and a person for it — tell us which vote it is.* Hermes adds a low-key photograph under a navy gradient, a heavy white serif headline with a **short green rule**, cards docked at the photo foot and carousel pills. Motion: Georgeson's header turns from transparent to solid on scroll (`.5s all`), hovers `.16s`; Hermes autoplays slides with 0.3s fades and pill dots. Otherwise still and serious.

**(2) Our translation (independent proxy advisory for pension trustees; same composition idea — the boardroom photograph on top; same motion idea — a header that settles solid and a quiet drift; same image type — low-key real photography).** The boardroom becomes **the board table at the end of the day in a pension scheme's office**: a long dark-wood table, an open annual report, a **marked voting slate** (a ballot form with a column of tick boxes, two ticked, no legible text), a fountain pen, a brass desk lamp lit, empty chairs, tall windows at dusk — no faces in focus. Georgeson's gateway "which vote is it?" becomes the **season**: under the photo, the **voting season hangs from the seam as five flags** (record date → ballots out → advice issued → vote cast → results filed), telling the trustee *when* each step lands; the gateway rows themselves come straight after the first screen (T2). The firm headline sits **below the photo** on the pine slab with Hermes' short rule. Story: *trustees vote shares they did not choose; we give written advice on every item of the slate, on a timetable they can see.* Motion: the photo drifts in parallax (Georgeson's still photo made slow), the flags settle on load (12px, staggered), the header turns solid pine after 90px of scroll (Georgeson's header toggle).

**(3) KV checklist (all visible in the first screen at 1440×900; #1, #2, #4 also at 390×844)**
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Georgeson full-bleed dimmed boardroom photo (760 tall, grey scrim ~35 %) | Low-key board table: annual report, marked slate, pen, lit brass lamp, empty chairs, dusk windows; scrim `rgba(14,20,17,.35)` | top 0→560 at 1440×900, edge to edge (x 0→1440) | `sp-parallax`, `--sp-par: 8%` (mobile 6%) | img-01 |
| 2 | Hermes white serif headline 61/61 + 100 × 4 green rule | h1 "We advise. Trustees vote." Source Serif 4 4.75rem/1.0 600 white + sage #8DB26A 100 × 4 rule + lede, on the flat pine slab #1C2822 (below-photo) | slab y 560→900, left column x 135→760 | none (no reveal in hero) | — |
| 3 | Georgeson transparent header over the photo → solid on scroll | Centred header: wordmark centred on row 1, one centred Navigation on row 2; transparent white over the photo, solid #1C2822 after 90px | top 0→90, full width | CSS scroll timeline 0→90px, background transparent → #1C2822 (≈0.3s feel), linear | — |
| 4 | Georgeson "How can we help you today?" gateway rows (a list of situations with chevrons) | Season timeline: 1px brass line on the seam + five hanging paper flags "RECORD DATE · Day 0 / BALLOTS OUT · Day 10 / ADVICE ISSUED · Day 24 / VOTE CAST · Day 31 / RESULTS FILED · Day 52" | seam y 560; flags x 790→1305, hanging 584→700 | flags settle translateY(-12px)→0 on load, 0.5s `cubic-bezier(.2,.7,.2,1)`, 80ms stagger (transform only) | — |
| 5 | Hermes cards docked at the photo foot (single entry point) | One outline button "Request a mandate conversation" — the only CTA wording site-wide | slab bottom-right, x ≈1005→1305, y 812→860 | hover fill only, `.16s ease` | — |
| 6 | Hermes carousel pills 40 × 6 | Three 40 × 4 pills under the flags = the three seasons (spring active brass, autumn, special in rgba(255,255,255,.3)) + label "Spring season" | slab, x 790, y 728 | none (static; they link to /seasons/#spring …) | — |

The scene is mandatory: img-01 must show board table + annual report + **marked slate with tick boxes** + lamp. A generic office, laptop or people shaking hands is a fail.

---

## 3. First-screen composition

**hero_composition: full-bleed · hero_text: below-photo · hero_footer: timeline · hero_fingerprint: full-bleed/below-photo/timeline**

- **full-bleed:** block `gk-hero` = Group full width, `display: grid; grid-template-rows: minmax(420px, 62svh) auto` (row 1 = 560px at 900 tall, capped `max-height: 560px`). Row 1 = Group `gk-hero__photo sp-parallax` (`--sp-par: 8%`, `overflow: clip`, position relative) whose direct child `figure>img` is img-01, `object-fit: cover; object-position: 50% 62%` (report + slate in the lower-centre band), r0, flush to both viewport edges and to the top. Scrim = pseudo-element on the photo Group (outside the moving layer): `linear-gradient(180deg, rgba(14,20,17,.45) 0, rgba(14,20,17,.2) 30%, rgba(14,20,17,.35) 100%)` (tok(e) Georgeson ~35 % scrim). **No text on the photo** except the header.
- **below-photo:** row 2 = Group `gk-hero__slab`, background #1C2822 (flat, no texture), padding 44px 0 40px, container 1170 (x 135→1305), 12-col grid gap 30px. Cols 1–7 (text): eyebrow "Independent proxy advice for pension trustees" (IBM Plex Sans 0.8125rem/700, caps, .08em, #B9C4BC, margin-bottom 16px) → h1 "We advise.<br>Trustees vote." (Source Serif 4 **4.75rem/1.0**, weight 600, -0.01em, #FFFFFF, 2 lines) → sage rule 100 × 4 #8DB26A, margin 20px 0 → lede (IBM Plex Sans 1.125rem/1.56, rgba(255,255,255,.86), max-width 34rem, 2 lines): "Written advice on every item of every slate, for trustees who vote shares they did not choose — independent of the companies we advise on."
- **timeline (hero footer):** the **seam** = top edge of the slab. Group `gk-season` in cols 8–12 (x ≈790→1305), **in flow** (flex row, `align-items: flex-start`, gap 11px, margin-top -44px so it starts exactly at the seam), plus a 1px brass #A8874A line along the seam across the whole container (`border-top` of the slab's inner container, x 135→1305). Each flag = flex column: stem (1px wide brass, heights **24 / 56 / 36 / 72 / 48px**) then tag (width 92px, padding 8px 10px, background #EEF1EE, r0, `box-shadow: 0 2px 4px rgba(0,0,0,.12)` tok(d)): label IBM Plex Sans 0.6875rem/1.3 700 caps .06em #1C2822 (2 lines max) + day Source Serif 4 1rem/1.2 500 #1C2822 ("Day 24"). Flag 3 "ADVICE ISSUED" has a 3px brass top border (our moment). Under the flags (margin-top 20px): three pills 40 × 4, gap 8, r2 (brass, white 30 %, white 30 %) + label "Spring season · 2027" (Plex Sans 0.75rem caps .08em rgba(255,255,255,.7)). Then at the slab's right bottom: outline button "Request a mandate conversation" (border 2px #FFFFFF, r7, padding 13px 26px, Plex Sans 0.9375rem/700 caps .04em, white; hover bg #FFFFFF text #1C2822 `.16s`) → /request/. All flags are `aria-hidden="false"` list items (`<ol>` semantics: a real list).
- **Centred header (nav: centered; one menu only):** `position: fixed; top: 0; left: 0; right: 0; height: 90px; z-index: 50`. Row 1 (height 50): wordmark centred — inline SVG mark (18 × 18: a square tick box with a tick, 1.5px stroke) + "Giketsu Advisors" Source Serif 4 1.375rem/600, -0.005em, white. Row 2 (height 40): **one** Navigation block centred: Approach · Seasons · Mandates · Fees · Cases · About · Contact (Plex Sans 0.875rem/700 caps .04em, white, gap 32px; tok(b) nav 14 caps 700). Language switcher right of row 1 (x 1305 right-aligned, 0.75rem caps). The CTA is **not** repeated in the header (KV 5 is the single CTA in the first screen). Background: transparent over the photo; after scroll solid #1C2822 via `@supports (animation-timeline: scroll())` keyframes `gk-head` (background-color transparent → #1C2822, box-shadow none → `0 1px 0 rgba(255,255,255,.08)`), `animation-timeline: scroll(root block); animation-range: 0 90px`. Without scroll-timeline support, under reduced motion, `?sp-static` or in the editor the header is **solid #1C2822 from the start** (no unreadable state). No scroll listener.
- **Vertical budget 1440×900:** photo 0→560 (header on top) · seam 560 · slab 560→900 (eyebrow 604, h1 624→776, rule 796, lede 820→876; flags 560→700, pills 724, button 812→860). All six KV items above the fold.
- **1280×800:** photo row `62svh` = 496; h1 `clamp(3.25rem, 4.6vw, 4.75rem)`; flags tag width 84px.
- **Mobile 390×844:** header 64px solid #1C2822 (wordmark left 1.125rem, menu toggle right; navigation in overlay). Photo 390×300 (`object-position: 55% 65%`), parallax `--sp-par: 6%`. Brass seam line full width (20px gutters). Flags directly under the seam as a horizontal row inside a container `overflow-x: auto` (no page overflow; no reveal on children), flag tags 96px, stems 12/28/20/36/24px. Then eyebrow, h1 2.75rem/1.05 600 (2 lines), sage rule, lede 1rem, button full width. **No vertical text, no absolutely positioned labels, nothing overlaps the h1.**
- **First-screen saturation:** reference measured ≈3 %; quiet row = min(30 %, reference) → **cap 3 %** (target ≤2 %). Saturated pixels only in the 1px brass line/stems, flag 3's top border, the active pill and the 100 × 4 sage rule; img-01 graded low-key and desaturated (lamp light warm but S < 35 %; deep shadows V < 24 % do not count).

---

## 4. Home blocks (order fixed)

| # | Block (pattern slug) | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 0 | header | centred header, one menu | §3 | — | — |
| H1 | front-hero | the KV, the season | full-bleed / below-photo / timeline (§3) | img-01 | eyebrow + h1 (4 words) + lede (25 words) + 5 flags + CTA |
| H2 | front-intro | who we are, in Georgeson's lead-paragraph voice | #FFFFFF, padding 120px 0, container 1170. Lead paragraph full container width (Plex Sans 1.125rem/1.56 #444444, tok(b) lead 18/28) ≈60 words (§4.1 p1). Under it two columns (6/6, gap 30): left Source Serif 4 2.5rem/1.3 500 #1C2822 "We hold no shares, manage no money and sell nothing to the companies we write about." right paragraph 2 (≈55 words) + underlined link "How we stay independent" (#1C2822, 1px underline offset 4px) → /approach/ | — | ≈135 words |
| H3 | front-gateway | T2 — which vote | sticky-media 5/7 (§1 T2); #EEF1EE ground, padding 130px 0; section title above both columns: "Every slate is different" (2.5rem) + sage rule; caption under img-02: "Slate 14 of 31 this spring — item 3 marked against" (Plex 0.8125rem #5A6B62, 1px rule above) | img-02 | title + 5 × (question + 14-word answer) |
| H4 | front-ledger | T3 — a season in figures | #FFFFFF, padding 120px 0. Cols 1–5: photo img-03 (4:5, r16 like Hermes cards, tok(d)); cols 6–12: tinted ledger panel (§1 T3). Rows: MEETINGS COVERED · "listed companies held by our 23 schemes" · 412 / ITEMS ADVISED · "each with a written recommendation" · 5,318 / AGAINST MANAGEMENT · "items where we advised a vote against" · 611 / NOTES REVISED · "after a company changed its proposal" · 47 / (double rule) SEASON TOTAL · "advice notes sent, spring and autumn 2026" · 5,365. Under the panel: one sentence (Plex 0.9375rem #444444) "Figures for the 2026 seasons; full vote record published each June." | img-03 | title + 5 rows + 14 words |
| H5 | front-mandates | four ways to work with us (Hermes capability cards) | #EEF1EE, padding 120px 0; title "Mandates" 2.5rem + sage rule + 1 lead line; 4 cards in a row (≥1100px; 2×2 782–1099; 1-up <782), gap 24px, each r16, background #E3E8E4, overflow hidden: photo 3:2 top (img-04…07), body padding 24px: title Source Serif 4 1.25rem/1.4 500, sage 100 × 4 rule, 2-line text Plex 0.9375rem/1.55, fee line (Plex 0.875rem 700 #1C2822, `white-space: nowrap`), arrow link "LEARN MORE →" (Plex 0.8125rem/700 caps .04em #1C2822, arrow 12px) centred at card foot (tok(f) Hermes) | img-04, img-05, img-06, img-07 | 4 × (title + 22 words + fee) |
| H6 | front-band | the promise (Georgeson promo band) | full-bleed Group `sp-parallax` (`--sp-par: 10%`), height 447px at 1440 (3.2:1, tok(e)), `figure>img` img-08 + scrim `rgba(14,20,17,.45)` pseudo outside the layer; centred: line "Trustees decide. We put our reasons in writing." (Source Serif 4 2.5rem/1.3 500 white) + sub "Every note signed by the analyst who wrote it." (Plex 1.125rem rgba(255,255,255,.86)) + outline button "Read our voting principles" (2px white, r7, 13/26, caps) → /approach/ | img-08 | 18 words |
| H7 | front-desk | who writes the advice | #FFFFFF, padding 120px 0. Cols 1–5 photo img-09 (4:5, r16). Cols 7–12: eyebrow "The desk", title "Seven people, one desk, no conflicts" 2.5rem, paragraph 3 (§4.1, ≈70 words), then a 3-row ruled list (1px #D5DBD6): "Margit Ellery — founder, head of research" / "Daniel Osei — remuneration and pay votes" / "Jonas Åberg — mandates and trustee briefings", then underlined link "Meet the desk" → /people/ | img-09 | ≈95 words |
| H8 | front-notes | season notes (Georgeson news cards) + subscribe | #F1F1F1 (tok(a) Georgeson news band), padding 120px 0; title centred "Season notes" 2.5rem #1C2822; 3 cards (365 wide, gap 24, r0, #FFFFFF, **4px #1C2822 top rule**, shadow `0 2px 4px rgba(0,0,0,.12)`, padding 30px, min-height 280): date (Plex 0.875rem caps #444444), title Source Serif 4 1.5rem/1.5 500 #1C2822, "Read more" at the foot (Plex 1rem 500 #1C2822 underline). Centred outline button "More season notes" (2px #1C2822, r7) → /journal/. Then a **subscribe row** (margin-top 64px, 1px #D5DBD6 top rule, padding-top 40px, grid 5/7): left "The Slate — our monthly letter" (Source Serif 4 1.5rem) + 1 line; right newsletter slot (§12). No reveal on the subscribe row. | — | 3 titles + 30 words |
| H9 | front-request | the single way to start | #1C2822 slab, padding 120px 0, white text. Cols 1–6: eyebrow "Mandate conversations", title "Tell us which vote is next." (Source Serif 4 3.5rem/1.1 500 white) + sage rule, paragraph 4 (≈55 words), a 3-row ledger on dark (rules rgba(255,255,255,.18); label left, value right nowrap): "First call · 45 minutes, no charge" / "Reply · within 3 working days" / "Core mandate · from €18,000 a year", then **the CTA** solid button "Request a mandate conversation" (bg #FFFFFF, text #1C2822, r7, 13/26, caps 0.9375rem/700) → /request/. Cols 8–12: photo img-10 (4:5, r16) | img-10 | ≈80 words |
| F | footer | address, hours, links | #141C18 (tok(a) dark band), padding 72px 0 40px, 4 columns Plex 0.875rem/1.7 rgba(255,255,255,.8): wordmark + address; desk hours; links (Journal, People, Newsletter, Request, Fees, Cases); emails + phone. Bottom line 0.75rem "© Giketsu Advisors · Harwick". Footer links to the Newsletter page (no second form slot). | — | — |

**Photo positions on home: 10** (img-01 … img-10; ≥8 ✔), all distinct.
**Home words (en):** H1 ≈40 + H2 ≈135 + H3 ≈95 + H4 ≈70 + H5 ≈110 + H6 ≈18 + H7 ≈95 + H8 ≈45 + H9 ≈80 ≈ 690 (≥250 ✔; H2 ×2, H7, H9 = ≥3 narrative paragraphs ✔).

### 4.1 Narrative paragraphs (draft; rewrite freely, keep the facts)
1. (H2) "Giketsu Advisors writes proxy voting advice for the trustees of pension schemes. Twenty-three schemes hold shares through managers they appointed, in companies they did not pick, and each spring and autumn a slate of votes arrives. We read every item, write a recommendation with its reasons, and send it at least seven days before the vote."
2. (H2) "Independence is the whole product. We take no fees from listed companies, run no consulting for boards, hold no positions and manage no money. Our voting principles are published, reviewed with clients every January, and applied the same way to every company on the slate."
3. (H7) "Margit Ellery started the firm in 2011 after twelve years reading annual reports for a trustee board. Today seven of us sit at one desk in Harwick. Each note is written by one analyst, read by a second, and signed by both; when a company changes its proposal before the meeting, we revise the note the same day."
4. (H9) "Write to us with the name of your scheme, roughly how many companies you hold and which vote worries you. Jonas replies within three working days. The first conversation is forty-five minutes and costs nothing; most mandates start the following season."

### 4.2 Comparison with recent homes (structure must not repeat)
| Theme | Home order |
|---|---|
| Henshu Studio | split hero on slate panel + logo row, fixed issue rail · studio note · case essay (stage left) · dark ruled cover shelf · case essay (mirrored) · flat-plan strip · parallax press band · case essay · commission · letter band |
| Enshu Academy | full-bleed hero + tick strip + booking bar · drill-day timeline stage · asymmetric masonry · ghost-word band · facilitator squares · cohort cards · private steps · journal rows · letter/contact |
| Shokan Studio | hero · proof · findings · method · numbers · band · thirty-day · pricing · FAQ · request |
| Kikaku Office | hero · story · day · ninety days · keeps · fees · journal · close |
| **Giketsu Advisors** | **full-bleed photo over pine slab with hanging season flags · lead intro · sticky photo + gateway rows with one marked row · tinted ledger with double-rule total · four tinted mandate cards · parallax promise band · the desk · season notes cards + subscribe · pine request slab** |

Why not alike: no recent home cuts the first screen at a seam with a timeline hanging from it (Enshu's tick strip sits on the photo; Henshu's hero is split left/right); no recent home has a gateway panel with a head bar and a marked row beside a pinned photo; the figures appear as an accountant's ledger with a double-rule total, not a stats strip or numbers panel (Shokan); cards are tinted r16 with a short rule (Hermes), not shelves, squares or masonry; there is no FAQ, no day schedule, no process strip/spine, no case essays.

---

## 5. Inner pages (11 pages + Journal list + 1 post; main menu 7, footer the rest)

| Page | Slug | Key content | Techniques | Images (no repeat within the page) | Form |
|---|---|---|---|---|---|
| Approach | approach | voting principles (board independence, pay, capital, shareholder rights, climate disclosure); how a note is written (read → draft → second read → sign → revise); the five questions we ask of every item; independence rules | T1 head; T2 five questions | head img-11; img-03, img-09 | — |
| Voting seasons | seasons | the season timeline in full (5 flags, Day 0–52, what the trustee receives at each); spring (Mar–Jun), autumn (Sep–Nov), special meetings (any time, 21-day notice) | T1 head (5 flags); T3 three season ledgers | head img-12; img-01, img-16 | — |
| Mandates | mandates | six mandates (§8 fee lines): who it is for, what you receive, deadlines | T1 head; T2 gateway of six → anchors; Hermes cards for each | head img-04; img-05, img-06, img-07, img-13 | — |
| Fees | fees | **price ledger** (§8, 6 rows) with double-rule "Typical first-year total (core mandate + vote record + one briefing) €23,100"; what is included; payment (annual, quarterly in advance); no success fees, no issuer fees | T1 head; T3 price ledger | head img-16; img-10 | — |
| Cases | cases | three cases (§8) — situation, what we advised and why, what the trustees did, ending in a 3-row outcome ledger | T1 head; T2 rows → anchors; T3 ledgers | head img-13; img-05, img-02, img-06 | — |
| About | about | founded 2011, why pension trustees only, independence rules, the desk in Harwick, firm ledger (founded 2011 · 7 people · 23 schemes · 412 meetings a season) | T1 head; T3 | head img-11; img-08, img-14 | — |
| People | people | 7 people (§8): working photo (faces turned away or soft), name, desk, seasons covered — as a roster ledger + three photo rows | T1 head; T3 roster ledger | head img-09; img-03, img-07, img-13 | — |
| Request | request | the booking/enquiry page: what to send (scheme, holdings, the vote), what happens next (§8 process), first call free | T1 head; T2 topic rows → `#request-form` | head img-10; img-02 | contact slot + mailto fallback (mandates@) |
| Contact | contact | address, desk hours (incl. season hours), phone, two emails, how to find us (Harwick Central station, 6 minutes on foot) | T1 head | head img-14 | contact slot + mailto fallback (desk@) |
| Newsletter | newsletter | "The Slate": what each letter contains, cadence, sample outline, privacy line | T1 head | head img-15 | newsletter slot |
| Journal | journal | posts list (role `posts`, empty content) — Georgeson cards (4px top rule) 3-up | — | — | — |
| Post | reading-a-pay-vote | "How we read a pay vote" — category Method; tags pay, remuneration | T1 head (small) | img-16 | — |

theme-meta `pages`: home, about, news (→ journal), article (→ post), category (Method), tag (pay), newsletter (→ newsletter page), contact (→ contact page). ≥9 reachable pages ✔. Extra posts (short): 2026-11-24 Seasons "Autumn 2026: what changed on the slates"; 2026-11-03 Method "Why we publish our vote record"; 2026-10-13 Cases "A contested election, item by item".

---

## 6. Palette (reference relationships kept; main colour re-keyed to pine)

| Role | Hex | Share (page) | Source token |
|---|---|---|---|
| Main / slab / request / header solid | #1C2822 | ~38 % of first screen, ~12 % page | row hex (pine). Replaces Georgeson magenta #93186C: the design plan fixes the pine family and quiet energy for this row; magenta as a large slab would break both — the relationship (one deep brand colour for heads, rules, buttons on white/grey grounds) is kept |
| Ground white | #FFFFFF | ~40 % page | tok(a) Georgeson #FFFFFF, unchanged |
| Ground grey (notes band) | #F1F1F1 | ~8 % | tok(a) Georgeson news band #F1F1F1, unchanged |
| Ground cool (gateway, mandates) | #EEF1EE | ~15 % | Georgeson #F1F1F1 with a pine tint (same lightness) |
| Tint panel / cards | #E3E8E4 | ~8 % | tok(a) Hermes card #EBEEF3, hue to pine, lightness −3 % |
| Dark band / footer | #141C18 | ~6 % | tok(a) Georgeson plum footer #6B104F relationship (darker than main) |
| Body text | #444444 | text | tok(a) Georgeson text #444444, unchanged |
| Heading text | #1C2822 | text | row hex |
| Secondary text | #5A6B62 | text | pine mid |
| Rules on light | #D5DBD6 (rows), #B9C4BC (ledger) | lines | Georgeson 1px rules, pine-tinted |
| Accent brass | #A8874A | ≈1 % (seam line, stems, double rule, tick) | stage-a; stands in for Georgeson's white outline accents on dark |
| Accent sage (100 × 4 rule) | #8DB26A | ≈0.5 % | tok(a) Hermes green rule #7AB800, desaturated for quiet energy |

Contrast: white on #1C2822 ≈ 15:1 ✔; #444444 on #FFFFFF ≈ 9.7:1 ✔; #1C2822 on #E3E8E4 ≈ 12:1 ✔; #5A6B62 on #FFFFFF ≈ 5.8:1 ✔. Brass/sage are never text colours.
First-screen saturation: see §3 (reference ≈3 % → limit 3 %, target ≤2 %).

---

## 7. Type (font_direction: serif)

- **Latin display / headings:** Source Serif 4 (variable, wght 200–900, opsz 8–60; roman + italic). **Latin body / nav / labels / buttons:** IBM Plex Sans (400, 500, 700; roman + 400 italic) — Georgeson pairs a sans body (Arial) with display headings, Hermes a serif display; we follow the row. Both self-hosted woff2 in `assets/fonts/`, declared in theme.json `settings.typography.fontFamilies` with `fontFace` (editor iframe and front end load the same files); listed in theme-meta `fonts[].files` with license (OFL) + `licenseFile`; family names in readme.txt.
- **CJK (Mincho serif):** headings **Noto Serif TC** (zh-TW subset) / **Noto Serif JP** (ja subset), bundled subset woff2 in theme.json fontFace (Hokuto/Hada subset workaround; the zh subset script is broken). CJK body uses system Mincho serif only (no bundled CJK font in body stacks, no Japanese font in the zh stack). style.css uses `:lang(` → copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once` it.
- **Stacks:**
  - heading en/fr/de: `"Source Serif 4", Georgia, "Times New Roman", serif`
  - body en/fr/de: `"IBM Plex Sans", system-ui, -apple-system, "Segoe UI", Arial, sans-serif`
  - `:root:lang(zh*)` heading: `"Source Serif 4", "Noto Serif TC", "Songti TC", "PMingLiU", serif`; body: `"IBM Plex Sans", "Songti TC", "PMingLiU", "MingLiU", serif` (system only)
  - `:root:lang(ja)` heading: `"Source Serif 4", "Noto Serif JP", "Hiragino Mincho ProN", "Yu Mincho", serif`; body: `"IBM Plex Sans", "Hiragino Mincho ProN", "Yu Mincho", serif` (system only)
- **Scale** (16px root; source token in brackets):
  | Use | Size / weight / line-height |
  |---|---|
  | Hero h1 (theme.json `display`) | **4.75rem** / 600 / 1.0, −0.01em (largest ≥4.25rem ✔) [tok(b) Hermes h1 61/61, scaled; Georgeson 60/72]; 1280 `clamp(3.25rem, 4.6vw, 4.75rem)`; 390 2.75rem |
  | Inner h1 | 4.25rem / 600 / 1.04; 390 2.5rem |
  | Ledger figure | 3.5rem / 400 / 1, tabular lining |
  | Request title | 3.5rem / 500 / 1.1 |
  | Section h2 | 2.5rem / 500 / 1.3 (40/52) [tok(b) Georgeson h2 40/52 500] |
  | h3 / gateway head | 1.75rem/1.29 500 [tok(b) h3 28/36]; gateway head 1.375rem/500 |
  | Gateway question | 1.375rem / 500 / 1.3 |
  | Card title | 1.25rem / 500 / 1.4 (20/28) [tok(b) card h3 20/28]; notes card 1.5rem/1.5 |
  | Lead | 1.125rem / 400 / 1.56 (18/28) [tok(b) lead 18/28] |
  | Body | 1rem / 400 / 1.6 Plex (tok(b) body 16/22 → line-height raised for long reading) |
  | Nav | 0.875rem / 700 / caps .04em [tok(b) nav 14 caps 700] |
  | Button | 0.9375rem / 700 caps .04em, padding 13px 26px, 2px border, r7 [tok(d) outline buttons r7 2px 13/26 caps 700] |
  | Eyebrow / ledger label | 0.8125rem / 700 caps .08em |
- zh-TW / ja: heading sizes ×0.75, body line-height 1.85, no uppercase transform (letter-spacing .06em); fr/de `hyphens: auto`.

---

## 8. Fixed facts (brand.md must match; identical in every language)

- **Name / place:** Giketsu Advisors — independent proxy advisory firm for pension trustees. 3rd floor, 11 Cooper's Yard, Harwick (fictional). Founded **2011** by Margit Ellery. **7** people at one desk. **23** pension schemes advised; **412** company meetings and **5,318** items advised in the 2026 seasons; **611** against-management recommendations; **47** notes revised; **5,365** advice notes sent. Advice sent at least **7 days** before each voting cut-off. No issuer fees, no consulting for listed companies, no holdings, no money managed.
- **Hours:** desk Mon–Fri 08:30–18:00; in season (March–June and September–November) Mon–Fri 08:30–20:00 and Sat 09:00–13:00; closed public holidays. Replies within **3 working days**; first mandate conversation 45 minutes, free.
- **Daily routine (brand.md "day"):** 08:30 the day's meeting list is read at the desk; 09:00–12:30 analysts read filings and draft notes; 14:00 second reads; 16:30 notes signed and sent to trustees and their managers; 17:30 company changes checked and notes revised the same day.
- **Season timeline (hero flags, Seasons page; relative days per meeting):** Day 0 record date · Day 10 ballots out · Day 24 advice issued · Day 31 vote cast (cut-off) · Day 52 results filed. Seasons: spring (March–June), autumn (September–November), special meetings (any time, on 21 days' notice).
- **Mandate process (Request page):** 01 Write to us → 02 45-minute call within 3 working days → 03 scope letter within 1 week → 04 voting principles agreed in January (or before the next season) → 05 first notes the following season.
- **Price list (6 rows; € per scheme, excl. VAT):**
  | Mandate | Unit | Price |
  |---|---|---|
  | Core mandate — advice on up to 150 meetings | per year | €18,000 |
  | Extended mandate — advice on up to 400 meetings | per year | €34,000 |
  | Contested situation note | per meeting | €4,800 |
  | Voting principles review | one-off | €7,500 |
  | Trustee briefing (half day) | per session | €1,900 |
  | Vote record & annual stewardship report | per year | €3,200 |
  Typical first-year total (core + vote record + one briefing) **€23,100**. Payment annually or quarterly in advance. Home H5 cards: Core mandate from €18,000 a year · Contested situation €4,800 per meeting · Voting principles review €7,500 · Trustee briefing €1,900 per session.
- **People (7):** Margit Ellery — founder, head of research; Daniel Osei — senior analyst, pay and remuneration; Ana Ribeiro — analyst, director elections; Tomasz Wierzba — analyst, mergers and capital; Leila Haddad — analyst, shareholder proposals and climate disclosure; Nkechi Bello — editor of advice notes (second reads); Jonas Åberg — mandates and trustee briefings (replies to requests).
- **Cases (3; fictional schemes, companies unnamed):**
  1. **Northvale Transport Pension Scheme — a contested director election** (spring 2026): two slates for three board seats at a listed logistics company; we advised for two dissident nominees and one management nominee. Lead: Ana Ribeiro. Ledger: items 9 · against management 2 · note revised 1.
  2. **Calder Teachers' Retirement Fund — a pay vote** (spring 2026): new long-term plan at a retailer with targets reset mid-year; we advised against. Lead: Daniel Osei. Ledger: items 14 · against 1 · trustees followed 1.
  3. **Westerly Health Workers' Scheme — a merger** (autumn 2026): all-share merger of two utilities; we advised for, with a written condition on board composition. Lead: Tomasz Wierzba. Ledger: items 3 · for 3 · questions sent to the board 4.
- **Contact:** desk@giketsu-advisors.example (general; Contact fallback); mandates@giketsu-advisors.example (Request fallback and newsletter fallback); +00 20 7946 0731. Harwick Central station, 6 minutes on foot.
- **Newsletter:** "The Slate", monthly, second Monday of each month at 07:30.

---

## 9. Scroll effects & parallax

Three effects (limit 3): **parallax**, **reveal-up with stagger**, **count**; plus two non-sp CSS motions inside the theme (header colour by scroll timeline; hero flag settle on load). Copy sp-scroll unchanged; style.css sets only `.sp-reveal { --sp-dist: 20px; --sp-dur: .6s; }`.

| Effect | sp-* class | Block | Source (reference) | Trigger / time / easing |
|---|---|---|---|---|
| **Parallax — hero** | `sp-parallax` on `gk-hero__photo` (moving layer `figure>img` img-01); slab, flags, header outside | H1; all inner seam heads (`--sp-par: 6%`) | Georgeson's still dimmed boardroom photo given a slow drift; Hermes slide fades (tok(g)) | CSS scroll-driven `animation-timeline: view()`, sp-scroll.js IO fallback; `--sp-par: 8%` desktop, `6%` <782px; linear |
| **Parallax — promise band** | `sp-parallax` on H6 Group (`figure>img` img-08); text siblings, not in the layer | H6; About (img-08 band) | Georgeson promo band (tok(e)) | `--sp-par: 10%` desktop, `6%` mobile; linear |
| Reveal up + stagger | `sp-stagger` on the parent, `sp-reveal sp-reveal--up` on children | H4 ledger rows (5); H5 cards (4); H8 cards (3); H7 text column (single) | Georgeson none (hover .16s) — a quiet 20px rise so the ledger reads line by line | IntersectionObserver, 0.6s, `cubic-bezier(.2,.7,.2,1)` via sp default curve, 20px, stagger .12s |
| Count | `sp-count` on each ledger figure (paragraph inside the revealed row) | H4; Fees total; About ledger | stage-a ledger figures | IO, 1.2s easeOutCubic; final string restored |
| Header (not sp) | theme CSS `gk-head`, `animation-timeline: scroll(root block)`, range 0–90px | site-wide | Georgeson header transparent → solid (`.5s all`, tok(g)) | linear over 90px; solid from the start when unsupported / reduced motion / `?sp-static` / editor |
| Flag settle (not sp) | theme CSS `@keyframes gk-flag` translateY(-12px)→0, **transform only, no opacity**, inside `html.sp-js:not(.sp-no-motion)` + `prefers-reduced-motion: no-preference` | H1 flags | Hermes 0.3s fades | on load, 0.5s `cubic-bezier(.2,.7,.2,1)`, delays 0/80/160/240/320ms |

- **No reveal in the hero** (H1), on forms (H8 subscribe row, Request, Contact, Newsletter), on the price ledger on Fees (count only on the total), or legal text. The mobile flag scroller children get no reveal.
- `.sp-reveal` count on home ≈ 5 + 4 + 3 + 1 = 13 elements in 4 blocks (H4, H5, H7, H8 ≤ 60 % of 9 blocks ✔).
- Parallax kept on mobile at 6 %. Verify with `check-parallax.mjs` (≥6px desktop and mobile, ≤1px under reduced motion; ≥3 reveals hidden before entering, none transparent at the bottom).

---

## 10. Images (16; one STYLE for all)

**Imagery: photo** (stage-a IMAGERY = photo → real low-key photography STYLE; both references are photographic).

STYLE: `Low-key documentary photograph, real location, soft dim window light at dusk plus one warm desk lamp, deep pine-green and charcoal shadows, muted desaturated palette (dark walnut, graphite, paper white, pale sage, a little dull brass), fine film grain, 35mm lens, quiet unposed moment in a modern international pension fund office or advisory firm, diverse adult professionals seen from behind or out of focus, hands at work, calm serious mood, generous dark negative space, printed documents shown with blurred illegible lines only, no text, no letters, no numbers, no legible writing on any paper or screen, no logos, no brand marks, no Japanese elements.`

| id | Subject / composition | Ratio / px | Used on (★ = home) |
|---|---|---|---|
| img-01 | **KV:** long dark-wood board table at dusk seen from the table's end, an open annual report and a **voting slate with a column of tick boxes (two ticked)** in the lower-centre, fountain pen, lit brass desk lamp, empty chairs, tall windows with a dim city; no people | 2:1, 2000×1000 | ★ H1; Seasons |
| img-02 | Close-up: a hand with a pen marking a tick box on a voting slate, lamp light, other boxes empty, no legible text | 4:5, 1200×1500 | ★ H3 sticky; Cases; Request |
| img-03 | Analyst reading a thick annual report with a pencil and small paper tabs, seen over the shoulder, lamp light | 4:5, 1200×1500 | ★ H4; Approach; People |
| img-04 | Stack of annual reports with coloured paper tabs on a dark desk, a notebook beside | 3:2, 1600×1067 | ★ H5 card 1; Mandates head |
| img-05 | Two printed slates side by side on a table, a ruler between them, hands comparing | 3:2, 1600×1067 | ★ H5 card 2; Mandates; Cases |
| img-06 | A bound document (voting principles) open with pencil corrections in the margin, glasses on top | 3:2, 1600×1067 | ★ H5 card 3; Mandates; Cases |
| img-07 | Small meeting room: three trustees around a table seen from behind, a printed briefing pack, evening light | 3:2, 1600×1067 | ★ H5 card 4; Mandates; People |
| img-08 | Wide empty boardroom at night, row of chairs, city lights through floor-to-ceiling windows | 3.2:1, 2000×625 | ★ H6 band; About |
| img-09 | An analyst at a desk seen from the side/back, two dim monitors (unreadable), paper notes, desk lamp | 4:5, 1200×1500 | ★ H7; Approach; People head |
| img-10 | Two chairs at a small round table, an open notebook, two cups, low morning light — a first conversation | 4:5, 1200×1500 | ★ H9; Request head; Fees |
| img-11 | Archive shelves of annual reports in dark binders, a library ladder, low light | 3:2, 1600×1067 | Approach head; About head |
| img-12 | Wall calendar-like planning board with pinned blank cards in rows (no writing), desk below | 3:2, 1600×1067 | Seasons head |
| img-13 | Pension fund trustees' meeting, five people around a table, faces soft/out of focus, papers | 3:2, 1600×1067 | Cases head; Mandates; People |
| img-14 | Office window at blue hour with a desk lamp and a coat on a chair — the desk in Harwick | 3:2, 1600×1067 | Contact head; About |
| img-15 | A folded printed letter beside a cup of coffee on a dark desk, early light (no legible text) | 3:2, 1600×1067 | Newsletter head |
| img-16 | Hands with a pencil checking figures in a bound ledger book, double-ruled lines visible, no legible numbers | 3:2, 1600×1067 | Fees head; Seasons; post |

16 images (within 12–18). Home uses 10 (★). Each webp ≤300 KB, ≤2000px; 0 cut-outs. Inspect each with Read; regenerate frames with legible text/numbers, logos, broken hands/faces, saturated colour or a bright high-key grade.

---

## 11. Responsive rules

- **390px:** no vertical text; no absolutely positioned labels over text in the first screen; hero = header → photo → seam line → flag row (in flow, horizontal scroller inside its own container) → slab text → button. H3: photo not sticky (<960px), sits above the panel at 4:3; panel rows full width. H4: photo above panel; ledger rows stack label + note, figure right-aligned on its own line (2.5rem). H5 cards 1-up. H7/H9 photo above text. H8 cards 1-up; subscribe field and button stack full width. No horizontal overflow at 390, 800, 1280.
- **Price ledger** (Fees) at ≥782px: **full container width** (1170), 3 columns (Mandate | Unit | Price), price column `white-space: nowrap; text-align: right; width: 1%`, never clipped at 800 or 1280; rules #B9C4BC, double brass rule above the total. **Every table at <782px stacks**: each row a block — mandate (Source Serif 4 600), then "Unit · Price" on one line, price right-aligned nowrap.
- H5 fee lines and H9 ledger values: nowrap at every width.
- Header: centred two rows ≥1100px; below 1100px a single 64px row (wordmark left, toggle right).

---

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)

- Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, its CSS and editor JS unchanged to `assets/`; `require` in functions.php. Each form is its own dynamic block via `shippress_form_slot`; **never in the first screen** of any page; **no sp-reveal** on any form or its wrapper.
- **Request page** (`#request-form`, after the topic rows) and **Contact page** (after the address block): `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`, `$fallback` = `ob_start()`-buffered literal button markup: Request → "Write to the mandates desk" → `mailto:mandates@giketsu-advisors.example?subject=<forms_contact_subject>`; Contact → "Write to the desk" → `mailto:desk@giketsu-advisors.example?subject=<forms_contact_subject>`. Never a link to /contact/. Recommended plugin form fields: name, scheme, role (trustee / secretary / adviser), email, phone (optional), approximate number of holdings, the vote you are facing (contested election / pay / merger / proposal / routine), meeting date, message.
- **Newsletter page** (standalone, not an alias of the posts list) and **home H8 subscribe row**: `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'mandates@giketsu-advisors.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )`. Without plugins: required `type=email` + submit; native mailto POST with the entered address; notice "This opens your email app to send the request. You are not subscribed until we reply." MailPoet (explicit id) / Mailchimp for WP first; CF7/WPForms only via an explicit newsletter form id. Footer links to the Newsletter page (no second slot).
- **Tokens** (style.css maps theme.json tokens to `--sp-form-*`):
  - Light ground (#FFFFFF / #F1F1F1): `--sp-form-surface #FFFFFF`, `--sp-form-text #1C2822`, `--sp-form-border #B9C4BC`, `--sp-form-accent #1C2822`, `--sp-form-on-accent #FFFFFF`, `--sp-form-focus #1C2822` (2px outline, 2px offset), `--sp-form-radius 7px` (tok(d) r7).
  - Dark ground (Request page form section on #1C2822 if used): surface #FFFFFF, text #1C2822, border transparent, accent #FFFFFF, on-accent #1C2822, focus #8DB26A 2px outline 2px offset; labels/notices white 86 %.
  - Error: #A1302A text + border (light) / #F2A49C (dark), message 0.875rem under the field; success: #1C2822 on #E3E8E4 (light) / #CFE3C0 text (dark).
  - Inputs 50px tall, Plex Sans 1rem; labels 0.8125rem/700 caps .08em above the field; checkbox/radio 20px, `accent-color` = accent; submit = outline/solid button style (r7, 13/26, caps 700). Scope CSS to plugin classes and `.sp-newsletter-fallback`; no global selectors.
- **i18n (five languages, semantic keys in inc/i18n/en.php, extract with `L10N_SEMANTIC=1`):** `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email`, `forms_contact_subject`, `forms_name`, `forms_scheme`, `forms_role`, `forms_phone`, `forms_holdings`, `forms_vote`, `forms_meeting_date`, `forms_message`, `forms_error_required`, `forms_error_email`, `forms_success`. Translate dynamic block attributes too. Pass `form-runtime-check.php` in five languages and `repo-gates.sh forms`.

---

## 13. Home acceptance checklist

1. Centred header: wordmark centred row 1, one centred Navigation row 2; transparent over the photo, solid pine after 90px scroll (solid from start under `?sp-static`/reduced motion); exactly one menu.
2. Hero: full-bleed img-01 (board table + annual report + **marked slate** + lamp) 0→560, scrim, no text on it, parallax 8 %.
3. Hard seam; pine slab below with eyebrow, h1 "We advise. Trustees vote." 4.75rem 600 white, sage 100 × 4 rule, lede — all below the photo.
4. Brass seam line across the container + five paper flags on stems of different lengths (Day 0/10/24/31/52), three season pills, outline CTA bottom-right; all KV items visible at 1440×900.
5. Intro lead paragraph + independence statement.
6. Gateway panel: pine head bar, five white ruled rows with numerals and chevrons, row 03 filled pine with brass tick box; img-02 sticky at left on desktop.
7. Tinted ledger panel (r16, 4px pine top rule, sage rule) with five rows, right-aligned 3.5rem figures counting, brass double rule above SEASON TOTAL.
8. Four tinted r16 mandate cards with photo, sage rule, nowrap fee, LEARN MORE →.
9. Full-bleed 3.2:1 parallax band with centred line + outline button (text not in the moving layer).
10. Desk block with photo and three named people; season notes: three white cards with 4px pine top rule + outline button; subscribe row with a working newsletter slot (no reveal).
11. Pine request slab with 3 ledger lines and the only solid CTA.
12. 10 distinct photos on home, no repeats, no cut-outs; first-screen saturation ≤3 %.
13. auto-gates pass at 390/800/1280; check-parallax passes desktop + mobile; reduced motion and no-JS show everything; 390 first screen has no vertical/absolute labels.
14. All numbers equal §8 (2011, 7 people, 23 schemes, 412 / 5,318 / 611 / 47 / 5,365, fees, Day 0–52).

---

## 14. Similarity table (target ≈80 %; values from `reference-tokens.md`)

| Dimension | Reference (token) | This theme |
|---|---|---|
| Ground | #FFFFFF header/cards, #F1F1F1 news band (a) | #FFFFFF, #F1F1F1 (notes band), #EEF1EE (pine-tinted F1) |
| Primary | magenta #93186C <3 % first screen, headings/buttons/rules (a) | pine #1C2822 headings/buttons/rules + slab (row requires below-photo slab) |
| Dark band | plum #6B104F footer (a) | #141C18 footer |
| Body text | #444444 (a) | #444444 |
| Accent rule | Hermes green #7AB800 100 × 4 (a)(f) | sage #8DB26A 100 × 4 |
| Tint cards | Hermes #EBEEF3 r16 (a)(d) | #E3E8E4 r16 |
| First-screen saturation | ≈3 % (a) | limit 3 %, target ≤2 % |
| Hero photo | full-bleed 760 tall, desaturated, ~35 % grey scrim (e) | full-bleed 560 tall + slab, low-key, 35–45 % pine-black scrim |
| Headline | Georgeson 60/72 500 white; Hermes 61/61 serif white + rule (b) | Source Serif 4 4.75rem/1.0 600 white + 100 × 4 rule |
| Header | 90px, transparent over photo → solid on scroll (c)(g) | 90px, transparent → solid #1C2822 (scroll timeline) |
| Nav | 14 caps 700 (b) | Plex Sans 0.875rem caps 700 |
| Gateway panel | 380 wide, head 68px coloured, rows 105px, 1px rules, chevrons (f) | head 68px pine, rows min 105px, 1px rules, chevrons, one marked row |
| Cards | r0, 4px top rule primary, shadow 0 2px 4px rgba(0,0,0,.12), 365 wide gap 24 (c)(d) | notes cards r0, 4px #1C2822 top rule, same shadow, 365 wide gap 24 |
| Promo band | 1440×447 (3.2:1), centred white line + outline button (e) | 3.2:1 447px, centred white line + outline button, parallax 10 % |
| Buttons | outline r7, 2px, 13/26, caps 16/700 (d) | r7, 2px, 13px 26px, caps 0.9375rem/700 |
| Type sizes | h2 40/52 500, h3 28/36, card 20/28, body 16/22, lead 18/28 (b) | 2.5rem/1.3 500, 1.75rem/1.29, 1.25rem/1.4, 1rem/1.6, 1.125rem/1.56 |
| Container | 1170 (x 135–1305), text column 760 (c) | 1170, text column 760 |
| Section padding | 120–130px (c) | 120px (H2, H4, H5, H7, H8, H9), 130px (H3) |
| Pills | Hermes 40 × 6 (f) | 40 × 4 season pills |
| Radius | Georgeson 0 / buttons 7; Hermes 16 (d) | photos in hero/band 0; cards, ledger panel, side photos 16; buttons/inputs 7 |
| Motion — header | `.5s all` class toggle (g) | scroll-timeline colour change over 90px |
| Motion — hover | .16s (g) | .16s ease on rows, cards, buttons |
| Motion — content | none (Georgeson); 0.3s fades (Hermes) (g) | parallax 8 %/10 %; reveal-up 20px .6s + stagger .12s; count 1.2s; flags settle .5s |
| Imagery | real office/boardroom photography, desaturated; Hermes low-key under gradient (e) | real low-key documentary photography, no cut-outs |
