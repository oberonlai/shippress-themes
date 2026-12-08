# Design spec - Tenji Studio (tenji-studio) - b52-4 - business - arts-media - design-studio track

Reference: https://plus-nido.com/ (main) - Secondary: https://gyre-omotesando.com/artandgallery/shibuya/
Industry: museum exhibition design studio. Palette energy: vivid (electric violet / chalk on night). font_direction: sans. IMAGERY: photo (low-key).
Page structure: process-timeline (install timeline is a HORIZONTAL row; no vertical timeline anywhere).
Tokens: brand/reference-tokens.md (cited below as tok(a)...tok(g)). Ref screens: brand/ref/*.png.
Rule of thumb for the implementer: every number in this file is a value to type in, not a suggestion. Where a value says "tok(x)" it comes from reference-tokens.md section x.

---

## 1. Signature techniques (borrowed, must be obvious, never softened)

### S1 - Spotlight pool between two unequal works (plus-nido.com work wall) - ref/scroll-nido-3600.png
- **Reference**: charcoal #353535 ground; two work images, 570px wide each, at x 87 and x 783 (gap 126px), of clearly different height; a violet-to-magenta radial orb (#693B74 > #A87CE9) is lit BEHIND the seam between them and spills onto both images and the ground below; under each image a 32-44px work name (grey #A0A0A0, turns white on hover) + 12px "tag / tag" line + one-sentence description. No cards, no borders, no shadows - light is the only device. tok(c)(d)(f).
- **Home block**: H3 "Work on the floor" (section 3).
- **Ours**: ground #0E0A1C. Two photos in a 2-column grid inside the 1240 container: left photo 570px wide at 1.78:1 (`img-03-vitrine-align`, ~321px tall), right photo 570px wide at 0.91:1 (`img-04-material-board`, ~625px tall), column gap 126px, both top-aligned. Glow = one absolutely positioned decorative `<span class="tj-pool" aria-hidden>` behind the grid (z-index below images): 640x640px circle, `radial-gradient(circle, #A78BFA 0%, #7C3AED 32%, rgba(124,58,237,.35) 55%, transparent 70%)`, `filter: blur(40px)`, centred horizontally on the gap (left: 50%), vertically at 62% of the taller photo so it spills below the short photo onto its caption. Opacity 0.95 (do NOT go below 0.85). Captions: name Outfit 300 2.75rem (44px) / -0.02em #A9A4C4 -> #ECEAF4 on hover (300ms ease-in-out, tok(g)); tag line Manrope 12px / 1.8 #A9A4C4 "Permanent gallery / Vitrines / 2025"; one sentence Manrope 16px.
- **Must not soften**: the height difference (ratio at least 1.9x), the glow being violet and actually visible on both photo edges, no card/background/border on items, radius 0.

### S2 - Dimension-line drafting sheet (gyre-omotesando.com) - ref/scroll-gyre-1800.png, scroll-gyre-3600.png
- **Reference**: white ground with a 2px dot grid every 20px; above each column (746px and 436px wide) a 1px #999 dimension line with arrowheads and a centred mm figure; 12px "+" ticks at block corners; dark label bars (#333, white 40px bold text) with a stepped notch at the lower right; vertical outlined caps ghost word.
- **Home block**: section 2 "Tape the floor first" (intro) on a chalk band, and the fee sheet (section 6).
- **Ours**: chalk band #ECEAF4 with dot grid `radial-gradient(#14102A33 1px, transparent 1.2px) 0 0 / 20px 20px` (dot 2px every 20px, tok(f)). Two columns 746 / 436 with a 60px gutter (tok(c)). Above each column: `<div class="tj-dim" aria-hidden>` = 1px #14102A99 line, 7px arrowheads both ends (CSS borders), centred label in Outfit 400 12px tracking 0.08em, on chalk background padding 0 8px: "7460" over the photo column, "4360" over the text column. Corner ticks: 12px plus marks (two 1px lines) at the four corners of each column block. Section heading in a **notched label bar**: background #14102A, text #ECEAF4 Outfit 600 2.5rem (40px), padding 6px 14px, plus a second bar 32px tall offset right/down giving the stepped notch (clip-path polygon on the decorative ::before, NOT on a reveal target). Label text lives in block markup (no CSS content).
- **Must not soften**: dot grid visible (not 5% opacity - dots #14102A at 20% alpha), the dimension line with the number, the dark notched bar. It is not crop marks, not a framed box.

### S3 - Gradient field with a giant thin word (plus-nido.com second screen) - ref/scroll-nido-900.png
- **Reference**: after the hero the whole viewport turns into a violet/pink/blue-violet grain gradient (#9571E4, #EB79BD, #947BED); one thin caps word ~138px fades up at lower middle; nav stays hairline.
- **Home block**: section 4 "INSTALL" timeline band (full bleed, min-height 100vh desktop / auto mobile).
- **Ours**: full-bleed band, background `linear-gradient(135deg, #7C3AED 0%, #8B5CF6 45%, #A78BFA 78%)` + pink pocket `radial-gradient(40% 50% at 82% 20%, #F472B6aa, transparent 70%)` + grain (inline SVG feTurbulence data-URI at 12% opacity, `mix-blend-mode: overlay`). Giant word "INSTALL" Outfit 200, `font-size: clamp(4.25rem, 11vw, 9rem)`, line-height 0.85, letter-spacing -0.04em (tok(b) section word 138px/-0.04em), colour #ECEAF4, left-aligned at the container edge, sits above the timeline. Below it the 5-stage horizontal row (see section 4 block 4). Text on the band is #FFFFFF / #ECEAF4 only (contrast >= 4.5 against #7C3AED: white passes).
- **Must not soften**: the band must be fully saturated violet edge to edge (not a tinted card), the word must be thin (200) and at least 4.25rem on mobile at 390 ( clamp min ), the grain must be visible on zoom.

### Continuation into inner pages (>= 4, all required)
| Page | S1 spotlight pool | S2 dimension sheet | S3 gradient field |
|---|---|---|---|
| About | pool behind founder pair photo (img-09 + img-10) | page head dimension line "1240" + notched label bar | - |
| Process | - | dimension line over each stage detail | full gradient head with giant "PROCESS" word + 5-stage row |
| Projects (index) | every project row is a pool pair (alternating sides) | head bar | - |
| Project: Salt Archive Hall | pool pair at top | spec sheet (dimensions, materials) on chalk dot grid | - |
| Fees | - | fee sheet on dot grid, dimension line above table | - |
| Contact / Book a site walk | - | head bar | gradient band behind the brief panel (form itself on a night card, no reveal) |
Every inner page head = notched label bar + dimension line (S2). That alone guarantees >= 8 pages carry a signature.

---

## 2. Key visual concept

### (1) Reference first screen (plus-nido.com)
- **Draws**: a glossy violet-pink jelly object floating alone on a grey grain wall divided by seven 1px vertical hairlines; logo top left, thin serif caps nav right.
- **Story**: a soft, unformed idea is given shape and light; scroll on and the work is shown lit on a dark wall.
- **Signature motion**: the object breathes / morphs slowly; on scroll the wall dissolves into a full-screen violet-pink gradient where one thin word fades up; Lenis smooth scroll.
- Secondary (gyre): drafting grid, dimension lines, photos placed as fragments against grid lines.

### (2) Our translation (exhibition design studio, same composition idea, same motion idea, photographic)
A gallery at night before opening. The "unformed idea given light" becomes **an empty vitrine being aligned on a taped floor, lit by a single violet pool of light**, next to a material board (samples, swatches) - the exhibition before it has a label. The hairline columns of the wall become the **tape lines and the diagonal seam**; the breathing object becomes **the breathing light pool**; the later gradient field is kept as S3 right after the hero. Imagery stays real low-key photography (same type as the reference's photographic work wall), not illustration and not 3D render.

### (3) KV checklist (first screen 1440x900, no scroll; every row must be implemented and visible)
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Violet jelly object, the only colour on a grey wall | Violet radial light pool on the gallery floor under the vitrine (photo itself has violet light + CSS `.tj-pool--hero` glow 420px, same gradient as S1) | left photo, lower third (x 10-40%, y 40-55%) | opacity 0.75 <-> 1 breathe, 8s ease-in-out infinite; static in reduced motion | img-01-hero-vitrine |
| 2 | Wall split by 7 vertical hairlines | Diagonal seam between left photo (vitrine) and right photo (material board), with a 3px chalk tape line (#ECEAF4 at 60%) running along the seam | top half, full width, seam from x 58% at top to x 46% at the bottom of the photo band (about 12 deg) | none on load (hero gets no reveal); tape line static | img-01 + img-02-hero-board |
| 3 | Logo top left, thin caps nav right | Header: wordmark "Tenji Studio" left, centred nav (row nav = centered): Studio, Process, Projects, Fees, Journal, Contact; language switcher + "Book a walk" text link right | top 0-76px, over night | none | - |
| 4 | Thin giant word in the field | H1 "Tenji Studio" in white Outfit 300 on a **solid violet panel** #7C3AED (hero_text on-solid-panel), eyebrow "Exhibition design / since 2014", one 2-line lead, primary button "Send a brief" (chalk bg, night text) | bottom half, panel x 4%-56%, y 52%-86%, overlaps the photo band upward by 64px across the seam | H1 fade-in via CSS keyframe (600ms cubic-bezier(.4,.4,0,1)), NOT sp-reveal | - |
| 5 | Grain on gradient | Grain overlay (12%) on the violet panel + a 1px lilac #A78BFA top edge | panel | static | - |
| 6 | Gyre dimension line | Dimension line with "7460" along the bottom edge of the photo band (right part, x 60-96%), chalk 60% | between halves, y ~50% | static | - |
| 7 | Gyre loader label bar | Booking bar docked at the foot (hero_footer booking-bar): "Site walk" / "Next walks: Tue & Thu" / "90 minutes, free within 30 km" / button "Book a walk" -> /book-a-site-walk/ | y 818-900, full container width | none | - |
Images img-01 and img-02 are in the image list (section 10) and used only in the hero.

---

## 3. Hero / first screen (composition)

**hero_composition: diagonal-split / hero_text: on-solid-panel / hero_footer: booking-bar / hero_fingerprint: diagonal-split/on-solid-panel/booking-bar**

- **diagonal-split**: the hero is a night (#0E0A1C) section, height `min(100svh, 900px)`, min 720px desktop. Top half (y 76px to ~52%) is a photo band of two photos meeting on a diagonal seam: left `img-01-hero-vitrine` clipped by `clip-path: polygon(0 0, 58% 0, 46% 100%, 0 100%)` on the figure WRAPPER (not on a reveal target; the hero has no reveal), right `img-02-hero-board` clipped by `polygon(58% 0, 100% 0, 100% 100%, 46% 100%)`, a 6px night gap along the seam, plus the 3px chalk tape line on the seam (an absolutely positioned rotated 1px-high span, or an SVG line, aria-hidden). Photos object-fit cover. This is NOT full-bleed text over a photo: the lower half is solid night and the text sits on its own panel.
- **on-solid-panel**: the violet panel (#7C3AED, radius 0, padding 48px 56px) sits in the bottom half at left, overlapping up into the photo band by 64px. It holds eyebrow (Outfit 500 13px caps 0.12em #ECEAF4), H1 "Tenji Studio" (Outfit 300 `clamp(3rem, 7.5vw, 6.5rem)` / 0.95 / -0.03em, #FFFFFF), lead (Manrope 18px / 1.6 #F5F3FF, max 34ch): "We design exhibitions from the floor up - tape, light, vitrine, label - for museums, archives and touring shows.", button "Send a brief" (#ECEAF4 bg, #14102A text, radius 0, 16px 28px). Right of the panel on the night ground: three tiny facts in chalk (Manrope 14px): "Northport studio / 7 people / 46 exhibitions opened" (only facts from section 11).
- **booking-bar**: full-width bar at the bottom of the hero, inside the container, height 82px, background #17122B, 1px top hairline #A78BFA55. Four cells separated by 1px chalk 20% rules: label "Site walk" (Outfit 600 caps), "Next walks: Tuesday & Thursday", "90 minutes - free within 30 km of Northport", button "Book a walk" (violet #7C3AED, white). Not a form, no inputs (no form in first screen).
- **Parallax**: the hero is `sp-parallax` with `--sp-par: 8%` (desktop) / 5% (mobile via media query); the moving layers are the two `figure>img` in the photo band; the panel and booking bar are NOT inside a moving layer.
- **Mobile 390**: photo band becomes 56vw tall stacked diagonal (same clip-paths, seam keeps its angle), panel full width below it (overlap 32px), facts hidden, booking bar becomes a 2x2 grid then button full width. No vertical text, no absolutely positioned labels over text.

---

## 4. Home blocks (order, en; anchors in brackets)

| # | Block | Purpose | Layout / images | Copy | Effects |
|---|---|---|---|---|---|
| 1 | Hero [#top] | KV, booking | see section 3; img-01, img-02 | H1, 1 lead, 3 facts, booking bar | sp-parallax 8% |
| 2 | Tape the floor first [#studio] (S2) | Studio intro, method | chalk dot-grid band; left column 746 = `img-05-tape-floor` 1.4:1 with dimension "7460"; right 436 = notched bar "Tape the floor first" + 2 paragraphs (~110 words) + link "About the studio" | 2 paragraphs | text column sp-reveal--up |
| 3 | Work on the floor [#work] (S1) | Two featured projects | night; pool pair img-03 (short, 1.78:1) + img-04 (tall, 0.91:1) + captions; below a link "All projects (4)" | 2 captions + 1 intro line | captions sp-stagger + sp-reveal--up (images not revealed) |
| 4 | INSTALL [#process] (S3) | Process timeline | full-bleed gradient band, giant "INSTALL", horizontal row of 5 stages (5 columns desktop, each: number "01" Outfit 200 3rem, stage name, weeks, 2 lines), top 1px chalk line with 5 dots acting as the timeline axis; mobile = horizontal scroll-snap row (children NOT revealed) | 5 x ~30 words | word sp-reveal--wipe; stage row sp-stagger, each stage sp-reveal--up (row wraps on mobile into a 1-column list with a left dot axis; no horizontal scroll, so children may reveal) |
| 5 | Material library [#materials] | Asymmetric masonry (archetype) of materials and details | night alt #17122B; 3-column masonry 5:3:4 widths, 5 photos of different ratios: img-06 (0.75), img-07 (1.33), img-08 (1), img-11 (1.5), img-12 (0.8); each with a 12px "/ material" caption; a 1px dimension line over the first column | 1 intro paragraph (~60 words) | sp-stagger + sp-reveal--up on figures |
| 6 | Full-bleed parallax band [#light] | Mood: the room the night before opening | `img-13-gallery-night` full width 60vh, `sp-parallax --sp-par: 10%`; foreground quote on a small violet panel bottom-left: "We light the room before we write a single label." - Ines Varga | 1 quote | parallax |
| 7 | Fees and site walks [#fees] (S2) | Prices (same as Fees page) | chalk dot grid; notched bar "Fees"; dimension line "1240" above a full-width 3-column fee table (service / what is included / price right aligned nowrap), 6 rows; footnote on travel | 6 rows + 1 note | no reveal on table |
| 8 | People [#people] | Studio people as a text roster (not a 4-person grid) | night; left 436: `img-09-studio-bench` 0.8:1; right 746: list of 7 names + roles as rows with hairlines | 7 rows | rows sp-stagger + sp-reveal--left |
| 9 | Journal + newsletter [#journal] | 3 latest posts (query loop, text only titles + dates on hairlines) + subscribe | left 746 posts; right 436 a night card with "Studio letter" + newsletter `shippress_form_slot` (kind newsletter) | 3 posts, 2 lines | posts sp-reveal--up; form NO reveal |
| 10 | Send a brief [#brief] (S3 echo) | Single way to send a brief | gradient band (same as S3, 40vh), H2 "One page is enough to start." + button "Send a brief" -> /contact/ + mail link | 2 lines | none |
Home photo positions: img-01, 02, 03, 04, 05, 06, 07, 08, 11, 12, 13, 09 = **12** (>= 8). English copy >= 250 words, >= 3 narrative paragraphs (block 2 x2, block 5, block 3 intro).

### Difference from recent themes
| Theme | Their order | Ours |
|---|---|---|
| Ajiwai Pictures | split-photo hero + info bar > centred brief > sticky photo + call-sheet > window band > spreads > credits > ledger > book band > letter | diagonal-split + panel + booking bar > dot-grid sheet > glow pool pair > gradient INSTALL row > masonry > parallax quote > fee sheet > roster > journal + letter > gradient brief |
| Rinsho Society | two-tier header > panel + logos > notices > tiles > half-photo > parallax band > calendar > stories > fee table > digest | no tiles, no logo row, no notices; fees on a drafting sheet |
| Madoguchi Studio | below-photo + 4 cards > double queue > 5-column route > triptych > parallax > violet tile > start > notes | ours shares violet family: differ by night ground (they light), diagonal hero (they below-photo), gradient field band (they a tile), no cards at all |
| Baitai Desk | slot grid > problem photo > pair-swap rows > disc > four-step row > rate table > parallax > request > newsletter | no product grid, no disc; our timeline is a 5-stage band in a full gradient field |
Reasons: no other recent theme uses a light pool as the image device, a dotted drafting grid with dimension lines, or a full-viewport gradient field; ground is night, not paper.

---

## 5. Inner pages (>= 8; all with S2 head: notched label bar + dimension line)
1. **About** (`/about/`, standard about): founding 2014 story, pool pair img-09 + img-10, "what we refuse" list, 7 people roster with roles (same names).
2. **Process** (`/process/`): S3 gradient head "PROCESS" with the 5-stage horizontal row, then each stage as a dimension-sheet row (photo 746 / text 436): stage 1 img-05, 2 img-14, 3 img-12, 4 img-08, 5 img-15. Durations match section 11.
3. **Projects** (`/projects/`): 4 projects as pool pairs alternating sides, each with client type, city (fictional), year, floor area m2.
4. **Project: Salt Archive Hall** (`/salt-archive-hall/`): case page - brief, constraints, spec sheet (dot grid table stacked on mobile), outcome in plain words (no invented metrics), img-17 + img-10.
5. **Services** (`/services/`): permanent galleries, temporary/touring shows, vitrine & mount design, graphics & label systems, lighting plans - each a row with dimension line.
6. **Fees** (`/fees/`): the 6-row fee table (full width >= 782, price column nowrap right), what is included, payment terms (40% / 40% / 20%), travel rule.
7. **Book a site walk** (`/book-a-site-walk/`, booking page): what happens in 90 minutes, dates rule, form slot (kind contact) + mailto fallback "walk@tenji.example".
8. **Contact** (`/contact/`, standard contact): brief checklist (6 questions to answer), address, hours, form slot (kind contact) + mailto "brief@tenji.example"; gradient band behind.
9. **Newsletter** (`/newsletter/`, standalone): "Studio letter" monthly, what it contains, newsletter slot.
10. **Journal** (`/journal/`, role posts, empty content) + 3-6 demo posts with categories (Process, Materials, Notes) and tags; single, category, tag (templates/tag.html) templates with the S2 head.
11. **FAQ** (`/faq/`): 8 questions as details/summary rows on hairlines.

---

## 6. Colour (tok(a); vivid; first-screen saturated <= 55%, target 35-40%)
| Role | Hex | Share (home) | Source |
|---|---|---|---|
| base night | #0E0A1C | 45% | nido work wall #353535 shifted to violet-night (industry fit: galleries at night; stays the "dark wall") |
| night alt | #17122B | 10% | same |
| electric violet (primary) | #7C3AED | 18% | nido orb #8249E6 / gradient #9571E4 (within hue, -5% lightness) |
| lilac (secondary) | #A78BFA | 7% | nido #947BED / #A87CE9 |
| pink pocket (accent) | #F472B6 | 2% | nido #EB79BD (+3% lightness) |
| chalk | #ECEAF4 | 15% | gyre #FFFFFF ground, cooled to chalk |
| ink on chalk | #14102A | text | nido #151515 / gyre #333333 |
| caption grey | #A9A4C4 | text | nido #A0A0A0 tinted |
First screen: violet panel (~14%) + hero glow (~6%) + violet light in photos (~10%) = ~30-38%, under 55%. No beige anywhere. Buttons: primary #7C3AED/#FFFFFF, secondary #ECEAF4/#14102A. Links on night #C4B5FD, on chalk #6D28D9.

## 7. Type (font_direction: sans; tok(b))
- Latin display: **Outfit** (variable 200-700, woff2, files in assets/fonts). Latin body: **Manrope** (variable 400-700).
- Stacks: display `"Outfit", "Noto Sans TC", "Noto Sans JP", system-ui, sans-serif`; body `"Manrope", system-ui, -apple-system, "Segoe UI", sans-serif`.
- zh-TW: `:root:lang(zh-TW)` display `"Outfit", "Noto Sans TC", sans-serif` (bundled Noto Sans TC subset); body `"Manrope", "PingFang TC", "Microsoft JhengHei", "Noto Sans TC", system-ui, sans-serif` - per repo rule the body stack must not contain the bundled zh family name nor the JP font: use system names only (`"PingFang TC", "Microsoft JhengHei", sans-serif`).
- ja: display `"Outfit", "Noto Sans JP", sans-serif` (bundled subset); body system `"Hiragino Sans", "Yu Gothic", "Meiryo", sans-serif`. Gothic (sans) only; no Mincho / serif CJK anywhere.
- All fonts loaded via theme.json `fontFamilies` + `fontFace` (editor = front end); zh-TW / ja subsets included; copy shared/inc/editor-lang.php to inc/ and require it (style.css has :lang rules).
- Sizes (theme.json): small 0.75rem, base 1rem (body 17px Manrope 400 / 1.75), medium 1.25rem, large 2rem, x-large 2.75rem (work names, tok 44px), xx-large 4.25rem (H2 section titles 4.25rem Outfit 300 / 1.0 / -0.03em), huge `clamp(4.25rem, 11vw, 9rem)` (INSTALL / PROCESS words, Outfit 200, tok 138px/-0.04em). Max >= 4.25rem satisfied.
- Caps labels: Outfit 500 12-13px, tracking 0.12em (nav 14px caps, tok nido nav 14px). CJK sizes 0.75x Latin, CJK body line-height 1.85; de/fr `hyphens: auto`.

## 8. Spacing, radius, decoration (tok(c)(d)(f))
- Container 1240px, gutter 40px (20px mobile); columns 746 / 436, gutter 60 (gyre); pair 570 / 570, gap 126 (nido).
- Section padding 140px desktop (nido 140-200), 72px mobile.
- Radius 0 everywhere (images, buttons, panels, inputs). No box-shadow; the only soft effect is the violet radial glow.
- Hairlines 1px (#ECEAF4 at 20% on night, #14102A at 25% on chalk). Dimension lines 1px with 7px arrowheads, label 12px. Plus-ticks 12px. Dot grid 2px dots / 20px on chalk. Tape lines 3px chalk at 60%. Grain 12% overlay on violet areas.
- Images: no masks except the hero diagonal clip; ratios 1.78, 1.4, 1.33, 1, 0.91, 0.8, 0.75 (tok(e)).

## 9. Responsive
- 390px first screen: no vertical text, no absolutely positioned label over text; the tape-line and dimension line are decorative and must not overlap the H1 or lead (dimension line hidden < 600px).
- Fee table (home and Fees page): at >= 782px full container width (1240), `table-layout: fixed`, price column 180px, `white-space: nowrap; text-align: right`, never clipped (check at 800 and 1280). < 782px every table stacks: each row a block, cells as label/value lines (`td::before` must NOT use content text -> use a visible `<span class="tj-cell-label">` in the markup, hidden >= 782).
- Pool pair: < 782 stacks, glow 360px centred between the two stacked photos. Masonry: 2 columns 600-1023, 1 column < 600. INSTALL row: 5 columns >= 1024, 1-column list with left dot axis < 1024 (no horizontal scroll). No horizontal overflow at 390 / 1280.

## 10. Images (17; all generated by scripts/grok-image.sh; one STYLE; 0 cut-outs; <= 300 KB, <= 2000px, webp)
**STYLE (identical for every image, IMAGERY photo):**
`low-key documentary photograph, museum gallery interior at night before opening, dark charcoal-violet shadows, a single violet-tinted light source per frame, fine film grain, matte, 35mm lens, international neutral contemporary setting, diverse adults seen at a distance or from behind or hands only, no faces in close-up, no text, no letters, no logos, no signage, no brands`

| # | File | Subject / composition | Ratio | Used on (one place per page) | Home |
|---|---|---|---|---|---|
| 01 | img-01-hero-vitrine | empty glass vitrine being aligned on a taped concrete floor, violet pool of light under it, a hand with a spirit level, left-weighted | 4:3 | Home hero left | yes |
| 02 | img-02-hero-board | material board: fabric swatches, metal and wood samples, a tape roll, on a dark table, violet side light | 4:3 | Home hero right | yes |
| 03 | img-03-vitrine-align | wide view of a row of vitrines in a dark hall, two people from behind adjusting one | 16:9 | Home S1 left; Projects (row 1) | yes |
| 04 | img-04-material-board | tall wall of mounted objects on a dark plinth wall, violet wash from above | 10:11 (0.91) | Home S1 right; Projects (row 1) | yes |
| 05 | img-05-tape-floor | overhead: chalk tape lines and numbers-free marks on a dark concrete floor, kneeling hands | 7:5 | Home S2; Process stage 1 | yes |
| 06 | img-06-mount-detail | brass object mount close-up holding a ceramic fragment | 3:4 | Home masonry; Services | yes |
| 07 | img-07-label-proof | blank label panels (no text) pinned for a colour proof under violet light | 4:3 | Home masonry; Services | yes |
| 08 | img-08-lighting-track | track spotlights being aimed, ladder silhouette | 1:1 | Home masonry; Process stage 4 | yes |
| 09 | img-09-studio-bench | studio bench with a scale model of a gallery, cutting mat, night window | 4:5 | Home People; About | yes |
| 10 | img-10-scale-model | close-up of a white card scale model lit by one violet lamp | 4:3 | About pool pair; Project Salt Archive Hall | - |
| 11 | img-11-fabric-swatch | fabric and paint swatches fanned on dark felt | 3:2 | Home masonry; FAQ head | yes |
| 12 | img-12-crate-open | opened museum crate with foam cut-outs, gloved hands lifting an object | 4:5 | Home masonry; Process stage 3 | yes |
| 13 | img-13-gallery-night | wide empty gallery the night before opening, violet glow on floor, plinths | 21:9 | Home parallax band; Contact head | yes |
| 14 | img-14-site-walk | two people from behind walking an empty hall with a tape measure and clipboard | 3:2 | Process stage 2; Book a site walk | - |
| 15 | img-15-install-crew | install crew silhouettes lifting a large frame onto a wall | 16:9 | Process stage 5; Projects row 3 | - |
| 16 | img-16-touring-cases | stacked touring cases in a loading bay, violet rim light | 3:2 | Services (touring); Projects row 4 | - |
| 17 | img-17-archive-hall | long archive hall with salt-white display tables, low light | 16:9 | Project Salt Archive Hall hero; Projects row 2 | - |
Total 17 images (12-18). Home uses 12 different images, none repeated on the same page.

## 11. Fixed facts (brand.md; identical on every page and in all five languages)
- Name Tenji Studio; founded **2014**; studio: **Unit 4, 18 Quay Row, Northport** (fictional); hours **Tuesday-Saturday 10:00-18:00**; site walks **Tuesday and Thursday, 90 minutes**, free within **30 km**, beyond that travel at cost.
- Exhibitions opened since 2014: **46**. People: **7** -
  Ines Varga (founder, exhibition designer), Tomas Okafor (spatial designer), Lea Brandt (graphic and label systems), Mira Castell (lighting designer), Jun Halvorsen (mount maker and install lead), Amara Diallo (project manager), Sofia Renn (studio coordinator).
- Process (5 stages, weeks): 01 Site walk & brief (week 1) / 02 Floor plan & tape-out (weeks 2-4) / 03 Vitrines, mounts & materials (weeks 5-10) / 04 Light & labels (weeks 11-13) / 05 Install & handover (weeks 14-16).
- Fees (6): Site walk - free within 30 km / Concept sheet (floor plan + tape-out, one room up to 150 m2) - EUR 2,400 / Exhibition design, temporary show (up to 400 m2) - from EUR 18,000 / Exhibition design, permanent gallery - from EUR 42,000 / Vitrine & mount package (per vitrine) - from EUR 1,350 / Install supervision (per day) - EUR 780. Payment 40 / 40 / 20.
- Projects (4): Salt Archive Hall (city archive, permanent, 2025, 620 m2) / Harbour Light (touring photo show, 2024, 280 m2) / The Weaver's Room (textile museum gallery, 2023, 190 m2) / Glass and Ash (temporary ceramics show, 2022, 340 m2).
- Emails: brief@tenji.example (contact), walk@tenji.example (site walk), letter@tenji.example (newsletter). No awards, no real clients, no guaranteed outcomes.

## 12. Scroll effects (pipeline/scroll-effects-spec.md; sp-* classes only; hero gets no reveal)
| Effect | Class | Where | Source | Trigger / time / easing |
|---|---|---|---|---|
| Caption fade-up in sequence | `sp-reveal sp-reveal--up` in `sp-stagger` parents | S1 captions, masonry figures, People rows (`--left`), journal posts, S2 text column | nido work captions | viewport entry; set `--sp-dur: 400ms`, ease `cubic-bezier(.4,.4,0,1)`, `--sp-dist: 20px`; stagger 0.12s (built-in) |
| Wipe-in of the giant word | `sp-reveal sp-reveal--wipe` | "INSTALL" word (home), "PROCESS" word (Process) | nido section word fade over the field; gyre title flicker replaced by wipe | viewport entry; 400ms cubic-bezier(.4,.4,0,1) |
| Parallax | `sp-parallax` | hero photo band (`--sp-par: 8%`, mobile 5%), full-bleed night band block 6 (`--sp-par: 10%`, mobile 6%) | nido gradient-stop motion and Lenis glide -> translated to layer parallax | CSS scroll-driven `view()`; JS fallback IO + translate3d |
No reveal on: hero, forms, fee tables, legal text, children of any horizontal row. Breathing glow is a CSS keyframe (8s ease-in-out), disabled by `prefers-reduced-motion` and `?sp-static`.

### Parallax (required)
- **Primary**: Hero (block 1). Outer Group `.tj-hero.sp-parallax`, `--sp-par: 8%` (>= 782) / `5%` (< 782). Moving layers: the two `figure>img` (img-01, img-02) inside their clipped figures (the figure wrapper clips + `overflow: clip`; the img moves). Foreground (violet panel, H1, booking bar) is outside the moving layer. Reference counterpart: nido's breathing object + scroll-driven gradient bloom.
- **Second**: Block 6 full-bleed band, Group `.sp-parallax` with direct `img` img-13, `--sp-par: 10%` (mobile 6%); quote panel is foreground.
- Both stay on mobile; check-parallax.mjs must measure >= 6px.

## 13. Form contract v1 (steps/form-contract-v1 present)
- Copy pipeline/assets/forms/shippress-forms.php -> inc/, CSS + editor JS -> assets/, require in functions.php.
- **Contact** (`/contact/`): `shippress_form_slot(kind contact)` after the brief checklist; fallback = buffered literal mailto button "Email your brief" -> `mailto:brief@tenji.example?subject=...` (subject via `_t()`).
- **Book a site walk** (`/book-a-site-walk/`): `shippress_form_slot(kind contact)`; fallback mailto button "Request a site walk" -> walk@tenji.example.
- **Newsletter** page (standalone, not an alias of the journal) + home block 9 card + footer: `shippress_form_slot(kind newsletter, email letter@tenji.example, label forms_email, submit forms_subscribe, notice forms_mail_notice, subject forms_mail_subject)`. Plugins: MailPoet / MC4WP first; CF7 / WPForms only via an explicit newsletter form id. No plugin: required email input + submit, native mailto POST, notice "Opens your email app. Send the request to subscribe; you are not subscribed yet."
- Fields shown by plugin forms (contact): name, email, organisation, venue / city, opening date, floor area (m2), message; booking: name, email, venue address, preferred day (Tue / Thu), message. Styling must cover input, textarea, select, checkbox/radio, label, submit, focus, error, success.
- Tokens: `--sp-form-accent: var(--wp--preset--color--violet)` #7C3AED; `--sp-form-on-accent: #FFFFFF`; `--sp-form-radius: 0`; `--sp-form-focus: #A78BFA` (2px outline, offset 2px); on chalk: `--sp-form-surface: #FFFFFF`, `--sp-form-text: #14102A`, border #14102A40; on night cards (home block 9, footer, contact on gradient): `--sp-form-surface: #17122B`, `--sp-form-text: #ECEAF4`, border #ECEAF440. Error #F472B6 text + 1px border on night, #BE185D on chalk; success #A7F3D0 on night, #047857 on chalk.
- Five-language strings (en, zh-TW, ja, fr, de) for labels, submit, fallback buttons, notice, mail subject: semantic keys in inc/i18n/en.php, `L10N_SEMANTIC=1`.
- Forms: no sp-reveal, never in the first screen (the hero booking bar is a link, not a form).

## 14. Home acceptance checklist
- [ ] Hero = diagonal seam between img-01 and img-02 in the top half, violet solid panel with H1 crossing the seam, booking bar at the foot; not full-bleed text-on-photo.
- [ ] All 7 KV checklist rows visible at 1440x900 without scrolling (glow pool, seam + tape, centred nav, violet panel H1, grain, dimension "7460", booking bar).
- [ ] S1 pool: two photos of different heights (>= 1.9x), visible violet glow spilling on both, no cards.
- [ ] S2 sheet: dot grid visible, dimension lines with numbers, notched dark label bar (block 2 and fees).
- [ ] S3 gradient: full-bleed violet gradient + grain, thin INSTALL >= 4.25rem, 5 stages in a horizontal row (desktop).
- [ ] >= 8 home image positions (planned 12), no image repeated on the page; no cut-outs.
- [ ] Fees: 6 rows, prices match section 11, full width and nowrap price at 800 and 1280; stacked at 390.
- [ ] Parallax hero + band measured >= 6px desktop and mobile; reduced motion 0.
- [ ] Reveal only on listed blocks; none on hero, forms, table.
- [ ] Newsletter slot in block 9 and footer; email + submit visible without plugins.
- [ ] First-screen saturated share <= 55% (check-first-screen.py), >= 250 English words, auto-gates pass.

## 15. Similarity table (target 80%)
| Dimension | Reference value | Tenji Studio value |
|---|---|---|
| Ground | nido #353535 charcoal work wall (60%) | #0E0A1C night (45%) + #17122B (10%) |
| Primary / gradient | #8249E6, #9571E4 > #947BED, pink #EB79BD | #7C3AED > #8B5CF6 > #A78BFA, pink #F472B6 |
| Captions | #A0A0A0 12px | #A9A4C4 12px |
| Display type | Cinzel 400-500, section word 138px / 0.85 / -0.04em | Outfit 200-300, clamp(4.25rem, 11vw, 9rem) / 0.85 / -0.04em (sans per row) |
| Work names | 44px / -0.02em | 2.75rem / -0.02em |
| Body | 16px / 1.8 | Manrope 17px / 1.75 |
| Work pair | 570 + 570, gap 126, heights 321 / 625 | 570 + 570, gap 126, ratios 1.78 / 0.91 (~321 / ~625) |
| Glow orb | radial #693B74 > #A87CE9 behind seam | radial #A78BFA > #7C3AED, 640px, blur 40 |
| Drafting grid | gyre 2px dots / 20px, dimension 1px #999 + mm label, 12px ticks | same: 2px / 20px, 1px + "7460", 12px ticks |
| Columns | gyre 746 / 436, gutter 60 | 746 / 436, gutter 60 |
| Label bar | gyre #333 bar, 40px bold, stepped notch | #14102A bar, Outfit 600 2.5rem, stepped notch |
| Radius / shadow | 0 / none | 0 / none |
| Motion | 400ms cubic-bezier(.4,.4,0,1); hover 300ms ease-in-out; gradient-stop animation; Lenis | 400ms cubic-bezier(.4,.4,0,1) reveals; hover 300ms; parallax 8-10%; no library |
| Gutter / section gap | 40px / 140-200px | 40px / 140px |
Own photos and copy only; no reference images, text or logo are reused.
