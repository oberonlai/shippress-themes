<?php
/**
 * Kekka Society: functions and definitions.
 *
 * @package kekka-society
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'KEKKA_SOCIETY_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function kekka_society_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'kekka_society_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function kekka_society_enqueue() {
	wp_enqueue_style( 'kekka-society-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), KEKKA_SOCIETY_VERSION );
	wp_enqueue_style( 'kekka-society-style', get_stylesheet_uri(), array( 'kekka-society-sp-scroll' ), KEKKA_SOCIETY_VERSION );
	wp_enqueue_script( 'kekka-society-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), KEKKA_SOCIETY_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'kekka_society_enqueue' );

/**
 * Pattern category.
 */
function kekka_society_pattern_categories() {
	register_block_pattern_category(
		'kekka-society',
		array(
			'label'       => __( 'Kekka Society', 'kekka-society' ),
			'description' => __( 'Sections for a professional association: the diagonal-split hero with the charter seal and role-gate cards, the charter on the forecast-grid ground, stair-step numbers, stacked member-path sheets, the chapter marquee with meeting rows, members\' notes, the dues table, one apply band and the notes with the monthly letter.', 'kekka-society' ),
		)
	);
}
add_action( 'init', 'kekka_society_pattern_categories' );
