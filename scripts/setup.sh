#!/bin/bash

set -e  # Exit on error

PROJECT_DIR="$(dirname "$0")/.."
cd "$PROJECT_DIR"

echo "======================================"
echo "VocalMeet WordPress Setup Script"
echo "======================================"
echo ""

# Step 1: Check if .env exists, if not copy from .env.example
if [ ! -f .env ]; then
    echo "📝 Creating .env file from .env.example..."
    cp .env.example .env
    echo "✓ .env file created. Please update it with your credentials if needed."
    echo ""
fi

# Load environment variables
source .env

# Step 2: Generate SSL certificates
if [ ! -f ssl/server.crt ] || [ ! -f ssl/server.key ]; then
    echo "🔐 Generating SSL certificates..."
    bash scripts/generate-ssl.sh
    echo ""
fi

# Step 3: Download WordPress if not exists
if [ ! -d wordpress ]; then
    echo "📦 Downloading WordPress..."
    mkdir -p wordpress
    curl -o wordpress.tar.gz https://wordpress.org/latest.tar.gz
    tar -xzf wordpress.tar.gz --strip-components=1 -C wordpress
    rm wordpress.tar.gz
    echo "✓ WordPress downloaded successfully!"
    echo ""
fi

# Step 4: Start Docker containers
echo "🐳 Starting Docker containers..."
docker-compose up -d

echo "⏳ Waiting for MySQL to be ready..."
sleep 15

# Step 5: Install WordPress via WP-CLI
echo "🔧 Installing WordPress..."
docker-compose run --rm wpcli wp core install \
    --url="https://localhost" \
    --title="VocalMeet WordPress Assignment" \
    --admin_user="$WP_ADMIN_USER" \
    --admin_password="$WP_ADMIN_PASSWORD" \
    --admin_email="$WP_ADMIN_EMAIL" \
    --skip-email || echo "WordPress already installed"

echo ""

# Step 6: Install and activate plugins
echo "🔌 Installing WooCommerce..."
docker-compose run --rm wpcli wp plugin install woocommerce --activate

echo "🔌 Installing Elementor..."
docker-compose run --rm wpcli wp plugin install elementor --activate

echo ""

# Step 7: Create sample products (optional)
echo "📦 Creating sample WooCommerce products..."
docker-compose run --rm wpcli wp post create \
    --post_type=product \
    --post_status=publish \
    --post_title='Sample Product' \
    --meta_input='{"_price":"99.99","_regular_price":"99.99","_stock_status":"instock"}' || echo "Sample product may already exist"

echo ""

# Step 8: Generate WooCommerce API keys
echo "🔑 Generating WooCommerce REST API keys..."
API_KEY_OUTPUT=$(docker-compose run --rm wpcli wp eval '
$user_id = 1;
$description = "VocalMeet API Keys";
$permissions = "read_write";
$consumer_key = "ck_" . wc_rand_hash();
$consumer_secret = "cs_" . wc_rand_hash();
global $wpdb;
$wpdb->insert(
    $wpdb->prefix . "woocommerce_api_keys",
    array(
        "user_id"         => $user_id,
        "description"     => $description,
        "permissions"     => $permissions,
        "consumer_key"    => wc_api_hash($consumer_key),
        "consumer_secret" => $consumer_secret,
        "truncated_key"   => substr($consumer_key, -7)
    )
);
echo "Consumer Key: " . $consumer_key . "\n";
echo "Consumer Secret: " . $consumer_secret;
' 2>/dev/null)

echo "$API_KEY_OUTPUT"
echo ""

# Extract keys and save to .env
CONSUMER_KEY=$(echo "$API_KEY_OUTPUT" | grep "Consumer Key:" | cut -d' ' -f3)
CONSUMER_SECRET=$(echo "$API_KEY_OUTPUT" | grep "Consumer Secret:" | cut -d' ' -f3)

if [ -n "$CONSUMER_KEY" ] && [ -n "$CONSUMER_SECRET" ]; then
    sed -i.bak "s/WOO_CONSUMER_KEY=.*/WOO_CONSUMER_KEY=$CONSUMER_KEY/" .env
    sed -i.bak "s/WOO_CONSUMER_SECRET=.*/WOO_CONSUMER_SECRET=$CONSUMER_SECRET/" .env
    rm .env.bak
    echo "✓ API keys saved to .env file"
fi

echo ""
echo "======================================"
echo "✅ Setup Complete!"
echo "======================================"
echo ""
echo "WordPress Site: https://localhost"
echo "Admin Dashboard: https://localhost/wp-admin"
echo "Username: $WP_ADMIN_USER"
echo "Password: $WP_ADMIN_PASSWORD"
echo ""
echo "phpMyAdmin: http://localhost:8080"
echo ""
echo "WooCommerce API Keys:"
echo "Consumer Key: $CONSUMER_KEY"
echo "Consumer Secret: $CONSUMER_SECRET"
echo ""
echo "Note: You'll need to accept the self-signed SSL certificate in your browser."
echo ""
echo "Next steps:"
echo "1. Visit https://localhost and accept the SSL certificate"
echo "2. Login to WordPress admin"
echo "3. The custom plugin will be available at wp-content/plugins/vocalmeet-woo-elementor/"
echo ""
