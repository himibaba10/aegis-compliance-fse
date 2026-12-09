<?php
/**
 * Filters the main WP_Query on the Compliance Services archive via URL query params.
 *
 * @package AegisCompliance\Core\Queries
 */

declare(strict_types=1);

namespace AegisCompliance\Core\Queries;

if (!\defined('ABSPATH')) {
    exit;
}

use AegisCompliance\Core\Contracts\Registrable;
use AegisCompliance\Core\PostTypes\ComplianceService;
use AegisCompliance\Core\Taxonomies\RegulationStandard;
use AegisCompliance\Core\Taxonomies\Sector;
use WP_Query;

final class ArchiveFilters implements Registrable
{
    public function register(): void
    {
        add_action('pre_get_posts', [$this, 'filter_services_archive']);
    }

    public function filter_services_archive(WP_Query $query): void
    {
        // Mandatory senior guard: never alter WP Admin screens or secondary queries (menus, widgets, blocks).
        if (is_admin() || !$query->is_main_query()) {
            return;
        }

        // Only apply these rules to the /services/ CPT archive.
        if (!$query->is_post_type_archive(ComplianceService::POST_TYPE)) {
            return;
        }

        $query->set('posts_per_page', 12); // Bounded archive pagination limit.
        $query->set('orderby', 'menu_order title');
        $query->set('order', 'ASC');

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public read-only archive filter via GET params.
        $sector = isset($_GET['sector'])
            ? sanitize_title((string) wp_unslash($_GET['sector']))
            : '';

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public read-only archive filter via GET params.
        $standard = isset($_GET['standard'])
            ? sanitize_title((string) wp_unslash($_GET['standard']))
            : '';

        $tax_query = [];

        if ('' !== $sector) {
            $tax_query[] = [
                'taxonomy' => Sector::TAXONOMY,
                'field'    => 'slug',
                'terms'    => $sector,
            ];
        }

        if ('' !== $standard) {
            $tax_query[] = [
                'taxonomy' => RegulationStandard::TAXONOMY,
                'field'    => 'slug',
                'terms'    => $standard,
            ];
        }

        if (!empty($tax_query)) {
            if (\count($tax_query) > 1) {
                $tax_query['relation'] = 'AND'; // Must match BOTH sector and standard when both params are supplied.
            }

            $query->set('tax_query', $tax_query);
        }
    }
}
