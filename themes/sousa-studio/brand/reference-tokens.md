# Reference tokens (measured 2026-12-04, 1440x900, headless Chromium getComputedStyle)

Main: https://www.takram.com/ (design innovation firm, project tile wall). Secondary: https://goodpatch.com/ (design partner, vivid blue brand, huge two-tone headings).
Only values and descriptions are recorded; no assets, copy or logos are copied.

## (a) Colour
Takram: page white #FFFFFF, text #1A1A1A, tile ground near-black #141414 / #262828 (film/dark tiles), flat accent tiles cobalt #1746C0 and signal red #D3574B, pale sky #D5ECF5 tile. Accent area on first screen ~12% (one flat cobalt tile), the rest neutral and photographic.
Goodpatch: brand blue #096FC8 (flat bands, ~100% of first screen and the split band), page #F0F1F2, text #333333, white headline #FFFFFF, small pink-coral heart accent #F58A8A, pill labels white on blue. Second headline word in brand blue on pale ground.
Our mapping: deep night #0B0A14 (base ~55%), electric violet #6D28D9 (primary ~20%, flat tile and band), light violet #A78BFA (tints, links on dark), white #FFFFFF text, mist #C9C5DA muted text, coral #FF6B4A single point accent (<1%).

## (b) Type
Takram: theinhardt grotesque + JP gothic fallback. h1 64px / 400 / lh 64px (1.0) / ls -2.56px (-0.04em), sentence case. Tagline 24px/400. Body 16px, small text 13-14px. Caption inside tile 13px / 1.2, two lines (title, discipline), white on dim scrim, bottom-left.
Goodpatch: Google Sans Flex + ryo-gothic. Hero word ~150px / 700, tight tracking, white, spans full width. Section word "Featured Work" ~190px / 700 / lh .9, two lines, line 1 brand blue, line 2 #333. h2 38px/700/lh 47.5px. Label 13px / 700, 1.5 lh. Nav 15px / 500.
Our mapping: Hanken Grotesk display 700, ls -0.04em; Onest body 400/500.

## (c) Spacing
Takram: page gutter 24px; header 62px sticky, transparent, 24px padding; hero text block padding-top 96px; tile wall starts y=444, two columns 690px each with a 12px gap (x 24-714, 726-1416); small tiles 339x339 (pairs), large tile 690x~686; row gap 12px.
Goodpatch: gutter 24-32px, header 96px with hairline under it, section top padding ~330px before the huge word, filter rail 48px indent beside a tile grid at 540/1004px.

## (d) Radius / border / shadow
Takram: tile radius 4px, no border, no shadow, no hover lift. Goodpatch: pill buttons radius 999, white fill on blue; header hairline 1px rgba(255,255,255,.25); centre split hairline 1px at 50%; lens circle 436px with 3 concentric white rings (2px) in the seam.
Our mapping: tile radius 6px, card radius 20px (hero inset card), pills 999.

## (e) Imagery
IMAGERY: photo (Takram tiles are documentary photographs, product renders and UI screens in mixed ratios; Goodpatch case tiles are UI mockups on flat colour). Ours: low-key real photography (dashboards glowing on dark desks, hands, monitors, prototypes) and a few device-screen crops. Ratios on Takram: large 1:1, small 1:1, wide 2:1 (690x339) flat tile; neighbours stack flush in two columns, no overlap, no mask. Goodpatch hero is 3D-rendered soft shapes (not copied; we do not use it).

## (f) Decoration
Takram: none besides the flat graphic tile (cobalt with an arc cut-out). Goodpatch: pill chips 22px tall, white or tinted blue, 13px bold; vertical filter rail with a 4px blue dot beside the active item; 1px vertical hairline at 50% dropping from the split band; floating heart sticker.

## (g) Motion
Takram: tile root fades and rises with transition opacity+transform 0.5s cubic-bezier(0.6, 0, 0.2, 1.05), entering one by one as they reach the viewport; header fades out (opacity .2s) when scrolling down. Goodpatch: split band headings change from ghost (30% opacity blue-on-blue) to lit white as they pass, driven by scroll position; lens circle crossfades two photos at the seam.
