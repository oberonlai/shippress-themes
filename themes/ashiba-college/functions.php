<?php
/**
 * Ashiba College: functions and definitions.
 *
 * @package ashiba-college
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'ASHIBA_COLLEGE_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function ashiba_college_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'ashiba_college_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible. ashiba.js only toggles the hero's hour pager on click.
 */
function ashiba_college_enqueue() {
	wp_enqueue_style( 'ashiba-college-style', get_stylesheet_uri(), array(), ASHIBA_COLLEGE_VERSION );
	wp_enqueue_style( 'ashiba-college-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), ASHIBA_COLLEGE_VERSION );
	wp_enqueue_script( 'ashiba-college-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), ASHIBA_COLLEGE_VERSION, false );
	if ( is_front_page() ) {
		wp_enqueue_script( 'ashiba-college-pager', get_theme_file_uri( 'assets/ashiba.js' ), array(), ASHIBA_COLLEGE_VERSION, true );
	}
}
add_action( 'wp_enqueue_scripts', 'ashiba_college_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function ashiba_college_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'ashiba_college_lazy_loading' );

/**
 * Pattern category.
 */
function ashiba_college_pattern_categories() {
	register_block_pattern_category(
		'ashiba-college',
		array(
			'label'       => __( 'Ashiba College', 'ashiba-college' ),
			'description' => __( 'Sections for a scaffolding training centre: a diagonal two-photo hero with the headline across the seam and an hour pager, grey notice panels, dated news rows, a course day on an hour line, course cards, a two-tone dark band, a parallax standards band, booking steps and a letter slot.', 'ashiba-college' ),
		)
	);
}
add_action( 'init', 'ashiba_college_pattern_categories' );
