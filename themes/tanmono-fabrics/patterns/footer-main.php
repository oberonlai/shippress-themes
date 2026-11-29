<?php
/**
 * Title: Footer: four columns on night
 * Slug: tanmono-fabrics/footer-main
 * Categories: tanmono-fabrics
 * Viewport Width: 1440
 * Description: A dark footer with the wordmark, address and hours, and three link columns.
 */
?>
<!-- wp:group {"className":"tf-foot","layout":{"type":"default"}} -->
<div class="wp-block-group tf-foot"><!-- wp:group {"className":"tf-wrap tf-foot__in","layout":{"type":"default"}} -->
<div class="wp-block-group tf-wrap tf-foot__in"><!-- wp:group {"className":"tf-foot__brand","layout":{"type":"default"}} -->
<div class="wp-block-group tf-foot__brand"><!-- wp:html -->
<p class="tf-foot__logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( tanmono_fabrics_t( 'logo' ) ); ?></a></p><p class="tf-foot__tag"><?php echo esc_html( tanmono_fabrics_t( 'ft_tag' ) ); ?></p>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"tf-foot__cols","layout":{"type":"default"}} -->
<div class="wp-block-group tf-foot__cols"><!-- wp:html -->
<div class="tf-fcol"><h2 class="tf-fh"><?php echo esc_html( tanmono_fabrics_t( 'ft_addr_h' ) ); ?></h2><p><?php echo esc_html( tanmono_fabrics_t( 'ct_addr' ) ); ?></p><p><?php echo esc_html( tanmono_fabrics_t( 'ft_hours1' ) ); ?><br><?php echo esc_html( tanmono_fabrics_t( 'ft_hours2' ) ); ?><br><?php echo esc_html( tanmono_fabrics_t( 'ft_hours3' ) ); ?><br><?php echo esc_html( tanmono_fabrics_t( 'ft_hours4' ) ); ?></p></div>
<!-- /wp:html -->

<!-- wp:html -->
<div class="tf-fcol"><h2 class="tf-fh"><?php echo esc_html( tanmono_fabrics_t( 'ft_cloth_h' ) ); ?></h2><ul class="tf-flist"><li><a href="<?php echo esc_url( home_url( '/#on-the-table' ) ); ?>"><?php echo esc_html( tanmono_fabrics_t( 'ft_l_wool' ) ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/#on-the-table' ) ); ?>"><?php echo esc_html( tanmono_fabrics_t( 'ft_l_linen' ) ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/#on-the-table' ) ); ?>"><?php echo esc_html( tanmono_fabrics_t( 'ft_l_silk' ) ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/#on-the-table' ) ); ?>"><?php echo esc_html( tanmono_fabrics_t( 'ft_l_cotton' ) ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/#on-the-table' ) ); ?>"><?php echo esc_html( tanmono_fabrics_t( 'ft_l_bolt' ) ); ?></a></li></ul></div>
<!-- /wp:html -->

<!-- wp:html -->
<div class="tf-fcol"><h2 class="tf-fh"><?php echo esc_html( tanmono_fabrics_t( 'ft_shop_h' ) ); ?></h2><ul class="tf-flist"><li><a href="<?php echo esc_url( home_url( '/#cutting' ) ); ?>"><?php echo esc_html( tanmono_fabrics_t( 'ft_l_cut' ) ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/#prices' ) ); ?>"><?php echo esc_html( tanmono_fabrics_t( 'ft_l_price' ) ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/#counter' ) ); ?>"><?php echo esc_html( tanmono_fabrics_t( 'ft_l_counter' ) ); ?></a></li></ul></div>
<!-- /wp:html -->

<!-- wp:html -->
<div class="tf-fcol"><h2 class="tf-fh"><?php echo esc_html( tanmono_fabrics_t( 'ft_jr_h' ) ); ?></h2><ul class="tf-flist"><li><a href="<?php echo esc_url( home_url( '/journal/' ) ); ?>"><?php echo esc_html( tanmono_fabrics_t( 'ft_l_all' ) ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/#letter' ) ); ?>"><?php echo esc_html( tanmono_fabrics_t( 'ft_l_letter' ) ); ?></a></li></ul></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"tf-wrap tf-foot__base","layout":{"type":"default"}} -->
<div class="wp-block-group tf-wrap tf-foot__base"><!-- wp:paragraph {"className":"tf-copy"} -->
<p class="tf-copy"><?php echo esc_html( tanmono_fabrics_t( 'ft_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
