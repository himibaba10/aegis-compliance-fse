<?php
/**
 * Title: Compliance Services SLA Grid
 * Slug: lra/services-grid
 * Categories: featured
 * Inserter: true
 */

declare(strict_types=1);

if (!\defined('ABSPATH')) {
    exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
    <!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap","verticalAlignment":"bottom"}} -->
    <div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--50)">
        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group">
            <!-- wp:paragraph {"className":"is-style-eyebrow"} -->
            <p class="is-style-eyebrow"><?php echo esc_html__('Statutory Water Hygiene Services', 'lra-services-gutenberg'); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:heading {"level":2,"fontSize":"xl"} -->
            <h2 class="wp-block-heading has-xl-font-size"><?php echo esc_html__('Transparent SLAs & Fixed-Scope Audits', 'lra-services-gutenberg'); ?></h2>
            <!-- /wp:heading -->
        </div>
        <!-- /wp:group -->

        <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"fontSize":"sm"} -->
        <p class="has-sm-font-size" style="font-weight:600"><a href="/services/"><?php echo esc_html__('View All Services →', 'lra-services-gutenberg'); ?></a></p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:query {"queryId":2,"query":{"perPage":4,"pages":0,"offset":0,"postType":"compliance_service","order":"asc","orderBy":"title","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide"} -->
    <div class="wp-block-query alignwide">
        <!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":2}} -->
            <!-- wp:group {"className":"is-style-card-surface","layout":{"type":"constrained"}} -->
            <div class="wp-block-group is-style-card-surface">
                <!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap","verticalAlignment":"center"}} -->
                <div class="wp-block-group">
                    <!-- wp:paragraph {"className":"is-style-badge-teal","metadata":{"bindings":{"content":{"source":"lra/service-specs","args":{"field":"statutory_code"}}}}} -->
                    <p class="is-style-badge-teal"></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"lra/service-specs","args":{"field":"starting_fee"}}}},"style":{"typography":{"fontWeight":"700"}},"textColor":"primary","fontSize":"sm"} -->
                    <p class="has-primary-color has-text-color has-sm-font-size" style="font-weight:700"></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->

                <!-- wp:post-title {"level":3,"isLink":true,"fontSize":"lg"} /-->

                <!-- wp:post-excerpt {"showMoreOnNewLine":false,"excerptLength":28,"textColor":"slate","fontSize":"sm"} /-->

                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30"},"margin":{"top":"var:preset|spacing|30"}},"border":{"top":{"color":"var:preset|color|hairline","width":"1px"}}},"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap","verticalAlignment":"center"}} -->
                <div class="wp-block-group" style="border-top-color:var(--wp--preset--color--hairline);border-top-width:1px;margin-top:var(--wp--preset--spacing--30);padding-top:var(--wp--preset--spacing--30)">
                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
                    <div class="wp-block-group">
                        <!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"lra/service-specs","args":{"field":"sla"}}}},"textColor":"slate","fontSize":"xs"} -->
                        <p class="has-slate-color has-text-color has-xs-font-size"></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"lra/service-specs","args":{"field":"frequency"}}}},"textColor":"slate","fontSize":"xs"} -->
                        <p class="has-slate-color has-text-color has-xs-font-size"></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:read-more {"content":"View Spec →","style":{"typography":{"fontWeight":"600"}},"textColor":"blue-dark","fontSize":"xs"} /-->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        <!-- /wp:post-template -->
    </div>
    <!-- /wp:query -->
</div>
<!-- /wp:group -->
