# Design spec — Mitsuba Cargo (mitsuba-cargo) — stage 1
Row b44-6 · type landing (landing-longform) · nav split · Imagery: **photo** (high-key real photography) · font_direction: **sans** · 5 languages en, zh-TW, ja, fr, de.
Reference: https://www.giant-bicycles.com/tw (Giant, Taiwan). Tokens: `brand/reference-tokens.md` (cited below as `tok(a)…tok(g)`). Captures: `brand/ref/giant-tw-*.png`.
Similarity target ~80% on colour relation, image presentation, motion, decoration and layout rhythm. Photos and copy are our own; no Giant images, text, logo or wordmark.

---
## 1. Signature techniques (borrow visibly, do not soften)

### T1 — Heavy headline + caps sub-line + single pill, beside a moving-subject photograph
- Source: Giant first screen (giant-tw-0.png). Giant: full-bleed dimmed photo of a rider at speed, 80px/800 white headline left at y≈260–335, ~34px caps sub-line under it, one white pill (radius 37.5px, 90×48) under that.
- Ours (home hero, see §3): same headline / caps line / pill stack and same weight contrast (800 vs 400 body), but the stack sits in a **column beside** a framed 2.3:1 strip window (hero_text = beside-photo), not over the photo.
- Shape/ratio: column 34% wide (left), window 62% (right), 4% gap. Headline Outfit 800, `clamp(3.25rem, 6.2vw, 5.5rem)` / lh 1.0 / tracking -0.02em (tok(b) H1 80px/800/lh 80px → 88px max). Caps line Outfit 700 1.375rem tracking .06em uppercase (tok(b) 34px caps, scaled down because it lives in a 34% column). Pill under it.
- Must not be softened: the headline must be the heaviest weight on the page (800) and ≥5rem at 1440; ink #1E2926 on white (contrast ≈15:1). Never a light/thin weight, never grey headline.
- Inner pages: every inner page header (About, The bike, Reserve, Journal/news, Newsletter, Contact) uses the same stack — 800 headline left, caps sub-line, one pill — beside a smaller strip window (2.3:1, 50% wide) or, on text pages (privacy/terms/thanks), the stack alone left-aligned at 3.5rem.

### T2 — Outlined product cards (3:2 photo, eyebrow tag, heavy name, grey figure, right "More →")
- Source: Giant product cards (giant-tw-900.png): 3 across, 425px wide, 30px gutter, 1px #D9D9D9 border, radius 0, no shadow, image 393×262 on top, name 20px/600, price 20px/600 #58626E, "learn more →" bottom-right 14px.
- Ours (home §B "The first run", 3 run cards: Load / Range / Reserved for): identical anatomy. Border 1px #D9DFDD, radius 0, no shadow, inner padding 21px (1.3125rem), image 3:2 full card width minus padding, eyebrow "FIRST RUN" 0.75rem/700 tracking .12em #4E615C, name Outfit 1.25rem/700 #1E2926, figure line Outfit 1.25rem/600 #58626E (Giant price grey, kept), link "More →" 0.875rem right-aligned at card foot (margin-top:auto; cards equal height).
- Must not be softened: square corners, visible 1px border, the grey figure line in the same size as the name, the arrow link bottom-right. No shadows, no rounded cards, no tinted card fill.
- Inner pages: The bike (spec cards: frame, motor, battery, box — 4 across at 1280, same anatomy), Journal/news archive (post cards same anatomy: category eyebrow, title, date in grey line, "Read →"), Reserve (three run allocations cards: Grocers / Bakers / Florists & makers), About (people cards are NOT a 4-person grid — use 3 cards: the workshop, the test shops, the frame partner).

### T3 — Full-bleed photo bands, heavy headline bottom-left over a dim scrim, pill under it
- Source: Giant banner bands (giant-tw-1800.png, giant-tw-3600.png): full-bleed, 742px tall, dark scrim, 80px/800 headline at left x=45, caps sub-line, white pill.
- Ours (home §C and §F): two full-bleed bands, height `min(742px, 82vh)` (tok(c) 742px), photo with scrim `linear-gradient(to top, rgba(30,41,38,.55) 0%, rgba(30,41,38,.15) 55%, rgba(30,41,38,0) 100%)`, headline Outfit 800 `clamp(2.75rem, 5.5vw, 5rem)` white bottom-left (inset 45px desktop / 20px mobile, bottom 64px), caps sub-line 1.125rem/700 white, white pill with #36443F label (Giant: white pill, navy label). `sp-parallax --sp-par:8%` on the band (Giant bands are static — parallax is our mandatory addition).
- Must not be softened: the band is truly full-bleed (alignfull, no inset, no radius), headline is the same 800 weight and ≥4.25rem at 1440, text left-bottom, not centred.
- Inner pages: About (one band "Built in a port-town workshop"), The bike (one band "Box first"), Reserve (one band "Forty bikes, one queue" short 520px), Newsletter (band 520px above the form).

### T4 (support) — Pill label slide
- Giant `motion-track-slides`: two spans; on hover label translates up 100% and a duplicate comes in from below, ~0.3s ease. Ours: every "Reserve a bike" pill (only CTA wording site-wide) uses two stacked spans inside `overflow:hidden`; `transition: transform .3s ease`; reduced-motion → no slide, only colour change. CSS only (no scroll listener). Pill: radius 37.5px (tok(d)), padding 12px 28px, min-height 48px, Outfit 700 0.9375rem; fill #4E615C label #FFFFFF on light ground; on photo bands fill #FFFFFF label #36443F; hover fill #36443F.

---
## 2. Key visual concept

**(1) Reference first screen.** Giant TW opens on a full-bleed, slightly dimmed photograph of a road racer riding toward the camera at 3/4 front on an empty grandstand track, subject in the right half; a heavy two-word headline ("real speed") with a caps product line and one white pill on the left; product cards peek under the fold. Story: a new model launch — speed made real, one clear action. Signature motion: caption fades in on load (AOS, 0.4s ease); pill label slides on hover; no parallax.

**(2) Our translation.** Same scene type (a real photograph of a bike in use, subject moving/working at right, launch story, one action), same composition logic (heavy headline + caps line + pill on the left, subject right, things peeking at the foot), translated into neighbourhood shop deliveries: **at 7 a.m. at a kerb, a grocer slides a crate of greens into the front box of a slate-green electric cargo bike, the roller shutter of the shop half open behind, pale asphalt, soft daylight.** Story: "the first production run — forty bikes, reserved for shops". The photo is framed in a wide strip window (not full-bleed, per hero composition); Giant's "cards peeking under the fold" becomes the docked booking bar. Motion: caption fade 0.4s ease on load (plain CSS keyframe, not sp-reveal), photo settle scale 1.04→1 over 1.6s `cubic-bezier(.23,1,.32,1)`, pill label slide on hover.

**(3) KV checklist** (all on the home first screen at 1440×900, all visible)
| # | Reference element | Our correspondent | Position | Motion | Image used |
|---|---|---|---|---|---|
| 1 | Full-bleed dimmed photo of rider on track | Framed strip window, 2.3:1, 1px #D9DFDD hairline + 12px white mat, high-key kerb scene | right 62% of content width, top y≈112, height ≈ 360–380px at 1440 | settle scale 1.04→1, 1.6s on load | `hero-kerb-load.webp` |
| 2 | Rider in motion, 3/4 front, mid-right | Grocer lifting a crate half into the front box, bike 3/4 front, subject x 55–90% of frame | inside window, right portion | none (photo) | `hero-kerb-load.webp` |
| 3 | 80px heavy white headline left | Outfit 800 headline "Forty bikes. One kerb." in ink #1E2926, 2 lines, ≥5rem at 1440 | left column (34%), vertically centred to window | fade-in 0.4s ease, delay 0 | — |
| 4 | Caps sub-line | "THE FIRST PRODUCTION RUN" Outfit 700 1.375rem caps, #4E615C | under headline, 16px gap | same fade, delay .08s | — |
| 5 | White pill CTA | Slate-green pill "Reserve a bike" (+ text link "See the load →") | under caps line, 32px gap | label slide on hover 0.3s | — |
| 6 | Product cards peeking under fold | Booking bar docked to the window foot: 3 cells (Run size 40 · From €4,900 · Deliveries from May 2027) + pill | full content width, directly under window, y≈ 560–650 | none | — |
Shutter half-open behind the grocer must be visible in the photo (part of the story). Regenerate if the shutter is missing.

---
## 3. Hero (first-screen) composition

**hero_composition: strip · hero_text: beside-photo · hero_footer: booking-bar · hero_fingerprint: strip/beside-photo/booking-bar**

- **strip**: a wide horizontal photo window (2.3:1, object-fit cover, focal point 70% 55%) inset inside the content box (45px side inset at 1440 = tok(c) container inset), not full-bleed, not full-height. White page ground around it; 12px white mat + 1px #D9DFDD hairline (the "framed-window" hero class). Header (64px, tok(d)) sits above on white, not over the photo.
- **beside-photo**: the T1 text stack occupies the left 34% column; the window occupies the right 62%. No text overlaps the photo at any width. Columns block (`core/columns`, not absolute positioning), vertical-align centre.
- **booking-bar**: a single full-content-width bar directly attached under both columns (top border 1px #D9DFDD, background #F3F6F5, height 88px): three cells, each label 0.75rem/700 caps #5B6663 + value Outfit 1.25rem/700 #1E2926 (`Run size` 40 bikes · `From` €4,900 · `Deliveries` from May 2027), right cell = pill "Reserve a bike". Cells divided by 1px #D9DFDD vertical rules. It is information, not a form (no inputs in first screen).
- Section padding: top 48px, bottom 0 (the bar is the section foot). First screen at 1440×900 shows: header, headline column + window, bar, and the top edge of §A text.
- Mobile 390: stack order = caps line, headline (3.25rem, 2–3 lines), lead 1 sentence, pill, then window (full content width, ratio 4:3 crop via a second `object-position` 65% 50%), then the bar as a 2×2 grid (3 cells + pill full width). No vertical text, no absolutely positioned labels, no overlap.
- Forbidden: full-bleed photo with overlaid headline + bottom info strip; centred giant text; table/form/search in first screen.

---
## 4. Home sections (order, anchors: Run · Load · Range · Reserved · Reserve)
| # | Section (anchor) | Purpose | Layout | Photo(s) | Copy |
|---|---|---|---|---|---|
| H | Hero strip + booking bar | launch + one action | §3 | 1 `hero-kerb-load` | headline 4 words, caps line, lead 1 sentence (~20 words) |
| A | The kerb run (#run) | narrative | 2 columns 5/7: left heading Outfit 700 2.5rem "Deliveries that start at your own kerb"; right 3 paragraphs (each 45–70 words), then a 3:2 photo `street-shutter-morning` at right column width | 1 | ~190 words, 3 paragraphs |
| B | The first run (#load) | T2 run cards | section heading left + "All specs →" link right; 3 outlined cards (Load 120 kg · Range 70 km · Reserved for 40 shops) | 3 `card-box-load`, `card-battery-swap`, `card-shop-row` | each card: eyebrow, name, figure, 1 line, More → |
| C | Band 1 (T3, parallax) | the load | full-bleed band 742px, headline bottom-left "Box first." + caps "120 KG IN A FRONT BOX YOU CAN SEE" + white pill | 1 `band-crates-close` | 2 lines |
| D | Who the run is reserved for (#reserved) | qualification | ruled rows (not cards): 3 rows on white, each row = left label Outfit 700 1.5rem (Grocers · Bakers · Florists & makers), middle 2 sentences, right a 4:3 thumbnail 280px wide; 1px #D9DFDD rules between rows | 3 `row-grocer`, `row-baker`, `row-florist` | ~110 words |
| E | First-run facts (#range) | numbers | 4 figure cells in one row on #F3F6F5 (Range 70 km · Load 120 kg · Charge 3.5 h · Assist 25 km/h), Outfit 800 3rem numbers with `sp-count`, label 0.875rem caps; below, one paragraph (40 words) + the price list (§8) as a full-width table | — | figures + 40 words |
| F | Band 2 (T3, parallax) | the ride back | full-bleed band 620px, headline "Back before opening." + caps "A ROUND TRIP BEFORE 8 A.M." + pill | 1 `band-ride-street` | 2 lines |
| G | Reserve (#reserve) | process + FAQ | left 5/12: "Three steps to a bike" written as 3 short prose paragraphs numbered in Outfit 800 2rem (01/02/03) — not a timeline; right 7/12: FAQ (details/summary, 5 questions) | 1 `reserve-handover` 3:2 above the steps | ~140 words |
| W | Waitlist (newsletter slot) | early access | #F3F6F5 band, left heading + 1 sentence, right `shippress_form_slot` newsletter (email + submit); no reveal | — | 30 words |
| Ft | Footer | | white, hairline top; 4 columns: wordmark+address, pages, legal, hours; one CTA pill | — | |
Home photo positions: hero 1 + A 1 + B 3 + C 1 + D 3 + F 1 + G 1 = **11** (≥8). Home English words ≥ 400 (A 190 + D 110 + G 140 + others).
Primary CTA wording only "Reserve a bike" (hero, bar, bands, footer) → links to #reserve on home and to /reserve/ elsewhere.

### Not the same as recent homes
| Theme | Their order | Difference here |
|---|---|---|
| Kurashi Clinic | head → narrow 3-para column → 5-column vertical-caption strip → first-visit photo + passages → letter band | no narrow single column, no 5-column strip, no vertical captions; ours opens with strip window + bar and 2-col narrative |
| Hama Marine | centred header → product grid hero + logo row → spec mosaic → dated narrative → shelves → medallion band → prices → rows → newsletter | split nav (not centred), no product-grid hero, no mosaic, no medallions; bands are full-bleed T3 headlines |
| Fuda Signworks | hero → 640 column + photo → stepped tiles → … → parallax band → survey rows | no stepped tiles; cards are flat bordered equal tiles; two bands not one |
| Arata Residences | week cards (stagger) → crew-story cards → room rows | no week/crew cards; our cards are product run cards with figures; rows have thumbnails at right |

---
## 5. Inner pages (≥8; landing track)
| Page | Slug | Template/pattern | Key points (T1–T3 continuity) |
|---|---|---|---|
| About | about | page | T1 header beside strip `about-workshop`; story (founded 2024, Harbourside workshop, 3 paragraphs); T2 3 cards (workshop / test shops / frame partner); T3 band `about-bench`; named people list (6, ruled rows with name + role, no photo grid) |
| The bike (specs) | the-bike | page | T1 header beside `bike-side-studio-kerb`; T2 4 spec cards; full-width spec table (stacked on mobile); T3 band `bike-box-detail` |
| Reserve (booking) | reserve | page-reserve | T1 header stack beside strip `waitlist-shutter` is NOT used here — header is text-only T1 stack; T3 short band 520px `waitlist-shutter`; 3 allocation cards (T2) using `card-*`-free text cards (no photos); price table; how the €100 deposit works; `shippress_form_slot` kind contact (booking) + mailto fallback |
| Journal (posts) | journal | posts page (role posts, empty) | T1 heading stack; T2 post cards 3-up |
| Article | (post) | single | T1 header (caps category + 800 title 3.5rem), 3:2 featured image framed with hairline, body 680px |
| Category / Tag | category/tag | archive / tag.html | T1 stack, T2 cards |
| Newsletter (waitlist) | waitlist | page-newsletter | T1 header beside strip `waitlist-shutter`; short T3 band 520px; standalone newsletter slot; what you'll receive (3 ruled rows) |
| Contact | contact | page-contact | T1 header; address, hours, phone; map-free; `shippress_form_slot` contact + mailto fallback |
| Privacy / Terms / Thanks | privacy, terms, thanks | page | T1 stack alone (3.5rem), 720px text column |
T1 on 7 inner pages, T2 on 5, T3 on 3 (≥4 inner pages carry signature techniques).

---
## 6. Colour (source: tok(a); Giant white ground + one photo mass + single tiny saturated accent)
| Role | Hex | Share (home) | Source |
|---|---|---|---|
| Ground | #FFFFFF | ~60% | Giant ground #FFFFFF |
| Tint (bar, facts, waitlist) | #F3F6F5 | ~12% | ours (Giant uses none; cool tint keeps the quiet) |
| Ink | #1E2926 | text | Giant #222222 shifted to green-black (row hex, palette Aonibi) |
| Secondary text / figure grey | #58626E | small | Giant price grey, kept exactly |
| Muted label | #5B6663 | small | ours |
| Main slate-green (Aonibi) | #4E615C | ~4% (pill, caps lines, eyebrow) | row hex; replaces Giant navy #06038D — reason: navy reads as a bike-brand identity; quiet green is the row palette and fits kerb/shop |
| Deep | #36443F | hover, pill label on bands | ours |
| Accent | #2F6F5E | <1% (focus ring, link hover) | ours, replaces link blue #316CA0 |
| Hairline | #D9DFDD | borders | Giant #D9D9D9 tinted green |
First-screen saturated share ≤10% (Giant 1.0%; hard cap 15% by `check-first-screen.py`, row note cap 30%). High-key photos keep greens desaturated. theme.json slugs: base, tint, ink, grey, muted, primary, deep, accent, line.

## 7. Type (font_direction **sans**)
- Latin display: **Outfit** (400, 600, 700, 800) · Latin body: **Public Sans** (400, 600, italic 400). Both via theme.json `fontFamilies` + `fontFace` (woff2 in assets/fonts, OFL), same in editor and front.
- Stacks: display `"Outfit", "Noto Sans TC", "Noto Sans JP", system-ui, sans-serif`; body `"Public Sans", system-ui, -apple-system, "Segoe UI", sans-serif`.
- zh-TW: `:root:lang(zh-TW)` display `"Outfit", "Noto Sans TC", sans-serif` (subset woff2 Noto Sans TC 700, Hokuto/Hada substitute method); body `"Public Sans", "PingFang TC", "Microsoft JhengHei", sans-serif` (no bundled zh/ja in body). ja: display `"Outfit", "Noto Sans JP", sans-serif`, body `"Public Sans", "Hiragino Sans", "Yu Gothic", sans-serif`. Gothic (sans) CJK only — no Mincho/serif CJK anywhere. CJK sizes ×0.75 for display, body lh 1.85; fr/de `hyphens:auto`. Copy `shared/inc/editor-lang.php` and require it (style.css uses `:lang(`).
- Scale (theme.json): xs .75rem · sm .875rem · base 1.0625rem (lh 1.75) · md 1.25rem · lg 1.5rem · xl 2.5rem · 2xl 3.5rem · 3xl clamp(2.75rem,5.5vw,5rem) · **hero clamp(3.25rem,6.2vw,5.5rem)** (max 5.5rem ≥4.25rem). Headings Outfit 800 (hero/bands) / 700 (h2-h3), lh 1.0–1.15, tracking -0.02em; caps lines 700 +0.06em; eyebrow .75rem/700 +0.12em.

## 8. Fixed facts (site-wide, all 5 languages identical numbers)
- Mitsuba Cargo, founded 2024; workshop & showroom: 14 Quay Lane, Harbourside (fictional neutral port town). Hours: Tue–Fri 8:00–17:00, Sat 9:00–13:00, closed Sun–Mon. Email hello@mitsubacargo.example, phone +00 20 7000 4140.
- First run: **40 bikes**; deliveries from **May 2027**; load 120 kg (box 80 kg + rear 40 kg); range up to 70 km (indicative, depends on load and route); charge 3.5 h; assist to 25 km/h; box 70 L.
- Prices (indicative, EUR, VAT incl., no guarantees): 1 Mitsuba Cargo — first run €4,900 · 2 Second battery €690 · 3 Rain canopy for the box €240 · 4 Insulated box liner €180 · 5 Fitting & handover at your shop €120 · 6 Service plan, first year €260 · Reservation deposit €100 (refundable until confirmation). Price table: full width ≥782px, price column `white-space:nowrap; text-align:right`, never clipped; mobile stacked rows (name over price).
- People (6): Noa Lindqvist (founder, frame design), Tomas Achebe (workshop lead), Mei-Lin Okafor (electrics), Inès Moreau (reservations), Ravi Halden (test-shop coordinator), Sora Petersen (service). Not shown as a photo grid.
- Test-shop stories (3): Halden Greens (grocer, 22 deliveries a morning), Rue Bakery (bread rounds before 8), Field & Stem (florist, wedding drops).
- Reservation process (3 steps): 1 Reserve with a €100 refundable deposit → 2 Shop visit and fitting call (within 14 days) → 3 Final order and handover at your kerb, May–July 2027.
- Post (≥1): "What a week of 7 a.m. rounds taught us" (category Field notes, tags test-shops, deliveries).

## 9. Images — 15 (STYLE identical for all)
**STYLE:** `high-key bright documentary kerbside photography, soft diffuse morning daylight, white and pale grey walls, pale asphalt, slate-green and natural wood crate accents, shallow depth of field, natural colours slightly desaturated, international neutral modern neighbourhood street, diverse shop workers in plain workwear, no text, no logos, no brand names, no signage lettering, 35mm`
Bike: a slate-green (#4E615C) electric front-box cargo bike, plain unbranded frame, light wood-panelled box. 0 cut-outs. webp ≤300 KB, ≤2000px.
| # | File | Subject / composition | Ratio | Used on |
|---|---|---|---|---|
| 1 | hero-kerb-load.webp | grocer lifting crate of greens into front box at kerb, shutter half open behind, bike 3/4 front, subject right | 2.3:1 (2000×870) | **Home H** |
| 2 | street-shutter-morning.webp | quiet street, shops opening, bike parked at kerb in mid-ground | 3:2 | **Home A** |
| 3 | card-box-load.webp | top-down into wood box with crates and bread bags | 3:2 | **Home B** |
| 4 | card-battery-swap.webp | hands sliding battery out of frame in shop doorway | 3:2 | **Home B** |
| 5 | card-shop-row.webp | row of three small shopfronts, one bike outside | 3:2 | **Home B** |
| 6 | band-crates-close.webp | close detail of stacked crates in box, handlebar edge, wide negative space left-bottom | 16:9 (2000×1125) | **Home C** |
| 7 | row-grocer.webp | grocer with apron at crates | 4:3 | **Home D** |
| 8 | row-baker.webp | baker placing bread trays in box | 4:3 | **Home D** |
| 9 | row-florist.webp | florist with bouquets wrapped in paper | 4:3 | **Home D** |
| 10 | band-ride-street.webp | rider on cargo bike from behind/side on bright empty street, motion, space left | 16:9 | **Home F** |
| 11 | reserve-handover.webp | workshop staff handing keys/bike over to shop owner at kerb | 3:2 | **Home G** |
| 12 | about-workshop.webp | bright workshop, frames on stands | 2.3:1 | About header |
| 13 | about-bench.webp | hands at workbench wiring a motor | 16:9 | About band; post featured image |
| 14 | bike-side-studio-kerb.webp | bike in full side view at a white wall kerb | 2.3:1 | The bike header |
| 15 | bike-box-detail.webp | box hinge and rain canopy detail | 16:9 | The bike band |
| 16 | waitlist-shutter.webp | shutter rising, bike waiting | 2.3:1 | Newsletter header; Reserve band (different pages) |
Home uses 1–11 (11 unique). Total 16 unique. No repeats on one page.

## 10. Scroll motion (sp-scroll, from stage-a candidates)
| Effect | sp-* | Where | Source (Giant) | Trigger / time / easing |
|---|---|---|---|---|
| Card row fade-up | `sp-stagger` on cards row + `sp-reveal sp-reveal--up` on each card | Home B; The bike spec cards; Journal cards | AOS fade on enter, 0.4s ease, no stagger | IO enter; 0.8s `cubic-bezier(.23,1,.32,1)`, 24px, 0.12s step |
| Band caption fade-up | `sp-reveal sp-reveal--up` on the band's text group | Home C, F; About band | AOS caption fade 0.4s ease | IO enter; 0.8s same easing |
| Figure count | `sp-reveal sp-count` | Home E numbers (70 km, 120 kg, 3.5 h, 25 km/h) | (our support; Giant none) | 1.2s easeOutCubic |
Hero: no sp-reveal (plain CSS caption fade 0.4s ease + photo settle). No reveal on forms, price table, legal text, rows in D (static, they are reading content). `.sp-reveal` count ≤60% of home sections.

## 11. Parallax (mandatory)
- **Home C band**: outer Cover `alignfull sp-parallax`, background `band-crates-close.webp` (`.wp-block-cover__image-background`), foreground = headline/caps/pill group (not in the moving layer), `--sp-par: 10%`; mobile `--sp-par: 6%`.
- **Home F band**: same, `band-ride-street.webp`, `--sp-par: 8%`; mobile 6%.
- Giant's bands are static photo banners; the slow drift is our mandatory addition on the same T3 element (matching the photo-led launch feel). Reduced-motion / `?sp-static` / editor: no movement. Hero window is not parallax (settle only).

## 12. Forms (form contract v1)
- Copy `pipeline/assets/forms/shippress-forms.php` → `inc/`, CSS/editor JS → `assets/`, require in functions.php.
- **Contact page**: after address/hours block, `shippress_form_slot(['kind'=>'contact','fallback'=>$fallback])`; fallback = existing mailto pill "Email the workshop" → mailto:hello@mitsubacargo.example?subject=… (buffered literal markup).
- **Reserve page** (booking): same contact slot under the price table, fallback mailto pill "Reserve a bike by email" with subject "Reservation — first run". Never link back to /contact/.
- **Newsletter (waitlist) page** standalone + **home W** + **footer** subscribe: `shippress_form_slot(['kind'=>'newsletter', 'email'=>'hello@mitsubacargo.example', 'label'=>forms_email, 'submit'=>forms_subscribe, 'notice'=>forms_mail_notice, 'subject'=>forms_mail_subject])`. Without plugins: required email input + submit, native mailto POST, notice "Opens your email app. Send the request to join the waitlist; you are not on it yet." MailPoet (explicit id) → MC4WP; CF7/WPForms only via explicit newsletter id.
- Fields: contact via CF7/WPForms (name, shop name, email, message); newsletter email only. Tokens: `--sp-form-accent: var(--wp--preset--color--primary)` (#4E615C), `--sp-form-on-accent: #FFFFFF`, `--sp-form-radius: 0` for inputs (cards are square) / pill submit 37.5px, `--sp-form-focus: #2F6F5E` 2px outline offset 2px; error #A23B2A text + border, success #2F6F5E; light ground (#FFFFFF / #F3F6F5) ink #1E2926 border #D9DFDD; dark (footer is light — any dark band use: input bg #FFFFFF, label #FFFFFF).
- i18n semantic keys in inc/i18n/en.php: forms_email, forms_subscribe, forms_mail_notice, forms_mail_subject, contact_email, reserve_email, reserve_mail_subject — translated in en, zh-TW, ja, fr, de (local rewrite). No reveal on forms; no form in first screen.

## 13. Responsive
- 390px: hero stacked per §3; no vertical text, no absolute labels; bar 2×2; cards 1-up; bands 520px tall, headline 2.75rem, inset 20px; rows in D stack (thumb above text); facts 2×2.
- ≥782px: price/spec tables full content width, price column nowrap right-aligned, not clipped (check at 800 and 1280). <782px all tables stack.
- No horizontal overflow at 390/1280.

## 14. Similarity table (reference vs ours)
| Dimension | Giant (tok) | Mitsuba Cargo |
|---|---|---|
| Ground / accent relation | #FFFFFF + navy #06038D <1% (a) | #FFFFFF + Aonibi #4E615C ~4% |
| Price/figure grey | #58626E (a) | #58626E |
| First-screen saturation | 1.0% (a) | ≤10% target |
| H1 | 80px/800/lh 1.0 (b) | clamp→88px/800/lh 1.0 Outfit |
| Band headline | 80px/800 bottom-left (b) | clamp→80px/800 bottom-left |
| Body | Open Sans 14/20 (b) | Public Sans 17/29.75 (readability) |
| Card | 1px #D9D9D9, r0, no shadow, 3:2, pad 21 (d)(c) | 1px #D9DFDD, r0, no shadow, 3:2, pad 21 |
| Gutter / inset | 30px / 45px (c) | 30px / 45px |
| Pill | r37.5, min 90×48 (d) | r37.5, min 48 tall, padding 12×28 |
| Hero | full-bleed 1.92:1, 742px (e) | framed strip 2.3:1 beside text (row hero rule) |
| Bands | full-bleed 742px + scrim (c)(e) | full-bleed min(742px,82vh) + bottom scrim, parallax |
| Eyebrow | 12px bold tracked "NEW" (f) | .75rem/700 +.12em "FIRST RUN" |
| Motion | fade 0.4s ease; pill slide .3s (g) | hero fade 0.4s ease; sp-reveal 0.8s; pill slide .3s ease |
| Nav | split: links left, logo centre, pill right (f) | split: 3 anchors left, wordmark centre, 2 links + pill right |

## 15. Home acceptance checklist
- [ ] First screen = strip/beside-photo/booking-bar exactly; KV items 1–6 visible at 1440×900; shutter visible in hero photo.
- [ ] Headline Outfit 800 ≥5rem at 1440; theme.json max ≥4.25rem.
- [ ] 11 home images, all unique; 0 cut-outs; no text/logos in photos.
- [ ] T2 cards square, bordered, grey figure, "More →" right; T3 bands full-bleed with bottom-left 800 headline.
- [ ] Two sp-parallax bands pass check-parallax (desktop+mobile ≥6px; reduced 0).
- [ ] sp-stagger cards + band captions + sp-count; none in hero; none on forms/price table.
- [ ] Price table full width ≥782px, price nowrap right; stacked at 390.
- [ ] One menu (split nav, anchors Run/Load/Range/Reserved/Reserve), one CTA wording "Reserve a bike".
- [ ] ≥250 English words, ≥3 narrative paragraphs ≥20 words; facts match §8.
- [ ] Waitlist slot renders email + submit without plugins; not in first screen.
- [ ] First-screen saturation ≤10% (cap 15%); auto-gates pass at 390 and 1280.
