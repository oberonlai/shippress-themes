<?php
/**
 * Shanai Academy: functions and definitions.
 *
 * @package shanai-academy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'SHANAI_ACADEMY_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function shanai_academy_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'shanai_academy_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function shanai_academy_enqueue() {
	wp_enqueue_style( 'shanai-academy-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), SHANAI_ACADEMY_VERSION );
	wp_enqueue_style( 'shanai-academy-style', get_stylesheet_uri(), array( 'shanai-academy-sp-scroll' ), SHANAI_ACADEMY_VERSION );
	wp_enqueue_script( 'shanai-academy-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), SHANAI_ACADEMY_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'shanai_academy_enqueue' );

/**
 * Pattern category.
 */
function shanai_academy_pattern_categories() {
	register_block_pattern_category(
		'shanai-academy',
		array(
			'label'       => __( 'Shanai Academy', 'shanai-academy' ),
			'description' => __( 'Sections for a cohort course landing page: ruled masthead, split photo hero with stats, alternating lessons, an ink stage of framed cards, a parallax band, tutors, stories, fees, enrolment and the Friday Memo.', 'shanai-academy' ),
		)
	);
}
add_action( 'init', 'shanai_academy_pattern_categories' );
