<?php
/**
 * Kuren College: functions and definitions.
 *
 * @package kuren-college
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'KUREN_COLLEGE_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function kuren_college_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'kuren_college_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible. kc-hero.js (the hero pager, click only) loads in the footer.
 */
function kuren_college_enqueue() {
	wp_enqueue_style( 'kuren-college-style', get_stylesheet_uri(), array(), KUREN_COLLEGE_VERSION );
	wp_enqueue_style( 'kuren-college-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), KUREN_COLLEGE_VERSION );
	wp_enqueue_script( 'kuren-college-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), KUREN_COLLEGE_VERSION, false );
	if ( is_front_page() ) {
		wp_enqueue_script( 'kuren-college-hero', get_theme_file_uri( 'assets/kc-hero.js' ), array(), KUREN_COLLEGE_VERSION, true );
	}
}
add_action( 'wp_enqueue_scripts', 'kuren_college_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function kuren_college_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'kuren_college_lazy_loading' );

/**
 * Pattern category.
 */
function kuren_college_pattern_categories() {
	register_block_pattern_category(
		'kuren-college',
		array(
			'label'       => __( 'Kuren College', 'kuren-college' ),
			'description' => __( 'Sections for a crane training yard: a photo with a diagonal foot over a slate wedge, a ruled course-week sheet, a sticky photo beside the story, staggered figure squares, outline cards with legends, a parallax yard band, fees in a frame and a newsletter slot.', 'kuren-college' ),
		)
	);
}
add_action( 'init', 'kuren_college_pattern_categories' );
