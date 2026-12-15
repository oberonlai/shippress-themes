# Reference notes - Hyoban Partners (draft, stage 1)
Main: https://www.hotpepper.jp/ (Hot Pepper Gourmet, red booking site; also Hot Pepper Beauty for the rank tiles). Secondary: https://www.jalan.net/ (booking site with big promotional numerals). Screens: ref/hpg-first.png, ref/scroll-hpg-s900.png, ref/scroll-hpg-s1800.png, ref/hpg-s2700.png, ref/hpg-s3600.png, ref/hpb-first.png, ref/scroll-hpb-s1800.png, ref/scroll-hpb-s2700.png, ref/jln-first.png, ref/jln-s900.png ... Tokens: reference-tokens.md.

## Signature candidates
| # | Technique | Source | Our mapping |
| C1 | White shadowed bar docked across the photo's bottom edge (-30px), label cell + divided tabs | hpg first screen | |
| C2 | Grey title strip with 4px red pole + white inset sheet in a 3px grey frame | hpg articles | |
| C3 | Rank trio: crown glyph + big numeral 1/2/3, tiles of descending size | hpb ranking | |
| C4 | Huge numeral + small unit + small prefix in promo tiles | jalan | |
| C5 | Photo window with slow scale-in crossfade (1.1 -> 1, 3 photos, 5s stagger) | hpg KV | |

## Scroll effects (decomposed)
Hot Pepper Gourmet and Jalan: no scroll-driven effects (no IntersectionObserver / ScrollTrigger / scroll-timeline; jQuery 1.10 only). Only the CSS KV crossfade above and 300ms hovers. We add sp-reveal / sp-count / sp-parallax as our own layer.
