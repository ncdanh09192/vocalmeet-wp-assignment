# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a WordPress assignment project for VocalMeet that demonstrates WooCommerce REST API integration and custom Elementor widget development.

**Tech Stack:**
- WordPress (latest)
- WooCommerce 5.0+
- Elementor 3.0+
- PHP 7.4+
- MySQL 8.0
- Docker Compose for local development

## Project Structure

```
vocalmeet-wp-assignment/
├── docker-compose.yml              # Docker orchestration
├── .env.example                    # Environment variables template
├── scripts/
│   ├── setup.sh                    # Main setup script
│   └── generate-ssl.sh             # SSL certificate generation
├── docker/                         # Apache/Nginx configs
├── ssl/                            # SSL certificates
└── wordpress/
    └── wp-content/
        └── plugins/
            └── vocalmeet-woo-elementor/  # Main custom plugin
                ├── vocalmeet-woo-elementor.php
                ├── includes/
                │   ├── class-woo-api-handler.php      # WooCommerce API wrapper
                │   ├── class-product-form.php         # Part I&II: Shortcode
                │   └── class-elementor-widget.php     # Part III: Widget
                └── assets/
                    ├── js/
                    │   ├── product-form.js            # AJAX for shortcode
                    │   ├── elementor-editor.js        # Panel behavior
                    │   └── popup-handler.js           # Popup logic
                    └── css/
```

## Common Commands

### Initial Setup
```bash
# Copy environment template
cp .env.example .env

# Run complete setup (downloads WordPress, starts Docker, installs plugins)
./scripts/setup.sh
```

### Docker Management
```bash
# Start containers
docker-compose up -d

# Stop containers
docker-compose down

# View logs
docker-compose logs -f wordpress

# Restart containers
docker-compose restart
```

### WP-CLI Commands
```bash
# Run WP-CLI commands
docker-compose run --rm wpcli wp <command>

# Examples:
docker-compose run --rm wpcli wp plugin list
docker-compose run --rm wpcli wp user list
docker-compose run --rm wpcli wp post list --post_type=product
docker-compose run --rm wpcli wp cache flush
```

### Access Points
- WordPress: https://localhost
- Admin: https://localhost/wp-admin (admin/admin123)
- phpMyAdmin: http://localhost:8080

## Architecture

### Part I & II: Product Creation Form
- **Shortcode:** `[woo_product_form]`
- **Handler:** `VocalMeet_Product_Form` class
- **Flow:**
  1. User fills form (product name, price)
  2. AJAX call to `admin-ajax.php`
  3. Backend validates and calls WooCommerce API
  4. Product created and displayed

### Part III: Elementor Widget
- **Widget Name:** "Create Product"
- **Class:** `VocalMeet_Elementor_Create_Product_Widget`
- **Flow:**
  1. Widget appears in Elementor panel
  2. When widget panel opens, custom button appears
  3. Click button → popup modal opens
  4. Fill form → AJAX creates product
  5. Product data stored in widget settings
  6. Drag widget to page → displays product info

### WooCommerce API Integration
- **Handler Class:** `VocalMeet_Woo_API_Handler`
- **Authentication:** Basic Auth with Consumer Key/Secret
- **Endpoint:** `/wp-json/wc/v3/products`
- **Methods:**
  - `create_product($name, $price)` - Create new product
  - `get_product($id)` - Retrieve product
  - `update_product($id, $data)` - Update product
  - `test_connection()` - Test API connectivity

### Security
- WordPress nonces for AJAX requests
- Input sanitization with `sanitize_text_field()`
- Price validation (numeric, positive)
- HTTPS required for API calls (self-signed cert for local dev)

## Development Guidelines

### Adding New Features
1. Follow WordPress coding standards
2. Use the existing API handler for WooCommerce operations
3. Add proper nonce verification for AJAX calls
4. Sanitize all user inputs
5. Test in both frontend and Elementor editor

### Modifying Widget Behavior
- Widget controls: `includes/class-elementor-widget.php`
- Panel behavior: `assets/js/elementor-editor.js`
- Popup logic: `assets/js/popup-handler.js`
- Frontend display: Widget's `render()` method

### Testing Checklist
- [ ] Product creation via shortcode form
- [ ] Product creation via Elementor widget popup
- [ ] Widget displays product data correctly
- [ ] Product data persists after page save/reload
- [ ] Multiple widget instances work independently
- [ ] Products visible in WooCommerce admin
- [ ] API error handling works

## Troubleshooting

### SSL Certificate Issues
Browser will show warning for self-signed cert. Click "Advanced" → "Proceed to localhost"

### WooCommerce API Not Working
```bash
# Check API keys in .env
cat .env | grep WOO_

# Regenerate keys
docker-compose run --rm wpcli wp eval 'var_dump(get_option("vocalmeet_woo_consumer_key"));'
```

### Plugin Not Activating
```bash
# Check WordPress logs
docker-compose logs wordpress | tail -50

# Check plugin status
docker-compose run --rm wpcli wp plugin status vocalmeet-woo-elementor
```

### Elementor Widget Not Appearing
1. Check Elementor is activated
2. Clear Elementor cache: WP Admin → Elementor → Tools → Regenerate CSS
3. Check browser console for JavaScript errors

## Important Notes

- Do NOT modify WordPress core, WooCommerce core, or Elementor core files
- All custom code is in the `vocalmeet-woo-elementor` plugin
- API credentials stored in .env (gitignored)
- WordPress config auto-generated during setup
