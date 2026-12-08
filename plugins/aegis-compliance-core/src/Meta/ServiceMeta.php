<?php
/**
 * Compliance Service post meta registration.
 *
 * @package AegisCompliance\Core\Meta
 */

declare(strict_types=1);

namespace AegisCompliance\Core\Meta;

if (!defined('ABSPATH')) {
    exit;
}

use AegisCompliance\Core\Contracts\Registrable;
use AegisCompliance\Core\PostTypes\ComplianceService;

final class ServiceMeta implements Registrable
{
    public const SLA_TURNAROUND = 'aegis_sla_turnaround';
    public const COMPLIANCE_FREQUENCY = 'aegis_compliance_frequency';
    public const STATUTORY_CODE = 'aegis_statutory_code';
    public const STARTING_FEE = 'aegis_starting_fee';

    public function register(): void
    {
        add_action('init', [$this, 'register_meta']);
        add_action('enqueue_block_editor_assets', [$this, 'enqueue_editor_panel']);
    }

    public function enqueue_editor_panel(): void
    {
        $screen = get_current_screen();

        if (!$screen || ComplianceService::POST_TYPE !== $screen->post_type) {
            return;
        }

        $asset_file = AEGIS_CORE_PATH . 'build/editor/service-meta-panel.asset.php';

        if (!file_exists($asset_file)) {
            return;
        }

        /** @var array{dependencies: list<string>, version: string} $asset */
        $asset = require $asset_file;

        wp_enqueue_script(
            'aegis-service-meta-panel',
            AEGIS_CORE_URL . 'build/editor/service-meta-panel.js',
            $asset['dependencies'],
            $asset['version'],
            true
        );
    }

    public function register_meta(): void
    {
        foreach ($this->get_fields() as $meta_key => $config) {
            register_post_meta(
                ComplianceService::POST_TYPE,
                $meta_key,
                [
                    'single'            => true,
                    'show_in_rest'      => true,
                    'type'              => $config['type'],
                    'default'           => $config['default'],
                    'sanitize_callback' => $config['sanitize_callback'],
                    'auth_callback'     => [$this, 'can_edit_meta'],
                ]
            );
        }
    }

    public function can_edit_meta(): bool
    {
        return current_user_can('edit_posts');
    }

    /**
     * @return array<string, array{type: string, default: string|int, sanitize_callback: callable|string}>
     */
    private function get_fields(): array
    {
        return [
            self::SLA_TURNAROUND => [
                'type'              => 'string',
                'default'           => '',
                'sanitize_callback' => 'sanitize_text_field',
            ],
            self::COMPLIANCE_FREQUENCY => [
                'type'              => 'string',
                'default'           => '',
                'sanitize_callback' => 'sanitize_text_field',
            ],
            self::STATUTORY_CODE => [
                'type'              => 'string',
                'default'           => '',
                'sanitize_callback' => 'sanitize_text_field',
            ],
            self::STARTING_FEE => [
                'type'              => 'integer',
                'default'           => 0,
                'sanitize_callback' => 'absint',
            ],
        ];
    }
}
