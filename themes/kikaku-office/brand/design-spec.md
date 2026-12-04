# Kikaku Office: design spec (stage 1 spec, binding for implementation)

> Repo copy (English only, check-themes CJK rule). The run copy (`cc-runs/th-kikaku-office/design-spec.md`) is identical except that the KV checklist header uses the pipeline's original column names.

Slug `kikaku-office`, a **fractional chief marketing officer for hardware startups** ("kikaku" = planning). Type **business** (declares WooCommerce compatibility, does not need it; everything works with WooCommerce off). Row b48-2: archetype split-screen, hero **diagonal-split**, first screen **top-bottom-halves**, nav **split**, page structure **people-story**, palette "emerald" (row palette name in the plan) (**vivid**), font direction **sans**, five languages (en, zh-TW, ja, fr, de), track personal-brand.

- Main reference: **LINE** https://line.me/en/ (emerald brand colour, ink on white, heavy geometric sans; full-window documentary hero that opens from a slit while a green bar wipes; dashed centre spine with photos flush to it and phone mocks hanging over the photo edge; grey band of cropped device frames).
- Secondary: **LINE Yahoo for Business** https://linebiz.com/jp/ (first screen only: a white notice card docked across the bottom edge of the photo, colour ribbons crossing the photo diagonally → justification for the card row docked across the seam and the diagonal seam itself).
- Measurements: `brand/reference-tokens.md`, quoted below as **RT(a)…RT(g)**. Screens: `brand/ref/line-first.png`, `scroll-line-900.png`, `scroll-line-1800.png`, `scroll-line-2700.png`, `linebiz-first.png`, `scroll-linebiz-900.png`.
- **Imagery: photo** (stage-a IMAGERY = photo; line.me leads with documentary photographs of people with devices in real rooms; its phone screenshots are replaced by our own HTML "screens" built from blocks, never images of UI).

We borrow structure, techniques, colour relationships, measurements and the key-visual concept. We never copy LINE's photographs, UI screenshots, stickers/characters, copy, icons, logo or a whole page layout.

Class / pattern prefix: `kk-`.

---

## 0. Fixed brand facts (identical on every page, in every language)

- **Kikaku Office**, a fractional marketing office for hardware startups that have a working product and no narrative. Founded **2018** by **Hanne Vestergaard**. Office and workshop room: **Studio 6, 31 Tannery Row, Westhaven** (fictional, international-neutral; local address order per language in brand.md). Phone **+00 30 5521 0718** (fictional format). Email **`hello@kikaku-office.example`** (the single recipient for every mailto and form fallback).
- **Office hours**: **Mon–Thu 09:00–18:00**, **Fri 09:00–14:00**, closed Sat–Sun and public holidays.
- **Working sessions** run **Tuesday or Thursday, 10:00–16:00**, at the founder's workshop or in Studio 6.
- **Capacity**: two advisers, each with **two companies at a time** → **four companies at a time** (copy line: "We work with four companies at a time.").
- **The first ninety days (3 chapters; the row's signature "first ninety days"; two days a week)**:
  1. **Days 1–30 · Listen and find the sentence** — sit at the bench with the engineers, call twelve customers or pilot users, write the one sentence the whole company repeats.
  2. **Days 31–60 · Build the launch board** — one wall (physical and shared) holding who it is for, why now, proof, the demo, the launch page and the channels; the launch page and a two-minute demo are made here.
  3. **Days 61–90 · Launch and hand over** — the launch itself, the pilot list, and a hiring brief so the company's own first marketer can run it after day 90.
- **One working session (the day, "a day at Kikaku")**: 10:00 You tell it badly (on purpose) · 11:00 Bench walk with the engineers · 12:30 Lunch at the bench · 13:30 Find the sentence · 14:30 First launch board · 15:30 What we would do in ninety days · 16:00 Close, written notes within two working days. **What you bring**: the prototype · your last ten customer emails · the deck you dislike most.
- **The single way to book (4 parts; prose rows, never a step grid)**: **Intro call** (30 min, free, with Theo and an adviser) → **Working session** (one day) → **Decide** (within 14 days; no follow-up pressure) → **Day 1** of the ninety days.
- **Named people (7, fictional; no real credentials, employers, awards or media)**:
  1. **Hanne Vestergaard** — founder and fractional CMO (lead adviser). Twelve years marketing bench instruments and home devices before founding Kikaku in 2018. She is the adviser in the hero photo K1 and in A1.
  2. **Kofi Mensah** — fractional CMO (second adviser), consumer and mobility devices.
  3. **Marisol Ortega** — positioning and copy (writes the sentence with the founders).
  4. **Lucía Ferraro** — design lead (launch boards, launch pages, decks).
  5. **Ilya Petrov** — launch producer (demo videos, product photography days, launch evenings).
  6. **Amara Okafor** — customer research (interviews, pilot lists).
  7. **Theo Lindqvist** — operations; books every intro call and working session.
- **Fees (6 items, EUR in every language, no conversion; excluding VAT)**:
  | Item | Scope | Price |
  |---|---|---|
  | Intro call | 30 min, video or Studio 6 | Free |
  | Working session | one day, 10:00–16:00 | €1,600 |
  | First ninety days | two days a week, 90 days | €21,000 |
  | After day 90 (monthly, optional) | one day a week | €3,900 / month |
  | Launch review | half day + written notes in 3 working days | €850 |
  | First-marketer hiring brief | fixed, two weeks | €2,400 |
  Note line (everywhere fees appear): "Prices in euros, excluding VAT. The ninety days are invoiced in three monthly parts of €7,000. The working-session fee is credited if you start the ninety days within 30 days. The monthly retainer ends with 30 days' notice."
  Home shows only the line: **Working session €1,600 · First ninety days €21,000 · After that €3,900 a month (optional)**.
- **Cases (4; first names + product type; "in her/his/their case" framing; no guaranteed-result wording, no metrics claims, no real companies, events or media)**:
  1. **Nadia — water-quality sensor for home taps.** Arrived with a working sensor and a forty-slide deck; left the ninety days with one sentence, a launch page and a pilot list her own team now runs. (Home featured; photo C1.)
  2. **Felix and Oona — e-bike conversion kit.** Two engineers who explained torque first; the working session turned their demo into "your old bike, home in ten minutes" and their launch evening was held in a bike workshop. (C2)
  3. **Samir — benchtop pipetting robot for small labs.** Sold to lab managers, not scientists; days 1–30 were twelve calls with lab managers and changed who the launch page talks to. (C3)
  4. **Grace — hive scale for beekeepers.** After day 90 she hired her first marketer from our brief and kept one day a month with Kofi. (C4)
- **Copy facts for `brand.md`**: audience = hardware founders (seed to Series A) with a working prototype; tone = plain, warm, practical, short sentences, no hype; "a day" paragraph uses the working-session schedule above and must contain the word **day** / **daily routine**.

---

## 1. Signature techniques (three, obvious at a glance; not to be diluted)

### T1. Slit-to-window documentary photo with a diagonal seam over an emerald field (line.me hero `startMv` / `startBox`, RT(e)(g); seam from linebiz ribbons/notice card)
- **Reference (line-first.png):** under a 75 px white header, a documentary photo (person on a bed holding a phone with a green screen) fills the window, 1440 × 825. On load a green block wipes across (scaleX 0→1→0) and the photo opens from a **720 × 160 slit** to the whole window in 2.1 s; the header then slides down. A heavy white 150 px title sits bottom-left at x 150 with a sub-line and square outline buttons.
- **Ours (home hero, §3):** the photo window spans the full width under the header and **ends in a diagonal seam** (`clip-path: polygon(0 0, 100% 0, 100% 72%, 0 100%)` on a 420 px tall window at 1440: bottom edge at y 495 on the left, y 377 on the right → **118 px rake**). Under the seam the hero is a **solid emerald field `#06C755`**; the heavy ink title, lead and buttons sit **on the emerald field below the photo** (hero_text below-photo); a row of three white outcome cards straddles the field's bottom edge (hero_footer card-row). On load: emerald bar wipe in the 720 × 160 slit, photo opens from the slit into the diagonal window, header drops in (exact keyframes §7).
- **Inner pages:** every inner page head (10 pages) repeats the window + seam + emerald field at a lower height: window `clamp(220px, 24vw, 340px)` with the same polygon (`100% 72%`), emerald field below holding eyebrow + H1 (ink) + one-line lead; no card row, no intro animation (static), photo per §4.
- **Not to be diluted:** the seam is one straight diagonal with **≥ 100 px rake at 1440** (never < 6% of the viewport width), radius 0, no gradient fade, no border on the cut; the field below is **flat full-strength `#06C755`** (not mint, not a tint, not a gradient); the title is heavy (800) ink, never white-on-emerald; the photo never carries text.

### T2. Dashed centre spine with ring nodes, photo flush to the spine, hanging "launch card" device (line.me feature rows, scroll-line-900.png, RT(c)(d)(e)(f))
- **Reference:** a 1 px dashed grey line (#B2B2B2) runs down the exact page centre (x 720) through each feature row and ends in a 20 px ring node. One half: an 80 × 80 white app tile (radius ~20, 1 px #E5E5E5, a 28 × 4 green bar inside), H3 40/48 700 ink, a 20 px green sub-line, grey body 20/32, a 150 × 60 square outline button with a glyph. Other half: a 580 × 430 photo with square corners **flush to the spine** (x 720–1300), and a phone mock (190 × 400, 10 px black rim, radius ~38, shadow `0 10px 30px rgba(0,0,0,.18)`) hanging over the photo's outer edge (x 1165–1355, top +65 px, bottom 35 px below the photo). Rows alternate sides.
- **Ours (`kk-spine`):** home block 2 (adviser story, 1 row) and home block 4 (the first ninety days, 3 rows alternating) use exactly that geometry. The app tile shows a short ink label (block 2 "HV"; block 4 "1–30", "31–60", "61–90") over the 28 × 4 emerald bar. The phone mock becomes a **launch card**: the same device frame, but its "screen" is built from blocks (emerald header strip + real, editable text lines, §3) showing the artefact of that row. Never a screenshot image.
- **Inner pages:** About (3 rows: Hanne's story), First ninety days (3 chapter rows, expanded), Working session (the day as 4 rows), Cases (4 rows, one per case) → 4 pages. Each spine starts under the T1 head with a 120 px dashed lead-in and ends with a ring node above the close.
- **Not to be diluted:** the line is dashed (`border-left: 1px dashed #B2B2B2`), exactly at 50% of the viewport at ≥ 1024; photos touch the spine with **0 gap** and have radius 0; the launch card overlaps the photo's outer edge by 100–135 px and drops ≥ 35 px below it; the ring node (20 px, 1 px #B2B2B2 ring, white fill, 4 px #B2B2B2 centre dot) ends every row.

### T3. Soft grey band of tall device frames cropped at the foot (line.me "Messenger APP" row, scroll-line-2700.png, RT(c)(d))
- **Reference:** a #F7F8F9 band; a huge centred bold H2 with a centred sub; **3 + 2** columns (420 px each on a 1,320 px measure, the second row centred) of phone frames whose bottoms are cut off by the column edge (≈ 160 × 245 visible), with a centred H3 (≈ 26 px 700) and two centred grey lines under each.
- **Ours (`kk-keeps`, home block 3 "What a founder keeps"):** same band, same 3 + 2 arrangement and 420 px columns; frames 180 × 270 visible, 10 px ink rim, top radius 38 px, cut flat at the foot by a 1 px `#E5E5E5` baseline; screens are **HTML mini-documents** (the five things a founder keeps after ninety days, §3). Centred H3 1.625rem 700 and two centred grey lines.
- **Inner pages:** First ninety days (same five frames under the chapters), Working session ("What you bring": 3 frames in one row: prototype / ten emails / the deck), Fees (3 frames for the three engagements above the table) → 3 pages.
- **Not to be diluted:** frames stay tall (height ≥ 1.5 × width) and are visibly **cropped at the foot**; the band is flat `#F7F8F9`; 3 + 2 centred layout at ≥ 1024 (not 5 in a row, not a carousel); titles centred.

### Supporting (from the reference, required, not counted as signatures)
- **Square buttons** (RT(d)): a 60 × 60 icon box + a text box 60 px high (min 150 px wide), joined, **radius 2 px**, 1 px border; label Public Sans 700 0.875rem. Variants: (a) on white: white fill, 1 px `#CCCCCC`, ink label; (b) primary on white: `#06C755` fill + ink label, 1 px `#06C755`; (c) on emerald: white fill, 1 px `#1E1E1E`, ink label. Icons are our own 1.5 px line SVGs (calendar, arrow, mail, external), inline, `aria-hidden`.
- **Pills** (RT(d)): category / chapter pills 36 px high, radius 50 px, 1 px `#07B53B` border, label `#04883A` 0.8125rem 700 on white; "selected" pill `#06C755` fill with ink label.
- **Header** (RT(c), split nav): white, **75 px**, 1 px `#E5E5E5` hairline below. Wordmark "Kikaku Office" Schibsted Grotesk 800 1.375rem ink at x 30. Nav centred (4 items: **Adviser · Ninety days · Cases · Fees**), Public Sans 700 1.0625rem ink, gap 86 px, current item with a 3 px ink bar 8 px under the label (RT(b)). Right (x −30): square button variant (b) "Book a session" (icon box calendar + text box). One menu only; the other pages are in the footer. < 1024: 64 px, wordmark + square 44 px menu button labelled "Menu".
- **Emerald sub-line** under every H3 (RT(b)): 1.25rem / 1.4, `#04883A` (AA on white; RT `#07B53B` → darkened, §5).

---

## 2. Key visual concept

### (1) Reference first screen: concept, story, signature motion
- **Draws:** a bright bedroom in daylight; a child in a striped top lies on a pink pillow holding a phone whose screen is a flat brand-green field with the logo; soft cushions fill the frame. Over the lower-left, the heavy white title "Life on LINE", the sub-line "LINE—always at your side.", a small "Download" label and three square outline buttons; a tiny "Scroll" cue with a 1 × 80 px line at bottom centre. White header with three centred items and a language switch.
- **Story:** the product is not a feature list, it lives in ordinary moments of daily life, always at your side; the only strong colour in the photo is the product's green.
- **Signature motion:** a green block wipes across (scaleX 0→1, then out to the right), the photo opens from a 720 × 160 slit into the whole window (2.1 s), the header slides down after the photo lands, the scroll cue line grows and falls (0.9 s loop).

### (2) Our translation (same composition idea, same motion concept, same image type)
A bright workshop office in daylight: a hardware founder (woman, 30s) and the adviser Hanne (50s, short silver hair, ink sweater) stand at a tall **launch board** covered with blank cards; the founder holds a small prototype whose screen glows flat **emerald** — the only strong colour in the photograph, exactly as LINE's green phone screen. Hanne is pointing at one card, mid-sentence. The story: **"Your product already works. In ninety days, next to you, it gets a story everyone repeats."** The product sits in an ordinary working moment, not on a pedestal; the adviser is at your side (LINE "always at your side" → "next to you for ninety days"). Motion: the same emerald bar wipe and slit-to-window opening, but the window lands on a **diagonal seam** over a flat emerald field (row composition diagonal-split), the heavy ink title stands on the field below the photo, and three outcome cards sit across the field's lower edge (linebiz's notice card docked on the photo edge). The header drops in last. The photo then drifts slowly on scroll (`sp-parallax`).

### (3) KV checklist (all implemented in the home first screen at 1440 × 900 and visible; at 1280 × 900 the same, scaled)
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Full-window documentary photo, a person holding a phone with a brand-green screen | Founder + adviser at a launch board, founder holding a prototype with an emerald screen; window full width, diagonal seam at the bottom | x 0–1440, y 75–495 (left) / 377 (right), `polygon(0 0,100% 0,100% 72%,0 100%)`; subjects in x 760–1300 | slit-to-window intro 2.1 s; then `sp-parallax --sp-par: 8%` (mobile 6%) | **K1** |
| 2 | Green block wipe + green as the product colour | Emerald bar wipe in the 720 × 160 slit at the window centre, then the flat `#06C755` field revealed under the seam (≈ 35–40% of the first screen) | bar: x 360–1080, y 205–365; field: seam → y 840 | bar scaleX 0→1 (0–0.35 s, origin left), out 0.6–0.9 s (origin right) | — |
| 3 | Heavy 150 px white title bottom-left at x 150 | Heavy ink title "Built it. / Now tell it." Schibsted Grotesk 800, 4.75rem / 1.0, on the emerald field below the photo | x 150, y 515–667 (2 lines), max-width 820 | none (visible at first paint) | — |
| 4 | Sub-line + "Download" label + three square outline buttons | Lead (1.25rem / 1.6 ink, 3 lines) + square button (c) "Book a working session" (calendar icon box) + text link "Read Hanne's story →" | right column x 1010–1290, y 470–690 | hover only (0.2 s) | — |
| 5 | (linebiz) white notice card docked across the photo's bottom edge | Card row: 3 white outcome cards 400 × 210, radius 20, each with a 120 × 162 photo thumb (radius 14) and chapter text, straddling the field's bottom edge | x 150–1290 (gap 30), y 690–900; field ends y 840, so 60 px of each card hangs over the white block below | none (first screen; static) | **H1, H2, H3** |
| 6 | White header, centred 3-item nav with current underline, slides down after the photo | Split header 75 px: wordmark left, 4 centred items with a 3 px ink current bar, square "Book a session" right | y 0–75 | translateY(−105%)→0 at 1.7–2.1 s, ease | — |

The reference's "Scroll" cue is intentionally not reproduced (the card row occupies the fold). K1, H1, H2, H3 are in the image list (§6) and marked **home**.

---

## 3. Home page

### First screen composition (1440 × 900)
**hero_composition: diagonal-split · hero_text: below-photo · hero_footer: card-row · hero_fingerprint: diagonal-split/below-photo/card-row**

- **diagonal-split:** the hero is one Group `kk-hero`, full bleed, background `#06C755`, `min-height: 765px` at ≥ 1024 (y 75–840). Inside, at the top, the **window** `kk-hero__window`: `position: relative; height: clamp(300px, 29.2vw, 420px)` (420 at 1440, 374 at 1280), full width, background `#FFFFFF`, `clip-path: polygon(0 0, 100% 0, 100% 72%, 0 100%)` — the seam falls from the right (72% of the window height) to the left (100%), a single straight diagonal; the emerald group background shows under it. In the window: `figure.kk-open` (100% × 100%, carries the intro `clip-path: inset()` animation only) > `div.sp-parallax` (observed, no clip-path, `overflow: clip`, 100% × 100%) > `img` K1 `object-fit: cover; object-position: 62% 40%` (subjects right of centre so the seam cuts empty board / floor on the left). This is the "split": photo above, emerald field below, divided by a diagonal — **not** full-bleed text-over-photo.
- **below-photo:** all hero text sits on the emerald field under the seam, never on the photo. Left column (x 150, max-width 820 px, top 20 px below the seam at its x): eyebrow "Fractional marketing for hardware startups" (Public Sans 700 0.875rem, letter-spacing 0.02em, ink, sentence case); **H1** "Built it. / Now tell it." Schibsted Grotesk **800**, `clamp(3rem, 5.6vw, 4.75rem)` / 1.0, letter-spacing −0.02em (RT(b)), ink `#1E1E1E`, two lines, a 6 px white underline bar (`text-decoration: underline 6px #FFFFFF; text-underline-offset: 10px`) on "tell it" only. Right column (x 1010–1290, 280 px; at 1280: x 900–1150): lead Public Sans 400 1.25rem / 1.6 ink: "You have a product that works and a deck nobody repeats. For ninety days, two days a week, Hanne works at your bench until the whole company says the same sentence." then square button (c) "Book a working session" and under it a 1rem 700 ink text link "Read Hanne's story →". The right column top sits ≥ 40 px below the seam at x 1010 (seam y ≈ 412; column from y 470).
- **card-row:** `kk-hero__cards`, part of the hero Group, a 3-column row x 150–1290 (container 1140, gap 30), top at y 690, cards 400 × 210 (at 1280: 3 × 353), so the field ends at y 840 and each card hangs 60 px over the next (white) block. Card: white, radius 20, 1 px `#E5E5E5`, shadow `0 10px 30px rgba(0,0,0,.08)` (lighter than RT phone mock), padding 24; left a 120 × 162 photo (radius 14, `object-fit: cover`) **H1 / H2 / H3**; right: pill-less label "Days 1–30" (0.8125rem 700 `#04883A`), H3 1.375rem / 1.25 700 ink, 2 lines 0.9375rem / 1.5 `#616161`, and the 28 × 4 emerald bar (radius 2) at the bottom-right (RT(f) tile badge).
  1. **H1** · "Days 1–30" · **One sentence** · "Everyone in the company says the same thing, in the same words."
  2. **H2** · "Days 31–60" · **A launch board** · "Who it is for, why now, proof and the demo on one wall."
  3. **H3** · "Days 61–90" · **A team that owns it** · "A launch, a pilot list and a brief for your first marketer."
- **Header:** y 0–75 (§1 supporting), slides in after the photo (§7).
- **Forbidden in the first screen:** table, form, search box, reveal classes, vertical text, text on the photo, giant centred text, cutout objects.
- **Tablet 782–1023:** window height 30vw; left column full width (H1 clamp min 3rem), right column moves under the H1 (lead max-width 560, button), cards 3 columns at 32% each with photo thumbs 88 × 120; field grows to content.
- **Mobile 390 (no absolute text, no vertical text):** header 64 px. Window in flow, full width, `aspect-ratio: 4 / 3.2`, polygon kept (`100% 78%` on mobile so the seam stays visible: ≈ 69 px rake at 390), K1 `object-position: 68% 40%`, `sp-parallax --sp-par: 6%`. Emerald field in flow, padding 24 / 20: eyebrow, H1 2.75rem / 1.02 (two lines), lead 1.0625rem / 1.55, square button full width (calc(100% − 0)), text link. Cards **stacked** 1 per row (100% width, horizontal layout: thumb 96 × 120 left, text right), gap 12, the last card hangs 40 px over the next block. The intro animation also runs on mobile (slit = 60% × 30% of the window) unless reduced motion.

### Block order (people-story: hero → adviser story → what a founder keeps → first ninety days → the working session day → fees and proof → journal → one way to book)
| # | Pattern | Purpose | Layout, photos | Copy |
|---|---|---|---|---|
| 1 | `kk-hero` | KV, promise | first screen above. **K1, H1, H2, H3** | eyebrow + H1 + 35-word lead + 3 cards × 14 words |
| 2 | `kk-story` (T2, 1 row) | the adviser story | white, padding 160 top (room for the hanging cards) / 120. Spine lead-in from the block top. Text half left (x 160–620): tile "HV", eyebrow "The adviser", H3 "Hanne starts at your bench.", sub-line "Twelve years marketing devices, then Kikaku Office in 2018.", two paragraphs (why fractional: a senior marketer two days a week before you can hire one; why the bench: the sentence comes from the people who built it), square button (a) "More details" → About. Photo half right: **A1** 580 × 430 flush to the spine (x 720–1300); launch card hanging over its right edge (x 1165–1355): screen = emerald header "Hanne's week" + 4 lines "Tue · Nadia's bench", "Wed · Office", "Thu · Working session", "Fri · Notes" (0.8125rem ink / grey). Ring node at the row bottom. | 2 paragraphs, 110 words |
| 3 | `kk-keeps` (T3) | what a founder keeps after ninety days | `#F7F8F9` band, padding 120 / 120. Centred H2 "What a founder keeps" Schibsted Grotesk 800 `clamp(2.5rem, 4.4vw, 3.75rem)` / 1.1; centred sub 1.25rem / 1.6 `#616161` max 720. 3 + 2 columns of 420 (gap 30, row gap 64): frame 180 × 270 visible (10 px ink rim, radius 38 38 0 0, 1 px `#E5E5E5` baseline under the column), screen inner radius 28 28 0 0, 24 px status strip with a 60 × 6 ink notch. Screens (blocks, real text, 0.75rem unless noted): **1 The one sentence** — emerald header 56 px "Sentence", then 1.125rem 800 ink "Lab-grade water readings from any kitchen tap." **2 A launch page** — a 96 px `#E6F9EE` block (image stand-in, no photo), two grey 6 px text bars, an emerald pill "Join the pilot". **3 The launch board** — a 3 × 3 grid of 44 × 36 radius-6 cards, three `#06C755`, six `#E6E6E6`, labels "Who", "Why now", "Proof" on the emerald ones. **4 A pilot list** — 5 rows "Pilot site 01…05" with 12 px check squares, rows 1–2 filled emerald. **5 A hiring brief** — title 0.9375rem 800 "First marketer", 6 grey bars, an outline pill "Two weeks". Under each frame: centred H3 1.625rem 700 + 2 centred lines 1rem / 1.5 `#616161`. `sp-stagger` on each row, each column `sp-reveal sp-reveal--up`. No photos (frames are the visual). | H2 + sub 25 words + 5 × 22 words |
| 4 | `kk-ninety` (T2, 3 rows) | the first ninety days | white, padding 120 / 120, centred H2 "The first ninety days" 2.5rem 800 + sub-line `#04883A` "Two days a week, at your bench and ours." then the spine with 3 rows alternating: row 1 photo right **N1** (launch card "Calls · 12" with 5 lines "Lab manager · Tue", …), row 2 photo **left** **N2** (launch card = mini 3 × 3 board as block 3 screen 3, smaller), row 3 photo right **N3** (launch card "Launch evening" with 3 lines "18:00 Doors", "18:30 Demo", "19:00 Pilot sign-up"). Tiles "1–30", "31–60", "61–90"; H3 = chapter titles §0; sub-line = one sentence; one paragraph each (50 words); pills under the paragraph naming who works on it (e.g. "Amara · research", "Marisol · copy"). Text half `sp-reveal sp-reveal--up`; photo figure `sp-reveal sp-reveal--wipe` (clip on the img child); launch card `sp-reveal sp-reveal--up`. | 3 × 60 words |
| 5 | `kk-day` | one working session day (hours + what you bring) | white → `#F7F8F9` band, padding 120 / 120, two columns 1140: left 6/12 **W1** 3:2 photo, radius 0, with a 6 px emerald bar along its bottom edge; right 5/12: eyebrow "One working session", H2 2.5rem 800 "Six hours, one sentence.", paragraph (40 words), a **definition list** (not a table) of the day (§0: 10:00 … 16:00), rows 1 px `#E5E5E5`, time Schibsted Grotesk 700 1rem ink 72 px column; then "Bring" line with three 60 × 60 square outline icon boxes in a row (prototype, envelope, slides icons) each with a 0.875rem 700 caption below; line "Tuesday or Thursday, 10:00–16:00, at your workshop or Studio 6." | 40 + 7 rows + 3 captions |
| 6 | `kk-fees` | fee line + proof quotes | full-bleed **emerald field `#06C755`**, padding 120 / 120. Left: H2 ink 2.5rem 800 "One day first. Then ninety, if it fits." One-row fee line (3 segments separated by 1 px ink vertical rules 48 px tall, each: label 0.875rem 700 + price Schibsted Grotesk 800 2rem ink nowrap): "Working session · €1,600" / "First ninety days · €21,000" / "After that, optional · €3,900 / month"; ink text link "All fees →". Below: 3 white quote cards (radius 20, padding 32, 3 columns, gap 30): a 64 × 64 photo square (radius 20) crop of **C1 / C2 / C3** (face, `object-position` per §6), quote 1.0625rem / 1.6 ink (≈ 30 words, "in my case" framing), name 0.875rem 700 + product 0.875rem `#616161`. `sp-stagger` + `sp-reveal--up` on the cards; the fee line has **no** reveal. | H2 + 3 × 30 words |
| 7 | `kk-journal` | journal + newsletter | white, padding 120 / 96. Left 7/12: H2 2.5rem 800 "Notes from the bench", Query Loop 3 latest posts as text rows (date 0.875rem `#616161`, category pill (outline), title Schibsted Grotesk 700 1.375rem ink, underline on hover), 1 px `#E5E5E5` rules, no thumbnails. Right 4/12: `#F7F8F9` panel radius 20 padding 40: H3 "Launch Notes", sentence "One letter a month: one launch, taken apart.", **newsletter slot** (§8). No reveal on the panel. | Query Loop + 20 words |
| 8 | `kk-close` | the single way to book | (a) full-bleed photo band `sp-parallax` `--sp-par: 10%` (mobile 7%), height 480 (mobile 280), **R1** direct `img`, no text on it; (b) white, padding 96 / 120: 80 px dashed spine stub + ring node centred, centred H2 Schibsted Grotesk 800 3rem "Start with one working day.", centred paragraph max 720 naming the 4 booking parts (§0) with bold part names, centred square buttons: (b) primary "Book a working session" + (a) "Ask a question" (→ Contact). | 70 words |
| — | footer | access | ink `#1E1E1E`, padding 80 / 32, white text: wordmark, address, office hours, session days, phone, email; nav columns (Adviser · Ninety days · Working session · Cases · Fees · Team · FAQ · Journal · Newsletter · Contact); newsletter slot (dark tokens) right; bottom "© 2027 Kikaku Office", 1 px `#3A3A3A` rule. |  |

Home photo positions: **K1, H1, H2, H3, A1, N1, N2, N3, W1, C1, C2, C3, R1 = 13** (≥ 8), none repeated. English home ≥ 250 words with narrative paragraphs in #2 (2), #4 (3), #5, #8. CJK home ≥ 500 characters.

### Comparison with the most recent themes (block order)
| # | Koeage Academy | Jikai Audio | Sousa Studio | Tsutaeru Bureau | **Kikaku Office** |
|---|---|---|---|---|---|
| 1 | diagonal hero, pale panel left, photo right half | dark hero + panel | hero tile wall | hero | **full-width window, diagonal seam, emerald field with ink title below, card row across the edge** |
| 2 | dark tick rail | ring medallions / format cells | wall | service tile wall | **adviser story on a dashed spine + hanging launch card** |
| 3 | 3 icons + 2 photo cards | show index band | results | floor | **grey band, 3 + 2 cropped device frames** |
| 4 | mint deck window + slides | card panel | process | brief | **ninety days: 3 alternating spine rows** |
| 5 | hours (cut photo + list) | phase circles | studio | proof | **working day: photo + schedule list + bring boxes** |
| 6 | coaches list | journal | journal | ninety (timeline) | **emerald field: fee line + 3 quote cards** |
| 7 | cohort + price card | close | close | fees | **journal rows + newsletter panel** |
| 8 | talks | — | — | log panel | **parallax band + booking close** |
| 9–11 | room, journal, close | — | — | faq | — |
Why not alike: Koeage shares the hero class but its photo is a right-half steep clip with copy on a pale panel to the left and no hero footer; ours is a full-width window with a falling seam, a saturated emerald field carrying the title **below** the photo and a card row across its edge. None of the four has a dashed centre spine, photos flush to a spine, hanging device frames or a 3 + 2 cropped-device band. Tsutaeru's "ninety" is a timeline in position 6; ours is three alternating spine chapters in position 4 with launch cards (no vertical timeline, no step grid). Hibiki Speech / Hibi Wear devices (torn edges, crayon marks, vertical headings) are absent.

---

## 4. Inner pages (10 pages + post templates)

Every inner page: **T1 head** (window `clamp(220px, 24vw, 340px)`, same polygon, emerald field: eyebrow, H1 `clamp(2.5rem, 4.4vw, 3.75rem)` 800 ink, one-line lead; static) → body → **close line** (white, ring node + centred H2 2rem "Start with one working day." + square button (b)). No sidebar. Spine where listed.

| # | Page (slug) | Head photo | Body points | T2 / T3 |
|---|---|---|---|---|
| 1 | Adviser / About (`about`) | A1 | Hanne's story as **3 spine rows**: "Twelve years on the device side" (**J2**, launch card "2006–2018 · devices"), "Why fractional" (**H3**), "How the office works" (**W1**: two advisers, four companies at a time, a day at Studio 6 described as prose — the "daily routine" paragraph); then "Who else is here" text list of the other 6 people (name + role, 2 columns, 12 × 2 px emerald tick) → link Team. | **T2** (3 rows) |
| 2 | First ninety days (`ninety-days`) | N2 | intro paragraph; the 3 chapters as **spine rows** (N1, H2, N3) each with 3–4 bullet lines of what happens and who; then **T3** band with the 5 keeps frames (same as home #3); "After day 90" paragraph (monthly €3,900 optional, or hand over). | **T2 + T3** |
| 3 | Working session (`working-session`; booking page) | W1 | "A day at your bench": the schedule as **4 spine rows** (10:00 tell it badly → **H1**; 11:00 bench walk → **J1**; 13:30 the sentence → no photo, launch card only; 15:30 ninety-day sketch → **R1**); **T3** row of 3 frames "What you bring" (screens: a prototype outline icon / an inbox list of 10 lines / a slide with a red cross drawn in ink, all blocks); price line "€1,600, credited if you start within 30 days"; the 4 booking parts as prose rows (bold part name 240 px left, text right); **form slot kind contact** with mailto fallback "Email Theo to book" (§8). | **T2 + T3** |
| 4 | Cases (`cases`) | J2 | the 4 cases as **spine rows** alternating: Nadia **C1**, Felix and Oona **C2**, Samir **C3**, Grace **C4**; each: tile with initials, H3 name — product, sub-line the one sentence they ended with (fictional), 2 paragraphs "in her case", launch card showing their artefact (sentence / evening programme / call list / hiring brief). | **T2** (4 rows) |
| 5 | Fees (`fees`) | R1 | **T3** row of 3 frames (Working session / First ninety days / After day 90; screens show the price large in ink 1.25rem 800 + 3 lines); **full fee table** (§0, 6 rows) full width; note line; how invoicing works; **H2** 3:2 beside "What is not included" (ads budget, agencies, hardware costs). | **T3** |
| 6 | Team (`team`) | F1 | the 7 people: name, focus, what they do in the ninety days, languages; text list in two columns with 12 × 2 emerald ticks (no portrait grid); **H3** 3:2 (team at the board) between the list and the hiring note "We do not take more than four companies". | — |
| 7 | FAQ (`faq`) | H1 | 10 questions in `<details>` (We have no product yet · Do you run ads · Who owns the work · Can you work remotely · What if we stop at day 45 · Languages · Do you sign NDAs · Can we keep you after day 90 · Do you hire for us · What does the intro call cover); 1 px `#E5E5E5` rules, chevron in a 36 px outline circle. | — |
| 8 | Contact (`contact`) | F1 | address, office hours, session days, phone, email, getting there (tram 3 to Tannery Row, step-free entrance, bike parking); **form slot kind contact** with mailto fallback "Email the office" (§8). | — |
| 9 | Newsletter (`newsletter`) | J1 | standalone "Launch Notes" page: what you get (one letter a month, first Tuesday, one launch taken apart), 3 recent subjects as a list, **form slot kind newsletter** in a `#F7F8F9` panel; privacy line. | — |
| 10 | Journal (posts index `journal`, role `posts`, empty content) + `archive.html`, `category.html`, `tag.html`, `single.html` | N3 | rows as home #7 plus featured image on single (3:2, diagonal 72% seam at the bottom edge). **4 posts** (categories "Launch" / "Positioning"; tags "sentence", "launch-board", "pilots", "hiring"): 1 "Why we start at the bench, not the deck" → **J2**; 2 "The one sentence test" → **H1**; 3 "Recording a two-minute demo in an afternoon" → **J1**; 4 "Writing a brief for your first marketer" → **C4**. | — |
| — | 404 / search | — | emerald field head without photo + H1 + square button home | — |

Per-page image check (head / body; no image twice on one page):
- Home: K1 H1 H2 H3 A1 N1 N2 N3 W1 C1 C2 C3 R1 · About: A1 / J2 H3 W1 · Ninety days: N2 / N1 H2 N3 · Working session: W1 / H1 J1 R1 · Cases: J2 / C1 C2 C3 C4 · Fees: R1 / H2 · Team: F1 / H3 · FAQ: H1 · Contact: F1 · Newsletter: J1 · Journal index: N3 · singles J2 / H1 / J1 / C4.

T1 on all 10 inner heads (≥ 4). T2 on About, Ninety days, Working session, Cases (4). T3 on Ninety days, Working session, Fees (3).
Standard pages map (theme-meta `pages` + demo `screens`): home → front; about → `about`; news → `journal` (posts page); article → post 1; category → "Launch"; tag → "sentence"; newsletter → `newsletter` (standalone page, not the posts page); contact → `contact`.

---

## 5. Colour, type

### Colour (RT(a) codes; ratios for vivid)
| Role | Hex | Source token | Use | Share of the home page |
|---|---|---|---|---|
| White | `#FFFFFF` | RT(a) page white | ground, header, cards, window backdrop | ≈ 45% |
| Band grey | `#F7F8F9` | RT(a) soft band | T3 band, day block, panels | ≈ 20% |
| **Emerald (field)** | `#06C755` | RT(a) brand mark / row hex | hero field, fees field, primary button, 28 × 4 bars, launch-card headers, frame screens | ≈ 20% |
| Emerald deep | `#07B53B` | RT(a) brand emerald | pill borders, hover of primary (`#07B53B` fill), board cards | ≤ 1% |
| Emerald text | `#04883A` | RT `#07B53B` darkened (−12% L) for AA 4.6:1 on white | sub-lines, labels, outline-pill labels | text |
| Ink | `#1E1E1E` | RT(a) ink | headings, nav, H1 on emerald, footer, device rims | ≈ 15% (footer + type) |
| Body grey | `#616161` | RT(a) body | body text on white/grey | text |
| Hairline | `#E5E5E5` / `#CCCCCC` | RT(d) tile border / button border | rules, card borders, buttons | lines |
| Spine | `#B2B2B2` | RT(a)(f) | dashed spine, ring nodes | lines |
| Pale mint | `#E6F9EE` | stage-a accent | screen image stand-ins, focus background, selected row | ≤ 1% |
| Footer rule | `#3A3A3A` | derived | footer rule | — |

- **No swaps** of the reference codes except `#04883A` for small text (accessibility; `#07B53B` on white is 2.6:1). Emerald is pushed from RT 4% to ≈ 20% of the page **because the row is vivid** (row note: "emerald brand colour in large fields").
- **First-screen saturated share** (HSV S > 35%, V > 24%): reference 11.5%; vivid cap **55%** (`check-first-screen.py --max 55`); **target 35–45%** (emerald field from the seam to y 840 minus the cards ≈ 34%, + the K1 prototype screen and emerald labels ≈ 1–3%). If the measured share exceeds 50%, lower the field's bottom to y 820 (never tint it).
- Contrast: ink on `#06C755` 7.5:1 (H1, lead, fee line); ink on white 16.7:1; `#616161` on white 6.2:1, on `#F7F8F9` 5.9:1; white on `#1E1E1E` 16.7:1. Never white text on emerald, never emerald text smaller than 1.5rem on white except `#04883A`.

### Type (font_direction **sans**)
- Latin headings/display: **Schibsted Grotesk** (700, 800). Latin body/UI: **Public Sans** (400, 500, 700). Both sans (reference: LINE Seed heavy geometric sans + SF Pro/Arial body, RT(b)).
- Stacks (theme.json `fontFamilies`):
  - heading: `"Schibsted Grotesk", "Noto Sans TC", "Noto Sans JP", system-ui, sans-serif`
  - body: `"Public Sans", system-ui, -apple-system, "Segoe UI", Arial, sans-serif`
  - `:root:lang(zh-TW)` heading: `"Schibsted Grotesk", "Noto Sans TC", sans-serif`; body: `"Public Sans", "PingFang TC", "Microsoft JhengHei", sans-serif` (repo contract: zh body stack must not contain the bundled zh family or any Japanese font).
  - `:root:lang(ja)` heading: `"Schibsted Grotesk", "Noto Sans JP", sans-serif`; body: `"Public Sans", "Hiragino Sans", "Yu Gothic", "Noto Sans JP", sans-serif`.
  - style.css has `:lang(` rules → copy `shared/inc/editor-lang.php` to `inc/editor-lang.php`, `require_once` it.
- CJK: **Noto Sans TC / Noto Sans JP** (gothic, 700) only; no Ming/serif CJK anywhere. zh-TW / ja subsets with the Hokuto/Hada workaround.
- All faces loaded through **theme.json `fontFace`** (woff2 in `assets/fonts/`, listed in theme-meta `fonts[].files` with OFL licence, family names in readme.txt), identical in the editor iframe and the front end (`check-editor-fonts.mjs` en + zh-TW).
- Sizes (theme.json presets):
  | Preset | Value | Use | Source |
  |---|---|---|---|
  | x-small | 0.8125rem / 1.4, 700 | labels, pills | RT(b) buttons/labels 13–14 700 |
  | small | 0.9375rem / 1.5 | captions, card text, dates | RT(b) device-row text 15/22 |
  | base | 1.125rem / 1.75 (CJK 1rem / 1.85, ls 0.04em) | body | RT(b) body 20/32 (scaled to 18/31.5 for long pages) |
  | medium | 1.25rem / 1.6 | leads, emerald sub-lines | RT(b) sub-line 20 px |
  | large | 1.625rem / 1.25, 700 | H3 in T3 band, card titles | RT device-row titles ≈ 26 px |
  | x-large | 2.5rem / 1.2, 800 | H2 / spine H3 | RT(b) h3 40/48 |
  | xx-large | clamp(2.5rem, 4.4vw, 3.75rem) / 1.1, 800 | T3 centred H2, inner H1 | RT(b) h2 70 px (reduced so centred heads never read as giant centred text) |
  | huge | clamp(3rem, 5.6vw, **4.75rem**) / 1.0, 800, ls −0.02em | home H1 | RT(b) hero 150 px → scaled for the below-photo composition |
  Max preset 4.75rem (≥ 4.25rem). Nav 1.0625rem 700 (RT(b) 17 px). zh-TW / ja headings ≈ 0.75× Latin (hero H1 `clamp(2.25rem, 4.2vw, 3.5rem)`), body line-height 1.85; fr/de `hyphens: auto`; de H1 may wrap to 3 lines (field grows; cards move down, never shrink H1 below 2.75rem).

---

## 6. Photos (17, Grok, one at a time, read every one)

**Imagery: photo.** STYLE (exact string on every prompt):
`high-key documentary photograph, bright natural daylight from large windows, white walls and pale grey concrete floor, light birch workbenches, small hardware startup workshop office, 35mm lens at eye level, candid working moment, gentle soft shadows, slightly warm low-saturation palette of white, grey, birch and ink black, diverse founders and advisers aged late 20s to 50s in casual workwear, natural hands, nobody looking at the camera, modern international setting, devices plain and unbranded with blank screens, paper cards and boards blank or showing simple shapes only, no text, no letters, no numbers, no logos, no brand marks, no signage, no Japanese elements`
Emerald appears **only** where the subject line says so (a glowing flat emerald device screen or a few emerald tape strips). No cutouts (0 transparent images). Each ≤ 300 KB, ≤ 2000 px, webp; one `readme.txt` line per image (AI-generated, CC0). Regenerate any frame with text, logos, broken faces or strange hands. Head-capable photos are generated wide (2000 × 1125 or 2000 × 1333) so the 340 px inner head window can crop them.

| ID | Subject / composition | Ratio (px) | Used on (page → block) | Home |
|---|---|---|---|---|
| K1 | founder (woman, 30s, South Asian, grey overshirt) and adviser Hanne (woman, 50s, Scandinavian, short silver hair, ink sweater) standing at a tall wall-mounted launch board covered with blank white cards in columns; the founder holds a small palm-sized prototype whose screen glows flat emerald; Hanne points at a card mid-sentence; subjects right of centre, left third quiet board and floor | 2000 × 1000 | Home hero window | **home** |
| H1 | close-up: a hand writing on a blank white index card with a black marker on birch, two more blank cards, one small emerald dot sticker | 3:4 (900 × 1200) | Home hero card 1; FAQ head; Working session row 1; post 2 | **home** |
| H2 | close-up: part of a launch board, blank cards in neat columns joined by thin emerald tape lines, a hand placing one card | 3:4 (900 × 1200) | Home hero card 2; Ninety days row 2; Fees body | **home** |
| H3 | a young team member (man, 20s, East Asian) presenting at a whiteboard of blank shapes to three colleagues; the founder listening at the back | 3:4 → generate 2000 × 1333, crop | Home hero card 3; About row 2; Team body | **home** |
| A1 | Hanne at a workbench listening to a hardware engineer (man, 40s, Black) explaining an open circuit board, coffee cups, soldering mat | 4:3 (2000 × 1500) | Home story row; About head | **home** |
| N1 | Days 1–30: Hanne sitting beside a lab manager (woman, 40s, Latina) at a lab bench with a prototype, notebook open, listening | 4:3 | Home ninety row 1; Ninety days row 1 | **home** |
| N2 | Days 31–60: two people (Lucía, woman 30s, and the founder) arranging cards on the launch board wall, one pointing, morning light | 4:3 | Home ninety row 2; Ninety days head | **home** |
| N3 | Days 61–90: a founder demoing a small device to five guests at a long table in a bright workshop at early evening, people leaning in | 4:3 | Home ninety row 3; Ninety days row 3; Journal index head | **home** |
| W1 | working session: four people around a big birch table with a prototype, closed laptops, index cards, coffee, morning light | 3:2 (2000 × 1333) | Home day block; Working session head; About row 3 | **home** |
| C1 | Nadia (woman, 30s, North African) holding a small water sensor under a kitchen tap in a test kitchen, face in the upper third (portrait crop at 50% 28%) | 4:3 | Home quote card 1 (64 px crop); Cases row 1 | **home** |
| C2 | Felix (man, 40s) and Oona (woman, 30s) fitting a conversion kit to a bicycle on a stand in a bike workshop, faces upper third (crop 45% 30%) | 4:3 | Home quote card 2; Cases row 2 | **home** |
| C3 | Samir (man, 30s, Middle Eastern) beside a small benchtop pipetting robot in a lab, face upper third (crop 40% 28%) | 4:3 | Home quote card 3; Cases row 3 | **home** |
| R1 | the office at late morning, no people: the launch board wall with blank cards, a shelf of plain prototypes, long window light across the concrete floor | 21:9 (2000 × 860) | Home close parallax band; Fees head; Working session row 4 | **home** |
| C4 | Grace (woman, 50s, East African, veil pushed back) placing a flat scale under a beehive in a garden, bright day | 4:3 | Cases row 4; post 4 | — |
| F1 | Studio 6 entrance: Theo (man, 30s, Nordic) greeting a founder carrying a prototype case at a birch counter with plants, step-free door | 4:3 | Team head; Contact head | — |
| J1 | Ilya (man, 30s) recording a founder demoing a device on a table, a phone on a small tripod (blank screen), soft box light | 3:2 | Newsletter head; Working session row 2; post 3 | — |
| J2 | close-up: four plain prototype devices in a row on a birch bench, one with a flat emerald screen, tools beside | 3:2 | About row 1; Cases head; post 1 | — |

Total 17 (12–18). Home 13.

---

## 7. Motion and scroll effects

line.me uses CSS keyframes on load (no scroll library), lazy image fades and a header scroll listener (not copied). We use the load intro in the hero (CSS only) plus three sp-scroll effects (≤ 3 per page). Copy `pipeline/assets/sp-scroll/` unchanged to `assets/`; JS in head, not deferred; `add_editor_style('assets/sp-scroll.css')`. Theme CSS on `.kk-*` sections: `--sp-dur: .6s; --sp-dist: 24px; --sp-ease: cubic-bezier(.2,.7,.2,1)`.

### Hero intro (not sp-reveal; motion only; never hides content in static modes)
All rules are inside `@media (prefers-reduced-motion: no-preference)` **and** prefixed `html.sp-js:not(.sp-no-motion)`, so `?sp-static`, reduced motion, no-JS and the editor render the final state immediately. Total 2.1 s (RT(g) `startMv` 2.1 s).
| Element | Keyframes | Time | Easing | Source |
|---|---|---|---|---|
| `.kk-wipe` (aria-hidden div, `#06C755`, 50% × 38% of the window, centred) | `transform: scaleX(0)` (origin left) → `scaleX(1)` 0–0.35 s; hold; origin right → `scaleX(0)` 0.6–0.9 s | 0.9 s | ease | `startBox` 0–8% in, 35–40% out (compressed) |
| `figure.kk-open` | `clip-path: inset(31% 25% 31% 25%)` from 0.55 s → hold → `inset(0 0 0 0)` 1.45–2.1 s | 2.1 s | ease | `startMv` slit 720 × 160 → window, expands in the last 28% |
| `.kk-header` | `translateY(-105%)` → `0` 1.7–2.1 s | 2.1 s | ease | `startHeader` at 82% |
Text, buttons and cards are visible from the first paint (no delay, no fade). The window's backdrop is white during the intro, so the slit and bar read against white above the emerald field.

### sp-scroll effects
| Effect | Where | Source and timing | Class / implementation |
|---|---|---|---|
| **1. Parallax (required)** | **home hero K1**; home close band R1; inner head windows (6%) | stage-a "hero photo parallax"; stands in for line.me's photo slide-down (`startMvImg`) as a scroll-linked drift; CSS scroll-driven + IO fallback, linear | Hero: `div.kk-hero__window` (polygon clip) > `figure.kk-open` (intro inset clip) > `div.sp-parallax` (observed element, **no clip-path**, `overflow: clip`, 100% × 100%) > direct `img` K1. `--sp-par: 8%` desktop, `6%` ≤ 781 px (kept on mobile). Foreground text/cards are siblings below, never in the moving layer. Close band: Group `sp-parallax` with direct `img` R1, `--sp-par: 10%` / `7%`. Inner heads `--sp-par: 6%` / `5%`. `check-parallax.mjs` ≥ 6 px, reduced motion 0. |
| **2. Reveal (wipe + up)** | spine rows (home #2, #4; About, Ninety days, Working session, Cases): photo figure **`sp-reveal sp-reveal--wipe`** (clip on the img child, 1.1 s `cubic-bezier(.77,0,.175,1)`), text half and launch card **`sp-reveal sp-reveal--up`** (0.6 s, 24 px) | line.me lazy image fade 0.5 s (RT(g)) + stage-a "sp-reveal--wipe on the T2 photo, --up on text" | classes on the blocks as stated; the wipe is a stronger, top-down version of LINE's fade on the same element |
| **3. Stagger** | home T3 frames (each row of 3 and 2), home quote cards (3), Ninety days T3, Working session "bring" frames, Fees frames | stage-a "device cards rise one after another": IO, 0.6 s, 0.12 s step, 24 px, `cubic-bezier(.2,.7,.2,1)` | parent `sp-stagger`, children `sp-reveal sp-reveal--up` |
| Hover | buttons, nav, journal titles | RT(g) hover only, 0.2 s ease | primary fill `#06C755`→`#07B53B`; outline buttons border → ink; nav current bar grows from 0 to 100% width on hover |
Not on: hero (no reveal anywhere in `kk-hero`), fee line, fee table, forms, FAQ, legal text, footer. `sp-count` and `sp-marquee` are not used.

---

## 8. Forms (form contract v1 — `steps/form-contract-v1` exists)

Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/shippress-forms.php`, its CSS and editor JS unchanged to `assets/`; `require_once` from functions.php. No fake forms, no mail/subscribe backend, no plugin dependency, no import-time plugin detection. Forms are **never** in the home first screen and **never** carry `sp-reveal` / `sp-stagger`. Patterns stay literal block markup with a small PHP island for the slot (`pattern_source.py` must pass).

### Slots
| Page / place | Kind | Position | Fallback (no plugin) |
|---|---|---|---|
| Contact (`contact`) | `contact` | body right 7/12 beside the address/hours column (5/12), `#F7F8F9` panel radius 20, padding 40 | buffered literal mailto **square button (a)** label key `contact_email` "Email the office", `href="mailto:hello@kikaku-office.example?subject=…"` (subject key `contact_subject` "Question for Kikaku Office") + line "We answer within two working days." |
| Working session (`working-session`, booking page) | `contact` | after the 4 booking prose rows, 8/12 column, same panel | buffered literal mailto **square button (b) primary** label `booking_email` "Email Theo to book", subject `booking_subject` "Working session request" + line "Theo replies with two Tuesdays and two Thursdays." Never links to the site's own /contact/. |
| Newsletter page (`newsletter`) | `newsletter` | centred panel 640 px under the intro | native email (required) + submit + notice |
| Home `kk-journal` | `newsletter` | right 4/12 panel (block 7) | native |
| Footer (ink `#1E1E1E`) | `newsletter` | right column under H3 "Launch Notes" | native, dark tokens |

Newsletter call (all three places): `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@kikaku-office.example', 'label' => <t>('forms_email'), 'submit' => <t>('forms_subscribe'), 'notice' => <t>('forms_mail_notice'), 'subject' => <t>('forms_mail_subject') ) )` with the theme's real translation helper. Plugin order: MailPoet (explicit ID via `shippress_form_id`), then the first MC4WP form; CF7 / WPForms only with an explicit dedicated newsletter form ID (never auto-reuse the contact form). Contact / booking: first CF7 form, then WPForms; otherwise the mailto fallback.

### Fields (recommended CF7 / WPForms setup, documented in readme.txt; the theme styles them, it does not create them)
- Contact / Working session: Name (text, required) · Email (email, required) · Company (text, required) · What the product does, in one line (text, optional) · Stage (select: Prototype / Pilot units / Shipping / Not sure) · Preferred session day (radio: Tuesday / Thursday / Either) · Message (textarea, 5 rows) · Consent checkbox "I agree to be contacted about this request" · Submit "Send".
- Newsletter: Email (required) · Submit "Subscribe" · consent checkbox if the plugin form has one.

### States and tokens (style.css, scoped to plugin classes and `.sp-newsletter-fallback` only; no global input/form selectors)
| Token / state | Light ground (white, `#F7F8F9`) | Dark ground (footer `#1E1E1E`) |
|---|---|---|
| `--sp-form-accent` | `var(--wp--preset--color--emerald)` `#06C755` | `#06C755` |
| `--sp-form-on-accent` | `var(--wp--preset--color--ink)` `#1E1E1E` | `#1E1E1E` |
| `--sp-form-radius` | `2px` (square-button token) | `2px` |
| `--sp-form-focus` | `#04883A`, 2 px outline, 2 px offset | `#06C755` |
| `--sp-form-surface` | `#FFFFFF` | `#2A2A2A` |
| `--sp-form-text` | `#1E1E1E` | `#FFFFFF` |
| `--sp-form-border` | `#CCCCCC` 1 px (RT(d) button border) | `rgba(255,255,255,.35)` |
| Labels | Public Sans 700 0.875rem above the field, section colour | same |
| Inputs | height 60 px (RT(d) square buttons), padding 0 16 px, 1rem; textarea min 160 px; checkbox/radio 20 px, `accent-color` emerald | same |
| Submit | square button (b): `#06C755` fill, ink 700 label, 60 px high, radius 2; hover `#07B53B` | same |
| Error (`.wpcf7-not-valid-tip`, `.wpforms-error`, MailPoet / MC4WP errors) | `#B3261E` 0.875rem + 1 px `#B3261E` field border | `#F2B8B5` |
| Success (`.wpcf7-mail-sent-ok`, `.wpforms-confirmation-container-full`, plugin success) | `#04883A` text, 3 px `#06C755` left border, `#E6F9EE` background | `#7EE2A8` text, transparent |
| Native newsletter notice | 0.875rem `#616161` under the button | `#BDBDBD` |
Test input, textarea, select, checkbox/radio, submit, focus, error and success on light and dark, at 390 px and desktop (real CF7, no submission).

### Copy keys (five languages; add to `inc/i18n/en.php` first; `L10N_SEMANTIC=1` on extract)
`forms_email` "Email address" · `forms_subscribe` "Subscribe" · `forms_mail_notice` "This opens your email app with a subscription request. Send it to join; you are not subscribed yet." · `forms_mail_subject` "Subscribe me to Launch Notes" · `contact_email` "Email the office" · `contact_subject` "Question for Kikaku Office" · `booking_email` "Email Theo to book" · `booking_subject` "Working session request" · `newsletter_title` "Launch Notes" · `newsletter_lead` "One letter a month: one launch, taken apart." Rewritten locally (not literal) in zh-TW, ja, fr, de, including the dynamic block attributes. Gates: `form-check.py`, `form-runtime-check.php` (five locales), `repo-gates.sh forms`.

---

## 9. Responsive rules (hard)

- **390 px first screen:** window (in flow, diagonal seam at the bottom), emerald field (eyebrow, H1, lead, button, link), stacked cards. No vertical text, no absolutely positioned label over text, no text over the photo; `auto-gates` text-overlap must pass.
- Hero ≥ 1024: right lead column never starts above the seam (top ≥ seam + 40 px at its left x); H1 `max-width: 820px`; cards keep 3 columns ≥ 782.
- T2 spine < 1024: the spine moves to `left: 20px` (still dashed), rows stack: tile/H3/text, then photo full width (4:3, radius 0), then the launch card **in flow** centred below the photo (160 × 336), ring node on the left spine; no overlap with text.
- T3 band: 3 + 2 at ≥ 1024; 2 + 2 + 1 at 782–1023; 1 column at < 782 (frames 160 × 240), titles centred.
- Fee line on emerald: one row ≥ 1024; stacked with 1 px ink horizontal rules < 1024; prices `white-space: nowrap`.
- **Fee table** `table.kk-fees` (Fees page): ≥ 782 px `width: 100%` of the 1140 container (alignwide), columns item (auto) / scope (22ch) / price (`white-space: nowrap; text-align: right; width: 1%; padding-left: 2rem`), price Schibsted Grotesk 700 1.125rem; never clipped at 800 and 1280. ≤ 781 px: each row `display: grid` stacked (item bold on line 1; scope left and price right on line 2), `thead` visually hidden. Any other table stacks the same way.
- Day block: photo above the list < 1024; bring boxes stay in one row (3 × 60).
- No horizontal overflow at 390 / 1280 (`html, body { overflow-x: clip }`; the hanging launch cards are clipped by their section with `overflow-x: clip`).

---

## 10. Similarity to the reference (target 80%)

| Dimension | Reference (token) | Kikaku Office |
|---|---|---|
| Colour relation | white ~55% + grey band ~35% + emerald accents ~4% + ink type (RT(a)) | white 45% + grey 20% + emerald fields 20% + ink 15% (vivid row; same codes) |
| Emerald | `#06C755` mark, `#07B53B` text/fills (RT(a)) | `#06C755` fields, `#07B53B` fills/hover, `#04883A` small text (AA) |
| Ink / body / band | `#1E1E1E` / `#616161` / `#F7F8F9` (RT(a)) | identical |
| Hairlines | `#B2B2B2` spine, `#CCC` buttons, `#E5E5E5` tiles (RT(a)(d)) | identical |
| First-screen saturated share | 11.5% (RT(a)) | 35–45% (vivid cap 55%) |
| Display type | LINE Seed heavy geometric, hero 150 / 700, ls −0.02em (RT(b)) | Schibsted Grotesk 800, hero 4.75rem / 1.0, ls −0.02em |
| H2 / H3 | 70 / 700 centred; 40 / 48 700 (RT(b)) | 3.75rem / 1.1 800 centred (T3); 2.5rem / 1.2 800 |
| Sub-line | 20 px 400 `#07B53B` (RT(b)) | 1.25rem 400 `#04883A` |
| Body | 20 / 32 `#616161` (RT(b)) | 1.125rem / 1.75 `#616161` |
| Nav | 17 px 700, 3 px current bar (RT(b)) | 1.0625rem 700, 3 px ink current bar |
| Header | white 75 px, hairline, logo x 30, nav centred (RT(c)) | identical size and placement, split nav + square button right |
| Hero | full window 1440 × 825, slit 720 × 160 → window 2.1 s (RT(e)(g)) | window 1440 × 420 with 118 px diagonal seam, same slit and timing, emerald field below |
| Hero title | 150 px white bottom-left x 150 (RT(b)(c)) | 4.75rem ink at x 150, below the photo |
| Square buttons | 60 × 60 icon box + 150 × 60 text, 1 px `#CCC`, r 0–2 (RT(d)) | identical sizes, r 2 |
| Pills | 36 px, r 50, `#07B53B` (RT(d)) | 36 px, r 50, `#07B53B` border / `#06C755` selected |
| App tile | 80 × 80, r 20, 1 px `#E5E5E5`, 28 × 4 green bar (RT(d)(f)) | identical (tile labels HV / 1–30 …) |
| Spine | 1 px dashed `#B2B2B2` at x 720, 20 px ring node (RT(f)) | identical |
| Feature photo | 580 × 430, r 0, flush to spine (RT(e)) | identical |
| Phone mock | 190 × 400, 10 px rim, r 38, `0 10px 30px rgba(0,0,0,.18)`, overlap ≈ 135 px, drops 35 px (RT(d)(e)) | launch card identical geometry, block-built screen |
| Device row | 3 × 420 on 1,320 + 2 centred, frames ≈ 160 × 245 cropped (RT(c)(e)) | identical layout, frames 180 × 270 cropped |
| Section rhythm | white band then `#F7F8F9` band, heads 120 px under band start, columns 130 px below (RT(c)) | padding 120, heads then content 64–96 px below |
| Imagery | bright documentary, people with devices, slightly warm, green screen the only strong colour (RT(e)) | same type and rule (emerald prototype screen), our own photos |
| Motion | `startBox` wipe, `startMv` slit 2.1 s, `startHeader` 82%, lazy fade 0.5 s (RT(g)) | same intro keyframes; parallax 8% / 10%; wipe 1.1 s + up 0.6 s / 24 px; stagger 0.12 s |
| Shadows | phone mock only (RT(d)) | launch cards + hero cards (lighter .08) only |
Photos, copy and screens are our own; no reference asset, text, sticker, logo or UI screenshot.

---

## 11. Home acceptance checklist

1. First screen at 1440 × 900: white 75 px header (wordmark x 30, 4 centred items with 3 px current bar, square "Book a session"); the K1 window full width with a single straight diagonal seam (left 495, right 377, ≥ 100 px rake), emerald prototype screen visible; flat `#06C755` field under the seam; ink 800 H1 "Built it. / Now tell it." at x 150 below the photo; lead + square button on the right column below the seam; three white cards (H1/H2/H3 thumbs) straddling the field's bottom edge. All 6 KV items visible. Nothing written on the photo.
2. With `?sp-motion` and motion allowed: bar wipe → slit → diagonal window → header drop within 2.1 s; with `?sp-static` / reduced motion: final state at first paint.
3. 390: window (seam kept) → field (H1, lead, button) → stacked cards; no vertical text, no overlap; auto-gates pass.
4. `check-first-screen.py --max 55` passes (target 35–45%); no table/form/search in the first screen.
5. T2: dashed spine at 50%, photos flush to it with radius 0, launch cards hanging 100–135 px over the outer edge and ≥ 35 px below, ring nodes; rows alternate in block 4. T3: flat `#F7F8F9` band, 3 + 2 centred frames visibly cropped at the foot with centred titles.
6. Block order exactly §3 (hero, story, keeps, ninety, day, fees+quotes, journal, close); differs from the four recent themes per the table.
7. 13 home photo positions from §6, none repeated; no text/letters/logos in photos; one STYLE string.
8. Fee line €1,600 / €21,000 / €3,900 identical to the Fees table and FAQ; all §0 facts (founded 2018, four companies, Tue/Thu 10:00–16:00, office hours, 7 people, 4 cases) identical on every page and in all five languages. Fee table full width ≥ 782 with price nowrap right, not cut at 800 / 1280; stacked on mobile.
9. `sp-parallax` on the hero photo layer (8% / 6%) and the close band (10% / 7%); `check-parallax.mjs` passes desktop + mobile; reveal / stagger only where §7 says; no reveal in the hero, fee line, forms or tables.
10. Newsletter slot in the journal panel and the dark footer shows an email field + submit without plugins with the mailto notice; not in the first screen; no reveal.
11. Fonts: Schibsted Grotesk / Public Sans / Noto Sans TC / Noto Sans JP via theme.json fontFace, identical in editor and front end; max preset 4.75rem.
12. English home ≥ 250 words, ≥ 3 narrative paragraphs ≥ 20 words; no guaranteed outcomes, metrics claims, awards, real companies, events or media.
