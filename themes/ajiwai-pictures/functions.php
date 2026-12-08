<?php
/**
 * Ajiwai Pictures: functions and definitions.
 *
 * @package ajiwai-pictures
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'AJIWAI_PICTURES_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function ajiwai_pictures_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'ajiwai_pictures_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function ajiwai_pictures_enqueue() {
	wp_enqueue_style( 'ajiwai-pictures-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), AJIWAI_PICTURES_VERSION );
	wp_enqueue_style( 'ajiwai-pictures-style', get_stylesheet_uri(), array( 'ajiwai-pictures-sp-scroll' ), AJIWAI_PICTURES_VERSION );
	wp_enqueue_script( 'ajiwai-pictures-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), AJIWAI_PICTURES_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'ajiwai_pictures_enqueue' );

/**
 * Pattern category.
 */
function ajiwai_pictures_pattern_categories() {
	register_block_pattern_category(
		'ajiwai-pictures',
		array(
			'label'       => __( 'Ajiwai Pictures', 'ajiwai-pictures' ),
			'description' => __( 'Sections for a food photographer\'s lookbook landing page: the film-rebate hero with a caption track and an info bar, the narrow brief, the call-sheet day, the window band, lookbook spreads, the colophon, the rate ledger and one booking band.', 'ajiwai-pictures' ),
		)
	);
}
add_action( 'init', 'ajiwai_pictures_pattern_categories' );
