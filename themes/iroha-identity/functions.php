<?php
/**
 * Iroha Identity: functions and definitions.
 *
 * @package iroha-identity
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'IROHA_IDENTITY_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles (style.css and the sp-scroll rules, so the editor shows the final state).
 */
function iroha_identity_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'iroha_identity_setup' );

/**
 * Front-end styles and the scroll-effects script (in the head, not deferred, so html.sp-js is set before first paint).
 */
function iroha_identity_enqueue() {
	wp_enqueue_style( 'iroha-identity-style', get_stylesheet_uri(), array(), IROHA_IDENTITY_VERSION );
	wp_enqueue_style( 'iroha-identity-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array( 'iroha-identity-style' ), IROHA_IDENTITY_VERSION );
	wp_enqueue_script( 'iroha-identity-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), IROHA_IDENTITY_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'iroha_identity_enqueue' );

/**
 * Pattern category.
 */
function iroha_identity_pattern_categories() {
	register_block_pattern_category(
		'iroha-identity',
		array(
			'label'       => __( 'Iroha Identity', 'iroha-identity' ),
			'description' => __( 'Sections for a naming and identity studio: the tilted two-lane board field, the case wall, the slate ghost-word band, ruled process rows and the fee table.', 'iroha-identity' ),
		)
	);
}
add_action( 'init', 'iroha_identity_pattern_categories' );
