<?php
/**
 * Plugin Name:       GEOPress
 * Plugin URI:        https://geopress.ai
 * Description:       AI Discoverability Toolkit for WordPress. Optimizes content for AI search engines and generative platforms.
 * Version:           0.1.0
 * Requires at least: 6.2
 * Requires PHP:      8.2
 * Author:            Your Name
 * Author URI:        https://geopress.ai
 * Text Domain:       geopress
 * Domain Path:       /languages
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// -----------------------------------------------------------------------------
// Feature Flags
// -----------------------------------------------------------------------------
// Enable these flags to toggle functionality during development and testing.

if (!defined('GEOPRESS_ENABLE_AI')) {
    define('GEOPRESS_ENABLE_AI', false);
}

if (!defined('GEOPRESS_ENABLE_CRAWLER_TRACKING')) {
    define('GEOPRESS_ENABLE_CRAWLER_TRACKING', false);
}

if (!defined('GEOPRESS_ENABLE_LLMS_TXT')) {
    define('GEOPRESS_ENABLE_LLMS_TXT', true);
}

// -----------------------------------------------------------------------------
// Bootstrap
// -----------------------------------------------------------------------------

define('GEOPRESS_VERSION', '0.1.0');
define('GEOPRESS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('GEOPRESS_PLUGIN_URL', plugin_dir_url(__FILE__));
define('GEOPRESS_PLUGIN_FILE', __FILE__);

// Autoloader (Composer)
if (file_exists(GEOPRESS_PLUGIN_DIR . 'vendor/autoload.php')) {
    require_once GEOPRESS_PLUGIN_DIR . 'vendor/autoload.php';
}

// Initialize the plugin
function geopress_init(): void {
    if (class_exists(\GEOPress\Infrastructure\Plugin::class)) {
        $plugin = \GEOPress\Infrastructure\Plugin::getInstance();
        $plugin->boot();
    }
}
add_action('plugins_loaded', 'geopress_init');

// Activation hook MUST be registered in the main plugin file, outside of any action hook
register_activation_hook(__FILE__, function() {
    if (class_exists(\GEOPress\Infrastructure\Database::class)) {
        $db = new \GEOPress\Infrastructure\Database();
        $db->createTables();
    }
});
