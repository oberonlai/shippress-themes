# Reference — Hama Marine (draft; product mapping column filled in stage 2)

Primary reference: https://www.snowpeak.co.jp/ (Snow Peak). Daylight and dusk photographs of hardware laid out for use; quiet white pages; flat tiles; no radius.
Screens: ref/snowpeak-first.png, ref/scroll-sp-900.png, scroll-sp-1800.png, scroll-sp-2700.png, scroll-sp-3600.png, scroll-sp-5400.png.
Tokens: brand/reference-tokens.md.

## Signature candidates
1. Three-pane flush hero: one large pane 60% plus two stacked panes 40%, a title lying across the lower seam, a six-dot pager with a hairline.
2. Docked cell bar at the foot of the first screen: two solid cells then hairline-divided text cells.
3. Mixed-size banner mosaic: wide, square and tall cards on a 16px gutter, label on the photo or on a pale grey card.
4. Dim photograph band carrying a row of circle medallions and one flat button.

## Product mapping (filled at spec, stage 1; see design-spec.md)
| Reference element | Ours |
|---|---|
| Three-pane flush hero: 60 % x 631 pane + two stacked 40 % panes, 0 gap, 0 radius | T1 product-grid hero: P01/P02 bench (cross-fade 3 s), P03 chart (sp-parallax 6 %), P04 counter scene; same 60/40 flush grid, 631 px at 1440 |
| ~110 px white caps title across the lower seam + small tagline | "DECK READY" Manrope 300 6.5rem caps ls .08em + tagline on a solid #5E7A74 panel docked bottom-left, crossing the seam by 96 px (hero_text on-solid-panel) |
| Six-dot pager on a 1 px hairline, lower right | 2 dots + 120 px hairline on pane C, synced to the cross-fade |
| Docked bar: oxblood + graphite solid cells 288 px, white hairline text cells, 63 px | T2 logo row 64 px: teal "Open a yard account" + graphite #3E3E3E "Visit the counter" (288 px each) + five fictional maker wordmarks with 1 px hairlines (hero_footer logo-row); slim version as section foot on 6 inner pages and above every footer |
| Banner mosaic: 632x341 wide, 308 squares, 632x631 tall with #F5F5F5 plate, 16 px gutter | T3 spec mosaic, home section 2 (rope / brass / yard / coatings) and Rope, Coatings, Hardware, Shop, Journal |
| Dim photograph band, five 72 px white circle medallions, flat #E6E6E6 320x52 button | Home section 5: P13 basin pontoon with sp-parallax 10 %, static 0.55 veil, medallions Rope / Coatings / Brass / Yard / Counter (own icons), "See counter services" button |
| NEWS: 300 px title column + dated rows with grey chip and 1 px rules | Home section 3 fact rows and section 8 Journal rows |
| Latin 40 px centred section title + 14 px grey subtitle | Manrope 2.5rem/400 centred + Figtree .8125rem #666 subtitle |
| fadeUp 30 px (2-3 s), scaleIn, slow scale | sp-stagger + sp-reveal--up (30 px, 1.6 s, cubic-bezier(.22,1,.36,1)), sp-reveal--zoom, sp-parallax |
| White / #F5F5F5 / #000 / #E6E6E6, radius 0, no shadows | #FFFFFF / #F5F5F5 / #0D0D0D / #E6E6E6, radius 0, no shadows; accent #5E7A74 replaces oxblood (plan palette) |
