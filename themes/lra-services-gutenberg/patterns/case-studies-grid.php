<?php
/**
 * Title: Sector Case Studies Grid
 * Slug: lra/case-studies-grid
 * Categories: featured
 * Inserter: true
 */

declare(strict_types=1);

if (!\defined('ABSPATH')) {
    exit;
}
?>
<!-- wp:group {"align":"full","anchor":"case-studies","className":"is-style-section-surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-surface" id="case-studies">
    <!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap","verticalAlignment":"bottom"}} -->
    <div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--50)">
        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group">
            <!-- wp:paragraph {"className":"is-style-eyebrow"} -->
            <p class="is-style-eyebrow"><?php echo esc_html__('Proven Sector Deployments', 'lra-services-gutenberg'); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:heading {"level":2,"fontSize":"xl"} -->
            <h2 class="wp-block-heading has-xl-font-size"><?php echo esc_html__('Recent UK Compliance Case Studies', 'lra-services-gutenberg'); ?></h2>
            <!-- /wp:heading -->
        </div>
        <!-- /wp:group -->

        <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"fontSize":"sm"} -->
        <p class="has-sm-font-size" style="font-weight:600"><a href="/case-studies/"><?php echo esc_html__('View All Case Studies →', 'lra-services-gutenberg'); ?></a></p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:query {"queryId":3,"query":{"perPage":2,"pages":0,"offset":0,"postType":"case_study","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide"} -->
    <div class="wp-block-query alignwide">
        <!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":2}} -->
            <!-- wp:group {"className":"is-style-card-white","layout":{"type":"constrained"}} -->
            <div class="wp-block-group is-style-card-white">
                <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
                <div class="wp-block-group">
                    <!-- wp:post-terms {"term":"sector","separator":" ","className":"lra-term-pills lra-term-pills--navy","fontSize":"xs"} /-->
                    <!-- wp:post-terms {"term":"regulation_standard","separator":" ","className":"lra-term-pills","fontSize":"xs"} /-->
                </div>
                <!-- /wp:group -->

                <!-- wp:post-title {"level":3,"isLink":true,"fontSize":"lg"} /-->

                <!-- wp:post-excerpt {"showMoreOnNewLine":false,"excerptLength":28,"textColor":"slate","fontSize":"sm"} /-->

                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30"},"margin":{"top":"var:preset|spacing|30"}},"border":{"top":{"color":"var:preset|color|hairline","width":"1px"}}},"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap","verticalAlignment":"center"}} -->
                <div class="wp-block-group" style="border-top-color:var(--wp--preset--color--hairline);border-top-width:1px;margin-top:var(--wp--preset--spacing--30);padding-top:var(--wp--preset--spacing--30)">
                    <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"textColor":"blue-dark","fontSize":"xs"} -->
                    <p class="has-blue-dark-color has-text-color has-xs-font-size" style="font-weight:600"><?php echo esc_html__('UKAS & Statutory Verified', 'lra-services-gutenberg'); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:read-more {"content":"Read Report →","style":{"typography":{"fontWeight":"600"}},"textColor":"primary","fontSize":"xs"} /-->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        <!-- /wp:post-template -->
    </div>
    <!-- /wp:query -->
</div>
<!-- /wp:group -->
