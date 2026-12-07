<?php
/**
 * Nedan Partners: functions and definitions.
 *
 * @package nedan-partners
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'NEDAN_PARTNERS_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function nedan_partners_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'nedan_partners_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible.
 */
function nedan_partners_enqueue() {
	wp_enqueue_style( 'nedan-partners-style', get_stylesheet_uri(), array(), NEDAN_PARTNERS_VERSION );
	wp_enqueue_style( 'nedan-partners-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array( 'nedan-partners-style' ), NEDAN_PARTNERS_VERSION );
	wp_enqueue_script( 'nedan-partners-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), NEDAN_PARTNERS_VERSION, false );
	wp_enqueue_script( 'nedan-partners-track', get_theme_file_uri( 'assets/np-track.js' ), array(), NEDAN_PARTNERS_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'nedan_partners_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function nedan_partners_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'nedan_partners_lazy_loading' );

/**
 * Pattern category.
 */
function nedan_partners_pattern_categories() {
	register_block_pattern_category(
		'nedan-partners',
		array(
			'label'       => __( 'Nedan Partners', 'nedan-partners' ),
			'description' => __( 'Sections for a pricing-consultancy home page: a split photo and slate panel hero with a six-week timeline, a photo-text-photo problem row, a horizontal outline cell track, ruled case rows, a slate ghost band, one diagnostic and note rows.', 'nedan-partners' ),
		)
	);
}
add_action( 'init', 'nedan_partners_pattern_categories' );

/**
 * Body class with the page slug, so the fixed note chip can be hidden on the form pages.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function nedan_partners_body_class( $classes ) {
	if ( is_page() ) {
		$classes[] = 'np-page-' . sanitize_html_class( get_post_field( 'post_name', get_queried_object_id() ) );
	}
	return $classes;
}
add_filter( 'body_class', 'nedan_partners_body_class' );
