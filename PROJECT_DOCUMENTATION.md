# 📋 ELEMENTOR CREATE PRODUCT WIDGET - PROJECT DOCUMENTATION

## 🎯 PROJECT OVERVIEW

Custom Elementor widget that allows creating WooCommerce products directly from the Elementor editor without accessing WooCommerce admin panel.

**Technology Stack:**
- WordPress (latest)
- WooCommerce 5.0+
- Elementor 3.0+
- PHP 7.4+
- MySQL 8.0
- Docker Compose

---

## 🚀 FEATURES COMPLETED

### ✅ 1. Custom Elementor Widget "Create Product"
- Widget appears in Elementor panel (category: General)
- Icon: `eicon-products`
- Keywords: product, woocommerce, create

### ✅ 2. Product Creation Form (Modal Popup)
- **Modal popup** displays when clicking "Create New Product" button
- **2 input fields**:
  - Product Name (text, required)
  - Product Price (number, min: 0.01, required)
- **Validation**: Data validation before submission
- **Loading state**: Button displays spinner during product creation
- **Success/Error messages**: Result notification in modal

### ✅ 3. WooCommerce API Integration
- **API Handler class**: `VocalMeet_Woo_API_Handler`
- **Authentication**: Basic Auth with Consumer Key/Secret
- **Endpoint**: `/wp-json/wc/v3/products`
- **Methods**:
  - `create_product($name, $price)` - Create new product
  - `get_product($id)` - Retrieve product
  - `update_product($id, $data)` - Update product
  - `test_connection()` - Test API connectivity

### ✅ 4. Auto-save & Real-time Preview
- **Auto-save**: Automatically saves document after product creation
- **Auto-reload**: Automatically reloads preview to display product
- **Live preview**: Uses `content_template()` for real-time preview in editor

### ✅ 5. Product Display Widget
- **With product**: Displays Product Name, Price, ID
- **Without product**: Displays placeholder message
- **Styling**: Clean, professional design with border and padding

### ✅ 6. Security Features
- **Nonce verification**: Checks AJAX requests with `wp_create_nonce()`
- **Input sanitization**: `sanitize_text_field()` for text, `floatval()` for price
- **Data validation**: Validates values before API call

---

## 🔄 WORKFLOW (FLOW)

### **Main Flow (Flow 2 - Standard Elementor Pattern)**

```
1. User drags "Create Product" widget from panel → canvas
   ↓
2. Widget renders with placeholder: "No product created yet"
   ↓
3. User clicks widget on canvas
   ↓
4. Elementor panel opens on left
   ↓
5. Hook 'panel/open_editor/widget' triggers
   ↓
6. JavaScript injects "Create New Product" button into panel
   ↓
7. User clicks "Create New Product" button
   ↓
8. Modal popup displays with form (Product Name + Price)
   ↓
9. User fills form and clicks "Create Product"
   ↓
10. JavaScript sends AJAX request to admin-ajax.php
    - action: 'create_product'
    - nonce: security token
    - product_name: sanitized text
    - product_price: float value
   ↓
11. PHP AJAX handler (ajax_create_product) processes:
    - Verify nonce
    - Validate input
    - Call WooCommerce API handler
   ↓
12. API Handler calls WooCommerce REST API:
    POST /wp-json/wc/v3/products
    {
      "name": "Product Name",
      "type": "simple",
      "regular_price": "99.99",
      "status": "publish"
    }
   ↓
13. WooCommerce creates product in database
    - wp_posts (post_type: 'product')
    - wp_postmeta (product metadata)
   ↓
14. API returns response with product data:
    {
      "id": 123,
      "name": "Product Name",
      "price": "99.99",
      ...
    }
   ↓
15. PHP returns JSON success to JavaScript:
    {
      "success": true,
      "data": {
        "product_id": 123,
        "product_name": "Product Name",
        "product_price": 99.99
      }
    }
   ↓
16. JavaScript receives response:
    - Update widget settings via model.setSetting()
      - product_id: 123
      - product_name: "Product Name"
      - product_price: 99.99
   ↓
17. Trigger auto-save:
    elementor.saver.setFlagEditorChange(true)
    elementor.saver.saveEditor({ status: 'publish' })
   ↓
18. Elementor saves widget settings to database:
    wp_postmeta (meta_key: '_elementor_data')
    JSON containing entire page structure + widget settings
   ↓
19. Reload preview:
    elementor.reloadPreview()
   ↓
20. Widget re-renders with product data
    - Frontend: render() method (PHP)
    - Editor: content_template() method (JavaScript)
   ↓
21. Display product info on canvas:
    Product: Product Name
    Price: $99.99
    Product ID: #123
```

---

## 📂 FILE STRUCTURE & RESPONSIBILITIES

```
elementor-test-widget/
├── elementor-test-widget.php       # Main plugin file (76 lines)
├── class-woo-api-handler.php       # WooCommerce API wrapper (255 lines)
├── widgets/
│   └── test-widget.php             # Widget class (172 lines)
└── assets/
    └── js/
        └── editor.js                # Editor logic (180 lines)
```

### **1. elementor-test-widget.php** (Main Plugin File)

**Responsibilities**:
- Plugin header & initialization
- Register widget with Elementor
- Enqueue editor scripts
- AJAX handler for product creation

**Important hooks**:
```php
// Register widget
add_action('elementor/widgets/register', 'register_test_widget');

// Enqueue scripts in editor
add_action('elementor/editor/after_enqueue_scripts', 'enqueue_editor_scripts');

// AJAX handler
add_action('wp_ajax_create_product', 'ajax_create_product');
```

**AJAX Handler Flow**:
```php
function ajax_create_product() {
    1. check_ajax_referer() - Verify nonce
    2. sanitize_text_field() - Clean input
    3. Validate data
    4. Call API handler
    5. Extract product_id from response array
    6. wp_send_json_success() - Return JSON
}
```

---

### **2. widgets/test-widget.php** (Widget Class)

**Responsibilities**:
- Define widget properties (name, title, icon)
- Register controls (hidden fields)
- Render frontend output
- Render editor preview

**Important methods**:

#### `register_controls()`
```php
- Info message (RAW_HTML control)
- product_id (HIDDEN control)
- product_name (HIDDEN control)
- product_price (HIDDEN control)
```
**Note**: Uses HIDDEN controls to store data without displaying input fields

#### `render()` - Frontend/Backend render
```php
- Get settings: $this->get_settings_for_display()
- Check if product_name exists
- Display product info or placeholder
- Escape output: esc_html(), number_format()
```

#### `content_template()` - Live preview in editor
```php
- Underscore.js template syntax: <# #> and {{ }}
- Real-time update when settings change
- No page reload needed
```

---

### **3. assets/js/editor.js** (Editor Logic)

**Responsibilities**:
- Inject button into widget panel
- Display modal popup
- Handle AJAX product creation
- Update widget settings
- Trigger auto-save

**Functions**:

#### `addCreateProductButton(panel, model)`
```javascript
- Find section in panel: '.elementor-control-product_section'
- Inject HTML button
- Bind click event
- Prevent duplicate buttons
```

#### `showProductForm(model)`
```javascript
- Create modal HTML with inline styles
- Append to body
- Setup event handlers (close, submit)
- Clean modal when closed
```

#### `handleProductCreation(model)`
```javascript
- Validate input
- Show loading state
- Send AJAX request
- Handle success/error
- Call updateWidgetWithProduct()
```

#### `updateWidgetWithProduct(model, productData)`
```javascript
- model.setSetting('product_id', id)
- model.setSetting('product_name', name)
- model.setSetting('product_price', price)
- elementor.saver.saveEditor()
- elementor.reloadPreview()
```

**Note**: `model` is Elementor widget model, provides methods:
- `getSetting(key)` - Get setting value
- `setSetting(key, value)` - Set setting value

---

### **4. class-woo-api-handler.php** (API Handler)

**Responsibilities**:
- Wrapper for WooCommerce REST API
- Handle authentication
- Make HTTP requests
- Process responses

**Important Methods**:

#### `create_product($name, $price, $additional_data)`
```php
1. Validate inputs
2. Prepare product_data array:
   {
     'name': sanitized name,
     'type': 'simple',
     'regular_price': price string,
     'status': 'publish'
   }
3. Call make_request('POST', 'products', $data)
4. Return ['success' => bool, 'data' => array]
```

#### `make_request($method, $endpoint, $data)`
```php
1. Check credentials exist
2. Build URL: rest_url('wc/v3/') + endpoint
3. Create Authorization header: Basic base64(key:secret)
4. Use wp_remote_request()
5. Check response code (200-299 = success)
6. Parse JSON body
7. Return ['success' => bool, 'data'/'error' => ...]
```

**Response Structure**:
```php
// Success
[
  'success' => true,
  'data' => [
    'id' => 123,
    'name' => 'Product Name',
    'price' => '99.99',
    'regular_price' => '99.99',
    ... (WooCommerce product object)
  ]
]

// Error
[
  'success' => false,
  'error' => 'Error message',
  'code' => 400,
  'data' => [...]
]
```

---

## ⚠️ IMPORTANT NOTES & LESSONS LEARNED

### 🔴 1. **Product ID Extraction Bug (FIXED)**
**Issue**: Initially accessing product_id with wrong syntax
```php
// ❌ WRONG - Treating array as object
$product_id = $result->id;

// ✅ CORRECT - Access array correctly
$product_data = $result['data'] ?? [];
$product_id = $product_data['id'] ?? 0;
```

**Explanation**: API handler returns array, not object!

---

### 🔴 2. **Widget Render Condition**
```php
// Check product_name to decide what to display
if ( ! empty( $product_name ) ) {
    // Show product info
} else {
    // Show placeholder
}
```

**Note**:
- Don't check `product_id` as it can be null
- `product_name` is required field, always exists when product is created

---

### 🔴 3. **content_template() Syntax**
```php
// Underscore.js template
<#  // PHP-like logic
var productName = settings.product_name || '';
if ( productName ) { }
#>

{{ productName }}  // Output variable
{{ parseFloat(productPrice).toFixed(2) }}  // JS expressions
```

**Why needed**:
- `render()` only runs when page reloads
- `content_template()` updates real-time in editor
- Elementor uses Backbone.js + Underscore.js

---

### 🔴 4. **Auto-save API**
```javascript
// ✅ CORRECT - New way
elementor.saver.setFlagEditorChange(true);
elementor.saver.saveEditor({
    status: 'publish',
    onSuccess: function() {
        elementor.reloadPreview();
    }
});

// ❌ WRONG - Old way (causes infinite loop)
$e.run('document/save/auto', { force: true });
```

---

### 🔴 5. **Hook Timing**
```javascript
// Hook fires WHEN user clicks widget on canvas
elementor.hooks.addAction('panel/open_editor/widget', function(panel, model, view) {
    // panel: Panel object
    // model: Widget model (has setSetting/getSetting)
    // view: Widget view
});
```

**Note**: This hook does NOT fire when clicking widget in left panel (before drag)

---

### 🔴 6. **Data Persistence**
**Where are widget settings stored?**
```sql
-- Database: wp_postmeta table
meta_key: '_elementor_data'
meta_value: '[{"id":"abc123","elType":"widget","widgetType":"create_product_widget","settings":{"product_id":"123","product_name":"Product Name","product_price":"99.99"}}]'
```

**Data save flow**:
```
User creates product
  ↓
model.setSetting() - Update in-memory
  ↓
elementor.saver.saveEditor() - Save to database
  ↓
wp_postmeta updated
```

---

### 🔴 7. **Security - Nonce Verification**
```php
// Backend: Create nonce
wp_create_nonce('create_product_nonce')

// Pass to frontend via wp_localize_script
wp_localize_script('script-handle', 'createProductData', [
    'nonce' => wp_create_nonce('create_product_nonce')
]);

// Frontend: Send nonce with AJAX
data: {
    action: 'create_product',
    nonce: createProductData.nonce,
    ...
}

// Backend: Verify nonce
check_ajax_referer('create_product_nonce', 'nonce');
```

**Why needed**: Prevent CSRF attacks, ensure request is legitimate

---

### 🔴 8. **WooCommerce API Authentication**
```php
// Store credentials
$this->consumer_key = getenv('WOO_CONSUMER_KEY');
$this->consumer_secret = getenv('WOO_CONSUMER_SECRET');

// Create auth header
$auth = base64_encode($key . ':' . $secret);
'Authorization' => 'Basic ' . $auth
```

**Where to get credentials?**
1. WooCommerce → Settings → Advanced → REST API
2. Add Key → Generate Key & Secret
3. Save to `.env` file or WordPress options

---

### 🔴 9. **Modal Z-index**
```css
z-index: 999999;
```
**Why so high?** Elementor editor has many layers, need high z-index for modal to appear on top

---

### 🔴 10. **Button Injection Timing**
```javascript
setTimeout(function() {
    addCreateProductButton(panel, model);
}, 100);
```
**Why setTimeout?** Panel needs time to render DOM, injecting button too early won't find element

---

## 🎯 ARCHITECTURE OVERVIEW

```
┌─────────────────────────────────────────────────────┐
│               ELEMENTOR EDITOR                       │
│  ┌───────────────────┐       ┌──────────────────┐  │
│  │  Widget Panel     │       │   Canvas         │  │
│  │  (Left Side)      │       │   (Preview)      │  │
│  │                   │       │                  │  │
│  │  📦 Create Product│──────▶│  [Widget HTML]   │  │
│  │     Widget        │ drag  │                  │  │
│  └───────────────────┘       └──────────────────┘  │
│           │ click                     │ click       │
│           ▼                           ▼             │
│  ┌───────────────────┐       ┌──────────────────┐  │
│  │  Settings Panel   │◀──────│  Widget on       │  │
│  │  (Left Side)      │ open  │  Canvas          │  │
│  │                   │       └──────────────────┘  │
│  │  ℹ️  Info message  │                             │
│  │  🔘 [Create New   │                             │
│  │     Product]      │ ◀── Injected by editor.js   │
│  └───────────────────┘                             │
└─────────────────────────────────────────────────────┘
                │ click button
                ▼
        ┌──────────────────┐
        │  Modal Popup     │
        │  ┌──────────────┐│
        │  │ Product Name ││
        │  │ [_________]  ││
        │  │ Product Price││
        │  │ [_________]  ││
        │  │              ││
        │  │ [Create]     ││
        │  └──────────────┘│
        └──────────────────┘
                │ submit
                ▼
        ┌──────────────────┐
        │  AJAX Request    │
        │  admin-ajax.php  │
        └──────────────────┘
                │
                ▼
        ┌──────────────────┐
        │  PHP Handler     │
        │  ajax_create_    │
        │  product()       │
        └──────────────────┘
                │
                ▼
        ┌──────────────────┐
        │  API Handler     │
        │  create_product()│
        └──────────────────┘
                │
                ▼
        ┌──────────────────┐
        │  WooCommerce     │
        │  REST API        │
        │  POST /products  │
        └──────────────────┘
                │
                ▼
        ┌──────────────────┐
        │  Database        │
        │  wp_posts        │
        │  wp_postmeta     │
        └──────────────────┘
                │
                ▼ response
        ┌──────────────────┐
        │  JSON Response   │
        │  {product_id,    │
        │   product_name,  │
        │   product_price} │
        └──────────────────┘
                │
                ▼
        ┌──────────────────┐
        │  Update Widget   │
        │  model.setSetting│
        └──────────────────┘
                │
                ▼
        ┌──────────────────┐
        │  Auto-save       │
        │  saveEditor()    │
        └──────────────────┘
                │
                ▼
        ┌──────────────────┐
        │  Reload Preview  │
        │  reloadPreview() │
        └──────────────────┘
                │
                ▼
        ┌──────────────────┐
        │  Widget Display  │
        │  Product: Name   │
        │  Price: $99.99   │
        │  ID: #123        │
        └──────────────────┘
```

---

## 🧪 TESTING CHECKLIST

### ✅ Functional Testing
- [ ] Widget appears in Elementor panel
- [ ] Drag widget to canvas successfully
- [ ] Click widget → Panel opens
- [ ] "Create New Product" button displays
- [ ] Click button → Modal popup displays
- [ ] Validate form: empty fields → error message
- [ ] Validate form: price <= 0 → error message
- [ ] Create product successfully → success message
- [ ] Modal auto-closes after 1.5s
- [ ] Widget displays product info correctly
- [ ] Product appears in WooCommerce admin
- [ ] Save page → Reload → Product info persists
- [ ] Drag multiple widgets → Each widget independent

### ✅ Security Testing
- [ ] AJAX request has nonce
- [ ] Backend verifies nonce
- [ ] Input is sanitized
- [ ] Price is validated (numeric, positive)

### ✅ Error Handling
- [ ] Wrong API credentials → Error message
- [ ] Network error → Error message
- [ ] WooCommerce inactive → No crash
- [ ] Invalid response → Graceful handling

---

## 📝 KEY CONCEPTS

### **Elementor Widget Lifecycle**
```
1. Widget registered in PHP
   ↓
2. Widget appears in panel (elementor.config.widgets)
   ↓
3. User drags widget to canvas
   ↓
4. Widget instance created with default settings
   ↓
5. render() method called → Display HTML
   ↓
6. User clicks widget
   ↓
7. Panel opens → Hook 'panel/open_editor/widget' fires
   ↓
8. User changes settings
   ↓
9. content_template() renders live preview
   ↓
10. User saves page
    ↓
11. Settings saved to database (wp_postmeta)
```

### **AJAX in WordPress**
```php
// 3 basic steps:

// 1. Enqueue script + pass data
wp_enqueue_script('my-script', ...);
wp_localize_script('my-script', 'myData', [
    'ajaxUrl' => admin_url('admin-ajax.php'),
    'nonce' => wp_create_nonce('my_action')
]);

// 2. Frontend: Send AJAX
$.ajax({
    url: myData.ajaxUrl,
    data: {
        action: 'my_action',  // Required!
        nonce: myData.nonce,
        ...
    }
});

// 3. Backend: Handle request
function my_ajax_handler() {
    check_ajax_referer('my_action', 'nonce');
    // Process...
    wp_send_json_success($data);
}
add_action('wp_ajax_my_action', 'my_ajax_handler');
```

---

## 🔧 TROUBLESHOOTING GUIDE

### **Widget not appearing in panel**
```bash
# 1. Check plugin active
docker-compose run --rm wpcli wp plugin list

# 2. Check widget registered
docker-compose run --rm wpcli wp eval "print_r(\\Elementor\\Plugin::\$instance->widgets_manager->get_widget_types());"

# 3. Clear cache
docker-compose run --rm wpcli wp cache flush

# 4. Regenerate Elementor CSS
WP Admin → Elementor → Tools → Regenerate CSS
```

### **Product not being created**
```bash
# 1. Check WooCommerce active
docker-compose run --rm wpcli wp plugin list | grep woocommerce

# 2. Check API credentials
docker-compose run --rm wpcli wp eval "echo getenv('WOO_CONSUMER_KEY');"

# 3. Test API connection
docker-compose run --rm wpcli wp eval "
\$handler = VocalMeet_Woo_API_Handler::get_instance();
var_dump(\$handler->test_connection());
"

# 4. Check error logs
docker-compose logs wordpress | grep -i error
```

### **Widget not displaying product after creation**
```bash
# 1. Check database
docker-compose run --rm wpcli wp db query "
SELECT meta_value
FROM wp_postmeta
WHERE meta_key = '_elementor_data'
AND post_id = YOUR_PAGE_ID;
"

# 2. Check product_id in settings
# Should see: "product_id":"123"

# 3. Check browser console for JS errors
```

---

## 🚀 SETUP & DEPLOYMENT

### **Initial Setup**
```bash
# Copy environment template
cp .env.example .env

# Run complete setup
./scripts/setup.sh

# Start containers
docker-compose up -d
```

### **Access Points**
- WordPress: https://localhost
- Admin: https://localhost/wp-admin (admin/admin123)
- phpMyAdmin: http://localhost:8080

### **WooCommerce API Setup**
1. Go to WooCommerce → Settings → Advanced → REST API
2. Click "Add Key"
3. Generate Consumer Key & Secret
4. Save to `.env` file:
```
WOO_CONSUMER_KEY=ck_xxxxxxxxxxxxx
WOO_CONSUMER_SECRET=cs_xxxxxxxxxxxxx
```

---

## 📚 REFERENCES

- [Elementor Widget Development](https://developers.elementor.com/docs/widgets/)
- [WooCommerce REST API](https://woocommerce.github.io/woocommerce-rest-api-docs/)
- [WordPress AJAX](https://developer.wordpress.org/plugins/javascript/ajax/)
- [WordPress Plugin Handbook](https://developer.wordpress.org/plugins/)

---

**Created**: December 22, 2025
**Version**: 1.0.0
**Author**: VocalMeet Assignment
