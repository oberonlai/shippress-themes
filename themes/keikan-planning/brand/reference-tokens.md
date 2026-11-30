# Reference tokens: Nikken Sekkei (https://www.nikken.co.jp/en/), measured 1440x900, 2026-12-01
Only values and descriptions. No assets, text or logos copied.

## (a) Colour
| Role | Hex | Share of first screen |
|---|---|---|
| Ink / text | #111111 | ~1% (header, caps) |
| Base | #FFFFFF header + #F5F5F5 pale ground (--color-bg-base) | header 8%, strip 10% |
| Photo (slate, dimmed under veil) | #606060 / #404040 family | ~80% |
| Sub text / hairline | #777777, rgba(0,0,0,.13), rgba(0,0,0,.08) | <1% |
| Accent | #62B0E2 sky (links, pager dot, chip, feature card, round chevrons, back-to-top disc) | 0.2% of first screen; ~9% on the TOPICS band |
Saturated share of first screen (S>0.45, V>0.35): 0.2%. Our target: <= 8%.

## (b) Type
- Display / headings / nav: Futura PT (geometric sans), H2 48px/57.6px, weight 400, letter-spacing 1.92px (0.04em), caps words. Nav 16-18px caps, ls ~0.08em, weight 400-500.
- Body: Minion Pro Display (serif) 10px base, news titles 15-16px / 25px lh. Tiny caps labels 11-12px ls 0.1em with a trailing 24px accent hairline.
- Our swap: Instrument Sans (display+UI) + Public Sans (body), both sans per font_direction.

## (c) Spacing
- Container 1224px (x 108-1332), 1440 viewport. Header 70px white. Hero 720px tall, full-bleed.
- Section padding ~110px top/bottom. Section title row: H2 left, outline-circle chevron link right on one baseline.
- News strip: 3 equal columns ~408px, vertical hairlines between, cells padded ~28px.

## (d) Radius / border / shadow
- Radius 0 on photos and cards; chips are pills (r 999). Hairline borders 1px rgba(0,0,0,.13). Round 40px outline chevron buttons (1px accent border). No shadows except the modal.

## (e) Imagery: IMAGERY = photo
- Documentary and project photography, desaturated slate under a dark veil in the hero; 3:2 case photos 353x220 (1.6:1) peeking at both sides, 4px gap; portrait interview stills; occasional flat illustration card (not the main imagery).
- Hero slide: full-bleed 1440x720, veil rgba(30,40,50,.35), caption bottom-left in a 120px inset: title 30px light, place line, round chevron + "READ DETAILS" caps.
- Overlap/offset: none on photos; the framed hero is inset 40px at both sides with the neighbour slide visible 20px at each edge in the project slider.

## (f) Decoration
- 24px accent hairline after category labels; "|" 1px vertical divider between category and date; tall flat accent card with white pill chip; round 64px half-disc back-to-top fixed bottom-right (accent, 55% opacity); pager: 6 small dots + pause bars + arrows; cookie bar docked bottom.

## (g) Motion
- Hero: Splide, slide type, video autoplay 15 s, no autoplay for stills, pagination dots, centre focus, progress bar. Initial photo resolves from a veiled state.
- Header: throttled scroll listener (150 ms) toggles is-scroll-down (hides) / is-scroll-up (shows) when scrollY > 100.
- Opacity/visibility transitions 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); hover opacity .2s; transforms .3s ease-out.
- Carousels: Splide loop, gap 20, perMove 1, flick 0.2 page.
