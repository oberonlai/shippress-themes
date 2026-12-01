<?php
/**
 * Arata Residences: functions and definitions.
 *
 * @package arata-residences
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'ARATA_RESIDENCES_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function arata_residences_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'arata_residences_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible.
 */
function arata_residences_enqueue() {
	wp_enqueue_style( 'arata-residences-style', get_stylesheet_uri(), array(), ARATA_RESIDENCES_VERSION );
	wp_enqueue_style( 'arata-residences-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), ARATA_RESIDENCES_VERSION );
	wp_enqueue_script( 'arata-residences-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), ARATA_RESIDENCES_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'arata_residences_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function arata_residences_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'arata_residences_lazy_loading' );

/**
 * Pattern category.
 */
function arata_residences_pattern_categories() {
	register_block_pattern_category(
		'arata-residences',
		array(
			'label'       => __( 'Arata Residences', 'arata-residences' ),
			'description' => __( 'Sections for an extended-stay crew hotel: a two-photo seam hero with a frosted rate plate and a stats row, open-week cards with pill labels on navy, a sticky photo beside the story, a night band with a docked frosted card, room rows, a reserve-a-run block, story cards and a newsletter slot.', 'arata-residences' ),
		)
	);
}
add_action( 'init', 'arata_residences_pattern_categories' );
