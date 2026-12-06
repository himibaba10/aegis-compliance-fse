<?php
/**
 * Registers custom Block Bindings source for formatted Compliance Service specs.
 *
 * @package AegisCompliance\Core\Meta
 */

declare(strict_types=1);

namespace AegisCompliance\Core\Meta;

if (!\defined('ABSPATH')) {
    exit;
}

use AegisCompliance\Core\Contracts\Registrable;
use WP_Block;

final class BlockBindings implements Registrable
{
    public const SOURCE_NAME = 'aegis/service-specs';

    public function register(): void
    {
        add_action('init', [$this, 'register_source']);
    }

    public function register_source(): void
    {
        if (!function_exists('register_block_bindings_source')) { // Guard for WordPress < 6.5.
            return;
        }

        register_block_bindings_source(
            self::SOURCE_NAME,
            [
                'label'              => __('Aegis Service Specs', 'aegis-compliance-core'),
                'get_value_callback' => [$this, 'get_value'],
                'uses_context'       => ['postId', 'postType'], // Pass each Query Loop card's postId into $block_instance->context.
            ]
        );
    }

    /**
     * @param array<string, mixed> $source_args
     */
    public function get_value(array $source_args, WP_Block $block_instance): ?string
    {
        $post_id = (int) ($block_instance->context['postId'] ?? 0);
        $field   = (string) ($source_args['field'] ?? '');

        if ($post_id <= 0 || '' === $field) {
            return null;
        }

        return match ($field) { // PHP 8.1 strict match expression (cleaner and safer than switch).
            'starting_fee'   => $this->format_fee($post_id),
            'sla'            => $this->format_prefixed_meta($post_id, ServiceMeta::SLA_TURNAROUND, '<strong>SLA:</strong> %s'),
            'frequency'      => $this->format_prefixed_meta($post_id, ServiceMeta::COMPLIANCE_FREQUENCY, '<strong>Cycle:</strong> %s'),
            'statutory_code' => $this->get_string_meta($post_id, ServiceMeta::STATUTORY_CODE),
            default          => null,
        };
    }

    private function format_fee(int $post_id): ?string
    {
        $fee = absint(get_post_meta($post_id, ServiceMeta::STARTING_FEE, true));

        if ($fee <= 0) {
            return null;
        }

        /* translators: %s: formatted starting audit fee in GBP */
        return sprintf(__('From £%s', 'aegis-compliance-core'), number_format_i18n($fee));
    }

    private function format_prefixed_meta(int $post_id, string $meta_key, string $template): ?string
    {
        $value = $this->get_string_meta($post_id, $meta_key);

        return null === $value ? null : sprintf($template, esc_html($value));
    }

    private function get_string_meta(int $post_id, string $meta_key): ?string
    {
        $value = trim((string) get_post_meta($post_id, $meta_key, true));

        return '' === $value ? null : $value;
    }
}
