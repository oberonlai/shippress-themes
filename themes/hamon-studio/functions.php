<?php
/**
 * Hamon Studio — functions and definitions.
 *
 * @package hamon-studio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'HAMON_STUDIO_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared; without the plugin it does nothing.
 */
function hamon_studio_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'hamon_studio_setup' );

/**
 * Front-end styles and the small scroll script (loaded in the head, not deferred: it adds html.sp-js before first paint).
 */
function hamon_studio_enqueue() {
	wp_enqueue_style( 'hamon-studio-style', get_stylesheet_uri(), array(), HAMON_STUDIO_VERSION );
	wp_enqueue_style( 'hamon-studio-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array( 'hamon-studio-style' ), HAMON_STUDIO_VERSION );
	wp_enqueue_script( 'hamon-studio-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), HAMON_STUDIO_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'hamon_studio_enqueue' );

/**
 * Block style variations. All CSS lives in style.css.
 */
function hamon_studio_block_styles() {
	register_block_style( 'core/paragraph', array( 'name' => 'lead', 'label' => __( 'Lead paragraph', 'hamon-studio' ) ) );
	register_block_style( 'core/button', array( 'name' => 'lamp', 'label' => __( 'Lamp (amber)', 'hamon-studio' ) ) );
}
add_action( 'init', 'hamon_studio_block_styles' );

/**
 * Pattern category.
 */
function hamon_studio_pattern_categories() {
	register_block_pattern_category(
		'hamon-studio',
		array(
			'label'       => __( 'Hamon Studio', 'hamon-studio' ),
			'description' => __( 'Sections for a founder-portrait studio: the grain split with a booking bar, the contact sheet, plan blocks, the room band, time rows, a story, the studio, notes and the request close.', 'hamon-studio' ),
		)
	);
}
add_action( 'init', 'hamon_studio_pattern_categories' );
