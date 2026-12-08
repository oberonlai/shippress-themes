<?php
/**
 * Madoguchi Studio: functions and definitions.
 *
 * @package madoguchi-studio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'MADOGUCHI_STUDIO_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function madoguchi_studio_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'madoguchi_studio_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function madoguchi_studio_enqueue() {
	wp_enqueue_style( 'madoguchi-studio-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), MADOGUCHI_STUDIO_VERSION );
	wp_enqueue_style( 'madoguchi-studio-style', get_stylesheet_uri(), array( 'madoguchi-studio-sp-scroll' ), MADOGUCHI_STUDIO_VERSION );
	wp_enqueue_script( 'madoguchi-studio-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), MADOGUCHI_STUDIO_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'madoguchi_studio_enqueue' );

/**
 * Pattern category.
 */
function madoguchi_studio_pattern_categories() {
	register_block_pattern_category(
		'madoguchi-studio',
		array(
			'label'       => __( 'Madoguchi Studio', 'madoguchi-studio' ),
			'description' => __( 'Sections for a service design studio home page: the full-bleed counter photograph with the wayfinding stripe, the pilot card row, framed panels, the five-step discovery route, the proof triptych, the parallax counter band, the start panel and the notes.', 'madoguchi-studio' ),
		)
	);
}
add_action( 'init', 'madoguchi_studio_pattern_categories' );

// Newsletter fallback: the label is visually hidden, so mirror it as the input placeholder.
add_filter( 'render_block_shippress/form', function ( $html ) {
	if ( false === strpos( $html, 'sp-newsletter-fallback' ) || false !== strpos( $html, 'placeholder=' ) ) { return $html; }
	if ( preg_match( '~<label[^>]*>(.*?)</label>~s', $html, $m ) ) {
		$html = preg_replace( '~<input ~', '<input placeholder="' . esc_attr( wp_strip_all_tags( $m[1] ) ) . '" ', $html, 1 );
	}
	return $html;
} );
