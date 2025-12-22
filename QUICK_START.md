# 🚀 Quick Start Guide

## For People Cloning This Repository

### ⚠️ Important: WordPress Core Files Are Not Included!

This repository only contains **custom plugin code**. WordPress core files are gitignored to keep the repo clean and small.

---

## 📋 Step-by-Step Setup (5 minutes)

### 1. Clone the Repository
```bash
git clone <repository-url>
cd vocalmeet-wp-assignment
```

### 2. Copy Environment File
```bash
cp .env.example .env
```

### 3. Run Automated Setup Script
```bash
./scripts/setup.sh
```

**This script will automatically:**
- ✅ Download WordPress latest version
- ✅ Start Docker containers (WordPress, MySQL, phpMyAdmin)
- ✅ Install and activate WooCommerce
- ✅ Install and activate Elementor
- ✅ Activate custom plugin `vocalmeet-woo-elementor`
- ✅ Generate WooCommerce API credentials
- ✅ Configure SSL certificates

**Wait for**: `✅ Setup complete!` message (~ 2-3 minutes)

### 4. Access WordPress
```
- Website: https://localhost
- Admin: https://localhost/wp-admin
  - Username: admin
  - Password: admin123
- phpMyAdmin: http://localhost:8080
```

**Note**: Browser will show SSL warning (self-signed certificate). Click "Advanced" → "Proceed to localhost"

---

## 🎯 What You'll Get After Setup

### ✅ Part I & II: Shortcode Form
1. Go to: https://localhost/create-product-test/
2. Fill product name and price
3. Click "Store Product"
4. Product created in WooCommerce!

### ✅ Part III: Elementor Widget
1. Go to any page → "Edit with Elementor"
2. Find "Create Product" widget in left panel
3. Drag to canvas
4. Click widget → Click "Create New Product" button
5. Fill form in popup
6. Product displays in widget!

---

## 🐛 Troubleshooting

### Setup Script Fails?

**Try manual setup:**

```bash
# 1. Start Docker
docker-compose up -d

# 2. Download WordPress
curl -O https://wordpress.org/latest.tar.gz
tar -xzf latest.tar.gz
mv wordpress/* wordpress/
rm -rf wordpress.old latest.tar.gz

# 3. Wait for containers to be ready (30 seconds)
sleep 30

# 4. Install WordPress via WP-CLI
docker-compose run --rm wpcli wp core install \
  --url=https://localhost \
  --title="VocalMeet WordPress Assignment" \
  --admin_user=admin \
  --admin_password=admin123 \
  --admin_email=admin@localhost.test

# 5. Install plugins
docker-compose run --rm wpcli wp plugin install woocommerce elementor --activate
docker-compose run --rm wpcli wp plugin activate vocalmeet-woo-elementor

# 6. Done!
```

### Port 80/443 Already in Use?

```bash
# Stop local Apache/Nginx
sudo apachectl stop  # macOS
# or
sudo systemctl stop apache2  # Linux
```

### Plugin Not Showing?

```bash
# Check plugin status
docker-compose run --rm wpcli wp plugin list

# Activate if needed
docker-compose run --rm wpcli wp plugin activate vocalmeet-woo-elementor
```

### Elementor Widget Missing?

1. Go to: https://localhost/wp-admin
2. Elementor → Tools → Regenerate CSS & Data
3. Clear browser cache
4. Reload Elementor editor

---

## 📂 What's in This Repository?

```
✅ Custom plugin code (vocalmeet-woo-elementor)
✅ Docker configuration
✅ Setup scripts
✅ SSL configurations
✅ Documentation

❌ WordPress core files (will be downloaded)
❌ WooCommerce plugin (will be downloaded)
❌ Elementor plugin (will be downloaded)
```

---

## 📚 Full Documentation

- [README.md](./README.md) - Complete project overview
- [PROJECT_DOCUMENTATION.md](./PROJECT_DOCUMENTATION.md) - Technical docs
- [FINAL_SUMMARY.md](./FINAL_SUMMARY.md) - Features and implementation
- [CLAUDE.md](./CLAUDE.md) - Architecture and guidelines

---

## 🎉 You're Ready!

After setup completes, you'll have a fully working WordPress site with:
- ✅ WooCommerce integration
- ✅ Elementor page builder
- ✅ Custom product creation plugin
- ✅ Shortcode: `[woo_product_form]`
- ✅ Elementor widget: "Create Product"

**Test pages already created:**
- https://localhost/create-product-test/ (Shortcode form)
- https://localhost/elementor-test-page/ (Elementor widget demo)

Enjoy! 🚀
