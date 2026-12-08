# Reference tokens (measured with getComputedStyle, 1440 x 900, 2026-12-09)
Main reference: https://hahow.in/ (Taiwanese course platform; the plan's hahow.com is a parked domain). Secondary: https://www.codecademy.com/ (yellow CTA on black, inset rounded photo, docked card).

## (a) Colour
Hahow: white #FFFFFF (~45% of painted area), section ground #F5F7F9 (~32%), deep teal ink #002533 / #003945, top announcement bar teal #00BEA4, progress bar teal #00CCB4, mint wash #EEFCF8, warm chip ground #FFF6EB / #FFFCF0 with orange text, body text rgba(0,0,0,.65), headings #262626, grey meta #595959.
Codecademy: black #000000 (hero ground ~50%), navy #0A0D1C / #10162F, white, CTA yellow #FFD300 (small, ~1%), lime outline #AEE938, violet #3A10E5.
Our mapping: sunflower #F5B301 (primary, big hero panel), ink #14130F, white, pale yellow wash #FFF6D6, warm grey #F4F3EF, accent signal green is NOT used; second accent = ink only.

## (b) Type
Hahow: PingFang TC / Microsoft JhengHei sans; h1 section titles 24px/32px 600; card titles 18px/28px 600; body 16px/28px 400; meta 14px; price 20px 700. No tracking, no caps.
Codecademy: Apercu 76px/91.2px 400 hero h1 in a black tag box; section h2 22px/28.6px 700; body 16px/24px; mono sub-headings.
Ours: Schibsted Grotesk (display 700/800) + Onest (body), CJK Noto Sans TC/JP.

## (c) Spacing
Hahow container ~1140px (x150–1290), section gap ~96px, card grid 3 x 360px gap 30px (4 x 267px gap 24px for small cards), header 60px under 45px top bar. Codecademy container 1248px (x96–1344), section padding 64px 96px, hero photo window 1248 x 580 with 24px inner offset.

## (d) Radius, border, shadow
Hahow: cards/photos 8px, buttons 8px, chips 4px, banner 12px; no shadow, 1px rgba(0,0,0,.06) rules. Codecademy: hero photo radius 12px, docked card radius 12px with 1.5px lime outline and soft green glow, buttons 4–8px.

## (e) Imagery — IMAGERY: photo
Hahow: course banners (instructor portrait left, big title right) 1194 x 502 at 12px radius, course thumbnails 16:9 at 8px radius, flat bright illustrated overlays. Codecademy: inset documentary-style photo of a learner at a laptop in warm daylight, 1248 x 580, radius 12px; text box overlaps top-left of the photo. Ours: real high-key documentary photography (whiteboard demo, buyer-job mapping, cohort at a table); no illustration.

## (f) Decoration
Hahow: countdown digit tiles (28 x 28, radius 4, translucent white on teal bar) separated by tiny unit words; course type chip (pastel, 4px radius, 12px bold) before the card title; thin 4px progress bar with percent number at right; orange-on-cream limited-time ribbon top-left of thumbnails. Codecademy: black tag box carrying headline words with a blinking caret; docked outlined card on the photo foot; two rotated overlapping course cards (about -6deg / +4deg).

## (g) Motion
Hahow: banner carousel autoplay, hover transitions 0.3s cubic-bezier(0.19,1,0.22,1), countdown digits tick every 1s via JS (setInterval), no scroll-driven reveal. Codecademy: headline type-in loop (JS), card hover transform 0.35s ease-out, 0.15s opacity/transform on menus. No GSAP/AOS/Lenis detected (Next.js bundles only).
