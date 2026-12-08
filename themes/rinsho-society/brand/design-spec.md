# Rinsho Society — Design spec (stage 1)

Theme: **Rinsho Society** (`rinsho-society`), plan row b51-6. A professional association for clinical research associates (CRAs, study coordinators, trial assistants) who usually learn new guidance from a forwarded PDF. Type **business** (WooCommerce-compatible, not required). Archetype editorial-magazine, page structure **notice-feed**: the home page is a society notice board — dated, numbered notices with a PDF chip — plus one way to join.
Five languages: en, zh-TW, ja, fr, de. Palette energy **quiet** (fuji-nezumi mauve #6B5E78). Font direction **serif**. Imagery **photo** (film-grain documentary).

Main reference: **https://www.socra.org/** (same industry). Secondary: **https://www.aacr.org/** (announcement band + three flat link tiles only). Measurements: `brand/reference-tokens.md`, cited as tok(a)…tok(g). Captures: `brand/ref/socra-first.png`, `brand/ref/aacr-first.png` (socra returned 403 after the first capture; no scroll captures exist).
We borrow structure, techniques, colour relationships, measurements and the key-visual concept. We do **not** reuse any reference image, copy, icon, logo or whole-page layout; every photo is generated for us, every sentence is ours, every institution wordmark is fictional and set in type.

---

## 1. Borrowed signature techniques (all three obvious at a glance — never "soften" them)

### T1 — Inset ink statement panel under a full-bleed photo (bleeds right, gradient foot strip)
- **Source:** socra.org first screen (`socra-first.png`, y 589–870): a deep solid panel that **starts 173 px in from the left (12 %) and runs off the right edge**, under a full-width picture area; panel radius 0, padding 45 px, society name in bold + three-line mission + one amber pill with a circle-arrow; a **dark → violet gradient strip occupies the bottom-right ~55 % of the panel** (y 805–870) and a pale lavender fade continues under it. tok(a), tok(c), tok(d), tok(f).
- **Ours (home H1, and again H5):** panel `rs-inkpanel` = Group, background **#2A2431**, `margin-left: 12%` (173 px at 1440), right edge flush to the viewport (alignfull, no right padding outside), radius **0**, padding **44px 48px 76px** (bottom leaves room for the strip). Placed **directly under** the photo (no overlap, no negative margin).
  - Foot strip `rs-inkpanel__strip`: absolute inside the panel (decorative, `aria-hidden`, no text) — `right:0; bottom:0; width:55%; height:40px; background: linear-gradient(90deg, #2A2431 0%, #6B5E78 55%, #A99FB4 100%)`. Under the panel a 14 px pale fade band `linear-gradient(90deg, transparent 45%, #E4DFE8 100%)` (only right part tinted), as socra's lavender fade.
  - Content: H1 society name, lede (≤ 3 lines at 1440, max-width 820 px), then one row: amber pill + a white text link.
- **Do not dilute:** the left inset must stay 12 % (not centred, not full width); the panel must bleed off the right edge; the colour must stay ink #2A2431 (never pale, never transparent over the photo); the gradient strip must be visible (≥ 36 px tall, ≥ 50 % width); no rounded corners; no text placed on the photo.
- **390 px:** `margin-left: 6%` (≈24 px), still flush right; padding 28px 24px 56px; strip 60 % wide × 28 px. Strip is a decorative child (not text), so no text overlap.

### T2 — Corner-docked join tab (the single repeated CTA)
- **Source:** socra.org "Membership" tab: a solid tab hanging from the very top-right corner of the page, top edge touching the viewport, **only the bottom-left corner rounded (radius 0 0 0 28 px)**, gradient fill, white 20 px 600 label (tok(d), tok(f)).
- **Ours:** `rs-jointab` — link button "**Join the society**" (wording never changes sitewide), **232 × 56 px** at ≥ 960, flush to the top edge and the right edge of the viewport (header tier 1, last item), `border-radius: 0 0 0 28px`, background `linear-gradient(90deg, #6B5E78 0%, #8A7D97 100%)`, label Nunito Sans 700 1.0625rem #FFFFFF, letter-spacing .01em, small circle-arrow glyph (inline SVG, 18 px, white outline) 10 px right of the label. Hover/focus: background #4A3F56, 0.2 s ease-in-out; focus ring 2 px #F4F2F5 offset −4 px (inside).
  - Href: home → `#join`; inner pages → `/membership/`.
  - The same tab shape is **docked to the top-right corner of** the membership/fee panel (home H8), the congress registration panel (Congress page), the Membership page fee panel and the Newsletter page panel: absolute `top:0; right:0` inside its panel (panel has `position:relative`), same size, same radius, same label (on Newsletter: "Join the society" too — never a different wording).
- **Do not dilute:** never a full pill, never all four corners rounded, never moved inside the header container; it touches the viewport/panel corner.
- **390 px:** header tab 112 × 44 px, label "Join" (`rs-jointab__short`, the long label visually hidden but kept for screen readers via `aria-label="Join the society"`), radius 0 0 0 20 px. Panel-docked tabs on mobile become **normal-flow** blocks at the top of the panel, aligned right, 100 % width max 240 px (no absolute positioning at <782 px).

### T3 — Two-tier header with a slim tonal gradient strip
- **Source:** socra.org header: tier 1 (indigo, 210 px) brand + main links; **tier 2 a 60 px gradient strip (amber → teal → violet)** carrying secondary links (tok(a), tok(c)).
- **Ours (overlay, row nav = overlay):** header is absolutely placed over the hero photo on home (`position:absolute; inset:0 0 auto 0; z-index 10`), solid on inner pages without a head photo.
  - **Tier 1** height **76 px**, background `linear-gradient(180deg, rgba(42,36,49,.62) 0%, rgba(42,36,49,0) 100%)` on the photo; content: wordmark "Rinsho Society" (Cormorant Garamond 600 1.5rem #FFFFFF, small fleuron-free; tiny "est. 2011" Nunito Sans 600 .6875rem uppercase .12em under it), the **one** navigation menu (Notices · Guidance · Reading circles · Congress · About · Contact; Nunito Sans 600 .9375rem #FFFFFF, gap 28 px), language switcher, then T2 tab at the far right corner.
  - **Tier 2** height **36 px**, full width, background `linear-gradient(90deg, #C8934E 0%, #A99FB4 38%, #6B5E78 100%)` at opacity .94; content is **not a menu**: a single line "Latest: Notice No. 214 · 1 Dec 2026 — Risk-based monitoring: what the revised guidance asks of site visits →" (Nunito Sans 600 .8125rem, #2A2431 on the amber/grey left part via a left-aligned text block; contrast on #A99FB4 ≥ 4.5:1 with #2A2431 ✔), linking to the notice. Right end: "Next congress: Eastmere, 15–17 Sep 2027". On inner pages the left text becomes the breadcrumb line ("Society › Notices › No. 214").
  - Only one menu exists (rule: one top menu). Tier 2 is an editable Group with paragraphs/links written in block markup (no CSS `content:`).
- **Do not dilute:** both tiers must be visible on every page; the strip keeps the three-stop warm→grey→mauve gradient; not reduced to a 1 px line.
- **< 960 px:** tier 1 64 px (wordmark + menu toggle + short tab); tier 2 32 px showing only "Notice No. 214 · 1 Dec 2026 →" (single line, `white-space:nowrap; overflow:hidden; text-overflow:ellipsis`). Normal flow inside the absolute header; nothing overlaps hero text (hero text lives in the panel below the photo).

### Supporting details (required, not counted as signatures)
- **Member-institution logo row** (row hero_footer = logo-row): six fictional institution names set in type (no image logos), hairline cells — see §3.
- **aacr announcement band** (home H3 top): full-width 104 px band, mauve gradient `linear-gradient(90deg, #6B5E78 0%, #4A3F56 100%)` with a fine diagonal hairline texture (`repeating-linear-gradient(135deg, rgba(255,255,255,.05) 0 1px, transparent 1px 9px)`), one centred sentence in Cormorant 500 1.75rem #FFFFFF (aacr.org "Fund the Future…" band, y 638–742).
- **aacr flat three-tile row** (home H3): three tiles 380 px wide, gap 16 px, each with a 56 px solid header bar (label Nunito 800 .9375rem uppercase .04em #FFFFFF on #4A3F56, slight shadow `0 2px 6px rgba(42,36,49,.18)`), photo 4:3 under it, 2-line text and a link (aacr.org three tiles y 832–900).
- **PDF chip** on every notice: `PDF · 14 pp` — 26 px tall, radius 3 px, 1 px #6B5E78 border, Nunito 700 .75rem #4A3F56, small page glyph.

### Continuation into inner pages (each technique on ≥ 4 inner pages)
| Inner page | T1 inset ink panel | T2 corner tab | T3 two-tier header |
|---|---|---|---|
| About | head: 21:9 photo strip (img-16, 420 px) + inset ink panel with page H1 + lede | header | ✔ breadcrumb in tier 2 |
| Notices (posts list) | head: photo strip img-02 + inset panel "Notices" + count line | header | ✔ |
| Guidance library | head: photo strip img-03 + inset panel | header | ✔ |
| Reading circles | head: img-04 + inset panel | header | ✔ |
| Annual congress 2027 | head: img-07 (sp-parallax) + inset panel with dates | header + docked on registration panel | ✔ |
| Membership & fees | head: img-10 + inset panel | header + docked on fee panel | ✔ |
| Newsletter (Monday digest) | — (pale page head) | header + docked on the digest panel | ✔ |
| Contact | head: img-14 + inset panel with address | header | ✔ |
| Council & editors, Member stories, Help desk, Events | head: own photo + inset panel | header | ✔ |
Inner head rule: photo strip `height: clamp(240px, 34svh, 420px)`, full-bleed, r0; header overlays it exactly as on home; inset panel directly below, same 12 % inset, H1 3.25rem, lede ≤ 2 lines, gradient foot strip always present.

---

## Key visual concept

### (1) Reference first screen — concept, story, signature motion
socra.org opens with (a) a wide picture area across the top, under a tall indigo two-tier header with a rainbow gradient strip and a corner "Membership" tab, then (b) a deep ink-violet solid panel inset from the left and bleeding right, carrying the society's full name, a three-line mission and an amber "Learn More" pill, with a violet gradient strip running out under its right half. Story: **"one society — one place to learn, be certified and belong; the door to join is always in the corner."** Signature motion: none observed (403 blocked scroll capture); the page is static and confident — the movement idea we add is a slow parallax of the top picture so the solid panel reads as the fixed "floor" the society stands on.

### (2) Our translation — same composition, same motion idea, same picture role, this industry
Top half: a **film-grain documentary photograph of a congress registration desk** — a long table with rows of hanging lanyards and blank name badges, a volunteer handing a badge to a delegate, a tall fabric city banner (blank, no text) soft out of focus behind, morning window light; mauve-grey grade. It tells "**this is where you arrive and get your name**" — the society as the place you belong, not an inbox of forwarded PDFs. Bottom half: the ink panel with **"Rinsho Society"** and the promise **"New guidance, read together."**, the amber join pill, the tonal gradient foot strip, then a row of six member-institution wordmarks — the institutions that already "registered at the desk". Motion: the desk photo drifts slower than the page (sp-parallax 8 %), the panel and logo row stay solid. Same composition (picture above, inset solid panel bleeding right, corner tab, two-tier header), same picture role (one large real photo), same imagery type (photo).

### (3) KV checklist (every item implemented in the first screen and visible at 1440 × 900 without scrolling)
| # | Reference element | Our counterpart | Position (@1440×900) | Motion | Image |
|---|---|---|---|---|---|
| 1 | Large full-width picture area above the panel | Film-grain registration-desk photo, full-bleed, r0, focal point 50 % 42 % | y 0–540, x 0–1440 | `sp-parallax`, `--sp-par: 8%` (390: 6 %) | img-01 hero-registration-desk |
| 2 | Deep solid statement panel inset 173 px from left, bleeding right | Ink #2A2431 panel, left 12 %, flush right; H1 "Rinsho Society" + lede | y 540–836, x 173–1440 | none (solid floor) | — |
| 3 | Amber pill with circle arrow | Sand-amber #C8934E pill "Join the society" + circle arrow → `#join`; plus white text link "Read Notice No. 214" | inside panel, row under lede | colour change 0.2 s on hover | — |
| 4 | Violet gradient strip under the panel's right half + pale fade | Gradient strip #2A2431→#6B5E78→#A99FB4, right 55 %, 40 px; 14 px pale fade under it | y 796–836 (strip), 836–850 (fade) | none | — |
| 5 | Corner "Membership" tab, rounded bottom-left only | T2 tab "Join the society", 232 × 56, r 0 0 0 28, mauve gradient | x 1208–1440, y 0–56 | colour 0.2 s on hover | — |
| 6 | Two-tier header with gradient strip | Overlay tier 1 (wordmark + one menu) + 36 px warm→grey→mauve strip with latest-notice line | y 0–76 and 76–112, over the photo | none | — (over img-01) |
| 7 | (row hero_footer) — socra has none; required by the row | Logo row: six fictional institution wordmarks in hairline cells, label "Member institutions" | y 850–900 (top 50 px visible at 900; full 72 px row ends at 922) | none | — (type only) |

Not allowed: "adapted, not copied" as an excuse to drop the desk scene; a generic office or lab photo instead of the registration desk; text on the photo.

---

## 3. First-screen composition

**hero_composition = full-bleed · hero_text = on-solid-panel · hero_footer = logo-row · hero_fingerprint = full-bleed/on-solid-panel/logo-row**

- **full-bleed:** img-01 spans 100vw edge to edge, no radius, no frame, no margins; height `clamp(300px, 60svh, 560px)` (540 at 900 high). The overlay header (T3 + T2) sits on its top 112 px; nothing else touches the photo. `object-fit: cover; object-position: 50% 42%`. Wrapper Group `rs-hero__photo sp-parallax` with `--sp-par: 8%`, `overflow: clip`, the `<img>` as direct child (moving layer).
- **on-solid-panel:** **no headline text on the photo.** All hero text sits in the T1 ink panel directly below the photo: eyebrow "A professional society for clinical research associates · since 2011" (Nunito 700 .75rem uppercase .14em #A99FB4) → **H1 "Rinsho Society"** (Cormorant Garamond 500, **4.5rem**/1.0, −0.01em, #FFFFFF) → promise line "New guidance, read together." (Cormorant 500 italic 1.75rem/1.25 #E4DFE8) → lede (Nunito 400 1.0625rem/1.65 #D9D3DF, max-width 760 px, ~38 words: "Every guidance notice reaches members as a numbered notice with the original PDF, a two-page brief written by working CRAs, a monthly reading circle and a help desk you can ask — so nobody learns it alone from a forwarded attachment.") → CTA row (gap 24 px): amber pill **"Join the society"** (height 52 px, padding 0 26px, radius 999 px, #C8934E fill, label Nunito 800 1rem #2A2431, circle-arrow 20 px #2A2431 outline; hover #B5813F) + text link "Read Notice No. 214 →" (Nunito 700 .9375rem #FFFFFF, underline offset 4 px).
- **logo-row:** full width under the panel, ground #F4F2F5, height 72 px (390: auto). Left 12 % gutter holds the label "Member institutions" (Nunito 700 .6875rem uppercase .14em #6B5E78, two lines, left-aligned at x 40). Then six equal cells divided by 1 px #D9D3DF vertical hairlines (top/bottom hairline #D9D3DF): **Eastmere General Hospital · Northfield Trials · Harrow Vale University · Brightwater Research Unit · Kestrel Clinical · Saltmere Health Institute** — each set in Cormorant Garamond 600 1.0625rem, small-caps (`font-variant-caps: all-small-caps`), letter-spacing .06em, #4A3F56, centred; no image logos. Links to About › Member institutions.
- **Left gutter beside the panel** (x 0–173, y 540–836): plain ground #F4F2F5, empty, as in the reference (do not fill with vertical text or badges).
- 1280 × 800: photo 480, panel ≈ 290, logo row starts ≈ 770 (visible).
- **390 × 844 (normal flow only):** header (64 + 32) over the photo; photo height 300 px; panel margin-left 6 %, padding 28/24/56, H1 2.875rem, promise 1.375rem, lede 1rem (≈ 6 lines), pill full width of the panel content (max 320) then the text link below; logo row as a 2 × 3 grid of hairline cells (label above the grid, not in a gutter). No vertical text, no absolutely positioned labels except the decorative strip (no text in it).
- First-screen saturated share (HSV S > 35 %, V > 24 %): only the amber pill, the amber end of the tier-2 strip and any warm pixels in the photo → target **≤ 10 %**, hard limit **min(30 %, reference) = 30 %**.

---

## 4. Home blocks (order fixed)

| # | id | Block | Purpose | Layout & images | Copy |
|---|---|---|---|---|---|
| H0 | — | Header (T3 + T2) | one menu, latest notice, join tab | §1 T3, overlay on H1 photo | — |
| H1 | `top` | Hero | promise + join | §3; img-01 | H1 + promise + 38-word lede |
| H2 | `notices` | **Notice feed** (the core) | the six latest numbered notices | ground #F4F2F5, container 1200. Head row: H2 "Notices" left (Cormorant 500 3rem) + right link "All notices →" and four category links (Monitoring · Consent · Data · Safety). **Pinned notice** (No. 214): white card full container width, photo img-02 left 5/12 (3:2, r0), right 7/12: number "No. 214" (Cormorant 500 3rem #6B5E78 tabular), date, category chip, title (Cormorant 600 1.75rem), 2-line summary, PDF chip "PDF · 14 pp", links "Read the brief →" "Original PDF". Then **five ruled rows** (white, 1 px #D9D3DF between): grid columns `120px 1fr 160px` — left: number (Cormorant 500 2rem #6B5E78) + date under it (Nunito 600 .8125rem #6B5E78); middle: chip + title (Cormorant 600 1.375rem #2A2431) + one-line summary (Nunito .9375rem #4A3F56); right: PDF chip + "Brief →" right-aligned | 6 notices (§8) |
| H3 | `brief` | Guidance in brief (aacr band + three flat tiles) | what membership gives you around every notice | 104 px mauve announcement band (§1 supporting) "Every notice comes with a brief written by members who do the job." Then three flat tiles (§1 supporting) on #FFFFFF: "Two-page briefs" (img-03), "Reading circles" (img-04), "The help desk" (img-05); each 2 lines + link to its inner page | band 1 sentence; tiles 25–30 words each |
| H4 | `routine` | A member's routine (editorial half-and-half + figures) | the "day/routine" story: Monday digest 07:00 → brief → second-Thursday circle; and the society in four numbers | alignfull; left half photo img-06 (4:5 crop to fill, full height 640 px, flush left edge, r0); right half text on #FFFFFF, padding 96px 8% 96px 64px: eyebrow "A member's routine", H2 "Monday, a notice; Thursday, a table of colleagues" (Cormorant 500 2.75rem), **3 narrative paragraphs** (~170 words total), then 4 figures in a 2 × 2 grid with 1 px hairlines: **1,480** members · **38** member institutions · **214** notices since 2011 · **12** reading circles (Cormorant 500 3rem #6B5E78, `sp-count`; label Nunito 700 .75rem uppercase) | §4 draft copy |
| H5 | `congress` | Annual congress 2027 (full-bleed parallax + T1 repeat) | the society's yearly gathering — continues the KV desk | alignfull Cover/Group `rs-congress sp-parallax` (`--sp-par: 10%`, 390: 6 %), height 560 px, background img-07 (plenary hall, 21:9) with no text on it; under it an inset ink panel (T1, same 12 % inset, gradient strip) holding: eyebrow "Annual congress", H2 "Eastmere, 15–17 September 2027" (Cormorant 500 2.75rem #FFF), 3 lines: venue, call for case presentations closes 31 Mar 2027, registration opens 1 Mar 2027; links "Programme & registration →" | ~50 words |
| H6 | `calendar` | Calendar (next four dates) | upcoming events — list, not table, not timeline | container 1200 on #F4F2F5; H2 "Next on the calendar"; four horizontal rows (date block left 140 px: day Cormorant 500 2.5rem + month/year; middle: type chip + title + place/time; right: 4:3 thumbnail 200 × 150 for rows 2 and 3 (img-08, img-09), rows 1 and 4 show an "Online" or "Congress" mauve outline label instead) | 4 events (§8) |
| H7 | `stories` | From the members (3 stories) | proof without numbers | H2 "Three members, three notices"; three columns (gap 32): portrait 4:5 photo (img-11/12/13, r0), name + role + institution (fictional), quote-free 50-word story in the third person | 3 × 50 words |
| H8 | `join` | Join the society (the single conversion) | fees + process + one button | white section; inner panel #FFFFFF with 1 px #D9D3DF border, `position: relative`, **T2 tab docked top-right**. Top: two columns — left H2 "One way in: join the society" + 60-word paragraph + 4-step process as an inline numbered list (1 → 4 in one row ≥ 960, stacked < 960; not a 6-step grid), right photo img-10 (3:2, r0). Below: **full-width fee table** (6 rows, §8; item left, price right nowrap). Under it the amber pill "Join the society" → /membership/ | ~110 words + table |
| H9 | `digest` | The Monday digest (newsletter) | subscribe | band #E4DFE8 (pale mauve), two columns: left H2 "The Monday digest" (Cormorant 500 2.25rem) + 35 words "Every Monday at 07:00: new notices, one brief, the week's circle."; right `shippress_form_slot` newsletter (email + submit + notice). No reveal. No photo. | 35 words |
| H10 | — | Footer | address, hours, links | ink #2A2431; four columns: wordmark + 1 line; address + hours; society links; notices links + "The Monday digest" link; bottom line © + Privacy. Top edge carries a 6 px tonal strip (same gradient as tier 2) | — |

Home photo positions: img-01, 02, 03, 04, 05, 06, 07, 08, 09, 10, 11, 12, 13 = **13** (≥ 8), no duplicate on the page.

### Draft narrative copy (H4; rewrite freely, keep the facts)
1. "Most of us met new guidance the same way: a PDF forwarded on a Friday, sixty pages long, with a note saying 'please review before the next site visit'. Rinsho Society was started in 2011 by monitors who were tired of reading alone."
2. "A member's routine is simple. On Monday at 07:00 the digest lists any new notice, numbered and dated, with the original PDF beside it. By Wednesday a two-page brief follows, written by two working CRAs and checked by our editor. On the second Thursday of the month, a reading circle of eight to twelve colleagues goes through it line by line, online or at the Eastmere office."
3. "Nothing here replaces your sponsor's procedures or the regulator's text. What the society adds is company: someone who has already asked the awkward question at the help desk, and a table of people who do the same job as you."

### Comparison with recent homes (structure must not repeat)
| Theme | Hero fingerprint | Home order |
|---|---|---|
| Madoguchi Studio | full-bleed / below-photo / card-row | hero → double-queue → discovery route → pilots triptych → counter band → output → start → notes+letter |
| Baitai Desk | product grid hero | hero grid → problem → kit pair-swap rows → audience disc → week 4 cards → rates table → parallax band → request → notes+newsletter |
| Nedan Partners | glow hero, bleeding photo + slate panel + timeline | hero → problem 3-col → six-week track → ruled cases → ghost-phrase band → … |
| Akinai Cohort | split-photo-right / booking bar | hero → ticker → three cards → band → wheel → five days → half band → band → fees → letter → band |
| **Rinsho Society** | **full-bleed / on-solid-panel / logo-row** | **hero (photo above, inset ink panel bleeding right, logo row) → numbered notice feed with PDF chips → announcement band + three flat tiles → routine half-photo + count figures → congress parallax + inset panel → four-date calendar → three member stories → join panel with docked tab + fee table → Monday digest** |
Why not alike: Madoguchi's hero has text in a card row below the photo, centred; ours is an **inset panel offset 12 % and bleeding right with a gradient foot strip**, a two-tier header and a typeset logo row. No other recent home opens with a dated, numbered notice feed; none uses a corner-docked tab, a two-tier header or aacr-style header-bar tiles. No ticker, wheel, track, triptych, pair-swap or ghost phrase.

---

## 5. Inner pages (13 + posts list + single + archives)

| Page (slug) | Key content | Head image | Signature use |
|---|---|---|---|
| About (`about`) | 2011 founding story (Helena Varga + 11 monitors), what the society is / is not (no certification claims, not a regulator), member institutions list (6), office | img-16 | T1, T3 |
| Notices (`notices`, posts list, role `posts`, empty content) | archive of notices as ruled rows (number, date, chip, title, PDF chip) — the same row design as H2 | img-02 | T1, T3 |
| Notice single (`single`) | number + date + category, PDF chip, the two-page brief text, "Discuss at the reading circle on …", related notices (3 rows) | featured (img-15 default) | T3 |
| Category / Tag archives | same ruled rows; tag template from archive.html | — | T3 |
| Guidance library (`library`) | briefs by topic (Monitoring, Consent, Data, Safety, Essential documents), each a ruled row group; how a brief is written (2 authors + editor, 2 pages, within 7 days) | img-03 | T1, T3 |
| Reading circles (`reading-circles`) | the routine, 12 circles (8–12 people each), second Thursday 18:00–19:30, online + Eastmere; how to take a seat; €120 non-member season | img-04 | T1, T3 |
| Annual congress 2027 (`congress`) | dates, venue, three-day outline (day 1 notices of the year, day 2 site practice, day 3 case presentations), fees (member €390 / non-member €560), call for cases; **registration enquiry form slot** | img-07 (parallax) | T1, T2 docked, T3 |
| Events (`events`) | the four dates (§8) as rows, chapters list (Eastmere, Harrow Vale, Northfield) | img-08, img-09 | T1, T3 |
| Membership & fees (`membership`) | categories, full fee table (§8), what membership includes (6 items), 4-step process, terms; **application form slot** | img-10 | T1, T2 docked, T3 |
| Council & editors (`council`) | 7 people (§8) as ruled text rows (name, role, one line on what they read), no portraits, no team grid | img-14 | T1, T3 |
| Member stories (`stories`) | 3 longer stories (~180 words) with portraits | img-11 (head), img-12, img-13 in rows | T1, T3 |
| Help desk (`help-desk`) | how to ask (Tue & Thu 13:00–16:00 online, answer within 5 working days), 8 FAQ items | img-05 | T1, T3 |
| Newsletter — The Monday digest (`newsletter`) | standalone subscribe page, what each issue contains, sample issue outline; form slot | — (pale head) | T2 docked, T3 |
| Contact (`contact`) | address, hours, three emails, how to reach the office; contact form slot | img-14 | T1, T3 |
| Privacy (`privacy`) | plain privacy text | — | T3 |
theme-meta `pages`: home, about, news (→ notices), article (→ a notice), category, tag, newsletter (→ newsletter page, not the posts list), contact. demo-content `screens` for each. Demo posts: 6 notices (§8) with categories Monitoring/Consent/Data/Safety/Society/Training and tags (e.g. `site-visits`, `e-consent`, `migration`, `timelines`, `congress-2027`, `essential-documents`).

---

## 6. Colour (quiet; row fuji-nezumi #6B5E78)

Reference hexes (tok(a)) are vivid — indigo #403993, ink violet #27194E, amber #F79B22, rainbow strip. The row is **palette_energy quiet, palette fuji-nezumi #6B5E78**, so we **keep the relationships and proportions** (large pale ground, one deep solid panel ≈ 20 % of the first screen, a gradient strip in the header and under the panel, one small warm pill) and re-colour inside the same violet hue family: ink #2A2431 is the reference panel #27194E desaturated (same hue 0.71→0.74, near-equal lightness), the pill amber keeps the reference hue (#F79B22 → #C8934E, saturation lowered for a quiet palette). Reason: a clinical professional society with a quiet plan row; the reference's saturated indigo header would exceed the quiet brief.

| Role | Hex | Share (first screen) | Source |
|---|---|---|---|
| Ground (page, gutter, logo row, notice feed) | **#F4F2F5** | ≈ 12 % (photo ≈ 60 %) | tok(a) white ground → mauve-tinted |
| Ink panel, footer, text | **#2A2431** | ≈ 22 % | tok(a) #27194E panel (desaturated, same hue) |
| Main mauve (fuji-nezumi) (tab, strip, numbers, chips, links) | **#6B5E78** | ≈ 3 % | row hex; tok(a) #5B38A6 strip role |
| Deep mauve (hover, tile headers, body text on pale) | #4A3F56 | <1 % | derived (−15 % L) |
| Mid mauve (tab gradient end) | #8A7D97 | <1 % | derived |
| Dusty grey-violet (strip end, eyebrows on ink) | #A99FB4 | ≈ 2 % | tok(a) #8B55F8 strip end, desaturated |
| Pale mauve (digest band, fade, promise line) | #E4DFE8 | ≈ 1 % | tok(a) lavender fade |
| Hairline | #D9D3DF | small | derived |
| Accent sand-amber (pill, strip start) | **#C8934E** | ≈ 1.5 % | tok(a) #F79B22, saturation lowered |
| Amber hover | #B5813F | — | derived |
| White (cards, text on ink) | #FFFFFF | — | tok(a) |
Contrast: #FFFFFF on #2A2431 15.3:1 ✔; #D9D3DF on #2A2431 11:1 ✔; #2A2431 on #C8934E ≈ 6:1 ✔; #6B5E78 on #F4F2F5 5.6:1 ✔ (numbers, links); #FFFFFF on #6B5E78 6.3:1 ✔ (tab); #2A2431 on #A99FB4 ≈ 7:1 ✔.
- First-screen saturated share: target ≤ 10 %, limit 30 % (check-first-screen.py). Photo grade must keep lanyards/badges in muted mauve, grey and off-white (no red/blue lanyards).
- No beige/cream ground; mauve family differs from recent primaries (Akinai cobalt, Madoguchi violet tile — ours is greyed fuji-nezumi, not violet).
- theme.json slugs: `ground` #F4F2F5, `ink` #2A2431, `primary` #6B5E78, `primary-deep` #4A3F56, `primary-mid` #8A7D97, `dusk` #A99FB4, `pale` #E4DFE8, `line` #D9D3DF, `accent` #C8934E, `accent-deep` #B5813F, `base` #FFFFFF.
- Gradient presets: `strip` (tier 2: #C8934E → #A99FB4 38 % → #6B5E78), `panel-foot` (#2A2431 → #6B5E78 55 % → #A99FB4), `tab` (#6B5E78 → #8A7D97), `band` (#6B5E78 → #4A3F56).

---

## 7. Type (font_direction: serif)

- **Latin display/headings:** **Cormorant Garamond** (woff2 500, 600, 500 italic). **Latin body/UI:** **Nunito Sans** (variable woff2, wght 400–800). Both OFL, self-hosted in `assets/fonts/`, declared in theme.json `settings.typography.fontFamilies[].fontFace` so the editor iframe and front end load identical files; listed in theme-meta `fonts[].files` with license + `licenseFile`; family names in readme.txt.
- **CJK (serif = Mincho for headings):** **Noto Serif TC** (zh-TW subset woff2) and **Noto Serif JP** (ja subset woff2), weights 500/600, bundled and declared via theme.json fontFace; Hokuto/Hada subset workaround (zh subset script is broken). Body stacks use system CJK sans and must **not** contain the bundled Noto families. style.css has `:lang(` rules → copy `shared/inc/editor-lang.php` unchanged to `inc/editor-lang.php` and `require_once` it (check-editor-fonts.mjs en + zh-TW must pass).
- **Stacks:**
  - display en/fr/de: `"Cormorant Garamond", "Iowan Old Style", "Palatino Linotype", Georgia, serif`
  - body en/fr/de: `"Nunito Sans", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif`
  - `:root:lang(zh*)` display: `"Cormorant Garamond", "Noto Serif TC", "PMingLiU", "Songti TC", serif`; body: `"Nunito Sans", "PingFang TC", "Microsoft JhengHei", sans-serif`
  - `:root:lang(ja)` display: `"Cormorant Garamond", "Noto Serif JP", "Hiragino Mincho ProN", "Yu Mincho", serif`; body: `"Nunito Sans", "Hiragino Sans", "Yu Gothic", "Meiryo", sans-serif`
- **Scale** (16 px root; ref tok(b) is sans 700 36 px panel title / 20 px body / nav 18–20 px 600 — we keep the hierarchy "one large title + lede on the panel", enlarged for a serif display face):
  | Use | Size / weight / line-height / tracking |
  |---|---|
  | Hero H1 (theme.json largest, `display`) | **4.5rem** / Cormorant 500 / 1.0 / −0.01em, #FFFFFF; `clamp(3rem, 4vw + 1rem, 4.5rem)`; 390: 2.875rem (≥ 4.25rem max ✔) |
  | Promise line | 1.75rem / Cormorant 500 italic / 1.25; 390 1.375rem |
  | Section H2 | 3rem / Cormorant 500 / 1.1 / −0.005em, #2A2431; 390: 2.125rem |
  | Inner page H1 (in panel) | 3.25rem / 500 / 1.05; 390 2.375rem |
  | Notice number | Cormorant 500, 2rem rows / 3rem pinned, `font-variant-numeric: lining-nums tabular-nums`, #6B5E78 |
  | Notice title | Cormorant 600 1.375rem / 1.3 (pinned 1.75rem) |
  | Lede | Nunito 400 1.0625rem / 1.65 [tok(b) 20 px / 1.4 → quieter] |
  | Body | Nunito 400 1rem / 1.75, #2A2431 (secondary #4A3F56) |
  | Eyebrow / chips / labels | Nunito 700 .6875–.75rem, uppercase, .12–.14em |
  | Nav | Nunito 600 .9375rem [tok(b) 18–20 / 600 → scaled down for six items] |
  | Buttons | Nunito 800 1rem (pill), 700 1.0625rem (tab) |
- zh-TW / ja: headings × 0.75 (H1 3.375rem), body line-height 1.85, no uppercase or letter-spacing on CJK, no italic on CJK (promise line upright); fr/de `hyphens: auto` on body text.

---

## 8. Fixed facts (brand.md must match; identical on home, inner pages and in all five languages)

- **Name / what:** Rinsho Society — a professional society for clinical research associates, study coordinators and trial assistants. Not a regulator, not a certifying body; it reads guidance together.
- **Place:** Society office, **3rd floor, Weir House, 22 Weir Street, Eastmere** (fictional). Tram 2 to Weir Bridge, 3 minutes on foot. Step-free entrance, lift.
- **Founded:** **2011** by **Helena Varga** and eleven fellow monitors.
- **Figures:** **1,480** members · **38** member institutions · **214** notices issued since 2011 · **12** reading circles.
- **Hours:** office **Mon–Fri 09:00–17:00**; help desk **Tue & Thu 13:00–16:00** (online), answers within **5 working days**; closed weekends and public holidays.
- **Routine (the "day"):** Monday 07:00 digest → brief within 7 days of a notice (2 pages, 2 CRA authors + editor) → reading circle **second Thursday each month, 18:00–19:30** (8–12 people, online or Eastmere office).
- **Contact:** hello@rinsho-society.example · join@rinsho-society.example · congress@rinsho-society.example · phone +00 30 5550 211 (fictional).
- **Notices on home (6):**
  1. **No. 214 · 1 Dec 2026 · Monitoring** — Risk-based monitoring: what the revised guidance asks of site visits · PDF 14 pp (pinned)
  2. **No. 213 · 18 Nov 2026 · Consent** — Electronic consent: identity checks and the remote signature · PDF 9 pp
  3. **No. 212 · 4 Nov 2026 · Data** — Source data verification after a system migration · PDF 11 pp
  4. **No. 211 · 21 Oct 2026 · Safety** — Reporting timelines for suspected serious reactions, on one page · PDF 2 pp
  5. **No. 210 · 7 Oct 2026 · Society** — Congress 2027: call for case presentations opens · PDF 3 pp
  6. **No. 209 · 23 Sep 2026 · Training** — Essential documents refresher, spring intake · PDF 5 pp
  (Guidance described generically; no real agency, law or document names.)
- **Fees (6, per year unless stated, excl. VAT):**
  | Item | Price |
  |---|---|
  | Associate membership — CRA, study coordinator or trial assistant | €145 / year |
  | Early-career membership — first three years in role | €75 / year |
  | Institutional membership — up to 10 named staff | €1,250 / year |
  | Reading-circle season for non-members — six sessions | €120 |
  | Congress 2027 registration — members, three days | €390 |
  | Congress 2027 registration — non-members, three days | €560 |
- **Membership includes (6):** the Monday digest · every brief and the notice archive · a seat in one reading circle · the help desk · member rate at the congress · voting at the annual meeting.
- **Join process (4):** 1 Choose a membership → 2 Send the application (form or join@) → 3 Invoice within 3 working days, payable in 14 days → 4 Digest and library from the following Monday.
- **Calendar (4):** **14 Jan 2027** Reading circle on Notice 214, online, 18:00–19:30 · **11 Feb 2027** Workshop "Essential documents", Eastmere office, 09:30–13:00 · **18 Mar 2027** Chapter evening, Harrow Vale, 18:30–20:30 · **15–17 Sep 2027** Annual congress, Eastmere Assembly Rooms.
- **Congress:** registration opens **1 Mar 2027**; call for case presentations closes **31 Mar 2027**.
- **People (7):** Helena Varga — president and founder, former lead CRA (16 years) · Samuel Osei — editor of the briefs · Ana Ferreira — reading-circle coordinator · Mikael Strand — congress programme chair · Priya Nair — help desk lead · Claire Dubois — membership secretary · Tomasz Wrona — library and archive.
- **Member stories (3, no numeric outcomes):** Ruth Adeyemi, CRA at Northfield Trials — read the brief for No. 214 on a train before a site visit and asked the help desk one question first · Daniel Brooks, study coordinator at Eastmere General Hospital — joined a reading circle after an e-consent rollout · Lina Haddad, early-career member, Harrow Vale University — used the essential-documents refresher in her first year.
- **Member institutions (6, fictional):** Eastmere General Hospital, Northfield Trials, Harrow Vale University, Brightwater Research Unit, Kestrel Clinical, Saltmere Health Institute.
- No guarantees, certifications, awards, press, real people, real agencies or real brands.

---

## 9. Scroll effects & parallax (three effect types: parallax, reveal + stagger, count)

Reference motion: socra.org — none observed (403); aacr.org — static. The effects below are chosen from stage-a.md "scroll technique candidates".
| Effect | sp-* class | Where | Trigger / time / easing | Values |
|---|---|---|---|---|
| Parallax (required) | `sp-parallax` on the Group around `img` / Cover | **home H1 photo** (img-01, `--sp-par: 8%`; 390 6 %); **home H5 congress** (img-07 Cover background, `--sp-par: 10%`; 390 6 %); Congress page head (8 %) | CSS scroll-driven `animation-timeline: view()`, linear; sp-scroll.js IO + translate3d fallback | foreground (header, panel, text) never inside the moving layer; wrapper `overflow: clip`; reduced-motion / `?sp-static` / editor = still; check-parallax.mjs ≥ 6 px desktop and mobile. Reference counterpart: socra's still solid panel under the picture — the picture moves, the panel is the floor |
| Fade-up notice rows | `sp-reveal sp-reveal--up` on each row/tile, `sp-stagger` on the parent | H2 five ruled rows + pinned card; H3 three tiles; H6 four rows; H7 three stories; inner notice archives | IntersectionObserver, once; `--sp-dur: .6s`, `--sp-ease: cubic-bezier(.22,1,.36,1)`, `--sp-dist: 20px`, stagger .12 s steps (sp-scroll default) | stage-a proposal (600 ms, 80 ms stagger → we use sp-stagger's fixed .12 s) |
| Count-up | `sp-reveal sp-count` | H4 four figures (1,480 / 38 / 214 / 12) | IO, 1.2 s easeOutCubic (sp-scroll default) | ends on the exact string, thousands separator kept |
- **No reveal** on: H1 hero, header, logo row, H8 fee table and join panel, H9 digest form, any form, legal text, footer.
- Button/tab colour transitions 0.2 s ease-in-out (theme CSS). No custom scroll listeners, no GSAP/AOS/Lenis/jQuery; hidden states only via `html.sp-js` selectors; no-JS shows everything; max transform 20 px.

---

## 10. Images (16; one STYLE; Grok via `scripts/grok-image.sh`, one at a time, each checked with Read)

**Imagery: photo** (stage-a IMAGERY = photo).
**STYLE:** `film-grain documentary photography, soft natural window light, muted mauve-grey colour grade with off-white and dusty violet tones, visible fine 35mm grain, gentle contrast, shallow depth of field, candid unposed moments, diverse adults aged 25–65, international neutral modern conference venues, hospitals and offices, no text, no logos, no brands, no readable writing on paper, badges, banners or screens`

Rules: no text/logos (badges, banners, documents blank or illegible), no Japanese elements, no cut-outs, webp ≤ 300 KB, ≤ 2000 px. Regenerate if faces/hands break, a saturated colour appears (red/blue lanyards) or the grade drifts.

| # | File | Subject / composition | Ratio (px) | Used on (no repeat within a page) | Home |
|---|---|---|---|---|---|
| img-01 | hero-registration-desk.webp | congress registration desk: long table with rows of hanging grey-mauve lanyards and blank name badges in trays, a volunteer (woman ~40) handing a badge to a delegate (man ~55, back three-quarter), tall blank fabric city banner soft out of focus behind, morning light from the left; subjects in the centre band so a 2:1 → 16:6 crop keeps them | 2:1 (2000 × 1000) | home H1 | ★ |
| img-02 | notice-reading.webp | CRA (woman ~35) at a site-office desk reading a printed stapled document (blank lines), highlighter, coffee cup, window light | 3:2 (1500 × 1000) | home H2 pinned; Notices head | ★ |
| img-03 | brief-pages.webp | close-up of hands annotating two printed pages (illegible) with a mauve pen, paper clip | 4:3 (1200 × 900) | home H3 tile 1; Guidance library head | ★ |
| img-04 | reading-circle.webp | eight people around a long table in evening light discussing printouts, one pointing at a page | 4:3 | home H3 tile 2; Reading circles head | ★ |
| img-05 | helpdesk-headset.webp | help-desk member (man ~45) with a headset at a desk, laptop back to camera, notebook | 4:3 | home H3 tile 3; Help desk head | ★ |
| img-06 | site-visit.webp | CRA and study coordinator reviewing grey binders at a hospital research office counter | 4:5 (1200 × 1500) | home H4 half; About (section) | ★ |
| img-07 | plenary-hall.webp | congress hall seen from the back rows: audience silhouettes, soft stage light, blank screen glow | 21:9 (2000 × 857) | home H5 parallax; Congress head | ★ |
| img-08 | workshop.webp | small workshop room, six participants, blank flip chart, folders on tables | 4:3 | home H6 row 2; Events head | ★ |
| img-09 | chapter-evening.webp | chapter evening in a book-lined room, people standing with cups, talking | 4:3 | home H6 row 3; Events (chapters section) | ★ |
| img-10 | badge-lanyard.webp | close-up of a blank name badge on a mauve-grey lanyard resting on a programme booklet (blank) and a fountain pen | 3:2 | home H8 join; Membership head | ★ |
| img-11 | member-ruth.webp | portrait, woman ~40 (CRA) in a hospital corridor holding a folder, natural light | 4:5 | home H7 story 1; Member stories head | ★ |
| img-12 | member-daniel.webp | portrait, man ~35 (study coordinator) at a research-unit counter | 4:5 | home H7 story 2; Member stories row 2 | ★ |
| img-13 | member-lina.webp | portrait, woman ~27 (early-career) at a shared-office desk, laptop closed | 4:5 | home H7 story 3; Member stories row 3 | ★ |
| img-14 | society-office.webp | the society office: long table, grey archive boxes on shelves, tall window | 3:2 | Contact head; Council & editors head | — |
| img-15 | archive-shelves.webp | archive of printed notices in grey boxes with blank spine labels | 3:2 | Notice single default featured; Guidance library (section) | — |
| img-16 | council-meeting.webp | council meeting around a long table, seven people, papers and water glasses | 3:2 | About head; Help desk (section) | — |
Home uses 13 (★); total 16 (12–18 ✔). Council page uses img-14 (head) only; About uses img-16 (head) + img-06 (section); no page repeats an image.

---

## 11. Responsive rules

- **390 px first screen:** no vertical text, no absolutely positioned labels/badges over text; hero text only in the panel (normal flow). Header is absolute over the photo only (no text overlap with hero text). Tier 2 single line ellipsis.
- **Fee table at ≥ 782 px (800 and 1280):** full container width (100 % of 1200 / content box — never a narrow centred column), two columns: item (left, wraps) and price (**right-aligned, `white-space: nowrap`, min-width 9rem, tabular numerals**, Cormorant 600 1.375rem #2A2431), rows 18 px padding, 1 px #D9D3DF rules, header row Nunito 700 .75rem uppercase #6B5E78. Nothing cut, no horizontal scroll.
- **Every table on < 782 px stacks:** each row becomes a block (item on top, price below, left-aligned); `thead` visually hidden. Notice rows also stack (number + date in one line, title, summary, chips).
- Notice feed: ≥ 960 grid `120px 1fr 160px`; < 960 two lines; pinned card photo on top < 782.
- H3 tiles: ≥ 960 three across; 782–959 three across, smaller text; < 782 stacked, gap 16.
- H4: < 960 photo on top, 4:3, full width (no parallax there).
- H5: < 782 Cover height 360 px, panel below with 6 % inset.
- H6 rows: < 782 thumbnail hidden, date block above title.
- H7: < 782 stacked; H8 two columns → stacked, docked tab becomes normal-flow (§1 T2).
- Header: < 960 menu toggle; drawer 0.3 s transform.
- 390 and 1280: `scrollWidth == innerWidth` (`html, body { overflow-x: clip }`).

---

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)

- Read `pipeline/assets/forms/README.md`. Copy `shippress-forms.php` unchanged to `inc/`, its CSS and editor JS unchanged to `assets/`; `require` from functions.php. Each form is its own `shippress_form_slot` block (small PHP island in literal block markup). **Never in the first screen.** **No sp-reveal** on any form or its wrapper. No fake forms, no mail/subscription backend, no plugin hard dependency, no import-time plugin detection.
- **Contact page:** `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`; fallback = `ob_start()`-buffered literal button "Write to the office" (class `wp-element-button`) → `mailto:hello@rinsho-society.example?subject=<forms_contact_subject>`.
- **Membership page (application = enquiry page):** same slot, fallback "Write to apply" → `mailto:join@rinsho-society.example?subject=<forms_join_subject>`.
- **Congress page (registration enquiry):** same slot, fallback "Write to register interest" → `mailto:congress@rinsho-society.example?subject=<forms_congress_subject>`. Fallbacks keep class and href; never link to /contact/. Recommended plugin-form fields: name, role (select: CRA, Study coordinator, Trial assistant, Other), institution, email (required), phone, membership type / congress registration type (select, from §8), message, consent checkbox (required).
- **Newsletter page (standalone "The Monday digest", not the posts list) and home H9:** `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@rinsho-society.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )` (use the theme's real helper). Without plugins: required `type=email` + submit, native mailto POST with the entered address, visible notice "This opens your email app to send the request. You are not on the digest list until we reply." MailPoet (explicit id via `shippress_form_id`) / Mailchimp for WP first; CF7/WPForms only via an explicit newsletter form id. **Footer:** link to the Newsletter page (no second slot).
- **Tokens** (style.css maps theme.json tokens to `--sp-form-*`, scoped to plugin classes and `.sp-newsletter-fallback`; no global input/form selectors):
  - **Light ground (default — contact/membership/congress panels on #FFFFFF, H9 on #E4DFE8):** `--sp-form-surface: #FFFFFF` (fields #F4F2F5 inside white panels), `--sp-form-text: #2A2431`, `--sp-form-border: #A99FB4`, `--sp-form-accent: var(--wp--preset--color--primary)` #6B5E78, `--sp-form-on-accent: #FFFFFF`, `--sp-form-focus: #6B5E78` (2 px outline, 2 px offset), `--sp-form-radius: 2px` (fields; panels r0 like the reference); submit radius 999 px pill in #C8934E with #2A2431 label (same as hero pill), hover #B5813F.
  - **Dark ground (ink #2A2431 panel or footer, if an owner places a form there):** surface rgba(255,255,255,.08), text #FFFFFF, border rgba(255,255,255,.35), accent #C8934E, on-accent #2A2431, focus #E4DFE8.
  - Inputs 48 px, 1rem Nunito; label Nunito 700 .8125rem above; placeholder #6B5E78; textarea min 140 px; select own chevron; checkbox/radio 20 px `accent-color: #6B5E78`. Error: #9E2B2B text + border, message .875rem under the field (dark ground #F2B8B5). Success: #4A3F56 on #E4DFE8 (dark ground #FFFFFF on rgba(255,255,255,.12)). Test input, textarea, select, checkbox/radio, submit, focus, error/success on light and dark at 390 and desktop (real CF7, no submission).
- **i18n (five languages, semantic keys in inc/i18n/en.php first, extract with `L10N_SEMANTIC=1`, translate dynamic block attributes too, localised not literal):** `forms_email` ("Your email"), `forms_subscribe` ("Request the digest"), `forms_mail_notice`, `forms_mail_subject` ("Subscribe me to the Monday digest"), `contact_email` ("Write to the office"), `forms_contact_subject` ("Question for Rinsho Society"), `forms_join_label` ("Write to apply"), `forms_join_subject` ("Membership application"), `forms_congress_label` ("Write to register interest"), `forms_congress_subject` ("Congress 2027 registration"), `forms_name`, `forms_role`, `forms_institution`, `forms_phone`, `forms_type`, `forms_message`, `forms_consent`, `forms_error_required`, `forms_error_email`, `forms_success`. Pass `form-runtime-check.php` in five languages and `repo-gates.sh forms`.

---

## 13. Home acceptance checklist

1. Two-tier overlay header: tier 1 76 px (wordmark, one menu, language switcher), tier 2 36 px warm→grey→mauve strip with "Latest: Notice No. 214…" line; T2 tab 232 × 56 r 0 0 0 28 touching the top-right corner.
2. Hero = **full-bleed / on-solid-panel / logo-row**: img-01 edge to edge, 540 px at 1440 × 900, no text on it; not full-bleed with overlaid headline.
3. img-01 visibly shows the registration desk, lanyards, blank badges, a handover and an out-of-focus banner; mauve-grey film grain.
4. Ink #2A2431 panel starts at 12 % from the left and bleeds off the right; H1 "Rinsho Society" 4.5rem Cormorant 500; promise line; lede; amber pill + text link.
5. Gradient foot strip in the panel's bottom-right 55 % (40 px) + pale fade; visible.
6. Logo row of six typeset fictional institutions in hairline cells starts within the first 900 px.
7. Notice feed: pinned No. 214 with img-02 + five ruled rows, each with number, date, chip, title, summary, PDF chip; facts per §8.
8. aacr-style 104 px band + three flat tiles with 56 px header bars.
9. Routine half-photo (img-06) with 3 narrative paragraphs and four count figures (sp-count).
10. H5 congress: full-bleed parallax photo (no text on it) + inset ink panel repeat with strip.
11. Calendar four rows (not table, not vertical timeline); stories three columns with portraits.
12. Join panel with docked T2 tab; fee table full width at 800 and 1280, price column nowrap right-aligned; stacked at 390; six prices = §8 = Membership page.
13. H9 digest slot works without plugins (required email + submit + notice); no reveal on it.
14. ≥ 8 photos on home (13), no duplicates, none with text/logos.
15. First-screen saturated share ≤ 10 % target / 30 % limit; H1/H2 contrast ≥ 4.5:1.
16. check-parallax.mjs passes (hero + H5 ≥ 6 px desktop and mobile; 0 with reduced motion); ≥ 3 reveals hidden before entry, all visible after scrolling; no reveal in the hero.
17. auto-gates.mjs `… en … 1 1` pass (390/1280 overflow, tables, mobile first-screen overlap, images, lang).
18. Fonts identical in editor and front end (check-editor-fonts.mjs en + zh-TW); theme.json max size 4.5rem (≥ 4.25rem).
19. ≥ 250 English words on home, ≥ 3 narrative paragraphs.

---

## 14. Similarity table (target ≈ 80 %; values from `reference-tokens.md`)

| Dimension | Reference value (token) | Rinsho Society value |
|---|---|---|
| Ground | #FFFFFF, 42 % (tok(a)) | #F4F2F5 (mauve-tinted white), ≈ 12 % + photo 60 % |
| Solid panel | #27194E, 20 %, r0 (tok(a), tok(d)) | #2A2431 (same hue, desaturated), ≈ 22 %, r0 |
| Header tier | #403993 indigo, 210 px (tok(a), tok(c)) | overlay ink scrim rgba(42,36,49,.62→0), 76 px (row nav = overlay) |
| Secondary strip | amber → teal → violet, 60 px (tok(a), tok(c)) | #C8934E → #A99FB4 → #6B5E78, 36 px |
| Panel foot gradient | #5B38A6 → #8B55F8, right ~55 %, 65 px (tok(a), tok(f)) | #2A2431 → #6B5E78 → #A99FB4, right 55 %, 40 px + 14 px pale fade |
| Accent pill | #F79B22, r999, 0.8 % (tok(a), tok(d)) | #C8934E, r999, ≈ 1 % |
| Corner tab | gradient, r 0 0 0 28 (tok(d)) | mauve gradient, r 0 0 0 28, 232 × 56 |
| Panel position | x 173 (12 %), bleeds right, y 589–870, padding 45 (tok(c)) | 12 %, bleeds right, y 540–836, padding 44/48 |
| Panel title | sans 700 ~36 px (tok(b)) | Cormorant 500 4.5rem (row font; hierarchy kept) |
| Panel body | ~20 px / 1.4 (tok(b)) | 1.0625rem / 1.65 |
| Nav | 18–20 px 600 (tok(b)) | .9375rem 600 |
| Shadow | none (tok(d)) | none (tiles: 0 2 6 rgba(42,36,49,.18), aacr) |
| Imagery | large photo region above panel, full width (tok(e)) | img-01 full-bleed 2:1 crop, r0, no mask |
| Decoration | gradient strip, circle-arrow pill, corner tab (tok(f)) | same three + typeset logo row |
| First-screen saturation | high (vivid) (tok(a)) | ≤ 10 % (quiet row) |
| Motion | not observed (tok(g)) | parallax 8 % / 10 %, reveal-up .6 s cubic-bezier(.22,1,.36,1) 20 px, count 1.2 s |
