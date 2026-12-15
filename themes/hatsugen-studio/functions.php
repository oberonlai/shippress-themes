<?php
/**
 * Hatsugen Studio: functions and definitions.
 *
 * @package hatsugen-studio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/shippress-forms.php';
require_once get_template_directory() . '/inc/editor-lang.php';

define( 'HATSUGEN_STUDIO_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function hatsugen_studio_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'hatsugen_studio_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function hatsugen_studio_enqueue() {
	wp_enqueue_style( 'hatsugen-studio-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), HATSUGEN_STUDIO_VERSION );
	wp_enqueue_style( 'hatsugen-studio-style', get_stylesheet_uri(), array( 'hatsugen-studio-sp-scroll' ), HATSUGEN_STUDIO_VERSION );
	wp_enqueue_script( 'hatsugen-studio-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), HATSUGEN_STUDIO_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'hatsugen_studio_enqueue' );

/**
 * Pattern category.
 */
function hatsugen_studio_pattern_categories() {
	register_block_pattern_category(
		'hatsugen-studio',
		array(
			'label'       => __( 'Hatsugen Studio', 'hatsugen-studio' ),
			'description' => __( 'Sections for a media rehearsal studio: the split-photo hero with the clock rail and format card row, the rehearsal day with a sticky clock, the price table, the test-card coach band, the control-room parallax band, stories, the booking rundown, FAQ and one booking block.', 'hatsugen-studio' ),
		)
	);
}
add_action( 'init', 'hatsugen_studio_pattern_categories' );
