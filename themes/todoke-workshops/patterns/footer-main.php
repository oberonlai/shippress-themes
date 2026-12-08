<?php
/**
 * Title: Footer: address, hours and links
 * Slug: todoke-workshops/footer-main
 * Categories: todoke-workshops
 * Inserter: no
 * Viewport Width: 1440
 * Description: Deep sage footer with the room address and hours, page links, contact lines and the language list.
 */
?>
<!-- wp:group {"className":"td-footer","layout":{"type":"default"},"align":"full"} -->
<div class="wp-block-group alignfull td-footer"><!-- wp:group {"className":"td-foot__in","layout":{"type":"default"}} -->
<div class="wp-block-group td-foot__in"><!-- wp:group {"className":"td-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group td-foot__grid"><!-- wp:group {"className":"td-foot__col td-foot__col--brand","layout":{"type":"default"}} -->
<div class="wp-block-group td-foot__col td-foot__col--brand"><!-- wp:html -->
<a class="td-brand td-brand--foot" href="/"><svg class="td-mark" width="22" height="22" viewBox="0 0 22 22" fill="none" aria-hidden="true" focusable="false"><rect x="1" y="1" width="15" height="15" stroke="currentColor" stroke-width="1.5"/><rect x="9" y="9" width="12" height="12" fill="currentColor" fill-opacity=".18" stroke="currentColor" stroke-width="1.5"/><rect x="13" y="1" width="6" height="6" fill="#A9D44B"/></svg><span class="td-brand td-brand--foot__name">Todoke Workshops</span></a>
<!-- /wp:html --><!-- wp:paragraph {"className":"td-foot__text"} -->
<p class="td-foot__text">Accessibility workshops for in-house design-system teams.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"td-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group td-foot__col"><!-- wp:paragraph {"className":"td-foot__h"} -->
<p class="td-foot__h">Room 3</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"td-foot__t"} -->
<p class="td-foot__t">22 Weaver’s Quay, Aldmere</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"td-foot__t"} -->
<p class="td-foot__t">Workshop room Tue–Fri 08:30–17:30</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"td-foot__t"} -->
<p class="td-foot__t">Office Mon–Fri 09:00–17:00</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"td-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group td-foot__col"><!-- wp:paragraph {"className":"td-foot__h"} -->
<p class="td-foot__h">Pages</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"td-foot__a"} -->
<p class="td-foot__a"><a href="/programme/">Programme</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"td-foot__a"} -->
<p class="td-foot__a"><a href="/cohorts/">Cohorts</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"td-foot__a"} -->
<p class="td-foot__a"><a href="/fees/">Fees</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"td-foot__a"} -->
<p class="td-foot__a"><a href="/venue/">Venue &amp; access</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"td-foot__a"} -->
<p class="td-foot__a"><a href="/journal/">Journal</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"td-foot__a"} -->
<p class="td-foot__a"><a href="/newsletter/">Newsletter</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"td-foot__a"} -->
<p class="td-foot__a"><a href="/contact/">Contact</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"td-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group td-foot__col"><!-- wp:paragraph {"className":"td-foot__h"} -->
<p class="td-foot__h">Write or call</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"td-foot__t"} -->
<p class="td-foot__t"><a href="mailto:hello@todoke-workshops.example">hello@todoke-workshops.example</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"td-foot__t"} -->
<p class="td-foot__t"><a href="mailto:cohorts@todoke-workshops.example">cohorts@todoke-workshops.example</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"td-foot__t"} -->
<p class="td-foot__t">+00 20 7946 0412</p>
<!-- /wp:paragraph --><!-- wp:html -->
<nav class="td-lang-list" aria-label="Language"><ul><?php foreach ( array( 'en', 'zh-TW', 'ja', 'fr', 'de' ) as $td_code ) : ?>
<li><a href="<?php echo esc_url( todoke_workshops_url( $td_code ) ); ?>" lang="<?php echo esc_attr( $td_code ); ?>"><?php echo esc_html( todoke_workshops_t( 'lang_' . $td_code ) ); ?></a></li>
<?php endforeach; ?></ul></nav>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"td-foot__bar","layout":{"type":"default"}} -->
<div class="wp-block-group td-foot__bar"><!-- wp:paragraph {"className":"td-foot__legal"} -->
<p class="td-foot__legal">© 2026 Todoke Workshops · Aldmere</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"td-foot__legal"} -->
<p class="td-foot__legal">Every text colour on this site passes WCAG 2.2 AA</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
