<?php
/**
 * Mentena Academy: functions and definitions.
 *
 * @package mentena-academy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'MENTENA_ACADEMY_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function mentena_academy_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'mentena_academy_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function mentena_academy_enqueue() {
	wp_enqueue_style( 'mentena-academy-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), MENTENA_ACADEMY_VERSION );
	wp_enqueue_style( 'mentena-academy-style', get_stylesheet_uri(), array( 'mentena-academy-sp-scroll' ), MENTENA_ACADEMY_VERSION );
	wp_enqueue_script( 'mentena-academy-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), MENTENA_ACADEMY_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'mentena_academy_enqueue' );

/**
 * Pattern category.
 */
function mentena_academy_pattern_categories() {
	register_block_pattern_category(
		'mentena-academy',
		array(
			'label'       => __( 'Mentena Academy', 'mentena-academy' ),
			'description' => __( 'Sections for a maintainer course home page: full-bleed photograph with a two-weight title and cohort card row, a single reading column, pull quotes with circular portraits, ruled plan rows and one enrol band.', 'mentena-academy' ),
		)
	);
}
add_action( 'init', 'mentena_academy_pattern_categories' );

/* body class page-{slug} for singular pages */
function mentena_academy_body_class( $classes ) {
	if ( is_page() ) {
		$classes[] = 'page-' . sanitize_html_class( get_post_field( 'post_name', get_queried_object_id() ) );
	}
	return $classes;
}
add_filter( 'body_class', 'mentena_academy_body_class' );
