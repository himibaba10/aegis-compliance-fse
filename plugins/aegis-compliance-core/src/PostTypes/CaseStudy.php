<?php
/**
 * Case Study custom post type.
 *
 * @package AegisCompliance\Core\PostTypes
 */

declare(strict_types=1);

namespace AegisCompliance\Core\PostTypes;

if (!defined('ABSPATH')) {
    exit;
}

use AegisCompliance\Core\Contracts\Registrable;

final class CaseStudy implements Registrable
{
    public const POST_TYPE = 'case_study';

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
                'has_archive' => 'case-studies',
                'rewrite' => [
                    'slug' => 'case-studies',
                    'with_front' => false,
                ],
                'menu_icon' => 'dashicons-portfolio',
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
            'name' => _x('Case Studies', 'Post type general name', 'aegis-compliance-core'),
            'singular_name' => _x('Case Study', 'Post type singular name', 'aegis-compliance-core'),
            'menu_name' => _x('Case Studies', 'Admin Menu text', 'aegis-compliance-core'),
            'add_new' => __('Add New', 'aegis-compliance-core'),
            'add_new_item' => __('Add New Case Study', 'aegis-compliance-core'),
            'edit_item' => __('Edit Case Study', 'aegis-compliance-core'),
            'new_item' => __('New Case Study', 'aegis-compliance-core'),
            'view_item' => __('View Case Study', 'aegis-compliance-core'),
            'search_items' => __('Search Case Studies', 'aegis-compliance-core'),
            'not_found' => __('No case studies found.', 'aegis-compliance-core'),
            'not_found_in_trash' => __('No case studies found in Trash.', 'aegis-compliance-core'),
            'all_items' => __('All Case Studies', 'aegis-compliance-core'),
            'archives' => __('Case Study Archives', 'aegis-compliance-core'),
        ];
    }
}