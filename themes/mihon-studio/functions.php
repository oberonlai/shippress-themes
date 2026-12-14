<?php
/**
 * Mihon Studio: functions and definitions.
 *
 * @package mihon-studio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'MIHON_STUDIO_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function mihon_studio_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'mihon_studio_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function mihon_studio_enqueue() {
	wp_enqueue_style( 'mihon-studio-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), MIHON_STUDIO_VERSION );
	wp_enqueue_style( 'mihon-studio-style', get_stylesheet_uri(), array( 'mihon-studio-sp-scroll' ), MIHON_STUDIO_VERSION );
	wp_enqueue_script( 'mihon-studio-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), MIHON_STUDIO_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'mihon_studio_enqueue' );

/**
 * Pattern category.
 */
function mihon_studio_pattern_categories() {
	register_block_pattern_category(
		'mihon-studio',
		array(
			'label'       => __( 'Mihon Studio', 'mihon-studio' ),
			'description' => __( 'Sections for a pitch-deck design studio: the deck grid hero with the studio name below and a founder logo row, crossing tapes, the case wall, the chip word wall, the rehearsal band, the method band, fees and one commission block.', 'mihon-studio' ),
		)
	);
}
add_action( 'init', 'mihon_studio_pattern_categories' );

// The second (duplicate) marquee run is decorative; the block markup can't carry aria-hidden without failing block validation.
add_action( 'wp_footer', function () {
	echo '<script>document.querySelectorAll(".sp-marquee>.wp-block-group:nth-child(n+2)").forEach(function(e){e.setAttribute("aria-hidden","true")})</script>' . "\n";
}, 30 );
