# Hatsugen Studio — design spec (stage 1, binding for build)

Row b55-2 · type landing · track personal-brand · palette_energy quiet · font_direction serif · IMAGERY photo (low-key).
Reference (only): https://www.tbsradio.jp/ — screens brand/ref/tbs-first.png, tbs-top.png, scroll-tbs-900/1800/2700.png; tokens brand/reference-tokens.md (cited below as `tok(a)…tok(g)`).
Industry: a media trainer for listed-company spokespeople (CFOs, IR heads, founders) who rehearse on camera before results days, AGMs and hard interviews. Landing page: one long home with an anchor menu and ONE repeated CTA, **Book a rehearsal** (→ /booking/).

---

## 1. Signature techniques (borrowed, must be obvious)

### S1 — Studio clock rail (tbsradio.jp first screen, ref/tbs-first.png, tbs-top.png)
- **Reference:** a ~100px left rail on the first screen: "previous program" chevron up, date "2026 / 12 / 15 TUESDAY", hour and minute stacked as two 62px white numerals with a two-dot colon between them, "next program" chevron down. Beside it, a stack of programme cards; the on-air card is fully lit, neighbours dim to ~45%.
- **Ours:** a rail (120px desktop) holding `previous session ⌃` · `MON / REHEARSAL DAY` · `09` · `••` · `00` · `next session ⌄`. Numerals Instrument Serif 4.5rem, colour #EDEFF1, stacked, the colon is two 8px round dots (#D4484C for the top dot, #EDEFF1 bottom — the only red besides the ON AIR tag).
- **Where on home:** (a) hero left panel, static (hero takes no reveal); (b) section 3 "The rehearsal day" as a **sticky** rail (position: sticky; top: 120px) beside four stacked session cards; digits use `sp-count` and change per card (09:00 / 11:30 / 14:00 / 16:00 — each card carries its own small rail numeral; the sticky rail shows 09 •• 00 and counts in).
- **Shape/ratio/contrast:** rail width 120px desktop, numerals 4.5rem/1, dots 8px, gap 12px; rail on ink #1E2329, numerals #EDEFF1 (contrast ≈ 13:1). Do NOT shrink numerals below 4rem on desktop, do NOT remove the stacked HH over MM, do NOT turn it into a horizontal "9:00 AM" line on desktop.
- **Inner pages:** every inner page head (about, coaches, formats, rehearsal-day, fees, stories, faq, booking) carries a mini rail at left of the H1: stacked HH/MM at 2.75rem with prev/next page labels (links to the previous/next page in the anchor order). Each page owns a time: About 08:30, Formats 09:00, Rehearsal day 11:30, Coaches 12:15, Fees 14:00, Stories 16:00, FAQ 16:45, Booking 17:30.

### S2 — Programme card with slot bar (tbsradio.jp LIVE STREAMING bar, ref/tbs-first.png)
- **Reference:** square white card, 1.6:1 programme art (450×280) flush left with no radius, text right (time line, title 20px/700, people line 12px), and a full-width tinted bar (radius 8px) with "LIVE STREAMING", a round 48px play disc, a speaker icon and a hairline track with a round knob. The bar is the card's one action. Red NOW ON AIR tag top-left of the art (radius 4px).
- **Ours:** paper card #FFFFFF on #EDEFF1 ground (or #2B323A card on ink in the hero card row), photo 1.6:1 flush left, no radius; text column: time line `◦ 09:00 – 11:00` (0.8125rem/600, dial blue-grey #7C93A8), title Instrument Serif 1.75rem, people line 0.75rem uppercase ls .1em. Foot: **slot bar** — height 72px, radius 8px, background #DDE3E9 (light card) or #3A434D (dark card): left label `BOOK THIS SLOT` 0.875rem/700 ls .08em, 48px round disc #1E2329 with a ▶ in #EDEFF1 (decorative SVG), a 1px track #7C93A8 160px wide with a 14px knob at ~40%, then the link "Book a rehearsal →". The whole bar is one `<a>` to /booking/?format=<slug>.
- **ON AIR tag:** #D4484C, 0.6875rem/700 caps ls .12em, padding 4px 8px, radius 4px, a 6px white ring dot after the text; only on the lead card in the hero row and on the lit card in section 3.
- **Not to dilute:** the 1.6:1 flush-left art, the 72px bar with the disc + track + knob, radius exactly 8px on the bar and 0 on the card. The slot bar is the single repeated CTA — it appears ≥5 times on home.
- **Inner pages:** Formats (6 programme cards, one per format, each with slot bar), Rehearsal day (4 cards, full detail), Fees (slot bar under each price group), Stories (story cards use the same card, bar reads "Read the run-sheet"), Booking (a large slot bar above the form), Coaches (bar at page foot).

### S3 — Test-card band (tbsradio.jp RADIO strip, ref/scroll-tbs-1800.png)
- **Reference:** a near-black band (#05100F) with faint scanline/noise texture; huge Latin caps title "RADIO" (~56px) with a small "_ sub-label" on the same baseline; right-aligned link with a white dot; under it a strip of abutting 4:7 tiles (200×350), no gaps, the next tile peeking at the right edge, round chevron arrows at both ends.
- **Ours:** band #14181C with scanlines = `repeating-linear-gradient(0deg, rgba(237,239,241,.035) 0 1px, transparent 1px 4px)` plus a 6% grain (CSS only, no image). Title `THE COACHES` Instrument Serif 3.5rem caps ls .02em, sub-label `_ six people in the room with you` 0.875rem/600 on the same baseline (flex, align-items: baseline, gap 12px); right link `All coaches ●` (8px #EDEFF1 dot). Tiles 4:7 at 280×490 desktop, **gap 2px**, six coach portraits, 6.5 tiles visible at 1440 (last one peeks), caption on the tile foot over a 40% ink gradient (name Instrument Serif 1.25rem, role 0.75rem caps). Arrows: 56px circles, 1px #EDEFF1 border, chevrons; they scroll the row (CSS scroll-snap + anchor buttons; no slider library; `scrollBy` in a 10-line inline script is NOT allowed → use `<a href="#tile-n">` jump links with scroll-snap).
- **Not to dilute:** the dark band (not grey), abutting tiles (gap ≤2px), the peek, the caps-title + baseline sub-label.
- **Inner pages:** Coaches (band as page head with all 6 tiles), About (band with 4 studio-room tiles reusing tile format: control room, set, green room, edit suite — use images 17, 13, 18, 5 cropped 4:7), Stories (head band title `STORIES _ three rehearsals, three rooms`). Section heads site-wide use the caps-title + baseline sub-label pattern.

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** tbsradio.jp's first screen draws *"now on air"*: a clock rail fixed to the real hour, and the day's programme list scrolled so the programme on air right now sits beside it, lit with a red NOW ON AIR tag while the previous and next programmes dim. Story: *the station is live at this minute — here is what you can listen to now.* Signature motion: the list aligns itself to the clock on load; neighbours fade to ~45%; the stream bar invites one action (play).

**(2) Our transformation (same scene type, same composition logic, same image type: photographed people at a microphone).** A media trainer's low-key rehearsal studio, where the hour on the clock is *your slot before the real broadcast*. Right: a dark studio photograph — a spokesperson at a desk microphone, a monitor glow and one warm key light, a coach half in shadow. Left: a solid ink panel with the clock rail (09 •• 00, "next session"), the studio name and one line. Foot: a card row of rehearsal formats — the lead one lit with a red ON AIR tag, the others dimmed — each ending in a slot bar. Story: *your first time on camera should not be on air — take the 09:00 slot here first.* Motion: the studio photo drifts slowly behind its frame (parallax); in section 3 the rail sticks and the day's sessions light up one by one as they reach it.

**(3) KV checklist (all six visible in the first screen at 1440×900 and 1280×800; 390px rules in §6).**

| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Left clock rail: prev chevron, date, HH over MM with two-dot colon, next chevron | Ink rail inside the hero panel: `previous session ⌃` / `MON / REHEARSAL DAY` / `09` / `••` (top dot red) / `00` / `next session ⌄` | hero left panel, left 120px, vertically centred | static in hero (no reveal); same rail counts in with `sp-count` in section 3 | — |
| 2 | Programme art 1.6:1, photographed presenters | Low-key studio photo: spokesperson at desk mic, monitor glow, coach in shadow | hero right 55% of width, full height of split (top 0 to card row) | `sp-parallax`, `--sp-par: 8%` (mobile 5%) | img01 hero-studio |
| 3 | NOW ON AIR red tag on the lit card | `ON AIR` tag #D4484C on card 1 "Camera run" | hero foot card row, card 1 top-left | none | img03 (card thumb) |
| 4 | Neighbours dimmed to ~45% | Cards 2–4 thumbnails at opacity .5, title #7C93A8; full on hover/focus-within (transition opacity .3s ease-in-out, tok(g)) | hero foot card row, cards 2–4 | hover/focus .3s ease-in-out | img02, img04, img05 thumbs |
| 5 | Stream bar: round play disc + hairline track + knob | Slot bar on each card (compact 56px version in hero): disc, track, knob, "Book" | foot of each hero card | none in hero (hover: knob slides 12px, .3s ease-in-out) | — |
| 6 | Floating blue pill header (radius 42, 20px from top, inset 50px) | Floating paper pill header #EDEFF1, radius 42px, 20px from top, inset 50px, 80px tall; logo text left, anchor menu, `Book a rehearsal` button (ink pill) right | top of first screen, over panel and photo | none | — |

Not used: the rotating round anniversary badge (used by an earlier theme) and the tiled watermark logo (no logo watermark; the ink panel stays solid).

---

## 3. First screen composition

**hero_composition = split-photo-right · hero_text = on-solid-panel · hero_footer = card-row · hero_fingerprint = split-photo-right/on-solid-panel/card-row**

- **split-photo-right:** hero is `min-height: 100svh` (max 960px) on ink #1E2329. Upper split = 72% of hero height: left 45% solid panel, right 55% photo (img01) with `object-fit: cover; object-position: 40% 50%`, no radius, flush to the right viewport edge and to the top edge (header floats over it). Never a full-bleed photo with text on top.
- **on-solid-panel:** the left panel is solid #1E2329 (no photo, no gradient behind text). Inside: the clock rail (120px column) then the text column (max 30rem): eyebrow `MEDIA REHEARSAL STUDIO _ for listed-company spokespeople` (0.8125rem/600 caps ls .1em #7C93A8), H1 `Hatsugen Studio` Instrument Serif 5rem/1.0 #EDEFF1 (italic on "Studio"), lead (1.125rem/1.6 #C9D0D7, 2 lines): "Rehearse the results call, the AGM question and the hard interview on camera — before you meet them live." Then one ink-on-paper pill button `Book a rehearsal` (#EDEFF1 bg, #1E2329 text, radius 42px, 52px tall) and a text link `See the rehearsal day ●`.
- **card-row:** lower 28% band, same ink ground, 4 cards in a row inside the 1340px container (gap 16px, tok(c)); cards #2B323A, square, each: thumb 1.6:1 left (120×75), title (Instrument Serif 1.375rem), time line (`09:00 · 2 h`), compact slot bar 56px. Card 1 Camera run (ON AIR tag, lit), 2 Hot-seat Q&A, 3 Results-day briefing, 4 Playback review (dimmed). The top of the row overlaps the bottom of the photo by 40px (cards sit on the seam; z-index above photo, photo container keeps `overflow: clip`).
- Header: floating pill (see KV #6), `nav: overlay` — header is absolutely positioned over the hero, not a bar pushing content.
- Saturated colour in first screen: only the red tag, the red dot and the photo's warm key light → target ≤8%, hard cap 15% (check-first-screen.py).

---

## 4. Home blocks (order, purpose, layout, photos, copy)

Anchor menu (header): Rehearsal day · Formats · Coaches · Fees · Stories · FAQ · Book.

| # | Block (anchor) | Purpose | Layout | Photos | Copy weight |
|---|---|---|---|---|---|
| 1 | Hero | identity + first CTA | §3 | img01 + thumbs img02–05 | H1, 1 lead, 4 card titles |
| 2 | Before the broadcast (#why) | narrative (≥3 paragraphs) | paper #EDEFF1; 2 cols 7/5: left caps head `WHY REHEARSE _ the first take should not be live` + 3 paragraphs (≈190 words); right img06 4:5, no radius, with a 1px #1E2329 offset frame 12px down-right | img06 | 190 words |
| 3 | The rehearsal day (#day) | S1 + S2 core | paper; sticky clock rail left (120px) + stack of 4 programme cards (1000px column, tok(c)): 09:00 Briefing, 11:30 Camera run (lit, ON AIR), 14:00 Hot-seat Q&A, 16:00 Playback; each with 1.6:1 photo flush left (450×280), slot bar | img02, img03, img04, img05 (hero thumbs use separate files img07–10) | 4 × 45 words |
| 4 | Formats & fees (#fees) | price list | paper; caps head + full-width table (6 rows: format, length, what's filmed, price right-aligned nowrap); slot bar under table | none | table + 1 note |
| 5 | The coaches (#coaches) | S3 | test-card band, 6 tiles 4:7 | img11–16 | 6 names + roles + 40-word intro |
| 6 | Control room (parallax) | breath + quote | full-width 60vh band, img17 parallax `--sp-par: 10%`; foreground solid ink card (max 36rem) left-aligned with a 2-sentence studio principle + attribution (Maren Lind) | img17 | 40 words |
| 7 | Stories (#stories) | proof without claims | paper; caps head `STORIES _ three rehearsals` + 3 dated cards in a row (photo 1.6:1 top, date 0.75rem, title, 30-word teaser, slot-bar link "Read the run-sheet") | img18 on story 1; stories 2–3 are text-only programme cards with time stamp | 3 × 30 words |
| 8 | How booking works (#process) | 4-step rundown | ink #1E2329 band; a broadcast **rundown sheet**: 4 horizontal rows (time code `T-14d`, `T-7d`, `T-0`, `T+1d` in Instrument Serif 2.5rem left, step title, 1 line, right-aligned duration), hairline #3A434D rules | none | 4 × 20 words |
| 9 | FAQ (#faq) | objections | paper; 6 `<details>` rows, 2-col (head left 4/12, list right 8/12) | none | 6 × 40 words |
| 10 | Book + notice list (#book) | final CTA + newsletter slot | ink band: left large slot bar (desktop 100% of 7 cols, 88px tall) + address/hours; right: "Calendar notice" newsletter slot (email + submit), on dark tokens | none | 60 words |
| — | Footer | | ink #14181C, 3 cols: studio/address, pages, hours; copyright | | |

Home English words ≥ 600 (target 650).

**Image positions on home (≥8, no repeats on the page):** hero img01 + thumbs img07–10 · #why img06 · #day img02–05 · coaches img11–16 · parallax img17 · stories img18 = **18 positions, 18 different files**.

### Comparison with recent home orders

| Theme | Home order | Hatsugen difference |
|---|---|---|
| Kasetsu Cohort | arc head → alternating inset photo/text rows → formats → tracks | no arc, no alternating zigzag; our rows are one-direction programme cards tied to a sticky clock rail |
| Kekka Society | hero seal → role-gate cards → notched label sheets on grid → parallax apply band with steps | no seal/gate/notch; our parallax band is a quote breather, steps are a horizontal rundown sheet on ink |
| Shanai Academy | ledger masthead → photo foot band + corner badge → ink stage stacked framed cards → stats trio → parallax band | split panel hero, no badge, no stats trio, no framed cards |
| Mihon Studio | tape strips → chip word wall → filter + case wall → giant wordmark foot | no tape/chips/wordmark; tall abutting 4:7 tile strip on a scanline band |

Reason it is not alike: the page is organised by **clock time** (rail + timed cards + rundown codes), which none of the four use; the hero is a split panel with a card row, not a masthead/seal/strips.

---

## 5. Inner pages (≥8) — slugs identical in all locales

| Page (slug) | Standard role | Key content | Signatures |
|---|---|---|---|
| About the studio (`about`) | about | founding story (2017, Calder Quay), the room (set, control room, green room, edit suite), principles, address/hours | mini rail 08:30, S3 band of 4 room tiles, slot bar foot |
| Rehearsal formats (`formats`) | — | 6 programme cards (each format: who it's for, what is filmed, length, fee) | mini rail 09:00, S2 cards × 6 |
| The rehearsal day (`rehearsal-day`) | — | the 09:00–17:00 day in 4 sessions + what to bring + after-care | mini rail 11:30, sticky rail + S2 cards |
| Coaches (`coaches`) | — | 6 coaches, 90 words each, specialty | S3 band head, mini rail 12:15, slot bar |
| Fees (`fees`) | — | full price table, cancellation, what's included | mini rail 14:00, table, slot bar |
| Stories (`stories`) | — | 3 anonymised run-sheets (links to 3 posts) | S3 band head, S2 cards |
| FAQ (`faq`) | — | 10 questions | mini rail 16:45 |
| Book a rehearsal (`booking`) | contact | large slot bar, `shippress_form_slot` kind contact + mailto fallback, address, hours, what happens next | mini rail 17:30, slot bar |
| Calendar notice (`newsletter`) | newsletter | standalone waitlist/early-access signup for new rehearsal dates; email + submit slot | mini rail, caps head |
| Studio notes (`notes`) | news (posts page, empty, role posts) | blog list; 3 story posts + 3 notes; categories `Stories`, `Studio notes`; tags `results-day`, `agm`, `interview`, `camera` | caps head |
| Single post / category / tag | article / category / tag | templates single, archive, tag | caps head sub-label |
| Privacy (`privacy`), Terms (`terms`), Thanks (`thanks`) | legal | plain text, no motion | — |

---

## 6. Colour, type, responsive

### Palette (source: tok(a); quiet translation of tbsradio.jp's "one signal colour on neutral ground")

| Token | Hex | Share (home) | Source / note |
|---|---|---|---|
| ink (base, hero, bands) | #1E2329 | ~45% | row hex; replaces ref text #050101 ground role |
| panel | #2B323A | ~10% | hero cards, dark cards |
| band-deep | #14181C | ~5% | test-card band, footer; ref #05100F +4% lightness, cooled |
| paper | #EDEFF1 | ~30% | ref #F5F5F5 / #DAE0ED midpoint, −3% |
| card | #FFFFFF | ~6% | ref #FFFFFF cards |
| dial (secondary) | #7C93A8 | ~3% | ref signal blue #0050FF desaturated — **industry reason**: corporate spokespeople, quiet palette, first screen ≤15% |
| slot-tint light / dark | #DDE3E9 / #3A434D | ~2% | ref cyan stream bar #00A7E9, desaturated |
| on-air red (accent) | #D4484C | ≤1% | ref #EF444D −5% lightness |
| text muted on ink | #C9D0D7 | — | |

First screen saturated ≤ 8% target, 15% cap. Text contrast: #EDEFF1 on #1E2329 13.6:1; #1E2329 on #EDEFF1 same; #7C93A8 only for ≥0.8125rem bold labels on ink (4.9:1).

### Type (font_direction = serif)
- Latin display: **Instrument Serif** 400 + italic (OFL, theme.json fontFace, woff2). Latin body/UI: **Source Sans 3** 400/600/700 (variable woff2).
- zh-TW display stack: `"Instrument Serif", "Noto Serif TC", serif` (Noto Serif TC 600 subset, built-in, fontFace). zh-TW body: `"Source Sans 3", "PingFang TC", "Microsoft JhengHei", "Noto Sans CJK TC", sans-serif` (system; must not include built-in Noto Serif TC or any JP font — repo gate).
- ja display: `"Instrument Serif", "Noto Serif JP", serif` (Noto Serif JP 600 subset). ja body: `"Source Sans 3", "Hiragino Sans", "Yu Gothic", sans-serif`.
- All via theme.json `fontFamilies` + `fontFace`; style.css has `:lang(` rules → copy shared/inc/editor-lang.php, require in functions.php; editor and front must match (check-editor-fonts.mjs).
- Scale (theme.json fontSizes): `xs .75rem` (meta, tok(b) 12px ls 1.2px → .1em), `sm .875rem` (sub-labels, tok(b) 14px), `base 1rem/1.65` (tok(b) 15px/22.5 → +1px for readability), `md 1.125rem`, `lg 1.375rem`, `xl 1.75rem` (card titles; tok(b) 20px/700 → serif needs larger), `2xl 2.5rem`, `3xl 3.5rem` (section caps, tok(b) ~56px), `4xl 4.5rem` (clock numerals, tok(b) 62px +16% for serif), `5xl 5rem` (H1, clamp(3rem, 6.2vw, 5rem)). Max ≥4.25rem ✔.
- Weights: display 400 only (Instrument Serif has one weight; never faux-bold); UI labels 600/700 caps ls .08–.12em (tok(b) menu 18px/700 ls 1.44px → 1rem/600 ls .08em). Headings line-height 1.05; body 1.65 Latin, 1.85 CJK; CJK heading sizes ×0.75; fr/de `hyphens: auto`.

### Responsive
- **390px first screen:** order = header pill (64px tall, inset 12px) → ink panel (eyebrow, H1 3rem, lead, button) with the rail turned **horizontal inline** in normal flow: `09 •• 00 · next session ⌄` on one line (2rem numerals) — no vertical writing, no absolutely positioned labels over text → photo img01 at 4:3 (parallax kept, `--sp-par: 5%`) → card row as a horizontal scroll-snap row (cards 78vw, gap 12px, no reveal on children). The card overlap (−40px) is disabled under 782px.
- Sticky rail (section 3) becomes a static inline time line above each card under 782px; cards stack: photo top 1.6:1, text, slot bar full width (disc 40px).
- **Price table:** at ≥782px it spans the full content width (1000px column = 100%), `table-layout: fixed`, price column 9rem, `white-space: nowrap; text-align: right`, never clipped (auto-gates at 800 and 1280). Under 782px every table row becomes a stacked block (`display: block`, label/value pairs with `data-label`), price on its own line, right-aligned.
- Test-card tiles: 200×350 at 390px, row scrolls, arrows hidden (swipe), peek kept.
- No horizontal overflow at 390/1280.

---

## 7. Fixed facts (identical on home, inner pages, five locales)

- Name: Hatsugen Studio. Founded 2017. Address: 14 Harbour Row, Calder Quay (fictional, international-neutral). Email for mailto: studio@hatsugen-studio.example.
- Hours: Mon–Fri 08:00–18:00; rehearsal slots start 09:00, 11:30, 14:00 (day ends 17:00); Sat by arrangement for AGM season (Apr–Jun); closed Sun.
- Rehearsal day: 09:00 Briefing · 11:30 Camera run · 14:00 Hot-seat Q&A · 16:00 Playback.
- Fees (6, USD, excl. tax):

| Format | Length | Price |
|---|---|---|
| Camera run (single statement, 3 takes, playback) | 2 h | $1,400 |
| Hot-seat Q&A (hostile-question drill, two interviewers) | 90 min | $1,100 |
| Results-day briefing (script, numbers check, camera run) | half day | $2,400 |
| Full rehearsal day (all four sessions) | 09:00–17:00 | $3,600 |
| AGM & panel rehearsal (up to 4 speakers) | full day | $4,800 |
| Playback review add-on (annotated recording, 30-min call) | — | $380 |

- People (6): Maren Lind — founder & lead coach (former broadcast producer); Daniel Achebe — camera director; Sofia Rinaldi — hot-seat interviewer; Priya Raman — disclosure-language adviser (plain-wording, not legal advice); Tomás Ferreira — light & sound; Ingrid Haug — bookings & studio manager.
- Stories (3, anonymised, no outcome claims): "The first results call on camera" (a CFO, 2025-11-04); "The recall question" (an IR head, 2026-03-18); "Six speakers, one AGM stream" (a founder-chair, 2026-06-02).
- Process (rundown): T-14d briefing call (30 min, free) → T-7d message prep (script + likely questions) → T-0 studio rehearsal → T+1d playback notes delivered.
- Claims: never promise results, share price effects, media coverage; no real outlets, people or brands.

---

## 8. Images (18, IMAGERY = photo)

**STYLE (identical for every image):**
`Low-key documentary studio photograph, dark room with one warm tungsten key light from the left and a cool monitor glow, deep charcoal and slate shadows, muted navy and grey palette with skin tones natural, shallow depth of field, 35mm lens look, fine film grain, real people of diverse ethnicities in plain business clothing, contemporary international-neutral interior, no text, no logos, no brand marks, no screens showing readable content, no Japanese elements`

| # | File | Subject / composition | Ratio | Used on (page → block) |
|---|---|---|---|---|
| 01 | hero-studio.webp | spokesperson (woman, 50s) at a desk microphone facing camera-left, coach silhouette at right edge, monitor glow behind | 4:5 (1440×1800→ ≤2000px) | **home hero**; about head |
| 02 | day-briefing.webp | coach and executive at a table with printed pages under a desk lamp | 1.6:1 | **home #day card 1**; rehearsal-day |
| 03 | day-camera.webp | executive seated facing a studio camera, prompter glass glowing | 1.6:1 | **home #day card 2 (ON AIR)**; formats card 1 |
| 04 | day-hotseat.webp | interviewer leaning in with handheld mic, executive answering | 1.6:1 | **home #day card 3**; formats card 2 |
| 05 | day-playback.webp | two people watching footage on a monitor in a dark edit suite | 1.6:1 | **home #day card 4**; about tile |
| 06 | why-lapel.webp | close-up hands clipping a lavalier mic to a lapel | 4:5 | **home #why**; faq |
| 07 | thumb-clapper.webp | close-up: hand on a plain slate/clapper without markings, dark | 1.6:1 | **home hero card 1**; formats card 3 |
| 08 | thumb-cards.webp | close-up: blank question cards fanned on a table, lamp light | 1.6:1 | **home hero card 2**; formats card 4 |
| 09 | thumb-notes.webp | close-up: pen annotating a printed script (illegible text) | 1.6:1 | **home hero card 3**; formats card 5 |
| 10 | thumb-headphones.webp | close-up: headphones resting on a mixing desk, LEDs bokeh | 1.6:1 | **home hero card 4**; formats card 6 |
| 11–16 | coach-maren / daniel / sofia / priya / tomas / ingrid.webp | waist-up portraits, each in a different studio corner, looking off-camera, dark background | 4:7 | **home coaches band**; coaches page |
| 17 | room-control.webp | wide: control room with monitors and an empty chair, studio set visible through glass | 16:9 | **home parallax band**; about tile |
| 18 | story-stage.webp | wide: small AGM-style stage, single lectern, two chairs, empty seats in dark | 3:2 | **home stories card 1**; stories page head; booking |

All 18 are on home exactly once. Max 300 KB, ≤2000px, webp. Read each output; regenerate on any text, logo, broken face/hand or style drift.

---

## 9. Scroll effects (sp-scroll; copied unchanged from pipeline/assets/sp-scroll/)

| Effect | Class | Block | Reference behaviour (tbsradio.jp, tok(g)) | Trigger / time / easing |
|---|---|---|---|---|
| Parallax (required) | `sp-parallax` on hero photo column group (img01 is direct child img) | hero right column | ref list moves against a fixed clock rail (rail still, content slides) → our photo drifts against the still ink panel | scroll-linked, `--sp-par: 8%` desktop, `5%` ≤781px, linear |
| Parallax 2 | `sp-parallax` on Cover/Group with img17 | home #6 control-room band; foreground ink quote card is **outside** the moving layer | same | `--sp-par: 10%` desktop, `6%` mobile |
| Reveal + stagger (= "on-air item lights up") | parent `sp-stagger`, cards `sp-reveal sp-reveal--up` | #day 4 cards, #stories 3 cards, #faq list head; inner: formats cards | ref: neighbours dim/fade opacity .3s ease-in-out | IO, 0.8s, `cubic-bezier(.23,1,.32,1)`, `--sp-dist: 18px`, step .12s |
| Count | `sp-reveal sp-count` on rail numerals | #day sticky rail `09`/`00`; per-card small numerals `11`, `14`, `16` | ref clock numerals (static there; our addition to animate the hour arriving) | 1.2s easeOutCubic |

Not animated: hero (no reveal), price table, forms, legal pages, coach tile children (reveal on the whole band container only). `.sp-reveal` ≤60% of home blocks. Hover dim (cards .5 → 1) is CSS `transition: opacity .3s ease-in-out` (tok(g)), not sp-*. Reduced motion / `?sp-static` / editor: final state.

---

## 10. Form contract v1 (steps/form-contract-v1 present)

- Copy pipeline/assets/forms/shippress-forms.php → inc/, CSS/JS → assets/, require in functions.php.
- **Booking page (`booking`, standard contact role):** after the large slot bar, PHP island `shippress_form_slot( kind => 'contact', fallback => <buffered literal mailto button "Email the studio" → mailto:studio@hatsugen-studio.example?subject=<forms_booking_subject>> )`. With CF7/WPForms, recommended fields: name*, company*, role, email*, phone, format (select: the 6 fees), preferred date, preferred slot (09:00 / 11:30 / 14:00), message, consent checkbox*. Fallback keeps the mailto button (never links to /contact/ or /booking/ itself). No other booking pages.
- **Newsletter page (`newsletter`, "Calendar notice")**: standalone page: caps head `CALENDAR NOTICE _ new rehearsal dates first`, 60 words, slot `kind => 'newsletter'` with email (required) + submit; MailPoet / MC4WP first, CF7/WPForms only by explicit newsletter form id; no plugin → native mailto POST with notice "Opens your email app. Send the request to join the calendar notice; you are not on the list yet."
- **Home #book** also has the newsletter slot (dark ground). Not in first screen. Footer: no form (link to Calendar notice).
- Keys (inc/i18n/en.php, five locales, `L10N_SEMANTIC=1`): `forms_email` "Work email", `forms_subscribe` "Join the notice", `forms_mail_notice`, `forms_mail_subject` "Calendar notice request", plus `contact_email` "Email the studio", `forms_booking_subject` "Rehearsal booking request", and CF7 field labels if shipped in copy.
- Tokens → `--sp-form-*`, scoped to `.sp-form-slot` and plugin classes only:

| Token | Light (paper) | Dark (ink band) |
|---|---|---|
| surface | #FFFFFF | #2B323A |
| border | #7C93A8 | #7C93A8 |
| text | #1E2329 | #EDEFF1 |
| accent (submit bg) | #1E2329 | #EDEFF1 |
| on-accent | #EDEFF1 | #1E2329 |
| focus (2px outline, 2px offset) | #1E2329 | #EDEFF1 |
| error text/border | #B23A3E | #F08A8D |
| success | #2F6B4F | #8CC9A6 |
| radius | 8px (slot-bar radius) | 8px |

- Inputs 48px tall, label above (0.875rem/600), submit 48px radius 42px pill. No sp-reveal on forms or their wrappers.

---

## 11. Similarity table (target 80%)

| Dimension | tbsradio.jp | Hatsugen Studio |
|---|---|---|
| Colour relation | neutral ground + one signal blue ~20% + red tag <1% (tok a) | ink/paper ground + dial blue-grey ~3% + red tag ≤1% (quiet row; reason §6) |
| Header | floating pill, 20px top, 50px inset, 80px tall, radius 42 (tok c,d) | same numbers, paper pill |
| Column | 1000px content + 100px rail, 1340 container (tok c) | 1000px + 120px rail, 1340 container |
| Section padding | 70/100/100, footer 60/100/40 (tok c) | 72/104/104 (4.5/6.5/6.5rem), footer 60/100/40 |
| Card gap | 16px | 16px |
| Card art | 450×280 1.6:1 flush left, radius 0 (tok e) | 450×280 1.6:1 flush left, radius 0 |
| Stream / slot bar | radius 8, 48px disc, track + knob (tok d) | radius 8, 48px disc, track + knob, 72px |
| Tag | red, radius 4 (tok e) | #D4484C, radius 4 |
| Clock | 62px stacked HH/MM, two-dot colon (tok f) | 4.5rem (72px) stacked, two dots |
| Section head | ~56px caps + 14px "_" sub-label baseline + dot link (tok b,f) | 3.5rem caps + .875rem "_" sub-label + dot link |
| Dark strip | #05100F scanline, 4:7 tiles abutting, arrows (tok e) | #14181C scanline, 4:7 tiles 2px gap, 56px arrows |
| Type | 15/22.5 body, 20/700 titles, 12px meta ls 1.2 (tok b) | 16/26.4 body, 28px serif titles, 12px meta ls .1em |
| Motion | opacity .3s ease-in-out, list aligns to clock (tok g) | hover dim .3s ease-in-out, sticky rail + stagger reveal, parallax 8–10% |
| Imagery | photographed presenters, bright pop | photographed spokespeople, low-key (row photo_direction) |

Own photos and copy only; no tbsradio.jp images, text or logo.

---

## 12. Home acceptance checklist

- [ ] First screen = split-photo-right / on-solid-panel / card-row; photo right 55%, solid ink panel left, 4 cards at the foot; no text on the photo.
- [ ] KV 1–6 visible at 1440×900 and 1280×800 (rail with stacked 09/00 and two dots, ON AIR tag, dimmed neighbours, slot bars, pill header).
- [ ] 390px: horizontal inline clock line, no vertical text, no absolute labels over text, card row scrolls, no overflow.
- [ ] Sticky clock rail in #day with 4 programme cards (1.6:1 flush-left photos) and slot bars; slot bar ≥5 times on home.
- [ ] Test-card band: dark scanlines, caps title + baseline sub-label, 6 abutting 4:7 tiles with a peek.
- [ ] Two `sp-parallax` areas (hero photo, control-room band) pass check-parallax.mjs desktop + mobile; hero has 0 `.sp-reveal`.
- [ ] Price table full width ≥782px, price nowrap right; stacked on mobile; 6 prices equal to §7.
- [ ] 18 image positions, 18 distinct files, all STYLE-consistent, no text/logos.
- [ ] ≥600 English words, ≥3 narrative paragraphs; no outcome guarantees.
- [ ] First-screen saturated ≤15%; theme.json max size 5rem; Instrument Serif + Source Sans 3 loaded via fontFace in editor and front.
- [ ] Newsletter slot in #book (not first screen), no reveal on it; header anchor menu works for all 7 anchors.
- [ ] auto-gates.mjs en `1 1` pass.
