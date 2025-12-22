<?php
/**
 * Product Form Shortcode Handler
 *
 * Handles the product creation form shortcode for Part I & II
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

class VocalMeet_Product_Form {

    /**
     * Instance of this class
     */
    private static $instance = null;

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
        // Register shortcode
        add_shortcode('woo_product_form', array($this, 'render_form'));

        // Register AJAX handlers
        add_action('wp_ajax_vocalmeet_create_product', array($this, 'ajax_create_product'));
        add_action('wp_ajax_nopriv_vocalmeet_create_product', array($this, 'ajax_create_product'));

        // Enqueue scripts
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
    }

    /**
     * Enqueue scripts and styles
     */
    public function enqueue_scripts() {
        // Only enqueue if shortcode is present on the page
        if (!is_singular()) {
            return;
        }

        global $post;
        if (!has_shortcode($post->post_content, 'woo_product_form')) {
            return;
        }

        // Enqueue styles
        wp_enqueue_style(
            'vocalmeet-product-form',
            VOCALMEET_WOO_ELEM_PLUGIN_URL . 'assets/css/product-form.css',
            array(),
            VOCALMEET_WOO_ELEM_VERSION
        );

        // Enqueue script
        wp_enqueue_script(
            'vocalmeet-product-form',
            VOCALMEET_WOO_ELEM_PLUGIN_URL . 'assets/js/product-form.js',
            array('jquery'),
            VOCALMEET_WOO_ELEM_VERSION,
            true
        );

        // Localize script
        wp_localize_script('vocalmeet-product-form', 'vocalmeetFormData', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('vocalmeet_create_product_nonce'),
        ));
    }

    /**
     * Render form shortcode
     */
    public function render_form($atts) {
        $atts = shortcode_atts(array(
            'title' => 'Create New Product',
        ), $atts);

        ob_start();
        ?>
        <div class="vocalmeet-product-form-wrapper">
            <h2><?php echo esc_html($atts['title']); ?></h2>

            <form id="vocalmeet-product-form" class="vocalmeet-product-form" method="post">
                <div class="form-group">
                    <label for="product-name">
                        Product Name <span class="required">*</span>
                    </label>
                    <input
                        type="text"
                        id="product-name"
                        name="product_name"
                        class="form-control"
                        required
                        placeholder="Enter product name"
                    />
                </div>

                <div class="form-group">
                    <label for="product-price">
                        Product Price ($) <span class="required">*</span>
                    </label>
                    <input
                        type="number"
                        id="product-price"
                        name="product_price"
                        class="form-control"
                        step="0.01"
                        min="0"
                        required
                        placeholder="0.00"
                    />
                </div>

                <div class="form-group">
                    <?php wp_nonce_field('vocalmeet_create_product_nonce', 'vocalmeet_nonce'); ?>
                    <button type="submit" class="btn btn-primary" id="submit-product-btn">
                        Store Product
                    </button>
                </div>

                <div id="form-message" class="form-message" style="display: none;"></div>
            </form>

            <div id="created-product-info" class="created-product-info" style="display: none;">
                <h3>Product Created Successfully!</h3>
                <div class="product-details">
                    <p><strong>Product ID:</strong> <span id="created-product-id"></span></p>
                    <p><strong>Product Name:</strong> <span id="created-product-name"></span></p>
                    <p><strong>Product Price:</strong> $<span id="created-product-price"></span></p>
                    <p>
                        <a href="#" id="view-product-link" target="_blank" class="btn btn-secondary">
                            View Product
                        </a>
                        <a href="#" id="edit-product-link" target="_blank" class="btn btn-secondary">
                            Edit in Admin
                        </a>
                    </p>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * AJAX handler for creating product
     */
    public function ajax_create_product() {
        // Verify nonce
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'vocalmeet_create_product_nonce')) {
            wp_send_json_error(array(
                'message' => 'Security verification failed'
            ));
            return;
        }

        // Get and sanitize input
        $product_name = isset($_POST['product_name']) ? sanitize_text_field($_POST['product_name']) : '';
        $product_price = isset($_POST['product_price']) ? floatval($_POST['product_price']) : 0;

        // Validate input
        if (empty($product_name)) {
            wp_send_json_error(array(
                'message' => 'Product name is required'
            ));
            return;
        }

        if ($product_price < 0) {
            wp_send_json_error(array(
                'message' => 'Product price must be a positive number'
            ));
            return;
        }

        // Create product using WooCommerce REST API (as per requirement)
        $api_handler = VocalMeet_Woo_API_Handler::get_instance();
        $result = $api_handler->create_product($product_name, $product_price);

        // Check result
        if ($result['success']) {
            $product_data = $result['data'];

            wp_send_json_success(array(
                'message' => 'Product created successfully!',
                'product' => array(
                    'id' => $product_data['id'],
                    'name' => $product_data['name'],
                    'price' => $product_data['price'],
                    'permalink' => $product_data['permalink'],
                    'edit_url' => admin_url('post.php?post=' . $product_data['id'] . '&action=edit')
                )
            ));
        } else {
            wp_send_json_error(array(
                'message' => 'Failed to create product: ' . $result['error']
            ));
        }
    }
}
