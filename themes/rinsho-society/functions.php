<?php
/**
 * Rinsho Society: functions and definitions.
 *
 * @package rinsho-society
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'RINSHO_SOCIETY_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function rinsho_society_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'rinsho_society_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function rinsho_society_enqueue() {
	wp_enqueue_style( 'rinsho-society-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), RINSHO_SOCIETY_VERSION );
	wp_enqueue_style( 'rinsho-society-style', get_stylesheet_uri(), array( 'rinsho-society-sp-scroll' ), RINSHO_SOCIETY_VERSION );
	wp_enqueue_script( 'rinsho-society-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), RINSHO_SOCIETY_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'rinsho_society_enqueue' );

/**
 * Pattern category.
 */
function rinsho_society_pattern_categories() {
	register_block_pattern_category(
		'rinsho-society',
		array(
			'label'       => __( 'Rinsho Society', 'rinsho-society' ),
			'description' => __( 'Sections for a professional society home page: the photo, ink statement panel and institution row, the notice feed, announcement band and tiles, the routine, the congress band, the calendar, member stories, the join panel and the Monday digest.', 'rinsho-society' ),
		)
	);
}
add_action( 'init', 'rinsho_society_pattern_categories' );
