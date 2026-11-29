<?php
/**
 * Tanmono Fabrics: the theme's own words (patterns and template headings) in the
 * language of the site's sample content.
 *
 * The language is the one the shared importer used for the sample content (ShipPress_Demo_Import::lang()). The words
 * live in inc/i18n/<lang>.php; anything missing falls back to English. Sites whose language is not English get the same
 * html lang as their content, so the font stacks follow it.
 *
 * @package tanmono-fabrics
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
function tanmono_fabrics_lang() {
	return class_exists( 'ShipPress_Demo_Import' ) ? ShipPress_Demo_Import::lang() : 'en';
}

/**
 * One theme string in the content language (English when that language has none).
 *
 * @param string $key String key (see inc/i18n/en.php).
 * @return string
 */
function tanmono_fabrics_t( $key ) {
	static $tables = array();
	foreach ( array_unique( array( tanmono_fabrics_lang(), 'en' ) ) as $lang ) {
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
function tanmono_fabrics_language_attributes( $output ) {
	$lang = tanmono_fabrics_lang();
	if ( 'en' === $lang || 0 !== strpos( get_locale(), 'en' ) ) {
		return $output;
	}
	return preg_replace( '/lang="[^"]*"/', 'lang="' . esc_attr( $lang ) . '"', $output );
}
add_filter( 'language_attributes', 'tanmono_fabrics_language_attributes' );

/**
 * A theme string for a PHP attribute (escaped for HTML attributes).
 *
 * @param string $key String key.
 * @return string
 */
function tanmono_fabrics_a( $key ) {
	return esc_attr( tanmono_fabrics_t( $key ) );
}

/**
 * URL of a file in assets/images.
 *
 * @param string $file File name.
 * @return string
 */
function tanmono_fabrics_img( $file ) {
	return esc_url( get_theme_file_uri( 'assets/images/' . $file ) );
}

/**
 * The six department glyphs and the chevron: small line drawings made for this theme (decorative, hidden from
 * assistive technology).
 *
 * @param string $name  'selvedge', 'thread', 'fold', 'stripe', 'button', 'roll' or 'chevron'.
 * @param string $class CSS classes for the svg.
 * @return string SVG markup.
 */
function tanmono_fabrics_icon( $name, $class = 'tf-glyph' ) {
	$a      = 'class="' . esc_attr( $class ) . '" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"';
	$shapes = array(
		'selvedge' => array( '0 0 24 24', 24, 24, '<path d="M8 3v18M3 6h5M3 10h5M3 14h5M3 18h5M12 3v18M16 3v18M20 3v18"/>' ),
		'thread'   => array( '0 0 24 24', 24, 24, '<path d="M3 7h18M3 11h18M3 15h9M12 15c4 0 3 5 8 5"/>' ),
		'fold'     => array( '0 0 24 24', 24, 24, '<path d="M3 8c3-3 6 3 9 0s6-3 9 0M3 15c3-3 6 3 9 0s6-3 9 0"/>' ),
		'stripe'   => array( '0 0 24 24', 24, 24, '<path d="M4 4l16 16M4 10l10 10M10 4l10 10"/>' ),
		'button'   => array( '0 0 24 24', 24, 24, '<circle cx="12" cy="12" r="8"/><circle cx="10" cy="10.500" r=".6"/><circle cx="14" cy="10.500" r=".6"/><circle cx="10" cy="14" r=".6"/><circle cx="14" cy="14" r=".6"/>' ),
		'roll'     => array( '0 0 24 24', 24, 24, '<ellipse cx="7" cy="12" rx="3.500" ry="8"/><path d="M7 4h13M7 20h13M20 4v16"/>' ),
		'chevron'  => array( '0 0 14 10', 14, 10, '<path d="M1.500 1L7 4.500 12.500 1M1.500 5.500L7 9l5.500-3.500"/>' ),
	);
	if ( ! isset( $shapes[ $name ] ) ) {
		return '';
	}
	list( $vb, $w, $h, $d ) = $shapes[ $name ];
	return '<svg ' . $a . ' viewBox="' . $vb . '" width="' . $w . '" height="' . $h . '">' . $d . '</svg>';
}
