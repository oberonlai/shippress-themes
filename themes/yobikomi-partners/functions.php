<?php
/**
 * Yobikomi Partners: functions and definitions.
 *
 * @package yobikomi-partners
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'YOBIKOMI_PARTNERS_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function yobikomi_partners_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'yobikomi_partners_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran. The tab script is a click handler only.
 */
function yobikomi_partners_enqueue() {
	wp_enqueue_style( 'yobikomi-partners-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), YOBIKOMI_PARTNERS_VERSION );
	wp_enqueue_style( 'yobikomi-partners-style', get_stylesheet_uri(), array( 'yobikomi-partners-sp-scroll' ), YOBIKOMI_PARTNERS_VERSION );
	wp_enqueue_script( 'yobikomi-partners-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), YOBIKOMI_PARTNERS_VERSION, false );
	wp_enqueue_script( 'yobikomi-partners-tabs', get_theme_file_uri( 'assets/yp-tabs.js' ), array(), YOBIKOMI_PARTNERS_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'yobikomi_partners_enqueue' );

/**
 * Pattern category.
 */
function yobikomi_partners_pattern_categories() {
	register_block_pattern_category(
		'yobikomi-partners',
		array(
			'label'       => __( 'Yobikomi Partners', 'yobikomi-partners' ),
			'description' => __( 'Sections for a trade-show demand-generation agency: the three-column photo collage hero with a logo row, the case wall, the open-L stat wall, the show-cycle tab panel, the account-map request and the floor notes.', 'yobikomi-partners' ),
		)
	);
}
add_action( 'init', 'yobikomi_partners_pattern_categories' );

/* The marquee's second copy is decoration for the loop: hide it from assistive tech at render time
   (aria-hidden is not a core/group attribute, so it cannot live in the saved block markup). */
add_filter( 'render_block_core/group', function ( $html ) {
	if ( false !== strpos( $html, 'yp-logos__set--copy' ) ) {
		$html = preg_replace( '/<div class="([^"]*yp-logos__set--copy[^"]*)"/', '<div class="$1" aria-hidden="true"', $html, 1 );
	}
	return $html;
} );
