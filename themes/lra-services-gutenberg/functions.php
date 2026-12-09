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

/**
 * Mark the navigation link that matches the current URL as active.
 *
 * Menu links are plain relative URLs (so the theme stays portable between sites),
 * which core does not flag as "current", so we do it here.
 */
add_filter(
    'render_block',
    static function (string $content, array $block): string {
        if (!in_array($block['blockName'], ['core/navigation-link', 'core/navigation-submenu'], true) || '' === $content) {
            return $content;
        }

        $current = trailingslashit((string) wp_parse_url(add_query_arg([]), PHP_URL_PATH));
        $home    = trailingslashit((string) wp_parse_url(home_url('/'), PHP_URL_PATH));
        $url     = (string) ($block['attrs']['url'] ?? '');
        $target  = trailingslashit((string) wp_parse_url($url, PHP_URL_PATH));

        if ('' === $url || '/' === $target && '/' !== $home) {
            $target = $home;
        } elseif (!str_starts_with($target, $home)) {
            $target = trailingslashit($home) . ltrim($target, '/');
        }

        $is_home   = $target === $home;
        $is_active = $is_home ? $current === $home : ('core/navigation-submenu' === $block['blockName']
            ? str_starts_with($current, $target)
            : $current === $target);

        if (!$is_active) {
            return $content;
        }

        $tags = new WP_HTML_Tag_Processor($content);

        if ($tags->next_tag('li')) {
            $tags->add_class('current-menu-item');
        }

        if ($tags->next_tag('a')) {
            $tags->set_attribute('aria-current', 'page');
        }

        return $tags->get_updated_html();
    },
    10,
    2
);

/**
 * Drop the emoji detection script and styles (saves a request on every page).
 */
add_action(
    'init',
    static function (): void {
        remove_action('wp_head', 'print_emoji_detection_script', 7);
        remove_action('wp_print_styles', 'print_emoji_styles');
        remove_action('admin_print_scripts', 'print_emoji_detection_script');
        remove_action('admin_print_styles', 'print_emoji_styles');
    }
);
