# Design spec - Mentena Academy (mentena-academy)
Design plan row b56-5 · type business · category education-classes · track course · palette_energy quiet · font_direction sans · IMAGERY: photo.
Reference: https://www.recurse.com/ (primary) · Secondary: https://www.sovereign.tech/
Tokens: `brand/reference-tokens.md` (cited below as [tok a..g]). Screens: `brand/ref/*.png`.

Industry: an open-source maintainer course sold to companies that run contributor programmes. Buyers are OSPO leads and engineering managers; participants are the engineers who already maintain projects "on the side, with a pager". Tone: calm, specific, humane, slightly dry. No guarantees, no invented statistics, no real brands, no real people.

---

## 1. Signature techniques (borrow all three, visibly, without softening)

### T1 - Two-weight headline lockup (Recurse home H1, https://www.recurse.com/, `ref/recurse-first.png`)
- Reference: H1 in two lines. Line 1 = the subject in **light/regular weight, accent green** (#3DC06C). Line 2 = the claim in **bold ink** (#2A2D2D), 54.4px / 58.8px, weight 700, letter-spacing -0.02em [tok b]. Left-aligned at the left edge of the 576px reading column (not centred), on plain white, above the photo row.
- Ours (home hero): directly **below** the full-bleed photo. Line 1 "Mentena Academy" weight 400, colour `accent-text` #23A050. Line 2 "trains the maintainers your company already depends on." weight 700, ink #2A2D2D. Size `huge` = clamp(2.25rem, 0.9rem + 2.9vw, 4.25rem) (≈56px at 1440), line-height 1.08, letter-spacing -0.02em. Both lines same size - the contrast is weight + colour only.
- Must not soften: line 1 must stay visibly green and visibly lighter than line 2; never make both lines the same weight or both ink; never centre it; never put it on the photo.
- Inner pages: every inner page title uses the same lockup at `xx-large` (clamp(2rem, 1rem + 2.2vw, 3.25rem)): line 1 = page subject (green, 400), line 2 = page claim (ink, 700). Programme, Cohorts, Plans, Mentors, Stories, About, Enrol, Contact, Newsletter.

### T2 - Highlighter pull quote with breakout circular portrait (Recurse pull quotes, `ref/scroll-rc-1800.png`, `ref/scroll-rc-3600.png`)
- Reference: quote text 27px weight 300 in the 576px column; a 140px circular portrait sits **outside** the column (margin-left -8rem / right on the next quote), top-aligned with the quote; a 40px quote mark sits top-left of the text; the key clause has a yellow highlighter band (#FFF480) behind it, inline, `box-decoration-break: clone`; attribution "- Name, Batch" 15px weight 600 in the accent colour [tok e, f].
- Ours: same geometry. Quote 1.6875rem (27px) / 1.5, weight 300, ink. Portrait 140×140, `border-radius:50%`, object-fit cover, breaks the column by 164px (140 + 24 gap) - quote 1 portrait **left**, quote 2 portrait **right** (alternating). Quote mark: 40px Plus Jakarta Sans 700 "“" in slate #4E5C64. Highlighter: `background: linear-gradient(transparent 18%, #FFF480 18%, #FFF480 88%, transparent 88%)`, `box-decoration-break: clone; -webkit-box-decoration-break: clone; padding: 0 .15em` on a `<mark class="ma-hl">` inside the paragraph (editable in the editor, no CSS `content:`). Attribution 15px weight 600 slate #4E5C64: "- Dara Whitfield, Spring 2026 cohort".
- Must not soften: yellow must be the real #FFF480 (not a beige or a 20% tint); portrait must be a full circle at 140px and must sit outside the text column at ≥1024px.
- Mobile (<782px): portrait 96px, sits above the quote, left-aligned, inside the column (no breakout, no absolute positioning).
- Inner pages: Programme (1 quote), Mentors (1 per mentor intro - 2 total), Stories (1 per story, 3), About (1 founder quote). Same portrait/highlighter rules.

### T3 - Ruled programme rows (Sovereign programme list, https://www.sovereign.tech/, `ref/scroll-sv-1800.png`, `scroll-sv-2700.png`)
- Reference: full container (1280, 80px side padding); each row = title in the left 5/12 (32px/38px bold), right 7/12 holds a bold 18px lead, a 18px/27px grey paragraph and **one** dark pill "Learn more →"; rows separated by 1px rules #9A9AAB; row padding ≈64px top/bottom [tok c, d].
- Ours = the **plan comparison** (row page_structure plan-comparison) on home: three rows (Solo seat, Team of four, Programme). Left 5/12: plan name H3 2rem/1.2 weight 700 ink + the price below it in 1.5rem weight 600, `white-space:nowrap`. Right 7/12: lead 1.125rem weight 700 ink, paragraph 1.125rem/1.5 #626A6A, a 3-item inclusion list (14px gap, small 8px slate square bullets - from Sovereign's stepped squares), one pill. Rules 1px #9AA3A8 between rows and above the first; row padding 64px block.
- Pill in rows: slate #4E5C64 fill, white 16px 600 text, radius 999px, 12px 22px padding, "→" arrow - replaces Sovereign's indigo #170843 (palette row is slate).
- Must not soften: the 5/12 + 7/12 split, the 1px rules and the 64px row air must survive; no cards, no shadows, no tinted boxes around rows.
- Mobile: rows stack (title + price, then text, then pill), rules stay, padding 40px.
- Inner pages: Plans (3 plan rows + add-on rows), Programme (12-week curriculum as 4 ruled rows of 3 weeks each), Cohorts (3 cohort rows), Stories (3 story rows), Contact (hours and address as ruled rows).

Continuation summary (≥4 inner pages carry ≥2 signatures each): Programme T1+T2+T3 · Plans T1+T3 · Cohorts T1+T3 · Mentors T1+T2 · Stories T1+T2+T3 · About T1+T2 · Contact T1+T3.

---

## Key visual concept

**(1) Reference first screen** (Recurse, `ref/recurse-first.png`): a bright white page with a centred masthead (three links, a small pixel-computer logo, three links; "Log in" and a green "Apply" button at the far right). Below it the two-weight headline "The Recurse Center / is a retreat for curious programmers." and a row of **three documentary photos** of people programming in a sunny shared studio (pairing at a desk, the long room, hands on hardware), 4:3, r8, 32px gaps, then one green pill "Start your application →". Story: a place where programmers do their best work among peers - real people, real desks, unpolished light. Motion: essentially none - sticky masthead and 0.15s linear hovers [tok g]; the secondary site (Sovereign) adds a quiet 30px appear on scroll.

**(2) Our translation** (same scene type, same image type - documentary photography; composition converted to the planned full-bleed/below-photo/card-row): a documentary full-bleed photograph of **a pull-request queue being worked by four maintainers at one long table** - laptops, a wall monitor showing an unreadable list of open items, mugs, a notebook, daylight. The story is Recurse's "peers working together" moved into our industry: maintainers triaging together instead of alone with a pager. Under the photograph, the two-weight headline, then a card row of the three cohorts, each card carrying a small documentary photo in the reference's 4:3 r8 format (so the reference's photo trio survives as the card thumbnails). Motion: the photo moves at a slower speed than the page (sp-parallax), plus a one-time CSS load settle; everything else is still, like Recurse.

**(3) KV checklist** (all visible in the 1440×900 first screen; items 1-5 also at 390×844 after one short scroll for item 3)

| # | Reference element | Our mapping | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Three documentary photos of programmers in a shared studio | One full-bleed documentary photo: four maintainers triaging a PR queue at one table, wall monitor with unreadable list | Directly under the 68px header, 100vw, height clamp(320px, 46vh, 460px), focal point 50% 40% | `sp-parallax` `--sp-par:8%` (mobile 5%); CSS load settle scale 1.04→1 0.9s cubic-bezier(.23,1,.32,1) | P01 |
| 2 | Two-weight H1 (light green clause + bold ink clause) | "Mentena Academy / trains the maintainers your company already depends on." | Below photo, 40px gap, left 7/12 of 1280 container | CSS load fade-up 0.6s (opacity + translateY 12px), no sp-reveal | - |
| 3 | Photo trio, 4:3, r8, 32px gaps | Three cohort cards (Winter, Spring, Autumn 2027) each with a 4:3 r8 thumbnail 132×99, name, dates, "18 seats" | Below H1, 32px gap, full 1280 container, 3 columns, 32px gaps | none (hero area: no reveal) ; hover 0.15s linear border colour | P02, P03, P04 |
| 4 | Green pill "Start your application →" | Single green pill "Enrol a team →" + one-line note "Next cohort starts 18 January 2027." | Right 5/12 of the H1 row, bottom-aligned to H1 line 2 | hover 0.15s linear (bg #23A050 → #1E8C46) | - |
| 5 | Centred masthead: 3 links / logo / 3 links; Log in + green Apply at right | Programme · Cohorts · Plans / wordmark "Mentena" / Mentors · Stories · Journal ; at right: text link "Contact", green pill "Enrol" | Sticky header 68px, white, 1px bottom rule #D7DADA on scroll | none (0.15s hovers) | - |

Image list entries P01-P04 are below in §9. Recurse has no motion of its own; the parallax is our quiet equivalent of its "people in the room" photo row and is mandatory.

---

## 2. First-screen composition
`hero_composition: full-bleed` · `hero_text: below-photo` · `hero_footer: card-row` · `hero_fingerprint: full-bleed/below-photo/card-row`

- **full-bleed**: P01 spans 100vw (alignfull Cover or Group with `sp-parallax`, image as Cover background or direct `img`), height clamp(320px, 46vh, 460px) desktop; mobile 390: height 300px (aspect ≈ 4:3). Square corners (like Recurse's 16:9 video poster [tok e]). No overlay, no gradient, no text, no badge on the photo.
- **below-photo**: the H1 lockup (T1) sits on white **below** the photo, 40px under its bottom edge, left 7/12 of the 1280 container (side padding 48px [tok c]). Right 5/12 holds the enrol pill + one-line note, bottom-aligned. Mobile: H1 then pill, stacked, left-aligned, 24px gaps.
- **card-row**: under the H1 row (32px gap), three cohort cards in one row, 32px gaps. Card: white, 1px border #D7DADA, radius 8px, padding 16px, grid `132px 1fr`, gap 16px; thumbnail 132×99 (4:3) r8; text: cohort name 1.125rem 700 ink; dates 0.9375rem #626A6A; "18 seats · 12 weeks" 0.875rem slate #4E5C64 weight 600. Whole card links to /cohorts/#winter etc. Mobile: cards stack vertically (full width, same inner grid with 112×84 thumb), no horizontal scroller.
- Budget at 1440×900: header 68 + photo 414 + 40 + H1 2 lines ≈121 + 32 + cards ≈131 = 806 → cards fully visible above 900. Below 1100px high-dpi or 1280×800: photo shrinks via 46vh, cards still visible.
- Not allowed: text over the photo, a bottom info bar over the photo, vertical/rotated labels, absolutely positioned tags, forms or tables in the first screen.

---

## 3. Home blocks (order, purpose, layout, images, copy length)
Base layout: white page; **reading column 576px** for long-form text [tok c]; breakouts to 928px (figure) and 1280px (rows/cards); full-bleed only for P01 and P07.

| # | Block | Purpose | Layout | Images | Copy |
|---|---|---|---|---|---|
| 0 | Header | navigation | centred masthead 68px (see KV #5) | - | 6 links + 2 actions |
| 1 | Hero | who/what/when | full-bleed photo → T1 lockup + pill → cohort card row | P01, P02, P03, P04 | H1 + 1 note + 3 cards |
| 2 | "Maintenance is a job, not a favour" | the problem | 576 column; light H2 32px/1.6 weight 200 [tok b]; 3 paragraphs | - | ~170 words |
| 3 | Pull quote 1 (T2) | voice of a participant | 576 column, portrait **left** breakout | P05 | 45 words + attribution |
| 4 | "Twelve weeks, one real queue" | how the course works | 576 column H2 + 2 paragraphs; then figure breakout 928×522 (16:9) square corners [tok e] with 14px caption below; then a 5-line ruled list "Week 1-3 Triage · 4-6 Releases · 7-9 Security & incidents · 10-12 Governance & handover" | P06 | ~140 words |
| 5 | The room (full-bleed parallax band) | atmosphere, second parallax | full-bleed photo 62vh, no text on it; caption in the column below (italic 14px #626A6A) | P07 | 1 caption |
| 6 | Plan comparison (T3) | price + choice | H2 in column, then 1280 container: 3 ruled rows (Solo / Team / Programme); under the rows a full-width comparison table (see §6) | - | ~60 words per row |
| 7 | Pull quote 2 (T2) | buyer's voice | 576 column, portrait **right** breakout | P08 | 40 words + attribution |
| 8 | Mentors in the column | trust | H2 + 2 short mentor paragraphs, each with a 96px circle portrait floated left inside the column (no grid) + link "All seven mentors →" | P09, P10 | ~110 words |
| 9 | From the journal | freshness | 576 column; Query Loop 3 posts as ruled text rows: date (14px #626A6A, nowrap) · title (1.125rem 600) | - | 3 titles |
| 10 | Newsletter | stay informed | #F7F8F8 strip, 576 column: light H2, 1 sentence, `shippress_form_slot` kind newsletter | - | 30 words |
| 11 | Enrol band | the single way to enrol | full-width slate #4E5C64, 96px padding; one line white 2rem weight 200 + the green pill "Enrol a team →" | - | 1 line + pill |
| 12 | Footer | info | white, top rule; 4 columns: wordmark + address · Programme links · Company links · Hours; language links; small print | - | - |

Home photo positions: P01, P02, P03, P04, P05, P06, P07, P08, P09, P10 = **10** (≥8). Each photo used once on the page. English word count ≥ 450.

### Comparison with recent themes' home orders
| Theme | Home order | First screen |
|---|---|---|
| Naibu Forum | split dark header › framed hero window + text below + stats row › intro › notice masonry › tonal join pair › ring ledger › portrait strip › briefing day | framed window, dark header |
| Genko Coach | diagonal-split hero + info bar › drawer essay w/ vertical label › card row › fees table › parallax principle band › 4-col method › coach + bench › notes cards › FAQ | diagonal split |
| Kukan Studio | violet shutter product-grid hero + booking bar › why essay › poster marquee › route row › tile grid › fees table › parallax quote › notes rows › FAQ | product grid |
| Saiyo Partners | 58/42 hero + logo bar › case wall 2×2 › services › breakfasts › cases › fees › close | 58/42 split |
| **Mentena Academy** | full-bleed photo › two-weight title + card row › column essay › circle-portrait quote › column + 16:9 figure › full-bleed photo band › ruled plan rows + comparison table › quote › column mentors › journal rows › newsletter › slate enrol band | full-bleed photo, text below, cohort cards |

Why it does not repeat: no split hero, no framed window, no info/booking bar, no marquee, no masonry/tile wall, no FAQ on home, no vertical label, no stats row. The page is a **single narrow reading column** (576px) interrupted by breakouts - none of the four recent themes uses a long-form column. Prices are ruled 5/12-7/12 rows instead of a fees table block; quotes use breakout circle portraits, which none of them uses.

---

## 4. Inner pages (≥8; signature use in brackets)
1. **Programme** `/programme/` [T1, T2, T3]: lockup "Programme / Twelve weeks inside a real maintainer's queue."; column essay; 4 ruled rows (Weeks 1-3 Triage and review; 4-6 Releases and versioning; 7-9 Security reports and incident drills; 10-12 Governance, funding and handover), each 5/12 title + 7/12 text + "What you ship" 3 bullets; one pull quote (P11 portrait); weekly rhythm text (Mon kickoff 60 min, Wed pairing 90 min, Fri queue review 45 min, all 15:00 CET).
2. **Cohorts** `/cohorts/` [T1, T3]: 3 ruled cohort rows with anchors #winter #spring #autumn: dates, 18 seats, in-person weeks (week 1 and week 12 in Northhaven), deadline (4 weeks before start), 4:3 r8 thumbnail in the left column (P02, P03, P04 - allowed, different page); page header figure P12.
3. **Plans** `/plans/` [T1, T3]: 3 plan rows + 3 add-on rows (same ruled style), full comparison table, 6-question FAQ (details/summary), enrol pill. Prices identical to §7.
4. **Mentors** `/mentors/` [T1, T2]: 576 column; seven people as a sequence of short profiles each with a 96px circle portrait at left (no grid, no 4-up team cards); two of them (Rafael P09, Priya P10) get the full T2 pull quote with 140px portraits; Ines P13, Mateo P16, Hanna P17, Samuel P18 use 96px circles; Lucía text only.
5. **Stories** `/stories/` [T1, T2, T3]: 3 company stories (fictional orgs) as ruled rows: left 5/12 org + programme size, right 7/12 situation → what changed → quote with highlighter; figure P14.
6. **About** `/about/` [T1, T2]: history since 2019, Linden Yard studio photo P12 (928 figure), founder quote (Ines Calloway, portrait P13), values in column.
7. **Enrol** `/enrol/` (enquiry/booking page) [T1, T3]: 5-step process as ruled rows (see §7), then `shippress_form_slot` kind `contact` with mailto fallback "Email enrol@mentena-academy.example".
8. **Contact** `/contact/` [T1, T3]: address, hours and response time as ruled rows; `shippress_form_slot` kind `contact`; map-free; figure P15.
9. **Newsletter** `/newsletter/` [T1]: standalone subscribe page - column intro, what you get (monthly, 1 letter, ~6 min read), `shippress_form_slot` kind `newsletter`, past-issue titles list.
10. **Journal** (role `posts`, empty content) + single, category, tag templates: single uses the 576 column, title as T1 lockup (category in green line 1, title in ink line 2), featured image 928×522 square, pull-quote style for blockquotes (T2 highlighter on `<mark>`).

Standard pages for theme-meta: home, about, news→journal, article→a post, category, tag, newsletter→/newsletter/, contact→/contact/.

---

## 5. Colour
Rule: reference hex kept exactly where possible [tok a]; two substitutions with reasons.

| Role | Hex | Share | Source |
|---|---|---|---|
| Ground | #FFFFFF | ~70% | Recurse ground [tok a] |
| Quiet ground | #F7F8F8 | ~8% (newsletter strip, table head) | Recurse off-white [tok a] |
| Ink (headings, body) | #2A2D2D | text | Recurse ink [tok a] |
| Secondary text | #626A6A | captions, row paragraphs | Recurse caption [tok a] |
| Rules / card border | #D7DADA (cards), #9AA3A8 (row rules) | lines | Recurse rules / Sovereign #9A9AAB (−3% chroma toward slate) |
| Main slate | #4E5C64 | ~12% (enrol band, row pills, quote mark, attribution, footer link hover) | design-plan row; **replaces** Sovereign indigo #170843 and Recurse purple #956BC3 - reason: the row is palette_family slate/quiet and the buyer is a corporate OSPO; a green+purple+yellow triad reads as a hobby retreat |
| Light slate | #7C8A91 | ~3% (input borders, small labels) | row secondary |
| Accent green (fill, large text) | #23A050 | ~2% (pills, H1 line 1) | Recurse dark green [tok a]; used instead of #3DC06C because white-on-#3DC06C is 2.4:1. Pill text is 19px weight 600 (large bold) so #23A050 with white (≈3.3:1) passes AA large; H1 line 1 at ≥36px passes 3:1 |
| Accent hover | #1E8C46 | - | −5% lightness of #23A050 |
| Highlighter | #FFF480 | ~1% | Recurse highlighter, exact [tok f] |

First-screen saturated share: target ≤6% (reference measured ~6% [tok a]; row rule min(30%, reference)); hard gate `check-first-screen.py` ≤15%. P01 must be generated with cool, muted colour (no orange walls, no saturated screens) to stay under.
No beige/cream anywhere. Dark sections: only the slate enrol band (and footer stays white).

---

## 6. Typography (font_direction: sans)
- Headings (Latin): **Plus Jakarta Sans** (weights 200, 400, 600, 700; variable file OK). Body/UI (Latin): **DM Sans** (400, 500, 600 + 400 italic).
- zh-TW stack: headings `"Plus Jakarta Sans", "Noto Sans TC", sans-serif`; body `"DM Sans", "PingFang TC", "Microsoft JhengHei", sans-serif` (body must not include the bundled zh family or any JP family - repo contract).
- ja stack: headings `"Plus Jakarta Sans", "Noto Sans JP", sans-serif`; body `"DM Sans", "Hiragino Sans", "Yu Gothic", "Meiryo", sans-serif`.
- All sans (gothic/hei style for CJK); no Noto Serif anywhere.
- Load every face through `theme.json` `fontFamilies[].fontFace` (Latin woff2 + zh-TW and ja subset woff2), so editor iframe and front end match. If style.css uses `:lang(`, copy `shared/inc/editor-lang.php` to `inc/` and require it. Use the Hokuto/Hada subset workaround (the shared zh subset script is broken).

| Token (theme.json slug) | Value | Use | Source |
|---|---|---|---|
| huge | clamp(2.25rem, 0.9rem + 2.9vw, 4.25rem) | home H1 lockup; max 4.25rem (≥4.25rem rule) | Recurse H1 54.4px at 1440 [tok b] |
| xx-large | clamp(2rem, 1rem + 2.2vw, 3.25rem) | inner page lockups | scaled from Recurse H1 |
| x-large | 2rem (32px) / line 1.6, weight **200** | column H2 ("Rediscover…" style) | Recurse H2 32px w200 lh 51px [tok b] |
| large | 1.6875rem (27px) / 1.5 weight 300 | pull quotes | Recurse quote [tok e] |
| row-title | 2rem / 1.2 weight 700 | T3 row titles | Sovereign H2 32/38 700 [tok b] |
| medium | 1.125rem / 1.5 | row lead (700) and row text | Sovereign lead 18/27 [tok b] |
| base | 1rem / 1.6 (25.6px) | body | Recurse body 16/25.6 [tok b] |
| small | 0.875rem / 1.5 | captions, dates, labels | Recurse caption |
Letter-spacing: H1 -0.02em, H2 -0.01em, body 0. CJK: headings ×0.75 of Latin size, body line-height 1.85; fr/de `hyphens:auto`.

---

## 7. Fixed facts (identical on home, inner pages and all five languages)
- Name: Mentena Academy. Founded 2019. Studio: Linden Yard, 22 Quay Road, Northhaven (fictional, international-neutral). Email hello@mentena-academy.example; enrol@mentena-academy.example.
- Hours: studio and office Mon-Thu 09:30-17:30, Fri 09:30-13:00 (CET); replies within 2 working days. Sessions online; in-person weeks 1 and 12 at Linden Yard.
- Cohorts (12 weeks, 18 seats each, application closes 4 weeks before start): **Winter 2027** 18 Jan - 9 Apr 2027 · **Spring 2027** 3 May - 23 Jul 2027 · **Autumn 2027** 13 Sep - 3 Dec 2027.
- Weekly rhythm: Mon kickoff 60 min · Wed pairing 90 min · Fri queue review 45 min (15:00 CET).
- Plans and prices (EUR, excl. VAT) - 6 items:
  1. Solo seat - €2,400 per maintainer per cohort
  2. Team of four - €8,800 per cohort (four seats, one shared team mentor)
  3. Programme - €24,000 per year (up to 12 seats across the year's cohorts + monthly office hours for the OSPO lead)
  4. Add-on: Maintainer health review - €1,600 (one project, written report)
  5. Add-on: Governance workshop - €3,200 (one day, up to 15 people)
  6. Add-on: Extra mentor hours - €750 per pack of 5 hours
- Comparison table rows (cols Solo / Team / Programme): Seats 1 / 4 / up to 12 · Cohorts 1 / 1 / all three · Mentor 1:6 group / shared team mentor / named mentor per team · In-person weeks ✓/✓/✓ · OSPO office hours - / - / monthly · Health review - / - / 1 included · Price €2,400 / €8,800 / €24,000.
- People (7): Ines Calloway - founder and programme director · Rafael Okonkwo-Lind - release engineering mentor · Priya Ramaswamy - governance mentor · Mateo Duarte - security and incident mentor · Hanna Bergqvist - community and documentation mentor · Samuel Achebe - cohort coordinator · Lucía Ferraz - partner liaison.
- Stories (3, fictional orgs): Fernhill Logistics (team of four, set up a weekly shared triage rota so no one carries the queue alone; no numeric outcome claims); Oriel Health Systems (programme plan, wrote first governance file); Tallow & Pine Software (solo seat, first release rota). Quotes: Dara Whitfield (Spring 2026, Fernhill) - home quote 1; Marcus Lindqvist (OSPO lead, Oriel) - home quote 2; Aiyana Brooks (Autumn 2026, Tallow & Pine).
- Enrol process (5 ruled rows, not a step grid): 1 Intro call (30 min) · 2 Scope note within 5 working days · 3 Seats confirmed and invoice · 4 Week 0 onboarding (2 h, online) · 5 Twelve weeks, then a handover review.

---

## 8. Scroll effects (sp-scroll; copy `pipeline/assets/sp-scroll/` unchanged)
| Effect | Class | Where | Source and timing |
|---|---|---|---|
| Appear | `sp-reveal sp-reveal--up` | home blocks 2, 4 (figure), 7, 8, 9 headings + paragraphs groups; inner page sections after the lockup | Sovereign `.js-animate-appear`: y 30→0, opacity 0→1, 0.2s, delay 0.25s, power1.out, start "top bottom-=10px" [tok g]. Ours: `--sp-dist:24px`, `--sp-dur:.5s` (0.2s is too fast for the motion gate to observe; distance kept close to 30), easing default `cubic-bezier(.23,1,.32,1)` (≈ power1.out family) |
| Group stagger | `sp-stagger` on parent, `sp-reveal sp-reveal--up` on each child | home block 6 plan rows (3 rows) and the journal rows; Plans/Programme/Cohorts/Stories ruled rows | Sovereign `.js-animate-group-item` stagger 0.15s; ours built-in 0.12s step |
| Parallax | `sp-parallax` | **home hero P01** `--sp-par:8%` (mobile 5% via media query); **home block 5 P07** `--sp-par:10%` (mobile 6%); About page figure P12 `--sp-par:6%` | our translation of Recurse's still "room" photos into slow depth (Recurse itself has no motion [tok g]) |
Not allowed: reveal on the hero (photo, lockup, cards), on forms, on the comparison table, on the price rows' price text (rows animate as wholes is fine - but the table does not), on legal text. No custom scroll listeners. Reduced motion and `?sp-static` = final state.

### Parallax (mandatory)
- Block: home hero (alignfull Group/Cover with class `sp-parallax`). Background: P01 as Cover background or direct `img` (scale 1.15 from sp-scroll CSS). Foreground: **nothing** - the lockup and cards are outside the parallax wrapper (below-photo). `--sp-par:8%` desktop, `5%` at ≤781px.
- Second: home block 5 full-bleed P07, `--sp-par:10%`, mobile `6%`, caption outside the wrapper.
- Reference motion counterpart: Recurse is static; we take Sovereign's quiet scroll-bound movement and apply it to Recurse's documentary room photos. Must pass `check-parallax.mjs` (≥6px delta desktop and mobile, 0 under reduced motion).

---

## 9. Images (18; all documentary photos)
**STYLE** (one string for all, pass as `IMAGE_STYLE`):
`Documentary natural-light photograph, high-key and airy, soft overcast daylight from large windows, true-to-life muted colours with cool slate-grey, white and pale wood surroundings, candid unposed moment, 35mm lens look, medium depth of field, fine film grain, ethnically diverse adults in plain casual workwear, modern international co-working studio; no text, no readable code or screen content, no logos, no brand marks, no Japanese elements.`
Screens may show only blurred abstract rows/blocks. Each ≤300 KB, ≤2000px, webp.

| ID | Subject / composition | Ratio | Used where | Home? |
|---|---|---|---|---|
| P01 | Four maintainers at one long table triaging together; wall monitor behind shows a blurred list of rows; laptops, mugs, notebook; wide, eye level, people in the lower 60%, calm cool light | 21:9 (2000×860) | Home hero (KV 1) | ✓ |
| P02 | Two engineers pairing at a laptop in winter light, coats on chair backs | 4:3 | Home card Winter; Cohorts row | ✓ |
| P03 | Small group at a whiteboard-free wall with sticky-note-free table, spring daylight, plants | 4:3 | Home card Spring; Cohorts row | ✓ |
| P04 | One maintainer at a standing desk, late-afternoon autumn light, headphones round neck | 4:3 | Home card Autumn; Cohorts row | ✓ |
| P05 | Portrait: woman in her 30s, short natural hair, soft smile, plain background (Dara) | 1:1 | Home quote 1 circle | ✓ |
| P06 | Over-shoulder close: hands on keyboard, blurred list on screen, coffee | 16:9 | Home block 4 figure; Programme header | ✓ |
| P07 | The whole studio room from a doorway: long tables, eight people working quietly, big windows | 16:9 (2000×1125) | Home parallax band | ✓ |
| P08 | Portrait: man in his 40s, grey beard, glasses, open collar (Marcus) | 1:1 | Home quote 2 circle | ✓ |
| P09 | Portrait: Rafael, man 30s, curly hair | 1:1 | Home mentors; Mentors page | ✓ |
| P10 | Portrait: Priya, woman 40s, dark hair tied back | 1:1 | Home mentors; Mentors page | ✓ |
| P11 | Portrait: Aiyana, woman 20s, braids | 1:1 | Programme quote; Stories | |
| P12 | Empty studio at morning, chairs tucked in, sunlit floor (Linden Yard) | 16:9 | About figure (parallax 6%); Cohorts header figure | |
| P13 | Portrait: Ines, woman 50s, silver bob | 1:1 | About founder quote; Mentors | |
| P14 | Three people reviewing printouts of a release checklist (pages unreadable) | 4:3 | Stories header; journal featured | |
| P15 | Studio entrance with bicycles and a coat rack, quiet street light | 4:3 | Contact page figure | |
| P16 | Portrait: Mateo, man 30s, short beard | 1:1 | Mentors page | |
| P17 | Portrait: Hanna, woman 30s, freckles, light hair | 1:1 | Mentors page | |
| P18 | Portrait: Samuel, man 50s, close-cropped grey hair | 1:1 | Mentors page; Enrol page coordinator note | |

Total 18. Lucía Ferraz appears on the Mentors page as text only (no portrait). Home uses P01-P10. Never the same photo twice on one page.

---

## 10. Responsive
- 390px first screen: header 60px (wordmark + "Menu" button; the six links collapse to the WP navigation overlay; pill "Enrol" stays visible), photo 300px, lockup at 2.25rem, pill, then stacked cohort cards. No vertical text, no absolutely positioned labels over text or photos; no horizontal overflow.
- Pull-quote portraits: no breakout <1024px (see T2).
- Plan rows ≥782px: rows span the full 1280 container; price `white-space:nowrap`, never clipped. Comparison table ≥782px: `width:100%`, `table-layout:fixed`, first column 34%, plan columns equal, price row right-aligned, `white-space:nowrap` on price cells, no horizontal scroll at 800 or 1280.
- Every table <782px becomes stacked. Because CSS `content:` text is forbidden, do not use `td::before` labels: add a second, editable block group of three stacked plan lists (label + value lines) shown only <782px and hide the table <782px. Same for the add-ons table on Plans and any other table.
- Breakpoints: 1280 container → 48px side padding; ≤781px 20px padding.

---

## 11. Forms (form contract v1 - marker `steps/form-contract-v1` exists)
- Copy `pipeline/assets/forms/shippress-forms.php` → `inc/`, CSS + editor JS → `assets/`, require in functions.php. Never on the home first screen; no sp-reveal on any form or its wrapper.
- **Contact** `/contact/` and **Enrol** `/enrol/`: PHP pattern island `shippress_form_slot(['kind'=>'contact','fallback'=>$fallback])`; fallback = the existing literal mailto button ("Email us" → hello@…, on Enrol "Email the enrol desk" → enrol@…), same class/href; never fall back to a link to /contact/. With CF7/WPForms active their form renders (fields as configured by the site owner; suggested CF7 fields: Name, Work email, Company, Plan of interest (select: Solo / Team / Programme / Not sure), Preferred cohort (select: Winter / Spring / Autumn 2027), Message).
- **Newsletter** `/newsletter/` (standalone page), **home block 10** and **footer** subscribe line: `shippress_form_slot(['kind'=>'newsletter','email'=>'hello@mentena-academy.example','label'=>_t('forms_email'),'submit'=>_t('forms_subscribe'),'notice'=>_t('forms_mail_notice'),'subject'=>_t('forms_mail_subject')])`. Without plugins: required email field + submit, native mailto POST, notice "Opens your email app. Send the request to subscribe; you are not subscribed yet." MailPoet / MC4WP preferred; CF7/WPForms only via an explicitly configured newsletter form id.
- Tokens (`--sp-form-*`, light ground): accent #23A050, on-accent #FFFFFF, surface #FFFFFF, text #2A2D2D, border #7C8A91 (≥3:1 on white), focus #23A050 (2px outline, 2px offset), radius 6px (Recurse small buttons [tok d]); submit = pill radius 999px is allowed via theme button style. Dark ground (slate band/footer if used): surface #FFFFFF, text #2A2D2D, border #FFFFFF, focus #FFF480, labels #FFFFFF. Error text #B3261E + 1px border same; success text #1E7A42 on #EEF7F1. Same rules for CF7, WPForms, MailPoet, MC4WP, Jetpack scoped classes - no global input selectors.
- Five-language copy (semantic keys in inc/i18n/en.php, `L10N_SEMANTIC=1`): forms_email, forms_subscribe, forms_mail_notice, forms_mail_subject, contact button label, enrol button label, newsletter page intro, consent line ("One letter a month. Unsubscribe any time."). Localised, not literal, for zh-TW, ja, fr, de.

---

## 12. Similarity table (target ≈80%)
| Dimension | Reference value | Mentena value |
|---|---|---|
| Ground / ink | #FFFFFF / #2A2D2D | same |
| Accent | green #3DC06C / #23A050 | #23A050 (fills, H1 line 1) |
| Highlighter | #FFF480 behind key phrase | same, same technique |
| Secondary accent | purple #956BC3 (quote mark, attribution) | slate #4E5C64 (reason §5) |
| H1 | 54.4/58.8, 700, -1.09px, two-weight two-colour | ≈56px/1.08, 700/400, -0.02em, same two-weight |
| H2 | 32px weight 200, lh 51px | 2rem w200 lh 1.6 |
| Body | 16/25.6 | 16/25.6 (DM Sans) |
| Column | 576px text column, 1024/1408 containers | 576 column, 928 figure, 1280 rows |
| Photo format | 4:3 r8 trio, 32px gaps; 16:9 square figure | 4:3 r8 card thumbs, 32px gaps; 16:9 square figure; full-bleed hero (plan) |
| Portrait | 140px circle, -8rem breakout, alternating | 140px circle, 164px breakout, alternating |
| Rows | Sovereign 5/12-7/12, 1px rules, 64px padding, one pill | same |
| Pills | radius 999px | 999px; inputs/small buttons 6px |
| Shadows | none | none |
| Motion | hover .15s linear; appear y30 .2s power1.out; stagger .15s | hover .15s linear; reveal 24px .5s; stagger .12s; + parallax 8%/10% |
| Header | 68px sticky centred masthead | 68px sticky centred masthead |

---

## 13. Home acceptance checklist
- [ ] First screen = full-bleed P01 (no text on it) → T1 lockup below (green 400 / ink 700) → three cohort cards with 4:3 r8 thumbs, all visible at 1440×900.
- [ ] Header: centred wordmark between 3+3 links; Contact + green Enrol pill at right; one menu only.
- [ ] Two pull quotes with 140px circle portraits breaking out on alternate sides; #FFF480 highlighter on a `<mark>`.
- [ ] Plan rows 5/12-7/12 with 1px rules; prices €2,400 / €8,800 / €24,000 nowrap; comparison table full width ≥782, stacked plan lists <782.
- [ ] Two `sp-parallax` areas (hero 8%, room band 10%); `check-parallax.mjs` passes desktop + mobile.
- [ ] sp-reveal--up / sp-stagger only below the hero; none on forms/table.
- [ ] ≥8 distinct photos (10 planned); no duplicates on the page; all generated with the STYLE string, no text/logos.
- [ ] Newsletter slot in block 10 and footer with email + submit visible without plugins.
- [ ] Max font size token 4.25rem; Plus Jakarta Sans + DM Sans load in editor and front end.
- [ ] Saturated share first screen ≤15% (target ≈6%); no beige.
- [ ] Copy ≥250 words (≈450 planned), ≥3 narrative paragraphs; all numbers match §7.
- [ ] `auto-gates.mjs` pass (en, `1 1`), 390px: no overlap, no overflow.
