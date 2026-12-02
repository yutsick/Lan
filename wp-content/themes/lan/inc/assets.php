<?php
/**
 * Front-end assets (pre-built into build/, committed to git).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		$css = get_theme_file_path( 'build/style.css' );
		$js  = get_theme_file_path( 'build/script.min.js' );

		wp_enqueue_style( 'lan', get_theme_file_uri( 'build/style.css' ), array(), file_exists( $css ) ? filemtime( $css ) : LAN_VERSION );
		wp_enqueue_script(
			'lan',
			get_theme_file_uri( 'build/script.min.js' ),
			array(),
			file_exists( $js ) ? filemtime( $js ) : LAN_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
);

// The theme is fully custom: drop core front-end styles the design does not use.
add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	},
	100
);
