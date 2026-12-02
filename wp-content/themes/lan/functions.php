<?php
/**
 * Родючий Лан — theme bootstrap.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LAN_VERSION', '1.0.0' );

foreach ( array( 'helpers', 'setup', 'assets', 'acf', 'nav', 'news', 'form', 'preloader', 'blocks' ) as $lan_inc ) {
	require_once get_theme_file_path( "inc/{$lan_inc}.php" );
}
unset( $lan_inc );
