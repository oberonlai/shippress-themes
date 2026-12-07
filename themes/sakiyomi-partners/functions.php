<?php
/**
 * Sakiyomi Partners: functions and definitions.
 *
 * @package sakiyomi-partners
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'SAKIYOMI_PARTNERS_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function sakiyomi_partners_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'sakiyomi_partners_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible.
 */
function sakiyomi_partners_enqueue() {
	wp_enqueue_style( 'sakiyomi-partners-style', get_stylesheet_uri(), array(), SAKIYOMI_PARTNERS_VERSION );
	wp_enqueue_style( 'sakiyomi-partners-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array( 'sakiyomi-partners-style' ), SAKIYOMI_PARTNERS_VERSION );
	wp_enqueue_script( 'sakiyomi-partners-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), SAKIYOMI_PARTNERS_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'sakiyomi_partners_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function sakiyomi_partners_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'sakiyomi_partners_lazy_loading' );

/**
 * Pattern category.
 */
function sakiyomi_partners_pattern_categories() {
	register_block_pattern_category(
		'sakiyomi-partners',
		array(
			'label'       => __( 'Sakiyomi Partners', 'sakiyomi-partners' ),
			'description' => __( 'Sections for an account-based marketing home page: a split hero with a rim-framed photograph, a proof block of wordmarks, numbered offers, a comparison panel, framed case windows, a working-session agenda, a parallax wall band, a fee table, FAQ rows and one request band.', 'sakiyomi-partners' ),
		)
	);
}
add_action( 'init', 'sakiyomi_partners_pattern_categories' );
