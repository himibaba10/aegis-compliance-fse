<?php
/**
 * Sector custom taxonomy.
 *
 * @package LraServices\Core\Taxonomies
 */

declare(strict_types=1);

namespace LraServices\Core\Taxonomies;

use LraServices\Core\Contracts\Registrable;
use LraServices\Core\PostTypes\ComplianceService;
use LraServices\Core\PostTypes\CaseStudy;

if (!defined('ABSPATH')) {
    exit;
}

final class Sector implements Registrable
{
    public const TAXONOMY = 'sector';

    public function register(): void
    {
        add_action('init', [$this, 'register_taxonomy']);
    }

    public function register_taxonomy(): void
    {
        register_taxonomy(self::TAXONOMY, [ComplianceService::POST_TYPE, CaseStudy::POST_TYPE], [
            'labels' => $this->get_labels(),
            'hierarchical' => true,
            'public' => true,
            'show_ui' => true,
            'show_in_rest' => true,
            'show_admin_column' => true,
            'rewrite' => [
                'slug' => 'sector',
                'with_front' => false,
                'hierarchical' => true,
            ],
        ]);
    }

    private function get_labels(): array
    {
        return [
            'name' => _x('Sectors', 'taxonomy general name', 'lra-services-gutenberg-core'),
            'singular_name' => _x('Sector', 'taxonomy singular name', 'lra-services-gutenberg-core'),
            'search_items' => __('Search Sectors', 'lra-services-gutenberg-core'),
            'all_items' => __('All Sectors', 'lra-services-gutenberg-core'),
            'parent_item' => __('Parent Sector', 'lra-services-gutenberg-core'),
            'parent_item_colon' => __('Parent Sector:', 'lra-services-gutenberg-core'),
            'edit_item' => __('Edit Sector', 'lra-services-gutenberg-core'),
            'update_item' => __('Update Sector', 'lra-services-gutenberg-core'),
            'add_new_item' => __('Add New Sector', 'lra-services-gutenberg-core'),
            'new_item_name' => __('New Sector Name', 'lra-services-gutenberg-core'),
            'menu_name' => __('Sectors', 'lra-services-gutenberg-core'),
        ];
    }
}