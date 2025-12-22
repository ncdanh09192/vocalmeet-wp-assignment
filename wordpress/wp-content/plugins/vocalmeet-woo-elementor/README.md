# VocalMeet WooCommerce Elementor Integration

Custom WordPress plugin for VocalMeet assignment that integrates WooCommerce with Elementor.

## Features

### Part I & II: Product Creation Form
- Shortcode-based form to create WooCommerce products from frontend
- Fields: Product Name and Price
- AJAX submission with WooCommerce REST API integration
- Usage: Add `[woo_product_form]` shortcode to any page

### Part III: Custom Elementor Widget
- Custom "Create Product" widget for Elementor
- Click widget in panel → popup opens
- Create product via popup form
- Drag widget to page → displays product information
- Each widget instance stores its own product data

## Installation

1. Ensure WooCommerce and Elementor are installed and activated
2. Copy this plugin folder to `wp-content/plugins/`
3. Activate the plugin from WordPress admin
4. Configure WooCommerce API keys in plugin settings

## Technical Stack

- WordPress 5.8+
- PHP 7.4+
- WooCommerce 5.0+
- Elementor 3.0+
- WooCommerce REST API v3

## File Structure

```
vocalmeet-woo-elementor/
├── vocalmeet-woo-elementor.php       # Main plugin file
├── includes/
│   ├── class-woo-api-handler.php     # WooCommerce API wrapper
│   ├── class-product-form.php        # Shortcode handler
│   └── class-elementor-widget.php    # Elementor widget
├── assets/
│   ├── js/
│   │   ├── product-form.js           # AJAX for shortcode form
│   │   ├── elementor-editor.js       # Panel click handler
│   │   └── popup-handler.js          # Popup logic
│   └── css/
│       ├── product-form.css          # Form styles
│       ├── popup.css                 # Popup modal styles
│       └── widget.css                # Widget frontend styles
└── README.md
```

## API Requirements

- HTTPS connection (self-signed certificate acceptable for local development)
- WooCommerce REST API Consumer Key and Secret

## Development

See main project README for Docker setup and development instructions.
