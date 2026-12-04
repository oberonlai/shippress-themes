<?php
/**
 * Koeage Academy: functions and definitions.
 *
 * @package koeage-academy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'KOEAGE_ACADEMY_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function koeage_academy_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'koeage_academy_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible.
 */
function koeage_academy_enqueue() {
	wp_enqueue_style( 'koeage-academy-style', get_stylesheet_uri(), array(), KOEAGE_ACADEMY_VERSION );
	wp_enqueue_style( 'koeage-academy-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array( 'koeage-academy-style' ), KOEAGE_ACADEMY_VERSION );
	wp_enqueue_script( 'koeage-academy-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), KOEAGE_ACADEMY_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'koeage_academy_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function koeage_academy_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'koeage_academy_lazy_loading' );

/**
 * Pattern category.
 */
function koeage_academy_pattern_categories() {
	register_block_pattern_category(
		'koeage-academy',
		array(
			'label'       => __( 'Koeage Academy', 'koeage-academy' ),
			'description' => __( 'Sections for a public-speaking academy: a diagonal-split hero on a solid panel, a dark twelve-week rail, a mint deck field with peeking slides, studio hours, a price card, a parallax room band and one close.', 'koeage-academy' ),
		)
	);
}
add_action( 'init', 'koeage_academy_pattern_categories' );
