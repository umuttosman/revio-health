<?php
/**
 * Başlık, açıklama, hreflang, Open Graph ve yapılandırılmış veri (schema.org).
 * Yoast/Rank Math gibi bir SEO eklentisi kurulursa bu çıktı ile çakışmaması için o eklentinin ana sayfa ayarlarını boş bırakın.
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'pre_get_document_title', function ( $title ) {
	return revio_is_landing() ? revio_t( 'meta_title' ) : $title;
} );

add_action( 'wp_head', function () {
	if ( ! revio_is_landing() ) {
		return;
	}
	$url  = revio_url();
	$desc = revio_t( 'meta_description' );

	echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	echo '<link rel="alternate" hreflang="tr" href="' . esc_url( revio_url( 'tr' ) ) . '">' . "\n";
	echo '<link rel="alternate" hreflang="en" href="' . esc_url( revio_url( 'en' ) ) . '">' . "\n";
	echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( revio_url( 'en' ) ) . '">' . "\n";
	echo '<meta property="og:type" content="website">' . "\n";
	echo '<meta property="og:site_name" content="Revio Health Centre">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( revio_t( 'meta_title' ) ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:locale" content="' . esc_attr( revio_t( 'og_locale' ) ) . '">' . "\n";
	echo '<meta name="theme-color" content="#1a1260">' . "\n";
	$og = get_template_directory_uri() . '/assets/img/og-' . revio_lang() . '.jpg';
	echo '<meta property="og:image" content="' . esc_url( $og ) . '">' . "\n";
	echo '<meta property="og:image:width" content="1200">' . "\n";
	echo '<meta property="og:image:height" content="630">' . "\n";
	echo '<meta property="og:image:alt" content="Revio Health Centre">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";

	$schema = array(
		'@context'  => 'https://schema.org',
		'@type'     => 'Organization',
		'name'      => 'Revio Health Centre',
		'url'       => revio_url( 'tr' ),
		'description' => revio_t( 'meta_description' ),
		'inLanguage' => array( 'tr', 'en' ),
	);
	if ( revio_opt( 'phone' ) ) {
		$schema['telephone'] = revio_opt( 'phone' );
	}
	if ( revio_opt( 'email' ) ) {
		$schema['email'] = revio_opt( 'email' );
	}
	if ( revio_opt( 'address_tr' ) ) {
		$schema['address'] = revio_opt( 'address_tr' );
	}
	if ( revio_opt( 'instagram' ) ) {
		$schema['sameAs'] = array( revio_opt( 'instagram' ) );
	}
	$logo_id         = get_theme_mod( 'custom_logo' );
	$schema['logo']  = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : get_template_directory_uri() . '/assets/img/logo-512.png';
	$schema['image'] = get_template_directory_uri() . '/assets/img/og-en.jpg';
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 2 );
