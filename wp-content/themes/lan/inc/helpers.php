<?php
/**
 * Safe wrappers around ACF (no fatals when the plugin is inactive).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function lan_get_field( $selector, $post_id = false, $format = true ) {
	return function_exists( 'get_field' ) ? get_field( $selector, $post_id, $format ) : null;
}

function lan_get_sub_field( $selector, $format = true ) {
	return function_exists( 'get_sub_field' ) ? get_sub_field( $selector, $format ) : null;
}

function lan_have_rows( $selector, $post_id = false ) {
	return function_exists( 'have_rows' ) ? have_rows( $selector, $post_id ) : false;
}

function lan_the_row() {
	return function_exists( 'the_row' ) ? the_row() : null;
}

function lan_get_row_layout() {
	return function_exists( 'get_row_layout' ) ? get_row_layout() : false;
}

function lan_option( $selector ) {
	return lan_get_field( $selector, 'option' );
}

/**
 * Inline an SVG file from the theme (used for art that JS animates).
 */
function lan_inline_svg( $relative_path ) {
	$file = get_theme_file_path( $relative_path );
	return is_readable( $file ) ? file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
}

/**
 * Split a textarea value into non-empty paragraphs (blank-line or newline separated).
 */
function lan_paragraphs( $text ) {
	// Note: no \R here — without the /u flag it matches the byte 0x85, which sits inside Cyrillic letters (х, Е…).
	$parts = preg_split( '/(?:\r?\n)+/', trim( (string) $text ) );
	return array_values( array_filter( array_map( 'trim', (array) $parts ) ) );
}

/**
 * Attachment <img> with project defaults (lazy, async decode).
 */
function lan_img( $attachment_id, $class = '', $size = 'full', $lazy = true ) {
	if ( ! $attachment_id ) {
		return '';
	}
	return wp_get_attachment_image(
		$attachment_id,
		$size,
		false,
		array(
			'class'    => $class,
			'loading'  => $lazy ? 'lazy' : 'eager',
			'decoding' => 'async',
		)
	);
}

/**
 * Theme asset URL helper.
 */
function lan_asset( $path ) {
	return esc_url( get_theme_file_uri( 'assets/' . ltrim( $path, '/' ) ) );
}

/**
 * Textarea → safe HTML: blank-line separated blocks become <p>; blocks whose lines all start with "- " become <ul>.
 */
function lan_rich( $text ) {
	$out = '';
	foreach ( preg_split( '/(?:\r?\n){2,}/', trim( (string) $text ) ) as $block ) {
		$block = trim( $block );
		if ( '' === $block ) {
			continue;
		}
		$lines = preg_split( '/\r?\n/', $block );
		if ( count( array_filter( $lines, static fn( $l ) => 0 === strpos( ltrim( $l ), '- ' ) ) ) === count( $lines ) ) {
			$out .= '<ul class="list-disc">';
			foreach ( $lines as $i => $l ) {
				$out .= '<li class="ms-[27px] leading-[28px] ' . ( $i < count( $lines ) - 1 ? 'mb-2' : '' ) . '">' . esc_html( trim( substr( ltrim( $l ), 2 ) ) ) . '</li>';
			}
			$out .= '</ul>';
		} else {
			$out .= '<p class="mb-3 leading-[28px] last:mb-0">' . esc_html( implode( ' ', array_map( 'trim', $lines ) ) ) . '</p>';
		}
	}
	return $out;
}

/**
 * Display format for a Ukrainian phone number: +38 096 95 67 415. Anything else is returned unchanged.
 */
function lan_format_phone( $phone ) {
	$digits = preg_replace( '/\D/', '', (string) $phone );
	if ( 12 === strlen( $digits ) && 0 === strpos( $digits, '380' ) ) {
		return sprintf( '+%s %s %s %s %s', substr( $digits, 0, 2 ), substr( $digits, 2, 3 ), substr( $digits, 5, 2 ), substr( $digits, 7, 2 ), substr( $digits, 9, 3 ) );
	}
	return (string) $phone;
}

/**
 * Heading HTML from an ACF editor: paragraphs and plain new lines become <br>; only <br>, <strong>, <em> survive.
 */
function lan_title_html( $html ) {
	$html = preg_replace( '#</p>\s*<p[^>]*>#i', '<br>', (string) $html );
	$html = preg_replace( '#</?p[^>]*>#i', '', $html );
	$html = preg_replace( '#<br\s*/?>\s*(?:\r?\n)?#i', '<br>', trim( $html ) );
	$html = preg_replace( '#\s*(?:\r?\n)+\s*#', '<br>', $html );
	return wp_kses( $html, array( 'br' => array(), 'strong' => array(), 'b' => array(), 'em' => array(), 'i' => array() ) );
}
