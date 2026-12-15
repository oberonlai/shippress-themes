# Reference — Eizo Studio (broadcast graphics studio for regional sports networks)
Primary reference: https://suumo.jp/ (bold property portal: one saturated green on white, illustrated panorama first screen, one big framed search card, stacked label-bar menus, mascot in every section corner).
Secondary: none (the plan names one reference; SUUMO is static, so scroll effects are taken from the theme-level sp-scroll set).

## What we borrow
1. The framed-card gateway: one thick-framed white card on the illustrated band holding the whole "where do I start" menu, next to a stack of green label bars each over white r5 buttons.
2. The illustrated first screen with a repeating mascot character and a seasonal swap.
3. Section heads with a 4px green left bar and a soft underline.
4. Palette relation: one saturated green + white + one sky/cyan; pale green panels between.

## Our mapping ("Built as" = planned in design-spec.md; verify after the build)
| Reference | Eizo Studio | Built as (product) |
|---|---|---|
| Illustrated hill-and-city panorama | Night control room (left) cut by a diagonal from a pitch-side camera scene (right) | Hero y 0-540: images 01 + 02 as two sp-parallax layers (6 % / 10 %) clipped at a 14.5 deg 18 px ticked emerald seam; "Eizo / Studio" split over the seam (spec S2, KV 1) |
| Framed search card | Framed "Season pack" card listing graphic packages as link buttons (no form fields) | Hero card "Start from your sport" 600 x 412, 4 px #0EBE74 frame, coverage map 03 + 6 sport buttons + 2 pale panels; reused on Packages, Fees, Contact, Match day (spec S1, KV 2) |
| Label-bar menu stack (rent / buy / build) | Label-bar stack (Score bug / Lower thirds / Open and sting / Stat boards) | 2 x 2 groups beside the hero card, #0A7A4B bars over white r5 pressed buttons; home block 5, Packages, Work filter, Fees group heads, Contact (spec S1, KV 3) |
| Mascot in section corners | A small emerald "bug" character peeking from section heads | Own inline-SVG bug (64 x 56) at the right end of every H2 notch head with a different prop, two at the hero scene ends with a 3 s blink (spec S3, KV 5) |
| Gold No.1 medal | Medal "Seasons on air" | Emerald scalloped medal 96 px "14 seasons on air" at hero top-left; Studio and Fees headers (KV 4) |
| Seasonal background swap | Season tint of the control room (pre-season / mid / playoffs) | Translated to the season count on the medal and the parallax drift of the panorama halves; no server-side swap (spec section 3) |
Screens: ref/suumo-first.png, ref/scroll-suumo-900.png, ref/scroll-suumo-1800.png, ref/scroll-suumo-2700.png. Tokens: reference-tokens.md.

Section heads (4 px bar + gradient underline) -> every H2 on home and all inner pages (spec S3). Pale panels -> home blocks 4 and 8. Two-band footer (sky band with link cards, then green band) -> night band with white link cards + deep-emerald band (spec block 12). Design spec: brand/design-spec.md.
