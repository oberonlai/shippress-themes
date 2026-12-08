<?php
/**
 * Title: Footer: address, hours, pages and contact
 * Slug: narau-academy/footer-main
 * Categories: narau-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Deep slate footer with the studio address, hours, page links, contact lines and the language list.
 */
?>
<!-- wp:group {"className":"na-footer","layout":{"type":"default"},"align":"full"} -->
<div class="wp-block-group alignfull na-footer"><!-- wp:group {"className":"na-foot__in","layout":{"type":"default"}} -->
<div class="wp-block-group na-foot__in"><!-- wp:group {"className":"na-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group na-foot__grid"><!-- wp:group {"className":"na-foot__col na-foot__col--brand","layout":{"type":"default"}} -->
<div class="wp-block-group na-foot__col na-foot__col--brand"><!-- wp:html -->
<a class="na-brand na-brand--foot" href="/"><svg class="na-mark" width="26" height="26" viewBox="0 0 26 26" fill="none" aria-hidden="true" focusable="false"><circle cx="5" cy="6" r="2.4" fill="currentColor"/><circle cx="20" cy="5" r="2.4" fill="currentColor" fill-opacity=".5"/><circle cx="12" cy="14" r="3" fill="currentColor"/><circle cx="21" cy="20" r="2.4" fill="#B7793F"/><circle cx="5" cy="21" r="2.4" fill="currentColor" fill-opacity=".5"/><path d="M5 6 12 14 20 5M12 14 21 20M12 14 5 21" stroke="currentColor" stroke-opacity=".5" stroke-width="1"/></svg><span class="na-brand__name">Narau Academy</span></a>
<!-- /wp:html --><!-- wp:paragraph {"className":"na-foot__text"} -->
<p class="na-foot__text">A six-week instructional design certificate for corporate learning teams.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"na-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group na-foot__col"><!-- wp:paragraph {"className":"na-foot__h"} -->
<p class="na-foot__h">Harbour Mill</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-foot__t"} -->
<p class="na-foot__t">3rd floor, 41 Canal Row, Alderport</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-foot__t"} -->
<p class="na-foot__t">Online sessions on the same schedule</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"na-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group na-foot__col"><!-- wp:paragraph {"className":"na-foot__h"} -->
<p class="na-foot__h">Hours</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-foot__t"} -->
<p class="na-foot__t">Office Mon–Thu 09:00–17:30, Fri 09:00–13:00 (CET)</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-foot__t"} -->
<p class="na-foot__t">Live sessions Tue &amp; Thu 15:00–17:00 CET</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"na-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group na-foot__col"><!-- wp:paragraph {"className":"na-foot__h"} -->
<p class="na-foot__h">Pages</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-foot__a"} -->
<p class="na-foot__a"><a href="/certificate/">Certificate</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-foot__a"} -->
<p class="na-foot__a"><a href="/modules/">Modules</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-foot__a"} -->
<p class="na-foot__a"><a href="/critiques/">Studio critiques</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-foot__a"} -->
<p class="na-foot__a"><a href="/fees/">Fees</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-foot__a"} -->
<p class="na-foot__a"><a href="/facilitators/">Facilitators</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-foot__a"} -->
<p class="na-foot__a"><a href="/notes/">Notes</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-foot__a"} -->
<p class="na-foot__a"><a href="/newsletter/">Newsletter</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-foot__a"} -->
<p class="na-foot__a"><a href="/contact/">Contact</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"na-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group na-foot__col"><!-- wp:paragraph {"className":"na-foot__h"} -->
<p class="na-foot__h">Write or call</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-foot__t"} -->
<p class="na-foot__t"><a href="mailto:cohorts@narau-academy.example">cohorts@narau-academy.example</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-foot__t"} -->
<p class="na-foot__t"><a href="mailto:studio@narau-academy.example">studio@narau-academy.example</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-foot__t"} -->
<p class="na-foot__t">+00 20 7000 4180</p>
<!-- /wp:paragraph --><!-- wp:html -->
<nav class="na-lang-list" aria-label="Language"><ul><?php foreach ( array( 'en', 'zh-TW', 'ja', 'fr', 'de' ) as $na_code ) : ?>
<li><a href="<?php echo esc_url( narau_academy_url( $na_code ) ); ?>" lang="<?php echo esc_attr( $na_code ); ?>"><?php echo esc_html( narau_academy_t( 'lang_' . $na_code ) ); ?></a></li>
<?php endforeach; ?></ul></nav>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"na-foot__bar","layout":{"type":"default"}} -->
<div class="wp-block-group na-foot__bar"><!-- wp:paragraph {"className":"na-foot__legal"} -->
<p class="na-foot__legal">© 2026 Narau Academy · Alderport · <a href="/privacy/">Privacy</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-foot__legal"} -->
<p class="na-foot__legal">Founded 2017 · Cohorts 9 Feb, 20 Apr, 14 Sep, 9 Nov 2027</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
