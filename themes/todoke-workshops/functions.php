<?php
/**
 * Todoke Workshops: functions and definitions.
 *
 * @package todoke-workshops
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'TODOKE_WORKSHOPS_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function todoke_workshops_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'todoke_workshops_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function todoke_workshops_enqueue() {
	wp_enqueue_style( 'todoke-workshops-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), TODOKE_WORKSHOPS_VERSION );
	wp_enqueue_style( 'todoke-workshops-style', get_stylesheet_uri(), array( 'todoke-workshops-sp-scroll' ), TODOKE_WORKSHOPS_VERSION );
	wp_enqueue_script( 'todoke-workshops-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), TODOKE_WORKSHOPS_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'todoke_workshops_enqueue' );

/**
 * Pattern category.
 */
function todoke_workshops_pattern_categories() {
	register_block_pattern_category(
		'todoke-workshops',
		array(
			'label'       => __( 'Todoke Workshops', 'todoke-workshops' ),
			'description' => __( 'Sections for an accessibility workshop series: the full-bleed table photograph with the series name and a mono stats row below it, the slat-cut strip of five frames, the day ledger over a dimmed room, the why block, the format mosaic, the facilitators, one booking band and the notes.', 'todoke-workshops' ),
		)
	);
}
add_action( 'init', 'todoke_workshops_pattern_categories' );
