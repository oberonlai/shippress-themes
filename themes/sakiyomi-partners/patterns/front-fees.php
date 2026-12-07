<?php
/**
 * Title: Home: fixed-fee table
 * Slug: sakiyomi-partners/front-fees
 * Categories: sakiyomi-partners
 * Keywords: consulting, account-based marketing
 * Viewport Width: 1440
 * Description: White section: headline with one key phrase, one line, a six-row fee table that stacks on phones and a payment note.
 */
?>
<!-- wp:group {"className":"sk-sec sk-fees","tagName":"section","anchor":"fees","align":"full","layout":{"type":"default"}} -->
<section id="fees" class="wp-block-group alignfull sk-sec sk-fees"><!-- wp:group {"className":"sk-fees__in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-fees__in"><!-- wp:html -->
<div class="sk-bar" aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:heading {"level":2,"className":"sk-h2"} -->
<h2 class="wp-block-heading sk-h2"><?php echo esc_html( sakiyomi_partners_t( 'fe_pre' ) ); ?> <mark class="sk-key"><?php echo esc_html( sakiyomi_partners_t( 'fe_k' ) ); ?></mark><?php echo esc_html( sakiyomi_partners_t( 'fe_post' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sk-lead"} -->
<p class="sk-lead"><?php echo esc_html( sakiyomi_partners_t( 'fe_line' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:table {"className":"sk-fees-table"} -->
<figure class="wp-block-table sk-fees-table"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( sakiyomi_partners_t( 'th_service' ) ); ?></th><th><?php echo esc_html( sakiyomi_partners_t( 'th_get' ) ); ?></th><th><?php echo esc_html( sakiyomi_partners_t( 'th_timing' ) ); ?></th><th><?php echo esc_html( sakiyomi_partners_t( 'th_fee' ) ); ?></th></tr></thead><tbody><tr class="sk-row--first"><td class="sk-td-s"><?php echo esc_html( sakiyomi_partners_t( 'fe1_a' ) ); ?></td><td class="sk-td-d"><?php echo esc_html( sakiyomi_partners_t( 'fe1_b' ) ); ?></td><td class="sk-td-t"><?php echo esc_html( sakiyomi_partners_t( 'fe1_c' ) ); ?></td><td class="sk-td-f"><?php echo esc_html( sakiyomi_partners_t( 'fe1_d' ) ); ?></td></tr><tr><td class="sk-td-s"><?php echo esc_html( sakiyomi_partners_t( 'fe2_a' ) ); ?></td><td class="sk-td-d"><?php echo esc_html( sakiyomi_partners_t( 'fe2_b' ) ); ?></td><td class="sk-td-t"><?php echo esc_html( sakiyomi_partners_t( 'fe2_c' ) ); ?></td><td class="sk-td-f"><?php echo esc_html( sakiyomi_partners_t( 'fe2_d' ) ); ?></td></tr><tr><td class="sk-td-s"><?php echo esc_html( sakiyomi_partners_t( 'fe3_a' ) ); ?></td><td class="sk-td-d"><?php echo esc_html( sakiyomi_partners_t( 'fe3_b' ) ); ?></td><td class="sk-td-t"><?php echo esc_html( sakiyomi_partners_t( 'fe3_c' ) ); ?></td><td class="sk-td-f"><?php echo esc_html( sakiyomi_partners_t( 'fe3_d' ) ); ?></td></tr><tr><td class="sk-td-s"><?php echo esc_html( sakiyomi_partners_t( 'fe4_a' ) ); ?></td><td class="sk-td-d"><?php echo esc_html( sakiyomi_partners_t( 'fe4_b' ) ); ?></td><td class="sk-td-t"><?php echo esc_html( sakiyomi_partners_t( 'fe4_c' ) ); ?></td><td class="sk-td-f"><?php echo esc_html( sakiyomi_partners_t( 'fe4_d' ) ); ?></td></tr><tr><td class="sk-td-s"><?php echo esc_html( sakiyomi_partners_t( 'fe5_a' ) ); ?></td><td class="sk-td-d"><?php echo esc_html( sakiyomi_partners_t( 'fe5_b' ) ); ?></td><td class="sk-td-t"><?php echo esc_html( sakiyomi_partners_t( 'fe5_c' ) ); ?></td><td class="sk-td-f"><?php echo esc_html( sakiyomi_partners_t( 'fe5_d' ) ); ?></td></tr><tr><td class="sk-td-s"><?php echo esc_html( sakiyomi_partners_t( 'fe6_a' ) ); ?></td><td class="sk-td-d"><?php echo esc_html( sakiyomi_partners_t( 'fe6_b' ) ); ?></td><td class="sk-td-t"><?php echo esc_html( sakiyomi_partners_t( 'fe6_c' ) ); ?></td><td class="sk-td-f"><?php echo esc_html( sakiyomi_partners_t( 'fe6_d' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->
<!-- wp:paragraph {"className":"sk-note"} -->
<p class="sk-note"><?php echo esc_html( sakiyomi_partners_t( 'fe_note' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
