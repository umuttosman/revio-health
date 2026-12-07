<?php
/**
 * Görünüm > Özelleştir > "Revio: İletişim ve Yasal Bilgiler".
 * İletişim ve yasal bilgiler buradan girilir; boş bırakılan alan sitede gösterilmez.
 */

defined( 'ABSPATH' ) || exit;

function revio_fields() {
	return array(
		'phone'         => array( 'Telefon (görünen)', '+90 531 847 62 34', 'text' ),
		'whatsapp'      => array( 'WhatsApp numarası (yalnız rakam, ülke koduyla: 905xxxxxxxxx)', '905318476234', 'text' ),
		'email'         => array( 'E-posta (sitede görünen)', '', 'email' ),
		'notify_email'  => array( 'Form bildirimlerinin gideceği e-posta (boşsa yönetici e-postası)', '', 'email' ),
		'address_tr'    => array( 'Adres (Türkçe)', '', 'textarea' ),
		'address_en'    => array( 'Adres (İngilizce)', '', 'textarea' ),
		'hours_tr'      => array( 'Çalışma saatleri (Türkçe)', '', 'text' ),
		'hours_en'      => array( 'Çalışma saatleri (İngilizce)', '', 'text' ),
		'map_url'       => array( 'Google Haritalar yerleştirme (embed) adresi', '', 'url' ),
		'instagram'     => array( 'Instagram adresi', '', 'url' ),
		'company'       => array( 'Şirket unvanı (KVKK veri sorumlusu)', 'Revio Health Centre', 'text' ),
		'manager'       => array( 'Mesul müdür (ad soyad, unvan)', '', 'text' ),
		'permit'        => array( 'Ruhsat / faaliyet izin bilgisi', '', 'text' ),
		'license_no'    => array( 'Uluslararası Sağlık Turizmi Yetki Belgesi no', '', 'text' ),
	);
}

/**
 * Ayar değeri.
 */
function revio_opt( $key ) {
	$fields  = revio_fields();
	$default = isset( $fields[ $key ] ) ? $fields[ $key ][1] : '';
	return trim( (string) get_theme_mod( 'revio_' . $key, $default ) );
}

/**
 * Dile göre ayar değeri (address, hours).
 */
function revio_opt_l( $key ) {
	$val = revio_opt( $key . '_' . revio_lang() );
	return '' !== $val ? $val : revio_opt( $key . '_tr' );
}

function revio_whatsapp_url() {
	$num = preg_replace( '/\D+/', '', revio_opt( 'whatsapp' ) );
	if ( ! $num ) {
		return '';
	}
	return 'https://wa.me/' . $num . '?text=' . rawurlencode( revio_t( 'wa_text' ) );
}

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'revio', array(
		'title'       => 'Revio: İletişim ve Yasal Bilgiler',
		'priority'    => 30,
		'description' => 'Boş bırakılan alanlar sitede gösterilmez. Mesul müdür, ruhsat ve yetki belgesi bilgilerinin doldurulması yasal olarak gereklidir.',
	) );

	$sanitize = array(
		'text'     => 'sanitize_text_field',
		'textarea' => 'sanitize_textarea_field',
		'email'    => 'sanitize_email',
		'url'      => 'esc_url_raw',
	);

	foreach ( revio_fields() as $key => $f ) {
		list( $label, $default, $type ) = $f;
		$wp_customize->add_setting( 'revio_' . $key, array(
			'default'           => $default,
			'sanitize_callback' => $sanitize[ $type ],
		) );
		$wp_customize->add_control( 'revio_' . $key, array(
			'label'   => $label,
			'section' => 'revio',
			'type'    => $type,
		) );
	}
} );
