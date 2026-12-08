# Reference (draft, stage 1 research) — Yobikomi Partners
Main: https://www.cvent.com/en  ·  Secondary: https://www.sansan.com/
IMAGERY: photo (documentary event photography: conference booths, badge scans, device demos). Cvent's imagery is dim documentary event photography; Sansan's cards also carry candid photos (hero art is 3D illustration, used only for colour and the "scan a card" idea).

## Why these two
Cvent shows the industry we serve from the other side: the show floor as a pipeline source (ink ground, one vivid accent, logo band, framed stat wall, person cards with a proof line). Sansan adds the cobalt colour relationship, "success story" cards with three sector/goal/size chips, and the hands-and-card scan concept.

## Palette (relationships taken, hex ours)
| Role | Reference | Ours | Share |
|---|---|---|---|
| Ground (ink) | Cvent `#17201C` | `#0A1020` blue-ink | ~48 % |
| Accent (vivid) | Cvent `#01EF6C` flat; Sansan `#004E98` / `#1E9BE9` | cobalt `#1D4ED8` | ~18 % |
| Text on ink / light ground | Cvent white / ink | `#FFFFFF`, light-cobalt text `#9DB8FF` on ink | ~30 % |
| Tint | Sansan `#E6F4FD` | `#E8EEFF` | ~4 % |
First screen saturated share target ≤ 40 % (limit 55 %, vivid).

## Signature candidates (see stage-a.md for the final three)
1. Interlocking open L-frame stat wall (Cvent stat cells: 6 px accent rules on two edges each).
2. Case wall: white framed cards, photo 3:2, three outline chips sector / goal / size, metric first (Sansan success stories + Cvent person cards).
3. Tracked-caps tab row with 2 px accent underline over a framed wide photo card (Cvent "Discover the difference").
4. Logo band: 5 × 2 wordmarks 220 × 90 on ink (Cvent logo band) as the hero foot.

## Scroll effects found
Cvent: none (no reveal / parallax / counters). Sansan: 0.3 s ease hover colour/opacity; endless looping story carousel; vertical "SCROLL" cue. Details and tokens: reference-tokens.md. Screenshots: ref/.

## Our-side mapping (planned in design-spec.md; verify after build)
| Reference element | Our implementation |
|---|---|
| Cvent dim documentary hall footage hero | Three equal zero-gap documentary photo columns (booth crowd, badge scan, sensor demo) with per-column sp-parallax 6/10/8 % (spec §3, K1) |
| Cvent mono caps H1 + accent caret | Space Grotesk 500 caps H1 4.5rem below the photos, 6 px cobalt caret (K2) |
| Cvent solid accent + outline buttons | One cobalt "Request an account map" button + caps underline link (K4) |
| Cvent white logo band on ink | Hero foot logo row: 5 fictional vendor wordmarks 220x90 white on ink; marquee on mobile (K5) |
| Cvent stat cells, 6 px accent top+right | Open-L stat wall 2x2, 6 px cobalt top+right, sp-count (S1, home block 3; Work, Case, Services, Pricing, About, Account map) |
| Sansan success-story cards (solid blue chips) + Cvent person cards | Metric-first case wall: featured card + 3 cards, 1 px ink frame, 3:2 flush photo, 3 solid cobalt chips, caps arrow link (S2, home block 2; Work, Case, About) |
| Cvent "Discover the difference" tabs | Show-cycle tab panel: Before / On the stand / After, 2 px cobalt underline, framed photo with parallax (S3, home block 5; Case, Services, Show cycle) |
| Cvent closing accent CTA band | Full-bleed flat cobalt account-map request band (home block 6) |
| Sansan 0.3 s ease hover | 0.3 s ease hover on links, tabs, buttons |
| Palette ink / white / one vivid accent | #0A1020 / #FFFFFF / #1D4ED8, tint #E8EEFF, sky text #9DB8FF |
