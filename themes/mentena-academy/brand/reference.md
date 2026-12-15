# Reference notes (draft) - Mentena Academy
Reference: https://www.recurse.com/
Secondary: https://www.sovereign.tech/
IMAGERY: photo (documentary, high-key; real working programmers, screens, hands; no text or logos in frames).

## What was studied
- Recurse home (ref/recurse-first.png, ref/scroll-rc-900.png, -1800.png, -3600.png): sticky 68px masthead with centred logo between two nav groups and a green Apply pill at the right; two-weight H1 (light green first clause, bold ink second clause); a three-across documentary photo row (4:3, r8, 32px gaps); one centred pill CTA; then a 576px reading column with 32px weight-200 H2s; pull quotes with a 140px circular portrait breaking the column left/right, a purple quote mark, yellow highlighter on the key phrase and a purple attribution; partner-logo block; flat yellow CTA band.
- Sovereign home (ref/sovereign-first.png, ref/scroll-sv-1800.png, -2700.png): ghost-lavender first screen with huge bold title; programme rows as 5/12 title + 7/12 text separated by 1px rules, one dark pill per row; GSAP ScrollTrigger appear (y 30, .2s, power1.out) and staggered groups.

## Signature candidates (use 3, continue on >= 4 inner pages)
- T1 Two-weight headline lockup: first clause light weight in accent, second clause bold ink, under the first-screen photograph (Recurse H1).
- T2 Pull quote with highlighter phrase and a circular portrait breaking out of the narrow column, alternating sides (Recurse pull quotes).
- T3 Ruled programme rows: 5/12 title left, 7/12 lead + text + one pill right, 1px rules between (Sovereign programme list) - our plan comparison rows.

## Colours (quiet slate)
Main slate #4E5C64 ~20%, light slate #7C8A91 ~8%, ground #F7F8F8 and white ~65%, ink #1F2528, accent green #2F7D5B ~3%, highlighter #F0E7A3 ~2%. Reference palette: #2A2D2D ink, #3DC06C green, #956BC3 purple, #FFF480 highlighter, #E7DD6F band, #F7F8F8 off-white; Sovereign #171228, #4A445B, #EAECFA, #170843.

## Scroll effects
See stage-a.md "Scroll effect candidates". Recurse has none; Sovereign has ScrollTrigger appear + stagger.

## Our mapping (成品對應; spec: brand/design-spec.md)
| Reference element | Ours | Where |
|---|---|---|
| Recurse two-weight H1 (light green clause + bold ink clause) | T1 lockup "Mentena Academy / trains the maintainers your company already depends on." #23A050 w400 + #2A2D2D w700, max 4.25rem | Home hero below the photo; every inner page title (Programme, Cohorts, Plans, Mentors, Stories, About, Enrol, Contact, Newsletter) |
| Recurse three documentary photos 4:3 r8, 32px gaps | Full-bleed documentary P01 (maintainers triaging a PR queue, sp-parallax 8%) + three cohort cards with 4:3 r8 thumbs P02-P04, 32px gaps | Home first screen (full-bleed/below-photo/card-row); Cohorts rows |
| Recurse green pill CTA | Single green #23A050 pill "Enrol a team" | Home hero right of H1, slate enrol band, header |
| Recurse centred masthead 68px | Centred wordmark between 3+3 links, Contact + green Enrol pill | Header, all pages |
| Recurse 576px column + w200 32px H2 | 576 reading column, light H2, 928 16:9 figure breakout | Home blocks 2, 4, 8, 9; Programme, About, single posts |
| Recurse pull quote: 140px circle portrait breakout, quote mark, #FFF480 highlighter | Same geometry, slate quote mark and attribution, `<mark>` highlighter, alternating sides | Home quotes 1-2; Programme, Mentors, Stories, About |
| Recurse yellow CTA band | Slate #4E5C64 enrol band with green pill | Home foot |
| Sovereign ruled rows 5/12-7/12, 1px rules, one pill | Plan comparison rows (Solo / Team / Programme) + comparison table; curriculum, cohort, story, contact rows | Home block 6; Plans, Programme, Cohorts, Stories, Contact |
| Sovereign appear y30 .2s power1.out + group stagger .15s | sp-reveal--up (24px, .5s) and sp-stagger (.12s) | Below-hero blocks, ruled rows |
| (no motion on Recurse) | sp-parallax hero P01 8% and room band P07 10% | Home hero, home block 5, About figure |
