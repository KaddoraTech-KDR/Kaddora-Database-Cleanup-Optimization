<?php
/**
 * Plugin Activator
 *
 * Runs on plugin activation.
 *
 * @package KaddoraDBCleanup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Kaddora_DB_Cleanup_Activator {

	/**
	 * Run activation tasks.
	 *
	 * @return void
	 */
	public static function activate() {
		self::set_default_options();
		self::create_log_storage();
		self::maybe_schedule_cleanup();

		flush_rewrite_rules();
	}

	/**
	 * Set default plugin options if not already set.
	 *
	 * @return void
	 */
	private static function set_default_options() {
		$default_options = array(
			'schedule_enabled'     => 0,
			'schedule_frequency'   => 'weekly',
			'cleanup_revisions'    => 1,
			'cleanup_spam_comments'=> 1,
			'cleanup_trash_comments' => 1,
			'cleanup_transients'   => 1,
			'optimize_tables'      => 1,
			'log_retention'        => 50,
			'confirm_cleanup'      => 1,
		);

		$saved_options = get_option( 'kaddora_db_cleanup_settings', array() );

		if ( ! is_array( $saved_options ) ) {
			$saved_options = array();
		}

		$merged_options = wp_parse_args( $saved_options, $default_options );

		update_option( 'kaddora_db_cleanup_settings', $merged_options );
	}

	/**
	 * Create basic log storage option if needed.
	 *
	 * For V1, logs are stored in a WordPress option.
	 *
	 * @return void
	 */
	private static function create_log_storage() {
		$logs = get_option( 'kaddora_db_cleanup_logs', null );

		if ( null === $logs ) {
			add_option( 'kaddora_db_cleanup_logs', array() );
		}
	}

	/**
	 * Schedule cleanup event only if automation is enabled.
	 *
	 * @return void
	 */
	private static function maybe_schedule_cleanup() {
		$options = get_option( 'kaddora_db_cleanup_settings', array() );

		$is_enabled = ! empty( $options['schedule_enabled'] );
		$frequency  = ! empty( $options['schedule_frequency'] ) ? $options['schedule_frequency'] : 'weekly';

		if ( ! $is_enabled ) {
			return;
		}

		if ( ! wp_next_scheduled( 'kaddora_db_cleanup_cron' ) ) {
			wp_schedule_event( time(), $frequency, 'kaddora_db_cleanup_cron' );
		}
	}
}