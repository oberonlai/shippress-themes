<?php
/**
 * Tsutaeru Bureau: functions and definitions.
 *
 * @package tsutaeru-bureau
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'TSUTAERU_BUREAU_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function tsutaeru_bureau_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'tsutaeru_bureau_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible.
 */
function tsutaeru_bureau_enqueue() {
	wp_enqueue_style( 'tsutaeru-bureau-style', get_stylesheet_uri(), array(), TSUTAERU_BUREAU_VERSION );
	wp_enqueue_style( 'tsutaeru-bureau-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array( 'tsutaeru-bureau-style' ), TSUTAERU_BUREAU_VERSION );
	wp_enqueue_script( 'tsutaeru-bureau-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), TSUTAERU_BUREAU_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'tsutaeru_bureau_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function tsutaeru_bureau_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'tsutaeru_bureau_lazy_loading' );

/**
 * Pattern category.
 */
function tsutaeru_bureau_pattern_categories() {
	register_block_pattern_category(
		'tsutaeru-bureau',
		array(
			'label'       => __( 'Tsutaeru Bureau', 'tsutaeru-bureau' ),
			'description' => __( 'Sections for a campaign-brief landing page: a vermilion question beside three photographs with a ninety-day timeline, black section openers, white service cards with red bars, a sticky photo beside the ninety-day story, a dimmed case tile wall, a scrolling brief log, a price table, questions and one brief band.', 'tsutaeru-bureau' ),
		)
	);
}
add_action( 'init', 'tsutaeru_bureau_pattern_categories' );
