# Reference tokens — main reference https://www.jira.or.jp/ (measured with getComputedStyle at 1440×900, Dec 2026)

Secondary (concept + gate cards + text motion): https://www.joinpavilion.com/

## (a) Colour (main reference)
| Role | Hex | Share of first screen |
|---|---|---|
| Ground (page, pale blue-grey) | #F2F6FA | ~28% |
| Surface (white header, cards) | #FFFFFF | ~22% |
| Deep navy (label tabs, join cell, headings) | #043357 | ~6% |
| Photo (blue skyline, desaturated) | #5B7FA0 family | ~38% |
| Pattern blue-grey band | #B4C3D0 | ~4% |
| Accent coral (login cell, NEW chip) | #E65848 | <1% |
| Accent sky (pill buttons) | #579CD1 | ~1% |
| Body text | #586266 (links/secondary #6C7578) | — |
Saturated share (S>0.5, V>0.3) of the first screen: JIRA 18.4%, Pavilion 26.7% (indigo + magenta). Ours is capped at min(30%, reference) → target ≤ 15%.

## (b) Type
Body M PLUS 1p 16px / 28px, weight 400, letter-spacing 0.8px (0.05em). Tab label (h2) 15px / 500, padding 10px 20px, white on navy. Card title (h3) 18px / 500 / 27px. Header utility 12px. No display scale on the reference (flat, small). Pavilion: Poppins 700 h1 73.6px / 1.0, h2 60px / 1.1 600, buttons 18px 600, +0.02em.
## (c) Spacing
Header 72px + 50px nav row = 122px. Container 1200px (x 120–1320), card padding 24px, section gap ~48px. Pavilion container 1340, section padding ~120px.
## (d) Radius, border, shadow
Radius 0 on tabs, cards and utility cells; pills 999px (sky + outline); 1px #B4C3D0 hairlines; dashed 1px divider between news rows; no shadow on cards (flat). Pavilion cards: 1px light border, radius ~10px, soft shadow.
## (e) Imagery — IMAGERY: photo
Documentary photography, blue-toned city skyline (3:1 band, 1440×370, no radius), medallion seal circle (312px) over the left third, statement text right. Pavilion: dark, high-contrast portrait of an operator at a screen wall (full-bleed). Ours: high-key, bright, desaturated slate.
## (f) Decoration
Navy label tab with a red diagonal corner notch (left edge) sitting on the white panel; pale graph-paper/pie-chart watermark pattern on #B4C3D0 at ~20% behind the white sheets; coral NEW chip 40×20; three dots pager; grey square MENU cell 72×72. Pavilion: giant outline brand mark cropped at the band's right edge (1px indigo line); 5 audience cards with 46px line icons.
## (g) Motion
JIRA: page fade-in 0.8s ease-in on load; hover `transition: all 1s ease-out` on cards; jQuery slideDown for menu. No scroll effects. Pavilion: logo marquee (continuous), rolling-word headline (3 phrases roll vertically with white-to-transparent fade masks), section fade/rise on scroll.
