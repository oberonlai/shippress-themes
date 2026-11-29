# Reference
Main reference: https://www.tokyustay.co.jp/ (quiet long-stay rooms, direct booking path). Screens: ref/tokyu-first.png, ref/tokyu-full.png, ref/scroll-tokyu-lower.png. Tokens: reference-tokens.md.
IMAGERY: photo (low-key for our theme).
Signature candidates: (1) two-tier header with a solid slate "Book a block" cell docked top-right and a hairline pipe-separated sub-nav; (2) small r15 notice card docked on the photo top-left; (3) slow 1 s cross-fade room slider.
Product mapping (stage 1 spec, design-spec.md):
| Reference element | Kumori Layover counterpart | Where |
|---|---|---|
| Two-tier header, hairline pipe sub-nav, 1 px blue rule (RT(f)) | T1: 80 + 58 px header, pipe-separated single menu, 1 px #055F8C rule; sub-nav tucks via CSS scroll-driven animation | every page; pipe row repeated as in-page index on Crews, Rooms, Crew Rates, Facilities, FAQ |
| Solid blue reserve cell top-right (RT(f)) | Solid #055F8C "Book a block" cell 188x80 flush top-right; same cell shape as the booking-bar button and close-band button | header on every page; home hero bar, home close |
| r15 notice card docked top-left on the hero photo (RT(d), RT(e)) | T2: white r15 card with shadow and #F1C71D dot, "Diversion tonight? Rooms in 40 minutes." | home hero + shuttle band; compact card on Rooms, Book a Block, Crew Rates, Getting Here, Night Desk |
| Slick fade slider 1000 ms autoplay, 3:2 room sliders (RT(e), RT(g)) | T3: CSS-only 1 s cross-fade (hero 3 slides, room slider 3:2 with dots) | home hero + "Ready in the room"; About, Rooms, Facilities, Getting Here |
| Bright full-bleed room photo, "ready room, book direct" story | Low-key night-desk photo (key wallet handed across the desk, crew trolley behind) in the plan's diagonal split, headline across the seam, booking bar at the foot | home first screen |
| Colours #055f8c / #006595 / #f2f2f2 / #d8d8d8 / #4c4948 / #edf4f7 / #f1c71d (RT(a)) | Used as is; slate #3E4656 (row) for the large diagonal panel, so the blue keeps its ~5 % share and the first screen stays under 15 % saturated | all pages |
| Container 960 / copy 668, radius 15 / 20 / 0, 1 px #d8d8d8 rules, shadow only on the notice card (RT(c), RT(d)) | Same values | all pages |
