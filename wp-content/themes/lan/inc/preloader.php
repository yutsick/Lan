<?php
/**
 * One-shot preloader (front page only). The decision (run/skip) is made in the browser from a cookie,
 * never in PHP, so it works with full-page cache.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LAN_PRELOADER_COOKIE', 'lan_pl' );
define( 'LAN_PRELOADER_DAYS', 14 );

function lan_preloader_enabled() {
	if ( ! is_front_page() ) {
		return false;
	}
	$value = lan_option( 'preloader_enabled' );
	return null === $value ? true : (bool) $value;
}

// Before first paint: html.lan-pl-run (play) or html.lan-pl-skip (cookie present / reduced motion).
add_action(
	'wp_head',
	static function () {
		if ( ! lan_preloader_enabled() ) {
			return;
		}
		echo '<script>(function(){var d=document.documentElement;'
			. 'var s=document.cookie.indexOf("' . esc_js( LAN_PRELOADER_COOKIE ) . '=1")>-1||matchMedia("(prefers-reduced-motion: reduce)").matches;'
			. 'd.classList.add(s?"lan-pl-skip":"lan-pl-run")})()</script>' . "\n";
	},
	2
);

// Backdrop that hides the page while the art is being drawn (CSS shows it only under .lan-pl-run).
add_action(
	'wp_body_open',
	static function () {
		if ( lan_preloader_enabled() ) {
			echo '<div class="lan-pl" aria-hidden="true"></div>' . "\n";
		}
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( lan_preloader_enabled() ) {
			wp_localize_script( 'lan', 'lanPreloader', array(
				'cookie' => LAN_PRELOADER_COOKIE,
				'days'   => LAN_PRELOADER_DAYS,
			) );
		}
	},
	20
);
