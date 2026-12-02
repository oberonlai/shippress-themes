# Nobasu Growth: design spec (stage 1, binding for implementation)

Slug `nobasu-growth`, plan row b46-4, type **landing** (landing-longform, single column), track marketing, palette_energy **vivid**, font_direction **sans**, nav **centered**.
Industry: a growth-marketing consultancy for regional retailers (grocers, pharmacies, garden centres, bookshops, bakeries, hardware). Store-audit landing page: home is one long conversion page with a centred anchor menu and one repeated CTA, **"Send a store brief"**.
Reference (main): https://lifull.com/ . Secondary (hero info strip and tone only): https://www.sprocket.bz/ . See `reference.md`, `reference-tokens.md`, `ref/*.png`. We borrow structure, component shapes, rhythm, motion, neutral colour values and the key-visual concept. We never copy their photos, copy, logos, mascot or brackets artwork file; every photo is generated, every SVG drawn by us, all copy is ours.

---

## 0. Fixed facts and numbers (identical on home, inner pages and all five languages)

| Item | Value |
|---|---|
| Name | Nobasu Growth (service name: **the Store Audit**) |
| Founded | **2018** |
| Location | Nobasu Growth studio, Korenlei 22, 9000 Ghent, Belgium (fictional address; local formats per language in brand.md) |
| Email | hello@nobasugrowth.example |
| Office hours | Mon–Fri **09:00–17:30 CET** |
| Reply time | a strategist replies to every brief within **2 working days** |
| Area | shops within **150 km** of Ghent visited in person; travel included in that radius |
| Audit length | **90 days** from brief to handover |
| Walk | one full trading day on the shop floor (opening to closing) |
| Currency | **EUR** in every language (no conversion), prices excl. VAT |
| Sectors (info bar, 6) | Grocers · Pharmacies · Garden centres · Bookshops · Bakeries · Hardware |

### The 90-day audit (home block 4 timeline line, Audit page; 5 nodes, never a step grid, never vertical)
| Node | Day | Name | What happens |
|---|---|---|---|
| 1 | Day 0 | The brief | you send a one-page store brief; 30-minute review call |
| 2 | Day 7 | The walk | one strategist on your floor for a full trading day, opening to closing |
| 3 | Day 14 | The marked-up report | your homepage, listings and window printed and marked up in green pen, with a short list of fixes in order |
| 4 | Day 15–75 | Fix together | homepage and listing rewrites, shelf talkers, window card; fortnightly 45-minute calls |
| 5 | Day 90 | Handover | a second walk, the till and footfall notes read together, what to keep doing |

### Fees (6 rows, price list)
| # | Item | Price |
|---|---|---|
| 1 | Brief review call, 30 min (phone or video) | Free |
| 2 | Store audit, one shop, 90 days | €4,800 |
| 3 | Multi-shop audit, 2–3 shops in one town, 90 days | €8,900 |
| 4 | Homepage and listings rewrite (no shop-floor walk) | €1,900 |
| 5 | Shelf and window kit: talkers, window card, print-ready files | €950 |
| 6 | Follow-up day on site, six months later | €780 |
Notes (same everywhere): prices excl. VAT; travel within 150 km of Ghent included, beyond at cost; payment 50% when the walk is booked, 50% at Day 90; cancel up to 7 days before the walk for a full refund.

### People (8 named; all fictional)
| Name | Role |
|---|---|
| Maren Ekdahl | Founder (2018), lead strategist; walks most shop floors (the person in the KV photo) |
| Kwame Asante | Retail analyst: till rolls, footfall counts, opening hours |
| Lucía Ferrer | Copy and listings writer: homepages, map listings, shelf talkers |
| Jonah Weiss | Photographer and window/shelf designer |
| Priya Nair | Client coordinator: briefs, walk dates, invoices |
| Ingrid Holm | Story 1: owner, Holm & Daughter Hardware (a market-town hardware shop) |
| Samir Haddad | Story 2: owner, Verde Garden Centre |
| Elif Demir | Story 3: owner, Demir Bakery |

### Briefs / stories (3, dated rows on home and Briefs page)
| Date | Shop | Chips | One line (no figures, no promised results) |
|---|---|---|---|
| 12 Oct 2026 | Holm & Daughter Hardware | Hardware · Window | The window and the homepage told two different stories; now both lead with the repair counter. |
| 24 Aug 2026 | Verde Garden Centre | Garden centres · Listings | Seasonal opening hours were wrong in three places; one calendar now feeds them all. |
| 9 Jun 2026 | Demir Bakery | Bakeries · Homepage | The homepage sold cakes, the queue came for bread; the morning order page now comes first. |
Quotes are in the owner's voice, personal experience only, no numbers or claims.

---

## 1. Signature techniques (from lifull.com, obvious at a glance)

### T1. Viewfinder brackets around a rounded-left window (LIFULL hero, ref/lifull-first.png)
- **Reference**: https://lifull.com/ first screen. Under a 96px white header, a hero window inset 24px from the left, flush to the right viewport edge, radius 10px on the left corners only. Four L-shaped brand-orange brackets (arms ~64×48, 8–10px stroke) sit 40px inside the window's four corners: a viewfinder. Text left, a bright photo card right (token d, f).
- **Ours** (home block 1 `nb-hero`): the same rounded-left window x24→1440, filled deep green-black `#06140F` on the left with a **diagonally cut documentary photo** on the right; four **emerald `#0B8F62` brackets**, arm 64px horizontal × 48px vertical, stroke 8px, square ends, placed 40px inside each window corner (top-left and bottom-left brackets fall on the dark panel, top-right and bottom-right on the photo). Drawn as one inline SVG per corner (`aria-hidden`), not CSS `content`.
- **Continuation**: small brackets (arm 32×24, stroke 5px, 16px inset) on framed photos inside the page (home blocks 2, 4, 8, 10), and the full set on every inner-page head window (§6).
- **Must not be diluted**: brackets are solid emerald, 8px thick, L-shaped, at all four corners; window has 10px radius on the left only and runs to the right viewport edge; never thin 1–2px lines, never only two corners, never grey.

### T2. White cut-corner tab docked on the photo (LIFULL promo card label tab 399×194, radius `0 8px 0 0`)
- **Reference**: a white label tab docked at the lower left of the promo photo, cutting into it, radius `0 8px 0 0`; smaller variant 192×52 with radius `0 4px 0 0` on the card rail (token d; ref/scroll-lifull-900.png).
- **Ours**: hero tab **360×120**, white `#FFFFFF`, radius `0 8px 0 0`, bottom flush with the window's bottom edge, its left edge at the foot of the diagonal so its top-left corner straddles the cut (see §3). Content: 32px emerald line icon (storefront outline, our SVG) + label "Store audit" (Sora 0.875rem 700, `#087A54`, letter-spacing .04em) + line "90 days, brief to handover" (Sora 1.25rem/1.4 700, `#1F1F1F`). Small tab **192×52** (radius `0 4px 0 0`, padding 12px 16px, label 0.875rem 700 `#087A54`) docked at the lower-left of every rail card photo (block 3), the timeline photo (block 4), the featured proof photo (block 6), the parallax band (block 5) and every inner-page head.
- **Must not be diluted**: tab is opaque white, square except the single 8px (or 4px) top-right radius, sits ON the photo edge (bottom flush), never floating in the middle, never translucent, never a pill.

### T3. Pill buttons with a round arrow disc + outline chips on dated rows (LIFULL pills 280×68 radius 34px; news rows with 4px outline chips, ref/scroll-lifull-4500.png)
- **Reference**: 280×68 pill, 1px brand outline, white fill, 16px bold, arrow; dated news rows: date 120px column, one or two outline tag chips (4px radius, 1px primary, 14px bold), one-line title, right arrow, 1px `#D2D2D2` dividers 120px apart; three 4px-radius link boxes with 44px round outline arrow buttons.
- **Ours**: 
  - **Primary pill** (one wording everywhere, "Send a store brief"): 280×68, radius 34px, fill `#087A54`, white Outfit 1rem 700 letter-spacing .04em, a 28px white disc at the right (inset 20px) holding an emerald arrow. Hover: fill `#06140F` on light grounds, `#35D69A` with `#06140F` text on dark; arrow nudges 4px right (.3s ease); `transition-delay:0s`.
  - **Secondary pill**: 280×68, white fill, 1px `#0B8F62`, text `#087A54` 1rem 700, arrow glyph after text (exact ref shape). On dark: transparent, 1px `#35D69A`, white text.
  - **Outline chips**: 4px radius, 1px `#0B8F62`, Outfit 0.875rem 700 `#087A54`, padding 4px 14px, min-width 120px centred text (ref chips 158/98 wide). On dark: 1px `#35D69A`, text `#35D69A`.
  - **Dated rows**: grid `150px | auto (chips) | 1fr | 44px`; date Sora 1.125rem 400 `#1F1F1F`; title Outfit 1rem/2 500; arrow 24px emerald; row padding 40px 0; 1px `#D2D2D2` between rows.
  - **Link boxes**: 3 boxes 384 wide, 1px `#D2D2D2`, radius 4px, padding 32px, title Sora 1.75rem 700 + 44px round outline arrow (1px `#D2D2D2`, emerald arrow), body 1rem/2.
- **Must not be diluted**: pills are full pills (radius ≥34px) at 68px height, never square buttons; chips are outlined (never filled); every dated row has chips + right arrow + hairline.

### Continuation to inner pages (≥ 4 required; all listed are mandatory)
| Page | T1 brackets + window | T2 tab | T3 pills / chips / rows / link boxes |
|---|---|---|---|
| About | head window (P14) | tab "Since 2018" | milestones as dated rows with chips; secondary pill to Audit; 3 link boxes at the end |
| The Audit | head window (P15) | tab "90 days" | 5-node timeline (static, same as home) + chips per node; primary pill |
| Briefs (case studies) | head window (P09 crop) | tab "Recent briefs" | 3 dated rows (exact home component) expanded with quote + photo (P10, P11) |
| Fees | head window (P07 crop) | tab "Prices excl. VAT" | price list (§4 block 7) + chips "Most asked" on row 2; primary pill |
| Contact (Send a store brief) | head window (P17) | tab "Replies in 2 working days" | contact rows; form slot; primary pill as mailto fallback |
| Newsletter (Field Notes waitlist) | head window (P16) | tab "Early access" | newsletter slot; chips listing what each letter covers |
| News (posts) | head window (P08 crop) | tab "Field notes" | posts as dated rows with category/tag chips (exact ref news layout) |
| Single / category / tag | — | small tab on featured image | category + tag chips above title; related posts as dated rows |
| Privacy / Terms / Thanks | slim head (no photo): dark band with two brackets (top-left, bottom-left) | — | secondary pill back home |

**Inner-page head window**: white header above; window inset 24px left, flush right, radius 10px left corners, height 400px desktop (mobile: see §10). Left 44%: `#06140F` panel with chip (on-dark outline) + page H1 Sora 3.25rem/1.15 700 white + one-line sub Outfit 1.125rem white 80%. Right: photo with the same diagonal cut (14% inset at top). Four brackets arm 40×30, stroke 6px, 24px inset. Small T2 tab at the foot of the diagonal. No reveal on heads.

---

## 2. Key visual concept

### (1) Reference first screen: concept, story, signature motion
lifull.com opens on a pale sky-and-city photograph seen **through a viewfinder**: four orange corner brackets frame the hero window, the headline and lead sit at the left over the calm sky, and a bright people photograph (a promo card) sits at the right, flush with the screen edge, overhanging the window's bottom, with a white label tab docked under it. The story: *look closely at every life and make it fuller* — the brackets say "we are focusing on you". Signature motion: the ground fades in from a 6px blur (`bgFadeInBlur`), copy fades up (`fadeUpAnime` 60px), the card slides in from the right (`fadeSlideAnime` 40px), and a slow pager fill marks the slides.

### (2) Our translation (regional retail audit; same composition, same motion idea, same image type = bright documentary photograph)
The viewfinder now frames **a shop floor at dusk**: our strategist Maren stands outside a lit regional shop, holding a **printed copy of the shop's homepage flat against the window glass** and marking it with a green pen, while the owner watches from inside behind the glass. The window and the page are compared side by side: what the street sees vs. what the website says. Story: **"We start at the shop floor, not a slide."** The brackets mean *we audit what customers actually see*. The headline sits at the left on the deep green-black ground (the "evening street"), the photograph sits at the right behind a diagonal cut, the white tab docks on its lower-left and names the offer, and the Sprocket-style pale strip under the window becomes the **info bar of the six sectors we audit**. Motion keeps the reference's idea: photo resolves from a soft blur, brackets settle into place like a camera focusing, the tab slides in, and the photo drifts slower than the page (parallax). No slider, no pager (that device was already used by Toki Workshops).

### (3) KV checklist (every item implemented and visible on the first screen at 1440×900)
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Four orange L-brackets 40px inside the window (viewfinder) | Four emerald `#0B8F62` brackets, arm 64×48, stroke 8px, 40px inset | window corners: TL (64,136), TR (1336,136), BL (64,696), BR (1336,696) | "focus" on load: each bracket starts translated 16px outward diagonally and settles to 0, 0.8s `cubic-bezier(.23,1,.32,1)`, 0.15s after the photo; reduced-motion / `?sp-static` = final | — |
| 2 | Pale sky/city window with headline at left | Deep `#06140F` panel at left (window x24–562), eyebrow chip + H1 "Start at the shop floor." Sora 4.5rem white + 35-word lead + primary pill | text x144–544, vertically centred in window (y ≈ 230–640) | none (hero has no reveal) | — |
| 3 | Bright people photo card at the right, flush to the screen edge | Documentary photo, diagonal left edge: Maren marking a printed homepage against a lit shop window at dusk, owner inside | figure x562→1440 at the bottom, x685→1440 at the top (clip-path), y96–736 | blur-in on load 6px→0 + opacity .6→1, 1.2s ease-out (ref `bgFadeInBlur`); then `sp-parallax` `--sp-par:6%` (mobile 4%) | **P01** |
| 4 | White label tab docked under the card | White cut-corner tab 360×120 "Store audit / 90 days, brief to handover" + storefront icon | x562–922, y616–736 (bottom flush with window, top-left corner over the diagonal) | slides in from translateX(−24px) + opacity, 0.7s `cubic-bezier(.23,1,.32,1)`, delay .3s (ref `fadeSlideAnime`, capped 24px) | — |
| 5 | Sprocket pale info strip directly under the hero | Info bar: label "Shops we audit" + 6 outline sector chips with 16px line icons + reply line + 44px round arrow → `#brief` | y760–856, container x120–1320, 1px `#D2D2D2` top rule | none | — |
| 6 | Pill outline CTA | Primary pill "Send a store brief" 280×68 in the hero text; small pill 200×48 in header | hero text block bottom; header right | arrow nudge on hover | — |

P01 is in the image list (§9). Brackets, diagonal photo, tab and info bar are required on the first screen; dropping any of them fails the spec. "Adapt, don't copy" means no LIFULL images, copy, logo, mascot or orange — it never means dropping the viewfinder scene.

---

## 3. First screen composition

**hero_composition = diagonal-split · hero_text = beside-photo · hero_footer = info-bar · hero_fingerprint = diagonal-split/beside-photo/info-bar**

- **diagonal-split**: the hero window is split by one straight diagonal. The photo figure spans x562→1440 (62% of the 1416px window) and is clipped with `clip-path: polygon(14% 0, 100% 0, 100% 100%, 0 100%)`, so the edge runs from x685 at the top to x562 at the bottom (≈ 11° from vertical). Left of the line is the solid `#06140F` panel. The clip is on the `figure`'s inner wrapper, not on any element observed by sp-scroll; the parallax layer is the `img` inside. No gradient on the seam; a crisp edge.
- **beside-photo**: all hero text sits on the dark panel beside the photo; **no text on the photo** (the white tab is a solid card, not text on the image). Text block max-width 400px, x144→544, left-aligned: chip (on-dark outline) "Growth marketing for regional retailers" → 24px → H1 → 24px → lead (Outfit 1.125rem/2, white 82%, 35 words) → 40px → primary pill + text link "See the 90 days" (white, 1px underline, → `#method`) 24px to its right.
- **info-bar**: the hero footer is a white bar under the window (y760–856), never overlaid on the photo: left "Shops we audit" (Sora 0.875rem 700 `#087A54`, letter-spacing .04em), 24px, six outline chips (Grocers, Pharmacies, Garden centres, Bookshops, Bakeries, Hardware; each with a 16px emerald line icon before the word), right end "Replies within 2 working days · Mon–Fri 09:00–17:30 CET" (Outfit 0.875rem `#1F1F1F` 70%) + 44px round outline arrow → `#brief`. Chips wrap to a second row at ≤1279px.
- **Window geometry (1440×900)**: header 0–96 white; window x24→1440, y96→736 (640 tall), radius `10px 0 0 10px`; 24px white gap; info bar y760–856; block 2 starts at y≈900.
- Forbidden: full-bleed photo with title overlaid + bottom strip on the photo; table, form or search box on the first screen; giant centred type; vertical text.
- **Saturated share** (scripts/check-first-screen.py, HSV S>35% & V>24%; vivid limit **55%**): `#06140F` has V 8% → not counted. Counted: P01 (≈ 38% of screen; keep it natural, not neon), brackets, chips, pill ≈ 3%. **Target 25–40%**. If P01 alone pushes past 45%, regenerate with softer dusk colour, do not lighten the panel.
- Type: H1 Sora **4.5rem (72px)/1.06, 700, letter-spacing −0.01em**, white, 3 lines in en ("Start at / the shop / floor."); zh-TW/ja 3.375rem; fr/de may need 4 lines → reduce to 4rem via `:lang(fr),:lang(de)` only on the hero H1.

### Mobile 390×844
- Header 64px white: wordmark left, "Menu" button right (full-screen `#06140F` overlay with anchors stacked Sora 1.75rem white + primary pill).
- Hero in normal flow, no absolute positioning of text or labels: window inset 12px left, flush right, radius `8px 0 0 8px`. Order: dark panel (padding 40px 24px; chip, H1 **2.75rem**/1.1, lead 1rem/1.9, full-width primary pill 56px tall) → photo 4:3 with diagonal **top** edge `clip-path: polygon(0 10%, 100% 0, 100% 100%, 0 100%)`, `object-position: 62% 40%` (Maren, page and window stay in frame) → T2 tab in flow, `margin-top: -52px`, width 240px, height auto (sits over the photo's bottom-left, bottom flush with the photo).
- Brackets kept on the photo only (arm 32×24, stroke 5px, 16px inset; the two panel brackets hidden < 782px).
- Info bar: label on its own line, chips wrap in rows (gap 8px), reply line below, arrow at the end. No horizontal overflow, no vertical text, no overlap.

---

## 4. Home page (landing-longform, single column, centred anchor menu)

Container **1200px** (x120–1320 at 1440; token c). Section padding **120px top / 184px bottom** on white (token c: 184px bottom), 120px both on bands. Section head (every block after the hero): H2 Sora **2.5rem/1.2 700 letter-spacing .04em `#0B8F62`** (token b: 40/48/1.6px, brand colour) + 16px + lead line Outfit 1rem 700 `#087A54` (ref orange lead line) + 64px to content (token c 64–80).

| # | Pattern / anchor | Purpose | Layout and photos | Copy |
|---|---|---|---|---|
| 1 | `nb-hero` `#top` | promise + offer + CTA | T1 + T2 + KV (§2, §3). **P01** | chip + H1 + 35-word lead + info bar |
| 2 | `nb-floor` `#why` | why start on the shop floor | White. Grid 6/6, gap 80px. Left: section head ("Customers meet your window before your website." / lead "Why we start on the shop floor"), two narrative paragraphs (Outfit 1rem/2, 140 words), then a row of **three secondary pills** (ref corporate-message band): "The 90 days" → `#method`, "Recent briefs" → `#proof`, "About the studio" → /about/ (pills 240×56 here, gap 16px, wrap). Right: **P02** 4:5 framed photo, radius 8px, small brackets (T1 small), `sp-reveal sp-reveal--wipe nb-wipe-x` | 140 words, 2 paragraphs |
| 3 | `nb-looks` `#audit` | what the audit looks at | Mint band `#EAF5F0`. Section head ("Four places a customer decides." / "What the audit covers"). Then a **peeking card rail** (ref service rail): 4 cards 384px wide, gap 24px, starting at x120; the 4th card peeks past the right edge (rail is `overflow-x:auto; scroll-snap-type:x mandatory`, scrollbar hidden, right padding 120px). Card: photo 384×236 (1.63:1, token e) radius 8px; small T2 tab docked at the photo's lower-left (192×52, label: Window / Shelf / Homepage / Listings); title Sora 1.125rem/1.78 700 (token b 18/32); body Outfit 0.9375rem/1.9, 35 words. Under the rail: two 44px round outline arrow buttons (prev/next) and a 1px `#D2D2D2` hairline filling the rest of the row (ref slider controls); buttons call `scrollBy(±408px)` in ≤ 15 lines `assets/nb-rail.js` (click only, no scroll listener); hidden if JS off. **P03, P04, P05, P06**. Reveal on the whole rail container only (`sp-reveal sp-reveal--up`), never on cards | 4 × 35 words + 20 |
| 4 | `nb-method` `#method` | the 90-day shape | White. Grid 5/7: left section head ("Ninety days, one shop floor." / "How the audit runs") + 60-word paragraph + primary pill; right **P07** 3:2 radius 8px with small brackets and small tab "Day 7 · the walk". Below, full container width, the **timeline line**: one 2px `#0B8F62` horizontal line at y+56px of the row; 5 nodes at 0%, 25%, 50%, 75%, 100% (20px emerald discs with 4px white ring; node 5 filled `#06140F` with emerald ring = handover); above each node: day label Sora 1.5rem 700 `#0B8F62` ("Day 0", "Day 7", "Day 14", "Day 15–75", "Day 90"); below: name Sora 1.125rem 700 `#1F1F1F` + 25-word text Outfit 0.9375rem/1.9, column width 216px. Line drawn left→right on entry (`sp-reveal--wipe nb-wipe-x` on the line wrapper), node columns `sp-stagger` + `sp-reveal--up`. Not cards, not a grid of boxes, not vertical | 60 + 5 × 25 words |
| 5 | `nb-street` | the shop-street band (parallax) | Full-bleed Group `sp-parallax` (`--sp-par:10%`, ≤781px 6%), min-height 600px (mobile 420px), background `figure > img` **P08** (a regional high street at dusk, lit shop windows). Foreground in a separate inner Group (not the moving layer): the four brackets again at 40px inset of the band (arm 64×48, stroke 8px, emerald), and a white T2 tab bottom-left inside the 1200 container (radius `0 8px 0 0`, bottom flush with the band, max-width 520px, padding 32px 40px) with one sentence Sora 1.5rem/1.5 700 `#1F1F1F`: "Every high street has a shop that the website forgot." No dim overlay beyond 8% black | 12 words |
| 6 | `nb-proof` `#proof` | proof from recent briefs | White. Section head ("What changed on three shop floors." / "Recent briefs"). Grid 5/7, gap 64px. Left: featured **P09** 4:5 radius 8px, small T2 tab "Holm & Daughter Hardware", `sp-reveal--wipe nb-wipe-x`; under it Ingrid's quote (Sora 1.25rem/1.7 500, 40 words) + name line 0.875rem. Right: the **3 dated rows** (T3) from §0, each row with a thumbnail 160×98 radius 8px (**P10** Verde Garden Centre, **P11** Demir Bakery; row 1 uses no thumbnail since P09 is beside it) placed after the title column, chips, title, 24px arrow → Briefs page. Rows `sp-stagger` + `sp-reveal--up`. Then one secondary pill "All briefs" | 40 + 3 rows |
| 7 | `nb-fees` `#fees` | price list | Mint band `#EAF5F0`. Section head ("One audit, priced before we visit." / "Fees"). **Price list** full 1200px width on a white panel (radius 8px, padding 16px 48px): 6 rows from §0, grid `1fr auto`: name Sora 1.125rem 700 + included line Outfit 0.9375rem 70% under it; price Sora 1.75rem 700 `#0B8F62`, `white-space:nowrap; text-align:right`, min-width 160px; 1px `#D2D2D2` between rows, row padding 28px 0; chip "Most asked" on row 2. Notes under the panel (0.875rem). Primary pill. **No reveal** | 6 rows + 45 |
| 8 | `nb-team` `#team` | who walks your floor | White. Grid 5/7. Left **P12** 4:5 portrait of Maren at a shop counter, radius 8px, small brackets. Right: section head ("Five people, one of them on your floor." / "The studio"), Maren paragraph (70 words), then 5 hairline rows (name Sora 1.125rem 700 · role Outfit 1rem · chip with focus e.g. "Till & footfall") for Maren, Kwame, Lucía, Jonah, Priya. Not a team grid, no portrait tiles | 70 + 5 rows |
| 9 | `nb-questions` `#questions` | questions | White, 1px `#D2D2D2` top rule. Section head ("Before you send a brief." / "Questions"). 5 `core/details` rows, 1px `#D2D2D2` rules, summary Sora 1.125rem 700, 44px round outline toggle (+ rotates to × .3s). Q: Do you work with shops outside 150 km? / Do we need a website already? / Will you change our prices or range? (no) / What do you need from us on the walk day? / Can we start with the rewrite only? Answers not revealed | 5 × 45 words |
| 10 | `nb-brief` `#brief` | the one conversion block | Dark band `#06140F`, padding 120px. A second **diagonal split** inside the container: left 6 cols: chip (on-dark) "Send a store brief", H2 Sora **3.5rem/1.15 700 white** "Tell us about one shop.", 50-word paragraph (white 82%), the 3 things a brief contains as a short list with emerald 8px squares, primary pill (→ /contact/) + secondary on-dark pill "Read the fees" (→ `#fees`); right 6 cols: **P13** 4:5 with diagonal left edge (`polygon(12% 0,100% 0,100% 100%,0 100%)`), radius 0 8px 8px 0, small brackets, inside `sp-parallax` `--sp-par:7%` (mobile 5%). No form here | 80 |
| — | footer (template part) | Field Notes waitlist + links | `#06140F`, 1px `rgba(255,255,255,.12)` top rule. 3 columns ≥960: newsletter slot "Field Notes" (heading + 1 line + slot), studio address + hours + email, links (About, Audit, Briefs, Fees, News, Field Notes, Contact, Privacy, Terms). Bottom line 0.8125rem white 60% "© 2027 Nobasu Growth · Ghent". Mobile stacked | 45 |

- One CTA wording everywhere: **"Send a store brief"** (header, hero, block 4, 7, 10, inner pages). Centred anchor menu (6): Audit · Method · Proof · Fees · Team · Questions.
- English home ≥ 250 words (planned ≈ 1,000); narrative paragraphs in blocks 2 (×2), 4, 8 (≥ 3 required). CJK home ≥ 500 characters.
- **Home photo positions: 13** (P01–P13), no repeats; all visible in `?sp-static` (rail: 3 fully + 1 peeking).

### Comparison with the most recent themes (home block order)
| # | Toki Workshops | Nori Leadership | Miru Academy | Mitsuba Cargo | **Nobasu Growth** |
|---|---|---|---|---|---|
| 1 | framed window on night + solid vermilion panel + 3-segment booking pager | split photo-right + ink panel + sawtooth timeline foot | gradient strip with photo + week tiles | heavy headline + pill beside moving-subject photo | **rounded-left window, diagonal split, emerald viewfinder brackets, white docked tab, sector info bar** |
| 2 | narrow promise column | grey grain statement, stepped H2 | 3 track cards | outlined product cards | **statement + framed photo + three pills** |
| 3 | open ruled cells | editorial people rows | seam window | full-bleed photo bands with scrim | **peeking card rail with docked tabs** |
| 4 | parallax room band | ink chapter, numbered passages | mist band, 3 disc columns | pill label slide | **horizontal 5-node timeline line** |
| 5 | hairline rows (series) | parallax photo | parallax photo | — | **parallax street band with brackets + tab** |
| 6+ | ruled cells → night rows → dotted-leader fees → portrait rows → stories → FAQ → enrol window | 90-day ledger table → green pattern → price table → coach panel → journal → CTA | cobalt intake band | — | **dated rows with chips → fees panel on mint → portrait + people rows → questions → dark diagonal brief band** |
Why not alike: no pager, slider or booking bar (Toki); no sawtooth seam, no ink chapter and no 90-day **table** (Nori's 90 days is a ledger; ours is a horizontal line with nodes in block 4, not in the hero); no tiles or disc columns (Miru); no scrim headlines or product cards (Mitsuba). Our unique shapes: viewfinder brackets, the single diagonal seam (hero and brief band), white cut-corner tabs on photos, peeking rail, outlined chips on dated rows, pills.

---

## 5. Header, footer, global chrome
- **Header** (plan nav = centered): white, 96px (token c), sticky not required (no scroll listener); padding-inline 24px. Left: wordmark "Nobasu Growth" Sora 1.375rem 700 `#06140F` with a 20px emerald bracket-pair mark before it (our SVG: two opposite L-corners, not LIFULL's logo shape — corners TL and BR only). **Centre**: 6 anchor links Outfit 0.9375rem 600 `#1F1F1F`, gap 36px, centred on the viewport (grid `1fr auto 1fr`); hover: emerald 2px underline offset 8px. Right: small primary pill 200×48 "Send a store brief". On inner pages links point to `/#audit` etc. Exactly one top menu.
- < 960px: 64px bar, wordmark + "Menu" button; overlay as §3 mobile.
- Footer: §4 last row. Back-to-top: 60px white circle, shadow `0 0 20px rgba(0,0,0,.16)` (token d, the only shadow), emerald up-arrow + "Top" 0.625rem, fixed bottom-right 24px; plain anchor `#top`.

---

## 6. Inner pages (≥ 8 + post templates)
Every page: head window (§1 continuation) → sections with the §4 section head style → closing primary pill → footer. No sidebar.

1. **About** (`about`): head **P14** (the studio's shopfront on a Ghent-like canal street, morning). Story in 3 sections: 2018 Maren leaves a city agency after a decade of slide decks; why every audit starts with a walk; why only shops within 150 km. Principles as 3 link-box-style panels (no photos): "Walk before we write", "Mark up, don't redesign", "Leave it running without us". Milestones as dated rows with chips (2018 first walk; 2020 shelf and window kit added; 2022 Kwame joins, till reading; 2024 move to Korenlei 22; 2026 multi-shop audits). Photos: **P14** in the head and **P05** (crop) beside the story section; P12 is not used here. 3 link boxes at the end: The Audit / Briefs / Fees.
2. **The Audit** (`audit`): head **P15** (strategist with clipboard walking a pharmacy aisle). 5-node timeline (static copy of home block 4) with each node expanded to 60 words; "What you get at Day 14" list; "What we need from you" list; P07 is not repeated; **P03** crop beside the walk-day section. Primary pill.
3. **Briefs** (`briefs`): head **P09** crop (wider). The three dated rows, each followed by an expanded story: 120 words + owner quote + photo (**P10** Verde, **P11** Demir; Holm uses the head). Chips per row. Secondary pill "Read the fees".
4. **Fees** (`fees`): head **P07** crop. Same 6-row price list (identical to §0) + notes + payment terms + "What is not included" list + Questions (3 of 5). Primary pill.
5. **News** (`news`, posts page, empty content, role `posts`): head **P08** crop; posts as dated rows (date, category + tag chips, title, arrow) — the exact ref news layout.
6. **Single post / category / tag** (`single.html`, `archive.html`, `tag.html`): chips (category, tags) above title Sora 3.25rem 700 `#1F1F1F`, date, featured image 16:9 radius 8px with a small T2 tab (category name), text column 760px Outfit 1.0625rem/2; related posts as dated rows. `tag.html` copies archive with "TAG".
7. **Newsletter** (`newsletter`, **Field Notes** waitlist / early access): head **P16** (marked-up printouts and a green pen on a shop counter). 2 paragraphs (one letter a month from a shop floor; first access to the spring 2027 walk calendar), 4 chips "Windows · Shelves · Listings · Till notes", **newsletter slot**, privacy line.
8. **Contact** (`contact`, title "Send a store brief"): head **P17** (Priya at the studio desk with a brief on screen and paper). "What a good brief says" (3 short items), contact rows (address, email, hours, reply time, area), **contact form slot**, directions paragraph (tram stop "Korenmarkt", generic).
9. **Privacy**, 10. **Terms** (fees, payment, cancellation identical to §0), 11. **Thanks** (what happens next: Priya replies within 2 working days, then the 30-minute review call). Slim heads, no photos, no reveal on legal text.

Posts (4, each with category + tags, featured images from the list): "What a shop window says before the homepage does" (Field notes; windows) P06 · "Reading a till roll with the owner" (Field notes; till) P15 · "Shelf talkers that answer one question" (Field notes; shelves) P04 · "Spring 2027 walk calendar" (Studio; schedule) P14. Categories: Field notes, Studio.

---

## 7. Colour, type, tokens

### Palette (source + share)
LIFULL's system is white ground 55% / text `#1F1F1F` / orange `#ED6103` accent / border `#D2D2D2` / grey band `#F4F4F4` / tinted card `#FDF1E8`. We keep **every neutral exactly** (ground, text, border, grey band) and swap only the hue of the accent family to the plan row's emerald, adding the plan's deep green-black ground. Reason for the hue swap: plan row b46-4 fixes `#0B8F62` and "emerald / white on deep green-black" (palette_energy vivid); an orange accent would contradict the row. Relationships kept: one saturated brand colour used for headings, brackets, chips and pills; a pale tint of that colour for bands (cream → mint).

| Role | Hex | Source token | Use | Share (page / first screen) |
|---|---|---|---|---|
| Ground | `#FFFFFF` | (a) base, exact | default ground, header, tabs | 50% / 25% |
| Text | `#1F1F1F` | (a) text, exact | body, titles on light | text |
| Emerald | `#0B8F62` | plan row; role of `#ED6103` | H2 (≥ 24px), brackets, prices, timeline line, icons, outlines | 8% / 3% |
| Emerald deep | `#087A54` | `#0B8F62` −8% L for AA (5.3:1 on white) | small text in emerald (chips, lead lines, labels), primary pill fill | 2% / 1% |
| Deep green-black | `#06140F` | plan row | hero panel, brief band, footer, inner heads | 18% / 30% |
| Mint | `#EAF5F0` | role of tinted card `#FDF1E8` | bands (blocks 3, 7), form success | 15% / 0 |
| Grey band | `#F4F4F4` | (a) band, exact | thanks/legal page bands, input fill | 2% |
| Hairline | `#D2D2D2` | (a)/(d) border, exact | all 1px rules on light | — |
| Bright mint | `#35D69A` | ours (from stage-a) | outlines, chips, hover on dark only | < 1% |
Contrast: `#1F1F1F` on white 16.9:1; white on `#087A54` 5.3:1; `#0B8F62` on white 4.1:1 (only ≥ 24px or ≥ 18.66px bold); white on `#06140F` 19:1; `#35D69A` on `#06140F` 10:1; `#0B8F62` on `#06140F` 4.6:1.

### Type (font_direction = sans)
- Latin display: **Sora** (400, 600, 700). Latin body: **Outfit** (400, 500, 700). Both OFL, woff2 in `assets/fonts`, listed in theme-meta `fonts[].files` with licence; family names in readme.txt.
- zh-TW: display `"Sora", "Noto Sans TC", sans-serif` (bundled Noto Sans TC subset, sans (hei), weight 700 + 400); body `"Outfit", "PingFang TC", "Microsoft JhengHei", "Noto Sans CJK TC", sans-serif` (system, no bundled zh, no JP font).
- ja: display `"Sora", "Noto Sans JP", sans-serif` (bundled subset); body `"Outfit", "Hiragino Sans", "Hiragino Kaku Gothic ProN", "Yu Gothic", "Meiryo", sans-serif`.
- No serif/Mincho anywhere. Loaded via **theme.json `fontFamilies` + `fontFace`** (editor = front end); because style.css uses `:lang()`, copy `shared/inc/editor-lang.php` → `inc/editor-lang.php` and require it. zh/ja subsets via the Hokuto/Hada method.
- Sizes (theme.json presets): small 0.875rem (tags 14px, token b) · base 1rem (16px body, token b) · medium 1.125rem (card title 18/32, token b) · large 1.75rem · x-large 2.5rem (H2 40px, token b) · xx-large 3.5rem · huge **4.5rem** (H1; max ≥ 4.25rem ✓). Body Outfit 1rem/**2.0** weight 400 (token b 16/32; ref weight 500 → Outfit 400 reads equally heavy). H2 1.2, letter-spacing .04em (token b 1.6px). Card large title 2rem 700 .04em (token b 32px). Buttons 1rem 700 .04em. CJK headings ×0.75, CJK body line-height 1.85; fr/de `hyphens:auto`.

### Radius, borders, shadows (token d)
Window `10px 0 0 10px` (mobile 8px); photos 8px; T2 tabs `0 8px 0 0` / `0 4px 0 0`; pills 34px (68 tall) / 9999px; chips and link boxes 4px; circles for arrows (44px) and top button (60px). Borders 1px. One shadow only: the Top button.

---

## 8. Scroll and motion

| Effect | sp-* | Where | Source (reference) | Trigger / time / easing |
|---|---|---|---|---|
| Fade-up + stagger | `sp-reveal sp-reveal--up`, parents `sp-stagger` | section heads of blocks 2, 3, 4, 6, 8, 9; rail container (3); timeline node columns (4); dated rows (6); people rows (8); inner-page sections and rows | lifull.com `fadeUpAnime` (translateY 60px → 0) | IntersectionObserver class toggle (sp-scroll.js, as ref's common.js); `--sp-dur: .7s`, `--sp-dist: 30px` (ref 60px capped at 30), `--sp-ease: cubic-bezier(.23,1,.32,1)`; stagger .12s steps (default) |
| Left-to-right image wipe | `sp-reveal sp-reveal--wipe` + theme class `nb-wipe-x` | P02 (block 2), P09 (block 6), timeline line (block 4), Briefs page photos | lifull.com `imgShow` (`left` −100% → 0) | IO toggle; 1.1s `cubic-bezier(.77,0,.175,1)` (sp default); theme CSS changes only the hidden clip: `html.sp-js:not(.sp-no-motion) .nb-wipe-x.sp-reveal--wipe:not(.sp-in) > * { clip-path: inset(0 100% 0 0); }` (child, never the observed element) |
| Parallax | `sp-parallax` | block 5 street band P08 (`--sp-par:10%`, ≤781px 6%) — **primary**; hero photo P01 (`6%`, mobile 4%); block 10 P13 (`7%`, mobile 5%) | lifull.com hero `bgFadeInBlur` slow drift of the sky photo, translated to scroll | CSS scroll-driven `animation-timeline: view()`, JS IO + translate3d fallback; layer scale 1.18 |
- **Parallax (required)**: block 5 `nb-street`: outer full-bleed Group class `sp-parallax`, style `--sp-par:10%` (media ≤781px: 6%); background = `figure > img` P08 1440×600 `object-fit:cover`; foreground (brackets + white tab sentence) in a sibling inner Group, never inside the moving layer. Reference counterpart: LIFULL's hero sky photograph that drifts/blur-resolves behind fixed copy. `check-parallax.mjs` must show ≥ 6px drift on desktop and mobile, 0 with reduced motion.
- **Hero**: no `sp-reveal`. Only its own CSS keyframes on load (photo blur 6px→0 1.2s ease-out; brackets settle 16px→0 0.8s; tab translateX −24px→0 0.7s delay .3s), all disabled under `prefers-reduced-motion`, `html.sp-no-motion`, `?sp-static` and in the editor (final state). Plus the hero parallax.
- Never reveal: hero, price list, forms, FAQ answers, legal text, rail cards (only the rail container). Reveals below the fold ≥ 3 (planned ≈ 20). Max 3 effect kinds per page (up/stagger, wipe, parallax).
- Hover: pills arrow nudge 4px .3s ease; links colour .3s; `transition-delay:0s` on hover rules.

---

## 9. Images (17, Grok, one at a time; read each one)

IMAGERY = **photo** (stage-a). STYLE (exact string for every image):
`high-key documentary photograph, bright and realistic, soft natural daylight or gentle blue-hour light with warmly lit shop interiors, independent regional high-street shops (grocer, pharmacy, garden centre, bookshop, bakery, hardware), printed web pages and blank shelf cards marked up with a green pen, diverse adults in practical everyday clothes in white, navy, grey and deep green, candid unposed moments, gentle contrast, natural muted colours with touches of fresh green, 35mm lens, modern international small European town, no text, no readable letters or numbers, no logos, no brand names, no lettering on signs or windows, no Japanese elements`

No cutouts; ≤ 300 KB, ≤ 2000px wide; WebP; one readme credit line each.

| ID | Subject / composition | Ratio | Used on (once per page) |
|---|---|---|---|
| P01 | **KV**: blue hour outside a small independent shop with a glowing window; a woman strategist (40s, short dark hair, navy coat) on the right-centre holds a printed homepage (blank layout blocks, no readable text) flat against the glass and marks it with a green pen; the shop owner inside behind the glass looks at the page; left 20% = pavement and dusk sky (will sit under the diagonal), lower-left quadrant calm for the tab | 1.4:1 (1760×1260 → crop) | Home hero |
| P02 | owner and strategist walking slowly along a grocer's aisle, strategist looking at shelf edges, owner pointing | 4:5 | Home block 2 |
| P03 | close view of a shop window display from the pavement, a hand holding a blank card up to the glass | 1.63:1 | Home rail "Window"; Audit page (walk section) |
| P04 | shelf in a pharmacy, a hand placing a blank shelf talker card under a product row | 1.63:1 | Home rail "Shelf"; post "Shelf talkers" |
| P05 | printed homepage pages spread on a shop counter, green pen marks circling layout blocks (no readable text) | 1.63:1 | Home rail "Homepage"; About (story section) |
| P06 | smartphone in a hand outside a bookshop showing a blank map pin screen (no UI text), shopfront behind | 1.63:1 | Home rail "Listings"; post "What a shop window says" |
| P07 | the walk day: strategist with a clipboard counting customers at a bakery door in the morning, owner serving behind | 3:2 | Home block 4; Fees head (crop) |
| P08 | wide regional high street at dusk, a row of independent shops with lit windows, a few passers-by, no readable signs | 2.4:1 (2000×830) | Home block 5 (parallax); News head (crop) |
| P09 | hardware shop owner (woman, 50s, grey hair, work apron) at her repair counter with keys and tools, daylight | 4:5 | Home block 6 featured; Briefs head (crop) |
| P10 | garden centre owner (man, 40s) among plant tables writing a blank card for a plant | 1.63:1 | Home block 6 row; Briefs (Verde story) |
| P11 | baker (woman, 30s) placing bread loaves on a wooden morning counter, early light | 1.63:1 | Home block 6 row; Briefs (Demir story) |
| P12 | portrait of Maren (same woman as P01, daylight) leaning on a shop counter, calm, looking at camera | 4:5 | Home block 8 |
| P13 | strategist and owner at a laptop-free table in the back of a shop, papers with green marks between them, evening | 4:5 | Home block 10 (parallax) |
| P14 | the studio's small shopfront on a canal-side street in a European town, morning, plain door, large window | 3:2 | About head; post "Spring 2027 walk calendar" |
| P15 | analyst (man, 30s) and owner reading a long paper till roll together at a pharmacy counter | 3:2 | Audit head; post "Reading a till roll" |
| P16 | top-down: marked-up printouts, a green pen, a coffee cup and blank shelf cards on a wooden counter | 3:2 | Newsletter head |
| P17 | coordinator (woman, 30s) at a bright studio desk with paper briefs and a notebook, window light | 3:2 | Contact head |
Home uses **P01–P13** (13 positions, no repeats). Total 17. Faces of named people stay consistent where repeated (P01/P12 Maren).

---

## 10. Responsive rules
- **390px**: hero per §3 mobile; no vertical text, no absolutely positioned labels over text, no horizontal scroll (`html,body{overflow-x:clip}`).
- Rail (block 3): stays a horizontal scroll rail at all widths (cards 300px wide on mobile, 1.63:1), snap; arrows hidden < 782px; rail children never `sp-reveal`.
- Timeline (block 4): ≥ 782px horizontal line; < 782px the five nodes become a **horizontal-scroll strip** (each column 220px, line continues behind) — still horizontal, never a vertical timeline.
- Grids 5/7 and 6/6 collapse to one column < 960px, photo first.
- Dated rows: < 600px date + chips on line 1, title line 2, arrow right; thumbnails 96px.
- **Price list**: at ≥ 782px the panel is the full container width (1200px or 100% − 48px), grid `1fr auto`, price column `white-space:nowrap; text-align:right; min-width:160px`, never clipped or overflowing at 800 and 1280; < 600px each row stacks (name + included line, then price right-aligned on its own line). Any `<table>` (legal pages) stacks into label/value blocks on mobile.
- Inner heads: mobile panel first then photo 16:10 with diagonal top edge, brackets on photo only, tab in flow.
- Info bar chips wrap; brief band (block 10) stacks text then photo (diagonal top edge as hero mobile).

---

## 11. Forms (form contract v1 — `steps/form-contract-v1` exists)
- Copy `pipeline/assets/forms/shippress-forms.php` → `inc/`, its CSS and editor JS → `assets/` unchanged; `require_once` in functions.php. No fake forms, no mail/subscribe backend, no import-time plugin detection; slots are their own blocks; patterns keep literal markup with only the slot as a PHP island.
- **Contact** (`contact`, "Send a store brief"; this is also the booking/enquiry page): `shippress_form_slot( kind: contact )` under H2 "Your store brief", after the "What a good brief says" items and contact rows, column 760px on white. CF7 first, then WPForms. **Fallback** (buffered literal markup, unchanged class/href): primary pill `<a class="wp-element-button nb-pill" href="mailto:hello@nobasugrowth.example?subject=…">` "Send a store brief by email", subject "Store brief — Nobasu Growth", plus the line "Priya replies within 2 working days, Mon–Fri 09:00–17:30 CET." Never link back to /contact/.
- **Newsletter** (`newsletter`, standalone Field Notes waitlist page, not an alias of News): slot under the two paragraphs and chips, column 760px on white; also in the **footer** on every page (dark `#06140F`). MailPoet (explicit ID via `shippress_form_id`) then MC4WP; CF7/WPForms only via an explicit dedicated ID. No plugin: required `type=email` + submit, native mailto POST with the entered address, visible notice "Opens your email app. Send the request to join Field Notes; you are not subscribed yet."
- **Fields**: contact = name, email, shop name, town, sector select (Grocer / Pharmacy / Garden centre / Bookshop / Bakery / Hardware / Other), number of shops select (1 / 2–3 / 4 or more), "What isn't working?" textarea, website (optional, url), consent checkbox. Newsletter = email (+ consent if the plugin provides it).
- **Styling** (scoped to CF7, WPForms, MailPoet, MC4WP, Jetpack, `.wp-block-form`, `.sp-newsletter-fallback`; no global selectors): label Outfit 0.875rem 700 `#1F1F1F`; input/select height 52px, textarea 180px, surface `#F4F4F4`, 1px `#D2D2D2` border, radius 4px, placeholder `#6B6B6B`; checkbox/radio `accent-color:#087A54`; submit = primary pill (68px tall, radius 34px, `#087A54`, white 1rem 700); **focus** 2px `#0B8F62` outline offset 2px + border `#0B8F62`; **error** text and border `#C0352B` with message under the field prefixed "Error:"; **success** `#1F1F1F` text on `#EAF5F0` with 4px `#0B8F62` left edge.
- **Tokens light**: `--sp-form-accent: var(--wp--preset--color--emerald-deep)`, `--sp-form-on-accent:#FFFFFF`, `--sp-form-radius:4px`, `--sp-form-focus: var(--wp--preset--color--emerald)`, `--sp-form-surface: var(--wp--preset--color--grey-band)`, `--sp-form-text: var(--wp--preset--color--text)`. **Dark** (footer `#06140F`): surface `#FFFFFF`, text `#1F1F1F` inside fields, labels/notice white 85%, accent `#35D69A`, on-accent `#06140F`, focus `#35D69A` 2px, error `#FF8A80`, success edge `#35D69A` on `rgba(255,255,255,.06)`.
- **i18n semantic keys** in `inc/i18n/en.php` (then `L10N_SEMANTIC=1`; localised in zh-TW, ja, fr, de): `forms_email` "Your email address", `forms_subscribe` "Join Field Notes", `forms_mail_notice` (above), `forms_mail_subject` "Field Notes request — Nobasu Growth", `contact_email` "Send a store brief by email", `contact_subject` "Store brief — Nobasu Growth", field labels, newsletter intro and privacy line ("One letter a month from a shop floor. Unsubscribe any time; we never share your address.").
- **No `sp-reveal` on forms; never on the home first screen** (home's only slot is in the footer). `form-runtime-check.php` (five languages, no plugins) and `repo-gates.sh forms` must pass; check real CF7 at 390 / desktop on white and on the dark footer without submitting.

---

## 12. Similarity to the reference (target 80%)
| Dimension | lifull.com (token) | Nobasu Growth |
|---|---|---|
| Ground / band / text / border | `#FFFFFF` 55%, `#F4F4F4`, `#1F1F1F`, `#D2D2D2` (a) | identical values; + mint `#EAF5F0` for bands |
| Brand colour | `#ED6103` headings, brackets, pills, tags (a) | `#0B8F62` / `#087A54` in the same roles (plan row; reason §7) |
| Dark ground | none (sky photo wash) | `#06140F` hero panel (plan row) |
| Header | 96px white, logo left, nav right (c) | 96px white, wordmark left, nav **centred** (plan), pill right |
| Hero window | inset 24px left, flush right, radius 10px left (c, d) | identical; 640px tall |
| Brackets | 4 L, ~64×48, 8–10px, 40px inset (f) | 4 L, 64×48, 8px, 40px inset |
| Photo card + tab | photo right, flush edge; white tab radius `0 8px 0 0` (d, e) | diagonal photo right, flush edge; white tab 360×120 radius `0 8px 0 0` |
| Under-hero strip | Sprocket pale info strip | white info bar 96px with chips |
| Container / spacing | 1200px x120–1320; section bottom 184px; heading→content 64–80 (c) | 1200; 184 bottom; 64 |
| H2 | 40px/48 700 ls 1.6px brand colour (b) | Sora 40px/48 700 .04em emerald |
| Body | 16px/32 500 (b) | Outfit 16px/32 400 |
| Card title | 18px/32 700 (b) | Sora 18px/32 700 |
| Photo cards | 384×236 (1.63:1) radius 8 (e) | 384×236 radius 8 |
| Pills | 280×68 r34, 1px brand, 16px bold, arrow (d) | identical (secondary); primary filled emerald-deep |
| Chips / rows | 4px, 1px brand, 14px bold; dated rows with arrow, 1px `#D2D2D2` (d, f) | identical |
| Link boxes / arrows | 4px 1px `#D2D2D2`; 44px round arrows (d, f) | identical |
| Shadow | only Top button `0 0 20px rgba(0,0,0,.16)` (d) | identical |
| Motion | fadeUp 60px, imgShow left→right wipe, bgFadeInBlur 6px, fadeSlide 40px (g) | up 30px .7s; wipe left→right 1.1s; hero blur 6px 1.2s; tab slide 24px; + parallax 10/6/7% |
| Imagery | bright high-key people photography (e) | bright high-key documentary shop-floor photos |

---

## 13. Home acceptance checklist
- [ ] 1440×900: white 96px header with centred 6-link anchor menu and pill; window x24→1440, y96→736, radius 10px left only; `#06140F` panel left; P01 with diagonal edge x685 (top) → x562 (bottom); four emerald 8px brackets 40px inside the corners; white tab 360×120 bottom-flush at the diagonal foot; info bar y760–856 with "Shops we audit" + 6 outline chips + reply line + round arrow.
- [ ] H1 "Start at the shop floor." Sora 4.5rem white beside the photo, never on it; primary pill "Send a store brief" 280×68.
- [ ] All six KV items visible; load motion (blur-in, brackets settle, tab slide) only under `?sp-motion`; static/reduced = final state; no hero reveal.
- [ ] Saturated share ≤ 55% (target 25–40%); no full-bleed overlay hero; no form/table on the first screen.
- [ ] 390px: panel → photo (diagonal top) → tab in flow → wrapped chips; no vertical/absolute labels, no overlap, no horizontal scroll.
- [ ] Block order 1–10 as §4; 13 home photo positions P01–P13, no repeats; ≥ 250 English words, ≥ 3 narrative paragraphs.
- [ ] Rail with 4th card peeking, docked tabs, arrows + hairline; timeline is one horizontal line with 5 nodes (not a grid, not vertical); dated rows with outline chips and arrows; pills full-round.
- [ ] Fees: 6 rows identical to §0, full width ≥ 782, price nowrap right not clipped at 800/1280, stacked on mobile; no reveal.
- [ ] `sp-parallax` on block 5 (10%) passes check-parallax desktop + mobile, 0 under reduced motion; hero/brief parallax also move; ≥ 3 reveals below the fold; left→right wipe on P02/P09; no residual hidden elements.
- [ ] Footer Field Notes slot shows email + submit without plugins and the mailto notice; no reveal on forms.
- [ ] Fonts Sora / Outfit (+ Noto Sans TC/JP subsets, sans only) via theme.json fontFace; max 4.5rem; editor equals front end.
- [ ] One top menu; every CTA reads "Send a store brief"; numbers match §0.
- [ ] auto-gates (en, `1 1`) pass; pattern_source.py passes.
