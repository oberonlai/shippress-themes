# Saiyo Partners - design spec (stage 1, opus)
Row b55-3 - archetype card-mosaic - hero photo-left-text-right - nav split - palette vivid vermilion `#E23C2F` - font_direction **sans** - type business - page_structure results-first-case-wall - track marketing.
Main reference: https://careers.proni.co.jp/ (PRONI careers site). Secondary: https://branding-career.co.jp/lp/recruit (Branding Career recruit LP).
Tokens: `brand/reference-tokens.md` (cited below as `tok:a`..`tok:g`). Screens: `brand/ref/*.png`.
Similarity target: ~80 % in colour relations, image treatment, scroll motion, decoration and layout. Photos, copy, logos and wordmarks are all our own; nothing is copied from either site.

**Imagery: photo** (stage-a IMAGERY = photo; both references are photo/type sites, neither is illustrated). Real-photography STYLE below, high-key documentary.

---

## 1. Brand facts (fixed numbers - identical on home, inner pages and all five languages)
- Name: **Saiyo Partners**, an employer-brand agency for engineering employers. Founded **2016**. Studio: **3rd floor, 21 Foundry Lane, Rotterdam** (fictional address). Hours: **Mon-Fri 09:00-18:00 CET**; brief calls **Tue and Thu, 10:00-16:00**. Email `brief@saiyo-partners.example` (the one mailto used everywhere).
- Audience: heads of engineering and talent leads at firms with 40-400 engineers whose careers page "nobody trusts".
- Tone: plain, warm, a little blunt; short sentences; never promises hires or percentages.
- A day (brand.md must describe "a day" and use the word **daily**/**routine**): morning interviews on the client's floor, noon edit, afternoon photo selection, 17:00 read-back with the engineer quoted.
- **People (7)**: Mara Lindqvist-Okoro (founder, strategy director) - Teo Vasquez (head of interviews) - Ines Halvorsen (photographer) - Ravi Menon (careers-page designer and developer) - Lotte Brandt (hiring-breakfast producer) - Samuel Adeyemi (copy lead) - Yuna Park (project manager).
- **Cases (4)** - fictional engineering employers:
  1. **Halden Robotics** (industrial automation, 140 engineers) - 12 engineer interviews, 2 hiring breakfasts, careers page rebuilt in 7 weeks. Result line: "Candidates now arrive quoting the team's own words."
  2. **Corvid Firmware** (embedded systems, 60 engineers) - 6 interviews, 1 breakfast, 4 role pages rewritten. Result line: "Role pages written by the people who do the role."
  3. **Ashgrove Civil** (civil engineering, 320 engineers) - 12 interviews across 3 sites, 3 breakfasts, full programme in 7 weeks. Result line: "Site engineers, not stock photos, on every page."
  4. **Tessel Grid** (grid software, 90 engineers) - audit + 6 interviews, 1 breakfast. Result line: "One honest page about on-call, read more than any other."
- **Logo row (8 fictional wordmarks, text only, no marks)**: Halden Robotics, Corvid Firmware, Ashgrove Civil, Tessel Grid, Norrby Hydraulics, Pallas Optics, Vireo Rail, Kiln Materials.
- **Process - "How a brief runs", 7 weeks, 4 phases**: 01 Brief (week 1) - 02 Listen: interviews on site (weeks 2-4) - 03 Breakfast: one hosted hiring breakfast (week 5) - 04 Publish: careers page and stories live (weeks 6-7).
- **Fees (6, EUR, excl. VAT)**:
  | Item | Price |
  |---|---|
  | Careers-page audit (written report + 60-min read-back) | EUR 2,400 |
  | Engineer interview series (6 interviews, written and photographed) | EUR 7,800 |
  | Hiring breakfast (one morning, up to 12 guests, produced and photographed) | EUR 4,600 |
  | Careers page rebuild (design and copy, up to 8 pages) | EUR 14,500 |
  | Full employer-brand programme (all of the above, 12 interviews, 7 weeks) | EUR 26,000 |
  | Story refresh retainer (2 new stories per quarter) | EUR 3,200 / quarter |
- Home facts row (static, not counted in hero): **2016** founded - **38** engineering employers briefed - **7 weeks** brief to launch.

## 2. Borrowed signatures (3) - all must be visible at a glance, never toned down

### S1 - Hero-foot notice bar -> engineering-employer logo row (PRONI, https://careers.proni.co.jp/)
- Reference: an 80 px bar docked to the bottom of the first screen (`tok:f`): date, 1 px outline chip, one line of text, white Ø32 arrow disc. Hairline header 80 px with a solid red ENTRY pill (radius 50 px) at the far right (`tok:c`,`tok:d`).
- Ours: hero foot = **charcoal `#1D1D1F` bar, exactly 80 px tall, full width** across both hero columns. Left: outline chip (1 px `#FFFFFF`, radius 16 px, 0.75rem 600 caps) "Briefed by"; then the 8 fictional wordmarks in Hanken Grotesk 700 1.125rem white at 72 % opacity, gap 56 px, as `sp-marquee` (30 s linear); right end (outside the marquee, fixed): vermilion Ø32 arrow disc linking to /cases/. Header: 80 px, 1 px `#1A1A1A1A` hairline under, vermilion pill "Brief a project" radius 50 px, 48 px tall.
- Must not dilute: bar height 80 px, charcoal not grey, chip outline, arrow disc; pill solid vermilion (not outline).
- Inner continuation: every inner page hero (Cases, Services, Hiring breakfasts, Fees, About, Process, Contact, Journal) ends with the same 80 px charcoal bar - on inner pages it carries a static line (chip "Next" + the page's next step + arrow disc), not the marquee.

### S2 - Interview-style card with portrait over a pale disc, row cut by the viewport (PRONI interview row)
- Reference (`tok:e`): white card 634x315, radius 16 px, no shadow; left half text (outline role tag pill 1 px ink r16, headline H2 24 px/1.5 700, name), right half documentary portrait standing over a pale-blue quarter disc `#9BB0D3`; red Ø32 arrow disc; the row runs off the right viewport edge. Ground pale grey `#F6F6F6`.
- Ours = **the case wall** (home block 3, the page_structure "results first"). Ground `#F4F4F2`. Card white, radius 16, no shadow, 1 px nothing. Desktop: 2 columns x 2 rows of 4 cases, card 620x320 (aspect 1.94:1), gap 32 px; the **second column is offset down 64 px and the grid is pushed right so the right card column is cut 120 px by the viewport edge** at 1440 (container `margin-right: -120px`, section `overflow-x: clip`). Card left 52 %: outline tag (industry, e.g. "Industrial automation"), client name H3 Hanken 700 1.5rem/1.5, result line Albert 500 1rem/1.8, "12 interviews - 2 breakfasts - 7 weeks" label in tan `#9A6A4F` 0.8125rem 600 caps, vermilion Ø32 arrow disc bottom-left. Card right 48 %: photo (cases 02-05) cropped 4:5, bottom-aligned and flush to the card's right and bottom edges, sitting over a **pale disc Ø260 `#F7D9D6` (vermilion at 18 % on white)** whose centre is at the card's right edge, 60 % down. Photo is a normal rectangular crop (no cut-out); the disc shows only around the photo top-left.
- Must not dilute: the disc, the flush-right photo, the viewport cut, r16 white on grey.
- Inner continuation: Cases page (all 4 cards, same component, 1 column on mobile); Case detail (Halden) uses one large version as its header; About uses the card for each of the 7 people (photo only on 2, others with initials disc in `#F7D9D6`); Journal list uses it for post cards.

### S3 - Charcoal "ENTRY" block with up-right arrow + slanted sub-line, the single CTA (Branding Career, https://branding-career.co.jp/lp/recruit)
- Reference (`tok:f`): charcoal `#262626` block 126x150 at the bottom of the left rail, "ENTRY" caps + ↗ arrow, under it a heavy italic-slanted sub-line; hero headline heavy, slanted, red-grain fill with a slanted English sub-line (`bc-first.png`).
- Ours: the one and only CTA component "**Brief a project ↗**" - charcoal `#1D1D1F` block, radius 0, Hanken 800 2rem white + ↗ (SVG arrow, 28 px, vermilion), sub-line Albert 600 0.9375rem white 80 % **slanted with `transform: skewX(-10deg)`** ("One call. One page of questions.") . Sizes: hero right column 100 % x 160 px; home block 10 full-width 100 % x 280 px; inner pages 100 % x 200 px before the footer. Hover: background `#E23C2F`, transition .4s `cubic-bezier(0.25,1,0.5,1)` (`tok:g`).
- Slanted headline echo: the hero H1 second line and every section title's English kicker use `skewX(-10deg)` on an inline span; red grain = static CSS speckle (radial-gradient dots 2 px, `#E23C2F` 35 %, behind the statement band only, no canvas).
- Must not dilute: square charcoal block (no radius), arrow ↗, skewed sub-line, only one CTA wording site-wide.
- Inner continuation: identical block on Services, Hiring breakfasts, Fees, Process, About, Cases, Case detail (8 pages).

Decoration carried from PRONI: floating **Ø96 vermilion disc `#E23C2F`** half off-screen left over the case wall (left: -48 px, top 30 %), and a **diagonal wedge edge** (white band rising 120 px over 1440, `clip-path: polygon(0 120px,100% 0,100% 100%,0 100%)` on the band itself, not on an observed element) entering the statement band and the fees section.

## 3. Key visual concept
**(1) Reference first screen (PRONI).** A full-bleed profile portrait of a smiling employee against open sky; hairline header with a red ENTRY pill; white catch copy on the left that fades in line by line; two black hashtag tags on white boxes (237x48) at the bottom-left; an 80 px notice bar docked at the foot (date, chip, line, arrow disc). Story: a company facing its own change head-on, people first, one red call to action. Signature motion: catch lines fade in slowly, hero photo settles, cards rise in on scroll; a red disc drifts over the cards.
**(2) Our scene.** A **hiring breakfast at an engineering firm**: a candidate and two engineers at a long table by a big window, coffee and pastries, one engineer mid-laugh explaining something with her hands; high-key morning light. Story: *real engineers talking beat a careers page nobody trusts* - Saiyo Partners puts the people in front of the candidates. Same image type (documentary people photo, high-key), same motion concept (photo settles, headline lines fade in, a red disc drifts later over the cards), same one red CTA. Composition is translated to the planned split-photo-left fingerprint (section 4), not full-bleed.
**(3) KV checklist** (all six in the first screen at 1440x900, all visible):
| # | Reference element | Our equivalent | Position | Motion | Image |
|---|---|---|---|---|---|
| 1 | Full-bleed profile portrait, open sky | High-key hiring-breakfast photo in a 58 %-wide window, 16:10 crop, window light | left column, top, under header | CSS load-only settle `scale(1.04)->1` 1.2 s `cubic-bezier(0.25,1,0.5,1)`; plus sp-parallax 6 % (section 9) | 01 `hero-breakfast.webp` |
| 2 | White catch copy fading in line by line | H1 "Engineers trust engineers. / Not your careers page." white on the vermilion band, line 2 skewed -10deg | directly below the photo, same width | CSS load fade-up 0.6 s, line 2 delayed 0.15 s (no sp-reveal) | - |
| 3 | Two black hashtag tags bottom-left | Two charcoal chips "#HiringBreakfast" "#EngineersOnRecord", white Albert 600 0.875rem, 40 px tall, radius 0 | straddling the photo's bottom-left edge (desktop, half over photo / half over band); static row under the band on mobile | none | - |
| 4 | Hairline header + red ENTRY pill | Split nav (Cases / Services / Breakfasts - wordmark - Fees / About / Journal) + vermilion pill "Brief a project" | header 80 px | hover only .4 s | - |
| 5 | 80 px notice bar with chip + arrow disc | Charcoal 80 px logo row: chip "Briefed by", 8 fictional employer wordmarks, Ø32 vermilion arrow disc | hero foot, full width | sp-marquee 30 s linear | - |
| 6 | Intro text beside the image | Right column: kicker, 3-sentence statement, static facts row (2016 / 38 / 7 weeks), charcoal "Brief a project ↗" block (S3) | right 42 % column | CSS load fade 0.6 s delay 0.3 s | - |

## 4. First-screen composition
**hero_composition = split-photo-left / hero_text = below-photo / hero_footer = logo-row - hero_fingerprint = split-photo-left/below-photo/logo-row**
- **split-photo-left**: 1440x900 grid `58fr 42fr`, no gutter on the left (photo flush to the viewport's left edge), 64 px gutter, right column padded 64 px from the right edge. Photo 01 occupies the left column from y=80 (under header) to y=600: 835x520, `object-fit: cover`, focus 40 % 45 % (faces in upper middle). No text over the photo except the two chips straddling its bottom edge.
- **below-photo**: under the photo, the same 58 % width, a **solid vermilion `#E23C2F` band 220 px** (y=600-820) holding the H1 in white, Hanken Grotesk 800, 4.5rem/1.05, letter-spacing -0.02em, padding 32 px 48 px. Line 2 is an inline span skewed -10deg. This is the planned "agency name/claim below the photo"; the band is the vivid colour mass (~14 % of the screen).
- **right column (text side)** y=80-820 on white: kicker "Employer brand for engineering teams" tan caps 0.875rem 600; statement Albert 500 1.125rem/1.8 (3 sentences, ~55 words); facts row 3 items Hanken 800 2.5rem + caption 0.8125rem; S3 block 160 px tall at the bottom aligned with the band's bottom (y=660-820).
- **logo-row**: y=820-900 charcoal bar across both columns (S1).
- Not allowed: full-bleed photo with overlaid title, bottom info strip over the photo, any form/table/search in the first screen.
- Saturation budget: band ~14 % + pill + Ø32 disc + chip accents ≈ 16-18 % (< 55 % cap); white 50 %, charcoal (bar + S3 block + header text) ~18 %, photo ~30 %.
- **Mobile 390 px**: header 64 px (wordmark left, burger right, pill hidden in drawer). Photo full width 4:3 (390x293); band below, H1 2.75rem/1.1, padding 24 px; chips as a static flex row on white under the band (no absolute positioning, no vertical text); then statement, facts row (3 columns 1.75rem), S3 block 100 % x 140 px; logo bar 64 px with marquee. First-screen viewport (844) shows photo + band + chips.

## 5. Home blocks (order fixed)
| # | Block | Purpose | Layout | Image | Copy |
|---|---|---|---|---|---|
| 1 | Header (split nav) | nav + pill | 80 px, hairline | - | 6 links + pill |
| 2 | Hero | KV, section 3/4 | split 58/42, band, logo bar | 01 | H1 + 55 w |
| 3 | **Case wall** (results first, S2) | 4 cases with result lines | grey `#F4F4F2`, title "Cases / What changed" left, `sp-count` facts on right (4 cases, 36 interviews, 7 breakfasts), 2x2 offset grid cut by viewport, floating Ø96 disc (sp-parallax) | 02, 03, 04, 05 | 4 x 30 w + intro 40 w |
| 4 | Statement band | why careers pages fail (narrative 1) | charcoal ground, wedge top edge, static red speckle, statement Hanken 800 3.25rem white, 2 paragraphs right column 50 % (x=50 % per `tok:c`) | - | 120 w |
| 5 | Service tiles (PRONI culture row) | 3 services | 3 abutting tiles 4:5 (480x600 at 1440), bottom scrim `linear-gradient(transparent 40%, rgba(29,29,31,.78))`, in-tile title Hanken 700 1.75rem white + 1 px white hairline + 2-line text + white Ø32 arrow disc | 06, 07, 08 | 3 x 25 w |
| 6 | Parallax band (sp-parallax) | voice of an engineer (narrative 2) | full-bleed 100vw x 640, photo layer moves, foreground white card 520 px left at x=160 with quote + name | 09 | 60 w |
| 7 | How a brief runs | 4 phases, 7 weeks | white, 4 columns with 1 px top hairline, number Hanken 800 3rem vermilion, week label tan, 40 w each (horizontal, not a timeline) | - | 4 x 40 w |
| 8 | Fees | 6 prices | grey ground, wedge top, full-width price list (see section 8), link to /fees/ | - | 6 lines |
| 9 | Team | 7 named people (narrative 3) | split: photo 10 left 50 % 3:2 radius 16, right: 80 w paragraph + 2-column name/role list (7 rows, hairlines) - no portrait grid | 10 | 80 w + list |
| 10 | Journal + newsletter | 3 posts + subscribe | 3 post cards (S2 small, image top) left 2/3; right 1/3 grey panel with newsletter `shippress_form_slot` | 14, 15, 16 (post featured) | 3 titles + 30 w |
| 11 | Final CTA | S3 large | full-width charcoal block 280 px, "Brief a project ↗", skewed sub-line, address + hours small | - | 25 w |
| 12 | Footer | nav, address, hours, email | charcoal `#1D1D1F`, 4 columns | - | - |
Photo slots on home: 01, 02, 03, 04, 05, 06, 07, 08, 09, 10 + 3 post images = **13** (>= 8). Total home English copy >= 450 words; narratives in blocks 4, 6, 9 (>= 3 paragraphs).

### Comparison with recent homes
| Theme | Home order | Saiyo difference |
|---|---|---|
| Kasetsu Cohort | hero -> two formats -> 8-week arc panel -> review parallax band -> readouts -> founder -> join -> newsletter | ours puts a case wall directly after the hero; no formats pair; phases are a short 4-column row after the cases |
| Kekka Society | diagonal hero + seal -> charter -> stats -> member cards -> marquee -> dues -> notes -> apply | no seal/charter; marquee lives inside the hero foot; split-photo hero, not diagonal |
| Shanai Academy | ledger masthead + split hero -> programme -> formats stage -> parallax band -> fees -> enrol -> newsletter | hero text sits below the photo in a red band (not beside); case wall then statement; no programme/formats stage |
| Mihon Studio | grid hero -> tape strips -> word wall -> product grid -> process -> fees -> commission | no tape/word wall/product grid; photographic interview cards over pale discs |
Reason: results-first (cases at position 3), PRONI card language, charcoal ENTRY block and 80 px logo bar are absent from all four.

## 6. Inner pages (10 + standard)
| Page | Slug | Key content | Signatures |
|---|---|---|---|
| Cases | /cases/ | intro 80 w, 4 S2 cards 2-col offset, viewport cut, Ø96 disc | S1 bar, S2, S3 |
| Case: Halden Robotics | /cases/halden-robotics/ | big S2 header card with photo 02, brief/what we did/what changed (3 x 120 w), quote, facts row, photo 13 (floor tour) | S1, S2, S3 |
| Services | /services/ | 3 tiles (06,07,08) as in home block 5 + 3 detail sections with photo left/text right | S1, S3, tiles |
| Hiring breakfasts | /hiring-breakfasts/ | what a breakfast is, run-of-morning (07:45-10:30 in 4 rows), 12-guest rule, photo 07 large + 16 | S1, S3, parallax band (photo 09) |
| Process | /process/ | 4 phases expanded with week numbers, deliverables per phase | S1, S3 |
| Fees | /fees/ | full price table (section 8), what is included, payment terms (50 % at brief, 50 % at publish) | S1, S3, wedge |
| About | /about/ | founding story 2016, founder photo 11, 7 people as S2 cards, the daily routine | S1, S2, S3 |
| Journal | /journal/ (posts page, empty content, role posts) | S2 small post cards | S1 |
| Article | single post | featured image 4:5 left 40 %, text right column 640 px | S1 bar under title |
| Newsletter | /newsletter/ | standalone subscribe page (form section 12), 3 sample issue topics | S1 |
| Contact / Brief a project | /contact/ | brief call times, address, photo 12, `shippress_form_slot` contact + mailto fallback, what to prepare (4 bullets) | S1, S3 above form |
Category/tag archives reuse the Journal layout. Signatures appear on >= 8 inner pages.

## 7. Colour
| Role | Hex | Share (site) | Source |
|---|---|---|---|
| Signal vermilion | `#E23C2F` (hover/pressed `#C92F24`) | 12-16 %; first screen 16-18 % | PRONI red `#E41E1E` (`tok:a`), row hex; within ±5 % lightness of the reference red |
| Pale disc | `#F7D9D6` | 2 % | PRONI pastel disc `#9BB0D3` re-tinted to vermilion family (blue would add a second hue) |
| Charcoal | `#1D1D1F` | 22-26 % | Branding Career `#1F1F1F` / `#262626` (`tok:a`) |
| White | `#FFFFFF` | 40 % | PRONI |
| Soft grey ground | `#F4F4F2` | 12 % | PRONI `#F6F6F6` (-1 % lightness) |
| Ink | `#1A1A1A` | text | PRONI |
| Tan label | `#9A6A4F` | < 1 % | PRONI `#9F7356` |
Vivid row: first-screen saturated-pixel cap **55 %** (check-first-screen.py); planned ~18 %. Do not fall back to beige. Contrast: white on `#E23C2F` = 4.1:1 -> only for text >= 1.5rem bold (H1, buttons 1rem 700 use `#C92F24` 4.9:1 when on white). Body text never vermilion.

## 8. Type
- Direction **sans**. Latin display **Hanken Grotesk** 700/800; Latin body **Albert Sans** 400/500/600. CJK: **Noto Sans TC** (zh-TW) and **Noto Sans JP** (ja), Gothic only, no Mincho anywhere.
- Stacks: display `"Hanken Grotesk", "Albert Sans", system-ui, sans-serif`; body `"Albert Sans", system-ui, -apple-system, "Segoe UI", sans-serif`; `:root:lang(zh-TW)` display `"Hanken Grotesk", "Noto Sans TC", "PingFang TC", "Microsoft JhengHei", sans-serif`, body `"Albert Sans", "PingFang TC", "Microsoft JhengHei", sans-serif` (no bundled zh/ja family in body); `:root:lang(ja)` display `"Hanken Grotesk", "Noto Sans JP", "Hiragino Sans", "Yu Gothic", sans-serif`, body `"Albert Sans", "Hiragino Sans", "Yu Gothic", sans-serif`.
- Load all via theme.json `fontFamilies` + `fontFace` (woff2 in assets/fonts, incl. Noto Sans TC/JP subsets via the Hokuto/Hada workaround); copy shared/inc/editor-lang.php to inc/ and require it, so editor and front end match.
- Scale (theme.json): xxl **4.5rem** (H1 hero, lh 1.05, ls -0.02em, 800) - xl 3.25rem (statement, 800, lh 1.1) - l **2.5rem** (section H2, 700, lh 1.25; `tok:b` 40/50) - m 1.5rem (H3/card title 700, lh 1.5; `tok:b` 24/36) - base 1rem (body 400/500, lh **1.8**, ls 0.01em; `tok:b` 16/28.8) - s 0.875rem (Latin label 600 caps tan; `tok:b` 14 px 600) - xs 0.8125rem. CJK: headings ~0.75x of EN sizes, body lh 1.85, ls 0.04em. fr/de `hyphens:auto`.
- Mobile: H1 2.75rem, H2 1.875rem, statement 2.125rem.

## 9. Scroll effects (sp-scroll, unchanged classes)
| Effect | Class | Where | Source | Trigger / time / easing |
|---|---|---|---|---|
| Card rise, staggered | `sp-stagger` on the case-wall grid, `sp-reveal sp-reveal--up` on each card; same on service tiles, journal cards, About people cards | home 3, 5, 10; Cases, About, Journal | PRONI interview/culture cards, GSAP ScrollTrigger start "top bottom", 0.5 s | sp default (IO, 0.12 s step), translate ≤ 24 px |
| Count-up | `sp-reveal sp-count` on the 3 case-wall facts (4 / 36 / 7) | home 3 | PRONI numbers | 1.2 s easeOutCubic |
| Statement wipe | `sp-reveal sp-reveal--wipe` on the statement heading (block 4) | home 4, Fees intro | Branding Career scene statement, ~1 s | sp default |
| Marquee | `sp-marquee` | hero logo bar | PRONI notice bar re-read | 30 s linear |
Never on: hero content, forms, price list, legal text. Section heads may use `sp-reveal--up` (PRONI .32 s ease-out). Hover transitions `.4s cubic-bezier(0.25,1,0.5,1)` (Branding Career `tok:g`).

### Parallax (required)
1. **Home block 6 parallax band** (primary): Group `sp-parallax` full-bleed 100vw x 640 px (mobile 420 px), background = photo 09 `band-workshop.webp` as Cover background, **`--sp-par: 10%`** desktop, **`6%`** at ≤ 781 px. Foreground: white card (static, not in the moving layer) with an engineer's quote + name. Reference motion: PRONI ScrollTrigger scrub (ease none) on hero settle and drifting elements.
2. **Floating Ø96 disc over the case wall**: `.sp-parallax__layer` holding the disc inside the case-wall section (`sp-parallax`), `--sp-par: 12%` (mobile 8 %), = PRONI floating red disc drifting over the cards.
3. Hero photo window: `sp-parallax` on the photo figure, `--sp-par: 6%` (mobile 4 %); text/band outside the moving layer.
Reduced motion / `?sp-static` / editor: no movement. check-parallax.mjs must show ≥ 6 px difference.

## 10. Responsive rules
- 390 px first screen: no vertical text, no absolutely positioned labels over text; the two chips become a static row; no horizontal overflow (the viewport-cut card row becomes a single column with `overflow-x: clip`, no cut on mobile).
- Price list at ≥ 782 px: full container width (1120 px), two columns `1fr auto`, price column `white-space: nowrap; text-align: right`, never clipped at 800 or 1280. ≤ 781 px: each row stacks (item on top, price below left-aligned, hairline between rows). Any table (run-of-morning, fees) stacks on mobile.
- Case/team split blocks stack photo-first under 782 px.

## 11. Images (16) - STYLE
STYLE (one string, every image): `High-key bright documentary photograph, soft natural window light, airy white and pale grey interiors, modern international engineering workplace, diverse adults in casual work clothes, candid unposed moments, shallow depth of field, clean neutral palette with a small warm accent, 35mm lens, no text, no logos, no signage, no brand marks, no screens showing text`
| # | File | Subject / composition | Used on | Home |
|---|---|---|---|---|
| 01 | hero-breakfast.webp | hiring breakfast: candidate + two engineers at a long table by a large window, one laughing, coffee and pastries; 16:10, faces upper middle | Home hero | ✓ |
| 02 | case-robotics.webp | engineer beside a robot arm cell, waist-up portrait, looking off-camera; 4:5 | Home case 1, Cases, Case Halden header | ✓ |
| 03 | case-firmware.webp | embedded engineer at a bench with a small circuit board and probe; 4:5 | Home case 2, Cases | ✓ |
| 04 | case-civil.webp | civil engineer in hi-vis vest with a rolled drawing at a bright site office; 4:5 | Home case 3, Cases | ✓ |
| 05 | case-grid.webp | grid software engineer standing at a whiteboard of blank diagrams; 4:5 | Home case 4, Cases | ✓ |
| 06 | tile-interview.webp | interviewer with notebook and small recorder facing an engineer on a sofa; 4:5 | Home tile 1, Services | ✓ |
| 07 | tile-breakfast-table.webp | long table being set for a breakfast, overhead 3/4 angle; 4:5 | Home tile 2, Hiring breakfasts | ✓ |
| 08 | tile-proofs.webp | two people reviewing printed photo proofs spread on a table; 4:5 | Home tile 3, Services | ✓ |
| 09 | band-workshop.webp | wide bright workshop room, engineers around a table with blank sticky notes; 21:9, subject centred low | Home parallax band, Hiring breakfasts band | ✓ |
| 10 | team-studio.webp | the agency team of seven at a long studio table, mid-conversation; 3:2 | Home team, About | ✓ |
| 11 | founder-portrait.webp | founder portrait by a window, half body, calm smile; 4:5 | About | |
| 12 | studio-space.webp | the agency studio: plants, long table, white walls, open door; 3:2 | Contact | |
| 13 | case-halden-floor.webp | engineers and a candidate walking a factory floor tour; 3:2 | Case Halden | |
| 14 | post-photo-shoot.webp | photographer framing an engineer at a lab bench (behind the scenes); 4:5 | Post 1 featured, Home journal | ✓ |
| 15 | post-hands-board.webp | close-up of hands wiring a breadboard; 4:5 | Post 2 featured, Home journal | ✓ |
| 16 | post-site-tour.webp | small group of candidates in hard hats on a site tour; 4:5 | Post 3 featured, Home journal | ✓ |
Fees and Process use no photos (type pages). Each image ≤ 300 KB, ≤ 2000 px; no cut-outs; no repeats on the same page.

## 12. Forms (contract v1 - `steps/form-contract-v1` present)
- Copy pipeline/assets/forms/shippress-forms.php -> inc/, CSS + editor JS -> assets/, require in functions.php. Dynamic `shippress_form_slot`; no fake form, no backend.
- **Contact (/contact/)**: section "Send a brief" below the brief-call times and above the address; S3 block above it. `shippress_form_slot( kind=contact )` with fallback = the existing mailto button (`mailto:brief@saiyo-partners.example`, label key `contact_email`, class `wp-element-button`) buffered with `ob_start()`. CF7/WPForms form shown when available; expected fields (plugin form): Name*, Work email*, Company*, Number of engineers (select: <40, 40-120, 120-400, 400+), What is not working on your careers page* (textarea), Preferred call day (Tue/Thu radio), consent checkbox. No other booking page exists (Hiring breakfasts links to /contact/).
- **Newsletter (/newsletter/)**: standalone page, not an alias of the posts list: intro "Field notes - one email a month" 60 w, the slot `kind=newsletter`, `email=brief@saiyo-partners.example`, keys `forms_email`, `forms_subscribe`, `forms_mail_notice`, `forms_mail_subject`; 3 sample topics list. **Home block 10** and **footer** also carry the newsletter slot (email + submit). Without plugins: required email field + submit, native mailto POST, visible notice "Opens your email app. Send the request to subscribe; you are not subscribed yet." MailPoet / MC4WP preferred; CF7/WPForms only by explicit newsletter form id.
- Token map: `--sp-form-bg: #FFFFFF`, `--sp-form-text: #1A1A1A`, `--sp-form-border: #1D1D1F` 1 px, `--sp-form-radius: 16px` (inputs) / submit pill `50px` vermilion `#E23C2F` text white 700, hover `#C92F24`; focus ring `2px solid #E23C2F` offset 2 px; error `#B3261E` text + border, success `#1F6F43`; labels Albert 600 0.875rem. Dark ground (footer, charcoal): `--sp-form-bg: #2A2A2D`, text `#FFFFFF`, border `#FFFFFF66`, focus ring `#FF7A6E`, notice `#FFFFFFCC`. Applies to CF7, WPForms, MailPoet, MC4WP (Jetpack) class-scoped selectors only.
- i18n: all labels, button, fallback, subject and notice via semantic keys in inc/i18n/en.php, translated in all five languages (en, zh-TW, ja, fr, de), `L10N_SEMANTIC=1`. Forms never in the first screen and never `sp-reveal`.

## 13. Similarity table (target ~80 %)
| Dimension | Reference value | Saiyo value |
|---|---|---|
| Signal colour | PRONI red `#E41E1E`, small sharp accent | `#E23C2F`, accent + hero band (vivid row) |
| Grounds | white `#FFF` / grey `#F6F6F6` alternating | white / `#F4F4F2` alternating |
| Dark block | BC `#262626` ENTRY | `#1D1D1F` Brief block + logo bar |
| Label | tan `#9F7356` 14 px 600 caps | `#9A6A4F` 0.875rem 600 caps |
| Body type | 16 px / 1.8, 500 | 1rem / 1.8, 400-500 |
| Section title | 40 / 50 px 700 | 2.5rem / 1.25 700 |
| Card title | 24 / 36 px 700 | 1.5rem / 1.5 700 |
| Header | 80 px + 1 px hairline, red pill r50 | same |
| Cards | white r16, no shadow, photo right over pastel disc, row cut by viewport | same, disc `#F7D9D6`, cut 120 px |
| Culture tiles | 3 abutting 480 x ~560, bottom scrim, white arrow disc | 3 abutting 480 x 600, scrim to 78 % charcoal, Ø32 disc |
| Arrow disc | Ø32 red, white arrow | same |
| Notice bar | 80 px, chip, line, disc | 80 px charcoal logo row, chip, marquee, disc |
| Floating disc | Ø96 red, half off-screen, drifts | Ø96 `#E23C2F`, left -48 px, sp-parallax 12 % |
| Section edge | diagonal wedge rise ~120 px/1440 | same clip-path, 2 places |
| Slanted type | BC heavy slanted headline + sub-line | skewX(-10deg) on H1 line 2, CTA sub-line, kickers |
| Content column | 1120 px, text at 50 % | 1120 px, statement text column at 50 % |
| Card gap | 70 px column gap | 32 px grid gap + 64 px offset (2x2 wall) |
| Motion | reveal start "top bottom", .32/.5 s; scrub ease none; UI .15-.4s cubic-bezier(0.25,1,0.5,1) | sp-reveal--up + sp-stagger; parallax scrub; hover .4 s same curve |

## 14. Home acceptance checklist
- [ ] First screen shows all 6 KV rows; fingerprint split-photo-left/below-photo/logo-row; photo not full-bleed, no text over photo except chips.
- [ ] Vermilion band under the photo with 4.5rem H1; charcoal 80 px logo bar with marquee + Ø32 disc; vermilion header pill.
- [ ] Case wall directly after hero: 4 white r16 cards, photo flush right over pale disc, right column cut by viewport at 1440, floating Ø96 disc moving.
- [ ] Charcoal "Brief a project ↗" block in hero and as final CTA, skewed sub-line; no other CTA wording.
- [ ] ≥ 8 photo slots (planned 13), no repeat on the page, no text/logos in photos.
- [ ] Parallax band (09) moves ≥ 6 px desktop and mobile; reduced-motion static; no hero reveal; forms/fees not animated.
- [ ] Fees: 6 prices identical to section 1, full width ≥ 782 px, price nowrap right; stacked on 390 px.
- [ ] Facts (2016 / 38 / 7 weeks; 4 cases, 36 interviews, 7 breakfasts) identical everywhere.
- [ ] ≥ 450 English words, ≥ 3 narrative paragraphs; 390 px no overflow, no overlap; first-screen saturation ≤ 55 %.
- [ ] Newsletter slot in home block 10 and footer, not in the first screen; fonts identical in editor and front end.
