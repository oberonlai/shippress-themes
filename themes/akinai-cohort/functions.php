<?php
/**
 * Akinai Cohort: functions and definitions.
 *
 * @package akinai-cohort
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'AKINAI_COHORT_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function akinai_cohort_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'akinai_cohort_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function akinai_cohort_enqueue() {
	wp_enqueue_style( 'akinai-cohort-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), AKINAI_COHORT_VERSION );
	wp_enqueue_style( 'akinai-cohort-style', get_stylesheet_uri(), array( 'akinai-cohort-sp-scroll' ), AKINAI_COHORT_VERSION );
	wp_enqueue_script( 'akinai-cohort-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), AKINAI_COHORT_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'akinai_cohort_enqueue' );

/**
 * Pattern category.
 */
function akinai_cohort_pattern_categories() {
	register_block_pattern_category(
		'akinai-cohort',
		array(
			'label'       => __( 'Akinai Cohort', 'akinai-cohort' ),
			'description' => __( 'Sections for a buying-cohort landing page: the split hero with a booking bar, the line-card ticker, who the week is for, the cobalt next-step band, the reading wheel, the five days, the take-home split, fees and dates, and the early-access letter.', 'akinai-cohort' ),
		)
	);
}
add_action( 'init', 'akinai_cohort_pattern_categories' );
