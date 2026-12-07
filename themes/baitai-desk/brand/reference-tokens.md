# Reference tokens (measured with getComputedStyle, 1440 x 900, 2026-12-07)
Main: https://corp.rakuten.co.jp/ (corporate home). Secondary: https://ads.spotify.com/ (advertiser landing). Values only; no assets, copy or logos reused.

## (a) Colour
Rakuten home (page area by background, first 3600 px): white #FFFFFF ~48%, pale grey #F6F6F6 ~47%, charcoal #313036 ~1.5%, brand red #BF0000 ~1.5%; text #000. Red appears as a logo, one flat text tile in the mosaic and outline-pill text. First screen: white header + full-bleed photograph, saturated colour only in the promo strip (hot pink bar, top 50 px).
Spotify Advertising: ground #111111 ~65%, #222222 ~21%, white text, ad-unit cards in flat saturated fills (blue #59A0F6, coral, lime #95C90D, amber #FFC862, violet #9696FF); white pill buttons.
Our mapping: ground charcoal #17171A (main, ~55%), vermilion #E23B2F (primary accent, ~25% of first screen), white #FFFFFF (text + pale panels, ~15%), deep red #BF0000 (hover/pressed), mid charcoal #313036 (panel), pale grey #F6F6F6 (light bands), point colour amber #FFC862 used only for slot numerals (<2%).

## (b) Type
Rakuten: RakutenSansJP2 / Noto Sans. H2 22px/30.8px 600, ls .44px; band H2 30px/36px 600, ls .6px; h3 card title 18px/25.2px 600; body 16px, ls .48px (0.03em); nav 18px/18px 300; news title 14px/19.6px 400. Sentence case; Latin brand name in title case.
Spotify: SpotifyMixText. H1 64px/70.4px 400+800 mix, ls -3.84px (-0.06em); lede 20px/32px 500; nav 16-20px 700.
Ours: Schibsted Grotesk (display, 800 mixed with 400 inside one headline, tight -0.04em) + Onest (body 16/1.7, ls .01em). CJK fallback Noto Sans TC / Noto Sans JP.

## (c) Spacing
Rakuten: container 1096 px (x 172-1268), header 130 px two-tier (promo strip 50 + logo/nav 130), full-bleed hero 1440 x 605, 40 px band title area, mosaic module 360 px (tiles 360 / 720 / 2x2 = 720), no gaps between tiles. Section pad ~90 px.
Spotify: page gutter 64 px, hero text col 640 px at x 64, device grid x 848-1376 (528 px), card 193 x 315 / 160 x 327, gap 12 px, hero text block vertically centred in 790 px.

## (d) Radius, border, shadow
Rakuten: radius 0 on tiles, circle (50%) disc 432 px, outline pill 164 x 52 r 26 with 1px line; 1px hairline #CCC under section titles; no shadows. Spotify: card r 10, pills r 999 (white solid), no shadow.

## (e) Imagery
IMAGERY = photo. Rakuten: documentary people photos, 2:1 landscape tiles (720 x 480), 1:1 small tiles (360 x 240 is 3:2), full-bleed landscape sunrise hero 2.38:1. Photo tile + flat text tile abut; swapped sides per row; small white triangle notch (24 x 12) at the bottom centre of the caption edge pointing into the photo. Circle-masked photo with dark scrim and centred label. Spotify: portrait ad-unit mock-ups 0.6:1 r10 holding a photo/illustration, in three staggered columns clipped by the viewport edge.
Ours: real photography with film grain (35 mm stock look, grain visible, warm-neutral colour, slight halation), 3:2 and 4:5 tiles, no illustration.

## (f) Decoration
Rakuten: 1px hairline under H2 (width of column), tag row "icon / date" micro-label 12px, outline pill with chevron, white round "back to top" button 40 px outline r 50% at bottom-right, header collapse. Spotify: white round play/pause glyph discs, "Learn more" pills inside cards.

## (g) Motion
Rakuten: header two-tier collapses to one 84 px row after ~140 px scroll; hover transitions 0.2-0.5 s ease; hero is a slow video loop. No scroll reveal. Spotify: fade-in/activate animation on device cards when entering, transitions 0.28 s cubic-bezier(.4,0,.2,1), 0.3 s ease-in-out.
