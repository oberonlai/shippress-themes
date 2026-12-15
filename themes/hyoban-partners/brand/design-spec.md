# Design spec - Hyoban Partners (hyoban-partners)

Row b56-2 - type `landing` - track marketing - palette_energy **vivid** - font_direction **sans** - IMAGERY **photo**.
Main reference: Hot Pepper Gourmet https://www.hotpepper.jp/ (rank tiles from Hot Pepper Beauty, same site family). Secondary: Jalan https://www.jalan.net/ (promo numerals).
Tokens: `brand/reference-tokens.md` (cited below as `tok(a)`...`tok(g)`). Screens: `brand/ref/`.
Similarity target: ~80% of the reference's colour relation, image presentation, decoration and layout grammar; 0% of its assets, text or logo. All photos generated, all copy our own.

Business in one line: Hyoban Partners runs **tiering sessions** for infrastructure-software vendors (databases, observability, networking, CI) - a half-day working session that sorts the industry-analyst firms into Tier 1 / 2 / 3 and writes one right briefing per firm, instead of one deck sent to all. The home page is one long conversion page whose single repeated CTA is **"Book a tiering session"**.

---

## 1. Signature techniques (3, do not dilute)

### S1 - Docked booking bar across the hero seam (hotpepper.jp first screen, `ref/hpg-first.png` y 347-397, `tok(d)`)
- Reference: a white bar, radius 5px, shadow `0 2px 8px rgba(0,0,0,.2)`, sits half over the bottom edge of the rounded KV photo window (top:-30px); inside, a bold label cell with an icon, a 1px vertical divider, then a row of region tabs.
- Ours (home hero footer = `booking-bar`): white bar, `border-radius:5px`, `box-shadow:0 2px 8px rgba(0,0,0,.2)`, height 64px desktop, width = container (1200px max) minus 0, centred, **straddling the bottom edge of the hero** (`margin-top:-32px`, z-index 2) so half overlaps the photo + vermilion panel and half sits on white below. Cells: (1) label cell 260px: small vermilion calendar glyph (own inline SVG, 18px) + "Next tiering sessions" 15px/700 ink; (2) 1px #CCCCCC divider 28px tall; (3) four date tabs ("Tue 12 Jan", "Thu 21 Jan", "Tue 2 Feb", "Thu 11 Feb") 15px/700 #333, each with a small grey "4 seats" 12px line under (2 lines) - tabs are anchor links to `#calendar`; (4) right cell: vermilion pill button "Book a session" (#E23B2F bg, white text, radius 2px per `tok(d)` buttons, 44px tall, padding 0 24px).
- Hover: tab text -> #E23B2F with 2px underline, 300ms ease (`tok(g)`).
- Must not dilute: white bar on top of BOTH the photo and the red panel (the seam must be visibly crossed), the shadow, the label-cell divider, the date tabs. Not a form; no inputs.
- Repeats on home: section 10 (final booking band) reuses the same bar, docked across the top edge of the ink band (half on white, half on ink).
- Mobile 390px: bar becomes static (no negative margin overlap of text), full width minus 16px, stacked: label row, then tabs as a 2x2 grid, then full-width button. No absolute positioning.

### S2 - Grey title strip with 4px vermilion pole + white inset sheets in a 3px grey frame (hotpepper.jp articles, `ref/scroll-hpg-s900.png`, `ref/scroll-hpg-s1800.png`, `tok(c)(d)(f)`)
- Reference: section titles sit on a #EFEFEF strip, 16px/700, with a 4px red pole at the left; under them a white sheet (radius 4px) inset inside a 3px #EFEFEF frame, padding 10px; two columns ~465px each, gap ~20px.
- Ours: every home section heading after the hero = **title strip**: full container width, background #EFEFEF, padding 14px 20px, `border-left:4px solid #E23B2F` (the pole), radius 4px 4px 0 0; strip holds a small eyebrow (13px/700 uppercase, letter-spacing .08em, #E23B2F) and the H2 (see type scale, H2 is large; the strip grows to fit). Content beneath sits in **sheets**: white `#FFFFFF`, radius 4px, inside a 3px #EFEFEF frame (`border:3px solid #EFEFEF`), inner padding 24px (scaled up from 10px for our larger type; ratio kept frame:padding ~1:8).
- Used at full strength in home section 3 (agenda sheets, two columns 1fr 1fr gap 20px) and section 8 (briefing notes rows).
- Must not dilute: the 4px pole must be vermilion, the strip must be visibly grey (#EFEFEF, not white), the 3px frame must show.

### S3 - Rank trio with crown glyph + huge numeral, descending tile sizes (Hot Pepper Beauty ranking `ref/scroll-hpb-s2700.png`) + Jalan promo numeral (`ref/jln-first.png`, `tok(b)`)
- Reference: three ranked tiles, crown glyph over a large numeral 1/2/3, the photo shrinking from 1 to 3; Jalan tiles: huge 700-900 numeral, small prefix above, small unit beside.
- Ours (home section 4 "Three tiers, three briefings"): three photo tiles on one shared bottom baseline (`align-items:end`), widths 5fr / 4fr / 3fr, photo ratios 4:5 / 1:1 / 4:3 so heights descend clearly (approx 460 / 330 / 200px at 1200). Above each photo: own-drawn flag-crown glyph (inline SVG, 28px, #E23B2F, three points + band; not the Hot Pepper crown) + numeral "1" / "2" / "3" in Hanken Grotesk 800 at `clamp(4.5rem, 9vw, 7.5rem)` vermilion, line-height .9, with tiny prefix "TIER" 13px/700 above. Under each photo: tier name, one sentence, and a promo-numeral line (C4): e.g. "up to **6** firms" - prefix 13px, numeral 3rem/800 vermilion with `sp-count`, unit 15px.
- Must not dilute: descending sizes on a shared baseline, huge vermilion numerals, crown glyph.

### Carry-through to inner pages (>= 4, all 8 below use at least one)
| Page | S1 bar | S2 strip+sheet | S3 numeral/crown |
| About | - | strips for every H2; story in framed sheets | founding year as promo numeral |
| Tiering session (service) | docked bar under page hero (photo-left/vermilion panel mini-hero 50vh) | agenda in sheets | tier trio small version |
| Fees | bar at page foot | fees table inside a framed sheet | price numerals in Jalan style |
| Team | - | strips; each person a framed sheet with photo 1:1 left (70px reference -> 160px) | - |
| Briefing notes (news) / article | - | post list as framed sheets, 1:1 thumb left | - |
| Calendar (booking) | the full bar + seats list | sheets per date | seats-left numerals |
| FAQ | - | strips per group, answers in sheets | - |
| Contact | - | form/mailto inside a framed sheet | - |
| Newsletter (waitlist) | - | strip + framed sheet holding the slot | "2 cohorts / year" numeral |

---

## 2. Key visual concept

### (1) Reference first screen - concept, story, signature motion (hotpepper.jp)
A 6px red bar across the very top and a small logo; under it a wide rounded photo window (~1360x300, radius 12px, 40px side margins) showing a wooden table **from directly above**: hands reaching in from the edges, plates, glasses, a pizza at the centre - a group gathered around one meal. A white shadowed region bar is docked across the window's bottom edge. Story: *everyone gathers around a good table; pick the right place for the group and reserve it in a minute.* Motion: 3-4 KV photos stacked, cross-fading in turn; each one scales 1.1 -> 1 as it fades in (keyframes over 15s, delays 0/5/10s, ease), text fades in once (2s).

### (2) Our translation - same scene type, same composition idea, same motion, our industry
Scene: a **high-key briefing room shot from directly above** - a long white table, hands reaching in from the edges (an analyst and two vendor leads), printed tier charts, a laptop, coffee cups, one finger pointing at a single printed page at the centre. Story: *everyone around one table, one right briefing per firm - not one deck for all; pick the next tiering session and book a seat.* Image type: photography, overhead, documentary, bright daylight (same as reference). Motion: identical concept - three overhead photos stacked in the hero photo frame, cross-fade + scale 1.1 -> 1, 15s cycle, 0/5/10s delays; panel text fades in once.
Composition is converted to the row's required `split-photo-left` (photo left, solid vermilion panel right) - we keep the scene, the overhead table, the rounded photo window, the docked white bar and the motion.

### (3) KV checklist (every item built and visible in the first screen at 1440x900 and 1280x800)
| # | Reference element | Our equivalent | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Overhead table photo window, radius 12 | Overhead briefing-table photo in a rounded window (radius 12px on the outer-left corners, 0 at the seam), 3 photos stacked | left 56% of hero, full hero height | cross-fade + scale(1.1)->scale(1), 15s infinite, delays 0/5/10s, ease (theme CSS; reduced-motion/`?sp-static` -> photo 1 static at scale 1) | `hero-table.webp`, `hero-notes.webp`, `hero-whiteboard.webp` |
| 2 | 6px red top bar + small logo | 6px #E23B2F bar across top of page, header below with centred wordmark and split nav | very top | none | - |
| 3 | White region bar docked on the photo edge | Booking bar S1 straddling the bottom edge of photo AND panel | hero foot, -32px overlap | hover 300ms ease | - |
| 4 | Red as the identity colour + title | Solid vermilion panel holding "Hyoban Partners" eyebrow, H1, promise line, CTA | right 44% | text fade-up once on load: opacity 0->1, translateY 12px->0, 1.2s ease (load only, not sp-reveal; final under reduced-motion) | - |
| 5 | Hands of several people reaching into one table | Three pairs of hands in photo 1 (vendor lead, analyst, consultant) pointing at one printed sheet | photo centre | part of #1 | `hero-table.webp` |
| 6 | Small red section pole under the KV | First title strip with vermilion pole visible just below the bar at 900px height (section 2 strip top must be <= 860px at 1440x900) | below bar | none | - |

---

## 3. First screen composition

**hero_composition: split-photo-left - hero_text: on-solid-panel - hero_footer: booking-bar - hero_fingerprint: split-photo-left/on-solid-panel/booking-bar**

- **split-photo-left**: hero is a 2-column Group, `grid-template-columns: 56fr 44fr`, no gap, height `min(78vh, 680px)` desktop (min 560px). Left column = photo frame (overflow clip; three stacked `img` absolutely filling the frame, object-fit cover, object-position 50% 50%), with `border-radius:12px 0 0 12px` (tok(d) 12px), outer left margin 40px at >=1280 (tok(d) 40px side margins); not full-bleed text overlay - **no text ever sits on the photo**.
- **on-solid-panel**: right column = solid #E23B2F panel, `border-radius:0 12px 12px 0`, padding 64px 56px 96px (bottom leaves room for the bar). Contents, left-aligned, white: eyebrow "Analyst relations for infrastructure software" 13px/700 uppercase .08em; H1 "One right briefing per firm." Hanken Grotesk 800 `clamp(2.75rem, 5vw, 4.5rem)` lh 1.02 letter-spacing -.02em; lede 18px/400 lh 1.6 max 34ch "We sort the analyst firms that matter to your category into three tiers, then write the briefing each one needs - in one half-day session."; CTA: white pill (bg #FFFFFF, text #E23B2F, radius 2px, 48px tall) "Book a tiering session" + text link "See the session agenda" white underline. Contrast white on #E23B2F = 4.6:1 (pass AA for >=18px bold; lede 18px - keep 18px min).
- **booking-bar**: S1 bar, docked across the bottom edge of both columns (`margin-top:-32px`, z 2), centred, max 1120px.
- Header (above hero): 6px vermilion top bar; split nav = left links "Session · Tiers · Calendar" (anchors), centred wordmark "Hyoban Partners" (Hanken 800 22px ink), right links "Fees · FAQ" + small vermilion outlined button "Book". Height 76px, white. One menu only.
- First-screen saturation: vermilion panel ~44% x ~85% of the hero ≈ 36-40% of the 1440x900 screen + pole/buttons ≈ 41%. **Limit 55%** (scripts/check-first-screen.py, vivid). Photos are high-key, low-saturation, so they add <3%.
- 390px mobile: stack - photo first (aspect 4:3, radius 12 top corners, no side margin beyond 16px), then vermilion panel (radius 0 0 12 12, padding 32px 20px 40px), H1 `2.5rem`, then the bar as a static stacked card (margin-top 16px, no overlap). No vertical text, no absolutely positioned labels over text. The cross-fade continues (photos are absolutely stacked inside their own frame only).

---

## 4. Home blocks (order, en)

Copy budget: >= 600 English words on home; >= 3 narrative paragraphs (section 2). Container 1200px (reference 950px scaled to our 1440 canvas; ratio of side gutters kept).

| # | Block | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 1 | Hero split + booking bar | promise + book | see §3 | `hero-table`, `hero-notes`, `hero-whiteboard` (3 positions) | eyebrow, H1, lede 35 words, CTA |
| 2 | "One deck, many firms" sticky-photo narrative (archetype sticky-media) | the problem and the method | 2 cols 5fr/7fr: **left** photo sticky (`position:sticky; top:96px`, ratio 4:5, radius 12px), **right** S2 title strip + three framed sheets stacked, each a paragraph (70-90 words) with a bold lead-in: "The deck problem", "What analysts actually ask", "What a tier changes". Mobile: photo becomes static above. | `briefing-room-wide.webp` | 3 paragraphs ~240 words |
| 3 | "Inside a tiering session" | the routine of the day (time rows) | S2 strip; then 2-column sheet grid (1fr 1fr, gap 20px): left sheet = time rows 09:30 / 10:15 / 11:30 / 12:30 / 13:30 (time 15px/700 vermilion tabular-nums, title 17px/700, one line text) with 1px #CCCCCC hairlines between rows; right sheet = photo top (3:2, radius 4px) + "What you leave with" list (4 items, vermilion 6px square bullets). `sp-stagger` on grid, sheets `sp-reveal sp-reveal--up` | `session-handsdown.webp` | 5 rows + 4 bullets |
| 4 | "Three tiers, three briefings" rank trio (S3 + C4) | explain tiers | strip; three tiles on a baseline 5fr/4fr/3fr gap 24px; under-photo text; numerals `sp-count`; parent `sp-stagger`, tiles `sp-reveal--up` | `tier-1-analyst.webp`, `tier-2-call.webp`, `tier-3-notes.webp` | 3 x 40 words |
| 5 | Parallax photo band | breath + quote | full-bleed `sp-parallax` (`--sp-par:10%`), height 62vh (min 420px), photo layer behind; foreground: a white framed sheet (3px #EFEFEF frame, radius 4px) at left of the container, max 460px, holding a 26px/600 quote by a named client role (fictional) + attribution | `window-light-table.webp` | 30 words |
| 6 | Session calendar with seats left (`#calendar`) | booking | strip; 4 date sheets in a row (1fr x4, gap 20px; 2x2 at <1024; stacked at <600): date (Hanken 800 2.5rem ink), city/format line, seats-left promo numeral "**4** seats" vermilion 3rem `sp-count` + "of 6", vermilion "Book this date" button (mailto/contact link with subject). Not a table. Sheets `sp-reveal--up` under `sp-stagger` | none | 4 x 20 words |
| 7 | Fees (`#fees`) | price | strip; full-width framed sheet holding the fees list (see §8): rows name + one line + price right `white-space:nowrap; text-align:right`, 1px #CCCCCC hairlines. **No reveal on fees.** Below: one line "All fees in EUR, excl. VAT." and the CTA | none | 5 rows |
| 8 | Briefing notes (latest 3 posts) | proof of thinking | strip; 3 rows as framed sheets: 1:1 thumbnail left 160px (reference 70px list thumb, scaled), title 20px/700, excerpt 2 lines, date 13px grey; `sp-reveal--up` on the list wrapper | `note-thumb-ledger.webp`, `note-thumb-headset.webp`, `note-thumb-chart.webp` (featured images of the 3 demo posts) | 3 titles + excerpts |
| 9 | FAQ | objections | strip; 6 `details` items in a framed sheet, summary 18px/700, 1px hairlines; chevron vermilion | none | 6 Q&A |
| 10 | Final booking band + waitlist | repeat CTA + newsletter | ink #1B1C20 full-bleed band, padding 120px 0; S1 bar docked across its top edge (half on white, half on ink); inside: H2 white "Book the next tiering session." + CTA vermilion; right half: "Not ready? Join the waitlist" + `shippress_form_slot` kind newsletter on dark (see §12). No reveal on the form | `team-at-table.webp` (left 40%, ratio 4:3, radius 12) | 40 words |

Home image positions: 3 (hero) + 1 + 1 + 3 + 1 + 3 + 1 = **13** (>= 8). No image repeated on the page.
Anchor menu items (header left/right): Session (#session = s3), Tiers (#tiers = s4), Calendar (#calendar), Fees (#fees), FAQ (#faq). The CTA "Book a tiering session" appears in hero, bar (x2), s6, s7, s10 - same wording everywhere.

### Not like the recent themes
| Theme | Their home order | Ours differs because |
|---|---|---|
| Saiyo Partners | split hero + logo bar -> case wall -> statement band -> service tiles -> parallax -> 4-phase cols -> fees -> team split -> journal + newsletter -> CTA | no logo bar, no case wall, no service tiles, no phase columns; our split hero has a solid vermilion panel + docked white bar, and s2 is a sticky photo narrative |
| Kukan Studio | poster-wall hero -> why -> site-walk strip -> day timeline -> disc grid -> fees -> parallax -> notes -> FAQ -> book | no poster wall, no horizontal strip, no disc grid; our day rows sit inside grey-framed sheets in a 2-col grid, not a timeline |
| Naibu Forum | framed window + stats -> intro -> notice masonry -> tonal pair -> ring ledger -> portrait strip -> day -> parallax -> stories -> FAQ -> newsletter | no masonry, no ring ledger, no portrait strip; stats replaced by the rank trio with descending tiles |
| Genko Coach | arch window -> drawer narrative -> tab-row card bleed -> fees table -> parallax -> steps -> coach -> notes -> FAQ -> book | no arch, no drawers, no tab-row cards, no method steps |
Unique to ours: docked booking bar crossing the photo/panel seam, grey pole strips + 3px framed sheets, descending rank trio, seat-count date sheets.

---

## 5. Inner pages (>= 8; all exist in demo content, all five languages)
1. **About** (`/about/`) - origin story (founded 2014 in Rotterdam by two former analyst-firm researchers), why tiers, values as 3 framed sheets, founding-year promo numeral "2014". Photo `about-office.webp` (wide 16:9 under strip).
2. **The tiering session** (`/tiering-session/`) - mini-hero split (photo left `whiteboard-tiers-detail.webp` in `sp-parallax --sp-par:6%`, vermilion panel right, 50vh) + S1 bar; full agenda sheets; inputs we need from you; what you leave with; small tier trio (numerals only, no photos).
3. **Fees** (`/fees/`) - full fees sheet (same 5 items/prices as home), what's included, payment terms, cancellation (14 days), CTA bar at foot.
4. **Team** (`/team/`) - `team-portrait-group.webp` once at the top (16:9 under the strip); then 7 people (see §8) as framed sheets in 2 columns, each with an initials monogram at left (vermilion square 64px, white initials 22px/800) instead of individual portraits (no AI face grid), name 20px/700, role, two-sentence bio.
5. **Session calendar** (`/calendar/`) - booking page: 4 dates as sheets with seats; then **booking enquiry form** (`shippress_form_slot` kind contact, §12); photo `calendar-desk.webp`.
6. **Briefing notes** (posts page `/notes/`, role `posts`) + **article** (single) - list as framed sheets with 1:1 thumbs; single: strip title, 720px body, pole H2s, related notes. 3 demo posts with categories (Analyst relations, Briefing craft) and tags (tiering, inquiry, briefing-deck).
7. **FAQ** (`/faq/`) - 3 groups (Session, Fees, After the session), 12 Q&A total, strips per group.
8. **Contact** (`/contact/`) - studio address, hours, email; form slot in a framed sheet; photo `contact-reception.webp`.
9. **Newsletter / waitlist** (`/waitlist/`, standard page `newsletter`) - "Early access to the next cohort": two cohorts per year promo numeral, what you get (3 bullets), newsletter form slot in framed sheet; photo `hero-notes.webp` (16:9 crop; not repeated on that page).
10. **Privacy** (`/privacy/`), **Terms** (`/terms/`), **Thanks** (`/thanks/`) - text pages with strips; Thanks repeats the S1 bar with calendar dates.
Category + tag archives use the notes list template (`templates/archive.html`, `templates/tag.html` with "TAG" label).

---

## 6. Colour (reference codes; vivid)
| Token | Hex | Share (page) | Source |
|---|---|---|---|
| `primary` vermilion | **#E23B2F** (hover `#C92F24`) | ~14% page / ~40% first screen | Hot Pepper brand red #E73820 (`tok(a)`), shifted ~2% toward the row hex #E23B2F; within ±5% |
| `primary-deep` | #D0111B | badges, error text | `tok(a)` deep red |
| `ink` | #1B1C20 | ~20% (final band, footer) | row "white on ink"; HP title ink #35363F darkened |
| `base` | #FFFFFF | ~50% | `tok(a)` white page |
| `strip` | #EFEFEF | ~12% (strips, frames) | `tok(a)` grey strip |
| `hairline` | #CCCCCC | lines | `tok(a)` |
| `text` | #333333 | body | `tok(a)` |
| `muted` | #6B6E75 | dates, meta | derived from #35363F |
Not adopted: link blue #1470CC (vermilion is the only accent - links are ink with vermilion underline), cream #F9EFE7 (no cream). Vermilion is never used as body-text colour on white below 18px (contrast 4.2:1); for small vermilion labels use 13px/700 uppercase only as decoration with an ink text partner.
Saturation limit first screen **55%** (vivid); target 38-44%.

## 7. Type (font_direction: sans)
- Latin headings: **Hanken Grotesk** (700, 800). Latin body: **Public Sans** (400, 600, 700). Both sans; no serif anywhere.
- CJK: zh-TW headings `"Hanken Grotesk", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`; ja headings `"Hanken Grotesk", "Noto Sans JP", "Hiragino Kaku Gothic ProN", "Yu Gothic", sans-serif` (gothic / hei sans, never Mincho or Ming serif). Body zh `"Public Sans", "PingFang TC", "Microsoft JhengHei", "Noto Sans TC", system-ui, sans-serif` per repo rule: **zh body stack must NOT contain the bundled zh display family nor JP fonts** - so use system CJK only in body: zh body `"Public Sans", "PingFang TC", "Microsoft JhengHei", sans-serif`; ja body `"Public Sans", "Hiragino Kaku Gothic ProN", "Yu Gothic", "Meiryo", sans-serif`.
- Loading: all families via theme.json `fontFamilies` + `fontFace` (woff2 in assets/fonts, incl. Noto Sans TC / JP subset files made with the Hokuto/Hada workaround), so editor iframe == front end; copy `shared/inc/editor-lang.php` -> `inc/editor-lang.php` and require it (style.css has `:lang(` rules). List every font file in theme-meta.json `fonts[].files` + OFL license file; family names in readme.txt.
- Scale (reference is tiny 11-16px; we keep its *weights* 700 for titles and tight lh 1.1, `tok(b)`, and enlarge sizes for a modern landing):
  | Role | Size | Weight | LH | LS |
  |---|---|---|---|---|
  | display `huge` (tier numerals) | `clamp(4.5rem, 9vw, 7.5rem)` (max **7.5rem >= 4.25rem**) | 800 | .9 | -.03em |
  | H1 hero | `clamp(2.75rem, 5vw, 4.5rem)` | 800 | 1.02 | -.02em |
  | H2 in strip | `clamp(1.75rem, 3vw, 2.5rem)` | 700 | 1.1 (`tok(b)`) | -.01em |
  | H3 | 1.25rem | 700 | 1.25 | 0 |
  | eyebrow / label | .8125rem | 700 | 1.2 | .08em uppercase |
  | body | 1.0625rem | 400 | 1.65 | 0 |
  | small/meta | .875rem | 400 | 1.5 | 0 |
  | nav | .9375rem | 700 (`tok(b)` nav 700) | 1 | 0 |
  | promo numeral (C4) | 3rem | 800 | 1 | -.02em, tabular-nums |
- zh-TW / ja: headings ~0.75x the Latin size (H1 `clamp(2rem,3.8vw,3.375rem)`), body lh 1.85, letter-spacing .02em, no uppercase; de/fr `hyphens:auto` on headings and body.

## 8. Fixed facts (same on home, inner pages and all 5 languages)
- **Name**: Hyoban Partners. **Founded** 2014. **Location**: Lijnbaan studio, fictional address "Lijnbaanstraat 41, 3012 Rotterdam, Netherlands" (sessions also run remote). **Hours**: Mon-Thu 09:00-17:30 CET, Fri 09:00-13:00; sessions on Tuesdays and Thursdays. Email hello@hyoban-partners.example.
- **People (7, fictional)**: Mara Lindqvist (founding partner, former analyst-firm researcher), Tomasz Wierzbicki (founding partner, inquiry strategy), Aiyana Brooks (session lead, observability), Kenji Arakawa-Holt (session lead, databases), Leila Haddad (briefing writer), Dario Esposito (briefing writer, networking), Sunniva Berg (calendar and client desk).
- **Fees (5, EUR, excl. VAT)**: Tiering session (half day, up to 6 of your team) **€4,800**; Briefing pack (one tailored briefing per Tier 1 firm, up to 6) **€1,200 per firm**; Inquiry rehearsal (90 min, per spokesperson) **€650**; Quarterly tier review (remote, 2 h) **€1,500**; Annual programme (2 sessions + 4 reviews + 12 briefings) **€22,000**.
- **Session format**: 09:30 Arrive and the long table / 10:15 Firm map (every firm that covers your category) / 11:30 Tiering (Tier 1 up to 6 firms, Tier 2 up to 10, Tier 3 the rest) / 12:30 Lunch / 13:30 Briefing outlines per Tier 1 firm, ends 15:00. Seats: **6 per session**.
- **Calendar dates**: Tue 12 Jan (4 seats left), Thu 21 Jan (2 left), Tue 2 Feb (6 left), Thu 11 Feb (5 left) - year-neutral wording, no weekday-year conflict shown.
- **Process (4 stages)**: Book -> Pre-read (we send a 12-question intake) -> Session -> Briefings delivered within 10 working days.
- **Client stories (3, fictional, no real brands, no outcome guarantees)**: a time-series database vendor that cut its briefing list from 31 firms to 6 Tier 1; a service-mesh start-up that rewrote one deck into four briefings; a CI platform preparing for its first market-evaluation inquiry. Used as blog posts and the s5 quote.
- No guarantees of analyst placement, no award claims, no real analyst firm names.

## 9. Images (18 total, photo, no cut-outs, <=300 KB, <=2000px)
**STYLE** (one string for all): `high-key bright documentary photograph, soft diffused window daylight, white and pale grey modern international briefing room, neutral materials (white oak, matte white, light grey felt), small vermilion accents only on paper tabs or a pen, diverse professionals in plain clothing, natural candid poses, shallow depth of field, clean airy composition, realistic skin and hands, no text, no readable writing, no logos, no brand names, no screens with UI, no Japanese elements`
| # | File | Subject / composition | Where | Home |
|---|---|---|---|---|
| 1 | `hero-table.webp` | overhead top-down, long white table, three pairs of hands from the edges pointing at one printed page at centre, laptops, coffee, tier sheets with vermilion tabs; 4:3, 1800x1350 | home hero (photo 1) | ✓ |
| 2 | `hero-notes.webp` | overhead close-up of printed briefing pages fanned, hands sorting into three piles, pen | home hero (photo 2) | ✓ |
| 3 | `hero-whiteboard.webp` | slightly high angle, whiteboard with three columns of blank sticky notes, a hand placing one, people blurred | home hero (photo 3) | ✓ |
| 4 | `briefing-room-wide.webp` | 4:5 vertical, bright room, three people at a long table mid-discussion, window light | home s2 sticky | ✓ |
| 5 | `session-handsdown.webp` | 3:2, hands on a laptop and printed agenda, coffee, morning light | home s3 | ✓ |
| 6 | `tier-1-analyst.webp` | 4:5, one person on a video call by a window, headset, notebook | home s4 tile 1 | ✓ |
| 7 | `tier-2-call.webp` | 1:1, two people reviewing papers at a standing table | home s4 tile 2 | ✓ |
| 8 | `tier-3-notes.webp` | 4:3, notebook with blank tabbed pages and pen on white desk | home s4 tile 3 | ✓ |
| 9 | `window-light-table.webp` | 16:9 wide, empty briefing room after session, long table, chairs, big windows, papers left | home s5 parallax | ✓ |
| 10 | `team-at-table.webp` | 4:3, four colleagues laughing at a table, candid | home s10 | ✓ |
| 11 | `note-thumb-ledger.webp` | 1:1, overhead stack of printed lists with vermilion page tabs | post 1 featured (home s8) | ✓ |
| 12 | `note-thumb-headset.webp` | 1:1, headset and notebook beside laptop (screen dark) | post 2 featured (home s8) | ✓ |
| 13 | `note-thumb-chart.webp` | 1:1, hand drawing three blank bars on paper | post 3 featured (home s8) | ✓ |
| 14 | `about-office.webp` | 16:9, studio interior with long table, plants, daylight | About |  |
| 15 | `whiteboard-tiers-detail.webp` | 3:2, whiteboard close-up, three columns of blank notes, vermilion marker | Tiering session page hero |  |
| 16 | `contact-reception.webp` | 3:2, bright entrance with a small table and two chairs | Contact |  |
| 17 | `calendar-desk.webp` | 3:2, desk calendar (no numbers legible) with coffee and pen | Calendar |  |
| 18 | `team-portrait-group.webp` | 16:9, seven people standing loosely in the bright studio, natural | Team top |  |
18 images total, 13 on home. Waitlist page reuses `hero-notes.webp` (different page). Each image appears at most once per page. Read every generated image; regenerate on text, logos, broken hands/faces or style drift.

## 10. Scroll effects (sp-scroll; picked from stage-a candidates)
| Effect | Class | Where | Source and its timing | Ours |
|---|---|---|---|---|
| Sheets rise in | `sp-stagger` (parent) + `sp-reveal sp-reveal--up` (children) | home s3 sheets, s4 tiles, s6 date sheets, s8 list wrapper; inner: About values, Team sheets | reference has no scroll effects (`tok(g)`); its rhythm is the 300ms hover and 2s fadein, so ours keeps it calm | sp default 0.8s `cubic-bezier(.23,1,.32,1)`, `--sp-dist:20px`, stagger .12s |
| Numerals count | `sp-reveal sp-count` | s4 promo numerals ("6", "10"), s6 seats-left numerals, About "2014" no (years don't count - static) | Jalan promo numerals (static in reference) | 1.2s easeOutCubic |
| Parallax | `sp-parallax` | home s5 (below) + Tiering session page hero photo `--sp-par:6%` | hotpepper KV scale-in 1.1 -> 1 (slow image movement behind static UI) | see §11 |
Hero: no sp-reveal (only the KV keyframe cross-fade and one load fade). Not on fees, FAQ, forms, legal text. Hover everywhere 300ms ease (`tok(g)`). Reduced motion: final state; `?sp-static` for screenshots.

## 11. Parallax (required)
- Block: home s5 "window-light band", outer Group full-bleed `class="sp-parallax"` with `style="--sp-par:10%"` (mobile <=781px: `--sp-par:6%` via CSS custom property override, kept active).
- Background layer: `figure > img` `window-light-table.webp` filling the band (object-fit cover), moves with the scroll timeline.
- Foreground (does not move): container with a white framed sheet (3px #EFEFEF frame) holding the quote "We stopped sending one deck to thirty-one firms. Six briefings did more." - Head of product marketing, time-series database client (fictional, no brand) - and a small link "Read the note".
- Reference equivalent: hotpepper KV photos drifting from scale 1.1 to 1 behind the fixed region bar - a slowly moving photo under static white UI. Check with `check-parallax.mjs` (>= 6px delta desktop and mobile, 0 under reduced motion).

## 12. Forms (form contract v1 - `steps/form-contract-v1` exists)
- Copy `pipeline/assets/forms/shippress-forms.php` -> `inc/`, CSS + editor JS -> `assets/` unchanged; require in functions.php.
- **Contact page** (`/contact/`) and **Calendar page** (`/calendar/`, booking enquiry): inside a framed sheet, a PHP island `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )` where `$fallback` is the buffered literal mailto button "Email the client desk" -> `mailto:hello@hyoban-partners.example?subject=<forms_mail_subject or booking subject>`. Fallback keeps class/href; never links to /contact/ itself. The CF7/WPForms form (when the owner installs one) expects fields: name (required), work email (required), company, preferred session date (select of the 4 dates or text), team size (number 1-6), message (textarea), consent checkbox (privacy link).
- **Newsletter page** (`/waitlist/`) and **home s10** (and footer, a compact version): `shippress_form_slot( array( 'kind'=>'newsletter', 'email'=>'hello@hyoban-partners.example', 'label'=>_t('forms_email'), 'submit'=>_t('forms_subscribe'), 'notice'=>_t('forms_mail_notice'), 'subject'=>_t('forms_mail_subject') ) )`. Without plugins it shows a required email field + submit (native mailto POST) and the notice "Opens your email app. Send the request to join the waitlist; you are not on it yet." MailPoet / MC4WP preferred; CF7/WPForms only by explicit dedicated form id.
- Token mapping (light, in framed white sheet): `--sp-form-text:#333333; --sp-form-surface:#FFFFFF; --sp-form-border:#CCCCCC; --sp-form-accent:#E23B2F; --sp-form-on-accent:#FFFFFF; --sp-form-focus:#1B1C20; --sp-form-radius:2px`. Dark (s10 ink band, footer): `--sp-form-text:#FFFFFF; --sp-form-surface:#26272C; --sp-form-border:#5A5C63; --sp-form-accent:#E23B2F; --sp-form-on-accent:#FFFFFF; --sp-form-focus:#FFFFFF`. Input height 48px, label 14px/700 above field, focus outline 2px offset 2px. Error: text #D0111B (on white) / #FF8A80 (on ink) 14px + 1px border same colour; success: ink text on #EFEFEF sheet with 4px vermilion pole (no green).
- i18n semantic keys in `inc/i18n/en.php` then all 4 other dictionaries: `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, plus `contact_email` / `booking_email_subject` and field labels; extract with `L10N_SEMANTIC=1`. Five languages must render labels, button, notice, subject.
- No `sp-reveal` on any form wrapper; no form, input or search in the first screen (the hero bar has links and a button only).

## 13. Responsive
- 390px: hero stacked (photo, panel, bar static); no vertical text, no absolute labels overlapping text; s2 sticky -> static; s3 grid 1 col; s4 tiles stacked full width keeping their ratios (numeral row above each photo); s6 sheets 1 col; s10 stacks.
- Fees at >=782px: the framed sheet is full container width (1200 max; at 800px = viewport - 40px), list as `display:grid; grid-template-columns: 1fr auto`, price cell `white-space:nowrap; text-align:right; padding-left:24px`, never cut. Any `<table>` (Fees page, FAQ none) stacks at <=600px: each row becomes a block, price on its own line, right aligned.
- No horizontal overflow at 390 / 800 / 1280 (bar negative margins must not exceed container; shadows ok).

## 14. Similarity table (target ~80%)
| Dimension | Reference value | Ours |
|---|---|---|
| Brand colour | #E73820 red | #E23B2F (≈ -2% L) |
| Page ground | #FFFFFF | #FFFFFF |
| Title strip / frame | #EFEFEF strip, 3px frame, #CCC hairline | same |
| Text | #333333 / #35363F | #333333 / #1B1C20 |
| Top bar | 6px red full width | 6px vermilion full width |
| Section pole | 4px red left | 4px vermilion left |
| KV window | 4.5:1 photo, radius 12, 40px margins | split photo 56%, radius 12 outer corners, 40px left margin |
| KV image type | overhead documentary table, hands | overhead documentary briefing table, hands |
| KV motion | 3 photos cross-fade, scale 1.1->1, 15s, 0/5/10s, ease | same values |
| Docked bar | white, radius 5, shadow 0 2px 8px rgba(0,0,0,.2), top -30px, label cell + divider + tabs | same, -32px, date tabs + red pill |
| Sheets | radius 4, 3px grey frame, 10px pad, 2 cols ~465 gap 20 | radius 4, 3px frame, 24px pad, 2 cols gap 20 |
| Buttons | radius 2px | 2px |
| Thumbnails | 70x70 square left of row | 160x160 square left of row |
| Rank tiles | crown + big numeral, descending sizes | own crown glyph + 7.5rem numeral, 5/4/3 fr descending |
| Promo numeral | huge 800 numeral + small prefix/unit | 3rem/800 + 13px prefix + 15px unit |
| Title weight / lh | 700 / 1.1 | 700 / 1.1 (H2) |
| Hover | 300ms ease | 300ms ease |
| Scroll effects | none | added own layer (reveal, count, parallax) - deliberate deviation required by pipeline |
| Red share first screen | 5.5% | ~40% (vivid brief; deviation stated) |

## 15. Home acceptance checklist
- [ ] Hero fingerprint split-photo-left/on-solid-panel/booking-bar: photo left 56%, vermilion panel right with all text, white bar crossing both at the foot; no text on photo.
- [ ] 6px vermilion top bar; centred wordmark; split nav; one menu.
- [ ] Three hero photos cross-fade with 1.1->1 scale (static under `?sp-static` / reduced motion).
- [ ] KV checklist items 1-6 visible at 1440x900.
- [ ] Every section heading uses the grey strip + 4px vermilion pole; sheets have the 3px #EFEFEF frame.
- [ ] Rank trio: descending tiles on one baseline, crown glyph, numerals >= 4.5rem vermilion.
- [ ] Sticky photo in s2 works at >=1024 and is static on mobile.
- [ ] s5 `sp-parallax` passes check-parallax (desktop + mobile).
- [ ] >= 13 images on home, none repeated; all high-key, no text/logos.
- [ ] Fees 5 items, prices identical to Fees page and all languages; price column nowrap right at 800/1280.
- [ ] CTA wording identical in all 6 places; anchors work.
- [ ] Waitlist slot in s10 renders email + submit + notice without plugins; no reveal on it.
- [ ] First-screen saturation <= 55% (check-first-screen.py).
- [ ] >= 600 words, 3 narrative paragraphs in s2.
- [ ] 390px: no overlap, no vertical labels, no horizontal scroll; auto-gates pass.
- [ ] Editor and front end show Hanken Grotesk / Public Sans (and Noto Sans TC/JP for zh/ja headings).
