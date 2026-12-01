<?php
/**
 * Fuda Signworks: the theme's own words (header button, footer, patterns) in the language of the sample content.
 *
 * The language is the one the shared importer used for the sample content (ShipPress_Demo_Import::lang()).
 * The words live in inc/i18n/<lang>.php; anything missing falls back to English.
 *
 * @package fuda-signworks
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
function fuda_signworks_lang() {
	return class_exists( 'ShipPress_Demo_Import' ) ? ShipPress_Demo_Import::lang() : 'en';
}

/**
 * One theme string in the content language (English when that language has none).
 *
 * @param string $key String key (see inc/i18n/en.php).
 * @return string
 */
function fuda_signworks_t( $key ) {
	static $tables = array();
	foreach ( array_unique( array( fuda_signworks_lang(), 'en' ) ) as $lang ) {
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
function fuda_signworks_language_attributes( $output ) {
	$lang = fuda_signworks_lang();
	if ( 'en' === $lang || 0 !== strpos( get_locale(), 'en' ) ) {
		return $output;
	}
	return preg_replace( '/lang="[^"]*"/', 'lang="' . esc_attr( $lang ) . '"', $output );
}
add_filter( 'language_attributes', 'fuda_signworks_language_attributes' );

/**
 * A theme string as an escaped attribute value.
 *
 * @param string $key String key.
 * @return string
 */
function fuda_signworks_a( $key ) {
	return esc_attr( fuda_signworks_t( $key ) );
}

/**
 * URL of a theme image in assets/images/.
 *
 * @param string $file File name.
 * @return string
 */
function fuda_signworks_img( $file ) {
	return esc_url( get_theme_file_uri( 'assets/images/' . $file ) );
}

/**
 * Site URL of a path.
 *
 * @param string $path Path such as /work/.
 * @return string
 */
function fuda_signworks_url( $path ) {
	return esc_url( home_url( $path ) );
}

/**
 * A theme string with "|" as a forced line break: each part escaped, joined with <br>.
 *
 * @param string $key String key.
 * @return string Escaped HTML.
 */
function fuda_signworks_lines( $key ) {
	return implode( '<br>', array_map( 'esc_html', explode( '|', fuda_signworks_t( $key ) ) ) );
}

/**
 * A small hand-drawn pen mark as inline SVG (swoosh, flourish, ellipse, arrow, tick).
 *
 * @param string $name Mark name.
 * @return string SVG markup (static, no user input).
 */
function fuda_signworks_icon( $name ) {
	$a = 'fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke" aria-hidden="true" focusable="false"';
	switch ( $name ) {
		case 'swoosh':
			return '<svg class="fs-swoosh" viewBox="0 0 230 14" preserveAspectRatio="none" ' . $a . '><path d="M2 9.5 C38 3.5 88 12.5 142 6.8 S208 3.2 228 7.6" stroke-width="1.5"/></svg>';
		case 'flourish':
			return '<svg class="fs-flourish" viewBox="0 0 80 40" ' . $a . '><path d="M3 37 C12 16 34 5 58 7 C66 8 72 11 77 16" stroke-width="1.5"/></svg>';
		case 'ellipse':
			return '<svg class="fs-ellipse" viewBox="0 0 200 80" preserveAspectRatio="none" ' . str_replace( ' vector-effect="non-scaling-stroke"', '', $a ) . '><path pathLength="1" d="M36 22 C70 6 150 4 182 26 C204 44 168 70 104 74 C46 77 6 62 10 40 C13 22 54 10 96 8 C120 7 142 10 156 15" stroke-width="1.5"/></svg>';
		case 'arrow':
			return '<svg class="fs-arrow" viewBox="0 0 24 24" width="24" height="24" ' . $a . '><path d="M3.5 12h16M13.5 6l6 6-6 6" stroke-width="1.25"/></svg>';
		case 'tick':
			return '<svg class="fs-tick" viewBox="0 0 16 16" width="16" height="16" ' . $a . '><path d="M2 8.6 5.8 12.4 14 3" stroke-width="1.5"/></svg>';
	}
	return '';
}
