<?php
/**
 * Theme setup: SVG uploads, head flag for JS-dependent styles.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'after_setup_theme',
	static function () {
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		remove_theme_support( 'core-block-patterns' );
	}
);

// SVG upload support (1/2).
add_filter(
	'upload_mimes',
	static function ( $mimes ) {
		$mimes['svg']  = 'image/svg+xml';
		$mimes['svgz'] = 'image/svg+xml';
		return $mimes;
	}
);

// SVG upload support (2/2): keep WP 4.7.1+ from re-blocking the file after MIME detection.
add_filter(
	'wp_check_filetype_and_ext',
	static function ( $data, $file, $filename, $mimes ) {
		if ( ! empty( $data['ext'] ) && ! empty( $data['type'] ) ) {
			return $data;
		}
		$ext = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );
		if ( 'svg' === $ext || 'svgz' === $ext ) {
			$data['ext']             = $ext;
			$data['type']            = 'image/svg+xml';
			$data['proper_filename'] = $filename;
		}
		return $data;
	},
	10,
	4
);

// Elements with data-anim are hidden only when JS runs.
add_action(
	'wp_head',
	static function () {
		echo '<script>document.documentElement.classList.add("mw-js")</script>' . "\n";
	},
	1
);

// Favicon (theme asset; also answers /favicon.ico requests that bypass <head>).
add_action(
	'wp_head',
	static function () {
		echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( get_theme_file_uri( 'assets/img/favicon.png' ) ) . '">' . "\n";
	},
	3
);
add_action(
	'login_head',
	static function () {
		echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( get_theme_file_uri( 'assets/img/favicon.png' ) ) . '">' . "\n";
	}
);
add_action(
	'admin_head',
	static function () {
		echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( get_theme_file_uri( 'assets/img/favicon.png' ) ) . '">' . "\n";
	}
);
// Core would print its own default icon when no Site Icon is set; ours is already in <head>.
remove_action( 'wp_head', 'wp_site_icon', 99 );
