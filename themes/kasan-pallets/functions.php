<?php
/**
 * Kasan Pallets: functions and definitions.
 *
 * @package kasan-pallets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'KASAN_PALLETS_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function kasan_pallets_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'kasan_pallets_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible.
 */
function kasan_pallets_enqueue() {
	wp_enqueue_style( 'kasan-pallets-style', get_stylesheet_uri(), array(), KASAN_PALLETS_VERSION );
	wp_enqueue_style( 'kasan-pallets-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), KASAN_PALLETS_VERSION );
	wp_enqueue_script( 'kasan-pallets-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), KASAN_PALLETS_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'kasan_pallets_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function kasan_pallets_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'kasan_pallets_lazy_loading' );

/**
 * Pattern category.
 */
function kasan_pallets_pattern_categories() {
	register_block_pattern_category(
		'kasan-pallets',
		array(
			'label'       => __( 'Kasan Pallets', 'kasan-pallets' ),
			'description' => __( 'Sections for a pallet pooling service: a tick-line strip hero, big white cards with split-bar headings, frosted figure cards with circle photographs, a framed parallax band and a fee table.', 'kasan-pallets' ),
		)
	);
}
add_action( 'init', 'kasan_pallets_pattern_categories' );

/**
 * Yard notes, category and tag archives show six notes per page.
 *
 * @param WP_Query $query The query.
 */
function kasan_pallets_archive_size( $query ) {
	if ( ! is_admin() && $query->is_main_query() && ( $query->is_home() || $query->is_category() || $query->is_tag() ) ) {
		$query->set( 'posts_per_page', 6 );
	}
}
add_action( 'pre_get_posts', 'kasan_pallets_archive_size' );
