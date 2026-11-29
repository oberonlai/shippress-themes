# Reference tokens — www.nri.com/en (measured 2026-11-30, 1440×900, getComputedStyle; values only, no assets copied)

## (a) Colour
- Ground: white `#FFFFFF`; alt band `#FAFAFA` (Knowledge section); first screen is a pale high-key haze (dominant cells ≈ `#F0F0F0`, `#C0D0E0`, `#E0E0F0`, `#D0E0F0`).
- Primary (text, buttons, headline): deep navy `rgb(0,25,110)` = `#00196E`, ~6% of first screen (headline + button + nav text).
- Logo / link blue `#005CAB` (small), body text `#222222` / `#333333`, hairlines light grey.
- Cards: white at 40% over the photo (`rgba(255,255,255,.4)`), later cards solid white with soft shadow.
- Accent: none beyond a mid-blue diagram `#1B88D0`-ish and a pastel blurred gradient (pale teal / rose / yellow) panel.
- First-screen saturated share (HSV s>0.5, v>0.25, sampled): **≈1.8 %** (button + headline only). Pale-tint share ≈ 70 %.
- Ratios (full page): white 55 %, haze photo 15 %, navy band + search panel 20 %, pale grey 10 %.

## (b) Type
- Family: Noto Sans (all). Body 16/24, 400, `#000`/`#222`.
- Hero H1: 64 px / 86.4 px (1.35), weight 400, tracking 0.4 px, navy. Lead 18/30.4, 600, tracking 0.2 px.
- Nav: 14/21, 500, navy. Card title 16/22.4, 700; card text 14/20.
- Section titles ("Services & Solutions"): ≈ 36 px, weight 500, tracking ≈ 2 px (wide). News rows 16/28, date 400 `#333`.
- Buttons 14–16 px, 700, tracking 0.56–0.64 px.

## (c) Spacing
- Container 1280 (x 80–1360) for sections; header full width, padding 40 px; hero text at x 68.
- News rows ≈ 77–100 px tall, 1 px hairline each. Section gap ≈ 120 px. Wide navy panel 1120 inset (x 160–1280). CTA buttons 420 × 70 centred.

## (d) Radius / border / shadow
- Primary button radius 8 (small, 325×48) / 12 (large, 420×70), bg navy, border 1 px navy, shadow `0 1px 4px rgba(0,0,0,.2)`.
- Hero cards r16, padding 16, translucent white. Panels r24 (aurora panel, search panel). Article cards r8–12 white with shadow.

## (e) Imagery — **IMAGERY: photo**
- Hero is a pale, high-key, soft-focus rendered/photographic scene (two children from behind looking at a pale globe in a white room), washed to near-white with a blue cast, full-bleed under the header, 1440×830.
- Cards: 100×100 square thumbnails r2–4 at the left of each hero card; article cards 3:1.1 navy cover tiles with white serif-less type; feature card 400×210 photo r8 inside a white r24 card.
- Photo mood: bright, airy, desaturated, documentary-clean; people small and in the lower third; text sits in the upper-left haze.

## (f) Decoration
- Navy wedge band: top edge rises left→right ≈ 15° (clip-path), white statement 40 px mixed with 24 px connectors, framed diagram above.
- Swiper pager: 3 dots Ø8, navy active / grey inactive, centred under the row.
- Aurora panel: blurred pastel blobs (teal top-left, yellow top-right, pink bottom-left) on white, r24, 1120 wide.

## (g) Motion
- Header: fixed, hides on scroll down / returns on scroll up (`is-scrolled-up`, scroll listener + 300 ms-debounced IntersectionObserver that hides it at the footer).
- Hero cards and Knowledge cards are Swiper rows (`slidesPerView` 1.125 → 1.75 @640 → 2.5 @980 → 3 @1280, gap 16), non-looping, peeking next card.
- Menu open: keyframes `animationItem` (opacity .1→1, translateY 10 px) and `animationBtn` (opacity .1→1, translateY −15rem→0).
- No scroll-linked reveal, no parallax, no count-up on the page body. Hover on buttons: slight shadow lift.
