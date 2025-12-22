<?php
/**
 * Plugin Name: VocalMeet WooCommerce Elementor Integration
 * Plugin URI: https://github.com/vocalmeet/wp-assignment
 * Description: Complete solution - WooCommerce product creation via shortcode and Elementor widget
 * Version: 1.0.0
 * Author: VocalMeet Candidate
 * Author URI: https://vocalmeet.com
 * Text Domain: vocalmeet-woo-elementor
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * WC requires at least: 5.0
 * WC tested up to: 8.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants
define( 'VOCALMEET_WOO_ELEM_VERSION', '1.0.0' );
define( 'VOCALMEET_WOO_ELEM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'VOCALMEET_WOO_ELEM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'VOCALMEET_WOO_ELEM_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Main Plugin Class
 */
class VocalMeet_Woo_Elementor {

	private static $instance = null;

	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'admin_init', array( $this, 'check_dependencies' ) );
		add_action( 'plugins_loaded', array( $this, 'init' ) );
	}

	/**
	 * Check WooCommerce dependency
	 */
	public function check_dependencies() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action( 'admin_notices', array( $this, 'woocommerce_missing_notice' ) );
			deactivate_plugins( VOCALMEET_WOO_ELEM_PLUGIN_BASENAME );
			return;
		}
	}

	public function woocommerce_missing_notice() {
		?>
		<div class="notice notice-error">
			<p><?php esc_html_e( 'VocalMeet WooCommerce Elementor Integration requires WooCommerce to be installed and activated.', 'vocalmeet-woo-elementor' ); ?></p>
		</div>
		<?php
	}

	/**
	 * Initialize plugin
	 */
	public function init() {
		$this->load_dependencies();
		$this->init_hooks();
	}

	/**
	 * Load required files
	 */
	private function load_dependencies() {
		// WooCommerce API Handler
		require_once VOCALMEET_WOO_ELEM_PLUGIN_DIR . 'includes/class-woo-api-handler.php';

		// Product Form Shortcode (Part I & II)
		require_once VOCALMEET_WOO_ELEM_PLUGIN_DIR . 'includes/class-product-form.php';
	}

	/**
	 * Initialize hooks
	 */
	private function init_hooks() {
		// Enqueue frontend scripts
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_scripts' ) );

		// Initialize Product Form (has its own AJAX handler)
		if ( class_exists( 'VocalMeet_Product_Form' ) ) {
			VocalMeet_Product_Form::get_instance();
		}

		// Initialize Elementor integration
		add_action( 'elementor/widgets/register', array( $this, 'register_elementor_widget' ) );
		add_action( 'elementor/editor/after_enqueue_scripts', array( $this, 'enqueue_elementor_editor_scripts' ) );

		// AJAX handler for Elementor widget only
		add_action( 'wp_ajax_vocalmeet_elementor_create_product', array( $this, 'ajax_create_product' ) );
	}

	/**
	 * Enqueue frontend scripts
	 */
	public function enqueue_frontend_scripts() {
		wp_enqueue_style(
			'vocalmeet-woo-elem-frontend',
			VOCALMEET_WOO_ELEM_PLUGIN_URL . 'assets/css/widget.css',
			array(),
			VOCALMEET_WOO_ELEM_VERSION
		);
	}

	/**
	 * Register Elementor widget
	 */
	public function register_elementor_widget( $widgets_manager ) {
		require_once VOCALMEET_WOO_ELEM_PLUGIN_DIR . 'includes/class-create-product-widget.php';
		$widgets_manager->register( new VocalMeet_Create_Product_Widget() );
	}

	/**
	 * Enqueue Elementor editor scripts
	 */
	public function enqueue_elementor_editor_scripts() {
		wp_enqueue_script(
			'vocalmeet-create-product-editor',
			VOCALMEET_WOO_ELEM_PLUGIN_URL . 'assets/js/create-product-editor.js',
			array( 'jquery', 'elementor-editor' ),
			VOCALMEET_WOO_ELEM_VERSION,
			true
		);

		wp_localize_script( 'vocalmeet-create-product-editor', 'vocalmeetData', array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce' => wp_create_nonce( 'vocalmeet_elementor_nonce' ),
		) );
	}

	/**
	 * AJAX handler for Elementor widget product creation
	 */
	public function ajax_create_product() {
		check_ajax_referer( 'vocalmeet_elementor_nonce', 'nonce' );

		$product_name = isset( $_POST['product_name'] ) ? sanitize_text_field( $_POST['product_name'] ) : '';
		$product_price = isset( $_POST['product_price'] ) ? floatval( $_POST['product_price'] ) : 0;

		if ( empty( $product_name ) ) {
			wp_send_json_error( 'Product name is required' );
			return;
		}

		if ( $product_price <= 0 ) {
			wp_send_json_error( 'Product price must be greater than 0' );
			return;
		}

		if ( ! class_exists( 'VocalMeet_Woo_API_Handler' ) ) {
			wp_send_json_error( 'WooCommerce API handler not available' );
			return;
		}

		$api_handler = VocalMeet_Woo_API_Handler::get_instance();
		$result = $api_handler->create_product( $product_name, $product_price );

		if ( ! $result['success'] ) {
			wp_send_json_error( $result['error'] ?? 'Failed to create product' );
			return;
		}

		$product_data = $result['data'] ?? array();
		$product_id = $product_data['id'] ?? 0;

		wp_send_json_success( array(
			'product_id' => $product_id,
			'product_name' => $product_name,
			'product_price' => $product_price,
			'message' => 'Product created successfully'
		) );
	}
}

// Initialize plugin
VocalMeet_Woo_Elementor::get_instance();
