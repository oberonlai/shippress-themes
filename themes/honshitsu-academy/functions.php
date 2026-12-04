<?php
/**
 * Honshitsu Academy: functions and definitions.
 *
 * @package honshitsu-academy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'HONSHITSU_ACADEMY_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function honshitsu_academy_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'honshitsu_academy_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible.
 */
function honshitsu_academy_enqueue() {
	wp_enqueue_style( 'honshitsu-academy-style', get_stylesheet_uri(), array(), HONSHITSU_ACADEMY_VERSION );
	wp_enqueue_style( 'honshitsu-academy-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array( 'honshitsu-academy-style' ), HONSHITSU_ACADEMY_VERSION );
	wp_enqueue_script( 'honshitsu-academy-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), HONSHITSU_ACADEMY_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'honshitsu_academy_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function honshitsu_academy_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'honshitsu_academy_lazy_loading' );

/**
 * Pattern category.
 */
function honshitsu_academy_pattern_categories() {
	register_block_pattern_category(
		'honshitsu-academy',
		array(
			'label'       => __( 'Honshitsu Academy', 'honshitsu-academy' ),
			'description' => __( 'Sections for a technical-writing course landing page: a three-column first screen with a scarlet stats row, a pale call-to-action strip, four mini module posters, hung-numeral outcome cards, a scarlet curriculum band, a drifting photo band, instructors, one fee card, FAQ and a scarlet close with the waitlist form.', 'honshitsu-academy' ),
		)
	);
}
add_action( 'init', 'honshitsu_academy_pattern_categories' );
