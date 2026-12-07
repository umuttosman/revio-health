<?php
/**
 * Ön bilgi talep formu. Her talep yönetim panelinde "Talepler" altında saklanır ve e-posta ile bildirilir
 * (e-posta gitmese bile talep kaybolmaz). Spam koruması: gizli alan, minimum doldurma süresi, IP başına saatlik sınır.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'revio_request', array(
		'labels'          => array(
			'name'          => 'Talepler',
			'singular_name' => 'Talep',
			'all_items'     => 'Tüm talepler',
			'edit_item'     => 'Talebi görüntüle',
			'search_items'  => 'Talep ara',
			'not_found'     => 'Henüz talep yok.',
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_position'   => 25,
		'menu_icon'       => 'dashicons-email-alt',
		'supports'        => array( 'title', 'editor' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
} );

add_action( 'admin_post_nopriv_revio_contact', 'revio_handle_contact' );
add_action( 'admin_post_revio_contact', 'revio_handle_contact' );

function revio_handle_contact() {
	$lang = ( isset( $_POST['lang'] ) && 'en' === $_POST['lang'] ) ? 'en' : 'tr';
	$back = revio_url( $lang );

	$done = function ( $code ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'form', $code, $back ) . '#contact' );
		exit;
	};

	$p = wp_unslash( $_POST );

	// Gizli alan dolu veya form 3 saniyeden kısa sürede gönderildiyse bot kabul et; sessizce "başarılı" dön.
	$ts = isset( $p['ts'] ) ? (int) $p['ts'] : 0;
	if ( ! empty( $p['website'] ) || ( $ts && time() - $ts < 3 ) ) {
		$done( 'ok' );
	}

	$name      = sanitize_text_field( isset( $p['name'] ) ? $p['name'] : '' );
	$email     = sanitize_email( isset( $p['email'] ) ? $p['email'] : '' );
	$phone     = sanitize_text_field( isset( $p['phone'] ) ? $p['phone'] : '' );
	// Ülke kodu seçildiyse numara uluslararası biçime çevrilir (+44 7700 …). Zaten + veya 00 ile yazılmışsa olduğu gibi kalır.
	$cc    = isset( $p['phone_cc'] ) ? strtolower( sanitize_key( $p['phone_cc'] ) ) : '';
	$codes = revio_dial_codes();
	if ( $phone && isset( $codes[ $cc ] ) && ! preg_match( '/^(\+|00)/', $phone ) ) {
		$national = 'it' === $cc ? $phone : preg_replace( '/^0/', '', $phone ); // İtalya'da baştaki 0 numaranın parçasıdır.
		$phone    = '+' . $codes[ $cc ] . ' ' . $national;
	}

	$country   = sanitize_text_field( isset( $p['country'] ) ? $p['country'] : '' );
	$treatment = sanitize_text_field( isset( $p['treatment'] ) ? $p['treatment'] : '' );
	$travel    = sanitize_text_field( isset( $p['travel'] ) ? $p['travel'] : '' );
	$message   = sanitize_textarea_field( isset( $p['message'] ) ? $p['message'] : '' );
	$consent   = ! empty( $p['consent'] );

	if ( ! $name || ( ! is_email( $email ) && strlen( preg_replace( '/\D+/', '', $phone ) ) < 7 ) || ! $consent ) {
		$done( 'missing' );
	}

	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'revio_rl_' . md5( $ip );
	$hit = (int) get_transient( $key );
	if ( $hit >= 5 ) {
		$done( 'limit' );
	}
	set_transient( $key, $hit + 1, HOUR_IN_SECONDS );

	$rows = array(
		'Ad soyad'      => $name,
		'E-posta'       => $email,
		'Telefon'       => $phone,
		'Şehir / ülke'  => $country,
		'Tedavi'        => $treatment,
		'Tedavi zamanı' => $travel,
		'Dil'           => strtoupper( $lang ),
		'Açık rıza'     => 'Evet (' . current_time( 'd.m.Y H:i' ) . ')',
		'Mesaj'         => $message,
	);
	$body = '';
	foreach ( $rows as $label => $val ) {
		$body .= $label . ': ' . ( '' !== $val ? $val : '-' ) . "\n";
	}

	$post_id = wp_insert_post( array(
		'post_type'    => 'revio_request',
		'post_status'  => 'publish',
		'post_title'   => $name . ( $country ? ' – ' . $country : '' ),
		'post_content' => $body,
	) );

	$to      = revio_opt( 'notify_email' );
	$to      = is_email( $to ) ? $to : get_option( 'admin_email' );
	$headers = is_email( $email ) ? array( 'Reply-To: ' . $name . ' <' . $email . '>' ) : array();
	$mailed  = wp_mail( $to, 'Yeni ön bilgi talebi: ' . $name, $body, $headers );

	$done( ( $post_id && ! is_wp_error( $post_id ) ) || $mailed ? 'ok' : 'error' );
}

// Talep listesinde içerik sütunu.
add_filter( 'manage_revio_request_posts_columns', function ( $cols ) {
	return array(
		'cb'           => $cols['cb'],
		'title'        => 'Ad / Ülke',
		'revio_detail' => 'Talep',
		'date'         => $cols['date'],
	);
} );

add_action( 'manage_revio_request_posts_custom_column', function ( $col, $post_id ) {
	if ( 'revio_detail' === $col ) {
		echo nl2br( esc_html( wp_trim_words( get_post_field( 'post_content', $post_id ), 40 ) ) );
	}
}, 10, 2 );
