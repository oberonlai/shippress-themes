# Reference notes
Primary: https://www.kikagaku.co.jp/ (Next.js corporate site of a Japanese AI/data education company; assigned by the plan row).
Secondary: none (time-boxed; one reference only).
Screenshot: ref/kk-first.png (first screen, 1440x900). The cookie card at the bottom right is the site's own banner; ignore it.
## What the first screen shows
Aerial city photo, pale sky and steel blue; white rounded header bar inset 16px with logo, 4 nav items with chevrons, one outline pill and one solid charcoal pill; one wide-tracked white headline centred on the photo.
## Candidate signatures (to be chosen by stage 2 / design)
| # | Reference element | Counterpart (draft) | Final counterpart (design-spec.md) |
|---|---|---|---|
| T1 | Hero pinned behind (`fixed`, -z-10) while white sheets slide up over it | Framed photo window stays pinned a short while; the sunflower week-timeline sheet rises over its lower edge | Home hero: framed 16:9 P01 (r16, parallax 8%) with a solid #F5A300 12-week sheet overlapping its foot by 72px; repeated on Syllabus, Dates, Admissions, About |
| T2 | Giant Figtree 6.25rem section words that clip-reveal with a grey-to-ink gradient fill | Giant "Week 01 - 12" / "Syllabus" words, clip reveal on scroll | Two-tone (grey #C9C5BC / ink) Bricolage 700 numerals 6.25rem, sp-reveal--wipe: phases 01-04/05-08/09-12, cohorts C10-C12; inner: weeks, steps, fees |
| T3 | Header pair: outline pill + solid charcoal pill, always the same two actions | Header: "Syllabus" outline pill + one solid "Join the cohort" pill, repeated as the single CTA | White inset header r12 h80, outline "Syllabus" + ink "Join the cohort" pill; same pill x3 on home and at the end of Syllabus, Dates, Fees, Admissions |
Risk: T2 resembles shirabe-research (masked uppercase English titles); T1 resembles koe-interpreters sheet over hero. Design stage must differentiate (e.g. T1 as a timeline sheet with sunflower fill and week ticks, T2 with numerals not words).
## Scroll effects
Clip-path reveal on section words (delay 1); gradient grey-to-ink text fill; pinned hero with sheets over it; ScrollTrigger (GSAP) in the bundle. Not copied; ours use sp-reveal--wipe, sp-parallax, sp-count.
