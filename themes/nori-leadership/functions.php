<?php
/**
 * Nori Leadership: functions and definitions.
 *
 * @package nori-leadership
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'NORI_LEADERSHIP_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles (style.css and the sp-scroll rules, so the editor shows the final state).
 */
function nori_leadership_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'nori_leadership_setup' );

/**
 * Front-end styles and the scroll-effects script (in the head, not deferred, so html.sp-js is set before first paint).
 */
function nori_leadership_enqueue() {
	wp_enqueue_style( 'nori-leadership-style', get_stylesheet_uri(), array(), NORI_LEADERSHIP_VERSION );
	wp_enqueue_style( 'nori-leadership-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array( 'nori-leadership-style' ), NORI_LEADERSHIP_VERSION );
	wp_enqueue_script( 'nori-leadership-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), NORI_LEADERSHIP_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'nori_leadership_enqueue' );

/**
 * Pattern category.
 */
function nori_leadership_pattern_categories() {
	register_block_pattern_category(
		'nori-leadership',
		array(
			'label'       => __( 'Nori Leadership', 'nori-leadership' ),
			'description' => __( 'Sections for a leadership coach: the split photo hero with a sawtooth timeline, two-tone chip labels, people rows, the ink chapter, the ninety-day ledger and the fee table.', 'nori-leadership' ),
		)
	);
}
add_action( 'init', 'nori_leadership_pattern_categories' );
