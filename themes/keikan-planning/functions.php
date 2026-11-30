<?php
/**
 * Keikan Planning: functions and definitions.
 *
 * @package keikan-planning
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'KEIKAN_PLANNING_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function keikan_planning_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'keikan_planning_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible.
 */
function keikan_planning_enqueue() {
	wp_enqueue_style( 'keikan-planning-style', get_stylesheet_uri(), array(), KEIKAN_PLANNING_VERSION );
	wp_enqueue_style( 'keikan-planning-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), KEIKAN_PLANNING_VERSION );
	wp_enqueue_script( 'keikan-planning-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), KEIKAN_PLANNING_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'keikan_planning_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function keikan_planning_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'keikan_planning_lazy_loading' );

/**
 * Pattern category.
 */
function keikan_planning_pattern_categories() {
	register_block_pattern_category(
		'keikan-planning',
		array(
			'label'       => __( 'Keikan Planning', 'keikan-planning' ),
			'description' => __( 'Sections for an independent town planning consultancy: a split photo hero over a three-cell booking strip, labels with a trailing hairline, a tall flat card beside a hairline-boxed grid, a parallax street band, a bleeding case row and a fees table.', 'keikan-planning' ),
		)
	);
}
add_action( 'init', 'keikan_planning_pattern_categories' );

/**
 * Field notes, category and tag archives show six notes per page (a flat card and two boxed cells per row).
 *
 * @param WP_Query $query The query.
 */
function keikan_planning_archive_size( $query ) {
	if ( ! is_admin() && $query->is_main_query() && ( $query->is_home() || $query->is_category() || $query->is_tag() ) ) {
		$query->set( 'posts_per_page', 6 );
	}
}
add_action( 'pre_get_posts', 'keikan_planning_archive_size' );
