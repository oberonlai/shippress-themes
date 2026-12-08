<?php
/**
 * Ondo Partners: functions and definitions.
 *
 * @package ondo-partners
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'ONDO_PARTNERS_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function ondo_partners_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'ondo_partners_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran. The small slider for the hero strip loads in the footer and only moves a transform on a timer or a click.
 */
function ondo_partners_enqueue() {
	wp_enqueue_style( 'ondo-partners-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), ONDO_PARTNERS_VERSION );
	wp_enqueue_style( 'ondo-partners-style', get_stylesheet_uri(), array( 'ondo-partners-sp-scroll' ), ONDO_PARTNERS_VERSION );
	wp_enqueue_script( 'ondo-partners-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), ONDO_PARTNERS_VERSION, false );
	wp_enqueue_script( 'ondo-partners-strip', get_theme_file_uri( 'assets/on-strip.js' ), array( 'ondo-partners-sp-scroll' ), ONDO_PARTNERS_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'ondo_partners_enqueue' );

/**
 * Pattern category.
 */
function ondo_partners_pattern_categories() {
	register_block_pattern_category(
		'ondo-partners',
		array(
			'label'       => __( 'Ondo Partners', 'ondo-partners' ),
			'description' => __( 'Sections for a climate-transition planning consultancy: the split hero with a sliding strip of printed plan pages, the stats panel, pipe-linked service cards, the outlined LEDGER word with ruled figure rows, the parallax AGM band, six ruled weeks beside a pinned photograph, dated notes and the inset commission panel.', 'ondo-partners' ),
		)
	);
}
add_action( 'init', 'ondo_partners_pattern_categories' );
