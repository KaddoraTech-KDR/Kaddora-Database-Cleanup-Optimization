<?php
/**
 * Plugin Name:       Kaddora Database Cleanup & Optimization
 * Description:       Clean junk data, optimize database tables, schedule automatic cleanup, and view database health stats from a modern WordPress admin panel.
 * Version:           1.0.0
 * Author:            Kaddora Tech
 * Text Domain:       kaddora-db-cleanup
 * Domain Path:       /languages
 * Requires at least: 5.8
 * Requires PHP:      7.4
 *
 * @package KaddoraDBCleanup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
|--------------------------------------------------------------------------
| Plugin Constants
|--------------------------------------------------------------------------
*/
define( 'KADDORA_DB_CLEANUP_VERSION', '1.0.0' );
define( 'KADDORA_DB_CLEANUP_FILE', __FILE__ );
define( 'KADDORA_DB_CLEANUP_PATH', plugin_dir_path( __FILE__ ) );
define( 'KADDORA_DB_CLEANUP_URL', plugin_dir_url( __FILE__ ) );
define( 'KADDORA_DB_CLEANUP_BASENAME', plugin_basename( __FILE__ ) );

/*
|--------------------------------------------------------------------------
| Load Required Files
|--------------------------------------------------------------------------
*/
require_once KADDORA_DB_CLEANUP_PATH . 'includes/class-activator.php';
require_once KADDORA_DB_CLEANUP_PATH . 'includes/class-deactivator.php';
require_once KADDORA_DB_CLEANUP_PATH . 'includes/class-helper.php';
require_once KADDORA_DB_CLEANUP_PATH . 'includes/class-logger.php';
require_once KADDORA_DB_CLEANUP_PATH . 'includes/class-cleanup.php';
require_once KADDORA_DB_CLEANUP_PATH . 'includes/class-analyzer.php';
require_once KADDORA_DB_CLEANUP_PATH . 'includes/class-scheduler.php';
require_once KADDORA_DB_CLEANUP_PATH . 'includes/class-admin.php';
require_once KADDORA_DB_CLEANUP_PATH . 'includes/class-plugin.php';

/*
|--------------------------------------------------------------------------
| Activation / Deactivation Hooks
|--------------------------------------------------------------------------
*/
register_activation_hook( __FILE__, array( 'Kaddora_DB_Cleanup_Activator', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'Kaddora_DB_Cleanup_Deactivator', 'deactivate' ) );

/*
|--------------------------------------------------------------------------
| Boot Plugin
|--------------------------------------------------------------------------
*/
if ( ! function_exists( 'kaddora_db_cleanup_run' ) ) {
	/**
	 * Starts the plugin.
	 *
	 * @return void
	 */
	function kaddora_db_cleanup_run() {
		$plugin = new Kaddora_DB_Cleanup_Plugin();
		$plugin->run();
	}
}

kaddora_db_cleanup_run();