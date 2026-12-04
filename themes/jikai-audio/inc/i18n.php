<?php
/**
 * Jikai Audio: the theme's own words (header, footer, patterns) in the language of the sample content.
 *
 * The language is the one the shared importer used for the sample content (ShipPress_Demo_Import::lang()).
 * The words live in inc/i18n/<lang>.php; anything missing falls back to English.
 *
 * @package jikai-audio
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
function jikai_audio_lang() {
	return class_exists( 'ShipPress_Demo_Import' ) ? ShipPress_Demo_Import::lang() : 'en';
}

/**
 * One theme string in the content language (English when that language has none).
 *
 * @param string $key String key (see inc/i18n/en.php).
 * @return string
 */
function jikai_audio_t( $key ) {
	static $tables = array();
	foreach ( array_unique( array( jikai_audio_lang(), 'en' ) ) as $lang ) {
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
function jikai_audio_language_attributes( $output ) {
	$lang = jikai_audio_lang();
	if ( 'en' === $lang || 0 !== strpos( get_locale(), 'en' ) ) {
		return $output;
	}
	return preg_replace( '/lang="[^"]*"/', 'lang="' . esc_attr( $lang ) . '"', $output );
}
add_filter( 'language_attributes', 'jikai_audio_language_attributes' );

/**
 * A theme string as an escaped attribute value.
 *
 * @param string $key String key.
 * @return string
 */
function jikai_audio_a( $key ) {
	return esc_attr( jikai_audio_t( $key ) );
}

/**
 * URL of a theme image in assets/images/.
 *
 * @param string $file File name.
 * @return string
 */
function jikai_audio_img( $file ) {
	return esc_url( get_theme_file_uri( 'assets/images/' . $file ) );
}

/**
 * Site URL of a path.
 *
 * @param string $path Path such as /work/.
 * @return string
 */
function jikai_audio_url( $path ) {
	return esc_url( home_url( $path ) );
}

/**
 * A theme string with "|" as a forced line break: each part escaped, joined with <br>.
 *
 * @param string $key String key.
 * @return string Escaped HTML.
 */
function jikai_audio_lines( $key ) {
	return implode( '<br>', array_map( 'esc_html', explode( '|', jikai_audio_t( $key ) ) ) );
}

/**
 * A small interface icon as inline SVG (static, no user input).
 *
 * @param string $name Icon name: all, interview, roundtable, narrative, field, arrow.
 * @return string SVG markup.
 */
function jikai_audio_icon( $name ) {
	$open = '<svg class="ja-ico ja-ico--' . $name . '" viewBox="0 0 22 22" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">';
	$paths = array(
		'all'         => '<rect x="2" y="2" width="7" height="7" rx="1"/><rect x="13" y="2" width="7" height="7" rx="1"/><rect x="2" y="13" width="7" height="7" rx="1"/><rect x="13" y="13" width="7" height="7" rx="1"/>',
		'interview'   => '<rect x="3" y="5" width="5" height="9" rx="2.5"/><rect x="14" y="5" width="5" height="9" rx="2.5"/><path d="M5.5 17h0M16.5 17h0M8 9.5h6"/>',
		'roundtable'  => '<circle cx="11" cy="11" r="4"/><circle cx="11" cy="3" r="1.2"/><circle cx="19" cy="11" r="1.2"/><circle cx="11" cy="19" r="1.2"/><circle cx="3" cy="11" r="1.2"/>',
		'narrative'   => '<path d="M5 2.5h9l3 3v14H5z"/><path d="M8 9h6M8 12.5h6M8 16h4"/>',
		'field'       => '<path d="M2 11h2.5M6.5 7v8M10 4v14M13.5 7.5v7M17 9v4M19.5 11H20"/>',
	);
	return isset( $paths[ $name ] ) ? $open . $paths[ $name ] . '</svg>' : '';
}

/**
 * The thin arrow used inside the arrow discs (static markup).
 *
 * @return string SVG markup.
 */
function jikai_audio_arrow() {
	return '<svg viewBox="0 0 22 22" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 11h15M12.5 5.5L18 11l-5.5 5.5"/></svg>';
}
