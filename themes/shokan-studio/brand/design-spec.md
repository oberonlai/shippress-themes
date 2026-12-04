# Shokan Studio: design spec (stage 1 spec, binding for implementation)

Slug `shokan-studio`, a **SaaS onboarding-email consultancy** that rewrites the first thirty days after signup ("shokan" = the first letter, the opening). Type **landing** (rules.landing_track: home is one long conversion page with an anchor menu and one repeated CTA; inner pages reachable from the footer). Row b48-3: archetype **sticky-media**, hero **product-grid-hero**, nav **centered**, first screen (reference only) horizontal-scroll-strip, page structure **landing-longform**, palette yamabuki (sunflower) (**vivid**), font direction **sans**, five languages (en, zh-TW, ja, fr, de), track marketing. Declares WooCommerce compatibility, does not need it.

- Main reference: **Timee** https://timee.co.jp/ (sunflower field, ink type, a conversion-led first screen: big circle-masked photo with tailed white stamps, giant ink-gradient numeral, card grids under tailed yellow bubbles, pressable pill CTA with a hard shadow).
- Secondary: **Loops** https://loops.so/ (lifecycle-email platform for SaaS teams: workflow canvas on a dot grid, white node cards joined by right-angle hairline connectors that branch and rejoin into an "Exit" node, framed window with an inspector column, fade-and-rise appear motion).
- Measurements: `brand/reference-tokens.md`, quoted below as **RT(a)…RT(g)**. Screens: `brand/ref/timee-0.png`, `timee-900/1800/2700/3600/4500.png`, `scroll-timee-cards.png`, `scroll-timee-numerals.png`, `scroll-timee-carousel.png`, `loops-0.png`, `loops-900.png`, `loops-1900.png`, `scroll-loops-before.png`, `scroll-loops-after.png`.
- **Imagery: photo** (stage-a IMAGERY = photo; Timee leads with bright documentary photographs, Loops with product UI. Our photographs are film-grain documentary prints; the Loops UI is rebuilt as editable blocks, never a screenshot).

We borrow structure, techniques, colour relationships, measurements and the key-visual concept. We never copy Timee's or Loops' photographs, UI, characters, copy, icons, logos or a whole page layout.

Class / pattern prefix: `sk-`.

---

## 0. Fixed brand facts (identical on every page, in every language)

- **Shokan Studio**, an onboarding-email studio for SaaS products: we print every email a product sends in the first thirty days after signup, mark them up by hand, and rewrite them. Founded **2019** by **Ines Vidal**. Studio: **Studio 4, 12 Ropewalk Lane, Harbourside** (fictional, international-neutral; local address order per language in brand.md). Mostly remote; clients meet us on video or at the studio. Phone **+00 20 7714 0392** (fictional format). Email **`hello@shokan-studio.example`** (the single recipient for every mailto and form fallback).
- **Studio hours**: **Mon–Thu 09:00–17:30**, **Fri 09:00–15:00**, closed Sat–Sun and public holidays. **Intro calls**: Tuesday and Thursday, 10:00–16:00, 20 minutes.
- **Capacity**: **four teardowns a month** (copy line: "We take four teardowns a month.").
- **What a teardown is (the product)**: we sign up to your product as **three kinds of new user** (the one who activates on day 0, the one who stalls, the one who invites a team), **print every email** each of them receives in the first **30 days**, **mark them up by hand**, draw the **thirty-day map**, rewrite where needed, and walk you through it on one **45-minute call**. Delivered in **10 working days**.
- **The method (4 stages; prose rows or inspector paragraphs, never a step grid)**: **Print** (three signups, every email for 30 days, printed and pinned) → **Mark up** (ink for what to cut, yellow for what to keep, one note per email) → **Rewrite** (the emails that matter, in your product's voice) → **Hand over** (the map, the marked-up PDF, the rewrites as plain text and HTML, one 45-minute call).
- **The single way to request (4 parts)**: **Request** (form or email: product URL, a test account, who signs up) → **Intro call** (20 min, free, within 2 working days) → **Teardown** (10 working days) → **Walkthrough** (45-min call + files). No contract to start; the teardown is invoiced on delivery.
- **The first thirty days, as we describe them (home block 3; 4 prose rows)**: **Day 0** the welcome email: one thing to do, not five. **Day 1** the first nudge: depends on what the user did. **Day 3** the silence: most products go quiet here. **Day 14** the halfway: a person, not a feature list. (Day 30 = "what changed" appears on the map only.)
- **Named people (7, fictional; no real credentials, employers, awards or media)**:
  1. **Ines Vidal** — founder, lifecycle writer; leads every teardown. In photos Q1, P1.
  2. **Tomasz Grabowski** — co-founder, lifecycle strategist; draws the thirty-day maps.
  3. **Ama Owusu** — senior copywriter; rewrites.
  4. **Lucas Ferreira** — email designer (templates, dark mode, plain-text versions).
  5. **Priya Nair** — product researcher (signup walkthroughs, user calls).
  6. **Jonah Feld** — email-platform engineer (sets the rebuild up in the client's own email tool).
  7. **Sofie Lund** — studio manager; books every intro call.
- **Prices (7 items, EUR in every language, no conversion; excluding VAT)**:
  | Item | Scope | Price |
  |---|---|---|
  | Intro call | 20 min, video | Free |
  | Teardown | three signups, 30 days printed and marked up, the map, 45-min call | €1,900 |
  | Teardown + rewrite | the teardown plus five rewritten emails | €4,800 |
  | Thirty-day rebuild | up to twelve emails, branching map, set up in your email tool with your team | €9,500 |
  | Extra email rewrite | one email, plain text + HTML | €350 |
  | Ninety-day re-read | we read it all again after 90 days, half day + notes | €750 |
  | Team workshop | half day, remote, up to 8 people | €1,200 |
  Note line (everywhere prices appear): "Prices in euros, excluding VAT. Teardowns are invoiced on delivery. The teardown fee is credited if you book a rewrite or rebuild within 30 days."
  Home shows the three offer cards (Teardown €1,900 · Teardown + rewrite €4,800 · Thirty-day rebuild €9,500) and the line "Intro call free · Extra email €350".
- **Teardown stories (4; fictional products and founders; "in their case" framing; no metric claims, no guaranteed results, no real companies)**:
  1. **Tallyloom** — task boards for small design agencies; founder **Noor Haddad**. The welcome email listed eleven features; the rewrite asks for one board. **Home proof** (photo P1). Before subject "Welcome to Tallyloom!" → after "Your first board is ready. Add one task."
  2. **Pantrique** — stock counts for small cafés; founder **Diego Alves**. Nothing was sent between day 2 and day 21; the map added a day-3 email from a person. (C2)
  3. **Fieldmere** — survey tool for field researchers; founder **Hanna Berg**. Users who stalled got the same email as users who activated; the rewrite split the day-1 nudge. (C3)
  4. **Quaybill** — invoicing for freelancers; founder **Marcus Obi**. Took the thirty-day rebuild; Jonah set it up in their own email tool with their team. (C4)
- **Copy facts for `brand.md`**: audience = SaaS founders and product/growth leads (seed to Series B) whose signups go quiet; tone = plain, direct, a little dry, short sentences, no hype, no growth jargon; "a day" paragraph: a teardown day at the studio (09:30 coffee and the day's printouts, 10:00 sign up as the stalled user, 11:00 pin the new prints, 14:00 mark-up session with Ama, 16:30 map update with Tomasz) and must contain the words **day** / **daily routine**.

---

## 1. Signature techniques (three, obvious at a glance; not to be diluted)

### T1. Circle-masked photo + tailed white stamps + giant ink-gradient numeral on a solid sunflower field (Timee hero, `ref/timee-0.png`, RT(a)(b)(d)(f))
- **Reference:** under an 80 px white header, a 578 px sunflower `#FFD700` field nearly full width with 45° stripe fills in quarter-circle shapes at the top-left and bottom-right corners. Left: one **≈ 587 px circle-masked photo** (a hand holding a phone); **three white round stamps** (≈ 130 px, short tail pointing at the phone) overlap the circle's edge; bold ink text with one yellow-marked keyword inside each. Right (≈ 451 px): small bold label, bold H1 line, a **giant "No.1" ≈ 195 px tall in a vertical grey-to-ink gradient**, store badges, tiny footnote.
- **Ours (home hero, §3):** same field (sunflower `#FFD100`, inset panel), same left circle (480 px) — a film-grain photo of a **printed thirty-day lifecycle map being marked up** — with **two rectangular prints** overlapping it (inbox proof, desk) to make the collage, three white tailed stamps with day-findings, and on the right the giant gradient **"30"** inside the H1 ("Your users' first 30 days, rewritten."). Pressable pill CTA where the badges were.
- **Inner pages:** every inner page head (10 pages) repeats T1 at a lower height: inset sunflower panel 380 px tall (radius 0 0 28 28), left eyebrow + H1 + lead + (optional) pill; right a **300 px circle photo** with **one white tailed stamp** and a **giant gradient numeral** for that page (About "7" people, Method "30" days, Teardowns "4" stories, Pricing "10" working days, Request "20" min, Journal "30", Newsletter "1" letter a month, Contact "2" working days; legal + thanks pages: numeral only, no circle). Numerals are text in the markup (editable), never images.
- **Not to be diluted:** the field is **flat full-strength `#FFD100`** (no tint, no gradient, no texture); the photo is a **true circle** (border-radius 50%, no frame, no ring); stamps are **white** discs with a visible tail and ink 700 text; the numeral is **≥ 12rem at 1440** with the grey-to-ink vertical gradient (`#6B6B6B` → `#1A1A1A`) — never outlined, never yellow, never smaller than the H1 text by less than 4×; stripe corners present at both corners.

### T2. Tailed sunflower bubble chips with an ink check disc, pointing down at a card row (Timee "work examples", `ref/scroll-timee-cards.png`, `timee-900.png`, RT(d)(f))
- **Reference:** three sunflower speech bubbles (≈ 215 × 115, radius ≈ 28, 24 × 20 tail at the bottom centre pointing down), the middle one ≈ 20 px higher, a **40 px blue check disc** on each bubble's top-left edge; two lines inside (light line + bold line); directly under them a 4-column grid of photo cards (photo 1.41:1, radius ≈ 6, bold two-line title, meta row with hours left and a bold price right).
- **Ours (home block 2 `sk-findings`, §3):** three `#FFD100` bubbles with **40 px ink `#1A1A1A` check discs** (sunflower tick), tails pointing at a 3-column row of photo cards (what a teardown hands you), Timee card anatomy: photo 1.41:1 r8, title 1rem 700 two lines, meta row "Day 5" left `#666` / bold "Marked-up PDF" right. The hero card row (§3) uses the same card anatomy without bubbles.
- **Inner pages:** Teardowns (bubbles over the 4 story cards), Pricing (bubbles over the 3 offer cards), Request (bubbles "Free 20-min call" / "Reply in 2 working days" / "No contract to start" over the 4-part request row), About (bubbles "Seven people" / "Four teardowns a month" / "One studio, mostly remote" over the 3 photo cards) → 4 pages.
- **Not to be diluted:** bubbles are **filled sunflower** (not outline, not white) on white or `#EEEEEE` ground (never on the sunflower field), each has a **tail** and a **check disc overlapping its top-left corner by half**, the middle bubble is raised 20 px; the card row sits **≤ 32 px** under the tails so the bubbles visibly point at it.

### T3. Lifecycle node map on a dot grid with right-angle hairline connectors (Loops workflow canvas, `ref/scroll-loops-before.png`, `loops-0.png`, RT(d)(f))
- **Reference:** a framed product window (radius 16, 1 px hairline); a canvas with a **2 px dot grid at 16 px pitch**; white node cards (radius 8, 1 px hairline, soft shadow; 16 px icon, bold title, grey subtitle) stacked in a column, joined by **1 px vertical/right-angle connectors**; a filter node branches into two columns that **rejoin**; the flow ends in an **"Exit" node** with a small ink square icon; a right **inspector column** (hairline left border) describes the selected node.
- **Ours (home block 4 `sk-method`):** "The thirty-day map" — the same window built from blocks: canvas (8/12) with our onboarding map (Signup → Day 0 welcome → branch "Created a project?" → yes: Day 1 invite your team / no: Day 1 start from a template → rejoin Day 3 one useful trick → Day 7 a note from a person → Day 14 halfway → Day 30 what changed → Exit), nodes marked **rewritten** (4 px sunflower left bar), **kept** (grey) or **new** (ink outline badge); inspector (4/12) holds the 4 method stages (Print · Mark up · Rewrite · Hand over) as short paragraphs.
- **Inner pages:** Method (full map, larger, plus a second "before" map with the day-3 gap drawn as a dashed empty node), Teardowns (each story has a 4-node mini map: before → after), Request (the 4 request parts as a horizontal node chain ending in Exit "Walkthrough"), About ("A teardown week" as a 5-node chain Mon–Fri) → 4 pages.
- **Not to be diluted:** visible dot grid (`#CFCFCF`, 2 px, 16 px pitch) inside a radius-16 window with a 1 px hairline; connectors are **1 px, right-angled** (no curves, no arrows heads larger than 6 px), at least one **branch that rejoins**, and an **Exit** node; nodes are **white with radius 8** (not pills, not circles). All node text is editable block text.

### Supporting (from the reference, required, not counted as signatures)
- **Pressable pill CTA** (Timee CTA, RT(b)(d)(g)): the single repeated CTA **"Request a teardown"** → `/request/` (home `#request` from the header). Pill r999, height 72 (hero 68), padding 0 48 px, label Instrument Sans 700 1.25rem / 1.5, letter-spacing 0.08em (RT 1.6 px), **hard solid shadow `0 8px 0`**: (a) on white/grey: fill `#1A1A1A`, label `#FFFFFF`, shadow `#FFD100`; (b) on sunflower: fill `#1A1A1A`, label `#FFD100`, shadow `#B39200` (sunflower −30% L; "darker tone" as Timee `#0054AF` under `#007AFF`). Hover: `translateY(2px)`, shadow 6 px, 0.15 s ease; active: `translateY(8px)`, shadow 0, 0.08 s. A small right chevron (our own 2 px SVG) after the label. Focus: 3 px `#1A1A1A` outline, offset 4 px (on ink ground: `#FFD100`).
- **Header** (RT(c), nav centered): white, **80 px**, no hairline (Timee). Wordmark "Shokan Studio" Instrument Sans 700 1.5rem ink at the container's left (x 156 at 1440, container 1128). **Centred anchor nav** (5 items): **Findings · Method · Proof · Pricing · FAQ** → `/#findings`, `/#method`, `/#proof`, `/#pricing`, `/#faq` (absolute so they work from inner pages; every target id exists on the home page — fragments gate), Albert Sans 700 0.875rem ink, gap 32. Right: **outline pill** "Request a teardown" (2 px ink border, r999, 44 px high, padding 0 24, 0.875rem 700; RT header pill) → `/#request`. One menu only; other pages in the footer. < 1024: 64 px, wordmark + 44 px round ink "Menu" button (Timee MENU disc, 44 px instead of 61) opening the same anchors + the CTA.
- **Stripe corners** (RT(f)): decorative `aria-hidden` empty divs `sk-stripe sk-stripe--tl` / `--br`, a 320 px circle positioned half outside the panel corner, filled with `repeating-linear-gradient(45deg, rgba(255,255,255,.6) 0 2px, transparent 2px 6px)`, clipped by the panel (`overflow: clip`). Used on every sunflower panel (hero, inner heads, numbers band, request close).

---

## 2. Key visual concept

### (1) Reference first screen: concept, story, signature motion
- **Draws:** a full-width sunflower field; a big **circular photograph of a hand holding a phone** that shows job listings; **three white speech-bubble stamps** pointing at the phone with the three promises (paid the same day / no interview or CV / apply for a single shift); a slanted caption over the circle; on the right a small label, the H1 line and a **giant gradient "No.1"**, app-store badges and a footnote; striped corners.
- **Story:** "The biggest place to find same-day work, and it is easy" — the product in your hand, its three frictionless promises stamped on it, one big number as proof, one action (install).
- **Signature motion:** none on scroll (no keyframes, no scroll timeline; RT(g)); the strength is static: circle + stamps + giant numeral. The only motion is the pill CTA hover lift and a testimonial carousel lower down.

### (2) Our translation (same composition idea, same motion concept, same image type)
The product in hand becomes **the onboarding in hand**: a film-grain photograph, cut as the same big circle, of **a printed thirty-day lifecycle map pinned to a white wall while a hand circles one box with a black marker** (a small sunflower sticky dot on one box is the only strong colour in the photo). Two more prints are laid over the circle's edge as a collage (row hero_composition collage): a **printed inbox proof** (an email layout with grey text bars and a yellow highlighter stroke) and a **consultant's desk from above**. The three white tailed stamps carry what a teardown finds instead of what the app promises: **"Day 0: five asks, no first step"**, **"Day 3: silence"**, **"Day 14: the wrong nudge"**. On the right, Timee's "No.1" becomes the giant gradient **"30"** inside our H1 "Your users' first **30** days, rewritten." The proof-number logic is kept (one huge number does the talking), the single action is the pressable pill "Request a teardown" (in place of the store badges), and the footnote line states the facts (ten working days · from €1,900 · four a month). Motion concept kept: **static first screen**, hover lift on the pill; our only added motion is a slow `sp-parallax` drift of the photo inside the circle (stage-a), which never moves text.

### (3) KV checklist (all implemented in the home first screen at 1440 × 900 and visible; at 1280 × 900 the same, scaled)
| # | Reference element | Our counterpart | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | ≈ 587 px circle-masked photo of a hand holding the product | 480 px circle-masked film-grain photo: a printed thirty-day lifecycle map pinned to a wall, a hand circling one box with a marker | panel left, x 176–656, y 100–580 | `sp-parallax --sp-par: 8%` inside the circle (mobile 6%) | **K1** |
| 2 | Three white tailed stamps on the circle's edge | Three white stamps (136 px discs, 24 × 20 tail toward the circle centre): "Day 0: / five asks, no first step" · "Day 3: / silence" · "Day 14: / the wrong nudge"; keyword in ink 700 on a `#FFD100` marker strip | S1 x 112–248, y 132–268 (tail → right-down); S2 x 604–740, y 300–436 (tail → left); S3 x 340–476, y 468–604 (tail → up) | static (first screen; no reveal) | — |
| 3 | (collage: Timee's slanted caption + phone UI layer) | Two rectangular prints overlapping the circle: P1 printed inbox proof 200 × 260 r8; P2 desk-from-above 220 × 160 r8; shadow `0 10px 24px rgba(26,26,26,.16)` | P1 x 80–280, y 330–590; P2 x 548–768, y 104–264 | static | **K2**, **K3** |
| 4 | Giant ink-gradient "No.1" ≈ 195 px tall with label and H1 line | Label "Onboarding email teardowns" + H1 "Your users' first / **30** days, / rewritten." with "30" at `clamp(7.5rem, 16.7vw, 15rem)` in the `#6B6B6B → #1A1A1A` gradient (≈ 172 px glyph height at 1440) | panel right column x 812–1284, y 124–476 | static | — |
| 5 | Sunflower field with striped corners + store badges + footnote | Inset sunflower panel x 24–1416, y 80–600, radius 0 0 28 28, stripe corners TL and BR; pressable pill (b) "Request a teardown" 340 × 68; footnote "Ten working days · from €1,900 · four teardowns a month" | panel; pill x 812–1152, y 500–568; footnote y 580 | pill hover/press only (0.15 s / 0.08 s) | — |
| 6 | Card grid right below the field (Timee work cards) | **Hero card row** (hero_footer): 4 teardown finding cards, Timee anatomy: photo 264 × 187 r8, 2-line title, meta row | x 156–1284 (4 × 264, gap 24), y 624–900 (photo y 624–811, title y 823–871) | static | **F1, F2, F3, F4** |

Timee's slanted slash-flanked caption, app badges and floating promo card are intentionally not reproduced (slash captions are a used device; one CTA only). K1, K2, K3, F1–F4 are in the image list (§6) and marked **home**.

---

## 3. Home page

### First screen composition (1440 × 900)
**hero_composition: collage · hero_text: on-solid-panel · hero_footer: card-row · hero_fingerprint: collage/on-solid-panel/card-row**

- **collage:** the hero is one Group `sk-hero` (white ground). Inside, the **panel** `sk-hero__panel`: `margin: 0 24px` (RT(c) hero padding 24 24 0), `min-height: 520px` at ≥ 1024 (y 80–600), background `#FFD100`, `border-radius: 0 0 28px 28px`, `overflow: clip`, `position: relative`, two stripe-corner divs. Content grid inside the panel: container 1128 (x 156–1284), columns **collage 600 px** (x 156–756, `position: relative`, height 520) + gap 56 + **text 472 px** (x 812–1284). Collage children (absolutely positioned **images and decorative stamps only**, all inside the 600 × 520 box):
  - `div.sk-circle.sp-parallax` 480 × 480 (x 176–656 → left 20, top 20), `border-radius: 50%`, `overflow: clip`, **no clip-path** > direct `img` **K1** `object-fit: cover; object-position: 50% 45%`.
  - `figure.sk-print.sk-print--a` **K2** 200 × 260 (left −76, top 250 → x 80–280, y 330–590), radius 8, `box-shadow: 0 10px 24px rgba(26,26,26,.16)`, 6 px white border (the paper edge), z above the circle.
  - `figure.sk-print.sk-print--b` **K3** 220 × 160 (x 548–768, y 104–264), same treatment, overlapping the circle's upper-right edge by ≈ 100 px.
  - three `p.sk-stamp` (white 136 px disc, `border-radius: 50%`, tail = a 24 × 20 white triangle made with `clip-path` on an `aria-hidden` child span, oriented as §2 item 2), text centred: line 1 "Day 0:" Albert Sans 700 0.8125rem `#666`, line 2 Instrument Sans 700 1rem / 1.25 ink with the key word on a `#FFD100` marker (`background: linear-gradient(transparent 55%, #FFD100 55%)`). Stamps sit above prints (z-index order: circle < prints < stamps). No rotation anywhere.
  The collage = circle + two prints + stamps, a disciplined composition on a grid, nothing breaking out of the panel, no cutouts.
- **on-solid-panel:** all hero text sits **on the flat sunflower panel**, never on a photo. Text column (x 812–1284, from y 124): label "Onboarding email teardowns" Instrument Sans 700 1.375rem / 1.4 ink; **H1** (one `h1`): line 1 "Your users' first" Instrument Sans 700 3rem / 1.1, ls −0.01em; line 2 `<span class="sk-giant">30</span> days,` — "30" Instrument Sans 700 `clamp(7.5rem, 16.7vw, 15rem)` / 0.8, ls −0.04em, `background: linear-gradient(180deg, #6B6B6B 0%, #1A1A1A 72%); -webkit-background-clip: text; color: transparent` (fallback `color: #1A1A1A` under `@supports not`), "days," 3rem baseline-aligned after it; line 3 "rewritten." 3rem. Then pressable pill (b) "Request a teardown" (top margin 24) and the footnote Albert Sans 500 0.8125rem / 1.4 ink: "Ten working days · from €1,900 · four teardowns a month". At 1280 the giant glyph is ≈ 214 px font-size (fits 472 px column: "30" ≈ 250 px wide).
- **card-row:** `sk-hero__cards` inside the hero Group, under the panel: container 1128, **4 columns × 264, gap 24**, top margin 24 (y 624). Card (no border, no shadow, Timee): `figure` photo 264 × 187 (1.41:1) radius 8; title Albert Sans 700 1rem / 1.5 ink, 2 lines, margin-top 12; meta row (flex, space-between, margin-top 8): left `#666` 0.8125rem day label; right Instrument Sans 700 1.25rem ink nowrap. Above the row, flush left, a 0.8125rem 700 ink label "Found in recent teardowns" (y 606, overlapping nothing). Cards:
  1. **F1** · "The welcome email asks for five things at once" · Day 0 · **Ask for one**
  2. **F2** · "Users who stalled get the same nudge as users who started" · Day 1 · **Split it**
  3. **F3** · "Nothing arrives between day two and day nine" · Day 3 · **Fill the gap**
  4. **F4** · "The halfway email lists features, not the next step" · Day 14 · **Send a person**
- **Header:** y 0–80 (§1 supporting).
- **Forbidden in the first screen:** table, form, search box, reveal classes, vertical text, text on any photo, full-bleed photo, cutouts, rotation.
- **Tablet 782–1023:** panel `margin: 0 16px`, two columns 50/50; circle 340, prints 140 × 182 / 156 × 114, stamps 108 px (0.875rem), giant `clamp(7.5rem, 16.7vw, 15rem)` (min 7.5rem), H1 lines 2.25rem; card row becomes the **horizontal scroll strip** (cards 260 px, `overflow-x: auto; scroll-snap-type: x mandatory`, gap 16, padding-inline 24; no sp-reveal on children).
- **Mobile 390 (no vertical text, no absolutely positioned labels over text):** header 64 px. Panel `margin: 0 12px`, padding 24 / 20, single column: (1) collage box 100% × 300 px, holding only images: circle 260 × 260 centred (`sp-parallax --sp-par: 6%`), K2 print 96 × 124 at bottom-left, K3 print 112 × 82 at top-right (images, may overlap the circle; nothing textual is absolutely positioned); (2) **stamps in flow**: a row of three white tailed chips (each `flex: 1`, radius 20, padding 10 8, tail pointing up at the collage, 0.75rem / 1.3 ink 700, one line "Day 0" + one line short key word "no first step" / "silence" / "wrong nudge"); (3) label 1.125rem; H1 lines 2rem, giant "30" 7.5rem; (4) pill (b) full width 60 high; (5) footnote. Card row = horizontal scroll strip (cards 78% width, scroll-snap, 2 visible edges). `auto-gates` text-overlap must pass.

### Block order (landing-longform: hero → findings → the first thirty days (sticky media) → method map → numbers → one proof → photo band → pricing → FAQ → request)
| # | Pattern / anchor | Purpose | Layout, photos | Copy |
|---|---|---|---|---|
| 1 | `sk-hero` | KV, promise, CTA | first screen above. **K1, K2, K3, F1, F2, F3, F4** | label + H1 + footnote + 4 card titles |
| 2 | `sk-findings` `#findings` (**T2**) | what a teardown hands you | white, padding 100 / 100 (RT(c)). Centred H2 Instrument Sans 700 2.25rem / 1.4 "What lands on your desk in ten working days" (no marker bar), centred lead 1rem / 1.6 `#666` max 640 (35 words: we sign up three times, print it all, mark it up and send it back). Bubble row (centre, 3 × 216 × 116, overlapping 8 px, middle raised 20): "Every email / **printed**", "Marked up / **by hand**", "Back in / **10 working days**" (line 1 Albert Sans 500 1rem ink, line 2 Instrument Sans 700 1.25rem). 24 px under the tails: 3-column card row on a 980 container (3 × 310, gap 25): **D1** "Every email from three signups, printed and pinned" · "Day 1–2" · **Prints**; **D2** "One note per email, ink to cut and yellow to keep" · "Day 3–7" · **Marked-up PDF**; **D3** "The thirty-day map and a 45-minute walkthrough" · "Day 10" · **Map + call**. Then one narrative paragraph centred max 720 (45 words: why paper — "on screen you skim; pinned on a wall the gaps show"). `sp-stagger` on the bubble row (each bubble `sp-reveal sp-reveal--up`) and on the card row. | H2 + 35 + 3 bubbles + 3 cards + 45 words |
| 3 | `sk-thirty` `#thirty` (archetype **sticky-media**) | the narrative: what the first thirty days usually look like | `#EEEEEE` band, padding 100 / 100, container 1020: left 5/12 **sticky** `figure` (`position: sticky; top: 104px`), **S1** 4:5 (400 × 500) radius 8; right 7/12: eyebrow "The first thirty days" Albert Sans 700 0.875rem ink, H2 2.25rem "Most products go quiet on day three.", then **4 prose rows** (each: 1 px `#CCCCCC` top rule, padding 32 0; an ink pill tag 28 px high `#1A1A1A` fill, `#FFD100` label 0.8125rem 700 "Day 0" / "Day 1" / "Day 3" / "Day 14"; H3 Instrument Sans 700 1.5rem / 1.4; paragraph 1rem / 1.6 `#1A1A1A` ≈ 55 words). Rows: Day 0 "The welcome asks for one thing"; Day 1 "The nudge depends on what they did"; Day 3 "Someone writes during the silence"; Day 14 "A person, not a feature list". No connecting line, no dots (not a timeline). Rows `sp-reveal sp-reveal--up` (not the sticky figure). | H2 + 4 × 55 words (narrative ≥ 3 paragraphs) |
| 4 | `sk-method` `#method` (**T3**) | the method + the map | white, padding 100 / 100. Centred H2 2.25rem "The thirty-day map", centred lead `#666` max 640 "We draw every product the same way: one column per day, every email a node, every branch where your users split." Window (container 1128, radius 16, 1 px `#E3E3E3`, `overflow: clip`): top bar 56 px (1 px bottom hairline, white): left 0.875rem 700 "Example map · a project-board app", right legend (three 10 px swatches + 0.75rem labels: `#FFD100` "Rewritten", `#E3E3E3` "Kept", 1 px ink outline "New"). Body: **canvas** 8/12 (dot grid `radial-gradient(circle, #CFCFCF 1px, transparent 1.2px) 0 0 / 16px 16px` on `#FFFFFF`, padding 48 / 32, min-height 640) holding the node column (§1 T3 order; nodes 248 × 56; the branch splits 2 nodes 248 wide with 32 gap, connectors meet again above "Day 3"); **inspector** 4/12 (1 px `#E3E3E3` left border, padding 32): H3 1.125rem 700 "How we work the map", 4 short paragraphs with bold lead words **Print / Mark up / Rewrite / Hand over** (≈ 30 words each), 1 px rules between. Node: white, radius 8, 1 px `#E3E3E3`, `box-shadow: 0 1px 2px rgba(26,26,26,.06)`, padding 10 14, inline 16 px line icon, title Albert Sans 700 0.875rem ink, subtitle 0.75rem `#666`; "rewritten" nodes have a 4 px `#FFD100` left bar; "new" nodes a 1 px ink outline badge "New" 0.6875rem; Exit node: 12 px ink square + "Exit" 700. Connectors: 1 px `#BDBDBD` (CSS borders on wrapper elements). Each node `sp-reveal sp-reveal--up` inside `sp-stagger` groups (top segment, branch, bottom segment). | H2 + lead + 9 nodes + 4 × 30 words |
| 5 | `sk-numbers` | the shape of every teardown | full-width **sunflower `#FFD100` panel** (`margin: 0 24px`, radius 28, padding 90 / 90, stripe corners), centred H2 2.25rem ink "Every teardown, the same shape." Then 4 numeral columns (container 1020, 4 × 25%): numeral Instrument Sans 700 6rem / 1 in the T1 gradient, `sp-count` (`sp-reveal sp-count`), unit 1.25rem 700 after it; caption 1rem ink: **30** days mapped · **3** signups · **10** working days · **45** min walkthrough. Hairline 1 px `rgba(26,26,26,.25)` between columns. | H2 + 4 captions |
| 6 | `sk-proof` `#proof` | one product proof (Tallyloom) | white, padding 100 / 100, container 1128: left 7/12 **P1** 3:2 (640 × 427) radius 8; right 5/12: eyebrow "One teardown, start to finish", H2 2.25rem "Tallyloom's welcome email", paragraph (60 words, "in their case": the welcome listed eleven features; the rewrite asks for one board; Noor's team sent it the following week), two **print cards** stacked (white, radius 8, 1 px `#E3E3E3`, padding 16 20): pill "Before" (`#EEEEEE` fill, `#666` 0.75rem 700) + subject line Albert Sans 500 1rem `#666` "Welcome to Tallyloom!" with a 1 px ink line-through; pill "After" (`#FFD100` fill, ink) + subject Instrument Sans 700 1.0625rem ink "Your first board is ready. Add one task."; then quote 1.125rem / 1.6 ink (30 words) + "Noor Haddad, founder, Tallyloom" 0.875rem 700. Link "Four more teardowns →" `/teardowns/`. Text column `sp-reveal sp-reveal--up`. | H2 + 60 + 2 subjects + 30 |
| 7 | `sk-band` | breathing photo, studio wall | full-bleed Group `sp-parallax` (`--sp-par: 10%`, mobile 7%), height 520 (mobile 300), direct `img` **R1**, no text on it; 0 radius. | — |
| 8 | `sk-pricing` `#pricing` | three offers | `#EEEEEE` band, padding 100 / 100. Centred H2 2.25rem "Three ways to start", centred line `#666` "Prices in euros, excluding VAT. Invoiced on delivery." 3 white cards (container 1020, 3 × 320, gap 30, **radius 25**, no shadow, padding 40 32; Timee feature cards): name Instrument Sans 700 1.5rem; price Instrument Sans 700 2.5rem / 1.1 ink **nowrap** ("€1,900" / "€4,800" / "€9,500"); 0.875rem `#666` "10 working days" / "15 working days" / "six weeks"; 3 lines with 16 px ink check icons (1rem). Middle card has a 4 px `#FFD100` top border. Below centred: pill (a) "Request a teardown" + line "Intro call free · Extra email €350 · All prices →" (`/pricing/`). Cards `sp-stagger` + `sp-reveal--up`; prices have **no** count. | H2 + 3 × 25 words |
| 9 | `sk-faq` `#faq` | objections | white, padding 100 / 100, container 820: H2 2.25rem "Questions before you request"; 6 `<details>` (1 px `#E3E3E3` rules, summary Instrument Sans 700 1.125rem, 32 px round ink disc with sunflower "+" rotating 45° open, answer 1rem / 1.6 `#1A1A1A`): Do you need access to our email tool? · What if we have no onboarding emails yet? · Do you write in our voice? · Can you work under an NDA? · What languages? · What happens after the walkthrough? No reveal. | 6 × 40 words |
| 10 | `sk-request` `#request` (**T1 close**) | the single way to request | white Group, padding 40 / 100; inside a **sunflower panel** (`margin: 0 24px`, radius 28, padding 80 / 80, stripe corners): left 7/12: H2 Instrument Sans 700 `clamp(2.25rem, 3.6vw, 3rem)` / 1.15 "Send us your signup. We send back the first thirty days."; paragraph (50 words) naming the 4 request parts in bold (Request → Intro call → Teardown → Walkthrough); pill (b) "Request a teardown" → `/request/`; text link 1rem 700 ink underline "or email hello@shokan-studio.example" (mailto). Right 5/12: **300 px circle** `sp-parallax --sp-par: 6%` with **Q1**, one white tailed stamp (120 px) "Four / **a month**" over its lower-left edge (desktop only; < 782 the stamp is in flow under the circle). | 50 + H2 |
| — | footer | access + newsletter | ink `#1A1A1A`, padding 80 / 32, white text: wordmark 1.5rem, address, studio hours, intro-call days, phone, email; nav columns (Studio · Method · Teardowns · Pricing · Request · Journal · Newsletter · Contact · Privacy · Terms); right column H3 "The Day-Zero Letter" + one line + **newsletter slot** (dark tokens, §8); bottom 1 px `#3A3A3A` rule, "© 2027 Shokan Studio". |  |

Home photo positions: **K1, K2, K3, F1, F2, F3, F4, D1, D2, D3, S1, P1, R1, Q1 = 14** (≥ 8), none repeated. English home ≥ 250 words with narrative paragraphs in #2, #3 (4), #6, #10. CJK home ≥ 500 characters.

### Comparison with the most recent themes (block order)
| # | Honshitsu Academy | Kikaku Office | Koeage Academy | Jikai Audio | **Shokan Studio** |
|---|---|---|---|---|---|
| 1 | hero | slit-wipe hero, emerald field + 3 outcome cards on the seam | diagonal photo hero | dark hero | **inset sunflower panel: circle + 2 prints + stamps collage, giant "30" H1, 4 Timee cards under the panel** |
| 2 | CTA strip | adviser story on dashed spine | tick rail | 4 format cards in grey panel | **3 tailed bubbles with check discs over 3 deliverable cards** |
| 3 | 4 module cards | grey band of cropped device frames | change | shows band (icon rail) | **sticky photo + 4 day prose rows on grey** |
| 4 | problem | ninety days spine rows | mint method strip | reasons | **dot-grid node map window + inspector** |
| 5 | 2×2 cards, hung numerals | working session | hours | circle method diagram | **sunflower numbers panel (count)** |
| 6 | scarlet field, tabbed steps | fees + proof | coaches | journal | **one product proof: photo + before/after subject prints** |
| 7 | workshop (parallax) | journal | cohort + fee | book-letter band | **full-bleed parallax photo band** |
| 8 | close | one booking way | talks | — | **3 r25 offer cards on grey** |
| 9–10 | — | — | room, journal, close | — | **FAQ; sunflower request panel with circle** |
Why not alike: none of the four uses a circle-masked photo, white tailed stamps, a giant gradient numeral inside the H1, tailed bubbles over a card row, a dot-grid node map, a sticky photo column or a pill with a hard offset shadow. Kikaku's cards straddle a seam on the field; ours sit on white under an inset panel with Timee card anatomy (photo top, meta row with a bold right value). Honshitsu's numerals hang over card edges; ours count in a centred band and never overlap a card. Jikai's method is three overlapping circles; ours is a right-angle node map with a branch and an Exit. No spine, rail, device frame or hung numeral.

---

## 4. Inner pages (11 pages + post templates)

Every inner page: **T1 head** (inset sunflower panel 380 px at ≥ 1024, `margin: 0 24px`, radius 0 0 28 28, stripe corners; left 7/12: eyebrow 0.875rem 700, H1 Instrument Sans 700 `clamp(2.5rem, 4.4vw, 4.25rem)` / 1.05, lead 1.125rem / 1.6 ink max 560; right 5/12: 300 px circle photo `sp-parallax --sp-par: 6%` (mobile 5%) + one white tailed stamp 120 px + the page numeral `clamp(6rem, 10vw, 9rem)` gradient behind/left of the circle, not overlapping the H1) → body → **close line** (white, centred H2 2rem "Send us your signup." + pill (a) "Request a teardown"). No sidebar. < 782: head stacks text → circle 220 → stamp in flow; numeral 6rem above the circle.

| # | Page (slug) | Head circle / stamp / numeral | Body points | T2 / T3 |
|---|---|---|---|---|
| 1 | Studio / About (`about`) | **Q1** · "Since / **2019**" · "7" | Ines's story (3 paragraphs: why paper, why thirty days, why four a month); **T2** bubbles "Seven people" / "Four teardowns a month" / "One studio, mostly remote" over 3 photo cards **A1** (the team at the long table), **S1** (the stalled user we sign up as), **D2** (mark-up); **T3** "A teardown week" node chain Mon "Sign up ×3" → Tue "Print" → Wed "Mark up" → Thu "Map" → Fri "Rewrite" → Exit "Walkthrough"; the 7 people as a two-column text list (name 700 + role, 1 px rules; no portrait grid); "a day at the studio" paragraph (daily routine, §0). | **T2 + T3** |
| 2 | Method (`method`) | **K1** · "Day / **30**" · "30" | the 4 stages as prose rows (bold stage 240 px left, text right, 1 px rules); **T3 big map** (same as home, canvas full 12/12 with inspector below on < 1024) and a second **"before" map** where day 2–9 is a dashed empty node "Nothing sent"; **R1** full-bleed `sp-parallax` band (10%); **D1** 3:2 beside "Why we print" (2 paragraphs); what you receive list (map PDF, marked-up PDF, rewrites as plain text + HTML, call recording). | **T3** |
| 3 | Teardowns (`teardowns`) | **K2** · "Four / **stories**" · "4" | **T2** bubbles "No metrics promised" / "Their words, their product" / "Shared with permission" over 4 story cards (Timee anatomy, 4 × 226 on 980 at ≥ 1024, 2 × 2 at 782–1023: **P1** Tallyloom · **C2** Pantrique · **C3** Fieldmere · **C4** Quaybill, meta "Teardown + rewrite" left / bold price right); then each story as a section (`id` per product): H2, 2 paragraphs, before/after subject print cards, a **T3 mini map** (4 nodes: before gap → after node), quote. | **T2 + T3** |
| 4 | Pricing (`pricing`) | **D3** · "Ten / **working days**" · "10" | **T2** bubbles "Free intro call" / "Invoiced on delivery" / "Credited within 30 days" over the 3 r25 offer cards (as home #8); **full price table** (§0, 7 rows, §9 rules); note line; "What is not included" (sending platform fees, design system rebuilds, paid ads) as prose. No photo besides the head. | **T2** |
| 5 | Request a teardown (`request`; booking page) | **D2** · "Reply in / **2 working days**" · "20" | **T2** bubbles "Free 20-min call" / "Reply in 2 working days" / "No contract to start" pointing at a **T3 horizontal node chain** Request → Intro call → Teardown → Walkthrough → Exit (each node with one line); what we need from you (product URL, a test account or open signup, who your users are, which email tool) as a definition list; **F1** 3:2 beside "What the intro call covers"; **form slot kind contact** (booking) with mailto fallback (§8). | **T2 + T3** |
| 6 | Journal (posts index `journal`, role `posts`, empty content) + `archive.html`, `category.html`, `tag.html`, `single.html` | **R1** · "One / **a month**" · "30" | Timee card grid (3 columns on 1020: featured image 1.41:1 r8, date 0.8125rem `#666`, category pill `#EEEEEE`, title 700 1.125rem); single: T1 head without circle (numeral = none), featured image 3:2 r8 inside a 760 column, body 1.0625rem / 1.75. **4 posts** (categories "Teardowns" / "Notes"; tags "welcome-email", "day-three", "team-invite", "plain-text"): 1 "Why we print every email" → **D1**; 2 "The day-three silence" → **F3**; 3 "Welcome emails that ask for one thing" → **F1**; 4 "Writing the team-invite email" → **F4**. | — |
| 7 | Newsletter (`newsletter`; waitlist) | **F3** · "First / **Tuesday**" · "1" | standalone "The Day-Zero Letter and the teardown waitlist": one letter a month (first Tuesday) taking one onboarding email apart; subscribers hear first when a teardown slot opens; 3 recent subjects as a list; **form slot kind newsletter** in a white panel radius 25 on `#EEEEEE` band; privacy line linking `/privacy/`. | — |
| 8 | Contact (`contact`) | **K3** · "Reply in / **2 days**" · "2" | address, studio hours, intro-call days, phone, email, getting there (tram 4 to Ropewalk Lane, step-free entrance, bike racks); **form slot kind contact** with mailto fallback (§8). | — |
| 9 | Privacy (`privacy`) | no circle · numeral none | plain legal text, container 760, H2 1.5rem; what the forms collect, mailto, no tracking cookies by the theme. No reveal. | — |
| 10 | Terms (`terms`) | no circle | engagement terms (invoicing on delivery, credit within 30 days, confidentiality, test accounts deleted after the walkthrough). No reveal. | — |
| 11 | Thanks (`thanks`) | **Q1** circle 220 · stamp "Request / **received**" | "Sofie will reply within two working days with two intro-call times." + link back home; post-signup/request landing. | — |
| — | 404 / search | sunflower head, no photo | H1 + pill (a) home | — |

Per-page image check (head / body; no image twice on one page):
- Home: K1 K2 K3 F1 F2 F3 F4 D1 D2 D3 S1 P1 R1 Q1 · About: Q1 / A1 S1 D2 · Method: K1 / R1 D1 · Teardowns: K2 / P1 C2 C3 C4 · Pricing: D3 · Request: D2 / F1 · Journal index: R1 / card images D1 F3 F1 F4 · Newsletter: F3 · Contact: K3 · Thanks: Q1 · singles D1 / F3 / F1 / F4.

T1 on all 11 inner heads (≥ 4). T2 on About, Teardowns, Pricing, Request (4). T3 on About, Method, Teardowns, Request (4).
Standard pages map (theme-meta `pages` + demo `screens`): home → front; about → `about`; news → `journal` (posts page); article → post 1; category → "Teardowns"; tag → "welcome-email"; newsletter → `newsletter` (standalone waitlist page); contact → `contact`. Total pages ≥ 9 reachable (home + 11 + posts).

---

## 5. Colour, type

### Colour (RT(a) codes; vivid row)
| Role | Hex | Source token | Use | Share of the home page |
|---|---|---|---|---|
| White | `#FFFFFF` | RT(a) white | ground, header, cards, stamps, nodes | ≈ 45% |
| **Sunflower** | `#FFD100` | row hex; RT(a) Timee `#FFD700` (−2% L, same hue family, within ±5%) | hero panel, numbers panel, request panel, inner heads, bubbles, markers, "After" pill, rewritten-node bars, pill shadow on white | ≈ 26% |
| Band grey | `#EEEEEE` | RT(a) Timee `#EAEAEA` (+1.5% L) | sticky-media band, pricing band, "Before" pill | ≈ 15% |
| Ink | `#1A1A1A` | RT(a) Timee `#212121` (−3% L) / Loops `#21201C` | type, pill fill, check discs, footer, numeral gradient end | ≈ 12% (footer + type) |
| Numeral grey | `#6B6B6B` | RT(b) gradient top (measured ink-to-grey) | numeral gradient start | — |
| Text grey | `#666666` | RT(a) Timee secondary | captions, meta, leads on white/grey (5.7:1 on white, 4.9:1 on `#EEEEEE`) | text |
| Sunflower deep | `#B39200` | sunflower −30% L (Timee shadow logic `#0054AF` under `#007AFF`) | pill shadow on sunflower only | < 1% |
| Hairline | `#E3E3E3` | RT(d) Loops 1 px hairline | window, nodes, rules, print cards | lines |
| Rule grey | `#CCCCCC` | derived | prose-row rules on `#EEEEEE` | lines |
| Connector | `#BDBDBD` | RT(f) Loops connector | node connectors | lines |
| Dot grid | `#CFCFCF` | RT(f) Loops 2 px dots | canvas dots | — |
| Footer rule | `#3A3A3A` | derived | footer rule, dark form border base | — |

- **Swaps:** Timee's CTA blue `#007AFF` / `#0054AF` is **replaced by ink `#1A1A1A`** with a sunflower / sunflower-deep hard shadow (stage-a: keep one hue family; a second saturated hue would compete with the sunflower field and read as Timee's brand). Timee's blue check discs → ink discs (same reason). No other swaps.
- **First-screen saturated share** (HSV S > 35%, V > 24%): reference ≈ 64%; vivid cap **55%** (`check-first-screen.py --max 55`); **target 28–40%**: panel 1392 × 520 (≈ 56% of 1440 × 900) minus circle (≈ 14%), prints outside the circle (≈ 4%), stamps (≈ 2%), ink numeral + H1 + pill (≈ 6%), stripe whites (≈ 2%) ≈ 30%, + sunflower accents in photos ≤ 2%. If measured > 50%, reduce the panel to 500 px (never tint it).
- Contrast: ink on `#FFD100` 13.9:1; `#FFD100` on ink (pill label) 13.9:1; ink on white 17.4:1; `#666` on white 5.7:1. **Never** white or grey text on sunflower; never sunflower text on white.

### Type (font_direction **sans**)
- Latin headings/display: **Instrument Sans** (600, 700). Latin body/UI: **Albert Sans** (400, 500, 700). Both sans (reference: Timee Noto Sans JP 400/700 bold gothic; Loops Inter UI). OFL, from Google Fonts, woff2 in `assets/fonts/`.
- Stacks (theme.json `fontFamilies`):
  - heading: `"Instrument Sans", "Noto Sans TC", "Noto Sans JP", system-ui, sans-serif`
  - body: `"Albert Sans", system-ui, -apple-system, "Segoe UI", Arial, sans-serif`
  - `:root:lang(zh-TW)` heading: `"Instrument Sans", "Noto Sans TC", sans-serif`; body: `"Albert Sans", "PingFang TC", "Microsoft JhengHei", sans-serif` (repo contract: zh body stack must not contain the bundled zh family or any Japanese font).
  - `:root:lang(ja)` heading: `"Instrument Sans", "Noto Sans JP", sans-serif`; body: `"Albert Sans", "Hiragino Sans", "Yu Gothic", "Noto Sans JP", sans-serif`.
  - style.css has `:lang(` rules → copy `shared/inc/editor-lang.php` to `inc/editor-lang.php`, `require_once` it in functions.php.
- CJK: **Noto Sans TC / Noto Sans JP** (gothic, 700) only; no Ming/serif CJK anywhere. zh-TW / ja subsets with the Hokuto/Hada workaround.
- All faces loaded through **theme.json `fontFace`** (listed in theme-meta `fonts[].files` with OFL licence files, family names in readme.txt), identical in the editor iframe and the front end (`check-editor-fonts.mjs` en + zh-TW).
- Sizes (theme.json presets):
  | Preset | Value | Use | Source |
  |---|---|---|---|
  | x-small | 0.8125rem / 1.4 | captions, meta, labels | RT(b) caption 12 / 16.8 (scaled for Latin) |
  | small | 0.875rem / 1.5, 700 for UI | nav, header pill, eyebrows | RT(b) header link 14 700; Loops UI 14 / 20 500 |
  | base | 1rem / 1.6 (CJK 0.9375rem / 1.85, ls 0.04em) | body | RT(b) body 16 / 25.6 |
  | medium | 1.25rem / 1.5, 700 | CTA label (ls 0.08em), bubble bold line, card meta value | RT(b) CTA 20 / 30 700 ls 1.6 px |
  | large | 1.5rem / 1.4, 700 | H3, offer names, prose-row heads | RT(b) feature title 24 700 |
  | x-large | 2.25rem / 1.35, 700 | H2 | RT(b) H2 32 / 48 (Latin +4 px) |
  | xx-large | 3rem / 1.1, 700 | hero H1 lines, request H2 max | RT(b) hero H1 line ≈ 50 px |
  | huge | clamp(2.5rem, 4.4vw, **4.25rem**) / 1.05, 700 | inner H1 | ≥ 4.25rem rule |
  | giant | clamp(7.5rem, 16.7vw, **15rem**) / 0.8, 700, ls −0.04em, gradient | hero "30", inner numerals at 9rem, numbers band at 6rem (custom sizes) | RT(b) hero numeral ≈ 195 px tall |
  Max preset 15rem (≥ 4.25rem). zh-TW / ja headings ≈ 0.75× Latin (hero H1 lines `clamp(1.75rem, 2.6vw, 2.25rem)`, giant "30" unchanged — digits), body line-height 1.85; fr/de `hyphens: auto`; de H1 may wrap to 4 lines (panel grows; never shrink the giant numeral).

---

## 6. Photos (18, Grok, one at a time, read every one)

**Imagery: photo.** STYLE (exact string on every prompt):
`film-grain documentary photograph, 35mm film look with visible fine grain, slightly lifted blacks, soft natural daylight, high-key to mid-key exposure, muted warm-neutral palette of paper white, pale grey, light birch and ink black, small modern software studio and home offices, printed paper sheets, pens, highlighters, laptops and phones with blank or softly blurred screens, candid working moment, natural hands, diverse adults aged 25 to 55 in casual clothes, nobody looking at the camera, modern international setting, no legible text, no letters, no numbers, no logos, no brand marks, no signage, no Japanese elements`
Sunflower yellow appears **only** where the subject line says so (a yellow sticky dot, a yellow highlighter stroke, a yellow pen). Printed emails show grey bars and blocks only, never readable words. No cutouts (0 transparent images). Each ≤ 300 KB, ≤ 2000 px, webp; one `readme.txt` line per image (AI-generated, CC0). Regenerate any frame with text, logos, broken faces or strange hands.

| ID | Subject / composition | Ratio (px) | Used on (page → block) | Home |
|---|---|---|---|---|
| K1 | a large printed flowchart of email boxes and connecting lines (grey shapes, no words) pinned to a white wall, a hand with a black marker circling one box, one small sunflower-yellow sticky dot on a box; subject centred for a circle crop | 1:1 (1600 × 1600) | Home hero circle; Method head circle | **home** |
| K2 | a single printed email layout on paper (header block, grey text bars, one button shape) lying on birch, a yellow highlighter stroke across one bar, a pen beside; portrait | 3:4 (900 × 1200) | Home hero print P1; Teardowns head circle | **home** |
| K3 | a consultant's desk from directly above: closed laptop, printed pages fanned out, a yellow highlighter, a coffee cup, a hand resting on a page | 4:3 (1200 × 900) | Home hero print P2; Contact head circle | **home** |
| F1 | a phone lying face up on a kitchen table beside a printed welcome email, a hand reaching for the phone, morning light | 1.41:1 (1410 × 1000) | Home hero card 1; Request body; post 3 | **home** |
| F2 | a young man (20s, South Asian) at a laptop late evening at home, chin on hand, hesitating; laptop screen softly blurred | 1.41:1 | Home hero card 2 | **home** |
| F3 | a phone face down on a sofa cushion next to an untouched mug, quiet afternoon light, nobody in frame | 1.41:1 | Home hero card 3; Newsletter head circle; post 2 | **home** |
| F4 | two teammates (woman 30s Black, man 40s East Asian) at one laptop in a small office, one pointing at the screen (blurred) | 1.41:1 | Home hero card 4; post 4 | **home** |
| D1 | dozens of printed emails laid out in neat rows on a long birch table, a person (seen from behind) placing the last sheet | 1.41:1 → generate 2000 × 1333 | Home findings card 1; Method body; post 1 | **home** |
| D2 | close-up of two hands annotating a printout with a black ink pen, a yellow highlighter cap off beside it | 1.41:1 → generate 2000 × 1333 | Home findings card 2; About card; Request head circle | **home** |
| D3 | Ines (woman, 40s, Southern European, dark curly hair, ink sweater) walking a founder (man, 30s, Latino) through printouts spread on a table, both looking down at the paper | 1.41:1 → generate 2000 × 1333 | Home findings card 3; Pricing head circle | **home** |
| S1 | a founder (woman, 30s, East Asian) at a kitchen table at dusk holding a phone, lit by the window, thinking; vertical | 4:5 (1200 × 1500) | Home sticky-media; About card | **home** |
| P1 | Noor Haddad (woman, 40s, Middle Eastern, short hair) and Ines at a studio table covered with printed emails, Noor laughing and pointing at one sheet | 3:2 (1800 × 1200) | Home proof; Teardowns story 1 | **home** |
| R1 | a long studio wall entirely covered with pinned printed lifecycle maps and email printouts (grey shapes), a few yellow sticky dots, raking side light, no people | 21:9 (2000 × 860) | Home parallax band; Method band; Journal head circle | **home** |
| Q1 | Ines standing in the studio holding a printed map at chest height, looking down at it with a half smile; centred for a circle crop | 1:1 (1400 × 1400) | Home request circle; About head circle; Thanks circle | **home** |
| A1 | five studio people around a long table with printouts and laptops (blurred screens), morning, plants and pinned papers behind | 3:2 (1800 × 1200) | About card | — |
| C2 | Diego Alves (man, 30s, Brazilian) in a small café back room with a tablet (blank screen) beside shelves of coffee bags | 4:3 (1600 × 1200) | Teardowns story 2 | — |
| C3 | Hanna Berg (woman, 50s, Nordic) at a research office desk with printed survey sheets and a field notebook | 4:3 | Teardowns story 3 | — |
| C4 | Marcus Obi (man, 30s, West African) at a home desk by a window, laptop (blurred) and a neat stack of paper invoices with no readable text | 4:3 | Teardowns story 4 | — |

Total 18 (12–18). Home 14.

---

## 7. Motion and scroll effects

Timee has no scroll animation (RT(g)); its only motion is pill hover and a Swiper carousel (not copied). Loops uses a Framer appear: fade + ≈ 20 px rise, ≈ 0.6 s, ease-out (RT(g), approximate). We use **three** sp-scroll effects (≤ 3 per page): parallax, reveal-up with stagger, count. Copy `pipeline/assets/sp-scroll/` unchanged to `assets/`; JS in head, not deferred; `add_editor_style('assets/sp-scroll.css')`. Theme CSS on `.sk-*` sections: `--sp-dur: .6s; --sp-dist: 20px; --sp-ease: cubic-bezier(.25,.8,.25,1)` (Loops appear).

| Effect | Where | Source and timing | Class / implementation |
|---|---|---|---|
| **1. Parallax (required)** | **home hero circle K1** (8%, mobile 6%); home band R1 (10%, mobile 7%); home request circle Q1 and inner head circles (6%, mobile 5%); Method band R1 (10%) | stage-a "sp-parallax 8% on the hero circle photo and one full-width grain band"; replaces Timee's static photo with a slow scroll-linked drift (Loops' calm appear feel); CSS scroll-driven + IO fallback, linear, continuous | Hero: `div.sk-circle.sp-parallax` (observed element, `border-radius: 50%; overflow: clip`, **no clip-path**) > direct `img` K1; `style="--sp-par:8%"`, `@media (max-width: 781px) { --sp-par: 6% }`. Stamps and prints are **siblings** of the circle, never inside the moving layer. Band: full-bleed Group `sp-parallax` > direct `img` R1. `check-parallax.mjs` ≥ 6 px desktop + mobile, 0 under reduced motion. |
| **2. Reveal up + stagger** | home #2 bubbles (3) and deliverable cards (3), #3 prose rows (4, not the sticky figure), #4 nodes (in 3 stagger groups), #6 text column, #8 offer cards; inner: story cards, bubble rows, node chains, About cards | Loops appear: IO, 0.6 s, 20 px, ease-out; stagger 0.12 s step (sp-stagger default) | rows: parent `sp-stagger`, children `sp-reveal sp-reveal--up`; single blocks `sp-reveal sp-reveal--up`. Horizontal scroll strips (hero cards < 1024) carry **no** reveal on children. |
| **3. Count** | home #5 numbers (30 / 3 / 10 / 45) | stage-a "giant numeral count, enter viewport, 1.2 s ease-out"; Timee's static giant numerals given life below the fold only | numeral paragraph `sp-reveal sp-count` (sp-count 1.2 s easeOutCubic). The hero "30" **never** counts. |
| Hover | pills, header pill, cards, nav | RT(g) pill hover lift | pill per §1; card photo `scale(1.03)` 0.3 s ease inside `overflow: clip` with `transition-delay: 0s`; nav underline 2 px ink grows 0→100% 0.2 s |
Not on: hero (no reveal anywhere in `sk-hero`), FAQ, price table, prices, forms, legal pages, footer, sticky figure.

---

## 8. Forms (form contract v1 — `steps/form-contract-v1` exists)

Copy `pipeline/assets/forms/shippress-forms.php` unchanged to `inc/shippress-forms.php`, its CSS and editor JS unchanged to `assets/`; `require_once` from functions.php. No fake forms, no mail/subscribe backend, no plugin dependency, no import-time plugin detection. Forms are **never** in the home first screen and **never** carry `sp-reveal` / `sp-stagger`. Patterns stay literal block markup with a small PHP island for the slot (`pattern_source.py` must pass).

### Slots
| Page / place | Kind | Position | Fallback (no plugin) |
|---|---|---|---|
| Contact (`contact`) | `contact` | body right 7/12 beside the address/hours column (5/12), white panel radius 25 on `#EEEEEE` band, padding 40 | buffered literal mailto **pill (a)** label key `contact_email` "Email the studio", `href="mailto:hello@shokan-studio.example?subject=…"` (subject key `contact_subject` "Question for Shokan Studio") + line "We reply within two working days." |
| Request (`request`, booking page) | `contact` | after the node chain and the "what we need" list, 8/12 centred column, same panel | buffered literal mailto **pill (a)** label `request_email` "Email us your request", subject `request_subject` "Teardown request" + line "Sofie replies with two intro-call times." Never links to the site's own /contact/. |
| Newsletter page (`newsletter`) | `newsletter` | centred panel 640 px under the intro | native email (required) + submit + notice |
| Footer (ink `#1A1A1A`) | `newsletter` | right column under H3 "The Day-Zero Letter" | native, dark tokens |
The home page has no separate newsletter section (landing: one CTA); the footer slot covers home.

Newsletter call (both places): `shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@shokan-studio.example', 'label' => <t>('forms_email'), 'submit' => <t>('forms_subscribe'), 'notice' => <t>('forms_mail_notice'), 'subject' => <t>('forms_mail_subject') ) )` with the theme's real translation helper. Plugin order: MailPoet (explicit ID via `shippress_form_id`), then the first MC4WP form; CF7 / WPForms only with an explicit dedicated newsletter form ID (never auto-reuse the contact form). Contact / Request: first CF7 form, then WPForms; otherwise the mailto fallback.

### Fields (recommended CF7 / WPForms setup, documented in readme.txt; the theme styles them, it does not create them)
- Contact: Name (text, required) · Email (email, required) · Company (text, optional) · Message (textarea, 5 rows, required) · Consent checkbox "I agree to be contacted about this message" · Submit "Send".
- Request: Name (required) · Work email (email, required) · Product URL (url, required) · Email tool you use (select: Not sure / Built in-house / Other) · Who signs up (radio: Individuals / Teams / Both) · Anything we should know (textarea, 4 rows) · Consent checkbox · Submit "Request a teardown".
- Newsletter: Email (required) · Submit "Subscribe" · consent checkbox if the plugin form has one.

### States and tokens (style.css, scoped to plugin classes and `.sp-newsletter-fallback` only; no global input/form selectors)
| Token / state | Light ground (white, `#EEEEEE`) | Dark ground (footer `#1A1A1A`) |
|---|---|---|
| `--sp-form-accent` | `var(--wp--preset--color--ink)` `#1A1A1A` (pill fill) | `var(--wp--preset--color--sunflower)` `#FFD100` |
| `--sp-form-on-accent` | `#FFFFFF` | `#1A1A1A` |
| `--sp-form-radius` | `999px` for submit; inputs `8px` (RT(d) photo/node radius) | same |
| `--sp-form-focus` | `#1A1A1A` 3 px outline, offset 2 px, + `#FFD100` 3 px box-shadow ring | `#FFD100` |
| `--sp-form-surface` | `#FFFFFF` | `#2A2A2A` |
| `--sp-form-text` | `#1A1A1A` | `#FFFFFF` |
| `--sp-form-border` | `#CCCCCC` 1 px; hover `#1A1A1A` | `rgba(255,255,255,.35)` |
| Labels | Albert Sans 700 0.875rem above the field, section colour | same |
| Inputs | height 52 px, padding 0 16 px, 1rem; textarea min 140 px; checkbox/radio 20 px, `accent-color: #1A1A1A` (dark: `#FFD100`) | same |
| Submit | pressable pill: ink fill, white 700 label, 56 px high, r999, `box-shadow: 0 6px 0 #FFD100`; active translateY(6px) shadow 0 | sunflower fill, ink label, shadow `#B39200` |
| Error (`.wpcf7-not-valid-tip`, `.wpforms-error`, MailPoet / MC4WP errors) | `#B3261E` 0.875rem + 1 px `#B3261E` field border | `#F2B8B5` |
| Success (`.wpcf7-mail-sent-ok`, `.wpforms-confirmation-container-full`, plugin success) | ink text, 4 px `#FFD100` left border, `#FFF6CC` background | `#FFD100` text, transparent |
| Native newsletter notice | 0.875rem `#666` under the button | `#BDBDBD` |
Test input, textarea, select, checkbox/radio, submit, focus, error and success on light and dark, at 390 px and desktop (real CF7, no submission).

### Copy keys (five languages; add to `inc/i18n/en.php` first; `L10N_SEMANTIC=1` on extract)
`forms_email` "Email address" · `forms_subscribe` "Subscribe" · `forms_mail_notice` "This opens your email app with a subscription request. Send it to join; you are not subscribed yet." · `forms_mail_subject` "Subscribe me to The Day-Zero Letter" · `contact_email` "Email the studio" · `contact_subject` "Question for Shokan Studio" · `request_email` "Email us your request" · `request_subject` "Teardown request" · `newsletter_title` "The Day-Zero Letter" · `newsletter_lead` "One onboarding email, taken apart, on the first Tuesday of each month. Subscribers hear first when a teardown slot opens." Rewritten locally (not literal) in zh-TW, ja, fr, de, including the dynamic block attributes. Gates: `form-check.py`, `form-runtime-check.php` (five locales), `repo-gates.sh forms`.

---

## 9. Responsive rules (hard)

- **390 px first screen:** panel (collage of images only → stamps in flow as a chip row → label → H1 with 7.5rem "30" → full-width pill → footnote), then the card strip (horizontal scroll). No vertical text, no absolutely positioned label or stamp over text, no text over photos; `auto-gates` text-overlap must pass.
- Hero ≥ 1024: collage box 600 × 520, text column 472; nothing in the collage extends outside the panel; the giant numeral never overflows the column (at 1024: font-size 171 px, "30" ≈ 200 px wide).
- Bubbles: 3 in a row at ≥ 782 (216 px); < 782 stacked vertically centred (min 260 px wide), tails still pointing down, middle not raised; check disc 32 px.
- Card rows: 4 / 3 columns ≥ 1024; 2 columns 782–1023 (findings, teardowns) or the horizontal strip (hero cards); 1 column < 782 except the hero strip.
- Sticky-media: sticky only ≥ 1024; < 1024 the photo sits above the rows, static, 4:3 crop.
- Node map: ≥ 1024 canvas 8/12 + inspector 4/12; 782–1023 canvas full width, inspector below; < 782 the node column is 100% (nodes full width), the branch stacks (yes-node, then no-node, both with a 16 px left connector stub), connectors stay 1 px right-angle; the horizontal chain on Request becomes vertical.
- Numbers: 4 columns ≥ 1024, 2 × 2 at 782–1023, 2 × 2 at < 782 (numeral 4rem).
- **Price table** `table.sk-prices` (Pricing page): ≥ 782 px `width: 100%` of the 1020 container (alignwide), columns item (auto) / scope (40ch) / price (`white-space: nowrap; text-align: right; width: 1%; padding-left: 2rem`), price Instrument Sans 700 1.125rem; never clipped at 800 and 1280. ≤ 781 px: each row `display: grid` stacked (item bold on line 1; scope on line 2; price right-aligned on line 3), `thead` visually hidden. Any other table stacks the same way.
- Offer card prices `white-space: nowrap`.
- No horizontal overflow at 390 / 1280 (`html, body { overflow-x: clip }`; panels and stripe corners clipped with `overflow: clip`).

---

## 10. Similarity to the reference (target 80%)

| Dimension | Reference (token) | Shokan Studio |
|---|---|---|
| Colour relation | sunflower fields ≈ 38% of page + white + grey `#EAEAEA` bands + ink type, blue CTA (RT(a)) | sunflower ≈ 26% + white 45% + grey 15% + ink 12%; CTA ink (same-family swap) |
| Sunflower | `#FFD700` (RT(a)) | `#FFD100` (row hex, −2% L) |
| Ink / grey text / band | `#212121` / `#666666` / `#EAEAEA` (RT(a)) | `#1A1A1A` / `#666666` / `#EEEEEE` |
| First-screen saturated share | ≈ 64% (RT(a)) | 28–40% (vivid cap 55%) |
| Hero field | 1425 × 578 under an 80 px header, padding 24 24 0 (RT(a)(c)) | 1392 × 520 inset 24, under 80 px header, radius 0 0 28 28 |
| Hero circle photo | ≈ 587 px, left (RT(e)) | 480 px, left, + two prints (collage) |
| Stamps | white round ≈ 130 px, tail, bold ink text with yellow marker (RT(f)) | white 136 px, 24 × 20 tail, ink 700, `#FFD100` marker |
| Giant numeral | "No.1" ≈ 195 px tall, grey→ink vertical gradient (RT(b)) | "30" ≈ 172 px glyph (15rem), `#6B6B6B → #1A1A1A` |
| Stripe corners | 45°, 6 px pitch, ≈ 160 × 300 quarter shapes (RT(f)) | 45°, 2 px white / 6 px pitch, 320 px quarter circles |
| Type | Noto Sans JP 400/700; H2 32/48; body 16/25.6; caption 12/16.8 `#666`; CTA 20/30 700 ls 1.6 px (RT(b)) | Instrument Sans 700 / Albert Sans 400–700; H2 2.25rem/1.35; body 1rem/1.6; caption 0.8125rem `#666`; CTA 1.25rem/1.5 700 ls 0.08em |
| Header | 80 px white, logo left, links, outline pill r999 right (RT(c)(d)) | 80 px white, wordmark left, centred anchors, outline pill r999 right |
| Section rhythm | padding 100 / 90–145, container 980–1020 (RT(c)) | padding 100 / 100, containers 1020 (text) / 1128 (hero, map) |
| Card grid | 4 × 226, gap ≈ 25, photo 1.41:1 r6–8, bold title, meta row with bold right value (RT(c)(e)) | hero 4 × 264 gap 24; findings 3 × 310 gap 25; photo 1.41:1 r8; same anatomy |
| Bubbles | yellow r≈28, tail 24 × 20, 40 px check disc, middle raised (RT(d)(f)) | `#FFD100` r28, tail 24 × 20, 40 px ink disc, middle raised 20 |
| Feature cards | white r25 on grey, no shadow (RT(d)) | offer cards white r25 on `#EEEEEE`, no shadow |
| CTA | pill r999, hard `0 8px 0` darker shadow, sinks on press (RT(d)(g)) | identical geometry; ink fill, sunflower / sunflower-deep shadow |
| Node map (Loops) | window r16 1 px hairline; dot grid 2 px / 16 px; nodes r8 1 px hairline soft shadow; right-angle 1 px connectors; Exit node; inspector column (RT(d)(f)) | identical construction, built from blocks |
| Imagery | bright documentary 1.41:1, circle crop in hero (RT(e)) | film-grain documentary (row photo_direction), 1.41:1 cards, circle crop in hero |
| Motion | none on scroll; pill hover; Loops appear 0.6 s / 20 px ease-out (RT(g)) | static hero; pill hover/press; reveal-up 0.6 s / 20 px ease-out + stagger 0.12 s; parallax 8–10%; count 1.2 s below the fold |
Photos, copy and node content are our own; no reference asset, text, character, logo or UI screenshot.

---

## 11. Home acceptance checklist

1. First screen at 1440 × 900: white 80 px header (wordmark left, 5 centred anchors, outline pill right); inset flat `#FFD100` panel x 24–1416, y 80–600 with stripe corners TL + BR; collage left: 480 px circle K1 + prints K2 (lower-left) and K3 (upper-right) + three white tailed stamps (Day 0 / Day 3 / Day 14); right on the panel: label, H1 with the giant gradient "30", pressable pill (b), footnote; under the panel 4 Timee-anatomy cards F1–F4 with photos and titles visible. All 6 KV items visible. Nothing written on a photo; no full-bleed photo.
2. `?sp-static` / reduced motion: everything final at first paint; with `?sp-motion` the K1 photo drifts inside the circle while stamps and text stay still.
3. 390: collage of images only → in-flow stamp chips → H1 → full-width pill → card strip scrolls horizontally; no vertical text, no overlap; auto-gates pass.
4. `check-first-screen.py --max 55` passes (target 28–40%); no table/form/search in the first screen.
5. T2 in block 2: three filled sunflower bubbles with tails and ink check discs (middle raised) ≤ 32 px above the 3 photo cards. T3 in block 4: dot-grid window, white r8 nodes, 1 px right-angle connectors with a branch that rejoins, Exit node, inspector with the 4 stages.
6. Block order exactly §3 (hero, findings, thirty (sticky), method, numbers, proof, band, pricing, FAQ, request); every header anchor target exists.
7. 14 home photo positions from §6, none repeated; no text/letters/logos in photos; one STYLE string; film grain visible.
8. Prices €1,900 / €4,800 / €9,500 / €350 identical to the Pricing table, FAQ and all five languages; all §0 facts (founded 2019, four a month, 10 working days, 45-min call, 20-min intro Tue/Thu, studio hours, 7 people, 4 stories) identical everywhere. Price table full width ≥ 782 with price nowrap right, not cut at 800 / 1280; stacked on mobile.
9. `sp-parallax` on the hero circle (8% / 6%) and the band R1 (10% / 7%); `check-parallax.mjs` passes desktop + mobile; reveal / stagger / count only where §7 says; none in the hero, FAQ, prices, forms or tables.
10. Footer newsletter slot shows an email field + submit without plugins with the mailto notice, on dark tokens; no reveal; not in the first screen.
11. Fonts: Instrument Sans / Albert Sans / Noto Sans TC / Noto Sans JP via theme.json fontFace, identical in editor and front end; max preset 15rem (≥ 4.25rem).
12. English home ≥ 250 words, ≥ 3 narrative paragraphs ≥ 20 words; no guaranteed outcomes, metric claims, awards, real companies, products, events or media.
