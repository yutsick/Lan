<?php
/**
 * Site navigation. Structure lives in code (developer-only), labels/URLs are fixed here.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The "Команда" page still exists (/komanda/) but is not linked from the menus.
 * @param string $area 'header' | 'footer'.
 * @return array<int, array{label:string,url:string,current:bool}>
 */
function lan_nav_items( $area = 'header' ) {
	$items = array(
		array( 'Про нас', '/pro-nas/', is_page( 'pro-nas' ) ),
		array( 'Продукція та переваги', '/produktsiya/', is_page( 'produktsiya' ) ),
		array( 'Новини', '/novyny/', is_page( 'novyny' ) || is_home() || is_singular( 'post' ) ),
		array( 'Контакти', '/kontakty/', is_page( 'kontakty' ) ),
	);

	return array_map(
		static function ( $item ) {
			return array(
				'label'   => $item[0],
				'url'     => home_url( $item[1] ),
				'current' => (bool) $item[2],
			);
		},
		$items
	);
}
