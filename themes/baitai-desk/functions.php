<?php
/**
 * Baitai Desk: functions and definitions.
 *
 * @package baitai-desk
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'BAITAI_DESK_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function baitai_desk_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'baitai_desk_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function baitai_desk_enqueue() {
	wp_enqueue_style( 'baitai-desk-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), BAITAI_DESK_VERSION );
	wp_enqueue_style( 'baitai-desk-style', get_stylesheet_uri(), array( 'baitai-desk-sp-scroll' ), BAITAI_DESK_VERSION );
	wp_enqueue_script( 'baitai-desk-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), BAITAI_DESK_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'baitai_desk_enqueue' );

/**
 * Pattern category.
 */
function baitai_desk_pattern_categories() {
	register_block_pattern_category(
		'baitai-desk',
		array(
			'label'       => __( 'Baitai Desk', 'baitai-desk' ),
			'description' => __( 'Sections for a sponsorship sales desk landing page: the slot-card product grid hero, the problem, the pair-swap kit rows, the fit disc, the desk week, the rate table, the parallax band, the kit request and the notes.', 'baitai-desk' ),
		)
	);
}
add_action( 'init', 'baitai_desk_pattern_categories' );

/* The marquee's second copy is decoration for the loop: hide it from assistive tech at render time
   (aria-hidden is not a core/group attribute, so it cannot live in the saved block markup). */
add_filter( 'render_block_core/group', function ( $html ) {
	if ( false !== strpos( $html, 'bd-shows__set--copy' ) ) {
		$html = preg_replace( '/<div class="([^"]*bd-shows__set--copy[^"]*)"/', '<div class="$1" aria-hidden="true"', $html, 1 );
	}
	return $html;
} );
