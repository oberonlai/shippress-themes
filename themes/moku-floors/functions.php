<?php
/**
 * Moku Floors: functions and definitions.
 *
 * @package moku-floors
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';
require_once get_template_directory() . '/inc/woo-import.php';

define( 'MOKU_FLOORS_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function moku_floors_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'moku_floors_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible. mk-hero.js only steps the hero cards and photo on click and on a timer.
 */
function moku_floors_enqueue() {
	wp_enqueue_style( 'moku-floors-style', get_stylesheet_uri(), array(), MOKU_FLOORS_VERSION );
	wp_enqueue_style( 'moku-floors-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), MOKU_FLOORS_VERSION );
	wp_enqueue_script( 'moku-floors-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), MOKU_FLOORS_VERSION, false );
	if ( is_front_page() ) {
		wp_enqueue_script( 'moku-floors-hero', get_theme_file_uri( 'assets/js/mk-hero.js' ), array(), MOKU_FLOORS_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
}
add_action( 'wp_enqueue_scripts', 'moku_floors_enqueue' );

/**
 * Photos on the front page and on pages load up front so the hero and the tiles never stay blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function moku_floors_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'moku_floors_lazy_loading' );

/**
 * Pattern category.
 */
function moku_floors_pattern_categories() {
	register_block_pattern_category(
		'moku-floors',
		array(
			'label'       => __( 'Moku Floors', 'moku-floors' ),
			'description' => __( 'Sections for an independent wood flooring showroom: a white panel with board cards beside a tall photograph, an arc-topped band with outline-label tiles, an offset wide photo, a species catalogue, a room plan with five stages and a visit band.', 'moku-floors' ),
		)
	);
}
add_action( 'init', 'moku_floors_pattern_categories' );
