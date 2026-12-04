<?php
/**
 * Shokan Studio: functions and definitions.
 *
 * @package shokan-studio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'SHOKAN_STUDIO_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function shokan_studio_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'shokan_studio_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function shokan_studio_enqueue() {
	wp_enqueue_style( 'shokan-studio-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), SHOKAN_STUDIO_VERSION );
	wp_enqueue_style( 'shokan-studio-style', get_stylesheet_uri(), array( 'shokan-studio-sp-scroll' ), SHOKAN_STUDIO_VERSION );
	wp_enqueue_script( 'shokan-studio-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), SHOKAN_STUDIO_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'shokan_studio_enqueue' );

/**
 * Pattern category.
 */
function shokan_studio_pattern_categories() {
	register_block_pattern_category(
		'shokan-studio',
		array(
			'label'       => __( 'Shokan Studio', 'shokan-studio' ),
			'description' => __( 'Sections for an onboarding-email consultancy landing page: the collage hero on a sunflower panel, tailed findings bubbles, the sticky first-thirty-days story, the node-map method, the numbers panel, the proof, the parallax band, the offers, the questions and the request panel.', 'shokan-studio' ),
		)
	);
}
add_action( 'init', 'shokan_studio_pattern_categories' );
