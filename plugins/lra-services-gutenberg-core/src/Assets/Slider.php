<?php
/**
 * Loads the slider script, only on pages that actually contain a slider.
 *
 * @package LraServices\Core\Assets
 */

declare(strict_types=1);

namespace LraServices\Core\Assets;

if (!\defined('ABSPATH')) {
    exit;
}

use LraServices\Core\Contracts\Registrable;

final class Slider implements Registrable
{
    private const HANDLE = 'lra-slider';

    public function register(): void
    {
        add_action('wp_enqueue_scripts', [$this, 'register_script']);
        add_filter('render_block_core/group', [$this, 'maybe_enqueue'], 10, 2);
    }

    public function register_script(): void
    {
        wp_register_script(
            self::HANDLE,
            LRA_CORE_URL . 'assets/js/slider.js',
            [],
            (string) filemtime(LRA_CORE_PATH . 'assets/js/slider.js'),
            ['in_footer' => true, 'strategy' => 'defer']
        );
    }

    /**
     * @param array<string, mixed> $block
     */
    public function maybe_enqueue(string $content, array $block): string
    {
        $classes = (string) ($block['attrs']['className'] ?? '');

        if (str_contains(' ' . $classes . ' ', ' lra-slider ')) {
            wp_enqueue_script(self::HANDLE);
        }

        return $content;
    }
}
