# Design spec - Shako Training Centre (shako-training)

Stage 1 design direction (opus). The implementer follows this literally. Sources: `brand/reference.md`, `brand/reference-tokens.md` (written "T(a)..T(g)" below = section of that file), `brand/ref/*.png`, design-plan row b42-2.

- Industry: forklift and warehouse-equipment training centre that licenses operators for local depots.
- Main reference: https://www.jisha.or.jp/ (national workplace-safety training association home page). No secondary reference.
- Archetype `sticky-media`, page structure `process-timeline`, first screen `timeline-line`, nav `top-bar` (exactly one top menu), type `business`, five languages en / zh-TW / ja / fr / de.
- **Imagery: illustration** (from stage-a.md `IMAGERY: illustration`). Style reference: jisha.or.jp. We draw our own illustrations and do not copy theirs. Every image is our own AI illustration made with the single STYLE string below. We never copy, trace or redraw the reference's drawings, characters, heart/clover artwork, emblem or logo. The plan row says "real-photography"; the imagery rule (imagery follows the main reference) takes precedence. The `split-photo-left` slot is filled with an illustration.

---

## 1. Signature techniques borrowed (3) and their carry-over

### S1. Lobed tint plates behind the figures (from jisha.or.jp hero, ref/jisha-first.png)
- **Reference:** each group of workers stands inside a large pale heart- or four-lobed clover plate. The plate is about 1.2x the group's height, its edges are cut by neighbouring plates, and it sits on a pastel gradient ground. The plates are flat with no outline and no shadow, and they belong to the drawing (T(e)).
- **Ours:** a **four-lobed plate** (four overlapping circles in a 2x2 clover, each lobe 52 % of the plate width) in mint `#B7D3BF`, sitting on the pale sage wash `#DCE6D8 -> #EEF3E6`. The plate is part of each illustration: the STYLE tells the generator to draw it. Do not build it with CSS clip-path on the image.
  - Home hero window: the instructor and trainee stand on one plate that takes about 70 % of the window height, centred-left. A second, smaller plate (40 %) sits behind the forklift.
  - Home timeline (Days 1 / 3 / 5): each thumbnail is a small illustration with a single plate behind the figure.
  - Course cards: the figure group sits on a plate, image ratio 2:1.
- **Must not be weakened:** the plate stays clearly visible. Plate fill `#B7D3BF` against the ground `#EEF3E6` gives a lightness difference of at least 12 %, so the plate must not fade into the ground. The lobed shape must read at a glance: four rounded lobes, not a blob, not an arch, not a pebble.
- **Inner pages (≥4):** the page-header illustration on About, Courses, Counterbalance course, Instructors, For employers and Stories is a plate scene, cropped 21:9, to the right of the title on the solid pine page-head panel (the same split as the hero, at a smaller size).

### S2. Two-tier header with a working "Standard | Large" text-size switch (ref/jisha-first.png top, ref/scroll-jisha-header-before/after.png)
- **Reference:** top tier 110 px with the logo on the left. On the right are underlined utility links with green chevrons, outline pills r24, a solid contact pill r160 and a segmented 2-cell "Standard | Large" switch, 50 x 30 per cell. Below that is a full-width solid green nav bar 48 px tall, 7 items at 18/500 with a down chevron, item radius 5 (T(b), T(c), T(f)). The nav bar stays pinned when the page scrolls.
- **Ours:**
  - **Top tier:** height 96 px on a white ground `#FFFFFF`.
  - **Left:** a 40 px pine square mark with a white "mast cross" (a plus sign whose vertical bar is twice as long as its horizontal bar, drawn in inline SVG), then the wordmark "Shako Training Centre" in Instrument Sans 1.25rem/600.
  - **Right:**
    - three underlined utility links ("Next intakes", "For employers", "FAQ"), each with a 6 px pine chevron in front, 0.9375rem;
    - one outline pill "Call the yard", 1px `#556656`, r24, padding 6/16;
    - one solid pine pill "Book a place", r160;
    - the switch: two flat cells of 50 x 30. The active cell is solid `#556656` with white text and the inactive cell is `#E8ECE6`, at 0.8125rem/600.
  - **Nav bar:** below the top tier, a full-width bar in solid `#556656`, 48 px tall. It holds the **only** `core/navigation` block, with 7 items (Courses, Schedule, Training days, Instructors, Employers, Stories, Visit) in white at 1.0625rem/500. Item padding is 10/14 and the hover background is `#46564A`, r5, with a 300 ms ease-in-out transition (T(g)).
  - **Pinning:** the nav bar is `position: sticky; top: 0` and the top tier scrolls away. This is the CSS equivalent of the headFix collapse, with no scroll listener.
  - **How the switch works:** two radio inputs in a `core/html` block, plus `html:has(#shako-size-large:checked){font-size:112.5%}`. No JS and no `<form>` element. Each label is focusable and has a visible 2px `#26302A` outline when focused.
- **Must not be weakened:** both tiers must be there, the bar must run edge to edge in solid pine, and the switch must be a real, working segmented control.
- **Inner pages:** the same header is on every page. A template part covers all inner pages.

### S3. Flat straw notice bar docked under the hero (ref/jisha-first.png y 631-703)
- **Reference:** a flat yellow bar `#FFE76B`, 1100 x 72, r8, no border and no shadow, padding 25. It holds a bold label and one underlined link (T(c), T(d)), and sits 60 px under the pager.
- **Ours:** a straw bar `#EBD775`, max-width 1100 px, min-height 72 px, r8, padding 24/28, 48 px below the hero foot. Contents:
  - a bold label "Next intakes", Instrument Sans 1rem/700, ink `#26302A`;
  - the three start dates "Mon 7 Dec 2026 · Mon 14 Dec 2026 · Mon 11 Jan 2027" as underlined links to /schedule/;
  - on the right, "4 places left on 7 Dec" in 0.875rem.
- **Must not be weakened:** the full straw fill. It must not turn into a pale tint or an outline box.
- **Inner pages:** the same bar (as a synced pattern) sits under the page head on Courses, Counterbalance course, Schedule and Book a place. On Visit & contact it carries "Reception closed 24 Dec - 1 Jan" instead.

(The T3 inset search band from stage-a is **not** used. Similar shapes exist in used-refs.)

---

## 2. Key visual concept

### (1) Reference first screen: concept, story, signature motion
- **Concept:** a wide illustrated slide window, 1100 x 403 (2.7:1), with a 2px grey frame. Flat-vector workers in hard hats and work clothes stand in heart and clover plates on a peach-to-mint ground, and a green safety-cross emblem and a two-colour headline sit in the centre. The neighbouring slides are cut by the viewport edges. Square pager dots and a "pause" control sit under it.
- **Story:** "safe work, safe life for everyone who works": training that keeps every person on a site safe.
- **Signature motion:** a centre-mode slider that advances every 5000 ms with a 500 ms ease slide, and the next slide peeks in at the edge (T(g)).

### (2) Our transformation (same picture type, same composition idea, same motion idea)
**Scene:** a marked forklift training yard on a bright morning. An instructor in a hi-vis vest stands beside the forklift mast with a clipboard while a trainee lifts a pallet between two rows of cones in painted bays. Both stand on a large four-lobed mint plate, and a smaller plate sits behind the forklift.

**Story:** "Five days in the yard, then you drive for a living": every operator leaves able to work safely in any depot.

**Motion:** three yard scenes cross-fade in the window on a 15 s CSS keyframe cycle (one scene every 5000 ms, 500 ms fade, ease), which echoes the 5000/500 slider. A sliver of the next scene peeks at the window's right edge, echoing centre mode. The five week-ticks in the hero foot light up one after another in time with the cycle. Under reduced motion, `?sp-static` and in the editor, scene 1 is shown and nothing moves.

### (3) KV checklist (every item is built in the first screen and visible at 1440 x 900)
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Wide illustrated slide window, neighbours cut by the edge | Illustrated yard window flush to the left edge; a 56 px sliver of the next scene visible at its right edge, 2px `#D5DAD3` frame between | left 58 % of hero, top 0 to hero foot, ratio ≈ 1.55:1 at 1440 | CSS cross-fade, 15 s cycle, 500 ms ease fade | #1 hero-yard-mast, #2 hero-yard-reach, #3 hero-yard-checks (sliver = next scene crop) |
| 2 | Heart / clover plates behind people | Four-lobed mint plate behind instructor + trainee, smaller plate behind forklift | inside the window, centre-left | still (drawn into the image) | #1, #2, #3 |
| 3 | Green safety-cross emblem centred | 64 px pine square, 1px white inner keyline, white "mast cross" SVG | top of the solid panel, left-aligned with the headline | none | SVG (no image) |
| 4 | Two-colour headline + tracked English tagline | H1 "Five days in the yard. **Then you drive for a living.**", line 1 white, line 2 straw `#EBD775`, 4.5rem; tagline "FORKLIFT · REACH TRUCK · STACKER" 0.875rem/600, tracking .16em | solid pine panel, right 42 % | static (no reveal on hero) | - |
| 5 | Square pager dots + pause | Timeline line: 1px straw rule with 5 square ticks of 12 px (Day 1 ... Day 5) and an end mark "Start work", plus a "Pause" text toggle (CSS `:checked` stops the keyframes) | hero foot, under the window, left 58 % | ticks fill in sequence (5 s each, ending on the 15 s cycle) | - |
| 6 | Yellow notice bar under the slider | Straw next-intake bar (S3) | 48 px under the hero foot; top visible at 900 px | none | - |
| 7 | Pale gradient ground | Sage-white → pale sage 135deg wash, the window's ground colour | illustration ground + hero foot band | none | drawn in #1-#3 |

All three hero scenes (#1-#3) are on the image list (section 8) and count toward the home page's 8 images.

---

## 3. First-screen composition

**hero_composition = split-photo-left · hero_text = on-solid-panel · hero_footer = logo-row · hero_fingerprint = split-photo-left/on-solid-panel/logo-row**

- **split-photo-left:** the hero is a 2-column grid of 58 % / 42 % with no gap, height `min(calc(100vh - 144px), 640px)` (144 = header 96 + nav 48). The left column is the illustration window: three `img` elements stacked in one figure with `object-fit: cover; object-position: 40% 60%`, plus the 56 px next-scene sliver at the right edge. The illustration fills its column completely, top to bottom; it is not full-bleed behind the text.
- **on-solid-panel:** the right column is a solid `#556656` panel with padding `clamp(32px,4vw,64px)`, its contents vertically centred, in this order:
  1. emblem 64 px;
  2. 24 px gap;
  3. tagline;
  4. H1 4.5rem / 1.05 / 600 / tracking -0.01em, two colours;
  5. a lead line of 1.0625rem/1.7 in `#E6ECE4`: "Counterbalance, reach and stacker courses for new and returning operators. Three candidates per instructor, a 2,400 m² marked yard, certificate on the last afternoon.";
  6. buttons: "See the five days" (solid straw `#EBD775`, ink text, r160) and "Book a place" (white 1px outline pill, r160).
  
  No text sits on the illustration.
- **logo-row:** a band across the full width, 112 px tall, on the pale sage `#EEF3E6`, split into two parts:
  - **Left 58 %:** the timeline-line (KV #5).
  - **Right 42 %:** a label "Operators we train for" in 0.75rem/600 uppercase, followed by 5 fictional depot wordmarks set as text in Instrument Sans 0.9375rem/600, `#556656` at 70 % opacity, separated by 32 px: "Northgate Cold Store", "Eastmoor Freight", "Linden Parcel Hub", "Harrow Quay Timber", "Brightwell Foods DC". They are plain text, not image logos, and no real brands are used.
- **Mobile 390:** the hero stacks in this order:
  1. the window, 4:3, without the sliver;
  2. the pine panel, padding 28/20, H1 2.75rem;
  3. the timeline line, 5 ticks in one horizontal row with labels 0.6875rem underneath;
  4. the logo row as a wrapped inline list, 2-3 lines.
  
  On mobile there is no vertical text, no absolutely positioned label and no overlap. The only stacked elements are the images inside the figure.

---

## 4. Home page blocks (order, purpose, layout, images, copy weight)

The home page uses 11 image positions (≥8) and has at least 250 English words, including 4 narrative paragraphs of 20+ words each.

| # | Block | Purpose | Layout | Image | Copy |
|---|---|---|---|---|---|
| 1 | Header (S2) | navigation, text-size switch | two tiers | - | utility labels |
| 2 | Hero split + logo row (section 3) | key visual | 58/42 split, foot band | #1 #2 #3 | H1, tagline, 30-word lead |
| 3 | Next-intake straw bar (S3) | when you can start | 1100 bar | - | 3 dates |
| 4 | "Why the yard comes first" intro | narrative | centred two-span title (local title 2rem/500 over uppercase label 0.875rem/600 pine, 32 px below; T(b)). Below it a 2-column 6/6 grid: two paragraphs of about 60 words each | - | 2 paragraphs |
| 5 | **"What each training day asks"** (process-timeline, sticky-media) | core content | 5/12 left column is a **sticky** plate illustration (top 72 px); 7/12 right column has 5 day rows, each with: 12 px square tick on a 1px vertical rule, "DAY 1" label, H3 1.5rem/600, 40-word text, chip "08:00-15:30". Days 1, 3 and 5 carry a 160 px 4:3 thumbnail on the right of the row | sticky column: #6 day-yard-cones; thumbnails: Day 1 #4 day-classroom, Day 3 #5 day-checks, Day 5 #7 day-assessment | 5 x 40 words |
| 6 | Course numbers strip | scale at a glance | pale sage band; 4 figures in one row, 3.5rem/600 `sp-count`: "5 days", "35 hours", "3 per instructor", "2,400 m²" | - | 4 captions |
| 7 | Courses pickup row (from the reference's pickup slider) | course choice | pale green band `#EEF3E6`, horizontal scroll row of 4 white cards 280 wide, r6; image 2:1 on top, body 0.9375rem, a Ø22 pine circle chevron at the foot; under the row, 15 px square dots (decorative, `aria-hidden`) | #8 counterbalance, #9 reach truck, #10 stacker, #15 refresher | 4 x 25 words + price |
| 8 | Yard band (**sp-parallax**) | atmosphere | full-width band 560 px tall (mobile 360), background #11 yard-wide; foreground: a solid pine card on the left, max 440 px (not on the moving layer), with a quote from Mara Okonkwo-Hale (40 words) | #11 | quote |
| 9 | Fees table | prices | full-width table inside the 1100 container: Course / Days / Price; price column nowrap, right-aligned | - | 7 rows |
| 10 | Stories + notices list (from the reference's news list) | trust, updates | tab-look bar (static links: All / Intakes / Stories / Employers; the active tab is solid pine, the others `#F0F2EE`, flat rectangles) above a dated list (`core/query`, 4 posts) with pastel chips 0.8125rem r2 (mint `#D7E8DC`, sand `#EFE6C8`, rose `#F1DCD3`); next to the list on the right, a 4/12 story card with #17 certificate | #17 | 4 rows + 50-word story |
| 11 | Newsletter subscribe band | intake alerts | 1100 container, white card on the pale sage band, `shippress_form_slot` newsletter (section 12) | - | 25 words |
| 12 | Visit / close | conversion | 6/6 split: address + hours + map-free directions on the left; #14 reception on the right, 3:2, r6 | #14 | 60 words |
| 13 | Footer | - | 135deg gradient `#DCE6D8 40% → #EEF3E6 100%` (T(a) footer wash relation), 40 px padding, small link row, copyright | - | - |

Images used on the home page: #1 #2 #3 #4 #5 #7 #6 #8 #9 #10 #15 #11 #17 #14 = 14 positions with no repeats. Days 1, 3 and 5 use #4, #5 and #7, and the sticky column uses #6.

### Comparison with the recent themes' home page order
| Theme | Home page order |
|---|---|
| Taira Clinic | hero, problem, symptoms, method, case, notes, news, close |
| Hakuji Laboratory | hero, upload, band, cases, shade, fees, team, notices, visit, account |
| Makido Shutters | lead, pin, doors, before/after, work, prices, crew, list, close |
| Sazanami Hotel | strip first screen, stay, rooms, water band, breakfast, around, booking, journal, letter |
| **Shako (ours)** | two-tier header, split hero + timeline/logo foot, straw intake bar, intro, **sticky day-by-day timeline**, count strip, pickup card row, parallax yard band, fees, tabbed notices, subscribe, visit |

Why ours is different:
- None of the recent themes leads with a notice bar under the hero, and none uses a sticky-media timeline as block 2.
- None uses a horizontal pickup row with square dots or a tab-look notice list.
- Hakuji's fees come before its team section and it has no timeline.
- Makido's single anchor page has no split hero.

---

## 5. Inner pages (11, plus a single post)
Every page has the S2 header. Every page head uses the "split head": a solid pine panel on the left 5/12 holds the H1 at 3rem; the plate illustration (S1) is on the right 7/12, cropped 21:9, with no text on it.

1. **About** (`/about/`): founded 2011 by Mara Okonkwo-Hale in a former timber yard at Harrow Quay. Contents: the 2,400 m² yard (14 marked bays, a mock trailer bay, 3 m racking), the three-candidates-per-instructor rule and a short history in 3 dated steps. Head image #12, body image #11 (not reused on this page). S1.
2. **Courses** (`/courses/`): all 7 courses as a full-width fees table, followed by 4 course cards (the same cards as on the home page), plus "who each course is for". The S3 bar sits under the head. Head image #8, cards #9 #10 #15. S1 + S3.
3. **Counterbalance novice course** (`/courses/counterbalance/`): the 5-day timeline in full. Each day lists: what you do, what the instructor checks, what to bring. It also covers entry requirements (age 18+, eyesight note) and the certificate. Head image #1, day images #4 #6 #7. S1 + S3.
4. **Schedule & intakes** (`/schedule/`): a stacked list of start dates for Dec 2026 - Feb 2027 (date, course, places left), the hours of the day, and the rule for resits. S3. Image #5.
5. **Training days** (`/training-days/`): "a day in the yard", the daily routine from 07:45 to 15:30 as a timeline. Image #3, #16.
6. **Instructors** (`/instructors/`): 7 people as a 2-column list of rows (name, role, year joined, licence classes, 30-word bio), **not** a 4-up team grid. Head image #12 (the group portrait). S1.
7. **For employers** (`/employers/`): on-site assessment, block bookings, refreshers every 3 years, logbook records. Head image #13, body image #9. S1.
8. **Stories** (`/stories/`): 3 candidate stories and 1 depot story, as alternating 6/6 text/image rows. Images #17, #15, #13, #4. S1.
9. **FAQ & what to bring** (`/faq/`): 10 questions in `core/details`. Image #16.
10. **Book a place** (`/book/`): the booking form slot (section 12), plus what happens after you book (3 steps). S3. Image #14.
11. **Visit & contact** (`/contact/`): address, hours, directions by bus and car, and the contact form slot. S3 (closure notice). Image #14 (a different page from Book, so there is no repeat on the same page).
12. **Newsletter** (`/newsletter/`): a standalone page with the subscribe form slot, what you get (intake dates, about 2 emails a month) and the privacy line.
13. **News** (posts page, empty) + at least 1 post: "December intakes: two counterbalance courses and one reach course", category Intakes, tags counterbalance, schedule. Featured image #5.

Pages that carry S1 / S3 beyond the home page: About, Courses, Counterbalance, Instructors, Employers, Stories, Schedule, Book and Contact (≥4 ✓).

---

## 6. Colour, type, size

### Colour (reference relation kept; hue swapped to the planned pine)
| Role | Ours | Reference (T(a)) | Share of the first screen |
|---|---|---|---|
| Ground | `#FFFFFF` (header) / `#F3F6F1` (page) | `#FFFFFF` | ~50 % |
| Primary pine (nav bar, hero panel, buttons) | `#556656` | `#00873C` | ~24 % (panel 42 % x hero height + bar) |
| Pine hover / deep | `#46564A` | - | - |
| Pale wash | `#DCE6D8 → #EEF3E6` | `#E4F2CB → #F2FFCC` | ~18 % |
| Plate mint | `#B7D3BF` | ~`#8BE0A8` | ~4 % |
| Straw notice / H1 accent | `#EBD775` | `#FFE76B` | ~4 % |
| Terracotta (hi-vis in the drawings, 1 accent per block) | `#D9824A` | ~`#F5A64A` | ~2 % |
| Ink | `#26302A` | `#222222` | text |
| Muted text | `#56615A` | - | - |
| Rule / frame | `#D5DAD3` | 2px grey frame | - |

**Why the hue changed:**
- The industry fits a green fine. But the plan row fixes pine (matsuba-iro) `#556656`, the note asks for a quiet palette, and the script caps the first screen's saturated share at 15 %. Reference `#00873C` (S ≈ 1.0) as a 42 % panel would break that cap.
- Pine has S ≈ 0.17, so it does not count as saturated. What we keep is the relationship: one green primary on white, a pale green wash, a flat yellow notice and small orange accents.
- **Saturation cap on the first screen:** at most 12 % of pixels with S > 0.5 (only the straw H1 line, the straw button, the terracotta vests and the bar's top edge). Check it with `scripts/check-first-screen.py`.
- **Contrast:**
  - white on `#556656` is 6.1:1;
  - straw `#EBD775` on `#556656` is 4.6:1, which is large-text only, so use it only on the H1 and the button background;
  - ink on straw is 11:1.

### Type (font_direction = sans)
- **Latin:** headings in **Instrument Sans** (500/600/700), body in **Hanken Grotesk** (400/500/600). Both are bundled as woff2 and loaded through `theme.json` `fontFamilies` + `fontFace`, so the editor and the front end use the same fonts. Licence: OFL; record it in theme-meta `fonts[]` and readme.txt.
- **zh-TW:**
  - display: `"Instrument Sans","Noto Sans TC","PingFang TC","Microsoft JhengHei",sans-serif`;
  - body: `"Hanken Grotesk","PingFang TC","Microsoft JhengHei",sans-serif` (the body stack has no bundled zh font and no JP font);
  - Noto Sans TC is loaded as a zh-TW subset through fontFace, using the Hokuto/Hada workaround for the subset script.
- **ja:**
  - display: `"Instrument Sans","Noto Sans JP","Hiragino Sans","Yu Gothic",sans-serif`;
  - body: `"Hanken Grotesk","Hiragino Sans","Yu Gothic",sans-serif`;
  - Noto Sans JP ja subset through fontFace.
- **Copy inc/editor-lang.php:** copy shared/inc/editor-lang.php to inc/editor-lang.php (style.css uses `:lang(`). The CJK sizes are 0.75x the English sizes and the CJK body line-height is 1.85. fr/de use `hyphens:auto`.
- **Scale (theme.json):**

| Use | Size | Weight | Line-height | Source |
|---|---|---|---|---|
| Hero H1 | clamp(2.75rem, 5vw, **4.5rem**) | 600 | 1.05 | T(b) 44 px headline, raised to ≥4.25rem |
| Page H1 (split head) | clamp(2.25rem, 3.6vw, 3rem) | 600 | 1.1 | - |
| Section title (local) | 2rem | 500 | 1.25 | T(b) 30 px / 500 |
| Section label (Latin) | 0.875rem uppercase, .08em | 600 | 1.4 | T(b) 14 px / 600 green |
| H3 / day title | 1.5rem | 600 | 1.3 | - |
| Count figures | 3.5rem | 600 | 1 | - |
| Nav item | 1.0625rem | 500 | 1 | T(b) 18 px / 500 |
| Body | 1rem | 400 | 1.8 | T(b) 16 / 1.8 |
| Small / chips | 0.8125rem | 600 | 1.4 | T(f) chip 14 px |

---

## 7. Responsive
- **390 px:**
  - the hero stacks as in section 3, with no vertical type and no absolutely positioned labels over text;
  - the timeline ticks stay in one horizontal row;
  - the header top tier collapses to the logo + switch on one line, with the pills hidden behind the nav's overlay menu;
  - the nav bar becomes a single "Menu" button on pine.
- **Sticky timeline (block 5):** below 900 px the sticky column becomes a normal 16:9 image above the rows, with `position: static`.
- **Fees table ≥782 px:** the table is the full container width (1100). Columns: Course (auto), Days (8rem), Price (10rem, `white-space: nowrap; text-align: right`, tabular-nums). No `overflow:hidden` cuts the table.
- **Every table below 782 px** stacks: each row becomes a block, the label comes from `data-label` and is written in the markup (no CSS `content:` text), and the price stays right-aligned in the row.
- **Pickup row:** `overflow-x:auto` with scroll-snap. The child cards carry no sp-reveal; the reveal goes on the row container.
- No horizontal overflow at 390 or 1280.

---

## 8. Images (17) and STYLE

**STYLE (one string for all images):**
```
flat vector-like editorial illustration, matte flat fills, no gradients inside shapes, no texture, no outlines except a thin dark hairline on faces and small props, simple geometric people in hard hats and hi-vis vests, forklifts, pallets, cones, racking and masts drawn as plain solids, figures standing on a large pale mint four-lobed clover-shaped plate (#B7D3BF), muted palette of pine green #556656, sage, straw yellow #EBD775 and terracotta #D9824A on a pale cool sage-white ground (#EEF3E6), generous empty space, bright calm daylight feeling, international neutral modern logistics yard, diverse people of different ages and ethnicities, no text, no letters, no numbers, no logos, no brands, no signage, no Japanese elements
```
Style reference: jisha.or.jp. We draw our own illustrations and do not copy theirs. There are no cut-outs (0).

| # | File | Subject / composition | Ratio | Used on |
|---|---|---|---|---|
| 1 | hero-yard-mast.webp | Instructor with a clipboard beside the mast, trainee in the seat lifting a pallet between two cone rows on painted bays; large plate behind both, small plate behind the truck | 3:2 | **Home hero scene 1**; Counterbalance head |
| 2 | hero-yard-reach.webp | Trainee on a reach truck between low racking, instructor pointing up at the fork height | 3:2 | **Home hero scene 2** |
| 3 | hero-yard-checks.webp | Three trainees walking round a forklift on a pre-use check, instructor kneeling at the tyre | 3:2 | **Home hero scene 3**; Training days |
| 4 | day-classroom.webp | Small group at a table with a big load chart on an easel, instructor gesturing | 4:3 | **Home day 1**; Counterbalance day 1; Stories |
| 5 | day-checks.webp | Trainee checking forks and chains with a checklist, instructor watching | 4:3 | **Home day 3**; Schedule; News post |
| 6 | day-yard-cones.webp | Tall view: forklift carrying a pallet through a cone slalom, instructor at the side | 3:4 | **Home sticky column**; Counterbalance day 3 |
| 7 | day-assessment.webp | Assessor with a clipboard and stopwatch, candidate stacking a pallet onto a 3 m rack | 4:3 | **Home day 5**; Counterbalance day 5 |
| 8 | card-counterbalance.webp | Counterbalance forklift with operator, pallet raised, on a plate | 2:1 | **Home card**; Courses head |
| 9 | card-reach.webp | Reach truck at racking, operator standing | 2:1 | **Home card**; Courses card; Employers body |
| 10 | card-stacker.webp | Walk-behind pallet stacker and powered pallet truck with operator | 2:1 | **Home card**; Courses card |
| 11 | yard-wide.webp | Wide panorama of the whole yard: bays, cones, racking, two forklifts, small figures, lots of sky | 21:9 | **Home parallax band**; About body |
| 12 | instructors-group.webp | Seven instructors standing in a loose row in front of the racking, each on a plate edge | 21:9 | About head; Instructors head |
| 13 | depot-visit.webp | Instructor at a client depot loading dock assessing two operators | 3:2 | Employers head; Stories |
| 14 | reception.webp | Reception counter with a coordinator handing hi-vis vests to two arrivals | 3:2 | **Home visit**; Book; Contact |
| 15 | refresher.webp | An older operator back in the seat, instructor giving a thumbs up | 2:1 | **Home card**; Courses card; Stories |
| 16 | gear-rack.webp | Rack of hard hats and hi-vis vests, safety boots below, a coffee mug on the bench | 4:3 | Training days; FAQ |
| 17 | certificate.webp | Candidate receiving a certificate card from the assessor beside the truck | 4:3 | **Home stories**; Stories |

Each image is at most 300 KB and at most 2000 px. Read every image; regenerate any that shows text, a logo, a broken face or hand, or has drifted from the style.

---

## 9. Fixed facts (the same everywhere, in all five languages)
- **Name:** Shako Training Centre. **Founded:** 2011. **Address:** Unit 7, Harrow Quay Logistics Park, Eastmoor (fictional). **Phone:** +00 0161 040 2711 (demo). **Email:** hello@shako-training.example.
- **Hours:**
  - reception Mon-Fri 07:30-16:30 and Sat 08:00-12:00 (theory resits only), Sun closed;
  - course day 08:00-15:30 with a 30-minute lunch, which makes 7 training hours a day;
  - a novice course is 5 days = 35 hours.
- **Ratio and yard:** 3 candidates per instructor. Yard 2,400 m², 14 marked bays, one mock trailer bay, 3 m racking.
- **Intakes:** novice courses start on 3 Mondays a month. The next dates are Mon 7 Dec 2026 (4 places left), Mon 14 Dec 2026 and Mon 11 Jan 2027.
- **Fees (7, EUR, VAT incl.):**

| Course | Days | Price |
|---|---|---|
| Counterbalance forklift, novice | 5 | €1,180 |
| Counterbalance, experienced unregistered operator | 3 | €760 |
| Reach truck, novice | 5 | €1,240 |
| Pallet stacker & powered pallet truck | 2 | €420 |
| Conversion (counterbalance → reach) | 2 | €520 |
| Refresher (one truck type) | 1 | €260 |
| Employer on-site assessment (up to 3 operators) | 1 | €690 |

- **People (7):**
  - Mara Okonkwo-Hale, founder and head instructor, 2011;
  - Tomasz Rudnik, senior instructor (reach), 2013;
  - Lucía Ferreira, instructor (counterbalance), 2016;
  - Dev Raman, assessor, 2014;
  - Ingrid Solberg, employer liaison, 2018;
  - Samuel Achterberg, yard and fleet maintenance, 2012;
  - Noor Haddad, bookings and reception, 2019.
- **Stories (4):**
  - Petra, a warehouse picker who became a reach operator (novice reach course);
  - Callum, back after ten years away (refresher);
  - Amara, who switched careers from retail (counterbalance novice);
  - Northgate Cold Store, which assessed 6 operators on site over 2 days.
- **Process:**
  1. Enquire or book.
  2. Pre-course form and eyesight self-declaration.
  3. Five training days.
  4. Theory paper (25 questions) and practical test on Day 5 afternoon.
  5. Certificate the same day; refresher reminder at 3 years.
- **Days:**
  - Day 1: classroom, controls and daily checks.
  - Day 2: steering, cones, stopping marks.
  - Day 3: pallets between cones.
  - Day 4: racking to 3 m and trailer bay.
  - Day 5: assessment.
- **No claims:** no pass-rate claims, no guarantees, no awards, no real media or brands.

---

## 10. Scroll effects (sp-scroll classes only; no reveal on the hero)
| Block | sp-* | Source idea | Trigger / time / easing |
|---|---|---|---|
| Home 5 day rows; Counterbalance and Training days timelines | Parent `sp-stagger`, rows `sp-reveal sp-reveal--up` (`--sp-dist:24px`) | The reference has no reveal. This effect follows the rhythm of its 5000/500 slider steps, applied to scrolling (stage-a candidate) | enter viewport, 0.8s `cubic-bezier(.23,1,.32,1)`, 0.12 s step |
| Home 6 count strip; About yard numbers | `sp-reveal sp-count` on each figure paragraph | Stage-a candidate (durations, hours, ratio) | enter viewport, 1.2 s easeOutCubic |
| Home 8 yard band; About body band | `sp-parallax` (see below) | Stage-a candidate: the yard band moves slower than the text, standing in for the reference's horizontal slider movement | continuous scroll, linear (scroll-driven) |

Not animated: the hero (only the CSS cross-fade, static under reduced motion / `?sp-static` / editor), forms, the fees table, legal text, and the children of the pickup row (put the reveal on the row container if you use one at all). Hover transitions are 300 ms ease-in-out (T(g)).

### Parallax (required)
- **Block:** home block 8, "Yard band". The outer Group carries `sp-parallax` and `overflow:clip`, min-height 560 px (mobile 360 px).
- **Background:** #11 yard-wide.webp as a `figure>img` child (`scale:1.15`, `object-fit:cover`).
- **Foreground:** a solid pine card (`#556656`, white text, r6, padding 40) holding the Mara quote and a link to "/about/". The card sits in a separate, non-moving layer that is a sibling of the figure, above it in the z-order.
- **Speed:** `--sp-par: 8%` on the desktop, `--sp-par: 5%` at ≤781px. Mobile keeps the effect.
- **Reference link:** the reference's motion is the horizontal slide of its centre-mode slider. Ours moves the same kind of wide yard scene at a different speed from its foreground. Under reduced motion, `?sp-static` and in the editor nothing moves.
- **Check:** `check-parallax.mjs` must pass (difference ≥6px, 0 under reduced motion; ≥3 reveals hidden before entering the view).

---

## 11. Similarity target (≈80 %) - comparison table
| Dimension | Reference value (token) | Ours |
|---|---|---|
| Primary / ground relation | green `#00873C` bar + white ground (T(a)) | pine `#556656` bar + white header / `#F3F6F1` page |
| Pale wash | `#E4F2CB → #F2FFCC`, footer 135deg 40→100 % (T(a)) | `#DCE6D8 → #EEF3E6`, footer 135deg 40→100 % |
| Notice colour | `#FFE76B` (T(a)) | `#EBD775` (straw, muted) |
| Accent | orange ~`#F5A64A`, mint ~`#8BE0A8` (T(a)) | terracotta `#D9824A`, mint `#B7D3BF` |
| Body type | Noto Sans JP 16 / 400 / 1.8 (T(b)) | Hanken Grotesk 16 / 400 / 1.8 (CJK: Noto Sans) |
| Section title | 30/500 over 14/600 uppercase green, centred, mb 32 (T(b)) | 32/500 over 14/600 uppercase pine, centred, mb 32 |
| Nav item | 18/500 white on green, pad 10 14, r5 (T(b)) | 17/500 white on pine, pad 10 14, r5 |
| Header | 110 + 48 = 158 px (T(c)) | 96 + 48 = 144 px |
| Container | 1100 px (T(c)) | 1100 px (`contentSize`), wide 1300 |
| Section rhythm | 70-130 px (T(c)) | `clamp(72px, 9vw, 128px)` |
| Notice bar | 1100 x 72, pad 25, r8, mb 60 (T(c), T(d)) | 1100 x ≥72, pad 24/28, r8, 48 below hero |
| Card corner | r6, no shadow (T(d)) | r6, no shadow anywhere |
| Buttons | pill r160 (T(d)) | pill r160 |
| Tabs | flat, active solid green, others `#F0F0F0` (T(d)) | flat, active solid pine, others `#F0F2EE` |
| Pager | 15 px squares, 6 gap, pause (T(f)) | hero ticks 12 px squares + "Pause"; pickup dots 15 px squares, 6 gap |
| Hero image | 1100 x 403 window, 2px grey frame, neighbours cut (T(e)) | 58 % window, 2px `#D5DAD3` frame at the sliver, next scene cut |
| Imagery | flat-vector people on heart / clover plates (T(e)) | flat-vector people on four-lobed plates (own drawings) |
| Card image | 2:1 on top of a text body, 260 wide (T(e)) | 2:1 on top, 280 wide |
| Link marks | green chevron + underline, Ø22 circle chevron (T(f)) | pine chevron + underline, Ø22 pine circle chevron |
| Chips | pastel r2, 14 px (T(f)) | pastel r2, 13 px |
| Motion | slider 5000 ms / 500 ms ease; hover 300 ms ease-in-out (T(g)) | cross-fade 5000 ms / 500 ms ease; hover 300 ms ease-in-out |
| Header behaviour | utility tier collapses, nav pinned (T(g)) | utility tier scrolls away, nav `sticky` |

The deliberate differences are the split hero (fixed by the plan), pine instead of vivid green, our own illustrations, copy and wordmark, no search band, and the sticky timeline. No asset, text or logo comes from the reference.

---

## 12. Form contract v1 (`steps/form-contract-v1` exists)
- **Setup:** copy `pipeline/assets/forms/shippress-forms.php` to `inc/` unchanged, copy the CSS/JS to `assets/` unchanged, and `require` it from functions.php.
- **Contact (`/contact/`) and Book a place (`/book/`):**
  - PHP pattern with `ob_start()` around the literal mailto button `<a class="wp-element-button" href="mailto:hello@shako-training.example?subject=…">`;
  - then `shippress_form_slot(['kind'=>'contact','fallback'=>$fallback])`;
  - placement: in the right 7/12 column under the H2 "Send us a note" (contact) or "Ask for a place" (book), below the address/hours column on mobile;
  - the slot renders a CF7/WPForms form when one exists, otherwise the mailto button stays;
  - fields expected from the plugin form: name, email, phone (optional), course (select of the 7 courses), preferred start date, message, consent checkbox;
  - booking mailto subject: `forms_book_subject` ("Place request - Shako Training Centre").
- **Newsletter:**
  - the standalone `/newsletter/` page, plus home block 11 and a compact footer subscribe row;
  - each uses `shippress_form_slot(['kind'=>'newsletter','email'=>'hello@shako-training.example','label'=>…,'submit'=>…,'notice'=>…,'subject'=>…])`;
  - order of preference: MailPoet → MC4WP, with optional explicitly assigned CF7/WPForms newsletter ids (never the contact form);
  - without plugins: a required email field + submit, posted as a native mailto POST, with the notice "This opens your mail app to send the request; you are not subscribed yet."
- **Tokens:** map the theme tokens to `--sp-form-*`:

| Token | Light ground (white card on `#EEF3E6`) | Dark ground (footer pine row) |
|---|---|---|
| Input background | `#FFFFFF` | `#46564A` |
| Input border | 1px `#B9C2B7`, r6 | `#8FA090`, r6 |
| Text | `#26302A` | `#FFFFFF` |
| Label | 0.875rem/600 | 0.875rem/600 |
| Focus | 2px `#556656` outline, offset 2 | 2px `#EBD775` |
| Submit | pine `#556656`, white text, r160, hover `#46564A` | straw `#EBD775`, ink text |
| Error | `#A8432A` text + border, message under the field | `#F3B9A6` text |
| Success | `#2F6B45` on `#DCEBDF` | `#DCEBDF` text |

  The tokens apply to the CF7, WPForms, MailPoet, MC4WP and Jetpack class-scoped selectors only, never to global `input`.
- **i18n semantic keys (in inc/i18n/en.php first, extracted with `L10N_SEMANTIC=1`):** forms_name, forms_email, forms_phone, forms_course, forms_start, forms_message, forms_consent, forms_send, forms_subscribe, forms_mail_notice, forms_mail_subject, forms_book_subject, forms_error_required, forms_error_email, forms_success, contact_email, plus newsletter intro and privacy copy. All five languages (en, zh-TW, ja, fr, de) are rewritten for each locale.
- **Restrictions:** no reveal on any form, and no form, table or search box in the first screen. `form-runtime-check.php` (5 languages, no plugin) and `repo-gates.sh forms` must pass.

---

## 13. Home page acceptance checklist
- [ ] Two-tier header: the utility tier has chevron links, an outline pill, a solid "Book a place" pill and a working Standard|Large switch (CSS only, visible focus); a full-width solid pine nav bar holds exactly one navigation block and is sticky.
- [ ] Hero = split-photo-left / on-solid-panel / logo-row: the illustration fills the left 58 % and a solid pine panel takes the right 42 %, with the emblem, a two-colour H1 of at least 4.25rem (4.5rem used) and two pill buttons; there is no text on the illustration.
- [ ] Hero window cross-fades scenes #1-#3 (5000/500 ease), the next-scene sliver is visible at the right edge, and everything is static under `?sp-static` and reduced motion.
- [ ] Hero foot: the timeline line with 5 square ticks + "Start work" + Pause, and the logo row with 5 fictional text wordmarks.
- [ ] The straw next-intake bar (r8, full straw) is under the hero, its top visible at 1440 x 900.
- [ ] Four-lobed plates are clearly visible in the hero, the timeline thumbnails and the course cards.
- [ ] Sticky day-by-day timeline with 5 rows, `sp-stagger` + `sp-reveal--up`; it is static below 900 px.
- [ ] Count strip with `sp-count`; the numbers match section 9.
- [ ] Pickup row: 4 cards, 2:1 images, Ø22 circle chevrons, 15 px square dots.
- [ ] Yard band `sp-parallax` with `--sp-par` 8 % / 5 % on mobile, the quote card outside the moving layer, and `check-parallax.mjs` passes.
- [ ] Fees table with 7 rows, full width at ≥782 px, price column nowrap and right-aligned, stacked on mobile.
- [ ] Tab-look notice list with pastel r2 chips, plus the story card.
- [ ] Newsletter slot below the first screen: email + submit work without plugins and the notice is shown.
- [ ] Visit block, gradient footer.
- [ ] At least 8 image positions (14), no repeats on the page, all images in the same STYLE, no text or logos in the images.
- [ ] At least 250 English words and at least 3 narrative paragraphs of 20+ words.
- [ ] First-screen saturated share ≤12 % (script cap 15 %).
- [ ] At 390 px: no horizontal overflow, no vertical or absolutely positioned labels, no overlapping text; auto-gates pass with `1 1`.
- [ ] Fonts load through theme.json fontFace; the editor matches the front end.
