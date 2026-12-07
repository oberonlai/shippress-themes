# Reference ("Our version" filled from brand/design-spec.md)

Primary: https://willstyle.co.jp/ — Secondary: https://www.loyal.co.jp/
Screens: brand/ref/willstyle-first.png, scroll-ws-900/1800/3600.png, loyal-first.png, scroll-loyal-1800/3000.png. Measurements: brand/reference-tokens.md.

## Why these two
Both are small studios that sell judgement to business owners, run on a pale paper ground with documentary photography and one calm dark band. That is the register for a pricing consultant for bootstrapped founders: quiet, evidence first, no software-dashboard look.

## Signature candidates
| # | Candidate (what you see) | Source | Our version |
|---|---|---|---|
| T1 | Three-cell outline track: tall cells (518 x 738) divided by 1px rules, line icon at top, giant light two-line Latin title, small sub-label; the track runs off the right edge and slides left while pinned | willstyle service block, scroll-ws-3600.png | Home "The six weeks": 4 tall outline cells 518 x 680 (Listen / Decide / Publish / Review), 1px #D9DCDF rules, 40px line icons, Manrope 300 3.25rem two-line titles, row bleeds off the right edge; native scroll-snap + round arrow buttons instead of pin/scrub. Continued on Method (6 cells), Diagnostic (3), Fees (4 with prices), About (3). |
| T2 | Fixed bottom-right note chip: white r8 card with a grey square thumbnail, date and two-line title | willstyle news chip, scroll-ws-1800.png | Fixed note chip 290 x 60, white r8, no shadow, 44px grey placeholder thumb with a price-tag line icon, date 12px + 2-line 14px title of the latest note; every page >= 782px except Contact, Diagnostic, Newsletter. |
| T3 | Pale glow ground: a sticky field with soft multi-tint washes behind drifting documentary photos | willstyle hero, willstyle-first.png | Page ground #F0F1F2 with a fixed blurred layer of a cool #C9D3DE and a warm #EAE1D6 radial wash, 28s drift; behind the split hero (K1 photo with sp-parallax 8%, K2 floating at another depth over the slate panel) and every page. |
| T4 | Label left / content right split with a coloured Latin eyebrow and small outline arrow link | loyal ABOUT, scroll-loyal-1800.png | Supporting S1: Latin label left (Manrope 600 2.125rem, 0.07em, slate #3A4654), text from x 720, small parallax photo bottom-left of the sticky label column; home Cases and Diagnostic, About, Team, Cases, FAQ. |
| T5 | Giant ghost phrase sliding behind the section label | loyal WORKS, scroll-loyal-3000.png | Home slate band #3A4654: "One price. Published." Manrope 300 11.875rem, white rgba .08, sp-marquee 60s, foreground founder quote. |

## Scroll effects seen (see stage-a.md for the table)
Lenis + GSAP ScrollTrigger scrub (hero drift, pinned track), IntersectionObserver reveals 0.8-1s cubic-bezier(0.19, 1, 0.22, 1).

Chosen signatures: T1 + T2 + T3 (T4 and T5 supporting). Key visual, block order, palette, tokens and similarity table: brand/design-spec.md.
