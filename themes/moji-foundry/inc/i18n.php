<?php
/**
 * Moji Foundry: the theme's own words (header, footer, patterns) in the language of the sample content.
 *
 * The language is the one the shared importer used for the sample content (ShipPress_Demo_Import::lang()).
 * The words live in inc/i18n/<lang>.php; anything missing falls back to English.
 *
 * @package moji-foundry
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Language of the sample content: 'en', 'zh-TW', 'ja', 'fr' or 'de'.
 *
 * @return string
 */
function moji_foundry_lang() {
	return class_exists( 'ShipPress_Demo_Import' ) ? ShipPress_Demo_Import::lang() : 'en';
}

/**
 * One theme string in the content language (English when that language has none).
 *
 * @param string $key String key (see inc/i18n/en.php).
 * @return string
 */
function moji_foundry_t( $key ) {
	static $tables = array();
	foreach ( array_unique( array( moji_foundry_lang(), 'en' ) ) as $lang ) {
		if ( ! isset( $tables[ $lang ] ) ) {
			$file            = __DIR__ . '/i18n/' . $lang . '.php';
			$tables[ $lang ] = is_readable( $file ) ? (array) include $file : array();
		}
		if ( isset( $tables[ $lang ][ $key ] ) ) {
			return (string) $tables[ $lang ][ $key ];
		}
	}
	return '';
}

/**
 * <html lang>: on a site still set to English whose sample content is in another language, the content's language.
 *
 * @param string $output The lang/dir attributes.
 * @return string
 */
function moji_foundry_language_attributes( $output ) {
	$lang = moji_foundry_lang();
	if ( 'en' === $lang || 0 !== strpos( get_locale(), 'en' ) ) {
		return $output;
	}
	return preg_replace( '/lang="[^"]*"/', 'lang="' . esc_attr( $lang ) . '"', $output );
}
add_filter( 'language_attributes', 'moji_foundry_language_attributes' );

/**
 * A theme string as an escaped attribute value.
 *
 * @param string $key String key.
 * @return string
 */
function moji_foundry_a( $key ) {
	return esc_attr( moji_foundry_t( $key ) );
}

/**
 * URL of a theme image in assets/images/.
 *
 * @param string $file File name.
 * @return string
 */
function moji_foundry_img( $file ) {
	return esc_url( get_theme_file_uri( 'assets/images/' . $file ) );
}

/**
 * Site URL of a path.
 *
 * @param string $path Path such as /work/.
 * @return string
 */
function moji_foundry_url( $path ) {
	return esc_url( home_url( $path ) );
}

/**
 * A theme string with "|" as a forced line break: each part escaped, joined with <br>.
 *
 * @param string $key String key.
 * @return string Escaped HTML.
 */
function moji_foundry_lines( $key ) {
	return implode( '<br>', array_map( 'esc_html', explode( '|', moji_foundry_t( $key ) ) ) );
}

/**
 * A small interface icon as inline SVG (static, no user input).
 *
 * @param string $name Icon name: multi, cards, list.
 * @return string SVG markup.
 */
function moji_foundry_icon( $name ) {
	$open = '<svg class="mj-ico mj-ico--' . $name . '" viewBox="0 0 22 22" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">';
	if ( 'multi' === $name ) {
		return $open . '<rect x="1.5" y="1.5" width="13" height="13" rx="2"/><rect x="7.5" y="7.5" width="13" height="13" rx="2" fill="#E6E8E9"/><path d="M10.5 17.5l2.2-6 2.2 6M11.2 15.6h3"/></svg>';
	}
	if ( 'cards' === $name ) {
		return $open . '<rect x="2" y="2" width="6.5" height="6.5" rx="1.2"/><rect x="11.5" y="2" width="6.5" height="6.5" rx="1.2"/><rect x="2" y="11.5" width="6.5" height="6.5" rx="1.2"/><rect x="11.5" y="11.5" width="6.5" height="6.5" rx="1.2"/></svg>';
	}
	if ( 'list' === $name ) {
		return $open . '<path d="M2 4.5h16M2 10h16M2 15.5h16"/></svg>';
	}
	return '';
}
