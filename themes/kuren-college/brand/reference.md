# Reference (counterparts filled in at stage 1 spec; details in design-spec.md)
Main: https://www.tadano.co.jp/ (English corporate home). No secondary site (the second candidate, a crane OEM landing page, was high-saturation red and was dropped).
IMAGERY: photo. Documentary, high-key daylight yard instead of the reference's night product shot.

| Reference element | What it is (ref/tadano-first.png, ref/scroll-tadano-*.png) | Ours (finished counterpart) |
|---|---|---|
| Hero: dark photo with boom, headline bottom-left caps, square outline arrows bottom-right | 744 px band, white H1 48 px | Daylight yard photo P01 (instructor pointing along a diagonal boom, trainee with radio), foot cut 540 → 468 px; cross-fade P01–P03 (500 ms) + sp-parallax 6 %; H1 "The lift before the licence." Newsreader 4.5rem set below the photo; 50 px square outline arrows + 01 / 03 on the wedge (spec §2, §3) |
| Navy diagonal wedge under the photo's right foot with a white news sheet overlapping it | ref/scroll-tadano-900.png | T1: solid #3C4B5C wedge, slope 0.72, from x 760 on the photo foot to y 1330; white course-week sheet (axis + five 64 px rows Mon–Fri, soft shadow) lapping it by 150 px; inner page heads on About, Courses, Course Week, The Yard, Book |
| Staggered gradient icon squares with a figure + caption | ref/scroll-tadano-900.png, -1800.png, -2700.png | T2: four 140 px #4A5B71 → #5B7C99 squares, own line icons, staggered 60 px, figures 14 h / 1:2 / 6 / 2.4 ha with sp-count, beside a text column on a pale wash; also About, Instructors, The Yard, Fees |
| Three 2 px outline link cards (History / Investors / News) | ref/scroll-tadano-1800.png | T3: three 2 px #5B7C99 cards (Operator / Signaller / Supervisor), caps 2rem headings, legend with days and price in the top border; also Courses, Fees (table frame), Book, FAQ, Contact, Yard Notes |
| Slate footer with big logo block left, caps links right | | Footer #2B3A42 (same value), white Kuren wordmark block left, caps underlined links and language links right |
Palette: navy #004295 + azure #0082C4 on white; ours replaces the saturated pair with #4A5B71 slate-navy and a muted steel accent.
Scroll: see reference-tokens.md (g): the reference has almost none, so scroll effects come from the sp-scroll set.
