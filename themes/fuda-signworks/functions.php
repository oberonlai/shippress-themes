<?php
/**
 * Fuda Signworks: functions and definitions.
 *
 * @package fuda-signworks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'FUDA_SIGNWORKS_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function fuda_signworks_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'fuda_signworks_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible. hero.js only handles the pause button and pager dots.
 */
function fuda_signworks_enqueue() {
	wp_enqueue_style( 'fuda-signworks-style', get_stylesheet_uri(), array(), FUDA_SIGNWORKS_VERSION );
	wp_enqueue_style( 'fuda-signworks-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), FUDA_SIGNWORKS_VERSION );
	wp_enqueue_script( 'fuda-signworks-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), FUDA_SIGNWORKS_VERSION, false );
	if ( is_front_page() ) {
		wp_enqueue_script( 'fuda-signworks-hero', get_theme_file_uri( 'assets/hero.js' ), array(), FUDA_SIGNWORKS_VERSION, true );
	}
}
add_action( 'wp_enqueue_scripts', 'fuda_signworks_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function fuda_signworks_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'fuda_signworks_lazy_loading' );

/**
 * Pattern category.
 */
function fuda_signworks_pattern_categories() {
	register_block_pattern_category(
		'fuda-signworks',
		array(
			'label'       => __( 'Fuda Signworks', 'fuda-signworks' ),
			'description' => __( 'Sections for a signage contractor: an inset-card hero with a survey slideshow, a reading column, three flush stepped site tiles, a survey day as hourly rows, a sample tray with a parallax bench band, a visit checklist, one request panel, notes and a diary signup.', 'fuda-signworks' ),
		)
	);
}
add_action( 'init', 'fuda_signworks_pattern_categories' );
