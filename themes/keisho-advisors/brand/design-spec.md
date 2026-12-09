# Keisho Advisors — Design spec (stage 1)

Row b53-6 · type **business** · archetype horizontal-strip · page_structure **timeline-milestone** (horizontal, never vertical) · nav **top-bar** · font_direction **sans** · palette_energy **quiet** · **IMAGERY: photo** (low-key documentary photography, row photo_direction low-key).
Reference: https://www.egonzehnder.com/ (leadership advisory home: a wide feathered film still under a fixed white header, a centred serif statement below the picture, a pale mist-wash consultants band with portrait cards, crimson arrow links and pill buttons). Secondary: https://www.pwc.com/gx/en/services/family-business.html (family-business page: serif title + one-line subline above a 3.8:1 letterbox group photo, sticky "related services" strip, docked "Get in touch" bar, one-large + two-small card row). Screens in `brand/ref/` (`scroll-egon-0/900/1800.png`, `scroll-pwc-0/900/1800.png`); measurements in `brand/reference-tokens.md`, cited below as `tok(a)…tok(g)`.
Industry: succession planning for family-owned companies whose handover still lives in one person's head. The site sells **one first step — a 90-minute briefing at the family's own table** — and the 30-month handover programme behind it. **One repeated CTA everywhere: "Request a briefing".**
All facts in §8 are binding for home, every inner page and all five languages (en, zh-TW, ja, fr, de). Photographs, copy, names and wordmarks are our own; no reference photograph, text, logo or page layout is copied.

---

## 1. Borrowed signature techniques (all three obvious at a glance; do not "soften" any of them)

### T1. Feathered film still (Egon Zehnder hero slide)
- **Source:** egonzehnder.com first screen (`ref/scroll-egon-0.png`; tok(c)(e)(g)): a 1440 × 570 (2.53:1) photograph spanning the full width under a white 86px header; **left and right edges melt into the white page** (gradient fade elements `__fade--start/--end`), the picture is low-key, warm, desaturated and blurred as if a film frame; **4 dash pager marks** (30 × 3, grey, active white) centred near its foot; slides **cross-fade slowly**. No frame, no radius, no border, no shadow.
- **Ours (home H1):** full-bleed still **1440 × 480 (3:1)**, y 86→566, three stills of the same archive table cross-fading (img-01 → img-02 → img-03); left and right **feather bands 72px wide (5 %)** — `linear-gradient(90deg, #FFFFFF 0%, rgba(255,255,255,.85) 30%, rgba(255,255,255,0) 100%)` (mirrored on the right); a 56px bottom feather `linear-gradient(0deg, rgba(255,255,255,.35), transparent)` only on the lowest strip so the photo "sets" into the white below. Three dash marks 30 × 3 (gap 6) centred at y 542 (24px above the photo foot): inactive `rgba(255,255,255,.55)`, active `#FFFFFF`. **No text on the photo.**
- **Inner pages ("letterbox still"):** every inner page head = PwC title block (§1 T3) above a **full-bleed feathered letterbox still 1440 × 380 (3.8:1, tok(c) PwC 3.83:1)** with the same 72px side feathers and the same 3-dash mark row (static, the first dash active, decorative `aria-hidden`), one photo per page (§10). Post: 1440 × 320.
- **Do not weaken:** truly edge to edge (0 side inset); the feather is visible (72px, not 16px); photo low-key, never bright; zero radius, no frame or border; nothing written on the picture; cross-fade on home only.

### T2. Mist-wash split band with peeking portrait cards (Egon "Meet our consultants")
- **Source:** `ref/scroll-egon-900.png` (tok(c)(d)(e)(f)): a full-width band with a pale gradient wash (white at top-left → cool mist #DCE8F0 bottom-right, fine grain); left column a serif heading 40/50 + solid pill button; right column (x 740) a **bold 18/24 lede** + 16/24 body; below, an outline pill with a pin glyph, then **3 portrait cards 384 × 216 (16:9)**, gap 24, flush to the 1200 container, caption below: name serif 21px, role/bio sans 16/24 grey, **"Read more →" crimson link with a 20px thin arrow**; a thin chevron at the far right suggests more cards.
- **Ours (home H4 "Advisers"):** band `kd-wash` full width, `background: linear-gradient(160deg, #FFFFFF 0%, #EEF2EF 45%, #DCE5E0 100%)` + grain (inline SVG feTurbulence noise at 4 % opacity as a `::before` overlay, `pointer-events:none`), padding 96px 0 80px. Grid 1200: left (x 120, 6/12) h2 "The people at your table" (2.5rem/1.25 400) + outline pill "All seven advisers" (2px #3A4742, 16px/600 #3A4742, r 999px, padding 14px 30px) → /advisers/; right (x 740, 5/12) lede bold 1.125rem/1.35 700 #242B28 (2 lines) + body 1rem/1.6 (3 lines). 56px below: **3 portrait cards** 384 × 216 (16:9, r4, img-05/06/07), gap 24, caption: name (Red Hat Display 1.3125rem/1.3 500 #242B28), role (Red Hat Text 0.9375rem/1.5 #5E6662), 2-line bio, **"Read more →"** (#B61A37, 1rem/600, 20px thin arrow SVG, gap 8, hover arrow translateX 4px .2s ease). A thin 32px chevron (#B61A37, 1.5px stroke) at x 1380 vertically centred on the photos, linking to /advisers/ (it is a link, not a fake carousel control).
- **Inner pages:** About (founders band: 2 portrait cards + the split head), Advisers (all 7 people as 3-column 16:9 cards on the wash), Approach (programme intro split + "what each milestone leaves behind" text cards on the wash), Cases (case-lead split on the wash above the case list), Fees (split "What is included" on the wash above the table), Briefing (split "What happens in 90 minutes" on the wash).
- **Do not weaken:** the wash is a visible gradient ending at #DCE5E0 (not flat white); the split is **heading-left / bold-lede-right** at the 120 / 740 columns; portraits 16:9 landscape (not square, not 4:5), three across, flush to the container; crimson "Read more →" with the arrow. Never four people in a grid on home.

### T3. Title-above-letterbox + sticky related strip + docked briefing bar (PwC)
- **Source:** `ref/scroll-pwc-0.png`, `ref/scroll-pwc-900.png` (tok(c)(f)): page title serif 55/65 left-aligned at x 50 with a one-line 18px subline, then the letterbox photo; after the header scrolls away a **50px pale strip #F5F7F8 "Explore our related services" + 4 bold links sticks to the top**; a **70px docked bar at the bottom of the viewport** (#DCE0E3) with a serif "Get in touch" title and a round up-chevron disc half over its top edge.
- **Ours:**
  - *Inner page head*: breadcrumb (0.8125rem/600 #242B28, "›" separators, y +16 under the header), h1 (Red Hat Display 3.5rem/1.18 400, −0.01em, left at the 120 container edge), subline (Red Hat Text 1.125rem/1.5 400 #2E3431, max 760px), 40px gap, then the T1 letterbox still.
  - *Sticky related strip* `kd-related` on About, Approach, Advisers, Cases, Fees: full width 50px, #F4F5F3, `position: sticky; top: 86px` (under the fixed header), label "Related" (0.8125rem/400 #5E6662) + 4 links (0.875rem/700 #242B28, gap 40, current page omitted): Approach · Advisers · Cases · Fees · About. `<782px`: horizontally scrollable row (`overflow-x:auto`, no reveal), top 64px.
  - *Docked briefing bar* `kd-dock` (home + About, Approach, Advisers, Cases, Fees, posts): 72px, #DFE4E1, full width, **pure CSS `position: sticky; bottom: 0`** as the **last child of the wrapper `kd-flow`** that starts after the hero and ends before the close band — therefore invisible in the first screen, docked at the viewport bottom while reading, and resting at its natural place before the close band at the end. Content (container 1200): round 44px white disc with an up-chevron, half above the bar's top edge (top −22px, x 120) linking to `#top`; title "Request a briefing" (Red Hat Display 1.75rem/1.2 400 #242B28) at x 120 + 1 line "90 minutes at your table · no fee · reply within 3 working days" (0.9375rem #2E3431, hidden <960px); right: iron pill "Request a briefing →" (§1 button) → /briefing/. No JS, no hide button.
- **Do not weaken:** title above the picture (never on it); the strip really sticks; the bar really docks (sticky bottom, not a static footer band); wording "Request a briefing" identical everywhere.

### T4 (support, not counted). Crimson arrow links + iron pills, sentence-case headings
- "Read more →" in #B61A37 with a 20px thin arrow (tok(f)); solid pills r 999px (tok(d) ~27px on 54px height). Headings sentence case, regular weight (tok(b) display 400).

### Continuation into inner pages (each technique on ≥4 inner pages)
| Page | T1 feathered still | T2 mist-wash split band | T3 title-above + strip + dock |
|---|---|---|---|
| About | ✔ letterbox img-13 | ✔ founders band | ✔ title, strip, dock |
| Approach (programme) | ✔ img-16 | ✔ milestone cards on wash | ✔ title, strip, dock |
| Advisers | ✔ img-11 | ✔ all 7 cards on wash | ✔ title, strip, dock |
| Cases | ✔ img-08 | ✔ case-lead split | ✔ title, strip, dock |
| Fees | ✔ img-12 | ✔ "What is included" split | ✔ title, strip, dock |
| Briefing (request page) | ✔ img-02 | ✔ "What happens in 90 minutes" | title only (form page: no dock) |
| Contact | ✔ img-14 | — | title only |
| The Handover Letter (newsletter) | ✔ img-15 | — | title only |
| Notes (posts list) | ✔ img-10 | — | title + dock |
| Privacy | ✔ (no photo: 3.8:1 band filled with the mist wash, feathered) | — | title |
| Post | ✔ 1440 × 320 (featured image) | — | dock |

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** Egon Zehnder opens with a **wide film still of people in motion in a corridor** — blurred figures, plum/charcoal/ivory, low light — whose left and right edges dissolve into the white page; over it a calm serif statement ("Leadership matters…"), a round play disc, **four dash pager marks** and thin arrows at the far edges. Below the still, centred, a serif question and a short bold lede, then a crimson pill. Story: *leadership is a human handover between people; there is a moving scene, then one calm sentence and one action.* Signature motion: **slow cross-fade between stills** (Splide fade, loop), the feathered edges making the image feel like a memory rather than a banner; nothing else moves.

**(2) Our translation (succession planning for family-owned companies; same composition idea — a wide feathered still with the calm statement and the action below it; same motion idea — slow cross-fade between moments of one human handover; same image type — real low-key documentary photographs).** The corridor of people becomes **two generations at an archive table**: the owner (60s) and the successor (30s) sit at a long wooden table in the company's records room, ledgers and folders between them. The three stills are three moments of the same handover: **(A) the ledger opened** — the owner's hand on an open ledger, the successor leaning in; **(B) the papers signed** — the successor signing, the owner watching; **(C) the keys passed** — a ring of keys laid in the successor's open palm across the table. The calm statement moves **below the picture** (row composition): the firm name and one line "Hand over the business, not just the shares."; the crimson pill becomes the iron pill "Request a briefing"; the four dashes become three (one per moment). Egon's portrait-led trust ("who will advise you") becomes the **row of client wordmarks** directly under the hero — family companies already through a handover. Motion: 18s loop cross-fade (6s each, 1.2s fade), the still stack drifts with `sp-parallax` (depth instead of Splide's drag), the active dash follows the still.

**(3) KV checklist (all visible in the first screen at 1440×900; #1–#4 also at 390×844)**
| # | Reference element | Our counterpart | Position (1440×900) | Motion | Image |
|---|---|---|---|---|---|
| 1 | Wide film still of people in motion, low-key, feathered left/right edges | Full-bleed still: two generations at an archive table, low-key, desaturated warm; 72px white feathers left/right; no text on it | x 0→1440, y 86→566 (3:1) | `sp-parallax` on the still stack, `--sp-par: 8%` (mobile 6%) | img-01 (A, ledger opened) |
| 2 | Slow cross-fade between slides | Three moments of the same handover cross-fade in place | same box (stacked figures) | CSS keyframes, 18s loop, 1.2s `ease-in-out` fades; static = still A | img-02 (B, papers signed), img-03 (C, keys passed) |
| 3 | 4 dash pager marks (30 × 3) | 3 dash marks 30 × 3, gap 6, active white synced to the still | centred, y 542 | active dash follows the same 18s keyframes | — |
| 4 | Serif statement + bold lede below/over the still | **Below the photo**: h1 "Keisho Advisors" (Red Hat Display 4.5rem 400) + line "Hand over the business, not just the shares." left; bold lede + **iron pill "Request a briefing"** right | text band y 604→724; h1 x 120, lede/pill x 740 | none (hero: no reveal); pill hover .2s ease | — |
| 5 | Crimson pill button | Iron #3A4742 pill (white 1rem/600, r 999, 54px) | right column, y 676→730 | hover → #2C3833, arrow +4px, .2s ease | — |
| 6 | Trust row (consultants/clients) | **Logo row**: label "Family companies we have worked with" + 6 invented client wordmarks set in type (no images), between 1px rules | y 756→852, container 1200 | static (no marquee) | — |

Mandatory scene: img-01/02/03 must show **the same two people (one older, one younger) at the same long archive table** with ledgers, folders and shelves of binders behind — the gesture changes (open ledger → signing → keys). Generic boardroom, handshake, laptop or stock-office pictures are a fail. All three low-key and desaturated but faces/hands readable (not underexposed).

---

## 3. First-screen composition

**hero_composition: full-bleed · hero_text: below-photo · hero_footer: logo-row · hero_fingerprint: full-bleed/below-photo/logo-row**

- **full-bleed:** block `kd-hero` (Group, full width, #FFFFFF, `padding-top: 86px` for the fixed header). Child `kd-still` (Group `sp-parallax`, `--sp-par: 8%`, `overflow: clip`, `position: relative`, width 100 %, `aspect-ratio: 3 / 1`, `max-height: 520px`, `min-height: 360px`). Inside: `div.sp-parallax__layer` holding three `figure.kd-still__frame > img` stacked (`position: absolute; inset: 0`, `object-fit: cover`; object-position: img-01 `50% 45%`, img-02 `55% 50%`, img-03 `45% 55%`). Frame 1 always opaque underneath; frames 2 and 3 animate opacity (`@keyframes kd-fade2/kd-fade3`, 18s infinite: frame 2 visible 6–12s, frame 3 12–18s, each fade 1.2s ease-in-out = 6.67 % of the cycle). Above the layer (siblings, NOT in the moving layer): `span.kd-still__feather--start` / `--end` (absolute, top 0, bottom 0, width 72px, gradients §1 T1), `span.kd-still__foot` (bottom feather 56px), `div.kd-still__dashes` (absolute, bottom 21px, centred, three 30 × 3 spans, `aria-hidden="true"`). Under `html.sp-no-motion`, `prefers-reduced-motion: reduce`, and in the editor: no keyframes, frame 1 only, first dash active. All imgs: `alt` describes the scene (frame 1), frames 2–3 `alt=""` + `aria-hidden` (decorative repeats); `fetchpriority="high"` on frame 1 only, frames 2–3 `loading="lazy"`.
- **below-photo:** `kd-intro` container 1200 (x 120→1320), `padding: 38px 0 32px`, grid `7fr 5fr`, column gap 40 (tok(c) 120 / 740 split):
  - left: h1 **"Keisho Advisors"** (Red Hat Display `clamp(3rem, 5vw, 4.5rem)`/1.05, 400, −0.015em, #242B28) — one line at 1440; under it (margin-top 10) the statement "Hand over the business, not just the shares." (Red Hat Display 1.5rem/1.3 400 #2E3431).
  - right (aligned to the h1 top): bold lede (Red Hat Text 1.125rem/1.35 700 #242B28, 2 lines): "Succession planning for family-owned companies whose handover still lives in one person's head." then the iron pill **"Request a briefing →"** (margin-top 20) → /briefing/.
  - Never on the photo; never centred over it; no overlap with the still (the intro starts 38px under the photo foot).
- **logo-row:** `kd-logos` container 1200, `border-top: 1px solid #DADFDC; border-bottom: 1px solid #DADFDC`, padding 18px 0, flex `space-between`, align centre: label "Family companies we have worked with" (Red Hat Text 0.75rem/1.4 600, caps, letter-spacing .08em, #5E6662, max-width 150px, 2 lines) + **6 wordmarks set in type** (each a `p` with its own treatment, #3F4A45, opacity 1, hover none): "BRANDVOLD" (Red Hat Display 1.25rem 800 caps .12em) · "Casa Terrens" (Red Hat Display 1.375rem 300 italic-free, −0.01em) · "AALTONEN & CO." (Red Hat Text 1rem 700 caps .2em) · "Holt Ropeworks" (Red Hat Display 1.25rem 600) · "MERIDAN" (Red Hat Display 1.375rem 400 caps .3em) · "Vellmar Glass" (Red Hat Text 1.125rem 500 with a 6px #3A4742 square before it). Invented names, text only (editable), no images, no real brands. Static — no marquee.
- **Header (top-bar, one menu only):** `position: fixed; top: 0; height: 86px; background: #FFFFFF; z-index: 50` (tok(b)(f) Egon fixed white 86px, no rule). Container 1440 with 36px side padding (tok: logo at x 35): wordmark left — inline SVG mark 22 × 22 (two offset squares: outline #3A4742 + solid #3A4742, "one passes to the other") + "Keisho Advisors" Red Hat Display 1.375rem/1 600 −0.01em #242B28; **one** Navigation block centred: About · Approach · Advisers · Cases · Fees · Notes · Contact (Red Hat Text 1rem/400 #242B28, gap 32, hover #B61A37 .2s; current page 600 + 2px #B61A37 underline offset 6px); right: language switcher (globe 20px SVG + "EN" 0.875rem + 10px crimson chevron, tok Egon globe) — no header CTA (the dock and pills carry it). WP admin bar offset handled by `body.admin-bar`.
- **Vertical budget 1440×900:** header 0→86 · still 86→566 (dashes y 542) · intro 604→724 (h1 604→680, statement 690→721; lede 604→652, pill 672→726) · logo row 756→852. All six KV items above the fold. **1280×800:** still 86→513 (3:1 = 427) · intro 549→664 (h1 4rem) · logos 690→782. **1440×1000:** still capped by max-height 520 → 86→566 remains (3:1 at 1440 = 480).
- **Mobile 390×844 (no absolute text, no vertical text, no labels over the photo):** header 64px fixed white (mark + "Keisho Advisors" 1.0625rem; menu toggle right → overlay with the menu, language switcher and the pill). Still 390 × 240 (`aspect-ratio: auto; height: 240px`), feathers 20px, dashes kept (y −14), `--sp-par: 6%`. Intro single column, padding 24px 20px: h1 2.75rem/1.05 (may wrap to two lines "Keisho / Advisors"), statement 1.125rem, lede 1rem/1.4 700, pill full width 52px. Logo row: label full width, wordmarks as a 2-column grid (3 rows, row-gap 14, 1px rule top/bottom only). Above the fold at 844: header, still with dashes, h1, statement, lede, pill.
- **First-screen saturation (quiet):** cap **min(30 %, reference ≈3 %) = 3 %** (`scripts/check-first-screen.py --max 3`). Target ≤2 %: iron pill/wordmarks are unsaturated (#3A4742 S≈18 %); crimson appears only on the nav hover/underline and the language chevron (<0.2 %); the stills are graded to saturation <30 % (STYLE §10). If a still pushes the share over 3 %, regenerate/desaturate that still — never change the layout or colours.

---

## 4. Home blocks (order fixed; horizontal-strip archetype)

Container 1200 (x 120→1320, tok(c)); section padding 96px 0 (tok(c) 80–96); section heads either centred (Egon question style) or split left/right at 120/740; heading→content 40px; card gap 24 (tok(c)). No section rules except the logo row and PwC-style 1px #DADFDC hairlines under media captions.

| # | Block (pattern slug) / anchor | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 0 | header | fixed white top bar | §3 | — | — |
| H1 | front-hero `#top` | the KV | full-bleed / below-photo / logo-row (§3) | img-01, img-02, img-03 | name + statement + 18-word lede + pill + 6 wordmarks |
| — | `kd-flow` wrapper starts | holds H2–H8 + the dock (T3) | Group, no background, `overflow: visible` | — | — |
| H2 | front-question `#why` | the problem: the handover lives in one head (Egon "Why choose" + PwC purpose block) | #FFFFFF. Centred head, max 902 (tok(c)): h2 "Who holds the handover in your company?" (2.5rem/1.25 400) + bold lede 1.125rem/1.35 700 "In most family firms it is one person — and they have never written it down." Then 64px below, PwC split (grid 6/6, gap 64): left §4.1 p1, p2, p3 (1.0625rem/1.7, PwC body 16/27.2 scaled); right img-04 (16:9, r0, full column 568 wide) + caption under it (0.875rem/700 #242B28 "The founder's office, Brandvold Joinery") + 1px #DADFDC hairline 40px below (PwC video caption + rule). Text column single `sp-reveal sp-reveal--up`. | img-04 | h2 + lede + ≈210 words |
| H3 | front-milestones `#milestones` | **the handover milestones — a horizontal strip** (timeline-milestone) | #FFFFFF, padding 96px 0. Split head 120/740: left h2 "Five milestones, thirty months"; right 2-line lede (700) + 1 line body. Strip `kd-strip` (container 1200, 56px below): a **1px #3A4742 rule** across the full container at the top; 5 equal cells (each 220, gap 25), each starting with a **9px solid #3A4742 dot on the rule** (the M4 handover cell: 13px #B61A37 dot), then: month figure "Month **0**" (label "Month" 0.8125rem/600 caps .08em #5E6662 above; numeral Red Hat Display 3.5rem/1 300 #242B28, `sp-count`), title (1.3125rem/1.3 500), 3 lines body (0.9375rem/1.6 #2E3431), deliverable line "Leaves behind: …" (0.875rem/600 #3A4742) — data §8. Cells `sp-stagger` + `sp-reveal sp-reveal--up`. Under the strip right-aligned "The full programme →" (crimson arrow link) → /approach/. | — | h2 + lede + 5 × 30 words |
| H4 | front-advisers `#advisers` | T2 mist-wash band + 3 partners | §1 T2. Cards `sp-stagger` + `sp-reveal sp-reveal--up` (the split head is not revealed) | img-05, img-06, img-07 | h2 + lede + 40 words + 3 × 25 words |
| H5 | front-briefing `#briefing` | how the first step runs (PwC one-large card + text) | #FFFFFF. Grid 7/5 gap 64 (PwC large card 655 + text): left img-11 (4:3, r0, 655 × 491) with the caption + hairline (PwC); right eyebrow "The first step" (0.8125rem/600 caps .08em #5E6662), h2 "A briefing at your own table" (2.5rem/1.25 400), §4.1 p4, then 3 ruled rows (1px #DADFDC top, padding 16px 0, grid `120px 1fr`): "90 minutes" / both generations present, at your premises or online · "Within 10 days" / a one-page handover map sent to both of you · "No fee" / no obligation to continue; then the iron pill "Request a briefing →". Rows are **not** revealed. | img-11 | ≈150 words |
| H6 | front-cases `#cases` | three handovers (PwC card row: one large + two small) | #FFFFFF. Head left h2 "Three handovers, told by the families" + right "All cases →" (crimson link) → /cases/. Row (gap 30, PwC 655 + 313 + 313 → ours 600 + 285 + 285): **large card** img-08 (16:10, r0) with text below on #FFFFFF; **two small cards** img-09, img-10 (16:10) with text below on a **#F4F5F3 panel** (padding 16px 16px 24px, PwC #F5F7F8). Each: chip line "2nd → 3rd generation · 28 months" (0.8125rem/600 #3A4742), title (Red Hat Display 1.5rem/1.3 400; small 1.3125rem), 2–3 lines (0.9375rem/1.6), "Read more →" crimson. Cards `sp-stagger` + `sp-reveal sp-reveal--up`. | img-08, img-09, img-10 | h2 + 3 × 45 words |
| H7 | front-fees `#fees` | the price list | #FFFFFF. Split head 120/740: h2 "Fees, stage by stage" + right 2 lines (700) "Each stage is priced and agreed on its own. You can stop after any milestone." Then the **price table at full container width 1200** (§8, 6 rows; columns Stage · What it covers · When · Price; header row 0.8125rem/600 caps #5E6662; rows 1px #DADFDC top, padding 20px 0; stage 1.0625rem/600; price Red Hat Display 1.25rem/500, `white-space: nowrap; text-align: right; width: 1%`). Under the table: "Typical full programme over 30 months: €81,100 excl. VAT" (0.9375rem/600) + "All fees →" link → /fees/. **No reveal** on the table. | — | head + 6 rows + 1 line |
| H8 | front-notes `#notes` | Egon "Insights / Featured / Trending" | #FFFFFF. Centred h2 "Notes" (2.5rem 400). Left-aligned h3 "Featured" (2rem/1.25 400). Featured row (grid 588 + 588, gap 24, tok(c)): img-12 (2:1, **r12**, tok(d) insight cards 12px) + right: title (Red Hat Display 1.625rem/1.3 400), meta "6 min read · 12 November 2026" (0.9375rem #5E6662), 2-line excerpt, "Read more →". Then h3 "Recent" + two rows side by side (each grid `115px 1fr`, thumb 115 × 77 r8: img-13, img-16; title 1.3125rem/1.3 400 + meta). Query Loop on the posts (featured = newest sticky). Rows `sp-reveal sp-reveal--up` (single on the featured row). | img-12, img-13, img-16 | ≈70 words |
| — | `kd-dock` (last child of `kd-flow`) | T3 docked bar | §1 T3 | — | 14 words |
| — | `kd-flow` ends | | | | |
| H9 | front-close `#request` | the single CTA, last time (Egon dark pre-footer band) | full-width #3A4742, padding 96px 0, white text. Split 120/740: left h2 "Request a briefing" (Red Hat Display 3rem/1.15 400 #FFFFFF) + 1 line "Ninety minutes, both generations, your table." (1.125rem rgba(255,255,255,.84)); right: 3 short lines (Tue–Thu briefings · within 300 km of Westerholm or online · reply within 3 working days) + **white pill** (#FFFFFF, text #3A4742 1rem/600) "Request a briefing →" → /briefing/. No reveal. | — | ≈35 words |
| F | footer | newsletter row + address, hours, pages | §12 footer row on #232B28 then columns: deep iron #232B28, white 0.875rem/1.7 rgba(255,255,255,.8); 4 columns: wordmark + address; hours; pages (About, Approach, Advisers, Cases, Fees, Notes, The Handover Letter, Briefing, Contact, Privacy); emails + phone. Bottom 48px strip `border-top: 1px solid rgba(255,255,255,.14)`: "© Keisho Advisors · Westerholm" 0.75rem rgba(255,255,255,.6). | — | — |

**Photo positions on home: 13** (img-01 … img-13 except img-14/15, plus img-16; all distinct; ≥8 ✔).
**Home words (en):** H1 ≈40 + H2 ≈250 + H3 ≈190 + H4 ≈150 + H5 ≈150 + H6 ≈160 + H7 ≈110 + H8 ≈70 + H9 ≈35 ≈ 1,150 (≥250 ✔; ≥3 narrative paragraphs: H2 p1–p3, H5 p4 ✔).

### 4.1 Narrative paragraphs (draft; rewrite freely, keep the facts)
1. (H2) "Ask who knows the bank manager's direct line, which customer only orders after a phone call on a Friday, or why the second warehouse key is kept at home. In most family companies the answer is one person — usually the founder or the parent who has run the firm for thirty years. None of it is written down, because it never had to be."
2. (H2) "A handover fails quietly. The shares move on paper, the successor gets the title, and for two or three years the old owner keeps taking the calls. Suppliers wait for the familiar voice. The family stops talking about it at dinner. Nobody planned for the knowledge, only for the ownership."
3. (H2) "We plan both. Since 2009 Keisho Advisors has guided family-owned companies through the handover from one generation to the next — ownership, governance, and the long list of things that live in one head — in five milestones over thirty months, at the family's own table."
4. (H5) "Every engagement starts the same way: ninety minutes with both generations at your table, at your premises or online. We listen more than we talk. Within ten days you both receive a one-page handover map — what has to move, in what order, and what can wait. There is no fee and no obligation to continue."

### 4.2 Comparison with recent homes (structure must not repeat)
| Theme | Home order |
|---|---|
| Senryaku Partners | diagonal-split hero + booking bar / problem + figures / five perforated day-tickets / ranked deliverables + sticky photo / parallax band / before→after cases / product-type row / founders' note / fees stub + table / FAQ / ink close + waitlist |
| Aida Counsel | hero / problem / argument / method / engagements / casebook / letters / prep-call |
| Kimeru Academy | hero / promise / sampler / cohorts / instructors / stories / demo-day / faq / waitlist / book |
| Narau Academy | hero / map / modules / chapters / weeks / people / fees / notes / band / close |
| **Keisho Advisors** | **feathered full-bleed cross-fading still + name below + client wordmark row · centred question then text/photo split · horizontal five-milestone strip on one rule · mist-wash adviser band with 16:9 portraits · briefing large photo + ruled rows · one-large + two-small case row · full-width stage fee table · Notes (featured + recent) · docked briefing bar · iron close band** |

Why not alike: no recent hero puts the title **below** a feathered edge-to-edge still and closes the first screen with a client wordmark row (Senryaku is a diagonal split with the name on the seam; Aida/Narau put text over or beside photos); the milestones are a **horizontal rule with five dotted cells** (Narau "weeks" is a list, Senryaku a ticket row, Kimeru cohorts are rows) — no vertical timeline, no six-step grid; the people block is a **gradient wash split band with three landscape portraits** (Kimeru instructors / Narau people are grids without the wash and lede split); cases use PwC's asymmetric one-large-two-small row (Senryaku: three equal before→after cards; Aida: casebook); the CTA is a **docked sticky bar** plus a solid iron band — no booking bar, query bar or waitlist close; no FAQ on home.

---

## 5. Inner pages (10 pages + posts)

| Page | Slug | Key content | Techniques | Images (no repeat within a page) | Form |
|---|---|---|---|---|---|
| About | about | founded 2009 by Helena Varga and Tomas Reinholt after Helena's own family's printing firm changed hands badly; why "keisho" (inheritance, taken as a working word, explained in one line in English); what we will not do (no M&A brokerage, no tax filing — we coordinate the family's own lawyers and accountants); the office at 4 Archive Lane; founders band (2 portrait cards) | T1 head; T2 founders band; T3 strip + dock | head img-13; img-05, img-06, img-04 | — |
| Approach | approach | the 30-month programme: the **five milestones as the same horizontal strip, enlarged** (cells 2 lines title + 80-word paragraph + "Leaves behind" + "Who attends"), then per milestone a split section (photo left/right alternating is **not** used — text 7/12 + facts list 5/12); the handover ledger explained (24 recorded sessions); FAQ (6, `details`) | T1; T2 cards on wash; T3 | head img-16; img-01, img-02, img-03 | — |
| Advisers | advisers | all **7 people** (§8) as 16:9 cards, 3 across on the wash (last row 1), each name / role / 50-word bio / languages spoken; how a family gets one lead partner + one adviser | T1; T2; T3 | head img-11; img-05, img-06, img-07 (+ 4 cards with initials-monogram panels on #DCE5E0, no stock faces) | — |
| Cases | cases | the three cases (§8): company, generation step, people, months, what lived in one head, what the ledger held, how handover day went, the 12-month review; each case opens with a PwC large photo + caption + hairline | T1; T2 lead split; T3 | head img-08; img-09, img-10, img-04 | — |
| Fees | fees | the **price table** (6 rows, same as home), payment by stage (invoiced at each milestone, 30 days), what is included / excluded (legal and tax filing by the family's own advisers), stop after any milestone; travel beyond 300 km at cost | T1; T2 included split; T3 | head img-12; img-11 | — |
| Briefing | briefing | the request page: what happens in 90 minutes, who should attend (owner + successor; optionally one more family member), what to prepare (an organisation chart, a list of the ten people the owner calls most), dates (Tue–Thu), then the form | T1; T2; T3 title | head img-02; img-14 | **contact slot** + mailto fallback (briefings@) |
| Contact | contact | address, hours, phone, two emails, getting there (Westerholm Central, 6 minutes on foot), a note that briefings are requested on the Briefing page | T1; T3 title | head img-14 | **contact slot** + mailto fallback (hello@) |
| The Handover Letter | handover-letter | standalone newsletter page: quarterly letter, one case note, one question families ask, dates of the next open evening; privacy line; then the form | T1; T3 title | head img-15 | **newsletter slot** |
| Notes (posts list) | notes | role `posts`, empty content; archive template: Egon "Featured" first post + 3-column grid of cards (16:9 r12, title, meta, "Read more →") | T1 head (archive template); T3 dock | — | — |
| Privacy | privacy | data collected via forms and email, purpose, retention 24 months, no ad trackers, contact | T1 (wash band, no photo); T3 title | — | — |
| Posts (3) | e.g. `what-lives-in-one-head` | category Notes / Cases / Programme; tags succession, governance, next-generation | T1 small; T3 dock | featured: img-12, img-13, img-16 | — |

theme-meta `pages`: home, about, news (→ notes), article (→ `what-lives-in-one-head`), category (Notes), tag (succession), newsletter (→ handover-letter page, **standalone**, not the posts list), contact (→ contact page). ≥9 reachable pages ✔. Posts: 2026-11-12 Notes "What lives in one head" (featured, img-12); 2026-10-22 Cases "A ledger of 214 phone numbers" (img-13); 2026-09-30 Programme "Why the old owner should chair, not run, the shared year" (img-16).

---

## 6. Palette (reference relationships kept; brand hue = row "tetsu-iro" iron)

| Role | Hex | Share | Source token |
|---|---|---|---|
| Ground | #FFFFFF | ≈62 % | tok(a) #FFFFFF, unchanged |
| Ink (headings, nav) | #242B28 | text ≈6 % | tok(a) #242424, same lightness, hue nudged toward the iron green |
| Body text | #2E3431 | text | tok(a) PwC body #2D2D2D, same lightness |
| Secondary text / labels | #5E6662 | text | tok(f) Egon grey bio text, same family |
| **Iron (pills, close band, strip rule, dots, wordmarks)** | **#3A4742** | ≈8 % page, ≈1 % first screen | **row hex (tetsu-iro, iron).** Replaces Egon's crimson *pill fill* and its #58585A pre-footer band: the plan fixes the iron family; Senryaku (previous theme) was crimson/vermilion-led, so the solid action colour must not be red again. Relationship kept: one dark solid action colour on white, a darker band before the footer |
| Iron hover | #2C3833 | — | #3A4742 −5 % lightness |
| Deep iron (footer) | #232B28 | ≈6 % | row secondary; Egon has no dark footer, PwC footer is near-black |
| Mist wash end | #DCE5E0 | ≈10 % (adviser band) | tok(a) #DCE8F0, same lightness, hue shifted from blue to iron-green |
| Panel | #F4F5F3 | ≈4 % | tok(a) PwC #F5F7F8, −0.5 % lightness, neutralised |
| Dock bar | #DFE4E1 | strip | tok(f) PwC #DCE0E3 docked bar, +1 % lightness |
| Hairline | #DADFDC | lines | tok(d) PwC 1px #DDD |
| **Accent crimson (links, arrows, nav underline, M4 dot)** | **#B61A37** | <1 % | **tok(a) #B61A37, unchanged** — Egon's "Read more →" relationship kept exactly |

- Contrast: white on #3A4742 9.9:1 ✔; #B61A37 on #FFFFFF 6.6:1 ✔, on #DCE5E0 5.0:1 ✔; #242B28 on #DCE5E0 11.6:1 ✔; #2E3431 on #F4F5F3 11.9:1 ✔; white 80 % on #232B28 ≥10:1 ✔.
- No beige/cream grounds. First screen cap 3 % (§3).

---

## 7. Type (font_direction: sans)

- **Latin display / headings:** **Red Hat Display** (variable, wght 300–900, roman). **Latin body / nav / labels / buttons:** **Red Hat Text** (variable, wght 300–700, roman + italic). Both sans (row fonts). Egon's serif display (tok(b) coranto-2 400) is translated to **Red Hat Display at regular weight 400 (300 for numerals)** — the relationship "light, calm display vs. bold 700 lede" is kept; no serif anywhere. Self-hosted woff2 in `assets/fonts/`, declared in theme.json `settings.typography.fontFamilies` with **`fontFace`** (editor iframe and front end load the same files); listed in theme-meta `fonts[].files` with license (OFL) + `licenseFile`; family names in readme.txt.
- **CJK (gothic, kuro-tai):** headings **Noto Sans TC** (zh-TW subset) / **Noto Sans JP** (ja subset), subset woff2 declared in theme.json fontFace (Hokuto/Hada workaround; the zh subset script is broken). CJK body uses system gothic only (no bundled CJK font in body stacks; no Japanese font in the zh stack). No Ming/Mincho. style.css uses `:lang(` → copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once`. `check-editor-fonts.mjs` must pass in en and zh-TW.
- **Stacks:**
  - heading en/fr/de: `"Red Hat Display", "Helvetica Neue", Arial, sans-serif`
  - body en/fr/de: `"Red Hat Text", system-ui, -apple-system, "Segoe UI", Arial, sans-serif`
  - `:root:lang(zh*)` heading: `"Red Hat Display", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`; body: `"Red Hat Text", "PingFang TC", "Microsoft JhengHei", "Heiti TC", sans-serif`
  - `:root:lang(ja)` heading: `"Red Hat Display", "Noto Sans JP", "Hiragino Kaku Gothic ProN", "Yu Gothic", Meiryo, sans-serif`; body: `"Red Hat Text", "Hiragino Kaku Gothic ProN", "Yu Gothic", Meiryo, sans-serif`
- **Scale** (16px root):
  | Use | Size / weight / line-height | Source |
  |---|---|---|
  | Hero h1 (theme.json `display`) | **4.5rem** / 400 / 1.05, −0.015em; `clamp(3rem, 5vw, 4.5rem)`; 390: 2.75rem (largest ≥4.25rem ✔) | tok(b) PwC h1 55/65 and Egon hero statement ≈64, scaled |
  | Inner h1 | 3.5rem / 400 / 1.18 | tok(b) PwC h1 55/65 |
  | Milestone numerals | 3.5rem / 300 / 1 | tok(b) display regular, lighter for figures |
  | Close h2 | 3rem / 400 / 1.15 | — |
  | Section h2 | 2.5rem / 400 / 1.25 | tok(b) Egon h2 40/50 |
  | Notes h3 "Featured" | 2rem / 400 / 1.25 | tok(b) Egon "Featured" ≈32 |
  | Hero statement | 1.5rem / 400 / 1.3 | — |
  | Card / row title, names | 1.3125rem / 500 / 1.3 | tok(b) Egon h3 21/27.3 |
  | Lede | 1.125rem / 700 / 1.35 | tok(b) lead 18/24 700 |
  | Body | 1rem / 400 / 1.6 (long-form 1.0625rem/1.7) | tok(b) 16/24, PwC 16/27.2 |
  | Nav | 1rem / 400 | tok(b) nav 16 400 |
  | Button | 1rem / 600, padding 16px 34px, height 54, r 999px | tok(d) |
  | Labels / eyebrows | 0.75–0.8125rem / 600 / caps .08em | — |
- zh-TW / ja: heading sizes ×0.75 (the hero name stays Latin "Keisho Advisors", size unchanged), body line-height 1.85, no caps transform, no letter-spacing on CJK; fr/de `hyphens: auto` on body and h2/h3 (never on the hero name or buttons).

---

## 8. Fixed facts (brand.md must match; identical in every language)

- **Name / place:** Keisho Advisors — succession planning for family-owned companies. 4 Archive Lane, Westerholm (fictional). Founded **2009** by **Helena Varga** and **Tomas Reinholt**. **7** people. At most **9 families** in active programmes at a time.
- **Audience:** owners (55–75) of family companies with 20–300 people who plan to hand over to a son, daughter, niece, cousin or a non-family manager within five years — and the successors.
- **Tone:** calm, plain, unhurried; first person plural; never dramatic; no promises of outcomes.
- **Offer:** the first step is a **briefing** — **90 minutes**, both generations, at your premises (within **300 km** of Westerholm) or online; Tue–Thu; **no fee**; a one-page handover map within **10 days**. Then the **handover programme: 5 milestones over 30 months**.
- **Milestones (home strip, Approach page):**
  | # | Month | Title | Leaves behind | Who attends |
  |---|---|---|---|---|
  | M0 | Month 0 | Briefing and family map | the one-page handover map; a family map after interviews with up to 8 family members (4 weeks) | owner, successor, up to 8 family members |
  | M1 | Month 3 | Ownership charter | a written charter: who owns what, from when; voting rules; a family council formed | owners, family council, the family's lawyer |
  | M2 | Month 9 | The handover ledger | everything that lived in one head, recorded in **24 sessions**: customers, suppliers, banks, people, habits | owner, successor, Ingrid Solberg |
  | M3 | Month 18 | The shared chair year | successor runs the company, the old owner chairs; one adviser day a month | successor, owner, lead partner |
  | M4 | Month 30 | Handover day and review | a handover day with staff, a 12-month review booked | the whole company |
- **Price list (6 rows; € per family company, excl. VAT):**
  | Stage | What it covers | When | Price |
  |---|---|---|---|
  | Briefing | 90 minutes at your table, both generations, one-page handover map | first step | No fee |
  | Family map | interviews with up to 8 family members, written map | 4 weeks | €9,800 |
  | Ownership charter | charter, voting rules, family council set-up | months 1–3 | €18,500 |
  | Handover ledger | 24 recorded sessions, the written ledger | months 3–9 | €22,000 |
  | Shared chair year | one adviser day a month | months 9–18 | €2,600 / month |
  | Handover day and 12-month review | the day with staff, review a year later | month 30 + 12 months | €7,400 |
  Typical full programme over 30 months **€81,100** (9,800 + 18,500 + 22,000 + 9 × 2,600 + 7,400). Invoiced at each milestone, 30 days. Stop after any milestone. Travel beyond 300 km at cost.
- **People (7):** Helena Varga — founding partner, family governance (lead partner, Casa Terrens); Tomas Reinholt — founding partner, ownership transfer, works with the family's lawyers and tax advisers (lead, Aaltonen); Amara Okafor — partner, successor development (lead, Brandvold); Lucien Marchetti — senior adviser, family councils and mediation; Ingrid Solberg — adviser, runs the handover ledger sessions; Rafael Ortega — adviser, finance coordination with the family's accountants and banks; Mei Lin Hartmann — briefing desk and programme coordination. Home H4 shows Varga, Reinholt, Okafor.
- **Cases (3; fictional companies):**
  1. **Brandvold Joinery** — furniture joinery, **46** people; **2nd → 3rd generation** (father to daughter); **28 months**; the ledger held the timber suppliers' handshake terms. Lead: Amara Okafor.
  2. **Casa Terrens** — printing works, **120** people; **3rd → 4th generation** (two cousins share the company, one chairs); **34 months** (one milestone repeated at the family's request). Lead: Helena Varga.
  3. **Aaltonen & Co.** — hardware wholesale, **63** people; **1st → 2nd generation**, a non-family managing director with the founder's son on the board; **24 months**. Lead: Tomas Reinholt.
  No revenue, growth or success-rate figures anywhere.
- **Client wordmarks (logo row, invented):** Brandvold · Casa Terrens · Aaltonen & Co. · Holt Ropeworks · Meridan · Vellmar Glass.
- **Hours:** office Mon–Fri 08:30–17:30 (CET); briefings Tue–Thu; replies within **3 working days**.
- **Contact:** briefings@keisho-advisors.example (Briefing page fallback, newsletter fallback); hello@keisho-advisors.example (Contact fallback); +00 40 5550 2186. Westerholm Central station, 6 minutes on foot.
- **Newsletter:** "The Handover Letter", **quarterly** (first Thursday of March, June, September, December, 07:30), one case note, one question families ask, the next open evening date.
- **Daily routine (brand.md "day"):** 08:30 desk opens, briefing requests read · 09:30 ledger session at a client's table (Ingrid) · 12:30 lunch, no shop talk · 14:00 family council or partner review · 16:30 handover maps written up · 17:30 desk closes; replies sent before the door is locked.

---

## 9. Scroll effects & parallax

Three sp effects (limit 3): **parallax**, **reveal-up with stagger**, **count**. Copy sp-scroll unchanged; style.css sets only `.sp-reveal { --sp-dist: 16px; --sp-dur: .5s; }`. The cross-fade is theme CSS (time-based keyframes, not scroll), the header is static fixed, the dock is CSS sticky.

| Effect | sp-* class | Block | Source (reference) | Trigger / time / easing |
|---|---|---|---|---|
| **Parallax — hero still (required)** | `sp-parallax` on `kd-still` (`overflow: clip`); the moving layer is `.sp-parallax__layer` holding the three frames; feathers, dashes and all text are siblings outside the layer | H1 | Egon hero Splide slider (fade, loop, draggable; tok(g), duration not measured) — sideways drag turned into depth | CSS scroll-driven `animation-timeline: view()`, sp-scroll.js IO fallback; **`--sp-par: 8%`** desktop, **6 %** <782px (kept on mobile); linear. Static/reduced/editor: no movement |
| Parallax — inner letterbox | `sp-parallax` on each inner page's letterbox still (`figure>img`) | inner heads | same | `--sp-par: 6%`; mobile 6 % |
| Cross-fade (not sp) | `@keyframes kd-fade2/3` on frames 2–3 + dash sync | H1 | Egon Splide fade | 18s infinite, 1.2s `ease-in-out` fades; off under reduced motion / `html.sp-no-motion` / editor (frame 1) |
| Reveal up + stagger | parent `sp-stagger`, children `sp-reveal sp-reveal--up` | H3 milestone cells (5); H4 portrait cards (3); H6 case cards (3); H2 text column and H8 rows (single) | Egon Vue `fadein-enter-active` on cards/insights (short opacity fade, tok(g)) → fade + 16px rise | IO, **0.5s**, sp default `cubic-bezier(.23,1,.32,1)`, stagger .12s |
| Count | `sp-count` on each milestone numeral (`Month <span>18</span>`) | H3; Approach strip | Egon/PwC figures in prose (Family Business Survey figures) | IO, 1.2s easeOutCubic; final string restored |
| Sticky strip / dock (not sp) | CSS `position: sticky` (parents `overflow: clip`, never hidden) | T3 | PwC related strip + docked "Get in touch" (tok(f)(g)) | no animation |
| Hover (not sp) | CSS | pills, arrow links, cards, nav | Egon hover | `.2s ease`; arrow `translateX(4px)`; hover transitions carry `transition-delay: 0s` |

- **No reveal in the hero**, on forms (Briefing, Contact, Handover Letter pages; footer newsletter row), the fee table, H5 rows, FAQ, legal text. Children of horizontal scrollers (related strip, mobile milestone strip) get no reveal — reveal on the container.
- `.sp-reveal` on home: H2 1 + H3 5 + H4 3 + H6 3 + H8 2 = 14, in 5 of 9 blocks (≤60 % ✔).
- Verify with `check-parallax.mjs` (≥6px desktop and mobile, 0 under reduced motion; ≥3 reveals hidden before entering, back in place after, no transparent leftovers at the bottom).

---

## 10. Images (16; one STYLE for all)

**Imagery: photo** (stage-a IMAGERY = photo → real photography STYLE; the reference is photographic; row photo_direction **low-key**).

STYLE: `Low-key documentary photograph, real interior of a family-owned company, dim warm window light from one side, deep soft shadows, desaturated earthy palette of iron grey-green, walnut brown and paper ivory, overall colour saturation kept low, faces and hands still clearly readable (not underexposed), shallow depth of field, 35mm lens, quiet cinematic film-still mood with fine grain, candid unposed moment, diverse adults of two generations in plain business clothes, faces partly turned or in soft focus, ledgers, folders and papers shown with blurred illegible marks only, no text, no letters, no numbers, no legible writing, no logos, no brand marks, no Japanese elements.`

| id | Subject / composition | Ratio / px | Used on (★ = home) |
|---|---|---|---|
| img-01 | **KV still A — ledger opened:** long wooden archive table, shelves of binders behind; an older owner (60s) with one hand flat on an open ledger, a younger successor (30s) leaning in across the table; wide, people at 40–60 % of the width, empty table at both ends (for the feathers) | 3:1, 2000×667 | ★ H1 frame 1; Approach |
| img-02 | **KV still B — papers signed:** same table and people, the successor signing a document, the owner watching with folded hands | 3:1, 2000×667 | ★ H1 frame 2; Briefing head; Approach |
| img-03 | **KV still C — keys passed:** same table, the owner laying a ring of old keys in the successor's open palm, close-medium shot across the table | 3:1, 2000×667 | ★ H1 frame 3; Approach |
| img-04 | Founder's office at dusk: an empty desk chair, stacks of folders, a desk lamp on, a coat on the chair | 16:9, 1600×900 | ★ H2; About; Cases |
| img-05 | Portrait: Helena Varga (woman, 50s) seated at a table, three-quarter view, archive shelves softly behind | 16:9, 1600×900 | ★ H4 card 1; About; Advisers |
| img-06 | Portrait: Tomas Reinholt (man, 60s) standing by a window with a folder | 16:9, 1600×900 | ★ H4 card 2; About; Advisers |
| img-07 | Portrait: Amara Okafor (woman, 40s) listening at a meeting table, notebook in front | 16:9, 1600×900 | ★ H4 card 3; Advisers |
| img-08 | Joinery workshop: father (60s) and daughter (30s) at a workbench with planed timber, warm low light | 16:10, 1600×1000 | ★ H6 large case; Cases head |
| img-09 | Printing works: two cousins (30s–40s) beside a large press, paper stacks, one checking a sheet (no legible print) | 16:10, 1600×1000 | ★ H6 case 2; Cases |
| img-10 | Hardware wholesale warehouse aisle: a founder (70s) and a younger manager walking between shelves of boxes (no labels legible) | 16:10, 1600×1000 | ★ H6 case 3; Cases; Notes head |
| img-11 | A briefing in progress: an adviser with an older owner and a successor at a kitchen-style table in a company office, coffee cups, one paper map between them | 4:3, 1600×1200 | ★ H5; Advisers head; Fees |
| img-12 | Close-up: an open handover ledger and a fountain pen on a dark wood table, a key ring beside it | 2:1, 1600×800 | ★ H8 featured; Fees head; post 1 |
| img-13 | The Keisho office: a long table in a quiet room with tall shelves of archive boxes, evening light | 3:2, 1600×1067 | ★ H8 recent 1; About head; post 2 |
| img-14 | Street entrance of a brick office building on a quiet street at early evening, a lit doorway (no signage text) | 3:2, 1600×1067 | Contact head; Briefing |
| img-15 | A folded letter and an envelope on a desk by a window, early light (no legible text) | 3:2, 1600×1067 | Handover Letter head |
| img-16 | Wide archive room: rows of shelves with binders and boxes, one person at the far end pulling a binder | 3:1, 2000×667 | ★ H8 recent 2; Approach head; post 3 |

16 images (within 12–18). Home uses 13 (★, all distinct). The three hero stills are generated at 16:9 or 2:1 and cropped to 3:1 keeping the people centred. Each webp ≤300 KB, ≤2000px; 0 cut-outs. Inspect each with Read; regenerate frames with legible text/numbers, logos, broken hands/faces, high-key or bright exposure, or saturated colour casts. Advisers page: the 4 people without photos (Marchetti, Solberg, Ortega, Hartmann) get a #DCE5E0 16:9 panel with initials in Red Hat Display 3rem 300 #3A4742 — no extra stock faces.

---

## 11. Responsive rules

- **390px first screen:** no vertical text; no absolutely positioned labels over the still (only the decorative dashes and feathers sit on it); everything else in flow (§3). No horizontal overflow at 390, 800, 1280 (`html, body { overflow-x: clip }`).
- H2: centred head, then text above photo (16:9). H3 milestone strip <960px: **horizontal scroller** (own container, `overflow-x: auto`, scroll-snap, cell width 78 %, the 1px rule spans the scroll width), reveal on the container only; ≥960px 5 equal cells. H4: split head stacks (h2 + pill, then lede); cards 1-up (16:9 full width), the edge chevron hidden. H5: photo above text. H6: cards 1-up. H8: featured image above text; recent rows stacked. H9: single column, pill full width. Footer: newsletter row stacks, columns 1-up.
- **Price table** (home H7 and Fees) at ≥782px: **full container width (1200, or the content width)**, 4 columns, price column `white-space: nowrap; text-align: right; width: 1%`, "What it covers" wraps, never clipped at 800 or 1280. **Every table at <782px stacks**: each row becomes a block — stage (1.0625rem/600) with the price right-aligned on the same line (nowrap), then "What it covers" and "When" as two lines (0.9375rem).
- Related strip <782px: horizontal scroll, sticky top 64px. Dock <782px: 60px, title hidden, disc hidden, pill full width minus 32px.
- Header: full row ≥1100px; 782–1099 menu gap 20 and font 0.9375rem; <782px wordmark + toggle overlay.

---

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)

- Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, its CSS and editor JS unchanged to `assets/`; `require` in functions.php. Each form is its own dynamic block via `shippress_form_slot`; **never in the first screen** of any page (on Briefing, Contact and Handover Letter the form sits after the T3 title, the letterbox still and an intro block); **no sp-reveal** on any form or its wrapper.
- **Briefing page** (`#briefing-form`, after the wash split) and **Contact page** (after the address block): `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`, `$fallback` = `ob_start()`-buffered literal iron pill markup: Briefing → "Email the briefing desk" → `mailto:briefings@keisho-advisors.example?subject=<forms_contact_subject>`; Contact → "Email the office" → `mailto:hello@keisho-advisors.example?subject=<forms_contact_subject>`. Never a link to /contact/. Recommended plugin form fields (CF7/WPForms): name, company, your role (owner / successor / other family member / manager), email, phone (optional), company size (select: under 20 / 20–100 / 100–300 / over 300), generation step (select: 1st → 2nd / 2nd → 3rd / 3rd → 4th / other), "Who holds the handover today?" (textarea), preferred format (radio: at our premises / online), preferred weekday (checkbox: Tue / Wed / Thu), message, consent checkbox (privacy link).
- **The Handover Letter page** (standalone newsletter page) and the **footer newsletter row** (top of the footer, on #232B28: grid 5/7, left "The Handover Letter" Red Hat Display 1.5rem white + "Four letters a year. One case, one question, one date." 0.9375rem rgba(255,255,255,.8); right the slot): `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'briefings@keisho-advisors.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )` (use the theme's real translation helper). Without plugins: required `type=email` + submit ("Subscribe"); native mailto POST with the entered address; notice "This opens your email app to send the request. You are not subscribed until we reply." MailPoet (explicit id) / Mailchimp for WP first; CF7/WPForms only via an explicit newsletter form id. The home has no separate subscribe block (the footer row is on every page, below the fold).
- **Tokens** (style.css maps theme.json tokens to `--sp-form-*`):
  - Light ground (#FFFFFF / #F4F5F3 / wash): `--sp-form-surface #FFFFFF`, `--sp-form-text #242B28`, `--sp-form-border #C9D0CC` (1px), `--sp-form-accent #3A4742`, `--sp-form-on-accent #FFFFFF`, `--sp-form-focus #B61A37` (2px outline, 2px offset), `--sp-form-radius 4px` for fields; submit = iron pill (r 999px, 1rem/600, 54px).
  - Dark ground (footer #232B28): surface #FFFFFF, text #242B28, border #FFFFFF, accent #FFFFFF with on-accent #232B28 (white pill), focus #DCE5E0 2px outline 2px offset; labels and notices rgba(255,255,255,.86).
  - Error: #B61A37 text + border on light / #F2A8B5 on dark, message 0.875rem under the field; success: #242B28 on #F4F5F3 with a 3px #3A4742 left rule (light) / white with a 3px #DCE5E0 rule (dark).
  - Inputs 52px tall, Red Hat Text 1rem; labels 0.8125rem/600 above the field; checkbox/radio 20px with `accent-color: #3A4742`; select with a 10px chevron. Scope CSS to plugin classes and `.sp-newsletter-fallback`; no global form/input selectors. Test light and dark, 390 and desktop.
- **i18n (five languages, semantic keys in inc/i18n/en.php, extract with `L10N_SEMANTIC=1`):** `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email`, `forms_contact_subject`, `forms_name`, `forms_company`, `forms_role`, `forms_phone`, `forms_company_size`, `forms_generation`, `forms_holder`, `forms_format`, `forms_weekday`, `forms_message`, `forms_consent`, `forms_error_required`, `forms_error_email`, `forms_success`, `forms_briefing_email` ("Email the briefing desk"), `forms_office_email` ("Email the office"). Localise (not translate literally) in zh-TW, ja, fr, de, including dynamic block attributes. Pass `form-runtime-check.php` in five languages and `repo-gates.sh forms`.

---

## 13. Home acceptance checklist

1. Fixed white 86px header: mark + wordmark, **one** menu (About · Approach · Advisers · Cases · Fees · Notes · Contact), language switcher; no header CTA.
2. Full-bleed still 1440 × 480, edge to edge, **visible 72px white feathers left and right**, low-key archive-table scene (two generations), three stills cross-fading (static = still A), three dashes; no text on the photo; `sp-parallax` 8 %.
3. Below the photo: "Keisho Advisors" 4.5rem regular left + statement; bold lede + iron pill right at x 740; nothing overlaps the still.
4. Logo row of 6 typeset invented wordmarks between 1px rules, visible at 1440×900 (y ≤ 860).
5. Centred question + bold lede, then 3 paragraphs beside a 16:9 photo with caption and hairline.
6. Horizontal milestone strip: one 1px iron rule, 5 cells with dots (M4 crimson), counted month numerals 0 · 3 · 9 · 18 · 30 — no vertical timeline.
7. Mist-wash band (gradient visible, ends #DCE5E0) with heading-left / bold-lede-right split, outline pill, three 16:9 portraits with crimson "Read more →".
8. Briefing block: large 4:3 photo + three ruled rows (90 minutes · within 10 days · no fee) + iron pill.
9. Cases: one large + two small cards (small ones on #F4F5F3 panels), generation step and months on each.
10. Fees: full-width 6-row table, price column nowrap right-aligned, €81,100 line; numbers identical to §8 and the Fees page.
11. Notes: centred "Notes", featured post with r12 image, two recent rows.
12. Docked bar appears only after the hero, sticks to the viewport bottom while reading, rests above the iron close band; close band with white pill; footer newsletter row works without plugins (email + submit + notice); no reveal on any form.
13. 13 distinct photos on home, no repeats, no cut-outs; first-screen saturation ≤3 %.
14. auto-gates pass at 390/800/1280; check-parallax passes desktop + mobile; reduced motion and no-JS show everything (frame 1 visible); 390 first screen has no vertical/absolute labels.
15. "Request a briefing" wording identical everywhere (hero pill, H5, dock, close, Briefing page).

---

## 14. Similarity table (target ≈80 %; values from `reference-tokens.md`)

| Dimension | Reference (token) | This theme |
|---|---|---|
| Ground | #FFFFFF ≈62 % (a) | #FFFFFF ≈62 % |
| Ink / body | #242424 / PwC #2D2D2D (a) | #242B28 / #2E3431 |
| Accent | crimson #B61A37 on links, arrows, pills (a) | #B61A37 on links, arrows, nav underline (<1 %); pill fill moved to row iron #3A4742 (§6) |
| Wash band | white → #DCE8F0 with grain (a)(f) | white → #EEF2EF → #DCE5E0 with 4 % grain |
| Dark band | pre-footer #58585A (a) | close band #3A4742, footer #232B28 |
| Panels / strip / dock | #F5F7F8, #DCE0E3 (a)(f) | #F4F5F3, #DFE4E1 |
| First-screen saturation | ≈3 % (a) | ≤3 % (target ≤2 %) |
| Header | fixed white 86px, nav 16/400 centred, globe right (b)(f) | fixed white 86px, nav 1rem/400 centred, globe right |
| Hero still | 1440 × 570 (2.53:1), 0 radius, feathered L/R, low-key, cross-fade, 4 dashes 30 × 3 (c)(e)(g) | 1440 × 480 (3:1), 0 radius, 72px feathers, low-key, 18s cross-fade 1.2s, 3 dashes 30 × 3 |
| Text vs. still | statement on the still, question centred below (e) | all text below the still (row composition), split 120/740 |
| Display type | serif 400, 40/50, hero ≈64, sentence case (b) | Red Hat Display 400, 40/50, hero 72, sentence case (sans per row) |
| Lede / body | 18/24 700; 16/24 400 (b) | 18/24.3 700; 16/25.6 400 |
| h3 / names | 21/27.3 (b) | 21/27.3 500 |
| Container / split | 120→1320 (1200), split 120 / 740 (c) | 1200, split 120 / 740 |
| Section padding | 80–96 (c) | 96 |
| Card grid | 3 × 384, gap 24, portraits 384 × 216 (c)(e) | 3 × 384, gap 24, portraits 384 × 216 (16:9) |
| Radius | pills ≈27 (full), portraits 0–4, insight cards 12 (d) | pills 999px, portraits 4, featured note image 12, stills/cases 0 |
| Borders / shadow | none on cards; PwC hairline 1px #DDD (d) | none on cards; hairline 1px #DADFDC |
| Buttons | solid pill 16/600, padding 16 × 34; outline pill 2px (d) | solid iron pill 16/600, 16 × 34; outline pill 2px iron |
| Links | "Read more →" crimson, 20px thin arrow (f) | identical relationship, #B61A37, 20px arrow, +4px hover |
| Inner head | PwC serif title 55/65 + subline above 3.83:1 photo (b)(c) | h1 3.5rem/1.18 + subline above 3.8:1 feathered still |
| Sticky / docked | related strip 50px #F5F7F8; docked bar 70px with title (f) | strip 50px #F4F5F3 sticky top 86; dock 72px #DFE4E1 sticky bottom |
| Card row | PwC one large (655) + two small (313) on #F5F7F8 (pwc-900) | 600 + 285 + 285, small ones on #F4F5F3 |
| Imagery | low-key, desaturated, warm, documentary, shallow depth (e) | same STYLE (§10), two generations, archive interiors |
| Motion | fade slides; Vue fade-in on cards, short; no parallax (g) | cross-fade 1.2s; reveal-up 16px .5s stagger .12s; parallax 8 % added (house rule) |
| Hover | ~0.2s (g, observed) | .2s ease |
