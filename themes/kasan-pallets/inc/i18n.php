<?php
/**
 * Kasan Pallets: the theme's own words (header button, footer, patterns) in the language of the sample content.
 *
 * The language is the one the shared importer used for the sample content (ShipPress_Demo_Import::lang()).
 * The words live in inc/i18n/<lang>.php; anything missing falls back to English.
 *
 * @package kasan-pallets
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
function kasan_pallets_lang() {
	return class_exists( 'ShipPress_Demo_Import' ) ? ShipPress_Demo_Import::lang() : 'en';
}

/**
 * One theme string in the content language (English when that language has none).
 *
 * @param string $key String key (see inc/i18n/en.php).
 * @return string
 */
function kasan_pallets_t( $key ) {
	static $tables = array();
	foreach ( array_unique( array( kasan_pallets_lang(), 'en' ) ) as $lang ) {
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
function kasan_pallets_language_attributes( $output ) {
	$lang = kasan_pallets_lang();
	if ( 'en' === $lang || 0 !== strpos( get_locale(), 'en' ) ) {
		return $output;
	}
	return preg_replace( '/lang="[^"]*"/', 'lang="' . esc_attr( $lang ) . '"', $output );
}
add_filter( 'language_attributes', 'kasan_pallets_language_attributes' );

/**
 * A theme string as an escaped attribute value.
 *
 * @param string $key String key.
 * @return string
 */
function kasan_pallets_a( $key ) {
	return esc_attr( kasan_pallets_t( $key ) );
}

/**
 * URL of a theme image in assets/images/.
 *
 * @param string $file File name.
 * @return string
 */
function kasan_pallets_img( $file ) {
	return esc_url( get_theme_file_uri( 'assets/images/' . $file ) );
}

/**
 * Site URL of a path.
 *
 * @param string $path Path such as /work/.
 * @return string
 */
function kasan_pallets_url( $path ) {
	return esc_url( home_url( $path ) );
}

/**
 * A theme string with "|" as a forced line break: each part escaped, joined with <br>.
 *
 * @param string $key String key.
 * @return string Escaped HTML.
 */
function kasan_pallets_lines( $key ) {
	return implode( '<br>', array_map( 'esc_html', explode( '|', kasan_pallets_t( $key ) ) ) );
}

/**
 * Own line icons (decorative, aria-hidden): 1.5px ink strokes with one olive detail.
 *
 * @param string $name stack, depot or truck.
 * @return string SVG markup.
 */
function kasan_pallets_icon( $name ) {
	$open  = '<svg class="kp-icon" viewBox="0 0 64 64" width="64" height="64" fill="none" stroke="#1E241B" stroke-width="1.5" aria-hidden="true" focusable="false">';
	$icons = array(
		'stack' => '<path d="M10 18h44M10 18v4h44v-4M14 22v6M30 22v6M46 22v6M10 30h44v4H10zM14 34v6M30 34v6M46 34v6M10 42h44v4H10zM14 46v6M30 46v6M46 46v6M8 54h48"/><path d="M10 18h44" stroke="#5C6652" stroke-width="3"/>',
		'depot' => '<path d="M8 28 32 12l24 16M12 26v28h40V26M24 54V38h16v16M8 54h48"/><path d="M24 38h16" stroke="#5C6652" stroke-width="3"/>',
		'truck' => '<path d="M6 20h32v26H6zM38 28h12l8 8v10H38zM6 46h52"/><circle cx="18" cy="48" r="5" fill="#fff"/><circle cx="46" cy="48" r="5" fill="#fff"/><path d="M12 26h20" stroke="#5C6652" stroke-width="3"/>',
	);
	return $open . ( isset( $icons[ $name ] ) ? $icons[ $name ] : '' ) . '</svg>';
}
