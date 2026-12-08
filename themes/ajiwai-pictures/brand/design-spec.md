# Ajiwai Pictures - Design spec (stage 1)

Row b52-2 · landing (landing-longform) · archetype editorial-magazine · nav overlay · font_direction **serif** (Fraunces / Source Sans 3; CJK headings Noto Serif TC / Noto Serif JP) · palette "ink" ( #2C2A28, quiet) · IMAGERY **photo** (film-grain).
Reference: https://dancyu.jp/ (primary) · Secondary: https://www.secondary.com/ · tokens: `brand/reference-tokens.md` (cited below as tok(a)…tok(g)). No ref PNGs exist (headless capture failed in research); do not cite any.

Industry: an independent food photographer who makes printed lookbooks for restaurant groups. Home is one long conversion page with an anchor menu and **one repeated CTA, "Book a kitchen day" → `#book`**. Everything written here (numbers, names, image ids) is binding for stage 1 and stage 2 and for all five languages.

---

## 1. Borrowed signature techniques (all three must be obvious at a glance; do not soften any of them)

### T1 - Two-track key visual: an image track and a caption track that never overlap, tied by a shared counter
- **Source:** dancyu.jp first screen. The key visual is built from two separate Swiper tracks: `block__key-visual-image` (the photograph) and `block__key-visual-overview` (category label in red, feature title, summary). Text never sits on the photo; the two tracks are linked only by the slide index / pagination. Black/white page, one red accent (tok(a), tok(e), tok(g)).
- **Ours (home hero, then every inner page head):** a 50/50 split. Left half = the **image track**: one film-grain photograph mounted in an **ink film-rebate frame** (block style `aj-rebate`): Group background #2C2A28, padding `14px 14px 14px 34px` (the wider left edge is the rebate), r0. On the 34px left edge a column of sprocket notches: a decorative `::before` (empty `content:""`), `left: 11px; top: 14px; bottom: 14px; width: 12px; background: repeating-linear-gradient(180deg, #F2F2F0 0 8px, transparent 8px 22px)` (square notches, 12×8px every 22px). Bottom-left inside the rebate, the **frame code** as real block text (`<p class="aj-frame-code">14A ▸ PLATE 01</p>`): Source Sans 3 0.6875rem/1 600 uppercase `letter-spacing: .2em`, colour #F2F2F0 at 72% opacity, writing-mode horizontal, positioned in the bottom 14px rebate strip (`position:absolute; left: 34px; bottom: 0; height: 14px; line-height: 14px`) on ≥782px only.
  Right half = the **caption track** on white: red category label → title → long caption → CTA → **track counter** "01 / 12" with a 160px 1px rule whose first 1/12 is red (static dancyu pagination; the same "01" as the frame code ties the two tracks).
- **Rules:** no text on the photograph, ever (except the frame code in the ink rebate, which is outside the picture area). The rebate is ink, never grey or white. The split is 50/50 at ≥1100px, the photo flush to the viewport's left edge and to the top of the page.
- **Do not weaken:** the ink rebate with notches + frame code; the long caption (≥55 words, not a one-liner); the red label + red counter segment; the hard separation between tracks.

### T2 - Red-numeral index rows (call sheet / contents ledger)
- **Source:** dancyu.jp lists (ranking and series lists: a red numeral or red category word at the left, a black title, thin rules, a small arrow icon `ico_arrow_r.svg`; tok(f)) combined with the secondary reference's contents index (ruled rows with a page number at the right edge).
- **Ours (home H2 "A kitchen day", H4 index part, H5 colophon, H6 rates; inner pages see table):** a full-width ruled list, `border-top: 1px solid #2C2A28` on the list, each row `border-bottom: 1px solid #D6D5D2`, padding `22px 0`, grid `140px 120px 1fr auto` (≥1100px): col 1 = **red numeral** (time stamp "08:40", or "No. 14", or row number) in Fraunces 1.75rem/1 300 `font-variant-numeric: tabular-nums lining-nums` #CC0700; col 2 = small sans label (shot no., city, role) Source Sans 3 0.8125rem 600 uppercase .16em #5C5955; col 3 = the line (dish / lookbook / person / service) Fraunces 1.375rem/1.35 400 #2C2A28 with an optional one-line note under it in Source Sans 3 1rem/1.6 #5C5955; col 4 = right-aligned value (plate count, pages, price, duration) Source Sans 3 1.0625rem 600 `white-space: nowrap` + 16px arrow SVG (1.5px stroke, ink; red on hover) where the row is a link.
- **No icons, no cards, no boxes, no zebra fills.** Hover on link rows: numeral and arrow stay red, line underlines 1px offset 6px, `transition: color .3s cubic-bezier(.23,1,.32,1)` (tok(g)).
- **Do not weaken:** the red numerals (not grey), hairline rules only, the right-hand value column aligned on one edge.

### T3 - Plate-and-caption spread on a narrow centred column
- **Source:** secondary.com article pages (serif + sans pairing; a single large photograph followed by a one-line sans caption set flush-left under it; the reading text in a narrow centred column with very wide margins; quiet white ground) + dancyu's long dish captions.
- **Ours (home H1 brief, H3 band caption, H4 spreads; inner pages see table):** a centred reading column `max-width: 640px` (≈34em at 17px) for prose; one photograph wider than the column (`max-width: 880px` centred, or a two-photo **spread** of two 3:4 photos that abut with a 2px gutter in #2C2A28 at 12% opacity like a book's fold), and under every photo a **plate caption**: Source Sans 3 0.8125rem/1.5 400 #5C5955, starting with the plate number in red 600 ("Plate 04 —"), then dish, kitchen, city, time of light ("…, Saint-Aubel, 08:40"). Caption margin-top 12px, left-aligned to the photo edge.
- **Do not weaken:** every photo outside the hero gets a plate caption (home, Lookbooks, Kitchen day, About, posts); the narrow column stays narrow (never widen prose beyond 640px).

### Continuation into inner pages (each technique on ≥4 inner pages)

| Page | T1 two-track head | T2 index rows | T3 plate-and-caption |
|---|---|---|---|
| About | ✔ head (img-11, frame "02A") | ✔ colophon of 7 people + facts | ✔ narrow story column + img-09 with caption |
| Lookbooks | ✔ head (img-12, frame "03A") | ✔ contents index of the 4 lookbooks | ✔ one spread per lookbook (8 photos captioned) |
| Kitchen day | ✔ head (img-13, frame "04A") | ✔ full call sheet (11 rows) + 5 booking steps | ✔ img-03 with caption |
| Rates & terms | ✔ head (img-15, frame "05A") | ✔ price list (7 rows) + payment terms rows | ✔ narrow terms column |
| Contact (Book) | ✔ head (img-16, frame "06A") | ✔ studio facts rows (address, hours, replies) | - |
| Newsletter | ✔ head (img-06, frame "07A") | ✔ "What the letter carries" 4 rows | ✔ narrow column |
| Notes (posts list) + single post | single: ✔ post head is a two-track split (featured image left in rebate) | list: ✔ red date numerals | single: ✔ narrow column, captioned images |
| Privacy / Terms / Thanks | ✔ compact head (no photo; rebate strip 34px high, ink, with notches, above the title) | ✔ section index | narrow column |

---

## 2. Key visual concept

**(1) Reference first screen, story, signature motion.** dancyu's first screen is one large food photograph - a single dish or a cook's hands, shot close in natural light - that fills the key-visual area, while the feature's red category label, title and summary live in a **separate overview track** beside/below it; the two tracks slide in step (Swiper, 7 slides) with pagination. The page around it is black/white with one red accent. The story: **one dish, looked at long enough to be worth a whole feature** - a magazine that opens on a plate, not on a grid. Motion: slide changes move the photo track and the caption track together; links/buttons change colour/width in .3-.5s `cubic-bezier(.23,1,.32,1)` (tok(g)).

**(2) Our translation (food photographer for restaurant groups; same composition idea, same motion idea, same image type = real food photography).** Our lookbooks also open on a single plate, so the first screen is **Plate 01 of a lookbook**: a finished dish - charred hispi cabbage with brown butter and a spoon of whey on a pale stoneware plate - on a steel-topped table by a tall window at 08:40, film grain, side light. It sits in the left half inside an ink film-rebate mount (the negative it came from), frame code "14A ▸ PLATE 01". The right half is the caption track: red label "Food photography for restaurant groups", the studio name, then a long dancyu-style caption that tells this plate's story and what we do, then the single red CTA, then the "01 / 12" counter (the lookbook has 12 opening plates). Below the split, the **info bar** (hero_footer) in ink: kitchens, cities, years in print, next open kitchen days. dancyu's sliding tracks become: the photo moves slowly in **parallax inside its fixed rebate** while the caption track stays still (image track and text track still move independently); no slider, no autoplay.

**(3) KV checklist (all visible in the first screen at 1440x900 and 1280x800; #1, #2, #3, #5 also at 390x844)**

| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Large key-visual food photograph, natural light, one dish | Plate 01: charred hispi cabbage, brown butter, whey, pale stoneware, steel table, tall window, 08:40 side light, film grain, 4:5-ish crop inside an ink film-rebate (notches left, frame code "14A ▸ PLATE 01") | left 50%: x 0-720, y 0-828 at 1440x900; flush left and top | `sp-parallax` on the rebate Group, `--sp-par: 8%` (mobile 6%); the rebate frame itself is still | img-01 |
| 2 | Overview track separate from the image: red category label + title + summary | Red label "FOOD PHOTOGRAPHY FOR RESTAURANT GROUPS" → H1 "Ajiwai Pictures" Fraunces 4.5rem → long caption (≈60 words, Fraunces 1.375rem light) | right 50%: x 816-1344, vertically centred in y 88-828 | none (hero: no reveal) | - |
| 3 | Single red accent (#CC0700) | Solid red button "Book a kitchen day" → `#book` + ink text link "See the lookbooks" | under the caption, 40px below | colour .3s `cubic-bezier(.23,1,.32,1)` hover only | - |
| 4 | Slider pagination tying the two tracks | Track counter "01 / 12" + 160px 1px rule with red first 1/12; frame code "PLATE 01" in the rebate | counter: bottom of the right track (y ≈ 760); frame code bottom-left of the rebate | none | - |
| 5 | Bottom link row / series strip under the KV | Info bar (ink #2C2A28, 72px): **38** kitchens · **9** cities · **11** years in print · Next open kitchen days: March 2027 → | full width, y 828-900 | `sp-count` on the three numbers (1.2s easeOutCubic; values never hidden) | - |
| 6 | Black/white page, overlay-free masthead | Overlay header: white wordmark on the photo's top-left (on a 140px top scrim of the photo Group), anchor menu in ink on the white right half, red pill | y 0-88 | none | - |

The scene is mandatory: img-01 must be **one finished plate by a window** with visible film grain and side light. A table full of dishes, a restaurant interior, a chef portrait or a flat-lay of ingredients is a fail. "Adapted, not copied" here means: our own dish, our own photo, our own words - never "drop the scene".

---

## 3. First-screen composition

**hero_composition: split-photo-left · hero_text: beside-photo · hero_footer: info-bar · hero_fingerprint: split-photo-left/beside-photo/info-bar**

- **split-photo-left:** block `aj-hero` = Group, full width, background #FFFFFF, grid `grid-template-columns: 1fr 1fr` (≥1100px), height `clamp(560px, calc(100svh - 72px), 828px)` (828px at 900 tall, 728px at 800). Column 1 = Group `aj-rebate sp-parallax` (`--sp-par: 8%`, `overflow: clip`, `position: relative`, height 100%), flush to the viewport's left edge and to y 0; its direct child `figure>img` = img-01, `object-fit: cover; object-position: 50% 55%` (the plate sits in the lower-middle third), filling the area inside the rebate padding. Top scrim for the overlay wordmark is a pseudo-element **of the rebate Group** (not of the moving image): `::after { left:34px; right:14px; top:14px; height:140px; background: linear-gradient(180deg, rgba(20,19,18,.42), rgba(20,19,18,0)); }`. No headline on the photo.
- **beside-photo:** column 2 = Group, `padding: 88px 96px 64px` (left 96px from the split), content `max-width: 528px`, `display:flex; flex-direction:column; justify-content:center`:
  1. Red label: "Food photography for restaurant groups" Source Sans 3 0.8125rem/1.4 600 uppercase `.16em` #CC0700, margin-bottom 24px.
  2. H1 "Ajiwai Pictures": Fraunces 400, `font-variation-settings: "opsz" 144, "SOFT" 30`, `font-size: clamp(2.75rem, 1.6rem + 3.6vw, 4.5rem)` (72px at ≥1280), line-height 1.02, letter-spacing -.02em, #2C2A28.
  3. Caption (the dancyu overview), Fraunces 300 1.375rem/1.55 #2C2A28, margin-top 28px, ≈60 words: "Plate 01. Charred hispi cabbage, brown butter and a spoon of whey, photographed at 08:40 by the east window of a forty-cover kitchen in Saint-Aubel. We make printed lookbooks for restaurant groups, one plate at a time, in your own kitchens and your own light - so the book reads like your food tastes."
  4. Actions, margin-top 40px, gap 28px, baseline-aligned: red button "Book a kitchen day" (solid #CC0700, white Source Sans 3 1rem 600, height 52px, padding 0 28px, r0 - dancyu buttons are square, tok(d); hover #A30500, .3s `cubic-bezier(.23,1,.32,1)`) → `#book`; text link "See the lookbooks" Source Sans 3 1rem 600 #2C2A28, 1px underline offset 6px + arrow → `#in-print`.
  5. Counter at the bottom of the column (`margin-top: auto`, 48px above the info bar): "01 / 12" Source Sans 3 0.8125rem 600 .16em #5C5955 + a 160px × 1px rule #D6D5D2 with the first 13.3px #CC0700.
- **info-bar:** block `aj-infobar`, full width, background #2C2A28, height 72px, container 1200px, grid of 4 equal cells divided by `1px solid rgba(242,242,240,.18)`; each cell: number Fraunces 1.75rem 300 #FFFFFF `sp-count` + label Source Sans 3 0.875rem 500 #D6D5D2 on one line ("38 kitchens", "9 cities", "11 years in print"); cell 4 "Next open kitchen days · March 2027 →" Source Sans 3 0.9375rem 600 #FFFFFF, underline on hover, link to `#book`.
- **Overlay header (nav: overlay; exactly one menu):** template part `header`, `position:absolute; inset: 0 0 auto 0; z-index:10; height: 88px`. Left (over the photo, x 58 = 34 + 24): wordmark "Ajiwai Pictures" Fraunces 1.25rem 500 #FFFFFF + a 10×14 inline SVG film-frame mark (1.5px white outline, red 3px dot). Right half (over white, aligned to the caption track's left edge at x 816 → right padding 48px): one Navigation block - Brief · Kitchen day · In print · Rates · Notes - Source Sans 3 0.9375rem 600 #2C2A28, gap 28px, current/hover 1px red underline offset 6px; then pill/button "Book a kitchen day" in red, height 40px, padding 0 18px, r0 (the same CTA; it is the one repeated CTA). Anchors: `/#brief`, `/#kitchen-day`, `/#in-print`, `/#rates`, `/notes/`. Not sticky. Language switcher lives in the footer and mobile menu only. Below 1100px: header becomes a solid white 64px bar (wordmark ink), menu toggle right.
- **Inner pages** reuse the header in its solid variant (white bar 88px, ink wordmark) because their heads start with the T1 split below the bar.

**Mobile (390x844):** header 64px solid white. Then the rebate full-width (`padding: 10px 10px 10px 26px`, notches 8px wide), image `aspect-ratio: 4/5` (≈ 438px tall), parallax `--sp-par: 6%`. The frame code moves **below** the rebate as a normal paragraph (static, not absolute). Then caption track padding `28px 20px`: label, H1 2.75rem, caption 1.1875rem/1.55, button full width 52px. Counter hidden <782px. Info bar: 2×2 grid, cells 64px, numbers 1.5rem. No vertical text, no absolutely positioned labels over text, nothing overlapping.

---

## 4. Home blocks (landing-longform; one anchor menu; one repeated CTA → `#book`)

| # | Block (anchor) | Purpose | Layout | Photos | Copy weight |
|---|---|---|---|---|---|
| H0 | Hero + info bar | KV, who/what, the one CTA | section 3 | img-01 | label + H1 + 60-word caption |
| H1 | The lookbook brief (`#brief`) | what a lookbook is for a restaurant group; what we deliver | **T3**: centred column 640px: red label "The brief" → H2 "A lookbook should taste like the menu." (Fraunces 3.25rem, centred) → 3 paragraphs (≈190 words, left-aligned in the column, first paragraph with a 3-line Fraunces drop cap in #2C2A28) → img-02 at 880px wide 3:2 + plate caption "Plate 04 — Six plates at the pass before service, Harbour Room, Porthaven, 11:20" | img-02 | ≈190 words |
| H2 | A kitchen day (`#kitchen-day`) | how one day runs; what 14 plates means | 12-col grid: col 1-4 = `position: sticky; top: 112px` Group: H2 "One kitchen, one window, fourteen plates." + 60-word lede + img-03 4:5 with caption; col 6-12 = **T2 call sheet** of 8 rows (time · shot · dish/action · value), `sp-stagger` parent, rows `sp-reveal sp-reveal--up` | img-03 | ≈60 words + 8 rows |
| H3 | Window band | breathing space; the light we work with | full-bleed Group `aj-band sp-parallax` (`--sp-par: 10%`, mobile 6%), height `clamp(360px, 62svh, 620px)`, direct `figure>img` img-04; **under** the band (not on it) a T3 caption line in the container + centred pull quote Fraunces italic 300 2.25rem/1.3 (max 24ch) by Adaeze Okon, chef-owner of Fennwick Hall (fictional) | img-04 | 1 quote (≈22 words) |
| H4 | Kitchens in print (`#in-print`) | proof: four lookbooks | red label + H2 "Four lookbooks, thirty-eight kitchens later." → **two T3 spreads**: No. 14 Salt & Ember (img-05 + img-06 abutting, 3:4 each, spread width 880px left-aligned, text column right 320px with T2 facts: kitchens / cities / pages / days) and No. 12 Tidewater (mirrored, img-07 + img-08) → then a **T2 index** of the other two (No. 09 Maison Orrin, No. 07 Fennwick Hall) as link rows → `/lookbooks/#…`; figures `sp-reveal sp-reveal--zoom` | img-05, img-06, img-07, img-08 | ≈2×45 words + 2 rows |
| H5 | Colophon (`#studio`) | who is in the kitchen; the studio | the secondary reference masthead: 5/7 split - left img-09 3:2 with caption; right a two-column **T2 credits list** of the 7 people (red role numeral 01-07, role label, name, one line) + 70-word studio paragraph above it + text link "About the studio →" | img-09 | ≈70 words + 7 rows |
| H6 | Rates & terms (`#rates`) | prices, plainly | **T2 price list** full container width (1200px): 7 rows (section 8), price column right, nowrap; under it three short terms rows (deposit 30%, contact sheets 48 h, licence 2 years) + link "Full terms →" `/rates/`. **No reveal** on the table | - | 7 + 3 rows |
| H7 | Book a kitchen day (`#book`) | the single conversion block | ink band #2C2A28, padding 128px 0: grid 7/5 - left: red label "Booking spring 2027", H2 white Fraunces 3.5rem "Book a kitchen day.", 70-word paragraph #D6D5D2, three facts in T2 mini-rows on ink (from €2,400 · 8 hours · up to 14 plates) with rules rgba(242,242,240,.18), red button "Book a kitchen day" → `/contact/` + text "or write to hello@ajiwai-pictures.example"; right: img-10 in a **T1 rebate** (frame "36A ▸ PLATE 12" - the lookbook's last plate, closing the 01/12 story) | img-10 | ≈70 words |
| H8 | Notes + letter | recent notes; waitlist letter | top: H2 "Notes from the pass" + 3 latest posts as **T2 rows** (red date numerals "03.11", category label, title, read →) via Query Loop; bottom: 1px ink rule, then a 6/6 strip: left "The open-kitchen-days letter" + 40 words, right the **newsletter form slot** (email + submit + notice). No reveal on the form | - | ≈40 words |

Home photo positions: img-01, 02, 03, 04, 05, 06, 07, 08, 09, 10 = **10 distinct photos** (≥8 ✔), none repeated.

### 4.1 Narrative paragraphs (draft; rewrite freely, keep the facts)
- **H1 brief:** "A restaurant group's lookbook is read by the people who decide whether to walk in: landlords, investors, hotel partners, the next sous-chef you hope to hire. They read it the way they will eat with you - slowly, plate by plate. So we photograph your food where it is cooked, at the window your cooks already know, and we sequence the book like a menu: a first plate that sets the tone, a middle that shows range, a last plate that makes them hungry." / "A commission starts with a thirty-minute brief call and a one-hour recce in each kitchen. Then come the kitchen days: eight hours, up to fourteen plates, one window. Contact sheets reach the chef within 48 hours; final files and print-ready pages follow in ten working days." / "We do not bring a set, a studio table or plates that are not yours. Everything in the book is something a guest can order."
- **H2 lede:** "A kitchen day follows the light, not the clock. We arrive before the first delivery, shoot while the window is soft, stop for staff meal, and finish with the chef at the contact sheet."
- **H5 studio:** "Ajiwai Pictures is a studio of seven in a former net loft at 14 Quay Lane, Porthaven. Ines Halloran started it in 2015 after printing her first lookbook for a single harbour kitchen. Since then: thirty-eight kitchens, nine cities, the same window-light rule."
- **H7:** "We book kitchen days in seasons so every group gets the same care. Spring 2027 opens on 1 March; we hold four kitchen days a week and never more than two groups at once. Tell us how many kitchens, which cities and the month you open your new menu, and Maren will come back within two working days."

### 4.2 Comparison with recent homes (structure must not repeat)

| Theme | Home block order |
|---|---|
| Madoguchi Studio | full-bleed photo + headline below stripe + card row → framed panel → horizontal route → text-only triptych → parallax band → violet tile panel → start panel → notes + letter strip |
| Baitai Desk | About → Rates → Sample kit → Shows → How it works → Case notes → Contact → Newsletter |
| Nedan Partners | split-photo-left / on-solid-panel / timeline hero → services / proof rows → CTA |
| Akinai Cohort | split-photo-right / beside-photo / booking-bar hero → cohort lanes → reading wheel → cobalt next-step band |
| Henshu Studio | fixed right issue rail → ruled cover shelf → stage caption photo |
| **Ajiwai Pictures** | **split photo-left in an ink film rebate + long caption track + ink info bar → centred narrow brief with one captioned plate → sticky photo + red-numeral call sheet → full-bleed window band with caption under it → two abutting-photo lookbook spreads + index rows → masthead colophon → full-width price ledger → ink booking band with a closing rebate → notes rows + letter** |

Why not alike: Nedan also splits photo-left, but its text sits on a solid panel and its footer is a timeline; ours keeps the photo inside a **film-rebate mount** with a frame code, the text on bare white as a long caption, and an **ink info bar** of counts. Akinai's split is photo-right with a booking bar. No recent theme uses a centred 640px reading column, a call sheet with red time numerals, abutting two-photo spreads with a fold gutter, a masthead-style colophon, or a closing rebate that answers the hero (01 → 12). No card row, no tile, no stripe, no rail, no shelf, no triptych. Shared elements are only generic (rates, notes + newsletter), and both take the T2 ledger form here.

---

## 5. Inner pages (10 pages + Notes list + 3 posts; header anchors on home, footer lists all pages)

| Page | Slug | Key content | Techniques | Images (no repeat within the page) | Form |
|---|---|---|---|---|---|
| About | about | founded 2015 by Ines Halloran; first lookbook for one Porthaven harbour kitchen; why only restaurant groups; the window-light rule; how a commission is staffed; facts 2015 · 7 people · 38 kitchens · 9 cities; colophon of all 7 people with one-line bios; principles (3 T2 rows: "Only food a guest can order", "Your kitchen, your window", "The chef sees every frame") | T1 head; T3 story; T2 colophon | head img-11; img-09 | - |
| Lookbooks | lookbooks | contents index of 4 lookbooks (T2, anchors `#salt-and-ember` `#tidewater` `#maison-orrin` `#fennwick-hall`); per lookbook: one spread + facts (group, kitchens, cities, days, pages, year) + 120-word story + chef quote | T1 head; T2 index; T3 spreads | head img-12; img-05+06, img-07+08, img-14+img-04, img-02+img-17 | - |
| Kitchen day | kitchen-day | the full call sheet (11 rows, section 8), what we need from your kitchen (5 T2 rows: window access from 07:30, a two-metre table, the dishes as on the menu ×2, one cook for 8 hours, staff-meal slot), the 5 booking steps as T2 rows; a parallax band img-04 (`--sp-par: 10%`) between call sheet and steps | T1 head; T2 ×3; T3 caption | head img-13; img-03, img-04 (band) | - |
| Rates & terms | rates | **price table** (7 rows, section 8), payment (30% deposit to hold dates, 70% on final files), cancellation (free up to 21 days, 50% of the day after), licence (2 years print + web, extension €900/year), travel at cost outside Porthaven, what is not included (printing, menu copy, translation) | T1 head; T2 table + terms rows; T3 narrow column | head img-15 | - |
| Notes | notes | posts list (role `posts`, empty content), template shows T2 rows with red date numerals + featured image thumbnail 4:5 at 120px on ≥782px | T2 | post images | - |
| Contact (Book a kitchen day) | contact | intro (who replies: Maren Holt, producer; within 2 working days), **booking form slot**, studio facts T2 rows (address, hours, kitchen days, email), "What to tell us" 5 rows | T1 head; T2 | head img-16 | contact slot |
| Newsletter (open-kitchen-days letter) | newsletter | waitlist for the season calendar: 4 letters a year, first access to open kitchen days 48 h before the calendar is public, one plate and its story per letter; **newsletter slot**; "What the letter carries" 4 T2 rows | T1 head; T2; T3 column | head img-06 | newsletter slot |
| Privacy | privacy | plain-language policy (contact form data, letter emails, analytics none by default, retention 24 months) | compact rebate head; T2 index | - | - |
| Terms | terms | terms of commission (mirror of Rates & terms facts) | compact rebate head; T2 index | - | - |
| Thanks | thanks | "Your request is on its way" + what happens next (3 T2 rows) + back to home | compact rebate head; T2 | - | - |
| Posts ×3 | — | (1) "What a window gives you at 08:40" (img-17, cat Kitchen days), (2) "Why the chef sees every frame" (img-18, cat Print), (3) "A press check in Lowmere" (img-14, cat Print) | single: T1 head, T3 column | one each | - |

Categories: Kitchen days, Print. Tags: light, sequencing, press-check.

---

## 6. Colour (dancyu relationships kept: white ground, near-black ink, one red at <3%)

| Token | Hex | Role | Share (home) | Source |
|---|---|---|---|---|
| `ink` | #2C2A28 | text, rebate, info bar, H7 band, footer | ≈22% | row hex; dancyu #262626 (tok(a)) +1.6% lightness, warmed - within ±5% |
| `paper` | #FFFFFF | ground | ≈50% | dancyu #FFF (tok(a)) |
| `proof` | #F2F2F0 | H5 colophon ground, notches, form surface on ink | ≈6% | dancyu #FFF −5% lightness (the secondary reference-like quiet off-white; cool, not beige) |
| `muted` | #5C5955 | captions, labels | text | ink +20% lightness for small text (AA 6.9:1 on white) |
| `rule` | #D6D5D2 | hairlines | lines | ink at ~18% on white |
| `red` | #CC0700 | CTA, numerals, labels, counter segment | <3% | dancyu accent #CC0700 (tok(a)), unchanged |
| `red-dark` | #A30500 | hover | - | #CC0700 −8% lightness (hover state only) |
| photos | film-grain, muted grade | - | ≈20% | dancyu photo-led KV (tok(e)) |

- **First-screen saturated share: hard cap 30%** (row: min(30%, reference); dancyu's KV is ~85-90% photo). Target ≤15%: photos use the muted film grade in the STYLE string; only the plate's own colours and the red CTA are saturated. Check with `scripts/check-first-screen.py`.
- Contrast: white on #CC0700 5.8:1; #CC0700 on white 5.8:1; #D6D5D2 on #2C2A28 10.6:1. No beige/cream anywhere; no gradients except the photo scrim.

## 7. Type (font_direction: serif)

- **Fonts (theme.json `fontFamilies` + `fontFace`, woff2 in `assets/fonts/`, same in editor and front end):**
  - `display`: **Fraunces** variable (opsz 9-144, wght 300-600, SOFT axis optional), latin + latin-ext (fr/de). Stack: `"Fraunces", "Noto Serif TC", "Noto Serif JP", Georgia, serif` - CJK via `:lang()` below.
  - `body`: **Source Sans 3** variable (wght 400-700), latin + latin-ext. Stack: `"Source Sans 3", "Helvetica Neue", Arial, sans-serif`.
  - zh-TW headings: `:root:lang(zh-TW)` display stack `"Fraunces", "Noto Serif TC", "Songti TC", serif` with **Noto Serif TC** (Ming serif) subset woff2 (weights 500 + 600) bundled. Body zh-TW: `"Source Sans 3", "PingFang TC", "Microsoft JhengHei", sans-serif` (system; must not contain Noto Serif TC or any Japanese font - repo contract).
  - ja headings: `"Fraunces", "Noto Serif JP", "Hiragino Mincho ProN", serif` with **Noto Serif JP** subset woff2 (500 + 600). Body ja: `"Source Sans 3", "Hiragino Sans", "Yu Gothic", Meiryo, sans-serif`.
  - Subsets per Hokuto/Hada workaround (not the broken subset script). Copy `shared/inc/editor-lang.php` to `inc/editor-lang.php` and require it (style.css has `:lang(` rules). All families listed in theme-meta.json `fonts[]` with licence files (OFL) and named in readme.txt.
- **Scale (theme.json fontSizes; max ≥4.25rem):**

| Slug | Size | Use | Weight / line-height / tracking |
|---|---|---|---|
| `xx-large` | clamp(2.75rem, 1.6rem + 3.6vw, 4.5rem) | hero H1 | Fraunces 400, opsz 144, 1.02, -.02em |
| `x-large` | clamp(2.25rem, 1.5rem + 2.2vw, 3.25rem) | H2 (H7 3.5rem via `huge-band` = clamp(2.5rem,1.6rem+2.6vw,3.5rem)) | Fraunces 400, 1.08, -.015em |
| `large` | 1.75rem | H3, red numerals, info-bar numbers | Fraunces 300-500, 1.2 |
| `lede` | 1.375rem | hero caption, call-sheet lines, ledes | Fraunces 300, 1.55 |
| `medium` | 1.0625rem | body | Source Sans 3 400, 1.7 |
| `small` | 0.8125rem | labels, captions, counter | Source Sans 3 600 uppercase .16em (labels) / 400 1.5 (captions) |

  - zh-TW / ja: heading sizes ×0.75 (H1 3.375rem), weight 500, letter-spacing .02em, no uppercase; body line-height 1.85; no italics (pull quote uses weight 300 upright). fr/de: `hyphens: auto` on body and H2/H3; German H1 stays one word "Ajiwai Pictures" (no hyphenation in H1).
  - Source: dancyu base 15px, section text 1.5-1.8rem, bold headings (tok(b)); the secondary reference serif display + sans text pairing. We take the secondary reference's lighter serif headings and dancyu's label/red system; body 17px (dancyu 15px +2px for long reading in Latin).

## 8. Fixed facts (brand.md must match; identical in every language)

- **Studio:** Ajiwai Pictures, independent food photography studio for restaurant groups. Founded **2015** by **Ines Halloran**. Studio: **14 Quay Lane, Porthaven** (fictional harbour city). Email hello@ajiwai-pictures.example. Studio hours **Tue-Fri 09:00-17:00**; kitchen days **Mon-Sat, 07:30-17:00**, by booking; replies within **2 working days**.
- **Counts:** **38** kitchens · **9** cities · **11** years in print (2015-2026) · **7** people · **4** lookbooks featured · **12** opening plates per lookbook sequence · up to **14** plates per kitchen day · kitchen day **8** hours · contact sheets within **48 hours** · final files in **10 working days** · spring 2027 bookings open **1 March 2027** · max **4** kitchen days a week, **2** groups at once.
- **Cities (9, fictional):** Porthaven, Lowmere, Saint-Aubel, Kessler Bay, Marrowgate, Elsby, Vantor, Brindle Cross, Oriel Point.
- **People (7):** 01 Ines Halloran - photographer, founder · 02 Theo Marchetti - food stylist · 03 Aiko Brandt - prop and surface stylist · 04 Samuel Okafor - digital technician and retouching · 05 Maren Holt - producer (bookings, call sheets) · 06 Priya Vance - lookbook designer (sequencing, print files) · 07 Jonah Reyes - assistant, light.
- **Lookbooks (4):**
  - No. 14 **Salt & Ember** - 6 kitchens, 3 cities (Porthaven, Lowmere, Saint-Aubel), 6 kitchen days, 96 pages, 2025.
  - No. 12 **Tidewater Noodle Bar** - 3 kitchens, Kessler Bay, 3 kitchen days, 48 pages, 2024.
  - No. 09 **Maison Orrin** - 1 kitchen, Saint-Aubel, 2 kitchen days, 32 pages + menu set, 2023.
  - No. 07 **Fennwick Hall** - 4 kitchens, 2 cities (Marrowgate, Porthaven), 4 kitchen days, 64 pages, 2022. Quote: Adaeze Okon, chef-owner.
- **Rates (7, EUR, excl. VAT):** Half kitchen day (4 h, up to 6 plates) **€1,350** · Kitchen day (8 h, up to 14 plates) **€2,400** · Lookbook commission (3 kitchen days, sequencing, 48-page print files) **€8,900** · Group lookbook (up to 6 kitchens, 6 days, 96 pages, print-ready) **€16,800** · Food styling with Theo (per day) **€650** · Press check at the printer (one day) **€480** · Licence extension (per extra year, one lookbook) **€900**.
- **Terms:** 30% deposit holds dates, 70% on final files; free cancellation up to 21 days before, 50% of the day after; licence 2 years print + web; travel at cost outside Porthaven.
- **Call sheet (kitchen day, 11 rows; home shows rows marked *):** 07:30 load-in, window check* · 08:10 first plate cooked · 08:40 Plate 01, window light* · 09:30 Plates 02-04* · 10:45 Plates 05-07 · 11:30 hands and the pass* · 12:30 staff meal - no shooting* · 13:30 Plates 08-11* · 15:00 Plates 12-14* · 16:00 contact sheet with the chef* · 17:00 wrap.
- **Booking steps (5):** 01 Brief call (30 min, free) · 02 Recce (1 hour per kitchen, a week before) · 03 Kitchen day(s) · 04 Contact sheets (48 h) · 05 Final files + print pages (10 working days).

## 9. Scroll effects & parallax (sp-scroll v2 only; copy `pipeline/assets/sp-scroll/` unchanged)

Three effect kinds on home: **parallax**, **reveal (up / zoom, with stagger)**, **count**. Hero: no reveal.

| Effect | Class | Where | Source and timing |
|---|---|---|---|
| Parallax (hero) | `sp-parallax`, `--sp-par: 8%` (≤781px: 6%) | H0 rebate Group `aj-rebate`; moving layer = its `figure>img` (img-01); the rebate frame, notches, frame code and scrim do **not** move; foreground text is in the other column | dancyu: image track moves independently of the caption track (Swiper); ours as scroll-driven drift, linear, CSS `animation-timeline: view()` / JS fallback |
| Parallax (band) | `sp-parallax`, `--sp-par: 10%` (≤781px: 6%) | H3 window band (img-04); Kitchen day page band (img-04) | same |
| Count | `sp-count` (no `sp-reveal`; numbers are never hidden) | info bar 38 / 9 / 11; About facts | 1.2s easeOutCubic (sp-scroll default); dancyu has none - it supports the info bar |
| Reveal up + stagger | parent `sp-stagger`, rows `sp-reveal sp-reveal--up` (`--sp-dist: 18px`, `--sp-dur: .8s`, `cubic-bezier(.23,1,.32,1)`) | H2 call-sheet rows, H4 index rows, H5 credits, H8 note rows; inner T2 lists (not price table, not legal text) | dancyu easing `cubic-bezier(.23,1,.32,1)` and .3-.5s transitions (tok(g)), lengthened to .8s for scroll |
| Reveal zoom ("develop") | `sp-reveal sp-reveal--zoom` on the **figure wrapper** | H1 img-02, H4 spread figures, H5 img-09, H7 rebate figure wrapper (outer Group, not the parallax layer) | ours: grain-to-sharp feel; 1.6s sp default |

Hard rules: no reveal in H0; none on the price table, forms or legal pages; reduced-motion / `?sp-static` / editor = final state; no-JS everything visible; transforms ≤30px; no horizontal scroll; `check-parallax.mjs` must pass desktop + mobile (layer shift ≥6px, reduced-motion 0).

## 10. Images (18; one STYLE for all; 0 cut-outs; ≤300 KB, ≤2000px, webp)

**STYLE (use verbatim for every image):** `Film photograph on 35mm colour negative stock, visible fine film grain, bright soft natural window light from one side, airy and high-key but with gentle real shadows, muted low-saturation colour grade (stone greys, warm whites, olive, faded brick red), matte blacks, shallow depth of field, real working restaurant kitchens and finished plates as served, honest imperfections (crumbs, steam, worn steel), international modern setting with no national or Japanese cues, people diverse and natural with hands and faces anatomically correct, no text, no letters, no numbers, no logos, no labels, no signage, no brand marks.`

| id | Subject and composition | Ratio | Used on (page / block) | Home |
|---|---|---|---|---|
| img-01 | **KV:** one finished plate - charred hispi cabbage, brown butter, spoon of whey - on pale stoneware on a steel table beside a tall window, side light from the left, faint steam, plate in the lower-middle third, window frame soft in the background | 4:5 | Home H0 hero | ✔ |
| img-02 | Overhead at the pass: six plates being finished, a cook's hands placing herbs, tickets rail out of focus (no readable text) | 3:2 | Home H1; Lookbooks No. 07 spread | ✔ |
| img-03 | Photographer and food stylist from behind at a window table, camera on a tripod tethered to a laptop (screen blurred), one plate under the light | 4:5 | Home H2; Kitchen day | ✔ |
| img-04 | Empty dining room early morning, long window light across bare tables, one plate waiting on the nearest table | 16:9 (crop 21:9) | Home H3 band; Kitchen day band; Lookbooks No. 09 spread | ✔ |
| img-05 | Bread and cultured butter on a linen napkin, close, window light | 3:4 | Home H4 spread 1 L; Lookbooks No. 14 | ✔ |
| img-06 | Grilled mackerel with charred citrus on dark stoneware | 3:4 | Home H4 spread 1 R; Lookbooks No. 14; Newsletter head | ✔ |
| img-07 | Bowl of hand-pulled noodles in clear broth, steam, overhead | 3:4 | Home H4 spread 2 L; Lookbooks No. 12 | ✔ |
| img-08 | Cook ladling broth at a stove, hands and forearms, steam in window light | 3:4 | Home H4 spread 2 R; Lookbooks No. 12 | ✔ |
| img-09 | The team at a long work table reviewing printed contact sheets and lookbook proofs (images only, no text), side view, window light | 3:2 | Home H5; About | ✔ |
| img-10 | Chef's knife, a closed notebook and an untouched plate of sliced tomatoes with olive oil on a marble counter by a window | 4:5 | Home H7 rebate | ✔ |
| img-11 | Founder (woman in her forties) holding a film-style camera at a kitchen pass, three-quarter view, looking at the plate, natural expression | 4:5 | About head | |
| img-12 | A printed lookbook lying open on a restaurant table, a full-page plate photograph on the right page, left page blank paper (no text) | 4:5 | Lookbooks head | |
| img-13 | Mise en place trays at a prep station at dawn, window light, no labels | 4:5 | Kitchen day head | |
| img-14 | Poached pear with cream on a small plate, dessert spoon, window light | 3:4 | Lookbooks No. 09 spread; post 3 | |
| img-15 | Overhead: a stack of clean plates, folded linen napkins and a light stand's base on a concrete floor | 4:5 | Rates head | |
| img-16 | The studio by a tall window: one chair, a camera bag, a kettle, contact sheets pinned face-down to a board | 4:5 | Contact head | |
| img-17 | Spring peas and broad beans in a shallow bowl, top-down | 4:5 | post 1; Lookbooks No. 07 spread | |
| img-18 | Hands holding a printed sheet under a press-check lamp at a printer (image side up, no text) | 3:2 | post 2 | |

Every photo is read after generation (Read) and regenerated if it shows text, logos, broken hands/faces or drifts from the STYLE. No image is used twice on the same page.

## 11. Responsive rules

- Breakpoints: ≥1100px full layout; 782-1099px: hero stays split but 55/45 (photo 55%), header becomes the solid bar with toggle, call-sheet sticky column becomes static above the list; <782px single column.
- **390px first screen:** no vertical text, no absolutely positioned labels over text or photo (frame code below the rebate, counter hidden), H1 2.75rem on two lines max, no overlap; no horizontal overflow at 390 and 1280.
- **Price list (H6, Rates page) at ≥782px:** the table/list spans the full container (1200px, never a narrow column), grid `1fr auto`, price cell `white-space: nowrap; text-align: right; padding-left: 32px`, never clipped at 800 or 1280; no `overflow: hidden` on the table wrapper.
- **Every table / T2 list <782px stacks:** each row becomes numeral + label on one line, the line below, the value below that (price left-aligned, still nowrap). No horizontal-scroll tables.
- Spreads <782px: two photos stay side by side at 50% each (3:4) only ≥560px; below that they stack. Sticky columns off <1100px. Section padding 128px → 80px (<782px); container padding `clamp(20px, 5vw, 48px)`.

## 12. Forms (contract v1 - `steps/form-contract-v1` exists)

- Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/`, its CSS and editor JS unchanged to `assets/`; require from functions.php; follow `pipeline/assets/forms/README.md`. Each form is its own dynamic block via `shippress_form_slot`; **never in the first screen** of any page (always after the T1 head and at least one content block); **no `sp-reveal`** on any form or its wrapper.
- **Contact page (= Book a kitchen day; the booking page):** after the intro, `shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) )`, where `$fallback` is `ob_start()`-buffered literal button markup: red button "Write to book a kitchen day" (key `contact_email`) → `mailto:hello@ajiwai-pictures.example?subject=<forms_contact_subject>` (class `wp-element-button`, kept as is). Never a link back to /contact/. With CF7/WPForms the plugin's first published form renders. Fields recommended to site owners (readme + brand.md): name, restaurant group, role, email, phone (optional), number of kitchens, cities, what you need (half day / kitchen day / lookbook commission / group lookbook), preferred month, message.
- **Newsletter page** (standalone page with its own content, not an alias of Notes) and **home H8 letter strip:** `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@ajiwai-pictures.example', 'label' => _t('forms_email'), 'submit' => _t('forms_subscribe'), 'notice' => _t('forms_mail_notice'), 'subject' => _t('forms_mail_subject') ) )`. Without plugins: required `type=email` field + submit, native mailto POST carrying the entered address, visible notice: "This opens your email app to send the request. You are not on the list until we reply." MailPoet (explicit id) / Mailchimp for WP first; CF7/WPForms only with an explicit newsletter form id, never the contact form. Footer: link to the Newsletter page (no second slot).
- **Tokens (style.css maps theme.json tokens → `--sp-form-*`):**
  - Light ground (default; Contact, Newsletter, H8): `--sp-form-surface #FFFFFF`, `--sp-form-text #2C2A28`, border 1px #2C2A28 (dancyu 1px ink borders, tok(d)), `--sp-form-accent #CC0700`, `--sp-form-on-accent #FFFFFF`, `--sp-form-focus #CC0700` (2px outline, 2px offset), `--sp-form-radius 0`; placeholder #5C5955; labels Source Sans 3 0.8125rem 600 uppercase .16em #5C5955 above fields (H8: label visually hidden, placeholder "Your email address", label kept in DOM).
  - Ink ground (any form inside an ink section, e.g. if a site owner moves the strip into H7/footer): surface #F2F2F0, text #2C2A28 inside fields, labels #D6D5D2, border rgba(242,242,240,.4), accent #CC0700, focus #FFFFFF 2px outline.
  - Error: #CC0700 border + 0.875rem message under the field (on ink: #FF8A80); success: #1E5A3C text on #E8F1EC with 1px #1E5A3C left rule (on ink: #FFFFFF on rgba(255,255,255,.08)).
  - Inputs 52px tall, Source Sans 3 1.0625rem; textarea min-height 160px; select with a 1.5px ink chevron; checkbox/radio 18px `accent-color: #CC0700`; submit = the red button (52px, 0 28px, r0, hover #A30500). H8: email 360px + submit in one row (gap 12px) at ≥782px, stacked full-width below. Scope CSS to plugin classes and `.sp-newsletter-fallback`; no global input/form selectors.
- **i18n (en, zh-TW, ja, fr, de; semantic keys in inc/i18n/en.php; extract with `L10N_SEMANTIC=1`; translate the dynamic block attributes too):** `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email`, `forms_contact_subject`, `forms_name`, `forms_group`, `forms_role`, `forms_phone`, `forms_kitchens`, `forms_cities`, `forms_need`, `forms_month`, `forms_message`, `forms_error_required`, `forms_error_email`, `forms_success`. Pass `form-runtime-check.php` in all five languages and `repo-gates.sh forms`.

## 13. Home acceptance checklist

1. Overlay header: white wordmark + frame mark over the photo's scrim; one Navigation block (5 anchors) in ink over white + red "Book a kitchen day"; not sticky; exactly one menu.
2. Hero is **split-photo-left / beside-photo / info-bar**: img-01 (one plate by a window, film grain) flush left and top in an **ink film rebate with notches** and frame code "14A ▸ PLATE 01"; no text on the photo; parallax 8% (6% mobile).
3. Caption track: red label, H1 "Ajiwai Pictures" 72px Fraunces, ≈60-word caption, red button → `#book`, "01 / 12" counter with red segment - all visible at 1440x900 and 1280x800.
4. Info bar in ink at the bottom of the first screen: 38 kitchens · 9 cities · 11 years in print · March 2027 link.
5. H1 brief: centred 640px column, drop cap, img-02 at 880px with a red-numbered plate caption.
6. H2: sticky photo column + call sheet of 8 rows with red time numerals, hairlines, staggered fade-up.
7. H3: full-bleed window band in parallax (10%), caption and pull quote **under** it.
8. H4: two abutting-photo spreads with fold gutter + captions, then 2 index rows linking to /lookbooks/.
9. H5: colophon - 7 people in red-numbered credit rows + img-09.
10. H6: full-width price ledger, 7 rows, prices nowrap right, not clipped at 800/1280; no reveal.
11. H7 (`#book`): ink band, white H2, three facts, red button → /contact/, img-10 in a rebate "36A ▸ PLATE 12".
12. H8: 3 note rows from the Query Loop + newsletter slot (email + submit + notice) working without plugins; no reveal.
13. 10 distinct photos on home, no repeats, 0 cut-outs; first-screen saturated ≤30% (target ≤15%); no beige.
14. auto-gates pass at 390 / 800 / 1280; check-parallax passes desktop + mobile; reduced motion and no-JS show everything; zero reveals in H0.
15. All numbers equal section 8 (2015, 7, 38, 9, 11, 14, 8 h, 48 h, 10 working days, €1,350 … €16,800).

## 14. Similarity table (target ≈80%; values from `reference-tokens.md`)

| Dimension | Reference value (token) | This theme |
|---|---|---|
| Ground | #FFF (tok(a)) | #FFFFFF (+ #F2F2F0 for one section, −5%) |
| Ink | #000 / #262626 (tok(a)) | #2C2A28 (row hex, +1.6% L) |
| Accent | #CC0700, <3% area (tok(a)) | #CC0700, <3%; hover #A30500 |
| Accent use | red category labels / text accents (tok(f)) | red labels, red numerals, red counter segment, one red CTA |
| First screen | photo ≈85-90%, caption in its own track (tok(a)(e)) | photo 50% (row composition) in ink rebate, caption track beside; info bar |
| Image type | real food photography, cover-sized slides (tok(e)) | real film-grain food photography, `object-fit: cover` |
| Radius | 0 (tok(d)) | 0 everywhere (buttons, inputs, photos, rebate) |
| Borders | 1px ink (tok(d)) | 1px ink list tops, 1px #D6D5D2 row rules, 1px ink inputs |
| Shadows | none (tok(d)) | none |
| Type base | 15px, section text 1.5-1.8rem, bold headings (tok(b)) | 17px body; ledes 1.375rem; headings Fraunces 400 (the secondary reference-light serif) - deliberate change for serif row |
| Decoration | small arrow icons, red text accents (tok(f)) | 16px 1.5px-stroke arrows on link rows; red labels; film-rebate notches (ours) |
| Motion easing | cubic-bezier(.23,1,.32,1), .3-.5s (tok(g)) | hovers .3s same curve; reveals .8s same curve |
| Motion type | Swiper image track + text track (tok(g)) | image track parallax 8% beside a still caption track |
| Spacing | not measured (tok(c)) | sections 128px / 80px mobile; container 1200px; reading column 640px (the secondary reference) |

Photos and copy are our own; no dancyu or the secondary reference images, text, logos or page layouts are reproduced.
