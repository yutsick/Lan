<?php
/**
 * Lan Core — server-side lockdown.
 *
 * Goal: the client can only edit content and add/remove ready-made sections.
 * Everything structural (theme, plugins, templates, settings, pages tree) is
 * developer-only. Enforced through capabilities, so it also stops browser
 * extensions / AI agents acting with the client's session.
 *
 * Developers: define in wp-config.php (production REQUIRED):
 *     define( 'LAN_DEV_USERS', array( 'programmer_login' ) );
 * If the constant is missing, administrators count as developers on
 * non-production environments only (WP_ENVIRONMENT_TYPE !== 'production').
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// No file editing / installing / updating from wp-admin.
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}
if ( ! defined( 'DISALLOW_FILE_MODS' ) ) {
	define( 'DISALLOW_FILE_MODS', true );
}

/**
 * Is the given user (default: current) a developer?
 */
function lan_core_is_dev( $user = null ) {
	$user = $user ? $user : wp_get_current_user();
	if ( ! $user || ! $user->exists() ) {
		return false;
	}
	if ( defined( 'LAN_DEV_USERS' ) ) {
		return in_array( $user->user_login, (array) LAN_DEV_USERS, true );
	}
	return 'production' !== wp_get_environment_type() && in_array( 'administrator', (array) $user->roles, true );
}

/** Capabilities only developers keep. */
function lan_core_dev_caps() {
	return array(
		'switch_themes', 'edit_theme_options', 'customize', 'edit_themes', 'install_themes', 'update_themes', 'delete_themes',
		'edit_plugins', 'install_plugins', 'activate_plugins', 'update_plugins', 'delete_plugins',
		'edit_files', 'update_core', 'import', 'export', 'manage_options', 'manage_links',
		'list_users', 'create_users', 'edit_users', 'delete_users', 'promote_users', 'remove_users',
		'unfiltered_html', 'unfiltered_upload', 'manage_categories',
		'delete_pages', 'delete_others_pages', 'delete_published_pages', 'delete_private_pages',
		'create_lan_pages',
	);
}

// Strip structural capabilities from everyone who is not a developer; grant page creation to developers.
add_filter(
	'user_has_cap',
	static function ( $allcaps, $caps, $args, $user ) {
		if ( lan_core_is_dev( $user ) ) {
			$allcaps['create_lan_pages'] = true;
			return $allcaps;
		}
		foreach ( lan_core_dev_caps() as $cap ) {
			$allcaps[ $cap ] = false;
		}
		return $allcaps;
	},
	99,
	4
);

// Creating pages requires a developer-only capability (the page tree is structure).
add_filter(
	'register_post_type_args',
	static function ( $args, $post_type ) {
		if ( 'page' === $post_type ) {
			$args['capabilities']['create_posts'] = 'create_lan_pages';
			$args['map_meta_cap']                 = true;
		}
		return $args;
	},
	10,
	2
);

// Content-editor role.
add_action(
	'init',
	static function () {
		$version = 1;
		if ( (int) get_option( 'lan_core_role_version' ) === $version ) {
			return;
		}
		remove_role( 'lan_editor' );
		add_role(
			'lan_editor',
			'Контент-менеджер',
			array(
				'read'                   => true,
				'upload_files'           => true,
				'edit_posts'             => true,
				'edit_others_posts'      => true,
				'edit_published_posts'   => true,
				'publish_posts'          => true,
				'delete_posts'           => true,
				'delete_published_posts' => true,
				'delete_others_posts'    => true,
				'edit_pages'             => true,
				'edit_others_pages'      => true,
				'edit_published_pages'   => true,
			)
		);
		update_option( 'lan_core_role_version', $version );
	}
);

// Pages are edited only through ACF sections: no Gutenberg content, no structure metaboxes.
add_action(
	'init',
	static function () {
		remove_post_type_support( 'page', 'editor' );
		remove_post_type_support( 'page', 'page-attributes' );
		remove_post_type_support( 'page', 'comments' );
		remove_post_type_support( 'page', 'trackbacks' );
		remove_post_type_support( 'page', 'custom-fields' );
	},
	20
);

add_action(
	'add_meta_boxes',
	static function () {
		if ( lan_core_is_dev() ) {
			return;
		}
		remove_meta_box( 'slugdiv', 'page', 'normal' );
		remove_meta_box( 'slugdiv', 'post', 'normal' );
		remove_meta_box( 'postcustom', 'post', 'normal' );
		remove_meta_box( 'commentstatusdiv', 'post', 'normal' );
		remove_meta_box( 'trackbacksdiv', 'post', 'normal' );
	},
	99
);

// No quick-edit / trash links on pages for non-developers.
add_filter(
	'page_row_actions',
	static function ( $actions ) {
		if ( ! lan_core_is_dev() ) {
			unset( $actions['inline hide-if-no-js'], $actions['trash'] );
		}
		return $actions;
	}
);

// Block editor (news posts only): whitelist of blocks, no raw code, no directory, no locking.
add_filter(
	'allowed_block_types_all_filter',
	static function ( $allowed ) {
		if ( lan_core_is_dev() ) {
			return $allowed;
		}
		return array( 'core/paragraph', 'core/heading', 'core/image', 'core/list', 'core/list-item', 'core/quote' );
	}
);

add_filter(
	'block_editor_settings_all',
	static function ( $settings ) {
		if ( lan_core_is_dev() ) {
			return $settings;
		}
		$settings['codeEditingEnabled']                   = false;
		$settings['canLockBlocks']                        = false;
		$settings['__experimentalBlockPatterns']          = array();
		$settings['blockPatterns']                        = array();
		$settings['__experimentalBlockPatternCategories'] = array();
		$settings['enableOpenverseMediaCategory']         = false;
		return $settings;
	}
);

add_filter( 'should_load_remote_block_patterns', '__return_false' );

add_filter(
	'use_block_editor_for_post_type',
	static function ( $use, $type ) {
		return 'page' === $type ? false : $use;
	},
	10,
	2
);

add_action(
	'admin_init',
	static function () {
		remove_action( 'enqueue_block_editor_assets', 'wp_enqueue_editor_block_directory_assets' );
	}
);

// No Application Passwords (REST tokens).
add_filter( 'wp_is_application_passwords_available', '__return_false' );

// Pages are structure: non-developers may edit content but never the slug, parent, order or status
// (REST / quick-edit / any other path), so URLs and the menu tree cannot be changed.
add_filter(
	'wp_insert_post_data',
	static function ( $data, $postarr ) {
		if ( 'page' !== ( $data['post_type'] ?? '' ) || empty( $postarr['ID'] ) || lan_core_is_dev() ) {
			return $data;
		}
		$old = get_post( (int) $postarr['ID'] );
		if ( ! $old || 'auto-draft' === $old->post_status ) {
			return $data;
		}
		$data['post_name']   = $old->post_name;
		$data['post_parent'] = $old->post_parent;
		$data['menu_order']  = $old->menu_order;
		$data['post_status'] = $old->post_status;
		return $data;
	},
	10,
	2
);

// Reusable blocks / patterns (wp_block) are developer-only; tools screen is closed for everyone else.
add_filter(
	'register_post_type_args',
	static function ( $args, $post_type ) {
		if ( 'wp_block' === $post_type ) {
			$args['capabilities']['create_posts'] = 'create_lan_pages';
			$args['capabilities']['edit_posts']   = 'create_lan_pages';
			$args['map_meta_cap']                 = true;
		}
		return $args;
	},
	10,
	2
);

add_action(
	'admin_menu',
	static function () {
		if ( ! lan_core_is_dev() ) {
			remove_menu_page( 'tools.php' );
			remove_menu_page( 'edit-comments.php' );
		}
	},
	99
);

add_action(
	'admin_init',
	static function () {
		global $pagenow;
		if ( lan_core_is_dev() || wp_doing_ajax() ) {
			return;
		}
		$blocked = array( 'tools.php', 'edit-comments.php', 'comment.php' );
		if ( in_array( $pagenow, $blocked, true ) ) {
			wp_die( esc_html__( 'Цей розділ доступний лише розробнику.', 'lan' ), '', array( 'response' => 403 ) );
		}
	}
);

// ACF field-group UI only for developers.
add_filter(
	'acf/settings/show_admin',
	static function ( $show ) {
		return lan_core_is_dev() ? $show : false;
	}
);

// Hide developer accounts from user lists of everyone else.
add_action(
	'pre_get_users',
	static function ( $query ) {
		if ( ( ! is_admin() && ! defined( 'REST_REQUEST' ) ) || lan_core_is_dev() || ! defined( 'LAN_DEV_USERS' ) ) {
			return;
		}
		$query->set( 'login__not_in', array_merge( (array) $query->get( 'login__not_in' ), (array) LAN_DEV_USERS ) );
	}
);
