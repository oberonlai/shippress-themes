# Sousa Studio: design spec (stage 1 spec, binding for implementation)

Row b47-4 · type **business** (WooCommerce-compatible, not needed; work starts with a brief by email or form) · archetype **asymmetric-masonry** · nav **overlay** · hero **text-left-photo-right** class, composed as **inset-card / below-photo / stats-row** · page_structure **results-first-case-wall** · palette **"sumire" (violet) electric violet #6D28D9 on deep night**, palette_energy **vivid** · font_direction **sans** (Hanken Grotesk / Onest + Noto Sans TC / JP Gothic for CJK) · **Imagery: photo** (stage-a `IMAGERY: photo`; low-key real photography, one STYLE string in §6).
Main reference: **Takram** (https://www.takram.com/). Secondary: **Goodpatch** (https://goodpatch.com/). Tokens: `brand/reference-tokens.md`, cited below as **RT(a)…RT(g)** (sections a–g of that file; "Takram" or "Goodpatch" names which site inside the section). Screens: `brand/ref/takram-first.png`, `brand/ref/scroll-takram-700/1500/2600/4000.png`, `brand/ref/goodpatch-first.png`, `brand/ref/scroll-goodpatch-900/1800/2900/4200.png`.

How the implementer should picture it: **Takram's flush, two-column wall of real project tiles (one big square, a pair of small squares, one flat colour tile with an arc cut-out, captions tucked bottom-left inside each tile) put on a deep night ground, opened by a rounded inset card holding one glowing product dashboard, with the headline under it and a ruled stats row at the foot; then Goodpatch's huge two-tone section word with a dotted filter rail, and Goodpatch's saturated split band with a hairline seam and a ringed lens circle, in electric violet.** Keep these reference features, plainly visible:
- the **flush 4-column tile wall, 12 px gaps, mixed 1:1 / 2:1 tiles, one flat violet tile with a night arc cut-out, two-line captions bottom-left inside each tile** (T1);
- a **giant two-tone section word** (line 1 violet, line 2 night) with a **vertical filter rail whose active item carries a 4 px dot** (T2);
- a **full-bleed violet split band**: left statement ghosted, right statement lit white and right-aligned, a **1 px vertical hairline down the seam** and a **400 px lens circle with three concentric white rings** sitting on it (T3);
- Goodpatch's **white pill** as the one call to action ("Start a brief"), and Takram's tight grotesque headline (ls −0.04em).

All photographs, copy, names, client names and the wordmark are our own. Nothing is taken from either reference: no images, text, logos, 3D shapes, stickers or mascots (Goodpatch's 3D blobs, heart sticker and dog character are **not** used; Takram's cobalt whale-like shape is **not** used).

---

## 0. Fixed brand facts (identical on every page and in every locale; brand.md is written from this list)

- **Name**: Sousa Studio. Named after the founder, **Marta Sousa**; the name also happens to sound like the Japanese word *sōsa*, "operating", the moment a person operates a screen. About explains this once, in English. Wordmark: plain text "Sousa Studio" in Hanken Grotesk 700, 1.25rem, ls −.02em, white on night; stays Latin in every locale.
- **What**: a digital product design studio: research, interface design, prototypes and design systems for software teams. We design the screens; the client's engineers build them (we support the build).
- **Founded 2017** by **Marta Sousa**, after nine years as a product designer inside software companies (no names).
- **Place**: Sousa Studio, Studio 4B, **31 Calder Quay, Northmere** (fictional, internationally neutral harbour city). 6 minutes on foot from Northmere Quay tram stop. Step-free, lift to the 4th floor. One long table, eleven desks, a research room with a one-way window.
- **Contact**: hello@sousa-studio.example · +31 20 000 0317 (fictional).
- **Hours** (same on Home footer, About, Start a brief, Contact, Questions):
  | When | What |
  |---|---|
  | **Mon–Thu 09:00–18:00** | Studio open; email and phone |
  | **Fri 09:00–15:00** | Studio open; client demos at 14:00 |
  | **Tue and Thu 10:00–16:00** | Brief calls (45 minutes, video or at the studio, free) |
  | Sat–Sun, **24 Dec – 2 Jan** | Closed |
  - Briefs answered **within 1 working day**.
- **Stats (hero stats row and the Ledgerly-style case stats; never change)**: **38** products shipped since 2017 · **26** product teams worked with · **9** years on Calder Quay · **12 wk** typical product engagement.
- **Engagements and fees (EUR, excl. VAT; 6 items, the same list everywhere)**:
  | # | Engagement | Length | What you get | Price |
  |---|---|---|---|---|
  | 1 | **Design review** | 1 day | a half-day walk-through of your product with two of us, written notes in 3 working days | **€1,800** |
  | 2 | **Product audit** | 2 weeks | analytics review, 8 recorded usability sessions, a ranked fix list with annotated screens | **€9,500** |
  | 3 | **Design sprint** | 5 days | one question, one clickable prototype, tested with 5 people on day 5 | **€14,000** |
  | 4 | **Design system** | 8 weeks | tokens, a component library, usage notes and a handover session for your engineers | **from €42,000** |
  | 5 | **Product engagement** | 12 weeks | Understand → Shape → Ship (below): research, flows, interface, a tested prototype, handover, 2 weeks of build support | **from €68,000** |
  | 6 | **Embedded designer** | per month, minimum 3 months | one senior designer in your team 4 days a week | **€11,500 / month** |
  - Home §5 shows items 3 and 5 by name (split band) and links to Engagements; Engagements page shows all 6. The close CTA names no price.
  - Invoicing: **40 %** at kick-off, **40 %** at the midpoint review, **20 %** at handover. First brief call is free.
- **How a product engagement runs (3 phases; the same on Home §5, Process and Engagements)**:
  | Phase | Weeks | What happens | What you get |
  |---|---|---|---|
  | **Understand** | 1–3 | 12 interviews with users and your team, analytics and support-ticket review, a walk-through of the live product | a one-page problem statement and a journey map |
  | **Shape** | 4–9 | flows and interface, a clickable prototype every week, tested with 5 people every second week | the tested prototype and the interface in your component library |
  | **Ship** | 10–12 | final screens, states and edge cases, an annotated handover prototype, then 2 weeks of build support | screens your engineers can build from, and us on call |
- **A studio day (brand.md "a day in the studio" / daily routine; Process page)**:
  | Time | What |
  |---|---|
  | **09:00** | Coffee and a ten-minute stand-up at the long table |
  | **09:30** | Heads-down design, no meetings |
  | **13:00** | Lunch at the long table |
  | **14:00** | Research sessions in the research room, or Wednesday critique |
  | **17:00** | Prototype push: everything in progress is shared before we leave |
  - Weekly: Monday 10:00 plan with the client; Wednesday 15:00 studio critique; Friday 14:00 demo to the client team.
- **People (7, fictional)**:
  - **Marta Sousa**: founder and design director (2017).
  - **Kenji Arai**: product design lead (2018).
  - **Amara Okafor**: research lead (2019).
  - **Hana Lindqvist**: studio manager, briefs and schedules (2019).
  - **Lukas Brenner**: design systems lead (2020).
  - **Sofía Ibarra**: interaction and prototyping (2021).
  - **Daniel Kowalski**: design engineer (2022).
- **Cases (7 in the wall; fictional clients; never real brands)**:
  | # | Client | Product | Rail category | Length | What shipped | Photo |
  |---|---|---|---|---|---|---|
  | C1 | **Ledgerly** | month-end workspace for small-business accountants | Web apps | 14 weeks | **61 screens**, 3 releases | P02 |
  | C2 | **Tidewater Ferries** | rider app: tickets and live departures | Mobile | 11 weeks | **2 apps** (iOS + Android), one design | P03 |
  | C3 | **Fernhill Clinics** | patient booking across 9 clinics | Web apps | 10 weeks | 22 screens, 1 booking flow | P04 |
  | C4 | **Quarry Logistics** | night-shift dispatch control room | Research | 16 weeks | **18 operators** interviewed, 1 wall display | P05 |
  | C5 | **Plainsong** | lesson scheduling for music teachers | Mobile | 8 weeks | 27 screens | P06 |
  | C6 | **Northmere Library** | catalogue and loans kiosk | Research | 9 weeks | 1 kiosk, 14 screens | P07 |
  | C7 | **Atlas Grid** | design system for an energy utility's 4 products | Design systems | 20 weeks | **140 components** | P08 |
  - Rail counts (all 38 products since 2017): **All 38 · Web apps 15 · Mobile 10 · Design systems 7 · Research 6**.
  - Results rows (home §4, Work): C1, C2, C4, C7 with the bold figure above.
  - Client quote (home §6, About): *"They handed us a prototype we could actually build from."* — **Ruth Adeyemi, Head of Product, Ledgerly** (fictional).
- **Case studies (4, same order everywhere)**: Ledgerly (full case page), Tidewater Ferries, Quarry Logistics, Atlas Grid (sections on Work).
- **Journal (3 posts)**: "What we look for in a first product audit" (category Practice, tags audit, research; P11) · "Designing a control room for the night shift" (category Cases, tags dashboards, research; P12) · "Why our handover file is a working prototype" (category Studio, tags prototyping, handover; P13).
- **Newsletter**: "**Release notes**", a short letter every second month (six a year): what we shipped, one thing we learned.
- **Voice**: clear, direct, first-person plural; short sentences; concrete numbers of what shipped, never outcome promises; no "best", no guarantees, no awards, no real clients, media or brands.

---

## 1. Signature techniques (three, obvious at a glance; do not soften)

### T1: Flush tile wall with one flat violet arc tile and in-tile captions (Takram project wall, https://www.takram.com/; RT(b) Takram caption, RT(c) Takram grid, RT(d), RT(e), RT(g); `ref/takram-first.png`, `ref/scroll-takram-1500.png`)
- **Reference**: from y 444 a flush wall in two 690 px columns with a **12 px gap** (x 24–714, 726–1416); inside each column **one 690 × 690 square, or a pair of 339 × 339 squares, or a 690 × 339 wide tile**; one tile is a **flat cobalt `#1746C0` graphic with a large white arc cut-out**; captions sit **inside each tile, bottom-left**, 13 px / 1.2, two lines (project name / discipline), white; radius 4, no border, no shadow, no hover lift; tiles fade and rise one by one.
- **Ours (home §3 "Selected work", `id="work"`)**: one Group `ss-wall sp-stagger`, **CSS grid of 4 equal columns, gap 12 px**, inside the 1392 wide container (x 24–1416 at 1440), `grid-auto-rows` = one column width (**339 px** at 1440), so the grid reproduces Takram's 690 / 339 geometry exactly. **8 direct children** (stagger needs direct children), in this DOM order:
  | Child | Area (col / row) | Size at 1440 | Content |
  |---|---|---|---|
  | A | 1–2 / 1–2 | 690 × 690 | C1 Ledgerly, **P02** |
  | B | 3 / 1 | 339 × 339 | C2 Tidewater Ferries, **P03** |
  | C | 4 / 1 | 339 × 339 | C3 Fernhill Clinics, **P04** |
  | D | 3–4 / 2 | 690 × 339 | **flat violet tile** (below) |
  | E | 1–2 / 3 | 690 × 339 | C4 Quarry Logistics, **P05** (2:1) |
  | F | 1 / 4 | 339 × 339 | C5 Plainsong, **P06** |
  | G | 2 / 4 | 339 × 339 | C6 Northmere Library, **P07** |
  | H | 3–4 / 3–4 | 690 × 690 | C7 Atlas Grid, **P08** |
  - Photo tiles: `figure.ss-tile` with `img { width:100%; height:100%; object-fit: cover }`, **radius 6 px** (RT(d) mapping), no border, no shadow, `overflow: hidden`. Each tile is one link to its case (`/work/ledgerly/` for C1, `/work/#tidewater-ferries` etc. for the others; all ids exist on Work).
  - **Caption inside the tile, bottom-left**: a bottom scrim `linear-gradient(to top, rgba(11,10,20,.72), rgba(11,10,20,0) 38%)` on the tile (a sibling `span.ss-tile__scrim`, not a pseudo with text), then two `<p>` at left 16 / bottom 14: line 1 client + product, Onest 500 **.8125rem / 1.2** white ("Ledgerly — month-end workspace"); line 2 Onest 400 .8125rem / 1.2 `#C9C5DA` ("Web app · 14 weeks"). Real text in markup.
  - **Flat violet tile D**: background `#6D28D9`, radius 6; a **night `#0B0A14` quarter-disc cut-out** anchored bottom-right, diameter = tile height × 1.6 (≈ 540 px at 1440, so its arc cuts across the tile like Takram's white arc), made with an inline SVG (`<svg viewBox="0 0 690 339" preserveAspectRatio="xMaxYMax slice">` with one `<circle>`); on the violet field top-left (padding 24): Hanken Grotesk 700 **5rem / .9** ls −.04em white "**38**", under it Onest 500 .9375rem white "products shipped since 2017. Seven of them are here."; bottom-left in caption style "Studio, 2017–2026". Link to /work/.
  - **Hover**: no lift; image `scale(1.03)` over .5s `cubic-bezier(.6,0,.2,1.05)`, caption unchanged.
- **Must not soften**: exact flush grid with 12 px gaps (no padding cards, no white frames, no 24+ gap); the mix of one-square-of-four and pairs; the flat violet tile stays flat (no gradient, no photo, no glow) and keeps its arc; captions stay inside the tiles bottom-left (never under the tile); radius ≤ 6.
- **Inner pages (5)**: **Work** (the full wall, same component, cases grouped by rail category with headed sub-walls), **Ledgerly case** (a 3-child mini wall: wide P16 + small P13 + violet arc tile "61 screens"), **About** (3-child mini wall: P10, P18, violet arc tile "9 years on Calder Quay"), **Process** (3-child mini wall of artefacts: P17, P11, violet arc tile "12 weeks"), **Journal** archive (posts as tiles with in-tile captions: title / category · date).

### T2: Giant two-tone section word + vertical filter rail with a dot (Goodpatch "Featured Work", https://goodpatch.com/; RT(b) Goodpatch section word, RT(c) Goodpatch rail, RT(f); `ref/scroll-goodpatch-2900.png`)
- **Reference**: after ≈ 330 px of empty pale ground, a two-line word "Featured / Work", ≈ 190 px / 700 / lh .9, left-aligned, **line 1 brand blue, line 2 dark grey**, spanning half the page; under it, at 48 px indent, a **vertical list of categories** (All, Business / Strategy Design, UI/UX Design…), active item blue with a **4 px blue dot** to its left; case tiles to the right.
- **Ours (home §4 "Shipped results", `id="results"`)**: band ground **`#F4F3F9`** (cool pale, Goodpatch `#F0F1F2` hue-shifted to violet, not beige), padding **200 px top** / 120 bottom (RT(c) ~330, shortened so the word sits in the second viewport). The word, an `h2` in two `<span>` lines: "**Shipped**" in `#6D28D9`, "**results**" in `#0B0A14`; Hanken Grotesk **700, `clamp(5rem, 12vw, 11.875rem)` / .9**, ls **−.05em**, left-aligned at x 24 (190 px at ≥ 1584; 173 px at 1440). Then a 12-col grid, margin-top 64:
  - **Rail** (cols 1–3, padding-left **48 px** RT(c)): a `ul` of 5 links, Onest **500 .9375rem / 2.4** (15 px RT(b) nav): "All 38 · Web apps 15 · Mobile 10 · Design systems 7 · Research 6" (one per line, count in `#6B6880`). Active "All" in `#6D28D9` with a **6 px violet dot** (`span.ss-dot`, real element, 6 × 6 round, x −16 px). Links go to `/work/#web-apps`, `/work/#mobile`, `/work/#design-systems`, `/work/#research`, "All" → `/work/`. **Not sticky.**
  - **Results rows** (cols 4–12): **4 hairline rows** (1 px `rgba(11,10,20,.14)` top; last also bottom), each `grid-template-columns: 1fr 1.4fr auto`, padding 28px 0, align baseline: left client name Hanken 700 **1.75rem / 1.2** night + Onest .875rem `#6B6880` product line; middle 1–2 **pill chips** (Goodpatch chips RT(f): 24 px tall, radius 999, padding 0 12, Onest 700 .75rem, `#6D28D9` text on `rgba(109,40,217,.1)`) e.g. "Web app" "14 weeks", plus one sentence (Onest 1rem / 1.6, ≈ 18 words); right the **figure** Hanken 700 **3.5rem / 1** `#6D28D9` tabular-nums `white-space: nowrap`, with a .8125rem night label under it ("screens shipped"). Rows: C1 **61** screens shipped · C2 **2** apps, one design · C4 **18** operators interviewed · C7 **140** components. Under the rows, right-aligned, link "All 38 products →" `/work/`.
- **Must not soften**: word ≥ 5rem on mobile and ≥ 10rem at 1440 (clamp above); the two colours (violet / night) on the two lines; rail with the dot visible on the left; the word is left-aligned (never centred).
- **Inner pages (6)**: **Work** ("All / work" + working rail anchors), **Engagements** ("Six ways / to start" + rail of the 6 engagement anchors), **People** ("Seven / people" + rail by discipline: Design · Research · Systems · Studio), **Questions** ("Good / questions" + topic rail), **Newsletter** ("Release / notes"), **Journal** ("The / journal" + category rail Practice · Cases · Studio). On dark-ground pages the colours flip: line 1 `#A78BFA`, line 2 white, dot `#A78BFA`.

### T3: Violet split band with a hairline seam and a ringed lens circle (Goodpatch split band; RT(a) Goodpatch blue band, RT(d) Goodpatch split hairline + lens, RT(g); `ref/scroll-goodpatch-1800.png`)
- **Reference**: a full-bleed saturated blue band; two statements in 80 px+ bold type: **left ghosted** (blue-on-blue, ~30 % white), **right lit white and right-aligned**, each with a small white pill label above; a **1 px vertical hairline at 50 %** running down the band; a **436 px circle with three concentric white rings** sitting on the seam, holding a photo that crossfades as you scroll.
- **Ours (home §5 "How a product engagement runs", `id="process"`)**: Group `alignfull ss-split`, background **`#6D28D9`**, padding 120 / 96, min-height 760 at 1440.
  - **Seam**: a `div.ss-split__seam` 1 px wide, `rgba(255,255,255,.35)`, absolute at left 50 %, top 0 to bottom 0 (decoration, `aria-hidden`).
  - **Lens**: Group `ss-lens sp-parallax` centred on the seam at y 120 → 520 (**400 × 400**, RT(d) 436 scaled to our 1392 container), `border-radius: 50%`, `overflow: clip`, three rings as `box-shadow: 0 0 0 10px #6D28D9, 0 0 0 12px rgba(255,255,255,.95), 0 0 0 22px #6D28D9, 0 0 0 24px rgba(255,255,255,.55), 0 0 0 34px #6D28D9, 0 0 0 36px rgba(255,255,255,.25)`; inside `figure > img` **P09** (hands on a trackpad, prototype glowing), `--sp-par: 10%`.
  - **Left (ghost)**, x 24–620, bottom-aligned at y ≈ 560: white pill label (24 px, radius 999, white fill, `#6D28D9` Onest 700 .75rem) "Design sprint · 5 days"; h3 Hanken 700 **4.5rem / .95**, ls −.04em, colour **`rgba(255,255,255,.34)`**: "Find the / real problem"; paragraph Onest 1.125rem / 1.6 `rgba(255,255,255,.5)` (≈ 30 words: one question, one prototype, five people on Friday).
  - **Right (lit)**, x 820–1416, **right-aligned**: pill label "Product engagement · 12 weeks"; h3 Hanken 700 4.5rem / .95 **white** "Ship the / screens"; paragraph Onest 1.125rem / 1.6 white (≈ 35 words). Lit block carries `sp-reveal` (plain fade, ghost → lit feel).
  - **Phase row** under both (margin-top 96, full 1392): 3 equal cells separated by 1 px `rgba(255,255,255,.35)` vertical hairlines, top hairline across; each cell padding 24px 24px 0: Onest 700 .75rem ls .12em uppercase `rgba(255,255,255,.7)` "Weeks 1–3" → Hanken 700 1.75rem white "Understand" → Onest 1rem / 1.6 white 2 lines (§0 phase table "what happens"). **Three cells in one row, no numbers in circles, no connecting line**: not a step grid, not a vertical timeline. Under the row a white text link "How we work →" `/process/`, and "Engagements and fees →" `/engagements/`.
- **Must not soften**: the band stays solid `#6D28D9` edge to edge (no gradient, no photo background); the left statement really ghosted (≤ .4 alpha); the lit statement right-aligned; the seam hairline and ringed lens both visible at ≥ 782.
- **Inner pages (5)**: **Process** (the same band at the top, then the details), **Engagements** (ghost "Design sprint" / lit "Product engagement", lens P09 — different page), **About** (ghost "Nine years of other people's products" / lit "Our own studio, since 2017", lens P15), **Ledgerly case** (ghost "Before: five spreadsheets" / lit "After: one workspace", lens P13), **Start a brief** (ghost "What you send" / lit "What we send back", lens P18). On < 782 the band stacks (§8).

### Supporting: the inset card (plan composition, carried to every inner head)
Every inner page opens with a **mini inset card** on night: card r20 at 24 px margin, **360 px** high (desktop) / 3:2 (mobile), page photo inside with `sp-parallax` 6 %, then below the card the page title (Hanken 700 3.5rem, two-tone when two lines) and a one-line lead; no stats row (except the Ledgerly case, which has its own case stats row). This keeps the home hero's first image legible across the site.

---

## 2. Key visual concept

### (1) Reference first screen: concept, story, signature motion
- **Concept**: Takram's first screen is **a tight, left-aligned grotesque statement** ("we are a design firm" type line, 64 px, ls −0.04em), a one-line tagline and a short paragraph, and then, from y 444, **a flush wall of real project tiles** starts: two dark product photographs side by side with tiny bottom-left captions, a **flat cobalt colour tile**, and a large flat blue graphic. Goodpatch's first screen is a **single saturated brand-blue field** with a huge white headline and a **white pill "Contact"** in a header with a 1 px hairline under it.
- **Story**: "**A full-stack design partner whose proof is real, varied, shipped work.**" The work itself is the hero: dark product photography, a few words, and the wall begins immediately.
- **Signature motion**: tiles **fade and rise one by one** as they enter: opacity + transform **0.5 s `cubic-bezier(0.6, 0, 0.2, 1.05)`** (RT(g) Takram); header fades on scroll-down (0.2 s); Goodpatch's ghost → lit headings and the crossfading lens are scroll-linked (RT(g) Goodpatch).

### (2) Our translation (same idea, the plan's composition, same image type: real photography)
- **The scene**: the same "the work is the hero" frame, for a **digital product studio**: **P01**, a low-key real photograph of **a product dashboard glowing on a laptop on a dark walnut desk at night**, a second monitor out of focus behind, one hand resting on the trackpad at the lower right, the screen's **electric violet interface light** (abstract charts, cards, no readable text) washing the desk and a soft violet rim light on the hand. Takram's dark product photo tile → our glowing dashboard tile, enlarged into the inset card.
- **The plan's composition**: **inset-card** = Takram's large photo tile, scaled up to the full 1392 container as a rounded card (r20) on the night ground; **below-photo** = Takram's tight grotesque headline and tagline, moved under the card (h1 left, tagline right, as Takram's text block + Goodpatch's white headline); **stats-row** = the shipped-work proof as four ruled figures at the foot (the wall's evidence, condensed), with the wall itself starting right after.
- **The story**: "**We design the screens teams ship.**" The card shows a screen at work, the headline says what we do, the stats say how much has shipped, and the wall (§3) proves it.
- **Motion**: the dashboard photograph **drifts slowly inside the card** (`sp-parallax`, 8 %): the card frame stays still, the photo moves, like Takram's tiles settling. The stats figures **count up** once on load (`sp-count`, 1.2 s easeOutCubic). Nothing in the hero fades or rises (house rule: no reveal in the hero; Takram's tile rise moves to the wall in §3, where it belongs).

### (3) KV checklist (all on the home first screen at 1440×900 and visible)
| # | Reference element | Our counterpart | Position (1440×900) | Motion | Image |
|---|---|---|---|---|---|
| 1 | Takram large dark product-photo tile (690 px, flush, radius 4) | **Inset card** r20, full 1392 container, low-key glowing dashboard on a night desk | x 24–1416, y 80–520 | `sp-parallax` `--sp-par: 8%` (mobile 5 %) | **P01** |
| 2 | Takram tight 64 px grotesque statement, ls −0.04em, + tagline (Goodpatch: huge white headline) | **h1 below the card**, Hanken Grotesk 700 **4.5rem / 1.0**, ls −.04em, 2 lines: "We design the screens" (white) / "teams ship." (`#A78BFA`) | x 24–930, y 552–696 | none | — |
| 3 | Takram tagline + paragraph | Tagline right of the h1: Onest 1.125rem / 1.6 `#C9C5DA` (2–3 lines) + link "See shipped work ↓" → `#work` | x 990–1416, y 560–690 | none | — |
| 4 | Goodpatch white pill "Contact" in the header | **White pill "Start a brief"** in the overlay header, right | x ≈ 1270–1416, y 16–48 | hover fill `#6D28D9` / white text 0.2 s ease-in-out | — |
| 5 | Goodpatch 1 px hairline under the header | 1 px `rgba(255,255,255,.2)` under the overlay header | y 64 | none | — |
| 6 | Takram wall evidence + flat colour accent | **Stats row**: 4 ruled figures (38 products shipped · 26 product teams · 9 years on Calder Quay · 12 wk typical engagement), violet units, 1 px hairlines | x 24–1416, y 728–876 | `sp-count` (1.2 s, easeOutCubic; no reveal) | — |

- P01 is listed in §6. All six items must be visible in the 1440×900 screenshot. The tile wall (§3) begins directly under the stats row (its top edge at ≈ y 940, just below the fold).

---

## 3. Home page

### First-screen composition (1440×900)
**hero_composition = inset-card · hero_text = below-photo · hero_footer = stats-row · hero_fingerprint = inset-card/below-photo/stats-row**
- These are the plan's three values and are followed literally. **No full-bleed photo with overlaid text**; no text, chip or label on the photograph at all; no veil.
- **inset-card, how**:
  - The hero Group `ss-hero alignfull` has night ground `#0B0A14`, padding **80px 24px 24px** (80 = 64 header + 16).
  - The overlay header (64 px, transparent, §Header) sits **over the hero's top padding**, never over the card.
  - Card: Group `ss-hero__card sp-parallax` (`--sp-par: 8%`), width 100 % of the 1392 container, height **`clamp(320px, calc(100svh - 460px), 560px)`** (440 at 900 tall), **border-radius 20px**, `overflow: clip`, `isolation: isolate`, a 1 px inner hairline `box-shadow: inset 0 0 0 1px rgba(255,255,255,.08)`. Inside, `figure.wp-block-image > img` **P01**, `width:100%; height:100%; object-fit: cover; object-position: 50% 58%` (laptop screen in the centre-left, hand lower right).
- **below-photo, how** (Group `ss-hero__text`, 12-col grid, margin-top **32px**, column gap 24):
  - Cols 1–8: h1 Hanken Grotesk **700 4.5rem / 1.0**, ls **−.04em**, `text-wrap: balance`, two `<span>` lines: "We design the screens" white `#FFFFFF` / "teams ship." `#A78BFA`.
  - Cols 9–12 (align end): tagline Onest 400 **1.125rem / 1.6** `#C9C5DA`, max 26rem: "A digital product studio on Calder Quay. Research, interface and design systems for software teams, since 2017." Then link Onest 500 .9375rem white with 1 px `#A78BFA` underline offset 4: "See shipped work ↓" → `#work`.
  - No button here (the header pill is the action).
- **stats-row, how** (Group `ss-stats`, margin-top **32px**): 1 px top hairline `rgba(255,255,255,.2)`; grid `repeat(4, 1fr)`; cells 2–4 have a 1 px left hairline `rgba(255,255,255,.2)`; each cell padding **20px 24px 0** (cell 1 padding-left 0):
  - figure `p.ss-stat__num.sp-count`: Hanken Grotesk 700 **3rem / 1**, ls −.03em, white, `font-variant-numeric: tabular-nums`, unit in `<span>` `#A78BFA` 1.5rem ("12<span> wk</span>");
  - label Onest 400 **.8125rem / 1.4** `#C9C5DA`, margin-top 10: "products shipped since 2017" · "product teams worked with" · "years on Calder Quay" · "typical product engagement".
  - Cell 4 additionally carries a tiny status line under the label: a **6 px coral `#FF6B4A` dot** + Onest .75rem white "Booking briefs for March 2027" (the coral point accent, < 0.1 %).
  - The row ends at y ≈ 876; the hero's 24 px bottom padding closes at 900.
- **Saturated share**: P01's violet screen light (≈ 30–40 % of the card ≈ 15–19 % of the screen) + `#A78BFA` h1 line 2 (≈ 1.2 %) + units (≈ 0.2 %) + coral dot. Target **20–40 %**, limit **55 %** (vivid row); measure with `scripts/check-first-screen.py --limit 55` and note the value in gate.md. If P01 comes out below 15 % violet, regenerate it with stronger violet screen light (do not add a violet veil).
- No table, no form, no search box, no giant centred text, no cut-out object. Exactly one menu.
- **Mobile 390×844** (normal flow only; no absolute or vertical labels):
  - Header 56 (wordmark + "Menu" toggle); the pill moves into the menu panel.
  - Hero padding 64px 12px 16px; card **1:1** (366 × 366), radius **14**, `object-position: 42% 55%`, parallax **5 %**.
  - h1 **2.75rem / 1.02**, ls −.03em, three lines max; tagline 1rem below it (full width); link.
  - Stats: **2 × 2 grid**, 1 px hairlines (top of each row, left of right cells), figure 2.25rem, label .75rem.
  - At 390×844 the h1 is fully visible above the fold; no horizontal overflow; no text overlaps.

### Header (overlay)
- **Overlay**: `position: absolute; top: 0; left: 0; right: 0; z-index: 10`, transparent over the night ground of the page's first section (every template starts with a night section: home hero, inner inset-card heads, archive/single heads), height **64** (RT(c) Takram 62), padding 0 24, 1 px bottom hairline `rgba(255,255,255,.2)` (RT(d) Goodpatch .25). Not sticky (Takram fades its header on scroll; we keep it static rather than write scroll code).
- Left: wordmark. Right group (gap 28): nav Onest **500 .9375rem** (RT(b) Goodpatch nav 15 / 500) white: **Work · Engagements · Process · Studio · Journal · Contact** ("Studio" = About; People is linked from About and the footer); language switcher (the five languages as the shared switcher renders them, .8125rem, `#C9C5DA`, current white); **white pill** "Start a brief" (h 32, padding 0 16, radius 999, white fill, night text, Onest 600 .875rem) → `/start-a-brief/`, hover `#6D28D9` fill + white text, 0.2 s ease-in-out (RT(g) Takram header timing).
- < 1024: wordmark + "Menu" (two 1 px lines + the word "Menu" in markup); one overlay menu panel (night), pill inside it. One menu only.

### Block order (overlay header → dark inset-card hero, headline below, stats row → flush tile wall with violet arc tile → "Shipped results" two-tone word + filter rail + result rows → violet split band with lens + 3 phases → studio note with two named people and a client quote → journal tiles → violet arc close "Start a brief" → night footer with Release notes)
| § | Block | Purpose | Layout & images | Copy |
|---|---|---|---|---|
| 1 | **Hero** (KV, plan composition) | who / what / how much shipped | night; inset card **P01**; h1 below + tagline; stats row | h1, tagline (≈ 20 words), 4 stats |
| 2 | **Intro line** (short, part of the wall section head) | why the studio exists | night; 1392 container, grid 7/5, padding-top 64: left Hanken 700 **2.375rem / 1.25** (RT(b) Goodpatch h2 38 / 47.5) white, ≈ 30 words: "Software is only as good as the screen a person is looking at. We spend our days on that screen."; right Onest 1rem / 1.7 `#C9C5DA` **1 paragraph ≈ 70 words** + label row "Selected work, 2019–2026 · 7 of 38" Onest 700 .8125rem ls .04em `#A78BFA` | 1 statement + 1 paragraph |
| 3 | **Selected work wall** (T1) `id="work"` | proof first (results-first case wall) | night; 4-col flush grid, gap 12, 8 tiles: **P02–P08** + violet arc tile; in-tile captions | captions (§0 cases) |
| 4 | **Shipped results** (T2) `id="results"` | what each project shipped | pale `#F4F3F9`; giant two-tone word; rail with dot; 4 result rows (C1, C2, C4, C7). **No photos** (the wall above carries them). | 4 × ≈ 18-word sentences + figures |
| 5 | **How a product engagement runs** (T3) `id="process"` | how work runs, what it costs to start | violet band; ghost / lit statements; seam; lens **P09** (parallax 10 %); 3 phase cells | 2 statements + 2 paragraphs (≈ 65 words) + 3 phase cells |
| 6 | **The studio** | who we are, one client voice | night; 1392 container, grid **5 / 7**, gap 24: left **P10** 4:5 (r6, 570 × 712), right: label "Studio · Calder Quay" `#A78BFA`; h2 Hanken 700 2.375rem white "Seven people, one long table"; **3 paragraphs** Onest 1.0625rem / 1.7 `#C9C5DA` (≈ 60 words each); **two named people lines** (1 px hairlines between, each a row: 64 × 64 r50 % photo crop + name Hanken 600 1.125rem white + role .875rem `#C9C5DA` + one sentence): **Marta Sousa** (crop of **P15**), **Amara Okafor** (crop of **P11**, she is the researcher in it); then the **client quote** on a 1 px `#A78BFA` left rule, Hanken 600 **1.75rem / 1.35** white, attribution .875rem `#C9C5DA`; then names line .875rem `#C9C5DA`: all 7 names. **No portrait grid.** | 3 paragraphs + 2 person lines + quote |
| 7 | **Journal** | latest notes | pale `#F4F3F9`; h2 two-tone small (Hanken 700 **3.5rem / .95**: "From the" violet / "journal" night) left + "All notes →" right; **3 tiles in a row** (T1 style: 3 cols × 452 at 1440, gap 12, 3:2, r6, in-tile bottom-left captions: title / category · date) **P16** (Practice post, home-only alternate because P11 is Amara's crop in §6), **P12** (Cases post), **P13** (Studio post) | 3 titles (§0) |
| 8 | **Start a brief** (single CTA) | the one way to begin | full-bleed violet `#6D28D9` band, padding 120 / 120, a **night arc cut-out** (inline SVG quarter-disc, 760 px diameter, anchored bottom-right; T1 tile motif scaled up); left cols 1–7: label "One way to start" white pill; h2 Hanken 700 **4.25rem / .95** ls −.04em white "Start a brief."; 2 lines Onest 1.125rem / 1.6 white ("Tell us what you are building and what is in the way. Hana replies within one working day with a time for a 45-minute call."); **white pill button** "Start a brief →" (h 52, padding 0 28, radius 999, night text, Onest 600 1rem) → /start-a-brief/; line "or write to hello@sousa-studio.example" white .9375rem. **No form here.** | 2 lines |
| 9 | **Footer** | facts + newsletter | night `#0B0A14`, 1 px top hairline `rgba(255,255,255,.12)`; 1392 container, 4 columns: wordmark + address + email/phone; hours (§0, 4 short lines); nav (Work, Engagements, Process, Studio, People, Journal, Questions, Start a brief, Contact, Release notes); **"Release notes"** newsletter slot (dark tokens, §10). Bottom row: © 2026 Sousa Studio · Privacy, `#8E8AA3`. | facts only |

- Journal tiles on the home: **P16** "What we look for in a first product audit" (home only; the post's featured image elsewhere is P11), **P12** "Designing a control room for the night shift", **P13** "Why our handover file is a working prototype". This keeps every home photo unique.
- **Home images**: P01, P02–P08 (7), P09, P10, P12, P13, P16 + the two person crops (P15, P11) = **13 unique photos** in **15 image positions** (≥ 8). No photo repeated on the home.
- **Words**: target ≈ 650 English words, ≥ 3 narrative paragraphs (§2 ×1, §5 ×2, §6 ×3).
- **Section spacing**: sections padding **120px top / 120px bottom** (§4 200 top, RT(c) Goodpatch long run-up); §2→§3 gap 48; mobile 72 / 72 (§4 96 top). Side gutter **24** desktop (RT(c) Takram), 12 mobile for the hero card and wall, 20 for text.
- **Ground rhythm**: night (§1–3) → pale (§4) → violet (§5) → night (§6) → pale (§7) → violet (§8) → night (§9).

### Comparison with the most recent themes (must not match)
| Order | Hamon Studio | Tsutaeru Bureau | Moji Foundry | Kikitori Cohort | **Sousa Studio** |
|---|---|---|---|---|---|
| 1 | quiet centred header | stone split header | frosted header | pinned framed hero | **overlay header with hairline + white pill** |
| 2 | 60/40 grain split + booking bar | vermilion question panel + 3 photo columns | full-bleed hero + stats row | timeline sheet | **rounded inset card, h1 below, ruled stats row** |
| 3 | centred intro column | ink SERVICE opener + 3 cards | card mosaic | promise | **flush 4-col tile wall + violet arc tile, in-tile captions** |
| 4 | contact-sheet strip | sticky photo + narrative + counts | two release banners | outcomes | **giant two-tone word + dotted rail + result rows** |
| 5 | four plan blocks | PROOF 2-col tile wall | commission 3 cells | weeks | **violet split band: ghost / lit, seam, ringed lens, 3 phase cells** |
| 6 | full-bleed room band | full-bleed floor band | licence cards | CTA pills | **studio 5/7 + two person lines + quote** |
| 7 | half-day time rows | white panels | in-use strip | — | **journal tiles** |
| 8 | founder story | FEES table | narrative | — | **violet arc close** |
| 9 | notes rows → olive close | FAQ → ink CTA | journal → dark CTA | — | **night footer** |
- **Why it does not match**: Moji also has a stats row, but its hero is **full-bleed** with text on the photo; ours is an **inset rounded card with the h1 below it** and the stats ruled into four cells. Tsutaeru's "PROOF 2-col tile wall" is a 2-column grid of equal tiles with text below; ours is Takram's **flush mixed-size masonry with one flat arc tile and captions inside the tiles**. None of the four has a giant two-tone word with a rail, a split band with a seam and lens, or a violet arc close. Moji's close is a dark r20 card with pills; ours is a full-bleed violet band with a night arc cut-out and one pill. No fees table on the home (Tsutaeru), no time rows (Hamon), no timeline (Kikitori).

---

## 4. Inner pages (10 pages + Journal posts page + 3 posts)
Every page head = **mini inset card** (§1 Supporting) on night unless stated. One photo per page head, never repeated within the page.

| Page (slug) | Head photo | Content (in order) | Signatures |
|---|---|---|---|
| **Studio / About** (`about`) | P14 (studio at night, wide) | the name (Marta Sousa; *sōsa*, "operating"); 2017 story (3 paragraphs); T3 split band (ghost "Nine years of other people's products" / lit "Our own studio, since 2017", lens **P15**); T1 mini wall (P10, P18, violet arc tile "9 years on Calder Quay"); the room (long table, research room, address); client quote; hours table; link to People | inset card, T1, T3 |
| **Work** (`work`) | none: T2 head on night ("All / work", 4.5rem+ clamp) + rail whose links jump to `#web-apps` `#mobile` `#design-systems` `#research` | the full wall (C1–C7 + violet tile) → then 4 sub-sections with those ids, each a hairline result row block + one short case section for Tidewater (`#tidewater-ferries`), Quarry (`#quarry-logistics`), Atlas Grid (`#atlas-grid`), Fernhill (`#fernhill-clinics`), Plainsong (`#plainsong`), Northmere (`#northmere-library`); each ≈ 80 words + facts line (length · what shipped) | T1, T2 |
| **Ledgerly** (`ledgerly`, child of Work → `/work/ledgerly/`) case study | P02 | case stats row (same component as hero: **61** screens · **3** releases · **14** wk · **5** interviews per fortnight); challenge / what we did / what shipped (3 × ≈ 100 words); T3 band (ghost "Before: five spreadsheets" / lit "After: one workspace", lens **P13**); T1 mini wall (**P16** wide + **P17** small + violet arc tile "61 screens"); quote Ruth Adeyemi; next case link | inset card, T1, T3 |
| **Engagements** (`engagements`) | P16 (phone on flat violet) | T2 word "Six ways / to start" + rail (6 anchors `#design-review` … `#embedded-designer`); 6 engagement sections (≈ 50 words each, ids); **price table (all 6)**; invoicing 40 / 40 / 20; T3 band (ghost "Design sprint" / lit "Product engagement", lens **P09**); link to Start a brief | inset card, T2, T3 |
| **Process** (`process`) | P17 (screens pinned on a wall) | T3 band (as home §5, lens **P10**); 3 phases in detail (each: weeks, what happens, what you get, who from the studio); **"A studio day"** 5 hairline time rows (§0) + weekly rhythm line; T1 mini wall (P11, P13, violet arc tile "12 weeks"); full-bleed parallax band **P14** (480 px, 10 %, no text) | inset card, T1, T3, parallax |
| **People** (`people`) | P15 (Marta) | T2 word "Seven / people" + rail (Design · Research · Systems · Studio → ids); **7 hairline name rows** (name Hanken 600 1.5rem │ role │ since │ one sentence), no portrait grid; studio photo P10 between Design and Research groups; "We are not hiring right now; send work anyway" line | inset card, T2 |
| **Questions** (`questions`) FAQ | P18 (meeting around a laptop) | T2 word "Good / questions" + topic rail (Starting · Working together · Fees · After handover); 10 questions as `details` rows, 1 px hairlines, no reveal; hours table | inset card, T2 |
| **Start a brief** (`start-a-brief`, booking / enquiry page) | **P13** | T3 band (ghost "What you send" / lit "What we send back", lens **P18**); what happens next (3 hairline cells: reply in 1 working day · 45-minute call Tue/Thu · written proposal in 5 working days); **`shippress_form_slot` (contact kind)** + mailto fallback (§10); hours | inset card, T3 |
| **Contact** (`contact`) | P14 | address, how to get there (tram, step-free), hours table, email / phone; **`shippress_form_slot` (contact kind)** + mailto fallback | inset card |
| **Release notes** (`newsletter`) | none: T2 head on pale ("Release / notes") | what the letter is (six a year); last 3 issues as hairline rows (date · title); **newsletter slot** (light tokens) | T2 |
| **Journal** (`journal`, role `posts`, empty content) | — | archive template: T2 head on night ("The / journal" + category rail Practice · Cases · Studio → category archive links); posts as **T1 tiles** (2 per row, 690 × 460, gap 12, in-tile captions) | T1, T2 |
| **Single post** | featured image in a mini inset card | 720 column, Hanken headings, Onest 1.0625rem / 1.75 body; at the end the violet arc close (§3 §8) | inset card |
| **Category / Tag** | — | archive / tag templates (tag.html copied from archive, label "TAG"), T1 tiles | T1 |

- **Binding photo assignments (use only these)**: About head P14, lens P15, mini wall P10 + P18 · Ledgerly head P02, lens P13, mini wall **P16 + P17** · Engagements head P16, lens P09 · Process head P17, lens **P10**, mini wall P11 + P13, band P14 · People head P15, inline P10 · Questions head P18 · **Start a brief head P13, lens P18** · Contact head P14 · posts: Practice P11, Cases P12, Studio P13.
- Posts' categories: Practice, Cases, Studio; tags: audit, research, dashboards, prototyping, handover.
- **theme-meta pages / screens**: home → /, about → /about/, news → /journal/, article → first post, category → /category/practice/, tag → /tag/research/, newsletter → /newsletter/, contact → /contact/.
- **Signature reach**: inset card on 9 pages; T1 on 5 (About, Work, Ledgerly, Process, Journal + category/tag); T2 on 6 (Work, Engagements, People, Questions, Release notes, Journal); T3 on 5 (About, Ledgerly, Engagements, Process, Start a brief). Each ≥ 4. ✔
- Every in-page rail / anchor link must point to an id that exists on the target page (repo fragments gate).

---

## 5. Colour and type

### Colour (RT(a) relationships: Takram neutral + one flat colour tile; Goodpatch one saturated brand field + white pill; plan violet)
| Token | Hex | Share (home) | Source / reason |
|---|---|---|---|
| `night` (base) | **#0B0A14** | ≈ 52 % | RT(a) Takram tile ground #141414 → violet-black (−3 % L) to carry the plan hue; base of the dark sections |
| `violet` (primary) | **#6D28D9** | ≈ 20 % (split band, close band, flat tile, figures) | plan hex; takes the role of RT(a) Goodpatch brand blue #096FC8 (flat band) and Takram cobalt #1746C0 (flat tile); white on it 7.1 : 1 |
| `violet-light` (tint) | **#A78BFA** | ≈ 2 % (h1 line 2, units, links, rules on dark) | stage-a; 7.3 : 1 on night |
| `white` | **#FFFFFF** | text on night / violet; pills | RT(a) Goodpatch white headline + pill |
| `mist` (muted on dark) | **#C9C5DA** | body text on night | 11 : 1 on night |
| `pale` (light ground) | **#F4F3F9** | ≈ 20 % (§4, §7, Release notes) | RT(a) Goodpatch page #F0F1F2, +1 % L, hue → violet; **not beige/cream** |
| `ink-muted` (muted on pale) | **#6B6880** | secondary text on pale | 5.3 : 1 on pale |
| `ghost` | `rgba(255,255,255,.34)` | ghost statement on violet | RT(g) Goodpatch ghost heading ≈ 30 % |
| `coral` (point) | **#FF6B4A** | < 0.1 % (one 6 px status dot in the hero, focus ring on violet) | RT(a) Goodpatch coral heart accent #F58A8A → stronger coral for the dark ground; used only as a dot, never text |
- Links: on night `#A78BFA` underline / white text; on pale `#6D28D9` text + underline; on violet white + underline.
- **First-screen saturated 20–40 %, limit 55 %** (vivid row). No gradients except the tile caption scrim.

### Type (font_direction **sans**: Latin sans for display and body + Noto Sans TC / JP Gothic for CJK)
- **Latin display**: **Hanken Grotesk** (variable wght, Latin subset; OFL), used 600 / 700. Closest free analogue of RT(b) Takram Theinhardt grotesque and Goodpatch Google Sans Flex 700.
- **Latin body**: **Onest** (variable wght, Latin + Latin-ext subset; OFL), 400 / 500 / 600 / 700.
- **CJK display**: **Noto Sans TC** (zh-TW) and **Noto Sans JP** (ja), 500 / 700, subset to the glyphs used (Hokuto / Hada method; the repo's zh subset script is known broken). Gothic only, never Ming / Mincho.
- Stacks (theme.json `fontFamilies` + `fontFace`, so the editor iframe and the front end load the same files; copy `shared/inc/editor-lang.php` → `inc/editor-lang.php` and require it, because style.css uses `:lang()`):
  - display: `"Hanken Grotesk", "Noto Sans TC", "Noto Sans JP", "Helvetica Neue", Arial, sans-serif`
  - body: `"Onest", -apple-system, "Segoe UI", "Helvetica Neue", Arial, sans-serif`
  - `:root:lang(zh-TW)` display: `"Hanken Grotesk", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`; body: `"Onest", "PingFang TC", "Microsoft JhengHei", "Noto Sans CJK TC", sans-serif` (system Gothic; no bundled Noto Sans TC and no JP font in body).
  - `:root:lang(ja)` display: `"Hanken Grotesk", "Noto Sans JP", "Hiragino Sans", "Yu Gothic", sans-serif`; body: `"Onest", "Hiragino Sans", "Hiragino Kaku Gothic ProN", "Yu Gothic", "Meiryo", sans-serif`.
  - fr / de: Latin stacks, `hyphens: auto` on body and h2/h3 (not on the giant word; it uses `overflow-wrap: anywhere` and a smaller clamp floor for de, see §8).
- **Scale** (theme.json fontSizes; largest **11.875rem clamp ≥ 4.25rem**; the h1 itself is 4.5rem):
  | Slug | Size / lh / weight / ls | Use | Source |
  |---|---|---|---|
  | `giant` | **clamp(5rem, 12vw, 11.875rem)** / .9 / 700 / −.05em | T2 section words | RT(b) Goodpatch ≈ 190 / .9 / 700 |
  | `hero` | **4.5rem** / 1.0 / 700 / −.04em | home h1, split statements, close h2 (4.25rem) | RT(b) Takram 64 / 1.0 / −0.04em, scaled up |
  | `display` | **4.25rem** / .95 / 700 / −.04em | close h2 | — |
  | `page` | 3.5rem / 1.0 / 700 / −.035em | inner titles under the inset card; journal two-tone | — |
  | `stat` | 3rem / 1 / 700 / −.03em | stats figures | — |
  | `title` | **2.375rem / 1.25** / 700 / −.02em | h2 | RT(b) Goodpatch h2 38 / 47.5 / 700 |
  | `lg` | 1.75rem / 1.2 / 700 | result client, phase name, quote (600, 1.35) | — |
  | `lead` | **1.5rem / 1.35** / 400 | inner lead lines | RT(b) Takram tagline 24 / 400 |
  | `body` | **1.0625rem / 1.7** / 400 | paragraphs (home tagline 1.125rem / 1.6) | RT(b) Takram body 16, +1 px for Onest's smaller x-height |
  | `nav` | **.9375rem** / 1.4 / 500 | nav, rail | RT(b) Goodpatch nav 15 / 500 |
  | `caption` | **.8125rem / 1.2** / 400–500 | in-tile captions, stat labels | RT(b) Takram caption 13 / 1.2 |
  | `label` | .75rem / 1.5 / 700, ls .04–.12em | pills, eyebrows | RT(b) Goodpatch label 13 / 700 / 1.5 |
- zh-TW / ja: headings × **0.75** (h1 3.375rem; giant clamp(3.75rem, 9vw, 8.875rem)), body 1.0625rem, line-height **1.85**, **no negative letter-spacing on CJK** (reset `letter-spacing: 0` under `:lang(zh-TW)`, `:lang(ja)`).

### Radius, borders, spacing (RT(c), RT(d))
- Radius: **hero / inner inset card 20** (mobile 14), **tiles and photos 6** (RT(d) Takram 4 → 6), **pills 999** (RT(d) Goodpatch), lens 50 %. Inputs 10, buttons 999. No shadows except the lens rings and the card's 1 px inset hairline.
- Borders only as 1 px hairlines: on dark `rgba(255,255,255,.2)`, on pale `rgba(11,10,20,.14)`, on violet `rgba(255,255,255,.35)`.
- Containers: **wide 1392** (100vw − 48, RT(c) Takram 24 gutter), **content 760**, text column in splits per grid. theme.json `layout.contentSize: 760px`, `wideSize: 1392px`.
- Wall gap **12** (RT(c) Takram). Section padding 120 / 120; T2 sections 200 top (RT(c) Goodpatch ≈ 330 run-up). Mobile side padding 20 (12 for card and wall).

---

## 6. Photos (18, Grok, one at a time; read every one; redo any with readable text, letters, numbers, logos, brand marks, warped hands or faces, or a style drift)
**STYLE** (identical for all 18; `IMAGE_STYLE="<STYLE>" scripts/grok-image.sh out.webp "<subject>"`):
> `low-key real photograph, deep night-blue darkness, glowing screens as the main light source, electric violet interface light and a soft violet rim light, cool white screen glow, rich blacks with clean shadow detail, shallow depth of field, 35mm documentary photography, subtle fine grain, modern international design studio and workplace interiors, walnut desks, matte black monitors, diverse adults, screens show only abstract interface blocks, cards, charts and shapes with no readable text, no letters, no numbers, no logos, no brand marks, no signage, no watermark`

| # | Subject (en prompt core) | Ratio / px | Used on (page → block) | Home |
|---|---|---|---|---|
| P01 | laptop on a dark walnut desk at night showing a glowing product dashboard (violet charts, cards), second monitor blurred behind, one hand on the trackpad lower right, violet light spilling on the desk | 16:9 → 2000 × 1125 | Home → hero card | ✔ |
| P02 | Ledgerly: close view of a laptop with a finance-style dashboard (tables as abstract bars), a woman's hands with a pen beside a paper notebook (blank), night desk | 1:1, 1400 × 1400 | Home §3 tile A; Ledgerly head | ✔ |
| P03 | Tidewater: a hand holding a phone with a route-and-departures app (abstract map line, cards) on a ferry deck at dusk, water and harbour lights blurred | 1:1, 1200 × 1200 | Home §3 tile B; Work | ✔ |
| P04 | Fernhill: a tablet on a clinic reception counter after hours showing a calendar grid UI, soft violet glow, empty waiting chairs blurred | 1:1 | Home §3 tile C; Work | ✔ |
| P05 | Quarry: a dim dispatch control room, a wide wall of monitors with map-like abstract shapes, one operator from behind in a headset | 2:1, 2000 × 1000 | Home §3 tile E; Work | ✔ |
| P06 | Plainsong: a phone lying on a closed black piano lid showing a schedule UI of coloured blocks, a metronome blurred | 1:1 | Home §3 tile F; Work | ✔ |
| P07 | Northmere Library: a tall touchscreen kiosk glowing in a dim library aisle, a reader's silhouette touching it | 1:1 | Home §3 tile G; Work | ✔ |
| P08 | Atlas Grid: a large monitor showing a grid of UI components (buttons, toggles, cards as shapes) beside printed component sheets with only shapes, violet light | 1:1, 1400 × 1400 | Home §3 tile H; Work | ✔ |
| P09 | macro of two hands on a trackpad, a clickable prototype glowing on the screen above, violet rim light on knuckles | 1:1, 1200 × 1200 | Home §5 lens; Engagements lens | ✔ |
| P10 | two designers (a man ~30 East Asian, a woman ~40 Black) at a whiteboard of sticky-note flows (blank notes) in a dim studio, a monitor glowing | 4:5, 1200 × 1500 | Home §6 left; About mini wall; Process lens; People inline | ✔ |
| P11 | usability session: a participant (older man) holding a phone, a researcher (Amara: Black woman ~35, short natural hair) taking notes beside him, research room, low light | 3:2, 1500 × 1000 | Home §6 Amara crop; Process mini wall; Practice post | ✔ (crop) |
| P12 | a night-shift operator (South Asian woman ~45) at a control desk lit by dashboards, headset on, calm | 3:2 | Home §7 journal tile; Cases post | ✔ |
| P13 | a phone running a prototype propped against a laptop, a developer's hands typing in the blurred background, handover | 3:2 | Home §7 journal tile; Ledgerly lens; Process mini wall; Start a brief head; Studio post | ✔ |
| P14 | the studio at night, wide: long walnut table, eleven desks with monitors glowing, tall windows onto harbour lights, nobody in focus | 2.4:1, 2000 × 834 | About head; Process band; Contact head | — |
| P15 | Marta Sousa: woman ~45, Southern European, dark hair tied back, black knit top, at her desk, monitor light on her face, violet rim light, calm | 4:5 | Home §6 Marta crop; People head; About lens | ✔ (crop) |
| P16 | a phone lying on flat electric violet paper, screen showing an abstract app UI, top-down, soft shadow (the "UI crop on flat violet") | 3:2, 1500 × 1000 | Home §7 journal tile (Practice); Engagements head; Ledgerly mini wall | ✔ |
| P17 | printed screen designs (only shapes, no text) pinned in rows on a dark wall, one hand pinning a sheet, desk lamp light | 3:2 | Process head; Ledgerly mini wall | — |
| P18 | a small mixed team of four around a table with a laptop reviewing screens, one pointing, faces partly in shadow | 3:2 | Questions head; About mini wall; Start a brief lens | — |
- **Same page never repeats** (checked against the binding assignments in §3 and §4). Each ≤ 300 KB, ≤ 2000 px, webp. 0 cut-outs. People of varied ethnicities and ages as listed; no Japanese elements.
- If a screen in a photo shows anything like letters or digits, regenerate (gates and review will reject it).

---

## 7. Motion and scroll (sp-scroll; effects picked from stage-a's scroll-effect candidates table)
Copy `pipeline/assets/sp-scroll/` unchanged to `assets/`; enqueue CSS + JS in head (JS not deferred); `add_editor_style('assets/sp-scroll.css')`. Only `sp-*` classes: no scroll listeners, GSAP, AOS, Lenis or jQuery.

| # | Effect | sp-* class | Where | Reference trigger / time / easing | Ours |
|---|---|---|---|---|---|
| 1 | Tiles fade + rise one by one | `sp-stagger` (wall Group) + `sp-reveal sp-reveal--up` (each of the 8 direct children) | home §3 wall; home §7 journal tiles; Work wall; Journal archive tiles; inner mini walls | Takram: on entering the viewport, opacity + transform **0.5 s `cubic-bezier(0.6, 0, 0.2, 1.05)`**, one by one in DOM order (RT(g)) | on `.ss-wall`: `--sp-dur: .5s; --sp-ease: cubic-bezier(.6,0,.2,1.05); --sp-dist: 24px`; built-in .12 s steps |
| 2 | Ghost → lit statement | `sp-reveal` (plain fade) | the lit (right) block of every T3 split band | Goodpatch: scroll-linked ghost → lit (RT(g)), approximated by a fade on entry | `--sp-dur: .8s`, default easing; the ghost block stays static at .34 |
| 3 | Photo drift | `sp-parallax` | §7.1 | stage-a candidate "sp-parallax on hero card"; Goodpatch lens crossfade (RT(g)) | 8 % hero card, 10 % lens |
| + | Figures count | `sp-count` (no `sp-reveal`) | hero stats row; Ledgerly case stats; T2 result figures | stage-a "ours" | 1.2 s easeOutCubic (built in) |

- Section heads below the hero (h2 + first paragraph of §2, §4 rows, §6 text column) may use `sp-reveal sp-reveal--up` with `--sp-dist: 16px`.
- **Theme CSS (not sp-*)**: pill hover 0.2 s ease-in-out (RT(g) Takram header .2 s); tile image hover `scale(1.03)` .5 s `cubic-bezier(.6,0,.2,1.05)`; link hover colour 0.2 s.
- **Not on**: hero (no reveal; `sp-count` only), price table, forms and their wrappers, `details`, footer, legal text. `.sp-reveal` ≤ 60 % of home blocks (hero has 0). No horizontal scroll strips anywhere (so no stagger children inside scrollers).

### 7.1 Parallax (required)
| Where | Structure | Moving layer | Foreground (static) | `--sp-par` desktop / mobile | Reference motion |
|---|---|---|---|---|---|
| **Home hero inset card** (primary) | Group `ss-hero__card sp-parallax`, r20, `overflow: clip` | **P01** (`figure > img`) | none on the photo; h1, tagline and stats are outside the card | **8 % / 5 %** | Takram dark product tile settling (RT(g)); stage-a candidate "hero photo drift" |
| **Home §5 lens** | Group `ss-lens sp-parallax`, round, `overflow: clip` | **P09** (`figure > img`) | statements and seam outside the lens | **10 % / 6 %** | Goodpatch lens photo moving with scroll (RT(g)) |
| Inner inset-card heads, other lenses, Process band | `ss-card sp-parallax` / `ss-lens sp-parallax` / `alignfull ss-band sp-parallax` | the page photo | titles under the card | 6 % / 4 % (Process band P14 10 % / 6 %) | same |
- Kept on mobile (smaller). Reduced motion, `?sp-static`, no-JS and the editor: no movement. The radius 20 card clips the scaled layer (layer scale 1.18 from sp-scroll; no gaps at the edges).
- **Acceptance**: `check-parallax.mjs` desktop + mobile: Δ ≥ 6 px, 0 under reduced motion; ≥ 3 reveals hidden before entry and final after; nothing transparent at the bottom.

---

## 8. Responsive rules (hard)
- **390 px first screen**: header 56; inset card 1:1 in flow; h1 2.75rem below; tagline; stats 2 × 2. **No vertical text, no absolute labels**, nothing over the photo. No horizontal overflow.
- **Wall**: ≥ 1024 4 columns as §1; 600–1023 the same 4-col grid (tiles shrink); **< 600: 2 columns**, gap 8, A / H span 2 × 2, E and D span 2 × 1, B C F G 1 × 1 (same DOM order; captions .75rem). No horizontal scroller.
- **T2 word**: never overflows: `max-width: 100%`, `overflow-wrap: anywhere` off for en (the words are short), **de / fr floor 3.5rem** (`:lang(de) .ss-giant, :lang(fr) .ss-giant { font-size: clamp(3.5rem, 10vw, 10rem) }`) because translated words are longer. Rail becomes a **horizontal wrap of pill links** above the rows < 782 (not a scroller; the dot stays on the active pill).
- **Result rows** < 782: stack: client / chips + sentence / figure (left, 2.75rem).
- **T3 split band** < 782: seam hidden; lens 240 × 240 centred at the top (rings 2/1/1 px at 6/12/18 px offsets); ghost block, then lit block **left-aligned**, then the 3 phase cells stacked with top hairlines.
- **Price table (Engagements) at ≥ 782 px**: **full container width** (`width: 100%` of the 1392 container, `table-layout: fixed`); columns Engagement (24 %) · Length (16 %) · What you get (auto) · Price; **price column `white-space: nowrap; text-align: right; width: 11rem`** (fits "from €68,000" and "€11,500 / month"), never clipped (check 800 and 1280); `figure.wp-block-table { overflow: visible }` at ≥ 782. On pale ground; 1 px `rgba(11,10,20,.14)` row hairlines, head row Onest 700 .75rem ls .08em uppercase `#6B6880`, price Hanken 700 1.125rem `#6D28D9`, no zebra, radius 0.
- **< 782 px every table stacks** (price table, hours tables, studio-day rows): each row a block with a 1 px hairline bottom, padding 14px 0; item on line 1 (Hanken 700 1.25rem), length + what-you-get on line 2 (`#6B6880` or `#C9C5DA` on dark), price on line 3 right-aligned, nowrap. Column labels as visible `<span class="ss-cell-label">` in markup (no CSS `content:` text).
- Inset card heads: 3:2 on mobile, radius 14, margin 12.
- 5/7 and 7/5 grids stack < 782 (photo first). Journal tiles 3 → 1 column < 782 (2 at 782–1023).
- Close band: arc cut-out shrinks to 420 px and sits behind the text bottom-right with the text above it (text never on the arc edge: arc `z-index: 0`, text `z-index: 1`, text colour white on both violet and night passes contrast).
- Footer 4 → 2 → 1. One top menu only.

---

## 9. Similarity to the reference (target ≈ 80 %; numbers from reference-tokens.md)
| Dimension | Reference value (token) | Sousa Studio value |
|---|---|---|
| Page gutter | 24 px (RT(c) Takram) | 24 px |
| Header | 62 px transparent, 24 padding (RT(c) Takram); hairline 1 px rgba(255,255,255,.25) (RT(d) Goodpatch) | 64 px transparent overlay, 1 px rgba(255,255,255,.2) |
| Header action | white pill "Contact", radius 999, blue text (RT(d), RT(f) Goodpatch) | white pill "Start a brief", radius 999, night text |
| Headline | 64 px / 400 / lh 1.0 / ls −0.04em grotesque (RT(b) Takram); 700 white (Goodpatch) | 4.5rem (72 px) / 700 / 1.0 / −.04em Hanken Grotesk |
| Tagline | 24 px / 400 (RT(b) Takram) | 1.125rem home, 1.5rem inner leads |
| Wall geometry | 2 × 690 columns, gap 12, tiles 339 / 690 (RT(c) Takram) | 4 × 339 grid, gap 12 → identical 339 / 690 tiles |
| Tile ratios | 1:1 large, 1:1 small, 2:1 wide; flush, no overlap, no mask (RT(e)) | same three ratios, flush, no mask |
| Tile radius / shadow | 4 / none / no hover lift (RT(d) Takram) | 6 / none / no lift (image scale 1.03 only) |
| In-tile caption | 13 px / 1.2, two lines, bottom-left, white (RT(b) Takram) | .8125rem / 1.2, two lines, bottom-left, white + mist |
| Flat colour tile | cobalt #1746C0 with white arc cut-out (RT(a), RT(f) Takram) | violet #6D28D9 with night arc cut-out |
| Saturated field | Goodpatch brand blue ≈ 100 % of first screen / split band (RT(a)) | violet split band and close band full-bleed; first screen 20–40 % (row limit 55 %) |
| Section word | ≈ 190 px / 700 / lh .9, 2 lines, line 1 brand colour, line 2 dark (RT(b) Goodpatch) | clamp(5rem, 12vw, 11.875rem) / 700 / .9, violet / night |
| Run-up before word | ≈ 330 px (RT(c) Goodpatch) | 200 px |
| Filter rail | 48 px indent, 15 px items, 4 px dot on active (RT(c), RT(f) Goodpatch) | 48 px indent, .9375rem items, 6 px violet dot |
| Pill chips | 22 px tall, 13 px / 700 (RT(f) Goodpatch) | 24 px tall, .75rem / 700 |
| Split band | 1 px hairline at 50 %; ghost ≈ 30 % left, lit right-aligned (RT(d), RT(g) Goodpatch) | 1 px rgba(255,255,255,.35) at 50 %; ghost .34 left, lit right-aligned |
| Lens | 436 px circle, 3 concentric 2 px white rings (RT(d) Goodpatch) | 400 px, 3 rings 2 px at 10 / 22 / 34 px offsets |
| h2 | 38 px / 47.5 / 700 (RT(b) Goodpatch) | 2.375rem / 1.25 / 700 |
| Body | 16 px (RT(b) Takram) | 1.0625rem / 1.7 |
| Nav | 15 px / 500 (RT(b) Goodpatch) | .9375rem / 500 |
| Page ground | #FFFFFF (Takram), #F0F1F2 (Goodpatch) (RT(a)) | night #0B0A14 base (plan: vivid on deep night) + pale #F4F3F9 bands |
| Dark tiles | #141414 / #262828 (RT(a) Takram) | night #0B0A14 grounds |
| Accent point | coral-pink heart #F58A8A (RT(a), RT(f) Goodpatch) | coral #FF6B4A, one 6 px dot |
| Imagery | documentary product photos, UI on flat colour, mixed ratios (RT(e)) | low-key real photos of screens at work; one UI-on-flat-violet photo (P16) |
| Tile motion | opacity + transform 0.5 s cubic-bezier(0.6,0,0.2,1.05), one by one (RT(g) Takram) | sp-stagger + sp-reveal--up, .5s, same curve, .12 s steps |
| Header motion | opacity .2 s ease-in-out (RT(g) Takram) | pill hover .2 s ease-in-out (header static) |
| Ghost / lens motion | scroll-linked (RT(g) Goodpatch) | sp-reveal fade on lit side; sp-parallax 10 % in the lens |
- **Colour deviation (with reason)**: the references' white / pale page grounds become **night #0B0A14** as the base because the plan row requires "vivid — electric violet / white on deep night"; Takram's own dark tiles (#141414) justify the night. Goodpatch's blue `#096FC8` field becomes the plan's violet `#6D28D9` in the same role and size (bands, not page base). Everything else keeps the reference values.

Our own content: all photographs, copy, client names, people, figures and the wordmark. No Takram or Goodpatch images, text, logos, 3D shapes, stickers or characters.

---

## 10. Forms (form contract v1: `steps/form-contract-v1` exists)
Read `pipeline/assets/forms/README.md`. Copy `shippress-forms.php` unchanged to `inc/`, CSS + editor JS unchanged to `assets/`; `require` in functions.php. Patterns stay literal block markup with a small PHP island for `shippress_form_slot`.
- **No form on the home first screen (or anywhere on the home except the footer newsletter slot). No `sp-reveal` on any form or its wrapper.**
- **Start a brief** (`start-a-brief`, the booking / enquiry page): section "Send us your brief" in the 760 column on **pale** ground under the T3 band. `shippress_form_slot( kind: contact, fallback: … )`. Fallback (buffered literal markup): **violet pill button** `wp-element-button` (white text, radius 999, h 52) "**Email your brief to Hana**" → `mailto:hello@sousa-studio.example?subject=<forms_brief_subject>` + note `forms_brief_note`: "Opens your email app. Tell us what you are building, who uses it, what is in the way and when you would like to start. Hana replies within one working day." Never links to /contact/.
  - Recommended CF7 fields (readme): name*, email*, company*, role, product stage (select: Idea / In design / Live / Live and growing)*, engagement (select: Design review / Product audit / Design sprint / Design system / Product engagement / Embedded designer / Not sure yet)*, preferred start (month), budget range (select: under €15k / €15–50k / €50–100k / over €100k), the brief (textarea)*, link to the product (url), consent* ("Sousa Studio may reply to me about this brief"), submit "Send the brief".
- **Contact** (`contact`): same slot, kind contact. Fallback night pill button "**Email the studio**" → `mailto:hello@sousa-studio.example?subject=<forms_contact_subject>` + note `forms_contact_note`: "Opens your email app. We reply within one working day." Fields: name*, email*, subject (select: A new project / Press or speaking / Working with us / Something else)*, message*, consent*, submit "Send message". Contact section on pale ground.
- **Release notes** (`newsletter`, standalone page): slot in the 760 column on pale (light tokens): `shippress_form_slot( kind: newsletter, email: hello@sousa-studio.example, label: forms_email, submit: forms_subscribe, notice: forms_mail_notice, subject: forms_mail_subject )`. Email* (`type=email`, required) + submit + visible notice.
- **Footer (every page incl. home)**: the same newsletter slot on night (dark tokens), title "Release notes", one line "Six letters a year: what we shipped, one thing we learned."
- **Plugin order** (shared helper): newsletter MailPoet (explicit id) → MC4WP; CF7 / WPForms only with an explicit newsletter form id, never the contact form. Contact kind: CF7 → WPForms. Without plugins: email field + submit (native mailto POST with the entered address) + the notice; never claims success.
- **Tokens** (style.css → `--sp-form-*`, scoped to CF7, WPForms, MailPoet, MC4WP, Jetpack / `.wp-block-form` and the slot fallback; no global input/form selectors):
  - **Light** (pale `#F4F3F9` / white): `--sp-form-accent: var(--wp--preset--color--violet)` #6D28D9, `--sp-form-on-accent` #FFFFFF; surface #FFFFFF; text #0B0A14; **`--sp-form-radius: 10px`** for fields, submit radius 999; border 1px `rgba(11,10,20,.22)`, hover `#6D28D9`; field height 48, Onest 1rem; labels Onest 600 .8125rem `#0B0A14`; submit violet pill, h 48, padding 0 28, Onest 600 .9375rem; **focus** `--sp-form-focus` 2px outline `#6D28D9` offset 2px + border `#6D28D9`; checkbox/radio `accent-color: #6D28D9`; **error** text + border `#B42318` with the message below the field; **success** panel `#EDE7FB`, 3px `#6D28D9` left rule, night text; disabled opacity .5.
  - **Dark** (`.ss-dark`: footer on night, any form on violet): surface `#17152A`; text #FFFFFF; border `rgba(255,255,255,.28)`, hover `#A78BFA`; labels `#C9C5DA`; accent **white** / on-accent `#0B0A14` (white pill submit, like the header pill); focus 2px `#A78BFA` (on violet grounds 2px `#FF6B4A`); error `#FFB4A6`; success text `#C9C5DA` on `#17152A` with `#A78BFA` left rule.
- **i18n semantic keys** in `inc/i18n/en.php` (extract with `L10N_SEMANTIC=1`; five locales en / zh-TW / ja / fr / de as local rewrites; translate the dynamic block attributes too):
  | Key | English |
  |---|---|
  | `forms_email` | "Email address" |
  | `forms_subscribe` | "Send me release notes" |
  | `forms_mail_notice` | "This opens your email app. Send the message to subscribe; you are not subscribed yet." |
  | `forms_mail_subject` | "Subscribe to Release notes" |
  | `forms_contact_subject` | "Question for Sousa Studio" |
  | `forms_brief_subject` | "A new brief for Sousa Studio" |
  | `contact_email` | "Email the studio" |
  | `brief_email` | "Email your brief to Hana" |
  | `forms_contact_note` / `forms_brief_note` | sentences above |
  - Check labels, buttons, notice and subjects in all five locales.
- **Validation**: `form-runtime-check.php` in five locales without plugins; `repo-gates.sh forms`; a real CF7 check at 390 px and desktop on light (Start a brief, Contact) and dark (footer) grounds. Never submit.

---

## 11. Home acceptance checklist (stage 1, en, `?sp-static` for shots)
- [ ] **Header**: 64 px **overlay**, transparent on night, 1 px hairline; wordmark left; nav (6 items, .9375rem / 500); languages; **white pill "Start a brief"**. One menu.
- [ ] **Hero card**: P01 in an inset card x 24–1416, y 80–520 at 1440×900, **radius 20**, no text on it, `sp-parallax` 8 %.
- [ ] **Below-photo**: h1 Hanken Grotesk 700 **4.5rem**, ls −.04em, "We design the screens" white / "teams ship." `#A78BFA`; tagline right; link to `#work`.
- [ ] **Stats row**: 4 cells with 1 px hairlines: 38 · 26 · 9 · 12 wk, labels as §0; `sp-count`; coral dot line in cell 4; ends by y 900.
- [ ] **First screen**: KV items 1–6 visible; saturation 20–40 % (≤ 55 %, `check-first-screen.py`); no table, form or search; **no reveal** in the hero.
- [ ] **§2–3 T1 wall**: statement + paragraph; 4-col flush grid, **gap 12**, tiles 339 / 690 at 1440; P02–P08; **flat violet tile with night arc** and "38"; captions **inside** tiles bottom-left; radius 6; `sp-stagger` .5 s curve.
- [ ] **§4 T2**: pale band; **giant two-tone word** "Shipped / results" (violet / night, ≥ 10rem at 1440); rail with dot, counts sum to 38; 4 result rows with violet figures 61 · 2 · 18 · 140.
- [ ] **§5 T3**: solid violet band; ghost left / lit right-aligned; 1 px seam; **400 px lens with 3 rings**, P09 parallax 10 %; 3 phase cells (weeks 1–3, 4–9, 10–12).
- [ ] **§6**: P10 + 3 paragraphs + Marta and Amara lines + Ruth Adeyemi quote + names line of 7; no portrait grid.
- [ ] **§7**: two-tone small head + 3 journal tiles P12, P13, P16 with in-tile captions.
- [ ] **§8**: full-bleed violet band with night arc, h2 **4.25rem** "Start a brief.", white pill → /start-a-brief/; no form.
- [ ] **Footer**: night; address, hours (§0), nav, "Release notes" newsletter slot (email + submit + notice, dark tokens).
- [ ] **Words** ≥ 250 English (target ≈ 650), ≥ 3 narrative paragraphs.
- [ ] **Images**: 13 unique photos in 15 positions (≥ 8); none with text, digits, logos or brand marks; 0 cut-outs; each ≤ 300 KB.
- [ ] **390 px**: no overflow; card 1:1; stats 2 × 2; wall 2 columns; nothing absolute or vertical in the first screen.
- [ ] **Fonts**: theme.json fontFace (Hanken Grotesk, Onest, Noto Sans TC / JP subsets); editor = front end; `inc/editor-lang.php` present.
- [ ] **Motion**: reveal not in the hero, tables, forms or footer; reduced motion / no-JS show everything; `check-parallax.mjs` passes desktop + mobile.
- [ ] **Fragments**: `#work`, `#results`, `#process` exist on the home; every rail link target id exists on Work / Engagements / People / Questions.
- [ ] `auto-gates.mjs … en … 1 1` gives pass=true.
