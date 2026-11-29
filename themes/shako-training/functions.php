<?php
/**
 * Shako Training Centre: functions and definitions.
 *
 * @package shako-training
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'SHAKO_TRAINING_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function shako_training_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'shako_training_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible.
 */
function shako_training_enqueue() {
	wp_enqueue_style( 'shako-training-style', get_stylesheet_uri(), array(), SHAKO_TRAINING_VERSION );
	wp_enqueue_style( 'shako-training-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), SHAKO_TRAINING_VERSION );
	wp_enqueue_script( 'shako-training-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), SHAKO_TRAINING_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'shako_training_enqueue' );

/**
 * The hero scenes and the illustrations on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function shako_training_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'shako_training_lazy_loading' );

/**
 * Pattern category.
 */
function shako_training_pattern_categories() {
	register_block_pattern_category(
		'shako-training',
		array(
			'label'       => __( 'Shako Training Centre', 'shako-training' ),
			'description' => __( 'Sections for a forklift training centre: a split yard hero with a week timeline, a straw intake bar, a sticky day-by-day timeline, counting figures, a course card row, a parallax yard band, a fees table and a newsletter slot.', 'shako-training' ),
		)
	);
}
add_action( 'init', 'shako_training_pattern_categories' );
