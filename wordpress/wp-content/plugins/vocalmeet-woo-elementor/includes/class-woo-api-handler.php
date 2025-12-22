<?php
/**
 * WooCommerce API Handler
 *
 * Handles all WooCommerce REST API interactions
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

class VocalMeet_Woo_API_Handler {

    /**
     * Instance of this class
     */
    private static $instance = null;

    /**
     * Consumer Key
     */
    private $consumer_key;

    /**
     * Consumer Secret
     */
    private $consumer_secret;

    /**
     * API Base URL
     */
    private $api_base_url;

    /**
     * Get instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        $this->init_api_credentials();
    }

    /**
     * Initialize API credentials
     */
    private function init_api_credentials() {
        // Get credentials from environment or WordPress options
        $this->consumer_key = getenv('WOO_CONSUMER_KEY') ?: get_option('vocalmeet_woo_consumer_key', '');
        $this->consumer_secret = getenv('WOO_CONSUMER_SECRET') ?: get_option('vocalmeet_woo_consumer_secret', '');

        // Set API base URL
        $this->api_base_url = rest_url('wc/v3/');
    }

    /**
     * Set API credentials
     *
     * @param string $consumer_key Consumer Key
     * @param string $consumer_secret Consumer Secret
     */
    public function set_credentials($consumer_key, $consumer_secret) {
        $this->consumer_key = $consumer_key;
        $this->consumer_secret = $consumer_secret;

        // Save to options
        update_option('vocalmeet_woo_consumer_key', $consumer_key);
        update_option('vocalmeet_woo_consumer_secret', $consumer_secret);
    }

    /**
     * Create a product
     *
     * @param string $name Product name
     * @param float $price Product price
     * @param array $additional_data Additional product data (optional)
     * @return array Response with success status and data/error
     */
    public function create_product($name, $price, $additional_data = array()) {
        // Validate inputs
        if (empty($name)) {
            return array(
                'success' => false,
                'error' => 'Product name is required'
            );
        }

        if (!is_numeric($price) || $price < 0) {
            return array(
                'success' => false,
                'error' => 'Invalid product price'
            );
        }

        // Prepare product data
        $product_data = array(
            'name' => sanitize_text_field($name),
            'type' => 'simple',
            'regular_price' => strval($price),
            'status' => 'publish',
        );

        // Merge with additional data
        $product_data = array_merge($product_data, $additional_data);

        // Make API request
        $response = $this->make_request('POST', 'products', $product_data);

        return $response;
    }

    /**
     * Get product by ID
     *
     * @param int $product_id Product ID
     * @return array Response with success status and data/error
     */
    public function get_product($product_id) {
        if (empty($product_id)) {
            return array(
                'success' => false,
                'error' => 'Product ID is required'
            );
        }

        return $this->make_request('GET', 'products/' . $product_id);
    }

    /**
     * Update product
     *
     * @param int $product_id Product ID
     * @param array $data Product data to update
     * @return array Response with success status and data/error
     */
    public function update_product($product_id, $data) {
        if (empty($product_id)) {
            return array(
                'success' => false,
                'error' => 'Product ID is required'
            );
        }

        return $this->make_request('PUT', 'products/' . $product_id, $data);
    }

    /**
     * Make HTTP request to WooCommerce API
     *
     * @param string $method HTTP method (GET, POST, PUT, DELETE)
     * @param string $endpoint API endpoint
     * @param array $data Request data
     * @return array Response with success status and data/error
     */
    private function make_request($method, $endpoint, $data = array()) {
        // Check if credentials are set
        if (empty($this->consumer_key) || empty($this->consumer_secret)) {
            return array(
                'success' => false,
                'error' => 'WooCommerce API credentials not configured'
            );
        }

        // Prepare URL
        $url = $this->api_base_url . $endpoint;

        // Prepare authorization header
        $auth = base64_encode($this->consumer_key . ':' . $this->consumer_secret);

        // Prepare request arguments
        $args = array(
            'method' => $method,
            'headers' => array(
                'Authorization' => 'Basic ' . $auth,
                'Content-Type' => 'application/json',
            ),
            'timeout' => 30,
            'sslverify' => false, // Disable SSL verification for self-signed certificates in dev
        );

        // Add body for POST/PUT requests
        if (in_array($method, array('POST', 'PUT')) && !empty($data)) {
            $args['body'] = json_encode($data);
        }

        // Make request
        $response = wp_remote_request($url, $args);

        // Check for errors
        if (is_wp_error($response)) {
            return array(
                'success' => false,
                'error' => $response->get_error_message()
            );
        }

        // Get response code and body
        $response_code = wp_remote_retrieve_response_code($response);
        $response_body = wp_remote_retrieve_body($response);
        $response_data = json_decode($response_body, true);

        // Check response code
        if ($response_code >= 200 && $response_code < 300) {
            return array(
                'success' => true,
                'data' => $response_data
            );
        } else {
            // Extract error message
            $error_message = 'API request failed';
            if (isset($response_data['message'])) {
                $error_message = $response_data['message'];
            } elseif (isset($response_data['error'])) {
                $error_message = $response_data['error'];
            }

            return array(
                'success' => false,
                'error' => $error_message,
                'code' => $response_code,
                'data' => $response_data
            );
        }
    }

    /**
     * Test API connection
     *
     * @return array Response with success status and message
     */
    public function test_connection() {
        $response = $this->make_request('GET', 'products?per_page=1');

        if ($response['success']) {
            return array(
                'success' => true,
                'message' => 'WooCommerce API connection successful'
            );
        } else {
            return array(
                'success' => false,
                'message' => 'WooCommerce API connection failed: ' . $response['error']
            );
        }
    }
}
