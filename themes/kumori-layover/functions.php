<?php
/**
 * Kumori Layover Hotel: functions and definitions.
 *
 * @package kumori-layover
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'KUMORI_LAYOVER_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function kumori_layover_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'kumori_layover_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function kumori_layover_enqueue() {
	wp_enqueue_style( 'kumori-layover-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), KUMORI_LAYOVER_VERSION );
	wp_enqueue_style( 'kumori-layover-style', get_stylesheet_uri(), array( 'kumori-layover-sp-scroll' ), KUMORI_LAYOVER_VERSION );
	wp_enqueue_script( 'kumori-layover-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), KUMORI_LAYOVER_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'kumori_layover_enqueue' );

/**
 * Pattern category.
 */
function kumori_layover_pattern_categories() {
	register_block_pattern_category(
		'kumori-layover',
		array(
			'label'       => __( 'Kumori Layover Hotel', 'kumori-layover' ),
			'description' => __( 'Sections for a crew layover hotel: the diagonal-split first screen with a booking bar, crew rows, block-booking prose rows, the room-ready slider, the shuttle band and the rate list.', 'kumori-layover' ),
		)
	);
}
add_action( 'init', 'kumori_layover_pattern_categories' );

// The extra cross-fade frames (the photos that fade in and out behind the static one) are decorative duplicates of the
// scene: they are hidden from assistive technology at render time, because core/image's block markup cannot carry
// aria-hidden without failing editor block validation.
add_filter( 'render_block_core/image', function ( $html, $block ) {
	if ( false === strpos( (string) ( $block['attrs']['className'] ?? '' ), 'kl-fade__f--alt' ) || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $html;
	}
	$p = new WP_HTML_Tag_Processor( $html );
	if ( $p->next_tag( array( 'class_name' => 'kl-fade__f--alt' ) ) ) {
		$p->set_attribute( 'aria-hidden', 'true' );
		return $p->get_updated_html();
	}
	return $html;
}, 10, 2 );
