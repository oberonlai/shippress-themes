<?php
/**
 * Title: Page: Newsletter
 * Slug: arata-residences/page-newsletter
 * Categories: arata-residences
 * Keywords: hotel, crew, page-newsletter
 * Viewport Width: 1440
 * Inserter: no
 * Description: A short note on the Monday letter and the newsletter form slot.
 */
?>
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php echo esc_html( arata_residences_t( 'pg_news_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php echo esc_html( arata_residences_t( 'pg_news_p' ) ); ?></p>
<!-- /wp:paragraph -->
<?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'crew@arata-residences.example', 'label' => arata_residences_t( 'forms_email' ), 'submit' => arata_residences_t( 'forms_subscribe' ), 'notice' => arata_residences_t( 'forms_mail_notice' ), 'subject' => arata_residences_t( 'forms_mail_subject' ) ) ); ?>
