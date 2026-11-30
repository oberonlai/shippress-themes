<?php
/**
 * Tejun Check: functions and definitions.
 *
 * @package tejun-check
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'TEJUN_CHECK_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function tejun_check_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'tejun_check_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible.
 */
function tejun_check_enqueue() {
	wp_enqueue_style( 'tejun-check-style', get_stylesheet_uri(), array(), TEJUN_CHECK_VERSION );
	wp_enqueue_style( 'tejun-check-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), TEJUN_CHECK_VERSION );
	wp_enqueue_script( 'tejun-check-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), TEJUN_CHECK_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'tejun_check_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function tejun_check_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'tejun_check_lazy_loading' );

/**
 * Pattern category.
 */
function tejun_check_pattern_categories() {
	register_block_pattern_category(
		'tejun-check',
		array(
			'label'       => __( 'Tejun Check', 'tejun-check' ),
			'description' => __( 'Sections for an early-access landing page: a split hero on a solid panel standing on a giant arc, tick-square sheets, prose step cards, a parallax floor band, role tabs, a terms sheet, dark question chips and an early-access close on a giant arc.', 'tejun-check' ),
		)
	);
}
add_action( 'init', 'tejun_check_pattern_categories' );
