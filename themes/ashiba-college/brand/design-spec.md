# Ashiba College — Design spec (stage 1)

Row b44-3 · type education · archetype editorial-magazine · page_structure process-timeline · first_screen timeline-line · nav split (two-tier) · font_direction **serif** · **IMAGERY: photo** (documentary, high-key, colour-true but muted).
Reference: https://www.takenaka.co.jp/ (Takenaka Corporation top page; screens in `brand/ref/`, tokens in `brand/reference-tokens.md`, cited below as `tok(a)…tok(g)`). No secondary site.
All numbers in §8 are binding for the home page, every inner page and all five languages (en, zh-TW, ja, fr, de). Photographs and copy are our own; no reference photograph, text, logo or page layout is copied.

---

## 1. Borrowed signature techniques (all three must be obvious at a glance; do not "soften" any of them)

### T1 — Photo field with a giant headline lying across the seams + numbered pill pager with a pause disc
- **Source:** takenaka.co.jp first screen (`ref/tk-first.png`, tok(c)(e)(f)(g)). Five abutting vertical photo strips (288×550 each, 0 gap, 0 radius, flush to both viewport edges) under an 85px two-tier header; a gigantic white headline runs across all strips, a 60%-white second line below it; bottom-left a brand-film caption (bold title, one small line, "view details" + round arrow disc); bottom-right a white 85% pill pager "01 … 11", active numeral bold accent with a 2px underline, and a round accent pause disc (24px).
- **Ours (home H1):** the photo field is **two documentary photographs split on one diagonal** (row hero = diagonal-split), still flush edge to edge, 0 gap, 0 radius, 550px tall at desktop exactly like the reference. Left pane = trainees clipped on to the training scaffold (img-01); right pane = the open class register on the classroom desk (img-02). The seam rises left→right: it meets the bottom edge at x = 46% and the top edge at x = 60% of the viewport. The headline is 2 lines of Instrument Serif at 6.5rem, white, and **each line physically crosses the seam** (split-over-seam, §3). Bottom-left: caption block. Bottom-right: the **hour pager pill** "07:30 · 09:00 · 12:30 · 14:00 · 16:30" + olive pause disc — the reference's 01–11 counter becomes the hours of a course day.
- **Do not weaken:** photos touching with no gutter; the headline crossing the seam on both lines (never sitting inside one pane, never moved below the photos at desktop); white pill pager bottom-right with an underlined active item and a round pause disc; headline size ≥6rem at 1440.
- **Differs from noki-surveyors' "diagonal two-pane hero" (used list):** theirs has a seam only; ours carries the giant cross-seam headline, the hour pager, the caption disc and the hour dots on the seam. Not a full-bleed single photo with overlaid title + info bar.

### T2 — Soft grey rounded notice panels stacked right under the photo field
- **Source:** takenaka.co.jp, y 645–800 under the hero (`ref/tk-first.png`, tok(c)(d)): panels 10px from the viewport edges, ~68px tall, 10px apart, background #F0F0F0, radius ~12px, no border, no shadow, two lines of 16px text.
- **Ours (home H2, directly under the stats row):** two panels, full viewport width minus 10px each side, min-height 68px, gap 10px, #F0F0F0, radius 12px, padding 14px 28px, no border/shadow. Line 1 = 16px/700 Nunito Sans #222222 with a small 12px chip in front (chip: pill 22px tall, padding 0 10px, #333333 bg, white text — "Intake" / "Tickets"); line 2 = 15px/400 #333333 with a text link. Copy (§8): "Next group intake — System Scaffold, 3 days, starts Monday 11 January 2027 · 4 places left" / "Ticket assessments this week — Thursday 10 and Saturday 12 December, 14:00, Classroom 2. Bring photo ID."
- **Do not weaken:** they sit **flush under the hero block** (10px gap), full-bleed-minus-10px (NOT inside the 1370 container), pale grey not white-with-border, radius 12.

### T3 — Two-tone dark band 50/50 with a Latin eyebrow over a big serif title, two columns, outline pill buttons with a filled disc
- **Source:** takenaka.co.jp "People & Story" (`ref/scroll-tk-1800.png`, `ref/scroll-tk-2700.png`, tok(a)(b)(c)(d)(f)): left half #222222, right half #3D3A3A, each 720px; eyebrow Latin 28px/500 +1.4px; a Mincho-like serif title in white; left column a large photo (r8) with a grey place chip overlapping its lower-left corner, a numeric mini pager and a huge faded serif year "2021" behind the caption; right column three rows (thumbnail 200×164 r8 + one-sentence title + name/role); each column ends with a white pill button with a 1px accent outline and a 24px filled accent disc with a white chevron (275×57).
- **Ours (home H6 "On the tower / In the classroom"):** identical geometry. Band full-bleed, two halves 50/50 (#222222 | #3D3A3A), padding 64px 35px 72px. Left half: eyebrow "On the tower" (Nunito Sans 1.75rem/600, letter-spacing .05em, #B9BCA0 olive tint), title "The morning is spent clipped on." (Instrument Serif 3.25rem/1.05, white); photo img-08 at 3:2, radius 8px, width 100% of the column; grey place chip "Tower B · 9 m" (#F0F0F0, #333, 15px, pill 120×34) overlapping the photo's bottom-left edge by 17px; under it caption Instrument Serif 1.75rem white "Three lifts, two exits, one rescue rig." and a huge faded numeral **"09:00"** (Instrument Serif 8rem, rgba(255,255,255,.14), right-aligned, overlapping the caption's right end — the reference's "2021"). Right half: eyebrow "In the classroom", title "The afternoon is spent on the ticket." then three rows (thumb 200×164 r8, gap 36px; title 1.25rem/1.5 white, ends with "→"; name 15px/700 white; role 13px #C9C9C4). Each half ends with an outline pill button 275×57: white bg, 1px #5E6248, label #5E6248 16px/600 left, 24px #5E6248 disc with a white chevron at the right ("See the tower drills", "Meet the instructors").
- **Do not weaken:** the two darks side by side (not one dark), the faded giant numeral, the chip overlapping the photo edge, white pill buttons with the filled disc.

### T4 (support, not counted) — dated rows with dark pill chips and 1px rules
- Source tok(b)(f), `ref/scroll-tk-900.png`. Used for home H3 and the News page: date 16px #777777 (width 140px), chip 120×22 #333333 pill 12px white (category), title 16px #222222; rows separated by 1px #DDDDDD, row padding 18px 0.

### Continuation into inner pages (each technique on ≥4 inner pages)
| Page | T1 diagonal head | T2 notice panels | T3 two-tone band |
|---|---|---|---|
| Courses | ✔ head 400px: img-07 (tower side) / img-11 (register side); title "Eight courses, one tower." across the seam; pager pill replaced by a static pill "1–5 days · from €145" | ✔ two panels under the head: next intakes | — |
| Course day | ✔ head: img-03 / img-09; title "07:30 to 16:30." across the seam; hour pill as anchors to the page's timeline nodes | — | ✔ "Morning / Afternoon" band summarising tower vs classroom hours |
| Training ground | ✔ head: img-08 / img-14; title "A nine-metre tower, indoors and out." | ✔ panel "Ground open Mon–Sat 07:00–17:30" | — |
| About | ✔ head: img-15 / img-17; title "Since 2011, on the tower." | — | ✔ "On the tower / In the classroom" history: founder story left, teaching rules right |
| Instructors | — | — | ✔ head band: tower instructors (left) / classroom instructors (right) as rows with thumbs |
| Group bookings | — | ✔ panel "Places held for 5 working days" | ✔ "Your firm / Our ground" band: what the firm sends vs what we provide |
| Tickets & renewals | — | ✔ panels: this month's assessment days | — |
| Group stories | — | — | ✔ each story as a half of a two-tone band (2 bands) |
| Contact | — | ✔ panel "Office Mon–Fri 08:00–17:30" | — |
Inner diagonal heads: same seam geometry as the hero (46% → 60%), height `clamp(300px, 44vh, 420px)`, title Instrument Serif 4.5rem white crossing the seam; mobile = same rules as the hero (§3, title below the photos).

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** Takenaka's first screen is a wall of five vertical photographs of finished landmark buildings (glass tower, green copper roof, red lattice tower, white dome, teal roofs seen from above) with one gigantic white headline "Believe CRAFT." running straight across all of them and a smaller second line below; a brand-film caption bottom-left; an 11-step numeric pager with pause bottom-right; grey notice panels directly underneath. Story: *believe in the craft that lives in the work* — the proof of craftsmanship is the thing built, seen from an unusual viewpoint. Motion: a slow autoplay slide/cross-fade between photo scenes while the headline stays fixed, the numeric pager advancing step by step, with a pause button.

**(2) Our translation (scaffolding and working-at-height training centre; same composition, same motion idea, same image type = documentary photography).** The proof of craft here is the person who climbs and then signs off. The photo wall becomes two documentary photographs meeting on a diagonal: **the morning on the tower** (trainees in harnesses, clipped on to the galvanised training scaffold, seen from below at an angle — the reference's unusual viewpoint) and **the afternoon on the ticket** (an open class register with tick columns, a pen, a hard hat and ID lanyards on the classroom desk). The fixed giant headline crosses the seam the way "Believe CRAFT." crosses the strips: *"Mornings on the tower, / afternoons on the ticket."* The 11-step pager becomes the five hours of a course day; it auto-advances slowly (the reference's autoplay), moving the active underline and swapping the caption line, while the headline and photos stay still; the photos drift in parallax on scroll (our scroll-driven equivalent of the reference's slow scene motion). The grey notice panels stay exactly where Takenaka has them, carrying the next intake and this week's ticket assessments.

**(3) KV checklist (all visible in the first screen at 1440×900; #1, #2, #3, #6, #7 also at 390×844)**
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Five abutting vertical photo strips of finished buildings, flush edge to edge, 550px | Two documentary photos split on one diagonal (seam 46% bottom → 60% top), flush edge to edge, 0 gap, 550px; left = trainees clipped on to the training scaffold seen from below | y 85→635, full width; left pane | `sp-parallax` (`--sp-par: 8%`, mobile 6%) | img-01 |
| 2 | (strips continue) | Right pane = open class register with tick columns, pen, hard hat, lanyards on a timber desk | right pane | same parallax layer | img-02 |
| 3 | Giant white headline "Believe CRAFT." across all strips | "Mornings on the tower, / afternoons on the ticket." Instrument Serif 6.5rem white, line 2 italic; both lines cross the seam | lines at y≈180 and y≈290 inside the field | none (no reveal in hero) | — |
| 4 | Smaller 60%-white second line | Lede in 1.25rem Nunito Sans, rgba(255,255,255,.88): "One- to five-day scaffolding and working-at-height courses for firms and their crews." | under line 2, right-aligned with it | none | — |
| 5 | Brand-film caption + round "view details" arrow, bottom-left | Caption "A day at Ashiba College" (1.75rem/700 white) + hour line "07:30 — kit check and toolbox talk" (15px) + link "Follow the day" with 24px white disc / olive chevron → #course-day | bottom-left, 35px from the left, 40px from the field bottom (desktop); in flow under the photos on mobile → hidden <782px except the link | hour line swaps with the pager (CSS) | — |
| 6 | 01–11 white pill pager, active numeral underlined, pause disc | White 85% pill "07:30 09:00 12:30 14:00 16:30", active bold olive with 2px underline; 24px olive pause disc | bottom-right, 30px from right, 20px from field bottom; mobile: in flow under the headline | auto-advance every 5s, 0.6s ease underline slide; stops on pause, hover, focus, reduced motion, `?sp-static` | — |
| 7 | (row: hours/pass figures along the seam; hero_footer stats-row) | Five 8px white dots on a 2px white seam line at the hour positions (active dot olive), plus the stats row below the photos | seam (desktop only) + y 635→731 | stats `sp-count` once | — |
| 8 | Grey rounded notice panels right under the hero | Two notice panels: next intake, ticket assessments | y 741→887 | none (visible on load) | — |

Not "adapted so loosely the scene is gone": the two photos MUST be the scaffold-from-below scene and the register scene described above; generic site photos are a fail.

---

## 3. First-screen composition

**hero_composition: diagonal-split · hero_text: split-over-seam · hero_footer: stats-row · hero_fingerprint: diagonal-split/split-over-seam/stats-row**

- **diagonal-split:** block `ac-hero` = Group (full width, `min-height: 550px`, position relative, `overflow: clip`) whose first child is the Group `ac-hero__field sp-parallax` (absolute, inset 0; plain rectangle, **no clip-path on it**). Inside it, two `figure` children (direct children of the parallax container, so `figure>img` is the moving layer): `ac-hero__pane--tower` (`clip-path: polygon(0 0, 60% 0, 46% 100%, 0 100%)`) and `ac-hero__pane--register` (`clip-path: polygon(60% 0, 100% 0, 100% 100%, 46% 100%)`), both `position:absolute; inset:0`, img `object-fit: cover`; tower img `object-position: 30% 40%`, register img `object-position: 75% 50%`. Overlay on each pane: `linear-gradient(180deg, rgba(34,34,34,.18) 0%, rgba(34,34,34,.42) 100%)` (pseudo-element on the figure, not on the img). Seam decoration: one inline SVG `ac-hero__seam` (aria-hidden, absolute, inset 0, `preserveAspectRatio="none"`), a 2px rgba(255,255,255,.8) line from (46%,100%) to (60%,0), with five 8px dots at 15%, 32%, 50%, 68%, 85% of its length (active dot #5E6248 with a 2px white ring). The SVG is outside the parallax layer (it does not move). No gap between panes.
- **split-over-seam:** content Group `ac-hero__text` (in flow, position relative, z-index 2, container 1370px, padding-top 96px). h1 is two spans on two lines: line 1 "Mornings on the tower," left-aligned at the container's left edge (x 35px); line 2 *"afternoons on the ticket."* (italic) right-aligned to the container's right edge (x 1405px). At 1440 each line is ≈900–1000px wide so line 1 runs from the tower pane across the seam and line 2 starts on the tower pane and ends on the register pane — **both lines must cross the seam**; if a translation is shorter, the implementer reduces side padding, never moves the line into one pane. Font Instrument Serif 6.5rem/0.98, letter-spacing −0.01em, white, `text-shadow: 0 1px 24px rgba(0,0,0,.28)`. Lede (#4 above) right-aligned under line 2, max-width 34rem. Text contrast ≥3:1 against the overlaid photo is required (check at 1440 and 1280).
- **Caption & pager:** caption block absolute bottom-left (desktop only), pager pill absolute bottom-right (desktop only); both are inside `ac-hero` but outside the parallax layer. Pager pill: height 32px, padding 0 6px 0 16px, bg rgba(255,255,255,.85), radius 999px; items 14px Nunito Sans #777777, gap 18px; active #5E6248 700 with a 2px #5E6248 underline 4px below; pause disc 24px #5E6248 with two 2×8px white bars. Items are links to `#h-0730` … `#h-1630` (the H4 timeline nodes). Auto-advance: CSS keyframes on the underline and on five stacked caption lines (`ac-cycle`, 25s steps, 0.6s ease transition); `.is-paused` (toggled by a 10-line click handler in `assets/ashiba.js`, no scroll listener) or `:hover`/`:focus-within` set `animation-play-state: paused`; `prefers-reduced-motion`, `html.sp-no-motion` and the editor show item 1 (07:30) statically.
- **stats-row:** a separate white strip directly under the photo field (NOT overlaid on the photo): container 1370px, height 96px, four equal cells divided by 1px #DDDDDD vertical rules, top and bottom 1px #DDDDDD. Cell: number Instrument Serif 2.75rem/1 #222222 + label 14px/1.4 #777777 beside it (baseline-aligned). Values: **"9 m"** / "training tower, three lifts"; **"8"** / "courses, one to five days"; **"12"** / "trainees per group, six per instructor"; **"3,180"** / "tickets issued since 2011". `sp-count` on each number paragraph (no sp-reveal).
- **Then** the T2 notice panels (§1) at y 741.
- **Vertical budget at 1440×900:** header 85 + field 550 + stats 96 + gap 10 + panels 68+10+68 = 887 ✔ (all eight KV items above the fold).
- **Header (nav: split = two tiers, Takenaka-style, one menu only):** 85px total, white, bottom 1px #DDDDDD, not sticky. Tier 1 (34px, right-aligned): utility text "Ground open Mon–Sat 07:00–17:30 · +00 20 7946 0388" (13px #333333, a paragraph, not a menu) + language switcher. Tier 2 (51px): wordmark left ("Ashiba College" Instrument Serif 1.75rem #222222 with a 14px olive square mark before it) and the **single** navigation block right (Courses · Course day · Training ground · Group bookings · Tickets · About · Contact; 16px/700 #222222, gap 32px) + olive pill button "Book a group" (bg #5E6248, white, 14px/700, 36px tall, radius 999px).
- **Mobile 390×844:** header 64px (wordmark + menu toggle + small Book button); photo field 390×300 with the same diagonal (seam 38% bottom → 62% top), parallax kept (6%), **no text on the photos**; h1 below the field on white, #222222, Instrument Serif 2.9rem/1.02, two lines left-aligned (line 2 italic) — the split-over-seam is desktop-only, the seam is still visible directly above the title; lede 1rem #333333; pager pill in flow under the lede (static row, full width, horizontally fits 358px: items 13px, gap 12px); caption hidden except the "Follow the day" link; stats 2×2 grid with 1px rules; notices full width minus 10px. No vertical text, no absolutely positioned labels at <782px.
- **First-screen saturated share ≤15%** (target ≤8%): olive only in the Book button, active pager item, pause disc, one seam dot and the wordmark square; photos graded muted (§10).

---

## 4. Home blocks (order fixed)

| # | Block (pattern slug) | Purpose | Layout | Photos | Copy |
|---|---|---|---|---|---|
| 0 | header | two-tier header, one menu | §3 | — | 1 utility line |
| H1 | hero | the course day at a glance | T1 diagonal split + split-over-seam headline + pager; stats row under | img-01, img-02 | h1 + lede 16 words + caption |
| H2 | notices | next intake, this week's tickets | T2 two grey panels, 10px from the edges | — | 2×2 lines |
| H3 | news | what changed this month | T4: section head (eyebrow "News" olive 1.75rem + title "From the ground" Instrument Serif 2.75rem) left, text links right ("All news", "Ticket dates"); 4 dated rows from posts (query loop, 4, no excerpt); bottom 1px rule; white | — | from posts |
| H4 | course-day (id `course-day`) | the narrative + the process timeline | #FFFFFF. Head: eyebrow "Course day", title "Nine hours, two halves." Then a 21:9 photo img-03 full container width (r0). Under it a **horizontal hour line**: 1px #5E6248 line across the container with five nodes (12px olive discs) at equal spacing, ids `h-0730`…`h-1630`; under each node the hour (Instrument Serif 2rem #222222) + label (16px/700) + one sentence (15px/1.6 #333333). Under the line: three narrative paragraphs in two columns (col 1 = paragraph 1 set larger, 1.25rem/1.6; col 2 = paragraphs 2 and 3, 1rem/1.7) | img-03 | 3 paragraphs (55 + 50 + 50 words) + 5×15 words |
| H5 | courses | how long each course runs and who it is for | Reference "Pick UP": full-bleed #F0F0F0 band, padding 96px 0; eyebrow "Courses" + title "Four courses most firms start with"; **4-up cards** (gap 20px, card width ≈328px in 1370 container): photo 1.9:1 r0 → title Nunito Sans 1.25rem/700 #222222 → two lines 15px/1.6 #333333 (who it is for) → meta line 14px #777777 "1 day · max 12 · **€145** per person" (price `white-space: nowrap`); below the row an outline pill button (T3 style) "All eight courses and prices" | img-04, img-05, img-06, img-07 | 4×(title + 22 words + meta) |
| H6 | tower-classroom | the two halves of the day, people | T3 two-tone band (§1) | img-08, img-09, img-10, img-11 | 2 titles + caption + 3 rows (≈14 words each) |
| H7 | standards | what we hold ourselves to | full-bleed Cover 1440×620 (min-height 68vh, max 680px), img-12 background, overlay rgba(34,34,34,.40), `sp-parallax` `--sp-par: 10%`; foreground (not in the layer) 1370 container, left 6/12: eyebrow "Standards" #B9BCA0, title Instrument Serif 3.25rem white "Nobody leaves the ground without a rescue drill.", paragraph 60 words white 90%, then five short lines with 1px rgba(255,255,255,.3) rules (the rules list from §8) | img-12 | 60 words + 5 lines |
| H8 | book-a-group | how a firm books a group (process-timeline) | white, container 1370; left 5/12 photo img-13 (4:3, r8) with grey chip "Gate opens 07:00" overlapping its bottom-left edge (T3 chip); right 7/12: eyebrow "Group bookings", title "Three steps from enquiry to the gate."; **three steps in one horizontal line** (not a grid): each = olive numeral "01/02/03" Instrument Serif 2.5rem + 1px #DDDDDD top rule + label 16px/700 + 2 sentences 15px; under them a story quote (Instrument Serif 1.5rem italic, 1 sentence from story 1) with the firm line 14px #777777; outline pill button "Book a group" | img-13 | ≈110 words |
| H9 | enquire-letter | group enquiry + the intake letter | #F0F0F0 band, container 1370, two columns 6/6 split by a 1px #DDDDDD rule. Left: title "Ask about a group" (Instrument Serif 2.25rem), 2 sentences, office hours, phone, mailto button "Write to group bookings" (olive solid pill). Right: title "The intake letter", 1 sentence ("New course dates and ticket assessment days, first Monday of each month."), **newsletter form slot** (§12). No reveal on this block | — | ≈70 words |
| F | footer | address, hours, links | #222222, 4 columns 14px #C9C9C4: wordmark + address; hours; links (News, Newsletter, Instructors, Group stories, Tickets & renewals); contact. Bottom line 12px | — | — |

**Photo positions on home: 13** (img-01 … img-13; ≥8 ✔), all distinct, none repeated on the page.
**Home words (en):** H1 ≈30 + H2 ≈45 + H4 ≈230 + H5 ≈110 + H6 ≈75 + H7 ≈80 + H8 ≈110 + H9 ≈70 ≈ 750 (≥250 ✔; H4 has 3 narrative paragraphs of ≥50 words ✔).

### H4 narrative paragraphs (draft, rewrite freely but keep the facts)
1. "The day starts at the gate at 07:30 with a kit check: harness, lanyards, helmet, boots. Nobody climbs until an instructor has looked at every buckle and the group has walked the tower together. That walk is also the toolbox talk — what is above us, what is below us, and who brings you down if you stop."
2. "From 09:00 the group works on the nine-metre tower in pairs. You put up a lift, clip on, move along it, take it down, and do it again. The instructor stays on the tower with you, six trainees each, never more."
3. "After the 12:30 rescue drill and lunch the day moves indoors. In Classroom 2 we go through what you did that morning, why each step is in that order, and what the ticket assessor will ask. At 16:30 the register is signed and the day's notes go home with you."

### Comparison with recent homes (structure must not repeat)
| Theme | Home order |
|---|---|
| Arata Residences | hero (two-photo seam + stats row) · open weeks (navy band, 3 pill cards) · sticky-media narrative · docked-card photo band · rooms · reserve · crew stories · notes · letter |
| Kasan Pallets | tick-line hero with framed photo · r50 white card on tint band · zig-zag frosted figure cards with circle photos · plain image band · news · CTA |
| Keikan Planning | photo + three-cell hairline strip · caps micro-label + dated divider rows · tall flat feature card beside hairline grid · case row · contact |
| Moku Floors | white product panel + tall flush photo · arc-topped pale band with 3×2 outline tiles · offset wide photo with 4-up captions · fixed corner tab · news |
| **Ashiba College** | **diagonal split + cross-seam headline + hour pager, stats row · grey notice panels · news rows (3rd) · course day with horizontal hour line · grey 4-up course cards · two-tone dark split band · parallax standards band · three steps in line + photo · enquire/letter split** |

Why not alike: no recent home puts grey notice panels and the news list in positions 2–3 (Takenaka order); the hero is a diagonal split with the headline crossing the seam (Arata's seam is vertical 75/25 with the title below the photos and a frosted plate; Kasan has a tick line; Keikan/Moku have a single photo); our only dark band is a two-tone 50/50 split (Arata's is navy cards, the others have none); the photo band carries a list on the left, not a docked card (Arata) or nothing (Kasan); there is no sticky media, no arc, no fixed tab, no frosted plate on the seam, no stats on a navy band.

---

## 5. Inner pages (11 pages + News list + 1 post; main menu = 7, footer = the rest)

| Page | Slug | Key content | Techniques | Images (no repeat within the page) | Form |
|---|---|---|---|---|---|
| Courses | courses | all 8 courses: length, who it is for, max group, what you do on the tower, ticket issued; **price table** (§8, 8 rows); next intakes; "which course first?" 4 short Q&A | T1 head, T2 | img-07 + img-11 (head), img-04, img-05, img-06, img-16 | — |
| Course day | course-day | the full process timeline 07:30 → 16:30 (five nodes, each a section: what happens, kit, who leads, photo); rules for weather (tower indoors if wind >38 km/h) | T1 head, T3 band | img-03 + img-09 (head), img-01, img-10, img-12 | — |
| Training ground | training-ground | 9 m outdoor tower (3 lifts), indoor hall with two 6 m system scaffolds, rescue rig, mobile tower bay, two classrooms (14 seats), kit room (60 harnesses), parking for 20 vans | T1 head, T2 | img-08 + img-14 (head), img-12, img-07, img-17 | — |
| Group bookings | group-bookings | the 3 steps; what the firm sends (names, course, dates, PO); what we provide (all kit, lunch, joining note); on-site option (closed group at the firm's yard); cancellation (free until 10 working days before) | T2, T3 band | img-13, img-16 | contact slot (booking) + mailto fallback |
| Tickets & renewals | tickets | what a ticket is, validity 3 years, refresher, assessment days (Thu + Sat 14:00), lost ticket replacement €25, how an employer checks a ticket (phone/email the office with the ticket number) | T2 | img-11, img-02 | — |
| Instructors | instructors | 7 named people (§8) as rows: thumb (hands/at-work photos, no posed portraits), name, role, years on scaffolds, courses they lead | T3 head band | img-15, img-09, img-10, img-14 | — |
| Group stories | stories | 3 stories (§8) each a T3 half: firm, crew, course, what changed, a quote | T3 ×2 bands | img-16, img-06, img-13 | — |
| About | about | founded 2011 by Ilse Marten (former scaffold supervisor) in a former timber yard; why the tower is outdoors; teaching rules; numbers | T1 head, T3 band | img-15 + img-17 (head), img-08, img-03 | — |
| Contact | contact | address, gate and office hours, phone, emails, how to find the yard (bus 14 to Wexmoor Gate, 6 min walk; van parking) | T2 | img-14 | contact slot + mailto fallback |
| Newsletter | newsletter | "The intake letter": what it contains, cadence (first Monday of each month, 07:00), a sample issue outline, privacy line | — | img-17 | newsletter slot |
| News | news | posts list (role `posts`, empty content; uses T4 rows template) | T4 | — | — |
| Post | ticket-assessment-dates-december | "Ticket assessment dates for December and January" — category Notices; tags tickets, assessments | T4 meta row | img-11 | — |

theme-meta `pages`: home, about, news, article (→ post), category (Notices), tag (tickets), newsletter (→ newsletter page), contact (→ contact page). Need ≥9 reachable pages ✔ (11 + news + post).

---

## 6. Colour (reference hexes kept; one accent swapped to the row hex)

| Role | Hex | Share (page) | Source token |
|---|---|---|---|
| Base | #FFFFFF | ~45% | tok(a) base #FFFFFF, unchanged |
| Soft panel (notices, H5 band, H9 band, chips on dark) | #F0F0F0 | ~15% | tok(a) soft panel #F0F0F0, unchanged |
| Dark band left / footer | #222222 | ~10% | tok(a) dark band left #222222 |
| Dark band right | #3D3A3A | ~6% | tok(a) dark band right #3D3A3A |
| Headings ink | #222222 | text | tok(a) |
| Body text | #333333 | text | tok(a) |
| Secondary grey (dates, labels, pager items) | #777777 | text | tok(b) news date #777 |
| Rules | #DDDDDD | lines | tok(d) hairline #DDD |
| Chip dark | #333333 (white text) | <1% | tok(f) |
| **Accent (eyebrows on light, pager active, discs, outline buttons, Book button, timeline line/nodes)** | **#5E6248 (Oi-take, old bamboo)** | ~2% | row hex; replaces tok(a) maroon #861C3C — *reason:* the plan row fixes the olive family; maroon on a safety-training site reads as a warning/stop colour and is used by recent themes' accents. Usage area and positions are exactly the reference's maroon positions. |
| Accent tint on dark (eyebrows on #222/#3D3A3A) | #B9BCA0 | <1% | derived from #5E6248 (+45% lightness) for ≥4.5:1 on #222222 |
| Muted grey on dark (roles, footer text) | #C9C9C4 | text | ours |
| Point (safety ochre) | #B98A2E | <0.5% — only the "Tickets" chip in H2 and the active seam dot ring on hover | stage-a |

Contrast: #5E6248 on #FFFFFF = 6.4:1 ✔; on #F0F0F0 = 5.7:1 ✔; white on #5E6248 = 6.4:1 ✔.
**First-screen saturated share ≤15%** (`scripts/check-first-screen.py`), target ≤8%; the reference's saturated photo wall (~40%, tok(a)) is replaced by muted documentary photos — we keep its structure, not its loudness (row note: never >30%, common rule ≤15%). Never flood a section with olive.

---

## 7. Type (font_direction: serif)

- **Latin headings:** Instrument Serif (400 regular + 400 italic). **Latin body:** Nunito Sans (variable, 400/600/700). Both self-hosted woff2 in `assets/fonts/`, declared in theme.json `settings.typography.fontFamilies` with `fontFace` (so the editor iframe and the front end load the same files); listed in theme-meta `fonts[].files` with license (OFL) + `licenseFile`, family names in readme.txt.
- **CJK:** headings Noto Serif TC (zh-TW subset) / Noto Serif JP (ja subset) — Mincho-style serif, bundled as subset woff2 and declared in theme.json fontFace; CJK body uses system sans (no bundled CJK font in body stacks). Use the Hokuto/Hada subset workaround (the zh subset script is broken). style.css has `:lang(` rules → copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and `require_once` it.
- **Stacks:**
  - heading en/fr/de: `"Instrument Serif", Georgia, "Times New Roman", serif`
  - body en/fr/de: `"Nunito Sans", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif`
  - `:root:lang(zh*)` heading: `"Instrument Serif", "Noto Serif TC", "Songti TC", "PMingLiU", serif`; body: `"Nunito Sans", "PingFang TC", "Microsoft JhengHei", sans-serif`
  - `:root:lang(ja)` heading: `"Instrument Serif", "Noto Serif JP", "Hiragino Mincho ProN", "Yu Mincho", serif`; body: `"Nunito Sans", "Hiragino Sans", "Yu Gothic", "Meiryo", sans-serif`
- **Scale** (16px root; source token in brackets):
  | Use | Size / weight / line-height |
  |---|---|
  | Hero h1 (theme.json `display`) | **6.5rem** / 400 / 0.98, −0.01em (largest ≥4.25rem ✔) [tok(b) giant hero word ≈180px, scaled to the serif]; 1280: `clamp(3.25rem, 7.2vw, 6.5rem)`; 390: 2.9rem |
  | Inner page h1 (diagonal heads) | 4.5rem / 400 / 1 ; 390: 2.6rem |
  | Section eyebrow (Latin) | 1.75rem (28px) / 600 / 1, letter-spacing .05em (≈1.4px), #5E6248 (on dark #B9BCA0) [tok(b) h2 eyebrow Roboto 28/500/28 +1.4px] |
  | Section title (under eyebrow) | 2.75rem (44px) / 400 / 1.05, #222222 [tok(b) 40/700/40 — +4px because the serif is single-weight] |
  | Dark-band title | 3.25rem / 400 / 1.05 white [tok(b) Mincho-like white title] |
  | Card title | 1.25rem (20px) / 700 / 1.4 Nunito Sans [tok(b) card 20/700] |
  | Body | 1rem / 400 / 1.6 [tok(b) 16px; lh raised from 1.3 for Latin paragraphs] |
  | Card / row text | 0.9375rem (15px) / 400 / 1.6 [tok(b) card 15px lh ~1.6] |
  | News date / title | 1rem #777777 / 1rem #222222 [tok(b)] |
  | Chip | 0.75rem (12px) / 600 white on #333333 [tok(b)(f)] |
  | Stats number | 2.75rem / 400 / 1 Instrument Serif |
  | Nav | 1rem / 700 Nunito Sans |
- zh-TW / ja: heading sizes ×0.75, body line-height 1.85; fr/de `hyphens: auto`. No uppercase transforms; italic only for line 2 of the hero and quotes.

---

## 8. Fixed facts (brand.md must match; identical in every language)

- **Name / place:** Ashiba College — a scaffolding and working-at-height training centre. Yard 3, Wexmoor Trade Park, Northgate (fictional). Founded **2011** by Ilse Marten in a former timber yard. Outdoor training tower 9 m (3 lifts); indoor hall with two 6 m system scaffolds, a rescue rig and a mobile tower bay; 2 classrooms (14 seats each); kit room with 60 harnesses; parking for 20 vans. Groups max **12**, **6 trainees per instructor**. **3,180** tickets issued since 2011.
- **Hours:** ground (gate) Mon–Sat 07:00–17:30; office Mon–Fri 08:00–17:30; closed Sundays and public holidays. Course day **07:30–16:30**. Ticket assessments **Thursday and Saturday 14:00**, Classroom 2.
- **Course day (5 nodes, used by the hero pager, H4, Course day page):** 07:30 Kit check & toolbox talk · 09:00 On the tower · 12:30 Rescue drill & lunch · 14:00 In the classroom · 16:30 Register & ticket sign-off.
- **Price list (8 rows; per person unless stated; VAT included):**
  | Course | Length | Price |
  |---|---|---|
  | Working at Height Awareness | 1 day | €145 |
  | Harness & Rescue Practice | 1 day | €185 |
  | Mobile Tower Assembly | 1 day | €210 |
  | System Scaffold Erect & Dismantle | 3 days | €640 |
  | Tube & Fitting Scaffold Basic | 5 days | €890 |
  | Scaffold Inspection for Supervisors | 2 days | €420 |
  | Ticket Refresher (any ticket, every 3 years) | 1 day | €160 |
  | Closed group at your yard (up to 12) | per day | from €1,480 |
  Home H5 shows: Awareness (1 day · max 12 · €145), Harness & Rescue (1 day · max 12 · €185), Mobile Tower (1 day · max 12 · €210), System Scaffold (3 days · max 12 · €640). Lost ticket replacement €25 (Tickets page only, not a price-table row).
- **Notices (home H2 / Courses / Tickets):** next intake — System Scaffold, 3 days, starts Monday 11 January 2027, 4 places left; ticket assessments this week — Thursday 10 and Saturday 12 December 2026, 14:00, Classroom 2, bring photo ID.
- **How a firm books a group (3 steps):** 01 Send names, course and preferred dates — we hold the places for 5 working days. 02 Confirm with a purchase order — we send the joining note and kit list. 03 Day one at the gate at 07:30 — tickets are posted within 10 working days of passing. Cancellation free until 10 working days before day one.
- **Standards (H7, 5 lines):** every trainee does the rescue drill; six trainees per instructor on the tower; harnesses inspected and logged before each use; no climbing in wind above 38 km/h (the day moves indoors); the register is signed by the trainee and the instructor.
- **People (7):** Ilse Marten — founder and principal; Dayo Okafor — lead tower instructor; Rosa Lindqvist — rescue and harness instructor; Tomás Ferreira — system scaffold instructor; Amira Haddad — classroom lead and ticket assessor; Piotr Nowak — inspection course lead; Grace Mbeki — group bookings and office.
  Home H6 rows: (1) "Why the morning's mistakes are the afternoon's lesson →" Amira Haddad, classroom lead; (2) "Every buckle, every day, written down →" Rosa Lindqvist, rescue and harness; (3) "Six on the tower, never seven →" Dayo Okafor, lead tower instructor.
- **Group stories (3):** (1) Halden Facades — 10 fitters, System Scaffold Erect & Dismantle, 3 days, October 2026; quote "Our lads came back on the Thursday and put the first lift up without being asked twice." (2) Northgate parks team — 6 staff, Awareness + Mobile Tower, 2 days, September 2026. (3) Brightwater Roofing apprentices — 12 apprentices, Tube & Fitting Basic, 5 days split over two weeks, June 2026. (All fictional firms.)
- **News posts (dated rows; H3 shows 4):** 2026-12-01 Notices "Ticket assessment dates for December and January" (the post); 2026-11-24 Courses "January intake for System Scaffold opens"; 2026-11-18 Ground "Indoor hall re-boarded: second system scaffold in use"; 2026-11-09 Notices "Winter wind rule: the day moves indoors above 38 km/h". (Only the first is a full post; the others may be short posts — at least 1 post required.)
- **Contact:** office@ashiba-college.example; bookings@ashiba-college.example (group bookings and the newsletter fallback); +00 20 7946 0388. Bus 14 to Wexmoor Gate, 6 minutes on foot.

---

## 9. Scroll effects & parallax

Three effect families on the home page (limit 3): parallax, reveal-up (with stagger), count. Durations from tok(g): Takenaka `inview` fade-up ≈0.6s ease-out, 20–30px → set `--sp-dur: .6s`, `--sp-dist: 24px` on `.sp-reveal` in style.css (CSS variables only; sp-scroll files copied unchanged).

| Effect | sp-* class | Block | Source (reference) | Trigger / time / easing |
|---|---|---|---|---|
| **Parallax — hero** | `sp-parallax` on `ac-hero__field` (moving layer = the two `figure>img`); headline, caption, pager, seam SVG are outside the layer | H1 | takenaka.co.jp hero: slow autoplay scene motion behind a fixed headline (tok(g)) | CSS scroll-driven (`animation-timeline: view()`), JS IntersectionObserver fallback; `--sp-par: 8%` desktop, `6%` at <782px; linear |
| **Parallax — band** | `sp-parallax` on the H7 Cover (background img-12); text not in the layer | H7 (also Course day page node "09:00" photo band) | takenaka photo-led sections, slow motion | `--sp-par: 10%` desktop, `6%` mobile |
| Reveal up + stagger | `sp-stagger` on the row, `sp-reveal sp-reveal--up` on each child | H4 five timeline nodes; H5 four course cards; H6 three right-column rows; H8 three steps | takenaka `inview` fade-up on section enter (tok(g)) | IntersectionObserver, 0.6s, `cubic-bezier(.23,1,.32,1)` (sp default, close to the reference ease-out), 24px, stagger 0.12s |
| Count | `sp-count` (no sp-reveal) on each stats number | H1 stats row | Takenaka's numeric pager / project numerals, turned into figures | 1.2s easeOutCubic, once |
| Hour pager (not an sp class) | theme CSS `ac-cycle` + click-only pause | H1 | Takenaka slick autoplay pager with pause, ≈5s per scene, ≈0.8s transition | 5s per hour, 0.6s ease; static under reduced motion / `?sp-static` / editor |

- No reveal in the hero (H1) or on the notice panels (they are in the first screen), the forms (H9, Contact, Group bookings, Newsletter), the price table, or legal text. No reveal on children of any horizontal scroller (none planned).
- Parallax is kept on mobile at 6%. Verify with `check-parallax.mjs` (≥6px desktop and mobile, 0 under reduced motion; ≥3 reveals hidden before entering, none left transparent at the bottom).

---

## 10. Images (17; one STYLE for all)

**Imagery: photo** (stage-a IMAGERY = photo → documentary photography STYLE; reference is photographic).

STYLE: `High-key documentary photograph, soft overcast daylight, colour-true but muted palette (galvanised steel grey, olive drab, paper white, pale concrete, small touches of hi-vis yellow kept desaturated), natural light, fine film grain, 35mm lens, honest unposed moment at a modern international scaffolding training centre, diverse adult trainees and instructors in harnesses, helmets and work clothes, calm and precise mood, clean composition with generous sky or wall space, no text, no letters, no numbers, no logos, no signage lettering, no brand marks, no Japanese elements.`

| id | Subject / composition | Ratio / px | Used on (★ = home) |
|---|---|---|---|
| img-01 | Trainees in full harness clipped on to a galvanised training scaffold, two lifts, seen **from below at a steep angle** against a pale overcast sky; subject in the left half | 16:9, 2000×1125 | ★ H1 tower pane; Course day |
| img-02 | Open ruled class register with tick marks only (no letters, no numbers), a pen, a white hard hat and two ID lanyards on a dark timber desk, window light from the right; subject in the right half, upper-middle mid-dark | 16:9, 2000×1125 | ★ H1 register pane; Tickets |
| img-03 | 07:30 kit check in the yard: harnesses and helmets laid out on a long bench, a group gathered, instructor's hands checking a buckle, low morning light, wide | 21:9, 2000×857 | ★ H4; Course day head (tower side); About |
| img-04 | Awareness course: trainees on a low platform, instructor pointing at a guardrail | 1.9:1, 1200×632 | ★ H5 card 1; Courses |
| img-05 | Rescue drill: tripod rescue kit, a trainee lowering a suspended training dummy, indoor hall | 1.9:1, 1200×632 | ★ H5 card 2; Courses |
| img-06 | System scaffold: two trainees passing a ledger between them on the indoor scaffold | 1.9:1, 1200×632 | ★ H5 card 4; Courses; Group stories |
| img-07 | Mobile tower: a pair assembling an aluminium mobile tower in the tower bay | 1.9:1, 1200×632 | ★ H5 card 3; Courses head (tower side); Training ground |
| img-08 | The 9 m outdoor training tower from across the yard, a group on the second lift, morning | 3:2, 1600×1067 | ★ H6 left; Training ground head (tower side); About |
| img-09 | Classroom: instructor at a blank whiteboard, six trainees seated, helmets on the desks | 6:5, 800×667 | ★ H6 row 1; Course day head (register side); Instructors |
| img-10 | Close-up of hands checking harness webbing and stitching on a table, inspection tag (blank) | 6:5, 800×667 | ★ H6 row 2; Course day; Instructors |
| img-11 | Ticket assessment: trainee writing in an answer booklet (no legible text), assessor seated beside | 6:5, 800×667 | ★ H6 row 3; Courses head (register side); Tickets; post |
| img-12 | Long view of the indoor training hall: two system scaffolds, rescue rig, afternoon light from high windows, wide | 16:9, 2000×1125 | ★ H7 parallax band; Course day; Training ground |
| img-13 | A firm's van at the yard gate at 07:25, a crew walking in with kit bags, early light | 4:3, 1600×1200 | ★ H8; Group bookings; Group stories |
| img-14 | Kit room: rows of harnesses and helmets on racks, inspection log clipboard (blank) | 3:2, 1600×1067 | Training ground head (register side); Instructors; Contact |
| img-15 | Instructor at work, torso and hands, fitting a coupler with a spanner on a tube, face turned away or in profile | 4:5, 1200×1500 | About head (tower side); Instructors |
| img-16 | Supervisor looking up at a facade scaffold on a real city site, clipboard (blank), inspection course | 3:2, 1600×1067 | Courses; Group bookings; Group stories |
| img-17 | Empty classroom at the end of the day, chairs pushed in, two helmets on desks, warm late light | 16:9, 2000×1125 | About head (register side); Training ground; Newsletter |

17 images (within 12–18). Home uses 13 (★). Each webp ≤300 KB, ≤2000px; 0 cut-outs. Inspect each with Read; regenerate any frame with legible text, logos, broken hands/faces, or style drift (e.g. saturated orange hi-vis dominating).

---

## 11. Responsive rules

- **390px:** no vertical text; no absolutely positioned labels over text; hero title, lede, pager and caption link are in flow below the photo field; diagonal kept on the photos only; T3 chip overlaps photos by negative margin only (never over text); dark band halves stack (left above right), each full width. No horizontal overflow at 390 and 1280.
- **Price table** (Courses page) at ≥782px: full container width (1370px max), 3 columns (Course | Length | Price), price column `white-space: nowrap; text-align: right`, never clipped at 800 or 1280. **Every table at <782px stacks**: each row a block — course name (700), then "Length · Price" on one line, price right-aligned nowrap.
- Stats row: 4 cells ≥782px, 2×2 below. Course cards: 4 columns ≥1200, 2 columns 600–1199, 1 below (no horizontal scroller). Timeline: horizontal ≥782px; below, the five nodes stack with the line running down the left 16px gutter as a plain border (this is a responsive fallback, not a designed vertical timeline). H8 steps: 3 in a row ≥1024px, stacked below.
- Notice panels: 10px side margins at all widths; text wraps to as many lines as needed.

---

## 12. Forms (contract v1 — `steps/form-contract-v1` exists)

- Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, its CSS and editor JS unchanged to `assets/`; `require` in functions.php. Read `pipeline/assets/forms/README.md`. Forms are their own block via `shippress_form_slot`; **never in the first screen**; **no sp-reveal** on any form or its wrapper.
- **Contact page** and **Group bookings page** (the booking page): `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`, where `$fallback` is the `ob_start()`-buffered literal button "Write to group bookings" → `mailto:bookings@ashiba-college.example?subject=<forms_contact_subject>` (Contact page: "Write to the office" → office@ashiba-college.example). Fallback is kept with its class and href; never a link to /contact/. With CF7/WPForms the plugin form renders; recommended fields for site owners: name, company, email, phone, course, preferred dates, number of trainees, message.
- **Newsletter page** (standalone, not an alias of the posts list) and **home H9**: `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'bookings@ashiba-college.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )`. Without plugins: required `type=email` field + submit, native mailto POST carrying the entered address, and the visible notice "This opens your email app to send the request. You are not subscribed until we reply." MailPoet (explicit id) / Mailchimp for WP first; CF7/WPForms only via an explicit newsletter form id. The footer has a link to the Newsletter page (no second slot).
- **Tokens** (style.css maps theme.json tokens): light ground (H9 #F0F0F0, Contact/Group bookings white) — `--sp-form-surface #FFFFFF`, `--sp-form-text #333333`, `--sp-form-border #C9C9C4`, `--sp-form-accent #5E6248`, `--sp-form-on-accent #FFFFFF`, `--sp-form-focus #5E6248` (2px outline, 2px offset), `--sp-form-radius 999px` for submit / `8px` for inputs (reference pill buttons, tok(d)). Dark ground (any form placed on #222222/#3D3A3A, e.g. a site owner moving it into the footer) — surface rgba(255,255,255,.08), text #FFFFFF, border rgba(255,255,255,.35), focus #B9BCA0, accent #B9BCA0, on-accent #222222. Error: text and border #A3332B, message under the field 14px; success: #2F5A3A text on #E6EEE5 (light) / #CFE3CF text (dark). Inputs 48px tall, 16px text, label 14px/700 above the field. Checkbox/radio 20px, accent #5E6248. Scope CSS to plugin classes and `.sp-newsletter-fallback`; no global input/form selectors.
- **i18n (all five languages, semantic keys in inc/i18n/en.php, extract with `L10N_SEMANTIC=1`):** `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email` (fallback button label), `forms_contact_subject`, `forms_name`, `forms_company`, `forms_phone`, `forms_course`, `forms_dates`, `forms_trainees`, `forms_message`, `forms_error_required`, `forms_error_email`, `forms_success`. Translate the dynamic block attributes, not only visible pattern text. Pass `form-runtime-check.php` in five languages and `repo-gates.sh forms`.

---

## 13. Home acceptance checklist

1. Two-tier white header 85px (utility line + wordmark/one menu/olive "Book a group" pill); exactly one navigation block.
2. Photo field 550px flush to both edges: img-01 (scaffold from below) and img-02 (register) meeting on a diagonal from 46% (bottom) to 60% (top), no gap; seam line with five dots.
3. Headline "Mornings on the tower, / afternoons on the ticket." at 6.5rem, **both lines crossing the seam** at 1440 and 1280; contrast ≥3:1.
4. Caption bottom-left with round disc link; hour pager pill bottom-right with underlined active hour and olive pause disc; static under `?sp-static` and reduced motion.
5. Stats row (9 m · 8 · 12 · 3,180) under the photos, not on them; counts once; fully visible at 1440×900 with both notice panels.
6. Grey r12 notice panels 10px from the viewport edges, directly under the stats row.
7. News dated rows with dark pill chips at position 3.
8. Course day: 21:9 photo, horizontal hour line with five nodes (ids h-0730…h-1630), three narrative paragraphs ≥50 words.
9. #F0F0F0 band with four 1.9:1 course cards and prices matching §8.
10. Two-tone #222222 | #3D3A3A band: eyebrows, serif titles, photo with overlapping chip, faded "09:00", three rows with thumbs, white pill buttons with olive discs.
11. Full-bleed standards band moving in parallax; text not in the moving layer.
12. Three steps in one row beside img-13; story quote.
13. Enquire / intake-letter split with a working newsletter slot (email + submit + notice) without plugins; no reveal on it.
14. 13 distinct photos on home, no repeats, no cut-outs; first-screen saturated share ≤15%.
15. auto-gates pass at 390/800/1280; check-parallax passes (desktop + mobile); no horizontal overflow; reduced motion and no-JS show everything.
16. All numbers equal §8.

---

## 14. Similarity table (target ≈80%; values from `reference-tokens.md`)

| Dimension | Reference (token) | This theme |
|---|---|---|
| Base / panel | #FFFFFF ~45%, #F0F0F0 ~12% (a) | #FFFFFF ~45%, #F0F0F0 ~15% |
| Dark band | #222222 / #3D3A3A 50/50 (a)(c) | same hexes, 50/50 |
| Text | #333333 body, #222222 headings, #777 dates (a)(b) | same |
| Accent | #861C3C ~1%, eyebrows/pager/discs/outline buttons (a)(d)(f) | #5E6248 ~2%, same positions (row hex; reason §6) |
| First-screen saturation | ~40% (saturated photo strips) (a) | ≤15%, target ≤8% (muted documentary photos) |
| Header | 85px two tiers, white (c) | 85px two tiers (34 + 51), white, not sticky |
| Hero field | 5 strips 288×550, 0 gap, r0, flush (e) | 2 diagonal panes, 1440×550, 0 gap, r0, flush |
| Hero headline | ≈180px bold white across strips (b) | 6.5rem (104px) Instrument Serif white across the seam |
| Second line | ≈64px, 60% white (b) | lede 1.25rem, 88% white |
| Pager | white 85% pill, r999, numerals, active bold + 2px underline, 24px pause disc (d)(f) | same; hours instead of 01–11; olive |
| Notice panels | 10px from edges, 68px, 10px apart, #F0F0F0, r12, no border/shadow (c)(d) | identical values |
| Eyebrow | Roboto 28/500/28 +1.4px, accent (b) | Nunito Sans 28/600/28 +0.05em, olive |
| Section title | 40/700/40 #222 (b) | Instrument Serif 44/400/46 #222 |
| Body / card text | 16px; card 15px lh 1.6 (b) | 16px lh 1.6; card 15px lh 1.6 |
| Container | 1370px, 35px gutters (c) | 1370px, 35px gutters |
| Section padding | 80–120px (c) | 96px (H4–H9), 64–72px in the dark band |
| Card grid | 4-up, gap ~20px, 328px, photo 1.9:1 r0 (c)(e) | 4-up, gap 20px, 1.9:1 r0 |
| Feature photo | 635×420 (1.5:1) r8 + place chip (e) | 3:2 r8 + chip overlapping 17px |
| Row thumbs | 200×164 r8 (scroll-2700) | 200×164 r8 |
| Outline button | 275×57, 1px accent, r999, 24px filled disc + white chevron (d) | same, olive |
| News rows | date 16 #777, chip 120×22 #333 pill 12px, 1px #DDD (b)(d)(f) | same |
| Decorative numeral | faded serif "2021" over caption (scroll-2700) | faded Instrument Serif "09:00", 8rem, white 14% |
| Shadows | none (d) | none |
| Masks / clip | none; overlap only headline over photos (e) | diagonal clip on hero panes (row hero); overlap = headline over seam, chips over photo edges |
| Motion — hero | slick autoplay, pager, pause, ~5–6s/scene, ~0.8s (g) | hour pager 5s/step, 0.6s ease, pause; photos `sp-parallax` 8% |
| Motion — sections | `inview` fade-up ≈0.6s ease-out, 20–30px (g) | `sp-reveal--up` 0.6s, 24px, stagger 0.12s |
| Motion — header | two tiers → one on scroll (g) | static two tiers (not reproduced) |
| Imagery | colour-true documentary architecture photos (e) | colour-true, muted documentary training photos |
