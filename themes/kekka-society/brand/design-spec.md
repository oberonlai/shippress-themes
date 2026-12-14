# Design spec — Kekka Society (kekka-society, plan row b54-6)

Business theme (type `business`, category events-community, page_structure **audience-gateway**) for a professional association of revenue-operations managers — people who own the forecast, the pipeline rules and the CRM, and who today compare notes in private chats. Home = an association front door: who the society is for (gate), what it stands for (charter), how members take part (paths), where it meets (chapters), and **one** way in: "Apply to join". Five languages: en, zh-TW, ja, fr, de.

- Reference (primary): https://www.jira.or.jp/ — a professional association site: white header with flush utility cells (coral sign-in / navy join / grey MENU square), a blue skyline band with a circular award medallion on the left and a statement on the right, navy label tabs with a red diagonal notch sitting on white sheets, sheets floating on a pale blue-grey graph-paper/pie-chart patterned band, dashed news rows with chips, navy footer.
- Secondary: https://www.joinpavilion.com/ — operator community: "GTM is a grind … the right friends" lone-operator hero, "Leaders like you" five audience cards with 46px line icons, logo marquee, stair-stepped stat cards, section fade/rise on scroll.
- Imagery: **photo** (documentary, high-key, bright, desaturated slate). Real-photography STYLE string in §9. No illustration.
- Tokens: every number below comes from `brand/reference-tokens.md`, cited `tok(a)…tok(g)`. Screens cited by file name in `brand/ref/`. Photos and copy are our own; no reference images, text, award names or logo.

---

## 1. Signature techniques (3, all obvious at first glance)

### T1 — Charter seal on the seam (jira.or.jp first screen medallion)
- Reference: `jira-first.png` — a 312px circular medallion (tok(e)) sits over the left third of the 1440×370 skyline band, carrying the year in a bold numeral, a large title and ring-set small caps "Member of … Association"; the statement text sits to its right on the same band. It is the one round object on a page of flat rectangles — that contrast is the point.
- Ours (home hero, centred ON the diagonal seam between the two photos, upper half): **the Charter seal**, an inline SVG circle `clamp(200px, 19vw, 280px)` (280 at ≥1440, 240 at 1280).
  - Disc fill `#FFFFFF`; outer ring 2px `#043357`; inner ring 1px `#B4C3D0` inset 22px; between the rings, SVG `<textPath>` ring text in Source Sans 3 600, 13px, uppercase, letter-spacing .22em, `#043357`: "KEKKA SOCIETY · CHARTERED 2019 · REVENUE OPERATIONS ·" (text written in pattern markup through `_t()`, never CSS `content:`).
  - Centre: a 44px line icon (1.5px `#043357` stroke: a rising forecast line with three dots on a baseline), under it "2019" in Fraunces 500 44px `#043357`, under that "Charter No. 1" Source Sans 3 12px caps .12em `#5E6D76`.
  - Only the ring-text group rotates (see §11); disc, rings and centre stay still.
- Must NOT be softened: a real circle ≥200px, white disc with a navy ring on top of photographs, straddling the seam (the seam line visibly passes behind the seal centre ±20px), only round object in the first screen. Never a small badge in a corner, never a pale outline-only ghost.
- Inner pages: the same seal at 120px sits on the seam of every inner page head (T1 small, §5) — About, Member paths, Who joins, Chapters, Events, Membership & dues, Apply, Contact. The Apply band on home uses it at 160px; the Membership page shows it beside the dues table title; the footer shows a 72px one-colour white version.

### T2 — Navy notched label tab on white sheets floating over a forecast-grid ground (jira.or.jp patterned band)
- Reference: `jira-first.png` y 548–900, `scroll-jira-s1.png` — the page ground turns into a pale blue-grey band `#B4C3D0` with a faint graph-paper + pie-chart watermark (tok(f), ~20%); on it lie white sheets (radius 0, no shadow, tok(d)); a navy tab `#043357` (15px/500 white, padding 10px 20px, tok(b)) with a short red diagonal notch on its left edge sits on the sheet's top-left corner, overhanging the sheet edge.
- Ours (home: Charter statement block 2, Member paths block 4, Notes block 7; every inner section head):
  - **Forecast-grid ground**: full-bleed band `#B4C3D0` overlaid with (a) a CSS gradient grid — 1px lines `rgba(255,255,255,.32)` every 24px both axes, plus every 5th line `rgba(255,255,255,.5)`; (b) one inline SVG watermark, absolutely positioned at the band's right (right −40px, top 40px, width 46% of band, opacity .22, stroke `#FFFFFF` 1.5px): a forecast line chart (actual line solid, forecast dashed continuing, a shaded range) and a quarter-pie. Decorative only, `aria-hidden`, behind content, no text.
  - **Sheet**: white `#FFFFFF`, radius 0, 1px `#B4C3D0` border, padding 48px (tok(c) card 24px ×2 for sheet scale; 24px on ≤781px). Behind every sheet a **second sheet edge**: a flat offset `box-shadow: 12px 12px 0 0 rgba(255,255,255,.55)` (no blur — reads as a second page under the first; this is the only "shadow" in the theme).
  - **Label tab**: navy `#043357` block, white Source Sans 3 15px/1 weight 500 (tok(b)), letter-spacing .05em, padding 10px 20px 10px 28px, radius 0, sitting on the sheet's top edge at `top: -22px; left: -20px` (overhanging to the left like JIRA) on ≥782px; static and flush (no negative offset) on ≤781px. Its left 8px is the **coral notch**: a `#E65848` parallelogram (`clip-path: polygon(0 0, 100% 0, 40% 100%, 0 100%)`, empty pseudo-element `content:""` is fine) — the diagonal uses the hero seam angle (~20° from vertical). Tab text is block markup (editable).
- Must NOT be softened: the band really reads blue-grey (#B4C3D0, not #F2F6FA), the grid is visible at arm's length, the tab is solid navy with the coral notch, sheets are pure white with a visible second edge. The tab overhang is the JIRA gesture — keep it on desktop.
- Inner pages: About (history sheet + board sheet), Member paths (each path is a sheet), Chapters (chapter list sheet), Membership & dues (dues sheet), Events (meeting rows sheet) all sit on the forecast-grid ground with tabs. Contact / Newsletter use tabs on the pale `#F2F6FA` ground (no grid, quieter around forms).

### T3 — Role-gate cards with the seam-angle cut corner (joinpavilion.com "Leaders like you")
- Reference: `scroll-pavilion-s3.png` — a heading "Leaders like you" + one sentence, then a row of **five equal white cards** (≈234×280, 1px light border, radius ~10, tok(d)) each with a 46px line icon top-left and a bold two-line role name bottom-left (Sales Leaders, Marketing Leaders, …). It is the audience gate: pick your seat.
- Ours (home hero foot = `hero_footer: card-row`; plus the full "Who joins" inner page): **five role-gate cards** in one row across the container (1200px, gap 16px → ≈227px each), height 208px, white, 1px `#B4C3D0` border, radius 0 (JIRA flat, tok(d)), **top-right corner cut** by the hero seam angle: `clip-path: polygon(0 0, calc(100% - 22px) 0, 100% 60px, 100% 100%, 0 100%)`, with the cut edge drawn as a 1px `#B4C3D0` line (inner pseudo-element along the cut). Content:
  - top-left: 46px line icon (1.5px stroke `#043357`, tok(f) 46px), hand-drawn SVG in pattern: Forecast owners = line chart with dashed tail; Operations managers = three linked nodes; Enablement leads = open book with an arrow; RevOps analysts = table grid with magnifier; Newcomers = compass;
  - bottom-left: role name Fraunces 500 22px/1.2 `#043357` (two lines allowed), under it 14px/1.5 `#586266` one-line "start here" hint (e.g. "Start with the Forecast clinic");
  - bottom-right: 20px arrow `→` in `#33729F`.
  - Each card links to its anchor on `/who-joins/` (e.g. `/who-joins/#forecast-owners`).
  - Hover/focus: border `#043357`, translateY(−4px), `transition: transform 1s ease-out, border-color 1s ease-out` (tok(g) JIRA hover timing; never `transition: all`).
- Must NOT be softened: five cards (not three, not four), equal size, icon top-left + serif name bottom-left (Pavilion's exact arrangement), visibly cut corner on each, the row overlaps the bottom of the hero photographs by 64px on ≥1024px.
- Inner pages: Who joins (five full sections, each opened by its card at 1.25× scale), Member paths (four path cards with the same cut corner), Events (meeting cards), Membership & dues (four tier cards above the table). The cut corner also appears on every white sheet's top-right on inner pages at 22×60 (sheets on home keep square corners so the cards stay the special shape there).

(Support, not counted: header flush three-cell utility cluster from JIRA — §3 Header; JIRA dashed news rows with chips — Notes block; Pavilion stair-stepped stat cards — Numbers inside block 2; Pavilion giant cropped outline mark — the seal ring cropped at the right edge of the Apply band.)

---

## 2. Key visual concept

### (1) Reference first screen — concept, story, motion
**jira.or.jp**: under a white two-row header with flush coloured utility cells, a wide band of blue-toned city skyline (documentary photo, 3:1) carries a large circular medallion on its left third and a three-line statement on its right, plus a pill CTA under the statement; a three-dot pager under the band; immediately below, the page ground turns into a graph-paper/pie-chart patterned blue-grey band on which white sheets float, each opened by a navy label tab with a red notch. The story: *an association stands over the market it serves; the seal is the society's own mark of standing; members are listed, ranked, informed.* Motion: the whole page fades in (0.8s ease-in, tok(g)), cards answer hover slowly (1s ease-out), the band is a quiet slider.
**joinpavilion.com**: a lone operator at a wall of screens at night — "GTM is a grind … it requires toughness. And the right friends." — then "Leaders like you" five gate cards, a logo marquee, stair-stepped stat cards. The story: *the work is lonely; a community of peers who hold the same number is the answer.* Motion: rolling-word headline, continuous logo marquee, sections fade and rise as they enter.

### (2) Our transformation — revenue-operations managers' society
Same association front door, same image type (bright documentary photography), same "seal over the scene" composition, told as **lonely forecasting → a shared charter**. JIRA's skyline (the market) becomes the **left pane: a bright meeting-room whiteboard with a hand-drawn forecast curve — actuals solid, forecast dashed — and two or three people mid-discussion, one pointing at the gap**. JIRA's statement side becomes the **right pane: the printed society charter lying on a pale table — a few stapled pages, a fountain pen, a coffee cup, a second hand reaching to sign** (no legible text). The two panes meet on a diagonal seam (plan composition), so the picture literally says *from the whiteboard to the charter*. JIRA's medallion becomes **the Charter seal** standing on that seam. Pavilion's lone operator and "the right friends" become the society name **split over the seam — "Kekka" on the whiteboard side, "Society" on the charter side** — with one promise line. Pavilion's five audience cards become the **role-gate card row** at the foot of the hero (who are you? start here). JIRA's flush utility cells become the header's "Member sign-in" / **"Apply to join"** cells — the single way in. Motion: the two photo panes drift at parallax depth (§12), the seal's ring text turns slowly (one revolution / 60s), the cards are static in the hero (no reveal on hero) and answer hover with JIRA's slow 1s ease-out lift.

### (3) KV checklist (all implemented and visible in the first screen at 1280×800 and 390×844)

| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Skyline photo band (JIRA) / operator at a screen wall (Pavilion) | Left pane: high-key meeting-room whiteboard with a hand-drawn forecast curve (actual solid, forecast dashed), 2–3 people mid-discussion | Left of the diagonal seam, full hero height | `sp-parallax` `--sp-par: 6%` | hero-whiteboard.webp |
| 2 | Circular award medallion over the band (JIRA) | Charter seal (T1): white disc, navy ring, ring text, "2019" | Centred on the seam, upper half | ring text rotates 360° / 60s linear (CSS, off under reduced motion / `?sp-static`) | — (SVG) |
| 3 | Statement text to the right of the medallion (JIRA) | Right pane: printed charter pages on a pale table, pen, a hand about to sign | Right of the seam, full hero height | `sp-parallax` `--sp-par: 6%` | hero-charter.webp |
| 4 | "GTM is a grind." headline + one line (Pavilion) | "Kekka" / "Society" split over the seam on two white sheets, Fraunces 4.5rem, + promise line and "Find your path ↓" | Over the seam, middle | none (hero has no reveal) | — |
| 5 | "Leaders like you" five audience cards (Pavilion) | Role-gate card row (T3): Forecast owners · Operations managers · Enablement leads · RevOps analysts · Newcomers | Hero foot, overlapping photo bottom by 64px | static; hover lift 1s ease-out | — (SVG icons) |
| 6 | Flush coloured utility cells + grey MENU square (JIRA) | Header cells: "Member sign-in" (navy) stacked over "Apply to join" (coral) + grey MENU square on mobile | Header far right | hover 1s ease-out | — |

Every image in column "Image" is listed in §9.

---

## 3. First-screen composition

**hero_composition: diagonal-split · hero_text: split-over-seam · hero_footer: card-row · hero_fingerprint: diagonal-split/split-over-seam/card-row**

- **diagonal-split** — two photographs share one full-width band, divided by a diagonal seam; this is NOT a full-bleed photo with a headline on top.
  - Band: full viewport width, height `clamp(460px, 64vh, 560px)` on ≥1024px (560 at 1280×800 → 1440×900 also 560).
  - Left pane (hero-whiteboard): `clip-path: polygon(0 0, 60% 0, 44% 100%, 0 100%)`. Right pane (hero-charter): `clip-path: polygon(calc(60% + 8px) 0, 100% 0, 100% 100%, calc(44% + 8px) 100%)`. The 8px diagonal gap shows the white page ground → a crisp white seam line (≈20° from vertical: top x=60%, bottom x=44%).
  - Each pane is its own `sp-parallax` wrapper (`overflow: clip`, clip-path on the wrapper, the `img` inside is the moving layer, object-fit cover, focal point: left pane `object-position: 35% 50%` so the board + pointing hand stay left of the seam; right pane `object-position: 60% 55%` so the charter pages sit right of the seam).
  - No overlay tint, no gradient; photos are already high-key. Radius 0 (tok(e) band, no radius).
- **split-over-seam** — the society name is split by the seam:
  - Sheet A (left of seam): white `#FFFFFF`, padding 20px 32px 24px, no border. Contains the T2 label tab (navy, coral notch) "Revenue operations · since 2019" overhanging its top-left, then **"Kekka"** right-aligned. Position at 1280: top 236px from band top; right edge 24px left of the seam's x at that height (seam x at y=290 ≈ 54.8% → right edge ≈ 677px). Formula: `right: calc(100% - (60% - 16% * 0.52) + 24px)`.
  - Sheet B (right of seam), one display line lower: white, padding 20px 32px 28px. Contains **"Society"** left-aligned, under it the promise (Source Sans 3 17px/1.6 `#586266`, max-width 30ch): "Peers who run the same numbers, comparing forecasts openly under one charter." and a text link "Find your path ↓" (15px 600 `#33729F`, anchors to the card row). Position at 1280: top 318px, left edge 24px right of the seam at that height (≈ 52.8% + 24px ≈ 700px).
  - Name type: Fraunces, weight 500, `font-size: clamp(3rem, 5.6vw, 4.5rem)` (72px at 1280+), line-height 1.0, letter-spacing −.01em, `#043357`. "Kekka" and "Society" share the baseline grid (Sheet B is exactly one line-height + 10px lower) so the eye reads one name stepping down the diagonal.
  - The h1 is ONE element: `<h1><span class="kk-split-a">Kekka</span> <span class="kk-split-b">Society</span></h1>` laid out with CSS grid on ≥1024px; the white sheets are the spans' backgrounds (so screen readers read "Kekka Society"). Promise and link are below in Sheet B's own group.
  - Seal (T1) centred on the seam: centre at y = 22% of band (≈123px), x = seam x at that height (≈ 56.5%); size 240 at 1280, 280 at ≥1440. Seal bottom must clear Sheet A top by ≥16px.
- **card-row** — the five T3 role-gate cards: container 1200px centred, `margin-top: -64px` (overlapping the band's bottom 64px), z-index above the photos, height 208px. Above the row, left-aligned inside the container, nothing else (the row speaks for itself); the section heading "Who joins the society" lives on block 1's sr-only h2 for structure.
- **Header** (`nav: split`, one menu only, white, height 72px tok(c), 1px `#B4C3D0` bottom hairline):
  - left group links: Society · Member paths · Chapters ; centre: wordmark "Kekka Society" Fraunces 500 22px `#043357` with a 28px mini seal (ring only) to its left; right group links: Events · Notes ; links Source Sans 3 15px 500 `#586266`, current link `#043357` with 2px navy underline offset 6px.
  - flush to the right edge (JIRA utility cluster, tok(f)): a column of two stacked cells 168×36 each — top **"Member sign-in"** navy `#043357` white 13px 600 (links to `/contact/#members`), bottom **"Apply to join"** coral `#E65848` white 13px 700 (→ `/apply/`) — then nothing else on desktop. Radius 0, no gap, cells touch the header's top and bottom.
  - Language switcher: small outline pill "EN ▾" (JIRA "ENGLISH" pill, 1px `#586266`, radius 999px, 12px caps .1em, 96×28) left of the cells.
- Fits 1280×800: header 72 + band 560 + card overhang 144 (208 − 64) = **776** ≤ 800. At 1440×900 the row finishes at 776 with breathing room.
- **Mobile 390×844**: header 64 (wordmark left, "Apply" coral cell 96×64 + grey MENU square 64×64 `#B4C3D0` with navy 3-line icon + "Menu" 10px label, JIRA MENU cell); band height 300px with the same diagonal (clip-paths unchanged; images only, no text on photos); **no seal or text over the photos**. Below the band, a static row `grid-template-columns: 104px 1fr; gap 16px; padding 24px 20px 0`: seal 104px (ring text still in the SVG, does not overlap any other text), and the title column: label tab (static, no overhang) + "Kekka" / "Society" at 3rem/1.0, line 2 indented 32px, then promise 16px. The card row becomes a horizontal scroll-snap list (`overflow-x: auto; scroll-snap-type: x mandatory`), cards 200×184, gap 12px, first card aligned to 20px padding, ~1.8 cards visible as an affordance; no `sp-reveal` on these cards. No vertical text, no absolutely positioned labels anywhere at 390px.
- First-screen saturated pixels ≤ **12%** (cap min(30%, JIRA 18.4%) and quiet-palette 15%; photos graded desaturated slate; navy only in tab + seal ring + header cell; coral only in notch + Apply cell).
- Forbidden: full-bleed photo with overlaid headline + bottom info bar; centred giant type; table/form/search in the first screen; carousel/pager.

---

## 4. Home blocks (order fixed)

| # | Block (anchor) | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 0 | Header | split nav + utility cells | §3 | — | 5 links + 2 cells |
| 1 | Hero (`#top`) | concept, name, the gate | §3 diagonal-split / split-over-seam / card-row | hero-whiteboard, hero-charter | promise 13 words + 5 cards × (role + 6-word hint) |
| 2 | Charter statement (`#charter`) | why the society exists + what it promises | **Forecast-grid ground** (T2), section padding 120px; one large white sheet (container 1200) with tab "Our charter"; inside a grid `7fr 5fr` gap 64px: left = h2 "Forecasts are made in private. They should be compared in the open." (Fraunces 2.75rem) + 3 paragraphs; right = photo charter-table 4:5 (full sheet-column width, radius 0) with a caption line; under the grid, inside the same sheet, a hairline then **three charter articles** in 3 equal columns: "Article 1 — We compare methods, never customers." "Article 2 — Every forecast is shown with its error." "Article 3 — What is said in a circle stays in the circle." (Fraunces 20px title + 15px 2-line note) | charter-table | 3 paragraphs (≈190 words) + 3 articles |
| 3 | The society in four numbers (`#numbers`) | scale, without claims | pale ground `#F2F6FA`; h2 left; **Pavilion stair-step**: 4 white cards (radius 0, 1px `#B4C3D0`, padding 24px) in 4 columns, each 40px lower than the previous going right→left (rightmost highest, as `scroll-pavilion-s4.png`): numeral Fraunces 4.25rem/1 `#043357` with `sp-count`, label 18px/500 navy, 2-line note 15px. "11 chapters" · "640 members" · "12 forecast clinics a year" · "1 charter, 3 articles" | — | 4 × 25 words |
| 4 | Member paths (`#paths`) | how members take part (4 paths) | **Forecast-grid ground** (T2) again; tab "Member paths"; four **stacked sheets** in a 2×2 grid (gap 48px; the right column shifted down 96px — stacked, not a flat grid); each sheet: photo 3:2 on top (inside 24px padding), path number "01" Source Sans 3 13px caps .2em `#5E6D76`, title Fraunces 1.75rem, 45-word text, meta row "Monthly · 90 min · in chapter" 14px with dashed top rule, "How it works ▸" outline pill (JIRA "details" pill, 1px `#043357`, 999px, 15px, 40px tall) → `/member-paths/#…`. Second-sheet edge visible behind each. | path-circle, path-clinic, path-course, path-mentoring | 4 × 45 words |
| 5 | Chapters & next meetings (`#chapters`) | where we meet | white ground; **sp-marquee** strip of the 11 chapter cities full-bleed (Fraunces 2rem `#043357`, separated by an 8px `#B4C3D0` dot, 1px `#B4C3D0` rule above and below, height 88px); below, container grid `7fr 5fr` gap 56px: left = tab "Next meetings" on a white sheet with **3 JIRA-style meeting rows** separated by 1px dashed `#586266` rules: coral-deep "NEW" chip (first row only) + title Fraunces 1.25rem + meta lines `Date:` / `Format:` / `Venue:` (label 15px `#5E6D76` width 80px, value 16px) + "Details ▸" outline pill centred; right = photo event-chapter 4:5 | event-chapter | 3 meetings + 40-word intro |
| 6 | Members' notes (`#voices`) | 3 member stories (no outcome claims) | pale ground `#F2F6FA`; h2 + 1 line; 3 columns: photo 4:5 on top, then a quote in Fraunces italic 1.25rem/1.45 navy (≈35 words), name 15px 600 + role/chapter 14px `#5E6D76`; each column card has the T3 cut corner at 22×60 on its photo top-right | voice-forecast, voice-ops, voice-analyst | 3 × 45 words |
| 7 | Membership & dues (`#dues`) | fees, transparent | white ground; tab "Membership & dues"; full-width dues **table** (no reveal): tier / what's included / price (nowrap, right) — 6 rows from §10; under it "Paid yearly. Team seats can be moved between colleagues once a quarter." 14px | — | 6 rows + 30 words |
| 8 | Apply (`#apply`) — the single CTA band | one way in | full-bleed `sp-parallax` cover, min-height 70vh (64vh mobile), background apply-hall, overlay `#043357` at 16%; foreground white sheet (container left, 520px, padding 48px, T2 tab "Apply") with h2 "Apply once. We read every application." (Fraunces 2.75rem), 2 sentences (who reads, how long: 10 working days), the 4 application steps as one compact inline list "1 Write · 2 Read · 3 Call · 4 First circle" (dots, single line, wraps on mobile), and **one** coral button "Apply to join" (`#E65848`, white 19px 600, radius 0, 56px tall, 1s ease-out hover to `#C93F31`). At the band's right edge a giant 1px white outline seal ring (520px) cropped by the edge (Pavilion cropped outline mark, tok(f)), `aria-hidden`, in the static layer. | apply-hall | 45 words |
| 9 | Notes & the monthly letter (`#notes`) | journal + newsletter | **Forecast-grid ground** (T2); grid `8fr 4fr` gap 32px; left sheet tab "Notes" with **3 latest posts** in JIRA TOPICS rows (date `2026.11.28` 16px `#586266` + sky-deep category chip `#33729F` white 12px pill + title Fraunces 1.25rem + 2-line excerpt; 1px dashed rules) — core/query, 3 posts, featured images hidden here; right sheet tab "The Monthly Reconcile" with 40 words + **newsletter `shippress_form_slot`** (§14) | — | 3 post rows + 40 words |
| 10 | Footer | address, hours, legal, subscribe line | navy `#043357` full band (JIRA footer, `scroll-jira-s3.png`): left white seal 72px + wordmark + address; middle hours + email; right: footer link list + small newsletter slot (dark tokens §14); far right a grey `#B4C3D0` "Page top ▲" square cell 72×64 (JIRA Page Top) | — | — |

Home image positions: 2 (hero) + 1 (charter) + 4 (paths) + 1 (chapters) + 3 (voices) + 1 (apply) = **12** (≥8). No photo repeats on home.
Home copy ≥ 520 English words; narrative paragraphs: 3 in Charter + 4 path texts + 3 quotes (≥3 narrative paragraphs ✓).
The CTA wording "Apply to join" appears: header cell, Apply band (block 8), end of dues block as a text link "Apply to join →", footer link — all to `/apply/`. No other primary CTA wording on home.

### Comparison with recent themes

| Theme | Home order |
|---|---|
| Mihon Studio | hero grid → tape lines → case wall → word wall → rehearsal band → method → tape lines → fees → commission → notes+letter |
| Shitagaki Desk | photo strip hero → letter → returns band (ruled rows) → marked drafts tiles → week (4 columns) → fees ledger → FAQ → newsletter |
| Tsuzuri Partners | memo-card hero → inbox (6/6) → letter-cycle method → proof frames → parallax band → fees → notes ledger |
| Mondou Academy | film-still hero + booking bar → guesswork brief → seat wall → three full-viewport lab banners → parallax band → outcomes rows → mentors → fees table |
| **Kekka Society** | **diagonal-split hero with seal + split name + role-gate card row → charter sheet on forecast-grid → stair-step numbers → stacked path sheets on forecast-grid → chapter marquee + meeting rows → members' notes → dues table → single parallax apply band → notes rows + monthly letter on forecast-grid** |

Why it differs: none of the four opens on two photographs meeting on a diagonal with a round seal on the seam and an audience card row overhanging it; none uses a patterned graph-paper ground with tabbed white sheets (theirs are white/ink pages with hairlines, tape, memo cards or film stills); none has an audience gate at all (all are single-offer pages); our dues table comes after people and places (association logic: who → why → how → where → cost → in), and the only CTA band is the apply band near the end, not a booking bar at the top. The marquee carries place names, not words or photos.

---

## 5. Inner pages (≥8; signature continuation marked)

Every inner page head (T1 small): a 360px-tall diagonal-split band (two photos, same seam angle; on pages with one photo, the right pane is the forecast-grid ground instead) + the 120px seal on the seam + the page title on a white sheet with T2 tab right of the seam (Fraunces `clamp(2.5rem, 4.5vw, 3.5rem)`). Mobile: band 200px, seal + title below in flow (as hero mobile).

| Page (slug) | Content | T1 seal | T2 tab/sheets/grid | T3 cut cards | Photo(s) |
|---|---|---|---|---|---|
| About the society (`about`) | 2019 founding story (eight managers from a private chat group), the charter in full (3 articles + 6 working rules), the board (4 people with role and chapter, text-only rows — no portrait grid), "A society's day" (daily routine of the office: 09:30 inbox of applications, 11:00 clinic prep, 14:00 chapter host calls, 16:00 notes edit), governance & dues use | ✓ | ✓ grid ground, 3 sheets | cut corner on sheets | about-archive, charter-table |
| Who joins (`who-joins`) — **audience gateway** | 5 role sections (anchors #forecast-owners #operations-managers #enablement-leads #revops-analysts #newcomers), each opened by its gate card at 1.25×, then "What you bring / What you'll find / Start here" (3 short columns), and a "Start here" link to the right path | ✓ | ✓ tabs | ✓ the 5 gate cards (row at top + per section) | gate-newcomer |
| Member paths (`member-paths`) | 4 paths in depth: Chapter circle, Forecast clinic, Charter course, Peer mentoring — format, cadence, size, what to prepare, who hosts | ✓ | ✓ stacked sheets on grid | ✓ path cards | path-circle, path-clinic, path-course, path-mentoring |
| Chapters (`chapters`) | 11 chapters table (city / host / meets / language) + "start a chapter" conditions (8 members, one host, 6 meetings a year) | ✓ | ✓ sheet on grid | — | chapters-wall |
| Events & congress (`events`) | next 6 meetings (JIRA meeting rows with chips), the annual Reconcile Congress (date, venue, programme outline, pass price), clinic calendar | ✓ | ✓ tabbed sheets | ✓ meeting cards | events-congress |
| Membership & dues (`membership`) | 4 tier cards + full dues table (same 6 prices), what members receive, payment, moving team seats, leaving | ✓ seal beside table title | ✓ | ✓ tier cards | dues-desk |
| Apply (`apply`) — enquiry page | the 4 application steps (horizontal, 4 columns, not a vertical timeline), what to write (role, team size, one forecast question), **form slot** (§14) + mailto fallback, reading time 10 working days | ✓ | ✓ sheet on pale ground | — | apply-letter |
| Notes (`notes`, posts page, empty content) + article + category + tag | 5 posts: "Showing the error next to the forecast", "What a chapter circle is not", "Commit, best case, pipeline: one vocabulary", "Running a clinic in two languages", "Notes from the 2026 Reconcile Congress" | ✓ (archive head) | ✓ JIRA dashed rows | — | post featured: charter-table, path-clinic, hero-whiteboard, path-course, events-congress |
| Contact (`contact`) | form slot + mailto fallback, office address, hours, member sign-in help (#members), press | ✓ | ✓ tab on pale ground | — | about-archive |
| Newsletter (`newsletter`) — "The Monthly Reconcile" | standalone subscribe page: what's in it (one letter a month: a clinic write-up, a chapter report, three reading notes), sample contents list, **newsletter slot** | ✓ | ✓ tab on pale ground | — | charter-table |
| Code of conduct, Privacy, Thanks | plain legal text, no reveal; Thanks = "Your application is on the reading table" + next steps | small ✓ | tab only | — | — |

T1 + T2 + T3 continue on ≥4 inner pages (About, Who joins, Member paths, Events, Membership, Chapters).
Standard page mapping (repo contract): home, about, news→`notes`, article→a post, category, tag, newsletter→`newsletter` (standalone page), contact→`contact`.

---

## 6. Colour (from tok(a); reference hexes, ±0 unless stated)

| Role | Hex | Share (home first screen / page) | Source |
|---|---|---|---|
| Ground pale blue-grey | #F2F6FA | ~10% / 28% | tok(a) ground |
| Surface white (header, sheets, cards) | #FFFFFF | ~38% / 35% | tok(a) surface |
| Forecast-grid band | #B4C3D0 | 0% / 18% (blocks 2, 4, 9) | tok(a) pattern band (more area than JIRA's 4% — it is T2) |
| Deep navy (tabs, seal ring, display type, footer, sign-in cell) | #043357 | ~3% / 8% | tok(a) deep navy |
| Slate (icons' secondary strokes, meta labels, plan hex) | #5E6D76 | <1% / 2% | design-plan hex (slate family); 5.35:1 on white |
| Body text | #586266 | text | tok(a) body |
| Coral (Apply cell, Apply button, tab notch) | #E65848 | ≤0.6% / ≤1% | tok(a) accent coral — used only on large text (≥19px 600) or no text |
| Coral-deep (NEW chip fill, error text, hover of Apply) | #C93F31 | <0.2% | coral −8% lightness for 4.95:1 with white on 12px chips (accessibility; the only deviation beyond ±5%) |
| Sky (decorative only: link underline on hover, seal centre icon dots) | #579CD1 | ≤1% | tok(a) accent sky — never used for text (2.97:1 on white) |
| Sky-deep (links, category chips, "Find your path") | #33729F | ≤1% | sky −11% lightness for 5.19:1 (AA text); same hue |
| Photos | desaturated slate grade | ~45% first screen | tok(e) (ours high-key instead of JIRA's blue skyline) |

- First-screen saturated pixels (S>0.5, V>0.3) ≤ **12%** — `scripts/check-first-screen.py`. Navy #043357 counts as saturated: keep it to tab + seal ring + display name + sign-in cell (≈4%).
- No beige/cream anywhere. Ground is cool blue-grey.
- theme.json palette slugs: `base` #FFFFFF, `ground` #F2F6FA, `grid` #B4C3D0, `navy` #043357, `slate` #5E6D76, `ink` #586266, `coral` #E65848, `coral-deep` #C93F31, `sky` #579CD1, `sky-deep` #33729F, `line` #D5DEE6 (hairlines on white).
- Headings navy `#043357`; body `#586266`; links `#33729F` underline 1px offset 3px.

## 7. Type (font_direction: **serif**)

- Latin display / headings / quotes / numerals: **Fraunces** (variable, opsz 9–144, weights 400–600, roman + italic; use `font-variation-settings: "opsz" 96, "SOFT" 0, "WONK" 0` for display, opsz 24 for h3). Replaces the reference's M PLUS / Poppins display.
- Latin body / UI / labels / tabs: **Source Sans 3** 400/500/600/700 (reference body M PLUS 1p is a humanist gothic — Source Sans 3 is the Latin equivalent).
- zh-TW display: `"Fraunces", "Noto Serif TC", serif` (Noto Serif TC 500 subset bundled, Ming serif). zh-TW body: `"Source Sans 3", "PingFang TC", "Microsoft JhengHei", "Noto Sans TC", sans-serif` (system; must NOT include bundled Noto Serif TC or any ja font — repo gate).
- ja display: `"Fraunces", "Noto Serif JP", serif` (Noto Serif JP 500 subset bundled, Mincho serif). ja body: `"Source Sans 3", "Hiragino Sans", "Yu Gothic", "Noto Sans JP", sans-serif`.
- Load everything with theme.json `fontFamilies` + `fontFace` (woff2 in assets/fonts; each file listed in theme-meta.json `fonts[].files` with OFL licence file; family names in readme.txt). Editor = front end. style.css uses `:lang()` → copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and require it. CJK subsets: use the Hokuto/Hada replacement method (the zh subset script is known broken), include every glyph used in zh-TW/ja demo content, nav, i18n strings and seal text.
- zh/ja display ≈ 0.75× Latin size, body line-height 1.85, letter-spacing .05em (tok(b) JIRA .05em fits CJK); fr/de `hyphens: auto` on body; long German role names on cards may wrap to 3 lines (card height stays 208, name 20px in de).

| Token | Size / LH / weight | Source |
|---|---|---|
| display-xl (hero "Kekka"/"Society") | clamp(3rem, 5.6vw, 4.5rem) / 1.0 / 500, −.01em | tok(b) Pavilion h1 73.6/1.0 |
| display-l (inner page titles, numbers) | clamp(2.5rem, 4.5vw, 3.5rem) / 1.05 / 500 | tok(b) Pavilion h2 60/1.1 scaled |
| numeral (stat cards) | 4.25rem / 1 / 500 | Pavilion stat numerals (`scroll-pavilion-s4.png`) |
| h2 (section titles) | clamp(2rem, 3.4vw, 2.75rem) / 1.15 / 500 | tok(b) h2 60/1.1 → quieter |
| h3 (card / path titles) | 1.75rem / 1.25 / 500 | — |
| card-title (gate cards, meeting titles) | 1.375rem / 1.2 / 500 (meeting 1.25rem) | tok(b) h3 18/27 ×1.2 for serif |
| tab label | 0.9375rem (15px) / 1 / 500, +.05em | tok(b) tab 15/500 |
| body | 1rem (16px) / 1.75 / 400, +.02em | tok(b) 16/28, letter-spacing reduced for Latin |
| lead / promise | 1.0625rem / 1.6 / 400 | — |
| meta / caption | 0.875rem / 1.5 / 400 | — |
| micro caps (path numbers, seal centre) | 0.8125rem / 1.4 / 600, +.2em uppercase | tok(b) header utility 12px |
| utility cell | 0.8125rem / 1 / 600–700 | tok(b) header utility 12px |
| button | 1.1875rem / 1 / 600 (Apply) · 0.9375rem / 1 / 500 (pills) | tok(b) Pavilion buttons 18/600 |
Max font size in theme.json: 4.5rem (≥4.25rem ✓).

## 8. Spacing, shape, decoration (tok(c), tok(d), tok(f))
- Header 72px (64 mobile) — JIRA 72 (its 50px nav row is folded into the split nav, tok(c)). Container 1200px (JIRA x 120–1320 at 1440), side padding 40px (20px mobile). Section padding `clamp(72px, 9vw, 120px)` (Pavilion ~120, tok(c)); gaps inside sections 48px (JIRA section gap). Card/sheet inner padding 24px (cards) / 48px (sheets).
- Radius 0 on tabs, cells, cards, sheets, photos, Apply button; 999px only on outline pills (Details ▸, How it works ▸, language pill) and category chips (tok(d)). Hairlines 1px `#B4C3D0` (on white) / `#D5DEE6` (rules inside sheets). Dashed 1px `#586266` between meeting and post rows (tok(d)). No soft shadows; the only offset is the flat 12px second-sheet edge (T2).
- Tab: 15px/500 white on navy, padding 10px 20px 10px 28px, coral 8px notch, overhang −22px top / −20px left (desktop).
- NEW chip: 40×20, `#C93F31` fill, white 12px 700 caps (tok(f) 40×20). Category chip: `#33729F` fill, white 12px 500, radius 999px, padding 2px 12px.
- Outline pill (JIRA "details ▸"): 1px `#043357`, radius 999px, height 40, padding 0 28px, 15px/500 navy, a 6px solid triangle ▸ before the label (inline SVG in markup); hover fill `#043357` text white, 1s ease-out.
- Seal: §1 T1. Mini seal 28px (header), 72px white (footer), 120px (inner heads), 160px (not used on home besides hero; apply band uses the 520px cropped outline ring).
- Forecast-grid watermark: §1 T2.
- Cut corner: 22×60 at the seam angle (T3).
- Hover: `transition: transform 1s ease-out, background-color 1s ease-out, border-color 1s ease-out, color 1s ease-out` (tok(g) JIRA `all 1s ease-out`, but listed properties — `transition: all` is banned).

---

## 9. Images (18 files, STYLE shared)

STYLE: `documentary photograph, high-key bright daylight, cool desaturated slate-blue grade, soft natural window light, white and pale grey interiors, modern international office and meeting spaces, diverse adults in plain business-casual clothes, natural unposed moments, shallow depth of field, real paper, whiteboard and pen textures, no legible text or numbers, no logos, no brands, no screens with readable content`

Imagery: photo (from stage-a IMAGERY). Every image generated with `IMAGE_STYLE="<STYLE>" scripts/grok-image.sh out.webp "<subject>"`, one at a time; read each; regenerate on any legible text, logo, broken face or hands, or a warm/beige grade.

| # | File | Subject / composition | Used on (page → block) | Home |
|---|---|---|---|---|
| 1 | hero-whiteboard.webp | bright meeting room, large whiteboard with a hand-drawn line chart — solid line then a dashed forecast continuation and a shaded band (no numbers/letters); two or three people standing, one pointing at the gap; subjects in the LEFT 55% of frame, 16:9, 2000px | Home → hero left pane; Notes post 3 featured | ✓ |
| 2 | hero-charter.webp | printed stapled pages (illegible) on a pale table, fountain pen, coffee cup, one hand holding the pen about to sign, a second hand resting on the pages; subjects in the RIGHT 55% of frame, 16:9 | Home → hero right pane | ✓ |
| 3 | charter-table.webp | four people around a white table reading the same printed pages, seen at a slight high angle, 4:5 | Home → Charter sheet; About → charter section; Newsletter → head; Notes post 1 featured | ✓ |
| 4 | path-circle.webp | chapter circle: 7 people seated in a loose circle with notebooks, laptops closed, evening daylight, 3:2 | Home → Paths sheet 01; Member paths → 01 | ✓ |
| 5 | path-clinic.webp | two people side by side over a printed spreadsheet with a pencil and ruler, one annotating, 3:2 | Home → Paths sheet 02; Member paths → 02; Notes post 2 featured | ✓ |
| 6 | path-course.webp | small seminar room, a facilitator at a whiteboard grid of sticky notes (blank), five participants seen from behind, 3:2 | Home → Paths sheet 03; Member paths → 03; Notes post 4 featured | ✓ |
| 7 | path-mentoring.webp | two colleagues walking and talking along a bright corridor with coffee cups, 3:2 | Home → Paths sheet 04; Member paths → 04 | ✓ |
| 8 | event-chapter.webp | rented meeting room set up for a chapter evening: chairs in rows, a pale flip chart, name badges (blank) on a side table, 4:5 | Home → Chapters & meetings | ✓ |
| 9 | voice-forecast.webp | a woman at a window desk reviewing printed charts, side view, 4:5 | Home → Members' notes 1 | ✓ |
| 10 | voice-ops.webp | a man at a standing desk with a marked printed pipeline sheet, three-quarter back view, 4:5 | Home → Members' notes 2 | ✓ |
| 11 | voice-analyst.webp | a younger analyst with a notebook in a quiet library-like workspace, side view, 4:5 | Home → Members' notes 3 | ✓ |
| 12 | apply-hall.webp | high-key congress hall seen from the back: rows of pale chairs, a few attendees taking seats, big windows, 16:9, wide, 2000px | Home → Apply band (parallax) | ✓ |
| 13 | about-archive.webp | a shelf of pale grey binders and boxed archives in a bright office, nobody, 3:2 | About → head; Contact → side | |
| 14 | gate-newcomer.webp | a newcomer being welcomed at a meeting-room door, handshake, soft focus background, 3:2 | Who joins → head | |
| 15 | chapters-wall.webp | a pale world map pinned on a wall with small paper flags (no labels), 3:2 | Chapters → head | |
| 16 | events-congress.webp | registration table with blank lanyards and badges in rows, 3:2 | Events → head; Notes post 5 featured | |
| 17 | dues-desk.webp | top-down: blank membership cards, an envelope, a pen and a folded receipt (no text), 3:2 | Membership & dues → head | |
| 18 | apply-letter.webp | a person writing a letter by hand at a bright desk, hands and paper only, 3:2 | Apply → head | |

**Final set = 18 files.** Contact page re-uses about-archive (side photo), Newsletter page re-uses charter-table (head) — different pages, never twice on one page. All webp ≤300 KB, ≤2000px, no cut-outs. Same image never twice on one page. Home uses 12 (#1–#12).

---

## 10. Fixed facts (identical everywhere, all five languages)
- Brand: **Kekka Society** — a professional association for revenue-operations managers. ("Kekka" = result.) Chartered **2019** by eight managers who met in a private chat group.
- Office: 18 Weaver's Row, 2nd floor, 9000 Ghent (fictional address). Email `hello@kekka-society.example`. Office hours **Tue–Thu 10:00–16:00 CET**; applications answered within **10 working days**; general mail within 2 working days.
- Members: **640**; chapters: **11** — Ghent, Amsterdam, Berlin, Lyon, Zurich, London, Dublin, Toronto, Singapore, Taipei, Tokyo. Forecast clinics: **12 a year** (monthly, online, 90 min). Annual **Reconcile Congress**: 15–16 October 2027, Ghent, 280 seats.
- Charter: 3 articles (Compare methods, never customers · Show every forecast with its error · What is said in a circle stays in the circle) + 6 working rules (About page).
- People (8, fictional): Ines Varga (chair, founder, Ghent); Daniel Okafor (secretary, London); Mei-Lin Ho (clinic lead, Taipei); Lukas Brenner (treasurer, Berlin); Amara Nwosu (Charter course tutor, Toronto); Sofia Castellano (chapter coordinator, Lyon); Kenji Arai (Tokyo chapter host); Priya Raman (membership officer, reads every application, Singapore).
- Roles (gate, 5): Forecast owners · Operations managers · Enablement leads · RevOps analysts · Newcomers (under 2 years in role).
- Member paths (4): 01 Chapter circle (monthly, 90 min, 6–12 people, in person) · 02 Forecast clinic (monthly, online, 90 min, one member's forecast reviewed with its error) · 03 Charter course (6 evening sessions, twice a year, 16 seats) · 04 Peer mentoring (6 months, one pair, one call every 3 weeks).
- Application process (4): 1 Write (role, team size, one forecast question) → 2 Read (Priya Raman reads every application, 10 working days) → 3 Call (20 minutes with a chapter host) → 4 First circle.
- Dues (6, EUR, VAT included): Newcomer membership €120 / year · Member €340 / year · Senior member (10+ years, mentors) €520 / year · Team membership, 5 seats €1,450 / year · Charter course (6 sessions, members) €390 · Reconcile Congress pass €290.
- Member stories (3, no outcome claims): Hanna Lindqvist (forecast owner, Amsterdam chapter) — "started showing the error band next to every forecast"; Marcus Adeyemi (operations manager, London) — "rewrote stage definitions with two peers from the clinic"; Yu-Ting Chen (RevOps analyst, Taipei) — "found a mentor who had made the same CRM migration".
- Next meetings on home (3): 14 Jan 2027 Ghent chapter circle "Commit vs. best case" (in person, Weaver's Row) · 21 Jan 2027 Forecast clinic (online) · 4 Feb 2027 Taipei chapter circle "Pipeline hygiene after a reorg" (in person).
- Languages of the society: EN (working), chapters run in local language.

## 11. Scroll motion (sp-scroll, 3 effects + parallax §12)

| Effect | Where | Reference trigger / time / easing | Our setting |
|---|---|---|---|
| `sp-reveal sp-reveal--up` + `sp-stagger` on parents | Charter sheet (whole sheet) and its 3 articles (parent `sp-stagger`); numbers cards (parent `sp-stagger`); path sheets (parent `sp-stagger`); meeting rows sheet; 3 voice columns (parent `sp-stagger`); notes sheet (left only) | joinpavilion.com section fade/rise on scroll, ~0.6s, ~24px, ease-out (tok(g)) | `--sp-dist: 24px`, `--sp-dur: .7s`, default `cubic-bezier(.23,1,.32,1)`; stagger .12s |
| `sp-count` | the 4 numerals in block 3 ("11", "640", "12", "1"/"3") | ours (Pavilion stat cards are static) — enter viewport, 1.2s easeOutCubic | default |
| `sp-marquee` | Chapter cities strip (block 5) | joinpavilion.com logo marquee, continuous CSS linear loop | `--sp-marquee-dur: 48s` linear; duplicate group `aria-hidden="true"`; children no reveal; paused under reduced motion / `?sp-static` |
| (CSS, not scroll) seal ring rotation | hero seal ring-text group | ours, inspired by JIRA medallion as the moving focal object | `animation: kk-turn 60s linear infinite`; disabled by `@media (prefers-reduced-motion: reduce)`, `html.sp-no-motion`, and in the editor |
| (CSS hover) | gate cards, pills, Apply button, utility cells | jira.or.jp hover `transition: all 1s ease-out` | listed properties, 1s ease-out |

No reveal on: hero (band, seal, sheets, card row), header, dues table, forms and their parents (Notes right sheet, footer), legal pages, tabs alone. Reveal count ≤ 60% of home blocks. Not used: JIRA page fade-in on load, Pavilion rolling words (custom animation not allowed).

## 12. Parallax (required)
- **Primary — Home block 8 Apply band** (`#apply`): core/cover full width, min-height 70vh desktop / 64vh mobile, class `sp-parallax`, background **apply-hall.webp**, overlay `#043357` 16%. Foreground (static, not in the moving layer): white sheet with tab, h2, steps line, coral "Apply to join". `--sp-par: 10%` desktop, `--sp-par: 6%` at ≤781px (kept on mobile).
- **Secondary — Hero panes**: each pane wrapper (`.kk-pane--a`, `.kk-pane--b`) has `sp-parallax`, its `img` is the layer, `--sp-par: 6%` (4% ≤781px). Sheets, seal and cards are outside the panes (never inside the moving layer). The clip-path lives on the pane wrapper (not an `sp-reveal` element, so the "no clip-path on observed element" rule is untouched).
- Inner: About head left pane `sp-parallax --sp-par: 8%`.
- Reference counterpart: JIRA's skyline band behaves as a fixed-depth backdrop behind the medallion (slider), Pavilion's hero video drifts behind the lone operator — ours translates both into depth on scroll.
- `check-parallax.mjs` must show ≥6px delta desktop and mobile on the Apply band, 0 under reduced motion.

## 13. Responsive
- 390px first screen: §3 mobile — photos only in the 300px diagonal band, seal + title + promise in flow below, card row horizontal scroll-snap; no vertical text, no absolutely positioned labels, no text over text; tabs static (no overhang).
- 782–1023px: mobile flow (band 420px + in-flow seal 140px / title row, no text over photos); card row as a 3 + 2 wrapping grid (no scroll). ≥1024px: full desktop composition.
- Dues table ≥782px: full container width (1200), 3 columns (tier 28% / included auto / price 150px `white-space: nowrap; text-align: right`), Fraunces 1.25rem price, never cut at 800 or 1280. ≤781px: each row stacks (tier + price on one flex row space-between, included below), table header hidden visually.
- Chapters table (inner) and any other table stack on mobile the same way.
- Path sheets: 2 columns with right column offset 96px at ≥1024px; 1 column, no offset, ≤1023px. Numbers stair-step: offsets only ≥1024px; 2×2 grid on tablet; 1 column on mobile.
- Charter sheet grid → 1 column ≤1023px (photo after paragraphs). Apply sheet full width minus 20px margins on mobile; cropped outline ring hidden ≤781px.
- No horizontal overflow at 390 and 1280 (marquee track inside `overflow: hidden` full-bleed wrapper; tab overhang disabled ≤781px).

## 14. Forms (form contract v1 — `steps/form-contract-v1` exists)
- Copy `pipeline/assets/forms/shippress-forms.php` → `inc/shippress-forms.php`, its CSS and editor JS → `assets/` unchanged; `require_once` in functions.php. Dynamic `shippress/form` block only; no import-time plugin detection, no fake forms, no mail/subscribe backend, no plugin dependency. Pass `wp_slash()` when importing serialized blocks.
- **Contact page** (`contact`): right sheet, after "Office hours" and "What to include": `shippress_form_slot( kind=contact, fallback=<ob_start buffered mailto button> )`. Fallback = outline-pill-styled `wp-element-button` "Email the society" → `mailto:hello@kekka-society.example?subject=<forms_mail_subject>`; label via `_t('contact_email')`. With CF7/WPForms the plugin form renders (expected fields: name, email, organisation, role select, message, consent checkbox). Never links to `/contact/` itself.
- **Apply page** (`apply`, the enquiry/application page): same contact slot, fallback = coral "Apply by email" button → `mailto:hello@kekka-society.example?subject=<apply subject key>` with the 3 things to write listed above it. No other booking pages.
- **Newsletter page** (`newsletter`, standalone, NOT aliased to the posts page): "The Monthly Reconcile" intro + `shippress_form_slot( kind=newsletter, email=hello@kekka-society.example, label=forms_email, submit=forms_subscribe, notice=forms_mail_notice, subject=forms_mail_subject )` inside a white sheet with tab.
- **Home block 9** (right sheet "The Monthly Reconcile") and **footer** (navy, small line): same newsletter slot. Never in the first screen; no `sp-reveal` on any form or its parent.
- Priority: MailPoet (explicit ID) → MC4WP → CF7/WPForms only with an explicit newsletter form ID via `shippress_form_id`. Without plugins: visible required `type=email` field (autocomplete=email) + submit, native mailto POST; notice always visible: "Opens your email app. Send the request to subscribe; you are not subscribed yet."
- Fields styled consistently for CF7, WPForms, MailPoet, MC4WP (Jetpack too): input, textarea, select, checkbox/radio, label, submit, focus, error/success — scoped classes only, no global form selectors.
- Tokens (light: white sheet / pale ground): `--sp-form-accent: #043357; --sp-form-on-accent: #FFFFFF; --sp-form-radius: 0; --sp-form-focus: #33729F` (2px outline, offset 2px); `--sp-form-surface: #FFFFFF; --sp-form-text: #586266`; input border 1px `#B4C3D0`, height 48px, label 14px 600 navy. Submit = navy filled, 15px 600, 48px, radius 0 (the coral is reserved for Apply). Error: `#C93F31` text + 2px left rule; success: navy text + 1px `#B4C3D0` rule.
- Dark (footer `#043357`): `--sp-form-surface: transparent; --sp-form-text: #FFFFFF; --sp-form-accent: #FFFFFF; --sp-form-on-accent: #043357; --sp-form-focus: #F2F6FA`; border rgba(255,255,255,.45); error text `#FFB3AA`; success white.
- i18n (five languages, localised not literal): semantic keys `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email`, plus `apply_email`, `apply_mail_subject` — added to `inc/i18n/en.php` first, translated in zh-TW, ja, fr, de; extract with `L10N_SEMANTIC=1`. Five-language `form-runtime-check.php` and `repo-gates.sh forms` must pass; check fallback button, subject and notice in every locale.

## 15. Similarity table (target 80%)

| Dimension | Reference (jira.or.jp / joinpavilion.com) | Kekka Society |
|---|---|---|
| Ground / surface | #F2F6FA / #FFFFFF | #F2F6FA / #FFFFFF |
| Deep colour | navy #043357 (tabs, join cell, headings, footer) | #043357 same roles |
| Pattern band | #B4C3D0 + graph-paper/pie watermark ~20% | #B4C3D0 + 24px grid + forecast/pie SVG watermark at 22% |
| Accents | coral #E65848 <1%, sky #579CD1 ~1% | coral #E65848 ≤1% (+ #C93F31 small text), sky #579CD1 / #33729F ≤1% |
| Body text | #586266, 16/28, .05em | #586266, 16/28, .02em (Latin) / .05em CJK |
| First-screen saturation | 18.4% (JIRA), 26.7% (Pavilion) | ≤12% |
| Header | 72 + 50 nav row, flush utility cells, grey MENU square, ENGLISH pill | 72 split nav, flush stacked cells (navy/coral), lang pill, grey MENU square on mobile |
| Hero image | skyline photo band 3:1, no radius | two photos on a diagonal, 560px band, no radius |
| Medallion | 312px circle over the band's left third | 240–280px Charter seal on the seam |
| Statement | right of medallion over the photo | name split over the seam on white sheets + promise |
| Audience cards | 5 cards, 46px icons top-left, name bottom-left, 1px border, r≈10 | 5 cards, 46px icons, Fraunces name bottom-left, 1px #B4C3D0, r 0 + seam cut |
| Label tab | navy, 15px/500 white, 10/20 padding, red diagonal notch, overhangs sheet | identical, coral notch, −22/−20 overhang |
| Sheets | white, r 0, no shadow, on patterned band | white, r 0, flat 12px second edge, on grid band |
| Pills | 999px, outline, ▸ "details" 146×36 | 999px outline, ▸ label, 40px tall |
| News rows | date + blue chip + title, dashed 1px | date + #33729F chip + title, dashed 1px |
| NEW chip | coral 40×20 | #C93F31 40×20 |
| Stat cards | Pavilion stair-step, giant numerals | 4 stair-step cards, Fraunces 4.25rem numerals, sp-count |
| Marquee | logo marquee, linear | chapter cities marquee, 48s linear |
| Footer | navy band, address, grey Page Top cell | navy band, address, grey Page top cell |
| Radius | 0 (tabs/cards/cells), 999 pills | 0 / 999 |
| Container / section | 1200 / gap 48, Pavilion pad 120 | 1200 / gap 48 / pad clamp(72,9vw,120) |
| Hover | all 1s ease-out | transform/colours 1s ease-out |
| Scroll | Pavilion fade/rise ~0.6s 24px | sp-reveal--up 24px .7s |
| Display type | Pavilion Poppins 700 73.6/1.0 | Fraunces 500 72/1.0 |

## 16. Home acceptance checklist
- [ ] First screen is diagonal-split / split-over-seam / card-row: two photos meeting on a diagonal 8px white seam (top 60% → bottom 44%), not full-bleed overlay.
- [ ] KV items 1–6 visible at 1280×800 and 390×844 (on mobile: seal and title below the band, in flow).
- [ ] Charter seal ≥200px, white disc + navy ring + ring text, centred on the seam; ring text rotates only with motion allowed.
- [ ] "Kekka" left of the seam and "Society" right of it, one line apart, Fraunces ≥4.25rem at 1280; single h1.
- [ ] Five role-gate cards overlap the band by 64px, each with 46px icon, serif name bottom-left, seam-angle cut corner; bottom of row ≤800px at 1280×800.
- [ ] Header: split nav (3 left / wordmark centre / 2 right), flush navy "Member sign-in" over coral "Apply to join"; one menu only.
- [ ] Forecast-grid ground (#B4C3D0 + grid + watermark) on blocks 2, 4, 9 with navy notched tabs overhanging white sheets with a second-sheet edge.
- [ ] Stair-step numbers with sp-count; path sheets 2×2 with right column offset 96px; chapter marquee; 3 dashed meeting rows with one NEW chip.
- [ ] ≥8 image positions (12), no repeat on home, all from §9 #1–#12.
- [ ] Dues table: 6 rows, prices = §10, price column nowrap/right at 800 and 1280, stacks at 390.
- [ ] One CTA wording "Apply to join" (header, apply band, dues link, footer) → `/apply/`; coral used only there + notch + NEW chip.
- [ ] sp-reveal--up/stagger as §11, none in hero; sp-marquee; sp-parallax on Apply band (and hero panes) passes check-parallax.mjs; reduced-motion and no-JS show everything.
- [ ] Newsletter slot in block 9 and footer (dark tokens), not in first screen, no reveal; mailto notice visible.
- [ ] First-screen saturation ≤12% (check-first-screen.py); no beige; navy/coral within §6 shares.
- [ ] ≥520 English words, ≥3 narrative paragraphs, numbers identical to §10; no guarantee/award/real-brand claims.
- [ ] Fonts: Fraunces + Source Sans 3 + Noto Serif TC/JP subsets via theme.json fontFace; editor = front end (check-editor-fonts.mjs).
- [ ] auto-gates.mjs en pass (390/1280 no overflow, no overlap, tables not cut, ≥8 images).
