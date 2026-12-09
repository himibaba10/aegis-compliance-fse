<?php
/**
 * Accreditation custom post type.
 *
 * @package LraServices\Core\PostTypes
 */

declare(strict_types=1);

namespace LraServices\Core\PostTypes;

if (!defined('ABSPATH')) {
    exit;
}

use LraServices\Core\Contracts\Registrable;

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
            'name' => _x('Accreditations', 'Post type general name', 'lra-services-gutenberg-core'),
            'singular_name' => _x('Accreditation', 'Post type singular name', 'lra-services-gutenberg-core'),
            'menu_name' => _x('Accreditations', 'Admin Menu text', 'lra-services-gutenberg-core'),
            'add_new' => __('Add New', 'lra-services-gutenberg-core'),
            'add_new_item' => __('Add New Accreditation', 'lra-services-gutenberg-core'),
            'edit_item' => __('Edit Accreditation', 'lra-services-gutenberg-core'),
            'new_item' => __('New Accreditation', 'lra-services-gutenberg-core'),
            'view_item' => __('View Accreditation', 'lra-services-gutenberg-core'),
            'search_items' => __('Search Accreditations', 'lra-services-gutenberg-core'),
            'not_found' => __('No accreditations found.', 'lra-services-gutenberg-core'),
            'not_found_in_trash' => __('No accreditations found in Trash.', 'lra-services-gutenberg-core'),
            'all_items' => __('All Accreditations', 'lra-services-gutenberg-core'),
        ];
    }
}