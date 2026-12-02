# Reference tokens — lifull.com (measured with getComputedStyle at 1440x900; values only, no assets copied)

Source: https://lifull.com/ (screens in `ref/`). Secondary: https://www.sprocket.bz/ (hero tone and info panel only).

## (a) Colour
| Role | Reference value | Share of first screen | Our mapping |
|---|---|---|---|
| Primary (brand) | rgb(237,97,3) `#ED6103` — headings, brackets, pills, tags | ~7% (brackets, H1, logo) | emerald `#0B8F62` |
| Base | white `#FFFFFF`; band `#F4F4F4` (footer/drawer) | ~55% | white `#FFFFFF`, mint band `#EAF5F0` |
| Text | rgb(31,31,31) `#1F1F1F` | text | `#0A1511` |
| Border | rgb(210,210,210) `#D2D2D2` 1px | hairlines | `#C9D8D1` |
| Tinted card | warm cream, about `#FDF1E8` | cards | mint `#E3F3EB` |
| Sky photo wash | pale blue `#CDE8F6` | ~35% | dusk-teal photo; deep green-black `#06140F` panel |
Our first-screen saturated share target: ≤ 55% (vivid). Planned: emerald ≈ 22%, deep green-black ≈ 30%.

## (b) Type
Reference: custom geometric "LIFULL" family + Yu Gothic stack. Body 16px / 500 / lh 32px (2.0). H2 section 40px / 700 / lh 48px / ls 1.6px (0.04em), primary colour. Large card title 32px / 700 / ls 1.28px. Card title 18px / 700 / lh 32px. Hero headline about 48px / 700. Tag 14px / 700. Button 16px / 700. Ours: Sora (display) + Outfit (body), H1 ≥ 4.25rem.

## (c) Spacing
Header 96px tall (logo left, two-row nav right). Hero window inset 24px from the viewport, 430px tall plus 96px band, section bottom padding 184px. Content container 1200px (x 120–1320). Card gaps 24–32px. Section heading to content 64–80px.

## (d) Radius, border, shadow
Hero window radius 10px (left side only). Photo cards 8px. White label tab radius `0 8px 0 0` (399×194) and `0 4px 0 0` (192×52). Buttons: pill radius 34px (280×68) and 9999px, 1px solid primary, white fill, 16px bold, round arrow. Tags 4px radius, 1px primary outline, 14px bold. Link boxes 4px, 1px `#D2D2D2`. No shadows except the 60px round "TOP" button (`0 0 20px rgba(0,0,0,.16)`).

## (e) Imagery
IMAGERY = photo (hero is a sky/city photograph; people photography; a few product illustrations and a mascot appear only in promo cards, under half of the image positions). Photo cards 384×236 (1.63:1), radius 8, cover. Hero photo card on the right: about 780×440, flush to the viewport's right edge, starting 100px below the window top, overlapping the window's lower edge. White label tab docked under it. Tone: bright, clean, high-key.

## (f) Decoration
Four L-shaped primary-colour brackets (arms about 64×48, 8–10px stroke) at the four corners of the hero window, set 40px inside it — a viewfinder. Slide pager: three 80×2px lines with a progress fill and a 20px pause disc. Round 44px outline arrow buttons beside a hairline. Dated list rows: date, outline tag chips, one-line title, right arrow, 1px dividers.

## (g) Motion
Keyframes found in the stylesheet: `fadeUpAnime` (opacity 0→1, translateY 60px→0), `fadeAnime`, `fadeSlideAnime` (translateX 40px→0), `bgFadeInBlur` (blur 6px→0 plus opacity), `imgShow` / `imgInShow` (`left` -100%→0 and 100%→0 wipe), `kvProgress` (pager fill translateX 0→100%), `copyShow`. Libraries: jQuery, jquery.easing 1.3, slick carousel, lazysizes. Triggers appear to be class toggles added by common.js on entering the viewport (inferred; the exact threshold was not measured). Durations and easing were not exposed in the sheets I read; I use 0.7s and the spec's default curve.
