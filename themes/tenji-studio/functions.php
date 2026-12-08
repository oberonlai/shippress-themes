<?php
/**
 * Tenji Studio: functions and definitions.
 *
 * @package tenji-studio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'TENJI_STUDIO_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function tenji_studio_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'tenji_studio_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function tenji_studio_enqueue() {
	wp_enqueue_style( 'tenji-studio-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), TENJI_STUDIO_VERSION );
	wp_enqueue_style( 'tenji-studio-style', get_stylesheet_uri(), array( 'tenji-studio-sp-scroll' ), TENJI_STUDIO_VERSION );
	wp_enqueue_script( 'tenji-studio-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), TENJI_STUDIO_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'tenji_studio_enqueue' );

/**
 * Pattern category.
 */
function tenji_studio_pattern_categories() {
	register_block_pattern_category(
		'tenji-studio',
		array(
			'label'       => __( 'Tenji Studio', 'tenji-studio' ),
			'description' => __( 'Sections for an exhibition design studio home page: the diagonal-split hero with a booking bar, the dimension-line studio sheet, the spotlight-pool work pair, the INSTALL timeline, the material library, the parallax band, the fee sheet, the people roster, the journal with a letter, and the brief band.', 'tenji-studio' ),
		)
	);
}
add_action( 'init', 'tenji_studio_pattern_categories' );
