<?php
/**
 * Performance-optimized WP_Query wrappers for Aegis Compliance CPTs.
 *
 * @package AegisCompliance\Core\Queries
 */

declare(strict_types=1);

namespace AegisCompliance\Core\Queries;

if (!defined('ABSPATH')) {
    exit;
}

use AegisCompliance\Core\PostTypes\Accreditation;
use AegisCompliance\Core\PostTypes\CaseStudy;
use AegisCompliance\Core\PostTypes\ComplianceService;
use AegisCompliance\Core\Taxonomies\Sector;
use WP_Query; // Import WordPress core's global WP_Query class into this namespace.

final class ComplianceQueries
{
    private const MAX_LIMIT = 50; // Hard safety cap so no query can ever load unbounded rows.

    public static function get_services(int $limit = 6, string $sector_slug = ''): WP_Query
    {
        $args = [
            'post_type' => ComplianceService::POST_TYPE,
            'post_status' => 'publish',
            'posts_per_page' => self::clamp_limit($limit), // Never use -1; always enforce a bounded limit.
            'no_found_rows' => true, // Skip SQL_CALC_FOUND_ROWS since this grid is not paginated.
            'orderby' => 'menu_order title',
            'order' => 'ASC',
            'update_post_meta_cache' => true, // Keep true because service cards display SLA/fee post meta.
        ];

        if ('' !== $sector_slug) {
            $args['tax_query'] = [ // Filter results by a specific Sector taxonomy slug.
                [
                    'taxonomy' => Sector::TAXONOMY,
                    'field' => 'slug',
                    'terms' => sanitize_title($sector_slug), // Clean slug input before querying.
                ],
            ];
        }

        return new WP_Query($args);
    }

    public static function get_case_studies(int $limit = 3, string $sector_slug = ''): WP_Query
    {
        $args = [
            'post_type' => CaseStudy::POST_TYPE,
            'post_status' => 'publish',
            'posts_per_page' => self::clamp_limit($limit),
            'no_found_rows' => true, // Skip pagination row counting for faster SQL execution.
            'orderby' => 'date',
            'order' => 'DESC',
        ];

        if ('' !== $sector_slug) {
            $args['tax_query'] = [
                [
                    'taxonomy' => Sector::TAXONOMY,
                    'field' => 'slug',
                    'terms' => sanitize_title($sector_slug),
                ],
            ];
        }

        return new WP_Query($args);
    }

    public static function get_accreditations(int $limit = 10): WP_Query
    {
        return new WP_Query([
            'post_type' => Accreditation::POST_TYPE,
            'post_status' => 'publish',
            'posts_per_page' => self::clamp_limit($limit),
            'no_found_rows' => true, // Trust bar is never paginated.
            'orderby' => 'menu_order', // Respect Page Attributes -> Order (1, 2, 3).
            'order' => 'ASC',
            'update_post_meta_cache' => false, // Skip meta SQL query—accreditations have no custom meta.
            'update_post_term_cache' => false, // Skip taxonomy SQL query—accreditations have no taxonomies.
        ]);
    }

    private static function clamp_limit(int $limit): int
    {
        return max(1, min($limit, self::MAX_LIMIT)); // Force $limit to stay between 1 and 50.
    }
}
