<?php
/**
 * Mihari Photograph: functions and definitions.
 *
 * @package mihari-photograph
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/shippress-forms.php';
require_once get_template_directory() . '/inc/editor-lang.php';

define( 'MIHARI_PHOTOGRAPH_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function mihari_photograph_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'mihari_photograph_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran. The plate script (the hero crossfade) is a small timer, not a scroll listener.
 */
function mihari_photograph_enqueue() {
	wp_enqueue_style( 'mihari-photograph-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), MIHARI_PHOTOGRAPH_VERSION );
	wp_enqueue_style( 'mihari-photograph-style', get_stylesheet_uri(), array( 'mihari-photograph-sp-scroll' ), MIHARI_PHOTOGRAPH_VERSION );
	wp_enqueue_script( 'mihari-photograph-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), MIHARI_PHOTOGRAPH_VERSION, false );
	wp_enqueue_script( 'mihari-photograph-plates', get_theme_file_uri( 'assets/plates.js' ), array( 'mihari-photograph-sp-scroll' ), MIHARI_PHOTOGRAPH_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'mihari_photograph_enqueue' );

/**
 * Pattern category.
 */
function mihari_photograph_pattern_categories() {
	register_block_pattern_category(
		'mihari-photograph',
		array(
			'label'       => __( 'Mihari Photograph', 'mihari-photograph' ),
			'description' => __( 'Sections for an architecture photographer: the plate on a white mat with a commission timeline, the portfolio story, the commissions index, a day on site, the fee table, a parallax plate, the photographer and one enquiry band.', 'mihari-photograph' ),
		)
	);
}
add_action( 'init', 'mihari_photograph_pattern_categories' );
