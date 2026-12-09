<?php
/**
 * Regulation Standard custom taxonomy.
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
            'name' => _x('Regulation Standards', 'taxonomy general name', 'lra-services-gutenberg-core'),
            'singular_name' => _x('Regulation Standard', 'taxonomy singular name', 'lra-services-gutenberg-core'),
            'search_items' => __('Search Regulation Standards', 'lra-services-gutenberg-core'),
            'all_items' => __('All Regulation Standards', 'lra-services-gutenberg-core'),
            'edit_item' => __('Edit Regulation Standard', 'lra-services-gutenberg-core'),
            'update_item' => __('Update Regulation Standard', 'lra-services-gutenberg-core'),
            'add_new_item' => __('Add New Regulation Standard', 'lra-services-gutenberg-core'),
            'new_item_name' => __('New Regulation Standard Name', 'lra-services-gutenberg-core'),
            'menu_name' => __('Regulation Standards', 'lra-services-gutenberg-core'),
        ];
    }
}