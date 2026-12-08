<?php
/**
 * Kimeru Academy: functions and definitions.
 *
 * @package kimeru-academy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'KIMERU_ACADEMY_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function kimeru_academy_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'kimeru_academy_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran. The countdown script (footer) only rewrites the three digit tiles of the booking bar once a minute.
 */
function kimeru_academy_enqueue() {
	wp_enqueue_style( 'kimeru-academy-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), KIMERU_ACADEMY_VERSION );
	wp_enqueue_style( 'kimeru-academy-style', get_stylesheet_uri(), array( 'kimeru-academy-sp-scroll' ), KIMERU_ACADEMY_VERSION );
	wp_enqueue_script( 'kimeru-academy-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), KIMERU_ACADEMY_VERSION, false );
	wp_enqueue_script( 'kimeru-academy-countdown', get_theme_file_uri( 'assets/ki-countdown.js' ), array( 'kimeru-academy-sp-scroll' ), KIMERU_ACADEMY_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'kimeru_academy_enqueue' );

/**
 * Pattern category.
 */
function kimeru_academy_pattern_categories() {
	register_block_pattern_category(
		'kimeru-academy',
		array(
			'label'       => __( 'Kimeru Academy', 'kimeru-academy' ),
			'description' => __( 'Sections for a sales-engineering bootcamp landing page: the inset banner with ink tag-box headline and the docked countdown booking bar, sampler cards, a sticky Demo Day photograph, seat-fill cohort cards with a fee table, instructors, dark stories with rotated cards, FAQ, waitlist and the repeated booking banner.', 'kimeru-academy' ),
		)
	);
}
add_action( 'init', 'kimeru_academy_pattern_categories' );
