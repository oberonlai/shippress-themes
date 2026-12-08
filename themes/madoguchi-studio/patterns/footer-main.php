<?php
/**
 * Title: Footer: studio details
 * Slug: madoguchi-studio/footer-main
 * Categories: madoguchi-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Footer with the wayfinding stripe as its top rule and four columns: the studio and address, studio hours, links, and contact with the language links.
 */
?>
<!-- wp:group {"align":"full","className":"md-footer","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull md-footer"><!-- wp:group {"className":"md-stripe md-stripe--footer","layout":{"type":"default"}} -->
<div class="wp-block-group md-stripe md-stripe--footer"></div>
<!-- /wp:group --><!-- wp:group {"className":"md-footer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group md-footer__grid"><!-- wp:group {"className":"md-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group md-footer__col"><!-- wp:paragraph {"className":"md-footer__brand"} -->
<p class="md-footer__brand">Madoguchi Studio</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"md-footer__text"} -->
<p class="md-footer__text">A service design studio for municipal permit offices.<br>Studio 3, Wharf Office Building<br>9 Ferrier Lane, Calderport</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"md-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group md-footer__col"><!-- wp:paragraph {"className":"md-eyebrow"} -->
<p class="md-eyebrow">Studio hours</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"md-footer__text"} -->
<p class="md-footer__text">Mon–Thu 09:00–17:30<br>Fri 09:00–15:00<br>Closed weekends and public holidays. Visits by appointment.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"md-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group md-footer__col"><!-- wp:paragraph {"className":"md-eyebrow"} -->
<p class="md-eyebrow">The studio</p>
<!-- /wp:paragraph --><!-- wp:list {"className":"md-footer__links"} -->
<ul class="wp-block-list md-footer__links"><!-- wp:list-item -->
<li><a href="/people/">People</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/start/">Start a discovery</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/newsletter/">Newsletter</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/contact/">Contact</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/journal/">Journal</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --><!-- wp:group {"className":"md-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group md-footer__col"><!-- wp:paragraph {"className":"md-eyebrow"} -->
<p class="md-eyebrow">Write or call</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"md-footer__text"} -->
<p class="md-footer__text"><a href="mailto:hello@madoguchi-studio.example">hello@madoguchi-studio.example</a><br><a href="mailto:start@madoguchi-studio.example">start@madoguchi-studio.example</a><br>+00 20 7946 0388</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"md-footer__lang"} -->
<p class="md-footer__lang"><a href="<?php echo madoguchi_studio_url( 'en' ); ?>"><?php echo esc_html( madoguchi_studio_t( 'lang_en' ) ); ?></a> · <a href="<?php echo madoguchi_studio_url( 'zh-TW' ); ?>"><?php echo esc_html( madoguchi_studio_t( 'lang_zh-TW' ) ); ?></a> · <a href="<?php echo madoguchi_studio_url( 'ja' ); ?>"><?php echo esc_html( madoguchi_studio_t( 'lang_ja' ) ); ?></a> · <a href="<?php echo madoguchi_studio_url( 'fr' ); ?>"><?php echo esc_html( madoguchi_studio_t( 'lang_fr' ) ); ?></a> · <a href="<?php echo madoguchi_studio_url( 'de' ); ?>"><?php echo esc_html( madoguchi_studio_t( 'lang_de' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"md-footer__base","layout":{"type":"default"}} -->
<div class="wp-block-group md-footer__base"><!-- wp:paragraph {"className":"md-footer__copy"} -->
<p class="md-footer__copy">© Madoguchi Studio · Calderport</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
