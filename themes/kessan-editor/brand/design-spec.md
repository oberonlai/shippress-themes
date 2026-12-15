# Design spec — Kessan Editor (kessan-editor), row b56-3

Track personal-brand · archetype card-mosaic · nav centred · type business · five locales (en, zh-TW, ja, fr, de).
Industry: an independent annual-report editor for listed-company boards. The board gets a ninety-page draft the week before print, and the editor turns it into one bound book that makes one argument.
Reference: https://www.iwanami.co.jp/ (primary) · Secondary: https://www.heibonsha.co.jp/ (title bar + series list only).
Tokens: brand/reference-tokens.md (tok a–g). Screenshots: brand/ref/. All photos and copy are our own. Do not copy reference images, text or logos.
Palette energy: quiet. First-screen saturated share must stay at or below 5% (cap = min(30%, ref ≈ 3%) + headroom; the script hard limit is 15%).

---

## 1. Signature techniques (borrowed, must be obvious, never softened)

### T1 — Cover-mat card with docked date tab
- Source: iwanami new-releases grid (https://www.iwanami.co.jp/, ref/scroll-iwanami-900.png; tok d, e, f).
- What it looks like on the reference: a 4-up grid. Each cell is a 240×240 grey square mat (#E9E9E9) with a portrait book cover (~0.7:1, 127×180, radius 0) centred on it under a soft shadow `rgba(0,0,0,.16) 0 3px 6px`. A white date tab (130×30, 1px #AAA border, 16px #999 text) is docked on the mat's bottom-right edge and overhangs it by half its height. Below the mat: a dash-prefixed orange category label (14px 700), a serif title (20px 900, ls 1px) and grey credit text. Cells are separated by 1px dotted vertical dividers and have no gap.
- Ours: the reports the editor has in hand or has sent to print. Each mat holds a **report cover photo** (cover-01…04). The tab reads `Print 04 Dec` (en, localised). The category is the client sector (`– Freight & logistics`). The title is the report name, and the credit line is `Board of Halden Freight · 96 → 64 pp`.
- Home: the hero card row (compact variant, §3) and the Reports preview inside the T2 band card (full variant).
- Must keep: the grey square mat, the portrait cover with its soft shadow, the white tab **docked across the mat's bottom-right edge**, the dash label in accent colour, the serif title, and the dotted dividers. Do not round the mat, do not remove the tab, and do not swap the dots for gaps.
- Mobile (<600px): 2-up. The tab moves into normal flow directly under the mat and is right-aligned. No absolute positioning at 390px.

### T2 — Grain hump band
- Source: iwanami "talk of the town" band (ref/scroll-iwanami-1800.png; tok c, d, f).
- What it looks like on the reference: a full-width paper-grain band (#EFEFEF + grain texture) rises out of a white page. Its **top corners are curved with radius ~200px**, so the band reads as a hump. A 60px open-book line icon (teal) sits centred between two 320px 1px #222 hairlines, then comes the serif H2 (30px 700), then a white radius-20 card (≈526×430) inside the band.
- Ours: "Reports that went to print" (proof section). The icon is our own **open-report + pencil** line icon (inline SVG, 60px, stroke #14808F, 1.5px). It sits between two 320px hairlines in #222 that start 30px from the icon centre. The white radius-20 card holds the case narrative. Next to it is a radius-20 photo frame with parallax.
- Must keep: the 200px top-corner radius (use `border-radius: 200px 200px 0 0` on the band and clamp it to 96px under 782px), the grain texture, the icon + two hairlines composition, and the white radius-20 card on grain. The band always starts on a **white** section, so the hump is visible.

### T3 — Dome-tab pair fused to a white sheet
- Source: iwanami news/events tabs (ref/scroll-iwanami-3600.png; tok d, f).
- What it looks like on the reference: two half-disc tabs, 380px wide and ~106px tall (the top half of a 380px circle), sitting on the grain ground. The active tab is white and fuses seamlessly into the white sheet below it. The inactive tab is grey #D5D5D5. Each tab has a ~32px line icon above a heavy serif label (16–20px 900). Below is the white sheet of dated rows: a 110×110 white frame (radius 10, 1px #DDD) with an icon inside, then the date (16px #999), a serif title and an orange tag. Rows sit in a 3-up grid with dotted dividers.
- Ours: **Notes** (active, pencil icon) / **Print calendar** (inactive, calendar icon). The tabs are links: Notes → /notes/, Print calendar → /booking/#calendar. The sheet shows 6 notes (3×2). Each frame holds a line icon (pencil / ruler / folio / calendar, SVG, teal #14808F), not a photo, as on the reference.
- Must keep: true half-disc shape (`border-radius: 190px 190px 0 0; height: 106px; width: 380px`), the active tab the same white as the sheet with no seam, the inactive tab grey, and the line icon + serif label. Under 600px the tabs become 50% width each, 72px tall, still half-domes (`border-radius: 999px 999px 0 0`).

### Support (not counted) — ink title bar + series list (heibonsha)
heibonsha's navy rounded title bar with a feed tag (ref/scroll-heibon-900.png). Ours is an ink #2C2A28 bar with 6px radius and 48px height, a white serif title on the left and a small outlined tag `2027 cycle` on the right. It sits above the fee list on home and on Fees. The series list with coloured squares becomes the **report types list** on Services (10px squares in the accent colours).

### Carry-over to inner pages (each technique on ≥4 inner pages)
| Page | T1 cover-mat | T2 hump band | T3 dome tabs | Support bar |
|---|---|---|---|---|
| About | ✓ "Editions on my shelf" 4-up | ✓ "How I read a draft" band | | |
| Method | | ✓ stage band with card | | |
| Services | ✓ one mat per report type (4) | | | ✓ series list |
| Fees | | ✓ "What a fee includes" band | ✓ Single report / Annual retainer (→ #retainer) | ✓ title bar |
| Reports | ✓ full 4-up grid ×2 rows (8 cards) | ✓ case band | | |
| Languages | ✓ 5 locale editions as mats | | | |
| Notes (posts archive + single) | ✓ post cards as mats (archive) | | ✓ Notes active / Print calendar | |
| Booking | | | ✓ Print calendar active / Notes | ✓ |
| Contact | | ✓ address band | | |
Count: T1 on 5 inner pages, T2 on 5, T3 on 3 (+home).

---

## 2. Key visual concept

### (1) Reference first screen: concept, story, signature motion
Iwanami's first screen is a **publisher's shelf of this month's books**. Under a white header and a dark tool bar (#636363), a strip of poster banners runs across the page. The centre slide (720×400) is lit, with a soft `#AAA 0 0 6px` shadow. The neighbouring slides are dimmed with a grey overlay and cut off by the viewport edges, with dots and round 35px dark arrow buttons. Directly under it comes the "new this month" shelf: covers on grey mats with release-date tabs. Story: *these are the books that are new this month, laid on the shelf, each with the day it comes out.* Signature motion: the centred slide changes with a 0.3s ease (Swiper) and images lift on hover (0.2s ease). The page itself has no scroll motion.

### (2) Our conversion: same composition, motion concept and image type
**The editor's desk the week before print.** Three equal columns of film-grain photographs (real photos, same image type as the reference) replace the slide strip. The **centre column is the lit "slide"**: a tall photo of a report spread covered in pencil marks, raised 24px above its neighbours and carrying the soft shadow. The side columns are the **dimmed neighbours**, cut by the viewport edges: proofs, a bound spine, and hands with a pencil over a table of figures. The top of the left column is a **solid ink panel** with the editor's name, where the reference has its text panel. Under the collage, the reference's release shelf becomes a **card row of the four reports in hand**, each on a grey mat with a docked `Print __ Dec` tab. The story maps across: *ninety pages of draft on the desk become one bound book with one argument, and each has its print date.* The motion concept also maps: the reference's slow centred slide becomes a **slow parallax on the centre photo** (6%), plus a 0.2s hover lift on the cards. The hero has no reveal.

### (3) KV checklist (every item built and visible in the first screen at 1440×900 and 1280×800)
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Centred 720×400 slide, lit, soft shadow `#AAA 0 0 6px` | Col 2: tall film-grain photo of a marked-up report spread, raised 24px above cols 1/3, shadow `0 0 6px #AAA`, with own inline-SVG pencil marks (one red #C4452D loop + two margin ticks, stroke 2px, ≤3% of area) | middle third, full collage height + 24px | `sp-parallax`, `--sp-par: 6%` (no reveal) | hero-spread.webp |
| 2 | Dimmed neighbour slides cut by viewport | Col 1 lower photo + col 3 two stacked photos, overlay `rgba(239,239,239,.35)`, outer edges touch the viewport (alignfull, no side padding) | left third lower 42%; right third top 55% / bottom 45% | still; hover none | hero-proofs.webp, hero-bound.webp, hero-hands.webp |
| 3 | White text panel beside the slide | **Solid ink panel #2C2A28** in col 1 top 58%: kicker (12px caps #E1E9EB), H1 "Kessan Editor" (Fraunces 4.5rem), 2-line lead, one outline pill on dark (white 1px) "See the reports" | left third, top | CSS load fade 0.6s ease (opacity only, `@media (prefers-reduced-motion: no-preference)`) | — |
| 4 | Release shelf: covers on grey mats with date tabs | Card row of 4 compact cover-mat cards (T1 compact) on a white sheet, radius 20 top corners, overlapping the collage bottom by 48px | hero foot, 1100 container | hover lift `translateY(-3px)` 0.2s ease | cover-01…04.webp |
| 5 | Slider dots + round arrow buttons | 4 dots (10px, 1px #9E9E9E ring, first filled #333) + one 35px #333 disc with white chevron → /reports/ | right end of the card-row sheet's header line | hover 0.2s (disc → #2C2A28) | — |
| 6 | White header + dark tool bar #636363 | Centred header (92px) + 56px #636363 bar: "Now booking spring 2027 reports" left, "Print calendar →" right, white 14px | top, full width | none | — |

---

## 3. First screen composition

**hero_composition: collage · hero_text: on-solid-panel · hero_footer: card-row · hero_fingerprint: collage/on-solid-panel/card-row**

- **collage**: an alignfull group of three equal columns (`grid-template-columns: repeat(3, 1fr)`, gap 12px, no outer padding). Height is `clamp(420px, 52vh, 480px)` at desktop. Column 1 is the ink panel on top (58%) with hero-proofs below (42%). Column 2 is hero-spread across the full height, starting 24px higher (`margin-top: -24px`, z-index 2, shadow `0 0 6px #AAA`). Column 3 is hero-bound (55%) over hero-hands (45%). Images use `object-fit: cover` and radius 0 (tok e: radius 0). Grain ground #EFEFEF shows in the 12px gaps. This is **not** full-bleed text-on-photo: no text sits on any photo.
- **on-solid-panel**: all hero text is on the #2C2A28 panel, padded 40px/36px, white text, bottom-aligned. Kicker `Independent editor · annual reports for listed boards` is 12px caps with ls 1px in #E1E9EB. The H1 "Kessan Editor" is Fraunces 800, `clamp(2.75rem, 4.6vw, 4.5rem)`, line-height 1.02, ls 1px. The lead is 2 lines, 1.0625rem/1.6, #EFEFEF: "Your board receives ninety pages the week before print. I make it one book with one argument." Then the pill: outline 1px #FFF, radius 30, height 48, with a 28px round white disc holding an ink chevron (tok d button, scaled).
- **card-row**: a white sheet (1100px, radius `20px 20px 0 0`, padding 24px 32px 28px) rises 48px into the collage. Its header line has the left label `– In hand this month` (14px 700 #C4452D) and dots + arrow on the right (KV 5). Below are 4 compact T1 cards separated by dotted 1px #C9C9C9 dividers. Each card has a 120×120 #E9E9E9 mat with the cover (84×120 region, shadow `rgba(0,0,0,.16) 0 3px 6px`) and the tab `Print 04 Dec` (96×24, 1px #AAA, 13px #8A8A8A) docked on the mat's bottom-right edge. Text sits to the right of the mat: dash category (13px 700 amber #E08A1E) and serif title (Fraunces 700 1.0625rem). Everything is visible above the fold at 1440×900 (header 92 + bar 56 + collage 480 − 48 + sheet ≈ 190 = 770 px).
- **Mobile 390px**: the order is ink panel (full width, H1 2.75rem, normal flow), then hero-spread (4:5, full width, parallax kept at `--sp-par: 4%`), then a 3-up strip of hero-proofs / hero-bound / hero-hands (1:1, 4px gap). The card row becomes a 2×2 grid, the tab drops into flow below the mat, and the dots are hidden. No vertical text, no absolutely positioned labels, and no overlap at 390px.
- No form, table or search box in the first screen.

---

## 4. Home blocks (order, purpose, layout, photos, copy)
Page ground: grain #EFEFEF for header/hero and the T2 band; white #FFFFFF for problem, method, notes sheet, fees and close.

| # | Block | Purpose / layout | Photos | Copy |
|---|---|---|---|---|
| 1 | Header (centred) | Row 1: centred wordmark "Kessan Editor" (Fraunces 700 1.5rem) with a tiny pencil glyph. Row 2: centred nav (About · Method · Services · Fees · Reports · Notes · Contact) 15px 600 ls 1px, language switcher at the far right. Then the 56px #636363 bar. One menu only. | — | bar line + link |
| 2 | Hero collage + card row (§3) | KV | hero-spread, hero-proofs, hero-bound, hero-hands, cover-01…04 (8) | H1, 2-line lead, 4 card titles |
| 3 | Problem: "Ninety pages, the week before print" | White. Left 5/12: dash label `– The problem` + H2 + 3 paragraphs (~170 words: drafts written by 11 departments, the chairman's letter arguing something different from the numbers, the printer's slot that will not move). Right 7/12: problem-draft (3:2) on a 32px #E9E9E9 mat with soft shadow and a docked tab `Draft v7 · 92 pp` (T1 echo). | problem-draft | ~170 words |
| 4 | Method: "One argument, from draft to bound book" | White, separated from 3 by a 1px dotted #C9C9C9 rule. Left 5/12: method-desk (4:5). Right 7/12: **2×2 grid** with dotted dividers (Read · Argue · Cut · Bind). Each cell has a numeral (Fraunces 2.75rem #8A8A8A), H3 (Fraunces 800 1.25rem) and ~40 words. `sp-stagger` + `sp-reveal--up` on cells. | method-desk | ~180 words |
| 5 | Proof: T2 grain hump band "Reports that went to print" | Hump band (radius 200px top). Icon + 320px hairlines + H2. Inside, 2 columns: a white radius-20 card (case "Halden Freight 2025": dash label, Fraunces H3, ~90 words, credit line) and a radius-20 frame with band-press (16:10) as `sp-parallax --sp-par 8%`. Under them is a 3-figure row (sp-count): `92 → 64` pages · `11` weeks · `5` languages, from that case. Then the outline pill "All reports" (272×56, radius 30, chevron disc). | band-press | ~120 words |
| 6 | Notes: T3 dome tabs | Domes on the grain ground (Notes active / Print calendar), white sheet of 6 note rows (3×2, dotted dividers, 110×110 icon frames, date, Fraunces title, orange tag). Outline pill "All notes". | — (line icons) | 6 titles |
| 7 | Fees (support title bar) | White. Ink title bar "Fees, 2027 cycle" + tag. Full-width fee list (1100px): 6 rows, dotted separators, name + one-line scope left, price right (`white-space: nowrap; text-align: right`). Note line: "Fees exclude printing and translation into a sixth language." | — | 6 rows |
| 8 | Close: "Book a print slot" | White. Left 4/12: portrait-editor (4:5) on a #E9E9E9 mat with the tab `Since 2014`. Right 8/12: H2, ~70 words (book 10 weeks before print; the first call is 30 min with no fee), hours, address, two buttons: "Book a slot" (→ /booking/) and "Write to me" (mailto). No form here. | portrait-editor | ~80 words |
| — | Footer (ink #2C2A28) | 3 columns: studio + address + hours; links; **newsletter subscribe slot** (dark tokens, §10). The footer is not in the first screen. | — | |

Home photo positions: 12 (hero 4 + covers 4 + problem-draft + method-desk + band-press + portrait-editor). No photo repeats on the page. Home copy is ≥ 600 English words, with 3+ narrative paragraphs (block 3).

### Comparison with recent homes
| Theme | Home block order | Kessan differs because |
|---|---|---|
| Naibu Forum | split header → framed window + stats → offset intro → notice masonry → dark tonal pair → ring ledger → portrait strip | centred header; collage + ink panel + card row hero; no stats strip under hero; notes are dome tabs, not masonry |
| Genko Coach | tagline+nav → arch-window sheet → drawer narrative → window cards bleeding right → fees table → parallax long-table → 4-col method line → portrait | method is a 2×2 dotted grid beside a photo (not a 4-col line); parallax lives in the hero and a hump band card, not a table band; fees come after proof and notes |
| Kukan Studio | product-grid hero with violet shutter → narrative → drifting strip → wave-edge how-to → disc filter tile grid | no shutter, no colour block, no marquee; hump band (radius 200) instead of a wave edge; quiet ink palette |
| Saiyo Partners | split nav → 58/42 photo + band hero with logo bar → offset case wall → charcoal statement → 3 tiles → CTA → parallax quote | equal three-column collage, not 58/42; no logo bar; cases sit in one white card inside a grain band, not a wall |

---

## 5. Inner pages (≥8; slugs identical in all locales)
| Slug | Page | Key points | Signature | Images |
|---|---|---|---|---|
| about | About the editor | 18 years in financial print, founded the studio in 2014; how a draft is read; 4 "editions on my shelf" (T1); hump band "How I read a draft"; the team of 7 as a list (name, role, one line; no 4-person photo grid) | T1, T2 | portrait-editor, team-table |
| method | Method | Read · Argue · Cut · Bind, each a section with timing (weeks 1–2, 3–4, 5–8, 9–11); a hump band holding the stage card; a "what the board signs off" list | T2 | method-desk, hero-hands |
| services | Services | 4 report types as T1 mats (Annual report, Integrated/sustainability report, Chairman's & CEO letters, Five-language editions); the heibonsha-style series list with coloured squares | T1, support | boardroom |
| fees | Fees | the 6 fixed fees (full-width list, nowrap prices); dome tabs Single report / Annual retainer (#retainer anchor exists); hump band "What a fee includes"; payment terms (40% on booking, 60% on print sign-off) | T2, T3, support | boardroom (band frame) |
| reports | Reports (cases) | 8 cover-mat cards (4 cases + 4 earlier editions); the 4 cases as alternating sections in a hump band card: problem → method → proof | T1, T2 | cover-01…04, problem-draft |
| languages | Five languages | en, zh-TW, ja, fr, de editions as 5 T1 mats (cover-05 multilingual proofs); how one argument survives translation; review partners | T1 | translation-proofs |
| notes (posts page) | Notes | posts archive: dome tabs (Notes active) + T1 mat post cards (featured image on mat, date tab = post date) | T1, T3 | notes-pencil (default) |
| booking | Book a print slot | dome tabs (Print calendar active); `#calendar` = list of 2027 print windows (Mar 2–20, Mar 23–Apr 10, Apr 13–30 open; Feb full) as a stacked list; form slot (contact kind) + mailto fallback | T3, support | studio-window |
| newsletter | The Proof Letter | standalone subscribe page: monthly letter on report writing; email + submit (form slot); 3 past issue titles | — | notes-pencil |
| contact | Contact | address, hours, first-call note; form slot (contact) + mailto fallback; hump band with address card | T2 | studio-window |
| article / category / tag | templates | single: Fraunces 2.75rem title, date tab style meta, 680px measure; archive/category/tag reuse the T1 mat cards | T1 | post images |

Posts: 6 notes (the same 6 titles shown on home), categories Writing / Print / Boards, tags chairman-letter, tables, translation, proofs.

---

## 6. Colour, type, responsive

### Colour (from tok a; ±5% max)
| Token | Hex | Role | Share (first screen) | Source |
|---|---|---|---|---|
| ink | #2C2A28 | hero panel, title bar, footer, headings on light | ~14% | row hex (ref ink #222222 warmed; the row hex is mandatory) |
| text | #222222 | body text | ~4% | tok a ink text |
| ground | #EFEFEF + grain | page ground, hump band | ~35% | tok a page ground |
| white | #FFFFFF | header, sheets, cards | ~25% | tok a |
| bar | #636363 | tool bar under header | ~6% | tok a search band |
| mat | #E9E9E9 | cover mats | ~3% | tok e |
| tab-pale | #E1E9EB | kicker text, chips | <1% | tok a pale tab |
| dome-off | #D5D5D5 | inactive dome tab | 0 | tok f |
| rule | #C9C9C9 dotted / #DDDDDD frames / #AAAAAA tab border | dividers | — | tok d, f |
| muted | #8A8A8A (dates), #9E9E9E (dot ring), #333333 (arrow disc) | | | tok a/b (#999 darkened 5% for AA on white) |
| accent-red | #C4452D | pencil marks, dash labels | <1% | ref rose #D6004E → pencil red: an editor's correction pencil fits the industry; a magenta reads as retail |
| accent-amber | #E08A1E | category labels | <0.5% | ref orange #F39800 −5% lightness for AA on white at 14px bold |
| teal | #14808F | line icons, focus ring | <0.5% | ref teal #14A0B4 −5% lightness (+contrast) |
Photos: ~22%, neutral and grainy. **First-screen saturated share: target ≤5%** (accent marks + tabs + any photo chroma). Check with scripts/check-first-screen.py at the 15% hard limit. No beige or cream anywhere.
Grain: one shared texture `assets/img/grain.webp` (≤40 KB, 400×400 tile, generated noise only, not a copy of the reference's bg.jpg) on #EFEFEF at `background-blend-mode: multiply`.

### Type (font_direction: serif)
- Latin display: **Fraunces** (variable, opsz/wght; ship 600–900 woff2 latin subset). Latin body/UI: **Source Sans 3** (400, 600, 700).
- zh-TW headings: `"Fraunces", "Noto Serif TC", serif` (Noto Serif TC 700 subset, Mincho/Ming style). ja headings: `"Fraunces", "Noto Serif JP", serif` (Noto Serif JP 700 subset).
- Body stacks: en/fr/de `"Source Sans 3", system-ui, sans-serif`; zh-TW `"Source Sans 3", "PingFang TC", "Microsoft JhengHei", sans-serif`; ja `"Source Sans 3", "Hiragino Sans", "Yu Gothic", sans-serif`. Body stacks contain no bundled zh/ja font (repo gate).
- All loaded via theme.json `fontFamilies` + `fontFace` (editor = front end), with zh-TW/ja subsets built the Hokuto/Hada way. Copy shared/inc/editor-lang.php → inc/editor-lang.php and require it (the theme uses `:lang()`).
- Scale (theme.json fontSizes): xs 0.75rem (labels, caps, ls 1px) · sm 0.875rem (dash category 700, tok f 14px) · base 1rem/1.8 (tok b prose 1.8) · md 1.25rem (H3, Fraunces 800, tok b 20px 900 → 800 in Fraunces) · lg 1.875rem (H2, Fraunces 700, tok b 30px) · xl 2.75rem (page titles) · xxl **4.5rem** (hero H1; max ≥4.25rem ✓).
- Letter-spacing: headings 1px (tok b). Body 0.02em (tok b uses 1px everywhere; 1px on Latin body text reads loose, so this is a reduction). CJK: body 1.85 line-height, headings ×0.75 size, ls 0.04em. fr/de: `hyphens: auto`.
- Uppercase only for Latin micro-labels (xs). Mixed case for headings.

### Shape, spacing (tok c, d)
Content 1100px, wide 1240px; section padding 96px desktop / 64px mobile; hump radius 200px (96px <782px); cards and sheets radius 20; icon frames radius 10; cover and photo radius 0 (except the T2 photo frame at 20); pills radius 30, 272×56 with a 28px chevron disc; title bar radius 6; dotted dividers 1px #C9C9C9; cover shadow `rgba(0,0,0,.16) 0 3px 6px`; lit-slide shadow `0 0 6px #AAA`.

### Responsive
- 390px first screen: no vertical text, no absolutely positioned labels over text or photos (the date tab is in flow), no horizontal overflow.
- Fee list / any price table at ≥782px: full content width (1100px), price column `white-space: nowrap; text-align: right`, never clipped at 800 or 1280. Under 782px every table stacks (name, scope and price on separate lines; the price is still right-aligned).
- Collage → stacked (§3). 2×2 method → 1 column. T1 grids 4 → 2 columns. Domes stay half-discs at 50% width.

---

## 7. Fixed facts (identical on home, inner pages, five locales)
- Studio: **Kessan Editor**, Studio 3, 21 Ropewalk Lane, Northport (fictional, international-neutral). Founded **2014**. hello@kessan-editor.example
- Hours: Mon–Thu 09:00–17:30, Fri 09:00–13:00 (CET). Closed weekends. In print week the studio is reachable Saturday 10:00–14:00.
- Booking: book **10 weeks** before the print date. The first call is 30 min with no fee.
- People (7): **Ilse Marrow** (principal editor, founder) · **Tomas Reyes** (production editor) · **Priya Anand** (tables & figures editor) · **Jonas Feld** (proofreader) · **Amara Okafor** (typesetter, partner studio) · **Lena Sørby** (translation coordinator) · **Owen Hale** (print liaison).
- Method (4 stages, 11 weeks): Read (wk 1–2) · Argue (wk 3–4) · Cut (wk 5–8) · Bind (wk 9–11).
- Fees (6, EUR, ex VAT):
  1. Chairman's & CEO letters — €2,400
  2. Narrative & argument pass (up to 120 pp) — €6,200
  3. Full report edit, draft to print (up to 120 pp) — €14,800
  4. Tables & figures consistency check — €3,100
  5. Proof & print sign-off (2 rounds) — €3,600
  6. Each additional language edition (of en, zh-TW, ja, fr, de) — €1,100
  Annual retainer (full edit + 2 languages + interim letter) — €19,500 (shown on Fees #retainer only as part of the dome-tab sheet).
- Cases (4, fictional companies): **Halden Freight** 2025 annual report (92 → 64 pp, 11 weeks, 5 languages) · **Corvane Water** 2025 integrated report (a 140-page draft in two volumes → one volume of 88 pp) · **Mirow Instruments** chairman's letter (9 drafts → 1, 1,100 words) · **Velta Housing** sustainability report (the tables restructured: 41 → 18).
- Print windows 2027: Feb (full) · Mar 2–20 · Mar 23–Apr 10 · Apr 13–30.
- Hero card row: cover-01 Halden Freight "Print 04 Dec" · cover-02 Corvane Water "Print 11 Dec" · cover-03 Velta Housing "Print 15 Jan" · cover-04 Mirow Instruments "Print 22 Jan".
- No guarantees, awards, real media, real companies or real people.

---

## 8. Images (17, IMAGERY = photo)
STYLE (one string for all):
`Documentary editorial photograph on 35mm film, visible fine film grain, soft natural window light, high-key but muted neutral palette of warm greys, off-white paper and charcoal ink, shallow depth of field, calm and precise, international modern office or studio setting, no readable text, no logos, no brand marks, no faces in close-up unless specified, realistic hands.`
Generate with scripts/grok-image.sh one at a time. Read every image and regenerate if it has text, a logo, broken hands, or drifts from the style. Each ≤300 KB, ≤2000 px, webp, no cut-outs.

| # | File | Subject / composition | Ratio | Used on (★ = home) |
|---|---|---|---|---|
| 1 | hero-spread.webp | overhead: an open printed report spread covered in pencil marks, sticky flags, a pencil lying across | 3:4 | ★ hero col 2 |
| 2 | hero-proofs.webp | a stack of loose proof pages with a bulldog clip on a grey desk, side light | 4:3 | ★ hero col 1 lower |
| 3 | hero-bound.webp | close-up of the spine and fore-edge of a freshly bound report on a desk | 4:3 | ★ hero col 3 top |
| 4 | hero-hands.webp | hands holding a pencil over a printed table of figures (unreadable), ruler beside | 4:3 | ★ hero col 3 bottom |
| 5 | cover-01.webp | a plain bound report cover, deep slate board with blind-embossed line, upright, plain grey background | 0.7:1 | ★ hero card · reports |
| 6 | cover-02.webp | the same, pale stone cover with a thin ink stripe | 0.7:1 | ★ hero card · reports |
| 7 | cover-03.webp | the same, muted sage linen cover | 0.7:1 | ★ hero card · reports |
| 8 | cover-04.webp | the same, warm grey cover with a small debossed square | 0.7:1 | ★ hero card · reports |
| 9 | problem-draft.webp | a thick ring-bound printed draft with dozens of coloured sticky tabs, on a meeting table | 3:2 | ★ problem block |
| 10 | method-desk.webp | an editor (shoulders and hands, face out of frame) reading a proof at a wooden desk by a window | 4:5 | ★ method · method page |
| 11 | band-press.webp | printed sheets coming off an offset press in a print shop, motion soft | 16:10 | ★ T2 band (parallax) |
| 12 | portrait-editor.webp | portrait of a woman in her 40s, the principal editor, seated at a desk with proofs, calm, looking slightly off-camera | 4:5 | ★ close · about |
| 13 | team-table.webp | four people of diverse backgrounds around a table reviewing printed spreads, seen from above-side | 3:2 | about |
| 14 | boardroom.webp | an empty boardroom table with printed reports and water glasses, morning light | 16:9 | services |
| 15 | translation-proofs.webp | five printed proofs laid side by side (scripts unreadable), pencil marks | 3:2 | languages |
| 16 | studio-window.webp | the studio corner: shelves of bound reports, a desk lamp, window | 4:5 | contact · booking |
| 17 | notes-pencil.webp | macro of a sharpened pencil, eraser crumbs and a page corner | 1:1 | notes (default) · newsletter |
Same-page duplicates: none. Inner-page reuse of home images is allowed (different pages); each page uses each image at most once.

---

## 9. Scroll effects (sp-scroll, copied unchanged from pipeline/assets/sp-scroll/)
| Effect | Class | Where | Source / trigger / time / easing |
|---|---|---|---|
| Hero parallax (lit-slide drift) | `sp-parallax` on the col-2 figure, `--sp-par: 6%` (mobile 4%) | hero col 2 (hero-spread). The foreground (ink panel, card row) does not move. | iwanami centred Swiper slide 0.3s ease → translated to CSS scroll-driven parallax (IO fallback in sp-scroll.js) |
| Band parallax | `sp-parallax` on the T2 photo frame, `--sp-par: 8%` (mobile 6%) | home T2 band (band-press); reports page case band | iwanami grain band lifting out of the page; linear (scroll-driven) |
| Shelf stagger | parent `sp-stagger`, children `sp-reveal sp-reveal--up` (`--sp-dist: 24px`, `--sp-dur: .7s`, ease `cubic-bezier(.2,.6,.2,1)`, 90ms step) | method 2×2 cells; notes sheet rows; reports/about T1 grids (not the hero card row) | iwanami shelf grid (ours); IO threshold 0.01 |
| Count | `sp-count` | the 3 figures in the T2 band (92 → 64, 11, 5) | 1.2s easeOutCubic |
Hero: no reveal. No reveal on forms, the fee list or legal text. Cover hover lift: `transform: translateY(-3px)`, 0.2s ease (tok g). Reduced motion, `?sp-static`, no-JS and the editor all show the final state.

**Parallax (required):** home hero col 2, background = hero-spread (figure>img), foreground = ink name panel + card row (static), `--sp-par: 6%` desktop / 4% mobile. The reference's slow centred slide motion becomes a slow drift. Second instance: T2 band photo at 8%. Both must pass check-parallax.mjs (≥6px delta, 0 under reduced motion).

---

## 10. Form contract v1 (steps/form-contract-v1 present)
- Copy pipeline/assets/forms/shippress-forms.php → inc/, plus its CSS/JS → assets/ unchanged; require it in functions.php.
- **Contact** (/contact/, below the address band) and **Booking** (/booking/, below #calendar): `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`. The fallback is the existing mailto button (`hello@kessan-editor.example`, label `contact_email`), buffered literal markup. Never link back to /contact/. Plugin forms (CF7/WPForms) show when available.
- **Newsletter** (/newsletter/, "The Proof Letter", standalone page) and the **footer subscribe column** (all pages, including home; dark ground): `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@kessan-editor.example', 'label' => forms_email, 'submit' => forms_subscribe, 'notice' => forms_mail_notice, 'subject' => forms_mail_subject ) )`. MailPoet / MC4WP first; CF7/WPForms only with an explicitly set newsletter form id. With no plugin: a required email field + submit doing a native mailto POST, with the visible notice "Opens your email app. Send the request to subscribe; you are not subscribed yet."
- Fields: contact (plugin-provided) — name, company, email, report & print date, message. Newsletter — email only.
- Tokens → `--sp-form-*`: light ground: input bg #FFFFFF, border 1px #AAAAAA, radius 10, text #222222, label 14px 600 Source Sans 3, submit = ink #2C2A28 pill radius 30 white text. Dark ground (footer #2C2A28): input bg #3A3835, border #8A8A8A, text #FFFFFF, label #E1E9EB, submit = white pill with ink text. Focus: 2px #14808F outline, 2px offset (both grounds). Error: #C4452D text + 1px #C4452D border with a message under the field. Success: #14808F text on #E1E9EB.
- Five-locale keys in inc/i18n/en.php first: `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email`, plus `forms_name`, `forms_company`, `forms_print_date`, `forms_message`. Extract with `L10N_SEMANTIC=1`; translate all four other dictionaries.
- No sp-reveal on forms. No form in the home first screen (the footer form is far below).

---

## 11. Similarity table (target 80%)
| Dimension | Reference value (tok) | Kessan value |
|---|---|---|
| Page ground | #EFEFEF + paper grain (a) | #EFEFEF + own grain tile |
| Sheets / header | #FFFFFF (a) | #FFFFFF |
| Tool bar | #636363, 56px (a, c) | #636363, 56px |
| Ink | #222222 (a) | text #222222; panels #2C2A28 (row hex) |
| Accents | teal #14A0B4, orange #F39800, rose #D6004E (a) | #14808F, #E08A1E, #C4452D (pencil red) |
| Saturated first screen | ~3% (a) | ≤5% |
| H2 | serif 700 30px ls 1px (b) | Fraunces 700 1.875rem ls 1px |
| H3 / card title | serif 900 20px ls 1px (b) | Fraunces 800 1.25rem ls 1px |
| Body | sans 16px / 1.8 (b) | Source Sans 3 1rem / 1.8 |
| Container | 1100px (c) | 1100px |
| Section padding | 64–96px (c) | 96px / 64px mobile |
| Cover mat | 240×240 #E9E9E9, cover 0.7:1, shadow rgba(0,0,0,.16) 0 3px 6px (e) | same; compact 120×120 in hero |
| Date tab | 130×30 white, 1px #AAA, bottom-right docked (e) | 130×30 (96×24 compact), same docking |
| Dividers | dotted 1px (f) | dotted 1px #C9C9C9 |
| Hump band | top radius ~200px, grain (d) | 200px (96 mobile) |
| White card in band | radius 20 (d) | radius 20 |
| Icon + hairlines | 60px book icon, 2×320px 1px #222 (f) | 60px report+pencil icon, 2×320px 1px #222 |
| Dome tabs | 380px half-discs, white / #D5D5D5 (f) | 380×106, white / #D5D5D5 |
| Notice frames | 110×110 radius 10, 1px #DDD (e) | same |
| Pill button | 272×56 radius 30, 1px #222, 28px chevron disc (d) | same |
| Slide shadow | #AAA 0 0 6px, neighbours dimmed 40% (d) | col 2 `0 0 6px #AAA`, neighbours 35% |
| Motion | slide 0.3s ease; hover 0.2s ease (g) | parallax 6% / 8%; hover 0.2s ease; stagger 0.7s |
| Imagery | photographs of covers (e) | film-grain photos of reports, covers |

---

## 12. Home acceptance checklist
- [ ] Header: centred wordmark + centred nav (one menu), #636363 56px bar with the booking line.
- [ ] Hero = three equal columns: ink panel top-left with H1 4.5rem, lit centre photo raised 24px with shadow and pencil-mark SVG, dimmed neighbours touching the viewport edges; no text on any photo.
- [ ] Card row of 4 cover-mat cards with docked `Print __` tabs, dots + round arrow, visible above the fold at 1440×900 and 1280×800.
- [ ] KV items 1–6 all present.
- [ ] T1 visible in the hero and in the problem block mat; T2 hump band with a 200px top radius, icon + hairlines, white radius-20 card; T3 half-disc dome tabs fused to the white sheet.
- [ ] Ink title bar above a full-width fee list; prices nowrap and right-aligned at 800/1280; stacked at 390.
- [ ] 12 photo positions, no duplicates; ≥600 words; 3+ narrative paragraphs.
- [ ] sp-parallax on hero col 2 (6%) and the band photo (8%); sp-stagger on method/notes; sp-count on band figures; no reveal in the hero or on forms/fees.
- [ ] First-screen saturated ≤5% (script ≤15%); no beige; fonts identical in editor and front end.
- [ ] 390px: stacked hero, no absolutely positioned labels, no overflow; auto-gates pass.
- [ ] Footer newsletter slot renders an email field + submit with no plugins, plus the mailto notice.
- [ ] Fixed facts (fees, people, cases, hours, address) match §7 exactly.
