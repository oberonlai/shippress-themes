<?php
/**
 * Hyoban Partners: functions and definitions.
 *
 * @package hyoban-partners
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'HYOBAN_PARTNERS_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function hyoban_partners_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'hyoban_partners_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function hyoban_partners_enqueue() {
	wp_enqueue_style( 'hyoban-partners-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), HYOBAN_PARTNERS_VERSION );
	wp_enqueue_style( 'hyoban-partners-style', get_stylesheet_uri(), array( 'hyoban-partners-sp-scroll' ), HYOBAN_PARTNERS_VERSION );
	wp_enqueue_script( 'hyoban-partners-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), HYOBAN_PARTNERS_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'hyoban_partners_enqueue' );

/**
 * Pattern category.
 */
function hyoban_partners_pattern_categories() {
	register_block_pattern_category(
		'hyoban-partners',
		array(
			'label'       => __( 'Hyoban Partners', 'hyoban-partners' ),
			'description' => __( 'Sections for a one-page booking site: split photo hero with a solid vermilion panel and a docked booking bar, grey title strips with framed sheets, a rank trio, a parallax band, session dates, fees, notes and FAQ.', 'hyoban-partners' ),
		)
	);
}
add_action( 'init', 'hyoban_partners_pattern_categories' );
