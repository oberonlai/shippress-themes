<?php
/**
 * Tsuzuri Partners: functions and definitions.
 *
 * @package tsuzuri-partners
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'TSUZURI_PARTNERS_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function tsuzuri_partners_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'tsuzuri_partners_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function tsuzuri_partners_enqueue() {
	wp_enqueue_style( 'tsuzuri-partners-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), TSUZURI_PARTNERS_VERSION );
	wp_enqueue_style( 'tsuzuri-partners-style', get_stylesheet_uri(), array( 'tsuzuri-partners-sp-scroll' ), TSUZURI_PARTNERS_VERSION );
	wp_enqueue_script( 'tsuzuri-partners-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), TSUZURI_PARTNERS_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'tsuzuri_partners_enqueue' );

/**
 * Pattern category.
 */
function tsuzuri_partners_pattern_categories() {
	register_block_pattern_category(
		'tsuzuri-partners',
		array(
			'label'       => __( 'Tsuzuri Partners', 'tsuzuri-partners' ),
			'description' => __( 'Sections for a lifecycle-letter studio: the ruled memo hero with an inset illustration and letter-cycle timeline, the inbox problem sheet, three eyelet slabs, case frames, a parallax band, dashed ledgers, the audit slab and the slanted footer.', 'tsuzuri-partners' ),
		)
	);
}
add_action( 'init', 'tsuzuri_partners_pattern_categories' );
