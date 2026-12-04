<?php
/**
 * Koeage Academy: the theme's own words (header, footer, patterns) in the language of the sample content.
 *
 * The language is the one the shared importer used for the sample content (ShipPress_Demo_Import::lang()).
 * The words live in inc/i18n/<lang>.php; anything missing falls back to English.
 *
 * @package koeage-academy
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
function koeage_academy_lang() {
	return class_exists( 'ShipPress_Demo_Import' ) ? ShipPress_Demo_Import::lang() : 'en';
}

/**
 * One theme string in the content language (English when that language has none).
 *
 * @param string $key String key (see inc/i18n/en.php).
 * @return string
 */
function koeage_academy_t( $key ) {
	static $tables = array();
	foreach ( array_unique( array( koeage_academy_lang(), 'en' ) ) as $lang ) {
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
function koeage_academy_language_attributes( $output ) {
	$lang = koeage_academy_lang();
	if ( 'en' === $lang || 0 !== strpos( get_locale(), 'en' ) ) {
		return $output;
	}
	return preg_replace( '/lang="[^"]*"/', 'lang="' . esc_attr( $lang ) . '"', $output );
}
add_filter( 'language_attributes', 'koeage_academy_language_attributes' );

/**
 * A theme string as an escaped attribute value.
 *
 * @param string $key String key.
 * @return string
 */
function koeage_academy_a( $key ) {
	return esc_attr( koeage_academy_t( $key ) );
}

/**
 * URL of a theme image in assets/images/.
 *
 * @param string $file File name.
 * @return string
 */
function koeage_academy_img( $file ) {
	return esc_url( get_theme_file_uri( 'assets/images/' . $file ) );
}

/**
 * Site URL of a path.
 *
 * @param string $path Path such as /work/.
 * @return string
 */
function koeage_academy_url( $path ) {
	return esc_url( home_url( $path ) );
}

/**
 * A theme string with "|" as a forced line break: each part escaped, joined with <br>.
 *
 * @param string $key String key.
 * @return string Escaped HTML.
 */
function koeage_academy_lines( $key ) {
	return implode( '<br>', array_map( 'esc_html', explode( '|', koeage_academy_t( $key ) ) ) );
}

/**
 * A line icon or the chevron divider as inline SVG (static, no user input).
 *
 * @param string $name Icon name: doc, stand, camera, chevron.
 * @return string SVG markup.
 */
function koeage_academy_icon( $name ) {
	if ( 'chevron' === $name ) {
		return '<svg class="ka-chev" viewBox="0 0 40 22" width="40" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 3l17 16L37 3"/></svg>';
	}
	$open = '<svg class="ka-ico ka-ico--' . $name . '" viewBox="0 0 64 64" width="64" height="64" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">';
	if ( 'doc' === $name ) {
		return $open . '<path d="M16 6h24l10 10v42H16z"/><path d="M40 6v10h10"/><path d="M24 30h18"/><path d="M24 40h10" stroke-opacity=".45"/></svg>';
	}
	if ( 'stand' === $name ) {
		return $open . '<circle cx="24" cy="14" r="6"/><path d="M24 22v16M24 28l-9 8M24 28l9 6M24 38l-7 18M24 38l7 18"/><path d="M42 34h14v22H42z"/><path d="M40 34h18"/></svg>';
	}
	if ( 'camera' === $name ) {
		return $open . '<rect x="12" y="14" width="34" height="22" rx="3"/><path d="M46 22l10-5v18l-10-5"/><circle cx="29" cy="25" r="5"/><path d="M29 36v10M18 58l11-12 11 12"/></svg>';
	}
	return '';
}
