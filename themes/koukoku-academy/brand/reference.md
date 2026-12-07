# Reference (finished-counterpart column filled by the design spec, stage 1)
Reference: https://www.jellyfish.com/en-gb/training/courses/media-planning-for-digital-marketing
Secondary: https://www.dandad.org/masterclasses/course/team-magic-through-media
IMAGERY: photo (both sites are photo-led; Jellyfish hero is a photographic render of planning bars).

## What the main hero draws
(a) A dark page with a wide, glowing photograph of angled channel-planning bars (like a flighting chart lying on a floor) fading into black behind a big condensed title; (b) story: "plan media around audiences, not single channels" on a one-day course; (c) signature motion: none on scroll, a floating course bar appears after the hero.

## Signature candidates and finished counterpart
| # | Reference technique | Finished counterpart (design-spec.md) |
|---|---|---|
| 1 | Plan-bars hero: angled schedule bars as the photograph subject, title in uppercase condensed caps on the left over a black fade, amber pill | **T1 plan-seam hero** (home H1 + every inner head): two documentary photos cut by one 12° seam (left img-01 monitor with a bar schedule, right img-02 printed rate cards, right photo in parallax 8%), 8px white seam gap, three 2px seam bars; slanted ink #2A2933 plate across the seam with "PLAN THE WHOLE BUDGET." Hanken Grotesk 800 uppercase 4.5rem, lede, amber pill "Join cohort 7", cohort line; logo row of six fictional teams below |
| 2 | Docked anchor strip under the hero (3px active underline on a grey line) + floating black course bar with one CTA after the hero | **T2 course dock**: sticky white dock strip (6 tabs, 1px #DAD8E0 line, 3px ink underline 84px) at the foot of the first screen; ink course bar radius 16, ≤1100px, sticky-bottom over H3–H8 (CSS only); repeated on 12 inner pages, bar on 6 |
| 3 | Overview split (icon fact list left, 22px lede + body from x≈686) + soft tint r32 panel with a two-column tick list | **T3** home H3/H4: facts with amber icons + img-03 left, lede + 3 paragraphs from ≈48%; lavender #E9E7F4 r32 panel, two columns of 8 amber ticks; on 11 inner pages |
| 4 | (D&AD) Lavender spec card with ruled rows (date, format, price, leader) + pill filter chips + ticker | Home H8 spec card (dates, format, price, tutor, seats) beside a 3:4 photo with chips and one join pill; H6 channel ticker `sp-marquee` 48s; spec cards on Course, Cohorts, Join, Private |

## Colour
| Reference | Finished counterpart |
|---|---|
| Black #000000 / #1A1A1A (header, hero, bars) | Ink #2A2933 (header, hero plate, course bar, footer) |
| White #FFFFFF | #FFFFFF |
| Off-white #F6F5F7 | #F6F5F7 (ticker, journal band, chips) |
| Tint #FEF3E0 (r32 panel) | Lavender #E9E7F4 (D&AD token; no beige) |
| Secondary text #494949 / #6E6E6E | Mauve #5C5A66 (row hex) |
| Amber #F8B133 (CTA only) | Dusty amber #E9A93C, hover #D9982C (pills, ticks, icons only) |
| First screen 22.1% saturated | cap 12% |

## Scroll effects
| Reference | Finished counterpart |
|---|---|
| Jellyfish: sticky tab strip | `kk-dock` position: sticky; top: 0 (CSS) |
| Jellyfish: black course bar shown after the hero (ref/scroll-jf-bar-before.png, scroll-jf-bar-after.png) | `kk-coursebar` sticky-bottom 16px as last child of the H3–H8 wrapper (CSS, no scroll listener) |
| Jellyfish: static hero render | `sp-parallax` on the right hero photo, --sp-par 8% (6% mobile); second band img-04 10% (7% mobile) |
| Jellyfish: static sections | `sp-reveal--up` + `sp-stagger`, 0.6s, 24px, cubic-bezier(0,0,.2,1), 0.12s steps |
| D&AD: marquee 10s linear | `sp-marquee` channel ticker, 48s linear (same speed for 12 items) |
