<?php
/**
 * Shikai Eye Clinic: functions and definitions.
 *
 * @package shikai-clinic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'SHIKAI_CLINIC_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function shikai_clinic_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'shikai_clinic_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible.
 */
function shikai_clinic_enqueue() {
	wp_enqueue_style( 'shikai-clinic-style', get_stylesheet_uri(), array(), SHIKAI_CLINIC_VERSION );
	wp_enqueue_style( 'shikai-clinic-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), SHIKAI_CLINIC_VERSION );
	wp_enqueue_script( 'shikai-clinic-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), SHIKAI_CLINIC_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'shikai_clinic_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function shikai_clinic_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'shikai_clinic_lazy_loading' );

/**
 * Pattern category.
 */
function shikai_clinic_pattern_categories() {
	register_block_pattern_category(
		'shikai-clinic',
		array(
			'label'       => __( 'Shikai Eye Clinic', 'shikai-clinic' ),
			'description' => __( 'Sections for an eye clinic: a three-column case-file hero with a framed window and a tilted print, giant light words over numbered finding rows, a mist-band morning in prose chapters, a parallax quiet-room band, ring figures, case notes, a fee table and a rounded sheet over a green gradient footer with a circle-mark hours grid.', 'shikai-clinic' ),
		)
	);
}
add_action( 'init', 'shikai_clinic_pattern_categories' );
