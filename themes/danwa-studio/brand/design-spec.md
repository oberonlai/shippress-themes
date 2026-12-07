# Danwa Studio: design spec (stage 1, binding for implementation)

Slug `danwa-studio`, executive speechwriter for listed-company chairs, type **business** (WooCommerce compatible, not required). Row b49-2: archetype editorial-magazine, hero framed-window, nav **centered**, page structure **narrative-problem-method-proof**, palette_energy **quiet**, font direction **serif** (Instrument Serif / Figtree; CJK headings Noto Serif TC / Noto Serif JP).

Reference: **KIRINK** https://media.kirinholdings.com/ (corporate editorial magazine; tokens RT(a)–RT(g) = `brand/reference-tokens.md`). Secondary: **NB** https://nbgcp.com/ (serif words as the visual, fixed right-edge index). Screens in `brand/ref/`.

**Imagery: photo** (stage-a IMAGERY = photo; the reference is led by documentary photographs). Real photography, 35 mm film grain. We borrow structure, techniques, colour relationships, measurements and the key-visual concept; we never copy the reference's photos, illustrations, copy, logo or whole-page layout.

---

## 0. Fixed brand facts (identical on every page and in every language)

- **Danwa Studio**, speechwriting studio for chairs of listed companies. Founded **2012**. Address **3F, 27 Harrow Quay, Kestermouth** (fictional, international-neutral). Phone **+00 20 7418 3305**. Email `briefings@danwastudio.example` (the one mailto everywhere).
- Hours: **Mon–Fri 08:30–18:30**; results-season desk (late Jan–mid Mar, late Jul–Aug) also **Sat 09:00–13:00** by appointment. Closed Sun.
- Stats row (hero, About): **212** speeches · **14** seasons · **9** boards (current retained boards). Same numbers everywhere.
- Named people (**7**, fictional, no real credentials):
  1. **Isolde Varga** — founder, lead writer; results-day statements.
  2. **Tomás Okafor** — senior writer; AGM addresses.
  3. **Priya Raman** — writer; difficult-news statements and handovers.
  4. **Jonah Feld** — voice coach; read-aloud rehearsals.
  5. **Mireille Santos** — numbers desk; checks every figure against the filing.
  6. **Ana Lindgren** — language desk; versions in five languages.
  7. **Samuel Adeyemi** — studio manager; briefings, confidentiality, diaries.
- **Fees (6 items, EUR in every language, excl. VAT)**:
  | Item | Scope | Price |
  |---|---|---|
  | First briefing call | 45 min, under NDA | Free |
  | Single address | up to 12 min spoken, 2 drafts | €4,800 |
  | AGM address | address + 2 rehearsals | €7,200 |
  | Results-day pack | chair's statement, analyst-call opener, Q&A lines | €9,500 |
  | Read-aloud rehearsal | 90 min with Jonah Feld | €650 |
  | Season retainer | 2 results days + AGM, one writer | €24,000 |
  Note line wherever fees appear: "Fees exclude VAT. A signed confidentiality agreement comes before the first briefing."
- **Process (5, written as prose rows, never a step grid or vertical timeline)**: **Briefing** (60 min with the chair) → **Listening** (2 recorded conversations) → **Draft** (within 5 working days) → **Read-aloud** (2 rehearsals, line edits) → **Results day** (writer on call from 06:00).
- **Method (3)**: **Listen** · **Write for the mouth** · **Rehearse**.
- **Cases (4, anonymised, fictional companies; dated as results days; no claims of outcomes or share price)**:
  1. **Dec. 03 2026 — A logistics group: a new chair's first results day.** (Isolde)
  2. **Nov. 04 2026 — An AGM after a profit warning.** (Tomás)
  3. **Oct. 28 2026 — A founder-chair hands over.** (Priya)
  4. **Sep. 16 2026 — A capital-markets day in two languages.** (Ana, Jonah)
- No guaranteed results, real companies, real media, awards or statistics beyond the three stats above.

---

## 1. Signature techniques (three; obvious at a glance; not to be diluted)

### T1. Dated masthead over a film-strip (KIRINK first screen; RT(c), RT(f))
- **Reference:** under an 80 px sticky bar, a ≈180 px masthead row of 3 cells split by 1 px vertical hairlines at x 357 and x 1067: left a date stack (underlined month "Dec.", day numeral ≈40 px bold, year in a small outlined pill), centre a giant wordmark (≈520×60), right an edition note. A dotted 1 px rule at y 263, then a slide strip from y 288: slide 945×640 (1.48:1), r 12, gap 32, page margin 32, the next slide peeking at the right edge; outlined stadium arrows 48×32 bottom-left on the photo.
- **Ours (home hero):** identical geometry (§3). Wordmark "Danwa" in Instrument Serif; date stack shows the next results day "Dec. / 03 / (2026)"; right cell "Briefings by invitation" + mailto line.
- **Inner pages:** every inner page head is the same masthead row (date stack = page's last-updated month, centre = page title in Instrument Serif 4.25rem instead of the wordmark, right = one-line page note) + one strip of 2 film frames (945×640 + peeking second frame) — About, Approach, Services, Speeches, Fees, Contact, Newsletter.
- **Not to dilute:** both vertical hairlines and the dotted rule must be visible; the second frame must be cut by the viewport edge (≥ 300 px visible at 1440); frames keep r 12 and 1.48:1; date stack keeps the outlined year pill.

### T2. Date-stack desk rows (KIRINK article list; RT(f))
- **Reference:** rows with a 60 px date stack at left (underlined "Dec.", 40 px bold day, 12 px year), a 144×96 3:2 thumb r 10, a bracket label "( Category )" with a 6 px coloured dot, a 2-line headline, dotted tag pills, dotted 1 px separators; 2 columns at desktop, 147 px row height.
- **Ours:** home "From the desk" (4 cases, 2×2), Speeches page (4 cases + archive list), Notes/news list (every post row), single article head (date stack beside H1), Newsletter page (back issues). Bracket labels use our categories "( Results day )", "( AGM )", "( Handover )", "( Capital-markets day )".
- **Not to dilute:** the date stack is a separate left column (not a line of meta text); dotted separators, not solid; bracket label with dot always present.

### T3. Tab-head card with dotted leader and dotted pills (KIRINK feature cards; RT(d))
- **Reference:** a 32 px tinted strip on top of the photo: label left, dotted leader, series name right; under the headline stadium pills with dotted outlines, 11 px text.
- **Ours:** home Method (3 cards: "Method 01 ········ Listen"), Services page (6 service cards), Studio page (people rows' portraits of the studio, not faces), Fees page (retainer feature card). Strip tints: `#A8D1E7` (pale blue) for method/services, `#E3DC4C` (yellow) only for the retainer card and the newsletter card.
- **Not to dilute:** strip exactly 32 px with dotted leader; it sits flush on the photo top edge (photo radius 0 at top, 12 at bottom); pills are dotted, not solid.

Support (light, not a signature): fixed right-edge text index from NB, 6 lines, 13 px Figtree, right-aligned at x ≥1373, only on **≥1280 px** on About and Approach (static links to sections; no scroll highlighting). Hidden below 1280.

---

## 2. Key visual concept

**(1) Reference first screen, story, motion.** KIRINK draws a magazine masthead (date column, giant wordmark, edition line, hairlines) above a large executive photograph in a horizontal slider whose next slide peeks in from the right, beside a dated "new articles" desk, with thin colour stripes at the viewport edges. Story: the company as a magazine edited every day, with a person and a voice at the centre of the desk. Signature motion: slides drift horizontally with the neighbour peeking; the wordmark collapses into the sticky bar on scroll; a keyword strip marquees.

**(2) Our translation.** The masthead of a results day at a speechwriter's desk. The strip shows the work behind the chair's voice in film grain: a marked-up speech draft on a dark wood desk, the printed pages on a lectern in an empty hall, the boardroom podium before the presentation. Same composition (masthead → film strip with a peeking frame → text below), same motion (slow horizontal drift of the strip), same image type (documentary photography). Headline under the picture; the "desk" becomes a stats row of speeches, seasons, boards.

**(3) KV checklist (all in the first screen, all visible at 1440×900 and 390×844):**

| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Date stack (month / day / year pill) | "Dec. / 03 / (2026)" + micro-label "Next results day" | masthead left cell (x 32–357) | none | — |
| 2 | Giant wordmark between hairlines | "Danwa" Instrument Serif 8.5rem, centred, hairlines at 1/4 and 3/4 | masthead centre | header shows small wordmark only after the masthead scrolls out (pure CSS sticky; no listener) | — |
| 3 | Edition note | "Briefings by invitation" + mailto link | masthead right cell | none | — |
| 4 | Slide strip with peeking neighbour + stadium arrows | 3 film frames 945×640 r 12, gap 32, 4th (copy) peeking; two outlined stadium pills bottom-left of frame 1: "[01 / 03]" and "→" link to /speeches/ | y ≈ 288–928 at 1440 | `sp-marquee` drift, 120 s linear, paused on hover/focus | 01 hero-draft, 02 hero-lectern, 03 hero-podium |
| 5 | Headline + row below photo | H1 left under the strip + 2-line lede | below strip | none (hero, no reveal) | — |
| 6 | Dated desk / numbers | stats row 212 / 14 / 9 in 3 cells, dotted separators | hero foot | none (static) | — |
| 7 | Edge colour stripes | 6 px graphite stripe at left edge, 6 px `#A8D1E7` at right edge, full height | viewport edges | none | — |

At 390 px the strip shows one frame at 86vw with the next frame peeking 10vw; H1 and stats row follow; the first screen must show masthead + frame + start of H1.

---

## 3. First screen

**hero_composition: strip · hero_text: below-photo · hero_footer: stats-row · hero_fingerprint: strip/below-photo/stats-row**

- **strip:** the picture is a horizontal row of film frames, not a full-bleed cover. Frames 945×640 (1.48:1, `object-fit:cover`, r 12, no overlay text), gap 32, left margin 32, row overflows the viewport to the right (clip, no horizontal page scroll; wrapper `overflow:clip`). Frame captions in brackets under each frame are not used; frame numbers "[01]" sit in the stadium pill only.
- **below-photo:** H1 sits under the strip, left at x 32, max-width 14em, margin-top 48 px; lede to its right at desktop (grid 7/5), under it on mobile. No text over any photo except the two stadium pills.
- **stats-row:** 3 cells across the full content width, separated by 1 px dotted vertical rules, top dotted rule: big number (Instrument Serif 4.25rem) + label (Figtree 0.75rem uppercase 0.14em): "212 / speeches written", "14 / results seasons", "9 / boards on retainer". Then the hero ends (padding-bottom 64 px).
- Order top→bottom at 1440: sticky header 80 → masthead 180 (date | wordmark | note) → dotted rule → strip y 288–928 → H1 + lede → stats row.
- H1 copy: "A chair should sound like themselves on results day." Lede (≈35 words): who we write for, that every line is read aloud before it is final, one way to begin (send a briefing).
- No form, table, search box in the first screen. No sp-reveal in the hero.

---

## 4. Home blocks (order fixed)

| # | Block | Purpose / layout | Photos | Copy |
|---|---|---|---|---|
| 0 | Header (nav centred) | 80 px sticky, `#E5E5E0`, dotted bottom rule; left: language switcher pills (outlined stadium), centre: Approach · Services · Speeches · Fees · Studio · Notes, right: black stadium button "Send a briefing" (graphite `#3E4650`) | — | — |
| 1 | Hero (T1) | §3 | 01, 02, 03 | H1 + 35-word lede + stats |
| 2 | Keyword strip | `#E5E5E0` band 96 px, dotted stadium pills "# Results day # AGM # Analyst call # Handover # Profit warning # Capital-markets day # Read-aloud" — `sp-marquee` 40 s; outlined arrow circles 48 px at both ends link to /services/ | — | labels |
| 3 | Problem: "Written to be read, then spoken once" | 7/5 grid: left 3 paragraphs (≈140 words, narrative); right portrait 4:5 photo with T3 tab-head "Problem ······ The voice" | 04 chair-reading | 140 words |
| 4 | From the desk (T2, proof) | H2 left + 4 date-stack rows 2×2, dotted separators; link "All speeches" | 05, 06, 07, 08 thumbs | 4 × 2-line heads |
| 5 | Method (T3) | 3 tab-head cards in a row (1/3 each), photo 4:3, H3, 50 words, dotted pills | 09, 10, 11 | 3 × 50 words |
| 6 | Parallax band | full-bleed 21:9 (min-height 560 px) podium photo `sp-parallax`; foreground static quote panel `#FAFAF7` 520 px wide bottom-left with dotted border: one-sentence principle + "— Isolde Varga, founder" | 12 parallax-podium | 1 sentence |
| 7 | Process (prose rows) | 5 rows: bold name + duration in a 160 px left column, sentence right, dotted separators (not a grid, not a timeline) | — | 5 sentences |
| 8 | Fees | full-width price table 6 rows (no reveal) + note line + link to Fees | — | table |
| 9 | Studio colophon | left 5/12 photo 3:2 of the studio interior; right a credits list "Role ······ Name" for 7 people (dotted leaders, T3 echo) | 13 studio-interior | 7 lines + 40 words |
| 10 | Notes + newsletter | left 3 latest posts as compact date-stack rows; right `#E5E5E0` panel with yellow T3 strip "Letter ······ Monthly" + newsletter `shippress_form_slot` | — | 30 words |
| 11 | Send a briefing | graphite `#3E4650` band, white Instrument Serif 3rem line + mailto button (outlined white stadium) + address/hours | — | 40 words |
| 12 | Footer | `#E5E5E0`, wordmark 4.25rem, 3 link columns, address, hours, dotted top rule | — | — |

Home photo positions: **13** (01–13). Home ≥ 250 English words, ≥ 3 narrative paragraphs (blocks 3, 5, 9).

### Compared with recent themes
| Theme | Order | Ours differs because |
|---|---|---|
| Enshu Academy | full-bleed hero + tick strip + booking bar → drill stage → masonry → ghost band → facilitators → cohorts → journal → letter | no full-bleed hero, no masonry, no people grid; strip + masthead + dated rows |
| Henshu Studio | split-photo-right hero + masthead logo row → note → case essays ×3 → dark shelf → horizontal flat-plan → press band → commission | no split hero, no long case essays, no dark shelf; cases as 2×2 date-stack rows, process as prose rows |
| Shokan Studio | circle photo + stamps + giant numeral → bubbles → offer cards → node map | no circles/stamps/node map |
| Kikaku Office | slit-to-window hero → dashed-spine story → device-frame band | no slit mask, no spine, no device frames |

---

## 5. Inner pages (all with the T1 masthead head)

1. **Approach** (`/approach/`): problem → method → proof narrative; 3 method sections each with a T3 card (09, 10, 11); fixed right index ≥1280. 
2. **Services** (`/services/`): 6 T3 cards (2 rows of 3): Results-day statement, AGM address, Analyst-call opener, Handover speech, Difficult-news statement, Five-language versions; strip images 14, 01.
3. **Speeches** (`/speeches/`): 4 cases as T2 rows with longer 120-word summaries, then a back-list of 8 text-only dated rows (no thumbs); head strip 07, 02.
4. **Fees** (`/fees/`): full price table, note, retainer T3 card (yellow strip), cancellation and confidentiality text; head strip 14, 05.
5. **Studio / About** (`/studio/`): story since 2012, stats row (212/14/9), colophon of 7 people with 2-line bios (no portrait grid), a day at the studio (the "daily routine"); head 13, 16; right index ≥1280.
6. **First briefing** (`/briefing/`, booking): the 5 process rows in full, what to send, NDA note, `shippress_form_slot` kind contact + mailto fallback; head 15, 09.
7. **Contact** (`/contact/`): address, hours, phone, map-free directions text, `shippress_form_slot` contact + mailto fallback; head 15, 13.
8. **Newsletter** (`/newsletter/`, "The Letter"): standalone subscribe page, monthly notes on speaking; newsletter slot; 3 back issues as T2 rows; head 16, 10.
9. **Notes** (posts page, empty content, role `posts`): archive of T2 rows.
10. **Article** (single): T2 date stack beside H1, featured image 1.48:1 r 12, bracket category label, dotted tag pills.
11. **Category / Tag** archives: masthead head with "( Category )" bracket, T2 rows.
12. **Confidentiality & FAQ** (`/confidentiality/`): 8 Q&As, plain text, no reveal.

Demo posts: 6 Notes (categories Results day, AGM, Craft; tags e.g. read-aloud, numbers, translation).

---

## 6. Colour (quiet; ref values, ±5% lightness only)

| Role | Hex | Share | Source |
|---|---|---|---|
| Page ground | `#FAFAF6` | 45% | RT(a) `#FFFFFB` −2% L (pure near-white glared next to film photos) |
| Masthead / header / bands wash | `#E5E5E0` | 22% | RT(a) exact |
| Photos | — | 25% | — |
| Ink | `#111214` | 4% | RT(a) `#000000` +5% L |
| Primary dark (buttons, CTA band, left stripe) | `#3E4650` | 3% | row hex (graphite) — replaces ref's black buttons; quiet row needs a named dark |
| Tab strip / right stripe | `#A8D1E7` | ≤1% | RT(a) exact |
| Tab strip (retainer, letter) | `#E3DC4C` | ≤0.5% | RT(a) exact; never in first screen |
| Bracket dot | `#D63A2A` | dots only | RT(a) exact |
| Muted text | `#5B616A` | — | ink at 70% on ground |

First-screen saturated share cap: **≤ 4%** (= min(30%, ref 4.3%)); expected ≈ 2%. Check with `scripts/check-first-screen.py`.

---

## 7. Type

- Direction **serif**. Display: `"Instrument Serif", "Noto Serif TC", "Noto Serif JP", Georgia, serif` (zh-TW: `:root:lang(zh*)` display stack starts `"Instrument Serif", "Noto Serif TC"`; ja: `"Instrument Serif", "Noto Serif JP"`). Body: `"Figtree", system-ui, -apple-system, "Segoe UI", sans-serif`; zh/ja body uses system CJK (`"PingFang TC","Microsoft JhengHei"` / `"Hiragino Sans","Yu Gothic"`) — not the bundled serif fonts.
- All fonts via theme.json `fontFamilies` + `fontFace` (woff2 in assets/fonts, incl. zh-TW and ja subsets as Hokuto/Hada); editor and front identical; copy `shared/inc/editor-lang.php` because style.css uses `:lang(`.
- Sizes (theme.json): wordmark `8.5rem` (clamp(4.5rem, 9vw, 8.5rem), lh 0.95, ls −0.01em) — **max ≥ 4.25rem ✓**; H1 clamp(2.75rem, 4.8vw, 4.5rem)/1.05; stats numbers 4.25rem/1; H2 2.5rem/1.15 (ref 32/40 scaled for the lighter serif, RT(b)); H3 1.5rem/1.25; body 1rem/1.5 (ref 16/24); small 0.875rem; micro-labels and pills 0.6875rem (11 px, RT(d)) uppercase 0.14em Figtree 600. Date stack: month 1.125rem Figtree underlined, day 2.5rem Figtree 700, year 0.75rem in outlined pill (RT(b)). Instrument Serif weight 400 only (plus italic for quotes).
- CJK: sizes ×0.75 for display, body line-height 1.85; fr/de `hyphens:auto`.

---

## 8. Spacing, radius, decoration, motion (from tokens)

- Content width 1376 (margin 32 at 1440, RT(c)); section padding top 160 / bottom 120 desktop, 80/64 mobile; header 80; masthead 180; row height ≈147 (desk).
- Radius: frames and feature photos 12; thumbs 10; buttons/pills 999 (stadium); T3 photo top 0. No shadows.
- Borders: 1 px dotted `#111214` for rules, row separators, pills, quote panel; 1 px solid only for the masthead vertical hairlines.
- Bracket label: "( Label )" with 6 px `#D63A2A` dot (written in markup, not CSS content). Arrow circle 28 px outlined at row ends; stadium arrows 48×32.

### Scroll effects (3 per page max)
| Effect | Source (trigger / time / easing) | Our class | Where |
|---|---|---|---|
| Strip drift | KIRINK Splide autoplay, slides drift ≈0.6–0.8 s each, ease-in-out | `sp-marquee` (animation-duration overridden to 120 s hero / 40 s keyword strip, linear; pause on `:hover`/`:focus-within`) | hero strip, keyword strip (block 2) |
| Desk rows enter | KIRINK rows on view, ≈0.6 s, 24 px up, stagger 80 ms (RT(g)) | `sp-stagger` + `sp-reveal sp-reveal--up` (`--sp-dist:24px; --sp-dur:.7s; --sp-ease:cubic-bezier(.22,.61,.36,1)`) | blocks 3 (text column), 4 (4 rows), 5 (3 cards), 9 (credits); inner T2 lists |
| Parallax | NB posters rising over each other (scroll, ≈0.8 s ease-out) | `sp-parallax` | block 6 |
Not used: sp-count (3-effect cap; stats stay static), wordmark collapse listener. No reveal on hero, forms, fee table, FAQ.

### Parallax (required)
Block 6: outer Cover `sp-parallax`, background image **12 parallax-podium**, `--sp-par: 10%` desktop, `6%` at ≤781 px (still moving). Foreground quote panel is outside the moving layer. Reference counterpart: NB's stacked posters sliding over the previous one. Inner: About head strip frame 2 may use `--sp-par: 6%` (optional).

---

## 9. Responsive

- 390 px: masthead becomes 2 rows (wordmark row full width 4.5rem; date stack + note on one row below), no vertical text, no absolutely positioned labels over text; strip frame 86vw with 10vw peek; stadium pills sit below the frame (not over the H1); stats row stays 3 cells (number 2.5rem) or stacks if < 360.
- Price table: at ≥782 px full content width, columns Item / Scope / Price, price column `white-space:nowrap; text-align:right`, never clipped. At < 782 px every table becomes stacked rows (item, scope, price on separate lines).
- No horizontal page scroll at 390 and 1280 (strip wrappers `overflow:clip`). Right index hidden < 1280.

---

## 10. Images (16, one STYLE)

**STYLE:** `Real documentary photograph, 35mm film, visible fine film grain, soft halation around highlights, mid-to-low-key natural window light with clean paper whites, muted graphite and dark walnut wood tones, cool neutral palette, shallow depth of field, quiet editorial mood, modern international interiors, diverse adults, no Japanese elements, no readable text, no logos, no brands, no watermark.`

| # | File | Subject / composition | Ratio | Used (page · block) |
|---|---|---|---|---|
| 01 | hero-draft.webp | top-down marked-up speech pages on dark wood desk, fountain pen, illegible pencil marks | 1.48:1 | **Home hero**; Services head |
| 02 | hero-lectern.webp | printed pages on a wooden lectern, empty hall, low angle | 1.48:1 | **Home hero**; Speeches head |
| 03 | hero-podium.webp | empty boardroom with podium and water glass, morning light | 1.48:1 | **Home hero** |
| 04 | chair-reading.webp | senior executive (60s) reading pages aloud by a window, soft profile | 4:5 | **Home 3** |
| 05 | case-logistics.webp | annual report open with pencil marks, coffee cup | 3:2 | **Home 4**; Fees head |
| 06 | case-agm.webp | table microphone and pages in an AGM hall | 3:2 | **Home 4** |
| 07 | case-handover.webp | older woman and younger man reviewing pages at a desk, hands focus | 3:2 | **Home 4**; Speeches head |
| 08 | case-cmd.webp | empty auditorium seats lit by projector glow | 3:2 | **Home 4** |
| 09 | method-listen.webp | audio recorder and notebook between two cups | 4:3 | **Home 5**; Approach; Briefing head |
| 10 | method-write.webp | close-up of hand marking breath pauses on printed paragraph (blurred text) | 4:3 | **Home 5**; Approach; Newsletter head |
| 11 | method-rehearse.webp | person rehearsing at a lectern, back view, empty room | 4:3 | **Home 5**; Approach |
| 12 | parallax-podium.webp | wide stage podium, single spotlight, dark hall | 21:9 | **Home 6** |
| 13 | studio-interior.webp | writing studio, walnut desks, shelves, tall window | 3:2 | **Home 9**; Studio head; Contact head |
| 14 | fees-desk.webp | envelope, stopwatch, stacked paper on desk | 1.48:1 | Services head; Fees head |
| 15 | studio-door.webp | quiet stair and door to a studio, brass handle | 1.48:1 | Contact head; Briefing head |
| 16 | notes-window.webp | desk lamp by a rainy window, notebook | 1.48:1 | Studio head; Newsletter head |

Each ≤ 300 KB, ≤ 2000 px; check every image for text, logos, broken faces/hands; no repeats on one page.

---

## 11. Forms (contract v1)

- Copy `pipeline/assets/forms/shippress-forms.php` → `inc/`, CSS/editor JS → `assets/`, require in functions.php.
- **Contact** (`/contact/`) and **First briefing** (`/briefing/`): `shippress_form_slot( kind contact )` in the right column under the address block; fallback = the existing mailto button "Send a briefing" → `mailto:briefings@danwastudio.example` (buffered literal markup). CF7/WPForms fields when present: name, company, role, email, phone (optional), date of the address, message, consent checkbox.
- **Newsletter** (`/newsletter/`, standalone) and **home block 10** + **footer** subscribe strip: `kind newsletter`, email (required) + submit, MailPoet / MC4WP first, CF7/WPForms only with an explicit newsletter form id; no-plugin fallback = native mailto POST with notice "Opens your email app. Send the request to subscribe; you are not subscribed yet."
- Keys in inc/i18n/en.php: `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, plus contact labels; all five languages (en, zh-TW, ja, fr, de), `L10N_SEMANTIC=1`.
- Tokens → `--sp-form-*`: light: bg `#FAFAF6`, field bg `#FFFFFF`, border 1 px dotted `#111214`, text `#111214`, radius 999 (inputs) / 12 (textarea), button `#3E4650` text white; focus ring 2 px `#3E4650` offset 2; error `#B3261E`, success `#3E6B4F`. Dark (footer/CTA on `#3E4650`): field bg `#FAFAF6`, button outlined white, focus ring `#A8D1E7`.
- No reveal on forms; no form in the home first screen.

---

## 12. Similarity table (target ≈ 80%)

| Dimension | Reference | Ours |
|---|---|---|
| Wash / ground | `#E5E5E0` / `#FFFFFB` | `#E5E5E0` / `#FAFAF6` |
| Ink / button | `#000` / black stadium | `#111214` / graphite `#3E4650` stadium |
| Accents | `#A8D1E7`, `#E3DC4C`, red dot `#D63A2A` | same three, smaller area |
| Header | 80 px sticky, dotted bottom rule | same |
| Masthead | 180 px, hairlines x 357/1067, dotted rule y 263 | same |
| Strip | 945×640 r 12, gap 32, peek, margin 32 | same |
| Arrows | stadium 48×32 outlined | same |
| Rows | date stack 60 px, thumb 144×96 r 10, dotted rows 147 px | same |
| Tab head | 32 px tinted strip + dotted leader | same |
| Pills | dotted stadium, 11 px | same |
| Body | 16/24 | 16/24 Figtree |
| Section head | 32/40 bold sans | 40/46 Instrument Serif (serif row) |
| Motion | slide autoplay, rows 0.6 s 24 px, marquee | marquee, rows 0.7 s 24 px stagger 80 ms, parallax 10% |
| Edge stripes | multi-hue 6–14 px | 6 px graphite left + pale blue right |
| Imagery | documentary colour photos | documentary film-grain photos |

---

## 13. Home acceptance checklist

- [ ] First screen = masthead (date | wordmark | note, hairlines, dotted rule) + film strip with peeking frame + H1 below + stats row 212/14/9; KV items 1–7 visible.
- [ ] No text over photos except the two stadium pills; no full-bleed overlay hero.
- [ ] Blocks 0–12 in order; 13 photo positions, no duplicate image.
- [ ] T1, T2, T3 each obvious on home and on ≥4 inner pages.
- [ ] sp-marquee (hero + keyword strip), sp-reveal/stagger (≥3 hidden before view), sp-parallax block 6 (`--sp-par:10%`, 6% mobile); `check-parallax.mjs` passes; reduced-motion static.
- [ ] Fee table full width ≥782, price nowrap right; stacked < 782.
- [ ] 390 px: no overlap, no vertical labels, no horizontal scroll.
- [ ] First-screen saturation ≤ 4%; theme.json max size 8.5rem; editor fonts = front fonts.
- [ ] Newsletter slot in block 10 and footer; mailto fallback works without plugins.
- [ ] ≥250 English words, numbers match §0.
