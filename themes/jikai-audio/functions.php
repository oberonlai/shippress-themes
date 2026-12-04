<?php
/**
 * Jikai Audio: functions and definitions.
 *
 * @package jikai-audio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'JIKAI_AUDIO_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function jikai_audio_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'jikai_audio_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible.
 */
function jikai_audio_enqueue() {
	wp_enqueue_style( 'jikai-audio-style', get_stylesheet_uri(), array(), JIKAI_AUDIO_VERSION );
	wp_enqueue_style( 'jikai-audio-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array( 'jikai-audio-style' ), JIKAI_AUDIO_VERSION );
	wp_enqueue_script( 'jikai-audio-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), JIKAI_AUDIO_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'jikai_audio_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function jikai_audio_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'jikai_audio_lazy_loading' );

/**
 * Pattern category.
 */
function jikai_audio_pattern_categories() {
	register_block_pattern_category(
		'jikai-audio',
		array(
			'label'       => __( 'Jikai Audio', 'jikai-audio' ),
			'description' => __( 'Sections for a B2B podcast studio: a full-bleed photograph with a solid panel and ring-medallion info bar, a rounded four-format panel, an inset reel box, a dark show index with an icon rail, overlapping panels, phase circles, a client story, journal cards and one booking call to action.', 'jikai-audio' ),
		)
	);
}
add_action( 'init', 'jikai_audio_pattern_categories' );
