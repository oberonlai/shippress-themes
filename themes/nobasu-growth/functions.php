<?php
/**
 * Nobasu Growth: functions and definitions.
 *
 * @package nobasu-growth
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'NOBASU_GROWTH_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function nobasu_growth_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'nobasu_growth_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible. nb-rail.js only wires the two arrow buttons of the card rail.
 */
function nobasu_growth_enqueue() {
	wp_enqueue_style( 'nobasu-growth-style', get_stylesheet_uri(), array(), NOBASU_GROWTH_VERSION );
	wp_enqueue_style( 'nobasu-growth-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array( 'nobasu-growth-style' ), NOBASU_GROWTH_VERSION );
	wp_enqueue_script( 'nobasu-growth-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), NOBASU_GROWTH_VERSION, false );
	if ( is_front_page() ) {
		wp_enqueue_script( 'nobasu-growth-rail', get_theme_file_uri( 'assets/nb-rail.js' ), array(), NOBASU_GROWTH_VERSION, true );
	}
}
add_action( 'wp_enqueue_scripts', 'nobasu_growth_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function nobasu_growth_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'nobasu_growth_lazy_loading' );

/**
 * Pattern category.
 */
function nobasu_growth_pattern_categories() {
	register_block_pattern_category(
		'nobasu-growth',
		array(
			'label'       => __( 'Nobasu Growth', 'nobasu-growth' ),
			'description' => __( 'Sections for a store-audit landing page: a diagonal-split hero with viewfinder brackets and a sector info bar, a statement with a framed photo, a peeking card rail, a horizontal 90-day timeline, a parallax street band, dated brief rows, a price list, people rows, questions and one brief band.', 'nobasu-growth' ),
		)
	);
}
add_action( 'init', 'nobasu_growth_pattern_categories' );
