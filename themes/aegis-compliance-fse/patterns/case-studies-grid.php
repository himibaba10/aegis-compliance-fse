<?php
/**
 * Title: Sector Case Studies Grid
 * Slug: aegis/case-studies-grid
 * Categories: featured
 * Inserter: true
 */

declare(strict_types=1);

if (!\defined('ABSPATH')) {
    exit;
}
?>
<!-- wp:group {"align":"full","anchor":"case-studies","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}},"border":{"bottom":{"color":"var:preset|color|hairline","width":"1px"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" id="case-studies" style="border-bottom-color:var(--wp--preset--color--hairline);border-bottom-width:1px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
    <!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap","verticalAlignment":"bottom"}} -->
    <div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--50)">
        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group">
            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.05em"}},"textColor":"teal","fontSize":"xs"} -->
            <p class="has-teal-color has-text-color has-xs-font-size" style="font-weight:600;letter-spacing:0.05em;text-transform:uppercase"><?php echo esc_html__('Proven Sector Deployments', 'aegis-compliance-fse'); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:heading {"level":2,"fontSize":"xl"} -->
            <h2 class="wp-block-heading has-xl-font-size"><?php echo esc_html__('Recent UK Compliance Case Studies', 'aegis-compliance-fse'); ?></h2>
            <!-- /wp:heading -->
        </div>
        <!-- /wp:group -->

        <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"fontSize":"sm"} -->
        <p class="has-sm-font-size" style="font-weight:600"><a href="/case-studies/"><?php echo esc_html__('View All Case Studies →', 'aegis-compliance-fse'); ?></a></p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:query {"queryId":3,"query":{"perPage":2,"pages":0,"offset":0,"postType":"case_study","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide"} -->
    <div class="wp-block-query alignwide">
        <!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":2}} -->
            <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"},"border":{"radius":"var(--wp--custom--radius--lg)","width":"1px","color":"var:preset|color|hairline"}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
            <div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--hairline);border-width:1px;border-radius:var(--wp--custom--radius--lg);padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
                <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
                <div class="wp-block-group">
                    <!-- wp:post-terms {"term":"sector","separator":" ","className":"aegis-term-pills aegis-term-pills--navy","fontSize":"xs"} /-->
                    <!-- wp:post-terms {"term":"regulation_standard","separator":" ","className":"aegis-term-pills","fontSize":"xs"} /-->
                </div>
                <!-- /wp:group -->

                <!-- wp:post-title {"level":3,"isLink":true,"fontSize":"lg"} /-->

                <!-- wp:post-excerpt {"showMoreOnNewLine":false,"excerptLength":28,"textColor":"slate","fontSize":"sm"} /-->

                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30"},"margin":{"top":"var:preset|spacing|30"}},"border":{"top":{"color":"var:preset|color|hairline","width":"1px"}}},"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap","verticalAlignment":"center"}} -->
                <div class="wp-block-group" style="border-top-color:var(--wp--preset--color--hairline);border-top-width:1px;margin-top:var(--wp--preset--spacing--30);padding-top:var(--wp--preset--spacing--30)">
                    <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"textColor":"teal-dark","fontSize":"xs"} -->
                    <p class="has-teal-dark-color has-text-color has-xs-font-size" style="font-weight:600"><?php echo esc_html__('UKAS & Statutory Verified', 'aegis-compliance-fse'); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:read-more {"content":"Read Report →","style":{"typography":{"fontWeight":"600"}},"textColor":"navy","fontSize":"xs"} /-->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        <!-- /wp:post-template -->
    </div>
    <!-- /wp:query -->
</div>
<!-- /wp:group -->
