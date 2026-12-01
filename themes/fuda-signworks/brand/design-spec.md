# Fuda Signworks — design spec (stage 1, design director)

Row b44-5 · type landing · business-services · archetype single-column-longform · nav top-bar · font_direction sans · five languages en, zh-TW, ja, fr, de.
Reference: https://www.nomurakougei.co.jp/en/ (Nomura Co., Ltd.). Tokens: brand/reference-tokens.md, brand/ref/scroll-nomura-tokens.json. Captures: brand/ref/scroll-nomura-first.png, -s900, -s1800, -s2700, -s3600, -s5400.
Imagery: **photo** (from stage-a IMAGERY) — documentary, high-key, muted real photographs generated with one STYLE string (below). The reference's pencil-sketch band is secondary and is translated only as pen-line decoration (T2), not as illustrations.

One-line idea: a signage contractor that **reads a building before it draws a panel**. The page is one quiet long conversion page: look at the building → see which sites we sign → see what a survey day is → see the samples → request one survey visit.

---

## 1. Signature techniques (borrowed, visible, not softened)

### T1 — Three abutting square tiles flush to both viewport edges at stepped offsets
- Source: Nomura "Achievements" section, https://www.nomurakougei.co.jp/en/ (ref/scroll-nomura-s2700.png).
- How the reference looks: three 480×480 (1:1) photographs touching each other with no gap, left tile edge = viewport left edge, right tile edge = viewport right edge; tiles sit at vertical offsets 0 / +44 px / −50 px (left top at 171 px, middle at 215 px, right at 121 px in the capture); r0; caption bottom-left (small category 13 px + title ~20 px, white) and a 24 px thin arrow bottom-right; pill "see the list" button centred below.
- Ours (home block 3 "Sites we sign"): three tiles — Hospital (P08), School (P09), Retail yard (P10). Each tile width = `calc(100vw / 3)`, aspect 1:1, gap 0, r0, **no container max-width** (alignfull). Offsets with `margin-top` (NOT transform, so sp-reveal transform does not fight it): tile 1 `margin-top:50px`, tile 2 `margin-top:94px` (+44), tile 3 `margin-top:0` (−50). Caption block: left 30px, bottom 40px; category 0.8125rem w400 letter-spacing .04em; title 1.25rem w500; colour #FFFFFF over a bottom scrim `linear-gradient(to top, rgba(25,26,24,.48) 0, rgba(25,26,24,0) 45%)`. Arrow: inline SVG 24×24, 1.25px stroke, white, right 30px bottom 44px. Below: pill button "See all signed sites" centred, 200×36, r999, background #6B6458 at 0.92, white, trailing arrow.
- Must not be softened: flush to both edges (no side padding), zero gap, stepped offsets visible (≥44px), square crop at ≥782px, caption/arrow positions. Mobile (<782px): stack 1 column full-bleed, aspect 4:3, offsets 0, captions stay bottom-left (inside the tile, no absolute label outside the image).
- Inner pages: Sites (case tiles, one row per case), Services (three sign families: directory plates / exterior fascia / tactile room signs — P12, P17, P18), About (workshop row P16, P11, P13), Survey visit (three survey moments P02, P04, P07).

### T2 — Hand-drawn pen ellipse round one word + pen swoosh under section words
- Source: Nomura "Inspiring" and "Achievements" titles (ref/scroll-nomura-s1800.png, -s2700.png).
- How the reference looks: one display word enclosed by a loose, slightly tilted hand-drawn ellipse (~250×80 around a 60px word, 1.5px ink line, open overlap at the join); section words (~32 px, w400, sentence case) underlined by a pen swoosh ~230×14 px, 1.5 px, ink, starting ~18 px left of the word; a small curved pen flourish above-left of some sections.
- Ours: inline SVG (in block markup, not CSS `content:`), stroke `#191A18`, 1.5px, `fill:none`, `stroke-linecap:round`, `vector-effect:non-scaling-stroke`.
  - Ellipse: round the word **"read"** in the hero H1; SVG positioned inside an inline-block `span.fuda-circle` (position:relative, the SVG absolutely positioned *inside that span*, inset −18% −12%, rotate −4deg). It is part of the word, never a floating label — safe at 390px.
  - Swoosh: under every section word (Approach, Sites, Survey day, Samples, The visit, Request, Notes) — SVG 230×14 (scale to word width + 18px), margin-top 4px, offset left −18px.
  - Flourish: one small curved stroke 80×40 above-left of "Sites" and "Samples" only.
- Draw-in: hero ellipse draws once on load: `stroke-dasharray/stroke-dashoffset` 1.2s `cubic-bezier(.23,1,.32,1)`, delay .4s; reduced-motion and editor = drawn. Swooshes static.
- Must not be softened: ink colour (not grey #D9D5CC), 1.5px (not hairline 1px), visibly hand-drawn irregular path (not a CSS border/underline).
- Inner pages: every inner page H1 has one circled word (About "who", Survey "day", Sites "where", Services "what", Team "hands", Process "order", Contact "visit", Newsletter "diary"); every section word on inner pages has the swoosh.

### T3 — Translucent header slab inset 10px + caption strip with growing 1px progress line
- Source: Nomura header and hero foot (ref/scroll-nomura-first.png).
- How the reference looks: fixed header 90px tall, a translucent slab inset 10px from top/left/right, r ~4px, hairline dividers between nav groups; hero foot: "Headline News · date" label, title ~28px, 1px track with a growing white segment bottom-left; prev / pause / next arrows bottom-right; vertical "SCROLL" with 1px line.
- Ours:
  - Header slab (sitewide): `position:sticky; top:10px; margin:10px 10px 0;` height 80px (ref 90 scaled to our lighter page), background `rgba(244,242,238,.82)` + `backdrop-filter: blur(12px)`, r4, 1px border `rgba(25,26,24,.06)`. Left: wordmark text "Fuda Signworks" (Hanken Grotesk 1.125rem w600). Centre-right: anchor menu 0.875rem (Sites · Survey day · Samples · The visit · Notes), 1px vertical hairline #D9D5CC, then language switcher, then one pill link "Request a survey" (#6B6458, white, r999, 36px tall). Exactly one top menu.
  - Hero caption strip (home, inside the inset card under the photo): label "Survey note" 0.75rem uppercase-free + date (2026-11-18 style) + title 1.375rem w500 changing with each photo moment; under it a 1px track `#D9D5CC` 100% width with a `#191A18` segment that grows 0→100% over 6s linear per moment; right end: pause button + three pager dots (8px, 1px ink border; active filled).
  - Inner pages: same strip (static full line, no cross-fade) under the inset-card page hero photo, label = page group ("Survey", "Sites"…).
- Must not be softened: slab must read as a separate translucent plate with 10px air on three sides (not a flat full-width bar); the progress line must be visible and moving on home.

Inner-page continuation summary (≥4): About (T1, T2, T3), Survey visit (T1, T2, T3), Sites (T1, T2, T3), Services & prices (T1, T2, T3), Team (T2, T3), Process (T2, T3), Contact (T2, T3), Newsletter (T2, T3).

---

## 2. Key visual concept

**(1) Reference first screen.** Nomura opens on a full-bleed, grey-teal dimmed photograph of a quiet office corridor: a blurred figure walks past a slim directory pylon, benches and glass partitions. The story is "spaces designed so people are guided and feel at ease" — the space itself is the hero, people are just passing through it. Signature motion: a slow Swiper cross-fade between project photographs with a 1px progress line growing along the bottom-left, a headline caption (label · date · project title) updating with each slide, and prev / pause / next controls bottom-right, all under a translucent slab header.

**(2) Our translation.** Same scene type (a quiet interior where wayfinding happens), same image type (documentary photograph, muted, a person caught in the act of reading the space), same motion (slow cross-fade between three moments + growing progress line + caption change + pause). Industry swap: a Fuda fabricator stands in a hospital corridor holding a directory plate against a printed floor plan, checking sightlines before anything is drawn. The three cross-fade moments tell one survey day: (a) plate held against the plan in the corridor, (b) a tape measure at a corridor junction where a sign will hang, (c) a tray of sample fixings set on the plan. The hero composition is converted to the row's **inset-card / beside-photo / card-row** (photo in a card on the right, text beside it on the left, three cards underneath) — the scene and motion are kept, only the frame changes.

**(3) KV checklist (all visible in the home first screen at 1440×900 and present at 390px).**

| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Translucent header slab inset 10px | Pale slab `rgba(244,242,238,.82)`, blur 12px, anchor menu + one "Request a survey" pill | top, inset 10px, 80px tall | static (sticky) | — |
| 2 | Full-bleed dimmed corridor photo with a figure | Inset-card photo: fabricator holding a hospital directory plate against a printed plan in a corridor | right 56% of content width, 5:4, r4 | 3-moment cross-fade, 1.2s fade, 6s hold | P01 (then P02, P03) |
| 3 | Headline news strip + 1px progress line | Caption strip "Survey note · date · moment title" + 1px track, ink segment grows | foot of the inset card | line 0→100% in 6s linear, caption swaps with photo | — |
| 4 | Pen ellipse round one word ("Inspiring") | Pencil ellipse round "read" in H1 | left text column, H1 line 1 | draws in once, 1.2s | — |
| 5 | Prev / pause / next controls | Pause button + three pager dots | card foot, right | click pauses/resumes; dots jump | — |
| 6 | (row hero_footer) news strip foot | Three cards: Survey day / Sample tray / Request — thumbnail + label + one line + arrow | full content width under hero | none (no reveal in first screen) | P04, P05, P06 |

Cross-fade implementation note: three stacked `figure`s in the card, CSS keyframes on opacity only (18s cycle, each 6s, fade 1.2s ease-in-out), a tiny theme script for the pause button / dots (click handlers only, no scroll listeners). `?sp-static`, reduced motion and editor: show P01 only, line full, caption 1. The first photo must be visible without JS.

---

## 3. First-screen composition

**hero_composition: inset-card · hero_text: beside-photo · hero_footer: card-row · hero_fingerprint: inset-card/beside-photo/card-row**

- **inset-card**: the photo is NOT full-bleed. It sits in a card (`#F4F2EE` background, 10px padding, r4) inside the 1360px content width, right column, width 56%, photo aspect 5:4 (≈ 740×592 at 1440), `object-fit:cover`, focal point on hands + plate. The caption strip (T3) is inside the card under the photo (padding 16px 6px 6px). White page ground shows on all sides of the card.
- **beside-photo**: text column on the left, 40% width, vertically centred to the photo, gap 4% between. Contents top→bottom: eyebrow "Wayfinding and exterior signage · Linmouth" (0.8125rem, #6B6458); H1 "We **read** the building before we draw a sign." (4.5rem / lh 1.04 / w500 / ls −0.02em, 3 lines at 1440); lead 1.125rem lh 1.7 max 30ch ("A half-day survey visit — entrances, corridors, sightlines and fixings — before any panel is drawn."); pill button "Request a site survey →" (#6B6458, white, 48px tall, r999) + text link "What a visit includes" (underlined 1px). No text on the photo.
- **card-row**: under hero, 40px below the card, full content width, 3 equal cards (gap 10px), each 120px tall: white, 1px #D9D5CC border, r4; left 96×96 square thumbnail (r2), right label (0.75rem #6B6458) + title (1.0625rem w500) + one line (0.875rem); 16px arrow bottom-right. Cards link to anchors #survey-day, #samples, #request. Their top edge must be inside 900px at 1440×900 (target y ≈ 760).
- Vertical budget at 1440×900: slab 90 (incl. inset) + 24 gap + card 592+64 caption ≈ 680 → card row starts ≈ 800, at least 100px visible. If the viewport is shorter, the photo height is `min(592px, 62vh)`.
- 390px: single column — eyebrow, H1 (2.75rem), lead, button, then card (photo 4:3 full content width, 20px side margin), caption strip, then the 3 cards stacked (thumbnail 72px). No vertical text, no absolutely positioned labels except the circle SVG inside its word span; no overlap.
- Saturated share (scripts/check-first-screen.py) ≤ 15%, target < 8%: only the pill buttons (#6B6458) and photo colour; photos muted.

---

## 4. Home blocks and order

| # | Block (anchor) | Purpose | Layout | Images | Copy |
|---|---|---|---|---|---|
| 0 | Header slab | anchor nav + the one CTA | T3 slab | — | 6 links |
| 1 | Hero (top) | KV, promise, CTA | inset-card / beside-photo / card-row | P01 P02 P03 (cross-fade), P04 P05 P06 (cards) | H1 + 22-word lead |
| 2 | Approach (#approach) | why survey first | narrow reading column 640px centred; section word + swoosh; paragraphs 1–2, then photo P07 3:2 at 880px wide, then paragraph 3 | P07 | 3 paragraphs, 55–70 words each (≈190 words) |
| 3 | Sites we sign (#sites) | proof by building type | T1 three flush stepped tiles, section padding-top 187px (ref token) | P08 P09 P10 | section word + 1 line + 3 captions |
| 4 | A survey day (#survey-day) | what the visit is, hour by hour (brand "day/routine") | 2 columns 4/8: left word + 40-word para; right 6 hairline rows `time | what we do | what you get` (1px #D9D5CC rows, not a table on mobile) | — | 6 rows × ~15 words |
| 5 | Samples (#samples) | fixings arrive as samples first | 2-up gallery (P11, P12, 5:4, gap 10px, content width, captions below 0.8125rem), then full-width parallax band P13 (min-height 72vh) with a white foreground card bottom-left | P11 P12 P13 | 2 captions + card 30 words |
| 6 | The visit (#visit) | what a visit includes | two-column hairline checklist (8 items, each with a 16px pen tick SVG), right-aligned "Visit fee" line | — | 8 × 10 words |
| 7 | Request (#request) | the single CTA | content-width panel #6B6458, r4, padding 72px; left H2 + 2 lines; right 3 facts (fee, days, reply time) + white pill to /contact/ | — | ≈45 words |
| 8 | Notes (#notes) | 2 latest posts | 2 cards, image 3:2 top, date + title + 20-word excerpt | P14 P15 | — |
| 9 | Survey diary (#diary) | newsletter / waitlist slot | #F4F2EE band, left text, right `shippress_form_slot` newsletter (email + submit) | — | 30 words + notice |
| 10 | Footer | address, hours, legal | ink #191A18, 4 columns at ≥782, stacked mobile | — | — |

Home photo positions: 15 (P01–P15) ≥ 8. Home English words ≥ 250 (≈ 480 planned), three narrative paragraphs in block 2 (each ≥ 20 words). The one CTA ("Request a site survey") is repeated in header, hero, block 7.

Approach copy direction (final in brand.md): ¶1 a sign fails when it is drawn from a plan alone — people arrive from a car park, not from the plan's north arrow; ¶2 we walk the building on the day you use it, photograph sightlines at eye height (1.5 m) and wheelchair height (1.1 m), and test fixings on your real walls; ¶3 only then do we draw: a plan set, a sample tray and a price you can hold us to.

### Comparison with recent homes

| Theme | Order | Ours differs because |
|---|---|---|
| Arata | strip+header → seam hero → navy cards → sticky-media narrative → rate band+docked card → rooms → reserve → stories → notes → letter band | no sticky media, no dark band, no rate band; narrative is a narrow text column |
| Kasan | hero strip → tint band+card → 4 cards → numbers+map → parallax band → 4 cols → fees card → notes → apply panel | no tint band+card, no 4-col grid, no numbers/map; parallax follows a 2-up gallery, not cards |
| Keikan | split hero+strip → 720 column → note card+grid → parallax band → who rows → stories scroll → process strip → fees table → notes → request band | no process strip, no fees table on home, no scroll row; tiles are flush stepped squares |
| Moku | panel+photos hero → narrative → arc band tiles → offset photo → spec table → process → audience → price → journal → visit band | no spec table, no arc band; hero is inset-card with cross-fade + card row |
| Fuda | inset-card hero → reading column → flush stepped tiles → survey-day rows → 2-up + parallax → checklist → request panel → notes → diary form | unique: T1 flush stepped tiles, day-hour rows, single CTA panel |

---

## 5. Inner pages (landing track: footer + header pill reach them)

| Page | Slug | Key content | Signature |
|---|---|---|---|
| About | /about/ | founded 2009 by Mara Okonjo; why survey-first; workshop on Coldwell Street; T1 row P16 P11 P13; values in 3 paragraphs | T1 T2 T3 |
| Survey visit | /survey-visit/ | the half-day visit in detail; the six hour rows; what you receive (photo log, sightline plan, fixing notes); T1 row P02 P04 P07; fee €480 | T1 T2 T3 |
| Sites | /sites/ | 3 case stories (below), each: T1 tile row + 120-word story + facts line | T1 T2 T3 |
| Services & prices | /services/ | 3 sign families T1 row P12 P17 P18; full price list (6 items) | T1 T2 T3 |
| Team | /team/ | group photo P16 (inset-card) + 7 people as hairline rows (name / role / one line) — no portrait grid | T2 T3 |
| Process | /process/ | 5 stages as numbered hairline rows with 40 words each (not a grid, not a vertical timeline) | T2 T3 |
| Contact | /contact/ | `shippress_form_slot` contact + mailto fallback; address, hours, map-free directions text | T2 T3 |
| Newsletter | /newsletter/ | "Survey diary" waitlist page with `shippress_form_slot` newsletter | T2 T3 |
| Notes | /notes/ | posts list (role `posts`, empty content) | T3 |
| Privacy / Terms / Thanks | /privacy/ /terms/ /thanks/ | plain legal text, thanks page after mailto | slab only |

Posts (3, with category + tags): "Reading a corridor at 1.5 metres" (P14), "Why we bring a sample tray" (P15), "Tactile signs that survive cleaning" (P18). Categories: Field notes, Workshop. Tags: survey, fixings, accessibility.

---

## 6. Fixed facts (identical on home, inner pages, five languages)

- Name Fuda Signworks; founded 2009; workshop Unit 4, 22 Coldwell Street, Linmouth (fictional); email studio@fudasignworks.example; phone +00 20 7946 0412.
- Hours: workshop Mon–Fri 08:00–17:30; survey visits Tue–Thu, 08:30 start; replies within 2 working days.
- People (7): Mara Okonjo — founder, survey lead; Tomas Reyes — fabrication lead; Ines Halvorsen — wayfinding designer; Daniel Achterberg — installation lead; Priya Nandakumar — project coordinator; Lucas Ferreira — metal finishing; Hana Kowalska — tactile and accessible signage.
- Prices (6, EUR, excl. VAT): Site survey visit (half day, up to 3 floors) €480 — credited against fabrication; Wayfinding plan set from €1,200; Directory plate from €320 each; Tactile room sign from €95 each; Exterior fascia sign from €2,400; Maintenance visit €220.
- Cases (3): Linmouth General Hospital east wing — 6 floors, 212 signs, 2024; Northfield Primary School — 48 signs, 2023; Coldwell Retail Yard — 9 pylons and fascias, 2025.
- Process (5): Survey → Plan set → Sample tray → Fabrication → Installation.
- Survey day rows: 08:30 arrive at your main entrance · 09:00 walk every arrival route · 10:30 sightline photos at 1.5 m and 1.1 m · 12:00 test fixings on real walls · 14:00 mark up the plan with you · 16:00 debrief and next steps.
- Visit checklist (8): arrival routes walked; sightline photo log; wall and substrate notes; fixing tests; lighting check at signs; accessibility heights; marked-up plan; written next-step price.

---

## 7. Colour

| Role | Hex | Share | Source token |
|---|---|---|---|
| Ground | #FFFFFF | ~65% | ref (a) ground #FFFFFF ~70% |
| Ground 2 (card, slab, diary band) | #F4F2EE | ~20% | ref slab translucency over light; warm-shifted to row palette |
| Ink | #191A18 | text, pen lines, footer | ref (a) text #191A18 (exact) |
| Main Susutake (soot bamboo) | #6B6458 | ~10% pills, request panel | row palette hex; replaces ref slate button #505A60 (same lightness, ±5%) — reason: row's brown family and avoids the slate/navy of recent themes |
| Accent muted teal | #3F6F70 | ~2% focus, links hover, success | ref photo haze grey-teal #7C8B93 deepened for AA contrast |
| Line | #D9D5CC | hairlines, track | ref hairline dividers |
| Haze (caption label, dimmed text) | #7C8B93 | <2% | ref hero haze |

First-screen saturated share ≤ 15% (gate), target < 8% (ref measured < 8%). Text contrast: ink on white 17:1; white on #6B6458 5.9:1.

## 8. Type (font_direction: sans)

- Latin headings: **Hanken Grotesk** (400/500/600). Latin body: **Instrument Sans** (400/500). Both sans; no serif anywhere.
- CJK: zh-TW headings `"Hanken Grotesk", "Noto Sans TC", system-ui, sans-serif`; ja headings `"Hanken Grotesk", "Noto Sans JP", system-ui, sans-serif`. Body zh-TW `"Instrument Sans", "PingFang TC", "Microsoft JhengHei", system-ui, sans-serif` (no bundled zh/ja family in body, per repo gate); body ja `"Instrument Sans", "Hiragino Sans", "Yu Gothic", system-ui, sans-serif`. Noto Sans TC / JP (Gothic, hei) only — never Noto Serif.
- Loading: theme.json `fontFamilies` + `fontFace` for all four families (Latin woff2 + zh-TW and ja subset woff2 via the Hokuto/Hada workaround); editor and front end identical; inc/editor-lang.php copied if any `:lang(` rule exists.
- Scale (ref token in brackets): H1 `clamp(2.75rem, 5.2vw, 4.5rem)` w500 lh1.04 ls −0.02em (largest ≥ 4.25rem ✔; ref shows ~60px display word); section word 2rem w400 lh1.2 sentence case [ref ~32px w400]; H2 1.25rem w400 lh1.5 [ref 19.5px w400]; H3 1rem w500 [ref 14px w500, scaled up 1 step for 16px body]; body 1rem lh1.75 [ref 13px lh ~1.7; enlarged for legibility]; nav 0.875rem [ref 13px]; caption 0.8125rem. CJK sizes ×0.75 for display, body lh 1.85; fr/de `hyphens:auto`.

## 9. Spacing, radius, decoration, motion (tokens)

- Section padding 110px top / 110px bottom (6.875rem) [ref (c)]; 187px before T1 Sites [ref (c)]; mobile 72px.
- Content width 1360px; reading column 640px; header slab inset 10px, height 80px [ref 90px fixed, inset 10].
- Radius: slab 4px [ref ~4], cards/panel 4px, tiles 0 [ref r0], buttons 999px with trailing arrow [ref pill]. No shadows.
- Decoration: pen ellipse, swoosh 230×14 1.5px ink, flourish 80×40 [ref (f)]; hairlines 1px #D9D5CC [ref (d)]; vertical "Scroll" label is **not** used (mobile overlap risk) — the progress line carries that role.
- Motion: hero cross-fade 1.2s ease-in-out, 6s hold, line linear [ref (g) Swiper]; reveals 0.8s `cubic-bezier(.23,1,.32,1)` 24px [ref ~0.8s ~20px]; stagger 0.12s [ref ~0.15s]; pill arrow hover `translateX(4px)` 0.3s [ref (g)].

## 10. Scroll effects (sp-scroll, max 3 types)

| Effect | Class | Where | Source / trigger / time / easing |
|---|---|---|---|
| Section rise | `sp-reveal sp-reveal--up` | section word + swoosh heads of blocks 2,3,4,5,6,8; survey-day rows; checklist columns | Nomura section fade/rise, IntersectionObserver, ~0.8s, ~20px, ease-out → sp default 0.8s `cubic-bezier(.23,1,.32,1)`, `--sp-dist:24px` |
| Tile stagger | `sp-stagger` on T1 tile parent, each tile `sp-reveal sp-reveal--up` | block 3 (and T1 rows on inner pages) | Nomura tiles rise at staggered offsets, ~0.15s step → 0.12s step |
| Parallax | `sp-parallax` | block 5 band (below) | see §11 |

Not on: hero (no reveal), request panel CTA button, diary form, price table, legal text. Tile offsets via margin-top so reveal transform never conflicts.

## 11. Parallax (required)

- Block: home block 5 "Samples" — full-width band (alignfull), `min-height:72vh` desktop, `60vh` mobile, `overflow:clip`.
- Moving layer: Cover background image **P13** (wide workshop bench, sample fixings and plates laid out in rows, soft window light).
- Foreground (static, not in the moving layer): white card bottom-left (left 6vw, bottom 64px, max 420px, padding 32px, r4) — section word "Samples" with swoosh + 30-word line "Every fixing we propose arrives on a tray first, so you can hold it against your own wall before a single sign is made." + text link "How a visit works".
- Speed: `--sp-par: 9%` desktop; `@media (max-width:781px){ --sp-par: 6% }` (kept on mobile, smaller).
- Reference counterpart: Nomura's photo-led depth — the dimmed full-bleed corridor sliding under a fixed translucent slab; our band gives the same "photo moves under a still plate" feeling. Must pass check-parallax.mjs (≥6px, 0 in reduced motion).
- Inner pages: no further parallax required; at most one parallax per page.

## 12. Responsive rules

- 390px first screen: no vertical text, no absolutely positioned labels overlapping text (only the circle SVG inside its own word span); H1 2.75rem; no horizontal overflow.
- Price table (Services): at ≥782px the table is full content width (1360 max), price column `white-space:nowrap; text-align:right; min-width:9rem`, never clipped at 800 and 1280. <782px: every table/rows block becomes stacked label/value cards (`display:block` rows, price under item name).
- Survey-day rows and checklist: <782px stack time above text.
- T1 tiles: ≥782px three across flush with offsets; <782px stacked 4:3, offsets 0.
- Header slab <782px: wordmark + hamburger toggle (core navigation overlay) + request pill hidden in overlay; slab inset kept 10px.

## 13. Images (15 + 3 inner = 18, all unique, ≤300 KB, ≤2000px, 0 cut-outs)

STYLE (one string for all): `documentary architectural photograph, high-key natural daylight, muted grey-teal and warm grey palette, quiet modern interiors and workshops, soft shadows, shallow depth of field, real people of diverse backgrounds caught mid-task and never posing, 35mm lens at eye height, clean contemporary international setting, no text, no letters, no logos, no brand marks, no signage lettering, blank sign plates`

| ID | Subject / composition | Use | Home |
|---|---|---|---|
| P01 | Fabricator (woman, 40s) in a quiet hospital corridor holding a blank directory plate against a printed floor plan, 3/4 back view, corridor receding | Home hero moment 1 | ★ |
| P02 | Hands with a tape measure on a corridor wall at a junction, plan clipped under arm, corridor blurred | Home hero moment 2; Survey T1 | ★ |
| P03 | Tray of sample stand-offs, brackets and plate edges resting on a printed plan, top-down 45° | Home hero moment 3 | ★ |
| P04 | Surveyor at a building entrance photographing sightlines with a camera, glass doors, morning light | Home card "Survey day"; Survey T1 | ★ |
| P05 | Close-up of colour and finish swatches beside a blank aluminium plate on a workbench | Home card "Sample tray" | ★ |
| P06 | Coordinator at a light desk marking up a plan with pencil, laptop closed, window light | Home card "Request" ; Contact hero | ★ |
| P07 | Wide view of a hospital atrium with a blank directory pylon, people walking past (blur) | Home approach column; Survey T1 | ★ |
| P08 | Hospital corridor with blank hanging and projecting signs, square | Home T1 tile Hospital; Sites case 1 | ★ |
| P09 | School entrance hall, low blank wall signs at child height, square | Home T1 tile School; Sites case 2 | ★ |
| P10 | Retail yard car park at dusk-free daylight with blank pylon and fascia, square | Home T1 tile Retail yard; Sites case 3 | ★ |
| P11 | Close-up of brushed metal fixings in a compartment tray | Home samples 2-up; About T1 | ★ |
| P12 | Fabricator's hands fitting a blank acrylic panel onto stand-offs on a bench | Home samples 2-up; Services T1 | ★ |
| P13 | Wide workshop bench with sample plates and fixings laid in rows, soft window light (landscape 2000×1100) | Home parallax band; About T1 | ★ |
| P14 | Installer at 1.5 m eye level checking a blank wall sign with a level | Home notes; post 1 | ★ |
| P15 | Sample tray held against a painted wall by two hands | Home notes; post 2 | ★ |
| P16 | Small team of five around a workshop table reviewing a plan, candid | About T1; Team hero | |
| P17 | Installers on a low platform lift fitting a blank exterior fascia panel to a building | Services T1; Process hero | |
| P18 | Close-up of a fingertip reading raised tactile dots on a blank room sign | Services T1; post 3 | |

Inner page hero photos (inset-card + static caption strip), chosen so no page repeats an image: About hero P15; Survey visit P14; Sites P07; Services P05; Team P16 (its only photo); Process P17; Contact P06; Newsletter P03; posts use their own featured image.

## 14. Forms (form contract v1 — steps/form-contract-v1 exists)

- Copy pipeline/assets/forms/shippress-forms.php → inc/, CSS + editor JS → assets/, require in functions.php. Dynamic `shippress/form` block only; no static plugin detection, no fake form, no mail backend.
- **Contact page** (/contact/): after the "Request a site survey" intro and before address/hours, `shippress_form_slot( kind=contact, fallback=<buffered literal mailto button> )`. Fallback: pill button "Email a survey request" → `mailto:studio@fudasignworks.example?subject=<forms_contact_subject>` (same class/href as the rest of the site; never a link to /contact/). Recommended CF7/WPForms fields (documented in readme, used when the owner builds the form): name*, organisation, email*, phone, site address*, building type (select: hospital / school / retail / office / other), floors (number), preferred visit day (Tue/Wed/Thu), message*, consent checkbox*.
- **Newsletter page** (/newsletter/, standalone "Survey diary" waitlist): intro 60 words + `shippress_form_slot( kind=newsletter, email=studio@fudasignworks.example, label=forms_email, submit=forms_subscribe, notice=forms_mail_notice, subject=forms_mail_subject )`. Home block 9 uses the same slot. Footer has no form (links to /newsletter/). Priority: MailPoet → MC4WP → explicitly configured CF7/WPForms newsletter form id → native mailto POST with required email field + submit + notice "Opens your email app. Send the request to join the survey diary; you are not subscribed yet."
- Tokens: light (contact page, diary band #F4F2EE): `--sp-form-surface:#FFFFFF; --sp-form-text:#191A18; --sp-form-border:#D9D5CC; --sp-form-accent:#6B6458; --sp-form-on-accent:#FFFFFF; --sp-form-focus:#3F6F70; --sp-form-radius:4px`. Dark (if placed on #6B6458 or #191A18): surface #232421, text #F4F2EE, border #5A5650, accent #F4F2EE, on-accent #191A18, focus #9CC3C3. Focus = 2px outline, offset 2px. Error: text + border #9A3B2E with message below field; success: #3F6F70 text with 1px left rule. Inputs 48px tall, label above 0.875rem w500.
- Five-language copy (en, zh-TW, ja, fr, de, semantic keys in inc/i18n/en.php, `L10N_SEMANTIC=1`): forms_email, forms_subscribe, forms_mail_notice, forms_mail_subject, contact_email (fallback button), forms_contact_subject, field labels above, error/success strings.
- No sp-reveal on any form; no form in the home first screen (diary is block 9).

## 15. Home acceptance checklist

- [ ] First screen 1440×900 = inset-card photo right, text left, three-card row top visible; no full-bleed photo, no text on photo.
- [ ] KV 1–6 all visible; cross-fade P01→P02→P03 with caption swap and growing 1px line in `?sp-motion`; `?sp-static` shows P01, full line.
- [ ] Pen ellipse round "read" drawn in ink 1.5px; swoosh under every section word.
- [ ] Header slab translucent, inset 10px on three sides, one menu, one CTA pill.
- [ ] T1 tiles flush to both viewport edges, 0 gap, 1:1, offsets 0/+44/−50 visible; caption bottom-left, arrow bottom-right.
- [ ] Parallax band P13 moves ≥6px (check-parallax.mjs desktop + mobile), 0 in reduced motion; foreground card static.
- [ ] Reveal only on listed blocks; ≥3 hidden before entry; none in hero/forms/panel; nothing transparent after scrolling to the end.
- [ ] ≥ 8 images (15 planned), all distinct; ≥ 250 English words, 3 narrative paragraphs.
- [ ] Facts identical to §6 (€480 survey, Tue–Thu, 2 working days).
- [ ] First-screen saturation ≤ 15%; largest type 4.5rem; Hanken Grotesk / Instrument Sans in editor and front end.
- [ ] 390px: no overflow, no overlapping labels, tiles stacked, rows stacked; auto-gates pass.
- [ ] Diary newsletter slot renders email + submit without plugins and shows the mailto notice.

## 16. Similarity targets (≈80%)

| Dimension | Reference value | Fuda value |
|---|---|---|
| Ground / ink | #FFFFFF ~70% / #191A18 | #FFFFFF ~65% + #F4F2EE ~20% / #191A18 |
| Main button colour | slate ~#505A60 pill | #6B6458 pill (same lightness ±5%, row palette) |
| Accent | grey-teal haze ~#7C8B93 in photos | #7C8B93 captions, #3F6F70 focus/hover |
| First-screen saturation | < 8% | < 8% (gate ≤ 15%) |
| Header | fixed 90px translucent slab inset 10px r~4 | sticky 80px translucent slab inset 10px r4 |
| Hero image | full-bleed dimmed corridor, cross-fade + 1px progress line | inset-card corridor photo (row composition), cross-fade + 1px progress line |
| Tiles | 3 × 1:1 flush, 0/+44/−50, r0, caption BL, arrow BR | identical geometry |
| Decoration | pen ellipse, swoosh 230×14 1.5px, flourish | same, own SVG paths |
| Section word | ~32px w400 sentence case | 2rem w400 sentence case |
| H2 / H3 / body | 19.5px w400 / 14px w500 / 13px lh1.7 | 1.25rem w400 / 1rem w500 / 1rem lh1.75 |
| Section padding | 110px (187px before tiles) | 110px (187px before tiles) |
| Buttons | r999 pill + trailing arrow, arrow nudge | same |
| Motion | fade/rise ~0.8s ~20px, stagger ~0.15s, Swiper fade | 0.8s 24px, stagger 0.12s, CSS fade 1.2s |
| Shadows | none (dialog only) | none |
| Imagery | real photography of interiors, people blurred | documentary photos, people mid-task |

Photos, copy, wordmark and SVG paths are our own; nothing is copied from the reference.
