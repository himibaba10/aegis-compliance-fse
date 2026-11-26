<?php
/**
 * Accreditation custom post type.
 *
 * @package AegisCompliance\Core\PostTypes
 */

declare(strict_types=1);

namespace AegisCompliance\Core\PostTypes;

if (!defined('ABSPATH')) {
    exit;
}

use AegisCompliance\Core\Contracts\Registrable;

final class Accreditation implements Registrable
{
    public const POST_TYPE = 'accreditation';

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
                'public' => false,
                'publicly_queryable' => false,
                'show_ui' => true,
                'show_in_rest' => true,
                'has_archive' => false,
                'exclude_from_search' => true,
                'rewrite' => false,
                'menu_icon' => 'dashicons-awards',
                'supports' => [
                    'title',
                    'thumbnail',
                    'page-attributes'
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
            'name' => _x('Accreditations', 'Post type general name', 'aegis-compliance-core'),
            'singular_name' => _x('Accreditation', 'Post type singular name', 'aegis-compliance-core'),
            'menu_name' => _x('Accreditations', 'Admin Menu text', 'aegis-compliance-core'),
            'add_new' => __('Add New', 'aegis-compliance-core'),
            'add_new_item' => __('Add New Accreditation', 'aegis-compliance-core'),
            'edit_item' => __('Edit Accreditation', 'aegis-compliance-core'),
            'new_item' => __('New Accreditation', 'aegis-compliance-core'),
            'view_item' => __('View Accreditation', 'aegis-compliance-core'),
            'search_items' => __('Search Accreditations', 'aegis-compliance-core'),
            'not_found' => __('No accreditations found.', 'aegis-compliance-core'),
            'not_found_in_trash' => __('No accreditations found in Trash.', 'aegis-compliance-core'),
            'all_items' => __('All Accreditations', 'aegis-compliance-core'),
        ];
    }
}