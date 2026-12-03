<?php
/**
 * Kikitori Cohort: functions and definitions.
 *
 * @package kikitori-cohort
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'KIKITORI_COHORT_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function kikitori_cohort_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'kikitori_cohort_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible.
 */
function kikitori_cohort_enqueue() {
	wp_enqueue_style( 'kikitori-cohort-style', get_stylesheet_uri(), array(), KIKITORI_COHORT_VERSION );
	wp_enqueue_style( 'kikitori-cohort-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array( 'kikitori-cohort-style' ), KIKITORI_COHORT_VERSION );
	wp_enqueue_script( 'kikitori-cohort-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), KIKITORI_COHORT_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'kikitori_cohort_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function kikitori_cohort_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'kikitori_cohort_lazy_loading' );

/**
 * Pattern category.
 */
function kikitori_cohort_pattern_categories() {
	register_block_pattern_category(
		'kikitori-cohort',
		array(
			'label'       => __( 'Kikitori Cohort', 'kikitori-cohort' ),
			'description' => __( 'Sections for a cohort enrolment page: a framed photo window with a sunflower timeline sheet, giant two-tone numerals, a stats band, a parallax field-day band, ruled dates and fees, stories, questions and one enrolment block.', 'kikitori-cohort' ),
		)
	);
}
add_action( 'init', 'kikitori_cohort_pattern_categories' );
