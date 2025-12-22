#!/bin/bash

# Generate self-signed SSL certificate for localhost

SSL_DIR="$(dirname "$0")/../ssl"
mkdir -p "$SSL_DIR"

echo "Generating self-signed SSL certificate for localhost..."

openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
    -keyout "$SSL_DIR/server.key" \
    -out "$SSL_DIR/server.crt" \
    -subj "/C=US/ST=State/L=City/O=VocalMeet/CN=localhost"

if [ $? -eq 0 ]; then
    echo "✓ SSL certificate generated successfully!"
    echo "  - Certificate: $SSL_DIR/server.crt"
    echo "  - Private Key: $SSL_DIR/server.key"
else
    echo "✗ Failed to generate SSL certificate"
    exit 1
fi
