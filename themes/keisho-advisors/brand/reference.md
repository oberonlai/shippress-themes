# Reference (stage 1 draft)

- Primary: https://www.egonzehnder.com/ (executive search and family-business advisory; international, English). Screens: `ref/scroll-egon-0.png`, `-900.png`, `-1800.png`.
- Secondary: https://www.pwc.com/gx/en/services/family-business.html (family business services page). Screens: `ref/scroll-pwc-0.png`, `-900.png`, `-1800.png`.
- Measurements: `reference-tokens.md`.

## What is borrowed (shapes and relationships, no assets or copy) and final mapping in the theme
| # | Reference element (site, screen) | Final mapping in the theme (see design-spec.md) |
|---|---|---|
| 1 | Feathered full-width film still, slow cross-fade, 4 dash pager marks (Egon first screen, `ref/scroll-egon-0.png`) | T1. Home H1: full-bleed 1440 x 480 (3:1) low-key still of two generations at an archive table, 72px white feathers left/right, three stills cross-fading (18s loop, 1.2s fades), 3 dashes 30 x 3, `sp-parallax` 8%. Inner pages: 3.8:1 feathered letterbox still under the page title. |
| 2 | Intro below the picture: centred serif statement, bold lede, pill (Egon "Why choose"); serif title + subline above a letterbox photo (PwC `ref/scroll-pwc-0.png`) | Hero text below the photo (row hero_text below-photo): "Keisho Advisors" Red Hat Display 4.5rem 400 left, bold lede + iron pill "Request a briefing" at x 740; then the logo row of 6 invented typeset client wordmarks (hero_footer logo-row). H2 centred question + bold lede. Inner heads: title 3.5rem + subline above the still (T3). |
| 3 | Pale gradient wash band, split heading left / bold lede right, portrait cards 16:9 with name / role / "Read more ->" (Egon "Meet our consultants", `ref/scroll-egon-900.png`) | T2. Home H4 adviser band: white to #DCE5E0 wash with grain, split at 120 / 740, outline pill, three 384 x 216 portraits of the partners with crimson arrow links. Continued on About, Approach, Advisers, Cases, Fees, Briefing. |
| 4 | Sticky related-services strip + docked "Get in touch" bar (PwC `ref/scroll-pwc-900.png`) | T3. 50px #F4F5F3 related strip sticky under the header on About, Approach, Advisers, Cases, Fees; 72px #DFE4E1 docked "Request a briefing" bar (CSS sticky bottom, appears after the hero) on home and those pages. |
| 5 | One large + two small card row on a pale panel (PwC `ref/scroll-pwc-900.png`); Featured / Trending insights with 12px-radius image (Egon `ref/scroll-egon-1800.png`) | Home H6 cases (600 + 285 + 285, small cards on #F4F5F3); home H8 Notes (featured r12 image + two recent rows). |
| 6 | Crimson on white: one saturated accent on links, arrows and pills; dark grey pre-footer | Quiet iron palette: #B61A37 kept for links, arrows, nav underline (<1%); pills and close band in row iron #3A4742; footer #232B28. First-screen saturation <= 3%. |

Type: the reference serif display (400, 40/50) becomes Red Hat Display 400 at the same sizes (row font_direction sans); body Red Hat Text 16/25.6; CJK headings Noto Sans TC / JP.
Imagery: photo (low-key documentary, one STYLE string, 16 images). Motion: cross-fade, sp-parallax, sp-reveal--up + sp-stagger, sp-count.
