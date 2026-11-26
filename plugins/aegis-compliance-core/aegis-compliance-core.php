<?php
/**
 * Plugin Name:       Aegis Compliance Core
 * Description:       Core functionality plugin for the Aegis Compliance platform (CPTs, taxonomies, meta, queries, and enquiry handling).
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            Aegis Compliance
 * Text Domain:       aegis-compliance-core
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

use AegisCompliance\Core\Plugin;

define('AEGIS_CORE_VERSION', '1.0.0');
define('AEGIS_CORE_FILE', __FILE__);
define('AEGIS_CORE_PATH', plugin_dir_path(__FILE__));
define('AEGIS_CORE_URL', plugin_dir_url(__FILE__));

$autoloader = AEGIS_CORE_PATH . 'vendor/autoload.php';

if (!file_exists($autoloader)) {
    add_action(
        'admin_notices',
        static function (): void {
            printf(
                '<div class="notice notice-error"><p>%s</p></div>',
                esc_html__(
                    'Aegis Compliance Core: Composer autoloader is missing. Run "composer install" inside the plugin directory.',
                    'aegis-compliance-core'
                )
            );
        }
    );

    return;
}

require_once $autoloader;

register_activation_hook(AEGIS_CORE_FILE, [Plugin::class, 'activate']);
register_deactivation_hook(AEGIS_CORE_FILE, [Plugin::class, 'deactivate']);

add_action(
    'plugins_loaded',
    static function (): void {
        Plugin::instance()->boot();
    }
);
