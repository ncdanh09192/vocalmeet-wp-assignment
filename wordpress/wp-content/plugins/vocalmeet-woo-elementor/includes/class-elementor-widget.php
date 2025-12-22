<?php
/**
 * Elementor Create Product Widget
 *
 * Custom Elementor widget for creating WooCommerce products
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class VocalMeet_Elementor_Create_Product_Widget extends Widget_Base {

    /**
     * Get widget name
     */
    public function get_name() {
        return 'vocalmeet_create_product';
    }

    /**
     * Get widget title
     */
    public function get_title() {
        return __('VocalMeet Product Creator', 'vocalmeet-woo-elementor');
    }

    /**
     * Get widget icon
     */
    public function get_icon() {
        return 'eicon-products';
    }

    /**
     * Get widget categories
     */
    public function get_categories() {
        return ['basic'];
    }

    /**
     * Get widget keywords
     */
    public function get_keywords() {
        return ['product', 'woocommerce', 'create', 'vocalmeet'];
    }

    /**
     * Show in panel
     */
    public function show_in_panel() {
        return true;
    }

    /**
     * Register widget controls
     */
    protected function register_controls() {
        // Content Section
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Product Data', 'vocalmeet-woo-elementor'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        // Hidden control to store product ID
        $this->add_control(
            'product_id',
            [
                'label' => __('Product ID', 'vocalmeet-woo-elementor'),
                'type' => Controls_Manager::HIDDEN,
                'default' => '',
            ]
        );

        // Hidden control to store product name
        $this->add_control(
            'product_name',
            [
                'label' => __('Product Name', 'vocalmeet-woo-elementor'),
                'type' => Controls_Manager::HIDDEN,
                'default' => '',
            ]
        );

        // Hidden control to store product price
        $this->add_control(
            'product_price',
            [
                'label' => __('Product Price', 'vocalmeet-woo-elementor'),
                'type' => Controls_Manager::HIDDEN,
                'default' => '',
            ]
        );

        // Info text
        $this->add_control(
            'info_text',
            [
                'label' => __('Widget Info', 'vocalmeet-woo-elementor'),
                'type' => Controls_Manager::RAW_HTML,
                'raw' => __('This widget displays the product created via the popup. If no product is created yet, it will show a placeholder.', 'vocalmeet-woo-elementor'),
                'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section(
            'style_section',
            [
                'label' => __('Style', 'vocalmeet-woo-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label' => __('Text Color', 'vocalmeet-woo-elementor'),
                'type' => Controls_Manager::COLOR,
                'default' => '#333333',
                'selectors' => [
                    '{{WRAPPER}} .vocalmeet-product-widget' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'background_color',
            [
                'label' => __('Background Color', 'vocalmeet-woo-elementor'),
                'type' => Controls_Manager::COLOR,
                'default' => '#f9f9f9',
                'selectors' => [
                    '{{WRAPPER}} .vocalmeet-product-widget' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Render widget output on the frontend
     */
    protected function render() {
        $settings = $this->get_settings_for_display();

        $product_id = !empty($settings['product_id']) ? $settings['product_id'] : '';
        $product_name = !empty($settings['product_name']) ? $settings['product_name'] : '';
        $product_price = !empty($settings['product_price']) ? $settings['product_price'] : '';

        // Add widget wrapper
        echo '<div class="vocalmeet-product-widget" data-widget-id="' . esc_attr($this->get_id()) . '">';

        if (!empty($product_id) && !empty($product_name)) {
            // Display product information
            echo '<h3>Product Name: ' . esc_html($product_name) . '</h3>';
            echo '<p>Product Price: $' . esc_html(number_format(floatval($product_price), 2)) . '</p>';
        } else {
            // Placeholder when no product is set
            if (\Elementor\Plugin::$instance->editor->is_edit_mode()) {
                echo '<div class="vocalmeet-widget-placeholder">';
                echo '<p><em>' . __('No product created yet. The product information will be displayed here after creation.', 'vocalmeet-woo-elementor') . '</em></p>';
                echo '</div>';
            } else {
                echo '<div class="vocalmeet-widget-placeholder">';
                echo '<p><em>' . __('No product available.', 'vocalmeet-woo-elementor') . '</em></p>';
                echo '</div>';
            }
        }

        echo '</div>';
    }

    /**
     * Render widget output in the editor
     */
    protected function content_template() {
        ?>
        <#
        var productId = settings.product_id || '';
        var productName = settings.product_name || '';
        var productPrice = settings.product_price || '';
        #>

        <div class="vocalmeet-product-widget" data-widget-id="{{ view.model.id }}">
            <# if (productId && productName) { #>
                <h3>Product Name: {{ productName }}</h3>
                <p>Product Price: ${{ parseFloat(productPrice).toFixed(2) }}</p>
            <# } else { #>
                <div class="vocalmeet-widget-placeholder">
                    <p><em><?php _e('No product created yet. The product information will be displayed here after creation.', 'vocalmeet-woo-elementor'); ?></em></p>
                </div>
            <# } #>
        </div>
        <?php
    }
}
