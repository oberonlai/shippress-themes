<?php
/**
 * Kukan Studio: functions and definitions.
 *
 * @package kukan-studio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/shippress-forms.php';
require_once get_template_directory() . '/inc/editor-lang.php';

define( 'KUKAN_STUDIO_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function kukan_studio_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'kukan_studio_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function kukan_studio_enqueue() {
	wp_enqueue_style( 'kukan-studio-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), KUKAN_STUDIO_VERSION );
	wp_enqueue_style( 'kukan-studio-style', get_stylesheet_uri(), array( 'kukan-studio-sp-scroll' ), KUKAN_STUDIO_VERSION );
	wp_enqueue_script( 'kukan-studio-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), KUKAN_STUDIO_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'kukan_studio_enqueue' );

/**
 * Pattern category.
 */
function kukan_studio_pattern_categories() {
	register_block_pattern_category(
		'kukan-studio',
		array(
			'label'       => __( 'Kukan Studio', 'kukan-studio' ),
			'description' => __( 'Sections for a spatial branding studio: the poster-wall hero with a booking bar, the endless site strip, the walk route, the fixture library with branch-type discs, the price table, a parallax floor band, site-walk notes, FAQ and one booking block.', 'kukan-studio' ),
		)
	);
}
add_action( 'init', 'kukan_studio_pattern_categories' );
