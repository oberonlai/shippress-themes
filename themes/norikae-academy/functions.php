<?php
/**
 * Norikae Academy: functions and definitions.
 *
 * @package norikae-academy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'NORIKAE_ACADEMY_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function norikae_academy_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'norikae_academy_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function norikae_academy_enqueue() {
	wp_enqueue_style( 'norikae-academy-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), NORIKAE_ACADEMY_VERSION );
	wp_enqueue_style( 'norikae-academy-style', get_stylesheet_uri(), array( 'norikae-academy-sp-scroll' ), NORIKAE_ACADEMY_VERSION );
	wp_enqueue_script( 'norikae-academy-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), NORIKAE_ACADEMY_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'norikae_academy_enqueue' );

/**
 * Pattern category.
 */
function norikae_academy_pattern_categories() {
	register_block_pattern_category(
		'norikae-academy',
		array(
			'label'       => __( 'Norikae Academy', 'norikae-academy' ),
			'description' => __( 'Sections for a cohort course landing page: the split banner with lesson foot-bar cards, the audience pair, circle-cut photo cluster, topic tiles, fees and the one repeated call to action.', 'norikae-academy' ),
		)
	);
}
add_action( 'init', 'norikae_academy_pattern_categories' );
