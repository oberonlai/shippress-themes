<?php
/**
 * Genko Coach: functions and definitions.
 *
 * @package genko-coach
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'GENKO_COACH_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles (style.css and the sp-scroll rules, so the editor shows the final state).
 */
function genko_coach_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'genko_coach_setup' );

/**
 * Front-end styles and the scroll-effects script (in the head, not deferred, so html.sp-js is set before first paint).
 */
function genko_coach_enqueue() {
	wp_enqueue_style( 'genko-coach-style', get_stylesheet_uri(), array(), GENKO_COACH_VERSION );
	wp_enqueue_style( 'genko-coach-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array( 'genko-coach-style' ), GENKO_COACH_VERSION );
	wp_enqueue_script( 'genko-coach-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), GENKO_COACH_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'genko_coach_enqueue' );

/**
 * Pattern category.
 */
function genko_coach_pattern_categories() {
	register_block_pattern_category(
		'genko-coach',
		array(
			'label'       => __( 'Genko Coach', 'genko-coach' ),
			'description' => __( 'Sections for a book coach: the diagonal hero with the info bar, tabbed coaching windows, the fee table, the long-table band, the four-step method, the coach and the draft-call close.', 'genko-coach' ),
		)
	);
}
add_action( 'init', 'genko_coach_pattern_categories' );
