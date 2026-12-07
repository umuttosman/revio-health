<?php
/**
 * Dil desteği: Türkçe ana adreste (/), İngilizce /en/ adresinde.
 * Eklenti gerektirmez. Metinler inc/strings-tr.php ve inc/strings-en.php içindedir.
 */

defined( 'ABSPATH' ) || exit;

function revio_register_rewrites() {
	add_rewrite_rule( '^en/?$', 'index.php?revio_lang=en', 'top' );
}
add_action( 'init', 'revio_register_rewrites' );

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'revio_lang';
	return $vars;
} );

// Tema etkinleştirildiğinde /en/ kuralını kaydet.
add_action( 'after_switch_theme', function () {
	revio_register_rewrites();
	flush_rewrite_rules();
} );

// /en adresini /en/ olarak tekilleştir; WordPress'in ana sayfaya yönlendirmesini engelle.
add_filter( 'redirect_canonical', function ( $redirect ) {
	return '' !== (string) get_query_var( 'revio_lang' ) ? false : $redirect;
} );

/**
 * Geçerli dil: 'tr' veya 'en'.
 */
function revio_lang() {
	return 'en' === get_query_var( 'revio_lang' ) ? 'en' : 'tr';
}

/**
 * Belirtilen dilin ana sayfa adresi (kalıcı bağlantılar kapalıysa ?revio_lang=en).
 */
function revio_url( $lang = null ) {
	$lang = $lang ? $lang : revio_lang();
	if ( 'en' !== $lang ) {
		return home_url( '/' );
	}
	return get_option( 'permalink_structure' ) ? home_url( '/en/' ) : add_query_arg( 'revio_lang', 'en', home_url( '/' ) );
}

/**
 * Dil dizisini yükler.
 */
function revio_strings( $lang = null ) {
	static $cache = array();
	$lang = $lang ? $lang : revio_lang();
	if ( ! isset( $cache[ $lang ] ) ) {
		$cache[ $lang ] = require __DIR__ . '/strings-' . $lang . '.php';
	}
	return $cache[ $lang ];
}

/**
 * Metin döndürür (dizi değerler için de kullanılır).
 */
function revio_t( $key ) {
	$s = revio_strings();
	return isset( $s[ $key ] ) ? $s[ $key ] : '';
}

/**
 * Kaçışlı metin yazdırır.
 */
function revio_e( $key ) {
	echo esc_html( revio_t( $key ) );
}

add_filter( 'language_attributes', function ( $output ) {
	if ( is_admin() ) {
		return $output;
	}
	return 'lang="' . ( 'en' === revio_lang() ? 'en' : 'tr' ) . '"';
} );
