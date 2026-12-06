<?php
/**
 * Henshu Studio: functions and definitions.
 *
 * @package henshu-studio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'HENSHU_STUDIO_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function henshu_studio_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'henshu_studio_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function henshu_studio_enqueue() {
	wp_enqueue_style( 'henshu-studio-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), HENSHU_STUDIO_VERSION );
	wp_enqueue_style( 'henshu-studio-style', get_stylesheet_uri(), array( 'henshu-studio-sp-scroll' ), HENSHU_STUDIO_VERSION );
	wp_enqueue_script( 'henshu-studio-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), HENSHU_STUDIO_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'henshu_studio_enqueue' );

/**
 * Pattern category.
 */
function henshu_studio_pattern_categories() {
	register_block_pattern_category(
		'henshu-studio',
		array(
			'label'       => __( 'Henshu Studio', 'henshu-studio' ),
			'description' => __( 'Sections for an editorial design studio: the split hero on a slate panel with a logo row, the studio note, case essays with stage captions, the ruled cover shelf, the flat-plan strip, the press band, the commission block and the letter band.', 'henshu-studio' ),
		)
	);
}
add_action( 'init', 'henshu_studio_pattern_categories' );
