<?php
/**
 * Mitsuba Cargo: functions and definitions.
 *
 * @package mitsuba-cargo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'MITSUBA_CARGO_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function mitsuba_cargo_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'mitsuba_cargo_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible.
 */
function mitsuba_cargo_enqueue() {
	wp_enqueue_style( 'mitsuba-cargo-style', get_stylesheet_uri(), array(), MITSUBA_CARGO_VERSION );
	wp_enqueue_style( 'mitsuba-cargo-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), MITSUBA_CARGO_VERSION );
	wp_enqueue_script( 'mitsuba-cargo-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), MITSUBA_CARGO_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'mitsuba_cargo_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function mitsuba_cargo_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'mitsuba_cargo_lazy_loading' );

/**
 * Pattern category.
 */
function mitsuba_cargo_pattern_categories() {
	register_block_pattern_category(
		'mitsuba-cargo',
		array(
			'label'       => __( 'Mitsuba Cargo', 'mitsuba-cargo' ),
			'description' => __( 'Sections for a cargo-bike launch page: a framed strip photograph beside a heavy headline with a docked booking bar, outlined run cards, full-bleed parallax photo bands, ruled reserved-for rows, first-run facts with a price list, reservation steps with an FAQ and a waitlist slot.', 'mitsuba-cargo' ),
		)
	);
}
add_action( 'init', 'mitsuba_cargo_pattern_categories' );
