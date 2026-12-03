<?php
/**
 * Moji Foundry: functions and definitions.
 *
 * @package moji-foundry
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'MOJI_FOUNDRY_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function moji_foundry_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'moji_foundry_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible.
 */
function moji_foundry_enqueue() {
	wp_enqueue_style( 'moji-foundry-style', get_stylesheet_uri(), array(), MOJI_FOUNDRY_VERSION );
	wp_enqueue_style( 'moji-foundry-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array( 'moji-foundry-style' ), MOJI_FOUNDRY_VERSION );
	wp_enqueue_script( 'moji-foundry-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), MOJI_FOUNDRY_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'moji_foundry_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function moji_foundry_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'moji_foundry_lazy_loading' );

/**
 * Pattern category.
 */
function moji_foundry_pattern_categories() {
	register_block_pattern_category(
		'moji-foundry',
		array(
			'label'       => __( 'Moji Foundry', 'moji-foundry' ),
			'description' => __( 'Sections for a type foundry: a full-bleed lamp-lit hero with a stats row, specimen card mosaic, stacked release banners, commission cells, licence cards, an in-use strip, hairline rows and one dark call to action.', 'moji-foundry' ),
		)
	);
}
add_action( 'init', 'moji_foundry_pattern_categories' );
