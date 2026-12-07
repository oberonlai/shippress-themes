<?php
/**
 * Title: Home: request band with framed photo and form
 * Slug: sakiyomi-partners/front-request
 * Categories: sakiyomi-partners
 * Keywords: consulting, account-based marketing
 * Viewport Width: 1440
 * Description: Charcoal band: a rim-framed portrait photograph beside a headline, three check lines, the contact form slot with a mail-button fallback and a reply-time note.
 */
?>
<!-- wp:group {"className":"sk-sec sk-request","tagName":"section","anchor":"request","align":"full","layout":{"type":"default"}} -->
<section id="request" class="wp-block-group alignfull sk-sec sk-request"><!-- wp:group {"className":"sk-request__in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-request__in"><!-- wp:group {"className":"sk-request__l","layout":{"type":"default"}} -->
<div class="wp-block-group sk-request__l"><!-- wp:group {"className":"sk-frame sk-frame--window sk-frame--dark","layout":{"type":"default"}} -->
<div class="wp-block-group sk-frame sk-frame--window sk-frame--dark"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sk-photo sk-photo--45"} -->
<figure class="wp-block-image size-full sk-photo sk-photo--45"><img src="<?php echo sakiyomi_partners_img( 'first-pin.webp' ); ?>" alt="<?php echo sakiyomi_partners_a( 'alt_pin' ); ?>"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-request__r","layout":{"type":"default"}} -->
<div class="wp-block-group sk-request__r"><!-- wp:html -->
<div class="sk-bar" aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:heading {"level":2,"className":"sk-h2 sk-h2--dark"} -->
<h2 class="wp-block-heading sk-h2 sk-h2--dark"><?php echo esc_html( sakiyomi_partners_t( 'rq_pre' ) ); ?> <mark class="sk-key"><?php echo esc_html( sakiyomi_partners_t( 'rq_k' ) ); ?></mark><?php echo esc_html( sakiyomi_partners_t( 'rq_post' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sk-p"} -->
<p class="sk-p"><?php echo esc_html( sakiyomi_partners_t( 'rq_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"sk-checks sk-checks--dark"} -->
<ul class="wp-block-list sk-checks sk-checks--dark"><!-- wp:list-item -->
<li><?php echo esc_html( sakiyomi_partners_t( 'rq_c1' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( sakiyomi_partners_t( 'rq_c2' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( sakiyomi_partners_t( 'rq_c3' ) ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:group {"className":"sk-formslot","layout":{"type":"default"}} -->
<div class="wp-block-group sk-formslot"><?php
ob_start(); ?>
<div class="wp-block-buttons sk-btns"><div class="wp-block-button sk-cta"><a class="wp-block-button__link wp-element-button" href="mailto:maps@sakiyomi-partners.example?subject=<?php echo rawurlencode( sakiyomi_partners_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( sakiyomi_partners_t( 'cta_request' ) ); ?></a></div></div>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"sk-note sk-note--dark"} -->
<p class="sk-note sk-note--dark"><?php echo esc_html( sakiyomi_partners_t( 'rq_note' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
