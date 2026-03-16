<?php
/**
 * Helper Utilities
 *
 * Shared utility methods used across the plugin.
 *
 * @package KaddoraDBCleanup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Kaddora_DB_Cleanup_Helper {

	/**
	 * Format bytes into human-readable size.
	 *
	 * @param int|float $bytes Size in bytes.
	 * @param int       $precision Decimal precision.
	 * @return string
	 */
	public static function format_bytes( $bytes, $precision = 2 ) {
		$bytes = (float) $bytes;

		if ( $bytes <= 0 ) {
			return '0 B';
		}

		$units = array( 'B', 'KB', 'MB', 'GB', 'TB' );
		$pow   = floor( log( $bytes, 1024 ) );
		$pow   = min( $pow, count( $units ) - 1 );

		$bytes /= pow( 1024, $pow );

		return round( $bytes, $precision ) . ' ' . $units[ $pow ];
	}

	/**
	 * Sanitize checkbox value to 1 or 0.
	 *
	 * @param mixed $value Input value.
	 * @return int
	 */
	public static function sanitize_checkbox( $value ) {
		return ! empty( $value ) ? 1 : 0;
	}

	/**
	 * Sanitize schedule frequency.
	 *
	 * @param string $frequency Frequency value.
	 * @return string
	 */
	public static function sanitize_frequency( $frequency ) {
		$allowed = array( 'daily', 'weekly', 'monthly' );

		return in_array( $frequency, $allowed, true ) ? $frequency : 'weekly';
	}

	/**
	 * Sanitize positive integer.
	 *
	 * @param mixed $value Input value.
	 * @param int   $default Default fallback value.
	 * @return int
	 */
	public static function sanitize_positive_int( $value, $default = 0 ) {
		$value = absint( $value );

		return $value > 0 ? $value : absint( $default );
	}

	/**
	 * Get plugin settings merged with defaults.
	 *
	 * @return array
	 */
	public static function get_settings() {
		$defaults = array(
			'schedule_enabled'        => 0,
			'schedule_frequency'      => 'weekly',
			'cleanup_revisions'       => 1,
			'cleanup_spam_comments'   => 1,
			'cleanup_trash_comments'  => 1,
			'cleanup_transients'      => 1,
			'optimize_tables'         => 1,
			'log_retention'           => 50,
			'confirm_cleanup'         => 1,
		);

		$settings = get_option( 'kaddora_db_cleanup_settings', array() );

		if ( ! is_array( $settings ) ) {
			$settings = array();
		}

		return wp_parse_args( $settings, $defaults );
	}

	/**
	 * Check if current user can manage plugin actions.
	 *
	 * @return bool
	 */
	public static function current_user_can_manage() {
		return current_user_can( 'manage_options' );
	}

	/**
	 * Build admin page URL for this plugin.
	 *
	 * @param string $page Admin page slug.
	 * @return string
	 */
	public static function admin_url( $page = 'kaddora-db-cleanup' ) {
		return add_query_arg(
			array(
				'page' => sanitize_key( $page ),
			),
			admin_url( 'admin.php' )
		);
	}

	/**
	 * Get current timestamp in WordPress local time.
	 *
	 * @return string
	 */
	public static function get_local_datetime() {
		return current_time( 'mysql' );
	}

	/**
	 * Safely get array value.
	 *
	 * @param array  $array Source array.
	 * @param string $key Array key.
	 * @param mixed  $default Default value.
	 * @return mixed
	 */
	public static function array_get( $array, $key, $default = null ) {
		if ( ! is_array( $array ) ) {
			return $default;
		}

		return array_key_exists( $key, $array ) ? $array[ $key ] : $default;
	}
}