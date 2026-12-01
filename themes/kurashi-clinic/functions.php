<?php
/**
 * Kurashi Clinic: functions and definitions.
 *
 * @package kurashi-clinic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'KURASHI_CLINIC_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function kurashi_clinic_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'kurashi_clinic_setup' );

/**
 * Front-end styles and scripts. sp-scroll.js loads in the head (not deferred) so html.sp-js is set before the first
 * paint; without it every sp-* element stays visible.
 */
function kurashi_clinic_enqueue() {
	wp_enqueue_style( 'kurashi-clinic-style', get_stylesheet_uri(), array(), KURASHI_CLINIC_VERSION );
	wp_enqueue_style( 'kurashi-clinic-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), KURASHI_CLINIC_VERSION );
	wp_enqueue_script( 'kurashi-clinic-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), KURASHI_CLINIC_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'kurashi_clinic_enqueue' );

/**
 * Photos on the front page and pages load up front so none stays blank.
 *
 * @param bool $default Whether lazy loading is on.
 * @return bool
 */
function kurashi_clinic_lazy_loading( $default ) {
	return ( is_front_page() || is_page() ) ? false : $default;
}
add_filter( 'wp_lazy_loading_enabled', 'kurashi_clinic_lazy_loading' );

/**
 * Pattern category.
 */
function kurashi_clinic_pattern_categories() {
	register_block_pattern_category(
		'kurashi-clinic',
		array(
			'label'       => __( 'Kurashi Clinic', 'kurashi-clinic' ),
			'description' => __( 'Sections for a neighbourhood occupational therapy clinic: a split photo hero on a solid panel with a docked slate box, an ink vertical tab and a day timeline, framed room tiles on a blurred ground, a narrow narrative column, photo columns with vertical captions, timed first-visit prose and a journal feed.', 'kurashi-clinic' ),
		)
	);
}
add_action( 'init', 'kurashi_clinic_pattern_categories' );

/**
 * Notes, category and tag archives show nine notes per page.
 *
 * @param WP_Query $query The query.
 */
function kurashi_clinic_archive_size( $query ) {
	if ( ! is_admin() && $query->is_main_query() && ( $query->is_home() || $query->is_category() || $query->is_tag() ) ) {
		$query->set( 'posts_per_page', 9 );
	}
}
add_action( 'pre_get_posts', 'kurashi_clinic_archive_size' );
