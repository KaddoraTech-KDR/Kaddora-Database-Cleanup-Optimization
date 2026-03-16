<?php
/**
 * Plugin Deactivator
 *
 * Runs on plugin deactivation.
 *
 * @package KaddoraDBCleanup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Kaddora_DB_Cleanup_Deactivator {

	/**
	 * Run deactivation tasks.
	 *
	 * @return void
	 */
	public static function deactivate() {
		self::clear_scheduled_cleanup();

		flush_rewrite_rules();
	}

	/**
	 * Clear the plugin cron event if it exists.
	 *
	 * @return void
	 */
	private static function clear_scheduled_cleanup() {
		$timestamp = wp_next_scheduled( 'kaddora_db_cleanup_cron' );

		if ( $timestamp ) {
			wp_unschedule_event( $timestamp, 'kaddora_db_cleanup_cron' );
		}
	}
}