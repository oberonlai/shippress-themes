<?php
/**
 * Toki Workshops: the theme's own words (header, footer, patterns) in the language of the sample content.
 *
 * The language is the one the shared importer used for the sample content (ShipPress_Demo_Import::lang()).
 * The words live in inc/i18n/<lang>.php; anything missing falls back to English.
 *
 * @package toki-workshops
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
function toki_workshops_lang() {
	return class_exists( 'ShipPress_Demo_Import' ) ? ShipPress_Demo_Import::lang() : 'en';
}

/**
 * One theme string in the content language (English when that language has none).
 *
 * @param string $key String key (see inc/i18n/en.php).
 * @return string
 */
function toki_workshops_t( $key ) {
	static $tables = array();
	foreach ( array_unique( array( toki_workshops_lang(), 'en' ) ) as $lang ) {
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
 * Kinetic word: paragraphs with the class tk-word (literal block markup in the patterns) are split into one reveal span per character on output.
 *
 * @param string $content Rendered block HTML.
 * @param array  $block   Parsed block.
 * @return string
 */
function toki_workshops_render_word( $content, $block ) {
	if ( 'core/paragraph' !== ( $block['blockName'] ?? '' ) || false === strpos( $content, 'tk-word' ) || false !== strpos( $content, 'sp-reveal' ) ) {
		return $content;
	}
	return preg_replace_callback(
		'#<p class="([^"]*\btk-word\b[^"]*)">([^<]*)</p>#u',
		function ( $m ) {
			$text  = html_entity_decode( $m[2], ENT_QUOTES, 'UTF-8' );
			$chars = preg_split( '//u', $text, -1, PREG_SPLIT_NO_EMPTY );
			$out   = '';
			foreach ( (array) $chars as $c ) {
				$out .= '<span class="sp-reveal sp-reveal--up" aria-hidden="true">' . ( ' ' === $c ? '&#160;' : esc_html( $c ) ) . '</span>';
			}
			return '<p class="' . $m[1] . '" role="img" aria-label="' . esc_attr( $text ) . '">' . $out . '</p>';
		},
		$content
	);
}
add_filter( 'render_block', 'toki_workshops_render_word', 10, 2 );

/**
 * <html lang>: on a site still set to English whose sample content is in another language, the content's language.
 *
 * @param string $output The lang/dir attributes.
 * @return string
 */
function toki_workshops_language_attributes( $output ) {
	$lang = toki_workshops_lang();
	if ( 'en' === $lang || 0 !== strpos( get_locale(), 'en' ) ) {
		return $output;
	}
	return preg_replace( '/lang="[^"]*"/', 'lang="' . esc_attr( $lang ) . '"', $output );
}
add_filter( 'language_attributes', 'toki_workshops_language_attributes' );

/**
 * A theme string as an escaped attribute value.
 *
 * @param string $key String key.
 * @return string
 */
function toki_workshops_a( $key ) {
	return esc_attr( toki_workshops_t( $key ) );
}

/**
 * URL of a theme image in assets/images/.
 *
 * @param string $file File name.
 * @return string
 */
function toki_workshops_img( $file ) {
	return esc_url( get_theme_file_uri( 'assets/images/' . $file ) );
}

/**
 * Site URL of a path.
 *
 * @param string $path Path such as /work/.
 * @return string
 */
function toki_workshops_url( $path ) {
	return esc_url( home_url( $path ) );
}

/**
 * A theme string with "|" as a forced line break: each part escaped, joined with <br>.
 *
 * @param string $key String key.
 * @return string Escaped HTML.
 */
function toki_workshops_lines( $key ) {
	return implode( '<br>', array_map( 'esc_html', explode( '|', toki_workshops_t( $key ) ) ) );
}

/**
 * A small interface icon as inline SVG (static, no user input).
 *
 * @param string $name Icon name: arrow.
 * @return string SVG markup.
 */
function toki_workshops_icon( $name ) {
	if ( 'arrow' === $name ) {
		return '<svg class="tk-arrow__i" viewBox="0 0 30 30" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10 15h10M16.5 10.5 21 15l-4.5 4.5"/></svg>';
	}
	return '';
}
