<?php
/**
 * Main Plugin Class
 *
 * Handles initialization of all plugin components.
 *
 * @package KaddoraDBCleanup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Kaddora_DB_Cleanup_Plugin {

	/**
	 * Admin handler
	 *
	 * @var Kaddora_DB_Cleanup_Admin
	 */
	private $admin;

	/**
	 * Cleanup handler
	 *
	 * @var Kaddora_DB_Cleanup
	 */
	private $cleanup;

	/**
	 * Analyzer handler
	 *
	 * @var Kaddora_DB_Analyzer
	 */
	private $analyzer;

	/**
	 * Scheduler handler
	 *
	 * @var Kaddora_DB_Scheduler
	 */
	private $scheduler;

	/**
	 * Logger handler
	 *
	 * @var Kaddora_DB_Logger
	 */
	private $logger;

	/**
	 * Constructor
	 */
	public function __construct() {

		$this->load_components();
	}

	/**
	 * Load core plugin components
	 */
	private function load_components() {

		$this->logger    = new Kaddora_DB_Logger();
		$this->cleanup   = new Kaddora_DB_Cleanup( $this->logger );
		$this->analyzer  = new Kaddora_DB_Analyzer();
		$this->scheduler = new Kaddora_DB_Scheduler( $this->cleanup, $this->logger );
		$this->admin     = new Kaddora_DB_Cleanup_Admin(
			$this->cleanup,
			$this->analyzer,
			$this->scheduler,
			$this->logger
		);
	}

	/**
	 * Register plugin hooks
	 */
	public function run() {

		$this->register_admin_hooks();
		$this->register_scheduler_hooks();
	}

	/**
	 * Register admin related hooks
	 */
	private function register_admin_hooks() {

		if ( is_admin() ) {

			add_action( 'admin_menu', array( $this->admin, 'register_menu' ) );

			add_action( 'admin_enqueue_scripts', array( $this->admin, 'enqueue_assets' ) );

			add_action( 'admin_init', array( $this->admin, 'handle_actions' ) );
		}
	}

	/**
	 * Register scheduler hooks
	 */
	private function register_scheduler_hooks() {

		add_action(
			'kaddora_db_cleanup_cron',
			array( $this->scheduler, 'run_scheduled_cleanup' )
		);
	}
}