# Design spec — Keisan Actuaries (keisan-actuaries) · stage 1

Row b42-5 · type **landing** · industry: independent actuarial consultancy (engagement-brief landing page) · five languages en, zh-TW, ja, fr, de.
Reference: https://www.nri.com/en (single reference; tokens in `brand/reference-tokens.md`, screens in `brand/ref/`).
**Imagery: photo** (stage-a IMAGERY: photo) → real-photography STYLE below, documentary, high-key.
Similarity target: ~80 % of the reference in colour relations, image presentation, motion, decoration and layout. Photos, copy and logo are our own; nothing of NRI's assets, text or logo is copied.

---

## 1. Signature techniques (borrowed, must be visible at a glance)

### T1 — Frosted card shelf docked on the hero photo (nri.com/en first screen)
- **Reference**: three equal translucent cards (white 40 %, r16, padding 16) in a row across the foot of the hero photo, each with a 100 × 100 square thumbnail left (r2–4), a 16/22.4 w700 title and 14/20 two-line text. Row sits inside the 1280 container, gap 16, on top of the pale photo. Swiper row with peeking next card on narrow screens.
- **Ours (home, hero)**: the card-row footer of the strip hero. Three cards — *Pricing review*, *Reserve opinion*, *Pension valuation* — each: 96 × 96 thumbnail r4 left (img-06/07/08), title Onest 16/22 w700 ink, 2 lines Public Sans 14/20 `#3D3645`, small chevron link "Read the brief scope". Card bg `rgba(255,255,255,.40)` + `backdrop-filter: blur(14px) saturate(1.1)`, 1 px border `rgba(255,255,255,.6)`, r16, padding 16, height 128. Row spans the full 1280 container (x 80–1360), gap 16, and **overlaps the lower edge of the photo strip by 40 px** (negative margin-top −40 px, z-index above the photo) so the frosted glass reads over the photo, exactly as on the reference.
- **Must not be diluted**: translucency (no solid white cards), three equal cards, square thumbnail left, overlap onto the photo. A solid card row below the photo = fail.
- **Inner pages**: About (three "how we work" cards on the about banner strip), Engagements (one card per engagement type docked on the page-head strip), Fees (three fee-group cards on the page-head strip), Newsletter (three "what each issue contains" cards). Same card component `.kz-frost`, same overlap −40 px on the page-head photo strip.

### T2 — Plum wedge band with a rising edge (nri.com/en "Services & Solutions" band, `ref/scroll-nri-1800.png`)
- **Reference**: full-width navy band whose top edge rises from lower-left to upper-right (~15°), statement in white set lower-right mixing 40 px key words with 24 px connector words, a framed diagram sitting above the slant on the right, a short paragraph + button on the white left above the slant.
- **Ours (home, "What a brief contains" band §B5)**: full-width band `#62586A` (deep plum-slate) with `clip-path: polygon(0 32%, 100% 0, 100% 100%, 0 100%)` on a **child** layer (never on an observed element) — rise ≈ 13–15° at 1440. White statement lower-right, right-aligned, max-width 760: "We price the risk, **write it down**, and **sign** what we can stand behind." — key words Onest 4.25rem/1.15 w500, connectors 1.5rem w400. Above the slant on the right, a framed figure: img-05 (printed loss triangle on the table, 4:3, r12, white 8 px frame, shadow `0 1px 4px rgba(0,0,0,.2)`) with three plum pill labels ("1 Data reading", "2 Pricing & reserves", "3 Signed opinion") layered on its left edge as HTML (not in the image). Left, on the ground above the slant: 4-line paragraph + one secondary button.
- **Must not be diluted**: the slant angle (≥12°), the full width, the dark-plum mass (≥ 340 px tall at 1440), white type mixing two sizes, figure crossing the slant.
- **Inner pages**: About (wedge band under the founding story with "Independent since 2014"), Engagements (wedge closing band), Fees (wedge band with "Fixed fee, written before we start"), Request a brief (contact; wedge band heading with the address and hours). Same `.kz-wedge` class, angle and type mix.

### T3 — Aurora panel carrying the CTA (nri.com/en owned-media panel, `ref/scroll-nri-3600.png`)
- **Reference**: 1120-wide r24 panel on white, ground of soft blurred pastel blobs (teal top-left, yellow top-right, pink bottom-left), lead + one navy full-width button (r12, 432 × 70) on the left, one white r24 feature card with a 400 × 210 r8 photo + title + dated line on the right.
- **Ours (home, closing request §B9)**: 1120 × ≈520 panel r24, ground `#FAF9FB` with three blurred radial blobs: pale lilac `#DCD3E6` top-left, pale sage-teal `#D3E6E2` top-right, pale rose `#EED8DD` bottom-left — each a `radial-gradient` 420 px, `filter: blur(60px)` on a pseudo-free child div (no CSS `content:` text). Left: eyebrow 14 px, H2 2.25rem, 2-line lead 18/30 w600, **the** CTA button "Request an engagement brief" full column width (max 432) × 70, r12. Right: white card r24 padding 16, img-12 400 × 210 r8, title "What arrives in the brief", dated line "Usually within 5 working days · Keisan Actuaries".
- **Must not be diluted**: blur (soft, no hard shapes), pastel only (no saturation > 0.35), white feature card overlapping nothing, r24.
- **Inner pages**: Notes (archive) top panel, Newsletter (signup panel—form sits on the panel's left), Thanks (confirmation panel), About (closing panel). Same `.kz-aurora`.

Supporting: dated hairline rows (date / tag / title, 1 px `#DDD6E3`, row 80–96 px) for notes on home §B8 and the Notes archive — from the NRI news list (`ref/scroll-nri-900.png`).

---

## Key visual concept

**(1) Reference first screen.** A pale, washed, soft-focus bright room; two small figures seen from behind (lower third, centre-right) look up at a luminous pale globe; the navy light-weight headline "Dream up the future." sits large at the upper-left haze with a bold lead and one navy button below; three frosted cards with square thumbnails form a shelf along the foot. Story: calm, forward-looking — "we look at what's ahead, together, quietly". Signature motion: slow and gentle — menu items fade up 10 px, card rows swipe with a peeking next card, header hides on scroll down.

**(2) Our translation (actuarial consultancy, same composition idea, same image type: photo).** Two actuaries seen from slightly behind and to the side at a long pale table in a daylit high-key office; one points at a printed loss column on a paper sheet, the other holds a pencil over a closed laptop; the "luminous object they look at" becomes the large printed loss triangle sheet in soft light. Story: "we look at the numbers together and write down what they say" — independent, calm, written. Same pale haze and lilac-cool grade as the reference's blue-white haze; people small and low in frame; pale upper area. Motion: slow photo parallax in the strip window (replaces the reference's still haze but keeps the slow/gentle mood), card shelf peeking snap row on mobile, text immediately visible.

**(3) KV checklist** (each item implemented and visible in the first screen at 1440 × 900):

| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Pale hazy room photograph, two small figures, glowing object | High-key documentary photo: two actuaries at a long table, one pointing at a printed loss column, pencil over closed laptop, lilac-grey grade | framed strip window, right 58 % of hero, r12, inset | sp-parallax `--sp-par: 8%` (mobile 5%) | img-01 |
| 2 | Navy 64 px light headline upper-left | Ink `#2A2430` H1 Onest 4.5rem/1.12 w400 "Risk, priced and set down on paper." | text column beside photo, left 38 % | none (hero no reveal) | — |
| 3 | Lead 18/30 w600 navy | 2-line lead Public Sans 18/30 w600 ink: "Independent actuarial advice for insurers and pension funds. One engagement brief, written before any work begins." | under H1 | none | — |
| 4 | Navy button + chevron, r8, 325 × 48 | Plum `#62586A` button "Request an engagement brief ›", r8, 325 × 52, shadow `0 1px 4px rgba(0,0,0,.2)` | under lead | hover lift −1 px + shadow `0 4px 12px rgba(42,36,48,.18)`, 150 ms ease | — |
| 5 | Three frosted cards with square thumbnails at the foot | Card-row: Pricing review / Reserve opinion / Pension valuation, white 40 % + blur, r16, 96 px thumbnails | docked under the strip, overlapping its lower edge by 40 px, full 1280 container | none on load (above fold); mobile = scroll-snap row | img-06, img-07, img-08 |
| 6 | Swiper pager dots + peeking card | <782 px: snap row, card width 86 %, next card peeks; three Ø8 dots (plum active, `#CFC7D6` inactive) as static decoration under the row | under card-row | native `scroll-snap-type: x mandatory`, 300 ms smooth | — |

Do not replace the scene with an abstract or a generic office stock image; the pointing hand, the printed column and the closed laptop with a pencil must be in img-01.

---

## 2. First-screen composition

**hero_composition: strip · hero_text: beside-photo · hero_footer: card-row · hero_fingerprint: strip/beside-photo/card-row**

- **strip**: the photo is a framed horizontal window, not full-bleed. At 1440: hero section bg `#EEEAF1` (haze), padding-top 32 below header, container 1280. Photo window occupies the right 58 % (≈ 742 × 520, aspect ≈ 10:7), r12, 1 px border `rgba(255,255,255,.7)`, inset from the container right edge by 0 and from the viewport by 80. Image inside is `object-fit: cover`, `object-position: 60% 55%`, so the two actuaries sit in the lower third. The window is a `sp-parallax` container (`overflow: clip`). A faint white wash gradient on the photo's left 20 % (`linear-gradient(90deg, rgba(238,234,241,.55), transparent 20%)`) ties it to the haze — the haze-wash look of the reference.
- **beside-photo**: H1, lead and CTA sit in the left text column (38 %, x 80–566), vertically centred to the photo, **never over the photo**. Eyebrow above H1: "Independent actuarial consultancy · since 2014" 14/21 w500 tracking .04em `#62586A`.
- **card-row**: the three frosted cards (T1) dock under the strip, overlapping the photo's lower edge by 40 px and the haze ground below; total hero height at 1440 × 900 ≈ 760 (header 88 + 32 + 520 + 88 card overhang + 32), so the cards are fully visible in the first screen.
- **Mobile 390**: stack — eyebrow, H1 (2.75rem), lead, CTA (full width), then photo window full container width (aspect 4:3, r12), then the card snap row overlapping the photo bottom by 24 px. No vertical text, no absolutely positioned labels over text. Forbidden: full-bleed photo with overlaid headline + bottom info bar.

---

## 3. Home blocks (landing longform, one conversion page)

Anchor menu (top bar, single menu): Advise · Brief · Fees · Team · Notes · **Request a brief** (button). Every CTA on the page is the same label and target: "Request an engagement brief" → `/request-a-brief/` (contact page). It appears in hero, §B5, §B7 and §B9 (4×).

| # | Block (anchor) | Purpose | Layout | Photos | Copy weight |
|---|---|---|---|---|---|
| B1 | Hero `#top` | KV, single CTA | strip/beside-photo/card-row (§2) | img-01 (strip), img-06/07/08 (thumbs) | H1 + 2-line lead + 3 cards × 2 lines |
| B2 | Lede `#advise-intro` | Who we are, independence | 2 columns 5/7: left section title "Independent by design" 2.25rem w500 tracking 2px; right two narrative paragraphs (≈ 45 + 40 words) | none | 85 words |
| B3 | Who we advise `#advise` | Three client types | hairline rows (NRI news-row form), each row 120 px: left 160 × 120 r8 photo, title 1.25rem w700, 2-line text, right chevron. Rows: General insurers / Life & health insurers / Pension funds & trustees | img-02, img-03, img-04 | 3 × 30 words |
| B4 | Brief figures `#brief-figures` | Numbers strip | 4 columns on `#FAF9FB`, numbers Onest 3rem w400 plum with sp-count: "5 working days" to brief · "1 fixed fee" · "3 reviewers per opinion" · "2014 independent since" | none | 4 labels |
| B5 | What a brief contains `#brief` | T2 wedge band | §1 T2: left paragraph + secondary button above slant; framed figure img-05 crossing the slant; white mixed-size statement lower-right; below statement (inside the band) a 5-item list in white 16/28: scope, data request, method, timetable, fixed fee | img-05 | 60 words + list |
| B6 | Parallax room band `#room` | Breathing space, documentary | full-width `sp-parallax` cover, height 520 (390: 360), img-09 (wide shot of the long table room) background; foreground a white r16 card bottom-left (max 420) with a 30-word quote from the principal | img-09 | 30 words |
| B7 | Fees `#fees` | Fixed fees | heading + 1-line intro; full-width fee table (§7) inside 1120; under it CTA button | none | 6 rows |
| B8 | Team & notes `#team` | People + latest notes | top: 7 people as a horizontal snap row of portrait cards (3:4, r12, 220 wide, name + role) — **one row, not a grid**; one group photo img-10 at left (5:4, r12) beside a 3-sentence paragraph. Below: "Notes" dated hairline rows (3 latest posts: date / tag / title) | img-10, img-11 (team at window, used in row header), post thumbs not shown | 50 words + rows |
| B9 | Request `#request` | T3 aurora panel, final CTA + newsletter slot | §1 T3 panel: left lead + CTA, right white feature card img-12. Under the panel (outside, on ground, 1120): slim newsletter row "Quarterly notes on reserving and pricing" + `shippress_form_slot` kind newsletter (see §11) | img-12 | 40 words |

Home photo positions: img-01, 06, 07, 08, 02, 03, 04, 05, 09, 10, 11, 12 = **12** (≥ 8). Home English ≥ 250 words with ≥ 3 narrative paragraphs ≥ 20 words (B2 ×2, B5, B6 quote, B8).

### Comparison with recent homes

| Theme | Home order | Keisan difference |
|---|---|---|
| Shako Training | slide hero → notice bar → intro → sticky day timeline → numbers → course row → parallax yard → fees table → stories → newsletter → visit | no slider, no timeline, no notice bar; strip hero with frosted shelf; wedge band |
| Kumori Layover | seam hero → lede → crew rows → booking steps → slider → parallax → rates → stories → roster → close | no steps grid, no slider; brief contents live in a slanted band |
| Taira Clinic | hero → problem → symptoms row → method rows → case → notes → news → close | no problem/symptom framing; client-type rows with photos |
| Hakuji Laboratory | hero → notices sheet → lab band → shade sheet → case types → upload steps → fees → team → notices → visit | no sheets; aurora CTA panel; single repeated CTA |

Not similar because: hero fingerprint strip/beside-photo/card-row is new among them; the wedge (clip-path slant) and aurora panel do not appear in any of the four; order is advise → brief → fees → people → request, a conversion funnel rather than visit/info.

---

## 4. Inner pages (≥ 8)

All inner pages open with a **page-head strip**: haze ground, title + 1-line lead left (40 %), framed photo window right (58 %, aspect 21:9, r12, sp-parallax 6 %), optional frosted card row docked −40 px (T1).

1. **About the firm** `/about/` — founding story (2014, why independent), how we work (T1 three frosted cards: Read the data / Price and reserve / Sign only what we can stand behind), T2 wedge "Independent since 2014", the seven people with bios (rows, not a grid), T3 closing panel. Head img-11.
2. **Engagements** `/engagements/` — five engagement types (pricing review, reserve opinion, pension valuation, capital model review, data-quality audit) as hairline rows with scope / typical duration; T1 cards on head; T2 closing wedge. Head img-13.
3. **Fees** `/fees/` — full fee table (§7), what is included, payment terms (50 % on brief acceptance, 50 % on delivery), T1 three fee groups; T2 wedge "Fixed fee, written before we start". Head img-14.
4. **Notes** (posts page, role `posts`, empty content) — archive with T3 aurora top panel and dated hairline rows; category/tag archives share the template (tag.html copied from archive.html).
5. **Article** (single) — 720 measure, date/tag line, featured image 16:9 r12, related notes as hairline rows. Demo post: "What a reserve opinion is, and what it is not" (category *Reserving*, tags *reserves*, *opinions*), featured img-15.
6. **Newsletter** `/newsletter/` — waitlist/early-access for the quarterly notes: T3 aurora panel with the newsletter form slot on the left and a white card listing what an issue contains; T1 cards (three issue topics). Head img-16.
7. **Request a brief** (contact) `/request-a-brief/` — what to send (line of business, data period, deadline), contact form slot with mailto fallback (§11), address, hours, T2 wedge heading with address. Head img-17.
8. **Privacy** `/privacy/` — plain legal text, no reveal, no photo.
9. **Terms of engagement** `/terms/` — plain legal text, no reveal.
10. **Thanks** `/thanks/` — T3 aurora panel confirmation, "What happens next" 3 lines, link to Notes.

Signature continuity: T1 on About, Engagements, Fees, Newsletter; T2 on About, Engagements, Fees, Request; T3 on Notes, Newsletter, Thanks, About (≥ 4 each).

---

## 5. Colour

Reference relation (tokens §a): white ground 55 %, pale blue haze ~70 % of first screen, deep navy `#00196E` as the only ink-colour mass (~6 % first screen), saturated share 1.8 %.
**Hue decision**: we keep the reference's exact relations, shares and lightness steps but shift the hue from navy to the plan's purple family (`#62586A`, 紫鼠). Reason: the catalogue plan assigns palette families per theme to avoid repeats; a navy corporate palette would collide with existing blue themes and with NRI's identity. Lightness of each role is within ±5 % of the reference role.

| Role | Ours | Reference token | Share (page) | Use |
|---|---|---|---|---|
| Ground | `#FAF9FB` | white `#FFFFFF` / alt `#FAFAFA` | 55 % | page bg |
| Haze | `#EEEAF1` | haze `#E0E0F0`/`#F0F0F0` | 20 % | hero, page heads, B4 |
| Primary plum-slate | `#62586A` | navy `#00196E` (buttons, band) | 10 % | buttons, wedge band, links |
| Deep plum | `#3B3445` | navy band darkest | 3 % | wedge gradient foot, footer |
| Ink | `#2A2430` | text `#222222` | 12 % | headings, body |
| Muted text | `#5E5666` | `#333333` | — | dates, captions |
| Hairline | `#DDD6E3` | light grey | — | rows, borders |
| Accent | `#B8794F` | mid-blue `#1B88D0` (small) | < 1 % | row markers, focus ring offset dot only |
| Aurora blobs | `#DCD3E6`, `#D3E6E2`, `#EED8DD` | pale teal / yellow / pink | inside T3 | blurred only |

First-screen saturated share (HSV s > 0.5, v > 0.25): target ≤ 5 %, hard limit 15 % (`scripts/check-first-screen.py`); plan note cap 30 %. Footer `#2A2430` with `#EEEAF1` text.
Button contrast: white on `#62586A` = 6.6:1.

## 6. Type (font_direction: **sans**)

Latin headings and body sans; CJK Noto Sans TC / Noto Sans JP (黑體). No serif / 明體 anywhere.
- Display: `"Onest", "Noto Sans TC", "Noto Sans JP", system-ui, sans-serif` (zh-TW: `:root:lang(zh*)` display stack starts `"Onest", "Noto Sans TC", …`; ja: `"Onest", "Noto Sans JP", …`).
- Body: `"Public Sans", system-ui, -apple-system, "Segoe UI", sans-serif`; zh-TW body: `"Public Sans", "PingFang TC", "Microsoft JhengHei", sans-serif` (no bundled zh/ja font in body, per repo gate); ja body `"Public Sans", "Hiragino Sans", "Yu Gothic", sans-serif`.
- Load all via theme.json `fontFamilies` + `fontFace` (Onest 400/500/700 woff2, Public Sans 400/600/700 woff2, Noto Sans TC & Noto Sans JP subset woff2 for headings — use the Hokuto/Hada substitute subset method); editor and front end must render the same faces; copy `shared/inc/editor-lang.php` if any `:lang(` rule exists. List every file in theme-meta `fonts[].files` with licence (OFL).

| Token | Size / line-height / weight / tracking | Source token |
|---|---|---|
| Hero H1 | 4.5rem (72 px) / 1.12 / 400 / .2px (390: 2.75rem) | ref H1 64/86.4 w400 tracking .4px (scaled to reach ≥ 4.25rem) |
| Wedge key words | 4.25rem / 1.15 / 500 | ref band 40 px mixed with 24 px |
| H2 section | 2.25rem (36 px) / 1.3 / 500 / 2px | ref section titles ≈ 36 w500 tracking 2px |
| H3 / card title | 1rem–1.25rem / 1.4 / 700 | ref card title 16/22.4 w700 |
| Lead | 1.125rem / 1.69 (30.4 px) / 600 / .2px | ref lead 18/30.4 w600 |
| Body | 1rem / 1.5 (24 px) / 400 | ref body 16/24 |
| Nav | .875rem / 1.5 / 500 | ref nav 14/21 w500 |
| Small / card text | .875rem / 1.43 | ref card text 14/20 |
| Button | .9375rem / 1 / 700 / .04em | ref buttons 14–16 w700 tracking .56–.64px |
CJK: sizes × 0.75 for display, body line-height 1.85; de/fr `hyphens: auto`. Largest theme.json size ≥ 4.25rem (`xx-large` 4.5rem).

## 7. Fees table and responsive rules

Fee table (fixed, identical everywhere):

| Engagement | Fixed fee |
|---|---|
| Engagement brief (scoping, data request, method, timetable) | No charge |
| Pricing review — one line of business | €9,800 |
| Reserve opinion — annual, signed | €14,500 |
| Pension scheme valuation — triennial | €18,900 |
| Capital model review | €22,000 |
| Data-quality audit | €6,400 |

- ≥ 782 px: table **full width of its 1120 container**; name column wraps; price column `white-space: nowrap; text-align: right; width: 1%`, never clipped or overflowing (check at 800 and 1280). Rows 64 px, hairline `#DDD6E3`, price Onest 1.25rem w500 plum.
- < 782 px: every table becomes stacked rows (name on one line, price below/right on its own line, `display:block`), no horizontal scroll.
- 390 px first screen: no vertical text, no absolutely positioned labels overlapping text; card shelf is a snap row; the wedge figure's pill labels become a static list under the figure; wedge clip rise reduced to 18 % height.
- No horizontal overflow at 390 and 1280; header becomes top bar + menu toggle (one menu only).

## 8. Images (14, unified STYLE)

STYLE (identical for every image):
`High-key documentary photograph, bright airy daylit modern office, soft window light, desaturated cool-neutral grade with a faint lilac-grey cast, pale near-white upper area, people small and low in frame, natural unposed moments, shallow depth of field, international diverse adults in plain business-casual clothing, no text, no numbers legible, no logos, no brands, no screens with content, no Japanese elements`

| id | Subject / composition | Used in (page · block) | Home |
|---|---|---|---|
| img-01 | Two actuaries at a long pale table seen from slightly behind; one points at a printed loss column on a paper sheet, the other holds a pencil over a closed laptop; wide 10:7, people lower third, pale wall above | Home · B1 strip | ✔ |
| img-02 | Underwriter and actuary reviewing printed claim tables at a standing desk, 4:3 | Home · B3 general insurers | ✔ |
| img-03 | Two colleagues in a quiet meeting room with folders, one taking notes, 4:3 | Home · B3 life & health | ✔ |
| img-04 | Pension trustee board, three people at a round table with papers, window behind, 4:3 | Home · B3 pension funds | ✔ |
| img-05 | Overhead close view of a printed loss triangle sheet, a pencil and a ruler on pale wood, 4:3 | Home · B5 wedge figure | ✔ |
| img-06 | Hands with a pencil over a printed rate table, square | Home · B1 card 1 | ✔ |
| img-07 | Stack of bound reports with a fountain pen, soft light, square | Home · B1 card 2 | ✔ |
| img-08 | Older and younger colleague discussing a printed chart by a window, square | Home · B1 card 3 | ✔ |
| img-09 | Wide empty long table room in morning light, chairs pushed in, papers, 21:9 | Home · B6 parallax | ✔ |
| img-10 | Team of seven standing casually near a window, small in frame, 5:4 | Home · B8 team | ✔ |
| img-11 | Two people talking at a window bench with coffee and papers, 4:3 | Home · B8 row header; About head | ✔ |
| img-12 | Person writing a letter-style brief at a desk, closed laptop beside, 400:210 | Home · B9 feature card | ✔ |
| img-13 | Wide office with a whiteboard (blank) and two people pointing, 21:9 | Engagements head |  |
| img-14 | Calculator, printed invoice-like sheet (no legible text) and pen, 21:9 | Fees head |  |
| img-15 | Actuary reading a report in an armchair by a window, 16:9 | Article featured |  |
| img-16 | Envelope and printed quarterly note on a table, morning light, 21:9 | Newsletter head |  |
| img-17 | Reception area of a small calm office, plant, empty chairs, 21:9 | Request a brief head |  |

17 images total (12 on home). No cut-outs. ≤ 300 KB, ≤ 2000 px, webp. Same page never repeats an image (About uses img-11 only in head; home uses it once in B8). B8 people cards are text cards (name, role, initials monogram on haze) — no extra portrait photos, keeping the total within 18.

## 9. Fixed facts (identical across home, inner pages and five languages)

- Name: Keisan Actuaries. Founded **2014**. Address: **Level 4, 12 Harbour Row, Northgate** (fictional, international-neutral). Hours: **Mon–Fri 09:00–17:30**, closed weekends and public holidays. Email: hello@keisan-actuaries.example.
- People (7): **Mira Okafor** — principal actuary, founder; **Tomas Lindqvist** — reserving lead; **Priya Raman** — pricing lead; **Daniel Ferreira** — pensions lead; **Hana Kovač** — capital models; **Samuel Achebe** — data & audit; **Lea Moreau** — engagement coordinator.
- Process (4 stages, written in prose / the wedge list, **not** a step grid): Request → Engagement brief within **5 working days** (free) → Work at the fixed fee → Signed opinion reviewed by **3** actuaries.
- Fees: §7 table (6 items).
- Stories (3, fictional anonymised): a regional motor insurer's reserve opinion (8 weeks); a mid-size pension scheme triennial valuation (10 weeks); a health insurer's pricing review for a new product line (6 weeks). Used in Engagements and one in B6 quote context; no claims of guaranteed outcomes, no real clients.
- Newsletter: quarterly "Keisan Notes", four issues a year.

## 10. Scroll motion (sp-scroll; ≤ 3 kinds; hero has no reveal)

| Effect | sp-* class | Where | Source (stage-a teardown) | Trigger / time / easing |
|---|---|---|---|---|
| Fade-up with stagger | `sp-stagger` parent + `sp-reveal sp-reveal--up` children, `--sp-dist: 10px` | B3 client rows, B8 notes rows, inner T1 rows below fold (not the hero shelf, not snap-row children) | nri.com menu `animationItem` opacity .1→1, translateY 10 px, per-item stagger | IntersectionObserver, 0.6s (`--sp-dur: .6s`), `cubic-bezier(.2,.7,.2,1)`, 0.12s steps |
| Count-up | `sp-reveal sp-count` | B4 four figures | ours (added) | IO, 1.2s easeOutCubic |
| Parallax | `sp-parallax` | B1 hero strip window (img-01) `--sp-par: 8%`; B6 room band (img-09) `--sp-par: 10%`; inner page-head windows `--sp-par: 6%` | ours (added; reference haze is still — we keep its slow, gentle mood) | CSS `animation-timeline: view()`, linear; fallback IO + translate3d |

Wedge statement (B5) uses `sp-reveal sp-reveal--up` (same kind as row 1). Not used: wipe, zoom, marquee. Fee table, forms, legal text: no reveal. Header is static (no custom scroll listener; reference hide-on-scroll is not reproduced).

**Parallax (required)**: B1 hero — container = the strip window figure (class `sp-parallax`, `overflow: clip`), moving layer = its direct `img` (img-01), foreground text is outside the window (beside it), the frosted cards are siblings outside the moving layer. `--sp-par: 8%` desktop, `5%` at < 782 px (kept on mobile). B6 — Cover block `sp-parallax`, background img-09, foreground white quote card, `--sp-par: 10%` desktop / `6%` mobile. Reduced-motion, `?sp-static`, editor: no movement. Must pass `check-parallax.mjs` (≥ 6 px delta, 0 under reduced motion).

## 11. Forms (form contract v1 — `steps/form-contract-v1` present)

- Copy `pipeline/assets/forms/shippress-forms.php` → `inc/`, CSS/editor JS → `assets/` unchanged; require from functions.php.
- **Request a brief** (contact) page: after the "What to send" list, a PHP island `shippress_form_slot( array('kind'=>'contact','fallback'=>$fallback) )` where `$fallback` is the buffered literal mailto button "Email the request" → `mailto:hello@keisan-actuaries.example?subject=…` (subject via `_t('contact_subject')`). CF7 first, then WPForms; otherwise the mailto button stays. It must not link to its own /request-a-brief/. No other booking page exists.
- **Newsletter** page (standalone, not an alias of Notes) inside the T3 aurora panel left column, and the **home B9 subscribe row** and **footer** subscribe line: `shippress_form_slot( array('kind'=>'newsletter','email'=>'hello@keisan-actuaries.example','label'=>_t('forms_email'),'submit'=>_t('forms_subscribe'),'notice'=>_t('forms_mail_notice'),'subject'=>_t('forms_mail_subject')) )`. MailPoet (explicit id) → MC4WP → optional CF7/WPForms by explicit id only. Without plugins: required `type=email` field + submit, native mailto POST, notice "Opens your email app. Send the request to join Keisan Notes; you are not subscribed yet."
- Fields: contact (plugin form) name, organisation, email, line of business, message; newsletter: email only (+ plugin consent checkbox if provided).
- Tokens (style.css): `--sp-form-accent: var(--wp--preset--color--primary)` (#62586A), `--sp-form-on-accent: #FFFFFF`, `--sp-form-radius: 8px`, `--sp-form-focus: 0 0 0 3px rgba(98,88,106,.35)`, `--sp-form-surface: #FFFFFF`, `--sp-form-text: #2A2430`; inputs 48 px tall, 1 px `#CFC7D6` border, label 14 w600. Error `#9B2F3A` text + border, success `#2F6B55`. Dark ground (footer `#2A2430`): `--sp-form-surface: #3B3445`, `--sp-form-text: #FAF9FB`, `--sp-form-accent: #EEEAF1`, `--sp-form-on-accent: #2A2430`, focus `0 0 0 3px rgba(238,234,241,.5)`. Scoped to plugin classes / `.sp-newsletter-fallback` only.
- Five-language strings (en, zh-TW, ja, fr, de) for `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email`, `contact_subject`, added to inc/i18n/en.php first, extracted with `L10N_SEMANTIC=1`.
- Forms never in the home first screen; never `sp-reveal`.

## 12. Similarity table

| Dimension | Reference (token) | Keisan |
|---|---|---|
| Ground / haze | `#FFFFFF` 55 %, haze ≈ `#E0E0F0` ~70 % first screen | `#FAF9FB` 55 %, `#EEEAF1` hero/page heads |
| Ink mass colour | navy `#00196E` ~6 % first screen | plum `#62586A` ~6 % first screen (hue shift, reason §5) |
| Saturated share first screen | 1.8 % | ≤ 5 % |
| H1 | 64/86.4 w400 tracking .4px | 72/80.6 w400 tracking .2px |
| Lead | 18/30.4 w600 | 18/30.4 w600 |
| Section title | 36 w500 tracking 2px | 36 w500 tracking 2px |
| Body | 16/24 | 16/24 |
| Container / section gap | 1280, 120 px | 1280, 120 px (390: 72 px) |
| Wide panel | 1120 inset | 1120 inset (aurora, fees) |
| Buttons | r8 325×48 / r12 420×70, w700, shadow 0 1px 4px .2 | r8 325×52 / r12 432×70, w700, same shadow |
| Hero cards | white 40 %, r16, pad 16, 100 px thumb | white 40 % + blur 14, r16, pad 16, 96 px thumb |
| Panels | r24 | r24 |
| News rows | 77–100 px, 1 px hairline | 80–96 px, 1 px `#DDD6E3` |
| Band | navy wedge ≈ 15°, 40/24 px mixed type | plum wedge 13–15°, 68/24 px mixed type |
| Aurora | blurred teal/yellow/pink on white | blurred lilac/sage-teal/rose on `#FAF9FB` |
| Pager | 3 dots Ø8 navy/grey | 3 dots Ø8 plum/`#CFC7D6` (mobile) |
| Card rows | Swiper 1.125→3 per view, gap 16 | scroll-snap 1.16 per view mobile, 3 desktop, gap 16 |
| Motion | items fade up 10 px, ≈ 400 ms ease-out | sp-reveal--up 10 px, 600 ms `cubic-bezier(.2,.7,.2,1)` |
| Parallax | none (still haze) | hero 8 %, room band 10 % (required by pipeline) |
| Hero composition | full-bleed haze + overlaid headline + cards | strip window + text beside + docked card-row (row requirement) |

## 13. Home acceptance checklist

- [ ] First line of hero = strip/beside-photo/card-row; text never over the photo; not full-bleed.
- [ ] img-01 shows two actuaries, a pointing hand on a printed column, a pencil over a closed laptop; high-key lilac-grey.
- [ ] Three frosted (40 % + blur) r16 cards with 96 px thumbs overlap the photo bottom by 40 px; visible in 1440 × 900 first screen.
- [ ] H1 ≥ 4.25rem Onest w400 ink; theme.json max size ≥ 4.25rem.
- [ ] Plum wedge band with ≥ 12° rise, white two-size statement lower-right, framed img-05 crossing the slant.
- [ ] Aurora r24 panel with blurred pastel blobs, CTA button 70 px tall, white feature card img-12.
- [ ] Same CTA label + target in hero, B5, B7, B9; single top menu with anchors.
- [ ] ≥ 8 (planned 12) distinct images on home; none repeated; 0 cut-outs.
- [ ] ≥ 250 English words, ≥ 3 narrative paragraphs ≥ 20 words; fees and facts match §7/§9.
- [ ] Fee table full width ≥ 782 px, price nowrap right, stacked on mobile.
- [ ] sp-parallax on hero window and B6 pass check-parallax (desktop + mobile); no reveal in hero; ≤ 3 effect kinds.
- [ ] First-screen saturated share ≤ 15 % (target ≤ 5 %).
- [ ] 390 px: no overflow, no vertical/absolute labels over text, card shelf snap row.
- [ ] Newsletter slot under B9 panel (not in first screen), no reveal; footer slot on dark tokens.
- [ ] Fonts identical in editor and front end (en, zh-TW); CJK uses Noto Sans TC/JP, never serif.
