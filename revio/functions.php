<?php
/**
 * Revio Health Centre tema fonksiyonları.
 */

defined( 'ABSPATH' ) || exit;

define( 'REVIO_VER', '1.5.0' );

require_once __DIR__ . '/inc/i18n.php';
require_once __DIR__ . '/inc/customizer.php';
require_once __DIR__ . '/inc/form.php';
require_once __DIR__ . '/inc/seo.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'revio', $uri . '/assets/css/main.css', array(), REVIO_VER );
	wp_enqueue_script( 'revio', $uri . '/assets/js/main.js', array(), REVIO_VER, array( 'strategy' => 'defer', 'in_footer' => true ) );

	// Telefon alanının ülke kodu seçicisi için veri (ülke adları tarayıcıda Intl.DisplayNames ile yerelleştirilir).
	if ( revio_is_landing() ) {
		wp_add_inline_script( 'revio', 'var revioTel=' . wp_json_encode( array(
			'lang'      => revio_lang(),
			'codes'     => revio_dial_codes(),
			'preferred' => array( 'tr', 'gb', 'de', 'nl', 'be', 'fr', 'ie', 'us' ),
			'empty'     => revio_t( 'f_cc_empty' ),
		) ) . ';', 'before' );
	}

	// Tek sayfa: blok kütüphanesi stilleri gereksiz.
	if ( revio_is_landing() ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	}
}, 20 );

// Emoji betiklerini kaldır (gereksiz istek).
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

add_action( 'wp_head', function () {
	$base = get_template_directory_uri() . '/assets/fonts/';
	foreach ( array( 'schibsted-grotesk-latin' ) as $f ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( $base . $f . '.woff2' ) );
	}
}, 1 );

/**
 * Ülke telefon kodları: ISO kodu => alan kodu.
 */
function revio_dial_codes() {
	static $codes = null;
	if ( null === $codes ) {
		$codes = require __DIR__ . '/inc/dial-codes.php';
	}
	return $codes;
}

/**
 * Ana sayfa (TR veya EN) görüntüleniyor mu?
 */
function revio_is_landing() {
	return is_front_page() || '' !== (string) get_query_var( 'revio_lang' );
}

/**
 * /en/ isteğinde, okuma ayarlarından bağımsız olarak tek sayfa şablonunu kullan.
 */
add_filter( 'template_include', function ( $template ) {
	if ( '' !== (string) get_query_var( 'revio_lang' ) ) {
		return get_template_directory() . '/front-page.php';
	}
	return $template;
} );

/**
 * Tema fotoğrafı (assets/img/<ad>.jpg). Dosya yoksa boş döner; ilgili alan fotoğrafsız görünür.
 */
function revio_img( $name, $class = '', $eager = false ) {
	$rel  = 'assets/img/' . $name . '.jpg';
	$size = file_exists( get_template_directory() . '/' . $rel ) ? getimagesize( get_template_directory() . '/' . $rel ) : false;
	if ( ! $size ) {
		return '';
	}
	$alts = revio_t( 'img' );
	return sprintf(
		'<img class="%s" src="%s" alt="%s" width="%d" height="%d" %s decoding="async">',
		esc_attr( $class ),
		esc_url( get_template_directory_uri() . '/' . $rel . '?v=' . REVIO_VER ),
		esc_attr( isset( $alts[ $name ] ) ? $alts[ $name ] : '' ),
		$size[0],
		$size[1],
		$eager ? 'fetchpriority="high"' : 'loading="lazy"'
	);
}

/**
 * Satır içi SVG ikon.
 */
/**
 * Logo: sağlık artısı ve çevresinde noktalı uçuş rotası. Diş dışı tedavilere de uyar; alt satır (Health Centre) alt markaya göre değişebilir. Renk currentColor.
 */
function revio_logo_mark() {
	return '<svg class="logo-mark" viewBox="0 0 48 48" aria-hidden="true" fill="currentColor"><rect x="9" y="21.5" width="27" height="10" rx="3.2"/><rect x="17.5" y="13" width="10" height="27" rx="3.2"/><path d="M4.6 37.5C1.8 19 18.5 4.2 39.8 6.4" fill="none" stroke="currentColor" stroke-width="2.7" stroke-linecap="round" stroke-dasharray="0.1 5.4"/><circle cx="42.6" cy="7" r="3.2"/></svg>';
}

function revio_logo( $class = '' ) {
	return '<span class="logo ' . esc_attr( $class ) . '">' . revio_logo_mark() . '<span class="logo-text"><b>Revio</b><small>Health Centre</small></span></span>';
}

// Site simgesi: yönetim panelinde "Site simgesi" seçilmediyse temanın simgeleri kullanılır.
add_action( 'wp_head', function () {
	if ( has_site_icon() ) {
		return;
	}
	$base = get_template_directory_uri() . '/assets/img/';
	echo '<link rel="icon" href="' . esc_url( $base . 'favicon.svg' ) . '" type="image/svg+xml">' . "\n";
	echo '<link rel="icon" href="' . esc_url( $base . 'favicon-48.png' ) . '" sizes="48x48" type="image/png">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $base . 'apple-touch-icon.png' ) . '">' . "\n";
}, 3 );

function revio_icon( $name ) {
	$paths = array(
		'implant'  => '<path d="M8 3h8l-1 4H9z"/><path d="M9 7h6l-.6 3H9.6z"/><path d="M9.6 10h4.8l-.6 3h-3.6z"/><path d="M10.2 13h3.6L12 21z"/>',
		'crown'    => '<path d="M7 4c-2 0-3 1.6-3 3.8 0 3 1.4 5 2 8.2.3 1.8.8 4 2 4s1.5-2.4 2-4c.4-1.2 1.2-1.6 2-1.6s1.6.4 2 1.6c.5 1.6.8 4 2 4s1.7-2.2 2-4c.6-3.2 2-5.2 2-8.2C20 5.6 19 4 17 4c-1.8 0-3 1-5 1S8.8 4 7 4z"/>',
		'veneer'   => '<path d="M8 3c-2.5 0-4 2-4 5 0 5 2 13 4 13 1.4 0 1.6-3 2.2-5"/><path d="M16 3c2.5 0 4 2 4 5 0 5-2 13-4 13-1.4 0-1.6-3-2.2-5"/><path d="M10 4.6c1.4.4 2.6.4 4 0"/>',
		'spark'    => '<path d="M12 3v4M12 17v4M3 12h4M17 12h4M5.6 5.6l2.8 2.8M15.6 15.6l2.8 2.8M5.6 18.4l2.8-2.8M15.6 8.4l2.8-2.8"/>',
		'root'     => '<path d="M7 4c-2 0-3 1.6-3 3.8 0 3 1.4 5 2 8.2.3 1.8.8 4 2 4s1.5-2.4 2-4c.4-1.2 1.2-1.6 2-1.6s1.6.4 2 1.6c.5 1.6.8 4 2 4s1.7-2.2 2-4c.6-3.2 2-5.2 2-8.2C20 5.6 19 4 17 4c-1.8 0-3 1-5 1S8.8 4 7 4z"/><path d="M12 8v5"/>',
		'align'    => '<path d="M3 9h18M3 15h18"/><rect x="5" y="6" width="3" height="6" rx="1"/><rect x="10.5" y="6" width="3" height="6" rx="1"/><rect x="16" y="6" width="3" height="6" rx="1"/>',
		'doc'      => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h4"/>',
		'chat'     => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>',
		'plane'    => '<path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>',
		'bed'      => '<path d="M3 19V6M3 15h18v4M21 15v-3a3 3 0 0 0-3-3h-7v6"/><circle cx="7" cy="11.5" r="2"/>',
		'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
		'phone'    => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
		'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'pin'      => '<path d="M12 21s-7-6.1-7-11a7 7 0 0 1 14 0c0 4.9-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'globe'    => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
		'shield'   => '<path d="M12 3 4 6v6c0 4.4 3.4 8.3 8 9 4.6-.7 8-4.6 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
		'check'    => '<path d="m5 12 4 4L19 6"/>',
		'chevron'  => '<path d="m6 9 6 6 6-6"/>',
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'plus'     => '<path d="M12 5v14M5 12h14"/>',
		'menu'     => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'    => '<path d="M6 6l12 12M18 6 6 18"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}
