<?php
/**
 * Aida Counsel: functions and definitions.
 *
 * @package aida-counsel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'AIDA_COUNSEL_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function aida_counsel_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'aida_counsel_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function aida_counsel_enqueue() {
	wp_enqueue_style( 'aida-counsel-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), AIDA_COUNSEL_VERSION );
	wp_enqueue_style( 'aida-counsel-style', get_stylesheet_uri(), array( 'aida-counsel-sp-scroll' ), AIDA_COUNSEL_VERSION );
	wp_enqueue_script( 'aida-counsel-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), AIDA_COUNSEL_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'aida_counsel_enqueue' );

/**
 * Pattern category.
 */
function aida_counsel_pattern_categories() {
	register_block_pattern_category(
		'aida-counsel',
		array(
			'label'       => __( 'Aida Counsel', 'aida-counsel' ),
			'description' => __( 'Sections for a negotiation coach for in-house counsel: the split photograph and stacked caps hero with a three-stop timeline, hairline band heads, three numbered method rows, the casebook panel and uneven tiles, the fee table, the letters panel and the mauve prep-call band.', 'aida-counsel' ),
		)
	);
}
add_action( 'init', 'aida_counsel_pattern_categories' );
