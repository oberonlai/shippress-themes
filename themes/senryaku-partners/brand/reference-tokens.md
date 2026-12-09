# Reference tokens — https://www.rakuten.co.jp/ (measured 2026-12-10, 1440x900, Chrome headless, ja-JP)

Reference: https://www.rakuten.co.jp/ (commerce top page; saturated crimson brand, high contrast, one primary action). Screenshots in `ref/`.

## (a) Colour (computed, first screen 1440x900)
| Role | Hex | Where | First-screen area |
|---|---|---|---|
| Ground | #FFFFFF | page, header, cards | ~55% (incl. banner artwork white) |
| Brand crimson | #BF0000 | search button, login button, price figures, banner headline, sale tiles | ~8% flat + ~10% inside banner art |
| Ink / text | #333333 (body #666666) | headings, nav text | ~4% |
| Utility grey | #717171 (top bar, ~0.7 black scrim), #F7F7F7 panels | global utility nav | ~7% |
| Accent yellow | #FFF100 | sale ground, coupon tiles | below the fold ≈ 15% of the section |
Saturated (crimson + yellow) on first screen ≈ 20–25%. Contrast stays high: red on white, white on red, ink on white. Our translation: vermilion #E34234 / ink #14141A / white, tiny sun-yellow #FFD60A only as chip highlight.

## (b) Type
- Family: Meiryo / Hiragino Kaku Gothic ProN / sans-serif (gothic, i.e. sans). Body 12px / 400 / lh 1.1 on chrome, 14px on cards; section heads ~20px / 700 #333; price figures 20px / 700 crimson with a 12px unit suffix; banner display type heavy italic-slanted 80–100px, with a small ~24px "×" suffix. Letter-spacing normal; no uppercase except Latin logo.
- Ours: Instrument Sans display (700, tight -0.02em), Albert Sans body; CJK Noto Sans TC/JP.

## (c) Spacing
- Page container 1280px (x 80–1360): sidebar 248px + 40px gap + main 960px. Header stack: promo strip 60px, utility bar 42px, search row 74px, welcome row 64px, banner 300px tall full-bleed. Section blocks separated by 1px #DDD rule with ~40px padding; heading to row gap 24px; card gap 24px.

## (d) Radius, border, shadow
- Buttons radius 4px, 1px transparent border, no shadow. Search field square-left, crimson square button flush right (56 x 40). Cards: white panel radius 4–6px, 1px #E5E5E5, no shadow. Yellow section ground radius 8px (inset 40px). Round arrow discs: 32px white circle, 1px #CCC border, chevron, sit half outside the row's left/right edge.

## (e) Imagery — IMAGERY: photo
- Product photographs on white/transparent grounds, 1:1 thumbnails 136–156px, radius 0–4px; live-shopping portrait cards 0.56:1 (156x278) with a play disc; hero banner 1440x300 with two outer columns of product cut-outs (4 across each side) and a centred heavy headline block (three equal columns: product wall | headline | product wall). No illustration.
- Our photo direction: high-key, bright documentary photographs; category map wall, workshop table, sticky-note clusters, laptops with blank UI, hands pointing.

## (f) Decoration
- Section heading + right-aligned "see all" text link with chevron; underline rule 1px #DDD between blocks; red "ranking"/"coupon" chips 12px bold white on crimson, radius 2px; dotted 5px pager dots below the banner (active crimson); coupon tiles with dashed inner outline and star ornaments; fixed pill bottom-left with gradient ring ("ask AI").

## (g) Motion
- Hero slider and card rows are jQuery sliders (R.ui, no GSAP / Swiper): arrow discs + 10 dots, slide translate ~0.5s ease; icon transform 0.2s ease on hover; pill bottom-left is `position: fixed`; sidebar category list scrolls with page then yields. No reveal-on-scroll or parallax on the page.
