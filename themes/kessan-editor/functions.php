<?php
/**
 * Kessan Editor: functions and definitions.
 *
 * @package kessan-editor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/shippress-forms.php';
require_once get_template_directory() . '/inc/editor-lang.php';

define( 'KESSAN_EDITOR_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function kessan_editor_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'kessan_editor_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function kessan_editor_enqueue() {
	wp_enqueue_style( 'kessan-editor-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), KESSAN_EDITOR_VERSION );
	wp_enqueue_style( 'kessan-editor-style', get_stylesheet_uri(), array( 'kessan-editor-sp-scroll' ), KESSAN_EDITOR_VERSION );
	wp_enqueue_script( 'kessan-editor-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), KESSAN_EDITOR_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'kessan_editor_enqueue' );

/**
 * Pattern category.
 */
function kessan_editor_pattern_categories() {
	register_block_pattern_category(
		'kessan-editor',
		array(
			'label'       => __( 'Kessan Editor', 'kessan-editor' ),
			'description' => __( 'Sections for an independent annual-report editor: the three-column collage hero with an ink name panel and a card row of reports, the problem and method narrative, a grain hump band of printed reports, dome-tab notes, fees and one booking block.', 'kessan-editor' ),
		)
	);
}
add_action( 'init', 'kessan_editor_pattern_categories' );
