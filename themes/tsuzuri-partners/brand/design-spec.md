# Tsuzuri Partners — Design spec (stage 1)

Row b54-2 · type **business** · track marketing · archetype split-screen · page_structure **narrative-problem-method-proof** · nav **split** (wordmark left, menu right) · font_direction **sans** · palette_energy **vivid** (first-screen cap 55 %) · **IMAGERY: illustration** (stage-a IMAGERY = illustration; the reference's service slabs are flat vector illustrations).
Reference: https://rckt.jp/ (marketing company; flat tilted paper composition on a pale grey desk: a white ruled memo card with a punched eyelet and a hand-circled word, rotated night-navy and sunflower slabs, a cursive ghost word riding a slab edge, a navy "ask us" tag with a curl arrow fixed bottom-right; service slabs with flat illustrations; dashed news ledger; outline UseCase frames; a slanted sunflower footer slab with a tilted outline address sheet). Screens: `brand/ref/rckt-first.png`, `scroll-rckt-900.png`, `-1800.png`, `-2700.png`, `-3600.png`. Measurements: `brand/reference-tokens.md`, cited below as `tok(a)…tok(g)`.
Industry: lifecycle email consultancy for subscription publishers whose letters stop after the welcome. The site sells **one first step — a free 30-minute letter audit** — and the letter cycles behind it. **One repeated CTA everywhere: "Book a letter audit"** (the fixed tag says "Start here" and links to the same page).
All facts in §8 are binding for home, every inner page and all five languages (en, zh-TW, ja, fr, de). Illustrations, copy, names and wordmark are our own; no reference illustration, text, logo or page layout is copied.

---

## 1. Borrowed signature techniques (all three obvious at a glance; do not "soften" any of them)

Global construction rule for every tilted element: the **tilt sits on an inner element** (`rotate:` property or `transform: rotate()` on a child `.tp-sheet`), never on an element that also carries `sp-reveal` or `sp-parallax` (sp-scroll writes `transform` on those and would erase the tilt). Reveal wrapper = un-rotated outer Group; tilted sheet = inner Group.

### T1. Eyelet slabs (rckt Media / Promotion / DX slabs, `ref/scroll-rckt-900.png`, `-1800.png`)
- **Reference:** each service is one big flat paper slab ≈ 990 × 530 px, rotated −4…+5°, **radius 0, no shadow**, a **white punched eyelet** (≈ 28 px disc) near one top corner, a **1 px #333 outline duplicate sheet** 10–14 px offset behind it (a second "page"), title word (Work Sans 600 56 px) + 5 lines of text on the left, a flat illustration on the right 45–55 % (Promotion mirrors it: illustration left). Slabs alternate navy → white → sunflower and overlap each other by ≈ 40 px; the horizontal position alternates (x 60 / 390 / 120).
- **Ours, home H3 "The letter cycle":** three slabs = the three letter cycles. **A Welcome** navy #0B0D2B, **B First month** white #FFFFFF with 1 px #0B0D2B border, **C Win-back** sunflower #F5BD1F. Size 1000 × 520 (≥1280), tilts A +3°, B −3°, C +2°; x positions A 80→1080, B 360→1360, C 120→1120; vertical overlap −40 px (B's top tucks 40 px under A's bottom, B's z-index above A). Eyelet: `span.tp-eyelet` 26 px circle, #FFFFFF fill, 1 px #0B0D2B ring, at (36, 36) from top-left on A and C, at top-right (−36, 36) on B. Outline duplicate: `::before` on the tilted sheet, `inset: 0`, `border: 1px solid #333333`, `translate: -14px -18px` (A), `14px 12px` (B), `-12px 14px` (C), `rotate: -1.5deg` relative, `z-index: -1`, no fill. Layout inside: A and C text left 46 % / illustration right 48 %; B illustration left / text right (rckt Promotion mirror). Padding 64 px 72 px.
- **Must not be softened:** the tilt (≥2°), radius 0, the eyelet, the outline duplicate visibly offset, full-saturation navy and sunflower fills, the overlap between slabs. No shadow, no rounded corners, no gradient.

### T2. Ghost word riding a slab edge (rckt "Re:mind", "Storegate Media", "Retail Digital Transformation", `ref/rckt-first.png`, `-900.png`)
- **Reference:** one or two words in a light, high-contrast italic, very large (≈ 120 px for "Re:mind"), pale-on-colour (white ≈ 50 % on sunflower) or sunflower on pale/navy, rotated about −20° (or along a steep slab edge), running along the edge of a slab and **partly tucked under** the next sheet. Purely decorative.
- **Ours:** `p.tp-ghost` (`aria-hidden="true"`), **Albert Sans 200 italic**, Latin in every language (like the reference's Latin words on a Japanese site), never selectable (`user-select: none; pointer-events: none`). Home: **"and then?"** 6rem on the hero sunflower slab, white `rgba(255,255,255,.55)`, rotated −14°, its left third tucked under the illustration sheet; **"unread"** 4.5rem sunflower #F5BD1F on pale, rotated −20°, along the top-left edge of the H2 inbox sheet; **"day 30"** 5rem sunflower on pale, rotated −20°, along the right edge of the H4 editor's note. Hidden < 782 px (no decorative text on mobile first screens).
- **Must not be softened:** size (≥ 4.5rem), light italic, the rotation, the partial overlap with a sheet.

### T3. Outline sheets (rckt footer + UseCase, `ref/scroll-rckt-3600.png`, `-2700.png`)
- **Reference:** (a) footer = a **sunflower slab whose top edge slants** (left y 0 → right y +67 px over 767 px) with the logo and two link columns; a **tilted 1 px ink outline sheet** (≈ 470 × 520, rotated ≈ −14°, no fill) overlaps its right edge and carries the company address set horizontally. (b) UseCase frames = white boxes with a 1 px navy outline, a **thumbnail box raised 63 px above the frame top and inset 33 px**, title below.
- **Ours:** (a) the footer on **every page**: sunflower slab with `clip-path: polygon(0 0, 100% 64px, 100% 100%, 0 100%)` on a `::before` background (≥ 782 px: slab width 53 % of the viewport, the address sheet to its right on pale ground; outline sheet `::before` 1 px #0B0D2B, rotated −14°, text horizontal inside). (b) **Case frames** on home H4, Cases, Notes archive and People (people cards): outer box #FFFFFF, `border: 1px solid #0B0D2B`; thumbnail box `margin: -64px 32px 0` (raised 64, inset 32), 4:3, `border: 1px solid #0B0D2B`, illustration filling it.
- **Must not be softened:** the slanted top edge, the outline sheet visibly tilted and crossing the slab edge, raised thumbnails.

### Support (not counted, all on home)
Ruled memo card with eyelet (hero, H4) · dashed 1 px news ledger with spark ticks and a "View all" circle arrow (H7) · navy **"Start here"** tag fixed bottom-right with a sunflower curl arrow (≥ 1024 px) · hand-drawn sunflower ellipse around one hero word and a sunflower wave swash under another · thin ink scribble arrow pointing at the memo card.

### Continuation into inner pages (each technique on ≥ 4 inner pages)
| Page | T1 eyelet slab | T2 ghost word (head) | T3 outline sheets |
|---|---|---|---|
| About | ✔ story slab (navy) + "what we will not do" slab (white) | "since 2017" | footer; outline address sheet repeated beside the studio paragraph |
| Method | ✔ the three cycle slabs enlarged (one per cycle, 5 letters listed) | "day 0 → 90" | footer |
| Cases | ✔ each case opens on a slab (navy / white / sunflower) | "dear reader" | case frames for the three cases + footer |
| Fees | ✔ "included / not included" white slab; full-cycle offer on sunflower slab | "per letter" | footer |
| People | — | "in ink" | people as outline frames (raised monogram box) + footer |
| Letter audit | ✔ navy slab with the 3 audit facts | "thirty minutes" | footer |
| Contact | — | "write back" | address on a tilted outline sheet + footer |
| The Second Letter | ✔ white slab around the form intro (form itself un-rotated, outside the slab) | "the second letter" | footer |
| Notes (archive) | — | "notes" | posts as outline frames + footer |
T1 on 6 inner pages, T2 on 9, T3 on all pages.

**Inner page head (shared pattern `page-head`):** pale ground; navy slab top-left behind the wordmark (same as home, smaller: 560 × 300, −12°); h1 on a white ruled memo card (eyelet top-left, rotated −2°, max 760 wide, x 120) — h1 3.5rem/1.2 600; one-line subline 1.125rem under the card (un-rotated); sunflower slab top-right (x 900→1520, −8°) carrying the page's ghost word in white 55 %; the page's head illustration (if any) in an inset sheet on the right (440 × 352, +2°). Height ≈ 560 at 1440.

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** rckt.jp opens on a **pale grey desk** (#F0F0F0, 58 %) where flat paper lies scattered: a night-navy slab top-left (under the white logo), a big sunflower slab top-right (under the menu), a sunflower sliver on the left edge; in the middle a **white ruled memo card with a punched eyelet**, tilted ≈ −8°, holds the headline written *on the ruled lines*, one phrase **circled by hand in sunflower**, another **underlined with a sunflower wave**; a thin ink **scribble arrow** curls up from the bottom-left toward the card; the cursive ghost word **"Re:mind"** rides the sunflower slab; a second tilted sheet with the sub-copy slides in at the bottom; a navy **"ask us" tag** with a white eyelet and a sunflower curl sits fixed in the bottom-right corner. Story: *marketing is a desk of notes and cards being worked on by hand — friendly, tactile, "we help brands be chosen at the shelf".* Signature motion: everything **appears once** as it enters (fade + short settle, 0.5 s `cubic-bezier(.4,.4,0,1)`, tok(g)); hover 0.3 s same easing; the page scrolls natively 1:1.

**(2) Our translation (lifecycle email for subscription publishers; same composition idea — a ruled memo card with the headline on its lines among tilted navy/sunflower slabs on a pale desk; same motion idea — paper settles once, nothing loops; same image type — flat vector illustration in navy / sunflower / white).** The desk becomes **an editor's desk the morning after the welcome email went out**. The memo card holds our headline on its ruled lines — "Your letters stop after the welcome. We write the rest." — with **"welcome"** circled in sunflower and **"the rest."** underlined by a sunflower wave. The rckt sub-copy sheet becomes our lede + "Book a letter audit" button under the card. The plan's inset card sits on the right: a white paper sheet with an eyelet holding the KV illustration — **an editor marking up a printed letter with a sunflower pen, three envelopes with small unread dots beside the laptop**. "Re:mind" becomes **"and then?"** on the sunflower slab — the question every welcome letter leaves open. The hero closes (plan hero_footer) with the **letter-cycle timeline**: one 1 px ink line with five eyelets — Day 0 Welcome · Day 3 First read · Day 14 Habit · Day 45 Pause · Day 90 Win-back. "ask us" becomes the navy **"Start here"** tag. Motion: slabs settle once from +4° to their tilt on load (0.5 s, rckt easing; decorative only, no opacity change), the illustration drifts with `sp-parallax`, the day numbers count up once (`sp-count`); no reveal on hero text.

**(3) KV checklist (all visible in the first screen at 1440×900; mobile see §3)**
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | White ruled memo card with eyelet, headline on the ruled lines, sunflower hand-circle + wave underline | Memo card `tp-memo`: eyelet top-left, ruled lines at the h1 line pitch (81.6 px), h1 "Your letters stop after the welcome. We write the rest." on the lines, sunflower ellipse around "welcome", sunflower wave under "the rest." + 1 px duplicate outline sheet behind | hero left, x 96→736 (640 × ≈ 420), y 128→548, −3° | none on text (hero rule); the sheet settles from −7° to −3°, 0.5 s `cubic-bezier(.4,.4,0,1)`, on load only | — (typography + inline SVG strokes) |
| 2 | Navy slab top-left under the logo, sunflower slab top-right under the menu, sunflower sliver at the left edge | Same three slabs: navy 680 × 420 (−12°) behind the white wordmark; sunflower 860 × 780 (−8°) behind the illustration sheet and the menu; sunflower sliver 170 × 460 (−6°) at the left edge | navy x −80→600, y −120→300; sunflower x 700→1560, y −80→700; sliver x −80→90, y 380→840 | settle from +4° relative to final tilt on load, 0.5 s rckt easing | — |
| 3 | Cursive ghost "Re:mind" on the sunflower slab | "and then?" Albert Sans 200 italic 6rem, white 55 %, −14°, left third tucked under the illustration sheet | on the sunflower slab, below-right of the sheet, x 1010→1400, y 600→700 | static | — |
| 4 | Flat illustrations on the service slabs (navy/sunflower/white, thin ink line) | **Inset card** `tp-inset`: white sheet 560 × 448, eyelet top-right, 1 px outline duplicate behind, illustration img-01 inside (20 px paper margin) | hero right, x 800→1360, y 140→588, +2° (sheet), clip box un-rotated inside | `sp-parallax` on the clip box, `--sp-par: 6%` (mobile 5 %) | **img-01** |
| 5 | Navy "ask us" tag + sunflower curl arrow, fixed bottom-right; ink scribble arrow toward the memo | Navy "Start here" tag 220 × 70 (white eyelet, sunflower curl, white Hanken 1.75rem 700), fixed bottom-right ≥ 1024; ink scribble arrow 1.5 px from the left sliver toward the memo's left edge | tag: `position: fixed; right: -6px; bottom: -6px`, −3°; arrow x 30→110, y 560→700 | hover: tag lifts 2 px, curl stroke turns white, 0.3 s `cubic-bezier(.4,.4,0,1)` | — |
| 6 | (plan hero_footer) — rckt's sub-copy sheet at the bottom of the screen | **Letter-cycle timeline**: 1 px #0B0D2B line across the container, five 18 px eyelet nodes, labels "Day **0** / Welcome" … "Day **90** / Win-back"; node 4 (Pause) sunflower-filled | hero foot, x 80→1360, line y 792; labels y 812→868 | `sp-count` on the day numbers (1.2 s easeOutCubic, once) | — |

Mandatory scene for img-01: **one editor at a desk marking a printed letter with a sunflower pen**; laptop with a blank inbox list (no text), three envelopes with small sunflower "unread" dots, a mug. Generic office, charts, dashboards, phones with app screens, or stock "marketing team high-five" scenes are a fail.

---

## 3. First-screen composition

**hero_composition: inset-card · hero_text: beside-photo · hero_footer: timeline · hero_fingerprint: inset-card/beside-photo/timeline**

- **inset-card:** the image is **not full-bleed**. Block `tp-hero` (Group, full width, background #F0F0F0, `position: relative; overflow: clip`, `min-height: min(100svh, 900px)` ≥ 1024 px). The illustration lives inside `tp-inset` — an un-rotated reveal-free wrapper (x 800→1360 at 1440, 560 × 448) → tilted sheet `.tp-sheet` (`rotate: 2deg`, #FFFFFF, `border: 1px solid #0B0D2B`, radius 0, padding 20, eyelet top-right, outline duplicate `::before` offset 12/12 at −1.5°) → clip box `figure.tp-inset__clip.sp-parallax` (`overflow: clip`, `aspect-ratio: 520 / 408`) → `img` img-01 (`object-fit: cover; object-position: 50% 45%`, `fetchpriority="high"`, alt describes the scene). Behind it the sunflower slab (decorative `span.tp-slab--sun`, `aria-hidden`). The pale desk shows on all four sides of the sheet — the image is a card on the desk, not a background.
- **beside-photo:** text in the **left column** beside the inset: memo card `tp-memo` (x 96→736, padding 56 px 48 px 48 px, `rotate: -3deg`, ruled lines = `repeating-linear-gradient(to bottom, transparent 0 calc(81.6px - 1px), rgba(51,51,51,.4) calc(81.6px - 1px) 81.6px)` aligned so the h1 baselines sit on the rules; eyelet top-left 26 px at (40, 32)); inside: eyebrow "Tsuzuri Partners · lifecycle letters for subscription publishers" (Albert Sans 0.875rem/1.4 600, #0B0D2B, letter-spacing .02em, sentence case) then **h1** (Hanken Grotesk 600, `clamp(2.5rem, 4.4vw, 4.25rem)`/1.2, −0.01em, #0B0D2B, `text-wrap: balance`; the highlight strokes are inline SVG backgrounds on `span.tp-circle` "welcome" and `span.tp-wave` "the rest." in #F5BD1F 3 px). Under the card, **un-rotated**, x 128→700: lede (Albert Sans 1.125rem/1.6 400 #333333, max 520, 2–3 lines) "We plan and write the lifecycle letters subscription publishers mean to send — the first month, the quiet weeks, the win-back — and build them in the tool you already use." then a row: primary button **"Book a letter audit"** (§7 buttons) + text link "See the letter cycle" with a 32 px ink disc arrow → `#cycle`. Text is never on the illustration, never over a slab without the white card under it (the lede sits on pale ground).
- **timeline (hero_footer):** `tp-timeline` (list `ol`, container 1280, x 80→1360, margin-top 40): `::before` 1 px #0B0D2B line at the node centres; 5 `li` equally spaced (`display: grid; grid-template-columns: repeat(5, 1fr)`), each: node 18 px circle #FFFFFF, 1 px #0B0D2B ring (node 4 "Pause" filled #F5BD1F — the point most publishers go silent), label "Day <span class="sp-count">45</span>" (Hanken Grotesk 1.5rem/1.2 600 #0B0D2B, tabular) and the name below (Albert Sans 0.875rem/1.4 500 #333333). Only `sp-count` here, no `sp-reveal`.
- **Header (nav split, one menu only):** in flow over the hero (`position: absolute; top: 0; inset-inline: 0; height: 96px; z-index: 20`, transparent), **not fixed** (the fixed element is the tag). Wordmark left at x 40, y 52 (tok f logo x 40): inline SVG mark 22 × 22 (a folded letter corner with a stitch line) + "Tsuzuri Partners" Hanken Grotesk 1.375rem/1 700, **#FFFFFF** (it sits on the navy slab on every page — the navy head slab is part of every page head). Menu right, single Navigation block: About · Method · Cases · Fees · People · Notes · Contact (Albert Sans 1rem/1 500 #0B0D2B, gap 28, tok(b) nav 16/400 — weight raised to 500 for Latin legibility on sunflower), hover: 2 px #0B0D2B underline offset 6, 0.3 s rckt easing; current page 700. Language switcher after the menu: "EN" 0.875rem 600 + 10 px chevron. No header button (the tag and hero button carry the CTA).
- **"Start here" tag (≥ 1024 px):** `a.tp-tag` fixed (§2 #5), navy #0B0D2B, 220 × 70, eyelet white 12 px at (18, 18), label "Start here" (Hanken Grotesk 1.75rem 700 #FFFFFF) right-aligned, sunflower curl SVG (1.5 px, ≈ 90 × 120) rising from the tag's top-left out of it with an arrowhead, `aria-label` "Book a letter audit" (translated), → /audit/. `z-index: 40`. Hidden on the Letter audit page itself and < 1024 px. Also hidden while the footer is in view is **not** required (rckt keeps it).
- **Vertical budget 1440 × 900:** header 0→96 · memo card 128→548 · lede 572→630 · button row 652→708 · inset sheet 140→588 · "and then?" 600→700 · timeline line y 792, labels 812→868. All six KV items above the fold. **1280 × 800:** h1 3.5rem (56 px, line pitch 67.2), memo 96→604 x 72 (560 wide), inset 740→1220 (480 × 384) y 120→504, lede 520→570, buttons 586→640, timeline line 700, labels 716→770. **1440 × 1000:** same as 900 plus 60 px extra space above the timeline.
- **Mobile 390 × 844 (no vertical text, no absolute labels over text or image):** header 64 px: navy slab 220 × 120 (−10°) behind the white wordmark (1.0625rem), menu toggle right (ink 24 px) → full-screen overlay (#0B0D2B, white menu 1.5rem, language switcher, sunflower button). Hero in flow, padding 16 px 20px 32px: memo card full width (350), `rotate: -1.5deg`, padding 28 px 22 px 24 px, h1 2.375rem/1.2 (line pitch 45.6 px, rules follow), eyebrow 0.8125rem; lede 1rem/1.6 under the card; button full width 52 px; link under it; inset sheet full width (350 × 280, `rotate: 1.5deg`, padding 12) with the sunflower slab as a `::before` behind it (rotated −6°, clipped by `tp-hero overflow: clip`); timeline 5 columns (label "Day 0" 1.125rem, name 0.75rem, may wrap to two lines; line and nodes kept). Ghost word, scribble arrow, left sliver and tag: `display: none`. Above the fold at 844: header, memo card with h1, lede, button, top of the inset sheet.
- **First-screen saturation (vivid):** cap **55 %** (`python3 scripts/check-first-screen.py screenshots/home-desktop.webp --max 55`), **target ≤ 40 %** (reference 25.9 %). Budget at 1440 × 900: sunflower slab visible ≈ 22 %, sliver ≈ 5 %, illustration sunflower fills ≈ 3 %, tag curl/strokes < 1 % → ≈ 31 %. Navy (#0B0D2B, V ≈ 17 %) does not count. If > 40 %, shrink the sunflower slab toward 760 × 700 — never swap the sunflower for a pale tint.

---

## 4. Home blocks (order fixed; narrative-problem-method-proof)

Container 1280 (x 80→1360, tok(c) gutters 76–80); text blocks 430–660 wide (tok c); vertical gap between slab sections 200 px (tok c 240–480 scaled to keep the page ≈ 7,000 px); section word headings Hanken Grotesk 3.5rem/1.2 600 sentence case (tok b 56/78). Ground #F0F0F0 everywhere except slabs. No section background bands except H5 and the footer.

| # | Block (pattern slug) / anchor | Purpose | Layout | Illustrations | Copy |
|---|---|---|---|---|---|
| 0 | header | split nav over the hero | §3 | — | — |
| H1 | front-hero `#top` | the KV | inset-card / beside-photo / timeline (§3) | img-01 | eyebrow + h1 + 35-word lede + button + link + 5 timeline labels |
| H2 | front-inbox `#inbox` | **problem**: the inbox after the welcome | grid 6/6 (gap 80). Left x 120→720 (single `sp-reveal sp-reveal--up`): eyebrow "The inbox after the welcome" (0.875rem 600 #0B0D2B with a 24 px sunflower dash before it), h2 "Most publishers write one good letter. Then they stop." (2.5rem/1.3 600), §4.1 p1–p3 (1.0625rem/1.75 #333333). Right x 800→1320: tilted **white inbox sheet** (`rotate: 4deg`, 520 × 440, padding 28, eyelet top-right, outline duplicate offset −12/14) holding img-02 (4:3); ghost **"unread"** (T2) along its top-left edge, partly under it. Wrapper `sp-reveal sp-reveal--up`. | img-02 | eyebrow + h2 + ≈ 230 words |
| H3 | front-cycle `#cycle` | **method**: the three letter cycles (T1) | head x 120: section word "The letter cycle" (3.5rem) + lede (1.125rem/1.6, max 620) "Three cycles, eleven letters, ninety days. We write them in your publication's voice and build them in your sending tool." Then **slabs A / B / C** exactly as §1 T1 (each slab wrapper `sp-reveal sp-reveal--up`, single, not stagger). Each slab: range line ("Day 0–13 · 4 letters", 0.875rem 600; sunflower on navy, #0B0D2B on white/sunflower), title (3.5rem/1.2 600: "Welcome" / "First month" / "Win-back"), 4–5 lines (1rem/1.75), link "Read the cycle" + 32 px disc arrow → /method/#welcome etc. | img-03 (A), img-04 (B), img-05 (C) | head + 3 × 55 words |
| H4 | front-proof `#proof` | **proof**: an editor's note + three case frames (T3) | head x 120: "Three publishers, after the welcome" (3.5rem). Row 1 grid 7/5: left the **editor's note** — white ruled memo (`rotate: -2deg`, padding 48, eyelet top-left, outline duplicate) with the quote (Hanken Grotesk 1.5rem/1.6 500 #0B0D2B, on the rules, ≤ 40 words) + attribution "Mara Lindqvist, editor, The Lantern Weekly" (0.875rem 600) + facts line "Welcome + First month · 8 letters · 10 weeks"; ghost **"day 30"** (T2) along its right edge. Right: 2 short paragraphs (§4.1 p4) on what we report back (the letters, the schedule, the style guide — no performance numbers). Row 2 (margin-top 120 for the raised thumbnails): **three case frames** 3 × 397, gap 44 (tok UseCase 407 / gap 32), parent `sp-stagger`, each frame `sp-reveal sp-reveal--up`: raised 4:3 thumbnail (T3) + publisher (1.25rem/1.45 700) + kind (0.875rem #5C5C66) + engagement line + "Read the case" disc arrow → /cases/#…. | img-06, img-07, img-08 | head + 40-word quote + ≈ 90 words + 3 × 30 words |
| H5 | front-band `#day-30` | parallax pause between argument and offer | full width, height 560 (≥ 1280; 440 at 782–1279; 320 at 390), `sp-parallax` with `--sp-par: 10%` (mobile 8 %), `overflow: clip`; `div.sp-parallax__layer` holding img-09 (`object-fit: cover; object-position: 50% 50%`); foreground (sibling, not in the layer): white memo tag (`rotate: -3deg`, eyelet top-left, padding 32 40, max 560) at x 120, bottom 64: "Day 30 is the letter most publishers never write. It is usually the one a new reader remembers." (1.75rem/1.4 600 #0B0D2B). Band top/bottom edges straight. | img-09 | 24 words |
| H6 | front-fees `#fees` | how we work and what it costs | head row grid 5/7: left section word "Fees" (3.5rem) + spark ticks (3 short 2 px ink strokes, tok f) ; right 2 lines (1.0625rem/1.75) "Every engagement is priced before it starts. The audit costs nothing and commits you to nothing." Then the **price ledger at full container width 1280** (§8, 7 rows; columns Engagement · What you get · Time · Price; header row 0.8125rem/1.4 600 #5C5C66; rows separated by **dashed 1 px rules** `border-top: 1px dashed rgba(51,51,51,.6)` (tok d dash 4/3 — use `background-image` dashes 4/3 if `dashed` renders differently), row padding 24 px 0; engagement 1.125rem/1.4 700 #0B0D2B; price Hanken Grotesk 1.25rem 600, `white-space: nowrap; text-align: right; width: 1%`). Under it: "Full letter cycle: €19,800 instead of €21,800 booked separately." + "All fees" disc link → /fees/. **No reveal.** | — | head + 7 rows + 1 line |
| H7 | front-notes `#notes` | rckt "News" ledger | grid `324px 1fr` (tok c: title x 80, ledger x 404→1364): left "Notes" (3.5rem) + spark ticks + at 180 px below "View all" (0.9375rem 700) + 34 px outline circle arrow → /notes/; right Query Loop (3 newest posts): rows 90 px pitch (tok c), dashed rules top and bottom of each row, grid `140px 1fr`: date "2026/11/18" (0.9375rem 500 #333333, tabular, ISO-style in every language) + title (1rem/1.5 500 #0B0D2B, one line, ellipsis). Ledger single `sp-reveal sp-reveal--up`. | — | 3 titles |
| H8 | front-audit `#audit` | the single CTA, last time | **navy slab** (T1, container width 1280 × 520, `rotate: -2deg`, eyelet top-left, outline duplicate offset 14/−16) wrapper `sp-reveal sp-reveal--up`. Inside grid 7/5: left eyebrow "Start here" (sunflower 0.875rem 600), h2 "Start with one audit" (3.5rem/1.2 600 #FFFFFF), §4.1 p5 (1rem/1.75 rgba(255,255,255,.88)), three ruled rows (1 px rgba(255,255,255,.3) top, padding 14 0, grid `160px 1fr`): "30 minutes" / a call on Tuesday or Thursday · "5 working days" / a two-page written audit · "No fee" / and no obligation to continue; then **sunflower button** "Book a letter audit" (#F5BD1F, text #0B0D2B). Right: img-10 (1.19:1, on navy ground). | img-10 | ≈ 100 words |
| F | footer (all pages) | newsletter row + T3 slab + address sheet | §12 newsletter row (white sheet, un-rotated) then the T3 footer: sunflower slanted slab left 53 % (wordmark ink, 2 link columns: About · Method · Cases · Fees · People / Notes · The Second Letter · Letter audit · Contact · Privacy, 0.875rem/2.2 500 #0B0D2B; "© 2026 Tsuzuri Partners · Lindwater" 0.8125rem), tilted outline address sheet right (address, hours, two emails, phone; 0.875rem/1.7 #0B0D2B, text horizontal). Footer height ≈ 420 (tok c 400). | — | — |

**Illustration positions on home: 10** (img-01 … img-10, all distinct; ≥ 8 ✔).
**Home words (en):** H1 ≈ 55 + H2 ≈ 245 + H3 ≈ 195 + H4 ≈ 220 + H5 24 + H6 ≈ 120 + H7 ≈ 25 + H8 ≈ 100 ≈ 985 (≥ 250 ✔; ≥ 3 narrative paragraphs: H2 p1–p3, H4 p4, H8 p5 ✔).

### 4.1 Narrative paragraphs (draft; rewrite freely, keep the facts)
1. (H2) "A reader pays for a subscription on a Sunday evening. Within a minute a welcome letter arrives: warm, well written, signed by the editor. It is often the best email the publication sends all year. And then, for most readers, nothing — until the renewal notice eleven months later."
2. (H2) "Nobody decided it should be like this. The welcome was written at launch, by someone who has since moved desks. The newsroom writes stories, not sequences. The sending tool can do far more than it is asked to do. So new readers learn the habit of not opening, and the people who quietly stop reading are never written to at all."
3. (H2) "Tsuzuri Partners writes the letters in between. Since 2017 we have worked only with subscription publishers — regional weeklies, magazines, paid newsletters — planning and writing the first ninety days after someone subscribes, in the publication's own voice, and building them in the tool they already use."
4. (H4) "We do not report open rates back to you as a scoreboard. At the end of an engagement you have the letters, a schedule that says who receives what and when, a short style guide your own editors can keep writing from, and a review with us on day 90."
5. (H8) "The audit is where every engagement begins. Send us access to your last ninety days of automated letters — or simply forward them. We read them before the call, talk for thirty minutes, and within five working days you receive two pages: what your readers get today, where they go quiet, and the one letter we would write first."

### 4.2 Comparison with recent homes (structure must not repeat)
| Theme | Home order |
|---|---|
| Keisho Advisors | full-bleed feathered still + name below + wordmark row · centred question + text/photo split · horizontal milestone strip · mist-wash adviser cards · briefing card · one-large + two-small cases · fee table · Notes · docked bar · iron close |
| Zusetsu Studio | flush plate-grid hero + cobalt stats · tabbed case stage · ink claims band with plus-cards · process / fees / people / notes |
| Senryaku Partners | diagonal-split hero + booking bar · problem 7/5 · sprint tickets · deliverables rows · parallax band · case cards · clients row · founders · fees · FAQ · close |
| Aida Counsel | stacked mixed-scale caps hero · hairline band "Projects" · casebook tiles 525/246/525 · inner pages |
| **Tsuzuri Partners** | **tilted memo card + inset illustration sheet + letter-cycle timeline · inbox problem beside a tilted sheet with ghost word · three overlapping eyelet slabs (navy/white/sunflower) · editor's note memo + three raised-thumbnail outline frames · parallax illustration band with memo tag · dashed fee ledger · dashed Notes ledger · navy audit slab · sunflower slanted footer + outline address sheet** |

Why not alike: no recent home is built from **rotated paper** (all four are orthogonal grids, bands, strips or tiles); the hero is an **inset illustration sheet beside a ruled memo card** with a dotted day-timeline (Keisho full-bleed + wordmarks, Zusetsu plate grid, Senryaku diagonal split, Aida stacked caps); the method is **three overlapping slabs**, not a strip (Keisho), tickets (Senryaku), tabs (Zusetsu) or tiles (Aida); proof uses **raised-thumbnail outline frames** after a memo quote (Keisho one-large-two-small, Senryaku before/after cards, Aida casebook); no people block, no FAQ, no wordmark row, no docked bar, no stats on home; the price list and notes are **dashed ledgers**; the only fixed element is the corner tag. Illustration, not photography (all four are photographic).

---

## 5. Inner pages (10 pages + 3 posts)

| Page | Slug | Key content | Techniques | Illustrations (no repeat within a page) | Form |
|---|---|---|---|---|---|
| About | about | founded **2017** in Lindwater by Noor Vandermeer (former subscriptions editor at a regional paper) and Callum Achebe (copywriter); why "tsuzuri" (to bind pages, to spell out — one line); who we work with (subscription publishers only); what we will not do (no ad campaigns, no list buying, no growth guarantees, no newsroom content); the studio at 3 Ledger Yard; a day at the studio (§8) | head T2 "since 2017"; T1 story slab (navy) + "will not do" slab (white); T3 address sheet + footer | head img-11; img-02, img-09 | — |
| Method | method | the 90-day letter cycle: the hero timeline enlarged (5 nodes + one-line description each), then the **three cycle slabs** with every letter listed (Welcome 4 letters: Day 0, 1, 3, 7; First month 4 letters + 2 variants: Day 14, 21, 30, 40; Win-back 3 letters: Day 45, 60, 90), how we work (5 steps as a horizontal line, §8), what you hand us, what you get; FAQ (6, `details`, no reveal) | head T2 "day 0 → 90"; T1 ×3; T3 footer | head img-12; img-03, img-04, img-05, img-13 | — |
| Cases | cases | the three cases (§8), each opening on a slab (Lantern navy, Fieldnote white, Brightwell sunflower): publication, kind, the silence we found, what we wrote (letters by day), how long, who led, the editor's note; then the three **case frames** as an index | head T2 "dear reader"; T1 ×3; T3 frames | head img-16; img-06, img-07, img-08 | — |
| Fees | fees | the **price ledger** (7 rows, identical to home), what each engagement includes / does not include (white slab), the full cycle on a sunflower slab (€19,800), payment (50 % at start, 50 % on hand-over, 14 days), the retainer (minimum 3 months, cancel monthly after that), sending-tool fees paid by the publisher | head T2 "per letter"; T1 ×2; T3 footer | head img-05; img-16 | — |
| People | people | all **7 people** (§8) as outline frames with a raised monogram box (initials in Hanken Grotesk 3rem 600 on navy or sunflower, alternating — no illustrated faces), name, role, 50-word note, languages; who leads an engagement (one partner + one writer) | head T2 "in ink"; T3 frames | head img-11 | — |
| Letter audit | audit | the booking page: what happens before (we read your last 90 days of letters), in the 30 minutes, and after (two pages within 5 working days); who should join (the person who owns subscriptions + one editor); slots Tue & Thu 10:00–16:00 CET; then the form | head T2 "thirty minutes"; T1 navy slab with the 3 facts; T3 footer | head img-10; img-14 | **contact slot** + mailto fallback (audit@) |
| Contact | contact | address on a tilted outline sheet, hours, phone, two emails, getting there (Lindwater Central, 5 minutes on foot), note that audits are booked on the Letter audit page | head T2 "write back"; T3 address sheet | head img-14 | **contact slot** + mailto fallback (hello@) |
| The Second Letter | second-letter | **standalone newsletter page**: what it is (one rewritten lifecycle letter, before and after, with notes), monthly on the first Tuesday 08:00 CET, privacy line, then the form | head T2 "the second letter"; T1 white slab around the intro; T3 footer | head img-15 | **newsletter slot** |
| Notes (posts list) | notes | role `posts`; archive template: posts as T3 outline frames, 3 across (raised 4:3 thumbnail, date, title, "Read" disc arrow) | head T2 "notes"; T3 frames | — (post thumbnails) | — |
| Privacy | privacy | data collected via forms and email, purpose, retention 24 months, no ad trackers, contact | head T2 none (plain memo head); T3 footer | — | — |
| Posts (3) | `the-letter-nobody-writes-on-day-30`, `win-back-letters-should-not-apologise`, `a-style-guide-for-automated-letters` | categories Notes / Method / Craft; tags lifecycle, welcome, win-back | memo-card title; T3 footer | img-12, img-16, img-13 | — |

theme-meta `pages`: home, about, news (→ notes), article (→ `the-letter-nobody-writes-on-day-30`), category (Notes), tag (lifecycle), newsletter (→ second-letter page, **standalone**), contact (→ contact). ≥ 9 reachable pages ✔. Posts: 2026-11-18 Notes "The letter nobody writes on day 30" (img-12); 2026-10-28 Method "Win-back letters should not apologise" (img-16); 2026-10-07 Craft "A style guide for automated letters" (img-13).

---

## 6. Palette (reference colours kept; vivid)

| Role | Hex | Share | Source token |
|---|---|---|---|
| Ground (pale grey desk) | **#F0F0F0** | ≈ 55 % page, ≈ 50 % first screen | tok(a) #F0F0F0, unchanged |
| **Sunflower (slabs, highlight strokes, ghost words, tag curl, sunflower button)** | **#F5BD1F** | ≈ 15 % page, ≈ 30 % first screen | tok(a) #F5BD1F, unchanged. The plan hex #E6A100 (L 45 %) is 9 % darker than the reference — outside ±5 %, so it is used only as the **sunflower hover/pressed** colour and the stroke colour of the hand-drawn ellipse/wave on white (better edge on white), ≤ 1 % |
| **Night ink (navy slabs, headings, outlines, nav, tag, buttons)** | **#0B0D2B** | ≈ 14 % page, ≈ 12 % first screen | tok(a) #010223 +3.6 % lightness ("deep night" in the plan row), same hue |
| Ink hover | #1B1E45 | — | #0B0D2B +6 % lightness (hover only) |
| White (memo cards, sheets, frames) | #FFFFFF | ≈ 12 % | tok(a) #FFFFFF |
| Body text | #333333 | text | tok(a) #333333, unchanged |
| Muted text (meta, table head) | #5C5C66 | text | #333333 +14 % lightness, toward the ink hue |
| Outline sheets | #333333 1 px (behind sheets) / #0B0D2B 1 px (frames, address sheet) | lines | tok(d) 1 px #333 |
| Dashed rules | rgba(51,51,51,.6), dash 4 / gap 3 | lines | tok(d) |
| Ruled memo lines | rgba(51,51,51,.4) 1 px | lines | tok(f) |
| On-navy text | #FFFFFF / rgba(255,255,255,.88) body | text | tok(a) |
| Error | #B3261E (light) / #FFB4AB (dark) | forms only | — |

- Contrast: #333333 on #F0F0F0 11.3:1 ✔; #0B0D2B on #F5BD1F 11.0:1 ✔; #FFFFFF on #0B0D2B 18.6:1 ✔; #F5BD1F on #0B0D2B 11.0:1 ✔; #5C5C66 on #F0F0F0 5.6:1 ✔. **Never** sunflower text on white or pale (1.7:1) — only decorative `aria-hidden` ghost words may be sunflower on pale.
- Relationship kept from rckt: pale desk is the majority; saturated colour only on tilted slabs, the footer slab, tag details and strokes — never a full-bleed flood. Not cream/beige (neutral grey #F0F0F0); hues differ from the recent primaries (Keisho iron, Zusetsu cobalt, Senryaku crimson/vermilion, Aida violet).
- theme-meta `colors.tags`: yellow, vivid, bold, light. `style`: editorial, layered, playful, friendly.

---

## 7. Type (font_direction: sans)

- **Latin display / headings / numerals / tag:** **Hanken Grotesk** (variable, wght 100–900, roman + italic). **Latin body / nav / labels / buttons / ghost words:** **Albert Sans** (variable, wght 100–900, roman + italic). Both sans (row fonts); rckt's Work Sans 600 section words → Hanken Grotesk 600 (same geometric-grotesque weight relation). rckt's serif cursive ghost word → **Albert Sans 200 italic** (sans rule; the "light, large, italic, rotated" relation is kept). No serif anywhere. Self-hosted woff2 in `assets/fonts/`, declared in theme.json `settings.typography.fontFamilies` with **`fontFace`** (editor iframe and front end load the same files); listed in theme-meta `fonts[].files` with license (OFL) + `licenseFile`.
- **CJK (gothic sans):** headings and body **Noto Sans TC** (zh-TW subset) / **Noto Sans JP** (ja subset), subset woff2 (weights 500 and 700) declared in theme.json fontFace (Hokuto/Hada workaround; the zh subset script is broken). No Ming/Mincho, no Japanese face in the zh stack. style.css uses `:lang(` → copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once` it. `check-editor-fonts.mjs` must pass in en and zh-TW.
- **Stacks:**
  - heading en/fr/de: `"Hanken Grotesk", "Helvetica Neue", Arial, sans-serif`
  - body en/fr/de: `"Albert Sans", system-ui, -apple-system, "Segoe UI", Arial, sans-serif`
  - `:root:lang(zh*)` heading: `"Hanken Grotesk", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`; body: `"Albert Sans", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`
  - `:root:lang(ja)` heading: `"Hanken Grotesk", "Noto Sans JP", "Hiragino Kaku Gothic ProN", "Yu Gothic", Meiryo, sans-serif`; body: `"Albert Sans", "Noto Sans JP", "Hiragino Kaku Gothic ProN", "Yu Gothic", Meiryo, sans-serif`
- **Scale** (16 px root):
  | Use | Size / weight / line-height | Source |
  |---|---|---|
  | Hero h1 (theme.json `display`) | **4.25rem** / 600 / 1.2, −0.01em; `clamp(2.5rem, 4.4vw, 4.25rem)`; 390: 2.375rem (largest preset ≥ 4.25rem ✔) | tok(b) memo headline 40/56 (1.4) scaled; ruled-line pitch = line-height |
  | Ghost words (CSS, not a preset) | 4.5–6rem / Albert Sans 200 italic / 1 | tok(b) cursive ≈ 120 px, tok(f) |
  | Section words, slab titles, inner h1 (`xx-large`) | 3.5rem / 600 / 1.2 | tok(b) Work Sans 600 56/78 |
  | Section h2 (`x-large`) | 2.5rem / 600 / 1.3 | — |
  | Quote, band line, tag label | 1.5–1.75rem / 500–700 / 1.4–1.6 | tok(f) tag 600 |
  | Timeline day, price | 1.25–1.5rem / 600 / 1.2 | — |
  | Card / case title | 1.25rem / 700 / 1.45 | tok(b) list titles 900 16 → heavier at larger size |
  | Lede | 1.125rem / 400 / 1.6 | — |
  | Body | 1rem / 400 / 1.6 (long-form 1.0625rem/1.75) | tok(b) 16/25.6 |
  | Nav | 1rem / 500 | tok(b) 16/400 |
  | Labels / eyebrows / table head | 0.8125–0.875rem / 600 / 1.4, sentence case, letter-spacing .02em | tok(b) "caps-free" |
- **Buttons:** primary = **navy tag button** (#0B0D2B, text #FFFFFF Albert Sans 1rem/600, height 56, padding 0 28 0 44, radius 0, white eyelet 10 px at left 18 px, centred vertically) — the "ask us" tag translated to a button; hover background #1B1E45 + arrow 2 px right, 0.3 s `cubic-bezier(.4,.4,0,1)`. On navy: sunflower variant (#F5BD1F, text #0B0D2B, eyelet #0B0D2B ring on white). Secondary = text link (1rem 700) + **32 px disc** with arrow (ink disc + white arrow on pale/sunflower; sunflower disc + ink arrow on navy; tok(a)(f)); hover: disc shifts 4 px right, 0.3 s.
- zh-TW / ja: heading sizes ×0.75 (h1 3.2rem max; ruled-line pitch follows the CJK line-height 1.4 → recompute `--tp-rule` from the computed line height), body line-height 1.85, letter-spacing .04em on CJK body (tok b JP 0.8 px), no italic on CJK (ghost words stay Latin); fr/de `hyphens: auto` on body and h2/h3 (never on h1 inside the memo, buttons, or ghost words). The memo's ruled lines use a CSS custom property `--tp-rule` equal to the h1 line height in every locale so text always sits on the lines.

---

## 8. Fixed facts (brand.md must match; identical in every language)

- **Name / place:** Tsuzuri Partners — lifecycle letters for subscription publishers. Studio: **3 Ledger Yard, Lindwater** (fictional town; stage-a's "Rotterdam" replaced by a fictional place so no real street address is implied). Founded **2017** by **Noor Vandermeer** and **Callum Achebe**. **7** people. At most **6 publishers** in active engagements at a time.
- **Audience:** subscription publishers with 5,000–200,000 paying readers — regional news weeklies, magazines (print + digital), paid newsletters — whose automated letters stop after the welcome.
- **Tone:** warm, plain, editorial; first person plural; small jokes allowed, no hype; never promises opens, renewals or revenue.
- **Offer / first step:** **Letter audit** — we read your last **90 days** of automated letters before the call; **30 minutes** on a call, **Tuesday or Thursday, 10:00–16:00 CET**; a **two-page written audit within 5 working days**; **no fee**, no obligation.
- **The letter cycle (hero timeline + Method):** Day **0** Welcome · Day **3** First read · Day **14** Habit · Day **45** Pause · Day **90** Win-back. Cycles: **Welcome** Day 0–13, **4 letters** (Day 0, 1, 3, 7) · **First month** Day 14–44, **4 letters + 2 variants** (Day 14, 21, 30, 40) · **Win-back** Day 45–90, **3 letters** (Day 45, 60, 90). Total **11 letters, 90 days**.
- **How we work (5 steps, Method page, horizontal line):** 1 Letter audit (30 min, free) → 2 Inbox review (week 1) → 3 Writing (weeks 2–9; two read-aloud rounds with your editor) → 4 Build and test in your sending tool (weeks 10–11) → 5 Hand-over and day-90 review (week 12 + day 90).
- **Price list (7 rows; € per publication, excl. VAT):**
  | Engagement | What you get | Time | Price |
  |---|---|---|---|
  | Letter audit | 30-minute call, two-page written audit | 1 week | No fee |
  | Inbox review | every automated letter read, a reader-journey map, list of gaps | 1 week | €2,400 |
  | Welcome cycle | 4 letters written, built and tested (Day 0–13) | 4 weeks | €6,800 |
  | First-month cycle | 4 letters + 2 variants (Day 14–44) | 5 weeks | €7,200 |
  | Win-back cycle | 3 letters for readers who go quiet (Day 45–90) | 4 weeks | €5,400 |
  | Full letter cycle | inbox review + all three cycles (11 letters), style guide, day-90 review | 12 weeks | €19,800 |
  | Keep writing | 2 new letters a month + a monthly read-through | monthly, min. 3 months | €1,900 / month |
  Separately the four paid engagements total **€21,800**; the full cycle is **€19,800**. Payment 50 % at start, 50 % on hand-over, 14 days. Sending-tool fees are paid by the publisher.
- **People (7):** **Noor Vandermeer** — founding partner, lifecycle strategy (lead, The Lantern Weekly) · **Callum Achebe** — founding partner, editorial letters (lead, Fieldnote Quarterly) · **Ines Moreau** — partner, reader segments and data (lead, Brightwell Kitchen Letters) · **Priya Raman** — senior writer, welcome and habit letters · **Tomasz Ilić** — deliverability and sending-tool builds · **Lucía Herrera** — editor, style guides and read-aloud rounds · **Ade Okonkwo** — audit desk and scheduling. Home names Vandermeer/Achebe only in H8 ("Your audit is read by Noor or Callum").
- **Cases (3; fictional publications):**
  1. **The Lantern Weekly** — regional news weekly, digital subscriptions; silence after a single welcome letter; **Welcome + First month, 8 letters, 10 weeks**; editor **Mara Lindqvist** (quote on home). Lead: Noor Vandermeer, writer Priya Raman.
  2. **Fieldnote Quarterly** — print-and-digital nature magazine; lapsed readers never written to; **Inbox review + Win-back, 3 letters, 5 weeks**. Lead: Callum Achebe.
  3. **Brightwell Kitchen Letters** — paid recipe newsletter; good letters, no schedule; **Full letter cycle, 11 letters, 12 weeks**. Lead: Ines Moreau, builds Tomasz Ilić.
  No open-rate, churn, revenue or growth figures anywhere.
- **Hours:** studio Mon–Thu 09:00–17:30, Fri 09:00–13:00 (CET); audits Tue & Thu 10:00–16:00; replies within **2 working days**.
- **Contact:** audit@tsuzuri-partners.example (Letter audit fallback, newsletter fallback); hello@tsuzuri-partners.example (Contact fallback); +00 10 5550 4417. Lindwater Central station, 5 minutes on foot.
- **Newsletter:** "**The Second Letter**", **monthly, first Tuesday, 08:00 CET**: one real-world-style lifecycle letter rewritten (invented publications), before and after, with notes.
- **A day at the studio (brand.md "day"):** 09:00 audit requests read, letters printed · 10:00 audit calls (Ade books, Noor or Callum talks) · 12:30 lunch, no screens · 14:00 writing block, no meetings · 16:30 read-aloud of the day's drafts (Lucía chairs) · 17:30 studio closes.

---

## 9. Scroll effects & parallax

Three sp effects: **reveal-up (+ stagger)**, **parallax**, **count**. Copy sp-scroll unchanged; style.css sets only `.sp-reveal { --sp-dist: 24px; --sp-dur: .5s; --sp-ease: cubic-bezier(.4,.4,0,1); }` (tok(g) rckt appear 0.5 s, 20–30 px). The slab settle is theme CSS (load keyframes on decorative spans), hover is CSS.

| Effect | sp-* class | Block | Source (reference) | Trigger / time / easing |
|---|---|---|---|---|
| **Parallax — hero inset (required)** | `sp-parallax` on `figure.tp-inset__clip` (un-rotated, `overflow: clip`); moving element = its direct `img` (img-01); sheet, eyelet, slabs, ghost word and all text are outside the clip | H1 | rckt has no scroll-linked motion (tok g); added by house rule — the paper-on-desk depth (sheets at different heights) becomes the picture drifting inside its sheet | CSS scroll-driven `animation-timeline: view()`, sp-scroll.js IO fallback; **`--sp-par: 6%`** desktop, **5 %** < 782 (kept on mobile; shift ≥ 6 px both); linear |
| **Parallax — day-30 band** | `sp-parallax` on `tp-band` with `.sp-parallax__layer` (img-09); memo tag is a sibling outside the layer | H5 | same | **`--sp-par: 10%`** desktop, **8 %** < 782; linear |
| Parallax — inner heads | `sp-parallax` on each inner head's inset clip box | inner heads | same | `--sp-par: 6%` (5 % mobile) |
| Reveal up | `sp-reveal sp-reveal--up` on **un-rotated wrappers** | H2 text column + inbox sheet wrapper (2), H3 slab wrappers (3), H4 note wrapper (1), H7 ledger (1), H8 slab wrapper (1) | rckt `appear → appear-active`, once, unobserve (tok g) | IO once, **0.5 s**, `cubic-bezier(.4,.4,0,1)`, 24 px |
| Reveal + stagger | parent `sp-stagger`, children `sp-reveal sp-reveal--up` | H4 case frames (3) | same | 0.12 s step |
| Count | `sp-count` on the day numbers (`Day <span class="sp-count">45</span>`) | H1 timeline (no reveal), Method timeline | rckt has none; the timeline is the plan's hero_footer | IO once, 1.2 s easeOutCubic; final string restored |
| Slab settle (not sp) | `@keyframes tp-settle` on `span.tp-slab*` and the memo sheet only (rotate from final+4° to final; **no opacity**) | H1 | rckt appear settle | on load, 0.5 s `cubic-bezier(.4,.4,0,1)`, once; only under `html.sp-js:not(.sp-no-motion)` inside `@media (prefers-reduced-motion: no-preference)`; never in the editor |
| Hover (not sp) | CSS | buttons, disc arrows, tag, case frames (outline → 2 px) | rckt hover | 0.3 s `cubic-bezier(.4,.4,0,1)`, `transition-delay: 0s` |

- **No reveal in the hero**, on forms (Letter audit, Contact, The Second Letter, footer newsletter row), price ledgers, FAQ, legal text, timeline.
- `.sp-reveal` on home: 2 + 3 + 1 + 3 + 1 + 1 = 11, in 5 of 8 blocks (≤ 60 % ✔).
- Verify with `check-parallax.mjs` (≥ 6 px desktop and mobile, 0 under reduced motion; ≥ 3 reveals hidden before entering, back in place after, no transparent leftovers).

---

## 10. Images (16 illustrations; one STYLE for all)

**Imagery: illustration** (stage-a IMAGERY = illustration). **Style reference: rckt.jp service-slab illustrations — generated by us, never copied, traced or edited from the reference; none of its characters, scenes, compositions or logo.** Generate with `IMAGE_STYLE="<STYLE>" scripts/grok-image.sh out.webp "<subject>"`, one at a time, all with the exact STYLE below.

STYLE: `Flat vector editorial illustration, thin 1.5px ink-navy (#0B0D2B) outlines with a slightly irregular hand-drawn line, flat fills only in three colours — night navy #0B0D2B, sunflower yellow #F5BD1F and white — plus the plain ground colour named in the subject, no gradients, no shading, no shadows, no texture, no 3D, small full-figure people and simple objects (letters, envelopes, mailboxes, phones, laptops, calendars, mugs, plants), generous empty space with at least 15% clear margin on every side, high-key and bright, calm friendly mood, diverse adults in modern casual clothes, international neutral modern setting, no Japanese elements, no text, no letters of the alphabet, no numbers, no legible writing on any paper or screen, no logos, no brand marks.`

| id | Subject / composition (ground) | Ratio / px | Used on (★ = home) |
|---|---|---|---|
| img-01 | **KV:** one editor at a desk marking a printed letter with a sunflower pen; laptop with a blank inbox list, three envelopes with small sunflower dots, a mug and a plant; figure in the middle-left, objects to the right (pale grey #F0F0F0 ground) | 1.27:1, 1600×1260 | ★ H1 inset |
| img-02 | A tall pile of unopened envelopes on a desk, one reader peeking over it holding a phone, small sunflower dots on the envelopes (white ground) | 4:3, 1600×1200 | ★ H2 sheet; About |
| img-03 | **Welcome:** a reader at an apartment door picking up a letter from the mat, a phone glowing in the other hand, a small welcome bouquet; figures white and sunflower with white outlines (**solid night navy #0B0D2B ground**) | 1.19:1, 1428×1200 | ★ H3 slab A; Method |
| img-04 | **First month:** a reader with coffee at a kitchen table reading a letter on a tablet, a wall calendar with a few squares filled sunflower (white ground) | 1.19:1, 1428×1200 | ★ H3 slab B; Method |
| img-05 | **Win-back:** a reader on a park bench, an envelope folded as a paper plane gliding back toward them along a dashed path; figures ink and white (**solid sunflower #F5BD1F ground**) | 1.19:1, 1428×1200 | ★ H3 slab C; Method; Fees head |
| img-06 | Case Lantern: a small newsroom, two editors at a corkboard pinning printed letters in a row from left to right (white ground) | 4:3, 1600×1200 | ★ H4 frame 1; Cases |
| img-07 | Case Fieldnote: an editor at a field desk by a window packing magazines into envelopes, binoculars and a fern on the desk (white ground) | 4:3, 1600×1200 | ★ H4 frame 2; Cases |
| img-08 | Case Brightwell: a cook-writer at a kitchen counter typing on a laptop between bowls and a bread loaf, a letter drafting on a stand (white ground) | 4:3, 1600×1200 | ★ H4 frame 3; Cases |
| img-09 | Wide band: a long low row of small houses and flats, each with a mailbox; tiny letters travelling along a thin dashed line from a studio window on the left to doors along the street; lots of sky (pale grey #F0F0F0 ground) | 3:1, 2000×667 | ★ H5 band; About |
| img-10 | The audit call: two people on a video call seen from one side — one at a desk with printed letters and a sunflower pen, the other on the laptop screen as a simple flat shape; a small sand timer (**solid night navy ground**, white and sunflower figures) | 1.19:1, 1428×1200 | ★ H8; Letter audit head |
| img-11 | The studio team: five people around a long table editing printed pages with sunflower pens, one standing reading aloud (pale grey ground) | 3:2, 1600×1067 | About head; People head |
| img-12 | Hands writing a letter draft with crossed-out lines (marks only, no legible words), a sunflower pen, a cup (white ground) | 3:2, 1600×1067 | Method head; post 1 |
| img-13 | A person pinning cards on a wide 90-day wall plan with three coloured bands (navy, sunflower, white cards) (pale grey ground) | 3:2, 1600×1067 | Method; post 3 |
| img-14 | The studio entrance: a small brick building with a large wall mailbox, a bicycle and a potted tree, a sunflower door (pale grey ground) | 3:2, 1600×1067 | Contact head; Letter audit |
| img-15 | A sunflower envelope sliding into a door's mail slot, a hand letting go (white ground) | 3:2, 1600×1067 | The Second Letter head |
| img-16 | Two people comparing two printed letters side by side on a table with sticky notes and arrows between them (white ground) | 3:2, 1600×1067 | Cases head; Fees; post 2 |

16 illustrations (within 12–18). **Home uses 10 (★ img-01 … img-10, all distinct).** Each webp ≤ 300 KB, ≤ 2000 px; 0 cut-outs. Inspect each with Read; regenerate on any text/letters/numbers, logos, broken hands, gradients/shading, extra colours, or style drift (line weight, palette). The navy- and sunflower-ground images must have the ground colour exactly matching the slab (sample and correct to #0B0D2B / #F5BD1F if off) so the illustration sits flat on its slab. People page uses monogram boxes, not illustrations.

---

## 11. Responsive rules

- **390 first screen:** no vertical or rotated decorative text, no absolutely positioned labels over text or illustration (§3 mobile); ghost words, scribble arrow, sliver and tag hidden; the memo and inset sheet keep a small tilt (±1.5°) in flow. No horizontal overflow at 390, 800, 1280: `html, body { overflow-x: clip }` and every section with slabs `overflow: clip` (slabs extend past the viewport by design).
- **Slabs < 960 px:** full width (container − 0), tilt reduced to ±1.5°, illustration above text (stacked), padding 32 24, title 2.25rem; overlap between slabs 0, gap 48; outline duplicate kept (offset 8 px). < 782: eyelet 20 px.
- H2: sheet below the text, full width, tilt 2°. H4: note full width (tilt −1°), case frames 1-up with margin-top 72 between them (raised thumbnails need the room). H5: band 320 tall, memo tag bottom-left in flow at the band's foot (position static below the band at < 600 px — never over the illustration on mobile). H7: title row stacks above the ledger, rows auto height, title wraps to 2 lines. H8: slab stacked, illustration below text, button full width.
- **Price ledger** (home H6 and Fees) at ≥ 782 px: **full container width (1280, or the content width)**, 4 columns, price column `white-space: nowrap; text-align: right; width: 1%`, "What you get" wraps; never clipped at 800 or 1280. **Every table at < 782 px stacks**: each row becomes a block — engagement (1.125rem/700) with the price right-aligned on the same line (nowrap), then "What you get" and "Time" as two lines (0.9375rem); dashed rule between rows.
- Timeline < 600: 5 columns kept, labels 0.75rem; < 360: 2-line labels allowed, no scroller.
- Header: full menu ≥ 1100; 782–1099 menu gap 18 and 0.9375rem; < 782 wordmark + toggle overlay. Footer < 782: slab full width with slant 32 px, address sheet below it (tilt −4°), newsletter row stacked.

---

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)

- Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, its CSS and editor JS unchanged to `assets/`; `require` in functions.php. Each form is its own dynamic block via `shippress_form_slot`; **never in the first screen** of any page (on Letter audit, Contact and The Second Letter the form sits after the page head, the slab/intro block); **never inside a rotated sheet** (forms are always un-rotated, on a white sheet with a 1 px #0B0D2B border, the outline duplicate allowed behind); **no sp-reveal** on any form or its wrapper.
- **Letter audit page** (`#audit-form`, after the navy facts slab) and **Contact page** (after the address sheet): `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`, `$fallback` = `ob_start()`-buffered literal navy tag-button markup: Letter audit → "Email the audit desk" → `mailto:audit@tsuzuri-partners.example?subject=<forms_contact_subject>`; Contact → "Email the studio" → `mailto:hello@tsuzuri-partners.example?subject=<forms_contact_subject>`. Never a link to /contact/. Recommended plugin form fields (CF7/WPForms): name, publication, your role (select: subscriptions / editorial / marketing / founder / other), email, paying readers (select: under 5,000 / 5,000–20,000 / 20,000–100,000 / over 100,000), sending tool (text), "What happens after your welcome letter?" (textarea), preferred day (radio: Tuesday / Thursday), message, consent checkbox (privacy link).
- **The Second Letter page** (standalone newsletter page) and the **footer newsletter row** (every page, above the sunflower slab; white sheet, 1 px #0B0D2B border, un-rotated, outline duplicate offset 10 px at −1°, padding 40 48, grid 5/7: left "The Second Letter" Hanken Grotesk 1.75rem 600 + "One lifecycle letter, rewritten, on the first Tuesday of each month." 0.9375rem; right the slot): `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'audit@tsuzuri-partners.example', 'label' => <t>('forms_email'), 'submit' => <t>('forms_subscribe'), 'notice' => <t>('forms_mail_notice'), 'subject' => <t>('forms_mail_subject') ) )` (theme's real translation helper). Without plugins: required `type=email` + submit ("Subscribe"), native mailto POST with the entered address, notice "This opens your email app to send the request. You are not subscribed until we reply." MailPoet (explicit id) / Mailchimp for WP first; CF7/WPForms only via an explicit newsletter form id. Home has no separate subscribe block (the footer row covers it, below the fold).
- **Tokens** (style.css maps theme.json tokens to `--sp-form-*`):
  - Light (white sheet / pale ground): `--sp-form-surface #FFFFFF`, `--sp-form-text #0B0D2B`, `--sp-form-border #0B0D2B` (1 px, tok d outline), `--sp-form-accent #0B0D2B`, `--sp-form-on-accent #FFFFFF`, `--sp-form-focus #F5BD1F` (3 px outline, 2 px offset — visible on white and pale), `--sp-form-radius 0` (paper, tok d).
  - Dark (any form on navy): surface #FFFFFF, text #0B0D2B, border #FFFFFF, accent #F5BD1F with on-accent #0B0D2B, focus #FFFFFF 3 px outline 2 px offset; labels and notices rgba(255,255,255,.88).
  - Error: #B3261E text + 1 px border + 2 px left rule on light / #FFB4AB on dark, message 0.875rem under the field. Success: #0B0D2B on #FFFFFF with a 4 px #F5BD1F left rule (light) / white text with a 4 px sunflower rule (dark).
  - Inputs 52 px tall, Albert Sans 1rem, radius 0; labels 0.875rem/600 above the field; textarea min 160 px; checkbox/radio 20 px `accent-color: #0B0D2B`; select with a 10 px ink chevron; submit = navy tag button (§7, with eyelet). Scope CSS to plugin classes (CF7, WPForms, MailPoet, MC4WP, Jetpack) and `.sp-newsletter-fallback`; no global form/input selectors. Test light and dark, 390 and desktop, with real CF7 (no submission).
- **i18n (five languages, semantic keys in inc/i18n/en.php, extract with `L10N_SEMANTIC=1`):** `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email`, `forms_contact_subject`, `forms_name`, `forms_publication`, `forms_role`, `forms_readers`, `forms_tool`, `forms_after_welcome`, `forms_day`, `forms_message`, `forms_consent`, `forms_error_required`, `forms_error_email`, `forms_success`, `forms_audit_email` ("Email the audit desk"), `forms_studio_email` ("Email the studio"), `tag_start_here`, `tag_aria`. Localise (not translate literally) in zh-TW, ja, fr, de, including dynamic block attributes. Pass `form-runtime-check.php` in five languages and `repo-gates.sh forms`.

---

## 13. Home acceptance checklist

1. Header over the hero: white wordmark on the navy slab top-left, **one** menu right (About · Method · Cases · Fees · People · Notes · Contact) + language switcher; not fixed.
2. Pale #F0F0F0 desk with three tilted slabs (navy top-left, big sunflower top-right, sunflower sliver left), radius 0, no shadows.
3. White ruled memo card (−3°, eyelet, outline duplicate) with the h1 **sitting on the ruled lines**, sunflower ellipse around "welcome", sunflower wave under "the rest."
4. **Inset card** right: white sheet (+2°, eyelet) with img-01 — not full-bleed, pale desk visible around it; parallax 6 %.
5. Ghost "and then?" (≥ 4.5rem light italic, rotated) on the sunflower slab, partly under the sheet; ink scribble arrow toward the memo.
6. Lede + navy tag button "Book a letter audit" + disc link, on pale ground, un-rotated.
7. Timeline at the hero foot: 1 px ink line, 5 eyelet nodes (Pause sunflower), Day 0 · 3 · 14 · 45 · 90 counted; visible at 1440×900 (labels end ≤ 880).
8. Navy "Start here" tag fixed bottom-right with sunflower curl (≥ 1024 only).
9. H2 problem: 3 paragraphs beside a tilted inbox sheet with ghost "unread".
10. H3: three overlapping eyelet slabs navy / white / sunflower, alternating x and tilt, outline duplicates visible, illustrations on matching grounds.
11. H4: editor's note memo with ghost "day 30" + three outline case frames with **raised** thumbnails.
12. H5: parallax illustration band with a tilted memo tag (tag not moving).
13. H6: dashed price ledger full width, 7 rows, price column nowrap right-aligned; numbers identical to §8 and the Fees page; €19,800 / €21,800 line.
14. H7: dashed Notes ledger with "View all" circle arrow; H8 navy audit slab with sunflower button; footer = newsletter sheet (works without plugins) + slanted sunflower slab + tilted outline address sheet.
15. 10 distinct illustrations on home, same STYLE, no repeats, no cut-outs; first-screen saturation ≤ 40 % (cap 55 %).
16. auto-gates pass at 390/800/1280; check-parallax passes desktop + mobile; reduced motion / no-JS / `?sp-static` show everything; slabs keep their tilt with reveal finished (tilt on inner element); 390 first screen has no vertical/absolute labels.
17. "Book a letter audit" wording identical everywhere (hero, H8, tag aria-label, Fees, Letter audit page).

---

## 14. Similarity table (target ≈ 80 %; values from `reference-tokens.md`)

| Dimension | Reference (token) | This theme |
|---|---|---|
| Ground | #F0F0F0 ≈ 58 % (a) | #F0F0F0 ≈ 55 % |
| Ink | #010223 (a) | #0B0D2B (+3.6 % L) |
| Accent | sunflower #F5BD1F ≈ 19 % first screen (a) | #F5BD1F ≈ 30 % first screen (inset composition adds a larger slab); plan #E6A100 only hover/strokes |
| White / body text | #FFFFFF ≈ 10 %; #333333 (a) | #FFFFFF ≈ 12 %; #333333 |
| First-screen saturation | 25.9 % (a) | target ≤ 40 %, cap 55 % |
| Header | logo x 40 white on navy slab, 8 text links right 16/400, no pills (b)(f) | wordmark x 40 white on navy slab, 7 links + language right 16/500, no pills |
| Hero | ruled memo card −8°, eyelet, headline on rules, hand circle + wave, slabs, ghost word, scribble arrow, "ask us" tag (e)(f) | ruled memo −3°, eyelet, h1 on rules, circle + wave, 3 slabs, ghost word, scribble arrow, "Start here" tag; + inset illustration sheet and timeline (plan fingerprint) |
| Display type | Work Sans 600 56/78, sentence case (b) | Hanken Grotesk 600 56/67 (3.5rem/1.2); hero 68/81.6 |
| Hero headline | JP mincho 40/56 on memo (b) | Hanken Grotesk 600 4.25rem/1.2 (sans per row) |
| Ghost word | serif italic ≈ 120 px, −20°, white 50 % on sunflower / sunflower on pale (b)(f) | Albert Sans 200 italic 72–96 px, −14…−20°, white 55 % on sunflower / sunflower on pale |
| Body | 16/25.6 400, ls .8 px JP (b) | 16/25.6 400 (long-form 17/29.75), CJK ls .04em |
| Container / text widths | gutters 76–80, text blocks 430–660 (c) | gutters 80, container 1280, text blocks 520–660 |
| Section rhythm | one slab per screen, 240–480 ground between (c) | one slab or sheet per screen, 200 between |
| Slabs | ≈ 990 × 530, −4…+5°, radius 0, no shadow, eyelet, 1 px outline duplicate 10–14 px (c)(d)(f) | 1000 × 520, −3…+3°, radius 0, no shadow, 26 px eyelet, 1 px outline duplicate 12–18 px |
| Slab illustration | right 45–55 %, ≈ 1.19:1, flat 2-colour + white on slab ground (e) | right/left 48 %, 1.19:1, navy/sunflower/white on matching ground |
| Case frames | outline 1 px, thumbnail raised 63 / inset 33, 4:3 (d)(e) | outline 1 px, raised 64 / inset 32, 4:3 |
| News ledger | title x 80, ledger x 404→1364, rows 90 px, dashed 1 px 4/3 (c)(d) | identical geometry; also used for the fee ledger |
| Footer | sunflower slab −4° slant, 400 tall, outline address sheet ≈ −14° (f) | sunflower slab slant 64 px over 53 % width, ≈ 420 tall, outline address sheet −14° |
| Radius / shadow | 0 / none (d) | 0 / none everywhere (forms included) |
| Buttons / links | text + 32 px disc arrow; navy tag 220 × 70 (f) | text + 32 px disc arrow; navy tag 220 × 70; primary = navy tag-style button with eyelet |
| Imagery | flat vector, thin ink line, navy/sunflower/white, tiny people, no gradients (e) | same STYLE (§10), self-generated, publishing/letter scenes |
| Motion | appear once, 0.5 s `cubic-bezier(.4,.4,0,1)`, hover 0.3 s, no parallax (g) | reveal-up 24 px 0.5 s same easing, hover 0.3 s same easing, slab settle on load 0.5 s; parallax 6 % / 10 % added (house rule); count on timeline |
