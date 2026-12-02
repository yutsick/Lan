<?php
/**
 * Contact form handler: public REST endpoint (no nonce → safe with full-page cache),
 * honeypot + per-IP rate limit, e-mail to Options → "Email для заявок" (fallback: admin e-mail).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'rest_api_init',
	static function () {
		register_rest_route(
			'lan/v1',
			'/contact',
			array(
				'methods'             => 'POST',
				'permission_callback' => '__return_true',
				'callback'            => 'lan_handle_contact',
			)
		);
	}
);

function lan_handle_contact( WP_REST_Request $request ) {
	// Honeypot: bots fill the hidden field. Pretend success.
	if ( '' !== trim( (string) $request->get_param( 'website' ) ) ) {
		return array( 'ok' => true );
	}

	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'lan_cf_' . md5( $ip );
	if ( (int) get_transient( $key ) >= 3 ) {
		return new WP_REST_Response( array( 'ok' => false, 'message' => 'Забагато спроб. Спробуйте за кілька хвилин.' ), 429 );
	}

	$name    = sanitize_text_field( (string) $request->get_param( 'name' ) );
	$email   = sanitize_email( (string) $request->get_param( 'email' ) );
	$phone   = sanitize_text_field( (string) $request->get_param( 'phone' ) );
	$message = sanitize_textarea_field( (string) $request->get_param( 'message' ) );
	$consent = filter_var( $request->get_param( 'consent' ), FILTER_VALIDATE_BOOLEAN );

	if ( strlen( $name ) < 2 || ! is_email( $email ) || strlen( preg_replace( '/\D/', '', $phone ) ) < 9 || ! $consent ) {
		return new WP_REST_Response( array( 'ok' => false, 'message' => 'Перевірте, будь ласка, заповнення полів.' ), 422 );
	}

	set_transient( $key, (int) get_transient( $key ) + 1, 10 * MINUTE_IN_SECONDS );

	$to   = lan_option( 'contact_email' ) ?: get_option( 'admin_email' );
	$body = "Ім’я: {$name}\nEmail: {$email}\nТелефон: {$phone}\n\nПовідомлення:\n{$message}\n";
	$sent = wp_mail(
		$to,
		'Нова заявка з сайту ' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
		$body,
		array( 'Reply-To: ' . $name . ' <' . $email . '>' )
	);

	if ( ! $sent ) {
		return new WP_REST_Response( array( 'ok' => false, 'message' => 'Не вдалося надіслати. Спробуйте пізніше.' ), 500 );
	}

	return array( 'ok' => true );
}
