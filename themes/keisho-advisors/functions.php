<?php
/**
 * Keisho Advisors: functions and definitions.
 *
 * @package keisho-advisors
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'KEISHO_ADVISORS_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function keisho_advisors_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'keisho_advisors_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function keisho_advisors_enqueue() {
	wp_enqueue_style( 'keisho-advisors-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), KEISHO_ADVISORS_VERSION );
	wp_enqueue_style( 'keisho-advisors-style', get_stylesheet_uri(), array( 'keisho-advisors-sp-scroll' ), KEISHO_ADVISORS_VERSION );
	wp_enqueue_script( 'keisho-advisors-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), KEISHO_ADVISORS_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'keisho_advisors_enqueue' );

/**
 * Pattern category.
 */
function keisho_advisors_pattern_categories() {
	register_block_pattern_category(
		'keisho-advisors',
		array(
			'label'       => __( 'Keisho Advisors', 'keisho-advisors' ),
			'description' => __( 'Sections for a succession-planning firm: a feathered cross-fading archive still with the name below it, a client wordmark row, a horizontal milestone strip, a mist-wash adviser band, case cards, a fee table and a docked briefing bar.', 'keisho-advisors' ),
		)
	);
}
add_action( 'init', 'keisho_advisors_pattern_categories' );
