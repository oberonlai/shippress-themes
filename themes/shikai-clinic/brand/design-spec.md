# Shikai Eye Clinic: design spec (stage 1 spec, binding for implementation)

Row b43-2 · type **business** (health wording; WooCommerce-compatible but not needed) · archetype split-screen · nav **top-bar** · first screen **three-equal-columns** · hero **framed-window / beside-photo / stats-row** · page_structure **narrative-problem-method-proof** · font_direction **sans** (Figtree / Nunito Sans + Noto Sans TC / JP) · **Imagery: photo** (stage-a `IMAGERY: photo`; high-key documentary clinic photographs, our own STYLE string in §6).
Main reference: **ANS** (https://ans-skin.com/). Secondary: **Machino** (https://machino-kousen-saitama.com/). Tokens: `brand/reference-tokens.md`, cited below as RT(a)…RT(g). Screens: `brand/ref/an-first.png`, `scroll-an-900/1800/2700/3800/5200/7200.png`, `mk-first.png`, `scroll-mk-900/1800/2700/3600.png`.

How the implementer should picture it: **Machino's "case record on the wall" first screen, re-shot as ANS-style high-key photography, inside ANS's airy hairline frame.** Keep these features, obviously:
- ANS's **transparent hairline top bar**: links left, wordmark centred, **two outline pills with an outbound arrow** right; a thin full-width coloured strip above it.
- Machino's **triptych first screen**: a **tick list of symptoms** top-left, **one framed print in the centre with a white vertical tag**, a **tilted neighbouring print cut by the viewport edge** at the right, a small white notice box top-right.
- ANS's **giant light section words** (Figtree 300, 7.5rem, main colour) that overlap the top of a photo, followed by **numbered finding rows** (tiny 01/02/03, bold lead, short copy, outline pill with arrow) with **photos of different ratios alternating sides**.
- ANS's **thin ring roundels** holding figures.
- Machino's **rounded-bottom paper sheet lifting off a green gradient footer** that holds a **circle-mark hours grid** with a dark header row.

All photographs, copy, the wordmark and the icons are our own. Nothing is taken from ANS or Machino: no images, text, logos, product names, animal illustrations or brand names. Machino's illustrated hero is translated into **photographs** (ANS image type), never redrawn.

---

## 0. Fixed brand facts (identical on every page and in every locale; brand.md is written from this list)

- **Name**: Shikai Eye Clinic. "Shikai" means "field of view". Explained once, in English, on About.
  - Wordmark: our own SVG mark, a thin open circle (Ø22, 1.5 px stroke) with a small filled dot set off-centre at 2 o'clock (Ø5, signal colour), then "SHIKAI" in Figtree 500 caps, ls .24em, and the sub-line "EYE CLINIC" in Nunito Sans 600 .5625rem caps, ls .28em. The wordmark stays Latin in every locale.
- **Founded 2014** by Dr Ines Halvorsen, who left a hospital eye department where first appointments lasted eleven minutes.
- **Place**: 2nd floor, 31 Orchard Lane, **Wrenfield** (fictional, internationally neutral town).
  - **6 minutes on foot** from Wrenfield Central station (north exit). Bus 14 stops at Orchard Lane.
  - Lift from street level; the clinic is step-free.
  - **No driving after a first visit** (dilating drops blur sight for 4–6 hours). Taxi rank at the station.
- **The first visit (the core service)**: one patient, **one doctor**, **08:00–11:00 (180 minutes)**, the written result by **17:00 the next working day**. Each doctor takes **one first visit per morning**, so the clinic sees **at most 3 first visits a morning**.
- **First-visit morning, in order** (the "method"; prose rows on home §4 and First Visit, never a step grid, never a vertical timeline):
  1. **08:00 Before the drops**: history with Amara (medicines, family eyes, what you noticed and when), then sight, refraction and eye pressure with Lukas.
  2. **08:50 Imaging**: OCT scan and retinal photographs with Sofia, before dilation.
  3. **09:20 The quiet room**: dilating drops, 25 minutes in a pale, low-light room with tea and water.
  4. **09:50 At the slit lamp**: your doctor examines the front and back of each eye, then sits down with you and the images. Questions until 11:00.
  5. **Next working day, 17:00**: the written result, by email (or by post if you prefer), with a copy for your own doctor if you ask.
- **Symptoms the clinic sees (6; same names everywhere; the hero lists the first 5)**:
  1. Blurred or changing sight (`#blurred`)
  2. Dry, tired, gritty eyes (`#dry`)
  3. Glare and halos at night (`#halos`)
  4. Floaters, flashes or a shadow (`#floaters`)
  5. Eye pressure and glaucoma in the family (`#pressure`)
  6. A child's squint or reading strain (`#children`)
  - **Safety line** (every page that lists symptoms, verbatim): "Sudden loss of sight, a curtain across your vision, or an eye injury: go to an emergency department today, not to a booked morning."
- **Hours** (circle-mark grid; identical in the footer, Fees & Hours, Access, FAQ):
  | | Mon | Tue | Wed | Thu | Fri | Sat | Sun |
  |---|---|---|---|---|---|---|---|
  | **08:00–12:00** | ○ | ○ | △ | ○ | ○ | △ | – |
  | **13:30–17:30** | ○ | ○ | ○ | ○ | ○ | – | – |
  - ○ first visits (mornings, 08:00 start) and follow-ups · △ follow-ups and tests only · – closed.
  - Front desk phone and email: **Mon–Fri 07:45–17:45**. Closed on public holidays and **24 December–2 January**.
- **Fees (6 items, EUR, per visit)**. Same table on Home §8, Fees & Hours and Book, in every locale:
  | Item | Price |
  |---|---|
  | First visit, the full morning (history, refraction, pressure, OCT, dilated exam, written result) | €180 |
  | Follow-up visit, 40 minutes | €85 |
  | Dry eye assessment (tear film and gland imaging) | €110 |
  | OCT scan of both eyes with a written note | €90 |
  | Visual field test | €65 |
  | Children's eye check, ages 4–12 (orthoptist and doctor, 90 minutes) | €95 |
  - A letter to your own doctor is included. Itemised receipt for your insurer; the clinic does not bill insurers directly.
  - Free cancellation until **48 hours** before; later, €40.
- **Booking flow (4 steps; prose rows on Book)**:
  1. Ask for a first-visit morning by the form, by email or by phone.
  2. Rafael replies within **one working day** with a date and a one-page history form.
  3. Two days before, a reminder: bring your glasses and a list of medicines; **do not drive**.
  4. Arrive at 08:00; leave at 11:00; the written result follows by 17:00 the next working day.
- **People (7, fictional)**:
  - **Dr Ines Halvorsen**: founder (2014), ophthalmologist; medical retina and glaucoma. Appears in P01, P04 (hands) and P13.
  - **Dr Tomas Reyes**: ophthalmologist; cornea, dry eye, cataract assessment (since 2016). Appears in P07.
  - **Dr Nadia Karim**: ophthalmologist; children's eyes and squint (since 2019). Appears in P17.
  - **Lukas Brenner**: optometrist; refraction and pressure. Appears in P06.
  - **Amara Okoye**: orthoptist; history, children's vision, visual fields.
  - **Sofia Marchetti**: imaging technician; OCT and retinal photographs. Appears in P03.
  - **Rafael Duarte**: front desk and bookings; writes *Field Notes*.
  - Patients in photos are unnamed.
- **Case notes (3 posts; all fictional, anonymised, no promised outcomes)**:
  1. "**Halos on the ring road**": a night-shift driver noticed rings around headlights; the morning found an early lens change and a plan to watch it. Category "Case notes"; tags "night-glare", "cataract". Featured P14.
  2. "**Why the first visit takes a whole morning**": the drops, the waiting and the questions, minute by minute. Category "Clinic notes"; tags "first-visit", "dilation". Featured P15.
  3. "**Pressure that runs in the family**": two sisters booked together after their mother's glaucoma; what the field test shows and what it cannot. Category "Case notes"; tags "glaucoma", "family-history". Featured P16.
- **Recipients**: `visits@shikai-clinic.example` (bookings), `hello@shikai-clinic.example` (questions, *Field Notes*). Phone written as "+00 000 000 000".
- **Newsletter**: *Field Notes*, four letters a year.
- **Never**: success rates, "guaranteed", "painless", "the best", awards, media, real hospitals, real device makers, real towns or real people. No diagnosis promises; the site describes what is examined, not what will be found.
- **Daily routine** (for brand.md's "day" section): 07:45 desk opens → 08:00 three first visits begin → 09:20 quiet room → 11:00 patients leave → 12:00–13:30 doctors write results → 13:30–17:30 follow-ups and tests → 17:00 yesterday's results sent.

---

## 1. Signature techniques (three, obvious at a glance; do not soften)

### T1: Case-record triptych (Machino hero, https://machino-kousen-saitama.com/ first screen; RT(f); `ref/mk-first.png`)
- **Reference**: three zones across the paper: a **"Do you have…?" tick list** top-left (5 items, first ticked, then two lines of text); a **centred framed print** (≈450×550, 4 px wood border, 12 px soft shadow) with a **white vertical tag "Case 01"** (28×70) and a vertical disease label; **tilted neighbouring prints (≈ −8° / +10°) cut by the left and right viewport edges**; a small **white news box** top-right; the frame changes together with the ticked symptom.
- **Ours** (`sk-triptych`, home hero, see §3 for coordinates): three equal columns. Left: h1 + tick list of 5 symptoms (first ticked in signal `#E64600`). Centre: a **framed window** (10 px white mat, 2 px `#E9EEEB` border, shadow `0 12px 24px rgba(20,24,22,.12)`, radius 4) holding P01 with a **white vertical tag "VISIT 01"**. Right: a white notice box at the top and a **print rotated −4° whose right 60 px is cut by the viewport edge** (P04).
- **Motion**: the window cross-fades P01 → P02 → P03 in step with the tick moving down the list (items 1 → 2 → 4), CSS keyframes only (see §7). No radios, no inputs, no buttons: the first screen must not contain form controls.
- **Do not dilute**: the frame must look like a mounted print (white mat + hairline + shadow), not a rounded card; the vertical tag stays white and vertical on desktop; the right print must be visibly tilted and visibly cut by the edge; the tick list keeps square boxes with one tick.
- **Inner continuation (`sk-pagehead`, 6 pages)**: every inner page head is a two-column mini triptych: h1 + 2-line intro at left (column 1–7 of 12), a framed window 4:5 at right (columns 8–11) with its own white vertical tag, and on 4 pages a small tilted print (−4°) peeking from the right edge behind it.
  | Page | Tag | Framed photo | Tilted print |
  |---|---|---|---|
  | Symptoms | "SYMPTOMS" | P10 | P08 |
  | First Visit | "VISIT 01" | P11 | P12 |
  | Clinicians | "WHO READS IT" | P04 | P15 |
  | Fees & Hours | "FEES" | P05 | — |
  | Access | "ORCHARD LANE" | P18 | P05 |
  | About | "SINCE 2014" | P17 | — |
  - Mobile: the tag becomes a horizontal chip above the frame, in flow; the tilted print is hidden.

### T2: Giant light word over a photo + numbered finding rows (ANS "Why ANS." and "About ANS."; RT(b), RT(c), RT(e), RT(f); `ref/scroll-an-900.png`, `scroll-an-2700.png`, `scroll-an-3800.png`)
- **Reference**: a section word in the accent colour at ~9rem, weight 500, whose lower third **overlaps the top of a large photo**; then rows of **tiny numeral "01" → 28 px bold lead (lh 1.56) → 3–4 short lines → (pill)**, with photos of **different ratios** (tall portrait left, 3:2 inset right, double portrait left) **alternating sides**, content column 1026 px from x 207, photos r8–10.
- **Ours** (`sk-word` + `sk-rows`, home §3 "What we see" and §6 "Who reads it"):
  - **Giant word**: Figtree **300**, **7.5rem (120 px)** / .95, ls −.03em, colour `#5A6A64`, left edge at the 1026 column (x 207 at 1440). It sits in normal flow; the next photo has `margin-top: -3.25rem` and `position: relative; z-index: 0` while the word has `z-index: 1`, so the word's baseline zone overlaps the photo's top 52 px (ANS overlap). Mobile: 3.25rem, no overlap (margin 0).
  - **Rows**: 2 columns 1026 box, photo 620 + text 360, gap 46. Text: numeral Figtree 500 .75rem `#676767` ("01"), 12 px gap, lead **Figtree 700 1.75rem (28 px) / 1.56**, `#141816`, then Nunito Sans 1rem / 1.75 copy (35–50 words), then an **outline pill** (1 px `#5A6A64`, r999, 44 px high, padding 0 22px, Figtree 600 .875rem, an inline 12 px outbound-arrow SVG).
  - **Photo ratios alternate**: row 1 **1:1 flush-left bleed** (photo runs from the viewport's left edge to x 827, like ANS About), row 2 **3:2 inset right** (r8), row 3 **double portrait** (two 4:5 side by side, gap 16, r8) left, row 4 **3:2 inset right**.
- **Do not dilute**: the word must be really big (≥ 7.5rem desktop) and light, in the main colour, and must touch the photo; numerals must be tiny; the leads bold; the ratios must visibly differ; pills keep the arrow.
- **Inner continuation**: giant word + rows on **Symptoms** (6 rows, "Symptoms."), **First Visit** (5 rows, "The morning."), **Tests & Care** (5 rows, "Tests."), **About** (3 rows, "Since 2014."), **Clinicians** (giant word "Who reads it." + people rows). The giant word appears on every inner page's first h2.

### T3: Rounded paper sheet over the green gradient footer, with a circle-mark hours grid (Machino footer; RT(a), RT(d), RT(f); `ref/scroll-mk-3600.png`)
- **Reference**: the whole page is a paper sheet whose **bottom corners round off (~80 px)** and cast a soft shadow onto a **full-width green gradient footer** (#3B7552 → #55805A); in the footer: a nav row over a hairline, two white pill links, a two-line lead, a 276×208 photo of a clinician with a child, the address, and an **hours grid card**: a dark header row with day names, a pale body with **○ / △ / –** marks.
- **Ours** (`sk-sheet` + `sk-footer`, every page):
  - `main` ends in `.sk-sheet`: background `#FCFAFA`, **border-radius 0 0 72px 72px**, `box-shadow: 0 24px 48px rgba(20,24,22,.18)`, `position: relative; z-index: 1`. The footer starts `margin-top: -72px; padding-top: 168px` so the curve sits on the gradient.
  - Footer: `linear-gradient(160deg, #46544F 0%, #5A6A64 100%)`, white text.
    - Row 1: footer nav (About · Tests & Care · FAQ · Contact · Field Notes · Privacy) right, "Home" left, 1 px `rgba(255,255,255,.3)` rule below; two white pills right ("Access", "FAQ") with small inline SVG icons (pin, speech bubble).
    - Row 2: lead "One morning, one pair of eyes." Figtree 300 1.75rem / 1.6, ls .04em.
    - Row 3 (3 columns): **P17** 276×208 r0 · wordmark (white), address, phone, two text links · **hours card** 480 wide: header row `#2F3A36` with "Hours / Mon … Sun" in Figtree 600 .875rem; body `#EEF2EF`, r0 0 6 6, the §0 grid, **○ △ – as text in the markup**, Figtree 400 1.125rem, `#2F3A36`; the note line below in white .8125rem.
    - Row 4: "© 2014–2026 Shikai Eye Clinic" .75rem.
- **Do not dilute**: the curve must be large (72 px) and the shadow visible; the footer must be a gradient, not flat; the hours card keeps a dark header row and circle marks.
- **Inner continuation**: on every page (shared template part). The hours card is repeated full-size in the body of **Fees & Hours**, **Access**, **Book** and **FAQ** (4 pages).

### Support techniques (from ANS)
- **Top bar** (`sk-bar`): see KV #6. On every page.
- **Strip** (`sk-strip`): 32 px full-width `#5A6A64` band above the bar, white Figtree 600 .75rem text, centred: "First-visit mornings: Mon, Tue, Thu, Fri, 08:00–11:00." (ANS orange strip, re-coloured.)
- **Ring roundels** (`sk-rings`, home §6, About): three 128 px circles, 1 px `#5A6A64` ring, figure Figtree 300 2.25rem with a small unit, label above inside the ring Figtree 600 .6875rem caps ls .12em.

---

## 2. Key visual concept

### (1) Reference first screens: concept, story, signature motion
- **ANS**: two equal full-height **high-key photo panels** (a hand with a glass of water and clear objects on a pale table; a calm portrait), a **giant light tagline lying across their foot**, a thin hairline top bar with a centred wordmark and two outline pills, an orange strip above. **Story**: "one person's concern, answered with a calm, tailored plan". **Motion**: the tagline rises from y 110 % to −5 % in 1.2 s power4.out; blocks rise 100 px in 1.2 s as you scroll; figures count inside thin rings.
- **Machino**: on paper, a **framed "case record"** in the centre with a white vertical "Case 01" tag, **tilted neighbouring prints at the edges**, and a **tick list of symptoms** top-left ("Do you have any of these?"). **Story**: "every patient is one case on file, looked at properly". **Motion**: the centre frame changes together with the ticked symptom; Lenis smooth scroll.

### (2) Our translation (same idea, the plan's composition, same image type: high-key photographs)
- **The scene**: "**a first visit kept to one pair of eyes**". The framed window holds a **high-key photograph (P01)**: in a pale exam room, **Dr Ines steadies a slit lamp while a patient rests her chin on the brace**, soft window light from the left.
- **The case file around it** (Machino): the left column **ticks the symptoms** that bring people in, the window shows the matching moment of the visit (slit lamp → quiet room → imaging), the tilted print on the right shows **the chart room where the result is read (P04)**, and a white notice box says what is new.
- **ANS's frame and voice**: hairline bar, twin pills, a thin `#5A6A64` strip, a big light h1 that rises on load, and three calm figures at the foot (**stats row**) — ANS's ring figures, flattened into one line by the plan.
- **The plan's composition** (framed-window / beside-photo / stats-row) is followed exactly: the photo is framed and inset, **the title sits beside it** (left column, not on it), the foot is a stats row. **Never full-bleed with text on the photo.**
- **The story in one line**: "**A morning, one doctor, one pair of eyes: you leave knowing what was looked at, and the written result follows the next day.**"

### (3) KV checklist (all on the home first screen at 1440×900 and visible)
| # | Reference element | Our counterpart | Position (1440×900) | Motion | Image |
|---|---|---|---|---|---|
| 1 | Centred framed case print with white vertical "Case 01" tag (Machino) | **Framed window**: 10 px white mat, 2 px `#E9EEEB`, shadow; **P01** slit-lamp exam; white vertical tag "VISIT 01" at the frame's top-right | centre column x 513–926, frame y 168–736 | window cross-fades P01 → P02 → P03, 12 s cycle, fade 400 ms ease (static = P01) | **P01**, P02, P03 |
| 2 | Tick list "Do you have…?" top-left (Machino) | `sk-ticks`: "Do you notice any of these?" + 5 symptoms with square boxes; item 1 ticked in `#E64600` | left column x 60–473, y 520–700 | the tick steps to items 2 and 4 in sync with #1; static = item 1 | — |
| 3 | Tilted neighbouring print cut by the viewport edge (Machino) | **P04** chart-room print, white 8 px mat, rotated **−4°**, right 60 px cut by the viewport | right column x 1000–1500 (cut at 1440), y 236–596 | `sp-parallax`, `--sp-par: 8%` on the print's img | **P04** |
| 4 | Giant light tagline that rises (ANS, 133 px, 1.2 s power4.out) | **h1 beside the photo**: "One morning, one pair of eyes." Figtree 300 **4.5rem** / 1.0 in 4 lines | left column x 60–473, y 196–484 | lines rise translateY(100 %) → 0 in overflow-clipped line spans, 1.2 s `cubic-bezier(.165,.84,.44,1)`, 80 ms apart, on load (theme CSS, motion mode only; not an `sp-reveal`) | — |
| 5 | Three figures in thin rings (ANS) | **Stats row** (plan hero_footer): 180 min · 1 doctor · 17:00 next day, hairline dividers | x 60–1380, y 780–880 | `sp-count` on each figure (1.2 s, no reveal) | — |
| 6 | Orange strip + hairline bar + centred logo + two outline pills with arrow; small news box (ANS, Machino) | `sk-strip` 32 px `#5A6A64`; `sk-bar` 80 px, 1 px hairline; links left, wordmark centre, pills "Book a first visit ↗" + "Symptom check" right; white notice box top of right column | strip y 0–32, bar y 32–112, notice x 1000–1380, y 160–216 | link/pill colour .3 s ease | — |

- Every image in the table (P01–P04) is listed in §6.
- "Adapt, don't copy" here means: no ANS/Machino photo, illustration, text or logo is reused; the **scene, framing, tick list, tilted print, rising tagline and ring figures are kept**.

---

## 3. Home page

### First-screen composition (1440×900)
**hero_composition = framed-window · hero_text = beside-photo · hero_footer = stats-row · hero_fingerprint = framed-window/beside-photo/stats-row**
- **framed-window, how**: the photo is never full-bleed. It sits inside `sk-window` in the centre column: outer box 413×568 (x 513–926, y 168–736), white mat padding 10 px, 2 px `#E9EEEB` border, radius 4, `box-shadow: 0 12px 24px rgba(20,24,22,.12)`. Inside, `figure` 389×544 (≈ 5:7), three stacked `img` (P01, P02, P03) in one grid cell, `object-fit: cover`, `object-position: 50% 45%`. The vertical tag `sk-tag` (white `#FFFFFF`, 28×96, at right 18 px / top 18 px inside the mat, Figtree 600 .6875rem caps, ls .2em, `writing-mode: vertical-rl`, ink) — desktop ≥ 1024 only. Under the frame (y 748), a caption in Figtree 500 .75rem `#676767` ls .12em caps: "FIRST-VISIT RECORD · ROOM 2".
- **beside-photo, how**: the text is in the **left column** (x 60–473), beside the window, never over any photo:
  - eyebrow (y 160): "EYE CLINIC · WRENFIELD · SINCE 2014", Figtree 600 .75rem caps ls .12em `#5A6A64`;
  - h1 (y 196–484): "One morning, / one pair / of eyes." Figtree **300 4.5rem / 1.0**, ls −.02em, `#141816` (each line a `<span class="sk-line">` for the load rise);
  - tick list `sk-ticks` (y 520–700): title "Do you notice any of these?" Figtree 600 .875rem; then 5 lines Nunito Sans 400 .9375rem / 1.9, each with a 14 px square box (1 px `#5A6A64`, r2) drawn as inline SVG; item 1's box has a `#E64600` tick SVG. Items = §0 symptoms 1–5.
  - line (y 712): "If one of these sounds familiar, a first visit is the right start." Nunito Sans .9375rem, then text link "How a first visit runs →" → /first-visit/.
- **Right column** (x 966–1380): notice box `sk-notice` (white, r0, padding 14 18, 1 px `#E9EEEB`, y 160–216): date-free label "NOTICE" in Figtree 600 .6875rem `#676767` + "First-visit mornings now include Fridays." underlined 1 px. Below, `sk-print` (Group `sp-parallax`, `--sp-par: 8%`): 500×360 (8 px white mat, 2 px `#E9EEEB`, shadow as frame), `rotate: -4deg`, left at x 1000, y 236, so ≈ 60 px of its right side is cut by the viewport (hero `overflow-x: clip`). P04 inside as `figure > img`. Below the print (y 640), three ruled lines (1 px `#E3EAE6`), Nunito Sans .875rem: "Booked 08:00 · Dr Ines Halvorsen" / "Quiet room 09:20 · drops" / "Result by 17:00 tomorrow".
- **stats-row, how** (`sk-stats`, y 780–880, x 60–1380): 1 px `#5A6A64` top hairline, 3 equal cells with 1 px `#E3EAE6` vertical dividers, padding 20 px 32 px. Each: figure Figtree 300 **3rem** tabular `#141816` + unit Figtree 400 1.125rem, then label Nunito Sans .875rem `#676767`:
  1. "**180** min" — "a first visit takes the whole morning, 08:00–11:00"
  2. "**1** doctor" — "from the first drop to the last question"
  3. "**17**:00" — "your written result, the next working day"
  - `sp-count` on each figure paragraph (no `sp-reveal`).
- **Saturated share**: `#E64600` tick + notice underline + wordmark dot ≈ 0.1 %; P01–P04 are high-key and pale. `#5A6A64` strip (1440×32 = 3.6 %) has HSV S 0.15 and is not counted. Target ≤ 4 %, hard cap 15 % (`check-first-screen.py`), plan cap 30 %.
- No table, no form, no search, no inputs. Exactly one menu. No cut-outs.
- **1280×800**: columns 360 wide; h1 4.25rem; window 360×500; stats row ends ≤ y 800 (reduce top padding to 32).
- **Mobile 390×844** (all normal flow, single column): strip (2 lines allowed, .6875rem) → bar 64 px (wordmark left, "Menu" button right; pills hidden, "Book" moves into the menu and to the window caption link) → eyebrow → h1 **2.75rem / 1.04** → horizontal chip "VISIT 01" (in flow, above the frame) → window full width 358×448 (mat 8 px) → tick list → stats row as 3 columns (figure 2rem, label .75rem). The notice box and tilted print are **hidden** below 782 px. **No vertical text, no absolutely positioned labels over text, no horizontal overflow.**

### Block order (strip + bar → triptych hero → the problem → what we see → how the morning runs → quiet-room parallax band → who reads it → case notes → fees → Field Notes → sheet curve → green footer)
| § | Block | Purpose (structure) | Layout & images | Copy |
|---|---|---|---|---|
| 0 | Strip + bar | first-visit days; single menu; two pills | — | 1 line, 5 links, 2 pills |
| 1 | Hero (KV, T1) | the case file: symptoms → the visit → the result | **P01** (+P02, P03 cycle), **P04** print | h1 6 words, ticks 5, 3 stats |
| 2 | "Eyes are rarely looked at slowly." (**problem**, narrative) | why a whole morning | White. 1026 box. Left: **P05** 1:1 480×480 r8; right 500: h2 Figtree 300 2.5rem + **3 paragraphs × 55–65 words** | ≈ 190 words |
| 3 | "What we see." (**problem detail**, T2) | 4 symptoms → links to /symptoms/ | Giant word over row 1. 4 rows (P06 1:1 bleed-left; P07 3:2 right; P08 + P09 double portrait left; P10 3:2 right) + safety line under the last row | 4 × 45 words |
| 4 | "How the morning runs." (**method**) | the 5-part first visit | **Mist `#E3EAE6` band**, padding 120. Top: h2 left + 40-word intro right. Then **P11** 3:2 full 1026 width r8 (still life of the visit kit). Then 4 prose chapters in a 2×2 text grid (no icons, no connectors): time label + h3 + 45 words; then the 17:00 result line full width. Pills "How a first visit runs ↗" | ≈ 230 words |
| 5 | Quiet-room band (parallax) | breathing space; the 25-minute wait | **Full-bleed** `sk-band sp-parallax` 1440×560, **P12**; caption line below | 18 words |
| 6 | "Who reads it." (**proof**, ANS About + T2 word) | who examines and writes the result | Giant word over **P13** (4:5, bleed-left, 729×912 cropped to 729×700); right 420: lead + 2 paragraphs + **3 ring roundels** (12 years · 3 doctors · 7 people) + 3 named lines (Ines, Tomas, Nadia: name, field, one sentence) + pill "Our clinicians ↗" | ≈ 140 words |
| 7 | "Case notes." (**proof**, stories) | 3 posts | 1026 box, 3 cards (no border, 1 px `#5A6A64` top rule like ANS cards, r0): **P14, P15, P16** 3:2 r8, category label, title Figtree 600 1.25rem, 20-word excerpt | 3 × 30 words |
| 8 | "Fees." (**proof / decision**) | the 6 prices | 1026 box; ANS "Price & Plan" title style (Figtree 300 4.25rem centred-left over 1 px hairline); the §0 table full width; notes line; pills "Book a first visit ↗" (filled) + "Fees & hours" (outline) | 6 rows + 30 words |
| 9 | "Field Notes." (newsletter) | 4 letters a year | Inside the sheet, mist panel r10 1026 wide, 2 columns: text left, newsletter slot right (§10). **No reveal.** | 35 words |
| 10 | Sheet end + footer (T3) | hours, address, links | rounded sheet bottom; gradient footer; **P17**; hours card | — |

Notes:
1. **§2 paragraphs** (left photo P05 = a patient waiting in a pale chair by a window):
   1. the eleven-minute appointment Ines left in 2014; drops, scans and talk squeezed;
   2. what gets missed when rushed: the question you did not ask, the history that explains the symptom;
   3. so here: one doctor, one morning, the result in writing.
2. **§3 rows** (each pill → /symptoms/#anchor):
   - 01 "Blurred or changing sight" — P06 (Lukas at the phoropter with a patient) 1:1 620×620 bleeding to the left edge.
   - 02 "Dry, tired, gritty eyes" — P07 (Dr Tomas examining tear film) 3:2 620×413 inset right.
   - 03 "Glare and halos at night" — P08 + P09 two 4:5 302×378, gap 16, left.
   - 04 "Floaters, flashes or a shadow" — P10 3:2 right.
   - Under row 04: the §0 safety line in Nunito Sans .875rem `#676767` with a 3 px `#E64600` left rule (the only other signal use).
   - Motion: each text column `sp-reveal sp-reveal--up`; photos static.
3. **§4 chapters** (2×2, gap 48 / 64): "08:00 Before the drops" · "08:50 Imaging" · "09:20 The quiet room" · "09:50 At the slit lamp"; then one full-width line under a 1 px `#5A6A64` rule: "**Next working day, 17:00** — the written result, by email or post." Time labels Figtree 600 .875rem `#5A6A64`; h3 Figtree 700 1.375rem. `sp-stagger` on the grid, `sp-reveal--up` per chapter.
4. **§5 band**: Group `sk-band alignfull sp-parallax`, `--sp-par: 10%` (mobile 6 %), P12 as `figure > img`, `object-position: 50% 50%`. **Nothing on the photo.** Caption below in the 1026 box, Nunito Sans .875rem `#676767`: "The quiet room: 25 minutes, low light, tea and water, while the drops open your pupils."
5. **§6**: P13 = Dr Ines reading OCT images with a patient beside her (screen content blurred, no text). Ring roundels `sp-count`: "**12** years on Orchard Lane" · "**3** doctors" · "**7** people". Named lines are text rows with 1 px `#E3EAE6` rules, no portraits (no team grid).
6. **§7 cards**: `sp-stagger` + `sp-reveal--up`. "All case notes →" → /case-notes/.
7. **§8 table**: **no reveal**; see §8 responsive rules.

Counts:
- **Home photos**: P01–P17 = **17 unique** (P02, P03 appear only in motion mode; **15 visible in `?sp-static`** ≥ 8 ✔). No repeats on the page.
- **Home words**: hero ≈ 70 + §2 190 + §3 190 + §4 230 + §5 18 + §6 140 + §7 90 + §8 40 + §9 35 → **≈ 1,000 English words** (≥ 250 ✔); **3 narrative paragraphs ≥ 55 words** in §2 ✔.

### Comparison with the most recent themes (must not match)
| Theme | Home order |
|---|---|
| Ukifune Hotel | heavy-rule masthead + strip → full-bleed photo, title below, timeline → logbook + 3 paragraphs → 3×2 label-on-photo tiles with mosaic → day ledger on pale band → parallax river band → rates + facts → news lines → slate letter → 3 px footer |
| Tejun Check | hero → opening → why → checks → roles → notes → terms → questions → band → close |
| Keisan Actuaries | hero (frosted shelf) → lede → brief → advise → figures → room → fees → team → request |
| Tanmono Fabrics | hero window → counter → cutting → mosaic table → who → prices → journal → letter |
| **Shikai Eye Clinic** | **strip + hairline bar with twin pills → three-column case-file hero (tick list + framed window with vertical tag + tilted edge print) with stats row → problem narrative (1:1 photo + 3 paragraphs) → giant-word symptom rows with alternating ratios → mist-band morning in 4 prose chapters + still life → full-bleed quiet-room parallax → giant-word proof with ring roundels → 3 case notes → fees table → Field Notes panel → rounded sheet over green gradient footer with circle-mark hours** |

Why it differs:
- **Ukifune**: no ink-rule masthead, no full-bleed hero, no timeline, no tile grid or mosaic, no day ledger; our hero is a three-column framed composition and our method is prose chapters on a mist band.
- **Tanmono** also has a "window" hero, but as a single photo window; ours is a **three-column case file** (tick list + matted frame with vertical tag + tilted edge print) with a stats foot, and Tanmono has no giant-word rows, ring roundels or sheet-over-gradient footer.
- **Tejun / Keisan**: no frosted shelf, no figures strip as a section, no team block, no dark band; our structure is problem → method → proof with the proof carried by a giant word and rings.
- Not used: tile grid, mosaic, dark band opener, vertical timeline, six-step grid, four-person team grid.

---

## 4. Inner pages (11 pages + Case Notes + 3 posts)
Every inner page: strip + bar · `sk-pagehead` (T1 mini triptych for the 6 pages in T1; the others get h1 + intro + one framed photo without a tilted print) · body · sheet end + footer (T3) · giant word on the first h2 (T2) · mobile stacks in flow.

| Page (slug) | Core content (key points) | Images (head; body) | Signatures |
|---|---|---|---|
| About (`about`) | 2014: why Ines left the eleven-minute appointment; the name "Shikai" (field of view); what a morning here protects (3 paragraphs); **daily routine** (§0); ring roundels; 3 T2 rows: "One doctor", "Written results", "Step-free and quiet" | head **P17** (frame); rows P05, P11, P18 | T1, T2, T3 |
| Symptoms (`symptoms`, **problem core**) | 6 T2 rows (one per §0 symptom, anchors), each: what people notice, what we examine, which test, ≈ 70 words, pill → /book/; safety line at top and bottom | head **P10** + print P08; rows P06, P07, P09, P14, P16, P17 | T1, T2, T3 |
| First Visit (`first-visit`, **method core**) | the §0 morning as 5 T2 rows with times as numerals ("08:00" instead of "01"), ≈ 80 words each; what to bring; no driving; children's visits (90 min, Amara + Nadia) | head **P11** + print P12; rows P01, P03, P02, P13, P15 | T1, T2, T3 |
| Tests & Care (`tests`) | 5 T2 rows: Refraction, Pressure, OCT scan, Visual field, Slit lamp and dilated exam: what it is, how long, does it hurt (honest), its fee from §0 | head **P03**; rows P06, P07, P10, P12, P01 | T2, T3 |
| Clinicians (`clinicians`, people) | the 7 people of §0 as ruled rows (name Figtree 600 1.5rem, role caps, 40 words); 3 doctors' rows carry a 4:5 240×300 photo at the right (Ines P13, Tomas P07, Nadia P17), others text only; no grid | head **P04** frame + print P15; rows P13, P07, P17 | T1, T2, T3 |
| Fees & Hours (`fees`) | the full §0 table (full width), what is included, insurance receipts, cancellation (`#terms`), the hours card full size | head **P05** | T1, T3 (+hours card) |
| Book a First Visit (`book`, **booking**) | the 4 booking steps as T2 prose rows (numerals 01–04, no photos); what to tell us; **contact form slot** (§10) + mailto fallback to `visits@`; compact fee table; hours card | head **P15** | T2, T3 (+hours card) |
| Access (`access`) | address, 6 min from Wrenfield Central north exit, bus 14, step-free lift, **no driving after drops** (taxi rank), a simple 1 px line map SVG (our own: station, Orchard Lane, clinic); hours card | head **P18** + print P05 | T1, T3 (+hours card) |
| FAQ (`faq`) | 10 Q&As as 1 px-ruled `details` rows with a +/− SVG: Why three hours? · Will the drops sting? · Can I drive home? (no) · Do I need a referral? · Can I bring someone? · Children · Contact lenses on the day · Results by email or post · Insurance · Cancellation; hours card | head **P02** | T2 word, T3 (+hours card) |
| Contact (`contact`) | desk hours, `hello@`, phone placeholder, address, **contact form slot** (§10) | head **P09** | T3 |
| Field Notes (`newsletter`) | standalone subscribe page (§10): what each letter holds (one case note, one test explained, closing dates), four a year, the slot on a mist panel; link to Case Notes | head **P16** | T2 word, T3 |
| Case Notes (`case-notes`, role posts, empty content) | posts as T2-style rows (3:2 photo alternating sides, tiny date, bold title, excerpt, pill) | featured images | T2 |
| Posts (3) | §0 stories; categories and tags as listed; ≈ 320 words each; featured image only | P14 / P15 / P16 | T2 word |

- **Clinicians head**: framed window **P04**, tilted print **P15**; body rows P13, P07, P17 → no repeat on the page.
- **Uniqueness per page**: First Visit uses head P11, print P12, rows P01, P03, P02, P13, P15 (7 unique). Symptoms: P10, P08, P06, P07, P09, P14, P16, P17 (8 unique).
- **Signature coverage**: T1 on Symptoms, First Visit, Clinicians, Fees & Hours, Access, About (6). T2 rows on Symptoms, First Visit, Tests, About, Book, Case Notes (6). T3 on all pages; hours card body on 4. ✔ ≥ 4 each.
- **Demo `screens`**: home → home; about → about; news → case-notes; article → "Halos on the ring road"; category → "Case notes"; tag → "glaucoma"; newsletter → field-notes page (`newsletter` slug, standalone); contact → contact.
- **Menus**: top menu = Symptoms · First Visit · Clinicians · Fees & Hours · Access (bar left). Pills: "Book a first visit ↗" → /book/, "Symptom check" → /symptoms/. About, Tests & Care, FAQ, Contact, Field Notes, Case Notes in the footer nav.

---

## 5. Colour and type

### Colour (reference codes; one accent replaced, reasons below)
| Token (theme.json slug) | Hex | Share (page / first screen) | Source |
|---|---|---|---|
| `base` | #FCFAFA | ≈ 60 % / ≈ 62 % | RT(a) ANS ground #FCFAFA (exact) |
| `ink` | #141816 | ≈ 2 % text | RT(a) ANS text #0D0D0D, +4 % L, faint green cast (within ±5 %) |
| `grey` | #676767 | < 1 %: numerals, labels, captions (5.6:1 on base) | RT(a) ANS grey #676767 (exact) |
| `main` | #5A6A64 | ≈ 5 % / ≈ 5 %: strip, giant words, pills, hairlines, rings, footer gradient end | row Aonibi; **replaces ANS accent #FF4E00 in its role** |
| `main-deep` | #46544F | footer gradient start (≈ 8 % of page, below the fold) | Machino footer gradient #3B7552 → #55805A, desaturated to Aonibi |
| `night` | #2F3A36 | hours card header row | Machino dark header row, in Aonibi |
| `mist` | #E3EAE6 | ≈ 7 % / < 1 %: §4 band, Field Notes panel, dividers | RT(a) Machino pale green panel → tokens "mist" |
| `paper` | #EEF2EF | hours card body | Machino light #FBFAF3 green-shifted (no cream) |
| `frame` | #E9EEEB | mats' hairline, notice border | RT(d) ours |
| `signal` | #E64600 | < 0.5 %: the tick, the wordmark dot, the safety-line rule, notice underline | RT(a) ANS #FF4E00, −5 % L |
| photographs | — | ≈ 25 % / ≈ 30 % | high-key (§6) |

- **Why the accent changed**: ANS uses a full-saturation orange for the strip, pills and 9rem words. On an eye clinic, a large orange word field reads as a warning colour, and the row fixes a quiet Aonibi green-grey (palette_family green; note "quiet palette"). So `#5A6A64` takes **exactly ANS's accent roles** (strip, pills, giant words, hairlines, rings), and ANS's orange survives only as a tiny signal (−5 % L), like a single red tick on a case form. Machino's saturated greens (S 0.48) would raise the first-screen share and pair with its cream paper, which we do not use.
- Not beige or cream; not Ukifune's slate or Tanmono's palette.
- **First-screen saturated share: target ≤ 4 %, hard cap 15 %** (ANS ≈ 5 %, Machino ≈ 3 %, RT(a)).
- **Contrast**: ink on base 17.9:1; grey on base 5.6:1; white on main 5.6:1; white on main-deep 7.9:1; night on paper 11:1; main on base 5.4:1 (giant words and pills pass AA).

### Type (font_direction **sans**: Latin sans for headings and body + Noto Sans TC / JP (gothic))
- **Loading**: only via theme.json `fontFamilies` + `fontFace` (editor = front end). woff2 in `assets/fonts/`, OFL, each in theme-meta `fonts[].files` with `licenseFile`; family names in readme.txt. style.css uses `:lang(` → copy `shared/inc/editor-lang.php` to `inc/editor-lang.php`, `require_once` in functions.php.
- **Families**:
  - `figtree`: Figtree 300, 500, 600, 700 (Latin, Latin-ext). Display, h1–h3, numerals, pills, labels, wordmark. (ANS's Neue Haas-style grotesque, RT(b).)
  - `nunito-sans`: Nunito Sans 400, 400 italic, 600 (Latin, Latin-ext). Body, lists, table, forms, captions.
  - `noto-sans-tc`: Noto Sans TC 400, 700, zh-TW subset of every zh-TW demo string (Hokuto / Hada substitute method; the broken subset script is not used).
  - `noto-sans-jp`: Noto Sans JP 400, 700, ja subset, same method.
- **Stacks**:
  - Latin display: `Figtree, "Helvetica Neue", Arial, sans-serif`.
  - Latin body: `"Nunito Sans", "Helvetica Neue", Arial, sans-serif`.
  - `:root:lang(zh-TW)` display: `Figtree, "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`; body: `"Nunito Sans", "PingFang TC", "Microsoft JhengHei", sans-serif` (no bundled TC/JP family in body, per the repo contract).
  - `:root:lang(ja)` display: `Figtree, "Noto Sans JP", "Hiragino Sans", "Hiragino Kaku Gothic ProN", "Yu Gothic", sans-serif`; body: `"Nunito Sans", "Hiragino Sans", "Hiragino Kaku Gothic ProN", "Yu Gothic", sans-serif`.
  - Never a Mincho (serif CJK) face anywhere.
- **CJK rules**: headings weight 500–700 (never 300); sizes ≈ ×0.75 of Latin (hero h1 ≥ 3.25rem, giant word 5rem); body line-height **1.85**, ls .04em; caps labels tracking ≤ .06em. **fr / de**: `hyphens: auto` on body, h2, h3; h1 `manual`; the giant words get `overflow-wrap: anywhere` fallback and must fit at 1280 (shorten in the dictionary if needed).

| Role | Font / weight | Desktop → mobile | Line-height | Tracking | Source |
|---|---|---|---|---|---|
| giant section word | Figtree 300 | **7.5rem (120 px)** → 3.25rem | .95 | −.03em | RT(b) ANS ~9rem section words |
| hero h1 | Figtree 300 | **4.5rem** → 2.75rem | 1.0 | −.02em | RT(b) "Ours" 4.5–6rem; row ≥ 4.25rem |
| inner h1 / fees title | Figtree 300 | **4.25rem** → 2.5rem | 1.05 | −.015em | |
| h2 | Figtree 300 | 2.5rem → 1.875rem | 1.3 | −.01em | |
| row lead (h3) | Figtree 700 | **1.75rem (28 px)** → 1.375rem | **1.56** | 0 | RT(b) ANS H3 28 px / 700 / 1.56 |
| card title | Figtree 600 | 1.25rem | 1.45 | 0 | RT(b) ANS plan titles 22.5 px |
| stats figure | Figtree 300 tabular | 3rem → 2rem | 1 | −.01em | |
| ring figure | Figtree 300 | 2.25rem | 1 | 0 | ANS roundels |
| numeral 01 / labels | Figtree 500–600 caps | .6875–.75rem | 1.2 | .12em | RT(b) labels 11.5 px |
| nav | Figtree 500 | .875rem | 1 | .02em | |
| pill / button | Figtree 600 | **1rem** (bar pills .875rem) | 1 | .02em | RT(b) ANS buttons 16 px, pill r22 |
| body | Nunito Sans 400 | **1rem (16 px)** | **1.75** | .01em | RT(b) "Ours" body 1rem / 1.75 |
| small / caption | Nunito Sans 400 | .875rem | 1.6 | 0 | |
| table | Nunito Sans 400 / price 600 tabular | 1rem | 1.6 | 0 | |
- **theme.json fontSizes**: `x-small` .75rem · `small` .875rem · `medium` 1rem · `large` 1.375rem · `x-large` clamp(1.875rem, 1.4rem + 1.2vw, 2.5rem) · `xx-large` clamp(2.5rem, 1.2rem + 3.6vw, **4.25rem**) · `huge` clamp(2.75rem, 1.1rem + 4.4vw, **4.5rem**) · `giant` clamp(3.25rem, 0.6rem + 7.4vw, **7.5rem**).
- **Spacing (RT(c))**: wide box 1320 (hero, stats, footer: x 60–1380); content box **1026** (rows, table, cards; ANS x 207); section padding **120 px** desktop / 64 px mobile (ANS 60–100, Machino row gap 60 → ours 120 / row gap 96); row gap **96 px**; card gap **24 px** (ANS).
- **Radius / borders / shadow (RT(d))**: photos **r8**; bleed photos r0 on the bleeding side, r8 on the inner side; frames/mats **r4**; cards r0 with 1 px `main` top rule; panels **r10**; pills **r999**, 1 px `main` border; sheet bottom **72 px**; shadows only on frames, prints and the sheet.
- **Buttons**: outline pill (default): transparent, 1 px `main`, `main` text, hover fill `main` + white text, .3 s ease. Filled pill (one per section max): `main` background, white text, hover `main-deep`. Outbound arrow SVG 12 px on pills that leave the section.

---

## 6. Photos (18, Grok, one at a time; read every one; redo any with text, logos, readable screens, eye charts with letters, bad hands or faces, or a style drift)
**Imagery row (stage-a): `IMAGERY: photo` → real-photography STYLE.** ANS's high-key studio photographs (pale grounds, soft window light, shallow depth of field, calm people and still lifes, RT(e)); Machino's body photographs are documentary clinic scenes. Machino's hero illustration is **not** reproduced or imitated. Generate with `IMAGE_STYLE="<STYLE>" scripts/grok-image.sh out.webp "<subject>"`. Each file ≤ 300 KB webp, ≤ 2000 px. 0 cut-outs.

**STYLE** (one string for the whole theme):
`High-key documentary photograph in a small modern eye clinic in an internationally neutral town, pale white and soft green-grey rooms, soft diffused window light from the side, bright airy exposure with gentle shadows, shallow depth of field, calm unhurried moment, clinicians in plain pale scrubs or white coats without badges, patients in plain muted clothing, diverse international adults and children, clean uncluttered surfaces, matte pale grey-green and white ophthalmic equipment without brand marks, natural skin tones, 50mm eye-level framing, generous negative space, no Japanese elements, no text, no letters, no numbers, no eye chart letters, no logos, no readable screens, photorealistic, subtle fine grain`

| # | Subject / composition | Ratio / size | Used on (page § block) |
|---|---|---|---|
| **P01** ★ | **KV**: pale exam room; **a clinician (woman, 50s, grey hair tied back, Dr Ines) steadies a slit lamp with one hand on the joystick while a patient (man, 40s) rests his chin on the chin brace and forehead on the band**; window light from the left; both faces in soft profile; the lamp's slim beam visible; subject centred, safe for a 5:7 crop | 4:5, 1600×2000 | Home §1 window (static frame); First Visit row; Tests row |
| **P02** ★ | the quiet room: a woman (30s) sits back in a pale armchair, eyes closed, a cup of tea on a side table, low soft light through a linen blind | 4:5, 1600×2000 | Home §1 window (cycle); First Visit row; FAQ head |
| **P03** ★ | imaging: a technician (Sofia, 30s) guides a patient to the eyepiece of a pale OCT machine; the monitor turned away; bright room | 4:5, 1600×2000 | Home §1 window (cycle); First Visit row; Tests head |
| **P04** ★ | the chart room: a desk by a tall window, paper charts in plain folders, a clinician's hands writing a result with a pen, reading glasses on the desk, no readable text | 4:3, 1600×1200 | Home §1 tilted print (parallax); Clinicians head frame |
| **P05** ★ | a patient (older woman, 70s) waits in a pale chair by a window, coat on her lap, looking out calmly | 1:1, 1400×1400 | Home §2; Fees head; Access print; About row |
| **P06** ★ | refraction: an optometrist (Lukas, 30s, man) adjusts a pale phoropter in front of a young woman's face, close, soft light | 1:1, 1400×1400 | Home §3 row 01; Symptoms row; Tests row |
| **P07** ★ | dry eye: Dr Tomas (40s, man) holds a lower eyelid gently while looking through a slit lamp at a patient's eye, close crop on hands and eye | 3:2, 1800×1200 | Home §3 row 02; Symptoms row; Tests row; Clinicians row (Tomas) |
| **P08** ★ | glare: a woman (40s) at an evening window raises a hand to shade her eyes from a warm lamp, soft bokeh | 4:5, 1200×1500 | Home §3 row 03 (double, left); Symptoms head print |
| **P09** ★ | halos: a man (60s) in glasses stands outside at blue dusk, soft round street-light bokeh behind him, no signs | 4:5, 1200×1500 | Home §3 row 03 (double, right); Symptoms row; Contact head |
| **P10** ★ | floaters: a young man looks up at a pale overcast sky through a big clinic window, hand near his eye | 3:2, 1800×1200 | Home §3 row 04; Symptoms head frame; Tests row |
| **P11** ★ | still life of the visit: on a pale table, an open trial-lens case, a small unlabelled bottle of drops, a folded white tissue, a glass of water, a pair of glasses; ANS-like composition, top-down at 45° | 3:2, 1800×1200 | Home §4; First Visit head frame; About row |
| **P12** ★ | the quiet room wide: a long pale room with three armchairs, linen blinds half down, a water jug, one patient resting; generous space | 2:1, 2000×1000 | Home §5 parallax band; First Visit head print; Tests row |
| **P13** ★ | Dr Ines sits beside a patient (woman, 50s) at a desk, both looking at retinal images on a monitor seen from an angle (blurred, unreadable), the doctor pointing with a pen | 4:5, 1600×2000 | Home §6; Clinicians row (Ines); First Visit row |
| **P14** ★ | a night-shift driver (man, 30s, plain jacket) sits in the clinic's waiting area holding his glasses, morning light | 3:2, 1800×1200 | Home §7 card; post 1 featured; Symptoms row |
| **P15** ★ | a doctor and a patient talking face to face across a small round table, notes between them, both relaxed, bright room | 3:2, 1800×1200 | Home §7 card; post 2 featured; Book head; Clinicians print; First Visit row |
| **P16** ★ | two sisters (40s and 50s) sit side by side in the waiting area, one with her hand on the other's arm, calm | 3:2, 1800×1200 | Home §7 card; post 3 featured; Field Notes head; Symptoms row |
| **P17** ★ | children's check: Dr Nadia (30s) kneels at a child's height (girl, 7) holding a small occluder paddle, the child smiling, a parent behind | 4:3, 1600×1200 | Home footer (276×208); About head; Symptoms row; Clinicians row (Nadia) |
| P18 | the clinic entrance on the 2nd floor: a pale corridor, a glass door with a frosted band (no lettering), a bench and a plant | 3:2, 1800×1200 | Access head; About row |

- ★ = used on the home page (**17: P01–P17**; 15 visible in static, ≥ 8 ✔). **Total 18 unique** (12–18 ✔). No repeats within any page (§4 checked).

---

## 7. Motion and scroll (sp-scroll; effects picked from stage-a's "scroll effect candidates")
Copy `pipeline/assets/sp-scroll/` unchanged to `assets/`; JS in head, not deferred; CSS also as editor style. Only `sp-*` classes; no scroll listeners, GSAP, AOS, Lenis or jQuery.

| # | Effect | sp-* class | Where | Reference (site · trigger · time · easing) | Ours |
|---|---|---|---|---|---|
| 1 | Block rise-in | `sp-reveal sp-reveal--up` (+ `sp-stagger` on lists) | giant words, §2 text, §3 row text columns, §4 chapters (stagger), §6 text, §7 cards (stagger), §8 title; inner pages' giant words and row text | ans-skin.com · GSAP ScrollTrigger at top 80 % · **1.2 s** · power4.out, y 100 px | `--sp-dist: 30px` (≤ 30 cap); `--sp-dur: 1.2s`; `--sp-ease: cubic-bezier(.165,.84,.44,1)` set on `:root` |
| 2 | Figures count | `sp-count` (no `sp-reveal` in the hero) | hero stats row (3), §6 ring roundels (3), About roundels | ans-skin.com · on enter · 1.2 s · power4.out | built-in 1.2 s easeOutCubic |
| 3 | Parallax (required) | `sp-parallax` | §7.1 | ans-skin.com section title scrub (scrub .5, linear) | see 7.1 |

- **Theme CSS motions** (not sp-*; all inside `@media (prefers-reduced-motion: no-preference)` and selectors starting `html.sp-js:not(.sp-no-motion)`; final state under `?sp-static`, no-JS, editor):
  - **Hero h1 line rise** (ANS tagline): each `.sk-line` has `display:block; overflow:clip` and an inner span animated `translateY(100%) → 0`, 1.2 s `cubic-bezier(.165,.84,.44,1)`, delays 0 / 80 / 160 / 240 ms, on load (keyframes, not an observer).
  - **Window cycle** (Machino frame swap): P01/P02/P03 stacked; keyframes on a **12 s** cycle, each image holds 3.6 s, **400 ms ease** opacity cross-fade; the tick SVG in `sk-ticks` items 1, 2, 4 uses the same cycle (opacity only). Static: P01 + tick on item 1.
  - Pill / link colour .3 s ease.
- **Not on**: the hero (except the two CSS motions above), the bar and strip, the fee table, forms, FAQ `details`, legal text. Not used: ANS page-ground colour change (used by another theme), sp-marquee, wipe, zoom, mask.

### 7.1 Parallax (required)
| Where | Structure | Moving layer | Foreground | `--sp-par` desktop / mobile | Reference motion |
|---|---|---|---|---|---|
| **Hero tilted print** | Group `sk-print sp-parallax` (rotated −4°) > `figure > img` | **P04** | none inside; h1, list and window are in other columns | **8 % / —** (hidden < 782) | ANS scrubbed section title (scrub .5): the print drifts slower than the page, like Machino's loose prints |
| **Quiet-room band** (home §5, primary full-width) | Group `sk-band alignfull sp-parallax` > `figure > img` | **P12** | none on the photo; caption is a sibling below | **10 % / 6 %** | same scrub-linked drift, linear |
| Inner page heads | `sk-pagehead__frame sp-parallax` > `figure > img` | each head frame photo | none (h1 in the other column) | 6 % / 4 % | same |

- Parallax stays on mobile (band and page heads). Reduced motion, `?sp-static`, editor: no movement.
- **Acceptance**: `check-parallax.mjs` desktop + mobile: Δ ≥ 6 px, 0 under reduced motion; ≥ 3 reveals hidden before entry and final after; nothing transparent at the bottom. `.sp-reveal` count ≤ 60 % of home blocks and 0 in the hero.

---

## 8. Responsive rules (hard)
- **390 px first screen**: strip → 64 px bar with "Menu" → eyebrow → h1 2.75rem → horizontal "VISIT 01" chip in flow → window 358 wide → tick list → 3-cell stats. **No vertical text (`writing-mode` only ≥ 1024), no absolutely positioned labels over text, no horizontal overflow** (hero `overflow-x: clip`; notice and tilted print hidden < 782).
- **782–1023**: hero becomes 2 columns (text left, window right); tick list spans below; print hidden; stats row stays 3 cells.
- **Fee table ≥ 782 px**: `width: 100%` of the 1026 box, `table-layout: fixed`; price column `white-space: nowrap; text-align: right; width: 8rem`, never clipped (check at 800 and 1280); `figure.wp-block-table { overflow: visible }`. Head row on `mist`, 1 px `main` top rule, 1 px `#E3EAE6` row rules.
- **< 782 px, every table stacks** (fees, hours card): each row becomes a block, item on line 1, price on line 2 right-aligned nowrap; column labels are visible `<span class="sk-cell-label">` in the markup (no CSS `content:`). Hours card on mobile: one block per period, days as a 7-cell row of marks with the day initials above (still a grid of short cells, width ≥ 40 px each, no overflow).
- **T2 rows** < 782: photo first full width (bleed photos become full 390 width r0), then numeral, lead, copy, pill. Giant word 3.25rem, no overlap.
- **§4 chapters**: 2×2 → 1 column. **§7 cards**: 3 → 2 → 1. **§9** stacks with the form below.
- **Footer**: 3 columns → 1; hours card full width; sheet radius 40 px on mobile.
- **Bar**: 1024–1279: nav gap 20 px, pills keep text; 782–1023: nav moves into Menu, pills remain; < 782: only wordmark + Menu.
- One top menu only.

---

## 9. Similarity to the reference (target ≈ 80 %; numbers from reference-tokens.md)
| Dimension | Reference value (token) | Shikai value |
|---|---|---|
| Ground | ANS #FCFAFA ≈ 55 % (RT(a)) | #FCFAFA ≈ 60 % |
| Text / grey | #0D0D0D / #676767 (RT(a)) | #141816 (+4 % L) / #676767 |
| Accent role | ANS #FF4E00: strip, pills, giant words ≈ 5 % FS (RT(a)) | #5A6A64 in the same roles ≈ 5 % FS; #E64600 tick only |
| Footer | Machino gradient #3B7552 → #55805A, ≈ 12 % of page (RT(a)) | gradient #46544F → #5A6A64, ≈ 12 % |
| First-screen saturation | ANS ≈ 5 %, Machino ≈ 3 % (RT(a)) | ≤ 4 % target, cap 15 % |
| Display face / weight | grotesque, hero 133 px w500; section words ~9rem w500 (RT(b)) | Figtree; hero 72 px w300 (beside-photo column); giant words 120 px w300 |
| Lead | 28 px / 700 / lh 1.56 (RT(b)) | 28 px / 700 / 1.56 |
| Body | gothic 14 px / 1.5 (ANS); 16.4 px / 2.2 (Machino) (RT(b)) | Nunito Sans 16 px / 1.75 |
| Labels / buttons | 11.5 px; buttons 16 px, pill r22 (RT(b)) | 11–12 px caps .12em; 16 px, r999 (44 px tall) |
| Header | strip 39 px + bar 80 px, 1 px hairline, centred logo, 2 outline pills (RT(c), RT(f)) | strip 32 + bar 80, 1 px hairline, centred wordmark, 2 outline pills with arrow |
| Content column | 1026 px from x 207 (RT(c)) | 1026 px from x 207 |
| Section padding | 60–100 px (RT(c)) | 120 px (64 mobile) |
| Card gap | 24 px (RT(c)) | 24 px |
| Photo radius | 0 or 8–10 px (RT(d)) | 8 px (bleed side 0) |
| Cards | r10, 1 px accent top rule (RT(d)) | r0 cards with 1 px main top rule; panels r10 |
| Frame | 4 px wood border + 12 px soft shadow (Machino, RT(d)) | 10 px white mat + 2 px #E9EEEB + 0 12px 24px shadow, r4 |
| Sheet | bottom corners ~80 px over the footer (RT(d)) | 72 px + 0 24px 48px shadow |
| Imagery | high-key studio photos, 1:1, 2:1, tall panels; edge-bleed left, inset right; no masks (RT(e)) | high-key documentary photos; 1:1 bleed-left, 3:2 inset right, double 4:5, 2:1 band; no masks, no cut-outs |
| Hero | two photo panels + giant tagline (ANS); framed print + tick list + tilted prints (Machino) (RT(f)) | plan framed-window: tick list + framed window + tilted print + stats row |
| Decoration | hairlines, ring roundels 127 px, numerals 01, outline pills with arrow, vertical tag, check boxes, hours grid with ○ (RT(f)) | all of these, same sizes (rings 128 px, tag 28×96) |
| Reveal | opacity 0, y 100 px, 1.2 s power4.out (RT(g)) | sp-reveal--up 30 px, 1.2 s cubic-bezier(.165,.84,.44,1) |
| Tagline | y 110 % → −5 %, 1.2 s power4.out (RT(g)) | h1 lines 100 % → 0, 1.2 s same curve |
| Figures | counted in rings (RT(g)) | sp-count 1.2 s |
| Scrub | section title scrub .5 (RT(g)) | sp-parallax 8–10 % |
| Frame swap | Machino frame changes with the tick (RT(f)) | 12 s cycle, 400 ms ease |
| Smooth scroll / page transitions | Lenis + Barba (Machino) | not used (no scroll libraries) |

Our own content: every photograph, all copy, the wordmark, icons and map. No ANS or Machino images, illustrations, text, logos or product names.

---

## 10. Forms (form contract v1: `steps/form-contract-v1` exists)
Read `pipeline/assets/forms/README.md`. Copy `shippress-forms.php` unchanged to `inc/`, the CSS and editor JS unchanged to `assets/`; `require` it in functions.php. Patterns stay literal block markup with a small PHP island for `shippress_form_slot`. **No form on the home first screen. No `sp-reveal` on any form or its wrapper.**

- **Book a First Visit (`book`, booking)**: section "Ask for a morning", 640 px column on `base`, under a 1 px `main` rule. `shippress_form_slot( kind: contact, fallback: … )`.
  - Fallback (buffered literal markup): outline pill "**Email the front desk**" (`wp-element-button`, `mailto:visits@shikai-clinic.example?subject=<forms_book_subject>`) + sentence: "Opens your email app. Tell us which mornings suit you, who the visit is for (adult or child), and the symptom that brings you." Never link to /book/ or /contact/.
  - Recommended CF7 fields (readme only; the theme does not create them), visible labels: name* · email* · phone · who is the visit for (select: Adult / Child 4–12)* · preferred mornings (checkboxes Mon / Tue / Thu / Fri)* · main symptom (select: the 6 §0 symptoms + "Something else")* · glasses or contact lenses (radio Yes / No) · message (textarea) · consent* ("Shikai Eye Clinic may reply to me about this request") · submit "Ask for a morning".
- **Contact (`contact`)**: same slot, kind contact. Fallback pill "**Email us**" → `mailto:hello@shikai-clinic.example?subject=<forms_contact_subject>` + one-line note. Fields: name*, email*, subject, message*, consent*.
- **Field Notes (`newsletter`)**: standalone page; form panel on `mist` r10, padding 56. Slot `shippress_form_slot( kind: newsletter, email: hello@shikai-clinic.example, label: forms_email, submit: forms_subscribe, notice: forms_mail_notice, subject: forms_mail_subject )`. Fields: email* (required, `type=email`), submit, visible notice.
- **Home §9**: the same newsletter slot on the mist panel (light tokens). **Footer**: link only, no form.
- **Plugin order** (shared helper): newsletter MailPoet (explicit id) → MC4WP; CF7 / WPForms only with an explicit dedicated newsletter id. Contact CF7 → WPForms. Without plugins: required email field + submit (native mailto POST with the entered address) + the visible notice; never claim success.
- **Tokens** (style.css → theme.json presets):
  - **Light** (base and mist grounds: Book, Contact, Field Notes, home §9): `--sp-form-accent: var(--wp--preset--color--main)` #5A6A64; `--sp-form-on-accent: #FFFFFF`; `--sp-form-radius: 8px` (inputs; submit r999 via the plugin-scoped rule); `--sp-form-focus: var(--wp--preset--color--signal)` #E64600 (2 px outline, offset 2); `--sp-form-surface: #FFFFFF`; `--sp-form-text: #141816`. Inputs 1 px `#B9C4BF` border, 48 px high, Nunito Sans 1rem; hover border `main`. Labels Figtree 600 .8125rem `ink`. Submit filled `main`, white, Figtree 600 1rem, 48 px, hover `main-deep`. Checkbox/radio `accent-color: #5A6A64`. Error: text and border `#B3261E`, message below the field. Success: panel `#EEF2EF`, 3 px `main` left rule, ink text.
  - **Dark** (`.sk-dark`, used if a form ever sits on the footer gradient or `night`): surface `#3E4A46`, text `#FFFFFF`, accent `#FFFFFF`, on-accent `#2F3A36`, focus `#FF8A57`, borders rgba(255,255,255,.55), labels `#E3EAE6`, error `#FFC4BC`, success `#D7EBDD`. Tested even though the home uses light tokens.
  - States styled: input, textarea, select, checkbox/radio, label, submit, focus-visible, disabled, error, success. Scoped to CF7, WPForms, MailPoet, MC4WP (plus Jetpack / `.wp-block-form`) and `.sp-newsletter-fallback`; no global selectors.
- **i18n semantic keys** in `inc/i18n/en.php` (extract with `L10N_SEMANTIC=1`; five locales en / zh-TW / ja / fr / de as local rewrites; translate dynamic block attributes too):
  | Key | English |
  |---|---|
  | `forms_email` | "Email address" |
  | `forms_subscribe` | "Send me Field Notes" |
  | `forms_mail_notice` | "This opens your email app. Send the message to subscribe; you are not subscribed yet." |
  | `forms_mail_subject` | "Subscribe to Field Notes" |
  | `forms_contact_subject` | "A question for Shikai Eye Clinic" |
  | `forms_book_subject` | "First-visit morning: booking request" |
  | `contact_email` | "Email us" |
  | `book_email` | "Email the front desk" |
  | `forms_contact_note` | contact fallback sentence |
  | `forms_book_note` | booking fallback sentence above |
- **Validation**: `form-runtime-check.php` in five locales without plugins; `repo-gates.sh forms`; a real CF7 check at 390 px and desktop on light (Book, Contact, Field Notes) and dark (`.sk-dark` test block) grounds. Never submit.

---

## 11. Home acceptance checklist (stage 1, en, `?sp-static` for shots)
- [ ] **Strip + bar**: 32 px `#5A6A64` strip with white line; 80 px bar with 1 px hairline; links left, wordmark centred, two outline pills with arrow right; exactly one menu.
- [ ] **Hero = three equal columns**: left h1 "One morning, one pair of eyes." Figtree 300 **4.5rem** beside the photo + 5-item tick list (item 1 ticked in `#E64600`); centre **framed window** (white mat, hairline, shadow) with **P01** slit-lamp scene and white **vertical "VISIT 01"** tag; right white notice box + **P04 print rotated −4° and cut by the viewport edge**.
- [ ] **Stats row** at the hero foot (180 min · 1 doctor · 17:00), ends above y 900; `sp-count`; no reveal in the hero.
- [ ] Not full-bleed, no text on any hero photo; first-screen saturation ≤ 4 % (`check-first-screen.py` passes); no table/form/search/inputs.
- [ ] Motion mode: h1 lines rise 1.2 s; window cycles P01 → P02 → P03 with the tick; static/no-JS/reduced motion show P01 and tick 1.
- [ ] **§2** problem: P05 1:1 + 3 paragraphs ≥ 55 words. Home ≥ 250 words (≈ 1,000).
- [ ] **§3**: giant word "What we see." 7.5rem `#5A6A64` overlapping row 1's photo; 4 rows with tiny numerals, 28 px bold leads, pills with arrows; ratios 1:1 bleed / 3:2 / double 4:5 / 3:2 alternating; safety line.
- [ ] **§4**: mist band, P11 still life, 4 prose chapters 2×2 + 17:00 result line; no icons, no connectors, no vertical timeline.
- [ ] **§5**: full-bleed P12 band, `sp-parallax` 10 %, nothing on the photo; `check-parallax.mjs` passes desktop + mobile.
- [ ] **§6**: giant word "Who reads it." over P13; 3 ring roundels counting; 3 named lines; no team grid.
- [ ] **§7**: 3 case-note cards (P14–P16) with 1 px main top rule.
- [ ] **§8**: fee table **full width at 800 and 1280**, price column nowrap right, not clipped; stacks at 390; prices exactly §0.
- [ ] **§9**: Field Notes panel with the newsletter slot (email + submit + notice), no reveal.
- [ ] **Sheet + footer**: 72 px rounded sheet bottom with shadow over the `#46544F → #5A6A64` gradient; P17; hours card with dark header row and ○ △ – marks exactly §0.
- [ ] **Images**: 17 unique on home (15 visible static ≥ 8); no repeats; none with text, letters, logos or readable screens; 0 cut-outs; each ≤ 300 KB.
- [ ] **390 px**: no overflow; no vertical text or absolute labels over text; "VISIT 01" is an in-flow chip; notice and print hidden.
- [ ] **Fonts**: theme.json fontFace (Figtree, Nunito Sans, Noto Sans TC / JP subsets); editor = front end; `inc/editor-lang.php` present; no Mincho anywhere.
- [ ] **Reveal**: none in the hero, on the table or on forms; reduced motion and no-JS show everything.
- [ ] `auto-gates.mjs … en … 1 1` gives pass=true.
