# Reference tokens — and-dsgn.com (primary), 3create.jp (secondary)
Measured 2026-12-03 with a headless Chromium at 1440x900 (getComputedStyle). Values and descriptions only; no assets, copy or logos reused.

## IMAGERY: photo
Primary imagery of the reference is documentary and print photography of finished identity work: posters, flyers, packaging, logo boards, site mockups, each shown as a flat rectangle on white. Style description for ours: high-key, soft daylight on a white table, matte paper, no gloss, slight overhead angle, colour chips and pencil sketches in frame, no people in the hero.

## (a) Colour
| Role | Reference | Area (first screen) | Ours |
|---|---|---|---|
| Ground | #FFFFFF page, #000000 brand band and footer | 54% pure white | #FFFFFF + cool paper #F3F4F5 |
| Text | #000000 | ~3% | ink #1B1F23 |
| Support | work thumbnails carry their own client colours | 5.3% saturated | slate #4E5964 (primary), #8C969F (muted) |
| Accent | per-client colour pairs on the case title (#018273 + #F6544B, #FF9900 + #000000, #FFF3A3 + #0E2805, #A4442C + #6E6849) | <1% | four tiny chip pairs only, never a field |
First-screen saturated share: and-dsgn 5.3%, 3create 0.0%. Ours target <= 6% (min(30%, reference)).

## (b) Type
- and-dsgn body: Morisawa Kobrina Gothic W3, 20px / 40px (2.0), letter-spacing 1px; headings W6 30px / 60px; description lines 24px / 52.8px, ls 1.2px, weight 600. Latin display: "Youth Trial" geometric sans, 64px / 64px, weight 500, lowercase, used for client names (case card titles). Nav on black: ~40px lowercase geometric sans, stacked right-aligned, 46px pitch.
- 3create: H1 wordmark 333px weight 700; section H2 44-46px weight 300; card titles 31.7px weight 400; body Noto Sans JP.
- Ours: Newsreader (display, lowercase italic for client names, light 300 for statements) + Instrument Sans (UI, tags 12-13px caps, ls 0.12em); body 17px / 1.75.

## (c) Spacing
Section padding-top 240px; container full-bleed with 28px right gutter; ghost ticker stage 260px tall; footer 900px (one screen). 3create: container 1296px (x72-1368), sections ~176px. Ours: 160-200px section padding, container 1240px.

## (d) Radius, border, shadow
Radius 0 everywhere on works; buttons are square black-on-white "contact" chip (65x20, radius 0); no shadows on content; only the 3create news toast has radius 16 + soft 0 8px 24px rgba(0,0,0,.1).

## (e) Image presentation
- Hero: ~14 work images, mixed ratios (portrait flyers 0.7, landscape 1.6, square 1.0), whole field rotated about -20deg to the right, rows drifting in opposite directions, white gap 48-128px (clamp(3rem, 2.08*grid, 8rem)), items sized 60% of cell.
- Work feed: images flat, no frame, native ratio, overlapped by lowercase 64px client name in white.
- Ours: 7-9 printed boards (4:5, 3:2, 1:1, A-series 0.707) in two counter-drifting lanes, each paper-white with 1px #E3E6E8 edge and a 12px colour chip strip.

## (f) Decoration
Two tiny colour dots (11px, radius 50%) above each case title, bouncing on a 4s ease-in-out-sine loop; giant ghost word "& brand" #1A1A1A on #000 (7% lift) ~260px tall running as a ticker; "and" / katakana mini wordmarks pinned left and right of the ticker stage at 1.2rem lift.
Ours: ghost word in Newsreader italic #E9ECEE on #FFFFFF (or #3B444C on slate band), colour dot pairs 10px, hairline 1px #D5DADE.

## (g) Motion (see stage-a.md table)
- Hero field: continuous marquee 40s linear, items also flip/rotate in 800ms (32 samples, 1.4 overshoot) on a timer.
- Ghost ticker: 32-44s linear infinite, opacity follows scroll between 0.05-0.1 (min) and 1.
- Description lines: scroll-linked progress, smoothstep 3t^2-2t^3, start 0.82 / end 0.66 of viewport height, one line at a time.
- Case title: "particles" text reveal on scroll in the client's two colours; dot bounce 4s.
- Easing tokens: cubic-bezier(.86,0,.07,1) page; linear tickers; ease-in-out-sine dots.
