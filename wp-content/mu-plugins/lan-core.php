<?php
/**
 * Plugin Name: Lan Core (must-use)
 * Description: Loader for the lockdown layer. Not deactivatable from wp-admin.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/lan-core/lan-core.php';
