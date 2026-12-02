<?php
/**
 * ACF PRO: options page. Field groups are local JSON in acf-json/ (auto-loaded).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'acf/init',
	static function () {
		if ( ! function_exists( 'acf_add_options_page' ) ) {
			return;
		}
		acf_add_options_page(
			array(
				'page_title' => 'Налаштування сайту',
				'menu_title' => 'Налаштування сайту',
				'menu_slug'  => 'lan-site-settings',
				'capability' => 'edit_posts',
				'redirect'   => false,
				'icon_url'   => 'dashicons-admin-generic',
			)
		);
	}
);
