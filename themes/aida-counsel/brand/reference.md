# Reference (final counterpart column filled from design-spec.md)
Reference: https://www.details.co.jp/
Secondary: https://ekkyoinc.jp/
IMAGERY: photo (low-key, grained, desaturated).

## Why these
Primary is a brand-strategy firm that sells judgement, not product: near-black quiet ground, huge light humanist caps, hairline-ruled bands, low-key photographs with docked caption cards. Closest tone to "a negotiation coach for in-house counsel" (private, serious, argued). Secondary borrows only the bare-caption case library (photo tile with title + client line underneath, uneven widths).

## Hero concept
Reference first screen: a black field of drifting film grain slowly resolving into a dark mineral texture, with a three-line stacked caps statement lying on it ("… IS A BRAND FIRM", small connector words), then the "Projects" ruled band and big low-key photo panels. Story: details measured and made visible. Motion: grain resolves, letters rise out of a mask.
Our transformation: left half is a low-key photograph of a redlined contract under one lamp (grain, deep mauve-black shadows); right half is the stacked caps statement with small connector words and a 3-stop timeline (Mandate — Table — Close) on a 1px line at the foot. Motion: lines rise out of a mask; photo drifts slowly (parallax).

| # | reference element | our counterpart | final counterpart (built, see design-spec.md) |
|---|---|---|---|
| 1 | grain/noise black field | low-key contract photo with film grain, left 52% | Hero img-01 (marked contract under one lamp), x 18-750 inset 18, square corners, sp-parallax 8% (mobile 5%); KV #1 |
| 2 | stacked mixed-scale caps headline | 4-line Fraunces light caps, connector words small | T1: "ENTER the / ROOM with a / MANDATE, / not a REDLINE", Fraunces 300 caps 5rem, connectors 0.45em same baseline; also H5 statement and every inner page head |
| 3 | 1px hairline bands with big word + tiny right label | section heads | T2 `ac/band-head`: 137px band, full-width 1px #4A3F48 rules, 4.5rem light word at x 80, label right; home Problem / Method / Casebook / Engagements + all inner sections; hero foot = Mandate / Table / Close timeline on a 1px line |
| 4 | tiny right-aligned category stack | right-aligned list of five prep-call topics | 11px 5-line stack (15px pitch) in every T2 intro row (e.g. Supply agreements / SaaS renewals / Licensing / Settlements / Joint ventures) |
| 5 | docked caption card | supporting only: "case note" card in proof | 290px #1A1619 r4 card docked bottom-right: hero case card, H4a 2:1 panel (img-09), H5 founder portrait, Casebook and Prep call heads |
| 6 | secondary: uneven tile grid + caption below | proof tiles | T3: tiles 525 / 246 / 525, r14, caption below (title + client line + long arrow); home H4b, Casebook, Engagements, About, Notes archive |
| 7 | "Contact [+]" header, centred spaced nav | split nav | 70px header + hairline, centred caps nav ls .2em, "Book a prep call [+]" right |
| 8 | lines rise out of a mask, cards fade + rise | scroll motion | sp-reveal--mask on band words / statement (1.2s expo), sp-reveal--up + sp-stagger on rows and tiles; hero lines rise 28px on load (theme CSS, not sp-reveal) |

## Palette (ours, from reference relationships)
ground #1F1A1E (62%), panel #2B242A (12%), mauve brand #6B5B68 (hairlines, bands, 14%), text #D8D0D5, accent brass #B59F7C (timeline dot, 2%). Ref ratio: dark ground ~62%, grey text, one muted alert.

## Signature candidates
T1 Mixed-scale stacked caps (small connector words on the same line) beside the photo.
T2 Full-width hairline band head: big light word left + tiny right-aligned label + stacked topic list.
T3 Casebook tiles: uneven-width photo tiles with bare caption beneath (title + client line + arrow).
