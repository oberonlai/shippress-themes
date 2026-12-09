# Reference (Built counterpart filled from design-spec.md, stage 1 spec)

Main reference: https://rckt.jp/ (marketing company, flat-colour tilted paper composition; sunflower + night navy on pale grey). Screens: `ref/rckt-first.png`, `ref/scroll-rckt-900.png`, `-1800`, `-2700`, `-3600`. Tokens: `reference-tokens.md`.

IMAGERY: illustration — flat vector scenes, thin ink outlines, navy / sunflower / white fills, no gradients.

| Borrowed technique | Reference spot | Our counterpart | Where | Built counterpart (design-spec.md) |
|---|---|---|---|---|
| T1 Punched-eyelet paper slabs, rotated, with an offset outline sheet behind | Media / Promotion / DX slabs (`ref/scroll-rckt-900.png`, `-1800`) | The letter-cycle slabs (Welcome, First month, Win-back) | home method block + 4 inner pages | §1 T1: home H3 `#cycle` slabs A navy +3° / B white −3° / C sunflower +2°, 1000×520, r0, 26 px eyelet, 1 px outline duplicate 12–18 px, img-03/04/05; H8 navy audit slab; inner: About, Method, Cases, Fees, Letter audit, The Second Letter |
| T2 Rotated cursive ghost word riding a slab edge | "Re:mind", "Retail Digital Transformation" (`ref/rckt-first.png`) | "and then?" / "day 30" in sunflower italic | home hero, proof band, inner heads | §1 T2: Albert Sans 200 italic 4.5–6rem, −14…−20°, aria-hidden, Latin in all locales; home "and then?" (hero sunflower slab), "unread" (H2), "day 30" (H4); inner heads on 9 pages; hidden < 782 |
| T3 Outline sheets: tilted address sheet on a slanted footer slab, tab-topped outline frames | footer + UseCase (`ref/scroll-rckt-3600.png`) | footer slab + case frames | footer on every page, cases | §1 T3: footer on every page (sunflower slab, 64 px slant, outline address sheet −14°); raised-thumbnail outline frames on home H4, Cases, People, Notes archive |
| Support: ruled memo card with eyelet; dashed news ledger; navy "ask us" tag with curl arrow | first screen, News | hero card; notes ledger; "Start here" tag | home | §2–§3: hero memo card (h1 on ruled lines, circle + wave strokes), H4 editor's note; H6 fee ledger + H7 Notes ledger (dashed 4/3, 90 px rows); fixed "Start here" tag ≥ 1024 → /audit/ |
| Key visual (first screen) | memo on desk among navy/sunflower slabs, ghost word, ask-us tag | editor's desk after the welcome: memo h1 + inset illustration sheet (img-01) + letter-cycle timeline | home H1 | §2 KV checklist #1–#6; hero fingerprint inset-card/beside-photo/timeline; `sp-parallax` 6 % on the inset |
| Motion | appear once 0.5 s `cubic-bezier(.4,.4,0,1)`, hover 0.3 s | reveal-up, slab settle, parallax, count | home + inner | §9: `sp-reveal--up` 24 px 0.5 s same easing; parallax hero 6 % + band 10 %; `sp-count` timeline |

Colours: ground #F0F0F0, ink #010223, sunflower #F5BD1F, white #FFFFFF (ours, design-spec §6: ground #F0F0F0, sunflower #F5BD1F unchanged — plan #E6A100 only for hover/strokes, ink #0B0D2B = #010223 +3.6 % L, white #FFFFFF, text #333333).
