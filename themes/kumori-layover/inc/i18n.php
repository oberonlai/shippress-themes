<?php
/**
 * Kumori Layover Hotel: the theme's own words (patterns and template headings) in the
 * language of the site's sample content.
 *
 * The language is the one the shared importer used for the sample content (ShipPress_Demo_Import::lang(): the
 * `shippress_demo_lang` option ShipPress sets from its interface language, else the site language). The words live in
 * inc/i18n/<lang>.php; anything missing falls back to English. Sites whose language is not English get the same
 * html lang as their content, so the font stacks follow it.
 *
 * @package kumori-layover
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
function kumori_layover_lang() {
	return class_exists( 'ShipPress_Demo_Import' ) ? ShipPress_Demo_Import::lang() : 'en';
}

/**
 * One theme string in the content language (English when that language has none).
 *
 * @param string $key String key (see inc/i18n/en.php).
 * @return string
 */
function kumori_layover_t( $key ) {
	static $tables = array();
	foreach ( array_unique( array( kumori_layover_lang(), 'en' ) ) as $lang ) {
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
function kumori_layover_language_attributes( $output ) {
	$lang = kumori_layover_lang();
	if ( 'en' === $lang || 0 !== strpos( get_locale(), 'en' ) ) {
		return $output;
	}
	return preg_replace( '/lang="[^"]*"/', 'lang="' . esc_attr( $lang ) . '"', $output );
}
add_filter( 'language_attributes', 'kumori_layover_language_attributes' );

/**
 * A theme string with "|" as a forced line break: each part escaped, joined with <br class="kl-br"> (hidden on narrow screens).
 *
 * @param string $key String key (see inc/i18n/en.php).
 * @return string Escaped HTML.
 */
function kumori_layover_lines( $key ) {
	return implode( ' <br class="kl-br">', array_map( 'esc_html', explode( '|', kumori_layover_t( $key ) ) ) );
}

/**
 * A theme string for a PHP attribute (escaped for HTML attributes).
 *
 * @param string $key String key.
 * @return string
 */
function kumori_layover_a( $key ) {
	return esc_attr( kumori_layover_t( $key ) );
}

/**
 * URL of a file in assets/images.
 *
 * @param string $file File name.
 * @return string
 */
function kumori_layover_img( $file ) {
	return esc_url( get_theme_file_uri( 'assets/images/' . $file ) );
}

/**
 * Small inline drawings made for this theme (decorative, hidden from assistive technology).
 *
 * @param string $name  'caret' (utility-row triangle), 'plus', 'minus' or one of the ready-list icons.
 * @param string $class CSS classes for the svg.
 * @return string SVG markup.
 */
function kumori_layover_icon( $name = 'caret', $class = 'kl-ico' ) {
	$a = 'class="' . esc_attr( $class ) . '" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"';
	$paths = array(
		'caret'    => array( '0 0 10 6', 10, 6, '<path d="M1 1l4 4 4-4" fill="currentColor" stroke="none"/>' ),
		'curtain'  => array( '0 0 20 20', 20, 20, '<path d="M3 3h14M5 3v14M9 3v14M12 3c0 5 3 8 5 14"/>' ),
		'thermo'   => array( '0 0 20 20', 20, 20, '<path d="M8 12V4a2 2 0 014 0v8a4 4 0 11-4 0zM10 7v7"/>' ),
		'phone'    => array( '0 0 20 20', 20, 20, '<path d="M5 3h10v14H5zM8 6h4M10 14.500v.01"/>' ),
		'hanger'   => array( '0 0 20 20', 20, 20, '<path d="M10 7V5.500a1.500 1.500 0 10-1.500-1.500M10 7l8 6H2zM2 13v3h16v-3"/>' ),
		'iron'     => array( '0 0 20 20', 20, 20, '<path d="M2 14h16c0-4-3-8-8-8H6a4 4 0 00-4 4zM2 17h16"/>' ),
		'bottle'   => array( '0 0 20 20', 20, 20, '<path d="M8 2h4v3l2 3v10H6V8l2-3zM6 11h8"/>' ),
		'meal'     => array( '0 0 20 20', 20, 20, '<path d="M3 8h14v9H3zM6 8V5h8v3M10 11v3"/>' ),
		'moon'     => array( '0 0 20 20', 20, 20, '<path d="M16 12.500A7 7 0 017.500 4 7 7 0 1016 12.500z"/>' ),
		'plus'     => array( '0 0 14 14', 14, 14, '<path d="M7 1v12M1 7h12"/>' ),
		'minus'    => array( '0 0 14 14', 14, 14, '<path d="M1 7h12"/>' ),
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	list( $vb, $w, $h, $d ) = $paths[ $name ];
	return '<svg ' . $a . ' viewBox="' . $vb . '" width="' . $w . '" height="' . $h . '">' . $d . '</svg>';
}
