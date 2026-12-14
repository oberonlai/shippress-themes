<?php
/**
 * Shitagaki Desk: functions and definitions.
 *
 * @package shitagaki-desk
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'SHITAGAKI_DESK_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function shitagaki_desk_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'shitagaki_desk_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist
 * once it ran.
 */
function shitagaki_desk_enqueue() {
	wp_enqueue_style( 'shitagaki-desk-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), SHITAGAKI_DESK_VERSION );
	wp_enqueue_style( 'shitagaki-desk-style', get_stylesheet_uri(), array( 'shitagaki-desk-sp-scroll' ), SHITAGAKI_DESK_VERSION );
	wp_enqueue_script( 'shitagaki-desk-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), SHITAGAKI_DESK_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'shitagaki_desk_enqueue' );

/**
 * Pattern category.
 */
function shitagaki_desk_pattern_categories() {
	register_block_pattern_category(
		'shitagaki-desk',
		array(
			'label'       => __( 'Shitagaki Desk', 'shitagaki-desk' ),
			'description' => __( 'Sections for a proposal writer: the framed photo strip with the stepped desk name and info bar, vertical-label openers, the one deep returns band, staggered marked drafts, the fee ledger and the pinned photo close.', 'shitagaki-desk' ),
		)
	);
}
add_action( 'init', 'shitagaki_desk_pattern_categories' );
