# Hamon Studio: design spec (stage 1 spec, binding for implementation)

Row b47-2 · type **business** (WooCommerce-compatible, not needed; sittings are requested by email or form) · archetype **editorial-magazine** · nav **centered** · hero **split-photo-left / beside-photo / booking-bar** · page_structure **people-story** · palette **ink (sumi) #1C1917**, palette_energy **quiet** · font_direction **serif** (Fraunces / Nunito Sans + Noto Serif TC / JP Ming) · **Imagery: photo** (stage-a `IMAGERY: photo`; film-grain, soft haze, low-contrast pale grade; one STYLE string in §6).
Main reference: **Shun Natsui** (https://shun-natsui.com/). Secondary: **Iida Photo Studio** (https://iidaphoto.com/). Tokens: `brand/reference-tokens.md`, cited below as **RT1(a)…RT1(g)** (primary) and **RT2(a)…RT2(g)** (secondary). Screens: `brand/ref/natsui-first.png`, `brand/ref/scroll-natsui-1500.png`, `brand/ref/iida-first.png`, `brand/ref/scroll-iida-900/1800/2700/3600.png`.

How the implementer should picture it: **Shun Natsui's still, hazy 60 / 40 split, a grainy photograph flush to the left edge and a flat olive-grey panel holding almost nothing, turned into a portrait studio's front door; then Iida's calm centred serif plan blocks, quiet and roomy, below it.** Keep these reference features, plainly visible:
- the **60 % film-grain photograph flush to the left edge** of the viewport (no margin, no radius, no mask), a **tiny rotated, wide-tracked caps label on the photo's left edge**, and a **flat olive-grey `#565C54` panel on the right** with sparse text and a **small coloured caption pair at its foot** (T1);
- a **booking bar** under the split: three hairline cells and **one lamp-amber "Request a date" cell** (T2);
- a **contact-sheet strip**: six 4:5 frames on an ink rebate with **frame numbers 01–06**, grain, centred serif captions (T3);
- Iida's **centred serif plan titles with a small sub-label and a 2.0 line-height paragraph**, 500 px plan columns, 3:2 photos, radius 0 everywhere, no shadows.

All photographs, copy, names and the wordmark are our own. Nothing is taken from either reference: no images, text, logos, handwriting or illustrations (Iida's handwritten logo and camera "page top" button are **not** used).

---

## 0. Fixed brand facts (identical on every page and in every locale; brand.md is written from this list)

- **Name**: Hamon Studio. "Hamon" is the ring a single drop makes on still water; About explains it once, in English. Wordmark: plain text "Hamon Studio" in Fraunces 400, 1.25rem, ls .01em, ink; stays Latin in every locale.
- **Founded 2019** by **Ilse Varga**, who spent twelve years as a newspaper staff photographer before opening a one-room studio for founders.
- **Place**: Hamon Studio, 3rd floor, **22 Linden Row, Wenmouth** (fictional, internationally neutral town). 8 minutes on foot from Wenmouth Central station. Lift and step-free access. One north-facing window, 2.4 m high.
- **Contact**: hello@hamon-studio.example · +353 1 000 0419 (fictional).
- **Hours** (same on Home footer, About, Before your sitting, Request a date, Contact):
  | When | What |
  |---|---|
  | **Tue–Sat, from 09:30** | Sittings in the studio (half-day 09:30–13:30; short sittings start 14:30 or 16:00; team days 09:30–16:30) |
  | **Mon–Fri 10:00–17:00** | Studio office: email and phone |
  | Sundays and Mondays | No sittings |
  | **1–14 August**, **24 Dec – 2 Jan** | Studio closed |
  - Replies **within 2 working days**.
- **Sittings and fees (EUR, incl. VAT; 7 items, the same list everywhere)**:
  | # | Item | Length | Includes | Price |
  |---|---|---|---|---|
  | 1 | **Short sitting** | 90 minutes | one set-up (window), 6 retouched frames | **€650** |
  | 2 | **Half-day sitting** | 4 hours, 09:30–13:30 | window + lamp set-ups, a walk, contact-sheet review, 12 retouched frames | **€1,400** |
  | 3 | **Team day** | 7 hours, 09:30–16:30 | founder + up to 6 team members, 30 retouched frames | **€2,900** |
  | 4 | **Workshop sitting** | 4 hours at your workplace (within 40 km) | half-day sitting on location, 12 retouched frames | **€1,750** |
  | 5 | Extra retouched frame | — | from the same contact sheet | **€60** |
  | 6 | Fibre print, 30 × 40 cm | — | hand-printed, signed on the back | **€120** |
  | 7 | Rush delivery | — | retouched files in 5 working days | **€250** |
  - Booking bar (home + inner) shows items 1–3. Home §4 plan blocks show items 1–4. Sittings page shows all 7.
  - **30 %** deposit holds the date; the rest on delivery. Free rescheduling up to **7 days** before.
- **Delivery**: digital contact sheet in **3 working days** → you choose frames → retouched files in **15 working days** → prints **10 working days** after the files.
- **A half-day sitting (5 rows, the same on Home §6 and Process; the "day" / routine described in brand.md)**:
  | Time | What | Notes |
  |---|---|---|
  | **09:30** | Coffee and a conversation | 45 minutes, no camera; what you built and why |
  | **10:15** | The window set-up | north light, chair and wall; film and digital |
  | **11:15** | The lamp set-up | one tungsten lamp, darker ground, closer frames |
  | **12:15** | A walk on Linden Row | ten minutes outside, working portraits |
  | **13:00** | Contact-sheet review | we look at the first proofs together; ends 13:30 |
- **People (7, fictional)**:
  - **Ilse Varga**: founder and photographer (since 2019).
  - **Tomás Reyes**: second photographer, lighting.
  - **Noor Rahimi**: studio manager, bookings and dates.
  - **Lena Brandt**: retoucher.
  - **Samuel Achebe**: film scanning and fibre prints.
  - **Clara Moreau**: wardrobe and grooming on sitting days.
  - **Owen Pryce**: studio assistant, sets and the lamp.
- **Selected portraits (contact sheet, frames 01–06; fictional founders and businesses)**:
  | Frame | Founder | Business | Sitting | Photo |
  |---|---|---|---|---|
  | 01 | Ruth Calloway | Calloway Ropeworks | Half-day | P02 |
  | 02 | Daniel Osei | Orchard Lane Bakery | Team day | P03 |
  | 03 | Henrik Lund | Lund Ceramics | Short | P04 |
  | 04 | Priya Natarajan | Natarajan Letterpress | Half-day | P05 |
  | 05 | Oskar Lindqvist | Northfield Joinery | Workshop | P06 |
  | 06 | Leila Haddad | Haddad Spice Merchants | Half-day | P07 |
- **Stories (4; the same names, sittings and order everywhere)**:
  1. **Marisol Vega, Vega Cycle Repair**: a workshop sitting among wheels and stands; "I wanted a photograph that looked like a Tuesday." Photo P14 (home feature).
  2. **Ruth Calloway, Calloway Ropeworks**: a half-day sitting, window then lamp; photo P02.
  3. **Daniel Osei, Orchard Lane Bakery**: a team day with five bakers; photo P17.
  4. **Henrik Lund, Lund Ceramics**: a short sitting before a kiln opening; photo P04.
- **Founders' notes (3 posts)**: "What to wear to a sitting (and what to leave at home)" (category Preparation, tags wardrobe, half-day) · "Why we still shoot one roll of film" (category Studio, tags film, prints) · "A team day at Orchard Lane Bakery" (category Stories, tags team-day, location).
- **Newsletter**: "Letters from the studio", about one letter a season (four a year).
- **Voice**: calm, plain, first-person plural; short sentences; no superlatives, no "best", no guarantees, no awards, no real media or brands.

---

## 1. Signature techniques (three, obvious at a glance; do not soften)

### T1: Grain split, photo flush left with an edge label, olive panel right (Shun Natsui first screen, https://shun-natsui.com/; RT1(a), RT1(b), RT1(c), RT1(e), RT1(f); `ref/natsui-first.png`)
- **Reference**: photo x 0–864 (**60 %**) full height, flush to the left, top and bottom viewport edges, no mask, radius 0; olive-grey `#565C54` panel x 864–1440 (**40 %**) with only a menu glyph top-right and a tiny caption pair at the foot (index glyph left, name right, magenta); a rotated, wide-tracked ~11 px caps label running up the photo's left edge.
- **Ours (home hero)**: photo **P01** in x 0–864 (60 %), flush left, flush to the header foot and to the booking bar (no gap, no radius, no frame, no veil). Panel `#565C54` x 864–1440, holding eyebrow, h1, lead, and a **foot caption pair** (left "Frame 01", right *"Ilse Varga, photographer"*) in lamp-pale `#EBD5AA` (the reference's coloured micro text, our lamp colour). **Edge label** on the photo: "FOUNDER PORTRAITS · WENMOUTH · SINCE 2019", Nunito Sans 600 **.6875rem (11 px)**, ls **.5em**, uppercase, ink `#1C1917` at 80 %, `writing-mode: vertical-rl; transform: rotate(180deg)` (reads bottom-up like the reference), x 32, from y 120 down to ≈ 520 (inside the photo's pale plaster-wall strip; P01 is composed with a pale left 10 %).
- **Must not soften**: the 60 / 40 ratio; the flush-left edge (no 24 px inset "for balance"); the flat, unpatterned olive panel (no gradient, no texture, no photo behind it); the panel stays mostly empty: h1 + 2–3 line lead only, no buttons in the panel; the edge label visible at ≥ 782 px.
- **Inner pages (7)**: About, Sittings, Portraits, Process, Stories, Request a date, Contact open with a **mini split head** `hm-split hm-split--head`: photo 60 % flush left, **420 px** high (desktop), olive panel 40 % with eyebrow + page title (Fraunces 300 3.5rem) + one-line lead, the same rotated edge label (page-specific words, e.g. "SITTINGS · FEES · 2026"), foot caption pair. Different photo per page (§6).

### T2: Booking bar of three hairline cells + one lamp-amber cell (plan `booking-bar`, built from Iida's plan logic: name, sub-label, short line; RT2(b), RT2(c); `ref/scroll-iida-1800.png`; and Natsui's panel-foot caption row, RT1(c), RT1(f))
- **Reference**: Iida lists plans as a centred serif name (33.6 px / 400), a small sub-label and a one-line description; Natsui closes the first screen with one quiet caption row at the panel foot.
- **Ours (home hero foot, full width, y 788–900)**: ink `#1C1917` bar, 4 cells in grid `1fr 1fr 1fr 1.15fr`, 1440 wide, height **112**; cells 1–3 separated by 1 px `rgba(244,245,243,.18)` vertical hairlines, padding 22px 40px; each cell: label Nunito Sans 600 .6875rem ls .18em uppercase `#A9ADA5` ("Short sitting") → value Fraunces 400 **1.5rem**/1.2 `#F4F5F3` ("90 min · €650", `white-space: nowrap`) → line Nunito Sans 400 .8125rem `#A9ADA5` ("6 retouched frames"). Cell 4 = **amber `#B8893F` block**, ink text: Fraunces 400 1.5rem "Request a date →" + Nunito .8125rem "Replies within 2 working days"; the whole cell is one link to `/request-a-date/`; hover background `#C49A55`, 0.2s ease-out (RT2(d)).
- **Must not soften**: the amber cell stays a solid block (not an outline button, not a pill); the three prices are visible in the first screen at 1440×900; the bar spans the full viewport width under both halves.
- **Inner pages (5)**: the same bar (component pattern `hamon-studio/booking-bar`) sits directly under the mini split head on **Sittings**, **Process**, **Stories**, **Before your sitting**, and above the footer on **About**. Prices identical to §0.

### T3: Contact-sheet strip with frame numbers (Natsui grain + Iida centred serif captions; RT1(e), RT2(b), RT2(e))
- **Reference**: Natsui's photography is film-grained and pale; Iida captions each plan with a centred serif title over a smaller sub-label.
- **Ours (home §3)**: ink `#1C1917` band, inside the 1200 container a **row of six 4:5 frames** (each 188 × 235 at 1440, gap 14) sitting in a film "rebate": each frame wrapped in `hm-frame` with 10 px ink padding on all sides and **12 px extra on top for the rebate line**. On the rebate line above each frame: left **frame number** Nunito Sans 700 .625rem ls .12em `#EBD5AA` ("01", "02"…), right a tiny arrow + sub-number "▸ 01A" in `#A9ADA5` (real text in the block, not CSS `content`). Grain: `.hm-grain::after { content: ""; background-image: url(assets/img/grain.png); opacity: .18; mix-blend-mode: overlay }` (a 256 × 256 noise PNG ≤ 20 KB, our own, generated; empty `content` only). Under each frame, centred: Fraunces 400 1.125rem `#F4F5F3` founder name, Nunito Sans 400 .8125rem `#A9ADA5` business. Below the row a plain link "See the full contact sheets →" `#EBD5AA`, right-aligned.
- **Must not soften**: frame numbers stay visible (amber-pale on ink); six frames in one row at ≥ 1024; grain visible at 100 % zoom; 4:5 crops, radius 0.
- **Inner pages (4)**: **Portraits** (two full sheets, frames 01–12), **Stories** (each story photo framed with its frame number), **About** (Ilse's portrait P15 as a single framed frame "07"), **single post** (featured image as a framed frame with the post number "N° 01" on the rebate).

---

## 2. Key visual concept

### (1) Reference first screen: concept, story, signature motion
- **Concept**: Shun Natsui's first screen is **one hazy film photograph of waves breaking on a breakwater**, flush to the left 60 % of the screen, and a **still, empty olive-grey panel** filling the right 40 %; the only marks are a two-line menu glyph, a rotated tracked caption up the photo's edge ("…WAVES"), and a tiny name at the panel's foot.
- **Story**: **quiet, one frame, no noise**: a photographer who lets one picture speak; the empty panel is the pause after it.
- **Signature motion**: essentially **static**; a slow fade on load and no scroll change at 1500 px (RT1(g)). The secondary (Iida) fades content in on view: translateY **12 px** (`fadeIn`) and **20 px** (`fadeInUp`), and link hover opacity **0.2 s ease-out** (RT2(g)).

### (2) Our translation (same idea, the plan's composition, same image type: real film-grain photography)
- **The scene**: the same single, hazy frame, **but the subject is a founder**: **P01**, a woman in her late forties (founder of a small manufacturer) in a **grey-brown wool jacket**, seated three-quarter to camera on a plain wooden chair **beside one tall north window**, a **single tungsten lamp** low on the right giving a small warm edge to her cheek; pale plaster wall on the left 10 % (for the edge label), shot on grainy film, soft haze, pale low-contrast grade. Waves breaking → **one window, one lamp, one person**: a portrait as calm as the reference's sea.
- **The plan's composition**: **split-photo-left** = the reference's split, kept at its 60 / 40; **beside-photo** = h1 and lead in the olive panel beside the photo (the reference's empty panel, now carrying a few words); **booking-bar** = the reference's quiet foot caption row widened into the bar with three sitting lengths and the amber request cell.
- **The story**: "**A calm half-day sitting, not a headshot line.**" The panel says what we photograph (the people who started it), the bar says how long it takes and what it costs.
- **Motion**: the photograph **drifts slowly inside its frame** (`sp-parallax`, 8 %), the closest equivalent of the reference's slow, still presence; nothing in the hero fades or rises (house rule: no reveal in the hero; stage-a's "booking bar rises" is dropped for this reason and moved to the sections below as Iida's 12 px / 20 px fades).

### (3) KV checklist (all on the home first screen at 1440×900 and visible)
| # | Reference element | Our counterpart | Position (1440×900) | Motion | Image |
|---|---|---|---|---|---|
| 1 | Full-height film-grain photo, 60 %, flush left | Founder in a wool jacket by one north window, one lamp, grain, pale grade | x 0–864, y 72–788 | `sp-parallax`, `--sp-par: 8%` (mobile 5 %) | **P01** |
| 2 | Rotated, wide-tracked caps micro-label on the photo edge | "FOUNDER PORTRAITS · WENMOUTH · SINCE 2019", 11 px, ls .5em, vertical, bottom-up | x 32–46, y 120–520 (on the pale wall strip of P01) | none (static, not in the moving layer) | P01 behind |
| 3 | Flat olive-grey panel `#565C54`, 40 %, sparse | Panel `#565C54` with eyebrow, h1 "Portraits of the people who started it." Fraunces 300 **4.5rem**, 2-line lead | x 864–1440, y 72–788; text x 936–1368 | none | — |
| 4 | Tiny coloured caption pair at the panel foot (index left, name right) | "Frame 01" left · *"Ilse Varga, photographer"* right, `#EBD5AA` | x 936–1368, y ≈ 740 | none | — |
| 5 | Menu glyph / name only (very quiet header) | Quiet centred header (plan): wordmark left, centred caps nav, languages right, 72 px, ground | y 0–72 | none | — |
| 6 | Quiet foot row (Natsui) + plan name / sub-label (Iida) | **Booking bar**: Short 90 min €650 · Half-day 4 h €1,400 · Team day 7 h €2,900 · amber "Request a date →" | x 0–1440, y 788–900 | hover 0.2s ease-out only | — |

- P01 is listed in §6. All six items must be visible in the 1440×900 screenshot.

---

## 3. Home page

### First-screen composition (1440×900)
**hero_composition = split-photo-left · hero_text = beside-photo · hero_footer = booking-bar · hero_fingerprint = split-photo-left/beside-photo/booking-bar**
- These are the plan's three values and are followed literally. **No full-bleed photo with overlaid text**, no text on the photograph except the 11 px edge label (decoration-sized, as in the reference), no veil.
- **split-photo-left, how**:
  - Header (72 px, ground `#F4F5F3`) sits **above** the hero (not over it).
  - Hero `hm-hero` = Group `alignfull`, CSS grid `grid-template-columns: 60% 40%`, `grid-template-rows: minmax(560px, calc(100svh - 72px - 112px)) auto` (716 px at 1440×900, max 828), margin 0, gap 0, radius 0.
  - Left cell: Group `hm-hero__photo sp-parallax` (`--sp-par: 8%`, `overflow: clip`, position relative) containing `figure.wp-block-image > img` **P01**, `width:100%; height:100%; object-fit: cover; object-position: 55% 40%` (face in the upper-middle; window light from the left; lamp on the right). The edge label paragraph `hm-edge-label` is a **sibling** of the figure inside the Group (absolute, left 32, top 48; never inside the moving layer).
- **beside-photo, how** (right cell, Group `hm-hero__panel`, background `#565C54`, padding **64px 72px 44px**, flex column, `justify-content: space-between`):
  - Top block: eyebrow Nunito Sans 600 .75rem ls .2em uppercase `#D5D8D1` "Founder portraits · Wenmouth" → margin 0 0 28px; h1 Fraunces **300 4.5rem / 1.02**, ls −.02em, `#F4F5F3`, `max-width: 8.5ch`, `text-wrap: balance`, 4 lines at 432 px: "Portraits of / the people / who started / it." (let the browser break it; ≤ 5 lines); lead Nunito Sans 400 **1.0625rem / 1.75** `#DADDD6`, max-width 26rem, margin-top 28px: "Half-day sittings for founders, in a room with one north window and one lamp. Shot on film, printed by hand, never hurried."
  - Foot row: 1 px `rgba(244,245,243,.22)` rule on top, padding-top 14px, two paragraphs in a flex row `space-between`: "Frame 01" Nunito Sans 600 .6875rem ls .16em uppercase `#EBD5AA` · *"Ilse Varga, photographer"* Fraunces 400 italic .9375rem `#EBD5AA`.
  - No button inside the panel (the booking bar is the action).
- **booking-bar, how**: second grid row spanning both columns (`grid-column: 1 / -1`), the T2 bar exactly as §1 (ink, 112 px, 4 cells, amber cell 4). It ends at y 900.
- **Saturated share**: the amber cell (≈ 400 × 112 = 3.5 %) + lamp-pale micro text (< 0.3 %) + muted photo (≤ 3 %). Target **≤ 8 %** (min(30 %, reference ≈ 8 %)); measure with `scripts/check-first-screen.py` (default 15) and note the value in gate.md.
- No table, no form, no search box, no giant centred text, no cut-out. Exactly one menu.
- **Mobile 390×844** (all normal flow; no absolute or vertical labels):
  - Header 60 (wordmark + "Menu").
  - Grid becomes one column: photo P01 **4:5** (390 × 488), flush to both edges, `object-position: 55% 35%`, parallax 5 %; the edge label becomes a **static horizontal line in flow under the photo** (`writing-mode: horizontal-tb; transform: none; position: static`), 11 px tracked caps, ink, padding 12px 20px, ground background.
  - Panel: padding 32px 20px 28px; h1 **2.75rem / 1.05**; lead 1rem; foot pair stays (wraps to two lines if needed).
  - Booking bar: four **stacked rows**, each a flex row (label + length left, price right `nowrap`), 1 px hairlines between; the amber row full width, 64 px tall, below.
  - At 390×844 the h1 starts at ≈ y 640 and is at least partly visible; no horizontal overflow.

### Header (centred nav, quiet)
- Height **72** (RT2(c) nav height 72), background `#F4F5F3`, 1 px bottom hairline `rgba(28,25,23,.12)`, **not sticky** (the reference has no bar; a quiet static header keeps the split clean).
- Left x 40: wordmark. **Centre** (true centre of the viewport): nav Nunito Sans 600 **.75rem**, ls **.1em** (RT2(b) nav 12 px, ls 1.2 px), uppercase, ink, gap 32: **About · Sittings · Portraits · Process · Stories · Notes · Contact**. Right x 1400: language switcher (EN / zh-TW / ja / FR / DE labels as the shared switcher renders them, .75rem, `#6A6862`, current ink, underlined 1 px amber) + text link "Request a date" ink with 1 px amber underline offset 4.
- < 1024: wordmark + "Menu" toggle (two 1 px lines + the word "Menu" as markup; one overlay menu). One menu only.

### Block order (quiet header → 60/40 grain split with booking bar → centred intro column → contact-sheet strip → four plan blocks → full-bleed room band (parallax) → a half-day sitting in time rows → one founder's story → studio narrative + names line → founders' notes rows → olive "request a date" close → ink footer with Letters from the studio)
| § | Block | Purpose | Layout & images | Copy |
|---|---|---|---|---|
| 1 | **Hero** (T1 + T2) | who / what / how long / how much | 60/40 split, **P01**, booking bar | eyebrow, h1, lead (≈ 30 words), bar labels |
| 2 | **Intro: "One window, one lamp"** (plan `first_screen: centered-narrow-column` used here) | the idea of the studio | ground; centred column **640 px**; Iida title lockup: Fraunces 400 **2.125rem / 1.6** (RT2(b) 33.6/53.8) title, sub-label Nunito .875rem `#6A6862` ls .08em ("Since 2019, 22 Linden Row"), 2 paragraphs Nunito **1.125rem / 2.0** (RT2(b) 18/36). No photo. | **2 paragraphs, ≈ 120 words**: why one window and one lamp; why half a day; what you take home |
| 3 | **Selected portraits** (T3) | proof of work | ink band, six 4:5 frames **P02–P07**, frame numbers 01–06, captions, link | section title on ink (Fraunces 2.125rem `#F4F5F3`, centred) + sub-label "Contact sheet, 2024–2026"; names + businesses (§0) |
| 4 | **Sittings** (Iida plan blocks) | the four sittings | ground; **1050** column, **2 × 2 grid of 500 px columns, gap 50 / row gap 72** (RT2(c)); each block: photo **3:2, 500 × 332** (RT2(e)) **P08–P11**, then centred Fraunces 400 **2.125rem** name, centred sub-label Nunito .875rem `#6A6862` "90 minutes · €650", paragraph 1.125rem/2.0 (2–3 lines). Under the grid a centred text link "All fees and extras →" /sittings/. | names + prices from §0 items 1–4; ≈ 25 words each |
| 5 | **The room** (parallax band) | show the one-window room | Group `alignfull hm-room sp-parallax` (`--sp-par: 10%`), height **560** (desktop) / 320 (mobile), **P12** (2.4:1) as `figure > img` cover. No text on the photo. Under it on ground, a caption row in the 1200 container: left Fraunces italic 1.125rem "The room at 22 Linden Row: one north window, 2.4 m high, and one lamp." right Nunito .8125rem `#6A6862` "Photographed at 10:40 in March". | 2 caption lines |
| 6 | **A half-day sitting** (time rows) | how it runs | ground tint `#E6E8E4`; 1200 container, grid **5 / 7**: left = title lockup (left-aligned here) + one paragraph + photo **P13** 4:5 (420 × 525); right = **5 hairline rows** (1 px `rgba(28,25,23,.18)` top + last bottom), each row grid `7rem 1fr`: time Fraunces 300 **2rem** tabular-nums ink ("09:30") │ what Fraunces 400 1.25rem + note Nunito 1rem/1.75 `#6A6862`. **Not a vertical timeline** (no connecting line, no dots, no numbers in circles). Under the rows a line: "Contact sheet in 3 working days · retouched files in 15." | 5 rows from §0 + 1 paragraph (≈ 60 words) |
| 7 | **A founder's story** | people-story structure | ground; 1200 container, grid **7 / 5**: left **P14** 4:5 in a T3 frame (rebate number "07"), right column vertically centred: sub-label "Story · Workshop sitting", Fraunces 300 italic **2.5rem / 1.3** quote "I wanted a photograph that looked like a Tuesday." → name Fraunces 1.125rem "Marisol Vega, Vega Cycle Repair" → paragraph 1.125rem/2.0 (≈ 70 words) → link "Read the four stories →" | quote + 1 paragraph |
| 8 | **The studio** | who we are | ground; 1050 column, grid **5 / 7**: left **P15** (Ilse with a medium-format camera, 4:5, 420 wide); right title lockup (left-aligned) "Seven people, one room" + **3 paragraphs (≈ 50 words each)** + one **names line** Nunito .9375rem `#6A6862`: "Ilse Varga · Tomás Reyes · Noor Rahimi · Lena Brandt · Samuel Achebe · Clara Moreau · Owen Pryce". **No portrait grid.** | 3 paragraphs |
| 9 | **Founders' notes** | journal | ground; centred Iida title "Founders' notes" + sub-label; **3 text-only hairline rows** in the 1050 column: date Nunito .8125rem tabular `#6A6862` (Iida news date style, RT2 `scroll-iida-2700.png`) │ title Fraunces 1.375rem │ category .75rem caps; right-aligned "All notes →" | 3 titles (§0) |
| 10 | **Request a date** (single CTA) | the one way to book | full-width olive `#565C54` band, padding 120 / 120; centred: sub-label `#D5D8D1`, h2 Fraunces 300 **4.25rem / 1.05** `#F4F5F3` "Request a date", 2 lines Nunito 1.125rem/1.9 `#DADDD6` ("Tell us who you are and what you started. Noor replies within two working days with three dates."), one amber solid button `#B8893F` / ink text, radius 0, h 52, padding 0 32 → /request-a-date/. **No form here.** | 2 lines |
| 11 | **Footer** | facts + newsletter | ink `#1C1917`; 1200 container, 4 columns: wordmark + address; hours (§0 table as 4 short lines); nav (8 links incl. Newsletter, Before your sitting); **"Letters from the studio"** newsletter slot (dark tokens, §10). Bottom row: © 2026 Hamon Studio · Privacy, `#A9ADA5`. | facts only |

- **Home images**: P01–P15 = **15 unique** (≥ 8). None repeated on the home.
- **Words**: target ≈ 700 English words, ≥ 3 narrative paragraphs (§2 ×2, §7 ×1, §8 ×3).
- **Section spacing** (RT2(c) 75 top / 102–120 bottom): sections padding **80px top / 112px bottom**; mobile 56 / 72.

### Comparison with the most recent themes (must not match)
| Order | Kikitori Cohort | Moji Foundry | Iroha Identity | Nobasu Growth | **Hamon Studio** |
|---|---|---|---|---|---|
| 1 | hero: framed window + timeline | frosted header, full-bleed hero + stats | hero | hero | **60/40 grain split, photo flush left, olive panel** |
| 2 | syllabus by phase | card mosaic | intro | brief | **booking bar (inside hero foot)** |
| 3 | day in the field | release banners | brief | method | **centred narrow intro** |
| 4 | who for | commission cells | ghost ticker | street | **contact-sheet strip 01–06 on ink** |
| 5 | cohort dates | licences | services | floor | **2 × 2 Iida plan blocks** |
| 6 | enrol CTA | in-use strip | work | looks | **full-bleed room band (parallax, no text)** |
| 7 | — | studio narrative | process | proof | **time rows (5)** |
| 8 | — | journal | studio | team | **one founder's story** |
| 9 | — | dark CTA | table | fees | **studio + names line** |
| 10 | — | — | journal | questions | **notes rows → olive request close** |
- **Why it does not match**: none of the four has a split hero (Moji and Nobasu are full-bleed, Kikitori a framed window); the booking bar inside the hero foot, the contact sheet with film frame numbers and the time rows exist in none of them; Moji's "card mosaic / banners / stats" and Iroha's "ghost ticker / table" are absent; the only CTA is the olive request band (Moji's is dark r20 with pills).

---

## 4. Inner pages (10 pages + Founders' notes posts page + 3 posts)
Every page head = T1 mini split (`hm-split--head`, 420 px desktop; on mobile photo 3:2 then panel) unless stated. One photo per page head, never repeated within the page.

| Page (slug) | Head photo | Content (in order) | Signatures |
|---|---|---|---|
| **About** (`about`) | P16 (prints drying) | the name "Hamon"; Ilse's twelve years at a newspaper → 2019; why founders (3 paragraphs); "Seven people" as **hairline name rows** (name Fraunces 1.375rem │ role │ one line), no grid; Ilse's portrait P15 framed as frame "07"; the room (address, window, lamp); hours table; booking bar above footer | T1, T2, T3 |
| **Sittings** (`sittings`) | P09 | booking bar; the 4 sittings as Iida plan blocks (photos P08, P10, P11, P13 — not P09 again); **price table (all 7 items)**; deposit and rescheduling; delivery times; link to Request a date | T1, T2 |
| **Portraits** (`portraits`) | P01 | two contact sheets on ink: "2025–2026" frames 01–06 (P02–P07), "2023–2024" frames 07–12 (P14, P15, P17, P08, P10, P11); each frame captioned (founder, business, sitting); no lightbox needed | T1, T3 |
| **Process** (`process`) "A half-day sitting" | P13 | booking bar; the 5 time rows (§0) with a paragraph each; after the sitting: contact sheet → choice → retouch → print (4 hairline rows, horizontal on desktop as one ruled table-like row, not a step grid); film and digital; P12 room band (parallax 8 %) | T1, T2, parallax |
| **Stories** (`stories`) | P07 | booking bar; 4 stories (§0) as alternating 7/5 rows: framed photo (rebate numbers 01–04: P14, P02, P17, P04) + quote + 120-word story + sitting used | T1, T2, T3 |
| **Before your sitting** (`before-your-sitting`) FAQ | P18 (the lamp) | booking bar; what to wear (3 paragraphs); 8 questions as `details` rows with 1 px hairlines (no reveal); travel to Linden Row; accessibility | T1-style head, T2 |
| **Request a date** (`request-a-date`, booking page) | P12 (room) | what happens next (3 lines); **`shippress_form_slot` (contact kind)** + mailto fallback (§10); hours; deposit note | T1 |
| **Contact** (`contact`) | P11 | address, how to get there, hours table, email/phone; **`shippress_form_slot` (contact kind)** + mailto fallback | T1 |
| **Newsletter** (`newsletter`) "Letters from the studio" | none (centred narrow column page, ground) | what the letter is (4 a year); last 3 letter titles; **newsletter slot** (light tokens) | Iida title lockup |
| **Founders' notes** (`notes`, role `posts`, empty content) | — | archive template: centred title lockup + text rows like home §9, with 3:2 thumbs 320 px | T3 frame numbers on thumbs |
| **Single post** | featured image as T3 frame ("N° 01") | 680 column, Fraunces headings, 1.125rem/2.0 body, booking bar at the end | T3, T2 |
| **Category / Tag** | — | archive / tag templates (tag.html copied from archive, label "TAG") | T3 |
- Posts' featured images: P16 (Studio post), P17 (Stories post), P11 (Preparation post). Category: Preparation, Studio, Stories; tags as §0.
- **theme-meta pages / screens**: home → /, about → /about/, news → /notes/, article → first post, category → /category/stories/, tag → /tag/film/, newsletter → /newsletter/, contact → /contact/.
- Signature reach: T1 on 7 inner pages, T2 on 5 + single, T3 on 5 (About, Portraits, Stories, Notes, single). ≥ 4 each. ✔

---

## 5. Colour and type

### Colour (RT1(a) relationships; plan ink)
| Token | Hex | Share (home) | Source / reason |
|---|---|---|---|
| `ground` | **#F4F5F3** | ≈ 40 % | RT1(a) body #FFFFFF, −4 % L, cool (not beige/cream) |
| `panel` (olive-grey) | **#565C54** | ≈ 22 % (first screen ≈ 32 %) | RT1(a) panel, exact |
| `ink` | **#1C1917** | ≈ 22 % (text, bar, contact sheet, footer) | plan palette ink (sumi); RT1(a) #000 → #1C1917 (+10 % L) because the plan row fixes the ink hue |
| `tint` | **#E6E8E4** | ≈ 8 % (time rows band) | panel lightened, for one alternate band |
| `muted` | **#6A6862** | text only | stage-a; on ground 5.3:1 |
| `panel-text` | #DADDD6 / #D5D8D1 | text on panel | 5.0:1+ on #565C54 |
| `bar-muted` | #A9ADA5 | text on ink | 7.9:1 on ink |
| `lamp` (accent) | **#B8893F** | < 3 % (bar cell, CTA button, underlines) | replaces RT1(a) magenta micro-accent: same role and size, our story's lamp colour (magenta on a founder portrait studio would read as an error); ink text on amber 5.4:1 |
| `lamp-pale` | **#EBD5AA** | < 0.5 % | small coloured captions on panel (4.8:1) and ink (12:1); the reference's coloured micro text |
- Links on ground: ink text, 1 px `lamp` underline, offset 4px (amber text on ground fails contrast; never set body links in amber).
- **First-screen saturated ≤ 8 %** (plan: min(30 %, reference ≈ 8 %)); no gradients anywhere.

### Type (font_direction **serif**: Latin serif display + Noto Serif TC / JP Ming for CJK)
- **Latin display**: **Fraunces** (variable, opsz + wght, roman + italic, Latin subset; OFL). Used 300 (h1, time numbers, quote italic), 400 (h2, plan names, wordmark, bar values). `font-optical-sizing: auto`. Closest free analogue of RT1(b) ivypresto-display and RT2(b) old-style serif.
- **Latin body**: **Nunito Sans** (variable wght, Latin subset; OFL) 400 / 600 / 700 (plan row).
- **CJK display**: **Noto Serif TC** (zh-TW) and **Noto Serif JP** (ja), 400 / 600, subset to the glyphs used (Hokuto / Hada method; the repo's zh subset script is known broken).
- Stacks (theme.json `fontFamilies` + `fontFace`, so the editor iframe and the front end load the same files; copy `shared/inc/editor-lang.php` → `inc/editor-lang.php` and require it, because style.css uses `:lang()`):
  - display: `"Fraunces", "Noto Serif TC", "Noto Serif JP", Georgia, serif`
  - body: `"Nunito Sans", -apple-system, "Segoe UI", sans-serif`
  - `:root:lang(zh-TW)` display: `"Fraunces", "Noto Serif TC", "PMingLiU", serif`; body: `"Nunito Sans", "Songti TC", "Noto Serif CJK TC", "PMingLiU", serif` (system Ming; no bundled Noto Serif TC, no JP font in body).
  - `:root:lang(ja)` display: `"Fraunces", "Noto Serif JP", "Hiragino Mincho ProN", serif`; body: `"Nunito Sans", "Hiragino Mincho ProN", "Yu Mincho", serif`.
  - fr / de: Latin stacks, `hyphens: auto`.
- **Scale** (theme.json fontSizes; largest **4.5rem ≥ 4.25rem**):
  | Slug | Size / lh / weight | Use | Source |
  |---|---|---|---|
  | `hero` | **4.5rem** / 1.02 / 300, ls −.02em | home h1 | RT1(b) display serif, ours |
  | `display` | **4.25rem** / 1.05 / 300 | request close h2 | — |
  | `page` | 3.5rem / 1.08 / 300 | inner page titles in the split head | — |
  | `xl` | 2.5rem / 1.3 / 300 italic | story quote | — |
  | `title` | **2.125rem / 1.6 / 400** | section + plan titles | RT2(b) 33.6 / 53.8 / 400 |
  | `lg` | 1.5rem / 1.2 / 400 | bar values, row heads | — |
  | `body` | **1.125rem / 2.0** / 400 | paragraphs | RT2(b) 18 / 36 |
  | `sub` | .875rem / 1.6 / 400, ls .08em | sub-labels | RT2(b) 14 |
  | `nav` | **.75rem**, ls **.1em**, 600, uppercase | nav, eyebrows | RT2(b) 12 / ls 1.2 |
  | `micro` | .6875rem, ls .18–.5em, 600, uppercase | edge label, frame numbers | RT1(f) ~11 px tracked caps |
- zh-TW / ja: headings × **0.75** (h1 3.375rem), body 1.0625rem, line-height **1.85**, no letter-spacing on CJK, edge label upright (`text-orientation: upright` is **not** used: the label stays Latin caps "FOUNDER PORTRAITS…" in every locale, as wordmark-like decoration, translated only in the panel eyebrow).

### Radius, borders, spacing (RT1(d), RT2(c), RT2(d))
- Radius **0** everywhere (photos, buttons, inputs, bar). No shadows. Borders only as 1 px hairlines.
- Container **1200**, content column **1050**, narrow column **640**, plan grid **2 × 500, gap 50** (RT2(c)).
- Section padding 80 / 112 (RT2(c) 75 / 102–120). Mobile side padding 20.

---

## 6. Photos (18, Grok, one at a time; read every one; redo any with text, logos, brand marks, warped faces or hands, or a style drift)
**STYLE** (identical for all 18; `IMAGE_STYLE="<STYLE>" scripts/grok-image.sh out.webp "<subject>"`):
> `35mm film photograph, visible fine film grain, soft haze, low-contrast pale grade with lifted blacks, muted desaturated colours of pale grey-blue daylight with one small warm tungsten lamp glow, natural light from a single tall north-facing window, quiet documentary portrait mood, internationally neutral modern interiors with plaster walls, oak, linen and wool textures, diverse adults, no text, no letters, no logos, no brand marks, no signage, no watermark`

| # | Subject (en prompt core) | Ratio / px | Used on (page → block) | Home |
|---|---|---|---|---|
| P01 | woman founder, late 40s, grey-brown wool jacket, seated three-quarter on a wooden chair beside a tall north window, one tungsten lamp low right, **pale plaster wall filling the left 10 %** | 6:5, 1800 × 1500 | Home → hero; Portraits → head | ✔ |
| P02 | Ruth Calloway: woman ~55, short grey hair, navy wool coat, coil of natural rope on the table, window light | 4:5, 1200 × 1500 | Home §3 frame 01; Portraits sheet; Stories row 2 | ✔ |
| P03 | Daniel Osei: Black man ~40, flour on his apron over a knit jumper, standing at the window | 4:5 | Home §3 frame 02; Portraits | ✔ |
| P04 | Henrik Lund: man ~60, beard, canvas jacket, hands holding an unglazed bowl, lamp light | 4:5 | Home §3 frame 03; Portraits; Stories row 4 | ✔ |
| P05 | Priya Natarajan: South Asian woman ~35, dark cardigan, ink-stained fingers resting on a closed wooden case | 4:5 | Home §3 frame 04; Portraits | ✔ |
| P06 | Oskar Lindqvist: man ~45, wool flannel shirt, leaning on a joinery bench in his workshop | 4:5 | Home §3 frame 05; Portraits | ✔ |
| P07 | Leila Haddad: woman ~50, olive wool jacket, seated, small glass jars blurred behind (no labels) | 4:5 | Home §3 frame 06; Portraits; Stories head | ✔ |
| P08 | short sitting: a man in a grey jumper on the studio chair, single window light, simple | 3:2, 1500 × 1000 | Home §4 Short; Sittings plan; Portraits (07–12 sheet) | ✔ |
| P09 | half-day: photographer's back and medium-format camera on a tripod facing a seated founder, window + lamp both visible | 3:2 | Home §4 Half-day; Sittings head | ✔ |
| P10 | team day: four colleagues of mixed ages standing loosely together by the window | 3:2 | Home §4 Team day; Sittings plan; Portraits | ✔ |
| P11 | workshop sitting: photographer with a camera in a small print shop / workshop, founder at a machine (no text on machines) | 3:2 | Home §4 Workshop; Sittings plan; Contact head; Portraits; Preparation post | ✔ |
| P12 | the empty studio room: tall north window, wooden chair, one lamp on a stand, plaster wall, no people | 2.4:1, 2000 × 834 | Home §5 room band; Process band; Request a date head | ✔ |
| P13 | contact-sheet review: two people at an oak table looking at printed proof sheets (only small photos on them, no text) with a loupe, coffee cups | 4:5 | Home §6; Process head; Sittings plan | ✔ |
| P14 | Marisol Vega: Latina woman ~38, work apron, among bicycle wheels and stands in a small repair shop (no logos) | 4:5 | Home §7 story; Stories row 1; Portraits | ✔ |
| P15 | Ilse Varga: woman ~50, short dark hair, black wool jumper, holding a medium-format camera at waist height (no brand) | 4:5 | Home §8; About frame "07"; Portraits | ✔ |
| P16 | fibre prints drying on a line in a dim room, hazy, no faces legible | 3:2 | About head; Studio post | — |
| P17 | Daniel Osei with five bakers at a long floury table at dawn, team portrait, relaxed | 3:2 | Stories row 3; Portraits; Stories post | — |
| P18 | still life: the one lamp on a stand beside an empty stool and a folded wool jacket | 4:5 | Before your sitting head | — |
- **Same page never repeats** (checked per row above). Each ≤ 300 KB, ≤ 2000 px, webp. 0 cut-outs. Faces calm, not posed smiles; ethnicities as listed.

---

## 7. Motion and scroll (sp-scroll; effects picked from stage-a's scroll-effect candidates table)
Copy `pipeline/assets/sp-scroll/` unchanged to `assets/`; enqueue CSS + JS in head (JS not deferred); `add_editor_style('assets/sp-scroll.css')`. Only `sp-*` classes: no scroll listeners, GSAP, AOS, Lenis or jQuery.

| # | Effect | sp-* class | Where | Reference trigger / time / easing | Ours |
|---|---|---|---|---|---|
| 1 | Photo drift | `sp-parallax` | §7.1 | Natsui: static photo, slow presence (RT1(g)); stage-a candidate "sp-parallax on hero photo (--sp-par 8%)" | 8 % hero, 10 % room band |
| 2 | Content fades up on view | `sp-reveal sp-reveal--up` | home §2 title + paragraphs, §4 plan titles, §6 left column, §7 quote column, §8 text, §9 rows, §10 band content; inner section heads | Iida `fadeIn` translateY **12 px**, inview class toggle on entering the viewport (RT2(g)); duration not measured | `--sp-dist: 12px; --sp-dur: .8s`, default easing `cubic-bezier(.23,1,.32,1)` |
| 3 | Frames in sequence | `sp-stagger` (parent) + `sp-reveal sp-reveal--up` (children) | home §3 six frames, §4 four plan blocks, §6 five time rows; Portraits frames; Stories rows | Iida `fadeInUp` **20 px** on view (RT2(g)) | `--sp-dist: 20px; --sp-dur: .8s`; built-in .12 s steps |

- **Theme CSS (not sp-*)**: links and the amber cell/button hover 0.2 s ease-out (RT2(d)); link hover `opacity: .6`.
- **Not on**: hero (no reveal, incl. the booking bar), price table, forms and their wrappers, `details`, footer, legal text. `.sp-reveal` ≤ 60 % of home blocks (hero has 0).
- Mobile contact sheet is a 2 × 3 grid (not a horizontal scroller), so the stagger children are legal.

### 7.1 Parallax (required)
| Where | Structure | Moving layer | Foreground (static) | `--sp-par` desktop / mobile | Reference motion |
|---|---|---|---|---|---|
| **Home hero, left half** (primary) | Group `hm-hero__photo sp-parallax`, `overflow: clip` | **P01** (`figure > img`) | edge label (sibling, absolute); panel and bar are outside the Group | **8 % / 5 %** | Natsui's single still frame, slow presence (RT1(g)); stage-a candidate |
| **Home §5 room band** | Group `alignfull hm-room sp-parallax` | **P12** (`figure > img`) | none on the photo; caption row below | **10 % / 6 %** | same, as a full-width photograph |
| Inner split heads + Process band | Group `hm-split__photo sp-parallax` | the page's head photo; P12 on Process | page title is in the panel (outside) | 6 % / 4 % | same |
- Kept on mobile (smaller). Reduced motion, `?sp-static`, no-JS and the editor: no movement.
- **Acceptance**: `check-parallax.mjs` desktop + mobile: Δ ≥ 6 px, 0 under reduced motion; ≥ 3 reveals hidden before entry and final after; nothing transparent at the bottom.

---

## 8. Responsive rules (hard)
- **390 px first screen**: header 60; P01 4:5 in flow; **edge label horizontal and in flow under the photo** (no vertical text, no absolute labels over text); panel; stacked booking rows. No horizontal overflow.
- Edge labels on inner heads: vertical only at ≥ 782 px; < 782 horizontal in flow.
- **Price table (Sittings) at ≥ 782 px**: **full container width** (`width: 100%`, 1050 px, `table-layout: fixed`); columns Item (30 %) · Length (20 %) · Includes (auto) · Price; **price column `white-space: nowrap; text-align: right; width: 9rem`**, never clipped (check 800 and 1280); `figure.wp-block-table { overflow: visible }` at ≥ 782. 1 px `rgba(28,25,23,.18)` row hairlines, head row Nunito 600 .75rem caps, no zebra, radius 0.
- **< 782 px every table stacks** (price table, hours table): each row a block with a 1 px hairline bottom, padding 14px 0; item on line 1 (Fraunces 1.25rem), length + includes on line 2 (`#6A6862`), price on line 3 right-aligned, nowrap. Column labels as visible `<span class="hm-cell-label">` in markup (no CSS `content:` text).
- Booking bar: 4 cells → stacked rows < 782 (label left, price right nowrap; amber row last).
- Contact sheet: 6 across ≥ 1024; 3 × 2 at 782–1023; 2 × 3 < 782.
- Plan blocks 2 × 2 → 1 column < 782 (photo full width 3:2).
- 5/7 and 7/5 splits stack < 782 (photo first, then text).
- Footer 4 → 2 → 1.
- One top menu only.

---

## 9. Similarity to the reference (target ≈ 80 %; numbers from reference-tokens.md)
| Dimension | Reference value (token) | Hamon Studio value |
|---|---|---|
| First-screen split | photo x 0–864 (60 %) / panel x 864–1440 (40 %), full height (RT1(c)) | photo x 0–864 / panel x 864–1440, y 72–788 (plan adds header + booking bar) |
| Photo edges | flush left, top, bottom; no mask, radius 0 (RT1(e)) | flush left, to header foot and bar; no mask, radius 0 |
| Panel colour | #565C54, ~40 % of first screen (RT1(a)) | #565C54 exact, ≈ 32 % |
| Body ground | #FFFFFF (RT1(a)); Iida #FDFCFB (RT2(a)) | #F4F5F3 (−4 % L, cool) |
| Text | #000000 (RT1(a)); Iida rgb(34,34,34) (RT2(a)) | #1C1917 (plan ink) |
| Accent | magenta micro text < 1 % (RT1(a), RT1(f)) | lamp-pale #EBD5AA micro text < 0.5 % + lamp #B8893F < 3 % (reason §5) |
| Link colour | grey-blue rgb(103,121,137) (RT2(a)) | ink + amber underline |
| First-screen saturation | ≈ 8 % (pale sky) (RT1(a)) | ≤ 8 % |
| Photo grade | film grain, haze, pale desaturated, single low-angle subject (RT1(e)) | same in STYLE; single subject per frame |
| Edge label | rotated tracked caps ~11 px at photo's left edge (RT1(b), RT1(f)) | 11 px, ls .5em, vertical bottom-up, x 32 |
| Panel foot | index glyph left, name right, coloured (RT1(f)) | "Frame 01" left, italic name right, #EBD5AA |
| Header | menu glyph only (RT1(c)); Iida nav 72 h, 12 px ls 1.2 (RT2(b), RT2(c)) | 72 h, nav .75rem ls .1em centred (plan centred nav) |
| Display type | ivypresto-display serif (RT1(b)) | Fraunces 300 / 400 |
| Plan title | 33.6 px / 53.8 / 400 serif, centred (RT2(b)) | 2.125rem (34 px) / 1.6 / 400, centred |
| Sub-label | 14 px (RT2(b)) | .875rem (14 px) |
| Body | 18 px / 36 px (2.0) (RT2(b)) | 1.125rem / 2.0 |
| Container | 1200, content 1050 at x 195 (RT2(c)) | 1200 / 1050 |
| Plan grid | 2 × 500, gap 50 (RT2(c)) | 2 × 500, gap 50 |
| Plan photos | 500 × 332 (3:2), radius 0 (RT2(e)) | 500 × 332, radius 0 |
| Section padding | 75 top / 102–120 bottom (RT2(c)) | 80 / 112 |
| Radius / shadow / borders | 0 / none / none (RT1(d), RT2(d)) | 0 / none / hairlines only |
| Hover | opacity 0.2 s ease-out (RT2(d), RT2(g)) | opacity .6, 0.2 s ease-out |
| Reveal | fadeIn 12 px, fadeInUp 20 px on view (RT2(g)) | sp-reveal--up 12 px; stagger 20 px |
| Parallax | none (static) (RT1(g)) | sp-parallax 8 % hero, 10 % band (house rule: required) |
| News rows | date 14 px + title, 3 items (RT2 scroll-iida-2700) | 3 hairline rows: date · title · category |

Our own content: all photographs, copy, names, wordmark and the grain texture. No Shun Natsui or Iida images, text, logos or handwriting.

---

## 10. Forms (form contract v1: `steps/form-contract-v1` exists)
Read `pipeline/assets/forms/README.md`. Copy `shippress-forms.php` unchanged to `inc/`, CSS + editor JS unchanged to `assets/`; `require` in functions.php. Patterns stay literal block markup with a small PHP island for `shippress_form_slot`.
- **No form on the home first screen (or anywhere on the home except the footer newsletter slot). No `sp-reveal` on any form or its wrapper.**
- **Request a date** (`request-a-date`, booking page): section "Tell us about you", 640 px column on ground under the split head. `shippress_form_slot( kind: contact, fallback: … )`. Fallback (buffered literal markup): solid amber button `wp-element-button` (ink text, radius 0, h 52) "**Email Noor to request a date**" → `mailto:hello@hamon-studio.example?subject=<forms_request_subject>` + line `forms_request_note`: "Opens your email app. Tell us your name, what you started, which sitting you would like and two or three dates that suit you." Never links to /contact/.
  - Recommended CF7 fields (readme): name*, email*, company or what you founded*, sitting (select: Short sitting / Half-day sitting / Team day / Workshop sitting)*, preferred dates (text), where (radio: In the studio / At our workplace), team size (number, team day only), message, consent* ("Hamon Studio may reply to me about this request"), submit "Request a date".
- **Contact** (`contact`): same slot, kind contact. Fallback ink solid button "**Email the studio**" → `mailto:hello@hamon-studio.example?subject=<forms_contact_subject>` + note `forms_contact_note`: "Opens your email app. We reply within two working days." Fields: name*, email*, subject (select: A sitting / Prints / Press or partnership / Something else)*, message*, consent*, submit "Send message".
- **Newsletter** (`newsletter`, standalone page "Letters from the studio"): slot in the 640 column on ground (light tokens): `shippress_form_slot( kind: newsletter, email: hello@hamon-studio.example, label: forms_email, submit: forms_subscribe, notice: forms_mail_notice, subject: forms_mail_subject )`. Email* (`type=email`, required) + submit + visible notice.
- **Footer (every page incl. home)**: the same newsletter slot on ink (dark tokens).
- **Plugin order** (shared helper): newsletter MailPoet (explicit id) → MC4WP; CF7 / WPForms only with an explicit newsletter form id, never the contact form. Contact kind: CF7 → WPForms. Without plugins: email field + submit (native mailto POST with the entered address) + the notice; never claims success.
- **Tokens** (style.css → `--sp-form-*`, scoped to CF7, WPForms, MailPoet, MC4WP, Jetpack / `.wp-block-form` and the slot fallback; no global input/form selectors):
  - **Light** (ground / tint): accent ink #1C1917, on-accent #F4F5F3; surface #FFFFFF; text #1C1917; **radius 0**; border 1px `rgba(28,25,23,.35)`, hover #1C1917; field height 48, Nunito Sans 1rem; labels Nunito Sans 600 .75rem ls .1em uppercase ink; submit solid ink, h 48, padding 0 28, Nunito 600 .8125rem ls .1em uppercase; **focus** 2px outline `#B8893F` offset 2px; checkbox/radio `accent-color: #1C1917`; **error** text + border `#9B2C1F` with the message below the field; **success** panel `#E6E8E4`, 3px `#565C54` left rule, ink text; disabled opacity .5.
  - **Dark** (`.hm-dark`: footer on ink, request band if ever used): surface `#2A2623`; text #F4F5F3; border `rgba(244,245,243,.4)`; labels #D5D8D1; accent `#B8893F` / on-accent #1C1917 (amber submit); focus `#EBD5AA` 2px; error `#F2B8A8`; success text #DADDD6 on `#2A2623` with `#EBD5AA` left rule.
- **i18n semantic keys** in `inc/i18n/en.php` (extract with `L10N_SEMANTIC=1`; five locales en / zh-TW / ja / fr / de as local rewrites; translate the dynamic block attributes too):
  | Key | English |
  |---|---|
  | `forms_email` | "Email address" |
  | `forms_subscribe` | "Send me the letters" |
  | `forms_mail_notice` | "This opens your email app. Send the message to subscribe; you are not subscribed yet." |
  | `forms_mail_subject` | "Subscribe to Letters from the studio" |
  | `forms_contact_subject` | "Question for Hamon Studio" |
  | `forms_request_subject` | "Request a sitting date" |
  | `contact_email` | "Email the studio" |
  | `request_email` | "Email Noor to request a date" |
  | `forms_contact_note` / `forms_request_note` | sentences above |
  - Check labels, buttons, notice and subjects in all five locales.
- **Validation**: `form-runtime-check.php` in five locales without plugins; `repo-gates.sh forms`; a real CF7 check at 390 px and desktop on light (Request a date, Contact) and dark (footer) grounds. Never submit.

---

## 11. Home acceptance checklist (stage 1, en, `?sp-static` for shots)
- [ ] **Header**: 72 px static, ground, wordmark x 40, caps nav **centred** (7 items, .75rem ls .1em), languages + "Request a date" link right. One menu.
- [ ] **T1 split**: P01 in x 0–864 **flush left**, flush to header foot and bar, no radius / veil; olive `#565C54` panel x 864–1440; **edge label** vertical, bottom-up, 11 px, x ≈ 32; h1 Fraunces 300 **4.5rem** in the panel; lead; foot pair "Frame 01" / *Ilse Varga, photographer* in #EBD5AA. No button in the panel.
- [ ] **T2 booking bar**: ink, 112 px, y 788–900, three cells (Short 90 min €650 · Half-day 4 h €1,400 · Team day 7 h €2,900) + solid amber "Request a date →" cell linking to /request-a-date/.
- [ ] **First screen**: KV items 1–6 visible; saturation ≤ 8 % (`check-first-screen.py` passes); no table, form or search; no reveal in the hero.
- [ ] **§2** centred 640 column: Iida title lockup (2.125rem / 1.6 + sub-label), 2 paragraphs at 1.125rem / 2.0.
- [ ] **§3 T3**: ink band, six 4:5 frames P02–P07 with **frame numbers 01–06** on the rebate, grain visible, centred names + businesses.
- [ ] **§4**: 2 × 2 plan blocks, 500 px columns gap 50, 3:2 photos P08–P11, centred names, prices exactly as §0.
- [ ] **§5**: full-width P12 band, 560 px, no text on it, `sp-parallax` 10 %; caption row below.
- [ ] **§6**: tint band, P13 + 5 hairline time rows (09:30 … 13:00); no vertical line, no dots.
- [ ] **§7**: P14 framed ("07"), italic quote, Marisol Vega, link to Stories.
- [ ] **§8**: P15 + 3 paragraphs + names line with all 7 people; no portrait grid.
- [ ] **§9**: 3 text rows (date · title · category).
- [ ] **§10**: olive band, h2 **4.25rem**, solid amber button; no form.
- [ ] **Footer**: ink; address, hours (§0), nav, "Letters from the studio" newsletter slot (email + submit + notice, dark tokens).
- [ ] **Words** ≥ 250 English (target ≈ 700), ≥ 3 narrative paragraphs.
- [ ] **Images**: 15 unique on the home (≥ 8); none with text, logos or brand marks; 0 cut-outs; each ≤ 300 KB.
- [ ] **390 px**: no overflow; edge label horizontal in flow; no absolute labels over text in the first screen; bar stacked; contact sheet 2 × 3.
- [ ] **Fonts**: theme.json fontFace (Fraunces, Nunito Sans, Noto Serif TC / JP subsets); editor = front end; `inc/editor-lang.php` present.
- [ ] **Motion**: reveal not in the hero, tables, forms or footer; reduced motion / no-JS show everything; `check-parallax.mjs` passes desktop + mobile.
- [ ] **Fragments**: every `#…` link points to an existing id.
- [ ] `auto-gates.mjs … en … 1 1` gives pass=true.
