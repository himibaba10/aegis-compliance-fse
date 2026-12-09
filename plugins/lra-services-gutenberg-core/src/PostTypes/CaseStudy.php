<?php
/**
 * Case Study custom post type.
 *
 * @package LraServices\Core\PostTypes
 */

declare(strict_types=1);

namespace LraServices\Core\PostTypes;

if (!defined('ABSPATH')) {
    exit;
}

use LraServices\Core\Contracts\Registrable;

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
            'name' => _x('Case Studies', 'Post type general name', 'lra-services-gutenberg-core'),
            'singular_name' => _x('Case Study', 'Post type singular name', 'lra-services-gutenberg-core'),
            'menu_name' => _x('Case Studies', 'Admin Menu text', 'lra-services-gutenberg-core'),
            'add_new' => __('Add New', 'lra-services-gutenberg-core'),
            'add_new_item' => __('Add New Case Study', 'lra-services-gutenberg-core'),
            'edit_item' => __('Edit Case Study', 'lra-services-gutenberg-core'),
            'new_item' => __('New Case Study', 'lra-services-gutenberg-core'),
            'view_item' => __('View Case Study', 'lra-services-gutenberg-core'),
            'search_items' => __('Search Case Studies', 'lra-services-gutenberg-core'),
            'not_found' => __('No case studies found.', 'lra-services-gutenberg-core'),
            'not_found_in_trash' => __('No case studies found in Trash.', 'lra-services-gutenberg-core'),
            'all_items' => __('All Case Studies', 'lra-services-gutenberg-core'),
            'archives' => __('Case Study Archives', 'lra-services-gutenberg-core'),
        ];
    }
}