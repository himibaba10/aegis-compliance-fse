<?php
/**
 * Title: Risk Assessment Site Survey CTA
 * Slug: aegis/risk-assessment-cta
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
            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.05em"}},"textColor":"teal","fontSize":"xs"} -->
            <p class="has-teal-color has-text-color has-xs-font-size" style="font-weight:600;letter-spacing:0.05em;text-transform:uppercase"><?php echo esc_html__('Book a Statutory Assessment', 'aegis-compliance-fse'); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:heading {"level":2,"fontSize":"xl"} -->
            <h2 class="wp-block-heading has-xl-font-size"><?php echo esc_html__('Request a Fixed-Fee Site Survey', 'aegis-compliance-fse'); ?></h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"textColor":"slate","fontSize":"sm"} -->
            <p class="has-slate-color has-text-color has-sm-font-size"><?php echo esc_html__('Tell us about your building portfolio. An LCA-registered compliance engineer—never a call-centre script—will respond with a written scope and fixed quote within 1 working day.', 'aegis-compliance-fse'); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
            <div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--40)">
                <!-- wp:paragraph {"textColor":"navy","fontSize":"xs"} -->
                <p class="has-navy-color has-text-color has-xs-font-size"><span style="color:var(--wp--preset--color--teal);font-weight:700">&#10003;</span> <?php echo esc_html__('Nationwide UK coverage (NHS, Commercial, Industrial)', 'aegis-compliance-fse'); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph {"textColor":"navy","fontSize":"xs"} -->
                <p class="has-navy-color has-text-color has-xs-font-size"><span style="color:var(--wp--preset--color--teal);font-weight:700">&#10003;</span> <?php echo esc_html__('Out-of-hours remedial scheduling available', 'aegis-compliance-fse'); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph {"textColor":"navy","fontSize":"xs"} -->
                <p class="has-navy-color has-text-color has-xs-font-size"><span style="color:var(--wp--preset--color--teal);font-weight:700">&#10003;</span> <?php echo esc_html__('Zero obligation · Written SLA guarantee', 'aegis-compliance-fse'); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column {"width":"58%"} -->
        <div class="wp-block-column" style="flex-basis:58%">
            <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"},"border":{"radius":"var(--wp--custom--radius--lg)","width":"1px","color":"var:preset|color|hairline"},"shadow":"var(--wp--custom--shadow--card)"},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
            <div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--hairline);border-width:1px;border-radius:var(--wp--custom--radius--lg);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);box-shadow:var(--wp--custom--shadow--card)">
                <!-- wp:heading {"level":3,"fontSize":"lg"} -->
                <h3 class="wp-block-heading has-lg-font-size"><?php echo esc_html__('Site Survey Enquiry', 'aegis-compliance-fse'); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:shortcode -->
                [aegis_survey_form]
                <!-- /wp:shortcode -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->
</div>
<!-- /wp:group -->
