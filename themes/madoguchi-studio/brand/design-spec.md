# Madoguchi Studio - Design spec (stage 1)

Row b50-4 · type business · track design-studio · archetype editorial-magazine · page_structure **process-timeline** · first_screen top-bottom-halves · nav **overlay** · font_direction **sans** · palette_energy **vivid** · photo_direction **low-key** · **IMAGERY: photo** (low-key documentary).
Reference: https://hellon.com/ (Nordic service-design consultancy - dimmed full-bleed documentary photo hero with overlay nav, a 5px colour stripe drawn through the headline, hairline-framed image/text panels, a three-column text-only case triptych, index-staggered fade-up). No secondary reference (the second candidate would not render and was dropped). Screens in `brand/ref/`, measurements in `brand/reference-tokens.md`, cited below as `tok(a)...tok(g)`.
All facts in section 8 are binding for the home page, every inner page and all five languages (en, zh-TW, ja, fr, de). Photographs, copy, names and the wordmark are our own; no Hellon photograph, text, logo, illustration or page layout is copied.

---

## 1. Borrowed signature techniques (all three must be obvious at a glance; do not "soften" any of them)

### T1 - Wayfinding stripe: one 5px colour line, container-wide, that splits the headline zone
- **Source:** hellon.com first screen (`ref/hellon-first.png`; tok(a)(f)). A 5px horizontal gradient line (pink to yellow to green to blue), exactly the container width (x 65 to 1375 at 1440, 1310px), drawn **between** the two lines of the giant uppercase H1, so the headline is cut in two by colour. It is the only saturated thing on the screen (<1% of pixels) and it is what you remember.
- **Ours:** the stripe becomes **floor tape in a permit office** - the line on the floor that tells a resident which window to walk to. Element `md-stripe`: a Group (no text), `height: 5px; width: 100%; max-width: 1310px; margin-inline: auto; background: linear-gradient(90deg, #5B21E6 0%, #7B4BF2 55%, #BFE6FF 100%)`, radius 0. Uses:
  1. **Hero seam (home H1):** the stripe sits exactly on the boundary between the photograph (top half) and the near-black headline area (bottom half): `margin-top: -5px; position: relative; z-index: 2` so its 5px lie on the photo's last 5px. At its **right end it turns 90 degrees** and drops as a 5px vertical lead (`md-stripe__lead`, a child Group, `position:absolute; right:0; top:0; width:5px; height: <distance to the card row>` - computed in CSS as `calc(var(--md-hero-text-h) + 32px)`, 212px at 1440x900; gradient `#BFE6FF -> #5B21E6` top to bottom) straight down to the top edge of the **violet hero card** (card 4). Story: the tape leads you to the right window. Static in the hero (no reveal).
  2. **Discovery route (home H3, Discovery page):** the stripe runs above the five steps as the line joining them; it draws left to right once (section 9).
  3. **Counter band (home H5):** the stripe sits on the bottom edge of the parallax band, under the statement.
  4. **Every inner page head:** the same seam between the head photo and the H1 (no lead).
  5. **Footer:** stripe as the footer's top rule.
- **Mobile (<782px):** stripe full container width (x 20 to 370), no vertical lead (hidden), still on the photo seam.
- **Do not weaken:** one solid 5px line (not 1px, not dashed, not a soft glow), container-wide, saturated violet to ice, physically dividing photo from headline; the only gradient on the site.

### T2 - Hairline-framed panel: a 1px frame with a flat picture flush to its top-left corner and the text column at x 784
- **Source:** hellon.com panels (`ref/scroll-hellon-2700.png`; tok(c)(d)(e)(f)). A 1310px-wide 1px mid-grey (~#333) frame, radius 0, no shadow. The picture (654x310, a flat coral tile with a pale card inside) is **flush to the frame's top-left corner**, and the frame continues **below** it as empty black - the picture does not fill the panel's height. Text column starts at x 784: tracked caps eyebrow (13px, .25em) -> light title 51px/56 three lines -> body 21px/33 -> "LEARN MORE" caps + 24px outline circle with arrow. The next panel is mirrored: text left (padding 64px), picture inset at the right (x 824 to 1278, top inset ~60px).
- **Ours (home H2, H6, H7 and many inner pages):** block style `md-frame` = Group, `border: 1px solid #33313F; border-radius: 0; max-width: 1310px; display: grid; grid-template-columns: 654fr 655fr; column-gap: 0`.
  - **Variant A "flush" (H2, Pilots 1 and 3):** col 1 = `figure>img`, `aspect-ratio: 654 / 310; object-fit: cover; align-self: start`, r0, flush to the frame top-left (no padding). The frame continues below the picture as empty #0B0A10. Col 2 = text, `padding: 16px 64px 64px 65px` (text starts at frame-x 719 = page x 784).
  - **Variant B "inset tile" (H6, Pilots 2 and 4, Services, Fees):** mirrored: col 1 = text, `padding: 64px 64px 64px 64px`; col 2 = a picture box `width: 454px` (34.7% of the frame), `aspect-ratio: 454 / 310` for photos, inset `margin: 60px 96px 64px auto`. On **H6 the box is a solid violet tile #5B21E6** (Hellon's coral tile) holding **a photograph card** centred inside it: card width 200px (44% of the tile), `aspect-ratio: 3 / 4`, top 28px, radius 6px 6px 0 0, `box-shadow: 0 14px 30px rgba(11,10,16,.38)`, and it is **cut by the tile's bottom edge** (tile `overflow: clip`; card height 267px > 310 - 28) exactly like Hellon's pale card.
  - **Variant C "full-height" (H7, Start page):** text col 1 with padding 64px, col 2 = photo filling the full panel height flush to the right/top/bottom frame edges (`object-fit: cover; height: 100%`), r0.
  - Text column contents (all variants): eyebrow Outfit 0.8125rem/1.4 500 uppercase `letter-spacing: .25em` #9C98B0 -> title Inter Tight 3.1875rem (51px)/1.1 400 #ECEAF5 (max 3 lines) -> body Inter Tight 1.3125rem (21px)/1.55 300 #CFCCDC -> link "LEARN MORE"-type: Outfit 1.125rem 400 uppercase `letter-spacing: .04em` #ECEAF5 + 24px outline circle arrow (inline SVG, 1.5px stroke, ice #BFE6FF on hover), gap 10px.
  - Vertical rhythm: 160px between consecutive panels (tok(c) section gap).
- **Mobile (<782px):** single column; picture first, full width, `aspect-ratio: 3/2` (variant A/C) or the violet tile 100% wide with the card 46% (variant B on H6); text padding 28px 24px 32px; the frame stays.
- **Do not weaken:** the 1px hairline frame and r0; the picture **flush to the corner** with empty frame space below it (variant A); the inset tile at x 824-1278 (variant B); one panel on home whose tile is **solid violet** with a cut-off photo card.

### T3 - Proof triptych: three text-only columns under a large light lede
- **Source:** hellon.com (`ref/scroll-hellon-900.png`; tok(b)(c)). A full-width lede set large and light (32px/41.6 w300), then three equal **text-only** columns (393px, gap 66px): light title 32px w300 (2 lines), a **bold** proof line (two short sentences of figures), a light body paragraph, and an underlined caps "READ CASE" link. No images, no cards, no frames, no icons.
- **Ours (home H4 "Pilots we ran"; inner pages see table):** lede (cols 1-12) Inter Tight 2rem/1.3 300 #ECEAF5, margin-bottom 112px. Grid `repeat(3, 1fr)`, `column-gap: 66px`, `max-width: 1310px`. Each column: title Inter Tight 2rem/1.3 300 #ECEAF5 (Hellon ~32px light); proof line Inter Tight 1.1875rem/1.55 **700** #ECEAF5, margin 28px 0 24px; body Inter Tight 1.1875rem/1.55 300 #CFCCDC (~45 words); link "READ THE PILOT" Outfit 1.125rem 400 uppercase, `text-decoration: underline; text-underline-offset: 5px; text-decoration-thickness: 1px` #ECEAF5, margin-top 48px. Columns top-aligned; links not forced to align (Hellon's float with the text).
- **Mobile:** columns stack, 56px apart; lede 1.5rem/1.35.
- **Do not weaken:** text-only (no thumbnails, no boxes), bold proof line between the light title and the light body, underlined caps link.

### Continuation into inner pages (each technique on at least 4 inner pages)
| Page | T1 wayfinding stripe | T2 hairline-framed panel | T3 proof triptych |
|---|---|---|---|
| Pilots | head seam | 4 pilot panels alternating A / B / A / B | "What the four pilots share" |
| Discovery | head seam + route stripe above the five steps (wipe) + band stripe | variant B "What you receive" | "Three things we never skip" |
| Services | head seam | 3 panels (Discovery A, Pilot B, Form rewrite A) | the three smaller services |
| Fees | head seam | variant B "Not sure where to start?" (walk-through) | "What every fee includes" |
| About | head seam | variant A "The studio on Ferrier Lane" | three principles: One window / One form / One hour |
| People | head seam | framed people grid: cells share 1px hairlines (4 + 3), photo flush to each cell top | - |
| Start a discovery | head seam | variant C with the 3 facts | - |
| Contact, Newsletter, Journal, posts | head seam + footer stripe | - | - |

**Inner page head (all inner pages, same anatomy as the hero minus the card row):** overlay header on a full-bleed photo `height: clamp(240px, 40svh, 400px)` with `sp-parallax --sp-par: 6%`, Hellon dark scrim, T1 stripe on the seam, then on #0B0A10: H1 (cols 1-8) Inter Tight 4.25rem/1.05 700 uppercase #ECEAF5 (max 2 lines) and lede (cols 9-12) Inter Tight 1.25rem/1.5 300 #CFCCDC; padding 32px 0 96px.

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** Hellon's first screen is one dimmed, low-key documentary photograph filling the viewport: a person standing by tall windows, looking up and away, lit by the window. White overlay nav top-right, a small white wordmark top-left. Over the photo, a giant two-line uppercase headline "ENABLING NEW / HORIZONS." in bold sans, and a **5px multicolour stripe running between its two lines**, the full container width; under it a long light lede. Story: *one colour line of intent runs through the organisation's work and opens a new horizon* - a human looks up, the line points the way. Motion: the headline lines settle in on load and the blocks below fade up one after another with an index-based delay (~0.1s steps); the hero media is a slow still/video with no parallax.

**(2) Our translation (service design studio for municipal permit offices; same composition idea, same motion idea, same image type = low-key documentary photography).** For a permit office the "line of intent" is literally the **wayfinding stripe on the floor**: the tape that should lead a resident to the one window that can solve their case, instead of making them queue twice. Our scene: **an evening permit counter after the queue has gone** - a long civic counter with three service windows, desk lamps lit, a row of empty chairs, one window still open with a clerk seen from behind, and **one violet stripe of floor tape running from the foreground to window 3**. The person who "looks up" in Hellon becomes the counter waiting for the next resident; the stripe through the headline becomes the stripe on the seam between this photograph and our headline, and it turns down into the row of civic pilot cards - the queues that stopped repeating. Because the row fixes full-bleed / below-photo / card-row, Hellon's text-on-photo becomes text **below** the photo on near-black, the stripe moves from between the headline lines to the photo/headline seam (still dividing the headline zone), and the card row is our hero footer. Hellon's slow hero media becomes a slow `sp-parallax` drift of the photo.

**(3) KV checklist (every item visible in the first screen at 1440x900; #1, #3, #4, #6 also at 390x844)**
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Full-bleed dimmed documentary photograph (1440x900, r0, dark scrim) | Low-key photo of an evening municipal permit counter: three windows, desk lamps lit, empty chairs, one window open with a clerk seen from behind, one violet floor stripe leading to window 3; dark scrim rgba(11,10,16,.28) | top half: x 0-1440, y 0-495 (`clamp(300px, 55svh, 520px)`), full width, r0 | `sp-parallax`, `--sp-par: 8%` (mobile 6%) | img-01 |
| 2 | Overlay nav: white wordmark top-left, white bold links top-right | Transparent overlay header on the photo: window mark + "Madoguchi Studio" left; 6 links + solid violet pill "Start a discovery" right | y 0-120 over the photo, items centred at y 64 (Hellon nav y 64) | none | - |
| 3 | 5px multicolour stripe, container-wide, between the H1 lines | T1 stripe violet #5B21E6 -> ice #BFE6FF, 5px, on the photo/headline seam, turning down at its right end as a 5px lead to the violet card | x 65-1375, y 490-495; lead x 1370-1375, y 495-707 | static (hero: no reveal) | - |
| 4 | Giant uppercase two-line H1, 82px/98.4, weight 700 | H1 "Queue once. / Be done." Inter Tight 700 uppercase 5.125rem (82px)/1.1, #ECEAF5, two lines | below the photo: x 65-~900 (cols 1-8), y 527-707 | none (hero: no reveal) | - |
| 5 | Long light lede (32px/41.6, w300) | Lede Inter Tight 1.375rem/1.45 300 #CFCCDC (~33 words) | cols 9-12 beside the H1 (x 1001-1343, 32px clear of the lead), y 527-~700 | none | - |
| 6 | (row hero_footer: card-row; Hellon has none) | Four civic pilot cards in 1px hairline frames (T2 language): 3 with flush 1:1 photo thumbs, card 4 **solid violet** (Hellon's coral tile) - the queues that stopped repeating | y 739-867, x 65-1375, 4 columns, gap 24px | none in hero | img-02, img-03, img-04 (card 4 no photo) |

The scene is mandatory: img-01 must show the evening counter with windows, lit lamps and the **violet floor stripe** leading to an open window. A generic office, a laptop, a meeting room or a smiling front-desk portrait is a fail.

---

## 3. First-screen composition

**hero_composition: full-bleed · hero_text: below-photo · hero_footer: card-row · hero_fingerprint: full-bleed/below-photo/card-row**

- **full-bleed:** block `md-hero` = Group, full viewport width, background #0B0A10, no padding at the top. Row 1 = Group `md-hero__photo sp-parallax` (`--sp-par: 8%`, `overflow: clip`, `position: relative`, `height: clamp(300px, 55svh, 520px)` = 495px at 900 tall), edge to edge (x 0-1440), r0, flush to the top of the viewport (the overlay header sits on it). Its direct child `figure>img` = img-01, `object-fit: cover; object-position: 50% 58%` (the counter windows and stripe sit in the middle band). Dark scrim and nav gradient are pseudo-elements **of the photo Group** (not of the moving layer): `::after { inset:0; background: linear-gradient(180deg, rgba(11,10,16,.55) 0, rgba(11,10,16,0) 150px), rgba(11,10,16,.28); }` (Hellon's dark scrim, tok(a)/(e)). **No text on the photo** except the overlay header.
- **below-photo:** right under the photo, the T1 stripe (section 1, use 1) and then the text row: container `max-width: 1310px; padding-inline: clamp(20px, 4.5vw, 65px)`, 12-column grid, `column-gap: 32px`, `padding-top: 32px`. H1 cols 1-8: "Queue once. / Be done." (two paragraphs of one H1 via `<br>`), Inter Tight 700, `text-transform: uppercase` (Latin languages only), `font-size: clamp(3.5rem, min(5.4vw, 9.6svh), 5.125rem)`, line-height 1.1, letter-spacing 0, #ECEAF5. Lede cols 9-12 (`padding-right: 32px` to keep clear of the stripe's lead), top-aligned with the H1 cap height (`padding-top: 12px`): "Madoguchi Studio redesigns municipal permit counters with the residents who queue at them and the clerks who work them, so a case is explained once, at one window, and leaves with an answer." Inter Tight 1.375rem/1.45 300 #CFCCDC. No eyebrow, no button in this row (the CTA is the header pill and card 4).
- **card-row:** inside `md-hero`, container width, `margin-top: 32px; padding-bottom: 96px`, grid `repeat(4, 1fr)`, gap 24px. Each card = a link Group, height 128px, `border: 1px solid #33313F`, r0, grid `128px 1fr`:
  - thumb: `figure>img` 128x128 `object-fit: cover`, flush to the card's top-left-bottom (T2 flush rule);
  - text padding 16px 18px: eyebrow Outfit 0.75rem/1.3 500 uppercase .2em #9C98B0 ("Pilot 01 · Brennick"); title Inter Tight 1.0625rem/1.3 500 #ECEAF5, max 2 lines; bottom-right a 20px outline circle arrow (ice #BFE6FF).
  - Cards: 1 "Two windows became one" (img-02, Brennick building permits) · 2 "Appointments by the half hour" (img-03, Lowmarsh parking permits) · 3 "One form in five languages" (img-04, Harrowby residence registration) · 4 **solid violet #5B21E6, no photo, border #5B21E6**, white text: eyebrow "Pilot 04 · Calderport" (rgba(255,255,255,.78)), title "The counter that stays open until 19:30", white circle arrow; the T1 lead lands on its top edge.
  - Links: `/pilots/#brennick`, `#lowmarsh`, `#harrowby`, `#calderport`. Hover: frame #BFE6FF (card 4: background #6E3BF0), 150ms, `transition-delay: 0s`.
- **Overlay header (nav: overlay; exactly one menu):** template part `header`, `position: absolute; top: 0; left: 0; right: 0; z-index: 10`, height 120px, padding-inline as container, items vertically centred at y 64 (Hellon wordmark/nav centre). Left: inline SVG window mark (20x16: 1.5px white outlined rectangle + a 3px violet bar along its bottom edge) + wordmark "Madoguchi Studio" Outfit 1.375rem 600 white, letter-spacing -.01em. Right: one Navigation block - Pilots · Discovery · Services · Fees · About · Journal - Inter Tight 1.1875rem (19px) 600 #ECEAF5, gap 32px (Hellon nav 21px 700, gap ~32px; one step smaller so six links + the pill fit 1280), current item 2px ice underline offset 8px; then pill "Start a discovery" (solid #5B21E6, white, Outfit 0.9375rem 500, height 44px, padding 0 22px, radius 999px; hover #6E3BF0) -> /start/. Not sticky (Hellon's scrolls away). Language switcher: in the footer and the mobile menu (not a second menu). Collapse to a menu toggle below 1100px.
- **Vertical budget:**
  - 1440x900: photo 0-495 · stripe 490-495 · text row 527-707 (H1 2 x 82 x 1.1 = 180) · cards 739-867 · = 867 ≤ 900 ✔ (all six KV items above the fold).
  - 1440x800: photo 440 · H1 76.8px -> 169 · cards 669-797 ✔.
  - 1280x800: photo 440 · H1 69px -> 152 · cards 652-780 ✔.
- **Mobile 390x844:** header 64px over the photo (mark + wordmark 1.125rem + menu toggle; no pill - it is in the menu). Photo full width `height: 300px`, parallax `--sp-par: 6%`. Stripe x 20-370 on the seam, **no lead**. H1 2.75rem/1.05 700 uppercase, 2 lines ("QUEUE ONCE." / "BE DONE."), padding-top 28px. Lede below the H1 (not beside), 1.0625rem/1.55. Card row = one column, cards 96px tall with 96px thumbs, 12px apart; card 4 violet. Everything in normal flow: **no vertical text, no absolutely positioned label over text, nothing overlapping**. First screen shows photo + stripe + H1 + lede + the top of card 1.
- **First-screen saturated share (vivid row, cap 55% by `scripts/check-first-screen.py`):** expected 6-12%: violet card 4 (~3%), header pill (~0.6%), stripe + lead (~0.6%), the violet floor stripe inside img-01 (1-3%), photo otherwise ~1%. Do not dim the violet to lower the number; do not add a violet wash on the photo either.

---

## 4. Home blocks (order fixed - process-timeline)

| # | Block (pattern slug) | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 0 | header | overlay nav, one menu | section 3 | - | - |
| H1 | hero | KV: the counter, the stripe, the pilots | full-bleed / below-photo / card-row (section 3) | img-01, img-02, img-03, img-04 | H1 4 words + lede 33 words + 4 cards |
| H2 | double-queue | the problem: residents queue twice | T2 variant A (photo flush top-left, frame empty below), 160px below the hero. Eyebrow "The double queue" -> title "Most residents explain their case twice." -> three short paragraphs (4.1 p1-p3) -> "HOW WE READ A COUNTER" + circle arrow -> /discovery/ | img-05 | 14 + ~120 words |
| H3 | discovery-route (id `discovery`) | the process: one discovery, five steps, six weeks | 160px. Head row: cols 1-7 eyebrow "Discovery" + H2 "Six weeks, one counter, five steps." (Inter Tight 3.1875rem/1.1 400); cols 9-12 paragraph (~40 words, 1.1875rem/1.55 300). Then the **route**: T1 stripe 5px container-wide (wipe L->R), and directly under it **one horizontal row of five ruled columns** (grid `repeat(5, 1fr)`, each column `border-left: 1px solid #33313F` - the first one too - and the last `border-right` too; columns hang from the stripe; padding 32px 24px 8px). In each: week label Outfit 0.8125rem 500 uppercase .2em #BFE6FF ("Week 1"); number Inter Tight 3.1875rem/1 300 #ECEAF5 ("01"); step name Inter Tight 1.375rem/1.25 500; body 1.0625rem/1.55 300 #CFCCDC (~28 words); deliverable Outfit 0.8125rem/1.4 uppercase .12em #9C98B0 ("You receive: ten case files"). Under the row, right-aligned: "HOW A DISCOVERY RUNS" + circle arrow -> /discovery/. **Horizontal**, not a vertical timeline, not a card grid (no gaps, no radius, no fills). | - | head 50 + 5 x 40 words |
| H4 | pilots-triptych (id `pilots`) | proof: three pilots | 160px. T3: lede (4.1 p4, ~35 words, 2rem/1.3 300) then three text-only columns for pilots 1-3 (section 8): title, **bold proof line**, body (~45 words), underlined "READ THE PILOT" -> /pilots/#slug | - | 35 + 3 x 70 words |
| H5 | counter-band | the moment it works | full-bleed Group `md-band sp-parallax` (`--sp-par: 10%`, mobile 6%), `height: min(78svh, 680px)`, `figure>img` img-06; scrim pseudo of the Group `linear-gradient(180deg, rgba(11,10,16,.15) 40%, rgba(11,10,16,.72) 100%)`. Foreground (siblings of the figure, never inside the moving layer), container, bottom 64px: statement Inter Tight 3.1875rem/1.1 700 uppercase #ECEAF5, max 2 lines: "Window 3 used to send you to window 7."; line Inter Tight 1.3125rem/1.5 300 #CFCCDC: "In Brennick it now answers, and the second queue is gone." then a T1 stripe flush to the band's bottom edge | img-06 | 9 + 13 words |
| H6 | discovery-output | what a discovery produces | 160px. T2 **variant B, solid violet tile** with the cut-off photo card img-07. Text col: eyebrow "What you receive" -> title "One wall, one form, one plan." -> 1 paragraph (~45 words) -> list of five deliverables, each a row with 1px #33313F top rule, Inter Tight 1.125rem/1.5 400, label left + week right (Outfit 0.8125rem caps #9C98B0, nowrap): Ten case files · week 2 / Service blueprint of the counter · week 4 / Rewritten forms, tested · week 5 / One-morning prototype · week 5 / Pilot plan and council talk · week 6 -> "SEE WHAT IT COSTS" + circle arrow -> /fees/ | img-07 | 60 + 30 words |
| H7 | start (id `start`) | the single way to start | 160px. T2 **variant C** (photo img-08 fills the right half full height). Text col: eyebrow "Start" -> title "Start with one counter." -> paragraph (4.1 p5, ~50 words) -> three facts in one row of 3 cells sharing 1px #33313F rules: "€9,800" / "fixed fee, excl. VAT" · "6 weeks" / "from the first counter day" · "3 + 2" / "three of us, two of yours" (figure Inter Tight 2rem 300 #ECEAF5 nowrap; label Outfit 0.8125rem caps .12em #9C98B0) -> **the one CTA**: pill "Start a discovery" (#5B21E6, white, Outfit 1rem 500, height 52px, padding 0 28px, radius 999px) -> /start/ ; beside it caps link "SEE ALL FEES" + circle arrow | img-08 | ~85 words |
| H8 | notes-letter | field notes + newsletter | 160px. Head row: H2 "Field notes" (3.1875rem 400) left, "ALL NOTES" + circle arrow right. Query Loop, 3 latest posts, grid `repeat(3,1fr)` gap 66px (triptych rhythm): featured image 3:2 r0, date Outfit 0.8125rem #9C98B0, title Inter Tight 1.5rem/1.3 400, 1px #33313F rule under. Then 96px below, the **letter strip**: T2 frame (1px #33313F, padding 48px 64px), grid 6/6: left title Inter Tight 2rem/1.3 300 "The Second Window - a monthly letter from the counter" + one line (1.0625rem 300 #CFCCDC) "First Thursday of each month: one counter, what changed, what did not."; right the **newsletter form slot** (section 12), field + button in one row. No reveal on the strip. | posts' featured images (img-13, img-16, img-14) | 35 words |
| F | footer | address, hours, links, languages | T1 stripe as top rule, then #0B0A10, padding 96px 0 48px, 4 columns Inter Tight 1rem/1.6 300 #CFCCDC: wordmark + address; studio hours; links (People, Start a discovery, Newsletter, Contact, Journal); emails + phone + language switcher. Bottom line Outfit 0.8125rem #9C98B0 "© Madoguchi Studio · Calderport". | - | - |

**Photo positions on home: 8 static + 3 post images = 11** (img-01 ... img-08 static; img-13, img-16, img-14 through the Query Loop), all distinct, none repeated on the page (≥8 ✔ even without the posts).
**Home words (en):** H1 ~45 + H2 ~135 + H3 ~250 + H4 ~245 + H5 ~22 + H6 ~90 + H7 ~85 + H8 ~35 ≈ 900 (≥250 ✔; H2 three paragraphs + H4 lede + H7 paragraph = ≥3 narrative paragraphs ✔).

### 4.1 Narrative paragraphs (draft; rewrite freely, keep the facts)
1. (H2) "A resident arrives with a building permit question, takes a ticket and waits. At window 2 they learn that the form belongs to window 5. They take a second ticket and wait again."
2. (H2) "Nobody designed it that way. Counters grew one regulation at a time, and each window learned to answer only its own part of the case."
3. (H2) "We stand at the counter, follow the case from the door to the decision and redesign the window, the form and the hour together with the clerks who work there."
4. (H4 lede) "Since 2017 we have studied 23 counters in 9 municipalities. These are three of the four pilots that ran long enough to measure - small changes at one window, tested with the people in the queue."
5. (H7) "Send us the counter, the permit and one sentence about the queue you want to end. Mireille replies within three working days. A discovery is fixed in scope and price: six weeks, one counter, €9,800, and two of your people working with us from day one."
- H3 step texts and H4 pilot texts: section 8.

### 4.2 Comparison with recent homes (structure must not repeat)
| Theme | Home order |
|---|---|
| Baitai Desk | hero product grid -> problem -> kit rows -> audience disc + figures -> week cards -> rate table -> parallax band -> sample-kit panel -> notes + newsletter |
| Nedan Partners | glow hero -> problem -> six-week outline cell track -> cases -> ghost band -> diagnostic -> notes + newsletter |
| Akinai Cohort | split hero + booking bar -> line-card ticker -> who for -> CTA band -> reading wheel -> five-day columns -> take-home half-and-half -> CTA band -> reserve -> letter -> CTA band |
| Henshu Studio | split hero on solid panel + masthead row, fixed issue rail -> studio note -> case essay L -> cover shelf -> case essay R -> flat-plan strip -> press parallax band -> case essay -> commission -> letter |
| **Madoguchi Studio** | **full-bleed photo top half, headline below the stripe + pilot card row -> framed panel (photo flush, frame empty below) -> horizontal route of five ruled steps hanging from the stripe -> text-only proof triptych -> parallax counter band with stripe -> framed panel with violet tile and cut-off photo card -> full-height framed start panel with 3 facts -> notes + framed letter strip** |

Why not alike: no recent hero puts the headline **under** a full-bleed photo with a colour seam and a hero-footer card row (Baitai is a product grid, Nedan a glow, Akinai and Henshu splits); the process is a single horizontal row of ruled columns hanging from one colour line (Nedan's six-week track is a cell grid, Henshu's a flat-plan of spreads with fold lines, Akinai's five-day columns are a schedule); the cases are **text-only** (Henshu's are photo stages with boards, Nedan's case cards); the sections are hairline-framed panels on near-black (no recent theme frames its panels); no CTA bands, no rate table on home, no ghost word, no rail, no shelf. The only shared element is the closing notes + newsletter, which every business theme carries; here it is a framed strip, not a dark inset band.

---

## 5. Inner pages (11 pages + Journal list + 3 posts; main menu 6, header pill -> Start, footer the rest)

| Page | Slug | Key content | Techniques | Images (no repeat within the page) | Form |
|---|---|---|---|---|---|
| Pilots | pilots | the four pilots (section 8) as long panels with anchors `#brennick` `#lowmarsh` `#harrowby` `#calderport`: municipality, permit, counter, what residents did before, what changed, what the clerks said, duration, bold proof line, lead person; closing triptych "What the four pilots share" (one window / one form / one hour) | head T1; T2 A/B/A/B; T3 | head img-11; img-02, img-03, img-04, img-09 | - |
| Discovery | discovery | the five steps in full (section 8): route stripe (wipe) with the five ruled columns as an index, then one section per step - what happens, who from the studio, who from your office, where, hours, what you receive (a 4-row definition list with 1px rules); a parallax band (img-06, `--sp-par: 10%`) between steps 3 and 4; variant B panel "What you receive"; T3 "Three things we never skip" (the evening counter day, the ten case files, the clerk walk-through) | head T1; route T1; T2 B; T3 | head img-10; img-06 (band), img-07 (step 3), img-12 (step 4) | - |
| Services | services | six services (section 8 price list): three framed panels (Discovery A, Pilot B, Form rewrite A) with who it is for, what you get, length; then T3 for Counter walk-through, Clerk training day, Annual blueprint update; link to Fees | head T1; T2 x3; T3 | head img-12; img-07, img-08, img-13 | - |
| Fees | fees | **price table** (section 8, 6 rows), payment terms (40% on start, 60% on handover; pilots invoiced monthly), travel at cost, what is not included (signage production, printing, translation beyond five languages); T3 "What every fee includes"; variant B panel "Not sure where to start?" -> Counter walk-through | head T1; T3; T2 B | head img-13; img-16 | - |
| About | about | founded 2017 by Ilse Marant after six years as a permit clerk; the name (madoguchi: the service window); why only public counters; how we work (one counter at a time, never more than four discoveries at once, clerks in the team from day one); facts 2017 · 7 people · 23 counters · 9 municipalities; T3 three principles; T2 A "The studio on Ferrier Lane" | head T1; T3; T2 A | head img-15; img-05 | - |
| People | people | 7 named people (section 8) in a framed grid (4 + 3 cells sharing 1px #33313F rules), each: photo flush to the cell top (3:2, hands or back - no posed portraits, faces turned away or out of focus), name Inter Tight 1.375rem 500, role, "at counters since" year | head T1; T2 grid | head img-12; cells img-02, img-03, img-04, img-10, img-13, img-16, img-09 | - |
| Start a discovery | start | the booking/enquiry page: three things to send (the counter, the permit type, one sentence about the queue); what happens in the first two weeks; reply within 3 working days; first call free; T2 C panel with the 3 facts (€9,800 · 6 weeks · 3 + 2); **enquiry form slot** | head T1; T2 C | head img-08; img-01 (panel) | contact slot + mailto fallback (start@) |
| Contact | contact | address, studio hours, phone, two emails, directions (tram 7 to Ferrier Lane, 4 minutes on foot; step-free entrance on the canal side), visits by appointment; **contact form slot** | head T1 | head img-14 | contact slot + mailto fallback (hello@) |
| Newsletter | newsletter | "The Second Window": what each letter holds (one counter, what changed, what did not, one form before/after described in words), cadence (first Thursday of each month, 07:30), a sample outline of the last letter, privacy line (address used only for the letter; unsubscribe in every issue); **newsletter form slot** | head T1 | head img-16 | newsletter slot |
| Journal | journal | posts list (role `posts`, empty content): rows with 3:2 image left (cols 1-4), date + category caps + title Inter Tight 1.75rem 400 right, 1px #33313F rules between rows | head T1 (template) | post images | - |
| Post 1 | why-residents-queue-twice | "Why residents queue twice" - category Field notes; tags double-queue, counters | head T1 | img-13 | - |
| Post 2 | a-floor-stripe-in-lowmarsh | "A floor stripe in Lowmarsh" - category Pilots; tags wayfinding, double-queue | head T1 | img-16 | - |
| Post 3 | the-evening-counter | "The evening counter" - category Field notes; tags opening-hours, counters | head T1 | img-14 | - |

theme-meta `pages`: home, about, news (-> journal), article (-> post 1), category (Field notes), tag (double-queue), newsletter (-> newsletter page, standalone), contact (-> contact page). Reachable pages: 11 pages + 3 posts ≥ 9 ✔. `templates/tag.html` from archive.html.

---

## 6. Colour (Hellon relationships kept: ~100% near-black ground, light grey text, hairline frames, one small saturated accent; accent re-coloured to the row hex)

| Role | Hex | Share (page) | Source token |
|---|---|---|---|
| Ground (everything, header, footer) | #0B0A10 | ~85% | tok(a) #000000, lightness +4% with a violet tint so the violet reads as part of the palette |
| Heading text | #ECEAF5 | text | tok(a) #E5E5E5, +3% lightness, violet tint |
| Body text | #CFCCDC | text | tok(a) #D1D1D1, same lightness, violet tint |
| Muted (eyebrows, dates, labels) | #9C98B0 | text | tok(b) eyebrow "light grey" |
| Hairline (frames, rules) | #33313F | lines | tok(d) ~#333 hairline, violet tint |
| **Main / accent** (stripe start, card 4, the CTA pills, H6 tile, newsletter submit) | **#5B21E6** | ~4% page, 6-12% first screen | row hex (electric violet). Replaces Hellon's multicolour stripe and coral tile #DB7A5A: the industry is fine with Hellon's palette, but the row fixes palette 'violet / ice on near-black, vivid', and a rainbow stripe would read as Hellon's own brand mark |
| Accent hover | #6E3BF0 | states | #5B21E6 +5% lightness |
| Secondary (stripe end, lead, week labels, link arrows, focus ring, current-nav underline) | **#BFE6FF** | <1% | stage-a ice; plays the cold end of Hellon's gradient (blue) |
| Scrim | rgba(11,10,16,.28) + top gradient | photos | tok(a)/(e) "dimmed by a dark scrim" |

Rules: violet is a **fill**, never text on the dark ground (contrast 2.6:1); text on violet is white (7.4:1 ✔). Ice #BFE6FF on #0B0A10 ≈ 15:1 ✔; #ECEAF5 ≈ 16:1 ✔; #CFCCDC ≈ 12:1 ✔; #9C98B0 ≈ 6.9:1 ✔. No beige, no light sections; no second accent colour. Violet never as a full-width band.
**First-screen saturated share:** vivid row -> cap **55%** (`scripts/check-first-screen.py`), expected 6-12% (section 3).

---

## 7. Type (font_direction: sans)

- **Latin display + body:** **Inter Tight** (variable wght 100-900) - Hellon sets everything in one grotesque sans (DM Sans, tok(b)); Inter Tight keeps that tight, neutral voice for the 700 uppercase H1 and the 300 ledes/body. **Latin labels / nav pill / buttons / eyebrows / caps links:** **Outfit** (variable wght 100-900). Both self-hosted woff2 in `assets/fonts/` (reuse `inter-tight-variable-latin.woff2` + `OFL-InterTight.txt` and `outfit-variable-latin.woff2` + OFL from themes/azukari-stays), declared in theme.json `settings.typography.fontFamilies` with `fontFace` so the editor iframe and the front end load the same files; listed in theme-meta `fonts[].files` with license OFL + `licenseFile`; family names in readme.txt.
- **CJK (sans direction - Gothic / Hei style, no Mincho or Ming anywhere):** headings **Noto Sans TC** (zh-TW subset) / **Noto Sans JP** (ja subset), weights 400 + 700 subset woff2 declared in theme.json `fontFace` (Hokuto/Hada subset workaround - the zh subset script is broken; akinai-cohort has 400 subsets to reuse, add 700). CJK body uses system sans only (no bundled CJK family in any body stack, no Japanese font in the zh stack). style.css uses `:lang(` rules -> copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once` it in functions.php.
- **Stacks:**
  - heading en/fr/de: `"Inter Tight", "Helvetica Neue", Arial, sans-serif`
  - body en/fr/de: `"Inter Tight", "Helvetica Neue", Arial, sans-serif`
  - label en/fr/de: `"Outfit", system-ui, -apple-system, "Segoe UI", sans-serif`
  - `:root:lang(zh*)` heading: `"Inter Tight", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`; body: `"Inter Tight", "PingFang TC", "Microsoft JhengHei", "Heiti TC", sans-serif`
  - `:root:lang(ja)` heading: `"Inter Tight", "Noto Sans JP", "Hiragino Sans", "Yu Gothic", "Meiryo", sans-serif`; body: `"Inter Tight", "Hiragino Sans", "Yu Gothic", "Meiryo", sans-serif`
  - labels zh/ja: `"Outfit", "PingFang TC" | "Hiragino Sans", sans-serif`.
- **Scale** (16px root; source token in brackets):
  | Use | Size / weight / line-height |
  |---|---|
  | Hero H1 (theme.json `display`, the largest) | **5.125rem (82px)** / 700 / 1.1, uppercase [tok(b) H1 82/98.4 w700 caps; line-height tightened from 1.2 so the card row clears the fold]; `clamp(3.5rem, min(5.4vw, 9.6svh), 5.125rem)`; 390: 2.75rem/1.05 (largest ≥4.25rem ✔) |
  | Inner H1 | 4.25rem / 700 / 1.05 uppercase; 390: 2.375rem |
  | Section title / panel title / band statement | 3.1875rem (51px) / 400 / 1.1 (statement 700 uppercase) [tok(b) section 51/56 w400]; 390: 2.125rem |
  | Lede (H4, triptych titles, letter title) | 2rem (32px) / 300 / 1.3 [tok(b) lede 32/41.6 w300]; 390: 1.5rem |
  | Hero lede | 1.375rem (22px) / 300 / 1.45 [tok(b) lede, scaled to sit in 4 columns] |
  | Panel body | 1.3125rem (21px) / 300 / 1.55 [tok(b) body 21/28.9 w300; leading opened for long reading] |
  | Triptych proof / body | 1.1875rem / 700 / 1.55 · 1.1875rem / 300 / 1.55 [measured ~19px in `scroll-hellon-900.png`] |
  | Default body (inner pages, posts) | 1.125rem / 300 / 1.65, #CFCCDC |
  | Nav | Inter Tight 1.1875rem / 600 [tok(b) nav 21px w700] |
  | Caps link ("LEARN MORE", "READ THE PILOT") | Outfit 1.125rem / 400 uppercase .04em [tok(b) buttons 21px caps w400] |
  | Eyebrow | Outfit 0.8125rem / 500 uppercase .25em [tok(b) ~13px caps .25em] |
  | Card title / step name | 1.0625rem / 500 / 1.3 · 1.375rem / 500 / 1.25 |
- zh-TW / ja: heading sizes x0.75 (hero H1 3.85rem, 700), body line-height 1.85, **no text-transform, letter-spacing .04em** on headings and .08em on eyebrows; fr/de `hyphens: auto` (the uppercase H1 in de must hyphenate or wrap within 2-3 lines; allow 3 lines in fr/de, the photo height absorbs it via `svh`).

---

## 8. Fixed facts (brand.md must match; identical in every language)

- **Name / place:** Madoguchi Studio - service design studio for municipal permit offices. Studio 3, Wharf Office Building, 9 Ferrier Lane, Calderport (fictional, international). Founded **2017** by Ilse Marant, a former permit clerk (six years at a building-permit counter). **7** people. **23** counters studied in **9** municipalities since 2017; **4** pilots published; never more than **4** discoveries at once. The word "madoguchi" means the service window at a public counter.
- **Hours:** studio Mon-Thu 09:00-17:30, Fri 09:00-15:00; closed weekends and public holidays; visits by appointment. During a discovery we keep the counter's own hours, including one evening counter day. Enquiries answered within **3 working days**; the first call is free.
- **Daily routine (brand.md "day"):** on a counter day we arrive at 08:30 before the doors open and walk the floor with the clerks; 09:00-12:00 we stand beside the windows and log every case that is sent to another window; 13:00 we follow residents' cases to the back office; 16:00 the day's case cards go on the studio wall in Ferrier Lane; on an evening counter day we stay until closing at 19:30.
- **Discovery (5 steps, 6 weeks; H3, Discovery page, Post 1):**
  1. **Stand at the counter** - week 1 - two counter days (one morning, one evening), every redirection logged. You receive: the counter log.
  2. **Follow ten cases** - week 2 - ten residents followed from the door to the decision, with their consent. You receive: ten case files.
  3. **Map the double queue** - weeks 3-4 - a service blueprint on one wall, built with your clerks in two workshops. You receive: the counter blueprint.
  4. **Prototype the window** - week 5 - paper forms, a floor stripe and new window roles, tested for one morning. You receive: rewritten forms and the prototype notes.
  5. **Hand over** - week 6 - pilot plan, cost of the change and a 40-minute talk to the council or board. You receive: the pilot plan.
- **Price list (6 rows; excl. VAT; travel at cost):**
  | Service | Unit | Price |
  |---|---|---|
  | Counter walk-through - one day on site + a 10-page note | per counter | €1,400 |
  | Discovery - six weeks, one counter, one permit type | fixed | €9,800 |
  | Form rewrite - one form, tested with residents in five languages | per form | €2,600 |
  | Pilot - eight weeks at one counter, weekly measures | per pilot | from €18,500 |
  | Clerk training day - up to 12 clerks | per day | €1,150 |
  | Annual blueprint update | per year | €3,200 |
  Payment: 40% on start, 60% on handover; pilots invoiced monthly. Home H7 shows Discovery €9,800 · 6 weeks · 3 + 2 people.
- **People (7):** Ilse Marant - founder, service design lead; Tomás Okafor - research lead (case following); Hana Whitfield - form and content designer; Devraj Mehta - queue data and measures; Clara Ostrowski - workshop facilitator and clerk training; Jun Park - wayfinding and signage designer; Mireille Fontaine - studio manager, enquiries (replies to every enquiry).
- **Pilots (4; hero cards 1-4, home triptych 1-3, Pilots page all):**
  1. **Brennick - building permits** (2023, 8 weeks; lead Tomás Okafor). Title "Two windows became one". Proof: "One window for the whole case. Second visits fell from about one in three to one in nine during the pilot." Body: windows 2 and 5 merged into one desk with a shared case card; clerks trained together for two days.
  2. **Lowmarsh - parking and street permits** (2024, 8 weeks; lead Jun Park). Title "Appointments by the half hour". Proof: "A paper slip and a floor stripe. The morning queue outside the door was gone by week three." Body: half-hour appointment slips handed out at the door, a violet floor stripe to the one appointment window.
  3. **Harrowby - residence registration** (2025, 8 weeks; lead Hana Whitfield). Title "One form in five languages". Proof: "Four forms became one. Tested with 41 residents before it went to print." Body: one plain-language form in five languages with pictograms, read aloud with residents at the counter.
  4. **Calderport - market and street-trading licences** (2026, 8 weeks; lead Clara Ostrowski). Title "The counter that stays open until 19:30". Proof: "One evening a week. Traders no longer close their stall to queue." (Pilots page only; hero card 4.)
- **Contact:** hello@madoguchi-studio.example (Contact page fallback, newsletter fallback recipient); start@madoguchi-studio.example (Start page fallback); +00 20 7946 0388. Tram 7 to Ferrier Lane, 4 minutes on foot.
- **Newsletter:** "The Second Window", monthly, first Thursday of each month at 07:30.
- **Posts:** 2026-11-26 "Why residents queue twice" (Field notes) · 2026-11-12 "A floor stripe in Lowmarsh" (Pilots) · 2026-10-29 "The evening counter" (Field notes).

---

## 9. Scroll effects & parallax

Three effect families (the limit): **parallax**, **reveal-up with index stagger**, **stripe wipe**. No `sp-count` (would be a fourth). sp-scroll.css / sp-scroll.js copied unchanged; in style.css set only variables and the two theme overrides below:
```
:root { --sp-dur: .7s; --sp-ease: cubic-bezier(.22,.61,.36,1); --sp-dist: 24px; }   /* tok(g) Hellon fade-up ~0.6-0.8s ease-out */
.sp-stagger > .sp-reveal:nth-child(2){--sp-delay:.1s} :nth-child(3){.2s} :nth-child(4){.3s} :nth-child(5){.4s} :nth-child(n+6){.5s}   /* Hellon base + index x 0.1s */
@media (prefers-reduced-motion: no-preference) {
  html.sp-js:not(.sp-no-motion) .md-wipe-x.sp-reveal--wipe:not(.sp-in) > * { clip-path: inset(0 100% 0 0); }   /* stripe draws left -> right */
}
```

| Effect | sp-* class | Block | Source (reference) | Trigger / time / easing |
|---|---|---|---|---|
| **Parallax - hero (required)** | `sp-parallax` on `md-hero__photo` (moving layer = its `figure>img` img-01); header, scrim pseudo, stripe, H1, lede, cards are outside the layer | H1 | Hellon's slow hero still/video (tok(g)) -> slow drift | CSS scroll-driven `animation-timeline: view()`, sp-scroll.js IO fallback; `--sp-par: 8%` desktop, **6% <782px** (kept on mobile); linear |
| **Parallax - counter band** | `sp-parallax` on `md-band` (`figure>img` img-06); statement + stripe are siblings | H5; Discovery page band; every inner head (6%) | same | `--sp-par: 10%` desktop, 6% mobile; linear |
| **Reveal up + index stagger** | `sp-stagger` on the row, `sp-reveal sp-reveal--up` on each child | H3 five step columns; H4 three triptych columns (lede alone gets `sp-reveal--up`); H8 three notes; T2 panel text columns (H2, H6, H7 - the text Group only, never the frame) | Hellon blocks fade up with base + index x ~0.1s transition-delay, set by a small script on entering view (tok(g)) | IntersectionObserver, 0.7s, cubic-bezier(.22,.61,.36,1), 24px, 0.1s steps |
| **Stripe wipe** | `sp-reveal sp-reveal--wipe md-wipe-x` on a wrapper Group whose **child** is the stripe (clip on the child, never on the observed wrapper) | H3 route stripe; Discovery page route stripe | Hellon gradient line (tok(f)) - static there; we draw it once as the route's line | IO, 1.1s cubic-bezier(.77,0,.175,1), left to right, once |

- No reveal in the hero (H1 incl. stripe, H1 text, lede, card row), on H5 statement, on any form or the letter strip, on the price table or legal text. No horizontal scrollers (cards stack on mobile).
- Home `.sp-reveal` elements ≈ 5 + 4 + 3 + 3 + 1 = 16 in 6 blocks (H2, H3, H4, H6, H7, H8) ≤ 60% of 10 blocks ✔; 0 inside the hero.
- Verify with `check-parallax.mjs` (hero and band ≥6px desktop + mobile, ≤1px reduced motion; ≥3 reveals hidden before entering, back in place after, none transparent at the bottom).

---

## 10. Images (16; one STYLE for all)

**Imagery: photo** (stage-a IMAGERY = photo; Hellon is photographic - documentary photography STYLE). Row photo_direction **low-key** overrides the pipeline's high-key default.

STYLE: `Low-key documentary photograph, evening or dim interior of a modern international municipal service office, practical light only from counter desk lamps, ceiling downlights and the glow of screens, deep near-black shadows with cool blue-grey midtones, a single cool violet floor or wall wayfinding stripe as the only saturated colour wherever a floor marking appears, everything else muted and neutral, fine film grain, 35mm lens, honest unposed moment, diverse adult residents and clerks, faces turned away, in soft focus or out of frame, hands on paper forms, queue tickets, folders and counters, calm quiet mood, clean composition with generous dark space, no text, no letters, no numbers, no readable signage, screens or documents, no logos, no brand marks, no flags or national emblems, no Japanese elements.`

| id | Subject / composition | Ratio / px | Used on (★ = home) |
|---|---|---|---|
| img-01 | **KV:** evening permit counter after the queue has gone - a long modern counter with three service windows across the middle band, desk lamps lit, a row of empty chairs in the right foreground, one window open with a clerk seen from behind, a **violet floor stripe** running from the bottom-left foreground across the floor to that window; key content in the middle 45% vertically (hero crop ~2.9:1) | 16:9, 2000x1125 | ★ H1 hero; Start panel |
| img-02 | One merged window: a clerk's hands passing a folder across a single counter window to a resident's hands, lamp light | 4:3, 1200x900 | ★ H1 card 1; Pilots (Brennick); People |
| img-03 | A resident's hand holding a small blank paper appointment slip under a counter lamp, evening, door glass behind out of focus | 4:3, 1200x900 | ★ H1 card 2; Pilots (Lowmarsh); People |
| img-04 | A resident and a clerk's hands over a pictogram-only paper form on the counter (no words), a pen, lamp light | 4:3, 1200x900 | ★ H1 card 3; Pilots (Harrowby); People |
| img-05 | The double queue: a dim waiting hall seen from behind, two separate lines of people at two windows, a ticket dispenser out of focus | 654:310 (≈2.1:1), 1400x664 | ★ H2; About panel |
| img-06 | Wide hall: a clerk at window 3 under a lamp, a resident walking along the violet floor stripe toward it, long empty hall | 21:9, 2000x857 | ★ H5 band; Discovery band |
| img-07 | Service blueprint wall at dusk: rows of blank cards and string on a dark wall lit by one lamp, a hand placing a card | 3:4, 900x1200 | ★ H6 violet-tile card; Discovery step 3; Services |
| img-08 | A researcher with a clipboard standing beside a counter in early evening, seen from behind, watching the windows | 4:5, 1200x1500 | ★ H7 start panel; Start head; Services |
| img-09 | Evening opening hours: a counter at night, deep blue window behind, a market trader's hands with a cash pouch and a licence folder (no text) | 4:3, 1200x900 | Pilots (Calderport); People |
| img-10 | Workshop at dusk: clerks and two designers around a table with paper form prototypes and cards, backs and hands | 16:9, 2000x1125 | Discovery head; People |
| img-11 | Floor markings and a ticket dispenser close-up, violet stripe on grey floor, low angle | 3:2, 1600x1067 | Pilots head |
| img-12 | Clerk training: a facilitator and clerks standing at a mock counter made of tables, one practising at the "window" | 3:2, 1600x1067 | Services head; People head; Discovery step 4 |
| img-13 | Old and new paper forms laid side by side on a dark table, pen, lamp pool of light (no legible words) | 3:2, 1600x1067 | Fees head; People; Post 1 (★ via Query Loop) |
| img-14 | Empty waiting chairs at closing time, one lamp left on at a window, dark hall | 16:9, 2000x1125 | Contact head; Post 3 (★ via Query Loop) |
| img-15 | The studio in Ferrier Lane at evening: dark-walled room, long table, blueprints pinned on the wall, two people working with backs turned | 16:9, 2000x1125 | About head |
| img-16 | Hands sorting blank appointment slips and queue tickets into trays at a counter | 3:2, 1600x1067 | Newsletter head; Fees panel; People; Post 2 (★ via Query Loop) |

16 images (within 12-18). Home static 8 (★) + 3 post images. Each webp ≤300 KB, ≤2000px; 0 cut-outs. Generate one at a time with `IMAGE_STYLE="<STYLE>" scripts/grok-image.sh`; inspect each with Read; regenerate any frame with legible text/numbers on tickets or signage, logos, broken hands/faces, warm or bright high-key drift, or a stripe in a colour other than violet. img-01 and img-06 must contain the violet floor stripe; other images may omit it.

---

## 11. Responsive rules

- **390px:** hero in flow: photo 300px -> stripe -> H1 2.75rem -> lede -> cards (1 column, 96px). **No vertical text, no absolutely positioned labels over text in the first screen**, no stripe lead. T2 panels single column (picture first). H3 route: the stripe stays a horizontal 5px line at the top; the five columns stack, each with a 1px top rule and its week label (responsive stack, not a designed vertical timeline - no vertical connecting line). T3 stacks. H5 band `height: 520px`, statement 1.75rem. H7 facts stack in 3 rows (figure left, label right). Letter strip: field and button stacked full width. No horizontal overflow at 390, 800, 1280.
- **782-1099px:** nav collapses to the menu toggle below 1100px; T2 keeps two columns from 960px, single column below; hero cards 2 x 2 below 1100px (card 4 violet still on the right of row 2, the lead hidden below 1100px).
- **Price table** (Fees) at ≥782px: **full container width** (1310px max), 3 columns (Service | Unit | Price), price column `white-space: nowrap; text-align: right; width: 1%`, never clipped at 800 or 1280; 1px #33313F row rules, service Inter Tight 1.125rem 400 #ECEAF5 (description 300 #CFCCDC after the dash), unit Outfit 0.875rem #9C98B0, price Inter Tight 1.375rem 500 #ECEAF5. **Every table at <782px stacks**: each row a block - service on its own line, then "Unit · Price" on one line with the price right-aligned and nowrap.
- H6 deliverable rows and H7 facts: labels nowrap at every width.

---

## 12. Forms (contract v1 - `steps/form-contract-v1` exists)

- Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, its CSS and editor JS unchanged to `assets/`; `require` in functions.php; read `pipeline/assets/forms/README.md`. Each form is its own dynamic block via `shippress_form_slot`; **never in the first screen** of any page (always after the head and at least one content block); **no sp-reveal** on any form or its wrapper.
- **Start a discovery page** (booking/enquiry) and **Contact page:** `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`, `$fallback` = `ob_start()`-buffered literal button markup kept with its class and href: Start -> pill "Write to start@" label key `contact_email_start` -> `mailto:start@madoguchi-studio.example?subject=<forms_contact_subject>`; Contact -> "Write to the studio" key `contact_email` -> `mailto:hello@madoguchi-studio.example?subject=<forms_contact_subject>`. Never a link to /contact/. With CF7/WPForms the plugin form renders. Fields recommended to site owners (documented in readme/brand): name, organisation / municipality, role, email, phone (optional), counter and permit type, what you need (walk-through / discovery / form rewrite / pilot / training), preferred start month, message.
- **Newsletter page** (standalone, not an alias of the posts list) and **home H8 letter strip:** `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@madoguchi-studio.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )`. Without plugins: required `type=email` field + submit; native mailto POST carrying the entered address; visible notice "This opens your email app to send the request. You are not subscribed until we reply." MailPoet (explicit id) / Mailchimp for WP first; CF7/WPForms only via an explicit newsletter form id (never the contact form). The footer links to the Newsletter page (no second slot).
- **Tokens** (style.css maps theme.json tokens to `--sp-form-*`):
  - **Dark ground (default - the whole site is #0B0A10):** `--sp-form-surface #14121C`, `--sp-form-text #ECEAF5`, `--sp-form-border #33313F` (1px, Hellon hairline), `--sp-form-accent #5B21E6`, `--sp-form-on-accent #FFFFFF`, `--sp-form-focus #BFE6FF` (2px outline, 2px offset), `--sp-form-radius 0` for inputs (Hellon frames r0), submit radius 999px (our pill); placeholder #9C98B0; labels Outfit 0.8125rem 500 uppercase .2em #9C98B0 above the field (on H8 visually hidden, placeholder "Your email address", label kept in the DOM).
  - **Light ground (any section a site owner sets to a light background, `.has-background` light / editor):** surface #FFFFFF, text #0B0A10, border #B9B6C8, accent #5B21E6, on-accent #FFFFFF, focus #5B21E6 2px outline 2px offset.
  - Error: text + border #FF8A9A on dark / #B3261E on light, message 0.875rem under the field; success: text #BFE6FF on dark (`background: rgba(191,230,255,.08)`, 1px #BFE6FF left rule) / #1E5A3C on #E6F2EC on light.
  - Inputs 56px tall, Inter Tight 1.0625rem 400; textarea min-height 160px; select with a 1.5px ice chevron; checkbox/radio 20px, `accent-color: #5B21E6`; submit Outfit 1rem 500 height 56px padding 0 28px; hover #6E3BF0. H8 field 360px + submit in one row (gap 12px) at ≥782px. Scope CSS to plugin classes and `.sp-newsletter-fallback`; no global input/form selectors.
- **i18n (five languages, semantic keys in inc/i18n/en.php, extract with `L10N_SEMANTIC=1`; translate in zh-TW, ja, fr, de, including the dynamic block attributes):** `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email`, `contact_email_start`, `forms_contact_subject`, `forms_name`, `forms_organisation`, `forms_role`, `forms_phone`, `forms_counter`, `forms_need`, `forms_start_month`, `forms_message`, `forms_error_required`, `forms_error_email`, `forms_success`. Pass `form-runtime-check.php` in all five languages and `repo-gates.sh forms`.

---

## 13. Home acceptance checklist

1. Overlay header on the photo: window mark + "Madoguchi Studio" left; one Navigation block (6 links, 19px 600) + solid violet pill right; items centred at y 64; not sticky; exactly one menu.
2. Hero is **full-bleed / below-photo / card-row**: img-01 (evening counter, lamps, empty chairs, violet floor stripe to an open window) edge to edge in the top ~55%, dark scrim, **no headline on the photo**; parallax 8% (6% mobile).
3. T1 stripe 5px violet -> ice, container-wide, on the photo/headline seam, turning down at its right end into the violet card (≥1100px); static.
4. H1 "QUEUE ONCE. / BE DONE." Inter Tight 700 uppercase 82px under the stripe, lede beside it; four pilot cards with 1px frames, three 1:1 flush thumbs, card 4 solid violet - all visible at 1440x900 and 1280x800.
5. H2 framed panel: photo flush to the frame's top-left, empty frame below it, text column at x 784, eyebrow .25em, 51px light title, circle-arrow link.
6. H3: stripe draws left to right, five ruled columns hang from it (week, number, name, text, deliverable) - horizontal.
7. H4: big light lede + three text-only columns with bold proof lines and underlined caps links, index-staggered fade-up.
8. H5: full-bleed band moving in parallax (10%), uppercase statement bottom-left not in the moving layer, stripe on its bottom edge.
9. H6: mirrored framed panel with a **solid violet tile** at x 824-1278 holding a photo card cut by the tile's bottom edge; five deliverable rows.
10. H7: full-height framed start panel, facts €9,800 · 6 weeks · 3 + 2 (nowrap), the page's only large CTA pill.
11. H8: three notes from the Query Loop + framed letter strip with a working newsletter slot (email + submit + notice) without plugins; no reveal on it.
12. 8 static distinct photos + 3 post images, no repeats; 0 cut-outs; first-screen saturated share ≤55% (expected 6-12%); no beige, no light sections.
13. auto-gates pass at 390 / 800 / 1280 (no overflow, no overlapping text in the mobile first screen); check-parallax passes desktop + mobile; reduced motion and no-JS show everything; no reveal in the hero.
14. Every number equals section 8 (2017, 7 people, 23 counters, 9 municipalities, 4 pilots, €9,800, 6 weeks, 5 steps, 3 working days).

---

## 14. Similarity table (target ≈80%; values from `reference-tokens.md`)

| Dimension | Reference (token) | This theme |
|---|---|---|
| Ground | #000000 ~100% of bands (a) | #0B0A10 ~85% (+4% lightness, violet tint) |
| Text | #E5E5E5 headings, #D1D1D1 body (a) | #ECEAF5, #CFCCDC |
| Hairline / frames | 1px ~#333, r0 (a)(d) | 1px #33313F, r0 |
| Accent | 5px multicolour gradient stripe <1% (a)(f) | 5px violet -> ice stripe <1% + violet card/tile/pills (~4% page) |
| Pop block | one coral tile #DB7A5A in a framed panel, ~5% of that band (a) | one solid violet #5B21E6 tile in the H6 framed panel |
| First-screen saturation | ~1% (photo) + stripe (a) | expected 6-12%, cap 55% (vivid row) |
| Hero photo | full-bleed 1440x900 low-key documentary, dark scrim, r0, no mask (e) | full-bleed 1440x495 low-key documentary, scrim rgba(11,10,16,.28), r0, no mask |
| Headline position | on the photo, x 65 (b) | under the photo on near-black, x 65 (row: below-photo) |
| H1 | 82/98.4, 700, uppercase, sans (b) | Inter Tight 5.125rem (82px)/1.1, 700, uppercase |
| Stripe position | 5px, x 65-1375, between H1 lines (f) | 5px, x 65-1375, on the photo/H1 seam + right-end lead to card 4 |
| Lede | 32/41.6, 300 (b) | hero 22/32 300 (side column); section ledes 32/41.6 300 |
| Section title | 51/56, 400 (b) | 3.1875rem (51px)/1.1, 400 |
| Body | 21/28.9, 300, #D1D1D1 (b) | panel body 21px/1.55, 300, #CFCCDC |
| Nav | 21px 700 white, top-right, centre y 64 (b) | 19px 600 #ECEAF5, top-right, centre y 64, + violet pill |
| Eyebrow | ~13px caps .25em light grey (b) | Outfit 13px caps .25em #9C98B0 |
| Links | caps 21px w400 + 24px outline circle arrow; underlined "READ CASE" (b)(d)(f) | Outfit 18px caps w400 + 24px circle arrow; underlined "READ THE PILOT" |
| Container | x 65-1375, 1310px, side 65px (c) | max 1310px, padding clamp(20px, 4.5vw, 65px) |
| Section gap | ~160px (c) | 160px |
| Framed panel | 654px image flush top-left, 654x310, text at x 784, padding 64 (c)(e) | 654fr image flush, 654:310, text from frame-x 719 (page x 784), padding 64 |
| Mirrored panel | image inset x 824-1278, top ~60 (scroll-hellon-2700) | tile 454px inset 60px top / 96px right |
| Triptych | 3 x 393px, gap 66px, text-only (c) | repeat(3,1fr) in 1310px, gap 66px, text-only |
| Radius / shadow | 0 / none (d) | 0 / none (only the H6 photo card: r6 top + soft shadow, as Hellon's tile card) |
| Logo wall | 21 grey client marks (e) | not used (no real clients; the hero card row carries the proof) |
| Motion - blocks | fade-up, base + index x ~0.1s, ~0.6-0.8s ease-out (g) | `sp-reveal--up` 24px, 0.7s cubic-bezier(.22,.61,.36,1), stagger 0.1s |
| Motion - hero | headline settle-in, slow media, no parallax (g) | no reveal (rule); slow `sp-parallax` 8% on the photo |
| Motion - stripe | static (f) | static in hero; wipe left -> right 1.1s on the H3 route |
| Pinning | none (g) | none |
| Imagery | low-key documentary photo, dimmed (e) | low-key documentary photo, dimmed, violet floor stripe as the only colour |
| Type family | one grotesque sans (DM Sans) (b) | Inter Tight (+ Outfit labels), CJK Noto Sans TC / JP |
