<?php
/**
 * Theme bootstrap: preload critical self-hosted fonts.
 *
 * @package LraServices\Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

add_action(
    'wp_head',
    static function (): void {
        $fonts = [
            'assets/fonts/open-sans-latin-variable.woff2',
            'assets/fonts/lato-latin-400.woff2',
        ];

        foreach ($fonts as $font) {
            printf(
                '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
                esc_url(get_theme_file_uri($font))
            );
        }
    },
    1
);
