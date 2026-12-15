# Reference (counterpart column filled from design-spec.md)
Reference: https://huftonandcrow.com/ (architectural photography studio; one framed plate, hairline foot rule with wordmark and "Open Menu").
Secondary: https://iwanbaan.com/ (grey utility bar, large plate with caption centred beneath, nav in a serif).
Screens: ref/hc-first.png, ref/hc-menu.png, ref/ib-first.png, ref/scroll-ib-900.png, ref/scroll-ib-2700.png (home is a single-screen gallery; scroll shots show the same state).
Palette relation: white mat, black/grey text, grey #ABAAA6 hairline; the photograph is the only colour. Ours (design-spec §6): ink #3A3532 on warm paper #F3F1EE, white #FFFFFF mat, hairline #ABAAA6 (exact), accent #1E8ECA (H+C #219EDF −5% L, <1%). The stage-A rust accent was replaced to stay on the reference hex.
Signature candidates: T1 print mat + commission timeline hairline; T2 hairline menu toggle ("Index +"); T3 centred caption line under plate (title - place - year - plate no.) with grain.
| Reference element | Our counterpart |
|---|---|
| Mat-framed plate | Home hero right column: film-grain concrete stair (P1) 4:5 on a 28px white #FFFFFF mat over paper #F3F1EE, 1px rebate, radius 0; crossfades every 6s to P2 timber hall and P3 brick housing (1.2s). Same mat on every inner-page plate; 50px mat on the parallax band (P8). |
| Hairline foot with wordmark | 1px #ABAAA6 rule under the hero from x=250 to 1390, caps label `COMMISSIONS 2014—2026` at x=50, carrying 6 year ticks (2014–2026) naming commissioned buildings; active tick follows the plate. Repeated as tick hairlines on About, Work, Process and case stories. |
| Open Menu toggle | `Index +` 12px/700 text toggle (core/details) at the right end of the hero rule, opens a one-line commission index; also on Work, Journal and case story heads. Header itself is a split nav (menu left, caps wordmark centre, Enquire right). |
| Caption under plate | Centred one-line caption 18px under every plate: `Building — Place — Year — plate 01/03`, Karla 13px #5A5450, swaps with the hero crossfade. |
| Thin chevrons on frame edges | 1px white chevrons 18×36 at plate mid-height, fade in on hover 0.4s, step the hero plates (desktop only). |
| Slow plate change (motion) | Hero crossfade (plates.js, not a scroll listener) + sp-parallax 10%/6% drift of P8 inside its fixed mat on the home #plate band; sp-reveal--up 18px + sp-stagger on story/day; sp-count on 38/21/9/12. |
