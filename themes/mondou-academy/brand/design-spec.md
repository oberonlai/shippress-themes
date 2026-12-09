# Mondou Academy — Design spec (stage 1)

Row b54-1 · type landing · track course · palette_energy vivid (first-screen saturated limit 55%) · font_direction sans · IMAGERY photo.
Reference: https://www.gogoro.com/ (tokens: `brand/reference-tokens.md`, screens: `brand/ref/`). No secondary site.
Industry: a stakeholder-interview practice cohort for product managers. Home = one long conversion page with an anchor menu and ONE repeated CTA: "RESERVE A SEAT ›".

## 1. Borrowed signature techniques (obvious at a glance; never "soften")

### T1. Slot wall → seat wall (Gogoro Network battery wall, `ref/scroll-gogoro-3600.png`)
- Reference: a white station with a 6-column grid of rounded slots, almost all glowing green, two dark/empty, on a full-viewport cyan→green gradient field.
- Ours (home block 3 `#seats`): a 6×4 grid of 24 rounded "seat" cells on an ink panel (#121215). Cell 72×104px desktop (ratio ~0.7 like the slots), gap 14px, radius 22px, 3px inner border. States: 13 filled violet #6D28D9 with inner glow `box-shadow: inset 0 0 0 3px #8B5CF6, 0 0 24px rgba(109,40,217,.55)` (taken), 10 white-outline 2px rgba(255,255,255,.7) on #20202C (open), 1 electric cyan #28C3FF (the highlighted "your seat"). Caption to the right: "11 of 24 seats left for Lab 07" + legend (3 swatches).
- Must not dilute: the grid must read as a WALL (≥ 360px tall desktop, ≥ 6 columns desktop, 4 columns × 6 rows on mobile), glowing cells, one odd cell. Not a list, not a chart.
- Inner pages: Courses/Labs page (mini 6×4 wall per lab card, 12px cells), Pricing page (wall beside the seat price), Booking page (large wall above the booking form), Schedule page (one mini wall per date row, right-aligned).

### T2. Full-viewport colour-field banners (Gogoro JEGO / Network banners, `ref/scroll-gogoro-1800.png`, `-3600.png`)
- Reference: 900–980px full-bleed fields, diagonal gradient, centred white title ~44px/600, caps chevron link below, product object centred and huge, oversized white letters passing behind the object.
- Ours (home block 4 `#labs`): three stacked banners, each `min-height: 100vh` (max 980px), full-bleed, no radius:
  1. Lab 1 "The kickoff interview" — gradient 135° #6D28D9 → #3B1D8F.
  2. Lab 2 "The resistant stakeholder" — 135° #3B1D8F → #6D28D9 with #28C3FF 12% corner glow (radial at 100% 100%).
  3. Lab 3 "Turning notes into a brief" — 135° #121215 → #3B1D8F.
  Centre stack: eyebrow caps 14px/600 tracking .08em lilac #C4B5FD ("LAB 01 · WEEK 1–2"), title 2.75rem(44px)/1.15 weight 600 white, strapline 1.25rem/1.5, caps link "SEE THE LAB ›" #28C3FF. Below: a centred photo 560×700 (ratio 0.8, no radius) and an oversized outline word ("ASK", "LISTEN", "WRITE") in Schibsted Grotesk 18rem/0.85 weight 700, white at 100% opacity, placed BEHIND the photo (z-index under), spanning 110% of the photo width, its baseline at photo's 60% height — letters visible on both sides of the photo exactly like JE–GO. Words are block text (editable), not CSS content.
- Must not dilute: full viewport height, saturated field 100% of the section, word behind photo, centred composition.
- Inner pages: About (one violet field banner "Why Mondou"), Curriculum (each lab heading is a 60vh field banner), Mentors (field banner header), Pricing (field banner header), Newsletter (field banner with the form on ink below it).

### T3. Caps chevron links + one reserve pill (Gogoro "LEARN MORE ›", blue pill "GO")
- All secondary links: UPPERCASE, 0.875–1.125rem, weight 600, letter-spacing .04em, trailing "›" as text in the link, colour #28C3FF on dark / #6D28D9 on white. Hover: colour → white/ink 0.3s ease (token g).
- Single CTA everywhere: pill radius 20px, height 44px, padding 0 28px, background #6D28D9 (on white) or #FFFFFF with violet text (on violet), caps 0.875rem/600 "RESERVE A SEAT ›". Appears: header, hero booking bar, after seats, after labs, after fees, close band = 6 on home. Every inner page ends with the same pill.

## 2. Key visual concept

**(1) Reference.** Gogoro's first screen is a low-key film still: a hand pulls a charged battery from a wall of glowing rounded slots; giant white "Swap&Go"; strapline "Ride Smarter. Refuel in seconds."; caps "ABOUT US ›"; looping muted film; a thin notice strip with a caps link under the nav. Story: the stop you dread takes seconds when the system is right. Signature motion: the slowly moving film, then banners stacking as full-viewport colour fields.

**(2) Our translation.** Same image type (low-key real photograph, cool ink shadows, one saturated practical light), same "hand + system" close-up energy: a product manager and a stakeholder across a small table in a practice room, hands and a closed laptop and a paper question card in the foreground, one violet practical lamp glowing at the edge. Story: stop writing the brief from guesswork — rehearse the conversation in a room built for it, then ask the right person the right question. Motion: the photo drifts slower than the page (sp-parallax, replacing the looping film); seat cells light in sequence just below (block 3) as the "slot wall" echo.

**(3) KV checklist (all on the first screen, visible at 1440×900 and 390×844)**

| # | Reference element | Ours | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Full-bleed low-key film still, hand at the slot wall | Practice interview photo: hands, question card, closed laptop, violet lamp | top 58% of hero, full width, no radius | sp-parallax `--sp-par: 8%` (mobile 6%) | img-01 hero-interview |
| 2 | Giant white mixed-case "Swap&Go" 144px/500 | "Mondou Academy" 7rem (112px)/1.0 weight 500 white | violet panel, left column | none | — |
| 3 | Strapline "Ride Smarter. Refuel in seconds." | "Ask better. Write the brief once." 1.5rem/500 | under the name | none | — |
| 4 | Caps link "ABOUT US ›" | "SEE THE LABS ›" (#28C3FF, anchor #labs) | under strapline | colour hover 0.3s | — |
| 5 | Notice strip + blue pill "GO" | Booking bar: next lab date · seats left · price + "RESERVE A SEAT ›" pill | foot of violet panel, full container width | none | — |
| 6 | Glowing slot (the one being pulled) | Violet practical lamp in the photo + one cyan "your seat" dot in the booking bar seats cell | photo right third; bar cell 2 | none | img-01 |

## 3. First-screen composition

**hero_composition: full-bleed · hero_text: on-solid-panel · hero_footer: booking-bar · hero_fingerprint: full-bleed/on-solid-panel/booking-bar**

- full-bleed: img-01 spans 100vw, height 58% of hero (desktop hero = `100svh` min 760 max 980 minus 60px nav → photo ≈ 480–520px; mobile photo 46svh). No radius, no overlay text on the photo, `object-position: 50% 45%`. Outer group carries `sp-parallax` with `--sp-par: 8%`.
- on-solid-panel: below the photo a solid #6D28D9 panel (no gradient, no image) 42% of the hero. Container 1140px. Left (7/12): H1 "Mondou Academy" 7rem/1.0/500 white, tracking -0.01em; strapline; caps link. Right (5/12): 3-line paragraph 1.125rem/1.6 white 88%: "A six-week practice lab for product managers. Rehearse stakeholder interviews with live role-players, get line-by-line feedback, and leave with a brief you can defend." Title is NOT over the photo.
- booking-bar: last row of the panel, 1px top border rgba(255,255,255,.28), padding 20px 0, a 4-cell flex row: `NEXT LAB` Lab 07 · 12 Jan 2027 | `SEATS` 11 of 24 left (cyan dot) | `FORMAT` 6 weeks · Tue & Thu evenings | pill "RESERVE A SEAT ›" (white bg, violet text). Labels caps 0.75rem/600 #C4B5FD; values 1rem/600 white. Mobile: 2×2 grid of info cells then full-width pill.
- Nav: overlay row 60px #121215 (token f sticky dark nav), logo text left, anchor menu (Labs · Seats · Mentors · Fees · FAQ), pill right. Above the photo, not over the title.
- First-screen saturated share: violet panel ≈ 38% desktop + lamp ≈ 2% → ≈ 40% (limit 55%). Mobile ≈ 45%.
- Mobile 390: photo, then name at 3.25rem/1.05, strapline, link, booking cells; no absolute-positioned labels, no vertical text.

## 4. Home blocks (order fixed; anchors in brackets)

| # | Block | Purpose | Layout | Image | Copy |
|---|---|---|---|---|---|
| 1 | Hero `#top` | KV + booking | §3 | img-01 | name, strap, 3-line para, bar |
| 2 | The guesswork brief `#why` | problem | white ground; 2 columns 5/7: left H2 3.5rem/1.1/600 ink "Most briefs are written from memory of a meeting that never happened."; right 2 paragraphs (~120 words) + 3 inline stats with sp-count (6 weeks · 12 practice interviews · 4 role-players per lab); under it a 16:7 photo full container width | img-02 notes-on-table | ~140 words |
| 3 | Seat wall `#seats` (T1) | scarcity + format | ink #121215 ground, 120px padding; left: 6×4 wall (sp-stagger, cells sp-reveal--zoom); right: H2 "24 seats. One room. Every voice rehearsed.", legend, 4 rows "how a lab runs" (text rows with caps labels, not a step grid), pill | img-03 room-wide as a 4:3 photo under the rows | ~110 words |
| 4 | Three lab banners `#labs` (T2) | curriculum | §1 T2, three 100vh fields | img-04 kickoff, img-05 resistant, img-06 brief-writing (560×700) | each ~45 words |
| 5 | Parallax band | breathing room | full-bleed 70vh, img-07 as Cover background, sp-parallax `--sp-par: 10%`; foreground: a white quote card 520px wide left-aligned on solid ink #121215 at 92% (not on the image) with a participant quote | img-07 hallway-debrief | 1 quote ~35 words |
| 6 | What you leave with `#outcomes` | deliverables | white; 5 full-width rows: number caps + title 1.5rem + one-line description + caps chevron link right; row borders 1px #E4E4E7; photo 4:5 sticky left (position:sticky top 100px) beside rows | img-08 brief-pages | ~120 words |
| 7 | Mentors `#mentors` | trust | ink #20202C; 2 large portraits (3:4) left with names and roles, text list of the other 6 people right (no four-person grid) | img-09 mentor-ines, img-10 mentor-tomas | ~110 words |
| 8 | Fees & dates `#fees` | price | white; full-width price table (rows, price nowrap right) + dates list for Labs 07–09; pill after | none (photo-free) | 5 price rows |
| 9 | FAQ `#faq` | objections | white; details/summary list 6 items, 1px borders, caps chevron rotates | img-11 role-player-listening 1:1 left column | 6 Q/A |
| 10 | Newsletter/waitlist strip | capture (form, no reveal) | ink #121215; left H3 "Not ready for Lab 07? Join the waitlist."; right `shippress_form_slot` newsletter (§11) | none | 30 words |
| 11 | Close band `#reserve` | final CTA | full-bleed violet field 135° #6D28D9 → #3B1D8F 80vh; centred H2 4.25rem/600 "Ask better. Start on 12 January."; pill (white); oversized word "MONDOU" behind img-12 (T2 echo) | img-12 empty-room-chairs | 25 words |
| — | Footer | | #121215, 4 columns, caps links | | |

Home photo positions: img-01..img-12 = 12 (≥8). Narrative ≥3 paragraphs, ≥250 English words total.

### 4.1 Comparison with recent homes

| Theme | Order | Ours differs because |
|---|---|---|
| Keisho Advisors | feathered still > question > milestones > mist band > briefing > cases > fees > notes > dock > close | no feathered photo, no milestones/cases; our spine is wall → 3 full-viewport fields |
| Zusetsu Studio | plate-grid hero + stats > tabbed cases > case wall > specimen > process > mosaic > fees > people > notes > letter > commission | no tabs, no case wall, no mosaic |
| Senryaku Partners | diagonal split hero + booking bar > problem+figures > five tickets > rows > parallax > cases > clients > founders > fees > FAQ > close | its booking bar sits on a split hero; ours is under a full-bleed photo on a solid violet panel; no ticket row, no cases/clients; 100vh colour-field banners have no equivalent |
| Aida Counsel | hero > problem > casebook tiles > details band | no tiles/casebook |

## 5. Inner pages (11 + posts); T1/T2/T3 continuation noted

| Page (slug) | Points |
|---|---|
| About (`about`) | T2 field banner "Why Mondou"; founding story 2021 Rotterdam; 3 principles as text rows; img-13; T3 pill |
| Curriculum (`curriculum`) | three labs as 60vh field banners (T2) each followed by week-by-week text rows (6 weeks); img-14 as page header, img-04/05/06 once each in the banners |
| Schedule (`schedule`) | Labs 07–09 table (stack on mobile) each row with a mini seat wall (T1); Tue & Thu 19:00–21:30 CET |
| Mentors (`mentors`) | field banner header (T2); 6 named people, 2 portraits (img-09, img-10) + text entries |
| Pricing (`pricing`) | field banner header; full-width price table; mini wall beside the cohort seat (T1); refund policy |
| Booking (`booking`) | large seat wall (T1) + `shippress_form_slot` contact kind with mailto fallback |
| Stories (`stories`) | 3 participant stories as long rows with img-15, img-16 |
| FAQ (`faq`) | 12 Q/A details list |
| Contact (`contact`) | address, hours, `shippress_form_slot` contact + mailto fallback; img-17 |
| Newsletter (`newsletter`) | waitlist / early access: T2 field banner + form on ink |
| Privacy, Terms, Thanks | legal text (no reveal); Thanks has T3 pill back to home |
| News (posts page), article, category, tag | caps chevron links (T3), violet category pills |

## 6. Palette (Gogoro relationship: ink ground + white type + ONE saturated field per screen + action pill)

| Token | Hex | Share | Source |
|---|---|---|---|
| ink | #121215 | 35% | ref footer #121215 (token a) |
| ink-2 | #20202C | 5% | ref coverage band #20202C |
| violet (brand, panel, fields) | #6D28D9 | 25% | row hex; replaces Gogoro saturated field (red/green) — reason: row palette "electric violet" |
| indigo (gradient end) | #3B1D8F | 4% | darker partner, like Gogoro #C23030 end |
| cyan (links on dark, your-seat) | #28C3FF | 3% | ref link cyan #28C3FF (exact) |
| lilac (labels on violet) | #C4B5FD | 3% | tint of violet |
| white | #FFFFFF | 25% | ref white |
| text on light | #323237 | body | ref #323237 (exact) |
| border | #E4E4E7 | lines | neutral |
Action pill uses violet, not Gogoro blue #0074FF (one saturated hue per screen rule; blue + violet would fight). First-screen saturated cap 55%, target ≈40%. Contrast: white on #6D28D9 = 7.1:1; #28C3FF on #121215 = 9.6:1; never cyan on white.

## 7. Type (font_direction: sans)
- Latin headings: **Schibsted Grotesk** (400/500/600/700); Latin body: **Onest** (400/500/600). Both OFL, loaded via theme.json `fontFamilies` + `fontFace` (woff2 in assets/fonts) so editor = front end.
- Stacks: display `"Schibsted Grotesk", "Noto Sans TC", "Noto Sans JP", system-ui, sans-serif`; body `Onest, system-ui, -apple-system, "Segoe UI", sans-serif`.
- `:root:lang(zh-TW)` display `"Schibsted Grotesk", "Noto Sans TC", sans-serif` (bundled zh-TW subset), body `Onest, "PingFang TC", "Microsoft JhengHei", sans-serif` (system, no bundled CJK). `:lang(ja)` display `"Schibsted Grotesk", "Noto Sans JP", sans-serif`, body `Onest, "Hiragino Sans", "Yu Gothic", sans-serif`. Bundle Noto Sans TC / JP subsets (headings glyphs, Hokuto/Hada method). No Mincho/serif anywhere. Copy shared/inc/editor-lang.php → inc/editor-lang.php (style.css uses `:lang(`).
- Sizes (token b): hero 7rem/1.0/500 (max; ≥4.25rem ✔), close H2 4.25rem/1.05/600, H2 3.5rem/1.1/600, banner title 2.75rem/1.15/600, H3 2.25rem/1.2/600, body 1.125rem/1.6/400, small 0.8125rem/1.3 tracking .02em, caps link 0.875–1.125rem/600/.04em. CJK ×0.75, body line-height 1.85; de/fr `hyphens:auto`.

## 8. Fixed facts (brand.md must match; identical in all 5 languages)
- Founded 2021, studio at Wilhelminakade 41, 3072 AP Rotterdam (neutral international); online sessions too. Office hours Mon–Fri 10:00–18:00 CET; labs Tue & Thu 19:00–21:30 CET. Email hello@mondou-academy.example.
- Format: 6 weeks · 12 practice interviews · 4 role-players per lab · 24 seats per cohort · 3 labs (Kickoff interview / Resistant stakeholder / Turning notes into a brief).
- Next: Lab 07 starts 12 Jan 2027 (11 of 24 left); Lab 08 starts 9 Mar 2027; Lab 09 starts 11 May 2027.
- Prices (EUR): Cohort seat €1,480 · Early seat (booked 30 days ahead) €1,290 · Team of three €3,990 · Single lab drop-in €540 · 1:1 interview rehearsal (90 min) €220 · Brief review (written) €180.
- People (8): Inès Varga (founder, lead coach), Tomás Okafor (head of practice), Mei Lindqvist (role-player, finance stakeholder), Rahul Desai (role-player, engineering lead), Sofia Brandt (role-player, sales director), Kwame Mensah (brief reviewer), Hana Petrov (cohort manager), Luca Moreau (alumni lead).
- Stories (3): a payments PM who cut a 40-page brief to 6 pages; a health-tech PM who ran her first exec interview; a logistics team of three that rewrote their discovery script. No metrics claims, no guarantees.
- Process (for "how a lab runs" rows): 1 Brief the scenario · 2 Interview a role-player · 3 Replay with feedback · 4 Rewrite the brief.

## 9. Scroll effects (from stage-a candidates) & parallax
| Effect | Class | Where | Source / trigger / time / easing |
|---|---|---|---|
| Parallax | `sp-parallax` `--sp-par: 8%` (mobile 6%) | Hero outer group, layer = img-01 | Gogoro looping hero film → slow drift; CSS view() timeline, linear |
| Parallax | `sp-parallax` `--sp-par: 10%` (mobile 7%) | Block 5 Cover, bg img-07; quote card on solid ink, not in the moving layer | Gogoro banner layering |
| Seat cells light | `sp-stagger` on wall + `sp-reveal sp-reveal--zoom` on cells | Block 3 | ours; IO, 0.12s step, `cubic-bezier(.23,1,.32,1)` |
| Banner text rise | `sp-reveal sp-reveal--up` (24px, 0.8s) on each banner's centre stack | Block 4 | Gogoro banners stacking on scroll |
| Count | `sp-count` 1.2s easeOutCubic | Block 2 stats | ours |
Hero: no reveal. Forms, price table, legal: no reveal. Hover transitions 0.3s ease (token g). Mobile keeps parallax.

## 10. Images (17; one STYLE)
STYLE: `low-key real documentary photograph, cool ink-black shadows, single violet practical light source, soft film grain, 35mm natural lens, international and neutral modern setting, diverse adults, candid, no text, no logos, no screens with readable content`

| id | Subject / composition | Use (★ = home) |
|---|---|---|
| img-01 | ★ close over-table view: two people at a small table, hands, closed laptop, paper question card, violet lamp right third; 16:9 wide | Home hero |
| img-02 | ★ handwritten interview notes and pen on dark table, overhead 16:7 | Home why |
| img-03 | ★ practice room wide: 6 chairs, one table, violet lamp, 4:3 | Home seats |
| img-04 | ★ PM leaning in, asking, stakeholder back-to-camera, 4:5 | Home lab 1 |
| img-05 | ★ stakeholder with crossed arms, PM listening, 4:5 | Home lab 2 |
| img-06 | ★ hands rewriting a printed brief with red pen, 4:5 | Home lab 3 |
| img-07 | ★ corridor debrief, two people walking, wide 21:9 | Home parallax band |
| img-08 | ★ stack of brief pages, sticky notes, 4:5 | Home outcomes |
| img-09 | ★ portrait woman 40s (Inès Varga), 3:4 | Home mentors, Mentors page |
| img-10 | ★ portrait man 30s (Tomás Okafor), 3:4 | Home mentors, Mentors page |
| img-11 | ★ role-player listening, chin on hand, 1:1 | Home FAQ |
| img-12 | ★ empty practice room after session, chairs pushed back, 4:5 | Home close |
| img-13 | studio exterior at dusk, warehouse windows, violet glow inside, 3:2 | About |
| img-14 | whiteboard wall with question maps (no legible text), 16:9 | Curriculum header |
| img-15 | participant presenting to two people, 3:2 | Stories |
| img-16 | small team of three at laptop-closed table, 3:2 | Stories |
| img-17 | reception table with coats and cups, evening, 3:2 | Contact |
No duplicate image on the same page. ≤300 KB, ≤2000px, webp. Regenerate any with text/logo/bad hands.

## 11. Forms (contract v1 — `steps/form-contract-v1` exists)
- Copy pipeline/assets/forms/shippress-forms.php → inc/, CSS/JS → assets/, require in functions.php.
- Contact page + Booking page: `shippress_form_slot( kind=contact, fallback=<mailto button "EMAIL THE COHORT TEAM ›" href mailto:hello@mondou-academy.example> )` placed after the address/hours text (contact) and under the seat wall (booking). CF7 → WPForms when present; else mailto button unchanged.
- Newsletter page (standalone waitlist/early access) + home block 10 + footer: `shippress_form_slot( kind=newsletter, email=hello@mondou-academy.example, label=forms_email, submit=forms_subscribe, notice=forms_mail_notice, subject=forms_mail_subject )`. MailPoet (ID) → MC4WP; CF7/WPForms only by explicit ID. Fallback: required email input + submit, native mailto POST, notice "Opens your email app. Send the request to join the waitlist; you are not on it yet."
- Fields styled: input, textarea, select, checkbox/radio, label, submit. Tokens: `--sp-form-accent: var(--wp--preset--color--violet)`, `--sp-form-on-accent: #FFF`, `--sp-form-radius: 20px` (pill submit; inputs 12px), `--sp-form-focus: #28C3FF` (2px outline, offset 2px). Light ground: surface #FFF, text #323237, border #E4E4E7. Dark ground (home block 10, footer, newsletter page): surface #20202C, text #FFF, border rgba(255,255,255,.3), accent stays violet; error #FF6B6B on dark / #C2263B on light, success #3DF07B on dark / #12805C on light, messages inherit section colour with icon.
- i18n keys in inc/i18n/en.php (`forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`, `contact_email`) translated in en, zh-TW, ja, fr, de with `L10N_SEMANTIC=1`. No reveal on forms; never in the first screen.

## 12. Responsive rules
- 390px: no vertical text, no absolute labels over text; hero stacks photo → panel → bar cells (2×2) → pill. Seat wall 4 columns × 6 rows, cells 56×80. Banners min-height auto (≥ 640px), word 7rem behind photo (photo 86vw).
- Price table ≥782px: full container width, price column `white-space:nowrap; text-align:right`, never clipped (check at 800 and 1280). <782px: every table stacks into label/value rows.
- No horizontal overflow at 390/1280; `overflow-x: clip` on html/body.

## 13. Home acceptance checklist
- [ ] First line of hero = full-bleed photo top 58%, solid violet panel with 7rem name, booking bar with 4 cells + pill; no text on the photo.
- [ ] All 6 KV checklist items visible in the first screen.
- [ ] Seat wall 6×4 with violet/outline/cyan states, caption "11 of 24 seats left".
- [ ] Three 100vh colour-field banners with oversized word behind a centred 4:5 photo.
- [ ] "RESERVE A SEAT ›" pill ×6 identical; all secondary links caps + ›.
- [ ] ≥12 home images, none repeated; ≥250 words, ≥3 narrative paragraphs.
- [ ] Prices/dates equal §8 on home and Pricing/Schedule pages.
- [ ] sp-parallax hero + band move ≥6px (check-parallax), reveal works, reduced-motion static; hero has 0 reveals.
- [ ] First-screen saturated ≤55% (target ≈40%); auto-gates pass; waitlist form not in first screen, no reveal.

## 14. Similarity table (target ≈80%; values from `reference-tokens.md`)
| Dimension | Gogoro | Mondou Academy |
|---|---|---|
| Ground | ink #121215 / #20202C + white | same hexes |
| Saturated field | one per screen, 70–100% on banners (red/green gradients) | one per screen, violet→indigo 100% on banners |
| Link colour on dark | #28C3FF | #28C3FF |
| Hero headline | 144px/1.1/500 white mixed case | 112px/1.0/500 white mixed case (panel) |
| Banner title | 44px/600 centred | 44px/600 centred |
| Body | 18px | 18px (1.125rem) |
| Caps link | 14–18px/500–600 + › | 14–18px/600 + › |
| Container | 1140 in 1440 | 1140 |
| Section padding | 96px 48px / 120px 30px | 96px 48px / 120px (seats, close) |
| Banner height | 900–980px full viewport | 100vh, max 980 |
| Hero | 900 full-bleed film, no radius | full-bleed photo, no radius, + panel (row composition) |
| Pill | r20, 14px/600 | r20, 14px/600, 44px tall |
| Product image | ~560 wide, ratio 0.8, word behind | 560 wide 4:5 photo, word behind |
| Nav | sticky dark 60px | sticky dark 60px |
| Motion | looping film, layered banners, hover 0.3s ease | parallax 8–10%, reveal-up 0.8s, hover 0.3s ease |
| Decoration | no lines/dots, chevrons | no dots; 1px row lines only; chevrons |
Photos, copy and logo are our own; nothing copied from Gogoro.
