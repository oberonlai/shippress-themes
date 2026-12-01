# Arata Residences — Design spec (stage 1)

Row b44-1 · type hospitality · archetype sticky-media · page_structure booking-led · font_direction serif · IMAGERY: photo (low-key).
Reference: https://www.mystays.com/ (ICONIA Hospitality; redirects to iconia.co.jp). No secondary site.
All numbers below are binding for the home page, inner pages and all five languages (en, zh-TW, ja, fr, de). Photos and copy are our own; no reference asset, text or logo is copied.

---

## 1. Borrowed signature techniques (all three must be obvious at a glance)

### S1 — Two-pane seam hero with a frosted plate (reference: mystays.com first screen, `ref/mystays-first.png`)
- **Reference:** below a 40px navy strip and a 56px white bar, one full-bleed photo (y 96→863) with a 365px room-interior strip abutting the right viewport edge (≈75/25 seam); a frosted white panel (r≈10, rgba(255,255,255,.7) + blur) straddles the seam in the lower third.
- **Ours (home block H1):** a pair of abutting low-key photos filling the upper part of the screen, edge to edge: main pane `img-01` 75% width, window strip `img-02` 25% width, flush to the right viewport edge, **no gutter, no border** between them (the seam is just the change of photo). A frosted **rate plate** (no form) straddles the seam: width 380px, its horizontal centre on the seam line minus 60px (so ~2/3 sits on the main pane, ~1/3 on the strip), bottom 40px above the photo's bottom edge. Plate: background rgba(255,255,255,.72), `backdrop-filter: blur(12px)`, radius 10px, padding 20px 24px, no shadow. Content: eyebrow "Weekly crew rate", rate line "€85 / night", sub "7-night minimum · 9 floors · 126 rooms", one text link "See open weeks ↓".
- **Do not weaken:** the 75/25 proportion, the two photos touching with no gap, the plate crossing the seam (not inside one pane), the frosted translucency. Not a single photo with a card; not a split with a white gutter.
- **Mobile (<782px):** the pair stays side by side at 70/30 (main 4:5 crop, strip same height) — no text on the photos; the plate becomes a static block directly under the photos (full width, radius 0 0 10px 10px, same frosted colour on #F1F3F5). No absolute positioning at 390px.

### S2 — Navy ground with white cards ending in a dark pill label (reference: mystays.com "Point 1/2/3" cards, `ref/scroll-mys-after.png`)
- **Reference:** #102A56 ground, three white cards 317–347px wide, gap ~30px, container ~1070px, radius ~10px, no shadow; a fully rounded dark navy pill (134×36) "Point 1/2/3" centred near the card bottom, short copy under it, small note 12px.
- **Ours (home block H2 "Open weeks"):** same: navy #102A56 band, container 1070px, three white cards (r10, no border, no shadow, gap 30px). Card = photo top (16:10, r10 top corners only) → pill → 2 lines of copy → 12px note. Pill: 134×36, radius 999px, background #102A56, white 15px/600 Source Sans 3, centred, overlapping the photo's bottom edge by 18px (half its height) — this is the one difference from the reference and is mandatory. Pill text: "Week of 7 Dec", "Week of 14 Dec", "Week of 4 Jan". Copy: rooms open that week ("31 rooms open, floors 3–6"). Note: "Held 48 h after enquiry". Below the cards one amber button (S2's yellow CTA): "Hold rooms for a crew".
- **Do not weaken:** navy ground (not slate, not pale), white cards, dark solid pills fully rounded.

### S3 — Full-bleed photo band with a frosted card docked lower-left (reference: mystays.com aerial band, `ref/mystays-brands.png`, `ref/mystays-s3600.png`)
- **Reference:** full-bleed photo 1440×~680, a frosted white card 487px wide at x=44, radius 10, docked lower-left and running past the band's bottom.
- **Ours (home block H4 "What the rate includes"):** full-bleed band 1440×680 (min-height 72vh, max 720px) of `img-07` (night site seen from the hotel roof), `sp-parallax` (see §9). Card: 487px wide, left 44px (aligned to viewport, not container), bottom −56px (overlaps the band's bottom edge by 56px into the next section, which is #F1F3F5), background rgba(255,255,255,.78) + blur(12px), radius 10px, padding 32px 36px. Content: h2 "What the rate includes", 1 paragraph (40–55 words), 7-item list (two columns from 1024px), text link "Full inclusions".
- **Do not weaken:** the card docked lower-left and overlapping the band edge; band full-bleed edge to edge; no dark gradient over the whole photo (low-key photo carries the mood).
- **Mobile:** band 4:5, card becomes static below the band with margin-top −40px (overlap kept, 16px side margins, width calc(100% − 32px)). Not absolutely positioned.

### Continuation into inner pages (≥4 pages; each technique on ≥2 pages)
| Page | Technique | How |
|---|---|---|
| Rooms | S1 | Page head: seam pair `img-17` (75%) + `img-03` (25%) at 52vh, frosted plate across the seam with "From €85 / night · 4 room types". Title below the photos. |
| Location & transport | S1 + S3 | Head: seam pair `img-15` + `img-02`, plate "Site bus 05:40 · 18 min to the works gate". Lower: band `img-07` with docked card "Getting here". |
| Rates | S2 | Navy band with 4 white rate cards (one per room type) each with a pill "Single", "Double", "Twin", "Studio"; full price table below on white (see §8). |
| Crew stories | S2 | Three story cards on navy with pills "6 weeks", "11 weeks", "4 weeks". |
| About | S3 | Band `img-16` (hotel exterior at blue hour) with docked card "Since 2014". |
| Amenities | S3 | Band `img-13` (drying room) with docked card listing gear-room hours. |
| Crew bookings | S2 | Three white "how a run is held" cards with pills "Enquire", "Hold", "Confirm" on navy (three cards, not a six-step grid). |

---

## 2. Key visual concept

**(1) Reference first screen.** ICONIA shows two people seen from behind settling into an infinity pool above the sea, with a narrow strip of a calm room interior abutting at the right — the picture says "the stay you remember": arrival, stillness, the room waiting. Motion: a calm, slow first screen (sticky header; an autoplay blur-to-sharp video block further down; sliders). Booking sits right on the picture.

**(2) Our translation (same composition, same image type, same calm motion).** Extended-stay hotel for engineering and construction crews: the moment after a shift. A low-key photograph at dusk of a made double room — lamp on, bed turned down, a pair of work boots and a folded hi-vis jacket by the door, nobody in frame — and, in the narrow right strip, the view out of the window: the crew's site bus waiting under a streetlight in the car park. Story: "a quiet week between shifts" — the room is ready, the bus is there in the morning. Motion: the main pane drifts slowly with scroll (sp-parallax) the way the reference's photo-led screen feels still and slow; the stats count up once. Booking is reduced to the rate plate (the reference's booking panel), with no form in the first screen.

**(3) KV checklist (all six visible in the first screen at 1440×900; #1–#3, #5 also at 390)**
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Full-bleed hero photo, people seen from behind, calm water | Low-key photo of a made double room at dusk, boots and hi-vis jacket by the door, lamp lit | Upper screen, left 75%, y 96→~540 (desktop) | sp-parallax `--sp-par: 8%` (mobile 6%) | img-01 |
| 2 | Narrow room-interior strip abutting the right edge | Window view: site bus waiting under a streetlight, dusk | Right 25%, flush to the viewport edge, same height as #1, no gap | Static | img-02 |
| 3 | Frosted booking panel straddling the seam | Frosted rate plate: €85 / night, 7-night minimum, 9 floors, 126 rooms | Across the seam, lower third of the photo pair | None | — |
| 4 | Navy announcement strip (40px) | Navy strip: "Rooms held for crews of 4 or more — ask the night desk" | Very top, 40px, 12px text centred | None | — |
| 5 | White 56px top bar with nav + outlined buttons | White sticky bar: wordmark, 5 nav items, outlined "Call the desk" button + amber "Reserve a run" | Under the strip, 56px | position: sticky | — |
| 6 | Hotel booking facts on the first screen | Stats row: rate, floors, rooms, desk hours | Below title, last row of the first screen | sp-count (once) | — |

---

## 3. First-screen composition

**hero_composition: full-bleed · hero_text: below-photo · hero_footer: stats-row · hero_fingerprint: full-bleed/below-photo/stats-row**

- **full-bleed:** the photo pair spans 100vw edge to edge (no container, no side margins), starting directly under the header (y=96 at desktop). Height `clamp(360px, 50vh, 560px)` → 450px at 900 tall. The pair is the seam of S1 (75/25).
- **below-photo:** NO text on the photos except the frosted rate plate (which is a booking plate, not the title). The H1 and lede sit on #F1F3F5 directly below the photos in a 1240px container, two columns 7/5: left H1 (Fraunces 4.5rem/1.02/500, #1E2730) "A quiet week between shifts."; right: lede (17px/1.55, 2 sentences, ≤40 words) + amber button "Reserve a run of rooms" + outlined button "See open weeks". Padding-top 40px.
- **stats-row:** one row of 4 stats under the title, separated from it by a 1px #D5D7DA rule; 4 equal columns, each: number Fraunces 2.25rem/500 #102A56 + label 13px Source Sans 3 #4A5968. Values: "€85" / "per night, weekly rate"; "9" / "floors, quiet from 22:00"; "126" / "rooms for crews"; "24 h" / "night desk". `sp-count` on each number paragraph (no sp-reveal in the hero). At 1440×900 the stats row must be fully visible above the fold (photo 450 + title block ≈ 210 + stats ≈ 90 + header 96 = 846).
- **Mobile 390×844:** strip 40px (text may wrap to 2 lines, 11px) + bar 56px; photo pair 70/30 at 300px tall; plate static below; H1 2.6rem; lede; one button; stats as 2×2 grid. No vertical text, no absolutely positioned labels.
- First-screen saturated share ≤ 15% (target ~8%): navy only in the strip and stats numbers; amber only in buttons.

---

## 4. Home blocks (order fixed)

| # | Block (slug) | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 0 | strip + header | announce crew holds; nav | 40px navy strip; 56px white sticky bar | — | 1 line |
| H1 | hero | rate + floors at a glance | S1 seam pair, title below, stats row (§3) | img-01, img-02 | H1 + 2 sentences |
| H2 | open-weeks | which weeks have rooms | S2 navy band, 3 white cards with pills, amber CTA | img-03, img-04, img-05 | h2 + 1 intro sentence + 3×(2 lines + note) |
| H3 | between-shifts (sticky-media) | the narrative: why a crew sleeps here | white ground, 1240 container; left 5/12 photo `position: sticky; top: 120px` (4:5, r10); right 7/12 three narrative paragraphs (each 45–70 words) with Fraunces h3 run-in headings "After the shift", "The quiet floors", "The early bus" | img-06 | ~180 words |
| H4 | rate-includes | what the rate includes | S3 band + docked card (sp-parallax) | img-07 | h2 + 45 words + 7 items |
| H5 | rooms | four room types | #F1F3F5 ground (card overlap from H4 lands here; padding-top 120px); left 7/12 photo img-08 (3:2, r10); right 5/12 list of 4 room types as rows (name Fraunces 1.25rem, one line, price right-aligned nowrap "€85 / night") — list rows, not a table | img-08 | h2 + 4 rows + 1 sentence |
| H6 | reserve-a-run | how a crew reserves a run of rooms | white; left 6/12 prose: h2 "Reserve a run of rooms" + ordered prose list of 4 sentences (no numbered tiles, no icons) + mailto button "Write to crew bookings" + phone; right 6/12 photo img-09 (4:3, r10) | img-09 | ~90 words |
| H7 | crew-stories | proof from crews | white; h2 left + link right; three columns, each: photo 3:2 r10, kicker "Bridge deck crew · 6 weeks", Fraunces 1.375rem title, 2 lines | img-10, img-11, img-12 | 3×35 words |
| H8 | notes | latest posts | #F1F3F5; query loop 3 posts text-only (date, title, excerpt), 1px rules | — | from posts |
| H9 | open-weeks-letter | newsletter signup | navy #102A56 band, 1070 container, left text "The open-weeks letter — every Monday, which floors have rooms", right newsletter form slot (§12) | — | 2 sentences |
| F | footer | address, desk hours, menu | #1E2730, 4 columns, 14px | — | — |

Photo positions on home: 12 (img-01 to img-12; ≥8 ✔), all distinct.
Home words: H1 40 + H2 60 + H3 180 + H4 55 + H5 40 + H6 90 + H7 105 + H9 25 ≈ 595 (≥250 ✔, ≥3 narrative paragraphs ≥20 words in H3 ✔).

### Comparison with recent homes
| Theme | Order |
|---|---|
| Kasan Pallets | hero · why · types · pool · band · account · fees · notes · apply |
| Keikan Planning | hero · site · note · street · who · stories · process · fees · field · request |
| Moku Floors | hero · story · showroom · species · measure · audience · prices · journal · visit |
| Kuren College | hero · week · lift · college · ways · band · people · fees · stories · entry · notes |
| **Arata Residences** | **hero(seam+stats) · open-weeks · between-shifts(sticky) · rate-includes(band) · rooms · reserve-a-run · crew-stories · notes · letter** |

Why not alike: no other home puts an availability block second, none has a sticky-media narrative block, no fee table at all on our home (rates are list rows inside rooms), our band is a docked-card band (Kasan/Kuren bands are plain image bands), and the hero is a two-photo seam with title below and a stats row — none of the four uses it.

---

## 5. Inner pages (12 pages + 1 post; all in the single top menu or footer)

| Page | Slug | Key content | Images (no repeat within page) | Form |
|---|---|---|---|---|
| About | about | founded 2014 by Mara Ilves and Tomas Reyna, conversion of a 1970s tool works office; why crews; S3 band "Since 2014" | img-16 (band), img-06 | — |
| Rooms | rooms | S1 head; 4 room types (size, beds, blackout, desk, price); quiet floors 6–9 day-sleeper rules | img-17 + img-03 (seam), img-08 | — |
| Rates | rates | S2 rate cards + full price table (8 rows, §8); what is included; cancellation (free until 72 h before check-in) | img-05 | — |
| Crew bookings | crew-bookings | S2 three cards Enquire / Hold / Confirm; run of rooms rules (4+ rooms, 7+ nights, invoice to company, 48 h hold) | img-09, img-12 | contact form slot (kind contact) + mailto fallback |
| Amenities | amenities | S3 band drying room; laundry, breakfast 04:30–09:30, shared kitchens, boot room, parking | img-13 (band), img-14, img-04 | — |
| Location & transport | location | S1 head; site bus times, parking for vans, map description, distances | img-15 + img-02 (seam), img-07 (band) | — |
| Crew stories | stories | S2 3 story cards + long text for each | img-10, img-11, img-12 | — |
| Team | team | 7 named people (§8), roles, shifts; photos not faces — use list layout with no portraits | img-16 | — |
| House rules & FAQ | house-rules | quiet hours, day-sleeper floors, boots, guests, FAQ 8 Q&A | img-17 | — |
| Contact | contact | address, desk 24 h, crew bookings Mon–Fri 07:00–19:00, phone, email | img-09 | contact form slot + mailto fallback |
| Newsletter | newsletter | the open-weeks letter: what it is, cadence (Mondays 06:00), sample | img-15 | newsletter slot |
| News | news | posts list (role posts, empty content) | — | — |
| Post | "Floors 6–9 are now day-sleeper floors" | category Notices, tags day-sleepers, quiet-floors | img-17 | — |

theme-meta pages: home, about, news, article, category, tag, newsletter (→ newsletter page), contact.

---

## 6. Colour (reference hexes; quiet)

| Role | Hex | Share (page) | Source token |
|---|---|---|---|
| Deep navy ground (strip, H2, H9, rate cards band, pills, stat numbers) | #102A56 | ~30% | ref (a) navy #102A56, unchanged |
| White (bar, cards, H3/H6/H7 grounds) | #FFFFFF | ~25% | ref (a) white |
| Cool pale base (hero title block, H5, H8) | #F1F3F5 | ~12% | ours (reference uses white; slight cool tint for low-key mood) |
| Slate kon-nezumi (labels, captions, secondary text, rules on navy) | #4A5968 | ~3% | row hex |
| Footer navy-black | #1E2730 | ~5% | ours (darker step of the navy family) |
| Ink text | #2C2C2C | text | ref (a) ink |
| Accent amber CTA (buttons only) | #F8C21A | <1% | ref (a) yellow CTA; button text #102A56 |
| Rules / button outline | #D5D7DA | lines | ref (d) |
| Photos | — | ~25% | low-key |

First-screen saturated share ≤ 15% (scripts/check-first-screen.py; target ~8%: navy strip ~4%, stat numbers, amber buttons ~1.5%; photos are low-key and desaturated). Never put the stats row or H1 block on navy.

## 7. Type

- Direction **serif**. Latin headings **Fraunces** (variable, opsz on, weights 400–600), Latin body **Source Sans 3** (400/600). Both self-hosted woff2 in assets/fonts, loaded with theme.json `fontFamilies` + `fontFace` (editor and front end identical).
- Stacks:
  - heading en/fr/de: `"Fraunces", Georgia, "Times New Roman", serif`
  - body en/fr/de: `"Source Sans 3", system-ui, -apple-system, "Segoe UI", sans-serif`
  - `:root:lang(zh*)` heading: `"Fraunces", "Noto Serif TC", "Songti TC", "PMingLiU", serif` (Noto Serif TC bundled as zh-TW subset); body: `"Source Sans 3", "PingFang TC", "Microsoft JhengHei", sans-serif` (no bundled zh or ja font in body)
  - `:root:lang(ja)` heading: `"Fraunces", "Noto Serif JP", "Hiragino Mincho ProN", "Yu Mincho", serif` (Noto Serif JP ja subset); body: `"Source Sans 3", "Hiragino Sans", "Yu Gothic", "Meiryo", sans-serif`
  - Copy shared/inc/editor-lang.php → inc/editor-lang.php and require it (style.css has `:lang(` rules). Use the Hokuto/Hada subset workaround (the zh subset script is broken).
- Scale (rem at 16px; source token in brackets):
  | Use | Size / weight / line-height |
  |---|---|
  | H1 (hero, page titles) | 4.5rem / 500 / 1.02, letter-spacing −0.01em (largest ≥4.25 ✔) — ours; mobile 2.6rem |
  | H2 section | 2.1875rem (35px) / 600 / 1.03 (36px) [ref (b) h2 35/600/36] — Fraunces at 500 if 600 looks heavy; keep 35px |
  | H3 | 1.375rem / 500 / 1.25 (cards: 1rem / 700 / 1.25 [ref (b) h3 16/700/20]) |
  | Stat numbers | 2.25rem / 500 / 1 |
  | Body | 1rem / 400 / 1.43 (22.9px) [ref (b)]; long prose H3 block 1.0625rem / 1.6 |
  | Card copy | 0.875rem / 1.43 [ref (b) 14/20] |
  | Notes, strip | 0.75rem / 1.33 [ref (b) 12/16] |
  | Nav | 1rem / 400, padding 8px 16px [ref (b)] |
  | Pill | 0.9375rem / 600 |
- CJK: sizes ×0.75 for headings, body line-height 1.85; fr/de `hyphens: auto`. No uppercase, no tracking except H1.

## 8. Fixed facts (brand.md must match; same in every language)

- **Name / place:** Arata Residences, 14 Lantern Row, Eastfield Works District, Calder (fictional). Founded 2014. 9 floors, 126 rooms. Floors 6–9 are day-sleeper floors (quiet 24 h).
- **Hours:** night desk 24 h; crew bookings desk Mon–Fri 07:00–19:00; breakfast 04:30–09:30 daily; laundry 05:00–23:00; site bus departs 05:40 and 06:20, returns 18:30 and 19:15 (18 min to the works gate).
- **Price list (8 rows; weekly rate = 7 nights; per room, taxes included):**
  | Item | Price |
  |---|---|
  | Single crew room, weekly | €595 / week (€85 / night) |
  | Double room, weekly | €700 / week (€100 / night) |
  | Twin room, weekly | €742 / week (€106 / night) |
  | Studio with kitchenette, weekly | €812 / week (€116 / night) |
  | Crew run (4+ rooms, 7+ nights), any type | −8% on the weekly rate |
  | Long run (28+ nights) | −12% on the weekly rate |
  | Van or crew-bus parking | €42 / week |
  | Extra night beyond a weekly booking | €92 / night |
  Home shows only "€85 / night" (stat), the 4 room-type rows (H5), and "7-night minimum".
- **What the rate includes (7):** breakfast from 04:30; weekly room clean + towel change twice a week; boot and drying room; laundry machines and detergent; blackout curtains and a desk; Wi-Fi; site bus seat.
- **People (7):** Mara Ilves (co-founder, general manager); Tomas Reyna (co-founder, crew bookings); Joan Akande (night desk lead); Priya Saldanha (housekeeping lead); Lukas Brenner (breakfast kitchen); Hana Kowalczyk (maintenance); Sami Haddad (site bus driver).
- **Crew stories (3):** (1) Bridge deck crew, 12 people, 6 weeks, floors 3–4; (2) Substation commissioning team, 5 people, 11 weeks on day-sleeper floor 7; (3) Tunnel survey team, 8 people, 4 weeks, two vans parked.
- **How a run is reserved (4 steps, prose):** enquire with dates and head count → we hold the rooms for 48 h → confirm with a company purchase order → keys are at the night desk from 15:00 on day one.
- **Open weeks shown on home:** Week of 7 Dec — 31 rooms, floors 3–6; Week of 14 Dec — 18 rooms, floors 2–5; Week of 4 Jan — 44 rooms, floors 2–8.
- Email crew@arata-residences.example, desk +00 20 7946 0140 (neutral fake).

## 9. Scroll effects & parallax

| Effect | sp-* class | Block | Source | Trigger / time / easing |
|---|---|---|---|---|
| Parallax (hero) | `sp-parallax` on the main-pane group (figure>img = img-01); strip and plate are outside the moving layer | H1 | mystays.com slow, still photo-led first screen (blur-to-sharp video calm) | CSS scroll-driven, JS fallback; `--sp-par: 8%` desktop, `6%` at <782px; linear |
| Parallax (band) | `sp-parallax` on the H4 band group (Cover background img-07); docked card is foreground, not in the layer | H4 | mystays.com full-bleed aerial band | `--sp-par: 10%` desktop, `6%` mobile |
| Week cards rise | `sp-reveal sp-reveal--up` on each card + `sp-stagger` on the row | H2 (also crew-story cards H7) | stage-a pick (reference had no reveals; spec default) | IntersectionObserver, 0.8s, stagger 0.1s, cubic-bezier(.23,1,.32,1), translate ≤24px |
| Stats count | `sp-count` (no sp-reveal) on each stat number | H1 stats row | booking facts on the reference first screen | 1.2s easeOutCubic, once |
- No reveal on the hero, the forms (H9, contact, crew bookings, newsletter), the price table, or legal text. Sticky header is theme CSS (`position: sticky`). No sliders.
- Parallax kept on mobile (6%). Verify with check-parallax.mjs (≥6px desktop and mobile; 0 under reduced motion).

## 10. Images (17; STYLE identical for all)

STYLE: `Low-key documentary photograph, dusk or night, warm tungsten lamp light against cool blue-grey shadows, muted desaturated colours (slate, navy, warm amber pools of light), natural film grain, 35mm lens at eye level, calm and still, clean modern international hotel and industrial setting, no people facing camera (people only from behind or hands), no text, no logos, no signage lettering, no brand marks, no Japanese elements.`

| id | Subject / composition | Ratio | Used on (★ = home) |
|---|---|---|---|
| img-01 | Made double room at dusk, lamp lit, bed turned down, work boots and folded hi-vis jacket by the door, wide | 16:9 (2000×1125) | ★ H1 main pane; — |
| img-02 | View through a hotel window at dusk: crew site bus waiting under a streetlight in a car park, vertical | 2:5 (720×1800) | ★ H1 strip; Location head |
| img-03 | Twin room, early morning blue light, two beds, two hard hats on the desk | 3:2 | ★ H2 card 1; Rooms head strip |
| img-04 | Laundry room at night, hi-vis jackets drying on a rail, machines | 3:2 | ★ H2 card 2; Amenities |
| img-05 | Breakfast counter at 04:30, steel thermoses, bread, one person from behind | 3:2 | ★ H2 card 3; Rates |
| img-06 | Quiet hotel corridor at night, doors, a pair of boots outside one door | 4:5 | ★ H3 sticky; About |
| img-07 | Night construction site seen from the hotel roof: lit cranes, bridge deck, city lights | 16:9 (2000×1125) | ★ H4 band; Location band |
| img-08 | Studio with kitchenette, kettle steaming, laptop with site drawings (no readable text) | 3:2 | ★ H5; Rooms |
| img-09 | Night reception desk, key cards and a ledger, staff member's hands | 4:3 | ★ H6; Crew bookings; Contact |
| img-10 | Crew members from behind walking to the bus at dawn, helmets in hand | 3:2 | ★ H7 story 1; Stories |
| img-11 | Drying/locker room with helmets and boots in a row, morning | 3:2 | ★ H7 story 2; Stories |
| img-12 | Two vans being loaded in the hotel yard at first light | 3:2 | ★ H7 story 3; Stories; Crew bookings |
| img-13 | Boot and drying room, racks, warm heaters, wide | 16:9 | Amenities band |
| img-14 | Shared floor kitchen at night, long table, two mugs | 3:2 | Amenities |
| img-15 | Van parking yard at dusk beside the hotel, building lit floor by floor | 16:9 / 3:4 crop | Location head; Newsletter |
| img-16 | Hotel exterior at blue hour: 9-storey former works office, lit windows | 16:9 | About band; Team |
| img-17 | Day-sleeper room at noon, blackout curtains drawn, thin line of daylight | 3:2 | Rooms head main; House rules; post |

(17 listed; generate all 17 — within 12–18.) Each ≤300 KB, ≤2000px, webp; 0 cut-outs; reject any frame with text, logos, broken hands or faces.

## 11. Responsive rules

- 390px: no vertical text, no absolutely positioned labels over text; S1 plate and S3 card become static (overlap only by negative margin, never over text). No horizontal overflow at 390 and 1280.
- Price table (Rates page) at ≥782px: full container width (1070px), 2 columns, price column `white-space: nowrap; text-align: right`, never clipped at 800 or 1280. Below 782px every table stacks (each row a block: item on one line, price under it, right-aligned).
- Stats row: 4 columns ≥782px, 2×2 below. Week cards: 3 columns ≥1024, stacked below (no horizontal scroller, so reveals work).
- Sticky H3 photo: sticky only ≥1024px; below, photo above text.

## 12. Forms (contract v1 — steps/form-contract-v1 exists)

- Copy `pipeline/assets/forms/shippress-forms.php` → `inc/`, CSS/editor JS → `assets/`, require in functions.php. Forms are their own block via `shippress_form_slot`; never in the first screen; no sp-reveal on any form or its wrapper.
- **Contact page** and **Crew bookings page:** `shippress_form_slot( kind => 'contact', fallback => <mailto button> )`. Fallback is the existing literal button "Write to crew bookings" → `mailto:crew@arata-residences.example?subject=…`, kept unchanged (never a link to /contact/). If CF7/WPForms is present the plugin form renders (expected fields: name, company, email, phone, arrival date, nights, rooms, message).
- **Newsletter page** and **home H9** (footer does not repeat it): `shippress_form_slot( kind => 'newsletter', email => 'crew@arata-residences.example', label, submit, notice, subject )`. Without plugins: required email field + submit, native mailto POST, notice "This opens your mail app to send the request; you are not subscribed until we reply." MailPoet / Mailchimp for WP first; CF7/WPForms only via an explicit newsletter form id.
- Tokens: light ground — `--sp-form-surface #FFFFFF`, `--sp-form-text #2C2C2C`, `--sp-form-border #D5D7DA`, `--sp-form-focus #102A56` (2px outline, offset 2px), `--sp-form-accent #F8C21A`, `--sp-form-on-accent #102A56`, `--sp-form-radius 8px`. Dark ground (H9 navy): surface rgba(255,255,255,.08), text #FFFFFF, border rgba(255,255,255,.35), focus #F8C21A, accent #F8C21A, on-accent #102A56. Error: #B3261E text + border, message under the field; success: text #1E5A3C on #EAF2EC (light) / #CFE8D6 text (dark). Inputs 48px tall, 16px text.
- i18n semantic keys in inc/i18n/en.php (extract with `L10N_SEMANTIC=1`) for all five languages: forms_email, forms_subscribe, forms_mail_notice, forms_mail_subject, contact_email (button label), forms_name, forms_company, forms_arrival, forms_nights, forms_rooms, forms_message, forms_error_required, forms_error_email, forms_success.

## 13. Home acceptance checklist

1. Strip 40px navy + white sticky bar 56px; one top menu.
2. Photo pair img-01 / img-02 edge to edge at 75/25 with no gap; frosted plate crosses the seam.
3. H1 "A quiet week between shifts." below the photos, never on them; 4.5rem.
4. Stats row of 4 visible at 1440×900 without scrolling; numbers count once.
5. Open weeks: navy band, 3 white cards with photos, dark pills overlapping photo edge, amber CTA.
6. Sticky-media narrative with 3 paragraphs ≥45 words.
7. Night band with docked frosted card lower-left overlapping the band edge by 56px; band moves in parallax.
8. Rooms list rows with prices nowrap right; no fee table on home.
9. ≥8 distinct photos (12 planned), no repeats, no cut-outs.
10. First-screen saturated share ≤15%; amber only on buttons.
11. Newsletter slot in H9 works without plugins (email + submit + notice); no reveal on it.
12. auto-gates pass at 390 / 800 / 1280; check-parallax passes; reduced motion shows final state.
13. Numbers equal §8 everywhere.

## 14. Similarity table (target ~80%)

| Dimension | Reference (token) | This theme |
|---|---|---|
| Navy ground | #102A56, ~35% page (a) | #102A56, ~30% |
| White / cards | #FFFFFF ~25% (a) | #FFFFFF ~25% + #F1F3F5 12% |
| CTA | yellow #F8C21A <1% (a) | #F8C21A <1%, navy text |
| Ink | #2C2C2C (a) | #2C2C2C |
| First screen saturated | 9.4% ja / 16.2% en | ≤15%, target ~8% |
| Header | strip 40px + bar 56px, sticky (c)(g) | same |
| Hero | full-bleed photo y96→863 + 365px strip 75/25 + frosted panel across seam (c)(e) | full-bleed pair 75/25, 450px tall, frosted plate across seam; title below (row rule) |
| H2 | Inter 35/600/36 (b) | Fraunces 35/600/36 |
| Body | 16/400/22.9 (b) | Source Sans 3 16/400/22.9 |
| Card copy / notes | 14/20, 12/16 (b) | same |
| Cards | 3-up 317–347px, gap 30, container 1070, r10, no shadow (c)(d) | 3-up, gap 30, container 1070, r10, no shadow |
| Pills | dark navy fully rounded 134×36 (f) | same, overlapping photo edge |
| Buttons | r6–8, 1px #D5D7DA/#000 outline (d) | r8, 1px #D5D7DA outline; amber solid primary |
| Photo band | 1440×~680, frosted card 487px at x=44 (c)(e) | 1440×680, card 487px at x=44, −56px overlap |
| Frosted surfaces | rgba(255,255,255,.7) + blur, r10 (d) | rgba(255,255,255,.72–.78) + blur 12px, r10 |
| Shadows | none (d) | none |
| Motion | sticky header, sliders, autoplay blur video; no reveals (g) | sticky header; parallax 8–10%; reveal-up 0.8s stagger 0.1s on cards; count 1.2s; no sliders |
| Imagery | bright travel photos | low-key dusk/night photos (row photo_direction low-key; industry: after-shift rest) |
