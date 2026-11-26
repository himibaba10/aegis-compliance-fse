<?php
/**
 * Sector custom taxonomy.
 *
 * @package AegisCompliance\Core\Taxonomies
 */

declare(strict_types=1);

namespace AegisCompliance\Core\Taxonomies;

use AegisCompliance\Core\Contracts\Registrable;
use AegisCompliance\Core\PostTypes\ComplianceService;
use AegisCompliance\Core\PostTypes\CaseStudy;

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
            'name' => _x('Sectors', 'taxonomy general name', 'aegis-compliance-core'),
            'singular_name' => _x('Sector', 'taxonomy singular name', 'aegis-compliance-core'),
            'search_items' => __('Search Sectors', 'aegis-compliance-core'),
            'all_items' => __('All Sectors', 'aegis-compliance-core'),
            'parent_item' => __('Parent Sector', 'aegis-compliance-core'),
            'parent_item_colon' => __('Parent Sector:', 'aegis-compliance-core'),
            'edit_item' => __('Edit Sector', 'aegis-compliance-core'),
            'update_item' => __('Update Sector', 'aegis-compliance-core'),
            'add_new_item' => __('Add New Sector', 'aegis-compliance-core'),
            'new_item_name' => __('New Sector Name', 'aegis-compliance-core'),
            'menu_name' => __('Sectors', 'aegis-compliance-core'),
        ];
    }
}