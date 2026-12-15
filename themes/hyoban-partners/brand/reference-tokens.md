# Reference tokens - Hot Pepper Gourmet (https://www.hotpepper.jp/), measured 2026-12-15 with getComputedStyle at 1440x900 (screens in ref/)
Secondary: Jalan (https://www.jalan.net/), static screens only. Only values and descriptions are recorded; no assets, text or logos copied.

## (a) Colour
| role | hex | area (first screen / page) |
| brand red (top bar, section poles, logo) | #E73820 | 6px top bar full width; 4px poles; ~2% of first screen |
| deep red (links on promo, badges) | #D0111B | <1% |
| ink text | #333333 (body), #35363F (section title) | text |
| white page | #FFFFFF | ~60% of first screen |
| grey strip / frame | #EFEFEF (title strip), #CCCCCC (hairline) | ~12% |
| link blue | #1470CC | text links |
| cream KV ground | #F9EFE7 (not adopted: we avoid cream) | KV strip |
| disabled grey | #BCBFC2 | search button |
Saturated-pixel share of first screens (S>0.5, V>0.35): Hot Pepper Gourmet 5.5%, Hot Pepper Beauty 1.2%, Jalan 11% (promo banners). The reference keeps red as a sharp small accent on white; our vivid brief enlarges the red into a solid panel (target ~40% first screen, limit 55%).

## (b) Type
Family: system Japanese sans stack (Meiryo / Hiragino Kaku Gothic) -> we use Hanken Grotesk + Public Sans, CJK Noto Sans TC/JP.
Body 11-13px / 400, lh ~1.5; section title 16px / 700 / lh 1.1 (grey strip) or 24px / 700; page H1 13px / 700 (SEO line); list titles 11px / 700 link blue; nav 14px / 700. Letter-spacing normal. Promo numerals on Jalan: huge 700-900 numeral with a small unit and a small prefix ("up to").

## (c) Spacing
Fixed container 950px centred; KV strip padding-bottom 35px; area bar margin-top 35px; search block padding-top 35px; two-column articles (left ~465, right ~465, gap ~20); article body padding 0 3px 3px; inner sheet padding 10px.

## (d) Radius, borders, shadow
KV photo window radius ~12px with 40px side margins; area bar radius 5px white with soft shadow (0 2px 8px rgba(0,0,0,.2)), docked at top:-30px over the photo's bottom edge; article sheets radius 4px inside a 3px grey frame; buttons radius 2px; 1px #CCC hairlines.

## (e) Imagery - IMAGERY: photo
Documentary food photography shot from above: a wooden table, hands reaching, plates and glasses, soft daylight, warm natural colour, no cut-outs. KV window about 1360x300 (4.5:1) radius 12, spanning nearly full width; list thumbnails 70x70 square radius 0 with 1px frame; promo banners are illustrated/graphic (secondary only). Photos sit at the left of list rows (70px) with text at the right.

## (f) Decoration
Red 6px page-top bar; 4px red pole before every section title on a #EFEFEF strip; red magnifier glyph by "quick search"; chevron dot links; crown-and-numeral rank labels on Beauty (gold crown glyph + large numeral 1/2/3, three tiles of descending photo size); region tab row inside the docked white bar with a 1px vertical divider after the label cell; round-corner "back to top" grey square bottom right (60x85).

## (g) Motion
KV: 3-4 photos stacked, each runs `changeStrokeKv` 15s infinite, delays 0s/5s/10s(/15s): opacity 0 -> 1 with scale(1.1) -> scale(1) over the first 20% (3s), hold to 30%, fade out by 40%, ease. First load `fadein` 2s ease on KV text. Hover transitions 300ms; one `all 0.5s linear`. Scroll: none (jQuery 1.10 only, no scroll listeners seen). Secondary (Jalan): no scroll-driven effects found either; promo tiles are static.
