# Design spec — Shitagaki Desk (shitagaki-desk, plan row b54-4)

Landing theme (type `landing`, track personal-brand) for an independent proposal writer who reviews competition and bid drafts for architecture firms. Home = one long conversion page with an anchor menu and ONE repeated CTA: "Send a draft for review". Five languages: en, zh-TW, ja, fr, de.

- Reference (primary): https://www.libretto-works.com/ — quiet small studio page: white ground, serif caps stepped display lines, hairline vertical-label openers, staggered work tiles, one deep ink band, outline pill CTA, parallax photo band.
- Secondary: https://words-inc.co.jp/ — an editor placed beside the client: hairline-ruled "problem → answer" rows, dark chapter cards with circle arrow. Its line illustrations are NOT used.
- Imagery: **photo** (documentary). Real-photography STYLE string below. No illustration.
- Tokens: every number below is taken from `brand/reference-tokens.md` (cited as `tok(a)…tok(g)`). Photos and copy are our own; no reference assets, text or logo.

---

## 1. Signature techniques (3, all obvious at first glance)

### T1 — Stepped serif display caps with one hairline (libretto-works.com hero)
- Reference: "DESIGN / BEYOND / FORM." in Cinzel caps ~64px / 70px line-height, three lines each indented ~120px further right, then a short 1px grey hairline (~150px) under the last line. `tok(b)`, `libretto-first-0.png`.
- Ours (home hero, directly below the photo strip): the writer's desk name in two stepped lines, **"SHITAGAKI" / "DESK."**, Newsreader 400, uppercase, letter-spacing .04em, `font-size: clamp(2.75rem, 6vw, 4.5rem)`, line-height 1.1 (70/64). Line 1 starts at container left; line 2 is indented `clamp(48px, 9vw, 128px)`. A 1px hairline `#1A1A1A` at 25% opacity, 150px wide, 20px under line 2, starting at line 2's left edge.
- Shape/contrast that must NOT be softened: dark ink caps on pure white, real size (≥4.25rem at 1280+), visible stagger (≥96px at 1280). Never centred, never one line, never reduced to a heading size.
- Inner pages: every inner page head (About, Reviews, Process, Fees, Drafts, Journal, Contact, Newsletter) uses the same two stepped lines at `clamp(2.25rem, 4.5vw, 3.5rem)` with the same hairline (e.g. "THE / WRITER.", "A REVIEW / WEEK.", "FEES / & TERMS.", "MARKED / DRAFTS.").

### T2 — Top hairline + vertical rotated label opener, body column offset right (libretto-works.com About/Works/Services)
- Reference: a ≈160px 1px hairline above the opener; under it at the left a rotated vertical label pair (Latin small caps 10–11px + vertical serif heading ~20px); the body copy column starts far right (≈61% on About, x≈320 inside the dark band). `tok(c)`, `tok(f)`, `scroll-libretto-about.png`, `scroll-libretto-dark.png`.
- Ours (every home section after the hero: Letter, What a review returns, Marked drafts, A review week, Fees, Questions, Close): a 2-column opener grid `grid-template-columns: 200px 1fr` (≥1024px). Left cell: 160px × 1px hairline at top, then the label pair: Latin small caps (Nunito Sans 11px, tracking .084em, uppercase, `writing-mode: vertical-rl`) + section title in Newsreader 20px/32px `writing-mode: vertical-rl` (in zh-TW/ja the title is real vertical CJK; in en/fr/de Latin rotated). Right cell: content starts at 34% of container on Letter/Fees (≈ the 61% optical offset of the reference against the full viewport).
- Label text is written in block markup (editable), never CSS `content:`.
- Must not be softened: hairline really 160px, label really vertical on ≥1024px, generous left gutter.
- 781px and below: label becomes horizontal small caps above the hairline (no rotation, no absolute positioning). Same on 390px.
- Inner pages: About, Process, Fees, Drafts, Reviews all open each section with the same opener.

### T3 — Outline pill + bracket-arc CTA + circle-arrow ruled rows on one deep band (libretto-works.com services band + words-inc rows)
- Reference: header CONTACT pill 152×40, radius 9999px, 1px ink border, 12px caps tracking .07em; a centred bracket button `( label → )`; the single deep band `#121119` holding ruled service rows `(01)` with 28px outline circle chevron links. words-inc: problem → answer rows divided by hairlines. `tok(d)`, `tok(f)`, `scroll-libretto-dark.png`, `scroll-words-before.png`.
- Ours:
  - Header pill "Send a draft" 152×40 (auto width allowed in de/fr), 1px `#1A1A1A`, radius 9999px, Nunito Sans 12px uppercase tracking .07em.
  - The repeated CTA everywhere else is the bracket button: `( Send a draft for review → )` — text button, Newsreader 18px, thin parentheses drawn as two 1px arc borders (`border-left`/`border-right` on a 56px-tall pseudo box with `border-radius: 50%` vertically) — no fill, ink on white / white .4 on dark.
  - "What a review returns" = THE one deep band `#121119`, full width, 4 ruled rows `(01)`–`(04)`: left column = what the jury read (words-inc "problem"), right column = what comes back (answer); row end = 28px outline circle with chevron + underlined "See a sample page" label. Row dividers 1px rgba(255,255,255,.2).
- Must not be softened: only one deep band on home (≈18% of page height, as reference); pill is outline, never filled; circle 28px outline.
- Inner pages: Reviews page repeats the deep band with all 6 services as rows; Fees, Process, Drafts, About end with the bracket CTA; Contact uses the pill style for the mailto fallback button.

(T4 support, small: staggered draft tiles of three sizes with hairline chips — Marked drafts block and Drafts page.)

---

## 2. Key visual concept

### (1) Reference first screen — concept, story, motion
libretto-works.com opens on a white page: a left rail of six small hairline menu words, three stepped lines of serif caps "DESIGN / BEYOND / FORM." walking right and down, and a tall portrait photo of a person walking (motion-blurred) through a plant-filled concrete studio, overlapping the last line. Tiny caps caption micro-text, outline CONTACT pill and "MENU ●" at the top right. The story: a small studio that goes "beyond form" — it finds the essence first, then shapes how a company speaks. Signature motion: photos and lines rise ~60px and fade in as they pass; photos parallax at 8–15% of scroll; vertical labels stay still while text scrolls; a huge thin caps marquee runs below the hero.

### (2) Our transformation — proposal writer for architecture firms
Same quiet white page, same "essence before form" story told as **a draft becoming a letter**. The motion-blurred studio portrait becomes a **framed horizontal strip window of documentary photographs of marked-up drafts** (redlined page, tracing paper overlay, white site model on a desk, pin-up wall in a crit room) that slowly drifts sideways — the movement of the walking figure translated into drafts passing across the desk. The stepped serif caps become the writer's desk name "SHITAGAKI / DESK." set *below* the strip. The tiny caption micro-text becomes the **info bar**: the next review window and places left, with the outline pill CTA. Same image type (documentary daylight photography), same composition logic (large photo + stepped caps + micro-captions + outline pill), same motion concept (slow lateral movement + parallax later on the page).

### (3) KV checklist (all implemented and visible in the first screen at 1280×800 and 390×844)

| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Tall motion-blurred portrait photo in studio | Framed strip window: 4 abutting documentary photos of drafts, 1px `#1A1A1A`/25% frame, radius 0 | Hero top, full container width, height `clamp(220px, 44vh, 400px)` | `sp-marquee` drift left, 60s linear (`--sp-marquee-dur:60s`), paused under reduced motion / `?sp-static` | strip-redline, strip-tracing, strip-model, strip-pinup |
| 2 | Stepped serif caps + hairline | "SHITAGAKI" / "DESK." stepped, 150px hairline | Directly below strip, left | none (hero gets no reveal) | — |
| 3 | Small caps micro-caption beside the photo ("WE ARE A CREATIVE STUDIO…") | Caption at right of the name: Nunito Sans 11px caps tracking .084em, 4 lines: "PROPOSAL WRITING FOR ARCHITECTURE / ONE WRITER, ONE DESK / ROTTERDAM / EN · FR · DE" + one 2-sentence lead in 17px | Right of name, column starting at 61% | none | — |
| 4 | Small "LW — 016" vertical index line beside the photo | Index line at the strip's top-left corner: "SD — 2016" with a 40px hairline, horizontal (not rotated) | Overlapping strip frame top-left, inside the frame padding (static, not absolute on mobile) | none | — |
| 5 | Outline CONTACT pill + MENU dot | Header pill "Send a draft" + in info bar the bracket CTA `( Send a draft for review → )` | Header right; info bar right | hover .3s | — |
| 6 | Caption block at the foot of the first screen | Info bar (see §3) | Bottom of first screen, hairline top border | none | — |

Every image in column "Image" is in §9.

---

## 3. First-screen composition

**hero_composition: strip · hero_text: below-photo · hero_footer: info-bar · hero_fingerprint: strip/below-photo/info-bar**

- **strip**: a framed horizontal photo window, NOT full-bleed. Container 1280px max, side padding 40px (20px on mobile). The window = 1px frame (rgba(26,26,26,.25)), 12px inner padding white, then an overflow-clipped track holding 4 photos (3:2 each, height `clamp(220px, 44vh, 400px)`, no gaps, radius 0). The track is a `sp-marquee` group (pattern contains a duplicated `aria-hidden="true"` copy); it drifts left at 60s/loop. Under reduced motion / static it shows the first 4 photos still (at 1280 ≈ 2.4 photos visible; the cut is fine — it reads as a strip). No text on the photos.
- **below-photo**: all text sits on white under the strip: grid `1.4fr 1fr` (≥1024px). Left: T1 stepped name. Right: micro-caption + lead ("I read your competition draft the way a jury will — once, quickly, tired — and send it back marked, with a cleaner letter on top.") 17px/1.75 `#1A1A1A`. Mobile: one column, name (2.75rem, line 2 indent 48px), then caption, then lead. No vertical text, no absolutely positioned labels anywhere in the first screen at 390px.
- **info-bar**: full container width, 1px top + bottom hairline rgba(26,26,26,.2), height 64px desktop, 4 cells divided by 1px hairlines: `NEXT REVIEW WINDOW` 11–15 January 2027 · `PLACES` 3 of 5 open · `TURNAROUND` 5 working days · CTA cell `( Send a draft for review → )` right-aligned. Labels Nunito Sans 11px caps tracking .084em `#6B7078`; values Newsreader 18px. Mobile: 2×2 grid, CTA cell full width below, 44px tap height.
- Header (top-bar, one menu only): wordmark "S H I T A G A K I   D E S K" Newsreader 15px letter-spacing .3em left; anchor menu (Letter · Returns · Drafts · Week · Fees · Questions) Nunito Sans 13px; pill right. Mobile: wordmark + pill + menu button (core navigation overlay).
- Fits 1280×800: header 88 + strip 352 + text block ≈210 + info bar 64. Saturation ≤6% (desaturated photos).
- Forbidden: full-bleed photo with overlaid headline; centred giant type; forms in the first screen.

---

## 4. Home blocks (order fixed)

| # | Block (anchor) | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 0 | Header | anchors + pill CTA | top-bar | — | 6 anchors |
| 1 | Hero strip (`#top`) | concept, name, next window | §3 | strip-redline, strip-tracing, strip-model, strip-pinup | lead 30 words + info bar |
| 2 | Letter (`#letter`) | who she is and why one desk | T2 opener; right column 3 paragraphs (≈170 words) at 34% offset; small portrait photo 4:5, 280px wide, staggered down 80px at far right | desk-writer | 3 paragraphs, signed "Hanne Ostrow" |
| 3 | What a review returns (`#returns`) | the offer, problem → answer | THE deep band `#121119`, T2 opener in white; 4 ruled rows (01–04): jury reads / you get back / circle-arrow link | — | 4 × (12 + 25 words) |
| 4 | Marked drafts (`#drafts`) | 3 case stories | T2 opener; staggered 2-column tiles of 3 sizes (large 16:10 left, medium 4:3 right offset +120px, small 3:2 left offset −40px) at x 0 / 52%, 80px gaps; caption: firm, year, type + hairline chips (Competition / Housing / Museum); 2-line "what changed" | case-school, case-housing, case-museum | 3 × 45 words |
| 5 | A review week (`#week`) | process, 4 steps | T2 opener; 4 horizontal columns with dot-on-hairline marker on one shared 1px line (tok(f) dot markers), day labels Day 1 / 2 / 3–4 / 5 | review-tray (photo 21:9 above the line, full container) | 4 × 30 words |
| 6 | Fees (`#fees`) | ledger | T2 opener; full-width ledger table: name / what's included / price (nowrap, right) | — (no photo, legal-quiet) | 6 rows |
| 7 | Questions + who it is for (`#questions`) | FAQ + fit | T2 opener; left 2 short "for / not for" lists, right 5 FAQ `details` rows divided by hairlines | — | 5 Q&A |
| 8 | Newsletter strip | early-access waitlist for review windows | band `#F4F5F6`, 2 cols: text left, `shippress_form_slot` newsletter right | — | 25 words |
| 9 | Close (`#send`) | final CTA | full-bleed parallax photo band, `sp-parallax`, white card (480px, 40px padding) at left with stepped "SEND / ONE DRAFT." + bracket CTA + `hello@shitagaki-desk.example` | jury-table | 35 words |
| 10 | Footer | address, hours, legal | 3 columns on white, hairline top | — | — |

Home image positions: 4 (strip) + 1 (letter) + 3 (drafts) + 1 (week) + 1 (close) = **10** (≥8). No photo repeats on home (marquee duplicate is aria-hidden of the same 4 and does not count as a new position).
Home copy ≥ 450 English words, ≥3 narrative paragraphs (Letter).
The CTA "Send a draft for review" appears: header pill, info bar, block 3 end, block 6 end, close (5 times, same wording, all link to `/contact/`).

### Comparison with recent themes

| Theme | Home order |
|---|---|
| Tsuzuri Partners | hero → proof → audit → cycle → band → inbox → fees → notes |
| Mondou Academy | hero → band → why → labs → mentors → outcomes → seats → fees → faq → waitlist → close |
| Keisho Advisors | hero → dock → question → advisers → briefing → cases → milestones → fees → notes → close |
| Zusetsu Studio | hero → specimen → case-stage → case-wall → services → process-band → people → letter → commission → fees → notes |
| **Shitagaki Desk** | **strip hero + name + info bar → letter → deep returns band → staggered marked drafts → review week → fee ledger → questions → waitlist → parallax close** |

Why it differs: none of them opens with a framed drifting photo strip and text below it; ours puts the personal letter second (no proof/band/specimen), uses one deep band as the offer (problem → answer rows) instead of a service card grid, shows cases as staggered tiles of three sizes (not a wall/stage), and every section opener is a vertical label + 160px hairline — none of the four uses rotated openers or stepped caps.

---

## 5. Inner pages (≥8; signature continuation marked)

| Page (slug) | Content | T1 | T2 | T3 | Photo |
|---|---|---|---|---|---|
| About — the writer (`about`) | Hanne's story since 2016, how she reads, the second reader and translator, studio day ("a daily routine": 9:00 cold reads, 13:00 redlines, 16:00 calls) | ✓ | ✓ | bracket CTA | about-window |
| Reviews (`reviews`) | all 6 services as deep-band rows with what you send / what you get / time | ✓ | ✓ | deep band + circles | interview-room |
| A review week / Process (`process`) | 4 steps, what to send (PDF, brief, deadline), confidentiality, file handling | ✓ | ✓ | bracket CTA | process-envelope |
| Fees (`fees`) | full ledger (same 6 prices), payment, cancellations, languages surcharge none | ✓ | ✓ | bracket CTA | fees-pencils |
| Marked drafts (`drafts`) | 3 case stories long form, staggered tiles | ✓ | ✓ | bracket CTA | case-* (re-used allowed on another page, not twice on one page) |
| Journal (`journal`, posts page, empty content) + article + category + tag | 4 posts: "Jury letters in one page", "Cutting a statement by a third", "Writing for a bilingual jury", "Before the interview" | ✓ (archive head) | — | — | news-notebook (post featured images: news-notebook, strip-tracing, fees-pencils, interview-room) |
| Contact (`contact`) | form slot + mailto fallback, address, hours, what to attach | ✓ | ✓ | pill fallback | contact-stair |
| Newsletter / waitlist (`newsletter`) | early access to review windows, one email a month | ✓ | — | — | newsletter-mail |
| Privacy, Terms, Thanks | legal text, plain; thanks = "Your draft is on the desk" + next steps | ✓ (small) | — | bracket back link | — |

T1+T2+T3 continue on ≥4 inner pages (About, Reviews, Process, Fees, Drafts, Contact).

---

## 6. Colour (from tok(a), ±0 unless stated)

| Role | Hex | Share | Source |
|---|---|---|---|
| Ground | #FFFFFF | ~64% | tok(a) ground |
| Ink text / lines / pill | #1A1A1A | ~6% | tok(a) ink |
| Deep band (one per page) | #121119 | ~16% | tok(a) deep band |
| Mist band (waitlist, footer note) | #F4F5F6 | ~6% | ours, neutral grey (not beige) |
| Secondary text | #6B7078 | ~3% | ours, ink at 60% on white (contrast 4.9:1) |
| Hairline | rgba(26,26,26,.2) light / rgba(255,255,255,.2) dark | <1% | tok(a) hairline |
| Red pencil accent | #B5392E | ≤1% | industry: redline marks only (current anchor underline, `(01)` numerals on dark band, focus outline on light). Reference has no accent; a proposal writer's mark is red pencil. |

- design-plan hex #24282E is not used as a surface; ink follows the reference #1A1A1A (closer than #24282E by >5% so reference wins per similarity rule).
- First-screen saturated pixels ≤ **6%** (min(30%, reference <6%)); photos graded to quiet neutral.
- theme.json palette slugs: `base` #FFFFFF, `ink` #1A1A1A, `deep` #121119, `mist` #F4F5F6, `muted` #6B7078, `line` #E1E3E6, `mark` #B5392E.

## 7. Type (font_direction: **serif**)

- Latin display/headings: **Newsreader** (variable, 400/500, roman + italic) — replaces Cinzel; set in uppercase with tracking .04em for T1 only, sentence case elsewhere.
- Latin body / UI / micro labels: **Nunito Sans** 300/400/600 (reference body is a light gothic 14px/300 — tok(b)).
- zh-TW display: `"Newsreader", "Noto Serif TC", serif` (Noto Serif TC subset bundled). zh-TW body: `"Nunito Sans", "PingFang TC", "Microsoft JhengHei", sans-serif` (system; must not include bundled zh or ja fonts — repo gate).
- ja display: `"Newsreader", "Noto Serif JP", serif` (subset bundled). ja body: `"Nunito Sans", "Hiragino Sans", "Yu Gothic", sans-serif`.
- All fonts via theme.json `fontFamilies` + `fontFace` (woff2 in assets/fonts, listed in theme-meta.json with licence OFL, names in readme.txt); editor = front end; copy `shared/inc/editor-lang.php` because style.css uses `:lang()`. zh/ja display size ≈0.75× Latin, body line-height 1.85; fr/de `hyphens:auto`.

| Token | Size / LH / weight | Source |
|---|---|---|
| display-xl (hero name) | clamp(2.75rem, 6vw, 4.5rem) / 1.1 / 400, caps .04em | tok(b) 64/70 Cinzel |
| display-l (inner heads, close) | clamp(2.25rem, 4.5vw, 3.5rem) / 1.12 / 400 | T1 scaled |
| h2 (row titles, case names) | 1.75rem / 1.3 / 400 | tok(b) dark-band title |
| label-vertical (section title) | 1.25rem / 1.6 / 400 | tok(b) 20/32 |
| h3 | 1.125rem / 1.6 / 500 | tok(b) 18/28.8 |
| body | 1rem (16px) / 1.85 / 300, tracking .03em | tok(b) 14/28/300 scaled to 16 for legibility |
| lead | 1.0625rem / 1.75 / 400 | — |
| micro caps | 0.6875rem (11px) / 1.5 / 600, tracking .084em uppercase | tok(b) 10px .084em |
| pill | 0.75rem / 1 / 600 tracking .07em | tok(d) |
Max font size in theme.json: 4.5rem (≥4.25rem).

## 8. Spacing, shape, decoration (tok(c), tok(d), tok(f))
- Container 1280 max (content 1100 for text blocks), side padding 40/20px; section padding `clamp(96px, 11vw, 160px)` top/bottom (tok(c) 120–160).
- Radius 0 on photos and tiles; pills 9999px; chips 0 radius 1px hairline, 10px caps. No shadows anywhere.
- Opener hairline 160px; T1 hairline 150px; numerals `(01)` Newsreader 12px; dot-on-hairline step marker: 7px ink dot on 1px line.
- Circle-arrow link: 28px outline circle 1px, 10px chevron, label underlined 1px offset 4px.
- Button hover: text slides 4px right .5s ease (tok(g)); colour transitions .3s.

---

## 9. Images (17, STYLE shared)

STYLE: `documentary photograph, natural window daylight, high-key quiet neutral grade, slightly desaturated, soft shallow depth of field, real paper and pencil textures, modern international studio, no legible text, no logos, no brands, no faces in focus`

| # | File | Subject / composition | Used on (page → block) | Home |
|---|---|---|---|---|
| 1 | strip-redline.webp | close top-down of a printed proposal page with red pencil marks and margin strokes (text illegible), 3:2 | Home → hero strip | ✓ |
| 2 | strip-tracing.webp | tracing paper laid over a floor plan, pencil and scale ruler, 3:2 | Home → hero strip; Journal post 2 | ✓ |
| 3 | strip-model.webp | white card site model on a desk beside stacked A3 boards, window light, 3:2 | Home → hero strip | ✓ |
| 4 | strip-pinup.webp | crit-room wall with pinned boards and sticky flags, slight angle, 3:2 | Home → hero strip | ✓ |
| 5 | desk-writer.webp | writer seen from behind/side at a window desk, hands on a draft, red pencil, 4:5 | Home → Letter | ✓ |
| 6 | case-school.webp | competition boards for a school spread on a table, flags on pages, 16:10 | Home → Drafts tile L; Drafts page case 1 | ✓ |
| 7 | case-housing.webp | bid binder for a housing cooperative fanned open, notes clipped, 4:3 | Home → Drafts tile M; Drafts page case 2 | ✓ |
| 8 | case-museum.webp | architect (back view) rehearsing at a table with boards, 3:2 | Home → Drafts tile S; Drafts page case 3 | ✓ |
| 9 | review-tray.webp | printed drafts stacked in a wire tray with a week planner, 21:9 | Home → A review week | ✓ |
| 10 | jury-table.webp | long empty jury-room table with laid-out boards and chairs, wide, 16:9 | Home → Close (parallax) | ✓ |
| 11 | about-window.webp | the studio desk by a tall window, wide, nobody, 3:2 | About → head | |
| 12 | interview-room.webp | small rehearsal room, chairs facing a pinned wall, 3:2 | Reviews → head; Journal post 4 | |
| 13 | process-envelope.webp | printed PDF pages, envelope and USB-free paper clip on desk, 3:2 | Process → head | |
| 14 | fees-pencils.webp | pencils, eraser, scale ruler, folded page, top-down, 3:2 | Fees → head; Journal post 3 | |
| 15 | news-notebook.webp | open notebook with illegible handwriting beside a coffee cup, 3:2 | Journal post 1; archive fallback | |
| 16 | contact-stair.webp | quiet stairwell to a studio door, daylight, 4:5 | Contact → side | |
| 17 | newsletter-mail.webp | envelopes stacked on a desk corner, 3:2 | Newsletter page | |
All ≤300 KB, ≤2000px, webp, no cut-outs, each read and regenerated if text/logos/odd hands appear. Same image never twice on one page.

---

## 10. Fixed facts (identical everywhere, all five languages)
- Brand: Shitagaki Desk — independent proposal writing for architecture firms. Founded 2016. Studio: Kadeweg 14, 3rd floor, Rotterdam (fictional address). Email hello@shitagaki-desk.example.
- Hours: Mon–Thu 09:00–17:00 CET (calls); Friday is a reading day, no calls. Reply within 1 working day.
- Review windows: monthly, 5 places, each 5 working days. Next: **11–15 January 2027, 3 of 5 places open**.
- People (8, fictional): Hanne Ostrow (writer, founder); Teodor Lind (second reader); Claire Morel (French editor); Jonas Albrecht (German editor); clients — Ruth Abernathy (Abernathy Lange Architects), Samir Haddad (Field Office Haddad), Lena Vogt (Vogt + Pires), Tomás Reyes (Atelier Reyes).
- Process (4): Day 1 Send (PDF, brief, deadline) → Day 2 Cold read (one pass, timed like a jury) → Days 3–4 Redline + rewritten jury letter → Day 5 45-minute call + clean copy.
- Fees (6, EUR, excl. VAT): Cold read €380 · Draft review (up to 12 pp) €950 · Competition package (up to 24 pp) €2,400 · Jury letter only €290 · Interview prep (script + 1 rehearsal) €720 · Year retainer (4 reviews) €3,200 / year.
- Cases (3): Abernathy Lange — primary school competition, 18 pages cut to 11 (2025); Vogt + Pires — housing cooperative bid, jury letter rewritten in three languages (2024); Atelier Reyes — museum extension interview script (2025). No outcome or win claims.
- Languages served: EN, FR, DE.

## 11. Scroll motion (sp-scroll, 3 effects)

| Effect | Where | Reference trigger / time / easing | Our setting |
|---|---|---|---|
| `sp-reveal sp-reveal--up` (+ `sp-stagger` on parents) | Letter paragraphs; returns rows (parent `sp-stagger`); draft tiles (parent `sp-stagger`); week columns; FAQ list container | libretto: jQuery scroll, fires at imgPos − vh + vh/8, translateY(60px)→0 + fade ≈0.8s ease-out (tok(g)); words-inc rows ≈0.7s ease-out | `--sp-dist: 28px` (cap 30), `--sp-dur: .8s`, default `cubic-bezier(.23,1,.32,1)`; stagger .12s |
| `sp-parallax` | Close block (and About head) | libretto `.parallax-img` moves at −0.08 / −0.15 × scroll, linear | see §12 |
| `sp-marquee` | Hero strip track (photos) | libretto huge thin caps marquee, CSS linear ~30s | 60s linear (slower: photos), duplicate group `aria-hidden` |
No reveal on: hero, info bar, fees table, forms, legal text, opener labels (labels stay still like the reference). Children of the marquee get no reveal.

## 12. Parallax (required)
- Block: Home → Close (`#send`): core/cover (full width, min-height 78vh desktop / 64vh mobile) with class `sp-parallax`, background image **jury-table.webp**, overlay `#121119` at 20%.
- Foreground: white card (static, not inside the moving layer) with stepped "SEND / ONE DRAFT.", 2 sentences, bracket CTA, email.
- `--sp-par: 10%` desktop, `--sp-par: 6%` at ≤781px (kept on mobile).
- Reference counterpart: libretto full-bleed studio photo band moving at −0.08…−0.15 × scroll (`scroll-libretto-photoband.png`).
- Second (inner): About head photo about-window in `sp-parallax`, `--sp-par: 8%`.
- check-parallax.mjs must show ≥6px delta desktop and mobile, 0 under reduced motion.

## 13. Responsive
- 390px first screen: strip height 220px, name 2.75rem, no vertical text, no absolute labels/overlaps; info bar 2×2 + full-width CTA.
- T2 vertical labels only ≥1024px; below that horizontal.
- Fee ledger ≥782px: full container width table, 3 columns (name 30% / included auto / price 140px `white-space:nowrap; text-align:right`), never cut. ≤781px: each row stacks (name, price on one line flex space-between, description below).
- Every table stacks on mobile. Drafts tiles become one column (no offsets) ≤781px. No horizontal overflow at 390/1280.

## 14. Forms (form contract v1 — this theme has `steps/form-contract-v1`)
- Copy `pipeline/assets/forms/shippress-forms.php` → `inc/`, CSS/editor JS → `assets/`, require from functions.php. Dynamic block only; no plugin detection at import, no fake forms, no backend.
- **Contact page**: right column after "What to attach" list: `shippress_form_slot( kind=contact, fallback=<buffered mailto button> )`. Fallback = pill-style `wp-element-button` "Email your draft" → `mailto:hello@shitagaki-desk.example?subject=<forms_mail_subject>`. CF7/WPForms form rendered when available (fields from the plugin form: name, firm, email, deadline, message, file note). Never links to /contact/ itself.
- No booking page (review windows are booked via contact).
- **Newsletter page** (standalone, not aliased to posts): "Early access to review windows" + `shippress_form_slot( kind=newsletter, email=hello@shitagaki-desk.example, label=forms_email, submit=forms_subscribe, notice=forms_mail_notice, subject=forms_mail_subject )`.
- **Home block 8** (waitlist strip, mist band) and **footer** (small subscribe line): same newsletter slot. Never in the first screen; no sp-reveal on any form or its parent.
- Priority: MailPoet → MC4WP → CF7/WPForms only with explicit newsletter form id via `shippress_form_id` filter. Without plugins: required `type=email` field + submit, native mailto POST, notice visible: "Opens your email app. Send the request to join the waitlist; you are not on it yet."
- Fields: email (required, autocomplete=email), submit. Contact plugin forms: input, textarea, select, checkbox/radio, label all styled.
- Tokens: `--sp-form-accent: #1A1A1A; --sp-form-on-accent: #FFFFFF; --sp-form-radius: 9999px` for submit / `0` for inputs via theme CSS on the slot class; `--sp-form-focus: #B5392E` (2px outline, offset 2px); `--sp-form-surface: #FFFFFF; --sp-form-border: rgba(26,26,26,.35); --sp-form-text: #1A1A1A`. On dark (`#121119`, footer if dark): surface transparent, border rgba(255,255,255,.4), text #FFFFFF, accent #FFFFFF, on-accent #121119, focus #FFFFFF. Error: #B5392E text + left 2px rule; success: #1A1A1A text with a 1px ink rule (light) / white (dark).
- i18n: semantic keys `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject` (+ `contact_email` fallback label) in inc/i18n/en.php first, translated in zh-TW, ja, fr, de; extract with `L10N_SEMANTIC=1`. Gates: five-language `form-runtime-check.php` and `repo-gates.sh forms` must pass.

## 15. Similarity table (target 80%)

| Dimension | libretto-works.com | Shitagaki Desk |
|---|---|---|
| Ground / ink / deep | #FFFFFF / #1A1A1A / #121119 | #FFFFFF / #1A1A1A / #121119 |
| Deep band share | one band ≈18% | one band ≈16–18% (Returns) |
| First-screen saturation | <6% | ≤6% |
| Display type | Cinzel caps 64/70, 3 stepped lines (+120px) | Newsreader caps 72/79 (4.5rem, 1.1), 2 stepped lines (+128px) |
| Hairline under display | ≈150px 1px | 150px 1px, 25% ink |
| Body | 14/28 weight 300, .06em | 16/29.6 weight 300, .03em |
| Micro labels | Cinzel 10px .084em caps | Nunito Sans 11px .084em caps |
| Section opener | 160px hairline + vertical label pair | identical (160px, vertical-rl ≥1024) |
| Section padding | 120–160px | clamp(96px, 11vw, 160px) |
| Radius | 0 photos, 9999 pills | 0 photos, 9999 pills |
| Pill | 152×40, 1px, 12px .07em | 152×40, 1px, 12px .07em |
| Circle link | 28px outline + chevron | 28px outline + chevron |
| Shadows | none | none |
| Hero photo | 1:1.5 portrait, right, overlapping line 3 | 4 × 3:2 strip, framed, top (plan requires strip) |
| Works | 2 staggered cols, mixed sizes, 80px gaps | 2 staggered cols, 3 sizes, 80px gaps |
| Reveal | translateY 60px, ~0.8s ease-out | translateY 28px (cap 30), .8s ease-out |
| Parallax | −0.08…−0.15 linear | --sp-par 10% (6% mobile), linear |
| Marquee | thin caps, linear | photo strip, 60s linear |

## 16. Home acceptance checklist
- [ ] First line of the hero equals strip/below-photo/info-bar: framed 4-photo strip, name below, info bar with next window + places + turnaround + CTA; not full-bleed.
- [ ] KV items 1–6 visible at 1280×800 and 390×844.
- [ ] "SHITAGAKI / DESK." ≥4.25rem at 1280, line 2 indented ≥96px, 150px hairline.
- [ ] Every section after hero has the 160px hairline + vertical label (≥1024) / horizontal label (mobile).
- [ ] Exactly one deep #121119 band (Returns) + the close photo band; no other dark sections.
- [ ] Draft tiles: 3 sizes, staggered, chips, 80px gaps.
- [ ] CTA wording identical 5×; pill outline only; bracket button style.
- [ ] ≥8 image positions (10), no repeat, all from §9.
- [ ] Fee ledger: 6 rows, prices match §10, price column nowrap/right at 800 and 1280, stacks at 390.
- [ ] sp-marquee on strip, sp-reveal--up/stagger as §11, sp-parallax on close passes check-parallax.mjs; reduced-motion and no-JS all visible.
- [ ] Newsletter slot on home block 8 + footer, not in first screen, no reveal; mailto notice text visible.
- [ ] Saturation ≤6% (check-first-screen.py); no beige; accent red ≤1%.
- [ ] ≥450 English words, ≥3 narrative paragraphs; no win/guarantee claims; fonts identical editor vs front (check-editor-fonts.mjs).
- [ ] auto-gates.mjs en pass (390/1280 no overflow, no overlap, tables not cut).
