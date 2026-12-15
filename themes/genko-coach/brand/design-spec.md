# Genko Coach — design spec (stage 1, binding for build)

Row b55-5 · type business · track personal-brand · archetype editorial-magazine · page_structure booking-led · palette_energy quiet · font_direction serif · IMAGERY photo (documentary, high-key).
Reference (primary): https://www.sunmark.co.jp/ — screen brand/ref/sunmark-first.png (scroll-sm-900/1800.png are identical, headless did not scroll).
Secondary: https://www.shinchosha.co.jp/ — screen brand/ref/shinchosha-first.png.
Tokens: brand/reference-tokens.md, cited below as `tok(a)…tok(g)`; values measured from the screenshots are cited as `shot(sunmark)` / `shot(shinchosha)` with pixel numbers at 1440 wide.
Industry: an independent book coach for first-time business authors — founders, operators and consultants who have a half-finished draft in a drawer. One person (Ilse Varga) and a small bench of freelancers. Booking-led: every page leads to ONE action, **Book a draft call** (→ /booking/), a free 30-minute call that opens the path into a 12-week coaching window.

---

## 1. Signature techniques (borrowed, must be obvious)

### S1 — Arch window inside a white frame sheet (sunmark.co.jp first screen, ref/sunmark-first.png)
- **Reference:** the right photo column (450×876 at x 673, shot(sunmark)) carries a soft sky gradient; inside it a white frame sheet 400×586 (x 698, y 170; ratio 0.68) with no shadow and radius 0; inside the sheet a **U-shaped window** — flat top, fully rounded bottom — about 330×475 (inset 36px left/right, 35px top, ~75px bottom; ratio ≈0.69), showing one blank book object standing on a pale sky. The book is the only object. Generous empty white ground surrounds the column.
- **Ours:** the same sheet + U-window, holding ONE photographed object: a bound galley (blank cover) standing upright on a pale desk (img02). Sheet #FFFFFF, radius 0, no shadow, ratio 0.68; window inset 26px sides / 24px top / 48px bottom, `border-radius: 0 0 999px 999px` (flat top, half-circle bottom), `overflow: clip`. The sheet sits on the sky-gradient band (KV5) and straddles the diagonal seam of the hero split (§3).
- **Where on home:** (a) hero (§3, the key visual); (b) #coach — Ilse Varga's portrait in the same sheet + U-window (img09); (c) #method — each step numeral sits in a small U-outline (64×80, 1px #35454E, flat top, round bottom).
- **Shape/ratio/contrast (not to dilute):** U-shape with flat top and fully round bottom (never a top-rounded "door arch", never a pill, never a circle); white sheet on a visibly blue-grey gradient (sheet must read as a separate white plane — gradient bottom stop #BFE2EB, not white-on-white); one object only inside the window; sheet ratio 0.68 ±0.03.
- **Inner pages (≥4):** every inner page head (about, windows, method, fees, coach, stories, faq, booking, newsletter) is a "page sheet": gradient band 360px tall (desktop), H1 + lead left (7/12), white sheet + U-window right holding the page's own image (see §8). Notes archive/category/tag use a text-only sheet (sheet without photo, the U-outline drawn as a 1px #BFE2EB line).

### S2 — Vertical headline pair crossing the window edge, gradient ink, ring full stop (sunmark.co.jp KV)
- **Reference:** two vertical lines of ~56px glyphs inside the sheet, one in each side margin, each line crossing the window's left/right edge (half the glyph on the sheet, half over the window). Text is coloured with a vertical gradient (left line blue → grey-blue; right line beige → deep blue), and the right/left line ends with a hollow circle full stop. shot(sunmark), tok(f).
- **Ours:** two vertical lines inside the hero sheet: left `A draft in the drawer` and right `is a book, waiting` + a **ring full stop** (a decorative `<span class="gk-ring" aria-hidden="true">` 0.32em × 0.32em, 2px border, radius 50%, no text content). `writing-mode: vertical-rl`; en/fr/de Latin runs sideways (default), zh-TW/ja upright (`text-orientation: upright` under `:lang(zh)`, `:lang(ja)`). Font Source Serif 4 400, 2rem (32px), letter-spacing .06em (Latin) / .12em (CJK). Gradient: left `linear-gradient(180deg, #477682, #9CC3CE)`, right `linear-gradient(180deg, #B9AE9E, #477682)` via `background-clip: text; color: transparent` with a solid fallback #477682 under `@supports not (background-clip: text)`. Position: left line's centre on the window's left edge (x = 26px from sheet left), right line's centre on the window's right edge; left line starts 24px from sheet top, right line ends 56px above the sheet bottom (staggered as in the reference).
- **Not to dilute:** two lines (not one), vertical (on desktop ≥1024px), crossing the window edge, gradient colour, the ring stop. Minimum 1.75rem.
- **Under 1024px:** the pair is hidden in the sheet and rendered as ONE horizontal italic line in normal flow below the band (`A draft in the drawer is a book, waiting ◦`), 1.125rem, gradient kept. No vertical text and no absolutely positioned text at 390px (auto-gates).
- **Inner pages (≥4):** each page-head sheet (about, windows, method, fees, coach, stories, booking, newsletter) carries its own vertical pair at 1.75rem (texts in §5). #coach on home carries the pair `Ilse Varga` / `book coach since 2016`.

### S3 — Tab row + white cards with short ochre underline labels, row bleeding right (shinchosha.co.jp)
- **Reference:** a centred tab row (4 tabs ~109×28, active tab solid black with white 14px bold text, inactive tabs white with black text and 1px grey separators), then a row of white cards (327px wide, 20px gap, 1px #DDD border, radius 0) whose label (14px bold) has a short thick yellow underline (~28×4px); titles in a Mincho serif ~21px; the 4th card is cut by the right viewport edge (row bleeds right). A 6px yellow rule runs across the very top of the site. shot(shinchosha), tok(a).
- **Ours:** tab row `Windows · Method · Notes · Book` — 44px tall, each tab min-width 9rem, Nunito Sans 0.875rem/700 ls .04em; active tab #35454E fill with #FFFFFF text; inactive #FFFFFF with #35454E text and 1px #D5DEE2 right separator; radius 0. Tabs are links (not JS tabs): Windows → #windows, Method → #method, Notes → #notes, Book → /booking/. The tab row is repeated as the head of #windows, #method and #notes with **that section's tab active** (so the active tab "walks" down the page).
  Cards: #FFFFFF, 1px #D5DEE2 border, radius 0, width 320px (desktop), gap 20px, padding 24px 24px 28px; label Nunito Sans 0.8125rem/700 ls .06em caps with underline bar 28×4px #C9A34A, 8px below the label (pseudo-element with `content: ""` only); title Source Serif 4 1.375rem/1.45; 2-line text 0.9375rem; photo 4:3 at the card foot, inset 24px, no radius. The row starts at the container's left edge and **bleeds to the viewport's right edge**; at 1440 the 4th card is cut ~60% (peek). `overflow-x: auto; scroll-snap-type: x mandatory`, children snap start; no sp-reveal on the cards (reveal on the row container).
  Top rule: 4px #C9A34A across the top of every page above the header (from Shinchosha's 6px yellow rule).
- **Not to dilute:** filled dark active tab (not an underline tab), square cards with hairline border, the short thick ochre bar under each label (not a full-width line), the bleed-right peek.
- **Inner pages (≥4):** Windows page (tab row + 4 service cards, not bleeding: 2×2 grid at desktop), Stories (3 story cards), Notes posts page + category + tag archives (post cards = this card), Method (tab row as page sub-nav: Draft call · Read & map · The window · Galley). Fees page uses the ochre label bar on each table group head.

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** sunmark.co.jp's first screen is a white page with a quiet stacked nav at left and, at right, a tall sky-gradient column holding a white frame sheet; in the sheet a U-shaped window shows **one blank book standing in the sky**, and two vertical headline lines ("someone's tomorrow, clear and bright") cross the window edges in gradient ink, ending in a ring full stop. Story: *a book is a way to carry someone's tomorrow — this house makes that one object.* Signature motion: sections fade in on scroll (opacity 1000ms ease, tok(g)), the page background tint changes section by section (200ms ease), and a thin vertical line grows down the middle layout. No parallax on the reference.

**(2) Our transformation (same scene type, same composition logic, same image type: one photographed book object on pale sky ground, framed by a white sheet).** A first-time business author's path from drawer to book, told in one frame: on the left of a diagonal seam, a documentary photo of a typed manuscript covered in pencil marks (the draft in the drawer, img01); on the right of the seam, the sky-gradient ground and the white sheet with the U-window holding **one bound galley** standing upright (the book it becomes, img02). The two vertical lines read *A draft in the drawer / is a book, waiting ◦* and cross the window edge exactly like the reference. Below the split: the coach's name and studio line (hero_text below-photo); at the foot, a stone info bar with the next coaching window and the one action, Book a draft call (hero_footer info-bar). Story: *your draft is already the book; the coach walks it across the seam.* Motion: the manuscript photo drifts behind its diagonal edge (sp-parallax 8%) while the galley in the window drifts more slowly (4%) — the two sides move at different speeds, so the seam feels like a page turning; below the fold sections rise in with the reference's 1s fade and the method line grows (wipe).

**(3) KV checklist (all six visible in the first screen at 1440×900 and 1280×800; 390px rules in §6).**

| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | U-shaped window (flat top, round bottom) holding one blank book | U-window holding one bound galley standing upright on a pale desk | inside the sheet, right of the seam; window 250×372 at 1440 | `sp-parallax` on the window, `--sp-par: 4%` (mobile 3%) | img02 hero-galley |
| 2 | White frame sheet, radius 0, no shadow, ratio 0.68 | White sheet 302×444, ratio 0.68, straddling the diagonal seam at its top-left | band, x 50%–71% of the viewport, top 56px, bottom 40px | none | — |
| 3 | Vertical headline pair crossing window edges, gradient ink, ring full stop | `A draft in the drawer` / `is a book, waiting` + ring stop, 2rem Source Serif 4, gradient #477682→#9CC3CE and #B9AE9E→#477682 | sheet side margins, centred on window edges | none (hero: no reveal) | — |
| 4 | Sky-gradient photo column | Full-bleed band ground `linear-gradient(165deg, #F3F8FA 0%, #E5F2F7 55%, #BFE2EB 100%)`; the left part is covered by the manuscript photo, cut by a diagonal | hero band, full width, clamp(400px, 58vh, 560px) tall | manuscript layer `sp-parallax`, `--sp-par: 8%` (mobile 5%) | img01 hero-manuscript |
| 5 | Logo with spaced tagline above it + stacked nav with 1px hairline rows | Top bar: tagline `FROM DRAWER TO GALLEY` (0.625rem ls .32em) above the wordmark `Genko Coach`; nav items each with a 1px #E5F2F7 underline, current item 2px #477682 (row nav = top-bar, so the stacked list becomes a row) | header, 72px under the 4px ochre top rule | none | — |
| 6 | Quiet white page around the column, Shinchosha's yellow top rule | White page, 4px #C9A34A top rule, below-photo title block on white and the stone info bar with the next window | top edge + below the band | none | — |

Not used: Sunmark's carousel (slick) and Shinchosha's search bar (no search box in first screen — banned), Shinchosha's collage hero (collage banned).

---

## 3. First screen composition

**hero_composition = diagonal-split · hero_text = below-photo · hero_footer = info-bar · hero_fingerprint = diagonal-split/below-photo/info-bar**

- **diagonal-split:** under the header, a full-bleed band `height: clamp(400px, 58vh, 560px)` (1440×900 → 522px; 1280×800 → 464px) on the KV4 gradient. The manuscript photo (img01) is an absolutely positioned figure covering the whole band, `clip-path: polygon(0 0, 58% 0, 46% 100%, 0 100%)` — a diagonal from 58% at the top to 46% at the bottom (≈12° off vertical). This figure is the `sp-parallax` container (`--sp-par: 8%`), img `object-fit: cover; object-position: 30% 50%`. Right of the seam the gradient is visible. The white sheet (KV2) is placed at `left: 50%`, `width: 21%` (min 260px, max 320px), `top: 56px; bottom: 40px`, so its top-left corner lies over the manuscript and its bottom-left corner is on the gradient: the galley sheet straddles the seam. U-window and vertical pair inside it (KV1, KV3). The right 29% of the band stays empty gradient (the reference's empty ground). Never a full-bleed photo with text on it; no text on any photo.
- **below-photo:** a white text row under the band, container 1240px, `padding: 40px 0 32px`, grid 7/5, align end. Left: eyebrow `BOOK COACH FOR FIRST-TIME BUSINESS AUTHORS` (Nunito Sans 0.8125rem/700 caps ls .12em #477682), H1 `Genko Coach` (Source Serif 4 400, `clamp(2.75rem, 5.6vw, 4.5rem)`/1.0, #35454E), then the coach-name line `with Ilse Varga — from the draft in your drawer to a bound galley` (Source Serif 4 italic 1.25rem #5A5550). Right (5 cols): lead, 2–3 lines, Nunito Sans 1.0625rem/1.7 #35454E: "Twelve-week coaching windows for founders, operators and consultants writing their first book. One coach, six authors per window, and a plan you can keep on your desk." No button here (the single action is in the info bar).
- **info-bar:** directly under the text row, container width 1240px, height 64px, background #5A5550, text #F4F3F1; 4 cells separated by 1px `rgba(244,243,241,.22)` rules, Nunito Sans: cell 1 label `NEXT WINDOW` (0.6875rem/700 caps ls .14em, #C9C3BB) + value `11 Jan – 2 Apr 2027` (0.9375rem/700); cell 2 `6 authors per window`; cell 3 `Draft call · 30 min · free`; cell 4 (right, flush) a button `Book a draft call →` #FFFFFF bg, #35454E text, height 44px, padding 0 24px, radius 0, 0.875rem/700. Under 1100px the bar wraps to two rows (cells 1–3, then the button full width).
- Header (top-bar): 4px #C9A34A rule, then 72px white bar: left tagline + wordmark (KV5, wordmark Source Serif 4 1.375rem/600), right nav `Windows · Method · Fees · The coach · Stories · Notes` (0.875rem/600, 1px #E5F2F7 underline, 24px gap) + compact button `Book a draft call` (#35454E bg, #FFFFFF text, 40px, radius 0). Not sticky-overlay: a normal bar (sticky top allowed, white).
- Heights at 1440×900: 4 + 72 + 522 + ~176 (text row) + 64 = 838px → all of KV1–6 and the info bar fit. At 1280×800: 4 + 72 + 464 + ~170 + 64 = 774px.
- Saturated colour in first screen: only the gradient's lower stop and the ochre rule; manuscript and galley photos are high-key and low-chroma → target ≤8%, hard cap 15% (check-first-screen.py).
- Hero has **zero** `.sp-reveal` (parallax only).

---

## 4. Home blocks (order, purpose, layout, photos, copy)

Section grounds step like the reference's per-section tint (static, no JS): white → #F3F8FA → white → #E5F2F7 …

| # | Block (anchor) | Ground | Purpose | Layout | Photos | Copy weight |
|---|---|---|---|---|---|---|
| 1 | Hero | white + gradient band | identity, KV, single action | §3 | img01, img02 | H1, coach line, lead, info bar |
| 2 | The drawer (#drawer) | white | narrative (≥3 paragraphs), editorial-magazine voice | 12-col: left 2 cols a vertical section label `THE DRAWER` (desktop only, writing-mode vertical-rl, 0.75rem caps ls .3em #477682 with 1px #E5F2F7 rule beside it); centre 6 cols essay with a 3-line drop cap (Source Serif 4, #477682) — 3 paragraphs; right 4 cols img03 4:5, radius 0, caption below in 0.8125rem italic | img03 | 220 words |
| 3 | Coaching windows (#windows) | #F3F8FA | services, S3 | tab row (Windows active) centred; H2 `Four ways into the book` left; card row bleeding right: 4 cards (Read & map · Proposal clinic · Window coaching · Full manuscript edit), each label = duration (`2 WEEKS`, `3 SESSIONS`, `12 WEEKS`, `8 WEEKS`) with ochre bar, title, 2 lines, price line `from $1,200` etc., photo 4:3 at foot | img04, img05, img06, img07 | 4 × 30 words |
| 4 | Fees (#fees) | white | full price list | H2 left with ochre label `FEES`; full-width table (6 rows, §7) in the 1240 container; under it one note line + link `Book a draft call →` | none | table + 40 words |
| 5 | The long table (parallax) | — | breath, studio principle | full-bleed band 64vh (min 420px), img08 as `sp-parallax` layer `--sp-par: 10%` (mobile 6%); foreground: white sheet (radius 0, ratio free, max-width 30rem, padding 40px) placed left at container edge, holding a 2-sentence principle in Source Serif 4 1.5rem + attribution `— Ilse Varga`; sheet is NOT inside the moving layer | img08 | 40 words |
| 6 | Method (#method) | #E5F2F7 | booking path in 4 steps | tab row (Method active); 4 columns in one row (not a vertical timeline, not a 6-grid): a 1px #35454E line runs across the top of all four (wipe), each column: numeral `01`–`04` (Source Serif 4 2.5rem) inside the 64×80 U-outline (S1 echo), step title, 2–3 lines, duration in caps | none | 4 × 35 words |
| 7 | The coach (#coach) | white | person + bench | 2 cols 5/7: left the white sheet + U-window with img09 (portrait) on a small gradient panel, vertical pair `Ilse Varga` / `book coach since 2016` ◦ (desktop); right: H2 `The coach`, 2 paragraphs bio (120 words), then "The bench" — 6 names as Sunmark-style hairline rows (each row 56px, 1px #E5F2F7 bottom border, name in Source Serif 4 1.125rem left, role 0.8125rem caps right) | img09 | 170 words |
| 8 | Notes & stories (#notes) | #F3F8FA | proof without claims + journal | tab row (Notes active); 3 cards (S3 card, not bleeding, 3-col grid) — labels `STORY` ×2 and `NOTE` ×1 with ochre bar, title, date, 25-word teaser, photo 4:3 at foot; link `All notes →` | img10, img11, img12 | 3 × 25 words |
| 9 | Questions (#faq) | white | objections | 2 cols 4/8: H2 left; right 6 `<details>` rows with Sunmark hairline rows (1px #E5F2F7), summary Source Serif 4 1.125rem, `+` drawn by CSS border lines | none | 6 × 40 words |
| 10 | Book (#book) | #5A5550 (stone) | final CTA + newsletter slot | left 7 cols: H2 `Start with a draft call` (#F4F3F1), 50 words, the info-bar cells repeated as a 3-line list, button `Book a draft call →` (white); right 5 cols: "The window letter" newsletter slot (email + submit, dark tokens §10) with one line: "One email when the next window opens. Nothing else." | none | 70 words |
| — | Footer | white, 1px #E5F2F7 top | — | 4 cols: wordmark + tagline + address; pages as hairline-row list (Sunmark nav echo); hours; links privacy / terms / window letter. Copyright line 0.75rem | — | — |

Home English words ≥ 600 (target 680). Narrative paragraphs ≥3 (#drawer has 3, #coach 2).

**Image positions on home (≥8, no repeats on the page):** hero img01 + img02 · #drawer img03 · #windows img04–07 · parallax img08 · #coach img09 · #notes img10–12 = **12 positions, 12 different files.**

### Comparison with recent home orders

| Theme | Home order | Genko Coach difference |
|---|---|---|
| Kukan Studio | product-grid hero (violet shutter cells) → booking bar → site-walk poster drift strip → notes → fixture filter tiles → fees → close | no grid hero; our hero is a diagonal split with one object in a U-window; our info bar is part of the mandated hero composition (stone, inside the first screen), not a separate band; no marquee/drift strip — our only horizontal row is a tabbed card row that scroll-snaps and stops |
| Saiyo Partners | hero → charcoal ENTRY CTA block → services → breakfasts → cases → fees → close | no dark CTA block after the hero; narrative essay comes second; dark ground appears only once at the end (stone #book) |
| Hatsugen Studio | split-photo-right hero → sticky clock rail + session cards → coaches tile band → stories → close | no sticky rail, no tall-tile band, no time-coded cards; ours is light, white sheets and U-windows on pale gradients |
| Kasetsu Cohort | inset rounded panel alternating photo/text rows → hour-chip formats → photo-top cards → journal | no zigzag rows, no rounded inset panel, no chips; cards have photos at the **foot** and a walking active tab head |

Reason it is not alike: the page is organised by a **walking tab head** (Windows → Method → Notes) and by **white sheets with U-windows** on pale sky grounds; none of the four uses tabs, sheets or a U-window, and none starts with a diagonal seam.

---

## 5. Inner pages (≥8) — slugs identical in all locales

All page heads = S1 page sheet (gradient band 360px, H1 left, sheet + U-window right with the listed image) + S2 vertical pair (desktop). Every page ends with the info bar (next window + `Book a draft call →`), identical numbers.

| Page (slug) | Standard role | Key content | Head image / vertical pair | Signatures |
|---|---|---|---|---|
| About the studio (`about`) | about | founding 2016, why one coach and six authors, the studio room, principles (no ghost-writing, no outcome promises, author keeps all rights), address/hours | img13 / `One coach,` · `six authors` ◦ | S1, S2, hairline principle rows |
| Coaching windows (`windows`) | — | 4 services in detail as S3 cards (2×2), who each is for, what you hand in, what you get back; calendar of 3 windows a year | img04 / `Three windows` · `a year` ◦ | S1, S2, S3 tab row + cards |
| Method (`method`) | — | the 4-step path in full, what to bring to the draft call, the read-and-map document, weekly rhythm in a window, galley check | img14 / `Map first,` · `then write` ◦ | S1, S2, S3 tab row as sub-nav, U-outline numerals, wipe line |
| Fees (`fees`) | — | full table (6 rows), payment in two parts, cancellation, what is not included (printing, ISBN, publisher fees) | img15 / `Fees,` · `in plain numbers` ◦ | S1, S2, ochre label bars on group heads; table has no reveal |
| The coach (`coach`) | — | Ilse Varga long bio (250 words) + the bench: 6 people, 60 words each, in hairline rows with small U-window portrait only for Ilse | img09 / `Ilse Varga` · `and the bench` ◦ | S1, S2, hairline rows |
| Stories (`stories`) | — | 3 anonymised stories (S3 cards linking to the 3 story posts), what each author brought and what the window looked like; no outcome claims | img10 / `Three drafts,` · `three desks` ◦ | S1, S2, S3 cards |
| Questions (`faq`) | — | 10 questions (time per week, publisher vs self-publishing, ghost-writing, co-authors, languages, confidentiality) | img17 / `Before` · `you book` ◦ | S1, S2, hairline details rows |
| Book a draft call (`booking`) | contact | what happens in the 30 minutes, form slot (contact) + mailto fallback, address, hours, next window, privacy note | img16 / `Bring` · `the drawer` ◦ | S1, S2, info bar |
| The window letter (`newsletter`) | newsletter | standalone signup page: what you get (one email per window opening, three a year), form slot (newsletter) | img18 / `One letter` · `per window` ◦ | S1, S2 |
| Notes (`notes`) | news (posts page, role `posts`, empty content, no template in demo) | posts list: 3 stories + 3 notes; categories `Stories`, `Notes`; tags `proposal`, `outline`, `galley`, `co-author` | text-only sheet | S3 cards, tab row (Notes active) |
| Single post / category / tag | article / category / tag | templates single, archive (category), tag (from archive, TAG label) | single: post image in U-window at head; archives: text-only sheet | S1, S3 |
| Privacy (`privacy`), Terms (`terms`) | legal | plain text, no motion | — | — |

---

## 6. Colour, type, responsive

### Palette (source: tok(a) Sunmark colours, kept within ±5% lightness; stone from row hex; ochre from Shinchosha's yellow)

| Token (slug) | Hex | Share (home) | Source / note |
|---|---|---|---|
| base (page ground) | #FFFFFF | ~50% | tok(a) ground white |
| mist | #F3F8FA | ~14% | tok(a) #F3F8FA, exact |
| sky | #E5F2F7 | ~10% | tok(a) #E5F2F7, exact; also hairlines |
| cloud | #BFE2EB | ~3% | tok(a) #BFE2EB, exact; gradient lower stop, empty U-outline |
| ink (text, active tab, header button) | #35454E | ~8% | tok(a) ink #35454E, exact |
| deep (links, eyebrow, drop cap, focus) | #477682 | ~3% | tok(a) #477682, exact |
| tide (decorative only) | #66AABB | <1% | tok(a) accent #66AABB; only inside gradient text; never body text |
| stone (info bar, #book) | #5A5550 | ~9% | row hex (palette "stone") — **reason**: the reference has no dark block; the row's booking-led info bar needs a calm dark plane, stone keeps it quiet and links to manuscript paper |
| stone-light (muted text on stone) | #C9C3BB | — | stone tint |
| paper (text on stone) | #F4F3F1 | — | stone tint |
| line (card borders) | #D5DEE2 | ~1% | between #E5F2F7 and ink, for 1px borders that must read on #F3F8FA |
| ochre (label bars, top rule) | #C9A34A | ~1% | shot(shinchosha) yellow rule/underline, desaturated for palette_energy quiet |

Ratio: white+mist+sky ≈ 74% (the reference's airy white/pale-blue), ink+deep ≈ 11%, stone ≈ 9%, saturated ≤ 2%. Avoids recent mains (Kukan violet, Saiyo charcoal, Hatsugen ink #1E2329, Kasetsu). First screen saturated ≤8% target, 15% cap. Contrast: #35454E on #FFFFFF 9.6:1; on #E5F2F7 8.5:1; #477682 on #FFFFFF 5.1:1 (links and ≥0.8125rem bold labels only); #F4F3F1 on #5A5550 6.6:1; #C9C3BB on #5A5550 ≥3.6:1 → only for ≥0.6875rem bold caps labels with values in #F4F3F1.

### Type (font_direction = serif)
- Latin display: **Source Serif 4** (OFL, variable woff2, opsz+wght, roman + italic) — weights used 400/600. Latin body/UI: **Nunito Sans** (OFL, variable woff2) 400/600/700.
- zh-TW display stack: `"Source Serif 4", "Noto Serif TC", serif` (Noto Serif TC 600 subset, built-in, theme.json fontFace). zh-TW body: `"Nunito Sans", "PingFang TC", "Microsoft JhengHei", "Noto Sans CJK TC", sans-serif` (system; must NOT contain Noto Serif TC or any JP font — repo gate).
- ja display: `"Source Serif 4", "Noto Serif JP", serif` (Noto Serif JP 600 subset). ja body: `"Nunito Sans", "Hiragino Sans", "Yu Gothic", "Noto Sans CJK JP", sans-serif`.
- All loaded via theme.json `fontFamilies` + `fontFace` (no front-only enqueue); style.css will have `:lang(` rules → copy shared/inc/editor-lang.php to inc/ and require it; editor and front must match (check-editor-fonts.mjs en + zh-TW). Subsets: use the Hokuto/Hada substitute approach (the zh subset script is broken). Every font file listed in theme-meta.json `fonts[].files` with licenseFile; family names in readme.txt.
- Scale (theme.json fontSizes): `xs .75rem` (meta), `sm .875rem` (nav/tabs — tok(b) 14px nav, shot(shinchosha) 14px tab), `base 1rem/1.75` (body), `md 1.125rem`, `lg 1.375rem` (card titles — shot(shinchosha) ~21px serif), `xl 1.75rem` (inner vertical pair, H3), `2xl 2.5rem` (H2, method numerals), `3xl 3.25rem` (inner H1), `4xl 4.5rem` (home H1, `clamp(2.75rem, 5.6vw, 4.5rem)`). Max 4.5rem ≥ 4.25rem ✔. Vertical pair 2rem (reference glyph ~56px; our Latin lines are 3× longer, so 2rem keeps both inside the 444px sheet — documented deviation).
- Weights: display 400 (headings), 600 only for wordmark; Latin heading line-height 1.05–1.15, letter-spacing −.01em at ≥2.5rem; UI caps labels 700 ls .06–.14em. Body 1.75 Latin; CJK line-height 1.85, CJK heading sizes ×0.75, CJK letter-spacing .04em; fr/de `hyphens: auto`.

### Responsive
- **390px first screen:** 4px rule → header 60px (wordmark + `Menu` button; tagline hidden) → band 300px: diagonal kept (`clip-path: polygon(0 0, 70% 0, 52% 100%, 0 100%)`), sheet `right: 6%; width: 44%; top: 20px; bottom: 20px`, U-window inside (insets 14/14/28px); **no vertical text** — the pair is hidden in the sheet and shown as one horizontal italic line in normal flow below the band → eyebrow, H1 2.75rem, coach line 1.0625rem, lead → info bar stacked: 3 cells as a 1-column list (label + value per row, 1px rule between), button full width 48px. Parallax kept (`--sp-par: 5%` manuscript, `3%` window). No absolutely positioned text anywhere in the first screen.
- Card rows (#windows) at <782px: cards 78vw, still bleed right with scroll-snap; tab row becomes a horizontal scroll row of tabs (no wrap, no overflow of the page: `overflow-x: auto` on the row itself).
- #method: 4 columns → 2×2 at 782–1099px → 1 column stack under 782px (the top line becomes a short 48px line above each step; still not a vertical timeline — no connecting vertical rule).
- #coach: sheet + portrait on top (sheet width 70vw), text below; vertical pair → horizontal line.
- **Price table:** at ≥782px it spans the full content width (1240 container = 100%, inner pages content column 100%), `table-layout: fixed`, columns: service (auto), length (9rem), price (8.5rem, `white-space: nowrap; text-align: right; font-variant-numeric: tabular-nums`); never clipped at 800 and 1280 (auto-gates). Under 782px each row becomes a stacked block (`display: block`, cells with `data-label` shown via the label element written in the markup, not CSS content), price on its own line right-aligned.
- Any other table (window calendar on `windows`) stacks the same way on mobile.
- No horizontal page overflow at 390/1280 (bleed rows clip inside their own scroller; the hero band uses `overflow: clip`).

---

## 7. Fixed facts (identical on home, inner pages, five locales)

- Name: Genko Coach (the studio of book coach Ilse Varga). Founded 2016. Address: Studio 4, 18 Paper Mill Lane, Westbourne Reach (fictional, international-neutral). Email (mailto + form recipient): hello@genko-coach.example.
- Hours: Mon–Fri 09:30–17:30; draft calls Tue and Thu 10:00–16:00 (video or at the studio); closed Sat–Sun and between windows' last week and first week (studio reading weeks).
- Coaching windows: three 12-week windows a year (January, May, September), 6 authors per window. **Next window: 11 Jan – 2 Apr 2027** (Monday 11 January to Friday 2 April). Following: 10 May – 30 Jul 2027; 13 Sep – 3 Dec 2027.
- Process (4 steps, the booking path): 1 **Draft call** — 30 min, free, bring whatever you have → 2 **Read & map** — 2 weeks, Ilse reads up to 60,000 words and returns a written chapter map → 3 **The window** — 12 weeks, one 60-minute session each week, a chapter read every second week → 4 **Galley check** — the typeset proof read on paper before it goes to print.
- Fees (6, USD, excl. tax):

| Service | Length | Price |
|---|---|---|
| Draft call | 30 min | Free |
| Read & map (up to 60,000 words, written map, 90-min call) | 2 weeks | $1,200 |
| Proposal clinic (book proposal + sample chapter) | 3 sessions | $1,850 |
| Window coaching (weekly sessions, fortnightly chapter reads) | 12 weeks | $4,800 |
| Full manuscript edit (developmental, up to 70,000 words) | 8 weeks | $6,400 |
| Galley check (typeset proof, up to 280 pages) | 10 days | $950 |

  Payment: half at booking, half at the midpoint. Cancellation: free up to 14 days before a window starts.
- People (7): **Ilse Varga** — founder & book coach (14 years as a business-book editor before 2016); **Tobias Okafor** — associate coach, structure and outlines; **Lena Marchetti** — line editor; **Ruth Achterberg** — proofreader (galley checks); **Samir Haddad** — book designer, covers and interiors; **Clara Duval** — publishing-path adviser (publisher, hybrid or self-publishing; not legal advice); **Noor Lindqvist** — studio manager and bookings.
- Stories (3, anonymised, no outcome or sales claims): "Ninety pages and a drawer" (an operations director, 2025-10-08); "The proposal that became a table of contents" (a clinic founder, 2026-02-17); "Two authors, one voice" (co-founders of a logistics firm, 2026-06-09). Notes (3): "How long is a business book?" (2026-04-14), "Outline before the second chapter" (2026-08-25), "Read your galley on paper" (2026-11-03).
- Claims: never promise publication, sales, bestseller lists, media coverage or speaking fees; no ghost-writing (the author writes); no real publishers, outlets, people or brands.
- A typical day (brand.md "day/daily routine"): mornings reading manuscripts, two coaching sessions late morning, draft calls Tue/Thu afternoons, last hour writing chapter maps.

---

## 8. Images (18, IMAGERY = photo)

**Imagery:** photo — documentary, high-key real photography generated with scripts/grok-image.sh, one at a time, all with the same STYLE string. Own images only; nothing from sunmark.co.jp or shinchosha.co.jp.

**STYLE (identical for every image):**
`High-key documentary photograph, bright soft daylight from a large window, airy white and pale sky-blue tones with warm stone-grey and light oak accents, low contrast, gentle soft shadows, 35mm lens, natural colour, fine film grain, quiet contemporary international-neutral interior, real people of diverse ethnicities in plain modern clothing, paper and pencil details, any writing on paper is illegible blur, no readable text, no letters, no logos, no brand marks, no book titles, no Japanese elements`

| # | File | Subject / composition | Ratio | Used on (page → block) |
|---|---|---|---|---|
| 01 | hero-manuscript.webp | a thick typed manuscript stack on a pale oak desk, pages fanned, dense pencil marks and margin squiggles (illegible), a pencil and eraser crumbs, window light from right; subject in the left two-thirds | 3:2 (1800×1200) | **home hero (left of seam)** |
| 02 | hero-galley.webp | ONE bound galley with a blank cream cover standing upright on a pale desk, centred, soft pale sky-blue blurred background, nothing else in frame | 2:3 (1000×1500) | **home hero U-window**; single-post fallback head |
| 03 | drawer.webp | a half-open wooden desk drawer with a paper manuscript in a folder inside, a hand resting on the drawer edge | 4:5 | **home #drawer** |
| 04 | card-read.webp | close-up: hands holding a pencil over a printed page, margin notes (illegible) | 4:3 | **home #windows card 1**; windows page head |
| 05 | card-proposal.webp | two people at a table sorting blank index cards into rows | 4:3 | **home #windows card 2**; windows card |
| 06 | card-window.webp | a person (woman, 40s) on a video call at a laptop seen from behind-side, notebook open, morning light; screen shows only soft blur | 4:3 | **home #windows card 3**; method body |
| 07 | card-edit.webp | a stack of printed chapters with pale paper flags, a ruler on top | 4:3 | **home #windows card 4**; fees body |
| 08 | band-table.webp | wide: long shared table by tall windows, printed pages laid out in neat rows, two empty chairs, lots of white wall | 16:9 (2000×1125) | **home parallax band**; about body |
| 09 | coach-ilse.webp | waist-up portrait of the coach (woman, 50s, short grey hair, linen shirt) by a shelf of plain blank-spined books, looking slightly off-camera | 2:3 | **home #coach U-window**; coach page head |
| 10 | story-ops.webp | a man (40s) reading a bound proof at a kitchen table, early light, mug beside | 4:3 | **home #notes card 1**; stories page head |
| 11 | story-clinic.webp | a woman (30s) marking a printout in a quiet café booth | 4:3 | **home #notes card 2**; story post 2 |
| 12 | story-coauthors.webp | two co-authors (different ages) at a table, one reading aloud from pages, the other listening | 4:3 | **home #notes card 3**; story post 3 |
| 13 | about-studio.webp | the studio room: one desk, two chairs, shelves of paper boxes, a tall window | 2:3 | about page head |
| 14 | method-board.webp | blank chapter cards pinned in columns on a pale cork board | 2:3 | method page head |
| 15 | fees-proof.webp | typeset proof pages (blank-looking text blocks) fanned with a steel ruler and pencil | 2:3 | fees page head |
| 16 | booking-desk.webp | an open notebook, pen, a phone face-down and a coffee cup on a pale desk | 2:3 | booking page head |
| 17 | faq-clip.webp | hands squaring a printed manuscript and fixing it with a bulldog clip | 2:3 | faq page head |
| 18 | letter-envelope.webp | plain unmarked envelopes and a folded letter on a windowsill | 2:3 | newsletter page head |

Home uses 01–12 (12 positions, each once). No image repeats within one page. webp, ≤300 KB, ≤2000px; cut-outs 0. Read every output; regenerate on any visible letters, logos, broken faces/hands or style drift (too dark, too saturated).

---

## 9. Scroll effects (sp-scroll; copied unchanged from pipeline/assets/sp-scroll/)

| Effect | Class | Block(s) | Reference behaviour | Trigger / time / easing |
|---|---|---|---|---|
| Parallax (required) | `sp-parallax` on the hero manuscript figure (img01 direct child) | home hero, left of seam; foreground text is below the band, never in the layer | sunmark.co.jp has no parallax; it stands for the reference's "object floating on sky" calm — our two-speed seam (see next row) | CSS scroll-driven (fallback IO + translate3d in sp-scroll.js), `--sp-par: 8%` desktop, `5%` ≤781px, linear |
| Parallax (second speed) | `sp-parallax` on the U-window (img02 direct child) | home hero window | — | `--sp-par: 4%` desktop, `3%` mobile |
| Parallax (band) | `sp-parallax` on the Cover/Group holding img08 | home #5 long table; the white quote sheet is outside the moving layer | — | `--sp-par: 10%` desktop, `6%` mobile |
| Fade-up reveal | `sp-reveal sp-reveal--up`; card grids parent `sp-stagger` | #drawer text column + img; #windows row **container** (not the cards in the scroller); #coach; #notes cards (stagger); #faq head; inner: page bodies' first block, windows/stories cards | sunmark.co.jp `.fadein` removed when the section top passes the viewport bottom: opacity 1000ms ease, tok(g) | IntersectionObserver; set `--sp-dur: 1s`, `--sp-dist: 16px`; stagger step .12s (built-in) |
| Line grows (wipe) | `sp-reveal sp-reveal--wipe` on the #method line wrapper (clip on the child line element, as the spec requires) | #method top rule across 4 columns; inner: method page | sunmark.co.jp `.middleLayout__main::before` height 0→100% on class removal | 1.1s `cubic-bezier(.77,0,.175,1)` (built-in) |

Section ground tint switch (reference data-bg, 200ms ease) is translated as **static stepped grounds** (§4), not animated (no scroll listener allowed).
Not animated: hero (no reveal), price table, forms and their wrappers, legal pages, info bar, cards inside horizontal scrollers. `.sp-reveal` count ≤60% of home blocks. Reduced motion / `?sp-static` / editor: final state.

---

## 10. Form contract v1 (steps/form-contract-v1 present)

- Copy pipeline/assets/forms/shippress-forms.php → inc/ (unchanged), CSS/editor JS → assets/ (unchanged), require in functions.php. Patterns stay literal block markup with a small PHP island; no inc/blocks.php, no PHP block helpers.
- **Booking page (`booking`, standard contact role — the only booking/contact page):** after "What happens in the 30 minutes" and before address/hours, PHP island: buffered literal mailto button `Email the studio` → `mailto:hello@genko-coach.example?subject=<forms_booking_subject>` as `$fallback`, then `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`. Never falls back to a link to /contact/ or /booking/. With CF7/WPForms the site owner's form renders; recommended fields (documented in readme + booking copy): name*, email*, working title of the book, where the draft is (select: idea only / outline / some chapters / full draft), approx. word count, preferred call day (Tue / Thu), message, consent checkbox*.
- **Newsletter page (`newsletter`, "The window letter"):** standalone page (not an alias of notes): S1 head, 70 words (one email per window opening, three a year, unsubscribe any time), slot `kind => 'newsletter'`, `email => 'hello@genko-coach.example'`, label `forms_email`, submit `forms_subscribe`, notice `forms_mail_notice`, subject `forms_mail_subject`. MailPoet / Mailchimp for WP first; CF7/WPForms only via an explicitly configured newsletter form id (never the contact form). No plugin → native mailto POST with the visible notice: "Opens your email app. Send the request to join the window letter; you are not on the list yet."
- **Home #book** carries the same newsletter slot on stone (dark tokens). Not in the first screen. Footer: no form, link to The window letter page.
- i18n (inc/i18n/en.php semantic keys first, `L10N_SEMANTIC=1`; all five locales rewritten locally, incl. dynamic block attributes): `forms_email` "Your email", `forms_subscribe` "Join the window letter", `forms_mail_notice` (above), `forms_mail_subject` "Window letter request", `contact_email` "Email the studio", `forms_booking_subject` "Draft call request", plus field labels if CF7 sample copy is shipped.
- Tokens → `--sp-form-*`, scoped to `.sp-form-slot` and plugin classes only (CF7, WPForms, MailPoet, MC4WP, Jetpack); no global `input`/`form` selectors:

| Token | Light (white / mist ground) | Dark (stone #5A5550) |
|---|---|---|
| surface | #FFFFFF | #4A4642 |
| border | #D5DEE2 (1px) | #8A837B (1px) |
| label / text | #35454E | #F4F3F1 |
| placeholder | #6B7A82 | #C9C3BB |
| accent (submit bg) | #35454E | #FFFFFF |
| on-accent (submit text) | #FFFFFF | #35454E |
| focus (2px outline, 2px offset) | #477682 | #F4F3F1 |
| error text + border | #A23B32 | #F2A39A |
| success text + border | #2F6B55 | #A8D8C2 |
| radius | 0 (matches square cards/buttons) | 0 |

- Inputs 48px tall, label above (0.875rem/700 Nunito Sans), checkbox/radio 18px with accent-color = accent token; submit 48px, radius 0, 0.875rem/700 ls .04em; error/success messages 0.875rem with a 3px left border in the state colour. No `sp-reveal` on forms or their wrappers. `form-runtime-check.php` (5 locales, no plugin) and `repo-gates.sh forms` must pass; check real CF7 at 390px + desktop on light and dark ground without submitting.

---

## 11. Similarity table (target 80%)

| Dimension | Reference value | Genko Coach value |
|---|---|---|
| Ground / ink / tints | #FFFFFF, ink #35454E, #F3F8FA / #E5F2F7 / #BFE2EB, accent #66AABB / #477682 (tok a) | identical hex values; + stone #5A5550 (row, ~9%) + ochre #C9A34A ≤1% |
| Colour ratio | white + pale blue ~85%, gradient column ~12% of first screen (tok a) | white/mist/sky ~74%, gradient band ~ first-screen 30% area at low chroma (≤8% saturated) |
| Key object | one blank book in a U-window (flat top, round bottom), sheet ratio 0.68, window 0.69, insets 36/35/~75 (shot sunmark, tok d,e) | one blank galley in a U-window, sheet 0.68, window 0.67, insets 26/24/48 |
| Frame sheet | white, radius 0, no shadow (tok d) | white, radius 0, no shadow |
| Vertical headline | 2 lines, ~56px glyphs, gradient ink, crossing window edges, ring stop (tok f) | 2 lines, 2rem (32px; Latin length), gradient #477682→#9CC3CE / #B9AE9E→#477682, crossing edges, ring stop |
| Nav | 14px items, 1px #E5F2F7 hairline rows, tagline with wide tracking above logo (tok b,d) | 0.875rem items with 1px #E5F2F7 underline; tagline .625rem ls .32em above wordmark; hairline rows reused in bench, FAQ, footer |
| Layout | left ~40% text/nav, photo column ~31%, empty ground between (tok c) | hero: manuscript 46–58%, sheet 21%, empty gradient 29%; text below the split |
| Tabs | ~109×28, active black fill, 14px bold, 1px separators (shot shinchosha) | min 9rem × 44px, active #35454E fill, 0.875rem/700, 1px #D5DEE2 separators |
| Cards | 327px, 20px gap, 1px border, radius 0, label underline ~28×4 yellow, serif title ~21px, 4th card cut at the edge (shot shinchosha) | 320px, 20px gap, 1px #D5DEE2, radius 0, 28×4 #C9A34A, Source Serif 4 1.375rem (22px), row bleeds right with peek |
| Top rule | 6px yellow (shot shinchosha) | 4px #C9A34A |
| Radius / shadow | 0 everywhere except the U-window (tok d) | 0 everywhere except the U-window and U-outline numerals |
| Motion | fade-in opacity 1000ms ease; bg tint switch 200ms; line grows; no parallax (tok g) | sp-reveal--up 1s, dist 16px; stepped static grounds; sp-reveal--wipe line; parallax added (required) 8% / 4% / 10% |
| Imagery | photographed single object, soft sky, high-key (tok e) | photographed single objects + documentary hands/desks, high-key pale sky/stone |
| Type | grotesque body; vertical JP display | Source Serif 4 display + Nunito Sans body (row fonts), Noto Serif TC/JP for CJK display |

Own photos and copy only; no sunmark.co.jp or shinchosha.co.jp images, text, book covers or logo.

---

## 12. Home acceptance checklist

- [ ] First screen = diagonal-split / below-photo / info-bar: manuscript photo cut by a diagonal (58% → 46%), gradient ground right of the seam, white sheet straddling the seam with a U-window holding one galley; H1 `Genko Coach` + coach line below the band; stone info bar with `11 Jan – 2 Apr 2027`, `6 authors per window`, `Draft call · 30 min · free`, `Book a draft call →`. No text on any photo.
- [ ] KV 1–6 visible at 1440×900 and 1280×800 (U-window flat-top/round-bottom, sheet ratio 0.68, vertical pair crossing the window edges with gradient + ring stop, gradient band, tagline + hairline nav, ochre top rule).
- [ ] 390px: no vertical text, no absolute labels over text, pair shown as one horizontal line, info bar stacked, no horizontal overflow.
- [ ] Tab row appears 3× on home (Windows / Method / Notes active in turn); filled dark active tab; cards square with 28×4 ochre label bars; #windows row bleeds right with a cut 4th card at 1440.
- [ ] U-shape repeated in #coach (portrait) and #method (numeral outlines); hairline rows in bench, FAQ, footer.
- [ ] `sp-parallax` on hero manuscript (8%), hero window (4%), long-table band (10%) — check-parallax.mjs passes desktop + mobile; hero has 0 `.sp-reveal`; #method wipe line works; reveal ≤60% of blocks.
- [ ] Price table full width ≥782px, price column nowrap right, not clipped at 800/1280; stacked under 782px; 6 rows equal to §7.
- [ ] 12 image positions on home, 12 distinct files, STYLE-consistent, no letters/logos.
- [ ] ≥600 English words, ≥3 narrative paragraphs; no outcome claims; all numbers match §7.
- [ ] First-screen saturated ≤15% (target ≤8%); theme.json max size 4.5rem; Source Serif 4 + Nunito Sans (+ Noto Serif TC/JP subsets) loaded via fontFace, same in editor and front.
- [ ] Newsletter slot in #book on stone (dark tokens), not in first screen, no reveal; booking page has contact slot + mailto fallback (built in stage 2).
- [ ] `auto-gates.mjs` en `1 1` passes; `pattern_source.py` passes.
