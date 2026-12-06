<?php
/**
 * Enshu Academy: functions and definitions.
 *
 * @package enshu-academy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'ENSHU_ACADEMY_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function enshu_academy_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'enshu_academy_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible.
 */
function enshu_academy_enqueue() {
	wp_enqueue_style( 'enshu-academy-style', get_stylesheet_uri(), array(), ENSHU_ACADEMY_VERSION );
	wp_enqueue_style( 'enshu-academy-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), ENSHU_ACADEMY_VERSION );
	wp_enqueue_script( 'enshu-academy-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), ENSHU_ACADEMY_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'enshu_academy_enqueue' );

/**
 * Photographs load up front so none stays blank in a full-page capture.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function enshu_academy_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'enshu_academy_lazy_loading' );

/**
 * Pattern category.
 */
function enshu_academy_pattern_categories() {
	register_block_pattern_category(
		'enshu-academy',
		array(
			'label'       => __( 'Enshu Academy', 'enshu-academy' ),
			'description' => __( 'Sections for an incident-response tabletop course: a full-bleed photo with a drill-clock tick strip and booking bar, a film stage with a horizontal chapter line, an asymmetric masonry of scenarios, a blurred ghost statement band, dated cohort cards and a single commission path.', 'enshu-academy' ),
		)
	);
}
add_action( 'init', 'enshu_academy_pattern_categories' );
