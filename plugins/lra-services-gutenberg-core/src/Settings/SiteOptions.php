<?php
/**
 * Global site details (phone, email, address, ...) stored as a single option.
 *
 * @package LraServices\Core\Settings
 */

declare(strict_types=1);

namespace LraServices\Core\Settings;

if (!\defined('ABSPATH')) {
    exit;
}

use LraServices\Core\Contracts\Registrable;

final class SiteOptions implements Registrable
{
    public const OPTION_NAME = 'lra_site_options';
    public const OPTION_GROUP = 'lra_site_options_group';

    /**
     * Single source of truth for every field: key => default value.
     * Display and dialling forms of the phone number are stored separately on purpose.
     *
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        return [
            'phone_label'    => '0344 216 3010',
            'phone_tel'      => 'tel:03442163010',
            'email'          => 'enquiries@lraservices.co.uk',
            'address'        => '',
            'hours'          => '',
            'linkedin'       => 'https://www.linkedin.com/company/lra-services',
            'copyright_name' => 'LRA Services',
        ];
    }

    public function register(): void
    {
        add_action('init', [$this, 'register_option']);
    }

    public function register_option(): void
    {
        register_setting(
            self::OPTION_GROUP,
            self::OPTION_NAME,
            [
                'type'              => 'object',
                'default'           => self::defaults(),
                'sanitize_callback' => [$this, 'sanitize'],
                'show_in_rest'      => false,
            ]
        );
    }

    /**
     * Read one value. Empty/missing values fall back to the default.
     */
    public static function get(string $key): string
    {
        $defaults = self::defaults();

        if (!\array_key_exists($key, $defaults)) {
            return '';
        }

        $saved = get_option(self::OPTION_NAME, []);
        $value = \is_array($saved) ? trim((string) ($saved[$key] ?? '')) : '';

        return '' !== $value ? $value : $defaults[$key];
    }

    /**
     * Sanitise a submitted array; unknown keys are dropped.
     *
     * @param mixed $input
     * @return array<string, string>
     */
    public function sanitize(mixed $input): array
    {
        $input = \is_array($input) ? $input : [];
        $clean = [];

        foreach (array_keys(self::defaults()) as $key) {
            $raw = isset($input[$key]) ? (string) wp_unslash($input[$key]) : '';

            $clean[$key] = match ($key) {
                'email'    => sanitize_email($raw),
                'linkedin' => esc_url_raw($raw, ['https', 'http']),
                'phone_tel' => $this->sanitize_tel($raw),
                'address', 'hours' => sanitize_textarea_field($raw),
                default    => sanitize_text_field($raw),
            };
        }

        return $clean;
    }

    /**
     * Normalise to "tel:+digits"; accepts "0344 216 3010", "+44 344...", or an existing tel: URI.
     */
    private function sanitize_tel(string $raw): string
    {
        $digits = preg_replace('/[^\d+]/', '', preg_replace('/^tel:/i', '', trim($raw)) ?? '') ?? '';

        return '' === $digits ? '' : 'tel:' . $digits;
    }
}
