<?php
/**
 * Regulation Standard custom taxonomy.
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

final class RegulationStandard implements Registrable
{
    public const TAXONOMY = 'regulation_standard';

    public function register(): void
    {
        add_action('init', [$this, 'register_taxonomy']);
    }

    public function register_taxonomy(): void
    {
        register_taxonomy(self::TAXONOMY, [ComplianceService::POST_TYPE, CaseStudy::POST_TYPE], [
            'labels' => $this->get_labels(),
            'hierarchical' => false,
            'public' => true,
            'show_ui' => true,
            'show_in_rest' => true,
            'show_admin_column' => true,
            'rewrite' => [
                'slug' => 'standard',
                'with_front' => false,
            ],
        ]);
    }

    private function get_labels(): array
    {
        return [
            'name' => _x('Regulation Standards', 'taxonomy general name', 'aegis-compliance-core'),
            'singular_name' => _x('Regulation Standard', 'taxonomy singular name', 'aegis-compliance-core'),
            'search_items' => __('Search Regulation Standards', 'aegis-compliance-core'),
            'all_items' => __('All Regulation Standards', 'aegis-compliance-core'),
            'edit_item' => __('Edit Regulation Standard', 'aegis-compliance-core'),
            'update_item' => __('Update Regulation Standard', 'aegis-compliance-core'),
            'add_new_item' => __('Add New Regulation Standard', 'aegis-compliance-core'),
            'new_item_name' => __('New Regulation Standard Name', 'aegis-compliance-core'),
            'menu_name' => __('Regulation Standards', 'aegis-compliance-core'),
        ];
    }
}