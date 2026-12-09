<?php
/**
 * Block Bindings source that feeds the Site Details values into core blocks.
 *
 * Usage in block markup:
 *   "metadata":{"bindings":{"content":{"source":"lra/site-options","args":{"key":"phone_label"}}}}
 *
 * @package LraServices\Core\Settings
 */

declare(strict_types=1);

namespace LraServices\Core\Settings;

if (!\defined('ABSPATH')) {
    exit;
}

use LraServices\Core\Contracts\Registrable;

final class SiteOptionsBinding implements Registrable
{
    public const SOURCE_NAME = 'lra/site-options';

    public function register(): void
    {
        add_action('init', [$this, 'register_source']);
    }

    public function register_source(): void
    {
        if (!\function_exists('register_block_bindings_source')) {
            return;
        }

        register_block_bindings_source(
            self::SOURCE_NAME,
            [
                'label'              => __('Site Details', 'lra-services-gutenberg-core'),
                'get_value_callback' => [$this, 'get_value'],
            ]
        );
    }

    /**
     * Returns null for unknown or empty values so the block keeps its own fallback.
     *
     * @param array<string, mixed> $source_args
     */
    public function get_value(array $source_args): ?string
    {
        $key = (string) ($source_args['key'] ?? '');

        $value = match ($key) {
            'email_link' => $this->mailto(SiteOptions::get('email')),
            'copyright'  => sprintf('Copyright © %s, %s', wp_date('Y'), SiteOptions::get('copyright_name')),
            'address', 'hours' => $this->multiline(SiteOptions::get($key)),
            default      => SiteOptions::get($key),
        };

        return '' === $value ? null : $value;
    }

    private function mailto(string $email): string
    {
        return '' === $email ? '' : 'mailto:' . $email;
    }

    /**
     * Keep line breaks the client typed in the textarea.
     */
    private function multiline(string $text): string
    {
        return nl2br(esc_html($text), false);
    }
}
