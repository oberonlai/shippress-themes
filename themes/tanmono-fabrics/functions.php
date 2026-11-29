<?php
/**
 * Tanmono Fabrics: functions and definitions.
 *
 * @package tanmono-fabrics
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-import.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/editor-lang.php';
require_once get_template_directory() . '/inc/shippress-forms.php';
require_once get_template_directory() . '/inc/woo-import.php';

define( 'TANMONO_FABRICS_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports and editor styles. WooCommerce support is declared either way; without the plugin it does nothing.
 */
function tanmono_fabrics_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/sp-scroll.css' );
}
add_action( 'after_setup_theme', 'tanmono_fabrics_setup' );

/**
 * Front-end styles and scripts. The scroll script loads in the head, not deferred, so the hidden states only exist once
 * it ran.
 */
function tanmono_fabrics_enqueue() {
	wp_enqueue_style( 'tanmono-fabrics-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.css' ), array(), TANMONO_FABRICS_VERSION );
	wp_enqueue_style( 'tanmono-fabrics-style', get_stylesheet_uri(), array( 'tanmono-fabrics-sp-scroll' ), TANMONO_FABRICS_VERSION );
	wp_enqueue_script( 'tanmono-fabrics-sp-scroll', get_theme_file_uri( 'assets/sp-scroll.js' ), array(), TANMONO_FABRICS_VERSION, false );
}
add_action( 'wp_enqueue_scripts', 'tanmono_fabrics_enqueue' );

/**
 * With WooCommerce active, the mini cart sits beside the menu in the header (Block Hooks API). Never twice; without
 * WooCommerce: nothing.
 *
 * @param string[]                        $hooked   Block types hooked at this position.
 * @param string                          $position before, after, first_child or last_child.
 * @param string                          $anchor   Anchor block type.
 * @param WP_Block_Template|WP_Post|array $context  Where the anchor is.
 * @return string[]
 */
function tanmono_fabrics_header_shop_blocks( $hooked, $position, $anchor, $context ) {
	if ( 'after' !== $position || 'core/navigation' !== $anchor || ! class_exists( 'WooCommerce' ) ) {
		return $hooked;
	}
	if ( ! ( $context instanceof WP_Block_Template ) || 'wp_template_part' !== $context->type || 'header' !== $context->slug ) {
		return $hooked;
	}
	$block = 'woocommerce/mini-cart';
	if ( ! in_array( $block, $hooked, true ) && WP_Block_Type_Registry::get_instance()->is_registered( $block ) && false === strpos( (string) $context->content, 'wp:' . $block ) ) {
		$hooked[] = $block;
	}
	return $hooked;
}
add_filter( 'hooked_block_types', 'tanmono_fabrics_header_shop_blocks', 20, 4 );

/**
 * Pattern category.
 */
function tanmono_fabrics_pattern_categories() {
	register_block_pattern_category(
		'tanmono-fabrics',
		array(
			'label'       => __( 'Tanmono Fabrics', 'tanmono-fabrics' ),
			'description' => __( 'Sections for an independent fabric shop: the photo window with the name beneath it and a row of cloth cards, the holed tile mosaic with hover masks, the cutting-table band, prose steps, the price list and the counter.', 'tanmono-fabrics' ),
		)
	);
}
add_action( 'init', 'tanmono_fabrics_pattern_categories' );
