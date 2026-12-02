<?php
/**
 * Dynamic (server-rendered) blocks used by block-theme templates. No JS/React.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'init',
	static function () {
		foreach ( array( 'sections', 'site-header', 'site-footer', 'article', 'not-found' ) as $block ) {
			register_block_type( get_theme_file_path( "blocks/{$block}" ) );
		}
	}
);

/**
 * Render a flexible-content section: template-parts/sections/<layout-with-hyphens>.php
 */
function lan_render_section( $layout ) {
	$slug = str_replace( '_', '-', sanitize_key( $layout ) );
	$file = get_theme_file_path( "template-parts/sections/{$slug}.php" );
	if ( is_readable( $file ) ) {
		include $file;
	}
}
