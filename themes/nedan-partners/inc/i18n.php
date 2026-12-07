<?php
/**
 * Nedan Partners: the theme's own words (header, footer, patterns) in the language of the sample content.
 *
 * The language is the one the shared importer used for the sample content (ShipPress_Demo_Import::lang()).
 * The words live in inc/i18n/<lang>.php; anything missing falls back to English.
 *
 * @package nedan-partners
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
function nedan_partners_lang() {
	return class_exists( 'ShipPress_Demo_Import' ) ? ShipPress_Demo_Import::lang() : 'en';
}

/**
 * One theme string in the content language (English when that language has none).
 *
 * @param string $key String key (see inc/i18n/en.php).
 * @return string
 */
function nedan_partners_t( $key ) {
	static $tables = array();
	foreach ( array_unique( array( nedan_partners_lang(), 'en' ) ) as $lang ) {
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
function nedan_partners_language_attributes( $output ) {
	$lang = nedan_partners_lang();
	if ( 'en' === $lang || 0 !== strpos( get_locale(), 'en' ) ) {
		return $output;
	}
	return preg_replace( '/lang="[^"]*"/', 'lang="' . esc_attr( $lang ) . '"', $output );
}
add_filter( 'language_attributes', 'nedan_partners_language_attributes' );

/**
 * A theme string as an escaped attribute value.
 *
 * @param string $key String key.
 * @return string
 */
function nedan_partners_a( $key ) {
	return esc_attr( nedan_partners_t( $key ) );
}

/**
 * URL of a theme image in assets/images/.
 *
 * @param string $file File name.
 * @return string
 */
function nedan_partners_img( $file ) {
	return esc_url( get_theme_file_uri( 'assets/images/' . $file ) );
}

/**
 * Site URL of a path.
 *
 * @param string $path Path such as /contact/.
 * @return string
 */
function nedan_partners_url( $path ) {
	return esc_url( home_url( $path ) );
}

/**
 * Link to the home page in one content language (WPML or Polylang permalink when present, ?lang= otherwise).
 *
 * @param string $code Language code.
 * @return string
 */
function nedan_partners_lang_url( $code ) {
	if ( function_exists( 'pll_the_languages' ) && function_exists( 'pll_home_url' ) ) {
		return pll_home_url( $code );
	}
	if ( defined( 'ICL_SITEPRESS_VERSION' ) ) {
		return apply_filters( 'wpml_permalink', home_url( '/' ), $code );
	}
	return add_query_arg( 'lang', $code, home_url( '/' ) );
}
