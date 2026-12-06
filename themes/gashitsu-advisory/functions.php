<?php
/**
 * Gashitsu Advisory: functions and definitions.
 *
 * @package gashitsu-advisory
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'GASHITSU_ADVISORY_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function gashitsu_advisory_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'gashitsu_advisory_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function gashitsu_advisory_enqueue() {
	wp_enqueue_style( 'gashitsu-advisory-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), GASHITSU_ADVISORY_VERSION );
	wp_enqueue_style( 'gashitsu-advisory-style', get_stylesheet_uri(), array( 'gashitsu-advisory-sp-scroll' ), GASHITSU_ADVISORY_VERSION );
	wp_enqueue_script( 'gashitsu-advisory-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), GASHITSU_ADVISORY_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'gashitsu_advisory_enqueue' );

/**
 * Pattern category.
 */
function gashitsu_advisory_pattern_categories() {
	register_block_pattern_category(
		'gashitsu-advisory',
		array(
			'label'       => __( 'Gashitsu Advisory', 'gashitsu-advisory' ),
			'description' => __( 'Sections for a corporate art advisory: the framed hero window with satellites, the problem statement, ruled method rows, the proof band, dated walkthrough cards, a day with the collection and the request bar.', 'gashitsu-advisory' ),
		)
	);
}
add_action( 'init', 'gashitsu_advisory_pattern_categories' );
