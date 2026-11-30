<?php
/**
 * Ukifune Hotel: the theme's own words (patterns and template headings) in the
 * language of the site's sample content.
 *
 * The language is the one the shared importer used for the sample content (ShipPress_Demo_Import::lang(): the
 * `shippress_demo_lang` option ShipPress sets from its interface language, else the site language). The words live in
 * inc/i18n/<lang>.php; anything missing falls back to English. Sites whose language is not English get the same
 * html lang as their content, so the font stacks follow it.
 *
 * @package ukifune-hotel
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
function ukifune_hotel_lang() {
	return class_exists( 'ShipPress_Demo_Import' ) ? ShipPress_Demo_Import::lang() : 'en';
}

/**
 * One theme string in the content language (English when that language has none).
 *
 * @param string $key String key (see inc/i18n/en.php).
 * @return string
 */
function ukifune_hotel_t( $key ) {
	static $tables = array();
	foreach ( array_unique( array( ukifune_hotel_lang(), 'en' ) ) as $lang ) {
		if ( ! isset( $tables[ $lang ] ) ) {
			$file             = __DIR__ . '/i18n/' . $lang . '.php';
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
function ukifune_hotel_language_attributes( $output ) {
	$lang = ukifune_hotel_lang();
	if ( 'en' === $lang || 0 !== strpos( get_locale(), 'en' ) ) {
		return $output;
	}
	return preg_replace( '/lang="[^"]*"/', 'lang="' . esc_attr( $lang ) . '"', $output );
}
add_filter( 'language_attributes', 'ukifune_hotel_language_attributes' );

/**
 * A theme string for a PHP attribute (escaped for HTML attributes).
 *
 * @param string $key String key.
 * @return string
 */
function ukifune_hotel_a( $key ) {
	return esc_attr( ukifune_hotel_t( $key ) );
}

/**
 * URL of a file in assets/images.
 *
 * @param string $file File name.
 * @return string
 */
function ukifune_hotel_img( $file ) {
	return esc_url( get_theme_file_uri( 'assets/images/' . $file ) );
}

/**
 * Small inline drawings made for this theme (decorative, hidden from assistive technology).
 *
 * @param string $name  'hull' (hull line over a waterline), 'pager' (vertical double chevron), 'chev' (right chevron) or 'caret' (up caret).
 * @param string $class CSS classes for the svg.
 * @return string SVG markup.
 */
function ukifune_hotel_icon( $name = 'hull', $class = 'uk-hull' ) {
	$a = 'class="' . esc_attr( $class ) . '" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="square"';
	if ( 'hull' === $name ) {
		return '<svg ' . $a . ' viewBox="0 0 48 20" width="48" height="20"><path d="M3 5h42l-6 8H9z"/><path d="M0 18h48" stroke-width="1"/></svg>';
	}
	if ( 'pager' === $name ) {
		return '<svg ' . $a . ' viewBox="0 0 12 16" width="12" height="16"><path d="M2 6l4-4 4 4M2 10l4 4 4-4"/></svg>';
	}
	if ( 'chev' === $name ) {
		return '<svg ' . $a . ' viewBox="0 0 8 14" width="8" height="14"><path d="M1 1l6 6-6 6"/></svg>';
	}
	if ( 'caret' === $name ) {
		return '<svg ' . $a . ' viewBox="0 0 12 8" width="12" height="8"><path d="M1 7l5-5 5 5"/></svg>';
	}
	return '';
}

/**
 * The language codes at the top left of the masthead, the current one in bold. The language follows the sample content.
 *
 * @return string Escaped HTML.
 */
function ukifune_hotel_lang_codes() {
	$codes = array(
		'en'    => 'EN',
		'zh-TW' => 'ZH',
		'ja'    => 'JA',
		'fr'    => 'FR',
		'de'    => 'DE',
	);
	$cur   = ukifune_hotel_lang();
	$out   = array();
	foreach ( $codes as $lang => $code ) {
		$out[] = $lang === $cur ? '<b>' . esc_html( $code ) . '</b>' : '<span>' . esc_html( $code ) . '</span>';
	}
	return implode( ' <i>&middot;</i> ', $out );
}
