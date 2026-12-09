# Senryaku Partners — Design spec (stage 1)

Row b53-4 · type **landing** · archetype editorial-magazine · page_structure landing-longform · nav **overlay** · font_direction **sans** · palette_energy **vivid** · **IMAGERY: photo** (high-key bright documentary, real photography).
Reference: https://www.rakuten.co.jp/ (Japanese commerce top page: saturated crimson on white, high contrast, one red primary action; three-column sale banner with two product-photo walls and a centred heavy headline; coupon tiles; search field with a flush red square button; pager dots; round arrow discs; fixed bottom-left pill). No secondary reference. Screens in `brand/ref/` (`rakuten-first.png`, `scroll-rakuten-900.png`, `-1800`, `-2700`), measurements in `brand/reference-tokens.md`, cited below as `tok(a)…tok(g)`.
Industry: category design consultancy for developer-tool startups that are still compared on price; the product sold on the landing page is one thing — a **five-day positioning sprint**. Home is one long conversion page with an anchor menu and **one repeated CTA** ("Book a positioning sprint").
All facts in §8 are binding for home, every inner page and all five languages (en, zh-TW, ja, fr, de). Photographs, copy, names and logos are our own; no reference photograph, text, logo or page layout is copied.

---

## 1. Borrowed signature techniques (all three must be obvious at a glance; do not "soften" any of them)

### T1. Colour-change seam (Rakuten three-column sale banner: product wall | heavy headline | product wall)
- **Source:** rakuten.co.jp first screen (`ref/rakuten-first.png`; tok(e)): a 1440 × 300 full-bleed banner in three equal columns — a wall of product photographs on the left, a wall on the right, and a centred heavy red headline block between them; the headline is the loudest thing on the page, red on white.
- **Ours (home hero, §3):** the three columns are kept but cut by **parallel steep diagonals (≈14°, leaning "/")**: left column = photo wall img-01 (the category map), centre = white band carrying the firm name, right = a **vermilion half-field** with the workshop photo img-02 inset in it. The firm name **"Senryaku Partners" straddles the seam** between the white band and the vermilion field: every letter left of the seam is ink #14141A, every letter right of it is white — the colour changes mid-word exactly on the diagonal.
- **Inner pages:** "seam head" — a 360px-tall (desktop) head with a narrow photo wedge at left (polygon 0→22% top / 0→10% bottom), white band, vermilion wedge at right (from 74% top / 62% bottom to the edge), and the page h1 (4.25rem) placed so its last word crosses the seam (same two-copy clip technique). Mobile: photo strip 160px with a diagonal bottom edge, h1 ink, a 12px vermilion diagonal bar under it.
- **Do not weaken:** the seam is a hard straight diagonal (no blur, no gradient); vermilion is flat #E34234 (no tint, no transparency); at least two letters of each name line sit on the vermilion side; the name is the largest type on the site (7rem); the diagonal is steep (13–15°), not a gentle 5° tilt.

### T2. Perforated coupon stubs (Rakuten coupon tiles + price figure with small unit)
- **Source:** Rakuten coupon row under the banner (`ref/rakuten-first.png`; tok(d)(f)): ~172 × 172 tiles, white or yellow, a dashed inner outline, chips 12px bold white on crimson r2, and a **huge numeral with a small unit** ("10×", "2,500 points" pattern: 20px/700 figure + 12px suffix in product cards, 80px+ in tiles).
- **Ours (home H3 "The sprint week"):** five day-tickets in one row: white card r6, 1px #E5E5E5, **two semicircle notches** (24px diameter, cut out of both side edges at 58% of the card height, filled with the section ground) and a **1px dashed #CCCCCC tear line** joining the notches. Upper part: 1:1 photo thumbnail (img-04…img-08, 148px wide like tok(e) 136–156px thumbnails, r4), chip "DAY 1" (0.75rem/700 caps white on #D63A2C, r2, padding 3px 6px), numeral **"01"** (Instrument Sans 4rem/0.9 700 #B8281C) with a small unit "/05" (1rem/700 #B8281C), title (1.125rem/1.35 700 ink). Lower stub (below the tear): "OUT ›" + the day's output (0.875rem/1.5 #333) and the hours (0.8125rem `white-space: nowrap` #666).
- **Inner pages:** Sprint (the same five stubs, larger, each with a paragraph), Fees (the sprint price as one big coupon stub: "€24,000 / sprint" with the 50/50 payment terms on the stub), Book (the six-step booking path as six **small** stubs in two rows of three — numerals + title only, not a six-step grid of icons), Thanks (a "ticket" stub confirming the request: request received · reply within 2 working days · fit call 30 min), Cases (each case header is a stub: client type chip, "Sprint → live in 19 days").
- **Do not weaken:** real visible notches (not just a dashed line), the dashed tear across, a numeral at least 4rem with a unit at ≤ 1/4 of its size, the vermilion chip. Stubs are white on the light panel, never on vermilion.

### T3. Query-bar CTA (Rakuten search field with a flush crimson square button)
- **Source:** Rakuten header search (`ref/rakuten-first.png`; tok(c)(d)): a long 864 × 40 field, square-left, 1px grey border, placeholder text, and a **crimson 56 × 40 square button flush at its right end** — the one red action in the header.
- **Ours:** the **single repeated CTA**. A long white bar, **1px ink #14141A hairline**, radius 4px (outer corners only), height 64px desktop / 56px mobile: left a small magnifier-like "sprint" glyph (inline SVG 20px: a square split diagonally, ink stroke), then a placeholder-style sentence in #6B6B70 (Albert Sans 1.0625rem, ellipsis on one line), then a **flush vermilion button** (#D63A2C, white, Instrument Sans 1.1875rem/700, padding 0 32px, no radius on its left side, radius 0 4px 4px 0) "Book a positioning sprint →". The whole bar is one link to /book/ (it is **not** a form and has no input). Hover: button #B8281C, `.2s ease` (tok(g)).
- **Uses on home (4):** the hero **booking bar** (extended variant with three equal info cells, §3), end of H2, inside the H6 parallax band, and H11 close. Header CTA "Book a sprint" is the same button style, small.
- **Inner pages:** About, Sprint, Cases, Fees, Updates (posts list foot), Privacy, Terms (each ends with the bar).
- **Do not weaken:** white bar + ink hairline + the button **flush** (sharing the bar's right edge, no gap, no rounded pill); the button is the only vermilion element in the bar; same wording everywhere.

### T4 (support). Arrow discs and the fixed pill (Rakuten rails and "ask AI" pill, `ref/scroll-rakuten-2700.png`, tok(d)(f))
- Section heads carry a right-aligned "see all" link + **32px round arrow disc** (white, 1px #CCCCCC, chevron 1.5px ink). Fixed bottom-left pill "Ask the sprint desk" (white, r26, 2px gradient ring #E34234→#FFD60A, 200 × 48, left 24px, bottom 16px) → /contact/; hidden <782px and in print.

### Continuation into inner pages (each technique on ≥4 inner pages)
| Page | T1 seam head | T2 stubs | T3 query bar |
|---|---|---|---|
| About | ✔ | — | ✔ |
| Sprint | ✔ | ✔ five day stubs (full) | ✔ |
| Cases | ✔ | ✔ case header stubs | ✔ |
| Fees | ✔ | ✔ sprint price stub | ✔ |
| Book | ✔ | ✔ six booking stubs (2 × 3) | — (form page) |
| Thanks | ✔ | ✔ confirmation ticket | — |
| Updates (posts list) | ✔ | — | ✔ |
| Waitlist (newsletter) | ✔ | — | — (form page) |
| Contact | ✔ | — | — (form page) |
| Privacy, Terms | ✔ (no photo wedge, vermilion wedge only) | — | ✔ |
| Post | ✔ small (240px) | — | ✔ |

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** Rakuten's first screen is a big sale event: under a stacked header (promo strip, grey utility bar, logo + long search field with a red square button), a full-bleed banner shows **two walls of product photographs** — left and right — and between them a **centred heavy red-and-yellow headline block**; below the banner sit **coupon tiles** with big numerals and small units, **ten pager dots** and **round arrow discs** half outside the rail; a **fixed pill** sits bottom-left. Story: *everything you might want is here, there is one big event, claim it now* — one dominant offer, one red action. Motion: the banner is a slider (≈0.5s translate, ease, ≈4s dwell) driven by dots and arrow discs; hovers 0.2s ease; the pill is fixed. No scroll reveal, no parallax.

**(2) Our translation (category design for developer-tool startups; same composition idea — two photo walls with the loudest headline between them; same motion idea — the walls move, the offer stays put; same image type — real photographs on bright white).** The sale becomes **the sprint**. The two walls become the two sides of the work: on the left, **the category map on the wall** (what the market will see — a printed 2×2 map with sticky-note clusters, high-key, white wall); on the right, **the workshop table that made it** (three people, hands pointing at printouts and a laptop with a blank screen) set into a flat vermilion field. The headline block becomes the **firm name across the seam** — ink turns vermilion-white where the market map meets the workshop: *you stop being "the cheaper one" when someone draws the category you own.* The coupon row becomes the **booking bar** (three equal cells: next sprint date / format / seats left + the flush vermilion button); Rakuten's pager dots become three dots + "01 / 03" for three one-line promises; the pill becomes "Ask the sprint desk". Motion: the two walls drift at **different parallax speeds** (the slider's sideways movement turned into depth; the offer stays still), dots are static, hovers 0.2s ease.

**(3) KV checklist (all visible in the first screen at 1440×900; #1, #2, #3, #5 also at 390×844)**
| # | Reference element | Our counterpart | Position (1440×900) | Motion | Image |
|---|---|---|---|---|---|
| 1 | Left wall of product photographs | High-key **category map wall**: printed 2×2 map with two crossing axes, clusters of sticky notes, a hand placing one; no legible text | stage left column, polygon `0 0, 30% 0, 16.5% 100%, 0 100%` (x 0→432 top, 0→238 bottom), y 88→780 | `sp-parallax`, `--sp-par: 8%` (mobile 6%) | img-01 |
| 2 | Right wall of product photographs | **Workshop table**: three people (diverse, faces partly turned), hands pointing at printed map sheets, a laptop with a blank screen, mugs, bright daylight — inset in a flat vermilion #E34234 field | vermilion field polygon `68% 0, 100% 0, 100% 100%, 54.5% 100%`; photo polygon `81.2% 6%, 97.2% 6%, 97.2% 94%, 69.3% 94%` | `sp-parallax`, `--sp-par: 12%` (different speed from #1; mobile 8%) | img-02 |
| 3 | Centred heavy red headline block | h1 **"Senryaku Partners"** on two lines, Instrument Sans 7rem/0.9 700, −0.03em; ink left of the seam, white right of it (T1); eyebrow above, one-line lede below | text box x 34% (490), name y ≈ 34–62 % of the stage, crossing the seam (x ≈ 913 → 858) | none (no reveal in hero) | — |
| 4 | Ten pager dots + arrow discs | Three dots (active = vermilion 20 × 6 pill, others 6px #CCCCCC) + counter "01 / 03" + three one-line promises as anchor links (#sprint, #deliverables, #fees); visible promise line: "Five days. One category. Your name on it." | white band, under the lede, y ≈ 85 % of stage | none (static; hover colour .2s) | — |
| 5 | Coupon row / red square search button | **Booking bar** (T3 extended): white bar 1280 × 96, 1px ink hairline, r4; three equal cells "Next sprint · Mon 11 Jan 2027" / "Format · 5 days, on site or remote" / "Seats this quarter · 2 of 4 left" + flush vermilion button "Book a positioning sprint →" | x 80→1360, y 732→828 (overlaps the stage foot by 48px, in flow via negative margin) | hover `.2s ease` | — |
| 6 | Fixed "ask AI" pill bottom-left | Fixed pill "Ask the sprint desk" with gradient ring | left 24, bottom 16 (y 836→884), hidden <782px | none | — |

The scene is mandatory: img-01 must show **a map on a wall with two axes and sticky-note clusters**, img-02 **people at a workshop table pointing at printed maps**. Generic office photos, handshakes or a laptop alone are a fail. Both photos high-key (white walls, daylight), never dark.

---

## 3. First-screen composition

**hero_composition: diagonal-split · hero_text: split-over-seam · hero_footer: booking-bar · hero_fingerprint: diagonal-split/split-over-seam/booking-bar**

- **diagonal-split:** block `sk-hero` = full-width Group, background #FFFFFF, `min-height: max(720px, 100svh)`, `max-height: 960px`. Inside: `sk-hero__stage` (position relative, height `calc(100svh − 208px)`, min 512px; at 1440×900 = 692px, y 88→780) holding three **absolutely positioned full-stage layers** (`inset: 0`, each with its own `clip-path: polygon(...)` in stage percentages — the only absolute positioning in the hero, desktop ≥782px only):
  1. `sk-hero__map` (Group `sp-parallax`, `--sp-par: 8%`, `overflow: clip`, clip-path `polygon(0 0, 30% 0, 16.5% 100%, 0 100%)`) with direct `figure>img` img-01, `object-fit: cover; object-position: 30% 50%`.
  2. `sk-hero__field` (Group, background #E34234, clip-path `polygon(68% 0, 100% 0, 100% 100%, 54.5% 100%)`).
  3. `sk-hero__work` (Group `sp-parallax`, `--sp-par: 12%`, `overflow: clip`, clip-path `polygon(81.2% 6%, 97.2% 6%, 97.2% 94%, 69.3% 94%)`) with direct `figure>img` img-02, `object-position: 60% 45%`.
  Seam slope: 13.5 % of the width over the stage height (≈194px over 692px ≈ 15.7° at 1440×900; ≈14° at 1440×1000) — keep the three diagonals parallel. The parallax moves only the `img` inside each clipped Group; the clip-path is on the Group (not observed by IO; hero has no reveal).
- **split-over-seam:** text layer `sk-hero__copy` (in normal flow on top of the stage, `position: relative; z-index: 2; padding-left: 34%`; max text width 36 %) stacked: eyebrow "Category design for developer-tool startups" (Albert Sans 0.8125rem/700 caps .08em #B8281C, y ≈ 22 %), **h1 name** (two lines "Senryaku" / "Partners"), lede (Albert Sans 1.125rem/1.55 #333333, max-width 20rem, 3 lines): "A five-day positioning sprint for developer-tool startups that are still compared on price." then the dots row (KV 4).
  - Colour change: the h1 is rendered **twice** in the same box. Copy A (real `h1`, ink #14141A) wrapped in `sk-seam--ink` with clip-path `polygon(0 0, 68% 0, 54.5% 100%, 0 100%)`; copy B (`<p aria-hidden="true">`, white #FFFFFF) wrapped in `sk-seam--light` with clip-path `polygon(68% 0, 100% 0, 100% 100%, 54.5% 100%)`. Both wrappers are `position: absolute; inset: 0` over the **whole stage** so the percentages coincide with the field polygon; the name block inside them is placed identically (same padding-left 34 %, same top). Eyebrow, lede and dots are single copies kept left of the seam (they never cross it).
  - Size: `font-size: clamp(4.25rem, 7.8vw, 7rem)`; line 1 "Senryaku" ends ≥ 2 letters past the seam; line 2 "Partners" ends ≥ 24px before img-02's left edge. If a language or font metric breaks this, reduce to 6.25rem — never move the name fully into the white band.
- **booking-bar:** `sk-book` Group (T3 extended), container 1280 (x 80→1360), `margin-top: -48px` (in flow, overlaps the stage foot), z-index 3, height 96, background #FFFFFF, `border: 1px solid #14141A`, r4, grid `1fr 1fr 1fr 320px`. Cells: padding 18px 28px, separated by 1px #DDDDDD vertical rules; label (Albert Sans 0.75rem/700 caps .06em #6B6B70) + value (Instrument Sans 1.375rem/1.2 700 #14141A, `white-space: nowrap`): NEXT SPRINT "Mon 11 Jan 2027" · FORMAT "5 days, on site or remote" · SEATS THIS QUARTER "2 of 4 left" (the "2" in #B8281C). Last column = the flush button (#D63A2C, white, Instrument Sans 1.1875rem/700, height 96 − 2, radius `0 3px 3px 0`, arrow 16px) → /book/. Hover button #B8281C `.2s ease`.
- **Overlay header (nav: overlay; one menu only):** `position: absolute; top: 0; inset-inline: 0; height: 76px; z-index: 50`, transparent over the hero's white top (the stage starts at y 88, so nothing sits under header text). Container 1280: wordmark left — inline SVG mark 18 × 18 (a square split by the same diagonal: ink / vermilion) + "Senryaku Partners" Instrument Sans 1.25rem/700 −0.01em ink; **one** Navigation block (anchor links) centred: Problem · Sprint · Deliverables · Cases · Fees · FAQ (Albert Sans 0.875rem/600 #14141A, gap 28px, hover #B8281C); right: language switcher (0.75rem caps) + small CTA "Book a sprint" (#D63A2C, white, 0.9375rem/700, padding 10px 18px, r4) → /book/. After scrolling 120px the header becomes `position: fixed` solid #FFFFFF with `border-bottom: 1px solid #DDDDDD` (tok(f) rule): implement with `@supports (animation-timeline: scroll())` keyframes on a sticky header wrapper (`animation-range: 0 120px`); unsupported / reduced motion / `?sp-static` / editor → solid white from the start. No scroll listener.
- **Vertical budget 1440×900:** header 0→76 · stage 88→780 (eyebrow ≈ 240, h1 ≈ 320→520, lede ≈ 552→636, dots ≈ 676) · booking bar 732→828 · pill 836→884 (left). All six KV items above the fold. **1280×800:** stage 88→592 (min 512 → 88→600), bar 552→648, pill 736→784; h1 ≈ 6.25rem.
- **Mobile 390×844 (no absolute positioning, no duplicated text, no vertical text):** header 60px solid white (wordmark 1.0625rem left, menu toggle right — anchor menu in overlay; CTA in the overlay). Then in flow: img-01 390 × 220 with diagonal bottom edge `clip-path: polygon(0 0, 100% 0, 100% 78%, 0 100%)` (`sp-parallax --sp-par: 6%`) · eyebrow · h1 "Senryaku" ink / "Partners" **#D63A2C** (the colour change kept per line; copy B `display: none`) 3.5rem/0.95 700 · lede 1rem · dots row · vermilion block (#E34234, `clip-path: polygon(0 14%, 100% 0, 100% 100%, 0 100%)`, padding 40px 20px 20px) with img-02 inside (4:3, r4, `sp-parallax --sp-par: 8%`) · booking bar as a stacked card: three label/value rows (1px #DDDDDD between) + full-width 56px button. Above the fold at 844: header, img-01, name, lede, dots, top of the vermilion block.
- **First-screen saturation (vivid):** cap **55 %** (palette_energy vivid). Target 18–28 %: vermilion field visible ≈ 15 %, header CTA + booking button ≈ 3 %, img-02 warm accents ≈ 2 %; img-01/img-02 high-key and low-saturation (white walls, pale wood). Check with `scripts/check-first-screen.py`.

---

## 4. Home blocks (order fixed; landing-longform, anchors in the header)

Container 1280 (x 80→1360, tok(c)); sections separated by a 1px #DDDDDD rule inside the container (tok(c)); section padding 96px 0 (tok(c) 40px scaled for a long landing page); section head = h2 left + right-aligned "see all" link with arrow disc (T4) where a page exists; heading-to-content gap 24px, card gap 24px (tok(c)).

| # | Block (pattern slug) / anchor | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 0 | header | overlay header, anchor menu + CTA | §3 | — | — |
| H1 | front-hero `#top` | the KV, the offer | diagonal-split / split-over-seam / booking-bar (§3) | img-01, img-02 | eyebrow + name + 16-word lede + 3 promises + bar |
| H2 | front-problem `#problem` | "Compared on price" — the problem, with figures | #FFFFFF. Grid 7/5, gap 48: left h2 "Your product is better. Your buyers compare the price." (2.75rem/1.12 700) + §4.1 p1 + p2; right img-03 (4:5, r6, 1px #E5E5E5). Below, full container: **figure row** of 4 equal cells (1px #DDDDDD vertical rules, padding 24px 28px): numeral Instrument Sans 4rem/1 700 #B8281C with unit 1rem/700 (tok(b) figure + small unit): "5 days" sprint length · "12 interviews" before day one · "3 deliverables" you keep · "4 sprints" per quarter, each with a 1-line caption 0.875rem #666; numerals `sp-count`. Then **query bar** (T3) "Seen as the cheaper option? Book the week that changes the comparison." | img-03 | h2 + ≈140 words + 4 captions |
| H3 | front-sprint `#sprint` | T2 — the sprint week as five tickets | panel #F6F6F4, **inset 40px from the viewport edges, r8** (tok(d) Rakuten yellow ground r8 inset 40 — yellow replaced, see §6), padding 72px 0. Head: h2 "One week, five tickets" + 1 lead line + "The full week" link + arrow disc → /sprint/. Row: 5 stubs (`sp-stagger`, each `sp-reveal sp-reveal--up`), width (1280 − 4×24)/5 ≈ 237px; spec in §1 T2. Days: 01 Map the comparison · 02 Name the problem · 03 Draw the category · 04 Write the narrative · 05 Test and hand over (outputs + hours §8). <1100px: horizontal scroller container (`overflow-x: auto`, scroll-snap, reveal on the **container**, not the children); arrow discs at both ends half outside the rail (32px) are decorative on desktop and hidden on touch. | img-04, img-05, img-06, img-07, img-08 | h2 + lead + 5 × (title + 12 words) |
| H4 | front-deliverables `#deliverables` | what you keep (Rakuten ranking rows) | #FFFFFF. Grid 7/5: left h2 "Three things you keep" + 3 ruled rows (1px #DDDDDD, padding 28px 0, grid `72px 1fr auto`): rank numeral "1" "2" "3" (Instrument Sans 2.5rem/1 700 #B8281C), title (1.375rem/1.3 700) + 2 lines (1rem/1.65 #333), chip right (0.75rem/700 caps, ink on #FFD60A r2 — the only yellow: "MAP", "STORY", "NAMES"); rows `sp-stagger` + `sp-reveal--up`. Right: img-10 (4:5, r6) `position: sticky; top: 108px` ≥960px | img-10 | h2 + 3 × 35 words |
| H5 | front-band | the promise (Rakuten banner energy, depth) | full-bleed Group `sp-parallax` (`--sp-par: 10%`), height 480px at 1440 (3:1), `figure>img` img-09 (bright wide workshop room), white veil `rgba(255,255,255,.18)` as a pseudo-element outside the moving layer. Centred, in flow: one line on a solid white label block (padding 14px 22px, r4): "Stop being the cheaper option. Become the other category." (Instrument Sans 2.25rem/1.15 700 ink, the last two words #B8281C), then the **query bar** (T3, max 880 wide) "Two sprint seats left this quarter." No text directly on the photo. | img-09 | 18 words |
| H6 | front-cases `#cases` | proof without fake numbers (Rakuten product cards) | #FFFFFF. Head: h2 "Three companies, three new categories" + "All cases" link + disc → /cases/. 3 cards (gap 24, `sp-stagger` + `sp-reveal--up`): photo 4:3 r4 (img-11, img-12, img-13), chip (vermilion #D63A2C white 0.75rem/700 r2: "API GATEWAY", "CI RUNNERS", "OBSERVABILITY"), before → after line: "Before: ‘a cheaper gateway’" (0.875rem #666, strikethrough 1px) / "After: **Contract-first gateway**" (1.375rem/1.3 700 ink), then the time figure **"19 days"** (Instrument Sans 2.25rem/700 #B8281C + unit 0.875rem "sprint to new homepage") — Rakuten price figure pattern; 30-word note. | img-11, img-12, img-13 | h2 + 3 × 45 words |
| H7 | front-clients | who it is for (Rakuten brand row, text only) | #FFFFFF, padding 48px 0, between 1px #DDDDDD rules; label "Sprints so far, by product type" (0.75rem caps #6B6B70) + one wrapping row of 8 type names (Instrument Sans 1.25rem/700 #14141A, separated by 6px #E34234 dots): API gateways · Observability · CI runners · Feature flags · Database tooling · Auth SDKs · Edge runtimes · Code-review bots. Static (no marquee; effect budget §9). | — | 10 words |
| H8 | front-founders `#founders` | the founders' note (narrative) | #FFFFFF. Grid 5/7 gap 64: left img-14 (4:5 r6); right eyebrow "A note from the founders", h2 "We were the cheaper option once." + §4.1 p3 (≈90 words) + p4 (≈60 words) + signature line "Mara Lindqvist & Kofi Mensah — founders" (0.9375rem/700) + link "About the studio" + disc → /about/. Single `sp-reveal--up` on the text column. | img-14 | ≈160 words |
| H9 | front-fees `#fees` | price list + what is included | panel #F6F6F4 inset 40px r8, padding 72px 0. Head h2 "Fees" + "Full fee page" link → /fees/. Top: the **sprint coupon stub** (T2 large: 100% width of a 5/12 column) "€24,000 / sprint" (numeral 4.5rem/700 #B8281C, unit 1.125rem) with "Includes: 5 days, 3 strategists, 12 interviews, all three deliverables" on the stub and "50 % at booking · 50 % on day 5" under the tear; right 7/12: "What is included" list (6 lines, ink check glyph). Below: **price table full container width** (§8 six rows; columns Item | Unit | Price, price right `white-space: nowrap`). No reveal on the table or stub. | — | stub + 6 lines + table |
| H10 | front-faq `#faq` | objections | #FFFFFF. h2 "Questions founders ask" left 4/12 + list 8/12 of 6 `details/summary` rows (1px #DDDDDD, summary 1.125rem/700, chevron right 12px rotates 90° `.2s ease`); answers 1rem/1.65 #333 (§8 FAQ). | — | 6 × 40 words |
| H11 | front-close `#book` | the single CTA, last time + waitlist | #14141A ink slab (full width), padding 96px 0, white text. h2 "Book a positioning sprint" (Instrument Sans 3.5rem/1.05 700 white) + 1 line (Albert Sans 1.125rem rgba(255,255,255,.82)): "Fit call within 2 working days. First sprint from 11 January 2027." + **query bar** (T3 on dark: bar #FFFFFF, hairline #FFFFFF, button #D63A2C). Then (margin-top 56px, 1px rgba(255,255,255,.18) top rule, padding-top 40px, grid 5/7): left "Not this quarter? Join the waitlist" (1.5rem/700) + 1 line "The Seam: one letter a month and first notice of new sprint dates."; right **newsletter slot** (§12, dark tokens). No reveal here. | — | ≈45 words |
| F | footer | address, hours, inner pages | #F6F6F4, padding 64px 0 0; 4 columns (Albert Sans 0.875rem/1.7 #333): wordmark + address; sprint desk hours; links (About, Sprint, Cases, Fees, Updates, Waitlist, Book, Contact); legal (Privacy, Terms) + emails + phone. Bottom strip #14141A 48px: "© Senryaku Partners · Eastport" 0.75rem white 70 %. | — | — |
| — | pill | T4 fixed pill (≥782px) | §1 T4 | — | 4 words |

**Photo positions on home: 14** (img-01 … img-14; ≥8 ✔), all distinct.
**Home words (en):** H1 ≈45 + H2 ≈170 + H3 ≈90 + H4 ≈115 + H5 ≈18 + H6 ≈150 + H7 ≈12 + H8 ≈165 + H9 ≈80 + H10 ≈250 + H11 ≈45 ≈ 1,140 (≥250 ✔; ≥3 narrative paragraphs: H2 p1, p2, H8 p3, p4 ✔).

### 4.1 Narrative paragraphs (draft; rewrite freely, keep the facts)
1. (H2) "Developer-tool buyers line up three tabs and a pricing page. If your product looks like the others, the comparison ends at the cheapest plan — no matter how much better your latency, your SDK or your docs are. Most of the teams we meet are not losing on product. They are losing on the frame the buyer brings to the comparison."
2. (H2) "A positioning sprint changes the frame. In five days we work out what you are actually compared with, name the problem only you solve, and draw the category where you are the obvious answer. You leave with a map, a narrative and a naming ladder your team can ship the following Monday."
3. (H8) "We started Senryaku Partners in 2019 after six years selling a database tool that every buyer called ‘the cheaper alternative’. The product was faster. Our words were borrowed from the market leader. When we finally drew our own category on a wall, sales calls changed within a month."
4. (H8) "Today seven of us run four sprints a quarter from a studio on the Eastport canal, for startups between their first ten customers and their Series B. We take one company per week, never two competitors in the same year, and we only book a sprint after a thirty-minute fit call."

### 4.2 Comparison with recent homes (structure must not repeat)
| Theme | Home order |
|---|---|
| Aida Counsel | hero / problem / argument / method / engagements / casebook / letters / prep-call |
| Kimeru Academy | hero / promise / sampler / cohorts / instructors / demo-day / stories / faq / book / waitlist |
| Narau Academy | hero / map / modules / chapters / weeks / people / fees / notes / band / close |
| Ondo Partners | hero / intro / band / services / ledger / weeks / commission / notes |
| **Senryaku Partners** | **diagonal-split hero with name across the seam + booking bar · problem with count figures + query bar · five perforated day-tickets on an inset panel · three ranked deliverables beside a sticky photo · parallax band with a query bar · three before→after case cards · product-type row · founders' note · fees with a coupon stub + full-width table · FAQ · ink close with query bar + waitlist** |

Why not alike: no recent home splits the first screen on a diagonal with the name changing colour across it, or carries a booking bar (Aida, Ondo and Narau use photo/band heroes); the week appears as **perforated tickets** in one row, not a week ledger (Ondo), weeks list (Narau) or cohort rows (Kimeru); deliverables are ranked rows with yellow chips, not a casebook (Aida) or modules (Narau); cases are before → after cards, not letters/notes; the single repeated query-bar CTA has no counterpart in those homes. Aida's "problem" block is text-led — ours is a figure row with counted numerals and a photo. Kimeru also ends in FAQ + waitlist; ours differs by the ink slab with the query bar and the coupon-stub fees before it, and the FAQ is a two-column (4/8) list.

---

## 5. Inner pages (11 pages + 1 post; header = anchors, inner pages from the footer and in-page links)

| Page | Slug | Key content | Techniques | Images (no repeat within a page) | Form |
|---|---|---|---|---|---|
| About | about | the studio story (2019, the "cheaper alternative" years), how we work (one company a week, no competitors in the same year), the seven people (§8) as ruled rows with role + one line, studio on the Eastport canal | T1 head; T3 | head img-14; img-15, img-09 | — |
| Sprint | sprint | the week in full: five large stubs with 80-word paragraphs, hours and outputs; pre-sprint interviews (12, two weeks before); what we need from you (founder + product lead all five days, 4 sales recordings) | T1; T2 full; T3 | head img-06; img-04, img-05, img-07, img-08 | — |
| Cases | cases | three cases (§8): situation, the comparison buyers made, the category we drew, the narrative and names, what shipped and when; each header is a stub | T1; T2 stubs; T3 | head img-13; img-11, img-12, img-03 | — |
| Fees | fees | **price table** (§8, six rows) full width, sprint coupon stub, payment, what is not included (copywriting of the whole site, trademark filing), cancellation (reschedule free up to 21 days before) | T1; T2 stub; T3 | head img-10; img-02 | — |
| Book | book | booking page: the six-step path (§8) as 2 × 3 small stubs, what to send (product URL, three competitors buyers name, team size), next sprint dates (11 Jan, 25 Jan, 8 Feb, 22 Feb 2027); then the form | T1; T2 (six stubs) | head img-02; img-15 | **contact slot** + mailto fallback (sprints@) |
| Contact | contact | studio address, sprint desk hours, phone, two emails, getting there (Eastport Central, 8 minutes on foot along the canal) | T1 | head img-15 | **contact slot** + mailto fallback (hello@) |
| Waitlist (newsletter) | waitlist | early-access / waitlist signup: what "The Seam" contains (one essay, one map we liked, new sprint dates first), cadence, privacy line | T1 | head img-16 | **newsletter slot** |
| Updates (posts list) | updates | role `posts`, empty content; cards like H6 (photo 4:3, chip, title, date) 3-up | T1 head (from the archive template) ; T3 at the foot | — | — |
| Thanks | thanks | post-signup / post-booking confirmation: a confirmation ticket stub (request received · reply within 2 working days · fit call 30 min), what happens next, link back home | T1; T2 | head img-16 (wedge only) | — |
| Privacy | privacy | what we collect (form fields, email), why, retention (24 months), no ad trackers, contact | T1 (vermilion wedge only); T3 | — | — |
| Terms | terms | booking, deposit 50 %, rescheduling (free up to 21 days), confidentiality, ownership of deliverables (yours on final payment) | T1 (wedge only); T3 | — | — |
| Post | launch-note-sprint-2027 | "Sprint dates for winter 2027 are open" — launch note; category Updates; tags sprint, positioning | T1 small | img-07 | — |

theme-meta `pages`: home, about, news (→ updates), article (→ post), category (Updates), tag (positioning), newsletter (→ waitlist page), contact (→ contact page). ≥9 reachable pages ✔. Extra short posts: 2026-11-30 Method "Why we never take two competitors in a year"; 2026-11-09 Updates "What a naming ladder is (and is not)"; 2026-10-19 Cases "Drawing the map for a CI runner".

---

## 6. Palette (reference relationships kept; brand hue = row vermilion)

| Role | Hex | Share | Source token |
|---|---|---|---|
| Brand field (hero field, seam wedges, chips) | #E34234 | ≈15 % first screen, ≈4 % page | row hex (vermilion). Replaces Rakuten crimson #BF0000 (tok(a)): the plan fixes the vermilion family; relationship kept — one saturated red on white with ink, red = the action |
| Action (buttons, query-bar button, small chips with white text) | #D63A2C | ≈3 % | #E34234 −4 % lightness (within ±5 %) so white text reaches 4.6:1 |
| Deep (red text, numerals, eyebrows on white) | #B8281C | text | closest to tok(a) #BF0000 crimson used for price figures; 6.1:1 on white |
| Ground | #FFFFFF | ≈60 % | tok(a) #FFFFFF, unchanged |
| Panel (sprint and fees insets, footer) | #F6F6F4 | ≈15 % | tok(a) #F7F7F7 panels, −0.5 % lightness |
| Ink (headings, close slab, hairlines, footer strip) | #14141A | ≈8 % (close slab) | row "ink"; darker than tok(a) #333333 for vivid contrast |
| Body text | #333333 | text | tok(a) #333333, unchanged |
| Secondary text | #666666 / #6B6B70 (labels) | text | tok(a) body #666666 |
| Rules | #DDDDDD (section rules), #E5E5E5 (card borders), #CCCCCC (dashes, discs, dots) | lines | tok(c)(d)(f) |
| Accent sun (chips in H4 only, pill ring) | #FFD60A | <1 % | tok(a) yellow #FFF100, slightly warmer so ink text reads 13:1 |

- **Large yellow ground not used:** Rakuten's yellow sale section (tok(a), ≈15 % of that section) becomes the #F6F6F4 inset panel with the same geometry (inset 40px, r8); a large high-saturation yellow area next to vermilion breaks the house rule against big saturated fields — the yellow survives only as chips and the pill ring.
- Contrast: white on #D63A2C 4.6:1 ✔; white on #E34234 4.1:1 — used only for ≥ 3.5rem name letters and large text (≥ 3:1 ✔); #B8281C on #FFFFFF 6.1:1 ✔; #333 on #F6F6F4 11.8:1 ✔; white on #14141A 18:1 ✔.
- First screen: cap 55 % (vivid), target 18–28 % (§3).

---

## 7. Type (font_direction: sans)

- **Latin display / headings:** **Instrument Sans** (variable, wght 400–700, wdth 75–100; roman + italic). **Latin body / nav / labels:** **Albert Sans** (variable, wght 400–700; roman + italic). Both sans (row fonts; Rakuten uses gothic sans throughout, tok(b)). Self-hosted woff2 in `assets/fonts/`, declared in theme.json `settings.typography.fontFamilies` with **`fontFace`** (editor iframe and front end load the same files); listed in theme-meta `fonts[].files` with license (OFL) + `licenseFile`; family names in readme.txt.
- **CJK (gothic / sans):** headings **Noto Sans TC** (zh-TW subset) / **Noto Sans JP** (ja subset), bundled subset woff2 declared in theme.json fontFace (Hokuto/Hada subset workaround; the zh subset script is broken). CJK body uses system sans only (no bundled CJK font in body stacks, no Japanese font in the zh stack). No Mincho / Ming serif anywhere. style.css uses `:lang(` → copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once` it. `check-editor-fonts.mjs` must pass in en and zh-TW.
- **Stacks:**
  - heading en/fr/de: `"Instrument Sans", "Helvetica Neue", Arial, sans-serif`
  - body en/fr/de: `"Albert Sans", system-ui, -apple-system, "Segoe UI", Arial, sans-serif`
  - `:root:lang(zh*)` heading: `"Instrument Sans", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`; body: `"Albert Sans", "PingFang TC", "Microsoft JhengHei", "Heiti TC", sans-serif` (system only)
  - `:root:lang(ja)` heading: `"Instrument Sans", "Noto Sans JP", "Hiragino Kaku Gothic ProN", "Yu Gothic", Meiryo, sans-serif`; body: `"Albert Sans", "Hiragino Kaku Gothic ProN", "Yu Gothic", Meiryo, sans-serif` (system only; tok(b) Meiryo / Hiragino Kaku Gothic)
- **Scale** (16px root; Rakuten's chrome is small — 12–20px — so sizes are scaled ×1.6–2 for a landing page while keeping its weight contrast: heavy 700 display vs 400 body, tok(b)):
  | Use | Size / weight / line-height |
  |---|---|
  | Hero name (theme.json `display`) | **7rem** / 700 / 0.9, −0.03em (largest ≥4.25rem ✔) [tok(b) banner display 80–100px heavy]; `clamp(4.25rem, 7.8vw, 7rem)`; 390 3.5rem |
  | Inner h1 (seam head) | 4.25rem / 700 / 0.98, −0.025em; 390 2.5rem |
  | Coupon numerals / fee stub | 4–4.5rem / 700 / 1 + unit at 1–1.125rem [tok(b) figure 20/700 + 12 unit, ratio kept ≈ 4:1] |
  | Close h2 | 3.5rem / 700 / 1.05 |
  | Section h2 | 2.75rem / 700 / 1.12, −0.02em [tok(b) section heads 20/700, scaled] |
  | Case "after" / row title | 1.375rem / 700 / 1.3 |
  | Card / stub title | 1.125rem / 700 / 1.35 [tok(b) card 14px bold, scaled] |
  | Lede | 1.125rem / 400 / 1.55 |
  | Body | 1rem / 400 / 1.65 Albert Sans |
  | Nav | 0.875rem / 600 |
  | Button | 0.9375rem/700 (header) · 1.1875rem/700 (query-bar button) |
  | Eyebrow / labels | 0.75–0.8125rem / 700 / caps .06–.08em |
  | Chip | 0.75rem / 700, r2, padding 3px 6px [tok(f) 12px bold chips r2] |
- zh-TW / ja: heading sizes ×0.75 (hero name stays Latin "Senryaku Partners" in every language, size unchanged), body line-height 1.85, no uppercase transform; fr/de `hyphens: auto` (never on the hero name).

---

## 8. Fixed facts (brand.md must match; identical in every language)

- **Name / place:** Senryaku Partners — category design studio for developer-tool startups. Studio 3, 18 Canal Row, Eastport (fictional). Founded **2019** by **Mara Lindqvist** and **Kofi Mensah**. **7** people. **4** sprints a quarter, one company per week, never two competitors in the same calendar year.
- **The offer:** the **positioning sprint** — 5 days (Mon–Fri), 3 strategists, 12 pre-sprint interviews (8 customers + 4 lost deals), 3 deliverables (category map · launch narrative · naming ladder). Next sprint **Mon 11 January 2027**; winter dates 11 Jan, 25 Jan, 8 Feb, 22 Feb 2027; seats this quarter **2 of 4 left**.
- **Sprint week (stubs):**
  | Day | Title | Output | Hours |
  |---|---|---|---|
  | 01 Mon | Map the comparison | the buyer's comparison table, as buyers really fill it in | 09:30–17:00 |
  | 02 Tue | Name the problem | one problem statement only you can claim | 09:30–17:00 |
  | 03 Wed | Draw the category | the 2×2 category map, printed on the wall | 09:30–17:00 |
  | 04 Thu | Write the narrative | one-page narrative + three messages + naming ladder | 09:30–17:00 |
  | 05 Fri | Test and hand over | five buyer test calls, handover session | 09:30–16:00 |
- **Deliverables (3):** 1 Category map (MAP) · 2 Launch narrative (STORY) · 3 Naming ladder (NAMES).
- **Hours:** sprint desk Mon–Fri 09:00–18:00 (CET); replies within **2 working days**; fit call **30 minutes**, free.
- **Booking path (Book page, 6 stubs):** 01 Send your product URL and three competitors → 02 30-minute fit call within 2 working days → 03 scope and date confirmed within 1 week, 50 % deposit → 04 12 interviews in the two weeks before → 05 sprint week, Mon–Fri → 06 follow-up review on day 30.
- **Price list (6 rows; € per company, excl. VAT):**
  | Item | Unit | Price |
  |---|---|---|
  | Positioning sprint — 5 days, 3 strategists, 3 deliverables | per sprint | €24,000 |
  | Pre-sprint interviews — 8 customers + 4 lost deals | package | €6,500 |
  | Naming ladder extension — product tiers and feature names | add-on | €4,800 |
  | Launch narrative pack — homepage, pitch deck and docs intro rewritten | add-on | €7,200 |
  | Follow-up review — 90 minutes, 30 days after the sprint | per session | €1,400 |
  | Category check-in — half day | per quarter | €3,900 |
  Typical first engagement (sprint + interviews) **€30,500**. Payment 50 % at booking, 50 % on day 5. Rescheduling free up to 21 days before the sprint. Home H9 stub shows €24,000 / sprint; the home table shows all six rows.
- **People (7):** Mara Lindqvist — co-founder, category strategist (leads Day 3); Kofi Mensah — co-founder, narrative and naming (leads Day 4); Ines Duarte — research lead, runs the 12 interviews; Theo Brandt — developer-marketing strategist; Priya Raman — facilitator, runs the sprint room; Sun-hee Park — map and visual designer; Lucas Moreau — sprint desk, bookings and fit calls.
- **Cases (3; fictional companies):**
  1. **Lantern Gate — API gateway, 14 people.** Before: "a cheaper gateway". After: **"Contract-first API gateway"**. New homepage live **19 days** after the sprint. Lead: Mara Lindqvist.
  2. **Brindle Runner — CI runners, 22 people.** Before: "CI minutes for less". After: **"Merge-queue runners"**; pricing page rebuilt around queue time, live **26 days** after. Lead: Kofi Mensah.
  3. **Ferrous Trace — observability, 9 people.** Before: "lightweight observability". After: **"Cost-capped tracing"**; naming ladder adopted for three product tiers, **12 days** after. Lead: Theo Brandt.
  No revenue, conversion or growth figures anywhere.
- **FAQ (6):** Do we need a finished product? (no — a product with paying users) · Who must attend? (founder + product lead, all five days) · Remote or on site? (either; on site in Eastport or at your office in Europe, travel at cost) · Do you write our website? (no — the narrative pack add-on rewrites three pages) · Do you work with our competitors? (never two in the same year) · What if we need to move the date? (free up to 21 days before).
- **Contact:** sprints@senryaku-partners.example (Book fallback, waitlist fallback); hello@senryaku-partners.example (Contact fallback); +00 30 5550 1427. Eastport Central station, 8 minutes on foot along the canal.
- **Newsletter / waitlist:** "The Seam", monthly, first Tuesday at 08:00; waitlist subscribers hear about new sprint dates 7 days before they are published.
- **Daily routine (brand.md "day"):** 08:45 sprint room set (map wall cleared, printouts laid out) · 09:30 sprint session starts · 12:30 lunch with the client team · 13:30 afternoon session · 17:00 day's output printed and pinned · 17:30 desk replies to booking requests.

---

## 9. Scroll effects & parallax

Three sp effects (limit 3): **parallax**, **reveal-up with stagger**, **count**. Copy sp-scroll unchanged; style.css sets only `.sp-reveal { --sp-dist: 20px; --sp-dur: .6s; }`.

| Effect | sp-* class | Block | Source (reference) | Trigger / time / easing |
|---|---|---|---|---|
| **Parallax — hero walls (required)** | `sp-parallax` on `sk-hero__map` (img-01) **and** `sk-hero__work` (img-02), each Group `overflow: clip`; name, lede, bar outside the moving layers | H1 | Rakuten banner slider (≈0.5s translate, ease, tok(g)) — the walls' sideways slide turned into two depths | CSS scroll-driven `animation-timeline: view()`, sp-scroll.js IO fallback; `--sp-par: 8%` (map) and `12%` (workshop) desktop; `6%` / `8%` <782px; linear |
| **Parallax — band** | `sp-parallax` on H5 Group (`figure>img` img-09); label + query bar are siblings, not in the layer | H5; About (img-09 band) | same | `--sp-par: 10%` desktop, `6%` mobile; linear |
| Reveal up + stagger | parent `sp-stagger`, children `sp-reveal sp-reveal--up` | H3 stubs (5) — on the **container** below 1100px; H4 rows (3); H6 cards (3); H8 text column (single); Sprint, Cases inner | Rakuten rails sliding in (0.4s ease, tok(g)) → a 20px rise | IO, 0.6s sp default curve `cubic-bezier(.23,1,.32,1)`, 20px, stagger .12s |
| Count | `sp-count` on each figure paragraph (`5 <small>days</small>`) | H2 figures (4); H6 "19 / 26 / 12 days" | Rakuten price figures + small unit (tok(b)) | IO, 1.2s easeOutCubic; final string restored |
| Header (not sp) | theme CSS scroll-timeline, range 0–120px | site-wide | Rakuten fixed header stack | linear; solid from the start when unsupported / reduced / static / editor |
| Hover (not sp) | CSS | buttons, query bars, cards, discs, FAQ chevron | tok(g) 0.2s ease | `.2s ease`, hover transitions carry `transition-delay: 0s` |

- **No reveal in the hero**, on forms (H11 waitlist row, Book, Contact, Waitlist pages), on the fees stub/price table, FAQ, or legal text. Children of horizontal scrollers get no reveal.
- `.sp-reveal` on home ≈ 5 + 3 + 3 + 1 + 4 (H2 figures row as one stagger group) = 16 in 5 of 11 blocks (≤60 % ✔).
- Parallax kept on mobile. Verify with `check-parallax.mjs` (≥6px desktop and mobile, 0 under reduced motion; ≥3 reveals hidden before entering, back in place after, no transparent leftovers at the bottom).

---

## 10. Images (16; one STYLE for all)

**Imagery: photo** (stage-a IMAGERY = photo → real high-key photography STYLE; the reference is photographic).

STYLE: `High-key bright documentary photograph, real modern workshop studio, soft even daylight from large windows, white walls and pale birch wood, clean bright exposure with gentle shadows, natural colours with small warm accents (a vermilion-red mug or pen at most), 35mm lens, candid unposed moment, diverse adult professionals of a software startup in casual clothes, faces partly turned or in soft focus, hands at work, printed sheets and sticky notes shown with blurred illegible marks only, laptop and monitor screens blank or softly blurred, airy negative space, no text, no letters, no numbers, no legible writing, no logos, no brand marks, no Japanese elements.`

| id | Subject / composition | Ratio / px | Used on (★ = home) |
|---|---|---|---|
| img-01 | **KV left wall:** white wall with a large printed 2×2 map (two crossing axes drawn as thick lines), clusters of pastel sticky notes in two quadrants, one hand placing a vermilion note; frontal, slight angle | 3:4, 1200×1600 | ★ H1 left |
| img-02 | **KV right wall:** workshop table from slightly above, three people (diverse) leaning in, hands pointing at printed map sheets, a laptop with a blank screen, mugs, daylight | 3:4, 1200×1600 | ★ H1 right; Fees; Book head |
| img-03 | Founder at a standing desk comparing three browser windows on a laptop (screens blurred blank), a notebook with a hand-drawn table (illegible) | 4:5, 1200×1500 | ★ H2; Cases |
| img-04 | Day 1 thumbnail: rows of sticky notes on a window pane, a hand moving one | 1:1, 900×900 | ★ H3 stub 1; Sprint |
| img-05 | Day 2 thumbnail: hand writing on an index card with a thick marker (marks illegible), other cards fanned | 1:1, 900×900 | ★ H3 stub 2; Sprint |
| img-06 | Day 3 thumbnail: a 2×2 map taped to a table, two hands aligning it | 1:1, 900×900 | ★ H3 stub 3; Sprint head |
| img-07 | Day 4 thumbnail: printed draft pages with pen edits beside a laptop with a blank document | 1:1, 900×900 | ★ H3 stub 4; Sprint; post |
| img-08 | Day 5 thumbnail: person with a headset on a call at a laptop (screen blank), notes beside | 1:1, 900×900 | ★ H3 stub 5; Sprint |
| img-09 | Wide bright workshop room: long table, whiteboard wall with pinned sheets, morning light, two people at the far end | 3:1, 2000×667 | ★ H5 band; About band |
| img-10 | Close-up: a finished printed category map folded on a birch table, a coffee cup, a pencil | 4:5, 1200×1500 | ★ H4 sticky; Fees head |
| img-11 | Small startup team around a monitor (blurred), one standing and pointing, bright office | 4:3, 1200×900 | ★ H6 case 1; Cases |
| img-12 | Developer desk with a mechanical keyboard, two monitors with blurred code-like shapes (no legible characters), a plant | 4:3, 1200×900 | ★ H6 case 2; Cases |
| img-13 | Team pinning cards in a row on a white wall, seen from behind | 4:3, 1200×900 | ★ H6 case 3; Cases head |
| img-14 | Two founders (a woman and a man, diverse) at a whiteboard seen from behind and side, one drawing an axis | 4:5, 1200×1500 | ★ H8; About head |
| img-15 | Studio entrance and sprint desk by the canal window: tidy desk, a blank wall calendar, a coat on a hook | 3:2, 1600×1067 | Contact head; About; Book |
| img-16 | A printed letter and an envelope on a white desk with a cup, early light (no legible text) | 3:2, 1600×1067 | Waitlist head; Thanks |

16 images (within 12–18). Home uses 14 (★). Each webp ≤300 KB, ≤2000px; 0 cut-outs. Inspect each with Read; regenerate frames with legible text/numbers, logos, broken hands/faces, dark or moody grade, or strong saturated colour casts.

---

## 11. Responsive rules

- **390px first screen:** no vertical text; no absolutely positioned labels; the duplicated name copy is `display: none`; everything in flow (§3). No horizontal overflow at 390, 800, 1280 (`html, body { overflow-x: clip }`).
- H2: photo below the text (4:3); figure row 2 × 2 cells. H3: stubs in a horizontal scroller (own container, 78 % card width, scroll-snap), no reveal on children. H4: sticky off <960px, photo above rows. H5 band 390 × 300, label 1.5rem, query bar stacks (text above, button full width). H6 cards 1-up. H8 photo above text. H9: stub full width above the list. H10: head above the list. H11: query bar stacks; waitlist field and button full width.
- **Query bar** <600px: sentence 2 lines, button becomes a full-width row under the text inside the same hairline box (still flush at the bottom edge, radius `0 0 4px 4px`).
- **Price table** (home H9 and Fees) at ≥782px: **full container width** (1280 or the content width), 3 columns (Item | Unit | Price), price column `white-space: nowrap; text-align: right; width: 1%`, never clipped at 800 or 1280; rows 1px #DDDDDD. **Every table at <782px stacks**: each row a block — item (Instrument Sans 1rem/700), then "Unit · Price" on one line with price right-aligned and nowrap.
- Booking bar ≥1100px as §3; 782–1099px grid `1fr 1fr 1fr` with the button as a full-width row below; <782px stacked card.
- Header: full row ≥1100px; below, wordmark + toggle (overlay menu with the anchors and CTA).

---

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)

- Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, its CSS and editor JS unchanged to `assets/`; `require` in functions.php. Each form is its own dynamic block via `shippress_form_slot`; **never in the first screen** of any page (on Book, Contact and Waitlist the form sits after the seam head and an intro block); **no sp-reveal** on any form or its wrapper.
- **Book page** (`#book-form`, after the six stubs) and **Contact page** (after the address block): `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`, `$fallback` = `ob_start()`-buffered literal button markup: Book → "Email the sprint desk" → `mailto:sprints@senryaku-partners.example?subject=<forms_contact_subject>`; Contact → "Email the studio" → `mailto:hello@senryaku-partners.example?subject=<forms_contact_subject>`. Never a link to /contact/. Recommended plugin form fields (CF7/WPForms): name, company, role (founder / product / marketing / other), email, product URL, team size, "Who do buyers compare you with?" (textarea), preferred sprint month (select: Jan / Feb / Mar 2027 / later), on site or remote (radio), message, consent checkbox (privacy link).
- **Waitlist page** (standalone newsletter page, not an alias of the posts list) and **home H11 waitlist row**: `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'sprints@senryaku-partners.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )` (use the theme's real translation helper). Without plugins: required `type=email` + submit ("Join the waitlist"); native mailto POST with the entered address; notice "This opens your email app to send the request. You are not on the waitlist until we reply." MailPoet (explicit id) / Mailchimp for WP first; CF7/WPForms only via an explicit newsletter form id. Footer links to the Waitlist page (no second slot).
- **Tokens** (style.css maps theme.json tokens to `--sp-form-*`):
  - Light ground (#FFFFFF / #F6F6F4): `--sp-form-surface #FFFFFF`, `--sp-form-text #14141A`, `--sp-form-border #CCCCCC` (1px, tok(d)), `--sp-form-accent #D63A2C`, `--sp-form-on-accent #FFFFFF`, `--sp-form-focus #14141A` (2px outline, 2px offset), `--sp-form-radius 4px` (tok(d) r4). Submit = flush query-bar button look (vermilion, 1.0625rem/700).
  - Dark ground (H11 ink slab): surface #FFFFFF, text #14141A, border #FFFFFF, accent #D63A2C, on-accent #FFFFFF, focus #FFD60A 2px outline 2px offset; labels and notices rgba(255,255,255,.86).
  - Error: #B8281C text + border on light / #FF9A8F on dark, message 0.875rem under the field; success: #14141A on #F6F6F4 with a 3px #E34234 left rule (light) / white with the same rule (dark).
  - Inputs 52px tall, Albert Sans 1rem; labels 0.8125rem/700 caps .06em above the field; checkbox/radio 20px with `accent-color: #D63A2C`. Scope CSS to plugin classes and `.sp-newsletter-fallback`; no global form/input selectors. Test light and dark, 390 and desktop.
- **i18n (five languages, semantic keys in inc/i18n/en.php, extract with `L10N_SEMANTIC=1`):** `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email`, `forms_contact_subject`, `forms_name`, `forms_company`, `forms_role`, `forms_product_url`, `forms_team_size`, `forms_compared_with`, `forms_month`, `forms_format`, `forms_message`, `forms_consent`, `forms_error_required`, `forms_error_email`, `forms_success`. Localise (not translate literally) in zh-TW, ja, fr, de, including dynamic block attributes. Pass `form-runtime-check.php` in five languages and `repo-gates.sh forms`.

---

## 13. Home acceptance checklist

1. Overlay header: wordmark with diagonal mark, **one** anchor menu (Problem · Sprint · Deliverables · Cases · Fees · FAQ), language switcher, small vermilion CTA; turns solid white with a 1px rule after 120px (solid from the start under `?sp-static`/reduced motion).
2. Hero: three parallel steep diagonals — img-01 map wall left, white band, flat #E34234 field with img-02 inset right; both photos high-key; two parallax speeds (8 % / 12 %).
3. "Senryaku Partners" at 7rem across the seam: ink left, white right, ≥2 letters per line on the vermilion side, no overlap with img-02; eyebrow, lede, three dots + "01 / 03" left of the seam.
4. Booking bar: white, 1px ink hairline, three equal cells (11 Jan 2027 · 5 days · 2 of 4 left) + flush vermilion button; overlapping the stage foot; fixed pill bottom-left without touching the bar. All KV items visible at 1440×900.
5. Problem block with photo, two paragraphs, four counted figures with small units, query bar.
6. Inset #F6F6F4 r8 panel with five perforated stubs (notches, dashed tear, 1:1 thumbnail, DAY chip, 4rem numeral + small unit).
7. Three ranked deliverables with yellow chips beside a sticky photo.
8. Full-bleed parallax band with white label block and query bar (no text directly on the photo).
9. Three before → after case cards with chips and counted day figures; product-type row; founders' note with photo and signature.
10. Fees: coupon stub €24,000 / sprint + full-width six-row table (price nowrap, right-aligned); same numbers as §8 and the Fees page.
11. FAQ (6) and ink close with the query bar + working waitlist slot (no reveal).
12. 14 distinct photos on home, no repeats, no cut-outs; first-screen saturation ≤55 % (target 18–28 %).
13. auto-gates pass at 390/800/1280; check-parallax passes desktop + mobile; reduced motion and no-JS show everything; 390 first screen has no vertical/absolute labels and no duplicated name.
14. The CTA wording "Book a positioning sprint" is identical everywhere it appears (hero bar, H2, H5, H11); all numbers equal §8.

---

## 14. Similarity table (target ≈80 %; values from `reference-tokens.md`)

| Dimension | Reference (token) | This theme |
|---|---|---|
| Ground | #FFFFFF ≈55 % first screen; panels #F7F7F7 (a) | #FFFFFF ≈60 %; panels #F6F6F4 |
| Brand red | crimson #BF0000, buttons/prices/headline, ≈18–20 % first screen incl. banner art (a) | vermilion #E34234 field + #D63A2C actions + #B8281C figures, 18–28 % first screen |
| Ink / text | #333333, body #666666 (a) | headings #14141A, body #333333, secondary #666666 |
| Accent yellow | #FFF100, sale ground + coupon tiles (a) | #FFD60A chips + pill ring only (<1 %) — large yellow ground replaced (§6) |
| Contrast | red on white, white on red, ink on white (a) | same three pairs |
| Hero structure | 1440 × 300 banner in three equal columns: photo wall · centred heavy headline · photo wall (e) | three diagonal columns: map wall · name band · vermilion field with workshop photo, 692px tall |
| Headline | heavy, slanted 80–100px, red on white (b) | Instrument Sans 7rem 700 −0.03em, ink → white across the seam |
| Pager | 10 dots 5px, active crimson; arrow discs (f)(g) | 3 dots 6px #CCC, active vermilion 20 × 6; arrow discs on section links |
| Coupon tiles | ~172 square, dashed inner outline, big numeral + small unit, chips 12/700 r2 (d)(f) | perforated stubs 237 wide, notches + dashed tear, 4rem numeral + 1rem unit, chips 0.75rem/700 r2 |
| Search + button | 864 × 40 field, square-left, 1px grey; crimson 56 × 40 flush button (c)(d) | query bar 64px, 1px ink, r4 outer; flush vermilion button, the one CTA |
| Fixed pill | bottom-left, white, gradient ring (f)(g) | bottom-left 200 × 48, white, gradient ring #E34234→#FFD60A |
| Section rule | 1px #DDDDDD between blocks, ~40px padding (c)(f) | 1px #DDDDDD between sections, 96px padding |
| Section head | heading left + "see all" right with chevron (f) | h2 left + "see all" + 32px arrow disc right |
| Container | 1280 (x 80–1360) (c) | 1280 (x 80–1360) |
| Gaps | heading→row 24, card gap 24 (c) | 24 / 24 |
| Radius | buttons 4, cards 4–6, yellow ground 8 inset 40, chips 2, discs round (d) | buttons/bars 4, cards/stubs 6, panels 8 inset 40, chips 2, discs 32px round |
| Borders / shadow | cards 1px #E5E5E5, no shadow (d) | stubs/cards 1px #E5E5E5, no shadow |
| Imagery | product photographs on white, 1:1 thumbnails 136–156 (e) | high-key photographs on white, 1:1 stub thumbnails 148px; no cut-outs |
| Type family | Meiryo / Hiragino Kaku Gothic — sans (b) | Instrument Sans + Albert Sans; CJK Noto Sans TC/JP + system gothic |
| Type sizes | body 12–14, section 20/700, figure 20/700 + 12 unit, display 80–100 heavy (b) | body 16, h2 44/700, figure 64/700 + 16 unit, display 112/700 (scaled ×1.6–2, weights kept) |
| Motion — slider | banner/rails translate ~0.5s / 0.4s ease (g) | hero walls parallax 8 % / 12 %; reveal-up 20px .6s, stagger .12s |
| Motion — hover | 0.2s ease transforms (g) | .2s ease on buttons, bars, cards, discs |
| Motion — content | none (g) | count 1.2s on figures; no reveal in hero |
