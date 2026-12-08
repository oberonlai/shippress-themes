<?php
/**
 * Title: Footer: studio details and links
 * Slug: ajiwai-pictures/footer-main
 * Categories: ajiwai-pictures
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ink footer: studio text, links to the pages, address and hours, language list.
 */
?>
<!-- wp:group {"className":"aj-footer","layout":{"type":"default"},"align":"full"} -->
<div class="wp-block-group alignfull aj-footer"><!-- wp:group {"className":"aj-wrap aj-foot__in","layout":{"type":"default"}} -->
<div class="wp-block-group aj-wrap aj-foot__in"><!-- wp:group {"className":"aj-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group aj-foot__grid"><!-- wp:group {"className":"aj-foot__col aj-foot__col--brand","layout":{"type":"default"}} -->
<div class="wp-block-group aj-foot__col aj-foot__col--brand"><!-- wp:html -->
<a class="aj-brand aj-brand--foot" href="/"><svg class="aj-mark" width="18" height="26" viewBox="0 0 14 20" fill="none" aria-hidden="true" focusable="false"><rect x="0.75" y="0.75" width="12.5" height="18.5" stroke="currentColor" stroke-width="1.5"/><circle cx="7" cy="10" r="2.5" fill="#CC0700"/></svg><span class="aj-brand__name">Ajiwai Pictures</span></a>
<!-- /wp:html --><!-- wp:paragraph {"className":"aj-foot__text"} -->
<p class="aj-foot__text">An independent food photography studio for restaurant groups. Printed lookbooks, one plate at a time, in your own kitchens and your own light.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group aj-foot__col"><!-- wp:paragraph {"className":"aj-foot__h"} -->
<p class="aj-foot__h">Studio</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-foot__a"} -->
<p class="aj-foot__a"><a href="/about/">About</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-foot__a"} -->
<p class="aj-foot__a"><a href="/lookbooks/">Lookbooks</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-foot__a"} -->
<p class="aj-foot__a"><a href="/kitchen-day/">A kitchen day</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-foot__a"} -->
<p class="aj-foot__a"><a href="/rates/">Rates &amp; terms</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-foot__a"} -->
<p class="aj-foot__a"><a href="/notes/">Notes</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group aj-foot__col"><!-- wp:paragraph {"className":"aj-foot__h"} -->
<p class="aj-foot__h">Book</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-foot__a"} -->
<p class="aj-foot__a"><a href="/contact/">Book a kitchen day</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-foot__a"} -->
<p class="aj-foot__a"><a href="/newsletter/">The letter</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-foot__a"} -->
<p class="aj-foot__a"><a href="/privacy/">Privacy</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-foot__a"} -->
<p class="aj-foot__a"><a href="/terms/">Terms</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group aj-foot__col"><!-- wp:paragraph {"className":"aj-foot__h"} -->
<p class="aj-foot__h">Visit</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-foot__a"} -->
<p class="aj-foot__a">14 Quay Lane, Porthaven</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-foot__a"} -->
<p class="aj-foot__a">Tue–Fri 09:00–17:00</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-foot__a"} -->
<p class="aj-foot__a">Kitchen days Mon–Sat, by booking</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-foot__a"} -->
<p class="aj-foot__a"><a href="mailto:hello@ajiwai-pictures.example">hello@ajiwai-pictures.example</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-foot__base","layout":{"type":"default"}} -->
<div class="wp-block-group aj-foot__base"><!-- wp:html -->
<nav class="aj-lang" aria-label="Language"><ul>
<?php foreach ( array( 'en', 'zh-TW', 'ja', 'fr', 'de' ) as $aj_code ) : ?>
<li><a href="<?php echo esc_url( ajiwai_pictures_url( $aj_code ) ); ?>" lang="<?php echo esc_attr( $aj_code ); ?>"><?php echo esc_html( ajiwai_pictures_t( "lang_" . $aj_code ) ); ?></a></li>
<?php endforeach; ?>
</ul></nav>
<!-- /wp:html --><!-- wp:paragraph {"className":"aj-foot__copy"} -->
<p class="aj-foot__copy">© 2026 Ajiwai Pictures. Photographs by the studio.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
