<?php
/**
 * Title: Header: wordmark, one menu and language switch
 * Slug: keisho-advisors/header-main
 * Categories: keisho-advisors
 * Inserter: no
 * Viewport Width: 1440
 * Description: Fixed white 86px top bar with no rule: the two-squares mark and wordmark at the left, one centred menu, and the language switcher (globe, code, crimson chevron) at the right. No header button.
 */
?>
<!-- wp:group {"align":"full","className":"kd-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kd-header"><!-- wp:group {"className":"kd-header__in","layout":{"type":"default"}} -->
<div class="wp-block-group kd-header__in"><!-- wp:group {"className":"kd-brand","layout":{"type":"default"}} -->
<div class="wp-block-group kd-brand"><!-- wp:html -->
<svg class="kd-mark" width="22" height="22" viewBox="0 0 22 22" aria-hidden="true" focusable="false"><rect x="1" y="1" width="13" height="13" fill="none" stroke="#3A4742" stroke-width="2"/><rect x="8" y="8" width="13" height="13" fill="#3A4742"/></svg>
<!-- /wp:html -->
<!-- wp:site-title {"level":0,"className":"kd-brand__t"} /-->
</div>
<!-- /wp:group -->
<!-- wp:navigation {"overlayMenu":"mobile","className":"kd-nav","layout":{"type":"flex","orientation":"horizontal"}} /-->
<!-- wp:group {"className":"kd-header__r","layout":{"type":"default"}} -->
<div class="wp-block-group kd-header__r"><!-- wp:html -->
<details class="kd-lang"><summary class="kd-lang__btn" aria-label="<?php echo keisho_advisors_a( 'lang_label' ); ?>"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true" focusable="false"><circle cx="10" cy="10" r="8.25" stroke="currentColor" stroke-width="1.3"/><path d="M1.8 10h16.4M10 1.8c2.4 2.3 3.4 5 3.4 8.2s-1 5.9-3.4 8.2c-2.4-2.3-3.4-5-3.4-8.2s1-5.9 3.4-8.2z" stroke="currentColor" stroke-width="1.3"/></svg><span><?php echo esc_html( strtoupper( substr( keisho_advisors_lang(), 0, 2 ) ) ); ?></span><svg class="kd-lang__chev" width="10" height="6" viewBox="0 0 10 6" fill="none" aria-hidden="true" focusable="false"><path d="M1 1l4 4 4-4" stroke="#B61A37" stroke-width="1.6"/></svg></summary><nav class="kd-lang-list" aria-label="<?php echo keisho_advisors_a( 'lang_label' ); ?>"><?php foreach ( array( 'en' => 'EN', 'zh-TW' => 'ZH', 'ja' => 'JA', 'fr' => 'FR', 'de' => 'DE' ) as $code => $short ) : ?><a href="<?php echo esc_url( keisho_advisors_url( $code ) ); ?>" lang="<?php echo esc_attr( $code ); ?>"<?php echo keisho_advisors_lang() === $code ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $short ); ?></a><?php endforeach; ?></nav></details>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
