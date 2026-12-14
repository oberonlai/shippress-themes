<?php
/**
 * Kasetsu Cohort: functions and definitions.
 *
 * @package kasetsu-cohort
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'KASETSU_COHORT_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function kasetsu_cohort_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'kasetsu_cohort_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function kasetsu_cohort_enqueue() {
	wp_enqueue_style( 'kasetsu-cohort-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), KASETSU_COHORT_VERSION );
	wp_enqueue_style( 'kasetsu-cohort-style', get_stylesheet_uri(), array( 'kasetsu-cohort-sp-scroll' ), KASETSU_COHORT_VERSION );
	wp_enqueue_script( 'kasetsu-cohort-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), KASETSU_COHORT_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'kasetsu_cohort_enqueue' );

/**
 * Pattern category.
 */
function kasetsu_cohort_pattern_categories() {
	register_block_pattern_category(
		'kasetsu-cohort',
		array(
			'label'       => __( 'Kasetsu Cohort', 'kasetsu-cohort' ),
			'description' => __( 'Sections for a cohort course landing page: full-bleed photo hero with an eight-week timeline, format pair and photo-top cards, a deep inset arc panel, a parallax review band, readouts, fees, enrolment and the Thursday Letter.', 'kasetsu-cohort' ),
		)
	);
}
add_action( 'init', 'kasetsu_cohort_pattern_categories' );
