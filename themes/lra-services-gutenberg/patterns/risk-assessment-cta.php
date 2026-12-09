<?php
/**
 * Title: Risk Assessment Site Survey CTA
 * Slug: lra/risk-assessment-cta
 * Categories: featured, call-to-action
 * Inserter: true
 */

declare(strict_types=1);

if (!\defined('ABSPATH')) {
    exit;
}
?>
<!-- wp:group {"align":"full","anchor":"survey","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" id="survey" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
    <!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
    <div class="wp-block-columns alignwide">
        <!-- wp:column {"width":"42%"} -->
        <div class="wp-block-column" style="flex-basis:42%">
            <!-- wp:paragraph {"className":"is-style-eyebrow"} -->
            <p class="is-style-eyebrow"><?php echo esc_html__('Book a Statutory Assessment', 'lra-services-gutenberg'); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:heading {"level":2,"fontSize":"xl"} -->
            <h2 class="wp-block-heading has-xl-font-size"><?php echo esc_html__('Request a Fixed-Fee Site Survey', 'lra-services-gutenberg'); ?></h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"textColor":"slate","fontSize":"sm"} -->
            <p class="has-slate-color has-text-color has-sm-font-size"><?php echo esc_html__('Tell us about your building portfolio. An LCA-registered compliance engineer—never a call-centre script—will respond with a written scope and fixed quote within 1 working day.', 'lra-services-gutenberg'); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
            <div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--40)">
                <!-- wp:paragraph {"textColor":"primary","fontSize":"xs"} -->
                <p class="has-primary-color has-text-color has-xs-font-size"><span style="color:var(--wp--preset--color--blue);font-weight:700">&#10003;</span> <?php echo esc_html__('Nationwide UK coverage (NHS, Commercial, Industrial)', 'lra-services-gutenberg'); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph {"textColor":"primary","fontSize":"xs"} -->
                <p class="has-primary-color has-text-color has-xs-font-size"><span style="color:var(--wp--preset--color--blue);font-weight:700">&#10003;</span> <?php echo esc_html__('Out-of-hours remedial scheduling available', 'lra-services-gutenberg'); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph {"textColor":"primary","fontSize":"xs"} -->
                <p class="has-primary-color has-text-color has-xs-font-size"><span style="color:var(--wp--preset--color--blue);font-weight:700">&#10003;</span> <?php echo esc_html__('Zero obligation · Written SLA guarantee', 'lra-services-gutenberg'); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column {"width":"58%"} -->
        <div class="wp-block-column" style="flex-basis:58%">
            <!-- wp:group {"className":"is-style-card-surface","layout":{"type":"constrained"}} -->
            <div class="wp-block-group is-style-card-surface">
                <!-- wp:heading {"level":3,"fontSize":"lg"} -->
                <h3 class="wp-block-heading has-lg-font-size"><?php echo esc_html__('Site Survey Enquiry', 'lra-services-gutenberg'); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:shortcode -->
                [lra_survey_form]
                <!-- /wp:shortcode -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->
</div>
<!-- /wp:group -->
