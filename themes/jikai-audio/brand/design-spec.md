# Jikai Audio — Design spec (stage 1)

Row b47-6 · type business · category arts-media · archetype card-mosaic · page_structure narrative-problem-method-proof · first_screen full-bleed-photo-info-bar · nav split (two-tier) · palette_energy **quiet** · font_direction **serif** · **IMAGERY: photo** (low-key documentary, per stage-a and the row's photo_direction `low-key`).
Reference: https://www.aza.co.jp/avsystemsolution (AV / immersive space production division; screens in `brand/ref/`, tokens in `brand/reference-tokens.md`, cited below as `tok(a)…tok(g)`). No secondary site.
All numbers in §8 are binding for the home page, every inner page and all five languages (en, zh-TW, ja, fr, de). Photographs and copy are our own; no reference photograph, text, logo, icon or page layout is copied.

---

## 1. Borrowed signature techniques (all must be obvious at a glance; do not "soften" any of them)

### T1 — Ring-trace medallions (stat discs with a dotted tick ring and a drawn stroke trace)
- **Source:** aza.co.jp/avsystemsolution first screen, top-left (`ref/aza-first.png`, tok(f)(g)): two 124px circles side by side (x 32–154 and 162–284, y 160–285), each a dotted tick ring (fine radial ticks, white) with a thin solid trace circle drawn on load; inside: tiny label above (12px), bold figure 48px, tiny unit below. White on the black hero.
- **Ours (home H1, inside the hero info bar on the solid #1A1214 bar):** **three** medallions, 124×124px, gap 16px, at the left of the info bar (x 32 → 436 at 1440). SVG per disc (aria-hidden, the text is real HTML on top): tick ring = circle r 58, stroke rgba(241,239,239,.45), stroke-width 6, `stroke-dasharray: 1 3` (reads as ticks); trace = circle r 52, stroke #B7A3A4, stroke-width 1.5, `stroke-dasharray: 327; stroke-dashoffset: 0` (final). Label Karla 0.6875rem (11px)/600 #B7A3A4 above; figure Source Serif 4 2.75rem (44px)/600/1 #F1EFEF; unit Karla 0.6875rem #B7A3A4 below. Values: **"Shows / 38 / since 2017"**, **"Episodes / 412 / released"**, **"Weeks / 10 / to episode one"**.
- **Do not weaken:** true circles 124px (96px on inner heads, 104px on mobile), the dotted tick ring must be visible as ticks (not a plain hairline), the mauve trace, the figure big and bold inside. Never turn them into a plain "stats row" of numbers.
- **Differs from used lists:** daichi-landscapes' "ring meters" are percentage meters in a pale band; ours are aza-style tick-ring counters docked in a dark hero info bar beside the season-format cells.

### T2 — Rounded grey card panel: four photo cards, dotted dividers, underlined serif titles, numerals 01–04
- **Source:** aza service panel (`ref/scroll-aza-box-900.png`, tok(c)(d)(e)): section with a 304px left label column under a 1px hairline, right column with a two-tone 2-line heading (second part mauve), a 2-line paragraph and a 60px dark arrow disc; below, one grey panel (#EFEFEF, radius 20px, 1px #DDD edge, padding 30px) holding four cards (photo 270×140 r2, then an **underlined** bold title, 4 lines of small text, numeral "01"…"04" at the bottom-left), cards divided by **1px dotted vertical lines**.
- **Ours (home H2 "Season formats"):** identical geometry. Panel width = container 1320px, bg #F1EFEF, radius 20px, border 1px #DDDDDD, padding 30px 0; four equal columns (≈330px) each with padding 0 30px, separated by `border-left: 1px dotted #BDB3B4` (none on the first). Card: photo 270×140 (1.93:1) radius 2px, `object-fit: cover` (P02 Interview, P03 Roundtable, P04 Narrative, P05 Field recording) → title Source Serif 4 1.375rem/1.4 600 #2B2325 with `text-decoration: underline; text-underline-offset: 6px; text-decoration-thickness: 1px` → body Karla 0.875rem/1.75 #333333 (≈35 words) → meta line Karla 0.8125rem #6E6466 "6 episodes · 25–35 min · from €7,800" (price `white-space: nowrap`) → numeral "01" Karla 0.75rem #6E6466 pinned to the card bottom (margin-top auto; column cards are flex columns so numerals align).
- **Do not weaken:** one panel holding all four (not four separate cards with shadows), radius 20, dotted dividers, underlined titles, numerals bottom-left.

### T3 — Show index band: left icon rail with an outlined active row + photo cards with underlined titles, grey pill tag and #hash links
- **Source:** aza WORKS INDEX (`ref/aza-s5400.png`, tok(c)(e)(f)): dark warm band #3B3535; 1px hairline at the top of the container; left rail 304px: tiny caps label "WORKS INDEX", then rows of a 40×40 outlined icon square + 15px label, gap 10px; the active row has a lighter full-width bar behind it and a **red outline** around its icon; right: three cards (photo 303×155 r4 → tiny client line → underlined bold title → grey pill tag → #hashtag text links).
- **Ours (home H4 "Show index"):** band #3A2729, padding 100px 0 170px (tok(c) section padding). Container 1320, hairline rgba(255,255,255,.2) on top. Rail 304px + 30px gap + content column. Rail: label "SHOW INDEX" Karla 0.75rem/400 letter-spacing .04em rgba(241,239,239,.7); 64px below, five rows (height 40, gap 10): 40×40 square, 1px rgba(241,239,239,.35) border, radius 4, with a 22px line icon (inline SVG, stroke #F1EFEF 1.25px: all = 2×2 squares, interview = two mic capsules facing, roundtable = circle with four dots, narrative = page with lines, field = waveform) + label Karla 0.9375rem #F1EFEF. Active row ("All shows"): bar rgba(241,239,239,.08) spanning the rail width from the viewport-side container edge, icon square outlined **1px #A3202F** with a 2px #A3202F corner tick top-left and bottom-right, label #F1EFEF 600. Rows are links to `/shows/#all`, `#interview`, `#roundtable`, `#narrative`, `#field` (no JS filtering on home). Right column: section title (see §4 H4) then three cards, gap 30px: photo 1.96:1 (≈400×204) radius 4 (P07, P08, P09) → client line Karla 0.75rem rgba(241,239,239,.7) → title Source Serif 4 1.375rem/1.45 600 #F1EFEF underlined (offset 6px) → pill tag (format) 24px tall, padding 0 10px, bg rgba(241,239,239,.14), Karla 0.75rem #F1EFEF, radius 999px → 2–3 #hash links Karla 0.75rem #F1EFEF underlined, gap 12px. Bottom hairline, then outline pill + disc "All 38 shows" right-aligned.
- **Do not weaken:** the 304px rail with icon squares and the outlined active row in oxblood; underlined titles; pill tag + #hash links under each card; the dark band.

### T4 (support, not counted) — Three overlapping phase circles with step pills cascading across them
- **Source:** aza "request flow" section (`ref/aza-s7200.png`, tok(d)): three ~340px circles overlapping by ~50px (outlines: dark grey, red, pale grey), roman numeral + English phase name at the top of each, six step pills cascading diagonally across the circles (first dark, one mauve, the active one red, rest pale grey); text column on the right with two-tone heading and arrow disc. The white panel slides over the previous grey band with 40px top corners.
- **Ours (home H6 "How a season is made")** — see §4 H6 for values. Used again on the How we produce page.

### Supporting details carried everywhere (tok(d)(f))
- **Outline pill + arrow disc:** pill height 60px, radius 60px, 1px border, label Karla 1rem/600, padding 0 32px; disc 60px circle, 1px border, a 22px thin arrow (inline SVG). Pill and disc are separate shapes 0px apart (they touch). On dark: border/label #F1EFEF; on light: border/label #2B2325. Hover: disc fills (#F1EFEF on dark / #2B2325 on light), arrow inverts, `transform: scale(1.06)` 0.38s `cubic-bezier(.165,.84,.44,1)` (tok(g)).
- **Dark arrow disc alone** (section heads): 60px #2B2325 filled disc with a white arrow.
- **Panel overlap:** light sections that follow a dark or grey section start with `border-radius: 40px 40px 0 0` and `margin-top: -40px` (tok(d)).
- **Underlined titles** on every card title (1px, offset 6px).

### Continuation into inner pages (each technique on ≥4 inner pages)
Inner page head = the hero formula scaled (§3 "inner head"): full-bleed photo 460px + solid #3A2729 panel bottom-right carrying the h1 + a 132px #1A1214 info bar with three 96px medallions (T1).

| Page | T1 medallions (inner head bar) | T2 rounded card panel | T3 index rail + cards | T4 circles |
|---|---|---|---|---|
| Seasons | ✔ 4 formats · 6 episodes per season · 10 weeks | ✔ the four formats (P02–P05), full text + what's included | — | — |
| How we produce | ✔ 6 steps · 3 phases · 2 recording days | ✔ four "what you send us" cards | — | ✔ full diagram + six step sections |
| Shows | ✔ 38 shows · 412 episodes · 4 formats | — | ✔ full index: rail (5 rows, anchors) + 6 cards | — |
| Stories | ✔ 3 stories · 16 episodes · 3 industries | — | ✔ rail lists the 3 stories (anchors) beside story cards | — |
| Studio | ✔ 2 rooms · 6 microphones · 1 field kit | ✔ four spaces/kit cards (Room A, Room B, Control room, Field kit) | — | — |
| People | ✔ 7 people · 2017 · 412 episodes | — | ✔ rail by team (Producers, Engineers, Editors, Client desk) beside people rows | — |
| About | ✔ 2017 · 38 shows · 7 people | ✔ four "how we work" principles (P10, P11, P12, P02) | — | — |
| Book a discovery recording | ✔ 90 min · 10-min pilot · €390 credited | ✔ four cards "what happens in the 90 minutes" (text-only cards, numerals kept) | — | — |
| News | — | — | ✔ rail = categories (All, Craft, Industry, Studio notes) beside post cards | — |
| Contact | ✔ Mon–Fri · 09:00–18:00 · 2 rooms | — | — | — |

T1 on 9 inner pages, T2 on 5, T3 on 4, T4 on 1 (+ home).

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** aza's first screen is a pitch-dark immersive tunnel: projected walls of monochrome motion graphics converge to a vanishing point, filling the whole viewport behind a black two-tier header with a red logo tile at the top-left. Top-left on the video, two ring-trace medallions count the business (1076 projects, 327 client companies); under them a two-line keyword list (LED / projector / audio / immersive space — system planning / design / build / maintenance) and an outline pill "our strengths" joined to an arrow disc. Bottom-right, a huge right-aligned headline in three lines, two-tone (mauve, white, mauve): "We support every spatial production project from the planning stage", with a small underlined division name below. Story: *the space itself is the medium; we run the whole production, from plan to upkeep.* Motion: the video slowly moves through the tunnel; the medallion rings trace themselves on load and the counters run; headline lines reveal; on scroll, the next block's reel box grows from an inset to full width while a giant marquee word "STUDY/CASE" crosses it.

**(2) Our translation (B2B podcast production; same composition, same motion idea, same image type = low-key documentary photography).** The immersive room becomes **the recording room**: a low-key full-bleed photograph of two hosts at a felt-lined table, two broadcast microphones on arms between them, a warm practical lamp, deep shadows on felt walls — the place where a firm's expertise becomes something a buyer actually listens to. The aza story "we run the whole space project from plan to upkeep" becomes **"we run the whole season, from the first call to the clip pack"**. Because our hero_text is `on-solid-panel`, the giant bottom-right two-tone headline moves onto a **solid wine panel docked bottom-right on the photo** (same position and alignment as aza's headline, now legible on a solid ground), carrying the keyword line and the outline pill + disc that aza has at the top-left. The medallions stay in the first screen and keep the tick ring + trace + count motion, but sit in the **info bar** (hero_footer) beside the four season formats — aza's keyword list "LED / projector / audio / immersive" becomes "Interview / Roundtable / Narrative / Field recording". Motion: the photograph drifts in parallax behind the fixed panel (our scroll-driven equivalent of the slow tunnel video), the rings trace and the counters run on load, and the following block reproduces the reel box with a giant marquee word crossing it.

**(3) KV checklist (all visible in the first screen at 1440×900; #1–#4 and #6 also within the first 1.5 screens at 390×844)**

| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Dark immersive tunnel video, full-bleed behind header and text | Low-key photo: two hosts at a felt-lined table, two broadcast mics on arms, warm lamp; hosts and mics in the **left 46%**, darker felt wall on the right (under the panel) | y 104→740, full viewport width, flush both edges | `sp-parallax` on the photo layer, `--sp-par: 8%` (mobile 6%) | **P01** |
| 2 | Huge two-tone right-aligned headline, bottom-right | h1 on a **solid #3A2729 panel** docked bottom-right: line 1 "Your buyers listen." #B7A3A4, line 2 "We make it worth the hour." #F1EFEF, Source Serif 4 4.5rem/1.1 600, left-aligned inside the panel | panel x 46%→100%, y 176→740 (bottom flush on the info bar) | none (no reveal in hero) | — |
| 3 | Two ring-trace medallion counters (1076 / 327) | Three 124px tick-ring medallions: Shows 38 · Episodes 412 · Weeks 10 | info bar left, x 32→436, centred vertically in the 160px bar | trace draws (stroke-dashoffset 327→0, 1.2s ease-out, staggered .15s) + `sp-count` on the figures | — |
| 4 | Outline pill + arrow disc ("our strengths") | The one CTA: pill "Book a discovery recording" + 60px disc → /book/ | inside the panel under the lede | hover: disc fill + scale 1.06, 0.38s | — |
| 5 | Keyword line (LED / projector / audio / immersive space) | Format line "Interview / Roundtable / Narrative / Field recording" Karla 0.875rem rgba(241,239,239,.8), slashes spaced | panel top, above the h1 | none | — |
| 6 | (aza: keyword list = service domains) → our hero_footer info bar | Four season-format cells with 01–04 numerals, underlined serif names and spec lines, dotted dividers (T2 language) | info bar right of the medallions, x 468→1408 | none | — |
| 7 | Red logo tile top-left + two-tier dark header with hairline cells | 104×104 oxblood #A3202F tile with the "Jikai" wordmark; two-tier #1A1214 header with 1px hairline nav cells | header y 0→104 | none | — |
| 8 | Small underlined division name under the headline | "A B2B podcast studio in Brennholt" Karla 0.8125rem underlined #B7A3A4 | panel bottom-right corner | none | — |

Not "adapted so loosely the scene is gone": P01 MUST be the two-hosts-at-a-felt-table recording scene described above (low-key, lamp, mics); an office, a generic laptop or a stock "podcast set" with neon is a fail. The panel is solid (no transparency, no blur) and the photo is never covered by text.

---

## 3. First-screen composition

**hero_composition: full-bleed · hero_text: on-solid-panel · hero_footer: info-bar · hero_fingerprint: full-bleed/on-solid-panel/info-bar**

- **full-bleed:** block `ja-hero` = Group (full width, `position: relative`, `overflow: clip`, min-height `calc(100vh - 104px)` clamped to 640–796px; at 1440×900 = 796px: photo 636px + info bar 160px). First child: Group `ja-hero__photo sp-parallax` (`position: absolute; inset: 0 0 160px 0`, no clip-path) with a direct `figure>img` of **P01** (`object-fit: cover; object-position: 28% 50%`). A pseudo-element on the figure (not on the img) adds `linear-gradient(90deg, rgba(26,18,20,0) 0%, rgba(26,18,20,.35) 100%)` so the panel edge sits on a darker field. The photo touches both viewport edges and the header; radius 0.
- **on-solid-panel:** Group `ja-hero__panel` (in flow inside a 100%-width row, `margin-left: 46%`, width 54%, `margin-top: auto` so its bottom is flush with the top of the info bar; at 1440: x 662→1440, y 176→740). Background **solid #3A2729**, no opacity, no blur, radius 0 (aza headline sits on the image with no box; our row requires a solid panel — square corners keep the cut-out-from-the-image feel). Padding 56px 64px 48px 56px. Content, top to bottom: format line (KV #5) → 24px → h1 (two spans, `display:block` each; line 1 #B7A3A4, line 2 #F1EFEF; Source Serif 4 4.5rem/1.1/600, letter-spacing −0.01em; at 1440 line 2 wraps to two lines → three lines total, that is expected) → 24px → lede Karla 1.0625rem/1.75 rgba(241,239,239,.88), max-width 34rem: "Jikai Audio plans, records and releases podcast seasons for industrial firms — the shows their buyers, engineers and distributors actually finish." → 32px → pill + disc (KV #4, on-dark variant) → bottom-right the underlined division line (KV #8, `align-self: flex-end`). The panel is NOT a card floating over the photo centre: it is docked to the right edge and to the info bar.
- **info-bar:** Group `ja-hero__bar` (absolute bottom 0, height 160px, full width, **solid #1A1214**, 1px top border rgba(241,239,239,.12)). Inside, a flex row with padding 0 32px: medallion group (3 × 124px, gap 16px) → 32px gap → 1px solid rgba(241,239,239,.2) vertical rule (height 104px) → four format cells (flex 1 each, padding 0 24px, separated by `border-left: 1px dotted rgba(241,239,239,.3)`): numeral "01" Karla 0.6875rem rgba(241,239,239,.6) → name Source Serif 4 1.375rem/1.3 600 #F1EFEF underlined (offset 5px) → spec Karla 0.8125rem rgba(241,239,239,.75) "6 episodes · 25–35 min". Each cell is a link to `/seasons/#interview` etc. Values in §8.
- **Vertical budget at 1440×900:** header 104 + photo 636 + bar 160 = 900 ✔ (all eight KV items above the fold). At 1280×800: header 104 + photo 536 + bar 160; panel starts at y 104+ (panel height ≈ 520 fits), h1 `clamp(3rem, 5vw, 4.5rem)` → 64px.
- **Header (nav: split = two tiers, aza-style, one menu only):** #1A1214, 104px total, not overlaying the photo, not sticky. **Tile:** 104×104 at the left, #A3202F, wordmark "Jikai" Source Serif 4 1.75rem/600 #FFFFFF centred + "AUDIO" Karla 0.625rem letter-spacing .2em below (text in the block markup, editable). **Tier 1** (48px, right of the tile): left "B2B podcast studio · Brennholt" Karla 0.8125rem/600 #F1EFEF (paragraph, not a menu); right: language switcher (Karla 0.75rem) + white pill "Book a discovery recording" (bg #FFFFFF, #2B2325, Karla 0.875rem/600, height 40px, radius 40px, padding 0 24px). **Tier 2** (56px, 1px top hairline rgba(241,239,239,.2)): the **single** navigation block as equal cells (min-width 150px, height 56px, centred label Karla 0.875rem #F1EFEF, `border-left: 1px solid rgba(241,239,239,.2)`): Seasons · How we produce · Shows · Stories · Studio · About · Contact. Current page cell: 2px #A3202F top border inside the cell + bg rgba(241,239,239,.06).
- **Mobile 390×844 (no vertical text, no absolute labels over text):** header 64px: tile 64×64 (wordmark 1.125rem, "AUDIO" hidden) + menu toggle (overlay menu) + nothing else. Photo 390×300 full-bleed (P01, `object-position: 22% 50%`, parallax 6%), **no text on the photo**. Panel in flow directly under the photo, full width, #3A2729, padding 32px 20px 36px: format line 0.75rem (wraps), h1 2.6rem/1.12 (≈5 lines), lede 1rem, CTA pill full width minus the 60px disc (pill 56px tall), division line. Info bar in flow, #1A1214, padding 24px 16px: medallions row 3 × 104px with gap 12px (= 336px ≤ 358) and figure 2.25rem; then format cells as a 2×2 grid (dotted dividers become dotted top borders), each min-height 88px. No element uses `position:absolute` at <782px except the parallax layer and decorative SVG rings.
- **First-screen saturated share** (HSV S>35%, V>24%): target ≤5% (row: min(30%, reference 4%)). Saturated pixels only in the oxblood tile (104×104 ≈ 0.8%) and, if any, lamp highlights in P01 — P01 must be graded muted (§10) so the lamp glow stays under S 35%; #3A2729 (S 33%, V 23%) and #1A1214 do not count. Run `scripts/check-first-screen.py --max 5` on the 1440×900 shot.

### Inner head (T1 continuation, all inner pages except News/post)
Same three parts, scaled: photo 460px tall (mobile 240px) with `sp-parallax` `--sp-par: 6%`; panel #3A2729 at `margin-left: 52%`, width 48%, bottom-docked, padding 40px 48px; eyebrow (page name, Karla 0.75rem #B7A3A4) + h1 Source Serif 4 3.5rem/1.1/600, line 1 #B7A3A4 / line 2 #F1EFEF + one lede line; info bar 132px #1A1214 with three 96px medallions (figure 2.25rem) and, to the right, one sentence or 2–4 anchor cells. Mobile: same stacking as the hero. No reveal in inner heads.

---

## 4. Home blocks (order fixed)

| # | Block (pattern slug) | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 0 | header | two-tier header, one menu | §3 | — | 1 utility line |
| H1 | hero | the recording room; whole-season promise | full-bleed P01 + solid wine panel + info bar (T1 + format cells) | P01 | h1 + lede 25 words + format line |
| H2 | formats (problem) | the problem and the four formats | white #FFFFFF, padding 100px 0 120px. Row: left label column 304px ("Season formats", Karla 0.875rem/700 #2B2325) under a 1px #CCCCCC hairline; 30px gap; right column under its own hairline: two-tone title (Source Serif 4 2.75rem/1.25 600) "A trade fair lasts three days. / **A good episode keeps working for three years.**" (part 2 in #958081) → paragraph 1rem/1.85 #333333 (≈60 words, problem narrative ¶1, below) → 32px → dark arrow disc → /seasons/. 64px below: **T2 rounded panel** with four format cards | P02, P03, P04, P05 | 60 + 4×35 words |
| H3 | reel | atmosphere; the studio at work | white, padding 0 0 120px. **Reel box** inset 80px each side (1280×816 at 1440, aspect 1.57:1, radius 0): Group `ja-reel sp-parallax` (`--sp-par: 10%`) with `figure>img` **P06** (control room, mixing desk, window into Room A). Over it (sibling, not in the moving layer) a `sp-marquee` strip vertically centred: "BUYERS LISTEN / BUYERS LISTEN / " Karla 6rem/1 700 #B7A3A4, no letter-spacing, 30s linear, aria-hidden duplicate. Overlay on the figure: rgba(26,18,20,.25). Under the box (left-aligned to it, 16px gap): caption Karla 0.8125rem #6E6466 "Room A, 18:40 — the last take of a roundtable season." | P06 | 1 caption |
| H4 | show-index (proof 1) | the shows we make | **T3** on #3A2729 (§1). Right column title above the cards: "Thirty-eight shows, / **one listener in mind.**" Source Serif 4 2.5rem/1.25 600, line 1 #F1EFEF, line 2 #B7A3A4. Three cards (§8 shows 1–3). Bottom: outline pill + disc "All 38 shows" | P07, P08, P09 | title + 3 cards (client, title, tag, 2–3 hashes) |
| H5 | reasons (narrative) | why firms book a second season | **#F1EFEF panel with 40px top corners overlapping H4 by 40px**, padding 140px 0 120px. Left 60% (≈ 800px): 1px #CCCCCC hairline, eyebrow "Why Jikai" Karla 0.875rem/700, title "Three reasons firms / **book a second season.**" (Source Serif 4 2.75rem, part 2 #958081), dark arrow disc → /about/, then narrative ¶2 and ¶3 (below) at 1.0625rem/1.85 #333333 max-width 40rem. Right column 415px (x 965→1380, aza position): three stacked reason items separated by 1px #CCCCCC rules, 48px apart: photo 415×212 r4 → title Source Serif 4 1.75rem/1.3 600 #2B2325 → 2 sentences Karla 0.9375rem/1.75 | P10, P11, P12 | 2 narrative ¶ (≈60 each) + 3×(title + 30 words) |
| H6 | method | how a season is made (6 steps, 3 phases) | **T4**. White section, `border-radius: 40px 40px 0 0; margin-top: -40px`, padding 140px 0 120px. Left 66% (≈ 880px): diagram 880×340. Three circles Ø340, centres at x 170, 440, 710 (overlap 70px), inline SVG aria-hidden: circle I stroke 1px #2B2325; circle II stroke 1px #A3202F; circle III stroke 1px #CCCCCC; the overlap arcs of II drawn dashed (`stroke-dasharray: 2 3`) where they pass inside I and III. Phase labels (HTML, positioned in the grid, centred at the top of each circle, y 64): "I" Karla 0.75rem + "Plan" / "Record" / "Publish" Karla 0.875rem/700 #2B2325. Six step pills as an `<ol>` (each li a pill 34px tall, radius 999px, Karla 0.9375rem, padding 0 22px, min-width 190px), cascading down-right 32px per step at x ≈ 20, 80, 270, 360, 510, 650 / y 150, 182, 182, 182, 216, 250 (aza cascade): 1 bg #3A2729 text #F1EFEF; 2 bg #EFEFEF text #2B2325; 3 bg #B7A3A4 text #2B2325; **4 bg #A3202F text #FFFFFF** (the recording days — the one saturated pill); 5, 6 bg #EFEFEF. Right column 304px (x 1076→1380): hairline, eyebrow "How a season is made", title "From the first call / **to episode one.**" Source Serif 4 2.75rem (part 2 #958081), paragraph ≈45 words (method), dark arrow disc → /how-we-produce/ | — | 45 words + 6 pills + 3 phases |
| H7 | story (proof 2) | one client's words | white, padding 0 0 120px, container 1320. Top 1px #CCCCCC. Grid 7/5: left photo **P13** 3:2 r4 (≈745×497); right: eyebrow "From a client" Karla 0.875rem/700, quote Source Serif 4 italic 2rem/1.4 #2B2325 (story 1 quote, §8), name line Karla 0.875rem/700 + role 0.875rem #6E6466; then **three small T1 medallions 88px** (dark outline variant: tick ring #2B2325 at .35, trace #958081, figure Source Serif 4 1.75rem #2B2325): "Episodes 6", "Minutes 31 average", "Season 2 booked"; outline pill + disc "Read three stories" → /stories/ | P13 | quote 30 words + name |
| H8 | journal | notes from the studio | white, padding 100px 0 120px. aza column head: left: hairline, title "Notes for people / **who make B2B shows.**" (Source Serif 4 2.75rem, part 2 #958081), one sentence; pill filter row (links to category archives: "All" active bg #958081 text #FFFFFF; "Craft", "Industry" bg #EFEFEF text #2B2325; 32px tall, radius 999, Karla 0.875rem). Then query loop of **3 latest posts**, 3 columns gap 30px: featured image 1.91:1 r4 → title Source Serif 4 1.25rem/1.45 600 → category pill (24px, #EFEFEF) → tags as #hash links Karla 0.75rem underlined. Bottom 1px #CCCCCC + small dark pill "More notes" (40px, bg #2B2325, text #FFFFFF) + 40px disc | P14, P16, P17 (featured images of posts 1–3) | 1 sentence |
| H9 | book-letter (CTA) | the single way in + the newsletter | #F1EFEF band with 40px top corners (margin-top −40px), padding 120px 0. Container 1320, two columns 7/5 split by a 1px #CCCCCC vertical rule (32px padding each side). Left: eyebrow "One way in", title "Book a discovery recording." Source Serif 4 3rem/1.2 600 #2B2325, two sentences (§8 discovery), facts line Karla 0.9375rem "90 minutes · Tuesdays and Thursdays, 10:00 or 14:00 · €390, credited to your first season" (prices nowrap), outline pill + disc "Book a discovery recording" → /book/. Right: title "The Listening Notes" Source Serif 4 1.75rem, one sentence (§8 newsletter), **newsletter form slot** (§12). No reveal in this block | — | ≈80 words |
| F | footer | address, hours, links | #1A1214, padding 80px 0 32px. Row 1: oxblood tile 72×72 + address; hours; links column (People, News, Newsletter, Book a discovery recording, Privacy); contact (emails, phone). 14px Karla rgba(241,239,239,.75), headings 0.75rem #B7A3A4. Bottom row hairline + "© 2026 Jikai Audio" 0.75rem | — | — |

**Photo positions on home: 16** (P01–P14, P16, P17; ≥8 ✔), all distinct, none repeated on the page.
**Home words (en):** H1 ≈40 + H2 ≈200 + H4 ≈60 + H5 ≈210 + H6 ≈70 + H7 ≈45 + H8 ≈20 + H9 ≈80 ≈ 725 (≥250 ✔); narrative ¶1–¶3 + method paragraph = 4 paragraphs ≥45 words ✔.

### Narrative paragraphs (draft; rewrite freely but keep the facts)
- **¶1 (H2, problem):** "Industrial firms know more about their products than anyone, and almost none of it reaches the buyer. Datasheets get skimmed, webinars get skipped, and the engineer who could explain the difference in five minutes is never in the room. A podcast season puts that engineer in the buyer's ear, on the drive to the plant."
- **¶2 (H5):** "We start with the listener, not the brand: the maintenance lead choosing between two valves, the distributor who has to explain your coating to a contractor. Every season begins with a ninety-minute discovery recording, so you hear what your experts sound like before you commit to anything."
- **¶3 (H5):** "Then we do the whole season ourselves — guest lists, research, interview prep, two recording days in Room A or on your site, editing, mixing, transcripts and the clip pack your sales team actually uses. Ten weeks after the discovery recording, episode one is out."
- **Method (H6):** "Six steps in three phases, ten weeks in total. You approve the brief, the guest list and each finished episode; we handle everything else, including the recording days at your plant if the story lives there."
- **H5 reasons (titles + text):** (1) "We prepare the guest, not a script." — "Priya interviews every guest by phone a week before recording. On the day, they talk; they don't read." (2) "We edit for the listener's hour." — "Episodes are cut to the length the format promises, and nothing stays in because it was expensive to record." (3) "We record where it sounds right." — "Room A is felt-lined for two to four voices; for field seasons the crew brings the room to your plant."

### Comparison with recent homes (structure must not repeat)
| Theme | Home order |
|---|---|
| Sousa Studio | overlay header, dark inset-card hero + headline below + stats row, flush tile wall + arc tile, results rows with giant two-tone word and filter rail, violet split band with lens + 3 phases, studio note + quote, journal tiles, close |
| Tsutaeru Bureau | stone split header, vermilion panel + three photo columns + ninety-day timeline foot, ink opener + three cards, sticky photo + prose, tile wall, parallax floor band, panel + log, fees table, FAQ, CTA |
| Hamon Studio | quiet header, 60/40 grain split + booking bar, centred intro, contact-sheet strip, 2x2 plans, parallax room band, time rows, founder story, notes rows, olive close |
| Moji Foundry | frosted header, full-bleed hero + stats row, 8-card mosaic, two release banners, three hairline cells, licence cards, in-use strip, narrative, journal rows, CTA |
| **Jikai Audio** | **dark two-tier header with oxblood tile · full-bleed photo + docked solid wine panel + info bar (ring medallions + 4 format cells) · label-column problem head + rounded grey 4-card panel · inset reel box with marquee word · dark show index with icon rail · overlapping grey reasons panel (narrative left, 3 photo reasons right) · three overlapping phase circles with step pills · client story with small medallions · journal cards with pill filters · book / newsletter split** |

Why not alike: no recent home has a solid panel docked to the photo's bottom-right plus a ring-medallion info bar (Moji: full-bleed + plain stats row; Sousa: inset card + headline below + stats row; Tsutaeru: vermilion panel beside three photo columns; Hamon: 60/40 split). No recent home uses a rounded single panel with dotted-divided cards (Moji's 8-card mosaic is separate tiles; Sousa's tile wall is flush), an inset reel box with a marquee word, an icon-square rail with an outlined active row (Sousa's filter rail is text beside giant words, not an icon index on a dark card band), overlapping 40px-corner panels, or a Venn-style phase diagram (Sousa's "3 phases" sit in a violet split band with a lens). No stats row of plain figures, no tile wall, no sticky photo, no fees table on home.

---

## 5. Inner pages (10 pages + News list + 3 posts; main menu = 7, footer = the rest)

| Page | Slug | Key content | Techniques | Images (no repeat within the page) | Form |
|---|---|---|---|---|---|
| Seasons | seasons | the four formats in full (who it suits, voices, length, episodes, what we record, sample episode outline); **price table** (§8, 8 rows); what every season includes (brief, guest prep, 2 recording days or site days, edit, mix, loudness to −16 LUFS, transcripts, 6 clips per episode, release on the client's feed); anchors `#interview #roundtable #narrative #field` | inner head (T1), T2 panel | P03 (head), P02, P04, P05, P13 | — |
| How we produce | how-we-produce | T4 full diagram; then six step sections (week, what we do, what you approve, who leads, photo for 3 of them); what you send us (T2 panel: guest list, product facts, brand sound rules, release access); revision rule (two rounds per episode) | inner head (T1), T4, T2 | P06 (head), P10, P11, P16 | — |
| Shows | shows | **T3 full index**: rail (All / Interview / Roundtable / Narrative / Field — anchors to sections) + 6 show cards (§8, shows 1–6) grouped by format; each card: client, title, tag, hashes, one line "6 episodes · 2025" | inner head (T1), T3 | P09 (head), P07, P08, P02, P03, P04, P05 | — |
| Stories | stories | 3 stories (§8): firm, show, format, episodes, timeline, what changed (in their words), one quote; rail lists the 3 stories | inner head (T1), T3, small medallions per story | P13 (head), P07, P08, P09 | — |
| Studio | studio | Room A (felt-lined, 4 positions), Room B (voice booth, 1–2 voices), Control room, Field kit (2 recorders, 4 lavaliers, 2 shotgun mics, battery for 10 hours); equipment lines in plain words; accessibility (step-free, lift); visiting hours | inner head (T1, parallax on P15), T2 panel (4 spaces: Room A P12, Room B P04, Control room P06, Field kit P05) | P15 (head), P12, P04, P06, P05, P14 | — |
| People | people | 7 named people (§8) as rows: rail of teams (anchors), row = name (Source Serif 4 1.5rem), role, what they do on a season (2 sentences), languages spoken. At-work photos (hands, backs, profiles; no posed portraits) | inner head (T1), T3 rail | P16 (head), P10, P11, P14 | — |
| About | about | founded 2017 by Noor Abiola and Tomas Lindgren in a former print works on Foundry Lane; why industrial firms only; four principles (T2); what we will not make (no paid-guest shows, no ad-read networks) | inner head (T1), T2 panel | P15 (head), P10, P11, P12, P02 | — |
| Book a discovery recording | book | what happens in the 90 minutes (T2, 4 text cards: arrive & mic check, 20-min conversation with your expert, 10-min pilot recording, playback & plan), who should come (one expert + one decision-maker), slots, price €390 credited, what you take home (the pilot file + a one-page season sketch within 3 working days), cancellation (free until 2 working days before) | inner head (T1), T2 | P16 (head), P12 | **contact slot (booking) + mailto fallback** |
| Contact | contact | address, studio hours, phone, emails, how to get there (tram 4 to Foundry Lane, 3 min walk; 2 visitor parking spaces), invoices email | inner head (T1) | P14 (head) | **contact slot + mailto fallback** |
| Newsletter | newsletter | "The Listening Notes": monthly, first Wednesday, what it contains (one episode breakdown, one recording tip, studio dates), sample issue outline, privacy line; standalone page | simple head (no medallions) | P17 | **newsletter slot** |
| News | news | posts list (role `posts`, empty content) using the T3 rail (categories) + 3-column cards template | T3 | featured images | — |
| Posts (3) | see §8 | full articles (≥250 words each, post 1 ≥400) with category + tags | meta row with pill tag + #hash tags | P17 / P14 / P16 (featured) | — |

P01 stays unique to the home hero (not reused on inner pages).

theme-meta `pages`: home, about, news (→ News), article (→ post 1), category (Craft), tag (interviews), newsletter (→ Newsletter page), contact (→ Contact page). Reachable pages ≥9 ✔ (10 + News + 3 posts). `templates/tag.html` from archive.html.

---

## 6. Colour (reference relations kept; row hex for the dark band)

| Role | Hex | Share (page) | Source token |
|---|---|---|---|
| Base | #FFFFFF | ~38% | tok(a) light ground #FFFFFF, unchanged |
| Panel (T2 panel, H5, H9, pills) | #F1EFEF | ~17% | tok(a) #EFEFEF panels (+1% warmth, within ±5%) |
| Pale chip / pale pill | #EFEFEF | <1% | tok(a) |
| Dark band (H4, hero panel, inner head panels) | #3A2729 | ~22% | tok(a) works band #3B3535 → row hex #3A2729 (same lightness, wine cast; row palette kuro-aka (black-red)) |
| Deepest (header, hero info bar, footer, photo shade) | #1A1214 | ~12% | tok(a) hero #000000 → warmed to the wine family |
| Headings ink | #2B2325 | text | tok(a) #333333 darkened 4% toward wine |
| Body text | #333333 | text | tok(a) text #333333, unchanged |
| Muted text (meta, captions, numerals) | #6E6466 | text | ours (4.9:1 on #FFFFFF) |
| Hairlines light / dark | #CCCCCC; dotted #BDB3B4 / rgba(255,255,255,.2) | lines | tok(d) #CCC, rgba(255,255,255,.2) |
| Accent mauve (two-tone line on dark, ring traces, marquee word) | #B7A3A4 | ~3% | tok(a) #B2A0A0 (+2% lightness); 5.9:1 on #3A2729 |
| Accent mauve on light (two-tone second part on white/#F1EFEF, active filter pill) | #958081 | <1% | tok(a) #B2A0A0 −10% lightness for ≥3:1 large text on #F1EFEF (3.2:1) — *reason:* the reference's #B2A0A0 on white is 2.4:1, too weak for our long serif headings |
| Point oxblood (logo tile, active nav cell, active rail outline, recording-days pill) | #A3202F | ~1.5% (first screen ≈0.8%) | tok(a) signal red #D0021B → **oxblood #A3202F**: *reason:* row palette kuro-aka (black-red) is quiet wine-black; a signal red at 4% would read alarm-like next to wine. Same positions as the reference red. |

Rules: never flood a section with oxblood; mauve is used only as a second line/part of a title, ring traces, the marquee word and the one active pill. Text on #3A2729 / #1A1214 is #F1EFEF (12.6:1 / 15.9:1). White on #A3202F 7.0:1 ✔.
**First-screen saturated share ≤5%** (row quiet: min(30%, ref 4%)), checked with `scripts/check-first-screen.py --max 5`.

---

## 7. Type (font_direction: serif)

- **Latin headings:** Source Serif 4 (variable, opsz + wght 400–700, roman + italic). **Latin body / UI:** Karla (variable, wght 400–700). Both self-hosted woff2 in `assets/fonts/`, declared in theme.json `settings.typography.fontFamilies` with `fontFace` so the editor iframe and the front end load the same files; listed in theme-meta `fonts[].files` with OFL license + `licenseFile`; family names in readme.txt.
- **CJK (Mincho / serif direction):** headings Noto Serif TC (zh-TW subset woff2) / Noto Serif JP (ja subset woff2), declared in theme.json `fontFace` too; CJK body uses the system sans stack (no bundled CJK font in body stacks, per the repo gate). Use the Hokuto/Hada subset workaround (the zh subset script is broken). style.css has `:lang(` rules → copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once` it.
- **Stacks:**
  - heading en/fr/de: `"Source Serif 4", Georgia, "Times New Roman", serif`
  - body en/fr/de: `Karla, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif`
  - `:root:lang(zh*)` heading: `"Source Serif 4", "Noto Serif TC", "Songti TC", "PMingLiU", serif`; body: `Karla, "PingFang TC", "Microsoft JhengHei", sans-serif`
  - `:root:lang(ja)` heading: `"Source Serif 4", "Noto Serif JP", "Hiragino Mincho ProN", "Yu Mincho", serif`; body: `Karla, "Hiragino Sans", "Yu Gothic", Meiryo, sans-serif`
- **Scale** (16px root; source token in brackets):

| Use | Size / weight / line-height |
|---|---|
| Hero h1 (theme.json `display`) | **4.5rem** / 600 / 1.1, −0.01em (largest ≥4.25rem ✔) [tok(b) h1 60/72 → +12px for a serif at 1440]; `clamp(3rem, 5vw, 4.5rem)`; 390: 2.6rem/1.12 |
| Marquee word | 6rem / 700 / 1 Karla, #B7A3A4 [tok(b) giant marquee ≈96px bold mauve] — decorative, not a heading |
| Inner head h1 | 3.5rem / 600 / 1.1; 390: 2.25rem |
| Section title (two-tone) | 2.75rem (44px) / 600 / 1.25 [tok(b) h2 ≈40px bold, 2 lines, second part mauve] ; 390: 1.875rem |
| Card title (underlined) | 1.375rem (22px) / 600 / 1.4 [tok(b) h3 20/28 bold underlined, +2px for serif] |
| Reason title | 1.75rem / 600 / 1.3 |
| Quote | 2rem / 400 italic / 1.4 |
| Medallion figure | 2.75rem / 600 / 1 (inner 2.25rem, small 1.75rem) [tok(f) 48px bold] |
| Body | 1rem (16px) / 400 / 1.85 Karla [tok(b) body 14/24.5 = lh 1.75; +2px size for Latin reading] |
| Card text | 0.875rem (14px) / 400 / 1.75 [tok(b) 14/24.5] |
| Label column / eyebrow | 0.875rem / 700 [tok(b) 14px section label] |
| Nav cell | 0.875rem / 400 [tok(b) nav 12px → 14px] |
| Button | 1rem / 600 [tok(b) button 16/600] |
| Micro (numerals, client line, hashes) | 0.75rem / 400 |
- zh-TW / ja: heading sizes ×0.75, body line-height 1.85, no italics (quote becomes roman); fr/de `hyphens: auto` (titles `hyphens: manual`; check hero h1 at 1280 in de). Uppercase only where typed in the markup (marquee word, "SHOW INDEX", "AUDIO"); no `text-transform`.

---

## 8. Fixed facts (brand.md must match; identical in every language)

- **Name / place:** Jikai Audio — a B2B podcast production studio for industrial firms (manufacturers, coatings and materials, logistics, utilities). Studio 2, Calder Works, 14 Foundry Lane, Brennholt (fictional). Founded **2017** by **Noor Abiola** (producer, former trade-magazine editor) and **Tomas Lindgren** (sound engineer) in a former print works. **38** shows and **412** episodes released since 2017. **10 weeks** from discovery recording to episode one; episodes then release fortnightly.
- **Rooms:** Room A (felt-lined, table for 2–4 voices, 4 broadcast microphones), Room B (voice booth, 1–2 voices, 2 microphones) → **6** studio microphones; control room; **1** field kit (2 recorders, 4 lavaliers, 2 shotgun microphones).
- **Hours:** studio Mon–Fri 09:00–18:00; recording sessions start 09:30 or 13:30; discovery recordings Tuesday and Thursday at 10:00 or 14:00; closed weekends and public holidays.
- **Formats (4; hero info bar, H2, Seasons):**
  | # | Format | Voices | Season | Episode length | Price |
  |---|---|---|---|---|---|
  | 01 | Interview | 1 host + 1 guest | 6 episodes | 25–35 min | €7,800 |
  | 02 | Roundtable | 1 host + 3 guests | 6 episodes | 40–50 min | €9,600 |
  | 03 | Narrative | scripted, 4–6 voices | 4 episodes | 18–24 min | €12,400 |
  | 04 | Field recording | on site, crew of two | 4 episodes, 2 site days | 20–30 min | €10,900 |
- **Price list (8 rows; Seasons page table; EUR, VAT excluded):**
  | Item | Unit | Price |
  |---|---|---|
  | Discovery recording (90 min, 10-min pilot) | once, credited to your first season | €390 |
  | Interview season | 6 episodes | €7,800 |
  | Roundtable season | 6 episodes | €9,600 |
  | Narrative season | 4 episodes | €12,400 |
  | Field recording season | 4 episodes, 2 site days | €10,900 |
  | Extra site day (crew of two, within 300 km) | per day | €1,650 |
  | Extra episode (any format) | per episode | from €1,300 |
  | Transcript and clip pack (6 clips) | per episode | €240 |
  Every season includes: brief, guest prep calls, recording, edit, mix to −16 LUFS, transcripts, 6 clips per episode, release on the client's feed. Two revision rounds per episode.
- **Process (6 steps, 3 phases, 10 weeks; H6, How we produce):** I Plan — 1 Discovery recording (week 0) · 2 Season brief & guest list (weeks 1–2). II Record — 3 Research & guest prep (weeks 3–4) · 4 Recording days (weeks 5–6). III Publish — 5 Edit & mix (weeks 7–9) · 6 Release & clip pack (week 10, then fortnightly).
- **Discovery recording:** 90 minutes in Room A; bring one expert and one decision-maker; 20-minute conversation, 10-minute pilot recording, playback and plan; the pilot file and a one-page season sketch within 3 working days; €390 credited to the first season; free cancellation until 2 working days before.
- **People (7):** Noor Abiola — co-founder, executive producer and host; Tomas Lindgren — co-founder, studio lead and sound engineer; Priya Natarajan — series editor (research and guest prep); Jonah Weiss — audio editor and mix; Camille Arnaud — producer, field recordings; Hana Kowalczyk — client desk and bookings; Ruth Mensah — release, transcripts and clips. Teams (People rail): Producers (Noor, Camille), Engineers (Tomas, Jonah), Editors (Priya, Ruth), Client desk (Hana).
- **Shows (6; fictional firms; home shows 1–3):**
  1. "Inside the Seal" — Ostra Valve Works — Interview — #valves #maintenance — 6 episodes, 2025
  2. "Coat Weight" — Merrow Coatings — Roundtable — #coatings #specifiers — 6 episodes, 2025
  3. "Night Shift at Yard 9" — Kettle Line Freight — Field recording — #rail #logistics #operations — 4 episodes, 2026
  4. "Torque Notes" — Haldane Gearboxes — Interview — #gearboxes #distributors — 6 episodes, 2024
  5. "The Grid Room" — Vesta Regional Water — Narrative — #utilities #water — 4 episodes, 2026
  6. "Pallet to Port" — Corran Packaging — Roundtable — #packaging #export — 6 episodes, 2024
- **Stories (3):** (1) Ostra Valve Works, "Inside the Seal", Interview, 6 episodes, March–May 2025; quote by Ingrid Solberg, head of marketing: "Our distributors now ask which episode to send to a new customer. That never happened with a brochure." Small medallions: Episodes 6 · Minutes 31 average · Season 2 booked. (2) Merrow Coatings, "Coat Weight", Roundtable, 6 episodes, autumn 2025 — specifiers and applicators at one table; quote by Daniel Osei, technical sales lead. (3) Kettle Line Freight, "Night Shift at Yard 9", Field recording, 4 episodes, 2 site days, spring 2026 — recorded on the night shift in the yard; quote by Mirela Popescu, operations director. Total story episodes 16.
- **Posts (3; categories Craft / Industry / Studio notes; tags):** (1) 2026-11-25 Craft "How we prepare a guest who has never been on a podcast" — tags interviews, guest-prep (featured P17; the `article` screen); (2) 2026-11-12 Studio notes "Room A gets new felt: what changed in the sound" — tags studio, acoustics (P14); (3) 2026-10-29 Industry "What buyers told us they skip, and what they finish" — tags buyers, listening (P16).
- **Newsletter:** "The Listening Notes" — monthly, first Wednesday, 08:00; one episode breakdown, one recording tip, studio dates.
- **Contact:** hello@jikai-audio.example (general, newsletter fallback recipient); bookings@jikai-audio.example (discovery recordings); +00 20 7946 0412. Tram 4 to Foundry Lane, 3 minutes on foot; 2 visitor parking spaces in the Calder Works yard.

---

## 9. Scroll effects & parallax

Three effect families on home (plus the medallion count): **parallax**, **marquee**, **reveal-left with stagger**. Values from tok(g): aza thumbnail slide ±24px, 720/940ms, `cubic-bezier(.65,0,.25,1)` → in style.css set on the theme scope only CSS variables: `--sp-dist: 24px; --sp-dur: .72s; --sp-ease: cubic-bezier(.65,0,.25,1)`; second-row items `--sp-dur: .94s`. sp-scroll files copied unchanged.

| Effect | sp-* class | Block | Source (reference) | Trigger / time / easing |
|---|---|---|---|---|
| **Parallax — hero (required)** | `sp-parallax` on `ja-hero__photo` (moving layer = `figure>img` P01); panel, info bar, medallions are outside the layer | H1 | aza hero: slow tunnel video moving behind fixed text (tok(g)) | CSS scroll-driven `animation-timeline: view()`, IO + translate3d fallback; `--sp-par: 8%` desktop, **6% at <782px** (kept on mobile); linear |
| **Parallax — reel box** | `sp-parallax` on `ja-reel` (layer = `figure>img` P06), `--sp-par: 10%` (mobile 6%) | H3 (all inner heads use the same class at `--sp-par: 6%`) | aza reel box that grows to full width on scroll (IO + getBoundingClientRect progress, ~600px) — we keep it inset and static (no clip-path on the observed element) and move the photo instead | same as above |
| **Marquee word** | `sp-marquee` on the strip over the reel; duplicate child `aria-hidden="true"` | H3 | aza giant "STUDY/CASE" word crossing the reel box | 30s linear infinite; stops (static, first copy visible) under reduced motion / `?sp-static` / editor |
| **Reveal left + stagger** | `sp-stagger` on the card row, `sp-reveal sp-reveal--left` on each card | H2 four format cards (inside the T2 panel — the panel itself not revealed), H4 three show cards, H5 three reason items, H8 three journal cards | aza thumbnail slide-in 24px (system-thumbnail-motion.js) | IntersectionObserver, 0.72s, `cubic-bezier(.65,0,.25,1)`, 24px, stagger 0.12s |
| Reveal up (headings) | `sp-reveal sp-reveal--up` on the two-tone titles of H2, H4, H5, H6, H8 | — | aza line reveal on headlines (system-line-reveal.js) | 0.72s, 24px |
| **Count + ring trace** (signature T1) | `sp-count` on each medallion figure (no sp-reveal); ring trace is theme CSS: `html.sp-js:not(.sp-no-motion) .ja-ring__trace { animation: ja-trace 1.2s ease-out both }` from `stroke-dashoffset: 327` to `0`, delays 0 / .15s / .3s | H1 info bar, H7 small medallions, inner heads | aza hero rings tracing on load + counters (system-hero-motion.js) | 1.2s easeOutCubic (count), 1.2s ease-out (trace); final state by default, under reduced motion, `?sp-static`, no-JS and in the editor |

- No reveal in the hero (H1) or inner heads, on forms (H9, Book, Contact, Newsletter), the price table, or legal text. The T4 diagram is not revealed (pills are positioned; keep them static). `.sp-reveal` count ≤60% of home blocks' children rule respected (≈16 elements).
- Verify with `check-parallax.mjs` (desktop + mobile ≥6px, 0 under reduced motion; ≥3 reveals hidden before entering; nothing left transparent at the bottom) and auto-gates with `?sp-static`.

---

## 10. Images (17; one STYLE for all)

**Imagery: photo** (stage-a IMAGERY = photo → documentary photography; the reference is photographic: dark stills of immersive rooms and install crews). The row's `photo_direction: low-key` overrides the generic "high-key" default.

STYLE (stage-a string, extended; use exactly this for every image):
`low-key documentary photograph, warm tungsten practicals, deep shadows, felt and walnut, 35 mm grain, no text, no logos, muted desaturated colour grade (wine, charcoal, walnut brown, warm grey; lamp glow soft and pale, never saturated orange), modern international recording studio and industrial sites, diverse adults in plain work clothes, unposed honest moment, calm and focused mood, no letters, no numbers, no signage, no brand marks, no screens with readable content, no Japanese elements`

| id | Subject / composition | Ratio / px | Used on (★ = home) |
|---|---|---|---|
| P01 | **Two hosts at a felt-lined table**, two broadcast microphones on boom arms between them, headphones on, warm table lamp; both people in the **left 46%** of the frame, right half a dark felt wall in shadow (the panel covers it) | 16:9, 2000×1125 | ★ H1 hero |
| P02 | Interview: two people across a small walnut table, one mic each, mid-sentence, side view | 1.93:1, 1200×622 | ★ H2 card 01; Seasons; Shows; About |
| P03 | Roundtable: four people around a round felt table, four mics, one listening with a hand on a cup | 1.93:1, 1200×622 | ★ H2 card 02; Seasons head; Shows |
| P04 | Narrative: a voice performer in a booth reading from a paper script (no legible text) behind a pop filter, lamp light | 1.93:1, 1200×622 | ★ H2 card 03; Seasons; Shows; Studio |
| P05 | Field recording: producer with a handheld recorder and headphones beside a machine in a dim factory hall, engineer speaking | 1.93:1, 1200×622 | ★ H2 card 04; Seasons; Shows; Studio |
| P06 | Control room: mixing desk and monitors (no readable screens) in the foreground, glass window to Room A with two silhouettes at a lamp-lit table | 1.57:1, 2000×1275 | ★ H3 reel; How we produce head; Studio |
| P07 | Valve workshop: engineer beside a large industrial valve on a stand, host holding a handheld mic toward him | 1.96:1, 1200×612 | ★ H4 card 1; Shows; Stories |
| P08 | Coatings lab: three people at a table of grey coated sample panels, two table mics, soft overhead light | 1.96:1, 1200×612 | ★ H4 card 2; Shows; Stories |
| P09 | Rail freight yard at night: producer holding a boom microphone beside a locomotive (no lettering), sodium light muted | 1.96:1, 1200×612 | ★ H4 card 3; Shows head; Stories |
| P10 | Series editor at the felt table with printed interview notes (illegible) and a pencil, lamp | 1.96:1, 1200×612 | ★ H5 reason 1; How we produce; People; About |
| P11 | Audio editor's hands on keyboard and mouse, waveform screen softly out of focus (unreadable) | 1.96:1, 1200×612 | ★ H5 reason 2; How we produce; People; About |
| P12 | Close-up: broadcast microphone and shock mount against a felt wall, lamp bokeh | 1.96:1, 1200×612 | ★ H5 reason 3; Studio; Book; About |
| P13 | Client engineer and host mid-conversation, one laughing, headphones, Room A table, three-quarter view | 3:2, 1600×1067 | ★ H7 story; Seasons; Stories head |
| P14 | Headphones on wall hooks above a rack of coiled cables, warm side light | 1.91:1, 1200×628 | ★ H8 post 2 featured; Studio; People; Contact head |
| P15 | Empty Room A: felt walls, round table, four mics on arms, one lamp on, wide | 21:9, 2000×857 | Studio head; About head |
| P16 | Engineer fitting headphones on a guest and adjusting the mic arm before a take | 1.91:1, 1200×628 | ★ H8 post 3 featured; How we produce; People head; Book head |
| P17 | Walnut table: blank notebook, closed headphones, cup of coffee, morning lamp | 1.91:1, 1200×628 | ★ H8 post 1 featured; Newsletter |

17 images (within 12–18). Home uses 16 (★). Each webp ≤300 KB, ≤2000px; 0 cut-outs. Generate one at a time with `IMAGE_STYLE="<STYLE>" scripts/grok-image.sh`; inspect each with Read; regenerate any frame with legible text, logos, broken hands/faces, neon/RGB podcast-set lighting, saturated orange glow, or style drift. P01 is checked separately for the 46% composition and saturation (run check-first-screen on the hero shot).

---

## 11. Responsive rules

- **390px first screen:** no vertical text; no absolutely positioned labels over text (§3 mobile: photo, panel, info bar all in flow); h1 wraps naturally; no horizontal overflow at 390 and 1280 (marquee strip `overflow: clip` inside the reel box).
- **Price table** (Seasons page) at ≥782px: full container width (1320px max), 3 columns (Item | Unit | Price), price column `white-space: nowrap; text-align: right; min-width: 9rem`, never clipped at 800 or 1280. **Every table at <782px stacks:** each row becomes a block — item (700), then unit on its own line, price right-aligned nowrap on the same line as the unit. Also the formats table on Seasons (if rendered as a table) follows the same rule.
- T2 panel: 4 columns ≥1200; 2×2 600–1199 (dotted dividers: vertical between columns, dotted top border on row 2); 1 column below (dotted top borders), photo full card width 1.93:1. Radius 20 kept; at 390 the panel is full width minus 20px.
- T3 band: rail beside cards ≥1024; below, the rail becomes a horizontal **wrapping** row of icon chips above the cards (no horizontal scroller; wraps to 2 lines), cards 2 columns 600–1023, 1 below.
- H5: right column under the left column <1024; photos full width.
- T4 diagram: ≥1024 as specified; <1024 the circles are hidden and the six pills become an ordered list grouped under three phase headings (I Plan / II Record / III Publish), each pill full width 44px tall, same colours.
- Header tier 2 cells: ≥1200 all seven cells; 782–1199 cells shrink (min-width 0, padding 0 16px); <782 overlay menu.
- Medallions never shrink below 96px; at 390 they are 104px in one row of three.

---

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)

- Read `pipeline/assets/forms/README.md`. Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, its CSS and editor JS unchanged to `assets/`; `require` it in functions.php. Forms are their own block via `shippress_form_slot`; **never in the first screen**; **no sp-reveal** on any form or its wrapper.
- **Contact page** and **Book a discovery recording page** (the booking page): `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`, where `$fallback` is the `ob_start()`-buffered literal outline-pill button: Book page "Write to bookings" → `mailto:bookings@jikai-audio.example?subject=<forms_contact_subject>`; Contact page "Write to the studio" → `mailto:hello@jikai-audio.example`. Fallback keeps its class and href; never a link to /contact/. With CF7/WPForms the plugin form renders; recommended fields for site owners: name, company, email, phone, industry, preferred discovery slot (Tue/Thu 10:00 or 14:00), number of guests, message.
- **Newsletter page** (standalone, not an alias of the posts list) and **home H9** (right column): `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@jikai-audio.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )` (use the theme's real translation helper). Without plugins: required `type=email` field + submit, native mailto POST with the entered address, and the visible notice "Opens your email app to send the request. You are not subscribed until we reply." MailPoet (explicit id) / Mailchimp for WP first; CF7/WPForms only via an explicit newsletter form id. The footer links to the Newsletter page (no second slot).
- **Tokens** (style.css maps theme.json tokens to `--sp-form-*`): light grounds (H9 #F1EFEF, Book/Contact/Newsletter white) — `--sp-form-surface #FFFFFF`, `--sp-form-text #333333`, `--sp-form-border #BDB3B4`, `--sp-form-accent #2B2325`, `--sp-form-on-accent #FFFFFF`, `--sp-form-focus #A3202F` (2px outline, 2px offset), `--sp-form-radius 60px` for submit (reference pill) / `4px` for inputs. Dark grounds (#3A2729 / #1A1214, e.g. if a site owner moves a form into the footer) — surface rgba(241,239,239,.08), text #F1EFEF, border rgba(241,239,239,.35), focus #B7A3A4, accent #F1EFEF, on-accent #2B2325. Error: text + border #A3202F on light / #E3A9AF on dark, message 0.875rem under the field; success: #2E5137 on #E5EEE7 (light) / #CFE3D3 text (dark). Inputs 52px tall, 1rem Karla, label 0.875rem/700 above the field; checkbox/radio 20px with accent #2B2325. Scope CSS to plugin classes and `.sp-newsletter-fallback`; no global input/form selectors.
- **i18n (five languages; semantic keys in inc/i18n/en.php; extract with `L10N_SEMANTIC=1`):** `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email` (fallback label), `forms_contact_subject`, `forms_name`, `forms_company`, `forms_phone`, `forms_industry`, `forms_slot`, `forms_guests`, `forms_message`, `forms_error_required`, `forms_error_email`, `forms_success`. Translate the dynamic block attributes, not only visible pattern text. Pass `form-runtime-check.php` in five languages and `repo-gates.sh forms`.

---

## 13. Home acceptance checklist

1. Dark two-tier header 104px: oxblood 104×104 tile with "Jikai / AUDIO", utility line, white pill "Book a discovery recording", hairline nav cells; exactly one navigation block.
2. P01 full-bleed from edge to edge between header and info bar: two hosts with mics at a felt table in the left 46%, low-key, lamp; parallax moves the photo only.
3. Solid #3A2729 panel docked bottom-right (x 46%→100%, bottom flush on the info bar), carrying format line, two-tone h1 at 4.5rem (mauve / light), lede, outline pill + 60px disc, underlined division line. No text on the photo.
4. #1A1214 info bar 160px: three 124px tick-ring medallions (38 / 412 / 10) with traced mauve rings and counts; four format cells with numerals, underlined serif names, dotted dividers. All in 1440×900.
5. Problem head with 304px label column + two-tone title + arrow disc; rounded #F1EFEF r20 panel with four 270×140 photo cards, dotted dividers, underlined titles, prices matching §8, numerals 01–04.
6. Inset reel box (80px inset) with P06 in parallax and "BUYERS LISTEN /" marquee in mauve.
7. #3A2729 show index: 304px icon rail with oxblood-outlined active row, three cards with underlined titles, pill tags and #hash links, "All 38 shows" pill + disc.
8. #F1EFEF reasons panel with 40px top corners overlapping the dark band; narrative ¶2–¶3 left; three 415×212 photo reasons right.
9. White panel with 40px corners: three overlapping circles (dark / oxblood / pale outlines) with six cascading pills (pill 4 oxblood) and the method column right.
10. Client story with P13, italic serif quote and three 88px medallions.
11. Journal: two-tone head, pill filters, 3 post cards with featured images, category pill, #hash tags.
12. Book / Listening Notes split with a working newsletter slot (email + submit + notice) without plugins; no reveal on it.
13. 16 distinct photos on home, no repeats, no cut-outs; first-screen saturated share ≤5%.
14. auto-gates pass at 390/800/1280 (`?sp-static`); check-parallax passes desktop + mobile; no horizontal overflow; reduced motion, `?sp-static` and no-JS show final states (rings fully traced, counts final, marquee static).
15. All numbers equal §8 (38 shows, 412 episodes, 10 weeks, formats, prices, slots).

---

## 14. Similarity table (target ≈80%; values from `reference-tokens.md`)

| Dimension | Reference (token) | This theme |
|---|---|---|
| Dark ground | #000 hero, #3B3535 works band ~38% (a) | #1A1214 header/bar/footer + #3A2729 panel/band ≈34% |
| Light ground / panels | #FFFFFF ~45%, #EFEFEF panels (a) | #FFFFFF ~38%, #F1EFEF ~17% |
| Text | #333333 (a) | #333333 body, #2B2325 headings |
| Accent | mauve #B2A0A0 ~2%, second part of titles (a) | #B7A3A4 on dark / #958081 on light ~3%, second part of titles, ring traces, marquee |
| Point | signal red #D0021B ~4% first screen: logo tile, header cell, menu disc (a) | oxblood #A3202F ≈0.8% first screen: logo tile, active nav cell, active rail outline, recording pill |
| First-screen saturation | ≈4% (a) | ≤5% |
| Header | two tiers 50 + 80px, red tile 160×130, hairline cells 160px (c) | two tiers 48 + 56px, oxblood tile 104×104, hairline cells ≥150px |
| Hero | full-bleed dark video, headline bottom-right on the image (e) | full-bleed low-key photo; headline bottom-right on a solid docked panel (row hero_text) |
| Hero headline | 60/72, three lines two-tone mauve/white (b) | Source Serif 4 72/79, two-tone mauve/light |
| Medallions | 124px, dotted tick ring, drawn trace, 48px bold figure, tiny label + unit (f)(g) | 124px, dotted tick ring, drawn trace, 44px serif 600 figure, tiny label + unit |
| Pill + disc | pill 303×60 r60 outline + 60px disc (d) | pill h60 r60 outline + 60px disc |
| Hover | scale 0.38s cubic-bezier(.165,.84,.44,1) (g) | same |
| Section label column | 304px + 30 gap, hairline (c) | 304px + 30 gap, hairline |
| Section padding | 100 top / 170–210 bottom (c) | 100–140 top / 120–170 bottom |
| Container | 1320, x 60–1380 (c) | 1320, 60px gutters |
| Section title | ≈40px bold, 2 lines, part 2 mauve (b) | 44px serif 600, 2 lines, part 2 mauve |
| Card title | 20/28 bold underlined (b) | 22/31 serif 600 underlined (offset 6px) |
| Body | 14/24.5 (b) | 16/29.6 body; 14/24.5 card text |
| Service panel | #EFEFEF r20, 1px #DDD, four 270×140 cards, dotted dividers, 01–04 (d)(e) | #F1EFEF r20, 1px #DDD, four 270×140 cards, dotted dividers, 01–04 |
| Works index | 304px icon rail, active outlined red, cards 303×155 r4, underlined title, pill tag, #hashes, #3B3535 (c)(e)(f) | 304px icon rail, active outlined oxblood, cards 1.96:1 r4, underlined title, pill tag, #hashes, #3A2729 |
| Panel overlap | top corners 40px over the previous band (d) | 40px top corners, −40px overlap (H5, H6, H9) |
| Process | three overlapping circles, 6 cascading pills, one red (d) | three overlapping circles Ø340, 6 cascading pills, pill 4 oxblood |
| Reel box | 1280×816 inset 80px, grows to full width, marquee word ≈96px mauve (e)(g) | 1280×816 inset 80px, static box with parallax photo, marquee word 96px mauve |
| Image radius / masks | 0–4px, no masks (e) | 0 (hero, reel), 2px (T2 cards), 4px (cards, reasons, story) |
| Image ratios | 2:1, 3:2, 1.93:1, 1.96:1 (e) | 16:9 hero, 1.57:1 reel, 1.93:1, 1.96:1, 3:2 |
| Shadows | none (d) | none |
| Motion — hero | ring trace + count on load, slow video (g) | ring trace 1.2s + `sp-count`, photo `sp-parallax` 8% |
| Motion — cards | slide ±24px, 720/940ms, cubic-bezier(.65,0,.25,1) (g) | `sp-reveal--left` 24px, .72s/.94s, same curve, stagger .12s |
| Motion — headlines | line reveal (g) | `sp-reveal--up` .72s |
| Smooth scroll / carousels | Lenis, Splide (g) | not used (rules) |
| Imagery | dark documentary stills of rooms and crews (e) | low-key documentary stills of recording rooms, plants and crews |
