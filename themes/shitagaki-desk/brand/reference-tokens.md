# Reference tokens — kicets.com (measured with getComputedStyle, 1440x900, 2026-12-13)

Only values and descriptions. No assets, copy or logos are reused.

## (a) Colour
| Role | Hex | Area |
|---|---|---|
| Ground (columns, body) | #FFFFFF | ~62% of first scrolled state |
| Ink (text, header button, rules) | #111315 | ~3% |
| Grey (secondary text, meta) | #868A8E | ~2% |
| Hairline | #E8EAEC (1px) | <1% |
| Photograph (fixed right pane, full-bleed on cover) | sky blue / pine green / dusty ground | cover 100%, later ~32% |
| Mascot / cards accent (lime green, illustration) | saturated | ~6% — NOT adopted |
First-screen saturated share: cover is a documentary photo with a pale blue sky (<15% saturated).

## (b) Type
- Latin: "PP Mori" (grotesque) 11–18px, weight 350–400, tracking 0.04em; CJK: Noto Sans JP Variable 350–500.
- Greeting 24px/36px, 500, +0.04em; sub lead 16px/24px grey; body 12px/20.4px grey, +0.04em.
- Link row label 12px (Latin) + 11px (CJK) + 1px rule + bracketed arrow `[→]`.
- Card title 18px/27px 400; meta 11px/16.5px grey.
- Giant wordmark (SVG paths) ≈ 30% of viewport width at bottom-left of the cover.
- No uppercase, no italics.

## (c) Spacing
- Left column 398px wide, padding 120px top / 40px sides, 1px right border #E8EAEC.
- Centre column 647px, cards 567px wide with 40px side padding, 60–80px between cards.
- Right fixed photo pane 467px (≈32%), full height.
- Header 72px high, sits over the photo pane.

## (d) Corners, borders, shadow
- Radius 0 on cards and photos; 4px on the header Menu button and the language segment. Border: only 1px hairlines. No shadows.

## (e) Imagery — IMAGERY: photo
- Cover photo 16:9 (1920x1080) low-key documentary daylight still of a neighbourhood pocket park, shot slightly dim; fixed behind everything; it narrows into a right pane (467px x full height, crop to portrait) when columns slide in.
- Work cards: 567x~567 (≈1:1) screen/plate image on a grid-paper ground, no radius, small 4-dot pager chip bottom-right (black 4px radius).
- Mascot illustration (not adopted).

## (f) Decoration
- Hairline row: label — 1px rule (stretches) — second label — `[→]` mark; 12px height rows, 32px pitch.
- Dot pager chip: black, radius 4, 4 dots 6px.
- Header: Tokyo clock (live HH:MM:SS) + JA/EN segment + black Menu button, white text on the photo.
- "Scroll to Content [↓]" cue at bottom right of the cover.

## (g) Motion
- Intro: wordmark glyph paths rise from translateY(118%) → -9% → 2.5% → 0, 1000ms, stagger 60ms, easing cubic-bezier(.2,.7,.3,1) / (.4,0,.4,1); photo curtain clip-path edge rises 1150ms cubic-bezier(.45,.06,.2,1) with a spring bend; header and cue fade up 8px, 600ms, cubic-bezier(.16,1,.3,1), delay 1150/1300ms.
- First wheel/touch: the cover photo shrinks to the right pane while white columns slide in from the left (JS-driven, rAF, spring easing `--spring`, linear() overshoot); end of page: columns slide away to reveal the photo with wordmark and footer links ("peek").
- Hover: scale .5s var(--spring); chip pop .5s.
- Tokens: --out cubic-bezier(.16,1,.3,1); --ease cubic-bezier(.7,0,.2,1).

## Secondary (patmos.studio/ja) tone only
Pure white page, one tiny portrait photo centred, 14px old-style serif captions (left caption / centred parenthetical / right toggle), percent counter "( 79% )". Use: serif caption row typography and the framed small-photo restraint.
