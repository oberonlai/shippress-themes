<?php
/**
 * Narau Academy: functions and definitions.
 *
 * @package narau-academy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'NARAU_ACADEMY_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles.
 */
function narau_academy_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'narau_academy_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function narau_academy_enqueue() {
	wp_enqueue_style( 'narau-academy-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), NARAU_ACADEMY_VERSION );
	wp_enqueue_style( 'narau-academy-style', get_stylesheet_uri(), array( 'narau-academy-sp-scroll' ), NARAU_ACADEMY_VERSION );
	wp_enqueue_script( 'narau-academy-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), NARAU_ACADEMY_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'narau_academy_enqueue' );

/**
 * Pattern category.
 */
function narau_academy_pattern_categories() {
	register_block_pattern_category(
		'narau-academy',
		array(
			'label'       => __( 'Narau Academy', 'narau-academy' ),
			'description' => __( 'Sections for an instructional design certificate: the photo strip with a slate name panel and info bar over a drifting course map, the side-index week sheet, round-thumbnail modules, half-flood chapters, fees, notes and one cohort band.', 'narau-academy' ),
		)
	);
}
add_action( 'init', 'narau_academy_pattern_categories' );
