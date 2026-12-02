<?php
/**
 * Title: Template: index / posts page
 * Slug: nobasu-growth/tpl-index
 * Categories: nobasu-growth
 * Keywords: landing, audit
 * Viewport Width: 1440
 * Inserter: no
 * Description: Posts as dated rows with category and tag chips under a photo head window.
 */
?>
<!-- wp:group {"className":"nb-main","tagName":"main","layout":{"type":"default"}} -->
<main class="wp-block-group nb-main"><!-- wp:group {"className":"nb-ph","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nb-ph"><!-- wp:group {"className":"nb-ph__win","layout":{"type":"default"}} -->
<div class="wp-block-group nb-ph__win"><!-- wp:group {"className":"nb-ph__text","layout":{"type":"default"}} -->
<div class="wp-block-group nb-ph__text"><!-- wp:paragraph {"className":"nb-chip nb-chip--dark"} -->
<p class="nb-chip nb-chip--dark"><?php echo esc_html( nobasu_growth_t( 'news_chip' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"nb-h1 nb-h1--ph"} -->
<h1 class="wp-block-heading nb-h1 nb-h1--ph"><?php echo esc_html( nobasu_growth_t( 'news_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nb-ph__sub"} -->
<p class="nb-ph__sub"><?php echo esc_html( nobasu_growth_t( 'news_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"nb-ph__photo","layout":{"type":"default"}} -->
<div class="wp-block-group nb-ph__photo"><!-- wp:group {"className":"nb-ph__clip","layout":{"type":"default"}} -->
<div class="wp-block-group nb-ph__clip"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"nb-ph__img nb-ph__img--p08"} -->
<figure class="wp-block-image size-full nb-ph__img nb-ph__img--p08"><img src="<?php echo nobasu_growth_img( 'p08-street.webp' ); ?>" alt="<?php echo nobasu_growth_a( 'alt_p08' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:html -->
<svg class="nb-br nb-br--tr nb-br--ph2" viewBox="0 0 64 48" width="64" height="48" fill="none" stroke="#0B8F62" stroke-width="8" stroke-linecap="butt" aria-hidden="true" focusable="false"><path d="M4 48V4h60"/></svg><svg class="nb-br nb-br--br nb-br--ph2" viewBox="0 0 64 48" width="64" height="48" fill="none" stroke="#0B8F62" stroke-width="8" stroke-linecap="butt" aria-hidden="true" focusable="false"><path d="M4 48V4h60"/></svg>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:html -->
<svg class="nb-br nb-br--tl nb-br--ph2 nb-br--pn" viewBox="0 0 64 48" width="64" height="48" fill="none" stroke="#0B8F62" stroke-width="8" stroke-linecap="butt" aria-hidden="true" focusable="false"><path d="M4 48V4h60"/></svg><svg class="nb-br nb-br--bl nb-br--ph2 nb-br--pn" viewBox="0 0 64 48" width="64" height="48" fill="none" stroke="#0B8F62" stroke-width="8" stroke-linecap="butt" aria-hidden="true" focusable="false"><path d="M4 48V4h60"/></svg>
<!-- /wp:html --><!-- wp:paragraph {"className":"nb-tab-s nb-tab-s--ph"} -->
<p class="nb-tab-s nb-tab-s--ph"><?php echo esc_html( nobasu_growth_t( 'news_tab' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"nb-sec nb-sec--in nb-news1","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nb-sec nb-sec--in nb-news1"><!-- wp:group {"className":"nb-in","layout":{"type":"default"}} -->
<div class="wp-block-group nb-in"><!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"nb-plist","layout":{"type":"default"}} -->
<div class="wp-block-query nb-plist"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"nb-prow","layout":{"type":"default"}} -->
<div class="wp-block-group nb-prow"><!-- wp:post-date {"className":"nb-prow__d"} /-->

<!-- wp:group {"className":"nb-prow__c","layout":{"type":"default"}} -->
<div class="wp-block-group nb-prow__c"><!-- wp:post-terms {"term":"category","className":"nb-chip"} /-->

<!-- wp:post-terms {"term":"post_tag","className":"nb-chip nb-chip--tag"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"isLink":true,"level":3,"className":"nb-prow__h"} /-->

<!-- wp:html -->
<span class="nb-prow__arr" aria-hidden="true"><svg class="nb-ar" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( nobasu_growth_t( 'nothing' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"nb-sec nb-sec--in nb-news2 nb-sec--band","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nb-sec nb-sec--in nb-news2 nb-sec--band"><!-- wp:group {"className":"nb-in","layout":{"type":"default"}} -->
<div class="wp-block-group nb-in"><!-- wp:group {"className":"nb-g66 nb-g66--top","layout":{"type":"default"}} -->
<div class="wp-block-group nb-g66 nb-g66--top"><!-- wp:group {"className":"nb-about__col sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group nb-about__col sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"nb-h2 nb-h2--in"} -->
<h2 class="wp-block-heading nb-h2 nb-h2--in"><?php echo esc_html( nobasu_growth_t( 'news_s1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nb-body"} -->
<p class="nb-body"><?php echo esc_html( nobasu_growth_t( 'news_s1_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"nb-about__col sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group nb-about__col sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"nb-h2 nb-h2--in"} -->
<h2 class="wp-block-heading nb-h2 nb-h2--in"><?php echo esc_html( nobasu_growth_t( 'news_s2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nb-body"} -->
<p class="nb-body"><?php echo esc_html( nobasu_growth_t( 'news_s2_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->