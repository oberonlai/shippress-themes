# Reference notes for Tejun Check ("Our counterpart" filled from design-spec.md)

- Main: https://kintone.cybozu.co.jp/ (Cybozu Kintone). Simple work-record apps on a clean screen; this theme turns it into early access for a shift-start factory checklist.
- Secondary: https://jobcan.ne.jp/ (work-record SaaS). Used only for the problem-tab pattern and the sticky CTA bar idea.
- Screens: brand/ref/kt-first.png, scroll-kt-*.png, jc-first.png, scroll-jc-*.png. Tokens: brand/reference-tokens.md.
- Imagery of the reference: illustration (flat vector people) plus UI mocks. Ours: IMAGERY photo, high-key.

## Structure of the reference home (1440 wide, 14137 px tall)
fv (cream ground, big H1, lead, one white button with dark arrow tab, amber arc at the foot) -> AI question card on amber -> "Intro" with two orbiting discs and a video frame -> amber-to-cream circle seam -> solutions 4-up cards -> plugin panel (r16 pale yellow) -> customer stories -> awards sheet (grey r24, three columns, dotted dividers) -> trial CTA on a big amber arc -> resources -> support -> enterprise -> footer on amber.

## Signature candidates
| # | Candidate | Shape / position | Reference | Our counterpart |
|---|---|---|---|---|
| C1 | Hero arc ground | One giant circle segment (diameter > 3x the viewport) rising from the foot of the hero in a single flat colour, with 2 small discs near its rim; the next section opens with another arc of the paler ground. | scroll-kt-hero-arc.png, scroll-kt-wave-seam.png | **T1**: 4120 px flat #6E675F circle at the hero foot joined to the solid panel (P01 stands on it); stone arc seam into Home §2; sabi arc under the close; every inner page head; sp-parallax 8 / 6 % |
| C2 | Arrow-tab button | White r8 button 66 px tall, label left, a dark square arrow tab (22 x 54, r6) inside its right end; a small yellow label tab sits on its top-left edge. The single repeated CTA. | scroll-kt-hero-arc.png | **T2**: "Ask for early access", same geometry (66 px, r8, #D6D5D5, #333 22x54 r6 tab), rust #C2612C label tab "Early access · 24 sites"; hero, header, Home §4/§10, 7 inner pages |
| C3 | Dark question chips | Row of three dark r8 chips with a tail, inside a pale r16 panel with a quarter-disc in each corner. | scroll-kt-circles-after.png | Part of T3: 3 dark tailed chips in a #F3F3F3 r24 sheet with a #B9AFA3 quarter-disc (Home §9 Questions, Questions page) |
| C4 | Tick-square list | Orange square check marks (18 px, r4, white tick) before each benefit line. | scroll-kt-circles-after.png | **T3**: 18 px #C2612C r4 tick squares on a white r16 sheet with dotted #B9AFA3 rows (Home §3 checks, §6, §7, §10; Checks, How it works, Early access, About) |
| C5 | Docked header slab | White header with only one round corner, inset from the left, shadow, utility links above main row. | kt-first.png | Header slab on every page: white, bottom-left r48, inset 10, shadow 0 2 4 .08; utility text + language row |
| C6 | Logo-disc orbit | Round discs of different sizes (80-150 px) overlapping a laptop on a pale panel. | scroll-kt-plugin-panel.png | Reduced to the hero discs (184 px #B9AFA3, 60 px #C2612C) at P01's top-left and the rust disc on P04's frame |
| C7 | Problem tabs | Three tab cards; the active one solid with a downward pointer joined to a white panel. | scroll-jc-tabs-bar.png | Home §6 role tab heads (first solid #6E675F with a pointer) over a 3-column dotted sheet |

## Scroll effects (reverse-engineered: HTML, main.js, top.js, top.css)
| Site | Effect | Trigger | Timing | Easing | Distance | Library | Our counterpart |
|---|---|---|---|---|---|---|---|
| kintone | Circles drift up while scrolling (parallax) | ScrollTrigger scrub, start "top bottom" to "bottom top" | scrub 1.2 s / 1.4 s | linear (scrubbed) | -80 / -150 px desktop, -40 px mobile | GSAP + ScrollTrigger | sp-parallax on hero arc (8 %), discs (12 / 6 %), floor band P09 (10 %), seam and page-head arcs |
| kintone | AI card panel enters once | ScrollTrigger once, start "top center" (mobile "top 20%"), adds is-active | 0.34 s, 0.2 s delay | cubic-bezier(.25,.46,.45,.94) | translate ~12 px, opacity | GSAP + CSS | sp-reveal--up (12 px, .34 s, .2 s delay, same easing) + sp-stagger on sheets and cards |
| kintone | Blob shapes rotate | CSS keyframes infinite | 20 s / 30 s / 40 s | linear | rotation | CSS | not used |
| kintone | Arrow tab hover slide | CSS :hover | 0.34 s | cubic-bezier(.165,.84,.44,1) | 6 px | CSS | T2 arrow tab hover, 6 px .34 s same easing (theme CSS) |
| kintone | Header sub-bar toggle | ScrollTrigger on scroll position | 0.325 s | power4.out | 0-76 px height | GSAP | not used (header slab stays static) |
| kintone | Section illustration plays when visible | ScrollTrigger onToggle (top bottom to bottom top) | lottie | - | - | lottie | not used (photos, no lottie) |
| jobcan | Sticky bottom CTA bar appears after the hero | scroll position | 0.3 s | ease | slide up 100 px | vanilla JS | not used (one CTA, no fixed bar) |
No visible reveal-on-scroll on text blocks in either site.

## Key visual concept (main reference first screen)
- (a) What is drawn: a cream page with a huge saturated amber circle segment rising from the bottom, two small discs at the top left, a big heavy headline, four short lines of lead and one white arrow-tab button; scrolling slides the next section over the arc, with discs drifting upward.
- (b) Story: "a work app everyone can use": plain, friendly, round shapes, the tool is simple enough for anyone.
- (c) Signature motion: circles and arcs that drift up at different speeds as you scroll (scrubbed parallax).

## Key visual: our counterpart
Solid #6E675F panel with the headline on the left (plan: split-photo-right / on-solid-panel / stats-row), the giant arc rising from the hero foot and joining the panel, P01 (high-key supervisor holding a tablet at chest height, machines receding) standing on the arc on the right, two discs at its corner, one T2 button, a 4-figure stats row on the arc. Arc and discs drift on scroll at different speeds. Full checklist: design-spec.md §2.
