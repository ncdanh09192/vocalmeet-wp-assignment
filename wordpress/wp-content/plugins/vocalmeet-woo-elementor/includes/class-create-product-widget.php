<?php
/**
 * Create Product Widget
 *
 * Custom Elementor widget that allows creating WooCommerce products
 * directly from the Elementor editor.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class VocalMeet_Create_Product_Widget extends \Elementor\Widget_Base {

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
		return esc_html__( 'Create Product', 'vocalmeet-woo-elementor' );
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
		return [ 'general' ];
	}

	/**
	 * Get widget keywords
	 */
	public function get_keywords() {
		return [ 'product', 'woocommerce', 'create', 'vocalmeet' ];
	}

	/**
	 * Register widget controls
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'product_section',
			[
				'label' => esc_html__( 'Product', 'vocalmeet-woo-elementor' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		// Info message
		$this->add_control(
			'product_info',
			[
				'type' => \Elementor\Controls_Manager::RAW_HTML,
				'raw' => esc_html__( 'Click the button below to create a product. The product will be displayed on the page.', 'vocalmeet-woo-elementor' ),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			]
		);

		// Hidden field: Product ID
		$this->add_control(
			'product_id',
			[
				'label' => esc_html__( 'Product ID', 'vocalmeet-woo-elementor' ),
				'type' => \Elementor\Controls_Manager::HIDDEN,
				'default' => '',
			]
		);

		// Hidden field: Product Name
		$this->add_control(
			'product_name',
			[
				'label' => esc_html__( 'Product Name', 'vocalmeet-woo-elementor' ),
				'type' => \Elementor\Controls_Manager::HIDDEN,
				'default' => '',
			]
		);

		// Hidden field: Product Price
		$this->add_control(
			'product_price',
			[
				'label' => esc_html__( 'Product Price', 'vocalmeet-woo-elementor' ),
				'type' => \Elementor\Controls_Manager::HIDDEN,
				'default' => '',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Render widget output on the frontend
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$product_id = $settings['product_id'];
		$product_name = $settings['product_name'];
		$product_price = $settings['product_price'];
		?>
		<div class="create-product-widget" style="padding: 20px; background: #f9f9f9; border: 2px solid #ddd; border-radius: 8px;">
			<?php if ( ! empty( $product_name ) ) : ?>
				<div class="product-display">
					<h3 style="margin-top: 0; color: #2c3e50;">
						<?php echo esc_html__( 'Product:', 'vocalmeet-woo-elementor' ); ?>
						<?php echo esc_html( $product_name ); ?>
					</h3>
					<p style="font-size: 18px; color: #27ae60; font-weight: bold;">
						<?php echo esc_html__( 'Price:', 'vocalmeet-woo-elementor' ); ?>
						$<?php echo esc_html( number_format( (float) $product_price, 2 ) ); ?>
					</p>
					<?php if ( ! empty( $product_id ) ) : ?>
						<p style="color: #7f8c8d; font-size: 14px;">
							<?php echo esc_html__( 'Product ID:', 'vocalmeet-woo-elementor' ); ?>
							#<?php echo esc_html( $product_id ); ?>
						</p>
					<?php endif; ?>
				</div>
			<?php else : ?>
				<div class="product-placeholder" style="text-align: center; padding: 40px 20px;">
					<p style="color: #95a5a6; font-size: 16px;">
						<em><?php echo esc_html__( 'No product created yet. Create one from the widget panel.', 'vocalmeet-woo-elementor' ); ?></em>
					</p>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Render widget output in the editor (live preview)
	 */
	protected function content_template() {
		?>
		<#
		var productId = settings.product_id || '';
		var productName = settings.product_name || '';
		var productPrice = settings.product_price || '';
		#>
		<div class="create-product-widget" style="padding: 20px; background: #f9f9f9; border: 2px solid #ddd; border-radius: 8px;">
			<# if ( productName ) { #>
				<div class="product-display">
					<h3 style="margin-top: 0; color: #2c3e50;">Product: {{ productName }}</h3>
					<p style="font-size: 18px; color: #27ae60; font-weight: bold;">Price: ${{ parseFloat(productPrice).toFixed(2) }}</p>
					<# if ( productId ) { #>
						<p style="color: #7f8c8d; font-size: 14px;">Product ID: #{{ productId }}</p>
					<# } #>
				</div>
			<# } else { #>
				<div class="product-placeholder" style="text-align: center; padding: 40px 20px;">
					<p style="color: #95a5a6; font-size: 16px;"><em>No product created yet. Create one from the widget panel.</em></p>
				</div>
			<# } #>
		</div>
		<?php
	}
}
