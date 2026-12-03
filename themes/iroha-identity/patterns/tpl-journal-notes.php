<?php
/**
 * Title: Template: journal notes
 * Slug: iroha-identity/tpl-journal-notes
 * Categories: iroha-identity
 * Keywords: studio, identity, naming
 * Viewport Width: 1440
 * Description: Journal listing: two short passages under the list
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ii-sec ii-sec--tight ii-passages","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ii-sec ii-sec--tight ii-passages"><!-- wp:group {"className":"ii-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ii-wrap"><!-- wp:group {"className":"ii-passage sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ii-passage sp-reveal sp-reveal--up"><!-- wp:group {"className":"ii-passage__l","layout":{"type":"default"}} -->
<div class="wp-block-group ii-passage__l"><!-- wp:heading {"level":2,"className":"ii-passage__h"} -->
<h2 class="wp-block-heading ii-passage__h"><?php echo esc_html( iroha_identity_t( 'pg_journal_s1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-passage__r","layout":{"type":"default"}} -->
<div class="wp-block-group ii-passage__r"><!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'pg_journal_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'pg_journal_s1_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-passage sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ii-passage sp-reveal sp-reveal--up"><!-- wp:group {"className":"ii-passage__l","layout":{"type":"default"}} -->
<div class="wp-block-group ii-passage__l"><!-- wp:heading {"level":2,"className":"ii-passage__h"} -->
<h2 class="wp-block-heading ii-passage__h"><?php echo esc_html( iroha_identity_t( 'pg_journal_s2_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-passage__r","layout":{"type":"default"}} -->
<div class="wp-block-group ii-passage__r"><!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'pg_journal_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'pg_journal_s2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
