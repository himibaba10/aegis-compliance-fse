<?php
/**
 * Compliance Service custom post type.
 *
 * @package LraServices\Core\PostTypes
 */

declare(strict_types=1);

namespace LraServices\Core\PostTypes;

if (!defined('ABSPATH')) {
    exit;
}

use LraServices\Core\Contracts\Registrable;

final class ComplianceService implements Registrable
{
    public const POST_TYPE = 'compliance_service';

    public function register(): void
    {
        add_action('init', [$this, 'register_post_type']);
    }

    public function register_post_type(): void
    {
        register_post_type(
            self::POST_TYPE,
            [
                'labels' => $this->get_labels(),
                'public' => true,
                'show_in_rest' => true,
                'has_archive' => 'compliance-services',
                'rewrite' => [
                    'slug' => 'compliance-services',
                    'with_front' => false,
                ],
                'menu_icon' => 'dashicons-shield-alt',
                'supports' => [
                    'title',
                    'editor',
                    'excerpt',
                    'thumbnail',
                    'revisions',
                    'custom-fields',
                ],
            ]
        );
    }

    /**
     * @return array<string, string>
     */
    private function get_labels(): array
    {
        return [
            'name' => _x('Compliance Services', 'Post type general name', 'lra-services-gutenberg-core'),
            'singular_name' => _x('Compliance Service', 'Post type singular name', 'lra-services-gutenberg-core'),
            'menu_name' => _x('Services', 'Admin Menu text', 'lra-services-gutenberg-core'),
            'add_new' => __('Add New', 'lra-services-gutenberg-core'),
            'add_new_item' => __('Add New Compliance Service', 'lra-services-gutenberg-core'),
            'edit_item' => __('Edit Compliance Service', 'lra-services-gutenberg-core'),
            'new_item' => __('New Compliance Service', 'lra-services-gutenberg-core'),
            'view_item' => __('View Compliance Service', 'lra-services-gutenberg-core'),
            'search_items' => __('Search Compliance Services', 'lra-services-gutenberg-core'),
            'not_found' => __('No compliance services found.', 'lra-services-gutenberg-core'),
            'not_found_in_trash' => __('No compliance services found in Trash.', 'lra-services-gutenberg-core'),
            'all_items' => __('All Services', 'lra-services-gutenberg-core'),
            'archives' => __('Compliance Service Archives', 'lra-services-gutenberg-core'),
        ];
    }
}
