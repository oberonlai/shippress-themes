<?php
/**
 * Toki Workshops: functions and definitions.
 *
 * @package toki-workshops
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'TOKI_WORKSHOPS_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function toki_workshops_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'toki_workshops_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible. toki-hero.js only handles the pause button of the hero.
 */
function toki_workshops_enqueue() {
	wp_enqueue_style( 'toki-workshops-style', get_stylesheet_uri(), array(), TOKI_WORKSHOPS_VERSION );
	wp_enqueue_style( 'toki-workshops-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array( 'toki-workshops-style' ), TOKI_WORKSHOPS_VERSION );
	wp_enqueue_script( 'toki-workshops-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), TOKI_WORKSHOPS_VERSION, false );
	if ( is_front_page() ) {
		wp_enqueue_script( 'toki-workshops-hero', get_theme_file_uri( 'assets/toki-hero.js' ), array(), TOKI_WORKSHOPS_VERSION, true );
	}
}
add_action( 'wp_enqueue_scripts', 'toki_workshops_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function toki_workshops_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'toki_workshops_lazy_loading' );

/**
 * Pattern category.
 */
function toki_workshops_pattern_categories() {
	register_block_pattern_category(
		'toki-workshops',
		array(
			'label'       => __( 'Toki Workshops', 'toki-workshops' ),
			'description' => __( 'Sections for a workshop enrolment page: a framed photo window with a solid panel and booking bar, a narrow promise, open ruled cells, a parallax room band, hairline rows, a dotted-leader fee panel, stories, questions and one enrolment block.', 'toki-workshops' ),
		)
	);
}
add_action( 'init', 'toki_workshops_pattern_categories' );
