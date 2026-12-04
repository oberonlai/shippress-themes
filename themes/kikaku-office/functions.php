<?php
/**
 * Kikaku Office: functions and definitions.
 *
 * @package kikaku-office
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'KIKAKU_OFFICE_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function kikaku_office_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'kikaku_office_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible.
 */
function kikaku_office_enqueue() {
	wp_enqueue_style( 'kikaku-office-style', get_stylesheet_uri(), array(), KIKAKU_OFFICE_VERSION );
	wp_enqueue_style( 'kikaku-office-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array( 'kikaku-office-style' ), KIKAKU_OFFICE_VERSION );
	wp_enqueue_script( 'kikaku-office-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), KIKAKU_OFFICE_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'kikaku_office_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function kikaku_office_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'kikaku_office_lazy_loading' );

/**
 * Pattern category.
 */
function kikaku_office_pattern_categories() {
	register_block_pattern_category(
		'kikaku-office',
		array(
			'label'       => __( 'Kikaku Office', 'kikaku-office' ),
			'description' => __( 'Sections for a fractional-CMO home page: a diagonal photo window over an emerald field with an outcome card row, a dashed centre spine with photos flush to it and hanging launch cards, a grey band of cropped device frames, a working-session day, an emerald fee field with case quotes, journal rows with a signup panel and one booking close.', 'kikaku-office' ),
		)
	);
}
add_action( 'init', 'kikaku_office_pattern_categories' );
