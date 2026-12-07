<?php
/**
 * Title: Footer: four columns on ink
 * Slug: sakiyomi-partners/footer-main
 * Categories: sakiyomi-partners
 * Keywords: consulting, account-based marketing
 * Viewport Width: 1440
 * Inserter: no
 * Description: Ink footer: wordmark and description, address and hours, page links, legal links and the request address.
 */
?>
<!-- wp:group {"className":"sk-f","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sk-f"><!-- wp:group {"className":"sk-f__cols","layout":{"type":"default"}} -->
<div class="wp-block-group sk-f__cols"><!-- wp:group {"className":"sk-f__col sk-f__col--brand","layout":{"type":"default"}} -->
<div class="wp-block-group sk-f__col sk-f__col--brand"><!-- wp:html -->
<a class="sk-brand sk-brand--f" href="<?php echo sakiyomi_partners_url( '/' ); ?>"><svg class="sk-mark" viewBox="0 0 22 22" width="22" height="22" aria-hidden="true" focusable="false"><rect x="0" y="0" width="6" height="6" fill="#FF6A5C"/><rect x="8" y="8" width="6" height="6" fill="#FF6A5C"/><rect x="16" y="16" width="6" height="6" fill="#FF6A5C"/></svg><span class="sk-brand__t"><?php echo esc_html( sakiyomi_partners_t( 'wm' ) ); ?></span></a>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"sk-f__p"} -->
<p class="sk-f__p"><?php echo esc_html( sakiyomi_partners_t( 'f_desc' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-f__col","layout":{"type":"default"}} -->
<div class="wp-block-group sk-f__col"><!-- wp:paragraph {"className":"sk-f__h"} -->
<p class="sk-f__h"><?php echo esc_html( sakiyomi_partners_t( 'f_visit' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-f__p"} -->
<p class="sk-f__p"><?php echo esc_html( sakiyomi_partners_t( 'f_addr1' ) ); ?><br><?php echo esc_html( sakiyomi_partners_t( 'f_addr2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-f__p"} -->
<p class="sk-f__p"><?php echo esc_html( sakiyomi_partners_t( 'f_tram' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-f__h sk-f__h--gap"} -->
<p class="sk-f__h sk-f__h--gap"><?php echo esc_html( sakiyomi_partners_t( 'f_hours' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-f__p"} -->
<p class="sk-f__p"><?php echo esc_html( sakiyomi_partners_t( 'f_h1' ) ); ?><br><?php echo esc_html( sakiyomi_partners_t( 'f_h2' ) ); ?><br><?php echo esc_html( sakiyomi_partners_t( 'f_h3' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-f__col","layout":{"type":"default"}} -->
<div class="wp-block-group sk-f__col"><!-- wp:paragraph {"className":"sk-f__h"} -->
<p class="sk-f__h"><?php echo esc_html( sakiyomi_partners_t( 'f_pages' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:navigation {"overlayMenu":"never","className":"sk-fnav","ariaLabel":"<?php echo esc_attr( sakiyomi_partners_t( 'f_pages' ) ); ?>","layout":{"type":"flex","orientation":"vertical"}} --><!-- wp:navigation-link {"label":"<?php echo esc_attr( sakiyomi_partners_t( 'f_about' ) ); ?>","url":"<?php echo sakiyomi_partners_url( '/about/' ); ?>","kind":"custom"} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( sakiyomi_partners_t( 'f_method' ) ); ?>","url":"<?php echo sakiyomi_partners_url( '/method/' ); ?>","kind":"custom"} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( sakiyomi_partners_t( 'f_cases' ) ); ?>","url":"<?php echo sakiyomi_partners_url( '/cases/' ); ?>","kind":"custom"} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( sakiyomi_partners_t( 'f_fees' ) ); ?>","url":"<?php echo sakiyomi_partners_url( '/fees/' ); ?>","kind":"custom"} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( sakiyomi_partners_t( 'f_request' ) ); ?>","url":"<?php echo sakiyomi_partners_url( '/request/' ); ?>","kind":"custom"} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( sakiyomi_partners_t( 'f_notes' ) ); ?>","url":"<?php echo sakiyomi_partners_url( '/notes/' ); ?>","kind":"custom"} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( sakiyomi_partners_t( 'f_briefing' ) ); ?>","url":"<?php echo sakiyomi_partners_url( '/newsletter/' ); ?>","kind":"custom"} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( sakiyomi_partners_t( 'f_contact' ) ); ?>","url":"<?php echo sakiyomi_partners_url( '/contact/' ); ?>","kind":"custom"} /--><!-- /wp:navigation -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-f__col","layout":{"type":"default"}} -->
<div class="wp-block-group sk-f__col"><!-- wp:paragraph {"className":"sk-f__h"} -->
<p class="sk-f__h"><?php echo esc_html( sakiyomi_partners_t( 'f_legal' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:navigation {"overlayMenu":"never","className":"sk-fnav","ariaLabel":"<?php echo esc_attr( sakiyomi_partners_t( 'f_legal' ) ); ?>","layout":{"type":"flex","orientation":"vertical"}} --><!-- wp:navigation-link {"label":"<?php echo esc_attr( sakiyomi_partners_t( 'f_privacy' ) ); ?>","url":"<?php echo sakiyomi_partners_url( '/privacy/' ); ?>","kind":"custom"} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( sakiyomi_partners_t( 'f_terms' ) ); ?>","url":"<?php echo sakiyomi_partners_url( '/terms/' ); ?>","kind":"custom"} /--><!-- /wp:navigation -->
<!-- wp:paragraph {"className":"sk-f__p sk-f__p--gap"} -->
<p class="sk-f__p sk-f__p--gap"><a href="mailto:maps@sakiyomi-partners.example"><?php echo esc_html( sakiyomi_partners_t( 'f_mail' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-f__p"} -->
<p class="sk-f__p"><?php echo esc_html( sakiyomi_partners_t( 'f_reply' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-f__bottom","layout":{"type":"default"}} -->
<div class="wp-block-group sk-f__bottom"><!-- wp:paragraph {"className":"sk-f__copy"} -->
<p class="sk-f__copy"><?php echo esc_html( sakiyomi_partners_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
