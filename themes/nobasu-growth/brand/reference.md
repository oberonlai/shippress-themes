# Reference (final mapping filled in from design-spec.md)

Primary: https://lifull.com/ — orange corporate site, photo-led first screen inside a rounded window with four viewfinder brackets, an offset promo card with a docked white label tab, pill outline buttons, peeking card rail, dated rows with outline tag chips.
Secondary: https://www.sprocket.bz/ — marketing-consultancy first screen: calm pale ground, large bold headline with a ghosted giant word behind it, one solid CTA, then a pale info strip ("featured") directly under the hero. Used for tone and the strip only.

Screens: `ref/lifull-first.png`, `ref/scroll-lifull-*.png`, `ref/sprocket-first.png`, `ref/scroll-sprocket-*.png`. Tokens: `reference-tokens.md`.

IMAGERY: photo. Documentary, high-key, bright, realistic shop-floor scenes; no illustration, no mascots.

## Signature techniques
| # | Reference technique | Ours | Final mapping (where it is built) |
|---|---|---|---|
| T1 | Four L-shaped brackets framing the hero window (viewfinder) | Emerald brackets at the four corners of the hero photo window: the audit "frames" the shopfront | Hero: rounded-left window x24 to the right edge, 4 brackets 64x48, 8px, 40px inset, `#0B8F62`; small brackets (32x24, 5px) on P02, P07, P12, P13; full set on the parallax street band and on every inner-page head window |
| T2 | White tab docked at the lower left of a photo, cutting into its corner, carrying a label | White cut-corner tab on the hero photo holding "Store audit / 90 days" and a small shop icon | Hero tab 360x120 radius `0 8px 0 0` at the foot of the diagonal; 192x52 tabs (radius `0 4px 0 0`) on rail cards, the timeline photo, the proof photo, the street band and every inner-page head |
| T3 | Full-pill outline buttons with round arrow disc, outline tag chips on dated rows | One repeated pill CTA "Send a store brief"; dated brief rows with outline sector chips | Primary pill 280x68 `#087A54` + secondary outline pill; sector chips in the hero info bar; dated rows with chips on home Proof, Briefs, About milestones, News and related posts; 3 link boxes on About |

## Key visual (reference -> ours)
| Reference first screen | Final mapping |
|---|---|
| Sky/city window seen through a viewfinder, headline left | `#06140F` panel left with H1 "Start at the shop floor." beside the photo (diagonal-split / beside-photo) |
| Bright people photo card flush right, overhanging the window | P01: strategist marking a printed homepage against a lit shop window at dusk, diagonal left edge, flush right, parallax 6% |
| White label tab under the card | White tab "Store audit / 90 days, brief to handover" |
| Ground blur-in, copy fade-up, card slide-in | Photo blur 6px to 0 (1.2s), brackets settle 16px (0.8s), tab slide 24px (0.7s); disabled in static/reduced motion |
| Sprocket pale strip under the hero | Info bar "Shops we audit" with six outline sector chips (hero footer = info-bar) |

## Colours
| Role | Reference | Final mapping |
|---|---|---|
| Brand | orange `#ED6103` | emerald `#0B8F62` (large text, brackets, prices), emerald deep `#087A54` (small text, primary pill) |
| Ground | white `#FFFFFF` | white `#FFFFFF` (exact) |
| Text | `#1F1F1F` | `#1F1F1F` (exact) |
| Border | `#D2D2D2` | `#D2D2D2` (exact) |
| Grey band | `#F4F4F4` | `#F4F4F4` (exact; legal bands, form fields) |
| Tinted card | cream `#FDF1E8` | mint `#EAF5F0` (bands: rail, fees) |
| Dark | none | deep green-black `#06140F` (plan row: hero panel, brief band, footer) |
| Accent on dark | none | bright mint `#35D69A` (<1%) |

## Scroll effects seen
| Reference | Final mapping |
|---|---|
| Fade-up (translateY 60px to 0) | `sp-reveal--up` + `sp-stagger`, 30px, 0.7s: section heads, rail container, timeline nodes, dated rows, people rows |
| `imgShow` left-to-right image wipe | `sp-reveal--wipe` + theme class `nb-wipe-x` (hidden clip `inset(0 100% 0 0)` on the child): P02, P09, timeline line |
| `bgFadeInBlur` hero ground | hero photo blur-in on load (CSS keyframe, not a reveal) |
| Slow hero photo drift | `sp-parallax`: street band P08 10% (primary), hero P01 6%, brief band P13 7% |
| Slider progress bar | not used (already used by Toki Workshops) |
