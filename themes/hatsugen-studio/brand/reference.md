# Reference — Hatsugen Studio

Reference: https://www.tbsradio.jp/ (main). No secondary.
Screens: ref/tbs-first.png (programme list at on-air position), ref/tbs-top.png (page top, clock rail), ref/scroll-tbs-900.png, scroll-tbs-1800.png (dark RADIO strip), scroll-tbs-2700.png.

## Structure
Floating pill header → full-height "now on air" stage (left clock rail + stacked programme cards, white 1000px column) → programme banner row → TOPICS (caps title + sub-label, 3 dated cards) → dark RADIO poster strip → podcast → info → banners → footer.

## Signature candidates
1. Studio clock rail: tall left rail with previous/next labels and giant stacked HH / MM numerals; the active card is lit, neighbours dim. 
2. Slot bar: a card ends in a tinted bar holding a round play disc and a hairline track with a knob; it is the programme's one action.
3. Test-card band: dark scanline band with a caps title + baseline sub-label and a strip of abutting tall tiles with peeking neighbour.

## Our counterpart (design-spec.md §1–§3, §11)
| Reference element | Hatsugen Studio | Where |
|---|---|---|
| Clock rail (prev/next, date, stacked HH/MM, two-dot colon) | Ink rail `09 •• 00` (Instrument Serif 4.5rem, top dot #D4484C), prev/next session labels | hero panel (static); sticky in home "The rehearsal day" with sp-count; 2.75rem mini rail on every inner page head |
| Programme card 1.6:1 art flush left + LIVE STREAMING bar | Programme card, 1.6:1 low-key photo flush left, 72px slot bar (radius 8, 48px disc, track + knob) = the one CTA "Book a rehearsal" | hero card row, home #day, formats, rehearsal-day, fees, stories, booking |
| NOW ON AIR red tag, neighbours dimmed | `ON AIR` #D4484C radius 4 on the lit card; neighbours at .5, full on hover (.3s ease-in-out) | hero card 1; #day card 2 |
| Dark scanline RADIO strip, caps title + "_" sub-label, abutting 4:7 tiles | #14181C scanline band "THE COACHES _ …", six 4:7 portraits, 2px gap, peek, round arrows | home #coaches; coaches, about, stories heads |
| Floating blue pill header | Floating paper pill #EDEFF1, same 20/50/80px and radius 42 | site header |
| Colours #0050FF / #00A7E9 / #EF444D / #FFFFFF | quiet: #1E2329 ink, #EDEFF1 paper, #7C93A8 dial, #DDE3E9 slot tint, #D4484C red | site-wide |
