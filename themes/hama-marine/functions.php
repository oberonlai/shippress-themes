<?php
/**
 * Hama Marine: functions and definitions.
 *
 * @package hama-marine
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';
require_once get_template_directory() . '/inc/woo-import.php';

define( 'HAMA_MARINE_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function hama_marine_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'hama_marine_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible.
 */
function hama_marine_enqueue() {
	wp_enqueue_style( 'hama-marine-style', get_stylesheet_uri(), array(), HAMA_MARINE_VERSION );
	wp_enqueue_style( 'hama-marine-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), HAMA_MARINE_VERSION );
	wp_enqueue_script( 'hama-marine-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), HAMA_MARINE_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'hama_marine_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function hama_marine_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'hama_marine_lazy_loading' );

/**
 * Pattern category.
 */
function hama_marine_pattern_categories() {
	register_block_pattern_category(
		'hama-marine',
		array(
			'label'       => __( 'Hama Marine', 'hama-marine' ),
			'description' => __( 'Sections for a boat chandlery: a flush three-pane photo hero with a teal title panel, a logo row, a mixed-size spec mosaic, spec columns, a dim parallax band with medallions and a price list.', 'hama-marine' ),
		)
	);
}
add_action( 'init', 'hama_marine_pattern_categories' );

/**
 * Journal, category and tag archives show six notes per page.
 *
 * @param WP_Query $query The query.
 */
function hama_marine_archive_size( $query ) {
	if ( ! is_admin() && $query->is_main_query() && ( $query->is_home() || $query->is_category() || $query->is_tag() ) ) {
		$query->set( 'posts_per_page', 6 );
	}
}
add_action( 'pre_get_posts', 'hama_marine_archive_size' );
