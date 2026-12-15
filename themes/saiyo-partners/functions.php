<?php
/**
 * Saiyo Partners: functions and definitions.
 *
 * @package saiyo-partners
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'SAIYO_PARTNERS_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function saiyo_partners_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'saiyo_partners_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function saiyo_partners_enqueue() {
	wp_enqueue_style( 'saiyo-partners-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), SAIYO_PARTNERS_VERSION );
	wp_enqueue_style( 'saiyo-partners-style', get_stylesheet_uri(), array( 'saiyo-partners-sp-scroll' ), SAIYO_PARTNERS_VERSION );
	wp_enqueue_script( 'saiyo-partners-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), SAIYO_PARTNERS_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'saiyo_partners_enqueue' );

/**
 * Pattern category.
 */
function saiyo_partners_pattern_categories() {
	register_block_pattern_category(
		'saiyo-partners',
		array(
			'label'       => __( 'Saiyo Partners', 'saiyo-partners' ),
			'description' => __( 'Sections for an employer-brand agency home page: split photo hero with a claim band and logo bar, a case wall, a statement band, service tiles, a parallax band, the brief, fees, the studio and the journal.', 'saiyo-partners' ),
		)
	);
}
add_action( 'init', 'saiyo_partners_pattern_categories' );
