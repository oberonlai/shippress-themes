# Reference tokens — measured with getComputedStyle (1440 x 900, cookie dialog hidden)
Main: https://www.chief.com/ (members-only leadership community; shots `ref/chief-first.png`, `ref/chief-s900.png`, `-s1800`, `-s2700`, `-s3600`, `-s4500`).
Secondary: https://www.ioic.org.uk/ (professional association for internal communication; `ref/ioic-first.png`, `ref/ioic-s900.png`, `ref/ioic-s1800.png`).

## (a) Colour (main, by area on the full page)
| Role | Hex | Share | Where |
|---|---|---|---|
| Ground dark (forest) | #111E04 | ~38% | header 64px, hero overlay, membership band, clubhouses band |
| Pale cool (lavender) | #E4EAFF | ~22% | about, pillars, brand partnerships |
| Pale paper | #F7F7E6 | ~16% | coaching split, footer |
| Warm band | #FBEAD2 | ~4% | one-sentence statement band |
| Accent (acid lime) | #D7F331 | ~3% | Apply pill, membership card, small dot in the eyebrow pill |
| Tonal dark card | #212D17 (approx) | ~2% | "For teams" card on the dark band |
| Text on dark | #F8EAD5 | — | H1, H2 |
| Text on pale | #001235 / #231B0B / #131311 | — | H2 on lavender / warm / paper |
Saturated area in the first screen: ~3% (lime pills only); the rest is a dimmed photo on near-black.
Secondary (ioic.org.uk): black #000, white, light grey #F1F1F1 band, sky #8BDCFD card heads (saturated; structure only, not the colour).

## (b) Type
- Display: Romie (serif) 500; H1 64px / 76px, ls -0.16px; H2 40px / 48px, ls -0.1px; card heading 28-32px.
- Body/UI: NeueHaasGrotesk 400/500, body 16-18px / 24px (about copy 16/24), eyebrow caps 12px 600 ls .02em, buttons 16px 500.
- Nav 16px 500, sentence case. Ours: sans only (Outfit display, IBM Plex Sans body) — the serif role is carried by Outfit 500 with slightly negative tracking.
- ioic.org.uk: Montreuil 900 H1 50px/60px; body Arial 18-20px/28px.

## (c) Spacing
- Container 1234px content (x 103 to 1337 at 1440), 40px outer gutter. Header 64px. Hero section 900px high (full viewport).
- Section height: statement band 288px (single sentence, centred, 40/48 serif); about 460px; membership band 646px; coaching split 951px; clubhouses 905px; partners 616px (padding 80/96). Two-column head: label+H2 at x 103, intro text at x 752 (about 52%).
- Gaps: card pair 48px; four portrait cards 24px.

## (d) Radius, border, shadow
- Cards r16 (membership), portrait photos r12, buttons fully round (r999), eyebrow pill r999 with 1px outline. Hairline 1px rule (#001235 at ~100%) above ring columns and under partner head. No shadows.

## (e) Imagery — IMAGERY = photo
Documentary / editorial photography, dim and warm, low-key (hero, clubhouse rooms) and one B&W high-contrast portrait (coaching, 570x759, r12, 3:4). Clubhouse cards 291x517 (0.56:1), r12, object fill, caption in serif 24px below each card. Hero is a muted looping video with a dark scrim (poster still of two women at a plant-filled table).

## (f) Decoration
- Eyebrow pill: 1px outline r999, 8px dot in accent + caps 12px label, above the H1.
- Ring bullets: 16px circle outline 2px (#001235) at the top-left of each of three hairline-topped columns (Community / Expertise / Access).
- Inverted-word chips inside the statement band (dark rect behind two words). Not used by us (too close to earlier highlight-bar themes).
- "Scroll to explore" caps label + 1px x 40px vertical line at the foot of the hero.

## (g) Motion
- Hero: looping muted video, scrim fixed; no entrance transition measured. Buttons: background-color/opacity 0.15s.
- No scroll-triggered reveal, parallax or counter found (no IntersectionObserver / GSAP / ScrollTrigger / Lenis in the first 25 JS chunks; computed transforms unchanged between scroll positions). Header is a fixed dark bar (one `position: sticky` rule).
