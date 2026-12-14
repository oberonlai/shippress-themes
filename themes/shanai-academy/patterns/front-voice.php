<?php
/**
 * Title: Home: alumni quote on paper with a circle portrait
 * Slug: shanai-academy/front-voice
 * Categories: shanai-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Paper band framed by 3px ink rules: 190px circle portrait left, one alumni quote right.
 */
?>
<!-- wp:group {"className":"sa-sec sa-voice","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-sec sa-voice" id="voice"><!-- wp:group {"className":"sa-in sa-voice__in","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-voice__in"><!-- wp:image {"aspectRatio":"1/1","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"sa-voice__img"} -->
<figure class="wp-block-image size-full sa-voice__img"><img src="<?php echo shanai_academy_img( 'voice-lotte.webp' ); ?>" alt="<?php echo shanai_academy_a( 'alt_p05' ); ?>" style="aspect-ratio:1/1;object-fit:cover"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"sa-voice__txt","layout":{"type":"default"}} -->
<div class="wp-block-group sa-voice__txt"><!-- wp:paragraph {"className":"sa-quote"} -->
<p class="sa-quote"><?php echo esc_html( shanai_academy_t( 'voice_q' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-voice__name"} -->
<p class="sa-voice__name"><?php echo esc_html( shanai_academy_t( 'voice_name' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-voice__role"} -->
<p class="sa-voice__role"><?php echo esc_html( shanai_academy_t( 'voice_role' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-link"} -->
<p class="sa-link"><a href="/stories/"><?php echo esc_html( shanai_academy_t( 'voice_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
