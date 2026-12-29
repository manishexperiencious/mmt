<?php
/**
 * Plugin Name: OTA Core CMS & Booking Engine
 * Description: Standalone core plugin for the MMT-style Full-CMS OTA platform (10 DB tables, 10 CPTs, 6 taxonomies, RBAC, adapters, REST API, and WP-Admin OTA Manager).
 * Version: 1.0.0
 * Requires PHP: 8.1
 * Author: WanderTrip Engineering
 * License: GPL-2.0-or-later
 * Text Domain: ota-core
 */

defined('ABSPATH') || exit;

define('OTA_CORE_VERSION', '1.0.0');
define('OTA_CORE_FILE', __FILE__);
define('OTA_CORE_DIR', plugin_dir_path(__FILE__));
define('OTA_CORE_URL', plugin_dir_url(__FILE__));

// PSR-4 autoloader fallback (works with or without Composer vendor/autoload.php).
$composer_autoload = OTA_CORE_DIR . 'vendor/autoload.php';
if (file_exists($composer_autoload)) {
    require_once $composer_autoload;
} else {
    spl_autoload_register(static function (string $class): void {
        $prefix = 'OtaCore\\';
        if (strpos($class, $prefix) !== 0) {
            return;
        }
        $relative = substr($class, strlen($prefix));
        $file = OTA_CORE_DIR . 'src/' . str_replace('\\', '/', $relative) . '.php';
        if (file_exists($file)) {
            require_once $file;
        }
    });
}

register_activation_hook(__FILE__, [\OtaCore\Core\Installer::class, 'activate']);
register_deactivation_hook(__FILE__, [\OtaCore\Core\Installer::class, 'deactivate']);

add_action('plugins_loaded', static function (): void {
    \OtaCore\Core\Plugin::boot();
});
