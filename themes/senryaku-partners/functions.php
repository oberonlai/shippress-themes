<?php
/**
 * Senryaku Partners: functions and definitions.
 *
 * @package senryaku-partners
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';

define( 'SENRYAKU_PARTNERS_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function senryaku_partners_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'senryaku_partners_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function senryaku_partners_enqueue() {
	wp_enqueue_style( 'senryaku-partners-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), SENRYAKU_PARTNERS_VERSION );
	wp_enqueue_style( 'senryaku-partners-style', get_stylesheet_uri(), array( 'senryaku-partners-sp-scroll' ), SENRYAKU_PARTNERS_VERSION );
	wp_enqueue_script( 'senryaku-partners-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), SENRYAKU_PARTNERS_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'senryaku_partners_enqueue' );

/**
 * Pattern category.
 */
function senryaku_partners_pattern_categories() {
	register_block_pattern_category(
		'senryaku-partners',
		array(
			'label'       => __( 'Senryaku Partners', 'senryaku-partners' ),
			'description' => __( 'Sections for a category design studio: the diagonal-split hero with the firm name across the seam and a booking bar, perforated day tickets, ranked deliverables, a parallax band, before-and-after case cards, fees with a coupon stub and the query-bar call to action.', 'senryaku-partners' ),
		)
	);
}
add_action( 'init', 'senryaku_partners_pattern_categories' );

/**
 * The second, white copy of a page title in the seam head is decoration: hide it from assistive technology.
 *
 * @param string $content Block HTML.
 * @param array  $block   Parsed block.
 * @return string
 */
function senryaku_partners_hide_title_copy( $content, $block ) {
	if ( ! empty( $block['attrs']['className'] ) && false !== strpos( $block['attrs']['className'], 'sk-ih__dup' ) && class_exists( 'WP_HTML_Tag_Processor' ) ) {
		$tags = new WP_HTML_Tag_Processor( $content );
		if ( $tags->next_tag() ) {
			$tags->set_attribute( 'aria-hidden', 'true' );
			return $tags->get_updated_html();
		}
	}
	return $content;
}
add_filter( 'render_block', 'senryaku_partners_hide_title_copy', 10, 2 );
