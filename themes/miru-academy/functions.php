<?php
/**
 * Miru Academy: functions and definitions.
 *
 * @package miru-academy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'MIRU_ACADEMY_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles (style.css and the sp-scroll rules, so the editor shows the final state).
 */
function miru_academy_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'miru_academy_setup' );

/**
 * Front-end styles and the scroll-effects script (in the head, not deferred, so html.sp-js is set before first paint).
 */
function miru_academy_enqueue() {
	wp_enqueue_style( 'miru-academy-style', get_stylesheet_uri(), array(), MIRU_ACADEMY_VERSION );
	wp_enqueue_style( 'miru-academy-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array( 'miru-academy-style' ), MIRU_ACADEMY_VERSION );
	wp_enqueue_script( 'miru-academy-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), MIRU_ACADEMY_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'miru_academy_enqueue' );

/**
 * Pattern category.
 */
function miru_academy_pattern_categories() {
	register_block_pattern_category(
		'miru-academy',
		array(
			'label'       => __( 'Miru Academy', 'miru-academy' ),
			'description' => __( 'Sections for a product-analytics academy: the split photo hero with a week-tile row, hanging-badge track cards, the seam window, the numbered week trio, the cobalt word band and the fee table.', 'miru-academy' ),
		)
	);
}
add_action( 'init', 'miru_academy_pattern_categories' );
