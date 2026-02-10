<?php
/**
 * Plugin Name: Custom Vendor Store
 * Plugin URI: https://github.com/abuhenaa
 * Description: Customizes the vendor store page with gallery, bio, featured books, and book reordering.
 * Version: 1.0.7
 * Author: Abu Hena
 * Author URI: https://github.com/abuhenaa
 * Text Domain: custom-vendor-store
 * Domain Path: /languages
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CVS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'CVS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'CVS_PLUGIN_VERSION', '1.0.7' );

// Load plugin files.
require_once CVS_PLUGIN_DIR . 'includes/class-cvs-settings.php';
require_once CVS_PLUGIN_DIR . 'includes/class-cvs-handler.php';

// Initialize plugin.
add_action( 'plugins_loaded', array( 'CVS_Settings', 'init' ) );
add_action( 'plugins_loaded', array( 'CVS_Handler', 'init' ) );