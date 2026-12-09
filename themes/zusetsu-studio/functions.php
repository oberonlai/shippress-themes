<?php
/**
 * Zusetsu Studio: functions and definitions.
 *
 * @package zusetsu-studio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'ZUSETSU_STUDIO_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function zusetsu_studio_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'zusetsu_studio_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran. The small tab/stepper script only toggles classes on a click.
 */
function zusetsu_studio_enqueue() {
	wp_enqueue_style( 'zusetsu-studio-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), ZUSETSU_STUDIO_VERSION );
	wp_enqueue_style( 'zusetsu-studio-style', get_stylesheet_uri(), array( 'zusetsu-studio-sp-scroll' ), ZUSETSU_STUDIO_VERSION );
	wp_enqueue_script( 'zusetsu-studio-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), ZUSETSU_STUDIO_VERSION, false );
	wp_enqueue_script( 'zusetsu-studio-tabs', get_theme_file_uri( 'assets/zs-tabs.js' ), array( 'zusetsu-studio-sp-scroll' ), ZUSETSU_STUDIO_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'zusetsu_studio_enqueue' );

/**
 * Pattern category.
 */
function zusetsu_studio_pattern_categories() {
	register_block_pattern_category(
		'zusetsu-studio',
		array(
			'label'       => __( 'Zusetsu Studio', 'zusetsu-studio' ),
			'description' => __( 'Sections for a scientific illustration studio: the flush plate grid with the studio name below and a cobalt stats panel, the tabbed case stage, the case wall, the ink band with plus cards and the cobalt commission band.', 'zusetsu-studio' ),
		)
	);
}
add_action( 'init', 'zusetsu_studio_pattern_categories' );
