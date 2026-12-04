# Reference (draft, stage 1)
- Main: https://paypay.ne.jp/ (English top page): saturated scarlet field with white cards and one repeated conversion action (app download), photo hero with white headline left.
- Secondary: https://maven.com/ and one course page: syllabus cards, sticky enroll card, "View Syllabus" secondary button, anchor tabs.
- Screens: `ref/paypay-first.png`, `ref/scroll-paypay-*.png`, `ref/maven-course-first.png`, `ref/scroll-maven-course-*.png`. Tokens: `reference-tokens.md`.

## Signature techniques borrowed
1. Scarlet full-width "start" band with three white step cards, one white button below (PayPay `start`, ref/scroll-paypay-7500.png).
2. Numerals 01-04 hung over the top edge of white r10 cards on a pale grey band, 2x2 with a stepped right column (PayPay `merit`, ref/scroll-paypay-3600.png).
3. Four mini banner cards (178x200, r8, different colour each) under a pale CTA strip directly beneath the hero (PayPay first screen).
4. Stepped fade-in (translateY 50px, 1s ease, 0.2s stagger) and a springy scale pop for the badge (PayPay top_15.js).

## Colour relations
Ground white/#F7F7F7, text #242323, scarlet fields #F24F4F (ours: #FF0033 / #E0002D), blue CTA accent #3895FF (ours: ink #1A1A1F instead), pale pink dots #FFA5A5, yellow/orange rings.

## Product mapping
| Reference element | Our counterpart | Where on our page |
|---|---|---|
| Sharp hand holding phone on blurred shop ground | Instructor's hand marking a printed endpoint list with a red pen, blurred bright desk (photo, parallax) | Home hero column 1 |
| White 3-line headline | Ink 4.5rem Manrope headline, 3 lines, scarlet "clear" | Home hero column 2 |
| "76 million users" red emphasis | Scarlet stats row, 3 counting figures | Home hero foot |
| Pale "Get the app" strip + badges | Pale strip "Preview the syllabus" + 2 chips | Home under hero; Newsletter page |
| Four mini banner cards 178x200 | Four module posters Read / Rewrite / Review / Ship | Home #modules; Instructors page |
| `merit` 2x2 cards with hung numerals | Four outcomes with hung 01-04 numerals, right column dropped | Home #outcomes; Sample module; About |
| Scarlet `start` band, 3 white step cards, one button | Twelve weeks in 3 phase cards with hanging tabs | Home #curriculum; Curriculum; Fees & dates |
| Pop-in badge, dots, rings | "12 weeks" scarlet disc (zoom), pink dot grid, amber ring | Home hero, outcomes, close |
| Maven syllabus accordion, enrol card, anchor tabs | Week accordion, fee card, sticky anchor header | Curriculum, Home #fees, header |
