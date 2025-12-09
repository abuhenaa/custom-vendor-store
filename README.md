# Custom Vendor Store Plugin

A WordPress plugin that extends Dokan vendor store settings with custom sections for gallery photos, bio editor, featured books, and library book reordering.

## Features

### 1. Gallery Photos (0-3 images)
- Upload up to 3 gallery photos
- Optional caption for each photo (max 2 lines / 200 characters)
- Simple drag-and-drop interface
- Images stored as attachment IDs in user meta

### 2. Bio Editor
- Rich text editor (TinyMCE)
- Character limit: 2000 characters (approximately 300 words)
- Real-time character counter
- Stored in user meta as `cvs_bio`

### 3. Featured Books Selector
- Dropdown to select 0-3 books from author's catalog
- For each selected book:
  - Display order (1, 2, or 3)
  - Personal note field (optional, max 500 characters)
- Data saved to:
  - User meta: `cvs_featured_books` (array with product_id and note)
  - Product meta: `cvs_is_featured`, `cvs_featured_order`, `cvs_featured_personal_note`

### 4. Library Books Reordering
- Drag & drop interface for remaining books (not featured)
- Desktop-friendly interface
- Product order saved to post meta: `cvs_product_order`
- AJAX-based saving

## Data Storage

All settings are stored in the `dokan_profile_settings` user meta with the following keys:

```php
$profile_info = array(
    'cvs_gallery_images'    => array( 123, 456, 789 ), // Attachment IDs
    'cvs_gallery_captions'  => array( 'Caption 1', 'Caption 2', '' ),
    'cvs_bio'               => '<p>Bio content...</p>',
    'cvs_featured_books'    => array(
        0 => array(
            'product_id' => 123,
            'note'       => 'Personal note about this book'
        ),
        // ... up to 3 books
    )
);
```

Product meta for featured books:
- `cvs_is_featured` - 'yes' or 'no'
- `cvs_featured_order` - 1, 2, or 3
- `cvs_featured_personal_note` - Personal note text

Product meta for library order:
- `cvs_product_order` - Numeric order value

## Installation

1. Upload the plugin folder to `/wp-content/plugins/`
2. Activate the plugin from WordPress admin
3. The custom sections will appear in Dokan vendor store settings

## Usage

### For Developers

The plugin uses action hooks to integrate with Dokan:

```php
// Add custom sections to store settings
add_action( 'dokan_settings_form_bottom', 'add_custom_setting_section_in_store_settings', 10, 2 );
```

### Retrieving Data

```php
// Get vendor profile info
$profile_info = dokan_get_store_info( $vendor_id );

// Access gallery images
$gallery_images = isset( $profile_info['cvs_gallery_images'] ) ? $profile_info['cvs_gallery_images'] : array();

// Access bio
$bio = isset( $profile_info['cvs_bio'] ) ? $profile_info['cvs_bio'] : '';

// Access featured books
$featured_books = isset( $profile_info['cvs_featured_books'] ) ? $profile_info['cvs_featured_books'] : array();
```

### Getting Product Order

```php
// Get product order
$order = get_post_meta( $product_id, 'cvs_product_order', true );
```

## Hooks and Filters

### Actions
- `dokan_settings_form_bottom` - Used to add custom sections to store settings

### Filters
- `dokan_seller_dashboard_settings_args` - Used to save custom settings

## AJAX Endpoints

### Save Library Order
- **Action:** `cvs_save_library_order`
- **Method:** POST
- **Parameters:**
  - `nonce` - Security nonce
  - `product_order` - Array of product IDs in order

## Compatibility

- **WordPress:** 5.0+
- **PHP:** 7.4+
- **Dokan:** 3.0+
- **WooCommerce:** 4.0+

## Translation

The plugin is fully translation-ready with the text domain `custom-vendor-store`.

## Code Standards

The plugin follows WordPress Coding Standards (WPCS) with:
- Proper escaping and sanitization
- Security nonces for AJAX
- Capability checks
- Clean, well-commented code

## File Structure

```
custom-vendor-store/
├── custom-vendor-store.php          # Main plugin file
├── includes/
│   ├── class-cvs-settings.php       # Settings rendering
│   └── class-cvs-handler.php        # Data handling and saving
├── assets/
│   ├── js/
│   │   └── settings.js              # Frontend JavaScript
│   └── css/
│       └── settings.css             # Frontend styles
└── README.md                        # This file
```

## Support

For issues or feature requests, please contact the plugin author.

## License

GPL v2 or later
