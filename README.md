# VocalMeet WordPress Assignment

A comprehensive WordPress project demonstrating WooCommerce REST API integration and custom Elementor widget development.

## 📋 Assignment Overview

This project implements three key features:

1. **Part I & II**: A WordPress frontend page with a form to create WooCommerce products via REST API
2. **Part III**: A custom Elementor drag-and-drop widget that creates WooCommerce products through a popup interface

## 🚀 Quick Start

### Prerequisites

- Docker Desktop installed
- Basic understanding of WordPress, WooCommerce, and Elementor
- Terminal/Command line access

### Important Note About WordPress Files

⚠️ **WordPress core files are NOT included in this repository** (they are gitignored to keep the repo clean).

The setup script will automatically:
1. Download WordPress latest version
2. Install and configure WooCommerce & Elementor
3. Set up the custom plugin
4. Generate WooCommerce API credentials

**What's included in the repository:**
- ✅ Custom plugin code (`vocalmeet-woo-elementor`)
- ✅ Docker configuration
- ✅ Setup scripts
- ✅ Documentation

**What will be downloaded during setup:**
- WordPress core files
- WooCommerce plugin
- Elementor plugin

### Setup Instructions (< 5 minutes)

```bash
# 1. Clone the repository
git clone <repository-url>
cd vocalmeet-wp-assignment

# 2. Copy environment file
cp .env.example .env

# 3. Run setup script
# This will:
# - Download WordPress (latest version)
# - Start Docker containers
# - Install WooCommerce and Elementor
# - Activate custom plugin
# - Generate WooCommerce API credentials
./scripts/setup.sh

# 4. Wait for setup to complete (~ 2-3 minutes)
# You'll see: "✅ Setup complete!"
```

### Manual Setup (if script fails)

```bash
# 1. Start Docker containers
docker-compose up -d

# 2. Download WordPress
curl -O https://wordpress.org/latest.tar.gz
tar -xzf latest.tar.gz
rm latest.tar.gz

# 3. Install WordPress via browser
# Visit https://localhost and follow installation wizard

# 4. Install plugins via WP-CLI
docker-compose run --rm wpcli wp plugin install woocommerce elementor --activate

# 5. Activate custom plugin
docker-compose run --rm wpcli wp plugin activate vocalmeet-woo-elementor
```

### Access

- **WordPress Site**: https://localhost
- **Admin Dashboard**: https://localhost/wp-admin
  - Username: `admin`
  - Password: `admin123`
- **phpMyAdmin**: http://localhost:8080

**Note**: Browser will show SSL warning. Click "Advanced" → "Proceed to localhost" (self-signed certificate for local dev)

## 📚 Features

### Part I & II: Product Creation Form

A simple WordPress page with a form to create WooCommerce products.

**Usage:**
1. Create a new page in WordPress admin
2. Add the shortcode: `[woo_product_form]`
3. Publish the page
4. Visit the page and create products

**Features:**
- Product name and price fields
- AJAX submission (no page reload)
- Real-time validation
- Success/error notifications
- Direct links to view/edit created products

### Part III: Elementor Widget

A custom Elementor widget that integrates WooCommerce product creation.

**How It Works:**
1. Edit a page with Elementor
2. Find "Create Product" widget in the left panel under "General"
3. Drag widget to the canvas
4. Widget settings panel opens with a "Create Product via Popup" button
5. Click the button → popup modal appears
6. Fill in product name and price → submit
7. Product is created and widget displays the product info
8. Save the page → product data persists

**Features:**
- Popup-based product creation
- No code in preview page (clean Elementor flow)
- Product data stored in widget settings
- Multiple widget instances supported
- Responsive design

## 🏗️ Architecture

### Technology Stack

- **WordPress**: Latest version
- **WooCommerce**: 5.0+
- **Elementor**: 3.0+
- **PHP**: 7.4+
- **MySQL**: 8.0
- **Docker**: For containerized local development

### Plugin Structure

```
wordpress/wp-content/plugins/vocalmeet-woo-elementor/
├── vocalmeet-woo-elementor.php          # Main plugin file
├── includes/
│   ├── class-woo-api-handler.php        # WooCommerce REST API wrapper
│   ├── class-product-form.php           # Part I&II: Shortcode handler
│   └── class-elementor-widget.php       # Part III: Elementor widget
├── assets/
│   ├── js/
│   │   ├── product-form.js              # Form AJAX logic
│   │   ├── elementor-editor.js          # Elementor panel customization
│   │   └── popup-handler.js             # Popup modal logic
│   └── css/
│       ├── product-form.css             # Form styles
│       ├── popup.css                    # Popup styles
│       └── widget.css                   # Widget frontend styles
└── README.md
```

### WooCommerce API Integration

The plugin uses WooCommerce REST API v3 to create products:

- **Endpoint**: `/wp-json/wc/v3/products`
- **Authentication**: Basic Auth (Consumer Key/Secret)
- **HTTPS**: Required (self-signed cert for local development)

API credentials are auto-generated during setup and stored in `.env` file.

## 🔧 Development

### Docker Commands

```bash
# Start containers
docker-compose up -d

# Stop containers
docker-compose down

# View logs
docker-compose logs -f wordpress

# Restart
docker-compose restart
```

### WP-CLI Commands

```bash
# List plugins
docker-compose run --rm wpcli wp plugin list

# List products
docker-compose run --rm wpcli wp post list --post_type=product

# Clear cache
docker-compose run --rm wpcli wp cache flush
```

### File Editing

All plugin files are in:
```
wordpress/wp-content/plugins/vocalmeet-woo-elementor/
```

Changes to PHP files require plugin reactivation or WordPress cache clear.
Changes to JS/CSS are reflected immediately (hard refresh browser).

## 🧪 Testing

### Manual Testing Checklist

**Part I & II (Shortcode Form):**
- [ ] Create page with `[woo_product_form]` shortcode
- [ ] Fill form and submit
- [ ] Verify product created in WooCommerce → Products
- [ ] Check product has correct name and price
- [ ] Test error handling (empty fields, invalid price)

**Part III (Elementor Widget):**
- [ ] Open page in Elementor editor
- [ ] Find "Create Product" widget in panel
- [ ] Drag widget to canvas
- [ ] Click "Create Product via Popup" button in settings
- [ ] Create product via popup
- [ ] Verify widget displays product info
- [ ] Save page and reload
- [ ] Verify product data persists
- [ ] Add multiple widget instances
- [ ] Verify each widget shows different product

## 🔒 Security

- WordPress nonces for all AJAX requests
- Input sanitization using `sanitize_text_field()`
- Price validation (numeric, positive values)
- HTTPS enforced for API calls
- No SQL injection vulnerabilities (using WP/WooCommerce APIs)
- XSS prevention (escaping all output)

## 🐛 Troubleshooting

### SSL Certificate Warning

**Issue**: Browser shows "Your connection is not private"

**Solution**: This is normal for self-signed certificates. Click "Advanced" → "Proceed to localhost (unsafe)"

### Plugin Not Appearing

**Issue**: Plugin doesn't show in WordPress admin

**Solution**:
```bash
# Check plugin status
docker-compose run --rm wpcli wp plugin list

# Activate plugin
docker-compose run --rm wpcli wp plugin activate vocalmeet-woo-elementor
```

### Elementor Widget Missing

**Issue**: "Create Product" widget not in Elementor panel

**Solution**:
1. Verify Elementor is activated
2. Clear Elementor cache: WP Admin → Elementor → Tools → Regenerate CSS & Data
3. Check browser console for JavaScript errors
4. Verify plugin is activated

### WooCommerce API Errors

**Issue**: "WooCommerce API credentials not configured"

**Solution**:
```bash
# Check API keys
cat .env | grep WOO_

# Re-run setup if keys are missing
./scripts/setup.sh
```

### Port Already in Use

**Issue**: "Port 80 is already in use"

**Solution**:
```bash
# Stop other web servers
sudo apachectl stop  # macOS Apache
# or modify docker-compose.yml ports: "8000:80"
```

## 📦 Repository Structure

This repository uses a **minimal approach** - only custom code is tracked:

```
vocalmeet-wp-assignment/
├── .gitignore                          # Ignores WordPress core & plugins
├── README.md                           # This file
├── docker-compose.yml                  # Docker orchestration
├── .env.example                        # Environment template
├── scripts/
│   ├── setup.sh                        # Automated setup script
│   └── generate-ssl.sh                 # SSL certificate generation
├── docker/                             # Apache configurations
└── wordpress/
    └── wp-content/
        └── plugins/
            └── vocalmeet-woo-elementor/  # ✅ Our custom plugin (tracked)
```

**Why WordPress core is not tracked:**
- ✨ Keeps repository size small (~3MB vs ~60MB)
- 🔄 Easy to update WordPress version
- 🎯 Focus on custom code only
- 📦 Standard WordPress development practice

**How to get WordPress core:**
- Run `./scripts/setup.sh` - downloads automatically
- Or download manually from https://wordpress.org/latest.tar.gz

## 📖 Additional Documentation

- [PROJECT_DOCUMENTATION.md](./PROJECT_DOCUMENTATION.md) - Complete technical documentation
- [FINAL_SUMMARY.md](./FINAL_SUMMARY.md) - Project summary and features
- [CLAUDE.md](./CLAUDE.md) - Development guidelines and architecture
- [Plugin README](./wordpress/wp-content/plugins/vocalmeet-woo-elementor/README.md) - Plugin-specific docs
- [WooCommerce REST API Docs](https://woocommerce.github.io/woocommerce-rest-api-docs/)
- [Elementor Widget Development](https://developers.elementor.com/docs/widgets/)

## 📝 Assignment Requirements

This project fulfills all requirements:

✅ WordPress installed locally with Docker
✅ Elementor plugin installed and activated
✅ WooCommerce plugin installed and activated
✅ Part I & II: Frontend page for creating WooCommerce products
✅ Part III: Custom Elementor widget with WooCommerce integration
✅ Widget creates products via popup (not in preview page)
✅ Product data persists in widget
✅ Uses WooCommerce REST API
✅ HTTPS with self-signed certificate
✅ Code organized in custom plugin (no core modifications)
✅ No Elementor Premium or additional plugins used

## 🤝 Credits

Developed for VocalMeet recruitment assignment.

**Technologies Used:**
- WordPress
- WooCommerce
- Elementor
- Docker
- PHP
- JavaScript (jQuery)
- HTML/CSS