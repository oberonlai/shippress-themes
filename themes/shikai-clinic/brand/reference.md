# Shikai Eye Clinic - reference (draft)

Reference: https://ans-skin.com/
Secondary: https://machino-kousen-saitama.com/

Why: both are small clinics whose websites feel calm and photographic: ANS gives the high-key split first screen, giant light tagline, numbered finding rows and a deep case band; Machino gives the framed "case record" hero with tilted neighbouring prints, the symptom check list, and the rounded paper sheet over a green footer carrying a circle-mark hours card. Kameda (the planned reference) was already used by another theme.

## Signature candidates (translated, not copied)
1. Case-record triptych hero: left column symptom check list, centre framed window with a vertical "Visit 01" tag, right tilted print cut by the viewport edge (from Machino hero, three equal columns).
2. Numbered finding rows: tiny 01/02/03, bold lead, short copy and outline pill with an outbound arrow, photos of different ratios alternating sides (from ANS "Why" rows).
3. Rounded-bottom paper sheet lifting off a green gradient footer that holds a circle-mark hours grid (from Machino footer).

## Palette
Main #5A6A64, base #F8FAF9, mist #E3EAE6, ink #1F2A26, grey #6B7672, signal #C9703F (<1%). See reference-tokens.md.

## Mapping table (finished-theme counterparts; see design-spec.md)
| Reference element | Ours |
|---|---|
| ANS orange announcement strip (39 px) | `sk-strip` 32 px in main #5A6A64, white line "First-visit mornings: Mon, Tue, Thu, Fri, 08:00-11:00." (every page) |
| ANS hairline bar: Menu left, centred logo, two outline pills with outbound arrow | `sk-bar` 80 px, 1 px hairline; nav left, Shikai wordmark centred, pills "Book a first visit" + "Symptom check" with arrow SVG |
| Machino "Do you have...?" tick list, first item ticked | Hero left column `sk-ticks`: 5 symptoms, square boxes, first ticked in signal #E64600 |
| Machino centred framed case print + white vertical "Case 01" tag | Hero centre `sk-window`: white mat + 2 px #E9EEEB + soft shadow, P01 slit-lamp exam, white vertical "VISIT 01" tag; inner page heads on 6 pages |
| Machino tilted neighbouring prints cut by the viewport edge | Hero right `sk-print`: P04 chart room, rotated -4 deg, right 60 px cut, sp-parallax 8 %; inner heads on 4 pages |
| Machino frame swapping with the ticked symptom | Window cross-fades P01 -> P02 -> P03 in sync with the tick (12 s cycle, 400 ms ease, CSS only) |
| Machino white news box top-right | `sk-notice` white box at the top of the hero's right column |
| ANS giant light tagline rising 1.2 s power4.out | h1 "One morning, one pair of eyes." beside the window, Figtree 300 4.5rem, lines rise 1.2 s cubic-bezier(.165,.84,.44,1) on load |
| ANS ring roundels with figures | Hero stats row (plan stats-row, sp-count) + three 128 px ring roundels in home section 6 and About |
| ANS giant section words (~9rem) overlapping a photo | `sk-word` Figtree 300 7.5rem in main colour overlapping the next photo by 52 px (home sections 3 and 6, every inner page's first h2) |
| ANS "Why" numbered rows (01, 28 px bold lead, copy, pill) with alternating photo ratios | `sk-rows`: home "What we see" (1:1 bleed / 3:2 / double 4:5 / 3:2), Symptoms, First Visit, Tests, About, Book, Case Notes |
| ANS block rise (y 100 px, 1.2 s power4.out) | sp-reveal--up 30 px, 1.2 s, same curve; sp-stagger on lists |
| ANS price and plan section | Home "Fees." title + full-width fee table (6 items), Fees & Hours page |
| Machino rounded paper sheet over the green gradient footer | `sk-sheet` bottom radius 72 px + shadow over a #46544F -> #5A6A64 gradient footer (every page) |
| Machino footer hours grid with dark header row and circle marks | Footer hours card (#2F3A36 header, #EEF2EF body, circle / triangle / dash marks); repeated on Fees & Hours, Access, Book, FAQ |
| Machino footer photo of a clinician with a child | P17 Dr Nadia with a child, 276x208 in the footer |
| ANS high-key photography (pale grounds, soft side light) | One STYLE string, 18 high-key documentary clinic photographs (P01-P18); Machino's illustrated hero is not imitated |

Screenshots: ref/an-first.png, ref/scroll-an-*.png, ref/mk-first.png, ref/scroll-mk-*.png
