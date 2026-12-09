<?php
/**
 * Title: Header: wordmark on the navy slab, split menu, language switch
 * Slug: tsuzuri-partners/header-main
 * Categories: tsuzuri-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Transparent header laid over the page head: white wordmark on a tilted navy slab at the left, one menu at the right, EN/ZH/JA/FR/DE switch, and the fixed Start here tag.
 */
?>
<!-- wp:group {"align":"full","className":"tp-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tp-header"><!-- wp:html -->
<span class="tp-header__slab" aria-hidden="true"></span>
<!-- /wp:html --><!-- wp:group {"className":"tp-header__in","layout":{"type":"default"}} -->
<div class="wp-block-group tp-header__in"><!-- wp:html -->
<a class="tp-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><svg class="tp-brand__mark" aria-hidden="true" viewBox="0 0 22 22" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round"><path d="M2 4h18v14H2z"/><path d="M2 4l9 7 9-7"/><path d="M5 15h3M10 15h2" stroke-dasharray="2 2"/></svg><span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span></a>
<!-- /wp:html --><!-- wp:group {"className":"tp-header__r","layout":{"type":"default"}} -->
<div class="wp-block-group tp-header__r"><!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"ink","overlayTextColor":"white","className":"tp-nav","layout":{"type":"flex","orientation":"horizontal"}} /--><!-- wp:html -->
<nav class="tp-lang" aria-label="<?php echo tp_a( 'lang_label' ); ?>"><?php foreach ( array( 'en' => 'EN', 'zh-TW' => 'ZH', 'ja' => 'JA', 'fr' => 'FR', 'de' => 'DE' ) as $code => $short ) : ?><a href="<?php echo esc_url( tp_url( $code ) ); ?>" lang="<?php echo esc_attr( $code ); ?>"<?php echo tp_lang() === $code ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $short ); ?></a><?php endforeach; ?></nav>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:html -->
<a class="tp-tag" href="/audit/" aria-label="<?php echo tp_a( 'tag_aria' ); ?>"><svg class="tp-tag__curl" aria-hidden="true" viewBox="0 0 90 120" width="90" height="120" fill="none" stroke="#F5BD1F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M70 112C20 100 8 56 40 34c14-10 26-8 30 4s-12 18-22 4c-4-6-2-14 6-18"/><path d="M52 14l4 10 10-4"/></svg><span class="tp-tag__label"><?php echo esc_html( tp_t( 'tag_start_here' ) ); ?></span></a>
<!-- /wp:html -->
