<?php
/**
 * Plugin Name:       LRA Services Core
 * Description:       Core functionality plugin for the LRA Services platform (CPTs, taxonomies, meta, queries, and enquiry handling).
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            LRA Services
 * Text Domain:       lra-services-gutenberg-core
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

use LraServices\Core\Plugin;

define('LRA_CORE_VERSION', '1.0.0');
define('LRA_CORE_FILE', __FILE__);
define('LRA_CORE_PATH', plugin_dir_path(__FILE__));
define('LRA_CORE_URL', plugin_dir_url(__FILE__));

$autoloader = LRA_CORE_PATH . 'vendor/autoload.php';

if (!file_exists($autoloader)) {
    add_action(
        'admin_notices',
        static function (): void {
            printf(
                '<div class="notice notice-error"><p>%s</p></div>',
                esc_html__(
                    'LRA Services Core: Composer autoloader is missing. Run "composer install" inside the plugin directory.',
                    'lra-services-gutenberg-core'
                )
            );
        }
    );

    return;
}

require_once $autoloader;

register_activation_hook(LRA_CORE_FILE, [Plugin::class, 'activate']);
register_deactivation_hook(LRA_CORE_FILE, [Plugin::class, 'deactivate']);

add_action(
    'plugins_loaded',
    static function (): void {
        Plugin::instance()->boot();
    }
);
